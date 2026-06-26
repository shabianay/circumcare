<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Doctor;

class DoctorSeeder extends Seeder
{
    public function run(): void
    {
        $doctors = [
            [
                'name'           => 'dr. Ridwan Santoso, Sp.B',
                'specialization' => 'Spesialis Bedah Umum',
                'photo'          => null,
                'daily_quota'    => 10,
                'rating'         => 4.9,
                'total_patients' => 1240,
                'branch_ids'     => [1, 2],       // Jakarta Selatan & Bekasi
                'work_days'      => [1, 2, 3, 4, 5, 6], // Senin–Sabtu
                'work_start'     => '08:00:00',
                'work_end'       => '17:00:00',
                'is_active'      => true,
            ],
            [
                'name'           => 'dr. Amelia Fitri, Sp.A',
                'specialization' => 'Spesialis Anak',
                'photo'          => null,
                'daily_quota'    => 8,
                'rating'         => 4.8,
                'total_patients' => 980,
                'branch_ids'     => [1],           // Jakarta Selatan
                'work_days'      => [1, 2, 3, 4, 5],   // Senin–Jumat
                'work_start'     => '08:00:00',
                'work_end'       => '15:00:00',
                'is_active'      => true,
            ],
            [
                'name'           => 'dr. Hendra Wijaya, Sp.B',
                'specialization' => 'Spesialis Bedah Umum',
                'photo'          => null,
                'daily_quota'    => 8,
                'rating'         => 4.7,
                'total_patients' => 750,
                'branch_ids'     => [3],           // Depok
                'work_days'      => [2, 3, 4, 5, 6],   // Selasa–Sabtu
                'work_start'     => '09:00:00',
                'work_end'       => '17:00:00',
                'is_active'      => true,
            ],
            [
                'name'           => 'dr. Sari Kusuma, Sp.A',
                'specialization' => 'Spesialis Anak',
                'photo'          => null,
                'daily_quota'    => 10,
                'rating'         => 4.9,
                'total_patients' => 1100,
                'branch_ids'     => [2, 3],        // Bekasi & Depok
                'work_days'      => [1, 2, 3, 4, 5, 6], // Senin–Sabtu
                'work_start'     => '08:00:00',
                'work_end'       => '16:00:00',
                'is_active'      => true,
            ],
        ];

        foreach ($doctors as $doctor) {
            Doctor::create($doctor);
        }
    }
}
