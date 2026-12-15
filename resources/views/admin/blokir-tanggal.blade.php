@extends('layouts.admin')

@section('title', 'Blokir Tanggal Armada — Admin Bintang Rental')
@section('page_title', 'Blokir Tanggal & Jadwal Servis')
@section('page_subtitle', 'Kelola tabel blocked_dates pada database MySQL')

@section('content')
  <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
    <form action="{{ route('admin.blokir.store') }}" method="POST" class="lg:col-span-5 bg-light-surface-container-lowest rounded-xl border border-light-outline-variant p-6 flex flex-col gap-4">
      @csrf
      <h2 class="font-headline font-bold text-base">Tambah Blokir Tanggal</h2>

      <label class="flex flex-col gap-1.5">
        <span class="text-xs font-semibold">Pilih Unit Armada *</span>
        <select name="vehicle_id" class="w-full rounded border border-light-outline-variant text-sm px-3 py-2">
          @foreach($vehicles as $v)
            <option value="{{ $v->id }}">{{ $v->name }}</option>
          @endforeach
        </select>
      </label>

      <div class="grid grid-cols-2 gap-3">
        <label class="flex flex-col gap-1.5">
          <span class="text-xs font-semibold">Tanggal Mulai *</span>
          <input type="date" name="start_date" required value="2026-12-24" class="w-full rounded border border-light-outline-variant text-sm px-3 py-2">
        </label>
        <label class="flex flex-col gap-1.5">
          <span class="text-xs font-semibold">Tanggal Selesai *</span>
          <input type="date" name="end_date" required value="2026-12-26" class="w-full rounded border border-light-outline-variant text-sm px-3 py-2">
        </label>
      </div>

      <label class="flex flex-col gap-1.5">
        <span class="text-xs font-semibold">Alasan / Keterangan *</span>
        <input type="text" name="reason" required placeholder="Contoh: Servis rutin / Kontrak Natal" class="w-full rounded border border-light-outline-variant text-sm px-3 py-2">
      </label>

      <button type="submit" class="w-full py-2.5 rounded bg-light-primary text-light-on-primary text-sm font-semibold cursor-pointer">
        + Simpan Blokir Tanggal
      </button>
    </form>

    <div class="lg:col-span-7 bg-light-surface-container-lowest rounded-xl border border-light-outline-variant overflow-hidden">
      <div class="p-5 border-b border-light-outline-variant">
        <h2 class="font-headline font-bold text-base">Daftar Jadwal Terblokir ({{ $blockedDates->count() }})</h2>
        <p class="text-xs text-light-on-surface-variant">Tabel: <code class="font-mono">blocked_dates</code></p>
      </div>
      <div class="divide-y divide-light-outline-variant">
        @forelse($blockedDates as $bd)
          <div class="p-5 flex items-center justify-between gap-4">
            <div class="min-w-0">
              <p class="font-semibold text-sm">{{ $bd->vehicle->name ?? '-' }}</p>
              <p class="text-xs text-light-on-surface-variant mt-0.5">{{ $bd->reason }}</p>
            </div>
            <div class="flex items-center gap-2 shrink-0">
              <span class="font-mono text-xs px-3 py-1 rounded-full bg-warning-container text-on-warning-container font-semibold">
                {{ $bd->start_date->format('Y-m-d') }} s/d {{ $bd->end_date->format('Y-m-d') }}
              </span>
              <div class="flex items-center gap-1 shrink-0">
                <button
                  type="button"
                  onclick="openEditBlokirModal(this)"
                  data-action="{{ route('admin.blokir.update', $bd->id) }}"
                  data-vehicle-id="{{ $bd->vehicle_id }}"
                  data-start="{{ $bd->start_date->format('Y-m-d') }}"
                  data-end="{{ $bd->end_date->format('Y-m-d') }}"
                  data-reason="{{ $bd->reason }}"
                  class="p-1.5 text-light-tertiary hover:bg-light-surface-container-low rounded cursor-pointer"
                  title="Edit blokir tanggal"
                >
                  <span class="material-symbols-outlined text-base">edit</span>
                </button>
                <form action="{{ route('admin.blokir.delete', $bd->id) }}" method="POST" data-confirm="Hapus jadwal blokir tanggal ini?">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="p-1.5 text-light-error hover:bg-light-error-container/50 rounded cursor-pointer" title="Hapus blokir tanggal">
                    <span class="material-symbols-outlined text-base">delete</span>
                  </button>
                </form>
              </div>
            </div>
          </div>
        @empty
          <div class="p-6 text-center text-sm text-light-on-surface-variant">Belum ada tanggal yang diblokir.</div>
        @endforelse
      </div>
    </div>
  </div>

  <!-- Modal Edit Blokir Tanggal -->
  <div id="edit-blokir-modal" class="hidden fixed inset-0 z-50 bg-light-inverse-surface/60 flex items-center justify-center p-4" role="dialog" aria-modal="true">
    <div class="bg-light-surface-container-lowest rounded-xl border border-light-outline-variant shadow-xl max-w-lg w-full p-6 sm:p-8 flex flex-col gap-4">
      <div class="flex items-center justify-between pb-3 border-b border-light-outline-variant">
        <h3 class="font-headline font-bold text-base">Edit Blokir Tanggal</h3>
        <button type="button" onclick="closeEditBlokirModal()" class="w-8 h-8 rounded-full bg-light-surface-container-low flex items-center justify-center cursor-pointer">
          <span class="material-symbols-outlined text-lg">close</span>
        </button>
      </div>

      <form id="edit-blokir-form" method="POST" class="flex flex-col gap-4">
        @csrf
        @method('PUT')

        <label class="flex flex-col gap-1.5">
          <span class="text-xs font-semibold">Pilih Unit Armada *</span>
          <select name="vehicle_id" id="edit-blk-vehicle" class="w-full rounded border border-light-outline-variant text-sm px-3 py-2">
            @foreach($vehicles as $v)
              <option value="{{ $v->id }}">{{ $v->name }}</option>
            @endforeach
          </select>
        </label>

        <div class="grid grid-cols-2 gap-3">
          <label class="flex flex-col gap-1.5">
            <span class="text-xs font-semibold">Tanggal Mulai *</span>
            <input type="date" name="start_date" id="edit-blk-start" required class="w-full rounded border border-light-outline-variant text-sm px-3 py-2">
          </label>
          <label class="flex flex-col gap-1.5">
            <span class="text-xs font-semibold">Tanggal Selesai *</span>
            <input type="date" name="end_date" id="edit-blk-end" required class="w-full rounded border border-light-outline-variant text-sm px-3 py-2">
          </label>
        </div>

        <label class="flex flex-col gap-1.5">
          <span class="text-xs font-semibold">Alasan / Keterangan *</span>
          <input type="text" name="reason" id="edit-blk-reason" required class="w-full rounded border border-light-outline-variant text-sm px-3 py-2">
        </label>

        <div class="flex justify-end gap-2 pt-2 border-t border-light-outline-variant">
          <button type="button" onclick="closeEditBlokirModal()" class="px-4 py-2 rounded bg-light-surface-container-low border border-light-outline-variant text-xs font-semibold cursor-pointer">Batal</button>
          <button type="submit" class="px-5 py-2 rounded bg-light-primary text-light-on-primary text-xs font-semibold cursor-pointer">Simpan Perubahan</button>
        </div>
      </form>
    </div>
  </div>
@endsection

@push('scripts')
<script>
  function openEditBlokirModal(btn) {
    document.getElementById('edit-blokir-form').action = btn.getAttribute('data-action');
    document.getElementById('edit-blk-vehicle').value = btn.getAttribute('data-vehicle-id');
    document.getElementById('edit-blk-start').value = btn.getAttribute('data-start');
    document.getElementById('edit-blk-end').value = btn.getAttribute('data-end');
    document.getElementById('edit-blk-reason').value = btn.getAttribute('data-reason');
    document.getElementById('edit-blokir-modal').classList.remove('hidden');
  }

  function closeEditBlokirModal() {
    document.getElementById('edit-blokir-modal').classList.add('hidden');
  }
</script>
@endpush
