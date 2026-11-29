<?php

namespace App\Models;

use App\Enums\EmploymentType;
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
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'employment_type' => EmploymentType::class,
        ];
    }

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
