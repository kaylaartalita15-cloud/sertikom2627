<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin') - The Nice Park Rumpin</title>
    <!-- Plus Jakarta Sans Font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@3.34.0/dist/tabler-icons.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #F3EFE0;
            color: #2D4739;
            margin: 0;
            padding: 0;
        }
        /* Botanical Cream & Olive Luxe Theme Bridge for Admin Panels */
        main.admin-botanical .bg-\[\#12281F\],
        main.admin-botanical .bg-\[\#0E1F18\],
        main.admin-botanical .bg-\[\#0A1712\] {
            background-color: #FAF7EE !important;
            border-color: rgba(45, 71, 57, 0.12) !important;
        }
        main.admin-botanical .bg-white\/5,
        main.admin-botanical .bg-white\/10 {
            background-color: #E5E8D5 !important;
        }
        main.admin-botanical .text-white {
            color: #2D4739 !important;
        }
        main.admin-botanical .text-gray-300,
        main.admin-botanical .text-gray-400,
        main.admin-botanical .text-slate-300,
        main.admin-botanical .text-slate-400 {
            color: #4A6355 !important;
        }
        main.admin-botanical .border-white\/10,
        main.admin-botanical .border-white\/15,
        main.admin-botanical .border-white\/5 {
            border-color: rgba(45, 71, 57, 0.12) !important;
        }
        main.admin-botanical button.bg-\[\#174E37\],
        main.admin-botanical a.bg-\[\#174E37\],
        main.admin-botanical .bg-\[\#174E37\] {
            background-color: #2D4739 !important;
            color: #FFFFFF !important;
        }
        main.admin-botanical .bg-\[\#174E37\] .text-white,
        main.admin-botanical .bg-\[\#174E37\] span {
            color: #FFFFFF !important;
        }
        /* Custom scrollbar */
        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }
        ::-webkit-scrollbar-track {
            background: #F3EFE0;
        }
        ::-webkit-scrollbar-thumb {
            background: #2D4739;
            border-radius: 9999px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #1D3127;
        }
    </style>
</head>
<body class="text-[#2D4739] antialiased min-h-screen bg-[#F3EFE0]">
<div class="flex min-h-screen">

    {{-- SIDEBAR BOTANICAL CHARCOAL GREEN --}}
    <aside class="w-[230px] shrink-0 flex flex-col bg-[#2D4739] text-white select-none relative z-20 border-r border-[#2D4739]/20 shadow-xl">
        <!-- Logo Area HD Bersih & Jernih -->
        <div class="px-5 pt-6 pb-4">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5 group">
                <div class="w-10 h-10 rounded-full bg-white p-0.5 shadow-md overflow-hidden flex items-center justify-center shrink-0">
                    <img src="{{ asset('images/logo_nice_park_official.jpg') }}" alt="Logo The Nice Park Rumpin" class="w-full h-full object-contain rounded-full">
                </div>
                <div class="leading-tight">
                    <span class="font-black text-sm text-white block tracking-tight">The Nice Park</span>
                    <span class="text-[10px] font-bold text-[#A3E635] uppercase tracking-widest block">Rumpin Admin</span>
                </div>
            </a>
        </div>

        @php
            $adminMenu = [
                ['Dashboard', 'ti-smart-home', route('admin.dashboard'), 'admin.dashboard'],
                ['Kelola Tiket', 'ti-ticket', route('admin.tickets'), 'admin.tickets*'],
                ['Kelola Paket', 'ti-box', route('admin.packages'), 'admin.packages*'],
                ['Pengajuan Sekolah', 'ti-school', route('admin.schools'), 'admin.schools*'],
                ['Data Pesanan', 'ti-clipboard-list', route('admin.orders'), 'admin.orders*'],
                ['Pembayaran', 'ti-credit-card', route('admin.payments'), 'admin.payments*'],
                ['Keuangan (Kas)', 'ti-cash-banknote', route('admin.finances.index'), 'admin.finances*'],
                ['Aturan Diskon', 'ti-discount-2', route('admin.coupons.index'), 'admin.coupons*'],
                ['E-Ticket', 'ti-qrcode', route('admin.etickets'), 'admin.etickets*'],
            ];
        @endphp

        <!-- Nav Links -->
        <nav class="flex-1 px-3 space-y-1 mt-1 overflow-y-auto">
            @foreach ($adminMenu as [$label, $icon, $url, $pattern])
                @php
                    $isActive = request()->is(ltrim(parse_url($url, PHP_URL_PATH), '/')) || (str_ends_with($pattern, '*') && str_starts_with(request()->route()->getName() ?? '', rtrim($pattern, '*')));
                @endphp
                <a href="{{ $url }}"
                   class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 text-xs font-semibold transition-all duration-150 leading-tight
                          {{ $isActive ? 'bg-[#174E37] text-[#4ADE80] border border-[#4ADE80]/30 font-extrabold shadow-lg shadow-black/20' : 'text-emerald-100/70 hover:bg-white/5 hover:text-white' }}">
                    <i class="ti {{ $icon }} text-base shrink-0 {{ $isActive ? 'text-[#4ADE80]' : '' }}"></i>
                    <span>{{ $label }}</span>
                </a>
            @endforeach

            <!-- Sub section Pengaturan & Logout -->
            <div class="pt-3 border-t border-white/10 space-y-1 mt-auto pb-4">
                @php $isSettings = request()->routeIs('admin.settings*'); @endphp
                <a href="{{ route('admin.settings') }}"
                   class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 text-xs font-semibold transition-all duration-150 leading-tight
                          {{ $isSettings ? 'bg-[#174E37] text-[#4ADE80] border border-[#4ADE80]/30 font-extrabold shadow-sm' : 'text-emerald-100/70 hover:bg-white/5 hover:text-white' }}">
                    <i class="ti ti-settings text-base shrink-0"></i>
                    <span>Pengaturan</span>
                </a>

                <form method="POST" action="{{ route('logout') }}" id="formAdminLogout" class="pt-0.5">
                    @csrf
                    <button type="button" onclick="confirmAdminLogout()" 
                            class="w-full flex items-center gap-3 rounded-xl px-3.5 py-2.5 text-xs font-semibold text-rose-300/80 hover:bg-rose-500/10 hover:text-rose-200 transition leading-tight">
                        <i class="ti ti-logout text-base shrink-0"></i>
                        <span>Logout</span>
                    </button>
                </form>
            </div>
        </nav>
    </aside>

    {{-- MAIN CONTENT AREA (BOTANICAL CREAM & OLIVE LUXE) --}}
    <div class="flex-1 flex flex-col min-w-0 bg-[#F3EFE0]">
        <!-- Top Navbar Botanical Cream -->
        <header class="min-h-[72px] py-3 bg-[#FAF7EE]/95 backdrop-blur-md border-b border-[#2D4739]/15 flex items-center justify-between px-6 lg:px-8 sticky top-0 z-30 shadow-xs">
            <div>
                <h1 class="text-base sm:text-lg font-black text-[#2D4739] tracking-tight leading-tight flex items-center gap-2.5">
                    <span>Halo, Admin!</span>
                    <span class="px-2.5 py-0.5 bg-[#E5E8D5] text-[#2D4739] text-[11px] font-extrabold rounded-full border border-[#2D4739]/20">Botanical Cream</span>
                </h1>
                <p class="text-xs font-semibold text-[#2D4739]/75 mt-0.5">Dashboard Manajemen Wisata The Nice Park Rumpin ✨</p>
            </div>

            <div class="flex items-center gap-3.5">
                <a href="{{ route('pelanggan.dashboard') }}" target="_blank" 
                   class="hidden sm:inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-[#E5E8D5] hover:bg-[#dce0c8] border border-[#2D4739]/20 text-xs font-bold text-[#2D4739] transition shadow-xs">
                    <i class="ti ti-external-link text-sm"></i>
                    <span>Lihat Halaman Pengunjung</span>
                </a>

                @php
                    $adminReadAt = session('admin_notif_read_at');
                    $adminNotifOrders = \App\Models\Order::with('user')
                        ->latest('updated_at')
                        ->take(5)
                        ->get();
                    $adminUnreadCount = \App\Models\Order::when($adminReadAt, fn ($q) => $q->where('updated_at', '>', $adminReadAt))
                        ->count();
                @endphp

                <div class="relative" id="adminBellWrapper">
                    <button type="button" onclick="toggleAdminBell()" class="relative p-2 rounded-xl hover:bg-[#E5E8D5]/60 text-[#2D4739] transition">
                        <i class="ti ti-bell text-xl"></i>
                        @if($adminUnreadCount > 0)
                            <span id="adminBellBadge" class="absolute -top-0.5 -right-0.5 min-w-[18px] h-[18px] px-1 rounded-full bg-rose-500 text-white text-[10px] font-black flex items-center justify-center ring-2 ring-[#FAF7EE]">
                                {{ $adminUnreadCount }}
                            </span>
                        @endif
                    </button>

                    <div id="adminBellDropdown" class="hidden absolute right-0 mt-2 w-80 bg-white rounded-2xl shadow-2xl border border-[#2D4739]/15 py-2 z-50 text-[#2D4739]">
                        <div class="px-4 py-2.5 border-b border-gray-100 flex items-center justify-between">
                            <span class="text-xs font-black text-[#2D4739]">Notifikasi Pembayaran</span>
                            <span class="text-[10px] font-bold text-[#D97706]">{{ $adminNotifOrders->count() }} Terbaru</span>
                        </div>
                        <div class="max-h-64 overflow-y-auto divide-y divide-gray-100">
                            @forelse($adminNotifOrders as $notifOrder)
                                <a href="{{ route('admin.orders.show', $notifOrder->id) }}" class="block px-4 py-2.5 hover:bg-[#F3EFE0]/70 transition">
                                    <div class="flex items-center justify-between text-[11px]">
                                        <span class="font-bold text-[#2D4739]">{{ $notifOrder->user->name ?? 'Pengunjung' }}</span>
                                        <span class="font-black text-emerald-700">Rp {{ number_format($notifOrder->total, 0, ',', '.') }}</span>
                                    </div>
                                    <p class="text-[10px] text-gray-500 mt-0.5">
                                        #{{ $notifOrder->order_code }} &bull; {{ $notifOrder->status === 'lunas' ? 'Pembayaran Lunas' : 'Menunggu Pembayaran' }}
                                    </p>
                                </a>
                            @empty
                                <p class="px-4 py-4 text-xs text-gray-400 text-center">Belum ada pembayaran baru.</p>
                            @endforelse
                        </div>
                    </div>
                </div>

                <script>
                    function toggleAdminBell() {
                        const dd = document.getElementById('adminBellDropdown');
                        const badge = document.getElementById('adminBellBadge');
                        dd.classList.toggle('hidden');
                        if (badge) {
                            badge.remove();
                            fetch("{{ route('admin.notifications.read') }}", {
                                method: 'POST',
                                headers: {
                                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                                }
                            });
                        }
                    }
                    document.addEventListener('click', function(e) {
                        if (!e.target.closest('#adminBellWrapper')) {
                            document.getElementById('adminBellDropdown')?.classList.add('hidden');
                        }
                    });
                </script>

                <div class="flex items-center gap-2.5 pl-3 border-l border-[#2D4739]/15">
                    <div class="w-9 h-9 rounded-full bg-[#2D4739] text-[#A3E635] flex items-center justify-center font-black text-sm shadow-sm">
                        A
                    </div>
                    <span class="text-sm font-extrabold text-[#2D4739]">Administrator</span>
                </div>
            </div>
        </header>

        <!-- Page body -->
        <main class="admin-botanical flex-1 p-5 space-y-5 max-w-[1400px] w-full">
            @if(session('success'))
                <div class="rounded-2xl bg-emerald-950/80 border border-emerald-500/40 p-4 text-emerald-200 flex items-center gap-3 text-xs shadow-lg">
                    <i class="ti ti-circle-check text-lg text-[#4ADE80]"></i>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if(session('error'))
                <div class="rounded-2xl bg-rose-950/80 border border-rose-500/40 p-4 text-rose-200 flex items-center gap-3 text-xs shadow-lg">
                    <i class="ti ti-alert-triangle text-lg text-rose-400"></i>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>

{{-- SWEETALERT2 DARK THEME --}}
<script>
    const Toast = Swal.mixin({
        toast: true,
        position: 'top-end',
        showConfirmButton: false,
        timer: 3000,
        timerProgressBar: true,
        background: '#12281F',
        color: '#fff',
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
    });

    @if (session('success'))
        Toast.fire({
            icon: 'success',
            title: "{{ session('success') }}"
        });
    @endif

    @if (session('error'))
        Toast.fire({
            icon: 'error',
            title: "{{ session('error') }}"
        });
    @endif

    function confirmAdminLogout() {
        Swal.fire({
            title: 'Konfirmasi Logout',
            text: 'Apakah Anda yakin ingin keluar dari akun Administrator?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#E11D48',
            cancelButtonColor: '#6B7280',
            confirmButtonText: 'Ya, Logout',
            cancelButtonText: 'Batal',
            background: '#12281F',
            color: '#fff',
            borderRadius: '1.25rem'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('formAdminLogout').submit();
            }
        });
    }
</script>

@stack('scripts')
</body>
</html>
