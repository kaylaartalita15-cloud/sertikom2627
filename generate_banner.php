<?php
$src = 'public/images/hero_resort.jpg';
$dst = 'public/images/admin_banner_dark_hd.jpg';
if (file_exists($src)) {
    $img = imagecreatefromjpeg($src);
    $w = imagesx($img);
    $h = imagesy($img);
    $cropW = (int)($w * 0.85);
    $cropH = (int)($h * 0.65);
    $cropX = (int)($w * 0.10);
    $cropY = (int)($h * 0.05);
    $targetW = 1400;
    $targetH = 480;
    $target = imagecreatetruecolor($targetW, $targetH);
    imagecopyresampled($target, $img, 0, 0, $cropX, $cropY, $targetW, $targetH, $cropW, $cropH);
    imagejpeg($target, $dst, 95);
    imagedestroy($img);
    imagedestroy($target);
    echo "SUCCESS\n";
} else {
    echo "NOT_FOUND\n";
}
