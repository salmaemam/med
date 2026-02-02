<?php

namespace App\Http\Requests\Api\V1\Dashboard;

use Illuminate\Foundation\Http\FormRequest;

class AdminNotficationRequest extends FormRequest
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
        $rules = [
            'title_ar' => 'required|string|min:2|max:50',
            'title_en' => 'required|string|min:2|max:50',
            'content_ar' => 'required|string|min:2|max:100',
            'content_en' => 'required|string|min:2|max:100',
            'recipient_type' => 'required|in:both,individual,store,all', // أو أي خيارات لديك
       //     'recipient_user_ids' => 'required', // required if not all 
                'recipient_user_ids' => 'required_if:recipient_type,individual,store,both',

           // 'recipient_user_ids.*' => 'integer|exists:users,id',
        ];
        if($this->getMethod() == "POST")
            return $this->postRules($rules);
        elseif($this->getMethod() == "PUT" || $this->getMethod() == "PATCH" )
            return $this->putPatchRules($rules);
    }

    public function attributes(): array
    {
        return [

        ];
    }

    private function postRules(array $rules): array{
        return $rules;
    }

    private function putPatchRules(array $rules): array{
        return $rules;
    }

    public function bodyParameters(): array
    {
        return scribe_fluent()
            ->parameter('is_active', 'boolean', '1')
            ->toArray();
    }
}
