<?php

namespace App\Console\Commands;

use Carbon\Carbon;
use App\Models\Announcement;
use Illuminate\Console\Command;
use App\Traits\Notificationtrait;
use Illuminate\Support\Facades\Log;
use App\Enum\AnnouncementStatusEnum;

class AnnouncementACtivate extends Command
{
    use Notificationtrait;

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:announcement-a-ctivate';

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
        $today = Carbon::today();

        $announcements = Announcement::where('status', AnnouncementStatusEnum::PUBLISHED)
        ->whereHas('dates', function ($q) use ($today) {
            $q->whereDate('start_at', $today);
        })
        ->get();

        foreach ($announcements as $announcement) {
            #TODO-dn send notifications 
            Log::info("before notifications "); 
            $this->sendNotification($announcement->store , "Announcement_activated" , ["item" => $announcement]); 
            Log::info("after notifications "); 

            $announcement->status = AnnouncementStatusEnum::ACTIVE;
            $announcement->save();
        }
    }
}
