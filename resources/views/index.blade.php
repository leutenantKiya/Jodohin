<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title>Jodohin: tur rumah Oyen, aplikasi kencan sesama mahasiswa</title>
<meta name="description" content="Ikut Oyen keliling rumah: bikin profil di depan cermin, swipe di sofa, chat sambil masak, lalu janjian ketemuan di kampus. Jodohin, aplikasi kencan untuk sesama mahasiswa.">
<meta property="og:type" content="website">
<meta property="og:title" content="Jodohin: tur rumah Oyen">
<meta property="og:description" content="Aplikasi kencan untuk sesama mahasiswa. Profil, swipe, chat, lalu ketemuan di kampus.">
<meta property="og:url" content="{{ url('/') }}">
<meta name="theme-color" content="#c99a55">
<link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Caveat+Brush&family=Fredoka:wght@500;600;700&family=Patrick+Hand&display=swap">
{{-- ?v= berubah tiap file diedit, jadi browser tidak memakai CSS/JS lama dari cache --}}
<link rel="stylesheet" href="{{ asset('landing/rumah.css') }}?v={{ filemtime(public_path('landing/rumah.css')) }}">
<script>document.documentElement.classList.add('js')</script>
<script src="{{ asset('landing/rumah.js') }}?v={{ filemtime(public_path('landing/rumah.js')) }}" defer></script>
</head>
<body>
@php
    $goals = ['Pacaran serius', 'Teman ngobrol', 'Teman belajar', 'Masih mencari tahu', 'Santai dulu', 'Teman jalan'];
    $interests = ['Musik', 'Film', 'Kuliner', 'Membaca', 'Gaming', 'Fotografi', 'Coding', 'Kopi', 'Anime', 'Futsal'];
    // Kartu swipe: urutan dari bawah ke atas tumpukan (yang terakhir tampil paling atas)
    $cards = [
        ['name' => 'Dodo', 'age' => 23, 'prodi' => 'Manajemen', 'dist' => '5 km', 'goal' => 'Teman ngobrol', 'tags' => ['Futsal', 'Podcast', 'Kuliner'], 'kind' => 'bear', 'fur' => '#b07a4f', 'bg' => '#cfe6b8', 'match' => false],
        ['name' => 'Kiko', 'age' => 20, 'prodi' => 'Desain Komunikasi Visual', 'dist' => '800 m', 'goal' => 'Teman jalan', 'tags' => ['Fotografi', 'Seni', 'Traveling'], 'kind' => 'bunny', 'fur' => '#e4def0', 'bg' => '#f8e3a1', 'match' => false],
        ['name' => 'Bento', 'age' => 22, 'prodi' => 'Teknik Informatika', 'dist' => '3 km', 'goal' => 'Pacaran serius', 'tags' => ['Coding', 'Gaming', 'Basket'], 'kind' => 'dog', 'fur' => '#e6a15a', 'bg' => '#bfe3f1', 'match' => false],
        ['name' => 'Mochi', 'age' => 21, 'prodi' => 'Sastra Inggris', 'dist' => '1,2 km', 'goal' => 'Teman belajar', 'tags' => ['Membaca', 'Kopi', 'Film'], 'kind' => 'cat', 'fur' => '#fbf6ee', 'bg' => '#f7c6d0', 'match' => true],
    ];
@endphp

<a class="skip" href="#isi">Langsung ke isi</a>

<svg class="defs" aria-hidden="true" focusable="false">
    <filter id="wobble" x="-5%" y="-5%" width="110%" height="110%">
        <feTurbulence type="fractalNoise" baseFrequency="0.035" numOctaves="2" seed="4" result="n"/>
        <feDisplacementMap in="SourceGraphic" in2="n" scale="3.2" xChannelSelector="R" yChannelSelector="G"/>
    </filter>
    <linearGradient id="grad-brand" x1="0" y1="1" x2="1" y2="0">
        <stop offset="0" stop-color="#fd2f6e"/>
        <stop offset=".55" stop-color="#ff5864"/>
        <stop offset="1" stop-color="#ff8a3d"/>
    </linearGradient>
    {{-- Logo Jodohin: hati bertelinga kucing --}}
    <symbol id="mark" viewBox="0 0 40 40">
        <path d="M8.5 15 L9.5 3.5 L17.5 10 Z M31.5 15 L30.5 3.5 L22.5 10 Z" fill="url(#grad-brand)"/>
        <path d="M20 36 C6 27 3.5 17 9 12 C13 8.5 18 10 20 14 C22 10 27 8.5 31 12 C36.5 17 34 27 20 36 Z" fill="url(#grad-brand)"/>
    </symbol>
</svg>

<header class="top">
    <a class="logo" href="{{ url('/') }}" aria-label="Jodohin, ke awal">
        <span class="logo__mark" aria-hidden="true"><svg viewBox="0 0 40 40"><use href="#mark"/></svg></span>
        jodohin
    </a>
    <nav class="top__nav" aria-label="Utama">
        <details class="toc" data-toc>
            <summary>Daftar isi</summary>
            <ol>
                <li><a href="#mulai" data-goto>Rencana malam ini</a></li>
                <li><a href="#kamar" data-goto>Kamar: profil</a></li>
                <li><a href="#ruang-tamu" data-goto>Ruang tamu: swipe</a></li>
                <li><a href="#dapur" data-goto>Dapur: chat</a></li>
                <li><a href="#ruang-makan" data-goto>Ruang makan: ketemuan</a></li>
                <li><a href="#pintu" data-goto>Pintu depan: daftar</a></li>
            </ol>
        </details>
        @auth
            <a class="btn btn--grad" href="{{ route('dashboard') }}">Buka dashboard</a>
        @else
            <a class="top__link" href="{{ route('login') }}">Masuk</a>
            <a class="btn btn--grad" href="{{ route('register') }}">Buat akun</a>
        @endauth
    </nav>
</header>

<main id="isi">
<div class="tour" data-tour>
<div class="stage">
<div class="track" data-track>

    {{-- ============ 0. Hero (gradien, gaya app kencan) ============ --}}
    <section class="room room--hero" id="mulai" style="--rw:120" aria-labelledby="judul-mulai">
        <div class="hero">
            <div class="hero__text">
                <p class="hero__kicker">Aplikasi kencan untuk sesama mahasiswa</p>
                <h1 id="judul-mulai">Swipe kanan, ketemuan di kampus.</h1>
                <p class="hero__lead">Lihat profil sesama mahasiswa dan swipe kanan kalau suka. Begitu saling suka, chat terbuka dan kalian bisa janjian di cafet atau perpus.</p>
                <div class="hero__cta">
                    @auth
                        <a class="btn btn--light" href="{{ route('dashboard') }}">Buka dashboard</a>
                    @else
                        <a class="btn btn--light" href="{{ route('register') }}">Buat akun</a>
                        <a class="btn btn--outline" href="{{ route('login') }}">Masuk</a>
                    @endauth
                </div>
                <a class="hero__hint" href="#kamar" data-goto>Scroll, ikut Oyen keliling rumah
                    <svg viewBox="0 0 60 30" aria-hidden="true"><path d="M4 18 C20 8 36 24 52 14 M42 6 L54 14 L44 24" fill="none"/></svg>
                </a>
            </div>

            <div class="hero__fan" aria-hidden="true">
                @foreach ([
                    ['name' => 'Kiko', 'age' => 20, 'prodi' => 'DKV', 'kind' => 'bunny', 'fur' => '#e4def0', 'bg' => '#f8e3a1', 'r' => -13, 'tx' => -34],
                    ['name' => 'Bento', 'age' => 22, 'prodi' => 'Teknik Informatika', 'kind' => 'dog', 'fur' => '#e6a15a', 'bg' => '#bfe3f1', 'r' => 11, 'tx' => 34],
                    ['name' => 'Mochi', 'age' => 21, 'prodi' => 'Sastra Inggris', 'kind' => 'cat', 'fur' => '#fbf6ee', 'bg' => '#f7c6d0', 'r' => -2, 'tx' => 0],
                ] as $mini)
                    <div class="mini" style="--r: {{ $mini['r'] }}deg; --tx: {{ $mini['tx'] }}%; --bg: {{ $mini['bg'] }}">
                        @include('landing.avatar', ['kind' => $mini['kind'], 'fur' => $mini['fur']])
                        <div class="mini__info">
                            <p class="mini__name">{{ $mini['name'] }} <span>{{ $mini['age'] }}</span></p>
                            <p>{{ $mini['prodi'] }}</p>
                        </div>
                        @if ($loop->last)
                            <span class="mini__stamp">SUKA</span>
                        @endif
                    </div>
                @endforeach
                <div class="fan-btns">
                    <span class="fab fab--nope"><svg viewBox="0 0 40 40"><path d="M12 12 L28 28 M28 12 L12 28"/></svg></span>
                    <span class="fab fab--like"><svg viewBox="0 0 40 40"><path d="M20 33 C6 23 5 13 12 10 C16 8 19 11 20 14 C21 11 24 8 28 10 C35 13 34 23 20 33 Z"/></svg></span>
                </div>
                <svg class="float-heart float-heart--1" viewBox="0 0 40 40"><path d="M20 33 C6 23 5 13 12 10 C16 8 19 11 20 14 C21 11 24 8 28 10 C35 13 34 23 20 33 Z"/></svg>
                <svg class="float-heart float-heart--2" viewBox="0 0 40 40"><path d="M20 33 C6 23 5 13 12 10 C16 8 19 11 20 14 C21 11 24 8 28 10 C35 13 34 23 20 33 Z"/></svg>
                <svg class="float-heart float-heart--3" viewBox="0 0 40 40"><path d="M20 33 C6 23 5 13 12 10 C16 8 19 11 20 14 C21 11 24 8 28 10 C35 13 34 23 20 33 Z"/></svg>
            </div>
        </div>
    </section>

    {{-- ============ 1. Kamar: profil ============ --}}
    <section class="room room--kamar" id="kamar" style="--rw:172" aria-labelledby="judul-kamar">
        <div class="rug rug--kamar" style="--x:96;--w:66" aria-hidden="true"></div>

        <button class="thing floor-stand poke" style="--x:4;--w:30" data-poke aria-label="Rak baju Oyen">
            <svg class="art" viewBox="0 0 340 420" aria-hidden="true">
                <rect x="26" y="40" width="16" height="350" rx="6" fill="#d9a066"/>
                <rect x="298" y="40" width="16" height="350" rx="6" fill="#d9a066"/>
                <rect x="16" y="40" width="308" height="22" rx="8" fill="#b9763f"/>
                <circle class="ns" cx="70" cy="51" r="5" fill="#f6c945"/><circle class="ns" cx="120" cy="51" r="5" fill="#f6c945"/><circle class="ns" cx="170" cy="51" r="5" fill="#f6c945"/><circle class="ns" cx="220" cy="51" r="5" fill="#f6c945"/><circle class="ns" cx="270" cy="51" r="5" fill="#f6c945"/>
                <rect x="30" y="92" width="280" height="10" rx="5" fill="#fff1d6"/>
                <path d="M100 102 q0 -16 10 -12 M170 102 q0 -16 10 -12 M240 102 q0 -16 10 -12" fill="none"/>
                <path d="M78 128 L100 106 L122 116 L146 108 L162 130 L150 138 L148 214 L82 214 L80 138 L68 132 Z" fill="#f6c945"/>
                <path d="M156 116 L196 116 L204 146 L226 232 L128 232 L150 146 Z" fill="#f2849c"/>
                <path d="M226 112 L270 112 L276 216 L256 216 L250 156 L244 216 L222 216 Z" fill="#9a8ccf"/>
                <rect x="70" y="302" width="200" height="74" rx="14" fill="#fff1d6"/>
                <path d="M84 302 q40 -30 84 -8 q34 -18 88 6 l0 6 l-172 0 z" fill="#8fc3d9"/>
                <path d="M90 330 L250 330 M90 350 L230 350" fill="none"/>
                <rect x="10" y="384" width="58" height="14" rx="6" fill="#b9763f"/>
                <rect x="272" y="384" width="58" height="14" rx="6" fill="#b9763f"/>
            </svg>
        </button>

        <div class="board wall-hang" style="--x:38;--y:11;--w:58">
            <div class="paper">
                <span class="tape tape--tc" aria-hidden="true"></span>
                <p class="tag">01 · Profil</p>
                <h2 id="judul-kamar">Profil yang jujur, dirapikan di depan cermin</h2>
                <p>Isi kampus, prodi, tujuan hubungan, dan minat. Foto profil boleh menyusul. Coba pilih punya Oyen:</p>
                <fieldset class="chips" data-goal>
                    <legend>Tujuan hubungan</legend>
                    @foreach ($goals as $goal)
                        <label class="chip"><input type="radio" name="tujuan" value="{{ $goal }}" @checked($goal === 'Teman belajar')><span>{{ $goal }}</span></label>
                    @endforeach
                </fieldset>
                <fieldset class="chips chips--mini" data-interests>
                    <legend>Minat <small>(10 dari 20 pilihan)</small></legend>
                    @foreach ($interests as $interest)
                        <label class="chip"><input type="checkbox" name="minat[]" value="{{ $interest }}" @checked(in_array($interest, ['Membaca', 'Kopi', 'Coding']))><span>{{ $interest }}</span></label>
                    @endforeach
                </fieldset>
            </div>
        </div>

        <div class="mirror thing floor-stand" style="--x:132;--w:30">
            <svg class="art" viewBox="0 0 300 640" aria-hidden="true">
                <rect x="10" y="10" width="280" height="600" rx="140" fill="#b9763f"/>
                <rect x="34" y="36" width="232" height="550" rx="116" fill="#bfe3f1"/>
                <path class="glint" d="M70 220 L140 150 M84 262 L170 176" fill="none"/>
                <circle class="ns" cx="150" cy="22" r="6" fill="#f6c945"/><circle class="ns" cx="66" cy="62" r="6" fill="#f6c945"/><circle class="ns" cx="234" cy="62" r="6" fill="#f6c945"/>
                <circle class="ns" cx="22" cy="200" r="6" fill="#f6c945"/><circle class="ns" cx="278" cy="200" r="6" fill="#f6c945"/>
                <circle class="ns" cx="22" cy="360" r="6" fill="#f6c945"/><circle class="ns" cx="278" cy="360" r="6" fill="#f6c945"/>
                <circle class="ns" cx="22" cy="520" r="6" fill="#f6c945"/><circle class="ns" cx="278" cy="520" r="6" fill="#f6c945"/>
                <path d="M60 606 L42 634 M240 606 L258 634" fill="none"/>
            </svg>
            <div class="mirror__card" aria-live="polite">
                <div class="mirror__pic">@include('landing.avatar', ['kind' => 'cat', 'fur' => '#f0913f', 'stripes' => true])</div>
                <div class="mirror__info">
                    <p class="mirror__name">Oyen <span>21</span></p>
                    <p>Teknik Informatika</p>
                    <p class="mirror__goal">♥ <b data-goal-out>Teman belajar</b> · <b data-interest-out>3</b> minat</p>
                </div>
            </div>
        </div>

        <button class="thing floor-stand oyen" style="--x:108;--w:21;--sink:6" data-meow aria-label="Oyen, klik untuk menyapa">
            @include('landing.kucing', ['prop' => 'bow'])
            <span class="bubble" aria-hidden="true"></span>
        </button>
    </section>

    {{-- ============ 2. Ruang tamu: swipe ============ --}}
    <section class="room room--tamu" id="ruang-tamu" style="--rw:190" aria-labelledby="judul-tamu" data-lamp-room>
        <div class="dim" aria-hidden="true"></div>
        <div class="rug rug--tamu" style="--x:104;--w:62" aria-hidden="true"></div>

        <div class="thing wall-hang" style="--x:9;--y:12;--w:30" aria-hidden="true">
            <svg class="art" viewBox="0 0 300 260">
                <clipPath id="kaca-tamu"><rect x="26" y="26" width="248" height="198" rx="4"/></clipPath>
                <rect x="10" y="10" width="280" height="230" rx="10" fill="#fffaf0"/>
                <g clip-path="url(#kaca-tamu)">
                    <rect class="ns" x="26" y="26" width="248" height="198" fill="#bfe3f1"/>
                    <g class="clouds">
                        <path d="M40 92 q10 -24 34 -14 q14 -20 36 -2 q22 -4 22 16 z" fill="#fff"/>
                        <path d="M168 150 q8 -18 28 -10 q12 -16 30 0 q18 0 16 14 z" fill="#fff"/>
                    </g>
                </g>
                <rect x="26" y="26" width="248" height="198" rx="4" fill="none"/>
                <path d="M150 26 L150 224 M26 125 L274 125" fill="none"/>
                <rect x="0" y="236" width="300" height="16" rx="6" fill="#d9a066"/>
            </svg>
        </div>

        <button class="thing floor-stand lamp" style="--x:47;--w:12" data-lamp aria-pressed="true" aria-label="Lampu ruang tamu">
            <svg class="art" viewBox="0 0 120 560" aria-hidden="true">
                <path class="ns lamp__glow" d="M20 110 L100 110 L160 560 L-40 560 Z" fill="#f6c945" opacity=".28"/>
                <path class="lamp__shade" d="M30 20 L90 20 L112 110 L8 110 Z" fill="#f6c945"/>
                <rect x="55" y="110" width="10" height="410" fill="#2a2420"/>
                <ellipse cx="60" cy="530" rx="40" ry="14" fill="#2a2420"/>
            </svg>
        </button>

        <div class="thing floor-stand" style="--x:3;--w:50" aria-hidden="true">
            <svg class="art" viewBox="0 0 500 260">
                <rect x="40" y="30" width="420" height="140" rx="40" fill="#5aa9a0"/>
                <path d="M250 40 L250 150" fill="none"/>
                <rect x="30" y="140" width="440" height="70" rx="24" fill="#6dbbb1"/>
                <rect x="0" y="100" width="80" height="130" rx="36" fill="#5aa9a0"/>
                <rect x="420" y="100" width="80" height="130" rx="36" fill="#5aa9a0"/>
                <rect x="330" y="78" width="80" height="70" rx="20" fill="#f6c945" transform="rotate(-8 370 113)"/>
                <path d="M70 230 L64 256 M430 230 L436 256" fill="none"/>
            </svg>
        </div>

        <button class="thing floor-stand oyen" style="--x:19;--w:17;--sink:-6" data-meow aria-label="Oyen di sofa, klik untuk menyapa">
            @include('landing.kucing')
            <span class="bubble" aria-hidden="true"></span>
        </button>

        <div class="paper wall-hang note" style="--x:62;--y:12;--w:44">
            <span class="tape tape--tc" aria-hidden="true"></span>
            <p class="tag">02 · Swipe</p>
            <h2 id="judul-tamu">Swipe kandidat dari sofa</h2>
            <p>Geser kartu ke kanan kalau suka, ke kiri untuk lewati. Chat baru terbuka kalau kalian saling suka.</p>
            <p class="note__small">Kandidat disaring dari jarak (maksimal 30 km), umur (18 sampai 30), dan gender yang kamu pilih.</p>
        </div>

        <div class="phone wall-hang" style="--x:117;--y:10;--w:36" data-phone>
            <div class="phone__screen app">
                <div class="app__top">
                    <span class="app__logo"><svg viewBox="0 0 40 40" aria-hidden="true"><use href="#mark"/></svg>jodohin</span>
                    <span class="app__count" data-deck-count>4 kartu</span>
                </div>
                <div class="deck" data-deck>
                    <div class="deck__empty" data-deck-empty hidden>
                        <p>Kartu habis untuk malam ini.</p>
                        <button class="btn btn--grad" type="button" data-deck-reset>Ulang kartunya</button>
                    </div>
                    @foreach ($cards as $card)
                        <article class="card" data-card data-name="{{ $card['name'] }}" @if ($card['match']) data-match @endif aria-label="{{ $card['name'] }}, {{ $card['age'] }} tahun">
                            <div class="card__pic" style="--bg: {{ $card['bg'] }}">
                                @include('landing.avatar', ['kind' => $card['kind'], 'fur' => $card['fur']])
                            </div>
                            <span class="stamp stamp--like" aria-hidden="true">SUKA</span>
                            <span class="stamp stamp--nope" aria-hidden="true">LEWAT</span>
                            <div class="card__info">
                                <p class="card__name">{{ $card['name'] }} <span>{{ $card['age'] }}</span></p>
                                <p class="card__meta">
                                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 22s7-7.2 7-12.5A7 7 0 0 0 5 9.5C5 14.8 12 22 12 22Z"/><circle cx="12" cy="9.5" r="2.5"/></svg>
                                    {{ $card['dist'] }} · {{ $card['prodi'] }}
                                </p>
                                <p class="card__tags"><span class="is-goal">♥ {{ $card['goal'] }}</span>@foreach ($card['tags'] as $tag)<span>{{ $tag }}</span>@endforeach</p>
                            </div>
                        </article>
                    @endforeach
                </div>
                <div class="swipe-btns">
                    <button class="swipe-btn swipe-btn--nope" type="button" data-swipe="nope" aria-label="Lewati">
                        <svg viewBox="0 0 40 40" aria-hidden="true"><path d="M12 12 L28 28 M28 12 L12 28"/></svg>
                    </button>
                    <button class="swipe-btn swipe-btn--like" type="button" data-swipe="like" aria-label="Suka">
                        <svg viewBox="0 0 40 40" aria-hidden="true"><path d="M20 33 C6 23 5 13 12 10 C16 8 19 11 20 14 C21 11 24 8 28 10 C35 13 34 23 20 33 Z"/></svg>
                    </button>
                </div>
                <nav class="app__tabs" aria-hidden="true">
                    <span class="is-on"><svg viewBox="0 0 40 40"><use href="#mark"/></svg></span>
                    <span><svg viewBox="0 0 24 24"><path d="M4 5h16v11H9l-5 4Z"/></svg></span>
                    <span><svg viewBox="0 0 24 24"><circle cx="12" cy="8" r="4"/><path d="M4 21c1-4.5 4.5-7 8-7s7 2.5 8 7"/></svg></span>
                </nav>

                <div class="match" data-match-panel hidden>
                    <p class="match__title">Saling suka!</p>
                    <p class="match__sub">Kamu dan Mochi saling suka. Chat sudah terbuka.</p>
                    <div class="match__pair" aria-hidden="true">
                        <span>@include('landing.avatar', ['kind' => 'cat', 'fur' => '#f0913f', 'stripes' => true])</span>
                        <span>@include('landing.avatar', ['kind' => 'cat', 'fur' => '#fbf6ee'])</span>
                    </div>
                    <form class="match__send" data-match-send>
                        <label class="sr-only" for="pesan-pertama">Pesan pertama untuk Mochi</label>
                        <input id="pesan-pertama" name="pesan" type="text" placeholder="Bilang hai ke Mochi…" autocomplete="off" maxlength="80">
                        <button class="btn btn--grad" type="submit">Kirim</button>
                    </form>
                    <button class="match__close" type="button" data-match-close>Lanjut swipe</button>
                </div>
                <p class="toast" data-toast aria-hidden="true"></p>
            </div>
        </div>

        <div class="thing floor-stand" style="--x:111;--w:48;--sink:2" aria-hidden="true">
            <svg class="art" viewBox="0 0 480 140">
                <rect x="10" y="10" width="460" height="30" rx="12" fill="#d9a066"/>
                <rect x="60" y="80" width="360" height="10" rx="5" fill="#b9763f"/>
                <path d="M50 40 L40 132 M430 40 L440 132 M120 40 L118 120 M360 40 L362 120" fill="none"/>
            </svg>
        </div>

        <button class="thing wall-hang poke" style="--x:163;--y:16;--w:14" data-poke aria-label="Bingkai foto ikan">
            <svg class="art" viewBox="0 0 140 120" aria-hidden="true">
                <rect x="6" y="6" width="128" height="108" rx="6" fill="#b9763f"/>
                <rect x="20" y="20" width="100" height="80" fill="#fff1d6"/>
                <path d="M36 60 q30 -26 60 0 q-30 26 -60 0 z" fill="#8fc3d9"/>
                <path d="M96 60 l16 -12 l0 24 z" fill="#8fc3d9"/>
                <circle class="ns" cx="50" cy="57" r="3" fill="#2a2420"/>
            </svg>
        </button>

        <button class="thing floor-stand poke" style="--x:167;--w:14" data-poke aria-label="Tanaman">
            <svg class="art" viewBox="0 0 140 220" aria-hidden="true">
                <path d="M70 132 C40 112 8 82 22 50 C50 60 66 96 70 132 Z" fill="#5fb36a"/>
                <path d="M70 132 C96 106 128 82 120 42 C92 54 76 94 70 132 Z" fill="#5fb36a"/>
                <path d="M70 132 C64 92 58 42 74 10 C90 42 82 98 70 132 Z" fill="#7cc77a"/>
                <rect x="24" y="128" width="92" height="20" rx="6" fill="#e2553f"/>
                <path d="M32 148 L108 148 L98 214 L42 214 Z" fill="#e2553f"/>
            </svg>
        </button>
    </section>

    {{-- ============ 3. Dapur: chat ============ --}}
    <section class="room room--dapur" id="dapur" style="--rw:178" aria-labelledby="judul-dapur">
        <div class="fridge thing floor-stand" style="--x:5;--w:32">
            <svg class="art" viewBox="0 0 320 700" aria-hidden="true">
                <rect x="10" y="10" width="300" height="680" rx="30" fill="#fffaf0"/>
                <path d="M10 230 L310 230" fill="none"/>
                <rect x="34" y="110" width="12" height="80" rx="6" fill="#8fc3d9"/>
                <rect x="34" y="260" width="12" height="120" rx="6" fill="#8fc3d9"/>
                <circle cx="130" cy="80" r="14" fill="#f2849c"/>
                <circle cx="220" cy="120" r="14" fill="#f6c945"/>
                <path d="M160 160 q20 -18 40 0 q-20 18 -40 0 z" fill="#8fc3d9"/>
            </svg>
            <div class="fridge__note">
                <span class="tape tape--tc" aria-hidden="true"></span>
                <h3>Aturan rumah</h3>
                <ul>
                    <li>Chat cuma bisa setelah saling suka.</li>
                    <li>Blokir seseorang, match otomatis batal.</li>
                    <li>Laporan dibaca admin. Akun yang melanggar bisa diblokir.</li>
                </ul>
            </div>
        </div>

        <div class="paper wall-hang note" style="--x:44;--y:11;--w:58">
            <span class="tape tape--tc" aria-hidden="true"></span>
            <p class="tag">03 · Chat</p>
            <h2 id="judul-dapur">Balas chat sambil nunggu masakan matang</h2>
            <p>Setelah match, ruang chat terbuka buat kalian berdua. Pesan masuk saat itu juga, tanpa perlu refresh.</p>
        </div>

        <div class="thing floor-stand" style="--x:42;--w:64" aria-hidden="true">
            <svg class="art" viewBox="0 0 640 300">
                <rect x="10" y="40" width="620" height="250" rx="10" fill="#8fc3d9"/>
                <rect x="0" y="20" width="640" height="30" rx="8" fill="#fffaf0"/>
                <path d="M240 20 L250 8 L290 8 L300 20 M340 20 L350 8 L390 8 L400 20" fill="none"/>
                <rect x="30" y="80" width="170" height="190" rx="8" fill="#a8d2e3"/>
                <rect x="230" y="80" width="180" height="190" rx="8" fill="#a8d2e3"/>
                <rect x="252" y="120" width="136" height="90" rx="8" fill="#44505a"/>
                <circle cx="260" cy="62" r="8" fill="#fffaf0"/><circle cx="300" cy="62" r="8" fill="#fffaf0"/><circle cx="340" cy="62" r="8" fill="#fffaf0"/><circle cx="380" cy="62" r="8" fill="#fffaf0"/>
                <rect x="440" y="80" width="170" height="190" rx="8" fill="#a8d2e3"/>
                <path d="M180 110 L180 160 M460 110 L460 160" fill="none"/>
            </svg>
        </div>

        <button class="thing wall-hang poke pot" style="--x:61;--y:42;--w:14" data-poke aria-label="Panci sup ikan">
            <svg class="art" viewBox="0 0 140 150" aria-hidden="true">
                <g class="steam">
                    <path d="M50 52 q-10 -14 0 -26 q10 -12 0 -24" fill="none"/>
                    <path d="M88 52 q-10 -14 0 -26 q10 -12 0 -24" fill="none"/>
                </g>
                <path d="M20 72 Q70 40 120 72 Z" fill="#e2553f"/>
                <circle cx="70" cy="52" r="7" fill="#2a2420"/>
                <rect x="14" y="72" width="112" height="66" rx="16" fill="#e2553f"/>
                <path d="M14 92 L2 92 M126 92 L138 92" fill="none"/>
            </svg>
        </button>

        <button class="thing wall-hang poke" style="--x:75;--y:45.5;--w:10" data-poke aria-label="Ceret">
            <svg class="art" viewBox="0 0 100 110" aria-hidden="true">
                <path d="M30 44 Q50 10 70 44" fill="none"/>
                <path d="M20 106 Q14 52 50 42 Q86 52 80 106 Z" fill="#f6c945"/>
                <path d="M78 76 L98 58" fill="none"/>
            </svg>
        </button>

        <button class="thing floor-stand oyen" style="--x:47;--w:19;--sink:7" data-meow aria-label="Oyen jadi koki, klik untuk menyapa">
            @include('landing.kucing', ['prop' => 'chef'])
            <span class="bubble" aria-hidden="true"></span>
        </button>

        <div class="phone phone--chat wall-hang" style="--x:116;--y:10;--w:40" data-chat data-reveal>
            <div class="phone__screen app">
                <div class="chat__head">
                    <svg class="chat__back" viewBox="0 0 24 24" aria-hidden="true"><path d="M15 5 L8 12 L15 19"/></svg>
                    <span class="chat__ava">@include('landing.avatar', ['kind' => 'cat', 'fur' => '#fbf6ee'])</span>
                    <p><b>Mochi</b><span>Match sejak barusan</span></p>
                </div>
                <div class="chat__log" data-chat-log aria-live="polite">
                    <p class="msg" data-step hidden>Hai Oyen! Kamu juga suka baca ya?</p>
                    <p class="msg msg--me" data-step hidden>Iya! Lagi baca apa sekarang?</p>
                    <p class="msg" data-step hidden>Laut Bercerita. Mau ngerjain tugas bareng?</p>
                    <p class="msg msg--typing" data-typing hidden aria-hidden="true"><span></span><span></span><span></span></p>
                </div>
                <div class="chat__replies" data-replies hidden>
                    <p class="chat__hint">Balas atas nama Oyen:</p>
                    <button class="chip-btn" type="button" data-reply="Perpustakaan">Boleh, di perpus Kamis sore?</button>
                    <button class="chip-btn" type="button" data-reply="Cafet">Di cafet aja, sambil makan.</button>
                </div>
            </div>
        </div>

        <button class="thing floor-stand poke" style="--x:163;--w:12" data-poke aria-label="Kaktus">
            <svg class="art" viewBox="0 0 120 200" aria-hidden="true">
                <path d="M44 140 L44 50 Q60 20 76 50 L76 140 Z" fill="#7cc77a"/>
                <path d="M44 100 L28 100 L28 72 Q34 62 40 72 L40 88 L44 88 M76 90 L92 90 L92 64 Q86 54 80 64 L80 80 L76 80" fill="#7cc77a"/>
                <path d="M54 60 L54 66 M66 76 L66 82 M56 100 L56 106" fill="none"/>
                <path d="M24 136 L96 136 L88 196 L32 196 Z" fill="#f6c945"/>
            </svg>
        </button>
    </section>

    {{-- ============ 4. Ruang makan: ketemuan ============ --}}
    <section class="room room--makan" id="ruang-makan" style="--rw:178" aria-labelledby="judul-makan" data-dinner>
        <div class="glow" aria-hidden="true"></div>

        <button class="thing poke pendant" style="--x:42;--w:16;top:0" data-poke aria-label="Lampu gantung">
            <svg class="art" viewBox="0 0 160 360" aria-hidden="true">
                <path d="M80 0 L80 240" fill="none"/>
                <path d="M26 300 Q80 196 134 300 Z" fill="#f6c945"/>
                <circle cx="80" cy="306" r="12" fill="#fff1d6"/>
            </svg>
        </button>

        <div class="thing floor-stand" style="--x:10;--w:16" aria-hidden="true">
            <svg class="art" viewBox="0 0 160 320">
                <rect x="20" y="10" width="18" height="300" rx="8" fill="#d9a066"/>
                <path d="M38 60 L70 60 M38 100 L70 100" fill="none"/>
                <rect x="20" y="170" width="130" height="22" rx="8" fill="#d9a066"/>
                <rect x="132" y="190" width="14" height="120" rx="6" fill="#d9a066"/>
            </svg>
        </div>
        <div class="thing floor-stand flip" style="--x:76;--w:16" aria-hidden="true">
            <svg class="art" viewBox="0 0 160 320">
                <rect x="20" y="10" width="18" height="300" rx="8" fill="#d9a066"/>
                <path d="M38 60 L70 60 M38 100 L70 100" fill="none"/>
                <rect x="20" y="170" width="130" height="22" rx="8" fill="#d9a066"/>
                <rect x="132" y="190" width="14" height="120" rx="6" fill="#d9a066"/>
            </svg>
        </div>

        <button class="thing floor-stand oyen" style="--x:12;--w:19;--sink:-8" data-meow aria-label="Oyen menunggu di meja makan, klik untuk menyapa">
            @include('landing.kucing', ['prop' => 'flower'])
            <span class="bubble" aria-hidden="true"></span>
        </button>

        <div class="thing floor-stand mochi" style="--x:72;--w:18;--sink:-8" aria-hidden="true">
            @include('landing.kucing', ['fur' => '#fbf6ee', 'belly' => '#ffffff', 'stripes' => false, 'prop' => 'bow'])
        </div>

        <div class="thing floor-stand table" style="--x:24;--w:58" aria-hidden="true">
            <svg class="art" viewBox="0 0 560 200">
                <rect x="0" y="10" width="560" height="28" rx="10" fill="#b9763f"/>
                <path d="M30 38 L530 38 L512 88 Q280 112 48 88 Z" fill="#fffaf0"/>
                <path d="M70 92 L70 196 M490 92 L490 196" fill="none"/>
            </svg>
        </div>

        @foreach ([38, 48.5, 59] as $i => $x)
            <button class="thing wall-hang candle" style="--x:{{ $x }};--y:52.4;--w:5" data-candle aria-pressed="false" aria-label="Lilin {{ $i + 1 }}">
                <svg class="art" viewBox="0 0 50 140" aria-hidden="true">
                    <g class="flame">
                        <circle class="ns" cx="25" cy="26" r="26" fill="#f6c945" opacity=".35"/>
                        <path d="M25 4 C13 24 17 38 25 40 C33 38 37 24 25 4 Z" fill="#f6c945"/>
                    </g>
                    <path d="M25 40 L25 52" fill="none"/>
                    <rect x="12" y="52" width="26" height="84" rx="6" fill="#fff1d6"/>
                    <path d="M12 66 Q18 76 24 66" fill="none"/>
                </svg>
            </button>
        @endforeach

        <div class="paper wall-hang note note--invite" style="--x:100;--y:10;--w:54">
            <span class="tape tape--tc" aria-hidden="true"></span>
            <p class="tag">04 · Ketemuan</p>
            <h2 id="judul-makan">Janjian ketemuan di kampus</h2>
            <p>Kirim ajakan dengan tempat dan jam. Yang diajak tinggal terima atau tolak.</p>
            <form class="invite" data-invite>
                <p class="invite__from">Ajakan dari <b>Mochi</b> · Kamis, 15.00</p>
                <fieldset class="chips">
                    <legend>Tempat</legend>
                    @foreach (['Cafet', 'Lab', 'Perpustakaan', 'Grha Samapta'] as $place)
                        <label class="chip"><input type="radio" name="tempat" value="{{ $place }}" @checked($place === 'Perpustakaan')><span>{{ $place }}</span></label>
                    @endforeach
                </fieldset>
                <div class="invite__actions">
                    <button class="btn btn--grad" type="button" data-answer="accept">Terima</button>
                    <button class="btn btn--soft" type="button" data-answer="decline">Tolak</button>
                </div>
                <p class="invite__status" data-invite-status aria-live="polite">Status: menunggu jawaban Oyen.</p>
            </form>
        </div>

        <button class="thing wall-hang poke" style="--x:160;--y:20;--w:13" data-poke aria-label="Bingkai foto hati">
            <svg class="art" viewBox="0 0 140 120" aria-hidden="true">
                <rect x="6" y="6" width="128" height="108" rx="6" fill="#b9763f"/>
                <rect x="20" y="20" width="100" height="80" fill="#fff1d6"/>
                <path d="M70 84 C40 64 44 38 60 40 C66 42 70 48 70 54 C70 48 74 42 80 40 C96 38 100 64 70 84 Z" fill="#f2849c"/>
            </svg>
        </button>
    </section>

    {{-- ============ 5. Pintu depan: daftar ============ --}}
    <section class="room room--pintu" id="pintu" style="--rw:126" aria-labelledby="judul-pintu">
        <div class="thing floor-stand" style="--x:8;--w:30" aria-hidden="true">
            <svg class="art" viewBox="0 0 340 720">
                <rect x="0" y="0" width="340" height="720" rx="10" fill="#fffaf0"/>
                <rect x="24" y="24" width="292" height="696" rx="8" fill="#e2553f"/>
                <circle cx="170" cy="170" r="54" fill="#bfe3f1"/>
                <path d="M170 116 L170 224 M116 170 L224 170" fill="none"/>
                <rect x="64" y="300" width="212" height="330" rx="10" fill="none"/>
                <circle cx="282" cy="420" r="14" fill="#f6c945"/>
            </svg>
        </div>
        <div class="mat" style="--x:4;--w:38" aria-hidden="true">Selamat datang</div>

        <button class="thing floor-stand oyen" style="--x:38;--w:19;--sink:6" data-meow aria-label="Oyen di pintu depan, klik untuk menyapa">
            @include('landing.kucing', ['prop' => 'bow'])
            <span class="bubble" aria-hidden="true"></span>
        </button>

        <div class="end">
            <div class="end__body">
                <p class="hero__kicker">Pintu depan</p>
                <h2 id="judul-pintu">Tur selesai. Sekarang giliranmu swipe.</h2>
                <p class="hero__lead">Buat akun, rapikan profil, lalu mulai cari teman kencan sesama mahasiswa.</p>
                <div class="hero__cta">
                    @auth
                        <a class="btn btn--light" href="{{ route('dashboard') }}">Buka dashboard</a>
                    @else
                        <a class="btn btn--light" href="{{ route('register') }}">Buat akun</a>
                        <a class="btn btn--outline" href="{{ route('login') }}">Masuk</a>
                    @endauth
                </div>
                <p class="end__small"><a href="#mulai" data-goto>Kembali ke awal tur</a> · © {{ date('Y') }} Jodohin</p>
            </div>
            <div class="ticker" aria-hidden="true">
                <div class="ticker__row">
                    @for ($i = 0; $i < 2; $i++)
                        <span>Swipe kanan</span><b>♥</b><span>Saling suka</span><b>♥</b><span>Chat</span><b>♥</b><span>Ketemuan di kampus</span><b>♥</b>
                    @endfor
                </div>
            </div>
        </div>
    </section>

</div>
</div>
</div>
<div class="progress" aria-hidden="true"><span data-progress></span></div>
</main>

<p class="sr-only" aria-live="polite" data-live></p>
<div class="grain" aria-hidden="true"></div>
</body>
</html>
