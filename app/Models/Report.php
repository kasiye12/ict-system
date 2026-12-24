<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Report extends Model
{
    protected $fillable = [
        'report_no', 'type', 'period_start', 'period_end', 'status',
        'generated_by', 'technician_id', 'approved_by', 'approved_at', 'version', 'snapshot_json'
    ];

    protected $casts = [
        'period_start' => 'date',
        'period_end' => 'date',
        'approved_at' => 'datetime',
        'snapshot_json' => 'array'
    ];

    // The user who generated the report
    public function generator()
    {
        return $this->belongsTo(User::class, 'generated_by');
    }

    // The user who approved the report
    public function technician()
    {
        return $this->belongsTo(User::class, 'technician_id');
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public static function nextNumber(string $type): string
    {
        $year = now()->year;
        $count = static::whereYear('created_at', $year)->count() + 1;
        return sprintf('%s-%s-%05d', strtoupper($type), $year, $count);
    }
}
