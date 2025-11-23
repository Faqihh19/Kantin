<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>Login Admin/Kasir - Katsuki Choco</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link
        href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700;900&family=Poppins:wght@300;400;600;700;800&display=swap"
        rel="stylesheet">

    <style>
        :root {
            --bg: #FFF5EE;
            --brand: #8B4444;
            --brand-dark: #6D3333;
            --muted: #7D7D7D;
            --card-shadow: 0 30px 80px rgba(139, 68, 68, 0.15);
            --input-border: #F0E6E0;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0
        }

        html,
        body {
            height: 100%
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: var(--bg);
            color: #2D2D2D;
            -webkit-font-smoothing: antialiased;
            overflow-x: hidden;
        }

        /* Decorative elements matching landing page */
        .bg-pattern {
            position: absolute;
            font-size: 120px;
            font-weight: 900;
            color: rgba(139, 68, 68, 0.08);
            opacity: 0.5;
            z-index: 0;
            user-select: none;
            font-family: 'Noto Sans JP', 'Hiragino Sans', sans-serif;
            pointer-events: none;
        }

        .bg-pattern-small {
            position: absolute;
            font-size: 80px;
            font-weight: 900;
            color: rgba(139, 68, 68, 0.06);
            opacity: 0.4;
            z-index: 0;
            user-select: none;
            font-family: 'Noto Sans JP', 'Hiragino Sans', sans-serif;
            pointer-events: none;
        }

        .deco-leaf {
            position: absolute;
            font-size: 40px;
            opacity: 0.6;
            z-index: 1;
            pointer-events: none;
        }

        .deco-circle {
            position: absolute;
            width: 25px;
            height: 25px;
            border-radius: 50%;
            background: var(--brand);
            opacity: 0.4;
            z-index: 1;
            pointer-events: none;
        }

        /* Page container */
        .login-hero {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 3.5rem 1rem;
            position: relative;
        }

        /* Center card (two columns) */
        .login-card {
            width: 100%;
            max-width: 1100px;
            background: #fff;
            border-radius: 24px;
            box-shadow: var(--card-shadow);
            overflow: hidden;
            display: grid;
            grid-template-columns: 1fr 480px;
            position: relative;
            z-index: 2;
        }

        /* Decorative background shape */
        .left-deco {
            position: absolute;
            top: -8%;
            left: -10%;
            width: 600px;
            height: 600px;
            background: linear-gradient(135deg, var(--brand) 0%, var(--brand-dark) 100%);
            opacity: 0.95;
            border-radius: 50%;
            z-index: 1;
            clip-path: inset(0 50% 0 0 round 300px);
            filter: saturate(0.95);
        }

        /* LEFT: brand side */
        .login-side-left {
            position: relative;
            padding: 4rem 3.5rem;
            background: linear-gradient(180deg, #fff 0%, #FFF8F1 100%);
            z-index: 2;
            min-height: 600px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .brand-row {
            display: flex;
            align-items: center;
            gap: 14px;
            margin-bottom: 2rem;
        }

        .logo-badge {
            width: 64px;
            height: 64px;
            border-radius: 16px;
            object-fit: cover;
            box-shadow: 0 8px 20px rgba(139, 68, 68, 0.15);
            border: 3px solid #fff;
        }

        .brand-name {
            color: var(--brand);
            font-weight: 700;
            font-size: 1.1rem;
            font-family: 'Playfair Display', serif;
        }

        .brand-title {
            font-family: 'Playfair Display', serif;
            font-size: 2.8rem;
            font-weight: 900;
            color: #2D2D2D;
            line-height: 1.2;
            margin-bottom: 1rem;
        }

        .brand-title .highlight {
            color: var(--brand);
            display: block;
        }

        .brand-sub {
            color: var(--muted);
            font-size: 1rem;
            line-height: 1.8;
            max-width: 450px;
            margin-bottom: 2rem;
        }

        .features-list {
            list-style: none;
            padding: 0;
            margin: 2rem 0;
        }

        .features-list li {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 1rem;
            color: #5D5D5D;
            font-size: 0.95rem;
        }

        .features-list li::before {
            content: '✓';
            display: flex;
            align-items: center;
            justify-content: center;
            width: 24px;
            height: 24px;
            background: var(--brand);
            color: white;
            border-radius: 50%;
            font-weight: 700;
            font-size: 0.85rem;
            flex-shrink: 0;
        }

        .cta-ghost {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-top: 1.5rem;
            background: #fff;
            color: var(--brand);
            border: 2px solid var(--brand);
            padding: 0.7rem 1.5rem;
            border-radius: 12px;
            font-weight: 600;
            text-decoration: none;
            box-shadow: 0 6px 18px rgba(139, 68, 68, 0.1);
            transition: all 0.3s;
            font-size: 0.95rem;
        }

        .cta-ghost:hover {
            background: var(--brand);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(139, 68, 68, 0.2);
        }

        /* RIGHT: form side */
        .login-side-right {
            padding: 3rem 2.75rem;
            display: flex;
            flex-direction: column;
            gap: 1rem;
            min-height: 600px;
            background: white;
        }

        .form-header {
            margin-bottom: 1rem;
        }

        .form-header h4 {
            margin: 0;
            font-family: 'Playfair Display', serif;
            font-size: 1.8rem;
            font-weight: 700;
            color: #2D2D2D;
            margin-bottom: 0.5rem;
        }

        .form-sub {
            color: var(--muted);
            font-size: 0.95rem;
            line-height: 1.6;
        }

        /* Inputs/buttons */
        .form-label {
            font-size: 0.9rem;
            color: #2D2D2D;
            font-weight: 600;
            margin-bottom: 0.5rem;
        }

        .form-control {
            border-radius: 12px;
            border: 2px solid var(--input-border);
            padding: 0.85rem 1rem;
            transition: all .18s;
            font-size: 0.95rem;
            background: #FEFEFE;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--brand);
            box-shadow: 0 0 0 4px rgba(139, 68, 68, 0.08);
            background: white;
        }

        .is-invalid {
            border-color: #E53935 !important;
        }

        .invalid-feedback {
            display: block;
            color: #E53935;
            font-size: 0.85rem;
            margin-top: 0.4rem;
        }

        .btn-login-primary {
            background: var(--brand);
            color: #fff;
            border: none;
            padding: 0.9rem;
            border-radius: 12px;
            font-weight: 700;
            font-size: 1rem;
            box-shadow: 0 8px 20px rgba(139, 68, 68, 0.2);
            transition: all 0.3s;
            cursor: pointer;
        }

        .btn-login-primary:hover {
            background: var(--brand-dark);
            transform: translateY(-2px);
            box-shadow: 0 12px 28px rgba(139, 68, 68, 0.3);
        }

        .btn-login-primary:active {
            transform: translateY(0);
        }

        .remember-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            margin: 0.5rem 0;
        }

        .form-check {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .form-check-input {
            width: 18px;
            height: 18px;
            cursor: pointer;
            border: 2px solid var(--input-border);
        }

        .form-check-input:checked {
            background-color: var(--brand);
            border-color: var(--brand);
        }

        .form-check-label {
            cursor: pointer;
            font-size: 0.9rem;
            color: #5D5D5D;
            user-select: none;
        }

        .link-muted {
            color: var(--brand);
            font-size: 0.9rem;
            text-decoration: none;
            font-weight: 600;
            transition: color 0.3s;
        }

        .link-muted:hover {
            color: var(--brand-dark);
            text-decoration: underline;
        }

        .or-sep {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin: 1.5rem 0 1rem;
        }

        .or-sep hr {
            flex: 1;
            border: none;
            height: 1px;
            background: var(--input-border);
        }

        .or-sep span {
            font-size: 0.85rem;
            color: #9CA3AF;
            font-weight: 500;
        }

        .help-block {
            text-align: center;
            color: var(--muted);
            font-size: 0.9rem;
            line-height: 1.6;
        }

        .help-block a {
            color: var(--brand);
            font-weight: 600;
            text-decoration: none;
        }

        .help-block a:hover {
            text-decoration: underline;
        }

        .alert {
            border-radius: 10px;
            padding: 0.75rem 1rem;
            font-size: 0.9rem;
            border: none;
            margin-bottom: 1rem;
        }

        .alert-info {
            background: #E3F2FD;
            color: #1565C0;
        }

        .alert-danger {
            background: #FFEBEE;
            color: #C62828;
        }

        /* Responsive */
        @media (max-width: 992px) {
            .login-card {
                grid-template-columns: 1fr;
                max-width: 560px;
            }

            .left-deco {
                display: none;
            }

            .login-side-left {
                text-align: center;
                padding: 2.5rem 2rem;
                min-height: auto;
            }

            .brand-row {
                justify-content: center;
            }

            .brand-title {
                font-size: 2.2rem;
            }

            .brand-sub,
            .features-list {
                max-width: 100%;
            }

            .features-list {
                text-align: left;
                max-width: 400px;
                margin-left: auto;
                margin-right: auto;
            }

            .login-side-right {
                padding: 2rem 1.8rem;
                min-height: auto;
            }

            .bg-pattern {
                font-size: 80px;
            }

            .bg-pattern-small {
                font-size: 60px;
            }
        }

        @media (max-width: 576px) {
            .brand-title {
                font-size: 1.8rem;
            }

            .form-header h4 {
                font-size: 1.5rem;
            }

            .login-hero {
                padding: 2rem 1rem;
            }
        }
    </style>
</head>

<body>
    <section class="login-hero" aria-label="Login page">
        <!-- Decorative background elements matching landing page -->
        <div class="bg-pattern" style="top:-30px;left:-15px">味</div>
        <div class="bg-pattern-small" style="top:160px;right:40px">美味</div>
        <div class="bg-pattern" style="bottom:50px;left:100px">日本</div>
        <div class="deco-leaf" style="top:80px;left:150px">🌿</div>
        <div class="deco-leaf" style="bottom:120px;right:180px">🌿</div>
        <div class="deco-circle" style="top:200px;left:80px"></div>
        <div class="deco-circle" style="bottom:180px;right:120px"></div>

        <div class="login-card" role="main" aria-labelledby="loginTitle">
            <!-- Decorative half circle behind left panel -->
            <div class="left-deco" aria-hidden="true"></div>

            <!-- LEFT: branding -->
            <div class="login-side-left" aria-hidden="false">
                <div>
                    <div class="brand-row">
                        <img src="https://images.unsplash.com/photo-1606728035253-49e8a23146de?auto=format&fit=crop&w=80&q=80"
                            alt="Katsuki Choco Logo" class="logo-badge">
                        <div class="brand-name">Katsuki Choco</div>
                    </div>

                    <h1 id="loginTitle" class="brand-title">
                        Dashboard Login
                        <span class="highlight">Admin & Kasir</span>
                    </h1>

                    <p class="brand-sub">
                        Masuk untuk mengelola pesanan, menu, dan aktivitas toko. Pastikan kredensial Anda aman dan
                        jangan bagikan ke pihak lain.
                    </p>

                    <ul class="features-list">
                        <li>Kelola menu dan stok real-time</li>
                        <li>Monitor pesanan pelanggan</li>
                        <li>Laporan penjualan lengkap</li>
                    </ul>

                    <a href="{{ route('landing') }}" class="cta-ghost" aria-label="Kunjungi landing page">
                        ← Kembali ke Beranda
                    </a>
                </div>
            </div>

            <!-- RIGHT: form -->
            <div class="login-side-right">
                <div class="form-header">
                    <h4>Selamat Datang!</h4>
                    <div class="form-sub">Masukkan kredensial yang telah diberikan oleh pemilik untuk melanjutkan.</div>
                </div>

                <form method="POST" action="{{ route('login.attempt') }}" novalidate>
                    @csrf
                    <div class="mb-3">
                        <label for="username" class="form-label">Username</label>
                        <input id="username" name="username" type="text" class="form-control"
                            placeholder="Masukkan username Anda" required autofocus>
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input id="password" name="password" type="password" class="form-control"
                            placeholder="Masukkan password Anda" required>
                    </div>

                    <div class="remember-row">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="remember" name="remember">
                            <label class="form-check-label" for="remember">Ingat saya</label>
                        </div>
                        <a href="#" class="link-muted">Lupa password?</a>
                    </div>

                    <div class="d-grid mt-4">
                        <button type="submit" class="btn-login-primary">Login ke Dashboard</button>
                    </div>

                    <div class="or-sep" aria-hidden="true">
                        <hr><span>atau</span>
                        <hr>
                    </div>

                    <div class="help-block">
                        <div>Butuh bantuan atau akses?</div>
                        <a href="mailto:support@katsukichoco.com">Hubungi Support</a>
                    </div>
                </form>
            </div>
        </div>
    </section>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
