<?php
// Mulai session
session_start();

// Load file yang dibutuhkan
require_once '../config/database.php';
require_once '../classes/Transaksi.php';
require_once '../includes/functions.php';

// Cek apakah user sudah login
requireLogin();

// Buat object Transaksi untuk mengambil data statistik
$transaksi = new Transaksi($pdo);

// Ambil data statistik untuk ditampilkan di dashboard
$totalHariIni   = $transaksi->totalHariIni();    // total pendapatan hari ini
$jumlahHariIni  = $transaksi->jumlahHariIni();   // jumlah transaksi hari ini

// Ambil total produk dari database
$stmtProduk = $pdo->query('SELECT COUNT(*) AS total FROM produk');
$totalProduk = $stmtProduk->fetch()['total'];

// Ambil 5 transaksi terakhir untuk ditampilkan di dashboard
$riwayatTerakhir = $transaksi->getAll();
$riwayatTerakhir = array_slice($riwayatTerakhir, 0, 5); // ambil 5 teratas saja
?>
<?php require_once '../includes/header.php'; ?>

<!-- Judul halaman -->
<h4 class="fw-bold mb-4">📊 Dashboard</h4>

<!-- Kartu statistik - Kriteria (f): Array data statistik -->
<div class="row g-3 mb-4">

    <!-- Total pendapatan hari ini -->
    <div class="col-md-4">
        <div class="card border-0 shadow-sm bg-primary text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <small>Pendapatan Hari Ini</small>
                        <h4 class="fw-bold mb-0"><?= formatRupiah($totalHariIni) ?></h4>
                    </div>
                    <i class="bi bi-cash-stack fs-1 opacity-50"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Jumlah transaksi hari ini -->
    <div class="col-md-4">
        <div class="card border-0 shadow-sm bg-success text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <small>Transaksi Hari Ini</small>
                        <h4 class="fw-bold mb-0"><?= $jumlahHariIni ?> Transaksi</h4>
                    </div>
                    <i class="bi bi-receipt fs-1 opacity-50"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Total produk tersedia -->
    <div class="col-md-4">
        <div class="card border-0 shadow-sm bg-warning text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <small>Total Produk</small>
                        <h4 class="fw-bold mb-0"><?= $totalProduk ?> Produk</h4>
                    </div>
                    <i class="bi bi-box-seam fs-1 opacity-50"></i>
                </div>
            </div>
        </div>
    </div>

</div>

<!-- Tabel transaksi terakhir -->
<div class="card shadow-sm">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h6 class="fw-bold mb-0">Transaksi Terakhir</h6>
        <a href="transaksi/riwayat.php" class="btn btn-sm btn-outline-primary">
            Lihat Semua
        </a>
    </div>
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>Kode</th>
                    <th>Kasir</th>
                    <th>Total</th>
                    <th>Waktu</th>
                </tr>
            </thead>
            <tbody>
                <!-- Kriteria (d): foreach loop untuk menampilkan transaksi -->
                <?php if (empty($riwayatTerakhir)): ?>
                <tr>
                    <td colspan="4" class="text-center text-muted py-3">
                        Belum ada transaksi hari ini
                    </td>
                </tr>
                <?php else: ?>
                <?php foreach ($riwayatTerakhir as $t): ?>
                <tr>
                    <!-- Kode transaksi -->
                    <td><span class="badge bg-secondary"><?= bersihkan($t['kode']) ?></span></td>
                    <!-- Nama kasir yang melakukan transaksi -->
                    <td><?= bersihkan($t['nama_kasir']) ?></td>
                    <!-- Total transaksi dalam format rupiah -->
                    <td class="fw-bold text-success"><?= formatRupiah($t['total']) ?></td>
                    <!-- Waktu transaksi -->
                    <td><?= date('H:i', strtotime($t['created_at'])) ?></td>
                </tr>
                <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
