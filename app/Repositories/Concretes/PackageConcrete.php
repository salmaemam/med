<?php

namespace App\Repositories\Concretes;

use App\Models\Package;
use App\Repositories\Contracts\PackageContract;

class PackageConcrete extends BaseConcrete implements PackageContract
{
    /**
     * PackageConcrete constructor.
     * @param Package $model
     */
    public function __construct(Package $model)
    {
        parent::__construct($model);
    }

    public function all()
    {
        $conditions = [
            ['activation', '=', 1]
        ];

        return parent::search( filters: [],     
        relations: [],    
        applyOrder: true,
        page: false,     
        limit: 50,
        orderBy: 'id',
        orderDir: 'desc',
        conditions: $conditions);

    }
}
