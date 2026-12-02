@extends('layouts.admin')

@section('title', 'Aturan Diskon & Kode Voucher')

@section('content')
<div class="space-y-6">
    <!-- Header Page -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 bg-[#12281F] p-6 rounded-3xl border border-white/10 shadow-lg">
        <div>
            <div class="flex items-center gap-3">
                <span class="p-2.5 bg-[#4ADE80]/20 text-[#4ADE80] border border-[#4ADE80]/30 rounded-2xl">
                    <i class="ti ti-discount-2 text-2xl"></i>
                </span>
                <div>
                    <h1 class="text-xl font-black text-white">Aturan Diskon & Kode Voucher</h1>
                    <p class="text-xs text-gray-400 mt-0.5">Kelola kode voucher, persentase diskon, kuota pemakaian, dan masa berlaku promo tiket The Nice Park Rumpin.</p>
                </div>
            </div>
        </div>
        <div>
            <button type="button" onclick="openCreateModal()" 
                    class="px-4 py-2.5 bg-[#174E37] hover:bg-[#1f6648] text-white rounded-2xl text-xs font-bold flex items-center gap-2 border border-[#4ADE80]/30 shadow-md transition">
                <i class="ti ti-plus text-base"></i>
                <span>Tambah Voucher Baru</span>
            </button>
        </div>
    </div>

    <!-- Summary Stats Dark -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
        <div class="bg-[#12281F] p-6 rounded-3xl border border-white/10 shadow-lg flex items-center justify-between">
            <div>
                <p class="text-xs font-medium text-gray-400 uppercase tracking-wider">Total Voucher</p>
                <h3 class="text-2xl font-black text-white mt-1.5">{{ $coupons->total() }}</h3>
                <p class="text-[11px] text-gray-400 mt-1">Kode promo terdaftar di sistem</p>
            </div>
            <div class="w-14 h-14 rounded-2xl bg-amber-500/20 text-[#E5A93C] border border-[#E5A93C]/30 flex items-center justify-center text-2xl shadow-sm">
                <i class="ti ti-ticket"></i>
            </div>
        </div>

        <div class="bg-[#12281F] p-6 rounded-3xl border border-white/10 shadow-lg flex items-center justify-between">
            <div>
                <p class="text-xs font-medium text-gray-400 uppercase tracking-wider">Voucher Aktif</p>
                <h3 class="text-2xl font-black text-[#4ADE80] mt-1.5">{{ $totalActive }}</h3>
                <p class="text-[11px] text-gray-400 mt-1">Siap digunakan pengunjung saat booking</p>
            </div>
            <div class="w-14 h-14 rounded-2xl bg-[#4ADE80]/20 text-[#4ADE80] border border-[#4ADE80]/30 flex items-center justify-center text-2xl shadow-sm">
                <i class="ti ti-check"></i>
            </div>
        </div>

        <div class="bg-[#12281F] p-6 rounded-3xl border border-white/10 shadow-lg flex items-center justify-between">
            <div>
                <p class="text-xs font-medium text-gray-400 uppercase tracking-wider">Total Kuota Terpakai</p>
                <h3 class="text-2xl font-black text-blue-400 mt-1.5">{{ $totalUsedCount }}x</h3>
                <p class="text-[11px] text-gray-400 mt-1">Kali diskon dinikmati pengunjung</p>
            </div>
            <div class="w-14 h-14 rounded-2xl bg-blue-500/20 text-blue-400 border border-blue-500/30 flex items-center justify-center text-2xl shadow-sm">
                <i class="ti ti-users"></i>
            </div>
        </div>
    </div>

    <!-- Filter & Search Bar Dark -->
    <div class="bg-[#12281F] p-5 rounded-3xl border border-white/10 shadow-lg">
        <form method="GET" action="{{ route('admin.coupons.index') }}" class="flex flex-col md:flex-row gap-3">
            <div class="w-full md:w-52">
                <select name="status" class="w-full bg-white/5 border border-white/15 text-xs rounded-xl px-4 py-2.5 text-white focus:outline-none focus:ring-2 focus:ring-[#4ADE80]">
                    <option value="" class="bg-[#12281F]">Semua Status</option>
                    <option value="active" class="bg-[#12281F]" {{ request('status') == 'active' ? 'selected' : '' }}>Aktif Saja</option>
                    <option value="inactive" class="bg-[#12281F]" {{ request('status') == 'inactive' ? 'selected' : '' }}>Nonaktif Saja</option>
                </select>
            </div>

            <div class="flex-1">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari kode voucher atau nama promo..." 
                       class="w-full bg-white/5 border border-white/15 text-xs rounded-xl px-4 py-2.5 text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-[#4ADE80]">
            </div>

            <div class="flex items-center gap-2">
                <button type="submit" class="bg-[#174E37] text-white px-5 py-2.5 rounded-xl text-xs font-bold hover:bg-[#1f6648] border border-[#4ADE80]/30 transition flex items-center gap-1.5 h-[38px]">
                    <i class="ti ti-search"></i>
                    <span>Cari</span>
                </button>
                <a href="{{ route('admin.coupons.index') }}" class="px-3.5 py-2.5 bg-white/5 hover:bg-white/10 text-gray-300 rounded-xl text-xs font-bold transition h-[38px] flex items-center justify-center border border-white/10" title="Reset">
                    <i class="ti ti-refresh"></i>
                </a>
            </div>
        </form>
    </div>

    <!-- Table Dark -->
    <div class="bg-[#12281F] rounded-3xl border border-white/10 shadow-lg overflow-hidden">
        <div class="p-5 border-b border-white/10 flex items-center justify-between">
            <h3 class="text-sm font-bold text-white">Daftar Kode Diskon & Voucher</h3>
            <span class="text-xs text-gray-400">Total: <strong class="text-[#4ADE80]">{{ $coupons->total() }}</strong> voucher</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-gray-300">
                <thead class="bg-white/5 text-gray-400 uppercase font-semibold text-[10px] tracking-wider border-b border-white/10">
                    <tr>
                        <th class="px-5 py-3.5">Kode Voucher</th>
                        <th class="px-5 py-3.5">Nama Promo</th>
                        <th class="px-5 py-3.5">Besaran Potongan</th>
                        <th class="px-5 py-3.5">Syarat & Ketentuan</th>
                        <th class="px-5 py-3.5">Masa Berlaku</th>
                        <th class="px-5 py-3.5">Kuota / Terpakai</th>
                        <th class="px-5 py-3.5 text-center">Status</th>
                        <th class="px-5 py-3.5 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/5">
                    @forelse($coupons as $c)
                        <tr class="hover:bg-white/5 transition">
                            <td class="px-5 py-3.5 whitespace-nowrap">
                                <span class="px-3 py-1 bg-amber-500/20 border border-amber-500/30 text-[#E5A93C] font-mono font-bold rounded-lg text-xs tracking-wider">
                                    {{ $c->code }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5">
                                <div class="font-bold text-white text-xs">{{ $c->name }}</div>
                                @if($c->description)
                                    <p class="text-[10px] text-gray-400 truncate max-w-xs mt-0.5">{{ $c->description }}</p>
                                @endif
                            </td>
                            <td class="px-5 py-3.5 whitespace-nowrap">
                                @if($c->type === 'percentage')
                                    <span class="font-black text-sm text-[#4ADE80]">{{ number_format($c->amount, 0) }}% OFF</span>
                                    @if($c->max_discount)
                                        <div class="text-[10px] text-gray-400">Maks. Rp {{ number_format($c->max_discount, 0, ',', '.') }}</div>
                                    @endif
                                @else
                                    <span class="font-black text-sm text-[#4ADE80]">Rp {{ number_format($c->amount, 0, ',', '.') }} OFF</span>
                                    <div class="text-[10px] text-gray-400">Potongan Tetap</div>
                                @endif
                            </td>
                            <td class="px-5 py-3.5 whitespace-nowrap text-[11px] text-gray-300">
                                @if($c->min_purchase > 0)
                                    Min. belanja: <span class="font-bold text-white">Rp {{ number_format($c->min_purchase, 0, ',', '.') }}</span>
                                @else
                                    <span class="text-gray-400">Tanpa min. belanja</span>
                                @endif
                            </td>
                            <td class="px-5 py-3.5 whitespace-nowrap text-[11px] text-gray-300">
                                @if($c->start_date && $c->end_date)
                                    <div>{{ $c->start_date->format('d/m/Y') }} - {{ $c->end_date->format('d/m/Y') }}</div>
                                @elseif($c->end_date)
                                    <div>Sampai {{ $c->end_date->format('d/m/Y') }}</div>
                                @else
                                    <span class="text-[#4ADE80] font-medium">Berlaku Selamanya</span>
                                @endif
                            </td>
                            <td class="px-5 py-3.5 whitespace-nowrap">
                                <span class="font-bold text-white">{{ $c->used_count }}</span>
                                <span class="text-gray-400">/ {{ $c->usage_limit ? $c->usage_limit . ' kuota' : '∞' }}</span>
                            </td>
                            <td class="px-5 py-3.5 whitespace-nowrap text-center">
                                <form action="{{ route('admin.coupons.toggle', $c->id) }}" method="POST" class="inline-block">
                                    @csrf
                                    <button type="submit" class="px-3 py-1 rounded-full text-[10px] font-bold transition {{ $c->is_active ? 'bg-[#4ADE80]/20 text-[#4ADE80] border border-[#4ADE80]/30 hover:bg-[#4ADE80]/30' : 'bg-white/10 text-gray-400 border border-white/10 hover:bg-white/15' }}">
                                        {{ $c->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </button>
                                </form>
                            </td>
                            <td class="px-5 py-3.5 whitespace-nowrap text-center space-x-1.5">
                                <button type="button" onclick="openEditModal({{ json_encode($c) }})" 
                                        class="w-8 h-8 inline-flex items-center justify-center rounded-xl bg-blue-500/20 text-blue-400 hover:bg-blue-500/30 transition" 
                                        title="Edit Voucher">
                                    <i class="ti ti-edit"></i>
                                </button>
                                <form action="{{ route('admin.coupons.destroy', $c->id) }}" method="POST" class="inline-block form-delete-coupon">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" onclick="confirmDeleteCoupon(this)" 
                                            class="w-8 h-8 inline-flex items-center justify-center rounded-xl bg-rose-500/20 text-rose-400 hover:bg-rose-500/30 transition" 
                                            title="Hapus Voucher">
                                        <i class="ti ti-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-5 py-12 text-center text-gray-400">
                                <i class="ti ti-ticket-off text-4xl mb-2 block opacity-40"></i>
                                Belum ada aturan diskon / voucher yang dibuat.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($coupons->hasPages())
            <div class="p-4 border-t border-white/10">
                {{ $coupons->links() }}
            </div>
        @endif
    </div>
</div>

<!-- Modal Form Voucher (Create / Edit) Dark -->
<div id="couponModal" class="fixed inset-0 z-50 hidden bg-black/80 backdrop-blur-xs flex items-center justify-center p-4">
    <div class="bg-[#12281F] text-white rounded-3xl w-full max-w-lg shadow-2xl overflow-hidden border border-white/15 animate-in fade-in zoom-in-95 duration-150">
        <div class="px-6 py-5 border-b border-white/10 flex items-center justify-between">
            <h3 class="text-sm font-bold text-white" id="couponModalTitle">Tambah Voucher Diskon</h3>
            <button type="button" onclick="closeCouponModal()" class="text-gray-400 hover:text-white transition">
                <i class="ti ti-x text-xl"></i>
            </button>
        </div>

        <form id="couponForm" method="POST" action="{{ route('admin.coupons.store') }}" class="p-6 space-y-4">
            @csrf
            <div id="methodContainer"></div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-gray-300 mb-1.5">Kode Voucher (Unik) *</label>
                    <input type="text" name="code" id="couponCode" required placeholder="cth: LIBURAN20" 
                           class="w-full uppercase bg-white/5 border border-white/15 text-xs rounded-xl px-4 py-2.5 text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-[#4ADE80] font-mono font-bold">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-300 mb-1.5">Tipe Diskon *</label>
                    <select name="type" id="couponType" required onchange="handleTypeChange()" class="w-full bg-white/5 border border-white/15 text-xs rounded-xl px-4 py-2.5 text-white focus:outline-none focus:ring-2 focus:ring-[#4ADE80]">
                        <option value="percentage" class="bg-[#12281F]">Persentase (%)</option>
                        <option value="fixed" class="bg-[#12281F]">Nominal Tetap (Rp)</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-300 mb-1.5">Nama Promo / Keterangan Voucher *</label>
                <input type="text" name="name" id="couponName" required placeholder="cth: Promo Liburan Akhir Pekan 20%" 
                       class="w-full bg-white/5 border border-white/15 text-xs rounded-xl px-4 py-2.5 text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-[#4ADE80]">
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-gray-300 mb-1.5" id="amountLabel">Besaran Diskon (%) *</label>
                    <input type="number" name="amount" id="couponAmount" min="0.01" step="any" required placeholder="20" 
                           class="w-full bg-white/5 border border-white/15 text-xs rounded-xl px-4 py-2.5 text-white font-bold placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-[#4ADE80]">
                </div>
                <div id="maxDiscountContainer">
                    <label class="block text-xs font-bold text-gray-300 mb-1.5">Maks. Potongan (Rp)</label>
                    <input type="number" name="max_discount" id="couponMaxDiscount" min="0" placeholder="Kosongkan jika unlimited" 
                           class="w-full bg-white/5 border border-white/15 text-xs rounded-xl px-4 py-2.5 text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-[#4ADE80]">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-gray-300 mb-1.5">Minimal Belanja (Rp)</label>
                    <input type="number" name="min_purchase" id="couponMinPurchase" min="0" placeholder="0" 
                           class="w-full bg-white/5 border border-white/15 text-xs rounded-xl px-4 py-2.5 text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-[#4ADE80]">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-300 mb-1.5">Batas Kuota Penggunaan</label>
                    <input type="number" name="usage_limit" id="couponUsageLimit" min="1" placeholder="Kosongkan jika tanpa batas" 
                           class="w-full bg-white/5 border border-white/15 text-xs rounded-xl px-4 py-2.5 text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-[#4ADE80]">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-gray-300 mb-1.5">Tanggal Mulai Berlaku</label>
                    <input type="date" name="start_date" id="couponStartDate" 
                           class="w-full bg-white/5 border border-white/15 text-xs rounded-xl px-4 py-2.5 text-white focus:outline-none focus:ring-2 focus:ring-[#4ADE80]">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-300 mb-1.5">Tanggal Berakhir</label>
                    <input type="date" name="end_date" id="couponEndDate" 
                           class="w-full bg-white/5 border border-white/15 text-xs rounded-xl px-4 py-2.5 text-white focus:outline-none focus:ring-2 focus:ring-[#4ADE80]">
                </div>
            </div>

            <div class="flex items-center gap-2.5 pt-1">
                <input type="checkbox" name="is_active" id="couponIsActive" value="1" checked class="w-4 h-4 rounded text-emerald-600 focus:ring-[#4ADE80] bg-white/5 border-white/15">
                <label for="couponIsActive" class="text-xs font-bold text-gray-300">Aktifkan voucher ini segera</label>
            </div>

            <div class="pt-4 border-t border-white/10 flex items-center justify-end gap-3">
                <button type="button" onclick="closeCouponModal()" class="px-4 py-2.5 bg-white/10 hover:bg-white/15 text-gray-300 rounded-xl text-xs font-bold transition">
                    Batal
                </button>
                <button type="submit" class="px-5 py-2.5 bg-[#174E37] hover:bg-[#1f6648] text-white rounded-xl text-xs font-bold border border-[#4ADE80]/30 shadow-md transition">
                    Simpan Aturan Diskon
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function handleTypeChange() {
        const type = document.getElementById('couponType').value;
        const amountLabel = document.getElementById('amountLabel');
        const maxDiscountContainer = document.getElementById('maxDiscountContainer');

        if (type === 'percentage') {
            amountLabel.textContent = 'Besaran Diskon (%) *';
            maxDiscountContainer.style.display = 'block';
        } else {
            amountLabel.textContent = 'Nominal Potongan (Rp) *';
            maxDiscountContainer.style.display = 'none';
        }
    }

    function openCreateModal() {
        const modal = document.getElementById('couponModal');
        const form = document.getElementById('couponForm');
        const title = document.getElementById('couponModalTitle');
        const methodContainer = document.getElementById('methodContainer');

        title.textContent = 'Tambah Voucher Diskon Baru';
        form.action = "{{ route('admin.coupons.store') }}";
        methodContainer.innerHTML = '';

        document.getElementById('couponCode').value = '';
        document.getElementById('couponName').value = '';
        document.getElementById('couponType').value = 'percentage';
        document.getElementById('couponAmount').value = '';
        document.getElementById('couponMaxDiscount').value = '';
        document.getElementById('couponMinPurchase').value = '';
        document.getElementById('couponUsageLimit').value = '';
        document.getElementById('couponStartDate').value = '';
        document.getElementById('couponEndDate').value = '';
        document.getElementById('couponIsActive').checked = true;

        handleTypeChange();
        modal.classList.remove('hidden');
    }

    function openEditModal(coupon) {
        const modal = document.getElementById('couponModal');
        const form = document.getElementById('couponForm');
        const title = document.getElementById('couponModalTitle');
        const methodContainer = document.getElementById('methodContainer');

        title.textContent = 'Edit Aturan Diskon - ' + coupon.code;
        form.action = `/admin/coupons/${coupon.id}`;
        methodContainer.innerHTML = '@method("PUT")';

        document.getElementById('couponCode').value = coupon.code;
        document.getElementById('couponName').value = coupon.name;
        document.getElementById('couponType').value = coupon.type;
        document.getElementById('couponAmount').value = coupon.amount;
        document.getElementById('couponMaxDiscount').value = coupon.max_discount || '';
        document.getElementById('couponMinPurchase').value = coupon.min_purchase || '';
        document.getElementById('couponUsageLimit').value = coupon.usage_limit || '';
        document.getElementById('couponStartDate').value = coupon.start_date ? coupon.start_date.split('T')[0] : '';
        document.getElementById('couponEndDate').value = coupon.end_date ? coupon.end_date.split('T')[0] : '';
        document.getElementById('couponIsActive').checked = !!coupon.is_active;

        handleTypeChange();
        modal.classList.remove('hidden');
    }

    function closeCouponModal() {
        document.getElementById('couponModal').classList.add('hidden');
    }

    function confirmDeleteCoupon(button) {
        Swal.fire({
            title: 'Hapus Aturan Diskon?',
            text: 'Voucher ini tidak akan bisa digunakan lagi oleh pengunjung.',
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
