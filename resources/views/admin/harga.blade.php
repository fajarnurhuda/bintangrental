@extends('layouts.admin')

@section('title', 'Master Daftar Harga — Admin Bintang Rental')
@section('page_title', 'Master Daftar Harga Paket')
@section('page_subtitle', 'Kelola tabel vehicle_pricings (tarif, poin Sudah Termasuk, dan Belum Termasuk)')

@section('content')
  <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
    <!-- Form Tambah / Update Paket Harga -->
    <form action="{{ route('admin.harga.store') }}" method="POST" class="lg:col-span-4 bg-light-surface-container-lowest rounded-xl border border-light-outline-variant p-6 flex flex-col gap-4">
      @csrf
      <h2 class="font-headline font-bold text-base">Tambah / Atur Paket Harga</h2>

      <label class="flex flex-col gap-1">
        <span class="text-xs font-semibold">Unit Armada *</span>
        <select name="vehicle_id" class="rounded border border-light-outline-variant text-sm px-3 py-2">
          @foreach($vehicles as $v)
            <option value="{{ $v->id }}">{{ $v->name }}</option>
          @endforeach
        </select>
      </label>

      <div class="grid grid-cols-2 gap-3">
        <label class="flex flex-col gap-1">
          <span class="text-xs font-semibold">Skema Sewa *</span>
          <select name="service_type" class="rounded border border-light-outline-variant text-sm px-3 py-2">
            <option value="self_drive">Lepas Kunci</option>
            <option value="with_driver">Dengan Sopir</option>
          </select>
        </label>
        <label class="flex flex-col gap-1">
          <span class="text-xs font-semibold">Paket Waktu *</span>
          <select name="package_code" class="rounded border border-light-outline-variant text-sm px-3 py-2">
            <option value="12h">12 Jam</option>
            <option value="24h" selected>24 Jam</option>
            <option value="weekly">Mingguan (7 Hari)</option>
            <option value="monthly">Bulanan (30 Hari)</option>
          </select>
        </label>
      </div>

      <label class="flex flex-col gap-1">
        <span class="text-xs font-semibold">Tarif (Rp) *</span>
        <input type="number" name="price" value="350000" min="0" step="1" required class="rounded border border-light-outline-variant font-mono text-sm px-3 py-2">
      </label>

      <label class="flex flex-col gap-1">
        <span class="text-xs font-semibold">Sudah Termasuk (1 baris per poin)</span>
        <textarea name="included_text" rows="2" placeholder="Unit bersih &amp; terawat&#10;Gratis antar-jemput Bandara/Pelabuhan" class="rounded border border-light-outline-variant text-sm px-3 py-2"></textarea>
      </label>

      <label class="flex flex-col gap-1">
        <span class="text-xs font-semibold">Belum Termasuk (1 baris per poin)</span>
        <textarea name="excluded_text" rows="2" placeholder="BBM&#10;Parkir &amp; overtime" class="rounded border border-light-outline-variant text-sm px-3 py-2"></textarea>
      </label>

      <button type="submit" class="w-full py-2.5 rounded bg-light-primary text-light-on-primary text-sm font-semibold cursor-pointer">+ Simpan Paket Harga</button>
    </form>

    <!-- Tabel Daftar Harga -->
    <div class="lg:col-span-8 bg-light-surface-container-lowest rounded-xl border border-light-outline-variant overflow-hidden">
      <div class="p-5 border-b border-light-outline-variant flex items-center justify-between">
        <div>
          <h2 class="font-headline font-bold text-base">Daftar Harga Paket ({{ $pricings->count() }} Baris)</h2>
          <p class="text-xs text-light-on-surface-variant">Tabel: <code class="font-mono">vehicle_pricings</code> — tampil otomatis di Detail Mobil &amp; Daftar Harga.</p>
        </div>
      </div>

      <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse text-sm">
          <thead>
            <tr class="bg-light-surface-container-low border-b border-light-outline-variant text-xs font-semibold text-light-on-surface-variant uppercase">
              <th class="p-4">Unit &amp; Paket</th>
              <th class="p-4">Tarif (Rp)</th>
              <th class="p-4 text-right">Aksi</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-light-outline-variant">
            @foreach($pricings as $p)
              <tr>
                <td class="p-4">
                  <p class="font-semibold">{{ $p->vehicle->name ?? '-' }}</p>
                  <div class="flex flex-wrap items-center gap-2 mt-1">
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold {{ $p->service_type === 'self_drive' ? 'bg-success-container text-on-success-container' : 'bg-light-surface-container-low text-light-primary' }}">
                      {{ $p->service_type === 'self_drive' ? 'Lepas Kunci' : 'Dengan Sopir' }}
                    </span>
                    <span class="text-xs text-light-on-surface-variant">{{ $p->package_label }}</span>
                  </div>
                </td>
                <td class="p-4 font-mono font-semibold text-light-primary tabular-nums">
                  Rp {{ number_format($p->price, 0, ',', '.') }}
                </td>
                <td class="p-4 text-right">
                  <div class="inline-flex items-center gap-1 shrink-0">
                    <button
                      type="button"
                      onclick="openEditPricingModal(this)"
                      data-action="{{ route('admin.harga.update', $p->id) }}"
                      data-title="{{ ($p->vehicle->name ?? '-') . ' — ' . $p->package_label }}"
                      data-vehicle-id="{{ $p->vehicle_id }}"
                      data-service-type="{{ $p->service_type }}"
                      data-package-code="{{ $p->package_code }}"
                      data-price="{{ $p->price }}"
                      data-included="{{ implode("\n", $p->included ?? []) }}"
                      data-excluded="{{ implode("\n", $p->excluded ?? []) }}"
                      class="p-1.5 text-light-tertiary hover:bg-light-surface-container-low rounded cursor-pointer"
                      title="Edit harga &amp; rincian paket"
                    >
                      <span class="material-symbols-outlined text-base">edit</span>
                    </button>
                    @if($p->has_history)
                      <button type="button" disabled
                        class="p-1.5 text-light-on-surface-variant/40 rounded cursor-not-allowed"
                        title="Tidak dapat dihapus karena sudah pernah digunakan di riwayat booking.">
                        <span class="material-symbols-outlined text-base">delete_forever</span>
                      </button>
                    @else
                      <form action="{{ route('admin.harga.delete', $p->id) }}" method="POST"
                        data-confirm="Hapus paket harga {{ $p->package_label }} untuk {{ $p->vehicle->name ?? 'unit ini' }}?">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                          class="p-1.5 text-light-error hover:bg-light-error-container/50 rounded cursor-pointer"
                          title="Hapus paket harga">
                          <span class="material-symbols-outlined text-base">delete</span>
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
  </div>

  <!-- Modal Edit Paket Harga -->
  <div id="edit-pricing-modal" class="hidden fixed inset-0 z-50 bg-light-inverse-surface/60 flex items-center justify-center p-4 sm:p-6" role="dialog" aria-modal="true">
    <div class="bg-light-surface-container-lowest rounded-xl border border-light-outline-variant shadow-xl max-w-2xl w-full p-6 sm:p-8 flex flex-col gap-4 max-h-[90vh] overflow-y-auto">
      <div class="flex items-center justify-between pb-3 border-b border-light-outline-variant">
        <div>
          <h3 class="font-headline font-bold text-base">Edit Paket Harga</h3>
          <p id="edit-prc-subtitle" class="text-xs text-light-on-surface-variant"></p>
        </div>
        <button type="button" onclick="closeEditPricingModal()" class="w-8 h-8 rounded-full bg-light-surface-container-low flex items-center justify-center cursor-pointer">
          <span class="material-symbols-outlined text-lg">close</span>
        </button>
      </div>

      <form id="edit-pricing-form" method="POST" class="flex flex-col gap-4">
        @csrf
        <label class="flex flex-col gap-1">
          <span class="text-xs font-semibold">Unit Armada *</span>
          <select name="vehicle_id" id="edit-prc-vehicle" class="rounded border border-light-outline-variant text-sm px-3 py-2">
            @foreach($vehicles as $v)
              <option value="{{ $v->id }}">{{ $v->name }}</option>
            @endforeach
          </select>
        </label>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
          <label class="flex flex-col gap-1">
            <span class="text-xs font-semibold">Skema Sewa *</span>
            <select name="service_type" id="edit-prc-service" class="rounded border border-light-outline-variant text-sm px-3 py-2">
              <option value="self_drive">Lepas Kunci</option>
              <option value="with_driver">Dengan Sopir</option>
            </select>
          </label>
          <label class="flex flex-col gap-1">
            <span class="text-xs font-semibold">Paket Waktu *</span>
            <select name="package_code" id="edit-prc-package" class="rounded border border-light-outline-variant text-sm px-3 py-2">
              <option value="12h">12 Jam</option>
              <option value="24h">24 Jam</option>
              <option value="weekly">Mingguan (7 Hari)</option>
              <option value="monthly">Bulanan (30 Hari)</option>
            </select>
          </label>
          <label class="flex flex-col gap-1">
            <span class="text-xs font-semibold">Tarif (Rp) *</span>
            <input type="number" name="price" id="edit-prc-price" min="0" step="1" required class="rounded border border-light-outline-variant font-mono text-sm px-3 py-2">
          </label>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <label class="flex flex-col gap-1">
            <span class="text-xs font-semibold">Sudah Termasuk (1 baris per poin)</span>
            <textarea name="included_text" id="edit-prc-included" rows="3" class="rounded border border-light-outline-variant text-sm px-3 py-2"></textarea>
          </label>

          <label class="flex flex-col gap-1">
            <span class="text-xs font-semibold">Belum Termasuk (1 baris per poin)</span>
            <textarea name="excluded_text" id="edit-prc-excluded" rows="3" class="rounded border border-light-outline-variant text-sm px-3 py-2"></textarea>
          </label>
        </div>

        <div class="flex justify-end gap-2 pt-2 border-t border-light-outline-variant">
          <button type="button" onclick="closeEditPricingModal()" class="px-4 py-2 rounded bg-light-surface-container-low border border-light-outline-variant text-xs font-semibold cursor-pointer">Batal</button>
          <button type="submit" class="px-5 py-2 rounded bg-light-primary text-light-on-primary text-xs font-semibold cursor-pointer">Simpan Perubahan</button>
        </div>
      </form>
    </div>
  </div>
@endsection

@push('scripts')
<script>
  function openEditPricingModal(btn) {
    document.getElementById('edit-pricing-form').action = btn.getAttribute('data-action');
    document.getElementById('edit-prc-subtitle').textContent = btn.getAttribute('data-title');
    document.getElementById('edit-prc-vehicle').value = btn.getAttribute('data-vehicle-id');
    document.getElementById('edit-prc-service').value = btn.getAttribute('data-service-type');
    document.getElementById('edit-prc-package').value = btn.getAttribute('data-package-code');
    document.getElementById('edit-prc-price').value = btn.getAttribute('data-price');
    document.getElementById('edit-prc-included').value = btn.getAttribute('data-included');
    document.getElementById('edit-prc-excluded').value = btn.getAttribute('data-excluded');
    document.getElementById('edit-pricing-modal').classList.remove('hidden');
  }

  function closeEditPricingModal() {
    document.getElementById('edit-pricing-modal').classList.add('hidden');
  }
</script>
@endpush
