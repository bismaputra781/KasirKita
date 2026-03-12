<?php
/**
 * Transaksi.php
 * Class untuk mengelola transaksi kasir
 * Kriteria (h): Inheritance - extends Produk
 */
require_once __DIR__ . '/Produk.php';

class Transaksi extends Produk {

    // Constructor memanggil constructor parent (Produk)
    public function __construct($pdo) {
        parent::__construct($pdo); // panggil constructor Produk
    }

    /**
     * Simpan transaksi baru ke database
     * Kriteria (h): Override - method baru di class turunan
     * Parameter disesuaikan agar kompatibel dengan parent (Produk::create)
     * @param int   $userId - ID user (menggantikan $kategoriId)
     * @param mixed $items  - Array item transaksi (menggantikan $nama)
     * @param float $bayar  - Jumlah bayar (menggantikan $harga)
     * @param int   $stok   - Tidak dipakai, untuk kompatibilitas parent
     * @param string $deskripsi - Tidak dipakai, untuk kompatibilitas parent
     */
    public function create($userId, $items, $bayar, $stok = 0, $deskripsi = '') {
        // Hitung total harga semua item
        $total = 0;
        foreach ($items as $item) {
            // Tambahkan subtotal setiap item ke total
            $total += $item['subtotal'];
        }

        // Hitung kembalian
        $kembalian = $bayar - $total;

        // Buat kode transaksi unik
        $kode = 'TRX-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -4));

        // Simpan header transaksi
        $stmt = $this->pdo->prepare(
            'INSERT INTO transaksi (user_id, kode, total, bayar, kembalian)
             VALUES (?, ?, ?, ?, ?)'
        );
        $stmt->execute([$userId, $kode, $total, $bayar, $kembalian]);

        // Ambil ID transaksi yang baru disimpan
        $transaksiId = $this->pdo->lastInsertId();

        // Simpan detail setiap item transaksi
        foreach ($items as $item) {
            // Simpan satu baris detail transaksi
            $detail = $this->pdo->prepare(
                'INSERT INTO detail_transaksi
                 (transaksi_id, produk_id, nama_produk, harga, qty, subtotal)
                 VALUES (?, ?, ?, ?, ?, ?)'
            );
            $detail->execute([
                $transaksiId,
                $item['produk_id'],
                $item['nama_produk'],
                $item['harga'],
                $item['qty'],
                $item['subtotal']
            ]);

            // Kurangi stok produk (method dari parent class Produk)
            $this->kurangiStok($item['produk_id'], $item['qty']);
        }

        // Kembalikan kode transaksi untuk ditampilkan
        return $kode;
    }

    /**
     * Ambil semua riwayat transaksi
     * Kriteria (h): Polymorphism - getAll() berbeda dengan Produk
     */
    public function getAll() {
        // Ambil semua transaksi beserta nama kasir
        $stmt = $this->pdo->prepare(
            'SELECT t.*, u.nama AS nama_kasir
             FROM transaksi t
             JOIN users u ON t.user_id = u.id
             ORDER BY t.created_at DESC'
        );
        $stmt->execute();
        return $stmt->fetchAll(); // kembalikan semua riwayat transaksi
    }

    /**
     * Ambil detail item dari satu transaksi
     */
    public function getDetail($transaksiId) {
        $stmt = $this->pdo->prepare(
            'SELECT * FROM detail_transaksi WHERE transaksi_id = ?'
        );
        $stmt->execute([$transaksiId]);
        return $stmt->fetchAll(); // kembalikan detail item transaksi
    }

    /**
     * Hitung total pendapatan hari ini
     */
    public function totalHariIni() {
        $stmt = $this->pdo->prepare(
            'SELECT SUM(total) AS total FROM transaksi
             WHERE DATE(created_at) = CURDATE()'
        );
        $stmt->execute();
        $result = $stmt->fetch();
        return $result['total'] ?? 0; // kembalikan total atau 0 jika belum ada
    }

    /**
     * Hitung jumlah transaksi hari ini
     */
    public function jumlahHariIni() {
        $stmt = $this->pdo->prepare(
            'SELECT COUNT(*) AS jumlah FROM transaksi
             WHERE DATE(created_at) = CURDATE()'
        );
        $stmt->execute();
        $result = $stmt->fetch();
        return $result['jumlah'] ?? 0; // kembalikan jumlah atau 0
    }
}