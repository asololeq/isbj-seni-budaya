<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk Pengelola — JUWUU.</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600&family=Plus+Jakarta+Sans:wght@500;600;700&family=Source+Code+Pro:wght@500&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-light-surface text-light-on-surface font-body antialiased min-h-screen flex flex-col justify-center px-page-margin-mobile py-gutter-xl">
    <div class="w-full max-w-md mx-auto bg-light-surface-container-lowest border border-light-outline-variant rounded-sm p-gutter-lg sm:p-gutter-xl">
        <div class="border-b border-light-outline-variant pb-gutter-lg mb-gutter-lg">
            <div class="flex items-baseline justify-between">
                <a href="{{ route('home') }}" class="font-display text-headline-md text-light-primary">JUWUU</a>
                <span class="font-mono text-label-sm uppercase text-light-secondary">PORTAL PENGELOLA</span>
            </div>
            <p class="font-body text-body-md text-light-on-surface-variant mt-gutter-xs">
                Autentikasi Administrator &amp; Editor Institut Seni dan Budaya Juwuu.
            </p>
        </div>

        @if ($errors->any())
            <div role="alert" class="mb-gutter-lg p-gutter-md text-label-md text-light-error bg-red-50 rounded-sm border border-light-error/40">
                <ul class="list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}" class="flex flex-col gap-gutter-md">
            @csrf

            <div class="flex flex-col gap-gutter-xs">
                <label for="email" class="font-label text-label-md text-light-on-surface uppercase">Alamat Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="email"
                    class="w-full px-gutter-md py-gutter-sm bg-light-surface-container-lowest text-light-on-surface border border-light-outline-variant rounded-sm font-body text-body-md focus:border-light-primary focus:ring-1 focus:ring-light-primary focus:outline-none">
            </div>

            <div class="flex flex-col gap-gutter-xs">
                <label for="password" class="font-label text-label-md text-light-on-surface uppercase">Password</label>
                <input id="password" type="password" name="password" required autocomplete="current-password"
                    class="w-full px-gutter-md py-gutter-sm bg-light-surface-container-lowest text-light-on-surface border border-light-outline-variant rounded-sm font-body text-body-md focus:border-light-primary focus:ring-1 focus:ring-light-primary focus:outline-none">
            </div>

            <label class="inline-flex items-center gap-gutter-sm cursor-pointer pt-gutter-xs">
                <input type="checkbox" name="remember" class="rounded-sm border-light-outline-variant text-light-primary focus:ring-light-primary">
                <span class="font-label text-label-md text-light-on-surface-variant">Ingat sesi perangkat ini</span>
            </label>

            <button type="submit" class="mt-gutter-xs w-full py-gutter-md px-gutter-lg bg-light-primary hover:bg-light-secondary text-light-on-primary font-label text-label-lg rounded-sm transition-colors duration-150">
                Masuk ke Portal
            </button>
        </form>

        <div class="mt-gutter-xl pt-gutter-md border-t border-light-outline-variant flex items-center justify-between gap-gutter-sm">
            <a href="{{ route('home') }}" class="font-label text-label-md text-light-primary hover:text-light-secondary">
                &larr; Beranda Publik
            </a>
            <span class="font-mono text-label-sm text-light-on-surface-variant tabular-nums">&copy; {{ date('Y') }} ISBJ</span>
        </div>
    </div>
</body>
</html>
