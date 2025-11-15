<?php include '../includes/header.php'; ?>

<div class="container">
    <div class="content" style="max-width: 500px; margin: 40px auto;">
        <h2>Login</h2>
        
        <?php
        if (isset($_POST['login'])) {
            include '../config/database.php';
            
            $username = $_POST['username'];
            $password = $_POST['password'];
            
            // Perbaikan: Ubah dari 'user' menjadi 'users'
            $query = "SELECT * FROM users WHERE username = '$username'";
            $result = mysqli_query($conn, $query);
            
            if (mysqli_num_rows($result) == 1) {
                $user = mysqli_fetch_assoc($result);
                
                if (password_verify($password, $user['password'])) {
                    $_SESSION['user'] = $user;
                    
                    // Get anggota data if exists
                    $query = "SELECT * FROM anggota WHERE user_id = " . $user['id'];
                    $result = mysqli_query($conn, $query);
                    
                    if (mysqli_num_rows($result) == 1) {
                        $_SESSION['anggota'] = mysqli_fetch_assoc($result);
                    }
                    
                    if ($user['role'] == 'admin') {
                        header("Location: ../admin/dashboard.php");
                    } else {
                        header("Location: ../anggota/dashboard.php");
                    }
                } else {
                    echo '<div class="alert alert-danger">Password salah!</div>';
                }
            } else {
                echo '<div class="alert alert-danger">Username tidak ditemukan!</div>';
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
                <button type="submit" name="login" class="btn">Login</button>
            </div>
        </form>
        
        <p>Belum punya akun? <a href="register.php">Daftar di sini</a></p>
    </div>
</div>