@extends('layouts.app')

@section('title', 'Konfirmasi Booking & WhatsApp — Bintang Rental Mobil Batam')

@section('content')
  @php
    $waText = $booking['wa_message'] ?? (
      "Halo Bintang Rental Mobil Batam,\n"
      . "Saya telah mengisi form booking:\n"
      . "*Kode Booking:* {$booking['code']}\n"
      . "*Unit:* {$booking['unit_name']}\n"
      . "*Layanan:* {$booking['service']}\n"
      . "*Durasi:* {$booking['duration']}\n"
      . "*Lokasi Jemput:* {$booking['pickup_location']}\n"
      . "*Jadwal:* " . str_replace('T', ' ', $booking['pickup_date']) . "\n"
      . (!empty($booking['flight_number']) ? "*Penerbangan/Kapal:* {$booking['flight_number']}\n" : "")
      . "*Nama:* {$booking['customer_name']}\n"
      . "*No. WA:* {$booking['customer_phone']}\n"
      . "*Estimasi Total:* Rp " . number_format($booking['estimated_total'], 0, ',', '.') . "\n"
      . (!empty($booking['notes']) ? "*Catatan:* {$booking['notes']}" : "")
    );
    $waUrl = $booking['wa_url'] ?? \App\Support\FrontendData::waUrl($waText);
    $autoOpen = !empty($booking['auto_open_wa']);
  @endphp

  <section class="py-12">
    <div class="max-w-2xl mx-auto px-4 md:px-6">
      <div class="bg-light-surface-container-lowest rounded-xl border border-light-outline-variant p-6 md:p-8 flex flex-col gap-6 shadow-sm">
        <div class="flex items-center gap-4 pb-4 border-b border-light-outline-variant">
          <div class="w-12 h-12 rounded-full bg-success-container text-on-success-container flex items-center justify-center shrink-0">
            <span class="material-symbols-outlined text-2xl">check_circle</span>
          </div>
          <div>
            <span class="font-mono text-xs font-semibold text-light-primary">Kode Booking: {{ $booking['code'] }}</span>
            <h1 class="font-headline text-headline-md text-light-on-surface">Booking Berhasil Disimpan</h1>
          </div>
        </div>

        @if($autoOpen)
          <div id="wa-auto-banner" class="p-3.5 rounded-lg bg-success-container/60 border border-success/30 text-xs text-on-success-container flex items-center justify-between gap-3">
            <span class="font-semibold">Membuka WhatsApp otomatis untuk mengirim ringkasan booking Anda...</span>
            <button type="button" onclick="cancelAutoWa()" class="underline font-semibold shrink-0 cursor-pointer">Batal</button>
          </div>
        @endif

        <div class="bg-light-surface-container-low rounded-lg p-5 space-y-2.5 text-sm">
          <div class="flex justify-between gap-4"><span class="text-light-on-surface-variant">Unit Dipilih</span><span class="font-semibold">{{ $booking['unit_name'] }}</span></div>
          <div class="flex justify-between gap-4"><span class="text-light-on-surface-variant">Layanan &amp; Durasi</span><span class="font-semibold">{{ $booking['service'] }} · {{ $booking['duration'] }}</span></div>
          <div class="flex justify-between gap-4"><span class="text-light-on-surface-variant">Lokasi Jemput</span><span class="font-semibold text-right">{{ $booking['pickup_location'] }}</span></div>
          <div class="flex justify-between gap-4"><span class="text-light-on-surface-variant">Jadwal Mulai</span><span class="font-mono font-semibold">{{ str_replace('T', ' ', $booking['pickup_date']) }}</span></div>
          @if(!empty($booking['flight_number']))
            <div class="flex justify-between gap-4"><span class="text-light-on-surface-variant">Penerbangan / Kapal</span><span class="font-semibold">{{ $booking['flight_number'] }}</span></div>
          @endif
          <div class="flex justify-between gap-4"><span class="text-light-on-surface-variant">Nama Pemesan</span><span class="font-semibold">{{ $booking['customer_name'] }} ({{ $booking['customer_phone'] }})</span></div>
          <div class="pt-3 border-t border-light-outline-variant flex justify-between items-baseline">
            <span class="font-semibold text-light-on-surface">Estimasi Total</span>
            <span class="font-headline text-headline-md text-light-primary tabular-nums">Rp {{ number_format($booking['estimated_total'], 0, ',', '.') }}</span>
          </div>
        </div>

        <div class="flex flex-col gap-3">
          <a id="wa-manual-link" href="{{ $waUrl }}" target="_blank" rel="noopener noreferrer" class="w-full inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded bg-success text-on-success hover:opacity-95 font-label text-label-lg transition-opacity">
            <span class="material-symbols-outlined text-title-md">chat</span>
            <span>Kirim &amp; Lanjutkan di WhatsApp</span>
          </a>
          <button type="button" onclick="copyBookingSummary()" class="w-full inline-flex items-center justify-center gap-2 px-6 py-2.5 rounded bg-light-surface-container-low text-light-on-surface border border-light-outline-variant hover:bg-light-surface-container font-label text-label-md cursor-pointer">
            <span class="material-symbols-outlined text-base">content_copy</span>
            <span id="copy-wa-label">Salin Teks Pesan WhatsApp</span>
          </button>
          <a href="{{ route('home') }}" class="w-full inline-flex items-center justify-center px-6 py-3 rounded bg-light-surface-container-lowest text-light-on-surface-variant border border-light-outline-variant hover:bg-light-surface-container-low font-label text-label-lg">
            Kembali ke Beranda
          </a>
        </div>
      </div>
    </div>
  </section>
@endsection

@push('scripts')
<script>
  var waTimer = null;
  var waTargetUrl = @json($waUrl);
  var waSummaryText = @json($waText);

  function cancelAutoWa() {
    if (waTimer) clearTimeout(waTimer);
    var b = document.getElementById('wa-auto-banner');
    if (b) b.classList.add('hidden');
  }

  function copyBookingSummary() {
    if (navigator.clipboard && navigator.clipboard.writeText) {
      navigator.clipboard.writeText(waSummaryText).then(function () {
        document.getElementById('copy-wa-label').textContent = 'Teks Pesan Tersalin!';
      });
    }
  }

  @if($autoOpen)
    waTimer = setTimeout(function () {
      window.open(waTargetUrl, '_blank', 'noopener,noreferrer');
    }, 1500);
  @endif
</script>
@endpush
