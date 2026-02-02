<?php

namespace App\Http\Controllers\Api\V1;

use App\Models\City;

use App\Enum\ContactUsTypesEnum;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use App\Repositories\Contracts\ContactUsContract;
use App\Http\Requests\Api\V1\Client\ContactUsRequest;
use App\Http\Resources\Api\V1\Dashboard\CityResource;
use App\Http\Resources\Api\V1\Client\ContactUsResource;

class GeneralController extends Controller
{
    use ApiResponseTrait;

    public function citiesIndex()
    {
        $cities = City::where("is_active" , true)->get();

        return $this->respondWithSuccess(__('Cities list'), [
            'cities' => CityResource::collection($cities),
        ]);
    }

     public function getAboutApp(): JsonResponse
    {
         $content = (array) Setting("about-app");
        $data['data'] = $content[app()->getLocale()] ?? '';
        $data['status'] = 200;

        return $this->setStatusCode(200)->respondWithArray($data);
    }
          

     public function getPrivacyPolicy(): JsonResponse
    {
        $data['data'] = collect(setting('privacy-policy'))->toArray()[app()->getLocale()] ?? '';
        $data['status'] = 200;
        return $this->setStatusCode(200)->respondWithArray($data);
    }

    public function getTermsAndConditions()
    {
        $data['data'] = collect(setting('terms-and-conditions'))->toArray()[app()->getLocale()] ?? '';
        $data['status'] = 200;
        return $this->setStatusCode(200)->respondWithArray($data);
    }

      public function getContactUs(): JsonResponse 
    {
        $data['data'] = collect(setting('app-contacts'))->toArray() ?? '';
        $data['contact-us-types'] = array_column(ContactUsTypesEnum::cases(), 'value');
        $data['status'] = 200;
        return $this->setStatusCode(200)->respondWithArray($data);
    }

    public function contactUsSubmit(ContactUsRequest $request)
    {
        $data = $request->validated();
        $data['phone'] = $request->country_code . $request->mobile;
        $contactUs = app(ContactUsContract::class)->create($data);

        # Send Notifications For Admins
        $replace['body']['name'] = $contactUs->name;
        $replace['body']['message'] = $contactUs->message;

        #TODO
      /*   sendNotificationForAdmins(
            message: 'messages.contact_us',
            body: 'messages.client :name send message :message',
            type: 'contact_us',
            id: Str::uuid(),
            replace: $replace
        ); */
        return $this->respondWithArray([
            'data' => new ContactUsResource($contactUs),
        ]);
    }


    public function inviteLink()
    {
        $auth = auth()->user();
        $data["link"] = "example-link";
        return $this->setStatusCode(200)->respondWithArray($data);

    }
}
