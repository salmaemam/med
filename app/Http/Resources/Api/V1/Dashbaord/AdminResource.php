<?php

namespace App\Http\Resources\Api\V1\Dashbaord;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\Api\V1\Dashbaord\RolesResource;

class AdminResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $roles = $this->roles->first() ?? [];
        $data = [
            "id" => $this->id,
            "name" => $this->name,
            "email" => $this->email,
            "mobile" => $this->mobile,
            "type" => $this->type,
            "message" => $this->is_active ? null : $this->in_activation_reason,
            "created_at" => $this->created_at?->format('Y-m-d'),
            "is_active" => (bool)$this->is_active,
            "image" => $this->image
        ];
        $data['roles'] = RolesResource::collection($this?->roles);
        return $data;
    }
}
