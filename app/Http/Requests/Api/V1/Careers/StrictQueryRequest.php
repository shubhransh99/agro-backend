<?php

namespace App\Http\Requests\Api\V1\Careers;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

abstract class StrictQueryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /** @return array<int, string> */
    abstract protected function allowedQueryParameters(): array;

    protected function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            $queryParameters = [];
            parse_str($this->getQueryString() ?? '', $queryParameters);

            foreach (array_diff(array_keys($queryParameters), $this->allowedQueryParameters()) as $field) {
                $validator->errors()->add($field, "The {$field} query parameter is not allowed.");
            }
        });
    }
}
