<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class ProjectProgressSetting extends Model { protected $guarded = []; protected $casts=['increment_paused'=>'boolean']; public function project(){return $this->belongsTo(Project::class);} }
