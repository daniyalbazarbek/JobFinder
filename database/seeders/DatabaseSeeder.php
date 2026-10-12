<?php

namespace Database\Seeders;

use App\Models\Application;
use App\Models\Company;
use App\Models\Resume;
use App\Models\User;
use App\Models\Vacancy;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(UsersSeeder::class);

        $employers = User::factory(5)->employer()->create();
        $applicants = User::factory(15)->applicant()->create();

        $employers->each(function (User $employer) {
            $company = Company::factory()->create([
                'user_id' => $employer->id,
            ]);

            Vacancy::factory(fake()->numberBetween(3, 8))
                ->create(['company_id' => $company->id]);
        });

        $applicants->each(function (User $applicant) {
            Resume::factory()
                ->withPdfFile(fake()->userName().'.pdf')
                ->create(['user_id' => $applicant->id]);
        });

        $vacancies = Vacancy::all();
        $vacancies->each(function (Vacancy $vacancy) use ($applicants) {
            $randomApplicants = $applicants->random(fake()->numberBetween(0, 4));

            $randomApplicants->each(function (User $applicant) use ($vacancy) {
                $resume = $applicant->resumes()->inRandomOrder()->first();

                if ($resume) {
                    Application::factory()->create([
                        'vacancy_id' => $vacancy->id,
                        'user_id' => $applicant->id,
                        'resume_id' => $resume->id,
                    ]);
                }
            });
        });
    }
}
