<?php

namespace Database\Factories;

use App\Models\JobApplication;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<JobApplication>
 */
class JobApplicationFactory extends Factory
{
    protected $model = JobApplication::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'company' => fake()->company(),
            'position' => 'Desarrollador Laravel',
            'status' => JobApplication::STATUS_APPLIED,
            'applied_at' => fake()->date(),
            'deadline_at' => null,
            'interview_at' => null,
            'responded_at' => null,
            'notes' => fake()->optional()->sentence(),
        ];
    }
}
