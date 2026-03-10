<?php
// app/Http/Requests/ExistingStudentRequest.php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ExistingStudentRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'admission_number' => [
                'required',
                'string',
                'max:50',
                'regex:/^[A-Za-z0-9\-_]+$/' // Only alphanumeric, hyphens, and underscores
            ]
        ];
    }

    /**
     * Get custom error messages.
     */
    public function messages(): array
    {
        return [
            'admission_number.required' => 'Admission number is required.',
            'admission_number.string' => 'Admission number must be a valid string.',
            'admission_number.max' => 'Admission number cannot exceed 50 characters.',
            'admission_number.regex' => 'Admission number contains invalid characters.'
        ];
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'admission_number' => strtoupper(trim($this->admission_number))
        ]);
    }
}