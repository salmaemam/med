<?php

namespace App\Enums;

enum HealthFacilityType: string
{
    case GOVERNMENT_HOSPITAL = 'Government-Hospital';
    case PRIVATE_HOSPITAL    = 'Private-Hospital';
    case MEDICAL_COMPLEX     = 'Medical-Complex';
    case HEALTH_CENTER       = 'Health-Center';
    case CLINIC              = 'Clinic';
}
