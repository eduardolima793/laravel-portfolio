<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ContactRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        app()->setLocale($this->route('locale'));
    }

    public function rules(): array
    {
        return [
            'name' => ['bail', 'required', 'string', 'max:100', 'not_regex:/[<>\r\n]/'],
            'email' => ['bail', 'required', 'string', 'max:254', 'email:rfc', 'not_regex:/[<>\r\n]/'],
            'subject' => ['bail', 'nullable', 'string', 'max:160', 'not_regex:/[<>\r\n]/'],
            'message' => ['bail', 'required', 'string', 'max:5000', 'not_regex:/[<>]/'],
            'privacy' => ['accepted'],
            'website' => ['prohibited'],
        ];
    }

    public function messages(): array
    {
        return __('contact');
    }
}
