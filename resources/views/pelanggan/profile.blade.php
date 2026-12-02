@extends('layouts.pelanggan')

@section('title', 'Profil Saya')

@section('content')
<div class="max-w-4xl mx-auto px-6 py-8 space-y-6 text-[#2D4739]">
    
    <!-- Header Botanical Emerald -->
    <div class="bg-gradient-to-r from-[#2D4739] to-[#1D3127] rounded-3xl p-7 lg:p-8 relative overflow-hidden shadow-xl text-white">
        <span class="inline-block px-3 py-1 rounded-full bg-[#A3E635]/20 text-[#A3E635] text-[10px] font-bold uppercase tracking-wider mb-2 border border-[#A3E635]/30">
            Akun Terverifikasi
        </span>
        <h1 class="text-2xl sm:text-3xl font-extrabold text-white tracking-tight">Profil Pengguna</h1>
        <p class="text-xs sm:text-sm text-emerald-100/90 mt-1">
            Informasi identitas akun pemesan tiket dan riwayat kunjungan Anda di The Nice Park Rumpin.
        </p>
    </div>

    <div class="bg-[#FAF7EE] rounded-3xl p-6 sm:p-8 border border-[#2D4739]/10 shadow-md">
        <!-- Profile Banner Card -->
        <div class="flex items-center gap-5 p-5 rounded-2xl bg-[#E5E8D5] border border-[#2D4739]/10 mb-6">
            <div class="w-16 h-16 rounded-2xl bg-[#2D4739] text-[#A3E635] flex items-center justify-center font-extrabold text-2xl shadow-sm shrink-0">
                {{ strtoupper(substr($user->name, 0, 1)) }}
            </div>
            <div>
                <h2 class="text-lg font-extrabold text-[#2D4739]">{{ $user->name }}</h2>
                <p class="text-xs text-gray-600 mt-0.5">{{ $user->email }}</p>
                <span class="inline-flex items-center gap-1 mt-2 px-3 py-0.5 rounded-full text-[10px] font-bold bg-[#2D4739] text-[#A3E635]">
                    <i class="ti ti-check"></i>
                    <span>Pengunjung Terdaftar</span>
                </span>
            </div>
        </div>

        <!-- Detail Fields Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
            <div class="p-4 rounded-2xl bg-white border border-[#2D4739]/10">
                <span class="text-gray-500 font-semibold block text-[10px] uppercase">Nama Lengkap</span>
                <p class="text-sm font-extrabold text-[#2D4739] mt-1">{{ $user->name }}</p>
            </div>
            <div class="p-4 rounded-2xl bg-white border border-[#2D4739]/10">
                <span class="text-gray-500 font-semibold block text-[10px] uppercase">Alamat Email</span>
                <p class="text-sm font-extrabold text-[#2D4739] mt-1">{{ $user->email }}</p>
            </div>
            <div class="p-4 rounded-2xl bg-white border border-[#2D4739]/10">
                <span class="text-gray-500 font-semibold block text-[10px] uppercase">Nomor WhatsApp / HP</span>
                <p class="text-sm font-extrabold text-[#2D4739] mt-1">{{ $user->phone ?? '0812-3456-7890' }}</p>
            </div>
            <div class="p-4 rounded-2xl bg-white border border-[#2D4739]/10">
                <span class="text-gray-500 font-semibold block text-[10px] uppercase">Bergabung Sejak</span>
                <p class="text-sm font-extrabold text-[#2D4739] mt-1">{{ $user->created_at ? $user->created_at->translatedFormat('d F Y') : '15 November 2026' }}</p>
            </div>
        </div>

        <div class="mt-8 pt-6 border-t border-[#2D4739]/10 flex flex-wrap items-center justify-between gap-4">
            <a href="{{ route('pelanggan.orders') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-[#2D4739] text-white hover:bg-[#1f3328] font-bold text-xs transition shadow-sm">
                <i class="ti ti-ticket text-sm text-[#A3E635]"></i>
                <span>Lihat Pesanan & E-Ticket Saya</span>
            </a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-red-50 text-red-700 hover:bg-red-100 font-bold text-xs transition border border-red-200">
                    <i class="ti ti-logout text-sm"></i>
                    <span>Keluar Akun (Logout)</span>
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
