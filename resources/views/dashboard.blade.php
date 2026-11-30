@extends('layout') @section('title','Dashboard K3') @section('content')
@php
$total = $assets->count();
$done = $inspections->pluck('asset_id')->unique()->count();
$pct = $total ? round($done / $total * 100) : 0;
$sesuai = $inspections->where('category', 'Sesuai')->count();
$tidakSesuai = $inspections->where('category', 'Tidak sesuai')->count();
$perluTindakanAssets = $assets->where('status', 'Perlu tindakan')->count();
$latestActivities = \App\Models\Entry::where('module', 'inspections')->orderByDesc('updated_at')->orderByDesc('id')->limit(6)->get();
@endphp
<div class="heading">
    <div>
        <div class="eyebrow">OVERVIEW KESELAMATAN KERJA</div>
        <h1>Dashboard K3</h1>
        <p>Pantau kesiapan dan wujudkan lingkungan kerja yang aman.</p>
    </div>
    <div class="actions">
        <form><input aria-label="Periode dashboard" type="month" name="month" value="{{ $month }}" onchange="this.form.submit()"></form>
        <button class="secondary" onclick="window.print()"><x-icon name="printer" size="16"/> Cetak laporan</button>
    </div>
</div>

<section class="hero-overview">
    <div>
        <div class="eyebrow">WORKPLACE SAFETY OVERVIEW</div>
        <h2>Kesiapan yang terpantau.<br>Tindakan yang terarah.</h2>
        <p>{{ $perluTindakanAssets ? $perluTindakanAssets.' inventaris memerlukan tindakan/perbaikan. Pastikan inspeksi rutin berjalan dan temuan segera ditangani.' : 'Semua inventaris yang terdaftar dalam kondisi siap pakai. Tetap lakukan inspeksi rutin secara berkala.' }}</p>
    </div>
    <div class="hero-right">
        <div class="hero-status"><x-icon name="shield" size="15"/> Periksa. Catat. Amankan.</div>
        <a class="button" href="/module/inspections">Tinjau inspeksi rutin <x-icon name="arrow" size="16"/></a>
    </div>
</section>

<div class="stats">
    <div class="stat">
        <span class="symbol"><x-icon name="box" size="20"/></span>
        <small>Total inventaris</small>
        <div class="number">{{ $total }}</div>
        <div class="trend">Peralatan terdaftar di seluruh area</div>
    </div>
    <div class="stat">
        <span class="symbol"><x-icon name="clipboard" size="20"/></span>
        <small>Cakupan inspeksi</small>
        <div class="number">{{ $pct }}%</div>
        <div class="trend">{{ $done }} dari {{ $total }} inventaris diinspeksi</div>
    </div>
    <div class="stat">
        <span class="symbol"><x-icon name="check" size="20"/></span>
        <small>Hasil inspeksi sesuai</small>
        <div class="number">{{ $sesuai }}</div>
        <div class="trend">Peralatan memenuhi seluruh checklist</div>
    </div>
    <div class="stat">
        <span class="symbol"><x-icon name="alert" size="20"/></span>
        <small>Perlu tindakan</small>
        <div class="number">{{ $perluTindakanAssets }}</div>
        <div class="trend">Inventaris kondisi perlu tindakan</div>
    </div>
</div>

<div class="grid">
    <section class="panel">
        <div class="panel-head">
            <div>
                <h2>Cakupan inspeksi</h2>
                <p>Inventaris yang diperiksa dalam periode terpilih</p>
            </div>
            <span class="badge">BULANAN</span>
        </div>
        <div class="donut" style="--value:{{ $pct }}">
            <div class="donut-center">
                <strong>{{ $pct }}<span style="font-size:18px">%</span></strong>
                <small>Sudah diinspeksi</small>
            </div>
        </div>
        <div class="legend">
            <span><i class="dot"></i>Sudah &middot; {{ $done }}</span>
            <span><i class="dot" style="background:#dfe8e4"></i>Belum &middot; {{ max(0, $total - $done) }}</span>
        </div>
        <p style="text-align:center;font-size:11px;margin-top:22px">
            {{ $sesuai }} dari {{ $inspections->count() }} hasil inspeksi dinyatakan sesuai.
        </p>
    </section>

    <section class="panel">
        <div class="panel-head">
            <div>
                <h2>Status kesiapan per kategori inventaris</h2>
                <p>Kondisi siap pakai dan perlu tindakan per jenis alat</p>
            </div>
            <span class="badge secondary">Total {{ $total }} Unit</span>
        </div>
        <div style="display:flex;flex-direction:column;gap:14px;margin-top:10px">
            @foreach(config('k3.types') as $type)
            @php
            $typeAssets = $assets->where('type', $type);
            $typeTotal = $typeAssets->count();
            if ($typeTotal === 0) continue;
            $typeReady = $typeAssets->where('status', 'Siap pakai')->count();
            $typeWarn = $typeAssets->where('status', 'Perlu tindakan')->count();
            $pctReady = round($typeReady / $typeTotal * 100);
            @endphp
            <div style="font-size:12px">
                <div style="display:flex;justify-content:space-between;margin-bottom:5px">
                    <span style="font-weight:600">{{ $type }}</span>
                    <span><strong style="color:var(--green)">{{ $typeReady }}</strong> Siap / <strong>{{ $typeTotal }}</strong> Total @if($typeWarn > 0)<span style="color:#c53030;font-weight:700"> ({{ $typeWarn }} Perlu Tindakan)</span>@endif</span>
                </div>
                <div style="height:8px;background:#eef3f1;border-radius:6px;overflow:hidden;display:flex">
                    <div style="width:{{ $pctReady }}%;background:var(--green);height:100%"></div>
                    <div style="width:{{ 100 - $pctReady }}%;background:#e57373;height:100%"></div>
                </div>
            </div>
            @endforeach
        </div>
        <div class="legend chart-note" style="margin-top:18px">
            <span><i class="dot"></i>Siap pakai</span>
            <span><i class="dot amber" style="background:#e57373"></i>Perlu tindakan</span>
        </div>
    </section>
</div>

<section class="panel">
    <div class="panel-head">
        <div>
            <h2>Riwayat aktivitas lapangan terbaru</h2>
            <p>Pembaruan langsung pemeriksaan inventaris oleh petugas di lapangan</p>
        </div>
        <a class="text-link" href="/module/inspections">Semua inspeksi <x-icon name="arrow" size="14"/></a>
    </div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Petugas &amp; Aktivitas</th>
                    <th>Status</th>
                    <th>Waktu</th>
                    <th>Keterangan Standar</th>
                    <th style="text-align:right">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($latestActivities as $act)
                @php
                    $actDate = \Carbon\Carbon::parse($act->date)->startOfDay();
                    $today = now()->startOfDay();
                    if ($actDate->equalTo($today)) {
                        $dateLabel = 'Hari ini';
                    } elseif ($actDate->equalTo($today->copy()->subDay())) {
                        $dateLabel = 'Kemarin';
                    } else {
                        $dateLabel = $actDate->translatedFormat('d M Y');
                    }
                    $isOk = $act->category === 'Sesuai';
                @endphp
                <tr>
                    <td>
                        <b>{{ $act->reporter ?: 'Petugas Lapangan' }}</b>
                        <span style="color:var(--muted)">melakukan</span>
                        <b>{{ $act->title }}</b>
                        <div style="font-size:11px;color:var(--muted);margin-top:2px">Area: {{ $act->area }}</div>
                    </td>
                    <td>
                        @php $isUpdated = ($act->activity_type ?? 'Ditambahkan') === 'Diperbarui'; @endphp
                        <span class="badge" style="font-size:11px;font-weight:700;padding:3px 9px;background:{{ $isUpdated ? '#fef3c7' : '#e0f2fe' }};color:{{ $isUpdated ? '#92400e' : '#0369a1' }};border:1px solid {{ $isUpdated ? '#fde68a' : '#bae6fd' }}">
                            {{ $act->activity_type ?? 'Ditambahkan' }}
                        </span>
                    </td>
                    <td>
                        <span style="font-size:12px;font-weight:600;color:var(--ink)">{{ $dateLabel }}</span>
                    </td>
                    <td>
                        @if($isOk)
                            <span style="display:inline-flex;align-items:center;gap:5px;padding:4px 10px;border-radius:14px;font-size:11.5px;font-weight:700;background:#eef9f2;color:#1e7e44;border:1px solid #bbf7d0">
                                &#10003; Memenuhi Standar (Siap Siaga)
                            </span>
                        @else
                            <span style="display:inline-flex;align-items:center;gap:5px;padding:4px 10px;border-radius:14px;font-size:11.5px;font-weight:700;background:#fef2f2;color:#c53030;border:1px solid #fecaca">
                                &#9888; Tidak Memenuhi Standar
                            </span>
                        @endif
                    </td>
                    <td style="text-align:right">
                        <a href="/entry/{{ $act->id }}" class="text-link">Detail <x-icon name="external" size="13"/></a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="empty">Belum ada aktivitas inspeksi lapangan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>

<div class="grid equal">
    <section class="panel">
        <div class="panel-head">
            <div>
                <h2>Agenda inspeksi</h2>
                <p>Jadwal pemeriksaan pada periode terpilih</p>
            </div>
            <a class="text-link" href="/module/schedule">Lihat agenda <x-icon name="arrow" size="14"/></a>
        </div>
        @forelse($entries->where('module','schedule')->sortBy('date')->take(4) as $e)
        <a class="schedule-item" href="/entry/{{ $e->id }}">
            <div class="datebox">{{ substr($e->date,8,2) }}<small>{{ strtoupper(date('M',strtotime($e->date))) }}</small></div>
            <div><b>{{ $e->title }}</b><p>{{ $e->area }} &middot; {{ $e->reporter }}</p></div>
            <span style="margin-left:auto"><x-icon name="arrow" size="16"/></span>
        </a>
        @empty
        <p>Belum ada jadwal.</p>
        @endforelse
    </section>

    <section class="panel">
        <div class="panel-head">
            <div>
                <h2>Inventaris perlu perhatian</h2>
                <p>Peralatan dengan status kondisi perlu tindakan</p>
            </div>
            <a class="text-link" href="/assets?status={{ urlencode('Perlu tindakan') }}">Lihat inventaris <x-icon name="arrow" size="14"/></a>
        </div>
        @php $needCare = $assets->where('status', 'Perlu tindakan')->take(5); @endphp
        @forelse($needCare as $ast)
        <div class="schedule-item" style="border-bottom:1px solid var(--line);padding:12px 0">
            <div style="width:38px;height:38px;border-radius:8px;background:#fef2f2;color:#dc2626;display:grid;place-items:center;font-weight:700">!</div>
            <div>
                <b>{{ $ast->code }} &middot; {{ $ast->name }}</b>
                <p style="font-size:11px;color:var(--muted);margin:2px 0 0">{{ $ast->type }} &middot; Area: {{ $ast->area }}</p>
            </div>
            <a href="/module/inspections/new?asset={{ $ast->id }}&followup=1" class="button" style="margin-left:auto;font-size:11.5px;padding:6px 12px">Tindak lanjuti <x-icon name="arrow" size="13"/></a>
        </div>
        @empty
        <p style="font-size:13px;color:var(--green)">&#10003; Semua peralatan dalam kondisi siap pakai.</p>
        @endforelse
    </section>
</div>
@endsection
