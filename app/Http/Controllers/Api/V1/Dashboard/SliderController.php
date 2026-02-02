<?php

namespace App\Http\Controllers\Api\V1\Dashboard;

use App\Http\Controllers\Api\BaseApiController;
use App\Http\Requests\Api\V1\Dashboard\SliderRequest;
use App\Http\Resources\Api\V1\Dashboard\SliderResource;
use App\Models\Slider ;
use App\Repositories\Contracts\SliderContract;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Arr;

class SliderController extends BaseApiController
{
    /**
     * SliderController constructor.
     * @param SliderContract $repository
     */
    public function __construct(SliderContract $repository)
    {
        parent::__construct($repository, SliderResource::class, 'sliders');
    }

    /**
     * @param SliderRequest $request
     * @return JsonResponse
     */
    public function store(SliderRequest $request): JsonResponse
    {
        $Slider = $this->repository->create($request->except("media"));

        if ($request->has("media")) {
            uploadImage('slider_media', $request->file('media'), $Slider);
        }

        return $this->respondWithSuccess(__('Slider added successfully'), [
            'Slider' => new SliderResource($Slider),
        ]);
    }

    /**
     * Display the specified resource.
     *
     * @param Slider $Slider
     * @return JsonResponse
     */
    public function show(Slider $Slider): JsonResponse
    {
        return $this->respondWithSuccess(__('Slider details'), [
            'Slider' => (new SliderResource($Slider)),
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param SliderRequest $request
     * @param Slider $Slider
     * @return JsonResponse
     */
    public function update(SliderRequest $request, Slider $Slider): JsonResponse
    {
        $Slider = $this->repository->update($Slider, $request->except("media" , "_method"));
        if ($request->has("media")) {
            deleteMedia($Slider , "slider_media" );
            uploadImage('slider_media', $request->file('media'), $Slider);
        }
        return $this->respondWithSuccess(__('Slider updated successfully'), [
            'Slider' => (new SliderResource($Slider)),
        ]);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param Slider $Slider
     *
     * @return JsonResponse
     */
    public function destroy(Slider $Slider): JsonResponse
    {
        $this->repository->remove($Slider);
        return $this->respondWithSuccess(trans('messages.responses.deleted'));
    }


}
