<?php

namespace App\Http\Controllers\Api\V1\Dashboard;

use App\Http\Controllers\Api\BaseApiController;
use App\Http\Requests\Api\V1\Dashboard\SubSectionRequest;
use App\Http\Resources\Api\V1\Dashboard\SubSectionResource;
use App\Models\SubSection ;
use App\Repositories\Contracts\SubSectionContract;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Arr;

class SubSectionController extends BaseApiController
{
    /**
     * SubSectionController constructor.
     * @param SubSectionContract $repository
     */
    public function __construct(SubSectionContract $repository)
    {
        parent::__construct($repository, SubSectionResource::class, 'subSections');
    }

    /**
     * @param SubSectionRequest $request
     * @return JsonResponse
     */
    public function store(SubSectionRequest $request): JsonResponse
    {
        $SubSection = $this->repository->create($request->validated());
        return $this->respondWithSuccess(__('SubSection added successfully'), [
            'SubSection' => new SubSectionResource($SubSection),
        ]);
    }

    /**
     * Display the specified resource.
     *
     * @param SubSection $SubSection
     * @return JsonResponse
     */
    public function show(SubSection $SubSection): JsonResponse
    {
        return $this->respondWithSuccess(__('SubSection details'), [
            'SubSection' => (new SubSectionResource($SubSection)),
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param SubSectionRequest $request
     * @param SubSection $SubSection
     * @return JsonResponse
     */
    public function update(SubSectionRequest $request, SubSection $SubSection): JsonResponse
    {
        $SubSection = $this->repository->update($SubSection, $request->all());
        return $this->respondWithSuccess(__('SubSection updated successfully'), [
            'SubSection' => (new SubSectionResource($SubSection)),
        ]);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param SubSection $SubSection
     *
     * @return JsonResponse
     */
    public function destroy(SubSection $SubSection): JsonResponse
    {
        $this->repository->remove($SubSection);
        return $this->respondWithSuccess(trans('messages.responses.deleted'));
    }


}
