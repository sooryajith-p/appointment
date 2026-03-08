@extends('admin.layouts.app')
@section('content')
    <h3>Add Availability - {{ $doctor->name }}</h3>
    <form id="availabilityForm" method="POST"
        action="{{ route('doctors.availabilities.store', base64_encode($doctor->id)) }}">
        @csrf
        @include('admin.doctors.availabilities._form')
    </form>
@endsection
