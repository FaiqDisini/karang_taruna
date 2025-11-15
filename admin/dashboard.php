<?php 
include '../includes/header.php'; 
include '../includes/nav.php';
?>

<div class="container">
    <div class="content">
        <h2>Dashboard Admin</h2>
        
        <div class="info-box">
            <?php
            include '../config/database.php';
            
            // Total anggota
            $query = "SELECT COUNT(*) as total FROM anggota";
            $result = mysqli_query($conn, $query);
            $row = mysqli_fetch_assoc($result);
            $total_anggota = $row['total'];
            
            // Total kegiatan
            $query = "SELECT COUNT(*) as total FROM kegiatan";
            $result = mysqli_query($conn, $query);
            $row = mysqli_fetch_assoc($result);
            $total_kegiatan = $row['total'];
            ?>
            
            <div class="info-box-item">
                <div class="icon" style="color: #3498db;">
                    <i class="fas fa-users"></i>
                </div>
                <h3><?php echo $total_anggota; ?></h3>
                <p>Total Anggota</p>
            </div>
            
            <div class="info-box-item">
                <div class="icon" style="color: #2ecc71;">
                    <i class="fas fa-calendar-alt"></i>
                </div>
                <h3><?php echo $total_kegiatan; ?></h3>
                <p>Total Kegiatan</p>
            </div>
        </div>
        
        <h3 style="margin-top: 30px;">Transaksi Keuangan Terbaru</h3>
        <table class="table">
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Jenis Transaksi</th>
                    <th>Keterangan</th>
                    <th>Jumlah</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $query = "SELECT * FROM keuangan ORDER BY id DESC LIMIT 5";
                $result = mysqli_query($conn, $query);
                
                if (mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_assoc($result)) {
                        echo '<tr>';
                        echo '<td>' . date('d-m-Y', strtotime($row['tanggal'])) . '</td>';
                        echo '<td><span class="badge ' . ($row['jenis_transaksi'] == 'masuk' ? 'badge-success' : 'badge-danger') . '">' . ucfirst($row['jenis_transaksi']) . '</span></td>';
                        echo '<td>' . $row['keterangan'] . '</td>';
                        echo '<td>Rp ' . number_format($row['jumlah'], 0, ',', '.') . '</td>';
                        echo '</tr>';
                    }
                } else {
                    echo '<tr><td colspan="4">Belum ada transaksi.</td></tr>';
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

<?php include '../includes/footer.php'; ?>