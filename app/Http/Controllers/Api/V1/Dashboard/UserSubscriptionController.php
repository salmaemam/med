<?php

namespace App\Http\Controllers\Api\V1\Dashboard;

use App\Models\User;
use Illuminate\Support\Arr;
use Illuminate\Http\Request;
use App\Enum\SubscriptionEnum;
use App\Models\UserSubscription;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Api\BaseApiController;
use App\Repositories\Contracts\UserSubscriptionContract;
use App\Http\Requests\Api\V1\Dashboard\UserSubscriptionRequest;
use App\Http\Resources\Api\V1\Dashboard\UserSubscriptionResource;
use App\Http\Resources\SubscriptionDetailsResource;

class UserSubscriptionController extends BaseApiController
{
    /**
     * UserSubscriptionController constructor.
     * @param UserSubscriptionContract $repository
     */
    public function __construct(UserSubscriptionContract $repository)
    {
        $this->relations = ["user"];
        parent::__construct($repository, UserSubscriptionResource::class, "usersubscriptions");
    }

    public function get_data()
    {
        $this->conditions = ["status", SubscriptionEnum::ACTIVE];

        return parent::index();
    }

    public function showSubscriptions($subscription)
    {
        $subscription = UserSubscription::findOrFail($subscription);
         return $this->respondWithSuccess(__('UserSubscription added successfully'), [
            'details' => SubscriptionDetailsResource::make($subscription),
        ]);
    }
    public function store(UserSubscriptionRequest $request): JsonResponse
    {
        $UserSubscription = $this->repository->create($request->validated());
        return $this->respondWithSuccess(__('UserSubscription added successfully'), [
            'UserSubscription' => new UserSubscriptionResource($UserSubscription),
        ]);
    }

    /**
     * Display the specified resource.
     *
     * @param UserSubscription $UserSubscription
     * @return JsonResponse
     */
    public function show($user_id): JsonResponse
    {
        $user = User::findOrFail($user_id);

        $UserSubscription = $user->subscriptions()->latest()->get()->first();
        $UserSubscriptions = $user->subscriptions;

        return $this->respondWithSuccess(__('UserSubscription details'), [
            //'UserSubscriptions' => (new UserSubscriptionResource($UserSubscription)),
            "other_subscriptions" =>  SubscriptionDetailsResource::collection($UserSubscriptions)
        ]);
    }

    public function deActivate(UserSubscription $user_subscription, Request $request)
    {
        $user_subscription->update([
            "status" => SubscriptionEnum::InActiveByAdmin,
            "deactivation_reason" => $request->deactivation_reason
        ]);

        return $this->respondWithSuccess(__('UserSubscription deactivated successfully'), [
            'UserSubscription' => $user_subscription,
        ]);
    }

    public function extends( $subscription, Request $request)
    {
        $userSubscription = UserSubscription::findOrFail($subscription);
        $request->validate([
            'extention_days'   => 'required|integer|min:1',
            'extention_reason' => 'nullable|string',
        ]);

        // تسجيل عملية التمديد
        $userSubscription->extensions()->create([
            'subscription_id'   => $userSubscription->id,
            'extention_days'      => $request->extention_days,
            'extention_reason' => $request->extention_reason,
        ]);

        // تحديث تاريخ الانتهاء
        $newEndDate = \Carbon\Carbon::parse($userSubscription->end_date)
            ->addDays((int)$request->extention_days);

        $userSubscription->update([
            'end_date' => $newEndDate,
            'status'   => \App\Enum\SubscriptionEnum::ACTIVE, // مهم
        ]);

        #TODO
        /*يتم تحديث تاريخ انتهاء االشتراك مباشرة.
● يتم تسجيل العملية في سجل النظام.
إيقاف اشتراك مستخدم
● يمكن للمدير إيقاف االشتراك في حاالت الطوارئ )إساءة استخداس – طلب قانونق...).
● عند اإليقاف، تتحول حالة االشتراك إلى ملغي من اإلدارة.
● يظهر للمستخدم تنبيه عند الدخول:
"تم إیإيق اشاشترا من قبق إدإدا الالنظ"*/

        return $this->respondWithSuccess(
            __('Subscription extended successfully'),
            [
                'subscription' => $userSubscription,

            ]
        );
    }
}
