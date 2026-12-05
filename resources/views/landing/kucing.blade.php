{{--
    Kucing duduk (tampak depan), gaya doodle.
    Parameter: $fur (warna bulu), $belly (warna perut), $stripes (bool), $prop (bow|chef|flower|null)
--}}
@php
    $fur = $fur ?? '#f0913f';
    $belly = $belly ?? '#fff1d6';
    $stripes = $stripes ?? true;
    $prop = $prop ?? null;
@endphp
<svg class="art kucing" viewBox="0 0 200 232" aria-hidden="true" focusable="false">
    <path class="kucing__tail" d="M140 198 C188 202 204 160 184 120 C178 108 164 112 168 126 C182 158 172 182 138 182 Z" fill="{{ $fur }}"/>
    <ellipse cx="100" cy="164" rx="64" ry="56" fill="{{ $fur }}"/>
    <ellipse cx="100" cy="176" rx="36" ry="36" fill="{{ $belly }}"/>
    @if ($stripes)
        <path d="M42 150 L56 154 M40 168 L54 170 M158 150 L144 154 M160 168 L146 170" fill="none"/>
    @endif
    <ellipse cx="78" cy="218" rx="17" ry="10" fill="{{ $belly }}"/>
    <ellipse cx="122" cy="218" rx="17" ry="10" fill="{{ $belly }}"/>

    <g class="kucing__head">
        <path d="M48 76 L54 24 L92 54 Z" fill="{{ $fur }}"/>
        <path d="M152 76 L146 24 L108 54 Z" fill="{{ $fur }}"/>
        <path class="ns" d="M60 64 L62 40 L80 54 Z" fill="#f2849c"/>
        <path class="ns" d="M140 64 L138 40 L120 54 Z" fill="#f2849c"/>
        <ellipse cx="100" cy="92" rx="62" ry="52" fill="{{ $fur }}"/>
        @if ($stripes)
            <path d="M88 44 L90 58 M100 42 L100 58 M112 44 L110 58" fill="none"/>
        @endif
        <g class="kucing__eyes">
            <ellipse class="ns" cx="76" cy="94" rx="7.5" ry="9.5" fill="#2a2420"/>
            <ellipse class="ns" cx="124" cy="94" rx="7.5" ry="9.5" fill="#2a2420"/>
            <circle class="ns" cx="78.5" cy="90.5" r="2.6" fill="#fff"/>
            <circle class="ns" cx="126.5" cy="90.5" r="2.6" fill="#fff"/>
        </g>
        <ellipse class="ns" cx="60" cy="112" rx="10" ry="6" fill="#f2849c" opacity=".75"/>
        <ellipse class="ns" cx="140" cy="112" rx="10" ry="6" fill="#f2849c" opacity=".75"/>
        <path d="M95 106 L105 106 L100 112 Z" fill="#e0577a"/>
        <path d="M90 117 Q95 123 100 117 Q105 123 110 117" fill="none"/>
        <path d="M40 100 L18 95 M40 109 L18 112 M160 100 L182 95 M160 109 L182 112" fill="none"/>

        @if ($prop === 'chef')
            <path d="M62 54 C48 24 76 8 92 22 C100 2 134 6 130 30 C152 22 160 52 140 56 Z" fill="#fffaf0"/>
            <rect x="66" y="44" width="70" height="16" rx="6" fill="#fffaf0"/>
        @elseif ($prop === 'flower')
            <g>
                <circle cx="150" cy="38" r="9" fill="#f2849c"/>
                <circle cx="166" cy="40" r="9" fill="#f2849c"/>
                <circle cx="160" cy="54" r="9" fill="#f2849c"/>
                <circle cx="146" cy="52" r="9" fill="#f2849c"/>
                <circle cx="156" cy="46" r="6" fill="#f6c945"/>
            </g>
        @endif
    </g>

    @if ($prop === 'bow' || $prop === 'flower')
        <path d="M100 142 L78 130 L78 154 Z" fill="{{ $prop === 'bow' ? '#e2553f' : '#f2849c' }}"/>
        <path d="M100 142 L122 130 L122 154 Z" fill="{{ $prop === 'bow' ? '#e2553f' : '#f2849c' }}"/>
        <circle cx="100" cy="142" r="6" fill="#f6c945"/>
    @endif
</svg>
