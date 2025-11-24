@extends('layouts.app', ['title' => 'Katsuki Choco'])

@section('content')
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: #FFF5EE;
            font-family: 'Poppins', sans-serif;
            overflow-x: hidden;
            color: #2D2D2D;
        }

        h1, h2, h3, .hero-content h1, .about-title, .special-title, .menu-title {
            font-family: 'Playfair Display', serif;
        }

        /* ===== DECORATIVE ELEMENTS ===== */
        .deco-leaf {
            position: absolute;
            width: 40px;
            height: 40px;
            opacity: 0.6;
            z-index: 1;
        }

        .deco-circle {
            position: absolute;
            width: 25px;
            height: 25px;
            border-radius: 50%;
            background: #8B4444;
            opacity: 0.4;
            z-index: 1;
        }

        .bg-pattern {
            position: absolute;
            font-size: 120px;
            font-weight: 900;
            color: rgba(139, 68, 68, 0.15);
            opacity: 0.5;
            z-index: 0;
            user-select: none;
            font-family: 'Noto Sans JP', 'Hiragino Sans', sans-serif;
            letter-spacing: 10px;
        }
        
        .bg-pattern-small {
            position: absolute;
            font-size: 80px;
            font-weight: 900;
            color: rgba(139, 68, 68, 0.12);
            opacity: 0.4;
            z-index: 0;
            user-select: none;
            font-family: 'Noto Sans JP', 'Hiragino Sans', sans-serif;
        }

        /* ===== HERO SECTION ===== */
        .hero-section {
            padding: 6rem 0;
            position: relative;
            overflow: hidden;
            background: #FFF5EE;
        }

        .hero-content h1 {
            font-size: 4rem;
            font-weight: 900;
            color: #2D2D2D;
            line-height: 1.2;
            margin-bottom: 1.5rem;
        }

        .hero-content h1 .highlight {
            color: #8B4444;
            display: block;
        }

        .hero-subtitle {
            font-size: 1.1rem;
            color: #5D5D5D;
            margin-bottom: 2.5rem;
            line-height: 1.8;
            max-width: 550px;
        }

        .btn-order-now {
            background: #8B4444;
            color: white;
            padding: 1rem 2.5rem;
            border-radius: 8px;
            font-weight: 600;
            border: none;
            transition: all 0.3s;
            font-size: 1rem;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
        }

        .btn-order-now:hover {
            background: #6D3333;
            color: white;
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(139, 68, 68, 0.3);
        }

        .btn-how-to {
            background: transparent;
            color: #8B4444;
            padding: 1rem 2rem;
            border: 2px solid #8B4444;
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            margin-left: 1rem;
            text-decoration: none;
        }

        .btn-how-to:hover {
            background: #8B4444;
            color: white;
        }

        .hero-image-container {
            position: relative;
            z-index: 2;
        }

        .hero-food-img {
            max-width: 100%;
            position: relative;
            z-index: 2;
            animation: float 3s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
        }

        .hero-bg-shape {
            position: absolute;
            top: -50px;
            right: -100px;
            width: 600px;
            height: 600px;
            background: #8B4444;
            border-radius: 50% 0 0 50%;
            z-index: 1;
        }

        /* ===== ABOUT SECTION ===== */
        .about-section {
            padding: 6rem 0;
            position: relative;
            background: #FFF5EE;
        }

        .about-label {
            font-size: 0.9rem;
            color: #8B4444;
            font-weight: 600;
            letter-spacing: 2px;
            margin-bottom: 1rem;
        }

        .about-title {
            font-size: 3rem;
            font-weight: 900;
            color: #2D2D2D;
            line-height: 1.3;
            margin-bottom: 1.5rem;
        }

        .about-title .highlight {
            color: #8B4444;
        }

        .about-description {
            font-size: 1rem;
            color: #5D5D5D;
            line-height: 1.8;
            margin-bottom: 2rem;
        }

        .about-image-container {
            position: relative;
        }

        .about-bg-red {
            position: absolute;
            width: 350px;
            height: 350px;
            background: #8B4444;
            border-radius: 20px;
            top: 50px;
            left: -30px;
            z-index: 1;
        }

        .about-food-img {
            max-width: 100%;
            border-radius: 20px;
            position: relative;
            z-index: 2;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15);
        }

        /* ===== MENU SECTION ===== */
        .menu-section {
            padding: 5rem 0;
            background: #8B4444;
            position: relative;
            overflow: hidden;
        }

        .menu-title {
            font-size: 3rem;
            font-weight: 900;
            color: white;
            text-align: center;
            margin-bottom: 3rem;
            font-family: 'Playfair Display', serif;
            position: relative;
            z-index: 2;
        }

        .menu-tabs {
            display: flex;
            justify-content: center;
            gap: 1rem;
            margin-bottom: 3rem;
            flex-wrap: wrap;
            position: relative;
            z-index: 2;
        }

        .menu-tab {
            background: rgba(255, 255, 255, 0.2);
            color: white;
            padding: 0.8rem 1.8rem;
            border-radius: 50px;
            border: 2px solid transparent;
            cursor: pointer;
            transition: all 0.3s;
            font-weight: 600;
            font-size: 0.95rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            min-width: 120px;
            justify-content: center;
        }

        .menu-tab:hover,
        .menu-tab.active {
            background: white;
            color: #8B4444;
            border-color: white;
            transform: translateY(-2px);
        }

        .menu-carousel-container {
            position: relative;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 4rem;
        }

        .menu-carousel {
            display: flex;
            gap: 2rem;
            justify-content: center;
            align-items: stretch;
            overflow-x: auto;
            scroll-behavior: smooth;
            padding: 2rem 0;
            position: relative;
            z-index: 2;
        }

        .menu-carousel::-webkit-scrollbar {
            display: none;
        }

        .menu-card {
            background: white;
            border-radius: 20px;
            padding: 2rem;
            text-align: center;
            width: 280px;
            min-width: 280px;
            transition: all 0.3s;
            position: relative;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            display: flex;
            flex-direction: column;
        }

        .menu-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
        }
        
        .menu-card.out-of-stock {
            opacity: 0.75;
            position: relative;
        }
        
        .menu-card.out-of-stock::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(255, 255, 255, 0.7);
            border-radius: 20px;
            pointer-events: none;
        }
        
        .menu-card.out-of-stock .menu-items.text-danger {
            color: #dc3545 !important;
            font-weight: 700;
            font-size: 0.9rem;
            position: relative;
            z-index: 3;
        }

        .menu-card img {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-radius: 15px;
            margin-bottom: 1.5rem;
        }

        .menu-card h3 {
            font-size: 1.5rem;
            font-weight: 700;
            color: #2D2D2D;
            margin-bottom: 0.5rem;
            font-family: 'Playfair Display', serif;
        }

        .menu-price {
            font-size: 1.3rem;
            color: #8B4444;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        .menu-items {
            font-size: 0.85rem;
            color: #7D7D7D;
        }

        .carousel-nav {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            background: white;
            border: none;
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            z-index: 10;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
            transition: all 0.3s;
            color: #8B4444;
            font-size: 1.2rem;
        }

        .carousel-nav:hover {
            transform: translateY(-50%) scale(1.1);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.3);
        }

        .carousel-nav.prev {
            left: 0;
        }

        .carousel-nav.next {
            right: 0;
        }

        .btn-see-more {
            background: white;
            color: #8B4444;
            padding: 0.75rem 2rem;
            border-radius: 50px;
            font-weight: 600;
            border: none;
            margin-top: 2rem;
            transition: all 0.3s;
            display: inline-block;
            position: relative;
            z-index: 2;
            text-decoration: none;
            font-size: 1rem;
        }

        .btn-see-more:hover {
            background: #F5E6D3;
            transform: translateY(-2px);
            color: #8B4444;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.15);
        }

        .menu-section .text-center {
            text-align: center;
        }

        /* ===== SPECIAL DISH SECTION ===== */
        .special-section {
            padding: 6rem 0;
            background: #FFF5EE;
            position: relative;
        }

        .special-label {
            font-size: 0.9rem;
            color: #8B4444;
            font-weight: 600;
            letter-spacing: 2px;
            margin-bottom: 1rem;
        }

        .special-title {
            font-size: 3.5rem;
            font-weight: 900;
            color: #2D2D2D;
            line-height: 1.2;
            margin-bottom: 1.5rem;
        }

        .special-title .highlight {
            color: #8B4444;
        }

        .special-description {
            font-size: 1rem;
            color: #5D5D5D;
            line-height: 1.8;
            max-width: 500px;
        }

        .special-image-container {
            position: relative;
        }

        .special-bg-red {
            position: absolute;
            width: 450px;
            height: 500px;
            background: #8B4444;
            border-radius: 20px;
            top: -30px;
            right: -50px;
            z-index: 1;
        }

        .special-food-img {
            max-width: 100%;
            position: relative;
            z-index: 2;
        }

        /* ===== RESPONSIVE ===== */
        @media(max-width: 768px) {
            .hero-content h1 {
                font-size: 2.5rem;
            }

            .hero-subtitle {
                font-size: 1rem;
            }

            .btn-how-to {
                margin-left: 0;
                margin-top: 0.5rem;
            }

            .about-title,
            .special-title {
                font-size: 2rem;
            }

            .menu-title {
                font-size: 2rem;
            }

            .hero-bg-shape,
            .special-bg-red,
            .about-bg-red {
                display: none;
            }

            .menu-card {
                width: 260px;
                min-width: 260px;
            }

            .menu-carousel-container {
                padding: 0 1rem;
            }

            .carousel-nav {
                display: none;
            }

            .bg-pattern {
                font-size: 80px;
            }

            .bg-pattern-small {
                font-size: 60px;
            }

            .special-section,
            .about-section {
                padding: 4rem 0;
            }
        }

        @media(max-width: 576px) {
            .hero-content h1 {
                font-size: 2rem;
            }

            .about-title,
            .special-title {
                font-size: 1.7rem;
            }
        }
    </style>

    <!-- ==================== HERO SECTION ==================== -->
<section class="hero-section" id="beranda">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <!-- Hero content remains the same -->
                <div class="deco-leaf" style="top: 50px; left: 30px;">🌿</div>
                <div class="deco-leaf" style="top: 200px; left: 150px;">🌿</div>
                <div class="deco-circle" style="top: 100px; left: 100px;"></div>
                <div class="deco-circle" style="top: 300px; left: 200px;"></div>
                <div class="bg-pattern" style="top: -50px; left: -50px;">味</div>
                <div class="bg-pattern-small" style="top: 150px; left: 300px;">美味</div>
                <div class="bg-pattern-small" style="top: 400px; left: 50px;">日本</div>

                <div class="hero-content">
                    <h1>
                        Nikmati Kelezatan<br>
                        <span class="highlight">Chicken Katsu Premium</span>
                    </h1>
                    <p class="hero-subtitle">
                        Kami menyajikan Chicken Katsu terbaik dengan lapisan krispy sempurna dan Choco Drink yang creamy. Dibuat dengan bahan pilihan oleh chef berpengalaman untuk cita rasa autentik Jepang yang tak terlupakan!
                    </p>
                    <div class="d-flex align-items-center flex-wrap">
                        <a href="{{ route('order') }}" class="btn-order-now">
                            Order Now
                        </a>
                        <a href="#menu" class="btn-how-to">
                            ▶ Lihat Menu
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-lg-6 mt-5 mt-lg-0">
                <div class="hero-image-container">
                    <div class="hero-bg-shape"></div>
                    <img src="{{ asset('storage/asset/chickenkatsu.png') }}" 
                         class="hero-food-img" 
                         alt="Chicken Katsu"
                         style="width: 100%; height: 500px; object-fit: cover; border-radius: 20px;">
                    
                    <!-- Decorative elements -->
                    <div class="deco-leaf" style="bottom: 50px; right: 50px;">🌿</div>
                    <div class="deco-circle" style="bottom: 100px; right: 150px;"></div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ==================== ABOUT SECTION ==================== -->
<section class="about-section" id="about">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 order-lg-2">
                <!-- About content remains the same -->
                <div class="deco-leaf" style="top: 30px; right: 50px;">🌿</div>
                <div class="deco-leaf" style="top: 250px; right: 150px;">🌿</div>
                <div class="deco-circle" style="top: 80px; right: 100px;"></div>
                <div class="deco-circle" style="top: 350px; right: 200px;"></div>
                <div class="bg-pattern" style="top: 50px; right: -30px;">日本</div>
                <div class="bg-pattern-small" style="top: 200px; right: 300px;">私たち</div>
                <div class="bg-pattern-small" style="top: 450px; right: 100px;">味</div>

                <div>
                    <p class="about-label">Tentang Kami / 私たちに関しては</p>
                    <h2 class="about-title">
                        Menghadirkan cita rasa<br>
                        <span class="highlight">Jepang autentik</span> untuk Anda
                    </h2>
                    <p class="about-description">
                        Katsuki Choco adalah brand yang berdedikasi menyajikan Chicken Katsu dengan tekstur renyah di luar dan juicy di dalam, dipadukan dengan Choco Drink premium yang creamy. Setiap hidangan kami dibuat dengan penuh perhatian untuk memberikan pengalaman kuliner Jepang terbaik.
                    </p>
                </div>
            </div>

            <div class="col-lg-6 order-lg-1 mt-5 mt-lg-0">
                <div class="about-image-container">
                    <div class="about-bg-red"></div>
                    <img src="{{ asset('storage/asset/escoklat.png') }}" 
                         class="about-food-img" 
                         alt="Es Coklat"
                         style="width: 100%; height: 450px; object-fit: cover;">
                    
                    <!-- Decorative elements -->
                    <div class="deco-leaf" style="bottom: 30px; left: 30px;">🌿</div>
                    <div class="deco-circle" style="top: 50px; left: 50px;"></div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ==================== MENU SECTION ==================== -->
<section class="menu-section" id="menu">
    <div class="container">
        <!-- Decorative Japanese text background -->
        <div class="bg-pattern" style="top: 100px; left: 50px;">東京</div>
        <div class="bg-pattern-small" style="top: 300px; right: 100px;">美味</div>
        <div class="bg-pattern-small" style="top: 500px; left: 200px;">日本</div>
        <div class="deco-leaf" style="top: 150px; left: 300px;">🌿</div>
        <div class="deco-leaf" style="top: 400px; right: 250px;">🌿</div>
        <div class="deco-circle" style="top: 250px; left: 150px;"></div>
        <div class="deco-circle" style="top: 450px; right: 150px;"></div>
        
        <h2 class="menu-title">Menu Kami</h2>

        <div class="menu-tabs">
            <button class="menu-tab active" data-category="all">
                Semua
            </button>
            <button class="menu-tab" data-category="makanan">
                Makanan
            </button>
            <button class="menu-tab" data-category="minuman">
                Minuman
            </button>
        </div>

        <div class="menu-carousel-container">
            <button class="carousel-nav prev" onclick="scrollMenuCarousel(-1)">‹</button>
            <div class="menu-carousel" id="menuCarousel">
                @forelse($menus as $index => $menu)
                    @php
                        $outOfStock = $menu->stock < 1;
                        $imagePath = $menu->image_path ? asset('storage/' . $menu->image_path) : asset('storage/asset/chickenkatsu.png');
                    @endphp
                    <div class="menu-card {{ $outOfStock ? 'out-of-stock' : '' }}" data-category="{{ strtolower($menu->category) }}" data-stock="{{ $menu->stock }}">
                        <img src="{{ $imagePath }}" alt="{{ $menu->name }}" onerror="this.src='{{ asset('storage/asset/chickenkatsu.png') }}'">
                        <h3>{{ $menu->name }}</h3>
                        <div class="menu-price">Rp{{ number_format($menu->price, 0, ',', '.') }}</div>
                        @if($outOfStock)
                            <div class="menu-items text-danger">Tidak Tersedia</div>
                        @else
                            <div class="menu-items">Stok: {{ $menu->stock }}</div>
                        @endif
                    </div>
                @empty
                    <div class="menu-card" data-category="makanan">
                        <img src="{{ asset('storage/asset/chickenkatsu.png') }}" alt="Chicken Katsu">
                        <h3>Chicken Katsu</h3>
                        <div class="menu-price">Rp25.000</div>
                        <div class="menu-items">Stok: 20</div>
                    </div>
                    <div class="menu-card" data-category="makanan">
                        <img src="{{ asset('storage/asset/chickenkatsu.png') }}" alt="Chicken Katsu Deluxe">
                        <h3>Chicken Katsu Deluxe</h3>
                        <div class="menu-price">Rp30.000</div>
                        <div class="menu-items">Stok: 15</div>
                    </div>
                    <div class="menu-card" data-category="minuman">
                        <img src="{{ asset('storage/asset/escoklat.png') }}" alt="Choco Drink">
                        <h3>Choco Drink</h3>
                        <div class="menu-price">Rp15.000</div>
                        <div class="menu-items">Stok: 30</div>
                    </div>
                @endforelse
            </div>
            <button class="carousel-nav next" onclick="scrollMenuCarousel(1)">›</button>
        </div>

        <div class="text-center">
            <a href="{{ route('order') }}" class="btn-see-more">Lihat Semua Menu</a>
        </div>
    </div>
</section>

<!-- ==================== SPECIAL DISH SECTION ==================== -->
<section class="special-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <!-- Decorative elements -->
                <div class="deco-leaf" style="top: 50px; left: 30px;">🌿</div>
                <div class="deco-leaf" style="top: 250px; left: 200px;">🌿</div>
                <div class="deco-circle" style="top: 150px; left: 50px;"></div>
                <div class="deco-circle" style="top: 400px; left: 150px;"></div>
                <div class="bg-pattern" style="top: 0; left: -80px;">美味</div>
                <div class="bg-pattern-small" style="top: 200px; left: 300px;">新規</div>
                <div class="bg-pattern-small" style="top: 450px; left: 50px;">味</div>

                <div>
                    <p class="special-label">Menu Spesial / 新たに追加</p>
                    <h2 class="special-title">
                        Paket kombo spesial<br>
                        <span class="highlight">Katsu Choco Combo</span>
                    </h2>
                    <p class="special-description">
                        Nikmati kombinasi sempurna antara Chicken Katsu yang crispy dengan Choco Drink premium yang creamy. Paket hemat dengan cita rasa yang tak terlupakan - perpaduan gurih dan manis yang istimewa!
                    </p>
                </div>
            </div>

            <div class="col-lg-6 mt-5 mt-lg-0">
                <div class="special-image-container">
                    <div class="special-bg-red"></div>
                    <img src="{{ asset('storage/asset/chickenkatsu.png') }}" 
                         class="special-food-img" 
                         alt="Katsu Choco Combo"
                         style="width: 100%; height: 550px; object-fit: cover; border-radius: 20px;">
                    
                    <!-- Decorative elements -->
                    <div class="deco-leaf" style="bottom: 80px; right: 80px;">🌿</div>
                    <div class="deco-circle" style="bottom: 150px; right: 50px;"></div>
                </div>
            </div>
        </div>
    </div>
</section>

    @push('scripts')
    <script>
        // Menu carousel scroll function
        function scrollMenuCarousel(direction) {
            const carousel = document.getElementById('menuCarousel');
            const scrollAmount = 320; // Width of card + gap
            carousel.scrollBy({
                left: direction * scrollAmount,
                behavior: 'smooth'
            });
        }

        // Menu category filter
        document.querySelectorAll('.menu-tab').forEach(tab => {
            tab.addEventListener('click', function() {
                // Remove active class from all tabs
                document.querySelectorAll('.menu-tab').forEach(t => t.classList.remove('active'));
                this.classList.add('active');

                const category = this.dataset.category;
                const cards = document.querySelectorAll('.menu-card');

                cards.forEach(card => {
                    if (category === 'all' || card.dataset.category === category) {
                        card.style.display = 'flex';
                    } else {
                        card.style.display = 'none';
                    }
                });
            });
        });
    </script>
    @endpush
@endsection