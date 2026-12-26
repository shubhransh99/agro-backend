<?php

namespace App\Http\Requests\Api\V1\Careers;

use App\Enums\EmploymentType;
use App\Enums\WorkMode;
use Illuminate\Validation\Rule;

class JobListRequest extends StrictQueryRequest
{
    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'search' => ['sometimes', 'nullable', 'string', 'max:255'],
            'department' => ['sometimes', 'nullable', 'string', 'max:255'],
            'work_mode' => ['sometimes', 'nullable', Rule::enum(WorkMode::class)],
            'employment_type' => ['sometimes', 'nullable', Rule::enum(EmploymentType::class)],
            'sort' => ['sometimes', Rule::in(['relevance', 'newest', 'deadline_asc', 'title_asc', 'title_desc'])],
            'page' => ['sometimes', 'integer', 'min:1'],
            'per_page' => ['sometimes', 'integer', 'min:1', 'max:48'],
        ];
    }

    /** @return array<int, string> */
    protected function allowedQueryParameters(): array
    {
        return ['search', 'department', 'work_mode', 'employment_type', 'sort', 'page', 'per_page'];
    }

    protected function prepareForValidation(): void
    {
        $normalized = [];

        foreach (['search', 'department', 'work_mode', 'employment_type', 'sort'] as $key) {
            if ($this->query->has($key)) {
                $normalized[$key] = is_string($this->query($key))
                    ? trim($this->query($key))
                    : $this->query($key);
            }
        }

        $this->merge($normalized);
    }
}
