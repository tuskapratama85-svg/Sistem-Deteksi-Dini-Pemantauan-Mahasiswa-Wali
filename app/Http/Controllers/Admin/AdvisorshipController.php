<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Advisorship;
use App\Models\Semester;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdvisorshipController extends Controller
{
    public function index(Request $request): View
    {
        $semesterId = $request->query('semester_id');
        $advisorId = $request->query('advisor_id');
        $search = trim((string) $request->query('q'));

        $advisorships = Advisorship::with(['advisor:id,name,nim_nidn', 'student:id,name,nim_nidn', 'semester:id,name'])
            ->when($semesterId, fn ($q) => $q->where('semester_id', $semesterId))
            ->when($advisorId, fn ($q) => $q->where('advisor_id', $advisorId))
            ->when($search !== '', function ($q) use ($search) {
                $q->whereHas('student', function ($sq) use ($search) {
                    $sq->where('name', 'like', "%{$search}%")
                        ->orWhere('nim_nidn', 'like', "%{$search}%");
                });
            })
            ->orderByDesc('id')
            ->paginate(12)
            ->withQueryString();

        return view('admin.advisorships.index', [
            'advisorships' => $advisorships,
            'semesters' => Semester::orderByDesc('code')->get(),
            'advisors' => User::where('role', User::ROLE_DOSEN_WALI)->where('is_active', true)->orderBy('name')->get(),
            'semesterId' => $semesterId,
            'advisorId' => $advisorId,
            'search' => $search,
        ]);
    }

    public function create(): View
    {
        return view('admin.advisorships.create', [
            'semesters' => Semester::orderByDesc('code')->get(),
            'advisors' => User::where('role', User::ROLE_DOSEN_WALI)->where('is_active', true)->orderBy('name')->get(),
            'students' => User::where('role', User::ROLE_MAHASISWA)->where('is_active', true)->orderBy('nim_nidn')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'advisor_id' => ['required', Rule::exists('users', 'id')->where('role', User::ROLE_DOSEN_WALI)],
            'student_id' => [
                'required',
                Rule::exists('users', 'id')->where('role', User::ROLE_MAHASISWA),
                Rule::unique('advisorships', 'student_id')->where('semester_id', $request->input('semester_id')),
            ],
            'semester_id' => ['required', 'exists:semesters,id'],
            'status' => ['required', 'in:aktif,nonaktif'],
        ], [
            'student_id.unique' => 'Mahasiswa tersebut sudah memiliki plotting Dosen Wali pada semester yang dipilih.',
        ]);

        Advisorship::create($validated);

        return redirect()->route('admin.advisorships.index')
            ->with('success', 'Plotting perwalian berhasil ditambahkan.');
    }

    public function show(Advisorship $advisorship): View
    {
        $advisorship->load(['advisor', 'student', 'semester', 'consultations', 'guidanceLogs']);

        return view('admin.advisorships.show', [
            'advisorship' => $advisorship,
        ]);
    }

    public function edit(Advisorship $advisorship): View
    {
        return view('admin.advisorships.edit', [
            'advisorship' => $advisorship,
            'semesters' => Semester::orderByDesc('code')->get(),
            'advisors' => User::where('role', User::ROLE_DOSEN_WALI)->where('is_active', true)->orderBy('name')->get(),
            'students' => User::where('role', User::ROLE_MAHASISWA)->where('is_active', true)->orderBy('nim_nidn')->get(),
        ]);
    }

    public function update(Request $request, Advisorship $advisorship): RedirectResponse
    {
        $validated = $request->validate([
            'advisor_id' => ['required', Rule::exists('users', 'id')->where('role', User::ROLE_DOSEN_WALI)],
            'student_id' => [
                'required',
                Rule::exists('users', 'id')->where('role', User::ROLE_MAHASISWA),
                Rule::unique('advisorships', 'student_id')
                    ->where('semester_id', $request->input('semester_id'))
                    ->ignore($advisorship->id),
            ],
            'semester_id' => ['required', 'exists:semesters,id'],
            'status' => ['required', 'in:aktif,nonaktif'],
        ], [
            'student_id.unique' => 'Mahasiswa tersebut sudah memiliki plotting Dosen Wali pada semester yang dipilih.',
        ]);

        $advisorship->update($validated);

        return redirect()->route('admin.advisorships.index')
            ->with('success', 'Data plotting perwalian berhasil diperbarui.');
    }

    public function destroy(Advisorship $advisorship): RedirectResponse
    {
        $advisorship->delete();

        return redirect()->route('admin.advisorships.index')
            ->with('success', 'Plotting perwalian berhasil dihapus.');
    }
}
