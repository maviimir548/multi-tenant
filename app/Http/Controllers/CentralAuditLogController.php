<?php

namespace App\Http\Controllers;

use App\Models\CentralAuditLog;
use Illuminate\Http\Request;
use Inertia\Inertia;

class CentralAuditLogController extends Controller
{
    public function index(Request $request)
    {
        $logs = CentralAuditLog::query()
            ->latest('id')
            ->limit(200)
            ->get()
            ->map(function (CentralAuditLog $log) {
                return [
                    'id' => $log->id,
                    'created_at' => optional($log->created_at)->toISOString(),
                    'user_id' => $log->user_id,
                    'action' => $log->action,
                    'payload' => $log->payload,
                    'ip_address' => $log->ip_address,
                ];
            });

        return Inertia::render('Central/AuditLog', [
            'logs' => $logs,
        ]);
    }
}
