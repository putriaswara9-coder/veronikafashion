<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin</title>

    <!-- Bootstrap CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f4f6f9;
        }

        .card-menu {
            transition: 0.3s;
            border-radius: 15px;
        }

        .card-menu:hover {
            transform: scale(1.05);
        }

        .header {
            background: #0d6efd;
            color: white;
            padding: 20px;
            border-radius: 0 0 20px 20px;
            text-align: center;
        }
    </style>
</head>
<body>

<div class="header">
    <h2>👑 Dashboard Admin</h2>
    <p>Selamat datang di panel admin</p>
</div>

<div class="container mt-5">

    <div class="row g-4">

        <!-- Produk -->
        <div class="col-md-3">
            <div class="card card-menu shadow">
                <div class="card-body text-center">
                    <h5>📦 Produk</h5>
                    <a href="/products" class="btn btn-primary btn-sm mt-2">Kelola</a>
                </div>
            </div>
        </div>

        <!-- Kategori -->
        <div class="col-md-3">
            <div class="card card-menu shadow">
                <div class="card-body text-center">
                    <h5>📂 Kategori</h5>
                    <a href="/categories" class="btn btn-success btn-sm mt-2">Kelola</a>
                </div>
            </div>
        </div>

        <!-- Transaksi -->
        <div class="col-md-3">
            <div class="card card-menu shadow">
                <div class="card-body text-center">
                    <h5>💰 Transaksi</h5>
                    <a href="#" class="btn btn-warning btn-sm mt-2">Lihat</a>
                </div>
            </div>
        </div>

        <!-- User -->
        <div class="col-md-3">
            <div class="card card-menu shadow">
                <div class="card-body text-center">
                    <h5>👤 Pelanggan</h5>
                    <a href="#" class="btn btn-danger btn-sm mt-2">Data</a>
                </div>
            </div>
        </div>

    </div>

    <div class="text-center mt-5">
        <a href="/logout" class="btn btn-dark">Logout</a>
    </div>

</div>

</body>
</html>