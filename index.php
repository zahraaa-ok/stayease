<?php
if (session_status() !== PHP_SESSION_ACTIVE) session_start();
header('Location: ' . (isset($_SESSION['user']) ? 'pages/dashboard.php' : 'pages/login.php'));
exit;
