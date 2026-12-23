<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class AssetTransfer extends Model
{
    protected $fillable = [
        'asset_id', 'from_location', 'to_location', 'from_user_id', 
        'to_user_id', 'transfer_date', 'reason', 'approved_by'
    ];
    protected $casts = ['transfer_date' => 'date'];

    public function asset() { return $this->belongsTo(Asset::class); }
    public function fromUser() { return $this->belongsTo(User::class, 'from_user_id'); }
    public function toUser() { return $this->belongsTo(User::class, 'to_user_id'); }
    public function approver() { return $this->belongsTo(User::class, 'approved_by'); }
}
