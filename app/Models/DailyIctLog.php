<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DailyIctLog extends Model
{
    protected $fillable = [
        'report_date', 'ethiopian_date', 'site_department', 'category',
        'task_title', 'work_description', 'status', 'priority', 'hours',
        'it_officer_id', 'it_officer_name', 'requested_by', 'remarks', 'created_by',
    ];

    protected $casts = [
        'report_date' => 'date',
        'hours' => 'decimal:2',
    ];

    public function officer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'it_officer_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
