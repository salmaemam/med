<?php

namespace App\Http\Controllers\Api\V1\Dashboard;

use App\Models\User;
use App\Enum\UserTypeEnum;
use App\Models\Announcement;
use Illuminate\Http\Request;
use App\Models\ProviderDetails;
use App\Models\UserSubscription;
use App\Traits\ApiResponseTrait;
use App\Http\Controllers\Controller;

class HomeController extends Controller
{
    use ApiResponseTrait;
    public function index()
    {

        $user_subscriptio_profit = UserSubscription::sum("price");
        $announcements_profit = Announcement::sum("package_price");
        $data = [

        "providers_requests" => ProviderDetails::where("status" , "review")->count(),
        "provider_count" => ProviderDetails::count(),
        "users_count"   => User::where("type" , UserTypeEnum::INDIVIDUAL)->count(),
        "user_has_packages" => UserSubscription::where("status" , "active")->count(),
        "free_trail_users" => User::where("in_free_trial" , true)->count(),
        "total_profit" => $user_subscriptio_profit +  $announcements_profit 
        ];
        return $this->respondWithArray(["data" =>$data]);
    }
}
