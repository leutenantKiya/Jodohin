<x-app-layout>
    <x-slot name="title">Akun</x-slot>

    <x-slot name="header">
        <h1 class="page__title">Akun</h1>
        <p class="page__lead">Nama, email, dan kata sandi untuk masuk ke Jodohin.</p>
    </x-slot>

    <div class="grid grid--one">
        <div class="box">
            @include('profile.partials.update-profile-information-form')
        </div>

        <div class="box">
            @include('profile.partials.update-password-form')
        </div>

        <div class="box">
            @include('profile.partials.delete-user-form')
        </div>
    </div>
</x-app-layout>
