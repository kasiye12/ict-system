<?php
namespace App\Models; use Illuminate\Database\Eloquent\Model;
class WorkOrderPart extends Model {
    protected $fillable = ['work_order_id','inventory_item_id','quantity','unit_cost','stock_transaction_id'];
    public function workOrder() { return $this->belongsTo(WorkOrder::class); }
    public function item() { return $this->belongsTo(InventoryItem::class,'inventory_item_id'); } }
