<?php
$candidates = [
    'public/images/nice_park_logo_nav.png',
    'public/images/nicepark_logo.png',
    'public/images/admin_logo_hd.png',
    'public/images/nice_park_logo_white.jpg'
];
foreach ($candidates as $c) {
    if (file_exists($c)) {
        $s = getimagesize($c);
        echo "$c: " . $s[0] . "x" . $s[1] . " (mime: " . $s['mime'] . ")\n";
    }
}
