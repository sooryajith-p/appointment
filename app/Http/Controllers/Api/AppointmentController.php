<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Api\BaseApiController;
use App\Http\Requests\Api\AvailableSlotsRequest;
use App\Http\Requests\Api\BookRequest;
use App\Http\Requests\Api\CancelRequest;
use App\Http\Requests\Api\RescheduleRequest;
use App\Jobs\SendAppointmentNotification;
use App\Models\Appointment;
use App\Models\DoctorAvailability;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

class AppointmentController extends BaseApiController
{
    /**
     * Get available slots for a doctor
     */
    public function availableSlots(int $doctorId, AvailableSlotsRequest $request)
    {
        $date = $request->date;

        $availability = DoctorAvailability::where('doctor_id', $doctorId)
            ->whereDate('date', $date)
            ->first();

        if (!$availability) {
            $this->error('Doctor not available on this date');
        }

        $slots = $this->generateAvailableSlots($doctorId, $availability, $date);

        $this->data = [
            'doctor_id' => $doctorId,
            'date' => $date,
            'available_slots' => $slots
        ];

        return $this->response();
    }

    /**
     * Generate available slots
     */
    private function generateAvailableSlots($doctorId, $availability, $date)
    {
        $start = CarbonImmutable::parse($availability->start_time);
        $end = CarbonImmutable::parse($availability->end_time);

        $slotDuration = $availability->slot_duration;

        $bookedSlots = Appointment::query()
            ->where('doctor_id', $doctorId)
            ->whereDate('appointment_date', $date)
            ->where('status', 'booked')
            ->pluck('start_time')
            ->toArray();

        $slots = [];

        while ($start < $end) {

            $slotEnd = $start->addMinutes($slotDuration);

            if ($slotEnd > $end) {
                break;
            }

            $slotStartFormatted = $start->format('H:i:s');

            if (!in_array($slotStartFormatted, $bookedSlots)) {
                $slots[] = [
                    'start_time' => $slotStartFormatted,
                    'end_time' => $slotEnd->format('H:i:s')
                ];
            }

            $start = $slotEnd;
        }

        return $slots;
    }

    /**
     * Book appointment
     */
    public function book(BookRequest $request)
    {
        $appointmentDateTime = CarbonImmutable::parse(
            $request->date . ' ' . $request->start_time
        );

        if ($appointmentDateTime->isPast()) {
            $this->error('Cannot book past time slot');
        }

        DB::transaction(function () use ($request) {

            $this->ensureSlotAvailable(
                $request->doctor_id,
                $request->date,
                $request->start_time
            );

            $this->validateSlotDuration(
                $request->doctor_id,
                $request->date,
                $request->start_time,
                $request->end_time
            );

            $this->ensureDoctorAvailable(
                $request->doctor_id,
                $request->date
            );

            $appointment = Appointment::create([
                'doctor_id' => $request->doctor_id,
                'patient_id' => $request->patient_id,
                'appointment_date' => $request->date,
                'start_time' => $request->start_time,
                'end_time' => $request->end_time,
                'reference_number' => Str::uuid(),
                'status' => 'booked'
            ]);

            SendAppointmentNotification::dispatch($appointment);

            $this->message = 'Appointment booked successfully';

            $this->data = [
                'reference_number' => $appointment->reference_number
            ];

            $this->code = Response::HTTP_CREATED;
        });

        return $this->response();
    }

    /**
     * Cancel appointment
     */
    public function cancel(CancelRequest $request, int $id)
    {
        $appointment = Appointment::findOrFail($id);

        if ($appointment->status === 'cancelled') {
            $this->error('Appointment already cancelled');
        }

        $appointment->update([
            'status' => 'cancelled',
            'cancellation_reason' => $request->reason
        ]);

        $this->message = 'Appointment cancelled successfully';

        return $this->response();
    }

    /**
     * Reschedule appointment
     */
    public function reschedule(RescheduleRequest $request, int $id)
    {
        $appointment = Appointment::findOrFail($id);

        if ($appointment->status === 'cancelled') {
            $this->error('Cannot reschedule cancelled appointment');
        }

        $newSlot = CarbonImmutable::parse(
            $request->date . ' ' . $request->start_time
        );

        if ($newSlot->isPast()) {
            $this->error('Cannot reschedule to past time slot');
        }

        $this->ensureSlotAvailable(
            $appointment->doctor_id,
            $request->date,
            $request->start_time,
            $appointment->id
        );

        $this->validateSlotDuration(
            $appointment->doctor_id,
            $request->date,
            $request->start_time,
            $request->end_time
        );

        $this->ensureDoctorAvailable(
            $appointment->doctor_id,
            $request->date
        );

        $appointment->update([
            'appointment_date' => $request->date,
            'start_time' => $request->start_time,
            'end_time' => $request->end_time
        ]);

        $this->message = 'Appointment rescheduled successfully';

        return $this->response();
    }

    /**
     * Ensure slot not booked
     */
    private function ensureSlotAvailable($doctorId, $date, $startTime, $ignoreId = null)
    {
        $query = Appointment::where([
            'doctor_id' => $doctorId,
            'appointment_date' => $date,
            'start_time' => $startTime,
            'status' => 'booked'
        ])->lockForUpdate();

        if ($ignoreId) {
            $query->where('id', '!=', $ignoreId);
        }

        if ($query->exists()) {
            $this->error('Selected slot already booked');
        }
    }

    /**
     * Ensure slot duration
     */
    private function validateSlotDuration($doctorId, $date, $startTime, $endTime)
    {
        $availability = DoctorAvailability::where('doctor_id', $doctorId)
            ->whereDate('date', $date)
            ->first();

        if (!$availability) {
            $this->error('Doctor not available on this date');
        }

        $start = CarbonImmutable::parse($startTime);
        $end = CarbonImmutable::parse($endTime);

        $duration = $start->diffInMinutes($end);

        if ($duration != $availability->slot_duration) {
            $this->error('Invalid slot duration');
        }

        if (
            $start->lt(CarbonImmutable::parse($availability->start_time)) ||
            $end->gt(CarbonImmutable::parse($availability->end_time))
        ) {
            $this->error('Selected slot is outside doctor availability');
        }
    }

    /**
     * Ensure doctor available
     */
    private function ensureDoctorAvailable($doctorId, $date)
    {
        $available = DoctorAvailability::where('doctor_id', $doctorId)
            ->whereDate('date', $date)
            ->exists();

        if (!$available) {
            $this->error('Doctor not available on selected date');
        }
    }
}
