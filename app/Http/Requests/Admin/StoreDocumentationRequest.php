<?php

namespace App\Http\Requests\Admin;

use App\Support\LampungRegionData;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class StoreDocumentationRequest extends FormRequest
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
            'title' => ['required', 'string', 'max:180'],
            'service_slug' => ['required', 'string', Rule::in(array_keys(config('siger.services', [])))],
            'area_slug' => ['required', 'string', Rule::in(array_keys(LampungRegionData::cities()))],
            'district_label' => ['required', 'string', 'max:140'],
            'caption' => ['required', 'string', 'max:600'],
            'worked_at' => ['nullable', 'date'],
            'media' => ['required', 'file', 'mimes:jpg,jpeg,png,webp', 'max:10240'],
            'has_customer_consent' => ['nullable', 'boolean'],
            'is_ai_illustration' => ['nullable', 'boolean'],
            'publish_action' => ['required', 'string', Rule::in(['archive', 'publish'])],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'media.required' => 'Pilih berkas foto dokumentasi terlebih dahulu.',
            'media.uploaded' => 'Foto gagal diunggah karena melebihi batas ukuran server ('.ini_get('upload_max_filesize').'). Pilih ulang agar dikompresi otomatis atau gunakan file lebih kecil.',
            'media.mimes' => 'Format foto dokumentasi harus JPG, PNG, atau WebP.',
            'media.max' => 'Ukuran foto dokumentasi maksimal 10 MB.',
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            if ($this->input('publish_action') === 'publish' && ! $this->boolean('has_customer_consent')) {
                $validator->errors()->add(
                    'has_customer_consent',
                    'Centang persetujuan pelanggan terlebih dahulu sebelum menerbitkan foto ke halaman publik.'
                );
            }
        });
    }
}
