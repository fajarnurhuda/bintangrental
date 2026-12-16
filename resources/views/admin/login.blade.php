<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin | Bintang Rental Mobil Batam</title>
    @php
        $siteLogo = \App\Support\FrontendData::contact()['logo'];
    @endphp
    <link rel="icon" type="image/jpeg" href="{{ $siteLogo }}?v=2">
    <link rel="shortcut icon" type="image/jpeg" href="{{ $siteLogo }}?v=2">
    <link rel="apple-touch-icon" href="{{ $siteLogo }}?v=2">
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link
        href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&family=Red+Hat+Text:wght@600;700&display=swap"
        rel="stylesheet">
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block"
        rel="stylesheet">
</head>

<body class="bg-[#F8F9FF] text-[#181C22] antialiased" style="font-family: 'Instrument Sans', sans-serif;">
    <div class="min-h-screen flex flex-col justify-between px-4 py-8">
        <div class="max-w-md w-full mx-auto">
            <a href="{{ route('home') }}"
                class="inline-flex items-center gap-1.5 text-sm font-semibold text-[#43474E] hover:text-[#A00003] transition-colors">
                <span class="material-symbols-outlined text-lg">arrow_back</span>
                <span>Kembali ke Website Utama</span>
            </a>
        </div>

        <main class="flex-1 flex items-center justify-center py-8">
            <div
                class="max-w-md w-full bg-white rounded-2xl border border-[#C3C6CF] shadow-sm p-6 sm:p-8 flex flex-col gap-6">
                <div class="flex flex-col items-center text-center gap-3">
                    <img src="{{ $siteLogo }}" alt="Logo Bintang Rental Mobil Batam"
                        class="h-14 w-auto object-contain rounded-sm">
                    <div class="flex flex-col gap-1">
                        <h1 class="text-2xl font-bold text-[#181C22]" style="font-family: 'Red Hat Text', sans-serif;">
                            Masuk Panel Admin</h1>
                        <p class="text-sm text-[#43474E]">
                            Akses khusus staf operasional Bintang Rental Mobil Batam untuk mengelola armada dan pesanan.
                        </p>
                    </div>
                </div>

                @if ($errors->any())
                    <div
                        class="rounded-lg bg-[#FFDAD6] border border-[#BA1A1A]/30 p-3.5 flex items-start gap-2.5 text-sm text-[#93000A]">
                        <span class="material-symbols-outlined text-lg mt-0.5">error</span>
                        <span>{{ $errors->first() }}</span>
                    </div>
                @endif

                <form action="{{ route('admin.login.post') }}" method="POST" class="flex flex-col gap-4">
                    @csrf
                    <div class="flex flex-col gap-1.5">
                        <label for="admin-email" class="text-xs font-semibold text-[#181C22]">Username</label>
                        <input id="admin-email" type="email" name="email" value="{{ old('email') }}" required
                            autocomplete="email"
                            class="w-full rounded-lg border border-[#C3C6CF] px-3.5 py-2.5 text-sm focus:border-[#A00003] focus:ring-1 focus:ring-[#A00003]">
                    </div>

                    <div class="flex flex-col gap-1.5">
                        <label for="admin-password" class="text-xs font-semibold text-[#181C22]">Kata Sandi</label>
                        <div class="relative">
                            <input id="admin-password" type="password" name="password" required
                                autocomplete="current-password"
                                class="w-full rounded-lg border border-[#C3C6CF] pl-3.5 pr-11 py-2.5 text-sm focus:border-[#A00003] focus:ring-1 focus:ring-[#A00003]">
                            <button type="button" id="toggle-admin-password" aria-label="Tampilkan kata sandi"
                                aria-pressed="false"
                                class="absolute inset-y-0 right-0 flex items-center px-3 text-[#43474E] hover:text-[#181C22] cursor-pointer">
                                <span id="toggle-admin-password-icon"
                                    class="material-symbols-outlined text-[20px]">visibility</span>
                            </button>
                        </div>
                    </div>

                    <label class="inline-flex items-center gap-2 text-xs text-[#43474E]">
                        <input type="checkbox" name="remember"
                            class="rounded border-[#C3C6CF] text-[#A00003] focus:ring-[#A00003]">
                        <span>Ingat sesi login saya</span>
                    </label>

                    <button type="submit"
                        class="w-full py-3 rounded-lg bg-[#A00003] hover:bg-[#C81912] text-white font-semibold text-sm transition-colors cursor-pointer">
                        Masuk ke Panel Admin
                    </button>
                </form>
            </div>
        </main>

        <div class="text-center text-xs text-[#43474E]">
            © {{ date('Y') }} Bintang Rental Mobil Batam · Sistem Manajemen Armada
        </div>
    </div>

    <script>
        (function() {
            const passwordInput = document.getElementById('admin-password');
            const toggleBtn = document.getElementById('toggle-admin-password');
            const toggleIcon = document.getElementById('toggle-admin-password-icon');

            if (!passwordInput || !toggleBtn || !toggleIcon) return;

            toggleBtn.addEventListener('click', function() {
                const isHidden = passwordInput.type === 'password';
                passwordInput.type = isHidden ? 'text' : 'password';
                toggleIcon.textContent = isHidden ? 'visibility_off' : 'visibility';
                toggleBtn.setAttribute('aria-pressed', isHidden ? 'true' : 'false');
                toggleBtn.setAttribute('aria-label', isHidden ? 'Sembunyikan kata sandi' :
                    'Tampilkan kata sandi');
            });
        })();
    </script>
</body>

</html>
