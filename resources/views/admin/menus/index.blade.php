<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Menu - Katsuki Choco</title>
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

        .btn-landing {
            width: 100%;
            background: white;
            color: #8B4444;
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
        }

        .btn-landing:hover {
            background: #F5E6D3;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
            color: #8B4444;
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

        .btn-topbar {
            padding: 0.7rem 1.5rem;
            border-radius: 10px;
            border: 2px solid #8B4444;
            background: transparent;
            color: #8B4444;
            font-weight: 600;
            font-size: 0.9rem;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            text-decoration: none;
        }

        .btn-topbar:hover {
            background: #8B4444;
            color: white;
        }

        /* ===== CARD STYLES ===== */
        .content-card {
            background: white;
            border-radius: 20px;
            padding: 2rem;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            margin-bottom: 2rem;
        }

        .card-header-custom {
            background: linear-gradient(135deg, #8B4444 0%, #6D3333 100%);
            color: white;
            padding: 1.2rem 1.5rem;
            border-radius: 15px 15px 0 0;
            font-weight: 700;
            font-size: 1.1rem;
            margin: -2rem -2rem 1.5rem -2rem;
        }

        .form-label {
            font-weight: 600;
            color: #2D2D2D;
            margin-bottom: 0.5rem;
        }

        .form-control,
        .form-select {
            border: 2px solid #E5E5E5;
            border-radius: 10px;
            padding: 0.75rem 1rem;
            transition: all 0.3s;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #8B4444;
            box-shadow: 0 0 0 0.2rem rgba(139, 68, 68, 0.15);
        }

        .btn-primary {
            background: #8B4444;
            border: none;
            border-radius: 10px;
            padding: 0.75rem 1.5rem;
            font-weight: 600;
            transition: all 0.3s;
        }

        .btn-primary:hover {
            background: #6D3333;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(139, 68, 68, 0.3);
        }

        /* ===== TABLE STYLES ===== */
        .table-container {
            background: white;
            border-radius: 20px;
            padding: 2rem;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        }

        .table-header-custom {
            font-family: 'Playfair Display', serif;
            color: #2D2D2D;
            font-size: 1.5rem;
            font-weight: 900;
            margin-bottom: 1.5rem;
            padding-bottom: 1rem;
            border-bottom: 2px solid #F5E6D3;
        }

        .table {
            margin-bottom: 0;
        }

        .table thead th {
            background: #F5E6D3;
            color: #2D2D2D;
            font-weight: 700;
            text-transform: uppercase;
            font-size: 0.85rem;
            padding: 1rem;
            border: none;
            letter-spacing: 0.5px;
        }

        .table tbody td {
            padding: 1rem;
            vertical-align: middle;
            border-bottom: 1px solid #F5E6D3;
        }

        .table tbody tr:hover {
            background: #FFF5EE;
        }

        .badge {
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.85rem;
        }

        .text-bg-success {
            background: rgba(34, 197, 94, 0.1);
            color: #22c55e;
        }

        .text-bg-secondary {
            background: rgba(139, 139, 139, 0.1);
            color: #8B8B8B;
        }

        .btn-sm {
            padding: 0.4rem 1rem;
            border-radius: 8px;
            font-size: 0.85rem;
            font-weight: 600;
        }

        .btn-outline-primary {
            border: 2px solid #8B4444;
            color: #8B4444;
        }

        .btn-outline-primary:hover {
            background: #8B4444;
            color: white;
        }

        .btn-outline-danger {
            border: 2px solid #E53935;
            color: #E53935;
        }

        .btn-outline-danger:hover {
            background: #E53935;
            color: white;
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

        /* Style untuk button logout */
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

        /* ===== MODAL ===== */
        .modal-content {
            border-radius: 20px;
            border: none;
        }

        .modal-header {
            background: linear-gradient(135deg, #8B4444 0%, #6D3333 100%);
            color: white;
            border-radius: 20px 20px 0 0;
            padding: 1.5rem;
        }

        .modal-header .btn-close {
            filter: brightness(0) invert(1);
        }

        .modal-title {
            font-family: 'Playfair Display', serif;
            font-weight: 900;
        }

        /* ===== RESPONSIVE ===== */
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
                <img src="https://images.unsplash.com/photo-1606728035253-49e8a23146de?auto=format&fit=crop&w=100&q=80"
                    alt="Logo" class="sidebar-brand-logo">
                Katsuki Choco
            </h2>
            <p>Admin Dashboard</p>
        </div>

        <ul class="sidebar-menu">
            <li>
                <a href="{{ route('admin.dashboard') }}">
                    <i class="bi bi-speedometer2"></i>
                    <span>Dashboard</span>
                </a>
            </li>
            <li>
                <a href="{{ route('admin.menus.index') }}" class="active">
                    <i class="bi bi-basket2"></i>
                    <span>Kelola Menu</span>
                </a>
            </li>
            <li>
                <a href="{{ route('admin.logs.index') }}">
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
                <h2>Kelola Menu</h2>
                <p>Tambah atau update menu, stok, dan harga</p>
            </div>
            <a href="{{ route('admin.dashboard') }}" class="btn-topbar">
                <i class="bi bi-arrow-left"></i>
                Kembali ke Dashboard
            </a>
        </div>

        <div class="row">
            <!-- Form Tambah Menu -->
            <div class="col-lg-4 mb-4">
                <div class="content-card">
                    <div class="card-header-custom">
                        <i class="bi bi-plus-circle me-2"></i>Tambah Menu Baru
                    </div>
                    <form method="POST" action="{{ route('admin.menus.store') }}" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Nama Menu</label>
                            <input type="text" class="form-control" name="name"
                                placeholder="Contoh: Chicken Katsu Deluxe" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Kategori</label>
                            <select class="form-select" name="category" required>
                                <option value="" disabled {{ old('category') ? '' : 'selected' }}>Pilih kategori
                                </option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category }}" @selected(old('category') === $category)>{{ $category }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Harga (Rp)</label>
                            <input type="number" class="form-control" name="price" min="0" placeholder="25000"
                                required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Stok</label>
                            <input type="number" class="form-control" name="stock" min="0" placeholder="50"
                                required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Deskripsi</label>
                            <textarea name="description" class="form-control" rows="3" placeholder="Deskripsi menu..."></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Foto Menu</label>
                            <input type="file" class="form-control" name="image" accept="image/*">
                        </div>
                        <div class="form-check form-switch mb-3">
                            <input type="hidden" name="is_active" value="0">
                            <input class="form-check-input" type="checkbox" role="switch" name="is_active"
                                value="1" {{ old('is_active', '1') === '1' ? 'checked' : '' }}>
                            <label class="form-check-label">Aktifkan menu</label>
                        </div>
                        <button class="btn btn-primary w-100" type="submit">
                            <i class="bi bi-save me-2"></i>Simpan Menu
                        </button>
                    </form>
                </div>
            </div>

            <!-- Daftar Menu -->
            <div class="col-lg-8">
                <div class="table-container">
                    <h3 class="table-header-custom">Daftar Menu</h3>
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Menu</th>
                                    <th>Harga</th>
                                    <th>Stok</th>
                                    <th>Status</th>
                                    <th width="180">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($menus as $menu)
                                    <tr>
                                        <td>
                                            <strong>{{ $menu->name }}</strong>
                                            <div class="text-muted small">{{ $menu->category }}</div>
                                        </td>
                                        <td>Rp{{ number_format($menu->price, 0, ',', '.') }}</td>
                                        <td>{{ $menu->stock }}</td>
                                        <td>
                                            <span
                                                class="badge text-bg-{{ $menu->is_active ? 'success' : 'secondary' }}">
                                                {{ $menu->is_active ? 'Aktif' : 'Nonaktif' }}
                                            </span>
                                        </td>
                                        <td>
                                            <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal"
                                                data-bs-target="#editMenu{{ $menu->id }}">
                                                <i class="bi bi-pencil"></i> Edit
                                            </button>
                                            <form action="{{ route('admin.menus.destroy', $menu) }}" method="POST"
                                                class="d-inline" onsubmit="return confirm('Hapus menu ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button class="btn btn-sm btn-outline-danger">
                                                    <i class="bi bi-trash"></i> Hapus
                                                </button>
                                            </form>
                                        </td>
                                    </tr>

                                    <!-- Modal Edit -->
                                    <div class="modal fade" id="editMenu{{ $menu->id }}" tabindex="-1"
                                        aria-hidden="true">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Edit {{ $menu->name }}</h5>
                                                    <button type="button" class="btn-close"
                                                        data-bs-dismiss="modal"></button>
                                                </div>
                                                <form method="POST"
                                                    action="{{ route('admin.menus.update', $menu) }}"
                                                    enctype="multipart/form-data">
                                                    @csrf
                                                    @method('PUT')
                                                    <div class="modal-body">
                                                        <div class="mb-3">
                                                            <label class="form-label">Nama</label>
                                                            <input type="text" class="form-control" name="name"
                                                                value="{{ $menu->name }}" required>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label class="form-label">Kategori</label>
                                                            <select class="form-select" name="category" required>
                                                                @foreach ($categories as $category)
                                                                    <option value="{{ $category }}"
                                                                        @selected($menu->category === $category)>
                                                                        {{ $category }}</option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label class="form-label">Harga</label>
                                                            <input type="number" class="form-control" name="price"
                                                                value="{{ $menu->price }}" min="0" required>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label class="form-label">Stok</label>
                                                            <input type="number" class="form-control" name="stock"
                                                                value="{{ $menu->stock }}" min="0" required>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label class="form-label">Deskripsi</label>
                                                            <textarea name="description" class="form-control" rows="3">{{ $menu->description }}</textarea>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label class="form-label">Foto Baru</label>
                                                            <input type="file" class="form-control" name="image"
                                                                accept="image/*">
                                                            @if ($menu->image_path)
                                                                <small class="text-muted d-block mt-1">Foto sekarang:
                                                                    {{ $menu->image_path }}</small>
                                                            @endif
                                                        </div>
                                                        <div class="form-check form-switch">
                                                            <input type="hidden" name="is_active" value="0">
                                                            <input class="form-check-input" type="checkbox"
                                                                name="is_active" value="1"
                                                                {{ $menu->is_active ? 'checked' : '' }}>
                                                            <label class="form-check-label">Aktif</label>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary"
                                                            data-bs-dismiss="modal">Batal</button>
                                                        <button class="btn btn-primary" type="submit">
                                                            <i class="bi bi-save me-2"></i>Simpan Perubahan
                                                        </button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center text-muted p-4">
                                            <i class="bi bi-inbox"
                                                style="font-size: 3rem; display: block; margin-bottom: 1rem; opacity: 0.3;"></i>
                                            Belum ada menu.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-3">
                        {{ $menus->links() }}
                    </div>
                </div>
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
