<header class="bar">
    <div class="wrap bar__inner">
        <a class="brand" href="{{ route('dashboard') }}" aria-label="Jodohin, ke dashboard">
            <img src="{{ asset('JCat.webp') }}" alt="" width="40" height="40">
            <span>jodohin</span>
        </a>

        <nav aria-label="Menu utama">
            <ul class="menu">
                <li>
                    <a href="{{ route('dashboard') }}" @if (request()->routeIs('dashboard')) aria-current="page" @endif>Dashboard</a>
                </li>
                <li>
                    <a href="{{ route('profile.edit') }}" @if (request()->routeIs('profile.*')) aria-current="page" @endif>Akun</a>
                </li>
            </ul>
        </nav>

        <div class="bar__user">
            <span class="bar__name">{{ Auth::user()->name }}</span>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="button button--ghost">Keluar</button>
            </form>
        </div>
    </div>
</header>
