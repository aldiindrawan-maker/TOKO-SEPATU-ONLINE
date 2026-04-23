<?php
session_start();
include 'koneksi.php';

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

if(empty($_SESSION['keranjang'])){
    header("Location: index.php");
    exit;
}

// Hitung total
$total_belanja = 0;
foreach($_SESSION['keranjang'] as $id_produk => $jumlah){
    $query = "SELECT * FROM produk WHERE id = $id_produk";
    $result = mysqli_query($koneksi, $query);
    $produk = mysqli_fetch_assoc($result);
    $total_belanja += $produk['harga'] * $jumlah;
}

if(isset($_POST['checkout'])){
    $user_id = $_SESSION['user_id'];
    $tanggal = date("Y-m-d H:i:s");
    
    // Simpan ke tabel transaksi
    $query_transaksi = "INSERT INTO transaksi (user_id, tanggal, total_harga) VALUES ('$user_id', '$tanggal', '$total_belanja')";
    mysqli_query($koneksi, $query_transaksi);
    $transaksi_id = mysqli_insert_id($koneksi);

    // Simpan ke tabel detail_transaksi
    foreach($_SESSION['keranjang'] as $id_produk => $jumlah){
        $query_produk = "SELECT * FROM produk WHERE id = $id_produk";
        $result_produk = mysqli_query($koneksi, $query_produk);
        $produk = mysqli_fetch_assoc($result_produk);
        $harga = $produk['harga'];

        $query_detail = "INSERT INTO detail_transaksi (transaksi_id, produk_id, jumlah, harga) VALUES ('$transaksi_id', '$id_produk', '$jumlah', '$harga')";
        mysqli_query($koneksi, $query_detail);
    }

    // Kosongkan keranjang
    unset($_SESSION['keranjang']);

    echo "<script>alert('Pembelian sukses!'); location='index.php';</script>";
}

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - Toko Sepatu Keren</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <div class="container">
            <div id="branding">
                <h1><span class="highlight">Sepatu</span> Keren</h1>
            </div>
            <nav>
                <ul>
                    <li><a href="index.php">Home</a></li>
                    <li><a href="produk.php">Produk</a></li>
                    <li><a href="keranjang.php">Keranjang</a></li>
                    <li><a href="login.php">Login</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <section class="container">
        <h2>Konfirmasi Pembelian</h2>
        <p>Total yang harus dibayar: <strong>Rp <?php echo number_format($total_belanja, 0, ',', '.'); ?></strong></p>
        <form action="" method="post">
            <button type="submit" name="checkout" class="btn">Bayar Sekarang</button>
        </form>
    </section>

    <footer>
        <p>Toko Sepatu Keren &copy; 2023</p>
    </footer>
</body>
</html>
