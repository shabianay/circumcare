@extends('layouts.admin')
@section('title', 'Detail Appointment')
@section('page_title', 'Detail Appointment')

@section('content')

<style>
    .info-card {
        transition: all 0.3s ease;
    }
    .info-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
    }
    .detail-row {
        transition: all 0.2s ease;
    }
    .detail-row:hover {
        background-color: #f9fafb;
        transform: translateX(4px);
    }
    .action-button {
        transition: all 0.2s ease;
    }
    .action-button:hover {
        transform: translateY(-2px);
    }
</style>

<div class="mb-5">
    <a href="{{ route('admin.appointments.index') }}" class="inline-flex items-center gap-2 text-sm text-gray-500 hover:text-emerald-600 transition-colors">
        <i class="fas fa-arrow-left"></i> Kembali ke Daftar Appointment
    </a>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    {{-- Kolom Kiri: Info Booking & Pasien --}}
    <div class="lg:col-span-1 space-y-5">

        {{-- Status & Booking Code --}}
        <div class="info-card bg-white rounded-xl shadow-sm border border-gray-100 p-5">
            <div class="text-center mb-4">
                <div class="w-12 h-12 rounded-full bg-emerald-100 flex items-center justify-center mx-auto mb-3">
                    <i class="fas fa-qrcode text-emerald-600 text-xl"></i>
                </div>
                <p class="text-xs text-gray-400 mb-1"><i class="fas fa-ticket-alt"></i> No. Booking</p>
                <p class="font-mono font-bold text-xl text-emerald-600 tracking-wider">
                    {{ $appointment->booking_code }}
                </p>
                <p class="text-xs text-gray-400 mt-2">
                    <i class="far fa-clock"></i> Dibuat {{ $appointment->created_at->diffForHumans() }}
                </p>
            </div>

            @php
                $statusClass = match ($appointment->status) {
                    'done' => 'bg-green-100 text-green-700',
                    'confirmed' => 'bg-blue-100 text-blue-700',
                    'in_progress' => 'bg-yellow-100 text-yellow-700',
                    'cancelled' => 'bg-red-100 text-red-700',
                    default => 'bg-gray-100 text-gray-600',
                };
                $statusIcon = match ($appointment->status) {
                    'done' => 'fa-check-circle',
                    'confirmed' => 'fa-check-double',
                    'in_progress' => 'fa-hourglass-half',
                    'cancelled' => 'fa-ban',
                    default => 'fa-clock',
                };
                $statusLabel = match ($appointment->status) {
                    'done' => 'Selesai',
                    'confirmed' => 'Confirmed',
                    'in_progress' => 'Berlangsung',
                    'pending' => 'Pending',
                    'cancelled' => 'Dibatalkan',
                    default => $appointment->status,
                };
            @endphp

            <div class="text-center mb-4">
                <span class="inline-flex items-center gap-1 px-3 py-1.5 rounded-full text-sm font-semibold {{ $statusClass }}">
                    <i class="fas {{ $statusIcon }}"></i> {{ $statusLabel }}
                </span>
            </div>

            {{-- Update Status --}}
            @if (!in_array($appointment->status, ['done', 'cancelled']))
                <form action="{{ route('admin.appointments.status', $appointment) }}" method="POST" class="space-y-3" x-data="{ status: '{{ $appointment->status }}' }">
                    @csrf @method('PATCH')
                    <label class="form-label text-gray-600 text-xs font-semibold uppercase tracking-wide">
                        <i class="fas fa-chart-line"></i> Ubah Status
                    </label>
                    <select name="status" x-model="status" class="form-input w-full text-sm">
                        @foreach ([
                            'pending' => 'Pending',
                            'confirmed' => 'Confirmed',
                            'in_progress' => 'Berlangsung',
                            'done' => 'Selesai',
                            'cancelled' => 'Dibatalkan',
                        ] as $val => $label)
                            <option value="{{ $val }}" {{ $appointment->status === $val ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                    <div x-show="status === 'done'" x-transition>
                        <label class="form-label text-gray-600 text-xs font-semibold uppercase tracking-wide mt-2">
                            <i class="fas fa-notes-medical"></i> Catatan Medis
                        </label>
                        <textarea name="medical_notes" rows="4" class="form-input w-full text-sm mt-1" placeholder="Hasil tindakan, kondisi pasien, catatan khusus...">{{ $appointment->medical_notes }}</textarea>
                    </div>
                    <button type="submit" class="w-full bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2.5 rounded-lg font-semibold transition-all flex items-center justify-center gap-2">
                        <i class="fas fa-save"></i> Update Status
                    </button>
                </form>
            @elseif($appointment->status === 'done' && $appointment->medical_notes)
                <div class="mt-4 p-4 bg-blue-50 border border-blue-200 rounded-lg">
                    <h5 class="font-bold text-sm text-blue-800 mb-2"><i class="fas fa-notes-medical"></i> Catatan Medis</h5>
                    <p class="text-sm text-blue-700 whitespace-pre-line">{{ $appointment->medical_notes }}</p>
                </div>
            @endif
        </div>

        {{-- Info Pasien --}}
        <div class="info-card bg-white rounded-xl shadow-sm border border-gray-100 p-5">
            <h4 class="font-bold text-xs uppercase tracking-wider text-gray-400 mb-4 flex items-center gap-2">
                <i class="fas fa-child text-emerald-600"></i> Data Pasien
            </h4>
            <div class="space-y-3 text-sm">
                <div class="detail-row flex justify-between items-center py-2 border-b border-gray-50">
                    <span class="text-gray-500"><i class="fas fa-user"></i> Nama Anak</span>
                    <span class="font-semibold text-gray-800">{{ $appointment->patient->patient_name }}</span>
                </div>
                <div class="detail-row flex justify-between items-center py-2 border-b border-gray-50">
                    <span class="text-gray-500"><i class="fas fa-birthday-cake"></i> Tanggal Lahir</span>
                    <span class="font-semibold text-gray-800">
                        {{ $appointment->patient->birth_date->translatedFormat('d F Y') }}
                        <span class="text-gray-400 text-xs">({{ $appointment->patient->age }} tahun)</span>
                    </span>
                </div>
                @if ($appointment->patient->weight)
                <div class="detail-row flex justify-between items-center py-2 border-b border-gray-50">
                    <span class="text-gray-500"><i class="fas fa-weight-scale"></i> Berat Badan</span>
                    <span class="font-semibold text-gray-800">{{ $appointment->patient->weight }} kg</span>
                </div>
                @endif
                @if ($appointment->patient->allergy_history)
                <div class="detail-row flex justify-between items-center py-2 border-b border-gray-50">
                    <span class="text-gray-500"><i class="fas fa-allergies"></i> Riwayat Alergi</span>
                    <span class="font-semibold text-red-600">{{ $appointment->patient->allergy_history }}</span>
                </div>
                @endif
                @if ($appointment->patient->disease_history)
                <div class="detail-row flex justify-between items-center py-2">
                    <span class="text-gray-500"><i class="fas fa-notes-medical"></i> Riwayat Penyakit</span>
                    <span class="font-semibold text-gray-800">{{ $appointment->patient->disease_history }}</span>
                </div>
                @endif
            </div>
        </div>

        {{-- Info Orang Tua --}}
        <div class="info-card bg-white rounded-xl shadow-sm border border-gray-100 p-5">
            <h4 class="font-bold text-xs uppercase tracking-wider text-gray-400 mb-4 flex items-center gap-2">
                <i class="fas fa-user-friends text-emerald-600"></i> Orang Tua / Wali
            </h4>
            <div class="space-y-3 text-sm">
                <div class="detail-row flex justify-between items-center py-2 border-b border-gray-50">
                    <span class="text-gray-500"><i class="fas fa-user"></i> Nama</span>
                    <span class="font-semibold text-gray-800">{{ $appointment->patient->parent_name }}</span>
                </div>
                <div class="detail-row flex justify-between items-center py-2 border-b border-gray-50">
                    <span class="text-gray-500"><i class="fab fa-whatsapp"></i> WhatsApp</span>
                    <a href="https://wa.me/{{ preg_replace('/^0/', '+62', $appointment->patient->whatsapp) }}"
                        target="_blank" class="font-semibold text-emerald-600 hover:underline inline-flex items-center gap-1">
                        {{ $appointment->patient->whatsapp }} <i class="fas fa-external-link-alt text-xs"></i>
                    </a>
                </div>
                @if ($appointment->patient->email)
                <div class="detail-row flex justify-between items-center py-2 border-b border-gray-50">
                    <span class="text-gray-500"><i class="fas fa-envelope"></i> Email</span>
                    <span class="font-semibold text-gray-800">{{ $appointment->patient->email }}</span>
                </div>
                @endif
                @if ($appointment->patient->address)
                <div class="detail-row flex justify-between items-center py-2">
                    <span class="text-gray-500"><i class="fas fa-map-marker-alt"></i> Alamat</span>
                    <span class="font-semibold text-gray-800 text-right">{{ $appointment->patient->address }}</span>
                </div>
                @endif
            </div>
        </div>
    </div>

    {{-- Kolom Kanan: Detail Tindakan & Pembayaran --}}
    <div class="lg:col-span-2 space-y-5">

        {{-- Detail Tindakan --}}
        <div class="info-card bg-white rounded-xl shadow-sm border border-gray-100 p-5">
            <h4 class="font-bold text-sm mb-4 pb-3 border-b border-gray-100 flex items-center gap-2">
                <i class="fas fa-clipboard-list text-emerald-600"></i> Detail Tindakan
            </h4>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                <div class="detail-row p-2 rounded-lg">
                    <p class="text-xs text-gray-400 mb-1"><i class="fas fa-building"></i> Cabang</p>
                    <p class="font-semibold text-gray-800">{{ $appointment->branch->name }}</p>
                    <p class="text-xs text-gray-400 mt-0.5">{{ $appointment->branch->address }}</p>
                </div>
                <div class="detail-row p-2 rounded-lg">
                    <p class="text-xs text-gray-400 mb-1"><i class="fas fa-user-md"></i> Dokter</p>
                    <p class="font-semibold text-gray-800">{{ $appointment->doctor->name }}</p>
                    <p class="text-xs text-gray-400 mt-0.5">{{ $appointment->doctor->specialization }}</p>
                </div>
                <div class="detail-row p-2 rounded-lg">
                    <p class="text-xs text-gray-400 mb-1"><i class="fas fa-syringe"></i> Metode Sunat</p>
                    <p class="font-semibold text-gray-800">{{ $appointment->method_label }}</p>
                </div>
                <div class="detail-row p-2 rounded-lg">
                    <p class="text-xs text-gray-400 mb-1"><i class="fas fa-sort-numeric-down"></i> No. Antrian</p>
                    <p class="font-bold text-2xl text-emerald-600">#{{ $appointment->queue_number }}</p>
                </div>
                <div class="detail-row p-2 rounded-lg">
                    <p class="text-xs text-gray-400 mb-1"><i class="far fa-calendar-alt"></i> Tanggal</p>
                    <p class="font-semibold text-gray-800">{{ $appointment->appointment_date->translatedFormat('l, d F Y') }}</p>
                </div>
                <div class="detail-row p-2 rounded-lg">
                    <p class="text-xs text-gray-400 mb-1"><i class="far fa-clock"></i> Jam</p>
                    <p class="font-semibold text-gray-800">{{ substr($appointment->appointment_time, 0, 5) }} WIB</p>
                </div>
            </div>
        </div>

        {{-- Reschedule --}}
        @if (!in_array($appointment->status, ['done', 'cancelled']))
        <div class="info-card bg-white rounded-xl shadow-sm border border-gray-100 p-5" x-data="{ showReschedule: false }">
            <div class="flex justify-between items-center">
                <h4 class="font-bold text-sm flex items-center gap-2">
                    <i class="fas fa-calendar-week text-emerald-600"></i> Reschedule Jadwal
                </h4>
                <button @click="showReschedule = !showReschedule"
                    class="inline-flex items-center gap-1 text-xs font-semibold border rounded-lg px-3 py-1.5 transition-all"
                    style="color: var(--color-emerald); border-color: var(--color-emerald)"
                    x-text="showReschedule ? 'Batal' : 'Ubah Jadwal'">
                </button>
            </div>

            <div x-show="showReschedule" x-transition class="mt-4 pt-4 border-t border-gray-100">
                <form action="{{ route('admin.appointments.reschedule', $appointment) }}" method="POST"
                    class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    @csrf @method('PATCH')
                    <div>
                        <label class="form-label text-gray-600 text-xs"><i class="far fa-calendar-alt"></i> Tanggal Baru</label>
                        <input type="date" name="appointment_date"
                            value="{{ $appointment->appointment_date->format('Y-m-d') }}"
                            min="{{ now()->format('Y-m-d') }}" class="form-input w-full" required>
                    </div>
                    <div>
                        <label class="form-label text-gray-600 text-xs"><i class="far fa-clock"></i> Jam Baru</label>
                        <input type="time" name="appointment_time"
                            value="{{ substr($appointment->appointment_time, 0, 5) }}" class="form-input w-full" required>
                    </div>
                    <div>
                        <label class="form-label text-gray-600 text-xs"><i class="fas fa-user-md"></i> Dokter</label>
                        <select name="doctor_id" class="form-input w-full">
                            @foreach (\App\Models\Doctor::where('is_active', true)->get() as $doc)
                                <option value="{{ $doc->id }}" {{ $appointment->doctor_id === $doc->id ? 'selected' : '' }}>
                                    {{ $doc->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="sm:col-span-3">
                        <button type="submit" class="inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white px-5 py-2.5 rounded-lg font-semibold transition-all">
                            <i class="fas fa-save"></i> Simpan Jadwal Baru
                        </button>
                    </div>
                </form>
            </div>
        </div>
        @endif

        {{-- Info Pembayaran --}}
        <div class="info-card bg-white rounded-xl shadow-sm border border-gray-100 p-5">
            <h4 class="font-bold text-sm mb-4 pb-3 border-b border-gray-100 flex items-center gap-2">
                <i class="fas fa-credit-card text-emerald-600"></i> Informasi Pembayaran
            </h4>
            <div class="space-y-3 text-sm">
                <div class="detail-row flex justify-between items-center py-2 border-b border-gray-50">
                    <span class="text-gray-500"><i class="fas fa-tag"></i> Total Biaya</span>
                    <span class="font-semibold text-gray-800">
                        Rp {{ number_format($appointment->total_price, 0, ',', '.') }}
                    </span>
                </div>
                <div class="detail-row flex justify-between items-center py-2 border-b border-gray-50">
                    <span class="text-gray-500"><i class="fas fa-money-bill-wave"></i> DP (30%)</span>
                    <span class="font-semibold text-gray-800">
                        Rp {{ number_format($appointment->dp_amount, 0, ',', '.') }}
                    </span>
                </div>
                @php
                    $sisaBayar = $appointment->total_price - $appointment->dp_amount - $appointment->discount_amount;
                @endphp
                <div class="detail-row flex justify-between items-center py-2 border-b border-gray-50 bg-emerald-50 rounded-lg px-3">
                    <span class="font-semibold text-gray-700"><i class="fas fa-clock"></i> Sisa Bayar</span>
                    <span class="font-bold text-lg {{ $appointment->remaining_paid ? 'text-green-600' : 'text-emerald-600' }}">
                        @if($appointment->remaining_paid)
                            <i class="fas fa-check-circle text-green-600"></i> Lunas
                        @else
                            Rp {{ number_format($sisaBayar, 0, ',', '.') }}
                        @endif
                    </span>
                </div>
                @if($appointment->remaining_paid)
                <div class="detail-row flex justify-between items-center py-2 border-b border-gray-50">
                    <span class="text-gray-500"><i class="fas fa-calendar-check"></i> Waktu Pelunasan</span>
                    <span class="font-semibold text-gray-800">
                        {{ $appointment->remaining_paid_at?->translatedFormat('d F Y, H:i') ?? '—' }} WIB
                    </span>
                </div>
                <div class="detail-row flex justify-between items-center py-2 border-b border-gray-50">
                    <span class="text-gray-500"><i class="fas fa-credit-card"></i> Metode Pelunasan</span>
                    <span class="font-semibold text-gray-800">
                        {{ $appointment->remaining_payment_method ? ucwords(str_replace('_', ' ', $appointment->remaining_payment_method)) : '—' }}
                    </span>
                </div>
                @endif
                @if ($appointment->payment)
                <div class="detail-row flex justify-between items-center py-2 border-b border-gray-50">
                    <span class="text-gray-500"><i class="fas fa-credit-card"></i> Metode Bayar</span>
                    <span class="font-semibold text-gray-800">
                        {{ $appointment->payment->payment_method ? ucwords(str_replace('_', ' ', $appointment->payment->payment_method)) : '—' }}
                    </span>
                </div>
                <div class="detail-row flex justify-between items-center py-2 border-b border-gray-50">
                    <span class="text-gray-500"><i class="fas fa-chart-line"></i> Status Pembayaran</span>
                    @php
                        $pc = match ($appointment->payment->status) {
                            'paid' => 'bg-green-100 text-green-700',
                            'pending' => 'bg-yellow-100 text-yellow-700',
                            'failed' => 'bg-red-100 text-red-700',
                            'expired' => 'bg-gray-100 text-gray-600',
                            default => 'bg-gray-100 text-gray-600',
                        };
                        $pIcon = match ($appointment->payment->status) {
                            'paid' => 'fa-check-circle',
                            'pending' => 'fa-clock',
                            'failed' => 'fa-times-circle',
                            'expired' => 'fa-calendar-times',
                            default => 'fa-question',
                        };
                    @endphp
                    <span class="inline-flex items-center gap-1 px-2 py-1 rounded-full text-xs font-semibold {{ $pc }}">
                        <i class="fas {{ $pIcon }}"></i> {{ ucfirst($appointment->payment->status) }}
                    </span>
                </div>
                @if ($appointment->payment->paid_at)
                <div class="detail-row flex justify-between items-center py-2">
                    <span class="text-gray-500"><i class="fas fa-calendar-check"></i> Waktu Bayar</span>
                    <span class="font-semibold text-gray-800">
                        {{ $appointment->payment->paid_at->translatedFormat('d F Y, H:i') }} WIB
                    </span>
                </div>
                @endif
                @else
                <div class="text-center py-4 text-gray-400 text-sm">
                    <i class="fas fa-inbox"></i> Belum ada data pembayaran.
                </div>
                @endif
            </div>
        </div>

        {{-- Aksi Cepat --}}
        <div class="info-card bg-white rounded-xl shadow-sm border border-gray-100 p-5">
            <h4 class="font-bold text-sm mb-4 flex items-center gap-2">
                <i class="fas fa-bolt text-emerald-600"></i> Aksi Cepat
            </h4>
            <div class="flex flex-wrap gap-3">
                {{-- WA Pasien --}}
                <a href="https://wa.me/{{ preg_replace('/^0/', '+62', $appointment->patient->whatsapp) }}"
                    target="_blank" class="action-button inline-flex items-center gap-2 bg-green-50 hover:bg-green-100 text-green-700 px-4 py-2.5 rounded-lg font-semibold text-sm transition-all">
                    <i class="fab fa-whatsapp"></i> WA Pasien
                </a>

                {{-- Kirim Reminder --}}
                @if (!in_array($appointment->status, ['done', 'cancelled']))
                <form action="{{ route('admin.appointments.remind', $appointment) }}" method="POST">
                    @csrf
                    <button type="submit" class="action-button inline-flex items-center gap-2 bg-yellow-50 hover:bg-yellow-100 text-yellow-700 px-4 py-2.5 rounded-lg font-semibold text-sm transition-all">
                        <i class="fas fa-bell"></i> Kirim Reminder WA
                    </button>
                </form>
                @endif

                {{-- Cancel --}}
                @if (!in_array($appointment->status, ['done', 'cancelled']))
                <form action="{{ route('admin.appointments.destroy', $appointment) }}" method="POST" onsubmit="return confirm('Batalkan booking ini?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="action-button inline-flex items-center gap-2 bg-red-50 hover:bg-red-100 text-red-600 px-4 py-2.5 rounded-lg font-semibold text-sm transition-all">
                        <i class="fas fa-ban"></i> Batalkan Booking
                    </button>
                </form>
                @endif

                {{-- Lihat Profil Pasien --}}
                <a href="{{ route('admin.patients.show', $appointment->patient) }}" class="action-button inline-flex items-center gap-2 bg-gray-100 hover:bg-gray-200 text-gray-700 px-4 py-2.5 rounded-lg font-semibold text-sm transition-all">
                    <i class="fas fa-user-circle"></i> Profil Pasien
                </a>

                {{-- Catat Pelunasan --}}
                @if(!$appointment->remaining_paid && in_array($appointment->status, ['done', 'confirmed', 'in_progress']) && $sisaBayar > 0)
                <button type="button" onclick="document.getElementById('modalPelunasan').classList.remove('hidden')"
                    class="action-button inline-flex items-center gap-2 bg-emerald-100 hover:bg-emerald-200 text-emerald-700 px-4 py-2.5 rounded-lg font-semibold text-sm transition-all">
                    <i class="fas fa-check-double"></i> Catat Pelunasan
                </button>
                @endif
            </div>
        </div>
    </div>
</div>

{{-- Modal Pelunasan --}}
<div id="modalPelunasan" class="hidden fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4" onclick="if(event.target===this)this.classList.add('hidden')">
    <div class="bg-white rounded-2xl w-full max-w-md p-6 space-y-4">
        <h3 class="font-bold text-lg flex items-center gap-2"><i class="fas fa-check-double text-emerald-600"></i> Catat Pelunasan</h3>
        <form action="{{ route('admin.appointments.pay-remaining', $appointment) }}" method="POST" class="space-y-4">
            @csrf
            <div class="bg-emerald-50 rounded-xl p-4 text-center">
                <p class="text-sm text-gray-600">Sisa yang harus dibayar</p>
                <p class="text-3xl font-bold text-emerald-600">Rp {{ number_format($sisaBayar, 0, ',', '.') }}</p>
            </div>
            <div>
                <label class="form-label text-gray-600 text-xs font-semibold uppercase tracking-wide">
                    <i class="fas fa-credit-card text-emerald-600 mr-1"></i> Metode Pembayaran
                </label>
                <select name="payment_method" class="form-input w-full" required>
                    <option value="cash">Tunai</option>
                    <option value="transfer">Transfer Bank</option>
                    <option value="qris">QRIS / Scan</option>
                </select>
            </div>
            <div class="flex justify-end gap-3 pt-2">
                <button type="button" onclick="document.getElementById('modalPelunasan').classList.add('hidden')" class="bg-gray-100 hover:bg-gray-200 px-4 py-2 rounded-lg">Batal</button>
                <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded-lg">Konfirmasi Lunas</button>
            </div>
        </form>
    </div>
</div>

@endsection