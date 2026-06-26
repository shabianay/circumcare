@extends('layouts.admin')
@section('title', 'Cabang')
@section('page_title', 'Manajemen Cabang')

@section('content')

    <style>
        .branch-card {
            transition: all 0.3s ease;
        }

        .branch-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 24px rgba(0, 0, 0, 0.1);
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

        .checkbox-day {
            transition: all 0.2s ease;
        }

        .checkbox-day:hover {
            border-color: var(--color-emerald);
            background-color: var(--color-emerald-pale);
        }

        .branch-status {
            transition: all 0.2s ease;
        }
    </style>

    <div class="flex justify-between items-center mb-6 flex-wrap gap-3">
        <div class="flex items-center gap-2">
            <div class="w-10 h-10 rounded-full bg-emerald-100 flex items-center justify-center">
                <i class="fas fa-syringe text-emerald-600"></i>
            </div>
            <div>
                <p class="text-sm text-gray-500">
                    <span class="font-semibold text-gray-700">{{ $branches->count() }}</span> cabang terdaftar
                </p>
            </div>
        </div>
        <button onclick="document.getElementById('modalCabang').classList.remove('hidden')"
            class="inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white px-5 py-2.5 rounded-lg font-semibold transition-all shadow-sm hover:shadow-md">
            <i class="fas fa-plus"></i> Tambah Cabang
        </button>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
        @forelse($branches as $branch)
            <div
                class="branch-card bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md transition-all relative">

                {{-- Header --}}
                <div class="p-5 pb-3 border-b border-gray-100 bg-gradient-to-r from-gray-50 to-white">
                    <div class="flex items-center justify-between mb-2">
                        <div class="w-12 h-12 rounded-xl bg-emerald-100 flex items-center justify-center">
                            <i class="fas fa-building text-emerald-600 text-xl"></i>
                        </div>
                        <div
                            class="branch-status inline-flex items-center gap-1 px-2 py-1 rounded-full text-xs font-semibold {{ $branch->is_active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500' }}">
                            <i class="fas {{ $branch->is_active ? 'fa-circle' : 'fa-circle' }} text-xs"></i>
                            {{ $branch->is_active ? 'Aktif' : 'Nonaktif' }}
                        </div>
                    </div>
                    <h3 class="font-bold text-lg text-gray-800">{{ $branch->name }}</h3>
                    <p class="text-xs text-gray-500 mt-1 flex items-start gap-1">
                        <i class="fas fa-map-marker-alt text-gray-400 text-xs mt-0.5"></i>
                        {{ $branch->address }}, {{ $branch->city }}
                    </p>
                </div>

                {{-- Body --}}
                <div class="p-4 space-y-2 text-sm">
                    <div class="flex items-center gap-2 text-gray-600">
                        <i class="far fa-clock text-emerald-600 w-4"></i>
                        <span class="text-xs">{{ substr($branch->open_time, 0, 5) }} –
                            {{ substr($branch->close_time, 0, 5) }} WIB</span>
                    </div>
                    @if ($branch->phone)
                        <div class="flex items-center gap-2 text-gray-600">
                            <i class="fas fa-phone text-emerald-600 w-4"></i>
                            <span class="text-xs">{{ $branch->phone }}</span>
                        </div>
                    @endif
                    <div class="flex items-center gap-2 text-gray-600">
                        <i class="fas fa-calendar-check text-emerald-600 w-4"></i>
                        <span class="text-xs">{{ $branch->appointments_count }} total booking</span>
                    </div>
                    @if ($branch->open_days)
                        <div class="flex items-center gap-2 text-gray-600 pt-1">
                            <i class="fas fa-calendar-week text-emerald-600 w-4"></i>
                            <div class="flex flex-wrap gap-1">
                                @php
                                    $dayNames = [
                                        '1' => 'Sen',
                                        '2' => 'Sel',
                                        '3' => 'Rab',
                                        '4' => 'Kam',
                                        '5' => 'Jum',
                                        '6' => 'Sab',
                                        '7' => 'Min',
                                    ];
                                    $openDays = is_array($branch->open_days)
                                        ? $branch->open_days
                                        : json_decode($branch->open_days, true) ?? [];
                                @endphp
                                @foreach ($dayNames as $key => $label)
                                    <span
                                        class="text-xs px-1.5 py-0.5 rounded {{ in_array($key, $openDays) ? 'bg-emerald-100 text-emerald-700' : 'bg-gray-100 text-gray-400' }}">
                                        {{ $label }}
                                    </span>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>

                {{-- Footer Actions --}}
                <div class="p-4 pt-0 flex gap-2 border-t border-gray-100 mt-2 pt-3">
                    <button
                        onclick="openEditModal({{ $branch->id }}, '{{ $branch->name }}', `{{ $branch->address }}`, '{{ $branch->city }}', '{{ $branch->phone }}', '{{ substr($branch->open_time, 0, 5) }}', '{{ substr($branch->close_time, 0, 5) }}', {{ json_encode($branch->open_days) }}, {{ $branch->is_active ? 'true' : 'false' }})"
                        class="flex-1 inline-flex items-center justify-center gap-1 text-xs font-semibold bg-gray-100 text-gray-600 rounded-lg px-3 py-1.5 hover:bg-emerald-100 hover:text-emerald-600 transition-all">
                        <i class="fas fa-edit"></i> Edit
                    </button>

                    @if ($branch->is_active)
                        <form action="{{ route('admin.branches.toggle-status', $branch) }}" method="POST" class="flex-1"
                            onsubmit="return confirm('Nonaktifkan cabang ini?')">
                            @csrf @method('PATCH')
                            <button
                                class="w-full inline-flex items-center justify-center gap-1 text-xs font-semibold text-red-500 border border-red-200 rounded-lg px-3 py-1.5 hover:bg-red-50 transition-all">
                                <i class="fas fa-ban"></i> Nonaktif
                            </button>
                        </form>
                    @else
                        <form action="{{ route('admin.branches.toggle-status', $branch) }}" method="POST" class="flex-1"
                            onsubmit="return confirm('Aktifkan cabang ini?')">
                            @csrf @method('PATCH')
                            <button
                                class="w-full inline-flex items-center justify-center gap-1 text-xs font-semibold text-emerald-600 border border-emerald-200 rounded-lg px-3 py-1.5 hover:bg-emerald-50 transition-all">
                                <i class="fas fa-check-circle"></i> Aktifkan
                            </button>
                        </form>
                    @endif

                    {{-- Tombol Hapus --}}
                    <form action="{{ route('admin.branches.destroy', $branch) }}" method="POST"
                        onsubmit="return confirm('Hapus cabang {{ addslashes($branch->name) }}? Tindakan ini tidak bisa dibatalkan.')">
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
                    <i class="fas fa-building-slash text-5xl text-gray-300"></i>
                    <p class="text-gray-400 text-sm">Belum ada cabang terdaftar.</p>
                    <button onclick="document.getElementById('modalCabang').classList.remove('hidden')"
                        class="inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded-lg font-semibold transition-all mt-2">
                        <i class="fas fa-plus"></i> Tambah Cabang Pertama
                    </button>
                </div>
            </div>
        @endforelse
    </div>

    {{-- Modal Tambah Cabang --}}
    <div id="modalCabang" class="modal-overlay hidden fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4"
        onclick="if(event.target === this) this.classList.add('hidden')">
        <div class="modal-content bg-white rounded-2xl w-full max-w-md max-h-[90vh] overflow-y-auto shadow-2xl">
            <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center sticky top-0 bg-white">
                <h3 class="font-bold text-lg text-gray-800 flex items-center gap-2">
                    <i class="fas fa-plus-circle text-emerald-600"></i> Tambah Cabang Baru
                </h3>
                <button onclick="document.getElementById('modalCabang').classList.add('hidden')"
                    class="w-8 h-8 rounded-full flex items-center justify-center text-gray-400 hover:bg-gray-100 hover:text-gray-600 transition-all">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            <form action="{{ route('admin.branches.store') }}" method="POST" class="p-6 space-y-4">
                @csrf

                <div>
                    <label class="form-label text-gray-600 text-xs font-semibold uppercase tracking-wide">
                        <i class="fas fa-building text-emerald-600 mr-1"></i> Nama Cabang <span
                            class="text-red-500">*</span>
                    </label>
                    <input type="text" name="name" class="form-input w-full focus:ring-2 focus:ring-emerald-500/20"
                        placeholder="Cabang Kota X" required>
                </div>

                <div>
                    <label class="form-label text-gray-600 text-xs font-semibold uppercase tracking-wide">
                        <i class="fas fa-map-marker-alt text-emerald-600 mr-1"></i> Alamat Lengkap <span
                            class="text-red-500">*</span>
                    </label>
                    <textarea name="address" class="form-input w-full min-h-[70px] focus:ring-2 focus:ring-emerald-500/20"
                        placeholder="Jl. Contoh No. 1..." required></textarea>
                </div>

                <div>
                    <label class="form-label text-gray-600 text-xs font-semibold uppercase tracking-wide">
                        <i class="fas fa-city text-emerald-600 mr-1"></i> Kota <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="city" class="form-input w-full focus:ring-2 focus:ring-emerald-500/20"
                        placeholder="Nama Kota" required>
                </div>

                <div>
                    <label class="form-label text-gray-600 text-xs font-semibold uppercase tracking-wide">
                        <i class="fas fa-phone text-emerald-600 mr-1"></i> Nomor Telepon
                    </label>
                    <input type="text" name="phone" class="form-input w-full focus:ring-2 focus:ring-emerald-500/20"
                        placeholder="021-xxxxxxxx">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="form-label text-gray-600 text-xs font-semibold uppercase tracking-wide">
                            <i class="fas fa-hourglass-start text-emerald-600 mr-1"></i> Jam Buka <span
                                class="text-red-500">*</span>
                        </label>
                        <input type="time" name="open_time"
                            class="form-input w-full focus:ring-2 focus:ring-emerald-500/20" value="08:00" required>
                    </div>
                    <div>
                        <label class="form-label text-gray-600 text-xs font-semibold uppercase tracking-wide">
                            <i class="fas fa-hourglass-end text-emerald-600 mr-1"></i> Jam Tutup <span
                                class="text-red-500">*</span>
                        </label>
                        <input type="time" name="close_time"
                            class="form-input w-full focus:ring-2 focus:ring-emerald-500/20" value="17:00" required>
                    </div>
                </div>

                <div>
                    <label class="form-label text-gray-600 text-xs font-semibold uppercase tracking-wide">
                        <i class="fas fa-calendar-week text-emerald-600 mr-1"></i> Hari Buka <span
                            class="text-red-500">*</span>
                    </label>
                    <div class="grid grid-cols-4 gap-2 mt-2">
                        @foreach (['1' => 'Sen', '2' => 'Sel', '3' => 'Rab', '4' => 'Kam', '5' => 'Jum', '6' => 'Sab', '7' => 'Min'] as $val => $label)
                            <label
                                class="checkbox-day flex items-center justify-center gap-1 text-xs cursor-pointer border border-gray-200 rounded-lg px-2 py-2 hover:border-emerald-300 transition-all">
                                <input type="checkbox" name="open_days[]" value="{{ $val }}"
                                    class="rounded border-gray-300 text-emerald-600 focus:ring-emerald-500" checked>
                                {{ $label }}
                            </label>
                        @endforeach
                    </div>
                </div>

                <div class="flex justify-end gap-3 pt-4 border-t border-gray-100 mt-4">
                    <button type="button" onclick="document.getElementById('modalCabang').classList.add('hidden')"
                        class="inline-flex items-center gap-1 bg-gray-100 hover:bg-gray-200 text-gray-700 px-5 py-2.5 rounded-lg font-semibold transition-all">
                        <i class="fas fa-times"></i> Batal
                    </button>
                    <button type="submit"
                        class="inline-flex items-center gap-1 bg-emerald-600 hover:bg-emerald-700 text-white px-5 py-2.5 rounded-lg font-semibold transition-all shadow-sm hover:shadow-md">
                        <i class="fas fa-save"></i> Simpan Cabang
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Modal Edit Cabang --}}
    <div id="modalEditCabang"
        class="modal-overlay hidden fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4"
        onclick="if(event.target === this) this.classList.add('hidden')">
        <div class="modal-content bg-white rounded-2xl w-full max-w-md max-h-[90vh] overflow-y-auto shadow-2xl">
            <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center sticky top-0 bg-white">
                <h3 class="font-bold text-lg text-gray-800 flex items-center gap-2">
                    <i class="fas fa-edit text-emerald-600"></i> Edit Cabang
                </h3>
                <button onclick="document.getElementById('modalEditCabang').classList.add('hidden')"
                    class="w-8 h-8 rounded-full flex items-center justify-center text-gray-400 hover:bg-gray-100 hover:text-gray-600 transition-all">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            <form id="editBranchForm" method="POST" class="p-6 space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label class="form-label text-gray-600 text-xs font-semibold uppercase tracking-wide">
                        <i class="fas fa-building text-emerald-600 mr-1"></i> Nama Cabang <span
                            class="text-red-500">*</span>
                    </label>
                    <input type="text" name="name" id="edit_name"
                        class="form-input w-full focus:ring-2 focus:ring-emerald-500/20" required>
                </div>

                <div>
                    <label class="form-label text-gray-600 text-xs font-semibold uppercase tracking-wide">
                        <i class="fas fa-map-marker-alt text-emerald-600 mr-1"></i> Alamat Lengkap <span
                            class="text-red-500">*</span>
                    </label>
                    <textarea name="address" id="edit_address"
                        class="form-input w-full min-h-[70px] focus:ring-2 focus:ring-emerald-500/20" required></textarea>
                </div>

                <div>
                    <label class="form-label text-gray-600 text-xs font-semibold uppercase tracking-wide">
                        <i class="fas fa-city text-emerald-600 mr-1"></i> Kota <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="city" id="edit_city"
                        class="form-input w-full focus:ring-2 focus:ring-emerald-500/20" required>
                </div>

                <div>
                    <label class="form-label text-gray-600 text-xs font-semibold uppercase tracking-wide">
                        <i class="fas fa-phone text-emerald-600 mr-1"></i> Nomor Telepon
                    </label>
                    <input type="text" name="phone" id="edit_phone"
                        class="form-input w-full focus:ring-2 focus:ring-emerald-500/20" placeholder="021-xxxxxxxx">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="form-label text-gray-600 text-xs font-semibold uppercase tracking-wide">
                            <i class="fas fa-hourglass-start text-emerald-600 mr-1"></i> Jam Buka <span
                                class="text-red-500">*</span>
                        </label>
                        <input type="time" name="open_time" id="edit_open_time"
                            class="form-input w-full focus:ring-2 focus:ring-emerald-500/20" required>
                    </div>
                    <div>
                        <label class="form-label text-gray-600 text-xs font-semibold uppercase tracking-wide">
                            <i class="fas fa-hourglass-end text-emerald-600 mr-1"></i> Jam Tutup <span
                                class="text-red-500">*</span>
                        </label>
                        <input type="time" name="close_time" id="edit_close_time"
                            class="form-input w-full focus:ring-2 focus:ring-emerald-500/20" required>
                    </div>
                </div>

                <div>
                    <label class="form-label text-gray-600 text-xs font-semibold uppercase tracking-wide">
                        <i class="fas fa-calendar-week text-emerald-600 mr-1"></i> Hari Buka <span
                            class="text-red-500">*</span>
                    </label>
                    <div class="grid grid-cols-4 gap-2 mt-2" id="edit_open_days_container">
                        @foreach (['1' => 'Sen', '2' => 'Sel', '3' => 'Rab', '4' => 'Kam', '5' => 'Jum', '6' => 'Sab', '7' => 'Min'] as $val => $label)
                            <label
                                class="checkbox-day flex items-center justify-center gap-1 text-xs cursor-pointer border border-gray-200 rounded-lg px-2 py-2 hover:border-emerald-300 transition-all">
                                <input type="checkbox" name="open_days[]" value="{{ $val }}"
                                    class="edit-day-checkbox rounded border-gray-300 text-emerald-600 focus:ring-emerald-500">
                                {{ $label }}
                            </label>
                        @endforeach
                    </div>
                </div>

                <div class="flex justify-end gap-3 pt-4 border-t border-gray-100 mt-4">
                    <button type="button" onclick="document.getElementById('modalEditCabang').classList.add('hidden')"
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
        function openEditModal(id, name, address, city, phone, openTime, closeTime, openDays, isActive) {
            document.getElementById('edit_name').value = name;
            document.getElementById('edit_address').value = address;
            document.getElementById('edit_city').value = city;
            document.getElementById('edit_phone').value = phone || '';
            document.getElementById('edit_open_time').value = openTime;
            document.getElementById('edit_close_time').value = closeTime;

            // Handle open days checkboxes
            let openDaysArray = [];
            if (typeof openDays === 'string') {
                try {
                    openDaysArray = JSON.parse(openDays);
                } catch (e) {
                    // Legacy: comma-separated string "1,2,3,4,5,6"
                    openDaysArray = openDays.split(',').filter(Boolean);
                }
            } else if (Array.isArray(openDays)) {
                openDaysArray = openDays;
            }

            document.querySelectorAll('.edit-day-checkbox').forEach(checkbox => {
                checkbox.checked = openDaysArray.includes(checkbox.value);
            });

            const form = document.getElementById('editBranchForm');
            form.action = `/admin/branches/${id}`;

            document.getElementById('modalEditCabang').classList.remove('hidden');
        }
    </script>
@endpush
