<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\NotifikasiModel;
use Illuminate\Support\Facades\Cache;

class ApiNotificationController extends Controller
{
    /**
     * Get global broadcasts
     */
    public function index(Request $request)
    {
        $gunung_id = $request->query('gunung_id');
        
        $query = NotifikasiModel::whereNull('user_id');
        
        if ($gunung_id) {
            $query->where(function($q) use ($gunung_id) {
                $q->where('gunung_id', $gunung_id)
                  ->orWhereNull('gunung_id');
            });
        } else {
            $query->whereNull('gunung_id');
        }

        $notifications = $query->latest()->take(20)->get();

        return response()->json([
            'success' => true,
            'data' => $notifications
        ]);
    }

    /**
     * Get coordination messages (Admin to Hiker)
     */
    public function coordination(Request $request)
    {
        $userId = $request->user()->id_user;
        $gunungId = $request->query('gunung_id');

        // Get notifications sent specifically to this user or general to this mountain
        $notifications = NotifikasiModel::where(function($q) use ($userId) {
                $q->where('user_id', $userId)
                  ->orWhereNull('user_id');
            })
            ->where('gunung_id', $gunungId)
            ->where('type', 'admin_coord')
            ->latest()
            ->take(20)
            ->get()
            ->map(function ($n) {
                return [
                    'id' => $n->id,
                    'judul' => $n->judul,
                    'isi' => $n->isi,
                    'type' => $n->type,
                    'gunung_id' => $n->gunung_id,
                    'created_at' => $n->created_at?->toIso8601String() ?? now()->toIso8601String(),
                ];
            });

        return response()->json([
            'success' => true,
            'data' => $notifications
        ]);
    }

    /**
     * Increment read count for a broadcast
     */
    public function markAsRead(Request $request, $id)
    {
        $notification = NotifikasiModel::where('id', $id)
            ->whereNull('user_id')
            ->first();

        if (!$notification) {
            return response()->json([
                'success' => false,
                'message' => 'Notification not found'
            ], 404);
        }

        $user = $request->user();
        $cacheKey = sprintf('broadcast_read:%s:%s', $user->id_user ?? $user->id ?? 'guest', $notification->id);
        if (Cache::has($cacheKey)) {
            return response()->json([
                'success' => true,
                'message' => 'Read count already recorded',
                'current_reads' => $notification->read_count
            ]);
        }

        $notification->increment('read_count');
        Cache::put($cacheKey, true, now()->addDay());

        return response()->json([
            'success' => true,
            'message' => 'Read count updated',
            'current_reads' => $notification->read_count
        ]);
    }
}
