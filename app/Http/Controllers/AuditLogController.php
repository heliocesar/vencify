<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AuditLog;

class AuditLogController extends Controller
{
    public function index(Request $request)
    {
        $query = AuditLog::with(['user', 'office'])->orderBy('created_at', 'desc');

        if (auth()->user()->role !== 'super_admin') {
            $query->where('office_id', auth()->user()->office_id);
        }

        if ($request->filled('action')) {
            $query->where('action', $request->get('action'));
        }

        if ($request->filled('model')) {
            $query->where('auditable_type', $request->get('model'));
        }

        $logs = $query->paginate(20)->withQueryString();

        return view('audit-logs.index', [
            'logs' => $logs,
            'filters' => [
                'action' => $request->get('action'),
                'model' => $request->get('model'),
            ],
        ]);
    }
}
