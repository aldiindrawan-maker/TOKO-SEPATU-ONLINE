<?php
session_start();
include '../koneksi.php';

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'customer'){
    header("Location: ../login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Ambil semua transaksi customer
$query_transaksi = "SELECT * FROM transaksi WHERE user_id = '$user_id' ORDER BY tanggal DESC";
$result_transaksi = mysqli_query($koneksi, $query_transaksi);

// Hitung statistik
$total_transaksi = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as count FROM transaksi WHERE user_id = '$user_id'"))['count'];
$total_pengeluaran = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT SUM(total_harga) as total FROM transaksi WHERE user_id = '$user_id'"))['total'] ?? 0;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesanan Saya - Customer</title>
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
        }

        .main-content {
            margin-left: 260px;
            flex: 1;
            padding: 30px;
            background: linear-gradient(to bottom, #f5f7fa 0%, #c3cfe2 100%);
        }

        h2 {
            font-size: 28px;
            color: #333;
            margin-bottom: 25px;
            font-weight: 700;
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
            font-size: 32px;
            font-weight: 700;
            color: #ee7752;
        }

        .order-card {
            background: #fff;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
            margin-bottom: 20px;
            transition: all 0.3s;
        }

        .order-card:hover {
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.12);
            transform: translateY(-2px);
        }

        .order-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 2px solid #ee7752;
            padding-bottom: 15px;
            margin-bottom: 15px;
        }

        .order-header h4 {
            margin: 0;
            color: #333;
            font-size: 16px;
        }

        .order-header p {
            margin: 5px 0 0 0;
            color: #999;
            font-size: 12px;
        }

        .status-badge {
            padding: 6px 16px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 12px;
            text-transform: capitalize;
            letter-spacing: 0.5px;
        }

        .status-pending {
            background: #fff3cd;
            color: #856404;
            border: 1px solid #ffc107;
        }

        .status-dibayar {
            background: #cfe2ff;
            color: #084298;
            border: 1px solid #0d6efd;
        }

        .status-dikirim {
            background: #d1ecf1;
            color: #0c5460;
            border: 1px solid #17a2b8;
        }

        .status-selesai {
            background: #d4edda;
            color: #155724;
            border: 1px solid #28a745;
        }

        .order-items {
            margin: 15px 0;
        }

        .order-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 0;
            border-bottom: 1px solid #f0f0f0;
        }

        .order-item:last-child {
            border-bottom: none;
        }

        .order-item strong {
            color: #333;
            font-size: 14px;
        }

        .order-item small {
            color: #999;
            font-size: 12px;
            display: block;
            margin-top: 4px;
        }

        .order-total {
            display: flex;
            justify-content: space-between;
            font-weight: 700;
            font-size: 16px;
            margin-top: 15px;
            padding-top: 15px;
            border-top: 2px solid #ee7752;
            color: #ee7752;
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
            .order-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 10px;
            }
            .status-badge {
                align-self: flex-end;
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
            <h2>Pesanan Saya</h2>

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

            <?php
            if(mysqli_num_rows($result_transaksi) > 0){
                while($transaksi = mysqli_fetch_assoc($result_transaksi)){
                    $status_class = "status-" . str_replace(" ", "", strtolower($transaksi['status']));
            ?>
            <div class="order-card">
                <div class="order-header">
                    <div>
                        <h4 style="margin: 0;">Pesanan #<?php echo $transaksi['id']; ?></h4>
                        <p style="margin: 5px 0 0 0; color: #666; font-size: 12px;">
                            <?php echo date('d M Y H:i', strtotime($transaksi['tanggal'])); ?>
                        </p>
                    </div>
                    <span class="status-badge <?php echo $status_class; ?>">
                        <?php echo ucfirst($transaksi['status']); ?>
                    </span>
                </div>

                <div class="order-items">
                    <?php
                    $query_detail = "SELECT dt.*, p.nama_produk FROM detail_transaksi dt 
                                     JOIN produk p ON dt.produk_id = p.id 
                                     WHERE dt.transaksi_id = '".$transaksi['id']."'";
                    $result_detail = mysqli_query($koneksi, $query_detail);

                    while($detail = mysqli_fetch_assoc($result_detail)){
                        $subtotal = $detail['harga'] * $detail['jumlah'];
                        echo "<div class='order-item'>";
                        echo "<div>";
                        echo "<strong>".$detail['nama_produk']."</strong><br>";
                        echo "<small>".$detail['jumlah']." x Rp ".number_format($detail['harga'], 0, ',', '.')."</small>";
                        echo "</div>";
                        echo "<div>Rp ".number_format($subtotal, 0, ',', '.')."</div>";
                        echo "</div>";
                    }
                    ?>
                </div>

                <div class="order-total">
                    <span>Total:</span>
                    <span>Rp <?php echo number_format($transaksi['total_harga'], 0, ',', '.'); ?></span>
                </div>
            </div>
            <?php
                }
            } else {
                echo "<div class='order-card' style='text-align: center;'>";
                echo "<p style='color: #666;'>Anda belum memiliki pesanan. <a href='../index.php'>Mulai berbelanja sekarang!</a></p>";
                echo "</div>";
            }
            ?>
        </div>
    </div>
</body>
</html>
