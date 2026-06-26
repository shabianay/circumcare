@extends('layouts.admin')
@section('title', 'Artikel Edukasi')
@section('page_title', 'Manajemen Artikel Edukasi')

@section('content')

    <style>
        .article-card {
            transition: all 0.3s ease;
        }

        .article-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 24px rgba(0, 0, 0, 0.1);
        }

        .modal-overlay {
            transition: all 0.3s ease;
        }

        .modal-content {
            animation: modalFadeIn 0.3s ease-out;
        }

        @keyframes modalFadeIn {
            from {
                opacity: 0;
                transform: scale(0.95) translateY(-20px);
            }

            to {
                opacity: 1;
                transform: scale(1) translateY(0);
            }
        }

        .category-badge {
            background: linear-gradient(135deg, #0d7a5f, #0a5e4a);
        }

        .form-input:focus {
            border-color: #0d7a5f;
            box-shadow: 0 0 0 3px rgba(13, 122, 95, 0.1);
        }

        .thumbnail-preview {
            width: 100%;
            height: 140px;
            object-fit: cover;
            border-radius: 0.5rem;
        }
    </style>

    <div class="flex justify-between items-center mb-6 flex-wrap gap-3">
        <div class="flex items-center gap-2">
            <div class="w-10 h-10 rounded-full bg-emerald-100 flex items-center justify-center">
                <i class="fas fa-newspaper text-emerald-600"></i>
            </div>
            <div>
                <p class="text-sm text-gray-500">
                    <span class="font-semibold text-gray-700">{{ $articles->count() }}</span> artikel terdaftar
                </p>
            </div>
        </div>
        <button onclick="document.getElementById('modalTambah').classList.remove('hidden')"
            class="inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white px-5 py-2.5 rounded-lg font-semibold transition-all shadow-sm hover:shadow-md">
            <i class="fas fa-plus"></i> Tambah Artikel
        </button>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5 mb-6">
        @forelse($articles as $article)
            <div
                class="article-card bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md transition-all relative">
                @if ($article->thumbnail_url)
                    <img src="{{ $article->thumbnail_url }}" alt="{{ $article->title }}"
                        class="w-full h-40 object-cover">
                @else
                    <div class="h-40 bg-gradient-to-br from-emerald-500 to-emerald-700 flex items-center justify-center">
                        <div class="text-5xl">{!! $article->icon ?: '<i class="fas fa-newspaper text-white"></i>' !!}</div>
                    </div>
                @endif

                <div class="p-4">
                    <div class="flex items-center justify-between mb-2">
                        <div class="category-badge text-white text-xs font-bold px-3 py-1 rounded-full shadow-sm">
                            <i class="fas fa-tag"></i> {{ $article->category }}
                        </div>
                    </div>
                    <h3 class="font-bold text-gray-800 mb-1 line-clamp-2">{{ $article->title }}</h3>
                    <p class="text-xs text-gray-500 leading-relaxed line-clamp-2">{!! $article->content ?? nl2br(e($article->description)) !!}</p>
                </div>

                <div class="px-4 pb-3 space-y-2">
                    <div class="flex items-center justify-between text-xs text-gray-500">
                        <span class="flex items-center gap-1"><i class="far fa-calendar-alt text-emerald-600"></i>
                            {{ $article->published_at->format('d M Y') }}</span>
                        <span class="flex items-center gap-1"><i class="far fa-clock text-emerald-600"></i>
                            {{ $article->read_minutes }} menit baca</span>
                    </div>
                    <div class="flex items-center justify-between text-xs text-gray-500">
                        <span class="flex items-center gap-1"><i class="fas fa-sort-numeric-down text-emerald-600"></i>
                            Urutan: {{ $article->sort_order }}</span>
                        <span
                            class="badge {{ $article->is_active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500' }}">
                            <i class="fas {{ $article->is_active ? 'fa-eye' : 'fa-eye-slash' }}"></i>
                            {{ $article->is_active ? 'Tampil' : 'Tersembunyi' }}
                        </span>
                    </div>
                </div>

                <div class="p-4 pt-0 flex gap-2 border-t border-gray-100 mt-2 pt-3">
                    <button onclick='openEditModal({{ $article->toJson() }})'
                        class="flex-1 inline-flex items-center justify-center gap-1 text-xs font-semibold bg-gray-100 text-gray-600 rounded-lg px-3 py-1.5 hover:bg-emerald-100 hover:text-emerald-600 transition-all">
                        <i class="fas fa-edit"></i> Edit
                    </button>

                    <form action="{{ route('admin.articles.toggle-status', $article) }}" method="POST" class="flex-1">
                        @csrf @method('PATCH')
                        <button
                            class="w-full inline-flex items-center justify-center gap-1 text-xs font-semibold rounded-lg px-3 py-1.5 border transition-all
                               {{ $article->is_active
                                   ? 'text-red-500 border-red-200 hover:bg-red-50'
                                   : 'text-emerald-600 border-emerald-200 hover:bg-emerald-50' }}">
                            <i class="fas {{ $article->is_active ? 'fa-eye-slash' : 'fa-eye' }}"></i>
                            {{ $article->is_active ? 'Sembunyikan' : 'Tampilkan' }}
                        </button>
                    </form>

                    <form action="{{ route('admin.articles.destroy', $article) }}" method="POST" class="flex-1"
                        onsubmit="return confirm('Hapus artikel ini?')">
                        @csrf @method('DELETE')
                        <button
                            class="w-full inline-flex items-center justify-center gap-1 text-xs font-semibold text-red-500 border border-red-200 rounded-lg px-3 py-1.5 hover:bg-red-50 transition-all">
                            <i class="fas fa-trash-alt"></i>
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <div class="col-span-full bg-white rounded-xl shadow-sm border border-gray-100 p-12 text-center">
                <div class="flex flex-col items-center gap-3">
                    <i class="fas fa-newspaper-slash text-5xl text-gray-300"></i>
                    <p class="text-gray-400 text-sm">Belum ada artikel.</p>
                    <button onclick="document.getElementById('modalTambah').classList.remove('hidden')"
                        class="inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded-lg font-semibold transition-all mt-2">
                        <i class="fas fa-plus"></i> Tambah Artikel Pertama
                    </button>
                </div>
            </div>
        @endforelse
    </div>

    {{-- Modal Tambah --}}
    <div id="modalTambah" class="modal-overlay hidden fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4"
        onclick="if(event.target === this) this.classList.add('hidden')">
        <div class="modal-content bg-white rounded-2xl w-full max-w-lg max-h-[90vh] overflow-y-auto shadow-2xl">
            <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center sticky top-0 bg-white">
                <h3 class="font-bold text-lg text-gray-800 flex items-center gap-2">
                    <i class="fas fa-plus-circle text-emerald-600"></i> Tambah Artikel
                </h3>
                <button onclick="document.getElementById('modalTambah').classList.add('hidden')"
                    class="w-8 h-8 rounded-full flex items-center justify-center text-gray-400 hover:bg-gray-100 hover:text-gray-600 transition-all">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <form action="{{ route('admin.articles.store') }}" method="POST" class="p-6 space-y-4" enctype="multipart/form-data">
                @csrf
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="form-label text-gray-600 text-xs font-semibold uppercase tracking-wide">
                            <i class="fas fa-smile text-emerald-600 mr-1"></i> Icon (Emoji)
                        </label>
                        <input type="text" name="icon"
                            class="form-input w-full focus:ring-2 focus:ring-emerald-500/20" placeholder="🩺"
                            maxlength="10">
                    </div>
                    <div>
                        <label class="form-label text-gray-600 text-xs font-semibold uppercase tracking-wide">
                            <i class="fas fa-tag text-emerald-600 mr-1"></i> Kategori <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="category"
                            class="form-input w-full focus:ring-2 focus:ring-emerald-500/20" placeholder="Persiapan Sunat"
                            required>
                    </div>
                </div>
                <div>
                    <label class="form-label text-gray-600 text-xs font-semibold uppercase tracking-wide">
                        <i class="fas fa-heading text-emerald-600 mr-1"></i> Judul <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="title" class="form-input w-full focus:ring-2 focus:ring-emerald-500/20"
                        placeholder="Judul artikel" required>
                </div>
                <div>
                    <label class="form-label text-gray-600 text-xs font-semibold uppercase tracking-wide">
                        <i class="fas fa-image text-emerald-600 mr-1"></i> Thumbnail
                    </label>
                    <input type="file" name="thumbnail" accept="image/*"
                        class="form-input w-full focus:ring-2 focus:ring-emerald-500/20">
                    <p class="text-xs text-gray-400 mt-1">Opsional. Maks 2MB. Akan dikonversi ke WebP otomatis.</p>
                </div>
                <div>
                    <label class="form-label text-gray-600 text-xs font-semibold uppercase tracking-wide">
                        <i class="fas fa-align-left text-emerald-600 mr-1"></i> Deskripsi <span
                            class="text-red-500">*</span>
                    </label>
                    <textarea name="description" class="form-input w-full min-h-[90px] focus:ring-2 focus:ring-emerald-500/20"
                        placeholder="Ringkasan artikel..." required></textarea>
                </div>
                <div class="grid grid-cols-3 gap-4">
                    <div>
                        <label class="form-label text-gray-600 text-xs font-semibold uppercase tracking-wide">
                            <i class="fas fa-calendar-alt text-emerald-600 mr-1"></i> Tgl Publikasi <span
                                class="text-red-500">*</span>
                        </label>
                        <input type="date" name="published_at"
                            class="form-input w-full focus:ring-2 focus:ring-emerald-500/20"
                            value="{{ now()->format('Y-m-d') }}" required>
                    </div>
                    <div>
                        <label class="form-label text-gray-600 text-xs font-semibold uppercase tracking-wide">
                            <i class="far fa-clock text-emerald-600 mr-1"></i> Menit Baca <span
                                class="text-red-500">*</span>
                        </label>
                        <input type="number" name="read_minutes"
                            class="form-input w-full focus:ring-2 focus:ring-emerald-500/20" value="5"
                            min="1" required>
                    </div>
                    <div>
                        <label class="form-label text-gray-600 text-xs font-semibold uppercase tracking-wide">
                            <i class="fas fa-sort-numeric-down text-emerald-600 mr-1"></i> Urutan
                        </label>
                        <input type="number" name="sort_order"
                            class="form-input w-full focus:ring-2 focus:ring-emerald-500/20" value="0"
                            min="0">
                    </div>
                </div>
                <div>
                    <label class="form-label text-gray-600 text-xs font-semibold uppercase tracking-wide">
                        <i class="fas fa-eye text-emerald-600 mr-1"></i> Status
                    </label>
                    <select name="is_active" class="form-input w-full">
                        <option value="1">Tampil</option>
                        <option value="0">Tersembunyi</option>
                    </select>
                </div>
                <div class="flex justify-end gap-3 pt-4 border-t border-gray-100 mt-4">
                    <button type="button" onclick="document.getElementById('modalTambah').classList.add('hidden')"
                        class="inline-flex items-center gap-1 bg-gray-100 hover:bg-gray-200 text-gray-700 px-5 py-2.5 rounded-lg font-semibold transition-all">
                        <i class="fas fa-times"></i> Batal
                    </button>
                    <button type="submit"
                        class="inline-flex items-center gap-1 bg-emerald-600 hover:bg-emerald-700 text-white px-5 py-2.5 rounded-lg font-semibold transition-all shadow-sm hover:shadow-md">
                        <i class="fas fa-save"></i> Simpan Artikel
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Modal Edit --}}
    <div id="modalEdit" class="modal-overlay hidden fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4"
        onclick="if(event.target === this) this.classList.add('hidden')">
        <div class="modal-content bg-white rounded-2xl w-full max-w-lg max-h-[90vh] overflow-y-auto shadow-2xl">
            <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center sticky top-0 bg-white">
                <h3 class="font-bold text-lg text-gray-800 flex items-center gap-2">
                    <i class="fas fa-edit text-emerald-600"></i> Edit Artikel
                </h3>
                <button onclick="document.getElementById('modalEdit').classList.add('hidden')"
                    class="w-8 h-8 rounded-full flex items-center justify-center text-gray-400 hover:bg-gray-100 hover:text-gray-600 transition-all">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <form id="editForm" method="POST" class="p-6 space-y-4" enctype="multipart/form-data">
                @csrf @method('PUT')
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="form-label text-gray-600 text-xs font-semibold uppercase tracking-wide">
                            <i class="fas fa-smile text-emerald-600 mr-1"></i> Icon (Emoji)
                        </label>
                        <input type="text" name="icon" id="edit_icon"
                            class="form-input w-full focus:ring-2 focus:ring-emerald-500/20" maxlength="10">
                    </div>
                    <div>
                        <label class="form-label text-gray-600 text-xs font-semibold uppercase tracking-wide">
                            <i class="fas fa-tag text-emerald-600 mr-1"></i> Kategori <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="category" id="edit_category"
                            class="form-input w-full focus:ring-2 focus:ring-emerald-500/20" required>
                    </div>
                </div>
                <div>
                    <label class="form-label text-gray-600 text-xs font-semibold uppercase tracking-wide">
                        <i class="fas fa-heading text-emerald-600 mr-1"></i> Judul <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="title" id="edit_title"
                        class="form-input w-full focus:ring-2 focus:ring-emerald-500/20" required>
                </div>
                <div>
                    <label class="form-label text-gray-600 text-xs font-semibold uppercase tracking-wide">
                        <i class="fas fa-image text-emerald-600 mr-1"></i> Thumbnail
                    </label>
                    <input type="file" name="thumbnail" accept="image/*"
                        class="form-input w-full focus:ring-2 focus:ring-emerald-500/20">
                    <p class="text-xs text-gray-400 mt-1">Kosongkan jika tidak ingin mengubah. Maks 2MB. Akan dikonversi ke WebP.</p>
                    <div id="edit_thumbnail_preview" class="mt-2 hidden">
                        <img src="" alt="Preview" class="thumbnail-preview">
                    </div>
                </div>
                <div>
                    <label class="form-label text-gray-600 text-xs font-semibold uppercase tracking-wide">
                        <i class="fas fa-align-left text-emerald-600 mr-1"></i> Deskripsi <span
                            class="text-red-500">*</span>
                    </label>
                    <textarea name="description" id="edit_description"
                        class="form-input w-full min-h-[90px] focus:ring-2 focus:ring-emerald-500/20" required></textarea>
                </div>
                <div class="grid grid-cols-3 gap-4">
                    <div>
                        <label class="form-label text-gray-600 text-xs font-semibold uppercase tracking-wide">
                            <i class="fas fa-calendar-alt text-emerald-600 mr-1"></i> Tgl Publikasi <span
                                class="text-red-500">*</span>
                        </label>
                        <input type="date" name="published_at" id="edit_published_at"
                            class="form-input w-full focus:ring-2 focus:ring-emerald-500/20" required>
                    </div>
                    <div>
                        <label class="form-label text-gray-600 text-xs font-semibold uppercase tracking-wide">
                            <i class="far fa-clock text-emerald-600 mr-1"></i> Menit Baca <span
                                class="text-red-500">*</span>
                        </label>
                        <input type="number" name="read_minutes" id="edit_read_minutes"
                            class="form-input w-full focus:ring-2 focus:ring-emerald-500/20" min="1" required>
                    </div>
                    <div>
                        <label class="form-label text-gray-600 text-xs font-semibold uppercase tracking-wide">
                            <i class="fas fa-sort-numeric-down text-emerald-600 mr-1"></i> Urutan
                        </label>
                        <input type="number" name="sort_order" id="edit_sort_order"
                            class="form-input w-full focus:ring-2 focus:ring-emerald-500/20" min="0">
                    </div>
                </div>
                <div>
                    <label class="form-label text-gray-600 text-xs font-semibold uppercase tracking-wide">
                        <i class="fas fa-eye text-emerald-600 mr-1"></i> Status
                    </label>
                    <select name="is_active" id="edit_is_active" class="form-input w-full">
                        <option value="1">Tampil</option>
                        <option value="0">Tersembunyi</option>
                    </select>
                </div>
                <div class="flex justify-end gap-3 pt-4 border-t border-gray-100 mt-4">
                    <button type="button" onclick="document.getElementById('modalEdit').classList.add('hidden')"
                        class="inline-flex items-center gap-1 bg-gray-100 hover:bg-gray-200 text-gray-700 px-5 py-2.5 rounded-lg font-semibold transition-all">
                        <i class="fas fa-times"></i> Batal
                    </button>
                    <button type="submit"
                        class="inline-flex items-center gap-1 bg-emerald-600 hover:bg-emerald-700 text-white px-5 py-2.5 rounded-lg font-semibold transition-all shadow-sm hover:shadow-md">
                        <i class="fas fa-save"></i> Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>

@endsection

@push('scripts')
    <script>
        function openEditModal(article) {
            document.getElementById('edit_icon').value = article.icon || '';
            document.getElementById('edit_category').value = article.category;
            document.getElementById('edit_title').value = article.title;
            document.getElementById('edit_description').value = article.description;
            document.getElementById('edit_published_at').value = article.published_at;
            document.getElementById('edit_read_minutes').value = article.read_minutes;
            document.getElementById('edit_sort_order').value = article.sort_order || 0;
            document.getElementById('edit_is_active').value = article.is_active ? '1' : '0';

            const preview = document.getElementById('edit_thumbnail_preview');
            const img = preview.querySelector('img');
            if (article.thumbnail_url) {
                img.src = article.thumbnail_url;
                preview.classList.remove('hidden');
            } else {
                preview.classList.add('hidden');
            }

            document.getElementById('editForm').action = `/admin/articles/${article.id}`;
            document.getElementById('modalEdit').classList.remove('hidden');
        }

        // Live thumbnail preview when file selected
        document.querySelectorAll('input[name="thumbnail"]').forEach(input => {
            input.addEventListener('change', function() {
                const file = this.files[0];
                if (!file) return;
                const container = this.closest('div').querySelector('#edit_thumbnail_preview, .thumbnail-preview')?.closest('div');
                if (container) {
                    const img = container.querySelector('img') || container;
                    if (img.tagName === 'IMG') {
                        const reader = new FileReader();
                        reader.onload = e => img.src = e.target.result;
                        reader.readAsDataURL(file);
                        container.classList.remove('hidden');
                    }
                }
            });
        });
    </script>
@endpush
