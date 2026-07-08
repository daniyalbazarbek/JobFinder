<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Resume>
 */
class ResumeFactory extends Factory
{
    public function definition(): array
    {
        $titles = [
            'PHP Developer', 'Frontend Developer', 'Backend Developer',
            'Full Stack Developer', 'DevOps Engineer', 'QA Engineer',
            'Data Analyst', 'Project Manager', 'UI/UX Designer',
            'Python Developer', 'Java Developer', 'Mobile Developer',
            'React Developer', 'Vue.js Developer', 'Node.js Developer',
        ];

        return [
            'user_id' => User::factory()->applicant(),
            'title' => fake()->randomElement($titles),
            'summary' => fake()->paragraphs(2, true),
            'experience_years' => fake()->numberBetween(0, 15),
            'education' => fake()->randomElement([
                'Бакалавр, Казахский Национальный Университет',
                'Магистр, КазНИТУ им. Сатпаева',
                'Бакалавр, Университет КИМЭП',
                'Бакалавр, Евразийский Национальный Университет',
                'Среднее специальное, Колледж информационных технологий',
            ]),
            'expected_salary' => fake()->numberBetween(200000, 900000),
            'currency' => 'KZT',
            'is_active' => fake()->boolean(90),
        ];
    }
}
