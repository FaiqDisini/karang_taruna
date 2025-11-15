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