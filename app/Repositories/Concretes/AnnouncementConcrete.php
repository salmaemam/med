<?php

namespace App\Repositories\Concretes;

use App\Models\Announcement;
use App\Repositories\Contracts\AnnouncementContract;

class AnnouncementConcrete extends BaseConcrete implements AnnouncementContract
{
    /**
     * AnnouncementConcrete constructor.
     * @param Announcement $model
     */
    public function __construct(Announcement $model)
    {
        parent::__construct($model);
    }
}
