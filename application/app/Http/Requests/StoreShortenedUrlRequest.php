<?php

namespace App\Http\Requests;

use App\Rules\ShortenUrlValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreShortenedUrlRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'url' => [
                'required',
                new ShortenUrlValidationRule
            ],
            'expires_at' => 'nullable|date|after:now',
        ];
    }

    public function messages(): array
    {
        return [
            'url.required' => 'URL обовʼязковий для заповнення',
            'expires_at.after' => 'Час закінчення має бути в майбутньому',
        ];
    }
}
