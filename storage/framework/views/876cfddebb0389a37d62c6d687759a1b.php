<!DOCTYPE html>
<html lang="id" x-data="{ dark: localStorage.getItem('darkMode') === 'true' }" x-init="$watch('dark', val => { document.documentElement.classList.toggle('dark', val); localStorage.setItem('darkMode', val); })" :class="{ 'dark': dark }">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo $__env->yieldContent('title', 'Dashboard'); ?> – CircumCare</title>
    <link rel="icon" type="image/webp" href="<?php echo e(asset('logo.webp')); ?>">
    <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display:ital@0;1&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css','resources/js/app.js']); ?>
    <?php echo $__env->yieldPushContent('styles'); ?>
    
    <style>
        .fa-fw {
            width: 1.25em;
            text-align: center;
        }
    </style>

    
    <style>
        .dark body { background: #111827 !important; color: #d1d5db; }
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
        .dark .bg-green-50 { background: #064e3b !important; }
        .dark .hover\:bg-gray-50:hover { background: #374151 !important; }
        .dark .hover\:bg-gray-100:hover { background: #374151 !important; }
        .dark .form-input { background: #374151; border-color: #4b5563; color: #f3f4f6; }
        .dark .form-input:focus { border-color: #0d7a5f; box-shadow: 0 0 0 3px rgba(13,122,95,0.2); }
        .dark .shadow-sm { box-shadow: 0 1px 3px rgba(0,0,0,0.3) !important; }
        .dark .text-emerald-600 { color: #34d399 !important; }
        .dark .text-emerald-700 { color: #6ee7b7 !important; }
        .dark .text-emerald-800 { color: #a7f3d0 !important; }
        .dark .text-red-500 { color: #fca5a5 !important; }
        .dark .text-red-600 { color: #fca5a5 !important; }
        .dark .text-blue-600 { color: #60a5fa !important; }
        .dark .text-blue-700 { color: #93c5fd !important; }
        .dark .text-blue-800 { color: #bfdbfe !important; }
        .dark .text-gold { color: #fbbf24 !important; }
        .dark .bg-gold { background: #b45309 !important; }
        .dark .badge { background: #374151 !important; }
        .dark .btn-primary { background: #0d7a5f; }
        .dark .btn-primary:hover { background: #12a07c; }
        .dark .hover\:text-emerald-600:hover { color: #34d399 !important; }
        .dark .hover\:text-emerald:hover { color: #34d399 !important; }
        .dark .bg-emerald-500 { background: #0d7a5f !important; }
        .dark .bg-gradient-to-br.from-emerald-500 { --tw-gradient-from: #0d7a5f !important; }
        .dark .bg-gradient-to-br.to-emerald-700 { --tw-gradient-to: #074d3c !important; }
        .dark .bg-emerald-100 { background: #065f46 !important; }
        .dark option { background: #1f2937; color: #f3f4f6; }
        .dark .text-emerald { color: #34d399 !important; }
        .dark .bg-emerald-pale { background: #065f46 !important; }
        .dark .bg-emerald\/20 { background: rgba(13,122,95,0.3) !important; }
    </style>
</head>
<body class="font-sans antialiased" style="background: #f1f5f9">

<div x-data="{ mobileMenu: false }">

    
    <nav class="bg-white border-b border-gray-200 sticky top-0 z-50">
        <div class="max-w-6xl mx-auto px-5 h-16 flex items-center justify-between">

            
            <a href="<?php echo e(route('landing')); ?>"
               class="flex items-center no-underline">
                <img src="<?php echo e(asset('logo.webp')); ?>" alt="CircumCare Logo" class="h-10 w-auto">
            </a>

            
            <div class="hidden md:flex items-center gap-6">
                <a href="<?php echo e(route('user.dashboard')); ?>"
                   class="text-sm font-medium transition
                          <?php echo e(request()->routeIs('user.dashboard') ? 'text-emerald' : 'text-gray-500 hover:text-emerald'); ?>"
                   style="<?php echo e(request()->routeIs('user.dashboard') ? 'color: var(--color-emerald)' : ''); ?>">
                    Dashboard
                </a>
                <a href="<?php echo e(route('booking.index')); ?>"
                   class="text-sm font-medium text-gray-500 hover:text-emerald transition">
                   Booking Baru
                </a>
                <a href="<?php echo e(route('user.profile')); ?>"
                   class="text-sm font-medium transition
                          <?php echo e(request()->routeIs('user.profile') ? '' : 'text-gray-500'); ?>"
                   style="<?php echo e(request()->routeIs('user.profile') ? 'color: var(--color-emerald)' : ''); ?>">
                     Profil
                </a>
                <a href="<?php echo e(route('landing')); ?>" target="_blank" rel="noopener noreferrer"
                   class="text-sm font-medium text-gray-500 hover:text-emerald transition">
                   Halaman Utama
                </a>

                
                <button @click="dark = !dark" class="p-2 rounded-lg hover:bg-gray-100 transition-colors"
                    :title="dark ? 'Mode Terang' : 'Mode Gelap'">
                    <i :class="dark ? 'fas fa-sun text-yellow-500' : 'fas fa-moon text-gray-500'" class="text-lg"></i>
                </button>

                
                <div x-data="{ open: false }" class="relative">
                    <button @click="open = !open"
                            class="flex items-center gap-2 text-sm font-medium text-gray-700 hover:text-gray-900">
                        <div class="w-8 h-8 rounded-full flex items-center justify-center text-white text-xs font-bold"
                             style="background-color: var(--color-emerald)">
                            <?php echo e(strtoupper(substr(auth()->user()->name, 0, 1))); ?>

                        </div>
                        <span><?php echo e(auth()->user()->name); ?></span>
                        <i class="fas fa-chevron-down text-gray-400 text-xs"></i>
                    </button>
                    <div x-show="open" @click.outside="open = false"
                         class="absolute right-0 mt-2 w-48 bg-white rounded-xl border border-gray-200 shadow-lg overflow-hidden z-50"
                         x-transition>
                        <div class="border-t border-gray-100"></div>
                        <form action="<?php echo e(route('user.logout')); ?>" method="POST">
                            <?php echo csrf_field(); ?>
                            <button type="submit"
                                    class="w-full text-left px-4 py-2.5 text-sm text-red-500 hover:bg-red-50">
                             Logout
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            
            <button @click="mobileMenu = !mobileMenu" class="md:hidden p-2">
                <i class="fas fa-bars text-gray-700 text-lg"></i>
            </button>
        </div>

        
        <div x-show="mobileMenu" x-transition
             class="md:hidden bg-white border-t border-gray-100 px-5 py-4 space-y-3">
            <a href="<?php echo e(route('user.dashboard')); ?>"
               class="block text-sm font-medium text-gray-700">
               Dashboard
            </a>
            <a href="<?php echo e(route('booking.index')); ?>"
               class="block text-sm font-medium text-gray-700">
                Booking Baru
            </a>
            <a href="<?php echo e(route('user.profile')); ?>"
               class="block text-sm font-medium text-gray-700">
                Profil Saya
            </a>
            <a href="<?php echo e(route('landing')); ?>" target="_blank" rel="noopener noreferrer"
               class="block text-sm font-medium text-gray-700">
                Halaman Utama
            </a>
            <div class="border-t border-gray-100 pt-2"></div>
            <form action="<?php echo e(route('user.logout')); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <button type="submit" class="text-sm font-medium text-red-500">
                    Logout
                </button>
            </form>
        </div>
    </nav>

    
    <?php if(session('success')): ?>
        <div class="max-w-6xl mx-auto px-5 mt-4">
            <div class="rounded-xl px-4 py-3 text-sm font-medium flex items-center gap-2"
                 style="background-color: var(--color-emerald-pale); color: var(--color-emerald)">
                <i class="fas fa-check-circle"></i> <?php echo e(session('success')); ?>

            </div>
        </div>
    <?php endif; ?>
    
    <?php if(session('error')): ?>
        <div class="max-w-6xl mx-auto px-5 mt-4">
            <div class="bg-red-50 border border-red-200 text-red-700 rounded-xl px-4 py-3 text-sm font-medium flex items-center gap-2">
                <i class="fas fa-exclamation-triangle"></i> <?php echo e(session('error')); ?>

            </div>
        </div>
    <?php endif; ?>
    
    <?php if(session('warning')): ?>
        <div class="max-w-6xl mx-auto px-5 mt-4">
            <div class="bg-yellow-50 border border-yellow-200 text-yellow-800 rounded-xl px-4 py-3 text-sm font-medium flex items-center gap-2">
                <i class="fas fa-exclamation-circle"></i> <?php echo e(session('warning')); ?>

            </div>
        </div>
    <?php endif; ?>

    
    <main class="max-w-6xl mx-auto px-5 py-8">
        <?php echo $__env->yieldContent('content'); ?>
    </main>
</div>

<?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html><?php /**PATH C:\xampp\htdocs\circumcare\resources\views/layouts/user.blade.php ENDPATH**/ ?>