@extends('layouts.admin')
@section('title', 'Profil Admin')
@section('page_title', 'Profil & Keamanan')

@section('content')

    <style>
        .profile-card {
            transition: all 0.3s ease;
        }

        .profile-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
        }

        .avatar-wrapper {
            background: linear-gradient(135deg, #0d7a5f, #0a5e4a);
        }

        .form-input:focus {
            border-color: #0d7a5f;
            box-shadow: 0 0 0 3px rgba(13, 122, 95, 0.1);
        }

        .password-wrapper {
            position: relative;
        }

        .toggle-password {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            user-select: none;
            font-size: 1rem;
            background: transparent;
            border: none;
            padding: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s ease;
            color: #9ca3af;
        }

        .toggle-password:hover {
            color: var(--color-emerald);
        }

        .form-input {
            padding-right: 40px;
        }

        .disabled-input {
            background-color: #f3f4f6;
            cursor: not-allowed;
            color: #6b7280;
        }

        .info-item {
            transition: all 0.2s ease;
        }

        .info-item:hover {
            background-color: #f9fafb;
            transform: translateX(4px);
        }
    </style>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- KOLOM KIRI - Profile Info & Stats --}}
        <div class="lg:col-span-1 space-y-5">

            {{-- Profile Card --}}
            <div class="profile-card bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden sticky top-6">
                <div class="bg-gradient-to-r from-emerald-600 to-emerald-700 px-6 py-8 text-center">
                    <div
                        class="avatar-wrapper w-28 h-28 rounded-full flex items-center justify-center text-white text-4xl font-bold mx-auto mb-4 shadow-lg ring-4 ring-white/20">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                    <h3 class="font-bold text-xl text-white">{{ auth()->user()->name }}</h3>
                    <p class="text-sm text-white/80 flex items-center justify-center gap-1 mt-1">
                        <i class="fas fa-envelope"></i> {{ auth()->user()->email }}
                    </p>
                    <div
                        class="inline-flex items-center gap-1 mt-3 px-3 py-1 rounded-full text-xs font-semibold bg-white/20 text-white">
                        <i class="fas fa-shield-alt"></i> {{ ucwords(str_replace('_', ' ', auth()->user()->role)) }}
                    </div>
                </div>

                <div class="p-5 space-y-3">
                    <div class="info-item flex items-center gap-3 p-2 rounded-lg">
                        <div class="w-8 h-8 rounded-full bg-emerald-100 flex items-center justify-center">
                            <i class="fas fa-calendar-alt text-emerald-600 text-sm"></i>
                        </div>
                        <div>
                            <p class="text-xs text-gray-400">Akun Terdaftar</p>
                            <p class="text-sm font-medium text-gray-700">
                                {{ auth()->user()->created_at->translatedFormat('d F Y') }}</p>
                        </div>
                    </div>
                    <div class="info-item flex items-center gap-3 p-2 rounded-lg">
                        <div class="w-8 h-8 rounded-full bg-emerald-100 flex items-center justify-center">
                            <i class="fas fa-clock text-emerald-600 text-sm"></i>
                        </div>
                        <div>
                            <p class="text-xs text-gray-400">Terakhir Update</p>
                            <p class="text-sm font-medium text-gray-700">{{ auth()->user()->updated_at->diffForHumans() }}
                            </p>
                        </div>
                    </div>
                    <div class="info-item flex items-center gap-3 p-2 rounded-lg">
                        <div class="w-8 h-8 rounded-full bg-emerald-100 flex items-center justify-center">
                            <i class="fas fa-sign-in-alt text-emerald-600 text-sm"></i>
                        </div>
                        <div>
                            <p class="text-xs text-gray-400">Terakhir Login</p>
                            <p class="text-sm font-medium text-gray-700">
                                {{ auth()->user()->last_login_at
                                    ? \Carbon\Carbon::parse(auth()->user()->last_login_at)->diffForHumans()
                                    : 'Belum ada aktivitas' }}
                            </p>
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

        {{-- KOLOM KANAN - Edit Forms --}}
        <div class="lg:col-span-2 space-y-6">

            {{-- Edit Profil --}}
            <div class="profile-card bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100 bg-gradient-to-r from-gray-50 to-white">
                    <h3 class="font-bold text-base text-gray-800 flex items-center gap-2">
                        <i class="fas fa-user-edit text-emerald-600"></i> Edit Profil
                    </h3>
                    <p class="text-xs text-gray-500 mt-1">Perbarui informasi akun Anda</p>
                </div>

                <div class="p-6">
                    <form action="{{ route('admin.profile.update') }}" method="POST" class="space-y-5">
                        @csrf @method('PUT')

                        <div>
                            <label class="form-label text-gray-600 text-xs font-semibold uppercase tracking-wide">
                                <i class="fas fa-user text-emerald-600 mr-1"></i> Nama Lengkap
                            </label>
                            <input type="text" name="name" value="{{ old('name', auth()->user()->name) }}"
                                class="form-input w-full focus:ring-2 focus:ring-emerald-500/20 @error('name') border-red-500 @enderror"
                                required>
                            @error('name')
                                <p class="text-red-500 text-xs mt-1"><i class="fas fa-exclamation-circle"></i>
                                    {{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="form-label text-gray-600 text-xs font-semibold uppercase tracking-wide">
                                <i class="fas fa-envelope text-emerald-600 mr-1"></i> Email
                            </label>
                            <input type="email" name="email" value="{{ old('email', auth()->user()->email) }}"
                                class="form-input w-full focus:ring-2 focus:ring-emerald-500/20 @error('email') border-red-500 @enderror"
                                required>
                            @error('email')
                                <p class="text-red-500 text-xs mt-1"><i class="fas fa-exclamation-circle"></i>
                                    {{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="form-label text-gray-600 text-xs font-semibold uppercase tracking-wide">
                                <i class="fas fa-tag text-emerald-600 mr-1"></i> Role
                            </label>
                            <div class="relative">
                                <input type="text" value="{{ ucwords(str_replace('_', ' ', auth()->user()->role)) }}"
                                    class="form-input w-full disabled-input bg-gray-50 text-gray-500 cursor-not-allowed"
                                    disabled>
                                <div class="absolute right-3 top-1/2 -translate-y-1/2">
                                    <i class="fas fa-lock text-gray-400 text-xs"></i>
                                </div>
                            </div>
                        </div>

                        <div class="pt-2">
                            <button type="submit"
                                class="inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white px-6 py-2.5 rounded-lg font-semibold transition-all shadow-sm hover:shadow-md">
                                <i class="fas fa-save"></i> Simpan Profil
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            {{-- Ganti Password --}}
            <div class="profile-card bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100 bg-gradient-to-r from-gray-50 to-white">
                    <h3 class="font-bold text-base text-gray-800 flex items-center gap-2">
                        <i class="fas fa-lock text-emerald-600"></i> Ganti Password
                    </h3>
                    <p class="text-xs text-gray-500 mt-1">Perbarui password untuk keamanan akun Anda</p>
                </div>

                <div class="p-6">
                    <form action="{{ route('admin.profile.password') }}" method="POST" class="space-y-5">
                        @csrf @method('PUT')

                        <div>
                            <label class="form-label text-gray-600 text-xs font-semibold uppercase tracking-wide">
                                <i class="fas fa-key text-emerald-600 mr-1"></i> Password Saat Ini
                            </label>
                            <div class="password-wrapper">
                                <input type="password" name="current_password" id="current_password"
                                    class="form-input w-full focus:ring-2 focus:ring-emerald-500/20 @error('current_password') border-red-500 @enderror"
                                    placeholder="Masukkan password saat ini" required>
                                <button type="button" class="toggle-password" onclick="togglePassword('current_password')">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                            @error('current_password')
                                <p class="text-red-500 text-xs mt-1"><i class="fas fa-exclamation-circle"></i>
                                    {{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="form-label text-gray-600 text-xs font-semibold uppercase tracking-wide">
                                <i class="fas fa-lock text-emerald-600 mr-1"></i> Password Baru
                            </label>
                            <div class="password-wrapper">
                                <input type="password" name="password" id="new_password"
                                    class="form-input w-full focus:ring-2 focus:ring-emerald-500/20 @error('password') border-red-500 @enderror"
                                    placeholder="Minimal 8 karakter" required>
                                <button type="button" class="toggle-password" onclick="togglePassword('new_password')">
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
                            @error('password')
                                <p class="text-red-500 text-xs mt-1"><i class="fas fa-exclamation-circle"></i>
                                    {{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="form-label text-gray-600 text-xs font-semibold uppercase tracking-wide">
                                <i class="fas fa-check-circle text-emerald-600 mr-1"></i> Konfirmasi Password Baru
                            </label>
                            <div class="password-wrapper">
                                <input type="password" name="password_confirmation" id="confirm_password"
                                    class="form-input w-full focus:ring-2 focus:ring-emerald-500/20"
                                    placeholder="Ulangi password baru" required>
                                <button type="button" class="toggle-password"
                                    onclick="togglePassword('confirm_password')">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                        </div>

                        <div class="pt-2">
                            <button type="submit"
                                class="inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white px-6 py-2.5 rounded-lg font-semibold transition-all shadow-sm hover:shadow-md">
                                <i class="fas fa-key"></i> Ubah Password
                            </button>
                        </div>
                    </form>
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

        // Prevent form submission on Enter key in toggle buttons
        document.querySelectorAll('.toggle-password').forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
            });
        });
    </script>

@endsection
