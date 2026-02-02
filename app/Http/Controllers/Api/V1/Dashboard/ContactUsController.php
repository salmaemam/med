<?php

namespace App\Http\Controllers\Api\V1\Dashboard;

use App\Enum\UserTypeEnum;
use App\Http\Controllers\Api\BaseApiController;
use App\Repositories\Contracts\ContactUsContract;
use App\Http\Requests\Api\V1\Dashboard\ReplyRequest;
use App\Http\Requests\Api\V1\Dashboard\ContactUsRequest;
use App\Http\Resources\Api\V1\Dashboard\ContactUsResource;
use App\Http\Requests\Api\Requests\Dashboard\ReplayRequest;

class ContactUsController extends BaseApiController
{
    public function __construct(ContactUsContract $repository)
    {
        parent::__construct($repository, ContactUsResource::class, 'contactUs');
        if (auth('api')->check() && auth('api')->user()->type == UserTypeEnum::ADMIN) {
            $this->middleware(['permission:contactus-reply'])->only(['reply']);
        }
    }

    public function reply(ReplayRequest $request, $id)
    {
        $contact = $this->repository->reply($request, $id);
        return $this->respondWithSuccess(__('Successfully replied'),
            ['contactUs' => new ContactUsResource($contact)]);
    }

    public function store(ContactUsRequest $request)
    {
        $contactUs = $this->repository->create($request->validated());
        return $this->respondWithSuccess(
            __('message successfully created'),
            ['contactUs' => new ContactUsResource($contactUs)]
        );
    }

}
