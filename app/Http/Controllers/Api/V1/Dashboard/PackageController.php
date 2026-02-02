<?php

namespace App\Http\Controllers\Api\V1\Dashboard;

use App\Enum\AnnouncementStatusEnum;
use App\Http\Controllers\Api\BaseApiController;
use App\Http\Requests\Api\V1\Dashboard\PackageRequest;
use App\Http\Resources\Api\V1\Dashboard\PackageResource;
use App\Models\Announcement;
use App\Models\Package ;
use App\Repositories\Contracts\PackageContract;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Arr;

class PackageController extends BaseApiController
{
    /**
     * PackageController constructor.
     * @param PackageContract $repository
     */
    public function __construct(PackageContract $repository)
    {
        parent::__construct($repository, PackageResource::class, 'packages');
    }

    /**
     * @param PackageRequest $request
     * @return JsonResponse
     */
    public function store(PackageRequest $request): JsonResponse
    {
        $Package = $this->repository->create($request->validated());
        return $this->respondWithSuccess(__('Package added successfully'), [
            'Package' => new PackageResource($Package),
        ]);
    }

    /**
     * Display the specified resource.
     *
     * @param Package $Package
     * @return JsonResponse
     */
    public function show(Package $Package): JsonResponse
    {
        return $this->respondWithSuccess(__('Package details'), [
            'Package' => (new PackageResource($Package)),
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param PackageRequest $request
     * @param Package $Package
     * @return JsonResponse
     */
    public function update(PackageRequest $request, Package $Package): JsonResponse
    {
        $Package = $this->repository->update($Package, $request->all());
        return $this->respondWithSuccess(__('Package updated successfully'), [
            'Package' => (new PackageResource($Package)),
        ]);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param Package $Package
     *
     * @return JsonResponse
     */
    public function destroy(Package $Package): JsonResponse
    {
        if($Package->announcements()->where("status" , AnnouncementStatusEnum::ACTIVE)->exist())
            {
                return $this->respondWithError(__("This Package Has Active Announcements"));
            }
        $this->repository->remove($Package);

        return $this->respondWithSuccess(trans('messages.responses.deleted'));
    }


    public function togglePackageStatus(Package $package): JsonResponse
    {
        $package->activation = !$package->activation;
        $package->save();

        return $this->respondWithSuccess(__('Package status updated successfully'), [
            'package' => new PackageResource($package),
        ]);
    }
}
