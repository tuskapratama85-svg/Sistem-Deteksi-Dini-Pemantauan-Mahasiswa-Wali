@extends('layouts.pdf')

@section('title', $title)

@section('content')
    <div class="header">
        <h1>PROGRAM STUDI PENDIDIKAN ILMU KOMPUTER — FPMIPA UPI</h1>
        <p>{{ $title }} &bull; Academic Early Warning System (AEWS)</p>
    </div>

    <table class="meta-table">
        <tr>
            <td class="meta-label">Semester Akademik</td>
            <td>: {{ $activeSemester?->name ?? '-' }} ({{ $activeSemester?->code ?? '-' }})</td>
            <td class="meta-label">Tanggal Cetak</td>
            <td>: {{ $generatedAt->format('d/m/Y H:i') }} WIB</td>
        </tr>
        @if ($advisor)
            <tr>
                <td class="meta-label">Dosen Wali (PA)</td>
                <td>: {{ $advisor->name }}</td>
                <td class="meta-label">NIDN</td>
                <td>: {{ $advisor->nim_nidn }}</td>
            </tr>
        @endif
        @if ($student)
            <tr>
                <td class="meta-label">Mahasiswa</td>
                <td>: {{ $student->name }}</td>
                <td class="meta-label">NIM</td>
                <td>: {{ $student->nim_nidn }}</td>
            </tr>
        @endif
    </table>

    @if ($riskSummaries->isNotEmpty())
        <h3 style="margin: 12px 0 4px 0; font-size: 12px; color: #1e3a8a;">Ringkasan Status Risiko Mahasiswa</h3>
        <table class="data">
            <thead>
                <tr>
                    <th style="width: 30px;">No</th>
                    <th>NIM</th>
                    <th>Nama Mahasiswa</th>
                    <th style="text-align: right;">Kehadiran</th>
                    <th style="text-align: right;">Rata Nilai</th>
                    <th style="text-align: right;">Skor Risiko</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($riskSummaries as $idx => $risk)
                    <tr>
                        <td>{{ $idx + 1 }}</td>
                        <td>{{ $risk->student?->nim_nidn }}</td>
                        <td>{{ $risk->student?->name }}</td>
                        <td style="text-align: right;">{{ number_format((float) $risk->attendance_rate, 1) }}%</td>
                        <td style="text-align: right;">{{ number_format((float) $risk->average_score, 1) }}</td>
                        <td style="text-align: right;">{{ number_format((float) $risk->risk_score, 1) }}</td>
                        <td>
                            <span class="badge badge-{{ $risk->risk_level }}">
                                {{ $risk->riskLevelLabel() }}
                            </span>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <h3 style="margin: 16px 0 4px 0; font-size: 12px; color: #1e3a8a;">Logbook Riwayat Bimbingan Akademik</h3>
    <table class="data">
        <thead>
            <tr>
                <th style="width: 28px;">No</th>
                <th style="width: 72px;">Tanggal</th>
                <th>Mahasiswa</th>
                <th>Ringkasan Masalah</th>
                <th>Solusi &amp; Arahan</th>
                <th>Tindak Lanjut</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($logs as $idx => $log)
                <tr>
                    <td>{{ $idx + 1 }}</td>
                    <td>{{ $log->guidance_date->format('d/m/Y') }}</td>
                    <td>
                        <strong>{{ $log->student?->name }}</strong><br>
                        <span style="color: #64748b; font-size: 9px;">{{ $log->student?->nim_nidn }}</span>
                    </td>
                    <td>{{ $log->problem_summary }}</td>
                    <td>{{ $log->solution_notes }}</td>
                    <td>{{ $log->follow_up_plan ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align: center; color: #64748b; padding: 14px;">
                        Belum ada catatan logbook bimbingan yang tercatat.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    @if ($advisor)
        <div class="signature">
            <div class="signature-box">
                <p>Bandung, {{ $generatedAt->translatedFormat('d F Y') }}</p>
                <p>Dosen Pembimbing Akademik,</p>
                <div class="signature-space"></div>
                <p style="font-weight: bold; text-decoration: underline;">{{ $advisor->name }}</p>
                <p>NIDN. {{ $advisor->nim_nidn }}</p>
            </div>
        </div>
    @endif
@endsection
