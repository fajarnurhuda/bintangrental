@extends('layouts.admin')

@section('title', 'Master Layanan — Admin Bintang Rental')
@section('page_title', 'Master Layanan & Paket')
@section('page_subtitle', 'Kelola tabel services pada database MySQL (Tambah, Edit, dan Hapus)')

@php
    $iconOptions = [
        ['name' => 'directions_car', 'label' => 'Mobil'],
        ['name' => 'key', 'label' => 'Lepas Kunci'],
        ['name' => 'person_pin_circle', 'label' => 'Dengan Sopir'],
        ['name' => 'flight_land', 'label' => 'Bandara'],
        ['name' => 'directions_boat', 'label' => 'Pelabuhan'],
        ['name' => 'favorite', 'label' => 'Wedding'],
        ['name' => 'apartment', 'label' => 'Korporat'],
        ['name' => 'airport_shuttle', 'label' => 'Minibus'],
        ['name' => 'map', 'label' => 'Wisata'],
        ['name' => 'schedule', 'label' => '24 Jam'],
        ['name' => 'verified', 'label' => 'Garansi'],
        ['name' => 'support_agent', 'label' => 'Layanan CS'],
    ];
@endphp

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        <!-- Form Tambah Layanan -->
        <form action="{{ route('admin.layanan.store') }}" method="POST"
            class="lg:col-span-4 bg-light-surface-container-lowest rounded-xl border border-light-outline-variant p-6 flex flex-col gap-4">
            @csrf
            <h2 class="font-headline font-bold text-base">Tambah Layanan Baru</h2>

            <label class="flex flex-col gap-1">
                <span class="text-xs font-semibold">Judul Layanan *</span>
                <input type="text" name="title" required placeholder="Contoh: Tour Barelang Full Day"
                    class="rounded border border-light-outline-variant text-sm px-3 py-2">
            </label>

            <label class="flex flex-col gap-1">
                <span class="text-xs font-semibold">Nama Singkat *</span>
                <input type="text" name="short_title" required placeholder="Tour Barelang"
                    class="rounded border border-light-outline-variant text-sm px-3 py-2">
            </label>

            <!-- Visual Icon Picker (Tambah) -->
            <div class="flex flex-col gap-1.5">
                <span class="text-xs font-semibold">Pilih Ikon Layanan *</span>
                <input type="hidden" name="icon" id="add-svc-icon" value="directions_car" required>
                <div class="grid grid-cols-4 gap-2" data-picker-target="add-svc-icon">
                    @foreach ($iconOptions as $opt)
                        <button type="button" onclick="selectServiceIcon('add-svc-icon', '{{ $opt['name'] }}', this)"
                            data-icon-value="{{ $opt['name'] }}"
                            class="icon-pick-btn flex flex-col items-center justify-center gap-1 p-2 rounded-lg border text-center transition-colors cursor-pointer {{ $opt['name'] === 'directions_car' ? 'border-light-primary bg-light-primary/10 text-light-primary' : 'border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface-variant hover:bg-light-surface-container-low' }}">
                            <span class="material-symbols-outlined text-xl">{{ $opt['name'] }}</span>
                            <span class="text-[10px] font-semibold leading-tight">{{ $opt['label'] }}</span>
                        </button>
                    @endforeach
                </div>
            </div>

            <label class="flex flex-col gap-1">
                <span class="text-xs font-semibold">Harga Mulai Dari *</span>
                <input type="text" name="price_from" required placeholder="Rp 450.000 / paket"
                    class="rounded border border-light-outline-variant text-sm px-3 py-2">
            </label>

            <label class="flex flex-col gap-1">
                <span class="text-xs font-semibold">Ringkasan *</span>
                <textarea name="summary" rows="3" required class="rounded border border-light-outline-variant text-sm px-3 py-2"></textarea>
            </label>

            <label class="flex flex-col gap-1">
                <span class="text-xs font-semibold">Poin Keunggulan (1 baris per poin)</span>
                <textarea name="highlights_text" rows="3" placeholder="Gratis antar-jemput Bandara&#10;Driver berpengalaman"
                    class="rounded border border-light-outline-variant text-sm px-3 py-2"></textarea>
            </label>

            <button type="submit"
                class="w-full py-2.5 rounded bg-light-primary text-light-on-primary text-sm font-semibold cursor-pointer">+
                Simpan Layanan</button>
        </form>

        <!-- Daftar Layanan -->
        <div class="lg:col-span-8 grid grid-cols-1 md:grid-cols-2 gap-4">
            @foreach ($services as $svc)
                <div
                    class="bg-light-surface-container-lowest rounded-xl border border-light-outline-variant p-5 flex flex-col gap-3">
                    <div class="flex items-start justify-between gap-2">
                        <div class="flex items-center gap-3">
                            <div
                                class="w-10 h-10 rounded-lg bg-light-surface-container-low flex items-center justify-center text-light-primary shrink-0">
                                <span class="material-symbols-outlined text-2xl">{{ $svc->icon }}</span>
                            </div>
                            <div>
                                <div class="flex flex-wrap items-center gap-2">
                                    <h3 class="font-headline font-bold text-sm">{{ $svc->title }}</h3>
                                    <span
                                        class="px-2 py-0.5 rounded-full text-[10px] font-semibold {{ $svc->is_active ? 'bg-success-container text-on-success-container' : 'bg-light-surface-container text-light-on-surface-variant' }}">
                                        {{ $svc->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </div>
                                <p class="font-mono text-xs text-light-primary mt-0.5">{{ $svc->price_from }}</p>
                            </div>
                        </div>

                        <div class="flex items-center gap-1 shrink-0">
                            <button type="button" onclick="openEditServiceModal(this)"
                                data-action="{{ route('admin.layanan.update', $svc->id) }}"
                                data-title="{{ $svc->title }}" data-short-title="{{ $svc->short_title }}"
                                data-icon="{{ $svc->icon }}" data-price-from="{{ $svc->price_from }}"
                                data-summary="{{ $svc->summary }}"
                                data-highlights="{{ implode("\n", $svc->highlights ?? []) }}"
                                data-active="{{ $svc->is_active ? '1' : '0' }}"
                                class="p-1.5 text-light-tertiary hover:bg-light-surface-container-low rounded cursor-pointer"
                                title="Edit layanan">
                                <span class="material-symbols-outlined text-base">edit</span>
                            </button>
                            @if ($svc->has_history)
                                <button type="button" disabled
                                    class="p-1.5 text-light-on-surface-variant/40 rounded cursor-not-allowed"
                                    title="Tidak dapat dihapus karena sudah digunakan di riwayat booking. Nonaktifkan via Edit.">
                                    <span class="material-symbols-outlined text-base">delete_forever</span>
                                </button>
                            @else
                                <form action="{{ route('admin.layanan.delete', $svc->id) }}" method="POST"
                                    data-confirm="Hapus layanan ini?">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="p-1.5 text-light-error hover:bg-light-error-container/50 rounded cursor-pointer"
                                        title="Hapus layanan">
                                        <span class="material-symbols-outlined text-base">delete</span>
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>

                    <p class="text-xs text-light-on-surface-variant flex-1">{{ $svc->summary }}</p>

                    @if (!empty($svc->highlights))
                        <ul
                            class="pt-2 border-t border-light-outline-variant space-y-1 text-[11px] text-light-on-surface-variant">
                            @foreach (array_slice($svc->highlights, 0, 3) as $hl)
                                <li class="flex items-start gap-1.5">
                                    <span class="material-symbols-outlined text-xs text-success mt-0.5">check</span>
                                    <span>{{ $hl }}</span>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            @endforeach
        </div>
    </div>

    <!-- Modal Edit Layanan -->
    <div id="edit-service-modal"
        class="hidden fixed inset-0 z-50 bg-light-inverse-surface/60 flex items-center justify-center p-4" role="dialog"
        aria-modal="true" aria-labelledby="edit-service-title">
        <div
            class="bg-light-surface-container-lowest rounded-xl border border-light-outline-variant shadow-xl max-w-lg w-full p-6 flex flex-col gap-4 max-h-[90vh] overflow-y-auto">
            <div class="flex items-center justify-between pb-3 border-b border-light-outline-variant">
                <h3 id="edit-service-title" class="font-headline font-bold text-base text-light-on-surface">Edit Layanan
                </h3>
                <button type="button" onclick="closeEditServiceModal()"
                    class="w-8 h-8 rounded-full bg-light-surface-container-low flex items-center justify-center text-light-on-surface cursor-pointer">
                    <span class="material-symbols-outlined text-lg">close</span>
                </button>
            </div>

            <form id="edit-service-form" method="POST" class="flex flex-col gap-4">
                @csrf
                @method('PUT')

                <label class="flex flex-col gap-1">
                    <span class="text-xs font-semibold">Judul Layanan *</span>
                    <input type="text" name="title" id="edit-svc-title" required
                        class="rounded border border-light-outline-variant text-sm px-3 py-2">
                </label>

                <label class="flex flex-col gap-1">
                    <span class="text-xs font-semibold">Nama Singkat *</span>
                    <input type="text" name="short_title" id="edit-svc-short" required
                        class="rounded border border-light-outline-variant text-sm px-3 py-2">
                </label>

                <!-- Visual Icon Picker (Edit) -->
                <div class="flex flex-col gap-1.5">
                    <span class="text-xs font-semibold">Pilih Ikon Layanan *</span>
                    <input type="hidden" name="icon" id="edit-svc-icon" required>
                    <div class="grid grid-cols-4 sm:grid-cols-6 gap-2" data-picker-target="edit-svc-icon">
                        @foreach ($iconOptions as $opt)
                            <button type="button"
                                onclick="selectServiceIcon('edit-svc-icon', '{{ $opt['name'] }}', this)"
                                data-icon-value="{{ $opt['name'] }}"
                                class="icon-pick-btn flex flex-col items-center justify-center gap-1 p-2 rounded-lg border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface-variant hover:bg-light-surface-container-low text-center transition-colors cursor-pointer">
                                <span class="material-symbols-outlined text-xl">{{ $opt['name'] }}</span>
                                <span class="text-[10px] font-semibold leading-tight">{{ $opt['label'] }}</span>
                            </button>
                        @endforeach
                    </div>
                </div>

                <label class="flex flex-col gap-1">
                    <span class="text-xs font-semibold">Harga Mulai Dari *</span>
                    <input type="text" name="price_from" id="edit-svc-price" required
                        class="rounded border border-light-outline-variant text-sm px-3 py-2">
                </label>

                <label class="flex flex-col gap-1">
                    <span class="text-xs font-semibold">Ringkasan *</span>
                    <textarea name="summary" id="edit-svc-summary" rows="3" required
                        class="rounded border border-light-outline-variant text-sm px-3 py-2"></textarea>
                </label>

                <label class="flex flex-col gap-1">
                    <span class="text-xs font-semibold">Poin Keunggulan (1 baris per poin)</span>
                    <textarea name="highlights_text" id="edit-svc-highlights" rows="4"
                        class="rounded border border-light-outline-variant text-sm px-3 py-2"></textarea>
                </label>

                <label class="inline-flex items-center gap-2 text-xs font-semibold">
                    <input type="checkbox" name="is_active" id="edit-svc-active" value="1"
                        class="rounded border-light-outline-variant text-light-primary">
                    <span>Tampilkan layanan ini di halaman depan</span>
                </label>

                <div class="flex justify-end gap-2 pt-2 border-t border-light-outline-variant">
                    <button type="button" onclick="closeEditServiceModal()"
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
        function highlightSelectedIcon(targetInputId, iconValue) {
            var container = document.querySelector('[data-picker-target="' + targetInputId + '"]');
            if (!container) return;
            container.querySelectorAll('.icon-pick-btn').forEach(function(btn) {
                var isSelected = btn.getAttribute('data-icon-value') === iconValue;
                btn.className =
                    'icon-pick-btn flex flex-col items-center justify-center gap-1 p-2 rounded-lg border text-center transition-colors cursor-pointer ' +
                    (
                        isSelected ?
                        'border-light-primary bg-light-primary/10 text-light-primary' :
                        'border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface-variant hover:bg-light-surface-container-low'
                    );
            });
        }

        function selectServiceIcon(targetInputId, iconValue) {
            document.getElementById(targetInputId).value = iconValue;
            highlightSelectedIcon(targetInputId, iconValue);
        }

        function openEditServiceModal(btn) {
            var currentIcon = btn.getAttribute('data-icon') || 'directions_car';
            document.getElementById('edit-service-form').action = btn.getAttribute('data-action');
            document.getElementById('edit-svc-title').value = btn.getAttribute('data-title');
            document.getElementById('edit-svc-short').value = btn.getAttribute('data-short-title');
            document.getElementById('edit-svc-icon').value = currentIcon;
            document.getElementById('edit-svc-price').value = btn.getAttribute('data-price-from');
            document.getElementById('edit-svc-summary').value = btn.getAttribute('data-summary');
            document.getElementById('edit-svc-highlights').value = btn.getAttribute('data-highlights');
            document.getElementById('edit-svc-active').checked = btn.getAttribute('data-active') === '1';
            highlightSelectedIcon('edit-svc-icon', currentIcon);
            document.getElementById('edit-service-modal').classList.remove('hidden');
        }

        function closeEditServiceModal() {
            document.getElementById('edit-service-modal').classList.add('hidden');
        }
    </script>
@endpush
