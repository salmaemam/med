<?php

namespace App\Http\Requests\Api\V1\Dashboard;

use App\Models\Package;
use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class PackageRequest extends FormRequest
{

    public function authorize(): bool
    {
       
        return true;
    }

    protected function prepareForValidation()
    {
        $this->merge([]);
    }


    public function rules(): array
    { 
        return [

            "name" =>   [
                'required',
                'string',
                'max:255',
                Rule::unique('packages', 'name')
                ->ignore($this->route('package')),
        ],
            
            'users_count' => [
                'required',
                'integer'
            ],

            'duration_in_days' => [
                'required',
                'integer',
                'min:1',
            ],

            'price' => [
                'required',
                'numeric',
                'gt:0',
            ],

            'activation' => [
                'required',
                'boolean',
            ],
        ];
     
        if ($this->getMethod() == "POST")
        {
          
             return $this->postRules($rules);
        }         
        elseif ($this->getMethod() == "PUT" || $this->getMethod() == "PATCH")
        {
            
            return $this->putPatchRules($rules);
        }
        
    }

    public function attributes(): array
    {
        return [];
    }

    private function postRules(array $rules): array
    {
        return $rules;
    }

    private function putPatchRules(array $rules): array
    {

        return $rules;
    }

    public function bodyParameters(): array
    {
        return scribe_fluent()
            ->parameter('is_active', 'boolean', '1')
            ->toArray();
    }


    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            $exists = Package::where('users_count', $this->users_count)
                ->where('duration_in_days', $this->duration_in_days)
                ->when($this->isMethod('PUT'), function ($query) { // Exclude current package from the check
                    $query->where('id', '!=', $this->route('package')->id);
                })
                ->exists();

            if ($exists) {
                $validator->errors()->add(
                    'users_count',
                    __('A package with the same users count and duration already exists.')
                );
            }
        });
    }
}
