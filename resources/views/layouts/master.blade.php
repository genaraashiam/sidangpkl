<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Kanyaah Studio</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- 🔥 Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        body {
            background-color: #f1f5f9;
        }

        .navbar {
            background-color: #1f5673;
        }

        .navbar-brand {
            color: #fff !important;
            font-weight: 600;
        }

        .content {
            margin-left: 260px;
            padding: 25px;
        }

        /* 🔥 biar tampilan halus */
        .card {
            border-radius: 15px;
        }
    </style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar px-3">
    <span class="navbar-brand">
        <i class="fa fa-layer-group me-2"></i> Kanyaah Studio
    </span>
</nav>

<!-- SIDEBAR -->
@include('layouts.sidebar')

<!-- CONTENT -->
<div class="content">
    @yield('content')
</div>

<!-- SweetAlert -->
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

</body>
</html>