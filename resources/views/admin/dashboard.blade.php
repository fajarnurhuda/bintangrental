@extends('layouts.admin')

@section('title', 'Dashboard & Kelola Booking — Admin Bintang Rental')
@section('page_title', 'Dashboard & Kelola Booking')
@section('page_subtitle', 'Pantau pesanan pelanggan, status armada, dan jadwal blokir unit dari database MySQL')

@section('content')
  <!-- KPI Metrics (Sesuai desain panel_admin_kelola_armada_booking) -->
  <section class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
    <div class="bg-light-surface-container-lowest rounded-xl p-5 border border-light-outline-variant flex flex-col gap-2">
      <div class="flex items-center justify-between gap-2">
        <span class="text-xs font-semibold text-light-on-surface-variant">Booking Baru</span>
        <span class="px-2 py-0.5 rounded-full bg-warning-container text-on-warning-container text-[11px] font-semibold">Perlu Respon</span>
      </div>
      <p class="font-headline font-bold text-3xl text-light-on-surface tabular-nums">{{ $kpi['baru'] }}</p>
    </div>

    <div class="bg-light-surface-container-lowest rounded-xl p-5 border border-light-outline-variant flex flex-col gap-2">
      <div class="flex items-center justify-between gap-2">
        <span class="text-xs font-semibold text-light-on-surface-variant">Sedang Berjalan / Confirmed</span>
        <span class="px-2 py-0.5 rounded-full bg-success-container text-on-success-container text-[11px] font-semibold">Aktif</span>
      </div>
      <p class="font-headline font-bold text-3xl text-success tabular-nums">{{ $kpi['berjalan'] }}</p>
    </div>

    <div class="bg-light-surface-container-lowest rounded-xl p-5 border border-light-outline-variant flex flex-col gap-2">
      <div class="flex items-center justify-between gap-2">
        <span class="text-xs font-semibold text-light-on-surface-variant">Total Armada Aktif</span>
        <span class="material-symbols-outlined text-lg text-light-primary">directions_car</span>
      </div>
      <p class="font-headline font-bold text-3xl text-light-primary tabular-nums">{{ $kpi['armada_aktif'] }}</p>
    </div>

    <div class="bg-light-surface-container-lowest rounded-xl p-5 border border-light-outline-variant flex flex-col gap-2">
      <div class="flex items-center justify-between gap-2">
        <span class="text-xs font-semibold text-light-on-surface-variant">Jadwal Terblokir</span>
        <span class="material-symbols-outlined text-lg text-warning">event_busy</span>
      </div>
      <p class="font-headline font-bold text-3xl text-light-on-surface tabular-nums">{{ $kpi['blokir'] }}</p>
    </div>
  </section>

  <!-- Filter & Bookings Table -->
  <div class="bg-light-surface-container-lowest rounded-xl border border-light-outline-variant overflow-hidden">
    <div class="p-5 border-b border-light-outline-variant flex flex-col sm:flex-row sm:items-center justify-between gap-4">
      <div>
        <h2 class="font-headline font-bold text-base text-light-on-surface">Daftar Booking Masuk ({{ $bookings->count() }})</h2>
        <p class="text-xs text-light-on-surface-variant">Tabel: <code class="font-mono">bookings</code></p>
      </div>
      <div class="flex flex-wrap items-center gap-2">
        @foreach(['all' => 'Semua', 'Baru' => 'Baru', 'Dikonfirmasi' => 'Dikonfirmasi', 'Berjalan' => 'Berjalan', 'Selesai' => 'Selesai', 'Batal' => 'Batal'] as $key => $label)
          <a href="{{ route('admin.dashboard', ['status' => $key]) }}" class="px-3 py-1.5 rounded-full text-xs font-semibold {{ $statusFilter === $key ? 'bg-light-primary text-light-on-primary' : 'bg-light-surface-container-low text-light-on-surface-variant hover:text-light-on-surface' }}">
            {{ $label }}
          </a>
        @endforeach
      </div>
    </div>

    <div class="overflow-x-auto">
      <table class="w-full text-left border-collapse text-sm">
        <thead>
          <tr class="bg-light-surface-container-low border-b border-light-outline-variant text-xs font-semibold text-light-on-surface-variant uppercase">
            <th class="p-4">Kode</th>
            <th class="p-4">Pelanggan</th>
            <th class="p-4">Unit &amp; Layanan</th>
            <th class="p-4">Jadwal &amp; Jemput</th>
            <th class="p-4">Estimasi</th>
            <th class="p-4">Status</th>
            <th class="p-4 text-right">Aksi</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-light-outline-variant">
          @forelse($bookings as $b)
            <tr class="hover:bg-light-surface-container-low/40">
              <td class="p-4 font-mono font-semibold text-xs">{{ $b->booking_code }}</td>
              <td class="p-4">
                <p class="font-semibold">{{ $b->customer_name }}</p>
                <p class="text-xs text-light-on-surface-variant">{{ $b->customer_phone }}</p>
              </td>
              <td class="p-4">
                <p class="font-semibold">{{ $b->unit_name }}</p>
                <p class="text-xs text-light-on-surface-variant">{{ $b->service_type }} · {{ $b->duration_label }}</p>
              </td>
              <td class="p-4">
                <p class="font-mono text-xs">{{ $b->start_at?->format('Y-m-d H:i') }}</p>
                <p class="text-xs text-light-on-surface-variant">{{ $b->pickup_location }}</p>
              </td>
              <td class="p-4 font-mono font-semibold text-light-primary tabular-nums">Rp {{ number_format($b->estimated_total, 0, ',', '.') }}</td>
              <td class="p-4">
                <span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $b->status === 'Baru' ? 'bg-warning-container text-on-warning-container' : ($b->status === 'Selesai' || $b->status === 'Dikonfirmasi' ? 'bg-success-container text-on-success-container' : 'bg-light-surface-container text-light-on-surface') }}">
                  {{ $b->status }}
                </span>
              </td>
              <td class="p-4 text-right">
                <div class="inline-flex items-center gap-1.5">
                  <a
                    href="{{ \App\Support\FrontendData::waUrl("Halo {$b->customer_name}, kami dari Bintang Rental Mobil Batam ingin mengkonfirmasi pesanan Anda ({$b->booking_code} — {$b->unit_name}).", $b->customer_phone) }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="p-1.5 rounded text-success hover:bg-success-container/60 inline-flex items-center justify-center"
                    title="Chat WhatsApp Pelanggan"
                  >
                    <span class="material-symbols-outlined text-base">chat</span>
                  </a>
                  <form action="{{ route('admin.booking.status', $b->id) }}" method="POST" class="inline-flex items-center gap-1.5">
                    @csrf
                    <select name="status" class="rounded border border-light-outline-variant text-xs py-1.5 pl-2 pr-7">
                      @foreach(['Baru', 'Dikonfirmasi', 'Berjalan', 'Selesai', 'Batal'] as $st)
                        <option value="{{ $st }}" {{ $b->status === $st ? 'selected' : '' }}>{{ $st }}</option>
                      @endforeach
                    </select>
                    <button type="submit" class="px-2.5 py-1.5 rounded bg-light-primary text-light-on-primary text-xs font-semibold cursor-pointer">Simpan</button>
                  </form>
                  <form action="{{ route('admin.booking.delete', $b->id) }}" method="POST" data-confirm="Hapus booking ini?">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="p-1.5 rounded text-light-error hover:bg-light-error-container/50 cursor-pointer" title="Hapus">
                      <span class="material-symbols-outlined text-base">delete</span>
                    </button>
                  </form>
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="7" class="p-8 text-center text-light-on-surface-variant">Belum ada data booking pada status ini.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
@endsection
