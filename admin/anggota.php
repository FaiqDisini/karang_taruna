<?php 
include '../includes/header.php'; 
include '../includes/nav.php';
?>

<div class="container">
    <div class="content">
        <h2>Manajemen Anggota</h2>
        
        <?php
        if (isset($_POST['tambah'])) {
            include '../config/database.php';
            
            $username = $_POST['username'];
            $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
            $nik = $_POST['nik'];
            $nama = $_POST['nama'];
            $tempat_lahir = $_POST['tempat_lahir'];
            $tanggal_lahir = $_POST['tanggal_lahir'];
            $jenis_kelamin = $_POST['jenis_kelamin'];
            $alamat = $_POST['alamat'];
            $nomor_hp = $_POST['nomor_hp'];
            $id_jabatan = $_POST['id_jabatan'];
            
            // Tentukan role berdasarkan jabatan yang dipilih
            $role = 'anggota'; // Default role
            if ($id_jabatan == 1) { // Ketua
                $role = 'admin';
            }
            
            // Check if username already exists
            $query = "SELECT * FROM users WHERE username = '$username'";
            $result = mysqli_query($conn, $query);
            
            if (mysqli_num_rows($result) > 0) {
                echo '<div class="alert alert-danger">Username sudah digunakan!</div>';
            } else {
                // Insert user
                $query = "INSERT INTO users (username, password, role) VALUES ('$username', '$password', '$role')";
                mysqli_query($conn, $query);
                
                $user_id = mysqli_insert_id($conn);
                
                // Insert anggota
                $query = "INSERT INTO anggota (user_id, nik, nama, tempat_lahir, tanggal_lahir, jenis_kelamin, alamat, nomor_hp, jabatan_id, id_jabatan) 
                          VALUES ($user_id, '$nik', '$nama', '$tempat_lahir', '$tanggal_lahir', '$jenis_kelamin', '$alamat', '$nomor_hp', $id_jabatan, $id_jabatan)";
                mysqli_query($conn, $query);
                
                echo '<div class="alert alert-success">Anggota berhasil ditambahkan!</div>';
            }
        }
        
        if (isset($_POST['update'])) {
            include '../config/database.php';
            
            $id = $_POST['id'];
            $nik = $_POST['nik'];
            $nama = $_POST['nama'];
            $tempat_lahir = $_POST['tempat_lahir'];
            $tanggal_lahir = $_POST['tanggal_lahir'];
            $jenis_kelamin = $_POST['jenis_kelamin'];
            $alamat = $_POST['alamat'];
            $nomor_hp = $_POST['nomor_hp'];
            $jabatan = $_POST['jabatan'];
            
            // Get user_id dari anggota
            $query = "SELECT user_id FROM anggota WHERE id = $id";
            $result = mysqli_query($conn, $query);
            $row = mysqli_fetch_assoc($result);
            $user_id = $row['user_id'];
            
            // Update jabatan di tabel users
            $query = "UPDATE users SET jabatan = '$jabatan' WHERE id = $user_id";
            mysqli_query($conn, $query);
            
            // Update data anggota
            $query = "UPDATE anggota SET 
                      nik = '$nik', 
                      nama = '$nama', 
                      tempat_lahir = '$tempat_lahir', 
                      tanggal_lahir = '$tanggal_lahir', 
                      jenis_kelamin = '$jenis_kelamin', 
                      alamat = '$alamat', 
                      nomor_hp = '$nomor_hp' 
                      WHERE id = $id";
            
            if (mysqli_query($conn, $query)) {
                echo '<div class="alert alert-success">Data anggota berhasil diperbarui!</div>';
            } else {
                echo '<div class="alert alert-danger">Error: ' . mysqli_error($conn) . '</div>';
            }
        }
        
        if (isset($_GET['hapus'])) {
            include '../config/database.php';
            
            $id = $_GET['hapus'];
            
            // Get user_id
            $query = "SELECT user_id FROM anggota WHERE id = $id";
            $result = mysqli_query($conn, $query);
            $row = mysqli_fetch_assoc($result);
            $user_id = $row['user_id'];
            
            // Delete anggota
            $query = "DELETE FROM anggota WHERE id = $id";
            mysqli_query($conn, $query);
            
            // Delete user
            $query = "DELETE FROM users WHERE id = $user_id";
            mysqli_query($conn, $query);
            
            echo '<div class="alert alert-success">Anggota berhasil dihapus!</div>';
        }
        ?>
        
        <div class="card">
            <h3>Tambah Anggota</h3>
            <form action="" method="POST">
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" name="username" id="username" required>
                </div>
                
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" name="password" id="password" required>
                </div>
                
                <div class="form-group">
                    <label for="nik">NIK</label>
                    <input type="text" name="nik" id="nik" required>
                </div>
                
                <div class="form-group">
                    <label for="nama">Nama Lengkap</label>
                    <input type="text" name="nama" id="nama" required>
                </div>
                
                <div class="form-group">
                    <label for="tempat_lahir">Tempat Lahir</label>
                    <input type="text" name="tempat_lahir" id="tempat_lahir" required>
                </div>
                
                <div class="form-group">
                    <label for="tanggal_lahir">Tanggal Lahir</label>
                    <input type="date" name="tanggal_lahir" id="tanggal_lahir" required>
                </div>
                
                <div class="form-group">
                    <label for="jenis_kelamin">Jenis Kelamin</label>
                    <select name="jenis_kelamin" id="jenis_kelamin" required>
                        <option value="">Pilih</option>
                        <option value="L">Laki-laki</option>
                        <option value="P">Perempuan</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="alamat">Alamat</label>
                    <textarea name="alamat" id="alamat" required></textarea>
                </div>
                
                <div class="form-group">
                    <label for="nomor_hp">Nomor HP</label>
                    <input type="text" name="nomor_hp" id="nomor_hp" required>
                </div>
                
                <div class="form-group">
                    <label for="id_jabatan">Jabatan</label>
                    <select name="id_jabatan" id="id_jabatan" required>
                        <?php
                        include '../config/database.php';
                        
                        $query = "SELECT * FROM jabatan";
                        $result = mysqli_query($conn, $query);
                        
                        while ($row = mysqli_fetch_assoc($result)) {
                            echo '<option value="' . $row['id'] . '">' . $row['nama_jabatan'] . '</option>';
                        }
                        ?>
                    </select>
                </div>
                
                <div class="form-group">
                    <button type="submit" name="tambah" class="btn">Tambah</button>
                </div>
            </form>
        </div>
        
        <h3>Daftar Anggota</h3>
        <table class="table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>NIK</th>
                    <th>Nama</th>
                    <th>Jenis Kelamin</th>
                    <th>Alamat</th>
                    <th>Nomor HP</th>
                    <th>Jabatan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                include '../config/database.php';
                
                $query = "SELECT a.id, a.nik, a.nama, a.jenis_kelamin, a.alamat, a.nomor_hp, u.jabatan 
                          FROM anggota a 
                          JOIN users u ON a.user_id = u.id 
                          ORDER BY FIELD(u.jabatan, 'Ketua', 'Sekretaris', 'Bendahara', 'Anggota'), a.nama ASC";
                $result = mysqli_query($conn, $query);
                
                $no = 1;
                
                if (mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_assoc($result)) {
                        echo '<tr>';
                        echo '<td>' . $no++ . '</td>';
                        echo '<td>' . $row['nik'] . '</td>';
                        echo '<td>' . $row['nama'] . '</td>';
                        echo '<td>' . ($row['jenis_kelamin'] == 'L' ? 'Laki-laki' : 'Perempuan') . '</td>';
                        echo '<td>' . $row['alamat'] . '</td>';
                        echo '<td>' . $row['nomor_hp'] . '</td>';
                        echo '<td>' . $row['jabatan'] . '</td>';
                        echo '<td>';
                        echo '<a href="?edit=' . $row['id'] . '" class="btn" style="padding: 5px 10px; margin-right: 5px;">Edit</a>';
                        echo '<a href="?hapus=' . $row['id'] . '" class="btn btn-danger" style="padding: 5px 10px;" onclick="return confirm(\'Yakin ingin menghapus anggota ini?\')">Hapus</a>';
                        echo '</td>';
                        echo '</tr>';
                    }
                } else {
                    echo '<tr><td colspan="8">Belum ada data anggota.</td></tr>';
                }
                ?>
            </tbody>
        </table>
        
        <?php
        if (isset($_GET['edit'])) {
            include '../config/database.php';
            
            $id = $_GET['edit'];
            
            $query = "SELECT * FROM anggota WHERE id = $id";
            $result = mysqli_query($conn, $query);
            $row = mysqli_fetch_assoc($result);
            ?>
            
            <div class="card">
                <h3>Edit Anggota</h3>
                <form action="" method="POST">
                    <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                    
                    <div class="form-group">
                        <label for="nik">NIK</label>
                        <input type="text" name="nik" id="nik" value="<?php echo $row['nik']; ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="nama">Nama Lengkap</label>
                        <input type="text" name="nama" id="nama" value="<?php echo $row['nama']; ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="tempat_lahir">Tempat Lahir</label>
                        <input type="text" name="tempat_lahir" id="tempat_lahir" value="<?php echo $row['tempat_lahir']; ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="tanggal_lahir">Tanggal Lahir</label>
                        <input type="date" name="tanggal_lahir" id="tanggal_lahir" value="<?php echo $row['tanggal_lahir']; ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="jenis_kelamin">Jenis Kelamin</label>
                        <select name="jenis_kelamin" id="jenis_kelamin" required>
                            <option value="L" <?php echo ($row['jenis_kelamin'] == 'L' ? 'selected' : ''); ?>>Laki-laki</option>
                            <option value="P" <?php echo ($row['jenis_kelamin'] == 'P' ? 'selected' : ''); ?>>Perempuan</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="alamat">Alamat</label>
                        <textarea name="alamat" id="alamat" required><?php echo $row['alamat']; ?></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label for="nomor_hp">Nomor HP</label>
                        <input type="text" name="nomor_hp" id="nomor_hp" value="<?php echo $row['nomor_hp']; ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="id_jabatan">Jabatan</label>
                        <select name="id_jabatan" id="id_jabatan" required>
                            <?php
                            include '../config/database.php';
                            
                            $query = "SELECT * FROM jabatan";
                            $result = mysqli_query($conn, $query);
                            
                            while ($jabatan = mysqli_fetch_assoc($result)) {
                                echo '<option value="' . $jabatan['id'] . '" ' . ($row['id_jabatan'] == $jabatan['id'] ? 'selected' : '') . '>' . $jabatan['nama_jabatan'] . '</option>';
                            }
                            ?>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <button type="submit" name="update" class="btn">Update</button>
                        <a href="anggota.php" class="btn btn-danger" style="margin-left: 10px;">Batal</a>
                    </div>
                </form>
            </div>
            <?php
        }
        ?>
    </div>
</div>

<?php include '../includes/footer.php'; ?>