<?php
// Mulai session
session_start();

// Load file yang dibutuhkan
require_once '../../config/database.php';
require_once '../../classes/Produk.php';
require_once '../../includes/functions.php';

// Cek apakah user sudah login
requireLogin();

// Buat object Produk
$produk = new Produk($pdo);

// Proses hapus produk kalau ada parameter hapus di URL
if (isset($_GET['hapus'])) {
    $produk->delete((int)$_GET['hapus']); // hapus produk dari database
    header('Location: index.php?pesan=hapus'); // redirect setelah hapus
    exit;
}

// Ambil semua produk dari database
$semuaProduk = $produk->getAll();
?>
<?php require_once '../../includes/header.php'; ?>

<!-- Header halaman produk -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0">📦 Manajemen Produk</h4>
    <!-- Tombol tambah produk baru -->
    <a href="tambah.php" class="btn btn-primary">
        <i class="bi bi-plus-lg"></i> Tambah Produk
    </a>
</div>

<!-- Pesan sukses setelah hapus -->
<?php if (isset($_GET['pesan']) && $_GET['pesan'] === 'hapus'): ?>
<div class="alert alert-success alert-dismissible fade show py-2">
    ✅ Produk berhasil dihapus!
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<!-- Tabel daftar produk -->
<div class="card shadow-sm">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Nama Produk</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <!-- Kriteria (d): for loop dengan index nomor urut -->
                <?php if (empty($semuaProduk)): ?>
                <tr>
                    <td colspan="6" class="text-center text-muted py-3">
                        Belum ada produk
                    </td>
                </tr>
                <?php else: ?>
                <?php for ($i = 0; $i < count($semuaProduk); $i++):
                    $p = $semuaProduk[$i]; // ambil produk ke-i dari array
                ?>
                <tr>
                    <!-- Nomor urut -->
                    <td><?= $i + 1 ?></td>
                    <!-- Nama produk -->
                    <td>
                        <div class="fw-semibold"><?= bersihkan($p['nama']) ?></div>
                        <!-- Tampilkan deskripsi kalau ada -->
                        <?php if ($p['deskripsi']): ?>
                        <small class="text-muted"><?= bersihkan($p['deskripsi']) ?></small>
                        <?php endif; ?>
                    </td>
                    <!-- Kategori produk -->
                    <td>
                        <span class="badge bg-info text-dark">
                            <?= bersihkan($p['nama_kategori'] ?? 'Tanpa Kategori') ?>
                        </span>
                    </td>
                    <!-- Harga dalam format rupiah -->
                    <td class="fw-semibold"><?= formatRupiah($p['harga']) ?></td>
                    <!-- Stok - merah kalau kurang dari 10 -->
                    <td>
                        <?php if ($p['stok'] < 10): ?>
                        <span class="badge bg-danger"><?= $p['stok'] ?></span>
                        <?php else: ?>
                        <span class="badge bg-success"><?= $p['stok'] ?></span>
                        <?php endif; ?>
                    </td>
                    <!-- Tombol edit dan hapus -->
                    <td>
                        <a href="edit.php?id=<?= $p['id'] ?>"
                           class="btn btn-sm btn-warning">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <a href="?hapus=<?= $p['id'] ?>"
                           onclick="return confirm('Yakin hapus produk ini?')"
                           class="btn btn-sm btn-danger">
                            <i class="bi bi-trash"></i>
                        </a>
                    </td>
                </tr>
                <?php endfor; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once '../../includes/footer.php'; ?>
