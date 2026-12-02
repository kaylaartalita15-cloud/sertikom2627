@extends('layouts.guest')

@section('title', 'Masuk ke Portal Portal Wisata')

@section('content')
<div class="w-full max-w-5xl rounded-3xl overflow-hidden shadow-2xl border border-white/10 bg-[#12281F] flex flex-col lg:flex-row relative z-10">
    
    <!-- Bagian 1 (Kiri): Visual Showcase Emerald Luxury (Bukan Pasaran) -->
    <div class="lg:w-1/2 p-8 sm:p-12 relative flex flex-col justify-between overflow-hidden text-white border-b lg:border-b-0 lg:border-r border-white/10"
         style="background: linear-gradient(135deg, rgba(14, 31, 24, 0.94) 0%, rgba(23, 78, 55, 0.88) 50%, rgba(10, 23, 18, 0.97) 100%), url('{{ asset('images/pure_wahana_seru.jpg') }}'); background-size: cover; background-position: center;">
        
        <!-- Ornamen Cahaya Glow Mewah -->
        <div class="absolute -top-16 -left-16 w-56 h-56 bg-[#4ADE80]/20 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute -bottom-16 -right-16 w-56 h-56 bg-[#E5A93C]/20 rounded-full blur-3xl pointer-events-none"></div>

        <!-- Header Brand Kiri -->
        <div class="relative z-10">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-2.5 mb-6 group">
                <img src="{{ asset('images/nice_park_logo_admin_hd.svg') }}" alt="The Nice Park Rumpin" class="h-10 w-auto object-contain drop-shadow">
            </a>
            
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-extrabold bg-[#4ADE80]/20 text-[#4ADE80] border border-[#4ADE80]/40 shadow-sm mb-3">
                <i class="ti ti-sparkles"></i> Official Portal Experience
            </span>
            <h2 class="text-2xl sm:text-3xl lg:text-4xl font-black text-white leading-tight font-heading">
                Jelajahi Wisata & Reservasi Tanpa Antre
            </h2>
            <p class="text-xs sm:text-sm text-gray-300 mt-3 leading-relaxed">
                Kelola pemesanan tiket wisata, paket edukasi rombongan sekolah, e-ticket digital, serta pantau keuangan dalam satu portal terpadu.
            </p>
        </div>

        <!-- 3 Poin Keunggulan Interaktif -->
        <div class="relative z-10 my-8 space-y-3">
            <div class="flex items-center gap-3.5 p-3 rounded-2xl bg-white/5 border border-white/10 backdrop-blur-md">
                <div class="w-10 h-10 rounded-xl bg-[#4ADE80]/20 text-[#4ADE80] flex items-center justify-center text-lg shrink-0">
                    <i class="ti ti-qrcode"></i>
                </div>
                <div>
                    <h4 class="text-xs font-bold text-white">E-Ticket Instan & Praktis</h4>
                    <p class="text-[10px] text-gray-400">Scan barcode langsung di gerbang masuk utama tanpa antre tiket fisik.</p>
                </div>
            </div>

            <div class="flex items-center gap-3.5 p-3 rounded-2xl bg-white/5 border border-white/10 backdrop-blur-md">
                <div class="w-10 h-10 rounded-xl bg-amber-500/20 text-[#E5A93C] flex items-center justify-center text-lg shrink-0">
                    <i class="ti ti-school"></i>
                </div>
                <div>
                    <h4 class="text-xs font-bold text-white">Paket Wisata & Sekolah</h4>
                    <p class="text-[10px] text-gray-400">Harga rombongan khusus pelajar dengan fasilitas pemandu edukasi.</p>
                </div>
            </div>
        </div>

        <!-- Testimonial / Footer Kiri -->
        <div class="relative z-10 pt-4 border-t border-white/10 flex items-center justify-between text-xs text-gray-400">
            <div class="flex items-center gap-2">
                <div class="flex -space-x-1.5 overflow-hidden">
                    <span class="inline-block h-6 w-6 rounded-full bg-[#174E37] border border-white/20 text-[9px] font-bold text-center leading-6 text-white">K</span>
                    <span class="inline-block h-6 w-6 rounded-full bg-[#E5A93C] border border-white/20 text-[9px] font-bold text-center leading-6 text-emerald-950">A</span>
                    <span class="inline-block h-6 w-6 rounded-full bg-[#4ADE80] border border-white/20 text-[9px] font-bold text-center leading-6 text-emerald-950">R</span>
                </div>
                <span class="text-[11px] text-gray-300 font-semibold">10.000+ Pengunjung Puas</span>
            </div>
            <div class="flex items-center gap-1 text-[#E5A93C] text-xs font-bold">
                <i class="ti ti-star-filled"></i> 4.9 / 5.0
            </div>
        </div>
    </div>

    <!-- Bagian 2 (Kanan): Form Login Dark Minimalis & Elegan -->
    <div class="lg:w-1/2 p-8 sm:p-12 flex flex-col justify-between bg-[#12281F]">
        <div>
            <!-- Header Form -->
            <div class="mb-6">
                <h3 class="text-xl sm:text-2xl font-black text-white tracking-tight">Selamat Datang Kembali!</h3>
                <p class="text-xs text-gray-400 mt-1">Silakan masukkan akun Anda untuk mengakses portal The Nice Park.</p>
            </div>

            <!-- Form Login -->
            <form method="POST" action="{{ route('login.process') }}" class="space-y-4">
                @csrf

                <div>
                    <label class="block text-xs font-bold text-gray-300 mb-1.5 flex items-center justify-between">
                        <span>Alamat Email</span>
                        <span class="text-[10px] text-gray-500">Email terdaftar</span>
                    </label>
                    <div class="relative">
                        <i class="ti ti-mail absolute left-3.5 top-3 text-sm text-gray-400"></i>
                        <input type="email" name="email" id="inputEmail" value="{{ old('email', 'rina@nicepark.test') }}" required autofocus
                               placeholder="nama@email.com"
                               class="w-full bg-white/5 border border-white/15 rounded-2xl pl-10 pr-4 py-2.5 text-xs text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-[#4ADE80] focus:border-transparent transition">
                    </div>
                    @error('email')
                        <p class="text-[11px] text-rose-400 mt-1 font-semibold">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-300 mb-1.5 flex items-center justify-between">
                        <span>Kata Sandi (Password)</span>
                        <a href="javascript:void(0)" onclick="Swal.fire({title: 'Lupa Password?', text: 'Silakan gunakan akun demo pengujian sertikom atau hubungi administrator.', icon: 'info', confirmButtonColor: '#174E37', background: '#12281F', color: '#fff'});" 
                           class="text-[10px] text-[#4ADE80] hover:underline font-semibold">Lupa Sandi?</a>
                    </label>
                    <div class="relative">
                        <i class="ti ti-lock absolute left-3.5 top-3 text-sm text-gray-400"></i>
                        <input type="password" name="password" id="inputPassword" value="password" required
                               placeholder="••••••••"
                               class="w-full bg-white/5 border border-white/15 rounded-2xl pl-10 pr-10 py-2.5 text-xs text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-[#4ADE80] focus:border-transparent transition">
                        <button type="button" onclick="togglePasswordVisibility()" class="absolute right-3.5 top-3 text-gray-400 hover:text-white transition">
                            <i class="ti ti-eye text-sm" id="toggleIcon"></i>
                        </button>
                    </div>
                </div>

                <div class="flex items-center justify-between pt-1">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="remember" class="w-4 h-4 rounded text-emerald-600 focus:ring-[#4ADE80] bg-white/5 border-white/15">
                        <span class="text-xs text-gray-300 font-medium">Ingat saya</span>
                    </label>
                </div>

                <button type="submit"
                        class="w-full py-3.5 rounded-2xl bg-[#174E37] hover:bg-[#1f6648] text-[#E5A93C] font-black text-xs transition border border-[#4ADE80]/30 shadow-lg flex items-center justify-center gap-2 group mt-2">
                    <span>Masuk ke Akun Portal</span>
                    <i class="ti ti-arrow-right text-sm group-hover:translate-x-1 transition-transform"></i>
                </button>
            </form>

            <div class="mt-6 pt-5 border-t border-white/10 flex items-center justify-between text-xs text-gray-400">
                <span>Belum memiliki akun?</span>
                <a href="{{ route('register') }}" class="font-bold text-[#4ADE80] hover:underline">Daftar Akun Baru</a>
            </div>
        </div>

        <!-- Kotak Demo Akun Pengujian Sertikom (Bisa 1 Klik Isi Otomatis) -->
        <div class="mt-6 p-4 rounded-2xl bg-white/5 border border-white/10 text-xs space-y-2">
            <div class="flex items-center justify-between">
                <span class="font-bold text-white flex items-center gap-1.5">
                    <i class="ti ti-shield-check text-[#4ADE80]"></i> Akun Pengujian Sertikom:
                </span>
                <span class="text-[9px] text-[#E5A93C] font-semibold">Klik untuk pilih</span>
            </div>

            <div class="grid grid-cols-2 gap-2 pt-1">
                <button type="button" onclick="fillAccount('rina@nicepark.test', 'password')" 
                        class="p-2 rounded-xl bg-white/5 hover:bg-[#174E37] text-left border border-white/10 transition group">
                    <div class="font-bold text-white text-[11px] group-hover:text-[#4ADE80]">Pengunjung</div>
                    <div class="text-[10px] text-gray-400 truncate">rina@nicepark.test</div>
                </button>
                <button type="button" onclick="fillAccount('admin@nicepark.test', 'password')" 
                        class="p-2 rounded-xl bg-white/5 hover:bg-[#174E37] text-left border border-white/10 transition group">
                    <div class="font-bold text-white text-[11px] group-hover:text-[#4ADE80]">Pengelola (Admin)</div>
                    <div class="text-[10px] text-gray-400 truncate">admin@nicepark.test</div>
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    function togglePasswordVisibility() {
        const input = document.getElementById('inputPassword');
        const icon = document.getElementById('toggleIcon');
        if (input.type === 'password') {
            input.type = 'text';
            icon.className = 'ti ti-eye-off text-sm text-[#4ADE80]';
        } else {
            input.type = 'password';
            icon.className = 'ti ti-eye text-sm text-gray-400';
        }
    }

    function fillAccount(email, pass) {
        document.getElementById('inputEmail').value = email;
        document.getElementById('inputPassword').value = pass;
        
        Swal.fire({
            toast: true,
            position: 'top-end',
            icon: 'info',
            title: `Akun ${email} terisi otomatis!`,
            showConfirmButton: false,
            timer: 2000,
            background: '#12281F',
            color: '#fff'
        });
    }
</script>
@endsection
