<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ApplicationResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => $this->resource->id,
            'vacancy_id' => $this->resource->vacancy_id,
            'user_id' => $this->resource->user_id,
            'resume_id' => $this->resource->resume_id,
            'cover_letter' => $this->resource->cover_letter,
            'status' => $this->resource->status->value,
            'status_label' => $this->resource->status->label(),
            'created_at' => $this->resource->created_at?->toIso8601String(),
            'updated_at' => $this->resource->updated_at?->toIso8601String(),
        ];
    }
}
