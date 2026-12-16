<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'role',
        'is_active',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function isAdmin(): bool { return $this->role === 'admin'; }
    public function canViewProjects(): bool { return $this->is_active; }
    public function canEditProjects(): bool { return $this->isAdmin(); }
    public function canCreateProjects(): bool { return in_array($this->role, ['admin', 'engineer'], true); }
    public function canUpdateProgress(): bool { return in_array($this->role, ['admin', 'engineer', 'staff'], true); }
    public function canApproveMedia(): bool { return in_array($this->role, ['admin', 'engineer'], true); }
    public function canManageMedia(): bool { return $this->canApproveMedia(); }
    public function canUploadMedia(): bool { return in_array($this->role, ['admin', 'engineer', 'staff', 'user'], true); }
    public function canUploadVideo(): bool { return $this->canUpdateProgress(); }
    public function projects() { return $this->belongsToMany(Project::class, 'project_assignments')->withPivot('assignment_role')->withTimestamps(); }
    public function notifications() { return $this->hasMany(ProjectNotification::class, 'user_id'); }
}
