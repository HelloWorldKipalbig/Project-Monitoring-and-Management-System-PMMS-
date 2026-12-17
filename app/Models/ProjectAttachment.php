<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProjectAttachment extends Model
{
    public const CATEGORY_FOLDERS = [
        'project_file' => 'Project file',
        'project_plan' => 'Project plan',
        'project_document' => 'Project document',
        'project_accomplishment' => 'Project accomplishment',
    ];

    protected $guarded = [];

    protected $casts = ['approved' => 'boolean', 'approved_at' => 'datetime'];

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function categoryKey(): string
    {
        return match ($this->type) {
            'photo' => 'project_file',
            'report' => 'project_accomplishment',
            'document' => 'project_document',
            'other' => 'project_file',
            default => array_key_exists($this->type, self::CATEGORY_FOLDERS) ? $this->type : 'project_file',
        };
    }

    public function categoryFolder(): string
    {
        return self::CATEGORY_FOLDERS[$this->categoryKey()];
    }
}
