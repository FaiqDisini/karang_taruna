<?php 
include '../includes/header.php'; 
include '../includes/nav.php';
include '../config/database.php';
?>

<div class="container">
    <div class="content">
        <h2>Dashboard Anggota</h2>
        
        <h3 style="margin-top: 30px;">Kegiatan Terbaru</h3>
        <table class="table">
            <thead>
                <tr>
                    <th>Nama Kegiatan</th>
                    <th>Tanggal</th>
                    <th>Tempat</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $query = "SELECT * FROM kegiatan ORDER BY id DESC LIMIT 5";
                $result = mysqli_query($conn, $query);
                
                if (mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_assoc($result)) {
                        echo '<tr>';
                        echo '<td>' . $row['nama_kegiatan'] . '</td>';
                        echo '<td>' . date('d-m-Y', strtotime($row['tanggal_mulai'])) . ' s/d ' . date('d-m-Y', strtotime($row['tanggal_selesai'])) . '</td>';
                        echo '<td>' . $row['tempat'] . '</td>';
                        echo '<td>';
                        
                        // Status badge
                        $status_class = '';
                        switch ($row['status']) {
                            case 'terencana':
                                $status_class = 'badge-secondary';
                                break;
                            case 'berlangsung':
                                $status_class = 'badge-primary';
                                break;
                            case 'selesai':
                                $status_class = 'badge-success';
                                break;
                            case 'dibatalkan':
                                $status_class = 'badge-danger';
                                break;
                        }
                        
                        echo '<span class="badge ' . $status_class . '">' . ucfirst($row['status']) . '</span>';
                        echo '</td>';
                        echo '</tr>';
                    }
                } else {
                    echo '<tr><td colspan="4">Belum ada kegiatan.</td></tr>';
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

<?php include '../includes/footer.php'; ?>