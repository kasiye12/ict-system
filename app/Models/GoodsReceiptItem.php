<?php
namespace App\Models; use Illuminate\Database\Eloquent\Model;
class GoodsReceiptItem extends Model {
    protected $fillable = ['goods_receipt_id','inventory_item_id','description','qty_ordered','qty_received','unit_cost','disposition','asset_id'];
    protected $casts = ['unit_cost'=>'decimal:2']; }
