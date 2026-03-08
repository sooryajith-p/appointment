<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Doctor;
use App\Models\DoctorAvailability;
use App\Models\Patient;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            AdminUserSeeder::class,
        ]);

        $doctors = Doctor::factory()->count(10)->create();

        Patient::factory()->count(20)->create();

        foreach ($doctors as $doctor) {
            DoctorAvailability::factory()
                ->count(5)
                ->create([
                    'doctor_id' => $doctor->id
                ]);
        }
    }
}
