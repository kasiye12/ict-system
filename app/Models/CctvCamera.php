<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class CctvCamera extends Model {
    protected $fillable = ['asset_id', 'camera_code', 'location', 'ip_address', 'dvr_nvr', 'status'];
    public function asset() { return $this->belongsTo(Asset::class); }
}
