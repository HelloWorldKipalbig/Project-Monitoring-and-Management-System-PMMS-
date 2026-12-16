<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class ProjectProgress extends Model { protected $guarded = []; protected $casts=['actual_progress'=>'decimal:2','expected_progress'=>'decimal:2','increment_applied'=>'decimal:2']; public function project(){return $this->belongsTo(Project::class);} public function user(){return $this->belongsTo(User::class);} }
