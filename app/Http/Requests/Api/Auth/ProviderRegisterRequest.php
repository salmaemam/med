<?php

namespace App\Http\Requests\Api\Auth;

use App\Enum\UserTypeEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProviderRegisterRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation()
    {
        $this->merge([
            "type" => UserTypeEnum::STORE,
        ]);
    }


    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules()
    {
        return [

            'brand_name' => [
                'required',
                'string',
                'min:2',
                'max:100',
                'regex:/^[\pL\pN ]+$/u', // حروف وأرقام فقط
            ],


            'name' => [
                'required',
                'string',
                'min:2',
                'max:100',
                'regex:/^[\pL\pN ]+$/u',
            ],


            'mobile' => [
                'required',
                'digits:10',
                'regex:/^05[0-9]{8}$/',
                Rule::unique('users', 'mobile')->whereNull('deleted_at'),
            ],


            'email' => [
                'required',
                'email:rfc,dns',
                'max:255',
              
                                Rule::unique('users', 'email')->whereNull('deleted_at'),

            ],

            'nationalId' => [
                'required',
                'digits:10',
                Rule::unique('users', 'nationalId')->whereNull('deleted_at'),
            ],
            'image' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png',
                'max:5120',
            ],
            'password' => [
                'required',
                'string',
                'min:6',
            ],


            'password_confirmation' => [
                'required',
                'same:password',
            ],


            'commercial_register' => [
                'required',
                'digits:10',
            ],


            'branches_count' => [
                'required',
                'integer',
            ],
        ];
    }
}
