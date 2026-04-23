<?php
session_start();
include '../koneksi.php';

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin'){
    header("Location: ../login.php");
    exit;
}

$message = '';
$error = '';

// Handle upload gambar
if(isset($_POST['upload_gambar'])){
    if(!isset($_POST['product_id']) || empty($_POST['product_id'])){
        $error = "Silakan pilih produk terlebih dahulu!";
    } else if(!isset($_FILES['gambar']) || $_FILES['gambar']['error'] != UPLOAD_ERR_OK){
        $error = "Gambar tidak dipilih atau upload gagal!";
    } else {
        $product_id = $_POST['product_id'];
        $file = $_FILES['gambar'];
        
        // Validasi tipe file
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
            $new_filename = 'product_' . $product_id . '_' . time() . '.' . $file_ext;
            $file_path = $upload_dir . $new_filename;
            
            // Move file
            if(move_uploaded_file($file['tmp_name'], $file_path)){
                // Update database
                $image_url = 'img/' . $new_filename;
                $update_query = "UPDATE produk SET gambar = '$image_url' WHERE id = $product_id";
                
                if(mysqli_query($koneksi, $update_query)){
                    $message = "✅ Gambar berhasil diupload untuk produk ID $product_id!";
                } else {
                    $error = "Gagal mengupdate database: " . mysqli_error($koneksi);
                    unlink($file_path); // Hapus file jika update gagal
                }
            } else {
                $error = "Gagal memindahkan file!";
            }
        }
    }
}

// Ambil semua produk
$products_query = "SELECT id, nama_produk, gambar FROM produk ORDER BY nama_produk";
$products_result = mysqli_query($koneksi, $products_query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Gambar Produk - Admin</title>
    <link rel="stylesheet" href="../style.css">
    <style>
        .upload-container {
            max-width: 900px;
            margin: 30px auto;
            padding: 30px;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        .upload-container h2 {
            color: #333;
            margin-top: 0;
            margin-bottom: 20px;
            font-size: 28px;
        }

        .form-section {
            margin-bottom: 30px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #333;
            font-size: 14px;
        }

        .form-group select,
        .form-group input[type="file"] {
            width: 100%;
            padding: 12px;
            border: 2px solid #e0e0e0;
            border-radius: 6px;
            font-size: 14px;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        .form-group select:focus,
        .form-group input[type="file"]:focus {
            outline: none;
            border-color: #ee7752;
        }

        .btn-upload {
            background: linear-gradient(135deg, #ee7752 0%, #e73c7e 100%);
            color: #fff;
            padding: 12px 30px;
            border: none;
            border-radius: 6px;
            font-weight: 600;
            cursor: pointer;
            font-size: 14px;
            transition: all 0.3s;
        }

        .btn-upload:hover {
            box-shadow: 0 6px 20px rgba(238, 119, 82, 0.4);
            transform: translateY(-2px);
        }

        .message {
            padding: 15px;
            border-radius: 6px;
            margin-bottom: 20px;
            font-weight: 500;
        }

        .message.success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .message.error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .preview-section {
            background: #f5f7fa;
            padding: 20px;
            border-radius: 6px;
            margin-top: 30px;
        }

        .preview-section h3 {
            margin-top: 0;
            color: #333;
            font-size: 16px;
            margin-bottom: 15px;
        }

        .product-list {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 15px;
        }

        .product-item {
            background: #fff;
            padding: 15px;
            border-radius: 8px;
            text-align: center;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }

        .product-item img {
            width: 100%;
            height: 150px;
            object-fit: cover;
            border-radius: 6px;
            margin-bottom: 10px;
        }

        .product-item h4 {
            margin: 0 0 10px 0;
            font-size: 13px;
            color: #333;
        }

        .product-item .product-id {
            background: #ee7752;
            color: #fff;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 11px;
            font-weight: 600;
            display: inline-block;
        }

        .tips {
            background: #e3f2fd;
            padding: 15px;
            border-radius: 6px;
            margin-top: 20px;
            border-left: 4px solid #2196F3;
        }

        .tips h4 {
            margin-top: 0;
            color: #1976D2;
        }

        .tips ul {
            margin: 10px 0;
            padding-left: 20px;
            font-size: 13px;
            color: #333;
        }

        .back-link {
            display: inline-block;
            margin-bottom: 20px;
            color: #ee7752;
            text-decoration: none;
            font-weight: 600;
        }

        .back-link:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <header>
        <div class="container">
            <div id="branding">
                <h1>👟 Sepatu Keren - Admin</h1>
            </div>
        </div>
    </header>

    <div class="upload-container">
        <a href="dashboard.php" class="back-link">← Kembali ke Dashboard</a>
        
        <h2>📸 Upload Gambar Produk</h2>

        <?php if($message): ?>
            <div class="message success"><?php echo $message; ?></div>
        <?php endif; ?>

        <?php if($error): ?>
            <div class="message error"><?php echo $error; ?></div>
        <?php endif; ?>

        <form method="post" enctype="multipart/form-data" class="form-section">
            <div class="form-group">
                <label for="product_id">Pilih Produk:</label>
                <select id="product_id" name="product_id" required>
                    <option value="">-- Pilih Produk --</option>
                    <?php
                    while($product = mysqli_fetch_assoc($products_result)){
                        echo "<option value='{$product['id']}'>{$product['nama_produk']} (ID: {$product['id']})</option>";
                    }
                    ?>
                </select>
            </div>

            <div class="form-group">
                <label for="gambar">Pilih Gambar:</label>
                <input type="file" id="gambar" name="gambar" accept="image/*" required>
            </div>

            <button type="submit" name="upload_gambar" class="btn-upload">📤 Upload Gambar</button>
        </form>

        <div class="tips">
            <h4>💡 Tips Upload Gambar:</h4>
            <ul>
                <li><strong>Format:</strong> JPG, PNG, GIF, atau WEBP</li>
                <li><strong>Ukuran maksimal:</strong> 5MB</li>
                <li><strong>Rekomendasi ukuran:</strong> 500x500px atau lebih</li>
                <li><strong>Resolusi:</strong> Minimal 300x300px untuk hasil terbaik</li>
                <li><strong>Tip:</strong> Gunakan background putih atau transparan untuk hasil profesional</li>
            </ul>
        </div>

        <div class="preview-section">
            <h3>🖼️ Daftar Produk dengan Gambar</h3>
            <div class="product-list">
                <?php
                $preview_query = "SELECT id, nama_produk, gambar FROM produk ORDER BY nama_produk";
                $preview_result = mysqli_query($koneksi, $preview_query);
                
                while($product = mysqli_fetch_assoc($preview_result)){
                    $image_src = !empty($product['gambar']) ? $product['gambar'] : 'https://via.placeholder.com/200?text=No+Image';
                ?>
                <div class="product-item">
                    <img src="<?php echo $image_src; ?>" alt="<?php echo $product['nama_produk']; ?>">
                    <h4><?php echo substr($product['nama_produk'], 0, 20); ?></h4>
                    <span class="product-id">ID: <?php echo $product['id']; ?></span>
                </div>
                <?php } ?>
            </div>
        </div>
    </div>

    <footer style="margin-top: 50px;">
        <p>&copy; 2025 Toko Sepatu Keren. Semua hak cipta dilindungi.</p>
    </footer>
</body>
</html>
