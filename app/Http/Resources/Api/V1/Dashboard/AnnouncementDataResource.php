<?php

namespace App\Http\Resources\Api\V1\Dashboard;

use App\Enum\AnnouncementStatusEnum;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\Api\V1\Dashboard\AnnouncementResource;
use App\Models\Announcement;

class AnnouncementDataResource extends AnnouncementResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray($request): array
    {
        return  parent::toArray($request);

     

    }
}
