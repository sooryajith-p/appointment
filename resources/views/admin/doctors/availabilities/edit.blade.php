@extends('admin.layouts.app')
@section('content')
    <h3>Edit Availability - {{ $doctor->name }}</h3>
    <form id="availabilityForm" method="POST"
        action="{{ route('doctors.availabilities.update', [base64_encode($doctor->id), base64_encode($availability->id)]) }}">
        @csrf
        @method('PUT')
        @include('admin.doctors.availabilities._form')
    </form>
@endsection
