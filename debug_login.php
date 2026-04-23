<?php
// Debug Login
session_start();
include 'koneksi.php';

$test_email = "admin@toko.com";
$test_password = "admin123";

echo "<h2>🔍 Login Debug Test</h2>";
echo "<p><strong>Email:</strong> " . $test_email . "</p>";
echo "<p><strong>Password:</strong> " . $test_password . "</p>";
echo "<hr>";

$query = "SELECT * FROM users WHERE email = '$test_email' AND password = '$test_password'";
echo "<p><strong>Query:</strong> " . $query . "</p><hr>";

$result = mysqli_query($koneksi, $query);

if (!$result) {
    echo "❌ Query Error: " . mysqli_error($koneksi);
} else {
    $count = mysqli_num_rows($result);
    echo "<p><strong>Hasil:</strong> " . $count . " baris ditemukan</p>";
    
    if ($count > 0) {
        $row = mysqli_fetch_assoc($result);
        echo "<p>✅ <strong>Login Berhasil!</strong></p>";
        echo "<p>ID: " . $row['id'] . "</p>";
        echo "<p>Nama: " . $row['nama'] . "</p>";
        echo "<p>Role: " . $row['role'] . "</p>";
        
        // Set session
        $_SESSION['user_id'] = $row['id'];
        $_SESSION['nama'] = $row['nama'];
        $_SESSION['role'] = $row['role'];
        
        if ($row['role'] == 'admin') {
            echo "<p>Redirecting to Admin Dashboard...</p>";
            echo "<p><a href='admin/dashboard.php'>Klik di sini jika tidak redirect</a></p>";
            // header("Location: admin/dashboard.php");
        }
    } else {
        echo "❌ Email atau Password Salah!";
        
        // Debug: cek semua users
        echo "<h3>Users dalam database:</h3>";
        $all_users = mysqli_query($koneksi, "SELECT * FROM users");
        while ($user = mysqli_fetch_assoc($all_users)) {
            echo "Email: " . $user['email'] . " | Password: " . $user['password'] . " | Role: " . $user['role'] . "<br>";
        }
    }
}
?>
