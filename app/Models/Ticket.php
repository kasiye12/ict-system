<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    protected $fillable = [
        'ticket_no', 'requester_id', 'department_id', 'location_id',
        'ticket_category_id', 'description', 'priority', 'impact',
        'reported_at', 'assigned_to', 'responded_at', 'resolved_at',
        'status', 'root_cause', 'resolution', 'user_confirmed_at', 'closed_at',
        'satisfaction_rating' // Added for CSAT
    ];

    protected $casts = [
        'reported_at' => 'datetime', 
        'responded_at' => 'datetime',
        'resolved_at' => 'datetime', 
        'user_confirmed_at' => 'datetime',
        'closed_at' => 'datetime',
    ];

    public function requester() { return $this->belongsTo(User::class, 'requester_id'); }
    public function assignee() { return $this->belongsTo(User::class, 'assigned_to'); }
    public function category() { return $this->belongsTo(TicketCategory::class, 'ticket_category_id'); }
    public function history() { return $this->hasMany(TicketHistory::class); }
    
    // These were missing:
    public function department() { return $this->belongsTo(Department::class); }
    public function location() { return $this->belongsTo(Location::class); }

    public static function nextNumber(): string
    {
        $year = now()->year;
        $count = static::whereYear('created_at', $year)->count() + 1;
        return sprintf('TKT-%s-%05d', $year, $count);
    }
}
