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

        $cities = ['Алматы', 'Астана', 'Шымкент', 'Караганда', 'Актобе', 'Атырау'];

        $skillPool = [
            'PHP', 'Laravel', 'MySQL', 'PostgreSQL', 'Redis', 'Docker',
            'Git', 'JavaScript', 'TypeScript', 'React', 'Vue.js', 'Node.js',
            'Python', 'Java', 'C#', 'Go', 'Kubernetes', 'AWS',
            'REST API', 'GraphQL', 'HTML/CSS', 'Tailwind CSS',
        ];

        $skills = fake()->randomElements($skillPool, fake()->numberBetween(3, 6));

        return [
            'user_id' => User::factory()->applicant(),
            'title' => fake()->randomElement($titles),
            'summary' => fake()->paragraphs(2, true),
            'phone' => fake()->phoneNumber(),
            'city' => fake()->randomElement($cities),
            'experience_years' => fake()->numberBetween(0, 15),
            'education' => fake()->randomElement([
                'Бакалавр, Казахский Национальный Университет',
                'Магистр, КазНИТУ им. Сатпаева',
                'Бакалавр, Университет КИМЭП',
                'Бакалавр, Евразийский Национальный Университет',
                'Среднее специальное, Колледж информационных технологий',
            ]),
            'skills' => $skills,
            'expected_salary' => fake()->numberBetween(200000, 900000),
            'currency' => 'KZT',
            'is_active' => fake()->boolean(90),
        ];
    }
}
