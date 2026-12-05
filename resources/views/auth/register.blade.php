<x-guest-layout>
    <x-slot name="title">Buat akun</x-slot>

    <h1 class="panel__title">Buat akun Jodohin</h1>
    <p class="panel__lead">Daftar dulu, lalu lengkapi profil supaya bisa mulai swipe.</p>

    <form class="panel__form" method="POST" action="{{ route('register') }}">
        @csrf

        <div class="field">
            <x-input-label for="name" value="Nama" />
            <x-text-input id="name" type="text" name="name" :value="old('name')"
                required autofocus autocomplete="name"
                aria-invalid="{{ $errors->has('name') ? 'true' : 'false' }}" />
            <x-input-error :messages="$errors->get('name')" />
        </div>

        <div class="field">
            <x-input-label for="email" value="Email" />
            <x-text-input id="email" type="email" name="email" :value="old('email')"
                required autocomplete="username"
                aria-invalid="{{ $errors->has('email') ? 'true' : 'false' }}" />
            <x-input-error :messages="$errors->get('email')" />
        </div>

        <div class="field">
            <x-input-label for="password" value="Kata sandi" />
            <x-text-input id="password" type="password" name="password"
                required autocomplete="new-password" aria-describedby="password-hint"
                aria-invalid="{{ $errors->has('password') ? 'true' : 'false' }}" />
            <p class="hint" id="password-hint">Minimal 8 karakter.</p>
            <x-input-error :messages="$errors->get('password')" />
        </div>

        <div class="field">
            <x-input-label for="password_confirmation" value="Ulangi kata sandi" />
            <x-text-input id="password_confirmation" type="password" name="password_confirmation"
                required autocomplete="new-password"
                aria-invalid="{{ $errors->has('password_confirmation') ? 'true' : 'false' }}" />
            <x-input-error :messages="$errors->get('password_confirmation')" />
        </div>

        <div class="panel__actions">
            <x-primary-button class="button--block">Buat akun</x-primary-button>
        </div>
    </form>

    <p class="panel__foot">
        Sudah punya akun? <a class="link" href="{{ route('login') }}">Masuk</a>
    </p>
</x-guest-layout>
