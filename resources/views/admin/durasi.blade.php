@extends('layouts.admin')

@section('title', 'Master Durasi Sewa — Admin Bintang Rental')
@section('page_title', 'Master Durasi / Paket Waktu Sewa')
@section('page_subtitle', 'Kelola tabel rental_durations untuk pilihan waktu pada Beranda & Form Booking')

@section('content')
  <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
    <!-- Form Tambah Durasi -->
    <form action="{{ route('admin.durasi.store') }}" method="POST" class="lg:col-span-4 bg-light-surface-container-lowest rounded-xl border border-light-outline-variant p-6 flex flex-col gap-4">
      @csrf
      <h2 class="font-headline font-bold text-base">Tambah Durasi Sewa Baru</h2>

      <label class="flex flex-col gap-1">
        <span class="text-xs font-semibold">Label Durasi (Tampil di Website) *</span>
        <input type="text" name="label" required placeholder="Contoh: 4 Hari / 6 Jam" class="rounded border border-light-outline-variant text-sm px-3 py-2">
      </label>

      <label class="flex flex-col gap-1">
        <span class="text-xs font-semibold">Basis Tarif Paket *</span>
        <select name="package_code" class="rounded border border-light-outline-variant text-sm px-3 py-2">
          <option value="12h">Tarif 12 Jam</option>
          <option value="24h" selected>Tarif 24 Jam (Harian)</option>
          <option value="weekly">Tarif Mingguan (7 Hari)</option>
          <option value="monthly">Tarif Bulanan (30 Hari)</option>
        </select>
      </label>

      <label class="flex flex-col gap-1">
        <span class="text-xs font-semibold">Pengali (Multiplier) *</span>
        <input type="number" name="multiplier" value="1" min="1" max="365" required class="rounded border border-light-outline-variant text-sm px-3 py-2">
        <span class="text-[11px] text-light-on-surface-variant">Contoh: Untuk "4 Hari", pilih Basis Tarif 24 Jam &amp; Pengali 4.</span>
      </label>

      <button type="submit" class="w-full py-2.5 rounded bg-light-primary text-light-on-primary text-sm font-semibold cursor-pointer">+ Simpan Durasi</button>
    </form>

    <!-- Tabel Daftar Durasi -->
    <div class="lg:col-span-8 bg-light-surface-container-lowest rounded-xl border border-light-outline-variant overflow-hidden">
      <div class="p-5 border-b border-light-outline-variant flex items-center justify-between">
        <div>
          <h2 class="font-headline font-bold text-base">Daftar Durasi Sewa ({{ $durations->count() }})</h2>
          <p class="text-xs text-light-on-surface-variant">Tabel: <code class="font-mono">rental_durations</code></p>
        </div>
      </div>

      <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse text-sm">
          <thead>
            <tr class="bg-light-surface-container-low border-b border-light-outline-variant text-xs font-semibold text-light-on-surface-variant uppercase">
              <th class="p-4">Label Durasi</th>
              <th class="p-4">Basis Tarif</th>
              <th class="p-4">Pengali</th>
              <th class="p-4">Status</th>
              <th class="p-4 text-right">Aksi</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-light-outline-variant">
            @foreach($durations as $d)
              <tr>
                <td class="p-4 font-semibold">{{ $d->label }}</td>
                <td class="p-4 font-mono text-xs">{{ $d->package_code }}</td>
                <td class="p-4 font-mono text-xs">{{ $d->multiplier }}x</td>
                <td class="p-4">
                  <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $d->is_active ? 'bg-success-container text-on-success-container' : 'bg-light-surface-container text-light-on-surface-variant' }}">
                    {{ $d->is_active ? 'Aktif' : 'Nonaktif' }}
                  </span>
                </td>
                <td class="p-4 text-right">
                  <div class="inline-flex items-center gap-1">
                    <button
                      type="button"
                      onclick="openEditDurationModal(this)"
                      data-action="{{ route('admin.durasi.update', $d->id) }}"
                      data-label="{{ $d->label }}"
                      data-pkg="{{ $d->package_code }}"
                      data-mult="{{ $d->multiplier }}"
                      data-active="{{ $d->is_active ? '1' : '0' }}"
                      class="p-1.5 text-light-tertiary hover:bg-light-surface-container-low rounded cursor-pointer"
                      title="Edit durasi"
                    >
                      <span class="material-symbols-outlined text-base">edit</span>
                    </button>
                    <form action="{{ route('admin.durasi.delete', $d->id) }}" method="POST" data-confirm="Hapus durasi ini?">
                      @csrf
                      @method('DELETE')
                      <button type="submit" class="p-1.5 text-light-error hover:bg-light-error-container/50 rounded cursor-pointer" title="Hapus durasi">
                        <span class="material-symbols-outlined text-base">delete</span>
                      </button>
                    </form>
                  </div>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <!-- Modal Edit Durasi -->
  <div id="edit-duration-modal" class="hidden fixed inset-0 z-50 bg-light-inverse-surface/60 flex items-center justify-center p-4" role="dialog" aria-modal="true">
    <div class="bg-light-surface-container-lowest rounded-xl border border-light-outline-variant shadow-xl max-w-lg w-full p-6 sm:p-8 flex flex-col gap-4">
      <div class="flex items-center justify-between pb-3 border-b border-light-outline-variant">
        <h3 class="font-headline font-bold text-base">Edit Durasi Sewa</h3>
        <button type="button" onclick="closeEditDurationModal()" class="w-8 h-8 rounded-full bg-light-surface-container-low flex items-center justify-center cursor-pointer">
          <span class="material-symbols-outlined text-lg">close</span>
        </button>
      </div>

      <form id="edit-duration-form" method="POST" class="flex flex-col gap-4">
        @csrf
        @method('PUT')

        <label class="flex flex-col gap-1">
          <span class="text-xs font-semibold">Label Durasi *</span>
          <input type="text" name="label" id="edit-dur-label" required class="rounded border border-light-outline-variant text-sm px-3 py-2">
        </label>

        <div class="grid grid-cols-2 gap-3">
          <label class="flex flex-col gap-1">
            <span class="text-xs font-semibold">Basis Tarif *</span>
            <select name="package_code" id="edit-dur-pkg" class="rounded border border-light-outline-variant text-sm px-3 py-2">
              <option value="12h">12 Jam</option>
              <option value="24h">24 Jam</option>
              <option value="weekly">Mingguan</option>
              <option value="monthly">Bulanan</option>
            </select>
          </label>
          <label class="flex flex-col gap-1">
            <span class="text-xs font-semibold">Pengali *</span>
            <input type="number" name="multiplier" id="edit-dur-mult" min="1" max="365" required class="rounded border border-light-outline-variant text-sm px-3 py-2">
          </label>
        </div>

        <label class="inline-flex items-center gap-2 text-xs font-semibold">
          <input type="checkbox" name="is_active" id="edit-dur-active" value="1" class="rounded border-light-outline-variant text-light-primary">
          <span>Tampilkan durasi ini di website</span>
        </label>

        <div class="flex justify-end gap-2 pt-2 border-t border-light-outline-variant">
          <button type="button" onclick="closeEditDurationModal()" class="px-4 py-2 rounded bg-light-surface-container-low border border-light-outline-variant text-xs font-semibold cursor-pointer">Batal</button>
          <button type="submit" class="px-5 py-2 rounded bg-light-primary text-light-on-primary text-xs font-semibold cursor-pointer">Simpan Perubahan</button>
        </div>
      </form>
    </div>
  </div>
@endsection

@push('scripts')
<script>
  function openEditDurationModal(btn) {
    document.getElementById('edit-duration-form').action = btn.getAttribute('data-action');
    document.getElementById('edit-dur-label').value = btn.getAttribute('data-label');
    document.getElementById('edit-dur-pkg').value = btn.getAttribute('data-pkg');
    document.getElementById('edit-dur-mult').value = btn.getAttribute('data-mult');
    document.getElementById('edit-dur-active').checked = btn.getAttribute('data-active') === '1';
    document.getElementById('edit-duration-modal').classList.remove('hidden');
  }

  function closeEditDurationModal() {
    document.getElementById('edit-duration-modal').classList.add('hidden');
  }
</script>
@endpush
