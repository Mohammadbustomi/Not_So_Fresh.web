<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Beranda | Not So Fresh Store 🍎</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@400;600&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Fredoka', sans-serif;
            background: linear-gradient(to bottom, #a8e6ff 0%, #d2ffd6 100%);
            background image: url('{{asset('images/clouds.jpg')}}');
            color: #333;
            min-height: 100vh;
        }

        .navbar {
            background-color: #ff5f7e !important;
        }

        .navbar-brand {
            font-weight: 600;
            color: #fff !important;
        }

        h1 {
            font-weight: 600;
            color: #ff356a;
        }

        .lead {
            color: #4b4b4b;
        }

        .btn-login {
            background-color: #00c57a;
            color: #fff;
            border: none;
            border-radius: 25px;
            padding: 10px 25px;
            transition: 0.3s;
        }

        .btn-login:hover {
            background-color: #009a61;
        }

        .hero-img {
            margin-top: 40px;
            width: 220px;
            filter: drop-shadow(0px 5px 10px rgba(0, 0, 0, 0.2));
            animation: float 3s ease-in-out infinite;
        }

        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
            100% { transform: translateY(0px); }
        }

        footer {
            margin-top: 60px;
            color: #777;
            font-size: 14px;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg">
    <div class="container">
        <a class="navbar-brand" href="{{ route('beranda') }}">🍏 Not So Fresh Store</a>
        <div class="d-flex">
            <a href="{{ route('login') }}" class="btn btn-login">Login</a>
        </div>
    </div>
</nav>

<div class="container text-center mt-5">
    <h1>Selamat Datang di Not So Fresh Store!</h1>
    <p class="lead">Temukan koleksi produk lucu dan berwarna ala "Not So Fresh".</p>

    <img src="{{ asset('images/clouds.jpg') }}" alt="Not So Fresh Apple" class="hero-img">

    <div class="mt-4">
        <a href="{{ route('produk') }}" class="btn btn-login">Lihat Produk 🍎</a>
    </div>
</div>

<footer class="text-center">
    <p>&copy; 2025 Not So Fresh Store by tteomie</p>
</footer>

</body>
</html>
