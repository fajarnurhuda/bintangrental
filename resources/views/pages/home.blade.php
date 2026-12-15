@extends('layouts.app')

@section('title', 'Bintang Rental Mobil Batam — Sewa Mobil Lepas Kunci & Dengan Sopir')

@section('content')
  <!-- Hero Section + Quick Search Widget (FR-001) -->
  <section class="bg-light-surface-container-lowest border-b border-light-outline-variant">
    <div class="max-w-7xl mx-auto px-4 md:px-6 pt-10 pb-14 lg:pt-14 lg:pb-16 flex flex-col gap-10">

      <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-center">
        <div class="lg:col-span-6 flex flex-col gap-5">
          @php
            $googleStat = collect($contact['stats'] ?? [])->first(fn ($s) => stripos($s['label'] ?? '', 'google') !== false || stripos($s['label'] ?? '', 'rating') !== false);
            $heroBadgeText = $googleStat
              ? trim(($googleStat['value'] ?? '4.9 / 5') . ' ' . ($googleStat['label'] ?? 'Rating Google Review'))
              : '4.9 / 5 Rating Google Review';
          @endphp
          <div class="inline-flex items-center gap-2 self-start px-3 py-1 rounded-full bg-light-surface-container-low border border-light-outline-variant">
            <span class="material-symbols-outlined text-label-lg text-warning" style="font-variation-settings: 'FILL' 1;" aria-hidden="true">star</span>
            <span class="font-label text-label-md text-light-on-surface">{{ $heroBadgeText }} · Resmi di Batam</span>
          </div>

          <h1 class="font-display text-display-lg-mobile lg:text-display-lg text-light-on-surface text-balance">
            Sewa Mobil di Batam Lebih Mudah, Cepat &amp; Transparan
          </h1>

          <p class="font-body text-body-lg text-light-on-surface-variant max-w-prose text-pretty">
            Pilihan armada terawat untuk sewa <strong class="font-semibold text-light-on-surface">lepas kunci</strong> maupun <strong class="font-semibold text-light-on-surface">dengan sopir berpengalaman</strong>. Gratis antar-jemput Bandara Hang Nadim dan pelabuhan utama di Batam.
          </p>

          <div class="flex flex-wrap items-center gap-3 pt-1">
            <a href="{{ route('armada.index') }}" class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded bg-light-primary text-light-on-primary hover:bg-light-primary-container transition-colors duration-state-change">
              <span class="font-label text-label-lg">Lihat Pilihan Armada</span>
              <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
            </a>
            <a href="{{ route('layanan.index') }}" class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded bg-light-surface-container-lowest text-light-on-surface border border-light-outline-variant hover:bg-light-surface-container-low transition-colors duration-state-change">
              <span class="font-label text-label-lg">Pelajari Paket Layanan</span>
            </a>
          </div>
        </div>

        <div class="lg:col-span-6">
          <div class="relative rounded-xl overflow-hidden border border-light-outline-variant shadow-md bg-light-surface-container-low">
            <img src="{{ $heroImage }}" alt="Armada Bintang Rental Mobil Batam di kawasan Jembatan Barelang" class="w-full aspect-[16/10] object-cover">
          </div>
        </div>
      </div>

      <!-- Quick Search / Availability Widget -->
      <div id="booking-widget" class="bg-light-surface-container-lowest rounded-lg border border-light-outline-variant shadow-md p-5 md:p-6">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-2 pb-4 mb-4 border-b border-light-outline-variant">
          <div class="flex items-center gap-2">
            <span class="material-symbols-outlined text-title-md text-light-primary" aria-hidden="true">search</span>
            <h2 class="font-title text-title-md text-light-on-surface">Cek Ketersediaan &amp; Estimasi Harga Cepat</h2>
          </div>
          <span class="font-label text-label-md text-light-on-surface-variant">Konfirmasi langsung via WhatsApp dalam &lt; 5 menit</span>
        </div>

        <form action="{{ route('booking.draft') }}" method="POST" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-[1.3fr_1.3fr_1.1fr_0.9fr_auto] gap-3 items-end">
          @csrf
          <label class="flex flex-col gap-1.5 min-w-0">
            <span class="font-label text-label-md text-light-on-surface">Jenis Layanan</span>
            <select name="service" class="w-full rounded bg-light-surface-container-lowest border border-light-outline-variant px-2.5 py-2.5 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-1 focus:ring-light-primary">
              @foreach($services as $svc)
                <option value="{{ $svc['short_title'] }}">{{ $svc['title'] }}</option>
              @endforeach
            </select>
          </label>

          <label class="flex flex-col gap-1.5 min-w-0">
            <span class="font-label text-label-md text-light-on-surface">Lokasi Jemput</span>
            <select name="location" class="w-full rounded bg-light-surface-container-lowest border border-light-outline-variant px-2.5 py-2.5 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-1 focus:ring-light-primary">
              @foreach($contact['pickup_points'] as $point)
                <option value="{{ $point }}">{{ $point }}</option>
              @endforeach
            </select>
          </label>

          <label class="flex flex-col gap-1.5 min-w-0">
            <span class="font-label text-label-md text-light-on-surface">Tanggal &amp; Jam Mulai</span>
            <input name="date" type="datetime-local" value="2026-12-12T09:00" class="w-full rounded bg-light-surface-container-lowest border border-light-outline-variant px-2.5 py-2.5 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-1 focus:ring-light-primary">
          </label>

          <label class="flex flex-col gap-1.5 min-w-0">
            <span class="font-label text-label-md text-light-on-surface">Durasi Sewa</span>
            <select name="duration" class="w-full rounded bg-light-surface-container-lowest border border-light-outline-variant px-2.5 py-2.5 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-1 focus:ring-light-primary">
              @foreach($durations as $dur)
                <option value="{{ $dur->label }}" {{ $dur->label === '24 Jam (1 Hari)' ? 'selected' : '' }}>{{ $dur->label }}</option>
              @endforeach
            </select>
          </label>

          <button type="submit" class="md:col-span-2 lg:col-span-1 w-full lg:w-auto inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded bg-light-primary text-light-on-primary hover:bg-light-primary-container transition-colors duration-state-change cursor-pointer">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">event_available</span>
            <span class="font-label text-label-lg whitespace-nowrap">Lanjut Pesan</span>
          </button>
        </form>
      </div>

    </div>
  </section>

  <!-- Trust Statistics Bar (FR-005) -->
  <section class="bg-light-surface-container-low border-b border-light-outline-variant">
    <div class="max-w-7xl mx-auto px-4 md:px-6 py-8">
      <div class="grid grid-cols-2 lg:grid-cols-4 gap-6">
        @foreach($contact['stats'] as $stat)
          <div class="flex flex-col gap-1">
            <span class="font-headline text-headline-lg-mobile md:text-headline-lg text-light-primary tabular-nums">{{ $stat['value'] }}</span>
            <span class="font-body text-body-md text-light-on-surface-variant">{{ $stat['label'] }}</span>
          </div>
        @endforeach
      </div>
    </div>
  </section>

  <!-- Armada Populer Section (FR-002) -->
  <section id="armada" class="py-16">
    <div class="max-w-7xl mx-auto px-4 md:px-6 flex flex-col gap-8">
      <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
        <div class="flex flex-col gap-2">
          <span class="font-label text-label-md text-light-primary uppercase tracking-wider">Pilihan Armada Populer</span>
          <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-light-on-surface">Unit Terawat Siap Jalan di Batam</h2>
        </div>

        <div class="inline-flex self-start p-1 rounded bg-light-surface-container border border-light-outline-variant" role="group" aria-label="Mode tarif sewa">
          <button type="button" data-pricing-mode="self_drive" class="pricing-mode-btn px-4 py-2 rounded-sm font-label text-label-lg bg-light-surface-container-lowest text-light-on-surface shadow-sm transition-colors duration-state-change cursor-pointer">Lepas Kunci</button>
          <button type="button" data-pricing-mode="with_driver" class="pricing-mode-btn px-4 py-2 rounded-sm font-label text-label-lg text-light-on-surface-variant hover:text-light-on-surface transition-colors duration-state-change cursor-pointer">Dengan Sopir</button>
        </div>
      </div>

      <!-- Category Filter Pills -->
      <div class="flex flex-wrap items-center gap-2">
        <button type="button" data-filter="all" class="fleet-filter-btn px-4 py-2 rounded-full font-label text-label-lg bg-light-primary text-light-on-primary cursor-pointer">Semua Unit</button>
        <button type="button" data-filter="city_car" class="fleet-filter-btn px-4 py-2 rounded-full font-label text-label-lg bg-light-surface-container-lowest text-light-on-surface border border-light-outline-variant hover:bg-light-surface-container-low cursor-pointer">City Car</button>
        <button type="button" data-filter="mpv" class="fleet-filter-btn px-4 py-2 rounded-full font-label text-label-lg bg-light-surface-container-lowest text-light-on-surface border border-light-outline-variant hover:bg-light-surface-container-low cursor-pointer">MPV Keluarga</button>
        <button type="button" data-filter="suv" class="fleet-filter-btn px-4 py-2 rounded-full font-label text-label-lg bg-light-surface-container-lowest text-light-on-surface border border-light-outline-variant hover:bg-light-surface-container-low cursor-pointer">SUV</button>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($vehicles as $vehicle)
          <x-vehicle-card :vehicle="$vehicle" />
        @endforeach
      </div>

      <div class="flex justify-center pt-2">
        <a href="{{ route('armada.index') }}" class="inline-flex items-center gap-2 px-6 py-3 rounded bg-light-surface-container-lowest text-light-on-surface border border-light-outline-variant hover:bg-light-surface-container-low font-label text-label-lg transition-colors">
          <span>Lihat Semua 8 Armada &amp; Filter Lengkap</span>
          <span class="material-symbols-outlined text-title-md">arrow_forward</span>
        </a>
      </div>
    </div>
  </section>

  <!-- Pilihan Layanan (FR-003) -->
  <section id="layanan" class="py-16 bg-light-surface-container-low border-y border-light-outline-variant">
    <div class="max-w-7xl mx-auto px-4 md:px-6 flex flex-col gap-8">
      <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
        <div class="flex flex-col gap-2">
          <span class="font-label text-label-md text-light-primary uppercase tracking-wider">Layanan Kami</span>
          <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-light-on-surface">Solusi Transportasi Lengkap di Batam</h2>
        </div>
        <a href="{{ route('layanan.index') }}" class="inline-flex items-center gap-1.5 font-label text-label-lg text-light-primary hover:underline">
          <span>Detail semua layanan</span>
          <span class="material-symbols-outlined text-title-md">arrow_forward</span>
        </a>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($services as $svc)
          <a href="{{ route('layanan.detail', $svc['slug']) }}" class="bg-light-surface-container-lowest rounded-lg border border-light-outline-variant p-6 flex flex-col gap-3 hover:-translate-y-0.5 hover:shadow-md transition-all">
            <div class="w-11 h-11 rounded-lg bg-light-surface-container-low flex items-center justify-center text-light-primary">
              <span class="material-symbols-outlined text-2xl" aria-hidden="true">{{ $svc['icon'] }}</span>
            </div>
            <h3 class="font-headline text-headline-sm text-light-on-surface">{{ $svc['title'] }}</h3>
            <p class="font-body text-body-md text-light-on-surface-variant flex-1">{{ $svc['summary'] }}</p>
            <div class="pt-3 border-t border-light-outline-variant flex items-center justify-between">
              <span class="font-mono text-mono-md text-light-primary">{{ $svc['price_from'] }}</span>
              <span class="material-symbols-outlined text-light-on-surface-variant text-title-md">arrow_forward</span>
            </div>
          </a>
        @endforeach
      </div>
    </div>
  </section>

  <!-- Keunggulan Kami (FR-004, dari tabel company_advantages) -->
  @if(count($advantages) > 0)
  <section class="py-16 border-b border-light-outline-variant">
    <div class="max-w-7xl mx-auto px-4 md:px-6 flex flex-col gap-8">
      <div class="flex flex-col gap-2">
        <span class="font-label text-label-md text-light-primary uppercase tracking-wider">Mengapa Memilih Kami</span>
        <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-light-on-surface">Keunggulan Bintang Rental Batam</h2>
      </div>
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        @foreach($advantages as $adv)
          <div class="bg-light-surface-container-lowest rounded-lg border border-light-outline-variant p-6 flex flex-col gap-3">
            <div class="w-11 h-11 rounded-lg bg-success-container text-on-success-container flex items-center justify-center">
              <span class="material-symbols-outlined text-2xl">{{ $adv['icon'] }}</span>
            </div>
            <h3 class="font-title text-title-md text-light-on-surface">{{ $adv['title'] }}</h3>
            <p class="font-body text-body-md text-light-on-surface-variant">{{ $adv['description'] }}</p>
          </div>
        @endforeach
      </div>
    </div>
  </section>
  @endif

  <!-- Alur Pemesanan 4 Langkah (FR-006) -->
  <section class="py-16">
    <div class="max-w-7xl mx-auto px-4 md:px-6 flex flex-col gap-8">
      <div class="text-center max-w-2xl mx-auto flex flex-col gap-2">
        <span class="font-label text-label-md text-light-primary uppercase tracking-wider">Cara Pemesanan</span>
        <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-light-on-surface">4 Langkah Mudah Sewa Mobil</h2>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        @php
          $steps = [
            ['num' => '01', 'icon' => 'directions_car', 'title' => 'Pilih Armada & Paket', 'desc' => 'Bandingkan unit dan pilih paket lepas kunci atau dengan sopir sesuai kebutuhan.'],
            ['num' => '02', 'icon' => 'event_available', 'title' => 'Tentukan Jadwal & Lokasi', 'desc' => 'Isi tanggal sewa dan titik jemput (Hang Nadim, Pelabuhan, atau Hotel).'],
            ['num' => '03', 'icon' => 'chat', 'title' => 'Konfirmasi via WhatsApp', 'desc' => 'Ringkasan booking terkirim otomatis ke WhatsApp admin untuk pengecekan cepat.'],
            ['num' => '04', 'icon' => 'key', 'title' => 'Unit Diantar Tepat Waktu', 'desc' => 'Mobil bersih siap digunakan di lokasi penjemputan tanpa antre.'],
          ];
        @endphp
        @foreach($steps as $st)
          <div class="bg-light-surface-container-lowest rounded-lg border border-light-outline-variant p-6 flex flex-col gap-3">
            <div class="flex items-center justify-between">
              <span class="font-mono text-headline-md text-light-primary">{{ $st['num'] }}</span>
              <span class="material-symbols-outlined text-2xl text-light-on-surface-variant">{{ $st['icon'] }}</span>
            </div>
            <h3 class="font-title text-title-md text-light-on-surface">{{ $st['title'] }}</h3>
            <p class="font-body text-body-md text-light-on-surface-variant">{{ $st['desc'] }}</p>
          </div>
        @endforeach
      </div>
    </div>
  </section>

  <!-- Testimoni Pelanggan (FR-007) -->
  <section class="py-16 bg-light-surface-container-low border-y border-light-outline-variant">
    <div class="max-w-7xl mx-auto px-4 md:px-6 flex flex-col gap-8">
      <div class="flex flex-col gap-2">
        <span class="font-label text-label-md text-light-primary uppercase tracking-wider">Testimoni Pelanggan</span>
        <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-light-on-surface">Dipercaya Wisatawan &amp; Tamu Bisnis</h2>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        @foreach($testimonials as $testi)
          <div class="bg-light-surface-container-lowest rounded-lg border border-light-outline-variant p-6 flex flex-col gap-4">
            <div class="flex items-center gap-1 text-warning">
              @for($i = 0; $i < $testi['rating']; $i++)
                <span class="material-symbols-outlined text-lg" style="font-variation-settings: 'FILL' 1;">star</span>
              @endfor
            </div>
            <p class="font-body text-body-md text-light-on-surface flex-1">“{{ $testi['text'] }}”</p>
            <div class="pt-3 border-t border-light-outline-variant flex items-center gap-3">
              @if(!empty($testi['photo']))
                <img src="{{ $testi['photo'] }}" alt="{{ $testi['name'] }}" class="w-10 h-10 rounded-full object-cover border border-light-outline-variant shrink-0">
              @endif
              <div>
                <p class="font-title text-title-md text-light-on-surface">{{ $testi['name'] }}</p>
                <p class="font-label text-label-md text-light-on-surface-variant">{{ $testi['role'] }}</p>
              </div>
            </div>
          </div>
        @endforeach
      </div>
    </div>
  </section>

  <!-- Preview Artikel & Panduan Wisata (FR-008) -->
  <section class="py-16">
    <div class="max-w-7xl mx-auto px-4 md:px-6 flex flex-col gap-8">
      <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
        <div class="flex flex-col gap-2">
          <span class="font-label text-label-md text-light-primary uppercase tracking-wider">Panduan Wisata &amp; Tips</span>
          <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-light-on-surface">Inspirasi Perjalanan di Batam</h2>
        </div>
        <a href="{{ route('artikel.index') }}" class="inline-flex items-center gap-1.5 font-label text-label-lg text-light-primary hover:underline">
          <span>Baca semua artikel</span>
          <span class="material-symbols-outlined text-title-md">arrow_forward</span>
        </a>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        @foreach($articles as $art)
          <article class="bg-light-surface-container-lowest rounded-lg border border-light-outline-variant overflow-hidden flex flex-col hover:shadow-md transition-shadow">
            <a href="{{ route('artikel.detail', $art['slug']) }}" class="block aspect-[16/10] bg-light-surface-container-low overflow-hidden">
              <img src="{{ $art['image'] }}" alt="{{ $art['title'] }}" loading="lazy" class="w-full h-full object-cover">
            </a>
            <div class="p-5 flex-1 flex flex-col gap-3">
              <div class="flex items-center justify-between text-xs text-light-on-surface-variant">
                <span class="px-2.5 py-0.5 rounded-full bg-light-surface-container-low font-semibold text-light-primary">{{ $art['category'] }}</span>
                <span>{{ $art['read_time'] }}@if(($art['gallery_count'] ?? 1) > 1) · {{ $art['gallery_count'] }} Foto @endif</span>
              </div>
              <h3 class="font-headline text-headline-sm text-light-on-surface">
                <a href="{{ route('artikel.detail', $art['slug']) }}" class="hover:text-light-primary transition-colors">{{ $art['title'] }}</a>
              </h3>
              <p class="font-body text-body-md text-light-on-surface-variant flex-1">{{ $art['excerpt'] }}</p>
            </div>
          </article>
        @endforeach
      </div>
    </div>
  </section>

  <!-- FAQ Ringkas (FR-009) -->
  <section class="py-16 bg-light-surface-container-low border-t border-light-outline-variant">
    <div class="max-w-4xl mx-auto px-4 md:px-6 flex flex-col gap-6">
      <div class="text-center flex flex-col gap-2">
        <span class="font-label text-label-md text-light-primary uppercase tracking-wider">Pertanyaan Umum</span>
        <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-light-on-surface">FAQ Seputar Sewa Mobil Batam</h2>
      </div>

      <div class="flex flex-col gap-3">
        @foreach($faqs as $idx => $faq)
          <details class="group bg-light-surface-container-lowest rounded-lg border border-light-outline-variant p-5" {{ $idx === 0 ? 'open' : '' }}>
            <summary class="flex items-center justify-between gap-4 cursor-pointer list-none font-title text-title-md text-light-on-surface">
              <span>{{ $faq['q'] }}</span>
              <span class="material-symbols-outlined text-light-on-surface-variant group-open:rotate-180 transition-transform">expand_more</span>
            </summary>
            <p class="mt-3 pt-3 border-t border-light-outline-variant font-body text-body-md text-light-on-surface-variant">{{ $faq['a'] }}</p>
          </details>
        @endforeach
      </div>

      <div class="text-center pt-2">
        <a href="{{ route('faq.index') }}" class="font-label text-label-lg text-light-primary hover:underline">Lihat seluruh FAQ &amp; Syarat Ketentuan →</a>
      </div>
    </div>
  </section>

  <!-- CTA Penutup + Lokasi Batam (FR-010) -->
  <section class="py-16">
    <div class="max-w-7xl mx-auto px-4 md:px-6">
      <div class="bg-light-inverse-surface text-light-inverse-on-surface rounded-xl p-8 md:p-12 grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
        <div class="lg:col-span-7 flex flex-col gap-4">
          <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-light-inverse-on-surface text-balance">
            Siap Berangkat Keliling Batam?
          </h2>
          <p class="font-body text-body-lg text-light-inverse-on-surface max-w-prose opacity-90">
            Hubungi tim Bintang Rental Mobil Batam sekarang untuk cek ketersediaan unit hari ini atau konsultasi rute perjalanan Anda.
          </p>
          <div class="flex flex-wrap items-center gap-3 pt-2">
            <a href="{{ route('booking.index') }}" class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded bg-light-primary text-light-on-primary hover:bg-light-primary-container transition-colors">
              <span class="material-symbols-outlined text-title-md">calendar_month</span>
              <span class="font-label text-label-lg">Isi Form Booking</span>
            </a>
            <a href="https://wa.me/{{ $contact['whatsapp_number'] }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded bg-success text-on-success hover:opacity-90 transition-opacity">
              <span class="material-symbols-outlined text-title-md">chat</span>
              <span class="font-label text-label-lg">Chat WhatsApp 24 Jam</span>
            </a>
          </div>
        </div>

        <div class="lg:col-span-5 bg-light-secondary rounded-lg p-6 flex flex-col gap-4">
          <div class="flex items-start gap-3">
            <span class="material-symbols-outlined text-title-md text-light-inverse-primary mt-0.5">location_on</span>
            <div>
              <p class="font-title text-title-md text-light-inverse-on-surface">Garasi &amp; Kantor Operasional</p>
              <p class="font-body text-body-md text-light-inverse-on-surface opacity-90">{{ $contact['short_address'] }}</p>
            </div>
          </div>
          <div class="flex items-start gap-3">
            <span class="material-symbols-outlined text-title-md text-light-inverse-primary mt-0.5">schedule</span>
            <div>
              <p class="font-title text-title-md text-light-inverse-on-surface">Jam Layanan</p>
              <p class="font-body text-body-md text-light-inverse-on-surface opacity-90">{{ $contact['hours'] }}</p>
            </div>
          </div>
          <div class="flex items-start gap-3">
            <span class="material-symbols-outlined text-title-md text-light-inverse-primary mt-0.5">call</span>
            <div>
              <p class="font-title text-title-md text-light-inverse-on-surface">Telepon &amp; WhatsApp</p>
              <p class="font-mono text-mono-md text-light-inverse-on-surface tabular-nums">{{ $contact['phone_intl'] }}</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
@endsection

@push('scripts')
<script>
  (function () {
    var currentMode = 'self_drive';
    function formatRupiah(num) {
      return 'Rp ' + Number(num).toLocaleString('id-ID');
    }

    var filterBtns = document.querySelectorAll('.fleet-filter-btn');
    var fleetCards = document.querySelectorAll('.fleet-card');
    filterBtns.forEach(function (btn) {
      btn.addEventListener('click', function () {
        var filter = btn.getAttribute('data-filter');
        filterBtns.forEach(function (b) {
          b.className = 'fleet-filter-btn px-4 py-2 rounded-full font-label text-label-lg bg-light-surface-container-lowest text-light-on-surface border border-light-outline-variant hover:bg-light-surface-container-low cursor-pointer';
        });
        btn.className = 'fleet-filter-btn px-4 py-2 rounded-full font-label text-label-lg bg-light-primary text-light-on-primary cursor-pointer';
        fleetCards.forEach(function (card) {
          card.classList.toggle('hidden', !(filter === 'all' || card.getAttribute('data-category') === filter));
        });
      });
    });

    var modeBtns = document.querySelectorAll('.pricing-mode-btn');
    modeBtns.forEach(function (btn) {
      btn.addEventListener('click', function () {
        currentMode = btn.getAttribute('data-pricing-mode');
        modeBtns.forEach(function (b) {
          b.className = 'pricing-mode-btn px-4 py-2 rounded-sm font-label text-label-lg text-light-on-surface-variant hover:text-light-on-surface cursor-pointer';
        });
        btn.className = 'pricing-mode-btn px-4 py-2 rounded-sm font-label text-label-lg bg-light-surface-container-lowest text-light-on-surface shadow-sm cursor-pointer';

        fleetCards.forEach(function (card) {
          var supportsSelf = card.getAttribute('data-self-drive') === '1';
          var priceEl = card.querySelector('.unit-price');
          var labelEl = card.querySelector('.price-label');
          if (!priceEl || !labelEl) return;
          var useSelf = currentMode === 'self_drive' && supportsSelf;
          var price = useSelf ? card.getAttribute('data-price-self') : card.getAttribute('data-price-driver');
          priceEl.textContent = formatRupiah(price);
          labelEl.textContent = useSelf ? 'Lepas kunci / 24 jam' : 'Dengan sopir / 12 jam';
        });
      });
    });
  })();
</script>
@endpush
