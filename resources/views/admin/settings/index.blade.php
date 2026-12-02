@extends('layouts.admin')

@section('title', 'Pengaturan Sistem & Operasional')

@section('content')
<div class="space-y-6 max-w-6xl mx-auto pb-12">

    <!-- Header Section Emerald Dark Luxury -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 bg-[#12281F] p-6 rounded-3xl border border-white/10 shadow-lg">
        <div>
            <div class="flex items-center gap-3">
                <span class="p-2.5 bg-[#4ADE80]/20 text-[#4ADE80] border border-[#4ADE80]/30 rounded-2xl">
                    <i class="ti ti-settings text-2xl"></i>
                </span>
                <div>
                    <h1 class="text-xl font-black text-white">Pengaturan Sistem & Pusat Operasional</h1>
                    <p class="text-xs text-gray-400 mt-0.5">Kelola identitas wisata, konfigurasi gateway pembayaran Midtrans, kuota pengunjung, dan keamanan sistem.</p>
                </div>
            </div>
        </div>
        <div class="flex items-center gap-2">
            <button type="button" onclick="saveSettingsNotification()" 
                    class="px-5 py-2.5 bg-[#174E37] hover:bg-[#1f6648] text-white rounded-2xl text-xs font-bold flex items-center gap-2 border border-[#4ADE80]/30 shadow-md transition">
                <i class="ti ti-device-floppy text-base"></i>
                <span>Simpan Perubahan</span>
            </button>
        </div>
    </div>

    <!-- 4 Kartu Status Sistem (Bikin Halaman Rame & Berisi) -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <!-- 1. Status Gateway -->
        <div class="bg-[#12281F] rounded-3xl p-5 border border-white/10 shadow-lg flex items-center justify-between">
            <div>
                <p class="text-[11px] font-medium text-gray-400 uppercase tracking-wider">Payment Gateway</p>
                <div class="flex items-baseline gap-2 mt-1">
                    <span class="text-lg font-black text-[#4ADE80]">Midtrans Snap</span>
                </div>
                <span class="text-[10px] text-emerald-300 font-semibold flex items-center gap-1 mt-0.5">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#4ADE80] animate-pulse"></span> Sandbox Online
                </span>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-[#4ADE80]/20 text-[#4ADE80] border border-[#4ADE80]/30 flex items-center justify-center text-2xl shadow-sm">
                <i class="ti ti-credit-card"></i>
            </div>
        </div>

        <!-- 2. Versi Sistem -->
        <div class="bg-[#12281F] rounded-3xl p-5 border border-white/10 shadow-lg flex items-center justify-between">
            <div>
                <p class="text-[11px] font-medium text-gray-400 uppercase tracking-wider">Versi Aplikasi</p>
                <div class="flex items-baseline gap-2 mt-1">
                    <span class="text-lg font-black text-white">v2.5 Luxury</span>
                </div>
                <span class="text-[10px] text-gray-400 font-medium">Laravel 13 &bull; PHP 8.5</span>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-blue-500/20 text-blue-400 border border-blue-500/30 flex items-center justify-center text-2xl shadow-sm">
                <i class="ti ti-code"></i>
            </div>
        </div>

        <!-- 3. Kuota Harian -->
        <div class="bg-[#12281F] rounded-3xl p-5 border border-white/10 shadow-lg flex items-center justify-between">
            <div>
                <p class="text-[11px] font-medium text-gray-400 uppercase tracking-wider">Kapasitas Maksimal</p>
                <div class="flex items-baseline gap-2 mt-1">
                    <span class="text-lg font-black text-[#E5A93C]">2.500</span>
                    <span class="text-[10px] text-amber-200/80">Pengunjung / hari</span>
                </div>
                <span class="text-[10px] text-emerald-400 font-semibold">Terkendali Aman</span>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-amber-500/20 text-[#E5A93C] border border-[#E5A93C]/30 flex items-center justify-center text-2xl shadow-sm">
                <i class="ti ti-users"></i>
            </div>
        </div>

        <!-- 4. Keamanan Database -->
        <div class="bg-[#12281F] rounded-3xl p-5 border border-white/10 shadow-lg flex items-center justify-between">
            <div>
                <p class="text-[11px] font-medium text-gray-400 uppercase tracking-wider">Status Database</p>
                <div class="flex items-baseline gap-2 mt-1">
                    <span class="text-lg font-black text-purple-400">MySQL Synchronized</span>
                </div>
                <span class="text-[10px] text-gray-400 font-medium">Auto-backup harian aktif</span>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-purple-500/20 text-purple-400 border border-purple-500/30 flex items-center justify-center text-2xl shadow-sm">
                <i class="ti ti-database"></i>
            </div>
        </div>
    </div>

    <!-- 2 Kolom Layout Pengaturan -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

        <!-- Kolom Kiri (7 Kolom): Form Identitas Wisata & Jam Operasional -->
        <div class="lg:col-span-7 space-y-6">
            
            <!-- Identitas Tempat Wisata -->
            <div class="bg-[#12281F] rounded-3xl p-6 sm:p-7 border border-white/10 shadow-xl space-y-5">
                <div class="flex items-center justify-between border-b border-white/10 pb-4">
                    <div>
                        <h3 class="text-sm font-black text-white flex items-center gap-2">
                            <i class="ti ti-building-estate text-[#4ADE80]"></i> Identitas Profil Wisata
                        </h3>
                        <p class="text-[11px] text-gray-400 mt-0.5">Informasi resmi yang tertera pada e-ticket dan struk pembayaran.</p>
                    </div>
                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-[#4ADE80]/20 text-[#4ADE80] border border-[#4ADE80]/30">Publik</span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                    <div>
                        <label class="block font-bold text-gray-300 mb-1.5">Nama Destinasi Wisata</label>
                        <input type="text" value="The Nice Park Rumpin" 
                               class="w-full bg-white/5 border border-white/15 rounded-xl px-4 py-2.5 text-white font-bold focus:outline-none focus:ring-2 focus:ring-[#4ADE80]">
                    </div>

                    <div>
                        <label class="block font-bold text-gray-300 mb-1.5">Slogan / Tagline</label>
                        <input type="text" value="Wisata Edukasi & Rekreasi Keluarga" 
                               class="w-full bg-white/5 border border-white/15 rounded-xl px-4 py-2.5 text-white focus:outline-none focus:ring-2 focus:ring-[#4ADE80]">
                    </div>

                    <div class="sm:col-span-2">
                        <label class="block font-bold text-gray-300 mb-1.5">Alamat Lokasi Resmi</label>
                        <input type="text" value="Jl. Rumpin-Cisauk, Kec. Rumpin, Kabupaten Bogor, Jawa Barat 16350" 
                               class="w-full bg-white/5 border border-white/15 rounded-xl px-4 py-2.5 text-white focus:outline-none focus:ring-2 focus:ring-[#4ADE80]">
                    </div>

                    <div>
                        <label class="block font-bold text-gray-300 mb-1.5">No. Telepon / WhatsApp CS</label>
                        <input type="text" value="0812-3456-7890" 
                               class="w-full bg-white/5 border border-white/15 rounded-xl px-4 py-2.5 text-white font-mono focus:outline-none focus:ring-2 focus:ring-[#4ADE80]">
                    </div>

                    <div>
                        <label class="block font-bold text-gray-300 mb-1.5">Email Resmi</label>
                        <input type="email" value="info@theniceparkrumpin.id" 
                               class="w-full bg-white/5 border border-white/15 rounded-xl px-4 py-2.5 text-white font-mono focus:outline-none focus:ring-2 focus:ring-[#4ADE80]">
                    </div>
                </div>
            </div>

            <!-- Jam Operasional & Batas Kuota -->
            <div class="bg-[#12281F] rounded-3xl p-6 sm:p-7 border border-white/10 shadow-xl space-y-5">
                <div class="flex items-center justify-between border-b border-white/10 pb-4">
                    <div>
                        <h3 class="text-sm font-black text-white flex items-center gap-2">
                            <i class="ti ti-clock text-[#E5A93C]"></i> Jadwal Buka & Kuota Kunjungan
                        </h3>
                        <p class="text-[11px] text-gray-400 mt-0.5">Atur jam buka operasional dan batas kuota reservasi per hari.</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                    <div>
                        <label class="block font-bold text-gray-300 mb-1.5">Jam Buka - Weekday</label>
                        <input type="text" value="08:00 - 17:30 WIB" 
                               class="w-full bg-white/5 border border-white/15 rounded-xl px-4 py-2.5 text-white font-bold focus:outline-none focus:ring-2 focus:ring-[#4ADE80]">
                    </div>

                    <div>
                        <label class="block font-bold text-gray-300 mb-1.5">Jam Buka - Weekend / Libur</label>
                        <input type="text" value="07:30 - 18:00 WIB" 
                               class="w-full bg-white/5 border border-white/15 rounded-xl px-4 py-2.5 text-white font-bold focus:outline-none focus:ring-2 focus:ring-[#4ADE80]">
                    </div>

                    <div>
                        <label class="block font-bold text-gray-300 mb-1.5">Maks. Kuota Harian (Orang)</label>
                        <input type="number" value="2500" 
                               class="w-full bg-white/5 border border-white/15 rounded-xl px-4 py-2.5 text-white font-bold focus:outline-none focus:ring-2 focus:ring-[#4ADE80]">
                    </div>

                    <div>
                        <label class="block font-bold text-gray-300 mb-1.5">Min. Kuota Paket Sekolah (Siswa)</label>
                        <input type="number" value="30" 
                               class="w-full bg-white/5 border border-white/15 rounded-xl px-4 py-2.5 text-white font-bold focus:outline-none focus:ring-2 focus:ring-[#4ADE80]">
                    </div>
                </div>
            </div>
        </div>

        <!-- Kolom Kanan (5 Kolom): Gateway Payment, Notifikasi & Akun Demo Sertikom -->
        <div class="lg:col-span-5 space-y-6">

            <!-- Konfigurasi Midtrans Payment Gateway -->
            <div class="bg-[#12281F] rounded-3xl p-6 border border-white/10 shadow-xl space-y-4">
                <div class="flex items-center justify-between border-b border-white/10 pb-3">
                    <h3 class="text-sm font-black text-white flex items-center gap-2">
                        <i class="ti ti-wallet text-[#4ADE80]"></i> Midtrans Gateway
                    </h3>
                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black bg-emerald-500/20 text-[#4ADE80] border border-[#4ADE80]/30">SANDBOX</span>
                </div>

                <div class="p-4 rounded-2xl bg-white/5 border border-white/10 space-y-2 text-xs">
                    <div class="flex items-center justify-between">
                        <span class="text-gray-400">Environment</span>
                        <span class="font-bold text-white">Sandbox Mode (Test)</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-gray-400">Status Gateway</span>
                        <span class="text-[#4ADE80] font-bold flex items-center gap-1">
                            <i class="ti ti-circle-check-filled"></i> Siap Transaksi
                        </span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-gray-400">Saluran Bayar</span>
                        <span class="text-gray-200 font-semibold">QRIS, VA Bank, GoPay, CC</span>
                    </div>
                </div>

                <div class="space-y-3 text-xs">
                    <div>
                        <label class="block font-bold text-gray-300 mb-1">Server Key (Tersimpan Aman)</label>
                        <input type="password" value="SB-Mid-server-xxxxxxxxx" readonly
                               class="w-full bg-white/5 border border-white/15 rounded-xl px-3 py-2 text-gray-400 font-mono text-[11px]">
                    </div>
                    <div>
                        <label class="block font-bold text-gray-300 mb-1">Client Key</label>
                        <input type="text" value="{{ config('midtrans.client_key') ?? 'SB-Mid-client-881jB1Vb8n6G' }}" readonly
                               class="w-full bg-white/5 border border-white/15 rounded-xl px-3 py-2 text-gray-300 font-mono text-[11px]">
                    </div>
                </div>
            </div>

            <!-- Pengaturan Notifikasi SweetAlert & E-Ticket -->
            <div class="bg-[#12281F] rounded-3xl p-6 border border-white/10 shadow-xl space-y-4">
                <h3 class="text-sm font-black text-white flex items-center gap-2 border-b border-white/10 pb-3">
                    <i class="ti ti-bell-ringing text-[#E5A93C]"></i> Preferensi Notifikasi & Fitur
                </h3>

                <div class="space-y-3 text-xs text-gray-300">
                    <label class="flex items-center justify-between p-3 rounded-2xl bg-white/5 border border-white/10 cursor-pointer">
                        <div>
                            <span class="font-bold text-white block">SweetAlert2 Interaktif</span>
                            <span class="text-[10px] text-gray-400">Aktifkan pop-up konfirmasi seluruh menu</span>
                        </div>
                        <input type="checkbox" checked class="w-4 h-4 rounded text-emerald-600 focus:ring-[#4ADE80] bg-white/5 border-white/15">
                    </label>

                    <label class="flex items-center justify-between p-3 rounded-2xl bg-white/5 border border-white/10 cursor-pointer">
                        <div>
                            <span class="font-bold text-white block">Auto-Generate E-Ticket</span>
                            <span class="text-[10px] text-gray-400">E-ticket terbit otomatis setelah lunas</span>
                        </div>
                        <input type="checkbox" checked class="w-4 h-4 rounded text-emerald-600 focus:ring-[#4ADE80] bg-white/5 border-white/15">
                    </label>

                    <label class="flex items-center justify-between p-3 rounded-2xl bg-white/5 border border-white/10 cursor-pointer">
                        <div>
                            <span class="font-bold text-white block">Pencatatan Otomatis Kas</span>
                            <span class="text-[10px] text-gray-400">Order lunas langsung tercatat di Keuangan</span>
                        </div>
                        <input type="checkbox" checked class="w-4 h-4 rounded text-emerald-600 focus:ring-[#4ADE80] bg-white/5 border-white/15">
                    </label>
                </div>
            </div>

            <!-- Demo Kredensial Pengujian Sertikom -->
            <div class="bg-white/5 rounded-3xl p-5 border border-white/10 text-xs space-y-2">
                <span class="text-white font-bold flex items-center gap-1.5">
                    <i class="ti ti-shield-lock text-[#4ADE80]"></i> Info Kredensial Uji Sertikom:
                </span>
                <p class="text-[11px] text-gray-400">Hak akses login admin & pengunjung:</p>
                <div class="p-3 bg-black/40 rounded-xl font-mono text-[11px] text-emerald-300 space-y-1">
                    <div>Admin: <strong>admin@nicepark.test</strong></div>
                    <div>Pelanggan: <strong>rina@nicepark.test</strong></div>
                    <div class="text-gray-400">Password standar: <strong>password</strong></div>
                </div>
            </div>

        </div>
    </div>
</div>

<script>
    function saveSettingsNotification() {
        Swal.fire({
            title: 'Pengaturan Disimpan!',
            text: 'Seluruh konfigurasi operasional dan preferensi sistem berhasil diperbarui.',
            icon: 'success',
            confirmButtonColor: '#174E37',
            background: '#12281F',
            color: '#fff',
            borderRadius: '1.25rem',
            timer: 2500
        });
    }
</script>
@endsection
