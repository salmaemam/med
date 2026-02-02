<?php

namespace App\Enums;

enum ProfessionalTitle: string
{
    case INTERN_DOCTOR      = 'Intern-Doctor';
    case GENERAL_DOCTOR     = 'General-Doctor';
    case RESIDENT_DOCTOR    = 'Resident-Doctor';
    case DEPUTY             = 'Deputy';
    case SPECIALIST         = 'Specialist';
    case SENIOR_SPECIALIST  = 'Senior-Specialist';
    case CONSULTANT         = 'Consultant';
}
