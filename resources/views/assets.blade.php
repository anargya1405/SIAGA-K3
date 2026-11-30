@extends('layout')
@section('title','Inventaris K3')
@section('content')
<div class="heading">
    <div>
        <div class="eyebrow">INVENTARIS K3</div>
        <h1>Inventaris K3</h1>
        <p>Kelola kondisi perangkat proteksi kebakaran, perlengkapan regu pemadam, hingga fasilitas P3K</p>
    </div>
    @if(auth()->user()->role === 'hse')
    <button type="button" onclick="const f=document.getElementById('new-asset');f.hidden=!f.hidden;if(!f.hidden)f.scrollIntoView({behavior:'smooth'})">
        <x-icon name="plus" size="15"/> Tambah inventaris baru
    </button>
    @endif
</div>

{{-- Formulir Tambah Inventaris Baru (HSE/Admin) --}}
@if(auth()->user()->role === 'hse')
<form id="new-asset" hidden class="panel" method="post" action="/assets" style="margin-bottom:24px">
    @csrf
    <h2>Tambah inventaris baru</h2>
    <p class="sub" style="margin-top:-6px;margin-bottom:18px">Daftarkan peralatan keselamatan kerja baru ke dalam sistem.</p>
    <div class="formgrid">
        <div class="field">
            <label for="ast-code">Kode unik inventaris *</label>
            <input id="ast-code" name="code" value="{{ old('code') }}" placeholder="Contoh: APAR-#036 atau HYD-#014" required maxlength="40">
        </div>
        <div class="field">
            <label for="ast-name">Nama / Tipe Media *</label>
            <input id="ast-name" name="name" value="{{ old('name') }}" placeholder="Contoh: Dry Chemical Powder (DCP) / Hidran Pilar" required maxlength="120">
        </div>
        <div class="field">
            <label for="ast-type">Jenis peralatan *</label>
            <select id="ast-type" name="type" required>
                @foreach(config('k3.types') as $t)
                <option value="{{ $t }}" @selected(old('type', $activeType) === $t)>{{ $t }}</option>
                @endforeach
            </select>
        </div>
        <div class="field">
            <label for="ast-area">Lokasi utama *</label>
            <select id="ast-area" name="area" required>
                @foreach(config('k3.areas') as $a)
                <option value="{{ $a }}" @selected(old('area') === $a)>{{ $a }}</option>
                @endforeach
            </select>
        </div>
    </div>
    <div style="margin-top:16px;display:flex;gap:10px">
        <button type="submit">Simpan inventaris</button>
        <button type="button" class="secondary" onclick="document.getElementById('new-asset').hidden=true">Batal</button>
    </div>
</form>
@endif

{{-- Filter Kategori / Jenis Inventaris di Bagian Atas --}}
<div class="type-filter-strip" style="display:flex;gap:10px;overflow-x:auto;padding-bottom:12px;margin-bottom:20px;-webkit-overflow-scrolling:touch;">
    <a href="/assets" style="display:flex;flex-direction:column;min-width:135px;padding:12px 14px;background:{{ empty($activeType)?'var(--green)':'white' }};color:{{ empty($activeType)?'white':'var(--ink)' }};border:1px solid {{ empty($activeType)?'var(--green)':'var(--line)' }};border-radius:10px;text-decoration:none;transition:0.15s;flex-shrink:0;">
        <span style="font-size:11px;font-weight:600;opacity:{{ empty($activeType)?'0.9':'0.7' }};text-transform:uppercase;letter-spacing:0.5px">Semua Kategori</span>
        <b style="font-size:22px;margin-top:4px">{{ array_sum($typeCounts) }} <small style="font-size:11px;font-weight:400">unit</small></b>
    </a>
    @foreach(config('k3.types') as $t)
    @php
        $c = $typeCounts[$t] ?? 0;
        $isActive = $activeType === $t;
    @endphp
    @if($c > 0 || in_array($t, ['APAR & APAB','Hidran','Emergency Exit','Emergency Response Cabinet','Kotak P3K','Eye Wash','Ruang P3K','Safety Shower']))
    <a href="/assets?type={{ urlencode($t) }}" style="display:flex;align-items:center;gap:10px;min-width:165px;padding:10px 14px;background:{{ $isActive?'var(--green)':'white' }};color:{{ $isActive?'white':'var(--ink)' }};border:1.5px solid {{ $isActive?'var(--green)':'var(--line)' }};border-radius:10px;text-decoration:none;transition:0.15s;flex-shrink:0;box-shadow:0 1px 3px rgba(0,0,0,0.05);">
        <x-asset-icon :type="$t" :size="30"/>
        <div>
            <span style="font-size:11px;font-weight:600;opacity:{{ $isActive?'0.95':'0.7' }};white-space:nowrap;display:block">{{ $t }}</span>
            <b style="font-size:18px;line-height:1.2;display:block">{{ $c }} <small style="font-size:10px;font-weight:400">unit</small></b>
        </div>
    </a>
    @endif
    @endforeach
</div>

@php
    $isAparView = in_array($activeType, ['APAR & APAB', 'APAR', 'APAB']);
    $filterMode = request('filter_by', request()->filled('status') ? 'status' : (request()->filled('type') && !$activeType ? 'type' : ''));
@endphp

<section class="panel">
    {{-- Form Pencarian + Filter 2 Pilihan (Jenis atau Kondisi) --}}
    <form class="filters" method="get" action="/assets" style="margin-bottom:18px;flex-wrap:wrap;gap:10px">
        @if($activeType)
            <input type="hidden" name="type" value="{{ $activeType }}">
        @endif
        <input name="q" value="{{ request('q') }}" placeholder="{{ $activeType ? 'Cari kode dalam '.$activeType.'...' : 'Cari kode inventaris...' }}" aria-label="Cari inventaris" style="flex:1;min-width:180px">

        @if(!$activeType)
        <select id="filter_by_select" name="filter_by" aria-label="Filter berdasarkan" onchange="toggleAssetFilterMode()" style="min-width:150px">
            <option value="">Filter berdasarkan...</option>
            <option value="type" @selected($filterMode === 'type')>Jenis</option>
            <option value="status" @selected($filterMode === 'status')>Kondisi</option>
        </select>

        <select id="filter_type_value" name="filter_type" aria-label="Pilih Jenis" style="min-width:190px;display:{{ $filterMode === 'type' ? 'inline-block' : 'none' }}">
            <option value="">-- Pilih Jenis --</option>
            @foreach(config('k3.types') as $t)
            @if(($typeCounts[$t] ?? 0) > 0 || in_array($t, ['APAR & APAB','Hidran','Emergency Exit','Emergency Response Cabinet','Kotak P3K','Eye Wash','Ruang P3K','Safety Shower']))
            <option value="{{ $t }}" @selected(request('filter_type') === $t)>{{ $t }}</option>
            @endif
            @endforeach
        </select>

        <select id="filter_status_value" name="status" aria-label="Pilih Kondisi" style="min-width:170px;display:{{ $filterMode === 'status' ? 'inline-block' : 'none' }}">
            <option value="">-- Pilih Kondisi --</option>
            <option value="Siap pakai" @selected(request('status') === 'Siap pakai')>Siap pakai</option>
            <option value="Perlu tindakan" @selected(request('status') === 'Perlu tindakan')>Perlu tindakan</option>
        </select>
        @else
        <select name="status" aria-label="Kondisi">
            <option value="">Semua kondisi</option>
            <option value="Siap pakai" @selected(request('status') === 'Siap pakai')>Siap pakai</option>
            <option value="Perlu tindakan" @selected(request('status') === 'Perlu tindakan')>Perlu tindakan</option>
        </select>
        @endif

        <button class="secondary" type="submit">Cari inventaris</button>
        @if(request()->hasAny(['q','status','filter_by','filter_type']) || $activeType)
            <a href="/assets" class="text-link" style="align-self:center;font-size:12px">Reset</a>
        @endif
    </form>

    <script>
    function toggleAssetFilterMode() {
        const mode = document.getElementById('filter_by_select')?.value;
        const typeEl = document.getElementById('filter_type_value');
        const statusEl = document.getElementById('filter_status_value');
        if (!typeEl || !statusEl) return;
        if (mode === 'type') {
            typeEl.style.display = 'inline-block';
            statusEl.style.display = 'none';
            statusEl.value = '';
        } else if (mode === 'status') {
            statusEl.style.display = 'inline-block';
            typeEl.style.display = 'none';
            typeEl.value = '';
        } else {
            typeEl.style.display = 'none';
            statusEl.style.display = 'none';
            typeEl.value = '';
            statusEl.value = '';
        }
    }
    </script>

    @if($activeType || request('status'))
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:16px;padding:10px 14px;background:#f8fbfb;border:1px solid #e2efef;border-radius:8px;">
        <div style="font-size:13px">
            @if($activeType)
                Menampilkan jenis: <b style="color:var(--green)">{{ $activeType }}</b> &middot;
            @endif
            @if(request('status'))
                Kondisi: <b style="color:{{ request('status')==='Perlu tindakan' ? '#c53030' : 'var(--green)' }}">{{ request('status') }}</b> &middot;
            @endif
            <span>{{ $assets->total() }} inventaris</span>
        </div>
        <a href="/assets" class="text-link" style="font-size:12px">&laquo; Kembali ke semua kategori</a>
    </div>
    @endif

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Kode</th>
                    @if($isAparView)
                        <th>Jenis</th>
                        <th>Tipe</th>
                        <th>Kadaluwarsa</th>
                    @else
                        <th>Jenis</th>
                    @endif
                    <th>Lokasi</th>
                    <th>Kondisi</th>
                    <th style="text-align:right">Detail QR &amp; Tindakan</th>
                </tr>
            </thead>
            <tbody>
                @forelse($assets as $a)
                @php
                $isApar = str_starts_with($a->code, 'APAR-') || str_starts_with($a->code, 'APAB-') || in_array($a->type, ['APAR & APAB', 'APAR', 'APAB']);
                $jenisApar = str_starts_with($a->code, 'APAB-') ? 'APAB' : 'APAR';
                $mediaTipe = $a->media_type ?: (str_contains($a->name, 'CA') || str_contains($a->name, 'Clean Agent') ? 'Clean Agent (CA)' : 'Dry Chemical Powder (DCP)');
                $isCa = str_contains($mediaTipe, 'CA') || str_contains($mediaTipe, 'Clean Agent');
                $expDate = $a->expiry_date ? \Carbon\Carbon::parse($a->expiry_date)->format('d-m-Y') : '-';
                @endphp
                <tr>
                    {{-- 1. KODE --}}
                    <td>
                        <div style="display:flex;align-items:center;gap:10px">
                            <x-asset-icon :type="$a->type" :name="$mediaTipe" :size="30"/>
                            <b style="font-size:15px;letter-spacing:-0.3px">{{ $a->code }}</b>
                        </div>
                    </td>

                    @if($isAparView)
                        {{-- 2. JENIS (APAR / APAB) --}}
                        <td>
                            <span style="font-size:13px;font-weight:700;color:#205252">{{ $jenisApar }}</span>
                        </td>
                        {{-- 3. TIPE (DCP / CA dengan warna berbeda) --}}
                        <td>
                            <span class="badge" style="font-size:11px;font-weight:600;padding:3px 9px;background:{{ $isCa ? '#ecfeff' : '#fee2e2' }};color:{{ $isCa ? '#0e7490' : '#991b1b' }};border:1px solid {{ $isCa ? '#a5f3fc' : '#fca5a5' }}">
                                {{ $mediaTipe }}
                            </span>
                        </td>
                        {{-- 4. KADALUWARSA (tanggal-bulan-tahun) --}}
                        <td>
                            <span style="font-size:12.5px;font-weight:600;color:{{ $a->expiry_date && $a->expiry_date < date('Y-m-d') ? '#c53030' : 'var(--ink)' }}">
                                {{ $expDate }}
                            </span>
                        </td>
                    @else
                        {{-- 2. JENIS (Semua Kategori tanpa kolom Tipe) --}}
                        <td><span style="font-size:13px;font-weight:550;color:#205252">{{ $a->type }}</span></td>
                    @endif

                    {{-- LOKASI --}}
                    <td><b>{{ $a->area }}</b></td>

                    {{-- KONDISI (terhubung dengan hasil checklist terbaru) --}}
                    <td><span class="badge {{ $a->status }}">{{ $a->status }}</span></td>

                    {{-- DETAIL QR & TINDAKAN --}}
                    <td style="text-align:right">
                        <div class="row-actions" style="justify-content:flex-end;align-items:center;gap:8px">
                            <a class="text-link" href="/q/{{ $a->token }}" style="font-size:12px;font-weight:600">Detail QR <x-icon name="external" size="13"/></a>
                            
                            @if(auth()->user()->role === 'hse')
                            <details class="action-dropdown" data-popover style="position:relative;display:inline-block">
                                <summary class="button secondary compact" style="padding:4px 10px;font-size:12px;cursor:pointer;list-style:none">
                                    Tindakan <svg width="10" height="10" viewBox="0 0 12 12" fill="none" style="margin-left:2px"><path d="m3 4.5 3 3 3-3" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
                                </summary>
                                <div class="action-menu-panel" style="position:absolute;right:0;top:100%;margin-top:6px;width:265px;background:white;border:1px solid var(--line);border-radius:10px;padding:14px;box-shadow:0 12px 35px rgba(0,0,0,0.14);z-index:50;text-align:left">
                                    <div style="font-size:11px;font-weight:600;color:var(--muted);margin-bottom:8px">STATUS KONDISI</div>
                                    <form method="post" action="/assets/{{ $a->id }}/status">
                                        @csrf
                                        <input type="hidden" name="status" value="{{ $a->status === 'Siap pakai' ? 'Perlu tindakan' : 'Siap pakai' }}">
                                        <button type="submit" class="secondary" style="width:100%;justify-content:center;font-size:12px;padding:7px;background:{{ $a->status === 'Siap pakai' ? '#fdf5e6' : '#eafaf1' }}">
                                            Ubah ke: <b>{{ $a->status === 'Siap pakai' ? 'Perlu tindakan' : 'Siap pakai' }}</b>
                                        </button>
                                    </form>

                                    @if($isApar)
                                    <hr style="border:0;border-top:1px solid var(--line);margin:12px 0 10px">
                                    <div style="font-size:11px;font-weight:600;color:var(--muted);margin-bottom:8px">UBAH DETAIL APAR / APAB</div>
                                    <form method="post" action="/assets/{{ $a->id }}/update-meta" style="display:flex;flex-direction:column;gap:8px">
                                        @csrf
                                        <div>
                                            <label style="font-size:11px;font-weight:600;display:block;margin-bottom:3px">Jenis (Ubah Awalan Kode)</label>
                                            <select name="apar_kind" style="width:100%;font-size:12px;padding:5px 8px;min-height:32px">
                                                <option value="APAR" @selected($jenisApar === 'APAR')>APAR</option>
                                                <option value="APAB" @selected($jenisApar === 'APAB')>APAB</option>
                                            </select>
                                        </div>
                                        <div>
                                            <label style="font-size:11px;font-weight:600;display:block;margin-bottom:3px">Tipe Media</label>
                                            <select name="media_type" style="width:100%;font-size:12px;padding:5px 8px;min-height:32px">
                                                <option value="Dry Chemical Powder (DCP)" @selected(!$isCa)>Dry Chemical Powder (DCP)</option>
                                                <option value="Clean Agent (CA)" @selected($isCa)>Clean Agent (CA)</option>
                                            </select>
                                        </div>
                                        <div>
                                            <label style="font-size:11px;font-weight:600;display:block;margin-bottom:3px">Tanggal Kadaluwarsa</label>
                                            <input type="date" name="expiry_date" value="{{ $a->expiry_date }}" style="width:100%;font-size:12px;padding:5px 8px;min-height:32px">
                                        </div>
                                        <button type="submit" style="width:100%;justify-content:center;font-size:12px;padding:7px">Simpan Perubahan</button>
                                    </form>
                                    @endif
                                    
                                    <hr style="border:0;border-top:1px solid var(--line);margin:12px 0 10px">
                                    
                                    <div style="font-size:10px;color:#c0392b;font-weight:600;margin-bottom:6px">HAPUS INVENTARIS</div>
                                    <x-delete-button compact :action="'/assets/'.$a->id" :label="'Hapus inventaris '.$a->code" :title="'Hapus inventaris?'" :message="'Inventaris '.$a->code.' akan dihapus permanen beserta riwayatnya.'"/>
                                </div>
                            </details>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="{{ $isAparView ? 7 : 5 }}" class="empty">Tidak ada inventaris yang sesuai dengan filter atau kata kunci.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Navigasi Halaman --}}
    <div class="pagination">{{ $assets->links() }}</div>
</section>
@endsection
