<?php

namespace Database\Factories;

use App\Enums\EmploymentType;
use App\Models\Company;
use App\Models\Vacancy;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Vacancy>
 */
class VacancyFactory extends Factory
{
    public function definition(): array
    {
        $titles = [
            'Senior PHP Developer', 'Frontend Developer (React)', 'Backend Developer (Laravel)',
            'Full Stack Developer', 'DevOps Engineer', 'Mobile Developer (iOS)',
            'Mobile Developer (Android)', 'Data Analyst', 'QA Engineer',
            'Project Manager', 'UI/UX Designer', 'System Administrator',
            'Database Administrator', 'Security Engineer', 'ML Engineer',
            'Product Manager', 'Scrum Master', 'Technical Lead',
            'Junior Java Developer', 'Python Developer', 'DevOps Intern',
            'React Native Developer', 'Business Analyst', 'Test Automation Engineer',
        ];

        $salaryFrom = fake()->numberBetween(150000, 800000);
        $salaryTo = $salaryFrom + fake()->numberBetween(50000, 400000);

        return [
            'company_id' => Company::factory(),
            'title' => fake()->randomElement($titles),
            'description' => fake()->paragraphs(3, true),
            'salary_from' => $salaryFrom,
            'salary_to' => $salaryTo,
            'currency' => 'KZT',
            'employment_type' => fake()->randomElement(EmploymentType::cases()),
            'opportunity_type' => 'job',
            'location' => fake()->randomElement(['Алматы', 'Астана', 'Шымкент', 'Удалённо', 'Гибрид']),
            'is_active' => fake()->boolean(85),
        ];
    }

    public function internship(): static
    {
        return $this->state(fn (array $attributes) => [
            'opportunity_type' => 'internship',
            'duration_months' => fake()->numberBetween(1, 6),
            'application_deadline' => now()->addMonth()->toDateString(),
            'required_study_year' => fake()->numberBetween(1, 4),
            'required_study_program' => fake()->randomElement(['Информационные технологии', 'Data Science', 'Финансы']),
            'seats' => fake()->numberBetween(1, 10),
            'is_remote' => fake()->boolean(30),
            'language' => fake()->randomElement(['Русский', 'Казахский', 'Английский']),
        ]);
    }
}
