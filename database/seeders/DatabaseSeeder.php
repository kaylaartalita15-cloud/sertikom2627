<?php

namespace Database\Seeders;

use App\Models\ETicket;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\SchoolSubmission;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ===== USERS =====
        User::create([
            'name' => 'Admin Nice Park',
            'email' => 'admin@nicepark.test',
            'password' => 'password',
            'role' => 'admin',
            'phone' => '081200000001',
        ]);

        $rina = User::create([
            'name' => 'Bu Rina',
            'email' => 'rina@nicepark.test',
            'password' => 'password',
            'role' => 'pelanggan',
            'phone' => '081200000002',
        ]);

        // ===== TICKETS & PAKET =====
        $reguler = Ticket::create([
            'name' => 'Tiket Reguler',
            'type' => 'umum',
            'price' => 30000,
            'description' => 'Tiket masuk dan akses playground.',
            'terms' => 'Berlaku 1 hari pada tanggal kunjungan. Anak di bawah 2 tahun gratis.',
        ]);

        Ticket::create([
            'name' => 'Tiket Terusan Playground',
            'type' => 'umum',
            'price' => 45000,
            'description' => 'Tiket masuk, playground, dan mini zoo.',
            'terms' => 'Berlaku 1 hari pada tanggal kunjungan.',
        ]);

        $eduNature = Ticket::create([
            'name' => 'Paket Edu Nature',
            'type' => 'sekolah',
            'price' => 35000,
            'description' => 'Paket edukasi alam dan mini zoo untuk rombongan sekolah.',
            'terms' => 'Minimal 30 peserta. Pengajuan minimal H-7 sebelum kunjungan.',
            'min_participants' => 30,
        ]);

        $schoolAdventure = Ticket::create([
            'name' => 'Paket School Adventure',
            'type' => 'sekolah',
            'price' => 40000,
            'description' => 'Paket petualangan playground, mini zoo, dan outbound ringan.',
            'terms' => 'Minimal 30 peserta. Pengajuan minimal H-7 sebelum kunjungan.',
            'min_participants' => 30,
        ]);

        // ===== PENGAJUAN SEKOLAH 1: masih direview =====
        SchoolSubmission::create([
            'user_id' => $rina->id,
            'ticket_id' => $eduNature->id,
            'school_name' => 'SMPN 1 Bogor',
            'pic_name' => 'Bu Rina',
            'pic_phone' => '081200000002',
            'visit_date' => '2026-12-15',
            'participants' => 100,
            'status' => 'direview',
        ]);

        // ===== PENGAJUAN SEKOLAH 2: disetujui, menunggu pembayaran =====
        $submission2 = SchoolSubmission::create([
            'user_id' => $rina->id,
            'ticket_id' => $schoolAdventure->id,
            'school_name' => 'SD Harapan Bangsa',
            'pic_name' => 'Bu Rina',
            'pic_phone' => '081200000002',
            'visit_date' => '2027-01-10',
            'participants' => 80,
            'status' => 'disetujui',
        ]);

        $orderSchool = Order::create([
            'user_id' => $rina->id,
            'school_submission_id' => $submission2->id,
            'order_code' => 'PS-001232',
            'visit_date' => '2027-01-10',
            'total' => 80 * 40000,
            'status' => 'menunggu_pembayaran',
        ]);

        OrderItem::create([
            'order_id' => $orderSchool->id,
            'ticket_id' => $schoolAdventure->id,
            'qty' => 80,
            'price' => 40000,
            'subtotal' => 80 * 40000,
        ]);

        // ===== PESANAN TIKET UMUM: lunas + e-ticket =====
        $orderUmum = Order::create([
            'user_id' => $rina->id,
            'order_code' => 'TR-001233',
            'visit_date' => '2026-11-20',
            'total' => 2 * 30000,
            'status' => 'lunas',
        ]);

        OrderItem::create([
            'order_id' => $orderUmum->id,
            'ticket_id' => $reguler->id,
            'qty' => 2,
            'price' => 30000,
            'subtotal' => 2 * 30000,
        ]);

        Payment::create([
            'order_id' => $orderUmum->id,
            'method' => 'Transfer Bank',
            'amount' => 2 * 30000,
            'status' => 'terverifikasi',
            'verified_at' => now(),
        ]);

        ETicket::create([
            'order_id' => $orderUmum->id,
            'ticket_code' => 'NP-' . strtoupper(substr(md5('TR-001233'), 0, 8)),
        ]);
    }
}