<?php
namespace App\Exports;

use App\Models\Report;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ReportExport implements WithMultipleSheets
{
    public function __construct(protected Report $report) {}

    public function sheets(): array
    {
        return [
            new KpiSheet($this->report),
            new ActivitiesSheet($this->report),
            new TicketsSheet($this->report),
            new InventorySheet($this->report),
            new BudgetSheet($this->report),
            new ErpSheet($this->report),
            new TechnicianPerformanceSheet($this->report),
        ];
    }
}

class KpiSheet implements FromCollection, WithHeadings, WithTitle, WithStyles, ShouldAutoSize
{
    public function __construct(protected Report $report) {}

    public function collection()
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

    public function styles(Worksheet $sheet)
    {
        return [1 => ['font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']], 'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => '2563EB']]]];
    }
}

class ActivitiesSheet implements FromCollection, WithHeadings, WithTitle, WithStyles, ShouldAutoSize
{
    public function __construct(protected Report $report) {}
    public function collection() { return \App\Models\Activity::whereBetween('created_at', [$this->report->period_start, $this->report->period_end])->get()->map(fn($a) => [$a->reference_no, $a->title, $a->status, $a->progress_pct . '%', $a->deadline?->format('Y-m-d')]); }
    public function headings(): array { return ['Reference', 'Title', 'Status', 'Progress', 'Deadline']; }
    public function title(): string { return 'ICT Activities'; }
    public function styles(Worksheet $sheet) { return [1 => ['font' => ['bold' => true], 'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => 'DBEAFE']]]]; }
}

class TicketsSheet implements FromCollection, WithHeadings, WithTitle, WithStyles, ShouldAutoSize
{
    public function __construct(protected Report $report) {}
    public function collection() { return \App\Models\Ticket::whereDate('reported_at', '>=', $this->report->period_start)->whereDate('reported_at', '<=', $this->report->period_end)->with(['requester', 'category'])->get()->map(fn($t) => [$t->ticket_no, $t->requester->name, $t->category->name, $t->priority, $t->status]); }
    public function headings(): array { return ['Ticket No', 'Requester', 'Category', 'Priority', 'Status']; }
    public function title(): string { return 'Helpdesk Tickets'; }
    public function styles(Worksheet $sheet) { return [1 => ['font' => ['bold' => true], 'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => 'DBEAFE']]]]; }
}

class InventorySheet implements FromCollection, WithHeadings, WithTitle, WithStyles, ShouldAutoSize
{
    public function __construct(protected Report $report) {}
    public function collection() { return \App\Models\InventoryItem::with('category')->get()->map(fn($i) => [$i->item_code, $i->name, $i->category->name, $i->qty_on_hand, $i->min_stock, $i->unit_cost]); }
    public function headings(): array { return ['Item Code', 'Name', 'Category', 'On Hand', 'Min Stock', 'Unit Cost (ETB)']; }
    public function title(): string { return 'Inventory Status'; }
    public function styles(Worksheet $sheet) { return [1 => ['font' => ['bold' => true], 'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => 'DBEAFE']]]]; }
}

class BudgetSheet implements FromCollection, WithHeadings, WithTitle, WithStyles, ShouldAutoSize
{
    public function __construct(protected Report $report) {}
    public function collection() { return \App\Models\Budget::where('fiscal_year', $this->report->period_start->year)->get()->map(fn($b) => [$b->category, $b->allocated_amount, $b->totalSpent(), $b->remaining(), $b->utilizationPercentage() . '%']); }
    public function headings(): array { return ['Category', 'Allocated', 'Spent', 'Remaining', 'Utilization']; }
    public function title(): string { return 'Budget & Expenditure'; }
    public function styles(Worksheet $sheet) { return [1 => ['font' => ['bold' => true], 'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => 'DBEAFE']]]]; }
}

class ErpSheet implements FromCollection, WithHeadings, WithTitle, WithStyles, ShouldAutoSize
{
    public function __construct(protected Report $report) {}
    public function collection() { 
        return \App\Models\ErpIncident::whereDate('reported_at', '>=', $this->report->period_start)->whereDate('reported_at', '<=', $this->report->period_end)
            ->get()->map(fn($i) => [$i->reported_at->format('Y-m-d'), $i->module, $i->description, $i->solution ?? $i->status]); 
    }
    public function headings(): array { return ['Date', 'Module', 'Description', 'Solution / Status']; }
    public function title(): string { return 'ERP Incidents'; }
    public function styles(Worksheet $sheet) { return [1 => ['font' => ['bold' => true], 'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => 'DBEAFE']]]]; }
}


class TechnicianPerformanceSheet implements FromCollection, WithHeadings, WithTitle, WithStyles, ShouldAutoSize
{
    public function __construct(protected Report $report) {}

    public function collection()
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

    public function styles(Worksheet $sheet)
    {
        return [1 => ['font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']], 'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => '2563EB']]]];
    }
}
