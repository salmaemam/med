<?php

namespace App\Http\Controllers\Api\V1\Dashboard;

use App\Models\Role;
use App\Models\Permission;
use Illuminate\Support\Arr;
use Illuminate\Http\JsonResponse;
use App\Http\Resources\Api\RoleResource;
use App\Http\Requests\Dashboard\RoleRequest;
use App\Repositories\Contracts\RoleContract;
use App\Http\Controllers\Api\BaseApiController;

class RoleController extends BaseApiController
{
    /**
     * RoleController constructor.
     * @param RoleContract $repository
     */
    public function __construct(RoleContract $repository)
    {
        parent::__construct($repository, RoleResource::class, 'roles');
    }

    /**
     * @param RoleRequest $request
     * @return JsonResponse
     */
  /*   public function store(RoleRequest $request): JsonResponse
    {
        $role = $this->repository->create([
            'name' => $request['name'],
            'slug' => $request['name']['en'] ?? null,
        ]);
        $requestPermissions = $request['role_permissions'] ? array_filter(Arr::flatten(array_values($request['role_permissions']))) : [];
       $permissions = Permission::whereIn('id', $requestPermissions)->pluck('name')->toArray();

        $role->syncPermissions($permissions);// dd("here");
        return $this->respondWithSuccess(__('role added successfully'), [
            'role' => new RoleResource($role),
        ]);
    } */
 public function store(RoleRequest $request): JsonResponse
    {
        $role = $this->repository->create([
            'name' => $request['name'],
            'is_active' => $request['is_active'] ?? 1,
            'slug' => $request['name']['en'] ?? null,
        ]);
       $permissionIds = $request['role_permissions']
        ? array_filter(Arr::flatten(array_values($request['role_permissions'])))
        : [];

    $permissions = Permission::whereIn('id', $permissionIds)
        ->where('guard_name', 'api')
        ->get();

    $role->syncPermissions($permissions);
        
        return $this->respondWithSuccess(__('role added successfully'), [
            'role' => new RoleResource($role),
        ]);
    }


    /**
     * Display the specified resource.
     *
     * @param Role $role
     * @return JsonResponse
     */
    public function show(Role $role): JsonResponse
    {
        return $this->respondWithSuccess(__('role details'), [
            'role' => (new RoleResource($role->load('permissions'))),
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param Role $role
     *
     */
      public function toggle(Role $role): mixed
    {

      
         $newStatus = ! $role->active;

    // Update
    $role->update([
        'active' => $newStatus,
    ]);

        $response = response()->json([
            'status' => 200,
            'message' => __("messages.responses.activation",
                ['name' => __("messages.models.roles")]
            ),
        ]);

        if ($role->active){
            $role->users()->each(function($user) {
                $user->tokens()->delete();
            });
        }

   /*      sendNotificationToSelectedAdmins(
            $model->users,
            'permissions_updated',
            'permissions_updated',
            NotificationTypeEnum::ROLE,
            $model->id,
            via: ['mail']
        ); */
        return $response;
    }

    /**
     * Update the specified resource in storage.
     *
     * @param RoleRequest $request
     * @param Role $role
     * @return JsonResponse
     */
    public function update(RoleRequest $request, Role $role): JsonResponse
    {
        $role = $this->repository->update($role, $request->all());

            $permissionIds = $request['role_permissions']
        ? array_filter(Arr::flatten(array_values($request['role_permissions'])))
        : [];

    $permissions = Permission::whereIn('id', $permissionIds)
        ->where('guard_name', 'api')
        ->get();

    $role->syncPermissions($permissions);
        
       // $requestPermissions = $request['role_permissions'] ? array_filter(Arr::flatten(array_values($request['role_permissions']))) : [];
       // $role->syncPermissions($requestPermissions);
        return $this->respondWithSuccess(__('role updated successfully'), [
            'role' => (new RoleResource($role->load('permissions'))),
        ]);
    }


    /**
     * Remove the specified resource from storage.
     *
     * @param Role $role
     *
     * @return JsonResponse
     */
    public function destroy(Role $role): JsonResponse
    {
        $flag = $this->repository->remove($role);
        if (!$flag) {
            return $this->respondWithError(__('cannot delete role because it related to users'));
        }
        return $this->respondWithSuccess(__('role deleted successfully'));
    }
}
