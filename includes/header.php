<?php
session_start();
if (!isset($_SESSION['user']) && !strpos($_SERVER['PHP_SELF'], 'login.php') && !strpos($_SERVER['PHP_SELF'], 'register.php') && !strpos($_SERVER['PHP_SELF'], 'index.php') && !strpos($_SERVER['PHP_SELF'], 'struktur.php')) {
    header("Location: /Karang_Taruna/auth/login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Karang Taruna | <?php echo basename($_SERVER['PHP_SELF'], '.php'); ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="/Karang_Taruna/assets/css/style.css">
</head>
<body>
    <header>
        <div class="container">
            <div class="logo">
                <h1>Karang Taruna</h1>
                <p>Desa Banyumanik</p>
            </div>
            <nav>
                <ul>
                    <li><a href="/Karang_Taruna/index.php">Beranda</a></li>
                    <li><a href="/Karang_Taruna/struktur.php">Struktur</a></li>
                    <?php if (isset($_SESSION['user'])): ?>
                        <li><a href="/Karang_Taruna/auth/logout.php">Logout</a></li>
                    <?php else: ?>
                        <li><a href="/Karang_Taruna/auth/login.php">Login</a></li>
                        <li><a href="/Karang_Taruna/auth/register.php">Register</a></li>
                    <?php endif; ?>
                </ul>
            </nav>
        </div>
    </header>