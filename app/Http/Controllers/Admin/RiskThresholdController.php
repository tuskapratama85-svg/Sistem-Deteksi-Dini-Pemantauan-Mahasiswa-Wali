<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreRiskThresholdRequest;
use App\Models\RiskThreshold;
use App\Models\Semester;
use App\Services\RiskCalculationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class RiskThresholdController extends Controller
{
    public function index(): View
    {
        $thresholds = RiskThreshold::with(['semester:id,code,name,is_active', 'updater:id,name'])
            ->orderByDesc('id')
            ->paginate(10);

        return view('admin.thresholds.index', [
            'thresholds' => $thresholds,
        ]);
    }

    public function create(): View
    {
        $configuredSemesterIds = RiskThreshold::pluck('semester_id');
        $availableSemesters = Semester::whereNotIn('id', $configuredSemesterIds)
            ->orderByDesc('code')
            ->get();

        return view('admin.thresholds.create', [
            'semesters' => $availableSemesters,
        ]);
    }

    public function store(StoreRiskThresholdRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['updated_by'] = $request->user()?->id;

        $threshold = RiskThreshold::create($data);

        return redirect()->route('admin.thresholds.index')
            ->with('success', 'Pengaturan ambang batas risiko untuk semester ' . $threshold->semester->name . ' berhasil disimpan.');
    }

    public function show(RiskThreshold $threshold): View
    {
        $threshold->load(['semester', 'updater']);

        return view('admin.thresholds.show', [
            'threshold' => $threshold,
        ]);
    }

    public function edit(RiskThreshold $threshold): View
    {
        return view('admin.thresholds.edit', [
            'threshold' => $threshold,
            'semesters' => Semester::orderByDesc('code')->get(),
        ]);
    }

    public function update(StoreRiskThresholdRequest $request, RiskThreshold $threshold): RedirectResponse
    {
        $data = $request->validated();
        $data['updated_by'] = $request->user()?->id;

        $threshold->update($data);

        return redirect()->route('admin.thresholds.index')
            ->with('success', 'Ambang batas risiko berhasil diperbarui. Klik "Hitung Ulang Risiko" untuk menyinkronkan status mahasiswa.');
    }

    public function destroy(RiskThreshold $threshold): RedirectResponse
    {
        $threshold->delete();

        return redirect()->route('admin.thresholds.index')
            ->with('success', 'Konfigurasi ambang batas berhasil dihapus.');
    }

    public function recalculate(RiskThreshold $threshold, RiskCalculationService $riskService): RedirectResponse
    {
        $count = $riskService->recalculateForSemester($threshold->semester);

        return redirect()->route('admin.thresholds.index')
            ->with('success', "Status risiko berhasil dihitung ulang untuk {$count} mahasiswa pada semester {$threshold->semester->name}.");
    }
}
