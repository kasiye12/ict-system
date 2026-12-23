<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ComputerSpec extends Model
{
    protected $fillable = [
        'asset_id', 'processor', 'ram_size', 'storage_type', 
        'storage_size', 'operating_system', 'ip_address', 
        'mac_address', 'hostname'
    ];

    public function asset() { return $this->belongsTo(Asset::class); }
}
