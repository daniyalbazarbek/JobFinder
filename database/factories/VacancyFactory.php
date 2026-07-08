<?php

namespace Database\Factories;

use App\Enums\EmploymentType;
use App\Models\Company;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Vacancy>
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
            'location' => fake()->randomElement(['Алматы', 'Астана', 'Шымкент', 'Удалённо', 'Гибрид']),
            'is_active' => fake()->boolean(85),
        ];
    }
}
