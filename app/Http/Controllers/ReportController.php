<?php
namespace App\Http\Controllers;

use App\Exports\ReportExport;
use App\Models\Activity;
use App\Models\ErpIncident;
use App\Models\Report;
use App\Models\Ticket;
use App\Models\WorkOrder;
use App\Models\Asset;
use App\Models\Expenditure;
use App\Models\User;
use App\Services\KpiService;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Maatwebsite\Excel\Facades\Excel;

class ReportController extends Controller
{
    public function index()
    {
        $reports = Report::with(['generator', 'technician'])->latest()->paginate(15);
        return view('reports.index', compact('reports'));
    }

    public function create()
    {
        $technicians = User::query()->where(function ($query) {
            $query->role('ICT Technician')->orWhereHas('roles', fn ($q) => $q->whereIn('name', ['ICT Officer', 'ICT Manager', 'Admin']));
        })->where('is_active', true)->orderBy('name')->get(['id', 'name', 'email']);

        return view('reports.create', compact('technicians'));
    }

    public function generate(Request $request)
    {
        $data = $request->validate([
            'type' => ['required', Rule::in(['weekly', 'monthly', 'quarterly', 'yearly'])],
            'period_start' => ['required', 'date'],
            'period_end' => ['required', 'date', 'after_or_equal:period_start'],
            'technician_id' => ['nullable', 'exists:users,id'],
        ]);

        $start = Carbon::parse($data['period_start'])->startOfDay();
        $end = Carbon::parse($data['period_end'])->endOfDay();

        $kpi = new KpiService($start, $end);

        $report = Report::create([
            'report_no' => Report::nextNumber($data['type']),
            'type' => $data['type'],
            'period_start' => $start,
            'period_end' => $end,
            'status' => 'draft',
            'generated_by' => auth()->id(),
            'technician_id' => $data['technician_id'] ?? null,
            'version' => 1,
            'snapshot_json' => $kpi->summary(),
        ]);

        return redirect()->route('reports.show', $report)->with('success', 'Report generated successfully.');
    }

    public function show(Report $report)
    {
        $report->load(['generator', 'approver']);
        
        // Fetch relationships including Department and Location
        $erpIncidents = ErpIncident::with('department')->whereDate('reported_at', '>=', $report->period_start)->whereDate('reported_at', '<=', $report->period_end)->get();
        $ticketsQuery = Ticket::with(['requester', 'department', 'location', 'assignee'])->whereDate('reported_at', '>=', $report->period_start)->whereDate('reported_at', '<=', $report->period_end);
        $maintenanceQuery = WorkOrder::with(['asset', 'assignee'])->whereDate('reported_at', '>=', $report->period_start)->whereDate('reported_at', '<=', $report->period_end);
        $activitiesQuery = Activity::with(['category', 'assignee'])->whereDate('deadline', '>=', $report->period_start)->whereDate('deadline', '<=', $report->period_end);
        if ($report->technician_id) {
            $ticketsQuery->where('assigned_to', $report->technician_id);
            $maintenanceQuery->where('assigned_to', $report->technician_id);
            $activitiesQuery->where('assigned_to', $report->technician_id);
        }
        $tickets = $ticketsQuery->get();
        $maintenance = $maintenanceQuery->get();
        $activities = $activitiesQuery->get();
        $newAssets = Asset::with('category')->whereBetween('created_at', [$report->period_start, $report->period_end])->get();
        $expenditures = Expenditure::with('project')->whereBetween('expense_date', [$report->period_start, $report->period_end])->get();
        $technicianSummary = $this->technicianSummary($report);
        
        return view('reports.show', compact('report', 'erpIncidents', 'tickets', 'maintenance', 'newAssets', 'expenditures', 'activities', 'technicianSummary'));
    }

    public function pdf(Report $report)
    {
        $report->load(['generator', 'approver']);
        
        $erpIncidents = ErpIncident::with('department')->whereDate('reported_at', '>=', $report->period_start)->whereDate('reported_at', '<=', $report->period_end)->get();
        $ticketsQuery = Ticket::with(['requester', 'department', 'location', 'assignee'])->whereDate('reported_at', '>=', $report->period_start)->whereDate('reported_at', '<=', $report->period_end);
        $maintenanceQuery = WorkOrder::with(['asset', 'assignee'])->whereDate('reported_at', '>=', $report->period_start)->whereDate('reported_at', '<=', $report->period_end);
        $activitiesQuery = Activity::with(['category', 'assignee'])->whereDate('deadline', '>=', $report->period_start)->whereDate('deadline', '<=', $report->period_end);
        if ($report->technician_id) {
            $ticketsQuery->where('assigned_to', $report->technician_id);
            $maintenanceQuery->where('assigned_to', $report->technician_id);
            $activitiesQuery->where('assigned_to', $report->technician_id);
        }
        $tickets = $ticketsQuery->get();
        $maintenance = $maintenanceQuery->get();
        $activities = $activitiesQuery->get();
        $newAssets = Asset::with('category')->whereBetween('created_at', [$report->period_start, $report->period_end])->get();
        $expenditures = Expenditure::with('project')->whereBetween('expense_date', [$report->period_start, $report->period_end])->get();
        $technicianSummary = $this->technicianSummary($report);

        $logoPath = public_path(\App\Models\Setting::get('company_logo', 'images/tnt-logo.jpg'));
        $logoData = "";
        if (file_exists($logoPath)) {
            $logoData = "data:image/" . pathinfo($logoPath, PATHINFO_EXTENSION) . ";base64," . base64_encode(file_get_contents($logoPath));
        }

        $pdf = Pdf::loadView('reports.pdf', compact('report', 'erpIncidents', 'tickets', 'maintenance', 'newAssets', 'expenditures', 'activities', 'technicianSummary', 'logoData'))
            ->setPaper('a4', 'landscape')
            ->setOptions(['defaultFont' => 'sans-serif', 'isHtml5ParserEnabled' => true, 'isRemoteEnabled' => true]);

        return $pdf->download("TNT_ICT_{$report->type}_Report_{$report->report_no}.pdf");
    }

    public function excel(Report $report)
    {
        return Excel::download(new ReportExport($report), "TNT_ICT_{$report->report_no}.xlsx");
    }


    /** Build a ten-column workload/performance summary grouped by assigned technician. */
    private function technicianSummary(Report $report)
    {
        $ticketQuery = Ticket::whereDate('reported_at', '>=', $report->period_start)->whereDate('reported_at', '<=', $report->period_end);
        $workOrderQuery = WorkOrder::whereDate('reported_at', '>=', $report->period_start)->whereDate('reported_at', '<=', $report->period_end);
        $activityQuery = Activity::whereDate('deadline', '>=', $report->period_start)->whereDate('deadline', '<=', $report->period_end);

        if ($report->technician_id) {
            $ticketQuery->where('assigned_to', $report->technician_id);
            $workOrderQuery->where('assigned_to', $report->technician_id);
            $activityQuery->where('assigned_to', $report->technician_id);
        }

        $ids = collect($ticketQuery->pluck('assigned_to'))
            ->merge($workOrderQuery->pluck('assigned_to'))
            ->merge($activityQuery->pluck('assigned_to'))
            ->filter()->unique()->values();

        return User::whereIn('id', $ids)->orderBy('name')->get()->map(function ($technician) use ($report) {
            $tickets = Ticket::where('assigned_to', $technician->id)->whereDate('reported_at', '>=', $report->period_start)->whereDate('reported_at', '<=', $report->period_end);
            $workOrders = WorkOrder::where('assigned_to', $technician->id)->whereDate('reported_at', '>=', $report->period_start)->whereDate('reported_at', '<=', $report->period_end);
            $activities = Activity::where('assigned_to', $technician->id)->whereDate('deadline', '>=', $report->period_start)->whereDate('deadline', '<=', $report->period_end);
            return (object) [
                'technician' => $technician->name,
                'tickets_assigned' => (clone $tickets)->count(),
                'tickets_resolved' => (clone $tickets)->whereIn('status', ['resolved', 'closed'])->count(),
                'tickets_open' => (clone $tickets)->whereNotIn('status', ['resolved', 'closed'])->count(),
                'work_orders' => (clone $workOrders)->count(),
                'maintenance_completed' => (clone $workOrders)->whereIn('status', ['completed', 'verified'])->count(),
                'activities_assigned' => (clone $activities)->count(),
                'activities_completed' => (clone $activities)->where('status', 'completed')->count(),
                'downtime_minutes' => (clone $workOrders)->sum('downtime_minutes'),
                'maintenance_cost' => (clone $workOrders)->sum(\DB::raw('labor_cost + parts_cost + service_cost')),
            ];
        });
    }

    public function approve(Report $report)
    {
        if ($report->status === 'approved') {
            return back()->withErrors(['error' => 'Already approved.']);
        }
        $report->update([
            'status' => 'approved',
            'approved_by' => auth()->id(),
            'approved_at' => now(),
            'version' => $report->version + 1,
        ]);
        return back()->with('success', 'Report approved and locked.');
    }
}
