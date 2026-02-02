<?php

namespace App\Http\Requests\Api\V1\Dashboard;

use Illuminate\Foundation\Http\FormRequest;

class SliderRequest extends FormRequest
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
        $rules = [];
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
        return [
            "title" =>  ['required', 'string', 'max:255'],
            "media" =>  ['required'],
            "status" =>  ['required', 'in:active,inactive'],
            "start_at" =>  ['nullable', 'date'],
            "end_at" =>  ['nullable', 'date','after_or_equal:start_at'],
            "app" =>  ['required', 'in:store,individual,both'],
        ];
    }

    private function putPatchRules(array $rules): array{
        return [
            "title" =>  ['required', 'string', 'max:255'],
            "media" =>  ['nullable'],
            "status" =>  ['nullable', 'in:active,inactive'],
            "start_at" =>  ['nullable', 'date'],
            "end_at" =>  ['nullable', 'date','after_or_equal:start_at'],
            "app" =>  ['required', 'in:store,individual,both'],
        ];
    }

    public function bodyParameters(): array
    {
        return scribe_fluent()
            ->parameter('is_active', 'boolean', '1')
            ->toArray();
    }
}
