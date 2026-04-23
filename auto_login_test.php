<?php
// Automated Test Login
session_start();
include 'koneksi.php';

// Simulate login form submission
$_POST['email'] = "admin@toko.com";
$_POST['password'] = "admin123";
$_POST['login'] = true;

if(isset($_POST['login'])){
    $email = $_POST['email'];
    $password = $_POST['password'];

    $query = "SELECT * FROM users WHERE email = '$email' AND password = '$password'";
    $result = mysqli_query($koneksi, $query);

    if(mysqli_num_rows($result) > 0){
        $row = mysqli_fetch_assoc($result);
        $_SESSION['user_id'] = $row['id'];
        $_SESSION['nama'] = $row['nama'];
        $_SESSION['role'] = $row['role'];
        
        echo "✅ LOGIN SUCCESSFUL!<br>";
        echo "Session User ID: " . $_SESSION['user_id'] . "<br>";
        echo "Session Nama: " . $_SESSION['nama'] . "<br>";
        echo "Session Role: " . $_SESSION['role'] . "<br><br>";
        
        // Check admin access
        if($_SESSION['role'] == 'admin'){
            echo "🔑 Admin Role Detected - Redirecting to Admin Dashboard<br>";
            echo "<a href='admin/dashboard.php'>Click here to go to Admin Dashboard</a>";
        } else {
            echo "👤 Customer Role - Redirecting to Customer Dashboard<br>";
            echo "<a href='customer/dashboard.php'>Click here to go to Customer Dashboard</a>";
        }
    } else {
        echo "❌ LOGIN FAILED!<br>";
        echo "Email atau password salah!";
    }
}
?>
