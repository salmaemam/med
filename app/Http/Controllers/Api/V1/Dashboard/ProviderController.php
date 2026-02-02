<?php

namespace App\Http\Controllers\Api\V1\Dashboard;

use App\Models\User;
use App\Models\Provider;
use App\Enum\UserTypeEnum;
use Illuminate\Support\Arr;
use Illuminate\Http\Request;
use App\Mail\sendRejectionMail;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Mail;
use App\Enum\ProviderApprovalStatusEnum;
use App\Repositories\Contracts\UserContract;
use App\Http\Controllers\Api\BaseApiController;
use App\Repositories\Contracts\ProviderContract;
use App\Http\Requests\Api\V1\Dashboard\ProviderRequest;
use App\Http\Resources\Api\V1\Dashboard\ProviderResource;

class ProviderController extends BaseApiController
{

    public function __construct(UserContract $repository)
    {
        $this->relations = ["providerDetails"];
        parent::__construct($repository, ProviderResource::class, 'users');
    }

    public function index(): mixed
    {
        $this->conditions = ['where' => ["type" => UserTypeEnum::STORE ] , "whereRelation" => ["providerDetails" => ["status" => ProviderApprovalStatusEnum::ACCEPTED]]];

        // vreiw status accepeted 

        return parent::index();
    }


    public function store(ProviderRequest $request): JsonResponse
    {
        $Provider = $this->repository->create($request->validated());
        return $this->respondWithSuccess(__('Provider added successfully'), [
            'Provider' => new ProviderResource($Provider),
        ]);
    }

    public function show($Provider): JsonResponse
    {
        $Provider = User::findOrFail($Provider);
        $Provider->load("providerDetails");
        return $this->respondWithSuccess(__('Provider details'), [
            'Provider' => (new ProviderResource($Provider)),
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param ProviderRequest $request
     * @param Provider $Provider
     * @return JsonResponse
     */
    public function update(ProviderRequest $request, $Provider): JsonResponse
    {
        $Provider = User::findOrFail($Provider);
        $Provider = $this->repository->update($Provider, $request->all());
        return $this->respondWithSuccess(__('Provider updated successfully'), [
            'Provider' => (new ProviderResource($Provider)),
        ]);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param Provider $Provider
     *
     * @return JsonResponse
     */
    public function destroy($Provider): JsonResponse
    {
        $Provider = User::findOrFail($Provider);
        $this->repository->remove($Provider);
        return $this->respondWithSuccess(trans('messages.responses.deleted'));
    }

    public function toggleProviderStatus(Request $request, $provider)
    {

        $user = User::findOrFail($provider);
        $user->is_active = !$user->is_active;
        $user->in_activation_reason = $request?->message ?? null;
        $user->save();

        #TODO :يتم ارسال بريد الكتروني الى مدير النظام تفيد انه تم تعطيله متضمنة السبب
        if (!$user->is_active)  // if user in inactivated
        {
            $data = [
                "name" => $user->name,
                "reason" => $user->in_activation_reason
            ];
            Mail::to($user->email)->send(new sendRejectionMail($data));

            // logout od all accounts
            $user->tokens()->delete();
        }
        return $this->respondWithSuccess(__('Admin status toggled successfully'), [
            'admin' => new ProviderResource($user),
        ]);
    }
}
