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
        $reports = Report::with('generator')->latest()->paginate(15);
        return view('reports.index', compact('reports'));
    }

    public function create()
    {
        return view('reports.create');
    }

    public function generate(Request $request)
    {
        $data = $request->validate([
            'type' => ['required', Rule::in(['weekly', 'monthly', 'quarterly', 'yearly'])],
            'period_start' => ['required', 'date'],
            'period_end' => ['required', 'date', 'after_or_equal:period_start'],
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
            'version' => 1,
            'snapshot_json' => $kpi->summary(),
        ]);

        return redirect()->route('reports.show', $report)->with('success', 'Report generated successfully.');
    }

    public function show(Report $report)
    {
        $report->load(['generator', 'approver']);
        
        // Fetch relationships including Department and Location
        $erpIncidents = ErpIncident::with('department')->whereBetween('reported_at', [$report->period_start, $report->period_end])->get();
        $tickets = Ticket::with(['requester', 'department', 'location'])->whereBetween('reported_at', [$report->period_start, $report->period_end])->get();
        $maintenance = WorkOrder::with(['asset', 'assignee'])->whereBetween('reported_at', [$report->period_start, $report->period_end])->get();
        $newAssets = Asset::with('category')->whereBetween('created_at', [$report->period_start, $report->period_end])->get();
        $expenditures = Expenditure::with('project')->whereBetween('expense_date', [$report->period_start, $report->period_end])->get();
        $activities = Activity::with(['category', 'assignee'])->whereBetween('deadline', [$report->period_start, $report->period_end])->get();
        
        return view('reports.show', compact('report', 'erpIncidents', 'tickets', 'maintenance', 'newAssets', 'expenditures', 'activities'));
    }

    public function pdf(Report $report)
    {
        $report->load(['generator', 'approver']);
        
        $erpIncidents = ErpIncident::with('department')->whereBetween('reported_at', [$report->period_start, $report->period_end])->get();
        $tickets = Ticket::with(['requester', 'department', 'location'])->whereBetween('reported_at', [$report->period_start, $report->period_end])->get();
        $maintenance = WorkOrder::with(['asset', 'assignee'])->whereBetween('reported_at', [$report->period_start, $report->period_end])->get();
        $newAssets = Asset::with('category')->whereBetween('created_at', [$report->period_start, $report->period_end])->get();
        $expenditures = Expenditure::with('project')->whereBetween('expense_date', [$report->period_start, $report->period_end])->get();
        $activities = Activity::with(['category', 'assignee'])->whereBetween('deadline', [$report->period_start, $report->period_end])->get();

        $logoPath = public_path(\App\Models\Setting::get('company_logo', 'images/tnt-logo.jpg'));
        $logoData = "";
        if (file_exists($logoPath)) {
            $logoData = "data:image/" . pathinfo($logoPath, PATHINFO_EXTENSION) . ";base64," . base64_encode(file_get_contents($logoPath));
        }

        $pdf = Pdf::loadView('reports.pdf', compact('report', 'erpIncidents', 'tickets', 'maintenance', 'newAssets', 'expenditures', 'activities', 'logoData'))
            ->setPaper('a4', 'landscape')
            ->setOptions(['defaultFont' => 'sans-serif', 'isHtml5ParserEnabled' => true, 'isRemoteEnabled' => true]);

        return $pdf->download("TNT_ICT_{$report->type}_Report_{$report->report_no}.pdf");
    }

    public function excel(Report $report)
    {
        return Excel::download(new ReportExport($report), "TNT_ICT_{$report->report_no}.xlsx");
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
