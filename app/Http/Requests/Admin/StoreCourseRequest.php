<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreCourseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $courseId = $this->route('course')?->id;

        return [
            'code' => ['required', 'string', 'max:15', Rule::unique('courses', 'code')->ignore($courseId)],
            'name' => ['required', 'string', 'max:150'],
            'sks' => ['required', 'integer', 'min:1', 'max:6'],
            'type' => ['required', 'in:teori,praktikum,teori_praktikum'],
            'semester_id' => ['required', 'exists:semesters,id'],
            'lecturer_id' => [
                'required',
                Rule::exists('users', 'id')->where('role', 'dosen_pengampu'),
            ],
        ];
    }
}
