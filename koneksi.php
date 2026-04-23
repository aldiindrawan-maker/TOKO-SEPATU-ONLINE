<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "toko_sepatu";

// Koneksi ke server MySQL terlebih dahulu
$koneksi_temp = mysqli_connect($host, $user, $pass);

if (!$koneksi_temp) {
    die("Koneksi Gagal: " . mysqli_connect_error());
}

// Cek apakah database sudah ada
$db_check = mysqli_query($koneksi_temp, "SELECT SCHEMA_NAME FROM INFORMATION_SCHEMA.SCHEMATA WHERE SCHEMA_NAME = '$db'");

if (mysqli_num_rows($db_check) == 0) {
    // Database tidak ada, redirect ke setup
    echo "<div style='text-align: center; margin-top: 50px;'>";
    echo "<h2>Database belum dikonfigurasi</h2>";
    echo "<p>Silakan jalankan <a href='setup.php'><strong>setup.php</strong></a> terlebih dahulu untuk membuat database.</p>";
    echo "</div>";
    exit;
}

mysqli_close($koneksi_temp);

// Koneksi ke database
$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("Koneksi Gagal: " . mysqli_connect_error());
}

mysqli_set_charset($koneksi, "utf8");
?>