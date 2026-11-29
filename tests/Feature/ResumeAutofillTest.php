<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Process;
use Tests\TestCase;

class ResumeAutofillTest extends TestCase
{
    use RefreshDatabase;

    private function pdf(): UploadedFile
    {
        return UploadedFile::fake()->createWithContent('resume.pdf', "%PDF-1.4\nSample resume\n%%EOF");
    }

    public function test_only_applicants_can_autofill(): void
    {
        $this->postJson(route('resumes.autofill'))->assertUnauthorized();
        $this->actingAs(User::factory()->employer()->create(), 'api')
            ->postJson(route('resumes.autofill'))->assertForbidden();
    }

    public function test_file_and_consent_are_required(): void
    {
        Http::preventStrayRequests();
        $this->actingAs(User::factory()->applicant()->create(), 'api')
            ->postJson(route('resumes.autofill'), [])
            ->assertUnprocessable()->assertJsonValidationErrors(['file', 'consent']);
        $this->postJson(route('resumes.autofill'), [
            'file' => UploadedFile::fake()->create('bad.txt', 1, 'text/plain'), 'consent' => true,
        ])->assertUnprocessable()->assertJsonValidationErrors('file');
        $this->postJson(route('resumes.autofill'), [
            'file' => UploadedFile::fake()->create('big.pdf', 5121, 'application/pdf'), 'consent' => true,
        ])->assertUnprocessable()->assertJsonValidationErrors('file');
        Http::assertNothingSent();
    }

    public function test_pdf_fields_are_returned_without_saving_a_resume(): void
    {
        config(['services.assistant.api_key' => 'test']);
        Process::fake(['*' => Process::result(output: 'Desired position: PHP developer. Skills: PHP, Laravel.')]);
        Http::fake(['*' => Http::response(['choices' => [['message' => ['content' => json_encode([
            'title' => 'PHP developer', 'skills' => ['PHP', 'Laravel'],
            'experience_years' => 0, 'currency' => null, 'phone' => null,
            'education' => str_repeat('x', 256), 'user_id' => 42,
        ])]]]])]);

        $this->actingAs(User::factory()->applicant()->create(), 'api')
            ->postJson(route('resumes.autofill'), ['file' => $this->pdf(), 'consent' => true])
            ->assertOk()->assertJsonPath('fields.title', 'PHP developer')
            ->assertJsonPath('fields.skills', ['PHP', 'Laravel'])
            ->assertJsonPath('fields.currency', null)->assertJsonPath('fields.phone', null)
            ->assertJsonPath('fields.experience_years', 0)->assertJsonPath('fields.education', null)
            ->assertJsonMissingPath('fields.user_id');

        $this->assertDatabaseCount('resumes', 0);
        Http::assertSent(fn ($request) => str_contains($request['messages'][1]['content'], 'Desired position'));
    }

    public function test_scan_is_rejected_before_calling_ai(): void
    {
        Process::fake(['*' => Process::result(output: '')]);
        Http::preventStrayRequests();
        $this->actingAs(User::factory()->applicant()->create(), 'api')
            ->postJson(route('resumes.autofill'), ['file' => $this->pdf(), 'consent' => true])
            ->assertUnprocessable()->assertJsonPath('message', __('resume_ai.pdf_no_text'));
        Http::assertNothingSent();
    }

    public function test_invalid_model_response_does_not_fill_fields(): void
    {
        config(['services.assistant.api_key' => 'test']);
        Process::fake(['*' => Process::result(output: 'Sample resume text')]);
        Http::fake(['*' => Http::response(['choices' => [['message' => ['content' => 'not json']]]])]);
        $this->actingAs(User::factory()->applicant()->create(), 'api')
            ->postJson(route('resumes.autofill'), ['file' => $this->pdf(), 'consent' => true])
            ->assertUnprocessable()->assertJsonPath('message', __('resume_ai.ai_invalid'));
    }

    public function test_create_page_has_autofill_and_empty_currency(): void
    {
        $this->actingAs(User::factory()->applicant()->create(), 'api')
            ->get(route('resumes.create'))->assertOk()
            ->assertSee('data-resume-autofill', false)->assertSee('data-resume-consent', false)
            ->assertSee('value="" selected', false);
    }

    public function test_provider_failure_returns_friendly_error(): void
    {
        config(['services.assistant.api_key' => 'test']);
        Process::fake(['*' => Process::result(output: 'Sample resume')]);
        Http::fake(['*' => Http::response([], 500)]);

        $this->actingAs(User::factory()->applicant()->create(), 'api')
            ->postJson(route('resumes.autofill'), ['file' => $this->pdf(), 'consent' => true])
            ->assertStatus(503)->assertJsonPath('message', __('assistant.unavailable'));
    }

    public function test_unreadable_pdf_is_rejected_without_ai_call(): void
    {
        Process::fake(['*' => Process::result(exitCode: 1)]);
        Http::preventStrayRequests();

        $this->actingAs(User::factory()->applicant()->create(), 'api')
            ->postJson(route('resumes.autofill'), ['file' => $this->pdf(), 'consent' => true])
            ->assertUnprocessable()->assertJsonPath('message', __('resume_ai.pdf_unreadable'));
        Http::assertNothingSent();
    }

    public function test_missing_pdf_tool_returns_service_unavailable(): void
    {
        Process::fake(['*' => Process::result(exitCode: 127)]);
        Http::preventStrayRequests();

        $this->actingAs(User::factory()->applicant()->create(), 'api')
            ->postJson(route('resumes.autofill'), ['file' => $this->pdf(), 'consent' => true])
            ->assertStatus(503)->assertJsonPath('message', __('resume_ai.extractor_unavailable'));
        Http::assertNothingSent();
    }

    public function test_autofill_is_rate_limited(): void
    {
        Process::fake(['*' => Process::result(output: '')]);
        $this->actingAs(User::factory()->applicant()->create(), 'api');

        for ($i = 0; $i < 3; $i++) {
            $this->postJson(route('resumes.autofill'), ['file' => $this->pdf(), 'consent' => true])->assertUnprocessable();
        }

        $this->postJson(route('resumes.autofill'), ['file' => $this->pdf(), 'consent' => true])->assertStatus(429);
    }
}
