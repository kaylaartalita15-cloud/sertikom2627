<?php
$p = 'public/images/admin_leaves_hd.png';
if (file_exists($p)) {
    $s = getimagesize($p);
    echo "Size: " . $s[0] . "x" . $s[1] . "\n";
} else {
    echo "Not found\n";
}
