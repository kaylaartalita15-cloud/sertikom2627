@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')

{{-- BANNER HERO HD THE NICE PARK RUMPIN --}}
<section class="relative overflow-hidden rounded-3xl min-h-[185px] shadow-xl flex items-center p-7 sm:p-8 border border-[#2D4739]/20"
    style="background: linear-gradient(90deg, rgba(29, 49, 39, 0.96) 0%, rgba(45, 71, 57, 0.88) 48%, rgba(45, 71, 57, 0.35) 100%), url('{{ asset('images/hero_roavia_nicepark.jpg') }}'); background-size: cover; background-position: center;">
    <div class="relative z-10 max-w-xl">
        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-extrabold bg-[#A3E635]/20 border border-[#A3E635]/40 mb-2.5" style="color: #A3E635 !important;">
            <i class="ti ti-sparkles"></i> Executive Control Center
        </span>
        <h1 class="text-2xl md:text-3xl font-black tracking-tight leading-tight font-heading" style="color: #FFFFFF !important;">The Nice Park Rumpin</h1>
        <p class="mt-1.5 text-xs sm:text-sm leading-relaxed font-medium" style="color: rgba(243, 239, 224, 0.9) !important;">
            Pusat kendali operasional, pemesanan tiket, paket rombongan sekolah, dan pembukuan arus kas The Nice Park Rumpin.
        </p>
        <div class="mt-5 flex flex-wrap items-center gap-3">
            <a href="{{ route('admin.orders') }}"
               class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl bg-[#A3E635] hover:bg-[#b8f154] text-xs font-black shadow-md transition" style="color: #081F13 !important;">
                <i class="ti ti-clipboard-list"></i>
                <span style="color: #081F13 !important;">Kelola Pesanan</span>
            </a>
            <a href="{{ route('admin.finances.index') }}"
               class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl bg-[#FAF7EE] hover:bg-white text-xs font-extrabold shadow-sm transition" style="color: #2D4739 !important;">
                <i class="ti ti-cash-banknote"></i>
                <span style="color: #2D4739 !important;">Laporan Kas</span>
            </a>
        </div>
    </div>
</section>

{{-- 4 KARTU STATISTIK EMERALD DARK LUXURY --}}
<section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
    <!-- Total Pesanan -->
    <div class="bg-[#12281F] rounded-3xl p-5 border border-white/10 shadow-lg flex items-center justify-between">
        <div class="flex items-center gap-3.5">
            <div class="w-12 h-12 rounded-2xl bg-amber-500/20 text-[#E5A93C] border border-[#E5A93C]/30 flex items-center justify-center text-2xl shadow-sm">
                <i class="ti ti-ticket"></i>
            </div>
            <div>
                <p class="text-[11px] font-medium text-gray-400 uppercase tracking-wider">Total Pesanan</p>
                <div class="flex items-baseline gap-2 mt-0.5">
                    <span class="text-2xl font-black text-white">128</span>
                    <span class="text-[10px] text-[#4ADE80] font-semibold">&uarr; +12%</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Tiket Terjual -->
    <div class="bg-[#12281F] rounded-3xl p-5 border border-white/10 shadow-lg flex items-center justify-between">
        <div class="flex items-center gap-3.5">
            <div class="w-12 h-12 rounded-2xl bg-[#4ADE80]/20 text-[#4ADE80] border border-[#4ADE80]/30 flex items-center justify-center text-2xl shadow-sm">
                <i class="ti ti-receipt"></i>
            </div>
            <div>
                <p class="text-[11px] font-medium text-gray-400 uppercase tracking-wider">Tiket Terjual</p>
                <div class="flex items-baseline gap-2 mt-0.5">
                    <span class="text-2xl font-black text-white">356</span>
                    <span class="text-[10px] text-[#4ADE80] font-semibold">&uarr; +8%</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Menunggu Pembayaran -->
    <div class="bg-[#12281F] rounded-3xl p-5 border border-white/10 shadow-lg flex items-center justify-between">
        <div class="flex items-center gap-3.5">
            <div class="w-12 h-12 rounded-2xl bg-orange-500/20 text-orange-400 border border-orange-500/30 flex items-center justify-center text-2xl shadow-sm">
                <i class="ti ti-clock"></i>
            </div>
            <div>
                <p class="text-[11px] font-medium text-gray-400 uppercase tracking-wider">Menunggu Bayar</p>
                <div class="flex items-baseline gap-2 mt-0.5">
                    <span class="text-2xl font-black text-white">12</span>
                    <span class="text-[10px] text-rose-400 font-semibold">&darr; -2%</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Pengajuan Sekolah -->
    <div class="bg-[#12281F] rounded-3xl p-5 border border-white/10 shadow-lg flex items-center justify-between">
        <div class="flex items-center gap-3.5">
            <div class="w-12 h-12 rounded-2xl bg-purple-500/20 text-purple-400 border border-purple-500/30 flex items-center justify-center text-2xl shadow-sm">
                <i class="ti ti-school"></i>
            </div>
            <div>
                <p class="text-[11px] font-medium text-gray-400 uppercase tracking-wider">Paket Sekolah</p>
                <div class="flex items-baseline gap-2 mt-0.5">
                    <span class="text-2xl font-black text-white">5</span>
                    <span class="text-[10px] text-[#4ADE80] font-semibold">&uarr; +1%</span>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- GRAFIK PEMESANAN & PENGAJUAN TERBARU DARK --}}
<div class="grid grid-cols-1 lg:grid-cols-3 gap-5">

    <!-- Grafik Pemesanan Chart.js (2 Kolom) -->
    <div class="lg:col-span-2 bg-[#12281F] rounded-3xl p-6 border border-white/10 shadow-lg">
        <div class="flex items-center justify-between mb-5">
            <div>
                <h2 class="text-sm font-bold text-white">Tren Kunjungan & Pemesanan</h2>
                <p class="text-[11px] text-gray-400">Statistik reservasi tiket reguler dan kunjungan sekolah 7 hari terakhir</p>
            </div>
            <div class="flex items-center gap-4 text-[11px] text-gray-300">
                <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-[#4ADE80]"></span> Tiket Reguler</span>
                <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-[#E5A93C]"></span> Paket Sekolah</span>
            </div>
        </div>

        <div class="h-56 w-full">
            <canvas id="orderChart"></canvas>
        </div>
    </div>

    <!-- Pengajuan Terbaru (1 Kolom) -->
    <div class="bg-[#12281F] rounded-3xl p-6 border border-white/10 shadow-lg flex flex-col justify-between">
        <div>
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-sm font-bold text-white">Pengajuan Sekolah</h2>
                <a href="{{ route('admin.schools') }}" class="text-[11px] font-semibold text-[#4ADE80] hover:underline flex items-center gap-0.5">
                    Lihat Semua &rarr;
                </a>
            </div>

            <div class="space-y-3.5">
                <!-- SMK Pesat -->
                <div class="flex items-center justify-between py-2 border-b border-white/5">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-xl bg-white/5 border border-white/10 flex items-center justify-center text-[#E5A93C] text-lg">
                            <i class="ti ti-building"></i>
                        </div>
                        <div>
                            <p class="text-xs font-bold text-white">SMK Pesat</p>
                            <p class="text-[11px] text-gray-400">32 peserta &bull; 12 Des 2026</p>
                        </div>
                    </div>
                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-amber-500/20 text-[#E5A93C] border border-[#E5A93C]/30">
                        Menunggu
                    </span>
                </div>

                <!-- SMP Harapan Bangsa -->
                <div class="flex items-center justify-between py-2 border-b border-white/5">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-xl bg-white/5 border border-white/10 flex items-center justify-center text-[#4ADE80] text-lg">
                            <i class="ti ti-building"></i>
                        </div>
                        <div>
                            <p class="text-xs font-bold text-white">SMP Harapan Bangsa</p>
                            <p class="text-[11px] text-gray-400">45 peserta &bull; 15 Des 2026</p>
                        </div>
                    </div>
                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-[#4ADE80]/20 text-[#4ADE80] border border-[#4ADE80]/30">
                        Disetujui
                    </span>
                </div>

                <!-- SMA Citra Mandiri -->
                <div class="flex items-center justify-between py-2">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-xl bg-white/5 border border-white/10 flex items-center justify-center text-[#4ADE80] text-lg">
                            <i class="ti ti-building"></i>
                        </div>
                        <div>
                            <p class="text-xs font-bold text-white">SMA Citra Mandiri</p>
                            <p class="text-[11px] text-gray-400">60 peserta &bull; 18 Des 2026</p>
                        </div>
                    </div>
                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-[#4ADE80]/20 text-[#4ADE80] border border-[#4ADE80]/30">
                        Disetujui
                    </span>
                </div>
            </div>
        </div>

        <div class="pt-4 mt-2 border-t border-white/5">
            <a href="{{ route('admin.schools') }}" class="w-full py-2.5 rounded-xl bg-white/5 hover:bg-white/10 border border-white/10 text-xs font-bold text-center block text-gray-300 hover:text-white transition">
                Tinjau Semua Pengajuan
            </a>
        </div>
    </div>
</div>

@push('scripts')
<script>
    const ctx = document.getElementById('orderChart').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'],
            datasets: [
                {
                    label: 'Tiket Reguler',
                    data: [50, 75, 60, 90, 85, 140, 120],
                    borderColor: '#4ADE80',
                    backgroundColor: 'rgba(74, 222, 128, 0.15)',
                    fill: true,
                    tension: 0.4,
                    pointRadius: 4,
                    pointBackgroundColor: '#4ADE80',
                },
                {
                    label: 'Paket Sekolah',
                    data: [30, 45, 50, 40, 60, 95, 80],
                    borderColor: '#E5A93C',
                    backgroundColor: 'rgba(229, 169, 60, 0.1)',
                    fill: true,
                    tension: 0.4,
                    pointRadius: 4,
                    pointBackgroundColor: '#E5A93C',
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { 
                legend: { display: false },
                tooltip: {
                    backgroundColor: '#0E1F18',
                    titleColor: '#fff',
                    bodyColor: '#4ADE80',
                    borderColor: 'rgba(255,255,255,0.1)',
                    borderWidth: 1,
                    padding: 10,
                    boxPadding: 4,
                    usePointStyle: true
                }
            },
            scales: {
                y: { 
                    beginAtZero: true, 
                    grid: { color: 'rgba(255, 255, 255, 0.05)' }, 
                    ticks: { color: '#94a3b8', font: { size: 10 } } 
                },
                x: { 
                    grid: { color: 'rgba(255, 255, 255, 0.05)' }, 
                    ticks: { color: '#94a3b8', font: { size: 10 } } 
                }
            }
        }
    });
</script>
@endpush

@endsection
