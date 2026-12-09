<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CourseRegistrationRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            // Course
            'course_id' => ['required', 'exists:courses,id'],
            
            // Personal Information
            'full_name' => ['required', 'string', 'max:255'],
            'email' => [
                'required', 
                'email', 
                'max:255',
                Rule::unique('course_registrations')->where(function ($query) {
                    return $query->where('course_id', $this->course_id)
                                ->where('status', '!=', 'cancelled');
                })
            ],
            'date_of_birth' => ['required', 'date', 'before:today', 'after:1950-01-01'],
            'phone_number' => ['required', 'string', 'max:20'],
            'qualification' => ['nullable', 'string', 'in:national-diploma,higher-national-diploma,bachelor-sciences,bachelor-arts,bachelor-education,others'],
            
            // Location Information
            'state' => ['nullable', 'string', 'max:100'],
            'city' => ['nullable', 'string', 'max:100'],
            'country' => ['nullable', 'string', 'max:100'],
            
            // Course Related
            'culinary_skills' => ['required', 'in:yes,no'],
            'referral_source' => ['nullable', 'in:instagram,facebook,tiktok,google,friend,others'],
            'training_start_date' => ['nullable', 'date', 'after:today'],
            
            // Payment Information
            'payment_option' => ['required', 'in:full,upfront'],
            'include_hostel' => ['boolean'],
            
            // Additional
            'notes' => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function messages()
    {
        return [
            'email.unique' => 'You have already registered for this course with this email address.',
            'date_of_birth.before' => 'Date of birth must be before today.',
            'date_of_birth.after' => 'Please enter a valid date of birth.',
            'training_start_date.after' => 'Training start date must be in the future.',
            'culinary_skills.required' => 'Please indicate if you have any culinary skills.',
            'payment_option.required' => 'Please select a payment option.',
        ];
    }

    public function attributes()
    {
        return [
            'full_name' => 'full name',
            'date_of_birth' => 'date of birth',
            'phone_number' => 'phone number',
            'culinary_skills' => 'culinary skills',
            'referral_source' => 'referral source',
            'training_start_date' => 'training start date',
            'payment_option' => 'payment option',
            'include_hostel' => 'hostel accommodation',
        ];
    }

    protected function prepareForValidation()
    {
        $this->merge([
            'include_hostel' => $this->boolean('include_hostel'),
        ]);
    }
}