<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Project extends Model {
    protected $fillable = ['name', 'code', 'site_location'];
    public function expenditures() { return $this->hasMany(Expenditure::class); }
}
