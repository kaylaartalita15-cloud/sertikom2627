@extends('layouts.pelanggan')

@section('title', 'Pesanan Saya')

@section('content')
<div class="max-w-7xl mx-auto px-6 lg:px-14 py-8 space-y-6 text-[#2D4739]">
    
    <!-- Header Botanical Emerald -->
    <div class="bg-gradient-to-r from-[#2D4739] to-[#1D3127] rounded-3xl p-7 lg:p-8 relative overflow-hidden shadow-xl flex flex-col md:flex-row md:items-center justify-between gap-4 text-white">
        <div>
            <span class="inline-block px-3 py-1 rounded-full bg-[#A3E635]/20 text-[#A3E635] text-[10px] font-bold uppercase tracking-wider mb-2 border border-[#A3E635]/30">
                Pusat Transaksi & E-Ticket
            </span>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-white tracking-tight">Riwayat Pesanan Saya</h1>
            <p class="text-xs sm:text-sm text-emerald-100/90 mt-1">
                Pantau status pesanan tiket, selesaikan pembayaran, dan unduh E-Ticket resmi ber-QR Code Anda.
            </p>
        </div>
        <a href="{{ route('pelanggan.tickets') }}"
           class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-[#E5A93C] hover:bg-[#d69b30] text-emerald-950 font-bold text-xs shadow-md transition shrink-0">
            <i class="ti ti-plus text-sm"></i>
            <span>Pesan Tiket Baru</span>
        </a>
    </div>

    <!-- List Pesanan -->
    <div class="space-y-4">
        @forelse($orders as $order)
            <div class="bg-[#FAF7EE] rounded-3xl p-6 border border-[#2D4739]/10 shadow-md hover:border-[#2D4739]/30 transition flex flex-col md:flex-row md:items-center justify-between gap-6">
                <div class="flex items-start gap-4">
                    <div class="w-13 h-13 rounded-2xl {{ $order->status === 'lunas' ? 'bg-[#E5E8D5] text-[#2D4739]' : 'bg-amber-100 text-[#D97706]' }} flex items-center justify-center text-2xl shrink-0 border border-[#2D4739]/10">
                        <i class="ti {{ $order->status === 'lunas' ? 'ti-ticket' : 'ti-clock-dollar' }}"></i>
                    </div>
                    <div>
                        <div class="flex items-center gap-2.5 flex-wrap">
                            <span class="font-mono text-xs font-bold text-gray-500">#{{ $order->order_code }}</span>
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold {{ $order->school_submission_id ? 'bg-amber-100 text-amber-800 border border-amber-300' : 'bg-[#E5E8D5] text-[#2D4739] border border-[#2D4739]/15' }}">
                                {{ $order->school_submission_id ? 'Paket Sekolah' : 'Tiket Reguler' }}
                            </span>
                            @if($order->status === 'lunas')
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-[#2D4739] text-[#A3E635] flex items-center gap-1 shadow-xs">
                                    <i class="ti ti-check"></i> Pembayaran Lunas
                                </span>
                            @elseif($order->status === 'menunggu_pembayaran')
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-amber-100 text-amber-800 border border-amber-300 flex items-center gap-1">
                                    <i class="ti ti-clock"></i> Menunggu Pembayaran
                                </span>
                            @else
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-gray-200 text-gray-700">
                                    {{ ucfirst($order->status) }}
                                </span>
                            @endif
                        </div>

                        <h3 class="text-base font-extrabold text-[#2D4739] mt-2">
                            {{ $order->items->first()?->ticket?->name ?? 'Pesanan Tiket The Nice Park' }}
                        </h3>

                        <div class="flex items-center gap-4 mt-1.5 text-xs text-gray-600">
                            <span><i class="ti ti-calendar mr-1 text-[#2D4739]"></i> Kunjungan: <strong class="text-[#2D4739]">{{ $order->visit_date->translatedFormat('d F Y') }}</strong></span>
                            <span>&bull;</span>
                            <span>{{ $order->items->sum('qty') }} Orang / Peserta</span>
                        </div>
                    </div>
                </div>

                <div class="flex md:flex-col items-center md:items-end justify-between md:justify-center border-t md:border-t-0 pt-4 md:pt-0 border-[#2D4739]/10 gap-2">
                    <div class="text-left md:text-right">
                        <span class="text-[10px] text-gray-500 font-semibold uppercase tracking-wider">Total Tagihan</span>
                        <p class="text-lg font-black text-[#D97706]">Rp {{ number_format($order->total, 0, ',', '.') }}</p>
                    </div>

                    <div class="flex items-center gap-2">
                        @if($order->status === 'lunas')
                            <a href="{{ route('pelanggan.order.eticket', $order->id) }}"
                               class="px-5 py-2 rounded-full bg-[#2D4739] hover:bg-[#1f3328] text-white font-bold text-xs transition flex items-center gap-1.5 shadow-sm">
                                <i class="ti ti-qrcode"></i>
                                <span>Lihat E-Ticket</span>
                            </a>
                        @else
                            <a href="{{ route('pelanggan.order.show', $order->id) }}"
                               class="px-5 py-2 rounded-full bg-[#E5A93C] hover:bg-[#d69b30] text-emerald-950 font-bold text-xs transition flex items-center gap-1.5 shadow-sm">
                                <i class="ti ti-credit-card"></i>
                                <span>Bayar Sekarang</span>
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="bg-[#FAF7EE] rounded-3xl p-12 text-center border border-[#2D4739]/10 shadow-md">
                <div class="w-16 h-16 rounded-full bg-[#E5E8D5] text-[#2D4739] flex items-center justify-center mx-auto mb-3 text-2xl border border-[#2D4739]/15">
                    <i class="ti ti-ticket-off"></i>
                </div>
                <h4 class="text-base font-extrabold text-[#2D4739]">Belum Ada Riwayat Pesanan</h4>
                <p class="text-xs text-gray-600 mt-1 max-w-sm mx-auto">
                    Yuk, pesan tiket kunjungan Anda sekarang dan dapatkan pengalaman berwisata seru di The Nice Park Rumpin!
                </p>
                <div class="mt-5">
                    <a href="{{ route('pelanggan.tickets') }}"
                       class="px-6 py-2.5 rounded-full bg-[#2D4739] hover:bg-[#1f3328] text-white text-xs font-bold transition inline-flex items-center gap-2 shadow-sm">
                        <i class="ti ti-ticket text-sm"></i>
                        <span>Pesan Tiket Sekarang</span>
                    </a>
                </div>
            </div>
        @endforelse
    </div>
</div>
@endsection
