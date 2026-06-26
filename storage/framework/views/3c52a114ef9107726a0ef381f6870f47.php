
<?php $__env->startSection('title', 'Profil Saya'); ?>

<?php $__env->startSection('content'); ?>

    <style>
        .profile-card {
            transition: all 0.3s ease;
        }

        .profile-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.08);
        }

        .form-input-focus {
            transition: all 0.2s ease;
        }

        .avatar-placeholder {
            background: linear-gradient(135deg, var(--color-emerald), var(--color-emerald-dark));
        }

        .info-item {
            transition: background-color 0.2s ease;
        }

        .info-item:hover {
            background-color: #f9fafb;
        }
    </style>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        
        <div class="lg:col-span-1 space-y-6">

            
            <div class="profile-card bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden sticky top-6">
                <div class="text-center p-6 border-b border-gray-100 bg-gradient-to-b from-gray-50 to-white">
                    <div
                        class="avatar-placeholder w-24 h-24 rounded-full flex items-center justify-center text-white text-3xl font-bold shadow-lg mx-auto mb-3">
                        <?php echo e(strtoupper(substr(auth()->user()->name, 0, 1))); ?>

                    </div>
                    <h3 class="font-bold text-lg text-gray-800"><?php echo e(auth()->user()->name); ?></h3>
                    <p class="text-xs text-gray-500 mt-1">
                        <i class="fas fa-envelope"></i> <?php echo e(auth()->user()->email); ?>

                    </p>
                    <div class="inline-flex items-center gap-1 mt-2 px-2 py-1 bg-emerald-100 rounded-full">
                        <i class="fas fa-check-circle text-emerald-600 text-xs"></i>
                        <span class="text-xs text-emerald-700 font-medium">Akun Terverifikasi</span>
                    </div>
                </div>

                <div class="p-5 space-y-3">
                    <div class="info-item flex items-center gap-3 p-2 rounded-lg">
                        <div class="w-8 h-8 rounded-lg bg-emerald-50 flex items-center justify-center">
                            <i class="fas fa-phone-alt text-emerald-600 text-sm"></i>
                        </div>
                        <div>
                            <p class="text-xs text-gray-400">WhatsApp</p>
                            <p class="text-sm font-medium text-gray-700"><?php echo e(auth()->user()->phone ?? 'Belum diisi'); ?></p>
                        </div>
                    </div>

                    <div class="info-item flex items-center gap-3 p-2 rounded-lg">
                        <div class="w-8 h-8 rounded-lg bg-emerald-50 flex items-center justify-center">
                            <i class="fas fa-calendar-alt text-emerald-600 text-sm"></i>
                        </div>
                        <div>
                            <p class="text-xs text-gray-400">Bergabung Sejak</p>
                            <p class="text-sm font-medium text-gray-700">
                                <?php echo e(auth()->user()->created_at->translatedFormat('d F Y')); ?></p>
                        </div>
                    </div>
                </div>

                <div class="p-5 border-t border-gray-100 bg-gray-50">
                    <div class="flex items-center gap-2 text-xs text-gray-500">
                        <i class="fas fa-shield-alt text-emerald-600"></i>
                        <span>Keamanan akun Anda terlindungi</span>
                    </div>
                </div>
            </div>
        </div>

        
        <div class="lg:col-span-2 space-y-6">

            
            <div class="profile-card bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100 bg-gradient-to-r from-gray-50 to-white">
                    <h3 class="font-bold text-base">
                        <i class="fas fa-user-edit text-emerald-600 mr-2"></i> Edit Profil
                    </h3>
                    <p class="text-xs text-gray-500 mt-1">Perbarui informasi pribadi Anda</p>
                </div>

                <div class="p-6">
                    <form action="<?php echo e(route('user.profile.update')); ?>" method="POST" class="space-y-5">
                        <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>

                        <div>
                            <label class="form-label">
                                <i class="fas fa-user mr-1 text-gray-400"></i> Nama Lengkap
                            </label>
                            <input type="text" name="name" value="<?php echo e(old('name', auth()->user()->name)); ?>"
                                class="form-input form-input-focus w-full <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-400 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                placeholder="Masukkan nama lengkap Anda" required>
                            <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <p class="text-red-500 text-xs mt-1"><i class="fas fa-exclamation-circle"></i>
                                    <?php echo e($message); ?></p>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        <div>
                            <label class="form-label">
                                <i class="fas fa-envelope mr-1 text-gray-400"></i> Email
                            </label>
                            <input type="email" name="email" value="<?php echo e(old('email', auth()->user()->email)); ?>"
                                class="form-input form-input-focus w-full <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-400 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                placeholder="email@contoh.com" required>
                            <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <p class="text-red-500 text-xs mt-1"><i class="fas fa-exclamation-circle"></i>
                                    <?php echo e($message); ?></p>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        <div>
                            <label class="form-label">
                                <i class="fab fa-whatsapp mr-1 text-gray-400"></i> Nomor WhatsApp
                            </label>
                            <div class="relative">
                                <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400">+62</span>
                                <input type="tel" name="phone" value="<?php echo e(old('phone', auth()->user()->phone)); ?>"
                                    class="form-input form-input-focus w-full pl-12 <?php $__errorArgs = ['phone'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-400 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                    placeholder="81234567890">
                            </div>
                            <p class="text-xs text-gray-400 mt-1">
                                <i class="fas fa-info-circle"></i> Gunakan format tanpa 0, contoh: 81234567890
                            </p>
                            <?php $__errorArgs = ['phone'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <p class="text-red-500 text-xs mt-1"><i class="fas fa-exclamation-circle"></i>
                                    <?php echo e($message); ?></p>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        <div class="pt-3">
                            <button type="submit"
                                class="inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white px-6 py-2.5 rounded-lg font-semibold transition-all duration-300 shadow-sm hover:shadow-md">
                                <i class="fas fa-save"></i> Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            
            <div class="profile-card bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100 bg-gradient-to-r from-gray-50 to-white">
                    <h3 class="font-bold text-base">
                        <i class="fas fa-lock text-emerald-600 mr-2"></i> Ubah Password
                    </h3>
                    <p class="text-xs text-gray-500 mt-1">Perbarui password untuk keamanan akun Anda</p>
                </div>

                <div class="p-6">
                    <form action="<?php echo e(route('user.profile.password')); ?>" method="POST" class="space-y-5">
                        <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>

                        <div>
                            <label class="form-label">
                                <i class="fas fa-key mr-1 text-gray-400"></i> Password Saat Ini
                            </label>
                            <div class="password-wrapper relative">
                                <input type="password" name="current_password" id="current_password"
                                    class="form-input form-input-focus w-full pr-10 <?php $__errorArgs = ['current_password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-400 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                    placeholder="Masukkan password saat ini" required>
                                <button type="button"
                                    class="toggle-password absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-emerald-600 transition-colors"
                                    onclick="togglePassword('current_password')">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                            <?php $__errorArgs = ['current_password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <p class="text-red-500 text-xs mt-1"><i class="fas fa-exclamation-circle"></i>
                                    <?php echo e($message); ?></p>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        <div>
                            <label class="form-label">
                                <i class="fas fa-lock mr-1 text-gray-400"></i> Password Baru
                            </label>
                            <div class="password-wrapper relative">
                                <input type="password" name="password" id="new_password"
                                    class="form-input form-input-focus w-full pr-10 <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-400 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                    placeholder="Minimal 8 karakter" required>
                                <button type="button"
                                    class="toggle-password absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-emerald-600 transition-colors"
                                    onclick="togglePassword('new_password')">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                            <div class="password-strength mt-2" id="password-strength" style="display: none;">
                                <div class="flex items-center gap-2">
                                    <div class="flex-1 h-1 rounded-full bg-gray-200 overflow-hidden">
                                        <div id="strength-bar" class="h-full transition-all duration-300"
                                            style="width: 0%;"></div>
                                    </div>
                                    <span id="strength-text" class="text-xs font-medium"></span>
                                </div>
                            </div>
                            <p class="text-xs text-gray-400 mt-1">
                                <i class="fas fa-info-circle"></i> Password minimal 8 karakter, kombinasi huruf dan angka
                            </p>
                            <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <p class="text-red-500 text-xs mt-1"><i class="fas fa-exclamation-circle"></i>
                                    <?php echo e($message); ?></p>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        <div>
                            <label class="form-label">
                                <i class="fas fa-check-circle mr-1 text-gray-400"></i> Konfirmasi Password Baru
                            </label>
                            <div class="password-wrapper relative">
                                <input type="password" name="password_confirmation" id="confirm_password"
                                    class="form-input form-input-focus w-full pr-10" placeholder="Ulangi password baru"
                                    required>
                                <button type="button"
                                    class="toggle-password absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-emerald-600 transition-colors"
                                    onclick="togglePassword('confirm_password')">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                        </div>

                        <div class="pt-3">
                            <button type="submit"
                                class="inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white px-6 py-2.5 rounded-lg font-semibold transition-all duration-300 shadow-sm hover:shadow-md">
                                <i class="fas fa-key"></i> Ubah Password
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100 bg-gradient-to-r from-gray-50 to-white">
                    <h3 class="font-bold text-base">
                        <i class="fas fa-history text-emerald-600 mr-2"></i> Aktivitas Terbaru
                    </h3>
                </div>
                <div class="p-6">
                    <div class="space-y-3">
                        <div class="flex items-center gap-3 text-sm">
                            <div class="w-2 h-2 rounded-full bg-emerald-500"></div>
                            <span class="text-gray-600">Terakhir login:
                                <?php echo e(auth()->user()->last_login_at ? \Carbon\Carbon::parse(auth()->user()->last_login_at)->diffForHumans() : 'Belum ada aktivitas'); ?></span>
                        </div>
                        <div class="flex items-center gap-3 text-sm">
                            <div class="w-2 h-2 rounded-full bg-emerald-500"></div>
                            <span class="text-gray-600">Profil terakhir diperbarui:
                                <?php echo e(auth()->user()->updated_at->diffForHumans()); ?></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Toggle password visibility
        function togglePassword(fieldId) {
            const field = document.getElementById(fieldId);
            const icon = field.parentElement.querySelector('.toggle-password i');

            if (field.type === 'password') {
                field.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                field.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }

        // Password strength checker
        const passwordField = document.getElementById('new_password');
        if (passwordField) {
            const strengthDiv = document.getElementById('password-strength');
            const strengthBar = document.getElementById('strength-bar');
            const strengthText = document.getElementById('strength-text');

            passwordField.addEventListener('input', function() {
                const password = this.value;

                if (password.length === 0) {
                    strengthDiv.style.display = 'none';
                    return;
                }

                strengthDiv.style.display = 'block';

                let strength = 0;
                let message = '';
                let color = '';

                if (password.length >= 8) strength++;
                if (password.length >= 12) strength++;
                if (/\d/.test(password)) strength++;
                if (/[A-Z]/.test(password)) strength++;
                if (/[a-z]/.test(password)) strength++;
                if (/[!@#$%^&*(),.?":{}|<>]/.test(password)) strength++;

                let percentage;
                if (strength <= 2) {
                    message = 'Lemah';
                    color = '#ef4444';
                    percentage = 33;
                } else if (strength <= 4) {
                    message = 'Sedang';
                    color = '#f59e0b';
                    percentage = 66;
                } else {
                    message = 'Kuat';
                    color = '#10b981';
                    percentage = 100;
                }

                strengthBar.style.width = percentage + '%';
                strengthBar.style.backgroundColor = color;
                strengthText.textContent = message;
                strengthText.style.color = color;
            });
        }
    </script>

    <style>
        .password-wrapper {
            position: relative;
        }

        .toggle-password {
            cursor: pointer;
            background: transparent;
            border: none;
            padding: 0;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .form-input {
            padding-right: 40px;
        }
    </style>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.user', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\circumcare\resources\views/user/profile.blade.php ENDPATH**/ ?>