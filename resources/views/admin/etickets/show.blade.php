@extends('layouts.admin')

@section('title', 'Official Group E-Ticket')

@section('content')

<div class="space-y-6 max-w-5xl mx-auto pb-12">
    <!-- Header Page Emerald Dark Luxury -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-[#12281F] p-6 rounded-3xl border border-white/10 shadow-lg">
        <div>
            <div class="flex items-center gap-2 mb-1">
                <a href="{{ route('admin.etickets') }}" class="text-xs font-bold text-gray-400 hover:text-[#4ADE80] transition flex items-center gap-1">
                    <i class="ti ti-arrow-left"></i> Kembali ke Daftar E-Ticket
                </a>
            </div>
            <h1 class="text-xl font-black text-white">Official Group E-Ticket</h1>
            <p class="text-xs text-gray-400 mt-0.5">Tiket barcode akses gerbang masuk rombongan The Nice Park Rumpin.</p>
        </div>
        <div class="flex items-center gap-2">
            <button onclick="window.print()" class="px-5 py-2.5 rounded-2xl bg-[#174E37] hover:bg-[#1f6648] text-white text-xs font-bold border border-[#4ADE80]/30 transition flex items-center gap-2 shadow-md">
                <i class="ti ti-printer text-base"></i> Cetak / Simpan PDF
            </button>
        </div>
    </div>

    @php
        $ticketCode = $order->eTickets->first()?->ticket_code ?? ('TNP-' . strtoupper(substr(md5($order->order_code ?? 'TICKET'), 0, 8)));
        $schoolName = $order->schoolSubmission->school_name ?? ($order->user->name ?? 'SMK Pesat');
        $participantsCount = $order->schoolSubmission->participants ?? ($order->items->sum('qty') ?: 32);
        $visitDate = $order->visit_date ? $order->visit_date->translatedFormat('d F Y') : '15 Desember 2026';
    @endphp

    {{-- GROUP E-TICKET LUXURY VIP PASS DARK --}}
    <div class="bg-[#12281F] rounded-3xl border border-white/15 shadow-2xl relative overflow-hidden flex flex-col lg:flex-row gap-6 p-6 sm:p-8">
        
        <!-- Ornamen Glow & Watermark -->
        <div class="absolute -right-12 -top-12 w-48 h-48 bg-[#4ADE80]/15 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute -left-12 -bottom-12 w-48 h-48 bg-[#E5A93C]/15 rounded-full blur-3xl pointer-events-none"></div>

        <!-- Kolom Kiri: Header Tiket, Foto HD, Info Rombongan & QR Barcode -->
        <div class="flex-1 space-y-6 relative z-10">
            <!-- Header Tiket Kiri -->
            <div class="flex items-start justify-between">
                <div class="flex items-center gap-3">
                    <img src="{{ asset('images/nice_park_logo_admin_hd.svg') }}" alt="Logo" class="h-10 w-auto object-contain drop-shadow">
                </div>
                <div class="flex items-center gap-2">
                    <span class="px-3 py-1 rounded-full text-[10px] font-black bg-[#4ADE80]/20 text-[#4ADE80] border border-[#4ADE80]/40 shadow-sm flex items-center gap-1">
                        <i class="ti ti-circle-check-filled"></i> VALID & TERVERIFIKASI
                    </span>
                    <span class="px-3 py-1 rounded-full text-[10px] font-black bg-[#E5A93C] text-emerald-950 shadow-sm uppercase tracking-wider">
                        GROUP PASS
                    </span>
                </div>
            </div>

            <div class="pt-1 border-t border-white/10">
                <span class="text-[10px] font-bold text-gray-400 uppercase tracking-widest block">Official Group Pass</span>
                <h2 class="text-2xl font-black text-white tracking-tight font-heading">{{ $schoolName }}</h2>
                <p class="text-xs text-[#E5A93C] font-semibold mt-0.5">The Nice Park Rumpin &bull; Wisata Edukasi Rombongan</p>
            </div>

            <!-- Kartu Interaktif Detail Rombongan + Foto HD & QR -->
            <div class="bg-white/5 rounded-2xl p-5 border border-white/10 flex flex-col sm:flex-row items-center gap-5">
                <!-- Foto HD Wahana Murni -->
                <div class="w-24 h-24 rounded-2xl overflow-hidden shrink-0 border border-white/15 shadow-md relative group">
                    <img src="{{ asset('images/pure_wahana_seru.jpg') }}" alt="Park" class="w-full h-full object-cover group-hover:scale-110 transition duration-300">
                    <div class="absolute inset-0 bg-black/20"></div>
                </div>

                <!-- Detail List Rombongan -->
                <div class="space-y-2.5 text-xs flex-1 w-full text-gray-200">
                    <div class="flex items-center gap-2.5">
                        <span class="w-6 h-6 rounded-lg bg-[#4ADE80]/20 text-[#4ADE80] flex items-center justify-center text-xs">
                            <i class="ti ti-users"></i>
                        </span>
                        <span class="font-bold text-white">{{ $participantsCount }} Peserta</span>
                        <span class="text-[10px] text-gray-400">({{ $participantsCount - 2 }} Siswa + 2 Guru Pembimbing)</span>
                    </div>
                    <div class="flex items-center gap-2.5">
                        <span class="w-6 h-6 rounded-lg bg-amber-500/20 text-[#E5A93C] flex items-center justify-center text-xs">
                            <i class="ti ti-calendar"></i>
                        </span>
                        <span class="text-gray-300">{{ $visitDate }} &bull; Sesi Kunjungan 08:00 WIB</span>
                    </div>
                    <div class="flex items-center gap-2.5 font-mono">
                        <span class="w-6 h-6 rounded-lg bg-blue-500/20 text-blue-400 flex items-center justify-center text-xs">
                            <i class="ti ti-ticket"></i>
                        </span>
                        <span>Kode Tiket : <strong class="text-[#4ADE80]">{{ $ticketCode }}</strong></span>
                    </div>
                </div>

                <!-- QR Code Scanner HD -->
                <div class="bg-white p-3 rounded-2xl border-2 border-[#4ADE80]/40 shadow-xl shrink-0 text-center">
                    <img src="https://api.qrserver.com/v1/create-qr-code/?size=120x120&data={{ urlencode($ticketCode) }}"
                         alt="QR Code" class="w-24 h-24 object-contain mx-auto"
                         onerror="this.src='https://dummyimage.com/120x120/12281F/ffffff&text={{ $ticketCode }}'">
                    <span class="text-[9px] text-gray-500 font-bold block mt-1">Scan di Gate Masuk</span>
                </div>
            </div>

            <!-- Footer Tiket Kiri: Ucapan & Fasilitas Cepat -->
            <div class="pt-3 border-t border-white/10 flex items-center justify-between text-xs text-gray-400">
                <span class="text-white font-bold flex items-center gap-1.5">
                    <i class="ti ti-sparkles text-[#4ADE80]"></i> Selamat berkunjung & bersenang-senang! 😊
                </span>
                <span class="text-[10px] text-emerald-300 font-mono">Pintu Gerbang Rombongan</span>
            </div>
        </div>

        <!-- Kolom Kanan: Informasi Penting & Aksi Fasilitas (Emerald Dark) -->
        <div class="w-full lg:w-80 bg-white/5 rounded-3xl p-6 border border-white/10 flex flex-col justify-between relative z-10 shadow-lg">
            <div class="space-y-4">
                <div class="flex items-center justify-between border-b border-white/10 pb-3">
                    <h4 class="text-xs font-bold text-white flex items-center gap-2">
                        <i class="ti ti-info-circle text-[#E5A93C]"></i> Informasi Penting
                    </h4>
                    <span class="text-[10px] text-[#4ADE80] font-semibold">Wajib Dibaca</span>
                </div>

                <ul class="space-y-3 text-xs text-gray-300">
                    <li class="flex items-start gap-2.5">
                        <i class="ti ti-circle-check text-[#4ADE80] text-base shrink-0 mt-0.5"></i>
                        <span>Tunjukkan barcode QR Code ini kepada petugas loket rombongan saat check-in.</span>
                    </li>
                    <li class="flex items-start gap-2.5">
                        <i class="ti ti-circle-check text-[#4ADE80] text-base shrink-0 mt-0.5"></i>
                        <span>Tiket mencakup seluruh siswa dan guru pendamping yang telah terdaftar.</span>
                    </li>
                    <li class="flex items-start gap-2.5">
                        <i class="ti ti-circle-check text-[#4ADE80] text-base shrink-0 mt-0.5"></i>
                        <span>Fasilitas tour guide akan menunggu rombongan di gazebo utama pintu masuk.</span>
                    </li>
                    <li class="flex items-start gap-2.5">
                        <i class="ti ti-circle-check text-[#4ADE80] text-base shrink-0 mt-0.5"></i>
                        <span>Dilarang membawa makanan dari luar ke area Mini Zoo.</span>
                    </li>
                </ul>

                <!-- Fasilitas Badge -->
                <div class="pt-2 border-t border-white/10">
                    <span class="text-[10px] font-bold text-gray-400 uppercase tracking-wider block mb-2">Benefit Termasuk:</span>
                    <div class="flex flex-wrap gap-1.5">
                        <span class="px-2.5 py-1 rounded-lg bg-white/10 text-emerald-200 text-[10px] font-semibold">Mini Zoo</span>
                        <span class="px-2.5 py-1 rounded-lg bg-white/10 text-emerald-200 text-[10px] font-semibold">Playground</span>
                        <span class="px-2.5 py-1 rounded-lg bg-white/10 text-emerald-200 text-[10px] font-semibold">Tour Guide</span>
                        <span class="px-2.5 py-1 rounded-lg bg-white/10 text-emerald-200 text-[10px] font-semibold">Free Parkir Bus</span>
                    </div>
                </div>
            </div>

            <div class="mt-6 pt-4 border-t border-white/10 space-y-2">
                <button onclick="window.print()" class="w-full py-3 rounded-2xl bg-[#174E37] hover:bg-[#1f6648] text-white text-xs font-bold border border-[#4ADE80]/30 transition shadow-md flex items-center justify-center gap-2">
                    <i class="ti ti-download text-sm"></i> Download / Print E-Ticket
                </button>
            </div>
        </div>

    </div>
</div>

@endsection
