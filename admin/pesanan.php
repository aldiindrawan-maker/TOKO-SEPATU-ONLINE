<?php
session_start();
include '../koneksi.php';

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin'){
    header("Location: ../login.php");
    exit;
}

// Proses update status pesanan
if(isset($_POST['update_status'])){
    $id_transaksi = $_POST['id_transaksi'];
    $status = $_POST['status'];

    $query = "UPDATE transaksi SET status='$status' WHERE id='$id_transaksi'";
    if(mysqli_query($koneksi, $query)){
        $success = "Status pesanan berhasil diperbarui!";
    } else {
        $error = "Error: " . mysqli_error($koneksi);
    }
}

// Proses hapus pesanan
if(isset($_GET['hapus'])){
    $id = $_GET['hapus'];
    $query = "DELETE FROM transaksi WHERE id='$id'";
    if(mysqli_query($koneksi, $query)){
        $success = "Pesanan berhasil dihapus!";
    } else {
        $error = "Error: " . mysqli_error($koneksi);
    }
}

// Ambil semua transaksi
$query_transaksi = "SELECT t.*, u.nama, u.email FROM transaksi t JOIN users u ON t.user_id = u.id ORDER BY t.tanggal DESC";
$result_transaksi = mysqli_query($koneksi, $query_transaksi);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Pesanan - Admin</title>
    <link rel="stylesheet" href="../style.css">
    <style>
        .admin-container {
            display: flex;
            min-height: 100vh;
        }
        .sidebar {
            width: 250px;
            background-color: #2c3e50;
            color: #ecf0f1;
            padding: 20px;
            position: fixed;
            height: 100vh;
            overflow-y: auto;
        }
        .sidebar h3 {
            margin-top: 0;
            border-bottom: 2px solid #e8491d;
            padding-bottom: 10px;
        }
        .sidebar ul {
            list-style: none;
            padding: 0;
        }
        .sidebar li {
            margin: 15px 0;
        }
        .sidebar a {
            color: #ecf0f1;
            text-decoration: none;
            display: block;
            padding: 10px;
            border-radius: 5px;
        }
        .sidebar a:hover {
            background-color: #e8491d;
        }
        .main-content {
            margin-left: 250px;
            flex: 1;
            padding: 20px;
        }
        .message {
            padding: 10px;
            margin-bottom: 20px;
            border-radius: 5px;
        }
        .success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            background: #fff;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        table th, table td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: left;
        }
        table th {
            background-color: #2c3e50;
            color: #fff;
        }
        .status-badge {
            padding: 5px 10px;
            border-radius: 3px;
            font-size: 12px;
            font-weight: bold;
        }
        .status-pending {
            background: #ffc107;
            color: #000;
        }
        .status-dibayar {
            background: #17a2b8;
            color: #fff;
        }
        .status-dikirim {
            background: #007bff;
            color: #fff;
        }
        .status-selesai {
            background: #28a745;
            color: #fff;
        }
        .action-form {
            display: flex;
            gap: 5px;
            align-items: center;
        }
        .action-form select,
        .action-form button {
            padding: 5px 10px;
            border: 1px solid #ddd;
            border-radius: 3px;
        }
        .action-form button {
            background: #28a745;
            color: #fff;
            cursor: pointer;
            border: none;
        }
        .btn-hapus {
            background: #dc3545;
            color: #fff;
            padding: 5px 10px;
            border: none;
            border-radius: 3px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }
    </style>
</head>
<body>
    <div class="admin-container">
        <div class="sidebar">
            <h3>Admin Panel</h3>
            <p>Halo, <?php echo $_SESSION['nama']; ?></p>
            <ul>
                <li><a href="dashboard.php">Dashboard</a></li>
                <li><a href="produk.php">Kelola Produk</a></li>
                <li><a href="pesanan.php">Kelola Pesanan</a></li>
                <li><a href="pelanggan.php">Daftar Pelanggan</a></li>
                <li><a href="../logout.php">Logout</a></li>
            </ul>
        </div>

        <div class="main-content">
            <h2>Kelola Pesanan</h2>

            <?php if(isset($success)): ?>
                <div class="message success"><?php echo $success; ?></div>
            <?php endif; ?>
            <?php if(isset($error)): ?>
                <div class="message error"><?php echo $error; ?></div>
            <?php endif; ?>

            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Pelanggan</th>
                        <th>Email</th>
                        <th>Total Harga</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if(mysqli_num_rows($result_transaksi) > 0){
                        while($row = mysqli_fetch_assoc($result_transaksi)){
                            $status_class = "status-" . str_replace(" ", "", strtolower($row['status']));
                            echo "<tr>";
                            echo "<td>#".$row['id']."</td>";
                            echo "<td>".$row['nama']."</td>";
                            echo "<td>".$row['email']."</td>";
                            echo "<td>Rp ".number_format($row['total_harga'], 0, ',', '.')."</td>";
                            echo "<td><span class='status-badge $status_class'>".$row['status']."</span></td>";
                            echo "<td>".date('d M Y H:i', strtotime($row['tanggal']))."</td>";
                            echo "<td>";
                            echo "<form action='' method='post' class='action-form'>";
                            echo "<input type='hidden' name='id_transaksi' value='".$row['id']."'>";
                            echo "<select name='status'>";
                            echo "<option value='pending' ".($row['status'] == 'pending' ? 'selected' : '').">Pending</option>";
                            echo "<option value='dibayar' ".($row['status'] == 'dibayar' ? 'selected' : '').">Dibayar</option>";
                            echo "<option value='dikirim' ".($row['status'] == 'dikirim' ? 'selected' : '').">Dikirim</option>";
                            echo "<option value='selesai' ".($row['status'] == 'selesai' ? 'selected' : '').">Selesai</option>";
                            echo "</select>";
                            echo "<button type='submit' name='update_status'>Update</button>";
                            echo "</form>";
                            echo "<a href='pesanan.php?hapus=".$row['id']."' class='btn-hapus' onclick='return confirm(\"Yakin hapus?\")'>Hapus</a>";
                            echo "</td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='7'>Belum ada pesanan</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
