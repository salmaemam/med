<?php

namespace App\Repositories\Concretes;

use App\Models\UserSubscription;
use App\Repositories\Contracts\UserSubscriptionContract;

class UserSubscriptionConcrete extends BaseConcrete implements UserSubscriptionContract
{
    /**
     * UserSubscriptionConcrete constructor.
     * @param UserSubscription $model
     */
    public function __construct(UserSubscription $model)
    {
        parent::__construct($model);
    }
}
