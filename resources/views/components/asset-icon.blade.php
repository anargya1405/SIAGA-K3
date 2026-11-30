@props(['type'=>'APAR & APAB','name'=>'','size'=>32,'compact'=>false])
@php
$cleanType = trim($type);
$isDcp = str_contains($name, 'DCP') || str_contains($name, 'Dry Chemical');
$isCa = str_contains($name, 'CA') || str_contains($name, 'Clean Agent');

if ($cleanType === 'APAR & APAB' || $cleanType === 'APAR' || $cleanType === 'APAB') {
    if ($isCa) {
        $bg = '#ecfeff';
        $border = '#a5f3fc';
        $color = '#0e7490';
        $label = 'CA';
        $icon = 'apar-ca';
    } else {
        $bg = '#fef2f2';
        $border = '#fecaca';
        $color = '#b91c1c';
        $label = 'DCP';
        $icon = 'apar-dcp';
    }
} elseif ($cleanType === 'Hidran') {
    $bg = '#fff1f2';
    $border = '#fecdd3';
    $color = '#be123c';
    $label = 'HYD';
    $icon = 'hydrant';
} elseif ($cleanType === 'Emergency Exit') {
    $bg = '#f0fdf4';
    $border = '#bbf7d0';
    $color = '#15803d';
    $label = 'EXIT';
    $icon = 'exit';
} elseif ($cleanType === 'Kotak P3K') {
    $bg = '#f0fdfa';
    $border = '#99f6e4';
    $color = '#0f766e';
    $label = 'P3K';
    $icon = 'p3k-box';
} elseif ($cleanType === 'Ruang P3K') {
    $bg = '#eff6ff';
    $border = '#bfdbfe';
    $color = '#1d4ed8';
    $label = 'RUANG';
    $icon = 'p3k-room';
} elseif ($cleanType === 'Eye Wash') {
    $bg = '#f0f9ff';
    $border = '#bae6fd';
    $color = '#0369a1';
    $label = 'EYE';
    $icon = 'eyewash';
} elseif ($cleanType === 'Safety Shower') {
    $bg = '#eef2ff';
    $border = '#c7d2fe';
    $color = '#4338ca';
    $label = 'SHOWER';
    $icon = 'shower';
} elseif ($cleanType === 'Emergency Response Cabinet' || $cleanType === 'Safety Cabinet') {
    $bg = '#fffbeb';
    $border = '#fde68a';
    $color = '#b45309';
    $label = 'CABINET';
    $icon = 'cabinet';
} else {
    $bg = '#f8fafc';
    $border = '#e2e8f0';
    $color = '#475569';
    $label = 'ALAT';
    $icon = 'default';
}
@endphp

<div class="asset-logo-badge" style="display:inline-flex;align-items:center;justify-content:center;width:{{ $size }}px;height:{{ $size }}px;border-radius:{{ $size > 30 ? '10px' : '6px' }};background:{{ $bg }};border:1.5px solid {{ $border }};color:{{ $color }};flex-shrink:0;box-shadow:0 1px 3px rgba(0,0,0,0.05);position:relative;" title="{{ $type }} {{ $name ? '('.$name.')' : '' }}">
@switch($icon)
    @case('apar-dcp')
        {{-- APAR DCP: Tabung Merah dengan Sinyal Bubuk Kimia --}}
        <svg width="{{ $size * 0.65 }}" height="{{ $size * 0.65 }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <rect x="7" y="8" width="10" height="13" rx="4"/>
            <path d="M12 8V4"/>
            <path d="M9 4h6"/>
            <path d="M10 4l-2-2"/>
            <path d="M12 11h.01M12 14h.01M12 17h.01"/>
            <path d="M15 6l2 2v6"/>
        </svg>
        @break

    @case('apar-ca')
        {{-- APAR Clean Agent: Tabung Teal dengan Gas Bersih --}}
        <svg width="{{ $size * 0.65 }}" height="{{ $size * 0.65 }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <rect x="7" y="8" width="10" height="13" rx="4"/>
            <path d="M12 8V4"/>
            <path d="M9 4h6"/>
            <path d="M15 6l2 2v6"/>
            <path d="M10 13c1-1 3-1 4 0"/>
            <path d="M10 16c1-1 3-1 4 0"/>
        </svg>
        @break

    @case('hydrant')
        {{-- Hidran: Pilar Hidran Pemadam --}}
        <svg width="{{ $size * 0.65 }}" height="{{ $size * 0.65 }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M8 8a4 4 0 0 1 8 0v13H8V8Z"/>
            <path d="M5 12h3M16 12h3"/>
            <path d="M7 21h10"/>
            <path d="M10 4h4"/>
            <circle cx="12" cy="14" r="1.5"/>
        </svg>
        @break

    @case('exit')
        {{-- Emergency Exit: Pintu Darurat & Orang Lari --}}
        <svg width="{{ $size * 0.65 }}" height="{{ $size * 0.65 }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M18 3v18M18 3H6a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h12"/>
            <path d="M10 12l4-4m0 0l-4-4m4 4H4"/>
        </svg>
        @break

    @case('p3k-box')
        {{-- Kotak P3K: Koper Medis dengan Tanda Palang --}}
        <svg width="{{ $size * 0.65 }}" height="{{ $size * 0.65 }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <rect x="3" y="6" width="18" height="15" rx="3"/>
            <path d="M8 6V4a1 1 0 0 1 1-1h6a1 1 0 0 1 1 1v2"/>
            <path d="M12 10v7M8.5 13.5h7"/>
        </svg>
        @break

    @case('p3k-room')
        {{-- Ruang P3K: Ranjang Pasien / Klinik Medis --}}
        <svg width="{{ $size * 0.65 }}" height="{{ $size * 0.65 }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M3 7v14M21 17v4M3 17h18M6 17v-5a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v5"/>
            <circle cx="9" cy="7" r="2"/>
            <path d="M17 6v4M15 8h4"/>
        </svg>
        @break

    @case('eyewash')
        {{-- Eye Wash: Mata dengan Percikan Air Bilas --}}
        <svg width="{{ $size * 0.65 }}" height="{{ $size * 0.65 }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M2 13s4-6 10-6 10 6 10 6-4 6-10 6S2 13 2 13Z"/>
            <circle cx="12" cy="13" r="2.5"/>
            <path d="M7 6c1 2 1 3 0 4M17 6c-1 2-1 3 0 4M12 3v2"/>
        </svg>
        @break

    @case('shower')
        {{-- Safety Shower: Pancuran Air Deras --}}
        <svg width="{{ $size * 0.65 }}" height="{{ $size * 0.65 }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M4 4h7v4M11 8l5 5"/>
            <path d="M11 13a4 4 0 0 1 6-3.5"/>
            <path d="M10 18l-1 2M13 18l-1 3M16 18l0 3M19 18l1 2"/>
        </svg>
        @break

    @case('cabinet')
        {{-- Safety Cabinet: Lemari Pengaman & Segitiga Bahaya --}}
        <svg width="{{ $size * 0.65 }}" height="{{ $size * 0.65 }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <rect x="4" y="3" width="16" height="18" rx="2"/>
            <path d="M12 3v18M4 12h16"/>
            <circle cx="9" cy="8" r="1"/>
            <circle cx="15" cy="8" r="1"/>
        </svg>
        @break

    @default
        <svg width="{{ $size * 0.65 }}" height="{{ $size * 0.65 }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <rect x="4" y="4" width="16" height="16" rx="2"/>
            <path d="m9 12 2 2 4-4"/>
        </svg>
@endswitch
</div>
