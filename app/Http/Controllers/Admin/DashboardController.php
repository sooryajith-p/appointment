<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Patient;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard.index', [
            'appointmentCount' => Appointment::where('status', 'booked')->count(),
            'todayAppointments' => Appointment::where('status', 'booked')->whereDate('appointment_date', Carbon::today())->count(),
            'upcomingAppointments' => Appointment::where('status', 'booked')->whereDate('appointment_date', '>', Carbon::today())->count(),
            'cancelledAppointments' => Appointment::where('status', 'cancelled')->count(),
            'doctorCount' => Doctor::count(),
            'patientCount' => Patient::count(),
        ]);
    }
}
