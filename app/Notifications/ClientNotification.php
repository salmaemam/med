<?php

namespace App\Notifications;

use App\Services\SendFCM;
use Illuminate\Bus\Queueable;
use Illuminate\Support\Facades\Log;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;

class ClientNotification extends Notification /* implements ShouldQueue */
{
    use Queueable;

    public function __construct(private $data) {}

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }


    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->line('The introduction to the notification.')
            ->action('Notification Action', url('/'))
            ->line('Thank you for using our application!');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {        Log::info("to array" , $this->data);

       /*  $fcm = new SendFCM();

        $fcm->sendNotification(
            $notifiable,
            ['ar' => $this->data["title"]["ar"], 'en' => $this->data["title"]["en"]],
            ['ar' =>  $this->data["body"]["ar"], 'en' =>  $this->data["body"]["en"]],
            $this->data["id"],
            $this->data["type"]
        ); */
        return $this->data;
    }
}
