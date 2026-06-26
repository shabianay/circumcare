@extends('layouts.admin')
@section('title', 'Detail Pasien')
@section('page_title', 'Detail Pasien')

@section('content')

    <style>
        .info-card {
            transition: all 0.3s ease;
        }

        .info-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
        }

        .appointment-item {
            transition: all 0.2s ease;
        }

        .appointment-item:hover {
            background-color: #f9fafb;
            transform: translateX(4px);
        }

        .avatar-wrapper {
            background: linear-gradient(135deg, #0d7a5f, #0a5e4a);
        }

        .form-input:focus {
            border-color: #0d7a5f;
            box-shadow: 0 0 0 3px rgba(13, 122, 95, 0.1);
        }
    </style>

    <div class="mb-5">
        <a href="{{ route('admin.patients.index') }}"
            class="inline-flex items-center gap-2 text-sm text-gray-500 hover:text-emerald-600 transition-colors">
            <i class="fas fa-arrow-left"></i> Kembali ke Daftar Pasien
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- Kolom Kiri: Edit Data Pasien --}}
        <div class="lg:col-span-1 space-y-5">
            <div class="info-card bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                {{-- Header Avatar --}}
                <div class="bg-gradient-to-r from-emerald-600 to-emerald-700 px-6 py-6 text-center">
                    <div
                        class="avatar-wrapper w-20 h-20 rounded-full flex items-center justify-center text-white text-3xl font-bold mx-auto mb-3 shadow-lg ring-4 ring-white/20">
                        {{ strtoupper(substr($patient->patient_name, 0, 1)) }}
                    </div>
                    <h3 class="text-white font-bold text-lg">{{ $patient->patient_name }}</h3>
                    <p class="text-white/80 text-sm flex items-center justify-center gap-1">
                        <i class="fas fa-hourglass-half"></i> {{ $patient->age }} tahun
                    </p>
                </div>

                {{-- Form Edit --}}
                <form action="{{ route('admin.patients.update', $patient) }}" method="POST" class="p-5 space-y-4">
                    @csrf
                    @method('PUT')

                    <div>
                        <label class="form-label text-gray-600 text-xs font-semibold uppercase tracking-wide">
                            <i class="fas fa-child text-emerald-600 mr-1"></i> Nama Anak
                        </label>
                        <input type="text" name="patient_name" value="{{ old('patient_name', $patient->patient_name) }}"
                            class="form-input w-full focus:ring-2 focus:ring-emerald-500/20" required>
                    </div>

                    <div>
                        <label class="form-label text-gray-600 text-xs font-semibold uppercase tracking-wide">
                            <i class="fas fa-birthday-cake text-emerald-600 mr-1"></i> Tanggal Lahir
                        </label>
                        <input type="date" name="birth_date"
                            value="{{ old('birth_date', $patient->birth_date->format('Y-m-d')) }}"
                            class="form-input w-full focus:ring-2 focus:ring-emerald-500/20" required>
                    </div>

                    <div>
                        <label class="form-label text-gray-600 text-xs font-semibold uppercase tracking-wide">
                            <i class="fas fa-weight-scale text-emerald-600 mr-1"></i> Berat Badan (kg)
                        </label>
                        <input type="number" name="weight" value="{{ old('weight', $patient->weight) }}"
                            class="form-input w-full focus:ring-2 focus:ring-emerald-500/20" placeholder="kg">
                    </div>

                    <div>
                        <label class="form-label text-gray-600 text-xs font-semibold uppercase tracking-wide">
                            <i class="fas fa-user text-emerald-600 mr-1"></i> Nama Orang Tua
                        </label>
                        <input type="text" name="parent_name" value="{{ old('parent_name', $patient->parent_name) }}"
                            class="form-input w-full focus:ring-2 focus:ring-emerald-500/20" required>
                    </div>

                    <div>
                        <label class="form-label text-gray-600 text-xs font-semibold uppercase tracking-wide">
                            <i class="fab fa-whatsapp text-emerald-600 mr-1"></i> WhatsApp
                        </label>
                        <input type="tel" name="whatsapp" value="{{ old('whatsapp', $patient->whatsapp) }}"
                            class="form-input w-full focus:ring-2 focus:ring-emerald-500/20" required>
                    </div>

                    <div>
                        <label class="form-label text-gray-600 text-xs font-semibold uppercase tracking-wide">
                            <i class="fas fa-envelope text-emerald-600 mr-1"></i> Email
                        </label>
                        <input type="email" name="email" value="{{ old('email', $patient->email) }}"
                            class="form-input w-full focus:ring-2 focus:ring-emerald-500/20">
                    </div>

                    <div>
                        <label class="form-label text-gray-600 text-xs font-semibold uppercase tracking-wide">
                            <i class="fas fa-map-marker-alt text-emerald-600 mr-1"></i> Alamat
                        </label>
                        <input type="text" name="address" value="{{ old('address', $patient->address) }}"
                            class="form-input w-full focus:ring-2 focus:ring-emerald-500/20">
                    </div>

                    <div>
                        <label class="form-label text-gray-600 text-xs font-semibold uppercase tracking-wide">
                            <i class="fas fa-allergies text-emerald-600 mr-1"></i> Riwayat Alergi
                        </label>
                        <textarea name="allergy_history" class="form-input w-full min-h-[60px] focus:ring-2 focus:ring-emerald-500/20"
                            placeholder="Jika ada, sebutkan">{{ old('allergy_history', $patient->allergy_history) }}</textarea>
                    </div>

                    <div>
                        <label class="form-label text-gray-600 text-xs font-semibold uppercase tracking-wide">
                            <i class="fas fa-notes-medical text-emerald-600 mr-1"></i> Riwayat Penyakit
                        </label>
                        <textarea name="disease_history" class="form-input w-full min-h-[60px] focus:ring-2 focus:ring-emerald-500/20"
                            placeholder="Kondisi kesehatan khusus">{{ old('disease_history', $patient->disease_history) }}</textarea>
                    </div>

                    <button type="submit"
                        class="w-full bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2.5 rounded-lg font-semibold transition-all flex items-center justify-center gap-2 shadow-sm hover:shadow-md">
                        <i class="fas fa-save"></i> Simpan Perubahan
                    </button>
                </form>

                {{-- Tombol Hapus --}}
                <div class="p-5 pt-0">
                    <form action="{{ route('admin.patients.destroy', $patient) }}" method="POST"
                        onsubmit="return confirm('Hapus data pasien ini? Tindakan tidak bisa dibatalkan.')">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                            class="w-full flex items-center justify-center gap-2 text-sm font-semibold text-red-500 border border-red-200 rounded-lg py-2.5 hover:bg-red-50 hover:text-red-600 transition-all">
                            <i class="fas fa-trash-alt"></i> Hapus Pasien
                        </button>
                    </form>
                </div>
            </div>
        </div>

        {{-- Kolom Kanan: Rekap & Riwayat Appointment --}}
        <div class="lg:col-span-2 space-y-5">

            {{-- Stats Rekap --}}
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                @php
                    $totalVisits = $appointments->count();
                    $doneVisits = $appointments->where('status', 'done')->count();
                    $cancelVisits = $appointments->where('status', 'cancelled')->count();
                    $totalSpent = $appointments->where('status', '!=', 'cancelled')->sum('dp_amount');
                @endphp

                <div class="bg-white rounded-xl p-4 text-center border border-gray-100 shadow-sm">
                    <div class="text-2xl font-bold mb-1" style="color: var(--color-emerald)">
                        {{ $totalVisits }}
                    </div>
                    <div class="text-xs text-gray-400 font-semibold uppercase tracking-wider">
                        Total Kunjungan
                    </div>
                </div>
                <div class="bg-white rounded-xl p-4 text-center border border-gray-100 shadow-sm">
                    <div class="text-2xl font-bold text-green-600 mb-1">{{ $doneVisits }}</div>
                    <div class="text-xs text-gray-400 font-semibold uppercase tracking-wider">Selesai</div>
                </div>
                <div class="bg-white rounded-xl p-4 text-center border border-gray-100 shadow-sm">
                    <div class="text-2xl font-bold text-red-400 mb-1">{{ $cancelVisits }}</div>
                    <div class="text-xs text-gray-400 font-semibold uppercase tracking-wider">Dibatalkan</div>
                </div>
                <div class="bg-white rounded-xl p-4 text-center border border-gray-100 shadow-sm">
                    <div class="text-sm font-bold mb-1" style="color: var(--color-gold)">
                        Rp {{ number_format($totalSpent, 0, ',', '.') }}
                    </div>
                    <div class="text-xs text-gray-400 font-semibold uppercase tracking-wider">Total DP</div>
                </div>
            </div>

            {{-- Riwayat Appointment --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <div
                    class="px-6 py-4 border-b border-gray-100 bg-gradient-to-r from-gray-50 to-white flex justify-between items-center">
                    <h4 class="font-bold text-sm text-gray-700">
                        <i class="fas fa-history text-emerald-600 mr-2"></i>
                        Track Record Kunjungan
                        <span
                            class="inline-flex items-center gap-1 px-2 py-1 rounded-full text-xs font-semibold bg-blue-100 text-blue-700 ml-2">
                            <i class="fas fa-calendar-check"></i> {{ $totalVisits }}x
                        </span>
                    </h4>
                    @if ($patient->user)
                        <span class="text-xs text-gray-400 bg-emerald-50 border border-emerald-200 px-2 py-1 rounded-full"
                            style="color: var(--color-emerald)">
                            <i class="fas fa-user-circle"></i> Member
                        </span>
                    @endif
                </div>

                {{-- Timeline Kunjungan --}}
                <div class="divide-y divide-gray-100">
                    @forelse($appointments as $index => $apt)
                        <div class="appointment-item p-5 hover:bg-gray-50 transition-all cursor-pointer relative"
                            onclick="window.location='{{ route('admin.appointments.show', $apt) }}'">

                            {{-- Timeline indicator --}}
                            <div class="flex gap-4">
                                {{-- Nomor urut kunjungan --}}
                                <div class="flex flex-col items-center flex-shrink-0">
                                    <div
                                        class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-bold text-white flex-shrink-0
                                {{ $apt->status === 'done' ? 'bg-green-500' : ($apt->status === 'cancelled' ? 'bg-red-400' : 'bg-blue-500') }}">
                                        {{ $totalVisits - $index }}
                                    </div>
                                    @if (!$loop->last)
                                        <div class="w-px flex-1 bg-gray-200 my-1" style="min-height: 24px"></div>
                                    @endif
                                </div>

                                {{-- Konten --}}
                                <div class="flex-1 min-w-0">
                                    <div class="flex justify-between items-start flex-wrap gap-2 mb-2">
                                        <div>
                                            <div class="flex items-center gap-2 flex-wrap mb-1">
                                                <span
                                                    class="font-mono text-xs bg-gray-100 px-2 py-0.5 rounded text-gray-600">
                                                    {{ $apt->booking_code }}
                                                </span>
                                                @php
                                                    $sc = match ($apt->status) {
                                                        'done' => 'bg-green-100 text-green-700',
                                                        'confirmed' => 'bg-blue-100 text-blue-700',
                                                        'in_progress' => 'bg-yellow-100 text-yellow-700',
                                                        'cancelled' => 'bg-red-100 text-red-700',
                                                        default => 'bg-gray-100 text-gray-600',
                                                    };
                                                    $sl = match ($apt->status) {
                                                        'done' => 'Selesai',
                                                        'confirmed' => 'Confirmed',
                                                        'in_progress' => 'Berlangsung',
                                                        'pending' => 'Pending',
                                                        'cancelled' => 'Dibatalkan',
                                                        default => $apt->status,
                                                    };
                                                @endphp
                                                <span
                                                    class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-semibold {{ $sc }}">
                                                    {{ $sl }}
                                                </span>
                                                @if ($apt->payment)
                                                    <span
                                                        class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-semibold
                                                {{ $apt->payment->status === 'paid' ? 'bg-emerald-100 text-emerald-700' : 'bg-yellow-100 text-yellow-700' }}">
                                                        <i class="fas fa-credit-card"></i>
                                                        DP {{ ucfirst($apt->payment->status) }}
                                                    </span>
                                                @endif
                                            </div>
                                            <p class="font-bold text-sm text-gray-800">
                                                <i class="fas fa-syringe text-emerald-600 mr-1"></i>
                                                {{ $apt->method_label }}
                                            </p>
                                            <div class="flex flex-wrap gap-3 text-xs text-gray-500 mt-1">
                                                <span><i
                                                        class="fas fa-user-md text-gray-400 mr-1"></i>{{ $apt->doctor->name }}</span>
                                                <span><i
                                                        class="fas fa-building text-gray-400 mr-1"></i>{{ $apt->branch->name }}</span>
                                                <span><i class="fas fa-sort-numeric-up text-gray-400 mr-1"></i>Antrian
                                                    #{{ $apt->queue_number }}</span>
                                            </div>
                                        </div>

                                        {{-- Tanggal & Biaya --}}
                                        <div class="text-right flex-shrink-0">
                                            <div class="bg-gray-50 rounded-lg px-3 py-2 border border-gray-100">
                                                <p class="font-bold text-xs text-gray-700">
                                                    <i class="far fa-calendar-alt mr-1"></i>
                                                    {{ $apt->appointment_date->translatedFormat('d M Y') }}
                                                </p>
                                                <p class="text-xs text-gray-500">
                                                    {{ substr($apt->appointment_time, 0, 5) }} WIB
                                                </p>
                                                <p class="text-xs font-semibold mt-1" style="color: var(--color-emerald)">
                                                    Rp {{ number_format($apt->dp_amount, 0, ',', '.') }} DP
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                @if($apt->medical_notes)
                                <div class="mt-3 ml-12 p-3 bg-blue-50 border border-blue-100 rounded-lg">
                                    <p class="text-xs font-semibold text-blue-700 mb-1">
                                        <i class="fas fa-notes-medical"></i> Catatan Medis
                                    </p>
                                    <p class="text-xs text-blue-600 whitespace-pre-line">{{ $apt->medical_notes }}</p>
                                </div>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="p-12 text-center">
                            <div class="flex flex-col items-center gap-3">
                                <i class="fas fa-calendar-times text-5xl text-gray-300"></i>
                                <p class="text-gray-400 text-sm">Belum ada riwayat kunjungan.</p>
                            </div>
                        </div>
                    @endforelse
                </div>

                {{-- Total di bawah --}}
                @if ($appointments->count() > 0)
                    <div class="px-6 py-4 bg-gray-50 border-t border-gray-100">
                        <div class="flex justify-between items-center text-sm">
                            <span class="text-gray-500 font-medium">
                                <i class="fas fa-calculator text-gray-400 mr-1"></i>
                                Kunjungan pertama:
                                <strong>{{ $appointments->last()->appointment_date->translatedFormat('d F Y') }}</strong>
                            </span>
                            <span class="font-bold" style="color: var(--color-emerald)">
                                Total DP: Rp {{ number_format($totalSpent, 0, ',', '.') }}
                            </span>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>

@endsection
