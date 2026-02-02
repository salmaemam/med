<?php

namespace App\Repositories\Concretes;

use App\Models\Slider;
use App\Repositories\Contracts\SliderContract;

class SliderConcrete extends BaseConcrete implements SliderContract
{
    /**
     * SliderConcrete constructor.
     * @param Slider $model
     */
    public function __construct(Slider $model)
    {
        parent::__construct($model);
    }
}
