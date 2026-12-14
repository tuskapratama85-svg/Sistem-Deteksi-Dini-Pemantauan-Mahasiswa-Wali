<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Http\Requests\Mahasiswa\StoreConsultationRequest;
use App\Models\Advisorship;
use App\Models\Consultation;
use App\Models\Semester;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ConsultationController extends Controller
{
    public function index(Request $request): View
    {
        $student = $request->user();
        $activeSemester = Semester::active();

        $advisorship = Advisorship::with('advisor:id,name,nim_nidn')
            ->where('student_id', $student->id)
            ->where('status', 'aktif')
            ->when($activeSemester, fn ($q) => $q->where('semester_id', $activeSemester->id))
            ->first();

        $consultations = Consultation::with('advisor:id,name')
            ->where('student_id', $student->id)
            ->orderByDesc('requested_date')
            ->orderByDesc('id')
            ->paginate(10);

        return view('mahasiswa.consultations.index', [
            'consultations' => $consultations,
            'advisorship' => $advisorship,
        ]);
    }

    public function create(Request $request): View|RedirectResponse
    {
        $advisorship = $this->findActiveAdvisorship($request->user()->id);
        if (! $advisorship) {
            return redirect()->route('mahasiswa.consultations.index')
                ->with('error', 'Anda belum memiliki Dosen Wali aktif pada semester ini. Silakan hubungi Admin Prodi.');
        }

        return view('mahasiswa.consultations.create', [
            'advisorship' => $advisorship,
        ]);
    }

    public function store(StoreConsultationRequest $request): RedirectResponse
    {
        $advisorship = $this->findActiveAdvisorship($request->user()->id);
        if (! $advisorship) {
            return redirect()->route('mahasiswa.consultations.index')
                ->with('error', 'Anda belum memiliki Dosen Wali aktif pada semester ini.');
        }

        $validated = $request->validated();

        Consultation::create([
            'advisorship_id' => $advisorship->id,
            'student_id' => $request->user()->id,
            'advisor_id' => $advisorship->advisor_id,
            'requested_date' => $validated['requested_date'],
            'requested_time' => $validated['requested_time'],
            'topic' => $validated['topic'],
            'description' => $validated['description'],
            'status' => 'menunggu',
        ]);

        return redirect()->route('mahasiswa.consultations.index')
            ->with('success', 'Pengajuan jadwal konsultasi berhasil dikirim ke Dosen Wali.');
    }

    public function show(Request $request, Consultation $consultation): View
    {
        $this->ensureOwner($consultation, $request->user()->id);
        $consultation->load(['advisor:id,name,email', 'guidanceLog']);

        return view('mahasiswa.consultations.show', [
            'consultation' => $consultation,
        ]);
    }

    public function edit(Request $request, Consultation $consultation): View|RedirectResponse
    {
        $this->ensureOwner($consultation, $request->user()->id);

        if ($consultation->status !== 'menunggu') {
            return redirect()->route('mahasiswa.consultations.index')
                ->with('warning', 'Pengajuan konsultasi yang sudah diproses tidak dapat diubah.');
        }

        return view('mahasiswa.consultations.edit', [
            'consultation' => $consultation,
        ]);
    }

    public function update(StoreConsultationRequest $request, Consultation $consultation): RedirectResponse
    {
        $this->ensureOwner($consultation, $request->user()->id);

        if ($consultation->status !== 'menunggu') {
            return redirect()->route('mahasiswa.consultations.index')
                ->with('error', 'Pengajuan konsultasi yang sudah diproses bersifat hanya-baca dan tidak dapat diubah.');
        }

        $consultation->update($request->validated());

        return redirect()->route('mahasiswa.consultations.index')
            ->with('success', 'Pengajuan konsultasi berhasil diperbarui.');
    }

    public function destroy(Request $request, Consultation $consultation): RedirectResponse
    {
        $this->ensureOwner($consultation, $request->user()->id);

        if ($consultation->status !== 'menunggu') {
            return redirect()->route('mahasiswa.consultations.index')
                ->with('error', 'Pengajuan konsultasi yang sudah disetujui/selesai tidak dapat dibatalkan.');
        }

        $consultation->delete();

        return redirect()->route('mahasiswa.consultations.index')
            ->with('success', 'Pengajuan konsultasi berhasil dibatalkan.');
    }

    protected function ensureOwner(Consultation $consultation, int $studentId): void
    {
        if ($consultation->student_id !== $studentId) {
            abort(403, 'Anda tidak berhak mengakses pengajuan konsultasi ini.');
        }
    }

    protected function findActiveAdvisorship(int $studentId): ?Advisorship
    {
        $activeSemester = Semester::active();

        return Advisorship::with('advisor:id,name,nim_nidn')
            ->where('student_id', $studentId)
            ->where('status', 'aktif')
            ->when($activeSemester, fn ($q) => $q->where('semester_id', $activeSemester->id))
            ->first();
    }
}
