<?php

namespace App\Http\Resources\Api\V1\Client;

use App\Enum\UserTypeEnum;
use App\Http\Resources\Api\V1\DatesResource;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\Api\V1\Dashboard\CityResource;
use App\Models\AnnouncementUser;

class AnnouncementResource extends JsonResource
{
    public function toArray($request): array
    {
        $data =  parent::toArray($request);
        $user = auth()->user();
        $data["user_joined"] = null ;

        if($user->type == UserTypeEnum::INDIVIDUAL)
        {
            $join = AnnouncementUser::where("user_id" , $user->id)->first();
          
                    $data["user_joined"]  = $join ?? false;
                    $data["user_scaned"] =  $join == true ? $join?->is_scaned : ($join ?? false);
                    $data["user_arrived"] =$join == true ?  $join?->is_arrived :($join ?? false);
            
        }
        $data["store_image"] = $this?->store?->image;
        $data["city"] = new CityResource($this->city);
        $data["guests_number"] = $this?->package?->users_count;
        $data["announcement_users"] = $this->users()->count() ;
        $data["dates"] = DatesResource::collection($this->dates);
        $data["store_data"] = $this?->store?->providerDetails;

        return $data;
    }
}
