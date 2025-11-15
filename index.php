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
    <title>Karang Taruna | Beranda</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="/Karang_Taruna/assets/css/style.css">
</head>
<body>
    <!-- Header -->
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

    <!-- Dashboard Nav (hanya muncul jika sudah login) -->
    <?php if (isset($_SESSION['user'])): ?>
    <div class="dashboard-nav">
        <div class="container">
            <ul>
                <?php if ($_SESSION['user']['role'] == 'admin'): ?>
                    <li><a href="/Karang_Taruna/admin/dashboard.php">Dashboard</a></li>
                    <li><a href="/Karang_Taruna/admin/keuangan.php">Keuangan</a></li>
                    <li><a href="/Karang_Taruna/admin/laporan_kegiatan.php">Laporan Kegiatan</a></li>
                    <li><a href="/Karang_Taruna/admin/anggota.php">Anggota</a></li>
                <?php else: ?>
                    <li><a href="/Karang_Taruna/anggota/dashboard.php">Dashboard</a></li>
                    <li><a href="/Karang_Taruna/anggota/keuangan.php">Keuangan</a></li>
                    <li><a href="/Karang_Taruna/anggota/laporan_kegiatan.php">Laporan Kegiatan</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
    <?php endif; ?>

    <!-- Main Content -->
    <div class="container">
        <div class="content">
            <h2>Visi & Misi Karang Taruna</h2>
            <div class="vision-mission">
                <h3>Visi</h3>
                <p>Terwujudnya pemuda yang berkarakter, berprestasi, dan berkontribusi dalam pembangunan desa.</p>
                
                <h3>Misi</h3>
                <ul>
                    <li>Meningkatkan kapasitas dan kualitas sumber daya pemuda melalui berbagai pelatihan.</li>
                    <li>Mengembangkan kegiatan kewirausahaan pemuda untuk kemandirian ekonomi.</li>
                    <li>Menumbuhkan rasa kepedulian sosial dan cinta tanah air di kalangan pemuda.</li>
                    <li>Menjalin kerjasama dengan berbagai pihak untuk mendukung program pemuda.</li>
                </ul>
            </div>
        </div>

        <div class="content">
            <h2>Kegiatan Terbaru</h2>
            <div class="activity-grid">
                <?php
                include 'config/database.php';
                
                $query = "SELECT * FROM kegiatan ORDER BY id DESC LIMIT 6";
                $result = mysqli_query($conn, $query);
                
                if (mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_assoc($result)) {
                        echo '<div class="activity-card">';
                        echo '<img src="/Karang_Taruna/assets/images/activity-' . $row['id'] . '.jpg" alt="' . $row['nama_kegiatan'] . '">';
                        echo '<div class="activity-card-content">';
                        echo '<h3>' . $row['nama_kegiatan'] . '</h3>';
                        echo '<p>' . substr($row['deskripsi'], 0, 100) . '...</p>';
                        echo '<a href="#" class="btn">Selengkapnya</a>';
                        echo '</div>';
                        echo '</div>';
                    }
                } else {
                    echo '<p>Belum ada kegiatan.</p>';
                }
                ?>
            </div>
        </div>

        <div class="content">
            <h2>Hubungi Kami</h2>
            <div class="contact-info">
                <p><i class="fas fa-map-marker-alt"></i> Jalan Karangrejo Raya No.64, Banyumanik, Semarang</p>
                <p><i class="fas fa-phone"></i> +62 812-3456-7890</p>
                <p><i class="fas fa-envelope"></i> karangtaruna@banyumanik.desa.id</p>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer>
        <div class="container">
            <p>&copy; <?php echo date('Y'); ?> Karang Taruna Desa Banyumanik. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>