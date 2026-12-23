<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class PurchaseOrderItem extends Model
{
    protected $fillable = ['purchase_order_id', 'item_name', 'quantity', 'unit_price', 'total_price', 'type'];
    protected $casts = ['unit_price' => 'decimal:2', 'total_price' => 'decimal:2'];

    public function purchaseOrder() { return $this->belongsTo(PurchaseOrder::class); }
}
