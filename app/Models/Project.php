<?php
namespace App\Models;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $guarded = [];
    protected $casts = ['start_date'=>'date','target_completion_date'=>'date','actual_completion_date'=>'date','last_progress_update'=>'datetime','increment_paused'=>'boolean','budget'=>'decimal:2','actual_progress'=>'decimal:2','expected_progress'=>'decimal:2','daily_increment'=>'decimal:2'];
    public function engineers() { return $this->belongsToMany(User::class, 'project_assignments')->withPivot('assignment_role')->withTimestamps(); }
    public function progressHistory() { return $this->hasMany(ProjectProgress::class)->latest(); }
    public function activities() { return $this->hasMany(ProjectActivity::class)->latest(); }
    public function attachments() { return $this->hasMany(ProjectAttachment::class); }
    public function completion() { return $this->hasOne(ProjectCompletionRecord::class); }
    public function settings() { return $this->hasOne(ProjectProgressSetting::class); }
    public function expectedProgress(?Carbon $today = null): float { $today ??= now(); if ($today->lt($this->start_date)) return 0; if ($today->gte($this->target_completion_date) || $this->start_date->equalTo($this->target_completion_date)) return 100; return round(max(0, min(100, $this->start_date->diffInDays($today) / max(1, $this->start_date->diffInDays($this->target_completion_date)) * 100)), 2); }
    public function classification(): string { if ($this->status === 'completed') return 'completed'; if ($this->status === 'declined') return 'declined'; if ($this->status === 'pending') return 'pending'; if ($this->status === 'upcoming') return 'upcoming'; $variance = (float)$this->actual_progress - (float)$this->expected_progress; $critical = (float)($this->settings?->critical_threshold ?? 25); $risk = (float)($this->settings?->at_risk_threshold ?? 10); if ($this->target_completion_date->isPast() && $this->actual_progress < 100) return 'critical'; if ($variance <= -$critical) return 'critical'; if ($variance <= -$risk) return 'at-risk'; return 'on-track'; }
    public function remainingDays(): int { return now()->startOfDay()->diffInDays($this->target_completion_date, false); }
    public function scopeVisibleTo($query, User $user) { return $query; }
}
