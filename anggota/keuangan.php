<?php 
include '../includes/header.php'; 
include '../includes/nav.php';
?>

<div class="container">
    <div class="content">
        <h2>Manajemen Keuangan</h2>
        
        <?php
        include '../config/database.php';
        
        // Hitung total pemasukan
        $query = "SELECT SUM(jumlah) as total FROM keuangan WHERE jenis_transaksi = 'masuk'";
        $result = mysqli_query($conn, $query);
        $row = mysqli_fetch_assoc($result);
        $total_pemasukan = $row['total'] ? $row['total'] : 0;
        
        // Hitung total pengeluaran
        $query = "SELECT SUM(jumlah) as total FROM keuangan WHERE jenis_transaksi = 'keluar'";
        $result = mysqli_query($conn, $query);
        $row = mysqli_fetch_assoc($result);
        $total_pengeluaran = $row['total'] ? $row['total'] : 0;
        
        // Hitung saldo
        $saldo = $total_pemasukan - $total_pengeluaran;
        
        // Hitung total iuran anggota yang login
        $anggota_id = $_SESSION['anggota']['id'];
        $query = "SELECT SUM(jumlah) as total FROM keuangan WHERE jenis_transaksi = 'masuk' AND anggota_id = $anggota_id";
        $result = mysqli_query($conn, $query);
        $row = mysqli_fetch_assoc($result);
        $total_iuran = $row['total'] ? $row['total'] : 0;
        ?>
        
        <div class="info-box">
            <div class="info-box-item">
                <div class="icon" style="color: #2ecc71;">
                    <i class="fas fa-arrow-up"></i>
                </div>
                <h3>Rp <?php echo number_format($total_pemasukan, 0, ',', '.'); ?></h3>
                <p>Total Pemasukan</p>
            </div>
            
            <div class="info-box-item">
                <div class="icon" style="color: #e74c3c;">
                    <i class="fas fa-arrow-down"></i>
                </div>
                <h3>Rp <?php echo number_format($total_pengeluaran, 0, ',', '.'); ?></h3>
                <p>Total Pengeluaran</p>
            </div>
            
            <div class="info-box-item">
                <div class="icon" style="color: #f39c12;">
                    <i class="fas fa-wallet"></i>
                </div>
                <h3>Rp <?php echo number_format($saldo, 0, ',', '.'); ?></h3>
                <p>Saldo Kas</p>
            </div>

            <div class="info-box-item">
                <div class="icon" style="color: #9b59b6;">
                    <i class="fas fa-hand-holding-usd"></i>
                </div>
                <h3>Rp <?php echo number_format($total_iuran, 0, ',', '.'); ?></h3>
                <p>Total Iuran Saya</p>
            </div>
        </div>
        
        <?php
        if (isset($_POST['tambah'])) {
            include '../config/database.php';
            
            $tanggal = $_POST['tanggal'];
            $keterangan = $_POST['keterangan'];
            $jumlah = $_POST['jumlah'];
            $anggota_id = $_SESSION['anggota']['id'];
            
            $query = "INSERT INTO keuangan (tanggal, jenis_transaksi, keterangan, jumlah, anggota_id) 
                      VALUES ('$tanggal', 'masuk', '$keterangan', '$jumlah', $anggota_id)";
            
            if (mysqli_query($conn, $query)) {
                echo '<div class="alert alert-success">Iuran berhasil ditambahkan!</div>';
            } else {
                echo '<div class="alert alert-danger">Error: ' . mysqli_error($conn) . '</div>';
            }
        }
        ?>
        
        <div class="card">
            <h3>Tambah Iuran</h3>
            <form action="" method="POST">
                <div class="form-group">
                    <label for="tanggal">Tanggal</label>
                    <input type="date" name="tanggal" id="tanggal" required>
                </div>
                
                <div class="form-group">
                    <label for="keterangan">Keterangan</label>
                    <input type="text" name="keterangan" id="keterangan" required>
                </div>
                
                <div class="form-group">
                    <label for="jumlah">Jumlah (Rp)</label>
                    <input type="number" name="jumlah" id="jumlah" required>
                </div>
                
                <div class="form-group">
                    <button type="submit" name="tambah" class="btn">Tambah</button>
                </div>
            </form>
        </div>
        
        <h3>Riwayat Iuran Saya</h3>
        <table class="table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Tanggal</th>
                    <th>Keterangan</th>
                    <th>Jumlah</th>
                </tr>
            </thead>
            <tbody>
                <?php
                include '../config/database.php';
                
                $anggota_id = $_SESSION['anggota']['id'];
                $query = "SELECT * FROM keuangan WHERE jenis_transaksi = 'masuk' AND anggota_id = $anggota_id ORDER BY id DESC";
                $result = mysqli_query($conn, $query);
                
                $no = 1;
                
                if (mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_assoc($result)) {
                        echo '<tr>';
                        echo '<td>' . $no++ . '</td>';
                        echo '<td>' . date('d-m-Y', strtotime($row['tanggal'])) . '</td>';
                        echo '<td>' . $row['keterangan'] . '</td>';
                        echo '<td>Rp ' . number_format($row['jumlah'], 0, ',', '.') . '</td>';
                        echo '</tr>';
                    }
                } else {
                    echo '<tr><td colspan="4">Belum ada riwayat iuran.</td></tr>';
                }
                ?>
            </tbody>
        </table>
        
        <h3>Daftar Transaksi Keuangan</h3>
        <table class="table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Tanggal</th>
                    <th>Jenis</th>
                    <th>Keterangan</th>
                    <th>Jumlah</th>
                    <th>Kegiatan</th>
                </tr>
            </thead>
            <tbody>
                <?php
                include '../config/database.php';
                
                $query = "SELECT k.*, kt.nama_kegiatan 
                          FROM keuangan k 
                          LEFT JOIN kegiatan kt ON k.kegiatan_id = kt.id 
                          ORDER BY k.id DESC";
                $result = mysqli_query($conn, $query);
                
                $no = 1;
                
                if (mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_assoc($result)) {
                        echo '<tr>';
                        echo '<td>' . $no++ . '</td>';
                        echo '<td>' . date('d-m-Y', strtotime($row['tanggal'])) . '</td>';
                        echo '<td><span class="badge ' . ($row['jenis_transaksi'] == 'masuk' ? 'badge-success' : 'badge-danger') . '">' . ucfirst($row['jenis_transaksi']) . '</span></td>';
                        echo '<td>' . $row['keterangan'] . '</td>';
                        echo '<td>Rp ' . number_format($row['jumlah'], 0, ',', '.') . '</td>';
                        echo '<td>' . ($row['nama_kegiatan'] ? $row['nama_kegiatan'] : '-') . '</td>';
                        echo '</tr>';
                    }
                } else {
                    echo '<tr><td colspan="6">Belum ada transaksi.</td></tr>';
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

<?php include '../includes/footer.php'; ?>