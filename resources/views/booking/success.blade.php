@extends('layouts.app')
@section('title', 'Booking Berhasil – CircumCare')
@section('content')

    <style>
        .success-card {
            transition: all 0.3s ease;
        }

        .success-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
        }

        .booking-code {
            background: linear-gradient(135deg, var(--color-emerald-pale) 0%, #d1fae5 100%);
        }

        .check-animation {
            animation: checkmark 0.5s ease-in-out forwards;
        }

        @keyframes checkmark {
            0% {
                transform: scale(0);
                opacity: 0;
            }

            50% {
                transform: scale(1.2);
            }

            100% {
                transform: scale(1);
                opacity: 1;
            }
        }

        .info-row {
            transition: all 0.2s ease;
        }

        .info-row:hover {
            background-color: #f9fafb;
            transform: translateX(4px);
        }
    </style>

    <div class="min-h-screen flex items-center justify-center py-20 px-5 bg-gradient-to-b from-gray-50 to-white">
        <div class="max-w-md w-full">
            <div class="success-card bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden">

                {{-- Header Gradient --}}
                <div class="bg-gradient-to-r from-emerald-600 to-emerald-700 px-6 py-8 text-center">
                    <div
                        class="w-20 h-20 rounded-full bg-white/20 flex items-center justify-center mx-auto mb-4 backdrop-blur-sm check-animation">
                        <i class="fas fa-check-circle text-4xl text-white"></i>
                    </div>
                    <h2 class="text-2xl font-bold text-white mb-1">Booking Berhasil!</h2>
                    <p class="text-sm text-white/80">Konfirmasi telah dikirimkan ke WhatsApp Anda</p>
                </div>

                <div class="p-6">
                    {{-- Booking Code --}}
                    <div class="booking-code rounded-xl px-6 py-4 text-center mb-6">
                        <p class="text-xs text-emerald-600 font-semibold mb-1 flex items-center justify-center gap-1">
                            <i class="fas fa-qrcode"></i> Nomor Booking
                        </p>
                        <p class="font-mono text-2xl font-bold text-emerald-700 tracking-wider">
                            {{ $appointment->booking_code }}</p>
                    </div>

                    {{-- Appointment Details --}}
                    <div class="space-y-2 text-sm mb-6">
                        <div
                            class="info-row flex justify-between items-center py-2 border-b border-gray-100 px-2 rounded-lg">
                            <span class="text-gray-500"><i class="fas fa-child fa-fw"></i> Nama Anak</span>
                            <span class="font-semibold text-gray-800">{{ $appointment->patient->patient_name }}</span>
                        </div>
                        <div
                            class="info-row flex justify-between items-center py-2 border-b border-gray-100 px-2 rounded-lg">
                            <span class="text-gray-500"><i class="fas fa-user-md fa-fw"></i> Dokter</span>
                            <span class="font-semibold text-gray-800">{{ $appointment->doctor->name }}</span>
                        </div>
                        <div
                            class="info-row flex justify-between items-center py-2 border-b border-gray-100 px-2 rounded-lg">
                            <span class="text-gray-500"><i class="far fa-calendar-alt fa-fw"></i> Tanggal</span>
                            <span
                                class="font-semibold text-gray-800">{{ $appointment->appointment_date->translatedFormat('d F Y') }}</span>
                        </div>
                        <div
                            class="info-row flex justify-between items-center py-2 border-b border-gray-100 px-2 rounded-lg">
                            <span class="text-gray-500"><i class="far fa-clock fa-fw"></i> Jam</span>
                            <span class="font-semibold text-gray-800">{{ substr($appointment->appointment_time, 0, 5) }}
                                WIB</span>
                        </div>
                        <div class="info-row flex justify-between items-center py-2 px-2 rounded-lg bg-emerald-50">
                            <span class="text-gray-700"><i class="fas fa-sort-numeric-down fa-fw"></i> No. Antrian</span>
                            <span class="font-bold text-xl text-emerald-600">#{{ $appointment->queue_number }}</span>
                        </div>
                    </div>

                    {{-- WhatsApp Notification Card --}}
                    <div class="bg-green-50 border border-green-200 rounded-xl p-4 flex items-start gap-3 mb-6">
                        <div class="w-10 h-10 rounded-full bg-green-100 flex items-center justify-center flex-shrink-0">
                            <i class="fab fa-whatsapp text-green-600 text-xl"></i>
                        </div>
                        <div class="text-xs text-green-800 flex-1">
                            <strong class="flex items-center gap-1">
                                <i class="fas fa-check-circle"></i> Notifikasi WhatsApp telah dikirim!
                            </strong>
                            <p class="mt-1">Kami akan mengirim reminder H-1 sebelum jadwal tindakan Anda.</p>
                        </div>
                    </div>

                    {{-- Action Buttons --}}
                    <div class="flex gap-3 flex-wrap justify-center">
                        <a href="{{ route('landing') }}"
                            class="inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white px-6 py-3 rounded-xl font-semibold transition-all shadow-md hover:shadow-lg">
                            <i class="fas fa-home"></i> Beranda
                        </a>
                        <a href="{{ route('booking.index') }}"
                            class="inline-flex items-center gap-2 bg-gray-100 hover:bg-gray-200 text-gray-700 px-6 py-3 rounded-xl font-semibold transition-all">
                            <i class="fas fa-calendar-plus"></i> Booking Lagi
                        </a>
                    </div>

                    {{-- Back to Home Link --}}
                    <div class="text-center mt-6">
                        <a href="{{ route('user.dashboard') }}"
                            class="inline-flex items-center gap-2 text-sm text-gray-500 hover:text-emerald-600 transition-colors">
                            Lihat di Dashboard
                        </a>
                    </div>
                    {{-- Additional Info --}}
                    <div class="mt-6 pt-4 border-t border-gray-100 text-center">
                        <p class="text-xs text-gray-400 flex items-center justify-center gap-1">
                            Simpan nomor booking ini untuk keperluan check-in
                        </p>
                    </div>
                </div>
            </div>

        </div>
    </div>

@endsection
