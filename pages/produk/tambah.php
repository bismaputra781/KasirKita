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
$produk    = new Produk($pdo);
$kategori  = $produk->getKategori(); // ambil semua kategori untuk dropdown

$error   = ''; // variabel pesan error
$success = ''; // variabel pesan sukses

// Proses form tambah produk
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Ambil semua input dari form
    $kategoriId  = (int)$_POST['kategori_id'];
    $nama        = trim($_POST['nama']);
    $harga       = (float)$_POST['harga'];
    $stok        = (int)$_POST['stok'];
    $deskripsi   = trim($_POST['deskripsi']);

    // Validasi: nama dan harga wajib diisi
    if (empty($nama) || $harga <= 0) {
        $error = 'Nama produk dan harga wajib diisi!';
    } else {
        // Simpan produk baru ke database
        $produk->create($kategoriId, $nama, $harga, $stok, $deskripsi);
        $success = 'Produk berhasil ditambahkan!';
    }
}
?>
<?php require_once '../../includes/header.php'; ?>

<!-- Link kembali ke daftar produk -->
<a href="index.php" class="btn btn-outline-secondary btn-sm mb-3">
    <i class="bi bi-arrow-left"></i> Kembali
</a>

<div class="card shadow-sm" style="max-width: 600px;">
    <div class="card-body">
        <h5 class="fw-bold mb-4">➕ Tambah Produk Baru</h5>

        <!-- Tampilkan pesan error kalau ada -->
        <?php if ($error): ?>
        <div class="alert alert-danger py-2"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <!-- Tampilkan pesan sukses kalau ada -->
        <?php if ($success): ?>
        <div class="alert alert-success py-2"><?= htmlspecialchars($success) ?></div>
        <?php endif; ?>

        <!-- Form tambah produk -->
        <form action="" method="POST">

            <!-- Dropdown kategori -->
            <div class="mb-3">
                <label class="form-label">Kategori</label>
                <select name="kategori_id" class="form-select">
                    <option value="">-- Pilih Kategori --</option>
                    <!-- Loop semua kategori untuk dropdown -->
                    <?php foreach ($kategori as $k): ?>
                    <option value="<?= $k['id'] ?>"
                        <?= ($_POST['kategori_id'] ?? '') == $k['id'] ? 'selected' : '' ?>>
                        <?= bersihkan($k['nama']) ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- Input nama produk -->
            <div class="mb-3">
                <label class="form-label">Nama Produk *</label>
                <input type="text" name="nama" class="form-control"
                       value="<?= htmlspecialchars($_POST['nama'] ?? '') ?>"
                       placeholder="Contoh: Nasi Goreng Spesial" required>
            </div>

            <!-- Input harga -->
            <div class="mb-3">
                <label class="form-label">Harga *</label>
                <div class="input-group">
                    <span class="input-group-text">Rp</span>
                    <input type="number" name="harga" class="form-control"
                           value="<?= htmlspecialchars($_POST['harga'] ?? '') ?>"
                           placeholder="25000" min="0" required>
                </div>
            </div>

            <!-- Input stok -->
            <div class="mb-3">
                <label class="form-label">Stok</label>
                <input type="number" name="stok" class="form-control"
                       value="<?= htmlspecialchars($_POST['stok'] ?? '0') ?>"
                       min="0">
            </div>

            <!-- Input deskripsi -->
            <div class="mb-3">
                <label class="form-label">Deskripsi</label>
                <textarea name="deskripsi" class="form-control" rows="2"
                          placeholder="Deskripsi singkat produk (opsional)"
                          ><?= htmlspecialchars($_POST['deskripsi'] ?? '') ?></textarea>
            </div>

            <!-- Tombol simpan dan batal -->
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save"></i> Simpan
                </button>
                <a href="index.php" class="btn btn-secondary">Batal</a>
            </div>

        </form>
    </div>
</div>

<?php require_once '../../includes/footer.php'; ?>
