<?php

namespace App\Enums;

enum VacancySource: string
{
    case Manual = 'manual';
    case Hh = 'hh';

    public function label(): string
    {
        return $this->value === self::Hh->value ? 'hh.kz' : trans('enums.vacancy_sources.manual');
    }
}
