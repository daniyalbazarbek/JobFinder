<?php

namespace Database\Factories;

use App\Models\Invitation;
use App\Models\User;
use App\Models\Vacancy;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Invitation>
 */
class InvitationFactory extends Factory
{
    public function definition(): array
    {
        return [
            'vacancy_id' => Vacancy::factory(),
            'student_id' => User::factory()->applicant(),
            'head_hunter_id' => fn (array $attributes) => Vacancy::findOrFail($attributes['vacancy_id'])->company->user_id,
            'message' => fake()->optional()->sentence(),
            'status' => 'pending',
        ];
    }
}
