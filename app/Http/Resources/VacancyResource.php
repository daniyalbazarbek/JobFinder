<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class VacancyResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'slug' => $this->slug,
            'url' => route('vacancies.show', $this->resource),
            'company_id' => $this->company_id,
            'company_name' => $this->displayCompanyName(),
            'source' => $this->source?->value,
            'source_label' => $this->source?->label(),
            'is_external' => $this->isExternal(),
            'external_id' => $this->external_id,
            'external_url' => $this->external_url,
            'title' => $this->title,
            'description' => $this->description,
            'salary_from' => $this->salary_from,
            'salary_to' => $this->salary_to,
            'currency' => $this->currency,
            'employment_type' => $this->employment_type->value,
            'employment_type_label' => $this->employment_type->label(),
            'opportunity_type' => $this->opportunity_type?->value,
            'opportunity_type_label' => $this->opportunity_type?->label(),
            'duration_months' => $this->duration_months,
            'stipend' => $this->stipend,
            'application_deadline' => $this->application_deadline?->toDateString(),
            'required_study_year' => $this->required_study_year,
            'required_study_program' => $this->required_study_program,
            'seats' => $this->seats,
            'is_remote' => $this->is_remote,
            'language' => $this->language,
            'location' => $this->location,
            'is_active' => $this->is_active,
            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String(),
        ];
    }
}
