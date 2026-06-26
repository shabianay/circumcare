@extends('layouts.admin')
@section('title', 'Dashboard')
@section('page_title', 'Dashboard')

@section('content')

<style>
    .stat-card {
        transition: all 0.3s ease;
    }
    .stat-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 24px rgba(0, 0, 0, 0.1);
    }
    .chart-bar {
        transition: all 0.3s ease;
    }
    .chart-bar:hover {
        opacity: 0.8;
        transform: scaleY(1.05);
    }
    .table-row {
        transition: all 0.2s ease;
    }
    .table-row:hover {
        background-color: #f9fafb;
    }
    .recent-item {
        transition: all 0.2s ease;
    }
    .recent-item:hover {
        background-color: #f9fafb;
        transform: translateX(4px);
    }

    /* Responsive table improvements */
    @media (max-width: 768px) {
        .table-responsive {
            font-size: 0.7rem;
        }
        .table-responsive .px-5 {
            padding-left: 0.5rem;
            padding-right: 0.5rem;
        }
        .table-responsive .py-3 {
            padding-top: 0.4rem;
            padding-bottom: 0.4rem;
        }
        .stat-card .text-2xl {
            font-size: 1.1rem;
        }
        .stat-card .text-lg {
            font-size: 1rem;
        }
    }

    @media (max-width: 480px) {
        .stat-card .text-2xl {
            font-size: 0.9rem;
        }
        .stat-card .w-10.h-10 {
            width: 1.8rem;
            height: 1.8rem;
        }
        .stat-card .w-8.h-8 {
            width: 1.5rem;
            height: 1.5rem;
        }
        .stat-card .text-base {
            font-size: 0.7rem;
        }
    }
</style>

{{-- Stats --}}
<div class="grid grid-cols-2 sm:grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4 mb-4 sm:mb-6">
    @foreach ([
        ['label' => 'Booking Bulan Ini', 'value' => $stats['booking_bulan_ini'], 'icon' => 'fas fa-calendar-alt', 'color' => 'emerald', 'bg' => 'bg-emerald-50', 'change' => $stats['booking_bulan_ini'] > 0 ? '<i class="fas fa-arrow-up text-emerald-600"></i> ' . $stats['booking_bulan_ini'] . ' booking' : '<span class="text-gray-400">Tidak ada booking</span>'],
        ['label' => 'Jadwal Hari Ini', 'value' => $stats['jadwal_hari_ini'], 'icon' => 'fas fa-calendar-day', 'color' => 'gold', 'bg' => 'bg-yellow-50', 'change' => '<i class="fas fa-check-circle text-emerald-600"></i> ' . $statusHariIni['selesai'] . ' selesai'],
        ['label' => 'Total Pasien', 'value' => $stats['total_pasien'], 'icon' => 'fas fa-users', 'color' => 'blue', 'bg' => 'bg-blue-50', 'change' => '<i class="fas fa-user-plus"></i> Pasien terdaftar'],
        ['label' => 'Revenue Bulan Ini', 'value' => 'Rp ' . number_format($stats['revenue_bulan_ini'], 0, ',', '.'), 'icon' => 'fas fa-chart-line', 'color' => 'red', 'bg' => 'bg-red-50', 'change' => '<i class="fas fa-money-bill-wave"></i> DP terbayar'],
    ] as $s)
        <div class="stat-card bg-white rounded-xl sm:rounded-2xl p-3 sm:p-5 border border-gray-100 shadow-sm hover:shadow-md transition-all">
            <div class="flex items-center justify-between mb-2 sm:mb-3">
                <div class="w-8 h-8 sm:w-10 sm:h-10 rounded-lg sm:rounded-xl flex items-center justify-center {{ $s['bg'] }}"
                    style="color: {{ $s['color'] === 'emerald' ? '#0d7a5f' : ($s['color'] === 'gold' ? '#c9a84c' : ($s['color'] === 'blue' ? '#3b82f6' : '#ef4444')) }}">
                    <i class="{{ $s['icon'] }} text-base sm:text-xl"></i>
                </div>
            </div>
            <p class="text-lg sm:text-2xl font-display font-bold text-gray-800 mb-0.5 sm:mb-1">{{ $s['value'] }}</p>
            <p class="text-[10px] sm:text-xs font-bold text-gray-500 uppercase tracking-wider">{{ $s['label'] }}</p>
            <p class="text-[10px] sm:text-xs text-gray-400 mt-1 sm:mt-2 line-clamp-1">{!! $s['change'] !!}</p>
        </div>
    @endforeach
</div>

{{-- Chart & Status --}}
<div class="grid grid-cols-1 lg:grid-cols-2 gap-3 sm:gap-4 mb-4 sm:mb-6">
    {{-- Chart --}}
    <div class="bg-white rounded-xl sm:rounded-2xl p-3 sm:p-5 border border-gray-100 shadow-sm hover:shadow-md transition-all">
        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between mb-3 sm:mb-4">
            <h4 class="font-bold text-xs sm:text-sm text-gray-700 flex items-center">
                <i class="fas fa-chart-bar text-emerald-600 mr-1 sm:mr-2"></i> Booking per Minggu (Bulan Ini)
            </h4>
            <span class="text-[10px] sm:text-xs text-gray-400 bg-gray-100 px-2 py-0.5 sm:py-1 rounded-full mt-1 sm:mt-0">
                <i class="fas fa-calendar-week"></i> {{ now()->format('F Y') }}
            </span>
        </div>
        <div class="flex items-end justify-center gap-1 sm:gap-3" style="min-height: 120px;">
            @php $maxValue = max(array_column($chartData, 'value')) ?: 1; @endphp
            @foreach ($chartData as $d)
                @php
                    $height = $d['value'] > 0 ? max(20, round(($d['value'] / $maxValue) * 100)) : 20;
                    $barColor = $d['value'] > 0 ? 'bg-emerald-500' : 'bg-gray-300';
                @endphp
                <div class="flex-1 flex flex-col items-center gap-0.5 sm:gap-1 group" style="justify-content: flex-end;">
                    <span class="text-[10px] sm:text-xs font-semibold text-gray-600 opacity-0 group-hover:opacity-100 transition-opacity mb-0.5 sm:mb-1">{{ $d['value'] }}</span>
                    <div class="w-full {{ $barColor }} rounded-t-lg chart-bar transition-all duration-300 relative"
                        style="height: {{ $height }}px; min-height: 12px;">
                        <div class="absolute -top-6 sm:-top-8 left-1/2 transform -translate-x-1/2 bg-gray-800 text-white text-[9px] sm:text-xs px-1.5 sm:px-2 py-0.5 sm:py-1 rounded opacity-0 group-hover:opacity-100 transition-opacity whitespace-nowrap">
                            {{ $d['value'] }} booking
                        </div>
                    </div>
                    <span class="text-[9px] sm:text-xs text-gray-400 font-medium mt-0.5 sm:mt-1">{{ $d['label'] }}</span>
                </div>
            @endforeach
        </div>
    </div>

    {{-- Status Booking Hari Ini --}}
    <div class="bg-white rounded-xl sm:rounded-2xl p-3 sm:p-5 border border-gray-100 shadow-sm hover:shadow-md transition-all">
        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between mb-3 sm:mb-4">
            <h4 class="font-bold text-xs sm:text-sm text-gray-700 flex items-center">
                <i class="fas fa-chart-pie text-emerald-600 mr-1 sm:mr-2"></i> Status Booking Hari Ini
            </h4>
            <span class="text-[10px] sm:text-xs text-gray-400 bg-gray-100 px-2 py-0.5 sm:py-1 rounded-full mt-1 sm:mt-0">
                <i class="fas fa-calendar-day"></i> {{ now()->translatedFormat('d F Y') }}
            </span>
        </div>
        <div class="space-y-2 sm:space-y-4">
            @foreach ([['label' => 'Selesai', 'val' => $statusHariIni['selesai'], 'color' => 'bg-emerald-500', 'icon' => 'fas fa-check-circle', 'icon_color' => 'text-emerald-600'], ['label' => 'Confirmed', 'val' => $statusHariIni['confirmed'], 'color' => 'bg-gold', 'icon' => 'fas fa-check-double', 'icon_color' => 'text-gold'], ['label' => 'Pending Bayar', 'val' => $statusHariIni['pending_bayar'], 'color' => 'bg-blue-500', 'icon' => 'fas fa-clock', 'icon_color' => 'text-blue-600'], ['label' => 'Dibatalkan', 'val' => $statusHariIni['dibatalkan'], 'color' => 'bg-red-500', 'icon' => 'fas fa-ban', 'icon_color' => 'text-red-600']] as $s)
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-2 sm:gap-3">
                        <div class="w-6 h-6 sm:w-8 sm:h-8 rounded-lg flex items-center justify-center bg-gray-50">
                            <i class="{{ $s['icon'] }} {{ $s['icon_color'] }} text-[10px] sm:text-sm"></i>
                        </div>
                        <div class="flex-1 min-w-[80px] sm:min-w-[100px]">
                            <p class="text-xs sm:text-sm font-medium text-gray-700">{{ $s['label'] }}</p>
                            <div class="w-20 sm:w-32 h-1 sm:h-1.5 bg-gray-100 rounded-full overflow-hidden mt-0.5 sm:mt-1">
                                <div class="h-full {{ $s['color'] }} rounded-full"
                                    style="width: {{ $statusHariIni['total'] > 0 ? ($s['val'] / $statusHariIni['total']) * 100 : 0 }}%">
                                </div>
                            </div>
                        </div>
                    </div>
                    <span class="font-bold text-base sm:text-xl text-gray-800">{{ $s['val'] }}</span>
                </div>
            @endforeach
        </div>
        <div class="mt-3 sm:mt-4 pt-2 sm:pt-3 border-t border-gray-100 flex flex-col sm:flex-row justify-between text-[9px] sm:text-xs text-gray-400 gap-1 sm:gap-0">
            <span><i class="fas fa-chart-line"></i> Total: {{ $statusHariIni['total'] }} booking</span>
            <span><i class="fas fa-percent"></i> Tingkat penyelesaian: {{ $statusHariIni['total'] > 0 ? round(($statusHariIni['selesai'] / $statusHariIni['total']) * 100) : 0 }}%</span>
        </div>
    </div>
</div>

{{-- Grafik 14 Hari --}}
<div class="bg-white rounded-xl sm:rounded-2xl p-3 sm:p-5 border border-gray-100 shadow-sm hover:shadow-md transition-all mb-4 sm:mb-6">
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between mb-3 sm:mb-4">
        <h4 class="font-bold text-xs sm:text-sm text-gray-700 flex items-center">
            <i class="fas fa-chart-line text-emerald-600 mr-1 sm:mr-2"></i> Tren Booking 14 Hari Terakhir
        </h4>
        <span class="text-[10px] sm:text-xs text-gray-400 bg-gray-100 px-2 py-0.5 sm:py-1 rounded-full mt-1 sm:mt-0">
            <i class="fas fa-calendar-week"></i> {{ now()->subDays(13)->format('d/m') }} – {{ now()->format('d/m/Y') }}
        </span>
    </div>
    <div class="flex items-end justify-center gap-1 sm:gap-2" style="min-height: 100px;">
        @php $maxDaily = max($dailyChart->pluck('value')->max(), 1); @endphp
        @foreach ($dailyChart as $d)
            @php
                $h = $d['value'] > 0 ? max(16, round(($d['value'] / $maxDaily) * 90)) : 8;
                $isToday = $d['label'] === now()->format('d/m');
            @endphp
            <div class="flex-1 flex flex-col items-center gap-0.5 sm:gap-1 group" style="justify-content: flex-end;">
                <span class="text-[9px] sm:text-xs font-semibold {{ $d['value'] > 0 ? 'text-emerald-600' : 'text-gray-400' }}">{{ $d['value'] }}</span>
                <div class="w-full rounded-t-lg transition-all duration-300 relative"
                    style="height: {{ $h }}px; min-height: 6px; background: {{ $d['value'] > 0 ? 'var(--color-emerald)' : '#e5e7eb' }};">
                </div>
                <span class="text-[8px] sm:text-[10px] text-gray-400 font-medium {{ $isToday ? 'text-emerald-600 font-bold' : '' }}">{{ $d['day'] }}</span>
                <span class="text-[7px] sm:text-[9px] text-gray-400">{{ $d['label'] }}</span>
            </div>
        @endforeach
    </div>
</div>

{{-- Tabel Jadwal Hari Ini --}}
<div class="bg-white rounded-xl sm:rounded-2xl border border-gray-100 shadow-sm overflow-hidden mb-4 sm:mb-6">
    <div class="px-3 sm:px-6 py-2.5 sm:py-4 border-b border-gray-100 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-2 sm:gap-3 bg-gradient-to-r from-gray-50 to-white">
        <h4 class="font-bold text-xs sm:text-sm text-gray-700 flex items-center">
            <i class="fas fa-calendar-check text-emerald-600 mr-1 sm:mr-2"></i> Jadwal Hari Ini
        </h4>
        <a href="{{ route('admin.appointments.index') }}"
            class="inline-flex items-center gap-1 text-[10px] sm:text-xs text-emerald-600 font-semibold hover:text-emerald-700 transition-colors">
            Lihat Semua <i class="fas fa-arrow-right"></i>
        </a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-[11px] sm:text-sm table-responsive">
            <thead class="bg-gray-50 text-[10px] sm:text-xs text-gray-500 uppercase tracking-wider border-b border-gray-100">
                <tr>
                    <th class="px-2 sm:px-5 py-2 sm:py-3 text-left"><i class="fas fa-qrcode mr-0.5 sm:mr-1"></i> No. Booking</th>
                    <th class="px-2 sm:px-5 py-2 sm:py-3 text-left"><i class="fas fa-user mr-0.5 sm:mr-1"></i> Pasien</th>
                    <th class="px-2 sm:px-5 py-2 sm:py-3 text-left hidden sm:table-cell"><i class="fas fa-user-md mr-0.5 sm:mr-1"></i> Dokter</th>
                    <th class="px-2 sm:px-5 py-2 sm:py-3 text-left"><i class="far fa-clock mr-0.5 sm:mr-1"></i> Jam</th>
                    <th class="px-2 sm:px-5 py-2 sm:py-3 text-left hidden md:table-cell"><i class="fas fa-syringe mr-0.5 sm:mr-1"></i> Metode</th>
                    <th class="px-2 sm:px-5 py-2 sm:py-3 text-left"><i class="fas fa-chart-line mr-0.5 sm:mr-1"></i> Status</th>
                    <th class="px-2 sm:px-5 py-2 sm:py-3 text-left"><i class="fas fa-cog mr-0.5 sm:mr-1"></i> Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($jadwalHariIni as $apt)
                    <tr class="table-row hover:bg-gray-50 transition cursor-pointer" onclick="window.location='{{ route('admin.appointments.show', $apt) }}'">
                        <td class="px-2 sm:px-5 py-1.5 sm:py-3 font-mono text-[10px] sm:text-xs font-semibold text-gray-700">
                            <i class="fas fa-ticket-alt text-gray-400 mr-0.5 sm:mr-1"></i> {{ Str::limit($apt->booking_code, 8) }}
                        </td>
                        <td class="px-2 sm:px-5 py-1.5 sm:py-3">
                            <div class="flex items-center gap-1 sm:gap-2">
                                <div class="w-5 h-5 sm:w-7 sm:h-7 rounded-full bg-emerald-100 flex items-center justify-center">
                                    <i class="fas fa-child text-emerald-600 text-[8px] sm:text-xs"></i>
                                </div>
                                <span class="font-semibold text-gray-800 text-[10px] sm:text-sm truncate max-w-[60px] sm:max-w-[120px]">{{ $apt->patient->patient_name }}</span>
                            </div>
                        </td>
                        <td class="px-2 sm:px-5 py-1.5 sm:py-3 text-gray-600 hidden sm:table-cell">
                            <i class="fas fa-stethoscope text-gray-400 mr-0.5 sm:mr-1"></i> {{ Str::limit($apt->doctor->name, 15) }}
                        </td>
                        <td class="px-2 sm:px-5 py-1.5 sm:py-3 text-gray-600 text-[10px] sm:text-sm">
                            <i class="far fa-clock text-gray-400 mr-0.5 sm:mr-1"></i> {{ substr($apt->appointment_time, 0, 5) }}
                        </td>
                        <td class="px-2 sm:px-5 py-1.5 sm:py-3 hidden md:table-cell">
                            <span class="bg-gray-100 px-1 sm:px-2 py-0.5 sm:py-1 rounded text-[9px] sm:text-xs">
                                <i class="fas fa-syringe text-emerald-600 mr-0.5 sm:mr-1"></i> {{ $apt->method_label }}
                            </span>
                        </td>
                        <td class="px-2 sm:px-5 py-1.5 sm:py-3">
                            @php
                                $pillClass = match ($apt->status) {
                                    'done' => 'bg-green-100 text-green-700',
                                    'confirmed' => 'bg-blue-100 text-blue-700',
                                    'in_progress' => 'bg-yellow-100 text-yellow-700',
                                    'cancelled' => 'bg-red-100 text-red-700',
                                    default => 'bg-gray-100 text-gray-600',
                                };
                                $pillIcon = match ($apt->status) {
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
                            <span class="inline-flex items-center gap-0.5 sm:gap-1 px-1 sm:px-2 py-0.5 sm:py-1 rounded-full text-[8px] sm:text-xs font-semibold {{ $pillClass }}">
                                <i class="fas {{ $pillIcon }}"></i> <span class="hidden xs:inline">{{ $statusLabel }}</span>
                            </span>
                        </td>
                        <td class="px-2 sm:px-5 py-1.5 sm:py-3">
                            @if ($apt->status !== 'done' && $apt->status !== 'cancelled')
                                <form action="{{ route('admin.appointments.status', $apt) }}" method="POST" class="inline" onsubmit="return confirm('Tandai appointment ini sebagai selesai?')">
                                    @csrf @method('PATCH')
                                    <input type="hidden" name="status" value="done">
                                    <button class="inline-flex items-center gap-0.5 sm:gap-1 text-[8px] sm:text-xs font-semibold bg-emerald-50 text-emerald-600 border border-emerald-200 rounded-lg px-1.5 sm:px-3 py-0.5 sm:py-1.5 hover:bg-emerald-600 hover:text-white hover:border-emerald-600 transition-all">
                                        <i class="fas fa-check-circle"></i> <span class="hidden sm:inline">Selesai</span>
                                    </button>
                                </form>
                            @else
                                <span class="text-gray-300 text-[10px] sm:text-xs"><i class="fas fa-check"></i></span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-3 sm:px-5 py-8 sm:py-12 text-center">
                            <div class="flex flex-col items-center gap-1 sm:gap-2">
                                <i class="fas fa-calendar-times text-3xl sm:text-4xl text-gray-300"></i>
                                <p class="text-gray-400 text-xs sm:text-sm">Tidak ada jadwal untuk hari ini.</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Booking Terbaru --}}
<div class="bg-white rounded-xl sm:rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
    <div class="px-3 sm:px-6 py-2.5 sm:py-4 border-b border-gray-100 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-2 sm:gap-3 bg-gradient-to-r from-gray-50 to-white">
        <h4 class="font-bold text-xs sm:text-sm text-gray-700 flex items-center">
            <i class="fas fa-history text-emerald-600 mr-1 sm:mr-2"></i> Booking Terbaru
        </h4>
        <a href="{{ route('admin.appointments.index') }}"
            class="inline-flex items-center gap-1 text-[10px] sm:text-xs text-emerald-600 font-semibold hover:text-emerald-700 transition-colors">
            Lihat Semua <i class="fas fa-arrow-right"></i>
        </a>
    </div>
    <div class="divide-y divide-gray-50">
        @forelse($recentBookings as $booking)
            <div class="recent-item px-3 sm:px-6 py-2 sm:py-3 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-2 sm:gap-4 hover:bg-gray-50 transition-all cursor-pointer" onclick="window.location='{{ route('admin.appointments.show', $booking) }}'">
                <div class="flex items-center gap-2 sm:gap-3 w-full sm:w-auto">
                    <div class="w-8 h-8 sm:w-10 sm:h-10 rounded-full bg-gradient-to-br from-emerald-500 to-emerald-700 flex items-center justify-center text-white text-xs sm:text-sm font-bold flex-shrink-0 shadow-sm">
                        {{ strtoupper(substr($booking->patient->patient_name, 0, 1)) }}
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="font-semibold text-xs sm:text-sm text-gray-800 truncate">{{ $booking->patient->patient_name }}</p>
                        <p class="text-[10px] sm:text-xs text-gray-400 truncate">
                            <i class="fas fa-qrcode"></i> {{ $booking->booking_code }} •
                            <i class="far fa-calendar-alt"></i> {{ $booking->appointment_date->format('d M Y') }}
                        </p>
                    </div>
                </div>
                <div class="flex items-center gap-2 sm:gap-3 w-full sm:w-auto justify-start sm:justify-end">
                    <span class="text-[9px] sm:text-xs font-semibold text-gray-500 bg-gray-100 px-1.5 sm:px-2 py-0.5 sm:py-1 rounded">
                        <i class="fas fa-syringe text-emerald-600 mr-0.5 sm:mr-1"></i> {{ Str::limit($booking->method_label, 10) }}
                    </span>
                    @php
                        $sc = match ($booking->status) {
                            'done' => 'bg-green-100 text-green-700',
                            'confirmed' => 'bg-blue-100 text-blue-700',
                            'cancelled' => 'bg-red-100 text-red-700',
                            default => 'bg-gray-100 text-gray-600',
                        };
                        $icon = match ($booking->status) {
                            'done' => 'fa-check-circle',
                            'confirmed' => 'fa-check-double',
                            'cancelled' => 'fa-ban',
                            default => 'fa-clock',
                        };
                    @endphp
                    <span class="inline-flex items-center gap-0.5 sm:gap-1 px-1.5 sm:px-2 py-0.5 sm:py-1 rounded-full text-[8px] sm:text-xs font-semibold {{ $sc }}">
                        <i class="fas {{ $icon }}"></i> <span class="hidden xs:inline">{{ ucfirst($booking->status) }}</span>
                    </span>
                </div>
            </div>
        @empty
            <div class="px-3 sm:px-6 py-8 sm:py-12 text-center">
                <div class="flex flex-col items-center gap-1 sm:gap-2">
                    <i class="fas fa-inbox text-3xl sm:text-4xl text-gray-300"></i>
                    <p class="text-gray-400 text-xs sm:text-sm">Belum ada booking.</p>
                </div>
            </div>
        @endforelse
    </div>
</div>

@endsection