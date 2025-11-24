<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Struk {{ $order->code }} - Katsuki Choco</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=Poppins:wght@400;600;700&display=swap');

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', 'Courier New', monospace;
            background: #FFF5EE;
            padding: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
        }

        .receipt {
            max-width: 400px;
            width: 100%;
            background: white;
            padding: 30px;
            border-radius: 20px;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.15);
            border: 3px solid #8B4444;
        }

        /* Header */
        .header {
            text-align: center;
            padding-bottom: 20px;
            border-bottom: 2px dashed #8B4444;
            margin-bottom: 20px;
        }

        .logo-container {
            margin-bottom: 10px;
        }

        .logo {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            border: 3px solid #8B4444;
            object-fit: cover;
            margin: 0 auto;
            display: block;
        }

        .footer-brand-logo {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            border: 2px solid #8B4444;
            object-fit: cover;
        }

        .brand-name {
            font-family: 'Playfair Display', serif;
            font-size: 28px;
            font-weight: 900;
            color: #8B4444;
            margin: 10px 0 5px 0;
        }

        .brand-tagline {
            font-size: 12px;
            color: #7D7D7D;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .receipt-title {
            background: linear-gradient(135deg, #8B4444 0%, #6D3333 100%);
            color: white;
            padding: 8px 16px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 700;
            margin-top: 15px;
            display: inline-block;
        }

        /* Meta Info */
        .meta {
            background: #FFF5EE;
            padding: 15px;
            border-radius: 12px;
            margin-bottom: 20px;
            font-size: 13px;
            line-height: 1.8;
        }

        .meta-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 5px;
        }

        .meta-row:last-child {
            margin-bottom: 0;
        }

        .meta-label {
            color: #7D7D7D;
            font-weight: 600;
        }

        .meta-value {
            color: #2D2D2D;
            font-weight: 700;
            text-align: right;
        }

        .order-code {
            color: #8B4444;
            font-weight: 900;
            font-size: 16px;
        }

        /* Items Section */
        .items-section {
            margin-bottom: 20px;
        }

        .items-header {
            font-family: 'Playfair Display', serif;
            font-size: 18px;
            font-weight: 900;
            color: #2D2D2D;
            margin-bottom: 12px;
            padding-bottom: 8px;
            border-bottom: 2px solid #F5E6D3;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
        }

        thead th {
            background: #F5E6D3;
            color: #2D2D2D;
            font-weight: 700;
            text-transform: uppercase;
            font-size: 11px;
            padding: 10px 8px;
            text-align: left;
            letter-spacing: 0.5px;
        }

        thead th:last-child {
            text-align: right;
        }

        tbody td {
            padding: 10px 8px;
            border-bottom: 1px dashed #F5E6D3;
            color: #5D5D5D;
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        .item-name {
            color: #2D2D2D;
            font-weight: 600;
        }

        .item-qty {
            color: #7D7D7D;
            font-size: 12px;
        }

        .text-right {
            text-align: right;
        }

        /* Totals Section */
        .totals {
            background: #FFF5EE;
            padding: 15px;
            border-radius: 12px;
            margin-bottom: 20px;
            border-top: 3px solid #8B4444;
        }

        .total-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 8px;
            font-size: 13px;
        }

        .total-row:last-child {
            margin-bottom: 0;
        }

        .total-label {
            color: #7D7D7D;
            font-weight: 600;
        }

        .total-value {
            color: #2D2D2D;
            font-weight: 700;
            text-align: right;
        }

        .grand-total {
            background: white;
            padding: 12px;
            border-radius: 8px;
            margin-top: 12px;
            border: 2px solid #8B4444;
        }

        .grand-total .total-label {
            color: #8B4444;
            font-weight: 700;
            font-size: 14px;
        }

        .grand-total .total-value {
            color: #8B4444;
            font-weight: 900;
            font-size: 18px;
        }

        .payment-method {
            display: inline-block;
            background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
            color: white;
            padding: 4px 12px;
            border-radius: 6px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .payment-method.cash {
            background: linear-gradient(135deg, #22c55e 0%, #16a34a 100%);
        }

        /* Footer */
        .footer {
            text-align: center;
            padding-top: 20px;
            border-top: 2px dashed #8B4444;
        }

        .thankyou {
            font-size: 14px;
            color: #2D2D2D;
            margin-bottom: 10px;
            font-weight: 600;
        }

        .thankyou-icon {
            font-size: 24px;
            margin-bottom: 5px;
            display: block;
        }

        .footer-note {
            font-size: 11px;
            color: #7D7D7D;
            line-height: 1.5;
            margin-bottom: 10px;
        }

        .footer-brand {
            font-family: 'Playfair Display', serif;
            font-size: 16px;
            font-weight: 700;
            color: #8B4444;
        }

        .footer-tagline {
            font-size: 10px;
            color: #7D7D7D;
            margin-top: 3px;
        }

        /* Decorative Elements */
        .deco-corner {
            position: absolute;
            width: 30px;
            height: 30px;
            font-size: 20px;
            opacity: 0.3;
        }

        .deco-top-left {
            top: 10px;
            left: 10px;
        }

        .deco-top-right {
            top: 10px;
            right: 10px;
        }

        .deco-bottom-left {
            bottom: 10px;
            left: 10px;
        }

        .deco-bottom-right {
            bottom: 10px;
            right: 10px;
        }

        /* Print Styles */
        @media print {
            body {
                background: white;
                padding: 0;
            }

            .receipt {
                box-shadow: none;
                border-radius: 0;
                max-width: 100%;
            }
        }

        @page {
            size: 80mm auto;
            margin: 5mm;
        }
    </style>
</head>
<body>
    <div class="receipt">
        <!-- Decorative Corners -->
        <span class="deco-corner deco-top-left">🌿</span>
        <span class="deco-corner deco-top-right">🌿</span>
        
        <!-- Header -->
        <div class="header">
            <div class="logo-container">
                <img src="{{ asset('storage/asset/logo.png') }}" alt="logo" class="footer-brand-logo">
            </div>
            <h1 class="brand-name">Katsuki Choco</h1>
            <p class="brand-tagline">Japanese Chicken Katsu & Choco Drink</p>
            <span class="receipt-title">📄 STRUK PEMBAYARAN</span>
        </div>

        <!-- Meta Info -->
        <div class="meta">
            <div class="meta-row">
                <span class="meta-label">Kode Order</span>
                <span class="meta-value order-code">{{ $order->code }}</span>
            </div>
            <div class="meta-row">
                <span class="meta-label">Tanggal</span>
                <span class="meta-value">{{ $order->created_at->format('d/m/Y H:i') }}</span>
            </div>
            <div class="meta-row">
                <span class="meta-label">Kasir</span>
                <span class="meta-value">{{ $order->cashier?->name ?? '-' }}</span>
            </div>
            <div class="meta-row">
                <span class="meta-label">Customer</span>
                <span class="meta-value">{{ $order->customer_name }}</span>
            </div>
            <div class="meta-row">
                <span class="meta-label">No. HP</span>
                <span class="meta-value">{{ $order->customer_phone }}</span>
            </div>
        </div>

        <!-- Items Section -->
        <div class="items-section">
            <div class="items-header">Item Pesanan</div>
            <table>
                <thead>
                    <tr>
                        <th>Item</th>
                        <th class="text-right">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($order->items as $item)
                        <tr>
                            <td>
                                <span class="item-name">{{ $item->menu_name }}</span>
                                <span class="item-qty"> x{{ $item->quantity }}</span>
                            </td>
                            <td class="text-right">
                                <strong style="color: #8B4444;">Rp{{ number_format($item->subtotal, 0, ',', '.') }}</strong>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Totals Section -->
        <div class="totals">
            <div class="total-row">
                <span class="total-label">Total Item</span>
                <span class="total-value">{{ $order->total_items }} item</span>
            </div>
            <div class="total-row">
                <span class="total-label">Metode Pembayaran</span>
                <span class="payment-method {{ $order->payment_method === 'cash' ? 'cash' : '' }}">
                    {{ $order->payment_method }}
                </span>
            </div>
            
            @if($order->payment?->method === 'cash')
                <div class="total-row">
                    <span class="total-label">Nominal Diterima</span>
                    <span class="total-value">Rp{{ number_format($order->payment->amount_paid, 0, ',', '.') }}</span>
                </div>
                <div class="total-row">
                    <span class="total-label">Kembalian</span>
                    <span class="total-value" style="color: #22c55e;">Rp{{ number_format($order->payment->change_amount, 0, ',', '.') }}</span>
                </div>
            @endif
            
            @if($order->payment?->reference)
                <div class="total-row">
                    <span class="total-label">Referensi</span>
                    <span class="total-value">{{ $order->payment->reference }}</span>
                </div>
            @endif

            <div class="grand-total">
                <div class="total-row">
                    <span class="total-label">TOTAL BAYAR</span>
                    <span class="total-value">Rp{{ number_format($order->total_amount, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <div class="footer">
            <span class="thankyou-icon">🙏</span>
            <p class="thankyou">Terima kasih sudah berbelanja!</p>
            <p class="footer-note">
                Simpan struk ini sebagai bukti pembayaran yang sah.<br>
                Kami tunggu kunjungan Anda berikutnya.
            </p>
            <div class="footer-brand">Katsuki Choco</div>
            <div class="footer-tagline">Premium Japanese Food Experience</div>
        </div>

        <!-- Decorative Corners -->
        <span class="deco-corner deco-bottom-left">🌿</span>
        <span class="deco-corner deco-bottom-right">🌿</span>
    </div>

    <script>
        // Auto print when page loads
        window.onload = function() {
            window.print();
        };

        // Optional: close window after printing
        window.onafterprint = function() {
            // Uncomment to auto-close after print
            // window.close();
        };
    </script>
</body>
</html>