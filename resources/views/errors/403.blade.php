@extends('layouts.app')
@section('title', 'Akses Ditolak')
@section('content')

    <style>
        .error-card {
            transition: all 0.3s ease;
        }

        .error-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
        }

        .bounce-animation {
            animation: bounce 1s ease-in-out infinite;
        }

        @keyframes bounce {

            0%,
            100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-15px);
            }
        }

        .pulse-animation {
            animation: pulse 2s ease-in-out infinite;
        }

        @keyframes pulse {

            0%,
            100% {
                opacity: 0.6;
            }

            50% {
                opacity: 1;
            }
        }

        .rotate-animation {
            animation: rotate 3s linear infinite;
        }

        @keyframes rotate {
            from {
                transform: rotate(0deg);
            }

            to {
                transform: rotate(360deg);
            }
        }

        .glow-orange {
            text-shadow: 0 0 20px rgba(249, 115, 22, 0.3);
        }

        .lock-icon {
            animation: pulse 2s ease-in-out infinite;
        }
    </style>

    <div class="min-h-screen flex items-center justify-center py-20 px-5 bg-gradient-to-b from-gray-50 to-white">
        <div class="max-w-lg w-full">

            {{-- Error Card --}}
            <div class="error-card bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden text-center">

                {{-- Decorative Header --}}
                <div class="bg-gradient-to-r from-orange-600 to-orange-700 px-6 py-10 relative overflow-hidden">
                    <div class="absolute inset-0 opacity-10">
                        <i class="fas fa-lock text-8xl absolute -right-10 -top-10"></i>
                        <i class="fas fa-shield-alt text-6xl absolute -left-10 -bottom-10"></i>
                        <i class="fas fa-ban text-4xl absolute top-20 right-20"></i>
                    </div>
                    <div class="relative">
                        <div class="bounce-animation">
                            <div
                                class="w-24 h-24 rounded-full bg-white/20 flex items-center justify-center mx-auto backdrop-blur-sm">
                                <i class="fas fa-fingerprint text-5xl text-white"></i>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Content --}}
                <div class="p-8">
                    {{-- Error Number --}}
                    <div class="mb-4">
                        <div class="inline-flex items-baseline gap-1">
                            <span class="text-7xl font-bold text-orange-600 glow-orange">4</span>
                            <div
                                class="w-16 h-16 rounded-full bg-orange-100 flex items-center justify-center mx-1 pulse-animation">
                                <i class="fas fa-shield-haltered text-3xl text-orange-600 rotate-animation"></i> <span
                                    class="text-7xl font-bold text-orange-600 glow-orange">0</span>

                            </div>
                            <span class="text-7xl font-bold text-orange-600 glow-orange">3</span>
                        </div>
                    </div>

                    {{-- Title --}}
                    <h2 class="text-2xl font-bold text-gray-800 mb-3">
                        <i class="fas fa-ban text-orange-600 mr-2"></i>
                        Akses Ditolak
                    </h2>

                    {{-- Description --}}
                    <p class="text-gray-500 mb-8 leading-relaxed">
                        <i class="fas fa-shield-alt text-gray-400 mr-1"></i>
                        Anda tidak memiliki izin untuk mengakses halaman ini.
                    </p>

                    {{-- Action Buttons --}}
                    <div class="flex flex-col sm:flex-row gap-3 justify-center">
                        <a href="{{ route('landing') }}"
                            class="inline-flex items-center justify-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white px-6 py-3 rounded-xl font-semibold transition-all shadow-md hover:shadow-lg">
                            <i class="fas fa-home"></i> Kembali ke Beranda
                        </a>
                        @auth
                            <a href="{{ route('user.dashboard') }}"
                                class="inline-flex items-center justify-center gap-2 bg-gray-100 hover:bg-gray-200 text-gray-700 px-6 py-3 rounded-xl font-semibold transition-all">
                                <i class="fas fa-tachometer-alt"></i> Dashboard Saya
                            </a>
                        @else
                            <a href="{{ route('user.login') }}"
                                class="inline-flex items-center justify-center gap-2 bg-orange-600 hover:bg-orange-700 text-white px-6 py-3 rounded-xl font-semibold transition-all shadow-md hover:shadow-lg">
                                <i class="fas fa-sign-in-alt"></i> Login Sekarang
                            </a>
                        @endauth
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
