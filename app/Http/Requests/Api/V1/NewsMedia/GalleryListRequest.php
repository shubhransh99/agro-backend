<?php

namespace App\Http\Requests\Api\V1\NewsMedia;

class GalleryListRequest extends StrictQueryRequest
{
    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'page' => ['sometimes', 'integer', 'min:1'],
            'per_page' => ['sometimes', 'integer', 'min:1', 'max:100'],
        ];
    }

    /** @return array<int, string> */
    protected function allowedQueryParameters(): array
    {
        return ['page', 'per_page'];
    }
}
