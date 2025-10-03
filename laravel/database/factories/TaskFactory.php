<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Task>
 */
class TaskFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => \App\Models\User::factory(),
            'statement' => fake()->sentence(),
            'is_completed' => fake()->boolean(20), // 20% chance of being completed
            'task_date' => fake()->dateTimeBetween('-7 days', '+7 days')->format('Y-m-d'),
            'sort_order' => fake()->numberBetween(0, 100),
        ];
    }
}
