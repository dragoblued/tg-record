<?php

namespace Database\Seeders;

use App\Models\Service;
use App\Models\Staff;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class StaffServiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $staffs = DB::table('staff')->get();
        $services = DB::table('services')->get();

        $links = [];

        foreach ($staffs as $staff) {
            $level = $staff->level == 1 ? Service::LEVEL_LOW : Service::LEVEL_HIGH;

            foreach ($services as $service) {
                if ($service->level == $level) {
                    $links[] = [
                        'staff_id' => $staff->id,
                        'service_id' => $service->id,
                    ];
                }
            }
        }

        DB::table('staff_services')->insert($links);
    }
}
