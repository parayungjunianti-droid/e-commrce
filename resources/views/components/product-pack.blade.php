@props(['product'])

@php
    $palettes = [
        'clay' => ['light' => '#c08457', 'base' => '#a9683f', 'dark' => '#7e4b2b', 'label' => '#f7eedd', 'ink' => '#2b1c11'],
        'moss' => ['light' => '#6b7a5d', 'base' => '#55634a', 'dark' => '#3d4a35', 'label' => '#f1efe0', 'ink' => '#23291d'],
        'sand' => ['light' => '#d3b78e', 'base' => '#bd9c74', 'dark' => '#97794f', 'label' => '#f8f0e0', 'ink' => '#33261a'],
        'ember' => ['light' => '#b0582b', 'base' => '#903d1c', 'dark' => '#6b2b12', 'label' => '#f7eadb', 'ink' => '#3a1b0d'],
        'ink' => ['light' => '#4a453d', 'base' => '#33302a', 'dark' => '#1d1b17', 'label' => '#efe7d8', 'ink' => '#26221c'],
    ];

    $tone = $palettes[$product->tone] ?? $palettes['clay'];
    $uid = 'pack-'.substr(md5((string) $product->id.$product->slug), 0, 8);
    $origin = $product->origin ?: 'Toraja';
    $originShort = strtok($origin, ' ');
    $weight = (int) $product->weight_grams;
    $category = optional($product)->category?->slug;
    $isEquipment = $category === 'alat-seduh';
    $isDrip = $category === 'kantong-drip';
    $title = $isEquipment ? 'Seduh' : $originShort;
    $subtitle = $isEquipment ? 'PALOPO' : 'TORAJA';
    $kind = $isEquipment ? 'ALAT SEDUH' : ($isDrip ? 'KANTONG DRIP' : 'BIJI KOPI');
@endphp

<svg {{ $attributes->merge(['class' => 'pack']) }} viewBox="0 0 200 280" role="img" aria-label="Kemasan {{ $product->name }}">
    <defs>
        <linearGradient id="{{ $uid }}" x1="0" y1="0" x2="1" y2="0">
            <stop offset="0" stop-color="{{ $tone['light'] }}"/>
            <stop offset="0.55" stop-color="{{ $tone['base'] }}"/>
            <stop offset="1" stop-color="{{ $tone['dark'] }}"/>
        </linearGradient>
    </defs>

    {{-- crimped top --}}
    <rect x="40" y="10" width="120" height="22" rx="2" fill="{{ $tone['dark'] }}"/>
    <path d="M40 32h120v8H40z" fill="{{ $tone['dark'] }}" opacity="0.72"/>

    {{-- body --}}
    <path d="M44 40c0-5 3-8 8-8h96c5 0 8 3 8 8v214c0 9-5 14-14 14H58c-9 0-14-5-14-14Z" fill="url(#{{ $uid }})"/>
    <path d="M44 40c0-5 3-8 8-8h14v236H58c-9 0-14-5-14-14Z" fill="#000" opacity="0.13"/>
    <path d="M142 32h6c5 0 8 3 8 8v214c0 9-5 14-14 14h-8V32Z" fill="#000" opacity="0.1"/>
    <path d="M62 32h6v236h-6z" fill="#fff" opacity="0.09"/>

    {{-- valve --}}
    <circle cx="100" cy="60" r="5.5" fill="#000" opacity="0.2"/>
    <circle cx="100" cy="60" r="2" fill="#000" opacity="0.28"/>

    {{-- label --}}
    <rect x="58" y="86" width="84" height="122" rx="3" fill="{{ $tone['label'] }}"/>
    <text x="100" y="104" text-anchor="middle" font-family="Instrument Sans, sans-serif" font-size="6.5" letter-spacing="2.2" fill="{{ $tone['ink'] }}" opacity="0.65">SULAPA</text>

    <path d="M100 112l6 6-6 6-6-6z" fill="none" stroke="{{ $tone['ink'] }}" stroke-width="1" opacity="0.8"/>

    <text x="100" y="148" text-anchor="middle" font-family="Fraunces, Georgia, serif" font-size="16" fill="{{ $tone['ink'] }}">{{ $title }}</text>
    <text x="100" y="161" text-anchor="middle" font-family="Instrument Sans, sans-serif" font-size="6.5" letter-spacing="1.8" fill="{{ $tone['ink'] }}" opacity="0.6">{{ $subtitle }}</text>

    <line x1="72" y1="174" x2="128" y2="174" stroke="{{ $tone['ink'] }}" stroke-width="0.6" opacity="0.28"/>
    <text x="100" y="187" text-anchor="middle" font-family="IBM Plex Mono, monospace" font-size="7" fill="{{ $tone['ink'] }}" opacity="0.7">{{ $weight }} g</text>
    <text x="100" y="198" text-anchor="middle" font-family="Instrument Sans, sans-serif" font-size="6" letter-spacing="1.2" fill="{{ $tone['ink'] }}" opacity="0.55">{{ $kind }}</text>

    {{-- bottom fold --}}
    <path d="M44 244c8 5 20 7 56 7s48-2 56-7v10c0 9-5 14-14 14H58c-9 0-14-5-14-14Z" fill="#000" opacity="0.12"/>
    <path d="M52 258h96" stroke="#fff" stroke-width="0.8" opacity="0.14" stroke-dasharray="4 4"/>
</svg>
