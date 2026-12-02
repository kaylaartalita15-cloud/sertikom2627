@extends('layouts.admin')

@section('title', 'Data Peserta & Absensi')

@section('content')

{{-- BREADCRUMB --}}
<div class="flex items-center justify-between mb-2">
    <div class="text-[11px] text-gray-400">
        Data Pesanan &gt; <span class="font-bold text-gray-700">Upload Peserta</span>
    </div>
    <span class="text-xs font-mono font-bold text-gray-500">Kode Pesanan : SCH-2026-00125</span>
</div>

<h1 class="text-base font-extrabold text-gray-900">Data Peserta &amp; Absensi</h1>
<p class="text-xs text-gray-400 mb-4">Unggah daftar nama siswa dan tentukan status kehadiran.</p>

{{-- GRID UPLOAD EXCEL & CONTOH FORMAT PERSIS SCREENSHOT 4 --}}
<div class="grid grid-cols-1 lg:grid-cols-2 gap-4">

    <!-- Card Kiri: Upload File Excel -->
    <div class="bg-white rounded-2xl p-8 border border-gray-100 shadow-xs flex flex-col items-center justify-center text-center">
        <div class="w-14 h-14 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-3xl mb-3">
            <i class="ti ti-file-spreadsheet"></i>
        </div>
        <h3 class="text-sm font-bold text-gray-900">Upload File Excel</h3>
        <p class="text-xs text-gray-400 mt-1 max-w-xs leading-relaxed">
            Gunakan template resmi untuk memudahkan pengisian data.
        </p>

        <a href="#" class="mt-4 inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-[#1A4D36] text-white text-xs font-bold hover:bg-[#143D28] transition shadow-xs">
            <i class="ti ti-download"></i> Download Template
        </a>
    </div>

    <!-- Card Kanan: Contoh Format Tabel -->
    <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-xs">
        <h3 class="text-xs font-bold text-gray-800 mb-3">Contoh Format:</h3>

        <table class="w-full text-left text-xs border border-gray-100 rounded-xl overflow-hidden">
            <thead class="bg-gray-50 text-gray-500 font-semibold border-b border-gray-100">
                <tr>
                    <th class="p-2.5">No.</th>
                    <th class="p-2.5">Nama Siswa</th>
                    <th class="p-2.5">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                <tr>
                    <td class="p-2.5 text-gray-500">1</td>
                    <td class="p-2.5 font-bold text-gray-800">Andi Pratama</td>
                    <td class="p-2.5 text-emerald-600 font-medium">Hadir</td>
                </tr>
                <tr>
                    <td class="p-2.5 text-gray-500">2</td>
                    <td class="p-2.5 font-bold text-gray-800">Budi Santoso</td>
                    <td class="p-2.5 text-emerald-600 font-medium">Hadir</td>
                </tr>
                <tr>
                    <td class="p-2.5 text-gray-500">3</td>
                    <td class="p-2.5 font-bold text-gray-800">Citra Amelia</td>
                    <td class="p-2.5 text-rose-600 font-medium">Tidak Hadir</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

{{-- BOTTOM NOTICE & UNGGAH DATA BUTTON PERSIS SCREENSHOT 4 --}}
<div class="mt-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
    <div class="flex items-center gap-2 text-xs text-blue-900">
        <i class="ti ti-info-circle text-blue-600 text-base"></i>
        <span>Pastikan data sudah sesuai sebelum mengunggah.</span>
    </div>

    <button type="button" onclick="Swal.fire('Data Berhasil Diunggah!', 'Daftar absensi kehadiran siswa tersimpan.', 'success')"
            class="px-5 py-2.5 rounded-xl bg-[#1A4D36] text-white text-xs font-bold hover:bg-[#143D28] transition shadow-xs flex items-center justify-center gap-1.5">
        Unggah Data &rarr;
    </button>
</div>

@endsection
