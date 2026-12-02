<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Ticket;

// Cek apakah Tiket VIP Family Pass sudah ada
$t3 = Ticket::where('name', 'like', '%Family%')->where('type', 'umum')->first();
if (!$t3) {
    Ticket::create([
        'name' => 'Tiket VIP Family All-Access',
        'type' => 'umum',
        'price' => 75000,
        'image' => 'images/pure_pkg_family.jpg',
        'description' => 'Akses terusan VIP tanpa batas untuk seluruh wahana, mini zoo, playground, rainbow slide, dan voucher minuman segar.',
        'is_active' => true
    ]);
    echo "Added Tiket VIP Family All-Access\n";
} else {
    echo "Tiket 3 already exists\n";
}

// Update gambar tiket 1 & 2 agar memakai HD murni
$t1 = Ticket::find(1);
if ($t1) {
    $t1->update([
        'image' => 'images/pure_pkg_reguler.jpg',
        'description' => 'Akses tiket masuk area wisata The Nice Park, jelajahi mini zoo, spot foto danau, dan fasilitas publik.'
    ]);
}
$t2 = Ticket::find(2);
if ($t2) {
    $t2->update([
        'image' => 'images/pure_playground.jpg',
        'description' => 'Tiket terusan termasuk tiket masuk + bermain sepuasnya di wahana kastil playground dan spot mini zoo.'
    ]);
}

echo "DONE_3_TIKETS\n";
