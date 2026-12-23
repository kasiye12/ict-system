<?php
namespace App\Models; use Illuminate\Database\Eloquent\Model;
class StockTransaction extends Model {
    protected $fillable = ['txn_no','inventory_item_id','type','direction','quantity','unit_cost','balance_after','reference_type','reference_id','destination','reason','user_id'];
    protected $casts = ['unit_cost'=>'decimal:2'];
    public function item() { return $this->belongsTo(InventoryItem::class,'inventory_item_id'); }
    public function user() { return $this->belongsTo(User::class); }
    public static function nextNumber(): string {
        $year = now()->year;
        $n = static::whereYear('created_at', $year)->count() + 1;
        return sprintf('STX-%s-%06d', $year, $n); } }
