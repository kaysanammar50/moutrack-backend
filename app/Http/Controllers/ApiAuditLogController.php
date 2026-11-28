<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SafetyAuditLog;

class ApiAuditLogController extends Controller
{
    /**
     * Store multiple audit logs from the field (Bulk Sync)
     */
    public function sync(Request $request)
    {
        $request->validate([
            'logs' => 'required|array',
            'logs.*.type' => 'required|string',
            'logs.*.message' => 'required|string',
            'logs.*.created_at' => 'required'
        ]);

        $user = auth()->user();
        $logs = $request->logs;
        $savedCount = 0;

        foreach ($logs as $logData) {
            SafetyAuditLog::create([
                'user_id' => $user->id_user,
                'type' => $logData['type'],
                'priority' => $logData['priority'] ?? 'LOW',
                'tag' => $logData['tag'] ?? 'GENERAL',
                'message' => $logData['message'],
                'details' => $logData['details'] ?? null,
                'latitude' => $logData['latitude'] ?? null,
                'longitude' => $logData['longitude'] ?? null,
                'device_info' => $request->header('User-Agent'),
                'app_version' => $request->header('X-App-Version'),
                'created_at' => $logData['created_at'],
            ]);
            $savedCount++;
        }

        return response()->json([
            'success' => true,
            'message' => "Synced $savedCount safety audit logs.",
        ]);
    }

    /**
     * Admin view for audit logs
     */
    public function index()
    {
        $logs = SafetyAuditLog::with('user:id_user,name')
            ->orderBy('created_at', 'desc')
            ->paginate(50);

        return response()->json([
            'success' => true,
            'data' => $logs
        ]);
    }
}
