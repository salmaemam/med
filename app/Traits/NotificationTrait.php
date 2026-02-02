<?php

namespace App\Traits;

use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use App\Notifications\UserNotification;
use App\Notifications\ClientNotification;

trait Notificationtrait
{
    public function sendNotification($user, $notification_type, $data, $additional =  null)
    {
        switch ($notification_type) {
            case "admin_notification" : 
                $result = [
                    "title" => [
                        "en" => "{$data['item']->title_en} ",
                        "ar" => "{$data['item']->title_ar}  "
                    ],
                    "body" => [
                        "en" => "{$data['item']->content_en} ",
                        "ar" => "{$data['item']->content_ar}"
                    ],
                    "id" => $data["item"]->id,
                    "type" => class_basename($data["item"]),
                    "serial" => null
                ];
                break;
            case "announcement_published":
                $result = [
                    "title" => [
                        "en" => "announcement published ",
                        "ar" => "تم نشر اعلانك  "
                    ],
                    "body" => [
                        "en" => "your announcement  {$data['item']->name}  published at city {$data["item"]->city->name}  ",
                        "ar" => "ام نشر اعلانك  {$data['item']->name} فى {$data["item"]->city->name}"
                    ],
                    "id" => $data["item"]->id,
                    "type" => class_basename($data["item"]),
                    "serial" => null
                ];
                break;

            case "announcement_republished":
                $result = [
                    "title" => [
                        "en" => "Your announcement has been republished",
                        "ar" => "تم إعادة نشر إعلانك"
                    ],
                    "body" => [
                        "en" => "Your announcement {$data['item']->name} has been reviewed and successfully republished. It is now visible to users again.",
                        "ar" => "تمت مراجعة إعلانك {$data['item']->name} وإعادة نشره بنجاح، وهو متاح الآن للمستخدمين مرة أخرى."
                    ],
                    "id" => $data["item"]->id,
                    "type" => class_basename($data["item"]),
                    "serial" => null
                ];
                break;

            case "Announcement_activated":
                $result = [
                    "title" => [
                        "en" => "announcement started ",
                        "ar" => "اعلان بدا "
                    ],
                    "body" => [
                        "en" => "your announcement  {$data['item']->name}  start at today good luck ",
                        "ar" => "ام بدء اعلانك  {$data['item']->name}  نتمنى لك التوفيق "
                    ],
                    "id" => $data["item"]->id,
                    "type" => class_basename($data["item"]),
                    "serial" => null
                ];
                break;

            case "user_attend_announcement":
                $result = [
                    "title" => [
                        "en" => "announcement published ",
                        "ar" => "تم تأكيد حضور جديد  "
                    ],
                    "body" => [
                        "en" => "your announcement  {$data['item']->name}  published at city {$data["item"]->city->name}  ",
                        "ar" => "حد المستخدمين أكد حضوره إلعالن: {$additional['user_name']}}.
عدد المؤكدين الحالي: {$additional['current_users']}}"
                    ],
                    "id" => $data["item"]->id,
                    "type" => class_basename($data["item"]),
                    "serial" => null
                ];
                break;

            case "announcement_user_complete":
                $result = [
                    "title" => [
                        "en" => "announcement users count completed",
                        "ar" => "اكتمل عدد الحضور  "
                    ],
                    "body" => [
                        "en" => "users number of the annoumcenet  {$data['item']->name} completed  ",
                        "ar" => "  {$data['item']->name} تم اكتمال العدد المطلوب إلعالن"
                    ],
                    "id" => $data["item"]->id,
                    "type" => class_basename($data["item"]),
                    "serial" => null
                ];
                break;

            case "Announcement_finished":
                $result = [
                    "title" => [
                        "en" => "your announcement finished",
                        "ar" => "لقد انتهى اعلانك   "
                    ],
                    "body" => [
                        "en" => "users number of the annoumcenet  {$data['item']->name} finished  ",
                        "ar" => "  {$data['item']->name} لقد انتهى اعلانك "
                    ],
                    "id" => $data["item"]->id,
                    "type" => class_basename($data["item"]),
                    "serial" => null
                ];
                break;

            case "Announcement_almost_full":
                $result = [
                    "title" => [
                        "en" => "your announcement almost completed",
                        "ar" => "اإلعالن يوشك على االكتمال   "
                    ],
                    "body" => [
                        "en" => "users number of the annoumcenet  {$data['item']->name} finished  ",
                        "ar" => "  {$data['item']->name}تم تأكيد حضور }عدد المالمؤك} من {العدد من} العد}   "
                    ],
                    "id" => $data["item"]->id,
                    "type" => class_basename($data["item"]),
                    "serial" => null
                ];
                break;

            case "qr_scaned":
                $result = [
                    "title" => [
                        "en" => "qr scaned ",
                        "ar" => "تم مسح كود تاكيد حضور اعلان    "
                    ],
                    "body" => [
                        "en" => "users number of the annoumcenet  {$data['item']->name} finished  ",
                        "ar" => "  {$data['item']->name}تم تأكيد حضور }عدد المالمؤك} من {العدد من} العد}   "
                    ],
                    "id" => $data["item"]->id,
                    "type" => class_basename($data["item"]),
                    "serial" => null
                ];
                break;

            case "new_announcement_nearby":
                $result = [
                    "title" => [
                        "en" => "New announcement near you",
                        "ar" => "إعلان جديد بالقرب منك"
                    ],
                    "body" => [
                        "en" => "New event at {$additional['city_name']} on {$additional['start_date']} from {$additional['end_date']}. Click to view details.",
                        "ar" => "فعالية جديدة لدى {$additional['city_name']} يوم {$additional['start_date']} من {$additional['start_date']} إلى {$additional['end_date']}. اضغط لمشاهدة التفاصيل."
                    ],
                    "id" => $data["item"]->id,
                    "type" => class_basename($data["item"]),
                    "serial" => null
                ];
                break;

            case "announcement_stopped_by_admin":
                $result = [
                    "title" => [
                        "en" => "Your announcement has been stopped",
                        "ar" => "تم إيقاف إعلانك"
                    ],
                    "body" => [
                        "en" => "Your announcement \"{$data['item']->name}\" has been stopped by system administration due to a violation of platform policies. Please review the guidelines or contact support for more details.",
                        "ar" => "تم إيقاف إعلانك \"{$data['item']->name}\" من قبل إدارة النظام بسبب مخالفة سياسات المنصة. يرجى مراجعة الشروط أو التواصل مع الدعم لمزيد من التفاصيل."
                    ],
                    "id" => $data["item"]->id,
                    "type" => class_basename($data["item"]),
                    "serial" => null
                ];
                break;

            default:
                throw new \Exception("Unhandled notification type: $notification_type");
        }

        $user->notify(new ClientNotification($result));

        return true;
    }
}
