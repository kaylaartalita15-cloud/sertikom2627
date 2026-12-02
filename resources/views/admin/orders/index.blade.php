@extends('layouts.admin')

@section('title', 'Data Pesanan')

@section('content')

{{-- BREADCRUMB --}}
<div class="text-[11px] text-gray-400 mb-1">
    Dashboard &gt; <span class="font-bold text-white">Data Pesanan</span>
</div>

<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-2">
    <h1 class="text-xl font-black text-white">Data Pesanan</h1>

    <div class="flex items-center gap-2">
        <form method="GET" action="{{ route('admin.orders') }}" class="flex items-center gap-2">
            <div class="relative">
                <i class="ti ti-search absolute left-3 top-3 text-xs text-gray-400"></i>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama sekolah / kode..."
                       class="pl-8 pr-3 py-2 rounded-xl bg-white/5 border border-white/15 text-xs text-white placeholder-gray-500 w-52 focus:outline-none focus:ring-2 focus:ring-[#4ADE80]">
            </div>
            <button type="submit" class="flex items-center gap-1.5 px-4 py-2 rounded-xl bg-[#174E37] text-white text-xs font-bold border border-[#4ADE80]/30 hover:bg-[#1f6648] transition">
                <i class="ti ti-filter text-xs"></i> Cari
            </button>
        </form>
    </div>
</div>

{{-- BANNER KELOLA PESANAN DARK LUXURY --}}
<div class="rounded-3xl p-5 flex items-center justify-between overflow-hidden shadow-lg border border-white/10 bg-[#12281F]">
    <div class="flex items-center gap-3 text-xs text-gray-300 font-medium">
        <span class="p-2 bg-[#4ADE80]/20 text-[#4ADE80] border border-[#4ADE80]/30 rounded-xl">
            <i class="ti ti-clipboard-list text-lg"></i>
        </span>
        <span>Kelola seluruh pesanan tiket umum dan paket rombongan sekolah The Nice Park Rumpin secara terpusat.</span>
    </div>
    <span class="px-3 py-1 rounded-full text-[10px] font-bold bg-white/10 text-[#4ADE80] border border-white/10">
        Status Terkini
    </span>
</div>

{{-- TAB FILTER STATUS DARK --}}
<div class="flex items-center gap-6 border-b border-white/10 text-xs font-bold pt-2">
    <a href="{{ route('admin.orders', ['tab' => 'semua']) }}"
       class="pb-2.5 transition {{ $tab === 'semua' ? 'text-[#4ADE80] border-b-2 border-[#4ADE80]' : 'text-gray-400 hover:text-white' }}">
        Semua
    </a>
    <a href="{{ route('admin.orders', ['tab' => 'menunggu']) }}"
       class="pb-2.5 transition {{ $tab === 'menunggu' ? 'text-[#4ADE80] border-b-2 border-[#4ADE80]' : 'text-gray-400 hover:text-white' }}">
        Menunggu
    </a>
    <a href="{{ route('admin.orders', ['tab' => 'disetujui']) }}"
       class="pb-2.5 transition {{ $tab === 'disetujui' ? 'text-[#4ADE80] border-b-2 border-[#4ADE80]' : 'text-gray-400 hover:text-white' }}">
        Disetujui
    </a>
    <a href="{{ route('admin.orders', ['tab' => 'pembayaran']) }}"
       class="pb-2.5 transition {{ $tab === 'pembayaran' ? 'text-[#4ADE80] border-b-2 border-[#4ADE80]' : 'text-gray-400 hover:text-white' }}">
        Pembayaran
    </a>
    <a href="{{ route('admin.orders', ['tab' => 'selesai']) }}"
       class="pb-2.5 transition {{ $tab === 'selesai' ? 'text-[#4ADE80] border-b-2 border-[#4ADE80]' : 'text-gray-400 hover:text-white' }}">
        Selesai
    </a>
</div>

{{-- TABEL DATA PESANAN DARK --}}
<div class="bg-[#12281F] rounded-3xl border border-white/10 shadow-lg overflow-hidden">
    <table class="w-full text-left text-xs text-gray-300">
        <thead class="bg-white/5 text-gray-400 font-semibold border-b border-white/10 text-[10px] uppercase tracking-wider">
            <tr>
                <th class="p-4 pl-6">Kode Pesanan</th>
                <th class="p-4">Nama Pelanggan / Sekolah</th>
                <th class="p-4">Tanggal Kunjungan</th>
                <th class="p-4">Jumlah Peserta / Total</th>
                <th class="p-4">Status</th>
                <th class="p-4 pr-6 text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-white/5">
            @forelse($orders as $order)
                <tr class="hover:bg-white/5 transition">
                    <td class="p-4 pl-6 font-mono font-bold text-white">
                        {{ $order->order_code }}
                    </td>
                    <td class="p-4">
                        <span class="font-bold text-white text-xs">{{ $order->schoolSubmission->school_name ?? $order->user->name }}</span>
                        @if($order->schoolSubmission)
                            <div class="text-[10px] text-[#4ADE80]">PIC: {{ $order->schoolSubmission->pic_name }}</div>
                        @else
                            <div class="text-[10px] text-gray-400">Pengunjung Umum</div>
                        @endif
                    </td>
                    <td class="p-4 text-gray-300">
                        {{ $order->visit_date ? $order->visit_date->format('d M Y') : '-' }}
                    </td>
                    <td class="p-4">
                        <span class="font-bold text-white">Rp {{ number_format($order->total, 0, ',', '.') }}</span>
                        @if($order->discount_amount > 0)
                            <div class="text-[10px] text-[#4ADE80]">Diskon: -Rp {{ number_format($order->discount_amount, 0, ',', '.') }}</div>
                        @endif
                    </td>
                    <td class="p-4">
                        @if($order->status === 'lunas')
                            <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-[#4ADE80]/20 text-[#4ADE80] border border-[#4ADE80]/30">
                                Selesai / Lunas
                            </span>
                        @elseif($order->status === 'menunggu_verifikasi')
                            <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-blue-500/20 text-blue-400 border border-blue-500/30">
                                Menunggu Verifikasi
                            </span>
                        @else
                            <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-amber-500/20 text-[#E5A93C] border border-[#E5A93C]/30">
                                Menunggu Bayar
                            </span>
                        @endif
                    </td>
                    <td class="p-4 pr-6 text-right space-x-2">
                        <a href="{{ route('admin.orders.show', $order->id) }}" 
                           class="px-3 py-1.5 rounded-xl bg-white/5 hover:bg-white/10 border border-white/10 text-white font-bold text-xs transition inline-flex items-center gap-1">
                            <i class="ti ti-eye"></i> Detail
                        </a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="p-12 text-center text-gray-400">
                        <i class="ti ti-clipboard-off text-4xl mb-2 block opacity-40"></i>
                        Belum ada pesanan pada kategori tab ini.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    @if($orders->hasPages())
        <div class="p-4 border-t border-white/10">
            {{ $orders->links() }}
        </div>
    @endif
</div>

@endsection
