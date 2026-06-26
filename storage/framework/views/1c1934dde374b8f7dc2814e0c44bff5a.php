
<?php $__env->startSection('title', 'Dashboard Saya'); ?>

<?php $__env->startSection('content'); ?>

    <style>
        .stat-card {
            transition: all 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 24px rgba(0, 0, 0, 0.1);
        }

        .appointment-card {
            transition: all 0.3s ease;
        }

        .appointment-card:hover {
            transform: translateX(4px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
        }

        .welcome-gradient {
            background: linear-gradient(135deg, #0d7a5f 0%, #0a5e4a 100%);
        }
    </style>

    
    <div class="welcome-gradient rounded-2xl p-6 mb-8 text-white relative overflow-hidden">
        <div class="absolute top-0 right-0 opacity-10">
            <i class="fas fa-child fa-8x"></i>
        </div>
        <div class="relative z-10">
            <div class="flex items-center gap-3 mb-2">
                <div class="w-12 h-12 rounded-full bg-white/20 flex items-center justify-center text-2xl backdrop-blur-sm">
                    <i class="fas fa-smile-wink"></i>
                </div>
                <div>
                    <h2 class="text-xl font-bold">Selamat Datang, <?php echo e(auth()->user()->name); ?>!</h2>
                    <p class="text-white/80 text-sm">Senang melihat Anda kembali di CircumCare</p>
                </div>
            </div>
        </div>
    </div>

    
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
        <?php $__currentLoopData = [['label' => 'Total Booking', 'value' => $stats['total'], 'icon' => 'fas fa-calendar-alt', 'color' => '#0d7a5f', 'bg' => 'bg-emerald-50'], ['label' => 'Akan Datang', 'value' => $stats['upcoming'], 'icon' => 'fas fa-calendar-week', 'color' => '#3b82f6', 'bg' => 'bg-blue-50'], ['label' => 'Selesai', 'value' => $stats['done'], 'icon' => 'fas fa-check-circle', 'color' => '#16a34a', 'bg' => 'bg-green-50'], ['label' => 'Dibatalkan', 'value' => $stats['cancelled'], 'icon' => 'fas fa-times-circle', 'color' => '#ef4444', 'bg' => 'bg-red-50']]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div
                class="stat-card bg-white rounded-xl p-4 shadow-sm hover:shadow-md transition-all cursor-pointer border border-gray-100">
                <div class="flex items-center justify-between mb-3">
                    <div class="w-10 h-10 rounded-lg flex items-center justify-center <?php echo e($s['bg']); ?>"
                        style="color: <?php echo e($s['color']); ?>">
                        <i class="<?php echo e($s['icon']); ?> text-xl"></i>
                    </div>
                </div>
                <div class="text-2xl font-bold mb-1" style="color: <?php echo e($s['color']); ?>">
                    <?php echo e(number_format($s['value'])); ?>

                </div>
                <div class="text-xs text-gray-400 font-medium uppercase tracking-wide">
                    <?php echo e($s['label']); ?>

                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>

    
    <div class="grid grid-cols-2 gap-4 mb-8">
        <a href="<?php echo e(route('booking.index')); ?>"
            class="bg-gradient-to-r from-emerald-600 to-emerald-700 rounded-xl p-4 text-white hover:shadow-lg transition-all transform hover:-translate-y-1">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-full bg-white/20 flex items-center justify-center">
                    <i class="fas fa-calendar-plus text-lg"></i>
                </div>
                <div>
                    <div class="font-bold text-sm">Booking Baru</div>
                    <div class="text-xs text-white/70">Pesan jadwal sunat</div>
                </div>
            </div>
        </a>
        <a href="<?php echo e(route('user.profile')); ?>"
            class="bg-gradient-to-r from-gray-700 to-gray-800 rounded-xl p-4 text-white hover:shadow-lg transition-all transform hover:-translate-y-1">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-full bg-white/20 flex items-center justify-center">
                    <i class="fas fa-user-edit text-lg"></i>
                </div>
                <div>
                    <div class="font-bold text-sm">Profil Saya</div>
                    <div class="text-xs text-white/70">Perbarui data diri</div>
                </div>
            </div>
        </a>
    </div>

    
    <?php if($upcoming->count() > 0): ?>
        <div class="mb-8">
            <div class="flex justify-between items-center mb-4">
                <h3 class="font-bold text-base">
                    <i class="fas fa-calendar-check text-emerald-600 mr-2"></i> Appointment Mendatang
                </h3>
                <span class="text-xs text-gray-400 bg-gray-100 px-2 py-1 rounded-full">
                    <?php echo e($upcoming->count()); ?> appointment
                </span>
            </div>
            <div class="space-y-3">
                <?php $__currentLoopData = $upcoming; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $apt): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="appointment-card bg-white rounded-xl p-4 border-l-4 shadow-sm hover:shadow-md transition-all"
                        style="border-left-color: var(--color-emerald)">
                        <div class="flex flex-wrap justify-between items-start gap-3">
                            <div class="flex-1">
                                <div class="flex items-center gap-2 mb-2 flex-wrap">
                                    <span class="font-mono text-xs bg-gray-100 px-2 py-1 rounded">
                                        <i class="fas fa-ticket-alt mr-1"></i> <?php echo e($apt->booking_code); ?>

                                    </span>
                                    <?php
                                        $sc = match ($apt->status) {
                                            'confirmed' => 'bg-blue-100 text-blue-700',
                                            'in_progress' => 'bg-yellow-100 text-yellow-700',
                                            default => 'bg-gray-100 text-gray-600',
                                        };
                                        $sl = match ($apt->status) {
                                            'confirmed' => 'Confirmed',
                                            'in_progress' => 'Berlangsung',
                                            default => 'Pending',
                                        };
                                    ?>
                                    <span class="text-xs px-2 py-1 rounded-full <?php echo e($sc); ?>">
                                        <i
                                            class="fas <?php echo e($apt->status === 'confirmed' ? 'fa-check-circle' : ($apt->status === 'in_progress' ? 'fa-hourglass-half' : 'fa-clock')); ?> mr-1"></i>
                                        <?php echo e($sl); ?>

                                    </span>

                                    <?php if($apt->payment): ?>
                                        <?php
                                            $pc = match ($apt->payment->status) {
                                                'paid' => 'bg-green-100 text-green-700',
                                                'pending' => 'bg-yellow-100 text-yellow-700',
                                                default => 'bg-gray-100 text-gray-600',
                                            };
                                        ?>
                                        <span class="text-xs px-2 py-1 rounded-full <?php echo e($pc); ?>">
                                            <i class="fas fa-money-bill-wave mr-1"></i> DP
                                            <?php echo e(ucfirst($apt->payment->status)); ?>

                                        </span>
                                    <?php endif; ?>
                                </div>

                                <div class="flex items-center gap-2 mb-1">
                                    <p class="font-semibold text-gray-800"><?php echo e($apt->patient->patient_name); ?></p>
                                </div>

                                <div class="flex flex-wrap gap-x-3 gap-y-1 text-xs text-gray-500">
                                    <span><i class="fas fa-syringe mr-1"></i> <?php echo e($apt->method_label); ?></span>
                                    <span><i class="fas fa-user-md mr-1"></i> <?php echo e($apt->doctor->name); ?></span>
                                    <span><i class="fas fa-building mr-1"></i> <?php echo e($apt->branch->name); ?></span>
                                </div>
                            </div>

                            <div class="text-right flex-shrink-0">
                                <div class="bg-emerald-50 rounded-lg px-3 py-2 text-center min-w-[100px]">
                                    <p class="font-bold text-sm text-emerald-700">
                                        <?php echo e($apt->appointment_date->translatedFormat('d M Y')); ?>

                                    </p>
                                    <p class="text-xs text-gray-500">
                                         <?php echo e(substr($apt->appointment_time, 0, 5)); ?> WIB
                                    </p>
                                    <p class="text-xs font-bold mt-1 text-emerald-600">
                                         Antrian #<?php echo e($apt->queue_number); ?>

                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="mt-3 pt-3 border-t border-gray-100 flex justify-between items-center flex-wrap gap-2">
                            <div class="flex gap-3 text-xs">
                                <div class="text-gray-500">
                                    Total:
                                    <strong class="text-gray-700">Rp
                                        <?php echo e(number_format($apt->total_price, 0, ',', '.')); ?></strong>
                                </div>
                                <div class="text-gray-500">
                                    Sisa:
                                    <strong class="text-emerald-600">Rp
                                        <?php echo e(number_format($apt->total_price - $apt->dp_amount, 0, ',', '.')); ?></strong>
                                </div>
                            </div>
                            <a href="<?php echo e(route('user.appointment.detail', $apt)); ?>"
                                class="text-xs font-semibold text-emerald-600 hover:text-emerald-700 transition-colors">
                                Lihat Detail <i class="fas fa-arrow-right ml-1"></i>
                            </a>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    <?php endif; ?>

    
    <div>
        <div class="flex justify-between items-center mb-4 flex-wrap gap-2">
            <h3 class="font-bold text-base">
                <i class="fas fa-history text-gray-500 mr-2"></i> Riwayat Appointment
            </h3>
            <div class="flex gap-2">
                <?php if($history->total() > 0): ?>
                <a href="<?php echo e(route('user.medical-record.download')); ?>"
                   class="inline-flex items-center gap-1 text-xs font-semibold bg-emerald-100 text-emerald-700 px-3 py-1.5 rounded-lg hover:bg-emerald-200 transition-all">
                    <i class="fas fa-file-pdf"></i> Rekam Medis (PDF)
                </a>
                <?php endif; ?>
                <?php if($history->total() > 0): ?>
                    <span class="text-xs text-gray-400 bg-gray-100 px-2 py-1 rounded-full">
                        <?php echo e($history->total()); ?> appointment
                    </span>
                <?php endif; ?>
            </div>
        </div>

        <div class="mb-4">
            <form action="<?php echo e(route('user.dashboard')); ?>" method="GET" class="flex items-center gap-2">
                <input type="text" name="search" placeholder="Cari booking code, nama pasien..." value="<?php echo e(request('search')); ?>"
                       class="form-input w-full md:w-auto flex-1 rounded-full border-gray-300 shadow-sm focus:border-emerald-300 focus:ring focus:ring-emerald-200 focus:ring-opacity-50 text-sm">
                <button type="submit" class="btn-primary rounded-full px-4 py-2 text-sm">
                    <i class="fas fa-search"></i> Cari
                </button>
                <?php if(request('search')): ?>
                    <a href="<?php echo e(route('user.dashboard')); ?>" class="btn-light rounded-full px-4 py-2 text-sm">
                        <i class="fas fa-times"></i> Reset
                    </a>
                <?php endif; ?>
            </form>
        </div>

        <?php if($history->count() === 0 && $upcoming->count() === 0): ?>
            <div class="bg-white rounded-xl p-12 text-center border border-gray-100">
                <div class="w-20 h-20 mx-auto mb-4 rounded-full bg-gray-100 flex items-center justify-center">
                    <i class="fas fa-calendar-times text-4xl text-gray-400"></i>
                </div>
                <h3 class="font-bold text-lg text-gray-800 mb-2">Belum Ada Appointment</h3>
                <p class="text-sm text-gray-400 mb-6">
                    Anda belum pernah melakukan booking.
                </p>
                <a href="<?php echo e(route('booking.index')); ?>" class="btn-primary px-6 py-2.5 inline-flex items-center gap-2">
                    <i class="fas fa-calendar-plus"></i> Booking Pertama Saya
                </a>
            </div>
        <?php elseif($history->count() === 0): ?>
            <div class="bg-white rounded-xl p-8 text-center text-gray-400 border border-gray-100">
                <i class="fas fa-inbox text-4xl mb-2 block"></i>
                <p>Belum ada riwayat appointment yang selesai atau dibatalkan.</p>
            </div>
        <?php else: ?>
            <div class="bg-white rounded-xl border border-gray-100 overflow-hidden shadow-sm">
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-gray-50 text-xs text-gray-500 uppercase tracking-wider">
                            <tr>
                                <th class="px-4 py-3 text-left"><i class="fas fa-qrcode mr-1"></i> No. Booking</th>
                                <th class="px-4 py-3 text-left"><i class="fas fa-child mr-1"></i> Nama Anak</th>
                                <th class="px-4 py-3 text-left"><i class="far fa-calendar-alt mr-1"></i> Tanggal</th>
                                <th class="px-4 py-3 text-left"><i class="fas fa-syringe mr-1"></i> Metode</th>
                                <th class="px-4 py-3 text-left"><i class="fas fa-tag mr-1"></i> Total</th>
                                <th class="px-4 py-3 text-left"><i class="fas fa-chart-line mr-1"></i> Status</th>
                                <th class="px-4 py-3 text-left"><i class="fas fa-cog mr-1"></i> Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            <?php $__currentLoopData = $history; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $apt): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr class="hover:bg-gray-50 transition cursor-pointer"
                                    onclick="window.location='<?php echo e(route('user.appointment.detail', $apt)); ?>'">
                                    <td class="px-4 py-3 font-mono text-xs font-semibold text-gray-600">
                                        <i class="fas fa-ticket-alt text-gray-400 mr-1"></i> <?php echo e($apt->booking_code); ?>

                                    </td>
                                    <td class="px-4 py-3">
                                        <div class="flex items-center gap-2">
                                            <div
                                                class="w-6 h-6 rounded-full bg-emerald-100 flex items-center justify-center">
                                                <i class="fas fa-user text-emerald-600 text-xs"></i>
                                            </div>
                                            <span class="font-medium"><?php echo e($apt->patient->patient_name); ?></span>
                                        </div>
                                    </td>
                                    <td class="px-4 py-3 text-gray-600">
                                        <i class="far fa-calendar text-gray-400 mr-1"></i>
                                        <?php echo e($apt->appointment_date->format('d M Y')); ?>

                                    </td>
                                    <td class="px-4 py-3">
                                        <span class="bg-gray-100 px-2 py-1 rounded text-xs">
                                            <i class="fas fa-syringe mr-1"></i> <?php echo e($apt->method_label); ?>

                                        </span>
                                    </td>
                                    <td class="px-4 py-3 font-semibold text-gray-700">
                                        <i class="fas fa-money-bill text-gray-400 mr-1"></i> Rp
                                        <?php echo e(number_format($apt->total_price, 0, ',', '.')); ?>

                                    </td>
                                    <td class="px-4 py-3">
                                        <?php
                                            $sc = match ($apt->status) {
                                                'done' => 'bg-green-100 text-green-700',
                                                'cancelled' => 'bg-red-100 text-red-700',
                                                default => 'bg-gray-100 text-gray-600',
                                            };
                                            $icon = match ($apt->status) {
                                                'done' => 'fa-check-circle',
                                                'cancelled' => 'fa-ban',
                                                default => 'fa-hourglass-half',
                                            };
                                            $sl = match ($apt->status) {
                                                'done' => 'Selesai',
                                                'cancelled' => 'Dibatalkan',
                                                default => ucfirst($apt->status),
                                            };
                                        ?>
                                        <span class="text-xs px-2 py-1 rounded-full <?php echo e($sc); ?>">
                                            <i class="fas <?php echo e($icon); ?> mr-1"></i> <?php echo e($sl); ?>

                                        </span>
                                    </td>
                                    <td class="px-4 py-3">
                                        <a href="<?php echo e(route('user.appointment.detail', $apt)); ?>"
                                            class="text-emerald-600 hover:text-emerald-700 transition-colors font-medium text-xs">
                                            Detail <i class="fas fa-arrow-right ml-1"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <?php if($history->hasPages()): ?>
                <div class="mt-4">
                    <?php echo e($history->appends(request()->query())->links('vendor.pagination.tailwind')); ?>

                </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.user', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\circumcare\resources\views/user/dashboard.blade.php ENDPATH**/ ?>