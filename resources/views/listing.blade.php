@extends('layout')
@section('title', config('k3.modules.'.$module))
@section('content')
<div class="heading">
    <div>
        <div class="eyebrow">OPERASIONAL K3</div>
        <h1>{{ config('k3.modules.'.$module) }}</h1>
        <p>Informasi terdokumentasi untuk pemantauan dan tindak lanjut yang terukur.</p>
    </div>
    <div class="actions">
        @if($module === 'inspections')
            <a class="button secondary" href="/export/inspections{{ request()->getQueryString() ? '?'.request()->getQueryString() : '' }}">
                <x-icon name="download" size="16"/> Ekspor Excel
            </a>
        @elseif($module === 'schedule')
            <a class="button secondary" href="/export/schedule{{ request()->getQueryString() ? '?'.request()->getQueryString() : '' }}" target="_blank">
                <x-icon name="printer" size="16"/> Ekspor PDF
            </a>
        @elseif($module !== 'documents')
            <a class="button secondary" href="/export/{{ $module }}"><x-icon name="download" size="16"/> Ekspor CSV</a>
        @endif

        @if(App\Http\Controllers\K3Controller::writable($module))
            <a class="button" href="/module/{{ $module }}/new{{ $selectedAsset ? '?asset='.$selectedAsset->id : '' }}">
                <x-icon name="plus" size="16"/> {{ $module === 'documents' ? 'Upload dokumen' : 'Tambah data' }}
            </a>
        @endif
    </div>
</div>

@if($module === 'schedule')
    @include('calendar')
@endif

@if($module === 'inspections')
    @php
        $activeTypeFilter = request('type');
        $allAssetsGrouped = $assets;
        if ($activeTypeFilter) {
            $allAssetsGrouped = $assets->where('type', $activeTypeFilter);
        }
        $inspectedAssetIds = \App\Models\Entry::where('module', 'inspections')->pluck('asset_id')->unique()->toArray();
        $uninspectedCount = $assets->whereNotIn('id', $inspectedAssetIds)->count();
    @endphp

    {{-- Filter Strip Kategori Inventaris untuk Inspeksi Rutin --}}
    <div class="type-filter-strip" style="display:flex;gap:10px;overflow-x:auto;padding-bottom:12px;margin-bottom:18px;-webkit-overflow-scrolling:touch;">
        <a href="/module/inspections" style="display:flex;flex-direction:column;min-width:140px;padding:12px 14px;background:{{ empty($activeTypeFilter)?'var(--green)':'white' }};color:{{ empty($activeTypeFilter)?'white':'var(--ink)' }};border:1px solid {{ empty($activeTypeFilter)?'var(--green)':'var(--line)' }};border-radius:10px;text-decoration:none;transition:0.15s;flex-shrink:0;">
            <span style="font-size:11px;font-weight:600;opacity:{{ empty($activeTypeFilter)?'0.9':'0.7' }};text-transform:uppercase;letter-spacing:0.5px">Semua Kategori</span>
            <b style="font-size:20px;margin-top:4px">{{ $assets->count() }} <small style="font-size:11px;font-weight:400">unit</small></b>
            <span style="font-size:10px;margin-top:2px;opacity:0.85">{{ $uninspectedCount }} belum diinspeksi</span>
        </a>
        @foreach(config('k3.types') as $t)
        @php
            $groupAssets = $assets->where('type', $t);
            $c = $groupAssets->count();
            $uninspectedInGroup = $groupAssets->whereNotIn('id', $inspectedAssetIds)->count();
            $isActive = $activeTypeFilter === $t;
        @endphp
        @if($c > 0 || in_array($t, ['APAR & APAB','Hidran','Emergency Exit','Emergency Response Cabinet','Kotak P3K','Eye Wash','Ruang P3K','Safety Shower']))
        <a href="/module/inspections?type={{ urlencode($t) }}" style="display:flex;align-items:center;gap:10px;min-width:185px;padding:10px 14px;background:{{ $isActive?'var(--green)':'white' }};color:{{ $isActive?'white':'var(--ink)' }};border:1.5px solid {{ $isActive?'var(--green)':'var(--line)' }};border-radius:10px;text-decoration:none;transition:0.15s;flex-shrink:0;box-shadow:0 1px 3px rgba(0,0,0,0.05);">
            <x-asset-icon :type="$t" :size="30"/>
            <div>
                <span style="font-size:11px;font-weight:600;opacity:{{ $isActive?'0.95':'0.7' }};white-space:nowrap;display:block">{{ $t }}</span>
                <b style="font-size:16px;line-height:1.2;display:block">{{ $c }} <small style="font-size:10px;font-weight:400">unit</small></b>
                <span style="font-size:10px;color:{{ $isActive?'#fbd97c':($uninspectedInGroup > 0 ? '#e53e3e' : '#38a169') }};font-weight:600">
                    {{ $uninspectedInGroup > 0 ? $uninspectedInGroup.' belum diinspeksi' : 'Semua diinspeksi' }}
                </span>
            </div>
        </a>
        @endif
        @endforeach
    </div>

    @php
        $uninspectedAssetsList = $allAssetsGrouped->whereNotIn('id', $inspectedAssetIds);
    @endphp
    @if($uninspectedAssetsList->count() > 0 && request('view') === 'uninspected')
    <div style="background:#fffaf0;border:1px solid #fbd38d;border-radius:10px;padding:16px 20px;margin-bottom:20px;">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px;flex-wrap:wrap;gap:10px">
            <div>
                <h3 style="margin:0;color:#c05621;font-size:15px">Daftar Inventaris yang Belum Diinspeksi ({{ $uninspectedAssetsList->count() }} unit)</h3>
                <p style="margin:3px 0 0;font-size:12px;color:#7b341e">Berikut adalah inventaris yang belum memiliki riwayat pemeriksaan inspeksi rutin.</p>
            </div>
            <a href="/module/inspections{{ $activeTypeFilter ? '?type='.urlencode($activeTypeFilter) : '' }}" class="button secondary" style="font-size:12px;padding:6px 12px">
                Tutup daftar belum diinspeksi
            </a>
        </div>
        <div style="display:grid;grid-template-columns:repeat(auto-fill, minmax(280px, 1fr));gap:10px;max-height:260px;overflow-y:auto;padding-right:6px">
            @foreach($uninspectedAssetsList as $unAst)
            <div style="background:white;border:1px solid #ecc94b;border-radius:8px;padding:10px 12px;display:flex;justify-content:space-between;align-items:center">
                <div>
                    <b style="font-size:13px">{{ $unAst->code }}</b>
                    <div style="font-size:11px;color:var(--muted)">{{ $unAst->type }} &middot; {{ $unAst->area }}</div>
                </div>
                @if(App\Http\Controllers\K3Controller::writable('inspections'))
                <a href="/module/inspections/new?asset={{ $unAst->id }}" class="button" style="font-size:11px;padding:5px 10px">
                    Inspeksi <x-icon name="arrow" size="12"/>
                </a>
                @endif
            </div>
            @endforeach
        </div>
    </div>
    @elseif($uninspectedCount > 0 && request('view') !== 'uninspected')
    <div style="display:flex;justify-content:space-between;align-items:center;background:#fffaf0;border:1px solid #fed7d7;border-radius:8px;padding:10px 16px;margin-bottom:18px;font-size:12px">
        <span>Terdapat <b>{{ $uninspectedAssetsList->count() }} unit</b> inventaris {{ $activeTypeFilter ? 'pada kategori '.$activeTypeFilter : '' }} yang belum pernah diinspeksi.</span>
        <a href="/module/inspections?{{ http_build_query(array_merge(request()->query(), ['view' => 'uninspected'])) }}" class="text-link" style="font-weight:700;color:#c53030">
            Lihat apa saja yang belum diinspeksi &raquo;
        </a>
    </div>
    @endif
@endif

@if($module === 'inspections' && $selectedAsset)
<div style="background:#f4f9f9;border:1px solid #d4ebeb;border-radius:10px;padding:16px 20px;margin-bottom:20px;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px;">
    <div>
        <span style="font-size:11px;font-weight:600;color:var(--green);letter-spacing:1px;text-transform:uppercase">Inventaris Terpilih</span>
        <h3 style="margin:4px 0 2px">{{ $selectedAsset->code }} &middot; {{ $selectedAsset->name }}</h3>
        <p style="margin:0;font-size:12px;color:var(--muted)">
            Lokasi: <b>{{ $selectedAsset->area }}</b> &middot; 
            Kondisi: <span class="badge {{ $selectedAsset->status }}">{{ $selectedAsset->status }}</span>
        </p>
    </div>
    <div style="display:flex;gap:10px;align-items:center">
        @if(App\Http\Controllers\K3Controller::writable('inspections'))
        <a href="/module/inspections/new?asset={{ $selectedAsset->id }}" class="button" style="font-size:12px;padding:8px 14px">
            <x-icon name="plus" size="14"/> Mulai inspeksi alat ini
        </a>
        @endif
        <a href="/module/inspections" class="button secondary" style="font-size:12px;padding:8px 14px">
            Tampilkan semua
        </a>
    </div>
</div>
@endif

<section class="panel">
    <form class="filters" method="get" action="/module/{{ $module }}">
        @if(request('type'))
            <input type="hidden" name="type" value="{{ request('type') }}">
        @endif

        @if($module === 'inspections')
            {{-- Inspeksi Rutin: Tanpa cari ID dan tanpa Semua Area; tambah filter Bulan + Inventaris + Hasil --}}
            <input type="month" name="month" value="{{ request('month') }}" aria-label="Filter bulan inspeksi" title="Pilih bulan inspeksi">

            <select name="asset_id" aria-label="Filter inventaris" style="min-width:220px;flex:1">
                <option value="">Semua inventaris ({{ $assets->count() }} unit)</option>
                @foreach($assets as $ast)
                <option value="{{ $ast->id }}" @selected(request('asset_id') == $ast->id)>
                    {{ $ast->code }} &middot; {{ $ast->name }} ({{ $ast->area }})
                </option>
                @endforeach
            </select>

            <select name="category" aria-label="Hasil Pemeriksaan" style="min-width:190px">
                <option value="">Semua hasil (Sesuai / Tidak)</option>
                <option value="Sesuai" @selected(request('category') === 'Sesuai')>Sesuai (Siap Pakai)</option>
                <option value="Tidak sesuai" @selected(request('category') === 'Tidak sesuai')>Tidak Sesuai (Perlu Tindakan)</option>
            </select>

            <button class="secondary" type="submit">Saring</button>

        @elseif($module === 'schedule')
            {{-- Jadwal Inspeksi: Cari kegiatan + Status Selesai / Belum --}}
            <input name="q" value="{{ request('q') }}" placeholder="Cari kegiatan..." aria-label="Cari kegiatan" style="flex:1">

            <select name="area" aria-label="Area">
                <option value="">Semua area</option>
                <option value="Seluruh area" @selected(request('area') === 'Seluruh area')>Seluruh area</option>
                @foreach(config('k3.areas') as $a)
                <option value="{{ $a }}" @selected(request('area') === $a)>{{ $a }}</option>
                @endforeach
            </select>

            <select name="status" aria-label="Status">
                <option value="">Semua status</option>
                <option value="Selesai" @selected(request('status') === 'Selesai')>Selesai</option>
                <option value="Open" @selected(request('status') === 'Open')>Belum</option>
            </select>

            <button class="secondary" type="submit">Saring</button>

        @elseif($module === 'documents')
            {{-- Dokumen SOP: Tanpa filter area & status, tombol Cari --}}
            <input name="q" value="{{ request('q') }}" placeholder="Cari dokumen atau nomor ID..." aria-label="Cari dokumen atau nomor ID" style="flex:1">
            <button class="secondary" type="submit">Cari</button>
        @else
            <input name="q" value="{{ request('q') }}" placeholder="Cari judul atau temuan..." aria-label="Pencarian">
            <select name="area" aria-label="Area">
                <option value="">Semua area</option>
                @foreach(config('k3.areas') as $a)
                <option value="{{ $a }}" @selected(request('area') === $a)>{{ $a }}</option>
                @endforeach
            </select>
            <button class="secondary" type="submit">Saring</button>
        @endif

        @if(request()->hasAny(['q','area','status','category','asset_id','type','view','month']))
            <a href="/module/{{ $module }}" class="text-link" style="align-self:center;font-size:12px">Reset filter</a>
        @endif
    </form>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    @if($module === 'schedule')
                        <th>Tanggal</th>
                        <th>Kegiatan</th>
                        <th>Area</th>
                        <th>Jenis</th>
                        <th>Status</th>
                        <th style="text-align:right">Aksi</th>
                    @elseif($module === 'documents')
                        <th>Kode Dokumen</th>
                        <th>Judul Dokumen</th>
                        <th>Kategori</th>
                        <th>Tanggal</th>
                        <th style="text-align:right">Aksi</th>
                    @else
                        <th>ID</th>
                        <th>Judul / Inventaris</th>
                        <th>Area</th>
                        @if($module === 'inspections')
                            <th>Hasil Checklist</th>
                            <th>Petugas</th>
                        @else
                            <th>Klasifikasi</th>
                            <th>Status</th>
                        @endif
                        <th>Tanggal</th>
                        <th style="text-align:right">Aksi</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @forelse($entries as $e)
                @if($module === 'schedule')
                    <tr style="{{ $e->status === 'Selesai' ? 'background:#f0fdf4;' : '' }}">
                        <td>
                            <b style="font-size:13px">{{ \Carbon\Carbon::parse($e->date)->format('d-m-Y') }}</b>
                        </td>
                        <td>
                            <b>{{ $e->title }}</b>
                            <div style="font-size:11px;color:var(--muted);margin-top:2px">PIC: {{ $e->reporter }}</div>
                        </td>
                        <td>{{ $e->area }}</td>
                        <td>{{ $e->category }}</td>
                        <td>
                            @if($e->status === 'Selesai')
                                <span class="badge" style="background:#dcfce7;color:#166534;border:1px solid #86efac;font-weight:700">&#10003; Selesai</span>
                            @else
                                <span class="badge" style="background:#fef3c7;color:#92400e;border:1px solid #fde68a;font-weight:600">Belum</span>
                            @endif
                        </td>
                        <td style="text-align:right">
                            <a class="text-link" href="/entry/{{ $e->id }}">Detail <x-icon name="arrow" size="13"/></a>
                        </td>
                    </tr>
                @elseif($module === 'documents')
                    <tr>
                        <td>
                            <span style="font-family:monospace;font-size:12.5px;font-weight:700;color:var(--green)">
                                {{ $e->doc_code ?: 'DOC-'.str_pad($e->id, 3, '0', STR_PAD_LEFT) }}
                            </span>
                        </td>
                        <td><b>{{ $e->title }}</b></td>
                        <td><span class="badge">{{ $e->category }}</span></td>
                        <td><span style="font-size:12px;color:var(--muted)">{{ $e->date }}</span></td>
                        <td style="text-align:right">
                            <div class="row-actions" style="justify-content:flex-end">
                                <a class="text-link" href="/entry/{{ $e->id }}">Detail <x-icon name="arrow" size="13"/></a>
                                @if(App\Http\Controllers\K3Controller::deletable($e))
                                    <x-delete-button compact :action="'/entry/'.$e->id" :label="'Hapus dokumen '.$e->title" :title="'Hapus dokumen?'" :message="'Dokumen '.$e->title.' akan dihapus.'"/>
                                @endif
                            </div>
                        </td>
                    </tr>
                @else
                    <tr>
                        <td>
                            <span style="font-family:monospace;font-size:12px;font-weight:600">
                                #{{ str_pad($e->id, 4, '0', STR_PAD_LEFT) }}
                            </span>
                        </td>
                        <td>
                            <b>{{ $e->title }}</b>
                            @if($e->asset)
                                <div style="font-size:11px;color:var(--muted);margin-top:2px">
                                    Kode: <b>{{ $e->asset->code }}</b> ({{ $e->asset->type }})
                                </div>
                            @endif
                        </td>
                        <td>{{ $e->area }}</td>
                        @if($module === 'inspections')
                            <td>
                                <span class="badge {{ $e->category === 'Sesuai' ? 'Siap pakai' : 'Perlu tindakan' }}">
                                    {{ $e->category }}
                                </span>
                            </td>
                            <td><span style="font-size:12px">{{ $e->reporter ?: '-' }}</span></td>
                        @else
                            <td>{{ $e->category }}</td>
                            <td><span class="badge {{ $e->status }}">{{ $e->status }}</span></td>
                        @endif
                        <td><span style="font-size:12px;color:var(--muted)">{{ $e->date }}</span></td>
                        <td style="text-align:right">
                            <div class="row-actions" style="justify-content:flex-end">
                                <a class="text-link" href="/entry/{{ $e->id }}">Detail <x-icon name="arrow" size="13"/></a>
                                @if(App\Http\Controllers\K3Controller::deletable($e))
                                    <x-delete-button compact :action="'/entry/'.$e->id" :label="'Hapus data #'.$e->id" :title="'Hapus data?'" :message="'Data '.config('k3.modules.'.$module).' #'.$e->id.' akan dihapus.'"/>
                                @endif
                            </div>
                        </td>
                    </tr>
                @endif
                @empty
                <tr>
                    <td colspan="7" class="empty">Belum ada data untuk ditampilkan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pagination">{{ $entries->links() }}</div>
</section>
@endsection
