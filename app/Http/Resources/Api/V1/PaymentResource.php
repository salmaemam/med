<?php

namespace App\Http\Resources\Api\V1;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PaymentResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
       $package = $this->package;

        return [
            'transaction_id' => $this->transaction_id ?? "",

            'announcement' => [
                'id' => $this->id,
                'name' => $this->name,
                'is_deleted' => $this->deleted_at !== null,
            
                'deleted_message' => $this->deleted_at
                    ? __('تم حذف هذا الإعلان')
                    : null,
            ],

            'subscribed_at' => $this->payed_at
                ? Carbon::parse($this->payed_at)
                    ->translatedFormat('d/m/Y – h:i A')
                : null,

            'users_count' => $package?->users_count,

            'days_count' => $package?->duration_in_days,

            'paid_price' => $this->package_price
                ? number_format($this->package_price, 2) . ' ر'
                : null,
        ];
    }
}
