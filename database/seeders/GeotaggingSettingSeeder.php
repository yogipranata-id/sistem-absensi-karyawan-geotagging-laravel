<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\GeotaggingSetting;

class GeotaggingSettingSeeder extends Seeder
{
    public function run(): void
    {
        GeotaggingSetting::updateOrCreate(
            ['id' => 1],
            [
                'is_enabled' => true,
                'latitude' => config('app.office_latitude'),
                'longitude' => config('app.office_longitude'),
                'radius' => config('app.max_attendance_radius_meters'),
                'location_name' => config('company.address'),
            ]
        );
    }
}
