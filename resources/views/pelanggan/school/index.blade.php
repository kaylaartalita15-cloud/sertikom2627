@extends('layouts.pelanggan')

@section('title', 'Paket Wisata')

@section('content')
<div class="max-w-7xl mx-auto px-6 lg:px-14 py-8 space-y-8 text-[#2D4739]">
    
    <!-- Hero Header Botanical Emerald -->
    <div class="bg-gradient-to-r from-[#2D4739] to-[#1D3127] rounded-3xl p-7 lg:p-8 relative overflow-hidden shadow-xl flex flex-col md:flex-row md:items-center justify-between gap-4 text-white">
        <div class="relative z-10 max-w-xl">
            <span class="inline-block px-3 py-1 rounded-full bg-[#A3E635]/20 text-[#A3E635] text-[10px] font-bold uppercase tracking-wider mb-2 border border-[#A3E635]/30">
                Wisata Edukasi & Rekreasi Rombongan
            </span>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-white tracking-tight">Paket Wisata & Sekolah</h1>
            <p class="text-xs sm:text-sm text-emerald-100/90 mt-1">
                Jelajahi pilihan paket rekreasi edukatif untuk rombongan sekolah dan keluarga besar dengan fasilitas lengkap.
            </p>
        </div>
        <a href="#formPengajuan"
           class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-[#E5A93C] hover:bg-[#d69b30] text-emerald-950 font-bold text-xs shadow-md transition shrink-0">
            <i class="ti ti-file-pencil text-sm"></i>
            <span>Ajukan Kunjungan Rombongan</span>
        </a>
    </div>

    <!-- Pilihan Paket Edukasi Cards -->
    <div class="bg-[#E5E8D5]/70 rounded-[2rem] p-6 sm:p-8 border border-[#2D4739]/10">
        <div class="flex items-center justify-between mb-5">
            <div class="flex items-center gap-2">
                <span class="text-[#D97706] text-base">✦</span>
                <h2 class="text-base font-extrabold text-[#2D4739]">Pilihan Paket Wisata Tersedia</h2>
            </div>
            <span class="text-xs text-[#2D4739]/70 font-semibold">Harga resmi terverifikasi</span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @foreach($packages as $pkg)
                <div class="bg-[#FAF7EE] rounded-3xl p-6 border border-[#2D4739]/10 shadow-md hover:border-[#2D4739]/30 transition flex flex-col sm:flex-row gap-5 justify-between">
                    <div class="w-full sm:w-44 h-40 rounded-2xl bg-cover bg-center shrink-0 border border-[#2D4739]/10 shadow-sm overflow-hidden"
                         style="background-image: url('{{ $pkg->image ? asset($pkg->image) : asset('images/pure_pkg_sekolah.jpg') }}');"></div>
                    <div class="flex-1 flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between gap-2">
                                <h3 class="font-extrabold text-[#2D4739] text-base">{{ $pkg->name }}</h3>
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-amber-100 text-amber-800 border border-amber-300 shrink-0">
                                    Min. {{ $pkg->min_participants ?? 30 }} Peserta
                                </span>
                            </div>
                            <p class="text-xs text-gray-600 mt-2 leading-relaxed">{{ $pkg->description }}</p>
                            @if($pkg->terms)
                                <p class="text-[11px] text-[#2D4739] font-semibold mt-2 flex items-center gap-1">
                                    <i class="ti ti-info-circle text-xs text-[#D97706]"></i>
                                    <span>{{ $pkg->terms }}</span>
                                </p>
                            @endif
                        </div>
                        <div class="mt-4 pt-3 border-t border-[#2D4739]/10 flex items-center justify-between">
                            <div>
                                <span class="text-[10px] text-gray-500 font-semibold uppercase block">Tarif Paket</span>
                                <span class="text-base font-black text-[#D97706]">
                                    Rp {{ number_format($pkg->price, 0, ',', '.') }} <span class="text-xs font-normal text-gray-500">/ orang</span>
                                </span>
                            </div>
                            <button type="button" onclick="selectPackage({{ $pkg->id }})"
                                    class="px-4 py-2 rounded-full bg-[#2D4739] hover:bg-[#1f3328] text-white font-bold text-xs transition shadow-sm">
                                Pilih Paket Ini
                            </button>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Form Pengajuan Kunjungan Sekolah & Rombongan -->
    <div id="formPengajuan" class="bg-[#FAF7EE] rounded-3xl p-8 border border-[#2D4739]/10 shadow-md">
        <div class="flex items-center gap-3.5 mb-6 border-b border-[#2D4739]/10 pb-4">
            <div class="w-10 h-10 rounded-2xl bg-[#E5E8D5] text-[#2D4739] flex items-center justify-center text-xl border border-[#2D4739]/15">
                <i class="ti ti-file-pencil"></i>
            </div>
            <div>
                <h3 class="text-base font-extrabold text-[#2D4739]">Formulir Pengajuan Kunjungan Sekolah</h3>
                <p class="text-xs text-gray-600">Petugas The Nice Park Rumpin akan meninjau dan menyetujui jadwal sebelum pembayaran dilakukan.</p>
            </div>
        </div>

        <form action="{{ route('pelanggan.school.submit') }}" method="POST" id="formSchoolSubmission" class="grid grid-cols-1 md:grid-cols-2 gap-5">
            @csrf

            <div class="md:col-span-2">
                <label class="block text-xs font-bold text-[#2D4739] mb-1.5">Pilih Paket Wisata Sekolah *</label>
                <select name="ticket_id" id="packageSelect" required onchange="updateMinParticipants()"
                        class="w-full px-4 py-2.5 rounded-xl bg-white border border-[#2D4739]/20 text-xs text-[#2D4739] font-semibold focus:outline-none focus:ring-2 focus:ring-[#2D4739]">
                    <option value="">-- Pilih Paket Edukasi --</option>
                    @foreach($packages as $pkg)
                        <option value="{{ $pkg->id }}" data-min="{{ $pkg->min_participants ?? 30 }}">{{ $pkg->name }} - Rp {{ number_format($pkg->price, 0, ',', '.') }} / orang (Min. {{ $pkg->min_participants ?? 30 }} Peserta)</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-bold text-[#2D4739] mb-1.5">Nama Sekolah / Instansi *</label>
                <input type="text" name="school_name" required placeholder="Contoh: SMPN 1 Bogor"
                       class="w-full px-4 py-2.5 rounded-xl bg-white border border-[#2D4739]/20 text-xs text-[#2D4739] font-semibold focus:outline-none focus:ring-2 focus:ring-[#2D4739]">
            </div>

            <div>
                <label class="block text-xs font-bold text-[#2D4739] mb-1.5">Nama Guru Pendamping / PIC *</label>
                <input type="text" name="pic_name" required value="{{ Auth::check() ? Auth::user()->name : old('pic_name') }}" placeholder="Nama lengkap penanggung jawab"
                       class="w-full px-4 py-2.5 rounded-xl bg-white border border-[#2D4739]/20 text-xs text-[#2D4739] font-semibold focus:outline-none focus:ring-2 focus:ring-[#2D4739]">
            </div>

            <div>
                <label class="block text-xs font-bold text-[#2D4739] mb-1.5">Nomor WhatsApp Aktif *</label>
                <input type="text" name="pic_phone" required value="{{ old('pic_phone') }}" placeholder="08xxxxxxxxxx"
                       class="w-full px-4 py-2.5 rounded-xl bg-white border border-[#2D4739]/20 text-xs text-[#2D4739] font-semibold focus:outline-none focus:ring-2 focus:ring-[#2D4739]">
            </div>

            <div>
                <label class="block text-xs font-bold text-[#2D4739] mb-1.5">Rencana Tanggal Kunjungan *</label>
                <input type="date" name="visit_date" required min="{{ date('Y-m-d') }}" value="{{ request('visit_date', old('visit_date')) }}"
                       class="w-full px-4 py-2.5 rounded-xl bg-white border border-[#2D4739]/20 text-xs text-[#2D4739] font-semibold focus:outline-none focus:ring-2 focus:ring-[#2D4739] [color-scheme:light]">
            </div>

            <div>
                <label class="block text-xs font-bold text-[#2D4739] mb-1.5">Estimasi Jumlah Siswa *</label>
                <input type="number" name="participants" id="participantsInput" required min="20" value="{{ request('guests', old('participants')) }}" placeholder="Minimal sesuai paket"
                       class="w-full px-4 py-2.5 rounded-xl bg-white border border-[#2D4739]/20 text-xs text-[#2D4739] font-semibold focus:outline-none focus:ring-2 focus:ring-[#2D4739]">
                <p id="minParticipantsHint" class="text-[10px] text-gray-500 mt-1">Pilih paket untuk melihat minimal peserta.</p>
            </div>

            <div>
                <label class="block text-xs font-bold text-[#2D4739] mb-1.5">Estimasi Jumlah Guru Pendamping *</label>
                <input type="number" name="teacher_count" required min="1" value="2"
                       class="w-full px-4 py-2.5 rounded-xl bg-white border border-[#2D4739]/20 text-xs text-[#2D4739] font-semibold focus:outline-none focus:ring-2 focus:ring-[#2D4739]">
            </div>

            <div class="md:col-span-2">
                <label class="block text-xs font-bold text-[#2D4739] mb-1.5">Catatan Tambahan (Kebutuhan Khusus / Parkir Bus)</label>
                <textarea name="notes" rows="3" placeholder="Contoh: Rombongan datang dengan 2 bus besar, request pemandu mini zoo..."
                          class="w-full px-4 py-2.5 rounded-xl bg-white border border-[#2D4739]/20 text-xs text-[#2D4739] focus:outline-none focus:ring-2 focus:ring-[#2D4739]"></textarea>
            </div>

            <div class="md:col-span-2 pt-2">
                @auth
                    <button type="submit"
                            class="w-full py-3.5 rounded-full bg-[#2D4739] hover:bg-[#1f3328] text-white font-extrabold text-xs transition shadow-md flex items-center justify-center gap-2">
                        <i class="ti ti-send text-base"></i>
                        <span>Kirim Pengajuan Kunjungan Sekolah</span>
                    </button>
                @else
                    <button type="button" onclick="promptLoginForSchool()"
                            class="w-full py-3.5 rounded-full bg-[#E5A93C] hover:bg-[#d69b30] text-emerald-950 font-black text-xs transition shadow-md flex items-center justify-center gap-2">
                        <i class="ti ti-login text-base"></i>
                        <span>Login untuk Kirim Pengajuan Kunjungan</span>
                    </button>
                @endauth
            </div>
        </form>
    </div>
</div>

<script>
const isLoggedIn = {{ Auth::check() ? 'true' : 'false' }};
const loginSchoolUrl = "{{ route('login', ['redirect' => route('pelanggan.school')]) }}";
const registerSchoolUrl = "{{ route('register', ['redirect' => route('pelanggan.school')]) }}";

function promptLoginForSchool() {
    Swal.fire({
        icon: 'info',
        title: 'Login untuk Mengajukan Paket',
        text: 'Silakan masuk ke akun Anda atau daftar terlebih dahulu untuk mengirim pengajuan kunjungan rombongan.',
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
            window.location.href = loginSchoolUrl;
        } else if (result.isDenied) {
            window.location.href = registerSchoolUrl;
        }
    });
}

function updateMinParticipants() {
    const select = document.getElementById('packageSelect');
    const opt = select?.options[select.selectedIndex];
    const min = opt?.dataset?.min ? parseInt(opt.dataset.min) : 20;
    const input = document.getElementById('participantsInput');
    const hint = document.getElementById('minParticipantsHint');
    if (input) {
        input.min = min;
        input.placeholder = 'Minimal ' + min + ' peserta';
    }
    if (hint) {
        hint.innerText = 'Minimal rombongan untuk paket ini: ' + min + ' peserta.';
    }
}

function selectPackage(id) {
    const select = document.getElementById('packageSelect');
    select.value = id;
    updateMinParticipants();
    document.getElementById('formPengajuan').scrollIntoView({ behavior: 'smooth' });
    
    Swal.fire({
        toast: true,
        position: 'top-end',
        icon: 'success',
        title: 'Paket dipilih!',
        text: 'Silakan lengkapi formulir pengajuan di bawah ini.',
        showConfirmButton: false,
        timer: 2500,
        timerProgressBar: true,
        background: '#152B22',
        color: '#fff'
    });
}

document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('formSchoolSubmission');
    if (form) {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            if (!isLoggedIn) {
                promptLoginForSchool();
                return;
            }
            const school = form.querySelector('[name="school_name"]').value;
            const students = form.querySelector('[name="participants"]').value;
            const visitDate = form.querySelector('[name="visit_date"]').value;

            Swal.fire({
                title: 'Kirim Pengajuan Kunjungan?',
                html: `<div style="text-align: left; font-size: 13px; line-height: 1.6; background: #E5E8D5; padding: 12px 16px; border-radius: 12px; margin-top: 8px; color: #2D4739;">
                    <p><strong>Sekolah:</strong> ${school}</p>
                    <p><strong>Estimasi Siswa:</strong> ${students} Siswa</p>
                    <p><strong>Rencana Tanggal:</strong> ${visitDate}</p>
                    <p style="font-size: 11px; color: #4A6355; margin-top: 4px;">Pengajuan akan diverifikasi oleh tim The Nice Park Rumpin.</p>
                </div>`,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#2D4739',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Ya, Kirim Pengajuan',
                cancelButtonText: 'Periksa Kembali',
                background: '#FAF7EE',
                color: '#2D4739',
                color: '#fff',
                reverseButtons: true,
                borderRadius: '1.25rem'
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire({
                        title: 'Mengirim Pengajuan...',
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
