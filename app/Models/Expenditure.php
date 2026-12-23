<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Expenditure extends Model
{
    protected $fillable = [
        'budget_id', 'project_id', 'category', 'amount', 'expense_date', 
        'description', 'reference_type', 'reference_id', 'user_id'
    ];

    protected $casts = [
        'expense_date' => 'date', 
        'amount' => 'decimal:2'
    ];

    public function budget() { return $this->belongsTo(Budget::class); }
    
    // This is the missing relationship causing the error
    public function project() { return $this->belongsTo(Project::class, 'project_id'); }
    
    public function user() { return $this->belongsTo(User::class); }
}
