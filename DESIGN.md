# Technical Design Document (DESIGN)
## Sistem Deteksi Dini & Pemantauan Mahasiswa Wali (*Academic Early Warning System*)

| Atribut | Detail |
| :--- | :--- |
| **Referensi Dokumen** | `PRD.md` (v1.0) |
| **Framework & Runtime** | Laravel (versi terbaru, instalasi manual via `composer create-project laravel/laravel`) + PHP 8.3+ |
| **Frontend Stack** | Blade Templates, Tailwind CSS (Vite), Alpine.js (CDN/Vite untuk interaksi ringan), Chart.js (visualisasi grafik) |
| **Database** | MySQL 8.0+ |
| **Ekspor PDF** | `barryvdh/laravel-dompdf` |
| **Integrasi API Eksternal** | Google Gemini REST API (`Illuminate\Support\Facades\Http`) |

---

## 1. Arsitektur MVC & Struktur Proyek Laravel

Aplikasi menerapkan pola **MVC + Service Layer + FormRequest** agar *Controller* tetap ramping (*thin controllers*), validasi terpisah secara bersih, dan logika bisnis (kalkulasi risiko, impor CSV, serta pemanggilan Gemini API) dapat diuji secara terisolasi.

### 1.1 Struktur Direktori Terencana
```text
academic-early-warning-system/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── GuestController.php
│   │   │   ├── Auth/
│   │   │   │   └── AuthController.php
│   │   │   ├── ProfileController.php
│   │   │   ├── Admin/
│   │   │   │   ├── DashboardController.php
│   │   │   │   ├── UserController.php
│   │   │   │   ├── SemesterController.php
│   │   │   │   ├── CourseController.php
│   │   │   │   ├── AdvisorshipController.php
│   │   │   │   └── RiskThresholdController.php
│   │   │   ├── DosenWali/
│   │   │   │   ├── DashboardController.php
│   │   │   │   ├── AdviseeController.php
│   │   │   │   ├── ConsultationController.php
│   │   │   │   ├── GuidanceLogController.php
│   │   │   │   └── ReportController.php
│   │   │   ├── DosenPengampu/
│   │   │   │   ├── DashboardController.php
│   │   │   │   ├── AttendanceController.php
│   │   │   │   ├── AssessmentController.php
│   │   │   │   └── ImportController.php
│   │   │   └── Mahasiswa/
│   │   │       ├── DashboardController.php
│   │   │       ├── ConsultationController.php
│   │   │       └── ReportController.php
│   │   ├── Middleware/
│   │   │   └── EnsureUserHasRole.php
│   │   └── Requests/
│   │       ├── Auth/LoginRequest.php
│   │       ├── Admin/ (StoreUserRequest, UpdateUserRequest, StoreCourseRequest, ...)
│   │       ├── DosenPengampu/ (StoreAttendanceRequest, StoreAssessmentRequest, ImportAcademicRequest)
│   │       ├── DosenWali/ (UpdateConsultationRequest, StoreGuidanceLogRequest)
│   │       └── Mahasiswa/ (StoreConsultationRequest)
│   ├── Models/
│   │   ├── User.php
│   │   ├── Semester.php
│   │   ├── Course.php
│   │   ├── CourseEnrollment.php
│   │   ├── Advisorship.php
│   │   ├── RiskThreshold.php
│   │   ├── Attendance.php
│   │   ├── Assessment.php
│   │   ├── RiskAssessment.php
│   │   ├── Consultation.php
│   │   ├── GuidanceLog.php
│   │   └── EarlyWarning.php
│   └── Services/
│       ├── RiskCalculationService.php
│       ├── GeminiAdvisorService.php
│       └── AcademicImportService.php
├── bootstrap/
│   └── app.php                      # Registrasi alias middleware 'role'
├── database/
│   ├── migrations/                  # 12 tabel inti + tabel default Laravel
│   └── seeders/
│       ├── DatabaseSeeder.php
│       ├── UserSeeder.php
│       ├── SemesterSeeder.php
│       ├── RiskThresholdSeeder.php
│       ├── CourseSeeder.php
│       ├── AdvisorshipSeeder.php
│       └── AcademicDataSeeder.php
├── resources/
│   ├── css/app.css                  # Konfigurasi Tailwind CSS
│   ├── js/app.js                    # Vite entry + helper Chart/Alpine
│   └── views/
│       ├── layouts/ (guest.blade.php, app.blade.php, pdf.blade.php)
│       ├── components/ (stat-card, risk-badge, alert, modal, data-table, empty-state, form-input)
│       ├── partials/ (sidebar, topbar, pagination)
│       ├── guest/home.blade.php
│       ├── auth/login.blade.php
│       ├── profile/edit.blade.php
│       ├── admin/ (...)
│       ├── dosen-wali/ (...)
│       ├── dosen-pengampu/ (...)
│       ├── mahasiswa/ (...)
│       └── reports/ (guidance-summary-pdf.blade.php)
└── routes/
    └── web.php
```

---

## 2. Skema Database, Tipe Kolom Migration & Relasi Eloquent

### 2.1 Entity-Relationship Diagram (ERD)

```mermaid
erDiagram
    users ||--o{ courses : "teaches (lecturer_id)"
    users ||--o{ course_enrollments : "enrolls (student_id)"
    courses ||--o{ course_enrollments : "has"
    semesters ||--o{ courses : "contains"
    semesters ||--|| risk_thresholds : "configures"
    users ||--o{ advisorships : "advises (advisor_id)"
    users ||--o{ advisorships : "is advised (student_id)"
    semesters ||--o{ advisorships : "active in"
    courses ||--o{ attendances : "tracks"
    users ||--o{ attendances : "attends (student_id)"
    courses ||--o{ assessments : "grades"
    users ||--o{ assessments : "earns (student_id)"
    users ||--o{ risk_assessments : "evaluated (student_id)"
    semesters ||--o{ risk_assessments : "scoped to"
    advisorships ||--o{ consultations : "schedules"
    consultations ||--o| guidance_logs : "documented in"
    advisorships ||--o{ guidance_logs : "records"
    risk_assessments ||--o{ early_warnings : "triggers"
```

### 2.2 Spesifikasi Tabel & Kolom Migration

#### 1. `users`
| Kolom | Tipe Migration | Modifier / Index | Keterangan |
| :--- | :--- | :--- | :--- |
| `id` | `$table->id()` | PK | Auto-increment |
| `nim_nidn` | `$table->string('nim_nidn', 30)` | `unique()` | NIM Mahasiswa / NIDN Dosen / NIP Staf |
| `name` | `$table->string('name', 120)` | - | Nama lengkap beserta gelar |
| `email` | `$table->string('email', 120)` | `unique()` | Email institusi |
| `phone` | `$table->string('phone', 20)` | `nullable()` | Nomor kontak / WhatsApp |
| `password` | `$table->string('password')` | - | Bcrypt hashed |
| `role` | `$table->enum('role', ['admin_prodi', 'dosen_wali', 'dosen_pengampu', 'mahasiswa'])` | `index()` | Peran akses utama |
| `is_active` | `$table->boolean('is_active')` | `default(true)` | Status aktif akun |
| `remember_token` | `$table->rememberToken()` | `nullable()` | Token remember-me |
| `timestamps` | `$table->timestamps()` | - | `created_at`, `updated_at` |

#### 2. `semesters`
| Kolom | Tipe Migration | Modifier / Index | Keterangan |
| :--- | :--- | :--- | :--- |
| `id` | `$table->id()` | PK | - |
| `code` | `$table->string('code', 10)` | `unique()` | Contoh: `20261` |
| `name` | `$table->string('name', 100)` | - | Contoh: `Ganjil 2026/2027` |
| `start_date` | `$table->date('start_date')` | - | Awal perkuliahan |
| `end_date` | `$table->date('end_date')` | - | Akhir perkuliahan |
| `is_active` | `$table->boolean('is_active')` | `default(false)->index()` | Hanya 1 yang aktif |
| `timestamps` | `$table->timestamps()` | - | - |

#### 3. `courses` (Mata Kuliah)
| Kolom | Tipe Migration | Modifier / Index | Keterangan |
| :--- | :--- | :--- | :--- |
| `id` | `$table->id()` | PK | - |
| `code` | `$table->string('code', 15)` | `unique()` | Contoh: `IK201` |
| `name` | `$table->string('name', 150)` | - | Nama Mata Kuliah |
| `sks` | `$table->unsignedTinyInteger('sks')` | `default(3)` | Jumlah SKS (1–6) |
| `type` | `$table->enum('type', ['teori', 'praktikum', 'teori_praktikum'])` | `default('teori')` | Jenis mata kuliah |
| `semester_id` | `$table->foreignId('semester_id')` | `constrained()->cascadeOnDelete()` | FK ke `semesters` |
| `lecturer_id` | `$table->foreignId('lecturer_id')` | `constrained('users')->restrictOnDelete()` | FK ke `users` (`dosen_pengampu`) |
| `timestamps` | `$table->timestamps()` | - | - |

#### 4. `course_enrollments` (Peserta Mata Kuliah)
| Kolom | Tipe Migration | Modifier / Index | Keterangan |
| :--- | :--- | :--- | :--- |
| `id` | `$table->id()` | PK | - |
| `course_id` | `$table->foreignId('course_id')` | `constrained()->cascadeOnDelete()` | FK ke `courses` |
| `student_id` | `$table->foreignId('student_id')` | `constrained('users')->cascadeOnDelete()` | FK ke `users` (`mahasiswa`) |
| `timestamps` | `$table->timestamps()` | - | Unique index `(course_id, student_id)` |

#### 5. `advisorships` (Plotting Perwalian)
| Kolom | Tipe Migration | Modifier / Index | Keterangan |
| :--- | :--- | :--- | :--- |
| `id` | `$table->id()` | PK | - |
| `advisor_id` | `$table->foreignId('advisor_id')` | `constrained('users')->restrictOnDelete()` | FK ke `users` (`dosen_wali`) |
| `student_id` | `$table->foreignId('student_id')` | `constrained('users')->cascadeOnDelete()` | FK ke `users` (`mahasiswa`) |
| `semester_id` | `$table->foreignId('semester_id')` | `constrained()->cascadeOnDelete()` | FK ke `semesters` |
| `status` | `$table->enum('status', ['aktif', 'nonaktif'])` | `default('aktif')` | Unique `(student_id, semester_id)` |
| `timestamps` | `$table->timestamps()` | - | - |

#### 6. `risk_thresholds` (Pengaturan Ambang Batas Risiko)
| Kolom | Tipe Migration | Modifier / Index | Keterangan |
| :--- | :--- | :--- | :--- |
| `id` | `$table->id()` | PK | - |
| `semester_id` | `$table->foreignId('semester_id')` | `unique()->constrained()->cascadeOnDelete()` | 1 konfigurasi per semester |
| `min_attendance_safe` | `$table->decimal('min_attendance_safe', 5, 2)` | `default(80.00)` | Batas minimal hadir Aman (%) |
| `min_attendance_warning` | `$table->decimal('min_attendance_warning', 5, 2)` | `default(65.00)` | Di bawah ini = Kritis (%) |
| `min_score_safe` | `$table->decimal('min_score_safe', 5, 2)` | `default(70.00)` | Batas minimal nilai Aman |
| `min_score_warning` | `$table->decimal('min_score_warning', 5, 2)` | `default(55.00)` | Di bawah ini = Kritis |
| `attendance_weight` | `$table->unsignedTinyInteger('attendance_weight')` | `default(40)` | Bobot kehadiran (%) |
| `score_weight` | `$table->unsignedTinyInteger('score_weight')` | `default(60)` | Bobot nilai (%) |
| `updated_by` | `$table->foreignId('updated_by')` | `nullable()->constrained('users')->nullOnDelete()` | Terakhir diubah Admin |
| `timestamps` | `$table->timestamps()` | - | - |

#### 7. `attendances` (Data Presensi Perkuliahan)
| Kolom | Tipe Migration | Modifier / Index | Keterangan |
| :--- | :--- | :--- | :--- |
| `id` | `$table->id()` | PK | - |
| `course_id` | `$table->foreignId('course_id')` | `constrained()->cascadeOnDelete()` | FK ke `courses` |
| `student_id` | `$table->foreignId('student_id')` | `constrained('users')->cascadeOnDelete()` | FK ke `users` |
| `meeting_number` | `$table->unsignedTinyInteger('meeting_number')` | - | Pertemuan 1 s.d. 16 |
| `meeting_date` | `$table->date('meeting_date')` | - | Tanggal pertemuan |
| `status` | `$table->enum('status', ['hadir', 'izin', 'sakit', 'alpa'])` | `default('hadir')` | Status kehadiran |
| `notes` | `$table->string('notes', 255)` | `nullable()` | Keterangan opsional |
| `recorded_by` | `$table->foreignId('recorded_by')` | `nullable()->constrained('users')->nullOnDelete()` | Pencatat |
| `timestamps` | `$table->timestamps()` | - | Unique `(course_id, student_id, meeting_number)` |

#### 8. `assessments` (Data Nilai Berkala)
| Kolom | Tipe Migration | Modifier / Index | Keterangan |
| :--- | :--- | :--- | :--- |
| `id` | `$table->id()` | PK | - |
| `course_id` | `$table->foreignId('course_id')` | `constrained()->cascadeOnDelete()` | FK ke `courses` |
| `student_id` | `$table->foreignId('student_id')` | `constrained('users')->cascadeOnDelete()` | FK ke `users` |
| `type` | `$table->enum('type', ['kuis', 'praktikum', 'tugas', 'uts'])` | `index()` | Jenis evaluasi berkala |
| `title` | `$table->string('title', 100)` | - | Contoh: `Kuis 1`, `Lab Modul 3` |
| `score` | `$table->decimal('score', 5, 2)` | - | Rentang `0.00 - 100.00` |
| `weight` | `$table->decimal('weight', 5, 2)` | `default(10.00)` | Bobot komponen |
| `recorded_by` | `$table->foreignId('recorded_by')` | `nullable()->constrained('users')->nullOnDelete()` | Pencatat |
| `timestamps` | `$table->timestamps()` | - | Index `(course_id, student_id)` |

#### 9. `risk_assessments` (Status Risiko & Analisis Gemini AI)
| Kolom | Tipe Migration | Modifier / Index | Keterangan |
| :--- | :--- | :--- | :--- |
| `id` | `$table->id()` | PK | - |
| `student_id` | `$table->foreignId('student_id')` | `constrained('users')->cascadeOnDelete()` | FK ke `users` |
| `semester_id` | `$table->foreignId('semester_id')` | `constrained()->cascadeOnDelete()` | Unique `(student_id, semester_id)` |
| `attendance_rate` | `$table->decimal('attendance_rate', 5, 2)` | `default(100.00)` | Rata-rata % hadir lintas MK |
| `average_score` | `$table->decimal('average_score', 5, 2)` | `default(100.00)` | Rata-rata nilai berkala lintas MK |
| `risk_score` | `$table->decimal('risk_score', 5, 2)` | `default(0.00)` | Skor risiko `0` (aman) s.d. `100` (kritis) |
| `risk_level` | `$table->enum('risk_level', ['aman', 'perlu_perhatian', 'kritis'])` | `default('aman')->index()` | Klasifikasi otomatis |
| `ai_summary` | `$table->text('ai_summary')` | `nullable()` | Ringkasan pola dari Gemini API |
| `ai_recommendation` | `$table->text('ai_recommendation')` | `nullable()` | Strategi bimbingan dari Gemini API |
| `ai_generated_at` | `$table->timestamp('ai_generated_at')` | `nullable()` | Cache timestamp AI |
| `calculated_at` | `$table->timestamp('calculated_at')` | `nullable()` | Waktu kalkulasi terakhir |
| `timestamps` | `$table->timestamps()` | - | - |

#### 10. `consultations` (Pengajuan Konsultasi Mahasiswa)
| Kolom | Tipe Migration | Modifier / Index | Keterangan |
| :--- | :--- | :--- | :--- |
| `id` | `$table->id()` | PK | - |
| `advisorship_id` | `$table->foreignId('advisorship_id')` | `constrained()->cascadeOnDelete()` | FK ke `advisorships` |
| `student_id` | `$table->foreignId('student_id')` | `constrained('users')->cascadeOnDelete()` | FK ke `users` |
| `advisor_id` | `$table->foreignId('advisor_id')` | `constrained('users')->cascadeOnDelete()` | FK ke `users` |
| `requested_date` | `$table->date('requested_date')` | - | Tanggal usulan bimbingan |
| `requested_time` | `$table->time('requested_time')` | - | Jam usulan |
| `topic` | `$table->string('topic', 150)` | - | Topik konsultasi |
| `description` | `$table->text('description')` | - | Keluhan / detail masalah |
| `status` | `$table->enum('status', ['menunggu', 'disetujui', 'ditolak', 'selesai'])` | `default('menunggu')->index()` | Status pengajuan |
| `advisor_notes` | `$table->text('advisor_notes')` | `nullable()` | Catatan / alasan penolakan |
| `timestamps` | `$table->timestamps()` | - | - |

#### 11. `guidance_logs` (Logbook Riwayat Bimbingan)
| Kolom | Tipe Migration | Modifier / Index | Keterangan |
| :--- | :--- | :--- | :--- |
| `id` | `$table->id()` | PK | - |
| `advisorship_id` | `$table->foreignId('advisorship_id')` | `constrained()->cascadeOnDelete()` | FK ke `advisorships` |
| `consultation_id` | `$table->foreignId('consultation_id')` | `nullable()->constrained()->nullOnDelete()` | Opsional link ke pengajuan |
| `advisor_id` | `$table->foreignId('advisor_id')` | `constrained('users')->cascadeOnDelete()` | FK ke `users` (`dosen_wali`) |
| `student_id` | `$table->foreignId('student_id')` | `constrained('users')->cascadeOnDelete()` | FK ke `users` (`mahasiswa`) |
| `guidance_date` | `$table->date('guidance_date')` | `index()` | Tanggal pelaksanaan bimbingan |
| `problem_summary` | `$table->text('problem_summary')` | - | Ringkasan kendala akademik |
| `solution_notes` | `$table->text('solution_notes')` | - | Solusi & arahan dosen wali |
| `follow_up_plan` | `$table->text('follow_up_plan')` | `nullable()` | Rencana tindak lanjut |
| `risk_level_snapshot` | `$table->enum('risk_level_snapshot', ['aman', 'perlu_perhatian', 'kritis'])` | `default('aman')` | Snapshot status saat bimbingan |
| `timestamps` | `$table->timestamps()` | - | - |

#### 12. `early_warnings` (Notifikasi Peringatan Dini)
| Kolom | Tipe Migration | Modifier / Index | Keterangan |
| :--- | :--- | :--- | :--- |
| `id` | `$table->id()` | PK | - |
| `student_id` | `$table->foreignId('student_id')` | `constrained('users')->cascadeOnDelete()` | Mahasiswa terdampak |
| `advisor_id` | `$table->foreignId('advisor_id')` | `nullable()->constrained('users')->nullOnDelete()` | Dosen wali terkait |
| `risk_assessment_id` | `$table->foreignId('risk_assessment_id')` | `constrained()->cascadeOnDelete()` | Referensi hasil kalkulasi |
| `title` | `$table->string('title', 150)` | - | Judul peringatan |
| `message` | `$table->text('message')` | - | Rincian pemicu peringatan |
| `severity` | `$table->enum('severity', ['warning', 'critical'])` | `index()` | Tingkat urgensi |
| `is_read_by_advisor` | `$table->boolean('is_read_by_advisor')` | `default(false)` | Status baca dosen wali |
| `is_read_by_student` | `$table->boolean('is_read_by_student')` | `default(false)` | Status baca mahasiswa |
| `timestamps` | `$table->timestamps()` | - | - |

### 2.3 Ringkasan Relasi Eloquent Utama
- **`User`:**
  - `taughtCourses()` → `hasMany(Course::class, 'lecturer_id')`
  - `enrolledCourses()` → `belongsToMany(Course::class, 'course_enrollments', 'student_id', 'course_id')->withTimestamps()`
  - `adviseeRelations()` → `hasMany(Advisorship::class, 'advisor_id')`
  - `advisorship()` → `hasOne(Advisorship::class, 'student_id')->where('status', 'aktif')`
  - `attendances()` → `hasMany(Attendance::class, 'student_id')`
  - `assessments()` → `hasMany(Assessment::class, 'student_id')`
  - `riskAssessments()` → `hasMany(RiskAssessment::class, 'student_id')`
  - `consultationsAsStudent()` / `consultationsAsAdvisor()` → `hasMany(Consultation::class, ...)`
  - `guidanceLogsAsStudent()` / `guidanceLogsAsAdvisor()` → `hasMany(GuidanceLog::class, ...)`
- **`Course`:** `belongsTo(Semester::class)`, `belongsTo(User::class, 'lecturer_id')` (`lecturer`), `belongsToMany(User::class, 'course_enrollments', 'course_id', 'student_id')` (`students`), `hasMany(Attendance::class)`, `hasMany(Assessment::class)`.
- **`Advisorship`:** `belongsTo(User::class, 'advisor_id')` (`advisor`), `belongsTo(User::class, 'student_id')` (`student`), `belongsTo(Semester::class)`, `hasMany(Consultation::class)`, `hasMany(GuidanceLog::class)`.
- **`RiskAssessment`:** `belongsTo(User::class, 'student_id')`, `belongsTo(Semester::class)`, `hasMany(EarlyWarning::class)`.

---

## 3. Rencana Seeder Akun Demo & Simulasi Data

`DatabaseSeeder` akan memanggil seeder secara berurutan agar saat aplikasi dijalankan pertama kali, seluruh 4 peran, mata kuliah Ilmu Komputer, plotting perwalian, dan skenario **3 tingkat risiko** langsung siap didemonstrasikan.

### 3.1 Daftar Akun Demo (`UserSeeder`)
Semua akun demo menggunakan kata sandi default **`password123`** (di-hash via `Hash::make('password123')`).

| Role | Nama | NIM / NIDN | Email Login | Keterangan Skenario Demo |
| :--- | :--- | :--- | :--- | :--- |
| `admin_prodi` | Admin Prodi Ilkom UPI | `198501012015041001` | `admin@upi.edu` | Mengelola master data & threshold |
| `dosen_wali` | Dr. Jajang Kusnendar, M.T. | `0012047801` | `dosenwali1@upi.edu` | Membimbing 4 mahasiswa (beragam status) |
| `dosen_wali` | Rani Megasari, M.T. | `0021088502` | `dosenwali2@upi.edu` | Membimbing 2 mahasiswa |
| `dosen_pengampu` | Budi Laksono, M.Kom. | `0015058803` | `pengampu1@upi.edu` | Pengampu *Pemrograman Internet* & *Struktur Data* |
| `dosen_pengampu` | Salsa Nabila, M.Cs. | `0008119204` | `pengampu2@upi.edu` | Pengampu *Basis Data* & *Rekayasa Perangkat Lunak* |
| `mahasiswa` | Tuska Pratama | `2511362` | `tuska@upi.edu` | Bimbingan Dosen Wali 1 — Status **Aman** (Hadir 95%, Nilai 88) |
| `mahasiswa` | Aulia Rahma | `2511301` | `aulia@upi.edu` | Bimbingan Dosen Wali 1 — Status **Perlu Perhatian** (Hadir 75%, Nilai 64) |
| `mahasiswa` | Dimas Saputra | `2511302` | `dimas@upi.edu` | Bimbingan Dosen Wali 1 — Status **Kritis** (Hadir 50%, Nilai 46 + Early Warning aktif) |
| `mahasiswa` | Nanda Putri | `2511303` | `nanda@upi.edu` | Bimbingan Dosen Wali 1 — Status **Kritis** (Banyak alpa & nilai praktikum rendah) |
| `mahasiswa` | Fajar Nugraha | `2511304` | `fajar@upi.edu` | Bimbingan Dosen Wali 2 — Status **Aman** |
| `mahasiswa` | Citra Lestari | `2511305` | `citra@upi.edu` | Bimbingan Dosen Wali 2 — Status **Perlu Perhatian** |

### 3.2 Data Awal Pendukung
- **`SemesterSeeder`:** Membuat 2 semester (`20252` Genap 2025/2026 nonaktif, `20261` Ganjil 2026/2027 **aktif**).
- **`RiskThresholdSeeder`:** Mengisi threshold default untuk semester `20261` (`min_attendance_safe = 80`, `min_attendance_warning = 65`, `min_score_safe = 70`, `min_score_warning = 55`, bobot `40/60`).
- **`CourseSeeder`:** Membuat 4 MK Ilmu Komputer (`IK301 Pemrograman Internet`, `IK202 Struktur Data`, `IK204 Basis Data`, `IK305 Rekayasa Perangkat Lunak`) beserta `course_enrollments` seluruh 6 mahasiswa.
- **`AdvisorshipSeeder`:** Memetakan 4 mahasiswa ke `dosenwali1` dan 2 mahasiswa ke `dosenwali2`.
- **`AcademicDataSeeder`:** Mengisi data `attendances` (pertemuan 1–8), `assessments` (Kuis 1, Kuis 2, Praktikum 1, UTS), memanggil `RiskCalculationService` untuk men-generate `risk_assessments` + `early_warnings`, serta mengisi 2 contoh `consultations` dan 2 contoh `guidance_logs`.

---

## 4. Daftar Lengkap Route & Middleware

### 4.1 Konfigurasi Middleware (`bootstrap/app.php`)
- Alias `'role' => \App\Http\Middleware\EnsureUserHasRole::class`
- Cara kerja `EnsureUserHasRole::handle(Request $request, Closure $next, string ...$roles)`:
  - Memeriksa apakah user sudah login (`$request->user()`) dan `is_active === true`.
  - Memeriksa `in_array($request->user()->role, $roles, true)`. Jika tidak cocok, mengembalikan `abort(403, 'Anda tidak memiliki hak akses ke halaman ini.')`.

### 4.2 Tabel Routing (`routes/web.php`)

#### A. Guest & Autentikasi
| Method | URI | Route Name | Controller@Method | Middleware | Fungsi |
| :--- | :--- | :--- | :--- | :--- | :--- |
| `GET` | `/` | `guest.home` | `GuestController@index` | - | Halaman publik Guest + statistik agregat anonim |
| `GET` | `/login` | `login` | `AuthController@showLogin` | `guest` | Form login |
| `POST` | `/login` | `login.attempt` | `AuthController@login` | `guest` | Proses autentikasi + redirect per role |
| `POST` | `/logout` | `logout` | `AuthController@logout` | `auth` | Hapus sesi & redirect ke `/` |
| `GET` | `/profile` | `profile.edit` | `ProfileController@edit` | `auth` | Form profil & ubah password |
| `PUT` | `/profile` | `profile.update` | `ProfileController@update` | `auth` | Simpan pembaruan profil/password |

#### B. Admin Prodi (`/admin/*`, middleware: `['auth', 'role:admin_prodi']`)
| Method | URI | Route Name | Controller@Method | Fungsi |
| :--- | :--- | :--- | :--- | :--- |
| `GET` | `/admin/dashboard` | `admin.dashboard` | `Admin\DashboardController@index` | Statistik agregat prodi & grafik distribusi risiko |
| `RESOURCE` | `/admin/users` | `admin.users.*` | `Admin\UserController` | CRUD Data Pengguna (7 route standar) |
| `RESOURCE` | `/admin/semesters` | `admin.semesters.*` | `Admin\SemesterController` | CRUD Data Semester Akademik |
| `PATCH` | `/admin/semesters/{semester}/activate` | `admin.semesters.activate` | `Admin\SemesterController@activate` | Mengaktifkan 1 semester |
| `RESOURCE` | `/admin/courses` | `admin.courses.*` | `Admin\CourseController` | CRUD Mata Kuliah |
| `POST` | `/admin/courses/{course}/enrollments` | `admin.courses.enroll` | `Admin\CourseController@syncEnrollments` | Tambah/Sinkronisasi peserta MK |
| `RESOURCE` | `/admin/advisorships` | `admin.advisorships.*` | `Admin\AdvisorshipController` | CRUD Plotting Perwalian |
| `RESOURCE` | `/admin/thresholds` | `admin.thresholds.*` | `Admin\RiskThresholdController` | CRUD Pengaturan Ambang Batas Risiko |
| `POST` | `/admin/thresholds/{threshold}/recalculate` | `admin.thresholds.recalculate` | `Admin\RiskThresholdController@recalculate` | Hitung ulang risiko seluruh mahasiswa |

#### C. Dosen Pengampu (`/dosen-pengampu/*`, middleware: `['auth', 'role:dosen_pengampu']`)
| Method | URI | Route Name | Controller@Method | Fungsi |
| :--- | :--- | :--- | :--- | :--- |
| `GET` | `/dosen-pengampu/dashboard` | `pengampu.dashboard` | `DosenPengampu\DashboardController@index` | Ringkasan kelas diampu & progress input data |
| `RESOURCE` | `/dosen-pengampu/attendances` | `pengampu.attendances.*` | `DosenPengampu\AttendanceController` | CRUD Presensi Perkuliahan |
| `GET` | `/dosen-pengampu/courses/{course}/batch-attendance` | `pengampu.attendances.batch` | `DosenPengampu\AttendanceController@batchForm` | Form presensi 1 pertemuan sekelas sekaligus |
| `POST` | `/dosen-pengampu/courses/{course}/batch-attendance` | `pengampu.attendances.batch.store` | `DosenPengampu\AttendanceController@batchStore` | Simpan presensi batch + kalkulasi risiko |
| `RESOURCE` | `/dosen-pengampu/assessments` | `pengampu.assessments.*` | `DosenPengampu\AssessmentController` | CRUD Nilai Berkala (Kuis, Praktikum, Tugas, UTS) |
| `GET` | `/dosen-pengampu/import` | `pengampu.import.form` | `DosenPengampu\ImportController@showForm` | Form upload CSV/Excel |
| `POST` | `/dosen-pengampu/import` | `pengampu.import.process` | `DosenPengampu\ImportController@import` | Proses impor massal + sinkronisasi risiko |
| `GET` | `/dosen-pengampu/import/template/{type}` | `pengampu.import.template` | `DosenPengampu\ImportController@downloadTemplate` | Unduh template CSV presensi/nilai |

#### D. Dosen Wali (`/dosen-wali/*`, middleware: `['auth', 'role:dosen_wali']`)
| Method | URI | Route Name | Controller@Method | Fungsi |
| :--- | :--- | :--- | :--- | :--- |
| `GET` | `/dosen-wali/dashboard` | `wali.dashboard` | `DosenWali\DashboardController@index` | Dasbor performa wali, chart risiko & peringatan dini |
| `GET` | `/dosen-wali/advisees` | `wali.advisees.index` | `DosenWali\AdviseeController@index` | Daftar mahasiswa perwalian + filter risiko |
| `GET` | `/dosen-wali/advisees/{student}` | `wali.advisees.show` | `DosenWali\AdviseeController@show` | Detail presensi, grafik nilai, warning & AI advisor |
| `POST` | `/dosen-wali/advisees/{student}/ai-analyze` | `wali.advisees.ai` | `DosenWali\AdviseeController@analyzeWithAi` | Panggil Gemini API & simpan rekomendasi |
| `PATCH` | `/dosen-wali/warnings/{warning}/read` | `wali.warnings.read` | `DosenWali\DashboardController@markWarningRead` | Tandai notifikasi sudah dibaca |
| `GET` | `/dosen-wali/consultations` | `wali.consultations.index` | `DosenWali\ConsultationController@index` | Daftar pengajuan konsultasi mahasiswa |
| `PATCH` | `/dosen-wali/consultations/{consultation}` | `wali.consultations.update` | `DosenWali\ConsultationController@updateStatus` | Approve / Tolak / Selesaikan konsultasi |
| `RESOURCE` | `/dosen-wali/guidance-logs` | `wali.logs.*` | `DosenWali\GuidanceLogController` | CRUD Logbook Riwayat Bimbingan |
| `GET` | `/dosen-wali/reports/pdf` | `wali.reports.pdf` | `DosenWali\ReportController@exportPdf` | Cetak rekap perwalian & BKD ke PDF |

#### E. Mahasiswa (`/mahasiswa/*`, middleware: `['auth', 'role:mahasiswa']`)
| Method | URI | Route Name | Controller@Method | Fungsi |
| :--- | :--- | :--- | :--- | :--- |
| `GET` | `/mahasiswa/dashboard` | `mahasiswa.dashboard` | `Mahasiswa\DashboardController@index` | Evaluasi mandiri, grafik nilai/hadir & warning |
| `PATCH` | `/mahasiswa/warnings/{warning}/read` | `mahasiswa.warnings.read` | `Mahasiswa\DashboardController@markWarningRead` | Tandai peringatan dini pribadi sudah dibaca |
| `RESOURCE` | `/mahasiswa/consultations` | `mahasiswa.consultations.*` | `Mahasiswa\ConsultationController` | CRUD Pengajuan Jadwal Konsultasi (edit/hapus saat `menunggu`) |
| `GET` | `/mahasiswa/guidance-logs` | `mahasiswa.logs.index` | `Mahasiswa\DashboardController@guidanceLogs` | Lihat riwayat catatan bimbingan dari Dosen Wali |
| `GET` | `/mahasiswa/reports/pdf` | `mahasiswa.reports.pdf` | `Mahasiswa\ReportController@exportPdf` | Unduh PDF rekap evaluasi & bimbingan pribadi |

---

## 5. Spesifikasi Komponen UI Blade & Tailwind CSS

### 5.1 Identitas Visual & Palet Semantik
- **Tema Utama — "Rapor & Cap Registrasi":** Dunia visual buku rapor dan cap/stempel registrasi akademik. Latar `bg-paper-50` (krem hangat) dengan garis `rule`, teks `ink-900`, rel navigasi institusional `bg-navy-900`, dan kartu `card` (permukaan `paper-50`, garis pemetaan `rule`, sudut `rounded-lg`/`ledger`, bayangan `shadow-paper`).
- **Tipografi:** `Spectral` (serif) untuk judul via `font-display`, `Public Sans` untuk teks & UI, `Spline Sans Mono` untuk NIM/NIDN/kode MK, serta angka `tabular` agar kolom rapor rata.
- **Komponen utilitas (`resources/css/app.css`):** `card`/`card-body`, `btn` (`-primary`, `-outline`, `-ghost`, `-danger`, `-sm`), `field`/`field-label`, `tag`, `section-label`, `panel-title`, `display-title`, `metric-label`/`metric-figure`, `distinction`/`distinction-fill` (bar bukti kehadiran/nilai bergaris), `ledger-table`, `nav-link`/`nav-link-active`, `risk-tag`.
- **Signature — Cap Registrasi:** kelas `.stamp` (+ `.stamp--aman`, `.stamp--perlu_perhatian`, `.stamp--kritis`, `.stamp-lg`) dengan animasi `stamp-press` (patuh `prefers-reduced-motion`). Dipakai sebagai keputusan akhir status risiko, bukan pill generik.
- **Warna Semantik Status Risiko (dipetakan di `tailwind.config.js`):**
  - **Aman:** `moss` (hijau tenang) — `bg-moss-50 text-moss-700 ring-1 ring-moss-600/20`
  - **Perlu Perhatian:** `ochre` (kuning tua) — `bg-ochre-50 text-ochre-700 ring-1 ring-ochre-600/20`
  - **Kritis:** `seal` (merah cap/vermilion) — `bg-seal-50 text-seal-700 ring-1 ring-seal-600/20`
- **Pemetaan skala legacy:** utilitas lama `slate`/`indigo`/`emerald`/`amber`/`rose` dipetakan ulang ke palet baru sehingga halaman yang belum disentuh tetap konsisten dalam dunia visual yang sama.

### 5.2 Layout & Komponen Reusable (`resources/views/components/`)
1. **`layouts/guest.blade.php`:** Navbar publik (monogram Prodi Ilkom UPI), hero jenis *specimen record* tanpa gradient, kartu contoh status ber-cap, tabel prosedur, distribusi risiko (doughnut) & ambang batas ber-stempel, footer identitas tugas besar.
2. **`layouts/app.blade.php`:** Shell terautentikasi: rel navigasi navy (`partials/sidebar`) + topbar (chip semester aktif, notifikasi peringatan dini untuk Dosen Wali & Mahasiswa, dropdown profil/logout), serta area `@yield('content')`.
3. **`<x-stat-card>`:** Metrik bergaya baris rapor — label `metric-label`, angka `metric-figure` tabular, dan catatan; tanpa ikon-tile. Properti `title`, `value`, `subtitle`, `color`.
4. **`<x-risk-badge :level="$riskLevel" />`:** Badge/tag status risiko standar yang memetakan `'aman'`, `'perlu_perhatian'`, `'kritis'` ke label Indonesia dan warna semantik `moss`/`ochre`/`seal`.
5. **`<x-alert />`:** Flash message `success`/`error`/`warning` + ringkasan error validasi `$errors->any()`.
6. **`<x-data-table>`:** Tabel `ledger-table` responsif dengan header tegas, hover, dan slot paginasi Laravel (`links()`).
7. **`<x-modal>`:** Modal konfirmasi hapus/detail berbasis Alpine.js.
8. **`<x-empty-state>`:** Keadaan kosong informatif jika data/pencarian kosong + CTA.
9. **`<x-form-input>`, `<x-status-badge>`:** Field terstandardisasi (`field`/`field-label`) dan badge status entitas.

### 5.3 Perbedaan Halaman Antar Peran (Ketentuan Tugas Besar)
- **Halaman Guest (`/`):** Menampilkan profil AEWS Prodi Pendidikan Ilmu Komputer, penjelasan kategori risiko (*Aman / Perlu Perhatian / Kritis*), grafik donut distribusi kesehatan akademik prodi secara **anonim/agregat**, serta tombol menuju `/login`.
- **Halaman Admin Prodi:** Fokus pada *control center* master data, tabel CRUD, plotting perwalian, pengaturan slider/input threshold, dan grafik agregat potensi risiko prodi.
- **Halaman Dosen Pengampu:** Fokus pada kartu mata kuliah yang diampu, form *batch entry* presensi pertemuan 1–16, tabel nilai berkala, dan halaman khusus Impor CSV/Excel dengan *validation report*.
- **Halaman Dosen Wali:** Fokus pada *prioritized watchlist* mahasiswa perwalian (urut dari `Kritis`), grafik tren performa mahasiswa perwalian, kartu **Asisten Analisis Gemini AI**, persetujuan konsultasi, dan *logbook* bimbingan + tombol Cetak PDF.
- **Halaman Mahasiswa:** Fokus pada *self-monitoring* (progress bar kehadiran per MK, grafik nilai kuis/praktikum/UTS), banner peringatan dini personal, form ajukan konsultasi, dan arsip logbook bimbingan pribadi.

---

## 6. Spesifikasi Logika Inti (Service Layer)

### 6.1 `RiskCalculationService`
Bertanggung jawab menghitung ulang `risk_assessments` setiap kali ada perubahan pada `attendances`, `assessments`, atau `risk_thresholds`.
- **Rumus Perhitungan:**
  1. Ambil `RiskThreshold` untuk `semester_id` aktif (fallback ke nilai default `80/65`, `70/55`, bobot `40/60`).
  2. Hitung `attendance_rate`: `(jumlah hadir + 0.5 * (izin + sakit)) / total pertemuan tercatat di semua MK mahasiswa * 100`. *(Jika belum ada data presensi, default `100.00`).*
  3. Hitung `average_score`: rata-rata tertimbang atau rata-rata `score` dari tabel `assessments` lintas MK pada semester aktif. *(Jika belum ada nilai, default `100.00`).*
  4. Hitung `risk_score` (skala `0–100`, semakin tinggi semakin berisiko):
     - Defisit kehadiran = `max(0, 100 - attendance_rate)`
     - Defisit nilai = `max(0, 100 - average_score)`
     - `risk_score = ((attendance_weight / 100) * defisit_kehadiran) + ((score_weight / 100) * defisit_nilai)`
  5. **Klasifikasi `risk_level`:**
     - `kritis` jika `attendance_rate < min_attendance_warning` **ATAU** `average_score < min_score_warning`.
     - `perlu_perhatian` jika tidak kritis, namun `attendance_rate < min_attendance_safe` **ATAU** `average_score < min_score_safe`.
     - `aman` jika keduanya memenuhi batas aman (`>= min_attendance_safe` dan `>= min_score_safe`).
  6. **Pemicu Early Warning:** Jika `risk_level` berubah menjadi atau tetap `perlu_perhatian`/`kritis` (dan belum ada warning unread dengan severity sama dalam 24 jam terakhir), buat entri baru pada `early_warnings`.

### 6.2 `GeminiAdvisorService`
Mengonsumsi **Google Gemini API** melalui endpoint `https://generativelanguage.googleapis.com/v1beta/models/{model}:generateContent` menggunakan `GEMINI_API_KEY` dari `.env`.
- **Input yang dikirim ke API:** Ringkasan terstruktur per mata kuliah (nama MK, persentase hadir, nilai kuis/praktikum/UTS, status risiko). *Catatan privasi: tidak perlu mengirimkan email/nomor HP/password.*
- **Instruksi Prompt:** Meminta Gemini bertindak sebagai konselor akademik Prodi Ilmu Komputer dan mengembalikan JSON terstruktur berisi dua kunci:
  - `summary`: Ringkasan pola penurunan performa (2–3 kalimat).
  - `recommendations`: Daftar 3–4 langkah intervensi bimbingan konkret yang dapat dilakukan Dosen Wali dan Mahasiswa.
- **Fallback:** Jika `GEMINI_API_KEY` kosong atau HTTP request gagal/timeout, mengembalikan ringkasan berbasis aturan (*rule-based fallback*) agar fitur tetap berjalan mulus saat presentasi offline maupun online.

---

## 7. Checklist Implementasi Bertahap (Fase 1 – Fase 5)

> **Catatan:** Implementasi kode aplikasi baru akan dimulai setelah `PRD.md` dan `DESIGN.md` ini disetujui.

### Fase 1: Setup Proyek, Database & Eloquent Model
- [ ] Instalasi manual Laravel versi terbaru via Composer dan inisialisasi struktur proyek.
- [ ] Konfigurasi `.env` (koneksi MySQL `aews_promnet`, `APP_TIMEZONE=Asia/Jakarta`, `GEMINI_API_KEY`, `GEMINI_MODEL`).
- [ ] Instalasi & setup Tailwind CSS (Vite) serta `barryvdh/laravel-dompdf`.
- [ ] Pembuatan 12 file migration sesuai skema tabel di Bagian 2.2 dan menjalankan `php artisan migrate`.
- [ ] Pembuatan 12 Eloquent Model lengkap dengan `$fillable`, `casts()`, dan seluruh relasi.
- [ ] Pembuatan seluruh Seeder (`UserSeeder`, `SemesterSeeder`, `RiskThresholdSeeder`, `CourseSeeder`, `AdvisorshipSeeder`, `AcademicDataSeeder`) dan verifikasi `php artisan db:seed`.

### Fase 2: Autentikasi, Role Middleware, Layout Master & Halaman Guest
- [ ] Implementasi `AuthController` (Login via email atau NIM/NIDN, cek `is_active`, redirect berbasis role, Logout) dan `ProfileController`.
- [ ] Implementasi `EnsureUserHasRole` middleware dan registrasi alias `'role'` di `bootstrap/app.php`.
- [ ] Pembuatan `layouts/guest.blade.php`, `layouts/app.blade.php`, `partials/sidebar.blade.php`, `partials/topbar.blade.php`, dan komponen UI Blade (`stat-card`, `risk-badge`, `alert`, `data-table`, `modal`, `empty-state`).
- [ ] Pembuatan `GuestController` dan halaman publik `guest/home.blade.php` (dengan statistik agregat anonim dari database).

### Fase 3: Modul Admin Prodi & Modul Dosen Pengampu
- [ ] **Admin Prodi:** CRUD `UserController`, CRUD `SemesterController` (+ aktivasi semester), CRUD `CourseController` (+ sinkronisasi peserta MK), CRUD `AdvisorshipController`, dan CRUD `RiskThresholdController` (+ tombol hitung ulang).
- [ ] **Dosen Pengampu:** Dashboard kelas diampu, CRUD `AttendanceController` (+ form *batch input* pertemuan 1–16), CRUD `AssessmentController` (Kuis, Praktikum, Tugas, UTS).
- [ ] Implementasi `AcademicImportService` & `ImportController` (unduh template CSV, impor CSV/Excel presensi & nilai dengan laporan baris gagal).

### Fase 4: Mesin Risiko, Gemini API, Modul Dosen Wali & Modul Mahasiswa
- [ ] Implementasi `RiskCalculationService` dan pengaitannya ke setiap aksi create/update/delete/import presensi & nilai serta perubahan threshold.
- [ ] Implementasi `GeminiAdvisorService` lengkap dengan parsing JSON response, penyimpanan ke `risk_assessments`, dan *rule-based fallback*.
- [ ] **Dosen Wali:** Dashboard & grafik Chart.js, daftar mahasiswa perwalian + filter risiko, detail mahasiswa + tombol "Analisis Gemini AI", approval `ConsultationController`, CRUD `GuidanceLogController`, serta `ReportController@exportPdf`.
- [ ] **Mahasiswa:** Dashboard evaluasi mandiri + grafik, badge & aksi baca `early_warnings`, CRUD `ConsultationController` (ajukan/ubah/batalkan), halaman baca logbook bimbingan + unduh PDF.

### Fase 5: Polishing UI/UX, Keamanan & Pengujian End-to-End
- [ ] Audit responsivitas tampilan Tailwind CSS pada ukuran desktop dan mobile di semua 5 peran (`Guest`, `Admin`, `Dosen Wali`, `Dosen Pengampu`, `Mahasiswa`).
- [ ] Audit keamanan: uji akses lintas role (harus `403`), uji manipulasi ID mahasiswa/MK oleh user yang tidak berhak (*IDOR check*), dan validasi input FormRequest.
- [ ] Penulisan & eksekusi PHPUnit/Pest Feature Tests (minimal mencakup login/role redirect, 36 fungsi CRUD utama, kalkulasi risiko, dan alur konsultasi-logbook).
- [ ] Verifikasi `php artisan migrate:fresh --seed` bersih tanpa error dan uji coba skenario demo presentasi Tugas Besar.