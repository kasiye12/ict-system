<?php
namespace App\Models; use Illuminate\Database\Eloquent\Model;
class AssetAssignment extends Model {
    protected $fillable = ['asset_id','user_id','from_date','to_date','reason'];
    protected $casts = ['from_date'=>'date','to_date'=>'date'];
    public function asset() { return $this->belongsTo(Asset::class); }
    public function user() { return $this->belongsTo(User::class); } }
