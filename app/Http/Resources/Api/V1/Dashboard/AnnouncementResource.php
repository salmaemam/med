<?php

namespace App\Http\Resources\Api\V1\Dashboard;

use App\Http\Resources\Api\V1\DatesResource;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\Api\V1\Dashboard\PackageResource;

class AnnouncementResource extends JsonResource
{
    public function toArray($request): array
    {
        $data =  parent::toArray($request);
        $this->loadMissing(["store.providerDetails", "package" , "dates" , "city" ,"users"]);
        $data["store_mobile"] = $this?->store?->mobile;
        $data["store_brand_name"] = $this->store?->providerDetails->brand_name;
        $data["city"] = new CityResource($this->city);
        $data["guests_number"] = $this->package->users_count;
        $data["confirmed_users"] = $this->users->where("is_scaned"  , true)->count();
        $data["attendance_percantage"] =  $this->users->where("is_scaned"  , true)->count() == 0 ? 0 : (( $this->package->users_count / $this->users()->where("is_scaned"  , true)->count()) * 100) ."%";
        $data["dates"] = DatesResource::collection($this->dates);
        $data["package"] = PackageResource::make($this->package);
        $data["users"] = $this->users;

        return $data;
    }
}
