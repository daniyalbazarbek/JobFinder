<?php

namespace App\Http\Requests\Web;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProfileCompanyRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isEmployer() ?? false;
    }

    public function rules(): array
    {
        return [
            'company.name' => ['required', 'string', 'max:255'],
            'company.description' => ['nullable', 'string', 'max:10000'],
            'company.website' => ['nullable', 'url:http,https', 'max:255'],
            'company.logo_url' => ['nullable', 'url:http,https', 'max:255'],
            'company.location' => ['nullable', 'string', 'max:255'],
        ];
    }

    public function attributes(): array
    {
        return [
            'company.name' => __('profile.company_name'),
            'company.description' => __('profile.description'),
            'company.website' => __('profile.website'),
            'company.logo_url' => __('profile.logo_url'),
            'company.location' => __('profile.location'),
        ];
    }
}
