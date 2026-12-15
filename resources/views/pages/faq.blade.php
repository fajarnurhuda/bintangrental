@extends('layouts.app')

@section('title', 'FAQ & Syarat Ketentuan — Bintang Rental Mobil Batam')

@section('content')
  <section class="bg-light-surface-container-lowest border-b border-light-outline-variant py-10">
    <div class="max-w-7xl mx-auto px-4 md:px-6 flex flex-col gap-3">
      <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-xs text-light-on-surface-variant">
        <a href="{{ route('home') }}" class="hover:text-light-primary">Beranda</a>
        <span>/</span>
        <span class="text-light-on-surface font-semibold">FAQ &amp; Syarat Ketentuan</span>
      </nav>
      <h1 class="font-display text-display-lg-mobile lg:text-headline-lg text-light-on-surface">Pertanyaan Umum &amp; Syarat Ketentuan</h1>
      <p class="font-body text-body-lg text-light-on-surface-variant max-w-2xl">
        Semua informasi mengenai dokumen sewa lepas kunci, area pakai Batam &amp; Barelang, ketentuan BBM, serta sistem pembayaran.
      </p>
    </div>
  </section>

  <section class="py-12">
    <div class="max-w-7xl mx-auto px-4 md:px-6 grid grid-cols-1 lg:grid-cols-12 gap-10">
      <!-- FAQ Accordion -->
      <div class="lg:col-span-7 flex flex-col gap-4">
        <h2 class="font-headline text-headline-md text-light-on-surface mb-2">Pertanyaan yang Sering Diajukan (FAQ)</h2>
        @foreach($faqs as $idx => $faq)
          <details class="group bg-light-surface-container-lowest rounded-xl border border-light-outline-variant p-5" {{ $idx === 0 ? 'open' : '' }}>
            <summary class="flex items-center justify-between gap-4 cursor-pointer list-none font-title text-title-md text-light-on-surface">
              <span>{{ $faq['q'] }}</span>
              <span class="material-symbols-outlined text-light-on-surface-variant group-open:rotate-180 transition-transform">expand_more</span>
            </summary>
            <p class="mt-3 pt-3 border-t border-light-outline-variant font-body text-body-md text-light-on-surface-variant">{{ $faq['a'] }}</p>
          </details>
        @endforeach
      </div>

      <!-- Syarat & Ketentuan -->
      <div class="lg:col-span-5 flex flex-col gap-4">
        <h2 class="font-headline text-headline-md text-light-on-surface mb-2">Syarat &amp; Ketentuan Sewa</h2>
        @foreach($terms as $term)
          <div class="bg-light-surface-container-lowest rounded-xl border border-light-outline-variant p-5 flex flex-col gap-3">
            <div class="flex items-center gap-2.5 text-light-primary">
              <span class="material-symbols-outlined text-xl">{{ $term['icon'] }}</span>
              <h3 class="font-title text-title-md text-light-on-surface">{{ $term['title'] }}</h3>
            </div>
            <ul class="space-y-1.5 text-sm text-light-on-surface-variant">
              @foreach($term['items'] as $item)
                <li class="flex items-start gap-2">
                  <span class="material-symbols-outlined text-base text-success mt-0.5">check</span>
                  <span>{{ $item }}</span>
                </li>
              @endforeach
            </ul>
          </div>
        @endforeach
      </div>
    </div>
  </section>
@endsection
