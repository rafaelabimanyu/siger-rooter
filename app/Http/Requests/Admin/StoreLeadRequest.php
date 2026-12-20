<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreLeadRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'customer_name' => ['required', 'string', 'max:120'],
            'customer_phone' => ['required', 'string', 'max:32'],
            'area' => ['required', 'string', 'max:120'],
            'problem_type' => ['required', 'string', 'max:120'],
            'problem_notes' => ['nullable', 'string', 'max:1000'],
            'lead_source' => ['required', 'string', Rule::in(array_keys(config('siger.lead_sources', [])))],
            'status' => ['required', 'string', Rule::in(array_keys(config('siger.lead_statuses', [])))],
            'estimate_note' => ['nullable', 'string', 'max:500'],
            'follow_up_note' => ['nullable', 'string', 'max:500'],
        ];
    }
}
