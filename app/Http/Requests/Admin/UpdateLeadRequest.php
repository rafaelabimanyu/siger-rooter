<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateLeadRequest extends FormRequest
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
            'status' => ['required', 'string', Rule::in(array_keys(config('siger.lead_statuses', [])))],
            'estimate_note' => ['nullable', 'string', 'max:500'],
            'scheduled_at' => ['nullable', 'date'],
            'outcome_note' => ['nullable', 'string', 'max:500'],
            'follow_up_note' => ['nullable', 'string', 'max:500'],
        ];
    }
}
