<?php
include 'koneksi.php';
include 'image-mapping.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sepatu Keren - Koleksi Sepatu Sport Terbaik</title>
    <link rel="stylesheet" href="style.css">
    <style>
        /* Reset & Base */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f5f5f5;
            color: #333;
        }

        /* Top Header */
        .top-header {
            background: linear-gradient(90deg, #1a1a2e 0%, #16213e 100%);
            padding: 12px 0;
            border-bottom: 3px solid #ee7752;
            font-size: 12px;
        }

        .top-header .container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            width: 90%;
            margin: 0 auto;
        }

        .top-header-left {
            display: flex;
            gap: 25px;
        }

        .top-header-right {
            display: flex;
            gap: 20px;
            align-items: center;
        }

        .top-header a {
            color: #fff;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .top-header a:hover {
            color: #ffb74d;
            transform: translateX(3px);
        }

        /* Main Header */
        .main-header {
            background: linear-gradient(90deg, #fff 0%, #f8f9fa 100%);
            padding: 20px 0;
            border-bottom: 2px solid #ee7752;
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: 0 4px 12px rgba(238, 119, 82, 0.15);
        }

        .header-content {
            display: grid;
            grid-template-columns: 200px 1fr 250px;
            gap: 30px;
            align-items: center;
            width: 90%;
            margin: 0 auto;
        }

        .logo {
            font-size: 32px;
            font-weight: 700;
            background: linear-gradient(135deg, #ee7752 0%, #e73c7e 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            text-decoration: none;
        }

        .search-box {
            display: flex;
            background: #fff;
            border-radius: 6px;
            overflow: hidden;
            border: 2px solid #e0e0e0;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
            transition: all 0.3s;
        }

        .search-box:focus-within {
            border-color: #ee7752;
            box-shadow: 0 4px 12px rgba(238, 119, 82, 0.2);
        }

        .search-box input {
            flex: 1;
            border: none;
            padding: 12px 15px;
            background: transparent;
            font-size: 13px;
        }

        .search-box input::placeholder {
            color: #999;
        }

        .search-box button {
            background: linear-gradient(135deg, #ee7752 0%, #e73c7e 100%);
            border: none;
            color: #fff;
            padding: 0 20px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s;
        }

        .search-box button:hover {
            background: linear-gradient(135deg, #e73c7e 0%, #c9185d 100%);
            box-shadow: 0 4px 12px rgba(238, 119, 82, 0.3);
        }

        .header-right {
            display: flex;
            justify-content: flex-end;
            gap: 15px;
            align-items: center;
        }

        .header-right a {
            color: #333;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .header-right a:hover {
            color: #ee7752;
            transform: translateY(-2px);
        }

        .icon {
            font-size: 18px;
        }

        /* Navigation */
        .navigation {
            background: linear-gradient(90deg, #fff 0%, #f8f9fa 100%);
            border-bottom: 2px solid #f0f0f0;
            padding: 0;
            box-shadow: 0 2px 8px rgba(0,0,0,0.03);
        }

        .nav-container {
            width: 90%;
            margin: 0 auto;
            display: flex;
            gap: 40px;
            overflow-x: auto;
        }

        .nav-container a {
            padding: 15px 0;
            color: #333;
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
            white-space: nowrap;
            border-bottom: 3px solid transparent;
            transition: all 0.3s;
            position: relative;
        }

        .nav-container a::after {
            content: '';
            position: absolute;
            bottom: -3px;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(90deg, #ee7752, #e73c7e);
            transform: scaleX(0);
            transition: transform 0.3s;
        }

        .nav-container a:hover {
            color: #ee7752;
        }

        .nav-container a:hover::after {
            transform: scaleX(1);
        }

        /* Promo Banner */
        .promo-banner {
            background: linear-gradient(90deg, #ee7752 0%, #e73c7e 50%, #23a6d5 100%);
            padding: 16px 0;
            text-align: center;
            font-weight: 700;
            font-size: 14px;
            color: #fff;
            box-shadow: 0 2px 8px rgba(238, 119, 82, 0.25);
            animation: bannerPulse 3s ease-in-out infinite;
        }

        @keyframes bannerPulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.95; }
        }

        /* Hero Section */
        .hero {
            background: linear-gradient(135deg, 
                rgba(30, 58, 138, 0.8) 0%, 
                rgba(25, 50, 130, 0.75) 25%,
                rgba(35, 82, 154, 0.8) 50%,
                rgba(41, 98, 175, 0.8) 75%,
                rgba(52, 120, 188, 0.8) 100%),
                url('https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=1200&h=600&fit=crop') center/cover no-repeat;
            color: #fff;
            padding: 120px 0;
            position: relative;
            overflow: hidden;
        }

        .hero .container {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 50px;
            align-items: center;
            position: relative;
            z-index: 1;
        }

        .hero-text h1 {
            font-size: 68px;
            font-weight: 700;
            margin-bottom: 30px;
            line-height: 1.2;
        }

        .hero-text p {
            font-size: 22px;
            margin-bottom: 40px;
            opacity: 0.95;
            line-height: 1.6;
        }

        .hero-text .price {
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 30px;
        }

        .hero-buttons {
            display: flex;
            gap: 15px;
        }

        .btn-hero {
            padding: 18px 42px;
            border: none;
            border-radius: 4px;
            font-weight: 700;
            font-size: 16px;
            cursor: pointer;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-block;
        }

        .btn-primary {
            background: #fff;
            color: #1e3a8a;
        }

        .btn-primary:hover {
            background: #f0f0f0;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.2);
        }

        .btn-secondary {
            background: transparent;
            color: #fff;
            border: 2px solid #fff;
        }

        .btn-secondary:hover {
            background: rgba(255,255,255,0.1);
            transform: translateY(-2px);
        }

        .hero-image {
            display: none;
        }

        /* Info Banner */
        .info-banner {
            background: #fff;
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            padding: 30px 0;
            text-align: center;
            border-bottom: 1px solid #e0e0e0;
        }

        .info-item {
            padding: 0 20px;
            border-right: 1px solid #e0e0e0;
        }

        .info-item:last-child {
            border-right: none;
        }

        .info-item-icon {
            font-size: 32px;
            margin-bottom: 10px;
        }

        .info-item h4 {
            font-size: 14px;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .info-item p {
            font-size: 12px;
            color: #666;
        }

        /* Category Section */
        .category-section {
            background: #fff;
            padding: 40px 0;
            border-bottom: 1px solid #e0e0e0;
        }

        .category-grid {
            display: grid;
            grid-template-columns: repeat(6, 1fr);
            gap: 20px;
            width: 90%;
            margin: 0 auto;
        }

        .category-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 25px;
            border-radius: 8px;
            text-align: center;
            text-decoration: none;
            color: #fff;
            transition: all 0.3s;
            cursor: pointer;
        }

        .category-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.3);
        }

        .category-card .icon {
            font-size: 40px;
            margin-bottom: 10px;
        }

        .category-card p {
            font-weight: 600;
            font-size: 13px;
        }

        /* Section Title */
        .section-title {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin: 40px 0 30px 0;
            width: 90%;
            margin-left: auto;
            margin-right: auto;
        }

        .section-title h2 {
            font-size: 24px;
            font-weight: 700;
        }

        .view-all {
            color: #ee7752;
            text-decoration: none;
            font-weight: 600;
            font-size: 13px;
        }

        /* Products Grid */
        .products-container {
            width: 90%;
            margin: 0 auto 40px;
        }

        .products {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
            gap: 20px;
        }

        /* Footer */
        footer {
            background: #2c3e50;
            color: #fff;
            padding: 40px 0;
            text-align: center;
            font-size: 12px;
        }

        @media (max-width: 1024px) {
            .header-content {
                grid-template-columns: 120px 1fr 150px;
                gap: 20px;
            }

            .category-grid {
                grid-template-columns: repeat(3, 1fr);
            }
        }

        @media (max-width: 768px) {
            .top-header-left,
            .top-header-right {
                gap: 15px;
                font-size: 11px;
            }

            .hero .container {
                grid-template-columns: 1fr;
            }

            .hero-text h1 {
                font-size: 36px;
            }

            .hero-image {
                font-size: 100px;
            }

            .header-content {
                grid-template-columns: 100px 1fr 100px;
                gap: 10px;
            }

            .info-banner {
                grid-template-columns: 1fr;
                gap: 20px;
            }

            .info-item {
                border-right: none;
            }

            .category-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .nav-container {
                gap: 20px;
            }

            .products {
                grid-template-columns: repeat(2, 1fr);
            }
        }
    </style>
</head>
<body>
    <!-- Top Header -->
    <div class="top-header">
        <div class="container">
            <div class="top-header-left">
                <a href="#">📱 Download Aplikasi</a>
                <a href="#">❓ Help & Contact</a>
                <a href="#">📦 Track My Order</a>
            </div>
            <div class="top-header-right">
                <a href="#">🏪 Find a Store</a>
                <a href="<?php echo isset($_SESSION['user_id']) ? 'customer/dashboard.php' : 'login.php'; ?>">👤 My Account</a>
                <a href="#">❤️ Wishlist</a>
                <a href="login.php">🔐 Login</a>
                <a href="#">🔔</a>
            </div>
        </div>
    </div>

    <!-- Main Header -->
    <div class="main-header">
        <div class="header-content">
            <a href="index.php" class="logo">👟 SEPATU KEREN</a>
            
            <form class="search-box" action="produk.php" method="GET">
                <input type="text" name="q" placeholder="Cari produk, kategori atau merek..." value="<?php echo $_GET['q'] ?? ''; ?>">
                <button type="submit">Search</button>
            </form>

            <div class="header-right">
                <a href="<?php echo isset($_SESSION['user_id']) ? 'keranjang.php' : 'login.php'; ?>">🛒 Cart</a>
                <span style="color: #999;">|</span>
                <a href="<?php echo isset($_SESSION['user_id']) ? 'logout.php' : 'login.php'; ?>">
                    <?php echo isset($_SESSION['user_id']) ? '🚪 Logout' : '🔐 Login'; ?>
                </a>
            </div>
        </div>
    </div>

    <!-- Navigation -->
    <div class="navigation">
        <div class="nav-container">
            <a href="#">Launches</a>
            <a href="#">Men</a>
            <a href="#">Women</a>
            <a href="#">Kids</a>
            <a href="#">Collections</a>
            <a href="#">Sports</a>
            <a href="#">Brands</a>
            <a href="produk.php" style="color: #ee7752;">Offers</a>
        </div>
    </div>

    <!-- Promo Banner -->
    <div class="promo-banner">
        ⭐ FREE SHIPPING ON STANDARD DELIVERY* | ADIDAS ORIGINALS HANDBALL SPECIAL - CLASSICS WITH MODERN TWIST | CLICK AND COLLECT AVAILABLE IN WEB & APP
    </div>

    <!-- Hero Section -->
    <section class="hero">
        <div class="container">
            <div class="hero-text">
                <h1>Sepatu Sport Berkualitas Premium</h1>
                <p>Koleksi sepatu sport terbaik dari brand internasional ternama dengan harga kompetitif dan kualitas terjamin</p>
                <div class="price">Mulai Dari Rp 700.000</div>
                <div class="hero-buttons">
                    <a href="produk.php" class="btn-hero btn-primary">Belanja Sekarang →</a>
                    <a href="#" class="btn-hero btn-secondary">Lihat Koleksi</a>
                </div>
            </div>
            <div class="hero-image">👟</div>
        </div>
    </section>

    <!-- Info Banner -->
    <div class="info-banner">
        <div class="info-item">
            <div class="info-item-icon">🚚</div>
            <h4>FREE SHIPPING</h4>
            <p>ON ORDERS OVER Rp 500.000</p>
        </div>
        <div class="info-item">
            <div class="info-item-icon">🔄</div>
            <h4>FREE RETURNS</h4>
            <p>30 DAYS CHANGE OF MIND</p>
        </div>
        <div class="info-item">
            <div class="info-item-icon">💯</div>
            <h4>AUTHENTIC</h4>
            <p>100% GENUINE PRODUCTS</p>
        </div>
    </div>

    <!-- Category Section -->
    <section class="category-section">
        <div class="section-title">
            <h2>Kategori Populer</h2>
        </div>
        <div class="category-grid">
            <a href="#" class="category-card">
                <div class="icon">🏃</div>
                <p>Running</p>
            </a>
            <a href="#" class="category-card">
                <div class="icon">🏀</div>
                <p>Basketball</p>
            </a>
            <a href="#" class="category-card">
                <div class="icon">⚽</div>
                <p>Football</p>
            </a>
            <a href="#" class="category-card">
                <div class="icon">🎾</div>
                <p>Tennis</p>
            </a>
            <a href="#" class="category-card">
                <div class="icon">👟</div>
                <p>Casual</p>
            </a>
            <a href="#" class="category-card">
                <div class="icon">🏋️</div>
                <p>Training</p>
            </a>
        </div>
    </section>

    <!-- Featured Products -->
    <section class="products-container">
        <div class="section-title">
            <h2>👟 Semua Produk Sepatu</h2>
            <a href="produk.php" class="view-all">Lihat Semua →</a>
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
                        <span style="background: #27ae60; color: #fff; padding: 3px 8px; border-radius: 3px; font-size: 11px; font-weight: bold;">-20%</span>
                    </div>
                    <p style="font-size: 12px; color: #27ae60;">📦 Stok: <?php echo $row['stok']; ?></p>
                    <a href="detail.php?id=<?php echo $row['id']; ?>" class="btn">Lihat Detail</a>
                </div>
            </div>
            <?php
                }
            } else {
                echo "<p style='grid-column: 1/-1; text-align: center; padding: 40px;'>Belum ada produk tersedia.</p>";
            }
            ?>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <p>&copy; 2025 Sepatu Keren - Koleksi Sepatu Sport Terbaik. Semua hak cipta dilindungi.</p>
        <p>Hubungi kami: (+62) 812-3456-7890 | Email: info@sepatukeren.com</p>
    </footer>
</body>
</html>
