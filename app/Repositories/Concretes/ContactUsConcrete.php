<?php

namespace App\Repositories\Concretes;

use App\Mail\ContactUsReply;
use App\Models\ContactUs;
use App\Repositories\Contracts\ContactUsContract;
use Illuminate\Support\Facades\Mail;
use PHPUnit\Exception;

class ContactUsConcrete extends BaseConcrete implements ContactUsContract
{

    public function __construct(ContactUs $model)
    {
        parent::__construct($model);
    }

    public function relatedData(ContactUs $model)
    {
        return 0;
    }

    public function reply($request, $id)
    {
        $contact = ContactUs::where('id', $id)->first();
        try {
            #TODO
           /*  Mail::to($contact?->email)->send(new ContactUsReply(
                __('messages.reply message', [], app()->getLocale()),
                __('messages.Thank you for contacting us, our reply about your message is :message',
                    ['message' => $request->reply_message], app()->getLocale()),
            )); */
            $contact?->update(['is_reply' => 1, 'reply_message' => $request->reply_message, 'updated_at' => now()]);
        } catch (Exception $e) {
            info($e->getMessage());
        }
        return $contact;
    }
}
