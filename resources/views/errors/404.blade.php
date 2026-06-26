@extends('layouts.app')
@section('title', 'Halaman Tidak Ditemukan')
@section('content')

<style>
    .error-card {
        transition: all 0.3s ease;
    }
    .error-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 20px 40px rgba(0,0,0,0.1);
    }
    .float-animation {
        animation: float 3s ease-in-out infinite;
    }
    @keyframes float {
        0%, 100% {
            transform: translateY(0px);
        }
        50% {
            transform: translateY(-15px);
        }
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
    .glow-text {
        text-shadow: 0 0 20px rgba(13, 122, 95, 0.3);
    }
</style>

<div class="min-h-screen flex items-center justify-center py-20 px-5 bg-gradient-to-b from-gray-50 to-white">
    <div class="max-w-lg w-full">
        
        {{-- Error Card --}}
        <div class="error-card bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden text-center">
            
            {{-- Decorative Header --}}
            <div class="bg-gradient-to-r from-emerald-600 to-emerald-700 px-6 py-10 relative overflow-hidden">
                <div class="absolute inset-0 opacity-10">
                    <i class="fas fa-question-circle text-8xl absolute -right-10 -top-10"></i>
                    <i class="fas fa-search text-6xl absolute -left-10 -bottom-10"></i>
                </div>
                <div class="relative">
                    <div class="float-animation">
                        <div class="w-24 h-24 rounded-full bg-white/20 flex items-center justify-center mx-auto backdrop-blur-sm">
                            <i class="fas fa-map-signs text-5xl text-white"></i>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Content --}}
            <div class="p-8">
                {{-- Error Number --}}
                <div class="mb-4">
                    <div class="inline-flex items-baseline gap-1">
                        <span class="text-7xl font-bold text-emerald-600 glow-text">4</span>
                        <div class="w-16 h-16 rounded-full bg-emerald-100 flex items-center justify-center mx-1 pulse-animation">
                            <i class="fas fa-compass text-3xl text-emerald-600"></i>
                        </div>
                        <span class="text-7xl font-bold text-emerald-600 glow-text">4</span>
                    </div>
                </div>

                {{-- Title --}}
                <h2 class="text-2xl font-bold text-gray-800 mb-3">
                    <i class="fas fa-exclamation-triangle text-emerald-600 mr-2"></i>
                    Halaman Tidak Ditemukan
                </h2>

                {{-- Description --}}
                <p class="text-gray-500 mb-8 leading-relaxed">
                    <i class="fas fa-search text-gray-400 mr-1"></i> 
                    Halaman yang kamu cari tidak ada atau sudah dipindahkan.
                </p>

                {{-- Suggestions --}}
                <div class="bg-gray-50 rounded-xl p-4 mb-8 text-left">
                    <p class="text-sm font-semibold text-gray-700 mb-3 flex items-center gap-2">
                        <i class="fas fa-lightbulb text-emerald-600"></i>
                        Mungkin Anda bisa mencoba:
                    </p>
                    <ul class="space-y-2 text-sm">
                        <li class="flex items-center gap-2 text-gray-600">
                            <i class="fas fa-check-circle text-emerald-500 text-xs"></i>
                            Memeriksa kembali URL yang Anda masukkan
                        </li>
                        <li class="flex items-center gap-2 text-gray-600">
                            <i class="fas fa-check-circle text-emerald-500 text-xs"></i>
                            Menggunakan menu navigasi di atas
                        </li>
                        <li class="flex items-center gap-2 text-gray-600">
                            <i class="fas fa-check-circle text-emerald-500 text-xs"></i>
                            Kembali ke halaman utama
                        </li>
                    </ul>
                </div>

                {{-- Action Buttons --}}
                <div class="flex flex-col sm:flex-row gap-3 justify-center">
                    <a href="{{ route('landing') }}" class="inline-flex items-center justify-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white px-6 py-3 rounded-xl font-semibold transition-all shadow-md hover:shadow-lg">
                        <i class="fas fa-home"></i> Kembali ke Beranda
                    </a>
                    <a href="{{ route('booking.index') }}" class="inline-flex items-center justify-center gap-2 bg-gray-100 hover:bg-gray-200 text-gray-700 px-6 py-3 rounded-xl font-semibold transition-all">
                        <i class="fas fa-calendar-alt"></i> Booking Sekarang
                    </a>
                </div>

                {{-- Help Text --}}
                <div class="mt-6 pt-4 border-t border-gray-100">
                    <p class="text-xs text-gray-400 flex items-center justify-center gap-1">
                        <i class="fas fa-headset"></i> Butuh bantuan? 
                        <a href="https://wa.me/628001234567" target="_blank" rel="noopener noreferrer" class="text-emerald-600 hover:underline">
                            Hubungi Kami
                        </a>
                    </p>
                </div>
            </div>
        </div>

        {{-- Additional Links --}}
        <div class="text-center mt-6">
            <div class="flex justify-center gap-4 text-xs">
                <a href="{{ route('landing') }}#metode" class="text-gray-400 hover:text-emerald-600 transition-colors">
                    <i class="fas fa-microscope"></i> Metode Sunat
                </a>
                <span class="text-gray-300">|</span>
                <a href="{{ route('landing') }}#testimoni" class="text-gray-400 hover:text-emerald-600 transition-colors">
                    <i class="fas fa-star"></i> Testimoni
                </a>
                <span class="text-gray-300">|</span>
                <a href="{{ route('landing') }}#faq" class="text-gray-400 hover:text-emerald-600 transition-colors">
                    <i class="fas fa-question-circle"></i> FAQ
                </a>
            </div>
        </div>
    </div>
</div>

@endsection