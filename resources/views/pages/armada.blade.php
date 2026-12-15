@extends('layouts.app')

@section('title', 'Katalog Armada & Filter Mobil — Bintang Rental Mobil Batam')

@section('content')
  <!-- Header Banner -->
  <section class="bg-light-surface-container-lowest border-b border-light-outline-variant py-10">
    <div class="max-w-7xl mx-auto px-4 md:px-6 flex flex-col gap-3">
      <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-xs text-light-on-surface-variant">
        <a href="{{ route('home') }}" class="hover:text-light-primary">Beranda</a>
        <span>/</span>
        <span class="text-light-on-surface font-semibold">Katalog Armada</span>
      </nav>
      <h1 class="font-display text-display-lg-mobile lg:text-headline-lg text-light-on-surface">Katalog Armada Bintang Rental Batam</h1>
      <p class="font-body text-body-lg text-light-on-surface-variant max-w-2xl">
        Pilih unit sesuai kebutuhan perjalanan Anda di Batam. Gunakan filter tipe, transmisi, atau layanan untuk membandingkan harga secara cepat.
      </p>
    </div>
  </section>

  <!-- Filter & Fleet Grid -->
  <section class="py-10">
    <div class="max-w-7xl mx-auto px-4 md:px-6 flex flex-col gap-8">
      <!-- Search & Filter Bar -->
      <div class="bg-light-surface-container-lowest rounded-lg border border-light-outline-variant p-5 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4 items-end">
        <label class="flex flex-col gap-1.5 lg:col-span-2">
          <span class="font-label text-label-md text-light-on-surface">Cari Nama Mobil</span>
          <div class="relative">
            <span class="material-symbols-outlined text-light-on-surface-variant absolute left-3 top-1/2 -translate-y-1/2 text-lg">search</span>
            <input id="catalog-search" type="text" value="{{ $initialQuery }}" placeholder="Contoh: Avanza, Brio, Hiace, Alphard..." class="w-full pl-10 pr-3 py-2.5 rounded border border-light-outline-variant text-sm focus:border-light-primary focus:ring-1 focus:ring-light-primary">
          </div>
        </label>

        <label class="flex flex-col gap-1.5">
          <span class="font-label text-label-md text-light-on-surface">Kategori Tipe</span>
          <select id="catalog-category" class="w-full py-2.5 px-3 rounded border border-light-outline-variant text-sm focus:border-light-primary focus:ring-1 focus:ring-light-primary">
            <option value="all" {{ $initialCategory === 'all' ? 'selected' : '' }}>Semua Tipe</option>
            <option value="city_car" {{ $initialCategory === 'city_car' ? 'selected' : '' }}>City Car</option>
            <option value="mpv" {{ $initialCategory === 'mpv' ? 'selected' : '' }}>MPV Keluarga</option>
            <option value="suv" {{ $initialCategory === 'suv' ? 'selected' : '' }}>SUV</option>
            <option value="premium" {{ $initialCategory === 'premium' ? 'selected' : '' }}>VIP Luxury</option>
            <option value="van" {{ $initialCategory === 'van' ? 'selected' : '' }}>Minibus / Hiace</option>
          </select>
        </label>

        <label class="flex flex-col gap-1.5">
          <span class="font-label text-label-md text-light-on-surface">Skema Sewa</span>
          <select id="catalog-service" class="w-full py-2.5 px-3 rounded border border-light-outline-variant text-sm focus:border-light-primary focus:ring-1 focus:ring-light-primary">
            <option value="all" {{ $initialService === 'all' ? 'selected' : '' }}>Semua Skema</option>
            <option value="self_drive" {{ $initialService === 'self_drive' ? 'selected' : '' }}>Bisa Lepas Kunci</option>
            <option value="with_driver" {{ $initialService === 'with_driver' ? 'selected' : '' }}>Dengan Sopir</option>
          </select>
        </label>

        <label class="flex flex-col gap-1.5">
          <span class="font-label text-label-md text-light-on-surface">Urutkan Harga</span>
          <select id="catalog-sort" class="w-full py-2.5 px-3 rounded border border-light-outline-variant text-sm focus:border-light-primary focus:ring-1 focus:ring-light-primary">
            <option value="default">Paling Populer</option>
            <option value="price_asc">Harga Terendah</option>
            <option value="price_desc">Harga Tertinggi</option>
          </select>
        </label>
      </div>

      <div class="flex items-center justify-between">
        <p id="catalog-count" class="font-label text-label-lg text-light-on-surface-variant">Menampilkan {{ count($vehicles) }} armada tersedia</p>
        <button type="button" id="reset-filter" class="font-label text-label-md text-light-primary hover:underline cursor-pointer">Reset Filter</button>
      </div>

      <!-- Grid -->
      <div id="catalog-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($vehicles as $vehicle)
          <x-vehicle-card :vehicle="$vehicle" />
        @endforeach
      </div>

      <div id="catalog-empty" class="hidden bg-light-surface-container-lowest rounded-lg border border-light-outline-variant p-10 text-center flex-col items-center gap-3">
        <span class="material-symbols-outlined text-4xl text-light-on-surface-variant">directions_car</span>
        <h3 class="font-headline text-headline-sm text-light-on-surface">Tidak ada unit yang cocok</h3>
        <p class="font-body text-body-md text-light-on-surface-variant">Coba ubah kata kunci pencarian atau reset filter untuk melihat seluruh armada kami.</p>
      </div>
    </div>
  </section>
@endsection

@push('scripts')
<script>
  (function () {
    var searchEl = document.getElementById('catalog-search');
    var catEl = document.getElementById('catalog-category');
    var svcEl = document.getElementById('catalog-service');
    var sortEl = document.getElementById('catalog-sort');
    var grid = document.getElementById('catalog-grid');
    var countEl = document.getElementById('catalog-count');
    var emptyEl = document.getElementById('catalog-empty');
    var resetBtn = document.getElementById('reset-filter');

    function formatRupiah(num) {
      return 'Rp ' + Number(num).toLocaleString('id-ID');
    }

    function applyFilters() {
      var q = (searchEl.value || '').trim().toLowerCase();
      var cat = catEl.value;
      var svc = svcEl.value;
      var sort = sortEl.value;

      var cards = Array.from(grid.querySelectorAll('.fleet-card'));
      var visibleCount = 0;

      cards.forEach(function (card) {
        var name = card.getAttribute('data-name') || '';
        var cardCat = card.getAttribute('data-category');
        var supportsSelf = card.getAttribute('data-self-drive') === '1';

        var matchQ = !q || name.indexOf(q) !== -1;
        var matchCat = cat === 'all' || cardCat === cat;
        var matchSvc = svc === 'all' || (svc === 'self_drive' ? supportsSelf : true);

        var show = matchQ && matchCat && matchSvc;
        card.classList.toggle('hidden', !show);
        if (show) visibleCount++;

        var priceEl = card.querySelector('.unit-price');
        var labelEl = card.querySelector('.price-label');
        if (priceEl && labelEl) {
          var useSelf = svc === 'with_driver' ? false : supportsSelf;
          var p = useSelf ? card.getAttribute('data-price-self') : card.getAttribute('data-price-driver');
          priceEl.textContent = formatRupiah(p);
          labelEl.textContent = useSelf ? 'Lepas kunci / 24 jam' : 'Dengan sopir / 12 jam';
        }
      });

      if (sort !== 'default') {
        cards.sort(function (a, b) {
          var pa = Number(a.getAttribute('data-self-drive') === '1' && svc !== 'with_driver' ? a.getAttribute('data-price-self') : a.getAttribute('data-price-driver'));
          var pb = Number(b.getAttribute('data-self-drive') === '1' && svc !== 'with_driver' ? b.getAttribute('data-price-self') : b.getAttribute('data-price-driver'));
          return sort === 'price_asc' ? pa - pb : pb - pa;
        });
      } else {
        cards.sort(function (a, b) {
          return Number(b.getAttribute('data-popularity') || 0) - Number(a.getAttribute('data-popularity') || 0);
        });
      }
      cards.forEach(function (c) { grid.appendChild(c); });

      countEl.textContent = 'Menampilkan ' + visibleCount + ' armada tersedia';
      emptyEl.classList.toggle('hidden', visibleCount > 0);
      if (visibleCount === 0) emptyEl.classList.add('flex');
      else emptyEl.classList.remove('flex');
    }

    [searchEl, catEl, svcEl, sortEl].forEach(function (el) {
      el.addEventListener('input', applyFilters);
      el.addEventListener('change', applyFilters);
    });

    resetBtn.addEventListener('click', function () {
      searchEl.value = '';
      catEl.value = 'all';
      svcEl.value = 'all';
      sortEl.value = 'default';
      applyFilters();
    });

    applyFilters();
  })();
</script>
@endpush
