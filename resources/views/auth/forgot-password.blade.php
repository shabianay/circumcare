<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Password – CircumCare</title>
    <link
        href="https://fonts.googleapis.com/css2?family=DM+Serif+Display:ital@0;1&family=DM+Sans:wght@400;500;600&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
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
                <span style="font-family: var(--font-display); font-size: 1.4rem;">CircumCare</span>
            </a>
        </div>

        <div class="bg-white rounded-3xl shadow-2xl p-8">

            {{-- Header --}}
            <div class="text-center mb-7">
                <div class="w-16 h-16 rounded-full mx-auto mb-4 flex items-center justify-center"
                    style="background-color: var(--color-emerald-pale)">
                    <i class="fas fa-key text-2xl" style="color: var(--color-emerald)"></i>
                </div>
                <h2 class="text-2xl mb-1">Lupa Password?</h2>
                <p class="text-sm text-gray-400">
                    Masukkan email Anda dan kami akan mengirimkan link untuk mereset password.
                </p>
            </div>

            {{-- Flash Messages --}}
            @if (session('success'))
                <div class="rounded-xl px-4 py-4 text-sm mb-5"
                    style="background-color: var(--color-emerald-pale); color: var(--color-emerald)">
                    <div class="flex items-start gap-2">
                        <i class="fas fa-check-circle mt-0.5 flex-shrink-0"></i>
                        <div>
                            <p class="font-semibold mb-1">Email terkirim!</p>
                            <p>{{ session('success') }}</p>
                        </div>
                    </div>
                </div>
            @endif

            @if (session('error'))
                <div
                    class="bg-red-50 border border-red-200 text-red-700 rounded-xl px-4 py-3 text-sm mb-5 flex items-center gap-2">
                    <i class="fas fa-exclamation-triangle flex-shrink-0"></i>
                    {{ session('error') }}
                </div>
            @endif

            {{-- Form --}}
            <form action="{{ route('user.password.forgot.post') }}" method="POST" class="space-y-5">
                @csrf
                <div>
                    <label class="form-label">
                        <i class="fas fa-envelope fa-fw"></i> Alamat Email
                    </label>
                    <input type="email" name="email" value="{{ old('email') }}"
                        class="form-input @error('email') border-red-400 @enderror" placeholder="email@contoh.com"
                        required autofocus>
                    @error('email')
                        <p class="text-red-500 text-xs mt-1">
                            <i class="fas fa-exclamation-circle"></i> {{ $message }}
                        </p>
                    @enderror
                </div>

                <button type="submit" class="btn-primary w-full justify-center py-3">
                    <i class="fas fa-paper-plane"></i> Kirim Link Reset Password
                </button>
            </form>

            <div class="mt-6 pt-5 border-t border-gray-100 text-center space-y-2">
                <p class="text-sm text-gray-400">
                    Ingat password Anda?
                    <a href="{{ route('user.login') }}" class="font-semibold hover:underline"
                        style="color: var(--color-emerald)">
                        Masuk di sini
                    </a>
                </p>
                <a href="{{ route('landing') }}" class="text-xs text-gray-400 hover:text-emerald transition block">
                    <i class="fas fa-arrow-left"></i> Kembali ke Beranda
                </a>
            </div>
        </div>
    </div>
</body>

</html>
