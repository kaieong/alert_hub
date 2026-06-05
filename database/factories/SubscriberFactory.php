<?php

namespace Database\Factories;

use App\Models\Project;
use App\Models\Subscriber;
use Illuminate\Database\Eloquent\Factories\Factory;

class SubscriberFactory extends Factory
{
    protected $model = Subscriber::class;

    public function definition(): array
    {
        return [
            'project_id' => Project::factory(),
            'email' => $this->faker->unique()->safeEmail(),
            'external_id' => $this->faker->uuid(),
            'name' => $this->faker->name(),
            'notification_count' => $this->faker->numberBetween(0, 50),
            'last_notified_at' => $this->faker->optional()->dateTimeThisMonth(),
            'metadata' => [
                'department' => $this->faker->randomElement([
                    'IT',
                    'Finance',
                    'Support'
                ]),
            ],
        ];
    }
}