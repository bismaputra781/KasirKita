<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KasirKita 🧾</title>

    <!-- Bootstrap 5 CSS via CDN - Kriteria (j): External Library -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        /* Warna tema utama aplikasi */
        body { background-color: #f8f9fa; }
        .navbar-brand { font-weight: bold; font-size: 1.4rem; }
        .sidebar { min-height: calc(100vh - 56px); background: #fff; border-right: 1px solid #dee2e6; }
        .sidebar .nav-link { color: #495057; border-radius: 8px; margin-bottom: 4px; }
        .sidebar .nav-link:hover { background-color: #e9ecef; color: #212529; }
        .sidebar .nav-link.active { background-color: #0d6efd; color: #fff; }
        .sidebar .nav-link i { width: 20px; }
    </style>
</head>
<body>

<!-- Navbar atas -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container-fluid">
        <!-- Logo & nama aplikasi -->
        <a class="navbar-brand" href="/kasirkita/pages/dashboard.php">
            🧾 KasirKita
        </a>
        <!-- Info user yang sedang login -->
        <div class="ms-auto d-flex align-items-center gap-3">
            <span class="text-white">
                <i class="bi bi-person-circle"></i>
                <?= bersihkan($_SESSION['nama'] ?? '') ?>
            </span>
            <!-- Tombol logout -->
            <a href="/kasirkita/pages/logout.php" class="btn btn-outline-light btn-sm">
                <i class="bi bi-box-arrow-right"></i> Logout
            </a>
        </div>
    </div>
</nav>

<!-- Layout utama dengan sidebar -->
<div class="container-fluid">
    <div class="row">

        <!-- Sidebar kiri -->
        <div class="col-md-2 sidebar py-3 px-3">
            <ul class="nav flex-column">

                <!-- Menu Dashboard -->
                <li class="nav-item">
                    <a class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : '' ?>"
                       href="/kasirkita/pages/dashboard.php">
                        <i class="bi bi-speedometer2"></i> Dashboard
                    </a>
                </li>

                <!-- Menu Kasir / Transaksi -->
                <li class="nav-item">
                    <a class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'index.php' && strpos($_SERVER['PHP_SELF'], 'transaksi') ? 'active' : '' ?>"
                       href="/kasirkita/pages/transaksi/index.php">
                        <i class="bi bi-cart3"></i> Kasir
                    </a>
                </li>

                <!-- Menu Produk -->
                <li class="nav-item">
                    <a class="nav-link <?= strpos($_SERVER['PHP_SELF'], 'produk') ? 'active' : '' ?>"
                       href="/kasirkita/pages/produk/index.php">
                        <i class="bi bi-box-seam"></i> Produk
                    </a>
                </li>

                <!-- Menu Riwayat Transaksi -->
                <li class="nav-item">
                    <a class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'riwayat.php' ? 'active' : '' ?>"
                       href="/kasirkita/pages/transaksi/riwayat.php">
                        <i class="bi bi-clock-history"></i> Riwayat
                    </a>
                </li>

            </ul>
        </div>

        <!-- Konten utama -->
        <div class="col-md-10 py-4 px-4">
