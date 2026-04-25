<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCurrencyRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'currencies'   => ['required', 'array', 'max:5'],
            'currencies.*' => ['required', 'string', 'size:3'],
        ];
    }

    /**
     * Get custom error messages for the defined validation rules.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'currencies.required' => 'Please select at least one currency.',
            'currencies.max'      => 'You can select up to 5 currencies only.',
            'currencies.*.size'   => 'Each currency code must be exactly 3 characters.',
        ];
    }
}
