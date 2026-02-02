<?php

namespace App\Http\Requests\Api\V1\Dashboard;

use Illuminate\Foundation\Http\FormRequest;

class AdminProfileRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $user = auth()->user();
        return [
            "name" => ["required", "string", "max:190"],
            "mobile" => [
                "required",
                "numeric",
                "digits_between:8,15",
                "unique:users,mobile," . $user->id
            ],
            "email" => ["sometimes", "unique:users,email," . $user->id],
            "password" => [$this->method() == "PUT" ? "sometimes" : "required", "confirmed"],
            "image" => ['sometimes', 'file', 'mimes:jpeg,png,jpg,gif', 'max:1024'],
        ];
    }

    public function messages()
    {
        return [
            'name.required' => __('The name is required.'),
            'name.string' => __('The name must be a string.'),
            'name.max' => __('The name must not exceed :max characters.'),

//            'mobile.required' => __('The mobile number is required.'),
//            'mobile.unique' => __('The mobile number has already been taken.'),

            'email.unique' => __('The email has already been taken.'),

            'password.required' => __('The password is required.'),
            'password.confirmed' => __('The password confirmation does not match.'),
            'password.min' => __('The password must be at least :min characters.'),
            'password.sometimes' => __('The password must be provided.'),

            'image.file' => __('The image must be a file.'),
            'image.mimes' => __('The image must be a file of type: :values.'),
            'image.max' => __('The image size must not exceed :max kilobytes.'),
        ];
    }
}
