<?php

namespace App\Http\Requests\Api\V1\Careers;

use App\Rules\AllowedResumeExtension;
use Closure;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class StoreJobApplicationRequest extends FormRequest
{
    /** @var array<int, string> */
    private array $submittedBodyFields = [];

    /** @var array<int, string> */
    private array $submittedFileFields = [];

    public function authorize(): bool
    {
        return true;
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'slug' => ['required', 'string', 'max:255'],
            'full_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email:rfc', 'max:255'],
            'phone' => ['required', 'string', 'max:50'],
            'cover_letter' => ['nullable', 'string', 'max:5000'],
            'terms_accepted' => [
                'required',
                function (string $attribute, mixed $value, Closure $fail): void {
                    if ($value !== true) {
                        $fail('The terms accepted field must be true.');
                    }
                },
            ],
            'website' => ['sometimes', 'nullable', 'string', 'max:0'],
            'resume' => [
                'required',
                'file',
                'max:5120',
                'mimes:pdf,doc,docx',
                'mimetypes:application/pdf,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                new AllowedResumeExtension,
            ],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->submittedBodyFields = array_keys($this->request->all());
        $this->submittedFileFields = array_keys($this->allFiles());
        $slug = $this->route('slug');

        $this->merge([
            'slug' => is_string($slug) ? trim($slug) : $slug,
            'full_name' => is_string($this->input('full_name'))
                ? trim($this->input('full_name'))
                : $this->input('full_name'),
            'email' => is_string($this->input('email'))
                ? mb_strtolower(trim($this->input('email')))
                : $this->input('email'),
            'phone' => is_string($this->input('phone'))
                ? trim($this->input('phone'))
                : $this->input('phone'),
            'cover_letter' => is_string($this->input('cover_letter'))
                ? trim($this->input('cover_letter'))
                : $this->input('cover_letter'),
            'terms_accepted' => $this->input('terms_accepted') === 'true'
                ? true
                : $this->input('terms_accepted'),
            'website' => is_string($this->input('website'))
                ? trim($this->input('website'))
                : $this->input('website'),
        ]);
    }

    protected function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            $allowedBodyFields = [
                'full_name',
                'email',
                'phone',
                'cover_letter',
                'terms_accepted',
                'website',
            ];

            foreach (array_diff($this->submittedBodyFields, $allowedBodyFields) as $field) {
                $validator->errors()->add($field, "The {$field} field is not allowed.");
            }

            foreach (array_diff($this->submittedFileFields, ['resume']) as $field) {
                $validator->errors()->add($field, "The {$field} file field is not allowed.");
            }
        });
    }
}
