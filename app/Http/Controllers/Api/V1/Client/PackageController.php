<?php

namespace App\Http\Controllers\Api\V1\Client;

use Illuminate\Http\Request;
use App\Traits\ApiResponseTrait;
use App\Http\Controllers\Controller;
use App\Repositories\Contracts\PackageContract;
use App\Http\Resources\Api\V1\Dashboard\PackageResource;
use App\Models\Package;

class PackageController extends Controller
{
    use ApiResponseTrait;

    public function __construct(private PackageContract $repository)
    {
       // parent::__construct($repository, PackageResource::class, 'packages');
    }
    public function index()
    {
        $packages = Package::where("activation" , true)->get();

        return $this->respondWithCollection(PackageResource::collection(   $packages));
    }
}
