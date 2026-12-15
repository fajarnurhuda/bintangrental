@extends('layouts.app')

@section('title', 'Form Booking Mobil Batam — Bintang Rental Mobil Batam')

@section('content')
  <section class="bg-light-surface-container-lowest border-b border-light-outline-variant py-8">
    <div class="max-w-5xl mx-auto px-4 md:px-6 flex flex-col gap-3">
      <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-xs text-light-on-surface-variant">
        <a href="{{ route('home') }}" class="hover:text-light-primary">Beranda</a>
        <span>/</span>
        <span class="text-light-on-surface font-semibold">Form Pemesanan</span>
      </nav>
      <h1 class="font-display text-display-lg-mobile lg:text-headline-lg text-light-on-surface">Formulir Pemesanan Unit</h1>
      <p class="font-body text-body-md text-light-on-surface-variant">Lengkapi 3 langkah singkat di bawah ini untuk menghitung estimasi biaya dan mengirim konfirmasi langsung ke WhatsApp admin.</p>

      <!-- Stepper -->
      <div class="grid grid-cols-3 gap-2 pt-3">
        <button type="button" data-step-tab="1" class="step-tab flex items-center gap-2 p-3 rounded-lg border border-light-primary bg-light-surface-container-low text-left cursor-pointer">
          <span class="w-6 h-6 rounded-full bg-light-primary text-light-on-primary text-xs font-bold flex items-center justify-center shrink-0">1</span>
          <span class="font-label text-xs sm:text-sm font-semibold text-light-on-surface">Layanan &amp; Unit</span>
        </button>
        <button type="button" data-step-tab="2" disabled class="step-tab flex items-center gap-2 p-3 rounded-lg border border-light-outline-variant bg-light-surface-container-lowest text-left opacity-50 cursor-not-allowed">
          <span class="w-6 h-6 rounded-full bg-light-surface-container text-light-on-surface-variant text-xs font-bold flex items-center justify-center shrink-0">2</span>
          <span class="font-label text-xs sm:text-sm font-semibold text-light-on-surface-variant">Jadwal &amp; Lokasi</span>
        </button>
        <button type="button" data-step-tab="3" disabled class="step-tab flex items-center gap-2 p-3 rounded-lg border border-light-outline-variant bg-light-surface-container-lowest text-left opacity-50 cursor-not-allowed">
          <span class="w-6 h-6 rounded-full bg-light-surface-container text-light-on-surface-variant text-xs font-bold flex items-center justify-center shrink-0">3</span>
          <span class="font-label text-xs sm:text-sm font-semibold text-light-on-surface-variant">Data Kontak</span>
        </button>
      </div>
    </div>
  </section>

  <section class="py-10">
    <div class="max-w-5xl mx-auto px-4 md:px-6 grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
      <form id="multi-booking-form" action="{{ route('booking.store') }}" method="POST" class="lg:col-span-8 flex flex-col gap-6">
        @csrf

        @if($errors->any())
          <div class="p-4 rounded-xl bg-light-error-container text-light-on-error-container border border-light-error/30 text-sm flex items-start gap-3">
            <span class="material-symbols-outlined text-xl mt-0.5">event_busy</span>
            <div>
              <p class="font-semibold">Pemesanan Tidak Dapat Diproses</p>
              <p class="text-xs mt-1">{{ $errors->first() }}</p>
            </div>
          </div>
        @endif

        <div id="blocked-warning" class="hidden p-4 rounded-xl bg-warning-container text-on-warning-container border border-warning/30 text-sm flex items-start gap-3">
          <span class="material-symbols-outlined text-xl mt-0.5">event_busy</span>
          <div>
            <p class="font-semibold">Tanggal Tidak Tersedia</p>
            <p id="blocked-warning-text" class="text-xs mt-1"></p>
          </div>
        </div>

        <!-- Step 1: Layanan & Unit -->
        <div id="step-1" class="step-panel bg-light-surface-container-lowest rounded-xl border border-light-outline-variant p-6 flex flex-col gap-5">
          <h2 class="font-headline text-headline-sm text-light-on-surface">Langkah 1: Pilih Layanan &amp; Armada</h2>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <label class="flex flex-col gap-1.5">
              <span class="font-label text-label-md text-light-on-surface">Jenis Layanan *</span>
              <select name="service" id="bk-service" required class="w-full rounded border border-light-outline-variant px-3 py-2.5 text-sm">
                @foreach($services as $svc)
                  <option value="{{ $svc->short_title }}" {{ str_contains(strtolower($selectedService), strtolower($svc->short_title)) ? 'selected' : '' }}>
                    {{ $svc->title }}
                  </option>
                @endforeach
              </select>
            </label>

            <label class="flex flex-col gap-1.5">
              <span class="font-label text-label-md text-light-on-surface">Durasi Sewa *</span>
              <select name="duration" id="bk-duration" required class="w-full rounded border border-light-outline-variant px-3 py-2.5 text-sm">
                @foreach($durations as $dur)
                  <option
                    value="{{ $dur->label }}"
                    data-pkg="{{ $dur->package_code }}"
                    data-mult="{{ $dur->multiplier }}"
                    {{ $selectedDuration === $dur->label ? 'selected' : '' }}
                  >
                    {{ $dur->label }}
                  </option>
                @endforeach
              </select>
            </label>
          </div>

          <label class="flex flex-col gap-1.5">
            <span class="font-label text-label-md text-light-on-surface">Pilih Unit Armada *</span>
            <select name="unit_slug" id="bk-unit" required class="w-full rounded border border-light-outline-variant px-3 py-2.5 text-sm">
              @foreach($vehicles as $v)
                <option
                  value="{{ $v['slug'] }}"
                  data-name="{{ $v['name'] }}"
                  data-self-drive="{{ $v['self_drive'] ? '1' : '0' }}"
                  data-self-12="{{ $v['price_self_12h'] }}"
                  data-self-24="{{ $v['price_self_24h'] }}"
                  data-self-week="{{ $v['price_self_weekly'] }}"
                  data-self-month="{{ $v['price_self_monthly'] }}"
                  data-driver-12="{{ $v['price_driver_12h'] }}"
                  data-driver-24="{{ $v['price_driver_24h'] }}"
                  data-driver-week="{{ $v['price_driver_weekly'] }}"
                  {{ $selectedUnit === $v['slug'] ? 'selected' : '' }}
                >
                  {{ $v['name'] }} ({{ $v['seats'] }} Kursi · {{ $v['transmission_short'] }}) — {{ $v['self_drive'] ? 'Mulai Rp ' . number_format($v['price_self_24h'], 0, ',', '.') : 'Sopir Rp ' . number_format($v['price_driver_12h'], 0, ',', '.') }}
                </option>
              @endforeach
            </select>
          </label>

          <div class="flex justify-end pt-2">
            <button type="button" onclick="goToStep(2)" class="inline-flex items-center gap-2 px-5 py-2.5 rounded bg-light-primary text-light-on-primary hover:bg-light-primary-container font-label text-label-lg cursor-pointer">
              <span>Lanjut ke Jadwal &amp; Lokasi</span>
              <span class="material-symbols-outlined text-base">arrow_forward</span>
            </button>
          </div>
        </div>

        <!-- Step 2: Jadwal & Lokasi -->
        <div id="step-2" class="step-panel hidden bg-light-surface-container-lowest rounded-xl border border-light-outline-variant p-6 flex flex-col gap-5">
          <h2 class="font-headline text-headline-sm text-light-on-surface">Langkah 2: Jadwal &amp; Lokasi Penjemputan</h2>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <label class="flex flex-col gap-1.5">
              <span class="font-label text-label-md text-light-on-surface">Lokasi Penjemputan *</span>
              <select name="pickup_location" id="bk-location" required class="w-full rounded border border-light-outline-variant px-3 py-2.5 text-sm">
                @foreach($contact['pickup_points'] as $point)
                  <option value="{{ $point }}" {{ $selectedLocation === $point ? 'selected' : '' }}>{{ $point }}</option>
                @endforeach
              </select>
            </label>

            <label class="flex flex-col gap-1.5">
              <span class="font-label text-label-md text-light-on-surface">Tanggal &amp; Jam Mulai *</span>
              <input type="datetime-local" name="pickup_date" id="bk-date" value="{{ $selectedDate }}" required class="w-full rounded border border-light-outline-variant px-3 py-2.5 text-sm">
            </label>
          </div>

          <label class="flex flex-col gap-1.5">
            <span class="font-label text-label-md text-light-on-surface">Nomor Penerbangan / Jadwal Kapal Ferry *</span>
            <input type="text" name="flight_number" id="bk-flight" required placeholder="Contoh: Lion Air JT 372 / Ferry BatamFast 10:30" class="w-full rounded border border-light-outline-variant px-3 py-2.5 text-sm">
          </label>

          <div class="flex justify-between pt-2">
            <button type="button" onclick="goToStep(1)" class="px-4 py-2.5 rounded bg-light-surface-container-low text-light-on-surface border border-light-outline-variant font-label text-label-lg cursor-pointer">Kembali</button>
            <button type="button" onclick="goToStep(3)" class="inline-flex items-center gap-2 px-5 py-2.5 rounded bg-light-primary text-light-on-primary hover:bg-light-primary-container font-label text-label-lg cursor-pointer">
              <span>Lanjut ke Data Kontak</span>
              <span class="material-symbols-outlined text-base">arrow_forward</span>
            </button>
          </div>
        </div>

        <!-- Step 3: Data Kontak -->
        <div id="step-3" class="step-panel hidden bg-light-surface-container-lowest rounded-xl border border-light-outline-variant p-6 flex flex-col gap-5">
          <h2 class="font-headline text-headline-sm text-light-on-surface">Langkah 3: Data Kontak Pemesan</h2>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <label class="flex flex-col gap-1.5">
              <span class="font-label text-label-md text-light-on-surface">Nama Lengkap *</span>
              <input type="text" name="customer_name" id="bk-name" required placeholder="Masukkan nama sesuai KTP" class="w-full rounded border border-light-outline-variant px-3 py-2.5 text-sm">
            </label>

            <label class="flex flex-col gap-1.5">
              <span class="font-label text-label-md text-light-on-surface">Nomor WhatsApp Aktif *</span>
              <input type="tel" name="customer_phone" id="bk-phone" required placeholder="0812xxxxxxxx" class="w-full rounded border border-light-outline-variant px-3 py-2.5 text-sm">
            </label>
          </div>

          <label class="flex flex-col gap-1.5">
            <span class="font-label text-label-md text-light-on-surface">Email (untuk salinan invoice) *</span>
            <input type="email" name="customer_email" id="bk-email" required placeholder="nama@email.com" class="w-full rounded border border-light-outline-variant px-3 py-2.5 text-sm">
          </label>

          <label class="flex flex-col gap-1.5">
            <span class="font-label text-label-md text-light-on-surface">Catatan Tambahan (Alamat Hotel / Kursi Bayi / dll) *</span>
            <textarea name="notes" id="bk-notes" rows="3" required placeholder="Contoh: Antar ke Hotel Aston Nagoya, butuh 1 kursi anak" class="w-full rounded border border-light-outline-variant px-3 py-2.5 text-sm"></textarea>
          </label>

          <div class="p-4 rounded-lg bg-light-surface-container-low border border-light-outline-variant text-xs text-light-on-surface-variant">
            <strong class="text-light-on-surface">Catatan Lepas Kunci:</strong> Foto e-KTP &amp; SIM A cukup dikirimkan melalui WhatsApp setelah Anda menekan tombol konfirmasi di bawah ini.
          </div>

          <div class="flex justify-between pt-2">
            <button type="button" onclick="goToStep(2)" class="px-4 py-2.5 rounded bg-light-surface-container-low text-light-on-surface border border-light-outline-variant font-label text-label-lg cursor-pointer">Kembali</button>
            <button type="submit" id="bk-submit-btn" class="inline-flex items-center gap-2 px-6 py-3 rounded bg-success text-on-success hover:opacity-95 font-label text-label-lg cursor-pointer">
              <span class="material-symbols-outlined text-title-md">check_circle</span>
              <span>Buat Booking &amp; Lanjut WhatsApp</span>
            </button>
          </div>
        </div>
      </form>

      <!-- Live Summary Sidebar -->
      <aside class="lg:col-span-4 lg:sticky lg:top-24 bg-light-surface-container-lowest rounded-xl border border-light-outline-variant p-6 flex flex-col gap-4">
        <h3 class="font-headline text-headline-sm text-light-on-surface pb-3 border-b border-light-outline-variant">Ringkasan Estimasi</h3>

        <div class="space-y-2.5 text-sm">
          <div class="flex justify-between gap-2"><span class="text-light-on-surface-variant">Unit:</span><span id="sum-unit" class="font-semibold text-right">-</span></div>
          <div class="flex justify-between gap-2"><span class="text-light-on-surface-variant">Layanan:</span><span id="sum-service" class="font-semibold text-right">-</span></div>
          <div class="flex justify-between gap-2"><span class="text-light-on-surface-variant">Durasi:</span><span id="sum-duration" class="font-semibold text-right">-</span></div>
          <div class="flex justify-between gap-2"><span class="text-light-on-surface-variant">Jemput:</span><span id="sum-location" class="font-semibold text-right">-</span></div>
        </div>

        <div class="pt-4 border-t border-light-outline-variant flex items-baseline justify-between">
          <span class="font-label text-label-md text-light-on-surface-variant">Estimasi Total</span>
          <span id="sum-total" class="font-headline text-headline-md text-light-primary tabular-nums">Rp 350.000</span>
        </div>

        <p class="text-xs text-light-on-surface-variant">Harga final akan dikonfirmasi admin via WhatsApp sebelum pembayaran DP.</p>
      </aside>
    </div>
  </section>
@endsection

@push('scripts')
<script>
  (function () {
    var svcEl = document.getElementById('bk-service');
    var durEl = document.getElementById('bk-duration');
    var unitEl = document.getElementById('bk-unit');
    var locEl = document.getElementById('bk-location');
    var dateEl = document.getElementById('bk-date');
    var blockedBySlug = @json($blockedBySlug ?? []);

    function checkBlockedDate() {
      var slug = unitEl.value;
      var blocks = blockedBySlug[slug] || [];
      var warningBox = document.getElementById('blocked-warning');
      var warningText = document.getElementById('blocked-warning-text');
      var submitBtn = document.getElementById('bk-submit-btn');

      if (!dateEl || !dateEl.value || blocks.length === 0) {
        warningBox.classList.add('hidden');
        if (submitBtn) submitBtn.disabled = false;
        return;
      }

      var startStr = dateEl.value.slice(0, 10);
      var durText = (durEl.value || '').toLowerCase();
      var days = 1;
      var m = durText.match(/(\d+)\s*hari/);
      if (m) days = Math.max(1, Number(m[1]));
      else if (durText.indexOf('minggu') !== -1) days = 7;
      else if (durText.indexOf('bulan') !== -1) days = 30;

      var endDt = new Date(startStr + 'T00:00:00');
      endDt.setDate(endDt.getDate() + Math.max(0, days - 1));
      var endStr = endDt.toISOString().slice(0, 10);

      var conflict = blocks.find(function (b) {
        return b.start <= endStr && b.end >= startStr;
      });

      if (conflict) {
        warningText.textContent = 'Unit yang dipilih sedang diblokir pada ' + conflict.start + ' s/d ' + conflict.end + ' (' + conflict.reason + '). Silakan pilih tanggal atau unit lain.';
        warningBox.classList.remove('hidden');
        if (submitBtn) {
          submitBtn.disabled = true;
          submitBtn.classList.add('opacity-50', 'cursor-not-allowed');
        }
      } else {
        warningBox.classList.add('hidden');
        if (submitBtn) {
          submitBtn.disabled = false;
          submitBtn.classList.remove('opacity-50', 'cursor-not-allowed');
        }
      }
    }

    function formatRupiah(num) {
      return 'Rp ' + Number(num).toLocaleString('id-ID');
    }

    function updateSummary() {
      var opt = unitEl.options[unitEl.selectedIndex];
      var svc = svcEl.value;
      var dur = durEl.value;
      var supportsSelf = opt.getAttribute('data-self-drive') === '1';

      if (svc === 'Lepas Kunci' && !supportsSelf) {
        svc = 'Dengan Sopir';
        svcEl.value = 'Dengan Sopir';
      }

      var durOpt = durEl.options[durEl.selectedIndex];
      var pkg = durOpt ? (durOpt.getAttribute('data-pkg') || '24h') : '24h';
      var mult = durOpt ? Number(durOpt.getAttribute('data-mult') || 1) : 1;

      var isSelf = svc === 'Lepas Kunci';
      var total = 0;

      if (pkg === '12h') {
        total = Number(isSelf ? opt.getAttribute('data-self-12') : opt.getAttribute('data-driver-12')) * mult;
      } else if (pkg === '24h') {
        total = Number(isSelf ? opt.getAttribute('data-self-24') : opt.getAttribute('data-driver-24')) * mult;
      } else if (pkg === 'weekly') {
        total = Number(isSelf ? opt.getAttribute('data-self-week') : opt.getAttribute('data-driver-week')) * mult;
      } else {
        var monthly = Number(opt.getAttribute('data-self-month'));
        total = (monthly > 0 ? monthly : Number(opt.getAttribute('data-driver-week')) * 4) * mult;
      }

      document.getElementById('sum-unit').textContent = opt.getAttribute('data-name');
      document.getElementById('sum-service').textContent = svc;
      document.getElementById('sum-duration').textContent = dur;
      document.getElementById('sum-location').textContent = locEl.value;
      document.getElementById('sum-total').textContent = formatRupiah(total);
      checkBlockedDate();
    }

    var currentStep = 1;
    var maxUnlockedStep = 1;

    function validateStep(stepNum, report) {
      var panel = document.getElementById('step-' + stepNum);
      if (!panel) return true;
      var fields = panel.querySelectorAll('input, select, textarea');
      for (var i = 0; i < fields.length; i++) {
        var el = fields[i];
        var val = (el.value || '').trim();
        if (val === '' || !el.checkValidity()) {
          if (report) {
            el.focus();
            el.reportValidity();
          }
          return false;
        }
      }
      if (stepNum === 2) {
        var warningBox = document.getElementById('blocked-warning');
        if (warningBox && !warningBox.classList.contains('hidden')) {
          if (report && dateEl) {
            dateEl.focus();
          }
          return false;
        }
      }
      return true;
    }

    function isStepAccessible(targetStep) {
      if (targetStep <= 1) return true;
      if (targetStep > maxUnlockedStep) return false;
      for (var s = 1; s < targetStep; s++) {
        if (!validateStep(s, false)) return false;
      }
      return true;
    }

    function refreshStepTabs() {
      document.querySelectorAll('.step-tab').forEach(function (tab) {
        var tStep = Number(tab.getAttribute('data-step-tab'));
        var badge = tab.querySelector('span:first-child');
        var label = tab.querySelector('span:last-child');
        var accessible = isStepAccessible(tStep);
        tab.disabled = !accessible;

        if (tStep === currentStep) {
          tab.className = 'step-tab flex items-center gap-2 p-3 rounded-lg border border-light-primary bg-light-surface-container-low text-left cursor-pointer';
          badge.className = 'w-6 h-6 rounded-full bg-light-primary text-light-on-primary text-xs font-bold flex items-center justify-center shrink-0';
          label.className = 'font-label text-xs sm:text-sm font-semibold text-light-on-surface';
        } else if (accessible) {
          tab.className = 'step-tab flex items-center gap-2 p-3 rounded-lg border border-light-outline-variant bg-light-surface-container-lowest text-left cursor-pointer hover:border-light-primary/60';
          badge.className = 'w-6 h-6 rounded-full bg-light-surface-container text-light-on-surface-variant text-xs font-bold flex items-center justify-center shrink-0';
          label.className = 'font-label text-xs sm:text-sm font-semibold text-light-on-surface-variant';
        } else {
          tab.className = 'step-tab flex items-center gap-2 p-3 rounded-lg border border-light-outline-variant bg-light-surface-container-lowest text-left opacity-50 cursor-not-allowed';
          badge.className = 'w-6 h-6 rounded-full bg-light-surface-container text-light-on-surface-variant text-xs font-bold flex items-center justify-center shrink-0';
          label.className = 'font-label text-xs sm:text-sm font-semibold text-light-on-surface-variant';
        }
      });
    }

    window.goToStep = function (step) {
      if (step > currentStep) {
        for (var s = currentStep; s < step; s++) {
          if (!validateStep(s, true)) {
            refreshStepTabs();
            return;
          }
        }
        if (step > maxUnlockedStep) {
          maxUnlockedStep = step;
        }
      }

      if (!isStepAccessible(step)) {
        refreshStepTabs();
        return;
      }

      currentStep = step;
      document.querySelectorAll('.step-panel').forEach(function (p) { p.classList.add('hidden'); });
      document.getElementById('step-' + step).classList.remove('hidden');
      refreshStepTabs();
      window.scrollTo({ top: 0, behavior: 'smooth' });
    };

    document.querySelectorAll('.step-tab').forEach(function (tab) {
      tab.addEventListener('click', function () {
        var target = Number(tab.getAttribute('data-step-tab'));
        if (!isStepAccessible(target)) return;
        goToStep(target);
      });
    });

    var formEl = document.getElementById('multi-booking-form');
    if (formEl) {
      formEl.querySelectorAll('input, select, textarea').forEach(function (el) {
        el.addEventListener('input', refreshStepTabs);
        el.addEventListener('change', refreshStepTabs);
      });
      formEl.addEventListener('submit', function (e) {
        for (var s = 1; s <= 3; s++) {
          if (!validateStep(s, false)) {
            e.preventDefault();
            currentStep = s;
            document.querySelectorAll('.step-panel').forEach(function (p) { p.classList.add('hidden'); });
            document.getElementById('step-' + s).classList.remove('hidden');
            refreshStepTabs();
            validateStep(s, true);
            return;
          }
        }
      });
    }

    [svcEl, durEl, unitEl, locEl, dateEl].forEach(function (el) {
      if (el) el.addEventListener('change', updateSummary);
    });
    updateSummary();
    refreshStepTabs();
  })();
</script>
@endpush
