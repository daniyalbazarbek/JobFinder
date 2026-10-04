<?php

namespace Tests\Feature;

use App\Enums\EmploymentType;
use App\Enums\UserRole;
use App\Http\Middleware\SetLocale;
use App\Models\Company;
use App\Models\User;
use App\Models\Vacancy;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LocalizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_web_request_uses_russian_by_default(): void
    {
        $this->withHeader('Accept-Language', '')->get('/')
            ->assertOk()
            ->assertHeader('Content-Language', 'ru')
            ->assertSee(trans('messages.hero.title'));

        $this->assertSame('ru', app()->getLocale());
    }

    public function test_api_uses_supported_accept_language_and_localized_resource_labels(): void
    {
        $vacancy = Vacancy::factory()->create([
            'employment_type' => EmploymentType::FullTime,
            'is_active' => true,
        ]);

        $this->withHeader('Accept-Language', 'kk-KZ')
            ->getJson("/api/vacancies/{$vacancy->id}")
            ->assertOk()
            ->assertHeader('Content-Language', 'kk')
            ->assertHeader('Vary', 'Accept-Language')
            ->assertJsonPath('data.employment_type', EmploymentType::FullTime->value)
            ->assertJsonPath('data.employment_type_label', trans('enums.employment_types.full_time'));

        $this->assertSame('kk', app()->getLocale());
    }

    public function test_unsupported_locale_falls_back_to_russian(): void
    {
        $this->withHeader('Accept-Language', 'de-DE')
            ->getJson('/api/vacancies')
            ->assertOk()
            ->assertHeader('Content-Language', 'ru');

        $this->assertSame('ru', app()->getLocale());
    }

    public function test_web_locale_switch_is_persisted_in_cookie(): void
    {
        $this->from('/')
            ->post(route('locale.switch', ['locale' => 'en']))
            ->assertRedirect('/')
            ->assertHeader('Content-Language', 'en')
            ->assertCookie(SetLocale::COOKIE, 'en');

        $this->withCookie(SetLocale::COOKIE, 'en')
            ->get('/')
            ->assertOk()
            ->assertHeader('Content-Language', 'en')
            ->assertSee(trans('messages.hero.title'));
    }

    public function test_unknown_web_locale_is_persisted_as_russian_fallback(): void
    {
        $this->from('/')
            ->post(route('locale.switch', ['locale' => 'unknown']))
            ->assertRedirect('/')
            ->assertHeader('Content-Language', 'ru')
            ->assertCookie(SetLocale::COOKIE, 'ru');
    }

    public function test_api_validation_messages_follow_requested_locale(): void
    {
        foreach (['ru', 'kk', 'en'] as $locale) {
            $response = $this->withHeader('Accept-Language', $locale)
                ->postJson('/api/auth/register', []);

            $response
                ->assertUnprocessable()
                ->assertHeader('Content-Language', $locale)
                ->assertJsonPath(
                    'errors.email.0',
                    trans('validation.required', [
                        'attribute' => trans('validation.attributes.email'),
                    ]),
                );
        }
    }

    public function test_api_authentication_authorization_and_not_found_errors_are_localized(): void
    {
        $this->withHeader('Accept-Language', 'kk')
            ->getJson('/api/auth/me')
            ->assertUnauthorized()
            ->assertJsonPath('message', trans('auth.unauthenticated'));

        $applicant = User::factory()->applicant()->create();

        $this->actingAs($applicant, 'api')
            ->withHeader('Accept-Language', 'ru')
            ->getJson('/api/resumes')
            ->assertForbidden()
            ->assertJsonPath('message', trans('auth.forbidden'));

        $this->withHeader('Accept-Language', 'en')
            ->getJson('/api/vacancies/999999')
            ->assertNotFound()
            ->assertJsonPath('message', trans('errors.not_found'));
    }

    public function test_api_registration_uses_translation_with_multiple_parameters(): void
    {
        $response = $this->withHeader('Accept-Language', 'en')->postJson('/api/auth/register', [
            'name' => 'Jane Doe',
            'email' => 'jane@example.com',
            'password' => 'password',
            'role' => UserRole::Applicant->value,
        ]);

        $user = User::query()->where('email', 'jane@example.com')->firstOrFail();

        $response
            ->assertCreated()
            ->assertJsonPath('message', trans('users.created', [
                'name' => $user->name,
                'date' => $user->created_at->format('d.m.Y'),
            ]));
    }

    public function test_api_deletion_uses_parameterized_translation(): void
    {
        $employer = User::factory()->employer()->create();
        $company = Company::factory()->for($employer)->create(['name' => 'Acme']);

        $this->actingAs($employer, 'api')
            ->withHeader('Accept-Language', 'en')
            ->deleteJson("/api/companies/{$company->id}")
            ->assertOk()
            ->assertJsonPath('message', trans('messages.deleted', ['name' => 'Acme']));

        $this->assertModelMissing($company);
    }
}
