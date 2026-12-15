@extends('layouts.app')

@section('title', ($activeArticle ? $activeArticle['title'] . ' — ' : 'Artikel & Panduan Wisata Batam — ') . 'Bintang Rental Mobil Batam')

@section('content')
  @if($activeArticle)
    <section class="bg-light-surface-container-lowest border-b border-light-outline-variant py-10">
      <div class="max-w-4xl mx-auto px-4 md:px-6 flex flex-col gap-3">
        <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-xs text-light-on-surface-variant">
          <a href="{{ route('home') }}" class="hover:text-light-primary">Beranda</a>
          <span>/</span>
          <a href="{{ route('artikel.index') }}" class="hover:text-light-primary">Panduan Wisata</a>
          <span>/</span>
          <span class="text-light-on-surface font-semibold truncate">{{ $activeArticle['title'] }}</span>
        </nav>
        <div class="flex items-center gap-3 text-xs text-light-on-surface-variant">
          <span class="px-2.5 py-0.5 rounded-full bg-light-surface-container-low text-light-primary font-semibold">{{ $activeArticle['category'] }}</span>
          <span>{{ $activeArticle['date'] }}</span>
          <span>·</span>
          <span>{{ $activeArticle['read_time'] }}</span>
        </div>
        <h1 class="font-display text-headline-lg-mobile lg:text-headline-lg text-light-on-surface">{{ $activeArticle['title'] }}</h1>
      </div>
    </section>

    <section class="py-10">
      <div class="max-w-4xl mx-auto px-4 md:px-6 flex flex-col gap-8">
        <div class="rounded-xl overflow-hidden border border-light-outline-variant aspect-[16/9] bg-light-surface-container-low">
          <img src="{{ $activeArticle['image'] }}" alt="{{ $activeArticle['title'] }}" class="w-full h-full object-cover">
        </div>

        @if(!empty($activeArticle['gallery']) && count($activeArticle['gallery']) > 1)
          <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">
            @foreach(array_slice($activeArticle['gallery'], 1) as $gPhoto)
              <div class="rounded-xl overflow-hidden border border-light-outline-variant aspect-[16/10] bg-light-surface-container-low">
                <img src="{{ $gPhoto }}" alt="{{ $activeArticle['title'] }}" loading="lazy" class="w-full h-full object-cover">
              </div>
            @endforeach
          </div>
        @endif

        <div class="bg-light-surface-container-lowest rounded-xl border border-light-outline-variant p-6 md:p-8 space-y-4 font-body text-body-lg text-light-on-surface leading-relaxed">
          @foreach($activeArticle['content'] as $para)
            <p>{{ $para }}</p>
          @endforeach
        </div>

        <div class="bg-light-surface-container-low rounded-xl border border-light-outline-variant p-6 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
          <div>
            <h2 class="font-headline text-headline-sm text-light-on-surface">Siap Menjelajahi Batam?</h2>
            <p class="text-sm text-light-on-surface-variant">Pesan unit pilihan Anda sekarang, gratis antar-jemput Hang Nadim.</p>
          </div>
          <a href="{{ route('booking.index') }}" class="px-5 py-2.5 rounded bg-light-primary text-light-on-primary font-label text-label-lg shrink-0">Pesan Mobil Sekarang</a>
        </div>
      </div>
    </section>
  @else
    <section class="bg-light-surface-container-lowest border-b border-light-outline-variant py-10">
      <div class="max-w-7xl mx-auto px-4 md:px-6 flex flex-col gap-3">
        <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-xs text-light-on-surface-variant">
          <a href="{{ route('home') }}" class="hover:text-light-primary">Beranda</a>
          <span>/</span>
          <span class="text-light-on-surface font-semibold">Panduan Wisata Batam</span>
        </nav>
        <h1 class="font-display text-display-lg-mobile lg:text-headline-lg text-light-on-surface">Artikel &amp; Panduan Wisata Batam</h1>
        <p class="font-body text-body-lg text-light-on-surface-variant max-w-2xl">
          Informasi rute wisata, rekomendasi kuliner seafood, serta tips memilih layanan rental mobil terbaik selama di Batam.
        </p>
      </div>
    </section>

    <section class="py-12">
      <div class="max-w-7xl mx-auto px-4 md:px-6 grid grid-cols-1 md:grid-cols-2 gap-6">
        @foreach($articles as $art)
          <article class="bg-light-surface-container-lowest rounded-xl border border-light-outline-variant overflow-hidden flex flex-col hover:shadow-md transition-shadow">
            <a href="{{ route('artikel.detail', $art['slug']) }}" class="block aspect-[16/9] bg-light-surface-container-low overflow-hidden">
              <img src="{{ $art['image'] }}" alt="{{ $art['title'] }}" loading="lazy" class="w-full h-full object-cover">
            </a>
            <div class="p-6 flex-1 flex flex-col gap-3">
              <div class="flex items-center justify-between text-xs text-light-on-surface-variant">
                <span class="px-2.5 py-0.5 rounded-full bg-light-surface-container-low text-light-primary font-semibold">{{ $art['category'] }}</span>
                <span>{{ $art['date'] }} · {{ $art['read_time'] }}</span>
              </div>
              <h2 class="font-headline text-headline-sm text-light-on-surface">
                <a href="{{ route('artikel.detail', $art['slug']) }}" class="hover:text-light-primary">{{ $art['title'] }}</a>
              </h2>
              <p class="font-body text-body-md text-light-on-surface-variant flex-1">{{ $art['excerpt'] }}</p>
              <a href="{{ route('artikel.detail', $art['slug']) }}" class="inline-flex items-center gap-1 font-label text-label-lg text-light-primary pt-2">
                <span>Baca Selengkapnya</span>
                <span class="material-symbols-outlined text-base">arrow_forward</span>
              </a>
            </div>
          </article>
        @endforeach
      </div>
    </section>
  @endif
@endsection
