<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login – CircumCare</title>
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

<body class="min-h-screen flex items-center justify-center p-4"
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
                <h2 class="text-2xl mb-1">Masuk ke Akun</h2>
                <p class="text-sm text-gray-400">Silakan masukkan email dan password Anda</p>
            </div>

            {{-- Flash Messages --}}
            @if (session('error'))
                <div
                    class="bg-red-50 border border-red-200 text-red-700 rounded-xl px-4 py-3 text-sm mb-5 flex items-center gap-2">
                    <i class="fas fa-exclamation-triangle"></i> {{ session('error') }}
                </div>
            @endif

            @if (session('info'))
                <div class="rounded-xl px-4 py-3 text-sm mb-5 flex items-center gap-2"
                    style="background-color: var(--color-emerald-pale); color: var(--color-emerald)">
                    <i class="fas fa-info-circle"></i> {{ session('info') }}
                </div>
            @endif

            @if (session('success'))
                <div class="rounded-xl px-4 py-3 text-sm mb-5 flex items-center gap-2"
                    style="background-color: var(--color-emerald-pale); color: var(--color-emerald)">
                    <i class="fas fa-check-circle"></i> {{ session('success') }}
                </div>
            @endif

            {{-- Form --}}
            <form action="{{ route('user.login.post') }}" method="POST" class="space-y-5">
                @csrf
                <div>
                    <label class="form-label">
                        <i class="fas fa-envelope fa-fw"></i> Email
                    </label>
                    <input type="email" name="email" value="{{ old('email') }}"
                        class="form-input @error('email') border-red-400 @enderror" placeholder="email@contoh.com"
                        required autofocus>
                    @error('email')
                        <p class="text-red-500 text-xs mt-1"><i class="fas fa-exclamation-circle"></i> {{ $message }}
                        </p>
                    @enderror
                </div>

                <div>
                    <label class="form-label">
                        <i class="fas fa-lock fa-fw"></i> Password
                    </label>
                    <div class="password-wrapper">
                        <input type="password" name="password" id="password"
                            class="form-input @error('password') border-red-400 @enderror" placeholder="••••••••"
                            required>
                        <button type="button" class="toggle-password" onclick="togglePassword()">
                            <i class="eye-icon fas fa-eye"></i>
                        </button>
                    </div>
                    @error('password')
                        <p class="text-red-500 text-xs mt-1"><i class="fas fa-exclamation-circle"></i> {{ $message }}
                        </p>
                    @enderror
                </div>

                <div class="flex items-center justify-between">
                    <label class="flex items-center gap-2 text-sm cursor-pointer">
                        <input type="checkbox" name="remember" class="rounded border-gray-300">
                        <span class="text-gray-600"> Ingat saya</span>
                    </label>
                    <a href="{{ route('user.password.forgot') }}" class="text-xs text-emerald hover:underline">
                        <i class="fas fa-key"></i> Lupa password?
                    </a>
                </div>

                <button type="submit" class="btn-primary w-full justify-center py-3">
                    <i class="fas fa-sign-in-alt"></i> Masuk
                </button>
            </form>

            <div class="mt-6 pt-5 border-t border-gray-100 text-center">
                <p class="text-sm text-gray-400">
                    Belum punya akun?
                    <a href="{{ route('user.register') }}" class="font-semibold hover:underline"
                        style="color: var(--color-emerald)">
                        Daftar sekarang
                    </a>
                </p>
                <a href="{{ route('landing') }}" class="text-xs text-gray-400 hover:text-emerald transition">
                    <i class="fas fa-arrow-left"></i> Kembali ke Beranda
                </a>
            </div>
        </div>
    </div>

    <script>
        function togglePassword() {
            const passwordField = document.getElementById('password');
            const eyeIcon = document.querySelector('.eye-icon');

            if (passwordField.type === 'password') {
                passwordField.type = 'text';
                eyeIcon.classList.remove('fa-eye');
                eyeIcon.classList.add('fa-eye-slash');
                eyeIcon.style.opacity = '0.7';
            } else {
                passwordField.type = 'password';
                eyeIcon.classList.remove('fa-eye-slash');
                eyeIcon.classList.add('fa-eye');
                eyeIcon.style.opacity = '1';
            }
        }

        // Prevent form submission when pressing Enter on toggle button
        document.querySelectorAll('.toggle-password').forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
            });
        });

        // Optional: Show password strength indicator (visual feedback)
        const passwordField = document.getElementById('password');
        if (passwordField) {
            passwordField.addEventListener('input', function() {
                const strength = this.value.length;
                if (strength > 0 && strength < 6) {
                    this.style.borderColor = '#ef4444';
                } else if (strength >= 6 && strength < 10) {
                    this.style.borderColor = '#f59e0b';
                } else if (strength >= 10) {
                    this.style.borderColor = '#10b981';
                } else {
                    this.style.borderColor = '#e5e7eb';
                }
            });

            passwordField.addEventListener('blur', function() {
                this.style.borderColor = '#e5e7eb';
            });
        }
    </script>
</body>

</html>
