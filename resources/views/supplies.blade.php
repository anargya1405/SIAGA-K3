@extends('layout')
@section('title','Persediaan P3K')
@section('content')
<div class="heading">
    <div>
        <div class="eyebrow">FIRST AID INVENTORY</div>
        <h1>Persediaan P3K</h1>
        <p>Pantau ketersediaan dan batas minimum persediaan di setiap kotak P3K.</p>
    </div>
</div>

@error('movement')<div class="notice error">{{ $message }}</div>@enderror

{{-- Filter Berdasarkan Tiap Inventaris Kotak P3K --}}
<div class="p3k-filter-strip" style="display:flex;gap:10px;overflow-x:auto;padding-bottom:12px;margin-bottom:20px;-webkit-overflow-scrolling:touch;">
    @foreach($p3kAssets as $p3k)
    @php $isActive = (string)$selectedAssetId === (string)$p3k->id; @endphp
    <a href="/supplies?asset_id={{ $p3k->id }}" style="display:flex;align-items:center;gap:10px;min-width:170px;padding:10px 14px;background:{{ $isActive?'var(--green)':'white' }};color:{{ $isActive?'white':'var(--ink)' }};border:1.5px solid {{ $isActive?'var(--green)':'var(--line)' }};border-radius:10px;text-decoration:none;transition:0.15s;flex-shrink:0;box-shadow:0 1px 3px rgba(0,0,0,0.05);">
        <x-asset-icon :type="'Kotak P3K'" :size="30"/>
        <div>
            <b style="font-size:15px;white-space:nowrap;display:block">{{ $p3k->code }}</b>
            <small style="font-size:11px;opacity:0.85;display:block">{{ $p3k->area }}</small>
        </div>
    </a>
    @endforeach
</div>

@if($selectedAssetId)
@php $activeBox = $p3kAssets->firstWhere('id', $selectedAssetId); @endphp
@if($activeBox)
<div style="background:#f4f9f9;border:1px solid #d4ebeb;border-radius:10px;padding:14px 18px;margin-bottom:20px;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px;">
    <div style="display:flex;align-items:center;gap:14px">
        <x-asset-icon :type="'Kotak P3K'" :size="38"/>
        <div>
            <div style="font-size:17px;font-weight:700;color:var(--ink)">{{ $activeBox->code }} &middot; {{ $activeBox->name }}</div>
            <small style="font-size:12px;color:var(--muted)">Lokasi: <b>{{ $activeBox->area }}</b> &middot; Kondisi: <span class="badge {{ $activeBox->status }}">{{ $activeBox->status }}</span></small>
        </div>
    </div>
</div>
@endif
@endif

{{-- List Small Icon Kebawah --}}
<section class="panel" style="padding:12px 20px">
    <div style="display:flex;flex-direction:column;">
        @forelse($supplies as $s)
        @php $isLow = $s->stock < $s->minimum; @endphp
        <div style="display:flex;align-items:center;justify-content:space-between;gap:14px;padding:13px 0;border-bottom:1px solid var(--line);flex-wrap:wrap;">
            <div style="display:flex;align-items:center;gap:12px;min-width:220px;flex:1">
                <span style="width:32px;height:32px;border-radius:8px;background:{{ $isLow ? '#fef2f2' : '#f0fdfa' }};border:1px solid {{ $isLow ? '#fecaca' : '#99f6e4' }};color:{{ $isLow ? '#dc2626' : '#0f766e' }};display:grid;place-items:center;flex-shrink:0">
                    <x-icon name="medical" size="16"/>
                </span>
                <div>
                    <b style="font-size:14px;color:var(--ink)">{{ $s->name }}</b>
                    @if($isLow)
                        <div style="margin-top:3px">
                            <span style="display:inline-flex;align-items:center;gap:4px;font-size:11px;font-weight:700;color:#c53030;background:#fef2f2;border:1px solid #fecaca;padding:2px 8px;border-radius:12px">
                                &#9888; Perhatian stok: kurang dari minimum!
                            </span>
                        </div>
                    @endif
                </div>
            </div>

            <div style="display:flex;align-items:center;gap:20px">
                <div style="text-align:right">
                    <span style="font-size:16px;font-weight:750;color:{{ $isLow ? '#c53030' : 'var(--ink)' }}">{{ $s->stock }} <small style="font-size:12px;font-weight:500">{{ $s->unit }}</small></span>
                    <div style="font-size:11px;color:var(--muted)">Minimum: <b>{{ $s->minimum }} {{ $s->unit }}</b></div>
                </div>

                @if(auth()->user()->role === 'hse')
                <x-delete-button compact :action="'/supplies/'.$s->id" :label="'Hapus '.$s->name" :title="'Hapus persediaan?'" :message="'Persediaan '.$s->name.' beserta seluruh riwayat mutasinya akan dihapus permanen.'"/>
                @endif
            </div>
        </div>
        @empty
        <div style="text-align:center;padding:35px;color:var(--muted)">
            Belum ada item persediaan di kotak ini.
        </div>
        @endforelse
    </div>
</section>

<section class="panel">
    <div class="panel-head">
        <div>
            <h2>Mutasi persediaan terakhir {{ $selectedAssetId ? '('.$p3kAssets->firstWhere('id', $selectedAssetId)?->code.')' : '' }}</h2>
            <p>Penambahan dan pengurangan persediaan dari hasil inspeksi berkala maupun pengambilan darurat.</p>
        </div>
    </div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Waktu</th>
                    <th>Kotak P3K</th>
                    <th>Persediaan</th>
                    <th>Mutasi</th>
                    <th>Petugas / Pengambil</th>
                    <th>Keperluan / Asal Mutasi</th>
                    @if(auth()->user()->role === 'hse')<th></th>@endif
                </tr>
            </thead>
            <tbody>
                @forelse($movements as $m)
                @php $boxAsset = $p3kAssets->firstWhere('id', $m->asset_id); @endphp
                <tr>
                    <td>{{ $m->created_at }}</td>
                    <td><b>{{ $boxAsset?->code ?? '-' }}</b> <small style="display:block;font-size:10px;color:var(--muted)">{{ $boxAsset?->area }}</small></td>
                    <td>{{ $m->name }}</td>
                    <td><span class="badge {{ $m->quantity < 0 ? 'Open' : '' }}">{{ $m->quantity > 0 ? 'Masuk +' : 'Keluar ' }}{{ $m->quantity }}</span></td>
                    <td>{{ $m->reporter }}</td>
                    <td>{{ $m->purpose }}</td>
                    @if(auth()->user()->role === 'hse')
                    <td>
                        <x-delete-button compact :action="'/stock-movements/'.$m->id" :label="'Hapus mutasi '.$m->name" :title="'Hapus mutasi?'" :message="'Mutasi '.$m->name.' ('.($m->quantity > 0 ? '+' : '').$m->quantity.') akan dihapus dan stok dikoreksi otomatis.'"/>
                    </td>
                    @endif
                </tr>
                @empty
                <tr><td colspan="7" class="empty">Belum ada mutasi persediaan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
<script src="/stock.js?v=1" defer></script>
@endsection
