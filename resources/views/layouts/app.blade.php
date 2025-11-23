<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Katsuki Choco' }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700;900&family=Poppins:wght@300;400;600;700;800&family=Noto+Sans+JP:wght@400;700;900&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background-color: #FFF5EE !important;
            position: relative;
            overflow-x: hidden;
            font-family: 'Poppins', sans-serif;
            color: #2D2D2D;
        }

        /* ============= CONTAINER ============= */
        .container.mb-5 {
            margin-bottom: 0 !important;
        }

        /* ============= NAVBAR STYLING ============= */
        .navbar {
            background: rgba(255, 255, 255, 0.98) !important;
            backdrop-filter: blur(10px);
            box-shadow: 0 2px 20px rgba(0, 0, 0, 0.08) !important;
            padding: 20px 0 !important;
            border-bottom: none !important;
            position: sticky;
            top: 0;
            z-index: 1000;
            transition: all 0.3s ease;
        }

        .navbar-brand {
            font-weight: 700 !important;
            font-size: 2rem !important;
            color: #8B4444 !important;
            letter-spacing: 1px !important;
            font-family: 'Playfair Display', serif !important;
            transition: transform 0.3s ease;
            display: flex !important;
            align-items: center !important;
            gap: 12px !important;
            text-decoration: none !important;
        }

        .navbar-brand:hover {
            transform: scale(1.05);
        }

        .navbar-brand-logo {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid #8B4444;
        }

        .navbar .nav-link {
            color: #2D2D2D !important;
            font-weight: 600 !important;
            padding: 10px 20px !important;
            border-radius: 8px !important;
            transition: all 0.3s ease;
            margin: 0 5px !important;
            position: relative;
            white-space: nowrap;
        }
        
        .navbar-nav {
            flex-direction: row !important;
            align-items: center;
        }

        .navbar .nav-link::after {
            content: '';
            position: absolute;
            bottom: 5px;
            left: 50%;
            transform: translateX(-50%) scaleX(0);
            width: 70%;
            height: 3px;
            background: #8B4444;
            border-radius: 2px;
            transition: transform 0.3s ease;
        }

        .navbar .nav-link:hover {
            color: #8B4444 !important;
            background: rgba(139, 68, 68, 0.08) !important;
        }

        .navbar .nav-link:hover::after {
            transform: translateX(-50%) scaleX(1);
        }

        /* ============= NAVBAR BUTTON STYLING ============= */
        .navbar .btn-outline-primary.btn-sm {
            border: 2px solid #8B4444 !important;
            color: #8B4444 !important;
            background: transparent !important;
            border-radius: 8px !important;
            padding: 10px 25px !important;
            font-weight: 600 !important;
            transition: all 0.3s ease !important;
            font-size: 14px !important;
        }

        .navbar .btn-outline-primary.btn-sm:hover {
            background: #8B4444 !important;
            color: white !important;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(139, 68, 68, 0.3) !important;
        }

        .navbar .btn-primary.btn-sm {
            background: #8B4444 !important;
            border: none !important;
            border-radius: 8px !important;
            padding: 10px 25px !important;
            font-weight: 600 !important;
            color: white !important;
            transition: all 0.3s ease !important;
            font-size: 14px !important;
            box-shadow: 0 4px 15px rgba(139, 68, 68, 0.25) !important;
        }

        .navbar .btn-primary.btn-sm:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(139, 68, 68, 0.4) !important;
            background: #6D3333 !important;
        }

        .navbar .btn-danger.btn-sm {
            background: #E53935 !important;
            border: none !important;
            border-radius: 8px !important;
            padding: 10px 25px !important;
            font-weight: 600 !important;
            transition: all 0.3s ease !important;
            font-size: 14px !important;
            box-shadow: 0 4px 15px rgba(229, 57, 53, 0.25) !important;
        }

        .navbar .btn-danger.btn-sm:hover {
            background: #C62828 !important;
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(229, 57, 53, 0.4) !important;
        }

        /* ============= ALERT STYLING ============= */
        .alert {
            border-radius: 20px !important;
            border: none !important;
            padding: 18px 24px !important;
            font-weight: 500 !important;
            margin-top: 20px !important;
            animation: slideDown 0.4s;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08) !important;
        }

        .alert-success {
            background: #E8F5E9 !important;
            color: #2E7D32 !important;
            border-left: 5px solid #4CAF50 !important;
        }

        .alert-danger {
            background: #FFEBEE !important;
            color: #C62828 !important;
            border-left: 5px solid #E53935 !important;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* ============= FOOTER ============= */
        .footer {
            background: #8B4444;
            color: white;
            padding: 4rem 0 0;
            margin-top: 0;
            position: relative;
            overflow: hidden;
        }

        .footer .bg-pattern {
            color: rgba(255, 255, 255, 0.1);
            opacity: 0.3;
        }

        .footer-content {
            position: relative;
            z-index: 2;
            padding-bottom: 3rem;
        }

        .footer-brand {
            font-size: 2.5rem;
            font-weight: 900;
            color: white;
            font-family: 'Playfair Display', serif;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .footer-brand-logo {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid white;
        }

        .footer-description {
            color: rgba(255, 255, 255, 0.9);
            font-size: 0.95rem;
            margin-bottom: 1.5rem;
            line-height: 1.7;
            max-width: 400px;
        }

        .footer-title {
            font-size: 1.3rem;
            font-weight: 700;
            color: white;
            margin-bottom: 1.5rem;
            font-family: 'Playfair Display', serif;
        }

        .footer-links {
            list-style: none;
            padding: 0;
        }

        .footer-links li {
            margin-bottom: 0.8rem;
        }

        .footer-links a {
            color: rgba(255, 255, 255, 0.85);
            text-decoration: none;
            transition: all 0.3s;
            font-size: 0.95rem;
        }

        .footer-links a:hover {
            color: white;
            padding-left: 5px;
        }

        .footer-contact {
            color: rgba(255, 255, 255, 0.85);
            font-size: 0.95rem;
            margin-bottom: 0.8rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .footer-contact i {
            font-size: 1.2rem;
            color: white;
        }

        .footer-social {
            display: flex;
            gap: 1rem;
            margin-top: 1.5rem;
        }

        .footer-social a {
            width: 45px;
            height: 45px;
            background: rgba(255, 255, 255, 0.15);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.3rem;
            transition: all 0.3s;
            text-decoration: none;
        }

        .footer-social a:hover {
            background: white;
            color: #8B4444;
            transform: translateY(-3px);
        }

        .footer-bottom {
            background: rgba(0, 0, 0, 0.2);
            padding: 1.5rem 0;
            margin-top: 3rem;
            text-align: center;
        }

        .footer-copyright {
            color: rgba(255, 255, 255, 0.85);
            font-size: 0.9rem;
            margin: 0;
        }

        /* Decorative elements in footer */
        .deco-leaf-footer {
            position: absolute;
            width: 40px;
            height: 40px;
            opacity: 0.3;
            z-index: 1;
        }

        .deco-circle-footer {
            position: absolute;
            width: 25px;
            height: 25px;
            border-radius: 50%;
            background: white;
            opacity: 0.2;
            z-index: 1;
        }

        /* ============= MOBILE RESPONSIVE ============= */
        @media (max-width: 768px) {
            .navbar-brand {
                font-size: 1.5rem !important;
            }

            .navbar-brand-logo {
                width: 35px;
                height: 35px;
            }

            .navbar .nav-link {
                padding: 8px 15px !important;
            }

            .footer-brand {
                font-size: 2rem;
                justify-content: center;
                text-align: center;
                flex-direction: column;
            }

            .footer-brand-logo {
                width: 50px;
                height: 50px;
            }

            .footer-description {
                text-align: center;
                margin: 0 auto 1.5rem;
            }

            .footer-title {
                text-align: center;
                margin-top: 2rem;
            }

            .footer-links {
                text-align: center;
            }

            .footer-contact {
                justify-content: center;
            }

            .footer-social {
                justify-content: center;
            }
        }

        @media (max-width: 576px) {
            .navbar-brand {
                font-size: 1.2rem !important;
            }

            .footer-brand {
                font-size: 1.7rem;
            }
        }
    </style>
    @stack('styles')
</head>

<body>
    <nav class="navbar navbar-expand-lg bg-white shadow-sm">
        <div class="container">
            <a class="navbar-brand" href="{{ route('landing') }}#beranda">
                <img src="https://images.unsplash.com/photo-1606728035253-49e8a23146de?auto=format&fit=crop&w=100&q=80" 
                     alt="Logo" class="navbar-brand-logo">
                Katsuki Choco
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0 d-flex flex-row align-items-center">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('landing') }}#beranda">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('landing') }}#menu">Menu</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('order') }}">Order</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('landing') }}#about">Tentang Kami</a>
                    </li>
                    <li class="nav-item ms-3">
                        <a class="btn btn-primary btn-sm" href="#contact">
                            <i class="bi bi-envelope-fill me-2"></i>Contact
                        </a>
                    </li>
                </ul>

                <div class="d-flex gap-2 ms-3">
                    @auth
                        @if(auth()->user()->role === 'admin')
                            <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-primary btn-sm">Dashboard Admin</a>
                        @elseif(auth()->user()->role === 'cashier')
                            <a href="{{ route('cashier.index') }}" class="btn btn-outline-primary btn-sm">Halaman Kasir</a>
                        @endif
                        <form action="{{ route('logout') }}" method="POST" class="d-inline">
                            @csrf
                            <button class="btn btn-danger btn-sm">Logout</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-outline-primary btn-sm">Admin / Kasir</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <div class="container-fluid px-0">
        @if(session('success'))
            <div class="alert alert-success container">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger container">{{ session('error') }}</div>
        @endif
        @if($errors->any())
            <div class="alert alert-danger container">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </div>

    <!-- ============= FOOTER ============= -->
    <footer class="footer" id="contact">
        <!-- Decorative Japanese text background -->
        <div class="bg-pattern" style="top: 50px; left: 100px;">日本</div>
        <div class="bg-pattern" style="top: 200px; right: 150px; font-size: 80px;">東京</div>
        <div class="bg-pattern" style="bottom: 100px; left: 200px; font-size: 80px;">美味</div>
        <div class="deco-leaf-footer" style="top: 100px; left: 300px;">🌿</div>
        <div class="deco-leaf-footer" style="bottom: 150px; right: 250px;">🌿</div>
        <div class="deco-circle-footer" style="top: 300px; left: 150px;"></div>
        <div class="deco-circle-footer" style="bottom: 200px; right: 100px;"></div>

        <div class="container footer-content">
            <div class="row">
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="footer-brand">
                        <img src="https://images.unsplash.com/photo-1606728035253-49e8a23146de?auto=format&fit=crop&w=100&q=80" 
                             alt="Logo" class="footer-brand-logo">
                        Katsuki Choco
                    </div>
                    <p class="footer-description">
                        Menyajikan Chicken Katsu premium dan Choco Drink yang lezat dengan bahan pilihan berkualitas tinggi. Nikmati cita rasa Jepang autentik di setiap gigitan!
                    </p>
                    <div class="footer-social">
                        <a href="#"><i class="bi bi-facebook"></i></a>
                        <a href="#"><i class="bi bi-instagram"></i></a>
                        <a href="#"><i class="bi bi-twitter"></i></a>
                        <a href="#"><i class="bi bi-whatsapp"></i></a>
                    </div>
                </div>

                <div class="col-lg-2 col-md-6 mb-4">
                    <h3 class="footer-title">Quick Links</h3>
                    <ul class="footer-links">
                        <li><a href="{{ route('landing') }}#beranda">Home</a></li>
                        <li><a href="{{ route('landing') }}#menu">Menu</a></li>
                        <li><a href="{{ route('order') }}">Order Now</a></li>
                        <li><a href="{{ route('landing') }}#about">About Us</a></li>
                    </ul>
                </div>

                <div class="col-lg-3 col-md-6 mb-4">
                    <h3 class="footer-title">Our Menu</h3>
                    <ul class="footer-links">
                        <li><a href="{{ route('order') }}">Chicken Katsu</a></li>
                        <li><a href="{{ route('order') }}">Katsu Deluxe</a></li>
                        <li><a href="{{ route('order') }}">Choco Drink</a></li>
                        <li><a href="{{ route('order') }}">Special Combo</a></li>
                    </ul>
                </div>

                <div class="col-lg-3 col-md-6 mb-4">
                    <h3 class="footer-title">Contact Us</h3>
                    <div class="footer-contact">
                        <i class="bi bi-geo-alt-fill"></i>
                        <span>Jakarta, Indonesia</span>
                    </div>
                    <div class="footer-contact">
                        <i class="bi bi-telephone-fill"></i>
                        <span>+62 812-3456-7890</span>
                    </div>
                    <div class="footer-contact">
                        <i class="bi bi-envelope-fill"></i>
                        <span>info@katsukichoco.com</span>
                    </div>
                    <div class="footer-contact">
                        <i class="bi bi-clock-fill"></i>
                        <span>08:00 - 20:00 WIB</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="footer-bottom">
            <div class="container">
                <p class="footer-copyright">
                    © 2024 Katsuki Choco. All Rights Reserved. Made with ❤️ in Indonesia
                </p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Smooth Scroll -->
    <script>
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
    </script>
    
    @stack('scripts')
</body>

</html>