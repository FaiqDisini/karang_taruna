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
    <title>Karang Taruna | Struktur Organisasi</title>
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
            <h2>Struktur Organisasi Karang Taruna</h2>
            
            <?php
            include 'config/database.php';
            
            $query = "SELECT a.id, a.nik, a.nama, a.tempat_lahir, a.tanggal_lahir, a.jenis_kelamin, a.alamat, a.nomor_hp, u.jabatan 
                      FROM anggota a 
                      JOIN users u ON a.user_id = u.id 
                      ORDER BY FIELD(u.jabatan, 'Ketua', 'Sekretaris', 'Bendahara', 'Anggota'), a.nama ASC";
            $result = mysqli_query($conn, $query);
            
            if (mysqli_num_rows($result) > 0) {
                echo '<div class="structure-container">';
                
                // Group by jabatan
                $jabatan = '';
                while ($row = mysqli_fetch_assoc($result)) {
                    if ($row['jabatan'] != $jabatan) {
                        if ($jabatan != '') {
                            echo '</div>'; // Close previous jabatan div
                        }
                        $jabatan = $row['jabatan'];
                        echo '<div class="jabatan-group">';
                        echo '<h3>' . $jabatan . '</h3>';
                    }
                    
                    echo '<div class="anggota-item">';
                    echo '<h4>' . $row['nama'] . '</h4>';
                    echo '<p>NIK: ' . $row['nik'] . '</p>';
                    echo '<p>Tempat/Tanggal Lahir: ' . $row['tempat_lahir'] . ', ' . date('d-m-Y', strtotime($row['tanggal_lahir'])) . '</p>';
                    echo '<p>Jenis Kelamin: ' . ($row['jenis_kelamin'] == 'L' ? 'Laki-laki' : 'Perempuan') . '</p>';
                    echo '<p>Alamat: ' . $row['alamat'] . '</p>';
                    echo '<p>Nomor HP: ' . $row['nomor_hp'] . '</p>';
                    echo '</div>';
                }
                
                echo '</div>'; // Close last jabatan div
                echo '</div>'; // Close structure-container
            } else {
                echo '<p>Belum ada data anggota.</p>';
            }
            ?>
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