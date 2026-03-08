<!DOCTYPE html>
<html>

<head>
    <title>Admin Login</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>

<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-4">
                <h4 class="text-center mb-4">Admin Login</h4>
                <button type="button" class="btn btn-success btn-sm w-100 mb-3" onclick="fillCredentials()">
                    Auto Fill Credentials
                </button>
                <form id="loginForm" method="POST" action="{{ route('login') }}">
                    @csrf
                    <div class="mb-3">
                        <label>Email</label>
                        <input type="email" id="email" name="email" class="form-control"
                            autocomplete="new-email">
                    </div>
                    <div class="mb-3">
                        <label>Password</label>
                        <input type="password" id="password" name="password" class="form-control"
                            autocomplete="new-password">
                    </div>
                    <button class="btn btn-primary w-100">
                        Login
                    </button>
                </form>
            </div>
        </div>
    </div>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.5/dist/jquery.validate.min.js"></script>
    <script>
        function fillCredentials() {
            document.getElementById('email').value = @json($email);
            document.getElementById('password').value = @json($password);
        }

        $(document).ready(function() {
            $("#loginForm").validate({
                rules: {
                    email: {
                        required: true,
                        email: true
                    },
                    password: {
                        required: true,
                        minlength: 6
                    }
                },
                messages: {
                    email: {
                        required: "Please enter email",
                        email: "Enter a valid email"
                    },
                    password: {
                        required: "Please enter password",
                        minlength: "Password must be at least 6 characters"
                    }
                },
                errorElement: "span",
                errorClass: "text-danger",
                highlight: function(element) {
                    $(element).addClass("is-invalid");
                },
                unhighlight: function(element) {
                    $(element).removeClass("is-invalid");
                }
            });
        });
    </script>
</body>

</html>
