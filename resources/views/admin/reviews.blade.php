@extends('layouts.admin')
@section('title', 'Ulasan Pasien')
@section('page_title', 'Manajemen Ulasan Pasien')

@section('content')
<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="px-3 sm:px-6 py-2.5 sm:py-4 border-b border-gray-100 bg-gradient-to-r from-gray-50 to-white">
        <h4 class="font-bold text-xs sm:text-sm text-gray-700 flex items-center gap-2">
            <i class="fas fa-star text-emerald-600 mr-1 sm:mr-2"></i>
            <span>Ulasan Pasien</span>
        </h4>
    </div>
    <div class="p-6">
        @forelse ($reviews as $review)
            <div class="flex gap-4 p-4 {{ !$loop->last ? 'border-b border-gray-100' : '' }}">
                <div class="w-10 h-10 rounded-full bg-emerald-100 flex items-center justify-center text-emerald-600 font-bold flex-shrink-0">
                    {{ strtoupper(substr($review->user->name ?? 'A', 0, 1)) }}
                </div>
                <div class="flex-1 min-w-0">
                    <div class="flex items-center justify-between gap-2 mb-1">
                        <h4 class="font-semibold text-gray-800 text-sm truncate">{{ $review->user->name ?? 'Anonymous' }}</h4>
                        <div class="flex items-center gap-1 text-yellow-500 text-sm">
                            @for($i = 1; $i <= 5; $i++)
                                <i class="fas fa-star {{ $i <= $review->rating ? '' : 'text-gray-300' }}"></i>
                            @endfor
                        </div>
                    </div>
                    <p class="text-xs text-gray-400 mb-1">
                        Booking: {{ $review->appointment->booking_code ?? '-' }}
                        &middot; {{ $review->appointment->patient->patient_name ?? '-' }}
                        &middot; {{ $review->created_at->diffForHumans() }}
                    </p>
                    @if($review->comment)
                        <p class="text-sm text-gray-600 italic">"{{ $review->comment }}"</p>
                    @endif
                    <div class="flex items-center gap-2 mt-2">
                        @if(!$review->is_approved)
                            <form action="{{ route('admin.reviews.approve', $review) }}" method="POST">
                                @csrf @method('PATCH')
                                <button type="submit" class="text-xs font-semibold text-emerald-600 bg-emerald-50 hover:bg-emerald-100 rounded px-2 py-1 transition-colors">
                                    <i class="fas fa-check"></i> Setujui
                                </button>
                            </form>
                        @else
                            <span class="text-xs text-emerald-600"><i class="fas fa-check-circle"></i> Disetujui</span>
                        @endif
                        <form action="{{ route('admin.reviews.destroy', $review) }}" method="POST" onsubmit="return confirm('Hapus ulasan ini?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-xs font-semibold text-red-500 bg-red-50 hover:bg-red-100 rounded px-2 py-1 transition-colors">
                                <i class="fas fa-trash"></i> Hapus
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="text-center py-12 text-gray-400">
                <i class="fas fa-star text-4xl mb-3"></i>
                <p>Belum ada ulasan dari pasien.</p>
            </div>
        @endforelse
    </div>
</div>
@endsection
