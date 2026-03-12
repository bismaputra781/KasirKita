<?php
/**
 * Produk.php
 * Class untuk mengelola data produk menu restoran
 * Kriteria (e): Method
 * Kriteria (g): Simpan & baca dari database
 * Kriteria (h): Properties, hak akses
 */
class Produk {

    // Properti protected - bisa diakses class turunan
    protected $pdo;

    // Constructor - simpan koneksi database
    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    /**
     * Ambil semua produk beserta nama kategorinya
     * Kriteria (g): Membaca data dari database
     */
    public function getAll() {
        // JOIN dengan tabel kategori untuk dapat nama kategori
        $stmt = $this->pdo->prepare(
            'SELECT p.*, k.nama AS nama_kategori
             FROM produk p
             LEFT JOIN kategori k ON p.kategori_id = k.id
             ORDER BY k.nama, p.nama ASC'
        );
        $stmt->execute();
        return $stmt->fetchAll(); // kembalikan semua data produk
    }

    /**
     * Ambil satu produk berdasarkan ID
     */
    public function findById($id) {
        $stmt = $this->pdo->prepare('SELECT * FROM produk WHERE id = ?');
        $stmt->execute([$id]);
        return $stmt->fetch(); // kembalikan satu data produk
    }

    /**
     * Tambah produk baru ke database
     * Kriteria (g): Menyimpan data ke database
     */
    public function create($kategoriId, $nama, $harga, $stok, $deskripsi) {
        $stmt = $this->pdo->prepare(
            'INSERT INTO produk (kategori_id, nama, harga, stok, deskripsi)
             VALUES (?, ?, ?, ?, ?)'
        );
        return $stmt->execute([$kategoriId, $nama, $harga, $stok, $deskripsi]);
    }

    /**
     * Update data produk yang sudah ada
     */
    public function update($id, $kategoriId, $nama, $harga, $stok, $deskripsi) {
        $stmt = $this->pdo->prepare(
            'UPDATE produk SET kategori_id=?, nama=?, harga=?, stok=?, deskripsi=?
             WHERE id=?'
        );
        return $stmt->execute([$kategoriId, $nama, $harga, $stok, $deskripsi, $id]);
    }

    /**
     * Hapus produk berdasarkan ID
     */
    public function delete($id) {
        $stmt = $this->pdo->prepare('DELETE FROM produk WHERE id = ?');
        return $stmt->execute([$id]);
    }

    /**
     * Ambil semua kategori produk
     */
    public function getKategori() {
        $stmt = $this->pdo->prepare('SELECT * FROM kategori ORDER BY nama ASC');
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Kurangi stok produk setelah transaksi
     */
    public function kurangiStok($id, $qty) {
        $stmt = $this->pdo->prepare(
            'UPDATE produk SET stok = stok - ? WHERE id = ?'
        );
        return $stmt->execute([$qty, $id]);
    }
}
