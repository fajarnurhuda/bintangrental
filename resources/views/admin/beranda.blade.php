@extends('layouts.admin')

@section('title', 'Statistik & Keunggulan Beranda — Admin Bintang Rental')
@section('page_title', 'Konten Beranda: Statistik & Keunggulan')
@section('page_subtitle', 'Kelola tabel trust_statistics dan company_advantages pada database MySQL')

@php
    $advIcons = [
        ['name' => 'verified', 'label' => 'Terawat'],
        ['name' => 'flight_land', 'label' => 'Bandara'],
        ['name' => 'payments', 'label' => 'Transparan'],
        ['name' => 'support_agent', 'label' => '24 Jam CS'],
        ['name' => 'directions_car', 'label' => 'Armada'],
        ['name' => 'schedule', 'label' => 'Tepat Waktu'],
        ['name' => 'star', 'label' => 'Rating'],
        ['name' => 'shield', 'label' => 'Aman'],
    ];
@endphp

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-start">
        <!-- Statistik Kepercayaan -->
        <div class="flex flex-col gap-5">
            <form action="{{ route('admin.stat.store') }}" method="POST"
                class="bg-light-surface-container-lowest rounded-xl border border-light-outline-variant p-5 flex flex-col gap-3">
                @csrf
                <h2 class="font-headline font-bold text-base">Tambah Statistik Kepercayaan</h2>
                <div class="grid grid-cols-2 gap-3">
                    <input type="text" name="value" required placeholder="Nilai (mis: 45+ Unit)"
                        class="rounded border border-light-outline-variant text-sm px-3 py-2">
                    <input type="text" name="label" required placeholder="Label keterangan"
                        class="rounded border border-light-outline-variant text-sm px-3 py-2">
                </div>
                <button type="submit"
                    class="py-2 rounded bg-light-primary text-light-on-primary text-xs font-semibold cursor-pointer">+
                    Simpan Statistik</button>
            </form>

            <div class="bg-light-surface-container-lowest rounded-xl border border-light-outline-variant overflow-hidden">
                <div class="p-4 border-b border-light-outline-variant">
                    <h3 class="font-headline font-bold text-sm">Statistik Beranda ({{ $stats->count() }}) — <code
                            class="font-mono text-xs">trust_statistics</code></h3>
                </div>
                <div class="divide-y divide-light-outline-variant">
                    @foreach ($stats as $st)
                        <div class="p-4 flex items-center justify-between gap-3">
                            <div>
                                <div class="flex items-center gap-2">
                                    <p class="font-headline font-bold text-lg text-light-primary">{{ $st->value }}</p>
                                </div>
                                <p class="text-xs text-light-on-surface-variant">{{ $st->label }}</p>
                            </div>
                            <div class="flex items-center gap-1 shrink-0">
                                <button type="button" onclick="openEditStatModal(this)"
                                    data-action="{{ route('admin.stat.update', $st->id) }}" data-value="{{ $st->value }}"
                                    data-label="{{ $st->label }}" data-active="{{ $st->is_active ? '1' : '0' }}"
                                    class="p-1.5 text-light-tertiary hover:bg-light-surface-container-low rounded cursor-pointer"
                                    title="Edit statistik">
                                    <span class="material-symbols-outlined text-base">edit</span>
                                </button>
                                <form action="{{ route('admin.stat.delete', $st->id) }}" method="POST"
                                    data-confirm="Hapus statistik ini?">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="p-1.5 text-light-error hover:bg-light-error-container/50 rounded cursor-pointer"
                                        title="Hapus statistik">
                                        <span class="material-symbols-outlined text-base">delete</span>
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Keunggulan Perusahaan -->
        <div class="flex flex-col gap-5">
            <form action="{{ route('admin.advantage.store') }}" method="POST"
                class="bg-light-surface-container-lowest rounded-xl border border-light-outline-variant p-5 flex flex-col gap-3">
                @csrf
                <h2 class="font-headline font-bold text-base">Tambah Keunggulan Layanan</h2>
                <input type="text" name="title" required placeholder="Judul keunggulan..."
                    class="rounded border border-light-outline-variant text-sm px-3 py-2">
                <textarea name="description" rows="2" required placeholder="Deskripsi singkat..."
                    class="rounded border border-light-outline-variant text-sm px-3 py-2"></textarea>

                <div class="flex flex-col gap-1">
                    <span class="text-xs font-semibold">Pilih Ikon</span>
                    <input type="hidden" name="icon" id="add-adv-icon" value="verified">
                    <div class="grid grid-cols-4 gap-2" data-picker-target="add-adv-icon">
                        @foreach ($advIcons as $opt)
                            <button type="button" onclick="selectAdvIcon('add-adv-icon', '{{ $opt['name'] }}')"
                                data-icon-value="{{ $opt['name'] }}"
                                class="adv-icon-btn flex flex-col items-center gap-0.5 p-1.5 rounded border text-center cursor-pointer {{ $opt['name'] === 'verified' ? 'border-light-primary bg-light-primary/10 text-light-primary' : 'border-light-outline-variant text-light-on-surface-variant' }}">
                                <span class="material-symbols-outlined text-lg">{{ $opt['name'] }}</span>
                                <span class="text-[10px] font-semibold">{{ $opt['label'] }}</span>
                            </button>
                        @endforeach
                    </div>
                </div>

                <button type="submit"
                    class="py-2 rounded bg-light-primary text-light-on-primary text-xs font-semibold cursor-pointer">+
                    Simpan Keunggulan</button>
            </form>

            <div class="bg-light-surface-container-lowest rounded-xl border border-light-outline-variant overflow-hidden">
                <div class="p-4 border-b border-light-outline-variant">
                    <h3 class="font-headline font-bold text-sm">Daftar Keunggulan ({{ $advantages->count() }}) — <code
                            class="font-mono text-xs">company_advantages</code></h3>
                </div>
                <div class="divide-y divide-light-outline-variant">
                    @foreach ($advantages as $adv)
                        <div class="p-4 flex items-start justify-between gap-3">
                            <div class="flex items-start gap-3">
                                <div
                                    class="w-9 h-9 rounded-lg bg-success-container text-on-success-container flex items-center justify-center shrink-0 mt-0.5">
                                    <span class="material-symbols-outlined text-lg">{{ $adv->icon ?? 'verified' }}</span>
                                </div>
                                <div>
                                    <div class="flex items-center gap-2">
                                        <p class="font-semibold text-sm">{{ $adv->title }}</p>
                                    </div>
                                    <p class="text-xs text-light-on-surface-variant mt-1">{{ $adv->description }}</p>
                                </div>
                            </div>
                            <div class="flex items-center gap-1 shrink-0">
                                <button type="button" onclick="openEditAdvantageModal(this)"
                                    data-action="{{ route('admin.advantage.update', $adv->id) }}"
                                    data-title="{{ $adv->title }}" data-description="{{ $adv->description }}"
                                    data-icon="{{ $adv->icon ?? 'verified' }}"
                                    data-active="{{ $adv->is_active ? '1' : '0' }}"
                                    class="p-1.5 text-light-tertiary hover:bg-light-surface-container-low rounded cursor-pointer"
                                    title="Edit keunggulan">
                                    <span class="material-symbols-outlined text-base">edit</span>
                                </button>
                                <form action="{{ route('admin.advantage.delete', $adv->id) }}" method="POST"
                                    data-confirm="Hapus keunggulan ini?">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="p-1.5 text-light-error hover:bg-light-error-container/50 rounded cursor-pointer"
                                        title="Hapus keunggulan">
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

    <!-- Modal Edit Statistik -->
    <div id="edit-stat-modal"
        class="hidden fixed inset-0 z-50 bg-light-inverse-surface/60 flex items-center justify-center p-4" role="dialog"
        aria-modal="true">
        <div
            class="bg-light-surface-container-lowest rounded-xl border border-light-outline-variant shadow-xl max-w-md w-full p-6 flex flex-col gap-4">
            <div class="flex items-center justify-between pb-3 border-b border-light-outline-variant">
                <h3 class="font-headline font-bold text-base">Edit Statistik Kepercayaan</h3>
                <button type="button" onclick="closeEditStatModal()"
                    class="w-8 h-8 rounded-full bg-light-surface-container-low flex items-center justify-center cursor-pointer">
                    <span class="material-symbols-outlined text-lg">close</span>
                </button>
            </div>
            <form id="edit-stat-form" method="POST" class="flex flex-col gap-4">
                @csrf
                @method('PUT')
                <label class="flex flex-col gap-1">
                    <span class="text-xs font-semibold">Nilai Statistik *</span>
                    <input type="text" name="value" id="edit-stat-value" required
                        class="rounded border border-light-outline-variant text-sm px-3 py-2">
                </label>
                <label class="flex flex-col gap-1">
                    <span class="text-xs font-semibold">Label Keterangan *</span>
                    <input type="text" name="label" id="edit-stat-label" required
                        class="rounded border border-light-outline-variant text-sm px-3 py-2">
                </label>
                <label class="inline-flex items-center gap-2 text-xs font-semibold">
                    <input type="checkbox" name="is_active" id="edit-stat-active" value="1"
                        class="rounded border-light-outline-variant text-light-primary">
                    <span>Tampilkan di halaman Beranda</span>
                </label>
                <div class="flex justify-end gap-2 pt-2 border-t border-light-outline-variant">
                    <button type="button" onclick="closeEditStatModal()"
                        class="px-4 py-2 rounded bg-light-surface-container-low border border-light-outline-variant text-xs font-semibold cursor-pointer">Batal</button>
                    <button type="submit"
                        class="px-5 py-2 rounded bg-light-primary text-light-on-primary text-xs font-semibold cursor-pointer">Simpan
                        Perubahan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Edit Keunggulan -->
    <div id="edit-adv-modal"
        class="hidden fixed inset-0 z-50 bg-light-inverse-surface/60 flex items-center justify-center p-4" role="dialog"
        aria-modal="true">
        <div
            class="bg-light-surface-container-lowest rounded-xl border border-light-outline-variant shadow-xl max-w-md w-full p-6 flex flex-col gap-4">
            <div class="flex items-center justify-between pb-3 border-b border-light-outline-variant">
                <h3 class="font-headline font-bold text-base">Edit Keunggulan Layanan</h3>
                <button type="button" onclick="closeEditAdvantageModal()"
                    class="w-8 h-8 rounded-full bg-light-surface-container-low flex items-center justify-center cursor-pointer">
                    <span class="material-symbols-outlined text-lg">close</span>
                </button>
            </div>
            <form id="edit-adv-form" method="POST" class="flex flex-col gap-4">
                @csrf
                @method('PUT')
                <label class="flex flex-col gap-1">
                    <span class="text-xs font-semibold">Judul Keunggulan *</span>
                    <input type="text" name="title" id="edit-adv-title" required
                        class="rounded border border-light-outline-variant text-sm px-3 py-2">
                </label>
                <label class="flex flex-col gap-1">
                    <span class="text-xs font-semibold">Deskripsi *</span>
                    <textarea name="description" id="edit-adv-desc" rows="3" required
                        class="rounded border border-light-outline-variant text-sm px-3 py-2"></textarea>
                </label>
                <div class="flex flex-col gap-1">
                    <span class="text-xs font-semibold">Pilih Ikon</span>
                    <input type="hidden" name="icon" id="edit-adv-icon">
                    <div class="grid grid-cols-4 gap-2" data-picker-target="edit-adv-icon">
                        @foreach ($advIcons as $opt)
                            <button type="button" onclick="selectAdvIcon('edit-adv-icon', '{{ $opt['name'] }}')"
                                data-icon-value="{{ $opt['name'] }}"
                                class="adv-icon-btn flex flex-col items-center gap-0.5 p-1.5 rounded border border-light-outline-variant text-light-on-surface-variant text-center cursor-pointer">
                                <span class="material-symbols-outlined text-lg">{{ $opt['name'] }}</span>
                                <span class="text-[10px] font-semibold">{{ $opt['label'] }}</span>
                            </button>
                        @endforeach
                    </div>
                </div>
                <label class="inline-flex items-center gap-2 text-xs font-semibold">
                    <input type="checkbox" name="is_active" id="edit-adv-active" value="1"
                        class="rounded border-light-outline-variant text-light-primary">
                    <span>Tampilkan di halaman Beranda</span>
                </label>
                <div class="flex justify-end gap-2 pt-2 border-t border-light-outline-variant">
                    <button type="button" onclick="closeEditAdvantageModal()"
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
        function selectAdvIcon(targetId, iconVal) {
            document.getElementById(targetId).value = iconVal;
            var container = document.querySelector('[data-picker-target="' + targetId + '"]');
            if (!container) return;
            container.querySelectorAll('.adv-icon-btn').forEach(function(btn) {
                var active = btn.getAttribute('data-icon-value') === iconVal;
                btn.className =
                    'adv-icon-btn flex flex-col items-center gap-0.5 p-1.5 rounded border text-center cursor-pointer ' +
                    (
                        active ? 'border-light-primary bg-light-primary/10 text-light-primary' :
                        'border-light-outline-variant text-light-on-surface-variant'
                    );
            });
        }

        function openEditStatModal(btn) {
            document.getElementById('edit-stat-form').action = btn.getAttribute('data-action');
            document.getElementById('edit-stat-value').value = btn.getAttribute('data-value');
            document.getElementById('edit-stat-label').value = btn.getAttribute('data-label');
            document.getElementById('edit-stat-active').checked = btn.getAttribute('data-active') === '1';
            document.getElementById('edit-stat-modal').classList.remove('hidden');
        }

        function closeEditStatModal() {
            document.getElementById('edit-stat-modal').classList.add('hidden');
        }

        function openEditAdvantageModal(btn) {
            var icon = btn.getAttribute('data-icon') || 'verified';
            document.getElementById('edit-adv-form').action = btn.getAttribute('data-action');
            document.getElementById('edit-adv-title').value = btn.getAttribute('data-title');
            document.getElementById('edit-adv-desc').value = btn.getAttribute('data-description');
            document.getElementById('edit-adv-active').checked = btn.getAttribute('data-active') === '1';
            selectAdvIcon('edit-adv-icon', icon);
            document.getElementById('edit-adv-modal').classList.remove('hidden');
        }

        function closeEditAdvantageModal() {
            document.getElementById('edit-adv-modal').classList.add('hidden');
        }
    </script>
@endpush
