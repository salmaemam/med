<?php

namespace App\Http\Requests\Api\V1\Client;

use Illuminate\Foundation\Http\FormRequest;

class ContactUsRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
          
            'name' => 'required|max:255|string|min:3',
            'email' => 'required|email',
            'mobile' => 'required',
          //  'country_code' => 'required',
            'message' => 'required|string|min:3',
            'message_type' => 'required|in:Request,Suggestion,Inquiry,Complaint,Other',
        
        ];
    }
}
