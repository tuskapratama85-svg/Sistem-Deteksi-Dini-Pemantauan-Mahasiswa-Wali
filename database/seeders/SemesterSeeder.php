<?php

namespace Database\Seeders;

use App\Models\Semester;
use Illuminate\Database\Seeder;

class SemesterSeeder extends Seeder
{
    public function run(): void
    {
        Semester::updateOrCreate(
            ['code' => '20252'],
            [
                'name' => 'Genap 2025/2026',
                'start_date' => '2026-02-02',
                'end_date' => '2026-06-30',
                'is_active' => false,
            ]
        );

        Semester::updateOrCreate(
            ['code' => '20261'],
            [
                'name' => 'Ganjil 2026/2027',
                'start_date' => '2026-09-01',
                'end_date' => '2027-01-31',
                'is_active' => true,
            ]
        );
    }
}
