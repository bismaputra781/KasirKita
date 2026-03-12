<?php
/**
 * User.php
 * Class untuk mengelola data pengguna (login & register)
 * Kriteria (h): Class, properties, hak akses, method
 */
class User {

    // Properti private - hanya bisa diakses dalam class ini
    private $pdo;

    // Constructor - dipanggil saat class dibuat
    public function __construct($pdo) {
        $this->pdo = $pdo; // simpan koneksi database
    }

    /**
     * Login pengguna
     * Kembalikan data user jika berhasil, false jika gagal
     */
    public function login($email, $password) {
        // Cari user berdasarkan email
        $stmt = $this->pdo->prepare('SELECT * FROM users WHERE email = ?');
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        // Verifikasi password menggunakan password_verify
        if ($user && password_verify($password, $user['password'])) {
            return $user; // login berhasil
        }
        return false; // login gagal
    }

    /**
     * Register pengguna baru
     * Kembalikan true jika berhasil, false jika email sudah ada
     */
    public function register($nama, $email, $password) {
        // Cek apakah email sudah terdaftar
        $cek = $this->pdo->prepare('SELECT id FROM users WHERE email = ?');
        $cek->execute([$email]);

        // Kalau email sudah ada, kembalikan false
        if ($cek->fetch()) {
            return false;
        }

        // Hash password sebelum disimpan ke database
        $hash = password_hash($password, PASSWORD_BCRYPT);

        // Simpan data user baru ke database
        $stmt = $this->pdo->prepare(
            'INSERT INTO users (nama, email, password) VALUES (?, ?, ?)'
        );
        $stmt->execute([$nama, $email, $hash]);
        return true; // register berhasil
    }
}
