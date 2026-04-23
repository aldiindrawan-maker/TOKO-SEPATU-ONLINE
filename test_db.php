<?php
// Test Database Connection and Check Admin User
$host = "localhost";
$user = "root";
$pass = "";
$db   = "toko_sepatu";

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("❌ Koneksi Database Gagal: " . mysqli_connect_error());
}

echo "✅ Database Connected!<br><br>";

// Check users table
$result = mysqli_query($koneksi, "SELECT * FROM users");

if (!$result) {
    die("❌ Query Error: " . mysqli_error($koneksi));
}

echo "<h2>Users dalam Database:</h2>";
echo "<table border='1' cellpadding='10' style='margin: 20px 0;'>";
echo "<tr><th>ID</th><th>Nama</th><th>Email</th><th>Password</th><th>Role</th></tr>";

if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        echo "<tr>";
        echo "<td>" . $row['id'] . "</td>";
        echo "<td>" . $row['nama'] . "</td>";
        echo "<td>" . $row['email'] . "</td>";
        echo "<td>" . $row['password'] . "</td>";
        echo "<td>" . $row['role'] . "</td>";
        echo "</tr>";
    }
} else {
    echo "<tr><td colspan='5'>No users found</td></tr>";
}

echo "</table>";

// Check products
$prod_result = mysqli_query($koneksi, "SELECT COUNT(*) as count FROM produk");
$prod_row = mysqli_fetch_assoc($prod_result);
echo "<p><strong>Total Produk:</strong> " . $prod_row['count'] . "</p>";

mysqli_close($koneksi);
?>
