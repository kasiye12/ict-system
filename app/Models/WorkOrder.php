<?php
namespace App\Models; use Illuminate\Database\Eloquent\Model;
class WorkOrder extends Model {
    protected $fillable = ['wo_number','asset_id','type','source','problem','diagnosis','reported_at','scheduled_at','assigned_to','work_performed','labor_cost','parts_cost','service_cost','downtime_minutes','status','completed_at','verified_at','verified_by','next_schedule'];
    protected $casts = ['reported_at'=>'datetime','scheduled_at'=>'datetime','completed_at'=>'datetime','verified_at'=>'datetime','next_schedule'=>'date','labor_cost'=>'decimal:2','parts_cost'=>'decimal:2','service_cost'=>'decimal:2'];
    public function asset() { return $this->belongsTo(Asset::class); }
    public function assignee() { return $this->belongsTo(User::class,'assigned_to'); }
    public function parts() { return $this->hasMany(WorkOrderPart::class); }
    public function totalCost(): float { return (float)$this->labor_cost + (float)$this->parts_cost + (float)$this->service_cost; }
    public static function nextNumber(): string {
        $year = now()->year;
        $n = static::whereYear('created_at', $year)->count() + 1;
        return sprintf('WO-%s-%05d', $year, $n); } }
