<ul class="list-group mt-3">
    <a href="{{ route('dashboard') }}"
        class="list-group-item list-group-item-action {{ request()->routeIs('dashboard') ? 'active' : '' }}">
        Dashboard
    </a>
    <a href="{{ route('appointments.index') }}"
        class="list-group-item list-group-item-action {{ request()->routeIs('appointments.index') ? 'active' : '' }}">
        Appointments
    </a>
    <a href="{{ route('doctors.index') }}"
        class="list-group-item list-group-item-action {{ request()->routeIs('doctors.*') ? 'active' : '' }}">
        Doctors
    </a>
    <a href="{{ route('patients.index') }}"
        class="list-group-item list-group-item-action {{ request()->routeIs('patients.*') ? 'active' : '' }}">
        Patients
    </a>
</ul>
