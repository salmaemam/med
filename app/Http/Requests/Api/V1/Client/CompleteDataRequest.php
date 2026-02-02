<?php

namespace App\Http\Requests\Api\V1\Client;

use Illuminate\Foundation\Http\FormRequest;

class CompleteDataRequest extends FormRequest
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
        return [
         
            'nationalId' => [
                'required',
                'digits_between:8,18'
            ],

            'professional_title' => [
                'required' ],

            'medical_license_number' => [
                'required',
                'digits_between:6,20'
            ],

            'license_issue_date' => [
                'required',
                'date',
                'before:license_expiry_date'
            ],

            'license_expiry_date' => [
                'required',
                'date',
                'after:license_issue_date'
            ],

            'license_image' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png',
                'max:10240'
            ],

            'license_pdf' => [
                'nullable',
                'mimes:pdf',
                'max:10240'
            ],

            'hospital_name' => [
                'required',
                'in:مستشفى حكومي,مستشفى خاص,مجمع طبي,مركز صحي,عيادة'
            ],

            'hospital_license_number' => [
                'required',
                'string',
                'min:3',
                'max:30'
            ],

            'signature' => [
                'nullable',
                'mimes:jpg,jpeg,png,pdf',
                'max:10240'
            ],

         
        ];
    }

    public function messages(): array
    {
        return [
            'full_name.required' => 'يجب ادخال الاسم',
            'full_name.min' => 'الحد الأدنى حرفين',
            'full_name.regex' => 'يقبل فقط حروف',

            'phone.required' => 'يجب ادخال رقم الجوال',
            'phone.unique' => 'رقم الجوال مستخدم بالفعل',

            'email.required' => 'يجب ادخال البريد الإلكترونى',
            'email.email' => 'يرجى ادخال البريد بالصيغة الصحيحة',

            'password.regex' =>
                'كلمة المرور يجب أن تحتوي على حرف كبير وصغير ورقم ورمز',

            'terms.accepted' =>
                'يجب الموافقة على الشروط والأحكام',
        ];
    }
}
