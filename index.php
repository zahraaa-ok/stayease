
<?php
session_start();

// Jika sudah login, masuk ke dashboard
if (isset($_SESSION['user'])) {
    header("Location: pages/dashboard.php");
    exit;
}

// Jika belum login, masuk ke halaman login
header("Location: pages/login.php");
exit;
?>
