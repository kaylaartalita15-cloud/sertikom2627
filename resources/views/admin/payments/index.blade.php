@extends('layouts.admin')

@section('title', 'Pembayaran & Transaksi')

@section('content')

<div class="space-y-6">
    <div class="bg-[#12281F] p-6 rounded-3xl border border-white/10 shadow-lg flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-xl font-black text-white">Monitoring Pembayaran Gateway</h1>
            <p class="text-xs text-gray-400 mt-1">Status transaksi Midtrans Payment Gateway dan mutasi verifikasi pesanan.</p>
        </div>
        <span class="px-3.5 py-1.5 rounded-full bg-[#E5E8D5] text-[#2D4739] text-xs font-extrabold shrink-0">
            Total: {{ $payments->total() }} Transaksi
        </span>
    </div>

    <!-- Search & Filter Bar -->
    <div class="bg-[#12281F] p-5 rounded-3xl border border-white/10 shadow-lg">
        <form method="GET" action="{{ route('admin.payments') }}" class="grid grid-cols-1 md:grid-cols-5 gap-3">
            <div class="md:col-span-2">
                <label class="block text-[11px] font-semibold text-gray-300 mb-1.5">Cari Pesanan / Pelanggan</label>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="No. pesanan, nama pelanggan, atau metode..."
                       class="w-full bg-white/5 border border-white/15 text-xs rounded-xl px-3.5 py-2.5 text-[#2D4739] placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-[#2D4739]">
            </div>

            <div>
                <label class="block text-[11px] font-semibold text-gray-300 mb-1.5">Status Gateway</label>
                <select name="status" class="w-full bg-white/5 border border-white/15 text-xs rounded-xl px-3 py-2.5 text-[#2D4739] font-semibold focus:outline-none focus:ring-2 focus:ring-[#2D4739]">
                    <option value="" class="bg-white text-[#2D4739]">Semua Status</option>
                    <option value="terverifikasi" class="bg-white text-[#2D4739]" {{ request('status') == 'terverifikasi' ? 'selected' : '' }}>Terverifikasi</option>
                    <option value="pending" class="bg-white text-[#2D4739]" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                </select>
            </div>

            <div>
                <label class="block text-[11px] font-semibold text-gray-300 mb-1.5">Tanggal</label>
                <input type="date" name="start_date" value="{{ request('start_date') }}"
                       class="w-full bg-white/5 border border-white/15 text-xs rounded-xl px-3 py-2.5 text-[#2D4739] focus:outline-none focus:ring-2 focus:ring-[#2D4739]">
            </div>

            <div class="flex items-end gap-2">
                <button type="submit" class="flex-1 bg-[#174E37] text-white px-4 py-2.5 rounded-xl text-xs font-bold hover:bg-[#1f6648] transition flex items-center justify-center gap-1.5 h-[38px]">
                    <i class="ti ti-search"></i>
                    <span>Cari</span>
                </button>
                <a href="{{ route('admin.payments') }}" class="px-3.5 py-2.5 bg-white/5 hover:bg-white/10 text-gray-300 rounded-xl text-xs font-bold transition h-[38px] flex items-center justify-center border border-white/10" title="Reset">
                    <i class="ti ti-refresh"></i>
                </a>
            </div>
        </form>
    </div>

    <div class="bg-[#12281F] rounded-3xl border border-white/10 shadow-lg overflow-hidden">
        <table class="w-full text-left text-xs text-gray-300">
            <thead class="bg-white/5 text-gray-400 font-semibold border-b border-white/10 text-[10px] uppercase tracking-wider">
                <tr>
                    <th class="p-4 pl-6">No. Pesanan</th>
                    <th class="p-4">Pelanggan / Sekolah</th>
                    <th class="p-4">Metode Bayar</th>
                    <th class="p-4">Nominal</th>
                    <th class="p-4">Status Gateway</th>
                    <th class="p-4 pr-6 text-right">Verifikasi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-white/5">
                @forelse($payments as $pay)
                    <tr class="hover:bg-white/5 transition">
                        <td class="p-4 pl-6 font-mono font-bold text-white">#{{ $pay->order->order_code }}</td>
                        <td class="p-4 font-bold text-white">{{ $pay->order->user->name }}</td>
                        <td class="p-4 text-gray-300">{{ $pay->method }}</td>
                        <td class="p-4 font-black text-[#4ADE80]">Rp {{ number_format($pay->amount, 0, ',', '.') }}</td>
                        <td class="p-4">
                            <span class="px-3 py-1 rounded-full text-[10px] font-bold bg-[#4ADE80]/20 text-[#4ADE80] border border-[#4ADE80]/30">
                                {{ ucfirst($pay->status) }}
                            </span>
                        </td>
                        <td class="p-4 pr-6 text-right">
                            <span class="text-xs text-gray-400">Tervalidasi Sistem</span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="p-12 text-center text-gray-400">
                            <i class="ti ti-credit-card-off text-4xl mb-2 block opacity-40"></i>
                            Belum ada transaksi pembayaran yang tercatat.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        @if($payments->hasPages())
            <div class="p-4 border-t border-white/10">
                {{ $payments->links() }}
            </div>
        @endif
    </div>
</div>

@endsection
