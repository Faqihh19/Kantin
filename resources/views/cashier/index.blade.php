<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Kasir - Katsuki Choco</title>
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

        /* ===== CARDS ===== */
        .card-custom {
            background: white;
            border-radius: 20px;
            padding: 2rem;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            margin-bottom: 2rem;
            transition: all 0.3s;
        }

        .card-custom:hover {
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.12);
        }

        .card-header-custom {
            background: white;
            border-bottom: 2px solid #F5E6D3;
            padding-bottom: 1rem;
            margin-bottom: 1.5rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .card-header-custom h5 {
            font-family: 'Playfair Display', serif;
            color: #2D2D2D;
            font-size: 1.5rem;
            font-weight: 900;
            margin: 0;
        }

        .badge-custom {
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.85rem;
        }

        .badge-warning {
            background: rgba(249, 115, 22, 0.1);
            color: #f97316;
        }

        .badge-success {
            background: rgba(34, 197, 94, 0.1);
            color: #22c55e;
        }

        .badge-secondary {
            background: rgba(107, 114, 128, 0.1);
            color: #6b7280;
        }

        /* ===== FORM ===== */
        .form-label {
            font-weight: 600;
            color: #2D2D2D;
            margin-bottom: 0.5rem;
        }

        .form-select,
        .form-control {
            border: 2px solid #F5E6D3;
            border-radius: 12px;
            padding: 0.8rem 1rem;
            transition: all 0.3s;
            font-size: 0.95rem;
        }

        .form-select:focus,
        .form-control:focus {
            border-color: #8B4444;
            box-shadow: 0 0 0 0.2rem rgba(139, 68, 68, 0.15);
        }

        /* ===== LIST GROUP ===== */
        .list-group-item {
            border: none;
            border-radius: 10px;
            margin-bottom: 0.5rem;
            padding: 1rem;
            background: #FFF5EE;
            transition: all 0.3s;
        }

        .list-group-item:hover {
            background: #F5E6D3;
            transform: translateX(5px);
        }

        /* ===== BUTTONS ===== */
        .btn-custom {
            padding: 0.8rem 1.5rem;
            border-radius: 12px;
            border: none;
            font-weight: 600;
            font-size: 0.95rem;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn-success-custom {
            background: #22c55e;
            color: white;
        }

        .btn-success-custom:hover {
            background: #16a34a;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(34, 197, 94, 0.3);
            color: white;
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
        }

        @media (max-width: 768px) {
            .topbar-title h2 {
                font-size: 1.5rem;
            }

            .card-custom {
                padding: 1.5rem;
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
                <a href="" class="active">
                    <i class="bi bi-speedometer2"></i>
                    <span>Dashboard</span>
                </a>
            </li>
            <li>
                <a href="{{ route('cashier.reports.index') }}">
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
                <h2>Dashboard Kasir</h2>
                <p>Pilih customer untuk lihat detail dan konfirmasi pembayaran.</p>
            </div>
        </div>

        <!-- Select Customer Card -->
        <div class="card-custom">
            <label class="form-label">Customer menunggu pembayaran</label>
            <select id="orderSelect" class="form-select">
                <option value="">Pilih customer...</option>
                @foreach($orders as $order)
                    <option value="{{ $order->id }}">{{ $order->customer_name }} - {{ $order->code }}</option>
                @endforeach
            </select>
        </div>

        <!-- Order Detail Card -->
        <div id="orderDetail" class="card-custom d-none">
            <div class="card-header-custom">
                <div>
                    <h5 id="detailCustomer" class="mb-0"></h5>
                    <small id="detailCode" class="text-muted"></small>
                </div>
                <span class="badge-custom badge-warning" id="detailStatus"></span>
            </div>

            <div class="row">
                <div class="col-lg-6 mb-4 mb-lg-0">
                    <h6 class="mb-3" style="font-weight: 700; color: #2D2D2D;">Item Pesanan</h6>
                    <ul class="list-group" id="detailItems"></ul>
                </div>

                <div class="col-lg-6">
                    <h6 class="mb-3" style="font-weight: 700; color: #2D2D2D;">Ringkasan Pembayaran</h6>
                    
                    <div class="p-3 mb-3" style="background: #FFF5EE; border-radius: 12px;">
                        <p class="mb-2" style="color: #7D7D7D;">Total item: <strong style="color: #2D2D2D;" id="detailTotalItems"></strong></p>
                        <p class="mb-0" style="color: #7D7D7D;">Total bayar: <strong style="color: #8B4444; font-size: 1.3rem;" id="detailTotalAmount"></strong></p>
                    </div>

                    <form method="POST" id="paymentForm">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Metode Pembayaran</label>
                            <select name="payment_type" class="form-select" id="paymentType">
                                <option value="cash">Cash</option>
                                <option value="qris">QRIS</option>
                            </select>
                        </div>

                        <div class="mb-3" id="cashInputGroup">
                            <label class="form-label">Nominal Diterima</label>
                            <input type="number" name="amount_paid" class="form-control" placeholder="Contoh: 20000" id="amountPaidInput">
                            <small class="text-muted d-block mt-2">Masukkan nominal jika pembayaran cash.</small>
                            <small class="text-muted" id="cashChangeInfo" style="font-weight: 600;"></small>
                        </div>

                        <div class="mb-3 d-none" id="qrisNote">
                            <label class="form-label">Catatan / Ref QRIS</label>
                            <input type="text" name="reference" class="form-control" placeholder="Contoh: 123ABC">
                        </div>

                        <button class="btn-custom btn-success-custom w-100" type="submit">
                            <i class="bi bi-check-circle"></i>
                            Konfirmasi Pembayaran
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Sidebar Toggle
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

        // Payment Logic
        const orders = @json($orders);
        const orderSelect = document.getElementById('orderSelect');
        const orderDetailCard = document.getElementById('orderDetail');
        const detailCustomer = document.getElementById('detailCustomer');
        const detailCode = document.getElementById('detailCode');
        const detailStatus = document.getElementById('detailStatus');
        const detailItems = document.getElementById('detailItems');
        const detailTotalItems = document.getElementById('detailTotalItems');
        const detailTotalAmount = document.getElementById('detailTotalAmount');
        const paymentForm = document.getElementById('paymentForm');
        const paymentType = document.getElementById('paymentType');
        const cashInputGroup = document.getElementById('cashInputGroup');
        const qrisNote = document.getElementById('qrisNote');
        const amountPaidInput = document.getElementById('amountPaidInput');
        const cashChangeInfo = document.getElementById('cashChangeInfo');
        let selectedOrder = null;

        const statusMapping = {
            unpaid: { text: 'Payment Pending', badge: 'warning' },
            waiting_payment: { text: 'Menunggu Pembayaran', badge: 'warning' },
            paid: { text: 'Lunas', badge: 'success' },
            cancelled: { text: 'Dibatalkan', badge: 'secondary' },
        };

        orderSelect.addEventListener('change', function () {
            const selected = orders.find(o => o.id == this.value);
            if (!selected) {
                orderDetailCard.classList.add('d-none');
                return;
            }
            selectedOrder = selected;

            detailCustomer.textContent = selected.customer_name;
            detailCode.textContent = `${selected.code} | ${selected.customer_phone}`;
            const paymentState = selected.payment_status ?? selected.status;
            const statusDisplay = statusMapping[paymentState] ?? { text: paymentState, badge: 'secondary' };
            detailStatus.textContent = statusDisplay.text;
            detailStatus.className = `badge-custom badge-${statusDisplay.badge}`;

            detailItems.innerHTML = '';
            selected.items.forEach(item => {
                detailItems.innerHTML += `<li class="list-group-item d-flex justify-content-between">
                    <span style="font-weight: 600; color: #2D2D2D;">${item.menu_name} <span style="color: #7D7D7D;">(${item.quantity}x)</span></span>
                    <span style="font-weight: 700; color: #8B4444;">Rp${Number(item.subtotal).toLocaleString('id-ID')}</span>
                </li>`;
            });

            detailTotalItems.textContent = selected.total_items;
            detailTotalAmount.textContent = `Rp${Number(selected.total_amount).toLocaleString('id-ID')}`;

            paymentForm.action = `/cashier/orders/${selected.id}/pay`;
            paymentType.value = selected.payment_method ?? 'cash';
            paymentType.dispatchEvent(new Event('change'));
            updateCashChange();

            orderDetailCard.classList.remove('d-none');
        });

        paymentType.addEventListener('change', function () {
            if (this.value === 'cash') {
                cashInputGroup.classList.remove('d-none');
                qrisNote.classList.add('d-none');
                updateCashChange();
            } else {
                cashInputGroup.classList.add('d-none');
                qrisNote.classList.remove('d-none');
                cashChangeInfo.textContent = '';
            }
        });

        amountPaidInput?.addEventListener('input', updateCashChange);

        function updateCashChange() {
            if (!selectedOrder || paymentType.value !== 'cash') {
                cashChangeInfo.textContent = '';
                cashChangeInfo.classList.remove('text-danger');
                return;
            }
            const amountPaid = parseInt(amountPaidInput.value || '0', 10);
            if (Number.isNaN(amountPaid) || amountPaid === 0) {
                cashChangeInfo.textContent = '';
                cashChangeInfo.classList.remove('text-danger');
                return;
            }
            const change = amountPaid - selectedOrder.total_amount;
            if (change < 0) {
                cashChangeInfo.textContent = `⚠️ Nominal kurang Rp${Math.abs(change).toLocaleString('id-ID')}`;
                cashChangeInfo.classList.add('text-danger');
                return;
            }
            cashChangeInfo.classList.remove('text-danger');
            cashChangeInfo.textContent = `✓ Kembalian Rp${change.toLocaleString('id-ID')}`;
            cashChangeInfo.style.color = '#22c55e';
        }
    </script>
</body>
</html>