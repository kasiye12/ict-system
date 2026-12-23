<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Budget extends Model
{
    protected $fillable = ['fiscal_year', 'category', 'allocated_amount', 'description'];

    public function expenditures() { return $this->hasMany(Expenditure::class); }

    public function totalSpent(): float
    {
        return (float) $this->expenditures()->sum('amount');
    }

    public function remaining(): float
    {
        return (float) $this->allocated_amount - $this->totalSpent();
    }

    public function utilizationPercentage(): float
    {
        if ($this->allocated_amount == 0) return 0;
        return round(($this->totalSpent() / $this->allocated_amount) * 100, 2);
    }
}
