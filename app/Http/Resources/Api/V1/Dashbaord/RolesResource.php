<?php

namespace App\Http\Resources\Api\V1\Dashbaord;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class RolesResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' =>  $this?->id,
            'name' =>  json_decode($this?->name, true)[app()->getLocale()],
            "created_at" => $this?->created_at?->format('Y-m-d')
              ];

    }
}
