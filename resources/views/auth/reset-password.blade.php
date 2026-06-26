<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password – CircumCare</title>
    <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display:ital@0;1&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    @vite(['resources/css/app.css','resources/js/app.js'])

    <style>
        .password-wrapper { position: relative; }
        .toggle-password {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            background: transparent;
            border: none;
            color: #9ca3af;
            transition: color 0.2s;
        }
        .toggle-password:hover { color: var(--color-emerald); }
        .strength-bar {
            height: 4px;
            border-radius: 2px;
            transition: all 0.3s ease;
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4"
      style="background: linear-gradient(135deg, var(--color-emerald-dark), var(--color-emerald))">

    <div class="w-full max-w-md">

        {{-- Logo --}}
        <div class="text-center mb-6">
            <a href="{{ route('landing') }}"
               class="inline-flex items-center gap-2 text-white no-underline">
                <div class="w-10 h-10 rounded-xl bg-white/20 flex items-center justify-center">
                    <svg class="w-6 h-6 fill-white" viewBox="0 0 24 24">
                        <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/>
                    </svg>
                </div>
                <span style="font-family: var(--font-display); font-size: 1.4rem;">CircumCare</span>
            </a>
        </div>

        <div class="bg-white rounded-3xl shadow-2xl p-8">

            <div class="text-center mb-7">
                <div class="w-16 h-16 rounded-full mx-auto mb-4 flex items-center justify-center"
                     style="background-color: var(--color-emerald-pale)">
                    <i class="fas fa-lock text-2xl" style="color: var(--color-emerald)"></i>
                </div>
                <h2 class="text-2xl mb-1">Buat Password Baru</h2>
                <p class="text-sm text-gray-400">
                    Password baru untuk akun <strong>{{ $email }}</strong>
                </p>
            </div>

            @if(session('error'))
                <div class="bg-red-50 border border-red-200 text-red-700 rounded-xl px-4 py-3 text-sm mb-5 flex items-center gap-2">
                    <i class="fas fa-exclamation-triangle"></i> {{ session('error') }}
                </div>
            @endif

            <form action="{{ route('user.password.reset.post') }}" method="POST" class="space-y-5">
                @csrf

                <input type="hidden" name="token" value="{{ $token }}">
                <input type="hidden" name="email" value="{{ $email }}">

                {{-- Password Baru --}}
                <div>
                    <label class="form-label">
                        <i class="fas fa-lock fa-fw"></i> Password Baru
                    </label>
                    <div class="password-wrapper">
                        <input type="password" name="password" id="new-password"
                               class="form-input @error('password') border-red-400 @enderror"
                               placeholder="Minimal 8 karakter"
                               required>
                        <button type="button" class="toggle-password"
                                onclick="togglePass('new-password', 'eye1')">
                            <i id="eye1" class="fas fa-eye"></i>
                        </button>
                    </div>

                    {{-- Strength indicator --}}
                    <div class="mt-2">
                        <div class="flex gap-1">
                            <div id="bar1" class="strength-bar flex-1 bg-gray-200"></div>
                            <div id="bar2" class="strength-bar flex-1 bg-gray-200"></div>
                            <div id="bar3" class="strength-bar flex-1 bg-gray-200"></div>
                            <div id="bar4" class="strength-bar flex-1 bg-gray-200"></div>
                        </div>
                        <p id="strength-text" class="text-xs text-gray-400 mt-1"></p>
                    </div>

                    @error('password')
                        <p class="text-red-500 text-xs mt-1">
                            <i class="fas fa-exclamation-circle"></i> {{ $message }}
                        </p>
                    @enderror
                </div>

                {{-- Konfirmasi Password --}}
                <div>
                    <label class="form-label">
                        <i class="fas fa-lock fa-fw"></i> Konfirmasi Password Baru
                    </label>
                    <div class="password-wrapper">
                        <input type="password" name="password_confirmation" id="confirm-password"
                               class="form-input"
                               placeholder="Ulangi password baru"
                               required>
                        <button type="button" class="toggle-password"
                                onclick="togglePass('confirm-password', 'eye2')">
                            <i id="eye2" class="fas fa-eye"></i>
                        </button>
                    </div>
                    <p id="match-text" class="text-xs mt-1 hidden"></p>
                </div>

                <button type="submit" class="btn-primary w-full justify-center py-3">
                    <i class="fas fa-check-circle"></i> Simpan Password Baru
                </button>
            </form>

            <div class="mt-5 pt-5 border-t border-gray-100 text-center">
                <a href="{{ route('user.login') }}"
                   class="text-xs text-gray-400 hover:text-emerald transition">
                    <i class="fas fa-arrow-left"></i> Kembali ke Login
                </a>
            </div>
        </div>
    </div>

    <script>
        function togglePass(fieldId, iconId) {
            const field = document.getElementById(fieldId);
            const icon  = document.getElementById(iconId);
            if (field.type === 'password') {
                field.type = 'text';
                icon.classList.replace('fa-eye', 'fa-eye-slash');
            } else {
                field.type = 'password';
                icon.classList.replace('fa-eye-slash', 'fa-eye');
            }
        }

        // Password strength
        document.getElementById('new-password').addEventListener('input', function () {
            const val = this.value;
            const bars = [
                document.getElementById('bar1'),
                document.getElementById('bar2'),
                document.getElementById('bar3'),
                document.getElementById('bar4'),
            ];
            const text = document.getElementById('strength-text');

            let score = 0;
            if (val.length >= 8)   score++;
            if (/[A-Z]/.test(val)) score++;
            if (/[0-9]/.test(val)) score++;
            if (/[^A-Za-z0-9]/.test(val)) score++;

            const colors = ['#ef4444','#f59e0b','#3b82f6','#10b981'];
            const labels = ['Lemah','Cukup','Kuat','Sangat Kuat'];

            bars.forEach((bar, i) => {
                bar.style.backgroundColor = i < score ? colors[score - 1] : '#e5e7eb';
            });

            text.textContent = val.length > 0 ? 'Kekuatan: ' + (labels[score - 1] || 'Lemah') : '';
            text.style.color = score > 0 ? colors[score - 1] : '#9ca3af';
        });

        // Confirm match
        document.getElementById('confirm-password').addEventListener('input', function () {
            const pass    = document.getElementById('new-password').value;
            const matchEl = document.getElementById('match-text');
            matchEl.classList.remove('hidden');
            if (this.value === pass) {
                matchEl.textContent = '✓ Password cocok';
                matchEl.style.color = '#10b981';
            } else {
                matchEl.textContent = '✗ Password tidak cocok';
                matchEl.style.color = '#ef4444';
            }
        });
    </script>
</body>
</html>