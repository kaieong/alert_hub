<?php

namespace Database\Seeders;

use App\Models\AlertRule;
use App\Models\Notification;
use App\Models\Organization;
use App\Models\Project;
use App\Models\Subscriber;
use App\Models\WebhookSource;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        Organization::factory()
            ->count(5)
            ->create()
            ->each(function (Organization $organization) {

                Project::factory()
                    ->count(rand(2, 5))
                    ->create([
                        'organization_id' => $organization->id,
                    ])
                    ->each(function (Project $project) {

                        $subscribers = Subscriber::factory()
                            ->count(10)
                            ->create([
                                'project_id' => $project->id,
                            ]);

                        $rules = AlertRule::factory()
                            ->count(5)
                            ->create([
                                'project_id' => $project->id,
                            ]);

                        WebhookSource::factory()
                            ->count(3)
                            ->create([
                                'project_id' => $project->id,
                            ]);

                        Notification::factory()
                            ->count(20)
                            ->make()
                            ->each(function ($notification) use (
                                $project,
                                $subscribers,
                                $rules
                            ) {

                                $notification->project_id = $project->id;
                                $notification->subscriber_id =
                                    $subscribers->random()->id;

                                $notification->alert_rule_id =
                                    $rules->random()->id;

                                $notification->save();
                            });
                    });
            });
    }
}