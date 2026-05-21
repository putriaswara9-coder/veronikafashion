<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - VERONIKA Fashion</title>
    <link rel="icon" type="image/png+xml" href="{{ asset('images/icon.png') }}">
    <link rel="shortcut icon" type="image/png+xml" href="{{ asset('images/icon.png') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, rgba(122, 144, 243, 0.7) 0%, rgba(152, 101, 202, 0.7) 100%), url('/images/warehouse-bg.png');
            background-size: cover;
            background-position: center;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .container {
            display: grid;
            grid-template-columns: 1fr 1fr;
            width: 90%;
            max-width: 1000px;
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
        }

        .left-side {
            background: linear-gradient(135deg, rgba(139, 157, 238, 0.54) 0%, rgba(205, 169, 240, 0.43) 100%), url('/images/warehouse-bg.png');
            background-size: cover;
            background-position: center;
            color: white;
            padding: 60px 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .left-side h1 {
            font-size: 2.5rem;
            margin-bottom: 1rem;
        }

        .left-side p {
            font-size: 1rem;
            opacity: 0.9;
            line-height: 1.6;
            margin-bottom: 1rem;
        }

        .features {
            margin-top: 2rem;
        }

        .feature {
            display: flex;
            gap: 1rem;
            margin-bottom: 1rem;
            align-items: flex-start;
        }

        .feature i {
            font-size: 1.5rem;
            margin-top: 0.25rem;
            flex-shrink: 0;
        }

        .right-side {
            padding: 60px 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        label {
            display: block;
            margin-bottom: 0.5rem;
            color: #1f2937;
            font-weight: 500;
            font-size: 0.9rem;
        }

        input {
            width: 100%;
            padding: 0.875rem;
            border: 2px solid #e5e7eb;
            border-radius: 8px;
            font-size: 1rem;
            transition: all 0.3s;
        }

        input:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        .btn-login {
            width: 100%;
            padding: 1rem;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.3s;
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(102, 126, 234, 0.3);
        }

        .register-link {
            text-align: center;
            margin-top: 1.5rem;
            color: #64748b;
        }

        .register-link a {
            color: #667eea;
            text-decoration: none;
            font-weight: 600;
        }

        .register-link a:hover {
            text-decoration: underline;
        }

        .error-message {
            color: #ef4444;
            font-size: 0.875rem;
            margin-top: 0.25rem;
        }

        .alert {
            padding: 1rem;
            background: #fee2e2;
            color: #991b1b;
            border-radius: 8px;
            margin-bottom: 1rem;
            border-left: 4px solid #ef4444;
        }

        @media (max-width: 768px) {
            .container {
                grid-template-columns: 1fr;
            }

            .left-side {
                padding: 40px 20px;
                display: none;
            }

            .right-side {
                padding: 40px 20px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="left-side">
            <h1><i class="fas fa-store"></i> VERONIKA Fashion</h1>
            <p>Platform belanja online terpercaya dengan koleksi produk pilihan berkualitas tinggi.</p>
            
            <div class="features">
                <div class="feature">
                    <i class="fas fa-check-circle"></i>
                    <div>
                        <strong>Produk Berkualitas</strong>
                        <p style="font-size: 0.9rem; opacity: 0.8; margin-top: 0.25rem;">Semua produk telah melalui proses seleksi ketat</p>
                    </div>
                </div>
                <div class="feature">
                    <i class="fas fa-truck"></i>
                    <div>
                        <strong>Pengiriman Cepat</strong>
                        <p style="font-size: 0.9rem; opacity: 0.8; margin-top: 0.25rem;">Garansi pengiriman tepat waktu ke seluruh Indonesia</p>
                    </div>
                </div>
                <div class="feature">
                    <i class="fas fa-shield-alt"></i>
                    <div>
                        <strong>Aman & Terpercaya</strong>
                        <p style="font-size: 0.9rem; opacity: 0.8; margin-top: 0.25rem;">Transaksi aman dengan jaminan uang kembali</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="right-side">
            <h2 style="color: #1f2937; margin-bottom: 2rem;">Login</h2>

            @if ($errors->any())
                <div class="alert">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            @if (session('error'))
                <div class="alert">{{ session('error') }}</div>
            @endif

            <form method="POST" action="/login">
                @csrf

                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus>
                    @error('email')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required>
                    @error('password')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>

                <button type="submit" class="btn-login">Login</button>

                <div class="register-link">
                    Belum punya akun? <a href="/register">Daftar di sini</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>