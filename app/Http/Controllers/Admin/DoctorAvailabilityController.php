<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Doctor;
use App\Models\DoctorAvailability;
use Illuminate\Http\Request;

class DoctorAvailabilityController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index($doctorId)
    {
        $doctor = Doctor::findOrFail(base64_decode($doctorId));
        $availabilities = $doctor->availabilities()->orderBy('date')->get();

        return view('admin.doctors.availabilities.index', compact('doctor', 'availabilities'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Doctor $doctor)
    {
        return view('admin.doctors.availabilities.create', compact('doctor'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, $doctorId)
    {
        $doctor = Doctor::findOrFail(base64_decode($doctorId));

        $request->validate([
            'date' => 'required',
            'start_time' => 'required',
            'end_time' => 'required',
            'slot_duration' => 'required'
        ]);

        $doctor->availabilities()->create($request->all());

        return redirect()->route('doctors.availabilities.index', $doctorId);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($doctorId, $availabilityId)
    {
        $doctor = Doctor::findOrFail(base64_decode($doctorId));
        $availability = DoctorAvailability::findOrFail(base64_decode($availabilityId));
        return view('admin.doctors.availabilities.edit', compact('doctor', 'availability'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $doctorId, $availabilityId)
    {
        $doctor = Doctor::findOrFail(base64_decode($doctorId));
        $availability = DoctorAvailability::findOrFail(base64_decode($availabilityId));
        $availability->update($request->all());

        return redirect()->route('doctors.availabilities.index', $doctorId);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($doctorId, $availabilityId)
    {
        $doctor = Doctor::findOrFail(base64_decode($doctorId));
        $availability = DoctorAvailability::findOrFail(base64_decode($availabilityId));
        $availability->delete();

        return back();
    }
}
