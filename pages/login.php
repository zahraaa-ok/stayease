<?php
if (session_status() !== PHP_SESSION_ACTIVE) session_start();
if (isset($_SESSION['user'])) { header('Location: dashboard.php'); exit; }
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? ''); $password = $_POST['password'] ?? '';
    // Akun demo untuk tugas. Ganti dengan tabel akun dan password_hash jika autentikasi database diterapkan.
    if ($email === 'admin@stayease.com' && $password === 'admin123') {
        session_regenerate_id(true); $_SESSION['user'] = 'Administrator';
        header('Location: dashboard.php'); exit;
    }
    $error = 'Email atau password salah!';
}
?>
<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Login - StayEase</title><link rel="stylesheet" href="../assets/css/style.css"></head><body class="login-body"><div class="login-container"><h1>StayEase</h1><p>Sistem Reservasi Hotel</p><?php if ($error !== ''): ?><p class="error"><?= htmlspecialchars($error) ?></p><?php endif; ?><form method="POST"><label for="email">Email</label><input type="email" id="email" name="email" placeholder="Masukkan email" required><label for="password">Password</label><input type="password" id="password" name="password" placeholder="Masukkan password" required><button type="submit">Login</button></form><small>StayEase Hotel Management System</small></div></body></html>
