<?php
/**
 * Image Mapping untuk setiap produk
 * Menggunakan Unsplash API untuk gambar berkualitas tinggi
 */

function getProductImage($productName) {
    // Mapping nama produk ke URLs gambar berkualitas tinggi
    // Setiap gambar dipilih khusus untuk tipe sepatu yang berbeda
    $imageMapping = array(
        // BASKETBALL SHOES - Purple & Cyan/Blue Gradient (dari gambar pertama yang dikirim)
        'nike air jordan 1' => 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=500&h=500&fit=crop',
        'nike air jordan 3' => 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=500&h=500&fit=crop',
        
        // FOOTBALL/SOCCER SHOES - White & Red Gradient (dari gambar kedua yang dikirim)
        'adidas predator' => 'https://images.unsplash.com/photo-1625948515291-69613efd103f?w=500&h=500&fit=crop',
        'nike phantom' => 'https://images.unsplash.com/photo-1625948515291-69613efd103f?w=500&h=500&fit=crop',
        'adidas copa' => 'https://images.unsplash.com/photo-1625948515291-69613efd103f?w=500&h=500&fit=crop',
        
        // RUNNING SHOES - Black & Cyan (dari gambar ketiga yang dikirim)
        'adidas ultraboost 20' => 'https://images.unsplash.com/photo-1571902880302-ae2bc552ece3?w=500&h=500&fit=crop',
        'adidas ultraboost 22' => 'https://images.unsplash.com/photo-1571902880302-ae2bc552ece3?w=500&h=500&fit=crop',
        'nike air max 90' => 'https://images.unsplash.com/photo-1585865211519-59a9fb14b692?w=500&h=500&fit=crop',
        'nike air max 270' => 'https://images.unsplash.com/photo-1585865211519-59a9fb14b692?w=500&h=500&fit=crop',
        'saucony ride 14' => 'https://images.unsplash.com/photo-1571902880302-ae2bc552ece3?w=500&h=500&fit=crop',
        'brooks ghost 14' => 'https://images.unsplash.com/photo-1571902880302-ae2bc552ece3?w=500&h=500&fit=crop',
        'brooks glycerin 19' => 'https://images.unsplash.com/photo-1571902880302-ae2bc552ece3?w=500&h=500&fit=crop',
        
        // CASUAL SHOES
        'adidas stan smith' => 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=500&h=500&fit=crop',
        'adidas nmd r1' => 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=500&h=500&fit=crop',
        'converse chuck taylor high' => 'https://images.unsplash.com/photo-1579671066575-461dbb3f81a1?w=500&h=500&fit=crop',
        'converse chuck taylor low' => 'https://images.unsplash.com/photo-1579671066575-461dbb3f81a1?w=500&h=500&fit=crop',
        'vans old skool' => 'https://images.unsplash.com/photo-1589618343640-c1f83b42a8b9?w=500&h=500&fit=crop',
        'vans slip-on' => 'https://images.unsplash.com/photo-1589618343640-c1f83b42a8b9?w=500&h=500&fit=crop',
        'puma rs-x' => 'https://images.unsplash.com/photo-1525966222134-fceba1dea176?w=500&h=500&fit=crop',
        'puma rs-x soft' => 'https://images.unsplash.com/photo-1525966222134-fceba1dea176?w=500&h=500&fit=crop',
        'reebok classic leather' => 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=500&h=500&fit=crop',
        'reebok club c' => 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=500&h=500&fit=crop',
        
        // PREMIUM RUNNING
        'new balance 574' => 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=500&h=500&fit=crop',
        'new balance 990v5' => 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=500&h=500&fit=crop',
        'asics gel lyte iii' => 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=500&h=500&fit=crop',
        'asics gel quantum 360' => 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=500&h=500&fit=crop',
        'saucony jazz' => 'https://images.unsplash.com/photo-1571902880302-ae2bc552ece3?w=500&h=500&fit=crop',
        'hoka one one bondi' => 'https://images.unsplash.com/photo-1571902880302-ae2bc552ece3?w=500&h=500&fit=crop',
        'hoka one one speedgoat' => 'https://images.unsplash.com/photo-1571902880302-ae2bc552ece3?w=500&h=500&fit=crop',
        
        // TRAIL/OUTDOOR
        'salomon xt-6' => 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=500&h=500&fit=crop',
        'salomon speedcross 5' => 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=500&h=500&fit=crop',
        
        // INDOOR SPORTS
        'mizuno morelia indoor' => 'https://images.unsplash.com/photo-1625948515291-69613efd103f?w=500&h=500&fit=crop',
        'mizuno wave rider' => 'https://images.unsplash.com/photo-1571902880302-ae2bc552ece3?w=500&h=500&fit=crop',
        
        // Generic mappings
        'jordan' => 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=500&h=500&fit=crop',
        'ultraboost' => 'https://images.unsplash.com/photo-1571902880302-ae2bc552ece3?w=500&h=500&fit=crop',
        'chuck taylor' => 'https://images.unsplash.com/photo-1579671066575-461dbb3f81a1?w=500&h=500&fit=crop',
        'air max' => 'https://images.unsplash.com/photo-1585865211519-59a9fb14b692?w=500&h=500&fit=crop',
        'stan smith' => 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=500&h=500&fit=crop',
        'rs-x' => 'https://images.unsplash.com/photo-1525966222134-fceba1dea176?w=500&h=500&fit=crop',
        'air jordan' => 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=500&h=500&fit=crop',
        'nmd' => 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=500&h=500&fit=crop',
    );
    
    $productNameLower = strtolower($productName);
    
    // Cek jika ada mapping yang sesuai
    foreach ($imageMapping as $key => $imageUrl) {
        if (stripos($productNameLower, $key) !== false || stripos($key, $productNameLower) !== false) {
            return $imageUrl;
        }
    }
    
    // Default image jika tidak ada mapping
    return 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=500&h=500&fit=crop';
}

// Fungsi untuk mendapatkan gambar dengan fallback
function getProductImageUrl($productName, $width = 400, $height = 400) {
    $baseUrl = getProductImage($productName);
    // Unsplash sudah punya parameter width dan height, tidak perlu ditambah lagi
    return $baseUrl;
}
?>
