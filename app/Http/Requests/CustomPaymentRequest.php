<?php
// app/Http/Requests/CustomPaymentRequest.php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CustomPaymentRequest extends FormRequest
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
            'full_name' => [
                'required',
                'string',
                'max:255',
                'regex:/^[a-zA-Z\s\.\-\']+$/' // Only letters, spaces, dots, hyphens, and apostrophes
            ],
            'email' => [
                'required',
                'email:rfc,dns',
                'max:255'
            ],
            'course_applied_for' => [
                'required',
                'string',
                'max:255',
                'regex:/^[a-zA-Z0-9\s\.\-\(\)\/&]+$/' // Letters, numbers, common punctuation
            ],
            'amount' => [
                'required',
                'numeric',
                'min:1000',
                'max:10000000' // 10 million max
            ],
            'notes' => [
                'nullable',
                'string',
                'max:1000'
            ]
        ];
    }

    /**
     * Get custom error messages.
     */
    public function messages(): array
    {
        return [
            'full_name.required' => 'Full name is required.',
            'full_name.regex' => 'Full name contains invalid characters.',
            'email.required' => 'Email address is required.',
            'email.email' => 'Please provide a valid email address.',
            'course_applied_for.required' => 'Course applied for is required.',
            'course_applied_for.regex' => 'Course name contains invalid characters.',
            'amount.required' => 'Payment amount is required.',
            'amount.numeric' => 'Payment amount must be a valid number.',
            'amount.min' => 'Minimum payment amount is ₦1,000.',
            'amount.max' => 'Maximum payment amount is ₦10,000,000.',
            'notes.max' => 'Notes cannot exceed 1000 characters.'
        ];
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'full_name' => trim($this->full_name),
            'email' => strtolower(trim($this->email)),
            'course_applied_for' => trim($this->course_applied_for),
            'notes' => $this->notes ? trim($this->notes) : null
        ]);
    }
}