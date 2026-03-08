@extends('admin.layouts.app')
@section('content')
    <h2>Patients</h2>
    <a href="{{ route('patients.create') }}" class="btn btn-primary mb-3">
        Add Patient
    </a>
    <table class="table table-bordered">
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Action</th>
        </tr>
        @foreach ($patients as $patient)
            <tr>
                <td>{{ $patient->id }}</td>
                <td>{{ $patient->name }}</td>
                <td>{{ $patient->email }}</td>
                <td>
                    <a href="{{ route('patients.edit', base64_encode($patient->id)) }}" class="btn btn-warning">
                        Edit
                    </a>
                    <form method="POST" action="{{ route('patients.destroy', base64_encode($patient->id)) }}"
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
        {{ $patients->links() }}
    </div>
@endsection
