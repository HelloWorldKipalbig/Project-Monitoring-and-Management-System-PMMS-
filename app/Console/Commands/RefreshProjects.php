<?php
namespace App\Console\Commands;
use Illuminate\Console\Command; use App\Models\Project; use App\Services\ProjectProgressService;
class RefreshProjects extends Command { protected $signature='pmms:refresh-projects'; protected $description='Refresh PMMS project progress'; public function handle(ProjectProgressService $service):int { Project::whereIn('status',['active','upcoming'])->each(function($project)use($service){ if($project->status==='upcoming' && now()->gte($project->start_date))$project->update(['status'=>'active']); $service->refresh($project); }); $this->info('PMMS projects refreshed.'); return self::SUCCESS; } }
