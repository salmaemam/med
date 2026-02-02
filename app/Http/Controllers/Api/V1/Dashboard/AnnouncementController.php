<?php

namespace App\Http\Controllers\Api\V1\Dashboard;

use App\Enum\AnnouncementStatusEnum;
use App\Http\Controllers\Api\BaseApiController;
use App\Http\Requests\Api\V1\Dashboard\AnnouncementRequest;
use App\Http\Resources\Api\V1\Dashboard\AnnouncementDataResource;
use App\Http\Resources\Api\V1\Dashboard\AnnouncementResource;
use App\Models\Announcement ;
use App\Repositories\Contracts\AnnouncementContract;
use App\Traits\Notificationtrait;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Arr;

class AnnouncementController extends BaseApiController
{
    use Notificationtrait;
    /**
     * AnnouncementController constructor.
     * @param AnnouncementContract $repository
     */
    public function __construct(AnnouncementContract $repository)
    {

        parent::__construct($repository, AnnouncementResource::class , 'announcements');
    }

    public function additionalAnnouncements()
    {
        $announcements = Announcement::all();
        $additional_data = [
            "announcements_count" => $announcements->count(),
            "announcements_published_count" => $announcements->whereIn("status" , [AnnouncementStatusEnum::PUBLISHED , AnnouncementStatusEnum::ACTIVE])->count(),
            "announcements_finished_count" => $announcements->where("status" , AnnouncementStatusEnum::FINISHED)->count(),
            "announcements_payment_fail_count" => $announcements->where("status" , AnnouncementStatusEnum::PAYMENT_FAILED)->count(),
            "announcements_payment_fail_count" => $announcements->sum("package_price")

        ];


        return $this->respondWithSuccess("" ,$additional_data );
   //     return $this->respondWithArray($additional_data);
    }

    public function getPayments()
    {
        $this->relations = ["store"];
        return parent::index();
    }


    public  function getPaymentsDetails($id)
    {
        $Announcement = Announcement::findOrFail($id);
        return $this->respondWithSuccess(__('Announcement payment details'), [
            'Announcement' => (new AnnouncementResource($Announcement)),
        ]);
    }

    /**
     * Display the specified resource.
     *
     * @param Announcement $Announcement
     * @return JsonResponse
     */
    public function show(Announcement $Announcement): JsonResponse
    {
        return $this->respondWithSuccess(__('Announcement details'), [
            'Announcement' => (new AnnouncementResource($Announcement)),
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param AnnouncementRequest $request
     * @param Announcement $Announcement
     * @return JsonResponse
     */
    public function update(AnnouncementRequest $request, Announcement $Announcement): JsonResponse
    {
        $Announcement = $this->repository->update($Announcement, $request->all());
        return $this->respondWithSuccess(__('Announcement updated successfully'), [
            'Announcement' => (new AnnouncementResource($Announcement)),
        ]);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param Announcement $Announcement
     *
     * @return JsonResponse
     */
    public function destroy(Announcement $Announcement): JsonResponse
    {
        if($Announcement->status == AnnouncementStatusEnum::ACTIVE)
            {
                return $this->respondWithError(__("Announcement Already Active"));
            }
        $this->repository->remove($Announcement);
        //    $this->sendNotification($Announcement->store , "announcement_deleted_by_admin" , ["item" => $Announcement]);

        return $this->respondWithSuccess(trans('messages.responses.deleted'));
    }

    public function toggleAnnouncementStatus(Announcement $Announcement)
    {
        //$this->repository->toggleField($Announcement->id , "status");
        $current_status = $Announcement->status;

        if($current_status == AnnouncementStatusEnum::FINISHED)
            {
                return $this->respondWithError(__("Announcmeent Already finished"));
            }

        if($current_status == AnnouncementStatusEnum::PUBLISHED || $current_status == AnnouncementStatusEnum::NEW)
            {
                $Announcement->status = AnnouncementStatusEnum::REJECTED;

            //    $this->sendNotification($Announcement->store , "announcement_stopped_by_admin" , ["item" => $Announcement]);
            }

        if($current_status == AnnouncementStatusEnum::REJECTED)
            {
                $Announcement->status = AnnouncementStatusEnum::PUBLISHED;

             //   $this->sendNotification($Announcement->store , "announcement_republished" , ["item" => $Announcement]);

            }

        if($current_status == AnnouncementStatusEnum::ACTIVE)
            {
                return $this->respondWithError(__("Announcement Already Active"));

            }
        $Announcement->save();
        return $this->respondWithSuccess(__('status changed successfully') , );

    }

}
