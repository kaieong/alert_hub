<?php

namespace Database\Factories;

use App\Models\Organization;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class OrganizationFactory extends Factory
{
    protected $model = Organization::class;

    public function definition(): array
    {
        return [
            'uuid' => Str::uuid(),
            'name' => $this->faker->company(),
            'api_token' => Str::random(60),
            'plan' => $this->faker->randomElement([
                'free',
                'pro',
                'enterprise'
            ]),
            'timezone' => $this->faker->timezone(),
        ];
    }
}