<?php
/**
 * functions.php
 * Kumpulan fungsi helper untuk seluruh aplikasi KasirKita
 * Kriteria (e): Fungsi/Prosedur
 */

// Cek apakah user sudah login, kalau belum redirect ke login
function requireLogin() {
    if (!isset($_SESSION['user_id'])) {
        header('Location: ../pages/login.php');
        exit;
    }
}

// Bersihkan input dari karakter berbahaya (mencegah XSS)
function bersihkan($input) {
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}

// Format angka ke format rupiah
// Contoh: 25000 → Rp 25.000
function formatRupiah($angka) {
    return 'Rp ' . number_format($angka, 0, ',', '.');
}

// Buat kode transaksi unik berdasarkan waktu
// Contoh: TRX-20240315-001
function buatKodeTransaksi() {
    return 'TRX-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -4));
}

// Format tanggal ke bahasa Indonesia
// Contoh: 2024-03-15 → 15 Maret 2024
function formatTanggal($tanggal) {
    // Array nama bulan dalam bahasa Indonesia
    $namaBulan = [
        1=>'Januari', 2=>'Februari', 3=>'Maret',
        4=>'April',   5=>'Mei',      6=>'Juni',
        7=>'Juli',    8=>'Agustus',  9=>'September',
        10=>'Oktober',11=>'November',12=>'Desember'
    ];
    $ts = strtotime($tanggal);
    return date('d', $ts) . ' ' . $namaBulan[(int)date('n', $ts)] . ' ' . date('Y', $ts);
}
