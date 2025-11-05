<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Produk | Not So Fresh Store 🍏</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@400;600&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Fredoka', sans-serif;
            background: linear-gradient(to bottom right, #a8e6ff, #d2ffd6);
            color: #333;
            min-height: 100vh;
        }

        .navbar {
            background-color: #ff5f7e !important;
        }

        .navbar-brand {
            color: #fff !important;
            font-weight: 600;
        }

        .btn-logout {
            background-color: #00c57a;
            color: #fff;
            border-radius: 20px;
            border: none;
            padding: 8px 20px;
        }

        .btn-logout:hover {
            background-color: #009a61;
        }

        h2 {
            color: #ff356a;
            font-weight: 600;
        }

        .price {
            color: #00c57a;
            font-weight: 600;
            font-size: 1.4rem;
        }

        .img-fluid {
            border-radius: 20px;
            box-shadow: 0px 8px 20px rgba(0,0,0,0.1);
            transition: transform 0.3s ease;
        }

        .img-fluid:hover {
            transform: scale(1.03);
        }

        .btn-confirm {
            background-color: #00c57a;
            border: none;
            border-radius: 25px;
            color: white;
            font-weight: 600;
            padding: 10px 20px;
            transition: 0.3s;
        }

        .btn-confirm:hover {
            background-color: #009a61;
        }

        .btn-back {
            border-radius: 25px;
            color: #555;
            border-color: #ccc;
        }

        footer {
            text-align: center;
            color: #777;
            margin-top: 60px;
            font-size: 14px;
        }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg">
    <div class="container">
        <a class="navbar-brand" href="{{ route('produk') }}">🍎 Not So Fresh Store</a>
        <div class="d-flex">
            <a href="{{ route('logout') }}" class="btn btn-logout">Logout</a>
        </div>
    </div>
</nav>

<!-- Konten -->
<div class="container mt-5">
    <div class="row align-items-center">
        <div class="col-md-5 text-center">
            <img src="{{ asset($detail['foto']) }}" alt="{{ $detail['nama'] }}" class="img-fluid rounded shadow">
        </div>

        <div class="col-md-7 mt-4 mt-md-0">
            <h2>{{ $detail['nama'] }}</h2>
            <div class="price mb-3">{{ $detail['harga'] }}</div>
            <p class="mt-3">{{ $detail['deskripsi'] }}</p>

            <div class="mt-4">
                <button class="btn btn-confirm me-2">✅ Konfirmasi Pembelian</button>
                <a href="{{ route('produk') }}" class="btn btn-back">⬅️ Kembali ke Produk</a>
            </div>
        </div>
    </div>
</div>

<footer>
    <p>&copy; 2025 Not So Fresh Store | Desain oleh tteomie 🍏</p>
</footer>

</body>
</html>
