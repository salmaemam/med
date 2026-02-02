<?php

namespace App\Http\Resources\Api\V1\Dashboard;

use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;

class UserSubscriptionResource extends JsonResource
{
  public function toArray($request): array
{
    $endDate = \Carbon\Carbon::parse($this->end_date);
    $remainingDays = now()->diffInDays($endDate, false);

    return [
        'id' => $this->id,
        'user_id' => $this->user_id,
        'full_name' => $this->user->name ?? null,
        'national_id' => $this->user->nationalId ?? null,
        'mobile' => $this->user->mobile ?? null,
        'email' => $this->user->email ?? null,
        'start_date' => $this->start_date,
        'end_date' => $this->end_date,
        'remaining_days' => round($remainingDays),
        "status" => $this->status,
        'user_subscription_status' => $this->user->subscription_status ?? 'not_subscribed', // <--- هنا
        'price' => $this->price,
        'last_payment_date' => $this->updated_at,
    ];
}

}
