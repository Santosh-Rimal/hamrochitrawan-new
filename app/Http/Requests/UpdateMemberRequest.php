<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateMemberRequest extends FormRequest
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
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
           'name' => [
                'required',
                'string',
                'max:255',
                'regex:/^[A-Za-z\s]+$/'
            ],

            'address' => [
                'required',
                'string',
                'max:255'
            ],

            'phonenumber' => [
                'required',
                'digits_between:10,15'
            ],

            'email' => [
                'nullable',
                'email',
                'max:255',
                Rule::unique('members', 'email')
                    ->ignore($this->member)
            ],

            'photo' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048'
            ],

            'is_employee' => [
                'required',
                'boolean'
            ],

            'citizenship_no' => [
                'nullable',
                'string',
                'max:100'
            ],

            'gender' => [
                'nullable',
                'in:male,female,other'
            ],

            'occupation' => [
                'nullable',
                'string',
                'max:255'
            ],

            'joined_date' => [
                'nullable',
                'date'
            ],

            'share_amount' => [
                'nullable',
                'numeric',
                'min:0'
            ],

            'status' => [
                'required',
                'in:active,inactive'
            ],
        ];
    }
    public function messages(): array
    {
        return [
            'name.regex' => 'Name can contain only letters and spaces.',
            'phonenumber.digits_between' => 'Phone number must be between 10 and 15 digits.',
        ];
    }
}
