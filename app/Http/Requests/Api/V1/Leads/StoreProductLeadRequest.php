<?php

namespace App\Http\Requests\Api\V1\Leads;

use App\Enums\PublicationStatus;
use Closure;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class StoreProductLeadRequest extends FormRequest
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
            'product_slug' => [
                'required',
                'string',
                'max:255',
                Rule::exists('brand_products', 'slug')
                    ->where('status', PublicationStatus::Published->value),
            ],
            'full_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email:rfc', 'max:255'],
            'message' => ['required', 'string', 'min:10', 'max:5000'],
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
            'product_slug' => is_string($this->input('product_slug'))
                ? trim($this->input('product_slug'))
                : $this->input('product_slug'),
            'full_name' => is_string($this->input('full_name'))
                ? trim($this->input('full_name'))
                : $this->input('full_name'),
            'email' => is_string($this->input('email'))
                ? mb_strtolower(trim($this->input('email')))
                : $this->input('email'),
            'message' => is_string($this->input('message'))
                ? trim($this->input('message'))
                : $this->input('message'),
            'website' => is_string($this->input('website'))
                ? trim($this->input('website'))
                : $this->input('website'),
        ]);
    }

    protected function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            $allowedFields = ['product_slug', 'full_name', 'email', 'message', 'terms_accepted', 'website'];

            foreach (array_diff(array_keys($this->all()), $allowedFields) as $field) {
                $validator->errors()->add($field, "The {$field} field is not allowed.");
            }
        });
    }
}
