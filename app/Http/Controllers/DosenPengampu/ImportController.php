<?php

namespace App\Http\Controllers\DosenPengampu;

use App\Http\Controllers\Controller;
use App\Http\Requests\DosenPengampu\ImportAcademicRequest;
use App\Models\Course;
use App\Services\AcademicImportService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class ImportController extends Controller
{
    public function showForm(Request $request): View
    {
        $courses = Course::where('lecturer_id', $request->user()->id)
            ->orderBy('code')
            ->get();

        return view('dosen-pengampu.import', [
            'courses' => $courses,
        ]);
    }

    public function downloadTemplate(string $type, AcademicImportService $importService): Response
    {
        if (! in_array($type, ['attendance', 'assessment'], true)) {
            abort(404);
        }

        $csv = $importService->generateTemplate($type);
        $filename = $type === 'attendance' ? 'template-presensi.csv' : 'template-nilai.csv';

        return response($csv, 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ]);
    }

    public function import(ImportAcademicRequest $request, AcademicImportService $importService): RedirectResponse
    {
        $validated = $request->validated();
        $course = Course::with('semester')->findOrFail($validated['course_id']);

        if ($course->lecturer_id !== $request->user()->id) {
            abort(403, 'Anda tidak berhak mengimpor data untuk mata kuliah ini.');
        }

        $result = $importService->import(
            $request->file('file'),
            $validated['import_type'],
            $course,
            $request->user()->id
        );

        $failedCount = count($result['failed_rows']);
        $message = "Impor selesai: {$result['success_count']} baris berhasil diproses"
            . ($failedCount > 0 ? ", {$failedCount} baris dilewati karena error validasi." : '.');

        return redirect()->route('pengampu.import.form')
            ->with($result['success_count'] > 0 ? 'success' : 'warning', $message)
            ->with('import_result', $result);
    }
}
