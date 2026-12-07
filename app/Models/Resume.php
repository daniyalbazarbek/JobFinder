<?php

namespace App\Models;

use Database\Factories\ResumeFactory;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Resume extends Model
{
    /** @use HasFactory<ResumeFactory> */
    use HasFactory;

    /**
     * `file_path` and `file_name` are intentionally excluded: they are
     * server-controlled and only written by ResumeService.
     */
    protected $fillable = [
        'user_id',
        'title',
        'summary',
        'phone',
        'city',
        'experience_years',
        'education',
        'skills',
        'expected_salary',
        'currency',
        'is_active',
        'university',
        'faculty',
        'study_program',
        'study_year',
        'graduation_year',
        'gpa',
        'academic_interests',
        'languages',
        'availability',
        'open_to_offers',
    ];

    protected static function booted(): void
    {
        static::deleting(function (Resume $resume): void {
            if ($resume->file_path) {
                Storage::disk(config('filesystems.default'))->delete($resume->file_path);
            }
        });
    }

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'skills' => 'array',
            'academic_interests' => 'array',
            'languages' => 'array',
            'open_to_offers' => 'boolean',
            'gpa' => 'float',
        ];
    }

    protected function hasFile(): Attribute
    {
        return Attribute::get(fn (): bool => filled($this->file_path));
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function applications(): HasMany
    {
        return $this->hasMany(Application::class);
    }

    public function experiences(): HasMany
    {
        return $this->hasMany(ResumeExperience::class)->orderBy('sort_order')->orderBy('id');
    }

    public function educations(): HasMany
    {
        return $this->hasMany(ResumeEducation::class)->orderBy('sort_order')->orderBy('id');
    }
}
