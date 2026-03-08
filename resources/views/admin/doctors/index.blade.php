@extends('admin.layouts.app')
@section('content')
    <h2>Doctors</h2>
    <a href="{{ route('doctors.create') }}" class="btn btn-primary mb-3">
        Add Doctor
    </a>
    <table class="table table-bordered">
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Action</th>
        </tr>
        @foreach ($doctors as $doctor)
            <tr>
                <td>{{ $doctor->id }}</td>
                <td>{{ $doctor->name }}</td>
                <td>{{ $doctor->email }}</td>
                <td>
                    <a href="{{ route('doctors.edit', base64_encode($doctor->id)) }}" class="btn btn-warning">
                        Edit
                    </a>
                    <a href="{{ route('doctors.availabilities.index', base64_encode($doctor->id)) }}"
                        class="btn btn-info position-relative">
                        Availability
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                            {{ $doctor->availabilities_count }}
                        </span>
                    </a>
                    <form method="POST" action="{{ route('doctors.destroy', base64_encode($doctor->id)) }}"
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
    <div class="mt-3">
        {{ $doctors->links() }}
    </div>
@endsection
