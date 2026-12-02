@extends('layouts.pelanggan')

@section('title', 'E-Ticket Resmi - #' . $order->order_code)

@section('content')
<div class="max-w-3xl mx-auto space-y-6 pb-12">
    <!-- Header Action -->
    <div class="flex items-center justify-between">
        <a href="{{ route('pelanggan.orders') }}" class="text-xs font-bold text-gray-400 hover:text-[#4ADE80] transition flex items-center gap-1.5">
            <i class="ti ti-arrow-left"></i> Kembali ke Pesanan Saya
        </a>
        <div class="flex items-center gap-2">
            <button onclick="window.print()" class="px-4 py-2 rounded-xl bg-white/10 hover:bg-white/15 text-white border border-white/15 text-xs font-bold transition flex items-center gap-2 shadow-sm">
                <i class="ti ti-printer text-base"></i> Cetak / Simpan PDF
            </button>
        </div>
    </div>

    @php
        $eTicket = $order->eTickets->first();
        $code = $eTicket ? $eTicket->ticket_code : 'NP-' . strtoupper(substr(md5($order->order_code), 0, 8));
        $ticketName = $order->items->first()?->ticket?->name ?? 'Tiket Wisata The Nice Park';
    @endphp

    <!-- E-TICKET LUXURY VIP PASS (DESAIN MODERN, KAYA ELEMEN, BORDER GERIGI TIKET) -->
    <div class="rounded-3xl overflow-hidden shadow-2xl relative border border-white/15 print:border print:border-gray-300 print:shadow-none bg-[#12281F]">
        
        <!-- BAGIAN ATAS: HERO BANNER DENGAN BACKGROUND BIANGLALA + ACCENT DAUN & VIP BADGE -->
        <div class="relative p-6 sm:p-8 text-white overflow-hidden border-b border-dashed border-white/20"
             style="background: linear-gradient(135deg, rgba(14, 31, 24, 0.94) 0%, rgba(23, 78, 55, 0.90) 60%, rgba(14, 31, 24, 0.96) 100%), url('{{ asset('images/pure_wahana_seru.jpg') }}'); background-size: cover; background-position: center;">
            
            <!-- Ornamen Dekoratif Glow & Daun -->
            <div class="absolute -right-6 -bottom-6 w-32 h-32 bg-[#4ADE80]/20 rounded-full blur-2xl pointer-events-none"></div>
            <div class="absolute -left-6 -top-6 w-32 h-32 bg-[#E5A93C]/20 rounded-full blur-2xl pointer-events-none"></div>

            <div class="relative z-10 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="space-y-1.5">
                    <div class="flex items-center gap-2">
                        <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-[#E5A93C] text-emerald-950 font-black text-[10px] tracking-wider uppercase shadow-sm">
                            <i class="ti ti-ticket"></i> OFFICIAL E-PASS
                        </span>
                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-[#4ADE80]/20 text-[#4ADE80] font-bold text-[10px] border border-[#4ADE80]/40">
                            <i class="ti ti-shield-check"></i> TERVERIFIKASI
                        </span>
                    </div>
                    <h1 class="text-2xl sm:text-3xl font-black tracking-tight text-white font-heading">The Nice Park Rumpin</h1>
                    <p class="text-xs text-emerald-200/90 flex items-center gap-1.5">
                        <i class="ti ti-map-pin text-[#E5A93C]"></i> Jl. Rumpin-Cisauk, Bogor, Jawa Barat
                    </p>
                </div>

                <!-- Kode Booking Badge Kanan -->
                <div class="sm:text-right bg-white/10 backdrop-blur-md px-4 py-3 rounded-2xl border border-white/15 shrink-0">
                    <span class="text-[10px] uppercase font-bold text-gray-300 tracking-wider">No. Reservasi</span>
                    <p class="text-sm sm:text-base font-black text-[#E5A93C] font-mono">#{{ $order->order_code }}</p>
                    <span class="text-[10px] text-emerald-300">Pintu Masuk Gate Utama</span>
                </div>
            </div>
        </div>

        <!-- POTONGAN GERIGI TIKET KIRI & KANAN -->
        <div class="relative flex items-center justify-between px-0 -my-3.5 z-20 pointer-events-none">
            <div class="w-7 h-7 rounded-full bg-[#0E1F18] border-r border-white/15 -ml-3.5 shadow-inner"></div>
            <div class="flex-1 border-t-2 border-dashed border-white/20 mx-3"></div>
            <div class="w-7 h-7 rounded-full bg-[#0E1F18] border-l border-white/15 -mr-3.5 shadow-inner"></div>
        </div>

        <!-- TICKET BODY: KAYA ELEMEN, STATUS, INFO & FAST CHECK-IN -->
        <div class="p-6 sm:p-8 space-y-6">

            <!-- Card QR Scanner Modern dengan Frame Emas -->
            <div class="p-6 rounded-3xl bg-gradient-to-b from-white/10 to-white/5 border border-white/15 flex flex-col md:flex-row items-center justify-between gap-6 relative overflow-hidden shadow-xl">
                <!-- Watermark Background Daun -->
                <div class="absolute -right-8 -bottom-8 opacity-10 pointer-events-none">
                    <i class="ti ti-qrcode text-[160px] text-[#4ADE80]"></i>
                </div>

                <!-- Bagian QR Code -->
                <div class="flex flex-col items-center justify-center shrink-0">
                    <div class="p-3.5 bg-white rounded-2xl shadow-xl border-4 border-[#4ADE80]/30 inline-block">
                        <img src="https://api.qrserver.com/v1/create-qr-code/?size=180x180&data={{ urlencode($code) }}"
                             alt="QR Code Ticket" class="w-36 h-36 sm:w-40 sm:h-40 object-contain mx-auto"
                             onerror="this.src='https://dummyimage.com/180x180/12281F/ffffff&text={{ $code }}'">
                    </div>
                    <span class="mt-2 text-[10px] text-gray-400 font-semibold flex items-center gap-1">
                        <i class="ti ti-scan text-emerald-400"></i> Scan di Gerbang Masuk
                    </span>
                </div>

                <!-- Detail Kode & Status Tiket -->
                <div class="flex-1 space-y-3 text-center md:text-left">
                    <div>
                        <span class="text-[10px] text-gray-400 uppercase tracking-widest font-bold">Kode Unik Tiket Wisata</span>
                        <h2 class="text-2xl sm:text-3xl font-black text-white font-mono tracking-wider mt-0.5">{{ $code }}</h2>
                    </div>

                    <div class="flex flex-wrap items-center justify-center md:justify-start gap-2">
                        <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-black bg-[#4ADE80]/20 text-[#4ADE80] border border-[#4ADE80]/40">
                            <i class="ti ti-circle-check-filled"></i> STATUS: VALID & AKTIF
                        </span>
                        <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-bold bg-[#E5A93C]/20 text-[#E5A93C] border border-[#E5A93C]/30">
                            <i class="ti ti-sparkles"></i> AKSES PENUH
                        </span>
                    </div>

                    <p class="text-[11px] text-gray-300 leading-relaxed">
                        Tunjukkan layar handphone Anda atau lembar cetak ini langsung kepada petugas loket untuk proses validasi instan.
                    </p>
                </div>
            </div>

            <!-- GRID 4 KOTAK INFORMASI LENGKAP -->
            <div class="grid grid-cols-2 md:grid-cols-4 gap-3.5">
                <!-- 1. Tanggal Kunjungan -->
                <div class="p-4 rounded-2xl bg-white/5 border border-white/10 flex flex-col justify-between">
                    <span class="text-[10px] font-bold text-gray-400 uppercase tracking-wider flex items-center gap-1">
                        <i class="ti ti-calendar text-[#4ADE80]"></i> Tanggal
                    </span>
                    <p class="text-xs sm:text-sm font-black text-white mt-1">{{ $order->visit_date->translatedFormat('d F Y') }}</p>
                    <span class="text-[9px] text-[#4ADE80] mt-1 font-semibold">08:00 - 17:30 WIB</span>
                </div>

                <!-- 2. Jenis Paket / Tiket -->
                <div class="p-4 rounded-2xl bg-white/5 border border-white/10 flex flex-col justify-between">
                    <span class="text-[10px] font-bold text-gray-400 uppercase tracking-wider flex items-center gap-1">
                        <i class="ti ti-ticket text-[#E5A93C]"></i> Kategori
                    </span>
                    <p class="text-xs sm:text-sm font-black text-white mt-1 truncate" title="{{ $ticketName }}">{{ $ticketName }}</p>
                    <span class="text-[9px] text-gray-400 mt-1">Akses Wahana</span>
                </div>

                <!-- 3. Atas Nama Pemesan -->
                <div class="p-4 rounded-2xl bg-white/5 border border-white/10 flex flex-col justify-between">
                    <span class="text-[10px] font-bold text-gray-400 uppercase tracking-wider flex items-center gap-1">
                        <i class="ti ti-user text-blue-400"></i> Pemesan
                    </span>
                    <p class="text-xs sm:text-sm font-black text-white mt-1 truncate" title="{{ $order->user->name }}">{{ $order->user->name }}</p>
                    <span class="text-[9px] text-gray-400 mt-1">Pengunjung Utama</span>
                </div>

                <!-- 4. Jumlah Peserta -->
                <div class="p-4 rounded-2xl bg-white/5 border border-white/10 flex flex-col justify-between">
                    <span class="text-[10px] font-bold text-gray-400 uppercase tracking-wider flex items-center gap-1">
                        <i class="ti ti-users text-purple-400"></i> Kapasitas
                    </span>
                    <p class="text-xs sm:text-sm font-black text-[#E5A93C] mt-1">{{ $order->items->sum('qty') }} Orang</p>
                    <span class="text-[9px] text-emerald-400 mt-1 font-semibold">Semua Usia</span>
                </div>
            </div>

            <!-- KOTAK KHUSUS PENGAJUAN SEKOLAH (JIKA ADA) -->
            @if($order->schoolSubmission)
                <div class="p-4 rounded-2xl bg-amber-500/10 border border-amber-500/30 flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-amber-500/20 text-[#E5A93C] flex items-center justify-center text-xl shrink-0">
                        <i class="ti ti-school"></i>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-white">Rombongan Resmi: {{ $order->schoolSubmission->school_name }}</p>
                        <p class="text-[11px] text-amber-200/80 mt-0.5">Penanggung Jawab: {{ $order->schoolSubmission->pic_name }} &bull; {{ $order->schoolSubmission->pic_phone }}</p>
                    </div>
                </div>
            @endif

            <!-- FASILITAS & BENEFIT TIKET RESMI -->
            <div class="p-4 rounded-2xl bg-white/5 border border-white/10">
                <span class="text-xs font-bold text-white flex items-center gap-2 mb-3">
                    <i class="ti ti-badge-check text-[#4ADE80] text-base"></i> Fasilitas Termasuk dalam Tiket Ini:
                </span>
                <div class="grid grid-cols-2 sm:grid-cols-3 gap-2.5 text-[11px] text-gray-300">
                    <div class="flex items-center gap-2">
                        <i class="ti ti-check text-[#4ADE80]"></i>
                        <span>Akses Seluruh Area Mini Zoo</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <i class="ti ti-check text-[#4ADE80]"></i>
                        <span>Wahana Playground & Danau</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <i class="ti ti-check text-[#4ADE80]"></i>
                        <span>Spot Foto & Gazebo</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <i class="ti ti-check text-[#4ADE80]"></i>
                        <span>Fasilitas Musholla & Toilet</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <i class="ti ti-check text-[#4ADE80]"></i>
                        <span>Asuransi Keselamatan</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <i class="ti ti-check text-[#4ADE80]"></i>
                        <span>Free Wi-Fi Area Publik</span>
                    </div>
                </div>
            </div>

            <!-- KETENTUAN PENUKARAN & INFO PENTING -->
            <div class="border-t border-dashed border-white/15 pt-5 text-[11px] text-gray-400 space-y-1.5">
                <p class="font-bold text-gray-300 flex items-center gap-1.5">
                    <i class="ti ti-info-circle text-amber-400"></i> Ketentuan & Panduan Pengunjung:
                </p>
                <ul class="list-disc list-inside space-y-1 text-gray-400 pl-1">
                    <li>E-Ticket resmi ini berlaku sebagai akses masuk satu kali pada tanggal kunjungan yang ditentukan.</li>
                    <li>Tiket tidak dapat diuangkan kembali (*non-refundable*), namun dapat dijadwalkan ulang melalui admin bila cuaca ekstrem.</li>
                    <li>Dilarang memberi makan satwa secara sembarangan selain pakan resmi yang disediakan pengelola.</li>
                </ul>
            </div>

            <!-- FOOTER PASS BRANDING -->
            <div class="pt-3 border-t border-white/10 flex items-center justify-between text-[10px] text-gray-400">
                <div class="flex items-center gap-1.5 text-[#4ADE80]">
                    <i class="ti ti-trees"></i>
                    <span class="font-bold text-white">The Nice Park Rumpin</span> &bull; Wisata Edukasi & Rekreasi Keluarga
                </div>
                <span>Dicetak: {{ now()->translatedFormat('d M Y, H:i') }} WIB</span>
            </div>
        </div>
    </div>
</div>
@endsection
