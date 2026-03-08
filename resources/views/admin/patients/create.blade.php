@extends('admin.layouts.app')
@section('content')
    <h2>Create Patient</h2>
    <form id="patientForm" method="POST" action="{{ route('patients.store') }}">
        @csrf
        @include('admin.patients._form')
    </form>
@endsection
