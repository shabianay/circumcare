@extends('layouts.admin')
@section('title', 'Jadwal')
@section('page_title', 'Kalender Jadwal')

@section('content')

<style>
    .filter-card {
        transition: all 0.3s ease;
    }
    .filter-card:hover {
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
    }
    .calendar-day {
        transition: all 0.2s ease;
        cursor: pointer;
    }
    .calendar-day:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }
    .calendar-header {
        background: linear-gradient(135deg, #f8f9fa, #ffffff);
    }
    .today-badge {
        animation: pulse 2s infinite;
    }
    @keyframes pulse {
        0%, 100% {
            box-shadow: 0 0 0 0 rgba(13, 122, 95, 0.4);
        }
        50% {
            box-shadow: 0 0 0 4px rgba(13, 122, 95, 0);
        }
    }
    .legend-item {
        transition: all 0.2s ease;
    }
    .legend-item:hover {
        transform: translateX(4px);
    }
    .stat-card {
        transition: all 0.2s ease;
    }
    .stat-card:hover {
        transform: translateY(-2px);
    }

    /* Responsive calendar */
    @media (max-width: 768px) {
        .calendar-day {
            min-height: 50px !important;
            padding: 0.25rem !important;
        }
        .calendar-day .text-sm {
            font-size: 0.7rem !important;
        }
        .calendar-day .text-xs {
            font-size: 0.55rem !important;
        }
        .calendar-day .gap-1 {
            gap: 0.1rem !important;
        }
        .calendar-day .w-3.h-3 {
            width: 0.5rem !important;
            height: 0.5rem !important;
        }
        .calendar-header h4 {
            font-size: 0.9rem !important;
        }
        .calendar-header .text-sm {
            font-size: 0.65rem !important;
        }
        .calendar-header .px-3 {
            padding-left: 0.5rem !important;
            padding-right: 0.5rem !important;
        }
        .calendar-header .py-1\\.5 {
            padding-top: 0.25rem !important;
            padding-bottom: 0.25rem !important;
        }
        .filter-card .flex-wrap {
            gap: 0.5rem;
        }
        .filter-card .min-w-\\[180px\\] {
            min-width: 120px !important;
        }
        .filter-card .min-w-\\[160px\\] {
            min-width: 110px !important;
        }
        .legend-item .text-xs {
            font-size: 0.6rem !important;
        }
        .legend-item .w-3.h-3 {
            width: 0.6rem !important;
            height: 0.6rem !important;
        }
        .stat-card .text-2xl {
            font-size: 1rem !important;
        }
        .stat-card .text-xs {
            font-size: 0.55rem !important;
        }
        .stat-card .gap-2 {
            gap: 0.25rem !important;
        }
        .stat-card .p-3 {
            padding: 0.5rem !important;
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
        .calendar-day {
            min-height: 40px !important;
            padding: 0.15rem !important;
            border-radius: 0.5rem !important;
        }
        .calendar-day .text-sm {
            font-size: 0.6rem !important;
        }
        .calendar-day .text-xs {
            font-size: 0.45rem !important;
        }
        .calendar-day .gap-1 {
            gap: 0 !important;
        }
        .grid-cols-7 {
            gap: 0.25rem !important;
        }
        .grid-cols-7 .text-center {
            font-size: 0.5rem !important;
            padding: 0.15rem !important;
        }
        .calendar-header .px-6 {
            padding-left: 0.5rem !important;
            padding-right: 0.5rem !important;
        }
        .calendar-header .py-4 {
            padding-top: 0.5rem !important;
            padding-bottom: 0.5rem !important;
        }
        .stat-card .text-2xl {
            font-size: 0.8rem !important;
        }
        .stat-card .text-xs {
            font-size: 0.5rem !important;
        }
        .stat-card .p-3 {
            padding: 0.3rem !important;
        }
        .stat-card .gap-2 {
            gap: 0.1rem !important;
        }
    }
</style>

{{-- Filter --}}
<div class="filter-card bg-white rounded-xl shadow-sm border border-gray-100 p-4 sm:p-5 mb-4 sm:mb-6">
    <form method="GET" action="{{ route('admin.schedule.index') }}" class="flex flex-wrap gap-2 sm:gap-3 items-end">
        <div class="min-w-[100px] sm:min-w-[120px]">
            <label class="form-label text-gray-600 text-[10px] sm:text-xs font-semibold uppercase tracking-wide">
                <i class="fas fa-calendar-alt text-emerald-600 mr-1"></i> Bulan
            </label>
            <select name="month" class="form-input w-full focus:ring-2 focus:ring-emerald-500/20 text-sm">
                @foreach (range(1, 12) as $m)
                    <option value="{{ $m }}" {{ $month == $m ? 'selected' : '' }}>
                        {{ \Carbon\Carbon::create(null, $m)->translatedFormat('F') }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="min-w-[80px] sm:min-w-[100px]">
            <label class="form-label text-gray-600 text-[10px] sm:text-xs font-semibold uppercase tracking-wide">
                <i class="fas fa-calendar-week text-emerald-600 mr-1"></i> Tahun
            </label>
            <select name="year" class="form-input w-full focus:ring-2 focus:ring-emerald-500/20 text-sm">
                @foreach ([now()->year - 1, now()->year, now()->year + 1] as $y)
                    <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>{{ $y }}</option>
                @endforeach
            </select>
        </div>
        <div class="flex-1 min-w-[120px] sm:min-w-[180px]">
            <label class="form-label text-gray-600 text-[10px] sm:text-xs font-semibold uppercase tracking-wide">
                <i class="fas fa-user-md text-emerald-600 mr-1"></i> Dokter
            </label>
            <select name="doctor_id" class="form-input w-full focus:ring-2 focus:ring-emerald-500/20 text-sm">
                <option value="">Semua Dokter</option>
                @foreach ($doctors as $doc)
                    <option value="{{ $doc->id }}" {{ request('doctor_id') == $doc->id ? 'selected' : '' }}>
                        {{ $doc->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="min-w-[110px] sm:min-w-[160px]">
            <label class="form-label text-gray-600 text-[10px] sm:text-xs font-semibold uppercase tracking-wide">
                <i class="fas fa-building text-emerald-600 mr-1"></i> Cabang
            </label>
            <select name="branch_id" class="form-input w-full focus:ring-2 focus:ring-emerald-500/20 text-sm">
                <option value="">Semua Cabang</option>
                @foreach ($branches as $branch)
                    <option value="{{ $branch->id }}" {{ request('branch_id') == $branch->id ? 'selected' : '' }}>
                        {{ $branch->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <button type="submit"
            class="inline-flex items-center gap-1 sm:gap-2 bg-emerald-600 hover:bg-emerald-700 text-white px-3 sm:px-5 py-2 sm:py-2.5 rounded-lg font-semibold transition-all shadow-sm hover:shadow-md text-xs sm:text-sm">
            <i class="fas fa-calendar-alt"></i> Tampilkan
        </button>
    </form>
</div>

{{-- Legend & Summary Stats --}}
<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden mb-4 sm:mb-6">
    {{-- Legend --}}
    <div class="px-3 sm:px-6 py-2.5 sm:py-4 border-b border-gray-100 bg-gradient-to-r from-gray-50 to-white">
        <div class="flex flex-wrap items-center justify-between gap-2 sm:gap-3">
            <div class="flex flex-wrap gap-2 sm:gap-4">
                <div class="legend-item flex items-center gap-1 sm:gap-2">
                    <div class="w-2 h-2 sm:w-3 sm:h-3 rounded-full bg-emerald-500 animate-pulse"></div>
                    <span class="text-[10px] sm:text-xs text-gray-600">Hari ini</span>
                </div>
                <div class="legend-item flex items-center gap-1 sm:gap-2">
                    <div class="w-2 h-2 sm:w-3 sm:h-3 rounded" style="background-color: var(--color-emerald-pale)"></div>
                    <span class="text-[10px] sm:text-xs text-gray-600">Ada booking</span>
                </div>
                <div class="legend-item flex items-center gap-1 sm:gap-2">
                    <div class="w-2 h-2 sm:w-3 sm:h-3 rounded bg-gray-100 border border-gray-200"></div>
                    <span class="text-[10px] sm:text-xs text-gray-600">Tidak ada booking</span>
                </div>
                <div class="legend-item flex items-center gap-1 sm:gap-2">
                    <div class="w-2 h-2 sm:w-3 sm:h-3 rounded bg-gray-100/50 border border-gray-300"></div>
                    <span class="text-[10px] sm:text-xs text-gray-600">Weekend</span>
                </div>
            </div>
            <div class="flex items-center gap-1 sm:gap-2">
                <i class="fas fa-info-circle text-emerald-500 text-[10px] sm:text-xs"></i>
                <span class="text-[9px] sm:text-xs text-gray-400">Klik tanggal untuk detail</span>
            </div>
        </div>
    </div>
    
    {{-- Summary Stats --}}
    @php
        $totalBookings = is_array($bookingsPerDay) ? array_sum($bookingsPerDay) : $bookingsPerDay->sum();
        $daysWithBookings = is_array($bookingsPerDay) ? count(array_filter($bookingsPerDay)) : $bookingsPerDay->filter()->count();
        $avgPerDay = $daysInMonth > 0 ? round($totalBookings / $daysInMonth, 1) : 0;
    @endphp
    
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-2 sm:gap-4 p-3 sm:p-5">
        <div class="stat-card text-center p-2 sm:p-3 rounded-xl bg-emerald-50">
            <div class="flex items-center justify-center gap-1 sm:gap-2 mb-0.5 sm:mb-1">
                <i class="fas fa-calendar-check text-emerald-600 text-sm sm:text-base"></i>
                <div class="text-lg sm:text-2xl font-bold text-emerald-600">{{ $totalBookings }}</div>
            </div>
            <div class="text-[8px] sm:text-xs text-gray-500">Total Booking</div>
        </div>
        <div class="stat-card text-center p-2 sm:p-3 rounded-xl bg-blue-50">
            <div class="flex items-center justify-center gap-1 sm:gap-2 mb-0.5 sm:mb-1">
                <i class="fas fa-calendar-alt text-blue-600 text-sm sm:text-base"></i>
                <div class="text-lg sm:text-2xl font-bold text-blue-600">{{ $daysInMonth }}</div>
            </div>
            <div class="text-[8px] sm:text-xs text-gray-500">Hari dalam Bulan</div>
        </div>
        <div class="stat-card text-center p-2 sm:p-3 rounded-xl bg-orange-50">
            <div class="flex items-center justify-center gap-1 sm:gap-2 mb-0.5 sm:mb-1">
                <i class="fas fa-chart-line text-orange-600 text-sm sm:text-base"></i>
                <div class="text-lg sm:text-2xl font-bold text-orange-600">{{ $daysWithBookings }}</div>
            </div>
            <div class="text-[8px] sm:text-xs text-gray-500">Hari dengan Booking</div>
        </div>
        <div class="stat-card text-center p-2 sm:p-3 rounded-xl bg-purple-50">
            <div class="flex items-center justify-center gap-1 sm:gap-2 mb-0.5 sm:mb-1">
                <i class="fas fa-chart-simple text-purple-600 text-sm sm:text-base"></i>
                <div class="text-lg sm:text-2xl font-bold text-purple-600">{{ $avgPerDay }}</div>
            </div>
            <div class="text-[8px] sm:text-xs text-gray-500">Rata-rata per Hari</div>
        </div>
    </div>
</div>

{{-- Kalender --}}
<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    {{-- Header --}}
    <div class="calendar-header px-3 sm:px-6 py-2.5 sm:py-4 border-b border-gray-100 bg-gradient-to-r from-gray-50 to-white">
        <div class="flex items-center justify-between flex-wrap gap-2 sm:gap-3">
            <h4 class="font-bold text-sm sm:text-lg text-gray-800 flex items-center gap-1 sm:gap-2">
                <i class="fas fa-calendar-check text-emerald-600"></i>
                {{ \Carbon\Carbon::create($year, $month)->translatedFormat('F Y') }}
            </h4>
            <div class="flex gap-1 sm:gap-2">
                <a href="{{ route('admin.schedule.index', ['month' => $month-1, 'year' => $year, 'doctor_id' => request('doctor_id'), 'branch_id' => request('branch_id')]) }}" 
                   class="inline-flex items-center gap-0.5 sm:gap-1 px-1.5 sm:px-3 py-1 sm:py-1.5 rounded-lg bg-gray-100 hover:bg-gray-200 text-gray-600 transition-all text-[10px] sm:text-sm">
                    <i class="fas fa-chevron-left text-[8px] sm:text-xs"></i> <span class="hidden xs:inline">Prev</span>
                </a>
                <a href="{{ route('admin.schedule.index', ['month' => $month+1, 'year' => $year, 'doctor_id' => request('doctor_id'), 'branch_id' => request('branch_id')]) }}" 
                   class="inline-flex items-center gap-0.5 sm:gap-1 px-1.5 sm:px-3 py-1 sm:py-1.5 rounded-lg bg-gray-100 hover:bg-gray-200 text-gray-600 transition-all text-[10px] sm:text-sm">
                    <span class="hidden xs:inline">Next</span> <i class="fas fa-chevron-right text-[8px] sm:text-xs"></i>
                </a>
            </div>
        </div>
    </div>

    <div class="p-2 sm:p-5">
        {{-- Header hari --}}
        <div class="grid grid-cols-7 gap-1 sm:gap-2 mb-1 sm:mb-2">
            @foreach (['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'] as $day)
                <div class="text-center text-[8px] sm:text-xs font-bold text-gray-500 py-1 sm:py-2 rounded-lg bg-gray-50">
                    <span class="hidden xs:inline">{{ $day }}</span>
                    <span class="xs:hidden">{{ substr($day, 0, 1) }}</span>
                </div>
            @endforeach
        </div>

        {{-- Grid tanggal --}}
        <div class="grid grid-cols-7 gap-1 sm:gap-2">
            {{-- Offset awal bulan (firstDay = 1=Mon, 7=Sun) --}}
            @for ($i = 1; $i < $firstDay; $i++)
                <div class="rounded-xl p-1 sm:p-2 text-center min-h-[40px] sm:min-h-[70px] bg-gray-50/30"></div>
            @endfor

            @for ($day = 1; $day <= $daysInMonth; $day++)
                @php
                    $dateKey = \Carbon\Carbon::create($year, $month, $day)->format('Y-m-d');
                    $count = isset($bookingsPerDay[$dateKey]) ? $bookingsPerDay[$dateKey] : 0;
                    $isToday = $dateKey === now()->format('Y-m-d');
                    $isWeekend = \Carbon\Carbon::create($year, $month, $day)->isWeekend();
                    $isOffDay = isset($offDays[$dateKey]) && $offDays[$dateKey]->count() > 0;
                @endphp
                <div class="calendar-day rounded-lg sm:rounded-xl p-1 sm:p-2 text-center transition-all min-h-[40px] sm:min-h-[80px] flex flex-col items-center justify-center gap-0.5 sm:gap-1
                    {{ $isToday ? 'today-badge ring-1 sm:ring-2 ring-emerald-500 shadow-md' : '' }}
                    {{ $count > 0 ? 'bg-emerald-50 hover:bg-emerald-100' : 'bg-gray-50 hover:bg-gray-100' }}
                    {{ $isWeekend && !$isToday && $count == 0 ? 'bg-gray-100/50' : '' }}
                    {{ $isOffDay ? 'bg-red-50 border border-red-200' : '' }}
                    relative"
                    onclick="window.location='{{ route('admin.appointments.index', ['date' => $dateKey, 'doctor_id' => request('doctor_id'), 'branch_id' => request('branch_id')]) }}'">
                    
                    <span class="text-[10px] sm:text-sm font-bold {{ $isToday ? 'text-emerald-700' : ($count > 0 ? 'text-emerald-600' : 'text-gray-600') }}">
                        {{ $day }}
                    </span>
                    
                    @if ($count > 0)
                        <div class="flex items-center gap-0.5 sm:gap-1">
                            <i class="fas fa-calendar-check text-emerald-500 text-[6px] sm:text-xs"></i>
                            <span class="text-[6px] sm:text-xs font-semibold text-emerald-600">
                                {{ $count }}
                            </span>
                        </div>
                    @else
                        <span class="text-[6px] sm:text-xs text-gray-400">—</span>
                    @endif
                    
                    @if ($isOffDay)
                        <span class="text-[6px] sm:text-xs text-red-500 font-semibold"><i class="fas fa-ban"></i> Libur</span>
                    @endif
                    
                    @if ($isToday)
                        <div class="absolute -top-0.5 sm:-top-1 -right-0.5 sm:-right-1">
                            <span class="flex h-1.5 w-1.5 sm:h-2 sm:w-2">
                                <span class="animate-ping absolute inline-flex h-1.5 w-1.5 sm:h-2 sm:w-2 rounded-full bg-emerald-400 opacity-75"></span>
                                <span class="relative inline-flex rounded-full h-1.5 w-1.5 sm:h-2 sm:w-2 bg-emerald-500"></span>
                            </span>
                        </div>
                    @endif
                </div>
            @endfor
        </div>
    </div>
</div>

{{-- Off-Day Management --}}
<div class="mt-6 bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-100 bg-gradient-to-r from-gray-50 to-white">
        <h4 class="font-bold text-sm text-gray-800"><i class="fas fa-calendar-times text-red-500 mr-2"></i> Atur Hari Libur Dokter</h4>
    </div>
    <div class="p-6">
        <form action="{{ route('admin.schedule.block') }}" method="POST" class="flex flex-wrap gap-3 items-end">
            @csrf
            <div>
                <label class="form-label text-xs font-semibold text-gray-600">Dokter</label>
                <select name="doctor_id" class="form-input" required>
                    @foreach($doctors as $doc)
                        <option value="{{ $doc->id }}">{{ $doc->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="form-label text-xs font-semibold text-gray-600">Tanggal</label>
                <input type="date" name="off_date" class="form-input" min="{{ now()->format('Y-m-d') }}" required>
            </div>
            <div>
                <label class="form-label text-xs font-semibold text-gray-600">Alasan</label>
                <input type="text" name="reason" class="form-input" placeholder="Cuti / Izin">
            </div>
            <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded-lg font-semibold text-sm"><i class="fas fa-plus"></i> Tambah</button>
        </form>

        @if($offDays && $offDays->flatten()->count() > 0)
            <div class="mt-4 space-y-1">
                @foreach($offDays->flatten(1) as $off)
                    <div class="flex items-center justify-between text-sm py-1 px-3 rounded-lg bg-red-50">
                        <span><strong>{{ $off->doctor->name }}</strong> — {{ $off->off_date->format('d M Y') }} @if($off->reason)<span class="text-gray-500">({{ $off->reason }})</span>@endif</span>
                        <form action="{{ route('admin.schedule.unblock') }}" method="POST" class="inline">
                            @csrf
                            <input type="hidden" name="doctor_id" value="{{ $off->doctor_id }}">
                            <input type="hidden" name="off_date" value="{{ $off->off_date->format('Y-m-d') }}">
                            <button type="submit" class="text-red-500 hover:text-red-700 text-xs"><i class="fas fa-times"></i></button>
                        </form>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>

{{-- Script untuk navigasi cepat --}}
<script>
    document.querySelectorAll('.calendar-day').forEach(day => {
        day.addEventListener('mouseenter', function(e) {
            const count = this.querySelector('.font-semibold')?.innerText;
            if (count) {
                this.style.cursor = 'pointer';
            }
        });
    });
</script>

@endsection