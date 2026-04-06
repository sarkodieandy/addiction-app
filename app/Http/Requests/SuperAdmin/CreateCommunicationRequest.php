<?php

namespace App\Http\Requests\SuperAdmin;

use Illuminate\Foundation\Http\FormRequest;

class CreateCommunicationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasRole('Super Admin') ?? false;
    }

    public function rules(): array
    {
        return [
            'subject' => ['required', 'string', 'max:255'],
            'body' => ['required', 'string'],
            'channel' => ['required', 'string', 'in:announcement,email,sms'],
            'audience_type' => ['required', 'string', 'in:all,role,class,user'],
            'audience_value' => ['nullable', 'string', 'max:255'],
        ];
    }
}
