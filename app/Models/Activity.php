<?php
namespace App\Models; use Illuminate\Database\Eloquent\Model;
class Activity extends Model {
    protected $fillable = ['reference_no','work_plan_id','activity_category_id','title','description','assigned_to','department_id','project_id','planned_start','deadline','priority','expected_result','actual_work','progress_pct','actual_completion','status','challenges','recommendations'];
    protected $casts = ['planned_start'=>'date','deadline'=>'date','actual_completion'=>'date','progress_pct'=>'integer'];
    public function workPlan() { return $this->belongsTo(WorkPlan::class); }
    public function category() { return $this->belongsTo(ActivityCategory::class,'activity_category_id'); }
    public function assignee() { return $this->belongsTo(User::class,'assigned_to'); }
    public function project() { return $this->belongsTo(Project::class); }
    public function updates() { return $this->hasMany(ActivityUpdate::class); }
    public static function nextReference(): string {
        $year = now()->year;
        $n = static::whereYear('created_at', $year)->count() + 1;
        return sprintf('ACT-%s-%05d', $year, $n); } }
