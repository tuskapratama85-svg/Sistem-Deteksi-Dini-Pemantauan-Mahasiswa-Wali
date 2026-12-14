<?php

namespace App\Http\Requests\DosenWali;

use Illuminate\Foundation\Http\FormRequest;

class UpdateConsultationRequest extends FormRequest
{
    public function authorize(): bool
    {
        $consultation = $this->route('consultation');

        return $consultation && $consultation->advisor_id === $this->user()?->id;
    }

    public function rules(): array
    {
        return [
            'status' => ['required', 'in:disetujui,ditolak,selesai'],
            'advisor_notes' => ['required_if:status,ditolak', 'nullable', 'string', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'advisor_notes.required_if' => 'Catatan alasan wajib diisi apabila pengajuan konsultasi ditolak.',
        ];
    }
}
