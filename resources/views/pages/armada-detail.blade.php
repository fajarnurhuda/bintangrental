@extends('layouts.app')

@section('title', 'Rental Mobil ' . $vehicle['name'] . ' Batam — Bintang Rental Mobil Batam')

@section('content')
  <section class="bg-light-surface-container-lowest border-b border-light-outline-variant py-6">
    <div class="max-w-7xl mx-auto px-4 md:px-6">
      <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-xs text-light-on-surface-variant">
        <a href="{{ route('home') }}" class="hover:text-light-primary">Beranda</a>
        <span>/</span>
        <a href="{{ route('armada.index') }}" class="hover:text-light-primary">Katalog Armada</a>
        <span>/</span>
        <span class="text-light-on-surface font-semibold">{{ $vehicle['name'] }}</span>
      </nav>
    </div>
  </section>

  <section class="py-10 pb-28 md:pb-16">
    <div class="max-w-7xl mx-auto px-4 md:px-6 grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
      <!-- Left Column: Photo, Specs, Pricing Table, Included/Excluded -->
      <div class="lg:col-span-8 flex flex-col gap-8">
        <!-- Main Photo + Gallery -->
        <div class="bg-light-surface-container-lowest rounded-xl border border-light-outline-variant overflow-hidden">
          <div class="relative aspect-[16/10] bg-light-surface-container-low">
            <img id="detail-main-photo" src="{{ $vehicle['image'] }}" alt="{{ $vehicle['name'] }}" class="w-full h-full object-cover">
            <span class="absolute top-4 left-4 px-3 py-1 rounded-full text-xs font-semibold bg-light-primary text-light-on-primary">{{ $vehicle['badge'] }}</span>
            <span class="absolute top-4 right-4 px-3 py-1 rounded-full text-xs font-semibold {{ $vehicle['status'] === 'Tersedia' ? 'bg-success-container text-on-success-container' : 'bg-warning-container text-on-warning-container' }}">{{ $vehicle['status'] }}</span>
          </div>
          @if(isset($galleryImages) && $galleryImages->count() > 1)
            <div class="px-6 pt-4 flex items-center gap-3 overflow-x-auto">
              @foreach($galleryImages as $gImg)
                <button type="button" data-src="{{ $gImg->image_url }}" onclick="document.getElementById('detail-main-photo').src = this.dataset.src" class="group shrink-0 flex flex-col items-center gap-1 cursor-pointer">
                  <img src="{{ $gImg->image_url }}" alt="{{ $gImg->caption }}" class="w-24 h-16 object-cover rounded-lg border border-light-outline-variant group-hover:border-light-primary transition-colors">
                  <span class="text-[11px] font-semibold text-light-on-surface-variant">{{ ucfirst($gImg->type) }}</span>
                </button>
              @endforeach
            </div>
          @endif
          <div class="p-6 flex flex-col gap-3">
            <div class="flex flex-wrap items-center justify-between gap-2">
              <span class="font-label text-label-md text-light-primary uppercase tracking-wider">{{ $vehicle['category_label'] }} · Tahun {{ $vehicle['year'] }}</span>
              <span class="font-label text-label-md text-light-on-surface-variant">{{ $vehicle['self_drive'] ? 'Tersedia Lepas Kunci & Dengan Sopir' : 'Khusus Paket Dengan Sopir' }}</span>
            </div>
            <h1 class="font-display text-headline-lg-mobile lg:text-headline-lg text-light-on-surface">{{ $vehicle['name'] }}</h1>
            <p class="font-body text-body-lg text-light-on-surface-variant">{{ $vehicle['description'] }}</p>
          </div>
        </div>

        <!-- Spesifikasi -->
        <div class="bg-light-surface-container-lowest rounded-xl border border-light-outline-variant p-6 flex flex-col gap-5">
          <h2 class="font-headline text-headline-md text-light-on-surface">Spesifikasi &amp; Fitur Unit</h2>
          <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
            <div class="p-3.5 rounded-lg bg-light-surface-container-low">
              <p class="text-xs text-light-on-surface-variant">Kapasitas</p>
              <p class="font-title text-title-md text-light-on-surface mt-0.5">{{ $vehicle['seats'] }} Penumpang</p>
            </div>
            <div class="p-3.5 rounded-lg bg-light-surface-container-low">
              <p class="text-xs text-light-on-surface-variant">Transmisi</p>
              <p class="font-title text-title-md text-light-on-surface mt-0.5">{{ $vehicle['transmission_short'] }}</p>
            </div>
            <div class="p-3.5 rounded-lg bg-light-surface-container-low">
              <p class="text-xs text-light-on-surface-variant">Mesin &amp; BBM</p>
              <p class="font-title text-title-md text-light-on-surface mt-0.5">{{ $vehicle['engine'] }} · {{ $vehicle['fuel'] }}</p>
            </div>
            <div class="p-3.5 rounded-lg bg-light-surface-container-low">
              <p class="text-xs text-light-on-surface-variant">Bagasi</p>
              <p class="font-title text-title-md text-light-on-surface mt-0.5">{{ $vehicle['luggage'] }}</p>
            </div>
          </div>

          <div class="flex flex-wrap gap-2 pt-2">
            @foreach($vehicle['features'] as $feat)
              <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-light-surface-container-low border border-light-outline-variant text-xs font-semibold text-light-on-surface">
                <span class="material-symbols-outlined text-sm text-success">check_circle</span>
                {{ $feat }}
              </span>
            @endforeach
          </div>
        </div>

        <!-- Tabel Harga per Paket (FR-032) -->
        <div class="bg-light-surface-container-lowest rounded-xl border border-light-outline-variant p-6 flex flex-col gap-5">
          <h2 class="font-headline text-headline-md text-light-on-surface">Daftar Paket Harga</h2>
          <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @if($vehicle['self_drive'])
              <div class="rounded-lg border border-light-outline-variant p-5 flex flex-col gap-3">
                <div class="flex items-center justify-between">
                  <h3 class="font-title text-title-md text-light-on-surface">Paket Lepas Kunci</h3>
                  <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-success-container text-on-success-container">Tersedia</span>
                </div>
                <div class="divide-y divide-light-outline-variant text-sm">
                  <div class="py-2.5 flex justify-between"><span>12 Jam</span><span class="font-mono font-semibold tabular-nums">Rp {{ number_format($vehicle['price_self_12h'], 0, ',', '.') }}</span></div>
                  <div class="py-2.5 flex justify-between"><span>24 Jam (Harian)</span><span class="font-mono font-semibold text-light-primary tabular-nums">Rp {{ number_format($vehicle['price_self_24h'], 0, ',', '.') }}</span></div>
                  <div class="py-2.5 flex justify-between"><span>Mingguan (7 Hari)</span><span class="font-mono font-semibold tabular-nums">Rp {{ number_format($vehicle['price_self_weekly'], 0, ',', '.') }}</span></div>
                  <div class="py-2.5 flex justify-between"><span>Bulanan (30 Hari)</span><span class="font-mono font-semibold tabular-nums">Rp {{ number_format($vehicle['price_self_monthly'], 0, ',', '.') }}</span></div>
                </div>
              </div>
            @endif

            <div class="rounded-lg border border-light-outline-variant p-5 flex flex-col gap-3 {{ !$vehicle['self_drive'] ? 'md:col-span-2' : '' }}">
              <div class="flex items-center justify-between">
                <h3 class="font-title text-title-md text-light-on-surface">Paket Dengan Sopir</h3>
                <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-light-surface-container-low text-light-primary">Termasuk Jasa Sopir</span>
              </div>
              <div class="divide-y divide-light-outline-variant text-sm">
                <div class="py-2.5 flex justify-between"><span>12 Jam</span><span class="font-mono font-semibold text-light-primary tabular-nums">Rp {{ number_format($vehicle['price_driver_12h'], 0, ',', '.') }}</span></div>
                <div class="py-2.5 flex justify-between"><span>24 Jam (Full Day)</span><span class="font-mono font-semibold tabular-nums">Rp {{ number_format($vehicle['price_driver_24h'], 0, ',', '.') }}</span></div>
                <div class="py-2.5 flex justify-between"><span>Mingguan (7 Hari)</span><span class="font-mono font-semibold tabular-nums">Rp {{ number_format($vehicle['price_driver_weekly'], 0, ',', '.') }}</span></div>
              </div>
            </div>
          </div>

          <!-- Termasuk & Tidak Termasuk (FR-033) -->
          <div class="grid grid-cols-1 md:grid-cols-2 gap-6 pt-2">
            <div class="p-4 rounded-lg bg-success-container/40 border border-success/20">
              <h4 class="font-title text-sm font-semibold text-on-success-container mb-2">Sudah Termasuk:</h4>
              <ul class="space-y-1.5 text-sm text-light-on-surface">
                @foreach($vehicle['included_driver'] as $inc)
                  <li class="flex items-start gap-2"><span class="material-symbols-outlined text-base text-success mt-0.5">check</span><span>{{ $inc }}</span></li>
                @endforeach
              </ul>
            </div>
            <div class="p-4 rounded-lg bg-light-surface-container-low border border-light-outline-variant">
              <h4 class="font-title text-sm font-semibold text-light-on-surface mb-2">Belum Termasuk:</h4>
              <ul class="space-y-1.5 text-sm text-light-on-surface-variant">
                @foreach($vehicle['excluded_driver'] as $exc)
                  <li class="flex items-start gap-2"><span class="material-symbols-outlined text-base text-light-outline mt-0.5">info</span><span>{{ $exc }}</span></li>
                @endforeach
              </ul>
            </div>
          </div>
        </div>
      </div>

      <!-- Right Column: Sticky Booking Card -->
      <aside class="lg:col-span-4 lg:sticky lg:top-24 bg-light-surface-container-lowest rounded-xl border border-light-outline-variant p-6 flex flex-col gap-5 shadow-sm">
        <div>
          <p class="font-label text-label-md text-light-on-surface-variant">Tarif Mulai Dari</p>
          <p class="font-headline text-headline-lg text-light-primary tabular-nums mt-1">
            Rp {{ number_format($vehicle['self_drive'] ? $vehicle['price_self_24h'] : $vehicle['price_driver_12h'], 0, ',', '.') }}
          </p>
          <p class="text-xs text-light-on-surface-variant">{{ $vehicle['self_drive'] ? 'Lepas kunci per 24 jam' : 'Dengan sopir per 12 jam' }}</p>
        </div>

        <div class="flex flex-col gap-3">
          <a href="{{ route('booking.index', ['unit' => $vehicle['slug']]) }}" class="w-full inline-flex items-center justify-center gap-2 px-5 py-3 rounded bg-light-primary text-light-on-primary hover:bg-light-primary-container font-label text-label-lg transition-colors">
            <span class="material-symbols-outlined text-title-md">calendar_month</span>
            <span>Pesan Unit Ini Sekarang</span>
          </a>
          <a href="https://wa.me/{{ $contact['whatsapp_number'] }}?text={{ urlencode('Halo Bintang Rental Mobil Batam, saya ingin cek ketersediaan unit ' . $vehicle['name']) }}" target="_blank" rel="noopener noreferrer" class="w-full inline-flex items-center justify-center gap-2 px-5 py-3 rounded bg-success text-on-success hover:opacity-95 font-label text-label-lg transition-opacity">
            <span class="material-symbols-outlined text-title-md">chat</span>
            <span>Tanya via WhatsApp</span>
          </a>
        </div>

        <div class="pt-4 border-t border-light-outline-variant text-xs text-light-on-surface-variant space-y-2">
          <div class="flex items-center gap-2"><span class="material-symbols-outlined text-base text-success">verified</span><span>Unit diantar gratis ke Hang Nadim &amp; Pelabuhan</span></div>
          <div class="flex items-center gap-2"><span class="material-symbols-outlined text-base text-success">verified</span><span>Bisa reschedule jadwal sesuai ketentuan</span></div>
        </div>

        @if(isset($blockedDates) && $blockedDates->count() > 0)
          <div class="p-3.5 rounded-lg bg-warning-container/60 border border-warning/30 text-xs text-on-warning-container space-y-1.5">
            <p class="font-semibold flex items-center gap-1.5">
              <span class="material-symbols-outlined text-base text-warning">event_busy</span>
              <span>Tanggal Tidak Tersedia:</span>
            </p>
            <ul class="space-y-1 pl-5 list-disc">
              @foreach($blockedDates as $bd)
                <li>
                  <span class="font-mono font-semibold">{{ $bd->start_date->format('d/m/Y') }} – {{ $bd->end_date->format('d/m/Y') }}</span>
                  <span class="opacity-85">({{ $bd->reason }})</span>
                </li>
              @endforeach
            </ul>
          </div>
        @endif
      </aside>
    </div>

    <!-- Rekomendasi Unit Serupa (FR-035) -->
    @if(count($similar) > 0)
      <div class="max-w-7xl mx-auto px-4 md:px-6 mt-12 pt-10 border-t border-light-outline-variant">
        <h2 class="font-headline text-headline-md text-light-on-surface mb-6">Unit Serupa yang Mungkin Anda Suka</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
          @foreach($similar as $sim)
            <x-vehicle-card :vehicle="$sim" />
          @endforeach
        </div>
      </div>
    @endif
  </section>

  <!-- Sticky Mobile Bottom Bar (FR-034) -->
  <div class="lg:hidden fixed bottom-0 inset-x-0 z-30 bg-light-surface-container-lowest border-t border-light-outline-variant px-4 py-3 flex items-center justify-between gap-3 shadow-lg">
    <div>
      <p class="text-[11px] text-light-on-surface-variant">{{ $vehicle['name'] }}</p>
      <p class="font-headline font-bold text-base text-light-primary tabular-nums">
        Rp {{ number_format($vehicle['self_drive'] ? $vehicle['price_self_24h'] : $vehicle['price_driver_12h'], 0, ',', '.') }}
      </p>
    </div>
    <a href="{{ route('booking.index', ['unit' => $vehicle['slug']]) }}" class="px-5 py-2.5 rounded bg-light-primary text-light-on-primary font-label text-label-lg">
      Pesan Sekarang
    </a>
  </div>
@endsection
