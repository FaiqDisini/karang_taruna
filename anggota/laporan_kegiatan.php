<?php 
include '../includes/header.php'; 
include '../includes/nav.php';
?>

<div class="container">
    <div class="content">
        <h2>Laporan Kegiatan</h2>
        
        <?php
        if (isset($_POST['update_status'])) {
            include '../config/database.php';
            
            $id = $_POST['id'];
            $status = $_POST['status'];
            
            $query = "UPDATE kegiatan SET status = '$status' WHERE id = $id";
            
            if (mysqli_query($conn, $query)) {
                echo '<div class="alert alert-success">Status kegiatan berhasil diperbarui!</div>';
            } else {
                echo '<div class="alert alert-danger">Error: ' . mysqli_error($conn) . '</div>';
            }
        }
        ?>
        
        <h3>Daftar Kegiatan</h3>
        <table class="table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Kegiatan</th>
                    <th>Tanggal</th>
                    <th>Tempat</th>
                    <th>Deskripsi</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                include '../config/database.php';
                
                $query = "SELECT * FROM kegiatan ORDER BY id DESC";
                $result = mysqli_query($conn, $query);
                
                $no = 1;
                
                if (mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_assoc($result)) {
                        echo '<tr>';
                        echo '<td>' . $no++ . '</td>';
                        echo '<td>' . $row['nama_kegiatan'] . '</td>';
                        echo '<td>' . date('d-m-Y', strtotime($row['tanggal_mulai'])) . ' s/d ' . date('d-m-Y', strtotime($row['tanggal_selesai'])) . '</td>';
                        echo '<td>' . $row['tempat'] . '</td>';
                        echo '<td>' . substr($row['deskripsi'], 0, 50) . '...</td>';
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
                        echo '<td>';
                        
                        // Form update status
                        echo '<form action="" method="POST" style="display: inline-block;">';
                        echo '<input type="hidden" name="id" value="' . $row['id'] . '">';
                        echo '<select name="status" class="form-control" style="width: auto; display: inline-block; margin-right: 5px;">';
                        echo '<option value="terencana" ' . ($row['status'] == 'terencana' ? 'selected' : '') . '>Terencana</option>';
                        echo '<option value="berlangsung" ' . ($row['status'] == 'berlangsung' ? 'selected' : '') . '>Berlangsung</option>';
                        echo '<option value="selesai" ' . ($row['status'] == 'selesai' ? 'selected' : '') . '>Selesai</option>';
                        echo '<option value="dibatalkan" ' . ($row['status'] == 'dibatalkan' ? 'selected' : '') . '>Dibatalkan</option>';
                        echo '</select>';
                        echo '<button type="submit" name="update_status" class="btn" style="padding: 5px 10px;">Update</button>';
                        echo '</form>';
                        
                        echo '</td>';
                        echo '</tr>';
                    }
                } else {
                    echo '<tr><td colspan="7">Belum ada kegiatan.</td></tr>';
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

<?php include '../includes/footer.php'; ?>