<?php
namespace App\Models; use Illuminate\Database\Eloquent\Model;
class GoodsReceipt extends Model {
    protected $fillable = ['grn_no','purchase_order_id','received_date','received_by','invoice_ref'];
    protected $casts = ['received_date'=>'date'];
    public function items() { return $this->hasMany(GoodsReceiptItem::class); }
    public function purchaseOrder() { return $this->belongsTo(PurchaseOrder::class); }
    public static function nextNumber(): string {
        $year = now()->year;
        return sprintf('GRN-%s-%05d', $year, static::whereYear('created_at',$year)->count()+1); } }
