<?php
namespace App\Http\Controllers;

use App\Models\AuditLog;
use Illuminate\Http\Request;

class AuditLogController extends Controller
{
    public function index(Request $request)
    {
        $logs = AuditLog::with('user')
            ->when($request->q, fn($q, $v) => $q->where('auditable_type', 'like', "%{$v}%")->orWhere('action', 'like', "%{$v}%"))
            ->latest()
            ->paginate(30);

        return view('audit.index', compact('logs'));
    }
}
