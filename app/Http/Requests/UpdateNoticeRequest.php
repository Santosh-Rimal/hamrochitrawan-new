<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateNoticeRequest extends FormRequest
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
            'title'=>'required|string|max:255|min:2',      
            'description'=>'required|string',
            'image'=>'nullable|image|mimes:png,jpg,svg,jpeg',
            'type'=>'string',
            'publish_date'=>'date|before:expiry_date',
            'expiry_date'=>'date|after:publish_date',
            'is_active'=>'nullable',
            'link'=>'nullable|active_url',
        ];
    }
}
