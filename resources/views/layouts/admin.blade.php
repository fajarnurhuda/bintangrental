<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', 'Panel Admin — Bintang Rental Mobil Batam')</title>
  @php
    $siteLogo = \App\Support\FrontendData::contact()['logo'];
  @endphp
  <link rel="icon" type="image/jpeg" href="{{ $siteLogo }}?v=3">
  <link rel="shortcut icon" type="image/jpeg" href="{{ $siteLogo }}?v=3">
  <link rel="apple-touch-icon" href="{{ $siteLogo }}?v=3">
  <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
  <script>
    globalThis.tailwind = globalThis.tailwind || {};
    globalThis.tailwind.config = {
      theme: {
        extend: {
          colors: {
            'brand-red': '#C81912',
            'success': '#15803D',
            'on-success': '#FFFFFF',
            'success-container': '#DCFCE7',
            'on-success-container': '#14532D',
            'warning': '#B45309',
            'on-warning': '#FFFFFF',
            'warning-container': '#FEF3C7',
            'on-warning-container': '#78350F',
            'light-primary': '#A00003',
            'light-on-primary': '#FFFFFF',
            'light-primary-container': '#C81912',
            'light-secondary': '#2C3137',
            'light-tertiary': '#004AA0',
            'light-error': '#BA1A1A',
            'light-error-container': '#FFDAD6',
            'light-on-error-container': '#93000A',
            'light-surface': '#F8F9FF',
            'light-surface-container-lowest': '#FFFFFF',
            'light-surface-container-low': '#F0F3FD',
            'light-surface-container': '#EBEEF7',
            'light-on-surface': '#181C22',
            'light-on-surface-variant': '#43474E',
            'light-outline-variant': '#C3C6CF',
            'light-inverse-surface': '#181C22',
          },
          fontFamily: {
            'display': ['"Red Hat Text"', 'sans-serif'],
            'headline': ['"Red Hat Text"', 'sans-serif'],
            'title': ['"Red Hat Text"', 'sans-serif'],
            'body': ['"Instrument Sans"', 'sans-serif'],
            'label': ['"Instrument Sans"', 'sans-serif'],
            'mono': ['"Spline Sans Mono"', 'monospace'],
          },
        },
      },
    };
  </script>
  <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&family=Red+Hat+Text:wght@600;700&family=Spline+Sans+Mono:wght@600&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">
  <style>
    .material-symbols-outlined {
      display: inline-block; width: 1em; height: 1em; line-height: 1 !important;
      overflow: hidden; white-space: nowrap; vertical-align: middle;
    }
  </style>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css">
  <script src="https://cdn.jsdelivr.net/npm/toastify-js"></script>
</head>
<body class="bg-light-surface text-light-on-surface font-body antialiased">
  <div class="min-h-screen flex flex-col lg:flex-row">
    <!-- Sidebar -->
    <aside class="w-full lg:w-64 shrink-0 bg-light-surface-container-lowest border-b lg:border-b-0 lg:border-r border-light-outline-variant flex flex-col">
      <div class="p-4 border-b border-light-outline-variant flex items-center justify-between">
        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3">
          <img src="{{ $siteLogo }}" alt="Logo Bintang Rental" class="h-10 w-auto object-contain rounded-sm">
          <div>
            <div class="flex items-center gap-1.5">
              <p class="font-headline font-bold text-sm text-light-on-surface">Panel Admin</p>
              <span class="px-1.5 py-0.5 rounded-full bg-light-primary/10 text-light-primary text-[10px] font-semibold">Live DB</span>
            </div>
            <p class="font-label text-xs text-light-on-surface-variant">Bintang Rental Batam</p>
          </div>
        </a>
        <button type="button" id="admin-nav-toggle" class="lg:hidden p-2 rounded bg-light-surface-container-low border border-light-outline-variant">
          <span class="material-symbols-outlined">menu</span>
        </button>
      </div>

      <nav id="admin-nav" class="hidden lg:flex flex-col gap-1 p-3 flex-1">
        @php
          $navItems = [
            ['route' => 'admin.dashboard', 'icon' => 'dashboard', 'label' => 'Dashboard & Booking'],
            ['route' => 'admin.armada', 'icon' => 'directions_car', 'label' => 'Master Armada & Galeri'],
            ['route' => 'admin.harga', 'icon' => 'payments', 'label' => 'Master Daftar Harga'],
            ['route' => 'admin.layanan', 'icon' => 'home_repair_service', 'label' => 'Master Layanan'],
            ['route' => 'admin.durasi', 'icon' => 'schedule', 'label' => 'Master Durasi Sewa'],
            ['route' => 'admin.blokir', 'icon' => 'event_busy', 'label' => 'Blokir Tanggal'],
            ['route' => 'admin.konten', 'icon' => 'article', 'label' => 'Wisata & Testimoni'],
            ['route' => 'admin.faq', 'icon' => 'help', 'label' => 'Master FAQ & Syarat'],
            ['route' => 'admin.kontak', 'icon' => 'location_on', 'label' => 'Kontak, Lokasi & Pesan'],
            ['route' => 'admin.beranda', 'icon' => 'web', 'label' => 'Statistik & Keunggulan'],
            ['route' => 'admin.log', 'icon' => 'history', 'label' => 'Log Aktivitas'],
          ];
        @endphp
        @foreach($navItems as $item)
          <a href="{{ route($item['route']) }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-semibold transition-colors {{ request()->routeIs($item['route']) ? 'bg-light-primary text-light-on-primary' : 'text-light-on-surface-variant hover:bg-light-surface-container-low hover:text-light-on-surface' }}">
            <span class="material-symbols-outlined text-lg">{{ $item['icon'] }}</span>
            <span>{{ $item['label'] }}</span>
          </a>
        @endforeach
      </nav>
    </aside>

    <!-- Main Content -->
    <div class="flex-1 flex flex-col min-w-0">
      <header class="sticky top-0 z-20 bg-light-surface-container-lowest border-b border-light-outline-variant px-4 md:px-8 py-4 flex items-center justify-between gap-4">
        <div>
          <h1 class="font-headline font-bold text-xl text-light-on-surface">@yield('page_title', 'Dashboard Admin')</h1>
          <p class="text-xs text-light-on-surface-variant">@yield('page_subtitle', 'Kelola armada, harga, jadwal, dan pesanan masuk Bintang Rental Mobil Batam')</p>
        </div>
        <div class="flex items-center gap-2 sm:gap-3 shrink-0">
          <a href="{{ route('home') }}" target="_blank" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-light-outline-variant bg-light-surface-container-lowest hover:bg-light-surface-container-low text-xs font-semibold text-light-on-surface-variant transition-colors" title="Lihat Website">
            <span class="material-symbols-outlined text-base">open_in_new</span>
            <span class="hidden md:inline">Lihat Website</span>
          </a>
          <span class="hidden sm:inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-light-surface-container-low border border-light-outline-variant text-xs font-semibold text-light-on-surface">
            <span class="material-symbols-outlined text-base text-success">verified_user</span>
            <span>{{ auth()->user()->name ?? 'Admin Batam Centre' }}</span>
          </span>
          <form action="{{ route('admin.logout') }}" method="POST" class="m-0">
            @csrf
            <button type="submit" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-light-error/30 bg-light-error-container/30 hover:bg-light-error-container/60 text-xs font-semibold text-light-error transition-colors cursor-pointer" title="Keluar">
              <span class="material-symbols-outlined text-base">logout</span>
              <span class="hidden sm:inline">Keluar</span>
            </button>
          </form>
        </div>
      </header>

      <main class="flex-1 p-4 md:p-8">
        @if(session('success'))
          <div class="mb-6 p-4 rounded-lg bg-success-container text-on-success-container border border-success/30 flex items-center gap-2 text-sm font-semibold">
            <span class="material-symbols-outlined">check_circle</span>
            <span>{{ session('success') }}</span>
          </div>
        @endif
        @if(session('error'))
          <div class="mb-6 p-4 rounded-lg bg-light-error-container text-light-on-error-container border border-light-error/30 flex items-center gap-2 text-sm font-semibold">
            <span class="material-symbols-outlined">error</span>
            <span>{{ session('error') }}</span>
          </div>
        @endif
        @if($errors->any())
          <div class="mb-6 p-4 rounded-lg bg-light-error-container text-light-on-error-container border border-light-error/30 text-sm">
            <p class="font-semibold mb-1">Terjadi kesalahan input:</p>
            <ul class="list-disc list-inside text-xs">
              @foreach($errors->all() as $err)
                <li>{{ $err }}</li>
              @endforeach
            </ul>
          </div>
        @endif
        @yield('content')
      </main>
    </div>
  </div>

  <!-- Custom Delete Confirmation Modal (pengganti SweetAlert) -->
  <div id="admin-confirm-modal" class="hidden fixed inset-0 z-50 bg-light-inverse-surface/60 flex items-center justify-center p-4" role="dialog" aria-modal="true">
    <div class="bg-light-surface-container-lowest rounded-xl border border-light-outline-variant shadow-xl max-w-sm w-full p-6 flex flex-col gap-4">
      <div class="flex items-start gap-3">
        <div class="w-10 h-10 rounded-full bg-light-error-container text-light-on-error-container flex items-center justify-center shrink-0">
          <span class="material-symbols-outlined text-xl">warning</span>
        </div>
        <div>
          <h3 class="font-headline font-bold text-base text-light-on-surface">Konfirmasi Hapus</h3>
          <p id="admin-confirm-text" class="text-xs text-light-on-surface-variant mt-1">Apakah Anda yakin ingin menghapus data ini?</p>
        </div>
      </div>
      <div class="flex justify-end gap-2 pt-2 border-t border-light-outline-variant">
        <button type="button" id="admin-confirm-cancel" class="px-4 py-2 rounded bg-light-surface-container-low border border-light-outline-variant text-xs font-semibold cursor-pointer">Batal</button>
        <button type="button" id="admin-confirm-yes" class="px-4 py-2 rounded bg-light-error text-white text-xs font-semibold cursor-pointer">Ya, Hapus</button>
      </div>
    </div>
  </div>

  <script>
    (function () {
      var btn = document.getElementById('admin-nav-toggle');
      var nav = document.getElementById('admin-nav');
      if (btn && nav) {
        btn.addEventListener('click', function () {
          nav.classList.toggle('hidden');
          nav.classList.toggle('flex');
        });
      }

      // Custom Confirmation Modal untuk semua form dengan data-confirm
      var pendingDeleteForm = null;
      var confirmModal = document.getElementById('admin-confirm-modal');
      var confirmText = document.getElementById('admin-confirm-text');
      var confirmYes = document.getElementById('admin-confirm-yes');
      var confirmCancel = document.getElementById('admin-confirm-cancel');

      document.addEventListener('submit', function (e) {
        var form = e.target;
        var msg = form.getAttribute('data-confirm');
        if (!msg || form.dataset.confirmed === '1') return;

        e.preventDefault();
        pendingDeleteForm = form;
        confirmText.textContent = msg;
        confirmModal.classList.remove('hidden');
      });

      if (confirmCancel) {
        confirmCancel.addEventListener('click', function () {
          pendingDeleteForm = null;
          confirmModal.classList.add('hidden');
        });
      }

      if (confirmYes) {
        confirmYes.addEventListener('click', function () {
          if (pendingDeleteForm) {
            pendingDeleteForm.dataset.confirmed = '1';
            pendingDeleteForm.submit();
          }
          confirmModal.classList.add('hidden');
        });
      }

      function showAdminToast(message, bgColor) {
        if (typeof Toastify === 'undefined') return;
        Toastify({
          text: message,
          duration: 3500,
          close: true,
          gravity: 'top',
          position: 'right',
          stopOnFocus: true,
          style: {
            background: bgColor,
            color: '#FFFFFF',
            borderRadius: '10px',
            fontSize: '13px',
            fontWeight: '600',
            padding: '12px 18px',
            boxShadow: '0 8px 24px -4px rgba(24, 28, 34, 0.22)'
          }
        }).showToast();
      }

      @if(session('success'))
        (function () {
          var msg = @json(session('success'));
          var lower = msg.toLowerCase();
          var color = '#15803D'; // Hijau (Tambah / Simpan baru)
          if (lower.indexOf('dihapus') !== -1 || lower.indexOf('hapus') !== -1) {
            color = '#BA1A1A'; // Merah (Hapus)
          } else if (lower.indexOf('diperbarui') !== -1 || lower.indexOf('update') !== -1 || lower.indexOf('ubah') !== -1) {
            color = '#D97706'; // Kuning (Edit / Update)
          }
          showAdminToast(msg, color);
        })();
      @endif

      @if(session('error'))
        showAdminToast(@json(session('error')), '#BA1A1A');
      @endif

      @if($errors->any())
        showAdminToast(@json(implode(' | ', $errors->all())), '#BA1A1A');
      @endif
    })();
  </script>
  @stack('scripts')
</body>
</html>
