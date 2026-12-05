<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="theme-color" content="#ffffff">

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
        <a class="skip" href="#isi">Langsung ke isi</a>

        @include('layouts.navigation')

        <main class="page" id="isi">
            <div class="wrap">
                @isset($header)
                    <div class="page__head">
                        {{ $header }}
                    </div>
                @endisset

                {{ $slot }}
            </div>
        </main>
    </body>
</html>
