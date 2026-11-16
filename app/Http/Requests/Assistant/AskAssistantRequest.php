<?php

namespace App\Http\Requests\Assistant;

use Illuminate\Foundation\Http\FormRequest;

class AskAssistantRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'message' => ['required', 'string', 'max:1000'],
            'history' => ['nullable', 'array', 'max:6'],
            'history.*.role' => ['required', 'string', 'in:user,assistant'],
            'history.*.content' => ['required', 'string', 'max:1000'],
            'vacancy_id' => ['nullable', 'integer', 'exists:vacancies,id'],
        ];
    }

    protected function prepareForValidation(): void
    {
        if (is_string($this->input('message'))) {
            $this->merge(['message' => trim($this->input('message'))]);
        }

        $history = $this->input('history');

        if (is_array($history)) {
            $this->merge([
                'history' => array_map(function (mixed $entry): mixed {
                    if (is_array($entry) && isset($entry['content']) && is_string($entry['content'])) {
                        $entry['content'] = trim($entry['content']);
                    }

                    return $entry;
                }, $history),
            ]);
        }
    }
}
