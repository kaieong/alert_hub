<?php

namespace Database\Factories;

use App\Models\AlertRule;
use App\Models\Notification;
use App\Models\Project;
use App\Models\Subscriber;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class NotificationFactory extends Factory
{
    protected $model = Notification::class;

    public function definition(): array
    {
        return [
            'uuid' => Str::uuid(),

            'project_id' => Project::factory(),

            'subscriber_id' => Subscriber::factory(),

            'alert_rule_id' => AlertRule::factory(),

            'channel' => $this->faker->randomElement([
                'email',
                'webhook'
            ]),

            'subject' => $this->faker->sentence(),

            'body' => $this->faker->paragraphs(3, true),

            'payload' => [
                'event_id' => $this->faker->uuid(),
                'source' => 'test',
            ],

            'status' => $this->faker->randomElement([
                'pending',
                'sent',
                'failed',
                'escalated'
            ]),

            'sent_at' => $this->faker->optional()->dateTimeThisMonth(),
        ];
    }
}