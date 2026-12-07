<?php

namespace App\Models;

use App\Enums\EmploymentType;
use App\Enums\OpportunityType;
use App\Enums\VacancySource;
use Database\Factories\VacancyFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Vacancy extends Model
{
    /** @use HasFactory<VacancyFactory> */
    use HasFactory, SoftDeletes;

    protected static function booted(): void
    {
        static::created(function (Vacancy $vacancy) {
            // The ID suffix guarantees uniqueness and URLs stay stable on title edits.
            $vacancy->forceFill([
                'slug' => (Str::slug(Str::limit($vacancy->title, 160, '')) ?: 'job').'-'.$vacancy->id,
            ])->saveQuietly();
        });
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function resolveRouteBindingQuery($query, $value, $field = null)
    {
        // Keep existing API clients and old bookmarked numeric URLs working.
        return parent::resolveRouteBindingQuery($query, $value, $field ?? (ctype_digit((string) $value) ? 'id' : 'slug'));
    }

    protected $fillable = [
        'company_id',
        'title',
        'description',
        'salary_from',
        'salary_to',
        'currency',
        'employment_type',
        'location',
        'is_active',
        'opportunity_type',
        'duration_months',
        'stipend',
        'application_deadline',
        'required_study_year',
        'required_study_program',
        'seats',
        'is_remote',
        'language',
        'source',
        'external_id',
        'external_url',
        'external_company_name',
        'external_company_logo',
        'source_published_at',
        'imported_at',
        'is_external',
        'raw_payload',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'employment_type' => EmploymentType::class,
            'opportunity_type' => OpportunityType::class,
            'source' => VacancySource::class,
            'application_deadline' => 'date',
            'source_published_at' => 'datetime',
            'imported_at' => 'datetime',
            'is_remote' => 'boolean',
            'is_external' => 'boolean',
            'raw_payload' => 'array',
        ];
    }

    public function isInternship(): bool
    {
        return $this->opportunity_type === OpportunityType::Internship;
    }

    public function isExternal(): bool
    {
        return $this->is_external || $this->source === VacancySource::Hh;
    }

    public function displayCompanyName(): string
    {
        return $this->external_company_name ?: $this->company?->name ?: '';
    }

    public function displayCompanyLogo(): ?string
    {
        return $this->external_company_logo ?: $this->company?->logo_url;
    }

    /**
     * @return BelongsTo<Company, $this>
     */
    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function applications(): HasMany
    {
        return $this->hasMany(Application::class);
    }

    public function favorites(): HasMany
    {
        return $this->hasMany(Favorite::class);
    }
}
