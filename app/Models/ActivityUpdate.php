<?php
namespace App\Models; use Illuminate\Database\Eloquent\Model;
class ActivityUpdate extends Model {
    protected $fillable = ['activity_id','user_id','progress_pct','notes'];
    public function activity() { return $this->belongsTo(Activity::class); } }
