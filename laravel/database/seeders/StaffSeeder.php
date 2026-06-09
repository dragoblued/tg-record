<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class StaffSeeder extends Seeder
{
    const STAFF = [
        [
            'name' => 'Анна',
            'description' => 'Мастер',
            'level' => 1,
        ],
        [
            'name' => 'Мария',
            'description' => 'Мастер',
            'level' => 1,
        ],
        [
            'name' => 'Елена',
            'description' => 'Топ мастер',
            'level' => 2,
        ],
    ];

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('staff')->insert(self::STAFF);
    }
}
