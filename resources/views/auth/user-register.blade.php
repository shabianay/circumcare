<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun – CircumCare</title>
    <link
        href="https://fonts.googleapis.com/css2?family=DM+Serif+Display:ital@0;1&family=DM+Sans:wght@400;500;600&display=swap"
        rel="stylesheet">
    
    {{-- Font Awesome 6 (Free) --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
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
            font-size: 1.1rem;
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
        
        .fa-fw {
            width: 1.25em;
            text-align: center;
        }
    </style>
</head>

<body class="min-h-screen flex items-center justify-center p-4 py-10"
    style="background: linear-gradient(135deg, var(--color-emerald-dark), var(--color-emerald))">

    <div class="w-full max-w-md">

        {{-- Logo --}}
        <div class="text-center mb-6">
            <a href="{{ route('landing') }}" class="inline-flex items-center gap-2 text-white no-underline">
                <div class="w-10 h-10 rounded-xl bg-white/20 flex items-center justify-center">
                    <svg class="w-6 h-6 fill-white" viewBox="0 0 24 24">
                        <path
                            d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z" />
                    </svg>
                </div>
                <span style="font-family: var(--font-display); font-size: 1.4rem;">
                    CircumCare
                </span>
            </a>
        </div>

        {{-- Card --}}
        <div class="bg-white rounded-3xl shadow-2xl p-8">
            <div class="text-center mb-7">
                <h2 class="text-2xl mb-1">Buat Akun Baru</h2>
                <p class="text-sm text-gray-400">Daftar untuk mulai booking jadwal sunat</p>
            </div>

            @if (session('error'))
                <div class="bg-red-50 border border-red-200 text-red-700 rounded-xl px-4 py-3 text-sm mb-5 flex items-center gap-2">
                    <i class="fas fa-exclamation-triangle"></i> {{ session('error') }}
                </div>
            @endif

            <form action="{{ route('user.register.post') }}" method="POST" class="space-y-4">
                @csrf

                {{-- Nama Lengkap --}}
                <div>
                    <label class="form-label">
                        <i class="fas fa-user fa-fw"></i> Nama Lengkap <span class="text-red-400">*</span>
                    </label>
                    <input type="text" name="name" value="{{ old('name') }}"
                        class="form-input @error('name') border-red-400 @enderror" placeholder="Nama lengkap Anda"
                        required autofocus>
                    @error('name')
                        <p class="text-red-500 text-xs mt-1"><i class="fas fa-exclamation-circle"></i> {{ $message }}</p>
                    @enderror
                </div>

                {{-- Email --}}
                <div>
                    <label class="form-label">
                        <i class="fas fa-envelope fa-fw"></i> Email <span class="text-red-400">*</span>
                    </label>
                    <input type="email" name="email" value="{{ old('email') }}"
                        class="form-input @error('email') border-red-400 @enderror" placeholder="email@contoh.com"
                        required>
                    @error('email')
                        <p class="text-red-500 text-xs mt-1"><i class="fas fa-exclamation-circle"></i> {{ $message }}</p>
                    @enderror
                </div>

                {{-- WhatsApp --}}
                <div>
                    <label class="form-label">
                        <i class="fab fa-whatsapp fa-fw"></i> Nomor WhatsApp <span class="text-red-400">*</span>
                    </label>
                    <input type="tel" name="phone" value="{{ old('phone') }}"
                        class="form-input @error('phone') border-red-400 @enderror" placeholder="08xxxxxxxxxx" required>
                    @error('phone')
                        <p class="text-red-500 text-xs mt-1"><i class="fas fa-exclamation-circle"></i> {{ $message }}</p>
                    @enderror
                </div>

                {{-- Password dengan toggle --}}
                <div>
                    <label class="form-label">
                        <i class="fas fa-lock fa-fw"></i> Password <span class="text-red-400">*</span>
                    </label>
                    <div class="password-wrapper">
                        <input type="password" name="password" id="password"
                            class="form-input @error('password') border-red-400 @enderror"
                            placeholder="Minimal 8 karakter" required>
                        <button type="button" class="toggle-password" onclick="togglePassword('password')">
                            <i class="eye-icon fas fa-eye" id="password-eye-icon"></i>
                        </button>
                    </div>
                    <p class="text-xs text-gray-400 mt-1"><i class="fas fa-info-circle"></i> Password harus minimal 8 karakter</p>
                    @error('password')
                        <p class="text-red-500 text-xs mt-1"><i class="fas fa-exclamation-circle"></i> {{ $message }}</p>
                    @enderror
                </div>

                {{-- Konfirmasi Password dengan toggle --}}
                <div>
                    <label class="form-label">
                        <i class="fas fa-lock fa-fw"></i> Konfirmasi Password <span class="text-red-400">*</span>
                    </label>
                    <div class="password-wrapper">
                        <input type="password" name="password_confirmation" id="password_confirmation"
                            class="form-input" placeholder="Ulangi password" required>
                        <button type="button" class="toggle-password" onclick="togglePassword('password_confirmation')">
                            <i class="eye-icon-confirm fas fa-eye" id="confirm-password-eye-icon"></i>
                        </button>
                    </div>
                </div>

                {{-- Strength indicator --}}
                <div class="password-strength" id="password-strength" style="display: none;">
                    <div class="flex items-center gap-2 mt-1">
                        <div class="flex-1 h-1 rounded-full bg-gray-200 overflow-hidden">
                            <div id="strength-bar" class="h-full transition-all duration-300" style="width: 0%;"></div>
                        </div>
                        <span id="strength-text" class="text-xs font-medium"></span>
                    </div>
                </div>

                <div class="pt-2">
                    <button type="submit" class="btn-primary w-full justify-center py-3">
                        <i class="fas fa-user-plus"></i> Buat Akun
                    </button>
                </div>

                <p class="text-xs text-gray-400 text-center">
                    <i class="fas fa-check-circle"></i> Dengan mendaftar, Anda menyetujui
                    <a href="#" class="hover:underline" style="color: var(--color-emerald)">
                        Syarat & Ketentuan
                    </a>
                    kami.
                </p>
            </form>

            <div class="mt-5 pt-5 border-t border-gray-100 text-center">
                <p class="text-sm text-gray-400">
                    Sudah punya akun?
                    <a href="{{ route('user.login') }}" class="font-semibold hover:underline"
                        style="color: var(--color-emerald)">
                        Masuk di sini
                    </a>
                </p>
                <a href="{{ route('landing') }}" class="text-xs text-gray-400 hover:text-emerald transition">
                    <i class="fas fa-arrow-left"></i> Kembali ke Beranda
                </a>
            </div>
        </div>
    </div>

    <script>
        // Toggle password visibility function
        function togglePassword(fieldId) {
            const field = document.getElementById(fieldId);
            const eyeIcon = document.getElementById(fieldId === 'password' ? 'password-eye-icon' : 'confirm-password-eye-icon');

            if (field.type === 'password') {
                field.type = 'text';
                eyeIcon.classList.remove('fa-eye');
                eyeIcon.classList.add('fa-eye-slash');
                eyeIcon.style.opacity = '0.7';
            } else {
                field.type = 'password';
                eyeIcon.classList.remove('fa-eye-slash');
                eyeIcon.classList.add('fa-eye');
                eyeIcon.style.opacity = '1';
            }
        }

        // Password strength checker
        const passwordField = document.getElementById('password');
        const strengthDiv = document.getElementById('password-strength');
        const strengthBar = document.getElementById('strength-bar');
        const strengthText = document.getElementById('strength-text');

        if (passwordField) {
            passwordField.addEventListener('input', function() {
                const password = this.value;

                if (password.length === 0) {
                    strengthDiv.style.display = 'none';
                    return;
                }

                strengthDiv.style.display = 'block';

                // Calculate password strength
                let strength = 0;
                let message = '';
                let color = '';

                // Length check
                if (password.length >= 8) strength++;
                if (password.length >= 12) strength++;

                // Contains number
                if (/\d/.test(password)) strength++;

                // Contains uppercase
                if (/[A-Z]/.test(password)) strength++;

                // Contains lowercase
                if (/[a-z]/.test(password)) strength++;

                // Contains special character
                if (/[!@#$%^&*(),.?":{}|<>]/.test(password)) strength++;

                // Determine strength level (0-6)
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
</body>

</html>