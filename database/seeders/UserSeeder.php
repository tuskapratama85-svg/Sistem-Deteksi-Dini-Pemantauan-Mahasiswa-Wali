<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $password = Hash::make('password123');

        $users = [
            [
                'nim_nidn' => '198501012015041001',
                'name' => 'Admin Prodi Ilkom UPI',
                'email' => 'admin@upi.edu',
                'phone' => '081234567800',
                'role' => User::ROLE_ADMIN_PRODI,
            ],
            [
                'nim_nidn' => '0012047801',
                'name' => 'Dr. Jajang Kusnendar, M.T.',
                'email' => 'dosenwali1@upi.edu',
                'phone' => '081234567801',
                'role' => User::ROLE_DOSEN_WALI,
            ],
            [
                'nim_nidn' => '0021088502',
                'name' => 'Rani Megasari, M.T.',
                'email' => 'dosenwali2@upi.edu',
                'phone' => '081234567802',
                'role' => User::ROLE_DOSEN_WALI,
            ],
            [
                'nim_nidn' => '0015058803',
                'name' => 'Budi Laksono, M.Kom.',
                'email' => 'pengampu1@upi.edu',
                'phone' => '081234567803',
                'role' => User::ROLE_DOSEN_PENGAMPU,
            ],
            [
                'nim_nidn' => '0008119204',
                'name' => 'Salsa Nabila, M.Cs.',
                'email' => 'pengampu2@upi.edu',
                'phone' => '081234567804',
                'role' => User::ROLE_DOSEN_PENGAMPU,
            ],
            [
                'nim_nidn' => '2511362',
                'name' => 'Tuska Pratama',
                'email' => 'tuska@upi.edu',
                'phone' => '081234567805',
                'role' => User::ROLE_MAHASISWA,
            ],
            [
                'nim_nidn' => '2511301',
                'name' => 'Aulia Rahma',
                'email' => 'aulia@upi.edu',
                'phone' => '081234567806',
                'role' => User::ROLE_MAHASISWA,
            ],
            [
                'nim_nidn' => '2511302',
                'name' => 'Dimas Saputra',
                'email' => 'dimas@upi.edu',
                'phone' => '081234567807',
                'role' => User::ROLE_MAHASISWA,
            ],
            [
                'nim_nidn' => '2511303',
                'name' => 'Nanda Putri',
                'email' => 'nanda@upi.edu',
                'phone' => '081234567808',
                'role' => User::ROLE_MAHASISWA,
            ],
            [
                'nim_nidn' => '2511304',
                'name' => 'Fajar Nugraha',
                'email' => 'fajar@upi.edu',
                'phone' => '081234567809',
                'role' => User::ROLE_MAHASISWA,
            ],
            [
                'nim_nidn' => '2511305',
                'name' => 'Citra Lestari',
                'email' => 'citra@upi.edu',
                'phone' => '081234567810',
                'role' => User::ROLE_MAHASISWA,
            ],
        ];

        foreach ($users as $user) {
            User::updateOrCreate(
                ['email' => $user['email']],
                array_merge($user, [
                    'password' => $password,
                    'is_active' => true,
                ])
            );
        }
    }
}
