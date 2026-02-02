<?php

namespace App\Console\Commands;


use Carbon\Carbon;
use App\Models\Announcement;
use Illuminate\Console\Command;
use App\Traits\Notificationtrait;
use App\Enum\AnnouncementStatusEnum;

class AnnouncementFinish extends Command
{

        use Notificationtrait;

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:announcement-finish';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
 
   public function handle()
    {
        $now = Carbon::now();

        $announcements = Announcement::whereIn('status', [
            AnnouncementStatusEnum::ACTIVE
        ])->get();

        foreach ($announcements as $announcement) {

            $lastDate = $announcement->dates()
                ->orderBy('end_at', 'desc')
                ->first();

        
            if (!$lastDate) continue;

            // تحقق من مرور 12 ساعة بعد end_at
            $endAt = Carbon::parse($lastDate->end_at);

            if ($now->greaterThanOrEqualTo($endAt->addHours(12))) {

                // تحديث حالة الإعلان إلى منتهي
                $announcement->status = AnnouncementStatusEnum::FINISHED;
                $announcement->save();

                // إرسال إشعار
                $this->sendNotification(
                    $announcement->store,
                    "Announcement_finished",
                    [
                        "item" => $announcement,
                    ]
                );

                Log::info("Announcement finished and notification sent for ID: ".$announcement->id);
            }
        }

        return 0;
    }
}
