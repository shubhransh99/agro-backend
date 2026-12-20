<?php

namespace App\Http\Requests\Api\V1\Catalog;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class BrandProductListRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'search' => ['sometimes', 'nullable', 'string', 'max:255'],
            'category' => ['sometimes', 'nullable', 'string', 'max:255'],
            'crop' => ['sometimes', 'nullable', 'string', 'max:255'],
            'sort' => ['sometimes', Rule::in(['relevance', 'name_asc', 'name_desc'])],
            'page' => ['sometimes', 'integer', 'min:1'],
            'per_page' => ['sometimes', 'integer', 'min:1', 'max:48'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'search' => is_string($this->input('search'))
                ? trim($this->input('search'))
                : $this->input('search'),
            'category' => is_string($this->input('category'))
                ? trim($this->input('category'))
                : $this->input('category'),
            'crop' => is_string($this->input('crop'))
                ? trim($this->input('crop'))
                : $this->input('crop'),
        ]);
    }
}
