<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login | Not So Fresh Store 🍏</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@400;600&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Fredoka', sans-serif;
            background: linear-gradient(to bottom right, #a8e6ff, #d2ffd6);
            color: #333;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .card {
            border: none;
            border-radius: 20px;
            background-color: #fff8f8;
            box-shadow: 0px 8px 20px rgba(0,0,0,0.1);
        }

        .card-header {
            background: linear-gradient(90deg, #ff5f7e, #ff9cae);
            border-top-left-radius: 20px;
            border-top-right-radius: 20px;
        }

        .card-header h4 {
            font-weight: 600;
            color: #fff;
        }

        .form-control {
            border-radius: 15px;
            padding: 10px 15px;
        }

        .btn-login {
            background-color: #00c57a;
            border: none;
            color: white;
            border-radius: 25px;
            padding: 10px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-login:hover {
            background-color: #009a61;
        }

        .apple-icon {
            width: 90px;
            margin-bottom: 15px;
            animation: float 3s ease-in-out infinite;
        }

        @keyframes float {
            0% { transform: translateY(0); }
            50% { transform: translateY(-8px); }
            100% { transform: translateY(0); }
        }

        .card-footer {
            background-color: transparent;
            font-size: 14px;
            color: #777;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-4">
                <div class="card shadow-lg">
                    <div class="card-header text-center">
                        <img src="{{ asset('images/clouds.jpg') }}" alt="Apple Icon" class="apple-icon">
                        <h4>Login ke Not So Fresh Store</h4>
                    </div>
                    <div class="card-body">
                        @if(session('error'))
                            <div class="alert alert-danger">{{ session('error') }}</div>
                        @endif
                        <form action="{{ route('login.process') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label">Username</label>
                                <input type="text" name="username" class="form-control" placeholder="Masukkan username" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Password</label>
                                <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
                            </div>
                            <div class="d-grid">
                                <button type="submit" class="btn btn-login">🍎 Login Sekarang</button>
                            </div>
                        </form>
                    </div>
                    <div class="card-footer text-center">
                        <small>Gunakan <b>admin</b> / <b>12345</b> untuk masuk</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
