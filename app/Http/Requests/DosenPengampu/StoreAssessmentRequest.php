<?php

namespace App\Http\Requests\DosenPengampu;

use App\Models\Course;
use App\Models\CourseEnrollment;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class StoreAssessmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        $course = Course::find($this->input('course_id'));

        return $course && $course->lecturer_id === $this->user()?->id;
    }

    public function rules(): array
    {
        return [
            'course_id' => ['required', 'exists:courses,id'],
            'student_id' => ['required', 'exists:users,id'],
            'type' => ['required', 'in:kuis,praktikum,tugas,uts'],
            'title' => ['required', 'string', 'max:100'],
            'score' => ['required', 'numeric', 'min:0', 'max:100'],
            'weight' => ['required', 'numeric', 'min:1', 'max:100'],
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator) {
                $enrolled = CourseEnrollment::where('course_id', $this->input('course_id'))
                    ->where('student_id', $this->input('student_id'))
                    ->exists();

                if (! $enrolled) {
                    $validator->errors()->add('student_id', 'Mahasiswa tidak terdaftar pada mata kuliah ini.');
                }
            },
        ];
    }
}
