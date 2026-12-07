<?php

namespace Tests\Feature\Api;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CompanyTest extends TestCase
{
    use RefreshDatabase;

    public function test_employer_can_create_only_one_company(): void
    {
        $employer = User::factory()->employer()->create();

        $this->actingAs($employer, 'api')
            ->postJson('/api/companies', ['name' => 'First Company'])
            ->assertCreated()
            ->assertJsonPath('data.name', 'First Company');

        $this->actingAs($employer, 'api')
            ->postJson('/api/companies', ['name' => 'Second Company'])
            ->assertUnprocessable()
            ->assertJsonPath('message', trans('companies.already_exists'));

        $this->assertDatabaseCount('companies', 1);
        $this->assertDatabaseHas('companies', [
            'user_id' => $employer->id,
            'name' => 'First Company',
        ]);
    }
}
