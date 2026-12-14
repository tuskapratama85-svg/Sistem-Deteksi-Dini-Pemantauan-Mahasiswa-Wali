# Product

<!-- impeccable:product-schema 1 -->

## Platform

web

## Users

Four authenticated roles plus public visitors, all inside Prodi Pendidikan Ilmu Komputer, FPMIPA UPI:

- **Admin Prodi** — manages master data (users, semesters, courses, advisorship plotting, risk thresholds) and watches program-wide risk distribution from a control-center dashboard.
- **Dosen Pengampu** (course lecturers) — records attendance for meetings 1–16 and periodic assessment scores (quiz, practicum, assignment, UTS), manually or via CSV/Excel bulk import, then triggers risk recalculation.
- **Dosen Wali** (academic advisors) — works a prioritized watchlist of advisees sorted by risk, reviews attendance/grade trends and Gemini AI guidance, approves consultation requests, keeps a guidance logbook, and exports BKD PDF reports.
- **Mahasiswa** (students) — self-monitors attendance and grade progress, reads personal early warnings, requests consultations, and reads advisor guidance history.
- **Public visitor** — learns what AEWS is and views anonymized aggregate program statistics.

The scene is daily academic operations: lecturers and students at desks on laptops during and between class weeks, reviewing and entering academic data repeatedly through a semester. Trust, scanability, and speed matter more than spectacle.

## Product Purpose

An Academic Early Warning System (AEWS) that fuses attendance and periodic assessment data across courses into an automatic risk score and level (Aman / Perlu Perhatian / Kritis), raises early warnings to advisors and students, and supports proactive guidance before the semester ends. Success means a Dosen Wali can identify at-risk advisees within seconds and act on them with concrete, AI-assisted guidance, and a Mahasiswa can understand their own standing without asking.

## Positioning

A single program-wide loop that connects course lecturers' raw attendance/grade entry to a computed, thresholded risk state and pushes it as actionable early warnings to the specific advisor and student who need it — with a Gemini-generated intervention summary and a printable BKD logbook. It is not a generic LMS dashboard; it is a monitoring-and-intervention pipeline tuned to the program's own risk thresholds.

## Operating Context

- Risk is computed from attendance rate and average periodic score, weighted (default 40/60), against per-semester configurable thresholds.
- Data flows: Dosen Pengampu entry/import → risk calculation service → risk_assessments + early_warnings → Dosen Wali and Mahasiswa dashboards.
- Consultation requests move through menunggu → disetujui/ditolak → selesai, and feed the guidance logbook.
- Gemini API generates a pattern summary and 3–4 concrete intervention steps, with a rule-based fallback when the API is unavailable (e.g. offline demo).
- Reports are exported to PDF (dompdf) for BKD/recap purposes.
- Demo seeder provides 4 roles, Ilmu Komputer courses, advisorship plots, and three risk tiers for presentation.
- Stack constraints: Laravel (PHP 8.3+), Blade + Tailwind CSS (Vite) + Alpine.js + Chart.js, MySQL 8.0+, barryvdh/laravel-dompdf, Google Gemini REST API.

## Capabilities and Constraints

Confirmed functionality: role-based auth (email or NIM/NIDN), role middleware with 403 on cross-role access, full CRUD across users/semesters/courses/advisorships/thresholds/attendance/assessments/consultations/guidance logs, batch attendance entry, CSV/Excel import with a validation report, AI analysis per advisee, warning read-marking, and PDF export for advisors and students.

Terminology is fixed and institutional: Aman, Perlu Perhatian, Kritis; Dosen Wali, Dosen Pengampu, Mahasiswa, Admin Prodi; Semester Akademik; Ambang Batas Risiko; Early Warning. Copy is in Indonesian.

Undecided/out of scope: no mobile app; no live auth provider beyond institutional accounts.

## Brand Commitments

- Institutional identity of Prodi Pendidikan Ilmu Komputer, FPMIPA UPI must remain recognizable; AEWS name and role labels are fixed.
- The current visual world (slate/white/indigo, Inter + Plus Jakarta Sans) is explicitly **replaceable** — the user asked for an anti-slop redesign that keeps function and UPI identity but replaces the look.
- Tone: precise and trustworthy, a serious academic operations tool, but clearly custom — not a generic Tailwind/AI dashboard.

## Evidence on Hand

- `PRD.md` and `DESIGN.md` — product and technical specification (Indonesian).
- `database/seeders/*` — real demo accounts, Ilmu Komputer courses, and three-tier risk scenarios (Aman / Perlu Perhatian / Kritis) usable as authentic design content.
- Existing Blade views, components, and Chart.js dashboards as evidence of the incumbent (to be replaced visually).
- No marketing claims, testimonials, or benchmarks exist; do not fabricate them.

## Product Principles

1. Surface the risk, then the reason, then the action — in that order, for every role.
2. One consistent risk language (Aman / Perlu Perhatian / Kritis) across all five roles.
3. Fit the daily academic grind: dense but scannable, fast to read at a desk, trustworthy over flashy.
4. Make the next intervention obvious; never leave a lecturer or advisor without a clear next step.
5. Institutional identity stays legible; the interface earns trust through clarity and craft, not decoration.

## Accessibility & Inclusion

- Indonesian-language interface.
- Standard contrast, keyboard focus, and responsive behavior expected for a mixed-desktop tool used by students and lecturers.
