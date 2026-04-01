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
