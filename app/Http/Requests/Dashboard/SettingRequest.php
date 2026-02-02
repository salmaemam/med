<?php

namespace App\Http\Requests\Dashboard;

use Illuminate\Foundation\Http\FormRequest;

class SettingRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array
    {
        $rules = [
            'key' => 'required',
        ];

        $key = $this->input('key');

        if ($key === 'contact-us') {
            $rules += [
                'value.mobile' => ['nullable', 'array'/* , function ($attribute, $value, $fail) {
                    if (count($value) !== count(array_unique($value))) {
                        $fail(__('validation.unique'));
                    }
                } */],
                'value.mobile.*' => ['nullable', 'numeric', 'regex:/^\+?[0-9]{8,15}$/'/* , "distinct" */],
                //'value.whatsapp.*' => ['nullable', 'numeric', 'regex:/^\+?[0-9]{8,15}$/'],
                'value.email' => ['nullable', 'email', 'max:50'],
                'value.x' => ['nullable', 'url', 'max:100'],
                'value.facebook' => ['nullable', 'url', 'max:100'],
                'value.instagram' => ['nullable', 'url', 'max:100'],
                'value.snapchat' => ['nullable', 'url', 'max:100'],
                'value.tiktok' => ['nullable', 'url', 'max:100'],
                'value.whatsapp' => ['nullable', 'numeric', 'regex:/^\+?[0-9]{8,15}$/'],

                'value.youtube' => ['nullable', 'url', 'max:100'],

                // 'value.social.app_store' => ['nullable', 'url', 'max:100'],
                //  'value.social.play_store' => ['nullable', 'url', 'max:100'],

            ];
        } elseif ($key === 'about-app') {
            $rules += [
                "value.ar" =>  ['required', 'string', 'max:5000'],
                "value.en" =>  ['required', 'string', 'max:5000'],

            ];
        } elseif ($key === 'terms-and-conditions') {
            $rules += [
                "value.ar" =>  ['required', 'string', 'max:5000'],
                "value.en" =>  ['required', 'string', 'max:5000'],

            ];
        }
         elseif ($key === 'general-settings') {
            $rules += [
                "value.tax" =>  ['required', 'integer', 'min:1' , "max:100" ],
                "value.free_trail_days" =>  ['required', 'integer', 'max:5000'],
                "value.user_subscription_price" =>  ['required', 'numeric', 'max:5000'],

            ];
        } elseif ($key === 'privacy-policy') {
            $rules += [
                "value.ar" =>  ['required', 'string', 'max:5000'],
                "value.en" =>  ['required', 'string', 'max:5000'],

            ];
        } else {
            $rules += [
                'value.en' => ['required', 'string', 'max:5000'],
                'value.ar' => ['required', 'string', 'max:5000'],
            ];
        }
        return $rules;
    }


    public function messages(): array
{
    return [

        // key
        'key.required' => __('validation.required'),

        /* =======================
         | Contact Us
         =======================*/

        'value.mobile.array' => __('validation.array'),
        'value.mobile.*.numeric' => __('validation.numeric'),
        'value.mobile.*.regex' => __('validation.phone'),
        'value.mobile.*.distinct' => __('validation.distinct'),

        'value.whatsapp.*.numeric' => __('validation.numeric'),
        'value.whatsapp.*.regex' => __('validation.phone'),

        'value.email.email' => __('validation.email'),
        'value.email.max' => __('validation.max.string'),

        'value.x.url' => __('validation.url'),
        'value.x.max' => __('validation.max.string'),

        'value.facebook.url' => __('validation.url'),
        'value.facebook.max' => __('validation.max.string'),

        'value.instagram.url' => __('validation.url'),
        'value.instagram.max' => __('validation.max.string'),

        'value.snapchat.url' => __('validation.url'),
        'value.snapchat.max' => __('validation.max.string'),

        'value.tiktok.url' => __('validation.url'),
        'value.tiktok.max' => __('validation.max.string'),

        'value.youtube.url' => __('validation.url'),
        'value.youtube.max' => __('validation.max.string'),

        'value.whatsapp.url' => __('validation.url'),
        'value.whatsapp.max' => __('validation.max.string'),

        /* =======================
         | About App / Terms / Privacy
         =======================*/

        'value.ar.required' => __('validation.required'),
        'value.ar.string' => __('validation.string'),
        'value.ar.max' => __('validation.max.string'),

        'value.en.required' => __('validation.required'),
        'value.en.string' => __('validation.string'),
        'value.en.max' => __('validation.max.string'),

        /* =======================
         | General Settings
         =======================*/

        'value.tax.required' => __('validation.required'),
        'value.tax.integer' => __('validation.integer'),
        'value.tax.min' => __('validation.min.numeric'),
        'value.tax.max' => __('validation.max.numeric'),

        'value.free_trail_days.required' => __('validation.required'),
        'value.free_trail_days.integer' => __('validation.integer'),
        'value.free_trail_days.max' => __('validation.max.numeric'),

        'value.user_subscription_price.required' => __('validation.required'),
        'value.user_subscription_price.numeric' => __('validation.numeric'),
        'value.user_subscription_price.max' => __('validation.max.numeric'),
    ];
}

}
