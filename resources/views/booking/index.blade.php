@extends('layouts.app')

@section('title', 'Booking Appointment – CircumCare')

@section('content')
    <style>
        .step-circle {
            transition: all 0.3s ease;
        }

        .doctor-card {
            transition: all 0.3s ease;
        }

        .doctor-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
        }

        .time-slot {
            transition: all 0.2s ease;
        }

        .time-slot:hover:not(.disabled) {
            transform: scale(1.05);
        }

        .form-card {
            transition: all 0.3s ease;
        }

        .form-card:hover {
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.08);
        }

        /* Required field styles */
        .required-field {
            position: relative;
        }

        .required-field .form-input.is-invalid {
            border-color: #ef4444;
            background-color: #fef2f2;
        }

        .required-field .form-input.is-valid {
            border-color: #10b981;
            background-color: #f0fdf4;
        }

        .error-message {
            font-size: 0.75rem;
            margin-top: 0.25rem;
            display: flex;
            align-items: center;
            gap: 0.25rem;
        }

        /* Notification styles */
        .notification {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 1000;
            min-width: 300px;
            max-width: 400px;
            animation: slideInRight 0.3s ease-out;
        }

        @keyframes slideInRight {
            from {
                transform: translateX(100%);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }

        .notification-success {
            background: linear-gradient(135deg, #10b981, #059669);
            border-left: 4px solid #047857;
        }

        .notification-error {
            background: linear-gradient(135deg, #ef4444, #dc2626);
            border-left: 4px solid #b91c1c;
        }

        .notification-warning {
            background: linear-gradient(135deg, #f59e0b, #d97706);
            border-left: 4px solid #b45309;
        }

        .notification-info {
            background: linear-gradient(135deg, #3b82f6, #2563eb);
            border-left: 4px solid #1d4ed8;
        }
    </style>

    <div x-data="bookingForm()" class="min-h-screen bg-gradient-to-b from-gray-50 to-white" x-init="init()">

        {{-- Notifications --}}
        <template x-if="notification.show">
            <div class="notification" :class="{
                'notification-success': notification.type === 'success',
                'notification-error': notification.type === 'error',
                'notification-warning': notification.type === 'warning',
                'notification-info': notification.type === 'info'
            }">
                <div class="rounded-lg shadow-lg p-4 text-white">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <i class="text-xl" :class="{
                                'fas fa-check-circle': notification.type === 'success',
                                'fas fa-exclamation-circle': notification.type === 'error',
                                'fas fa-exclamation-triangle': notification.type === 'warning',
                                'fas fa-info-circle': notification.type === 'info'
                            }"></i>
                            <div>
                                <p class="font-semibold" x-text="notification.title"></p>
                                <p class="text-sm opacity-90" x-text="notification.message"></p>
                            </div>
                        </div>
                        <button @click="notification.show = false" class="text-white/80 hover:text-white">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                </div>
            </div>
        </template>

        {{-- Header --}}
        <div class="bg-gradient-to-r from-emerald-700 to-emerald-600 text-white py-12 px-5">
            <div class="max-w-4xl mx-auto">
                <a href="{{ route('landing') }}"
                    class="inline-flex items-center gap-2 text-white/70 hover:text-white text-sm mb-4 transition-colors">
                    <i class="fas fa-arrow-left"></i> Kembali ke Beranda
                </a>
                <h2 class="text-3xl font-bold mb-2">Booking Appointment</h2>
                <p class="text-white/80 text-sm">Lengkapi data di bawah untuk menjadwalkan tindakan sunat.</p>

                {{-- Step bar --}}
                <div class="flex items-center gap-2 mt-8 overflow-x-auto pb-2">
                    @foreach (['Pilih Layanan', 'Data Pasien', 'Konfirmasi'] as $i => $label)
                        <div class="flex items-center gap-2 flex-shrink-0">
                            <div class="step-circle w-8 h-8 rounded-full flex items-center justify-center text-xs font-bold transition-all duration-300"
                                :class="{
                                    'bg-white text-emerald-700': step === {{ $i + 1 }},
                                    'bg-gold text-white': step > {{ $i + 1 }},
                                    'bg-white/20 text-white': step < {{ $i + 1 }}
                                }">
                                <span x-show="step <= {{ $i + 1 }}">{{ $i + 1 }}</span>
                                <span x-show="step > {{ $i + 1 }}"><i class="fas fa-check"></i></span>
                            </div>
                            <span class="text-xs text-white/80 whitespace-nowrap">{{ $label }}</span>
                        </div>
                        @if ($i < 2)
                            <div class="w-8 h-px bg-white/20 flex-shrink-0"></div>
                        @endif
                    @endforeach
                </div>
            </div>
        </div>

        <form action="{{ route('booking.store') }}" method="POST" class="max-w-4xl mx-auto px-5 py-10 space-y-6" @submit.prevent="validateAndSubmit">
            @csrf

            {{-- STEP 1 --}}
            <div x-show="step === 1" x-transition.opacity.duration.300ms>

                {{-- Cabang & Metode --}}
                <div class="form-card bg-white rounded-xl shadow-sm border border-gray-100 p-6 mb-6">
                    <h3 class="font-bold text-xl mb-5 pb-4 border-b border-gray-100 flex items-center gap-3">
                        <span class="w-7 h-7 rounded-full bg-emerald-600 text-white text-xs font-bold flex items-center justify-center">
                            <i class="fas fa-store"></i>
                        </span>
                        Pilih Cabang & Metode
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div class="required-field">
                            <label class="form-label">
                                <i class="fas fa-building text-gray-400 mr-1"></i> Cabang Klinik <span class="text-red-500">*</span>
                            </label>
                            <select name="branch_id" x-model="branchId" @change="validateField('branchId')" class="form-input w-full" :class="{
                                'is-invalid': errors.branchId,
                                'is-valid': touched.branchId && branchId && !errors.branchId
                            }">
                                <option value="">-- Pilih Cabang --</option>
                                @foreach ($branches as $branch)
                                    <option value="{{ $branch->id }}">{{ $branch->name }}</option>
                                @endforeach
                            </select>
                            <div class="error-message text-red-500" x-show="errors.branchId" x-text="errors.branchId"></div>
                        </div>
                        <div class="required-field">
                            <label class="form-label">
                                <i class="fas fa-syringe text-gray-400 mr-1"></i> Metode Sunat <span class="text-red-500">*</span>
                            </label>
                            <select name="method" x-model="method" @change="validateField('method')" class="form-input w-full" :class="{
                                'is-invalid': errors.method,
                                'is-valid': touched.method && method && !errors.method
                            }">
                                <option value="">-- Pilih Metode --</option>
                                @foreach ($methods as $m)
                                    <option value="{{ $m->id }}" data-price="{{ $m->price }}" data-label="{{ $m->name }}">
                                        {!! $m->icon !!} {{ $m->name }} — {{ $m->formatted_price }}
                                    </option>
                                @endforeach
                            </select>
                            <div class="error-message text-red-500" x-show="errors.method" x-text="errors.method"></div>
                        </div>
                    </div>
                </div>

                {{-- Pilih Dokter --}}
                <div class="form-card bg-white rounded-xl shadow-sm border border-gray-100 p-6 mb-6">
                    <h3 class="font-bold text-xl mb-5 pb-4 border-b border-gray-100 flex items-center gap-3">
                        <span class="w-7 h-7 rounded-full bg-emerald-600 text-white text-xs font-bold flex items-center justify-center">
                            <i class="fas fa-user-md"></i>
                        </span>
                        Pilih Dokter <span class="text-red-500 text-sm ml-2">*</span>
                    </h3>

                    <div x-show="!branchId" class="text-sm text-gray-400 text-center py-6 bg-gray-50 rounded-lg">
                        <i class="fas fa-info-circle mr-1"></i> Pilih cabang terlebih dahulu untuk melihat daftar dokter.
                    </div>
                    <div x-show="branchId && doctors.length === 0 && !loadingDoctors" class="text-sm text-gray-400 text-center py-6 bg-gray-50 rounded-lg">
                        <i class="fas fa-user-slash mr-1"></i> Tidak ada dokter tersedia di cabang ini.
                    </div>
                    <div x-show="loadingDoctors" class="text-sm text-emerald-600 text-center py-6 bg-emerald-50 rounded-lg">
                        <i class="fas fa-spinner fa-pulse mr-1"></i> Memuat daftar dokter...
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <template x-for="doc in doctors" :key="doc.id">
                            <div @click="selectDoctor(doc)"
                                class="doctor-card border-2 rounded-xl p-4 cursor-pointer transition-all duration-200 flex items-center gap-3"
                                :class="doctorId == doc.id ? 'border-emerald-500 bg-emerald-50' : 'border-gray-200 hover:border-emerald-300'">
                                <div class="w-12 h-12 rounded-full bg-gradient-to-br from-emerald-500 to-emerald-700 text-white flex items-center justify-center font-bold text-sm flex-shrink-0"
                                    x-text="doc.name.split(' ').slice(1,3).map(n=>n[0]).join('')">
                                </div>
                                <div class="flex-1">
                                    <div class="font-bold text-sm text-gray-800" x-text="doc.name"></div>
                                    <div class="text-xs text-gray-500" x-text="doc.specialization"></div>
                                    <div class="text-xs text-emerald-600 mt-0.5">
                                        <i class="fas fa-star text-gold"></i> <span x-text="doc.rating"></span> •
                                        <i class="fas fa-users"></i> <span x-text="doc.total_patients"></span> pasien
                                    </div>
                                </div>
                                <i class="fas fa-chevron-right text-gray-300" :class="{ 'text-emerald-500': doctorId == doc.id }"></i>
                            </div>
                        </template>
                    </div>
                    <input type="hidden" name="doctor_id" :value="doctorId">
                    <div class="error-message text-red-500 mt-2" x-show="errors.doctorId" x-text="errors.doctorId"></div>
                </div>

                {{-- Tanggal & Jam --}}
                <div class="form-card bg-white rounded-xl shadow-sm border border-gray-100 p-6 mb-6">
                    <h3 class="font-bold text-xl mb-5 pb-4 border-b border-gray-100 flex items-center gap-3">
                        <span class="w-7 h-7 rounded-full bg-emerald-600 text-white text-xs font-bold flex items-center justify-center">
                            <i class="fas fa-calendar-alt"></i>
                        </span>
                        Pilih Tanggal & Jam
                    </h3>
                    <div class="mb-5">
                        <div class="required-field">
                            <label class="form-label">
                                <i class="fas fa-calendar-day text-gray-400 mr-1"></i> Tanggal Appointment <span class="text-red-500">*</span>
                            </label>
                            <input type="date" name="date" x-model="date" @change="validateField('date'); if(date && doctorId) loadSlots()" 
                                min="{{ now()->format('Y-m-d') }}" class="form-input w-full" :class="{
                                    'is-invalid': errors.date,
                                    'is-valid': touched.date && date && !errors.date
                                }">
                            <div class="error-message text-red-500" x-show="errors.date" x-text="errors.date"></div>
                        </div>
                    </div>

                    <div x-show="!doctorId || !date" class="text-sm text-gray-400 py-6 text-center bg-gray-50 rounded-lg">
                        <i class="fas fa-info-circle mr-1"></i> Pilih dokter dan tanggal untuk melihat slot tersedia.
                    </div>
                    <div x-show="loadingSlots" class="text-sm text-emerald-600 py-6 text-center bg-emerald-50 rounded-lg">
                        <i class="fas fa-spinner fa-pulse mr-1"></i> Memuat slot waktu...
                    </div>
                    <div x-show="slots.length > 0">
                        <label class="form-label mb-2"><i class="fas fa-clock"></i> Pilih Jam <span class="text-red-500">*</span></label>
                        <div class="grid grid-cols-3 sm:grid-cols-4 md:grid-cols-5 gap-2">
                            <template x-for="slot in slots" :key="slot.time">
                                <div @click="slot.available && selectTime(slot.time)"
                                    class="time-slot rounded-xl py-2.5 text-center text-xs font-semibold border-2 transition-all duration-200 cursor-pointer"
                                    :class="{
                                        'bg-emerald-600 border-emerald-600 text-white shadow-md': selectedTime === slot.time,
                                        'border-gray-200 bg-gray-100 text-gray-400 cursor-not-allowed opacity-50': !slot.available,
                                        'border-emerald-200 bg-emerald-50 text-emerald-700 hover:bg-emerald-600 hover:text-white hover:border-emerald-600': slot.available && selectedTime !== slot.time
                                    }">
                                    <div x-text="slot.time"></div>
                                    <div x-show="!slot.available" class="text-xs opacity-70"><i class="fas fa-ban"></i> Penuh</div>
                                </div>
                            </template>
                        </div>
                        <div class="error-message text-red-500 mt-2" x-show="errors.selectedTime" x-text="errors.selectedTime"></div>
                    </div>
                    <input type="hidden" name="time" :value="selectedTime">
                </div>

                <div class="flex justify-between items-center pt-4">
                    <a href="{{ route('landing') }}" class="inline-flex items-center gap-2 text-gray-500 hover:text-emerald-600 transition-colors">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>
                    <button type="button" @click="validateStep1AndProceed" class="inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white px-6 py-3 rounded-lg font-semibold transition-all shadow-md hover:shadow-lg">
                        Lanjut: Data Pasien <i class="fas fa-arrow-right"></i>
                    </button>
                </div>
            </div>

            {{-- STEP 2 --}}
            <div x-show="step === 2" x-transition.opacity.duration.300ms>
                <div class="form-card bg-white rounded-xl shadow-sm border border-gray-100 p-6 mb-6">
                    <h3 class="font-bold text-xl mb-5 pb-4 border-b border-gray-100 flex items-center gap-3">
                        <span class="w-7 h-7 rounded-full bg-emerald-600 text-white text-xs font-bold flex items-center justify-center">
                            <i class="fas fa-user-friends"></i>
                        </span>
                        Data Orang Tua / Wali
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div class="required-field">
                            <label class="form-label"><i class="fas fa-user text-gray-400 mr-1"></i> Nama Lengkap Orang Tua <span class="text-red-500">*</span></label>
                            <input type="text" name="parent_name" x-model="formData.parent_name" @input="validateField('parent_name')" class="form-input w-full" :class="{
                                'is-invalid': errors.parent_name,
                                'is-valid': touched.parent_name && formData.parent_name && !errors.parent_name
                            }" placeholder="Contoh: Budi Santoso">
                            <div class="error-message text-red-500" x-show="errors.parent_name" x-text="errors.parent_name"></div>
                        </div>
                        <div class="required-field">
                            <label class="form-label"><i class="fab fa-whatsapp text-gray-400 mr-1"></i> Nomor WhatsApp <span class="text-red-500">*</span></label>
                            <input type="tel" name="whatsapp" x-model="formData.whatsapp" @input="validateField('whatsapp')" class="form-input w-full" :class="{
                                'is-invalid': errors.whatsapp,
                                'is-valid': touched.whatsapp && formData.whatsapp && !errors.whatsapp
                            }" placeholder="08xxxxxxxxxx">
                            <div class="error-message text-red-500" x-show="errors.whatsapp" x-text="errors.whatsapp"></div>
                        </div>
                        <div>
                            <label class="form-label"><i class="fas fa-envelope text-gray-400 mr-1"></i> Email</label>
                            <input type="email" name="email" x-model="formData.email" class="form-input w-full" placeholder="email@contoh.com">
                        </div>
                        <div>
                            <label class="form-label"><i class="fas fa-map-marker-alt text-gray-400 mr-1"></i> Alamat</label>
                            <input type="text" name="address" x-model="formData.address" class="form-input w-full" placeholder="Jl. Contoh No. 1, Kota">
                        </div>
                    </div>
                </div>

                <div class="form-card bg-white rounded-xl shadow-sm border border-gray-100 p-6 mb-6">
                    <h3 class="font-bold text-xl mb-5 pb-4 border-b border-gray-100 flex items-center gap-3">
                        <span class="w-7 h-7 rounded-full bg-emerald-600 text-white text-xs font-bold flex items-center justify-center">
                            <i class="fas fa-child"></i>
                        </span>
                        Data Anak / Pasien
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div class="required-field">
                            <label class="form-label"><i class="fas fa-user text-gray-400 mr-1"></i> Nama Anak <span class="text-red-500">*</span></label>
                            <input type="text" name="patient_name" x-model="formData.patient_name" @input="validateField('patient_name')" class="form-input w-full" :class="{
                                'is-invalid': errors.patient_name,
                                'is-valid': touched.patient_name && formData.patient_name && !errors.patient_name
                            }" placeholder="Nama lengkap anak">
                            <div class="error-message text-red-500" x-show="errors.patient_name" x-text="errors.patient_name"></div>
                        </div>
                        <div class="required-field">
                            <label class="form-label"><i class="fas fa-birthday-cake text-gray-400 mr-1"></i> Tanggal Lahir <span class="text-red-500">*</span></label>
                            <input type="date" name="birth_date" x-model="formData.birth_date" @change="validateField('birth_date')" class="form-input w-full" :class="{
                                'is-invalid': errors.birth_date,
                                'is-valid': touched.birth_date && formData.birth_date && !errors.birth_date
                            }">
                            <div class="error-message text-red-500" x-show="errors.birth_date" x-text="errors.birth_date"></div>
                        </div>
                        <div>
                            <label class="form-label"><i class="fas fa-weight-scale text-gray-400 mr-1"></i> Berat Badan (kg)</label>
                            <input type="number" name="weight" x-model="formData.weight" class="form-input w-full" placeholder="Contoh: 25">
                        </div>
                        <div>
                            <label class="form-label"><i class="fas fa-allergies text-gray-400 mr-1"></i> Riwayat Alergi</label>
                            <input type="text" name="allergy_history" x-model="formData.allergy_history" class="form-input w-full" placeholder="Jika ada, sebutkan">
                        </div>
                        <div class="md:col-span-2">
                            <label class="form-label"><i class="fas fa-notes-medical text-gray-400 mr-1"></i> Riwayat Penyakit / Kondisi Khusus</label>
                            <textarea name="disease_history" x-model="formData.disease_history" class="form-input w-full min-h-[80px]" placeholder="Kondisi kesehatan anak yang perlu diketahui dokter..."></textarea>
                        </div>
                    </div>
                </div>

                <div class="flex justify-between items-center pt-4">
                    <button type="button" @click="step = 1" class="inline-flex items-center gap-2 text-gray-500 hover:text-emerald-600 transition-colors">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </button>
                    <button type="button" @click="validateStep2AndProceed" class="inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white px-6 py-3 rounded-lg font-semibold transition-all shadow-md hover:shadow-lg">
                        Lanjut: Konfirmasi <i class="fas fa-arrow-right"></i>
                    </button>
                </div>
            </div>

            {{-- STEP 3 --}}
            <div x-show="step === 3" x-transition.opacity.duration.300ms>
                <div class="form-card bg-white rounded-xl shadow-sm border border-gray-100 p-6 mb-6">
                    <h3 class="font-bold text-xl mb-5 pb-4 border-b border-gray-100 flex items-center gap-3">
                        <i class="fas fa-clipboard-list text-emerald-600"></i> Ringkasan Booking
                    </h3>
                    <div class="space-y-3 text-sm">
                        <div class="flex justify-between py-2 border-b border-gray-100">
                            <span class="text-gray-500"><i class="fas fa-user-md"></i> Dokter</span>
                            <span class="font-semibold text-gray-800" x-text="selectedDoctorName || '—'"></span>
                        </div>
                        <div class="flex justify-between py-2 border-b border-gray-100">
                            <span class="text-gray-500"><i class="fas fa-syringe"></i> Metode</span>
                            <span class="font-semibold text-gray-800" x-text="selectedMethodLabel || '—'"></span>
                        </div>
                        <div class="flex justify-between py-2 border-b border-gray-100">
                            <span class="text-gray-500"><i class="far fa-calendar-alt"></i> Tanggal</span>
                            <span class="font-semibold text-gray-800" x-text="date || '—'"></span>
                        </div>
                        <div class="flex justify-between py-2 border-b border-gray-100">
                            <span class="text-gray-500"><i class="far fa-clock"></i> Jam</span>
                            <span class="font-semibold text-gray-800" x-text="selectedTime ? selectedTime + ' WIB' : '—'"></span>
                        </div>
                    </div>
                </div>

                <div class="form-card bg-white rounded-xl shadow-sm border border-gray-100 p-6 mb-6">
                    <h3 class="font-bold text-xl mb-5 pb-4 border-b border-gray-100 flex items-center gap-3">
                        <i class="fas fa-credit-card text-emerald-600"></i> Pembayaran DP (30%)
                    </h3>
                    <div class="space-y-3 text-sm mb-6">
                        <div class="flex justify-between py-2 border-b border-gray-100">
                            <span class="text-gray-500"><i class="fas fa-tag"></i> Total Biaya</span>
                            <span class="font-semibold text-gray-800" x-text="'Rp ' + formatRupiah(totalPrice)"></span>
                        </div>
                        <div class="flex justify-between py-2 bg-emerald-50 rounded-lg p-3">
                            <span class="font-semibold text-gray-700"><i class="fas fa-money-bill-wave"></i> DP yang Harus Dibayar</span>
                            <span class="font-bold text-lg text-emerald-600" x-text="'Rp ' + formatRupiah(dpAmount)"></span>
                        </div>

                        {{-- Kupon Promo --}}
                        <div class="border-t border-gray-100 pt-3 mt-3">
                            <div class="text-xs font-semibold text-gray-600 mb-2">Punya Kode Promo?</div>
                            <div class="flex gap-2">
                                <input type="text" name="coupon_code" x-model="couponCode"
                                    class="form-input flex-1 text-sm uppercase" placeholder="Masukkan kode">
                                <button type="button" @click="validateCoupon"
                                    class="px-3 py-2 bg-blue-600 text-white rounded-lg text-xs font-semibold hover:bg-blue-700 transition-colors"
                                    :disabled="!couponCode">
                                    <i class="fas fa-check"></i> Pakai
                                </button>
                            </div>
                            <div x-show="couponMessage" class="mt-1 text-xs" :class="couponValid ? 'text-green-600' : 'text-red-500'" x-text="couponMessage"></div>
                        </div>
                    </div>
                    <input type="hidden" name="payment_method" value="qris">

                    <div class="flex justify-between items-center pt-4">
                        <button type="button" @click="step = 2" class="inline-flex items-center gap-2 text-gray-500 hover:text-emerald-600 transition-colors">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </button>
                        <button type="submit" class="inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white px-8 py-3 rounded-lg font-semibold transition-all shadow-md hover:shadow-lg">
                            <i class="fas fa-lock"></i> Konfirmasi & Bayar DP
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>

    @push('scripts')
        <script>
            function bookingForm() {
                return {
                    step: 1,
                    branchId: '',
                    doctorId: '',
                    method: '',
                    date: '',
                    selectedTime: '',
                    doctors: [],
                    slots: [],
                    loadingDoctors: false,
                    loadingSlots: false,
                    selectedDoctorName: '',
                    selectedMethodLabel: '',
                    totalPrice: 0,
                    dpAmount: 0,
                    couponCode: '',
                    couponValid: false,
                    couponMessage: '',
                    originalDp: 0,
                    paymentMethod: 'qris',
                    
                    // Form data untuk step 2
                    formData: {
                        parent_name: '{{ old('parent_name') }}',
                        whatsapp: '{{ old('whatsapp') }}',
                        email: '{{ old('email') }}',
                        address: '{{ old('address') }}',
                        patient_name: '{{ old('patient_name') }}',
                        birth_date: '{{ old('birth_date') }}',
                        weight: '{{ old('weight') }}',
                        allergy_history: '{{ old('allergy_history') }}',
                        disease_history: '{{ old('disease_history') }}'
                    },
                    
                    // Error handling
                    errors: {},
                    touched: {},
                    
                    // Notification
                    notification: {
                        show: false,
                        type: 'info',
                        title: '',
                        message: '',
                        timeout: null
                    },

                    init() {
                        // initialized
                        
                        // Initialize old values if any
                        if (this.formData.parent_name) this.touched.parent_name = true;
                        if (this.formData.whatsapp) this.touched.whatsapp = true;
                        if (this.formData.patient_name) this.touched.patient_name = true;
                        if (this.formData.birth_date) this.touched.birth_date = true;

                        this.$watch('branchId', (newValue, oldValue) => {
                            if (newValue) {
                                this.loadDoctors();
                                this.validateField('branchId');
                            } else {
                                this.doctors = [];
                                this.doctorId = '';
                                this.selectedDoctorName = '';
                            }
                        });

                        this.$watch('doctorId', (newValue) => {
                            this.validateField('doctorId');
                            if (newValue && this.date) {
                                this.loadSlots();
                            } else {
                                this.slots = [];
                                this.selectedTime = '';
                            }
                        });

                        this.$watch('date', (newValue) => {
                            this.validateField('date');
                            if (newValue && this.doctorId) {
                                this.loadSlots();
                            } else {
                                this.slots = [];
                                this.selectedTime = '';
                            }
                        });

                        this.$watch('method', () => {
                            this.validateField('method');
                            this.updatePrice();
                        });
                        
                        this.$watch('selectedTime', (newValue) => {
                            this.validateField('selectedTime');
                        });
                    },
                    
                    showNotification(type, title, message) {
                        if (this.notification.timeout) {
                            clearTimeout(this.notification.timeout);
                        }
                        
                        this.notification = {
                            show: true,
                            type: type,
                            title: title,
                            message: message,
                            timeout: null
                        };
                        
                        this.notification.timeout = setTimeout(() => {
                            this.notification.show = false;
                        }, 5000);
                    },
                    
                    validateField(field) {
                        this.touched[field] = true;
                        
                        switch(field) {
                            case 'branchId':
                                if (!this.branchId) {
                                    this.errors.branchId = 'Cabang klinik harus dipilih';
                                } else {
                                    delete this.errors.branchId;
                                }
                                break;
                            case 'method':
                                if (!this.method) {
                                    this.errors.method = 'Metode sunat harus dipilih';
                                } else {
                                    delete this.errors.method;
                                }
                                break;
                            case 'doctorId':
                                if (!this.doctorId) {
                                    this.errors.doctorId = 'Dokter harus dipilih';
                                } else {
                                    delete this.errors.doctorId;
                                }
                                break;
                            case 'date':
                                if (!this.date) {
                                    this.errors.date = 'Tanggal appointment harus dipilih';
                                } else {
                                    delete this.errors.date;
                                }
                                break;
                            case 'selectedTime':
                                if (!this.selectedTime) {
                                    this.errors.selectedTime = 'Jam appointment harus dipilih';
                                } else {
                                    delete this.errors.selectedTime;
                                }
                                break;
                            case 'parent_name':
                                if (!this.formData.parent_name) {
                                    this.errors.parent_name = 'Nama orang tua harus diisi';
                                } else if (this.formData.parent_name.length < 3) {
                                    this.errors.parent_name = 'Nama orang tua minimal 3 karakter';
                                } else {
                                    delete this.errors.parent_name;
                                }
                                break;
                            case 'whatsapp':
                                const phoneRegex = /^[0-9]{10,13}$/;
                                if (!this.formData.whatsapp) {
                                    this.errors.whatsapp = 'Nomor WhatsApp harus diisi';
                                } else if (!phoneRegex.test(this.formData.whatsapp.replace(/[^0-9]/g, ''))) {
                                    this.errors.whatsapp = 'Nomor WhatsApp tidak valid (10-13 digit)';
                                } else {
                                    delete this.errors.whatsapp;
                                }
                                break;
                            case 'patient_name':
                                if (!this.formData.patient_name) {
                                    this.errors.patient_name = 'Nama anak harus diisi';
                                } else if (this.formData.patient_name.length < 3) {
                                    this.errors.patient_name = 'Nama anak minimal 3 karakter';
                                } else {
                                    delete this.errors.patient_name;
                                }
                                break;
                            case 'birth_date':
                                if (!this.formData.birth_date) {
                                    this.errors.birth_date = 'Tanggal lahir harus diisi';
                                } else {
                                    const birthDate = new Date(this.formData.birth_date);
                                    const today = new Date();
                                    let age = today.getFullYear() - birthDate.getFullYear();
                                    const monthDiff = today.getMonth() - birthDate.getMonth();
                                    if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < birthDate.getDate())) {
                                        age--;
                                    }
                                    if (age < 0 || age > 100) {
                                        this.errors.birth_date = 'Tanggal lahir tidak valid';
                                    } else {
                                        delete this.errors.birth_date;
                                    }
                                }
                                break;
                        }
                    },
                    
                    validateStep1() {
                        this.validateField('branchId');
                        this.validateField('method');
                        this.validateField('doctorId');
                        this.validateField('date');
                        this.validateField('selectedTime');
                        
                        return Object.keys(this.errors).length === 0 || 
                               !(this.errors.branchId || this.errors.method || this.errors.doctorId || 
                                 this.errors.date || this.errors.selectedTime);
                    },
                    
                    validateStep2() {
                        this.validateField('parent_name');
                        this.validateField('whatsapp');
                        this.validateField('patient_name');
                        this.validateField('birth_date');
                        
                        return Object.keys(this.errors).length === 0 ||
                               !(this.errors.parent_name || this.errors.whatsapp || 
                                 this.errors.patient_name || this.errors.birth_date);
                    },
                    
                    validateStep1AndProceed() {
                        if (this.validateStep1()) {
                            this.goStep(2);
                        } else {
                            this.showNotification('error', 'Validasi Gagal', 'Harap lengkapi semua data yang diperlukan (bertanda bintang merah)');
                            // Scroll ke error pertama
                            const firstError = document.querySelector('.is-invalid');
                            if (firstError) {
                                firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
                            }
                        }
                    },
                    
                    validateStep2AndProceed() {
                        if (this.validateStep2()) {
                            this.goStep(3);
                        } else {
                            this.showNotification('error', 'Validasi Gagal', 'Harap lengkapi semua data orang tua dan anak yang diperlukan');
                            const firstError = document.querySelector('.is-invalid');
                            if (firstError) {
                                firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
                            }
                        }
                    },
                    
                    async validateAndSubmit(e) {
                        if (this.validateStep1() && this.validateStep2()) {
                            this.showNotification('info', 'Memproses', 'Sedang memproses booking Anda...');
                            e.target.submit();
                        } else {
                            this.showNotification('error', 'Validasi Gagal', 'Harap lengkapi semua data yang diperlukan sebelum melanjutkan');
                            e.preventDefault();
                        }
                    },

                    async loadDoctors() {
                        if (!this.branchId) return;

                        this.loadingDoctors = true;
                        this.doctors = [];
                        this.doctorId = '';
                        this.selectedDoctorName = '';

                        try {
                            const url = `/booking/doctors?branch_id=${this.branchId}`;
                            const res = await fetch(url);
                            const result = await res.json();

                            if (result.success) {
                                this.doctors = result.data;
                                if (this.doctors.length > 0 && !this.doctorId) {
                                    this.selectDoctor(this.doctors[0]);
                                }
                            } else {
                                this.doctors = [];
                            }
                        } catch (e) {
                            console.error('Error loading doctors:', e);
                            this.doctors = [];
                        } finally {
                            this.loadingDoctors = false;
                        }
                    },

                    selectDoctor(doctor) {
                        this.doctorId = doctor.id;
                        this.selectedDoctorName = doctor.name;
                        this.slots = [];
                        this.selectedTime = '';
                        this.validateField('doctorId');

                        if (this.date) {
                            this.loadSlots();
                        }
                    },

                    async loadSlots() {
                        if (!this.doctorId || !this.date || !this.branchId) return;

                        this.loadingSlots = true;
                        this.slots = [];
                        this.selectedTime = '';

                        try {
                            const url = `/booking/slots?doctor_id=${this.doctorId}&date=${this.date}&branch_id=${this.branchId}`;
                            const res = await fetch(url);
                            const result = await res.json();

                            if (result.success) {
                                this.slots = result.slots;
                            } else {
                                this.slots = [];
                                if (result.message) {
                                    this.showNotification('warning', 'Informasi', result.message);
                                }
                            }
                        } catch (e) {
                            console.error('Error loading slots:', e);
                            this.slots = [];
                        } finally {
                            this.loadingSlots = false;
                        }
                    },

                    selectTime(time) {
                        this.selectedTime = time;
                        this.validateField('selectedTime');
                    },

                    updatePrice() {
                        const select = document.querySelector('select[name="method"]');
                        const selectedOption = select.options[select.selectedIndex];

                        if (selectedOption && selectedOption.value) {
                            this.totalPrice = parseFloat(selectedOption.dataset.price) || 0;
                            this.selectedMethodLabel = selectedOption.dataset.label || '';
                        } else {
                            this.totalPrice = 0;
                            this.selectedMethodLabel = '';
                        }

                        this.dpAmount = Math.round(this.totalPrice * 0.30);
                        this.originalDp = this.dpAmount;
                        this.couponCode = '';
                        this.couponValid = false;
                        this.couponMessage = '';
                    },

                    async validateCoupon() {
                        if (!this.couponCode || !this.totalPrice) return;
                        try {
                            const res = await fetch('/booking/validate-coupon', {
                                method: 'POST',
                                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
                                body: JSON.stringify({ code: this.couponCode, price: this.totalPrice })
                            });
                            const data = await res.json();
                            if (data.valid) {
                                this.couponValid = true;
                                this.couponMessage = 'Diskon ' + data.discount_str + '! DP menjadi ' + data.dp_str;
                                this.dpAmount = data.dp_amount;
                            } else {
                                this.couponValid = false;
                                this.couponMessage = data.message;
                                this.dpAmount = this.originalDp;
                            }
                        } catch (e) {
                            this.couponValid = false;
                            this.couponMessage = 'Gagal validasi kupon.';
                        }
                    },

                    goStep(target) {
                        this.step = target;
                        window.scrollTo({ top: 0, behavior: 'smooth' });
                    },

                    formatRupiah(num) {
                        if (!num && num !== 0) return '0';
                        return num.toLocaleString('id-ID');
                    }
                }
            }
        </script>
    @endpush
@endsection