<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Produk | Not So Fresh Store 🍎</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@400;600&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Fredoka', sans-serif;
            background: linear-gradient(to bottom, #a8e6ff 0%, #d2ffd6 100%);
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

        .card {
            border: none;
            border-radius: 20px;
            background-color: #fff8f8;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0px 10px 20px rgba(0,0,0,0.1);
        }

        .card-img-top {
            border-top-left-radius: 20px;
            border-top-right-radius: 20px;
            height: 200px;
            object-fit: cover;
        }

        .card-title {
            color: #ff5f7e;
            font-weight: 600;
        }

        .btn-beli {
            background-color: #00c57a;
            border: none;
            border-radius: 25px;
            color: white;
            font-weight: 600;
            padding: 8px 18px;
            transition: 0.3s;
        }

        .btn-beli:hover {
            background-color: #009a61;
        }

        footer {
            text-align: center;
            color: #777;
            margin-top: 40px;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand" href="{{ route('beranda') }}">🍏 Not So Fresh Store</a>
            <div class="d-flex">
                <a href="{{ route('logout') }}" class="btn btn-logout">Logout</a>
            </div>
        </div>
    </nav>

    <!-- Konten -->
    <div class="container mt-5">
        <h2 class="text-center mb-4">✨ Koleksi Produk Lucu Kami ✨</h2>
        <p class="text-center text-muted mb-5">Temukan aksesoris yang akan memilihmu <b>"Not So Fresh "</b> hanya di sini!</p>

        <div class="row justify-content-center">
            @foreach($produk as $item)
                <div class="col-md-3 col-sm-6 mb-4">
                    <div class="card shadow-sm">
                        <img src="{{ asset($item['foto']) }}" class="card-img-top" alt="{{ $item['nama'] }}">
                        <div class="card-body text-center">
                            <h5 class="card-title">{{ $item['nama'] }}</h5>
                            <p class="card-text text-muted mb-2">{{ $item['harga'] }}</p>
                            <a href="{{ route('produk.detail', $item['id']) }}" class="btn btn-beli">🍎 Beli Sekarang</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <footer>
        <p>&copy; 2025 Not So Fresh Store | Desain oleh tteomie 🍏</p>
    </footer>
</body>
</html>
