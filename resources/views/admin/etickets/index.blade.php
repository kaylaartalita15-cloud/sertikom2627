@extends('layouts.admin')

@section('title', 'E-Ticket')

@section('content')

<div class="space-y-6">
    <div class="bg-[#12281F] p-6 rounded-3xl border border-white/10 shadow-lg">
        <h1 class="text-xl font-black text-white">Data E-Ticket Terbit</h1>
        <p class="text-xs text-gray-400 mt-1">Daftar E-Ticket resmi rombongan sekolah dan pengunjung umum yang telah lunas diverifikasi.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
        @forelse($orders as $order)
            <div class="bg-[#12281F] rounded-3xl p-6 border border-white/10 shadow-lg hover:border-[#4ADE80]/40 transition group">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-sm font-bold text-white group-hover:text-[#4ADE80] transition">
                        {{ $order->schoolSubmission->school_name ?? $order->user->name }}
                    </span>
                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-[#4ADE80]/20 text-[#4ADE80] border border-[#4ADE80]/30">
                        Valid & Lunas
                    </span>
                </div>
                <p class="text-xs text-[#E5A93C] font-mono font-bold">#{{ $order->order_code }}</p>
                <p class="text-xs text-gray-400 mt-1.5 flex items-center gap-1.5">
                    <i class="ti ti-calendar"></i>
                    <span>{{ $order->visit_date ? $order->visit_date->format('d M Y') : '-' }}</span>
                </p>

                <a href="{{ route('admin.etickets.show', $order->id) }}"
                   class="mt-5 w-full flex items-center justify-center gap-2 py-2.5 rounded-xl bg-[#174E37] hover:bg-[#1f6648] text-white text-xs font-bold border border-[#4ADE80]/30 shadow-md transition">
                    <i class="ti ti-qrcode text-base"></i> Buka E-Ticket
                </a>
            </div>
        @empty
            <div class="col-span-full bg-[#12281F] rounded-3xl p-12 text-center text-gray-400 border border-white/10">
                <i class="ti ti-qrcode-off text-4xl mb-2 block opacity-40"></i>
                Belum ada e-ticket yang terbit.
            </div>
        @endforelse
    </div>
</div>

@endsection
