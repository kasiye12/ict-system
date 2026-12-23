<?php
namespace App\Models; use Illuminate\Database\Eloquent\Model;
class PurchaseRequest extends Model {
    protected $fillable = ['pr_no','requester_id','department_id','budget_category','status','approved_by','approved_at','notes'];
    protected $casts = ['approved_at'=>'datetime'];
    public function items() { return $this->hasMany(PurchaseRequestItem::class); }
    public static function nextNumber(): string {
        $year = now()->year;
        return sprintf('PR-%s-%05d', $year, static::whereYear('created_at',$year)->count()+1); } }
