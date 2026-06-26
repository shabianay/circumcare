@extends('layouts.app')
@section('title', 'Pembayaran – CircumCare')

@section('content')
<style>
    .payment-card {
        transition: all 0.3s ease;
    }
    .payment-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 28px rgba(0,0,0,0.1);
    }
    .status-icon {
        transition: all 0.3s ease;
    }
    .info-row {
        transition: background-color 0.2s ease;
    }
    .info-row:hover {
        background-color: #f9fafb;
    }
    @keyframes pulse {
        0%, 100% { opacity: 1; }
        50% { opacity: 0.6; }
    }
    .pulse-animation {
        animation: pulse 1.5s ease-in-out infinite;
    }
    .toast {
        pointer-events: auto;
        transition: all 0.4s cubic-bezier(.4,0,.2,1);
        opacity: 0;
        transform: translateY(-20px) scale(0.95);
        max-width: 420px;
        width: 100%;
    }
    .toast.show {
        opacity: 1;
        transform: translateY(0) scale(1);
    }
</style>

{{-- Custom Toast Notification --}}
<div id="toast-container" class="fixed top-24 left-1/2 -translate-x-1/2 z-[9999] flex flex-col items-center gap-2 pointer-events-none" style="display:none;"></div>

<div class="min-h-screen flex items-center justify-center py-20 px-5 bg-gradient-to-b from-gray-50 to-white">
    <div class="w-full max-w-md">

        {{-- Jika sudah confirmed --}}
        @if ($appointment->status === 'confirmed')
            <div class="payment-card bg-white rounded-2xl shadow-xl p-8 text-center border border-gray-100">
                <div class="w-20 h-20 rounded-full bg-green-100 flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-check-circle text-4xl text-green-600"></i>
                </div>
                <h2 class="text-2xl font-bold text-green-600 mb-2">Pembayaran Berhasil!</h2>
                <p class="text-sm text-gray-500 mb-6">Booking Anda sudah terkonfirmasi.</p>
                <a href="{{ route('booking.success', $appointment->booking_code) }}"
                   class="inline-flex items-center justify-center gap-2 w-full bg-emerald-600 hover:bg-emerald-700 text-white px-6 py-3 rounded-xl font-semibold transition-all shadow-md hover:shadow-lg">
                    <i class="fas fa-eye"></i> Lihat Detail Booking <i class="fas fa-arrow-right"></i>
                </a>
            </div>
        @else
            {{-- Info Booking --}}
            <div class="payment-card bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden">
                <div class="bg-gradient-to-r from-emerald-600 to-emerald-700 px-6 py-8 text-center">
                    <div id="status-icon"
                         class="status-icon w-20 h-20 rounded-full bg-white/20 flex items-center justify-center mx-auto mb-3 backdrop-blur-sm">
                        <i class="fas fa-credit-card text-3xl text-white"></i>
                    </div>
                    <h2 id="status-title" class="text-2xl font-bold text-white mb-1">Selesaikan Pembayaran</h2>
                    <p id="status-desc" class="text-sm text-white/80">
                        Booking belum terkonfirmasi sebelum DP dibayar
                    </p>
                </div>

                <div class="p-6">
                    {{-- Loading checking status --}}
                    <div id="checking-status" class="text-center py-8">
                        <div class="inline-flex flex-col items-center gap-3">
                            <i class="fas fa-spinner fa-pulse text-3xl text-emerald-600"></i>
                            <p class="text-sm text-gray-500">Memeriksa status pembayaran...</p>
                        </div>
                    </div>

                    <div id="payment-details" class="space-y-3 text-sm hidden">
                        <div class="info-row flex justify-between items-center py-2 border-b border-gray-100">
                            <span class="text-gray-500"><i class="fas fa-qrcode fa-fw"></i> No. Booking</span>
                            <span class="font-mono font-bold text-gray-800">{{ $appointment->booking_code }}</span>
                        </div>
                        <div class="info-row flex justify-between items-center py-2 border-b border-gray-100">
                            <span class="text-gray-500"><i class="fas fa-chart-line fa-fw"></i> Status</span>
                            <span id="status-badge"
                                  class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-semibold bg-yellow-100 text-yellow-700">
                                <i class="fas fa-hourglass-half"></i> {{ strtoupper($appointment->status) }}
                            </span>
                        </div>
                        <div class="info-row flex justify-between items-center py-2 border-b border-gray-100">
                            <span class="text-gray-500"><i class="fas fa-child fa-fw"></i> Nama Anak</span>
                            <span class="font-semibold text-gray-800">{{ $appointment->patient->patient_name }}</span>
                        </div>
                        <div class="info-row flex justify-between items-center py-2 border-b border-gray-100">
                            <span class="text-gray-500"><i class="fas fa-user-md fa-fw"></i> Dokter</span>
                            <span class="font-semibold text-gray-800">{{ $appointment->doctor->name }}</span>
                        </div>
                        <div class="info-row flex justify-between items-center py-2 border-b border-gray-100">
                            <span class="text-gray-500"><i class="far fa-calendar-alt fa-fw"></i> Tanggal</span>
                            <span class="font-semibold text-gray-800">
                                {{ \Carbon\Carbon::parse($appointment->appointment_date)->translatedFormat('d F Y') }},
                                {{ substr($appointment->appointment_time, 0, 5) }} WIB
                            </span>
                        </div>
                        <div class="info-row flex justify-between items-center py-2 border-b border-gray-100">
                            <span class="text-gray-500"><i class="fas fa-syringe fa-fw"></i> Metode Sunat</span>
                            <span class="font-semibold text-gray-800">{{ $appointment->method_label }}</span>
                        </div>
                        <div class="info-row flex justify-between items-center py-2 border-b border-gray-100">
                            <span class="text-gray-500"><i class="fas fa-tag fa-fw"></i> Total Biaya</span>
                            <span class="font-semibold text-gray-800">
                                Rp {{ number_format($appointment->total_price, 0, ',', '.') }}
                            </span>
                        </div>
                        <div class="info-row flex justify-between items-center py-3 bg-emerald-50 rounded-lg -mx-1 px-3">
                            <span class="font-bold text-gray-700"><i class="fas fa-money-bill-wave fa-fw"></i> DP yang Dibayar (30%)</span>
                            <span class="font-bold text-xl text-emerald-600">
                                Rp {{ number_format($appointment->dp_amount, 0, ',', '.') }}
                            </span>
                        </div>
                    </div>

                    @if (session('error'))
                        <div class="mt-4 bg-red-50 border border-red-200 text-red-700 rounded-xl px-4 py-3 text-sm flex items-center gap-2">
                            <i class="fas fa-exclamation-triangle"></i> {{ session('error') }}
                        </div>
                    @endif

                    @if (session('warning'))
                        <div class="mt-4 bg-yellow-50 border border-yellow-200 text-yellow-800 rounded-xl px-4 py-3 text-sm flex items-center gap-2">
                            <i class="fas fa-exclamation-circle"></i> {{ session('warning') }}
                        </div>
                    @endif

                    {{-- Tombol Bayar --}}
                    <div id="payment-actions" class="mt-6 hidden">
                        @if ($snapToken)
                            <button id="pay-button" class="w-full bg-gradient-to-r from-emerald-600 to-emerald-700 hover:from-emerald-700 hover:to-emerald-800 text-white px-6 py-4 rounded-xl font-semibold transition-all shadow-md hover:shadow-lg flex items-center justify-center gap-2 text-base">
                                <i class="fas fa-lock"></i> Bayar Sekarang — Rp {{ number_format($appointment->dp_amount, 0, ',', '.') }}
                            </button>
                            <p class="text-xs text-center text-gray-400 mt-3 flex items-center justify-center gap-1">
                                <i class="fas fa-shield-alt"></i> Aman & terenkripsi oleh Midtrans
                            </p>

                            {{-- Tombol Refresh Status --}}
                            <button id="refresh-status" class="w-full mt-3 bg-gray-100 hover:bg-gray-200 text-gray-700 px-6 py-3 rounded-xl font-semibold transition-all flex items-center justify-center gap-2 hidden">
                                <i class="fas fa-sync-alt"></i> Periksa Status Pembayaran
                            </button>
                        @else
                            <div class="bg-yellow-50 border border-yellow-200 text-yellow-800 rounded-xl px-4 py-4 text-sm text-center">
                                <i class="fas fa-exclamation-triangle text-xl mb-2 block"></i>
                                Gateway pembayaran tidak tersedia.<br>
                                Silakan hubungi admin: 0800-1234-5678
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        @endif

        <div class="text-center mt-6">
            <a href="{{ route('landing') }}" class="inline-flex items-center gap-2 text-sm text-gray-500 hover:text-emerald-600 transition-colors">
                <i class="fas fa-arrow-left"></i> Kembali ke Beranda
            </a>
        </div>
    </div>
</div>

@push('scripts')
    @if ($appointment->status !== 'confirmed')
        @if ($snapToken)
            <script src="{{ $snapUrl }}" data-client-key="{{ $clientKey }}"></script>
        @endif
        <script>
            let paymentCompleted = false;
            let pollingInterval = null;

            const checkingEl = document.getElementById('checking-status');
            const detailsEl = document.getElementById('payment-details');
            const actionsEl = document.getElementById('payment-actions');
            const statusBadge = document.getElementById('status-badge');
            const statusIcon = document.getElementById('status-icon');
            const statusTitle = document.getElementById('status-title');
            const statusDesc = document.getElementById('status-desc');

            // ── Show custom toast ──
            function showToast(message, type = 'warning') {
                const container = document.getElementById('toast-container');
                if (!container) return;
                container.style.display = 'flex';

                const colors = {
                    success: { bg: 'bg-emerald-600', icon: 'fa-check-circle' },
                    warning: { bg: 'bg-amber-500', icon: 'fa-exclamation-triangle' },
                    error: { bg: 'bg-red-500', icon: 'fa-exclamation-circle' },
                    info: { bg: 'bg-blue-500', icon: 'fa-info-circle' }
                };
                const c = colors[type] || colors.warning;

                const toast = document.createElement('div');
                toast.className = 'toast rounded-xl shadow-2xl text-white ' + c.bg;
                toast.innerHTML =
                    '<div class="flex items-center gap-3 px-5 py-4">' +
                        '<i class="fas ' + c.icon + ' text-xl"></i>' +
                        '<p class="text-sm font-medium flex-1">' + message + '</p>' +
                        '<button onclick="this.closest(\'.toast\').remove()" class="text-white/70 hover:text-white">' +
                            '<i class="fas fa-times"></i>' +
                        '</button>' +
                    '</div>';

                container.appendChild(toast);

                requestAnimationFrame(() => {
                    toast.classList.add('show');
                });

                setTimeout(() => {
                    toast.classList.remove('show');
                    setTimeout(() => {
                        toast.remove();
                        if (container.children.length === 0) {
                            container.style.display = 'none';
                        }
                    }, 400);
                }, 4000);
            }

            // ── Cek status ke server (verifikasi langsung ke Midtrans) ──
            async function checkPaymentStatus(showLoading = false) {
                try {
                    if (showLoading) checkingEl.classList.remove('hidden');

                    const response = await fetch('{{ route('booking.check-status', $appointment->booking_code) }}', {
                        headers: {
                            'Accept': 'application/json'
                        }
                    });
                    const data = await response.json();

                    if (data.status === 'confirmed') {
                        paymentCompleted = true;
                        window.location.href = '{{ route('booking.success', $appointment->booking_code) }}';
                        return true;
                    }

                    if (data.payment_status) {
                        statusBadge.innerHTML = `<i class="fas ${data.payment_status === 'pending' ? 'fa-hourglass-half' : 'fa-times-circle'}"></i> ${data.payment_status.toUpperCase()}`;
                        if (data.payment_status === 'pending') {
                            statusBadge.className = 'inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-semibold bg-yellow-100 text-yellow-700';
                        } else if (data.payment_status === 'failed' || data.payment_status === 'expired') {
                            statusBadge.className = 'inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-semibold bg-red-100 text-red-700';
                        }
                    }

                    return false;
                } catch (error) {
                    console.error('Failed to check status:', error);
                    return false;
                } finally {
                    if (showLoading) {
                        checkingEl.classList.add('hidden');
                        detailsEl.classList.remove('hidden');
                        actionsEl.classList.remove('hidden');
                    }
                }
            }

            // ── Konfirmasi payment dari hasil Snap (fallback) ──
            async function confirmPayment(result) {
                try {
                    const response = await fetch('{{ route('booking.payment.confirm', $appointment->booking_code) }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json',
                        },
                        body: JSON.stringify(result)
                    });

                    const data = await response.json();

                    if (data.success && data.status === 'paid') {
                        paymentCompleted = true;
                        return true;
                    }
                    return false;
                } catch (error) {
                    console.error('Failed to confirm payment:', error);
                    return false;
                }
            }

            // ── Polling tiap 5 detik ──
            function startPolling() {
                if (pollingInterval) clearInterval(pollingInterval);

                pollingInterval = setInterval(async () => {
                    const isConfirmed = await checkPaymentStatus();
                    if (isConfirmed) {
                        clearInterval(pollingInterval);
                    }
                }, 5000);

                setTimeout(() => {
                    if (pollingInterval) {
                        clearInterval(pollingInterval);
                        const refreshBtn = document.getElementById('refresh-status');
                        if (refreshBtn) {
                            refreshBtn.classList.remove('hidden');
                        }
                    }
                }, 120000);
            }

            // ── Saat halaman pertama dimuat: cek status dulu ──
            window.addEventListener('DOMContentLoaded', async () => {
                const fallbackTimer = setTimeout(() => {
                    if (!checkingEl.classList.contains('hidden')) {
                        checkingEl.classList.add('hidden');
                        detailsEl.classList.remove('hidden');
                        actionsEl.classList.remove('hidden');
                        console.warn('Fallback triggered: status check took too long');
                    }
                }, 6000);

                await checkPaymentStatus(true);
                clearTimeout(fallbackTimer);
            });

            // ── Pay button handler ──
            const payButton = document.getElementById('pay-button');
            if (payButton) {
                payButton.addEventListener('click', function() {
                    if (paymentCompleted) return;

                    window.snap.pay('{{ $snapToken }}', {
                        onSuccess: async function(result) {
                            const confirmed = await confirmPayment(result);

                            if (confirmed) {
                                window.location.href = '{{ route('booking.success', $appointment->booking_code) }}';
                            } else {
                                showToast('Pembayaran berhasil! Menunggu konfirmasi...', 'info');
                                startPolling();
                            }
                        },
                        onPending: async function(result) {
                            await confirmPayment(result);
                            showToast('Pembayaran pending. Silakan selesaikan pembayaran Anda.', 'warning');
                            startPolling();
                        },
                        onError: function(result) {
                            console.error('Payment error:', result);
                            showToast('Pembayaran gagal. Silakan coba lagi.', 'error');
                        },
                        onClose: function() {
                            if (!paymentCompleted) {
                                const refreshBtn = document.getElementById('refresh-status');
                                if (refreshBtn) refreshBtn.classList.remove('hidden');
                                startPolling();
                            }
                        }
                    });
                });
            }

            // ── Manual refresh button ──
            const refreshBtn = document.getElementById('refresh-status');
            if (refreshBtn) {
                refreshBtn.addEventListener('click', async function() {
                    this.innerHTML = '<i class="fas fa-spinner fa-pulse"></i> Memeriksa...';
                    this.disabled = true;

                    const isConfirmed = await checkPaymentStatus();

                    if (!isConfirmed) {
                        this.innerHTML = '<i class="fas fa-sync-alt"></i> Cek Lagi';
                        this.disabled = false;
                        showToast('Pembayaran belum terkonfirmasi. Silakan tunggu beberapa saat atau hubungi admin.', 'error');
                    }
                });
            }
        </script>
    @endif
@endpush
@endsection