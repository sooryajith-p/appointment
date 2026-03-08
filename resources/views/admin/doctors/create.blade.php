@extends('admin.layouts.app')
@section('content')
    <h2>Create Doctor</h2>
    <form id="doctorForm" method="POST" action="{{ route('doctors.store') }}">
        @csrf
        @include('admin.doctors._form')
    </form>
@endsection
