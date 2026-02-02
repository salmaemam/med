<?php

namespace App\Enum;


enum ContactUsTypesEnum: string
{

    case REQUEST = 'Request';
    case SUGGESTION = 'Suggestion';
    case INQUIRY = 'Inquiry';
    case COMPLAINT = 'Complaint';
    case ANOTHER = 'Another';
}
