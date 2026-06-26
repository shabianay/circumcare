@extends('layouts.admin')
@section('title', 'Metode Sunat')
@section('page_title', 'Manajemen Metode Sunat')

@section('content')

    <style>
        .method-card {
            transition: all 0.3s ease;
        }

        .method-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 24px rgba(0, 0, 0, 0.1);
        }

        .method-icon {
            transition: all 0.2s ease;
        }

        .method-icon:hover {
            transform: scale(1.1);
        }

        .modal-overlay {
            transition: all 0.3s ease;
        }

        .modal-content {
            animation: modalFadeIn 0.3s ease-out;
        }

        @keyframes modalFadeIn {
            from {
                opacity: 0;
                transform: scale(0.95) translateY(-20px);
            }

            to {
                opacity: 1;
                transform: scale(1) translateY(0);
            }
        }

        .price-badge {
            background: linear-gradient(135deg, #0d7a5f, #0a5e4a);
        }

        .tag-badge {
            background: linear-gradient(135deg, #c9a84c, #b8922e);
        }
    </style>

    <div class="flex justify-between items-center mb-6 flex-wrap gap-3">
        <div class="flex items-center gap-2">
            <div class="w-10 h-10 rounded-full bg-emerald-100 flex items-center justify-center">
                <i class="fas fa-syringe text-emerald-600"></i>
            </div>
            <div>
                <p class="text-sm text-gray-500">
                    <span class="font-semibold text-gray-700">{{ $methods->count() }}</span> metode terdaftar
                </p>
            </div>
        </div>
        <button onclick="document.getElementById('modalTambah').classList.remove('hidden')"
            class="inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white px-5 py-2.5 rounded-lg font-semibold transition-all shadow-sm hover:shadow-md">
            <i class="fas fa-plus"></i> Tambah Metode
        </button>
    </div>

    {{-- Grid Metode --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5 mb-6">
        @forelse($methods as $method)
            <div
                class="method-card bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md transition-all relative">

                {{-- Tag Badge --}}
                @if ($method->tag)
                    <div
                        class="absolute top-3 right-3 tag-badge text-white text-xs font-bold px-2.5 py-1 rounded-full shadow-md z-10">
                        <i class="fas fa-fire"></i> {{ $method->tag }}
                    </div>
                @endif

                {{-- Header Icon --}}
                <div class="p-5 pb-3 text-center border-b border-gray-100 bg-gradient-to-r from-gray-50 to-white">
                    <div
                        class="method-icon w-16 h-16 rounded-full bg-gradient-to-br from-emerald-500 to-emerald-700 flex items-center justify-center text-3xl mx-auto mb-3 shadow-md">
                        {{ $method->icon ?: '🔬' }}
                    </div>
                    <h3 class="font-bold text-lg text-gray-800">{{ $method->name }}</h3>
                    <p class="text-xs text-gray-500 mt-1 line-clamp-2">{{ $method->description ?: 'Tidak ada deskripsi' }}
                    </p>
                </div>

                {{-- Body --}}
                <div class="p-4 space-y-3 text-sm">
                    <div class="flex items-center justify-between">
                        <span class="text-gray-500"><i class="fas fa-tag"></i> Harga</span>
                        <span
                            class="price-badge text-white text-xs font-bold px-3 py-1 rounded-full">{{ $method->formatted_price }}</span>
                    </div>
                    @if ($method->duration_minutes)
                        <div class="flex items-center justify-between">
                            <span class="text-gray-500"><i class="far fa-clock"></i> Estimasi</span>
                            <span class="font-semibold text-gray-700">{{ $method->duration_minutes }} menit</span>
                        </div>
                    @endif
                    <div class="flex items-center justify-between">
                        <span class="text-gray-500"><i class="fas fa-chart-line"></i> Dipesan</span>
                        <span
                            class="inline-flex items-center gap-1 px-2 py-1 rounded-full text-xs font-semibold bg-blue-100 text-blue-700">
                            <i class="fas fa-calendar-check"></i>
                            {{ $method->appointments_count ?? $method->appointments()->count() }}x
                        </span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-gray-500"><i class="fas fa-sort-numeric-down"></i> Urutan</span>
                        <span class="font-semibold text-gray-700">{{ $method->sort_order }}</span>
                    </div>
                </div>

                {{-- Footer Actions --}}
                <div class="p-4 pt-0 flex gap-2 border-t border-gray-100 mt-2 pt-3">
                    <button
                        onclick="openEditModal({{ $method->id }}, '{{ $method->name }}', `{{ $method->description }}`, {{ $method->price }}, '{{ $method->icon }}', '{{ $method->tag }}', {{ $method->duration_minutes ?? 'null' }}, {{ $method->sort_order }}, {{ $method->is_active ? 'true' : 'false' }})"
                        class="flex-1 inline-flex items-center justify-center gap-1 text-xs font-semibold bg-gray-100 text-gray-600 rounded-lg px-3 py-1.5 hover:bg-emerald-100 hover:text-emerald-600 transition-all">
                        <i class="fas fa-edit"></i> Edit
                    </button>

                    <form action="{{ route('admin.treatment-methods.toggle-status', $method) }}" method="POST"
                        class="flex-1"
                        onsubmit="return confirm('{{ $method->is_active ? 'Nonaktifkan' : 'Aktifkan' }} metode ini?')">
                        @csrf @method('PATCH')
                        <button
                            class="w-full inline-flex items-center justify-center gap-1 text-xs font-semibold rounded-lg px-3 py-1.5 border transition-all
            {{ $method->is_active
                ? 'text-red-500 border-red-200 hover:bg-red-50'
                : 'text-emerald-600 border-emerald-200 hover:bg-emerald-50' }}">
                            <i class="fas {{ $method->is_active ? 'fa-ban' : 'fa-check-circle' }}"></i>
                            {{ $method->is_active ? 'Nonaktif' : 'Aktifkan' }}
                        </button>
                    </form>

                    {{-- Tombol Hapus --}}
                    <form action="{{ route('admin.treatment-methods.destroy', $method) }}" method="POST"
                        onsubmit="return confirm('Hapus metode {{ addslashes($method->name) }}? Tindakan ini tidak bisa dibatalkan.')">
                        @csrf @method('DELETE')
                        <button type="submit"
                            class="inline-flex items-center justify-center gap-1 text-xs font-semibold text-red-500 border border-red-200 rounded-lg px-2.5 py-1.5 hover:bg-red-500 hover:text-white hover:border-red-500 transition-all">
                            <i class="fas fa-trash-alt"></i>
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <div class="col-span-full bg-white rounded-xl shadow-sm border border-gray-100 p-12 text-center">
                <div class="flex flex-col items-center gap-3">
                    <i class="fas fa-syringe-slash text-5xl text-gray-300"></i>
                    <p class="text-gray-400 text-sm">Belum ada metode sunat terdaftar.</p>
                    <button onclick="document.getElementById('modalTambah').classList.remove('hidden')"
                        class="inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded-lg font-semibold transition-all mt-2">
                        <i class="fas fa-plus"></i> Tambah Metode Pertama
                    </button>
                </div>
            </div>
        @endforelse
    </div>

    {{-- Modal Tambah --}}
    <div id="modalTambah" class="modal-overlay hidden fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4"
        onclick="if(event.target === this) this.classList.add('hidden')">
        <div class="modal-content bg-white rounded-2xl w-full max-w-lg max-h-[90vh] overflow-y-auto shadow-2xl">
            <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center sticky top-0 bg-white">
                <h3 class="font-bold text-lg text-gray-800 flex items-center gap-2">
                    <i class="fas fa-plus-circle text-emerald-600"></i> Tambah Metode Sunat
                </h3>
                <button onclick="document.getElementById('modalTambah').classList.add('hidden')"
                    class="w-8 h-8 rounded-full flex items-center justify-center text-gray-400 hover:bg-gray-100 hover:text-gray-600 transition-all">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            <form action="{{ route('admin.treatment-methods.store') }}" method="POST" class="p-6 space-y-4">
                @csrf

                <div>
                    <label class="form-label text-gray-600 text-xs font-semibold uppercase tracking-wide">
                        <i class="fas fa-tag text-emerald-600 mr-1"></i> Nama Metode <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="name" class="form-input w-full focus:ring-2 focus:ring-emerald-500/20"
                        placeholder="Contoh: Laser CO2" required>
                </div>

                <div>
                    <label class="form-label text-gray-600 text-xs font-semibold uppercase tracking-wide">
                        <i class="fas fa-align-left text-emerald-600 mr-1"></i> Deskripsi
                    </label>
                    <textarea name="description" class="form-input w-full min-h-[70px] focus:ring-2 focus:ring-emerald-500/20"
                        placeholder="Jelaskan kelebihan metode ini..."></textarea>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="form-label text-gray-600 text-xs font-semibold uppercase tracking-wide">
                            <i class="fas fa-money-bill-wave text-emerald-600 mr-1"></i> Harga (Rp) <span
                                class="text-red-500">*</span>
                        </label>
                        <input type="number" name="price"
                            class="form-input w-full focus:ring-2 focus:ring-emerald-500/20" placeholder="1800000"
                            min="0" required>
                    </div>
                    <div>
                        <label class="form-label text-gray-600 text-xs font-semibold uppercase tracking-wide">
                            <i class="far fa-clock text-emerald-600 mr-1"></i> Durasi (menit)
                        </label>
                        <input type="number" name="duration_minutes"
                            class="form-input w-full focus:ring-2 focus:ring-emerald-500/20" placeholder="15"
                            min="1">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="form-label text-gray-600 text-xs font-semibold uppercase tracking-wide">
                            <i class="fas fa-smile text-emerald-600 mr-1"></i> Icon (Emoji)
                        </label>
                        <input type="text" name="icon"
                            class="form-input w-full focus:ring-2 focus:ring-emerald-500/20" placeholder="⚡"
                            maxlength="10">
                    </div>
                    <div>
                        <label class="form-label text-gray-600 text-xs font-semibold uppercase tracking-wide">
                            <i class="fas fa-certificate text-emerald-600 mr-1"></i> Tag / Badge
                        </label>
                        <input type="text" name="tag"
                            class="form-input w-full focus:ring-2 focus:ring-emerald-500/20" placeholder="Paling Populer">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="form-label text-gray-600 text-xs font-semibold uppercase tracking-wide">
                            <i class="fas fa-sort-numeric-down text-emerald-600 mr-1"></i> Urutan Tampil
                        </label>
                        <input type="number" name="sort_order"
                            class="form-input w-full focus:ring-2 focus:ring-emerald-500/20" value="0"
                            min="0">
                    </div>
                    <div>
                        <label class="form-label text-gray-600 text-xs font-semibold uppercase tracking-wide">
                            <i class="fas fa-toggle-on text-emerald-600 mr-1"></i> Status
                        </label>
                        <select name="is_active" class="form-input w-full">
                            <option value="1">Aktif</option>
                            <option value="0">Nonaktif</option>
                        </select>
                    </div>
                </div>

                <div class="flex justify-end gap-3 pt-4 border-t border-gray-100 mt-4">
                    <button type="button" onclick="document.getElementById('modalTambah').classList.add('hidden')"
                        class="inline-flex items-center gap-1 bg-gray-100 hover:bg-gray-200 text-gray-700 px-5 py-2.5 rounded-lg font-semibold transition-all">
                        <i class="fas fa-times"></i> Batal
                    </button>
                    <button type="submit"
                        class="inline-flex items-center gap-1 bg-emerald-600 hover:bg-emerald-700 text-white px-5 py-2.5 rounded-lg font-semibold transition-all shadow-sm hover:shadow-md">
                        <i class="fas fa-save"></i> Simpan Metode
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Modal Edit --}}
    <div id="modalEdit" class="modal-overlay hidden fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4"
        onclick="if(event.target === this) this.classList.add('hidden')">
        <div class="modal-content bg-white rounded-2xl w-full max-w-lg max-h-[90vh] overflow-y-auto shadow-2xl">
            <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center sticky top-0 bg-white">
                <h3 class="font-bold text-lg text-gray-800 flex items-center gap-2">
                    <i class="fas fa-edit text-emerald-600"></i> Edit Metode Sunat
                </h3>
                <button onclick="document.getElementById('modalEdit').classList.add('hidden')"
                    class="w-8 h-8 rounded-full flex items-center justify-center text-gray-400 hover:bg-gray-100 hover:text-gray-600 transition-all">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            <form id="editForm" method="POST" class="p-6 space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label class="form-label text-gray-600 text-xs font-semibold uppercase tracking-wide">
                        <i class="fas fa-tag text-emerald-600 mr-1"></i> Nama Metode <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="name" id="edit_name"
                        class="form-input w-full focus:ring-2 focus:ring-emerald-500/20" required>
                </div>

                <div>
                    <label class="form-label text-gray-600 text-xs font-semibold uppercase tracking-wide">
                        <i class="fas fa-align-left text-emerald-600 mr-1"></i> Deskripsi
                    </label>
                    <textarea name="description" id="edit_description"
                        class="form-input w-full min-h-[70px] focus:ring-2 focus:ring-emerald-500/20"></textarea>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="form-label text-gray-600 text-xs font-semibold uppercase tracking-wide">
                            <i class="fas fa-money-bill-wave text-emerald-600 mr-1"></i> Harga (Rp) <span
                                class="text-red-500">*</span>
                        </label>
                        <input type="number" name="price" id="edit_price"
                            class="form-input w-full focus:ring-2 focus:ring-emerald-500/20" min="0" required>
                    </div>
                    <div>
                        <label class="form-label text-gray-600 text-xs font-semibold uppercase tracking-wide">
                            <i class="far fa-clock text-emerald-600 mr-1"></i> Durasi (menit)
                        </label>
                        <input type="number" name="duration_minutes" id="edit_duration"
                            class="form-input w-full focus:ring-2 focus:ring-emerald-500/20" min="1">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="form-label text-gray-600 text-xs font-semibold uppercase tracking-wide">
                            <i class="fas fa-smile text-emerald-600 mr-1"></i> Icon (Emoji)
                        </label>
                        <input type="text" name="icon" id="edit_icon"
                            class="form-input w-full focus:ring-2 focus:ring-emerald-500/20" maxlength="10">
                    </div>
                    <div>
                        <label class="form-label text-gray-600 text-xs font-semibold uppercase tracking-wide">
                            <i class="fas fa-certificate text-emerald-600 mr-1"></i> Tag / Badge
                        </label>
                        <input type="text" name="tag" id="edit_tag"
                            class="form-input w-full focus:ring-2 focus:ring-emerald-500/20">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="form-label text-gray-600 text-xs font-semibold uppercase tracking-wide">
                            <i class="fas fa-sort-numeric-down text-emerald-600 mr-1"></i> Urutan Tampil
                        </label>
                        <input type="number" name="sort_order" id="edit_sort_order"
                            class="form-input w-full focus:ring-2 focus:ring-emerald-500/20" min="0">
                    </div>
                    <div>
                        <label class="form-label text-gray-600 text-xs font-semibold uppercase tracking-wide">
                            <i class="fas fa-toggle-on text-emerald-600 mr-1"></i> Status
                        </label>
                        <select name="is_active" id="edit_is_active" class="form-input w-full">
                            <option value="1">Aktif</option>
                            <option value="0">Nonaktif</option>
                        </select>
                    </div>
                </div>

                <div class="flex justify-end gap-3 pt-4 border-t border-gray-100 mt-4">
                    <button type="button" onclick="document.getElementById('modalEdit').classList.add('hidden')"
                        class="inline-flex items-center gap-1 bg-gray-100 hover:bg-gray-200 text-gray-700 px-5 py-2.5 rounded-lg font-semibold transition-all">
                        <i class="fas fa-times"></i> Batal
                    </button>
                    <button type="submit"
                        class="inline-flex items-center gap-1 bg-emerald-600 hover:bg-emerald-700 text-white px-5 py-2.5 rounded-lg font-semibold transition-all shadow-sm hover:shadow-md">
                        <i class="fas fa-save"></i> Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>

@endsection

@push('scripts')
    <script>
        function openEditModal(id, name, description, price, icon, tag, duration, sortOrder, isActive) {
            document.getElementById('edit_name').value = name;
            document.getElementById('edit_description').value = description || '';
            document.getElementById('edit_price').value = price;
            document.getElementById('edit_icon').value = icon || '';
            document.getElementById('edit_tag').value = tag === 'null' ? '' : (tag || '');
            document.getElementById('edit_duration').value = duration ?? '';
            document.getElementById('edit_sort_order').value = sortOrder ?? 0;
            document.getElementById('edit_is_active').value = isActive ? '1' : '0';

            const form = document.getElementById('editForm');
            form.action = `/admin/treatment-methods/${id}`;

            document.getElementById('modalEdit').classList.remove('hidden');
        }
    </script>
@endpush
