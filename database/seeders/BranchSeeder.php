<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Branch;

class BranchSeeder extends Seeder
{
    public function run(): void
    {
        $branches = [
            [
                'name'       => 'Cabang Jakarta Selatan',
                'slug'       => 'jakarta-selatan',
                'address'    => 'Jl. Fatmawati Raya No. 45, Cilandak',
                'city'       => 'Jakarta Selatan',
                'phone'      => '021-12345678',
                'open_days'  => '1,2,3,4,5,6',
            ],
            [
                'name'       => 'Cabang Bekasi',
                'slug'       => 'bekasi',
                'address'    => 'Ruko Grand Galaxy City Blok RGH No. 12',
                'city'       => 'Bekasi',
                'phone'      => '021-87654321',
                'open_days'  => '1,2,3,4,5,6',
            ],
            [
                'name'       => 'Cabang Depok',
                'slug'       => 'depok',
                'address'    => 'Jl. Margonda Raya No. 520, Beji',
                'city'       => 'Depok',
                'phone'      => '021-11223344',
                'open_days'  => '1,2,3,4,5,6',
            ],
        ];

        foreach ($branches as $branch) {
            Branch::create($branch);
        }
    }
}
