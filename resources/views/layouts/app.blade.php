<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Sound Horeg Profesional - Bass Mengguncang, Kualitas Premium. Jasa sewa sound system untuk hajatan, konser, event kampus, dan karnaval. Peralatan modern, harga bersaing.">
    <meta name="keywords" content="sound horeg, sewa sound system, sound hajatan, sound konser, sound event, sound karnaval, lighting panggung">
    <title>@yield('title', 'Sound Horeg Profesional')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Roboto:wght@300;400;500;700;900&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary-color: #0ea5e9;
            --primary-dark: #0284c7;
            --secondary-color: #10b981;
            --bg-dark: #0f172a;
            --bg-section: rgba(15,23,42,0.8);
            --text-light: #ffffff;
            --text-gray: #cbd5e1;
            --text-muted: #94a3b8;
            --border-color: rgba(14,165,233,0.2);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Inter', 'Roboto', sans-serif;
            background: #f8fafc;
            color: #1e293b;
            overflow-x: hidden;
            line-height: 1.6;
        }

        .video-bg {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            z-index: -2;
            filter: brightness(0.3) contrast(1.1);
            display: none;
        }

        .overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, rgba(14,165,233,0.03), rgba(255,255,255,0.98) 70%);
            z-index: -1;
        }

        /* Header */
        header {
            position: sticky;
            top: 0;
            z-index: 1000;
            background: #ffffff;
            backdrop-filter: blur(20px);
            border-bottom: 1px solid #e2e8f0;
            padding: 15px 0;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }

        .header-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            font-size: 24px;
            font-weight: 800;
            color: var(--primary-color);
            letter-spacing: 0.5px;
        }

        nav ul {
            list-style: none;
            display: flex;
            gap: 30px;
        }

        nav a {
            color: #475569;
            text-decoration: none;
            font-weight: 500;
            font-size: 14px;
            transition: all 0.3s ease;
        }

        nav a:hover {
            color: var(--primary-color);
        }

        /* Container */
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        /* Section */
        section {
            padding: 80px 0;
            position: relative;
            background: #ffffff;
        }

        section:nth-child(even) {
            background: #f8fafc;
        }

        .section-title {
            text-align: center;
            font-size: clamp(32px, 5vw, 42px);
            font-weight: 800;
            color: #0f172a;
            margin-bottom: 15px;
        }

        .section-subtitle {
            text-align: center;
            font-size: clamp(16px, 3vw, 18px);
            color: #64748b;
            margin-bottom: 60px;
            max-width: 700px;
            margin-left: auto;
            margin-right: auto;
        }

        /* Hero Section */
        .hero {
            min-height: 85vh;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            position: relative;
            padding: 60px 20px;
            background: linear-gradient(135deg, #0ea5e9 0%, #06b6d4 100%);
        }

        .hero-content h1 {
            font-size: clamp(36px, 7vw, 64px);
            font-weight: 900;
            color: #ffffff;
            margin-bottom: 20px;
            line-height: 1.1;
            letter-spacing: -0.5px;
        }

        .hero-content p {
            font-size: clamp(16px, 3vw, 22px);
            color: #f0f9ff;
            margin-bottom: 35px;
            font-weight: 500;
        }

        .cta-buttons {
            display: flex;
            gap: 15px;
            justify-content: center;
            flex-wrap: wrap;
        }

        .btn {
            padding: 14px 35px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            font-size: 15px;
            transition: all 0.3s ease;
            display: inline-block;
            border: none;
            cursor: pointer;
        }

        .btn-primary {
            background: #10b981;
            color: white;
            box-shadow: 0 4px 14px rgba(16,185,129,0.4);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(16,185,129,0.5);
            background: #059669;
        }

        .btn-secondary {
            background: #ffffff;
            color: #0ea5e9;
            border: 2px solid #ffffff;
        }

        .btn-secondary:hover {
            background: #f0f9ff;
            transform: translateY(-2px);
        }

        /* Cards */
        .cards-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 25px;
            margin-top: 50px;
        }

        .card {
            background: #ffffff;
            padding: 35px 28px;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            transition: all 0.3s ease;
            text-align: center;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        }

        .card:hover {
            transform: translateY(-5px);
            border-color: var(--primary-color);
            box-shadow: 0 10px 30px rgba(14,165,233,0.15);
        }

        .card-icon {
            font-size: 48px;
            margin-bottom: 20px;
        }

        .card h3 {
            font-size: 20px;
            color: #0f172a;
            margin-bottom: 12px;
            font-weight: 700;
        }

        .card p {
            color: #64748b;
            font-size: 14px;
            line-height: 1.7;
        }

        /* Gallery */
        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
            margin-top: 50px;
        }

        .gallery-item {
            aspect-ratio: 16/10;
            background: linear-gradient(135deg, #e0f2fe, #f0f9ff);
            border-radius: 12px;
            overflow: hidden;
            position: relative;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            border: 1px solid #e2e8f0;
        }

        .gallery-item:hover {
            transform: scale(1.03);
            box-shadow: 0 10px 30px rgba(14,165,233,0.2);
        }

        /* Testimonials */
        .testimonials-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 25px;
            margin-top: 50px;
        }

        .testimonial {
            background: #ffffff;
            padding: 30px;
            border-radius: 12px;
            border-left: 4px solid var(--primary-color);
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        }

        .testimonial-text {
            font-size: 15px;
            color: #475569;
            font-style: italic;
            margin-bottom: 20px;
            line-height: 1.8;
        }

        .testimonial-author {
            font-weight: 600;
            color: var(--primary-color);
            font-size: 16px;
        }

        .testimonial-role {
            font-size: 13px;
            color: #94a3b8;
        }

        /* CTA Section */
        .cta-section {
            background: linear-gradient(135deg, #0ea5e9 0%, #06b6d4 100%);
            padding: 80px 20px;
            text-align: center;
        }

        .cta-section h2 {
            font-size: clamp(32px, 5vw, 48px);
            font-weight: 900;
            color: #ffffff;
            margin-bottom: 20px;
        }

        .cta-section p {
            font-size: clamp(16px, 3vw, 18px);
            color: #f0f9ff;
            margin-bottom: 35px;
        }

        /* Footer */
        footer {
            background: #0f172a;
            padding: 60px 20px 30px;
            border-top: 1px solid #1e293b;
        }

        .footer-content {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 40px;
            margin-bottom: 40px;
        }

        .footer-section h3 {
            color: var(--primary-color);
            font-size: 18px;
            margin-bottom: 20px;
            font-weight: 700;
        }

        .footer-section p,
        .footer-section a {
            color: #cbd5e1;
            font-size: 14px;
            line-height: 2;
            text-decoration: none;
            display: block;
        }

        .footer-section a:hover {
            color: var(--primary-color);
        }

        .footer-bottom {
            text-align: center;
            padding-top: 30px;
            border-top: 1px solid #1e293b;
            color: #94a3b8;
            font-size: 14px;
        }

        /* Floating WhatsApp */
        .whatsapp-float {
            position: fixed;
            bottom: 30px;
            right: 30px;
            background: #25D366;
            color: white;
            padding: 16px 26px;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 700;
            font-size: 15px;
            box-shadow: 0 4px 14px rgba(37,211,102,0.4);
            z-index: 999;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .whatsapp-float:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(37,211,102,0.6);
        }

        /* Responsive */
        @media (max-width: 768px) {
            .header-container {
                flex-direction: column;
                gap: 15px;
            }

            nav ul {
                gap: 15px;
            }

            nav a {
                font-size: 13px;
            }

            section {
                padding: 60px 0;
            }

            .cta-buttons {
                flex-direction: column;
                align-items: center;
            }

            .btn {
                width: 100%;
                max-width: 300px;
            }

            .whatsapp-float {
                bottom: 20px;
                right: 20px;
                padding: 14px 20px;
                font-size: 14px;
            }
        }
    </style>
    <style>
        .category-dropdown.active .dropdown-content {
            display: block !important;
        }
        @media (min-width: 992px) {
            .category-dropdown:hover .dropdown-content {
                display: block !important;
            }
        }
        .dropdown-content li:hover {
            background: #f8fafc;
        }
        .dropdown-content a {
            transition: all 0.2s;
        }
        /* Mobile menu fixes */
        @media (max-width: 768px) {
            .header-container {
                flex-wrap: wrap;
                padding: 10px 20px;
            }
            .category-dropdown {
                width: 100%;
                order: 3;
            }
            .category-dropdown > div {
                justify-content: center;
            }
            form[action="{{ route('home') }}"] {
                width: 100%;
                order: 4;
            }
        }
    </style>
</head>
<body>
    <video autoplay muted loop playsinline class="video-bg" style="display: block;">
        <source src="https://cdn.pixabay.com/video/2022/11/07/137580-768947526_large.mp4" type="video/mp4">
    </video>
    <div class="overlay"></div>

    <header style="background: white; border-bottom: 2px solid #f1f5f9; padding: 12px 0; position: sticky; top: 0; z-index: 1000;">
        <div class="header-container" style="max-width: 1400px; padding: 0 40px; display: flex; align-items: center; gap: 20px;">
            <a href="{{ route('home') }}" class="logo" style="text-decoration: none; color: #003d66; font-size: 24px; font-weight: 950; letter-spacing: -1px; display: flex; align-items: center; white-space: nowrap;">
                Premium Sound <span style="color: #003d66; font-weight: 400; margin-left: 5px;">for Every Moment</span>
            </a>

            <!-- Category Dropdown (Navy) -->
            <div class="category-dropdown" style="position: relative;" onclick="this.classList.toggle('active')">
                <div style="background: #003d66; color: white; padding: 14px 24px; border-radius: 4px; display: flex; align-items: center; gap: 12px; font-weight: 700; font-size: 13px; cursor: pointer; white-space: nowrap;">
                    <span style="font-size: 18px;">☰</span> PILIH KATEGORI <span style="font-size: 10px; margin-left: 5px;">▼</span>
                </div>
                <!-- Dropdown Menu -->
                <div class="dropdown-content" style="display: none; position: absolute; top: 100%; left: 0; background: white; min-width: 280px; box-shadow: 0 8px 30px rgba(0,0,0,0.15); border-radius: 4px; z-index: 10; margin-top: 5px; border: 1px solid #e2e8f0;">
                    <ul style="list-style: none; padding: 0; margin: 0;">
                        <li><a href="#packages" style="display: flex; justify-content: space-between; align-items: center; padding: 15px 20px; text-decoration: none; color: #1e293b; font-weight: 600; font-size: 14px; border-bottom: 1px solid #f1f5f9;">
                            <span style="display: flex; align-items: center; gap: 15px;"><span>🔊</span> Sound System</span> <span style="color: #cbd5e1;">&gt;</span>
                        </a></li>
                        <li><a href="#item-lighting" style="display: flex; justify-content: space-between; align-items: center; padding: 15px 20px; text-decoration: none; color: #1e293b; font-weight: 600; font-size: 14px; border-bottom: 1px solid #f1f5f9;">
                            <span style="display: flex; align-items: center; gap: 15px;"><span>🔦</span> Lighting</span> <span style="color: #cbd5e1;">&gt;</span>
                        </a></li>
                        <li><a href="#item-multimedia" style="display: flex; justify-content: space-between; align-items: center; padding: 15px 20px; text-decoration: none; color: #1e293b; font-weight: 600; font-size: 14px; border-bottom: 1px solid #f1f5f9;">
                            <span style="display: flex; align-items: center; gap: 15px;"><span>📺</span> Multimedia</span> <span style="color: #cbd5e1;">&gt;</span>
                        </a></li>
                        <li><a href="#item-instrument" style="display: flex; justify-content: space-between; align-items: center; padding: 15px 20px; text-decoration: none; color: #1e293b; font-weight: 600; font-size: 14px; border-bottom: 1px solid #f1f5f9;">
                            <span style="display: flex; align-items: center; gap: 15px;"><span>🎸</span> Instrument & Full Band</span> <span style="color: #cbd5e1;">&gt;</span>
                        </a></li>
                        <li><a href="#services" style="display: flex; justify-content: space-between; align-items: center; padding: 15px 20px; text-decoration: none; color: #1e293b; font-weight: 600; font-size: 14px; border-bottom: 1px solid #f1f5f9;">
                            <span style="display: flex; align-items: center; gap: 15px;"><span>🎥</span> Lain-lain</span> <span style="color: #cbd5e1;">&gt;</span>
                        </a></li>
                        <li><a href="#services" style="display: flex; justify-content: space-between; align-items: center; padding: 15px 20px; text-decoration: none; color: #1e293b; font-weight: 600; font-size: 14px; border-bottom: 1px solid #f1f5f9;">
                            <span style="display: flex; align-items: center; gap: 15px;"><span>🏗️</span> Panggung</span> <span style="color: #cbd5e1;">&gt;</span>
                        </a></li>
                        <li><a href="#services" style="display: flex; justify-content: space-between; align-items: center; padding: 15px 20px; text-decoration: none; color: #1e293b; font-weight: 600; font-size: 14px; border-bottom: 1px solid #f1f5f9;">
                            <span style="display: flex; align-items: center; gap: 15px;"><span>⛺</span> Tenda</span> <span style="color: #cbd5e1;">&gt;</span>
                        </a></li>
                        <li><a href="#packages" style="display: flex; justify-content: space-between; align-items: center; padding: 15px 20px; text-decoration: none; color: #1e293b; font-weight: 600; font-size: 14px; border-bottom: 1px solid #f1f5f9;">
                            <span style="display: flex; align-items: center; gap: 15px;"><span>📦</span> Paket Event</span> <span style="color: #cbd5e1;">&gt;</span>
                        </a></li>
                        <li><a href="#" style="display: flex; justify-content: space-between; align-items: center; padding: 15px 20px; text-decoration: none; color: #1e293b; font-weight: 600; font-size: 14px;">
                            <span style="display: flex; align-items: center; gap: 15px;"><span>🌐</span> Lainnya</span> <span style="color: #cbd5e1;">&gt;</span>
                        </a></li>
                    </ul>
                </div>
            </div>

            <!-- Search Bar -->
            <form action="{{ route('home') }}" method="GET" style="flex: 1; position: relative; margin: 0; max-width: 600px;">
                <input type="text" name="search" placeholder="Cari kebutuhan event Anda..." style="width: 100%; padding: 14px 20px 14px 45px; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 14px; outline: none; background: #f8fafc; color: #1e293b; transition: all 0.3s; box-shadow: inset 0 2px 4px rgba(0,0,0,0.02);">
                <span style="position: absolute; left: 15px; top: 50%; transform: translateY(-50%); color: #94a3b8; font-size: 18px;">🔍</span>
            </form>

            <!-- Contact & Action -->
            <div style="display: flex; align-items: center; gap: 30px;">
                <a href="tel:081188816688" style="display: flex; align-items: center; gap: 8px; color: #003d66; font-weight: 700; font-size: 15px; text-decoration: none;">
                    <span style="font-size: 20px;">📞</span> 0811-8881-6688
                </a>
                <a href="https://wa.me/6281188816688?text=Halo,%20saya%20mau%20konsultasi%20gratis%20untuk%20sewa%20sound%20system" target="_blank" style="background: #f8fafc; color: #003d66; border: 1px solid #e2e8f0; padding: 12px 24px; border-radius: 4px; font-weight: 700; font-size: 12px; text-decoration: none; text-transform: uppercase; letter-spacing: 0.5px;">
                    Konsultasi Gratis!
                </a>
                <a href="{{ route('cart.index') }}" style="position: relative; color: #003d66; font-size: 24px; text-decoration: none; display: flex; align-items: center;">
                    🛒
                    <span id="cart-count" style="position: absolute; top: -10px; right: -12px; background: #bef264; color: #003d66; font-size: 11px; padding: 2px 7px; border-radius: 50%; font-weight: 900; border: 2px solid #ffffff; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                        {{ \App\Models\Cart::where('user_id', 1)->count() }}
                    </span>
                </a>
            </div>
        </div>
    </header>

    @if(session('success'))
    <div style="background: #bef264; color: #003d66; padding: 15px; text-align: center; font-weight: 700; border-bottom: 2px solid white;">
        {{ session('success') }}
    </div>
    @endif

    @if(session('error'))
    <div style="background: #ef4444; color: white; padding: 15px; text-align: center; font-weight: 700;">
        {{ session('error') }}
    </div>
    @endif

    <main>
        @yield('content')
    </main>

    <!-- Premium Sound for Every Moment Inspired Footer -->
    <footer style="background: #003d66; color: white; padding: 80px 0 30px;">
        <div class="container" style="max-width: 1400px; display: grid; grid-template-columns: 2fr 1fr 1fr 1.5fr; gap: 60px; padding: 0 40px;">
            <div>
                <a href="#" style="text-decoration: none; color: white; font-size: 24px; font-weight: 950; display: block; margin-bottom: 25px; letter-spacing: -1px;">
                    Premium Sound <span style="font-weight: 400;">for Every Moment</span>
                </a>
                <p style="color: #e2e8f0; font-size: 15px; line-height: 1.8; margin-bottom: 30px;">
                    Premium Sound for Every Moment adalah platform penyedia jasa sewa perlengkapan event terlengkap di Indonesia. Kami menyediakan berbagai kebutuhan mulai dari sound system, lighting, panggung, hingga multimedia untuk event skala kecil hingga besar.
                </p>
                <div style="display: flex; gap: 15px;">
                    <!-- Social icons could go here -->
                </div>
            </div>

            <div>
                <h4 style="font-size: 18px; font-weight: 800; margin-bottom: 25px; text-transform: uppercase; color: #ffffff !important;">Layanan</h4>
                <ul style="list-style: none; padding: 0; display: flex; flex-direction: column; gap: 12px;">
                    <li><a href="#" style="color: #e2e8f0; text-decoration: none; font-size: 15px;">Sewa Sound System</a></li>
                    <li><a href="#" style="color: #e2e8f0; text-decoration: none; font-size: 15px;">Sewa Lighting</a></li>
                    <li><a href="#" style="color: #e2e8f0; text-decoration: none; font-size: 15px;">Sewa LED Screen</a></li>
                    <li><a href="#" style="color: #e2e8f0; text-decoration: none; font-size: 15px;">Sewa Panggung</a></li>
                </ul>
            </div>

            <div>
                <h4 style="font-size: 18px; font-weight: 800; margin-bottom: 25px; text-transform: uppercase; color: #ffffff !important;">Perusahaan</h4>
                <ul style="list-style: none; padding: 0; display: flex; flex-direction: column; gap: 12px;">
                    <li><a href="#" style="color: #e2e8f0; text-decoration: none; font-size: 15px;">Tentang Kami</a></li>
                    <li><a href="#" style="color: #e2e8f0; text-decoration: none; font-size: 15px;">Kontak</a></li>
                    <li><a href="#" style="color: #e2e8f0; text-decoration: none; font-size: 15px;">Syarat & Ketentuan</a></li>
                    <li><a href="#" style="color: #e2e8f0; text-decoration: none; font-size: 15px;">Kebijakan Privasi</a></li>
                </ul>
            </div>

            <div>
                <h4 style="font-size: 18px; font-weight: 800; margin-bottom: 25px; text-transform: uppercase; color: #ffffff !important;">Hubungi Kami</h4>
                <div style="display: flex; flex-direction: column; gap: 20px; color: #e2e8f0; font-size: 15px;">
                    <div style="display: flex; gap: 12px;">
                        <span>📍</span>
                        <span>Jl. Raya Utama No. 123, Jakarta Selatan, Indonesia</span>
                    </div>
                    <div style="display: flex; gap: 12px;">
                        <span>📞</span>
                        <span>0811-8881-6688</span>
                    </div>
                    <div style="display: flex; gap: 12px;">
                        <span>✉️</span>
                        <span>support@premiumsound.com</span>
                    </div>
                </div>
            </div>
        </div>
        <div style="max-width: 1400px; padding: 40px 40px 0; margin-top: 60px; border-top: 1px solid rgba(255,255,255,0.1); display: flex; justify-content: space-between; align-items: center; font-size: 14px; color: #94a3b8;">
            <p>&copy; {{ date('Y') }} Premium Sound for Every Moment. Seluruh hak cipta dilindungi.</p>
            <p>Dibuat dengan ❤️ untuk Event Hebat Anda</p>
        </div>
    </footer>
    <script>
        // Close dropdown when clicking outside
        document.addEventListener('click', function(event) {
            var dropdown = document.querySelector('.category-dropdown');
            if (dropdown && !dropdown.contains(event.target)) {
                dropdown.classList.remove('active');
            }
        });
    </script>
</body>
</html>
