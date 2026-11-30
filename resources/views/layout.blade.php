<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="theme-color" content="#f4f3eb"><title>@yield('title','Dashboard') &middot; SIAGA K3</title><link rel="stylesheet" href="/app.css?v=14"><link rel="stylesheet" href="/theme.css?v=14"><link rel="stylesheet" href="/navigation.css?v=16"><script src="/ui.js?v=4" defer></script>@include('shared-experience')
<style>
/* Font khusus agar tulisan kecil terlihat lebih menarik, bersih, dan modern */
body, small, .sub, .badge, .legend, .trend, .crumb, .eyebrow, .menu-eyebrow, .menu-stamp span, p, .page-context, .table-wrap table th, .table-wrap table td {
    font-feature-settings: "cv02", "cv03", "cv04", "cv11";
}
small, .sub, p, .trend, .legend, .table-wrap td .sub {
    font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif !important;
    letter-spacing: 0.01em;
}
.eyebrow, .menu-eyebrow {
    font-family: 'Plus Jakarta Sans', -apple-system, sans-serif !important;
    font-weight: 700 !important;
    letter-spacing: 1.5px !important;
}
.heading h1 {
    font-family: 'Plus Jakarta Sans', sans-serif !important;
    font-weight: 750 !important;
    letter-spacing: -0.8px !important;
}
</style>
</head><body class="top-navigation">
<a class="skip-link" href="#main-content">Lewati ke konten</a>
@php
$groups=[
 'operasional'=>['Operasional','Rutinitas yang menjaga kesiapan.','Kelola peralatan, pemeriksaan, dan kebutuhan tanggap darurat.',[
 ['/assets','box','Inventaris K3','Identitas, lokasi & kesiapan alat','assets'],
 ['/module/inspections','clipboard','Inspeksi rutin','Checklist dan riwayat pemeriksaan','inspections'],
 ['/module/schedule','calendar','Jadwal inspeksi','Agenda & penanggung jawab','schedule'],
 ['/supplies','medical','Persediaan P3K','Ketersediaan & mutasi persediaan','supplies']]],
 'pustaka'=>['Pustaka','Pengetahuan yang mudah dijangkau.','Temukan panduan kerja dan riwayat aktivitas sistem.',[
 ['/module/documents','folder','Dokumen & SOP','Prosedur dan instruksi kerja','documents'],
 ['/accounts','shield','Kelola akun','Peran & akses pengguna','accounts'],
 ['/audit','history','Jejak audit','Riwayat perubahan data','audit']]]];
@endphp
<header class="navigation-header"><div class="nav-inner">
<a class="brand top-brand" href="/" aria-label="SIAGA K3, halaman utama"><span class="brand-icon"><x-logo size="40"/></span><span>SIAGA K3<small>SISTEM INSPEKSI ALAT & GARDA AMAN K3</small></span></a>
<nav class="desktop-navigation" aria-label="Navigasi utama"><span class="nav-indicator" aria-hidden="true"></span>
@if(in_array(auth()->user()->role,['hse','management']))<a class="nav-trigger {{ request()->is('dashboard')?'current':'' }}" href="/dashboard" @if(request()->is('dashboard'))aria-current="page"@endif>Overview</a>@endif
@foreach($groups as $key=>$group)
@php($items=array_values(array_filter($group[3],fn($item)=>in_array($item[4],['audit','accounts'])?auth()->user()->role==='hse':\App\Http\Controllers\K3Controller::allowed($item[4]))))
@if(count($items))
<details class="mega-menu" data-popover><summary class="nav-trigger {{ collect($items)->contains(fn($a)=>str_starts_with(request()->getPathInfo(),$a[0]))?'current':'' }}" aria-controls="mega-{{ $key }}">{{ $group[0] }}<svg class="chevron" width="12" height="12" viewBox="0 0 12 12" fill="none" aria-hidden="true"><path d="m3 4.5 3 3 3-3" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg></summary>
<div class="mega-panel" id="mega-{{ $key }}"><div class="mega-intro"><span class="menu-eyebrow">SIAGA WORKSPACE</span><h2>{{ $group[1] }}</h2><p>{{ $group[2] }}</p><div class="menu-stamp"><x-logo size="44"/><span>Sistem Inspeksi Alat<br>& Garda Aman K3.</span></div></div><div class="mega-content"><div class="menu-section-title">{{ $group[0] }} <span>{{ count($items) }} modul</span></div><div class="mega-grid">
@foreach($items as $item)<a class="mega-link" style="--item-index:{{ $loop->index }}" href="{{ $item[0] }}" @if(str_starts_with(request()->getPathInfo(),$item[0]))aria-current="page"@endif><span class="menu-icon"><x-icon :name="$item[1]" size="22"/></span><span><b>{{ $item[2] }}</b><small>{{ $item[3] }}</small></span><x-icon name="arrow" size="15" class="link-arrow"/></a>@endforeach
</div><div class="mega-bottom"><span class="online-dot"></span> Akses sesuai peran <span>{{ auth()->user()->role==='hse'?'Administrator HSE':ucfirst(auth()->user()->role) }}</span></div></div></div></details>
@endif @endforeach</nav>
<div class="nav-tools">
@include('notifications')
<details class="account-menu" data-popover><summary class="account-trigger" aria-label="Menu akun {{ auth()->user()->name }}"><span class="avatar">{{ mb_substr(auth()->user()->name,0,1) }}</span></summary><div class="account-panel"><span class="menu-eyebrow">AKUN ANDA</span><h3>{{ auth()->user()->name }}</h3><p>{{ auth()->user()->email }}</p><span class="badge">{{ ['hse'=>'Administrator HSE','management'=>'Top Management','inspector'=>'Inspektor','head'=>'Head Area'][auth()->user()->role] }}</span><form method="post" action="/logout">@csrf<button><x-icon name="logout" size="17"/>Keluar dari akun</button></form></div></details>
</div></div></header>
<div class="shell"><main id="main-content"><div class="page-context"><div><strong>Dashboard K3</strong></div></div>
@include('messages') @yield('content')
<footer class="footer"><span><x-icon name="shield" size="13"/> SIAGA K3 &middot; Sistem Inspeksi Alat & Garda Aman K3.</span><span>Prototipe penelitian &middot; {{ date('Y') }}</span></footer></main></div>
@include('confirm-dialog')<div class="magnetic-ring" aria-hidden="true"></div></body></html>
