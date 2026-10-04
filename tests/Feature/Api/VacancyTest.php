<?php

namespace Tests\Feature\Api;

use App\Models\Vacancy;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VacancyTest extends TestCase
{
    use RefreshDatabase;

    public function test_active_vacancy_is_publicly_available(): void
    {
        $vacancy = Vacancy::factory()->create(['is_active' => true]);

        $this->getJson("/api/vacancies/{$vacancy->id}")
            ->assertOk()
            ->assertJsonPath('data.id', $vacancy->id);
    }

    public function test_inactive_vacancy_is_not_publicly_available(): void
    {
        $vacancy = Vacancy::factory()->create(['is_active' => false]);

        $this->getJson("/api/vacancies/{$vacancy->id}")
            ->assertNotFound();
    }
}
