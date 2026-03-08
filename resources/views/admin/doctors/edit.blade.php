@extends('admin.layouts.app')
@section('content')
    <h2>Edit Doctor</h2>
    <form id="doctorForm" method="POST" action="{{ route('doctors.update', base64_encode($doctor->id)) }}">
        @csrf
        @method('PUT')
        @include('admin.doctors._form')
    </form>
@endsection
