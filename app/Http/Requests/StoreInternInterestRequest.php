<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreInternInterestRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:190'],
            'school' => ['nullable', 'string', 'max:160'],
            'link' => ['nullable', 'url', 'max:255'],
            'areas' => ['nullable', 'array'],
            'areas.*' => [Rule::in(config('site.internship.areas'))],
            'availability' => ['nullable', Rule::in(config('site.internship.availability'))],
            'about' => ['required', 'string', 'max:5000'],
            'website' => ['prohibited'], // honeypot
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'name.required' => 'Please tell us your name.',
            'email.required' => 'Please add your email so we can reply.',
            'email.email' => 'Please check your email address.',
            'link.url' => 'Please enter a full link, starting with https://',
            'about.required' => 'Please tell us a little about yourself.',
        ];
    }
}
