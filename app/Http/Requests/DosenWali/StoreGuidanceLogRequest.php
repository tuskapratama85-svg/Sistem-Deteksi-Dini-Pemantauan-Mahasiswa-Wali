<?php

namespace App\Http\Requests\DosenWali;

use App\Models\Advisorship;
use App\Models\Semester;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class StoreGuidanceLogRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'student_id' => ['required', 'exists:users,id'],
            'consultation_id' => ['nullable', 'exists:consultations,id'],
            'guidance_date' => ['required', 'date'],
            'problem_summary' => ['required', 'string', 'min:10', 'max:1000'],
            'solution_notes' => ['required', 'string', 'min:10', 'max:2000'],
            'follow_up_plan' => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator) {
                $semester = Semester::active();
                $exists = Advisorship::where('advisor_id', $this->user()?->id)
                    ->where('student_id', $this->input('student_id'))
                    ->where('status', 'aktif')
                    ->when($semester, fn ($q) => $q->where('semester_id', $semester->id))
                    ->exists();

                if (! $exists) {
                    $validator->errors()->add('student_id', 'Mahasiswa yang dipilih bukan mahasiswa bimbingan aktif Anda.');
                }
            },
        ];
    }
}
