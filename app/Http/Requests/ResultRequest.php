<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ResultRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'exam_id' => ['required', 'exists:exams,id'],
            'subject_id' => ['required', 'exists:subjects,id'],
            'rows' => ['required', 'array', 'min:1'],
            'rows.*.student_id' => ['required', 'exists:students,id'],
            'rows.*.class_score' => ['required', 'numeric', 'min:0', 'max:100'],
            'rows.*.exam_score' => ['required', 'numeric', 'min:0', 'max:100'],
            'rows.*.remarks' => ['nullable', 'string', 'max:255'],
        ];
    }
}
