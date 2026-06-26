@extends('layouts.app')
@section('title', 'Artikel & Panduan Sunat - CircumCare')
@section('meta_desc',
    'Baca artikel dan panduan lengkap tentang sunat modern, tips perawatan, dan persiapan sebelum
    sunat.')

@section('content')

    <style>
        .article-card {
            transition: all 0.3s ease;
        }

        .article-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 24px rgba(0, 0, 0, 0.1);
        }

        .featured-card {
            transition: all 0.3s ease;
        }

        .featured-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
        }

        .category-filter {
            transition: all 0.2s ease;
        }

        .category-filter.active {
            background-color: #0d7a5f;
            color: white;
        }

        .category-filter:hover:not(.active) {
            background-color: #e6f7f2;
            color: #0d7a5f;
        }

        .hero-pattern {
            background: linear-gradient(135deg, #0d7a5f 0%, #0a5e4a 100%);
        }
    </style>

    {{-- Hero Section --}}
    <section class="relative py-20 hero-pattern text-white overflow-hidden">
        <div class="absolute inset-0 opacity-10">
            <i class="fas fa-newspaper text-8xl absolute -right-10 -top-10"></i>
            <i class="fas fa-book-open text-6xl absolute -left-10 -bottom-10"></i>
            <i class="fas fa-graduation-cap text-7xl absolute top-20 right-20"></i>
            <i class="fas fa-stethoscope text-8xl absolute bottom-20 left-20"></i>
        </div>
        <div class="relative max-w-7xl mx-auto px-5 text-center">
            <div class="inline-flex items-center gap-2 bg-white/20 rounded-full px-4 py-2 mb-4 backdrop-blur-sm">
                <i class="fas fa-graduation-cap text-white"></i>
                <span class="text-sm font-semibold">Edukasi Sunat Modern</span>
            </div>
            <h1 class="text-4xl lg:text-5xl font-bold mb-4">
                <i class="fas fa-newspaper mr-3"></i> Artikel & Panduan
            </h1>
            <p class="text-lg text-white/80 max-w-2xl mx-auto">
                Temukan informasi lengkap seputar sunat modern, tips perawatan, dan panduan persiapan untuk buah hati Anda.
            </p>
        </div>
    </section>

    {{-- Search & Filter Section --}}
    <section class="py-8 bg-white border-b border-gray-100 sticky top-16 z-30 shadow-sm">
        <div class="max-w-7xl mx-auto px-5">
            <div class="flex flex-col md:flex-row gap-4 justify-between items-center">
                {{-- Filter Kategori --}}
                <div class="flex flex-wrap gap-2 justify-center">
                    <a href="{{ route('articles.index') }}"
                        class="category-filter px-4 py-2 rounded-full text-sm font-semibold transition-all {{ !request('category') ? 'bg-emerald-600 text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
                        <i class="fas fa-list mr-1"></i> Semua
                    </a>
                    @foreach ($categories as $category)
                        <a href="{{ route('articles.index', ['category' => $category]) }}"
                            class="category-filter px-4 py-2 rounded-full text-sm font-semibold transition-all {{ request('category') == $category ? 'bg-emerald-600 text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
                            <i class="fas fa-tag mr-1"></i> {{ $category }}
                        </a>
                    @endforeach
                </div>

                {{-- Sorting --}}
                <div class="flex items-center gap-2">
                    <i class="fas fa-sort text-gray-400"></i>
                    <select id="sort-select"
                        class="text-sm border border-gray-200 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                        <option value="latest" {{ request('sort') == 'latest' ? 'selected' : '' }}>Terbaru</option>
                        <option value="oldest" {{ request('sort') == 'oldest' ? 'selected' : '' }}>Terlama</option>
                        <option value="popular" {{ request('sort') == 'popular' ? 'selected' : '' }}>Terpopuler</option>
                        <option value="title_asc" {{ request('sort') == 'title_asc' ? 'selected' : '' }}>Judul A-Z</option>
                        <option value="title_desc" {{ request('sort') == 'title_desc' ? 'selected' : '' }}>Judul Z-A
                        </option>
                    </select>
                </div>
            </div>
        </div>
    </section>

    {{-- Featured Article --}}
    @if ($featuredArticle && !request('category') && !request('search'))
        <section class="py-12 bg-gray-50">
            <div class="max-w-7xl mx-auto px-5">
                <div
                    class="featured-card bg-white rounded-2xl overflow-hidden shadow-lg hover:shadow-xl transition-all duration-300">
                    <div class="grid grid-cols-1 lg:grid-cols-2">
                        @if ($featuredArticle->thumbnail_url)
                            <img src="{{ $featuredArticle->thumbnail_url }}" alt="{{ $featuredArticle->title }}"
                                class="h-64 lg:h-96 w-full object-cover">
                        @else
                            <div
                                class="h-64 lg:h-96 bg-gradient-to-br from-emerald-pale to-emerald/20 flex items-center justify-center">
                                <div class="text-6xl animate-pulse">
                                    {!! $featuredArticle->icon ?: '<i class="fas fa-newspaper text-emerald"></i>' !!}
                                </div>
                            </div>
                        @endif
                        <div class="p-8">
                            <div
                                class="inline-flex items-center gap-1 px-2 py-1 rounded-full bg-emerald-100 text-emerald-700 text-xs font-semibold mb-3">
                                <i class="fas fa-star"></i> Artikel Unggulan
                            </div>
                            <div class="text-xs text-gray-400 flex items-center gap-3 mb-3 flex-wrap">
                                <span><i class="far fa-calendar-alt mr-1"></i>
                                    {{ $featuredArticle->published_at->translatedFormat('d F Y') }}</span>
                                <span><i class="far fa-clock mr-1"></i> {{ $featuredArticle->read_minutes }} menit
                                    baca</span>
                                <span><i class="fas fa-tag mr-1"></i> {{ $featuredArticle->category }}</span>
                                @if ($featuredArticle->views)
                                    <span><i class="fas fa-eye mr-1"></i> {{ number_format($featuredArticle->views) }}
                                        dilihat</span>
                                @endif
                            </div>
                            <h2 class="text-2xl lg:text-3xl font-bold text-gray-800 mt-2 mb-4">
                                {{ $featuredArticle->title }}</h2>
                            <p class="text-gray-600 leading-relaxed mb-6">
                                {{ Str::limit($featuredArticle->description, 150) }}</p>
                            <a href="{{ route('articles.show', $featuredArticle->slug) }}"
                                class="inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white px-6 py-3 rounded-lg font-semibold transition-all shadow-md hover:shadow-lg">
                                Baca Selengkapnya <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @endif

    {{-- Articles Grid --}}
    <section class="py-12">
        <div class="max-w-7xl mx-auto px-5">
            @if ($articles->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach ($articles as $article)
                        <div
                            class="article-card bg-white rounded-2xl overflow-hidden shadow-lg hover:shadow-xl transition-all duration-300">
                            {{-- Thumbnail / Icon Header --}}
                            @if ($article->thumbnail_url)
                                <img src="{{ $article->thumbnail_url }}" alt="{{ $article->title }}"
                                    class="w-full h-40 object-cover">
                            @else
                                <div class="h-40 flex items-center justify-center text-6xl transition-transform group-hover:scale-105 duration-300"
                                    style="background-color: var(--color-emerald-pale)">
                                    {!! $article->icon ?: '<i class="fas fa-newspaper text-emerald"></i>' !!}
                                </div>
                            @endif

                            {{-- Content --}}
                            <div class="p-5">
                                {{-- Category Badge --}}
                                <div
                                    class="inline-flex items-center gap-1 px-2 py-1 rounded-full bg-emerald-100 text-emerald-700 text-xs font-semibold mb-3">
                                    <i class="fas fa-tag"></i> {{ $article->category }}
                                </div>

                                {{-- Meta Info --}}
                                <div class="text-xs text-gray-400 flex items-center gap-3 mb-3 flex-wrap">
                                    <span><i class="far fa-calendar-alt mr-1"></i>
                                        {{ $article->published_at->translatedFormat('d M Y') }}</span>
                                    <span><i class="far fa-clock mr-1"></i> {{ $article->read_minutes }} menit</span>
                                    @if ($article->views)
                                        <span><i class="fas fa-eye mr-1"></i> {{ number_format($article->views) }}</span>
                                    @endif
                                </div>

                                {{-- Title --}}
                                <h3
                                    class="text-lg font-bold text-gray-800 mb-2 line-clamp-2 hover:text-emerald-600 transition-colors">
                                    {{ $article->title }}</h3>

                                {{-- Description --}}
                                <p class="text-sm text-gray-500 leading-relaxed line-clamp-3 mb-4">
                                    {{ Str::limit($article->description, 100) }}</p>

                                {{-- Read More Link --}}
                                <a href="{{ route('articles.show', $article->slug) }}"
                                    class="inline-flex items-center gap-2 text-sm font-semibold text-emerald-600 hover:text-emerald-700 transition-all hover:gap-3">
                                    Baca Selengkapnya <i class="fas fa-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- Pagination --}}
                <div class="mt-12">
                    {{ $articles->links() }}
                </div>
            @else
                {{-- Empty State --}}
                <div class="text-center py-16">
                    <div class="w-24 h-24 mx-auto mb-4 rounded-full bg-gray-100 flex items-center justify-center">
                        <i class="fas fa-newspaper-slash text-4xl text-gray-400"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-700 mb-2">Belum Ada Artikel</h3>
                    <p class="text-gray-500">Belum ada artikel yang dipublikasikan saat ini.</p>
                    @if (request('search'))
                        <a href="{{ route('articles.index') }}"
                            class="inline-flex items-center gap-2 mt-4 text-emerald-600 hover:text-emerald-700 transition-colors">
                            <i class="fas fa-arrow-left"></i> Kembali ke Semua Artikel
                        </a>
                    @endif
                </div>
            @endif
        </div>
    </section>

    <script>
        // Sorting functionality
        document.getElementById('sort-select')?.addEventListener('change', function() {
            const url = new URL(window.location.href);
            url.searchParams.set('sort', this.value);
            window.location.href = url.toString();
        });

        // Smooth scroll for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(function(anchor) {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth'
                    });
                }
            });
        });
    </script>

@endsection
