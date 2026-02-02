<?php

namespace App\Jobs;

use App\Traits\Notificationtrait;
use App\Notifications\ClientNotification;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;

class sendingNotificationsJob implements ShouldQueue
{
    use Queueable;
    use Notificationtrait;

    /**
     * Create a new job instance.
     */
    public function __construct(protected $users , protected $type , protected $data)
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
              $result = [
                    "title" => [
                        "en" => "{$this->data['item']->title_en} ",
                        "ar" => "{$this->data['item']->title_ar}  "
                    ],
                    "body" => [
                        "en" => "{$this->data['item']->content_en} ",
                        "ar" => "{$this->data['item']->content_ar}"
                    ],
                    "id" => $this->data["item"]->id,
                    "type" => class_basename($this->data["item"]),
                    "serial" => null
                ];
        
        foreach ($this->users as $user) {
            $user->notify(new ClientNotification($result));

        }
    }
}
