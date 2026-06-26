@extends('layouts.app')

@section('title', 'CircumCare – Layanan Sunat Modern & Terpercaya')
@section('meta_desc', 'Booking jadwal sunat online mudah, cepat, dan terkonfirmasi. Metode modern tanpa rasa sakit. Dokter berpengalaman. GRATIS konsultasi!')

@push('styles')
    <link rel="preload" as="image" href="{{ asset('logo.webp') }}" type="image/webp">
@endpush

@section('content')

<style>
    @keyframes float {
        0%, 100% { transform: translateY(0px); }
        50% { transform: translateY(-20px); }
    }
    
    @keyframes fadeInUpLanding {
        from { opacity: 0; transform: translateY(30px); }
        to { opacity: 1; transform: translateY(0); }
    }
    
    @keyframes scaleIn {
        from { opacity: 0; transform: scale(0.9); }
        to { opacity: 1; transform: scale(1); }
    }
    
    @keyframes slow-drift {
        0%, 100% { transform: translate(0, 0) scale(1); }
        25% { transform: translate(30px, -20px) scale(1.05); }
        50% { transform: translate(-20px, 10px) scale(0.95); }
        75% { transform: translate(10px, 30px) scale(1.02); }
    }
    
    .animate-float {
        animation: float 6s ease-in-out infinite;
    }
    .animate-fadeInUp {
        animation: fadeInUpLanding 0.8s ease-out forwards;
    }
    .animate-scaleIn {
        animation: scaleIn 0.5s ease-out forwards;
    }
    .delay-1 { animation-delay: 0.2s; }
    .delay-2 { animation-delay: 0.4s; }
    .delay-3 { animation-delay: 0.6s; }
    .delay-4 { animation-delay: 0.8s; }

    /* Dot grid background pattern */
    .bg-dot-grid {
        background-image: radial-gradient(circle, rgba(16, 185, 129, 0.12) 1px, transparent 1px);
        background-size: 30px 30px;
    }

    @keyframes slow-drift {
        0%, 100% { transform: translate(0, 0) scale(1); }
        25% { transform: translate(30px, -20px) scale(1.05); }
        50% { transform: translate(-20px, 10px) scale(0.95); }
        75% { transform: translate(10px, 30px) scale(1.02); }
    }

    .animate-drift {
        animation: slow-drift 20s ease-in-out infinite;
    }
    .animate-drift-reverse {
        animation: slow-drift 25s ease-in-out infinite reverse;
    }
    .animate-drift-slow {
        animation: slow-drift 30s ease-in-out infinite;
    }
</style>

{{-- ═══════════════════════════════════════
     HERO SECTION - MODERN & BOLD
═══════════════════════════════════════ --}}
<section class="relative min-h-screen flex items-center overflow-hidden bg-dot-grid" style="background: linear-gradient(135deg, #f5f7fa 0%, #e8edf2 100%)">
    
    {{-- Decorative Elements --}}
    <div class="absolute inset-0 overflow-hidden pointer-events-none" aria-hidden="true">
        <!-- Large drifting blurs -->
        <div class="absolute -top-20 -left-20 w-[500px] h-[500px] bg-emerald-300/20 rounded-full blur-[100px] animate-drift"></div>
        <div class="absolute bottom-0 right-0 w-[600px] h-[600px] bg-purple-300/20 rounded-full blur-[120px] animate-drift-reverse"></div>
        <div class="absolute top-1/3 right-1/4 w-[400px] h-[400px] bg-amber-200/20 rounded-full blur-[80px] animate-drift-slow"></div>
        
        <!-- Original shapes -->
        <div class="absolute top-20 left-10 w-72 h-72 bg-emerald/10 rounded-full blur-3xl"></div>
        <div class="absolute bottom-20 right-10 w-96 h-96 bg-gold/10 rounded-full blur-3xl"></div>
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[800px] h-[800px] border border-emerald/20 rounded-full"></div>
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[600px] h-[600px] border border-emerald/10 rounded-full"></div>
    </div>

    <div class="relative max-w-7xl mx-auto px-5 py-20 w-full">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            
            {{-- Left Content --}}
            <div class="space-y-7">
                {{-- Trust Badge
                <div class="inline-flex items-center gap-2 bg-white/80 backdrop-blur-sm border border-emerald-100 rounded-full px-4 py-1.5 animate-fadeInUp shadow-sm">
                    <span class="w-2 h-2 rounded-full bg-emerald animate-pulse"></span>
                    <span class="text-xs font-semibold text-emerald-700 tracking-wide">Dipercaya 10.000+ Keluarga</span>
                </div> --}}

                {{-- Main Heading --}}
                <div class="space-y-4">
                    <h1 class="text-5xl lg:text-6xl xl:text-7xl leading-tight font-extrabold text-gray-900 animate-fadeInUp delay-1">
                        Sunat Modern
                        <span class="relative inline-block">
                            <span class="relative z-10 text-emerald">Tanpa Rasa Sakit</span>
                            <div class="absolute -bottom-1 left-0 w-full h-1.5 bg-emerald/20 rounded-full"></div>
                        </span>
                    </h1>
                    <p class="text-xl text-gray-600 leading-relaxed max-w-lg animate-fadeInUp delay-2">
                        Layanan sunat terbaik dengan metode terkini, dokter berpengalaman, 
                        dan proses cepat. Booking online, konfirmasi instan via WhatsApp.
                    </p>
                </div>

                {{-- CTA Buttons --}}
                <div class="flex flex-wrap gap-4 animate-fadeInUp delay-3">
                    <a href="{{ route('booking.index') }}" 
                       class="group relative inline-flex items-center gap-3 bg-gradient-to-r from-emerald-500 to-emerald-600 text-white px-8 py-4 rounded-full font-bold hover:from-emerald-600 hover:to-emerald-700 transition-all duration-300 shadow-lg hover:shadow-xl hover:-translate-y-1 active:scale-[0.98]">
                        <i class="fas fa-calendar-alt"></i>
                        <span>Booking Sekarang</span>
                        <i class="fas fa-arrow-right group-hover:translate-x-1 transition-transform"></i>
                    </a>
                    <a href="#metode" 
                       class="inline-flex items-center gap-2 bg-white/80 backdrop-blur-sm text-gray-700 px-8 py-4 rounded-full font-semibold border-2 border-gray-200 hover:border-emerald hover:text-emerald hover:bg-white transition-all duration-300 shadow-sm">
                        <span>Lihat Metode</span>
                    </a>
                </div>

                {{-- Stats Card --}}
                <div class="bg-white/60 backdrop-blur-md rounded-3xl p-6 border border-white/80 shadow-xl animate-fadeInUp delay-4"
                    x-data="{ 
                        patients: 0, doctors: 0, branches: 0,
                        targetPatients: {{ $stats['total_patients'] }},
                        targetDoctors: {{ $stats['total_doctors'] }},
                        targetBranches: {{ $stats['total_branches'] }},
                        animate() {
                            const duration = 2000, step = 20;
                            const pStep = Math.ceil(this.targetPatients / (duration / step));
                            const dStep = Math.ceil(this.targetDoctors / (duration / step));
                            const bStep = Math.ceil(this.targetBranches / (duration / step));
                            const timer = setInterval(() => {
                                let done = true;
                                if (this.patients < this.targetPatients) { this.patients = Math.min(this.patients + pStep, this.targetPatients); done = false; }
                                if (this.doctors < this.targetDoctors) { this.doctors = Math.min(this.doctors + dStep, this.targetDoctors); done = false; }
                                if (this.branches < this.targetBranches) { this.branches = Math.min(this.branches + bStep, this.targetBranches); done = false; }
                                if (done) clearInterval(timer);
                            }, step);
                        }
                    }"
                    x-init="setTimeout(() => animate(), 300)">
                    <div class="grid grid-cols-3 divide-x divide-gray-200/60">
                        <div class="flex flex-col items-center justify-center px-2 text-center">
                            <div class="flex items-center justify-center gap-2 text-2xl lg:text-3xl font-black text-emerald">
                                <i class="fas fa-users text-emerald"></i>
                                <span x-text="patients.toLocaleString()">0</span>+
                            </div>
                            <div class="text-[10px] lg:text-xs text-gray-500 font-bold uppercase tracking-widest mt-1">Pasien Puas</div>
                        </div>
                        <div class="flex flex-col items-center justify-center px-2 text-center">
                            <div class="flex items-center justify-center gap-2 text-2xl lg:text-3xl font-black text-emerald">
                                <i class="fas fa-user-md text-emerald"></i>
                                <span x-text="doctors.toLocaleString()">0</span>+
                            </div>
                            <div class="text-[10px] lg:text-xs text-gray-500 font-bold uppercase tracking-widest mt-1">Dokter Ahli</div>
                        </div>
                        <div class="flex flex-col items-center justify-center px-2 text-center">
                            <div class="flex items-center justify-center gap-2 text-2xl lg:text-3xl font-black text-emerald">
                                <i class="fas fa-hospital text-emerald"></i>
                                <span x-text="branches.toLocaleString()">0</span>+
                            </div>
                            <div class="text-[10px] lg:text-xs text-gray-500 font-bold uppercase tracking-widest mt-1">Cabang</div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Right Content - Logo --}}
            <div class="flex items-center justify-center animate-fadeInUp delay-2">
                <img src="{{ asset('logo.webp') }}" alt="CircumCare Logo" width="300" height="300" class="max-w-full h-auto w-48 lg:w-80 drop-shadow-2xl" loading="eager">
            </div>
        </div>
    </div>
</section>

{{-- ═══════════════════════════════════════
     BENEFITS SECTION - WHY CHOOSE US
═══════════════════════════════════════ --}}
<section id="keunggulan" class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-5">
        <div class="text-center mb-16">
            <div class="inline-flex items-center gap-2 bg-emerald-pale rounded-full px-4 py-2 mb-4">                <span class="text-xs font-bold text-emerald uppercase tracking-wide"><i class="fas fa-question-circle"></i> Mengapa CircumCare?</span>
            </div>
            <h2 class="text-4xl lg:text-5xl font-bold text-gray-900 mb-4">
                Kenapa Memilih <span class="text-emerald">Kami</span>?
            </h2>
            <p class="text-gray-600 max-w-2xl mx-auto">Kami berkomitmen memberikan pelayanan terbaik dengan standar medis tertinggi</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            @foreach([
                ['icon' => 'fas fa-user-md', 'title' => 'Dokter Berpengalaman', 'desc' => 'Tim dokter spesialis bedah dengan sertifikasi internasional'],
                ['icon' => 'fas fa-bolt', 'title' => 'Proses Cepat', 'desc' => 'Booking online 2 menit, konfirmasi via WhatsApp instan'],
                ['icon' => 'fas fa-microscope', 'title' => 'Teknologi Modern', 'desc' => 'Metode laser & smart clamp dengan rasa minimal'],
                ['icon' => 'fas fa-hospital', 'title' => 'Fasilitas Steril', 'desc' => 'Ruang tindakan standar rumah sakit dengan alat modern'],
            ] as $benefit)
                <div class="group text-center p-6 rounded-2xl bg-gray-50 hover:bg-white transition-all duration-300 hover:shadow-xl transform hover:-translate-y-2">
                    <div class="w-20 h-20 mx-auto mb-4 rounded-full flex items-center justify-center text-3xl bg-gradient-to-br from-emerald-pale to-emerald/20 group-hover:scale-110 transition-transform">
                        <i class="{{ $benefit['icon'] }} text-emerald"></i>
                    </div>
                    <h3 class="text-lg font-bold text-gray-800 mb-2">{{ $benefit['title'] }}</h3>
                    <p class="text-sm text-gray-500">{{ $benefit['desc'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ═══════════════════════════════════════
     METHODS SECTION - WITH PRICING
═══════════════════════════════════════ --}}
<section id="metode" class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-5">
        <div class="text-center mb-16">
            <div class="inline-flex items-center gap-2 bg-emerald-pale rounded-full px-4 py-2 mb-4">
                <i class="fas fa-microscope text-emerald"></i>
                <span class="text-xs font-bold text-emerald uppercase tracking-wide">Metode Tindakan</span>
            </div>
            <h2 class="text-4xl lg:text-5xl font-bold text-gray-900 mb-4">
                Pilih Metode yang <span class="text-emerald">Tepat</span>
            </h2>
            <p class="text-gray-600 max-w-2xl mx-auto">Semua metode terbukti aman, efektif, dan memiliki tingkat keberhasilan tinggi</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            @forelse($treatmentMethods as $metode)
                <div class="group relative bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2">
                    @if($metode->tag)
                        <div class="absolute top-4 right-4 z-10">
                            <div class="bg-gradient-to-r from-gold to-orange-400 text-white text-xs font-bold px-3 py-1 rounded-full shadow-lg">
                                {{ $metode->tag }}
                            </div>
                        </div>
                    @endif
                    
                    <div class="p-6 text-center">
                        <div class="w-24 h-24 mx-auto mb-4 rounded-full flex items-center justify-center text-4xl bg-gradient-to-br from-emerald-pale to-emerald/20 group-hover:scale-110 transition-transform duration-300">
                            {!! $metode->icon ?: '<i class="fas fa-syringe"></i>' !!}
                        </div>
                        <h3 class="text-xl font-bold text-gray-800 mb-2">{{ $metode->name }}</h3>
                        <p class="text-sm text-gray-500 mb-4">{{ $metode->description ?: 'Prosedur modern dengan hasil optimal' }}</p>
                        
                        @if($metode->duration_minutes)
                            <div class="flex items-center justify-center gap-2 text-xs text-gray-500 mb-3">
                                <i class="far fa-clock"></i>
                                <span>{{ $metode->duration_minutes }} menit</span>
                            </div>
                        @endif
                        
                        <div class="text-2xl font-bold text-emerald mb-4">{{ $metode->formatted_price }}</div>
                        
                        <a href="{{ route('booking.index') }}" 
                           class="inline-flex items-center justify-center gap-2 w-full bg-gray-100 text-gray-700 py-2 rounded-full font-semibold hover:bg-emerald hover:text-white transition-all duration-300 group-hover:shadow-md">
                            <span>Pilih Metode</span>
                            <i class="fas fa-chevron-right group-hover:translate-x-1 transition-transform"></i>
                        </a>
                    </div>
                    
                    <div class="absolute bottom-0 left-0 right-0 h-1 bg-gradient-to-r from-emerald to-gold transform scale-x-0 group-hover:scale-x-100 transition-transform duration-300"></div>
                </div>
            @empty
                <div class="col-span-4 text-center py-10 text-gray-400">Belum ada metode sunat yang tersedia saat ini.</div>
            @endforelse
        </div>
        
        <div class="text-center mt-12">
            <a href="{{ route('booking.index') }}" class="inline-flex items-center gap-2 bg-emerald text-white px-8 py-3 rounded-full font-semibold hover:bg-emerald-dark transition-all duration-300 shadow-lg hover:shadow-xl">
                <i class="fas fa-bullseye"></i>
                <span>Booking Sekarang</span>
                <i class="fas fa-arrow-right"></i>
            </a>
        </div>
    </div>
</section>

{{-- ═══════════════════════════════════════
     TESTIMONIALS SECTION
═══════════════════════════════════════ --}}
<section id="testimoni" class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-5">
        <div class="text-center mb-16">
            <div class="inline-flex items-center gap-2 bg-emerald-pale rounded-full px-4 py-2 mb-4">
                <i class="fas fa-comment-dots text-emerald"></i>
                <span class="text-xs font-bold text-emerald uppercase tracking-wide">Testimoni</span>
            </div>
            <h2 class="text-4xl lg:text-5xl font-bold text-gray-900 mb-4">
                Apa Kata <span class="text-emerald">Mereka</span>?
            </h2>
            <p class="text-gray-600 max-w-2xl mx-auto">Kepercayaan dan kepuasan keluarga adalah prioritas utama kami</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @forelse($testimonials as $review)
                <div class="bg-white rounded-2xl p-6 shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1">
                    <div class="flex gap-1 mb-4">
                        @for($i = 1; $i <= 5; $i++)
                            <i class="fas fa-star {{ $i <= $review->rating ? 'text-gold' : 'text-gray-300' }}"></i>
                        @endfor
                    </div>
                    @if($review->comment)
                    <p class="text-gray-600 leading-relaxed mb-6 italic">"{{ $review->comment }}"</p>
                    @endif
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 rounded-full bg-gradient-to-br from-emerald to-emerald-dark text-white flex items-center justify-center font-bold">
                            {{ strtoupper(substr($review->user->name ?? 'A', 0, 1)) }}
                        </div>
                        <div>
                            <div class="font-bold text-gray-800">{{ $review->user->name ?? 'Anonymous' }}</div>
                            <div class="text-xs text-emerald mt-1"><i class="fas fa-child"></i> Pasien CircumCare</div>
                        </div>
                    </div>
                </div>
            @empty
                @foreach([
                    ['name' => 'Budi Santoso', 'rating' => 5, 'text' => 'Proses cepat dan anak saya tidak trauma. Dokter sangat sabar dan ramah. Booking online mudah, langsung dapat jadwal.', 'avatar' => 'BS'],
                    ['name' => 'Susi Rahayu', 'rating' => 5, 'text' => 'Metode laser sangat membantu. Luka cepat kering, anak sudah bisa main lagi setelah 3 hari. Klinik bersih dan nyaman.', 'avatar' => 'SR'],
                    ['name' => 'Ahmad Nursyam', 'rating' => 5, 'text' => 'Pelayanan sangat profesional dari awal sampai selesai. Sistem booking online memudahkan orang tua yang bekerja.', 'avatar' => 'AN'],
                ] as $testi)
                    <div class="bg-white rounded-2xl p-6 shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1">
                        <div class="flex gap-1 mb-4">
                            @for($i = 1; $i <= 5; $i++)
                                <i class="fas fa-star {{ $i <= $testi['rating'] ? 'text-gold' : 'text-gray-300' }}"></i>
                            @endfor
                        </div>
                        <p class="text-gray-600 leading-relaxed mb-6 italic">"{{ $testi['text'] }}"</p>
                        <div class="flex items-center gap-3">
                            <div class="w-12 h-12 rounded-full bg-gradient-to-br from-emerald to-emerald-dark text-white flex items-center justify-center font-bold">
                                {{ $testi['avatar'] }}
                            </div>
                            <div>
                                <div class="font-bold text-gray-800">{{ $testi['name'] }}</div>
                                <div class="text-xs text-gray-400"><i class="fas fa-map-marker-alt"></i> Jakarta</div>
                                <div class="text-xs text-emerald mt-1"><i class="fas fa-child"></i> Orang Tua Pasien</div>
                            </div>
                        </div>
                    </div>
                @endforeach
            @endforelse
        </div>
        
        {{-- <div class="text-center mt-10">
            <div class="inline-flex items-center gap-1 bg-gray-100 rounded-full px-4 py-2">
                <i class="fas fa-star text-emerald"></i>
                <span class="text-sm font-semibold">Rata-rata rating 4.9 dari 2.500+ review</span>
            </div>
        </div> --}}
    </div>
</section>

{{-- ═══════════════════════════════════════
     ARTIKEL EDUKASI
═══════════════════════════════════════ --}}
<section id="artikel" class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-5">
        <div class="text-center mb-12">
            <div class="inline-flex items-center gap-2 bg-emerald-pale rounded-full px-4 py-2 mb-4">
                <i class="fas fa-graduation-cap text-emerald"></i>
                <span class="text-xs font-bold text-emerald uppercase tracking-wide">Edukasi</span>
            </div>
            <h2 class="text-4xl lg:text-5xl font-bold text-gray-900 mb-4">
                Artikel & <span class="text-emerald">Panduan</span> Sunat
            </h2>
            <p class="text-gray-600 max-w-2xl mx-auto">
                Bacaan informatif untuk mempersiapkan si kecil menjalani sunat
                dengan tenang dan percaya diri.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @forelse($recentArticles as $artikel)
                <a href="{{ route('articles.show', $artikel->slug ?? $artikel->id) }}" 
                   class="group bg-white rounded-2xl overflow-hidden shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-2 block">
                    <div class="h-40 flex items-center justify-center text-5xl transition-transform group-hover:scale-105 duration-300" style="background-color: var(--color-emerald-pale)">
                        {!! $artikel->icon ?: '<i class="fas fa-newspaper text-emerald"></i>' !!}
                    </div>
                    <div class="p-6">
                        <div class="text-xs font-bold uppercase tracking-wider mb-2 inline-flex items-center gap-1 px-2 py-1 rounded-full bg-emerald-100 text-emerald-700">
                            <i class="fas fa-tag"></i> {{ $artikel->category ?? 'Edukasi' }}
                        </div>
                        <h3 class="text-lg font-bold text-gray-800 mb-2 line-clamp-2 group-hover:text-emerald-600 transition-colors">{{ $artikel->title }}</h3>
                        <p class="text-sm text-gray-500 leading-relaxed line-clamp-3 mb-4">{{ $artikel->description ?? 'Baca artikel lengkap untuk informasi lebih lanjut.' }}</p>
                        <div class="flex justify-between items-center">
                            <div class="flex gap-3 text-xs text-gray-400">
                                <span class="flex items-center gap-1"><i class="far fa-calendar-alt"></i> {{ $artikel->published_at->translatedFormat('d M Y') }}</span>
                                <span class="flex items-center gap-1"><i class="far fa-clock"></i> {{ $artikel->read_minutes }} menit baca</span>
                            </div>
                            <span class="inline-flex items-center gap-1 text-sm font-semibold text-emerald-600 group-hover:gap-2 transition-all">
                                Baca <i class="fas fa-arrow-right"></i>
                            </span>
                        </div>
                    </div>
                </a>
            @empty
                <div class="col-span-3 text-center py-12 text-gray-400">
                    <i class="fas fa-newspaper-slash text-5xl mb-3 block"></i>
                    <p>Belum ada artikel yang dipublikasikan.</p>
                </div>
            @endforelse
        </div>
        
        {{-- Tombol Baca Semua Artikel --}}
        @if($totalArticles > 3)
        <div class="text-center mt-12">
            <a href="{{ route('articles.index') }}" 
               class="inline-flex items-center gap-3 bg-emerald-600 hover:bg-emerald-700 text-white px-8 py-3 rounded-full font-semibold transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                <i class="fas fa-book-open"></i>
                <span>Baca Semua Artikel</span>
                <i class="fas fa-arrow-right"></i>
            </a>
        </div>
        @endif
    </div>
</section>

{{-- ═══════════════════════════════════════
     BRANCHES SECTION
═══════════════════════════════════════ --}}
<section id="lokasi" class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-5">
        <div class="text-center mb-16">
            <div class="inline-flex items-center gap-2 bg-emerald-pale rounded-full px-4 py-2 mb-4">
                <i class="fas fa-map-marker-alt text-emerald"></i>
                <span class="text-xs font-bold text-emerald uppercase tracking-wide">Lokasi Strategis</span>
            </div>
            <h2 class="text-4xl lg:text-5xl font-bold text-gray-900 mb-4">
                Temukan <span class="text-emerald">Cabang</span> Terdekat
            </h2>
            <p class="text-gray-600 max-w-2xl mx-auto">Kami hadir di lokasi strategis untuk memudahkan akses keluarga Anda</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            @forelse($branches as $branch)
                <div class="bg-white rounded-2xl overflow-hidden shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-2">
                    <div class="h-32 bg-gradient-to-r from-emerald-pale to-emerald/20 flex items-center justify-center">
                        <i class="fas fa-hospital-user text-5xl text-emerald"></i>
                    </div>
                    <div class="p-6">
                        <h3 class="text-xl font-bold text-gray-800 mb-2">{{ $branch->name }}</h3>
                        <p class="text-sm text-gray-500 mb-4"><i class="fas fa-location-dot"></i> {{ $branch->address }}, {{ $branch->city }}</p>
                        <div class="space-y-2 text-sm mb-4">
                            <div class="flex items-center gap-2 text-gray-600">
                                <i class="far fa-clock"></i>
                                <span>{{ substr($branch->open_time, 0, 5) }} - {{ substr($branch->close_time, 0, 5) }} WIB</span>
                            </div>
                            @if($branch->phone)
                            <div class="flex items-center gap-2 text-gray-600">
                                <i class="fas fa-phone"></i>
                                <span>{{ $branch->phone }}</span>
                            </div>
                            @endif
                        </div>
                        <a href="{{ route('booking.index') }}" class="inline-flex items-center justify-between w-full bg-emerald text-white px-4 py-2 rounded-full font-semibold hover:bg-emerald-dark transition-all duration-300">
                            <span>Booking di sini</span>
                            <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            @empty
                <div class="col-span-3 text-center py-10 text-gray-400">Informasi cabang belum tersedia.</div>
            @endforelse
        </div>
    </div>
</section>

{{-- ═══════════════════════════════════════
     FAQ SECTION - ACCORDION
═══════════════════════════════════════ --}}
<section id="faq" class="py-20 bg-white">
    <div class="max-w-4xl mx-auto px-5">
        <div class="text-center mb-16">
            <div class="inline-flex items-center gap-2 bg-emerald-pale rounded-full px-4 py-2 mb-4">
                <i class="fas fa-question-circle text-emerald"></i>
                <span class="text-xs font-bold text-emerald uppercase tracking-wide">Frequently Asked Questions</span>
            </div>
            <h2 class="text-4xl lg:text-5xl font-bold text-gray-900 mb-4">
                Pertanyaan yang <span class="text-emerald">Sering Diajukan</span>
            </h2>
            <p class="text-gray-600">Temukan jawaban dari pertanyaan yang paling sering ditanyakan</p>
        </div>

        <div class="space-y-4" x-data="{ open: null }">
            @foreach([
                ['q' => 'Apakah sunat menggunakan anestesi?', 'a' => 'Ya, semua prosedur sunat menggunakan anestesi lokal (bius lokal) sehingga anak tidak merasakan sakit selama tindakan berlangsung. Anestesi diberikan oleh dokter spesialis dengan dosis yang aman sesuai usia dan berat badan anak.'],
                ['q' => 'Berapa lama proses pemulihan?', 'a' => 'Pemulihan tergantung metode yang dipilih. Metode laser: 3-5 hari, Smart Clamp: 5-7 hari, Konvensional: 10-14 hari. Kami memberikan panduan perawatan lengkap dan obat-obatan untuk mempercepat pemulihan.'],
                ['q' => 'Apakah ada efek samping?', 'a' => 'Efek samping sangat minimal jika mengikuti panduan perawatan. Beberapa anak mungkin mengalami sedikit bengkak atau kemerahan yang normal dan akan hilang dalam 2-3 hari. Jika ada keluhan, tim medis kami siap membantu 24 jam.'],
                ['q' => 'Bagaimana cara booking online?', 'a' => 'Booking sangat mudah: 1) Pilih cabang dan metode, 2) Pilih dokter dan jadwal, 3) Isi data pasien, 4) Bayar DP 30%, 5) Konfirmasi via WhatsApp. Seluruh proses hanya 2-3 menit!'],
                ['q' => 'Apakah bisa reschedule jadwal?', 'a' => 'Bisa. Reschedule dapat dilakukan maksimal H-1 dari jadwal awal melalui WhatsApp admin. Tidak ada biaya tambahan untuk reschedule, kecuali jika dilakukan kurang dari 24 jam sebelum jadwal.'],
                ['q' => 'Apakah ada garansi jika terjadi komplikasi?', 'a' => 'Ya, CircumCare memberikan garansi layanan berupa kontrol gratis dalam 7 hari pasca tindakan. Jika terjadi komplikasi yang memerlukan penanganan lebih lanjut, akan ditangani oleh dokter yang sama tanpa biaya tambahan.'],
            ] as $i => $faq)
                <div class="bg-gray-50 rounded-2xl overflow-hidden hover:shadow-md transition-all duration-300">
                    <button @click="open === {{ $i }} ? open = null : open = {{ $i }}"
                            class="w-full flex justify-between items-center p-6 text-left font-semibold text-gray-800 hover:bg-gray-100 transition-all duration-300">
                        <span class="text-lg"><i class="fas fa-question-circle text-emerald mr-2"></i> {{ $faq['q'] }}</span>
                        <span class="w-8 h-8 rounded-full flex items-center justify-center bg-emerald text-white transition-transform duration-300"
                              :class="{ 'rotate-45': open === {{ $i }} }">
                            <i class="fas fa-plus"></i>
                        </span>
                    </button>
                    <div x-show="open === {{ $i }}" x-collapse>
                        <div class="px-6 pb-6 text-gray-600 leading-relaxed border-t border-gray-200 pt-4">
                            <i class="fas fa-reply-all text-emerald mr-2"></i> {{ $faq['a'] }}
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ═══════════════════════════════════════
     FINAL CTA SECTION - STRONG
═══════════════════════════════════════ --}}
<section class="py-20 px-5">
    <div class="max-w-6xl mx-auto">
        <div class="relative rounded-3xl overflow-hidden bg-gradient-to-r from-emerald-dark to-emerald p-12 text-center">
            <div class="absolute inset-0 opacity-10" style="background-image: url('data:image/svg+xml,%3Csvg width="60" height="60" viewBox="0 0 60 60" xmlns="http://www.w3.org/2000/svg"%3E%3Cg fill="none" fill-rule="evenodd"%3E%3Cg fill="%23ffffff" fill-opacity="0.4"%3E%3Cpath d="M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z"/%3E%3C/g%3E%3C/g%3E%3C/svg%3E')"></div>
            
            <div class="relative">
                <div class="inline-flex items-center gap-2 bg-white/20 rounded-full px-4 py-2 mb-6 backdrop-blur-sm">
                    <i class="fas fa-bullhorn text-2xl text-white"></i>
                    <span class="text-sm font-bold text-white">Promo Terbatas!</span>
                </div>
                
                <h2 class="text-4xl lg:text-5xl font-bold text-white mb-4">
                    Siap Booking untuk Buah Hati?
                </h2>
                <p class="text-white/90 text-lg mb-8 max-w-2xl mx-auto">
                    Dapatkan diskon 10% untuk 50 pendaftar pertama bulan ini! 
                    Booking sekarang, bayar DP, jadwal langsung terkonfirmasi.
                </p>
                
                <div class="flex flex-wrap gap-4 justify-center">
                    <a href="{{ route('booking.index') }}" class="inline-flex items-center gap-3 bg-white text-emerald px-8 py-4 rounded-full font-bold hover:bg-gray-100 transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                        <i class="fas fa-calendar-alt"></i>
                        <span>Booking Sekarang</span>
                        <i class="fas fa-arrow-right"></i>
                    </a>
                    <a href="https://wa.me/628001234567?text=Halo%20CircumCare%2C%20saya%20ingin%20konsultasi%20tentang%20sunat%20anak%20saya" 
                       target="_blank" rel="noopener noreferrer"
                       class="inline-flex items-center gap-2 bg-white/20 text-white px-8 py-4 rounded-full font-semibold hover:bg-white/30 transition-all duration-300 backdrop-blur-sm">
                        <i class="fab fa-whatsapp"></i>
                        <span>Konsultasi Gratis</span>
                    </a>
                </div>
                
                <div class="flex justify-center gap-8 mt-10 pt-6 border-t border-white/20">
                    <div class="text-center">
                        <i class="fas fa-check-circle text-2xl text-white"></i>
                        <div class="text-xs text-white/80">Tanpa Rasa Sakit</div>
                    </div>
                    <div class="text-center">
                        <i class="fas fa-user-md text-2xl text-white"></i>
                        <div class="text-xs text-white/80">Dokter Ahli</div>
                    </div>
                    <div class="text-center">
                        <i class="fas fa-shield-alt text-2xl text-white"></i>
                        <div class="text-xs text-white/80">Garansi Layanan</div>
                    </div>
                    <div class="text-center">
                        <i class="fas fa-lock text-2xl text-white"></i>
                        <div class="text-xs text-white/80">Pembayaran Aman</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection