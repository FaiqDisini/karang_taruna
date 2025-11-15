<?php
 $host = "localhost";
 $user = "root";
 $pass = "";
 $dbname = "karang_taruna";

 $conn = mysqli_connect($host, $user, $pass, $dbname);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>