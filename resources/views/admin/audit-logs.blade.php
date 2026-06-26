@extends('layouts.admin')
@section('title', 'Audit Log')
@section('page_title', 'Log Aktivitas')

@section('content')
<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="px-3 sm:px-6 py-2.5 sm:py-4 border-b border-gray-100 bg-gradient-to-r from-gray-50 to-white">
        <h4 class="font-bold text-xs sm:text-sm text-gray-700 flex items-center gap-2">
            <i class="fas fa-history text-emerald-600 mr-1 sm:mr-2"></i>
            <span>Log Aktivitas</span>
        </h4>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-[10px] sm:text-xs text-gray-500 uppercase tracking-wider border-b border-gray-100">
                <tr>
                    <th class="px-4 py-3 text-left">Waktu</th>
                    <th class="px-4 py-3 text-left">User</th>
                    <th class="px-4 py-3 text-left">Aksi</th>
                    <th class="px-4 py-3 text-left">Model</th>
                    <th class="px-4 py-3 text-left">ID</th>
                    <th class="px-4 py-3 text-left">Detail</th>
                    <th class="px-4 py-3 text-left">IP</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($logs as $log)
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3 text-xs whitespace-nowrap">{{ $log->created_at->format('d/m/Y H:i') }}</td>
                    <td class="px-4 py-3">{{ $log->user?->name ?? 'System' }}</td>
                    <td class="px-4 py-3">
                        <span class="badge {{ match($log->action) {
                            'update_status' => 'bg-blue-100 text-blue-700',
                            'reschedule' => 'bg-yellow-100 text-yellow-700',
                            default => 'bg-gray-100 text-gray-700',
                        } }}">{{ $log->action }}</span>
                    </td>
                    <td class="px-4 py-3 text-xs">{{ class_basename($log->model_type) }}</td>
                    <td class="px-4 py-3 text-xs">{{ $log->model_id }}</td>
                    <td class="px-4 py-3 text-xs max-w-xs truncate">
                        @if($log->new_values && $log->action === 'update_status')
                            <span>Status: {{ $log->old_values['status'] ?? '?' }} → {{ $log->new_values['status'] ?? '?' }}</span>
                        @elseif($log->new_values && $log->action === 'reschedule')
                            <span>{{ $log->old_values['appointment_date'] ?? '?' }} → {{ $log->new_values['appointment_date'] ?? '?' }}</span>
                        @else
                            <span class="text-gray-400">—</span>
                        @endif
                    </td>
                    <td class="px-4 py-3 text-xs text-gray-400">{{ $log->ip_address ?? '—' }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-3 sm:px-6 py-8 sm:py-12 text-center text-gray-400">Belum ada aktivitas yang tercatat.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($logs->hasPages())
    <div class="pagination-wrapper">
        {{ $logs->links() }}
    </div>
    @endif
</div>
@endsection
