<?php
include 'koneksi.php';
include 'image-mapping.php';

$id = $_GET['id'];
$query = "SELECT * FROM produk WHERE id = $id";
$result = mysqli_query($koneksi, $query);
$produk = mysqli_fetch_assoc($result);

if(!$produk){
    echo "Produk tidak ditemukan!";
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $produk['nama_produk']; ?> - Toko Sepatu Keren</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .product-detail {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 40px;
            margin: 30px 0;
            background: #fff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        .product-image {
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .product-image img {
            max-width: 100%;
            max-height: 500px;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }

        .product-info {
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .product-info h2 {
            font-size: 32px;
            margin: 0 0 15px 0;
            color: #333;
        }

        .rating-section {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .rating-stars {
            font-size: 18px;
            color: #ffc107;
        }

        .price-section {
            margin: 25px 0;
            padding: 20px;
            background: #f5f5f5;
            border-radius: 8px;
            border-left: 4px solid #ee7752;
        }

        .price-label {
            color: #999;
            font-size: 12px;
            text-transform: uppercase;
            margin-bottom: 5px;
        }

        .price-main {
            font-size: 36px;
            font-weight: 700;
            color: #ee7752;
            margin-bottom: 10px;
        }

        .price-old {
            color: #999;
            text-decoration: line-through;
            font-size: 18px;
        }

        .stock-info {
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 20px 0;
            font-weight: 600;
        }

        .stock-info.available {
            color: #27ae60;
        }

        .stock-info.low {
            color: #f39c12;
        }

        .description {
            margin: 25px 0;
            line-height: 1.6;
            color: #666;
        }

        .form-group {
            margin: 20px 0;
        }

        .form-group label {
            display: block;
            font-weight: 600;
            margin-bottom: 8px;
            color: #333;
        }

        .quantity-selector {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 20px;
        }

        .quantity-selector input {
            width: 60px;
            padding: 8px;
            border: 2px solid #ddd;
            border-radius: 4px;
            font-size: 14px;
            text-align: center;
        }

        .btn-add {
            background: linear-gradient(135deg, #ee7752 0%, #e73c7e 100%);
            color: #fff;
            padding: 15px 40px;
            border: none;
            border-radius: 4px;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
            width: 100%;
            transition: all 0.3s;
        }

        .btn-add:hover {
            box-shadow: 0 6px 20px rgba(238, 119, 82, 0.4);
            transform: translateY(-2px);
        }

        .benefits {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin-top: 25px;
            padding-top: 25px;
            border-top: 1px solid #eee;
        }

        .benefit-item {
            display: flex;
            gap: 10px;
            align-items: flex-start;
        }

        .benefit-item .icon {
            font-size: 24px;
        }

        .benefit-item p {
            margin: 0;
            font-size: 13px;
            color: #666;
        }

        @media (max-width: 768px) {
            .product-detail {
                grid-template-columns: 1fr;
                gap: 20px;
            }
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
        <div class="product-detail">
            <div class="product-image">
                <?php
                // Jika gambar custom ada, gunakan itu. Kalau tidak, gunakan image mapping
                if(!empty($produk['gambar']) && file_exists($produk['gambar'])){
                    $image_src = $produk['gambar'];
                } else {
                    $image_src = getProductImage($produk['nama_produk']);
                }
                ?>
                <img src="<?php echo $image_src; ?>" alt="<?php echo $produk['nama_produk']; ?>" style="width: 100%; max-height: 500px; object-fit: cover; border-radius: 8px;">
            </div>

            <div class="product-info">
                <h2><?php echo $produk['nama_produk']; ?></h2>

                <div class="rating-section">
                    <div class="rating-stars">⭐⭐⭐⭐⭐</div>
                    <span>(250 rating)</span>
                    <span>|</span>
                    <span>1.2K terjual</span>
                </div>

                <div class="price-section">
                    <div class="price-label">Harga Spesial</div>
                    <div class="price-main">Rp <?php echo number_format($produk['harga'], 0, ',', '.'); ?></div>
                    <div class="price-old">Rp <?php echo number_format($produk['harga'] * 1.3, 0, ',', '.'); ?></div>
                </div>

                <?php if($produk['stok'] > 0): ?>
                    <div class="stock-info available">
                        ✓ Stok Tersedia: <?php echo $produk['stok']; ?> unit
                    </div>
                <?php else: ?>
                    <div class="stock-info" style="color: #e74c3c;">
                        ✗ Stok Habis
                    </div>
                <?php endif; ?>

                <p class="description">
                    <?php echo $produk['deskripsi']; ?>
                </p>

                <form action="keranjang.php" method="post">
                    <input type="hidden" name="produk_id" value="<?php echo $produk['id']; ?>">
                    
                    <div class="form-group">
                        <label for="jumlah">Jumlah Pembelian:</label>
                        <div class="quantity-selector">
                            <button type="button" onclick="document.querySelector('input[name=jumlah]').value = Math.max(1, parseInt(document.querySelector('input[name=jumlah]').value) - 1)">−</button>
                            <input type="number" name="jumlah" id="jumlah" value="1" min="1" max="<?php echo $produk['stok']; ?>">
                            <button type="button" onclick="document.querySelector('input[name=jumlah]').value = Math.min(<?php echo $produk['stok']; ?>, parseInt(document.querySelector('input[name=jumlah]').value) + 1)">+</button>
                        </div>
                    </div>

                    <?php if($produk['stok'] > 0): ?>
                        <button type="submit" class="btn-add">🛒 Tambah ke Keranjang</button>
                    <?php else: ?>
                        <button type="button" class="btn-add" disabled style="background: #ccc; cursor: not-allowed;">Stok Habis</button>
                    <?php endif; ?>
                </form>

                <div class="benefits">
                    <div class="benefit-item">
                        <div class="icon">🚚</div>
                        <p><strong>Pengiriman Cepat</strong><br>Gratis ongkir untuk pembelian >Rp500k</p>
                    </div>
                    <div class="benefit-item">
                        <div class="icon">💯</div>
                        <p><strong>Produk Original</strong><br>Garansi keaslian 100%</p>
                    </div>
                    <div class="benefit-item">
                        <div class="icon">↩️</div>
                        <p><strong>Garansi Retur</strong><br>30 hari uang kembali</p>
                    </div>
                    <div class="benefit-item">
                        <div class="icon">💬</div>
                        <p><strong>Customer Support</strong><br>Siap membantu 24/7</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer>
        <p>&copy; 2025 Toko Sepatu Keren. Semua hak cipta dilindungi.</p>
        <p>Hubungi kami: (+62) 812-3456-7890 | Email: info@sepatukeren.com</p>
    </footer>
</body>
</html>
