<?php

namespace Database\Factories;

use App\Models\AlertRule;
use App\Models\Project;
use Illuminate\Database\Eloquent\Factories\Factory;

class AlertRuleFactory extends Factory
{
    protected $model = AlertRule::class;

    public function definition(): array
    {
        return [
            'project_id' => Project::factory(),

            'name' => $this->faker->sentence(3),

            'source_type' => $this->faker->randomElement([
                'github',
                'stripe',
                'monitoring',
                'custom'
            ]),

            'event_type' => $this->faker->randomElement([
                'payment.failed',
                'server.down',
                'deployment.failed',
                'pull_request.opened'
            ]),

            'conditions' => [
                'threshold' => $this->faker->numberBetween(1, 100),
            ],

            'action' => $this->faker->randomElement([
                'notify',
                'escalate',
                'digest'
            ]),

            'priority' => $this->faker->randomElement([
                'low',
                'medium',
                'high',
                'critical'
            ]),

            'is_active' => $this->faker->boolean(90),
        ];
    }
}