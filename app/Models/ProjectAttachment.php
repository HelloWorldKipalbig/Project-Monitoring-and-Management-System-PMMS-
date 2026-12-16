<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class ProjectAttachment extends Model { protected $guarded = []; protected $casts=['approved'=>'boolean','approved_at'=>'datetime']; public function project(){return $this->belongsTo(Project::class);} public function user(){return $this->belongsTo(User::class);} public function approver(){return $this->belongsTo(User::class,'approved_by');} }
