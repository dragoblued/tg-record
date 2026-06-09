<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class WorkHoursSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $staffs = DB::table('staff')->get();
        $workHours = [];

        foreach ($staffs as $staff) {
            for ($weekday = 1; $weekday <= 6; $weekday++) {
                $workHours[] = [
                    'staff_id' => $staff->id,
                    'weekday' => $weekday,
                    'start_time' => '10:00:00',
                    'end_time' => '19:00:00',
                    'slot_interval' => '00:30:00',
                ];
            }
        }

        DB::table('work_hours')->insert($workHours);
    }
}
