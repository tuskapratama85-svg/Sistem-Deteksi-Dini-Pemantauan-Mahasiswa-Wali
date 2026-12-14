<?php

namespace App\Services;

use App\Models\Assessment;
use App\Models\Attendance;
use App\Models\Course;
use Carbon\Carbon;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Validator;
use SimpleXMLElement;
use ZipArchive;

class AcademicImportService
{
    public function __construct(
        protected RiskCalculationService $riskService
    ) {}

    public function generateTemplate(string $type): string
    {
        if ($type === 'attendance') {
            return implode("\n", [
                'nim,meeting_number,meeting_date,status,notes',
                '2511362,9,' . now()->format('Y-m-d') . ',hadir,Tepat waktu',
                '2511301,9,' . now()->format('Y-m-d') . ',izin,Izin kegiatan prodi',
                '2511302,9,' . now()->format('Y-m-d') . ',alpa,Tanpa keterangan',
            ]) . "\n";
        }

        return implode("\n", [
            'nim,type,title,score,weight',
            '2511362,kuis,Kuis 3,88,15',
            '2511301,kuis,Kuis 3,66,15',
            '2511302,kuis,Kuis 3,48,15',
        ]) . "\n";
    }

    /**
     * @return array{success_count: int, failed_rows: array<int, array{row: int, reason: string}>}
     */
    public function import(UploadedFile $file, string $type, Course $course, int $recordedBy): array
    {
        $extension = strtolower($file->getClientOriginalExtension());
        $rows = $extension === 'xlsx'
            ? $this->parseXlsx($file->getRealPath())
            : $this->parseCsv($file->getRealPath());

        $studentsByNim = $course->students()
            ->get(['users.id', 'users.nim_nidn'])
            ->keyBy(fn ($u) => trim((string) $u->nim_nidn));

        $successCount = 0;
        $failedRows = [];
        $affectedStudents = [];

        if (count($rows) <= 1) {
            return [
                'success_count' => 0,
                'failed_rows' => [
                    ['row' => 1, 'reason' => 'File kosong atau hanya berisi baris header.'],
                ],
            ];
        }

        $header = array_map(fn ($h) => strtolower(trim((string) $h)), $rows[0]);

        foreach (array_slice($rows, 1) as $index => $rawRow) {
            $rowNumber = $index + 2;

            // Lewati baris yang seluruh selnya kosong
            $nonEmpty = array_filter($rawRow, fn ($v) => trim((string) $v) !== '');
            if (empty($nonEmpty)) {
                continue;
            }

            $assoc = $this->mapRowWithHeader($header, $rawRow);
            $nim = trim((string) ($assoc['nim'] ?? ''));

            if ($nim === '' || ! $studentsByNim->has($nim)) {
                $failedRows[] = [
                    'row' => $rowNumber,
                    'reason' => "NIM '{$nim}' tidak ditemukan atau tidak terdaftar pada mata kuliah {$course->code}.",
                ];
                continue;
            }

            $student = $studentsByNim->get($nim);

            if ($type === 'attendance') {
                $error = $this->processAttendanceRow($assoc, $course->id, $student->id, $recordedBy);
            } else {
                $error = $this->processAssessmentRow($assoc, $course->id, $student->id, $recordedBy);
            }

            if ($error !== null) {
                $failedRows[] = [
                    'row' => $rowNumber,
                    'reason' => $error,
                ];
                continue;
            }

            $successCount++;
            $affectedStudents[$student->id] = $student;
        }

        $semester = $course->semester;
        if ($semester) {
            foreach ($affectedStudents as $student) {
                $this->riskService->calculateForStudent($student, $semester);
            }
        }

        return [
            'success_count' => $successCount,
            'failed_rows' => $failedRows,
        ];
    }

    protected function processAttendanceRow(array $data, int $courseId, int $studentId, int $recordedBy): ?string
    {
        $validator = Validator::make([
            'meeting_number' => $data['meeting_number'] ?? null,
            'meeting_date' => $data['meeting_date'] ?? null,
            'status' => isset($data['status']) ? strtolower(trim((string) $data['status'])) : null,
            'notes' => $data['notes'] ?? null,
        ], [
            'meeting_number' => ['required', 'integer', 'min:1', 'max:16'],
            'meeting_date' => ['required', 'date'],
            'status' => ['required', 'in:hadir,izin,sakit,alpa'],
            'notes' => ['nullable', 'string', 'max:255'],
        ]);

        if ($validator->fails()) {
            return $validator->errors()->first();
        }

        $validated = $validator->validated();

        Attendance::updateOrCreate(
            [
                'course_id' => $courseId,
                'student_id' => $studentId,
                'meeting_number' => (int) $validated['meeting_number'],
            ],
            [
                'meeting_date' => Carbon::parse($validated['meeting_date'])->toDateString(),
                'status' => $validated['status'],
                'notes' => $validated['notes'] !== null ? trim((string) $validated['notes']) : null,
                'recorded_by' => $recordedBy,
            ]
        );

        return null;
    }

    protected function processAssessmentRow(array $data, int $courseId, int $studentId, int $recordedBy): ?string
    {
        $validator = Validator::make([
            'type' => isset($data['type']) ? strtolower(trim((string) $data['type'])) : null,
            'title' => isset($data['title']) ? trim((string) $data['title']) : null,
            'score' => $data['score'] ?? null,
            'weight' => $data['weight'] ?? 10,
        ], [
            'type' => ['required', 'in:kuis,praktikum,tugas,uts'],
            'title' => ['required', 'string', 'max:100'],
            'score' => ['required', 'numeric', 'min:0', 'max:100'],
            'weight' => ['required', 'numeric', 'min:1', 'max:100'],
        ]);

        if ($validator->fails()) {
            return $validator->errors()->first();
        }

        $validated = $validator->validated();

        Assessment::updateOrCreate(
            [
                'course_id' => $courseId,
                'student_id' => $studentId,
                'type' => $validated['type'],
                'title' => $validated['title'],
            ],
            [
                'score' => (float) $validated['score'],
                'weight' => (float) $validated['weight'],
                'recorded_by' => $recordedBy,
            ]
        );

        return null;
    }

    /**
     * @return array<int, array<int, string>>
     */
    protected function parseCsv(string $path): array
    {
        $handle = fopen($path, 'rb');
        if (! $handle) {
            return [];
        }

        $firstLine = fgets($handle) ?: '';
        rewind($handle);

        $delimiter = substr_count($firstLine, ';') > substr_count($firstLine, ',') ? ';' : ',';
        $rows = [];

        while (($row = fgetcsv($handle, 0, $delimiter)) !== false) {
            if (isset($row[0])) {
                // Bersihkan UTF-8 BOM jika ada
                $row[0] = preg_replace('/^\xEF\xBB\xBF/', '', (string) $row[0]);
            }
            $rows[] = array_map(fn ($v) => (string) $v, $row);
        }

        fclose($handle);

        return $rows;
    }

    /**
     * Pembacaan XLSX ringan menggunakan ZipArchive + SimpleXML.
     *
     * @return array<int, array<int, string>>
     */
    protected function parseXlsx(string $path): array
    {
        $zip = new ZipArchive();
        if ($zip->open($path) !== true) {
            return [];
        }

        $sharedStrings = [];
        $sharedXml = $zip->getFromName('xl/sharedStrings.xml');
        if ($sharedXml !== false) {
            $xml = @simplexml_load_string($sharedXml);
            if ($xml instanceof SimpleXMLElement) {
                foreach ($xml->si as $si) {
                    if (isset($si->t)) {
                        $sharedStrings[] = (string) $si->t;
                    } elseif (isset($si->r)) {
                        $text = '';
                        foreach ($si->r as $r) {
                            $text .= (string) ($r->t ?? '');
                        }
                        $sharedStrings[] = $text;
                    } else {
                        $sharedStrings[] = '';
                    }
                }
            }
        }

        $sheetXml = $zip->getFromName('xl/worksheets/sheet1.xml');
        $zip->close();

        if ($sheetXml === false) {
            return [];
        }

        $sheet = @simplexml_load_string($sheetXml);
        if (! $sheet instanceof SimpleXMLElement || ! isset($sheet->sheetData->row)) {
            return [];
        }

        $rows = [];
        foreach ($sheet->sheetData->row as $rowNode) {
            $currentRow = [];
            foreach ($rowNode->c as $cell) {
                $ref = (string) $cell['r'];
                $colIndex = $this->columnLettersToIndex(preg_replace('/\d+/', '', $ref));
                $type = (string) $cell['t'];

                if ($type === 's') {
                    $idx = (int) $cell->v;
                    $value = $sharedStrings[$idx] ?? '';
                } elseif ($type === 'inlineStr') {
                    $value = (string) ($cell->is->t ?? '');
                } else {
                    $value = (string) ($cell->v ?? '');
                }

                while (count($currentRow) < $colIndex) {
                    $currentRow[] = '';
                }
                $currentRow[$colIndex] = $value;
            }
            $rows[] = $currentRow;
        }

        return $rows;
    }

    protected function columnLettersToIndex(string $letters): int
    {
        $letters = strtoupper($letters);
        $index = 0;
        for ($i = 0; $i < strlen($letters); $i++) {
            $index = ($index * 26) + (ord($letters[$i]) - ord('A') + 1);
        }

        return max(0, $index - 1);
    }

    /**
     * @param  array<int, string>  $header
     * @param  array<int, string>  $row
     * @return array<string, string>
     */
    protected function mapRowWithHeader(array $header, array $row): array
    {
        $assoc = [];
        foreach ($header as $i => $key) {
            if ($key !== '') {
                $assoc[$key] = $row[$i] ?? '';
            }
        }

        return $assoc;
    }
}
