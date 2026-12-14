<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class StoreRiskThresholdRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $thresholdId = $this->route('threshold')?->id;

        return [
            'semester_id' => ['required', 'exists:semesters,id', 'unique:risk_thresholds,semester_id,' . ($thresholdId ?? 'NULL')],
            'min_attendance_safe' => ['required', 'numeric', 'min:50', 'max:100'],
            'min_attendance_warning' => ['required', 'numeric', 'min:10', 'lt:min_attendance_safe'],
            'min_score_safe' => ['required', 'numeric', 'min:40', 'max:100'],
            'min_score_warning' => ['required', 'numeric', 'min:10', 'lt:min_score_safe'],
            'attendance_weight' => ['required', 'integer', 'min:10', 'max:90'],
            'score_weight' => ['required', 'integer', 'min:10', 'max:90'],
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator) {
                $attWeight = (int) $this->input('attendance_weight');
                $scoreWeight = (int) $this->input('score_weight');
                if (($attWeight + $scoreWeight) !== 100) {
                    $validator->errors()->add('score_weight', 'Jumlah bobot kehadiran dan bobot nilai harus tepat 100%.');
                }
            },
        ];
    }
}
