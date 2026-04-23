<?php
session_start();
include 'koneksi.php';
include 'image-mapping.php';

if(isset($_POST['produk_id'])){
    $produk_id = $_POST['produk_id'];
    $jumlah = $_POST['jumlah'];

    if(!isset($_SESSION['keranjang'])){
        $_SESSION['keranjang'] = [];
    }

    if(isset($_SESSION['keranjang'][$produk_id])){
        $_SESSION['keranjang'][$produk_id] += $jumlah;
    } else {
        $_SESSION['keranjang'][$produk_id] = $jumlah;
    }
}

if(isset($_GET['hapus'])){
    $id_hapus = $_GET['hapus'];
    unset($_SESSION['keranjang'][$id_hapus]);
}

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keranjang Belanja - Toko Sepatu Keren</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .cart-container {
            display: grid;
            grid-template-columns: 1fr 350px;
            gap: 30px;
            margin: 30px 0;
        }

        .cart-items {
            background: #fff;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        .cart-item {
            display: grid;
            grid-template-columns: 80px 1fr 100px;
            gap: 20px;
            align-items: center;
            padding: 20px 0;
            border-bottom: 1px solid #eee;
        }

        .cart-item:last-child {
            border-bottom: none;
        }

        .cart-item-img {
            width: 80px;
            height: 80px;
            background: #f0f0f0;
            border-radius: 8px;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .cart-item-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .cart-item-info h4 {
            margin: 0 0 5px 0;
            font-size: 14px;
        }

        .cart-item-info p {
            margin: 3px 0;
            font-size: 12px;
            color: #666;
        }

        .quantity-box {
            display: flex;
            align-items: center;
            gap: 5px;
            justify-self: end;
        }

        .quantity-box button {
            width: 28px;
            height: 28px;
            border: 1px solid #ddd;
            background: #fff;
            border-radius: 4px;
            cursor: pointer;
            font-weight: bold;
            color: #666;
            transition: all 0.3s;
        }

        .quantity-box button:hover {
            background: #f0f0f0;
        }

        .quantity-box input {
            width: 40px;
            height: 28px;
            text-align: center;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 12px;
        }

        .cart-summary {
            background: #fff;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            height: fit-content;
            position: sticky;
            top: 100px;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 12px;
            font-size: 14px;
        }

        .summary-row.total {
            border-top: 2px solid #eee;
            padding-top: 12px;
            margin-top: 12px;
            font-weight: 700;
            font-size: 16px;
            color: #ee7752;
        }

        .empty-cart {
            text-align: center;
            padding: 60px 20px;
            background: #fff;
            border-radius: 8px;
            margin-top: 30px;
        }

        .empty-cart-icon {
            font-size: 64px;
            margin-bottom: 15px;
        }

        .btn-checkout {
            background: linear-gradient(135deg, #ee7752 0%, #e73c7e 100%);
            color: #fff;
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 4px;
            font-weight: 700;
            font-size: 14px;
            cursor: pointer;
            transition: all 0.3s;
            margin-top: 15px;
        }

        .btn-checkout:hover {
            box-shadow: 0 6px 20px rgba(238, 119, 82, 0.4);
            transform: translateY(-2px);
        }

        .btn-continue {
            background: linear-gradient(135deg, #23a6d5 0%, #667eea 100%);
            color: #fff;
            padding: 12px 24px;
            border: none;
            border-radius: 4px;
            font-weight: 600;
            text-decoration: none;
            display: inline-block;
            margin-right: 10px;
            margin-top: 20px;
        }

        .remove-btn {
            color: #e74c3c;
            font-size: 20px;
            cursor: pointer;
            justify-self: end;
        }

        @media (max-width: 768px) {
            .cart-container {
                grid-template-columns: 1fr;
            }
            .cart-summary {
                position: static;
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
        <h2>🛒 Keranjang Belanja Anda</h2>

        <?php if(isset($_SESSION['keranjang']) && !empty($_SESSION['keranjang'])): ?>
            <div class="cart-container">
                <div class="cart-items">
                    <?php
                    $total_belanja = 0;
                    foreach($_SESSION['keranjang'] as $id_produk => $jumlah){
                        $query = "SELECT * FROM produk WHERE id = $id_produk";
                        $result = mysqli_query($koneksi, $query);
                        $produk = mysqli_fetch_assoc($result);
                        $subtotal = $produk['harga'] * $jumlah;
                        $total_belanja += $subtotal;
                    ?>
                    <div class="cart-item">
                        <div class="cart-item-img">
                            <img src="<?php echo getProductImage($produk['nama_produk']); ?>" style="width: 100%; height: 100%; object-fit: cover;">
                        </div>
                        <div class="cart-item-info">
                            <h4><?php echo $produk['nama_produk']; ?></h4>
                            <p>Rp <?php echo number_format($produk['harga'], 0, ',', '.'); ?></p>
                            <p><strong>Subtotal:</strong> Rp <?php echo number_format($subtotal, 0, ',', '.'); ?></p>
                        </div>
                        <div style="display: flex; align-items: center; gap: 10px; justify-self: end;">
                            <span><?php echo $jumlah; ?></span>
                            <a href="keranjang.php?hapus=<?php echo $id_produk; ?>" class="remove-btn" title="Hapus">✕</a>
                        </div>
                    </div>
                    <?php } ?>
                </div>

                <div class="cart-summary">
                    <h3 style="margin-top: 0;">Ringkasan Belanja</h3>
                    <div class="summary-row">
                        <span>Subtotal:</span>
                        <span>Rp <?php echo number_format($total_belanja, 0, ',', '.'); ?></span>
                    </div>
                    <div class="summary-row">
                        <span>Ongkos Kirim:</span>
                        <span>Rp 0</span>
                    </div>
                    <div class="summary-row">
                        <span>Diskon:</span>
                        <span>-Rp 0</span>
                    </div>
                    <div class="summary-row total">
                        <span>Total:</span>
                        <span>Rp <?php echo number_format($total_belanja, 0, ',', '.'); ?></span>
                    </div>

                    <?php if(isset($_SESSION['user_id'])): ?>
                        <a href="checkout.php" class="btn-checkout">Lanjutkan ke Pembayaran</a>
                    <?php else: ?>
                        <a href="login.php" class="btn-checkout">Login untuk Checkout</a>
                    <?php endif; ?>
                </div>
            </div>

            <a href="produk.php" class="btn-continue">← Lanjut Belanja</a>

        <?php else: ?>
            <div class="empty-cart">
                <div class="empty-cart-icon">🛍️</div>
                <h3>Keranjang Belanja Anda Kosong</h3>
                <p style="color: #666; margin-bottom: 20px;">Mulai tambahkan produk favorit Anda!</p>
                <a href="produk.php" class="btn-continue">Mulai Belanja</a>
            </div>
        <?php endif; ?>
    </section>

    <footer>
        <p>&copy; 2025 Toko Sepatu Keren. Semua hak cipta dilindungi.</p>
        <p>Hubungi kami: (+62) 812-3456-7890 | Email: info@sepatukeren.com</p>
    </footer>
</body>
</html>
