@extends('layouts.guest')

@section('title', 'Daftar Akun Baru')

@section('content')
<div class="w-full max-w-5xl rounded-3xl overflow-hidden shadow-2xl border border-white/10 bg-[#12281F] flex flex-col lg:flex-row relative z-10">
    
    <!-- Bagian 1 (Kiri): Visual Showcase Emerald Luxury -->
    <div class="lg:w-1/2 p-8 sm:p-12 relative flex flex-col justify-between overflow-hidden text-white border-b lg:border-b-0 lg:border-r border-white/10"
         style="background: linear-gradient(135deg, rgba(14, 31, 24, 0.94) 0%, rgba(23, 78, 55, 0.88) 50%, rgba(10, 23, 18, 0.97) 100%), url('{{ asset('images/pure_playground.jpg') }}'); background-size: cover; background-position: center;">
        
        <div class="absolute -top-16 -left-16 w-56 h-56 bg-[#4ADE80]/20 rounded-full blur-3xl pointer-events-none"></div>

        <div class="relative z-10">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-2.5 mb-6 group">
                <img src="{{ asset('images/nice_park_logo_admin_hd.svg') }}" alt="The Nice Park Rumpin" class="h-10 w-auto object-contain drop-shadow">
            </a>
            
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-extrabold bg-[#4ADE80]/20 text-[#4ADE80] border border-[#4ADE80]/40 shadow-sm mb-3">
                <i class="ti ti-user-plus"></i> Bergabung Bersama Kami
            </span>
            <h2 class="text-2xl sm:text-3xl lg:text-4xl font-black text-white leading-tight font-heading">
                Buat Akun & Dapatkan Promo Spesial
            </h2>
            <p class="text-xs sm:text-sm text-gray-300 mt-3 leading-relaxed">
                Nikmati kemudahan reservasi tiket wisata keluarga, voucher diskon eksklusif, serta akses cepat ke e-ticket resmi.
            </p>
        </div>

        <div class="relative z-10 my-8 space-y-3">
            <div class="flex items-center gap-3.5 p-3 rounded-2xl bg-white/5 border border-white/10 backdrop-blur-md">
                <div class="w-10 h-10 rounded-xl bg-[#4ADE80]/20 text-[#4ADE80] flex items-center justify-center text-lg shrink-0">
                    <i class="ti ti-discount-2"></i>
                </div>
                <div>
                    <h4 class="text-xs font-bold text-white">Diskon Voucher Eksklusif</h4>
                    <p class="text-[10px] text-gray-400">Gunakan kode voucher saat memesan untuk potongan harga instan.</p>
                </div>
            </div>
        </div>

        <div class="relative z-10 pt-4 border-t border-white/10 flex items-center justify-between text-xs text-gray-400">
            <span class="text-[11px] text-gray-300">The Nice Park Rumpin &bull; Wisata Alam & Rekreasi</span>
            <span class="text-emerald-400 font-bold">&copy; 2026</span>
        </div>
    </div>

    <!-- Bagian 2 (Kanan): Form Register Dark Mode -->
    <div class="lg:w-1/2 p-8 sm:p-12 flex flex-col justify-between bg-[#12281F]">
        <div>
            <div class="mb-6">
                <h3 class="text-xl sm:text-2xl font-black text-white tracking-tight">Daftar Akun Pengunjung</h3>
                <p class="text-xs text-gray-400 mt-1">Lengkapi data diri Anda untuk membuat akun baru.</p>
            </div>

            <form method="POST" action="{{ route('register.process') }}" class="space-y-4">
                @csrf

                <div>
                    <label class="block text-xs font-bold text-gray-300 mb-1.5">Nama Lengkap</label>
                    <div class="relative">
                        <i class="ti ti-user absolute left-3.5 top-3 text-sm text-gray-400"></i>
                        <input type="text" name="name" value="{{ old('name') }}" required autofocus
                               placeholder="Nama Lengkap Anda"
                               class="w-full bg-white/5 border border-white/15 rounded-2xl pl-10 pr-4 py-2.5 text-xs text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-[#4ADE80] transition">
                    </div>
                    @error('name')
                        <p class="text-[11px] text-rose-400 mt-1 font-semibold">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-300 mb-1.5">Alamat Email</label>
                    <div class="relative">
                        <i class="ti ti-mail absolute left-3.5 top-3 text-sm text-gray-400"></i>
                        <input type="email" name="email" value="{{ old('email') }}" required
                               placeholder="nama@email.com"
                               class="w-full bg-white/5 border border-white/15 rounded-2xl pl-10 pr-4 py-2.5 text-xs text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-[#4ADE80] transition">
                    </div>
                    @error('email')
                        <p class="text-[11px] text-rose-400 mt-1 font-semibold">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-300 mb-1.5">No. Telepon / WhatsApp</label>
                    <div class="relative">
                        <i class="ti ti-phone absolute left-3.5 top-3 text-sm text-gray-400"></i>
                        <input type="text" name="phone" value="{{ old('phone') }}" required
                               placeholder="081234567890"
                               class="w-full bg-white/5 border border-white/15 rounded-2xl pl-10 pr-4 py-2.5 text-xs text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-[#4ADE80] transition">
                    </div>
                    @error('phone')
                        <p class="text-[11px] text-rose-400 mt-1 font-semibold">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-300 mb-1.5">Kata Sandi (Password)</label>
                    <div class="relative">
                        <i class="ti ti-lock absolute left-3.5 top-3 text-sm text-gray-400"></i>
                        <input type="password" name="password" required
                               placeholder="Minimal 8 karakter"
                               class="w-full bg-white/5 border border-white/15 rounded-2xl pl-10 pr-4 py-2.5 text-xs text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-[#4ADE80] transition">
                    </div>
                    @error('password')
                        <p class="text-[11px] text-rose-400 mt-1 font-semibold">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-300 mb-1.5">Konfirmasi Kata Sandi</label>
                    <div class="relative">
                        <i class="ti ti-lock-check absolute left-3.5 top-3 text-sm text-gray-400"></i>
                        <input type="password" name="password_confirmation" required
                               placeholder="Ulangi kata sandi Anda"
                               class="w-full bg-white/5 border border-white/15 rounded-2xl pl-10 pr-4 py-2.5 text-xs text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-[#4ADE80] transition">
                    </div>
                </div>

                <button type="submit"
                        class="w-full py-3.5 rounded-2xl bg-[#174E37] hover:bg-[#1f6648] text-[#E5A93C] font-black text-xs transition border border-[#4ADE80]/30 shadow-lg flex items-center justify-center gap-2 group mt-2">
                    <span>Daftar Akun Sekarang</span>
                    <i class="ti ti-arrow-right text-sm group-hover:translate-x-1 transition-transform"></i>
                </button>
            </form>

            <div class="mt-6 pt-5 border-t border-white/10 flex items-center justify-between text-xs text-gray-400">
                <span>Sudah memiliki akun?</span>
                <a href="{{ route('login') }}" class="font-bold text-[#4ADE80] hover:underline">Masuk ke Portal</a>
            </div>
        </div>
    </div>
</div>
@endsection
