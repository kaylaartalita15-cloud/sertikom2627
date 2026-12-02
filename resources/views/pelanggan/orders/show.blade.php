@extends('layouts.pelanggan')

@section('title', 'Detail Pesanan #' . $order->order_code)

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <!-- Breadcrumb -->
    <div class="flex items-center gap-2 text-xs text-slate-500">
        <a href="{{ route('pelanggan.orders') }}" class="hover:text-[#134E3A] font-semibold">Pesanan Saya</a>
        <i class="ti ti-chevron-right text-slate-400"></i>
        <span class="font-bold text-slate-800">#{{ $order->order_code }}</span>
    </div>

    <!-- Status Card -->
    <div class="bg-white rounded-3xl p-7 border border-emerald-900/5 shadow-xs flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2.5">
                <h1 class="text-xl font-black text-slate-900 font-heading">Pesanan #{{ $order->order_code }}</h1>
                @if($order->status === 'lunas')
                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800">
                        <i class="ti ti-circle-check"></i> Pembayaran Berhasil & Lunas
                    </span>
                @elseif($order->status === 'menunggu_pembayaran')
                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-amber-50 text-amber-800 border border-amber-200">
                        <i class="ti ti-clock"></i> Menunggu Pembayaran
                    </span>
                @else
                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-slate-100 text-slate-700">
                        {{ ucfirst($order->status) }}
                    </span>
                @endif
            </div>
            <p class="text-xs text-slate-400 mt-1">Dipesan pada {{ $order->created_at->translatedFormat('d F Y, H:i') }} WIB</p>
        </div>

        @if($order->status === 'lunas')
            <a href="{{ route('pelanggan.order.eticket', $order->id) }}"
               class="px-5 py-2.5 rounded-2xl bg-[#0C3527] hover:bg-[#134E3A] text-[#FBBF24] text-xs font-bold transition flex items-center gap-2 shadow-xs">
                <i class="ti ti-qrcode text-base"></i> Buka E-Ticket Resmi
            </a>
        @endif
    </div>

    <!-- Rincian Pesanan Grid -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- Rincian Tiket / Item -->
        <div class="md:col-span-2 bg-white rounded-3xl p-7 border border-emerald-900/5 shadow-xs space-y-6">
            <h2 class="text-base font-bold text-slate-900 flex items-center gap-2 font-heading">
                <i class="ti ti-ticket text-[#134E3A]"></i> Rincian Tiket Kunjungan
            </h2>

            <div class="divide-y divide-slate-100">
                @foreach($order->items as $item)
                    <div class="py-4 flex items-center justify-between gap-4">
                        <div class="flex items-center gap-4">
                            <div class="w-14 h-14 rounded-2xl bg-emerald-50 text-[#134E3A] flex items-center justify-center text-2xl shrink-0">
                                <i class="ti ti-trees"></i>
                            </div>
                            <div>
                                <h3 class="font-bold text-slate-900 text-sm font-heading">{{ $item->ticket->name }}</h3>
                                <p class="text-xs text-slate-500">{{ $item->qty }} tiket &times; Rp {{ number_format($item->price, 0, ',', '.') }}</p>
                            </div>
                        </div>
                        <span class="font-black text-slate-900 text-sm font-heading">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
                    </div>
                @endforeach
            </div>

            <!-- Detail Kunjungan -->
            <div class="p-5 rounded-2xl bg-slate-50/80 border border-slate-100 text-xs space-y-2.5">
                <div class="flex justify-between">
                    <span class="text-slate-500">Tanggal Kunjungan</span>
                    <span class="font-bold text-slate-800">{{ $order->visit_date->translatedFormat('l, d F Y') }}</span>
                </div>
                @if($order->schoolSubmission)
                    <div class="flex justify-between">
                        <span class="text-slate-500">Sekolah / Instansi</span>
                        <span class="font-bold text-slate-800">{{ $order->schoolSubmission->school_name }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-500">Penanggung Jawab (PIC)</span>
                        <span class="font-bold text-slate-800">{{ $order->schoolSubmission->pic_name }} ({{ $order->schoolSubmission->pic_phone }})</span>
                    </div>
                @endif
                <div class="flex justify-between">
                    <span class="text-slate-500">Nama Pemesan</span>
                    <span class="font-bold text-slate-800">{{ $order->user->name }} ({{ $order->user->email }})</span>
                </div>
            </div>
        </div>

        <!-- Box Pembayaran Midtrans Snap -->
        <div class="bg-white rounded-3xl p-7 border border-emerald-900/5 shadow-xs flex flex-col justify-between">
            <div>
                <h2 class="text-base font-bold text-slate-900 mb-4 flex items-center gap-2 font-heading">
                    <i class="ti ti-wallet text-[#134E3A]"></i> Pembayaran
                </h2>

                <div class="space-y-3 text-xs">
                    <div class="flex justify-between text-slate-500">
                        <span>Subtotal Tiket</span>
                        <span>Rp {{ number_format($order->subtotal ?? $order->total, 0, ',', '.') }}</span>
                    </div>
                    @if($order->discount_amount > 0)
                        <div class="flex justify-between text-emerald-600 font-semibold">
                            <span>Diskon Voucher ({{ $order->coupon_code ?? 'PROMO' }})</span>
                            <span>- Rp {{ number_format($order->discount_amount, 0, ',', '.') }}</span>
                        </div>
                    @endif
                    <div class="flex justify-between text-slate-500">
                        <span>Biaya Transaksi Gateway</span>
                        <span class="text-emerald-700 font-bold">GRATIS (Rp 0)</span>
                    </div>
                    <div class="pt-3 border-t border-slate-100 flex justify-between items-baseline">
                        <span class="text-sm font-bold text-slate-900">Total Tagihan</span>
                        <span class="text-xl font-black text-[#134E3A] font-heading">Rp {{ number_format($order->total, 0, ',', '.') }}</span>
                    </div>
                </div>

                @if($order->status === 'lunas')
                    <div class="mt-6 p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-center">
                        <i class="ti ti-circle-check text-3xl text-emerald-600"></i>
                        <p class="text-xs font-bold text-emerald-900 mt-2">Pembayaran Berhasil Diverifikasi</p>
                        <p class="text-[11px] text-emerald-700 mt-1">Metode: {{ $order->payment->payment_type ?? 'Midtrans' }}</p>
                    </div>
                @else
                    <div class="mt-6 p-4 rounded-2xl bg-emerald-50/70 border border-emerald-200/60">
                        <p class="text-[11px] text-emerald-900 leading-relaxed font-medium">
                            <i class="ti ti-shield-lock text-base align-middle text-emerald-700 mr-1"></i>
                            Pembayaran resmi diamankan oleh <strong>Midtrans Payment Gateway</strong> (QRIS, GoPay, VA BCA/Mandiri/BNI/BRI, Kartu Kredit).
                        </p>
                    </div>
                @endif
            </div>

            <div class="mt-8">
                @if($order->status === 'menunggu_pembayaran')
                    @if($snapToken)
                        <button type="button" id="pay-button"
                                class="w-full py-3.5 rounded-2xl bg-[#0C3527] hover:bg-[#134E3A] text-[#FBBF24] font-black text-sm transition shadow-md flex items-center justify-center gap-2">
                            <i class="ti ti-credit-card"></i> Bayar Sekarang
                        </button>
                    @else
                        <div class="p-3 bg-rose-50 text-rose-700 text-xs rounded-2xl text-center">
                            Token pembayaran sedang disiapkan. Silakan muat ulang halaman.
                        </div>
                    @endif
                @elseif($order->status === 'lunas')
                    <a href="{{ route('pelanggan.order.eticket', $order->id) }}"
                       class="w-full py-3.5 rounded-2xl bg-[#0C3527] hover:bg-[#134E3A] text-[#FBBF24] font-black text-sm transition shadow-md flex items-center justify-center gap-2 text-center">
                        <i class="ti ti-ticket"></i> Tampilkan E-Ticket Resmi
                    </a>
                @endif
            </div>
        </div>
    </div>
</div>

@push('scripts')
@if($snapToken && $order->status === 'menunggu_pembayaran')
<script type="text/javascript">
    document.getElementById('pay-button').onclick = function () {
        window.snap.pay('{{ $snapToken }}', {
            onSuccess: function (result) {
                Swal.fire({
                    title: 'Memverifikasi Pembayaran...',
                    text: 'Mohon tunggu sebentar, sedang menerbitkan E-Ticket Anda.',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });

                fetch('{{ route('pelanggan.order.payment-success', $order->id) }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({
                        transaction_id: result.transaction_id,
                        payment_type: result.payment_type
                    })
                }).then(() => {
                    Swal.fire({
                        icon: 'success',
                        title: 'Pembayaran Berhasil!',
                        text: 'E-Ticket resmi Anda telah terbit dan tercatat di sistem.',
                        confirmButtonColor: '#2D4739',
                        confirmButtonText: 'Lihat E-Ticket'
                    }).then(() => {
                        window.location.href = '{{ route('pelanggan.order.eticket', $order->id) }}';
                    });
                });
            },
            onPending: function (result) {
                Swal.fire({
                    icon: 'info',
                    title: 'Menunggu Pembayaran',
                    text: 'Silakan selesaikan pembayaran sesuai petunjuk yang diberikan oleh Midtrans.',
                    confirmButtonColor: '#0C3527',
                }).then(() => {
                    location.reload();
                });
            },
            onError: function (result) {
                Swal.fire({
                    icon: 'error',
                    title: 'Pembayaran Gagal',
                    text: 'Terjadi kesalahan saat memproses transaksi.',
                    confirmButtonColor: '#0C3527',
                });
            },
            onClose: function () {
                console.log('Customer closed the popup without finishing the payment');
            }
        });
    };
</script>
@endif
@endpush
@endsection
