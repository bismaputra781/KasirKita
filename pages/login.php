<?php
// Mulai session untuk menyimpan data login
session_start();

// Load koneksi database dan class User
require_once '../config/database.php';
require_once '../classes/User.php';

// Kalau sudah login, langsung ke dashboard
if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit;
}

$error = ''; // variabel untuk pesan error

// Proses form login saat tombol submit diklik
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email']);     // ambil email dari form
    $password = $_POST['password'];        // ambil password dari form

    // Validasi: pastikan email dan password tidak kosong
    if (empty($email) || empty($password)) {
        $error = 'Email dan password wajib diisi!';
    } else {
        // Coba login menggunakan class User
        $user   = new User($pdo);
        $result = $user->login($email, $password);

        if ($result) {
            // Login berhasil - simpan data ke session
            $_SESSION['user_id'] = $result['id'];
            $_SESSION['nama']    = $result['nama'];
            $_SESSION['email']   = $result['email'];
            header('Location: dashboard.php'); // redirect ke dashboard
            exit;
        } else {
            // Login gagal - tampilkan pesan error
            $error = 'Email atau password salah!';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - KasirKita</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container">
    <div class="row justify-content-center mt-5">
        <div class="col-md-4">

            <!-- Header form login -->
            <div class="text-center mb-4">
                <h2 class="fw-bold text-primary">🧾 KasirKita</h2>
                <p class="text-muted">Aplikasi Kasir Restoran</p>
            </div>

            <!-- Card form login -->
            <div class="card shadow-sm">
                <div class="card-body p-4">
                    <h5 class="card-title fw-bold mb-4">Login</h5>

                    <!-- Tampilkan pesan error kalau ada -->
                    <?php if ($error): ?>
                    <div class="alert alert-danger py-2">
                        <?= htmlspecialchars($error) ?>
                    </div>
                    <?php endif; ?>

                    <!-- Form login -->
                    <form action="" method="POST">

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
                                   placeholder="••••••••" required>
                        </div>

                        <!-- Tombol submit -->
                        <button type="submit" class="btn btn-primary w-100">
                            Login
                        </button>

                    </form>

                    <!-- Link ke halaman register -->
                    <div class="text-center mt-3">
                        <small class="text-muted">
                            Belum punya akun?
                            <a href="register.php">Daftar di sini</a>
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
