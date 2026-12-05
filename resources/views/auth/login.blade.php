<x-guest-layout>
    <x-slot name="title">Masuk</x-slot>

    <h1 class="panel__title">Masuk ke Jodohin</h1>
    <p class="panel__lead">Lanjut swipe dari tempat terakhir kamu berhenti.</p>

    <x-auth-session-status class="panel__form" :status="session('status')" />

    <form class="panel__form" method="POST" action="{{ route('login') }}">
        @csrf

        <div class="field">
            <x-input-label for="email" value="Email" />
            <x-text-input id="email" type="email" name="email" :value="old('email')"
                required autofocus autocomplete="username"
                aria-invalid="{{ $errors->has('email') ? 'true' : 'false' }}" />
            <x-input-error :messages="$errors->get('email')" />
        </div>

        <div class="field">
            <div class="field__row">
                <x-input-label for="password" value="Kata sandi" />
                @if (Route::has('password.request'))
                    <a class="link hint" href="{{ route('password.request') }}">Lupa kata sandi?</a>
                @endif
            </div>
            <x-text-input id="password" type="password" name="password"
                required autocomplete="current-password"
                aria-invalid="{{ $errors->has('password') ? 'true' : 'false' }}" />
            <x-input-error :messages="$errors->get('password')" />
        </div>

        <label class="check" for="remember_me">
            <input id="remember_me" type="checkbox" name="remember">
            <span>Ingat saya di perangkat ini</span>
        </label>

        <div class="panel__actions">
            <x-primary-button class="button--block">Masuk</x-primary-button>
        </div>
    </form>

    <p class="panel__foot">
        Belum punya akun? <a class="link" href="{{ route('register') }}">Buat akun</a>
    </p>
</x-guest-layout>
