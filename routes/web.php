<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\FinanceController;
use App\Http\Controllers\Admin\CouponController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Pelanggan\DashboardController as PelangganDashboard;
use App\Http\Controllers\Pelanggan\OrderController;
use Illuminate\Support\Facades\Route;

// Redirect root to dashboard/login
Route::get('/', function () {
    if (auth()->check()) {
        return auth()->user()->role === 'admin'
            ? redirect()->route('admin.dashboard')
            : redirect()->route('pelanggan.dashboard');
    }
    return redirect()->route('pelanggan.dashboard');
})->name('home');

// ===== Auth =====
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.process');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.process');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// ===== Admin Area =====
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/tickets', [AdminController::class, 'tickets'])->name('tickets');
    Route::post('/tickets', [AdminController::class, 'storeTicket'])->name('tickets.store');
    Route::delete('/tickets/{ticket}', [AdminController::class, 'destroyTicket'])->name('tickets.destroy');
    Route::get('/packages', [AdminController::class, 'packages'])->name('packages');
    Route::get('/school-submissions', [AdminController::class, 'schoolSubmissions'])->name('schools');
    Route::post('/school-submissions/{submission}/approve', [AdminController::class, 'approveSchoolSubmission'])->name('schools.approve');
    Route::post('/school-submissions/{submission}/reject', [AdminController::class, 'rejectSchoolSubmission'])->name('schools.reject');
    Route::get('/orders', [AdminController::class, 'orders'])->name('orders');
    Route::get('/orders/{order}', [AdminController::class, 'showOrder'])->name('orders.show');
    Route::get('/orders/{order}/upload-peserta', [AdminController::class, 'uploadPeserta'])->name('orders.upload-peserta');
    Route::post('/orders/{order}/verify-payment', [AdminController::class, 'verifyPayment'])->name('orders.verify');
    Route::get('/payments', [AdminController::class, 'payments'])->name('payments');
    Route::get('/e-tickets', [AdminController::class, 'etickets'])->name('etickets');
    Route::get('/e-tickets/{order}', [AdminController::class, 'showETicket'])->name('etickets.show');
    
    // Fitur Keuangan (Pendapatan & Pengeluaran)
    Route::get('/finances', [FinanceController::class, 'index'])->name('finances.index');
    Route::post('/finances', [FinanceController::class, 'store'])->name('finances.store');
    Route::delete('/finances/{finance}', [FinanceController::class, 'destroy'])->name('finances.destroy');

    // Fitur Aturan Diskon & Kode Voucher
    Route::get('/coupons', [CouponController::class, 'index'])->name('coupons.index');
    Route::post('/coupons', [CouponController::class, 'store'])->name('coupons.store');
    Route::put('/coupons/{coupon}', [CouponController::class, 'update'])->name('coupons.update');
    Route::post('/coupons/{coupon}/toggle', [CouponController::class, 'toggle'])->name('coupons.toggle');
    Route::delete('/coupons/{coupon}', [CouponController::class, 'destroy'])->name('coupons.destroy');

    Route::get('/settings', [AdminController::class, 'settings'])->name('settings');
    Route::post('/notifications/read', function () {
        session(['admin_notif_read_at' => now()]);
        return response()->json(['ok' => true]);
    })->name('notifications.read');
});

// ===== Pelanggan Public Area (Bisa diakses langsung tanpa login) =====
Route::prefix('pelanggan')->name('pelanggan.')->group(function () {
    // 1. Dashboard / Beranda Publik
    Route::get('/dashboard', [PelangganDashboard::class, 'index'])->name('dashboard');

    // 2. Katalog Tiket & Paket Wisata (Lihat wahana & harga sebelum pesan)
    Route::get('/tickets', [OrderController::class, 'tickets'])->name('tickets');
    Route::get('/school-packages', [OrderController::class, 'school'])->name('school');

    // 3. Peta Area & Lokasi (Map)
    Route::get('/map', [PelangganDashboard::class, 'map'])->name('map');

    // 4. Bantuan & FAQ
    Route::get('/bantuan', [PelangganDashboard::class, 'bantuan'])->name('bantuan');
});

// ===== Pelanggan Protected Area (Wajib login saat memesan tiket / melihat pesanan pribadi) =====
Route::middleware(['auth', 'role:pelanggan'])->prefix('pelanggan')->name('pelanggan.')->group(function () {
    // Pesanan Saya
    Route::get('/orders', [OrderController::class, 'orders'])->name('orders');
    Route::get('/orders/{order}', [OrderController::class, 'showOrder'])->name('order.show');
    Route::post('/orders/{order}/payment-success', [OrderController::class, 'paymentSuccess'])->name('order.payment-success');
    Route::get('/orders/{order}/payment-finish', [OrderController::class, 'paymentFinish'])->name('order.payment-finish');

    // Data Peserta & Absensi
    Route::get('/data-peserta', [PelangganDashboard::class, 'dataPeserta'])->name('data-peserta');

    // E-Ticket
    Route::get('/e-tickets', [OrderController::class, 'orders'])->name('etickets');
    Route::get('/orders/{order}/eticket', [OrderController::class, 'showETicket'])->name('order.eticket');

    // Profil Saya
    Route::get('/profile', [OrderController::class, 'profile'])->name('profile');

    // Cek Voucher AJAX
    Route::post('/check-coupon', [OrderController::class, 'checkCoupon'])->name('check-coupon');

    // Proses Pemesanan Tiket & Pengajuan Paket (Wajib Login Pelanggan)
    Route::post('/tickets/order', [OrderController::class, 'storeTicketOrder'])->name('tickets.order');
    Route::post('/school-packages/submit', [OrderController::class, 'storeSchoolSubmission'])->name('school.submit');

    Route::post('/notifications/read', function () {
        session(['pelanggan_notif_read_at' => now()]);
        return response()->json(['ok' => true]);
    })->name('notifications.read');
});
