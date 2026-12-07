<?php

namespace Tests\Feature\Api;

use App\Models\Application;
use App\Models\Company;
use App\Models\Resume;
use App\Models\User;
use App\Models\Vacancy;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ResumeFileTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake(config('filesystems.default'));
    }

    public function test_applicant_creates_resume_with_multipart_pdf_upload(): void
    {
        $applicant = User::factory()->applicant()->create();

        $response = $this->actingAs($applicant, 'api')->post('/api/resumes', [
            'title' => 'Backend Developer',
            'file' => UploadedFile::fake()->create('cv.pdf', 200, 'application/pdf'),
        ]);

        $response
            ->assertCreated()
            ->assertJsonPath('data.has_file', true)
            ->assertJsonPath('data.file_name', 'cv.pdf')
            ->assertJsonPath('data.file_url', route('api.resumes.file.download', $response->json('data.id')));

        $resume = Resume::query()->where('user_id', $applicant->id)->firstOrFail();

        Storage::disk(config('filesystems.default'))->assertExists($resume->file_path);
    }

    public function test_api_rejects_non_pdf_upload(): void
    {
        $applicant = User::factory()->applicant()->create();

        // Multipart uploads must also ask for JSON, otherwise validation
        // failures come back as a redirect instead of a 422 payload.
        $this->actingAs($applicant, 'api')
            ->post('/api/resumes', [
                'title' => 'Backend Developer',
                'file' => UploadedFile::fake()->create('resume.txt', 10, 'text/plain'),
            ], ['Accept' => 'application/json'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('file');

        $this->assertDatabaseCount('resumes', 0);
    }

    public function test_api_update_replaces_stored_pdf(): void
    {
        $applicant = User::factory()->applicant()->create();
        $resume = Resume::factory()->for($applicant)->create();

        $this->actingAs($applicant, 'api')->patch('/api/resumes/'.$resume->id, [
            'file' => UploadedFile::fake()->create('updated.pdf', 200, 'application/pdf'),
        ])->assertOk()->assertJsonPath('data.file_name', 'updated.pdf');

        $resume->refresh();

        Storage::disk(config('filesystems.default'))->assertExists($resume->file_path);
    }

    public function test_api_update_cannot_reassign_the_resume_to_another_user(): void
    {
        $applicant = User::factory()->applicant()->create();
        $stranger = User::factory()->applicant()->create();
        $resume = Resume::factory()->for($applicant)->create();

        $this->actingAs($applicant, 'api')
            ->patch('/api/resumes/'.$resume->id, ['user_id' => $stranger->id])
            ->assertOk();

        $this->assertSame($applicant->id, $resume->refresh()->user_id);
    }

    public function test_employer_downloads_applicant_pdf_through_api(): void
    {
        $employer = User::factory()->employer()->create();
        $company = Company::factory()->for($employer)->create();
        $vacancy = Vacancy::factory()->for($company)->create();
        $applicant = User::factory()->applicant()->create();
        $resume = Resume::factory()->for($applicant)->withPdfFile('applicant.pdf')->create();

        Application::factory()->create([
            'vacancy_id' => $vacancy->id,
            'user_id' => $applicant->id,
            'resume_id' => $resume->id,
        ]);

        $this->actingAs($employer, 'api')
            ->getJson('/api/resumes/'.$resume->id.'/file')
            ->assertOk()
            ->assertDownload('applicant.pdf');
    }

    public function test_owner_downloads_pdf_through_api(): void
    {
        $applicant = User::factory()->applicant()->create();
        $resume = Resume::factory()->for($applicant)->withPdfFile()->create();

        $this->actingAs($applicant, 'api')
            ->get('/api/resumes/'.$resume->id.'/file')
            ->assertOk();
    }

    public function test_stranger_cannot_download_pdf_through_api(): void
    {
        $resume = Resume::factory()->withPdfFile()->create();
        $stranger = User::factory()->applicant()->create();

        $this->actingAs($stranger, 'api')
            ->getJson('/api/resumes/'.$resume->id.'/file')
            ->assertForbidden();
    }

    public function test_api_download_requires_authentication(): void
    {
        $resume = Resume::factory()->withPdfFile()->create();

        $this->getJson('/api/resumes/'.$resume->id.'/file')->assertUnauthorized();
    }
}
