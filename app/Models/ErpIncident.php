<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ErpIncident extends Model
{
    protected $fillable = [
        'department_id',
        'assigned_to',
        'module', 
        'quantity',
        'description', 
        'solution', 
        'reported_at', 
        'resolved_at', 
        'status'
    ];

    protected $casts = [
        'reported_at' => 'datetime', 
        'resolved_at' => 'datetime'
    ];

    public function assignee()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function department()
    {
        return $this->belongsTo(Department::class, 'department_id');
    }
}
