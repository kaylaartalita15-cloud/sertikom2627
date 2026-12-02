@extends('layouts.pelanggan')

@section('title', 'Beranda')

@section('content')

{{-- 1. HERO SECTION ROAVIA-INSPIRED LIGHT EDITION (The Nice Park Rumpin) --}}
<section class="relative w-full min-h-[500px] sm:min-h-[540px] lg:min-h-[580px] overflow-hidden bg-[#174E37] flex items-center justify-center pt-16 pb-16">
    <!-- Scenic Atmospheric Background: Bogor Hills & The Nice Park Overlook -->
    <img src="{{ asset('images/hero_roavia_nicepark.jpg') }}" alt="The Nice Park Rumpin"
         class="absolute inset-0 w-full h-full object-cover object-center scale-[1.01] filter brightness-105">

    <!-- Gradient Overlay: Cerah di tengah, sedikit kontras untuk teks putih, dan memudar mulus ke Botanical Cream #F3EFE0 di bawah -->
    <div class="absolute inset-0 bg-gradient-to-b from-[#0F2A1E]/40 via-[#0F2A1E]/25 to-[#F3EFE0]"></div>

    <!-- Centered Editorial Typography (Explore + THE NICE PARK + Book Pill + Arrow Circle) -->
    <div class="relative z-10 max-w-5xl mx-auto px-6 text-center flex flex-col items-center">
        <span class="font-script text-5xl sm:text-7xl lg:text-[84px] font-bold text-[#A3E635] leading-none -mb-3 sm:-mb-5 relative z-20 -rotate-3 drop-shadow-[0_6px_18px_rgba(0,0,0,0.6)] select-none">
            Explore
        </span>

        <h1 class="text-4xl sm:text-6xl lg:text-[78px] font-black tracking-tight text-white uppercase leading-[0.95] drop-shadow-[0_10px_28px_rgba(0,0,0,0.75)] relative z-10">
            THE NICE PARK
        </h1>

        <p class="mt-3 text-xs sm:text-sm text-white/95 font-medium tracking-wide max-w-lg drop-shadow">
            Rumpin, Bogor &bull; Taman Rekreasi Keluarga, Rainbow Slide, Playground &amp; Mini Zoo
        </p>

        <!-- Dual Signature CTA Button: Lime Pill + White Circle Arrow -->
        <div class="mt-7 flex items-center justify-center gap-2">
            <a href="{{ route('pelanggan.tickets') }}"
               class="inline-flex items-center gap-2 px-7 py-3 rounded-full bg-[#A3E635] hover:bg-[#b8f154] text-[#081F13] font-black text-xs sm:text-sm shadow-xl transition transform hover:-translate-y-0.5">
                <span>Pesan Tiket</span>
            </a>
            <a href="{{ route('pelanggan.tickets') }}" aria-label="Pesan Tiket Sekarang"
               class="w-11 h-11 rounded-full bg-white hover:bg-[#E5A93C] text-[#081F13] flex items-center justify-center shadow-xl transition transform hover:rotate-12 hover:-translate-y-0.5">
                <i class="ti ti-arrow-up-right text-lg font-bold"></i>
            </a>
        </div>
    </div>

    <!-- Bottom-Right Floating Visitor Highlight Card (Light Glass) -->
    <a href="#jelajahiWisata"
       class="hidden md:flex items-center gap-3 px-3.5 py-2.5 rounded-2xl bg-white/90 backdrop-blur-xl border border-emerald-950/10 shadow-xl absolute right-8 lg:right-14 bottom-16 z-20 hover:border-[#174E37]/40 transition group">
        <div class="flex -space-x-2 overflow-hidden">
            <img src="{{ asset('images/rainbow_slide_real.jpg') }}" alt="Rainbow Slide" class="w-8 h-8 rounded-full object-cover border-2 border-white">
            <img src="{{ asset('images/playground_real.jpg') }}" alt="Playground" class="w-8 h-8 rounded-full object-cover border-2 border-white">
            <img src="{{ asset('images/minizoo_photo.jpg') }}" alt="Mini Zoo" class="w-8 h-8 rounded-full object-cover border-2 border-white">
        </div>
        <div class="text-left leading-tight">
            <div class="flex items-center gap-1 text-[11px] font-black text-[#0F2A1E]">
                <span>10K+ Pengunjung</span>
                <i class="ti ti-star-filled text-[#E5A93C] text-[10px]"></i>
            </div>
            <span class="text-[10px] text-[#174E37] font-bold group-hover:underline">Lihat Wahana &rarr;</span>
        </div>
    </a>
</section>

{{-- 2. FLOATING BOOKING BAR LIGHT MODE (Putih Bersih Berbayang Halus) --}}
@php
    $defaultTicket = $umumTickets->first();
@endphp
<div class="max-w-5xl mx-auto px-4 -mt-10 relative z-30">
    <form action="{{ route('pelanggan.tickets') }}" method="GET" id="bookingForm"
          class="bg-white/95 backdrop-blur-xl rounded-3xl md:rounded-full border border-emerald-950/10 shadow-[0_20px_50px_rgba(15,42,30,0.12)] py-2.5 px-4 sm:px-6 flex flex-col md:flex-row items-center justify-between gap-2 text-[#0F2A1E]">
        
        <!-- Field 1: Custom Dropdown Jenis Tiket -->
        <div class="flex-1 px-3 py-1.5 w-full md:border-r border-gray-200 flex items-center gap-3 relative" id="ticketTypeWrapper">
            <div class="w-9 h-9 rounded-full bg-[#EEF6F1] text-[#174E37] border border-[#174E37]/15 flex items-center justify-center shrink-0">
                <i class="ti ti-ticket text-base"></i>
            </div>
            <div class="flex-1 cursor-pointer select-none" onclick="toggleDropdown('ticketDropdown')">
                <span class="text-[9px] text-gray-500 font-bold uppercase tracking-wider block">Jenis Tiket</span>
                <div class="flex items-center justify-between pr-2">
                    <span id="selectedTicketText" class="text-xs font-black text-[#0F2A1E] truncate max-w-[165px]">
                        {{ $defaultTicket ? $defaultTicket->name : 'Semua Tiket Wisata' }}
                    </span>
                    <i class="ti ti-chevron-down text-xs text-[#174E37] transition-transform duration-200 shrink-0" id="ticketChevron"></i>
                </div>
            </div>
            <input type="hidden" name="ticket_id" id="inputTicketId" value="{{ $defaultTicket?->id ?? '' }}">
            <input type="hidden" name="ticket_type" id="inputTicketType" value="umum">

            <!-- Custom Floating Light Menu -->
            <div id="ticketDropdown" class="hidden absolute top-full left-0 mt-3 w-72 bg-white border border-gray-200 rounded-2xl shadow-2xl p-2 z-50 space-y-1">
                @foreach($umumTickets as $t)
                    <div onclick="selectTicket('{{ $t->id }}', 'umum', '{{ addslashes($t->name) }}')" 
                         class="px-3.5 py-2.5 rounded-xl hover:bg-[#EEF6F1] text-xs font-bold text-[#0F2A1E] cursor-pointer transition flex items-center justify-between gap-2 group">
                        <div class="flex items-center gap-2.5 min-w-0">
                            <span class="w-2 h-2 rounded-full shrink-0 {{ $loop->first ? 'bg-[#174E37]' : ($loop->index === 1 ? 'bg-sky-500' : 'bg-amber-500') }}"></span>
                            <span class="truncate">{{ $t->name }}</span>
                        </div>
                        <span class="text-[10px] text-gray-500 group-hover:text-[#174E37] font-bold shrink-0">
                            Rp {{ number_format($t->price / 1000, 0) }}k
                        </span>
                    </div>
                @endforeach

                <div onclick="selectTicket('', 'sekolah', 'Paket Sekolah (Edu-Nature)')" 
                     class="px-3.5 py-2.5 rounded-xl hover:bg-[#EEF6F1] text-xs font-bold text-[#0F2A1E] cursor-pointer transition flex items-center justify-between gap-2 group">
                    <div class="flex items-center gap-2.5 min-w-0">
                        <span class="w-2 h-2 rounded-full bg-[#E5A93C] shrink-0"></span>
                        <span class="truncate">Paket Sekolah (Edu-Nature)</span>
                    </div>
                    <span class="text-[10px] text-amber-600 font-bold shrink-0">Diskon 20%</span>
                </div>

                <div class="border-t border-gray-100 pt-1 mt-1">
                    <div onclick="selectTicket('', 'umum', 'Semua Tiket Wisata')" 
                         class="px-3.5 py-2 rounded-xl hover:bg-gray-100 text-[11px] font-semibold text-gray-600 hover:text-[#0F2A1E] cursor-pointer transition flex items-center gap-2">
                        <i class="ti ti-apps text-xs text-[#174E37]"></i>
                        <span>Tampilkan Semua Tiket</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Field 2: Tanggal Kunjungan -->
        <div onclick="openBookingDatePicker(event)" class="flex-1 px-3 py-1.5 w-full md:border-r border-gray-200 flex items-center gap-3 cursor-pointer group">
            <div class="w-9 h-9 rounded-full bg-[#EEF6F1] group-hover:bg-[#174E37] text-[#174E37] group-hover:text-white border border-[#174E37]/15 flex items-center justify-center shrink-0 transition">
                <i class="ti ti-calendar text-base"></i>
            </div>
            <div class="flex-1">
                <span class="text-[9px] text-gray-500 font-bold uppercase tracking-wider block">Tanggal Kunjungan</span>
                <input type="date" name="visit_date" id="bookingVisitDate" value="{{ date('Y-m-d') }}" min="{{ date('Y-m-d') }}"
                       class="clean-date-input w-full text-xs font-black text-[#0F2A1E] bg-transparent focus:outline-none cursor-pointer [color-scheme:light]">
            </div>
        </div>

        <!-- Field 3: Custom Dropdown Jumlah Pengunjung -->
        <div class="flex-1 px-3 py-1.5 w-full flex items-center gap-3 relative" id="guestsWrapper">
            <div class="w-9 h-9 rounded-full bg-[#EEF6F1] text-[#174E37] border border-[#174E37]/15 flex items-center justify-center shrink-0">
                <i class="ti ti-users text-base"></i>
            </div>
            <div class="flex-1 cursor-pointer select-none" onclick="toggleDropdown('guestsDropdown')">
                <span class="text-[9px] text-gray-500 font-bold uppercase tracking-wider block">Jumlah Pengunjung</span>
                <div class="flex items-center justify-between pr-2">
                    <span id="selectedGuestsText" class="text-xs font-black text-[#0F2A1E]">2 Orang</span>
                    <i class="ti ti-chevron-down text-xs text-[#174E37] transition-transform duration-200" id="guestsChevron"></i>
                </div>
            </div>
            <input type="hidden" name="guests" id="inputGuests" value="2">

            <!-- Custom Floating Light Menu Guests -->
            <div id="guestsDropdown" class="hidden absolute top-full left-0 mt-3 w-56 bg-white border border-gray-200 rounded-2xl shadow-2xl p-2 z-50 space-y-1">
                <div onclick="selectGuests('1', '1 Orang')" 
                     class="px-3.5 py-2.5 rounded-xl hover:bg-[#EEF6F1] text-xs font-bold text-[#0F2A1E] cursor-pointer transition flex items-center gap-2.5">
                    <i class="ti ti-user text-xs text-[#174E37]"></i>
                    <span>1 Orang (Solo)</span>
                </div>
                <div onclick="selectGuests('2', '2 Orang')" 
                     class="px-3.5 py-2.5 rounded-xl hover:bg-[#EEF6F1] text-xs font-bold text-[#0F2A1E] cursor-pointer transition flex items-center gap-2.5">
                    <i class="ti ti-users text-xs text-[#174E37]"></i>
                    <span>2 Orang (Pasangan/Teman)</span>
                </div>
                <div onclick="selectGuests('4', '4 Orang (Keluarga)')" 
                     class="px-3.5 py-2.5 rounded-xl hover:bg-[#EEF6F1] text-xs font-bold text-[#0F2A1E] cursor-pointer transition flex items-center gap-2.5">
                    <i class="ti ti-home-heart text-xs text-[#E5A93C]"></i>
                    <span>4 Orang (Keluarga)</span>
                </div>
                <div onclick="selectGuests('30', '30+ Siswa (Sekolah)')" 
                     class="px-3.5 py-2.5 rounded-xl hover:bg-[#EEF6F1] text-xs font-bold text-[#0F2A1E] cursor-pointer transition flex items-center gap-2.5">
                    <i class="ti ti-school text-xs text-purple-600"></i>
                    <span>30+ Siswa (Rombongan)</span>
                </div>
            </div>
        </div>

        <!-- Tombol: Cari Tiket -->
        <button type="submit"
                class="w-full md:w-auto px-7 py-3 rounded-full bg-[#174E37] hover:bg-[#1f6648] text-white font-black text-xs flex items-center justify-center gap-2 transition shrink-0 shadow-md group">
            <i class="ti ti-search text-sm group-hover:scale-110 transition-transform"></i>
            <span>Cari Tiket</span>
        </button>
    </form>
</div>

<script>
    function openBookingDatePicker(e) {
        const input = document.getElementById('bookingVisitDate');
        if (!input) return;
        if (typeof input.showPicker === 'function') {
            try {
                input.showPicker();
                return;
            } catch (err) {}
        }
        input.focus();
    }

    function toggleDropdown(id) {
        const dd = document.getElementById(id);
        const isHidden = dd.classList.contains('hidden');
        
        // Tutup semua dropdown lain dulu
        document.getElementById('ticketDropdown').classList.add('hidden');
        document.getElementById('guestsDropdown').classList.add('hidden');
        document.getElementById('ticketChevron').classList.remove('rotate-180');
        document.getElementById('guestsChevron').classList.remove('rotate-180');

        if (isHidden) {
            dd.classList.remove('hidden');
            if (id === 'ticketDropdown') {
                document.getElementById('ticketChevron').classList.add('rotate-180');
            } else {
                document.getElementById('guestsChevron').classList.add('rotate-180');
            }
        }
    }

    function selectTicket(ticketId, ticketType, text) {
        document.getElementById('inputTicketId').value = ticketId;
        document.getElementById('inputTicketType').value = ticketType;
        document.getElementById('selectedTicketText').innerText = text;
        document.getElementById('ticketDropdown').classList.add('hidden');
        document.getElementById('ticketChevron').classList.remove('rotate-180');
    }

    function selectGuests(val, text) {
        document.getElementById('inputGuests').value = val;
        document.getElementById('selectedGuestsText').innerText = text;
        document.getElementById('guestsDropdown').classList.add('hidden');
        document.getElementById('guestsChevron').classList.remove('rotate-180');
    }

    // Tutup dropdown jika klik di luar
    document.addEventListener('click', function(e) {
        if (!e.target.closest('#ticketTypeWrapper') && !e.target.closest('#guestsWrapper')) {
            document.getElementById('ticketDropdown').classList.add('hidden');
            document.getElementById('guestsDropdown').classList.add('hidden');
            document.getElementById('ticketChevron').classList.remove('rotate-180');
            document.getElementById('guestsChevron').classList.remove('rotate-180');
        }
    });
</script>

{{-- 3. JELAJAHI AREA WISATA (BOTANICAL CREAM + SOFT OLIVE BLOCK) --}}
<section id="jelajahiWisata" class="max-w-7xl mx-auto px-6 lg:px-14 mt-14 mb-8">
    <div class="bg-[#E5E8D5] rounded-[2.25rem] p-6 sm:p-10 border border-[#2D4739]/10 shadow-sm">
    <!-- Centered Editorial Heading -->
    <div class="text-center max-w-2xl mx-auto mb-10">
        <h2 class="text-2xl sm:text-4xl font-bold text-[#2D4739] tracking-tight leading-tight">
            Wahana &amp; Kuliner Favorit
            <span class="block font-serif-editorial italic font-semibold text-[#D97706] text-3xl sm:text-[42px] mt-0.5">
                The Nice Park
            </span>
        </h2>
        <p class="mt-3 text-xs sm:text-sm text-[#2D4739]/80 leading-relaxed">
            Jelajahi spot bermain seru, edukasi satwa jinak, hingga sajian kuliner favorit pilihan keluarga di The Nice Park Rumpin.
        </p>
    </div>

    <!-- 4 Cards Grid Seimbang & Rapi (Baseline Judul & Deskripsi Seragam) -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- 1. Rainbow Slide -->
        <a href="{{ route('pelanggan.tickets') }}" class="group flex flex-col">
            <h3 class="text-sm sm:text-base font-extrabold text-[#0F2A1E] mb-3 group-hover:text-[#174E37] transition truncate">
                Rainbow Slide
            </h3>
            <div class="rounded-3xl overflow-hidden aspect-[4/4.6] bg-white border border-emerald-950/10 group-hover:border-[#174E37]/40 shadow-md group-hover:shadow-xl transition duration-300">
                <img src="{{ asset('images/section2_rainbow_slide.jpg') }}" alt="Rainbow Slide The Nice Park Rumpin"
                     class="w-full h-full object-cover object-center group-hover:scale-105 transition duration-500">
            </div>
            <p class="mt-3 text-xs text-gray-600 leading-relaxed line-clamp-2">
                Lintasan seluncur pelangi ikonik yang seru, aman, dan penuh warna untuk dinikmati bersama keluarga.
            </p>
        </a>

        <!-- 2. Playground -->
        <a href="{{ route('pelanggan.tickets') }}" class="group flex flex-col">
            <h3 class="text-sm sm:text-base font-extrabold text-[#0F2A1E] mb-3 group-hover:text-[#174E37] transition truncate">
                Playground
            </h3>
            <div class="rounded-3xl overflow-hidden aspect-[4/4.6] bg-white border border-emerald-950/10 group-hover:border-[#174E37]/40 shadow-md group-hover:shadow-xl transition duration-300">
                <img src="{{ asset('images/section2_playground.jpg') }}" alt="Playground The Nice Park Rumpin"
                     class="w-full h-full object-cover object-center group-hover:scale-105 transition duration-500">
            </div>
            <p class="mt-3 text-xs text-gray-600 leading-relaxed line-clamp-2">
                Area bermain outdoor berumput hijau luas lengkap dengan perosotan, ayunan, dan arena ketangkasan anak.
            </p>
        </a>

        <!-- 3. Mini Zoo -->
        <a href="{{ route('pelanggan.tickets') }}" class="group flex flex-col">
            <h3 class="text-sm sm:text-base font-extrabold text-[#0F2A1E] mb-3 group-hover:text-[#174E37] transition truncate">
                Mini Zoo
            </h3>
            <div class="rounded-3xl overflow-hidden aspect-[4/4.6] bg-white border border-emerald-950/10 group-hover:border-[#174E37]/40 shadow-md group-hover:shadow-xl transition duration-300">
                <img src="{{ asset('images/section2_minizoo.jpg') }}" alt="Mini Zoo The Nice Park Rumpin"
                     class="w-full h-full object-cover object-center group-hover:scale-105 transition duration-500">
            </div>
            <p class="mt-3 text-xs text-gray-600 leading-relaxed line-clamp-2">
                Kenalan, feeding langsung, dan belajar seru bersama aneka satwa jinak mulai dari kambing hingga meerkat.
            </p>
        </a>

        <!-- 4. Kuliner & Jajanan -->
        <button type="button" onclick="openCulinaryModal()" class="group flex flex-col text-left w-full">
            <h3 class="text-sm sm:text-base font-extrabold text-[#0F2A1E] mb-3 group-hover:text-[#174E37] transition truncate">
                Kuliner &amp; Jajanan
            </h3>
            <div class="rounded-3xl overflow-hidden aspect-[4/4.6] bg-white border border-emerald-950/10 group-hover:border-[#174E37]/40 shadow-md group-hover:shadow-xl transition duration-300">
                <img src="{{ asset('images/section2_kuliner_combo.jpg') }}" alt="Kuliner Combo Jajanan The Nice Park Rumpin"
                     class="w-full h-full object-cover object-center group-hover:scale-105 transition duration-500">
            </div>
            <p class="mt-3 text-xs text-gray-600 leading-relaxed line-clamp-2">
                Nikmati Combo Jajanan Dimsum &amp; Jasuke hangat hingga menu lengkap khas The Nice Food &amp; Beverage.
            </p>
        </button>
    </div>
    </div>
</section>

{{-- 4. 4 KEUNGGULAN BAR (BOTANICAL CHARCOAL GREEN + LIME) --}}
<div class="max-w-7xl mx-auto px-6 lg:px-14 mt-10">
    <div class="bg-[#2D4739] rounded-3xl lg:rounded-full border border-[#2D4739] shadow-md py-4 px-6 grid grid-cols-2 lg:grid-cols-4 gap-4 lg:gap-0 lg:divide-x divide-white/15 text-xs font-bold text-[#F3EFE0]">
        <div class="flex items-center justify-center gap-2.5">
            <i class="ti ti-shield-check text-[#A3E635] text-lg shrink-0"></i>
            <span>Keamanan Terjamin</span>
        </div>
        <div class="flex items-center justify-center gap-2.5">
            <i class="ti ti-users-group text-[#A3E635] text-lg shrink-0"></i>
            <span>Wahana Lengkap</span>
        </div>
        <div class="flex items-center justify-center gap-2.5">
            <i class="ti ti-map-pin text-[#A3E635] text-lg shrink-0"></i>
            <span>Lokasi Strategis</span>
        </div>
        <div class="flex items-center justify-center gap-2.5">
            <i class="ti ti-headset text-[#A3E635] text-lg shrink-0"></i>
            <span>Layanan Responsif</span>
        </div>
    </div>
</div>

{{-- 5. PAKET WISATA & KULINER POPULER (BOTANICAL CREAM + SOFT OLIVE) --}}
<section class="max-w-7xl mx-auto px-6 lg:px-14 mt-12">
    <div class="bg-[#E9ECD9]/60 rounded-[2rem] p-6 sm:p-8 border border-[#2D4739]/10">
    <div class="flex items-center justify-between mb-5">
        <div class="flex items-center gap-2">
            <span class="text-[#E5A93C] text-base">✦</span>
            <h3 class="text-base sm:text-lg font-extrabold text-[#0F2A1E]">Paket Wisata &amp; Kuliner Populer</h3>
        </div>
        <a href="{{ route('pelanggan.tickets') }}" class="text-xs font-bold text-[#174E37] hover:underline flex items-center gap-1 transition">
            <span>Lihat Semua Tiket</span>
            <i class="ti ti-arrow-right text-xs"></i>
        </a>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        <!-- 1. Tiket Reguler -->
        <div class="bg-white rounded-3xl overflow-hidden border border-emerald-950/10 hover:border-[#174E37]/40 shadow-md hover:shadow-xl flex flex-col justify-between group transition">
            <div>
                <div class="h-44 overflow-hidden relative bg-[#EEF4F0]">
                    <img src="{{ asset('images/pure_pkg_reguler.jpg') }}" alt="Paket Reguler"
                         class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                    <span class="absolute top-3 left-3 px-2.5 py-1 rounded-full bg-white/90 backdrop-blur-md text-[10px] font-bold text-[#174E37] shadow-sm">
                        Tiket Masuk
                    </span>
                </div>
                <div class="p-5 pb-3">
                    <h4 class="text-sm font-black text-[#0F2A1E]">Tiket Reguler</h4>
                    <p class="text-[11px] text-gray-600 mt-1 line-clamp-2">Akses taman rekreasi asri, area foto, gazebo, dan mini zoo keluarga.</p>
                </div>
            </div>
            <div class="px-5 pb-5 pt-3 border-t border-gray-100 flex items-center justify-between">
                <div>
                    <span class="text-[10px] text-gray-500 block">Harga Tiket</span>
                    <span class="text-sm font-black text-[#174E37]">Rp {{ number_format($umumTickets->first()?->price ?? 30000, 0, ',', '.') }}</span>
                </div>
                <a href="{{ route('pelanggan.tickets', ['ticket_id' => $umumTickets->first()?->id ?? 1]) }}"
                   class="px-4 py-2 rounded-full bg-[#174E37] hover:bg-[#1f6648] text-white text-xs font-bold transition">
                    Pesan
                </a>
            </div>
        </div>

        <!-- 2. Paket Sekolah -->
        <div class="bg-white rounded-3xl overflow-hidden border border-emerald-950/10 hover:border-[#174E37]/40 shadow-md hover:shadow-xl flex flex-col justify-between group transition">
            <div>
                <div class="h-44 overflow-hidden relative bg-[#EEF4F0]">
                    <img src="{{ asset('images/pure_pkg_sekolah.jpg') }}" alt="Paket Sekolah"
                         class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                    <span class="absolute top-3 left-3 px-2.5 py-1 rounded-full bg-[#E5A93C] text-emerald-950 text-[10px] font-black shadow-sm">
                        Rombongan
                    </span>
                </div>
                <div class="p-5 pb-3">
                    <h4 class="text-sm font-black text-[#0F2A1E]">Paket Sekolah</h4>
                    <p class="text-[11px] text-gray-600 mt-1 line-clamp-2">Program edukasi siswa, pemandu mini zoo &amp; outbound seru minimal 20 anak.</p>
                </div>
            </div>
            <div class="px-5 pb-5 pt-3 border-t border-gray-100 flex items-center justify-between">
                <div>
                    <span class="text-[10px] text-gray-500 block">Mulai dari</span>
                    <span class="text-sm font-black text-[#174E37]">Rp 35.000</span>
                </div>
                <a href="{{ route('pelanggan.school') }}"
                   class="px-4 py-2 rounded-full bg-[#174E37] hover:bg-[#1f6648] text-white text-xs font-bold transition">
                    Ajukan
                </a>
            </div>
        </div>

        <!-- 3. Tiket VIP Family -->
        <div class="bg-white rounded-3xl overflow-hidden border border-emerald-950/10 hover:border-[#174E37]/40 shadow-md hover:shadow-xl flex flex-col justify-between group transition">
            <div>
                <div class="h-44 overflow-hidden relative bg-[#EEF4F0]">
                    <img src="{{ asset('images/pure_pkg_family.jpg') }}" alt="Paket Family"
                         class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                    <span class="absolute top-3 left-3 px-2.5 py-1 rounded-full bg-white/90 backdrop-blur-md text-[10px] font-bold text-sky-700 shadow-sm">
                        All-Access
                    </span>
                </div>
                <div class="p-5 pb-3">
                    <h4 class="text-sm font-black text-[#0F2A1E]">VIP Family All-Access</h4>
                    <p class="text-[11px] text-gray-600 mt-1 line-clamp-2">Liburan keluarga lengkap wahana Rainbow Slide, Playground, dan Mini Zoo.</p>
                </div>
            </div>
            <div class="px-5 pb-5 pt-3 border-t border-gray-100 flex items-center justify-between">
                <div>
                    <span class="text-[10px] text-gray-500 block">Harga Paket</span>
                    <span class="text-sm font-black text-[#174E37]">Rp 75.000</span>
                </div>
                <a href="{{ route('pelanggan.tickets', ['ticket_id' => $umumTickets->last()?->id ?? 7]) }}"
                   class="px-4 py-2 rounded-full bg-[#174E37] hover:bg-[#1f6648] text-white text-xs font-bold transition">
                    Pesan
                </a>
            </div>
        </div>

        <!-- 4. Paket Kuliner Resto -->
        <div onclick="openCulinaryModal()" class="bg-white rounded-3xl overflow-hidden border border-[#174E37]/20 hover:border-[#174E37] shadow-md hover:shadow-xl flex flex-col justify-between group cursor-pointer transition">
            <div>
                <div class="h-44 overflow-hidden relative bg-[#EEF4F0]">
                    <img src="{{ asset('images/section2_kuliner_combo.jpg') }}" alt="Paket Kuliner The Nice Resto"
                         class="w-full h-full object-cover object-center group-hover:scale-105 transition duration-500">
                    <span class="absolute top-3 left-3 px-2.5 py-1 rounded-full bg-[#A3E635] text-[#081F13] text-[10px] font-black shadow-sm">
                        Food &amp; Resto
                    </span>
                </div>
                <div class="p-5 pb-3">
                    <h4 class="text-sm font-black text-[#0F2A1E]">Paket Kuliner &amp; Resto</h4>
                    <p class="text-[11px] text-gray-600 mt-1 line-clamp-2">Nasi Rames, Ayam Bakar, NFC, Ikan Nila, Sayur &amp; Combo Jajanan lengkap.</p>
                </div>
            </div>
            <div class="px-5 pb-5 pt-3 border-t border-gray-100 flex items-center justify-between">
                <div>
                    <span class="text-[10px] text-gray-500 block">Menu Mulai</span>
                    <span class="text-sm font-black text-[#174E37]">Rp 13.000</span>
                </div>
                <span class="px-4 py-2 rounded-full bg-[#A3E635] group-hover:bg-[#b8f154] text-[#081F13] text-xs font-black transition">
                    Lihat Menu
                </span>
            </div>
        </div>
    </div>
    </div>
</section>

{{-- 6. SHOWCASE POSTER RESMI: DISKON ROMBONGAN SEKOLAH & MENU RESTO (LIGHT MODE) --}}
<section class="max-w-7xl mx-auto px-6 lg:px-14 mt-10 mb-6">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        <!-- Kartu Kiri: Promo Diskon Rombongan Sekolah -->
        <div class="bg-white rounded-3xl p-5 border border-emerald-950/10 shadow-md flex flex-col sm:flex-row gap-5 items-stretch">
            <div class="sm:w-[220px] shrink-0 rounded-2xl overflow-hidden aspect-[4/5] bg-[#EEF4F0] border border-gray-200 shadow-sm">
                <img src="{{ asset('images/promo_school_poster.jpg') }}" alt="Diskon Rombongan Sekolah The Nice Park Rumpin"
                     class="w-full h-full object-cover object-center">
            </div>
            <div class="flex-1 flex flex-col justify-between py-1">
                <div>
                    <span class="inline-block px-3 py-1 rounded-full bg-[#E5A93C] text-emerald-950 font-black text-[10px] mb-2.5">
                        Promo Spesial Sekolah
                    </span>
                    <h3 class="text-lg sm:text-xl font-black text-[#0F2A1E] leading-snug">
                        Diskon Rombongan Sekolah
                    </h3>
                    <p class="text-xs text-gray-600 mt-1.5 leading-relaxed">
                        Harga khusus untuk reservasi rombongan minimal <strong class="text-[#174E37]">20 Anak</strong> (berlaku hingga 31 Des 2026).
                    </p>

                    <div class="mt-4 space-y-2 text-xs text-gray-700">
                        <div class="flex items-center gap-2">
                            <i class="ti ti-circle-check text-[#174E37]"></i>
                            <span>Harga spesial untuk rombongan sekolah</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <i class="ti ti-circle-check text-[#174E37]"></i>
                            <span>Parkir bus luas &amp; area drop-off nyaman</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <i class="ti ti-circle-check text-[#174E37]"></i>
                            <span>Aktivitas edukatif dipandu staff profesional</span>
                        </div>
                    </div>
                </div>

                <div class="pt-5 mt-4 border-t border-gray-100">
                    <a href="{{ route('pelanggan.school') }}"
                       class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 py-2.5 rounded-full bg-[#E5A93C] hover:bg-[#d69b30] text-emerald-950 font-black text-xs transition shadow-sm">
                        <span>Ajukan Kunjungan Rombongan</span>
                        <i class="ti ti-arrow-right text-sm"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- Kartu Kanan: Menu Resto The Nice Food & Beverage -->
        <div class="bg-white rounded-3xl p-5 border border-emerald-950/10 shadow-md flex flex-col sm:flex-row gap-5 items-stretch">
            <div onclick="openCulinaryModal()" class="sm:w-[220px] shrink-0 rounded-2xl overflow-hidden aspect-[4/5] bg-[#EEF4F0] border border-gray-200 shadow-sm cursor-pointer group relative">
                <img src="{{ asset('images/menu_resto_real.jpg') }}" alt="Menu Resto The Nice Food & Beverage"
                     class="w-full h-full object-cover object-top group-hover:scale-105 transition duration-500">
                <span class="absolute bottom-2.5 right-2.5 px-2.5 py-1 rounded-full bg-white/90 text-[#0F2A1E] text-[10px] font-bold shadow flex items-center gap-1">
                    <i class="ti ti-zoom-in text-xs text-[#174E37]"></i> Perbesar
                </span>
            </div>
            <div class="flex-1 flex flex-col justify-between py-1">
                <div>
                    <span class="inline-block px-3 py-1 rounded-full bg-[#EEF6F1] text-[#174E37] border border-[#174E37]/20 font-black text-[10px] mb-2.5">
                        The Nice Food &amp; Beverage
                    </span>
                    <h3 class="text-lg sm:text-xl font-black text-[#0F2A1E] leading-snug">
                        Menu Resto &amp; Paket Kuliner
                    </h3>
                    <p class="text-xs text-gray-600 mt-1.5 leading-relaxed">
                        Nikmati aneka hidangan nusantara hangat dan combo jajanan di area Food Court sambil bersantai bersama keluarga.
                    </p>

                    <div class="mt-4 grid grid-cols-2 gap-2 text-[11px]">
                        <div class="px-3 py-2 rounded-xl bg-[#F4F8F5] border border-emerald-950/10">
                            <span class="text-gray-500 block">Nasi Campur</span>
                            <span class="font-black text-[#174E37]">Rp 13.000</span>
                        </div>
                        <div class="px-3 py-2 rounded-xl bg-[#F4F8F5] border border-emerald-950/10">
                            <span class="text-gray-500 block">Ayam Bakar / Goreng</span>
                            <span class="font-black text-[#174E37]">Rp 20–22rb</span>
                        </div>
                        <div class="px-3 py-2 rounded-xl bg-[#F4F8F5] border border-emerald-950/10">
                            <span class="text-gray-500 block">Nice Fried Chicken</span>
                            <span class="font-black text-[#174E37]">Rp 13.000</span>
                        </div>
                        <div class="px-3 py-2 rounded-xl bg-[#F4F8F5] border border-emerald-950/10">
                            <span class="text-gray-500 block">Ikan Nila &amp; Lele</span>
                            <span class="font-black text-[#174E37]">Rp 11–19rb</span>
                        </div>
                    </div>
                </div>

                <div class="pt-5 mt-4 border-t border-gray-100 flex flex-wrap gap-2">
                    <button type="button" onclick="openCulinaryModal()"
                            class="inline-flex items-center justify-center gap-1.5 px-5 py-2.5 rounded-full bg-[#174E37] hover:bg-[#1f6648] text-white font-black text-xs transition shadow-sm">
                        <i class="ti ti-tools-kitchen-2 text-sm"></i>
                        <span>Lihat Daftar Menu</span>
                    </button>
                    <a href="{{ route('pelanggan.map') }}"
                       class="inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-full bg-[#EEF4F0] hover:bg-emerald-100 border border-emerald-950/10 text-[#174E37] font-bold text-xs transition">
                        <i class="ti ti-map-pin text-sm"></i>
                        <span>Lokasi Resto</span>
                    </a>
                </div>
            </div>
        </div>

    </div>
</section>

{{-- 7. SECTION MAP LOKASI RESMI THE NICE PARK RUMPIN, BOGOR (LIGHT MODE) --}}
<section class="max-w-7xl mx-auto px-6 lg:px-14 mt-10 mb-8">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-5">
        <div>
            <span class="inline-flex items-center gap-1.5 text-[11px] font-bold text-[#174E37] uppercase tracking-wider">
                <i class="ti ti-map-pin"></i> Lokasi Resmi Wisata
            </span>
            <h3 class="text-lg sm:text-xl font-black text-[#0F2A1E] mt-0.5">
                Peta &amp; Lokasi The Nice Park Rumpin, Bogor
            </h3>
        </div>
        <a href="{{ route('pelanggan.map') }}" class="text-xs font-bold text-[#174E37] hover:underline flex items-center gap-1 shrink-0">
            <span>Buka Peta Area Lengkap</span>
            <i class="ti ti-arrow-right text-xs"></i>
        </a>
    </div>

    <div class="bg-white rounded-3xl p-4 sm:p-5 border border-emerald-950/10 shadow-md grid grid-cols-1 lg:grid-cols-12 gap-5 items-stretch">
        <!-- Kiri: Google Maps Embed -->
        <div class="lg:col-span-7 rounded-2xl overflow-hidden border border-gray-200 h-[280px] sm:h-[330px] bg-[#EEF4F0]">
            <iframe
                title="Lokasi The Nice Park Rumpin, Bogor"
                src="https://maps.google.com/maps?q=The%20Nice%20Park%20Rumpin%20Bogor&t=&z=15&ie=UTF8&iwloc=&output=embed"
                class="w-full h-full border-0"
                loading="lazy"
                referrerpolicy="no-referrer-when-downgrade"
                allowfullscreen>
            </iframe>
        </div>

        <!-- Kanan: Info Alamat & Rute -->
        <div class="lg:col-span-5 flex flex-col justify-between p-2 sm:p-3 space-y-4">
            <div class="space-y-3.5">
                <div class="flex items-start gap-3">
                    <div class="w-9 h-9 rounded-xl bg-[#EEF6F1] text-[#174E37] flex items-center justify-center shrink-0 border border-[#174E37]/20">
                        <i class="ti ti-map-pin text-base"></i>
                    </div>
                    <div>
                        <h4 class="text-sm font-black text-[#0F2A1E]">The Nice Park Rumpin</h4>
                        <p class="text-xs text-gray-600 mt-0.5 leading-relaxed">
                            Jl. Raya Rumpin, Desa Cidokom, Kec. Rumpin, Kabupaten Bogor, Jawa Barat.
                        </p>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-2.5 text-xs">
                    <div class="p-3 rounded-2xl bg-[#F4F8F5] border border-emerald-950/10">
                        <span class="text-[10px] text-gray-500 font-bold uppercase block">Jam Buka</span>
                        <span class="font-black text-[#0F2A1E] mt-0.5 block">08.00 – 17.30 WIB</span>
                    </div>
                    <div class="p-3 rounded-2xl bg-[#F4F8F5] border border-emerald-950/10">
                        <span class="text-[10px] text-gray-500 font-bold uppercase block">Area Parkir</span>
                        <span class="font-black text-[#174E37] mt-0.5 block">Mobil &amp; Bus Luas</span>
                    </div>
                </div>

                <div class="p-3.5 rounded-2xl bg-[#EEF6F1] border border-[#174E37]/15 text-[11px] text-gray-700 leading-relaxed">
                    <strong class="text-[#174E37] block mb-0.5">Akses Mudah:</strong>
                    ± 35 menit dari BSD/Serpong via Jl. Raya Cisauk – Rumpin, dapat dilalui bus besar untuk rombongan sekolah.
                </div>
            </div>

            <div class="flex flex-wrap gap-2.5 pt-2 border-t border-gray-100">
                <a href="https://www.google.com/maps/search/?api=1&query=The+Nice+Park+Rumpin+Bogor" target="_blank" rel="noopener"
                   class="flex-1 inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-full bg-[#174E37] hover:bg-[#1f6648] text-white font-black text-xs transition shadow-sm">
                    <i class="ti ti-brand-google-maps text-sm text-[#A3E635]"></i>
                    <span>Buka Google Maps</span>
                </a>
                <a href="{{ route('pelanggan.map') }}"
                   class="inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-full bg-[#EEF4F0] hover:bg-emerald-100 border border-emerald-950/10 text-[#174E37] font-bold text-xs transition">
                    <i class="ti ti-compass text-sm"></i>
                    <span>Denah Wahana</span>
                </a>
            </div>
        </div>
    </div>
    </div>
</section>

<!-- MODAL PREVIEW MENU RESTO & COMBO JAJANAN KULINER (LIGHT MODE) -->
<div id="culinaryModal" onclick="if(event.target===this) closeCulinaryModal()" class="fixed inset-0 z-50 hidden bg-black/65 backdrop-blur-sm flex items-center justify-center p-4">
    <div class="bg-white text-[#0F2A1E] rounded-3xl max-w-4xl w-full p-6 sm:p-8 shadow-2xl relative border border-emerald-950/10 max-h-[90vh] overflow-y-auto">
        <button type="button" onclick="closeCulinaryModal()" class="sticky float-right top-0 w-9 h-9 rounded-full bg-gray-100 hover:bg-gray-200 text-[#0F2A1E] flex items-center justify-center transition z-20">
            <i class="ti ti-x text-lg"></i>
        </button>

        <div class="mb-6">
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-wider bg-[#EEF6F1] text-[#174E37] border border-[#174E37]/20 mb-2">
                <i class="ti ti-tools-kitchen-2"></i> The Nice Food &amp; Beverage
            </span>
            <h3 class="text-xl sm:text-2xl font-black text-[#0F2A1E]">Kuliner, Menu Resto &amp; Paket Jajanan</h3>
            <p class="text-xs text-gray-600 mt-1">Tersedia lengkap di area Food Court &amp; Resto The Nice Park Rumpin dengan harga ramah di kantong.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 items-start">
            <!-- Kiri: Foto Menu Resto Resmi -->
            <div class="rounded-2xl overflow-hidden border border-gray-200 bg-[#F8FAF8] shadow-sm">
                <img src="{{ asset('images/menu_resto_real.jpg') }}" alt="Daftar Menu Resto The Nice Food & Beverage" class="w-full h-auto object-cover">
                <div class="p-4 border-t border-gray-200">
                    <h4 class="text-sm font-extrabold text-[#174E37]">Menu Resto Prasmanan &amp; Porsian</h4>
                    <p class="text-[11px] text-gray-600 mt-1">
                        Rames Nasi Campur (Rp 13.000), Ayam Bakar / Goreng (Rp 20.000–22.000), Nice Fried Chicken (Rp 13.000), Ikan Nila/Lele, Sayur Asem/Lodeh, serta aneka gorengan mulai Rp 3.000.
                    </p>
                </div>
            </div>

            <!-- Kanan: Foto Combo Jajanan & Info Lokasi -->
            <div class="space-y-4">
                <div class="rounded-2xl overflow-hidden border border-gray-200 bg-[#F8FAF8] shadow-sm">
                    <img src="{{ asset('images/section2_kuliner_combo.jpg') }}" alt="Combo Jajanan Dimsum & Jasuke" class="w-full h-auto object-cover">
                    <div class="p-4 border-t border-gray-200">
                        <h4 class="text-sm font-extrabold text-[#174E37]">Combo Jajanan Favorit Pengunjung</h4>
                        <p class="text-[11px] text-gray-600 mt-1">
                            Perpaduan hangat Dimsum gurih dengan saus spesial dan Jasuke (Jagung Susu Keju) melimpah — cocok dinikmati sambil santai di gazebo!
                        </p>
                    </div>
                </div>

                <div class="p-4 rounded-2xl bg-[#EEF6F1] border border-[#174E37]/15 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div>
                        <p class="text-xs font-bold text-[#0F2A1E]">Info Reservasi Makan Rombongan</p>
                        <p class="text-[11px] text-gray-600">Hubungi WA: 0817-8060-40 atau cek lokasi Resto di peta wisata.</p>
                    </div>
                    <a href="{{ route('pelanggan.map') }}" class="px-4 py-2 rounded-full bg-[#174E37] hover:bg-[#1f6648] text-white font-black text-xs transition text-center shrink-0">
                        Lihat di Map &rarr;
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function openCulinaryModal() {
        document.getElementById('culinaryModal').classList.remove('hidden');
        document.body.classList.add('overflow-hidden');
    }
    function closeCulinaryModal() {
        document.getElementById('culinaryModal').classList.add('hidden');
        document.body.classList.remove('overflow-hidden');
    }
</script>

@endsection
