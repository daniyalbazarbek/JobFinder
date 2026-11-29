<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ResumeResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'user_id' => $this->user_id,
            'title' => $this->title,
            'summary' => $this->summary,
            'phone' => $this->phone,
            'city' => $this->city,
            'experience_years' => $this->experience_years,
            'education' => $this->education,
            'experiences' => $this->experiences,
            'educations' => $this->educations,
            'skills' => $this->skills,
            'expected_salary' => $this->expected_salary,
            'currency' => $this->currency,
            'is_active' => $this->is_active,
            'has_file' => $this->has_file,
            'file_name' => $this->file_name,
            'file_url' => $this->has_file ? route('api.resumes.file.download', $this->id) : null,
            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String(),
        ];
    }
}
