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
use App\Models\OutsourcedMaintenance;
use Carbon\Carbon;

class KpiService
{
    public function __construct(public Carbon $start, public Carbon $end, public ?int $departmentId = null) {}

    private function scopeDepartment($query)
    {
        return $query->when($this->departmentId, fn ($q) => $q->where('department_id', $this->departmentId));
    }

    private function metric(float|int|null $value, string $definition, string $scope, string $quality = 'complete'): array
    {
        return ['value' => $value, 'definition' => $definition, 'scope' => $scope, 'data_quality' => $value === null ? 'missing' : $quality];
    }

    public function activityCompletionRate(): array
    {
        $total = $this->scopeDepartment(Activity::whereBetween('deadline', [$this->start, $this->end]))->count();
        $done = $this->scopeDepartment(Activity::whereBetween('deadline', [$this->start, $this->end]))->where('status', 'completed')->count();
        $pct = $total > 0 ? round($done / $total * 100, 2) : null;
        return $this->metric($pct, 'Completed ÷ total planned × 100', "Deadline in period");
    }

    public function maintenanceCompletionRate(): array
    {
        $workOrders = fn () => WorkOrder::whereBetween('scheduled_at', [$this->start, $this->end])
            ->when($this->departmentId, fn ($q) => $q->whereHas('asset', fn ($asset) => $asset->where('department_id', $this->departmentId)));
        $due = $workOrders()->count();
        $done = $workOrders()->whereIn('status', ['completed', 'verified'])->count();
        $pct = $due > 0 ? round($done / $due * 100, 2) : null;
        return $this->metric($pct, 'Completed ÷ due × 100', 'Work orders scheduled in period');
    }

    public function ticketResolutionRate(): array
    {
        $received = $this->scopeDepartment(Ticket::whereBetween('reported_at', [$this->start, $this->end]))->count();
        $resolved = $this->scopeDepartment(Ticket::whereBetween('resolved_at', [$this->start, $this->end]))->count();
        $backlog = $this->scopeDepartment(Ticket::where('reported_at', '<', $this->start))->whereNull('resolved_at')->count();
        $pct = $received > 0 ? round($resolved / $received * 100, 2) : null;
        return array_merge($this->metric($pct, 'Resolved ÷ received × 100', 'Tickets in period'), ['opening_backlog' => $backlog]);
    }

    public function avgResolutionTime(): array
    {
        $tickets = $this->scopeDepartment(Ticket::whereBetween('resolved_at', [$this->start, $this->end]))->whereNotNull('reported_at')->get();
        if ($tickets->isEmpty()) return $this->metric(null, 'Total time ÷ resolved', 'No resolved tickets', 'missing');
        $totalMin = $tickets->sum(fn($t) => $t->reported_at->diffInMinutes($t->resolved_at));
        return $this->metric(round($totalMin / $tickets->count(), 2), 'Average elapsed minutes per resolved ticket', 'Wall-clock time');
    }

    public function stockClosingBalance(): array
    {
        // Inventory items are shared centrally; no department ownership is stored.
        if ($this->departmentId) {
            return $this->metric(null, 'Inventory is centrally managed; department allocation is not configured', 'Unavailable for department view', 'missing');
        }
        $inQuery = StockTransaction::whereBetween('created_at', [$this->start, $this->end])->where('direction', 'in');
        $in = $inQuery->sum('quantity');
        $out = StockTransaction::whereBetween('created_at', [$this->start, $this->end])->where('direction', 'out')->sum('quantity');
        $opening = StockTransaction::where('created_at', '<', $this->start)->orderByDesc('id')->get()->groupBy('inventory_item_id')->map(fn($g) => $g->first()->balance_after)->sum();
        return $this->metric($opening + $in - $out, 'Opening + receipts − issues', 'All inventory items');
    }

    public function budgetUtilization(): array
    {
        if ($this->departmentId) return $this->metric(null, 'Department-level budget allocation is not configured', 'Budget report unavailable for department view', 'missing');
        $totalAllocated = Budget::where('fiscal_year', $this->start->year)->sum('allocated_amount');
        $spent = Expenditure::whereBetween('expense_date', [$this->start, $this->end])->sum('amount');
        $pct = $totalAllocated > 0 ? round(($spent / $totalAllocated) * 100, 2) : null;
        return array_merge($this->metric($pct, 'Actual expenditure ÷ approved budget × 100', "Fiscal year {$this->start->year}"), ['allocated' => $totalAllocated, 'spent' => $spent]);
    }

    public function cctvOperationalRate(): array
    {
        $total = CctvCamera::when($this->departmentId, fn ($q) => $q->whereHas('asset', fn ($a) => $a->where('department_id', $this->departmentId)))->count();
        $operational = CctvCamera::where('status', 'operational')->when($this->departmentId, fn ($q) => $q->whereHas('asset', fn ($a) => $a->where('department_id', $this->departmentId)))->count();
        $pct = $total > 0 ? round($operational / $total * 100, 2) : null;
        return $this->metric($pct, 'Operational ÷ total cameras × 100', 'All CCTV cameras');
    }

    // UPDATED: ERP Availability & Resolution
    public function erpSupportRate(): array
    {
        $total = ErpIncident::whereBetween('reported_at', [$this->start, $this->end])->when($this->departmentId, fn ($q) => $q->where('department_id', $this->departmentId))->count();
        $resolved = ErpIncident::whereBetween('reported_at', [$this->start, $this->end])->whereIn('status', ['resolved', 'closed'])->when($this->departmentId, fn ($q) => $q->where('department_id', $this->departmentId))->count();
        $pct = $total > 0 ? round($resolved / $total * 100, 2) : null;
        return array_merge(
            $this->metric($pct, 'Resolved ÷ total incidents × 100', 'ERP incidents in period'),
            ['total' => $total, 'resolved' => $resolved]
        );
    }


    public function outsourcedMaintenanceCost(): array
    {
        $query = OutsourcedMaintenance::whereBetween('requested_at', [$this->start->toDateString(), $this->end->toDateString()]);
        if ($this->departmentId) {
            $query->whereHas('asset', fn ($asset) => $asset->where('department_id', $this->departmentId));
        }
        $records = (clone $query)->count();
        $actual = (float) (clone $query)->sum('actual_cost');
        $paid = (float) (clone $query)->sum('paid_amount');
        $approved = (float) (clone $query)->sum('approved_amount');
        return array_merge(
            $this->metric($actual, 'Sum of actual outsourced maintenance costs', 'Outsourced maintenance requested in period'),
            ['records' => $records, 'approved' => $approved, 'paid' => $paid, 'outstanding' => max(0, $actual - $paid)]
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
            'outsourced_maintenance_cost' => $this->outsourcedMaintenanceCost(),
        ];
    }
}
