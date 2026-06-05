<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

use App\Models\Project;
use AlertMetrics\DigestScheduler;

class ScheduleDigests extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'alerts:schedule-digests {--type=daily}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Schedule alert digests for all projects';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $type = $this->option('type');
        $date = now()->toDateString();
        $scheduler = app(DigestScheduler::class);

        $projects = Project::all();

        foreach ($projects as $project) {
            $this->info("Scheduling {$type} digests for project: {$project->name}");
            $count = $scheduler->scheduleDigests($project->id, $date, $type);
            $this->info("Scheduled {$count} digests.");
        }

        return 0;
    }
}
