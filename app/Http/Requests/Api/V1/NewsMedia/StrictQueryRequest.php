<?php

namespace App\Http\Requests\Api\V1\NewsMedia;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

abstract class StrictQueryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<int, string>
     */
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

    protected function normalizedBoolean(string $key): mixed
    {
        $value = $this->query($key);

        if (! is_string($value)) {
            return $value;
        }

        return match (strtolower(trim($value))) {
            'true', '1' => true,
            'false', '0' => false,
            default => $value,
        };
    }
}
