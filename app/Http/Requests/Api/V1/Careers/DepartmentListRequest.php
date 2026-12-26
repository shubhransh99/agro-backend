<?php

namespace App\Http\Requests\Api\V1\Careers;

class DepartmentListRequest extends StrictQueryRequest
{
    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [];
    }

    /** @return array<int, string> */
    protected function allowedQueryParameters(): array
    {
        return [];
    }
}
