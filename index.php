<?php
// Mulai session
session_start();

// Redirect ke dashboard kalau sudah login, kalau belum ke login
if (isset($_SESSION['user_id'])) {
    header('Location: pages/dashboard.php');
} else {
    header('Location: pages/login.php');
}
exit;
