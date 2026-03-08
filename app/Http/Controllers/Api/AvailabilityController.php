<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Api\BaseApiController;
use App\Http\Requests\Api\AvailabilityRequest;
use App\Models\DoctorAvailability;
use Carbon\CarbonImmutable;

class AvailabilityController extends BaseApiController
{
    public function store(AvailabilityRequest $request)
    {
        if ($this->availabilityExists($request)) {
            $this->error('Availability overlaps with existing schedule');
        }

        $availability = DoctorAvailability::create([
            'doctor_id' => $request->doctor_id,
            'date' => $request->date,
            'start_time' => $request->start_time,
            'end_time' => $request->end_time,
            'slot_duration' => $request->slot_duration
        ]);

        $slots = $this->generateSlots(
            $request->start_time,
            $request->end_time,
            $request->slot_duration
        );

        $this->message = 'Availability created successfully';

        $this->data = [
            'availability' => $availability,
            'generated_slots' => $slots
        ];

        return $this->response();
    }

    /**
     * Check overlapping availability
     */
    private function availabilityExists($request)
    {
        return DoctorAvailability::where('doctor_id', $request->doctor_id)
            ->whereDate('date', $request->date)
            ->where(function ($query) use ($request) {
                $query->whereBetween('start_time', [$request->start_time, $request->end_time])
                    ->orWhereBetween('end_time', [$request->start_time, $request->end_time])
                    ->orWhere(function ($q) use ($request) {
                        $q->where('start_time', '<=', $request->start_time)
                            ->where('end_time', '>=', $request->end_time);
                    });
            })
            ->exists();
    }

    /**
     * Generate slots
     */
    private function generateSlots($startTime, $endTime, $duration)
    {
        $start = CarbonImmutable::parse($startTime);
        $end = CarbonImmutable::parse($endTime);

        $slots = [];

        while ($start < $end) {

            $slotEnd = $start->addMinutes($duration);

            if ($slotEnd > $end) {
                break;
            }

            $slots[] = [
                'start_time' => $start->format('H:i:s'),
                'end_time' => $slotEnd->format('H:i:s')
            ];

            $start = $slotEnd;
        }

        return $slots;
    }
}
