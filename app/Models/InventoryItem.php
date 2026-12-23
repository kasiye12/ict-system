<?php
namespace App\Models; use Illuminate\Database\Eloquent\Model;
class InventoryItem extends Model {
    protected $fillable = ['item_code','name','inventory_category_id','brand','model','specifications','unit','qty_on_hand','min_stock','unit_cost','storage_location','default_supplier_id'];
    protected $casts = ['unit_cost'=>'decimal:2'];
    public function category() { return $this->belongsTo(InventoryCategory::class,'inventory_category_id'); }
    public function transactions() { return $this->hasMany(StockTransaction::class); }
    public function isLowStock(): bool { return $this->qty_on_hand <= $this->min_stock; } }
