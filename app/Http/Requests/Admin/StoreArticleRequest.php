<?php

namespace App\Http\Requests\Admin;

use App\Support\LampungRegionData;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreArticleRequest extends FormRequest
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
        $citySlugs = array_keys(LampungRegionData::cities());

        return [
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:140'],
            'excerpt' => ['required', 'string', 'max:500'],
            'quick_answer' => ['nullable', 'string', 'max:600'],
            'body_markdown' => ['nullable', 'string', 'required_without:body_html'],
            'body_html' => ['nullable', 'string', 'required_without:body_markdown'],
            'topic_goal' => ['nullable', 'string', Rule::in(array_keys(config('siger.article_topic_goals', [])))],
            'category_id' => ['nullable', 'integer', 'exists:article_categories,id'],
            'subcategory_id' => ['nullable', 'integer', 'exists:article_subcategories,id'],
            'related_service_slug' => ['nullable', 'string', Rule::in(array_keys(config('siger.services', [])))],
            'related_area_slug' => ['nullable', 'string', Rule::in($citySlugs)],
            'meta_title' => ['nullable', 'string', 'max:70'],
            'meta_description' => ['nullable', 'string', 'max:170'],
            'focus_keyword' => ['nullable', 'string', 'max:120'],
            'faq_questions' => ['nullable', 'array'],
            'faq_questions.*' => ['nullable', 'string', 'max:255'],
            'faq_answers' => ['nullable', 'array'],
            'faq_answers.*' => ['nullable', 'string', 'max:1000'],
            'cover_image' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:10240'],
            'cover_alt' => ['nullable', 'string', 'max:255'],
            'remove_cover_image' => ['nullable', 'boolean'],
            'is_ai_illustration' => ['nullable', 'boolean'],
            'is_published' => ['nullable', 'boolean'],
            'is_featured' => ['nullable', 'boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'cover_image.uploaded' => 'Cover artikel gagal diunggah karena melebihi batas ukuran server ('.ini_get('upload_max_filesize').'). Pilih ulang agar dikompresi otomatis atau gunakan file lebih kecil.',
            'cover_image.mimes' => 'Format cover artikel harus JPG, PNG, atau WebP.',
            'cover_image.max' => 'Ukuran cover artikel maksimal 10 MB.',
        ];
    }
}
