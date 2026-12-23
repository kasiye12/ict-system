<?php
namespace App\Models; use Illuminate\Database\Eloquent\Model;
class WorkPlan extends Model {
    protected $fillable = ['period_type','period_start','period_end','fiscal_year','status','created_by'];
    protected $casts = ['period_start'=>'date','period_end'=>'date'];
    public function activities() { return $this->hasMany(Activity::class); }
    public function creator() { return $this->belongsTo(User::class,'created_by'); } }
