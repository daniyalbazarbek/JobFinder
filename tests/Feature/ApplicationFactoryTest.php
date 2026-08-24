<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\Application;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApplicationFactoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_factory_uses_the_applicants_own_resume(): void
    {
        $application = Application::factory()->create();

        $this->assertSame(UserRole::Applicant, $application->user->role);
        $this->assertSame($application->user_id, $application->resume->user_id);
    }
}
