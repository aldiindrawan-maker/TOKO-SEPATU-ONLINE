<?php
$host = "localhost";
$user = "root";
$pass = "";

// Koneksi tanpa database
$koneksi = mysqli_connect($host, $user, $pass);

if (!$koneksi) {
    die("Koneksi Gagal: " . mysqli_connect_error());
}

// Buat database
$sql_db = "CREATE DATABASE IF NOT EXISTS toko_sepatu";
if (mysqli_query($koneksi, $sql_db)) {
    echo "Database berhasil dibuat atau sudah ada.<br>";
} else {
    echo "Error membuat database: " . mysqli_error($koneksi);
}

// Pilih database
mysqli_select_db($koneksi, "toko_sepatu");

// Buat tabel users
$sql_users = "CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'customer') DEFAULT 'customer'
)";
if (mysqli_query($koneksi, $sql_users)) {
    echo "Tabel users berhasil dibuat.<br>";
} else {
    echo "Error membuat tabel users: " . mysqli_error($koneksi);
}

// Buat tabel produk
$sql_produk = "CREATE TABLE IF NOT EXISTS produk (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_produk VARCHAR(100) NOT NULL,
    harga DECIMAL(10, 2) NOT NULL,
    deskripsi TEXT,
    gambar VARCHAR(255),
    stok INT DEFAULT 0
)";
if (mysqli_query($koneksi, $sql_produk)) {
    echo "Tabel produk berhasil dibuat.<br>";
} else {
    echo "Error membuat tabel produk: " . mysqli_error($koneksi);
}

// Buat tabel transaksi
$sql_transaksi = "CREATE TABLE IF NOT EXISTS transaksi (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    tanggal DATETIME DEFAULT CURRENT_TIMESTAMP,
    total_harga DECIMAL(10, 2),
    status ENUM('pending', 'dibayar', 'dikirim', 'selesai') DEFAULT 'pending',
    FOREIGN KEY (user_id) REFERENCES users(id)
)";
if (mysqli_query($koneksi, $sql_transaksi)) {
    echo "Tabel transaksi berhasil dibuat.<br>";
} else {
    echo "Error membuat tabel transaksi: " . mysqli_error($koneksi);
}

// Buat tabel detail_transaksi
$sql_detail = "CREATE TABLE IF NOT EXISTS detail_transaksi (
    id INT AUTO_INCREMENT PRIMARY KEY,
    transaksi_id INT,
    produk_id INT,
    jumlah INT,
    harga DECIMAL(10, 2),
    FOREIGN KEY (transaksi_id) REFERENCES transaksi(id),
    FOREIGN KEY (produk_id) REFERENCES produk(id)
)";
if (mysqli_query($koneksi, $sql_detail)) {
    echo "Tabel detail_transaksi berhasil dibuat.<br>";
} else {
    echo "Error membuat tabel detail_transaksi: " . mysqli_error($koneksi);
}

// Buat akun admin default
$check_admin = "SELECT COUNT(*) as count FROM users WHERE role = 'admin'";
$result_admin = mysqli_query($koneksi, $check_admin);
$row_admin = mysqli_fetch_assoc($result_admin);

if ($row_admin['count'] == 0) {
    $sql_admin = "INSERT INTO users (nama, email, password, role) VALUES 
    ('Admin', 'admin@toko.com', 'admin123', 'admin')";
    
    if (mysqli_query($koneksi, $sql_admin)) {
        echo "<strong style='color: green;'>✅ Akun Admin berhasil dibuat!</strong><br>";
        echo "Email: <strong>admin@toko.com</strong><br>";
        echo "Password: <strong>admin123</strong><br><br>";
    } else {
        echo "Error membuat akun admin: " . mysqli_error($koneksi);
    }
}

// Insert dummy data produk dengan banyak variasi
$check_produk = "SELECT COUNT(*) as count FROM produk";
$result = mysqli_query($koneksi, $check_produk);
$row = mysqli_fetch_assoc($result);

if ($row['count'] == 0) {
    $sql_insert = "INSERT INTO produk (nama_produk, harga, deskripsi, gambar, stok) VALUES 
    ('Nike Air Jordan 1', 2500000, 'Sepatu basket legendaris dengan design eksklusif dan comfortable.', 'jordan.jpg', 15),
    ('Nike Air Jordan 3', 2800000, 'Air Jordan 3 dengan design retro yang iconic dan premium quality.', 'jordan.jpg', 12),
    ('Nike Air Max 90', 1950000, 'Sepatu running dengan teknologi air max yang sangat nyaman.', 'airmax.jpg', 20),
    ('Nike Air Max 270', 2100000, 'Air Max 270 dengan design modern dan support maksimal.', 'airmax.jpg', 18),
    ('Adidas Ultraboost 20', 1800000, 'Sepatu lari dengan boost technology terbaru dan kenyamanan maksimal.', 'ultraboost.jpg', 14),
    ('Adidas Ultraboost 22', 1950000, 'Ultraboost generasi terbaru dengan material premium dan responsive cushioning.', 'ultraboost.jpg', 16),
    ('Adidas Stan Smith', 950000, 'Sepatu casual klasik Adidas Stan Smith yang timeless.', 'stansmith.jpg', 25),
    ('Adidas NMD R1', 1650000, 'Sepatu running casual dengan design futuristik dan comfortable.', 'nmd.jpg', 19),
    ('Converse Chuck Taylor High', 750000, 'Chuck Taylor high top version dengan classic canvas material.', 'converse.jpg', 22),
    ('Converse Chuck Taylor Low', 700000, 'Chuck Taylor low top - sepatu casual favorit generasi milenial.', 'converse.jpg', 30),
    ('Puma RS-X', 1200000, 'Puma RS-X dengan design retro dan modern aesthetic yang balance.', 'puma.jpg', 17),
    ('Puma RS-X Soft', 1150000, 'RS-X Soft dengan soft upper material untuk kenyamanan ekstra.', 'puma.jpg', 18),
    ('New Balance 574', 1400000, 'New Balance 574 running shoes dengan excellent cushioning.', 'newbalance.jpg', 21),
    ('New Balance 990v5', 2200000, 'New Balance premium running shoe dengan technology terdepan.', 'newbalance.jpg', 11),
    ('Vans Old Skool', 850000, 'Vans Old Skool classic dengan iconic side stripe design.', 'vans.jpg', 28),
    ('Vans Slip-On', 800000, 'Vans Slip-On casual shoes yang mudah digunakan.', 'vans.jpg', 32),
    ('Saucony Jazz', 1100000, 'Saucony Jazz vintage running shoe dengan retro aesthetic.', 'saucony.jpg', 14),
    ('Saucony Ride 14', 1650000, 'Saucony Ride 14 professional running shoe dengan advanced tech.', 'saucony.jpg', 13),
    ('ASICS Gel Lyte III', 1350000, 'ASICS Gel Lyte III iconic silhouette dengan retro design.', 'asics.jpg', 16),
    ('ASICS Gel Quantum 360', 1450000, 'ASICS Gel Quantum dengan 360 degree protection dan comfort.', 'asics.jpg', 15),
    ('Reebok Classic Leather', 900000, 'Reebok Classic Leather premium quality casual shoes.', 'reebok.jpg', 24),
    ('Reebok Club C', 950000, 'Reebok Club C heritage sneaker dengan clean design.', 'reebok.jpg', 26),
    ('Salomon XT-6', 1750000, 'Salomon XT-6 trail running shoe dengan aggressive tread.', 'salomon.jpg', 12),
    ('Salomon Speedcross 5', 1600000, 'Salomon Speedcross professional trail running shoe.', 'salomon.jpg', 14),
    ('Mizuno Wave Rider', 1550000, 'Mizuno Wave Rider running shoe dengan wave technology.', 'mizuno.jpg', 13),
    ('Mizuno Morelia Indoor', 1450000, 'Mizuno Morelia soccer shoes untuk indoor futsal.', 'mizuno.jpg', 17),
    ('Hoka One One Bondi', 1850000, 'Hoka One One Bondi maximum cushioning running shoe.', 'hoka.jpg', 11),
    ('Hoka One One Speedgoat', 1950000, 'Hoka One One Speedgoat trail running shoe professional.', 'hoka.jpg', 10),
    ('Brooks Ghost 14', 1650000, 'Brooks Ghost 14 reliable daily running shoe.', 'brooks.jpg', 16),
    ('Brooks Glycerin 19', 1750000, 'Brooks Glycerin premium cushioning running shoe deluxe.', 'brooks.jpg', 14)";
    
    if (mysqli_query($koneksi, $sql_insert)) {
        echo "<strong style='color: green;'>✅ 30 produk sepatu berhasil ditambahkan dengan berbagai jenis dan merek!</strong><br>";
    } else {
        echo "Error menambahkan data produk: " . mysqli_error($koneksi);
    }
}

echo "<br><strong>Setup Selesai!</strong><br>";
echo "Silakan akses <a href='index.php'>halaman utama</a>.";

mysqli_close($koneksi);
?>
