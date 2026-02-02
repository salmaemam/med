<?php

namespace App\Jobs;

use App\Enum\AnnouncementStatusEnum;
use App\Models\Announcement;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;

class UpdateAnnouncementStatus implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
         $now = now();

        // ACTIVE: started and not ended
        Announcement::whereHas('dates', function ($q) use ($now) {
            $q->where('start_at', '<=', $now)
              ->where('end_at', '>=', $now);
        })
        ->where('status', '!=', AnnouncementStatusEnum::ACTIVE)
        ->update(['status' => AnnouncementStatusEnum::ACTIVE]);

#TODO user notifications 
        // FINISHED: end date passed
        Announcement::whereHas('dates', function ($q) use ($now) {
            $q->where('end_at', '<', $now);
        })
        ->where('status', '!=', AnnouncementStatusEnum::FINISHED)
        ->update(['status' => AnnouncementStatusEnum::FINISHED]);
    }
}
