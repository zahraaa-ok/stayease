
<?php

// Memulai session jika belum aktif
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

// Jika pengguna sudah login, arahkan ke dashboard
if (isset($_SESSION['user'])) {
    header('Location: dashboard.php');
    exit;
}

// Menyiapkan variabel pesan kesalahan
$error = '';

// Memeriksa apakah form dikirim menggunakan POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Mengambil data email dan password
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    // Memeriksa akun demo
    // Untuk tugas, autentikasi masih menggunakan akun yang ditentukan langsung.
    if ($email === 'admin@stayease.com' && $password === 'admin123') {

        // Memperbarui ID session
        session_regenerate_id(true);

        // Menyimpan status login pengguna
        $_SESSION['user'] = 'Administrator';

        // Mengarahkan pengguna ke dashboard
        header('Location: dashboard.php');
        exit;

    } else {

        // Menampilkan pesan jika login gagal
        $error = 'Email atau password salah!';

    }
}

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login - StayEase</title>

    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body class="login-body">

    <!-- Container Login -->
    <div class="login-container">

        <h1>StayEase</h1>

        <p>Sistem Reservasi Hotel</p>

        <!-- Menampilkan Pesan Kesalahan -->
        <?php if ($error !== ''): ?>

            <p class="error">
                <?= htmlspecialchars($error) ?>
            </p>

        <?php endif; ?>

        <!-- Form Login -->
        <form method="POST">

            <label for="email">Email</label>

            <input
                type="email"
                id="email"
                name="email"
                placeholder="Masukkan email"
                required
            >

            <label for="password">Password</label>

            <input
                type="password"
                id="password"
                name="password"
                placeholder="Masukkan password"
                required
            >

            <button type="submit">Login</button>

        </form>

        <small>StayEase Hotel Management System</small>

    </div>

</body>
</html>
