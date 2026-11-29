<?php

namespace Database\Seeders;

use App\Enums\EmploymentType;
use App\Enums\UserRole;
use App\Models\Company;
use App\Models\User;
use App\Models\Vacancy;
use Illuminate\Database\Seeder;

class DemoCatalogSeeder extends Seeder
{
    public function run(): void
    {
        $catalog = [
            ['Almaty Digital', 'Алматы', [
                ['PHP Backend Developer', 'PHP, Laravel, MySQL, Docker. Разработка серверной части сервиса.'],
                ['Laravel Developer', 'Laravel, PHP, MySQL. Разработка REST API и покрытие тестами.'],
                ['Full Stack Developer', 'PHP, Laravel, React, Docker. Разработка пользовательских сценариев.'],
            ]],
            ['Steppe Technologies', 'Астана', [
                ['Platform PHP Engineer', 'PHP, Docker, MySQL, Laravel. Поддержка платформы и интеграций.'],
                ['React Frontend Developer', 'React, JavaScript, TypeScript. Разработка доступного интерфейса.'],
                ['PHP Integration Developer', 'PHP, MySQL, Docker. Интеграции и обработка данных.'],
            ]],
            ['Nomad Software', 'Алматы', [
                ['Laravel API Developer', 'PHP, Laravel, MySQL, Docker. Разработка и документирование API.'],
                ['QA Engineer', 'Тестирование web-приложений, Playwright, SQL, Git.'],
            ]],
        ];
        foreach ($catalog as $index => [$name, $city, $jobs]) {
            $employer = User::query()->firstOrCreate(['email' => "employer{$index}@demo.example"], [
                'name' => $name, 'password' => 'password', 'role' => UserRole::Employer,
                'email_verified_at' => now(),
            ]);
            $company = Company::query()->firstOrCreate(['user_id' => $employer->id], [
                'name' => $name, 'location' => $city, 'description' => 'Команда разработки цифровых продуктов в Казахстане.',
            ]);
            foreach ($jobs as [$title, $description]) {
                Vacancy::query()->firstOrCreate(['company_id' => $company->id, 'title' => $title], [
                    'description' => $description, 'location' => $city, 'salary_from' => 400000,
                    'salary_to' => 700000, 'currency' => 'KZT', 'employment_type' => EmploymentType::FullTime,
                    'is_active' => true,
                ]);
            }
        }
    }
}
