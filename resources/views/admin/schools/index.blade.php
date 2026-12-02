@extends('layouts.admin')

@section('title', 'Pengajuan Kunjungan Sekolah')

@section('content')
<div class="space-y-6">
    <div class="bg-[#12281F] p-6 rounded-3xl border border-white/10 shadow-lg">
        <h1 class="text-xl font-black text-white">Pengajuan Kunjungan Sekolah</h1>
        <p class="text-xs text-gray-400 mt-1">Tinjau data sekolah, penanggung jawab, jadwal kunjungan, dan jumlah rombongan sebelum memberikan konfirmasi pembayaran.</p>
    </div>

    <div class="bg-[#12281F] rounded-3xl p-6 border border-white/10 shadow-lg overflow-x-auto">
        <table class="w-full text-left text-xs text-gray-300">
            <thead class="bg-white/5 text-gray-400 uppercase font-semibold text-[10px] tracking-wider border-b border-white/10">
                <tr>
                    <th class="p-4 rounded-l-xl">Sekolah & PIC</th>
                    <th class="p-4">Paket Wisata</th>
                    <th class="p-4">Tanggal Kunjungan</th>
                    <th class="p-4">Jumlah Siswa</th>
                    <th class="p-4">Total Estimasi</th>
                    <th class="p-4">Status Pengajuan</th>
                    <th class="p-4 rounded-r-xl text-right">Aksi Tindakan</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-white/5">
                @forelse($submissions as $sub)
                    <tr class="hover:bg-white/5 transition">
                        <td class="p-4">
                            <span class="font-bold text-white text-sm block">{{ $sub->school_name }}</span>
                            <span class="text-gray-400 text-[11px]"><i class="ti ti-user mr-1 text-[#4ADE80]"></i>{{ $sub->pic_name }} &bull; {{ $sub->pic_phone }}</span>
                        </td>
                        <td class="p-4">
                            <span class="font-semibold text-white">{{ $sub->ticket->name }}</span>
                            <span class="text-[11px] text-gray-400 block">Rp {{ number_format($sub->ticket->price, 0, ',', '.') }}/anak</span>
                        </td>
                        <td class="p-4 font-bold text-gray-300">
                            {{ $sub->visit_date->translatedFormat('d F Y') }}
                        </td>
                        <td class="p-4 font-bold text-white">
                            {{ $sub->participants }} Peserta
                        </td>
                        <td class="p-4 font-black text-[#4ADE80]">
                            Rp {{ number_format($sub->ticket->price * $sub->participants, 0, ',', '.') }}
                        </td>
                        <td class="p-4">
                            @if($sub->status === 'disetujui')
                                <span class="px-3 py-1 rounded-full text-[10px] font-bold bg-[#4ADE80]/20 text-[#4ADE80] border border-[#4ADE80]/30">
                                    Disetujui
                                </span>
                            @elseif($sub->status === 'ditolak')
                                <span class="px-3 py-1 rounded-full text-[10px] font-bold bg-rose-500/20 text-rose-400 border border-rose-500/30" title="{{ $sub->reject_reason }}">
                                    Ditolak
                                </span>
                            @else
                                <span class="px-3 py-1 rounded-full text-[10px] font-bold bg-amber-500/20 text-[#E5A93C] border border-[#E5A93C]/30">
                                    Menunggu Review
                                </span>
                            @endif
                        </td>
                        <td class="p-4 text-right">
                            @if($sub->status === 'direview')
                                <div class="flex items-center justify-end gap-2">
                                    <form action="{{ route('admin.schools.approve', $sub->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="px-3 py-1.5 rounded-xl bg-[#174E37] hover:bg-[#1f6648] text-white font-bold text-xs border border-[#4ADE80]/30 transition shadow-sm">
                                            Setujui & Terbitkan Tagihan
                                        </button>
                                    </form>
                                    <button type="button" onclick="openRejectModal({{ $sub->id }})" class="px-3 py-1.5 rounded-xl bg-rose-500/20 hover:bg-rose-500/30 text-rose-400 font-bold text-xs transition">
                                        Tolak
                                    </button>
                                </div>
                            @elseif($sub->order)
                                <span class="text-xs text-[#4ADE80] font-medium">Tagihan Diterbitkan (#{{ $sub->order->order_code }})</span>
                            @else
                                <span class="text-gray-500 text-xs italic">Selesai</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="p-12 text-center text-gray-400">
                            <i class="ti ti-school-off text-4xl mb-2 block opacity-40"></i>
                            Belum ada pengajuan rombongan sekolah.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Tolak Dark -->
<div id="rejectModal" class="fixed inset-0 z-50 hidden bg-black/80 backdrop-blur-xs flex items-center justify-center p-4">
    <div class="bg-[#12281F] text-white rounded-3xl max-w-md w-full p-6 shadow-2xl relative border border-white/15">
        <button type="button" onclick="closeRejectModal()" class="absolute top-5 right-5 text-gray-400 hover:text-white transition">
            <i class="ti ti-x text-xl"></i>
        </button>

        <h3 class="text-base font-bold text-white">Tolak Pengajuan Sekolah</h3>
        <p class="text-xs text-gray-400 mt-1">Berikan alasan penolakan jadwal atau kuota:</p>

        <form id="rejectForm" method="POST" action="" class="mt-4 space-y-4">
            @csrf
            <div>
                <textarea name="reject_reason" required rows="3" placeholder="Contoh: Kuota wahana untuk tanggal tersebut sudah penuh..."
                          class="w-full bg-white/5 border border-white/15 rounded-xl px-4 py-2.5 text-xs text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-rose-500"></textarea>
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="closeRejectModal()" class="px-4 py-2 rounded-xl bg-white/10 hover:bg-white/15 text-gray-300 text-xs font-bold transition">Batal</button>
                <button type="submit" class="px-4 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold transition">Kirim Penolakan</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openRejectModal(id) {
        const form = document.getElementById('rejectForm');
        form.action = `/admin/school-submissions/${id}/reject`;
        document.getElementById('rejectModal').classList.remove('hidden');
    }
    function closeRejectModal() {
        document.getElementById('rejectModal').classList.add('hidden');
    }
</script>
@endsection
