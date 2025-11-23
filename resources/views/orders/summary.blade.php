@extends('layouts.app', ['title' => 'Ringkasan Pesanan'])

@section('content')
<style>
    /* ============= GLOBAL STYLING ============= */
    body {
        background: #FFF5EE !important;
        font-family: 'Poppins', sans-serif !important;
        color: #2D2D2D !important;
    }

    h1, h2, h3, h4, h5, h6 {
        font-family: 'Playfair Display', serif !important;
    }

    /* ============= DECORATIVE ELEMENTS ============= */
    .deco-leaf {
        position: absolute;
        width: 35px;
        height: 35px;
        opacity: 0.5;
        z-index: 1;
        animation: float 3s ease-in-out infinite;
    }

    .deco-circle {
        position: absolute;
        width: 20px;
        height: 20px;
        border-radius: 50%;
        background: #8B4444;
        opacity: 0.3;
        z-index: 1;
    }

    .bg-pattern {
        position: absolute;
        font-size: 100px;
        font-weight: 900;
        color: rgba(139, 68, 68, 0.08);
        opacity: 0.5;
        z-index: 0;
        user-select: none;
        font-family: 'Noto Sans JP', 'Hiragino Sans', sans-serif;
    }

    @keyframes float {
        0%, 100% { transform: translateY(0px); }
        50% { transform: translateY(-15px); }
    }

    /* ============= SUMMARY SECTION ============= */
    .summary-section {
        padding: 4rem 0 5rem 0;
        position: relative;
        overflow: hidden;
    }

    .summary-title {
        font-size: 3rem;
        font-weight: 900;
        color: #2D2D2D;
        margin-bottom: 1rem;
        text-align: center;
        position: relative;
        z-index: 2;
    }

    .summary-title .highlight {
        color: #8B4444;
    }

    .summary-subtitle {
        text-align: center;
        color: #5D5D5D;
        font-size: 1.1rem;
        margin-bottom: 3rem;
        position: relative;
        z-index: 2;
    }

    /* ============= ORDER CARD ============= */
    .order-summary-card {
        background: white;
        border-radius: 30px;
        border: none;
        box-shadow: 0 15px 60px rgba(0, 0, 0, 0.1);
        overflow: hidden;
        transition: all 0.3s ease;
        position: relative;
        z-index: 2;
    }

    .order-summary-card:hover {
        box-shadow: 0 20px 70px rgba(139, 68, 68, 0.15);
    }

    /* ============= CARD HEADER ============= */
    .order-card-header {
        background: linear-gradient(135deg, #8B4444 0%, #6D3333 100%);
        color: white;
        padding: 2rem 2.5rem;
        border: none;
        position: relative;
        overflow: hidden;
    }

    .order-card-header::before {
        content: '🎉';
        position: absolute;
        font-size: 100px;
        opacity: 0.1;
        right: -20px;
        top: -20px;
        transform: rotate(-15deg);
    }

    .order-code {
        font-size: 1.5rem;
        font-weight: 800;
        margin-bottom: 0.5rem;
        font-family: 'Playfair Display', serif;
    }

    .order-status-wrapper {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        margin-top: 0.75rem;
    }

    .status-badge {
        background: rgba(255, 255, 255, 0.2);
        padding: 8px 20px;
        border-radius: 50px;
        font-weight: 700;
        font-size: 0.95rem;
        text-transform: capitalize;
        border: 2px solid rgba(255, 255, 255, 0.3);
        display: inline-block;
    }

    /* ============= CARD BODY ============= */
    .order-card-body {
        padding: 2.5rem;
    }

    /* ============= INFO SECTION ============= */
    .info-section {
        background: #FAFAFA;
        border-radius: 20px;
        padding: 2rem;
        margin-bottom: 2.5rem;
    }

    .info-box {
        padding: 1rem 0;
    }

    .info-box h6 {
        color: #8B4444;
        font-weight: 700;
        font-size: 0.9rem;
        margin-bottom: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .info-box p {
        color: #2D2D2D;
        font-weight: 600;
        margin-bottom: 0.25rem;
        font-size: 1rem;
    }

    .info-box .text-muted {
        color: #7D7D7D !important;
        font-weight: 500;
    }

    .info-box .text-uppercase {
        font-weight: 700;
        color: #2D2D2D;
    }

    .total-amount {
        text-align: right;
    }

    .total-amount h6 {
        color: #8B4444;
    }

    .total-amount .amount {
        font-size: 2rem;
        font-weight: 900;
        color: #8B4444;
        font-family: 'Playfair Display', serif;
    }

    /* ============= TABLE STYLING ============= */
    .items-table-wrapper {
        background: white;
        border-radius: 20px;
        padding: 1.5rem;
        border: 2px solid #F5F5F5;
        margin-bottom: 2rem;
    }

    .items-table-title {
        font-size: 1.3rem;
        font-weight: 800;
        color: #2D2D2D;
        margin-bottom: 1.5rem;
        padding-bottom: 1rem;
        border-bottom: 2px solid #F0F0F0;
    }

    .table {
        margin-bottom: 0;
    }

    .table thead th {
        border-bottom: 2px solid #E0E0E0;
        color: #2D2D2D;
        font-weight: 700;
        padding: 1rem 0.75rem;
        font-size: 0.95rem;
        background: #FAFAFA;
    }

    .table tbody td {
        padding: 1.25rem 0.75rem;
        vertical-align: middle;
        border-bottom: 1px solid #F5F5F5;
        color: #2D2D2D;
        font-weight: 500;
    }

    .table tbody tr:last-child td {
        border-bottom: none;
    }

    .table tbody td:first-child {
        font-weight: 700;
        color: #2D2D2D;
    }

    /* ============= ACTION SECTION ============= */
    .action-section {
        background: #FAFAFA;
        border-radius: 20px;
        padding: 2rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 2rem;
        flex-wrap: wrap;
    }

    .action-info {
        flex: 1;
    }

    .action-info p {
        margin-bottom: 0.5rem;
        color: #5D5D5D;
        font-size: 1rem;
    }

    .action-info .main-message {
        font-weight: 700;
        color: #2D2D2D;
        font-size: 1.1rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .action-buttons {
        display: flex;
        gap: 1rem;
        flex-wrap: wrap;
    }

    /* ============= BUTTONS ============= */
    .btn-qris {
        background: linear-gradient(135deg, #8B4444 0%, #6D3333 100%);
        color: white;
        border: none;
        border-radius: 50px;
        padding: 12px 28px;
        font-weight: 700;
        font-size: 1rem;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        box-shadow: 0 6px 20px rgba(139, 68, 68, 0.3);
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }

    .btn-qris:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 30px rgba(139, 68, 68, 0.4);
        background: linear-gradient(135deg, #6D3333 0%, #5c1c1c 100%);
        color: white;
    }

    .btn-back {
        background: transparent;
        color: #8B4444;
        border: 2px solid #8B4444;
        border-radius: 50px;
        padding: 12px 28px;
        font-weight: 700;
        font-size: 1rem;
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }

    .btn-back:hover {
        background: #8B4444;
        color: white;
        transform: translateY(-3px);
        box-shadow: 0 6px 20px rgba(139, 68, 68, 0.3);
    }

    /* ============= SUCCESS ICON ============= */
    .success-icon-wrapper {
        text-align: center;
        margin-bottom: 2rem;
        position: relative;
        z-index: 2;
    }

    .success-icon {
        width: 100px;
        height: 100px;
        background: linear-gradient(135deg, #8B4444 0%, #6D3333 100%);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1rem auto;
        font-size: 3rem;
        animation: scaleIn 0.5s ease-out;
        box-shadow: 0 10px 30px rgba(139, 68, 68, 0.3);
    }

    @keyframes scaleIn {
        0% {
            transform: scale(0);
            opacity: 0;
        }
        50% {
            transform: scale(1.1);
        }
        100% {
            transform: scale(1);
            opacity: 1;
        }
    }

    .success-message {
        font-size: 1.2rem;
        font-weight: 700;
        color: #2D2D2D;
        margin-bottom: 0.5rem;
    }

    .success-submessage {
        color: #5D5D5D;
        font-size: 1rem;
    }

    /* ============= RESPONSIVE ============= */
    @media (max-width: 768px) {
        .summary-title {
            font-size: 2rem;
        }

        .order-card-header {
            padding: 1.5rem;
        }

        .order-code {
            font-size: 1.2rem;
        }

        .order-card-body {
            padding: 1.5rem;
        }

        .info-section {
            padding: 1.5rem;
        }

        .total-amount {
            text-align: left;
            margin-top: 1rem;
        }

        .action-section {
            padding: 1.5rem;
        }

        .action-buttons {
            width: 100%;
        }

        .btn-qris,
        .btn-back {
            width: 100%;
            justify-content: center;
        }

        .bg-pattern {
            font-size: 60px;
        }
    }

    @media (max-width: 576px) {
        .summary-title {
            font-size: 1.75rem;
        }

        .total-amount .amount {
            font-size: 1.5rem;
        }
    }
</style>

<!-- ==================== SUMMARY SECTION ==================== -->
<div class="summary-section">
    <div class="container">
        <!-- Decorative elements -->
        <div class="deco-leaf" style="top: 50px; left: 50px;">🌿</div>
        <div class="deco-leaf" style="top: 150px; right: 100px;">🌿</div>
        <div class="deco-leaf" style="bottom: 100px; left: 150px;">🌿</div>
        <div class="deco-circle" style="top: 100px; left: 200px;"></div>
        <div class="deco-circle" style="top: 200px; right: 150px;"></div>
        <div class="deco-circle" style="bottom: 150px; right: 200px;"></div>
        <div class="bg-pattern" style="top: 50px; left: -80px;">注文</div>
        <div class="bg-pattern" style="top: 100px; right: -100px;">完了</div>
        <div class="bg-pattern" style="bottom: 50px; left: 50%;">ありがとう</div>

        <!-- Success Icon -->
        <div class="success-icon-wrapper">
            <div class="success-icon">
                ✓
            </div>
            <div class="success-message">Pesanan Berhasil Dibuat!</div>
            <div class="success-submessage">Terima kasih telah memesan di Katsuki Choco</div>
        </div>

        <!-- Order Summary Card -->
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="card order-summary-card">
                    <!-- Card Header -->
                    <div class="order-card-header">
                        <div class="row align-items-center">
                            <div class="col-md-6">
                                <div class="order-code">
                                    📋 {{ $order->code }}
                                </div>
                                <div style="color: rgba(255,255,255,0.9); font-size: 0.95rem;">
                                    Kode Pesanan Anda
                                </div>
                            </div>
                            <div class="col-md-6 text-md-end mt-3 mt-md-0">
                                <div class="order-status-wrapper justify-content-md-end">
                                    <span style="color: rgba(255,255,255,0.9);">Status:</span>
                                    <span class="status-badge">
                                        {{ str_replace('_', ' ', $order->status) }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Card Body -->
                    <div class="order-card-body">
                        <!-- Customer Info Section -->
                        <div class="info-section">
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="info-box">
                                        <h6>👤 Customer</h6>
                                        <p>{{ $order->customer_name }}</p>
                                        <p class="text-muted">📱 {{ $order->customer_phone }}</p>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="info-box">
                                        <h6>💳 Metode Pembayaran</h6>
                                        <p class="text-uppercase">{{ $order->payment_method }}</p>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="info-box total-amount">
                                        <h6>💰 Total Bayar</h6>
                                        <p class="amount">Rp{{ number_format($order->total_amount, 0, ',', '.') }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Items Table -->
                        <div class="items-table-wrapper">
                            <h6 class="items-table-title">🍱 Detail Pesanan</h6>
                            <div class="table-responsive">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>Menu</th>
                                            <th style="width: 80px;">Qty</th>
                                            <th style="width: 150px;">Harga</th>
                                            <th style="width: 150px;">Subtotal</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($order->items as $item)
                                        <tr>
                                            <td>{{ $item->menu_name }}</td>
                                            <td>{{ $item->quantity }}x</td>
                                            <td>Rp{{ number_format($item->price, 0, ',', '.') }}</td>
                                            <td><strong>Rp{{ number_format($item->subtotal, 0, ',', '.') }}</strong></td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- Action Section -->
                        <div class="action-section">
                            <div class="action-info">
                                <p class="main-message">
                                    <span>✨</span>
                                    <span>Tunjukkan kode pesanan ini ke kasir</span>
                                </p>
                                @if($order->payment_method === 'qris')
                                <p style="margin-top: 0.5rem;">
                                    Atau scan QRIS untuk pembayaran digital
                                </p>
                                @endif
                            </div>
                            <div class="action-buttons">
                                @if($order->payment_method === 'qris')
                                <a href="{{ route('orders.qris', $order->code) }}" class="btn-qris">
                                    <span>📱</span>
                                    <span>Lihat QRIS</span>
                                </a>
                                @endif
                                <a href="{{ route('landing') }}" class="btn-back">
                                    <span>←</span>
                                    <span>Kembali ke Menu</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection