<?php

namespace App\Http\Controllers\Api\V1\Client;

use App\Http\Controllers\Api\BaseApiController;
use App\Http\Requests\Api\V1\Client\SliderRequest;
use App\Http\Resources\Api\V1\Client\SliderResource;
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

     public function individualSlider()
    {
        $this->conditions = ['where' => ['app' => "individual" , 'status' => "active"] ];
    
        return parent::index();
    }

      public function storeSlider()
    {
        $this->conditions =['where' => ['app' => "store" , 'status' => "active"]];

        return parent::index();
    }

    public function store(SliderRequest $request): JsonResponse
    {
        $Slider = $this->repository->create($request->validated());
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
        $Slider = $this->repository->update($Slider, $request->all());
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
