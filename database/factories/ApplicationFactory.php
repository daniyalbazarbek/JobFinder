<?php

namespace Database\Factories;

use App\Enums\ApplicationStatus;
use App\Models\Resume;
use App\Models\User;
use App\Models\Vacancy;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Application>
 */
class ApplicationFactory extends Factory
{
    public function definition(): array
    {
        return [
            'vacancy_id' => Vacancy::factory(),
            'user_id' => User::factory()->applicant(),
            'resume_id' => Resume::factory(),
            'cover_letter' => fake()->optional(0.7)->paragraphs(2, true),
            'status' => fake()->randomElement(ApplicationStatus::cases()),
        ];
    }
}
