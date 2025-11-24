@extends('layouts.app', ['title' => 'Pesan Menu Kantin'])

@section('content')
<style>
    /* ============= GLOBAL STYLING ============= */
    body {
        background: #FFF5EE !important;
        font-family: 'Poppins', sans-serif !important;
        color: #2D2D2D !important;
    }

    h1, h2, h3, h4, h5 {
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

    /* ============= HEADER SECTION ============= */
    .order-header {
        padding: 4rem 0 3rem 0;
        position: relative;
        overflow: hidden;
    }

    .order-header h1 {
        font-size: 3.5rem;
        font-weight: 900;
        color: #2D2D2D;
        margin-bottom: 1rem;
        position: relative;
        z-index: 2;
    }

    .order-header h1 .highlight {
        color: #8B4444;
    }

    .order-header p {
        color: #5D5D5D;
        font-size: 1.1rem;
        margin-bottom: 2rem;
        position: relative;
        z-index: 2;
    }

    /* ============= SEARCH INPUT ============= */
    .search-wrapper {
        position: relative;
        max-width: 500px;
        margin: 0 auto 3rem auto;
    }

    .search-input-group {
        position: relative;
        border-radius: 50px;
        overflow: hidden;
        box-shadow: 0 10px 40px rgba(139, 68, 68, 0.15);
        background: white;
    }

    .search-input-group .input-group-text {
        background: white;
        border: none;
        padding-left: 25px;
        color: #8B4444;
        font-size: 1.2rem;
    }

    .search-input-group .form-control {
        border: none;
        padding: 15px 25px 15px 10px;
        font-size: 1rem;
        background: white;
    }

    .search-input-group .form-control:focus {
        box-shadow: none;
        outline: none;
    }

    /* ============= MENU CARDS ============= */
    .menu-grid {
        margin-bottom: 4rem;
        position: relative;
    }

    .menu-card {
        background: white;
        border-radius: 25px;
        overflow: hidden;
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        border: none;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08);
        height: 100%;
        display: flex;
        flex-direction: column;
    }

    .menu-card:hover {
        transform: translateY(-15px) scale(1.02);
        box-shadow: 0 25px 60px rgba(139, 68, 68, 0.2);
    }

    .menu-card .card-img-top {
        height: 280px;
        object-fit: cover;
        transition: transform 0.6s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .menu-card:hover .card-img-top {
        transform: scale(1.15);
    }

    .menu-card .card-body {
        padding: 2rem;
        flex-grow: 1;
        display: flex;
        flex-direction: column;
    }

    .menu-card .card-title {
        font-size: 1.5rem;
        font-weight: 800;
        color: #2D2D2D;
        margin-bottom: 0.5rem;
        font-family: 'Playfair Display', serif;
    }

    .menu-card .badge {
        background: rgba(139, 68, 68, 0.15);
        color: #8B4444;
        padding: 8px 16px;
        font-weight: 600;
        border-radius: 50px;
        font-size: 0.85rem;
    }

    .menu-card .menu-price {
        color: #8B4444;
        font-size: 1.4rem;
        font-weight: 700;
        margin-top: auto;
    }

    .menu-card .card-text {
        color: #5D5D5D;
        line-height: 1.7;
        margin: 1rem 0;
        flex-grow: 1;
    }

    .menu-card .stock-info {
        font-size: 0.9rem;
        font-weight: 600;
    }

    .menu-card .stock-info.text-danger {
        color: #dc3545 !important;
    }

    .menu-card .stock-info.text-secondary {
        color: #6B6B6B !important;
    }

    /* ============= ADD TO CART BUTTON ============= */
    .add-to-cart {
        border-radius: 50px;
        padding: 12px 28px;
        font-weight: 700;
        font-size: 0.95rem;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        border: none;
    }

    .add-to-cart.btn-primary {
        background: linear-gradient(135deg, #8B4444 0%, #6D3333 100%);
        color: white;
        box-shadow: 0 6px 20px rgba(139, 68, 68, 0.3);
    }

    .add-to-cart.btn-primary:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 30px rgba(139, 68, 68, 0.4);
        background: linear-gradient(135deg, #6D3333 0%, #5c1c1c 100%);
    }

    .add-to-cart.btn-outline-secondary {
        border: 2px solid #ccc;
        color: #999;
        cursor: not-allowed;
    }

    /* ============= SECTION DIVIDER ============= */
    .section-divider {
        position: relative;
        height: 3px;
        background: linear-gradient(90deg, transparent, #8B4444, transparent);
        margin: 5rem 0;
        border: none;
    }

    .section-divider::before {
        content: '🌿';
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        background: #FFF5EE;
        padding: 0 20px;
        font-size: 1.5rem;
    }

    /* ============= CHECKOUT SECTION ============= */
    .checkout-section {
        padding: 3rem 0 5rem 0;
        position: relative;
    }

    .checkout-card {
        background: white;
        border-radius: 25px;
        border: none;
        box-shadow: 0 15px 50px rgba(0, 0, 0, 0.1);
        overflow: hidden;
        transition: all 0.3s ease;
    }

    .checkout-card:hover {
        box-shadow: 0 20px 60px rgba(139, 68, 68, 0.15);
    }

    .checkout-card .card-header {
        background: linear-gradient(135deg, #8B4444 0%, #6D3333 100%);
        color: white;
        padding: 1.5rem 2rem;
        font-weight: 700;
        font-size: 1.2rem;
        border: none;
        font-family: 'Playfair Display', serif;
    }

    .checkout-card .card-body {
        padding: 2rem;
    }

    /* ============= TABLE STYLING ============= */
    .table {
        margin-bottom: 0;
    }

    .table thead th {
        border-bottom: 2px solid #E0E0E0;
        color: #2D2D2D;
        font-weight: 700;
        padding: 1rem 0.75rem;
        font-size: 0.95rem;
    }

    .table tbody td {
        padding: 1.25rem 0.75rem;
        vertical-align: middle;
        border-bottom: 1px solid #F5F5F5;
    }

    .table tbody td strong {
        color: #2D2D2D;
        font-weight: 700;
        font-size: 1rem;
    }

    .table .text-muted {
        color: #7D7D7D !important;
        font-size: 0.9rem;
    }

    /* ============= CART INPUT ============= */
    .table .form-control-sm {
        border-radius: 12px;
        border: 2px solid #E0E0E0;
        padding: 10px 15px;
        font-weight: 600;
        text-align: center;
        font-size: 1rem;
        transition: all 0.3s ease;
    }

    .table .form-control-sm:focus {
        border-color: #8B4444;
        box-shadow: 0 0 0 4px rgba(139, 68, 68, 0.1);
    }

    /* ============= REMOVE BUTTON ============= */
    .table .btn-link {
        font-size: 1.3rem;
        transition: all 0.2s ease;
        color: #dc3545;
        padding: 0;
        text-decoration: none;
    }

    .table .btn-link:hover {
        transform: scale(1.2);
        color: #c82333;
    }

    /* ============= CART TOTAL ============= */
    .cart-total-wrapper {
        margin-top: 1.5rem;
        padding-top: 1.5rem;
        border-top: 2px solid #E0E0E0;
    }

    .cart-total-wrapper strong {
        color: #2D2D2D;
        font-size: 1.3rem;
    }

    #cartTotal {
        color: #8B4444;
        font-size: 1.6rem;
        font-weight: 800;
    }

    /* ============= FORM STYLING ============= */
    .form-label {
        color: #2D2D2D;
        font-weight: 700;
        margin-bottom: 0.75rem;
        font-size: 0.95rem;
    }

    .form-control {
        border-radius: 15px;
        border: 2px solid #E0E0E0;
        padding: 12px 20px;
        font-size: 1rem;
        transition: all 0.3s ease;
        background: #FAFAFA;
    }

    .form-control:focus {
        border-color: #8B4444;
        box-shadow: 0 0 0 4px rgba(139, 68, 68, 0.1);
        background: white;
    }

    /* ============= RADIO BUTTONS ============= */
    .form-check {
        padding: 15px 20px;
        background: #FAFAFA;
        border-radius: 15px;
        margin-bottom: 12px;
        transition: all 0.3s ease;
        border: 2px solid transparent;
    }

    .form-check:hover {
        background: rgba(139, 68, 68, 0.08);
        border-color: #8B4444;
    }

    .form-check-input:checked {
        background-color: #8B4444;
        border-color: #8B4444;
    }

    .form-check-input:focus {
        box-shadow: 0 0 0 4px rgba(139, 68, 68, 0.15);
    }

    .form-check-label {
        color: #2D2D2D;
        font-weight: 600;
        margin-left: 10px;
        cursor: pointer;
    }

    /* ============= SUBMIT BUTTON ============= */
    .btn-checkout {
        background: linear-gradient(135deg, #8B4444 0%, #6D3333 100%);
        border: none;
        border-radius: 50px;
        padding: 16px 40px;
        font-weight: 700;
        font-size: 1.1rem;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        box-shadow: 0 10px 30px rgba(139, 68, 68, 0.35);
        margin-top: 1.5rem;
        color: white;
        width: 100%;
    }

    .btn-checkout:hover {
        transform: translateY(-4px);
        box-shadow: 0 15px 40px rgba(139, 68, 68, 0.45);
        background: linear-gradient(135deg, #6D3333 0%, #5c1c1c 100%);
        color: white;
    }

    /* ============= HELPER TEXT ============= */
    .helper-text {
        color: #7D7D7D;
        font-size: 0.9rem;
        text-align: center;
        margin-top: 1rem;
    }

    /* ============= RESPONSIVE ============= */
    @media (max-width: 768px) {
        .order-header h1 {
            font-size: 2.5rem;
        }

        .menu-card .card-img-top {
            height: 220px;
        }

        .checkout-card .card-body {
            padding: 1.5rem;
        }

        .bg-pattern {
            font-size: 60px;
        }
    }

    @media (max-width: 576px) {
        .order-header h1 {
            font-size: 2rem;
        }

        .menu-card .card-title {
            font-size: 1.3rem;
        }

        .table-responsive {
            font-size: 0.9rem;
        }
    }
</style>

<!-- ==================== HEADER SECTION ==================== -->
<div class="order-header">
    <div class="container">
        <!-- Decorative elements -->
        <div class="deco-leaf" style="top: 50px; left: 50px;">🌿</div>
        <div class="deco-leaf" style="top: 150px; right: 100px;">🌿</div>
        <div class="deco-circle" style="top: 100px; left: 200px;"></div>
        <div class="deco-circle" style="top: 200px; right: 150px;"></div>
        <div class="bg-pattern" style="top: 0; left: -50px;">注文</div>
        <div class="bg-pattern" style="top: 50px; right: -80px;">美味</div>

        <div class="row">
            <div class="col-lg-8 mx-auto text-center">
                <h1>
                    Pesan Menu <span class="highlight">Favoritmu</span>
                </h1>
                <p>Pilih menu terbaik kami dan nikmati kelezatan autentik Jepang</p>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-6 mx-auto">
                <div class="search-wrapper">
                    <div class="search-input-group input-group">
                        <span class="input-group-text"><i class="bi bi-search"></i></span>
                        <input type="text" id="searchMenu" class="form-control" placeholder="Cari menu atau kategori...">
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ==================== MENU GRID ==================== -->
<div class="container menu-grid">
    <div class="row g-4" id="menuList">
        @foreach($menus as $menu)
        @php($outOfStock = $menu->stock < 1)
        <div class="col-md-6 col-lg-4">
            <div class="card menu-card h-100" data-name="{{ strtolower($menu->name) }}"
                data-category="{{ strtolower($menu->category ?? 'lainnya') }}">
                @if($menu->image_path)
                    <img src="{{ asset('storage/' . $menu->image_path) }}" class="card-img-top" alt="{{ $menu->name }}">
                @else
                    <img src="https://images.unsplash.com/photo-1604908176997-125f25cc6f3d?auto=format&fit=crop&w=400&q=80" class="card-img-top" alt="{{ $menu->name }}">
                @endif
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div>
                            <h5 class="card-title">{{ $menu->name }}</h5>
                            <span class="badge">{{ $menu->category ?? 'Lainnya' }}</span>
                        </div>
                        <span class="menu-price">Rp{{ number_format($menu->price, 0, ',', '.') }}</span>
                    </div>
                    <p class="card-text">{{ $menu->description }}</p>
                    <div class="d-flex justify-content-between align-items-center mt-auto">
                        <span class="stock-info {{ $outOfStock ? 'text-danger' : 'text-secondary' }}">
                            {{ $outOfStock ? 'Stok habis' : 'Stok: ' . $menu->stock }}
                        </span>
                        <button
                            class="add-to-cart {{ $outOfStock ? 'btn-outline-secondary disabled' : 'btn-primary' }}"
                            data-id="{{ $menu->id }}" data-name="{{ $menu->name }}" data-price="{{ $menu->price }}"
                            data-stock="{{ $menu->stock }}" {{ $outOfStock ? 'disabled' : '' }}>
                            {{ $outOfStock ? 'Tidak tersedia' : '+ Tambah' }}
                        </button>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>

<!-- ==================== SECTION DIVIDER ==================== -->
<hr class="section-divider" id="keranjang">

<!-- ==================== CHECKOUT SECTION ==================== -->
<div class="checkout-section">
    <div class="container">
        <!-- Decorative elements -->
        <div class="deco-leaf" style="top: 50px; left: 100px;">🌿</div>
        <div class="deco-leaf" style="bottom: 50px; right: 100px;">🌿</div>
        <div class="deco-circle" style="top: 100px; right: 200px;"></div>
        <div class="bg-pattern" style="top: 100px; left: -100px;">購入</div>

        <div class="row g-4">
            <div class="col-lg-7">
                <div class="card checkout-card">
                    <div class="card-header">
                        🛒 Keranjang Belanja
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Menu</th>
                                        <th width="120">Jumlah</th>
                                        <th width="150">Subtotal</th>
                                        <th width="50"></th>
                                    </tr>
                                </thead>
                                <tbody id="cartItems">
                                    <tr>
                                        <td colspan="4" class="text-center text-muted py-5">
                                            <i class="bi bi-cart-x" style="font-size: 3rem; opacity: 0.3;"></i>
                                            <p class="mt-3 mb-0">Belum ada item dalam keranjang</p>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="cart-total-wrapper d-flex justify-content-between align-items-center">
                            <strong>Total Pembayaran</strong>
                            <strong id="cartTotal">Rp0</strong>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="card checkout-card">
                    <div class="card-header">
                        ✅ Checkout
                    </div>
                    <div class="card-body">
                        <form action="{{ route('orders.store') }}" method="POST" id="checkoutForm">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label">Nama Customer</label>
                                <input type="text" class="form-control" name="customer_name" placeholder="Masukkan nama Anda" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Nomor HP</label>
                                <input type="text" class="form-control" name="customer_phone" placeholder="08xx xxxx xxxx" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Metode Pembayaran</label>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="payment_method" value="cash" id="cash" checked>
                                    <label class="form-check-label" for="cash">
                                        💵 Cash (Bayar di kasir)
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="payment_method" value="qris" id="qris">
                                    <label class="form-check-label" for="qris">
                                        📱 QRIS (Scan di kasir)
                                    </label>
                                </div>
                            </div>
                            <input type="hidden" name="items" id="orderItemsInput">
                            <button class="btn btn-checkout" type="submit">
                                Buat Pesanan 🎉
                            </button>
                            <p class="helper-text">
                                Setelah submit, tunjukkan kode pesanan ke kasir untuk diproses
                            </p>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
    <script>
        const cart = [];
        const cartItemsEl = document.getElementById('cartItems');
        const cartTotalEl = document.getElementById('cartTotal');
        const orderItemsInput = document.getElementById('orderItemsInput');
        const searchInput = document.getElementById('searchMenu');

        function renderCart() {
            if (cart.length === 0) {
                cartItemsEl.innerHTML = `
                    <tr>
                        <td colspan="4" class="text-center text-muted py-5">
                            <i class="bi bi-cart-x" style="font-size: 3rem; opacity: 0.3;"></i>
                            <p class="mt-3 mb-0">Belum ada item dalam keranjang</p>
                        </td>
                    </tr>`;
                cartTotalEl.textContent = 'Rp0';
                orderItemsInput.value = '';
                return;
            }

            let total = 0;
            cartItemsEl.innerHTML = '';

            cart.forEach((item, index) => {
                const subtotal = item.price * item.quantity;
                total += subtotal;
                cartItemsEl.innerHTML += `
                    <tr>
                        <td>
                            <strong>${item.name}</strong>
                            <div class="text-muted small">Rp${formatRupiah(item.price)}</div>
                        </td>
                        <td>
                            <input type="number" min="1" max="${item.stock}" value="${item.quantity}"
                                class="form-control form-control-sm"
                                onchange="updateQuantity(${index}, this.value)">
                        </td>
                        <td><strong>Rp${formatRupiah(subtotal)}</strong></td>
                        <td>
                            <button class="btn btn-link text-danger p-0" onclick="removeItem(${index})" title="Hapus item">
                                <i class="bi bi-trash"></i>
                            </button>
                        </td>
                    </tr>
                `;
            });

            cartTotalEl.textContent = `Rp${formatRupiah(total)}`;
            orderItemsInput.value = JSON.stringify(cart);
        }

        function formatRupiah(number) {
            return number.toLocaleString('id-ID');
        }

        document.querySelectorAll('.add-to-cart').forEach(btn => {
            btn.addEventListener('click', () => {
                const availableStock = parseInt(btn.dataset.stock ?? '0', 10);
                if (availableStock < 1) {
                    return;
                }
                const id = btn.dataset.id;
                const existing = cart.find(item => item.menu_id === id);
                if (existing) {
                    if (existing.quantity < availableStock) {
                        existing.quantity += 1;
                    } else {
                        alert('Stok tidak mencukupi!');
                        return;
                    }
                } else {
                    cart.push({
                        menu_id: id,
                        name: btn.dataset.name,
                        price: parseInt(btn.dataset.price, 10),
                        stock: availableStock,
                        quantity: 1
                    });
                }

                btn.dataset.stock = availableStock - 1;
                updateStockDisplay(btn);
                renderCart();
                
                // Scroll to cart
                document.getElementById('keranjang').scrollIntoView({ behavior: 'smooth', block: 'nearest' });
            });
        });

        function updateQuantity(index, qty) {
            qty = parseInt(qty, 10);
            if (qty <= 0 || qty > cart[index].stock) {
                alert('Jumlah tidak valid!');
                renderCart();
                return;
            }
            cart[index].quantity = qty;
            renderCart();
        }

        function removeItem(index) {
            if (confirm('Hapus item ini dari keranjang?')) {
                cart.splice(index, 1);
                renderCart();
            }
        }

        function updateStockDisplay(btn) {
            const cardBody = btn.closest('.card-body');
            const stockInfo = cardBody ? cardBody.querySelector('.stock-info') : null;
            const remaining = parseInt(btn.dataset.stock ?? '0', 10) || 0;

            if (stockInfo) {
                if (remaining <= 0) {
                    stockInfo.textContent = 'Stok habis';
                    stockInfo.classList.remove('text-secondary');
                    stockInfo.classList.add('text-danger');
                } else {
                    stockInfo.textContent = `Stok: ${remaining}`;
                    stockInfo.classList.remove('text-danger');
                    stockInfo.classList.add('text-secondary');
                }
            }

            if (remaining <= 0) {
                btn.classList.remove('btn-primary');
                btn.classList.add('btn-outline-secondary', 'disabled');
                btn.disabled = true;
                btn.textContent = 'Tidak tersedia';
            } else {
                btn.classList.add('btn-primary');
                btn.classList.remove('btn-outline-secondary', 'disabled');
                btn.disabled = false;
                btn.textContent = '+ Tambah';
            }
        }

        searchInput.addEventListener('input', function () {
            const term = this.value.toLowerCase();
            document.querySelectorAll('.menu-card').forEach(card => {
                const matches = card.dataset.name.includes(term) || card.dataset.category.includes(term);
                card.parentElement.style.display = matches ? '' : 'none';
            });
        });

        document.getElementById('checkoutForm').addEventListener('submit', function (e) {
            if (cart.length === 0) {
                e.preventDefault();
                alert('Keranjang masih kosong. Silakan pilih menu terlebih dahulu.');
            } else {
                orderItemsInput.value = JSON.stringify(cart);
            }
        });

        renderCart();
    </script>
@endpush