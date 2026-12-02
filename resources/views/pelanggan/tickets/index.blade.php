@extends('layouts.pelanggan')

@section('title', 'Katalog Tiket Wisata - The Nice Park Rumpin')

@section('content')
<div class="space-y-6 max-w-7xl mx-auto px-6 lg:px-14 pb-12">
    <!-- Header Section -->
    <div class="rounded-3xl p-7 sm:p-8 bg-gradient-to-r from-[#174E37] to-[#12281F] text-white relative overflow-hidden shadow-xl border border-white/10">
        <div class="relative z-10 max-w-2xl">
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-bold bg-[#A3E635]/20 text-[#A3E635] border border-[#A3E635]/30 mb-3">
                <i class="ti ti-ticket"></i> E-Ticket Resmi Wisata
            </span>
            <h1 class="text-2xl md:text-3xl font-black text-white leading-tight">
                {{ $searchTicketId ? ($tickets->first()->name ?? 'Pesan Tiket Wisata') : 'Pesan Tiket Wisata & Nikmati Liburan' }}
            </h1>
            <p class="text-xs md:text-sm text-gray-300 mt-2">
                @if($searchVisitDate)
                    Menampilkan tiket yang tersedia untuk kunjungan pada <strong class="text-[#A3E635]">{{ $formattedSearchDate }}</strong> ({{ $searchGuests }} Pengunjung).
                @else
                    Pilih kategori tiket yang sesuai untuk keluarga, teman, atau rombongan Anda. E-ticket langsung terbit secara instan!
                @endif
            </p>
        </div>
        <div class="absolute -right-10 -bottom-10 opacity-15 pointer-events-none">
            <i class="ti ti-ticket text-[180px] text-white"></i>
        </div>
    </div>

    <!-- Filter Kategori & Jadwal Kunjungan Interaktif (Light Mode) -->
    <div class="bg-white rounded-3xl p-4 sm:p-5 border border-emerald-950/10 shadow-md flex flex-col lg:flex-row lg:items-center justify-between gap-4">
        <!-- Quick Filter Pills -->
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('pelanggan.tickets', array_filter(['visit_date' => $searchVisitDate, 'guests' => request('guests')])) }}"
               class="px-3.5 py-2 rounded-full text-xs font-bold transition border
                      {{ !$searchTicketId ? 'bg-[#174E37] text-white border-[#174E37] shadow-sm' : 'bg-[#EEF4F0] text-[#174E37] border-emerald-950/10 hover:bg-emerald-100' }}">
                Semua Tiket
            </a>
            @foreach($allUmumTickets as $filterTicket)
                <a href="{{ route('pelanggan.tickets', array_filter(['ticket_id' => $filterTicket->id, 'visit_date' => $searchVisitDate, 'guests' => request('guests')])) }}"
                   class="px-3.5 py-2 rounded-full text-xs font-bold transition border
                          {{ (int)$searchTicketId === $filterTicket->id ? 'bg-[#174E37] text-white border-[#174E37] shadow-sm' : 'bg-[#EEF4F0] text-[#174E37] border-emerald-950/10 hover:bg-emerald-100' }}">
                    {{ $filterTicket->name }}
                </a>
            @endforeach
        </div>

        <!-- Inline Date & Guest Adjuster -->
        <form method="GET" action="{{ route('pelanggan.tickets') }}" class="flex flex-wrap sm:flex-nowrap items-center gap-2">
            @if($searchTicketId)
                <input type="hidden" name="ticket_id" value="{{ $searchTicketId }}">
            @endif

            <div onclick="openFilterDatePicker()" class="flex items-center gap-2 px-3.5 py-2 rounded-2xl bg-[#F4F8F5] hover:bg-[#EEF6F1] border border-emerald-950/10 cursor-pointer transition">
                <i class="ti ti-calendar text-sm text-[#174E37]"></i>
                <input type="date" name="visit_date" id="filterVisitDate" value="{{ $searchVisitDate ?? date('Y-m-d') }}" min="{{ date('Y-m-d') }}"
                       class="clean-date-input bg-transparent text-xs font-bold text-[#0F2A1E] focus:outline-none cursor-pointer [color-scheme:light]">
            </div>

            <div class="flex items-center gap-1.5 px-3 py-2 rounded-2xl bg-[#F4F8F5] border border-emerald-950/10">
                <i class="ti ti-users text-sm text-[#174E37]"></i>
                <input type="number" name="guests" value="{{ $searchGuests }}" min="1" max="50"
                       class="w-12 bg-transparent text-xs font-bold text-[#0F2A1E] focus:outline-none text-center">
                <span class="text-[11px] text-gray-500 font-semibold">Org</span>
            </div>

            <button type="submit" class="px-4 py-2 rounded-2xl bg-[#174E37] hover:bg-[#1f6648] text-white text-xs font-extrabold transition flex items-center gap-1.5 shadow-sm">
                <i class="ti ti-search text-xs"></i>
                <span>Cek Jadwal</span>
            </button>
        </form>
    </div>

    @if($searchVisitDate)
        <!-- Status Ketersediaan Tanggal Kunjungan -->
        <div class="rounded-2xl px-5 py-3.5 bg-[#EEF6F1] border border-[#174E37]/20 flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-xs">
            <div class="flex items-center gap-2.5">
                <span class="w-2.5 h-2.5 rounded-full bg-[#174E37] animate-pulse shrink-0"></span>
                <span class="text-[#0F2A1E]">
                    Jadwal <strong>{{ $formattedSearchDate }}</strong> tersedia untuk pemesanan (<strong class="text-[#174E37]">Sisa Kuota: {{ $remainingQuota }} / 500 pengunjung</strong>).
                </span>
            </div>
            @if($searchTicketId)
                <a href="{{ route('pelanggan.tickets', ['visit_date' => $searchVisitDate, 'guests' => $searchGuests]) }}"
                   class="text-[#174E37] hover:underline font-bold shrink-0">
                    Lihat Semua Tiket &rarr;
                </a>
            @endif
        </div>
    @endif

    @if($activeCoupons->isNotEmpty())
        <!-- Daftar Voucher Promo Aktif (Langsung Terhubung dari Admin -> Aturan Diskon) -->
        <div class="bg-[#E5E8D5]/75 rounded-3xl p-4 sm:p-5 border border-[#2D4739]/15 shadow-sm">
            <div class="flex items-center justify-between mb-3">
                <div class="flex items-center gap-2">
                    <span class="w-7 h-7 rounded-xl bg-[#2D4739] text-[#A3E635] flex items-center justify-center text-sm">
                        <i class="ti ti-discount-2"></i>
                    </span>
                    <div>
                        <h2 class="text-xs sm:text-sm font-black text-[#2D4739]">Voucher Promo Tersedia</h2>
                        <p class="text-[10px] text-[#2D4739]/75">Klik salin atau langsung pilih di form pemesanan untuk potongan harga instan.</p>
                    </div>
                </div>
            </div>
            <div class="flex flex-wrap gap-2.5">
                @foreach($activeCoupons as $coupon)
                    <div class="flex items-center gap-3 px-3.5 py-2 rounded-2xl bg-[#FAF7EE] border border-[#2D4739]/15 shadow-xs">
                        <div>
                            <div class="flex items-center gap-1.5">
                                <span class="font-mono text-xs font-black text-[#2D4739]">{{ $coupon->code }}</span>
                                <span class="px-2 py-0.5 rounded-full bg-[#A3E635] text-[#081F13] text-[10px] font-black">
                                    Hemat {{ $coupon->type === 'percentage' ? (int)$coupon->amount . '%' : 'Rp ' . number_format($coupon->amount, 0, ',', '.') }}
                                </span>
                            </div>
                            <p class="text-[10px] text-gray-500 mt-0.5">
                                {{ $coupon->min_purchase > 0 ? 'Min. belanja Rp ' . number_format($coupon->min_purchase, 0, ',', '.') : 'Tanpa minimal belanja' }}
                                @if($coupon->end_date)
                                    &bull; s/d {{ \Carbon\Carbon::parse($coupon->end_date)->format('d M Y') }}
                                @endif
                            </p>
                        </div>
                        <button type="button" onclick="copyVoucherCode('{{ $coupon->code }}')"
                                class="px-3 py-1.5 rounded-full bg-[#2D4739] hover:bg-[#1f3328] text-white text-[10px] font-bold transition shrink-0">
                            Salin
                        </button>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <!-- Ticket Cards Grid -->
    <div class="{{ $tickets->count() === 1 ? 'max-w-lg mx-auto' : 'grid grid-cols-1 md:grid-cols-3 gap-6' }}">
        @foreach($tickets as $ticket)
            <div class="bg-white rounded-3xl overflow-hidden border border-emerald-950/10 shadow-md hover:shadow-xl flex flex-col justify-between hover:border-[#174E37]/40 transition-all duration-300 group hover:-translate-y-1">
                <div>
                    <!-- Foto Cover Tiket HD Murni -->
                    <div class="h-44 w-full relative overflow-hidden bg-[#EEF4F0]">
                        <img src="{{ asset($ticket->image ?? 'images/pure_pkg_reguler.jpg') }}" alt="{{ $ticket->name }}"
                             class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/50 via-transparent to-transparent"></div>

                        <div class="absolute top-3.5 left-3.5 right-3.5 flex items-center justify-between">
                            <span class="px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-wider bg-white/90 text-[#174E37] backdrop-blur-md shadow-sm">
                                {{ $ticket->type === 'sekolah' ? 'Paket Edukasi' : 'Tiket Masuk' }}
                            </span>
                            <div class="px-2.5 py-1 rounded-full bg-white/90 backdrop-blur-md text-[#E5A93C] flex items-center gap-1 text-[11px] font-bold shadow-sm">
                                <i class="ti ti-star-filled"></i> <span class="text-[#0F2A1E]">4.9</span>
                            </div>
                        </div>
                    </div>

                    <div class="p-6 pt-4">
                        <h3 class="text-base font-black text-[#0F2A1E] group-hover:text-[#174E37] transition">{{ $ticket->name }}</h3>
                        <p class="text-xs text-gray-600 mt-2 leading-relaxed">{{ $ticket->description ?? 'Akses wahana seru, mini zoo, pemandangan asri, dan fasilitas lengkap The Nice Park Rumpin.' }}</p>

                        @if($searchVisitDate)
                            <div class="mt-4 px-3.5 py-2.5 rounded-2xl bg-[#EEF6F1] border border-[#174E37]/20 flex items-center justify-between text-[11px]">
                                <div class="flex items-center gap-1.5 text-[#174E37] font-bold">
                                    <i class="ti ti-calendar-check"></i>
                                    <span>{{ \Carbon\Carbon::parse($searchVisitDate)->locale('id')->translatedFormat('d M Y') }}</span>
                                </div>
                                <span class="font-black text-[#0F2A1E]">
                                    {{ $searchGuests }} Org &bull; Rp {{ number_format($ticket->price * $searchGuests, 0, ',', '.') }}
                                </span>
                            </div>
                        @endif

                        <div class="mt-5 pt-4 border-t border-gray-100 space-y-2 text-xs text-gray-600">
                            <div class="flex items-center gap-2">
                                <i class="ti ti-check text-[#174E37] font-bold"></i>
                                <span>Akses Seluruh Area Mini Zoo</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <i class="ti ti-check text-[#174E37] font-bold"></i>
                                <span>Spot Foto Danau &amp; Gazebo</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <i class="ti ti-check text-[#174E37] font-bold"></i>
                                <span>Asuransi &amp; Fasilitas Lengkap</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="p-6 pt-0">
                    <div class="pt-4 border-t border-gray-100 flex items-baseline justify-between mb-4">
                        <span class="text-xs text-gray-500">Harga per orang</span>
                        <div class="text-right">
                            <span class="text-xl font-black text-[#174E37]">Rp {{ number_format($ticket->price, 0, ',', '.') }}</span>
                        </div>
                    </div>

                    <button type="button" onclick="openOrderModal({{ $ticket->id }}, '{{ addslashes($ticket->name) }}', {{ $ticket->price }})"
                            class="w-full py-3.5 rounded-2xl bg-[#174E37] hover:bg-[#1f6648] text-white text-xs font-black transition shadow-md flex items-center justify-center gap-2">
                        <i class="ti ti-shopping-cart-plus text-base"></i>
                        <span>
                            {{ $searchVisitDate ? 'Pesan untuk ' . \Carbon\Carbon::parse($searchVisitDate)->locale('id')->translatedFormat('d M Y') : 'Pesan Tiket Sekarang' }}
                        </span>
                    </button>
                </div>
            </div>
        @endforeach
    </div>
</div>

<!-- Modal Pemesanan dengan Kode Voucher -->
<div id="orderModal" class="fixed inset-0 z-50 hidden bg-black/80 backdrop-blur-xs flex items-center justify-center p-4">
    <div class="bg-[#12281F] text-white rounded-3xl max-w-md w-full p-6 shadow-2xl relative border border-white/15 animate-in fade-in zoom-in-95 duration-200 max-h-[90vh] overflow-y-auto">
        <button type="button" onclick="closeOrderModal()" class="absolute top-5 right-5 text-gray-400 hover:text-white transition">
            <i class="ti ti-x text-2xl"></i>
        </button>

        <h3 class="text-lg font-extrabold text-white" id="modalTicketTitle">Pesan Tiket Wisata</h3>
        <p class="text-xs text-gray-400 mt-1">Lengkapi rincian tanggal, jumlah pengunjung & voucher diskon:</p>

        <form method="POST" action="{{ route('pelanggan.tickets.order') }}" id="formOrderTicket" class="mt-5 space-y-4">
            @csrf
            <input type="hidden" name="ticket_id" id="modalTicketId">

            <div>
                <label class="block text-xs font-bold text-gray-300 mb-1">Tanggal Kunjungan</label>
                <div onclick="openModalDatePicker()" class="flex items-center gap-2.5 px-4 py-2.5 rounded-xl bg-white/5 border border-white/15 cursor-pointer">
                    <i class="ti ti-calendar text-sm text-[#4ADE80]"></i>
                    <input type="date" name="visit_date" id="modalVisitDate" required min="{{ date('Y-m-d') }}"
                           value="{{ $searchVisitDate ?? date('Y-m-d') }}"
                           class="clean-date-input w-full bg-transparent text-xs text-white font-semibold focus:outline-none cursor-pointer [color-scheme:dark]">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-300 mb-1">Jumlah Pengunjung (Orang)</label>
                <input type="number" name="qty" id="modalQuantity" required min="1" max="50" value="{{ $searchGuests }}" oninput="updateCalculation()"
                       class="w-full px-4 py-2.5 rounded-xl bg-white/5 border border-white/15 text-xs text-white font-semibold focus:outline-none focus:ring-2 focus:ring-[#4ADE80]">
            </div>

            <!-- Kode Voucher / Diskon -->
            <div>
                <label class="block text-xs font-bold text-gray-300 mb-1 flex items-center justify-between">
                    <span>Punya Kode Voucher / Diskon?</span>
                    <span class="text-[10px] text-[#4ADE80] font-normal">Hemat lebih banyak!</span>
                </label>
                <div class="flex gap-2">
                    <input type="text" name="coupon_code" id="modalCouponCode" placeholder="Masukkan kode promo..." 
                           class="flex-1 uppercase px-4 py-2.5 rounded-xl bg-white/5 border border-white/15 text-xs text-white font-mono font-bold focus:outline-none focus:ring-2 focus:ring-[#4ADE80]">
                    <button type="button" onclick="applyCoupon()" id="btnApplyCoupon"
                            class="px-4 py-2.5 bg-[#174E37] hover:bg-[#1f6648] text-white text-xs font-bold rounded-xl transition flex items-center gap-1 shrink-0">
                        <i class="ti ti-tag"></i> Terapkan
                    </button>
                </div>
                <p id="couponMsg" class="text-[11px] mt-1.5 hidden"></p>

                @if($activeCoupons->isNotEmpty())
                    <div class="mt-2.5 flex flex-wrap items-center gap-1.5">
                        <span class="text-[10px] text-gray-400 mr-1">Voucher aktif:</span>
                        @foreach($activeCoupons as $coupon)
                            <button type="button" onclick="useCoupon('{{ $coupon->code }}')"
                                    class="px-2.5 py-1 rounded-full bg-[#174E37] hover:bg-[#1f6648] text-[#A3E635] border border-[#4ADE80]/30 text-[10px] font-bold transition flex items-center gap-1">
                                <i class="ti ti-ticket text-xs"></i>
                                <span>{{ $coupon->code }}</span>
                                <span class="text-white/80">({{ $coupon->type === 'percentage' ? (int)$coupon->amount . '%' : 'Rp ' . number_format($coupon->amount / 1000, 0) . 'rb' }})</span>
                            </button>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- Rincian Biaya -->
            <div class="p-4 rounded-2xl bg-white/5 border border-white/10 space-y-2">
                <div class="flex items-center justify-between text-xs text-gray-300">
                    <span>Subtotal (<span id="txtQty">2</span> Orang):</span>
                    <span id="txtSubtotal" class="font-bold">Rp 0</span>
                </div>
                <div id="rowDiscount" class="hidden flex items-center justify-between text-xs text-[#4ADE80]">
                    <span>Potongan Voucher:</span>
                    <span id="txtDiscount" class="font-bold">- Rp 0</span>
                </div>
                <div class="pt-2 border-t border-white/10 flex items-center justify-between">
                    <span class="text-xs text-gray-300 font-bold">Total Pembayaran:</span>
                    <p class="text-base font-black text-[#E5A93C]" id="txtTotal">Rp 0</p>
                </div>
            </div>

            <button type="submit"
                    class="w-full py-3.5 rounded-xl bg-[#174E37] hover:bg-[#1f6648] text-white text-xs font-extrabold transition shadow-md flex items-center justify-center gap-2">
                <i class="ti ti-credit-card text-base"></i>
                <span>Lanjut ke Pembayaran</span>
            </button>
        </form>
    </div>
</div>

<script>
const isLoggedIn = {{ Auth::check() ? 'true' : 'false' }};
const loginBaseUrl = "{{ route('login') }}";
const registerBaseUrl = "{{ route('register') }}";
const ticketsList = @json($tickets->map(fn($t) => ['id' => $t->id, 'name' => $t->name, 'price' => $t->price])->values());

let currentPrice = 0;
let currentTicketName = '';
let currentDiscount = 0;

function openDatePickerById(id) {
    const input = document.getElementById(id);
    if (!input) return;
    if (typeof input.showPicker === 'function') {
        try {
            input.showPicker();
            return;
        } catch (err) {}
    }
    input.focus();
}

function openFilterDatePicker() {
    openDatePickerById('filterVisitDate');
}

function openModalDatePicker() {
    openDatePickerById('modalVisitDate');
}

function copyVoucherCode(code) {
    navigator.clipboard?.writeText(code);
    Swal.fire({
        toast: true,
        position: 'top-end',
        icon: 'success',
        title: 'Kode ' + code + ' disalin!',
        text: 'Klik Pesan Tiket lalu tempel atau klik voucher di modal.',
        showConfirmButton: false,
        timer: 2200,
        background: '#FAF7EE',
        color: '#2D4739'
    });
}

function useCoupon(code) {
    document.getElementById('modalCouponCode').value = code;
    applyCoupon();
}

function promptLoginForOrder(ticketId) {
    const returnUrl = new URL("{{ route('pelanggan.tickets') }}");
    returnUrl.searchParams.set('open_ticket', ticketId);
    @if($searchTicketId)
        returnUrl.searchParams.set('ticket_id', "{{ $searchTicketId }}");
    @endif
    const visitDate = document.getElementById('modalVisitDate')?.value;
    const qty = document.getElementById('modalQuantity')?.value;
    if (visitDate) returnUrl.searchParams.set('visit_date', visitDate);
    if (qty) returnUrl.searchParams.set('guests', qty);

    const encodedRedirect = encodeURIComponent(returnUrl.toString());

    Swal.fire({
        icon: 'info',
        title: 'Login untuk Memesan Tiket',
        text: 'Silakan masuk ke akun Anda atau daftar terlebih dahulu untuk melanjutkan pemesanan dan mendapatkan E-Ticket.',
        showDenyButton: true,
        showCancelButton: true,
        confirmButtonColor: '#174E37',
        denyButtonColor: '#E5A93C',
        cancelButtonColor: '#4b5563',
        confirmButtonText: 'Masuk / Login',
        denyButtonText: 'Daftar Akun',
        cancelButtonText: 'Batal',
        background: '#152B22',
        color: '#fff',
        borderRadius: '1.25rem'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = `${loginBaseUrl}?redirect=${encodedRedirect}`;
        } else if (result.isDenied) {
            window.location.href = `${registerBaseUrl}?redirect=${encodedRedirect}`;
        }
    });
}

function openOrderModal(id, name, price) {
    if (!isLoggedIn) {
        promptLoginForOrder(id);
        return;
    }

    document.getElementById('modalTicketId').value = id;
    document.getElementById('modalTicketTitle').innerText = name;
    currentTicketName = name;
    currentPrice = price;
    currentDiscount = 0;
    document.getElementById('modalCouponCode').value = '';
    document.getElementById('rowDiscount').classList.add('hidden');
    document.getElementById('couponMsg').classList.add('hidden');
    
    updateCalculation();
    document.getElementById('orderModal').classList.remove('hidden');
}

function closeOrderModal() {
    document.getElementById('orderModal').classList.add('hidden');
}

function updateCalculation() {
    const qty = parseInt(document.getElementById('modalQuantity').value) || 1;
    const subtotal = qty * currentPrice;
    const total = Math.max(0, subtotal - currentDiscount);

    document.getElementById('txtQty').innerText = qty;
    document.getElementById('txtSubtotal').innerText = 'Rp ' + subtotal.toLocaleString('id-ID');
    document.getElementById('txtTotal').innerText = 'Rp ' + total.toLocaleString('id-ID');
}

function applyCoupon() {
    const code = document.getElementById('modalCouponCode').value.trim();
    const qty = parseInt(document.getElementById('modalQuantity').value) || 1;
    const subtotal = qty * currentPrice;
    const msgEl = document.getElementById('couponMsg');

    if (!code) {
        msgEl.className = 'text-[11px] mt-1.5 text-rose-400 block';
        msgEl.innerText = 'Silakan ketikkan kode voucher terlebih dahulu.';
        return;
    }

    const btn = document.getElementById('btnApplyCoupon');
    btn.disabled = true;
    btn.innerHTML = '<i class="ti ti-loader animate-spin"></i> Cek...';

    fetch("{{ route('pelanggan.check-coupon') }}", {
        method: "POST",
        headers: {
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": "{{ csrf_token() }}"
        },
        body: JSON.stringify({ code: code, subtotal: subtotal })
    })
    .then(res => res.json())
    .then(data => {
        btn.disabled = false;
        btn.innerHTML = '<i class="ti ti-tag"></i> Terapkan';

        if (data.valid) {
            currentDiscount = data.discount;
            document.getElementById('rowDiscount').classList.remove('hidden');
            document.getElementById('txtDiscount').innerText = '- ' + data.formatted_discount;
            
            msgEl.className = 'text-[11px] mt-1.5 text-[#4ADE80] font-semibold block';
            msgEl.innerText = data.message;
            updateCalculation();

            Swal.fire({
                icon: 'success',
                title: 'Voucher Berhasil Dipakai!',
                text: data.message,
                confirmButtonColor: '#174E37',
                background: '#152B22',
                color: '#fff',
                borderRadius: '1.25rem',
                timer: 2000
            });
        } else {
            currentDiscount = 0;
            document.getElementById('rowDiscount').classList.add('hidden');
            msgEl.className = 'text-[11px] mt-1.5 text-rose-400 block';
            msgEl.innerText = data.message;
            updateCalculation();

            Swal.fire({
                icon: 'error',
                title: 'Voucher Tidak Valid',
                text: data.message,
                confirmButtonColor: '#174E37',
                background: '#152B22',
                color: '#fff',
                borderRadius: '1.25rem'
            });
        }
    })
    .catch(err => {
        btn.disabled = false;
        btn.innerHTML = '<i class="ti ti-tag"></i> Terapkan';
        msgEl.className = 'text-[11px] mt-1.5 text-rose-400 block';
        msgEl.innerText = 'Gagal memeriksa voucher. Coba lagi.';
    });
}

document.addEventListener('DOMContentLoaded', function() {
    const urlParams = new URLSearchParams(window.location.search);
    const openTicketId = parseInt(urlParams.get('open_ticket'));
    if (isLoggedIn && openTicketId) {
        const found = ticketsList.find(t => t.id === openTicketId);
        if (found) {
            openOrderModal(found.id, found.name, found.price);
        }
    }

    const form = document.getElementById('formOrderTicket');
    if (form) {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            const date = document.getElementById('modalVisitDate').value;
            const qty = document.getElementById('modalQuantity').value;
            const subtotal = qty * currentPrice;
            const finalTotal = Math.max(0, subtotal - currentDiscount);

            if (!date) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Pilih Tanggal Kunjungan',
                    text: 'Silakan tentukan tanggal rencana kedatangan Anda di The Nice Park Rumpin.',
                    confirmButtonColor: '#174E37',
                    background: '#152B22',
                    color: '#fff',
                    borderRadius: '1.25rem'
                });
                return;
            }

            Swal.fire({
                title: 'Konfirmasi Pesanan Tiket',
                html: `<div style="text-align: left; font-size: 13px; line-height: 1.6; background: #0A1712; padding: 12px 16px; border-radius: 12px; margin-top: 8px; color: #fff;">
                    <p><strong>Tiket:</strong> ${currentTicketName}</p>
                    <p><strong>Jumlah:</strong> ${qty} Orang</p>
                    <p><strong>Tanggal:</strong> ${date}</p>
                    ${currentDiscount > 0 ? `<p style="color: #4ADE80;"><strong>Diskon Voucher:</strong> - Rp ${currentDiscount.toLocaleString('id-ID')}</p>` : ''}
                    <hr style="margin: 8px 0; border: none; border-top: 1px dashed rgba(255,255,255,0.2);">
                    <p style="font-size: 14px; font-weight: bold; color: #E5A93C;"><strong>Total Tagihan:</strong> Rp ${finalTotal.toLocaleString('id-ID')}</p>
                </div>`,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#174E37',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Ya, Buat Pesanan',
                cancelButtonText: 'Cek Lagi',
                background: '#152B22',
                color: '#fff',
                reverseButtons: true,
                borderRadius: '1.25rem'
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire({
                        title: 'Memproses Pesanan...',
                        text: 'Mohon tunggu sebentar...',
                        allowOutsideClick: false,
                        background: '#152B22',
                        color: '#fff',
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });
                    form.submit();
                }
            });
        });
    }
});
</script>
@endsection
