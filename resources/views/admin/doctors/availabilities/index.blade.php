@extends('admin.layouts.app')
@section('content')
    <h3>Doctor Availability - {{ $doctor->name }}</h3>
    <a href="{{ route('doctors.availabilities.create', $doctor->id) }}" class="btn btn-primary mb-3">
        Add Availability
    </a>
    <table class="table table-bordered">
        <tr>
            <th>Date</th>
            <th>Start Time</th>
            <th>End Time</th>
            <th>Slot Duration</th>
            <th>Action</th>
        </tr>
        @foreach ($availabilities as $availability)
            <tr>
                <td>{{ $availability->date }}</td>
                <td>{{ $availability->start_time }}</td>
                <td>{{ $availability->end_time }}</td>
                <td>{{ $availability->slot_duration }} min</td>
                <td>
                    <a href="{{ route('doctors.availabilities.edit', [base64_encode($doctor->id), base64_encode($availability->id)]) }}"
                        class="btn btn-warning">
                        Edit
                    </a>
                    <form method="POST"
                        action="{{ route('doctors.availabilities.destroy', [base64_encode($doctor->id), base64_encode($availability->id)]) }}"
                        class="delete-form" style="display:inline">
                        @csrf
                        @method('DELETE')
                        <button type="button" class="btn btn-danger delete-btn">
                            Delete
                        </button>
                    </form>
                </td>
            </tr>
        @endforeach
    </table>
@endsection
