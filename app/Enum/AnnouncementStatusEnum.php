<?php

namespace App\Enum;

enum AnnouncementStatusEnum: string
{
    public const PENDING = 'pending';
    public const ACTIVE = 'active';
    public const INACTIVE = 'inactive';
    public const REJECTED = 'rejected';
    public const PUBLISHED = 'published';
    public const FINISHED = "finished";
    public const NEW = "new";
    public const NOTPAYED ="not_payed";
    public const PAYMENT_FAILED = "payment_failed";
}