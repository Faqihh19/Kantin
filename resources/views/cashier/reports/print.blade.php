<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Kasir - Katsuki Choco</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=Poppins:wght@400;600;700&display=swap');

        body {
            font-family: 'Poppins', 'Segoe UI', Arial, sans-serif;
            margin: 0;
            padding: 40px;
            color: #2D2D2D;
            background: #FFF5EE;
        }

        .print-container {
            max-width: 1000px;
            margin: 0 auto;
            background: white;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
        }

        /* Header Section */
        .header {
            border-bottom: 4px solid #8B4444;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }

        .header-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .brand-logo {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            border: 3px solid #8B4444;
            object-fit: cover;
        }

        .brand-info h1 {
            font-family: 'Playfair Display', serif;
            font-size: 32px;
            font-weight: 900;
            color: #8B4444;
            margin: 0;
            line-height: 1.2;
        }

        .brand-info p {
            font-size: 14px;
            color: #7D7D7D;
            margin: 5px 0 0 0;
        }

        .report-title {
            background: linear-gradient(135deg, #8B4444 0%, #6D3333 100%);
            color: white;
            padding: 12px 20px;
            border-radius: 10px;
            font-weight: 700;
            font-size: 16px;
        }

        /* Meta Info */
        .meta {
            background: #FFF5EE;
            padding: 20px;
            border-radius: 15px;
            margin-bottom: 30px;
            border-left: 4px solid #8B4444;
        }

        .meta-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
        }

        .meta-item {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .meta-icon {
            width: 40px;
            height: 40px;
            background: #8B4444;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 18px;
        }

        .meta-content {
            flex: 1;
        }

        .meta-label {
            font-size: 12px;
            color: #7D7D7D;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .meta-value {
            font-size: 14px;
            color: #2D2D2D;
            font-weight: 700;
            margin-top: 2px;
        }

        /* Summary Cards */
        .summary {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }

        .summary-card {
            background: white;
            border: 2px solid #F5E6D3;
            border-radius: 15px;
            padding: 20px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .summary-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 3px;
        }

        .summary-card:nth-child(1)::before { background: #8B4444; }
        .summary-card:nth-child(2)::before { background: #3b82f6; }
        .summary-card:nth-child(3)::before { background: #22c55e; }
        .summary-card:nth-child(4)::before { background: #f97316; }

        .summary-icon {
            width: 50px;
            height: 50px;
            margin: 0 auto 10px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
        }

        .summary-card:nth-child(1) .summary-icon {
            background: rgba(139, 68, 68, 0.1);
            color: #8B4444;
        }

        .summary-card:nth-child(2) .summary-icon {
            background: rgba(59, 130, 246, 0.1);
            color: #3b82f6;
        }

        .summary-card:nth-child(3) .summary-icon {
            background: rgba(34, 197, 94, 0.1);
            color: #22c55e;
        }

        .summary-card:nth-child(4) .summary-icon {
            background: rgba(249, 115, 22, 0.1);
            color: #f97316;
        }

        .summary-label {
            font-size: 12px;
            color: #7D7D7D;
            font-weight: 600;
            text-transform: uppercase;
            margin-bottom: 5px;
            letter-spacing: 0.5px;
        }

        .summary-value {
            font-size: 24px;
            font-weight: 700;
            color: #2D2D2D;
        }

        .summary-value-small {
            font-size: 14px;
            line-height: 1.4;
        }

        /* Table Section */
        .table-section {
            margin-top: 30px;
        }

        .table-header {
            font-family: 'Playfair Display', serif;
            font-size: 24px;
            font-weight: 900;
            color: #2D2D2D;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 2px solid #F5E6D3;
        }

        table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            border-radius: 15px;
            overflow: hidden;
        }

        thead th {
            background: #F5E6D3;
            color: #2D2D2D;
            font-weight: 700;
            text-transform: uppercase;
            font-size: 11px;
            padding: 15px 12px;
            text-align: left;
            letter-spacing: 0.5px;
            border-bottom: 2px solid #8B4444;
        }

        tbody td {
            padding: 12px;
            font-size: 13px;
            border-bottom: 1px solid #F5E6D3;
            color: #5D5D5D;
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        tbody tr:nth-child(even) {
            background: #FFF5EE;
        }

        .text-right {
            text-align: right;
        }

        .text-uppercase {
            text-transform: uppercase;
        }

        .text-center {
            text-align: center;
        }

        .empty-state {
            padding: 40px;
            text-align: center;
            color: #7D7D7D;
        }

        /* Footer */
        .footer {
            margin-top: 40px;
            padding-top: 20px;
            border-top: 2px solid #F5E6D3;
            text-align: center;
        }

        .footer-info {
            font-size: 12px;
            color: #7D7D7D;
            margin-bottom: 10px;
        }

        .footer-brand {
            font-family: 'Playfair Display', serif;
            font-size: 18px;
            font-weight: 700;
            color: #8B4444;
        }

        /* Print Styles */
        @media print {
            body {
                background: white;
                padding: 0;
            }

            .print-container {
                box-shadow: none;
                padding: 20px;
            }

            .summary {
                page-break-inside: avoid;
            }

            table {
                page-break-inside: auto;
            }

            tr {
                page-break-inside: avoid;
                page-break-after: auto;
            }

            thead {
                display: table-header-group;
            }

            .footer {
                page-break-inside: avoid;
            }
        }

        @page {
            margin: 1.5cm;
        }

        /* Icons (using Unicode symbols) */
        .icon-calendar::before { content: "📅"; }
        .icon-time::before { content: "🕐"; }
        .icon-user::before { content: "👤"; }
        .icon-cart::before { content: "🛒"; }
        .icon-basket::before { content: "🧺"; }
        .icon-money::before { content: "💰"; }
        .icon-card::before { content: "💳"; }
    </style>
</head>
<body>
    <div class="print-container">
        <!-- Header -->
        <div class="header">
            <div class="header-top">
                <div class="brand">
                    <img src="{{ asset('storage/asset/logo.png') }}" alt="logo" class="footer-brand-logo">
                    <div class="brand-info">
                        <h1>Katsuki Choco</h1>
                        <p>Japanese Chicken Katsu & Choco Drink</p>
                    </div>
                </div>
                <div class="report-title">
                    📊 LAPORAN KASIR
                </div>
            </div>
        </div>

        <!-- Meta Info -->
        <div class="meta">
            <div class="meta-grid">
                <div class="meta-item">
                    <div class="meta-icon icon-calendar"></div>
                    <div class="meta-content">
                        <div class="meta-label">Periode</div>
                        <div class="meta-value">{{ $from->format('d M Y') }} - {{ $to->format('d M Y') }}</div>
                    </div>
                </div>
                <div class="meta-item">
                    <div class="meta-icon icon-time"></div>
                    <div class="meta-content">
                        <div class="meta-label">Dicetak</div>
                        <div class="meta-value">{{ now()->format('d/m/Y H:i') }}</div>
                    </div>
                </div>
                <div class="meta-item">
                    <div class="meta-icon icon-user"></div>
                    <div class="meta-content">
                        <div class="meta-label">Kasir</div>
                        <div class="meta-value">{{ auth()->user()->name ?? 'Sistem' }}</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Summary Cards -->
        <div class="summary">
            <div class="summary-card">
                <div class="summary-icon icon-cart"></div>
                <div class="summary-label">Total Pesanan</div>
                <div class="summary-value">{{ $summary['total_orders'] }}</div>
            </div>
            <div class="summary-card">
                <div class="summary-icon icon-basket"></div>
                <div class="summary-label">Item Terjual</div>
                <div class="summary-value">{{ $summary['total_items'] }}</div>
            </div>
            <div class="summary-card">
                <div class="summary-icon icon-money"></div>
                <div class="summary-label">Pendapatan</div>
                <div class="summary-value">Rp{{ number_format($summary['total_revenue'], 0, ',', '.') }}</div>
            </div>
            <div class="summary-card">
                <div class="summary-icon icon-card"></div>
                <div class="summary-label">Cash / QRIS</div>
                <div class="summary-value summary-value-small">
                    <div style="color: #22c55e;">Rp{{ number_format($summary['cash_total'], 0, ',', '.') }}</div>
                    <div style="color: #3b82f6;">Rp{{ number_format($summary['qris_total'], 0, ',', '.') }}</div>
                </div>
            </div>
        </div>

        <!-- Table Section -->
        <div class="table-section">
            <div class="table-header">Detail Transaksi</div>
            <table>
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Kode Order</th>
                        <th>Customer</th>
                        <th>Kasir</th>
                        <th>Metode</th>
                        <th class="text-right">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $order)
                        <tr>
                            <td>{{ $order->created_at->format('d/m/Y H:i') }}</td>
                            <td><strong>{{ $order->code }}</strong></td>
                            <td>{{ $order->customer_name }}</td>
                            <td>{{ $order->cashier?->name ?? '-' }}</td>
                            <td class="text-uppercase">
                                <strong style="color: {{ $order->payment_method === 'cash' ? '#22c55e' : '#3b82f6' }};">
                                    {{ $order->payment_method }}
                                </strong>
                            </td>
                            <td class="text-right">
                                <strong style="color: #8B4444;">Rp{{ number_format($order->total_amount, 0, ',', '.') }}</strong>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="empty-state">
                                Tidak ada data transaksi untuk periode ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Footer -->
        <div class="footer">
            <div class="footer-info">
                Dokumen ini dicetak secara otomatis dari sistem Katsuki Choco
            </div>
            <div class="footer-brand">
                Katsuki Choco - Premium Japanese Food
            </div>
        </div>
    </div>

    <script>
        // Auto print when page loads
        window.onload = function() {
            window.print();
        };

        // Close window after printing or canceling
        window.onafterprint = function() {
            // Optional: uncomment to auto-close after print
            // window.close();
        };
    </script>
</body>
</html>