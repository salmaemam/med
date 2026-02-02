<?php

namespace App\Repositories\Concretes;

use App\Models\Provider;
use App\Repositories\Contracts\ProviderContract;

class ProviderConcrete extends BaseConcrete implements ProviderContract
{
    /**
     * ProviderConcrete constructor.
     * @param Provider $model
     */
    public function __construct(Provider $model)
    {
        parent::__construct($model);
    }
}
