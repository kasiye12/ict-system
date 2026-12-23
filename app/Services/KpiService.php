<?php
namespace App\Services;

use App\Models\Activity;
use App\Models\Budget;
use App\Models\CctvCamera;
use App\Models\ErpIncident;
use App\Models\Expenditure;
use App\Models\StockTransaction;
use App\Models\Ticket;
use App\Models\WorkOrder;
use Carbon\Carbon;

class KpiService
{
    public function __construct(public Carbon $start, public Carbon $end) {}

    private function metric(float|int|null $value, string $definition, string $scope, string $quality = 'complete'): array
    {
        return ['value' => $value, 'definition' => $definition, 'scope' => $scope, 'data_quality' => $value === null ? 'missing' : $quality];
    }

    public function activityCompletionRate(): array
    {
        $total = Activity::whereBetween('deadline', [$this->start, $this->end])->count();
        $done = Activity::whereBetween('deadline', [$this->start, $this->end])->where('status', 'completed')->count();
        $pct = $total > 0 ? round($done / $total * 100, 2) : null;
        return $this->metric($pct, 'Completed ÷ total planned × 100', "Deadline in period");
    }

    public function maintenanceCompletionRate(): array
    {
        $due = WorkOrder::whereBetween('scheduled_at', [$this->start, $this->end])->count();
        $done = WorkOrder::whereBetween('scheduled_at', [$this->start, $this->end])->whereIn('status', ['completed', 'verified'])->count();
        $pct = $due > 0 ? round($done / $due * 100, 2) : null;
        return $this->metric($pct, 'Completed ÷ due × 100', 'Work orders scheduled in period');
    }

    public function ticketResolutionRate(): array
    {
        $received = Ticket::whereBetween('reported_at', [$this->start, $this->end])->count();
        $resolved = Ticket::whereBetween('resolved_at', [$this->start, $this->end])->count();
        $backlog = Ticket::where('reported_at', '<', $this->start)->whereNull('resolved_at')->count();
        $pct = $received > 0 ? round($resolved / $received * 100, 2) : null;
        return array_merge($this->metric($pct, 'Resolved ÷ received × 100', 'Tickets in period'), ['opening_backlog' => $backlog]);
    }

    public function avgResolutionTime(): array
    {
        $tickets = Ticket::whereBetween('resolved_at', [$this->start, $this->end])->whereNotNull('reported_at')->get();
        if ($tickets->isEmpty()) return $this->metric(null, 'Total time ÷ resolved', 'No resolved tickets', 'missing');
        $totalMin = $tickets->sum(fn($t) => $t->reported_at->diffInMinutes($t->resolved_at));
        return $this->metric(round($totalMin / $tickets->count(), 2), 'Average elapsed minutes per resolved ticket', 'Wall-clock time');
    }

    public function stockClosingBalance(): array
    {
        $in = StockTransaction::whereBetween('created_at', [$this->start, $this->end])->where('direction', 'in')->sum('quantity');
        $out = StockTransaction::whereBetween('created_at', [$this->start, $this->end])->where('direction', 'out')->sum('quantity');
        $opening = StockTransaction::where('created_at', '<', $this->start)->orderByDesc('id')->get()->groupBy('inventory_item_id')->map(fn($g) => $g->first()->balance_after)->sum();
        return $this->metric($opening + $in - $out, 'Opening + receipts − issues', 'All inventory items');
    }

    public function budgetUtilization(): array
    {
        $totalAllocated = Budget::where('fiscal_year', $this->start->year)->sum('allocated_amount');
        $spent = Expenditure::whereBetween('expense_date', [$this->start, $this->end])->sum('amount');
        $pct = $totalAllocated > 0 ? round(($spent / $totalAllocated) * 100, 2) : null;
        return array_merge($this->metric($pct, 'Actual expenditure ÷ approved budget × 100', "Fiscal year {$this->start->year}"), ['allocated' => $totalAllocated, 'spent' => $spent]);
    }

    public function cctvOperationalRate(): array
    {
        $total = CctvCamera::count();
        $operational = CctvCamera::where('status', 'operational')->count();
        $pct = $total > 0 ? round($operational / $total * 100, 2) : null;
        return $this->metric($pct, 'Operational ÷ total cameras × 100', 'All CCTV cameras');
    }

    // UPDATED: ERP Availability & Resolution
    public function erpSupportRate(): array
    {
        $total = ErpIncident::whereBetween('reported_at', [$this->start, $this->end])->count();
        $resolved = ErpIncident::whereBetween('reported_at', [$this->start, $this->end])->whereIn('status', ['resolved', 'closed'])->count();
        $pct = $total > 0 ? round($resolved / $total * 100, 2) : null;
        return array_merge(
            $this->metric($pct, 'Resolved ÷ total incidents × 100', 'ERP incidents in period'),
            ['total' => $total, 'resolved' => $resolved]
        );
    }

    public function summary(): array
    {
        return [
            'activity_completion_rate' => $this->activityCompletionRate(),
            'maintenance_completion_rate' => $this->maintenanceCompletionRate(),
            'ticket_resolution_rate' => $this->ticketResolutionRate(),
            'avg_resolution_time' => $this->avgResolutionTime(),
            'stock_closing_balance' => $this->stockClosingBalance(),
            'cctv_operational_rate' => $this->cctvOperationalRate(),
            'erp_support_rate' => $this->erpSupportRate(),
            'budget_utilization' => $this->budgetUtilization(),
        ];
    }
}
