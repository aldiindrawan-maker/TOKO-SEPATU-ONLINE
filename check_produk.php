<?php
$koneksi = mysqli_connect('localhost', 'root', '', 'toko_sepatu');
if(!$koneksi){
    echo 'Koneksi gagal: ' . mysqli_connect_error();
    exit;
}

$result = mysqli_query($koneksi, 'SELECT COUNT(*) as total FROM produk');
$row = mysqli_fetch_assoc($result);
echo "Total Produk: " . $row['total'] . "\n\n";

$result = mysqli_query($koneksi, 'SELECT id, nama_produk, harga FROM produk ORDER BY id');
echo "ID | Nama Produk | Harga\n";
echo str_repeat('-', 80) . "\n";

$count = 0;
while($product = mysqli_fetch_assoc($result)){
    $nama = substr($product['nama_produk'], 0, 30);
    $harga = number_format($product['harga'], 0, ',', '.');
    printf("%2d | %-30s | %s\n", $product['id'], $nama, $harga);
    $count++;
}
echo "\nTotal: $count produk\n";
?>
