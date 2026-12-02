@extends('layouts.pelanggan')

@section('title', 'Bantuan')

@section('content')
<div class="max-w-4xl mx-auto px-6 py-8 space-y-6 text-[#0F2A1E]">
    
    <!-- Header Emerald -->
    <div class="bg-gradient-to-r from-[#174E37] to-[#0F2A1E] rounded-3xl p-7 lg:p-8 relative overflow-hidden shadow-xl text-white">
        <span class="inline-block px-3 py-1 rounded-full bg-[#A3E635]/20 text-[#A3E635] text-[10px] font-bold uppercase tracking-wider mb-2 border border-[#A3E635]/30">
            Layanan Pelanggan
        </span>
        <h1 class="text-2xl sm:text-3xl font-extrabold text-white tracking-tight">Pusat Bantuan & FAQ</h1>
        <p class="text-xs sm:text-sm text-emerald-100/90 mt-1">
            Panduan lengkap pemesanan tiket, paket rombongan sekolah, pembayaran online, dan E-Ticket QR Code.
        </p>
    </div>

    <!-- FAQ Cards -->
    <div class="space-y-4">
        <!-- Q1 -->
        <div class="bg-white rounded-3xl p-6 border border-emerald-950/10 shadow-sm">
            <h3 class="font-extrabold text-[#0F2A1E] text-sm flex items-center gap-2.5">
                <div class="w-7 h-7 rounded-lg bg-[#EEF6F1] text-[#174E37] flex items-center justify-center text-sm font-black border border-[#174E37]/20">?</div>
                Bagaimana cara memesan Paket Wisata / Kunjungan Sekolah?
            </h3>
            <p class="text-xs text-gray-600 mt-2.5 pl-9 leading-relaxed">
                Kunjungi menu <strong>Paket Wisata</strong>, pilih paket edukasi sekolah yang diinginkan, lengkapi formulir pengajuan (nama sekolah, tanggal kunjungan, dan perkiraan peserta), lalu kirimkan. Tim The Nice Park Rumpin akan meninjau dan menyetujui pengajuan Anda sebelum pembayaran dapat dilakukan.
            </p>
        </div>

        <!-- Q2 -->
        <div class="bg-white rounded-3xl p-6 border border-emerald-950/10 shadow-sm">
            <h3 class="font-extrabold text-[#0F2A1E] text-sm flex items-center gap-2.5">
                <div class="w-7 h-7 rounded-lg bg-[#EEF6F1] text-[#174E37] flex items-center justify-center text-sm font-black border border-[#174E37]/20">?</div>
                Kapan E-Ticket resmi ber-QR Code akan terbit?
            </h3>
            <p class="text-xs text-gray-600 mt-2.5 pl-9 leading-relaxed">
                E-Ticket ber-QR Code unik diterbitkan secara instan dan otomatis setelah pembayaran Anda diverifikasi oleh sistem. Anda dapat melihat dan mengunduhnya kapan saja melalui menu <strong>Pesanan Saya</strong>.
            </p>
        </div>

        <!-- Q3 -->
        <div class="bg-white rounded-3xl p-6 border border-emerald-950/10 shadow-sm">
            <h3 class="font-extrabold text-[#0F2A1E] text-sm flex items-center gap-2.5">
                <div class="w-7 h-7 rounded-lg bg-[#EEF6F1] text-[#174E37] flex items-center justify-center text-sm font-black border border-[#174E37]/20">?</div>
                Metode pembayaran apa saja yang didukung?
            </h3>
            <p class="text-xs text-gray-600 mt-2.5 pl-9 leading-relaxed">
                Kami mendukung pembayaran online lengkap: QRIS (GoPay, OVO, ShopeePay, Dana, LinkAja), Virtual Account Bank (BCA, Mandiri, BNI, BRI, Permata), dan Kartu Kredit/Debit.
            </p>
        </div>

        <!-- WhatsApp Bar 24 Jam -->
        <div class="bg-white rounded-3xl p-6 border border-emerald-950/10 flex flex-col sm:flex-row items-center justify-between gap-4 shadow-md">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-2xl bg-[#174E37] text-white flex items-center justify-center text-2xl shadow-sm shrink-0">
                    <i class="ti ti-brand-whatsapp"></i>
                </div>
                <div>
                    <h4 class="text-sm font-extrabold text-[#0F2A1E]">Masih Membutuhkan Bantuan Langsung?</h4>
                    <p class="text-xs text-gray-600 mt-0.5">Customer service resmi The Nice Park Rumpin siap melayani Anda 24 jam.</p>
                </div>
            </div>
            <a href="https://wa.me/62817806040" target="_blank" id="btnHubungiWa"
               class="px-6 py-2.5 rounded-full bg-[#174E37] hover:bg-[#1f6648] text-white font-extrabold text-xs transition flex items-center gap-2 shadow-sm shrink-0">
                <i class="ti ti-brand-whatsapp text-base"></i>
                <span>Hubungi via WhatsApp</span>
            </a>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const btn = document.getElementById('btnHubungiWa');
    if (btn) {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const targetUrl = this.href;
            Swal.fire({
                title: 'Hubungi Customer Service?',
                text: 'Anda akan dialihkan ke layanan obrolan resmi WhatsApp The Nice Park Rumpin (24 Jam).',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#1F7A44',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Buka WhatsApp',
                cancelButtonText: 'Batal',
                background: '#152B22',
                color: '#fff',
                reverseButtons: true,
                borderRadius: '1.25rem'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.open(targetUrl, '_blank');
                }
            });
        });
    }
});
</script>
@endsection
