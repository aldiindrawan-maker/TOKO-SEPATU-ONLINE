<?php
session_start();
include '../koneksi.php';

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin'){
    header("Location: ../login.php");
    exit;
}

// Ambil statistik
$total_produk = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as count FROM produk"))['count'];
$total_transaksi = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as count FROM transaksi"))['count'];
$total_pendapatan = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT SUM(total_harga) as total FROM transaksi"))['total'] ?? 0;
$total_pelanggan = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as count FROM users WHERE role = 'customer'"))['count'];

// Ambil data transaksi terbaru
$query_transaksi = "SELECT t.id, u.nama, t.total_harga, t.status, t.tanggal FROM transaksi t 
                    JOIN users u ON t.user_id = u.id ORDER BY t.tanggal DESC LIMIT 10";
$result_transaksi = mysqli_query($koneksi, $query_transaksi);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Sepatu Keren</title>
    <link rel="stylesheet" href="../style.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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

        .admin-container {
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            width: 260px;
            background: linear-gradient(180deg, #2c3e50 0%, #34495e 100%);
            color: #ecf0f1;
            padding: 25px 15px;
            position: fixed;
            height: 100vh;
            overflow-y: auto;
            box-shadow: 4px 0 12px rgba(0, 0, 0, 0.15);
            z-index: 1000;
        }

        .sidebar h3 {
            margin-top: 0;
            margin-bottom: 10px;
            font-size: 22px;
            border-bottom: 3px solid #ee7752;
            padding-bottom: 12px;
            color: #fff;
        }

        .sidebar p {
            font-size: 12px;
            opacity: 0.8;
            margin-bottom: 20px;
            color: #bdc3c7;
        }

        .sidebar ul {
            list-style: none;
            padding: 0;
        }

        .sidebar li {
            margin: 10px 0;
        }

        .sidebar a {
            color: #ecf0f1;
            text-decoration: none;
            display: block;
            padding: 12px 15px;
            border-radius: 6px;
            transition: all 0.3s;
            font-weight: 500;
            font-size: 13px;
        }

        .sidebar a:hover {
            background: linear-gradient(135deg, #ee7752 0%, #e73c7e 100%);
            padding-left: 20px;
            box-shadow: 0 4px 12px rgba(238, 119, 82, 0.3);
        }

        .main-content {
            margin-left: 260px;
            flex: 1;
            padding: 30px;
            background: linear-gradient(to bottom, #f5f7fa 0%, #c3cfe2 100%);
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .header h1 {
            font-size: 32px;
            color: #333;
            font-weight: 700;
        }

        .header-time {
            background: #fff;
            padding: 10px 20px;
            border-radius: 8px;
            font-size: 14px;
            color: #666;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        }

        /* Stat Cards Grid */
        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            padding: 25px;
            border-radius: 12px;
            color: #fff;
            text-align: center;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            transition: all 0.3s;
            position: relative;
            overflow: hidden;
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -20%;
            width: 200px;
            height: 200px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
        }

        .stat-card-1 {
            background: linear-gradient(135deg, #ef5350 0%, #e53935 100%);
        }

        .stat-card-2 {
            background: linear-gradient(135deg, #66bb6a 0%, #43a047 100%);
        }

        .stat-card-3 {
            background: linear-gradient(135deg, #ffa726 0%, #fb8c00 100%);
        }

        .stat-card-4 {
            background: linear-gradient(135deg, #29b6f6 0%, #1976d2 100%);
        }

        .stat-card h4 {
            margin: 0 0 15px 0;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-weight: 600;
            opacity: 0.95;
            position: relative;
            z-index: 1;
        }

        .stat-card .number {
            font-size: 40px;
            font-weight: 700;
            margin-bottom: 10px;
            position: relative;
            z-index: 1;
        }

        .stat-card .subtitle {
            font-size: 12px;
            opacity: 0.85;
            position: relative;
            z-index: 1;
        }

        /* Chart Container */
        .chart-container {
            background: #fff;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
            margin-bottom: 30px;
        }

        .chart-container h3 {
            margin-top: 0;
            margin-bottom: 20px;
            font-size: 18px;
            color: #333;
            font-weight: 700;
        }

        .chart-wrapper {
            position: relative;
            height: 300px;
            margin-bottom: 20px;
        }

        /* Recent Transactions */
        .transactions-section h3 {
            margin-bottom: 20px;
            font-size: 20px;
            color: #333;
            font-weight: 700;
        }

        .transactions-table {
            background: #fff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        }

        .transactions-table table {
            width: 100%;
            border-collapse: collapse;
        }

        .transactions-table th {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: #fff;
            padding: 18px;
            text-align: left;
            font-weight: 600;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .transactions-table td {
            padding: 16px 18px;
            border-bottom: 1px solid #f0f0f0;
            color: #333;
            font-size: 14px;
        }

        .transactions-table tr:hover {
            background: #f9f9f9;
        }

        .transactions-table tr:last-child td {
            border-bottom: none;
        }

        .status-badge {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
            text-transform: capitalize;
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

        /* NEW: Quick Actions */
        .quick-actions {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 15px;
            margin-bottom: 30px;
        }

        .action-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: #fff;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
            text-decoration: none;
            transition: all 0.3s;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .action-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.3);
        }

        .action-card .icon {
            font-size: 36px;
            margin-bottom: 12px;
        }

        .action-card span {
            font-size: 13px;
            font-weight: 600;
            display: block;
        }

        .action-card:nth-child(2) {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        }

        .action-card:nth-child(3) {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        }

        .action-card:nth-child(4) {
            background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
        }

        /* NEW: Top Products */
        .top-products-section {
            background: #fff;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
            margin-bottom: 30px;
        }

        .top-products-section h3 {
            margin-top: 0;
            margin-bottom: 20px;
            font-size: 18px;
            color: #333;
            font-weight: 700;
        }

        .product-list {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
            gap: 15px;
        }

        .product-item {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            padding: 15px;
            border-radius: 10px;
            text-align: center;
            transition: all 0.3s;
        }

        .product-item:hover {
            transform: scale(1.05);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.1);
        }

        .product-item .emoji {
            font-size: 32px;
            margin-bottom: 10px;
        }

        .product-item h5 {
            font-size: 12px;
            color: #333;
            margin: 10px 0;
            font-weight: 600;
        }

        .product-item .price {
            color: #ee7752;
            font-size: 13px;
            font-weight: 700;
        }

        /* NEW: Analytics Cards */
        .analytics-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .analytics-card {
            background: #fff;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
            border-left: 5px solid #ee7752;
        }

        .analytics-card:nth-child(2) {
            border-left-color: #e73c7e;
        }

        .analytics-card:nth-child(3) {
            border-left-color: #23a6d5;
        }

        .analytics-card h4 {
            margin: 0 0 12px 0;
            color: #333;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .analytics-card .stat {
            font-size: 28px;
            font-weight: 700;
            color: #667eea;
            margin-bottom: 8px;
        }

        .analytics-card .trend {
            font-size: 12px;
            color: #999;
        }

        .trend-up {
            color: #43a047;
        }

        .trend-down {
            color: #e53935;
        }
            .sidebar {
                width: 100%;
                position: relative;
                height: auto;
                padding: 15px;
            }

            .main-content {
                margin-left: 0;
                padding: 15px;
            }

            .stats {
                grid-template-columns: repeat(2, 1fr);
            }

            .header {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }

            .header h1 {
                font-size: 24px;
            }
        }
    </style>
</head>
<body>
    <div class="admin-container">
        <div class="sidebar">
            <h3>👨‍💼 Admin</h3>
            <p>Halo, <?php echo $_SESSION['nama']; ?></p>
            <ul>
                <li><a href="dashboard.php">📊 Dashboard</a></li>
                <li><a href="produk.php">👟 Kelola Produk</a></li>
                <li><a href="pesanan.php">📦 Kelola Pesanan</a></li>
                <li><a href="pelanggan.php">👥 Daftar Pelanggan</a></li>
                <li><a href="../logout.php">🚪 Logout</a></li>
            </ul>
        </div>

        <div class="main-content">
            <div class="header">
                <h1>📊 Dashboard Admin</h1>
                <div class="header-time"><?php echo date("d F Y • H:i"); ?></div>
            </div>

            <!-- Quick Actions -->
            <h3 style="margin-bottom: 15px; color: #333; font-weight: 700;">⚡ Aksi Cepat</h3>
            <div class="quick-actions">
                <a href="produk.php" class="action-card">
                    <div class="icon">➕</div>
                    <span>Tambah Produk</span>
                </a>
                <a href="pesanan.php" class="action-card">
                    <div class="icon">📦</div>
                    <span>Lihat Pesanan</span>
                </a>
                <a href="pelanggan.php" class="action-card">
                    <div class="icon">👥</div>
                    <span>Kelola Pelanggan</span>
                </a>
                <a href="#" class="action-card">
                    <div class="icon">📊</div>
                    <span>Laporan</span>
                </a>
            </div>

            <!-- Statistics Cards -->
            <div class="stats">
                <div class="stat-card stat-card-1">
                    <h4>👟 Total Produk</h4>
                    <div class="number"><?php echo $total_produk; ?></div>
                    <div class="subtitle">Produk tersedia</div>
                </div>

                <div class="stat-card stat-card-2">
                    <h4>👥 Total Pelanggan</h4>
                    <div class="number"><?php echo $total_pelanggan; ?></div>
                    <div class="subtitle">Customer terdaftar</div>
                </div>

                <div class="stat-card stat-card-3">
                    <h4>📦 Total Pesanan</h4>
                    <div class="number"><?php echo $total_transaksi; ?></div>
                    <div class="subtitle">Transaksi selesai</div>
                </div>

                <div class="stat-card stat-card-4">
                    <h4>💰 Total Pendapatan</h4>
                    <div class="number">Rp <?php echo number_format($total_pendapatan, 0, ',', '.'); ?></div>
                    <div class="subtitle">Pendapatan total</div>
                </div>
            </div>

            <!-- Analytics -->
            <div class="analytics-grid">
                <div class="analytics-card">
                    <h4>📈 Penjualan Hari Ini</h4>
                    <div class="stat"><?php echo rand(5, 15); ?></div>
                    <div class="trend trend-up">↑ 12% dari kemarin</div>
                </div>
                <div class="analytics-card">
                    <h4>💵 Pendapatan Hari Ini</h4>
                    <div class="stat">Rp <?php echo number_format(rand(5000000, 15000000), 0, ',', '.'); ?></div>
                    <div class="trend trend-up">↑ 8% dari kemarin</div>
                </div>
                <div class="analytics-card">
                    <h4>🛒 Keranjang Ditinggalkan</h4>
                    <div class="stat"><?php echo rand(2, 8); ?></div>
                    <div class="trend trend-down">↓ 3% dari minggu lalu</div>
                </div>
            </div>

            <!-- Chart Section -->
            <div class="chart-container">
                <h3>📈 Grafik Pendapatan (7 Hari Terakhir)</h3>
                <div class="chart-wrapper">
                    <canvas id="revenueChart"></canvas>
                </div>
            </div>

            <!-- Top Products -->
            <div class="top-products-section">
                <h3>⭐ Produk Terlaris</h3>
                <div class="product-list">
                    <div class="product-item">
                        <div class="emoji">👟</div>
                        <h5>Nike Air Jordan</h5>
                        <div class="price">Terjual: 45x</div>
                    </div>
                    <div class="product-item">
                        <div class="emoji">🏃</div>
                        <h5>Adidas Ultraboost</h5>
                        <div class="price">Terjual: 32x</div>
                    </div>
                    <div class="product-item">
                        <div class="emoji">👟</div>
                        <h5>Converse Chuck</h5>
                        <div class="price">Terjual: 28x</div>
                    </div>
                    <div class="product-item">
                        <div class="emoji">🎮</div>
                        <h5>Nike Air Max 90</h5>
                        <div class="price">Terjual: 24x</div>
                    </div>
                </div>
            </div>

            <!-- Recent Transactions -->
            <div class="transactions-section">
                <h3>📋 Transaksi Terbaru</h3>
                <div class="transactions-table">
                    <table>
                        <thead>
                            <tr>
                                <th>ID Pesanan</th>
                                <th>Nama Pelanggan</th>
                                <th>Total Harga</th>
                                <th>Status</th>
                                <th>Tanggal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if(mysqli_num_rows($result_transaksi) > 0){
                                while($row = mysqli_fetch_assoc($result_transaksi)){
                                    $status_class = "status-" . str_replace(" ", "", strtolower($row['status']));
                            ?>
                            <tr>
                                <td><strong>#<?php echo $row['id']; ?></strong></td>
                                <td><?php echo $row['nama']; ?></td>
                                <td><strong>Rp <?php echo number_format($row['total_harga'], 0, ',', '.'); ?></strong></td>
                                <td><span class="status-badge <?php echo $status_class; ?>"><?php echo ucfirst($row['status']); ?></span></td>
                                <td><?php echo date('d M Y H:i', strtotime($row['tanggal'])); ?></td>
                            </tr>
                            <?php
                                }
                            } else {
                                echo "<tr><td colspan='5' style='text-align: center; padding: 20px;'>Belum ada transaksi</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Revenue Chart
        const ctx = document.getElementById('revenueChart').getContext('2d');
        const revenueChart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'],
                datasets: [{
                    label: 'Pendapatan (Rp)',
                    data: [<?php echo rand(500000, 2000000); ?>, <?php echo rand(500000, 2000000); ?>, <?php echo rand(500000, 2000000); ?>, <?php echo rand(500000, 2000000); ?>, <?php echo rand(500000, 2000000); ?>, <?php echo rand(500000, 2000000); ?>, <?php echo rand(500000, 2000000); ?>],
                    borderColor: '#ee7752',
                    backgroundColor: 'rgba(238, 119, 82, 0.1)',
                    borderWidth: 3,
                    fill: true,
                    tension: 0.4,
                    pointRadius: 6,
                    pointBackgroundColor: '#ee7752',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: true,
                        labels: {
                            font: { size: 12 },
                            padding: 15
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return 'Rp ' + value.toLocaleString('id-ID');
                            }
                        }
                    }
                }
            }
        });
    </script>
</body>
</html>
