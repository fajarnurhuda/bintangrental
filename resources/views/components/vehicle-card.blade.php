@props(['vehicle', 'mode' => 'self_drive'])

@php
  $supportsSelf = $vehicle['self_drive'];
  $displayPrice = $supportsSelf && $mode === 'self_drive'
      ? $vehicle['price_self_24h']
      : $vehicle['price_driver_12h'];
  $priceLabel = $supportsSelf && $mode === 'self_drive'
      ? 'Lepas kunci / 24 jam'
      : 'Dengan sopir / 12 jam';
@endphp

<article
  class="fleet-card bg-light-surface-container-lowest rounded-lg border border-light-outline-variant overflow-hidden flex flex-col hover:-translate-y-0.5 hover:shadow-md transition-all duration-state-change"
  data-category="{{ $vehicle['category'] }}"
  data-transmission="{{ strtolower($vehicle['transmission_short']) }}"
  data-seats="{{ $vehicle['seats'] }}"
  data-self-drive="{{ $vehicle['self_drive'] ? '1' : '0' }}"
  data-price-self="{{ $vehicle['price_self_24h'] }}"
  data-price-driver="{{ $vehicle['price_driver_12h'] }}"
  data-popularity="{{ $vehicle['bookings_count'] ?? 0 }}"
  data-name="{{ strtolower($vehicle['name']) }}"
>
  <a href="{{ route('armada.detail', $vehicle['slug']) }}" class="relative block aspect-[16/10] bg-light-surface-container-low overflow-hidden">
    <img src="{{ $vehicle['image'] }}" alt="{{ $vehicle['name'] }}" loading="lazy" class="w-full h-full object-cover">
    <div class="absolute top-3 left-3 flex items-center gap-1.5">
      <span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $vehicle['badge_color'] === 'primary' ? 'bg-light-primary text-light-on-primary' : ($vehicle['badge_color'] === 'success' ? 'bg-success text-on-success' : ($vehicle['badge_color'] === 'warning' ? 'bg-warning text-on-warning' : 'bg-light-secondary text-light-on-secondary')) }}">
        {{ $vehicle['badge'] }}
      </span>
    </div>
    <div class="absolute top-3 right-3">
      <span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $vehicle['status'] === 'Tersedia' ? 'bg-success-container text-on-success-container' : 'bg-warning-container text-on-warning-container' }}">
        {{ $vehicle['status'] }}
      </span>
    </div>
  </a>

  <div class="p-5 flex-1 flex flex-col gap-4">
    <div>
      <div class="flex items-center justify-between gap-2">
        <span class="font-label text-label-md text-light-on-surface-variant">{{ $vehicle['category_label'] }} · {{ $vehicle['year'] }}</span>
        <span class="font-label text-label-md text-light-on-surface-variant">{{ $vehicle['self_drive'] ? 'Lepas Kunci / Sopir' : 'Khusus Dengan Sopir' }}</span>
      </div>
      <h3 class="font-headline text-headline-sm text-light-on-surface mt-1">
        <a href="{{ route('armada.detail', $vehicle['slug']) }}" class="hover:text-light-primary transition-colors">{{ $vehicle['name'] }}</a>
      </h3>
    </div>

    <div class="grid grid-cols-3 gap-2 py-2.5 border-y border-light-outline-variant text-xs text-light-on-surface-variant">
      <div class="flex items-center gap-1.5">
        <span class="material-symbols-outlined text-base text-light-primary" aria-hidden="true">group</span>
        <span>{{ $vehicle['seats'] }} Kursi</span>
      </div>
      <div class="flex items-center gap-1.5">
        <span class="material-symbols-outlined text-base text-light-primary" aria-hidden="true">settings</span>
        <span>{{ $vehicle['transmission_short'] }}</span>
      </div>
      <div class="flex items-center gap-1.5">
        <span class="material-symbols-outlined text-base text-light-primary" aria-hidden="true">local_gas_station</span>
        <span>{{ $vehicle['fuel'] }}</span>
      </div>
    </div>

    <div class="mt-auto flex items-end justify-between gap-3">
      <div>
        <p class="price-label font-label text-label-md text-light-on-surface-variant">{{ $priceLabel }}</p>
        <p class="unit-price font-headline text-headline-md text-light-primary tabular-nums">
          Rp {{ number_format($displayPrice, 0, ',', '.') }}
        </p>
      </div>
      <div class="flex items-center gap-2">
        <a href="{{ route('armada.detail', $vehicle['slug']) }}" class="px-3 py-2 rounded bg-light-surface-container-low text-light-on-surface border border-light-outline-variant hover:bg-light-surface-container text-xs font-semibold transition-colors">
          Detail
        </a>
        <a href="{{ route('booking.index', ['unit' => $vehicle['slug']]) }}" class="px-3.5 py-2 rounded bg-light-primary text-light-on-primary hover:bg-light-primary-container text-xs font-semibold transition-colors">
          Pesan
        </a>
      </div>
    </div>
  </div>
</article>
