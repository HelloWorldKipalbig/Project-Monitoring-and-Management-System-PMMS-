<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class ProjectCompletionRecord extends Model { protected $guarded = []; protected $casts=['completion_date'=>'date']; public function project(){return $this->belongsTo(Project::class);} public function confirmer(){return $this->belongsTo(User::class,'confirmed_by');} }
