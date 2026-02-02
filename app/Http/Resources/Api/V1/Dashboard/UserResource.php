<?php

namespace App\Http\Resources\Api\V1\Dashboard;

use App\Http\Resources\Api\RoleResource;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\Api\V1\Dashbaord\RolesResource;

class UserResource extends JsonResource
{
    public function toArray($request): array
    {

        $roles = $this->roles->first() ?? [];

        $data = parent::toArray($request);
        $data['roles'] = RolesResource::collection($this->roles);
        $data["subscription"] = $this->subscription_status;
        /*
                  $table->timestamp("start_date");
            $table->timestamp("end_date");
            $table->decimal("price");
            $table->decimal("tax_in_value");
            $table->string("status");
        */
        $latestSubscription = $this->Subscriptions()->latest()->first();

        $data['subscription_data'] =
            $this->subscription_status === 'free_trial'
            ? 'free_trial'
            : ($latestSubscription ? [
                'status'     => $latestSubscription->status,
                'start_date' =>\Carbon\Carbon::parse($latestSubscription->start_date)->translatedFormat('Y-m-d H:i a'),
                'end_date'   =>\Carbon\Carbon::parse($latestSubscription->end_date)->translatedFormat('Y-m-d H:i a'),
                'price'      => $latestSubscription->price,
            ] : null);
        return $data;
    }
}
