<?php

namespace App\Http\Requests\Api\V1\NewsMedia;

class EventShowRequest extends StrictQueryRequest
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
        $this->merge(['slug' => $this->route('slug')]);
    }
}
