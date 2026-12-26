<?php

namespace App\Http\Requests\Api\V1\Careers;

class JobShowRequest extends StrictQueryRequest
{
    /** @return array<string, mixed> */
    public function rules(): array
    {
        return ['slug' => ['required', 'string', 'max:255']];
    }

    /** @return array<int, string> */
    protected function allowedQueryParameters(): array
    {
        return [];
    }

    protected function prepareForValidation(): void
    {
        $slug = $this->route('slug');

        $this->merge(['slug' => is_string($slug) ? trim($slug) : $slug]);
    }
}
