<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'CircumCare – Klinik Sunat Modern')</title>
    <meta name="description" content="@yield('meta_desc', 'Booking jadwal sunat online mudah, cepat, dan terkonfirmasi via WhatsApp.')">

    {{-- Canonical --}}
    <link rel="canonical" href="{{ url()->current() }}">

    {{-- Open Graph / Twitter Card --}}
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ \App\Models\Setting::get('clinic_name', 'CircumCare') }}">
    <meta property="og:title" content="@yield('og_title', 'CircumCare – Klinik Sunat Modern')">
    <meta property="og:description" content="@yield('og_desc', 'Booking jadwal sunat online mudah, cepat, dan terkonfirmasi via WhatsApp.')">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ asset('logo.webp') }}">
    <meta property="og:image:width" content="512">
    <meta property="og:image:height" content="512">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="@yield('og_title', 'CircumCare – Klinik Sunat Modern')">
    <meta name="twitter:description" content="@yield('og_desc', 'Booking jadwal sunat online mudah, cepat, dan terkonfirmasi via WhatsApp.')">
    <meta name="twitter:image" content="{{ asset('logo.webp') }}">

    {{-- Favicon --}}
    <link rel="icon" type="image/webp" href="{{ asset('logo.webp') }}">

    {{-- Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preload" as="style" href="https://fonts.googleapis.com/css2?family=DM+Serif+Display:ital@0;1&family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;0,9..40,600&display=swap" onload="this.rel='stylesheet'">
    <noscript><link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=DM+Serif+Display:ital@0;1&family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;0,9..40,600&display=swap"></noscript>

    {{-- Font Awesome 6 (Free) --}}
    <link rel="preload" as="style" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" onload="this.rel='stylesheet'">
    <noscript><link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"></noscript>

    {{-- Vite Assets --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('styles')

    <style>
        /* Smooth scroll behavior with offset for fixed navbar */
        html {
            scroll-padding-top: 70px;
        }

        /* Custom animations */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>

    @yield('jsonld')

    {{-- JSON-LD Structured Data --}}
    <script type="application/ld+json" data-non-critical>
    {
        "@@context": "https://schema.org",
        "@@type": "MedicalBusiness",
        "name": "{{ \App\Models\Setting::get('clinic_name', 'CircumCare') }}",
        "description": "Booking jadwal sunat online mudah, cepat, dan terkonfirmasi via WhatsApp.",
        "url": "{{ url('/') }}",
        "logo": "{{ asset('logo.webp') }}",
        "image": "{{ asset('logo.webp') }}",
        "priceRange": "Rp500.000 - Rp3.000.000",
        "telephone": "{{ config('app.phone', '628001234567') }}",
        "address": {
            "@@type": "PostalAddress",
            "addressCountry": "ID"
        },
        "sameAs": [
            "#",
            "#",
            "#",
            "#"
        ]
    }
    </script>
</head>

<body class="bg-cream font-sans antialiased">

    {{-- Skip to content (Accessibility) --}}
    <a href="#main-content" class="sr-only focus:not-sr-only focus:absolute focus:top-4 focus:left-4 focus:z-[9999] focus:bg-emerald focus:text-white focus:px-4 focus:py-2 focus:rounded-lg focus:shadow-lg">
        Langsung ke konten utama
    </a>

    {{-- NAVBAR --}}
    <nav x-data="{ open: false, scrolled: false }"
         class="fixed top-0 left-0 right-0 z-50 bg-cream/90 backdrop-blur-md border-b border-gray-100 transition-all duration-300"
         :class="{ 'shadow-md py-0': scrolled, 'shadow-sm': !scrolled }" x-init="window.addEventListener('scroll', () => scrolled = window.scrollY > 10)"
         aria-label="Navigasi utama">
        <div class="max-w-7xl mx-auto px-5 h-16 flex items-center justify-between">

            {{-- Logo --}}
            <a href="{{ route('landing') }}" class="flex items-center no-underline group">
                <img src="{{ asset('logo.webp') }}" alt="CircumCare Logo" width="40" height="40" class="h-10 w-auto group-hover:scale-105 transition-transform duration-300">
            </a>

            {{-- Desktop Navigation Links --}}
            <div class="hidden md:flex items-center gap-6">
                <a href="{{ url('/#keunggulan') }}"
                    class="text-sm font-medium text-gray-600 hover:text-emerald transition-colors duration-300">
                    Keunggulan
                </a>
                <a href="{{ url('/#metode') }}"
                    class="text-sm font-medium text-gray-600 hover:text-emerald transition-colors duration-300">
                    Metode Sunat
                </a>
                <a href="{{ url('/#testimoni') }}"
                    class="text-sm font-medium text-gray-600 hover:text-emerald transition-colors duration-300">
                    Testimoni
                </a>
                <a href="{{ url('/artikel') }}"
                    class="text-sm font-medium text-gray-600 hover:text-emerald transition-colors duration-300">
                    Artikel
                </a>
                <a href="{{ url('/#lokasi') }}"
                    class="text-sm font-medium text-gray-600 hover:text-emerald transition-colors duration-300">
                    Lokasi
                </a>
                <a href="{{ url('/#faq') }}"
                    class="text-sm font-medium text-gray-600 hover:text-emerald transition-colors duration-300">
                    FAQ
                </a>

                @auth
                    @if (auth()->user()->isUser())
                        {{-- User sudah login --}}
                        <a href="{{ route('booking.index') }}"
                            class="btn-primary text-sm px-5 py-2.5 hover:scale-105 transition-transform duration-300">
                            Booking Sekarang
                        </a>
                        <div x-data="{ open: false }" class="relative">
                            <button @click="open = !open"
                                class="flex items-center gap-2 text-sm font-medium text-gray-700 hover:text-emerald transition-colors"
                                aria-label="Menu pengguna" :aria-expanded="open">
                                <div class="w-8 h-8 rounded-full flex items-center justify-center text-white text-xs font-bold"
                                    style="background: linear-gradient(135deg, var(--color-emerald), var(--color-emerald-dark))" aria-hidden="true">
                                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                </div>
                                <span>{{ auth()->user()->name }}</span>
                                <i class="fas fa-chevron-down text-xs transition-transform duration-300"
                                    :class="{ 'rotate-180': open }" aria-hidden="true"></i>
                            </button>
                            <div x-show="open" @click.outside="open = false"
                                class="absolute right-0 mt-2 w-48 bg-white rounded-xl border border-gray-100 shadow-xl overflow-hidden z-50"
                                x-transition:enter="transition ease-out duration-200"
                                x-transition:enter-start="opacity-0 -translate-y-2"
                                x-transition:enter-end="opacity-100 translate-y-0"
                                x-transition:leave="transition ease-in duration-150"
                                x-transition:leave-start="opacity-100 translate-y-0"
                                x-transition:leave-end="opacity-0 -translate-y-2">
                                <a href="{{ route('user.dashboard') }}"
                                    class="block px-4 py-3 text-sm text-gray-700 hover:bg-emerald-pale hover:text-emerald transition-colors">
                                    Dashboard Saya
                                </a>
                                <a href="{{ route('user.profile') }}"
                                    class="block px-4 py-3 text-sm text-gray-700 hover:bg-emerald-pale hover:text-emerald transition-colors">
                                    Profil Saya
                                </a>
                                <div class="border-t border-gray-100"></div>
                                <form action="{{ route('user.logout') }}" method="POST">
                                    @csrf
                                    <button type="submit"
                                        class="w-full text-left px-4 py-3 text-sm text-red-500 hover:bg-red-50 transition-colors">
                                        Logout
                                    </button>
                                </form>
                            </div>
                        </div>
                    @elseif(auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="btn-primary text-sm px-5 py-2.5">
                            Admin Panel
                        </a>
                    @endif
                @else
                    {{-- Belum login --}}
                    <a href="{{ route('user.login') }}"
                        class="text-sm font-medium text-gray-600 hover:text-emerald transition-colors">
                        Masuk
                    </a>
                    <a href="{{ route('user.register') }}"
                        class="btn-primary text-sm px-5 py-2.5 hover:scale-105 transition-transform duration-300">
                        Daftar & Booking
                    </a>
                @endauth
            </div>

            {{-- Hamburger Menu Button --}}
            <button @click="open = !open" class="md:hidden p-2 rounded-lg hover:bg-sand transition-all duration-300"
                    aria-label="Buka menu navigasi" :aria-expanded="open">
                <i class="fas fa-bars text-gray-700 text-xl" aria-hidden="true"></i>
            </button>
        </div>

        {{-- Mobile Menu --}}
        <div x-show="open" x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 -translate-y-4" x-transition:enter-end="opacity-100 translate-y-0"
            x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 translate-y-0"
            x-transition:leave-end="opacity-0 -translate-y-4"
            class="md:hidden bg-cream border-t border-gray-100 px-5 py-4 flex flex-col gap-3 shadow-lg">

            <a href="{{ url('/#keunggulan') }}"
                class="text-sm font-medium text-gray-700 hover:text-emerald transition-colors py-2" @click="open=false">
                Keunggulan
            </a>
            <a href="{{ url('/#metode') }}"
                class="text-sm font-medium text-gray-700 hover:text-emerald transition-colors py-2" @click="open=false">
                Metode Sunat
            </a>
            <a href="{{ url('/#testimoni') }}"
                class="text-sm font-medium text-gray-700 hover:text-emerald transition-colors py-2" @click="open=false">
                Testimoni
            </a>
            <a href="{{ url('/#artikel') }}"
                class="text-sm font-medium text-gray-700 hover:text-emerald transition-colors py-2" @click="open=false">
                Artikel
            </a>
            <a href="{{ url('/#lokasi') }}"
                class="text-sm font-medium text-gray-700 hover:text-emerald transition-colors py-2" @click="open=false">
                Lokasi
            </a>
            <a href="{{ url('/#faq') }}"
                class="text-sm font-medium text-gray-700 hover:text-emerald transition-colors py-2"
                @click="open=false">
                FAQ
            </a>

            <div class="border-t border-gray-200 my-2"></div>

            @auth
                @if (auth()->user()->isUser())
                    <a href="{{ route('booking.index') }}" class="btn-primary text-sm text-center py-3"
                        @click="open=false">
                        Booking Sekarang
                    </a>
                    <a href="{{ route('user.dashboard') }}"
                        class="text-sm font-medium text-gray-700 hover:text-emerald transition-colors py-2"
                        @click="open=false">
                        Dashboard Saya
                    </a>
                    <a href="{{ route('user.profile') }}"
                        class="text-sm font-medium text-gray-700 hover:text-emerald transition-colors py-2"
                        @click="open=false">
                        Profil
                    </a>
                    <form action="{{ route('user.logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="w-full text-left text-sm text-red-500 hover:text-red-600 py-2">
                            Logout
                        </button>
                    </form>
                @elseif(auth()->user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" class="btn-primary text-sm text-center py-3"
                        @click="open=false">
                        Admin Panel
                    </a>
                @endif
            @else
                <a href="{{ route('booking.index') }}" class="btn-primary text-sm text-center py-3" @click="open=false">
                    Booking Sekarang
                </a>
                <a href="{{ route('user.login') }}"
                    class="text-sm font-medium text-gray-700 hover:text-emerald transition-colors py-2 text-center"
                    @click="open=false">
                    Masuk
                </a>
                <a href="{{ route('user.register') }}"
                    class="text-sm font-medium text-emerald hover:text-emerald-dark transition-colors py-2 text-center"
                    @click="open=false">
                    Daftar Akun
                </a>
            @endauth
        </div>
    </nav>

    {{-- MAIN CONTENT --}}
    <main class="pt-16">
        @if (session('success'))
            <div class="session-alert fixed top-20 left-0 right-0 z-50 px-5 pointer-events-none">
                <div class="max-w-7xl mx-auto pointer-events-auto">
                    <div
                        class="bg-emerald-pale border border-emerald/20 text-emerald rounded-xl px-4 py-3 text-sm font-medium flex items-center gap-2 animate-fadeInUp shadow-lg">
                        <i class="fas fa-check-circle"></i> <span class="flex-1">{{ session('success') }}</span>
                        <button onclick="this.closest('.session-alert').remove()" class="ml-2 text-emerald/60 hover:text-emerald transition-colors"><i class="fas fa-times"></i></button>
                    </div>
                </div>
            </div>
        @endif

        @if (session('error'))
            <div class="session-alert fixed top-20 left-0 right-0 z-50 px-5 pointer-events-none">
                <div class="max-w-7xl mx-auto pointer-events-auto">
                    <div
                        class="bg-red-50 border border-red-200 text-red-700 rounded-xl px-4 py-3 text-sm font-medium flex items-center gap-2 animate-fadeInUp shadow-lg">
                        <i class="fas fa-exclamation-triangle"></i> <span class="flex-1">{{ session('error') }}</span>
                        <button onclick="this.closest('.session-alert').remove()" class="ml-2 text-red-500/60 hover:text-red-700 transition-colors"><i class="fas fa-times"></i></button>
                    </div>
                </div>
            </div>
        @endif

        @if (session('warning'))
            <div class="session-alert fixed top-20 left-0 right-0 z-50 px-5 pointer-events-none">
                <div class="max-w-7xl mx-auto pointer-events-auto">
                    <div
                        class="bg-yellow-50 border border-yellow-200 text-yellow-800 rounded-xl px-4 py-3 text-sm font-medium flex items-center gap-2 animate-fadeInUp shadow-lg">
                        <i class="fas fa-exclamation-circle"></i> <span class="flex-1">{{ session('warning') }}</span>
                        <button onclick="this.closest('.session-alert').remove()" class="ml-2 text-yellow-600/60 hover:text-yellow-800 transition-colors"><i class="fas fa-times"></i></button>
                    </div>
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    {{-- FOOTER --}}
    <footer class="bg-gray-900 text-white/70 pt-16 pb-8 mt-20">
        <div class="max-w-7xl mx-auto px-5">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-10 mb-10">
                <div class="col-span-1 md:col-span-1">
                    <div class="flex items-center mb-4">
                        <img src="{{ asset('logo.webp') }}" alt="CircumCare Logo" width="40" height="40" class="h-10 w-auto">
                    </div>
                    <p class="text-sm leading-relaxed">Klinik sunat terpercaya dengan teknologi modern dan tenaga medis
                        berpengalaman sejak 2015.</p>
                    <div class="flex gap-4 mt-4">
                        <a href="#" class="text-white/50 hover:text-emerald transition-colors" aria-label="Facebook"><i
                                class="fab fa-facebook fa-lg" aria-hidden="true"></i></a>
                        <a href="#" class="text-white/50 hover:text-emerald transition-colors" aria-label="Instagram"><i
                                class="fab fa-instagram fa-lg" aria-hidden="true"></i></a>
                        <a href="#" class="text-white/50 hover:text-emerald transition-colors" aria-label="Twitter"><i
                                class="fab fa-twitter fa-lg" aria-hidden="true"></i></a>
                        <a href="#" class="text-white/50 hover:text-emerald transition-colors" aria-label="YouTube"><i
                                class="fab fa-youtube fa-lg" aria-hidden="true"></i></a>
                    </div>
                </div>

                <div>
                    <h4 class="text-white font-bold text-sm mb-4 uppercase tracking-wider">Layanan</h4>
                    <div class="flex flex-col gap-2 text-sm">
                        <a href="#metode" class="hover:text-emerald-light transition-colors">Sunat Laser CO2</a>
                        <a href="#metode" class="hover:text-emerald-light transition-colors">Sunat Klem</a>
                        <a href="#metode" class="hover:text-emerald-light transition-colors">Smart Clamp</a>
                        <a href="#metode" class="hover:text-emerald-light transition-colors">Sunat Konvensional</a>
                    </div>
                </div>

                <div>
                    <h4 class="text-white font-bold text-sm mb-4 uppercase tracking-wider">Tautan Cepat</h4>
                    <div class="flex flex-col gap-2 text-sm">
                        <a href="#keunggulan" class="hover:text-emerald-light transition-colors"> Keunggulan</a>
                        <a href="#testimoni" class="hover:text-emerald-light transition-colors"> Testimoni</a>
                        <a href="#lokasi" class="hover:text-emerald-light transition-colors"> Lokasi</a>
                        <a href="#faq" class="hover:text-emerald-light transition-colors"> FAQ</a>
                    </div>
                </div>

                <div>
                    <h4 class="text-white font-bold text-sm mb-4 uppercase tracking-wider">Kontak</h4>
                    <div class="flex flex-col gap-2 text-sm">
                        <span class="flex items-center gap-2"><i class="fas fa-envelope fa-fw"></i>
                            {{ \App\Models\Setting::get('clinic_email', 'info@circumcare.id') }}</span>
                        <span class="flex items-center gap-2"><i class="fas fa-clock fa-fw"></i> {{ \App\Models\Setting::get('clinic_hours', 'Senin–Sabtu, 08.00–17.00') }}</span>
                        <span class="flex items-center gap-2"><i class="fas fa-location-dot fa-fw"></i> {{ \App\Models\Setting::get('clinic_address', 'Jakarta, Bekasi, Depok') }}</span>
                    </div>
                    <div class="mt-4">
                        <a href="https://wa.me/628001234567" target="_blank" rel="noopener noreferrer"
                            class="inline-flex items-center gap-2 bg-emerald text-white px-4 py-2 rounded-full text-sm hover:bg-emerald-dark transition-colors">
                            <i class="fab fa-whatsapp"></i> WhatsApp
                        </a>
                    </div>
                </div>
            </div>

            <div
                class="border-t border-white/10 pt-6 flex flex-col md:flex-row justify-between items-center gap-4 text-xs text-white/40">
                <div><i class="far fa-copyright"></i> {{ date('Y') }} CircumCare. Hak Cipta Dilindungi.</div>
                <div class="flex gap-6">
                    <a href="#" class="hover:text-white transition-colors">Kebijakan Privasi</a>
                    <a href="#" class="hover:text-white transition-colors">Syarat & Ketentuan</a>
                    <a href="#" class="hover:text-white transition-colors">Kontak</a>
                </div>
            </div>
        </div>
    </footer>

    {{-- Back to Top Button --}}
    <button x-data="{ show: false }" x-init="window.addEventListener('scroll', () => show = window.scrollY > 500)" x-show="show"
        x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4"
        x-transition:enter-end="opacity-100 translate-y-0" x-transition:leave="transition ease-in duration-300"
        x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 translate-y-4"
        @click="window.scrollTo({ top: 0, behavior: 'smooth' })"
        class="fixed bottom-6 right-6 w-12 h-12 bg-emerald text-white rounded-full shadow-lg hover:bg-emerald-dark transition-all duration-300 flex items-center justify-center z-50 hover:scale-110 cursor-pointer"
        aria-label="Kembali ke atas">
        <i class="fas fa-arrow-up" aria-hidden="true"></i>
    </button>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.session-alert').forEach(function(el) {
                setTimeout(function() {
                    el.style.transition = 'opacity 0.3s ease';
                    el.style.opacity = '0';
                    setTimeout(function() { el.remove(); }, 300);
                }, 3000);
            });
        });
    </script>
    @stack('scripts')
</body>

</html>
