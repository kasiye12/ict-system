<?php
namespace App\Exports;

use App\Models\Report;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use Maatwebsite\Excel\Concerns\Export;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Illuminate\Support\Enumerable;

class ReportExport implements Export, WithMultipleSheets
{
    public function __construct(protected Report $report) {}

    public function sheets(): array
    {
        return [
            new ReportOverviewSheet($this->report),
            new KpiSheet($this->report),
            new ActivitiesSheet($this->report),
            new FieldServiceSheet($this->report),
            new MaintenanceSheet($this->report),
            new TicketsSheet($this->report),
            new InventorySheet($this->report),
            new BudgetSheet($this->report),
            new ErpSheet($this->report),
            new TechnicianPerformanceSheet($this->report),
        ];
    }
}


class ReportOverviewSheet implements FromCollection, WithHeadings, WithTitle, WithStyles, ShouldAutoSize
{
    public function __construct(protected Report $report) {}

    public function collection(): Enumerable
    {
        $start = $this->report->period_start;
        $end = $this->report->period_end;
        $tickets = \App\Models\Ticket::whereDate('reported_at', '>=', $start)->whereDate('reported_at', '<=', $end);
        $orders = \App\Models\WorkOrder::whereDate('reported_at', '>=', $start)->whereDate('reported_at', '<=', $end);
        $activities = \App\Models\Activity::whereDate('deadline', '>=', $start)->whereDate('deadline', '<=', $end);
        if ($this->report->technician_id) {
            $tickets->where('assigned_to', $this->report->technician_id);
            $orders->where('assigned_to', $this->report->technician_id);
            $activities->where('assigned_to', $this->report->technician_id);
        }
        $ticketCount = (clone $tickets)->count();
        $resolved = (clone $tickets)->whereIn('status', ['resolved', 'closed'])->count();
        $orderCount = (clone $orders)->count();
        $activityCount = (clone $activities)->count();
        $completedActivities = (clone $activities)->where('status', 'completed')->count();
        $expenditure = \App\Models\Expenditure::whereBetween('expense_date', [$start, $end])->sum('amount');

        return collect([
            ['Report Number', $this->report->report_no],
            ['Report Type', ucfirst($this->report->type)],
            ['Reporting Period', $start->format('Y-m-d').' to '.$end->format('Y-m-d')],
            ['Report Status', ucfirst($this->report->status)],
            ['Prepared By', $this->report->generator?->name ?? 'N/A'],
            ['Technician Filter', $this->report->technician?->name ?? 'All technicians'],
            ['Helpdesk Tickets', $ticketCount],
            ['Tickets Resolved / Closed', $resolved],
            ['Tickets Open', $ticketCount - $resolved],
            ['Maintenance Work Orders', (clone $orders)->where('source', '!=', 'field_service')->count()],
            ['Field Service Activities', (clone $orders)->where('source', 'field_service')->count()],
            ['Field Service Completed / Verified', (clone $orders)->where('source', 'field_service')->whereIn('status', ['completed', 'verified'])->count()],
            ['Maintenance Completed / Verified', (clone $orders)->where('source', '!=', 'field_service')->whereIn('status', ['completed', 'verified'])->count()],
            ['Department Activities', $activityCount],
            ['Activities Completed', $completedActivities],
            ['New ICT Assets', \App\Models\Asset::whereBetween('created_at', [$start, $end])->count()],
            ['ERP Incidents', \App\Models\ErpIncident::whereDate('reported_at', '>=', $start)->whereDate('reported_at', '<=', $end)->count()],
            ['Recorded ICT Expenditure (ETB)', (float) $expenditure],
        ]);
    }

    public function headings(): array { return ['Executive Indicator', 'Reported Value']; }
    public function title(): string { return 'Management Overview'; }
    public function styles(Worksheet $sheet): ?array
    {
        return [1 => ['font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']], 'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => '1E3A8A']]]];
    }
}

class KpiSheet implements FromCollection, WithHeadings, WithTitle, WithStyles, ShouldAutoSize
{
    public function __construct(protected Report $report) {}

    public function collection(): Enumerable
    {
        return collect($this->report->snapshot_json)->map(function ($metric, $key) {
            return [
                ucwords(str_replace('_', ' ', $key)),
                $metric['value'] === null ? 'No Data' : (is_numeric($metric['value']) ? number_format($metric['value'], 2) : $metric['value']),
                $metric['definition'],
                $metric['scope'],
                $metric['data_quality'],
            ];
        })->values();
    }

    public function headings(): array
    {
        return ['KPI Metric', 'Value', 'Definition', 'Scope', 'Data Quality'];
    }

    public function title(): string { return 'Executive Summary'; }

    public function styles(Worksheet $sheet): ?array
    {
        return [1 => ['font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']], 'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => '2563EB']]]];
    }
}

class ActivitiesSheet implements FromCollection, WithHeadings, WithTitle, WithStyles, ShouldAutoSize
{
    public function __construct(protected Report $report) {}
    public function collection(): Enumerable { return \App\Models\Activity::with('assignee')->whereBetween('created_at', [$this->report->period_start, $this->report->period_end])->when($this->report->technician_id, fn ($q) => $q->where('assigned_to', $this->report->technician_id))->get()->map(fn($a) => [$a->reference_no, $a->title, $a->assignee?->name ?? 'Unassigned', $a->status, $a->progress_pct . '%', $a->deadline?->format('Y-m-d')]); }
    public function headings(): array { return ['Reference', 'Title', 'Assigned Technician', 'Status', 'Progress', 'Deadline']; }
    public function title(): string { return 'ICT Activities'; }
    public function styles(Worksheet $sheet): ?array { return [1 => ['font' => ['bold' => true], 'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => 'DBEAFE']]]]; }
}


class FieldServiceSheet implements FromCollection, WithHeadings, WithTitle, WithStyles, ShouldAutoSize
{
    public function __construct(protected Report $report) {}

    public function collection(): Enumerable
    {
        return \App\Models\WorkOrder::with(['asset', 'assignee'])
            ->where('source', 'field_service')
            ->whereDate('reported_at', '>=', $this->report->period_start)
            ->whereDate('reported_at', '<=', $this->report->period_end)
            ->when($this->report->technician_id, fn ($query) => $query->where('assigned_to', $this->report->technician_id))
            ->orderBy('reported_at')
            ->get()
            ->map(fn ($work) => [
                $work->wo_number,
                $work->reported_at?->format('Y-m-d H:i'),
                $work->asset?->name ?? 'N/A',
                ucfirst($work->type),
                $work->problem,
                $work->work_performed,
                $work->assignee?->name ?? 'Unassigned',
                $work->downtime_minutes,
                ucfirst(str_replace('_', ' ', $work->status)),
            ]);
    }

    public function headings(): array
    {
        return ['Work Order', 'Date', 'Asset', 'Type', 'Problem', 'Work Performed', 'Technician', 'Downtime (min)', 'Status'];
    }

    public function title(): string { return 'Field Service Activity'; }

    public function styles(Worksheet $sheet): ?array
    {
        return [1 => ['font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']], 'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => '1E40AF']]]];
    }
}


class MaintenanceSheet implements FromCollection, WithHeadings, WithTitle, WithStyles, ShouldAutoSize
{
    public function __construct(protected Report $report) {}

    public function collection(): Enumerable
    {
        return \App\Models\WorkOrder::with(['asset', 'assignee'])
            ->where(function ($query) { $query->whereNull('source')->orWhere('source', '!=', 'field_service'); })
            ->whereDate('reported_at', '>=', $this->report->period_start)
            ->whereDate('reported_at', '<=', $this->report->period_end)
            ->when($this->report->technician_id, fn ($query) => $query->where('assigned_to', $this->report->technician_id))
            ->orderBy('reported_at')->get()
            ->map(fn ($work) => [
                $work->wo_number,
                $work->reported_at?->format('Y-m-d H:i'),
                $work->asset?->name ?? 'N/A',
                ucfirst($work->type),
                $work->problem,
                $work->work_performed,
                $work->assignee?->name ?? 'Unassigned',
                $work->downtime_minutes,
                ucfirst(str_replace('_', ' ', $work->status)),
            ]);
    }

    public function headings(): array
    {
        return ['Work Order', 'Reported At', 'Asset', 'Type', 'Problem', 'Work Performed', 'Assigned Technician', 'Downtime (min)', 'Status'];
    }

    public function title(): string { return 'Maintenance Work Orders'; }
    public function styles(Worksheet $sheet): ?array
    {
        return [1 => ['font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']], 'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => '1E40AF']]]];
    }
}

class TicketsSheet implements FromCollection, WithHeadings, WithTitle, WithStyles, ShouldAutoSize
{
    public function __construct(protected Report $report) {}
    public function collection(): Enumerable
    {
        return \App\Models\Ticket::with(['requester', 'category', 'assignee', 'department', 'location'])
            ->whereDate('reported_at', '>=', $this->report->period_start)
            ->whereDate('reported_at', '<=', $this->report->period_end)
            ->when($this->report->technician_id, fn ($q) => $q->where('assigned_to', $this->report->technician_id))
            ->orderBy('reported_at')->get()
            ->map(fn ($t) => [$t->ticket_no, $t->reported_at?->format('Y-m-d H:i'), $t->requester?->name ?? 'N/A', $t->department?->name ?? 'N/A', $t->location?->name ?? 'N/A', $t->category?->name ?? 'N/A', $t->description, $t->root_cause ?? '', $t->resolution ?? '', $t->assignee?->name ?? 'Unassigned', ucfirst($t->priority), ucfirst(str_replace('_', ' ', $t->status))]);
    }
    public function headings(): array { return ['Ticket No', 'Reported At', 'Requester', 'Department', 'Location', 'Category', 'Issue Description', 'Root Cause', 'Solution / Resolution', 'Assigned Technician', 'Priority', 'Status']; }
    public function title(): string { return 'Helpdesk Tickets'; }
    public function styles(Worksheet $sheet): ?array { return [1 => ['font' => ['bold' => true], 'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => 'DBEAFE']]]]; }
}

class InventorySheet implements FromCollection, WithHeadings, WithTitle, WithStyles, ShouldAutoSize
{
    public function __construct(protected Report $report) {}
    public function collection(): Enumerable { return \App\Models\InventoryItem::with('category')->get()->map(fn($i) => [$i->item_code, $i->name, $i->category->name, $i->qty_on_hand, $i->min_stock, $i->unit_cost]); }
    public function headings(): array { return ['Item Code', 'Name', 'Category', 'On Hand', 'Min Stock', 'Unit Cost (ETB)']; }
    public function title(): string { return 'Inventory Status'; }
    public function styles(Worksheet $sheet): ?array { return [1 => ['font' => ['bold' => true], 'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => 'DBEAFE']]]]; }
}

class BudgetSheet implements FromCollection, WithHeadings, WithTitle, WithStyles, ShouldAutoSize
{
    public function __construct(protected Report $report) {}
    public function collection(): Enumerable { return \App\Models\Budget::where('fiscal_year', $this->report->period_start->year)->get()->map(fn($b) => [$b->category, $b->allocated_amount, $b->totalSpent(), $b->remaining(), $b->utilizationPercentage() . '%']); }
    public function headings(): array { return ['Category', 'Allocated', 'Spent', 'Remaining', 'Utilization']; }
    public function title(): string { return 'Budget & Expenditure'; }
    public function styles(Worksheet $sheet): ?array { return [1 => ['font' => ['bold' => true], 'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => 'DBEAFE']]]]; }
}

class ErpSheet implements FromCollection, WithHeadings, WithTitle, WithStyles, ShouldAutoSize
{
    public function __construct(protected Report $report) {}
    public function collection(): Enumerable { 
        return \App\Models\ErpIncident::whereDate('reported_at', '>=', $this->report->period_start)->whereDate('reported_at', '<=', $this->report->period_end)
            ->get()->map(fn($i) => [$i->reported_at->format('Y-m-d'), $i->module, $i->description, $i->solution ?? $i->status]); 
    }
    public function headings(): array { return ['Date', 'Module', 'Description', 'Solution / Status']; }
    public function title(): string { return 'ERP Incidents'; }
    public function styles(Worksheet $sheet): ?array { return [1 => ['font' => ['bold' => true], 'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => 'DBEAFE']]]]; }
}


class TechnicianPerformanceSheet implements FromCollection, WithHeadings, WithTitle, WithStyles, ShouldAutoSize
{
    public function __construct(protected Report $report) {}

    public function collection(): Enumerable
    {
        $ticketIds = \App\Models\Ticket::whereDate('reported_at', '>=', $this->report->period_start)->whereDate('reported_at', '<=', $this->report->period_end)
            ->when($this->report->technician_id, fn ($q) => $q->where('assigned_to', $this->report->technician_id))->pluck('assigned_to');
        $workOrderIds = \App\Models\WorkOrder::whereDate('reported_at', '>=', $this->report->period_start)->whereDate('reported_at', '<=', $this->report->period_end)
            ->when($this->report->technician_id, fn ($q) => $q->where('assigned_to', $this->report->technician_id))->pluck('assigned_to');
        $activityIds = \App\Models\Activity::whereDate('deadline', '>=', $this->report->period_start)->whereDate('deadline', '<=', $this->report->period_end)
            ->when($this->report->technician_id, fn ($q) => $q->where('assigned_to', $this->report->technician_id))->pluck('assigned_to');

        return \App\Models\User::whereIn('id', collect($ticketIds)->merge($workOrderIds)->merge($activityIds)->filter()->unique())
            ->orderBy('name')->get()->map(function ($user) {
                $tickets = \App\Models\Ticket::where('assigned_to', $user->id)->whereDate('reported_at', '>=', $this->report->period_start)->whereDate('reported_at', '<=', $this->report->period_end);
                $orders = \App\Models\WorkOrder::where('assigned_to', $user->id)->whereDate('reported_at', '>=', $this->report->period_start)->whereDate('reported_at', '<=', $this->report->period_end);
                $activities = \App\Models\Activity::where('assigned_to', $user->id)->whereDate('deadline', '>=', $this->report->period_start)->whereDate('deadline', '<=', $this->report->period_end);
                return [
                    $user->name,
                    (clone $tickets)->count(),
                    (clone $tickets)->whereIn('status', ['resolved', 'closed'])->count(),
                    (clone $tickets)->whereNotIn('status', ['resolved', 'closed'])->count(),
                    (clone $orders)->count(),
                    (clone $orders)->whereIn('status', ['completed', 'verified'])->count(),
                    (clone $activities)->count(),
                    (clone $activities)->where('status', 'completed')->count(),
                    (clone $orders)->sum('downtime_minutes'),
                    (clone $orders)->sum(\DB::raw('labor_cost + parts_cost + service_cost')),
                ];
            });
    }

    public function headings(): array
    {
        return ['Technician', 'Tickets Assigned', 'Tickets Resolved', 'Tickets Open', 'Work Orders', 'Maintenance Completed', 'Activities Assigned', 'Activities Completed', 'Downtime (min)', 'Maintenance Cost (ETB)'];
    }

    public function title(): string { return 'Technician Performance'; }

    public function styles(Worksheet $sheet): ?array
    {
        return [1 => ['font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']], 'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => '2563EB']]]];
    }
}
