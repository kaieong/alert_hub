<?php

namespace Database\Factories;

use App\Models\Project;
use App\Models\WebhookSource;
use Illuminate\Database\Eloquent\Factories\Factory;

class WebhookSourceFactory extends Factory
{
    protected $model = WebhookSource::class;

    public function definition(): array
    {
        return [
            'project_id' => Project::factory(),

            'source_key' => $this->faker->unique()->slug(),

            'source_type' => $this->faker->randomElement([
                'github',
                'stripe',
                'monitoring',
                'custom'
            ]),

            'name' => $this->faker->company(),

            'signing_secret' => $this->faker->sha256(),

            'event_mappings' => [
                'push' => 'deployment.created',
                'payment_failed' => 'notify.admin',
            ],

            'is_active' => $this->faker->boolean(90),
        ];
    }
}