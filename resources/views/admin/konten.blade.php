@extends('layouts.admin')

@section('title', 'Panduan Wisata & Testimoni — Admin Bintang Rental')
@section('page_title', 'Panduan Wisata & Testimoni')
@section('page_subtitle', 'Kelola tabel articles dan testimonials pada database MySQL')

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-start">
        <!-- Artikel Panduan Wisata -->
        <div class="flex flex-col gap-5">
            <form action="{{ route('admin.artikel.store') }}" method="POST" enctype="multipart/form-data"
                class="bg-light-surface-container-lowest rounded-xl border border-light-outline-variant p-5 flex flex-col gap-3">
                @csrf
                <h2 class="font-headline font-bold text-base">Tambah Artikel Panduan Wisata</h2>
                <div class="grid grid-cols-2 gap-3">
                    <input type="text" name="title" required placeholder="Judul artikel *"
                        class="col-span-2 sm:col-span-1 rounded border border-light-outline-variant text-sm px-3 py-2">
                    <input type="text" name="category" required value="Panduan Wisata" placeholder="Kategori *"
                        class="col-span-2 sm:col-span-1 rounded border border-light-outline-variant text-sm px-3 py-2">
                </div>
                <input type="text" name="excerpt" required placeholder="Ringkasan singkat artikel *"
                    class="rounded border border-light-outline-variant text-sm px-3 py-2">
                <textarea name="content" rows="3" required placeholder="Isi lengkap artikel *"
                    class="rounded border border-light-outline-variant text-sm px-3 py-2"></textarea>
                <label class="flex flex-col gap-1">
                    <span class="text-xs font-semibold">Upload Foto Artikel (Bisa pilih beberapa foto sekaligus)</span>
                    <input type="file" name="image_files[]" multiple accept="image/*"
                        class="rounded border border-light-outline-variant text-xs px-3 py-2 bg-light-surface-container-low">
                </label>
                <button type="submit"
                    class="py-2.5 rounded bg-light-primary text-light-on-primary text-xs font-semibold cursor-pointer">+
                    Terbitkan Artikel</button>
            </form>

            <div class="bg-light-surface-container-lowest rounded-xl border border-light-outline-variant overflow-hidden">
                <div class="p-4 border-b border-light-outline-variant flex items-center justify-between">
                    <h3 class="font-headline font-bold text-sm">Daftar Artikel ({{ $articles->count() }}) — <code
                            class="font-mono text-xs">articles</code></h3>
                </div>
                <div class="divide-y divide-light-outline-variant">
                    @foreach ($articles as $art)
                        <div class="p-4 flex items-center justify-between gap-3">
                            <div class="flex items-center gap-3 min-w-0">
                                <img src="{{ $art->image }}" alt="{{ $art->title }}"
                                    class="w-14 h-10 object-cover rounded border border-light-outline-variant shrink-0">
                                <div class="min-w-0">
                                    <div class="flex items-center gap-2">
                                        <span
                                            class="text-[11px] font-semibold text-light-primary">{{ $art->category }}</span>
                                        @if (is_array($art->gallery) && count($art->gallery) > 1)
                                            <span
                                                class="text-[10px] px-1.5 py-0.5 rounded bg-light-surface-container text-light-on-surface-variant">{{ count($art->gallery) }}
                                                foto</span>
                                        @endif
                                    </div>
                                    <p class="font-semibold text-sm truncate">{{ $art->title }}</p>
                                </div>
                            </div>
                            <div class="flex items-center gap-1 shrink-0">
                                <button type="button" onclick="openEditArticleModal(this)"
                                    data-action="{{ route('admin.artikel.update', $art->id) }}"
                                    data-title="{{ $art->title }}" data-category="{{ $art->category }}"
                                    data-excerpt="{{ $art->excerpt }}" data-content="{{ $art->content }}"
                                    data-gallery='@json($art->gallery ?? ($art->image ? [$art->image] : []))'
                                    class="p-1.5 text-light-tertiary hover:bg-light-surface-container-low rounded cursor-pointer"
                                    title="Edit artikel">
                                    <span class="material-symbols-outlined text-base">edit</span>
                                </button>
                                <form action="{{ route('admin.artikel.delete', $art->id) }}" method="POST"
                                    data-confirm="Hapus artikel ini?">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="p-1.5 text-light-error hover:bg-light-error-container/50 rounded cursor-pointer"
                                        title="Hapus artikel">
                                        <span class="material-symbols-outlined text-base">delete</span>
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Testimoni Pelanggan -->
        <div class="flex flex-col gap-5">
            <form action="{{ route('admin.testimoni.store') }}" method="POST" enctype="multipart/form-data"
                class="bg-light-surface-container-lowest rounded-xl border border-light-outline-variant p-5 flex flex-col gap-3">
                @csrf
                <h2 class="font-headline font-bold text-base">Tambah Testimoni Pelanggan</h2>
                <div class="grid grid-cols-3 gap-3">
                    <input type="text" name="customer_name" required placeholder="Nama pelanggan *"
                        class="col-span-2 rounded border border-light-outline-variant text-sm px-3 py-2">
                    <select name="rating" class="rounded border border-light-outline-variant text-sm px-3 py-2">
                        <option value="5">★ 5</option>
                        <option value="4">★ 4</option>
                    </select>
                </div>
                <input type="text" name="customer_role" placeholder="Asal / Profesi (mis: Wisatawan · Jakarta)"
                    class="rounded border border-light-outline-variant text-sm px-3 py-2">
                <textarea name="content" rows="3" required placeholder="Isi testimoni pelanggan *"
                    class="rounded border border-light-outline-variant text-sm px-3 py-2"></textarea>
                <label class="flex flex-col gap-1">
                    <span class="text-xs font-semibold">Upload Foto Pelanggan (1 foto, opsional)</span>
                    <input type="file" name="photo_file" accept="image/*"
                        class="rounded border border-light-outline-variant text-xs px-3 py-2 bg-light-surface-container-low">
                </label>
                <button type="submit"
                    class="py-2.5 rounded bg-light-primary text-light-on-primary text-xs font-semibold cursor-pointer">+
                    Simpan Testimoni</button>
            </form>

            <div class="bg-light-surface-container-lowest rounded-xl border border-light-outline-variant overflow-hidden">
                <div class="p-4 border-b border-light-outline-variant">
                    <h3 class="font-headline font-bold text-sm">Daftar Testimoni ({{ $testimonials->count() }}) — <code
                            class="font-mono text-xs">testimonials</code></h3>
                </div>
                <div class="divide-y divide-light-outline-variant">
                    @foreach ($testimonials as $t)
                        <div class="p-4 flex items-start justify-between gap-3">
                            <div class="flex items-start gap-3">
                                @if ($t->photo)
                                    <img src="{{ $t->photo }}" alt="{{ $t->customer_name }}"
                                        class="w-10 h-10 rounded-full object-cover border border-light-outline-variant shrink-0 mt-0.5">
                                @else
                                    <div
                                        class="w-10 h-10 rounded-full bg-light-surface-container flex items-center justify-center text-light-on-surface-variant shrink-0 mt-0.5">
                                        <span class="material-symbols-outlined text-lg">person</span>
                                    </div>
                                @endif
                                <div>
                                    <div class="flex items-center gap-2">
                                        <span class="font-semibold text-sm">{{ $t->customer_name }}</span>
                                        <span class="text-xs text-warning font-semibold">★ {{ $t->rating }}.0</span>
                                    </div>
                                    <p class="text-xs text-light-on-surface-variant">{{ $t->customer_role }}</p>
                                    <p class="text-xs text-light-on-surface mt-1">“{{ $t->content }}”</p>
                                </div>
                            </div>
                            <div class="flex items-center gap-1 shrink-0">
                                <button type="button" onclick="openEditTestiModal(this)"
                                    data-action="{{ route('admin.testimoni.update', $t->id) }}"
                                    data-name="{{ $t->customer_name }}" data-role="{{ $t->customer_role }}"
                                    data-rating="{{ $t->rating }}" data-content="{{ $t->content }}"
                                    data-photo="{{ $t->photo }}"
                                    class="p-1.5 text-light-tertiary hover:bg-light-surface-container-low rounded cursor-pointer"
                                    title="Edit testimoni">
                                    <span class="material-symbols-outlined text-base">edit</span>
                                </button>
                                <form action="{{ route('admin.testimoni.delete', $t->id) }}" method="POST"
                                    data-confirm="Hapus testimoni ini?">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="p-1.5 text-light-error hover:bg-light-error-container/50 rounded cursor-pointer"
                                        title="Hapus testimoni">
                                        <span class="material-symbols-outlined text-base">delete</span>
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Edit Artikel -->
    <div id="edit-article-modal"
        class="hidden fixed inset-0 z-50 bg-light-inverse-surface/60 flex items-center justify-center p-4 sm:p-6"
        role="dialog" aria-modal="true">
        <div
            class="bg-light-surface-container-lowest rounded-xl border border-light-outline-variant shadow-xl max-w-2xl w-full p-6 sm:p-8 flex flex-col gap-4 max-h-[90vh] overflow-y-auto">
            <div class="flex items-center justify-between pb-3 border-b border-light-outline-variant">
                <h3 class="font-headline font-bold text-base">Edit Artikel Panduan Wisata</h3>
                <button type="button" onclick="closeEditArticleModal()"
                    class="w-8 h-8 rounded-full bg-light-surface-container-low flex items-center justify-center cursor-pointer">
                    <span class="material-symbols-outlined text-lg">close</span>
                </button>
            </div>
            <form id="edit-article-form" method="POST" enctype="multipart/form-data" class="flex flex-col gap-4">
                @csrf
                @method('PUT')
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <label class="flex flex-col gap-1">
                        <span class="text-xs font-semibold">Judul Artikel *</span>
                        <input type="text" name="title" id="edit-art-title" required
                            class="rounded border border-light-outline-variant text-sm px-3 py-2">
                    </label>
                    <label class="flex flex-col gap-1">
                        <span class="text-xs font-semibold">Kategori *</span>
                        <input type="text" name="category" id="edit-art-cat" required
                            class="rounded border border-light-outline-variant text-sm px-3 py-2">
                    </label>
                </div>
                <label class="flex flex-col gap-1">
                    <span class="text-xs font-semibold">Ringkasan Singkat *</span>
                    <input type="text" name="excerpt" id="edit-art-excerpt" required
                        class="rounded border border-light-outline-variant text-sm px-3 py-2">
                </label>
                <label class="flex flex-col gap-1">
                    <span class="text-xs font-semibold">Isi Artikel *</span>
                    <textarea name="content" id="edit-art-content" rows="3" required
                        class="rounded border border-light-outline-variant text-sm px-3 py-2"></textarea>
                </label>
                <div id="edit-art-gallery-wrap" class="flex flex-col gap-1.5">
                    <span class="text-xs font-semibold">Foto Saat Ini (Centang untuk menghapus foto tertentu)</span>
                    <div id="edit-art-gallery-preview" class="grid grid-cols-3 sm:grid-cols-4 gap-2"></div>
                </div>
                <label class="flex flex-col gap-1">
                    <span class="text-xs font-semibold">Tambah Foto Baru (Bisa pilih beberapa foto, akan ditambahkan ke galeri)</span>
                    <input type="file" name="image_files[]" id="edit-art-files" multiple accept="image/*"
                        class="rounded border border-light-outline-variant text-xs px-3 py-2 bg-light-surface-container-low">
                </label>
                <div class="flex justify-end gap-2 pt-2 border-t border-light-outline-variant">
                    <button type="button" onclick="closeEditArticleModal()"
                        class="px-4 py-2 rounded bg-light-surface-container-low border border-light-outline-variant text-xs font-semibold cursor-pointer">Batal</button>
                    <button type="submit"
                        class="px-5 py-2 rounded bg-light-primary text-light-on-primary text-xs font-semibold cursor-pointer">Simpan
                        Perubahan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Edit Testimoni -->
    <div id="edit-testi-modal"
        class="hidden fixed inset-0 z-50 bg-light-inverse-surface/60 flex items-center justify-center p-4 sm:p-6"
        role="dialog" aria-modal="true">
        <div
            class="bg-light-surface-container-lowest rounded-xl border border-light-outline-variant shadow-xl max-w-lg w-full p-6 sm:p-8 flex flex-col gap-4">
            <div class="flex items-center justify-between pb-3 border-b border-light-outline-variant">
                <h3 class="font-headline font-bold text-base">Edit Testimoni Pelanggan</h3>
                <button type="button" onclick="closeEditTestiModal()"
                    class="w-8 h-8 rounded-full bg-light-surface-container-low flex items-center justify-center cursor-pointer">
                    <span class="material-symbols-outlined text-lg">close</span>
                </button>
            </div>
            <form id="edit-testi-form" method="POST" enctype="multipart/form-data" class="flex flex-col gap-4">
                @csrf
                @method('PUT')
                <div class="grid grid-cols-3 gap-3">
                    <label class="flex flex-col gap-1 col-span-2">
                        <span class="text-xs font-semibold">Nama Pelanggan *</span>
                        <input type="text" name="customer_name" id="edit-tst-name" required
                            class="rounded border border-light-outline-variant text-sm px-3 py-2">
                    </label>
                    <label class="flex flex-col gap-1">
                        <span class="text-xs font-semibold">Rating *</span>
                        <select name="rating" id="edit-tst-rating"
                            class="rounded border border-light-outline-variant text-sm px-3 py-2">
                            <option value="5">★ 5</option>
                            <option value="4">★ 4</option>
                            <option value="3">★ 3</option>
                        </select>
                    </label>
                </div>
                <label class="flex flex-col gap-1">
                    <span class="text-xs font-semibold">Asal / Profesi</span>
                    <input type="text" name="customer_role" id="edit-tst-role"
                        class="rounded border border-light-outline-variant text-sm px-3 py-2">
                </label>
                <label class="flex flex-col gap-1">
                    <span class="text-xs font-semibold">Isi Testimoni *</span>
                    <textarea name="content" id="edit-tst-content" rows="4" required
                        class="rounded border border-light-outline-variant text-sm px-3 py-2"></textarea>
                </label>
                <div class="flex items-center gap-3">
                    <img id="edit-tst-preview" src="" alt="Preview"
                        class="hidden w-12 h-12 rounded-full object-cover border border-light-outline-variant shrink-0">
                    <label class="flex flex-col gap-1 flex-1">
                        <span class="text-xs font-semibold">Upload Foto Pelanggan (Kosongkan jika tidak diganti)</span>
                        <input type="file" name="photo_file" id="edit-tst-file" accept="image/*"
                            class="rounded border border-light-outline-variant text-xs px-3 py-2 bg-light-surface-container-low">
                    </label>
                </div>
                <div class="flex justify-end gap-2 pt-2 border-t border-light-outline-variant">
                    <button type="button" onclick="closeEditTestiModal()"
                        class="px-4 py-2 rounded bg-light-surface-container-low border border-light-outline-variant text-xs font-semibold cursor-pointer">Batal</button>
                    <button type="submit"
                        class="px-5 py-2 rounded bg-light-primary text-light-on-primary text-xs font-semibold cursor-pointer">Simpan
                        Perubahan</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        function openEditArticleModal(btn) {
            document.getElementById('edit-article-form').action = btn.getAttribute('data-action');
            document.getElementById('edit-art-title').value = btn.getAttribute('data-title');
            document.getElementById('edit-art-cat').value = btn.getAttribute('data-category');
            document.getElementById('edit-art-excerpt').value = btn.getAttribute('data-excerpt');
            document.getElementById('edit-art-content').value = btn.getAttribute('data-content');
            document.getElementById('edit-art-files').value = '';

            var galWrap = document.getElementById('edit-art-gallery-preview');
            galWrap.innerHTML = '';
            var gallery = [];
            try {
                gallery = JSON.parse(btn.getAttribute('data-gallery') || '[]');
            } catch (e) {
                gallery = [];
            }
            if (gallery.length === 0) {
                galWrap.innerHTML = '<p class="text-xs text-light-on-surface-variant col-span-full">Belum ada foto.</p>';
            } else {
                gallery.forEach(function (src) {
                    var item = document.createElement('label');
                    item.className = 'relative rounded border border-light-outline-variant overflow-hidden bg-light-surface-container-low cursor-pointer block';
                    item.innerHTML = '<img src="' + src + '" class="w-full h-16 object-cover">'
                        + '<span class="flex items-center gap-1 p-1 text-[10px] font-semibold text-light-error bg-white/95">'
                        + '<input type="checkbox" name="remove_gallery[]" value="' + src + '" class="rounded border-light-outline-variant text-light-error w-3 h-3"> Hapus'
                        + '</span>';
                    galWrap.appendChild(item);
                });
            }

            document.getElementById('edit-article-modal').classList.remove('hidden');
        }

        function closeEditArticleModal() {
            document.getElementById('edit-article-modal').classList.add('hidden');
        }

        function openEditTestiModal(btn) {
            var photo = btn.getAttribute('data-photo');
            var prev = document.getElementById('edit-tst-preview');
            document.getElementById('edit-testi-form').action = btn.getAttribute('data-action');
            document.getElementById('edit-tst-name').value = btn.getAttribute('data-name');
            document.getElementById('edit-tst-role').value = btn.getAttribute('data-role') || '';
            document.getElementById('edit-tst-rating').value = btn.getAttribute('data-rating');
            document.getElementById('edit-tst-content').value = btn.getAttribute('data-content');
            document.getElementById('edit-tst-file').value = '';
            if (photo) {
                prev.src = photo;
                prev.classList.remove('hidden');
            } else {
                prev.classList.add('hidden');
            }
            document.getElementById('edit-testi-modal').classList.remove('hidden');
        }

        function closeEditTestiModal() {
            document.getElementById('edit-testi-modal').classList.add('hidden');
        }
    </script>
@endpush
