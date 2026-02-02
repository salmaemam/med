<?php

namespace App\Jobs;

use App\Models\User;
use App\Traits\Notificationtrait;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;

class SendNewAnnouncementNotification implements ShouldQueue
{
    use Queueable , Notificationtrait;

    /**
     * Create a new job instance.
     */
    public function __construct(private $announcement)
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $users = User::where('city_id', $this->announcement->city_id)
                     //->where('id', '!=', $this->announcement->store_id)
                     ->get();

        foreach ($users as $user) {

            $this->sendNotification(
                $user,
                "new_announcement_nearby",
                ["item" => $this->announcement],
                [
                    "city_name" => $this->announcement->city->name,
                    "start_date" => $this->announcement->dates()->orderBy('start_at')->first()->start_at,
                    "end_date" => $this->announcement->dates()->orderBy('end_at','desc')->first()->end_at,
                ]
            );
        }
    }
}
