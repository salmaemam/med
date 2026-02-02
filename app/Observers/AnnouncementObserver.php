<?php

namespace App\Observers;

use App\Models\Announcement;
use App\Models\FinancialReport;

class AnnouncementObserver
{
    /**
     * Handle the Announcement "created" event.
     */
    public function created(Announcement $announcement): void
    {
        //
    }

    /**
     * Handle the Announcement "updated" event.
     */
    public function updated(Announcement $announcement): void
    {
        // Check if 'payment' column changed
        if ($announcement->wasChanged('payemnt_status')) {

            $setting = Setting("general-settings");

            $user = $announcement->store;
            $baseAmount = $announcement->package->price ?? 0;
            $tax =  $setting->tax;
            $tax_in_value =   $baseAmount  + ($tax * $baseAmount /100);


            $fin = FinancialReport::create([
                'user_id'           => $user->id,
                'user_name'         => $user->name,
                'mobile_number'     => $user->mobile,
                'user_type'         => $user->type ?? 'individual',
                //  'item_name'         => "subscription",
                "transactionable_id"   => $announcement->id,
                "transactionable_type" =>  get_class($announcement),
                'original_price'        =>    $baseAmount,
                'tax_in_value'          => $tax_in_value,
                'total_price'          =>  $baseAmount + $tax_in_value,
                'system_profit'         => $baseAmount,
                'status'            => 'success',
                'transaction_date'  => now(),
                "payment_method" => "online",
                "transaction_id" => 1
            ]);
        }
    }
    /**
     * Handle the Announcement "deleted" event.
     */
    public function deleted(Announcement $announcement): void
    {
        //
    }

    /**
     * Handle the Announcement "restored" event.
     */
    public function restored(Announcement $announcement): void
    {
        //
    }

    /**
     * Handle the Announcement "force deleted" event.
     */
    public function forceDeleted(Announcement $announcement): void
    {
        //
    }
}
