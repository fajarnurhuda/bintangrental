@extends('layouts.app')

@section('title', 'Kontak & Lokasi Batam — Bintang Rental Mobil Batam')

@section('content')
  <section class="bg-light-surface-container-lowest border-b border-light-outline-variant py-10">
    <div class="max-w-7xl mx-auto px-4 md:px-6 flex flex-col gap-3">
      <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-xs text-light-on-surface-variant">
        <a href="{{ route('home') }}" class="hover:text-light-primary">Beranda</a>
        <span>/</span>
        <span class="text-light-on-surface font-semibold">Kontak &amp; Lokasi</span>
      </nav>
      <h1 class="font-display text-display-lg-mobile lg:text-headline-lg text-light-on-surface">Kontak &amp; Lokasi Garasi Batam</h1>
      <p class="font-body text-body-lg text-light-on-surface-variant max-w-2xl">
        Tim layanan pelanggan kami siap membantu pemesanan unit, informasi rute, maupun penjemputan 24 jam di Bandara Hang Nadim dan pelabuhan Batam.
      </p>
    </div>
  </section>

  <section class="py-12">
    <div class="max-w-7xl mx-auto px-4 md:px-6 grid grid-cols-1 lg:grid-cols-12 gap-8">
      <div class="lg:col-span-5 flex flex-col gap-4">
        <div class="bg-light-surface-container-lowest rounded-xl border border-light-outline-variant p-6 flex items-start gap-4">
          <span class="material-symbols-outlined text-2xl text-light-primary mt-0.5">location_on</span>
          <div>
            <h2 class="font-title text-title-md text-light-on-surface">Alamat Kantor &amp; Garasi</h2>
            <p class="font-body text-body-md text-light-on-surface-variant mt-1">{{ $contact['address'] }}</p>
          </div>
        </div>

        <div class="bg-light-surface-container-lowest rounded-xl border border-light-outline-variant p-6 flex items-start gap-4">
          <span class="material-symbols-outlined text-2xl text-success mt-0.5">call</span>
          <div>
            <h2 class="font-title text-title-md text-light-on-surface">Telepon &amp; WhatsApp 24 Jam</h2>
            <p class="font-mono text-mono-md text-light-on-surface mt-1 tabular-nums">{{ $contact['phone_intl'] }}</p>
            <p class="font-body text-body-md text-light-on-surface-variant mt-1">Email: {{ $contact['email'] }}</p>
          </div>
        </div>

        <div class="bg-light-surface-container-lowest rounded-xl border border-light-outline-variant p-6 flex items-start gap-4">
          <span class="material-symbols-outlined text-2xl text-light-primary mt-0.5">schedule</span>
          <div>
            <h2 class="font-title text-title-md text-light-on-surface">Jam Operasional</h2>
            <p class="font-body text-body-md text-light-on-surface-variant mt-1">{{ $contact['hours'] }}</p>
            <div class="flex flex-wrap items-center gap-2 mt-3">
              <a href="{{ $contact['instagram_url'] ?? 'https://instagram.com/bintangrentalbatam' }}" target="_blank" rel="noopener noreferrer" class="px-3 py-1.5 rounded-full bg-light-surface-container-low border border-light-outline-variant text-xs font-semibold hover:text-light-primary">Instagram</a>
              <a href="{{ $contact['facebook_url'] ?? 'https://facebook.com/bintangrentalbatam' }}" target="_blank" rel="noopener noreferrer" class="px-3 py-1.5 rounded-full bg-light-surface-container-low border border-light-outline-variant text-xs font-semibold hover:text-light-primary">Facebook</a>
              <a href="{{ $contact['tiktok_url'] ?? 'https://tiktok.com/@bintangrentalbatam' }}" target="_blank" rel="noopener noreferrer" class="px-3 py-1.5 rounded-full bg-light-surface-container-low border border-light-outline-variant text-xs font-semibold hover:text-light-primary">TikTok</a>
            </div>
          </div>
        </div>

        <!-- Form Kirim Pesan (tersimpan ke tabel contact_messages) -->
        <div class="bg-light-surface-container-lowest rounded-xl border border-light-outline-variant p-6 flex flex-col gap-4">
          <h2 class="font-headline text-headline-sm text-light-on-surface">Kirim Pertanyaan / Penawaran Korporat</h2>

          @if(session('contact_success'))
            <div class="p-3 rounded-lg bg-success-container text-on-success-container text-xs font-semibold flex items-center gap-2">
              <span class="material-symbols-outlined text-base">check_circle</span>
              <span>{{ session('contact_success') }}</span>
            </div>
          @endif

          <form action="{{ route('kontak.store') }}" method="POST" class="flex flex-col gap-3">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
              <input type="text" name="name" required placeholder="Nama lengkap *" class="rounded border border-light-outline-variant text-sm px-3 py-2">
              <input type="tel" name="phone" required placeholder="Nomor WhatsApp *" class="rounded border border-light-outline-variant text-sm px-3 py-2">
            </div>
            <input type="text" name="subject" placeholder="Subjek (mis: Sewa Bulanan / Wedding)" class="rounded border border-light-outline-variant text-sm px-3 py-2">
            <textarea name="message" rows="3" required placeholder="Tulis pesan Anda..." class="rounded border border-light-outline-variant text-sm px-3 py-2"></textarea>
            <button type="submit" class="py-2.5 rounded bg-light-primary text-light-on-primary hover:bg-light-primary-container font-label text-label-lg cursor-pointer">
              Kirim Pesan ke Admin
            </button>
          </form>
        </div>
      </div>

      <div class="lg:col-span-7 bg-light-surface-container-lowest rounded-xl border border-light-outline-variant overflow-hidden flex flex-col">
        <div class="p-4 border-b border-light-outline-variant flex items-center justify-between">
          <span class="font-title text-title-md text-light-on-surface">Peta Lokasi Batam Centre</span>
          <span class="font-label text-label-md text-light-on-surface-variant">10 menit dari Bandara Hang Nadim</span>
        </div>
        <iframe
          title="Peta Lokasi Bintang Rental Mobil Batam"
          src="{{ $contact['map_embed_url'] ?? 'https://www.google.com/maps?q=Batam+Centre,+Kota+Batam,+Kepulauan+Riau&output=embed' }}"
          class="w-full h-80 lg:h-full min-h-[420px] border-0"
          loading="lazy"
          referrerpolicy="no-referrer-when-downgrade">
        </iframe>
      </div>
    </div>
  </section>
@endsection
