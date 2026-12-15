@extends('layouts.admin')

@section('title', 'Kontak, Lokasi & Pesan — Admin Bintang Rental')
@section('page_title', 'Master Kontak, Lokasi Jemput & Pesan Masuk')
@section('page_subtitle', 'Kelola tabel contacts, pickup_locations, dan contact_messages pada database MySQL')

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        <!-- Edit Info Kontak (contacts) -->
        <form action="{{ route('admin.kontak.update') }}" method="POST" enctype="multipart/form-data"
            class="lg:col-span-5 bg-light-surface-container-lowest rounded-xl border border-light-outline-variant p-6 flex flex-col gap-4">
            @csrf
            <div>
                <h2 class="font-headline font-bold text-base">Profil Kontak Resmi</h2>
                <p class="text-xs text-light-on-surface-variant">Tabel: <code class="font-mono">contacts</code></p>
            </div>

            <div class="flex items-center gap-4 p-3 rounded-lg bg-light-surface-container-low border border-light-outline-variant">
                <img src="{{ $contact?->logo ?: asset('images/logo-bintang.jpeg') }}" alt="Logo Website"
                    class="h-14 w-auto object-contain rounded border border-light-outline-variant bg-white p-1 shrink-0">
                <label class="flex flex-col gap-1 flex-1 min-w-0">
                    <span class="text-xs font-semibold">Upload Logo Website (JPG/PNG/WebP, maks. 2 MB)</span>
                    <input type="file" name="logo_file" accept="image/*"
                        class="rounded border border-light-outline-variant text-xs px-2.5 py-1.5 bg-white">
                </label>
            </div>

            <label class="flex flex-col gap-1">
                <span class="text-xs font-semibold">Nama Brand</span>
                <input type="text" name="brand_name" value="{{ $contact->brand_name ?? '' }}" required
                    class="rounded border border-light-outline-variant text-sm px-3 py-2">
            </label>

            <div class="grid grid-cols-2 gap-3">
                <label class="flex flex-col gap-1">
                    <span class="text-xs font-semibold">Nomor Tampil</span>
                    <input type="text" name="phone_display" value="{{ $contact->phone_display ?? '' }}" required
                        class="rounded border border-light-outline-variant text-sm px-3 py-2">
                </label>
                <label class="flex flex-col gap-1">
                    <span class="text-xs font-semibold">Nomor WhatsApp (62...)</span>
                    <input type="text" name="whatsapp_number" value="{{ $contact->whatsapp_number ?? '' }}" required
                        class="rounded border border-light-outline-variant text-sm px-3 py-2">
                </label>
            </div>

            <label class="flex flex-col gap-1">
                <span class="text-xs font-semibold">Email Resmi</span>
                <input type="email" name="email" value="{{ $contact->email ?? '' }}" required
                    class="rounded border border-light-outline-variant text-sm px-3 py-2">
            </label>

            <label class="flex flex-col gap-1">
                <span class="text-xs font-semibold">Jam Operasional</span>
                <input type="text" name="operating_hours" value="{{ $contact->operating_hours ?? '' }}" required
                    class="rounded border border-light-outline-variant text-sm px-3 py-2">
            </label>

            <label class="flex flex-col gap-1">
                <span class="text-xs font-semibold">Alamat Garasi Batam</span>
                <textarea name="address" rows="2" required class="rounded border border-light-outline-variant text-sm px-3 py-2">{{ $contact->address ?? '' }}</textarea>
            </label>

            <div class="pt-2 border-t border-light-outline-variant flex flex-col gap-3">
                <p class="text-xs font-bold text-light-on-surface">Media Sosial</p>
                <label class="flex flex-col gap-1">
                    <span class="text-xs font-semibold">URL Instagram</span>
                    <input type="url" name="instagram_url" value="{{ $contact->instagram_url ?? '' }}" placeholder="https://instagram.com/bintangrentalbatam"
                        class="rounded border border-light-outline-variant text-sm px-3 py-2">
                </label>
                <label class="flex flex-col gap-1">
                    <span class="text-xs font-semibold">URL Facebook</span>
                    <input type="url" name="facebook_url" value="{{ $contact->facebook_url ?? '' }}" placeholder="https://facebook.com/bintangrentalbatam"
                        class="rounded border border-light-outline-variant text-sm px-3 py-2">
                </label>
                <label class="flex flex-col gap-1">
                    <span class="text-xs font-semibold">URL TikTok</span>
                    <input type="url" name="tiktok_url" value="{{ $contact->tiktok_url ?? '' }}" placeholder="https://tiktok.com/@bintangrentalbatam"
                        class="rounded border border-light-outline-variant text-sm px-3 py-2">
                </label>
            </div>

            <button type="submit"
                class="py-2.5 rounded bg-light-primary text-light-on-primary text-sm font-semibold cursor-pointer">Simpan
                Perubahan Kontak</button>
        </form>

        <!-- Lokasi Antar Jemput (pickup_locations) & Pesan Masuk (contact_messages) -->
        <div class="lg:col-span-7 flex flex-col gap-6">
            <div
                class="bg-light-surface-container-lowest rounded-xl border border-light-outline-variant p-6 flex flex-col gap-4">
                <div>
                    <h2 class="font-headline font-bold text-base">Titik Antar-Jemput / Lokasi Jemput
                        ({{ $locations->count() }})</h2>
                    <p class="text-xs text-light-on-surface-variant">Tabel: <code class="font-mono">pickup_locations</code>
                        — terhubung langsung ke dropdown Lokasi Jemput di Beranda &amp; Form Booking.</p>
                </div>

                <form action="{{ route('admin.lokasi.store') }}" method="POST"
                    class="grid grid-cols-1 sm:grid-cols-12 gap-2">
                    @csrf
                    <input type="text" name="name" required placeholder="Nama titik jemput baru..."
                        class="sm:col-span-5 rounded border border-light-outline-variant text-xs px-3 py-2">
                    <select name="category"
                        class="sm:col-span-3 rounded border border-light-outline-variant text-xs px-2 py-2">
                        <option value="bandara">Bandara</option>
                        <option value="pelabuhan">Pelabuhan</option>
                        <option value="hotel">Hotel / Kota</option>
                        <option value="wisata">Wisata</option>
                    </select>
                    <input type="text" name="notes" placeholder="Catatan (opsional)"
                        class="sm:col-span-2 rounded border border-light-outline-variant text-xs px-2 py-2">
                    <button type="submit"
                        class="sm:col-span-2 rounded bg-light-primary text-light-on-primary text-xs font-semibold py-2 cursor-pointer">+
                        Tambah</button>
                </form>

                <div class="divide-y divide-light-outline-variant">
                    @foreach ($locations as $loc)
                        <div class="py-3 flex items-center justify-between gap-3 text-sm">
                            <div class="min-w-0">
                                <div class="flex flex-wrap items-center gap-2">
                                    <p class="font-semibold">{{ $loc->name }}</p>
                                </div>
                                <p class="text-xs text-light-on-surface-variant mt-0.5">
                                    {{ ucfirst($loc->category) }} · {{ $loc->notes ?: 'Gratis antar-jemput' }}
                                </p>
                            </div>

                            <div class="flex items-center gap-1 shrink-0">
                                <button type="button" onclick="openEditLocationModal(this)"
                                    data-action="{{ route('admin.lokasi.update', $loc->id) }}"
                                    data-name="{{ $loc->name }}" data-category="{{ $loc->category }}"
                                    data-notes="{{ $loc->notes }}" data-active="{{ $loc->is_active ? '1' : '0' }}"
                                    class="p-1.5 text-light-tertiary hover:bg-light-surface-container-low rounded cursor-pointer"
                                    title="Edit lokasi">
                                    <span class="material-symbols-outlined text-base">edit</span>
                                </button>

                                @if ($loc->has_history)
                                    <button type="button" disabled
                                        class="p-1.5 text-light-on-surface-variant/40 rounded cursor-not-allowed"
                                        title="Tidak dapat dihapus karena sudah ada riwayat booking. Nonaktifkan via Edit.">
                                        <span class="material-symbols-outlined text-base">delete_forever</span>
                                    </button>
                                @else
                                    <form action="{{ route('admin.lokasi.delete', $loc->id) }}" method="POST"
                                        data-confirm="Hapus lokasi {{ $loc->name }}?">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="p-1.5 text-light-error hover:bg-light-error-container/50 rounded cursor-pointer"
                                            title="Hapus lokasi">
                                            <span class="material-symbols-outlined text-base">delete</span>
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="bg-light-surface-container-lowest rounded-xl border border-light-outline-variant overflow-hidden">
                <div class="p-4 border-b border-light-outline-variant">
                    <h2 class="font-headline font-bold text-sm">Pesan Masuk Pelanggan ({{ $messages->count() }}) — <code
                            class="font-mono text-xs">contact_messages</code></h2>
                </div>
                <div class="divide-y divide-light-outline-variant">
                    @foreach ($messages as $msg)
                        @php
                            $waReplyText = "Halo Kak {$msg->name}, terima kasih telah menghubungi Bintang Rental Mobil Batam mengenai \"{$msg->subject}\". ";
                            $hasPhone = preg_replace('/\D+/', '', (string) $msg->phone) !== '';
                        @endphp
                        <div class="p-4">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <p class="font-semibold text-sm">{{ $msg->name }} <span
                                        class="text-xs font-normal text-light-on-surface-variant">({{ $msg->phone }})</span>
                                </p>
                                <div class="flex items-center gap-2">
                                    @if ($hasPhone)
                                        <a href="{{ \App\Support\FrontendData::waUrl($waReplyText, $msg->phone) }}"
                                            target="_blank" rel="noopener noreferrer"
                                            class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md text-[11px] font-semibold bg-success text-white hover:opacity-90 transition-opacity"
                                            title="Balas pesan ini via WhatsApp">
                                            <span class="material-symbols-outlined text-sm leading-none">chat</span>
                                            <span>Balas WA</span>
                                        </a>
                                    @endif
                                    <span
                                        class="px-2 py-0.5 rounded-full text-[11px] font-semibold bg-warning-container text-on-warning-container">{{ $msg->status }}</span>
                                </div>
                            </div>
                            <p class="text-xs font-semibold text-light-primary mt-1">{{ $msg->subject }}</p>
                            <p class="text-xs text-light-on-surface-variant mt-1">{{ $msg->message }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Edit Lokasi -->
    <div id="edit-location-modal"
        class="hidden fixed inset-0 z-50 bg-light-inverse-surface/60 flex items-center justify-center p-4" role="dialog"
        aria-modal="true">
        <div
            class="bg-light-surface-container-lowest rounded-xl border border-light-outline-variant shadow-xl max-w-md w-full p-6 flex flex-col gap-4">
            <div class="flex items-center justify-between pb-3 border-b border-light-outline-variant">
                <h3 class="font-headline font-bold text-base">Edit Titik Antar-Jemput</h3>
                <button type="button" onclick="closeEditLocationModal()"
                    class="w-8 h-8 rounded-full bg-light-surface-container-low flex items-center justify-center cursor-pointer">
                    <span class="material-symbols-outlined text-lg">close</span>
                </button>
            </div>

            <form id="edit-location-form" method="POST" class="flex flex-col gap-4">
                @csrf
                @method('PUT')

                <label class="flex flex-col gap-1">
                    <span class="text-xs font-semibold">Nama Lokasi *</span>
                    <input type="text" name="name" id="edit-loc-name" required
                        class="rounded border border-light-outline-variant text-sm px-3 py-2">
                </label>

                <label class="flex flex-col gap-1">
                    <span class="text-xs font-semibold">Kategori *</span>
                    <select name="category" id="edit-loc-cat"
                        class="rounded border border-light-outline-variant text-sm px-3 py-2">
                        <option value="bandara">Bandara</option>
                        <option value="pelabuhan">Pelabuhan</option>
                        <option value="hotel">Hotel / Kota</option>
                        <option value="wisata">Wisata</option>
                    </select>
                </label>

                <label class="flex flex-col gap-1">
                    <span class="text-xs font-semibold">Catatan</span>
                    <input type="text" name="notes" id="edit-loc-notes" placeholder="Contoh: Gratis antar-jemput"
                        class="rounded border border-light-outline-variant text-sm px-3 py-2">
                </label>

                <label class="inline-flex items-center gap-2 text-xs font-semibold">
                    <input type="checkbox" name="is_active" id="edit-loc-active" value="1"
                        class="rounded border-light-outline-variant text-light-primary">
                    <span>Tampilkan lokasi ini di website</span>
                </label>

                <div class="flex justify-end gap-2 pt-2 border-t border-light-outline-variant">
                    <button type="button" onclick="closeEditLocationModal()"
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
        function openEditLocationModal(btn) {
            document.getElementById('edit-location-form').action = btn.getAttribute('data-action');
            document.getElementById('edit-loc-name').value = btn.getAttribute('data-name');
            document.getElementById('edit-loc-cat').value = btn.getAttribute('data-category');
            document.getElementById('edit-loc-notes').value = btn.getAttribute('data-notes') || '';
            document.getElementById('edit-loc-active').checked = btn.getAttribute('data-active') === '1';
            document.getElementById('edit-location-modal').classList.remove('hidden');
        }

        function closeEditLocationModal() {
            document.getElementById('edit-location-modal').classList.add('hidden');
        }
    </script>
@endpush
