<?php

namespace App\Http\Requests\Api\V1\NewsMedia;

use Illuminate\Validation\Rule;

class NewsListRequest extends StrictQueryRequest
{
    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'search' => ['sometimes', 'nullable', 'string', 'max:255'],
            'category' => ['sometimes', 'nullable', 'string', 'max:255'],
            'featured' => ['sometimes', 'boolean'],
            'sort' => ['sometimes', Rule::in(['relevance', 'newest', 'oldest', 'title_asc', 'title_desc'])],
            'page' => ['sometimes', 'integer', 'min:1'],
            'per_page' => ['sometimes', 'integer', 'min:1', 'max:48'],
        ];
    }

    /** @return array<int, string> */
    protected function allowedQueryParameters(): array
    {
        return ['search', 'category', 'featured', 'sort', 'page', 'per_page'];
    }

    protected function prepareForValidation(): void
    {
        $normalized = [];

        foreach (['search', 'category', 'sort'] as $key) {
            if ($this->query->has($key)) {
                $normalized[$key] = is_string($this->query($key)) ? trim($this->query($key)) : $this->query($key);
            }
        }

        if ($this->query->has('featured')) {
            $normalized['featured'] = $this->normalizedBoolean('featured');
        }

        $this->merge($normalized);
    }
}
