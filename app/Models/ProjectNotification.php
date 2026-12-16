<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class ProjectNotification extends Model { protected $table='notifications'; protected $guarded=[]; protected $casts=['read_at'=>'datetime']; public function project(){return $this->belongsTo(Project::class);} }
