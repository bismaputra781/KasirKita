<?php
// Mulai session
session_start();

// Load koneksi database dan class User
require_once '../config/database.php';
require_once '../classes/User.php';

// Kalau sudah login, langsung ke dashboard
if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit;
}

$error   = ''; // variabel pesan error
$success = ''; // variabel pesan sukses

// Proses form register saat tombol submit diklik
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama    = trim($_POST['nama']);           // ambil nama dari form
    $email   = trim($_POST['email']);          // ambil email dari form
    $password = $_POST['password'];            // ambil password dari form
    $konfirm  = $_POST['confirm_password'];    // ambil konfirmasi password

    // Validasi: semua field harus diisi
    if (empty($nama) || empty($email) || empty($password)) {
        $error = 'Semua field wajib diisi!';
    // Validasi: password dan konfirmasi harus sama
    } elseif ($password !== $konfirm) {
        $error = 'Konfirmasi password tidak cocok!';
    // Validasi: password minimal 6 karakter
    } elseif (strlen($password) < 6) {
        $error = 'Password minimal 6 karakter!';
    } else {
        // Coba register menggunakan class User
        $user   = new User($pdo);
        $result = $user->register($nama, $email, $password);

        if ($result) {
            // Register berhasil
            $success = 'Akun berhasil dibuat! Silakan login.';
        } else {
            // Email sudah terdaftar
            $error = 'Email sudah terdaftar, gunakan email lain!';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - KasirKita</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container">
    <div class="row justify-content-center mt-5">
        <div class="col-md-4">

            <!-- Header form register -->
            <div class="text-center mb-4">
                <h2 class="fw-bold text-primary">🧾 KasirKita</h2>
                <p class="text-muted">Daftar Akun Baru</p>
            </div>

            <!-- Card form register -->
            <div class="card shadow-sm">
                <div class="card-body p-4">
                    <h5 class="card-title fw-bold mb-4">Register</h5>

                    <!-- Tampilkan pesan error kalau ada -->
                    <?php if ($error): ?>
                    <div class="alert alert-danger py-2">
                        <?= htmlspecialchars($error) ?>
                    </div>
                    <?php endif; ?>

                    <!-- Tampilkan pesan sukses kalau ada -->
                    <?php if ($success): ?>
                    <div class="alert alert-success py-2">
                        <?= htmlspecialchars($success) ?>
                    </div>
                    <?php endif; ?>

                    <!-- Form register -->
                    <form action="" method="POST">

                        <!-- Input nama -->
                        <div class="mb-3">
                            <label class="form-label">Nama Lengkap</label>
                            <input type="text" name="nama" class="form-control"
                                   value="<?= htmlspecialchars($_POST['nama'] ?? '') ?>"
                                   placeholder="Nama lengkap" required>
                        </div>

                        <!-- Input email -->
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control"
                                   value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                                   placeholder="contoh@email.com" required>
                        </div>

                        <!-- Input password -->
                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-control"
                                   placeholder="Minimal 6 karakter" required>
                        </div>

                        <!-- Input konfirmasi password -->
                        <div class="mb-3">
                            <label class="form-label">Konfirmasi Password</label>
                            <input type="password" name="confirm_password" class="form-control"
                                   placeholder="Ulangi password" required>
                        </div>

                        <!-- Tombol submit -->
                        <button type="submit" class="btn btn-primary w-100">
                            Daftar
                        </button>

                    </form>

                    <!-- Link ke halaman login -->
                    <div class="text-center mt-3">
                        <small class="text-muted">
                            Sudah punya akun?
                            <a href="login.php">Login di sini</a>
                        </small>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
