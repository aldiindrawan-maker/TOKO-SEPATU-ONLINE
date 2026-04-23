CREATE DATABASE IF NOT EXISTS toko_sepatu;
USE toko_sepatu;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'customer') DEFAULT 'customer'
);

CREATE TABLE produk (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_produk VARCHAR(100) NOT NULL,
    harga DECIMAL(10, 2) NOT NULL,
    deskripsi TEXT,
    gambar VARCHAR(255),
    stok INT DEFAULT 0
);

CREATE TABLE transaksi (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    tanggal DATETIME DEFAULT CURRENT_TIMESTAMP,
    total_harga DECIMAL(10, 2),
    status ENUM('pending', 'dibayar', 'dikirim', 'selesai') DEFAULT 'pending',
    FOREIGN KEY (user_id) REFERENCES users(id)
);

CREATE TABLE detail_transaksi (
    id INT AUTO_INCREMENT PRIMARY KEY,
    transaksi_id INT,
    produk_id INT,
    jumlah INT,
    harga DECIMAL(10, 2),
    FOREIGN KEY (transaksi_id) REFERENCES transaksi(id),
    FOREIGN KEY (produk_id) REFERENCES produk(id)
);

-- Insert dummy data
INSERT INTO produk (nama_produk, harga, deskripsi, gambar, stok) VALUES 
('Nike Air Jordan', 2500000, 'Sepatu basket legendaris.', 'jordan.jpg', 10),
('Adidas Ultraboost', 1800000, 'Sepatu lari yang sangat nyaman.', 'ultraboost.jpg', 15),
('Converse Chuck Taylor', 700000, 'Sepatu kasual klasik.', 'converse.jpg', 20);
