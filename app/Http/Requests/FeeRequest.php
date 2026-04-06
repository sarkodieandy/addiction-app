<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class FeeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'class_id' => ['required', 'exists:classes,id'],
            'name' => ['required', 'string', 'max:255'],
            'amount' => ['required', 'numeric', 'min:0'],
            'year' => ['required', 'integer', 'min:2000', 'max:2100'],
            'term' => ['required', 'string', 'max:50'],
            'due_date' => ['nullable', 'date'],
            'description' => ['nullable', 'string'],
            'auto_bill_students' => ['nullable', 'boolean'],
        ];
    }
}
