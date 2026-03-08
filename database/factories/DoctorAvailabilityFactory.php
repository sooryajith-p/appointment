<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Doctor;

class DoctorAvailabilityFactory extends Factory
{
    public function definition(): array
    {
        $start = $this->faker->randomElement([
            '09:00:00',
            '10:00:00',
            '11:00:00'
        ]);

        return [
            'doctor_id' => Doctor::inRandomOrder()->first()->id,
            'date' => $this->faker->dateTimeBetween('+1 days', '+30 days')->format('Y-m-d'),
            'start_time' => $start,
            'end_time' => '17:00:00',
            'slot_duration' => 30
        ];
    }
}
