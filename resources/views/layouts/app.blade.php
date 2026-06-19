<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard Akademik')</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        /* ===== VARIABEL WARNA ===== */
        :root {
            --merah: #C0392B;
            --merah-tua: #922B21;
            --merah-muda: #E74C3C;
            --putih: #FFFFFF;
            --abu-terang: #F8F9FA;
            --abu: #6C757D;
            --teks-gelap: #2C3E50;
        }

        /* ===== BODY & DASAR ===== */
        body {
            background-color: #F0F2F5;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: var(--teks-gelap);
        }

        /* ===== NAVBAR ===== */
        .navbar-akademik {
            background: linear-gradient(135deg, var(--merah-tua) 0%, var(--merah) 100%);
            box-shadow: 0 2px 10px rgba(192, 57, 43, 0.3);
            padding: 0.7rem 1.5rem;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1030;
            height: 64px;
        }

        .navbar-brand-text {
            color: var(--putih) !important;
            font-weight: 700;
            font-size: 1.1rem;
            letter-spacing: 0.5px;
        }

        .navbar-logo {
            width: 40px;
            height: 40px;
            object-fit: contain;
            border-radius: 50%;
            border: 2px solid rgba(255,255,255,0.3);
        }

        .navbar-toggle-btn {
            color: white;
            border: none;
            background: rgba(255,255,255,0.15);
            border-radius: 8px;
            padding: 6px 10px;
            cursor: pointer;
            transition: background 0.2s;
        }
        .navbar-toggle-btn:hover {
            background: rgba(255,255,255,0.25);
        }

        /* ===== SIDEBAR ===== */
        .sidebar {
            position: fixed;
            top: 64px;
            left: 0;
            bottom: 0;
            width: 260px;
            background: var(--putih);
            box-shadow: 2px 0 15px rgba(0,0,0,0.08);
            overflow-y: auto;
            transition: transform 0.3s ease;
            z-index: 1020;
            padding-bottom: 20px;
        }

        .sidebar.collapsed {
            transform: translateX(-260px);
        }

        .sidebar-header {
            padding: 20px 20px 10px;
            border-bottom: 1px solid #F0F0F0;
        }

        .sidebar-section-title {
            font-size: 0.7rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            color: var(--abu);
            padding: 15px 20px 5px;
        }

        .nav-link-sidebar {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 20px;
            color: #495057;
            text-decoration: none;
            border-radius: 0;
            transition: all 0.2s;
            font-size: 0.9rem;
            border-left: 3px solid transparent;
        }

        .nav-link-sidebar:hover {
            background-color: #FFF5F5;
            color: var(--merah);
            border-left-color: var(--merah);
        }

        .nav-link-sidebar.active {
            background-color: #FFF0EF;
            color: var(--merah);
            border-left-color: var(--merah);
            font-weight: 600;
        }

        .nav-link-sidebar i {
            font-size: 1.1rem;
            width: 20px;
            text-align: center;
        }

        .badge-menu {
            margin-left: auto;
            font-size: 0.7rem;
        }

        /* ===== KONTEN UTAMA ===== */
        .main-content {
            margin-left: 260px;
            margin-top: 64px;
            padding: 25px;
            min-height: calc(100vh - 64px);
            transition: margin-left 0.3s ease;
        }

        .main-content.full-width {
            margin-left: 0;
        }

        /* ===== PAGE HEADER ===== */
        .page-header {
            background: var(--putih);
            border-radius: 12px;
            padding: 20px 25px;
            margin-bottom: 25px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.06);
            border-left: 4px solid var(--merah);
        }

        .page-header h4 {
            margin: 0;
            font-weight: 700;
            color: var(--teks-gelap);
        }

        .page-header .breadcrumb {
            margin: 0;
            font-size: 0.85rem;
        }

        /* ===== CARD ===== */
        .card-akademik {
            border: none;
            border-radius: 12px;
            box-shadow: 0 2px 12px rgba(0,0,0,0.07);
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .card-akademik:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.12);
        }

        /* ===== STAT CARDS ===== */
        .stat-card {
            border-radius: 16px;
            padding: 25px;
            color: white;
            position: relative;
            overflow: hidden;
            border: none;
            box-shadow: 0 4px 15px rgba(0,0,0,0.15);
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: -30px;
            right: -30px;
            width: 100px;
            height: 100px;
            border-radius: 50%;
            background: rgba(255,255,255,0.1);
        }

        .stat-card::after {
            content: '';
            position: absolute;
            bottom: -40px;
            right: 20px;
            width: 130px;
            height: 130px;
            border-radius: 50%;
            background: rgba(255,255,255,0.07);
        }

        .stat-card-merah {
            background: linear-gradient(135deg, var(--merah) 0%, var(--merah-tua) 100%);
        }

        .stat-card-orange {
            background: linear-gradient(135deg, #E67E22 0%, #D35400 100%);
        }

        .stat-card-hijau {
            background: linear-gradient(135deg, #27AE60 0%, #1E8449 100%);
        }

        .stat-card-biru {
            background: linear-gradient(135deg, #2980B9 0%, #1A5276 100%);
        }

        .stat-number {
            font-size: 2.5rem;
            font-weight: 800;
            line-height: 1;
            position: relative;
            z-index: 1;
        }

        .stat-label {
            font-size: 0.85rem;
            opacity: 0.9;
            margin-top: 5px;
            position: relative;
            z-index: 1;
        }

        .stat-icon {
            font-size: 2.5rem;
            opacity: 0.8;
            position: relative;
            z-index: 1;
        }

        /* ===== TABEL ===== */
        .table-akademik thead {
            background: linear-gradient(135deg, var(--merah-tua), var(--merah));
            color: white;
        }

        .table-akademik thead th {
            border: none;
            padding: 14px 16px;
            font-weight: 600;
            font-size: 0.85rem;
            letter-spacing: 0.5px;
        }

        .table-akademik tbody td {
            padding: 13px 16px;
            vertical-align: middle;
            border-color: #F0F0F0;
            font-size: 0.9rem;
        }

        .table-akademik tbody tr:hover {
            background-color: #FFF5F5;
        }

        /* ===== BADGE STATUS ===== */
        .badge-aktif {
            background-color: #D4EFDF;
            color: #1E8449;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.78rem;
            font-weight: 600;
        }

        .badge-nonaktif {
            background-color: #FDEBD0;
            color: #D35400;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.78rem;
            font-weight: 600;
        }

        .badge-lulus {
            background-color: #D6EAF8;
            color: #1A5276;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.78rem;
            font-weight: 600;
        }

        /* ===== TOMBOL ===== */
        .btn-merah {
            background: linear-gradient(135deg, var(--merah) 0%, var(--merah-tua) 100%);
            color: white;
            border: none;
            border-radius: 8px;
            padding: 8px 18px;
            font-weight: 500;
            transition: all 0.2s;
            box-shadow: 0 3px 10px rgba(192, 57, 43, 0.3);
        }

        .btn-merah:hover {
            background: linear-gradient(135deg, var(--merah-tua) 0%, #7B241C 100%);
            color: white;
            transform: translateY(-1px);
            box-shadow: 0 5px 15px rgba(192, 57, 43, 0.4);
        }

        .btn-aksi {
            padding: 5px 12px;
            border-radius: 6px;
            font-size: 0.82rem;
            font-weight: 500;
        }

        /* ===== FORM ===== */
        .form-card {
            background: var(--putih);
            border-radius: 16px;
            padding: 30px;
            box-shadow: 0 2px 12px rgba(0,0,0,0.07);
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--merah);
            box-shadow: 0 0 0 0.2rem rgba(192, 57, 43, 0.15);
        }

        .form-label {
            font-weight: 600;
            font-size: 0.88rem;
            color: #495057;
        }

        /* ===== FOOTER ===== */
        .footer-akademik {
            background: var(--putih);
            border-top: 1px solid #E9ECEF;
            padding: 15px 25px;
            margin-left: 260px;
            margin-top: 20px;
            text-align: center;
            font-size: 0.83rem;
            color: var(--abu);
            transition: margin-left 0.3s ease;
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-260px);
            }

            .sidebar.show-mobile {
                transform: translateX(0);
            }

            .main-content {
                margin-left: 0;
            }

            .footer-akademik {
                margin-left: 0;
            }

            .stat-number {
                font-size: 1.8rem;
            }
        }

        /* ===== OVERLAY untuk mobile ===== */
        .sidebar-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0,0,0,0.5);
            z-index: 1015;
        }

        .sidebar-overlay.active {
            display: block;
        }
    </style>
</head>
<body>

<!-- ===== NAVBAR ===== -->
<nav class="navbar navbar-akademik d-flex align-items-center">
    <!-- Tombol Toggle Sidebar -->
    <button class="navbar-toggle-btn me-3" id="sidebarToggle" onclick="toggleSidebar()">
        <i class="bi bi-list fs-5"></i>
    </button>

    <!-- Logo + Nama Kampus -->
    <a href="{{ route('dashboard') }}" class="d-flex align-items-center text-decoration-none me-auto">
        @if(file_exists(public_path('images/logo.png')))
            <img src="{{ asset('images/logo.png') }}" alt="Logo" class="navbar-logo me-2">
        @else
            <div class="me-2 d-flex align-items-center justify-content-center"
                 style="width:40px;height:40px;background:rgba(255,255,255,0.2);border-radius:50%;">
                <i class="bi bi-mortarboard-fill text-white fs-5"></i>
            </div>
        @endif
        <div>
            <div class="navbar-brand-text">UNIVERSITAS NUSANTARA</div>
            <div style="color:rgba(255,255,255,0.7);font-size:0.7rem;">Dashboard Akademik</div>
        </div>
    </a>

    <!-- Info User -->
    <div class="d-flex align-items-center gap-2">
        <div class="text-end d-none d-md-block">
            <div style="color:white;font-size:0.85rem;font-weight:600;">Administrator</div>
            <div style="color:rgba(255,255,255,0.7);font-size:0.75rem;">admin@universitas.ac.id</div>
        </div>
        <div class="d-flex align-items-center justify-content-center"
             style="width:36px;height:36px;background:rgba(255,255,255,0.2);border-radius:50%;cursor:pointer;">
            <i class="bi bi-person-fill text-white"></i>
        </div>
    </div>
</nav>

<!-- Overlay untuk menutup sidebar di mobile -->
<div class="sidebar-overlay" id="sidebarOverlay" onclick="toggleSidebar()"></div>

<!-- ===== SIDEBAR ===== -->
<div class="sidebar" id="mainSidebar">
    <div class="sidebar-header">
        <div style="font-size:0.8rem;color:var(--abu);">Menu Navigasi</div>
    </div>

    <!-- Menu Utama -->
    <div class="sidebar-section-title">UTAMA</div>

    <a href="{{ route('dashboard') }}"
       class="nav-link-sidebar {{ request()->routeIs('dashboard') ? 'active' : '' }}">
        <i class="bi bi-speedometer2"></i>
        Dashboard
    </a>

    <!-- Menu Akademik -->
    <div class="sidebar-section-title">AKADEMIK</div>

    <a href="{{ route('mahasiswa.index') }}"
       class="nav-link-sidebar {{ request()->routeIs('mahasiswa.*') ? 'active' : '' }}">
        <i class="bi bi-people-fill"></i>
        Data Mahasiswa
    </a>

    <a href="{{ route('dosen.index') }}"
       class="nav-link-sidebar {{ request()->routeIs('dosen.*') ? 'active' : '' }}">
        <i class="bi bi-person-badge-fill"></i>
        Data Dosen
    </a>

    <!-- Info Sistem -->
    <div class="sidebar-section-title mt-3">SISTEM</div>

    <a href="#" class="nav-link-sidebar">
        <i class="bi bi-gear-fill"></i>
        Pengaturan
    </a>

    <a href="#" class="nav-link-sidebar">
        <i class="bi bi-box-arrow-right"></i>
        Keluar
    </a>
</div>

<!-- ===== KONTEN HALAMAN ===== -->
<div class="main-content" id="mainContent">
    @yield('content')
</div>

<!-- ===== FOOTER ===== -->
<footer class="footer-akademik" id="mainFooter">
    <i class="bi bi-heart-fill text-danger"></i>
    &copy; {{ date('Y') }} Dashboard Akademik - Universitas Nusantara. All Rights Reserved.
</footer>

<!-- Bootstrap 5 JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
    // Fungsi toggle sidebar
    function toggleSidebar() {
        const sidebar = document.getElementById('mainSidebar');
        const content = document.getElementById('mainContent');
        const footer = document.getElementById('mainFooter');
        const overlay = document.getElementById('sidebarOverlay');

        if (window.innerWidth <= 768) {
            // Mode Mobile: munculkan/sembunyikan sidebar dengan overlay
            sidebar.classList.toggle('show-mobile');
            overlay.classList.toggle('active');
        } else {
            // Mode Desktop: geser konten
            sidebar.classList.toggle('collapsed');
            content.classList.toggle('full-width');
            footer.style.marginLeft = sidebar.classList.contains('collapsed') ? '0' : '260px';
        }
    }

    // Tutup sidebar saat resize ke mobile
    window.addEventListener('resize', function() {
        const sidebar = document.getElementById('mainSidebar');
        const overlay = document.getElementById('sidebarOverlay');
        if (window.innerWidth > 768) {
            sidebar.classList.remove('show-mobile');
            overlay.classList.remove('active');
        }
    });
</script>

@yield('scripts')
</body>
</html>