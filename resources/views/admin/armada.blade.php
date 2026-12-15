@extends('layouts.admin')

@section('title', 'Master Armada & Galeri — Admin Bintang Rental')
@section('page_title', 'Master Armada & Galeri Foto')
@section('page_subtitle', 'Kelola tabel vehicles dan vehicle_images pada database MySQL')

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        <!-- Form Tambah Armada -->
        <form action="{{ route('admin.armada.store') }}" method="POST" enctype="multipart/form-data"
            class="lg:col-span-4 bg-light-surface-container-lowest rounded-xl border border-light-outline-variant p-6 flex flex-col gap-4">
            @csrf
            <h2 class="font-headline font-bold text-base">Tambah Unit Armada Baru</h2>

            <label class="flex flex-col gap-1">
                <span class="text-xs font-semibold">Nama Unit *</span>
                <input type="text" name="name" required placeholder="Contoh: Suzuki Ertiga Hybrid"
                    class="rounded border border-light-outline-variant text-sm px-3 py-2">
            </label>

            <div class="grid grid-cols-2 gap-3">
                <label class="flex flex-col gap-1">
                    <span class="text-xs font-semibold">Merek *</span>
                    <input type="text" name="brand" required placeholder="Toyota / Honda"
                        class="rounded border border-light-outline-variant text-sm px-3 py-2">
                </label>
                <label class="flex flex-col gap-1">
                    <span class="text-xs font-semibold">Kategori *</span>
                    <select name="category" class="rounded border border-light-outline-variant text-sm px-3 py-2">
                        <option value="city_car">City Car</option>
                        <option value="mpv" selected>MPV Keluarga</option>
                        <option value="suv">SUV</option>
                        <option value="premium">VIP Luxury</option>
                        <option value="van">Minibus / Hiace</option>
                    </select>
                </label>
            </div>

            <div class="grid grid-cols-3 gap-3">
                <label class="flex flex-col gap-1">
                    <span class="text-xs font-semibold">Tahun *</span>
                    <input type="number" name="year" value="2024" required
                        class="rounded border border-light-outline-variant text-sm px-3 py-2">
                </label>
                <label class="flex flex-col gap-1">
                    <span class="text-xs font-semibold">Kursi *</span>
                    <input type="number" name="seats" value="7" required
                        class="rounded border border-light-outline-variant text-sm px-3 py-2">
                </label>
                <label class="flex flex-col gap-1">
                    <span class="text-xs font-semibold">Transmisi *</span>
                    <select name="transmission_short" class="rounded border border-light-outline-variant text-sm px-3 py-2">
                        <option value="Matic">Matic</option>
                        <option value="Manual">Manual</option>
                    </select>
                </label>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <label class="flex flex-col gap-1">
                    <span class="text-xs font-semibold">BBM *</span>
                    <select name="fuel" class="w-full rounded border border-light-outline-variant text-sm px-3 py-2">
                        <option value="Bensin">Bensin</option>
                        <option value="Bensin Turbo">Bensin Turbo</option>
                        <option value="Bensin / Hybrid">Bensin / Hybrid</option>
                        <option value="Diesel">Diesel</option>
                        <option value="Hybrid">Hybrid</option>
                    </select>
                </label>
                <label class="flex flex-col gap-1">
                    <span class="text-xs font-semibold">Status *</span>
                    <select name="status" class="w-full rounded border border-light-outline-variant text-sm pl-3 pr-8 py-2">
                        <option value="Tersedia">Tersedia</option>
                        <option value="Terbatas">Terbatas</option>
                        <option value="Penuh">Penuh</option>
                        <option value="Maintenance">Maintenance</option>
                    </select>
                </label>
            </div>

            <label class="flex flex-col gap-1">
                <span class="text-xs font-semibold">Badge</span>
                <input type="text" name="badge" placeholder="Populer / Hemat / Baru"
                    class="w-full rounded border border-light-outline-variant text-sm px-3 py-2">
            </label>

            <div class="grid grid-cols-2 gap-3">
                <label class="flex flex-col gap-1">
                    <span class="text-xs font-semibold">Mesin (cc / tipe)</span>
                    <input type="text" name="engine" placeholder="Contoh: 1.5L Dual VVT-i"
                        class="rounded border border-light-outline-variant text-sm px-3 py-2">
                </label>
                <label class="flex flex-col gap-1">
                    <span class="text-xs font-semibold">Kapasitas Bagasi</span>
                    <input type="text" name="luggage" placeholder="Contoh: 3-4 Koper"
                        class="rounded border border-light-outline-variant text-sm px-3 py-2">
                </label>
            </div>

            <label class="flex flex-col gap-1">
                <span class="text-xs font-semibold">Fitur Unit (1 baris per fitur)</span>
                <textarea name="features_text" rows="3"
                    placeholder="AC Double Blower&#10;Kamera Mundur&#10;Apple CarPlay &amp; Android Auto"
                    class="rounded border border-light-outline-variant text-sm px-3 py-2"></textarea>
            </label>

            <label class="flex flex-col gap-1">
                <span class="text-xs font-semibold">Upload Foto Utama (JPG/PNG/WebP, maks. 2 MB)</span>
                <input type="file" name="image_file" accept="image/*"
                    class="rounded border border-light-outline-variant text-xs px-3 py-2 bg-light-surface-container-low">
            </label>

            <label class="flex flex-col gap-1">
                <span class="text-xs font-semibold">Deskripsi</span>
                <textarea name="description" rows="2" placeholder="Deskripsi singkat keunggulan unit..."
                    class="rounded border border-light-outline-variant text-sm px-3 py-2"></textarea>
            </label>

            <div class="flex flex-wrap gap-4">
                <label class="inline-flex items-center gap-2 text-xs font-semibold">
                    <input type="checkbox" name="self_drive" value="1" checked
                        class="rounded border-light-outline-variant text-light-primary">
                    <span>Tersedia Lepas Kunci</span>
                </label>
                <label class="inline-flex items-center gap-2 text-xs font-semibold">
                    <input type="checkbox" name="is_active" value="1" checked
                        class="rounded border-light-outline-variant text-light-primary">
                    <span>Tampilkan di Website</span>
                </label>
            </div>

            <button type="submit"
                class="w-full py-2.5 rounded bg-light-primary text-light-on-primary text-sm font-semibold cursor-pointer">
                + Simpan Unit Armada
            </button>
        </form>

        <!-- Tabel Daftar Armada -->
        <div class="lg:col-span-8 flex flex-col gap-6">
            <div class="bg-light-surface-container-lowest rounded-xl border border-light-outline-variant overflow-hidden">
                <div class="p-5 border-b border-light-outline-variant flex items-center justify-between">
                    <div>
                        <h2 class="font-headline font-bold text-base">Daftar Armada ({{ $vehicles->count() }} Unit)</h2>
                        <p class="text-xs text-light-on-surface-variant">Tabel: <code class="font-mono">vehicles</code>
                        </p>
                    </div>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse text-sm">
                        <thead>
                            <tr
                                class="bg-light-surface-container-low border-b border-light-outline-variant text-xs font-semibold text-light-on-surface-variant uppercase">
                                <th class="p-4">Unit</th>
                                <th class="p-4">Spesifikasi</th>
                                <th class="p-4">Status</th>
                                <th class="p-4 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-light-outline-variant">
                            @foreach ($vehicles as $v)
                                <tr>
                                    <td class="p-4">
                                        <div class="flex items-center gap-3">
                                            <img src="{{ $v->image }}" alt="{{ $v->name }}"
                                                class="w-14 h-10 object-cover rounded border border-light-outline-variant shrink-0">
                                            <div>
                                                <div class="flex flex-wrap items-center gap-1.5">
                                                    <p class="font-semibold">{{ $v->name }}</p>
                                                    <span
                                                        class="px-2 py-0.5 rounded-full text-[10px] font-semibold {{ $v->is_active ? 'bg-success-container text-on-success-container' : 'bg-light-surface-container text-light-on-surface-variant' }}">
                                                        {{ $v->is_active ? 'Aktif' : 'Nonaktif' }}
                                                    </span>
                                                </div>
                                                <p class="text-xs text-light-on-surface-variant">{{ $v->category_label }} ·
                                                    {{ $v->year }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="p-4 text-xs text-light-on-surface-variant">{{ $v->seats }} Kursi ·
                                        {{ $v->transmission_short }} · {{ $v->fuel }}</td>
                                    <td class="p-4">
                                        <form action="{{ route('admin.armada.status', $v->id) }}" method="POST"
                                            class="inline-flex items-center gap-1.5">
                                            @csrf
                                            <select name="status" onchange="this.form.submit()"
                                                class="min-w-[135px] rounded border border-light-outline-variant text-xs py-1.5 pl-2.5 pr-8">
                                                @foreach (['Tersedia', 'Terbatas', 'Penuh', 'Maintenance'] as $st)
                                                    <option value="{{ $st }}"
                                                        {{ $v->status === $st ? 'selected' : '' }}>{{ $st }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </form>
                                    </td>
                                    <td class="p-4 text-right">
                                        <div class="inline-flex items-center gap-1 shrink-0">
                                            <button type="button" onclick="openEditArmadaModal(this)"
                                                data-action="{{ route('admin.armada.update', $v->id) }}"
                                                data-name="{{ $v->name }}" data-brand="{{ $v->brand }}"
                                                data-category="{{ $v->category }}" data-year="{{ $v->year }}"
                                                data-seats="{{ $v->seats }}"
                                                data-trans="{{ $v->transmission_short }}"
                                                data-fuel="{{ $v->fuel }}" data-engine="{{ $v->engine }}"
                                                data-luggage="{{ $v->luggage }}"
                                                data-features="{{ implode("\n", $v->features ?? []) }}"
                                                data-status="{{ $v->status }}" data-badge="{{ $v->badge }}"
                                                data-image="{{ $v->image }}" data-desc="{{ $v->description }}"
                                                data-self="{{ $v->self_drive ? '1' : '0' }}"
                                                data-active="{{ $v->is_active ? '1' : '0' }}"
                                                class="p-1 text-light-tertiary hover:bg-light-surface-container-low rounded cursor-pointer inline-flex items-center justify-center"
                                                title="Edit unit">
                                                <span class="material-symbols-outlined" style="font-size: 16px;">edit</span>
                                            </button>

                                            @if ($v->has_history)
                                                <button type="button" disabled
                                                    class="p-1 text-light-on-surface-variant/40 rounded cursor-not-allowed inline-flex items-center justify-center"
                                                    title="Tidak dapat dihapus karena sudah ada riwayat booking atau blokir tanggal. Nonaktifkan via Edit.">
                                                    <span class="material-symbols-outlined" style="font-size: 16px;">delete_forever</span>
                                                </button>
                                            @else
                                                <form action="{{ route('admin.armada.delete', $v->id) }}" method="POST"
                                                    class="m-0 inline-flex"
                                                    data-confirm="Hapus unit {{ $v->name }}?">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit"
                                                        class="p-1 text-light-error hover:bg-light-error-container/50 rounded cursor-pointer inline-flex items-center justify-center"
                                                        title="Hapus unit">
                                                        <span class="material-symbols-outlined" style="font-size: 16px;">delete</span>
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Tabel Galeri Foto (vehicle_images) -->
            <div class="bg-light-surface-container-lowest rounded-xl border border-light-outline-variant overflow-hidden">
                <div class="p-5 border-b border-light-outline-variant">
                    <h2 class="font-headline font-bold text-base">Galeri Foto Armada ({{ $images->count() }})</h2>
                    <p class="text-xs text-light-on-surface-variant">Tabel: <code class="font-mono">vehicle_images</code> — Upload beberapa foto per unit (Eksterior, Interior, Bagasi) untuk tampil di halaman Detail Mobil.</p>
                </div>

                <!-- Form Tambah Foto Galeri (2 Row) -->
                <form action="{{ route('admin.armada.image.store') }}" method="POST" enctype="multipart/form-data"
                    class="p-5 bg-light-surface-container-low/50 border-b border-light-outline-variant grid grid-cols-1 sm:grid-cols-12 gap-3 items-end">
                    @csrf
                    <label class="flex flex-col gap-1 sm:col-span-5">
                        <span class="text-xs font-semibold">Pilih Unit *</span>
                        <select name="vehicle_id" class="rounded border border-light-outline-variant text-xs px-2.5 py-2">
                            @foreach ($vehicles as $v)
                                <option value="{{ $v->id }}">{{ $v->name }}</option>
                            @endforeach
                        </select>
                    </label>
                    <label class="flex flex-col gap-1 sm:col-span-3">
                        <span class="text-xs font-semibold">Bagian *</span>
                        <select name="type" class="rounded border border-light-outline-variant text-xs px-2.5 py-2">
                            <option value="eksterior">Eksterior</option>
                            <option value="interior">Interior</option>
                            <option value="bagasi">Bagasi</option>
                        </select>
                    </label>
                    <label class="flex flex-col gap-1 sm:col-span-4">
                        <span class="text-xs font-semibold">Keterangan</span>
                        <input type="text" name="caption" placeholder="Mis: Kabin depan luas"
                            class="rounded border border-light-outline-variant text-xs px-2.5 py-2">
                    </label>

                    <label class="flex flex-col gap-1 sm:col-span-9">
                        <span class="text-xs font-semibold">File Foto (JPG/PNG/WebP, maks. 2 MB) *</span>
                        <input type="file" name="image_file" accept="image/*" required
                            class="rounded border border-light-outline-variant text-xs px-2.5 py-1.5 bg-white">
                    </label>
                    <button type="submit"
                        class="sm:col-span-3 py-2.5 rounded bg-light-primary text-light-on-primary text-xs font-semibold cursor-pointer">
                        + Upload Foto
                    </button>
                </form>

                <div class="p-5 grid grid-cols-2 sm:grid-cols-4 gap-4">
                    @foreach ($images as $img)
                        <div class="rounded-lg border border-light-outline-variant overflow-hidden bg-light-surface-container-low">
                            <div class="relative">
                                <img src="{{ $img->image_url }}" alt="{{ $img->caption }}"
                                    class="w-full h-24 object-cover">
                                <div class="absolute top-1.5 right-1.5 flex items-center gap-1">
                                    <button
                                        type="button"
                                        onclick="openEditGalleryModal(this)"
                                        data-action="{{ route('admin.armada.image.update', $img->id) }}"
                                        data-unit="{{ $img->vehicle->name ?? '-' }}"
                                        data-type="{{ $img->type }}"
                                        data-caption="{{ $img->caption }}"
                                        data-image="{{ $img->image_url }}"
                                        class="w-5 h-5 rounded bg-white/90 hover:bg-white text-light-tertiary shadow-sm inline-flex items-center justify-center cursor-pointer"
                                        title="Edit foto galeri"
                                    >
                                        <span class="material-symbols-outlined" style="font-size: 14px;">edit</span>
                                    </button>
                                    <form action="{{ route('admin.armada.image.delete', $img->id) }}" method="POST"
                                        class="m-0 inline-flex"
                                        data-confirm="Hapus foto {{ ucfirst($img->type) }} untuk {{ $img->vehicle->name ?? 'unit ini' }}?">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="w-5 h-5 rounded bg-white/90 hover:bg-white text-light-error shadow-sm inline-flex items-center justify-center cursor-pointer"
                                            title="Hapus foto galeri">
                                            <span class="material-symbols-outlined" style="font-size: 14px;">delete</span>
                                        </button>
                                    </form>
                                </div>
                            </div>
                            <div class="p-2.5">
                                <p class="text-xs font-semibold truncate">{{ $img->vehicle->name ?? '-' }}</p>
                                <p class="text-[11px] text-light-on-surface-variant">{{ ucfirst($img->type) }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Edit Unit Armada -->
    <div id="edit-armada-modal"
        class="hidden fixed inset-0 z-50 bg-light-inverse-surface/60 flex items-center justify-center p-4 sm:p-6"
        role="dialog" aria-modal="true">
        <div
            class="bg-light-surface-container-lowest rounded-xl border border-light-outline-variant shadow-xl max-w-3xl w-full p-6 sm:p-8 flex flex-col gap-5 max-h-[90vh] overflow-y-auto">
            <div class="flex items-center justify-between pb-3 border-b border-light-outline-variant">
                <h3 class="font-headline font-bold text-lg">Edit Unit Armada</h3>
                <button type="button" onclick="closeEditArmadaModal()"
                    class="w-8 h-8 rounded-full bg-light-surface-container-low flex items-center justify-center cursor-pointer">
                    <span class="material-symbols-outlined text-lg">close</span>
                </button>
            </div>

            <form id="edit-armada-form" method="POST" enctype="multipart/form-data" class="flex flex-col gap-4">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <label class="flex flex-col gap-1 sm:col-span-2">
                        <span class="text-xs font-semibold">Nama Unit *</span>
                        <input type="text" name="name" id="edit-arm-name" required
                            class="rounded border border-light-outline-variant text-sm px-3 py-2">
                    </label>
                    <label class="flex flex-col gap-1">
                        <span class="text-xs font-semibold">Merek *</span>
                        <input type="text" name="brand" id="edit-arm-brand" required
                            class="rounded border border-light-outline-variant text-sm px-3 py-2">
                    </label>
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                    <label class="flex flex-col gap-1">
                        <span class="text-xs font-semibold">Kategori *</span>
                        <select name="category" id="edit-arm-cat"
                            class="rounded border border-light-outline-variant text-sm px-3 py-2">
                            <option value="city_car">City Car</option>
                            <option value="mpv">MPV Keluarga</option>
                            <option value="suv">SUV</option>
                            <option value="premium">VIP Luxury</option>
                            <option value="van">Minibus / Hiace</option>
                        </select>
                    </label>
                    <label class="flex flex-col gap-1">
                        <span class="text-xs font-semibold">Tahun *</span>
                        <input type="number" name="year" id="edit-arm-year" required
                            class="rounded border border-light-outline-variant text-sm px-3 py-2">
                    </label>
                    <label class="flex flex-col gap-1">
                        <span class="text-xs font-semibold">Kursi *</span>
                        <input type="number" name="seats" id="edit-arm-seats" required
                            class="rounded border border-light-outline-variant text-sm px-3 py-2">
                    </label>
                    <label class="flex flex-col gap-1">
                        <span class="text-xs font-semibold">Transmisi *</span>
                        <select name="transmission_short" id="edit-arm-trans"
                            class="rounded border border-light-outline-variant text-sm px-3 py-2">
                            <option value="Matic">Matic</option>
                            <option value="Manual">Manual</option>
                        </select>
                    </label>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-12 gap-4">
                    <label class="flex flex-col gap-1 sm:col-span-4 min-w-0">
                        <span class="text-xs font-semibold">BBM *</span>
                        <select name="fuel" id="edit-arm-fuel"
                            class="w-full rounded border border-light-outline-variant text-sm px-3 py-2">
                            <option value="Bensin">Bensin</option>
                            <option value="Bensin Turbo">Bensin Turbo</option>
                            <option value="Bensin / Hybrid">Bensin / Hybrid</option>
                            <option value="Diesel">Diesel</option>
                            <option value="Hybrid">Hybrid</option>
                        </select>
                    </label>
                    <label class="flex flex-col gap-1 sm:col-span-5 min-w-0">
                        <span class="text-xs font-semibold">Status *</span>
                        <select name="status" id="edit-arm-status"
                            class="w-full rounded border border-light-outline-variant text-sm pl-3 pr-8 py-2">
                            <option value="Tersedia">Tersedia</option>
                            <option value="Terbatas">Terbatas</option>
                            <option value="Penuh">Penuh</option>
                            <option value="Maintenance">Maintenance</option>
                        </select>
                    </label>
                    <label class="flex flex-col gap-1 sm:col-span-3 min-w-0">
                        <span class="text-xs font-semibold">Badge</span>
                        <input type="text" name="badge" id="edit-arm-badge"
                            class="w-full rounded border border-light-outline-variant text-sm px-3 py-2">
                    </label>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <label class="flex flex-col gap-1">
                        <span class="text-xs font-semibold">Mesin (cc / tipe)</span>
                        <input type="text" name="engine" id="edit-arm-engine" placeholder="1.5L Dual VVT-i"
                            class="rounded border border-light-outline-variant text-sm px-3 py-2">
                    </label>
                    <label class="flex flex-col gap-1">
                        <span class="text-xs font-semibold">Kapasitas Bagasi</span>
                        <input type="text" name="luggage" id="edit-arm-luggage" placeholder="3-4 Koper"
                            class="rounded border border-light-outline-variant text-sm px-3 py-2">
                    </label>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <label class="flex flex-col gap-1">
                        <span class="text-xs font-semibold">Fitur Unit (1 baris per fitur)</span>
                        <textarea name="features_text" id="edit-arm-features" rows="4"
                            class="rounded border border-light-outline-variant text-sm px-3 py-2"></textarea>
                    </label>
                    <label class="flex flex-col gap-1">
                        <span class="text-xs font-semibold">Deskripsi</span>
                        <textarea name="description" id="edit-arm-desc" rows="4"
                            class="rounded border border-light-outline-variant text-sm px-3 py-2"></textarea>
                    </label>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-12 gap-4 items-center">
                    <div class="sm:col-span-3">
                        <img id="edit-arm-preview" src="" alt="Preview Foto"
                            class="w-full h-20 object-cover rounded border border-light-outline-variant bg-light-surface-container-low">
                    </div>
                    <label class="flex flex-col gap-1 sm:col-span-9">
                        <span class="text-xs font-semibold">Upload Foto Baru (Kosongkan jika tidak diganti)</span>
                        <input type="file" name="image_file" id="edit-arm-image-file" accept="image/*"
                            class="rounded border border-light-outline-variant text-xs px-3 py-2 bg-light-surface-container-low">
                    </label>
                </div>

                <div class="flex flex-wrap gap-6 pt-1">
                    <label class="inline-flex items-center gap-2 text-xs font-semibold">
                        <input type="checkbox" name="self_drive" id="edit-arm-self" value="1"
                            class="rounded border-light-outline-variant text-light-primary">
                        <span>Tersedia Lepas Kunci</span>
                    </label>
                    <label class="inline-flex items-center gap-2 text-xs font-semibold">
                        <input type="checkbox" name="is_active" id="edit-arm-active" value="1"
                            class="rounded border-light-outline-variant text-light-primary">
                        <span>Tampilkan di Website</span>
                    </label>
                </div>

                <div class="flex justify-end gap-3 pt-3 border-t border-light-outline-variant">
                    <button type="button" onclick="closeEditArmadaModal()"
                        class="px-5 py-2.5 rounded bg-light-surface-container-low border border-light-outline-variant text-xs font-semibold cursor-pointer">Batal</button>
                    <button type="submit"
                        class="px-6 py-2.5 rounded bg-light-primary text-light-on-primary text-xs font-semibold cursor-pointer">Simpan
                        Perubahan</button>
                </div>
            </form>
        </div>
    </div>
@endsection

    <!-- Modal Edit Galeri Foto -->
    <div id="edit-gallery-modal"
        class="hidden fixed inset-0 z-50 bg-light-inverse-surface/60 flex items-center justify-center p-4"
        role="dialog" aria-modal="true">
        <div class="bg-light-surface-container-lowest rounded-xl border border-light-outline-variant shadow-xl max-w-lg w-full p-6 sm:p-8 flex flex-col gap-4">
            <div class="flex items-center justify-between pb-3 border-b border-light-outline-variant">
                <div>
                    <h3 class="font-headline font-bold text-base">Edit Foto Galeri Armada</h3>
                    <p id="edit-gal-unit" class="text-xs text-light-on-surface-variant"></p>
                </div>
                <button type="button" onclick="closeEditGalleryModal()"
                    class="w-8 h-8 rounded-full bg-light-surface-container-low flex items-center justify-center cursor-pointer">
                    <span class="material-symbols-outlined text-lg">close</span>
                </button>
            </div>

            <form id="edit-gallery-form" method="POST" enctype="multipart/form-data" class="flex flex-col gap-4">
                @csrf
                @method('PUT')

                <div class="flex items-center gap-4">
                    <img id="edit-gal-preview" src="" alt="Preview" class="w-24 h-16 object-cover rounded border border-light-outline-variant bg-light-surface-container-low shrink-0">
                    <label class="flex flex-col gap-1 flex-1">
                        <span class="text-xs font-semibold">Ganti File Foto (Opsional)</span>
                        <input type="file" name="image_file" id="edit-gal-file" accept="image/*"
                            class="rounded border border-light-outline-variant text-xs px-3 py-2 bg-light-surface-container-low">
                    </label>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <label class="flex flex-col gap-1">
                        <span class="text-xs font-semibold">Bagian Foto *</span>
                        <select name="type" id="edit-gal-type" class="rounded border border-light-outline-variant text-sm px-3 py-2">
                            <option value="eksterior">Eksterior</option>
                            <option value="interior">Interior</option>
                            <option value="bagasi">Bagasi</option>
                        </select>
                    </label>
                    <label class="flex flex-col gap-1">
                        <span class="text-xs font-semibold">Keterangan</span>
                        <input type="text" name="caption" id="edit-gal-caption" class="rounded border border-light-outline-variant text-sm px-3 py-2">
                    </label>
                </div>

                <div class="flex justify-end gap-2 pt-2 border-t border-light-outline-variant">
                    <button type="button" onclick="closeEditGalleryModal()"
                        class="px-4 py-2 rounded bg-light-surface-container-low border border-light-outline-variant text-xs font-semibold cursor-pointer">Batal</button>
                    <button type="submit"
                        class="px-5 py-2 rounded bg-light-primary text-light-on-primary text-xs font-semibold cursor-pointer">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>

@push('scripts')
    <script>
        function openEditGalleryModal(btn) {
            document.getElementById('edit-gallery-form').action = btn.getAttribute('data-action');
            document.getElementById('edit-gal-unit').textContent = btn.getAttribute('data-unit');
            document.getElementById('edit-gal-type').value = btn.getAttribute('data-type');
            document.getElementById('edit-gal-caption').value = btn.getAttribute('data-caption') || '';
            document.getElementById('edit-gal-preview').src = btn.getAttribute('data-image') || '';
            document.getElementById('edit-gal-file').value = '';
            document.getElementById('edit-gallery-modal').classList.remove('hidden');
        }

        function closeEditGalleryModal() {
            document.getElementById('edit-gallery-modal').classList.add('hidden');
        }
        function openEditArmadaModal(btn) {
            document.getElementById('edit-armada-form').action = btn.getAttribute('data-action');
            document.getElementById('edit-arm-name').value = btn.getAttribute('data-name');
            document.getElementById('edit-arm-brand').value = btn.getAttribute('data-brand');
            document.getElementById('edit-arm-cat').value = btn.getAttribute('data-category');
            document.getElementById('edit-arm-year').value = btn.getAttribute('data-year');
            document.getElementById('edit-arm-seats').value = btn.getAttribute('data-seats');
            document.getElementById('edit-arm-trans').value = btn.getAttribute('data-trans');
            document.getElementById('edit-arm-fuel').value = btn.getAttribute('data-fuel');
            document.getElementById('edit-arm-engine').value = btn.getAttribute('data-engine') || '';
            document.getElementById('edit-arm-luggage').value = btn.getAttribute('data-luggage') || '';
            document.getElementById('edit-arm-features').value = btn.getAttribute('data-features') || '';
            document.getElementById('edit-arm-status').value = btn.getAttribute('data-status');
            document.getElementById('edit-arm-badge').value = btn.getAttribute('data-badge') || '';
            document.getElementById('edit-arm-preview').src = btn.getAttribute('data-image') || '';
            document.getElementById('edit-arm-image-file').value = '';
            document.getElementById('edit-arm-desc').value = btn.getAttribute('data-desc') || '';
            document.getElementById('edit-arm-self').checked = btn.getAttribute('data-self') === '1';
            document.getElementById('edit-arm-active').checked = btn.getAttribute('data-active') === '1';
            document.getElementById('edit-armada-modal').classList.remove('hidden');
        }

        function closeEditArmadaModal() {
            document.getElementById('edit-armada-modal').classList.add('hidden');
        }
    </script>
@endpush
