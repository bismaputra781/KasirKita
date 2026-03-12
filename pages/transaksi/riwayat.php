<?php
// Mulai session
session_start();

// Load file yang dibutuhkan
require_once '../../config/database.php';
require_once '../../classes/Transaksi.php';
require_once '../../includes/functions.php';

// Cek apakah user sudah login
requireLogin();

// Buat object Transaksi
$transaksi = new Transaksi($pdo);

// Ambil semua riwayat transaksi dari database
$semuaTransaksi = $transaksi->getAll();

// Ambil detail transaksi kalau ada yang diklik
$detailData   = [];
$detailKode   = '';
if (isset($_GET['detail'])) {
    $detailData = $transaksi->getDetail((int)$_GET['detail']); // ambil detail item
    // Ambil kode transaksi untuk ditampilkan di modal
    foreach ($semuaTransaksi as $t) {
        if ($t['id'] == $_GET['detail']) {
            $detailKode = $t; // simpan data header transaksi
            break;
        }
    }
}
?>
<?php require_once '../../includes/header.php'; ?>

<h4 class="fw-bold mb-4">📋 Riwayat Transaksi</h4>

<!-- Tabel riwayat transaksi -->
<div class="card shadow-sm">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Kode Transaksi</th>
                    <th>Kasir</th>
                    <th>Total</th>
                    <th>Bayar</th>
                    <th>Kembalian</th>
                    <th>Waktu</th>
                    <th>Detail</th>
                </tr>
            </thead>
            <tbody>
                <!-- Kriteria (d): foreach loop menampilkan riwayat -->
                <?php if (empty($semuaTransaksi)): ?>
                <tr>
                    <td colspan="8" class="text-center text-muted py-4">
                        Belum ada transaksi
                    </td>
                </tr>
                <?php else: ?>
                <?php $no = 1; // nomor urut ?>
                <?php foreach ($semuaTransaksi as $t): ?>
                <tr>
                    <!-- Nomor urut -->
                    <td><?= $no++ ?></td>
                    <!-- Kode transaksi -->
                    <td><span class="badge bg-secondary"><?= bersihkan($t['kode']) ?></span></td>
                    <!-- Nama kasir -->
                    <td><?= bersihkan($t['nama_kasir']) ?></td>
                    <!-- Total dalam format rupiah -->
                    <td class="fw-semibold text-success"><?= formatRupiah($t['total']) ?></td>
                    <!-- Jumlah bayar -->
                    <td><?= formatRupiah($t['bayar']) ?></td>
                    <!-- Kembalian -->
                    <td><?= formatRupiah($t['kembalian']) ?></td>
                    <!-- Tanggal dan jam transaksi -->
                    <td>
                        <small>
                            <?= formatTanggal(date('Y-m-d', strtotime($t['created_at']))) ?>
                            <br><?= date('H:i', strtotime($t['created_at'])) ?>
                        </small>
                    </td>
                    <!-- Tombol lihat detail -->
                    <td>
                        <a href="?detail=<?= $t['id'] ?>"
                           class="btn btn-sm btn-outline-info">
                            <i class="bi bi-eye"></i>
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal detail transaksi -->
<?php if (!empty($detailData) && $detailKode): ?>
<div class="modal fade show d-block" tabindex="-1" style="background:rgba(0,0,0,0.5)">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    Detail: <span class="text-primary"><?= bersihkan($detailKode['kode']) ?></span>
                </h5>
                <!-- Tombol tutup modal -->
                <a href="riwayat.php" class="btn-close"></a>
            </div>
            <div class="modal-body">

                <!-- Tabel detail item transaksi -->
                <table class="table table-sm">
                    <thead class="table-light">
                        <tr>
                            <th>Produk</th>
                            <th>Harga</th>
                            <th>Qty</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Loop setiap item dalam transaksi -->
                        <?php foreach ($detailData as $d): ?>
                        <tr>
                            <td><?= bersihkan($d['nama_produk']) ?></td>
                            <td><?= formatRupiah($d['harga']) ?></td>
                            <td><?= $d['qty'] ?>x</td>
                            <td><?= formatRupiah($d['subtotal']) ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>

                <hr>

                <!-- Ringkasan pembayaran -->
                <div class="d-flex justify-content-between">
                    <span>Total:</span>
                    <strong class="text-success"><?= formatRupiah($detailKode['total']) ?></strong>
                </div>
                <div class="d-flex justify-content-between">
                    <span>Bayar:</span>
                    <span><?= formatRupiah($detailKode['bayar']) ?></span>
                </div>
                <div class="d-flex justify-content-between">
                    <span>Kembalian:</span>
                    <span><?= formatRupiah($detailKode['kembalian']) ?></span>
                </div>

            </div>
            <div class="modal-footer">
                <!-- Tombol tutup kembali ke riwayat -->
                <a href="riwayat.php" class="btn btn-secondary">Tutup</a>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<?php require_once '../../includes/footer.php'; ?>
