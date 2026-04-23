<?php
session_start();
include '../koneksi.php';

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin'){
    header("Location: ../login.php");
    exit;
}

// Proses tambah produk
if(isset($_POST['tambah'])){
    $nama = $_POST['nama_produk'];
    $harga = $_POST['harga'];
    $deskripsi = $_POST['deskripsi'];
    $stok = $_POST['stok'];
    $gambar = '';

    // Handle upload gambar
    if(isset($_FILES['file_gambar']) && $_FILES['file_gambar']['error'] == UPLOAD_ERR_OK){
        $file = $_FILES['file_gambar'];
        $allowed_types = array('image/jpeg', 'image/png', 'image/gif', 'image/webp');
        
        if(!in_array($file['type'], $allowed_types)){
            $error = "Tipe file tidak didukung! Gunakan JPG, PNG, GIF, atau WEBP.";
        } else if($file['size'] > 5000000){ // 5MB max
            $error = "Ukuran file terlalu besar! Maksimal 5MB.";
        } else {
            // Buat folder img jika belum ada
            $upload_dir = '../img/';
            if(!is_dir($upload_dir)){
                mkdir($upload_dir, 0777, true);
            }
            
            // Generate nama file unik
            $file_ext = pathinfo($file['name'], PATHINFO_EXTENSION);
            $new_filename = 'product_' . time() . '_' . rand(1000, 9999) . '.' . $file_ext;
            $file_path = $upload_dir . $new_filename;
            
            // Move file
            if(move_uploaded_file($file['tmp_name'], $file_path)){
                $gambar = 'img/' . $new_filename;
            } else {
                $error = "Gagal memindahkan file!";
            }
        }
    }

    if(!isset($error)){
        $query = "INSERT INTO produk (nama_produk, harga, deskripsi, gambar, stok) VALUES ('$nama', '$harga', '$deskripsi', '$gambar', '$stok')";
        if(mysqli_query($koneksi, $query)){
            $success = "Produk berhasil ditambahkan!";
        } else {
            $error = "Error: " . mysqli_error($koneksi);
        }
    }
}

// Proses edit produk
if(isset($_POST['edit'])){
    $id = $_POST['id'];
    $nama = $_POST['nama_produk'];
    $harga = $_POST['harga'];
    $deskripsi = $_POST['deskripsi'];
    $stok = $_POST['stok'];
    
    // Ambil gambar lama dari database
    $old_result = mysqli_query($koneksi, "SELECT gambar FROM produk WHERE id='$id'");
    $old_data = mysqli_fetch_assoc($old_result);
    $gambar = $old_data['gambar'];

    // Handle upload gambar baru
    if(isset($_FILES['file_gambar']) && $_FILES['file_gambar']['error'] == UPLOAD_ERR_OK){
        $file = $_FILES['file_gambar'];
        $allowed_types = array('image/jpeg', 'image/png', 'image/gif', 'image/webp');
        
        if(!in_array($file['type'], $allowed_types)){
            $error = "Tipe file tidak didukung! Gunakan JPG, PNG, GIF, atau WEBP.";
        } else if($file['size'] > 5000000){ // 5MB max
            $error = "Ukuran file terlalu besar! Maksimal 5MB.";
        } else {
            // Buat folder img jika belum ada
            $upload_dir = '../img/';
            if(!is_dir($upload_dir)){
                mkdir($upload_dir, 0777, true);
            }
            
            // Generate nama file unik
            $file_ext = pathinfo($file['name'], PATHINFO_EXTENSION);
            $new_filename = 'product_' . time() . '_' . rand(1000, 9999) . '.' . $file_ext;
            $file_path = $upload_dir . $new_filename;
            
            // Move file baru
            if(move_uploaded_file($file['tmp_name'], $file_path)){
                // Hapus gambar lama jika ada
                if(!empty($old_data['gambar']) && file_exists($old_data['gambar'])){
                    unlink($old_data['gambar']);
                }
                $gambar = 'img/' . $new_filename;
            } else {
                $error = "Gagal memindahkan file!";
            }
        }
    }

    if(!isset($error)){
        $query = "UPDATE produk SET nama_produk='$nama', harga='$harga', deskripsi='$deskripsi', gambar='$gambar', stok='$stok' WHERE id='$id'";
        if(mysqli_query($koneksi, $query)){
            $success = "Produk berhasil diperbarui!";
            $produk_edit = null; // Clear edit mode
        } else {
            $error = "Error: " . mysqli_error($koneksi);
        }
    }
}

// Proses hapus produk
if(isset($_GET['hapus'])){
    $id = $_GET['hapus'];
    $query = "DELETE FROM produk WHERE id='$id'";
    if(mysqli_query($koneksi, $query)){
        $success = "Produk berhasil dihapus!";
    } else {
        $error = "Error: " . mysqli_error($koneksi);
    }
}

// Ambil produk untuk edit
$produk_edit = null;
if(isset($_GET['edit'])){
    $id = $_GET['edit'];
    $result = mysqli_query($koneksi, "SELECT * FROM produk WHERE id='$id'");
    $produk_edit = mysqli_fetch_assoc($result);
}

// Ambil semua produk
$query_produk = "SELECT * FROM produk";
$result_produk = mysqli_query($koneksi, $query_produk);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Produk - Admin</title>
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
        .form-container {
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }
        .form-group {
            margin-bottom: 15px;
        }
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 10px;
            box-sizing: border-box;
            border: 1px solid #ddd;
            border-radius: 5px;
        }
        .btn-group {
            display: flex;
            gap: 10px;
        }
        .btn-group button {
            padding: 10px 20px;
            background: #333;
            color: #fff;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        .btn-group button:hover {
            background: #e8491d;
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
        }
        table th, table td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }
        table th {
            background-color: #f2f2f2;
        }
        .action-btn {
            padding: 5px 10px;
            margin: 0 5px;
            border: none;
            border-radius: 3px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }
        .btn-edit {
            background: #007bff;
            color: #fff;
        }
        .btn-hapus {
            background: #dc3545;
            color: #fff;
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
            <h2><?php echo $produk_edit ? "Edit Produk" : "Tambah Produk"; ?></h2>

            <?php if(isset($success)): ?>
                <div class="message success"><?php echo $success; ?></div>
            <?php endif; ?>
            <?php if(isset($error)): ?>
                <div class="message error"><?php echo $error; ?></div>
            <?php endif; ?>

            <div class="form-container">
                <form action="" method="post" enctype="multipart/form-data">
                    <?php if($produk_edit): ?>
                        <input type="hidden" name="id" value="<?php echo $produk_edit['id']; ?>">
                    <?php endif; ?>

                    <div class="form-group">
                        <label for="nama_produk">Nama Produk</label>
                        <input type="text" id="nama_produk" name="nama_produk" value="<?php echo $produk_edit ? $produk_edit['nama_produk'] : ''; ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="harga">Harga</label>
                        <input type="number" id="harga" name="harga" value="<?php echo $produk_edit ? $produk_edit['harga'] : ''; ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="deskripsi">Deskripsi</label>
                        <textarea id="deskripsi" name="deskripsi" rows="4"><?php echo $produk_edit ? $produk_edit['deskripsi'] : ''; ?></textarea>
                    </div>

                    <div class="form-group">
                        <label for="file_gambar">Upload Gambar Produk</label>
                        <input type="file" id="file_gambar" name="file_gambar" accept="image/*">
                        <small style="color: #666;">Format: JPG, PNG, GIF, WEBP | Maksimal: 5MB</small>
                        <?php if($produk_edit && !empty($produk_edit['gambar']) && file_exists($produk_edit['gambar'])): ?>
                            <div style="margin-top: 10px;">
                                <p><strong>Gambar Saat Ini:</strong></p>
                                <img src="<?php echo '../' . $produk_edit['gambar']; ?>" style="max-width: 200px; height: auto; border-radius: 5px;">
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="form-group">
                        <label for="stok">Stok</label>
                        <input type="number" id="stok" name="stok" value="<?php echo $produk_edit ? $produk_edit['stok'] : ''; ?>" required>
                    </div>

                    <div class="btn-group">
                        <button type="submit" name="<?php echo $produk_edit ? 'edit' : 'tambah'; ?>">
                            <?php echo $produk_edit ? 'Perbarui' : 'Tambah'; ?> Produk
                        </button>
                        <?php if($produk_edit): ?>
                            <a href="produk.php" class="action-btn" style="background: #6c757d; color: #fff; text-decoration: none;">Batal</a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>

            <h3>Daftar Produk</h3>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nama Produk</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if(mysqli_num_rows($result_produk) > 0){
                        while($row = mysqli_fetch_assoc($result_produk)){
                            echo "<tr>";
                            echo "<td>".$row['id']."</td>";
                            echo "<td>".$row['nama_produk']."</td>";
                            echo "<td>Rp ".number_format($row['harga'], 0, ',', '.')."</td>";
                            echo "<td>".$row['stok']."</td>";
                            echo "<td>";
                            echo "<a href='produk.php?edit=".$row['id']."' class='action-btn btn-edit'>Edit</a>";
                            echo "<a href='produk.php?hapus=".$row['id']."' class='action-btn btn-hapus' onclick='return confirm(\"Yakin hapus?\")'>Hapus</a>";
                            echo "</td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='5'>Belum ada produk</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
