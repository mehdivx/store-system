<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasRole('admin') === true;
    }

    public function rules(): array
    {
        return [
            'name' => [
                'required',
                'string',
                'min:2',
                'max:100',
            ],

            'description' => [
                'nullable',
                'string',
                'max:2000',
            ],

            'icon' => [
                'nullable',
                'string',
                'max:20',
            ],

            'sort_order' => [
                'required',
                'integer',
                'min:1',
                'max:1000000',
            ],

            'is_visible' => [
                'sometimes',
                'boolean',
            ],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'name' => is_string($this->name)
                ? trim($this->name)
                : $this->name,

            'description' => is_string($this->description)
                ? trim($this->description)
                : $this->description,

            'icon' => is_string($this->icon)
                ? trim($this->icon)
                : $this->icon,

            'is_visible' => $this->has('is_visible')
                ? $this->boolean('is_visible')
                : true,
        ]);
    }
}
