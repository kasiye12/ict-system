<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TicketHistory extends Model
{
    // Explicitly define the table name
    protected $table = 'ticket_history';

    protected $fillable = [
        'ticket_id', 
        'action', 
        'from_status', 
        'to_status', 
        'notes', 
        'user_id'
    ];

    // Relationship to the User who performed the action
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
