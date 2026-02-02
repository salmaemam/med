<?php

namespace App\Observers;

use App\Models\FinancialReport;
use App\Models\UserSubscription;
use Illuminate\Support\Facades\Log;

class SubscriptionObserver
{
    public function created(UserSubscription $subscription): void
    {
    //    Log::info("observer ---- start here with subscription : "+ $subscription->id);

        $setting = Setting("general-settings");

        $user = $subscription->user;
        $baseAmount = $setting->user_subscription_price ?? 0;
        $tax =  $setting->tax;
        $tax_in_value =   $baseAmount  + ($tax * $baseAmount /100);


        $fin = FinancialReport::create([
            'user_id'           => $user->id,
            'user_name'         => $user->name,
            'mobile_number'     => $user->mobile,
            'user_type'         => $user->type ,
          //  'item_name'         => "subscription",
            "transactionable_id"   => $subscription->id,
            "transactionable_type" => get_class($subscription),
            'original_price'        =>    $baseAmount,
            'tax_in_value'          => $tax_in_value,
            'total_price'          =>  $baseAmount + $tax_in_value,
            'system_profit'         => $baseAmount,
            'status'            => 'success',
            'transaction_date'  => now(),
            "payment_method" => "online",
            "transaction_id" => 1
        ]);
//        Log::info("observer ---- start here with finaiacl row : "+ $fin?->id);

    }
}
