<?php
namespace App\Models; use Illuminate\Database\Eloquent\Model;
class PurchaseRequestItem extends Model {
    protected $fillable = ['purchase_request_id','item_code','description','quantity','unit_price'];
    protected $casts = ['unit_price'=>'decimal:2']; }
