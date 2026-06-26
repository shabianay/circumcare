@extends('layouts.admin')
@section('title', 'Pasien')
@section('page_title', 'Data Pasien')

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
            transform: translateX(2px);
        }

        .patient-avatar {
            transition: all 0.2s ease;
        }

        .patient-avatar:hover {
            transform: scale(1.1);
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

            .filter-card .flex-1 {
                min-width: 120px !important;
            }

            .filter-card .min-w-\\[200px\\] {
                min-width: 120px !important;
            }
        }

        @media (max-width: 480px) {
            .filter-card .flex-wrap {
                flex-direction: column;
                align-items: stretch;
            }

            .filter-card .flex-wrap>* {
                width: 100%;
            }

            .filter-card .flex-wrap .inline-flex {
                width: 100%;
                justify-content: center;
            }

            .filter-card .form-input {
                font-size: 0.8rem;
            }

            .table-responsive .px-4 {
                padding-left: 0.3rem !important;
                padding-right: 0.3rem !important;
            }

            .table-responsive .py-3 {
                padding-top: 0.3rem !important;
                padding-bottom: 0.3rem !important;
            }

            .table-responsive .w-7.h-7 {
                width: 1.25rem;
                height: 1.25rem;
            }

            .table-responsive .gap-2 {
                gap: 0.25rem !important;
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
        <form method="GET" action="{{ route('admin.patients.index') }}" class="flex flex-wrap gap-2 sm:gap-3 items-end">
            <div class="flex-1 min-w-[120px] sm:min-w-[200px]">
                <label class="form-label text-gray-600 text-[10px] sm:text-xs font-semibold uppercase tracking-wide">
                    <i class="fas fa-search text-gray-400 mr-1"></i> Cari Pasien
                </label>
                <input type="text" name="search" value="{{ request('search') }}" class="form-input w-full text-sm"
                    placeholder="Nama anak, orang tua, atau WhatsApp...">
            </div>
            <button type="submit"
                class="inline-flex items-center gap-1 sm:gap-2 bg-emerald-600 hover:bg-emerald-700 text-white px-3 sm:px-5 py-2 sm:py-2.5 rounded-lg font-semibold transition-all shadow-sm hover:shadow-md text-xs sm:text-sm">
                <i class="fas fa-search"></i> Cari
            </button>
            <a href="{{ route('admin.patients.index') }}"
                class="inline-flex items-center gap-1 sm:gap-2 bg-gray-100 hover:bg-gray-200 text-gray-700 px-3 sm:px-5 py-2 sm:py-2.5 rounded-lg font-semibold transition-all text-xs sm:text-sm">
                <i class="fas fa-undo-alt"></i> Reset
            </a>
        </form>
    </div>

    {{-- Tabel --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-3 sm:px-6 py-2.5 sm:py-4 border-b border-gray-100 bg-gradient-to-r from-gray-50 to-white">
            <h4 class="font-bold text-xs sm:text-sm text-gray-700 flex items-center flex-wrap gap-2">
                <i class="fas fa-users text-emerald-600 mr-1 sm:mr-2"></i>
                <span>Daftar Pasien</span>
                <span
                    class="text-emerald-600 font-mono text-[10px] sm:text-sm ml-0 sm:ml-1">({{ $patients->total() }})</span>
            </h4>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-[11px] sm:text-sm table-responsive">
                <thead
                    class="bg-gray-50 text-[10px] sm:text-xs text-gray-500 uppercase tracking-wider border-b border-gray-100">
                    <tr>
                        <th class="px-2 sm:px-4 py-2 sm:py-3 text-left"><i class="fas fa-child mr-0.5 sm:mr-1"></i> Nama
                        </th>
                        <th class="px-2 sm:px-4 py-2 sm:py-3 text-left hidden sm:table-cell"><i
                                class="fas fa-birthday-cake mr-0.5 sm:mr-1"></i> Tgl Lahir</th>
                        <th class="px-2 sm:px-4 py-2 sm:py-3 text-left hidden md:table-cell"><i
                                class="fas fa-user-friends mr-0.5 sm:mr-1"></i> Orang Tua</th>
                        <th class="px-2 sm:px-4 py-2 sm:py-3 text-left hidden lg:table-cell"><i
                                class="fab fa-whatsapp mr-0.5 sm:mr-1"></i> WhatsApp</th>
                        <th class="px-2 sm:px-4 py-2 sm:py-3 text-left"><i class="fas fa-calendar-check mr-0.5 sm:mr-1"></i>
                            Booking</th>
                        <th class="px-2 sm:px-4 py-2 sm:py-3 text-left hidden md:table-cell"><i
                                class="fas fa-calendar-alt mr-0.5 sm:mr-1"></i> Terdaftar</th>
                        <th class="px-2 sm:px-4 py-2 sm:py-3 text-left"><i class="fas fa-cog mr-0.5 sm:mr-1"></i> Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($patients as $patient)
                        <tr class="table-row hover:bg-gray-50 transition cursor-pointer"
                            onclick="window.location='{{ route('admin.patients.show', $patient) }}'">

                            {{-- Nama Pasien --}}
                            <td class="px-2 sm:px-4 py-2 sm:py-3">
                                <div class="flex items-center gap-1 sm:gap-2">
                                    <div class="w-7 h-7 sm:w-8 sm:h-8 rounded-full flex items-center justify-center text-white font-bold text-xs flex-shrink-0"
                                        style="background-color: var(--color-emerald)">
                                        {{ strtoupper(substr($patient->patient_name, 0, 1)) }}
                                    </div>
                                    <div>
                                        <p
                                            class="font-semibold text-gray-800 text-xs sm:text-sm truncate max-w-[80px] sm:max-w-[160px]">
                                            {{ $patient->patient_name }}
                                        </p>
                                        @if ($patient->user)
                                            <p class="text-[9px] sm:text-xs text-gray-400 flex items-center gap-1">
                                                <i class="fas fa-user-circle" style="color: var(--color-emerald)"></i>
                                                Member
                                            </p>
                                        @else
                                            <p class="text-[9px] sm:text-xs text-gray-400">
                                                <i class="fas fa-user-slash text-gray-300"></i> Guest
                                            </p>
                                        @endif
                                    </div>
                                </div>
                            </td>

                            {{-- Tgl Lahir --}}
                            <td class="px-2 sm:px-4 py-2 sm:py-3 text-gray-600 text-xs hidden sm:table-cell">
                                <div class="flex flex-col">
                                    <span><i class="far fa-calendar text-gray-400 mr-1"></i>
                                        {{ $patient->birth_date->format('d/m/Y') }}</span>
                                    <span class="text-gray-400">{{ $patient->age }} tahun</span>
                                </div>
                            </td>

                            {{-- Orang Tua --}}
                            <td class="px-2 sm:px-4 py-2 sm:py-3 text-gray-600 text-xs hidden md:table-cell">
                                <i class="fas fa-user text-gray-400 mr-1"></i>
                                {{ Str::limit($patient->parent_name, 18) }}
                            </td>

                            {{-- WhatsApp --}}
                            <td class="px-2 sm:px-4 py-2 sm:py-3 hidden lg:table-cell">
                                <a href="https://wa.me/{{ preg_replace('/^0/', '+62', $patient->whatsapp) }}"
                                    target="_blank"
                                    class="inline-flex items-center gap-1 text-emerald-600 hover:underline text-xs"
                                    onclick="event.stopPropagation()">
                                    <i class="fab fa-whatsapp"></i> {{ $patient->whatsapp }}
                                </a>
                            </td>

                            {{-- Total Kunjungan --}}
                            <td class="px-2 sm:px-4 py-2 sm:py-3 text-center">
                                <div class="flex flex-col items-center gap-0.5">
                                    <span
                                        class="inline-flex items-center gap-1 px-2 py-1 rounded-full text-xs font-bold bg-blue-100 text-blue-700">
                                        <i class="fas fa-calendar-check"></i>
                                        {{ $patient->total_visits ?? $patient->appointments_count }}x
                                    </span>
                                    <span class="text-[9px] text-gray-400">kunjungan</span>
                                </div>
                            </td>

                            {{-- Terdaftar --}}
                            <td class="px-2 sm:px-4 py-2 sm:py-3 text-gray-500 text-xs hidden md:table-cell">
                                <i class="far fa-calendar-alt text-gray-400 mr-1"></i>
                                {{ $patient->created_at->format('d/m/Y') }}
                            </td>

                            {{-- Aksi --}}
                            <td class="px-2 sm:px-4 py-2 sm:py-3">
                                <a href="{{ route('admin.patients.show', $patient) }}"
                                    class="inline-flex items-center gap-1 text-xs font-semibold bg-emerald-50 text-emerald-600 border border-emerald-200 rounded-lg px-2 sm:px-3 py-1 sm:py-1.5 hover:bg-emerald-600 hover:text-white hover:border-emerald-600 transition-all"
                                    onclick="event.stopPropagation()">
                                    <i class="fas fa-eye"></i>
                                    <span class="hidden sm:inline">Detail</span>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center">
                                <div class="flex flex-col items-center gap-3">
                                    <i class="fas fa-users-slash text-5xl text-gray-300"></i>
                                    <p class="text-gray-400 text-sm">Tidak ada data pasien.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if ($patients->hasPages())
            <div class="pagination-wrapper">
                {{ $patients->links() }}
            </div>
        @endif
    </div>

@endsection
