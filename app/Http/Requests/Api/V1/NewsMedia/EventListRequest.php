<?php

namespace App\Http\Requests\Api\V1\NewsMedia;

use Illuminate\Validation\Rule;

class EventListRequest extends StrictQueryRequest
{
    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'category' => ['sometimes', 'nullable', 'string', 'max:255'],
            'upcoming' => ['sometimes', 'boolean'],
            'from' => ['sometimes', 'nullable', 'date_format:Y-m-d'],
            'to' => ['sometimes', 'nullable', 'date_format:Y-m-d', 'after_or_equal:from'],
            'sort' => ['sometimes', Rule::in(['soonest', 'latest', 'title_asc', 'title_desc'])],
            'page' => ['sometimes', 'integer', 'min:1'],
            'per_page' => ['sometimes', 'integer', 'min:1', 'max:100'],
        ];
    }

    /** @return array<int, string> */
    protected function allowedQueryParameters(): array
    {
        return ['category', 'upcoming', 'from', 'to', 'sort', 'page', 'per_page'];
    }

    protected function prepareForValidation(): void
    {
        $normalized = [];

        foreach (['category', 'from', 'to', 'sort'] as $key) {
            if ($this->query->has($key)) {
                $normalized[$key] = is_string($this->query($key)) ? trim($this->query($key)) : $this->query($key);
            }
        }

        if ($this->query->has('upcoming')) {
            $normalized['upcoming'] = $this->normalizedBoolean('upcoming');
        }

        $this->merge($normalized);
    }
}
