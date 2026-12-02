@extends('layouts.pelanggan')

@section('title', 'Peta Area & Lokasi Wisata')

@section('content')
<div class="max-w-7xl mx-auto px-6 lg:px-14 pb-14 space-y-10">

    {{-- 1. HEADER PETA & LOKASI --}}
    <div class="rounded-3xl p-7 sm:p-10 bg-gradient-to-br from-[#174E37]/90 via-[#12281F] to-[#0B1913] border border-white/10 shadow-2xl relative overflow-hidden">
        <div class="absolute -right-12 -top-12 w-72 h-72 rounded-full bg-[#A3E635]/10 blur-3xl pointer-events-none"></div>
        <div class="relative z-10 flex flex-col lg:flex-row lg:items-center justify-between gap-6">
            <div class="max-w-2xl">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-extrabold bg-[#A3E635]/20 text-[#A3E635] border border-[#A3E635]/30 mb-3">
                    <i class="ti ti-map-2"></i> Peta Interaktif &amp; Panduan Lokasi
                </span>
                <h1 class="text-2xl sm:text-4xl font-black text-white tracking-tight leading-tight">
                    Peta Area <span class="font-serif-editorial italic text-[#A3E635]">The Nice Park</span> Rumpin
                </h1>
                <p class="text-xs sm:text-sm text-gray-300 mt-2.5 leading-relaxed">
                    Jelajahi titik wahana favorit, area kuliner, mini zoo, fasilitas umum, serta rute menuju lokasi resmi The Nice Park Rumpin, Kabupaten Bogor.
                </p>
            </div>

            <div class="grid grid-cols-2 gap-3 shrink-0">
                <div class="px-4 py-3 rounded-2xl bg-white/5 border border-white/10">
                    <span class="text-[10px] text-gray-400 uppercase font-bold block">Jam Operasional</span>
                    <span class="text-xs sm:text-sm font-black text-white mt-0.5 block">08.00 – 17.30 WIB</span>
                </div>
                <div class="px-4 py-3 rounded-2xl bg-white/5 border border-white/10">
                    <span class="text-[10px] text-gray-400 uppercase font-bold block">Total Zona Utama</span>
                    <span class="text-xs sm:text-sm font-black text-[#A3E635] mt-0.5 block">6 Area Terpadu</span>
                </div>
            </div>
        </div>
    </div>

    {{-- 2. DENAH INTERAKTIF AREA WAHANA --}}
    <div class="space-y-5">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h2 class="text-lg sm:text-xl font-black text-[#0F2A1E] flex items-center gap-2">
                    <i class="ti ti-compass text-[#174E37]"></i>
                    <span>Denah Interaktif Area Wisata</span>
                </h2>
                <p class="text-xs text-gray-600 mt-0.5">Klik pin lokasi pada peta di bawah ini untuk melihat detail wahana dan fasilitasnya.</p>
            </div>

            <!-- Quick Zone Pills -->
            <div class="flex flex-wrap gap-1.5">
                <button type="button" onclick="selectZone('rainbow')" id="pill-rainbow" class="zone-pill px-3 py-1.5 rounded-full text-[11px] font-bold bg-[#174E37] text-white transition">Rainbow Slide</button>
                <button type="button" onclick="selectZone('playground')" id="pill-playground" class="zone-pill px-3 py-1.5 rounded-full text-[11px] font-bold bg-[#EEF4F0] text-[#174E37] hover:bg-emerald-100 border border-emerald-950/10 transition">Playground</button>
                <button type="button" onclick="selectZone('minizoo')" id="pill-minizoo" class="zone-pill px-3 py-1.5 rounded-full text-[11px] font-bold bg-[#EEF4F0] text-[#174E37] hover:bg-emerald-100 border border-emerald-950/10 transition">Mini Zoo</button>
                <button type="button" onclick="selectZone('kuliner')" id="pill-kuliner" class="zone-pill px-3 py-1.5 rounded-full text-[11px] font-bold bg-[#EEF4F0] text-[#174E37] hover:bg-emerald-100 border border-emerald-950/10 transition">Resto &amp; Kuliner</button>
                <button type="button" onclick="selectZone('gate')" id="pill-gate" class="zone-pill px-3 py-1.5 rounded-full text-[11px] font-bold bg-[#EEF4F0] text-[#174E37] hover:bg-emerald-100 border border-emerald-950/10 transition">Gerbang &amp; Parkir</button>
                <button type="button" onclick="selectZone('mushola')" id="pill-mushola" class="zone-pill px-3 py-1.5 rounded-full text-[11px] font-bold bg-[#EEF4F0] text-[#174E37] hover:bg-emerald-100 border border-emerald-950/10 transition">Mushola &amp; P3K</button>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">
            <!-- KIRI (7 Kolom): Peta Denah Visual Interaktif -->
            <div class="lg:col-span-7 rounded-3xl bg-[#0A1812] border border-white/15 shadow-2xl relative overflow-hidden min-h-[420px] sm:min-h-[460px] p-5 select-none">
                <!-- Grid Topo / Kontur Taman -->
                <div class="absolute inset-0 opacity-20 pointer-events-none"
                     style="background-image: radial-gradient(circle at 1px 1px, rgba(163, 230, 53, 0.35) 1px, transparent 0); background-size: 28px 28px;"></div>

                <!-- Dekorasi Area Hijau & Jalur Setapak SVG -->
                <svg class="absolute inset-0 w-full h-full pointer-events-none" viewBox="0 0 800 500" preserveAspectRatio="none">
                    <!-- Area Danau / Taman Hijau -->
                    <ellipse cx="420" cy="245" rx="280" ry="175" fill="rgba(23, 78, 55, 0.28)" stroke="rgba(74, 222, 128, 0.18)" stroke-width="2" stroke-dasharray="6 6"/>
                    <ellipse cx="620" cy="360" rx="115" ry="65" fill="rgba(56, 189, 248, 0.10)" stroke="rgba(56, 189, 248, 0.25)" stroke-width="1.5"/>

                    <!-- Jalur Pejalan Kaki Antar Wahana -->
                    <path d="M 140 410 Q 210 310 215 170 T 410 130 T 625 180 T 560 355 T 355 365 Z"
                          fill="none" stroke="rgba(163, 230, 53, 0.35)" stroke-width="4" stroke-dasharray="10 8" stroke-linecap="round"/>
                </svg>

                <!-- Kompas & Legenda Atas -->
                <div class="relative z-10 flex items-center justify-between">
                    <div class="px-3 py-1.5 rounded-full bg-[#12281F]/90 border border-white/10 text-[10px] font-bold text-gray-300 flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-[#A3E635]"></span>
                        <span>Jalur Pejalan Kaki &amp; Shuttle Wisata</span>
                    </div>
                    <div class="w-10 h-10 rounded-full bg-[#12281F]/90 border border-white/15 flex flex-col items-center justify-center text-[9px] font-black text-[#A3E635] shadow-md">
                        <i class="ti ti-arrow-up text-xs -mb-0.5"></i>
                        <span>U</span>
                    </div>
                </div>

                <!-- PIN ZONA 1: Rainbow Slide -->
                <button type="button" onclick="selectZone('rainbow')" id="pin-rainbow"
                        class="zone-pin group absolute left-[18%] top-[24%] -translate-x-1/2 -translate-y-1/2 z-20 flex flex-col items-center">
                    <span class="px-2.5 py-1 rounded-full bg-[#A3E635] text-[#081F13] text-[10px] font-black shadow-lg mb-1.5 whitespace-nowrap transition transform group-hover:scale-105">
                        1. Rainbow Slide
                    </span>
                    <div class="w-9 h-9 rounded-full bg-[#A3E635] text-[#081F13] border-2 border-white shadow-[0_0_20px_rgba(163,230,53,0.7)] flex items-center justify-center font-black transition">
                        <i class="ti ti-sparkles text-base"></i>
                    </div>
                </button>

                <!-- PIN ZONA 2: Playground -->
                <button type="button" onclick="selectZone('playground')" id="pin-playground"
                        class="zone-pin group absolute left-[50%] top-[20%] -translate-x-1/2 -translate-y-1/2 z-20 flex flex-col items-center">
                    <span class="px-2.5 py-1 rounded-full bg-[#12281F]/95 text-white border border-white/20 text-[10px] font-bold shadow-lg mb-1.5 whitespace-nowrap transition transform group-hover:scale-105">
                        2. Playground
                    </span>
                    <div class="w-9 h-9 rounded-full bg-[#174E37] text-[#4ADE80] border-2 border-[#4ADE80]/60 shadow-lg flex items-center justify-center transition">
                        <i class="ti ti-building-carousel text-base"></i>
                    </div>
                </button>

                <!-- PIN ZONA 3: Mini Zoo -->
                <button type="button" onclick="selectZone('minizoo')" id="pin-minizoo"
                        class="zone-pin group absolute left-[78%] top-[33%] -translate-x-1/2 -translate-y-1/2 z-20 flex flex-col items-center">
                    <span class="px-2.5 py-1 rounded-full bg-[#12281F]/95 text-white border border-white/20 text-[10px] font-bold shadow-lg mb-1.5 whitespace-nowrap transition transform group-hover:scale-105">
                        3. Mini Zoo
                    </span>
                    <div class="w-9 h-9 rounded-full bg-[#174E37] text-[#4ADE80] border-2 border-[#4ADE80]/60 shadow-lg flex items-center justify-center transition">
                        <i class="ti ti-paw text-base"></i>
                    </div>
                </button>

                <!-- PIN ZONA 4: Kuliner & Resto -->
                <button type="button" onclick="selectZone('kuliner')" id="pin-kuliner"
                        class="zone-pin group absolute left-[69%] top-[72%] -translate-x-1/2 -translate-y-1/2 z-20 flex flex-col items-center">
                    <span class="px-2.5 py-1 rounded-full bg-[#12281F]/95 text-white border border-white/20 text-[10px] font-bold shadow-lg mb-1.5 whitespace-nowrap transition transform group-hover:scale-105">
                        4. Resto &amp; Kuliner
                    </span>
                    <div class="w-9 h-9 rounded-full bg-[#174E37] text-[#E5A93C] border-2 border-[#E5A93C]/60 shadow-lg flex items-center justify-center transition">
                        <i class="ti ti-tools-kitchen-2 text-base"></i>
                    </div>
                </button>

                <!-- PIN ZONA 5: Mushola & P3K -->
                <button type="button" onclick="selectZone('mushola')" id="pin-mushola"
                        class="zone-pin group absolute left-[43%] top-[66%] -translate-x-1/2 -translate-y-1/2 z-20 flex flex-col items-center">
                    <span class="px-2.5 py-1 rounded-full bg-[#12281F]/95 text-white border border-white/20 text-[10px] font-bold shadow-lg mb-1.5 whitespace-nowrap transition transform group-hover:scale-105">
                        5. Mushola &amp; P3K
                    </span>
                    <div class="w-9 h-9 rounded-full bg-[#174E37] text-cyan-300 border-2 border-cyan-400/50 shadow-lg flex items-center justify-center transition">
                        <i class="ti ti-building-mosque text-base"></i>
                    </div>
                </button>

                <!-- PIN ZONA 6: Gerbang Utama & Loket -->
                <button type="button" onclick="selectZone('gate')" id="pin-gate"
                        class="zone-pin group absolute left-[17%] top-[78%] -translate-x-1/2 -translate-y-1/2 z-20 flex flex-col items-center">
                    <span class="px-2.5 py-1 rounded-full bg-[#12281F]/95 text-white border border-white/20 text-[10px] font-bold shadow-lg mb-1.5 whitespace-nowrap transition transform group-hover:scale-105">
                        6. Gerbang &amp; Loket QR
                    </span>
                    <div class="w-9 h-9 rounded-full bg-[#174E37] text-white border-2 border-white/50 shadow-lg flex items-center justify-center transition">
                        <i class="ti ti-qrcode text-base"></i>
                    </div>
                </button>

                <!-- Label Dekorasi Danau -->
                <div class="absolute right-6 bottom-5 px-3 py-1 rounded-full bg-sky-500/10 border border-sky-400/20 text-[10px] text-sky-300 font-semibold pointer-events-none">
                    <i class="ti ti-ripple mr-1"></i> Gazebo &amp; Tepian Taman
                </div>
            </div>

            <!-- KANAN (5 Kolom): Detail Zona Terpilih (Light Mode) -->
            <div class="lg:col-span-5 rounded-3xl bg-white border border-emerald-950/10 shadow-xl overflow-hidden flex flex-col justify-between">
                <div>
                    <div class="h-52 relative overflow-hidden bg-[#EEF4F0]">
                        <img id="zoneImage" src="{{ asset('images/section2_rainbow_slide.jpg') }}" alt="Zona Terpilih"
                             class="w-full h-full object-cover transition duration-500">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/45 via-transparent to-transparent"></div>
                        <div class="absolute top-4 left-4">
                            <span id="zoneBadge" class="px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-wider bg-white/90 text-[#174E37] shadow-sm backdrop-blur-md">
                                Zona Wahana Ikonik
                            </span>
                        </div>
                    </div>

                    <div class="p-6 pt-4 space-y-3">
                        <div class="flex items-center justify-between gap-2">
                            <h3 id="zoneTitle" class="text-xl font-black text-[#0F2A1E]">Rainbow Slide Arena</h3>
                            <span id="zoneDistance" class="text-[11px] font-bold text-[#174E37] bg-[#EEF6F1] px-2.5 py-1 rounded-full shrink-0 border border-[#174E37]/15">
                                ± 120m dari Loket
                            </span>
                        </div>

                        <p id="zoneDesc" class="text-xs text-gray-600 leading-relaxed">
                            Seluncuran pelangi raksasa dengan lintasan landai dan pengaman ban khusus. Cocok untuk foto seru dan memacu adrenalin bersama teman atau keluarga.
                        </p>

                        <div class="pt-3 border-t border-gray-100">
                            <span class="text-[10px] font-bold uppercase tracking-wider text-gray-500 block mb-2">Fasilitas di Area Ini:</span>
                            <ul id="zoneFacilities" class="space-y-1.5 text-xs text-gray-700">
                                <li class="flex items-center gap-2"><i class="ti ti-check text-[#174E37]"></i><span>Petugas wahana bersertifikat &amp; ban peluncur</span></li>
                                <li class="flex items-center gap-2"><i class="ti ti-check text-[#174E37]"></i><span>Area tunggu teduh untuk orang tua</span></li>
                                <li class="flex items-center gap-2"><i class="ti ti-check text-[#174E37]"></i><span>Dek foto berlatar perbukitan hijau</span></li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="p-6 pt-0">
                    <a id="zoneCtaLink" href="{{ route('pelanggan.tickets') }}"
                       class="w-full py-3 rounded-2xl bg-[#174E37] hover:bg-[#1f6648] text-white font-black text-xs transition shadow-md flex items-center justify-center gap-2">
                        <i class="ti ti-ticket text-base"></i>
                        <span id="zoneCtaText">Pesan Tiket Wahana Sekarang</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- 3. GOOGLE MAPS RESMI & PANDUAN RUTE (LIGHT MODE) --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">
        <!-- Embedded Google Maps (8 Kolom Kiri) -->
        <div class="lg:col-span-8 rounded-3xl bg-white border border-emerald-950/10 p-3 shadow-md flex flex-col justify-between">
            <div class="rounded-2xl overflow-hidden border border-gray-200 h-[360px] sm:h-[400px] relative bg-[#EEF4F0]">
                <iframe
                    title="Lokasi The Nice Park Rumpin di Google Maps"
                    src="https://maps.google.com/maps?q=The%20Nice%20Park%20Rumpin%20Bogor&t=&z=15&ie=UTF8&iwloc=&output=embed"
                    class="w-full h-full border-0"
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"
                    allowfullscreen>
                </iframe>
            </div>

            <div class="pt-3 px-2 pb-1 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div class="flex items-center gap-2.5 text-xs text-gray-600">
                    <div class="w-8 h-8 rounded-xl bg-[#EEF6F1] text-[#174E37] flex items-center justify-center shrink-0">
                        <i class="ti ti-map-pin text-base"></i>
                    </div>
                    <div>
                        <p class="font-bold text-[#0F2A1E]">The Nice Park Rumpin</p>
                        <p class="text-[11px] text-gray-500">Jl. Raya Rumpin, Desa Cidokom, Kec. Rumpin, Kab. Bogor, Jawa Barat</p>
                    </div>
                </div>
                <a href="https://www.google.com/maps/search/?api=1&query=The+Nice+Park+Rumpin+Bogor" target="_blank" rel="noopener"
                   class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-full bg-[#174E37] hover:bg-[#1f6648] text-white font-extrabold text-xs transition shrink-0 shadow-sm">
                    <i class="ti ti-brand-google-maps text-sm text-[#A3E635]"></i>
                    <span>Buka Google Maps</span>
                </a>
            </div>
        </div>

        <!-- Panduan Akses & Kontak Lokasi (4 Kolom Kanan) -->
        <div class="lg:col-span-4 space-y-4">
            <div class="rounded-3xl bg-white border border-emerald-950/10 p-6 shadow-md space-y-4 h-full flex flex-col justify-between">
                <div class="space-y-4">
                    <h3 class="text-base font-black text-[#0F2A1E] flex items-center gap-2">
                        <i class="ti ti-route text-[#E5A93C]"></i>
                        <span>Panduan Rute Perjalanan</span>
                    </h3>

                    <div class="p-3.5 rounded-2xl bg-[#F4F8F5] border border-emerald-950/10 space-y-1">
                        <div class="flex items-center justify-between text-xs font-bold text-[#174E37]">
                            <span>Via BSD / Serpong</span>
                            <span>± 35 Menit</span>
                        </div>
                        <p class="text-[11px] text-gray-600 leading-relaxed">
                            Dari AEON BSD arahkan ke Jl. Raya Cisauk – Lapan – Rumpin, akses jalan lebar bisa dilalui bus besar.
                        </p>
                    </div>

                    <div class="p-3.5 rounded-2xl bg-[#F4F8F5] border border-emerald-950/10 space-y-1">
                        <div class="flex items-center justify-between text-xs font-bold text-[#174E37]">
                            <span>Via Tol Serpong – Cinere / Bogor</span>
                            <span>± 45 Menit</span>
                        </div>
                        <p class="text-[11px] text-gray-600 leading-relaxed">
                            Keluar gerbang tol Pamulang atau Sentul Barat lalu ikuti rute menuju Pasar Rumpin / Cidokom.
                        </p>
                    </div>

                    <div class="p-3.5 rounded-2xl bg-[#F4F8F5] border border-emerald-950/10 space-y-1">
                        <div class="flex items-center justify-between text-xs font-bold text-amber-700">
                            <span>Area Parkir Rombongan</span>
                            <span>Kapasitas Luas</span>
                        </div>
                        <p class="text-[11px] text-gray-600 leading-relaxed">
                            Tersedia zona drop-off langsung di depan gerbang utama dan lahan parkir khusus bus sekolah.
                        </p>
                    </div>
                </div>

                <div class="pt-4 border-t border-gray-100 flex items-center justify-between">
                    <div>
                        <span class="text-[10px] text-gray-500 uppercase font-bold block">Info &amp; Reservasi Lokasi</span>
                        <span class="text-xs font-black text-[#0F2A1E]">0817-8060-40</span>
                    </div>
                    <a href="https://wa.me/62817806040" target="_blank" rel="noopener"
                       class="px-4 py-2 rounded-full bg-[#174E37] hover:bg-[#1f6648] text-white text-xs font-bold transition flex items-center gap-1.5">
                        <i class="ti ti-brand-whatsapp text-sm"></i>
                        <span>Chat WA</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
const zonesData = {
    rainbow: {
        badge: 'Zona Wahana Ikonik',
        title: 'Rainbow Slide Arena',
        distance: '± 120m dari Loket',
        image: "{{ asset('images/section2_rainbow_slide.jpg') }}",
        desc: 'Seluncuran pelangi raksasa dengan lintasan landai dan pengaman ban khusus. Cocok untuk foto seru dan memacu adrenalin bersama teman atau keluarga.',
        facilities: [
            'Petugas wahana bersertifikat & ban peluncur',
            'Area tunggu teduh untuk orang tua',
            'Dek foto berlatar perbukitan hijau'
        ],
        ctaText: 'Pesan Tiket Wahana Sekarang',
        ctaUrl: "{{ route('pelanggan.tickets') }}"
    },
    playground: {
        badge: 'Zona Bermain Anak',
        title: 'Outdoor Playground',
        distance: '± 90m dari Loket',
        image: "{{ asset('images/section2_playground.jpg') }}",
        desc: 'Arena bermain rumput sintetis hijau luas dengan beragam perosotan, ayunan, jungkat-jungkit, dan papan panjat anak yang aman.',
        facilities: [
            'Permukaan rumput empuk ramah anak',
            'Gazebo santai mengelilingi arena bermain',
            'Cocok untuk aktivitas kelompok TK & SD'
        ],
        ctaText: 'Lihat Tiket Terusan Playground',
        ctaUrl: "{{ route('pelanggan.tickets', ['ticket_id' => 2]) }}"
    },
    minizoo: {
        badge: 'Zona Edukasi Satwa',
        title: 'Mini Zoo & Feeding Area',
        distance: '± 160m dari Loket',
        image: "{{ asset('images/section2_minizoo.jpg') }}",
        desc: 'Berinteraksi dekat dengan satwa jinak seperti kambing, meerkat, burung jenjang mahkota, dan kura-kura darat bersama pemandu edukasi.',
        facilities: [
            'Paket pakan satwa (feeding) langsung',
            'Area teduh berjaring aman & bersih',
            'Papan informasi edukasi setiap spesies'
        ],
        ctaText: 'Ajukan Wisata Edukasi Sekolah',
        ctaUrl: "{{ route('pelanggan.school') }}"
    },
    kuliner: {
        badge: 'Food & Beverage',
        title: 'The Nice Resto & Food Court',
        distance: '± 80m dari Tengah Taman',
        image: "{{ asset('images/section2_kuliner_combo.jpg') }}",
        desc: 'Pusat kuliner dengan Menu Resto lengkap (Nasi Campur, Ayam Bakar, Ikan Nila, NFC) hingga Combo Jajanan Dimsum & Jasuke hangat.',
        facilities: [
            'Tempat duduk luas & area makan rombongan',
            'Menu paket hemat mulai Rp 13.000',
            'Tersedia minuman segar & jajanan anak'
        ],
        ctaText: 'Lihat Menu & Kembali ke Beranda',
        ctaUrl: "{{ route('pelanggan.dashboard') }}"
    },
    mushola: {
        badge: 'Fasilitas Publik',
        title: 'Mushola, Toilet & Pos P3K',
        distance: '± 60m dari Area Tengah',
        image: "{{ asset('images/hero_roavia_nicepark.jpg') }}",
        desc: 'Area fasilitas umum yang bersih dan terawat dilengkapi mushola nyaman ber-AC, tempat wudhu terpisah, toilet keluarga, dan pos kesehatan P3K.',
        facilities: [
            'Mushola bersih kapasitas jamaah luas',
            'Toilet ramah lansia & ruang menyusui',
            'Petugas medis / P3K siaga sepanjang jam buka'
        ],
        ctaText: 'Hubungi Bantuan Pengunjung',
        ctaUrl: "{{ route('pelanggan.bantuan') }}"
    },
    gate: {
        badge: 'Pintu Masuk Utama',
        title: 'Gerbang Utama, Loket QR & Parkir',
        distance: 'Titik Awal (0m)',
        image: "{{ asset('images/promo_school_poster.jpg') }}",
        desc: 'Lokasi pemindaian barcode E-Ticket QR Code secara cepat tanpa antre, area drop-off rombongan sekolah, serta lahan parkir kendaraan yang luas.',
        facilities: [
            'Jalur khusus scan QR Code E-Ticket online',
            'Parkir aman untuk mobil, motor & bus sekolah',
            'Pusat informasi & penitipan barang'
        ],
        ctaText: 'Pesan Tiket Masuk Sekarang',
        ctaUrl: "{{ route('pelanggan.tickets') }}"
    }
};

function selectZone(key) {
    const z = zonesData[key];
    if (!z) return;

    document.getElementById('zoneBadge').innerText = z.badge;
    document.getElementById('zoneTitle').innerText = z.title;
    document.getElementById('zoneDistance').innerText = z.distance;
    document.getElementById('zoneImage').src = z.image;
    document.getElementById('zoneDesc').innerText = z.desc;
    document.getElementById('zoneCtaText').innerText = z.ctaText;
    document.getElementById('zoneCtaLink').href = z.ctaUrl;

    const listEl = document.getElementById('zoneFacilities');
    listEl.innerHTML = z.facilities.map(item =>
        `<li class="flex items-center gap-2"><i class="ti ti-check text-[#A3E635]"></i><span>${item}</span></li>`
    ).join('');

    // Reset semua pill & pin style
    document.querySelectorAll('.zone-pill').forEach(btn => {
        btn.className = 'zone-pill px-3 py-1.5 rounded-full text-[11px] font-bold bg-white/5 text-gray-300 hover:bg-white/10 border border-white/10 transition';
    });
    const activePill = document.getElementById('pill-' + key);
    if (activePill) {
        activePill.className = 'zone-pill px-3 py-1.5 rounded-full text-[11px] font-bold bg-[#A3E635] text-[#081F13] transition';
    }

    document.querySelectorAll('.zone-pin').forEach(pin => {
        const label = pin.querySelector('span');
        const circle = pin.querySelector('div');
        label.className = 'px-2.5 py-1 rounded-full bg-[#12281F]/95 text-white border border-white/20 text-[10px] font-bold shadow-lg mb-1.5 whitespace-nowrap transition transform group-hover:scale-105';
        circle.classList.remove('bg-[#A3E635]', 'text-[#081F13]', 'border-white', 'shadow-[0_0_20px_rgba(163,230,53,0.7)]');
        circle.classList.add('bg-[#174E37]', 'border-[#4ADE80]/60');
    });

    const activePin = document.getElementById('pin-' + key);
    if (activePin) {
        const label = activePin.querySelector('span');
        const circle = activePin.querySelector('div');
        label.className = 'px-2.5 py-1 rounded-full bg-[#A3E635] text-[#081F13] text-[10px] font-black shadow-lg mb-1.5 whitespace-nowrap transition transform group-hover:scale-105';
        circle.classList.remove('bg-[#174E37]', 'border-[#4ADE80]/60');
        circle.classList.add('bg-[#A3E635]', 'text-[#081F13]', 'border-white', 'shadow-[0_0_20px_rgba(163,230,53,0.7)]');
    }
}
</script>
@endsection
