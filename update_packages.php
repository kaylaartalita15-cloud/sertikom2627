<?php
// Update gambar paket sekolah agar menggunakan foto HD The Nice Park murni
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Ticket;

// Paket Edu Nature -> pure_pkg_sekolah.jpg
$edu = Ticket::where('name', 'like', '%Edu%')->first();
if ($edu) {
    $edu->update([
        'image' => 'images/pure_pkg_sekolah.jpg',
        'description' => 'Paket edukasi alam, petualangan mini zoo interaktif, dan panduan belajar flora fauna untuk rombongan sekolah.'
    ]);
}

// Paket School Adventure -> pure_playground.jpg
$adv = Ticket::where('name', 'like', '%Adventure%')->first();
if ($adv) {
    $adv->update([
        'image' => 'images/pure_playground.jpg',
        'description' => 'Paket petualangan seru playground raksasa, rainbow slide, mini zoo, dan outbound ceria bersama teman sekelas.'
    ]);
}

// Tambah Paket Study Tour Kreatif jika belum ada agar lebih ramai
if (Ticket::where('name', 'like', '%Study Tour%')->count() === 0) {
    Ticket::create([
        'name' => 'Paket Study Tour Kreatif',
        'type' => 'sekolah',
        'price' => 45000,
        'min_participants' => 30,
        'image' => 'images/pure_wahana_seru.jpg',
        'description' => 'Eksplorasi lengkap seluruh wahana The Nice Park, sesi workshop edukasi kreatif, makan siang siswa, dan dokumentasi foto rombongan.',
        'is_active' => true
    ]);
}

// Tambah Paket Kemah & Outbound Eksekutif jika belum ada
if (Ticket::where('name', 'like', '%Outbound%')->count() === 0) {
    Ticket::create([
        'name' => 'Paket Outbound & Leadership Siswa',
        'type' => 'sekolah',
        'price' => 55000,
        'min_participants' => 40,
        'image' => 'images/pure_rainbow_slide.jpg',
        'description' => 'Program penguatan karakter, permainan kekompakan tim (team building), fun games di danau, trainer profesional, dan sertifikat partisipasi.',
        'is_active' => true
    ]);
}

echo "PACKAGES_UPDATED\n";
