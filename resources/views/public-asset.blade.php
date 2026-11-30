@extends('public-layout')
@section('title', $asset->code)
@section('content')
@php
    $isApar = str_starts_with($asset->code, 'APAR-') || str_starts_with($asset->code, 'APAB-') || in_array($asset->type, ['APAR & APAB', 'APAR', 'APAB']);
@endphp
<div class="heading">
    <div>
        <div class="eyebrow">IDENTITAS INVENTARIS</div>
        <h1 style="font-size:34px;letter-spacing:-1px;margin:6px 0">{{ $asset->code }}</h1>
    </div>
    <span class="badge {{ $asset->status }}">{{ $asset->status }}</span>
</div>

<section class="panel">
    <div class="grid equal" style="align-items:center">
        <div>
            <div style="margin-bottom:14px">
                <span style="font-size:11px;font-weight:600;color:var(--muted);text-transform:uppercase;letter-spacing:0.8px">Jenis Inventaris</span>
                <h2 style="margin:3px 0 0;font-size:18px;color:var(--ink)">{{ $asset->type }}</h2>
            </div>

            <div style="margin-bottom:14px">
                <span style="font-size:11px;font-weight:600;color:var(--muted);text-transform:uppercase;letter-spacing:0.8px">Lokasi</span>
                <p style="margin:3px 0 0;font-size:15px;font-weight:600;color:var(--ink)">{{ $asset->area }}{{ $asset->location && $asset->location !== $asset->area ? ' · '.$asset->location : '' }}</p>
            </div>

            @if($isApar)
            <div style="margin-bottom:16px">
                <span style="font-size:11px;font-weight:600;color:var(--muted);text-transform:uppercase;letter-spacing:0.8px">Kadaluwarsa</span>
                <p style="margin:3px 0 0;font-size:15px;font-weight:650;color:{{ $asset->expiry_date && $asset->expiry_date < date('Y-m-d') ? '#c53030' : 'var(--ink)' }}">
                    {{ $asset->expiry_date ? \Carbon\Carbon::parse($asset->expiry_date)->format('d-m-Y') : 'Belum diatur' }}
                </p>
            </div>
            @endif

            <div style="margin-top:18px">
                <a class="button" href="/module/inspections/new?asset={{ $asset->id }}"><x-icon name="clipboard" size="15"/> Mulai inspeksi</a>
                <p style="font-size:11px;margin-top:6px">Inspeksi memerlukan akun inspektor.</p>
            </div>
        </div>

        <div style="text-align:center">
            <img width="160" height="160" alt="QR inventaris {{ $asset->code }}" src="/qr/{{ $asset->token }}">
            <p style="font-size:10px;margin-top:8px">Scan untuk membuka identitas inventaris</p>
            <button class="secondary" onclick="window.print()">Cetak label QR</button>
        </div>
    </div>
</section>

@if($supplies->count())
<section class="panel">
    <h2>Pengambilan persediaan P3K</h2>
    <p>Catat persediaan yang diambil.</p>
    @foreach($supplies as $s)
    <details style="padding:15px 0;border-bottom:1px solid #eee">
        <summary>{{ $s->name }} · {{ $s->stock }} {{ $s->unit }} · Exp. {{ $s->expiry }}</summary>
        <form action="/stock/{{ $s->id }}" method="post" style="margin-top:20px">
            @csrf
            <input name="submission_key" type="hidden" value="{{ (string)Str::uuid() }}">
            <input name="direction" type="hidden" value="out">
            <input name="token" type="hidden" value="{{ $asset->token }}">
            <div class="field"><label>Nama pengambil</label><input name="reporter" required></div>
            <div class="field"><label>Jumlah</label><input name="quantity" type="number" min="1" max="{{ $s->stock }}" required></div>
            <div class="field"><label>Keperluan</label><input name="purpose" required></div>
            <button>Catat pengambilan</button>
        </form>
    </details>
    @endforeach
</section>
@endif

<section class="panel">
    <h2>Riwayat inspeksi</h2>
    @forelse($entries as $e)
    <div class="check-row">
        <span>{{ $e->date }}</span>
        <span class="badge {{ $e->category }}">{{ $e->category }}</span>
    </div>
    @empty
    <p>Belum ada inspeksi tercatat.</p>
    @endforelse
</section>
@endsection
