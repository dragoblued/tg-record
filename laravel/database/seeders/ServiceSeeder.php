<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ServiceSeeder extends Seeder
{
    const SERVICES = [
        [
            'name' => 'Мужская стрижка',
            'level' => Service::LEVEL_LOW,
            'duration' => 60,
            'price' => 1000,
        ],
        [
            'name' => 'Женская стрижка',
            'level' => Service::LEVEL_LOW,
            'duration' => 60,
            'price' => 1000,
        ],
        [
            'name' => 'Мужская стрижка',
            'level' => Service::LEVEL_HIGH,
            'duration' => 60,
            'price' => 1500,
        ],
        [
            'name' => 'Женская стрижка',
            'level' => Service::LEVEL_HIGH,
            'duration' => 60,
            'price' => 1500,
        ],
        [
            'name' => 'Мытье головы',
            'level' => Service::LEVEL_LOW,
            'duration' => 30,
            'price' => 500,
        ],
    ];

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('services')->insert(self::SERVICES);
    }
}
