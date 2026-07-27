<?php

namespace App\Http\Requests\MathSession;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class StoreMathSessionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'dividend' => ['required', 'integer', 'min:0'],
            'divisor' => ['required', 'integer', 'min:1'],
            'quotient' => ['required', 'integer', 'min:0'],
            'mode' => ['nullable', 'string'],
            'total_steps' => ['nullable', 'integer', 'min:0'],
            'hints_used' => ['nullable', 'integer', 'min:0'],
            'duration_seconds' => ['nullable', 'integer', 'min:0'],
            'score' => ['nullable', 'integer', 'min:0', 'max:100'],
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(response()->json([
            'success' => false,
            'message' => 'Data tidak valid.',
            'errors' => $validator->errors(),
        ], 422));
    }
}
