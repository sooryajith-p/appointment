@extends('admin.layouts.app')
@section('content')
    <h2 class="mb-4">Dashboard</h2>
    <div class="row">
        <div class="col-md-3">
            <div class="card p-3">
                <h6>Total Appointments</h6>
                <h3>{{ $appointmentCount }}</h3>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card p-3">
                <h6>Today's Appointments</h6>
                <h3>{{ $todayAppointments }}</h3>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card p-3">
                <h6>Upcoming Appointments</h6>
                <h3>{{ $upcomingAppointments }}</h3>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card p-3">
                <h6>Cancelled Appointments</h6>
                <h3>{{ $cancelledAppointments }}</h3>
            </div>
        </div>
    </div>
    <br>
    <div class="row">
        <div class="col-md-6">
            <div class="card p-3">
                <h6>Total Doctors</h6>
                <h3>{{ $doctorCount }}</h3>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card p-3">
                <h6>Total Patients</h6>
                <h3>{{ $patientCount }}</h3>
            </div>
        </div>
    </div>
@endsection
