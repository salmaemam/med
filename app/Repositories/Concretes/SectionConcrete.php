<?php

namespace App\Repositories\Concretes;

use App\Models\Section;
use App\Repositories\Contracts\SectionContract;

class SectionConcrete extends BaseConcrete implements SectionContract
{
    /**
     * SectionConcrete constructor.
     * @param Section $model
     */
    public function __construct(Section $model)
    {
        parent::__construct($model);
    }
}
