<?php

namespace App\Http\Controllers\Api\V1\Dashboard;

use Exception;
use App\Models\User ;
use App\Enum\UserTypeEnum;
use Illuminate\Support\Arr;

use App\Mail\sendRejectionMail;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Request;
use App\Repositories\Contracts\UserContract;
use App\Http\Controllers\Api\BaseApiController;
use App\Http\Requests\Api\V1\Dashboard\UserRequest;
use App\Http\Resources\Api\V1\Dashboard\UserResource;
use App\Http\Resources\Api\V1\Dashbaord\AdminResource;

class UserController extends BaseApiController
{
    /**
     * UserController constructor.
     * @param UserContract $repository
     */
    public function __construct(UserContract $repository)
    {
        
        parent::__construct($repository, AdminResource::class, 'users');
    }


      public function get_index()
    {
       // $this->conditions = ['type' => "individual"];
        $this->conditions = ['where' => ['type' => "admin"]];

        return parent::index();

    }
    /**
     * @param UserRequest $request
     * @return JsonResponse
     */
    public function store(UserRequest $request): JsonResponse
    {
        $User = $this->repository->create($request->validated());

         if ($request->has("image")) {
            uploadImage('client-image', $request->file('image'), $User);
        }
        return $this->respondWithSuccess(__('User added successfully'), [
            'User' => new AdminResource($User),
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
            'User' => (new AdminResource($admin)),
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param UserRequest $request
     * @param User $User
     * @return JsonResponse
     */
    public function update(UserRequest $request, $admin): JsonResponse
    {    $admin = User::findOrFail($admin);
        $admin = $this->repository->update($admin, $request->validated());
          if ($request->has("image")) {
            uploadImage('client-image', $request->file('image'), $admin);
        }
        return $this->respondWithSuccess(__('User updated successfully'), [
            'User' => (new AdminResource($admin)),
        ]);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param User $User
     *
     * @return JsonResponse
     */
   public function destroy($admin): JsonResponse
    {
        $User = User::findOrFail($admin);
        $this->repository->remove($User);
        return $this->respondWithSuccess(trans('messages.responses.deleted'));
    }


    public function toggleAdminStatus(Request $request , $admin)
    {

        $user = User::findOrFail($admin);
        $user->is_active = !$user->is_active;
        $user->in_activation_reason = $request?->message ?? null;
        $user->save();

        #TODO :يتم ارسال بريد الكتروني الى مدير النظام تفيد انه تم تعطيله متضمنة السبب

         if(!$user->is_active)  // if user in inactivated
        {
            try{
            $data = [
                "name" => $user->name,
                "reason" => $user->in_activation_reason
            ];
            Mail::to($user->email)->send(new sendRejectionMail($data));
            }catch(Exception $e)
            {
                Log::info($e);
            }
           

            // logout od all accounts
            $user->tokens()->delete();

        }
        
        return $this->respondWithSuccess(__('Admin status toggled successfully'), [
            'admin' => new AdminResource($user),
        ]);
    }
}
