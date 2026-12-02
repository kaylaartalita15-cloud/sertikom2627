@extends('layouts.admin')

@section('title', 'Kelola Tiket & Paket Wisata')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-[#12281F] p-6 rounded-3xl border border-white/10 shadow-lg">
        <div>
            <h1 class="text-xl font-black text-white">Kelola Tiket & Paket Wisata</h1>
            <p class="text-xs text-gray-400 mt-1">Atur tarif, ketentuan, dan deskripsi tiket reguler maupun paket rombongan sekolah.</p>
        </div>
        <button onclick="document.getElementById('addTicketModal').classList.remove('hidden')"
                class="px-4 py-2.5 rounded-2xl bg-[#174E37] hover:bg-[#1f6648] text-white font-bold text-xs transition flex items-center gap-2 border border-[#4ADE80]/30 shadow-md">
            <i class="ti ti-plus text-base"></i> Tambah Tiket / Paket Baru
        </button>
    </div>

    <!-- Tabel Tiket Dark -->
    <div class="bg-[#12281F] rounded-3xl p-6 border border-white/10 shadow-lg overflow-x-auto">
        <table class="w-full text-left text-xs text-gray-300">
            <thead class="bg-white/5 text-gray-400 uppercase font-semibold text-[10px] tracking-wider border-b border-white/10">
                <tr>
                    <th class="p-4 rounded-l-xl">Nama Tiket / Paket</th>
                    <th class="p-4">Kategori</th>
                    <th class="p-4">Harga</th>
                    <th class="p-4">Min. Peserta</th>
                    <th class="p-4">Deskripsi</th>
                    <th class="p-4 rounded-r-xl text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-white/5">
                @foreach($tickets as $ticket)
                    <tr class="hover:bg-white/5 transition">
                        <td class="p-4">
                            <div class="flex items-center gap-3">
                                <img src="{{ asset($ticket->image ?? 'images/card_emerald_seru.jpg') }}" class="w-14 h-11 object-cover rounded-xl border border-white/10 shadow-sm" alt="{{ $ticket->name }}">
                                <span class="font-bold text-white text-sm">{{ $ticket->name }}</span>
                            </div>
                        </td>
                        <td class="p-4">
                            <span class="px-3 py-1 rounded-full text-[10px] font-bold {{ $ticket->type === 'sekolah' ? 'bg-purple-500/20 text-purple-400 border border-purple-500/30' : 'bg-[#4ADE80]/20 text-[#4ADE80] border border-[#4ADE80]/30' }}">
                                {{ $ticket->type === 'sekolah' ? 'Paket Sekolah' : 'Tiket Umum' }}
                            </span>
                        </td>
                        <td class="p-4 font-black text-[#4ADE80] text-sm">
                            Rp {{ number_format($ticket->price, 0, ',', '.') }}
                        </td>
                        <td class="p-4 text-gray-300">
                            {{ $ticket->min_participants ? $ticket->min_participants . ' Orang' : '-' }}
                        </td>
                        <td class="p-4 text-gray-400 max-w-xs truncate">
                            {{ $ticket->description }}
                        </td>
                        <td class="p-4 text-right space-x-2">
                            <form action="{{ route('admin.tickets.destroy', $ticket->id) }}" method="POST" class="inline form-delete-ticket">
                                @csrf
                                @method('DELETE')
                                <button type="button" class="w-8 h-8 rounded-xl bg-rose-500/20 text-rose-400 hover:bg-rose-500/30 transition inline-flex items-center justify-center btn-delete-ticket" data-name="{{ $ticket->name }}">
                                    <i class="ti ti-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Tambah Tiket Dark -->
<div id="addTicketModal" class="fixed inset-0 z-50 hidden bg-black/80 backdrop-blur-xs flex items-center justify-center p-4">
    <div class="bg-[#12281F] text-white rounded-3xl max-w-lg w-full p-6 shadow-2xl relative border border-white/15">
        <button type="button" onclick="document.getElementById('addTicketModal').classList.add('hidden')" class="absolute top-5 right-5 text-gray-400 hover:text-white transition">
            <i class="ti ti-x text-xl"></i>
        </button>

        <h3 class="text-lg font-bold text-white">Tambah Tiket / Paket Wisata</h3>

        <form action="{{ route('admin.tickets.store') }}" method="POST" class="mt-4 space-y-4 text-xs">
            @csrf
            <div>
                <label class="block font-bold text-gray-300 mb-1.5">Nama Tiket / Paket *</label>
                <input type="text" name="name" required placeholder="Contoh: Tiket Terusan Playground"
                       class="w-full bg-white/5 border border-white/15 rounded-xl px-4 py-2.5 text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-[#4ADE80]">
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block font-bold text-gray-300 mb-1.5">Kategori *</label>
                    <select name="type" required class="w-full bg-white/5 border border-white/15 rounded-xl px-4 py-2.5 text-white focus:outline-none focus:ring-2 focus:ring-[#4ADE80]">
                        <option value="umum" class="bg-[#12281F]">Tiket Umum</option>
                        <option value="sekolah" class="bg-[#12281F]">Paket Sekolah</option>
                    </select>
                </div>
                <div>
                    <label class="block font-bold text-gray-300 mb-1.5">Harga per Orang (Rp) *</label>
                    <input type="number" name="price" required min="0" placeholder="50000"
                           class="w-full bg-white/5 border border-white/15 rounded-xl px-4 py-2.5 text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-[#4ADE80] font-bold">
                </div>
            </div>

            <div>
                <label class="block font-bold text-gray-300 mb-1.5">Min. Peserta (Khusus Sekolah)</label>
                <input type="number" name="min_participants" placeholder="Kosongkan jika tiket umum"
                       class="w-full bg-white/5 border border-white/15 rounded-xl px-4 py-2.5 text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-[#4ADE80]">
            </div>

            <div>
                <label class="block font-bold text-gray-300 mb-1.5">Deskripsi Singkat</label>
                <textarea name="description" rows="2" placeholder="Fasilitas yang didapat..."
                          class="w-full bg-white/5 border border-white/15 rounded-xl px-4 py-2 text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-[#4ADE80]"></textarea>
            </div>

            <div class="pt-4 border-t border-white/10 flex justify-end gap-3">
                <button type="button" onclick="document.getElementById('addTicketModal').classList.add('hidden')"
                        class="px-4 py-2.5 rounded-xl bg-white/10 hover:bg-white/15 text-gray-300 font-bold transition">
                    Batal
                </button>
                <button type="submit"
                        class="px-5 py-2.5 rounded-xl bg-[#174E37] hover:bg-[#1f6648] text-white font-bold transition border border-[#4ADE80]/30 shadow-md">
                    Simpan Tiket
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    document.querySelectorAll('.btn-delete-ticket').forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            const ticketName = this.getAttribute('data-name');
            const form = this.closest('form');

            Swal.fire({
                title: 'Hapus Tiket?',
                text: `Apakah Anda yakin ingin menghapus tiket "${ticketName}"?`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#E11D48',
                cancelButtonColor: '#6B7280',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal',
                background: '#12281F',
                color: '#fff',
                borderRadius: '1.25rem'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    });
</script>
@endsection
