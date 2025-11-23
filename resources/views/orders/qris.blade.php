@extends('layouts.app', ['title' => 'Bayar QRIS'])

@section('content')
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700;900&family=Poppins:wght@300;400;600;700;800&family=Noto+Sans+JP:wght@400;700;900&display=swap');

        /* Reset-ish for this component */
        .qris-page * { 
            box-sizing: border-box; 
        }
        
        .qris-page { 
            background: linear-gradient(135deg, #FFF5EE 0%, #FFE8D6 100%);
            font-family: 'Poppins', sans-serif; 
            color: #2D2D2D; 
            min-height: 100vh;
            padding: 3rem 1rem;
            position: relative;
            overflow: hidden;
        }

        /* Decorative Elements */
        .deco-leaf { 
            position: absolute; 
            font-size: 48px;
            opacity: 0.6; 
            z-index: 1; 
            animation: float 4s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-20px) rotate(5deg); }
        }

        .deco-circle { 
            position: absolute; 
            width: 80px; 
            height: 80px; 
            border-radius: 50%; 
            background: rgba(139, 68, 68, 0.1); 
            z-index: 1; 
            animation: pulse 3s ease-in-out infinite;
        }

        @keyframes pulse {
            0%, 100% { transform: scale(1); opacity: 0.1; }
            50% { transform: scale(1.2); opacity: 0.15; }
        }

        .bg-pattern { 
            position: absolute; 
            font-size: 150px; 
            font-weight: 900; 
            color: rgba(139,68,68,0.05); 
            z-index: 0; 
            user-select: none; 
            font-family: 'Noto Sans JP', sans-serif; 
            letter-spacing: 10px;
        }

        /* Main Card */
        .qris-card { 
            position: relative; 
            max-width: 900px; 
            margin: 0 auto; 
            background: white; 
            border-radius: 30px; 
            box-shadow: 0 30px 80px rgba(0,0,0,0.12);
            overflow: hidden; 
            z-index: 2;
            animation: slideUp 0.6s ease-out;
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

        /* Header Section */
        .qris-header { 
            background: linear-gradient(135deg, #8B4444 0%, #6D3333 100%);
            padding: 2rem 2.5rem; 
            position: relative;
            overflow: hidden;
        }

        .qris-header::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -10%;
            width: 300px;
            height: 300px;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 50%;
        }

        .qris-header::after {
            content: '';
            position: absolute;
            bottom: -30%;
            left: -5%;
            width: 200px;
            height: 200px;
            background: rgba(0, 0, 0, 0.05);
            border-radius: 50%;
        }

        .header-content {
            position: relative;
            z-index: 1;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .header-title {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .header-icon {
            width: 60px;
            height: 60px;
            background: white;
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 30px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
        }

        .header-text h4 { 
            margin: 0; 
            font-family: 'Playfair Display', serif; 
            font-size: 1.8rem; 
            color: white;
            font-weight: 900;
            line-height: 1.2;
        }

        .order-code {
            font-size: 1rem;
            color: rgba(255, 255, 255, 0.8);
            font-weight: 600;
            margin-top: 0.3rem;
        }

        /* Status Badge */
        .status-badge { 
            padding: 0.7rem 1.5rem; 
            border-radius: 50px; 
            font-weight: 700; 
            font-size: 0.95rem;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        
        .status-icon {
            font-size: 1.2rem;
        }

        .status-paid { 
            background: linear-gradient(135deg, #22c55e 0%, #16a34a 100%);
            color: white;
        }
        
        .status-pending { 
            background: linear-gradient(135deg, #f97316 0%, #ea580c 100%);
            color: white;
        }

        /* Body Section */
        .qris-body { 
            display: flex; 
            gap: 3rem; 
            padding: 3rem 2.5rem; 
            align-items: center; 
        }

        .qris-body .left { 
            flex: 1; 
        }

        .qris-body .right { 
            width: 380px;
        }

        /* Left Section */
        .amount-section {
            background: linear-gradient(135deg, #FFF5EE 0%, #FFE8D6 100%);
            padding: 2rem;
            border-radius: 20px;
            margin-bottom: 2rem;
            border: 3px solid #8B4444;
            position: relative;
            overflow: hidden;
        }

        .amount-section::before {
            content: '💰';
            position: absolute;
            top: -10px;
            right: -10px;
            font-size: 80px;
            opacity: 0.1;
        }

        .amount-label { 
            color: #8B4444; 
            font-weight: 700; 
            letter-spacing: 1px; 
            font-size: 0.9rem;
            text-transform: uppercase;
            margin-bottom: 0.5rem;
        }

        .amount-value { 
            font-size: 3rem; 
            font-weight: 900; 
            color: #2D2D2D; 
            font-family: 'Playfair Display', serif;
            line-height: 1;
        }

        .amount-items {
            margin-top: 1rem;
            font-size: 0.9rem;
            color: #7D7D7D;
        }

        /* Alert Box */
        .alert-custom {
            padding: 1.5rem;
            border-radius: 15px;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: start;
            gap: 1rem;
        }

        .alert-success {
            background: linear-gradient(135deg, rgba(34, 197, 94, 0.1) 0%, rgba(22, 163, 74, 0.05) 100%);
            border: 2px solid rgba(34, 197, 94, 0.3);
        }

        .alert-warning {
            background: linear-gradient(135deg, rgba(249, 115, 22, 0.1) 0%, rgba(234, 88, 12, 0.05) 100%);
            border: 2px solid rgba(249, 115, 22, 0.3);
        }

        .alert-icon {
            font-size: 2rem;
            flex-shrink: 0;
        }

        .alert-content {
            flex: 1;
        }

        .alert-title {
            font-weight: 700;
            color: #2D2D2D;
            margin-bottom: 0.3rem;
            font-size: 1rem;
        }

        .alert-text {
            color: #5D5D5D;
            font-size: 0.95rem;
            line-height: 1.6;
        }

        /* Buttons */
        .btn-custom {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 1rem 2rem;
            border-radius: 15px;
            font-weight: 700;
            text-decoration: none;
            transition: all 0.3s;
            font-size: 1rem;
        }

        .btn-back { 
            background: white;
            border: 2px solid #8B4444;
            color: #8B4444;
        }

        .btn-back:hover {
            background: #8B4444;
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(139, 68, 68, 0.3);
        }

        /* Right Section - QR Code */
        .qris-container {
            text-align: center;
        }

        .qris-box { 
            background: white;
            border-radius: 25px; 
            padding: 2rem; 
            box-shadow: 0 20px 60px rgba(139,68,68,0.15);
            border: 4px solid #8B4444;
            position: relative;
            overflow: hidden;
        }

        .qris-box::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: linear-gradient(90deg, #8B4444, #6D3333);
        }

        .qris-img-container {
            background: linear-gradient(135deg, #FFF5EE 0%, #FFE8D6 100%);
            padding: 1.5rem;
            border-radius: 20px;
            margin-bottom: 1.5rem;
            display: inline-block;
        }

        .qris-img { 
            width: 280px; 
            height: 280px; 
            object-fit: contain; 
            display: block; 
            border-radius: 15px;
            transition: transform 0.3s;
        }

        .qris-img:hover {
            transform: scale(1.05);
        }

        .qris-paid .qris-img {
            filter: grayscale(0.3) brightness(0.95);
        }

        .hint { 
            font-size: 0.95rem; 
            color: #7D7D7D;
            line-height: 1.6;
        }

        .qris-code {
            background: #FFF5EE;
            padding: 0.8rem 1.5rem;
            border-radius: 12px;
            margin-top: 1rem;
            display: inline-block;
        }

        .qris-code-label {
            font-size: 0.8rem;
            color: #7D7D7D;
            margin-bottom: 0.3rem;
        }

        .qris-code-value {
            font-size: 1.2rem;
            font-weight: 900;
            color: #8B4444;
            font-family: 'Courier New', monospace;
        }

        /* Steps */
        .steps {
            margin-top: 2rem;
        }

        .step-item {
            display: flex;
            align-items: start;
            gap: 1rem;
            margin-bottom: 1.5rem;
        }

        .step-number {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, #8B4444 0%, #6D3333 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 900;
            font-size: 1.1rem;
            flex-shrink: 0;
        }

        .step-content {
            flex: 1;
            padding-top: 0.5rem;
        }

        .step-title {
            font-weight: 700;
            color: #2D2D2D;
            margin-bottom: 0.3rem;
        }

        .step-text {
            font-size: 0.9rem;
            color: #7D7D7D;
            line-height: 1.5;
        }

        /* Footer */
        .qris-footer { 
            padding: 1.5rem 2.5rem;
            background: linear-gradient(90deg, rgba(139,68,68,0.05), rgba(255,255,255,0));
            border-top: 2px solid #F5E6D3;
            text-align: center;
        }

        .footer-text {
            font-size: 0.9rem;
            color: #7D7D7D;
        }

        .footer-text a {
            color: #8B4444;
            font-weight: 700;
            text-decoration: none;
        }

        .footer-text a:hover {
            text-decoration: underline;
        }

        /* Responsive */
        @media(max-width: 768px){
            .qris-page {
                padding: 2rem 1rem;
            }

            .qris-body { 
                flex-direction: column;
                padding: 2rem 1.5rem;
                gap: 2rem;
            }

            .qris-body .right { 
                width: 100%; 
            }

            .qris-header {
                padding: 1.5rem;
            }

            .header-content {
                flex-direction: column;
                text-align: center;
            }

            .header-title {
                flex-direction: column;
            }

            .header-text h4 {
                font-size: 1.5rem;
            }

            .amount-value {
                font-size: 2.5rem;
            }

            .qris-img { 
                width: 240px; 
                height: 240px; 
            }

            .bg-pattern {
                font-size: 80px;
            }
        }
    </style>

    <section class="qris-page">
        <!-- Decorative background elements -->
        <div class="deco-leaf" style="top: 10%; left: 5%;">🌿</div>
        <div class="deco-leaf" style="top: 60%; right: 8%;">🍃</div>
        <div class="deco-circle" style="top: 20%; right: 15%;"></div>
        <div class="deco-circle" style="bottom: 15%; left: 10%;"></div>
        <div class="bg-pattern" style="top: 5%; left: -5%;">味</div>
        <div class="bg-pattern" style="bottom: 10%; right: -10%; font-size: 120px;">美味</div>

        <div class="container position-relative">
            <div class="qris-card">
                <!-- Header -->
                <div class="qris-header">
                    <div class="header-content">
                        <div class="header-title">
                            <div class="header-icon">📱</div>
                            <div class="header-text">
                                <h4>Pembayaran QRIS</h4>
                                <div class="order-code">Order: {{ $order->code }}</div>
                            </div>
                        </div>

                        @if($order->payment_status === 'paid')
                            <div class="status-badge status-paid">
                                <span class="status-icon">✓</span>
                                <span>Sudah Dibayar</span>
                            </div>
                        @else
                            <div class="status-badge status-pending">
                                <span class="status-icon">⏳</span>
                                <span>Menunggu Pembayaran</span>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Body -->
                <div class="qris-body">
                    <!-- Left Section -->
                    <div class="left">
                        <!-- Amount Section -->
                        <div class="amount-section">
                            <div class="amount-label">Total Pembayaran</div>
                            <div class="amount-value">Rp{{ number_format($order->total_amount, 0, ',', '.') }}</div>
                            <div class="amount-items">{{ $order->total_items }} item pesanan</div>
                        </div>

                        @if($order->payment_status === 'paid')
                            <!-- Success Alert -->
                            <div class="alert-custom alert-success">
                                <div class="alert-icon">✅</div>
                                <div class="alert-content">
                                    <div class="alert-title">Pembayaran Berhasil!</div>
                                    <div class="alert-text">
                                        Pembayaran sudah dikonfirmasi oleh kasir. Silakan tunggu pesanan Anda diproses. Terima kasih sudah berbelanja di Katsuki Choco!
                                    </div>
                                </div>
                            </div>

                            <a href="{{ route('orders.show', $order->code) }}" class="btn-custom btn-back">
                                <span>←</span>
                                <span>Lihat Detail Pesanan</span>
                            </a>
                        @else
                            <!-- Instructions -->
                            <div class="alert-custom alert-warning">
                                <div class="alert-icon">📱</div>
                                <div class="alert-content">
                                    <div class="alert-title">Cara Pembayaran</div>
                                    <div class="alert-text">
                                        Scan QR Code dengan aplikasi pembayaran Anda (GoPay, OVO, Dana, ShopeePay, dll). Setelah membayar, tunjukkan bukti ke kasir untuk konfirmasi.
                                    </div>
                                </div>
                            </div>

                            <!-- Steps -->
                            <div class="steps">
                                <div class="step-item">
                                    <div class="step-number">1</div>
                                    <div class="step-content">
                                        <div class="step-title">Buka Aplikasi Pembayaran</div>
                                        <div class="step-text">Buka aplikasi e-wallet favorit Anda</div>
                                    </div>
                                </div>
                                <div class="step-item">
                                    <div class="step-number">2</div>
                                    <div class="step-content">
                                        <div class="step-title">Scan QR Code</div>
                                        <div class="step-text">Arahkan kamera ke QR Code di sebelah kanan</div>
                                    </div>
                                </div>
                                <div class="step-item">
                                    <div class="step-number">3</div>
                                    <div class="step-content">
                                        <div class="step-title">Konfirmasi Pembayaran</div>
                                        <div class="step-text">Tunjukkan bukti pembayaran ke kasir</div>
                                    </div>
                                </div>
                            </div>

                            <a href="{{ route('orders.show', $order->code) }}" class="btn-custom btn-back">
                                <span>←</span>
                                <span>Kembali ke Ringkasan</span>
                            </a>
                        @endif
                    </div>

                    <!-- Right Section - QR Code -->
                    <div class="right">
                        <div class="qris-container {{ $order->payment_status === 'paid' ? 'qris-paid' : '' }}">
                            <div class="qris-box">
                                <div class="qris-img-container">
                                    <img src="https://api.qrserver.com/v1/create-qr-code/?size=280x280&data={{ urlencode($order->code) }}" 
                                         alt="QRIS" 
                                         class="qris-img"
                                         id="qrisImage">
                                </div>

                                @if($order->payment_status === 'paid')
                                    <div class="hint">
                                        <strong style="color: #22c55e;">✓ Pembayaran Selesai</strong><br>
                                        QR Code ini sudah tidak aktif
                                    </div>
                                @else
                                    <div class="hint">
                                        <strong>Scan untuk Bayar</strong><br>
                                        QR Code berlaku sampai konfirmasi
                                    </div>
                                @endif

                                <div class="qris-code">
                                    <div class="qris-code-label">Kode Order</div>
                                    <div class="qris-code-value">{{ $order->code }}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Footer -->
                <div class="qris-footer">
                    <div class="footer-text">
                        Butuh bantuan? Hubungi kasir atau <a href="mailto:support@katsukichoco.com">customer support</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    @push('scripts')
    <script>
        (function(){
            const status = "{{ $order->payment_status }}";
            const qrisImage = document.getElementById('qrisImage');
            
            // Add subtle animation to QR code if payment is pending
            if(status !== 'paid' && qrisImage){
                let scale = 1;
                setInterval(() => {
                    scale = scale === 1 ? 1.02 : 1;
                    qrisImage.style.transform = `scale(${scale})`;
                }, 2000);
            }

            // Optional: Auto-refresh page every 30 seconds to check payment status
            if(status !== 'paid'){
                setTimeout(() => {
                    location.reload();
                }, 30000); // 30 seconds
            }
        })();
    </script>
    @endpush

@endsection