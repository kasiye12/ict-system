<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class AssetDisposal extends Model
{
    protected $fillable = ['asset_id', 'disposal_date', 'method', 'residual_value', 'reason', 'approved_by'];
    protected $casts = ['disposal_date' => 'date', 'residual_value' => 'decimal:2'];

    public function asset() { return $this->belongsTo(Asset::class); }
    public function approver() { return $this->belongsTo(User::class, 'approved_by'); }
}
