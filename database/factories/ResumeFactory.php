<?php

namespace Database\Factories;

use App\Models\Resume;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * @extends Factory<Resume>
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
            'open_to_offers' => false,
            'academic_interests' => [],
            'languages' => [],
        ];
    }

    public function studentProfile(): static
    {
        return $this->state(fn (array $attributes) => [
            'university' => fake()->randomElement(['КазНУ им. аль-Фараби', 'КБТУ', 'Назарбаев Университет', 'КИМЭП']),
            'faculty' => fake()->randomElement(['Факультет ИТ', 'Школа инженерии', 'Экономический факультет']),
            'study_program' => fake()->randomElement(['Информационные технологии', 'Data Science', 'Финансы', 'Computer Science']),
            'study_year' => fake()->numberBetween(1, 4),
            'graduation_year' => now()->addYears(fake()->numberBetween(0, 3))->year,
            'gpa' => fake()->randomFloat(2, 2.5, 4.0),
            'academic_interests' => fake()->randomElements(['машинное обучение', 'веб-разработка', 'финансы', 'робототехника'], 2),
            'languages' => ['Русский', 'Английский'],
            'availability' => '20 часов в неделю',
            'open_to_offers' => true,
        ]);
    }

    /**
     * Store a small placeholder PDF on the configured disk so seeded resumes
     * exercise the file download flow.
     */
    public function withPdfFile(string $name = 'resume.pdf'): static
    {
        return $this->afterCreating(function (Resume $resume) use ($name): void {
            $path = 'resumes/'.Str::uuid().'.pdf';

            Storage::disk(config('filesystems.default'))->put($path, $this->fakePdf());

            $resume->forceFill([
                'file_path' => $path,
                'file_name' => $name,
            ])->save();
        });
    }

    private function fakePdf(): string
    {
        return "%PDF-1.4\n1 0 obj<</Type/Catalog/Pages 2 0 R>>endobj\n"
            ."2 0 obj<</Type/Pages/Kids[3 0 R]/Count 1>>endobj\n"
            ."3 0 obj<</Type/Page/Parent 2 0 R/MediaBox[0 0 595 842]>>endobj\n"
            ."trailer<</Root 1 0 R>>\n%%EOF\n";
    }
}
