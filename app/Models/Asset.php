<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Carbon\Carbon;

class Asset extends Model {
    use SoftDeletes;

    protected $fillable = [
        'asset_code', 'name', 'asset_category_id', 'brand', 'model',
        'serial_no', 'specifications', 'purchase_date', 'purchase_cost',
        'supplier_id', 'purchase_reference', 'warranty_end', 'custodian_id',
        'department_id', 'location_id', 'condition', 'status',
        'installation_date', 'disposal_date', 'last_maintenance_date', 'maintenance_interval_days'
    ];

    protected $casts = [
        'purchase_date' => 'date',
        'warranty_end' => 'date',
        'installation_date' => 'date',
        'disposal_date' => 'date',
        'last_maintenance_date' => 'date',
        'purchase_cost' => 'decimal:2',
    ];

    public function category() { return $this->belongsTo(AssetCategory::class, 'asset_category_id'); }
    public function supplier() { return $this->belongsTo(Supplier::class); }
    public function custodian() { return $this->belongsTo(User::class, 'custodian_id'); }
    public function department() { return $this->belongsTo(Department::class); }
    public function location() { return $this->belongsTo(Location::class); }
    public function assignments() { return $this->hasMany(AssetAssignment::class); }
    public function workOrders() { return $this->hasMany(WorkOrder::class); }
    public function transfers() { return $this->hasMany(AssetTransfer::class); }
    public function computerSpec() { return $this->hasOne(ComputerSpec::class); }
    public function disposals() { return $this->hasMany(AssetDisposal::class); }

    // HELPER: Check if PM is due
    public function isMaintenanceDue(): bool
    {
        if (!$this->last_maintenance_date) return true;
        $nextDue = $this->last_maintenance_date->copy()->addDays($this->maintenance_interval_days);
        return now()->gte($nextDue);
    }

    // HELPER: Get days until next maintenance (or overdue)
    public function daysUntilMaintenance(): int
    {
        if (!$this->last_maintenance_date) return 0;
        $nextDue = $this->last_maintenance_date->copy()->addDays($this->maintenance_interval_days);
        return (int) now()->diffInDays($nextDue, false);
    }
}
