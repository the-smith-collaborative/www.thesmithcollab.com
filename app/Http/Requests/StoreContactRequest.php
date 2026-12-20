<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreContactRequest extends FormRequest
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
            'organization' => ['nullable', 'string', 'max:160'],
            'stage' => ['nullable', Rule::in(config('site.contact.stages'))],
            'budget' => ['nullable', Rule::in(config('site.contact.budgets'))],
            'message' => ['required', 'string', 'max:5000'],
            'website' => ['prohibited'], // honeypot: people never see this field
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'name.required' => 'Please tell us your name.',
            'email.required' => 'Please add your email so we can reply.',
            'email.email' => 'Please check your email address.',
            'message.required' => 'Please tell us what you would like help with.',
        ];
    }
}
