<?php

namespace App\Http\Controllers\Api\V1;

use Illuminate\Http\Request;
use App\Traits\ApiResponseTrait;
use App\Http\Controllers\Controller;
use App\Http\Resources\Api\V1\PaymentResource;

class PaymentController extends Controller
{
    use ApiResponseTrait;
    public function historyPayments()
    {
        $user = auth()->user();

        $Announcements = $user->Announcements()->with("dates" ,"users" , "package")->get();

        return $this->respondWithArray(['data' => PaymentResource::collection($Announcements)]);
    }
}
