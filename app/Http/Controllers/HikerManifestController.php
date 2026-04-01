<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\HikerManifest;
use App\Models\GunungModel;
use App\Models\JalurModel;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Str;

class HikerManifestController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        
        // Auto-update overdue status first so data is fresh before query
        $this->updateOverdueStatus();

        $query = HikerManifest::with(['user', 'gunung', 'jalur'])->latest();

        // 1. Filter by staff's assigned mountain
        if ($user->role !== 'admin' && $user->gunung_id) {
            $query->where('gunung_id', $user->gunung_id);
        }

        // 2. Filter by search term (User Name, Email, or Booking Code)
        if ($request->has('search') && $request->search != '') {
            $searchTerm = $request->search;
            $query->where(function($q) use ($searchTerm) {
                $q->where('booking_code', 'like', '%' . $searchTerm . '%')
                  ->orWhereHas('user', function($userQuery) use ($searchTerm) {
                      $userQuery->where('name', 'like', '%' . $searchTerm . '%')
                                ->orWhere('email', 'like', '%' . $searchTerm . '%');
                  });
            });
        }

        // 3. Filter by Manifest Status
        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }

        $manifests = $query->paginate(15)->withQueryString(); // Keep query params in pagination links
        $gunungs = GunungModel::all();
        $jalurs = JalurModel::all();
        $users = User::where('role', 'user')->get();
        
        // Count summary for dashboard badges
        $counts = [
            'total' => HikerManifest::when($user->role !== 'admin' && $user->gunung_id, function($q) use ($user) {
                            $q->where('gunung_id', $user->gunung_id);
                        })->count(),
            'hiking' => HikerManifest::where('status', 'hiking')
                        ->when($user->role !== 'admin' && $user->gunung_id, function($q) use ($user) {
                            $q->where('gunung_id', $user->gunung_id);
                        })->count(),
            'overdue' => HikerManifest::where('status', 'overdue')
                        ->when($user->role !== 'admin' && $user->gunung_id, function($q) use ($user) {
                            $q->where('gunung_id', $user->gunung_id);
                        })->count(),
        ];

        return view('admin.manifest.index', compact('manifests', 'gunungs', 'jalurs', 'users', 'counts'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id_user',
            'gunung_id' => 'required|exists:gunungs,id',
            'jalur_id' => 'nullable|exists:jalurs,id',
            'expected_return_at' => 'required|date|after:now',
            'notes' => 'nullable|string'
        ]);

        // Generate unique booking code
        $bookingCode = 'MNT-' . strtoupper(Str::random(6));

        HikerManifest::create([
            'user_id' => $request->user_id,
            'gunung_id' => $request->gunung_id,
            'jalur_id' => $request->jalur_id,
            'booking_code' => $bookingCode,
            'expected_return_at' => $request->expected_return_at,
            'status' => 'booked',
            'notes' => $request->notes
        ]);

        return back()->with('success', 'Manifest pendaki berhasil didaftarkan dengan kode booking: ' . $bookingCode);
    }

    public function checkIn(Request $request, $id)
    {
        $manifest = HikerManifest::findOrFail($id);
        $manifest->update([
            'status' => 'hiking',
            'check_in_at' => Carbon::now()
        ]);

        return back()->with('success', 'Pendaki berhasil Check-in!');
    }

    public function checkOut(Request $request, $id)
    {
        $manifest = HikerManifest::findOrFail($id);
        $manifest->update([
            'status' => 'completed',
            'check_out_at' => Carbon::now()
        ]);

        return back()->with('success', 'Pendaki berhasil Check-out!');
    }

    protected function updateOverdueStatus()
    {
        HikerManifest::where('status', 'hiking')
            ->where('expected_return_at', '<', Carbon::now())
            ->update(['status' => 'overdue']);
    }

    public function destroy($id)
    {
        HikerManifest::findOrFail($id)->delete();
        return back()->with('success', 'Data manifest berhasil dihapus.');
    }
}
