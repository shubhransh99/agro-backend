<?php

namespace App\Http\Requests\Api\V1\NewsMedia;

use App\Enums\NewsMediaGroup;
use Illuminate\Validation\Rule;

class CategoryListRequest extends StrictQueryRequest
{
    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'group' => ['sometimes', Rule::enum(NewsMediaGroup::class)],
        ];
    }

    /** @return array<int, string> */
    protected function allowedQueryParameters(): array
    {
        return ['group'];
    }

    protected function prepareForValidation(): void
    {
        if ($this->query->has('group')) {
            $this->merge(['group' => is_string($this->query('group')) ? trim($this->query('group')) : $this->query('group')]);
        }
    }
}
