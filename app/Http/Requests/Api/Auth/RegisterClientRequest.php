<?php

namespace App\Http\Requests\Api\Auth;

use App\Enum\UserTypeEnum;
use Illuminate\Validation\Rules\Password;
use Illuminate\Foundation\Http\FormRequest;

/**
 * @bodyParam name string required The user personal name.Example: 0564776688
 * @bodyParam mobile string required The Mobile Number of the user.Example: 0564776688
 * @bodyParam email string (optional) The E-Mail Address of the user.Example: fahmi@moltaqa.net
 * @bodyParam password string required The User bew password.Example: 12345678
 * @bodyParam password_confirmation string required The user new password confirmation.Example: 12345678
 */
class RegisterClientRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    protected function prepareForValidation()
    {
        $this->merge([
            "type" => UserTypeEnum::DOCTOR,
        ]);
    }
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [

            'name' => [
                'required',
                'string',
                'min:2',
                'max:50',
                'regex:/^[\pL\s]+$/u', // حروف فقط (عربي + انجليزي)
            ],

            'logo' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png',
                'max:5120', // 5MB
            ],

  
            'country_code' => [
                'required',
                'string',
                'max:5',
            ],

           
            'mobile' => [
                'required',
                'digits_between:1,15',
                'unique:users,mobile',
            ],

        
            'email' => [
                'required',
                'email',
                'unique:users,email',
            ],


            'password' => [
                'required',
                'confirmed',
                'min:8',
               // 'regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).+$/',
            ],

            "section_id" =>"required",
            "sub_section_id" => "required",
       
            "invitation_id" => "nullable",
    
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => __('Name'),
            'mobile' => __('Mobile'),
            'email' => __('E-Mail'),
            'password' => __('Password'),
            'password_confirmation' => __('Password Confirmation'),
        ];
    }
}
