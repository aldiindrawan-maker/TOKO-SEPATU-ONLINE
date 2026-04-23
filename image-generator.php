<?php
// image-generator.php - Generate placeholder images
$width = isset($_GET['w']) ? (int)$_GET['w'] : 300;
$height = isset($_GET['h']) ? (int)$_GET['h'] : 300;
$text = isset($_GET['t']) ? $_GET['t'] : 'Sepatu';
$bg = isset($_GET['bg']) ? $_GET['bg'] : 'ee7752';

// Remove # if present
$bg = str_replace('#', '', $bg);

// Create image
$image = imagecreatetruecolor($width, $height);

// Convert hex to RGB
$r = hexdec(substr($bg, 0, 2));
$g = hexdec(substr($bg, 2, 2));
$b = hexdec(substr($bg, 4, 2));

// Allocate colors
$bgColor = imagecolorallocate($image, $r, $g, $b);
$textColor = imagecolorallocate($image, 255, 255, 255);

// Fill background
imagefill($image, 0, 0, $bgColor);

// Add text
$fontSize = 5;
$textBBox = imagettfbbox($fontSize, 0, __DIR__ . '/arial.ttf', $text);
$textWidth = $textBBox[2] - $textBBox[0];
$textHeight = $textBBox[1] - $textBBox[7];
$x = ($width - $textWidth) / 2;
$y = ($height - $textHeight) / 2;

imagestring($image, $fontSize, $x, $y, $text, $textColor);

// Output
header('Content-Type: image/png');
imagepng($image);
imagedestroy($image);
?>
