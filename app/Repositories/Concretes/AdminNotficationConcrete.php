<?php

namespace App\Repositories\Concretes;

use App\Models\AdminNotfication;
use App\Repositories\Contracts\AdminNotficationContract;

class AdminNotficationConcrete extends BaseConcrete implements AdminNotficationContract
{
    /**
     * AdminNotficationConcrete constructor.
     * @param AdminNotfication $model
     */
    public function __construct(AdminNotfication $model)
    {
        parent::__construct($model);
    }
}
