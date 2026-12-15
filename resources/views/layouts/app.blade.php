<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Bintang Rental Mobil Batam — Sewa Mobil Lepas Kunci & Dengan Sopir')</title>
    @php
        $contact = \App\Support\FrontendData::contact();
    @endphp
    <link rel="icon" type="image/jpeg" href="{{ $contact['logo'] }}?v=2">
    <link rel="shortcut icon" type="image/jpeg" href="{{ $contact['logo'] }}?v=2">
    <link rel="apple-touch-icon" href="{{ $contact['logo'] }}?v=2">
    <meta name="description" content="@yield('meta_description', 'Sewa mobil di Batam lepas kunci dan dengan sopir berpengalaman. Gratis antar-jemput Bandara Hang Nadim dan pelabuhan utama di Batam.')">
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <script id="tailwind-config">
        globalThis.tailwind = globalThis.tailwind || {};
        globalThis.tailwind.config = {
            darkMode: 'class',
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
                        'light-on-primary-container': '#FFFFFF',
                        'light-secondary': '#2C3137',
                        'light-on-secondary': '#FFFFFF',
                        'light-secondary-container': '#EBEEF7',
                        'light-on-secondary-container': '#181C22',
                        'light-tertiary': '#004AA0',
                        'light-on-tertiary': '#FFFFFF',
                        'light-error': '#BA1A1A',
                        'light-on-error': '#FFFFFF',
                        'light-error-container': '#FFDAD6',
                        'light-on-error-container': '#93000A',
                        'light-background': '#F8F9FF',
                        'light-on-background': '#181C22',
                        'light-surface': '#F8F9FF',
                        'light-surface-dim': '#D7DAE3',
                        'light-surface-bright': '#FFFFFF',
                        'light-surface-container-lowest': '#FFFFFF',
                        'light-surface-container-low': '#F0F3FD',
                        'light-surface-container': '#EBEEF7',
                        'light-surface-container-high': '#E5E8F1',
                        'light-surface-container-highest': '#DFE2EB',
                        'light-on-surface': '#181C22',
                        'light-surface-variant': '#DFE2EB',
                        'light-on-surface-variant': '#43474E',
                        'light-outline': '#73777F',
                        'light-outline-variant': '#C3C6CF',
                        'light-inverse-surface': '#181C22',
                        'light-inverse-on-surface': '#F0F3FD',
                        'light-inverse-primary': '#FFB4A9',
                    },
                    borderRadius: {
                        'sm': '6px',
                        'DEFAULT': '8px',
                        'md': '12px',
                        'lg': '16px',
                        'xl': '24px',
                        'full': '9999px',
                    },
                    spacing: {
                        'gutter-xs': '4px',
                        'gutter-sm': '8px',
                        'gutter-md': '16px',
                        'gutter-lg': '24px',
                        'gutter-xl': '32px',
                        'section': '64px',
                        'page-margin': '24px',
                    },
                    fontFamily: {
                        'display': ['"Red Hat Text"', 'sans-serif'],
                        'headline': ['"Red Hat Text"', 'sans-serif'],
                        'title': ['"Red Hat Text"', 'sans-serif'],
                        'body': ['"Instrument Sans"', 'sans-serif'],
                        'label': ['"Instrument Sans"', 'sans-serif'],
                        'mono': ['"Spline Sans Mono"', 'monospace'],
                    },
                    fontSize: {
                        'display-lg': ['48px', {
                            lineHeight: '56px',
                            letterSpacing: '-0.75px',
                            fontWeight: '700'
                        }],
                        'display-lg-mobile': ['32px', {
                            lineHeight: '38px',
                            letterSpacing: '-0.5px',
                            fontWeight: '700'
                        }],
                        'headline-lg': ['36px', {
                            lineHeight: '44px',
                            letterSpacing: '-0.5px',
                            fontWeight: '700'
                        }],
                        'headline-lg-mobile': ['26px', {
                            lineHeight: '32px',
                            letterSpacing: '-0.25px',
                            fontWeight: '700'
                        }],
                        'headline-md': ['24px', {
                            lineHeight: '32px',
                            letterSpacing: '-0.25px',
                            fontWeight: '700'
                        }],
                        'headline-sm': ['20px', {
                            lineHeight: '28px',
                            letterSpacing: '0px',
                            fontWeight: '600'
                        }],
                        'title-md': ['16px', {
                            lineHeight: '24px',
                            letterSpacing: '0px',
                            fontWeight: '600'
                        }],
                        'body-lg': ['16px', {
                            lineHeight: '24px',
                            letterSpacing: '0px',
                            fontWeight: '400'
                        }],
                        'body-md': ['14px', {
                            lineHeight: '20px',
                            letterSpacing: '0px',
                            fontWeight: '400'
                        }],
                        'label-lg': ['14px', {
                            lineHeight: '20px',
                            letterSpacing: '0.1px',
                            fontWeight: '600'
                        }],
                        'label-md': ['12px', {
                            lineHeight: '16px',
                            letterSpacing: '0.25px',
                            fontWeight: '600'
                        }],
                        'label-sm': ['11px', {
                            lineHeight: '14px',
                            letterSpacing: '0.25px',
                            fontWeight: '600'
                        }],
                        'mono-md': ['14px', {
                            lineHeight: '20px',
                            letterSpacing: '0px',
                            fontWeight: '600'
                        }],
                    },
                    transitionDuration: {
                        'state-change': '150ms',
                        'surface-enter': '250ms',
                    },
                },
            },
        };
    </script>
    <link
        href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&family=Red+Hat+Text:wght@600;700&family=Spline+Sans+Mono:wght@600&display=swap"
        rel="stylesheet">
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block"
        rel="stylesheet">
    <style>
        .material-symbols-outlined {
            display: inline-block;
            width: 1em;
            height: 1em;
            line-height: 1 !important;
            box-sizing: content-box;
            overflow: hidden;
            white-space: nowrap;
            direction: ltr;
            vertical-align: middle;
        }
    </style>
    @stack('head')
</head>

<body class="bg-light-surface text-light-on-surface font-body antialiased">
    <div class="min-h-screen flex flex-col">

        <!-- Sticky Header / Navbar -->
        <header
            class="sticky top-0 z-30 bg-light-surface-container-lowest border-b border-light-outline-variant shadow-sm">
            <div class="max-w-7xl mx-auto px-4 md:px-6 py-3 flex items-center justify-between gap-4">
                <a href="{{ route('home') }}" class="flex items-center gap-3 shrink-0">
                    <img src="{{ $contact['logo'] }}" alt="Logo Bintang Rental Mobil Batam"
                        class="h-11 w-auto object-contain rounded-sm">
                    <div class="hidden sm:flex flex-col">
                        <span
                            class="font-headline text-title-md text-light-on-surface leading-tight">{{ $contact['short_name'] }}</span>
                    </div>
                </a>

                <nav aria-label="Navigasi utama" class="hidden lg:flex items-center gap-6">
                    <a href="{{ route('home') }}"
                        class="font-label text-label-lg {{ request()->routeIs('home') ? 'text-light-primary' : 'text-light-on-surface hover:text-light-primary' }} transition-colors duration-state-change">Beranda</a>
                    <a href="{{ route('armada.index') }}"
                        class="font-label text-label-lg {{ request()->routeIs('armada.*') ? 'text-light-primary' : 'text-light-on-surface hover:text-light-primary' }} transition-colors duration-state-change">Armada</a>
                    <a href="{{ route('layanan.index') }}"
                        class="font-label text-label-lg {{ request()->routeIs('layanan.*') ? 'text-light-primary' : 'text-light-on-surface hover:text-light-primary' }} transition-colors duration-state-change">Layanan</a>
                    <a href="{{ route('harga.index') }}"
                        class="font-label text-label-lg {{ request()->routeIs('harga.*') ? 'text-light-primary' : 'text-light-on-surface hover:text-light-primary' }} transition-colors duration-state-change">Daftar
                        Harga</a>
                    <a href="{{ route('artikel.index') }}"
                        class="font-label text-label-lg {{ request()->routeIs('artikel.*') ? 'text-light-primary' : 'text-light-on-surface hover:text-light-primary' }} transition-colors duration-state-change">Panduan
                        Wisata</a>
                    <a href="{{ route('faq.index') }}"
                        class="font-label text-label-lg {{ request()->routeIs('faq.*') || request()->routeIs('syarat.*') ? 'text-light-primary' : 'text-light-on-surface hover:text-light-primary' }} transition-colors duration-state-change">FAQ
                        &amp; Syarat</a>
                    <a href="{{ route('kontak.index') }}"
                        class="font-label text-label-lg {{ request()->routeIs('kontak.*') ? 'text-light-primary' : 'text-light-on-surface hover:text-light-primary' }} transition-colors duration-state-change">Kontak</a>
                </nav>

                <div class="flex items-center gap-2 sm:gap-3">
                    <a href="{{ route('kontak.index') }}"
                        class="hidden md:inline-flex items-center gap-1.5 px-3.5 py-2 rounded bg-light-surface-container-low text-light-on-surface border border-light-outline-variant hover:bg-light-surface-container transition-colors duration-state-change">
                        <span class="material-symbols-outlined text-title-md text-success"
                            aria-hidden="true">call</span>
                        <span class="font-mono text-mono-md tabular-nums">{{ $contact['phone_display'] }}</span>
                    </a>
                    <a href="{{ route('booking.index') }}"
                        class="inline-flex items-center justify-center gap-2 px-4 sm:px-5 py-2.5 rounded bg-light-primary text-light-on-primary hover:bg-light-primary-container transition-colors duration-state-change">
                        <span class="font-label text-label-lg">Pesan Sekarang</span>
                    </a>
                    <button type="button" id="mobile-menu-btn" aria-label="Buka menu navigasi"
                        class="lg:hidden inline-flex items-center justify-center w-10 h-10 rounded bg-light-surface-container-low border border-light-outline-variant text-light-on-surface">
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">menu</span>
                    </button>
                </div>
            </div>

            <!-- Mobile Navigation Drawer -->
            <div id="mobile-menu"
                class="hidden lg:hidden border-t border-light-outline-variant bg-light-surface-container-lowest px-4 py-4">
                <nav class="flex flex-col gap-2">
                    <a href="{{ route('home') }}"
                        class="px-3 py-2 rounded font-label text-label-lg {{ request()->routeIs('home') ? 'bg-light-surface-container-low text-light-primary' : 'text-light-on-surface' }}">Beranda</a>
                    <a href="{{ route('armada.index') }}"
                        class="px-3 py-2 rounded font-label text-label-lg {{ request()->routeIs('armada.*') ? 'bg-light-surface-container-low text-light-primary' : 'text-light-on-surface' }}">Katalog
                        Armada</a>
                    <a href="{{ route('layanan.index') }}"
                        class="px-3 py-2 rounded font-label text-label-lg {{ request()->routeIs('layanan.*') ? 'bg-light-surface-container-low text-light-primary' : 'text-light-on-surface' }}">Layanan
                        &amp; Keunggulan</a>
                    <a href="{{ route('harga.index') }}"
                        class="px-3 py-2 rounded font-label text-label-lg {{ request()->routeIs('harga.*') ? 'bg-light-surface-container-low text-light-primary' : 'text-light-on-surface' }}">Daftar
                        Harga</a>
                    <a href="{{ route('artikel.index') }}"
                        class="px-3 py-2 rounded font-label text-label-lg {{ request()->routeIs('artikel.*') ? 'bg-light-surface-container-low text-light-primary' : 'text-light-on-surface' }}">Panduan
                        Wisata Batam</a>
                    <a href="{{ route('faq.index') }}"
                        class="px-3 py-2 rounded font-label text-label-lg {{ request()->routeIs('faq.*') ? 'bg-light-surface-container-low text-light-primary' : 'text-light-on-surface' }}">FAQ
                        &amp; Syarat</a>
                    <a href="{{ route('kontak.index') }}"
                        class="px-3 py-2 rounded font-label text-label-lg {{ request()->routeIs('kontak.*') ? 'bg-light-surface-container-low text-light-primary' : 'text-light-on-surface' }}">Kontak
                        &amp; Lokasi</a>
                </nav>
            </div>
        </header>

        <!-- Main Content -->
        <main class="flex-1">
            @yield('content')
        </main>

        <!-- Footer -->
        <footer class="bg-light-surface-container-lowest border-t border-light-outline-variant pb-24 md:pb-16">
            <div class="max-w-7xl mx-auto px-4 md:px-6 py-10 grid grid-cols-1 md:grid-cols-4 gap-8">
                <div class="md:col-span-2 flex flex-col gap-3">
                    <img src="{{ $contact['logo'] }}" alt="Bintang Rental Mobil Batam"
                        class="h-12 w-auto object-contain self-start rounded-sm">
                    <p class="font-body text-body-md text-light-on-surface-variant max-w-prose">
                        Penyedia jasa rental mobil terpercaya di Batam untuk kebutuhan sewa lepas kunci, dengan sopir,
                        antar-jemput Bandara Hang Nadim, dan korporat.
                    </p>
                    <div class="flex flex-wrap items-center gap-3 pt-1">
                        <a href="{{ $contact['instagram_url'] ?? 'https://instagram.com/bintangrentalbatam' }}" target="_blank" rel="noopener noreferrer"
                            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-light-surface-container-low border border-light-outline-variant text-xs font-semibold text-light-on-surface hover:text-light-primary transition-colors">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M7.75 2h8.5A5.75 5.75 0 0 1 22 7.75v8.5A5.75 5.75 0 0 1 16.25 22h-8.5A5.75 5.75 0 0 1 2 16.25v-8.5A5.75 5.75 0 0 1 7.75 2Zm0 1.5A4.25 4.25 0 0 0 3.5 7.75v8.5A4.25 4.25 0 0 0 7.75 20.5h8.5a4.25 4.25 0 0 0 4.25-4.25v-8.5A4.25 4.25 0 0 0 16.25 3.5h-8.5ZM12 7a5 5 0 1 1 0 10 5 5 0 0 1 0-10Zm0 1.5a3.5 3.5 0 1 0 0 7 3.5 3.5 0 0 0 0-7Zm5.25-2.5a1 1 0 1 1 0 2 1 1 0 0 1 0-2Z"/></svg>
                            <span>Instagram</span>
                        </a>
                        <a href="{{ $contact['facebook_url'] ?? 'https://facebook.com/bintangrentalbatam' }}" target="_blank" rel="noopener noreferrer"
                            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-light-surface-container-low border border-light-outline-variant text-xs font-semibold text-light-on-surface hover:text-light-primary transition-colors">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M13.5 22v-8h2.7l.4-3h-3.1V9.1c0-.87.24-1.46 1.5-1.46h1.6V5c-.28-.04-1.23-.12-2.34-.12-2.32 0-3.9 1.42-3.9 4.02V11H7.7v3h2.66v8h3.14Z"/></svg>
                            <span>Facebook</span>
                        </a>
                        <a href="{{ $contact['tiktok_url'] ?? 'https://tiktok.com/@bintangrentalbatam' }}" target="_blank" rel="noopener noreferrer"
                            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-light-surface-container-low border border-light-outline-variant text-xs font-semibold text-light-on-surface hover:text-light-primary transition-colors">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-2.88 2.5 2.89 2.89 0 0 1-2.89-2.89 2.89 2.89 0 0 1 2.89-2.89c.28 0 .54.04.79.1v-3.5a6.37 6.37 0 0 0-.79-.05A6.34 6.34 0 0 0 3 15.28a6.34 6.34 0 0 0 6.34 6.34 6.34 6.34 0 0 0 6.34-6.34V8.73a8.2 8.2 0 0 0 4.77 1.52v-3.4a4.85 4.85 0 0 1-.86-.16Z"/></svg>
                            <span>TikTok</span>
                        </a>
                        <a href="{{ route('admin.login') }}"
                            class="inline-flex items-center gap-1.5 font-label text-label-md text-light-on-surface-variant hover:text-light-primary transition-colors ml-1">
                            <span class="material-symbols-outlined text-body-md"
                                aria-hidden="true">admin_panel_settings</span>
                            <span>Panel Admin</span>
                        </a>
                    </div>
                </div>

                <div class="flex flex-col gap-2">
                    <h3 class="font-title text-title-md text-light-on-surface">Navigasi</h3>
                    <a href="{{ route('armada.index') }}"
                        class="font-body text-body-md text-light-on-surface-variant hover:text-light-primary">Katalog
                        Armada</a>
                    <a href="{{ route('layanan.index') }}"
                        class="font-body text-body-md text-light-on-surface-variant hover:text-light-primary">Pilihan
                        Layanan</a>
                    <a href="{{ route('harga.index') }}"
                        class="font-body text-body-md text-light-on-surface-variant hover:text-light-primary">Daftar
                        Harga</a>
                    <a href="{{ route('faq.index') }}"
                        class="font-body text-body-md text-light-on-surface-variant hover:text-light-primary">Syarat
                        &amp; FAQ</a>
                    <a href="{{ route('artikel.index') }}"
                        class="font-body text-body-md text-light-on-surface-variant hover:text-light-primary">Panduan
                        Wisata Batam</a>
                </div>

                <div class="flex flex-col gap-2">
                    <h3 class="font-title text-title-md text-light-on-surface">Area Layanan Batam</h3>
                    <span class="font-body text-body-md text-light-on-surface-variant">Bandara Hang Nadim (BTH)</span>
                    <span class="font-body text-body-md text-light-on-surface-variant">Batam Centre &amp; Nagoya</span>
                    <span class="font-body text-body-md text-light-on-surface-variant">Harbour Bay &amp;
                        Sekupang</span>
                    <span class="font-body text-body-md text-light-on-surface-variant">Nongsa &amp; Barelang</span>
                </div>
            </div>
            <div
                class="max-w-7xl mx-auto px-4 md:px-6 pt-6 border-t border-light-outline-variant flex flex-col sm:flex-row items-center justify-between gap-2">
                <p class="font-label text-label-md text-light-on-surface-variant">© 2026 Bintang Rental Mobil Batam.
                    Seluruh hak cipta dilindungi.</p>
                <p class="font-label text-label-md text-light-on-surface-variant">Harga diperbarui: Desember 2026</p>
            </div>
        </footer>

        <!-- Floating WhatsApp Button (FR-055) -->
        <a href="{{ \App\Support\FrontendData::waUrl('Halo Bintang Rental Mobil Batam, saya ingin tanya ketersediaan unit.') }}"
            target="_blank" rel="noopener noreferrer" aria-label="Chat WhatsApp Bintang Rental Mobil Batam"
            class="fixed bottom-5 right-5 z-40 inline-flex items-center gap-2 px-4 py-3 rounded-full bg-success text-on-success shadow-lg hover:opacity-95 transition-opacity duration-state-change">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">chat</span>
            <span class="font-label text-label-lg">Chat WhatsApp</span>
        </a>

    </div>

    <script>
        (function() {
            var btn = document.getElementById('mobile-menu-btn');
            var menu = document.getElementById('mobile-menu');
            if (btn && menu) {
                btn.addEventListener('click', function() {
                    menu.classList.toggle('hidden');
                });
            }
        })();
    </script>
    @stack('scripts')
</body>

</html>
