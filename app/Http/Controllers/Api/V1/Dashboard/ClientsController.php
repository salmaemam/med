<?php

namespace App\Http\Controllers\Api\V1\Dashboard;

use App\Models\User;
use App\Enum\UserTypeEnum;
use Illuminate\Http\Request;
use App\Mail\sendRejectionMail;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Mail;
use App\Repositories\Contracts\UserContract;
use App\Http\Controllers\Api\BaseApiController;
use App\Http\Requests\Api\V1\Dashboard\UserRequest;
use App\Http\Resources\Api\V1\Dashboard\UserResource;

class ClientsController extends BaseApiController
{

    public function __construct(UserContract $repository)
    {
        //  $this->conditions = ['type' => UserTypeEnum::INDIVIDUAL];
        parent::__construct($repository, UserResource::class, 'users');
    }

    public function get_index()
    {
        // $this->conditions = ['type' => "individual"];
        $this->conditions = ['where' => ['type' => "individual"]];

        return parent::index();
    }

    public function store(UserRequest $request): JsonResponse
    {
        $User = $this->repository->create($request->validated());

        if ($request->has("image")) {
            uploadImage('client-image', $request->file('image'), $User);
        }
        return $this->respondWithSuccess(__('User added successfully'), [
            'User' => new UserResource($User),
        ]);
    }

    /**
     * Display the specified resource.
     *
     * @param User $User
     * @return JsonResponse
     */
    public function show($admin): JsonResponse
    {
        $admin = User::findOrFail($admin);
        return $this->respondWithSuccess(__('User details'), [
            'User' => (new UserResource($admin)),
        ]);
    }


    public function destroy(User $User): JsonResponse
    {
        $this->repository->remove($User);
        return $this->respondWithSuccess(trans('messages.responses.deleted'));
    }



    public function toggleUserStatus(Request $request, $admin)
    {

        $user = User::findOrFail($admin);
        $user->is_active = !$user->is_active;
        $user->in_activation_reason = $request?->message ?? null;
        $user->save();
        $user->refresh();

        #TODO :يتم ارسال بريد الكتروني الى مدير النظام تفيد انه تم تعطيله متضمنة السبب

        if (!$user->is_active)  // if user in inactivated
        {
            try {
                 $data = [
                "name" => $user->name,
                "reason" => $user->in_activation_reason
            ];
            Mail::to($user->email)->send(new sendRejectionMail($data));
            } catch (\Exception $e) {
                Log::error($e->getMessage());
                // optional: set user status = pending_email
            }
           

            // logout od all accounts
            $user->tokens()->delete();
        }
        return $this->respondWithSuccess(__('Admin status toggled successfully'), [
            'admin' => new UserResource($user),
        ]);
    }
}
