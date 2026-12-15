@extends('layouts.app')

@section('title', 'Jadwal & Lokasi Penjemputan — Bintang Rental Mobil Batam')

@section('content')
  <section class="bg-light-surface-container-lowest border-b border-light-outline-variant py-8">
    <div class="max-w-4xl mx-auto px-4 md:px-6 flex flex-col gap-2">
      <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-xs text-light-on-surface-variant">
        <a href="{{ route('home') }}" class="hover:text-light-primary">Beranda</a>
        <span>/</span>
        <a href="{{ route('booking.index') }}" class="hover:text-light-primary">Booking</a>
        <span>/</span>
        <span class="text-light-on-surface font-semibold">Jadwal &amp; Lokasi Jemput</span>
      </nav>
      <h1 class="font-display text-headline-lg-mobile lg:text-headline-lg text-light-on-surface">Atur Jadwal &amp; Titik Jemput di Batam</h1>
      <p class="font-body text-body-md text-light-on-surface-variant">Gratis pengantaran dan penjemputan unit ke Bandara Hang Nadim, Pelabuhan Ferry, serta hotel di pusat kota Batam.</p>
    </div>
  </section>

  <section class="py-10">
    <div class="max-w-4xl mx-auto px-4 md:px-6">
      <form action="{{ route('booking.draft') }}" method="POST" class="bg-light-surface-container-lowest rounded-xl border border-light-outline-variant p-6 md:p-8 flex flex-col gap-6">
        @csrf
        <input type="hidden" name="unit" value="{{ $draft['unit'] ?? 'toyota-avanza-veloz' }}">
        <input type="hidden" name="service" value="{{ $draft['service'] ?? 'Lepas Kunci' }}">

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
          <label class="flex flex-col gap-1.5">
            <span class="font-label text-label-md text-light-on-surface">Titik Penjemputan</span>
            <select name="location" class="w-full rounded border border-light-outline-variant px-3 py-2.5 text-sm">
              @foreach($contact['pickup_points'] as $point)
                <option value="{{ $point }}">{{ $point }}</option>
              @endforeach
            </select>
          </label>

          <label class="flex flex-col gap-1.5">
            <span class="font-label text-label-md text-light-on-surface">Tanggal &amp; Jam Mulai</span>
            <input type="datetime-local" name="date" value="2026-12-12T09:00" class="w-full rounded border border-light-outline-variant px-3 py-2.5 text-sm">
          </label>
        </div>

        <label class="flex flex-col gap-1.5">
          <span class="font-label text-label-md text-light-on-surface">Durasi Sewa</span>
          <select name="duration" class="w-full rounded border border-light-outline-variant px-3 py-2.5 text-sm">
            @foreach($durations as $dur)
              <option value="{{ $dur->label }}" {{ $dur->label === '24 Jam (1 Hari)' ? 'selected' : '' }}>{{ $dur->label }}</option>
            @endforeach
          </select>
        </label>

        <div class="flex justify-end gap-3 pt-2">
          <a href="{{ route('booking.index') }}" class="px-5 py-2.5 rounded bg-light-surface-container-low border border-light-outline-variant font-label text-label-lg">Buka Form Lengkap</a>
          <button type="submit" class="px-6 py-2.5 rounded bg-light-primary text-light-on-primary font-label text-label-lg cursor-pointer">Lanjutkan Booking</button>
        </div>
      </form>
    </div>
  </section>
@endsection
