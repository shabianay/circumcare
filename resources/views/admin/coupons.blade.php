@extends('layouts.admin')
@section('title', 'Kupon Promo')
@section('page_title', 'Manajemen Kupon Promo')

@section('content')
<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="px-3 sm:px-6 py-2.5 sm:py-4 border-b border-gray-100 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-2 sm:gap-3 bg-gradient-to-r from-gray-50 to-white">
        <h4 class="font-bold text-xs sm:text-sm text-gray-700 flex items-center gap-2">
            <i class="fas fa-tag text-emerald-600 mr-1 sm:mr-2"></i>
            <span>Daftar Kupon</span>
        </h4>
        <button onclick="document.getElementById('modalTambah').classList.remove('hidden')"
            class="inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white px-5 py-2.5 rounded-lg font-semibold transition-all shadow-sm hover:shadow-md">
            <i class="fas fa-plus"></i> Tambah Kupon
        </button>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-[10px] sm:text-xs text-gray-500 uppercase tracking-wider border-b border-gray-100">
                <tr>
                    <th class="text-left px-4 py-3">Kode</th>
                    <th class="text-left px-4 py-3">Diskon</th>
                    <th class="text-left px-4 py-3">Min. Belanja</th>
                    <th class="text-left px-4 py-3">Pemakaian</th>
                    <th class="text-left px-4 py-3">Berlaku</th>
                    <th class="text-left px-4 py-3">Status</th>
                    <th class="text-left px-4 py-3">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($coupons as $coupon)
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3 font-mono font-bold text-emerald-600">{{ $coupon->code }}</td>
                    <td class="px-4 py-3">{{ $coupon->discount_type === 'percentage' ? $coupon->discount_value . '%' : 'Rp ' . number_format($coupon->discount_value, 0, ',', '.') }}</td>
                    <td class="px-4 py-3">{{ $coupon->min_purchase > 0 ? 'Rp ' . number_format($coupon->min_purchase, 0, ',', '.') : '-' }}</td>
                    <td class="px-4 py-3">{{ $coupon->used_count }}{{ $coupon->max_uses > 0 ? ' / ' . $coupon->max_uses : '' }}</td>
                    <td class="px-4 py-3 text-xs">{{ $coupon->valid_from->format('d/m/Y') }} - {{ $coupon->valid_until->format('d/m/Y') }}</td>
                    <td class="px-4 py-3">
                        <span class="badge {{ $coupon->isValid() ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                            {{ $coupon->isValid() ? 'Aktif' : 'Tidak Aktif' }}
                        </span>
                    </td>
                    <td class="px-4 py-3">
                        <div class="flex gap-1">
                            <button onclick="openEdit({{ $coupon->toJson() }})"
                                class="inline-flex items-center gap-1 text-xs font-semibold bg-gray-100 text-gray-600 rounded-lg px-3 py-1.5 hover:bg-emerald-100 hover:text-emerald-600 transition-all">
                                <i class="fas fa-edit"></i> Edit
                            </button>
                            <form action="{{ route('admin.coupons.destroy', $coupon) }}" method="POST" onsubmit="return confirm('Hapus kupon ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="inline-flex items-center justify-center gap-1 text-xs font-semibold text-red-500 border border-red-200 rounded-lg px-2.5 py-1.5 hover:bg-red-500 hover:text-white hover:border-red-500 transition-all">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

{{-- Modal Tambah --}}
<div id="modalTambah" class="hidden fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4" onclick="if(event.target===this)this.classList.add('hidden')">
    <div class="bg-white rounded-2xl w-full max-w-lg p-6 space-y-4">
        <h3 class="font-bold text-lg">Tambah Kupon</h3>
        <form action="{{ route('admin.coupons.store') }}" method="POST" class="space-y-3">
            @csrf
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="form-label text-xs font-semibold">Kode</label>
                    <input type="text" name="code" class="form-input w-full uppercase" placeholder="SUNAT50" required>
                </div>
                <div>
                    <label class="form-label text-xs font-semibold">Tipe</label>
                    <select name="discount_type" class="form-input w-full">
                        <option value="percentage">Persentase (%)</option>
                        <option value="fixed">Nominal (Rp)</option>
                    </select>
                </div>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="form-label text-xs font-semibold">Nilai</label>
                    <input type="number" name="discount_value" class="form-input w-full" min="1" required>
                </div>
                <div>
                    <label class="form-label text-xs font-semibold">Min. Belanja</label>
                    <input type="number" name="min_purchase" class="form-input w-full" value="0" min="0">
                </div>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="form-label text-xs font-semibold">Berlaku Dari</label>
                    <input type="date" name="valid_from" class="form-input w-full" value="{{ now()->format('Y-m-d') }}" required>
                </div>
                <div>
                    <label class="form-label text-xs font-semibold">Sampai</label>
                    <input type="date" name="valid_until" class="form-input w-full" required>
                </div>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="form-label text-xs font-semibold">Maks Pemakaian (0 = tak terbatas)</label>
                    <input type="number" name="max_uses" class="form-input w-full" value="0" min="0">
                </div>
                <div>
                    <label class="form-label text-xs font-semibold">Status</label>
                    <select name="is_active" class="form-input w-full">
                        <option value="1">Aktif</option>
                        <option value="0">Nonaktif</option>
                    </select>
                </div>
            </div>
            <div class="flex justify-end gap-3 pt-2">
                <button type="button" onclick="document.getElementById('modalTambah').classList.add('hidden')" class="bg-gray-100 hover:bg-gray-200 px-4 py-2 rounded-lg">Batal</button>
                <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded-lg">Simpan</button>
            </div>
        </form>
    </div>
</div>

{{-- Modal Edit --}}
<div id="modalEdit" class="hidden fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4" onclick="if(event.target===this)this.classList.add('hidden')">
    <div class="bg-white rounded-2xl w-full max-w-lg p-6 space-y-4">
        <h3 class="font-bold text-lg">Edit Kupon</h3>
        <form id="editForm" method="POST" class="space-y-3">
            @csrf @method('PUT')
            <div class="grid grid-cols-2 gap-3">
                <div><label class="form-label text-xs font-semibold">Kode</label><input type="text" name="code" id="edit_code" class="form-input w-full uppercase" required></div>
                <div><label class="form-label text-xs font-semibold">Tipe</label><select name="discount_type" id="edit_discount_type" class="form-input w-full"><option value="percentage">%</option><option value="fixed">Rp</option></select></div>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div><label class="form-label text-xs font-semibold">Nilai</label><input type="number" name="discount_value" id="edit_discount_value" class="form-input w-full" min="1" required></div>
                <div><label class="form-label text-xs font-semibold">Min. Belanja</label><input type="number" name="min_purchase" id="edit_min_purchase" class="form-input w-full" min="0"></div>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div><label class="form-label text-xs font-semibold">Dari</label><input type="date" name="valid_from" id="edit_valid_from" class="form-input w-full" required></div>
                <div><label class="form-label text-xs font-semibold">Sampai</label><input type="date" name="valid_until" id="edit_valid_until" class="form-input w-full" required></div>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div><label class="form-label text-xs font-semibold">Maks</label><input type="number" name="max_uses" id="edit_max_uses" class="form-input w-full" min="0"></div>
                <div><label class="form-label text-xs font-semibold">Status</label><select name="is_active" id="edit_is_active" class="form-input w-full"><option value="1">Aktif</option><option value="0">Nonaktif</option></select></div>
            </div>
            <div class="flex justify-end gap-3 pt-2">
                <button type="button" onclick="document.getElementById('modalEdit').classList.add('hidden')" class="bg-gray-100 hover:bg-gray-200 px-4 py-2 rounded-lg">Batal</button>
                <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded-lg">Simpan</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
function openEdit(c) {
    document.getElementById('edit_code').value = c.code;
    document.getElementById('edit_discount_type').value = c.discount_type;
    document.getElementById('edit_discount_value').value = c.discount_value;
    document.getElementById('edit_min_purchase').value = c.min_purchase;
    document.getElementById('edit_valid_from').value = c.valid_from;
    document.getElementById('edit_valid_until').value = c.valid_until;
    document.getElementById('edit_max_uses').value = c.max_uses;
    document.getElementById('edit_is_active').value = c.is_active ? '1' : '0';
    document.getElementById('editForm').action = `/admin/coupons/${c.id}`;
    document.getElementById('modalEdit').classList.remove('hidden');
}
</script>
@endpush
@endsection
