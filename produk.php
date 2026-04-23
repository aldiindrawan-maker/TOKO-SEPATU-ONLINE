<?php
include 'koneksi.php';
include 'image-mapping.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Semua Produk - Toko Sepatu Keren</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .filter-section {
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 30px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        .filter-section h4 {
            margin-top: 0;
            color: #333;
            font-weight: 600;
        }
        .filter-group {
            display: flex;
            gap: 15px;
            margin-bottom: 15px;
            flex-wrap: wrap;
        }
        .filter-btn {
            padding: 8px 16px;
            border: 2px solid #ddd;
            background: #fff;
            border-radius: 20px;
            cursor: pointer;
            font-size: 13px;
            font-weight: 500;
            transition: all 0.3s;
        }
        .filter-btn:hover {
            border-color: #ee7752;
            color: #ee7752;
        }
    </style>
</head>
<body>
    <header>
        <div class="container">
            <div id="branding">
                <h1>👟 Sepatu Keren</h1>
            </div>
            <nav>
                <ul>
                    <li><a href="index.php">Home</a></li>
                    <li><a href="produk.php">Produk</a></li>
                    <li><a href="keranjang.php">🛒 Keranjang</a></li>
                    <li><a href="login.php">Login</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <section class="container">
        <h2>📍 Semua Produk Sepatu</h2>
        
        <div class="filter-section">
            <h4>Filter Harga</h4>
            <div class="filter-group">
                <button class="filter-btn">Semua</button>
                <button class="filter-btn">Di bawah Rp 1.000.000</button>
                <button class="filter-btn">Rp 1.000.000 - Rp 2.000.000</button>
                <button class="filter-btn">Di atas Rp 2.000.000</button>
            </div>
        </div>

        <div class="products">
            <?php
            $query = "SELECT * FROM produk";
            $result = mysqli_query($koneksi, $query);

            if(mysqli_num_rows($result) > 0){
                while($row = mysqli_fetch_assoc($result)){
            ?>
            <div class="product-card">
                <?php
                // Jika gambar custom ada, gunakan itu. Kalau tidak, gunakan image mapping
                if(!empty($row['gambar']) && file_exists($row['gambar'])){
                    $image_src = $row['gambar'];
                } else {
                    $image_src = getProductImage($row['nama_produk']);
                }
                ?>
                <img src="<?php echo $image_src; ?>" alt="<?php echo $row['nama_produk']; ?>" style="width: 100%; height: 220px; object-fit: cover;">
                <div class="product-info">
                    <h3><?php echo $row['nama_produk']; ?></h3>
                    <p class="rating">⭐⭐⭐⭐⭐ (120)</p>
                    <div style="display: flex; justify-content: space-between; align-items: center; margin: 10px 0;">
                        <span class="price">Rp <?php echo number_format($row['harga'], 0, ',', '.'); ?></span>
                        <span style="background: #27ae60; color: #fff; padding: 3px 8px; border-radius: 3px; font-size: 11px; font-weight: bold;">-30%</span>
                    </div>
                    <p style="font-size: 12px; color: #27ae60;">📦 Stok: <?php echo $row['stok']; ?> tersedia</p>
                    <a href="detail.php?id=<?php echo $row['id']; ?>" class="btn">Lihat Detail</a>
                </div>
            </div>
            <?php
                }
            } else {
                echo "<p>Belum ada produk.</p>";
            }
            ?>
        </div>
    </section>

    <footer>
        <p>&copy; 2025 Toko Sepatu Keren. Semua hak cipta dilindungi.</p>
        <p>Hubungi kami: (+62) 812-3456-7890 | Email: info@sepatukeren.com</p>
    </footer>
</body>
</html>
