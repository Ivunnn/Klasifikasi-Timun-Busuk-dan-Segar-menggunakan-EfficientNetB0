<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CucumberInfoSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('cucumber_infos')->insert([
            [
                'type' => 'segar',
                'title' => 'Timun Segar / Matang',
                'description' => 'Timun segar memiliki kulit berwarna hijau cerah, tekstur keras ketika ditekan, dan tidak memiliki bau menyengat. Timun segar cocok digunakan untuk salad, acar, jus, infused water, atau sebagai bahan masakan lainnya.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'type' => 'busuk',
                'title' => 'Timun Busuk / Tidak Layak Konsumsi',
                'description' => 'Timun busuk biasanya memiliki tekstur lembek, kulit berkerut, mengeluarkan bau tidak sedap, dan sering kali muncul lendir pada permukaannya. Timun dalam kondisi ini tidak boleh dikonsumsi karena dapat berbahaya bagi kesehatan.',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ]);
    }
}
