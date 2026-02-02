<?php

namespace App\Repositories\Concretes;

use App\Models\SubSection;
use App\Repositories\Contracts\SubSectionContract;

class SubSectionConcrete extends BaseConcrete implements SubSectionContract
{
    /**
     * SubSectionConcrete constructor.
     * @param SubSection $model
     */
    public function __construct(SubSection $model)
    {
        parent::__construct($model);
    }
}
