<?php

namespace App\Http\Controllers\Api\V1\Client;

use Illuminate\Http\Request;
use App\Enum\SubscriptionEnum;
use App\Traits\ApiResponseTrait;
use App\Http\Controllers\Controller;
use App\Http\Resources\Api\V1\Dashboard\UserSubscriptionResource;

class SubscriptionController extends Controller
{
    use ApiResponseTrait;

    public function getSubscriptionsPrice()
    {
        $settings = Setting("general-settings");

        $user_subscription_price = (float)$settings->user_subscription_price;
        $tax = (float) $settings->tax;

        return $this->respondWithArray([
            "data" => [
                "free_trail_duration" => (int)$settings->free_trail_days,
                "subscription_price" => $user_subscription_price,
                "tax" => $tax,
                "total_price" => $user_subscription_price + ($user_subscription_price * $tax / 100)
            ]
        ]);
    }


    public function subscripe()
    {
        $user = auth()->user();
        $trialEndsAt = $user->created_at->addDays($user->free_trial_days);

        if (now()->lessThan($trialEndsAt)) {
            return $this->setStatusCode(400)->respondWithError(__("You are still on free trial period"));
        }

        if ($user->Subscriptions()->exists() && $user->Subscriptions()->latest()->first()->isActive()) {

            return $this->setStatusCode(400)->respondWithError(__("You already have an active subscription"));
        }
        $settings = Setting("general-settings");

        #TODO في حال فشل عملية الدفع، يظهر للمستخدم تنبيه:
        //"فشلت عملية الدفع، يرجى المحاولة مرة أخرى"


        $user_subscription_price = (float)$settings->user_subscription_price;
        $tax = (float) $settings->tax;
        $total_price = $user_subscription_price + ($user_subscription_price * $tax / 100);

        $user->Subscriptions()->create([
            "start_date" => now(),
            "end_date" => now()->addDays(30),
            "price" => $user_subscription_price,
            "tax_in_value" => $total_price - $user_subscription_price,
            "status" => SubscriptionEnum::ACTIVE
        ]);

        #TODO send notification to user and admin 

        return $this->respondWithSuccess("Subscription created successfully");
    }


    public function getSubscriptionsHistory()
    {
        $user = auth()->user();

  $settings = Setting("general-settings");

        #TODO في حال فشل عملية الدفع، يظهر للمستخدم تنبيه:
        //"فشلت عملية الدفع، يرجى المحاولة مرة أخرى"


        $user_subscription_price = (float)$settings->user_subscription_price;
        $tax = (float) $settings->tax;
        $total_price = $user_subscription_price + ($user_subscription_price * $tax / 100);


        if ($user->in_free_trial) {
            return $this->respondWithSuccess(
                __('You are still in the free trial period. :days days left in your account.', [
                    'days' => $user->free_trail_days,
                ]),
                [
                    "subscription_price" => $total_price,
                    "user_free_trail_remaning_days" => $user->free_trail_days,
                    "user_subscription_status" => $user->subscription_status,
                    'user_in_free_trial' => $user->in_free_trial,
                   // 'remaining_free_trial_days' => $user->free_trail_days,
                    "free_trial_start" => $user->created_at,
                 //   "free_trial_end" => $user->created_at->addDays( $user->free_trail_days),
                    "free_trial_end" => $user->created_at->copy()->addDays((int)$user->free_trail_days),

                    'history'            => null,
                ]
            );
        }

        $subscription = $user->subscriptions()->latest()->first();
        return $this->respondWithSuccess(
            __('Subscriptions history'),
            [
                "user_free_trail_remaning_days" => $user->free_trail_days,
                "user_subscription_status" => $user->subscription_status,
                'user_in_free_trial' => $user->in_free_trial,
                'history'            => UserSubscriptionResource::make($subscription),
            ]
        );
    }
}
