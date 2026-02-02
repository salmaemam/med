<?php

namespace App\Http\Controllers\Api\V1\Dashboard;

use App\Models\User;
use Illuminate\Http\Request;
use App\Mail\sendRejectionMail;
use App\Traits\ApiResponseTrait;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Mail;
use App\Enum\ProviderApprovalStatusEnum;

class ProviderRequestController extends Controller
{
    use ApiResponseTrait;

    public function index()
    {
        $query = User::with("providerDetails")->whereHas('providerDetails', fn($q) => $q->review());

        if (request()->filled("mobile")) {
            $query->where("mobile", "LIKE", "%" . request("mobile") . "%");
        }

        if (request()->filled("start_date")) {
            $query->whereDate('created_at', '>=', request('start_date'));
        }

        if (request()->filled("end_date")) {
            $query->whereDate('created_at', '<=', request('end_date'));
        }

        if (request()->filled("commercial_register")) {
            $query->whereHas('providerDetails', function ($q) {
                $q->where("commercial_register", request("commercial_register"));
            });
        }

        if (request()->filled('brand_name')) {
            $query->whereHas('providerDetails', function ($q2) {
                $q2->where('brand_name', 'like', '%' . request('brand_name') . '%');
            });
        }

        return $query->paginate(request('per_page', 10));

        //  paginate this api response 
        return $this->respondWithSuccess(
            __('Provider requests retrieved successfully'),
            [
                'providers' => $users->items(),
                'pagination' => [
                    'current_page' => $users->currentPage(),
                    'per_page'     => $users->perPage(),
                    'total'        => $users->total(),
                    'last_page'    => $users->lastPage(),
                ]
            ]
        );
    }

    public function show($id)
    {
        $user = User::with("providerDetails")->findOrFail($id);

        if (!$user->providerDetails) {
            return $this->respondWithError(__('Provider details not found'), [], 404);
        }

        return $this->respondWithSuccess(__('Provider request retrieved successfully'), [
            'provider' => $user->load("providerDetails"),
        ]);
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:' . implode(',', [ProviderApprovalStatusEnum::ACCEPTED, ProviderApprovalStatusEnum::REJECTED]),
            "rejection_reason" => 'required_if:status,' . ProviderApprovalStatusEnum::REJECTED,
        ]);

        $user = User::findOrFail($id);

        if (!$user->providerDetails) {
            return $this->respondWithError(__('Provider details not found'), [], 404);
        }

        $user->providerDetails->status = $request->status;
        $user->providerDetails->rejection_reason = $request->status === ProviderApprovalStatusEnum::REJECTED ? $request->rejection_reason : null;
        $user->providerDetails->save();

        if ($request->status == ProviderApprovalStatusEnum::ACCEPTED) {
            $user->is_active = true;
            $user->save();
        }
        #Todo 
        #send email to user

        if ($request->status == ProviderApprovalStatusEnum::REJECTED) {
          

            try {
                  Mail::to($user->email)->send(new sendRejectionMail([
                "name" => $user->name,
                "reason" => $request->rejection_reason
            ]));
            } catch (\Exception $e) {
                Log::error($e->getMessage());
                // optional: set user status = pending_email
            }

            $user->providerDetails->delete();
            $user->delete(); // softdelete 

        }


        return $this->respondWithSuccess(__('Provider request status updated successfully'), [
            'provider' => $user,
        ]);
    }
}
