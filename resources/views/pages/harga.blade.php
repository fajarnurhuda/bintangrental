@extends('layouts.app')

@section('title', 'Daftar Harga Lengkap Rental Mobil Batam — Bintang Rental Mobil Batam')

@section('content')
  <section class="bg-light-surface-container-lowest border-b border-light-outline-variant py-10">
    <div class="max-w-7xl mx-auto px-4 md:px-6 flex flex-col md:flex-row md:items-end justify-between gap-4">
      <div class="flex flex-col gap-3">
        <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-xs text-light-on-surface-variant">
          <a href="{{ route('home') }}" class="hover:text-light-primary">Beranda</a>
          <span>/</span>
          <span class="text-light-on-surface font-semibold">Daftar Harga</span>
        </nav>
        <h1 class="font-display text-display-lg-mobile lg:text-headline-lg text-light-on-surface">Daftar Harga Sewa Mobil Batam</h1>
        <p class="font-body text-body-lg text-light-on-surface-variant max-w-2xl">
          Tarif transparan untuk paket lepas kunci maupun dengan sopir. Tidak ada biaya tersembunyi.
        </p>
      </div>
      <span class="inline-flex items-center gap-2 px-3.5 py-2 rounded-full bg-light-surface-container-low border border-light-outline-variant text-xs font-semibold text-light-on-surface">
        <span class="material-symbols-outlined text-base text-success">update</span>
        Diperbarui: Desember 2026
      </span>
    </div>
  </section>

  <section class="py-10">
    <div class="max-w-7xl mx-auto px-4 md:px-6 flex flex-col gap-6">
      <div class="bg-light-surface-container-lowest rounded-xl border border-light-outline-variant overflow-hidden">
        <div class="overflow-x-auto">
          <table class="w-full text-left border-collapse">
            <thead>
              <tr class="bg-light-surface-container-low border-b border-light-outline-variant text-xs font-semibold text-light-on-surface-variant uppercase">
                <th class="p-4">Unit Armada</th>
                <th class="p-4">Kapasitas</th>
                <th class="p-4">Lepas Kunci (12 Jam)</th>
                <th class="p-4">Lepas Kunci (24 Jam)</th>
                <th class="p-4">Dengan Sopir (12 Jam)</th>
                <th class="p-4">Mingguan (7 Hari)</th>
                <th class="p-4 text-right">Aksi</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-light-outline-variant text-sm">
              @foreach($vehicles as $v)
                <tr class="hover:bg-light-surface-container-low/50">
                  <td class="p-4">
                    <div class="flex items-center gap-3">
                      <img src="{{ $v['image'] }}" alt="{{ $v['name'] }}" class="w-16 h-11 object-cover rounded border border-light-outline-variant shrink-0">
                      <div>
                        <a href="{{ route('armada.detail', $v['slug']) }}" class="font-title font-semibold text-light-on-surface hover:text-light-primary">{{ $v['name'] }}</a>
                        <p class="text-xs text-light-on-surface-variant">{{ $v['category_label'] }} · {{ $v['transmission_short'] }}</p>
                      </div>
                    </div>
                  </td>
                  <td class="p-4 text-light-on-surface-variant">{{ $v['seats'] }} Kursi</td>
                  <td class="p-4 font-mono tabular-nums">{{ $v['self_drive'] ? 'Rp ' . number_format($v['price_self_12h'], 0, ',', '.') : '—' }}</td>
                  <td class="p-4 font-mono font-semibold text-light-primary tabular-nums">{{ $v['self_drive'] ? 'Rp ' . number_format($v['price_self_24h'], 0, ',', '.') : 'Dengan Sopir' }}</td>
                  <td class="p-4 font-mono tabular-nums">Rp {{ number_format($v['price_driver_12h'], 0, ',', '.') }}</td>
                  <td class="p-4 font-mono tabular-nums">Rp {{ number_format($v['self_drive'] ? $v['price_self_weekly'] : $v['price_driver_weekly'], 0, ',', '.') }}</td>
                  <td class="p-4 text-right">
                    <a href="{{ route('booking.index', ['unit' => $v['slug']]) }}" class="inline-flex px-3.5 py-2 rounded bg-light-primary text-light-on-primary hover:bg-light-primary-container text-xs font-semibold">Pesan</a>
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>

      <div class="bg-light-surface-container-low rounded-xl border border-light-outline-variant p-6 flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
        <div>
          <h2 class="font-headline text-headline-sm text-light-on-surface">Butuh Penawaran Sewa Bulanan atau Korporat?</h2>
          <p class="font-body text-body-md text-light-on-surface-variant mt-1">Dapatkan harga kontrak khusus perusahaan lengkap dengan faktur resmi dan perawatan berkala.</p>
        </div>
        <a href="https://wa.me/{{ $contact['whatsapp_number'] }}?text={{ urlencode('Halo, saya ingin minta penawaran harga sewa bulanan/korporat di Batam.') }}" target="_blank" rel="noopener noreferrer" class="px-5 py-3 rounded bg-success text-on-success font-label text-label-lg shrink-0">
          Hubungi Tim Korporat
        </a>
      </div>
    </div>
  </section>
@endsection
