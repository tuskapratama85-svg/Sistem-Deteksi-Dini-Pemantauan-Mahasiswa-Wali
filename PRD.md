# Product Requirements Document (PRD)
## Sistem Deteksi Dini & Pemantauan Mahasiswa Wali (*Academic Early Warning System*)

| Atribut | Detail |
| :--- | :--- |
| **Nama Aplikasi** | Sistem Deteksi Dini & Pemantauan Mahasiswa Wali (*Academic Early Warning System* / AEWS) |
| **Konteks** | Tugas Besar Mata Kuliah Pemrograman Internet (Promnet) |
| **Institusi Target** | Program Studi Pendidikan Ilmu Komputer, FPMIPA, Universitas Pendidikan Indonesia (UPI) |
| **Penyusun** | Tuska Pratama (NIM 2511362 — Kelas 3C) |
| **Stack Teknologi** | Laravel (versi terbaru, instalasi manual), Blade Templating, Tailwind CSS, MySQL |
| **Integrasi Eksternal** | Google Gemini API (Analisis Pola Penurunan Performa & Rekomendasi Strategi Bimbingan) |
| **Status Dokumen** | Draft v1.0 — Menunggu Persetujuan sebelum Implementasi Kode |

---

## 1. Ringkasan Proyek

### 1.1 Latar Belakang
Pemantauan akademik mahasiswa oleh Dosen Wali (Pembimbing Akademik) di Program Studi Pendidikan Ilmu Komputer FPMIPA UPI saat ini masih cenderung bersifat manual dan reaktif, misalnya baru dilakukan pada momen terjadwal seperti pengisian KRS. Sementara itu, data presensi perkuliahan, nilai kuis mingguan, nilai praktikum, dan capaian UTS masih tersebar di masing-masing Dosen Pengampu mata kuliah.

Berdasarkan hasil wawancara lapangan dengan **Pak Jajang Kusnendar** (Dosen Program Studi Pendidikan Ilmu Komputer) pada **26 November 2026**, meskipun beberapa layanan administrasi sudah mulai terkomputerisasi, masih terdapat data akademik dan administrasi yang tersebar sehingga menyulitkan saat dibutuhkan secara cepat—termasuk untuk keperluan **pemantauan perwalian**, **akreditasi prodi**, serta bukti **Beban Kerja Dosen (BKD)**. Keterlambatan dalam mendeteksi penurunan kehadiran maupun nilai mengakibatkan intervensi bimbingan sering kali terlambat dilakukan hingga nilai akhir semester keluar, yang berisiko memicu keterlambatan studi hingga putus kuliah (*drop out*).

### 1.2 Solusi yang Diusulkan
**Academic Early Warning System (AEWS)** adalah aplikasi web berbasis Laravel yang mengintegrasikan data presensi dan nilai berkala mahasiswa dari seluruh Dosen Pengampu ke dalam satu dasbor terpusat. Sistem ini menghitung skor dan status risiko akademik secara otomatis (**Aman**, **Perlu Perhatian**, **Kritis**) berdasarkan aturan ambang batas (*threshold*) yang ditetapkan Admin Prodi, mengirimkan peringatan dini (*early warning*) kepada Dosen Wali dan Mahasiswa, memfasilitasi pengajuan konsultasi serta pencatatan *logbook* bimbingan, menghasilkan laporan siap cetak (PDF/CSV), serta menyediakan asisten analisis berbasis **Gemini API** untuk membantu Dosen Wali merumuskan strategi bimbingan.

### 1.3 Tujuan Produk & Metrik Keberhasilan
1. **Deteksi Dini Berbasis Data:** Mengklasifikasikan status risiko seluruh mahasiswa aktif secara otomatis segera setelah data presensi atau nilai berkala diperbarui.
2. **Sentralisasi & Efisiensi Perwalian:** Mengurangi waktu rekapitulasi manual mahasiswa bermasalah dan mempermudah dokumentasi *logbook* bimbingan untuk bukti BKD dan akreditasi.
3. **Kepatuhan Ketentuan Tugas Besar Pemrograman Internet:**
   - Memiliki **minimal 20 fungsi pengelolaan data** (Tambah, Lihat, Ubah, Hapus pada berbagai entitas — sistem ini merencanakan **32+ fungsi CRUD**).
   - Memiliki fitur **autentikasi/login** yang aman.
   - Memiliki **4 peran pengguna terautentikasi** (`Admin Prodi`, `Dosen Wali`, `Dosen Pengampu`, `Mahasiswa`) serta **halaman `Guest` publik** dengan tampilan dan konten yang berbeda untuk setiap peran.
   - Antarmuka rapi, responsif, dan nyaman digunakan dengan **Tailwind CSS**.
   - Terintegrasi langsung dengan proses bisnis **Program Studi Pendidikan Ilmu Komputer**.
   - Mengonsumsi **API eksternal** (**Google Gemini API**) sebagai nilai tambah sistem.

### 1.4 Ruang Lingkup (Scope)
**In-Scope (Dikerjakan):**
- Halaman `Guest` publik (informasi sistem, panduan ambang batas umum, statistik agregat anonim prodi, dan tautan login).
- Sistem autentikasi berbasis sesi Laravel (Login, Logout, Ganti Password/Profil).
- Manajemen data master oleh `Admin Prodi` (Pengguna, Semester, Mata Kuliah, Peserta Kelas/KRS, Plotting Perwalian, Pengaturan Threshold).
- Pengelolaan presensi pertemuan (1–16) dan nilai berkala (Kuis, Praktikum, Tugas, UTS) oleh `Dosen Pengampu`, termasuk fitur impor massal CSV/Excel.
- Mesin kalkulasi risiko otomatis + pemicu notifikasi peringatan dini dalam aplikasi (*in-app early warning*).
- Analisis pola penurunan performa dan rekomendasi bimbingan oleh **Gemini API** untuk `Dosen Wali`.
- Pengajuan jadwal konsultasi oleh `Mahasiswa`, approval oleh `Dosen Wali`, dan pencatatan *logbook* riwayat bimbingan.
- Ekspor laporan rekap perwalian/riwayat bimbingan ke format PDF (untuk BKD/akreditasi dan arsip mahasiswa) serta CSV.

**Out-of-Scope (Tidak Dikerjakan pada Versi Ini):**
- Integrasi langsung *single sign-on* (SSO) dengan sistem informasi akademik pusat (SIAKAD/SPOT UPI) melalui API internal kampus (digantikan dengan fitur impor CSV/Excel).
- Pengiriman pesan WhatsApp berbayar via gateway pihak ketiga (fokus notifikasi adalah *in-app early warning dashboard* & badge notifikasi).
- Aplikasi mobile native (Android/iOS); akses mobile ditangani melalui desain web responsif Tailwind CSS.

---

## 2. Profil Pengguna & Matriks Hak Akses (RBAC)

### 2.1 Daftar Peran (Roles)
| Role | Kode Role | Deskripsi Pengguna |
| :--- | :--- | :--- |
| **Guest** | `guest` (non-login) | Pengunjung publik yang mengakses halaman depan untuk melihat profil sistem AEWS Prodi Ilmu Komputer, ringkasan statistik agregat anonim, serta form/tautan login. |
| **Admin Prodi** | `admin_prodi` | Ketua Program Studi (Kaprodi) atau staf administrasi akademik prodi yang mengelola data master, plotting perwalian, aturan *threshold*, dan memantau statistik agregat prodi. |
| **Dosen Wali** | `dosen_wali` | Dosen Pembimbing Akademik (PA) yang memantau performa mahasiswa perwaliannya, meninjau peringatan dini & rekomendasi Gemini AI, menyetujui konsultasi, dan mengisi *logbook* bimbingan. |
| **Dosen Pengampu** | `dosen_pengampu` | Dosen pengajar mata kuliah teori/praktikum yang menginput atau mengimpor data presensi pertemuan dan nilai berkala mahasiswa pada kelas yang diampunya. |
| **Mahasiswa** | `mahasiswa` | Mahasiswa aktif Prodi Pendidikan Ilmu Komputer yang memantau evaluasi kehadiran/nilai pribadinya lintas mata kuliah, menerima peringatan dini, dan mengajukan jadwal konsultasi ke Dosen Wali. |

### 2.2 Matriks Hak Akses per Role & Pemetaan Fungsi Pengelolaan Data
> **Catatan Ketentuan Tugas Besar:** Sistem wajib memiliki minimal 20 fungsi pengelolaan data (Tambah/Create, Lihat/Read, Ubah/Update, Hapus/Delete). Tabel di bawah merinci **9 modul data utama** yang menghasilkan **lebih dari 28 fungsi CRUD langsung**, di luar fitur analitik, impor/ekspor, dan AI.

| No | Modul / Jenis Data | Guest | Admin Prodi | Dosen Wali | Dosen Pengampu | Mahasiswa | Total Fungsi CRUD |
| :---: | :--- | :---: | :---: | :---: | :---: | :---: | :---: |
| 1 | **Halaman Publik & Statistik Agregat Anonim** | Read | Read | Read | Read | Read | - (Halaman Role/Guest) |
| 2 | **Data Pengguna (`Users`)** | - | **C, R, U, D** | R (profil wali) | R (profil mhs MK) | R (profil sendiri) | 4 |
| 3 | **Data Semester Akademik** | - | **C, R, U, D** | R | R | R | 4 |
| 4 | **Data Mata Kuliah & Peserta Kelas (`Courses` & `Enrollments`)** | - | **C, R, U, D** | R | R (MK diampu) | R (MK diambil) | 4 |
| 5 | **Data Plotting Perwalian (`Advisorships`)** | - | **C, R, U, D** | R (mhs bimbingan) | - | R (dosen walinya) | 4 |
| 6 | **Pengaturan Ambang Batas Risiko (`Risk Thresholds`)** | R (info umum) | **C, R, U, D** | R | R | R | 4 |
| 7 | **Data Presensi Perkuliahan (`Attendances`)** | - | R | R (mhs bimbingan) | **C, R, U, D** + Import | R (milik sendiri) | 4 |
| 8 | **Data Nilai Berkala (`Assessments`)** | - | R | R (mhs bimbingan) | **C, R, U, D** + Import | R (milik sendiri) | 4 |
| 9 | **Pengajuan Konsultasi (`Consultations`)** | - | R | R, **U** (Approve/Reject) | - | **C, R, U, D** (batalkan) | 4 |
| 10 | **Riwayat Bimbingan / Logbook (`Guidance Logs`)** | - | R + Export | **C, R, U, D** + Export | - | R (milik sendiri) + Export | 4 |
| 11 | **Status Risiko & Rekomendasi Gemini AI (`Risk Assessments`)** | - | R (agregat) | R + **Trigger AI** | - | R (skor sendiri) | - (Sistem & AI) |
| 12 | **Notifikasi Peringatan Dini (`Early Warnings`)** | - | R | R, **Mark Read** | - | R, **Mark Read** | - (Sistem) |

**Keterangan Singkatan:** `C` = Create (Tambah), `R` = Read (Lihat/Daftar/Detail), `U` = Update (Ubah), `D` = Delete (Hapus).  
**Total Fungsi Pengelolaan Data (CRUD murni):** 9 entitas × 4 operasi (C, R, U, D) = **36 fungsi pengelolaan data** (melampaui batas minimal 20 fungsi).

---

## 3. User Stories & Spesifikasi Validasi Input

### Epic 1: Guest & Autentikasi
#### US-01: Mengakses Halaman Publik (Guest)
- **Sebagai** Pengunjung (`Guest`), **saya ingin** melihat informasi ringkas mengenai fungsi AEWS Prodi Pendidikan Ilmu Komputer dan statistik kesehatan akademik secara anonim, **sehingga** saya memahami manfaat sistem sebelum masuk ke akun saya.
- **Acceptance Criteria:**
  - Halaman utama `/` dapat diakses tanpa login dan menampilkan deskripsi sistem, alur deteksi dini, grafik distribusi status risiko agregat prodi (tanpa menampilkan nama/NIM mahasiswa), serta tombol menuju halaman login.
  - Jika pengguna sudah login dan membuka `/`, tersedia tombol "Buka Dasbor Saya" sesuai role masing-masing.

#### US-02: Login & Redirect Berbasis Role
- **Sebagai** Pengguna Terdaftar (`Admin Prodi`, `Dosen Wali`, `Dosen Pengampu`, `Mahasiswa`), **saya ingin** masuk ke sistem menggunakan email/NIM/NIDN dan kata sandi, **sehingga** saya diarahkan ke dasbor khusus sesuai peran saya.
- **Acceptance Criteria:**
  - Pengguna dapat login menggunakan `email` atau `nim_nidn` dan `password`.
  - Pengguna yang `is_active = false` ditolak dengan pesan akun dinonaktifkan.
  - Setelah login berhasil, sistem melakukan *redirect* ke `/admin/dashboard`, `/dosen-wali/dashboard`, `/dosen-pengampu/dashboard`, atau `/mahasiswa/dashboard`.
- **Validasi Input:**
  - `login` (Email atau NIM/NIDN): `required|string|max:100`
  - `password`: `required|string|min:6`

---

### Epic 2: Manajemen Master Data & Threshold (`Admin Prodi`)
#### US-03: Kelola Data Pengguna (CRUD Users)
- **Sebagai** `Admin Prodi`, **saya ingin** menambah, melihat, mengubah, dan menghapus akun Dosen Wali, Dosen Pengampu, dan Mahasiswa, **sehingga** seluruh civitas prodi dapat menggunakan sistem dengan peran yang tepat.
- **Acceptance Criteria:**
  - Admin dapat memfilter daftar pengguna berdasarkan `role` dan mencari berdasarkan `name`, `email`, atau `nim_nidn`.
  - Admin tidak dapat menghapus akunnya sendiri yang sedang login.
  - Password saat edit bersifat opsional (hanya diperbarui jika diisi).
- **Validasi Input:**
  - `nim_nidn`: `required|string|max:30|unique:users,nim_nidn,{id}`
  - `name`: `required|string|max:120`
  - `email`: `required|email:rfc|max:120|unique:users,email,{id}`
  - `phone`: `nullable|string|regex:/^[0-9+\-\s]{10,20}$/`
  - `role`: `required|in:admin_prodi,dosen_wali,dosen_pengampu,mahasiswa`
  - `password`: `required|string|min:8|confirmed` (saat create); `nullable|string|min:8|confirmed` (saat update)
  - `is_active`: `required|boolean`

#### US-04: Kelola Semester, Mata Kuliah & Peserta Kelas
- **Sebagai** `Admin Prodi`, **saya ingin** mengelola data semester aktif, daftar mata kuliah, dosen pengampunya, serta mahasiswa peserta mata kuliah, **sehingga** Dosen Pengampu hanya melihat kelas dan mahasiswa yang menjadi tanggung jawabnya.
- **Acceptance Criteria:**
  - Hanya boleh ada satu semester berstatus aktif (`is_active = true`) pada satu waktu (mengaktifkan satu semester otomatis menonaktifkan yang lain dalam transaksi database).
  - Admin dapat mendaftarkan mahasiswa secara individual atau massal (*multi-select*) ke dalam mata kuliah.
- **Validasi Input (Semester):**
  - `code`: `required|string|max:10|unique:semesters,code,{id}` (contoh: `20261`)
  - `name`: `required|string|max:100` (contoh: `Ganjil 2026/2027`)
  - `start_date`: `required|date`
  - `end_date`: `required|date|after:start_date`
- **Validasi Input (Mata Kuliah):**
  - `code`: `required|string|max:15|unique:courses,code,{id}` (contoh: `IK201`)
  - `name`: `required|string|max:150`
  - `sks`: `required|integer|min:1|max:6`
  - `semester_id`: `required|exists:semesters,id`
  - `lecturer_id`: `required|exists:users,id` (harus user dengan role `dosen_pengampu`)
  - `type`: `required|in:teori,praktikum,teori_praktikum`

#### US-05: Kelola Plotting Perwalian (`Advisorships`)
- **Sebagai** `Admin Prodi`, **saya ingin** memetakan setiap mahasiswa aktif ke seorang Dosen Wali pada semester aktif, **sehingga** setiap Dosen Wali memiliki daftar mahasiswa perwalian yang jelas.
- **Acceptance Criteria:**
  - Satu mahasiswa hanya boleh memiliki satu plotting perwalian aktif pada semester yang sama.
  - Admin dapat mengubah Dosen Wali apabila terjadi pergantian pembimbing.
- **Validasi Input:**
  - `advisor_id`: `required|exists:users,id` (role harus `dosen_wali`)
  - `student_id`: `required|exists:users,id` (role harus `mahasiswa`, unik per `semester_id` untuk status `aktif`)
  - `semester_id`: `required|exists:semesters,id`
  - `status`: `required|in:aktif,nonaktif`

#### US-06: Kelola Pengaturan Ambang Batas Risiko (`Risk Thresholds`)
- **Sebagai** `Admin Prodi`, **saya ingin** menentukan dan memperbarui batas persentase kehadiran, batas nilai berkala, dan bobot indikator, **sehingga** klasifikasi risiko (`Aman`, `Perlu Perhatian`, `Kritis`) sesuai standar kebijakan Prodi Ilmu Komputer.
- **Acceptance Criteria:**
  - Perubahan threshold akan memicu opsi/aksi hitung ulang status risiko mahasiswa pada semester terkait.
  - Nilai batas aman harus lebih besar daripada batas peringatan (*warning*).
- **Validasi Input:**
  - `semester_id`: `required|exists:semesters,id|unique:risk_thresholds,semester_id,{id}`
  - `min_attendance_safe`: `required|numeric|min:50|max:100` (default `80`)
  - `min_attendance_warning`: `required|numeric|min:10|lt:min_attendance_safe` (default `65`)
  - `min_score_safe`: `required|numeric|min:40|max:100` (default `70`)
  - `min_score_warning`: `required|numeric|min:10|lt:min_score_safe` (default `55`)
  - `attendance_weight`: `required|integer|min:10|max:90` (default `40`)
  - `score_weight`: `required|integer|min:10|max:90` (default `60`, dengan aturan validasi kustom `attendance_weight + score_weight === 100`)

---

### Epic 3: Pengelolaan Data Akademik Berkala (`Dosen Pengampu`)
#### US-07: Kelola Data Presensi Perkuliahan (CRUD & Input Massal)
- **Sebagai** `Dosen Pengampu`, **saya ingin** mencatat, melihat, mengubah, dan menghapus presensi pertemuan ke-1 s.d. ke-16 mahasiswa pada mata kuliah yang saya ampu, **sehingga** persentase kehadiran mahasiswa selalu mutakhir.
- **Acceptance Criteria:**
  - Dosen Pengampu hanya bisa mengakses mata kuliah yang diampu oleh dirinya (`lecturer_id = auth()->id()`).
  - Mendukung input satu pertemuan untuk seluruh peserta kelas sekaligus (*batch form*) maupun edit/hapus per entri.
  - Setiap perubahan presensi otomatis memicu kalkulasi ulang status risiko mahasiswa terkait.
- **Validasi Input:**
  - `course_id`: `required|exists:courses,id`
  - `student_id`: `required|exists:users,id` (harus terdaftar di `course_enrollments` untuk `course_id` tersebut)
  - `meeting_number`: `required|integer|min:1|max:16` (unik kombinasi `course_id + student_id + meeting_number`)
  - `meeting_date`: `required|date`
  - `status`: `required|in:hadir,izin,sakit,alpa`
  - `notes`: `nullable|string|max:255`

#### US-08: Kelola Data Nilai Berkala (CRUD Assessments)
- **Sebagai** `Dosen Pengampu`, **saya ingin** menambah, melihat, mengubah, dan menghapus nilai kuis mingguan, nilai praktikum lab, tugas, dan UTS mahasiswa, **sehingga** tren penurunan nilai dapat terdeteksi sebelum UAS.
- **Acceptance Criteria:**
  - Setiap perubahan nilai otomatis memperbarui skor rata-rata dan status risiko mahasiswa pada tabel `risk_assessments`.
- **Validasi Input:**
  - `course_id`: `required|exists:courses,id`
  - `student_id`: `required|exists:users,id`
  - `type`: `required|in:kuis,praktikum,tugas,uts`
  - `title`: `required|string|max:100` (contoh: `Kuis 3 - Struktur Data`)
  - `score`: `required|numeric|min:0|max:100`
  - `weight`: `required|numeric|min:1|max:100`

#### US-09: Impor & Sinkronisasi Data Presensi/Nilai via CSV/Excel
- **Sebagai** `Dosen Pengampu` (atau `Admin Prodi`), **saya ingin** mengunggah file CSV/Excel sesuai template yang disediakan, **sehingga** perekapan data puluhan mahasiswa per pertemuan atau per kuis dapat dilakukan dalam hitungan detik.
- **Acceptance Criteria:**
  - Tersedia tombol unduh template CSV untuk presensi dan nilai berkala.
  - Baris yang tidak valid (NIM tidak ditemukan / status salah / nilai di luar `0–100`) dilewati dan dilaporkan rincian nomor baris error-nya tanpa menggagalkan seluruh file atau dengan ringkasan hasil impor.
  - Setelah impor selesai, sistem otomatis menyinkronkan ulang status risiko semua mahasiswa yang terdampak.
- **Validasi Input:**
  - `import_type`: `required|in:attendance,assessment`
  - `course_id`: `required|exists:courses,id`
  - `file`: `required|file|mimes:csv,txt,xlsx|max:5120` (maksimal 5 MB)

---

### Epic 4: Pemantauan, Deteksi Dini, AI & Bimbingan (`Dosen Wali`)
#### US-10: Dasbor Pemantauan & Klasifikasi Risiko Mahasiswa Perwalian
- **Sebagai** `Dosen Wali`, **saya ingin** melihat dasbor berisi ringkasan jumlah mahasiswa `Aman`, `Perlu Perhatian`, dan `Kritis`, grafik tren performa, serta daftar mahasiswa wali saya yang diurutkan dari risiko tertinggi, **sehingga** saya langsung tahu siapa yang paling membutuhkan bimbingan.
- **Acceptance Criteria:**
  - Dosen Wali hanya dapat melihat data mahasiswa yang terhubung dengannya di tabel `advisorships`.
  - Terdapat filter berdasarkan status risiko (`semua`, `kritis`, `perlu_perhatian`, `aman`) dan pencarian nama/NIM.
  - Klik pada seorang mahasiswa membuka halaman detail berisi rincian kehadiran per MK, grafik perkembangan nilai, dan peringatan dini aktif.

#### US-11: Analisis & Rekomendasi Strategi Bimbingan via Gemini AI
- **Sebagai** `Dosen Wali`, **saya ingin** meminta asisten AI (Gemini API) menganalisis pola penurunan performa seorang mahasiswa bimbingan dan menyarankan strategi bimbingan, **sehingga** sesi konsultasi lebih terarah dan berbasis data.
- **Acceptance Criteria:**
  - Tombol **"Analisis dengan Gemini AI"** pada halaman detail mahasiswa mengirimkan ringkasan metrik akademik anonim/terstruktur (daftar MK, % hadir, tren nilai kuis/praktikum/UTS, status risiko) ke Gemini API.
  - Hasil analisis (ringkasan pola masalah + 3–5 poin rekomendasi langkah bimbingan) disimpan ke `risk_assessments` (`ai_summary`, `ai_recommendation`, `ai_generated_at`) agar tidak memanggil API berulang-ulang tanpa permintaan regenerasi.
  - Jika API Gemini gagal/timeout atau API key belum dikonfigurasi, sistem menampilkan pesan informatif yang ramah serta saran rule-based fallback tanpa error 500.

#### US-12: Persetujuan Jadwal Konsultasi & Pencatatan Logbook Bimbingan
- **Sebagai** `Dosen Wali`, **saya ingin** menyetujui/menolak pengajuan konsultasi mahasiswa dan mencatat riwayat hasil bimbingan ke dalam *logbook*, **sehingga** seluruh tindak lanjut terdokumentasi rapi dan dapat diekspor ke PDF untuk keperluan BKD/akreditasi.
- **Acceptance Criteria:**
  - Dosen Wali dapat mengubah status konsultasi dari `menunggu` menjadi `disetujui` atau `ditolak` (wajib mengisi catatan alasan jika ditolak), atau `selesai` setelah bimbingan berlangsung.
  - Dosen Wali dapat melakukan CRUD penuh atas entri *logbook* (`guidance_logs`) miliknya, baik yang berasal dari pengajuan konsultasi maupun inisiatif bimbingan langsung (jemput bola).
  - Tersedia tombol **Cetak Laporan Bimbingan (PDF)** per semester atau per mahasiswa.
- **Validasi Input (Update Konsultasi):**
  - `status`: `required|in:disetujui,ditolak,selesai`
  - `advisor_notes`: `required_if:status,ditolak|nullable|string|max:500`
- **Validasi Input (Logbook Bimbingan):**
  - `student_id`: `required|exists:users,id` (harus mahasiswa bimbingan aktif)
  - `consultation_id`: `nullable|exists:consultations,id`
  - `guidance_date`: `required|date`
  - `problem_summary`: `required|string|min:10|max:1000`
  - `solution_notes`: `required|string|min:10|max:2000`
  - `follow_up_plan`: `nullable|string|max:1000`

---

### Epic 5: Evaluasi Mandiri & Konsultasi (`Mahasiswa`)
#### US-13: Dasbor Evaluasi Mandiri & Peringatan Dini Personal
- **Sebagai** `Mahasiswa`, **saya ingin** melihat rekap kehadiran dan nilai berkala saya di semua mata kuliah beserta status risiko saya saat ini, **sehingga** saya menyadari lebih awal jika performa saya mulai menurun.
- **Acceptance Criteria:**
  - Mahasiswa hanya bisa melihat data miliknya sendiri (`student_id = auth()->id()`).
  - Menampilkan kartu peringatan dini jika status risikonya `Perlu Perhatian` atau `Kritis`, lengkap dengan informasi mata kuliah mana yang menarik turun skornya, serta tombol **"Tandai Sudah Dibaca"**.
  - Mahasiswa dapat mengunduh rekap riwayat bimbingan pribadinya dalam format PDF.

#### US-14: Mengajukan, Mengubah, dan Membatalkan Jadwal Konsultasi
- **Sebagai** `Mahasiswa`, **saya ingin** mengajukan jadwal konsultasi bimbingan kepada Dosen Wali saya, mengubahnya jika belum diproses, atau membatalkannya jika berhalangan, **sehingga** komunikasi bimbingan berjalan terstruktur.
- **Acceptance Criteria:**
  - Mahasiswa hanya dapat mengedit atau menghapus/membatalkan pengajuan yang masih berstatus `menunggu`.
  - Pengajuan yang sudah `disetujui` atau `selesai` bersifat *read-only* bagi mahasiswa.
- **Validasi Input:**
  - `requested_date`: `required|date|after_or_equal:today`
  - `requested_time`: `required|date_format:H:i`
  - `topic`: `required|string|min:5|max:150`
  - `description`: `required|string|min:10|max:1000`

---

## 4. Alur Pengguna (User Flow)

### 4.1 Alur Utama Deteksi Dini, Peringatan, AI, hingga Bimbingan (End-to-End)

```mermaid
flowchart TD
    A["Pengunjung membuka / (Halaman Guest)"] --> B{"Sudah Login?"}
    B -- "Tidak" --> C["Lihat Info AEWS & Statistik Agregat Anonim"]
    C --> D["Klik Login -> /login"]
    D --> E["Validasi Kredensial & Role"]
    B -- "Ya" --> E

    E -- "Admin Prodi" --> F["Kelola Master Data, Plotting Perwalian & Threshold"]
    E -- "Dosen Pengampu" --> G["Input / Impor CSV Presensi & Nilai Berkala"]
    G --> H["RiskCalculationService: Hitung % Hadir, Rata Nilai & Skor Risiko"]
    H --> I{"Status Risiko?"}
    I -- "Aman" --> J["Simpan risk_assessments (Aman)"]
    I -- "Perlu Perhatian / Kritis" --> K["Simpan risk_assessments + Buat Early Warning Alert"]

    K --> L["Tampil di Dasbor Mahasiswa (Peringatan Dini)"]
    K --> M["Tampil di Dasbor Dosen Wali (Prioritas Risiko)"]

    L --> N["Mahasiswa Ajukan Jadwal Konsultasi"]
    M --> O["Dosen Wali Klik Analisis Gemini AI"]
    O --> P["GeminiAdvisorService: Ringkas Pola & Rekomendasi Bimbingan"]
    N --> Q["Dosen Wali Review & Setujui Konsultasi"]
    P --> Q
    Q --> R["Pelaksanaan Bimbingan & Catat Logbook (guidance_logs)"]
    R --> S["Ekspor Laporan Bimbingan PDF (BKD / Akreditasi / Arsip)"]
```

### 4.2 Ringkasan Alur per Peran
1. **Guest Flow:** Buka `/` → Baca informasi sistem, aturan threshold umum, dan grafik agregat status akademik prodi → Klik tombol Masuk → Login.
2. **Admin Prodi Flow:** Login → Masuk `/admin/dashboard` → Aktifkan Semester → Kelola Akun Pengguna → Buat Mata Kuliah & Assign Dosen Pengampu + Mahasiswa Peserta → Plotting Dosen Wali ke Mahasiswa → Atur Ambang Batas Risiko → Pantau Statistik Agregat Prodi.
3. **Dosen Pengampu Flow:** Login → Masuk `/dosen-pengampu/dashboard` → Pilih Mata Kuliah → Input Presensi Pertemuan (manual/batch/impor CSV) & Nilai Berkala (kuis/praktikum/UTS) → Sistem otomatis menghitung ulang risiko mahasiswa terkait.
4. **Dosen Wali Flow:** Login → Masuk `/dosen-wali/dashboard` → Cek badge notifikasi Early Warning → Buka detail mahasiswa `Kritis` / `Perlu Perhatian` → Klik "Analisis Gemini AI" untuk rekomendasi strategi → Approve pengajuan konsultasi mahasiswa → Laksanakan bimbingan & catat di Logbook → Ekspor laporan PDF.
5. **Mahasiswa Flow:** Login → Masuk `/mahasiswa/dashboard` → Pantau grafik kehadiran & nilai per mata kuliah → Baca notifikasi peringatan dini (jika ada) → Ajukan jadwal konsultasi ke Dosen Wali → Lihat status persetujuan & catatan hasil bimbingan di Logbook.

---

## 5. Kebutuhan Non-Fungsional

1. **Keamanan & Otorisasi:**
   - Kata sandi di-hash menggunakan `Bcrypt` (`Hash::make`).
   - Proteksi CSRF aktif pada seluruh form Blade (`@csrf`).
   - Isolasi akses ketat menggunakan middleware role + validasi kepemilikan data (*ownership check*), misal Dosen Wali A tidak dapat mengakses detail mahasiswa perwalian Dosen Wali B via manipulasi ID di URL (mengembalikan HTTP `403 Forbidden`).
   - Pencegahan *SQL Injection* melalui Eloquent ORM dan *parameterized queries*, serta pencegahan *XSS* via Blade escaping `{{ ... }}`.
2. **Reliabilitas Integrasi Eksternal (Gemini API):**
   - Pemanggilan Gemini API menggunakan HTTP Client Laravel dengan `timeout(15)` detik.
   - API key disimpan aman di `.env` (`GEMINI_API_KEY`), tidak pernah terekspos ke frontend/JavaScript.
   - Dilengkapi *graceful degradation*: apabila kuota API habis atau jaringan terputus, sistem tetap berjalan normal dan menampilkan analisis *rule-based* dasar.
3. **Usability & Desain Antarmuka:**
   - Menggunakan **Tailwind CSS** dengan tata letak sidebar responsif (desktop & mobile), tipografi jelas, tabel dengan paginasi & pencarian, serta kode warna semantik yang konsisten (`Emerald` = Aman, `Amber` = Perlu Perhatian, `Rose` = Kritis).
4. **Performa:**
   - Perhitungan risiko dilakukan secara terarah hanya untuk mahasiswa pada mata kuliah yang datanya baru diubah/diimpor (tidak menghitung ulang seluruh database secara sia-sia).
   - Eager loading Eloquent (`with(...)`) digunakan pada seluruh query tabel agar terhindar dari masalah *N+1 query*.