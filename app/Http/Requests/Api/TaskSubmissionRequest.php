<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;

class TaskSubmissionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'file_tugas' => ['required', 'file', 'mimes:pdf,doc,docx,jpg,jpeg,png,zip,rar', 'max:10240'],
        ];
    }
}
