<?php
// Konfigurasi koneksi database
$host   = "localhost";   // host database
$dbname = "kasirkita";   // nama database
$user   = "root";        // username database
$pass   = "";            // password database (kosong untuk XAMPP)

try {
    // Buat koneksi menggunakan PDO
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $pass);

    // Tampilkan error jika koneksi gagal
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Hasil fetch dalam bentuk array associative
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    // Tampilkan pesan error jika koneksi gagal
    die("Koneksi database gagal: " . $e->getMessage());
}
