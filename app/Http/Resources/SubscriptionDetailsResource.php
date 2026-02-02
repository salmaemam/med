<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SubscriptionDetailsResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {

        $data =  parent::toArray($request);

        $data["user"] = $this->user;
        $data["has_extensions"] = (bool) $this->extensions->count();
        $data["total_extensions_days"] = $this->extensions->sum("extention_days");
        $data["extensions"] = $this->extensions;
        $data["transaction_id"] = "";

        return $data;
    }
}
