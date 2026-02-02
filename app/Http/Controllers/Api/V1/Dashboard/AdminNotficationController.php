<?php

namespace App\Http\Controllers\Api\V1\Dashboard;

use App\Models\User;
use Illuminate\Support\Arr;
use Illuminate\Http\Request;
use App\Models\AdminNotfication ;
use App\Traits\Notificationtrait;
use Illuminate\Http\JsonResponse;
use App\Jobs\sendingNotificationsJob;
use App\Http\Controllers\Api\BaseApiController;
use App\Http\Resources\Api\V1\Dashbaord\UserResource;
use App\Repositories\Contracts\AdminNotficationContract;
use App\Http\Requests\Api\V1\Dashboard\AdminNotficationRequest;
use App\Http\Resources\Api\V1\Dashboard\AdminNotficationResource;

class AdminNotficationController extends BaseApiController
{
    use Notificationtrait;
    /**
     * AdminNotficationController constructor.
     * @param AdminNotficationContract $repository
     */
    public function __construct(AdminNotficationContract $repository)
    {
        parent::__construct($repository, AdminNotficationResource::class, 'notifications');
    }

    /**
     * @param AdminNotficationRequest $request
     * @return JsonResponse
     */
    public function store(AdminNotficationRequest $request): JsonResponse
    {            

        $AdminNotfication = $this->repository->create($request->validated());
        if($request->recipient_type == "all")
        {
            $users = User::all();
        }else{         
            $users = User::whereIn('id', $request->recipient_user_ids)->get();
        }
        sendingNotificationsJob::dispatch($users, "admin_notification" ,  $AdminNotfication);
        return $this->respondWithSuccess(__('AdminNotfication added successfully'), [
            'AdminNotfication' => new AdminNotficationResource($AdminNotfication),
        ]);
    }

    public function getAllUsers(Request $request)
    {
        if($request->type == "store")
        {
            $users = User::with("providerDetails")->where('type' , $request->type)->whereHas("providerDetails" , function($q){
                return  $q->where("status" , "accepted");
            })->get();
        }
         elseif($request->type == "individual")
        {
            $users = User::where('type' , $request->type)->get();
        }
        else{
            $users = User::get();

        }

        return $this->respondWithSuccess(__('AdminNotfication added successfully'), [
            'users' =>UserResource::collection($users),
        ]);
    }

    /**
     * Display the specified resource.
     *
     * @param AdminNotfication $AdminNotfication
     * @return JsonResponse
     */
    public function show($AdminNotfication): JsonResponse
    {
        $AdminNotfication = AdminNotfication::findOrFail($AdminNotfication);
   
        return $this->respondWithSuccess(__('AdminNotfication details'), [
            'AdminNotfication' => (new AdminNotficationResource($AdminNotfication)),
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param AdminNotficationRequest $request
     * @param AdminNotfication $AdminNotfication
     * @return JsonResponse
     */
    public function update(AdminNotficationRequest $request, AdminNotfication $AdminNotfication): JsonResponse
    {
        $AdminNotfication = $this->repository->update($AdminNotfication, $request->all());
        return $this->respondWithSuccess(__('AdminNotfication updated successfully'), [
            'AdminNotfication' => (new AdminNotficationResource($AdminNotfication)),
        ]);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param AdminNotfication $AdminNotfication
     *
     * @return JsonResponse
     */
    public function destroy(AdminNotfication $AdminNotfication): JsonResponse
    {
        $this->repository->remove($AdminNotfication);
        return $this->respondWithSuccess(trans('messages.responses.deleted'));
    }


}
