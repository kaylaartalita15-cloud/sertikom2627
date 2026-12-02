@extends('layouts.admin')

@section('title', 'Manajemen Keuangan - Pendapatan & Pengeluaran')

@section('content')
<div class="space-y-6">
    <!-- Header Page -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 bg-[#12281F] p-6 rounded-3xl border border-white/10 shadow-lg">
        <div>
            <div class="flex items-center gap-3">
                <span class="p-2.5 bg-[#4ADE80]/20 text-[#4ADE80] border border-[#4ADE80]/30 rounded-2xl">
                    <i class="ti ti-cash-banknote text-2xl"></i>
                </span>
                <div>
                    <h1 class="text-xl font-black text-white">Manajemen Keuangan & Kas</h1>
                    <p class="text-xs text-gray-400 mt-0.5">Pantau arus kas pendapatan tiket/wahana dan pengeluaran operasional The Nice Park Rumpin.</p>
                </div>
            </div>
        </div>
        <div class="flex items-center gap-3">
            <button type="button" onclick="openModal('income')" 
                    class="px-4 py-2.5 bg-[#174E37] hover:bg-[#1f6648] text-white rounded-2xl text-xs font-bold flex items-center gap-2 border border-[#4ADE80]/30 shadow-md transition">
                <i class="ti ti-plus text-base"></i>
                <span>Catat Pendapatan</span>
            </button>
            <button type="button" onclick="openModal('expense')" 
                    class="px-4 py-2.5 bg-rose-600/80 hover:bg-rose-600 text-white rounded-2xl text-xs font-bold flex items-center gap-2 border border-rose-500/30 shadow-md transition">
                <i class="ti ti-minus text-base"></i>
                <span>Catat Pengeluaran</span>
            </button>
        </div>
    </div>

    <!-- Summary Cards Dark -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
        <!-- Total Pendapatan -->
        <div class="bg-[#12281F] p-6 rounded-3xl border border-white/10 shadow-lg flex items-center justify-between">
            <div>
                <p class="text-xs font-medium text-gray-400 uppercase tracking-wider">Total Pendapatan (Income)</p>
                <h3 class="text-2xl font-black text-[#4ADE80] mt-1.5">Rp {{ number_format($totalIncome, 0, ',', '.') }}</h3>
                <p class="text-[11px] text-gray-400 mt-1">Bulan ini: <span class="font-bold text-[#4ADE80]">Rp {{ number_format($thisMonthIncome, 0, ',', '.') }}</span></p>
            </div>
            <div class="w-14 h-14 rounded-2xl bg-[#4ADE80]/20 text-[#4ADE80] border border-[#4ADE80]/30 flex items-center justify-center text-2xl shadow-sm">
                <i class="ti ti-arrow-up-right"></i>
            </div>
        </div>

        <!-- Total Pengeluaran -->
        <div class="bg-[#12281F] p-6 rounded-3xl border border-white/10 shadow-lg flex items-center justify-between">
            <div>
                <p class="text-xs font-medium text-gray-400 uppercase tracking-wider">Total Pengeluaran (Expense)</p>
                <h3 class="text-2xl font-black text-rose-400 mt-1.5">Rp {{ number_format($totalExpense, 0, ',', '.') }}</h3>
                <p class="text-[11px] text-gray-400 mt-1">Bulan ini: <span class="font-bold text-rose-400">Rp {{ number_format($thisMonthExpense, 0, ',', '.') }}</span></p>
            </div>
            <div class="w-14 h-14 rounded-2xl bg-rose-500/20 text-rose-400 border border-rose-500/30 flex items-center justify-center text-2xl shadow-sm">
                <i class="ti ti-arrow-down-left"></i>
            </div>
        </div>

        <!-- Saldo Kas Bersih -->
        <div class="bg-[#12281F] p-6 rounded-3xl border border-white/10 shadow-lg flex items-center justify-between">
            <div>
                <p class="text-xs font-medium text-gray-400 uppercase tracking-wider">Saldo Kas Bersih (Net)</p>
                <h3 class="text-2xl font-black {{ $netBalance >= 0 ? 'text-[#E5A93C]' : 'text-amber-400' }} mt-1.5">
                    Rp {{ number_format($netBalance, 0, ',', '.') }}
                </h3>
                <p class="text-[11px] text-gray-400 mt-1">Status: <span class="font-bold {{ $netBalance >= 0 ? 'text-[#4ADE80]' : 'text-amber-400' }}">{{ $netBalance >= 0 ? 'Surplus Kas' : 'Defisit Kas' }}</span></p>
            </div>
            <div class="w-14 h-14 rounded-2xl bg-[#E5A93C]/20 text-[#E5A93C] border border-[#E5A93C]/30 flex items-center justify-center text-2xl shadow-sm">
                <i class="ti ti-wallet"></i>
            </div>
        </div>
    </div>

    <!-- Filter & Search Bar Dark -->
    <div class="bg-[#12281F] p-5 rounded-3xl border border-white/10 shadow-lg">
        <form method="GET" action="{{ route('admin.finances.index') }}" class="grid grid-cols-1 md:grid-cols-5 gap-3">
            <div>
                <label class="block text-[11px] font-semibold text-gray-300 mb-1.5">Tipe Transaksi</label>
                <select name="type" class="w-full bg-white/5 border border-white/15 text-xs rounded-xl px-3 py-2.5 text-[#2D4739] font-semibold focus:outline-none focus:ring-2 focus:ring-[#2D4739]">
                    <option value="" class="bg-white text-[#2D4739]">Semua Tipe</option>
                    <option value="income" class="bg-white text-[#2D4739]" {{ request('type') == 'income' ? 'selected' : '' }}>Pendapatan (Income)</option>
                    <option value="expense" class="bg-white text-[#2D4739]" {{ request('type') == 'expense' ? 'selected' : '' }}>Pengeluaran (Expense)</option>
                </select>
            </div>

            <div>
                <label class="block text-[11px] font-semibold text-gray-300 mb-1.5">Kategori</label>
                <input type="text" name="category" value="{{ request('category') }}" placeholder="cth: Tiket, Gaji, Pakan..." 
                       class="w-full bg-white/5 border border-white/15 text-xs rounded-xl px-3 py-2.5 text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-[#4ADE80]">
            </div>

            <div>
                <label class="block text-[11px] font-semibold text-gray-300 mb-1.5">Dari Tanggal</label>
                <input type="date" name="start_date" value="{{ request('start_date') }}" 
                       class="w-full bg-white/5 border border-white/15 text-xs rounded-xl px-3 py-2.5 text-white focus:outline-none focus:ring-2 focus:ring-[#4ADE80]">
            </div>

            <div>
                <label class="block text-[11px] font-semibold text-gray-300 mb-1.5">Sampai Tanggal</label>
                <input type="date" name="end_date" value="{{ request('end_date') }}" 
                       class="w-full bg-white/5 border border-white/15 text-xs rounded-xl px-3 py-2.5 text-white focus:outline-none focus:ring-2 focus:ring-[#4ADE80]">
            </div>

            <div class="flex items-end gap-2">
                <button type="submit" class="flex-1 bg-[#174E37] text-white px-4 py-2.5 rounded-xl text-xs font-bold hover:bg-[#1f6648] border border-[#4ADE80]/30 transition flex items-center justify-center gap-1.5 h-[38px]">
                    <i class="ti ti-filter"></i>
                    <span>Filter</span>
                </button>
                <a href="{{ route('admin.finances.index') }}" class="px-3.5 py-2.5 bg-white/5 hover:bg-white/10 text-gray-300 rounded-xl text-xs font-bold transition h-[38px] flex items-center justify-center border border-white/10" title="Reset">
                    <i class="ti ti-refresh"></i>
                </a>
            </div>
        </form>
    </div>

    <!-- Data Table Dark -->
    <div class="bg-[#12281F] rounded-3xl border border-white/10 shadow-lg overflow-hidden">
        <div class="p-5 border-b border-white/10 flex items-center justify-between">
            <h3 class="text-sm font-bold text-white">Riwayat Transaksi Keuangan</h3>
            <span class="text-xs text-gray-400">Total: <strong class="text-[#4ADE80]">{{ $transactions->total() }}</strong> catatan</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-gray-300">
                <thead class="bg-white/5 text-gray-400 uppercase font-semibold text-[10px] tracking-wider border-b border-white/10">
                    <tr>
                        <th class="px-5 py-3.5">Kode & Tanggal</th>
                        <th class="px-5 py-3.5">Tipe</th>
                        <th class="px-5 py-3.5">Kategori & Judul</th>
                        <th class="px-5 py-3.5">Metode Bayar</th>
                        <th class="px-5 py-3.5 text-right">Nominal (Rp)</th>
                        <th class="px-5 py-3.5">Dicatat Oleh</th>
                        <th class="px-5 py-3.5 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/5">
                    @forelse($transactions as $t)
                        <tr class="hover:bg-white/5 transition">
                            <td class="px-5 py-3.5 whitespace-nowrap">
                                <span class="font-mono text-xs font-bold text-white">{{ $t->transaction_code }}</span>
                                <div class="text-[10px] text-gray-400">{{ $t->transaction_date ? $t->transaction_date->format('d M Y') : '-' }}</div>
                            </td>
                            <td class="px-5 py-3.5 whitespace-nowrap">
                                @if($t->type === 'income')
                                    <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-[10px] font-bold bg-[#4ADE80]/20 text-[#4ADE80] border border-[#4ADE80]/30">
                                        <i class="ti ti-arrow-up-right"></i> Pendapatan
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-[10px] font-bold bg-rose-500/20 text-rose-400 border border-rose-500/30">
                                        <i class="ti ti-arrow-down-left"></i> Pengeluaran
                                    </span>
                                @endif
                            </td>
                            <td class="px-5 py-3.5">
                                <span class="inline-block px-2.5 py-0.5 bg-white/10 text-gray-300 rounded text-[10px] font-medium mb-1">{{ $t->category }}</span>
                                <div class="font-bold text-white text-xs">{{ $t->title }}</div>
                                @if($t->description)
                                    <p class="text-[10px] text-gray-400 truncate max-w-xs mt-0.5">{{ $t->description }}</p>
                                @endif
                            </td>
                            <td class="px-5 py-3.5 whitespace-nowrap">
                                <span class="text-gray-300 font-medium">{{ $t->payment_method }}</span>
                                @if($t->order)
                                    <div class="text-[10px] text-[#4ADE80]">Order: {{ $t->order->order_code }}</div>
                                @endif
                            </td>
                            <td class="px-5 py-3.5 text-right whitespace-nowrap">
                                <span class="font-black text-sm {{ $t->type === 'income' ? 'text-[#4ADE80]' : 'text-rose-400' }}">
                                    {{ $t->type === 'income' ? '+' : '-' }} Rp {{ number_format($t->amount, 0, ',', '.') }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5 whitespace-nowrap text-gray-400">
                                {{ $t->creator ? $t->creator->name : 'Sistem' }}
                            </td>
                            <td class="px-5 py-3.5 text-center whitespace-nowrap">
                                <form action="{{ route('admin.finances.destroy', $t->id) }}" method="POST" class="inline-block form-delete-finance">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" onclick="confirmDelete(this)" 
                                            class="w-8 h-8 inline-flex items-center justify-center rounded-xl bg-rose-500/20 text-rose-400 hover:bg-rose-500/30 transition" 
                                            title="Hapus Transaksi">
                                        <i class="ti ti-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-12 text-center text-gray-400">
                                <i class="ti ti-receipt-off text-4xl mb-2 block opacity-40"></i>
                                Belum ada data transaksi keuangan yang tercatat.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($transactions->hasPages())
            <div class="p-4 border-t border-white/10">
                {{ $transactions->links() }}
            </div>
        @endif
    </div>
</div>

<!-- Modal Catat Transaksi Baru Dark -->
<div id="financeModal" class="fixed inset-0 z-50 hidden bg-black/80 backdrop-blur-xs flex items-center justify-center p-4">
    <div class="bg-[#12281F] text-white rounded-3xl w-full max-w-lg shadow-2xl overflow-hidden border border-white/15 animate-in fade-in zoom-in-95 duration-150">
        <div class="px-6 py-5 border-b border-white/10 flex items-center justify-between" id="modalHeader">
            <h3 class="text-sm font-bold text-white" id="modalTitle">Catat Transaksi</h3>
            <button type="button" onclick="closeModal()" class="text-gray-400 hover:text-white transition">
                <i class="ti ti-x text-xl"></i>
            </button>
        </div>

        <form action="{{ route('admin.finances.store') }}" method="POST" enctype="multipart/form-data" class="p-6 space-y-4" id="financeForm">
            @csrf
            <input type="hidden" name="type" id="formType" value="income">

            <div>
                <label class="block text-xs font-bold text-gray-300 mb-1.5">Judul / Keterangan Transaksi *</label>
                <input type="text" name="title" required placeholder="cth: Penjualan Tiket Loket A / Pembelian Pakan Rusa" 
                       class="w-full bg-white/5 border border-white/15 text-xs rounded-xl px-4 py-2.5 text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-[#4ADE80]">
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-gray-300 mb-1.5">Kategori *</label>
                    <select name="category" id="categorySelect" required class="w-full bg-white/5 border border-white/15 text-xs rounded-xl px-3 py-2.5 text-white focus:outline-none focus:ring-2 focus:ring-[#4ADE80]">
                        <!-- Populated via JS -->
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-300 mb-1.5">Nominal (Rp) *</label>
                    <input type="number" name="amount" min="1" step="1" required placeholder="50000" 
                           class="w-full bg-white/5 border border-white/15 text-xs rounded-xl px-4 py-2.5 text-white font-bold placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-[#4ADE80]">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-gray-300 mb-1.5">Tanggal Transaksi *</label>
                    <input type="date" name="transaction_date" value="{{ date('Y-m-d') }}" required 
                           class="w-full bg-white/5 border border-white/15 text-xs rounded-xl px-4 py-2.5 text-white focus:outline-none focus:ring-2 focus:ring-[#4ADE80]">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-300 mb-1.5">Metode Pembayaran *</label>
                    <select name="payment_method" required class="w-full bg-white/5 border border-white/15 text-xs rounded-xl px-3 py-2.5 text-white focus:outline-none focus:ring-2 focus:ring-[#4ADE80]">
                        <option value="Cash / Tunai" class="bg-[#12281F]">Cash / Tunai</option>
                        <option value="Transfer Bank" class="bg-[#12281F]">Transfer Bank</option>
                        <option value="QRIS / E-Wallet" class="bg-[#12281F]">QRIS / E-Wallet</option>
                        <option value="Midtrans Gateway" class="bg-[#12281F]">Midtrans Gateway</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-300 mb-1.5">Catatan Tambahan (Opsional)</label>
                <textarea name="description" rows="2" placeholder="Keterangan tambahan transaksi..." 
                          class="w-full bg-white/5 border border-white/15 text-xs rounded-xl px-4 py-2 text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-[#4ADE80]"></textarea>
            </div>

            <div class="pt-4 border-t border-white/10 flex items-center justify-end gap-3">
                <button type="button" onclick="closeModal()" class="px-4 py-2.5 bg-white/10 hover:bg-white/15 text-gray-300 rounded-xl text-xs font-bold transition">
                    Batal
                </button>
                <button type="submit" id="submitBtn" class="px-5 py-2.5 bg-[#174E37] hover:bg-[#1f6648] text-white rounded-xl text-xs font-bold border border-[#4ADE80]/30 shadow-md transition">
                    Simpan Catatan
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    const incomeCategories = ['Tiket Masuk', 'Paket Sekolah', 'Wahana & Playground', 'F&B Resto', 'Merchandise', 'Sewa Tempat / Gazebo', 'Lain-lain'];
    const expenseCategories = ['Gaji & Honor Karyawan', 'Perawatan & Maintenance Wahana', 'Pakan Hewan Mini Zoo', 'Listrik & Utilitas', 'Kebersihan & Taman', 'Pemasaran & Iklan', 'Operasional Kantor', 'Lain-lain'];

    function openModal(type) {
        const modal = document.getElementById('financeModal');
        const formType = document.getElementById('formType');
        const modalTitle = document.getElementById('modalTitle');
        const categorySelect = document.getElementById('categorySelect');
        const submitBtn = document.getElementById('submitBtn');

        formType.value = type;
        categorySelect.innerHTML = '';

        if (type === 'income') {
            modalTitle.innerHTML = '<span class="text-[#4ADE80] flex items-center gap-2"><i class="ti ti-plus"></i> Catat Pendapatan Kas Baru</span>';
            submitBtn.className = 'px-5 py-2.5 bg-[#174E37] hover:bg-[#1f6648] text-white rounded-xl text-xs font-bold border border-[#4ADE80]/30 shadow-md transition';
            incomeCategories.forEach(cat => {
                const opt = document.createElement('option');
                opt.value = cat;
                opt.textContent = cat;
                opt.className = 'bg-[#12281F]';
                categorySelect.appendChild(opt);
            });
        } else {
            modalTitle.innerHTML = '<span class="text-rose-400 flex items-center gap-2"><i class="ti ti-minus"></i> Catat Pengeluaran Kas Baru</span>';
            submitBtn.className = 'px-5 py-2.5 bg-rose-600 hover:bg-rose-700 text-white rounded-xl text-xs font-bold border border-rose-500/30 shadow-md transition';
            expenseCategories.forEach(cat => {
                const opt = document.createElement('option');
                opt.value = cat;
                opt.textContent = cat;
                opt.className = 'bg-[#12281F]';
                categorySelect.appendChild(opt);
            });
        }

        modal.classList.remove('hidden');
    }

    function closeModal() {
        document.getElementById('financeModal').classList.add('hidden');
    }

    function confirmDelete(button) {
        Swal.fire({
            title: 'Hapus Catatan Keuangan?',
            text: 'Data transaksi ini akan dihapus permanen dari pembukuan.',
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
                button.closest('form').submit();
            }
        });
    }
</script>
@endsection
