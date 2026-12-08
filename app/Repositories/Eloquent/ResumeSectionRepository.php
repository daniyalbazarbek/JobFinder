<?php

namespace App\Repositories\Eloquent;

use App\Models\Resume;
use App\Repositories\Interfaces\ResumeSectionRepositoryInterface;
use Illuminate\Support\Arr;

class ResumeSectionRepository implements ResumeSectionRepositoryInterface
{
    public function syncForResume(Resume $resume, array $sections): void
    {
        foreach (['experiences', 'educations'] as $section) {
            if (! array_key_exists($section, $sections)) {
                continue;
            }
            // Replace only the owning resume's entries. Client-supplied IDs are never used.
            $resume->{$section}()->delete();
            $allowed = $section === 'experiences'
                ? ['company', 'position', 'start_date', 'end_date', 'is_current', 'description']
                : ['institution', 'degree', 'field_of_study', 'start_date', 'end_date', 'is_current', 'description'];
            foreach (array_values($sections[$section] ?? []) as $index => $entry) {
                $entry = Arr::only($entry, $allowed);
                $entry['is_current'] = (bool) ($entry['is_current'] ?? false);
                $entry['sort_order'] = $index;
                $resume->{$section}()->create($entry);
            }
            $resume->unsetRelation($section);
        }
    }
}
