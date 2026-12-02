<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Beranda') - The Nice Park Rumpin</title>
    <!-- Plus Jakarta Sans + Caveat Script + Playfair Display Serif -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Caveat:wght@600;700&family=Playfair+Display:ital,wght@0,600;1,500;1,600&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@3.34.0/dist/tabler-icons.min.css">
    <!-- Midtrans Snap JS -->
    <script type="text/javascript"
            src="{{ config('midtrans.is_production') ? 'https://app.midtrans.com/snap/snap.js' : 'https://app.sandbox.midtrans.com/snap/snap.js' }}"
            data-client-key="{{ config('midtrans.client_key') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #F3EFE0;
            margin: 0;
            padding: 0;
            color: #2D4739;
        }
        .font-script {
            font-family: 'Caveat', cursive;
        }
        .font-serif-editorial {
            font-family: 'Playfair Display', Georgia, serif;
        }
        .clean-date-input::-webkit-calendar-picker-indicator {
            display: none;
            -webkit-appearance: none;
            opacity: 0;
        }
    </style>
</head>
<body class="antialiased min-h-screen bg-[#F3EFE0] text-[#2D4739] flex flex-col justify-between selection:bg-[#A3E635] selection:text-black">

    @php
        $currentRoute = request()->route()?->getName() ?? '';
        $isHome = $currentRoute === 'pelanggan.dashboard';
    @endphp

    {{-- FLOATING GLASSMORPHIC PILL NAVBAR (Botanical Cream & Olive Luxe) --}}
    <header class="w-full z-50 {{ $isHome ? 'fixed top-3 left-0 right-0' : 'sticky top-3 mt-3' }} px-4 lg:px-10 pointer-events-none">
        <div class="max-w-7xl mx-auto rounded-full bg-[#FAF7EE]/92 backdrop-blur-xl border border-[#2D4739]/15 shadow-[0_8px_30px_rgba(45,71,57,0.12)] px-3.5 sm:px-5 py-2 flex items-center justify-between gap-3 pointer-events-auto">
            
            <!-- Left: Brand Logo Resmi The Nice Park Rumpin -->
            <a href="{{ route('pelanggan.dashboard') }}" class="flex items-center gap-2.5 pl-1 shrink-0 group">
                <div class="w-9 h-9 rounded-full bg-white p-0.5 border border-[#2D4739]/15 shadow-sm overflow-hidden flex items-center justify-center group-hover:scale-105 transition">
                    <img src="{{ asset('images/logo_nice_park_official.jpg') }}" alt="Logo The Nice Park Rumpin" class="w-full h-full object-contain rounded-full">
                </div>
                <div class="leading-none">
                    <span class="font-extrabold text-sm text-[#2D4739] tracking-tight block">The Nice Park</span>
                    <span class="text-[9px] font-bold text-[#D97706] uppercase tracking-widest block">Rumpin</span>
                </div>
            </a>

            <!-- Center/Right Capsule Menu -->
            <nav class="hidden lg:flex items-center gap-0.5 xl:gap-1 bg-[#E9ECD9] rounded-full p-1 border border-[#2D4739]/10 text-xs font-semibold">
                <a href="{{ route('pelanggan.dashboard') }}"
                   class="flex items-center gap-1.5 px-3 lg:px-3.5 py-1.5 rounded-full transition whitespace-nowrap
                          {{ $currentRoute === 'pelanggan.dashboard' ? 'bg-[#2D4739] text-white font-bold shadow-sm' : 'text-[#2D4739]/80 hover:text-[#2D4739] hover:bg-white/60' }}">
                    <span>Home</span>
                </a>

                <a href="{{ route('pelanggan.tickets') }}"
                   class="flex items-center gap-1.5 px-3 lg:px-3.5 py-1.5 rounded-full transition whitespace-nowrap
                          {{ $currentRoute === 'pelanggan.tickets' ? 'bg-[#2D4739] text-white font-bold shadow-sm' : 'text-[#2D4739]/80 hover:text-[#2D4739] hover:bg-white/60' }}">
                    <span>Pesan Tiket</span>
                </a>

                <a href="{{ route('pelanggan.school') }}"
                   class="flex items-center gap-1.5 px-3 lg:px-3.5 py-1.5 rounded-full transition whitespace-nowrap
                          {{ $currentRoute === 'pelanggan.school' ? 'bg-[#2D4739] text-white font-bold shadow-sm' : 'text-[#2D4739]/80 hover:text-[#2D4739] hover:bg-white/60' }}">
                    <span>Paket Wisata</span>
                </a>

                <a href="{{ route('pelanggan.map') }}"
                   class="flex items-center gap-1.5 px-3 lg:px-3.5 py-1.5 rounded-full transition whitespace-nowrap
                          {{ $currentRoute === 'pelanggan.map' ? 'bg-[#2D4739] text-white font-bold shadow-sm' : 'text-[#2D4739]/80 hover:text-[#2D4739] hover:bg-white/60' }}">
                    <i class="ti ti-map-pin text-xs {{ $currentRoute === 'pelanggan.map' ? 'text-[#A3E635]' : 'text-[#2D4739]' }}"></i>
                    <span>Map</span>
                </a>

                @auth
                    <a href="{{ route('pelanggan.orders') }}"
                       class="flex items-center gap-1.5 px-3 lg:px-3.5 py-1.5 rounded-full transition whitespace-nowrap
                              {{ str_starts_with($currentRoute, 'pelanggan.order') ? 'bg-[#2D4739] text-white font-bold shadow-sm' : 'text-[#2D4739]/80 hover:text-[#2D4739] hover:bg-white/60' }}">
                        <span>Pesanan Saya</span>
                    </a>

                    <a href="{{ route('pelanggan.profile') }}"
                       class="flex items-center gap-1.5 px-3 lg:px-3.5 py-1.5 rounded-full transition whitespace-nowrap
                              {{ $currentRoute === 'pelanggan.profile' ? 'bg-[#2D4739] text-white font-bold shadow-sm' : 'text-[#2D4739]/80 hover:text-[#2D4739] hover:bg-white/60' }}">
                        <span>Profil Saya</span>
                    </a>
                @endauth

                <a href="{{ route('pelanggan.bantuan') }}"
                   class="flex items-center gap-1.5 px-3 lg:px-3.5 py-1.5 rounded-full transition whitespace-nowrap
                          {{ $currentRoute === 'pelanggan.bantuan' ? 'bg-[#2D4739] text-white font-bold shadow-sm' : 'text-[#2D4739]/80 hover:text-[#2D4739] hover:bg-white/60' }}">
                    <span>Bantuan</span>
                </a>
            </nav>

            <!-- Right: Auth Actions + Mobile Menu Button -->
            <div class="flex items-center gap-2.5 shrink-0">
                @auth
                    @php
                        $pelangganReadAt = session('pelanggan_notif_read_at');
                        $pelangganNotifOrders = Auth::user()->orders()->latest('updated_at')->take(5)->get();
                        $pelangganUnreadCount = Auth::user()->orders()
                            ->whereIn('status', ['lunas', 'menunggu_pembayaran'])
                            ->when($pelangganReadAt, fn ($q) => $q->where('updated_at', '>', $pelangganReadAt))
                            ->count();
                    @endphp
                    <div class="relative" id="pelangganBellWrapper">
                        <button type="button" onclick="togglePelangganBell()" class="relative p-1.5 rounded-full bg-[#E9ECD9] hover:bg-[#dce1c6] text-[#2D4739] transition">
                            <i class="ti ti-bell text-base"></i>
                            @if($pelangganUnreadCount > 0)
                                <span id="pelangganBellBadge" class="absolute -top-0.5 -right-0.5 min-w-[16px] h-[16px] px-1 rounded-full bg-red-500 text-white text-[9px] font-bold flex items-center justify-center">
                                    {{ $pelangganUnreadCount }}
                                </span>
                            @endif
                        </button>

                        <div id="pelangganBellDropdown" class="hidden absolute right-0 mt-2 w-72 bg-white rounded-2xl shadow-2xl border border-[#2D4739]/15 py-2 z-50 text-[#2D4739]">
                            <div class="px-4 py-2 border-b border-gray-100 flex items-center justify-between">
                                <span class="text-xs font-black">Notifikasi Pesanan</span>
                                <a href="{{ route('pelanggan.orders') }}" class="text-[10px] font-bold text-[#D97706] hover:underline">Lihat Semua</a>
                            </div>
                            <div class="max-h-60 overflow-y-auto divide-y divide-gray-100">
                                @forelse($pelangganNotifOrders as $pOrder)
                                    <a href="{{ $pOrder->status === 'lunas' ? route('pelanggan.order.eticket', $pOrder->id) : route('pelanggan.order.show', $pOrder->id) }}"
                                       class="block px-4 py-2.5 hover:bg-[#F6F5EE] transition">
                                        <div class="flex items-center justify-between text-[11px]">
                                            <span class="font-bold">#{{ $pOrder->order_code }}</span>
                                            <span class="font-bold {{ $pOrder->status === 'lunas' ? 'text-emerald-700' : 'text-amber-600' }}">
                                                {{ $pOrder->status === 'lunas' ? 'Lunas • E-Ticket' : 'Menunggu Bayar' }}
                                            </span>
                                        </div>
                                        <p class="text-[10px] text-gray-500 mt-0.5">Rp {{ number_format($pOrder->total, 0, ',', '.') }}</p>
                                    </a>
                                @empty
                                    <p class="px-4 py-4 text-xs text-gray-400 text-center">Belum ada notifikasi.</p>
                                @endforelse
                            </div>
                        </div>
                    </div>

                    <script>
                        function togglePelangganBell() {
                            const dd = document.getElementById('pelangganBellDropdown');
                            const badge = document.getElementById('pelangganBellBadge');
                            dd.classList.toggle('hidden');
                            if (badge) {
                                badge.remove();
                                fetch("{{ route('pelanggan.notifications.read') }}", {
                                    method: 'POST',
                                    headers: {
                                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                                    }
                                });
                            }
                        }
                        document.addEventListener('click', function(e) {
                            if (!e.target.closest('#pelangganBellWrapper')) {
                                document.getElementById('pelangganBellDropdown')?.classList.add('hidden');
                            }
                        });
                    </script>

                    <div class="relative group">
                        <button class="flex items-center gap-2 pl-1 pr-2.5 py-1 rounded-full bg-[#E9ECD9] hover:bg-[#dce1c6] border border-[#2D4739]/10 transition text-[#2D4739]">
                            <div class="w-6 h-6 rounded-full bg-[#2D4739] text-[#A3E635] flex items-center justify-center font-black text-[11px]">
                                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                            </div>
                            <span class="text-xs font-semibold hidden sm:inline">{{ Auth::user()->name }}</span>
                            <i class="ti ti-chevron-down text-xs text-gray-500"></i>
                        </button>

                        <div class="absolute right-0 mt-2 w-48 bg-white rounded-2xl shadow-2xl border border-[#2D4739]/10 py-1.5 hidden group-hover:block z-50 text-[#2D4739] text-xs">
                            <div class="px-4 py-2 border-b border-gray-100">
                                <p class="font-bold text-[#2D4739]">{{ Auth::user()->name }}</p>
                                <p class="text-[10px] text-gray-500 truncate">{{ Auth::user()->email }}</p>
                            </div>
                            <a href="{{ route('pelanggan.profile') }}" class="block px-4 py-2 hover:bg-[#F6F5EE] flex items-center gap-2">
                                <i class="ti ti-user text-sm text-[#2D4739]"></i>
                                <span>Profil Saya</span>
                            </a>
                            <a href="{{ route('pelanggan.orders') }}" class="block px-4 py-2 hover:bg-[#F6F5EE] flex items-center gap-2">
                                <i class="ti ti-ticket text-sm text-[#2D4739]"></i>
                                <span>E-Ticket &amp; Pesanan</span>
                            </a>
                            @if(Auth::user()->role === 'admin')
                                <a href="{{ route('admin.dashboard') }}" class="block px-4 py-2 hover:bg-[#F6F5EE] flex items-center gap-2 text-[#D97706] font-bold">
                                    <i class="ti ti-dashboard text-sm"></i>
                                    <span>Panel Admin</span>
                                </a>
                            @endif
                            <form method="POST" action="{{ route('logout') }}" class="border-t border-gray-100 mt-1">
                                @csrf
                                <button type="submit" class="w-full text-left px-4 py-2 text-red-600 hover:bg-red-50 flex items-center gap-2 font-medium">
                                    <i class="ti ti-logout text-sm text-red-600"></i>
                                    <span>Logout</span>
                                </button>
                            </form>
                        </div>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="px-3.5 py-1.5 rounded-full bg-[#E9ECD9] hover:bg-[#dce1c6] border border-[#2D4739]/10 text-xs font-bold text-[#2D4739] transition flex items-center gap-1.5">
                        <i class="ti ti-login text-sm"></i>
                        <span>Masuk</span>
                    </a>
                    <a href="{{ route('register') }}" class="hidden sm:inline-flex px-4 py-1.5 rounded-full bg-[#2D4739] hover:bg-[#21362b] text-white text-xs font-black transition shadow-sm">
                        Daftar
                    </a>
                @endauth

                <button type="button" onclick="document.getElementById('mobileNavDrawer').classList.toggle('hidden')"
                        class="lg:hidden w-8 h-8 rounded-full bg-[#E9ECD9] hover:bg-[#dce1c6] border border-[#2D4739]/10 flex items-center justify-center text-[#2D4739] transition">
                    <i class="ti ti-menu-2 text-base"></i>
                </button>
            </div>
        </div>

        <!-- Mobile Dropdown Drawer -->
        <div id="mobileNavDrawer" class="hidden lg:hidden max-w-7xl mx-auto mt-2 rounded-3xl bg-[#F6F5EE]/95 backdrop-blur-xl border border-[#2D4739]/15 p-3 shadow-2xl space-y-1 text-xs font-semibold pointer-events-auto">
            <a href="{{ route('pelanggan.dashboard') }}" class="block px-4 py-2.5 rounded-2xl {{ $currentRoute === 'pelanggan.dashboard' ? 'bg-[#2D4739] text-white font-bold' : 'text-[#2D4739] hover:bg-[#E9ECD9]' }}">Home</a>
            <a href="{{ route('pelanggan.tickets') }}" class="block px-4 py-2.5 rounded-2xl {{ $currentRoute === 'pelanggan.tickets' ? 'bg-[#2D4739] text-white font-bold' : 'text-[#2D4739] hover:bg-[#E9ECD9]' }}">Pesan Tiket</a>
            <a href="{{ route('pelanggan.school') }}" class="block px-4 py-2.5 rounded-2xl {{ $currentRoute === 'pelanggan.school' ? 'bg-[#2D4739] text-white font-bold' : 'text-[#2D4739] hover:bg-[#E9ECD9]' }}">Paket Wisata</a>
            <a href="{{ route('pelanggan.map') }}" class="block px-4 py-2.5 rounded-2xl {{ $currentRoute === 'pelanggan.map' ? 'bg-[#2D4739] text-white font-bold' : 'text-[#2D4739] hover:bg-[#E9ECD9]' }}">Map &amp; Lokasi</a>
            @auth
                <a href="{{ route('pelanggan.orders') }}" class="block px-4 py-2.5 rounded-2xl {{ str_starts_with($currentRoute, 'pelanggan.order') ? 'bg-[#2D4739] text-white font-bold' : 'text-[#2D4739] hover:bg-[#E9ECD9]' }}">Pesanan Saya</a>
                <a href="{{ route('pelanggan.profile') }}" class="block px-4 py-2.5 rounded-2xl {{ $currentRoute === 'pelanggan.profile' ? 'bg-[#2D4739] text-white font-bold' : 'text-[#2D4739] hover:bg-[#E9ECD9]' }}">Profil Saya</a>
            @endauth
            <a href="{{ route('pelanggan.bantuan') }}" class="block px-4 py-2.5 rounded-2xl {{ $currentRoute === 'pelanggan.bantuan' ? 'bg-[#2D4739] text-white font-bold' : 'text-[#2D4739] hover:bg-[#E9ECD9]' }}">Bantuan</a>
        </div>
    </header>

    {{-- MAIN CONTENT --}}
    <main class="flex-1 w-full pb-10 {{ $isHome ? '' : 'pt-4' }}">
        @yield('content')
    </main>

    {{-- FOOTER EMERALD DARK LUXURY PERSIS GAMBAR (Logo Nice Park Rumpin, Slogan, Social Media) --}}
    <footer class="w-full bg-[#081510] text-gray-300 px-6 lg:px-14 py-6 border-t border-white/5">
        <div class="max-w-7xl mx-auto flex flex-col md:flex-row items-center justify-between gap-4">
            <!-- Left: Logo & Tagline -->
            <div class="flex items-center gap-4">
                <span class="font-extrabold text-sm text-white tracking-tight flex items-center gap-1.5">
                    <span class="text-[#4ADE80]">The Nice Park</span> Rumpin
                </span>
                <span class="text-white/20">|</span>
                <span class="text-xs text-gray-400 italic">More Fun, More Memories!</span>
            </div>

            <!-- Right: Social Media Icons (IG, TikTok, YouTube) -->
            <div class="flex items-center gap-3">
                <a href="#" class="w-8 h-8 rounded-full bg-white/5 hover:bg-white/15 flex items-center justify-center text-white transition border border-white/5">
                    <i class="ti ti-brand-instagram text-base"></i>
                </a>
                <a href="#" class="w-8 h-8 rounded-full bg-white/5 hover:bg-white/15 flex items-center justify-center text-white transition border border-white/5">
                    <i class="ti ti-brand-tiktok text-base"></i>
                </a>
                <a href="#" class="w-8 h-8 rounded-full bg-white/5 hover:bg-white/15 flex items-center justify-center text-white transition border border-white/5">
                    <i class="ti ti-brand-youtube text-base"></i>
                </a>
            </div>
        </div>
    </footer>

    <!-- GLOBAL SWEETALERT INTEGRATION -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            @if(session('success'))
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: "{{ session('success') }}",
                    confirmButtonColor: '#1F7A44',
                    confirmButtonText: 'Oke',
                    timer: 3500,
                    timerProgressBar: true,
                    background: '#152B22',
                    color: '#fff',
                    borderRadius: '1.25rem'
                });
            @endif

            @if(session('error'))
                Swal.fire({
                    icon: 'error',
                    title: 'Perhatian',
                    text: "{{ session('error') }}",
                    confirmButtonColor: '#1F7A44',
                    confirmButtonText: 'Tutup',
                    background: '#152B22',
                    color: '#fff',
                    borderRadius: '1.25rem'
                });
            @endif

            document.querySelectorAll('form[action*="logout"]').forEach(form => {
                form.addEventListener('submit', function(e) {
                    if (form.dataset.confirmed === 'true') return;
                    e.preventDefault();
                    Swal.fire({
                        title: 'Konfirmasi Keluar',
                        text: 'Apakah Anda yakin ingin keluar dari akun The Nice Park Rumpin?',
                        icon: 'question',
                        showCancelButton: true,
                        confirmButtonColor: '#1F7A44',
                        cancelButtonColor: '#d33',
                        confirmButtonText: 'Ya, Keluar',
                        cancelButtonText: 'Batal',
                        background: '#152B22',
                        color: '#fff',
                        reverseButtons: true,
                        borderRadius: '1.25rem'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            form.dataset.confirmed = 'true';
                            form.submit();
                        }
                    });
                });
            });
        });
    </script>

    @stack('scripts')
</body>
</html>
