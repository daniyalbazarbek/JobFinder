<?php

namespace Tests\Feature;

use App\Models\Application;
use App\Models\Company;
use App\Models\Resume;
use App\Models\User;
use App\Models\Vacancy;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ResumeFileUploadTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake(config('filesystems.default'));
    }

    public function test_applicant_can_create_resume_with_pdf_file(): void
    {
        $applicant = User::factory()->applicant()->create();

        $response = $this->actingAs($applicant, 'api')->post(route('resumes.store'), [
            'title' => 'PHP Developer',
            'file' => UploadedFile::fake()->create('cv.pdf', 120, 'application/pdf'),
        ]);

        $response->assertRedirect(route('resumes.edit', Resume::query()->where('user_id', $applicant->id)->firstOrFail()));

        $resume = Resume::query()->where('user_id', $applicant->id)->firstOrFail();

        Storage::disk(config('filesystems.default'))->assertExists($resume->file_path);
    }

    public function test_resume_stored_path_is_relative_and_keeps_original_name(): void
    {
        $applicant = User::factory()->applicant()->create();

        $this->actingAs($applicant, 'api')->post(route('resumes.store'), [
            'title' => 'PHP Developer',
            'file' => UploadedFile::fake()->create('My CV.pdf', 120, 'application/pdf'),
        ]);

        $resume = Resume::query()->where('user_id', $applicant->id)->firstOrFail();

        $this->assertStringStartsWith('resumes/', $resume->file_path);
        $this->assertSame('My CV.pdf', $resume->file_name);
        $this->assertTrue($resume->has_file);
    }

    public function test_non_pdf_file_is_rejected(): void
    {
        $applicant = User::factory()->applicant()->create();

        $this->actingAs($applicant, 'api')
            ->post(route('resumes.store'), [
                'title' => 'PHP Developer',
                'file' => UploadedFile::fake()->create('resume.docx', 120, 'application/msword'),
            ])
            ->assertSessionHasErrors('file');

        $this->assertDatabaseCount('resumes', 0);
    }

    public function test_file_larger_than_five_megabytes_is_rejected(): void
    {
        $applicant = User::factory()->applicant()->create();

        $this->actingAs($applicant, 'api')
            ->post(route('resumes.store'), [
                'title' => 'PHP Developer',
                'file' => UploadedFile::fake()->create('cv.pdf', 5121, 'application/pdf'),
            ])
            ->assertSessionHasErrors('file');

        $this->assertDatabaseCount('resumes', 0);
    }

    public function test_uploading_new_file_replaces_and_removes_the_previous_one(): void
    {
        $applicant = User::factory()->applicant()->create();
        $resume = Resume::factory()->for($applicant)->create();

        $this->actingAs($applicant, 'api')->put(route('resumes.update', $resume), [
            'title' => $resume->title,
            'file' => UploadedFile::fake()->create('first.pdf', 100, 'application/pdf'),
        ]);

        $firstPath = $resume->refresh()->file_path;

        Storage::disk(config('filesystems.default'))->assertExists($firstPath);

        $this->actingAs($applicant, 'api')->put(route('resumes.update', $resume), [
            'title' => $resume->title,
            'file' => UploadedFile::fake()->create('second.pdf', 100, 'application/pdf'),
        ]);

        $secondPath = $resume->refresh()->file_path;

        $this->assertNotSame($firstPath, $secondPath);
        $this->assertSame('second.pdf', $resume->file_name);

        Storage::disk(config('filesystems.default'))->assertExists($secondPath);
        Storage::disk(config('filesystems.default'))->assertMissing($firstPath);
    }

    public function test_remove_file_clears_the_stored_pdf(): void
    {
        $applicant = User::factory()->applicant()->create();
        $resume = Resume::factory()->for($applicant)->withPdfFile()->create();

        $path = $resume->file_path;

        Storage::disk(config('filesystems.default'))->assertExists($path);

        $this->actingAs($applicant, 'api')->put(route('resumes.update', $resume), [
            'title' => $resume->title,
            'remove_file' => '1',
        ])->assertRedirect(route('applicant.dashboard'));

        $resume->refresh();

        $this->assertNull($resume->file_path);
        $this->assertNull($resume->file_name);
        $this->assertFalse($resume->has_file);

        Storage::disk(config('filesystems.default'))->assertMissing($path);
    }

    public function test_edit_form_shows_stored_file_and_download_link(): void
    {
        $applicant = User::factory()->applicant()->create();
        $resume = Resume::factory()->for($applicant)->withPdfFile('cv.pdf')->create();

        $this->actingAs($applicant, 'api')
            ->get(route('resumes.edit', $resume))
            ->assertOk()
            ->assertSee('cv.pdf')
            ->assertSee(route('resumes.file.download', $resume), escape: false)
            ->assertSee('name="file"', escape: false)
            ->assertSee('enctype="multipart/form-data"', escape: false);
    }

    public function test_owner_can_download_the_pdf(): void
    {
        $applicant = User::factory()->applicant()->create();
        $resume = Resume::factory()->for($applicant)->withPdfFile('cv.pdf')->create();

        $response = $this->actingAs($applicant, 'api')->get(route('resumes.file.download', $resume));

        $response->assertOk()->assertDownload('cv.pdf');
    }

    public function test_employer_can_download_an_applicant_pdf(): void
    {
        $employer = User::factory()->employer()->create();
        $company = Company::factory()->for($employer)->create();
        $vacancy = Vacancy::factory()->for($company)->create();
        $applicant = User::factory()->applicant()->create();
        $resume = Resume::factory()->for($applicant)->withPdfFile()->create();

        Application::factory()->create([
            'vacancy_id' => $vacancy->id,
            'user_id' => $applicant->id,
            'resume_id' => $resume->id,
        ]);

        $this->actingAs($employer, 'api')
            ->get(route('resumes.file.download', $resume))
            ->assertOk();
    }

    public function test_employer_cannot_download_a_pdf_without_an_application(): void
    {
        $employer = User::factory()->employer()->create();
        $resume = Resume::factory()->withPdfFile()->create();

        $this->actingAs($employer, 'api')
            ->get(route('resumes.file.download', $resume))
            ->assertForbidden();
    }

    public function test_other_applicant_cannot_download_the_pdf(): void
    {
        $resume = Resume::factory()->withPdfFile()->create();
        $stranger = User::factory()->applicant()->create();

        $this->actingAs($stranger, 'api')
            ->get(route('resumes.file.download', $resume))
            ->assertForbidden();
    }

    public function test_guest_is_redirected_away_from_the_download_route(): void
    {
        $resume = Resume::factory()->withPdfFile()->create();

        $this->get(route('resumes.file.download', $resume))->assertRedirect();
    }

    public function test_downloading_a_resume_without_file_returns_not_found(): void
    {
        $applicant = User::factory()->applicant()->create();
        $resume = Resume::factory()->for($applicant)->create();

        $this->actingAs($applicant, 'api')
            ->get(route('resumes.file.download', $resume))
            ->assertNotFound();
    }

    public function test_deleting_a_resume_removes_the_stored_pdf(): void
    {
        $applicant = User::factory()->applicant()->create();
        $resume = Resume::factory()->for($applicant)->withPdfFile()->create();

        $path = $resume->file_path;

        $this->actingAs($applicant, 'api')
            ->deleteJson('/api/resumes/'.$resume->id)
            ->assertNoContent();

        Storage::disk(config('filesystems.default'))->assertMissing($path);
    }
}
