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
        </div>

        <?php
        if (isset($_POST['tambah'])) {
            include '../config/database.php';
            
            $tanggal = $_POST['tanggal'];
            $jenis_transaksi = $_POST['jenis_transaksi'];
            $keterangan = $_POST['keterangan'];
            $jumlah = $_POST['jumlah'];
            $kegiatan_id = $_POST['kegiatan_id'] ? $_POST['kegiatan_id'] : 'NULL';
            $anggota_id = $_POST['anggota_id'] ? $_POST['anggota_id'] : 'NULL';
            
            $query = "INSERT INTO keuangan (tanggal, jenis_transaksi, keterangan, jumlah, kegiatan_id, anggota_id) 
                      VALUES ('$tanggal', '$jenis_transaksi', '$keterangan', '$jumlah', $kegiatan_id, $anggota_id)";
            
            if (mysqli_query($conn, $query)) {
                echo '<div class="alert alert-success">Data keuangan berhasil ditambahkan!</div>';
            } else {
                echo '<div class="alert alert-danger">Error: ' . mysqli_error($conn) . '</div>';
            }
        }
        
        if (isset($_GET['hapus'])) {
            include '../config/database.php';
            
            $id = $_GET['hapus'];
            
            $query = "DELETE FROM keuangan WHERE id = $id";
            
            if (mysqli_query($conn, $query)) {
                echo '<div class="alert alert-success">Data keuangan berhasil dihapus!</div>';
            } else {
                echo '<div class="alert alert-danger">Error: ' . mysqli_error($conn) . '</div>';
            }
        }
        ?>
        
        <div class="card">
            <h3>Tambah Transaksi</h3>
            <form action="" method="POST">
                <div class="form-group">
                    <label for="tanggal">Tanggal</label>
                    <input type="date" name="tanggal" id="tanggal" required>
                </div>
                
                <div class="form-group">
                    <label for="jenis_transaksi">Jenis Transaksi</label>
                    <select name="jenis_transaksi" id="jenis_transaksi" required>
                        <option value="">Pilih</option>
                        <option value="masuk">Pemasukan</option>
                        <option value="keluar">Pengeluaran</option>
                    </select>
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
                    <label for="kegiatan_id">Kegiatan (Opsional)</label>
                    <select name="kegiatan_id" id="kegiatan_id">
                        <option value="">-- Pilih Kegiatan --</option>
                        <?php
                        include '../config/database.php';
                        
                        $query = "SELECT * FROM kegiatan";
                        $result = mysqli_query($conn, $query);
                        
                        while ($row = mysqli_fetch_assoc($result)) {
                            echo '<option value="' . $row['id'] . '">' . $row['nama_kegiatan'] . '</option>';
                        }
                        ?>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="anggota_id">Anggota (Opsional)</label>
                    <select name="anggota_id" id="anggota_id">
                        <option value="">-- Pilih Anggota --</option>
                        <?php
                        include '../config/database.php';
                        
                        $query = "SELECT a.id, a.nama FROM anggota a";
                        $result = mysqli_query($conn, $query);
                        
                        while ($row = mysqli_fetch_assoc($result)) {
                            echo '<option value="' . $row['id'] . '">' . $row['nama'] . '</option>';
                        }
                        ?>
                    </select>
                </div>
                
                <div class="form-group">
                    <button type="submit" name="tambah" class="btn">Tambah</button>
                </div>
            </form>
        </div>
        
        <h3>Daftar Transaksi</h3>
        <table class="table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Tanggal</th>
                    <th>Jenis</th>
                    <th>Keterangan</th>
                    <th>Jumlah</th>
                    <th>Kegiatan</th>
                    <th>Anggota</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                include '../config/database.php';
                
                $query = "SELECT k.*, kt.nama_kegiatan, a.nama as nama_anggota 
                          FROM keuangan k 
                          LEFT JOIN kegiatan kt ON k.kegiatan_id = kt.id 
                          LEFT JOIN anggota a ON k.anggota_id = a.id 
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
                        echo '<td>' . ($row['nama_anggota'] ? $row['nama_anggota'] : '-') . '</td>';
                        echo '<td><a href="?hapus=' . $row['id'] . '" class="btn btn-danger" onclick="return confirm(\'Yakin ingin menghapus data ini?\')">Hapus</a></td>';
                        echo '</tr>';
                    }
                } else {
                    echo '<tr><td colspan="8">Belum ada transaksi.</td></tr>';
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

<?php include '../includes/footer.php'; ?>