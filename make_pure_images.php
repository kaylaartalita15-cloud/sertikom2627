<?php
// Script untuk menghasilkan foto murni tanpa teks untuk semua kartu
// Kita gunakan master foto asli:
// 1. Rainbow slide: card_rainbow_slide_hd.jpg (898 KB)
// 2. Playground: playground.jpg (250 KB)
// 3. Ferris Wheel / Wahana Seru: hero_resort.jpg (1.5 MB)
// 4. Mini Zoo: mini_zoo.jpg (172 KB) atau card_mini_zoo.jpg (111 KB)
// 5. Promo Sekolah: banner_kunjungan_sekolah_yellow.jpg atau foto siswa
// 6. Paket Reguler: hero_resort.jpg
// 7. Paket Sekolah: card_promo_sekolah_new.jpg
// 8. Paket Family: card_danau_indah.jpg

function cropAndResize($src, $dst, $targetW, $targetH, $cropBox = null) {
    if (!file_exists($src)) {
        echo "Source not found: $src\n";
        return false;
    }
    $info = getimagesize($src);
    if ($info['mime'] === 'image/jpeg') {
        $img = imagecreatefromjpeg($src);
    } elseif ($info['mime'] === 'image/png') {
        $img = imagecreatefrompng($src);
    } else {
        return false;
    }

    $w = imagesx($img);
    $h = imagesy($img);

    if ($cropBox) {
        $cx = (int)($w * $cropBox[0]);
        $cy = (int)($h * $cropBox[1]);
        $cw = (int)($w * $cropBox[2]);
        $ch = (int)($h * $cropBox[3]);
    } else {
        // center crop aspect ratio
        $targetAspect = $targetW / $targetH;
        $srcAspect = $w / $h;
        if ($srcAspect > $targetAspect) {
            $ch = $h;
            $cw = (int)($h * $targetAspect);
            $cx = (int)(($w - $cw) / 2);
            $cy = 0;
        } else {
            $cw = $w;
            $ch = (int)($w / $targetAspect);
            $cx = 0;
            $cy = (int)(($h - $ch) / 2);
        }
    }

    $target = imagecreatetruecolor($targetW, $targetH);
    imagecopyresampled($target, $img, 0, 0, $cx, $cy, $targetW, $targetH, $cw, $ch);
    imagejpeg($target, $dst, 95);
    echo "Generated: $dst\n";
}

// 1. Rainbow slide (Foto HD murni)
cropAndResize('public/images/card_rainbow_slide_hd.jpg', 'public/images/pure_rainbow_slide.jpg', 600, 450);

// 2. Playground (Foto HD murni)
cropAndResize('public/images/playground.jpg', 'public/images/pure_playground.jpg', 600, 450);

// 3. Wahana Seru (Bianglala Ferris Wheel murni)
cropAndResize('public/images/hero_resort.jpg', 'public/images/pure_wahana_seru.jpg', 600, 450, [0.35, 0.05, 0.45, 0.65]);

// 4. Mini Zoo (Rusa satwa murni)
cropAndResize('public/images/mini_zoo.jpg', 'public/images/pure_minizoo.jpg', 600, 450);

// 5. Promo Diskon 20% Paket Sekolah (Siswa ceria murni)
cropAndResize('public/images/card_promo_sekolah_new.jpg', 'public/images/pure_promo_school.jpg', 700, 450);

// 6. Paket Reguler (Foto wahana murni)
cropAndResize('public/images/hero_resort.jpg', 'public/images/pure_pkg_reguler.jpg', 500, 400, [0.15, 0.20, 0.50, 0.60]);

// 7. Paket Sekolah (Foto rombongan siswa murni)
cropAndResize('public/images/card_promo_sekolah_new.jpg', 'public/images/pure_pkg_sekolah.jpg', 500, 400);

// 8. Paket Family (Foto wisata bersama murni)
cropAndResize('public/images/card_danau_indah.jpg', 'public/images/pure_pkg_family.jpg', 500, 400);
