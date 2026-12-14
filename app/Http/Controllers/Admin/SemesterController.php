<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RiskThreshold;
use App\Models\Semester;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SemesterController extends Controller
{
    public function index(): View
    {
        $semesters = Semester::withCount(['courses', 'advisorships'])
            ->orderByDesc('code')
            ->paginate(10);

        return view('admin.semesters.index', [
            'semesters' => $semesters,
        ]);
    }

    public function create(): View
    {
        return view('admin.semesters.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:10', 'unique:semesters,code'],
            'name' => ['required', 'string', 'max:100'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after:start_date'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        DB::transaction(function () use ($validated, $request) {
            $activate = $request->boolean('is_active');
            if ($activate) {
                Semester::query()->update(['is_active' => false]);
            }

            $semester = Semester::create([
                'code' => $validated['code'],
                'name' => $validated['name'],
                'start_date' => $validated['start_date'],
                'end_date' => $validated['end_date'],
                'is_active' => $activate,
            ]);

            RiskThreshold::firstOrCreate(['semester_id' => $semester->id], [
                'min_attendance_safe' => 80.00,
                'min_attendance_warning' => 65.00,
                'min_score_safe' => 70.00,
                'min_score_warning' => 55.00,
                'attendance_weight' => 40,
                'score_weight' => 60,
                'updated_by' => $request->user()?->id,
            ]);
        });

        return redirect()->route('admin.semesters.index')
            ->with('success', 'Semester akademik baru berhasil ditambahkan.');
    }

    public function show(Semester $semester): View
    {
        $semester->load(['courses.lecturer', 'riskThreshold']);

        return view('admin.semesters.show', [
            'semester' => $semester,
        ]);
    }

    public function edit(Semester $semester): View
    {
        return view('admin.semesters.edit', [
            'semester' => $semester,
        ]);
    }

    public function update(Request $request, Semester $semester): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:10', Rule::unique('semesters', 'code')->ignore($semester->id)],
            'name' => ['required', 'string', 'max:100'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after:start_date'],
        ]);

        $semester->update($validated);

        return redirect()->route('admin.semesters.index')
            ->with('success', "Semester {$semester->name} berhasil diperbarui.");
    }

    public function destroy(Semester $semester): RedirectResponse
    {
        if ($semester->is_active) {
            return back()->with('error', 'Semester yang sedang aktif tidak dapat dihapus. Aktifkan semester lain terlebih dahulu.');
        }

        $semester->delete();

        return redirect()->route('admin.semesters.index')
            ->with('success', 'Semester berhasil dihapus.');
    }

    public function activate(Request $request, Semester $semester): RedirectResponse
    {
        DB::transaction(function () use ($semester, $request) {
            Semester::query()->update(['is_active' => false]);
            $semester->update(['is_active' => true]);

            RiskThreshold::firstOrCreate(['semester_id' => $semester->id], [
                'min_attendance_safe' => 80.00,
                'min_attendance_warning' => 65.00,
                'min_score_safe' => 70.00,
                'min_score_warning' => 55.00,
                'attendance_weight' => 40,
                'score_weight' => 60,
                'updated_by' => $request->user()?->id,
            ]);
        });

        return redirect()->route('admin.semesters.index')
            ->with('success', "Semester {$semester->name} sekarang menjadi semester aktif.");
    }
}
