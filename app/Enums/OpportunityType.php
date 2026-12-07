<?php

namespace App\Enums;

enum OpportunityType: string
{
    case Job = 'job';
    case Internship = 'internship';

    public function label(): string
    {
        return trans("enums.opportunity_types.{$this->value}");
    }
}
