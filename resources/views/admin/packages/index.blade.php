@extends('layouts.admin')

@section('title', 'Kelola Paket Kunjungan Sekolah')

@section('content')
<div class="space-y-6">

    <!-- Header Page Emerald Dark Luxury -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 bg-[#12281F] p-6 rounded-3xl border border-white/10 shadow-lg">
        <div>
            <div class="flex items-center gap-3">
                <span class="p-2.5 bg-[#4ADE80]/20 text-[#4ADE80] border border-[#4ADE80]/30 rounded-2xl">
                    <i class="ti ti-box text-2xl"></i>
                </span>
                <div>
                    <h1 class="text-xl font-black text-white">Kelola Paket Kunjungan Sekolah</h1>
                    <p class="text-xs text-gray-400 mt-0.5">Kelola paket edukasi, harga per anak, kapasitas minimal rombongan, dan fasilitas program wisata.</p>
                </div>
            </div>
        </div>
        <div>
            <button onclick="document.getElementById('addPackageModal').classList.remove('hidden')"
                    class="px-5 py-2.5 bg-[#174E37] hover:bg-[#1f6648] text-white rounded-2xl text-xs font-bold flex items-center gap-2 border border-[#4ADE80]/30 shadow-md transition">
                <i class="ti ti-plus text-base"></i>
                <span>Tambah Paket Baru</span>
            </button>
        </div>
    </div>

    <!-- Ringkasan Statistik Paket (Bikin Halaman Rame & Lengkap) -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <!-- 1. Total Paket -->
        <div class="bg-[#12281F] rounded-3xl p-5 border border-white/10 shadow-lg flex items-center justify-between">
            <div>
                <p class="text-[11px] font-medium text-gray-400 uppercase tracking-wider">Total Paket Tersedia</p>
                <div class="flex items-baseline gap-2 mt-1">
                    <span class="text-2xl font-black text-white">{{ $packages->count() }}</span>
                    <span class="text-xs text-[#4ADE80] font-bold">Kategori Edukasi</span>
                </div>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-[#4ADE80]/20 text-[#4ADE80] border border-[#4ADE80]/30 flex items-center justify-center text-2xl shadow-sm">
                <i class="ti ti-box"></i>
            </div>
        </div>

        <!-- 2. Min. Peserta Rata-rata -->
        <div class="bg-[#12281F] rounded-3xl p-5 border border-white/10 shadow-lg flex items-center justify-between">
            <div>
                <p class="text-[11px] font-medium text-gray-400 uppercase tracking-wider">Minimal Rombongan</p>
                <div class="flex items-baseline gap-2 mt-1">
                    <span class="text-2xl font-black text-[#E5A93C]">30</span>
                    <span class="text-xs text-amber-200/80 font-bold">Siswa / Tim</span>
                </div>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-amber-500/20 text-[#E5A93C] border border-[#E5A93C]/30 flex items-center justify-center text-2xl shadow-sm">
                <i class="ti ti-users-group"></i>
            </div>
        </div>

        <!-- 3. Range Tarif Murah -->
        <div class="bg-[#12281F] rounded-3xl p-5 border border-white/10 shadow-lg flex items-center justify-between">
            <div>
                <p class="text-[11px] font-medium text-gray-400 uppercase tracking-wider">Tarif Mulai Dari</p>
                <div class="flex items-baseline gap-1 mt-1">
                    <span class="text-xl font-black text-[#4ADE80]">Rp 35.000</span>
                    <span class="text-[10px] text-gray-400">/anak</span>
                </div>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-emerald-500/20 text-[#4ADE80] border border-emerald-500/30 flex items-center justify-center text-2xl shadow-sm">
                <i class="ti ti-tag"></i>
            </div>
        </div>

        <!-- 4. Pemandu & Fasilitas -->
        <div class="bg-[#12281F] rounded-3xl p-5 border border-white/10 shadow-lg flex items-center justify-between">
            <div>
                <p class="text-[11px] font-medium text-gray-400 uppercase tracking-wider">Fasilitas Edukasi</p>
                <div class="flex items-baseline gap-2 mt-1">
                    <span class="text-2xl font-black text-purple-400">100%</span>
                    <span class="text-xs text-purple-300 font-bold">Termasuk Tour Guide</span>
                </div>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-purple-500/20 text-purple-400 border border-purple-500/30 flex items-center justify-center text-2xl shadow-sm">
                <i class="ti ti-school"></i>
            </div>
        </div>
    </div>

    <!-- GRID KARTU PAKET EDUKASI (MODERN EMERALD DARK LUXURY) -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($packages as $pkg)
            <div class="bg-[#12281F] rounded-3xl overflow-hidden border border-white/10 shadow-xl flex flex-col justify-between hover:border-[#4ADE80]/40 transition group hover:-translate-y-1 duration-300">
                <div>
                    <!-- Foto Header Paket HD Murni -->
                    <div class="h-48 w-full relative overflow-hidden bg-black/40">
                        <img src="{{ asset($pkg->image ?? 'images/pure_pkg_sekolah.jpg') }}" alt="{{ $pkg->name }}"
                             class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                        <div class="absolute inset-0 bg-gradient-to-t from-[#12281F] via-[#12281F]/40 to-transparent"></div>

                        <!-- Badge Status & Peserta di atas foto -->
                        <div class="absolute top-3.5 left-3.5 right-3.5 flex items-center justify-between">
                            <span class="px-3 py-1 rounded-full text-[10px] font-black bg-emerald-950/90 text-[#4ADE80] border border-[#4ADE80]/40 backdrop-blur-md shadow-sm">
                                <i class="ti ti-circle-check-filled text-[10px]"></i> PAKET AKTIF
                            </span>
                            <span class="px-3 py-1 rounded-full text-[10px] font-black bg-amber-500/90 text-emerald-950 shadow-sm flex items-center gap-1">
                                <i class="ti ti-users"></i> Min. {{ $pkg->min_participants ?? 30 }} Peserta
                            </span>
                        </div>
                    </div>

                    <!-- Detail Isi Paket -->
                    <div class="p-6 space-y-3 -mt-6 relative z-10">
                        <h3 class="text-base font-black text-white group-hover:text-[#4ADE80] transition">{{ $pkg->name }}</h3>
                        <p class="text-xs text-gray-300 leading-relaxed">{{ $pkg->description }}</p>

                        <!-- Highlight Fitur Fasilitas -->
                        <div class="pt-3 border-t border-white/10 space-y-2 text-xs text-gray-300">
                            <div class="flex items-center gap-2">
                                <i class="ti ti-check text-[#4ADE80]"></i>
                                <span>Akses Wahana Mini Zoo & Playground</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <i class="ti ti-check text-[#4ADE80]"></i>
                                <span>Pemandu Edukasi (Tour Guide Khusus)</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <i class="ti ti-check text-[#4ADE80]"></i>
                                <span>Gazebo Rombongan & Area Kumpul Khusus</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Footer Kartu: Tarif & Aksi -->
                <div class="p-6 pt-3 border-t border-white/10 bg-white/5 flex items-center justify-between">
                    <div>
                        <span class="text-[10px] text-gray-400 font-bold uppercase tracking-wider block">Tarif Pelajar</span>
                        <p class="text-lg font-black text-[#E5A93C]">Rp {{ number_format($pkg->price, 0, ',', '.') }}<span class="text-xs text-gray-400 font-normal">/anak</span></p>
                    </div>

                    <div class="flex items-center gap-2">
                        <form action="{{ route('admin.tickets.destroy', $pkg->id) }}" method="POST" class="inline form-delete-pkg">
                            @csrf
                            @method('DELETE')
                            <button type="button" onclick="confirmDeletePackage(this, '{{ addslashes($pkg->name) }}')"
                                    class="w-9 h-9 rounded-xl bg-rose-500/20 text-rose-400 hover:bg-rose-500/30 transition flex items-center justify-center" 
                                    title="Hapus Paket">
                                <i class="ti ti-trash text-base"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>

<!-- Modal Tambah Paket Sekolah Baru (Dark Mode) -->
<div id="addPackageModal" class="fixed inset-0 z-50 hidden bg-black/80 backdrop-blur-xs flex items-center justify-center p-4">
    <div class="bg-[#12281F] text-white rounded-3xl max-w-lg w-full p-6 shadow-2xl relative border border-white/15 animate-in fade-in zoom-in-95 duration-150">
        <button type="button" onclick="document.getElementById('addPackageModal').classList.add('hidden')" class="absolute top-5 right-5 text-gray-400 hover:text-white transition">
            <i class="ti ti-x text-xl"></i>
        </button>

        <h3 class="text-base font-bold text-white flex items-center gap-2">
            <i class="ti ti-school text-[#4ADE80]"></i> Tambah Paket Rombongan Sekolah
        </h3>
        <p class="text-xs text-gray-400 mt-0.5">Lengkapi informasi paket wisata edukasi dan outbound.</p>

        <form action="{{ route('admin.tickets.store') }}" method="POST" class="mt-4 space-y-4 text-xs">
            @csrf
            <input type="hidden" name="type" value="sekolah">

            <div>
                <label class="block font-bold text-gray-300 mb-1.5">Nama Paket *</label>
                <input type="text" name="name" required placeholder="Contoh: Paket Sahabat Rimba Edu-Nature"
                       class="w-full bg-white/5 border border-white/15 rounded-xl px-4 py-2.5 text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-[#4ADE80]">
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block font-bold text-gray-300 mb-1.5">Tarif per Anak (Rp) *</label>
                    <input type="number" name="price" required min="1000" placeholder="40000"
                           class="w-full bg-white/5 border border-white/15 rounded-xl px-4 py-2.5 text-white font-bold placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-[#4ADE80]">
                </div>
                <div>
                    <label class="block font-bold text-gray-300 mb-1.5">Min. Peserta (Orang) *</label>
                    <input type="number" name="min_participants" required min="10" value="30" placeholder="30"
                           class="w-full bg-white/5 border border-white/15 rounded-xl px-4 py-2.5 text-white font-bold placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-[#4ADE80]">
                </div>
            </div>

            <div>
                <label class="block font-bold text-gray-300 mb-1.5">Deskripsi & Fasilitas Paket</label>
                <textarea name="description" rows="3" placeholder="Jelaskan wahana yang bisa diakses, pemandu, dan benefit lainnya..."
                          class="w-full bg-white/5 border border-white/15 rounded-xl px-4 py-2.5 text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-[#4ADE80]"></textarea>
            </div>

            <div class="pt-4 border-t border-white/10 flex justify-end gap-3">
                <button type="button" onclick="document.getElementById('addPackageModal').classList.add('hidden')"
                        class="px-4 py-2.5 rounded-xl bg-white/10 hover:bg-white/15 text-gray-300 font-bold transition">
                    Batal
                </button>
                <button type="submit"
                        class="px-5 py-2.5 rounded-xl bg-[#174E37] hover:bg-[#1f6648] text-white font-bold transition border border-[#4ADE80]/30 shadow-md">
                    Simpan Paket Baru
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function confirmDeletePackage(button, name) {
        Swal.fire({
            title: 'Hapus Paket Wisata?',
            text: `Apakah Anda yakin ingin menghapus "${name}"?`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#E11D48',
            cancelButtonColor: '#6B7280',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal',
            background: '#12281F',
            color: '#fff',
            borderRadius: '1.25rem'
        }).then((result) => {
            if (result.isConfirmed) {
                button.closest('form').submit();
            }
        });
    }
</script>
@endsection
