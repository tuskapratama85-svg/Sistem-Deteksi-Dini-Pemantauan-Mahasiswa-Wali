<?php

namespace App\Http\Requests\DosenPengampu;

use App\Models\Course;
use App\Models\CourseEnrollment;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class StoreAttendanceRequest extends FormRequest
{
    public function authorize(): bool
    {
        $course = Course::find($this->input('course_id'));

        return $course && $course->lecturer_id === $this->user()?->id;
    }

    public function rules(): array
    {
        $attendanceId = $this->route('attendance')?->id;

        return [
            'course_id' => ['required', 'exists:courses,id'],
            'student_id' => ['required', 'exists:users,id'],
            'meeting_number' => [
                'required',
                'integer',
                'min:1',
                'max:16',
                Rule::unique('attendances', 'meeting_number')
                    ->where('course_id', $this->input('course_id'))
                    ->where('student_id', $this->input('student_id'))
                    ->ignore($attendanceId),
            ],
            'meeting_date' => ['required', 'date'],
            'status' => ['required', 'in:hadir,izin,sakit,alpa'],
            'notes' => ['nullable', 'string', 'max:255'],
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

    public function messages(): array
    {
        return [
            'meeting_number.unique' => 'Presensi untuk mahasiswa dan pertemuan tersebut sudah tercatat.',
        ];
    }
}
