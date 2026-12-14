<?php

namespace App\Http\Controllers\DosenWali;

use App\Http\Controllers\Controller;
use App\Http\Requests\DosenWali\UpdateConsultationRequest;
use App\Models\Consultation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ConsultationController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->query('status');

        $consultations = Consultation::with(['student:id,nim_nidn,name', 'guidanceLog:id,consultation_id'])
            ->where('advisor_id', $request->user()->id)
            ->when($status, fn ($q) => $q->where('status', $status))
            ->orderByRaw("FIELD(status, 'menunggu', 'disetujui', 'selesai', 'ditolak')")
            ->orderByDesc('requested_date')
            ->paginate(10)
            ->withQueryString();

        return view('dosen-wali.consultations.index', [
            'consultations' => $consultations,
            'status' => $status,
        ]);
    }

    public function updateStatus(UpdateConsultationRequest $request, Consultation $consultation): RedirectResponse
    {
        if ($consultation->advisor_id !== $request->user()->id) {
            abort(403, 'Anda tidak berhak memproses pengajuan konsultasi ini.');
        }

        $consultation->update($request->validated());

        return redirect()->route('wali.consultations.index')
            ->with('success', "Status konsultasi mahasiswa {$consultation->student->name} diperbarui menjadi '{$consultation->statusLabel()}'.");
    }
}
