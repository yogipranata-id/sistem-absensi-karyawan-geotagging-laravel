<?php

namespace Database\Seeders;

use App\Models\LeaveType;
use Illuminate\Database\Seeder;

class LeaveTypeSeeder extends Seeder
{
    public function run(): void
    {
        $types = [
            [
                'name' => 'Cuti Tahunan',
                'description' => 'Hak cuti tahunan karyawan',
                'max_days_per_year' => 12,
                'requires_document' => false,
            ],
            [
                'name' => 'Cuti Sakit',
                'description' => 'Izin tidak masuk karena sakit',
                'max_days_per_year' => null,
                'requires_document' => true,
            ],
            [
                'name' => 'Izin Penting',
                'description' => 'Izin untuk keperluan mendesak',
                'max_days_per_year' => null,
                'requires_document' => false,
            ],
            [
                'name' => 'Cuti Melahirkan',
                'description' => 'Cuti khusus karyawan wanita yang melahirkan',
                'max_days_per_year' => 90,
                'requires_document' => true,
            ],
        ];

        foreach ($types as $type) {
            LeaveType::create($type);
        }
    }
}
