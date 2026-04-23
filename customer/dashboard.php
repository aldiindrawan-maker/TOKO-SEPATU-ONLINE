<?php
session_start();
include '../koneksi.php';

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'customer'){
    header("Location: ../login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Ambil statistik customer
$total_transaksi = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as count FROM transaksi WHERE user_id = '$user_id'"))['count'];
$total_pengeluaran = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT SUM(total_harga) as total FROM transaksi WHERE user_id = '$user_id'"))['total'] ?? 0;

// Ambil transaksi terbaru
$query_transaksi = "SELECT * FROM transaksi WHERE user_id = '$user_id' ORDER BY tanggal DESC LIMIT 5";
$result_transaksi = mysqli_query($koneksi, $query_transaksi);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Customer</title>
    <link rel="stylesheet" href="../style.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
        }

        .customer-container {
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            width: 260px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: #ecf0f1;
            padding: 30px 20px;
            position: fixed;
            height: 100vh;
            overflow-y: auto;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.2);
        }

        .sidebar h3 {
            margin-top: 0;
            margin-bottom: 15px;
            font-size: 24px;
            border-bottom: 3px solid #ee7752;
            padding-bottom: 15px;
            color: #fff;
        }

        .sidebar p {
            font-size: 13px;
            opacity: 0.9;
            margin-bottom: 20px;
        }

        .sidebar ul {
            list-style: none;
            padding: 0;
        }

        .sidebar li {
            margin: 12px 0;
        }

        .sidebar a {
            color: #ecf0f1;
            text-decoration: none;
            display: block;
            padding: 12px 15px;
            border-radius: 6px;
            transition: all 0.3s;
            font-weight: 500;
            font-size: 14px;
        }

        .sidebar a:hover {
            background-color: rgba(255, 255, 255, 0.2);
            padding-left: 20px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .main-content {
            margin-left: 260px;
            flex: 1;
            padding: 30px;
            background: linear-gradient(to bottom, #f5f7fa 0%, #c3cfe2 100%);
        }

        .welcome-box {
            background: linear-gradient(135deg, #ee7752 0%, #e73c7e 50%, #23a6d5 100%);
            color: #fff;
            padding: 40px;
            border-radius: 12px;
            margin-bottom: 30px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.15);
            position: relative;
            overflow: hidden;
        }

        .welcome-box::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -10%;
            width: 300px;
            height: 300px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
        }

        .welcome-box h2 {
            margin-top: 0;
            font-size: 32px;
            position: relative;
            z-index: 1;
        }

        .welcome-box p {
            margin: 10px 0 0 0;
            opacity: 0.95;
            font-size: 16px;
            position: relative;
            z-index: 1;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: #fff;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
            text-align: center;
            transition: all 0.3s;
            border-left: 5px solid #ee7752;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
        }

        .stat-card h4 {
            margin: 0 0 12px 0;
            color: #666;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-weight: 600;
        }

        .stat-card .number {
            font-size: 36px;
            font-weight: 700;
            color: #ee7752;
            word-break: break-word;
        }

        h3 {
            font-size: 22px;
            color: #333;
            margin: 30px 0 20px 0;
            font-weight: 700;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: #fff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        }

        table th {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: #fff;
            padding: 15px;
            text-align: left;
            font-weight: 600;
            font-size: 14px;
        }

        table td {
            padding: 15px;
            border-bottom: 1px solid #f0f0f0;
            color: #333;
            font-size: 14px;
        }

        table tr:hover {
            background: #f9f9f9;
        }

        table tr:last-child td {
            border-bottom: none;
        }

        .status-badge {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
        }

        .status-pending {
            background: #fff3cd;
            color: #856404;
        }

        .status-dibayar {
            background: #d1ecf1;
            color: #0c5460;
        }

        .status-dikirim {
            background: #cce5ff;
            color: #004085;
        }

        .status-selesai {
            background: #d4edda;
            color: #155724;
        }

        /* Featured Products Section */
        .featured-section {
            margin-top: 40px;
        }

        .featured-products {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 15px;
            margin-bottom: 30px;
        }

        .product-card-mini {
            background: #fff;
            border-radius: 10px;
            padding: 12px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
            transition: all 0.3s;
            text-align: center;
        }

        .product-card-mini:hover {
            transform: translateY(-4px);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.12);
        }

        .product-card-mini img {
            width: 100%;
            height: 120px;
            object-fit: cover;
            border-radius: 8px;
            margin-bottom: 10px;
        }

        .product-card-mini h5 {
            font-size: 12px;
            color: #333;
            margin: 8px 0;
            min-height: 24px;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .product-card-mini .price {
            color: #ee7752;
            font-weight: 700;
            font-size: 13px;
            margin: 5px 0;
        }

        .product-card-mini .btn-small {
            background: linear-gradient(135deg, #ee7752 0%, #e73c7e 100%);
            color: #fff;
            padding: 6px 12px;
            border: none;
            border-radius: 4px;
            font-size: 11px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s;
            width: 100%;
            margin-top: 8px;
        }

        .product-card-mini .btn-small:hover {
            box-shadow: 0 4px 12px rgba(238, 119, 82, 0.3);
        }

        /* Quick Links */
        .quick-links {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
            gap: 15px;
            margin-bottom: 30px;
        }

        .quick-link {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: #fff;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
            text-decoration: none;
            transition: all 0.3s;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        }

        .quick-link:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.3);
        }

        .quick-link .icon {
            font-size: 32px;
            margin-bottom: 10px;
        }

        .quick-link span {
            font-size: 13px;
            font-weight: 600;
            display: block;
        }

        /* Empty State */
        .empty-state {
            background: #fff;
            padding: 40px;
            border-radius: 12px;
            text-align: center;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        }

        .empty-state-icon {
            font-size: 64px;
            margin-bottom: 15px;
        }

        .empty-state h4 {
            color: #333;
            margin: 15px 0;
        }

        .empty-state p {
            color: #999;
            margin-bottom: 20px;
        }

        /* NEW: Benefits Section */
        .benefits-section {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 15px;
            margin: 30px 0;
        }

        .benefit-card {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            color: #fff;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            transition: all 0.3s;
        }

        .benefit-card:nth-child(2) {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        }

        .benefit-card:nth-child(3) {
            background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
        }

        .benefit-card:nth-child(4) {
            background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
        }

        .benefit-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
        }

        .benefit-card .icon {
            font-size: 28px;
            margin-bottom: 10px;
        }

        .benefit-card h5 {
            font-size: 13px;
            margin: 0;
            font-weight: 600;
        }

        /* NEW: Achievement Badges */
        .achievement-section {
            background: #fff;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
            margin: 30px 0;
        }

        .achievement-section h4 {
            margin-top: 0;
            color: #333;
            font-size: 16px;
        }

        .achievements {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(100px, 1fr));
            gap: 12px;
        }

        .achievement {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: #fff;
            padding: 15px;
            border-radius: 8px;
            text-align: center;
            font-size: 11px;
            transition: all 0.3s;
        }

        .achievement:hover {
            transform: scale(1.05);
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
        }

        .achievement .badge-icon {
            font-size: 32px;
            margin-bottom: 5px;
        }

        /* NEW: Promotional Banner */
        .promo-banner {
            background: linear-gradient(135deg, #ee7752 0%, #e73c7e 50%, #23a6d5 100%);
            color: #fff;
            padding: 25px;
            border-radius: 12px;
            text-align: center;
            margin: 30px 0;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.15);
            position: relative;
            overflow: hidden;
        }

        .promo-banner::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -10%;
            width: 250px;
            height: 250px;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 50%;
        }

        .promo-banner h4 {
            margin: 0 0 10px 0;
            font-size: 18px;
            font-weight: 700;
            position: relative;
            z-index: 1;
        }

        .promo-banner p {
            margin: 0;
            font-size: 13px;
            position: relative;
            z-index: 1;
        }

        /* NEW: Order Status Progress */
        .order-status-progress {
            background: #fff;
            padding: 20px;
            border-radius: 10px;
            margin: 20px 0;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }

        .progress-steps {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin: 20px 0;
        }

        .step {
            flex: 1;
            text-align: center;
            position: relative;
        }

        .step-dot {
            width: 40px;
            height: 40px;
            margin: 0 auto 10px;
            border-radius: 50%;
            background: #ddd;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-weight: 600;
            font-size: 12px;
        }

        .step.active .step-dot {
            background: linear-gradient(135deg, #ee7752 0%, #e73c7e 100%);
        }

        .step.completed .step-dot {
            background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
        }

        .step-label {
            font-size: 11px;
            color: #666;
            font-weight: 500;
        }

        .step::after {
            content: '';
            position: absolute;
            top: 20px;
            left: 50%;
            right: -50%;
            height: 2px;
            background: #ddd;
            z-index: -1;
        }

        .step.completed::after {
            background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
        }

        .action-buttons {
            display: flex;
            gap: 12px;
            margin-top: 25px;
            flex-wrap: wrap;
        }

        .btn {
            display: inline-block;
            background: linear-gradient(135deg, #ee7752 0%, #e73c7e 100%);
            color: #fff;
            padding: 12px 28px;
            text-decoration: none;
            border-radius: 6px;
            font-weight: 600;
            font-size: 14px;
            transition: all 0.3s;
            border: none;
            cursor: pointer;
        }

        .btn:hover {
            box-shadow: 0 6px 20px rgba(238, 119, 82, 0.4);
            transform: translateY(-2px);
        }

        .btn-secondary {
            background: linear-gradient(135deg, #23a6d5 0%, #667eea 100%);
        }

        .btn-outline {
            background: transparent;
            border: 2px solid #ee7752;
            color: #ee7752;
        }

        .btn-outline:hover {
            background: #ee7752;
            color: #fff;
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
                position: relative;
                height: auto;
                padding: 20px;
            }
            .main-content {
                margin-left: 0;
                padding: 20px;
            }
            .stats {
                grid-template-columns: 1fr;
            }
            .featured-products {
                grid-template-columns: repeat(2, 1fr);
            }
            .quick-links {
                grid-template-columns: repeat(2, 1fr);
            }
        }
    </style>
</head>
<body>
    <div class="customer-container">
        <div class="sidebar">
            <h3>Customer Panel</h3>
            <p>Halo, <?php echo $_SESSION['nama']; ?></p>
            <ul>
                <li><a href="dashboard.php">Dashboard</a></li>
                <li><a href="profil.php">Profil Saya</a></li>
                <li><a href="pesanan.php">Pesanan Saya</a></li>
                <li><a href="../index.php">Belanja Lagi</a></li>
                <li><a href="../logout.php">Logout</a></li>
            </ul>
        </div>

        <div class="main-content">
            <div class="welcome-box">
                <h2>Selamat Datang, <?php echo $_SESSION['nama']; ?>!</h2>
                <p>Kelola pesanan Anda dan terus belanja produk-produk pilihan kami.</p>
            </div>

            <h3>Ringkasan Akun</h3>
            <div class="stats">
                <div class="stat-card">
                    <h4>Total Pesanan</h4>
                    <div class="number"><?php echo $total_transaksi; ?></div>
                </div>
                <div class="stat-card">
                    <h4>Total Belanja</h4>
                    <div class="number">Rp <?php echo number_format($total_pengeluaran, 0, ',', '.'); ?></div>
                </div>
            </div>

            <h3>Keuntungan Member</h3>
            <div class="benefits-section">
                <div class="benefit-card">
                    <div class="icon">🚚</div>
                    <h5>Gratis Ongkos Kirim</h5>
                </div>
                <div class="benefit-card">
                    <div class="icon">💰</div>
                    <h5>Cashback 5%</h5>
                </div>
                <div class="benefit-card">
                    <div class="icon">🎁</div>
                    <h5>Bonus Poin</h5>
                </div>
                <div class="benefit-card">
                    <div class="icon">⭐</div>
                    <h5>Member VIP</h5>
                </div>
            </div>

            <?php
            // Determine achievements based on purchase history
            $first_purchase = $total_transaksi >= 1;
            $loyal_customer = $total_pengeluaran >= 5000000;
            $superb_customer = $total_transaksi >= 5;
            ?>
            <div class="achievement-section">
                <h4>🏆 Badge Anda</h4>
                <div class="achievements">
                    <div class="achievement" title="Member Aktif">
                        <div class="badge-icon">👤</div>
                        <div>Member<br>Aktif</div>
                    </div>
                    <?php if($first_purchase): ?>
                    <div class="achievement" title="Pembeli Pertama">
                        <div class="badge-icon">🎯</div>
                        <div>Pembeli<br>Pertama</div>
                    </div>
                    <?php endif; ?>
                    <?php if($loyal_customer): ?>
                    <div class="achievement" title="Loyal Customer">
                        <div class="badge-icon">💎</div>
                        <div>Pelanggan<br>Setia</div>
                    </div>
                    <?php endif; ?>
                    <?php if($superb_customer): ?>
                    <div class="achievement" title="Superb Customer">
                        <div class="badge-icon">⭐</div>
                        <div>Superb<br>Customer</div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="promo-banner">
                <h4>🎉 Dapatkan Diskon Spesial Hari Ini!</h4>
                <p>Belanja sekarang dan hemat hingga 50% untuk produk pilihan. Jangan lewatkan kesempatan emas ini!</p>
            </div>

            <h3>Quick Links</h3>
            <div class="quick-links">
                <a href="profil.php" class="quick-link">
                    <div class="icon">👤</div>
                    <span>Edit Profil</span>
                </a>
                <a href="pesanan.php" class="quick-link">
                    <div class="icon">📋</div>
                    <span>Lihat Pesanan</span>
                </a>
                <a href="../produk.php" class="quick-link">
                    <div class="icon">👟</div>
                    <span>Belanja Produk</span>
                </a>
                <a href="../keranjang.php" class="quick-link">
                    <div class="icon">🛒</div>
                    <span>Keranjang</span>
                </a>
            </div>

            <h3>Pesanan Terbaru</h3>
            <table>
                <thead>
                    <tr>
                        <th>ID Pesanan</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if(mysqli_num_rows($result_transaksi) > 0){
                        while($row = mysqli_fetch_assoc($result_transaksi)){
                            $status_class = "status-" . str_replace(" ", "", strtolower($row['status']));
                            echo "<tr>";
                            echo "<td>#".$row['id']."</td>";
                            echo "<td>Rp ".number_format($row['total_harga'], 0, ',', '.')."</td>";
                            echo "<td><span class='status-badge $status_class'>".$row['status']."</span></td>";
                            echo "<td>".date('d M Y H:i', strtotime($row['tanggal']))."</td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='4' style='text-align: center;'><a href='../index.php'>Mulai berbelanja sekarang!</a></td></tr>";
                    }
                    ?>
                </tbody>
            </table>

            <div class="action-buttons">
                <a href="../index.php" class="btn">🛍️ Lanjut Belanja</a>
                <a href="pesanan.php" class="btn btn-secondary">📋 Lihat Semua Pesanan</a>
            </div>

            <div class="featured-section">
                <h3>Rekomendasi Untuk Anda</h3>
                <div class="featured-products">
                    <?php
                    $query_products = "SELECT * FROM produk ORDER BY RAND() LIMIT 6";
                    $result_products = mysqli_query($koneksi, $query_products);
                    
                    include '../image-mapping.php';
                    
                    if(mysqli_num_rows($result_products) > 0){
                        while($product = mysqli_fetch_assoc($result_products)){
                    ?>
                    <div class="product-card-mini">
                        <img src="<?php echo getProductImage($product['nama_produk']); ?>" alt="<?php echo $product['nama_produk']; ?>">
                        <h5><?php echo $product['nama_produk']; ?></h5>
                        <div class="price">Rp <?php echo number_format($product['harga'], 0, ',', '.'); ?></div>
                        <a href="../detail.php?id=<?php echo $product['id']; ?>" class="btn-small">Lihat Detail</a>
                    </div>
                    <?php
                        }
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
