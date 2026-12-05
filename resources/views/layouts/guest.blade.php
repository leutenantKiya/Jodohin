<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="theme-color" content="#fff6f3">

        <title>{{ isset($title) ? $title.' · ' : '' }}Jodohin</title>
        <link rel="icon" href="{{ asset('JCat.webp') }}" type="image/webp">

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@400;500;600&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="{{ asset('css/akun.css') }}?v={{ filemtime(public_path('css/akun.css')) }}">

        {{-- Halaman yang butuh Vue/Bootstrap: @push('head') @vite([...]) @endpush --}}
        @stack('head')
    </head>
    <body>
        <a class="skip" href="#isi">Langsung ke form</a>

        <main class="guest" id="isi">
            <a class="brand" href="{{ url('/') }}" aria-label="Jodohin, ke halaman awal">
                <img src="{{ asset('JCat.webp') }}" alt="" width="44" height="44">
                <span>jodohin</span>
            </a>

            <div class="panel">
                {{ $slot }}
            </div>

            <a class="guest__back link" href="{{ url('/') }}">← Kembali ke tur rumah Oyen</a>
        </main>
    </body>
</html>
