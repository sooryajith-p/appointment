@extends('admin.layouts.app')
@section('content')
    <h2>Edit Patient</h2>
    <form id="patientForm" method="POST" action="{{ route('patients.update', base64_encode($patient->id)) }}">
        @csrf
        @method('PUT')
        @include('admin.patients._form')
    </form>
@endsection
