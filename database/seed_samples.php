<?php

require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\DiscountCoupon;
use App\Models\FinancialTransaction;

if (DiscountCoupon::count() === 0) {
    DiscountCoupon::create([
        'code' => 'LIBURAN20',
        'name' => 'Promo Diskon Liburan Keluarga 20%',
        'type' => 'percentage',
        'amount' => 20,
        'min_purchase' => 50000,
        'max_discount' => 30000,
        'usage_limit' => 100,
        'is_active' => true,
        'description' => 'Diskon 20% khusus pemesanan tiket liburan keluarga.'
    ]);
    DiscountCoupon::create([
        'code' => 'DISKON15K',
        'name' => 'Potongan Langsung Rp 15.000',
        'type' => 'fixed',
        'amount' => 15000,
        'min_purchase' => 40000,
        'usage_limit' => 50,
        'is_active' => true,
        'description' => 'Potongan langsung Rp 15.000 untuk minimal transaksi Rp 40.000.'
    ]);
    echo "Coupons created. ";
}

if (FinancialTransaction::count() === 0) {
    FinancialTransaction::create([
        'type' => 'income',
        'category' => 'Tiket Masuk',
        'title' => 'Pendapatan Tiket Loket Masuk',
        'amount' => 1500000,
        'transaction_date' => date('Y-m-d'),
        'payment_method' => 'Cash / Tunai',
        'description' => 'Pendapatan loket masuk sesi pagi',
        'created_by' => 1
    ]);
    FinancialTransaction::create([
        'type' => 'expense',
        'category' => 'Pakan Hewan Mini Zoo',
        'title' => 'Pembelian Pakan Rusa & Burung',
        'amount' => 250000,
        'transaction_date' => date('Y-m-d'),
        'payment_method' => 'Cash / Tunai',
        'description' => 'Sayuran dan buah segar untuk satwa mini zoo',
        'created_by' => 1
    ]);
    echo "Finances created. ";
}

echo "DONE\n";
