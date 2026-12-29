<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Admin - Institut Pertanian</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Crimson+Pro:wght@600;700&family=PT+Sans:wght@400;700&family=Source+Code+Pro:wght@500&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-light-primary text-light-on-surface font-body flex flex-col justify-center items-center p-8">
    <main class="w-full max-w-md flex flex-col gap-6">
        <div class="flex flex-col items-center text-center gap-2">
            <div class="w-16 h-16 rounded-md bg-light-primary-container border-2 border-gold-accent flex items-center justify-center text-light-secondary-container shadow-sm">
                <span class="material-symbols-outlined text-[40px]" aria-hidden="true">account_balance</span>
            </div>
            <div>
                <p class="font-headline text-headline-lg text-light-on-primary">Portal Administrasi IP</p>
                <p class="font-body text-body-md text-light-primary-fixed">Sistem Manajemen Konten &amp; Data Kemahasiswaan</p>
            </div>
        </div>

        <section class="bg-light-surface-container-lowest rounded-lg border border-light-outline-variant p-8 shadow-md flex flex-col gap-6">
            <header class="border-b border-light-outline-variant pb-4">
                <h1 class="font-headline text-headline-md text-light-primary">Masuk Akun Pengelola</h1>
                <p class="font-body text-body-sm text-light-on-surface-variant mt-1">Gunakan akun pengelola yang telah terdaftar. Tidak ada registrasi publik.</p>
            </header>

            @if ($errors->any())
                <div class="rounded border border-light-error/20 bg-light-error-container px-4 py-3 text-light-on-error-container font-body text-body-sm" role="alert">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login.store') }}" class="flex flex-col gap-4">
                @csrf
                <label class="flex flex-col gap-1 w-full">
                    <span class="font-label text-label-md text-light-on-surface">Email Institusional</span>
                    <div class="relative flex items-center">
                        <span aria-hidden="true" class="material-symbols-outlined absolute left-3 text-light-on-surface-variant text-[20px] pointer-events-none">mail</span>
                        <input type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" placeholder="nama@uri.ac.id"
                               class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest pl-10 pr-3.5 py-2.5 text-body-md text-light-on-surface placeholder:text-light-outline focus:border-light-primary focus:ring-1 focus:ring-light-primary">
                    </div>
                </label>

                <label class="flex flex-col gap-1 w-full">
                    <span class="font-label text-label-md text-light-on-surface">Kata Sandi</span>
                    <div class="relative flex items-center" x-data="{ show: false }">
                        <span aria-hidden="true" class="material-symbols-outlined absolute left-3 text-light-on-surface-variant text-[20px] pointer-events-none">lock</span>
                        <input :type="show ? 'text' : 'password'" name="password" required autocomplete="current-password" placeholder="Masukkan kata sandi"
                               class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest pl-10 pr-10 py-2.5 text-body-md text-light-on-surface placeholder:text-light-outline focus:border-light-primary focus:ring-1 focus:ring-light-primary">
                        <button type="button" @click="show = !show" :aria-label="show ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'" class="absolute right-3 text-light-on-surface-variant hover:text-light-primary">
                            <span class="material-symbols-outlined text-[20px]" x-text="show ? 'visibility_off' : 'visibility'"></span>
                        </button>
                    </div>
                </label>

                <div class="flex items-center justify-between gap-4">
                    <label class="inline-flex items-center gap-2 text-body-sm text-light-on-surface-variant cursor-pointer">
                        <input type="checkbox" name="remember" value="1" @checked(old('remember')) class="rounded border-light-outline-variant text-light-primary focus:ring-light-primary">
                        <span>Ingat perangkat ini</span>
                    </label>
                    <span class="font-body text-body-sm text-light-on-surface-variant">Akses internal</span>
                </div>

                <button type="submit" class="w-full inline-flex items-center justify-center gap-2 px-5 py-3 rounded bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-primary-container focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gold-accent transition-colors duration-state-change ease-state-change mt-1">
                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">login</span>
                    <span>Masuk ke Dashboard Admin</span>
                </button>
            </form>
        </section>

        <div class="text-center">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-1 font-label text-label-lg text-light-secondary-container hover:underline">
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_back</span>
                <span>Kembali ke Portal Publik Institut Pertanian</span>
            </a>
        </div>
    </main>
</body>
</html>
