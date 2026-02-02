<?php

namespace App\Enum;

Enum PaymentStatusEnum :String
{
    case SUCCESSED = "successed";
    case FAIlED = "failed";
    case REFUND = "refund";
    case NOTPAYED = "not_payed";
}