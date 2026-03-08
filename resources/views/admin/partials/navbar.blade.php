<nav class="navbar navbar-dark bg-dark">
    <div class="container-fluid">
        <span class="navbar-brand">
            Appointment Booking System
        </span>

        <form method="POST" action="{{ route('logout') }}" onsubmit="handleLogout(this)">
            @csrf
            <button type="submit" class="btn btn-danger">
                Logout
            </button>
        </form>
    </div>
</nav>
@push('js')
    <script>
        function handleLogout(form) {
            const btn = form.querySelector('button');
            btn.disabled = true;
            btn.innerText = 'Logging out...';
        }
    </script>
@endpush
