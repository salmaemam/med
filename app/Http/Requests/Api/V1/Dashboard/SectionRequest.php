<?php

namespace App\Http\Requests\Api\V1\Dashboard;

use App\Rules\RoleBodyRule;
use Illuminate\Foundation\Http\FormRequest;
use CodeZero\UniqueTranslation\UniqueTranslationRule;

class SectionRequest extends FormRequest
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
    ];
        if ($this->getMethod() == "POST")
            return $this->postRules($rules);
        elseif ($this->getMethod() == "PUT" || $this->getMethod() == "PATCH")
            return $this->putPatchRules($rules);
    }

    public function attributes(): array
    {
        return [];
    }

    private function postRules(array $rules): array
    {
            $rules = [
            'title' => [
                'required'  ],
            'title.*' => [
                'required',
                'string',
               /*  'max:255',
                UniqueTranslationRule::for('sections')
                    ->ignore($this->route('sections')?->id), */
            ],
            'image' => ['required', 'image', 'mimes:jpg,jpeg,png', 'max:5120'],
            'max_pdf' => ['nullable', 'integer', 'min:1'],
            'max_images' => ['nullable', 'integer', 'min:1'],

        ];
        return $rules;
    }

    private function putPatchRules(array $rules): array
    {
            $rules = [
            'title' => [
                'nullable'  ],
            'title.*' => [
                'required',
                'string',
               /*  'max:255',
                UniqueTranslationRule::for('sections')
                    ->ignore($this->route('sections')?->id), */
            ],
            'image' => ['required', 'image', 'mimes:jpg,jpeg,png', 'max:5120'],
            'max_pdf' => ['nullable', 'integer', 'min:1'],
            'max_images' => ['nullable', 'integer', 'min:1'],

        ];
        return $rules;
    }

    public function bodyParameters(): array
    {
        return scribe_fluent()
            ->parameter('is_active', 'boolean', '1')
            ->toArray();
    }
}
