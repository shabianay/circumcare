<!DOCTYPE html>
<html lang="id" x-data="{ dark: localStorage.getItem('darkMode') === 'true' }" x-init="$watch('dark', val => { document.documentElement.classList.toggle('dark', val); localStorage.setItem('darkMode', val); })" :class="{ 'dark': dark }">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') – CircumCare Admin</title>
    <link rel="icon" type="image/webp" href="{{ asset('logo.webp') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link
        href="https://fonts.googleapis.com/css2?family=DM+Serif+Display:ital@0;1&family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;0,9..40,600&display=swap"
        rel="stylesheet">

    {{-- Font Awesome 6 (Free) --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')

    <style>
        /* Sidebar link styles */
        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 16px;
            font-size: 0.875rem;
            font-weight: 500;
            color: rgba(255, 255, 255, 0.6);
            text-decoration: none;
            transition: all 0.2s ease;
            border-radius: 12px;
            margin-bottom: 4px;
        }

        .sidebar-link:hover {
            color: white;
            background: rgba(255, 255, 255, 0.08);
            transform: translateX(4px);
        }

        .sidebar-link.active {
            color: white;
            background: linear-gradient(135deg, #0d7a5f, #0a5e4a);
            box-shadow: 0 4px 12px rgba(13, 122, 95, 0.3);
        }

        .sidebar-link i {
            width: 20px;
            text-align: center;
        }

        /* Global pagination styles */
        .pagination-wrapper {
            padding: 0.75rem 1rem;
            background: #f9fafb;
            border-top: 1px solid #e5e7eb;
        }
        .pagination-wrapper .pagination {
            justify-content: center;
            flex-wrap: wrap;
            gap: 0.25rem;
        }
        .pagination-wrapper .pagination .page-item .page-link {
            padding: 0.35rem 0.75rem;
            font-size: 0.8rem;
            border-radius: 0.375rem;
            border: 1px solid #e5e7eb;
            color: #374151;
            background: white;
            transition: all 0.2s ease;
            min-width: 32px;
            text-align: center;
        }
        .pagination-wrapper .pagination .page-item .page-link:hover {
            background: #e6f7f2;
            border-color: #0d7a5f;
            color: #0d7a5f;
        }
        .pagination-wrapper .pagination .page-item.active .page-link {
            background: #0d7a5f;
            border-color: #0d7a5f;
            color: white;
        }
        .pagination-wrapper .pagination .page-item.disabled .page-link {
            color: #9ca3af;
            background: #f3f4f6;
            cursor: not-allowed;
        }
        @media (max-width: 640px) {
            .pagination-wrapper .pagination .page-item .page-link {
                padding: 0.25rem 0.5rem;
                font-size: 0.7rem;
                min-width: 28px;
            }
            .pagination-wrapper { padding: 0.5rem; }
        }

        /* Scrollbar styling */
        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }

        ::-webkit-scrollbar-track {
            background: #1f2937;
        }

        ::-webkit-scrollbar-thumb {
            background: #0d7a5f;
            border-radius: 3px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #0a5e4a;
        }

        /* Animation for sidebar */
        .sidebar-transition {
            transition: transform 0.3s ease-in-out;
        }

        /* Top bar shadow on scroll */
        .topbar-scrolled {
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        }
    </style>

    {{-- Dark Mode Styles --}}
    <style>
        .dark body { background: #111827; color: #d1d5db; }
        .dark .bg-white { background: #1f2937 !important; }
        .dark .bg-gray-50 { background: #374151 !important; }
        .dark .bg-gray-100 { background: #374151 !important; }
        .dark .text-gray-800 { color: #f3f4f6 !important; }
        .dark .text-gray-700 { color: #d1d5db !important; }
        .dark .text-gray-600 { color: #9ca3af !important; }
        .dark .text-gray-500 { color: #9ca3af !important; }
        .dark .text-gray-400 { color: #6b7280 !important; }
        .dark .border-gray-100 { border-color: #374151 !important; }
        .dark .border-gray-200 { border-color: #4b5563 !important; }
        .dark .divide-gray-100 > * { border-color: #374151 !important; }
        .dark .bg-emerald-50 { background: #065f46 !important; }
        .dark .bg-blue-50 { background: #1e3a5f !important; }
        .dark .bg-red-50 { background: #7f1d1d !important; }
        .dark .bg-yellow-50 { background: #78350f !important; }
        .dark .bg-green-50 { background: #064e3b !important; }
        .dark .bg-purple-50 { background: #362f78 !important; }
        .dark .bg-orange-50 { background: #7c2d12 !important; }
        .dark .hover\:bg-gray-50:hover { background: #374151 !important; }
        .dark .hover\:bg-gray-100:hover { background: #374151 !important; }
        .dark .hover\:bg-emerald-50:hover { background: #065f46 !important; }
        .dark .form-input { background: #374151; border-color: #4b5563; color: #f3f4f6; }
        .dark .form-input:focus { border-color: #0d7a5f; box-shadow: 0 0 0 3px rgba(13,122,95,0.2); }
        .dark .bg-gradient-to-r.from-gray-50 { background: #1f2937 !important; }
        .dark .from-gray-50 { --tw-gradient-from: #374151 !important; }
        .dark .to-white { --tw-gradient-to: #1f2937 !important; }
        .dark .shadow-sm { box-shadow: 0 1px 3px rgba(0,0,0,0.3) !important; }
        .dark .shadow-lg { box-shadow: 0 10px 30px rgba(0,0,0,0.4) !important; }
        .dark .pagination-wrapper { background: #374151 !important; border-color: #4b5563 !important; }
        .dark .pagination-wrapper .page-link { background: #1f2937 !important; border-color: #4b5563 !important; color: #d1d5db !important; }
        .dark .modal-content { background: #1f2937 !important; }
        .dark option { background: #1f2937; color: #f3f4f6; }
        .dark .text-emerald-600 { color: #34d399 !important; }
        .dark .text-emerald-700 { color: #6ee7b7 !important; }
        .dark .text-emerald-800 { color: #a7f3d0 !important; }
        .dark .bg-red-50 { background: #7f1d1d !important; }
        .dark .text-red-500 { color: #fca5a5 !important; }
        .dark .text-red-600 { color: #fca5a5 !important; }
        .dark .text-red-700 { color: #fecaca !important; }
        .dark .text-blue-600 { color: #60a5fa !important; }
        .dark .text-blue-700 { color: #93c5fd !important; }
        .dark .text-blue-800 { color: #bfdbfe !important; }
        .dark .text-gold { color: #fbbf24 !important; }
        .dark .bg-gold { background: #b45309 !important; }
        .dark .btn-primary { background: #0d7a5f; }
        .dark .btn-primary:hover { background: #12a07c; }
        .dark .badge { background: #374151 !important; }
        .dark .bg-white\/20 { background: rgba(255,255,255,0.1) !important; }
        .dark .bg-emerald-pale { background: #065f46 !important; }
        .dark .table-row:hover { background: #374151 !important; }
        .dark .recent-item:hover { background: #374151 !important; }
        .dark .appointment-item:hover { background: #374151 !important; }
        .dark .info-row:hover { background: #374151 !important; }
        .dark .info-card:hover { background: #1f2937 !important; }
        .dark .stat-card { background: #1f2937 !important; }
        .dark .filter-card { background: #1f2937 !important; }
        .dark .calendar-day:hover { background: #374151 !important; }
        .dark .ring-emerald-500 { --tw-ring-color: #34d399 !important; }
        .dark .text-white\/30 { color: rgba(255,255,255,0.4) !important; }
        .dark .bg-emerald-100 { background: #065f46 !important; }
        .dark .text-emerald-100 { color: #a7f3d0 !important; }
        .dark li:hover { background: transparent !important; }
        .dark .checkbox-label { border-color: #4b5563 !important; }
        .dark .checkbox-label:hover { border-color: #0d7a5f !important; }
        .dark .sidebar-link.active { background: #0d7a5f !important; }
        .dark .ring-1 { --tw-ring-color: #34d399 !important; }
        .dark .bg-gray-900 { background: #111827 !important; }
        .dark .to-gray-800 { --tw-gradient-to: #1f2937 !important; }
        .dark .text-white\/10 { border-color: rgba(255,255,255,0.1) !important; }
        .dark .bg-black\/50 { background: rgba(0,0,0,0.7) !important; }
        .dark td, .dark th { color: #d1d5db !important; }
        .dark th { color: #9ca3af !important; }
        .dark .bg-red-100 { background: #7f1d1d !important; }
        .dark .text-green-700 { color: #6ee7b7 !important; }
        .dark .bg-green-100 { background: #064e3b !important; }
        .dark .text-yellow-700 { color: #fbbf24 !important; }
        .dark .bg-yellow-100 { background: #78350f !important; }
        .dark .text-red-700 { color: #fca5a5 !important; }
        .dark .text-blue-700 { color: #93c5fd !important; }
        .dark .bg-blue-100 { background: #1e3a5f !important; }
        .dark .bg-gray-200 { background: #4b5563 !important; }
        .dark .text-gray-300 { color: #6b7280 !important; }
    </style>
</head>

<body class="bg-gray-100 font-sans antialiased">

    <div x-data="{ sidebarOpen: false, scrolled: false }" x-init="window.addEventListener('scroll', () => scrolled = window.scrollY > 10)" class="min-h-screen flex">

        {{-- Overlay mobile --}}
        <div x-show="sidebarOpen" @click="sidebarOpen = false"
            class="fixed inset-0 bg-black/50 backdrop-blur-sm z-40 lg:hidden" x-transition.opacity.duration.300>
        </div>

        {{-- SIDEBAR --}}
        <aside
            class="fixed top-0 left-0 h-full w-72 bg-gradient-to-b from-gray-900 to-gray-800 z-50 flex flex-col
                  transform transition-transform duration-300 ease-out
                  -translate-x-full lg:translate-x-0 shadow-2xl"
            :class="{ 'translate-x-0': sidebarOpen }">

            {{-- Brand --}}
            <div class="h-16 flex items-center px-6 border-b border-white/10 flex-shrink-0">
                <a href="{{ route('landing') }}" class="flex items-center gap-3">
                    <img src="{{ asset('logo.webp') }}" alt="CircumCare Logo" class="h-8 w-auto">
                </a>
            </div>

            {{-- Nav --}}
            <nav class="flex-1 overflow-y-auto py-6 px-3">
                <div class="mb-6">
                    <p
                        class="text-xs font-bold text-white/30 uppercase tracking-wider px-3 mb-3 flex items-center gap-2">
                        <i class="fas fa-th-large"></i> Menu Utama
                    </p>
                    <a href="{{ route('admin.dashboard') }}"
                        class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <i class="fas fa-chart-line"></i> <span>Dashboard</span>
                    </a>
                    <a href="{{ route('admin.appointments.index') }}"
                        class="sidebar-link {{ request()->routeIs('admin.appointments*') ? 'active' : '' }}">
                        <i class="fas fa-calendar-check"></i> <span>Appointment</span>
                        @php $pending = \App\Models\Appointment::where('status','pending')->count() @endphp
                        @if ($pending > 0)
                            <span
                                class="ml-auto bg-gold text-white text-xs font-bold px-2 py-0.5 rounded-full">{{ $pending }}</span>
                        @endif
                    </a>
                    <a href="{{ route('admin.patients.index') }}"
                        class="sidebar-link {{ request()->routeIs('admin.patients*') ? 'active' : '' }}">
                        <i class="fas fa-users"></i> <span>Pasien</span>
                    </a>
                    <a href="{{ route('admin.doctors.index') }}"
                        class="sidebar-link {{ request()->routeIs('admin.doctors*') ? 'active' : '' }}">
                        <i class="fas fa-user-md"></i> <span>Dokter</span>
                    </a>
                    <a href="{{ route('admin.schedule.index') }}"
                        class="sidebar-link {{ request()->routeIs('admin.schedule*') ? 'active' : '' }}">
                        <i class="fas fa-calendar-week"></i> <span>Jadwal</span>
                    </a>
                    <a href="{{ route('admin.treatment-methods.index') }}"
                        class="sidebar-link {{ request()->routeIs('admin.treatment-methods*') ? 'active' : '' }}">
                        <i class="fas fa-syringe"></i> <span>Metode Sunat</span>
                    </a>
                    <a href="{{ route('admin.branches.index') }}"
                        class="sidebar-link {{ request()->routeIs('admin.branches*') ? 'active' : '' }}">
                        <i class="fas fa-building"></i> <span>Cabang</span>
                    </a>
                    <a href="{{ route('admin.coupons.index') }}"
                        class="sidebar-link {{ request()->routeIs('admin.coupons*') ? 'active' : '' }}">
                        <i class="fas fa-tag"></i> <span>Kupon Promo</span>
                    </a>
                    <a href="{{ route('admin.articles.index') }}"
                        class="sidebar-link {{ request()->routeIs('admin.articles*') ? 'active' : '' }}">
                        <i class="fas fa-newspaper"></i><span>Artikel Edukasi</span>
                    </a>
                    <a href="{{ route('admin.reviews.index') }}"
                        class="sidebar-link {{ request()->routeIs('admin.reviews*') ? 'active' : '' }}">
                        <i class="fas fa-star"></i><span>Ulasan Pasien</span>
                    </a>
                    <a href="{{ route('admin.reports.index') }}"
                        class="sidebar-link {{ request()->routeIs('admin.reports*') ? 'active' : '' }}">
                        <i class="fas fa-chart-bar"></i><span>Laporan</span>
                    </a>
                </div>

                <div class="mb-6">
                    <p
                        class="text-xs font-bold text-white/30 uppercase tracking-wider px-3 mb-3 flex items-center gap-2">
                        <i class="fas fa-cog"></i> Pengaturan
                    </p>
                    <a href="{{ route('admin.audit-logs.index') }}"
                        class="sidebar-link {{ request()->routeIs('admin.audit-logs*') ? 'active' : '' }}">
                        <i class="fas fa-history"></i><span>Audit Log</span>
                    </a>
                    <a href="{{ route('admin.settings.index') }}"
                        class="sidebar-link {{ request()->routeIs('admin.settings*') ? 'active' : '' }}">
                        <i class="fas fa-sliders-h"></i><span>Settings</span>
                    </a>
                    <a href="{{ route('admin.profile') }}"
                        class="sidebar-link {{ request()->routeIs('admin.profile*') ? 'active' : '' }}">
                        <i class="fas fa-user-circle"></i> <span>Profil Saya</span>
                    </a>
                    <a href="{{ route('landing') }}" target="_blank" rel="noopener noreferrer" class="sidebar-link">
                        <i class="fas fa-globe"></i> <span>Lihat Website</span>
                    </a>
                </div>
            </nav>

            {{-- User info --}}
            <div class="p-4 border-t border-white/10 bg-gray-800/50">
                <a href="{{ route('admin.profile') }}"
                    class="flex items-center gap-3 mb-3 hover:opacity-80 transition group">
                    <div
                        class="w-10 h-10 rounded-full bg-gradient-to-br from-emerald-500 to-emerald-700 flex items-center justify-center text-white font-bold text-sm shadow-md group-hover:scale-105 transition-transform">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                    <div class="min-w-0 flex-1">
                        <p class="text-sm font-semibold text-white truncate">
                            {{ auth()->user()->name }}
                        </p>
                        <p class="text-xs capitalize flex items-center gap-1" style="color: rgba(255,255,255,0.4)">
                            <i class="fas fa-shield-alt text-emerald-400 text-xs"></i>
                            {{ str_replace('_', ' ', auth()->user()->role) }}
                        </p>
                    </div>
                    <i class="fas fa-chevron-right text-white/30 text-xs group-hover:text-white/60 transition"></i>
                </a>

                <form action="{{ route('user.logout') }}" method="POST">
                    @csrf
                    <button type="submit"
                        class="w-full flex items-center gap-2 text-xs px-3 py-2 rounded-lg transition-all duration-200 hover:bg-red-500/20 group"
                        style="color: rgba(255,255,255,0.4)">
                        <i class="fas fa-sign-out-alt text-sm group-hover:text-red-400 transition"></i>
                        <span class="group-hover:text-red-400 transition">Logout</span>
                    </button>
                </form>
            </div>
        </aside>

        {{-- MAIN AREA --}}
        <div class="flex-1 lg:ml-72 min-h-screen flex flex-col">

            {{-- Top bar --}}
            <header x-data="{ scrolled: false }" x-init="window.addEventListener('scroll', () => scrolled = window.scrollY > 10)"
                class="h-16 bg-white border-b border-gray-100 flex items-center justify-between px-5 sticky top-0 z-30 transition-all duration-300"
                :class="{ 'shadow-md': scrolled }">
                <button @click="sidebarOpen = true"
                    class="lg:hidden p-2 rounded-lg hover:bg-gray-100 transition-colors">
                    <i class="fas fa-bars text-gray-600 text-lg"></i>
                </button>
                <div class="hidden lg:block">
                    <h1 class="text-xl font-bold text-gray-800 font-display">@yield('page_title', 'Dashboard')</h1>
                    <p class="text-xs text-gray-400 mt-0.5">
                        <i class="far fa-calendar-alt"></i> {{ now()->translatedFormat('l, d F Y') }}
                    </p>
                </div>
                <div class="flex items-center gap-3">
                    {{-- Dark Mode Toggle --}}
                    <button @click="dark = !dark" class="p-2 rounded-lg hover:bg-gray-100 transition-colors"
                        :title="dark ? 'Mode Terang' : 'Mode Gelap'">
                        <i :class="dark ? 'fas fa-sun text-yellow-500' : 'fas fa-moon text-gray-500'" class="text-lg"></i>
                    </button>
                    <div class="w-px h-6 bg-gray-200"></div>
                    <div class="flex items-center gap-2">
                        <div
                            class="w-8 h-8 rounded-full bg-gradient-to-br from-emerald-500 to-emerald-700 flex items-center justify-center text-white text-xs font-bold shadow-sm">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </div>
                        <span
                            class="text-sm font-medium text-gray-700 hidden sm:inline">{{ auth()->user()->name }}</span>
                    </div>
                </div>
            </header>

            {{-- Flash messages --}}
            <div class="px-6 pt-4">
                @if (session('success'))
                    <div
                        class="bg-emerald-50 border-l-4 border-emerald-500 text-emerald-700 rounded-lg px-4 py-3 text-sm font-medium mb-4 flex items-center gap-2 animate-fadeIn">
                        <i class="fas fa-check-circle text-emerald-500"></i> {{ session('success') }}
                        <button onclick="this.parentElement.remove()"
                            class="ml-auto text-emerald-500 hover:text-emerald-700">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                @endif
                @if (session('error'))
                    <div
                        class="bg-red-50 border-l-4 border-red-500 text-red-700 rounded-lg px-4 py-3 text-sm font-medium mb-4 flex items-center gap-2 animate-fadeIn">
                        <i class="fas fa-exclamation-triangle text-red-500"></i> {{ session('error') }}
                        <button onclick="this.parentElement.remove()" class="ml-auto text-red-500 hover:text-red-700">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                @endif
                @if (session('warning'))
                    <div
                        class="bg-yellow-50 border-l-4 border-yellow-500 text-yellow-700 rounded-lg px-4 py-3 text-sm font-medium mb-4 flex items-center gap-2 animate-fadeIn">
                        <i class="fas fa-exclamation-circle text-yellow-500"></i> {{ session('warning') }}
                        <button onclick="this.parentElement.remove()"
                            class="ml-auto text-yellow-500 hover:text-yellow-700">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                @endif
            </div>

            {{-- Page content --}}
            <main class="flex-1 p-6">
                @yield('content')
            </main>

            {{-- Footer --}}
            <footer class="border-t border-gray-200 bg-white py-4 px-6 text-center">
                <p class="text-xs text-gray-400">
                    <i class="far fa-copyright"></i> {{ date('Y') }} CircumCare Admin Panel. All rights reserved.
                </p>
            </footer>
        </div>
    </div>

    <style>
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-fadeIn {
            animation: fadeIn 0.3s ease-out;
        }
    </style>

    @stack('scripts')
</body>

</html>
