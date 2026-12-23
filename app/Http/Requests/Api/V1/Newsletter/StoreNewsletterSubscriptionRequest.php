<?php

namespace App\Http\Requests\Api\V1\Newsletter;

use Closure;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class StoreNewsletterSubscriptionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'email' => ['required', 'string', 'email:rfc', 'max:255'],
            'terms_accepted' => [
                'required',
                function (string $attribute, mixed $value, Closure $fail): void {
                    if ($value !== true) {
                        $fail('The terms accepted field must be true.');
                    }
                },
            ],
            'website' => ['sometimes', 'nullable', 'string', 'max:0'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'email' => is_string($this->input('email'))
                ? mb_strtolower(trim($this->input('email')))
                : $this->input('email'),
            'website' => is_string($this->input('website'))
                ? trim($this->input('website'))
                : $this->input('website'),
        ]);
    }

    protected function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            $allowedFields = ['email', 'terms_accepted', 'website'];

            foreach (array_diff(array_keys($this->all()), $allowedFields) as $field) {
                $validator->errors()->add($field, "The {$field} field is not allowed.");
            }
        });
    }
}
