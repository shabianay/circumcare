@extends('layouts.app')

{{-- SEO Meta Tags --}}
@section('title', $article->title . ' | CircumCare')
@section('meta_desc', Str::limit(strip_tags($article->description), 155))
@section('meta_keywords', $article->category . ', sunat, sunat modern, sunat anak, ' . $article->title)

@push('meta')
    <meta property="og:type" content="article">
    <meta property="og:url" content="{{ request()->url() }}">
    <meta property="og:title" content="{{ $article->title }} | CircumCare">
    <meta property="og:description" content="{{ Str::limit(strip_tags($article->description), 155) }}">
    <meta property="og:image" content="{{ $article->thumbnail_url ?? asset('images/og-image.jpg') }}">
    <meta property="og:site_name" content="CircumCare">
    <meta property="article:published_time" content="{{ $article->published_at->toIso8601String() }}">
    <meta property="article:modified_time" content="{{ $article->updated_at->toIso8601String() }}">
    <meta property="article:section" content="{{ $article->category }}">

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:url" content="{{ request()->url() }}">
    <meta name="twitter:title" content="{{ $article->title }} | CircumCare">
    <meta name="twitter:description" content="{{ Str::limit(strip_tags($article->description), 155) }}">
    <meta name="twitter:image" content="{{ $article->thumbnail_url ?? asset('images/og-image.jpg') }}">

    <link rel="canonical" href="{{ request()->url() }}">
    <meta name="author" content="CircumCare">
    <meta name="robots" content="index, follow, max-image-preview:large">

    <script type="application/ld+json">
    {
        "@@context": "https://schema.org",
        "@type": "Article",
        "headline": "{{ addslashes($article->title) }}",
        "description": "{{ addslashes(Str::limit(strip_tags($article->description), 155)) }}",
        "image": "{{ $article->thumbnail_url ?? asset('images/og-image.jpg') }}",
        "datePublished": "{{ $article->published_at->toIso8601String() }}",
        "dateModified": "{{ $article->updated_at->toIso8601String() }}",
        "author": {"@type": "Organization", "name": "CircumCare"},
        "publisher": {
            "@type": "Organization",
            "name": "CircumCare",
            "logo": {"@type": "ImageObject", "url": "{{ asset('images/logo.png') }}"}
        },
        "mainEntityOfPage": {"@type": "WebPage", "@id": "{{ request()->url() }}"}
    }
    </script>

    <script type="application/ld+json">
    {
        "@@context": "https://schema.org",
        "@type": "BreadcrumbList",
        "itemListElement": [
            {"@type": "ListItem", "position": 1, "name": "Beranda", "item": "{{ route('landing') }}"},
            {"@type": "ListItem", "position": 2, "name": "Artikel", "item": "{{ route('articles.index') }}"},
            {"@type": "ListItem", "position": 3, "name": "{{ addslashes($article->title) }}", "item": "{{ request()->url() }}"}
        ]
    }
    </script>
@endpush

@section('content')

    <style>
        .article-content {
            font-size: 1.05rem;
            line-height: 1.8;
            color: #374151;
        }

        .article-content p {
            margin-bottom: 1.25rem;
        }

        .article-content h2 {
            font-size: 1.5rem;
            font-weight: bold;
            margin-top: 2rem;
            margin-bottom: 1rem;
            color: #1f2937;
        }

        .article-content h2:before {
            content: "📌 ";
            font-size: 1.2rem;
        }

        .article-content h3 {
            font-size: 1.25rem;
            font-weight: bold;
            margin-top: 1.5rem;
            margin-bottom: 0.75rem;
            color: #1f2937;
        }

        .article-content h3:before {
            content: "🔹 ";
        }

        .article-content ul,
        .article-content ol {
            margin-bottom: 1.25rem;
            padding-left: 1.5rem;
        }

        .article-content li {
            margin-bottom: 0.5rem;
        }

        .article-content img {
            max-width: 100%;
            border-radius: 0.75rem;
            margin: 1.5rem 0;
            height: auto;
        }

        .article-content blockquote {
            border-left: 4px solid #0d7a5f;
            padding-left: 1rem;
            margin: 1.5rem 0;
            font-style: italic;
            color: #4b5563;
            background: #f9fafb;
            padding: 1rem;
            border-radius: 0.5rem;
        }

        .article-content table {
            width: 100%;
            border-collapse: collapse;
            margin: 1.5rem 0;
        }

        .article-content th,
        .article-content td {
            border: 1px solid #e5e7eb;
            padding: 0.75rem;
            text-align: left;
        }

        .article-content th {
            background-color: #f3f4f6;
            font-weight: 600;
        }

        .share-button {
            transition: all 0.2s ease;
        }

        .share-button:hover {
            transform: translateY(-2px);
        }

        .breadcrumb {
            font-size: 0.875rem;
        }

        .breadcrumb a {
            transition: color 0.2s ease;
        }

        .reading-progress {
            position: fixed;
            top: 0;
            left: 0;
            width: 0%;
            height: 3px;
            background: linear-gradient(90deg, #0d7a5f, #c9a84c);
            z-index: 1000;
            transition: width 0.3s ease;
        }

        .table-of-contents {
            background: #f9fafb;
            border-radius: 1rem;
            padding: 1.5rem;
            margin-bottom: 2rem;
        }

        .table-of-contents h4 {
            font-size: 1.1rem;
            font-weight: bold;
            margin-bottom: 1rem;
            color: #1f2937;
        }

        .table-of-contents ul {
            list-style: none;
            padding-left: 0;
            margin-bottom: 0;
        }

        .table-of-contents li {
            margin-bottom: 0.5rem;
        }

        .table-of-contents a {
            color: #4b5563;
            text-decoration: none;
            transition: color 0.2s ease;
        }

        .table-of-contents a:hover {
            color: #0d7a5f;
        }
    </style>

    {{-- Reading Progress Bar --}}
    <div id="readingProgress" class="reading-progress"></div>

    {{-- Breadcrumb --}}
    <div class="bg-gray-50 border-b border-gray-100">
        <div class="max-w-4xl mx-auto px-5 py-4">
            <div class="breadcrumb flex items-center gap-2 text-sm flex-wrap">
                <a href="{{ route('landing') }}" class="text-gray-500 hover:text-emerald-600 transition-colors">
                    <i class="fas fa-home"></i> Beranda
                </a>
                <i class="fas fa-chevron-right text-gray-300 text-xs"></i>
                <a href="{{ route('articles.index') }}" class="text-gray-500 hover:text-emerald-600 transition-colors">
                    Artikel
                </a>
                <i class="fas fa-chevron-right text-gray-300 text-xs"></i>
                <span class="text-gray-800 font-medium">{{ Str::limit($article->title, 50) }}</span>
            </div>
        </div>
    </div>

    {{-- Article Header --}}
    <section class="py-12">
        <div class="max-w-4xl mx-auto px-5">
            {{-- Category --}}
            <div
                class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-100 text-emerald-700 text-sm font-semibold mb-4">
                <i class="fas fa-tag"></i> {{ $article->category }}
            </div>

            {{-- Title --}}
            <h1 class="text-3xl lg:text-4xl font-bold text-gray-900 mb-4">{{ $article->title }}</h1>

            {{-- Meta Info --}}
            <div class="flex flex-wrap gap-4 text-sm text-gray-500 mb-6 pb-6 border-b border-gray-100">
                <span class="flex items-center gap-1">
                    <i class="far fa-calendar-alt"></i>
                    <time
                        datetime="{{ $article->published_at->toIso8601String() }}">{{ $article->published_at->translatedFormat('l, d F Y') }}</time>
                </span>
                <span class="flex items-center gap-1">
                    <i class="far fa-clock"></i> {{ $article->read_minutes }} menit baca
                </span>
                @if ($article->views)
                    <span class="flex items-center gap-1">
                        <i class="fas fa-eye"></i> {{ number_format($article->views) }} dilihat
                    </span>
                @endif
            </div>

            {{-- Featured Image / Icon --}}
            @if ($article->thumbnail_url)
                <img src="{{ $article->thumbnail_url }}" alt="{{ $article->title }}"
                    class="w-full rounded-2xl mb-8 max-h-[300px] object-cover">
            @else
                <div
                    class="rounded-2xl overflow-hidden bg-gradient-to-br from-emerald-pale to-emerald/20 py-16 flex items-center justify-center mb-8">
                    <div class="text-6xl">
                        {!! $article->icon ?: '<i class="fas fa-newspaper text-emerald"></i>' !!}
                    </div>
                </div>
            @endif

            {{-- Article Content --}}
            <div class="article-content">
                {!! $article->content ?? nl2br(e($article->description)) !!}
            </div>

            {{-- Share Buttons --}}
            <div class="border-t border-gray-100 pt-8 mt-8">
                <h4 class="font-semibold text-gray-700 mb-3">Bagikan artikel ini:</h4>
                <div class="flex gap-3 flex-wrap">
                    <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(request()->url()) }}"
                        target="_blank" rel="noopener noreferrer"
                        class="share-button w-10 h-10 rounded-full bg-blue-600 flex items-center justify-center text-white hover:bg-blue-700 transition-all"
                        aria-label="Bagikan ke Facebook">
                        <i class="fab fa-facebook-f"></i>
                    </a>
                    <a href="https://twitter.com/intent/tweet?url={{ urlencode(request()->url()) }}&text={{ urlencode($article->title) }}"
                        target="_blank" rel="noopener noreferrer"
                        class="share-button w-10 h-10 rounded-full bg-sky-500 flex items-center justify-center text-white hover:bg-sky-600 transition-all"
                        aria-label="Bagikan ke Twitter">
                        <i class="fab fa-twitter"></i>
                    </a>
                    <a href="https://wa.me/?text={{ urlencode($article->title . ' - ' . request()->url()) }}"
                        target="_blank" rel="noopener noreferrer"
                        class="share-button w-10 h-10 rounded-full bg-green-600 flex items-center justify-center text-white hover:bg-green-700 transition-all"
                        aria-label="Bagikan ke WhatsApp">
                        <i class="fab fa-whatsapp"></i>
                    </a>
                    <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ urlencode(request()->url()) }}"
                        target="_blank" rel="noopener noreferrer"
                        class="share-button w-10 h-10 rounded-full bg-blue-800 flex items-center justify-center text-white hover:bg-blue-900 transition-all"
                        aria-label="Bagikan ke LinkedIn">
                        <i class="fab fa-linkedin-in"></i>
                    </a>
                    <button onclick="copyToClipboard()"
                        class="share-button w-10 h-10 rounded-full bg-gray-600 flex items-center justify-center text-white hover:bg-gray-700 transition-all"
                        aria-label="Salin link">
                        <i class="fas fa-link"></i>
                    </button>
                </div>
            </div>

            {{-- Author Bio --}}
            <div class="bg-gray-50 rounded-2xl p-6 mt-8 flex items-center gap-4 flex-wrap">
                <div
                    class="w-16 h-16 rounded-full bg-gradient-to-br from-emerald-500 to-emerald-700 flex items-center justify-center text-white text-2xl font-bold">
                    C
                </div>
                <div>
                    <h4 class="font-bold text-gray-800 mb-1">Ditulis oleh Admin CircumCare</h4>
                    <p class="text-sm text-gray-500">Tim medis CircumCare berkomitmen memberikan informasi akurat dan
                        terpercaya seputar sunat modern untuk buah hati Anda.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- Related Articles --}}
    @if (isset($relatedArticles) && $relatedArticles->count() > 0)
        <section class="py-12 bg-gray-50">
            <div class="max-w-7xl mx-auto px-5">
                <h2 class="text-2xl font-bold text-gray-800 mb-8 text-center">Artikel Terkait</h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    @foreach ($relatedArticles as $related)
                        <a href="{{ route('articles.show', $related->slug) }}"
                            class="group bg-white rounded-2xl overflow-hidden shadow-lg hover:shadow-xl transition-all duration-300 block">
                            @if ($related->thumbnail_url)
                                <img src="{{ $related->thumbnail_url }}" alt="{{ $related->title }}"
                                    class="w-full h-32 object-cover">
                            @else
                                <div class="h-32 flex items-center justify-center text-4xl transition-transform group-hover:scale-105 duration-300"
                                    style="background-color: var(--color-emerald-pale)">
                                    {!! $related->icon ?: '<i class="fas fa-newspaper text-emerald"></i>' !!}
                                </div>
                            @endif
                            <div class="p-5">
                                <div class="text-xs text-gray-400 flex items-center gap-2 mb-2">
                                    <span><i class="far fa-calendar-alt"></i>
                                        {{ $related->published_at->translatedFormat('d M Y') }}</span>
                                </div>
                                <h3
                                    class="font-bold text-gray-800 mb-2 line-clamp-2 group-hover:text-emerald-600 transition-colors">
                                    {{ $related->title }}</h3>
                                <div class="text-sm font-semibold text-emerald-600 inline-flex items-center gap-1">
                                    Baca Artikel <i class="fas fa-arrow-right"></i>
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <script>
        // Copy to clipboard function
        function copyToClipboard() {
            navigator.clipboard.writeText(window.location.href);
            alert('Link artikel telah disalin ke clipboard!');
        }

        // Reading progress bar
        window.addEventListener('scroll', function() {
            var winScroll = document.body.scrollTop || document.documentElement.scrollTop;
            var height = document.documentElement.scrollHeight - document.documentElement.clientHeight;
            var scrolled = (winScroll / height) * 100;
            document.getElementById('readingProgress').style.width = scrolled + '%';
        });

        // Add smooth scroll for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(function(anchor) {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();
                var target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth'
                    });
                }
            });
        });
    </script>

@endsection
