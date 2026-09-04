<?php

namespace App\Enums;

enum UserRole: string
{
    case Employer = 'employer';
    case Applicant = 'applicant';

    public function label(): string
    {
        return trans("enums.user_roles.{$this->value}");
    }
}
