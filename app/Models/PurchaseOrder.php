<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class PurchaseOrder extends Model
{
    protected $fillable = ['po_number', 'supplier_id', 'project_id', 'requested_by', 'status', 'total_amount', 'expected_delivery', 'notes'];
    protected $casts = ['expected_delivery' => 'date', 'total_amount' => 'decimal:2'];

    public function supplier() { return $this->belongsTo(Supplier::class); }
    public function project() { return $this->belongsTo(Project::class); }
    public function requester() { return $this->belongsTo(User::class, 'requested_by'); }
    public function items() { return $this->hasMany(PurchaseOrderItem::class); }

    public static function nextNumber(): string
    {
        $year = now()->year;
        $count = static::whereYear('created_at', $year)->count() + 1;
        return sprintf('PO-%s-%05d', $year, $count);
    }
}
