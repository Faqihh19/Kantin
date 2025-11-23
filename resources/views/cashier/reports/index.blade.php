<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Kasir - Katsuki Choco</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link
        href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700;900&family=Poppins:wght@300;400;600;700;800&family=Noto+Sans+JP:wght@400;700;900&display=swap"
        rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: #FFF5EE;
            overflow-x: hidden;
        }

        /* ===== SIDEBAR ===== */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            width: 280px;
            background: linear-gradient(135deg, #8B4444 0%, #6D3333 100%);
            padding: 0;
            z-index: 1000;
            box-shadow: 4px 0 20px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            overflow-y: auto;
        }

        .sidebar::-webkit-scrollbar {
            width: 6px;
        }

        .sidebar::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.3);
            border-radius: 10px;
        }

        .sidebar-brand {
            padding: 2rem 1.5rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
            background: rgba(0, 0, 0, 0.1);
        }

        .sidebar-brand h2 {
            font-family: 'Playfair Display', serif;
            color: white;
            font-size: 1.8rem;
            font-weight: 900;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 0.8rem;
        }

        .sidebar-brand-logo {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            border: 3px solid white;
            object-fit: cover;
        }

        .sidebar-brand p {
            color: rgba(255, 255, 255, 0.8);
            font-size: 0.85rem;
            margin: 0.3rem 0 0 0;
        }

        .sidebar-menu {
            list-style: none;
            padding: 1.5rem 0;
        }

        .sidebar-menu li {
            margin-bottom: 0.3rem;
        }

        .sidebar-menu a {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 1rem 1.5rem;
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            transition: all 0.3s;
            font-weight: 500;
            font-size: 0.95rem;
            border-left: 4px solid transparent;
        }

        .sidebar-menu a:hover,
        .sidebar-menu a.active {
            background: rgba(255, 255, 255, 0.15);
            color: white;
            border-left-color: white;
        }

        .sidebar-menu a i {
            width: 24px;
            font-size: 1.2rem;
        }

        .sidebar-footer {
            padding: 1.5rem;
            margin-top: auto;
            border-top: 1px solid rgba(255, 255, 255, 0.2);
        }

        .btn-sidebar {
            width: 100%;
            padding: 0.8rem;
            border-radius: 12px;
            border: none;
            font-weight: 600;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            transition: all 0.3s;
            text-decoration: none;
            margin-bottom: 0.5rem;
        }

        .btn-landing {
            background: white;
            color: #8B4444;
        }

        .btn-landing:hover {
            background: #F5E6D3;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
            color: #8B4444;
        }

        .btn-logout {
            background: rgba(220, 38, 38, 0.2);
            color: white;
            border: 2px solid rgba(255, 255, 255, 0.3);
        }

        .btn-logout:hover {
            background: #dc2626;
            border-color: white;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(220, 38, 38, 0.3);
            color: white;
        }

        /* ===== MAIN CONTENT ===== */
        .main-content {
            margin-left: 280px;
            padding: 2rem;
            min-height: 100vh;
        }

        .topbar {
            background: white;
            padding: 1.5rem 2rem;
            border-radius: 20px;
            margin-bottom: 2rem;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .topbar-title h2 {
            font-family: 'Playfair Display', serif;
            color: #2D2D2D;
            font-size: 2rem;
            font-weight: 900;
            margin: 0;
        }

        .topbar-title p {
            color: #7D7D7D;
            margin: 0.2rem 0 0 0;
            font-size: 0.9rem;
        }

        .topbar-actions {
            display: flex;
            gap: 0.5rem;
        }

        .btn-topbar {
            padding: 0.7rem 1.5rem;
            border-radius: 10px;
            border: none;
            font-weight: 600;
            font-size: 0.9rem;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            text-decoration: none;
            white-space: nowrap;
        }

        .btn-topbar-outline {
            background: transparent;
            color: #8B4444;
            border: 2px solid #8B4444;
        }

        .btn-topbar-outline:hover {
            background: #8B4444;
            color: white;
        }

        .btn-topbar-success {
            background: #22c55e;
            color: white;
        }

        .btn-topbar-success:hover {
            background: #16a34a;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(34, 197, 94, 0.3);
            color: white;
        }

        /* ===== FILTER CARD ===== */
        .filter-card {
            background: white;
            border-radius: 20px;
            padding: 2rem;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            margin-bottom: 2rem;
        }

        .filter-header {
            background: linear-gradient(135deg, #8B4444 0%, #6D3333 100%);
            color: white;
            padding: 1.2rem 1.5rem;
            border-radius: 15px 15px 0 0;
            font-weight: 700;
            font-size: 1.1rem;
            margin: -2rem -2rem 1.5rem -2rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .form-label {
            font-weight: 600;
            color: #2D2D2D;
            margin-bottom: 0.5rem;
        }

        .form-control {
            border: 2px solid #F5E6D3;
            border-radius: 12px;
            padding: 0.8rem 1rem;
            transition: all 0.3s;
            font-size: 0.95rem;
        }

        .form-control:focus {
            border-color: #8B4444;
            box-shadow: 0 0 0 0.2rem rgba(139, 68, 68, 0.15);
        }

        .btn-primary {
            background: #8B4444;
            border: none;
            border-radius: 12px;
            padding: 0.8rem 1.5rem;
            font-weight: 600;
            transition: all 0.3s;
        }

        .btn-primary:hover {
            background: #6D3333;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(139, 68, 68, 0.3);
        }

        /* ===== STATS CARDS ===== */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            background: white;
            padding: 2rem;
            border-radius: 20px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            position: relative;
            overflow: hidden;
            transition: all 0.3s;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.12);
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: linear-gradient(90deg, #8B4444, #6D3333);
        }

        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
            margin-bottom: 1rem;
        }

        .stat-icon.red {
            background: rgba(139, 68, 68, 0.1);
            color: #8B4444;
        }

        .stat-icon.blue {
            background: rgba(59, 130, 246, 0.1);
            color: #3b82f6;
        }

        .stat-icon.green {
            background: rgba(34, 197, 94, 0.1);
            color: #22c55e;
        }

        .stat-icon.orange {
            background: rgba(249, 115, 22, 0.1);
            color: #f97316;
        }

        .stat-label {
            color: #7D7D7D;
            font-size: 0.9rem;
            margin: 0;
        }

        .stat-value {
            font-size: 1.8rem;
            font-weight: 700;
            color: #2D2D2D;
            margin: 0.5rem 0 0 0;
            font-family: 'Poppins', sans-serif;
        }

        .stat-value-small {
            font-size: 1.2rem;
        }

        /* ===== TABLE ===== */
        .table-section {
            background: white;
            border-radius: 20px;
            padding: 2rem;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        }

        .table-header {
            font-family: 'Playfair Display', serif;
            color: #2D2D2D;
            font-size: 1.5rem;
            font-weight: 900;
            margin-bottom: 1.5rem;
            padding-bottom: 1rem;
            border-bottom: 2px solid #F5E6D3;
        }

        .table-responsive {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0 0.5rem;
        }

        thead th {
            background: #F5E6D3;
            color: #2D2D2D;
            font-weight: 700;
            text-transform: uppercase;
            font-size: 0.85rem;
            padding: 1rem;
            text-align: left;
            letter-spacing: 0.5px;
        }

        thead th:first-child {
            border-radius: 10px 0 0 10px;
        }

        thead th:last-child {
            border-radius: 0 10px 10px 0;
        }

        tbody tr {
            background: white;
            transition: all 0.3s;
        }

        tbody tr:hover {
            background: #FFF5EE;
            transform: scale(1.01);
        }

        tbody td {
            padding: 1rem;
            color: #5D5D5D;
            font-size: 0.9rem;
        }

        .badge {
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.85rem;
            display: inline-block;
        }

        .badge.success {
            background: rgba(34, 197, 94, 0.1);
            color: #22c55e;
        }

        .badge.warning {
            background: rgba(249, 115, 22, 0.1);
            color: #f97316;
        }

        .btn-sm {
            padding: 0.5rem 1rem;
            border-radius: 8px;
            font-size: 0.85rem;
            font-weight: 600;
            transition: all 0.3s;
        }

        .btn-outline-primary {
            border: 2px solid #8B4444;
            color: #8B4444;
            background: transparent;
        }

        .btn-outline-primary:hover {
            background: #8B4444;
            color: white;
            transform: translateY(-2px);
        }

        .empty-state {
            text-align: center;
            padding: 3rem;
            color: #7D7D7D;
        }

        .empty-state i {
            font-size: 4rem;
            color: #D4D4D4;
            margin-bottom: 1rem;
            display: block;
        }

        /* ===== DECORATIVE ELEMENTS ===== */
        .deco-pattern {
            position: absolute;
            font-size: 100px;
            font-weight: 900;
            color: rgba(139, 68, 68, 0.05);
            z-index: 0;
            user-select: none;
            font-family: 'Noto Sans JP', sans-serif;
            pointer-events: none;
        }

        /* ===== MOBILE RESPONSIVE ===== */
        .sidebar-toggle {
            display: none;
            position: fixed;
            top: 1rem;
            left: 1rem;
            z-index: 1001;
            background: #8B4444;
            color: white;
            border: none;
            width: 50px;
            height: 50px;
            border-radius: 50%;
            font-size: 1.5rem;
            box-shadow: 0 4px 15px rgba(139, 68, 68, 0.3);
            align-items: center;
            justify-content: center;
        }

        @media (max-width: 992px) {
            .sidebar {
                transform: translateX(-100%);
            }

            .sidebar.active {
                transform: translateX(0);
            }

            .main-content {
                margin-left: 0;
                padding: 1rem;
            }

            .sidebar-toggle {
                display: flex;
            }

            .topbar {
                margin-top: 3rem;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 768px) {
            .topbar-title h2 {
                font-size: 1.5rem;
            }

            table {
                font-size: 0.85rem;
            }

            thead th,
            tbody td {
                padding: 0.75rem;
            }
        }
    </style>
</head>

<body>
    <!-- Sidebar Toggle for Mobile -->
    <button class="sidebar-toggle" id="sidebarToggle">
        <i class="bi bi-list"></i>
    </button>

    <!-- Sidebar -->
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-brand">
            <h2>
                <img src="{{ asset('storage/makanandanminuman.png') }}"
                    alt="Logo" class="sidebar-brand-logo">
                Katsuki Choco
            </h2>
            <p>Kasir Dashboard</p>
        </div>

        <ul class="sidebar-menu">
            <li>
                <a href="{{ route('cashier.index') }}">
                    <i class="bi bi-speedometer2"></i>
                    <span>Dashboard</span>
                </a>
            </li>
            <li>
                <a href="{{ route('cashier.reports.index') }}" class="active">
                    <i class="bi bi-file-earmark-text"></i>
                    <span>Laporan</span>
                </a>
            </li>
            <li>
                <a href="{{ route('cashier.logs.index') }}">
                    <i class="bi bi-clock-history"></i>
                    <span>Activity Log</span>
                </a>
            </li>
        </ul>

        <div class="sidebar-footer">
            <a href="{{ route('landing') }}" class="btn-sidebar btn-landing">
                <i class="bi bi-box-arrow-up-right"></i>
                Lihat Landing Page
            </a>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn-sidebar btn-logout">
                    <i class="bi bi-box-arrow-right"></i>
                    Logout
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="main-content">
        <!-- Decorative Background -->
        <div class="deco-pattern" style="top: 50px; right: 100px;">味</div>
        <div class="deco-pattern" style="bottom: 100px; left: 150px;">日本</div>

        <!-- Topbar -->
        <div class="topbar">
            <div class="topbar-title">
                <h2>Laporan Transaksi</h2>
                <p>Filter rentang tanggal lalu cetak struk atau laporan PDF.</p>
            </div>
            <div class="topbar-actions">
                <a href="{{ route('cashier.index') }}" class="btn-topbar btn-topbar-outline">
                    <i class="bi bi-arrow-left"></i>
                    Kembali
                </a>
                <a href="{{ route('cashier.reports.print', ['from' => $from->format('Y-m-d'), 'to' => $to->format('Y-m-d')]) }}" 
                   target="_blank" 
                   rel="noreferrer" 
                   class="btn-topbar btn-topbar-success">
                    <i class="bi bi-printer"></i>
                    Print PDF
                </a>
            </div>
        </div>

        <!-- Filter Card -->
        <div class="filter-card">
            <div class="filter-header">
                <i class="bi bi-calendar-range"></i>
                Filter Rentang Tanggal
            </div>

            <form class="row g-3" method="GET">
                <div class="col-md-5">
                    <label class="form-label">Dari Tanggal</label>
                    <input type="date" name="from" class="form-control" value="{{ $from->format('Y-m-d') }}">
                </div>
                <div class="col-md-5">
                    <label class="form-label">Sampai Tanggal</label>
                    <input type="date" name="to" class="form-control" value="{{ $to->format('Y-m-d') }}">
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button class="btn btn-primary w-100">
                        <i class="bi bi-funnel me-1"></i>
                        Terapkan
                    </button>
                </div>
            </form>
        </div>

        <!-- Stats Cards -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon red">
                    <i class="bi bi-cart-check-fill"></i>
                </div>
                <p class="stat-label">Total Pesanan</p>
                <h3 class="stat-value">{{ $summary['total_orders'] }}</h3>
            </div>

            <div class="stat-card">
                <div class="stat-icon blue">
                    <i class="bi bi-basket2-fill"></i>
                </div>
                <p class="stat-label">Item Terjual</p>
                <h3 class="stat-value">{{ $summary['total_items'] }}</h3>
            </div>

            <div class="stat-card">
                <div class="stat-icon green">
                    <i class="bi bi-cash-coin"></i>
                </div>
                <p class="stat-label">Pendapatan Total</p>
                <h3 class="stat-value">Rp{{ number_format($summary['total_revenue'], 0, ',', '.') }}</h3>
            </div>

            <div class="stat-card">
                <div class="stat-icon orange">
                    <i class="bi bi-credit-card"></i>
                </div>
                <p class="stat-label">Cash vs QRIS</p>
                <h3 class="stat-value stat-value-small">
                    <span style="color: #22c55e;">Rp{{ number_format($summary['cash_total'], 0, ',', '.') }}</span>
                    <span style="color: #7D7D7D; font-size: 1rem;"> / </span>
                    <span style="color: #3b82f6;">Rp{{ number_format($summary['qris_total'], 0, ',', '.') }}</span>
                </h3>
            </div>
        </div>

        <!-- Table Section -->
        <div class="table-section">
            <div class="table-header">Detail Pesanan</div>

            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Kode</th>
                            <th>Customer</th>
                            <th>Metode</th>
                            <th>Total</th>
                            <th>Kasir</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($orders as $order)
                            <tr>
                                <td>{{ $order->created_at->format('d M Y') }}</td>
                                <td><strong>{{ $order->code }}</strong></td>
                                <td>{{ $order->customer_name }}</td>
                                <td>
                                    <span class="badge" style="background: rgba(59, 130, 246, 0.1); color: #3b82f6;">
                                        {{ strtoupper($order->payment_method) }}
                                    </span>
                                </td>
                                <td><strong style="color: #8B4444;">Rp{{ number_format($order->total_amount, 0, ',', '.') }}</strong></td>
                                <td>{{ $order->cashier?->name ?? '-' }}</td>
                                <td>
                                    <span class="badge {{ $order->payment_status === 'paid' ? 'success' : 'warning' }}">
                                        {{ $order->payment_status === 'paid' ? 'Lunas' : 'Pending' }}
                                    </span>
                                </td>
                                <td>
                                    @if($order->payment_status === 'paid')
                                        <a href="{{ route('cashier.reports.receipt', $order) }}" 
                                           target="_blank" 
                                           class="btn btn-sm btn-outline-primary">
                                            <i class="bi bi-receipt"></i>
                                            Cetak Struk
                                        </a>
                                    @else
                                        <span class="text-muted" style="font-size: 0.85rem;">Menunggu bayar</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8">
                                    <div class="empty-state">
                                        <i class="bi bi-inbox"></i>
                                        <p>Belum ada data untuk rentang tanggal ini.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const sidebarToggle = document.getElementById('sidebarToggle');
        const sidebar = document.getElementById('sidebar');

        sidebarToggle.addEventListener('click', function() {
            sidebar.classList.toggle('active');
        });

        document.addEventListener('click', function(event) {
            if (window.innerWidth <= 992) {
                if (!sidebar.contains(event.target) && !sidebarToggle.contains(event.target)) {
                    sidebar.classList.remove('active');
                }
            }
        });
    </script>
</body>

</html>