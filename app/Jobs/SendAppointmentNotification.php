<?php

namespace App\Jobs;

use App\Models\Notification;
use App\Mail\AppointmentBookedMail;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

class SendAppointmentNotification implements ShouldQueue
{
    use Dispatchable, SerializesModels;

    protected $appointment;

    public function __construct($appointment)
    {
        $this->appointment = $appointment;
    }

    public function handle()
    {
        Notification::create([
            'patient_id' => $this->appointment->patient_id,
            'appointment_id' => $this->appointment->id,
            'message' => 'Appointment booked successfully',
            'sent_at' => now()
        ]);

        Mail::to($this->appointment->patient->email)->send(new AppointmentBookedMail($this->appointment));
    }
}
