@php
    $user = Auth::user();
    $profile = $user->profile;

    // Status profil diambil dari data asli di tabel profiles.
    $steps = [
        ['label' => 'Data dasar (tanggal lahir, gender)', 'done' => (bool) $profile],
        ['label' => 'Foto profil', 'done' => filled($profile?->photo)],
        ['label' => 'Kampus', 'done' => filled($profile?->campus_id)],
        ['label' => 'Tujuan hubungan', 'done' => filled($profile?->relationship_goal_id)],
        ['label' => 'Minat', 'done' => $profile ? $profile->interests()->exists() : false],
    ];
    $done = collect($steps)->where('done', true)->count();
    $total = count($steps);
    $firstName = \Illuminate\Support\Str::of($user->name)->before(' ');
@endphp

<x-app-layout>
    <x-slot name="title">Dashboard</x-slot>

    <x-slot name="header">
        <h1 class="page__title">Hai, {{ $firstName }}!</h1>
        <p class="page__lead">Ini ringkasan akunmu di Jodohin.</p>
    </x-slot>

    <div class="grid">
        <section class="box" aria-labelledby="judul-profil">
            <h2 class="box__title" id="judul-profil">Kelengkapan profil</h2>
            <p class="box__lead">{{ $done }} dari {{ $total }} bagian sudah terisi. Swipe terbuka setelah foto profil terpasang.</p>

            <div class="meter" role="progressbar" aria-label="Kelengkapan profil"
                aria-valuemin="0" aria-valuemax="{{ $total }}" aria-valuenow="{{ $done }}">
                <span style="width: {{ round($done / $total * 100) }}%"></span>
            </div>

            <ul class="steps">
                @foreach ($steps as $step)
                    <li class="{{ $step['done'] ? 'is-done' : '' }}">
                        <span class="steps__dot" aria-hidden="true">✓</span>
                        <span class="steps__text">{{ $step['label'] }}</span>
                        <span class="sr-only">{{ $step['done'] ? '(sudah)' : '(belum)' }}</span>
                    </li>
                @endforeach
            </ul>
        </section>

        <section class="box" aria-labelledby="judul-akun">
            <h2 class="box__title" id="judul-akun">Akun</h2>
            <dl class="facts">
                <div>
                    <dt>Nama</dt>
                    <dd>{{ $user->name }}</dd>
                </div>
                <div>
                    <dt>Email</dt>
                    <dd>{{ $user->email }}</dd>
                </div>
                <div>
                    <dt>Status email</dt>
                    <dd>
                        @if ($user->hasVerifiedEmail())
                            <span class="tag tag--ok">Terverifikasi</span>
                        @else
                            <span class="tag tag--wait">Belum diverifikasi</span>
                        @endif
                    </dd>
                </div>
            </dl>
            <div class="box__foot">
                <a class="button button--ghost" href="{{ route('profile.edit') }}">Ubah data akun</a>
            </div>
        </section>
    </div>
</x-app-layout>
