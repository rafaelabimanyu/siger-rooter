<?php

namespace App\Http\Requests\Admin;

class UpdateDocumentationRequest extends StoreDocumentationRequest
{
    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        $rules = parent::rules();
        $rules['media'] = ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:10240'];

        return $rules;
    }
}
