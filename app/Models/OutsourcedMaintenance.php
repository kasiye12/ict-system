<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OutsourcedMaintenance extends Model
{
    protected $fillable = [
        'asset_id', 'vendor_name', 'vendor_contact', 'contract_reference',
        'work_scope', 'requested_at', 'scheduled_start', 'scheduled_end',
        'status', 'quotation_amount', 'approved_amount', 'actual_cost',
        'invoice_number', 'payment_status', 'paid_amount', 'notes', 'created_by'
    ];

    protected $casts = [
        'requested_at' => 'date',
        'scheduled_start' => 'date',
        'scheduled_end' => 'date',
        'quotation_amount' => 'decimal:2',
        'approved_amount' => 'decimal:2',
        'actual_cost' => 'decimal:2',
        'paid_amount' => 'decimal:2',
    ];

    public function asset() { return $this->belongsTo(Asset::class); }
    public function creator() { return $this->belongsTo(User::class, 'created_by'); }
    public function balanceDue(): float { return max(0, (float) $this->actual_cost - (float) $this->paid_amount); }
}
