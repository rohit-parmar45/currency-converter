<?php

namespace App\Http\Requests;

use App\Models\ReportRequest;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class StoreReportRequest extends FormRequest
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
            'currency_code' => ['required', 'string', 'size:3'],
            'range'         => ['required', 'string', 'in:one_year,six_months,one_month'],
            'interval'      => ['required', 'string', 'in:monthly,weekly,daily'],
        ];
    }

    /**
     * Configure the validator instance.
     *
     * Ensures the submitted range and interval form a valid pair
     * (e.g., one_year must go with monthly, six_months with weekly, etc.).
     */
    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            $range    = $this->input('range');
            $interval = $this->input('interval');

            if ($range && $interval) {
                $expectedInterval = ReportRequest::VALID_PAIRS[$range] ?? null;

                if ($expectedInterval !== $interval) {
                    $validator->errors()->add(
                        'interval',
                        "The interval '{$interval}' is not valid for the range '{$range}'. Expected '{$expectedInterval}'."
                    );
                }
            }
        });
    }

    /**
     * Get custom error messages for the defined validation rules.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'currency_code.required' => 'Please select a currency for the report.',
            'currency_code.size'     => 'Currency code must be exactly 3 characters.',
            'range.required'         => 'Please select a date range.',
            'range.in'               => 'Invalid date range selected.',
            'interval.required'      => 'Please select a data interval.',
            'interval.in'            => 'Invalid interval selected.',
        ];
    }
}
