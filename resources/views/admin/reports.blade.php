@extends('layouts.admin')
@section('title', 'Laporan Keuangan')
@section('page_title', 'Laporan Keuangan')

@section('content')
<div class="space-y-6">

    {{-- Filter --}}
    <div class="filter-card bg-white rounded-xl shadow-sm border border-gray-100 p-4 sm:p-5 mb-4 sm:mb-6">
        <form method="GET" action="{{ route('admin.reports.index') }}" class="flex flex-wrap gap-3 items-end">
            <div>
                <label class="form-label text-gray-600 text-xs font-semibold uppercase tracking-wide">
                    <i class="fas fa-calendar-alt text-emerald-600 mr-1"></i> Dari Tanggal
                </label>
                <input type="date" name="start_date" class="form-input" value="{{ $startDate->format('Y-m-d') }}">
            </div>
            <div>
                <label class="form-label text-gray-600 text-xs font-semibold uppercase tracking-wide">
                    <i class="fas fa-calendar-alt text-emerald-600 mr-1"></i> Sampai Tanggal
                </label>
                <input type="date" name="end_date" class="form-input" value="{{ $endDate->format('Y-m-d') }}">
            </div>
            <div>
                <label class="form-label text-gray-600 text-xs font-semibold uppercase tracking-wide">
                    <i class="fas fa-building text-emerald-600 mr-1"></i> Cabang
                </label>
                <select name="branch_id" class="form-input">
                    <option value="">Semua Cabang</option>
                    @foreach($branches as $b)
                        <option value="{{ $b->id }}" {{ request('branch_id') == $b->id ? 'selected' : '' }}>{{ $b->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="form-label text-gray-600 text-xs font-semibold uppercase tracking-wide">
                    <i class="fas fa-syringe text-emerald-600 mr-1"></i> Metode
                </label>
                <select name="method_id" class="form-input">
                    <option value="">Semua Metode</option>
                    @foreach($methods as $m)
                        <option value="{{ $m->id }}" {{ request('method_id') == $m->id ? 'selected' : '' }}>{{ $m->name }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white px-5 py-2.5 rounded-lg font-semibold transition-all shadow-sm hover:shadow-md"><i class="fas fa-filter"></i> Tampilkan</button>
            <a href="{{ route('admin.reports.export', request()->query()) }}" class="inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white px-5 py-2.5 rounded-lg font-semibold transition-all shadow-sm hover:shadow-md"><i class="fas fa-file-csv"></i> Export CSV</a>
        </form>
    </div>

    {{-- Summary Cards --}}
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4">
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 text-center">
            <div class="text-2xl font-bold text-gray-800">{{ number_format($summary['total_appointments']) }}</div>
            <div class="text-xs text-gray-500">Total Booking</div>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 text-center">
            <div class="text-2xl font-bold text-emerald-600">Rp {{ number_format($summary['total_dp'], 0, ',', '.') }}</div>
            <div class="text-xs text-gray-500">Total DP</div>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 text-center">
            <div class="text-2xl font-bold text-blue-600">Rp {{ number_format($summary['total_price'], 0, ',', '.') }}</div>
            <div class="text-xs text-gray-500">Total Nilai</div>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 text-center">
            <div class="text-2xl font-bold text-green-600">Rp {{ number_format($summary['total_remaining'], 0, ',', '.') }}</div>
            <div class="text-xs text-gray-500">Revenue Lunas</div>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 text-center">
            <div class="text-2xl font-bold text-green-600">{{ $summary['confirmed'] }}</div>
            <div class="text-xs text-gray-500">Terkonfirmasi</div>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 text-center">
            <div class="text-2xl font-bold text-orange-600">{{ $summary['pending'] }}</div>
            <div class="text-xs text-gray-500">Pending</div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        {{-- Per Cabang --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="px-3 sm:px-6 py-2.5 sm:py-4 border-b border-gray-100 bg-gradient-to-r from-gray-50 to-white">
                <h4 class="font-bold text-xs sm:text-sm text-gray-700 flex items-center gap-2">
                    <i class="fas fa-building text-emerald-600"></i> Revenue per Cabang
                </h4>
            </div>
            <div class="p-5 space-y-3">
                @foreach($perBranch as $item)
                    <div class="flex justify-between items-center py-2 border-b border-gray-50 last:border-0">
                        <span class="text-sm font-medium">{{ $item['name'] }}</span>
                        <div class="text-right">
                            <span class="font-bold text-emerald-600">Rp {{ number_format($item['total_dp'], 0, ',', '.') }}</span>
                            <span class="text-xs text-gray-400 ml-2">({{ $item['count'] }} booking)</span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Per Metode --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="px-3 sm:px-6 py-2.5 sm:py-4 border-b border-gray-100 bg-gradient-to-r from-gray-50 to-white">
                <h4 class="font-bold text-xs sm:text-sm text-gray-700 flex items-center gap-2">
                    <i class="fas fa-syringe text-emerald-600"></i> Revenue per Metode
                </h4>
            </div>
            <div class="p-5 space-y-3">
                @foreach($perMethod as $item)
                    <div class="flex justify-between items-center py-2 border-b border-gray-50 last:border-0">
                        <span class="text-sm font-medium">{{ $item['name'] }}</span>
                        <div class="text-right">
                            <span class="font-bold text-emerald-600">Rp {{ number_format($item['total_dp'], 0, ',', '.') }}</span>
                            <span class="text-xs text-gray-400 ml-2">({{ $item['count'] }} booking)</span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Monthly Chart --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-3 sm:px-6 py-2.5 sm:py-4 border-b border-gray-100 bg-gradient-to-r from-gray-50 to-white">
            <h4 class="font-bold text-xs sm:text-sm text-gray-700 flex items-center gap-2">
                <i class="fas fa-chart-line text-emerald-600"></i> Revenue Bulanan (12 Bulan)
            </h4>
        </div>
        <div class="p-5">
            <div class="flex items-end gap-2 h-40">
                @php $maxCount = max($monthly->pluck('count')->max(), 1); @endphp
                @foreach($monthly as $m)
                    <div class="flex-1 flex flex-col items-center gap-1">
                        <span class="text-xs font-semibold text-emerald-600">Rp {{ number_format($m['total_dp'] / 1000, 0) }}k</span>
                        <div class="w-full bg-emerald-100 rounded-t" style="height: {{ ($m['count'] / $maxCount) * 120 }}px; min-height: 4px;"></div>
                        <span class="text-[10px] text-gray-500">{{ $m['label'] }}</span>
                        <span class="text-[10px] text-gray-400">{{ $m['count'] }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

</div>
@endsection
