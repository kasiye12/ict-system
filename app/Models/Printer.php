<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Printer extends Model
{
    protected $fillable = ['asset_id', 'device_type', 'brand', 'model', 'serial_no', 'compatible_toners', 'location'];
    protected $casts = ['compatible_toners' => 'array'];

    public function asset() { return $this->belongsTo(Asset::class); }
    public function transactions() { return $this->hasMany(PrinterTransaction::class); }
}
