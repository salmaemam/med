<?php

namespace App\Http\Resources\Api\V1\Dashboard;

use App\Models\User;
use Illuminate\Http\Resources\Json\JsonResource;

class AdminNotficationResource extends JsonResource
{
    public function toArray($request): array
    {
        $users = ["users_data" => User::whereIn("id" , $this->users??[])->pluck( "name")];
        
        $parent =  parent::toArray($request);

        return array_merge($parent, $users);
    }
}
