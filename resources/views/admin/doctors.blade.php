@extends('layouts.admin')
@section('title', 'Dokter')
@section('page_title', 'Manajemen Dokter')

@section('content')

    <style>
        .doctor-card {
            transition: all 0.3s ease;
        }

        .doctor-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 24px rgba(0, 0, 0, 0.1);
        }

        .doctor-avatar {
            transition: all 0.2s ease;
        }

        .doctor-avatar:hover {
            transform: scale(1.05);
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

        .checkbox-label {
            transition: all 0.2s ease;
        }

        .checkbox-label:hover {
            border-color: var(--color-emerald);
            background-color: var(--color-emerald-pale);
        }
    </style>

    <div class="flex justify-between items-center mb-6 flex-wrap gap-3">
        <div class="flex items-center gap-2">
            <div class="w-10 h-10 rounded-full bg-emerald-100 flex items-center justify-center">
                <i class="fas fa-user-md text-emerald-600"></i>
            </div>
            <div>
                <p class="text-sm text-gray-500">
                    <span class="font-semibold text-gray-700">{{ $doctors->count() }}</span> dokter terdaftar
                </p>
            </div>
        </div>
        <button onclick="document.getElementById('modalTambah').classList.remove('hidden')"
            class="inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white px-5 py-2.5 rounded-lg font-semibold transition-all shadow-sm hover:shadow-md">
            <i class="fas fa-plus"></i> Tambah Dokter
        </button>
    </div>

    {{-- Grid Dokter --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5 mb-6">
        @forelse($doctors as $doctor)
            <div
                class="doctor-card bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md transition-all">
                {{-- Header with status --}}
                <div class="relative">
                    <div class="absolute top-3 right-3">
                        <span
                            class="inline-flex items-center gap-1 px-2 py-1 rounded-full text-xs font-semibold {{ $doctor->is_active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500' }}">
                            <i class="fas {{ $doctor->is_active ? 'fa-circle' : 'fa-circle' }} text-xs"></i>
                            {{ $doctor->is_active ? 'Aktif' : 'Nonaktif' }}
                        </span>
                    </div>
                    <div class="p-5 pb-3 text-center border-b border-gray-100 bg-gradient-to-r from-gray-50 to-white">
                        <div
                            class="doctor-avatar w-20 h-20 rounded-full bg-gradient-to-br from-emerald-500 to-emerald-700 flex items-center justify-center text-white text-2xl font-bold mx-auto mb-3 shadow-md">
                            {{ strtoupper(substr(explode(' ', $doctor->name)[1] ?? $doctor->name, 0, 1)) }}{{ strtoupper(substr(explode(' ', $doctor->name)[2] ?? '', 0, 1)) }}
                        </div>
                        <h3 class="font-bold text-gray-800">{{ $doctor->name }}</h3>
                        <p class="text-xs text-gray-500 mt-1">{{ $doctor->specialization }}</p>
                        <div class="flex items-center justify-center gap-1 mt-2 text-xs text-emerald-600">
                            <i class="fas fa-star text-gold"></i> {{ $doctor->rating }} •
                            <i class="fas fa-users"></i> {{ number_format($doctor->total_patients) }} pasien
                        </div>
                    </div>
                </div>

                {{-- Body --}}
                <div class="p-4 space-y-2 text-sm">
                    <div class="flex items-center gap-2 text-gray-600">
                        <i class="fas fa-map-marker-alt text-emerald-600 w-4"></i>
                        <span
                            class="text-xs">{{ $branches->whereIn('id', $doctor->branch_ids)->pluck('name')->join(', ') }}</span>
                    </div>
                    <div class="flex items-center gap-2 text-gray-600">
                        <i class="far fa-clock text-emerald-600 w-4"></i>
                        <span
                            class="text-xs">{{ substr($doctor->work_start, 0, 5) }}–{{ substr($doctor->work_end, 0, 5) }}
                            WIB</span>
                    </div>
                    <div class="flex items-center gap-2 text-gray-600">
                        <i class="fas fa-users text-emerald-600 w-4"></i>
                        <span class="text-xs">Kuota harian: <strong class="text-gray-800">{{ $doctor->daily_quota }}
                                pasien</strong></span>
                    </div>
                </div>

                {{-- Footer Actions --}}
                <div class="p-4 pt-0 flex gap-2">
                    <button onclick='openEditModal({{ $doctor->toJson() }})'
                        class="flex-1 inline-flex items-center justify-center gap-1 text-xs font-semibold bg-gray-100 text-gray-600 rounded-lg px-3 py-1.5 hover:bg-emerald-100 hover:text-emerald-600 transition-all">
                        <i class="fas fa-edit"></i> Edit
                    </button>

                    @if ($doctor->is_active)
                        <form action="{{ route('admin.doctors.toggle-status', $doctor) }}" method="POST" class="flex-1">
                            @csrf @method('PATCH')
                            <button type="submit" onclick="return confirm('Nonaktifkan dokter ini?')"
                                class="w-full inline-flex items-center justify-center gap-1 text-xs font-semibold bg-red-50 text-red-500 rounded-lg px-3 py-1.5 hover:bg-red-100 transition-all">
                                <i class="fas fa-ban"></i> Nonaktif
                            </button>
                        </form>
                    @else
                        <form action="{{ route('admin.doctors.toggle-status', $doctor) }}" method="POST" class="flex-1">
                            @csrf @method('PATCH')
                            <button type="submit" onclick="return confirm('Aktifkan dokter ini?')"
                                class="w-full inline-flex items-center justify-center gap-1 text-xs font-semibold bg-emerald-50 text-emerald-600 rounded-lg px-3 py-1.5 hover:bg-emerald-100 transition-all">
                                <i class="fas fa-check-circle"></i> Aktifkan
                            </button>
                        </form>
                    @endif

                    {{-- Tombol Hapus --}}
                    <form action="{{ route('admin.doctors.destroy', $doctor) }}" method="POST"
                        onsubmit="return confirm('Hapus dokter {{ addslashes($doctor->name) }}? Tindakan ini tidak bisa dibatalkan.')">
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
                    <i class="fas fa-user-md-slash text-5xl text-gray-300"></i>
                    <p class="text-gray-400 text-sm">Belum ada dokter terdaftar.</p>
                    <button onclick="document.getElementById('modalTambah').classList.remove('hidden')"
                        class="inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded-lg font-semibold transition-all mt-2">
                        <i class="fas fa-plus"></i> Tambah Dokter Pertama
                    </button>
                </div>
            </div>
        @endforelse
    </div>

    {{-- Modal Tambah Dokter --}}
    <div id="modalTambah" class="modal-overlay hidden fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4"
        onclick="if(event.target === this) this.classList.add('hidden')">
        <div class="modal-content bg-white rounded-2xl w-full max-w-lg max-h-[90vh] overflow-y-auto shadow-2xl">
            <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center sticky top-0 bg-white">
                <h3 class="font-bold text-lg text-gray-800 flex items-center gap-2">
                    <i class="fas fa-user-plus text-emerald-600"></i> Tambah Dokter Baru
                </h3>
                <button onclick="document.getElementById('modalTambah').classList.add('hidden')"
                    class="w-8 h-8 rounded-full flex items-center justify-center text-gray-400 hover:bg-gray-100 hover:text-gray-600 transition-all">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            <form action="{{ route('admin.doctors.store') }}" method="POST" class="p-6 space-y-4">
                @csrf

                <div>
                    <label class="form-label text-gray-600 text-xs font-semibold uppercase tracking-wide">
                        <i class="fas fa-user text-emerald-600 mr-1"></i> Nama Lengkap + Gelar <span
                            class="text-red-500">*</span>
                    </label>
                    <input type="text" name="name" class="form-input w-full focus:ring-2 focus:ring-emerald-500/20"
                        placeholder="dr. Nama Dokter, Sp.X" required>
                </div>

                <div>
                    <label class="form-label text-gray-600 text-xs font-semibold uppercase tracking-wide">
                        <i class="fas fa-stethoscope text-emerald-600 mr-1"></i> Spesialisasi <span
                            class="text-red-500">*</span>
                    </label>
                    <input type="text" name="specialization"
                        class="form-input w-full focus:ring-2 focus:ring-emerald-500/20" placeholder="Spesialis Bedah Umum"
                        required>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="form-label text-gray-600 text-xs font-semibold uppercase tracking-wide">
                            <i class="fas fa-users text-emerald-600 mr-1"></i> Kuota Harian <span
                                class="text-red-500">*</span>
                        </label>
                        <input type="number" name="daily_quota"
                            class="form-input w-full focus:ring-2 focus:ring-emerald-500/20" value="10" min="1"
                            max="50" required>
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

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="form-label text-gray-600 text-xs font-semibold uppercase tracking-wide">
                            <i class="fas fa-hourglass-start text-emerald-600 mr-1"></i> Jam Mulai <span
                                class="text-red-500">*</span>
                        </label>
                        <input type="time" name="work_start"
                            class="form-input w-full focus:ring-2 focus:ring-emerald-500/20" value="08:00" required>
                    </div>
                    <div>
                        <label class="form-label text-gray-600 text-xs font-semibold uppercase tracking-wide">
                            <i class="fas fa-hourglass-end text-emerald-600 mr-1"></i> Jam Selesai <span
                                class="text-red-500">*</span>
                        </label>
                        <input type="time" name="work_end"
                            class="form-input w-full focus:ring-2 focus:ring-emerald-500/20" value="17:00" required>
                    </div>
                </div>

                <div>
                    <label class="form-label text-gray-600 text-xs font-semibold uppercase tracking-wide">
                        <i class="fas fa-building text-emerald-600 mr-1"></i> Cabang Praktik <span
                            class="text-red-500">*</span>
                    </label>
                    <div class="grid grid-cols-2 gap-2 mt-2">
                        @foreach ($branches as $branch)
                            <label
                                class="checkbox-label flex items-center gap-2 text-sm cursor-pointer border border-gray-200 rounded-lg px-3 py-2 hover:border-emerald-300 transition-all">
                                <input type="checkbox" name="branch_ids[]" value="{{ $branch->id }}"
                                    class="rounded border-gray-300 text-emerald-600 focus:ring-emerald-500">
                                <span class="text-gray-700">{{ $branch->name }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <div>
                    <label class="form-label text-gray-600 text-xs font-semibold uppercase tracking-wide">
                        <i class="fas fa-calendar-week text-emerald-600 mr-1"></i> Hari Praktik <span
                            class="text-red-500">*</span>
                    </label>
                    <div class="grid grid-cols-4 gap-2 mt-2">
                        @foreach (['1' => 'Sen', '2' => 'Sel', '3' => 'Rab', '4' => 'Kam', '5' => 'Jum', '6' => 'Sab', '7' => 'Min'] as $val => $label)
                            <label
                                class="checkbox-label flex items-center justify-center gap-1 text-xs cursor-pointer border border-gray-200 rounded-lg px-2 py-2 hover:border-emerald-300 transition-all">
                                <input type="checkbox" name="work_days[]" value="{{ $val }}"
                                    class="rounded border-gray-300 text-emerald-600 focus:ring-emerald-500">
                                {{ $label }}
                            </label>
                        @endforeach
                    </div>
                </div>

                <div class="flex justify-end gap-3 pt-4 border-t border-gray-100 mt-4">
                    <button type="button" onclick="document.getElementById('modalTambah').classList.add('hidden')"
                        class="inline-flex items-center gap-1 bg-gray-100 hover:bg-gray-200 text-gray-700 px-5 py-2.5 rounded-lg font-semibold transition-all">
                        <i class="fas fa-times"></i> Batal
                    </button>
                    <button type="submit"
                        class="inline-flex items-center gap-1 bg-emerald-600 hover:bg-emerald-700 text-white px-5 py-2.5 rounded-lg font-semibold transition-all shadow-sm hover:shadow-md">
                        <i class="fas fa-save"></i> Simpan Dokter
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Modal Edit Dokter --}}
    <div id="modalEdit" class="modal-overlay hidden fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4"
        onclick="if(event.target === this) this.classList.add('hidden')">
        <div class="modal-content bg-white rounded-2xl w-full max-w-lg max-h-[90vh] overflow-y-auto shadow-2xl">
            <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center sticky top-0 bg-white">
                <h3 class="font-bold text-lg text-gray-800 flex items-center gap-2">
                    <i class="fas fa-user-edit text-emerald-600"></i> Edit Dokter
                </h3>
                <button onclick="document.getElementById('modalEdit').classList.add('hidden')"
                    class="w-8 h-8 rounded-full flex items-center justify-center text-gray-400 hover:bg-gray-100 hover:text-gray-600 transition-all">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            <form id="editForm" method="POST" class="p-6 space-y-4">
                @csrf @method('PUT')

                <div>
                    <label class="form-label text-gray-600 text-xs font-semibold uppercase tracking-wide">Nama Lengkap + Gelar</label>
                    <input type="text" name="name" id="edit_name" class="form-input w-full" required>
                </div>
                <div>
                    <label class="form-label text-gray-600 text-xs font-semibold uppercase tracking-wide">Spesialisasi</label>
                    <input type="text" name="specialization" id="edit_specialization" class="form-input w-full" required>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="form-label text-gray-600 text-xs font-semibold uppercase tracking-wide">Kuota Harian</label>
                        <input type="number" name="daily_quota" id="edit_daily_quota" class="form-input w-full" min="1" max="50" required>
                    </div>
                    <div>
                        <label class="form-label text-gray-600 text-xs font-semibold uppercase tracking-wide">Status</label>
                        <select name="is_active" id="edit_is_active" class="form-input w-full">
                            <option value="1">Aktif</option>
                            <option value="0">Nonaktif</option>
                        </select>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="form-label text-gray-600 text-xs font-semibold uppercase tracking-wide">Jam Mulai</label>
                        <input type="time" name="work_start" id="edit_work_start" class="form-input w-full" required>
                    </div>
                    <div>
                        <label class="form-label text-gray-600 text-xs font-semibold uppercase tracking-wide">Jam Selesai</label>
                        <input type="time" name="work_end" id="edit_work_end" class="form-input w-full" required>
                    </div>
                </div>
                <div>
                    <label class="form-label text-gray-600 text-xs font-semibold uppercase tracking-wide">Cabang Praktik</label>
                    <div class="grid grid-cols-2 gap-2 mt-2" id="edit_branch_ids_container">
                        @foreach ($branches as $branch)
                            <label class="checkbox-label flex items-center gap-2 text-sm cursor-pointer border border-gray-200 rounded-lg px-3 py-2">
                                <input type="checkbox" name="branch_ids[]" value="{{ $branch->id }}"
                                    class="edit-branch-checkbox rounded border-gray-300 text-emerald-600 focus:ring-emerald-500">
                                <span class="text-gray-700">{{ $branch->name }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>
                <div>
                    <label class="form-label text-gray-600 text-xs font-semibold uppercase tracking-wide">Hari Praktik</label>
                    <div class="grid grid-cols-4 gap-2 mt-2" id="edit_work_days_container">
                        @foreach (['1' => 'Sen', '2' => 'Sel', '3' => 'Rab', '4' => 'Kam', '5' => 'Jum', '6' => 'Sab', '7' => 'Min'] as $val => $label)
                            <label class="checkbox-label flex items-center justify-center gap-1 text-xs cursor-pointer border border-gray-200 rounded-lg px-2 py-2">
                                <input type="checkbox" name="work_days[]" value="{{ $val }}"
                                    class="edit-day-checkbox rounded border-gray-300 text-emerald-600 focus:ring-emerald-500">
                                {{ $label }}
                            </label>
                        @endforeach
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
function openEditModal(doctor) {
    document.getElementById('edit_name').value = doctor.name;
    document.getElementById('edit_specialization').value = doctor.specialization;
    document.getElementById('edit_daily_quota').value = doctor.daily_quota;
    document.getElementById('edit_is_active').value = doctor.is_active ? '1' : '0';
    document.getElementById('edit_work_start').value = doctor.work_start ? doctor.work_start.substring(0, 5) : '';
    document.getElementById('edit_work_end').value = doctor.work_end ? doctor.work_end.substring(0, 5) : '';

    // Branch checkboxes
    const branchIds = (doctor.branch_ids || []).map(Number);
    document.querySelectorAll('#edit_branch_ids_container .edit-branch-checkbox').forEach(cb => {
        cb.checked = branchIds.includes(parseInt(cb.value));
    });

    // Work days checkboxes
    const workDays = (doctor.work_days || []).map(Number);
    document.querySelectorAll('#edit_work_days_container .edit-day-checkbox').forEach(cb => {
        cb.checked = workDays.includes(parseInt(cb.value));
    });

    document.getElementById('editForm').action = `/admin/doctors/${doctor.id}`;
    document.getElementById('modalEdit').classList.remove('hidden');
}
</script>
@endpush
