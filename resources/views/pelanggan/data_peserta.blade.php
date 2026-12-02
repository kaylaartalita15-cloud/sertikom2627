@extends('layouts.pelanggan')

@section('title', 'Data Peserta & Absensi')

@section('content')

<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-base font-extrabold text-gray-900">Data Peserta &amp; Absensi Sekolah</h1>
            <p class="text-xs text-gray-400 mt-0.5">Daftar siswa dan pendamping rombongan sekolah yang terdaftar.</p>
        </div>
        <button onclick="Swal.fire('Fitur Absensi Aktif', 'Data absensi tersinkronisasi otomatis.', 'info')"
                class="px-3.5 py-1.5 rounded-xl bg-[#174E37] text-white text-xs font-bold hover:bg-[#123e2c] transition flex items-center gap-1.5 shadow-xs">
            <i class="ti ti-download"></i> Unduh Rekap Absensi
        </button>
    </div>

    <div class="bg-white rounded-2xl border border-gray-100 shadow-xs overflow-hidden">
        <table class="w-full text-left text-xs">
            <thead class="bg-gray-50/75 text-gray-500 font-semibold border-b border-gray-100">
                <tr>
                    <th class="p-3.5 pl-5">No.</th>
                    <th class="p-3.5">Nama Siswa / Guru</th>
                    <th class="p-3.5">Kategori</th>
                    <th class="p-3.5">Status Kehadiran</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                <tr>
                    <td class="p-3.5 pl-5 text-gray-500">1</td>
                    <td class="p-3.5 font-bold text-gray-800">Andi Pratama</td>
                    <td class="p-3.5 text-gray-600">Siswa (X-1)</td>
                    <td class="p-3.5"><span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700">Hadir</span></td>
                </tr>
                <tr>
                    <td class="p-3.5 pl-5 text-gray-500">2</td>
                    <td class="p-3.5 font-bold text-gray-800">Budi Santoso</td>
                    <td class="p-3.5 text-gray-600">Siswa (X-1)</td>
                    <td class="p-3.5"><span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700">Hadir</span></td>
                </tr>
                <tr>
                    <td class="p-3.5 pl-5 text-gray-500">3</td>
                    <td class="p-3.5 font-bold text-gray-800">Citra Amelia</td>
                    <td class="p-3.5 text-gray-600">Siswa (X-1)</td>
                    <td class="p-3.5"><span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700">Hadir</span></td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

@endsection
