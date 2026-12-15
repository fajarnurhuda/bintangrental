@extends('layouts.app')

@section('title', ($activeService ? $activeService['title'] . ' — ' : 'Layanan & Keunggulan — ') . 'Bintang Rental Mobil Batam')

@section('content')
  <section class="bg-light-surface-container-lowest border-b border-light-outline-variant py-10">
    <div class="max-w-7xl mx-auto px-4 md:px-6 flex flex-col gap-3">
      <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-xs text-light-on-surface-variant">
        <a href="{{ route('home') }}" class="hover:text-light-primary">Beranda</a>
        <span>/</span>
        <span class="text-light-on-surface font-semibold">Layanan &amp; Keunggulan</span>
      </nav>
      <h1 class="font-display text-display-lg-mobile lg:text-headline-lg text-light-on-surface">
        {{ $activeService ? $activeService['title'] : 'Layanan & Keunggulan Bintang Rental Batam' }}
      </h1>
      <p class="font-body text-body-lg text-light-on-surface-variant max-w-2xl">
        {{ $activeService ? $activeService['summary'] : 'Kami menyediakan paket sewa fleksibel untuk wisatawan, tamu bisnis, pernikahan, hingga kebutuhan operasional perusahaan di seluruh Pulau Batam.' }}
      </p>
    </div>
  </section>

  <section class="py-12">
    <div class="max-w-7xl mx-auto px-4 md:px-6 flex flex-col gap-10">
      <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        @foreach($services as $svc)
          <div class="bg-light-surface-container-lowest rounded-xl border {{ $activeService && $activeService['slug'] === $svc['slug'] ? 'border-light-primary ring-2 ring-light-primary/20' : 'border-light-outline-variant' }} p-6 flex flex-col gap-4">
            <div class="flex items-start justify-between gap-4">
              <div class="flex items-center gap-3">
                <div class="w-12 h-12 rounded-lg bg-light-surface-container-low flex items-center justify-center text-light-primary">
                  <span class="material-symbols-outlined text-2xl">{{ $svc['icon'] }}</span>
                </div>
                <div>
                  <h2 class="font-headline text-headline-sm text-light-on-surface">{{ $svc['title'] }}</h2>
                  <p class="font-mono text-mono-md text-light-primary mt-0.5">Mulai {{ $svc['price_from'] }}</p>
                </div>
              </div>
            </div>

            <p class="font-body text-body-md text-light-on-surface-variant">{{ $svc['summary'] }}</p>

            <ul class="space-y-2 text-sm text-light-on-surface flex-1">
              @foreach($svc['highlights'] as $hl)
                <li class="flex items-start gap-2">
                  <span class="material-symbols-outlined text-base text-success mt-0.5">check_circle</span>
                  <span>{{ $hl }}</span>
                </li>
              @endforeach
            </ul>

            <div class="pt-4 border-t border-light-outline-variant flex flex-wrap gap-3">
              <a href="{{ route('booking.index', ['service' => $svc['short_title']]) }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded bg-light-primary text-light-on-primary hover:bg-light-primary-container font-label text-label-lg transition-colors">
                <span>Pesan Layanan Ini</span>
                <span class="material-symbols-outlined text-base">arrow_forward</span>
              </a>
              <a href="https://wa.me/{{ $contact['whatsapp_number'] }}?text={{ urlencode('Halo, saya ingin tanya paket ' . $svc['title']) }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 px-4 py-2.5 rounded bg-light-surface-container-low text-light-on-surface border border-light-outline-variant hover:bg-light-surface-container font-label text-label-lg">
                <span>Konsultasi WA</span>
              </a>
            </div>
          </div>
        @endforeach
      </div>
    </div>
  </section>
@endsection
