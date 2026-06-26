
<?php $__env->startSection('title', 'Detail Appointment'); ?>

<?php $__env->startSection('content'); ?>

<style>
    .detail-card {
        transition: all 0.3s ease;
    }
    .detail-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 24px rgba(0,0,0,0.08);
    }
    .info-row {
        transition: background-color 0.2s ease;
    }
    .info-row:hover {
        background-color: #f9fafb;
    }
    .status-badge {
        transition: transform 0.2s ease;
    }
    .status-badge:hover {
        transform: scale(1.02);
    }
</style>

<div class="mb-6">
    <a href="<?php echo e(route('user.dashboard')); ?>"
       class="inline-flex items-center gap-2 text-sm text-gray-500 hover:text-emerald transition-colors">
        <i class="fas fa-arrow-left"></i> Kembali ke Dashboard
    </a>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    
    <div class="lg:col-span-2 space-y-6">

        
        <div class="detail-card bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="bg-gradient-to-r from-emerald-50 to-white px-6 py-4 border-b border-gray-100">
                <div class="flex justify-between items-center flex-wrap gap-3">
                    <div>
                        <p class="text-xs text-gray-500 mb-1">
                            <i class="fas fa-qrcode"></i> No. Booking
                        </p>
                        <p class="font-mono font-bold text-2xl text-emerald-600">
                            <?php echo e($appointment->booking_code); ?>

                        </p>
                    </div>
                    <?php
                        $statusConfig = match($appointment->status) {
                            'done'        => ['class' => 'bg-green-100 text-green-700', 'icon' => 'fa-check-circle', 'label' => 'Selesai'],
                            'confirmed'   => ['class' => 'bg-blue-100 text-blue-700', 'icon' => 'fa-check-circle', 'label' => 'Confirmed'],
                            'in_progress' => ['class' => 'bg-yellow-100 text-yellow-700', 'icon' => 'fa-hourglass-half', 'label' => 'Berlangsung'],
                            'pending'     => ['class' => 'bg-orange-100 text-orange-700', 'icon' => 'fa-clock', 'label' => 'Pending'],
                            'cancelled'   => ['class' => 'bg-red-100 text-red-700', 'icon' => 'fa-ban', 'label' => 'Dibatalkan'],
                            default       => ['class' => 'bg-gray-100 text-gray-600', 'icon' => 'fa-question', 'label' => $appointment->status],
                        };
                    ?>
                    <span class="status-badge inline-flex items-center gap-2 px-3 py-1.5 rounded-full text-sm font-semibold <?php echo e($statusConfig['class']); ?>">
                        <i class="fas <?php echo e($statusConfig['icon']); ?>"></i>
                        <?php echo e($statusConfig['label']); ?>

                    </span>
                </div>
                <?php if(in_array($appointment->status, ['pending', 'confirmed']) && ($appointment->appointment_date->isToday() || $appointment->appointment_date->isFuture())): ?>
                <div class="flex gap-2 mt-3">
                    <a href="<?php echo e(route('user.appointment.reschedule.form', $appointment)); ?>"
                       class="inline-flex items-center gap-1 text-xs font-semibold bg-emerald-100 text-emerald-700 rounded-lg px-3 py-1.5 hover:bg-emerald-200 transition-all">
                        <i class="fas fa-calendar-alt"></i> Atur Ulang Jadwal
                    </a>
                    <form action="<?php echo e(route('user.appointment.cancel', $appointment)); ?>" method="POST"
                          onsubmit="return confirm('Yakin ingin membatalkan booking ini?')">
                        <?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
                        <button type="submit"
                                class="inline-flex items-center gap-1 text-xs font-semibold bg-red-50 text-red-600 rounded-lg px-3 py-1.5 hover:bg-red-100 transition-all">
                            <i class="fas fa-times"></i> Batalkan
                        </button>
                    </form>
                </div>
                <?php endif; ?>
            </div>

            <div class="p-6">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div class="info-row p-3 rounded-lg">
                        <p class="text-xs text-gray-500 mb-1">
                            <i class="fas fa-child"></i> Nama Anak
                        </p>
                        <p class="font-semibold text-gray-800"><?php echo e($appointment->patient->patient_name); ?></p>
                    </div>
                    <div class="info-row p-3 rounded-lg">
                        <p class="text-xs text-gray-500 mb-1">
                            <i class="fas fa-sort-numeric-down"></i> No. Antrian
                        </p>
                        <p class="font-bold text-3xl text-emerald-600">
                            #<?php echo e($appointment->queue_number); ?>

                        </p>
                    </div>
                    <div class="info-row p-3 rounded-lg">
                        <p class="text-xs text-gray-500 mb-1">
                            <i class="fas fa-syringe"></i> Metode Sunat
                        </p>
                        <p class="font-semibold text-gray-800"><?php echo e($appointment->method_label); ?></p>
                    </div>
                    <div class="info-row p-3 rounded-lg">
                        <p class="text-xs text-gray-500 mb-1">
                            <i class="fas fa-user-md"></i> Dokter
                        </p>
                        <p class="font-semibold text-gray-800"><?php echo e($appointment->doctor->name); ?></p>
                        <p class="text-xs text-gray-400"><?php echo e($appointment->doctor->specialization); ?></p>
                    </div>
                    <div class="info-row p-3 rounded-lg">
                        <p class="text-xs text-gray-500 mb-1">
                            <i class="far fa-calendar-alt"></i> Tanggal
                        </p>
                        <p class="font-semibold text-gray-800">
                            <?php echo e($appointment->appointment_date->translatedFormat('l, d F Y')); ?>

                        </p>
                    </div>
                    <div class="info-row p-3 rounded-lg">
                        <p class="text-xs text-gray-500 mb-1">
                            <i class="far fa-clock"></i> Jam
                        </p>
                        <p class="font-semibold text-gray-800">
                            <?php echo e(substr($appointment->appointment_time, 0, 5)); ?> WIB
                        </p>
                    </div>
                    <div class="sm:col-span-2 info-row p-3 rounded-lg">
                        <p class="text-xs text-gray-500 mb-1">
                            <i class="fas fa-map-marker-alt"></i> Lokasi
                        </p>
                        <p class="font-semibold text-gray-800"><?php echo e($appointment->branch->name); ?></p>
                        <p class="text-xs text-gray-400"><?php echo e($appointment->branch->address); ?></p>
                    </div>
                </div>
            </div>
        </div>

        
        <?php if(in_array($appointment->status, ['pending','confirmed']) && $appointment->appointment_date >= today()): ?>
        <div class="bg-emerald-50 border border-emerald-200 rounded-xl p-5">
            <h4 class="font-bold text-sm mb-3 text-emerald-700">
                <i class="fas fa-clipboard-list mr-2"></i> Persiapan Sebelum Tindakan
            </h4>
            <ul class="space-y-2 text-sm text-emerald-800">
                <li class="flex items-center gap-2"><i class="fas fa-check-circle text-emerald-600"></i> Pastikan anak cukup istirahat malam sebelumnya</li>
                <li class="flex items-center gap-2"><i class="fas fa-check-circle text-emerald-600"></i> Tidak makan berat 4 jam sebelum tindakan</li>
                <li class="flex items-center gap-2"><i class="fas fa-check-circle text-emerald-600"></i> Mandi bersih di pagi hari</li>
                <li class="flex items-center gap-2"><i class="fas fa-check-circle text-emerald-600"></i> Kenakan pakaian yang longgar dan nyaman</li>
                <li class="flex items-center gap-2"><i class="fas fa-check-circle text-emerald-600"></i> Bawa kartu identitas orang tua</li>
                <li class="flex items-center gap-2"><i class="fas fa-check-circle text-emerald-600"></i> Datang 15 menit sebelum jadwal</li>
            </ul>
        </div>
        <?php endif; ?>

        
        <?php if($appointment->status === 'done'): ?>
        <div class="bg-green-50 border border-green-200 rounded-xl p-5">
            <h4 class="font-bold text-sm mb-3 text-green-800">
                <i class="fas fa-leaf mr-2"></i> Instruksi Perawatan Pasca Sunat
            </h4>
            <ul class="space-y-2 text-sm text-green-700">
                <li class="flex items-center gap-2"><i class="fas fa-check-circle text-green-600"></i> Jaga luka tetap bersih dan kering</li>
                <li class="flex items-center gap-2"><i class="fas fa-check-circle text-green-600"></i> Ganti perban sesuai petunjuk dokter</li>
                <li class="flex items-center gap-2"><i class="fas fa-check-circle text-green-600"></i> Minum obat yang diberikan tepat waktu</li>
                <li class="flex items-center gap-2"><i class="fas fa-check-circle text-green-600"></i> Hindari aktivitas berat selama 1 minggu</li>
                <li class="flex items-center gap-2"><i class="fas fa-check-circle text-green-600"></i> Kenakan celana yang longgar</li>
                <li class="flex items-center gap-2"><i class="fas fa-check-circle text-green-600"></i> Jadwal kontrol: 7 hari setelah tindakan</li>
            </ul>
            <a href="<?php echo e(route('user.appointment.care-instructions', $appointment)); ?>"
               class="mt-3 inline-flex items-center gap-2 text-sm font-semibold text-emerald-700 bg-emerald-100 hover:bg-emerald-200 rounded-lg px-4 py-2 transition-all">
                <i class="fas fa-book-open"></i> Lihat Panduan Lengkap
            </a>
        </div>

        
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden" x-data="reviewForm()">
            <div class="px-5 py-4 border-b border-gray-100">
                <h4 class="font-bold text-sm"><i class="fas fa-star text-yellow-500 mr-2"></i> Beri Ulasan</h4>
            </div>
            <div class="p-5">
                <?php if($appointment->review): ?>
                    <div class="text-sm text-gray-600">
                        <div class="flex items-center gap-1 mb-2">
                            <?php for($i = 1; $i <= 5; $i++): ?>
                                <i class="fas fa-star <?php echo e($i <= $appointment->review->rating ? 'text-yellow-500' : 'text-gray-300'); ?>"></i>
                            <?php endfor; ?>
                            <span class="ml-2 text-xs text-gray-400"><?php echo e($appointment->review->rating); ?>/5</span>
                            <?php if($appointment->review->is_approved): ?>
                                <span class="ml-2 text-xs text-green-500"><i class="fas fa-check-circle"></i> Disetujui</span>
                            <?php else: ?>
                                <span class="ml-2 text-xs text-yellow-500"><i class="fas fa-clock"></i> Menunggu persetujuan</span>
                            <?php endif; ?>
                        </div>
                        <?php if($appointment->review->comment): ?>
                            <p class="text-gray-700 italic">"<?php echo e($appointment->review->comment); ?>"</p>
                        <?php endif; ?>
                    </div>
                <?php else: ?>
                    <form action="<?php echo e(route('user.appointment.review', $appointment)); ?>" method="POST">
                        <?php echo csrf_field(); ?>
                        <div class="flex items-center gap-1 mb-3" x-data="{ rating: 0 }">
                            <template x-for="star in 5" :key="star">
                                <button type="button" @click="rating = star; document.getElementById('rating_input').value = star"
                                        class="text-2xl transition-colors"
                                        :class="star <= rating ? 'text-yellow-500' : 'text-gray-300'"
                                        x-text="star <= rating ? '★' : '☆'"></button>
                            </template>
                            <input type="hidden" name="rating" id="rating_input" value="0" required>
                            <span class="ml-2 text-xs text-gray-400" x-text="rating > 0 ? rating + '/5' : ''"></span>
                        </div>
                        <textarea name="comment" rows="3" class="form-input w-full text-sm" placeholder="Tulis ulasan Anda (opsional)..."></textarea>
                        <button type="submit" class="mt-3 btn-primary text-sm px-4 py-2 inline-flex items-center gap-1">
                            <i class="fas fa-paper-plane"></i> Kirim Ulasan
                        </button>
                    </form>
                <?php endif; ?>
            </div>
        </div>
        <?php endif; ?>
    </div>

    
    <div class="space-y-5">

        
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="px-5 py-4 border-b border-gray-100 bg-gradient-to-r from-gray-50 to-white">
                <h4 class="font-bold text-sm">
                    <i class="fas fa-credit-card text-emerald-600 mr-2"></i> Informasi Pembayaran
                </h4>
            </div>
            <div class="p-5 space-y-3">
                <div class="flex justify-between items-center py-2">
                    <span class="text-gray-500 text-sm">
                        <i class="fas fa-tag"></i> Total Biaya
                    </span>
                    <span class="font-semibold text-gray-800">
                        Rp <?php echo e(number_format($appointment->total_price, 0, ',', '.')); ?>

                    </span>
                </div>
                <div class="flex justify-between items-center py-2 border-b border-gray-100">
                    <span class="text-gray-500 text-sm">
                        <i class="fas fa-money-bill-wave"></i> DP Dibayar
                    </span>
                    <span class="font-semibold text-emerald-600">
                        Rp <?php echo e(number_format($appointment->dp_amount, 0, ',', '.')); ?>

                    </span>
                </div>
                <div class="flex justify-between items-center pt-2">
                    <span class="font-bold text-gray-700 text-sm">
                        <i class="fas fa-clock"></i> Sisa Bayar
                    </span>
                    <span class="font-bold text-lg text-emerald-600">
                        Rp <?php echo e(number_format($appointment->total_price - $appointment->dp_amount, 0, ',', '.')); ?>

                    </span>
                </div>

                <?php if($appointment->payment): ?>
                    <div class="mt-3 pt-3 border-t border-gray-100">
                        <div class="flex justify-between items-center mb-2">
                            <span class="text-gray-500 text-sm">
                                <i class="fas fa-chart-line"></i> Status DP
                            </span>
                            <?php
                                $paymentConfig = match($appointment->payment->status) {
                                    'paid'    => ['class' => 'bg-green-100 text-green-700', 'icon' => 'fa-check-circle'],
                                    'pending' => ['class' => 'bg-yellow-100 text-yellow-700', 'icon' => 'fa-hourglass-half'],
                                    'failed'  => ['class' => 'bg-red-100 text-red-700', 'icon' => 'fa-times-circle'],
                                    default   => ['class' => 'bg-gray-100 text-gray-600', 'icon' => 'fa-question'],
                                };
                            ?>
                            <span class="inline-flex items-center gap-1 px-2 py-1 rounded-full text-xs font-semibold <?php echo e($paymentConfig['class']); ?>">
                                <i class="fas <?php echo e($paymentConfig['icon']); ?>"></i>
                                <?php echo e(ucfirst($appointment->payment->status)); ?>

                            </span>
                        </div>
                        <?php if($appointment->payment->paid_at): ?>
                        <div class="flex justify-between items-center text-xs">
                            <span class="text-gray-400">
                                <i class="fas fa-calendar-check"></i> Dibayar
                            </span>
                            <span class="font-medium text-gray-600">
                                <?php echo e($appointment->payment->paid_at->format('d M Y H:i')); ?>

                            </span>
                        </div>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>

                
                <?php if($appointment->payment && $appointment->payment->status === 'pending'): ?>
                <div class="pt-3">
                    <a href="<?php echo e(route('booking.payment', $appointment->booking_code)); ?>"
                       class="btn-primary w-full justify-center text-sm py-2.5 inline-flex items-center gap-2">
                        <i class="fas fa-credit-card"></i> Selesaikan Pembayaran
                    </a>
                </div>
                <?php endif; ?>
            </div>
        </div>

        
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="px-5 py-4 border-b border-gray-100 bg-gradient-to-r from-gray-50 to-white">
                <h4 class="font-bold text-sm">
                    <i class="fas fa-headset text-emerald-600 mr-2"></i> Butuh Bantuan?
                </h4>
            </div>
            <div class="p-5">
                <p class="text-xs text-gray-500 mb-4">
                    <i class="fas fa-info-circle"></i> Hubungi klinik jika ada pertanyaan tentang appointment Anda.
                </p>
                <a href="https://wa.me/628001234567"
                   target="_blank"
                   class="inline-flex items-center justify-center gap-2 w-full bg-green-600 hover:bg-green-700 text-white rounded-lg px-4 py-2.5 text-sm font-semibold transition-colors">
                    <i class="fab fa-whatsapp"></i> WhatsApp Klinik
                </a>
                <div class="mt-3 text-center">
                    <i class="fas fa-phone-alt text-gray-400 text-xs mr-1"></i>
                    <span class="text-xs text-gray-500"><?php echo e($appointment->branch->phone ?? '0800-1234-5678'); ?></span>
                </div>
            </div>
        </div>

        
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="px-5 py-4 border-b border-gray-100 bg-gradient-to-r from-gray-50 to-white">
                <h4 class="font-bold text-sm">
                    <i class="fas fa-sticky-note text-emerald-600 mr-2"></i> Catatan Penting
                </h4>
            </div>
            <div class="p-5">
                <ul class="space-y-2 text-xs text-gray-500">
                    <li class="flex items-start gap-2">
                        <i class="fas fa-clock text-emerald-600 mt-0.5"></i>
                        <span>Datang 15 menit sebelum jadwal untuk registrasi</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <i class="fas fa-credit-card text-emerald-600 mt-0.5"></i>
                        <span>Sisa pembayaran dapat dilunasi di hari H</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <i class="fas fa-exchange-alt text-emerald-600 mt-0.5"></i>
                        <span>Reschedule dapat dilakukan dari halaman ini</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <i class="fas fa-file-alt text-emerald-600 mt-0.5"></i>
                        <span>Bawa kartu identitas dan buku KIA jika ada</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.user', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\circumcare\resources\views/user/appointment-detail.blade.php ENDPATH**/ ?>