<?php

namespace App\Http\Requests\Web;

class UpdateVacancyRequest extends StoreVacancyRequest
{
    public function rules(): array
    {
        return array_merge(parent::rules(), [
            'is_active' => ['sometimes', 'boolean'],
        ]);
    }
}
