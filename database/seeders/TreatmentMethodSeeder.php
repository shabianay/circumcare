<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\TreatmentMethod;

class TreatmentMethodSeeder extends Seeder
{
    public function run(): void
    {
        $methods = [
            [
                'code'             => 'laser',
                'name'             => 'Laser CO2',
                'description'      => 'Teknologi sinar laser presisi tinggi. Minim darah, penyembuhan lebih cepat, dan rasa sakit minimal.',
                'price'            => 1800000,
                'icon'             => '⚡',
                'tag'              => 'Paling Populer',
                'duration_minutes' => 15,
                'is_active'        => true,
                'sort_order'       => 1,
            ],
            [
                'code'             => 'klem',
                'name'             => 'Klem / Klamp',
                'description'      => 'Metode modern tanpa jahitan menggunakan alat klem khusus. Praktis dan hasil rapi.',
                'price'            => 900000,
                'icon'             => '💉',
                'tag'              => null,
                'duration_minutes' => 20,
                'is_active'        => true,
                'sort_order'       => 2,
            ],
            [
                'code'             => 'smart_clamp',
                'name'             => 'Smart Clamp',
                'description'      => 'Prosedur cepat 5–10 menit. Tidak perlu rawat inap, cocok untuk anak usia 1–12 tahun.',
                'price'            => 1200000,
                'icon'             => '🔬',
                'tag'              => null,
                'duration_minutes' => 10,
                'is_active'        => true,
                'sort_order'       => 3,
            ],
            [
                'code'             => 'konvensional',
                'name'             => 'Konvensional',
                'description'      => 'Metode klasik dengan teknik bedah standar. Tepat untuk semua usia dengan anestesi lokal.',
                'price'            => 600000,
                'icon'             => '🏥',
                'tag'              => null,
                'duration_minutes' => 30,
                'is_active'        => true,
                'sort_order'       => 4,
            ],
        ];

        foreach ($methods as $method) {
            TreatmentMethod::updateOrCreate(['code' => $method['code']], $method);
        }
    }
}
