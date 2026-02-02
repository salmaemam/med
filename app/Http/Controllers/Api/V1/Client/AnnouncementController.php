<?php

namespace App\Http\Controllers\Api\V1\Client;

use App\Models\User;
use App\Models\Package;
use Illuminate\Support\Arr;
use App\Models\Announcement;
use Illuminate\Http\Request;
use App\Enum\PaymentStatusEnum;
use App\Models\AnnouncementUser;
use App\Traits\Notificationtrait;
use Illuminate\Http\JsonResponse;
use App\Enum\AnnouncementStatusEnum;
use App\Jobs\SendNewAnnouncementNotification;
use App\Http\Controllers\Api\BaseApiController;
use App\Repositories\Contracts\AnnouncementContract;
use App\Http\Requests\Api\V1\Client\AnnouncementRequest;
use App\Http\Resources\Api\V1\Client\AnnouncementResource;

class AnnouncementController extends BaseApiController
{
        use Notificationtrait;

    /**
     * AnnouncementController constructor.
     * @param AnnouncementContract $repository
     */
    public function __construct(AnnouncementContract $repository)
    {
        parent::__construct($repository, AnnouncementResource::class, 'announcements');
    }

    public function myAnnouncement()
    {
        $this->conditions = ["where"=> ["store_id" => auth()->id()]];
        return parent::index();
    }

    public function clientHomeAnnouncements()
    {
        $user = auth()->user();
        $announcements = Announcement::where("city_id", $user->city_id)->where("status", AnnouncementStatusEnum::ACTIVE)->get();
        return $this->respondWithSuccess(__('Announcements'), [
            'Announcement' => AnnouncementResource::collection($announcements),
        ]);
    }

  public function clientHistoryAnnouncement(Request $request)
{
    $user = auth()->user();

    $announcementIds = AnnouncementUser::where('user_id', $user->id)
        ->pluck('announcement_id');

    $announcements = Announcement::whereIn('id', $announcementIds)
    ->when($request->filled('city_id'), function ($query) use ($request) {
            $query->where('city_id', $request->city_id);
        })
    ->get();

    return $this->respondWithSuccess(
        __('Announcements attendance history'),
        [
            'announcements' => AnnouncementResource::collection($announcements),
        ]
    );
}

    public function clientAttendAnnouncement( $Announcement)
    {
        $user = auth()->user();

        $Announcement = Announcement::findOrFail($Announcement);

        if(AnnouncementUser::where("user_id", $user->id)->where("announcement_id" , $Announcement->id)->first()){
            return $this->respondWithSuccess(__('Announcement already confirmed'), [
                'Announcement' => AnnouncementResource::make($Announcement),
            ]);
        }

        $Announcement->users()->create([
            "user_id" => $user->id
        ]);

        $additional = [
            "user_name" => $user->name,
            "current_users" => $Announcement->users()->count()
        ];
       $this->sendNotification( $Announcement->store, "user_attend_announcement" , ["item" => $Announcement] ,    $additional);

   /*      if($Announcement->users()->count() == $Announcement->package->users_count )
        {
            $this->sendNotification( $Announcement->store, "announcement_user_complete" , ["item" => $Announcement]);

        } */
    /*     if ($Announcement->users()->count() >= ($Announcement->package->users_count  * 0.8)) {

                // إرسال الإشعار
                $this->sendNotification(
                    $Announcement->store,
                    "Announcement_almost_full",
                    [
                        "item" => $Announcement,
                    ],
                     $additional 
                );
            } */
              

        return $this->respondWithSuccess(__('Announcement confirmed successfully'), [
            'Announcement' => AnnouncementResource::make($Announcement),
        ]);
    }
    public function clientShowAnnouncement(Announcement $Announcement)
    {
        return $this->respondWithSuccess(__('Announcement details'), [
            'Announcement' => AnnouncementResource::make($Announcement),
        ]);
    }
    public function clientAllAnnouncements()
    {
        $city = request()->city_id;
        $start_at = request()->start_at;
        $end_at = request()->end_at;

        $name = request()->name;

        $announcements = Announcement::query()
            ->when($city, function ($q) use ($city) {
                return $q->where("city_id", $city);
            })
          ->when($start_at && $end_at, function ($q) use ($start_at, $end_at) {
            $q->whereHas('dates', function ($dateQuery) use ($start_at, $end_at) {
                $dateQuery
                    ->whereDate('start_at', '<=', $start_at)
                    ->whereDate('end_at', '>=', $end_at);
            });
        })
            ->when($name, function ($q) use ($name) {
                return $q->where("name", "LIKE", "%$name%")->orWhereHas("store.providerDetails", function ($q) use ($name) {
                    return $q->where("brand_name", "LIKE", "%$name%");
                });
            })
            ->orderBy('created_at', 'desc')
            ->get();


        return $this->respondWithSuccess(__('Announcement added successfully'), [
            'Announcement' => AnnouncementResource::collection($announcements),
        ]);
    }

    public function scanUser(Announcement $Announcement , User $User)
    {
        $joined = $Announcement->users()->where("user_id" , $User->id)->first();

        if($Announcement->users()->where("is_scaned" , true)->count() >= $Announcement->package->users_count){
            return $this->respondWithSuccess(__('Announcement capacity full '), [
                'Announcement' => AnnouncementResource::make($Announcement),
            ]);
        }
        $joined->update([
            "is_scaned" => true,
            "scaned_at" => now()
        ]);

        #TODO notifications 
          $this->sendNotification(
                    $Announcement->store,
                    "qr_scaned",
                    [
                        "item" => $Announcement,
                    ]
                );

         return $this->respondWithSuccess(__('Announcement scaned successfully'), [
            'Announcement' => AnnouncementResource::make($Announcement),
        ]);
    }
    /**
     * @param AnnouncementRequest $request
     * @return JsonResponse
     */
    public function store(AnnouncementRequest $request): JsonResponse
    {
        $Setting = Setting("general-settings");
        $package = Package::find($request->package_id);
        $data =  collect($request->validated())
            ->merge([
                "store_id" => auth()->id(),
                "status" => AnnouncementStatusEnum::NOTPAYED,
                "package_price" => $package->price,
                "tax_in_value" => (int)$Setting->tax,
                "payemnt_status" => PaymentStatusEnum::NOTPAYED,
                "payemnt_method" => "online",
                "payed_at" => now()
            ])
            ->except('images', "dates")
            ->toArray();

        $Announcement = $this->repository->create($data);

        foreach($request->dates as $date){
            $Announcement->dates()->create(
                 $date
            );
        }
        if ($Announcement  && $request->hasFile('images')) {
            $images = $request->file('images');
            foreach ($images as $image) {
                $Announcement->addMedia($image)->toMediaCollection('announcement_images');
            }
        }

        /*/  TODO
         .2 إشعار فشل الدفع
● ُيرسل عندما:
تفشل عملية الدفع أثناء إنشاء اإلعالن.
● صيغة اإلشعار:
● فشل الدفع
حدث خطأ أثناء عملية الدفع إلعالن: اسم امسعلان}.
يمكنك إعادة المحاولة من قسم "إعالناتي".
*/
       // SendNewAnnouncementNotification::dispatch($Announcement);

        $this->sendNotification(auth()->user() , "announcement_published" , ["item" => $Announcement]);
        return $this->respondWithSuccess(__('Announcement added successfully'), [
            'Announcement' => new AnnouncementResource($Announcement),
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
        $package = Package::find($request->package_id);
        $data =  collect($request->validated())
            ->merge([
                "store_id" => auth()->id(),
                "status" => AnnouncementStatusEnum::PUBLISHED,
                "package_price" => $package->price,
                "tax_in_value" => 11,
            ])
            ->except('images')
            ->toArray();

        $Announcement = $this->repository->update($Announcement, $data);


        if ($Announcement && $request->hasFile('images')) {
            // Clear all existing images first
            $Announcement->clearMediaCollection('announcement_images');

            // Add new images
            $images = $request->file('images');
            foreach ($images as $image) {
                $Announcement->addMedia($image)->toMediaCollection('announcement_images');
            }
        }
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
        $this->repository->remove($Announcement);
        return $this->respondWithSuccess(trans('messages.responses.deleted'));
    }


    public function payAnnouncement(Announcement $Announcement)
    {
        if($Announcement->status != AnnouncementStatusEnum::NOTPAYED)
        {
            return $this->respondWithError(__("this announcement already payed"));
        }
     
        $Announcement->update([
            "status" => AnnouncementStatusEnum::PUBLISHED,
            "payemnt_status" => PaymentStatusEnum::SUCCESSED,
            "payemnt_method" => "online",
            "payed_at" => now()

        ]);
     //   $this->sendNotification(auth()->user() , "announcement_published" , ["item" => $Announcement]);

        return $this->respondWithSuccess(__('Announcement paid successfully'), [
            'Announcement' => AnnouncementResource::make($Announcement),
        ]);
    }
}
