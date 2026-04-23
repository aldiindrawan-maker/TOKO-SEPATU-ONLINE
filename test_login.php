<?php
session_start();
$koneksi = mysqli_connect('localhost', 'root', '', 'toko_sepatu');

echo "<h2>🧪 TEST LOGIN CREDENTIALS</h2><br>";

// Test Admin Login
echo "<h3>1️⃣ TEST ADMIN LOGIN:</h3>";
$admin_email = "admin@toko.com";
$admin_pass = "admin123";

$query = "SELECT * FROM users WHERE email = '$admin_email' AND password = '$admin_pass'";
$result = mysqli_query($koneksi, $query);

if(mysqli_num_rows($result) > 0){
    $row = mysqli_fetch_assoc($result);
    echo "✅ Admin Login BERHASIL<br>";
    echo "ID: ".$row['id']."<br>";
    echo "Nama: ".$row['nama']."<br>";
    echo "Email: ".$row['email']."<br>";
    echo "Role: ".$row['role']."<br>";
} else {
    echo "❌ Admin Login GAGAL<br>";
    echo "Email yang dicari: $admin_email<br>";
    echo "Password yang dicari: $admin_pass<br>";
}

// Cek semua user di database
echo "<br><h3>2️⃣ SEMUA USER DI DATABASE:</h3>";
$all_users = mysqli_query($koneksi, "SELECT * FROM users");
if(mysqli_num_rows($all_users) > 0){
    echo "<table border='1' cellpadding='10'>";
    echo "<tr><th>ID</th><th>Nama</th><th>Email</th><th>Password</th><th>Role</th></tr>";
    while($user = mysqli_fetch_assoc($all_users)){
        echo "<tr>";
        echo "<td>".$user['id']."</td>";
        echo "<td>".$user['nama']."</td>";
        echo "<td>".$user['email']."</td>";
        echo "<td><code>".$user['password']."</code></td>";
        echo "<td>".$user['role']."</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "❌ TIDAK ADA USER<br>";
}

// Form untuk test login
echo "<br><h3>3️⃣ FORM TEST LOGIN:</h3>";
echo "<form method='post' action=''>";
echo "Email: <input type='email' name='test_email' value='admin@toko.com'><br>";
echo "Password: <input type='password' name='test_password' value='admin123'><br>";
echo "<button type='submit' name='test_login'>Coba Login</button>";
echo "</form>";

if(isset($_POST['test_login'])){
    $test_email = $_POST['test_email'];
    $test_pass = $_POST['test_password'];
    
    echo "<br><h3>HASIL TEST:</h3>";
    $test_query = "SELECT * FROM users WHERE email = '$test_email' AND password = '$test_pass'";
    $test_result = mysqli_query($koneksi, $test_query);
    
    if(mysqli_num_rows($test_result) > 0){
        $test_row = mysqli_fetch_assoc($test_result);
        echo "✅ LOGIN BERHASIL!<br>";
        echo "Redirect ke: ";
        if($test_row['role'] == 'admin'){
            echo "<a href='admin/dashboard.php'>admin/dashboard.php</a>";
        } else {
            echo "<a href='customer/dashboard.php'>customer/dashboard.php</a>";
        }
    } else {
        echo "❌ LOGIN GAGAL<br>";
        echo "User dengan email '$test_email' dan password '$test_pass' tidak ditemukan.";
    }
}

echo "<br><br><a href='login.php'><button>Ke Halaman Login</button></a>";
?>
