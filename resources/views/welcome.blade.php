<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VERONIKA Fashion - Toko Online Terpercaya</title>
    <link rel="icon" type="image/png+xml" href="/images/icon.png">
    <link rel="shortcut icon" type="image/png+xml" href="/images/icon.png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --primary: #6366f1;
            --primary-dark: #4f46e5;
            --secondary: #64748b;
            --success: #14b8a6;
            --danger: #f43f5e;
            --warning: #eab308;
            --light: #f8fafc;
            --border: #e2e8f0;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f8fafc;
            animation: fadeIn 0.6s ease-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }
            to {
                opacity: 1;
            }
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Navbar */
        .navbar {
            background: white;
            border-bottom: 1px solid var(--border);
            padding: 1rem 2rem;
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        }

        .navbar-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            max-width: 1400px;
            margin: 0 auto;
        }

        .navbar-brand {
            font-weight: 700;
            font-size: 1.5rem;
            color: var(--primary);
            text-decoration: none;
        }

        .navbar-actions {
            display: flex;
            gap: 1rem;
        }

        .btn {
            padding: 0.625rem 1.25rem;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 500;
            text-decoration: none;
            font-size: 0.95rem;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            transition: all 0.3s;
        }

        .btn-primary {
            background: var(--primary);
            color: white;
        }

        .btn-primary:hover {
            background: var(--primary-dark);
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(99, 102, 241, 0.3);
        }

        .btn-outline {
            background: transparent;
            color: var(--primary);
            border: 2px solid var(--primary);
        }

        .btn-outline:hover {
            background: var(--primary);
            color: white;
            transform: translateY(-3px);
        }

        /* Hero Section */
        .hero {
            background: linear-gradient(135deg, rgba(151, 152, 236, 0.22) 0%, rgba(192, 172, 238, 0.42) 50%, rgba(243, 177, 210, 0.55) 100%),
                        url('/images/hero-bg.png') center/cover no-repeat;
            background-attachment: fixed;
            color: white;
            padding: 120px 20px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.3);
            z-index: 0;
        }

        .hero-content {
            max-width: 700px;
            margin: 0 auto;
            position: relative;
            z-index: 2;
        }

        .hero h1 {
            font-size: 3.5rem;
            margin-bottom: 1rem;
            font-weight: 900;
            letter-spacing: -0.5px;
        }

        .hero p {
            font-size: 1.2rem;
            opacity: 0.95;
            margin-bottom: 2rem;
            line-height: 1.8;
        }

        .hero-buttons {
            display: flex;
            gap: 1rem;
            justify-content: center;
            flex-wrap: wrap;
        }

        .btn-white {
            background: white;
            color: var(--primary);
            font-weight: 600;
        }

        .btn-white:hover {
            background: #f0f0f0;
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
            transform: translateY(-3px);
        }

        /* Features Section */
        .features {
            max-width: 1200px;
            margin: 80px auto;
            padding: 0 20px;
        }

        .features h2 {
            text-align: center;
            font-size: 2.5rem;
            margin-bottom: 3rem;
            color: #1f2937;
            font-weight: 900;
            letter-spacing: -0.5px;
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
        }

        .feature-card {
            background: white;
            padding: 2rem;
            border-radius: 12px;
            text-align: center;
            box-shadow: 0 1px 3px rgba(0,0,0,0.08);
            transition: all 0.3s;
        }

        .feature-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 16px rgba(0,0,0,0.12);
        }

        .feature-icon {
            width: 70px;
            height: 70px;
            background: linear-gradient(135deg, #6366f1 0%, #ec4899 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
            color: white;
            margin: 0 auto 1rem;
            box-shadow: 0 4px 15px rgba(99, 102, 241, 0.3);
        }

        .feature-card h3 {
            color: #1f2937;
            margin-bottom: 0.75rem;
        }

        .feature-card p {
            color: var(--secondary);
            line-height: 1.6;
        }

        /* CTA Section */
        .cta {
            background: linear-gradient(135deg, rgba(99, 102, 241, 0.75) 0%, rgba(139, 92, 246, 0.75) 50%, rgba(236, 72, 153, 0.75) 100%),
                        url('/images/hero-bg.png') center/cover no-repeat;
            background-attachment: fixed;
            color: white;
            padding: 80px 20px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .cta::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.3);
            z-index: 0;
        }

        .cta h2 {
            font-size: 2.5rem;
            margin-bottom: 1rem;
            font-weight: 900;
            position: relative;
            z-index: 1;
        }

        .cta p {
            font-size: 1.1rem;
            opacity: 0.95;
            margin-bottom: 2rem;
            position: relative;
            z-index: 1;
        }

        /* Footer */
        .footer {
            background: #1f2937;
            color: #d1d5db;
            padding: 40px 20px;
            text-align: center;
            margin-top: 60px;
        }

        .footer-content {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            text-align: left;
            margin-bottom: 2rem;
        }

        .footer-section h4 {
            color: white;
            margin-bottom: 1rem;
        }

        .footer-section a {
            color: #d1d5db;
            text-decoration: none;
            display: block;
            margin-bottom: 0.5rem;
            transition: color 0.3s;
        }

        .footer-section a:hover {
            color: white;
        }

        .footer-bottom {
            border-top: 1px solid #374151;
            padding-top: 2rem;
            color: #9ca3af;
        }

        @media (max-width: 768px) {
            .hero {
                background-attachment: scroll;
                padding: 80px 20px;
            }

            .hero h1 {
                font-size: 2.5rem;
            }

            .hero p {
                font-size: 1rem;
            }

            .hero-buttons {
                flex-direction: column;
                align-items: center;
            }

            .features-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="navbar-content">
            <a href="/" class="navbar-brand">
                <i class="fas fa-store"></i> VERONIKA Fashion
            </a>
            <div class="navbar-actions">
                <a href="/login" class="btn btn-outline">
                    <i class="fas fa-sign-in-alt"></i> Login
                </a>
                <a href="/register" class="btn btn-primary">
                    <i class="fas fa-user-plus"></i> Daftar
                </a>
            </div>
        </div>
    </nav>

    <section class="hero">
        <div class="hero-content">
            <h1>Belanja Online Mudah & Terpercaya</h1>
            <p>Temukan koleksi produk berkualitas tinggi dengan harga terbaik. Pengiriman cepat ke seluruh Indonesia!</p>
            <div class="hero-buttons">
                <a href="/shop" class="btn btn-white">
                    <i class="fas fa-shopping-bag"></i> Mulai Belanja
                </a>
                <a href="/shop" class="btn btn-outline" style="color: white; border-color: white;">
                    <i class="fas fa-shopping-bag"></i> Lihat Produk
                </a>
            </div>
        </div>
    </section>

    <!-- Products Section -->
    <section class="features" style="margin-bottom: 100px;">
        <h2>Koleksi Produk Unggulan</h2>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 2rem;">
            @if(isset($products) && $products->count() > 0)
                @foreach($products as $product)
                    <div style="background: white; border-radius: 16px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.08); transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); border: 1px solid var(--border); cursor: pointer; position: relative;">
                        <div style="width: 100%; height: 220px; background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%); display: flex; align-items: center; justify-content: center; overflow: hidden; position: relative;">
                            @if($product->gambar)
                                <img src="{{ asset('gambar/' . $product->gambar) }}" alt="{{ $product->nama_produk }}" 
                                    style="width: 100%; height: 100%; object-fit: cover; transition: transform 0.3s;">
                            @else
                                <i class="fas fa-image" style="font-size: 3.5rem; color: #cbd5e1;"></i>
                            @endif
                        </div>
                        <div style="padding: 1.75rem;">
                            <h3 style="font-size: 1.05rem; color: #1f2937; margin-bottom: 0.5rem; font-weight: 700;">{{ Str::limit($product->nama_produk, 30) }}</h3>
                            <p style="color: var(--secondary); font-size: 0.9rem; margin-bottom: 1rem; height: 2.7rem; overflow: hidden; line-height: 1.4;">{{ Str::limit($product->deskripsi, 60) }}</p>
                            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
                                <span style="font-size: 1.3rem; font-weight: 800; background: linear-gradient(135deg, #6366f1, #ec4899); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">
                                    Rp {{ number_format($product->harga, 0, ',', '.') }}
                                </span>
                                <span style="background: var(--success); color: white; padding: 0.35rem 0.75rem; border-radius: 8px; font-size: 0.85rem; font-weight: 600;">
                                    {{ $product->stok }} stok
                                </span>
                            </div>
                            <a href="/shop" style="width: 100%; display: block; background: var(--primary); color: white; padding: 0.75rem; border-radius: 10px; text-align: center; text-decoration: none; font-weight: 600; transition: all 0.3s; border: none; cursor: pointer;">Lihat Detail</a>
                        </div>
                    </div>
                @endforeach
            @else
                <div style="grid-column: 1/-1; text-align: center; padding: 2rem; color: var(--secondary);">
                    <p>Produk tidak tersedia saat ini</p>
                </div>
            @endif
        </div>
    </section>

    <section class="features">
        <h2>Mengapa Memilih VERONIKA Fashion?</h2>
        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-check-circle"></i>
                </div>
                <h3>Produk Berkualitas</h3>
                <p>Semua produk telah melalui proses seleksi ketat untuk memastikan kualitas terbaik</p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-truck"></i>
                </div>
                <h3>Pengiriman Cepat</h3>
                <p>Garansi pengiriman tepat waktu ke seluruh Indonesia dengan berbagai pilihan kurir</p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-shield-alt"></i>
                </div>
                <h3>Aman & Terpercaya</h3>
                <p>Transaksi aman dengan jaminan uang kembali 100% jika produk tidak sesuai</p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-headset"></i>
                </div>
                <h3>Customer Service</h3>
                <p>Tim support 24/7 siap membantu menjawab pertanyaan dan menyelesaikan masalah Anda</p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-percent"></i>
                </div>
                <h3>Promo Menarik</h3>
                <p>Dapatkan diskon eksklusif dan penawaran spesial setiap hari untuk member setia</p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-star"></i>
                </div>
                <h3>Rating Tinggi</h3>
                <p>Dipercaya oleh ribuan pelanggan dengan rating 4.9 dari 5 bintang</p>
            </div>
        </div>
    </section>

    <section class="cta">
        <h2>Siap Mulai Belanja?</h2>
        <p>Daftarkan akun sekarang dan dapatkan bonus welcome voucher senilai Rp 50.000</p>
        <a href="/register" class="btn btn-white">Daftar Sekarang</a>
    </section>

    @include('components.footer')
</body>
</html>