<?php
$koneksi = mysqli_connect('localhost', 'root', '', 'toko_sepatu');

if(!$koneksi){
    echo "❌ KONEKSI GAGAL: " . mysqli_connect_error();
    exit;
}

echo "<h2>🔍 CEK DATABASE STATUS</h2>";

// Cek database
$db_result = mysqli_query($koneksi, "SHOW DATABASES LIKE 'toko_sepatu'");
if(mysqli_num_rows($db_result) > 0){
    echo "✅ Database 'toko_sepatu' EXISTS<br><br>";
} else {
    echo "❌ Database 'toko_sepatu' NOT FOUND<br><br>";
}

// Cek tables
echo "<h3>📋 CEK TABEL:</h3>";
$tables = ['users', 'produk', 'transaksi', 'detail_transaksi'];
foreach($tables as $table){
    $result = mysqli_query($koneksi, "SHOW TABLES LIKE '$table'");
    if(mysqli_num_rows($result) > 0){
        echo "✅ Tabel '$table' EXISTS<br>";
    } else {
        echo "❌ Tabel '$table' NOT FOUND<br>";
    }
}

// Cek users
echo "<br><h3>👤 DAFTAR USERS:</h3>";
$users_result = mysqli_query($koneksi, "SELECT id, nama, email, role FROM users");
if(mysqli_num_rows($users_result) > 0){
    echo "<table border='1' cellpadding='10'>";
    echo "<tr><th>ID</th><th>Nama</th><th>Email</th><th>Role</th></tr>";
    while($user = mysqli_fetch_assoc($users_result)){
        echo "<tr>";
        echo "<td>".$user['id']."</td>";
        echo "<td>".$user['nama']."</td>";
        echo "<td>".$user['email']."</td>";
        echo "<td>".$user['role']."</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "❌ TIDAK ADA USERS DITEMUKAN!<br>";
}

// Cek produk
echo "<br><h3>📦 STATISTIK PRODUK:</h3>";
$produk_result = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM produk");
$produk_count = mysqli_fetch_assoc($produk_result)['total'];
echo "Total Produk: $produk_count<br>";

// Cek transaksi
echo "<br><h3>💰 STATISTIK TRANSAKSI:</h3>";
$transaksi_result = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM transaksi");
$transaksi_count = mysqli_fetch_assoc($transaksi_result)['total'];
echo "Total Transaksi: $transaksi_count<br>";

echo "<br><hr>";
echo "<h3>🔑 AKUN UNTUK LOGIN:</h3>";
echo "<strong>ADMIN:</strong><br>";
echo "Email: admin@toko.com<br>";
echo "Password: admin123<br><br>";
echo "<strong>CUSTOMER:</strong><br>";
echo "Buat akun baru atau gunakan register.php<br>";

echo "<br><a href='index.php'><button>Kembali ke Home</button></a>";
?>
