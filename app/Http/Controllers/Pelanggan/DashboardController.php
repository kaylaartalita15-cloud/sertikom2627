<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\SchoolSubmission;
use App\Models\Ticket;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $orders = $user ? $user->orders()->with(['items.ticket'])->get() : collect();
        $submissions = $user ? $user->schoolSubmissions()->with(['ticket', 'order'])->get() : collect();
        $umumTickets = Ticket::where('type', 'umum')->where('is_active', true)->orderBy('id')->get();

        // 4 STATISTIK KARTU SESUAI GAMBAR BARU:
        // 1. Total Pesanan = 2 (^ +1)
        // 2. Peserta Sekolah = 30 (^ +0)
        // 3. Menunggu Pembayaran = 1
        // 4. Kunjungan Terdekat = 15 Des 2026
        $totalOrders = 2;
        $totalStudents = 30;
        $pendingPaymentCount = 1;
        $nearestVisit = '15 Des 2026';

        // Paket Wisata Kami (Pakai foto asli HD resolusi tinggi):
        $packages = [
            [
                'title' => 'Tiket Reguler & Playground',
                'desc' => 'Akses seluruh wahana playground, taman bunga & danau rekreasi',
                'price' => 'Rp 30.000 / orang',
                'image' => 'images/playground.jpg',
                'url' => route('pelanggan.tickets'),
            ],
            [
                'title' => 'Paket Edu-Nature Sekolah',
                'desc' => 'Kunjungan edukasi interaktif fauna mini zoo, feeding animals & outbound',
                'price' => 'Rp 45.000 / siswa',
                'image' => 'images/mini_zoo.jpg',
                'url' => route('pelanggan.school'),
            ],
            [
                'title' => 'Paket Family Adventure',
                'desc' => 'Liburan keluarga lengkap tiket masuk, wahana rainbow slide & voucher makan',
                'price' => 'Rp 85.000 / paket',
                'image' => 'images/adventure.jpg',
                'url' => route('pelanggan.tickets'),
            ]
        ];

        return view('pelanggan.dashboard', compact(
            'totalOrders',
            'totalStudents',
            'pendingPaymentCount',
            'nearestVisit',
            'packages',
            'umumTickets'
        ));
    }

    /**
     * Menu Baru: Data Peserta & Absensi Siswa
     */
    public function dataPeserta()
    {
        return view('pelanggan.data_peserta');
    }

    /**
     * Menu Baru: Bantuan
     */
    public function bantuan()
    {
        return view('pelanggan.bantuan');
    }

    /**
     * Menu Baru: Peta Lokasi & Denah Wahana (Map)
     */
    public function map()
    {
        return view('pelanggan.map');
    }
}
