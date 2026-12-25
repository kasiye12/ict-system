<?php

namespace App\Http\Controllers;

use App\Exports\DailyIctReportExport;
use App\Models\Department;
use App\Models\Ticket;
use App\Models\User;
use App\Models\WorkOrder;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class DailyIctReportController extends Controller
{
    private function filters(Request $request): array
    {
        return $request->validate([
            'date' => ['nullable', 'date'],
            'technician' => ['nullable', 'integer', 'exists:users,id'],
            'department' => ['nullable', 'integer', 'exists:departments,id'],
        ]);
    }

    private function data(array $filters): array
    {
        $date = $filters['date'] ?? now()->toDateString();
        $tickets = Ticket::with(['requester:id,name', 'assignee:id,name', 'department:id,name'])
            ->whereDate('reported_at', $date);
        if (!empty($filters['technician'])) $tickets->where('assigned_to', $filters['technician']);
        if (!empty($filters['department'])) $tickets->where('department_id', $filters['department']);
        $tickets = $tickets->orderBy('reported_at')->get();

        $orders = WorkOrder::with(['assignee:id,name', 'asset:id,name,asset_code,department_id', 'asset.department:id,name'])
            ->where(function ($q) use ($date) {
                $q->whereDate('reported_at', $date)->orWhereDate('completed_at', $date);
            });
        if (!empty($filters['technician'])) $orders->where('assigned_to', $filters['technician']);
        if (!empty($filters['department'])) {
            $orders->whereHas('asset', fn($q) => $q->where('department_id', $filters['department']));
        }
        $orders = $orders->orderBy('reported_at')->get();

        $summary = [
            'tickets_total' => $tickets->count(),
            'tickets_resolved' => $tickets->whereIn('status', ['resolved','closed'])->count(),
            'tickets_pending' => $tickets->whereIn('status', ['open','assigned','in_progress','pending_user'])->count(),
            'tickets_escalated' => $tickets->where('status', 'escalated')->count(),
            'field_total' => $orders->count(),
            'field_completed' => $orders->whereIn('status', ['completed','verified'])->count(),
            'field_outstanding' => $orders->whereNotIn('status', ['completed','verified','cancelled'])->count(),
        ];
        return compact('date', 'tickets', 'orders', 'summary');
    }

    public function index(Request $request)
    {
        $filters = $this->filters($request);
        $report = $this->data($filters);
        $technicians = User::where('is_active', true)->orderBy('name')->get(['id','name']);
        $departments = Department::orderBy('name')->get(['id','name']);
        return view('daily-ict-reports.index', $report + compact('filters','technicians','departments'));
    }

    public function pdf(Request $request)
    {
        $report = $this->data($this->filters($request));
        return Pdf::loadView('daily-ict-reports.pdf', $report)
            ->setPaper('a4', 'landscape')
            ->download('TNT_ICT_Daily_Report_'.$report['date'].'.pdf');
    }

    public function excel(Request $request)
    {
        $report = $this->data($this->filters($request));
        return Excel::download(new DailyIctReportExport($report), 'TNT_ICT_Daily_Report_'.$report['date'].'.xlsx');
    }
}
