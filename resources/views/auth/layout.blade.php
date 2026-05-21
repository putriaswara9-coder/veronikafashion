<!DOCTYPE html>
<html>
<head>
    <title>Toko Baju</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <a href="/dashboard" class="navbar-brand">
            TOKO BAJU
        </a>

        <a href="/logout" class="btn btn-danger">
            Logout
        </a>
    </div>
</nav>

<div class="container mt-5">
    @yield('content')
</div>

</body>
</html>