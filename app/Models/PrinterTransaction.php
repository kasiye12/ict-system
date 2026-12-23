<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PrinterTransaction extends Model
{
    protected $fillable = ['printer_id', 'type', 'inventory_item_id', 'quantity', 'technician_id', 'cost', 'counter_reading', 'notes'];

    public function printer() { return $this->belongsTo(Printer::class); }
    public function item() { return $this->belongsTo(InventoryItem::class, 'inventory_item_id'); }
    public function technician() { return $this->belongsTo(User::class, 'technician_id'); }
}
