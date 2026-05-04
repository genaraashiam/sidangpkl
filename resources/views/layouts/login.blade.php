<!DOCTYPE html>
<html>
<head>
    <title>Login Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #1f5673; /* 🔥 sama dengan sidebar */
            height: 100vh;
        }

        .login-card {
            border-radius: 20px;
            background: #e9ecef;
        }

        .btn-primary {
            background-color: #1f5673;
            border: none;
            border-radius: 10px;
        }

        .btn-primary:hover {
            background-color: #17465d;
        }

        .form-control {
            border-radius: 10px;
        }

        .logo {
            width: 35px;
        }
    </style>
</head>

<body class="d-flex align-items-center">

<div class="container">
    <div class="col-md-4 mx-auto">

        <div class="card shadow login-card">
            <div class="card-body p-4">

                <!-- LOGO + TITLE -->
                <div class="d-flex align-items-center justify-content-center mb-4">
                    <img src="{{ asset('image/kanyaahlogo.jpg') }}" class="logo me-2">
                    <h4 class="text-primary mb-0">Login Admin</h4>
                </div>

                <form action="/login" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label>Password</label>
                        <input type="password" id="password" name="password" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <input type="checkbox" onclick="togglePassword()"> Show Password
                    </div>

                    <button class="btn btn-primary w-100 mt-2">Login</button>
                </form>

            </div>
        </div>

    </div>
</div>

{{-- SWEETALERT --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
@if (session('success'))
Swal.fire({
    icon: "success",
    title: "Berhasil",
    text: "{{ session('success') }}",
});
@elseif (session('error'))
Swal.fire({
    icon: "error",
    title: "Gagal!",
    text: "{{ session('error') }}",
});
@endif
</script>

<script>
function togglePassword() {
    var x = document.getElementById("password");
    x.type = (x.type === "password") ? "text" : "password";
}
</script>

</body>
</html>