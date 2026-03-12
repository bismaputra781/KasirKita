<?php
// Mulai session
session_start();

// Load file yang dibutuhkan
require_once '../../config/database.php';
require_once '../../classes/Transaksi.php';
require_once '../../includes/functions.php';

// Cek apakah user sudah login
requireLogin();

// Buat object Transaksi (mewarisi Produk)
$transaksi = new Transaksi($pdo);

$error        = ''; // variabel pesan error
$sukses       = ''; // variabel kode transaksi yang berhasil
$kembalian    = 0;  // variabel kembalian

// Proses checkout saat tombol bayar diklik
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['checkout'])) {
    // Ambil data keranjang dari form (dalam format JSON)
    $itemsJson = $_POST['items'] ?? '[]';
    $items     = json_decode($itemsJson, true); // decode JSON ke array PHP
    $bayar     = (float)$_POST['bayar'];        // jumlah uang yang dibayar

    // Validasi: keranjang tidak boleh kosong
    if (empty($items)) {
        $error = 'Keranjang belanja kosong!';
    // Validasi: uang bayar harus cukup
    } elseif ($bayar <= 0) {
        $error = 'Jumlah bayar tidak valid!';
    } else {
        // Hitung total dari semua item di keranjang
        $total = 0;
        foreach ($items as $item) {
            $total += $item['subtotal']; // tambahkan subtotal setiap item
        }

        // Cek apakah uang bayar cukup
        if ($bayar < $total) {
            $error = 'Uang bayar kurang! Total: ' . formatRupiah($total);
        } else {
            // Simpan transaksi ke database
            $kode      = $transaksi->create($_SESSION['user_id'], $items, $bayar);
            $kembalian = $bayar - $total; // hitung kembalian
            $sukses    = $kode;           // simpan kode transaksi
        }
    }
}

// Ambil semua produk untuk ditampilkan di kasir
$semuaProduk = $transaksi->getAll(); // ini memanggil getAll() dari Transaksi
$semuaProduk = $transaksi->getAll(); // override - pakai getAll Produk

// Ambil produk langsung dari class Produk (parent)
$stmtProduk = $pdo->prepare(
    'SELECT p.*, k.nama AS nama_kategori
     FROM produk p
     LEFT JOIN kategori k ON p.kategori_id = k.id
     WHERE p.stok > 0
     ORDER BY k.nama, p.nama ASC'
);
$stmtProduk->execute();
$semuaProduk = $stmtProduk->fetchAll(); // ambil semua produk yang stoknya > 0

// Kelompokkan produk berdasarkan kategori - Kriteria (f): Array
$produkPerKategori = [];
foreach ($semuaProduk as $p) {
    // Tambahkan produk ke array kategorinya masing-masing
    $produkPerKategori[$p['nama_kategori'] ?? 'Lainnya'][] = $p;
}
?>
<?php require_once '../../includes/header.php'; ?>

<h4 class="fw-bold mb-4">🛒 Kasir</h4>

<!-- Tampilkan pesan error kalau ada -->
<?php if ($error): ?>
<div class="alert alert-danger alert-dismissible fade show py-2">
    <?= htmlspecialchars($error) ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<!-- Modal struk berhasil -->
<?php if ($sukses): ?>
<div class="modal fade show d-block" tabindex="-1" style="background:rgba(0,0,0,0.5)">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title">✅ Transaksi Berhasil!</h5>
            </div>
            <div class="modal-body text-center">
                <!-- Kode transaksi -->
                <p class="mb-1">Kode Transaksi:</p>
                <h4 class="fw-bold text-primary"><?= bersihkan($sukses) ?></h4>
                <hr>
                <!-- Kembalian -->
                <p class="mb-1">Kembalian:</p>
                <h3 class="fw-bold text-success"><?= formatRupiah($kembalian) ?></h3>
            </div>
            <div class="modal-footer justify-content-center">
                <!-- Tombol transaksi baru -->
                <a href="index.php" class="btn btn-primary">
                    <i class="bi bi-plus-lg"></i> Transaksi Baru
                </a>
                <!-- Tombol lihat riwayat -->
                <a href="riwayat.php" class="btn btn-outline-secondary">
                    Lihat Riwayat
                </a>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- Layout 2 kolom: produk (kiri) dan keranjang (kanan) -->
<div class="row g-3">

    <!-- Kolom kiri: daftar produk -->
    <div class="col-md-7">
        <div class="card shadow-sm">
            <div class="card-body">

                <!-- Kriteria (d): foreach loop menampilkan produk per kategori -->
                <?php foreach ($produkPerKategori as $namaKategori => $produkList): ?>

                <!-- Judul kategori -->
                <h6 class="fw-bold text-muted mb-2 mt-3"><?= bersihkan($namaKategori) ?></h6>

                <!-- Grid produk dalam kategori ini -->
                <div class="row g-2 mb-2">
                    <?php foreach ($produkList as $p): ?>
                    <div class="col-6 col-md-4">
                        <!-- Tombol produk - klik untuk tambah ke keranjang -->
                        <button type="button"
                                class="btn btn-outline-primary w-100 text-start p-2"
                                onclick="tambahKeranjang(<?= $p['id'] ?>, '<?= addslashes($p['nama']) ?>', <?= $p['harga'] ?>)">
                            <div class="fw-semibold small"><?= bersihkan($p['nama']) ?></div>
                            <div class="text-success small"><?= formatRupiah($p['harga']) ?></div>
                            <!-- Tampilkan stok -->
                            <div class="text-muted" style="font-size:0.7rem">Stok: <?= $p['stok'] ?></div>
                        </button>
                    </div>
                    <?php endforeach; ?>
                </div>

                <?php endforeach; ?>

            </div>
        </div>
    </div>

    <!-- Kolom kanan: keranjang belanja -->
    <div class="col-md-5">
        <div class="card shadow-sm">
            <div class="card-header bg-white">
                <h6 class="fw-bold mb-0">🧾 Keranjang</h6>
            </div>
            <div class="card-body p-2">

                <!-- Tabel item keranjang -->
                <table class="table table-sm mb-2" id="tabelKeranjang">
                    <thead class="table-light">
                        <tr>
                            <th>Produk</th>
                            <th>Qty</th>
                            <th>Subtotal</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody id="isiKeranjang">
                        <!-- Diisi oleh JavaScript -->
                        <tr id="barisSonong">
                            <td colspan="4" class="text-center text-muted py-3">
                                Klik produk untuk ditambahkan
                            </td>
                        </tr>
                    </tbody>
                </table>

                <!-- Total harga -->
                <div class="d-flex justify-content-between fw-bold border-top pt-2 mb-3">
                    <span>Total:</span>
                    <span class="text-success" id="totalHarga">Rp 0</span>
                </div>

                <!-- Form checkout -->
                <form action="" method="POST" id="formCheckout">
                    <!-- Hidden input untuk data keranjang (JSON) -->
                    <input type="hidden" name="items" id="inputItems">

                    <!-- Input jumlah bayar -->
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Jumlah Bayar</label>
                        <div class="input-group">
                            <span class="input-group-text">Rp</span>
                            <input type="number" name="bayar" id="inputBayar"
                                   class="form-control" placeholder="0" min="0">
                        </div>
                    </div>

                    <!-- Preview kembalian -->
                    <div class="d-flex justify-content-between small text-muted mb-3">
                        <span>Kembalian:</span>
                        <span id="previewKembalian" class="fw-semibold text-success">Rp 0</span>
                    </div>

                    <!-- Tombol bayar -->
                    <button type="submit" name="checkout"
                            class="btn btn-success w-100 fw-bold">
                        <i class="bi bi-cash"></i> Bayar Sekarang
                    </button>
                </form>

            </div>
        </div>
    </div>

</div>

<!-- JavaScript untuk keranjang belanja -->
<script>
// Array keranjang belanja - Kriteria (f): Array
let keranjang = [];

// Format angka ke rupiah
function formatRp(angka) {
    return 'Rp ' + angka.toLocaleString('id-ID');
}

// Tambah produk ke keranjang
function tambahKeranjang(id, nama, harga) {
    // Cari apakah produk sudah ada di keranjang
    let ada = keranjang.find(item => item.produk_id === id);

    if (ada) {
        ada.qty++;                        // tambah qty kalau sudah ada
        ada.subtotal = ada.qty * ada.harga; // hitung ulang subtotal
    } else {
        // Tambah produk baru ke keranjang
        keranjang.push({
            produk_id   : id,
            nama_produk : nama,
            harga       : harga,
            qty         : 1,
            subtotal    : harga
        });
    }

    tampilkanKeranjang(); // refresh tampilan keranjang
}

// Kurangi qty produk di keranjang
function kurangiQty(id) {
    let index = keranjang.findIndex(item => item.produk_id === id);
    if (index !== -1) {
        keranjang[index].qty--;
        if (keranjang[index].qty <= 0) {
            keranjang.splice(index, 1); // hapus kalau qty = 0
        } else {
            keranjang[index].subtotal = keranjang[index].qty * keranjang[index].harga;
        }
        tampilkanKeranjang(); // refresh tampilan
    }
}

// Tampilkan isi keranjang di tabel
function tampilkanKeranjang() {
    let tbody  = document.getElementById('isiKeranjang');
    let kosong = document.getElementById('barisSonong');
    let total  = 0;

    if (keranjang.length === 0) {
        // Keranjang kosong
        tbody.innerHTML = '<tr id="barisSonong"><td colspan="4" class="text-center text-muted py-3">Klik produk untuk ditambahkan</td></tr>';
    } else {
        // Tampilkan setiap item di keranjang
        let html = '';
        keranjang.forEach(item => {
            total += item.subtotal; // tambahkan ke total
            html += `
                <tr>
                    <td class="small">${item.nama_produk}</td>
                    <td>
                        <button class="btn btn-sm btn-outline-danger py-0 px-1"
                                onclick="kurangiQty(${item.produk_id})">-</button>
                        <span class="mx-1">${item.qty}</span>
                    </td>
                    <td class="small">${formatRp(item.subtotal)}</td>
                    <td></td>
                </tr>`;
        });
        tbody.innerHTML = html;
    }

    // Update total harga
    document.getElementById('totalHarga').textContent = formatRp(total);

    // Update preview kembalian
    hitungKembalian();

    // Simpan keranjang ke hidden input sebagai JSON
    document.getElementById('inputItems').value = JSON.stringify(keranjang);
}

// Hitung dan tampilkan preview kembalian
function hitungKembalian() {
    let total = keranjang.reduce((sum, item) => sum + item.subtotal, 0);
    let bayar = parseFloat(document.getElementById('inputBayar').value) || 0;
    let kembalian = bayar - total;
    document.getElementById('previewKembalian').textContent =
        kembalian >= 0 ? formatRp(kembalian) : 'Kurang ' + formatRp(Math.abs(kembalian));
}

// Update kembalian saat input bayar diketik
document.getElementById('inputBayar').addEventListener('input', hitungKembalian);
</script>

<?php require_once '../../includes/footer.php'; ?>
