<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KBS Mart - Koperasi Bina Sejahtera</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            overflow-x: hidden;
            color: #333;
        }

        /* Header & Navigation */
        header {
            background: linear-gradient(135deg, #D32F2F 0%, #B71C1C 100%);
            color: white;
            padding: 1rem 0;
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        nav {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 2rem;
        }

        .logo-section {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .logo-placeholder {
            width: 50px;
            height: 50px;
            background: white;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            color: #D32F2F;
            font-size: 1.2rem;
        }

        .brand-text h1 {
            font-size: 1.5rem;
            font-weight: 700;
        }

        .brand-text p {
            font-size: 0.75rem;
            opacity: 0.9;
        }

        .nav-links {
            display: flex;
            gap: 2rem;
            list-style: none;
        }

        .nav-links a {
            color: white;
            text-decoration: none;
            font-weight: 500;
            transition: opacity 0.3s;
        }

        .nav-links a:hover {
            opacity: 0.8;
        }

        .login-btn {
            background: white;
            color: #D32F2F;
            padding: 0.7rem 1.5rem;
            border-radius: 25px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s;
        }

        .login-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(255,255,255,0.3);
        }

        /* Hero Section */
        .hero {
            margin-top: 80px;
            background: linear-gradient(135deg, #D32F2F 0%, #B71C1C 100%);
            color: white;
            padding: 5rem 2rem;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .hero::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -10%;
            width: 500px;
            height: 500px;
            background: rgba(255,255,255,0.1);
            border-radius: 50%;
        }

        .hero::after {
            content: '';
            position: absolute;
            bottom: -30%;
            left: -5%;
            width: 400px;
            height: 400px;
            background: rgba(255,255,255,0.08);
            border-radius: 50%;
        }

        .hero-content {
            max-width: 800px;
            margin: 0 auto;
            position: relative;
            z-index: 1;
        }

        .hero h2 {
            font-size: 3rem;
            margin-bottom: 1rem;
            animation: fadeInUp 0.8s ease-out;
        }

        .hero p {
            font-size: 1.2rem;
            margin-bottom: 2rem;
            opacity: 0.95;
            animation: fadeInUp 1s ease-out;
        }

        .hero-stats {
            display: flex;
            justify-content: center;
            gap: 3rem;
            margin-top: 3rem;
            flex-wrap: wrap;
        }

        .stat-item {
            text-align: center;
            animation: fadeInUp 1.2s ease-out;
        }

        .stat-number {
            font-size: 2.5rem;
            font-weight: 700;
            display: block;
        }

        .stat-label {
            font-size: 0.9rem;
            opacity: 0.9;
        }

        /* Categories Section */
        .categories {
            padding: 5rem 2rem;
            background: #f5f5f5;
        }

        .section-title {
            text-align: center;
            font-size: 2.5rem;
            color: #D32F2F;
            margin-bottom: 3rem;
        }

        .category-grid {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
        }

        .category-card {
            background: white;
            padding: 2rem;
            border-radius: 15px;
            text-align: center;
            transition: all 0.3s;
            cursor: pointer;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }

        .category-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 12px 24px rgba(211,47,47,0.2);
        }

        .category-icon {
            font-size: 3rem;
            margin-bottom: 1rem;
        }

        .category-card h3 {
            color: #D32F2F;
            margin-bottom: 0.5rem;
        }

        .category-card p {
            color: #666;
            font-size: 0.9rem;
        }

        /* Features Section */
        .features {
            padding: 5rem 2rem;
            background: white;
        }

        .features-grid {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 3rem;
        }

        .feature-item {
            text-align: center;
            padding: 2rem;
        }

        .feature-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #D32F2F 0%, #B71C1C 100%);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            margin: 0 auto 1.5rem;
            box-shadow: 0 4px 12px rgba(211,47,47,0.3);
        }

        .feature-item h3 {
            color: #D32F2F;
            margin-bottom: 1rem;
        }

        .feature-item p {
            color: #666;
            line-height: 1.6;
        }

        /* About Section */
        .about {
            padding: 5rem 2rem;
            background: linear-gradient(135deg, #D32F2F 0%, #B71C1C 100%);
            color: white;
        }

        .about-content {
            max-width: 900px;
            margin: 0 auto;
            text-align: center;
        }

        .about-content h2 {
            font-size: 2.5rem;
            margin-bottom: 1.5rem;
        }

        .about-content p {
            font-size: 1.1rem;
            line-height: 1.8;
            opacity: 0.95;
        }

        .school-badge {
            display: inline-block;
            background: rgba(255,255,255,0.2);
            padding: 0.5rem 1.5rem;
            border-radius: 25px;
            margin-top: 2rem;
            font-weight: 600;
        }

        /* Footer */
        footer {
            background: #1a1a1a;
            color: white;
            padding: 3rem 2rem 1rem;
        }

        .footer-content {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 3rem;
            margin-bottom: 2rem;
        }

        .footer-section h3 {
            color: #D32F2F;
            margin-bottom: 1rem;
        }

        .footer-section p, .footer-section a {
            color: #ccc;
            text-decoration: none;
            display: block;
            margin-bottom: 0.5rem;
            line-height: 1.6;
        }

        .footer-section a:hover {
            color: #D32F2F;
        }

        .footer-bottom {
            text-align: center;
            padding-top: 2rem;
            border-top: 1px solid #333;
            color: #999;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Responsive */
        @media (max-width: 768px) {
            .nav-links {
                display: none;
            }

            .hero h2 {
                font-size: 2rem;
            }

            .hero-stats {
                gap: 1.5rem;
            }

            .section-title {
                font-size: 2rem;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header>
        <nav>
            <div class="logo-section">
                <div class="logo-placeholder">KBS</div>
                <div class="brand-text">
                    <h1>KBS Mart</h1>
                    <p>Koperasi Bina Sejahtera</p>
                </div>
            </div>
            <ul class="nav-links">
                <li><a href="#home">Beranda</a></li>
                <li><a href="#kategori">Kategori</a></li>
                <li><a href="#layanan">Layanan</a></li>
                <li><a href="#tentang">Tentang</a></li>
            </ul>
            <a href="/login" class="login-btn">Login Kasir</a>
        </nav>
    </header>

    <!-- Hero Section -->
    <section class="hero" id="home">
        <div class="hero-content">
            <h2>Selamat Datang di KBS Mart</h2>
            <p>Solusi belanja lengkap untuk kebutuhan siswa SMK Plus Pelita Nusantara Bogor. Dari seragam, ATK, hingga makanan & minuman favorit!</p>
            
            <div class="hero-stats">
                <div class="stat-item">
                    <span class="stat-number">500+</span>
                    <span class="stat-label">Produk Tersedia</span>
                </div>
                <div class="stat-item">
                    <span class="stat-number">100%</span>
                    <span class="stat-label">Terpercaya</span>
                </div>
                <div class="stat-item">
                    <span class="stat-number">24/7</span>
                    <span class="stat-label">Layanan Terbaik</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Categories Section -->
    <section class="categories" id="kategori">
        <h2 class="section-title">Kategori Produk Kami</h2>
        <div class="category-grid">
            <div class="category-card">
                <div class="category-icon">👔</div>
                <h3>Atribut Seragam</h3>
                <p>Seragam lengkap, dasi, topi, ikat pinggang, dan perlengkapan sekolah lainnya</p>
            </div>
            <div class="category-card">
                <div class="category-icon">✏️</div>
                <h3>Alat Tulis Kantor</h3>
                <p>Pulpen, pensil, buku tulis, penggaris, dan kebutuhan ATK lengkap</p>
            </div>
            <div class="category-card">
                <div class="category-icon">🍔</div>
                <h3>Makanan</h3>
                <p>Berbagai pilihan makanan ringan, roti, dan makanan siap saji</p>
            </div>
            <div class="category-card">
                <div class="category-icon">🥤</div>
                <h3>Minuman</h3>
                <p>Minuman segar, air mineral, susu, dan berbagai minuman favorit</p>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features" id="layanan">
        <h2 class="section-title">Keunggulan KBS Mart</h2>
        <div class="features-grid">
            <div class="feature-item">
                <div class="feature-icon">💳</div>
                <h3>Sistem Kasir Modern</h3>
                <p>Transaksi cepat dan akurat dengan sistem kasir digital yang terintegrasi</p>
            </div>
            <div class="feature-item">
                <div class="feature-icon">💰</div>
                <h3>Harga Terjangkau</h3>
                <p>Harga khusus untuk siswa dengan kualitas produk terjamin</p>
            </div>
            <div class="feature-item">
                <div class="feature-icon">📦</div>
                <h3>Stok Lengkap</h3>
                <p>Produk selalu tersedia dengan manajemen stok yang baik</p>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section class="about" id="tentang">
        <div class="about-content">
            <h2>Tentang KBS Mart</h2>
            <p>
                KBS Mart (Koperasi Bina Sejahtera Market) adalah koperasi sekolah yang melayani seluruh kebutuhan siswa 
                SMK Plus Pelita Nusantara Bogor. Kami berkomitmen untuk menyediakan produk berkualitas dengan harga terjangkau, 
                mulai dari atribut seragam, alat tulis kantor, hingga berbagai pilihan makanan dan minuman.
            </p>
            <p style="margin-top: 1.5rem;">
                Dengan sistem kasir modern berbasis web, kami memastikan setiap transaksi berjalan cepat, aman, dan tercatat dengan baik.
            </p>
            <div class="school-badge">🎓 SMK Plus Pelita Nusantara Bogor</div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="footer-content">
            <div class="footer-section">
                <h3>KBS Mart</h3>
                <p>Koperasi Bina Sejahtera Market</p>
                <p>SMK Plus Pelita Nusantara Bogor</p>
            </div>
            <div class="footer-section">
                <h3>Kategori</h3>
                <a href="#">Atribut Seragam</a>
                <a href="#">Alat Tulis Kantor</a>
                <a href="#">Makanan</a>
                <a href="#">Minuman</a>
            </div>
            <div class="footer-section">
                <h3>Layanan</h3>
                <a href="#">Sistem Kasir</a>
                <a href="#">Manajemen Stok</a>
                <a href="#">Laporan Transaksi</a>
            </div>
            <div class="footer-section">
                <h3>Kontak</h3>
                <p>📍 Bogor, Jawa Barat</p>
                <p>📧 info@kbsmart.sch.id</p>
                <p>📞 (021) xxxx-xxxx</p>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2024 KBS Mart - Koperasi Bina Sejahtera. All Rights Reserved.</p>
        </div>
    </footer>

    <script>
        // Smooth scrolling for navigation links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        // Add scroll effect to header
        window.addEventListener('scroll', function() {
            const header = document.querySelector('header');
            if (window.scrollY > 50) {
                header.style.padding = '0.5rem 0';
            } else {
                header.style.padding = '1rem 0';
            }
        });
    </script>
</body>
</html>