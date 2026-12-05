{{--
    Kepala hewan untuk kartu swipe. Parameter: $kind (cat|dog|bunny|bear), $fur, $stripes (bool)
--}}
@php
    $kind = $kind ?? 'cat';
    $fur = $fur ?? '#f0913f';
    $stripes = $stripes ?? false;
@endphp
<svg class="art avatar" viewBox="0 0 200 200" aria-hidden="true" focusable="false">
    @switch($kind)
        @case('cat')
            <path d="M44 100 L52 36 L94 68 Z" fill="{{ $fur }}"/>
            <path d="M156 100 L148 36 L106 68 Z" fill="{{ $fur }}"/>
            <path class="ns" d="M58 82 L61 54 L80 68 Z" fill="#f2849c"/>
            <path class="ns" d="M142 82 L139 54 L120 68 Z" fill="#f2849c"/>
            @break
        @case('bunny')
            <ellipse cx="74" cy="46" rx="15" ry="42" fill="{{ $fur }}"/>
            <ellipse cx="126" cy="46" rx="15" ry="42" fill="{{ $fur }}"/>
            <ellipse class="ns" cx="74" cy="50" rx="7" ry="28" fill="#f2849c"/>
            <ellipse class="ns" cx="126" cy="50" rx="7" ry="28" fill="#f2849c"/>
            @break
        @case('bear')
            <circle cx="52" cy="74" r="21" fill="{{ $fur }}"/>
            <circle cx="148" cy="74" r="21" fill="{{ $fur }}"/>
            <circle class="ns" cx="52" cy="74" r="10" fill="#f2b38a"/>
            <circle class="ns" cx="148" cy="74" r="10" fill="#f2b38a"/>
            @break
    @endswitch

    <ellipse cx="100" cy="122" rx="66" ry="58" fill="{{ $fur }}"/>

    @if ($kind === 'dog')
        <path d="M40 94 C16 106 20 158 46 156 C60 148 58 112 62 98 Z" fill="#a4603a"/>
        <path d="M160 94 C184 106 180 158 154 156 C140 148 142 112 138 98 Z" fill="#a4603a"/>
        <ellipse cx="100" cy="146" rx="28" ry="20" fill="#fff3e0"/>
    @endif
    @if ($kind === 'bear')
        <ellipse cx="100" cy="146" rx="26" ry="19" fill="#f2c9a0"/>
    @endif
    @if ($stripes)
        <path d="M88 68 L90 82 M100 65 L100 82 M112 68 L110 82" fill="none"/>
    @endif

    <ellipse class="ns" cx="76" cy="120" rx="7.5" ry="9.5" fill="#2a2420"/>
    <ellipse class="ns" cx="124" cy="120" rx="7.5" ry="9.5" fill="#2a2420"/>
    <circle class="ns" cx="78.5" cy="116.5" r="2.6" fill="#fff"/>
    <circle class="ns" cx="126.5" cy="116.5" r="2.6" fill="#fff"/>
    <ellipse class="ns" cx="58" cy="140" rx="10" ry="6" fill="#f2849c" opacity=".75"/>
    <ellipse class="ns" cx="142" cy="140" rx="10" ry="6" fill="#f2849c" opacity=".75"/>
    @if ($kind === 'dog' || $kind === 'bear')
        <ellipse cx="100" cy="138" rx="9" ry="6.5" fill="#2a2420"/>
    @else
        <path d="M95 134 L105 134 L100 140 Z" fill="#e0577a"/>
    @endif
    <path d="M90 147 Q95 153 100 147 Q105 153 110 147" fill="none"/>
</svg>
