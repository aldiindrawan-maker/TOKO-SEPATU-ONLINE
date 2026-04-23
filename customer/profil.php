<?php
session_start();
include '../koneksi.php';

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'customer'){
    header("Location: ../login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Ambil data pelanggan
$query_user = "SELECT * FROM users WHERE id = '$user_id'";
$result_user = mysqli_query($koneksi, $query_user);
$user = mysqli_fetch_assoc($result_user);

// Proses update profil
if(isset($_POST['update_profil'])){
    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    if(!empty($password)){
        $query = "UPDATE users SET nama='$nama', email='$email', password='$password' WHERE id='$user_id'";
    } else {
        $query = "UPDATE users SET nama='$nama', email='$email' WHERE id='$user_id'";
    }

    if(mysqli_query($koneksi, $query)){
        $_SESSION['nama'] = $nama;
        $success = "✅ Profil berhasil diperbarui!";
        // Refresh data user
        $result_user = mysqli_query($koneksi, "SELECT * FROM users WHERE id = '$user_id'");
        $user = mysqli_fetch_assoc($result_user);
    } else {
        $error = "❌ Error: " . mysqli_error($koneksi);
    }
}

// Hitung total transaksi pelanggan
$total_transaksi = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as count FROM transaksi WHERE user_id = '$user_id'"))['count'];
$total_pengeluaran = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT SUM(total_harga) as total FROM transaksi WHERE user_id = '$user_id'"))['total'] ?? 0;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil - Customer</title>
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

        .form-container {
            background: #fff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
            max-width: 500px;
        }

        .form-container h3 {
            font-size: 20px;
            margin-bottom: 25px;
            color: #333;
            font-weight: 700;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            font-weight: 600;
            margin-bottom: 8px;
            color: #333;
            font-size: 14px;
        }

        .form-group input {
            width: 100%;
            padding: 12px;
            border: 2px solid #e0e0e0;
            border-radius: 6px;
            font-size: 14px;
            transition: border-color 0.3s;
            box-sizing: border-box;
        }

        .form-group input:focus {
            outline: none;
            border-color: #ee7752;
            box-shadow: 0 0 0 3px rgba(238, 119, 82, 0.1);
        }

        button[type="submit"] {
            background: linear-gradient(135deg, #ee7752 0%, #e73c7e 100%);
            color: #fff;
            padding: 12px 30px;
            border: none;
            border-radius: 6px;
            font-weight: 700;
            font-size: 14px;
            cursor: pointer;
            transition: all 0.3s;
            width: 100%;
        }

        button[type="submit"]:hover {
            box-shadow: 0 6px 20px rgba(238, 119, 82, 0.4);
            transform: translateY(-2px);
        }

        .message {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 6px;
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
            .form-container {
                max-width: 100%;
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
            <h2>Profil Saya</h2>

            <?php if(isset($success)): ?>
                <div class="message success"><?php echo $success; ?></div>
            <?php endif; ?>
            <?php if(isset($error)): ?>
                <div class="message error"><?php echo $error; ?></div>
            <?php endif; ?>

            <div class="stats">
                <div class="stat-card">
                    <h4>Total Transaksi</h4>
                    <div class="number"><?php echo $total_transaksi; ?></div>
                </div>
                <div class="stat-card">
                    <h4>Total Pengeluaran</h4>
                    <div class="number">Rp <?php echo number_format($total_pengeluaran, 0, ',', '.'); ?></div>
                </div>
            </div>

            <div class="form-container">
                <h3>Edit Profil</h3>
                <form action="" method="post">
                    <div class="form-group">
                        <label for="nama">Nama Lengkap</label>
                        <input type="text" id="nama" name="nama" value="<?php echo $user['nama']; ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" value="<?php echo $user['email']; ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="password">Password Baru (Kosongkan jika tidak ingin mengubah)</label>
                        <input type="password" id="password" name="password">
                    </div>

                    <div class="form-group">
                        <button type="submit" name="update_profil">Perbarui Profil</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
