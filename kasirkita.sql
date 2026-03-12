-- Database KasirKita
CREATE DATABASE IF NOT EXISTS kasirkita;
USE kasirkita;

-- Tabel pengguna
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel kategori produk
CREATE TABLE kategori (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(50) NOT NULL
);

-- Tabel produk menu restoran
CREATE TABLE produk (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kategori_id INT,
    nama VARCHAR(100) NOT NULL,
    harga DECIMAL(10,2) NOT NULL,
    stok INT DEFAULT 0,
    deskripsi TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (kategori_id) REFERENCES kategori(id) ON DELETE SET NULL
);

-- Tabel transaksi (header)
CREATE TABLE transaksi (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    kode VARCHAR(20) NOT NULL UNIQUE,
    total DECIMAL(10,2) NOT NULL DEFAULT 0,
    bayar DECIMAL(10,2) NOT NULL DEFAULT 0,
    kembalian DECIMAL(10,2) NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Tabel detail transaksi (item per transaksi)
CREATE TABLE detail_transaksi (
    id INT AUTO_INCREMENT PRIMARY KEY,
    transaksi_id INT NOT NULL,
    produk_id INT NOT NULL,
    nama_produk VARCHAR(100) NOT NULL,
    harga DECIMAL(10,2) NOT NULL,
    qty INT NOT NULL,
    subtotal DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (transaksi_id) REFERENCES transaksi(id) ON DELETE CASCADE,
    FOREIGN KEY (produk_id) REFERENCES produk(id) ON DELETE CASCADE
);

-- Data awal kategori
INSERT INTO kategori (nama) VALUES ('Makanan'), ('Minuman'), ('Snack');

-- Data awal produk
INSERT INTO produk (kategori_id, nama, harga, stok, deskripsi) VALUES
(1, 'Nasi Goreng', 25000, 50, 'Nasi goreng spesial dengan telur'),
(1, 'Mie Goreng', 20000, 50, 'Mie goreng pedas'),
(1, 'Ayam Bakar', 35000, 30, 'Ayam bakar bumbu kecap'),
(2, 'Es Teh', 5000, 100, 'Es teh manis segar'),
(2, 'Jus Alpukat', 15000, 50, 'Jus alpukat creamy'),
(2, 'Kopi Hitam', 10000, 100, 'Kopi hitam panas'),
(3, 'Kentang Goreng', 12000, 50, 'Kentang goreng crispy'),
(3, 'Pisang Goreng', 8000, 40, 'Pisang goreng crispy');
