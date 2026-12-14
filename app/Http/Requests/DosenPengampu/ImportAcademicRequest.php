<?php

namespace App\Http\Requests\DosenPengampu;

use App\Models\Course;
use Illuminate\Foundation\Http\FormRequest;

class ImportAcademicRequest extends FormRequest
{
    public function authorize(): bool
    {
        $course = Course::find($this->input('course_id'));

        return $course && $course->lecturer_id === $this->user()?->id;
    }

    public function rules(): array
    {
        return [
            'import_type' => ['required', 'in:attendance,assessment'],
            'course_id' => ['required', 'exists:courses,id'],
            'file' => ['required', 'file', 'mimes:csv,txt,xlsx', 'max:5120'],
        ];
    }
}
