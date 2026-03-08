<!DOCTYPE html>
<html>

<head>
    <title>Appointment Booking System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('admin/css/admin.css') }}">
</head>

<body>
    @include('admin.partials.navbar')
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-2 bg-light min-vh-100">
                @include('admin.partials.sidebar')
            </div>
            <div class="col-md-10 p-4">
                @yield('content')
            </div>
        </div>
    </div>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.5/dist/jquery.validate.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="{{ asset('admin/js/app.js') }}"></script>
    @stack('js')
</body>

</html>
