<?php include '../includes/header.php'; ?>

<div class="container">
    <div class="content" style="max-width: 500px; margin: 40px auto;">
        <h2>Register</h2>
        
        <?php
        if (isset($_POST['register'])) {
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
            $jabatan = $_POST['jabatan'];
            
            // Check if username already exists
            $query = "SELECT * FROM users WHERE username = '$username'";
            $result = mysqli_query($conn, $query);
            
            if (mysqli_num_rows($result) > 0) {
                echo '<div class="alert alert-danger">Username sudah digunakan!</div>';
            } else {
                // Insert user
                $query = "INSERT INTO users (username, password, role, jabatan) VALUES ('$username', '$password', 'anggota', '$jabatan')";
                mysqli_query($conn, $query);
                
                $user_id = mysqli_insert_id($conn);
                
                // Insert anggota
                $query = "INSERT INTO anggota (user_id, nik, nama, tempat_lahir, tanggal_lahir, jenis_kelamin, alamat, nomor_hp) 
                          VALUES ($user_id, '$nik', '$nama', '$tempat_lahir', '$tanggal_lahir', '$jenis_kelamin', '$alamat', '$nomor_hp')";
                mysqli_query($conn, $query);
                
                echo '<div class="alert alert-success">Pendaftaran berhasil! Silakan <a href="login.php">login</a>.</div>';
            }
        }
        ?>
        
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
                <label for="jabatan">Jabatan</label>
                <select name="jabatan" id="jabatan" required>
                    <option value="">-- Pilih Jabatan --</option>
                    <?php
                    include '../config/database.php';
                    
                    $query = "SELECT * FROM jabatan";
                    $result = mysqli_query($conn, $query);
                    
                    while ($row = mysqli_fetch_assoc($result)) {
                        echo '<option value="' . $row['nama_jabatan'] . '">' . $row['nama_jabatan'] . '</option>';
                    }
                    ?>
                </select>
            </div>
            
            <div class="form-group">
                <button type="submit" name="register" class="btn">Register</button>
            </div>
        </form>
        
        <p>Sudah punya akun? <a href="login.php">Login di sini</a></p>
    </div>
</div>

<?php include '../includes/footer.php'; ?>