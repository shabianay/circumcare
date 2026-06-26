@extends('layouts.admin')
@section('title', 'Appointment')
@section('page_title', 'Manajemen Appointment')

@section('content')

<style>
    .filter-card {
        transition: all 0.3s ease;
    }
    .filter-card:hover {
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
    }
    .table-row {
        transition: all 0.2s ease;
    }
    .table-row:hover {
        background-color: #f9fafb;
    }
    .dropdown-item {
        transition: all 0.2s ease;
    }
    .dropdown-item:hover {
        background-color: #f0fdf4;
    }
    .action-cell {
        position: relative;
    }

    /* Dropdown TAMPIL KE BAWAH */
    .dropdown-menu {
        position: absolute;
        top: calc(100% + 6px);
        right: 0;
        width: 220px;
        background: white;
        border-radius: 12px;
        border: 1px solid #e5e7eb;
        box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.15), 0 8px 10px -6px rgba(0, 0, 0, 0.05);
        z-index: 100;
        overflow: hidden;
        transform-origin: top right;
    }
    .dropdown-menu a,
    .dropdown-menu button {
        display: flex;
        align-items: center;
        gap: 8px;
        width: 100%;
        padding: 10px 16px;
        font-size: 0.75rem;
        text-align: left;
        background: white;
        border: none;
        cursor: pointer;
        transition: all 0.2s ease;
        color: #374151;
    }
    .dropdown-menu a:hover,
    .dropdown-menu button:hover {
        background-color: #f0fdf4;
    }
    .dropdown-menu .danger-btn:hover {
        background-color: #fef2f2;
        color: #dc2626;
    }
    .action-button:disabled {
        opacity: 0.5;
        cursor: not-allowed;
    }
    [x-cloak] {
        display: none !important;
    }
    .dropdown-menu {
        animation: dropdownFadeIn 0.15s ease-out;
    }
    @keyframes dropdownFadeIn {
        from {
            opacity: 0;
            transform: scale(0.96) translateY(-8px);
        }
        to {
            opacity: 1;
            transform: scale(1) translateY(0);
        }
    }

    /* Responsive table improvements */
    @media (max-width: 768px) {
        .table-responsive {
            font-size: 0.7rem;
        }
        .table-responsive .px-4 {
            padding-left: 0.5rem !important;
            padding-right: 0.5rem !important;
        }
        .table-responsive .py-3 {
            padding-top: 0.4rem !important;
            padding-bottom: 0.4rem !important;
        }
        .table-responsive .text-sm {
            font-size: 0.7rem !important;
        }
        .table-responsive .text-xs {
            font-size: 0.6rem !important;
        }
        .filter-card .flex-wrap {
            gap: 0.5rem;
        }
        .filter-card .min-w-\\[180px\\] {
            min-width: 120px !important;
        }
        .filter-card .min-w-\\[140px\\] {
            min-width: 100px !important;
        }
        .filter-card .min-w-\\[160px\\] {
            min-width: 110px !important;
        }
        .dropdown-menu {
            width: 180px;
        }
        .dropdown-menu a,
        .dropdown-menu button {
            padding: 8px 12px;
            font-size: 0.65rem;
        }
    }

    @media (max-width: 480px) {
        .filter-card .flex-wrap {
            flex-direction: column;
            align-items: stretch;
        }
        .filter-card .flex-wrap > * {
            width: 100%;
        }
        .filter-card .flex-wrap .inline-flex {
            width: 100%;
            justify-content: center;
        }
        .table-responsive .px-4 {
            padding-left: 0.3rem !important;
            padding-right: 0.3rem !important;
        }
        .table-responsive .py-3 {
            padding-top: 0.3rem !important;
            padding-bottom: 0.3rem !important;
        }
        .dropdown-menu {
            width: 160px;
            right: -10px;
        }
        .dropdown-menu a,
        .dropdown-menu button {
            padding: 6px 10px;
            font-size: 0.6rem;
        }
    }

    /* Pagination responsive */
    .pagination-wrapper {
        padding: 0.75rem 1rem;
        background: #f9fafb;
        border-top: 1px solid #e5e7eb;
    }
    .pagination-wrapper .pagination {
        justify-content: center;
        flex-wrap: wrap;
        gap: 0.25rem;
    }
    .pagination-wrapper .pagination .page-item .page-link {
        padding: 0.35rem 0.75rem;
        font-size: 0.8rem;
        border-radius: 0.375rem;
        border: 1px solid #e5e7eb;
        color: #374151;
        background: white;
        transition: all 0.2s ease;
        min-width: 32px;
        text-align: center;
    }
    .pagination-wrapper .pagination .page-item .page-link:hover {
        background: #e6f7f2;
        border-color: #0d7a5f;
        color: #0d7a5f;
    }
    .pagination-wrapper .pagination .page-item.active .page-link {
        background: #0d7a5f;
        border-color: #0d7a5f;
        color: white;
    }
    .pagination-wrapper .pagination .page-item.disabled .page-link {
        color: #9ca3af;
        background: #f3f4f6;
        cursor: not-allowed;
    }
    @media (max-width: 640px) {
        .pagination-wrapper .pagination .page-item .page-link {
            padding: 0.25rem 0.5rem;
            font-size: 0.7rem;
            min-width: 28px;
        }
        .pagination-wrapper {
            padding: 0.5rem;
        }
    }
</style>

{{-- Filter --}}
<div class="filter-card bg-white rounded-xl shadow-sm border border-gray-100 p-4 sm:p-5 mb-4 sm:mb-6">
    <form method="GET" action="{{ route('admin.appointments.index') }}" class="flex flex-wrap gap-2 sm:gap-3 items-end">
        <div class="flex-1 min-w-[120px] sm:min-w-[180px]">
            <label class="form-label text-gray-600 text-[10px] sm:text-xs font-semibold uppercase tracking-wide">
                <i class="fas fa-search text-gray-400 mr-1"></i> Cari
            </label>
            <input type="text" name="search" value="{{ request('search') }}" class="form-input w-full text-sm"
                placeholder="Nama, kode booking, WA...">
        </div>
        <div class="min-w-[100px] sm:min-w-[140px]">
            <label class="form-label text-gray-600 text-[10px] sm:text-xs font-semibold uppercase tracking-wide">
                <i class="fas fa-chart-line text-gray-400 mr-1"></i> Status
            </label>
            <select name="status" class="form-input w-full text-sm">
                <option value="">Semua</option>
                @foreach (['pending' => 'Pending', 'confirmed' => 'Confirmed', 'in_progress' => 'Berlangsung', 'done' => 'Selesai', 'cancelled' => 'Dibatalkan'] as $val => $label)
                    <option value="{{ $val }}" {{ request('status') === $val ? 'selected' : '' }}>
                        {{ $label }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="min-w-[110px] sm:min-w-[160px]">
            <label class="form-label text-gray-600 text-[10px] sm:text-xs font-semibold uppercase tracking-wide">
                <i class="fas fa-building text-gray-400 mr-1"></i> Cabang
            </label>
            <select name="branch_id" class="form-input w-full text-sm">
                <option value="">Semua</option>
                @foreach ($branches as $branch)
                    <option value="{{ $branch->id }}" {{ request('branch_id') == $branch->id ? 'selected' : '' }}>
                        {{ $branch->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="min-w-[110px] sm:min-w-[160px]">
            <label class="form-label text-gray-600 text-[10px] sm:text-xs font-semibold uppercase tracking-wide">
                <i class="fas fa-user-md text-gray-400 mr-1"></i> Dokter
            </label>
            <select name="doctor_id" class="form-input w-full text-sm">
                <option value="">Semua</option>
                @foreach ($doctors as $doc)
                    <option value="{{ $doc->id }}" {{ request('doctor_id') == $doc->id ? 'selected' : '' }}>
                        {{ $doc->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="min-w-[110px] sm:min-w-[160px]">
            <label class="form-label text-gray-600 text-[10px] sm:text-xs font-semibold uppercase tracking-wide">
                <i class="far fa-calendar-alt text-gray-400 mr-1"></i> Tanggal
            </label>
            <input type="date" name="date" value="{{ request('date') }}" class="form-input w-full text-sm">
        </div>
        <button type="submit"
            class="inline-flex items-center gap-1 sm:gap-2 bg-emerald-600 hover:bg-emerald-700 text-white px-3 sm:px-5 py-2 sm:py-2.5 rounded-lg font-semibold transition-all shadow-sm hover:shadow-md text-xs sm:text-sm">
            <i class="fas fa-search"></i> Filter
        </button>
        <a href="{{ route('admin.appointments.index') }}"
            class="inline-flex items-center gap-1 sm:gap-2 bg-gray-100 hover:bg-gray-200 text-gray-700 px-3 sm:px-5 py-2 sm:py-2.5 rounded-lg font-semibold transition-all text-xs sm:text-sm">
            <i class="fas fa-undo-alt"></i> Reset
        </a>
    </form>
</div>

{{-- Tabel --}}
<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden" x-data="{ activeDropdown: null, processingId: null }"
    @click.away="activeDropdown = null">
    <div class="px-3 sm:px-6 py-2.5 sm:py-4 border-b border-gray-100 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-2 sm:gap-3 bg-gradient-to-r from-gray-50 to-white">
        <h4 class="font-bold text-xs sm:text-sm text-gray-700 flex items-center flex-wrap gap-2">
            <i class="fas fa-calendar-check text-emerald-600 mr-1 sm:mr-2"></i> 
            <span>Daftar Appointment</span>
            <span class="text-emerald-600 font-mono text-[10px] sm:text-sm ml-0 sm:ml-1">({{ $appointments->total() }})</span>
        </h4>
        <a href="{{ route('admin.export.appointments') }}"
            class="inline-flex items-center gap-1 sm:gap-2 bg-emerald-50 hover:bg-emerald-100 text-emerald-700 px-2 sm:px-4 py-1 sm:py-2 rounded-lg text-[10px] sm:text-xs font-semibold transition-all">
            <i class="fas fa-file-excel"></i> Export
        </a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-[11px] sm:text-sm table-responsive">
            <thead class="bg-gray-50 text-[10px] sm:text-xs text-gray-500 uppercase tracking-wider border-b border-gray-100">
                <tr>
                    <th class="px-2 sm:px-4 py-2 sm:py-3 text-left"><i class="fas fa-qrcode mr-0.5 sm:mr-1"></i> No.</th>
                    <th class="px-2 sm:px-4 py-2 sm:py-3 text-left"><i class="fas fa-child mr-0.5 sm:mr-1"></i> Anak</th>
                    <th class="px-2 sm:px-4 py-2 sm:py-3 text-left hidden sm:table-cell"><i class="fas fa-user-friends mr-0.5 sm:mr-1"></i> Orang Tua</th>
                    <th class="px-2 sm:px-4 py-2 sm:py-3 text-left"><i class="far fa-calendar-alt mr-0.5 sm:mr-1"></i> Tgl</th>
                    <th class="px-2 sm:px-4 py-2 sm:py-3 text-left hidden md:table-cell"><i class="far fa-clock mr-0.5 sm:mr-1"></i> Jam</th>
                    <th class="px-2 sm:px-4 py-2 sm:py-3 text-left hidden md:table-cell"><i class="fas fa-user-md mr-0.5 sm:mr-1"></i> Dokter</th>
                    <th class="px-2 sm:px-4 py-2 sm:py-3 text-left hidden lg:table-cell"><i class="fas fa-syringe mr-0.5 sm:mr-1"></i> Metode</th>
                    <th class="px-2 sm:px-4 py-2 sm:py-3 text-left hidden lg:table-cell"><i class="fas fa-credit-card mr-0.5 sm:mr-1"></i> Bayar</th>
                    <th class="px-2 sm:px-4 py-2 sm:py-3 text-left"><i class="fas fa-chart-line mr-0.5 sm:mr-1"></i> Status</th>
                    <th class="px-2 sm:px-4 py-2 sm:py-3 text-left"><i class="fas fa-cog mr-0.5 sm:mr-1"></i> Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($appointments as $apt)
                    <tr class="table-row hover:bg-gray-50 transition" data-row-id="{{ $apt->id }}">
                        <td class="px-2 sm:px-4 py-1.5 sm:py-3 font-mono text-[10px] sm:text-xs font-bold text-gray-700"
                            onclick="window.location='{{ route('admin.appointments.show', $apt) }}'">
                            <i class="fas fa-ticket-alt text-gray-400 mr-0.5 sm:mr-1"></i> {{ Str::limit($apt->booking_code, 6) }}
                        </td>
                        <td class="px-2 sm:px-4 py-1.5 sm:py-3" onclick="window.location='{{ route('admin.appointments.show', $apt) }}'">
                            <div class="flex items-center gap-1 sm:gap-2">
                                <div class="w-5 h-5 sm:w-7 sm:h-7 rounded-full bg-emerald-100 flex items-center justify-center">
                                    <i class="fas fa-child text-emerald-600 text-[8px] sm:text-xs"></i>
                                </div>
                                <span class="font-semibold text-gray-800 text-[10px] sm:text-sm truncate max-w-[50px] sm:max-w-[120px]">{{ $apt->patient->patient_name }}</span>
                            </div>
                        </td>
                        <td class="px-2 sm:px-4 py-1.5 sm:py-3 text-gray-600 text-[10px] sm:text-xs hidden sm:table-cell"
                            onclick="window.location='{{ route('admin.appointments.show', $apt) }}'">
                            <div class="flex flex-col gap-0.5">
                                <span class="truncate max-w-[80px]"><i class="fas fa-user text-gray-400 mr-0.5 sm:mr-1"></i> {{ $apt->patient->parent_name }}</span>
                                <span class="text-gray-400 hidden md:inline"><i class="fab fa-whatsapp text-[10px]"></i> {{ $apt->patient->whatsapp }}</span>
                            </div>
                        </td>
                        <td class="px-2 sm:px-4 py-1.5 sm:py-3 text-gray-600 text-[10px] sm:text-sm"
                            onclick="window.location='{{ route('admin.appointments.show', $apt) }}'">
                            <i class="far fa-calendar text-gray-400 mr-0.5 sm:mr-1"></i> {{ $apt->appointment_date->format('d/m/Y') }}
                        </td>
                        <td class="px-2 sm:px-4 py-1.5 sm:py-3 text-gray-600 text-[10px] sm:text-sm hidden md:table-cell"
                            onclick="window.location='{{ route('admin.appointments.show', $apt) }}'">
                            <i class="far fa-clock text-gray-400 mr-0.5 sm:mr-1"></i> {{ substr($apt->appointment_time, 0, 5) }}
                        </td>
                        <td class="px-2 sm:px-4 py-1.5 sm:py-3 text-gray-600 text-[10px] sm:text-xs hidden md:table-cell"
                            onclick="window.location='{{ route('admin.appointments.show', $apt) }}'">
                            <i class="fas fa-stethoscope text-gray-400 mr-0.5 sm:mr-1"></i> {{ Str::limit($apt->doctor->name, 12) }}
                        </td>
                        <td class="px-2 sm:px-4 py-1.5 sm:py-3 hidden lg:table-cell"
                            onclick="window.location='{{ route('admin.appointments.show', $apt) }}'">
                            <span class="bg-gray-100 px-1 sm:px-2 py-0.5 sm:py-1 rounded text-[8px] sm:text-xs">
                                <i class="fas fa-syringe text-emerald-600 mr-0.5 sm:mr-1"></i> {{ Str::limit($apt->method_label, 8) }}
                            </span>
                        </td>
                        <td class="px-2 sm:px-4 py-1.5 sm:py-3 hidden lg:table-cell"
                            onclick="window.location='{{ route('admin.appointments.show', $apt) }}'">
                            @if ($apt->payment)
                                @php
                                    $payClass = match ($apt->payment->status) {
                                        'paid' => 'bg-green-100 text-green-700',
                                        'pending' => 'bg-yellow-100 text-yellow-700',
                                        'failed' => 'bg-red-100 text-red-700',
                                        'expired' => 'bg-gray-100 text-gray-600',
                                        default => 'bg-gray-100 text-gray-600',
                                    };
                                    $payIcon = match ($apt->payment->status) {
                                        'paid' => 'fa-check-circle',
                                        'pending' => 'fa-clock',
                                        'failed' => 'fa-times-circle',
                                        'expired' => 'fa-calendar-times',
                                        default => 'fa-question',
                                    };
                                @endphp
                                <span class="inline-flex items-center gap-0.5 sm:gap-1 px-1 sm:px-2 py-0.5 sm:py-1 rounded-full text-[8px] sm:text-xs font-semibold {{ $payClass }}">
                                    <i class="fas {{ $payIcon }}"></i> {{ Str::limit(ucfirst($apt->payment->status), 4) }}
                                </span>
                            @else
                                <span class="inline-flex items-center gap-0.5 sm:gap-1 px-1 sm:px-2 py-0.5 sm:py-1 rounded-full text-[8px] sm:text-xs font-semibold bg-gray-100 text-gray-500">
                                    <i class="fas fa-minus"></i> —
                                </span>
                            @endif
                        </td>
                        <td class="px-2 sm:px-4 py-1.5 sm:py-3"
                            onclick="window.location='{{ route('admin.appointments.show', $apt) }}'">
                            @php
                                $statusClass = match ($apt->status) {
                                    'done' => 'bg-green-100 text-green-700',
                                    'confirmed' => 'bg-blue-100 text-blue-700',
                                    'in_progress' => 'bg-yellow-100 text-yellow-700',
                                    'cancelled' => 'bg-red-100 text-red-700',
                                    default => 'bg-gray-100 text-gray-600',
                                };
                                $statusIcon = match ($apt->status) {
                                    'done' => 'fa-check-circle',
                                    'confirmed' => 'fa-check-double',
                                    'in_progress' => 'fa-hourglass-half',
                                    'cancelled' => 'fa-ban',
                                    default => 'fa-clock',
                                };
                                $statusLabel = match ($apt->status) {
                                    'done' => 'Selesai',
                                    'confirmed' => 'Confirmed',
                                    'in_progress' => 'Berlangsung',
                                    'pending' => 'Pending',
                                    'cancelled' => 'Batal',
                                    default => $apt->status,
                                };
                            @endphp
                            <span class="inline-flex items-center gap-0.5 sm:gap-1 px-1 sm:px-2 py-0.5 sm:py-1 rounded-full text-[8px] sm:text-xs font-semibold {{ $statusClass }}">
                                <i class="fas {{ $statusIcon }}"></i> <span class="hidden xs:inline">{{ $statusLabel }}</span>
                            </span>
                        </td>
                        {{-- AKSI CELL --}}
                        <td class="px-2 sm:px-4 py-1.5 sm:py-3 action-cell">
                            <div class="relative">
                                <button @click.stop="activeDropdown = (activeDropdown === {{ $apt->id }}) ? null : {{ $apt->id }}"
                                    :disabled="processingId === {{ $apt->id }}"
                                    class="action-button inline-flex items-center gap-0.5 sm:gap-1 text-[10px] sm:text-xs font-semibold text-gray-500 border border-gray-200 rounded-lg px-1.5 sm:px-3 py-0.5 sm:py-1.5 hover:border-emerald-500 hover:text-emerald-600 transition-all focus:outline-none disabled:opacity-50 disabled:cursor-not-allowed">
                                    <i class="fas fa-ellipsis-h text-[10px] sm:text-xs"></i>
                                    <i class="fas fa-chevron-down text-[8px] sm:text-xs transition-transform duration-200"
                                        :class="{ 'rotate-180': activeDropdown === {{ $apt->id }} }"></i>
                                </button>

                                <div x-show="activeDropdown === {{ $apt->id }}" x-cloak class="dropdown-menu" @click.stop>
                                    @if ($apt->status === 'pending')
                                        <form action="{{ route('admin.appointments.status', $apt) }}" method="POST"
                                            class="dropdown-item" @submit="processingId = {{ $apt->id }}; activeDropdown = null">
                                            @csrf @method('PATCH')
                                            <input type="hidden" name="status" value="confirmed">
                                            <button type="submit" class="w-full text-left">
                                                <i class="fas fa-check-circle text-emerald-600"></i> Approve
                                            </button>
                                        </form>
                                    @endif

                                    @if (in_array($apt->status, ['confirmed', 'in_progress']))
                                        <form action="{{ route('admin.appointments.status', $apt) }}" method="POST"
                                            class="dropdown-item" @submit="processingId = {{ $apt->id }}; activeDropdown = null">
                                            @csrf @method('PATCH')
                                            <input type="hidden" name="status" value="done">
                                            <button type="submit" class="w-full text-left">
                                                <i class="fas fa-flag-checkered text-emerald-600"></i> Selesai
                                            </button>
                                        </form>
                                    @endif

                                    <a href="{{ route('admin.appointments.show', $apt) }}" class="dropdown-item" @click="activeDropdown = null">
                                        <i class="fas fa-eye text-blue-500"></i> Detail
                                    </a>

                                    @if ($apt->status !== 'cancelled' && $apt->status !== 'done')
                                        <form action="{{ route('admin.appointments.destroy', $apt) }}" method="POST"
                                            class="dropdown-item" onsubmit="return confirm('Batalkan booking ini?')"
                                            @submit="processingId = {{ $apt->id }}; activeDropdown = null">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="w-full text-left danger-btn">
                                                <i class="fas fa-ban text-red-500"></i> Batalkan
                                            </button>
                                        </form>
                                    @endif

                                    @if ($apt->patient->whatsapp)
                                        <a href="https://wa.me/{{ preg_replace('/^0/', '+62', $apt->patient->whatsapp) }}"
                                            target="_blank" class="dropdown-item" @click="activeDropdown = null">
                                            <i class="fab fa-whatsapp text-green-600"></i> WA
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="10" class="px-3 sm:px-6 py-8 sm:py-12 text-center">
                            <div class="flex flex-col items-center gap-2 sm:gap-3">
                                <i class="fas fa-calendar-times text-4xl sm:text-5xl text-gray-300"></i>
                                <p class="text-gray-400 text-xs sm:text-sm">Tidak ada data appointment.</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    @if ($appointments->hasPages())
        <div class="pagination-wrapper">
            {{ $appointments->links() }}
        </div>
    @endif
</div>

@endsection

@push('styles')
    <style>
        [x-cloak] {
            display: none !important;
        }
        .dropdown-menu {
            animation: dropdownFadeIn 0.2s ease-out;
        }
        @keyframes dropdownFadeIn {
            from {
                opacity: 0;
                transform: scale(0.95) translateY(-8px);
            }
            to {
                opacity: 1;
                transform: scale(1) translateY(0);
            }
        }
    </style>
@endpush