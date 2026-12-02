<?php
// Cek dimensi logo_emerald_luxury.jpg
$p = 'public/images/logo_emerald_luxury.jpg';
if (file_exists($p)) {
    $s = getimagesize($p);
    echo "logo_emerald_luxury: " . $s[0] . "x" . $s[1] . "\n";
}
