<?php
session_start();

// Destroy semua session data
if(isset($_SESSION['user_id'])){
    unset($_SESSION['user_id']);
    unset($_SESSION['nama']);
    unset($_SESSION['role']);
    unset($_SESSION['keranjang']);
}

// Destroy session
session_destroy();

// Redirect ke homepage/dashboard utama
header("Location: index.php");
exit;
?>
