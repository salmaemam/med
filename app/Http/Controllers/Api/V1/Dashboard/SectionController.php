<?php

namespace App\Http\Controllers\Api\V1\Dashboard;

use App\Models\Section;
use App\Models\SubSection;
use Illuminate\Support\Arr;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Api\BaseApiController;
use App\Repositories\Contracts\SectionContract;
use App\Http\Requests\Api\V1\Dashboard\SectionRequest;
use App\Http\Resources\Api\V1\Dashboard\SectionResource;
use App\Http\Resources\Api\V1\Dashboard\SubSectionResource;
use App\Http\Resources\Api\V1\Dashboard\SectionBreifResource;
use App\Http\Controllers\Api\V1\Dashboard\SubSectionController;
use App\Http\Resources\Api\V1\Dashboard\SubSectionBreifResource;

class SectionController extends BaseApiController
{
    /**
     * SectionController constructor.
     * @param SectionContract $repository
     */
    public function __construct(SectionContract $repository)
    {
        parent::__construct($repository, SectionResource::class, 'sections');
    }

    public function getSections()
    {
        $sections = Section::all();

        return $this->respondWithSuccess("--", ["sections" => SectionBreifResource::collection($sections)]);
    }

    public function getSubSections(Section $Section)
    {

        $subs = SubSection::where("section_id", $Section->id)->get();
        return $this->respondWithSuccess("--", ["subs" => SubSectionBreifResource::collection($subs)]);
    }
    /**
     * @param SectionRequest $request
     * @return JsonResponse
     */
    public function store(SectionRequest $request): JsonResponse
    {

        $Section = $this->repository->create($request->except("_method", "image"));

        if ($request->hasFile('image')) {

            $Section->addMedia($request->image)->toMediaCollection('section_image');
        }

        return $this->respondWithSuccess(__('Section added successfully'), [
            'Section' => new SectionResource($Section),
        ]);
    }

    /**
     * Display the specified resource.
     *
     * @param Section $Section
     * @return JsonResponse
     */
    public function show(Section $Section): JsonResponse
    {
        return $this->respondWithSuccess(__('Section details'), [
            'Section' => (new SectionResource($Section)),
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param SectionRequest $request
     * @param Section $Section
     * @return JsonResponse
     */
    public function update(SectionRequest $request, Section $Section): JsonResponse
    {
        $Section = $this->repository->update($Section, $request->except("_method", "image"));

        if ($request->hasFile('image')) {
            $Section->clearMediaCollection('section_image');
            $Section->addMedia($request->image)->toMediaCollection('section_image');
        }

        return $this->respondWithSuccess(__('Section updated successfully'), [
            'Section' => (new SectionResource($Section)),
        ]);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param Section $Section
     *
     * @return JsonResponse
     */
    public function destroy(Section $Section): JsonResponse
    {
        $this->repository->remove($Section);
        return $this->respondWithSuccess(trans('messages.responses.deleted'));
    }
}
