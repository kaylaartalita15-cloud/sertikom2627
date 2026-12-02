@extends('layouts.admin')

@section('title', 'Detail Pesanan #' . $order->order_code)

@section('content')
<div class="space-y-5">
    {{-- BREADCRUMB & BACK --}}
    <div class="flex items-center justify-between">
        <div>
            <div class="text-[11px] text-gray-500 mb-1">
                Data Pesanan &gt; <span class="font-bold text-[#2D4739]">#{{ $order->order_code }}</span>
            </div>
            <h1 class="text-lg font-black text-[#2D4739]">Detail Pesanan Pengunjung</h1>
        </div>
        <a href="{{ route('admin.orders') }}"
           class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl border border-[#2D4739]/15 bg-[#FAF7EE] text-xs font-bold text-[#2D4739] hover:bg-[#E5E8D5] shadow-xs transition">
            <i class="ti ti-arrow-left"></i> Kembali
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
        <!-- Info Utama Pesanan (2 Kolom) -->
        <div class="lg:col-span-2 bg-[#FAF7EE] rounded-3xl p-6 border border-[#2D4739]/15 shadow-sm space-y-5">
            <div class="flex items-start justify-between gap-4 pb-4 border-b border-[#2D4739]/10">
                <div>
                    <h2 class="text-lg font-black text-[#2D4739]">
                        {{ $order->schoolSubmission?->school_name ?? ($order->user->name ?? 'Pengunjung') }}
                    </h2>
                    <p class="text-xs text-gray-500 font-mono mt-0.5">
                        Kode Pesanan: <strong class="text-[#2D4739]">#{{ $order->order_code }}</strong>
                    </p>
                    <p class="text-xs text-gray-600 mt-1">
                        Email: {{ $order->user->email ?? '-' }} &bull; Telp: {{ $order->schoolSubmission?->pic_phone ?? ($order->user->phone ?? '-') }}
                    </p>
                </div>

                @if($order->status === 'lunas')
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-[#2D4739] text-[#A3E635]">
                        <i class="ti ti-check mr-1"></i> Lunas
                    </span>
                @else
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-800 border border-amber-300">
                        <i class="ti ti-clock mr-1"></i> Menunggu Pembayaran
                    </span>
                @endif
            </div>

            <!-- 3 Info Box -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <div class="p-3.5 rounded-2xl bg-[#E5E8D5]/70 border border-[#2D4739]/10">
                    <span class="text-[10px] text-gray-500 font-bold uppercase block">Tanggal Kunjungan</span>
                    <span class="text-xs font-black text-[#2D4739] mt-0.5 block">
                        {{ $order->visit_date ? $order->visit_date->translatedFormat('d F Y') : '-' }}
                    </span>
                </div>
                <div class="p-3.5 rounded-2xl bg-[#E5E8D5]/70 border border-[#2D4739]/10">
                    <span class="text-[10px] text-gray-500 font-bold uppercase block">Jumlah Peserta</span>
                    <span class="text-xs font-black text-[#2D4739] mt-0.5 block">
                        {{ $order->items->sum('qty') }} Orang / Peserta
                    </span>
                </div>
                <div class="p-3.5 rounded-2xl bg-[#E5E8D5]/70 border border-[#2D4739]/10">
                    <span class="text-[10px] text-gray-500 font-bold uppercase block">Total Tagihan</span>
                    <span class="text-xs font-black text-[#D97706] mt-0.5 block">
                        Rp {{ number_format($order->total, 0, ',', '.') }}
                    </span>
                </div>
            </div>

            <!-- Rincian Item Tiket -->
            <div>
                <h3 class="text-xs font-black uppercase tracking-wider text-gray-500 mb-2">Rincian Tiket / Paket</h3>
                <div class="rounded-2xl border border-[#2D4739]/10 overflow-hidden bg-white">
                    <table class="w-full text-xs text-left">
                        <thead class="bg-[#E5E8D5] text-[#2D4739] font-bold">
                            <tr>
                                <th class="px-4 py-2.5">Nama Tiket / Paket</th>
                                <th class="px-4 py-2.5 text-center">Qty</th>
                                <th class="px-4 py-2.5 text-right">Harga</th>
                                <th class="px-4 py-2.5 text-right">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach($order->items as $item)
                                <tr>
                                    <td class="px-4 py-3 font-bold text-[#2D4739]">{{ $item->ticket->name ?? 'Tiket Wisata' }}</td>
                                    <td class="px-4 py-3 text-center">{{ $item->qty }}</td>
                                    <td class="px-4 py-3 text-right">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                                    <td class="px-4 py-3 text-right font-bold">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Panel Aksi Admin (1 Kolom) -->
        <div class="bg-[#FAF7EE] rounded-3xl p-6 border border-[#2D4739]/15 shadow-sm flex flex-col justify-between space-y-5">
            <div class="space-y-3">
                <h3 class="text-sm font-black text-[#2D4739]">Status &amp; Verifikasi</h3>
                <div class="p-4 rounded-2xl bg-[#E5E8D5]/70 border border-[#2D4739]/10 text-xs space-y-1.5">
                    <div class="flex justify-between">
                        <span class="text-gray-600">Metode Bayar:</span>
                        <span class="font-bold text-[#2D4739]">{{ $order->payment->payment_type ?? ($order->payment->method ?? 'Midtrans') }}</span>
                    </div>
                    @if($order->discount_amount > 0)
                        <div class="flex justify-between text-emerald-700">
                            <span>Diskon ({{ $order->coupon_code }}):</span>
                            <span class="font-bold">- Rp {{ number_format($order->discount_amount, 0, ',', '.') }}</span>
                        </div>
                    @endif
                    <div class="flex justify-between pt-2 border-t border-[#2D4739]/10">
                        <span class="font-bold text-[#2D4739]">Total Akhir:</span>
                        <span class="font-black text-[#D97706]">Rp {{ number_format($order->total, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>

            <div class="space-y-2.5">
                @if($order->status === 'menunggu_pembayaran')
                    <form method="POST" action="{{ route('admin.orders.verify', $order->id) }}">
                        @csrf
                        <button type="submit"
                                class="w-full py-3 rounded-2xl bg-[#2D4739] hover:bg-[#1f3328] text-white font-black text-xs transition shadow-md flex items-center justify-center gap-2">
                            <i class="ti ti-circle-check text-base text-[#A3E635]"></i>
                            <span>Verifikasi Lunas</span>
                        </button>
                    </form>
                @else
                    <a href="{{ route('admin.etickets.show', $order->id) }}"
                       class="w-full py-3 rounded-2xl bg-[#2D4739] hover:bg-[#1f3328] text-white font-black text-xs transition shadow-md flex items-center justify-center gap-2">
                        <i class="ti ti-qrcode text-base text-[#A3E635]"></i>
                        <span>Lihat E-Ticket Resmi</span>
                    </a>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
