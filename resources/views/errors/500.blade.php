@extends('layouts.app')
@section('title', 'Server Error')
@section('content')

<style>
    .error-card {
        transition: all 0.3s ease;
    }
    .error-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 20px 40px rgba(0,0,0,0.1);
    }
    .shake-animation {
        animation: shake 0.5s ease-in-out infinite;
    }
    @keyframes shake {
        0%, 100% { transform: translateX(0); }
        25% { transform: translateX(-5px); }
        75% { transform: translateX(5px); }
    }
    .pulse-animation {
        animation: pulse 2s ease-in-out infinite;
    }
    @keyframes pulse {
        0%, 100% {
            opacity: 0.6;
        }
        50% {
            opacity: 1;
        }
    }
    .spin-slow {
        animation: spin 4s linear infinite;
    }
    @keyframes spin {
        from { transform: rotate(0deg); }
        to { transform: rotate(360deg); }
    }
    .glow-red {
        text-shadow: 0 0 20px rgba(239, 68, 68, 0.3);
    }
</style>

<div class="min-h-screen flex items-center justify-center py-20 px-5 bg-gradient-to-b from-gray-50 to-white">
    <div class="max-w-lg w-full">
        
        {{-- Error Card --}}
        <div class="error-card bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden text-center">
            
            {{-- Decorative Header --}}
            <div class="bg-gradient-to-r from-red-600 to-red-700 px-6 py-10 relative overflow-hidden">
                <div class="absolute inset-0 opacity-10">
                    <i class="fas fa-exclamation-triangle text-8xl absolute -right-10 -top-10"></i>
                    <i class="fas fa-microchip text-6xl absolute -left-10 -bottom-10"></i>
                    <i class="fas fa-bug text-4xl absolute top-20 right-20"></i>
                </div>
                <div class="relative">
                    <div class="shake-animation">
                        <div class="w-24 h-24 rounded-full bg-white/20 flex items-center justify-center mx-auto backdrop-blur-sm">
                            <i class="fas fa-server text-5xl text-white"></i>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Content --}}
            <div class="p-8">
                {{-- Error Number --}}
                <div class="mb-4">
                    <div class="inline-flex items-baseline gap-1">
                        <span class="text-7xl font-bold text-red-600 glow-red">5</span>
                        <div class="w-16 h-16 rounded-full bg-red-100 flex items-center justify-center mx-1 pulse-animation">
                            <i class="fas fa-cogs text-3xl text-red-600 spin-slow"></i>
                        </div>
                        <span class="text-7xl font-bold text-red-600 glow-red">0</span>
                        <span class="text-7xl font-bold text-red-600 glow-red">0</span>
                    </div>
                </div>

                {{-- Title --}}
                <h2 class="text-2xl font-bold text-gray-800 mb-3">
                    <i class="fas fa-exclamation-triangle text-red-600 mr-2"></i>
                    Terjadi Kesalahan Server
                </h2>

                {{-- Description --}}
                <p class="text-gray-500 mb-8 leading-relaxed">
                    <i class="fas fa-tools text-gray-400 mr-1"></i> 
                    Kami sedang memperbaiki masalah ini. Silakan coba lagi nanti.
                </p>

                {{-- Suggestions --}}
                <div class="bg-gray-50 rounded-xl p-4 mb-8 text-left">
                    <p class="text-sm font-semibold text-gray-700 mb-3 flex items-center gap-2">
                        <i class="fas fa-lightbulb text-red-600"></i>
                        Yang bisa Anda lakukan:
                    </p>
                    <ul class="space-y-2 text-sm">
                        <li class="flex items-center gap-2 text-gray-600">
                            <i class="fas fa-sync-alt text-red-500 text-xs"></i>
                            Refresh halaman dan coba lagi
                        </li>
                        <li class="flex items-center gap-2 text-gray-600">
                            <i class="fas fa-clock text-red-500 text-xs"></i>
                            Tunggu beberapa saat dan coba kembali
                        </li>
                        <li class="flex items-center gap-2 text-gray-600">
                            <i class="fas fa-home text-red-500 text-xs"></i>
                            Kembali ke halaman utama
                        </li>
                    </ul>
                </div>

                {{-- Technical Info (Optional - only visible to admins) --}}
                @auth
                    @if(auth()->user()->isAdmin())
                    <div class="bg-red-50 border border-red-200 rounded-xl p-4 mb-8 text-left">
                        <p class="text-xs font-semibold text-red-700 mb-2 flex items-center gap-2">
                            <i class="fas fa-code"></i>
                            Informasi Teknis (Admin Only)
                        </p>
                        <p class="text-xs text-red-600 font-mono">
                            <i class="fas fa-clock"></i> Waktu: {{ now()->format('d/m/Y H:i:s') }}
                        </p>
                        <p class="text-xs text-red-600 font-mono mt-1">
                            <i class="fas fa-link"></i> URL: {{ request()->url() }}
                        </p>
                    </div>
                    @endif
                @endauth

                {{-- Action Buttons --}}
                <div class="flex flex-col sm:flex-row gap-3 justify-center">
                    <a href="{{ route('landing') }}" class="inline-flex items-center justify-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white px-6 py-3 rounded-xl font-semibold transition-all shadow-md hover:shadow-lg">
                        <i class="fas fa-home"></i> Kembali ke Beranda
                    </a>
                    <button onclick="location.reload()" class="inline-flex items-center justify-center gap-2 bg-gray-100 hover:bg-gray-200 text-gray-700 px-6 py-3 rounded-xl font-semibold transition-all">
                        <i class="fas fa-sync-alt"></i> Refresh Halaman
                    </button>
                </div>

                {{-- Help Text --}}
                <div class="mt-6 pt-4 border-t border-gray-100">
                    <p class="text-xs text-gray-400 flex items-center justify-center gap-1">
                        <i class="fas fa-headset"></i> Masih bermasalah? 
                        <a href="https://wa.me/628001234567" target="_blank" rel="noopener noreferrer" class="text-red-600 hover:underline">
                            Hubungi Dukungan Teknis
                        </a>
                    </p>
                </div>
            </div>
        </div>

        {{-- Additional Links --}}
        <div class="text-center mt-6">
            <div class="flex justify-center gap-4 text-xs">
                <a href="{{ route('landing') }}#keunggulan" class="text-gray-400 hover:text-red-600 transition-colors">
                    <i class="fas fa-star"></i> Keunggulan
                </a>
                <span class="text-gray-300">|</span>
                <a href="{{ route('landing') }}#metode" class="text-gray-400 hover:text-red-600 transition-colors">
                    <i class="fas fa-microscope"></i> Metode Sunat
                </a>
                <span class="text-gray-300">|</span>
                <a href="{{ route('landing') }}#lokasi" class="text-gray-400 hover:text-red-600 transition-colors">
                    <i class="fas fa-map-marker-alt"></i> Lokasi
                </a>
            </div>
        </div>
    </div>
</div>

@endsection