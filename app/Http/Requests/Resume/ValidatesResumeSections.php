<?php

namespace App\Http\Requests\Resume;

trait ValidatesResumeSections
{
    protected function prepareForValidation(): void
    {
        foreach (['experiences', 'educations'] as $section) {
            if ($this->boolean($section.'_present') && ! $this->has($section)) {
                $this->merge([$section => []]);
            }
        }
    }

    protected function sectionRules(): array
    {
        $rules = [];
        foreach (['experiences', 'educations'] as $section) {
            $rules[$section] = ['sometimes', 'array', 'max:20'];
            $rules["$section.*"] = ['array'];
            $rules["$section.*.start_date"] = ['required', 'date_format:Y-m-d', 'before_or_equal:today'];
            $rules["$section.*.end_date"] = ['nullable', 'required_unless:'.$section.'.*.is_current,1,true', 'date_format:Y-m-d', "after_or_equal:$section.*.start_date", 'before_or_equal:today', "prohibited_if:$section.*.is_current,1,true"];
            $rules["$section.*.is_current"] = ['sometimes', 'boolean'];
            $rules["$section.*.description"] = ['nullable', 'string', 'max:10000'];
        }
        $rules['experiences.*.company'] = ['required', 'string', 'max:255'];
        $rules['experiences.*.position'] = ['required', 'string', 'max:255'];
        $rules['educations.*.institution'] = ['required', 'string', 'max:255'];
        $rules['educations.*.degree'] = ['nullable', 'string', 'max:255'];
        $rules['educations.*.field_of_study'] = ['nullable', 'string', 'max:255'];

        return $rules;
    }
}
