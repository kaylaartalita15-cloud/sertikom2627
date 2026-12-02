<?php
$src = 'public/images/admin_leaves_hd.png';
$im = imagecreatefrompng($src);
$w = imagesx($im);
$h = imagesy($im);
echo "w: $w, h: $h\n";

// Mari kita cek isi gambar ini dari y 0 ke 100
// Buat crop hanya area daun bawah tanpa teks apapun
$leafOnlyH = (int)($h * 0.65);
$target = imagecreatetruecolor($w, $leafOnlyH);
imagealphablending($target, false);
imagesavealpha($target, true);

// Copy bagian bawah daun saja
imagecopy($target, $im, 0, 0, 0, (int)($h * 0.35), $w, $leafOnlyH);
imagepng($target, 'public/images/admin_leaves_pure.png');
echo "Leaf pure generated.\n";
