@extends('layout')
@section('title', 'Detail ' . config('k3.modules.'.$entry->module))
@section('content')
<div class="heading">
    <div>
        <div class="eyebrow">
            {{ config('k3.modules.'.$entry->module) }}
            @if($entry->module === 'documents' && $entry->doc_code)
                &middot; {{ $entry->doc_code }}
            @elseif($entry->module !== 'schedule')
                &middot; #{{ $entry->id }}
            @endif
        </div>
        <h1>{{ $entry->title }}</h1>
        <p>
            @if($entry->module === 'documents')
                {{ $entry->date }}
            @else
                {{ $entry->area }} &middot; {{ $entry->date }} &middot; {{ $entry->reporter }}{{ $entry->reporter_dept ? ' ('.$entry->reporter_dept.')' : '' }}
            @endif
        </p>
    </div>
    <div class="actions">
        <a class="button secondary" href="/module/{{ $entry->module }}"><x-icon name="back" size="16"/> Kembali</a>
        @if(\App\Http\Controllers\K3Controller::deletable($entry))
            <x-delete-button :action="'/entry/'.$entry->id" :message="'“'.$entry->title.'” beserta lampirannya akan dihapus permanen dari '.config('k3.modules.'.$entry->module).'. Tindakan ini tercatat di jejak audit dan tidak dapat dibatalkan.'"/>
        @endif
    </div>
</div>

@if($entry->module === 'inspections')
    {{-- Untuk Inspeksi Rutin: Hanya Informasi Laporan (tanpa panel Tindak Lanjut di detail) --}}
    <section class="panel" style="max-width:920px">
        <div class="panel-head">
            <div>
                <h2>Informasi Laporan Inspeksi</h2>
                <p>Hasil pemeriksaan berkala di lapangan</p>
            </div>
            <span class="badge {{ $entry->category === 'Sesuai' ? 'Siap pakai' : 'Perlu tindakan' }}">
                {{ $entry->category }}
            </span>
        </div>

        <div style="margin-bottom:16px">
            <span class="badge">{{ $entry->status }}</span>
            @if($entry->asset)
                <span class="badge secondary" style="margin-left:6px">{{ $entry->asset->code }} &middot; {{ $entry->asset->type }}</span>
            @endif
        </div>

        <div class="detail-text" style="background:#f9faf9;padding:14px;border-radius:8px;border:1px solid var(--line);margin-bottom:18px">{{ $entry->description }}</div>

        @if($entry->checklist)
            <h3 style="margin:18px 0 10px;font-size:14px;color:var(--green)">Rincian Checklist Pemeriksaan</h3>
            <div style="margin-bottom:20px">
                @foreach($entry->checklist as $label => $value)
                <div class="check-row">
                    <span>{{ $label }}</span>
                    <span class="badge {{ $value === 'Sesuai' ? 'Siap pakai' : 'Perlu tindakan' }}">{{ $value }}</span>
                </div>
                @endforeach
            </div>
        @endif

        @if($entry->followup_note || $entry->followup_attachment)
            <div style="background:#f0fdf4;border:1px solid #bbf7d0;border-radius:10px;padding:16px;margin-bottom:20px">
                <h3 style="margin:0 0 8px;font-size:14px;color:#15803d">Catatan &amp; Bukti Tindak Lanjut</h3>
                @if($entry->followup_note)
                    <p style="margin:0 0 10px;font-size:13px;color:var(--ink);white-space:pre-wrap">{{ $entry->followup_note }}</p>
                @endif
                @if($entry->followup_attachment)
                    <div style="margin-top:8px">
                        @if(preg_match('/\.(jpg|jpeg|png|gif|webp)$/i', $entry->followup_attachment))
                            <img src="/entry/{{ $entry->id }}/attachment?type=followup" alt="Bukti tindak lanjut" style="max-width:340px;max-height:240px;border-radius:8px;border:1px solid #bbf7d0;display:block;margin-bottom:8px">
                        @endif
                        <a class="button secondary" style="font-size:11px;padding:5px 10px" href="/entry/{{ $entry->id }}/attachment?type=followup">
                            <x-icon name="download" size="13"/> Unduh bukti tindak lanjut
                        </a>
                    </div>
                @endif
            </div>
        @endif

        {{-- Tampilkan Lampiran Foto di Bawah + Tombol Unduh Kecil Dekat Foto --}}
        @if($entry->attachment)
            <div style="border-top:1px solid var(--line);padding-top:16px;margin-top:16px">
                <h3 style="margin:0 0 10px;font-size:13.5px;color:var(--ink)">Lampiran Bukti Lapangan</h3>
                @if(preg_match('/\.(jpg|jpeg|png|gif|webp)$/i', $entry->attachment))
                    <img src="/entry/{{ $entry->id }}/attachment?inline=1" alt="Lampiran bukti inspeksi" style="max-width:360px;max-height:260px;border-radius:10px;border:1px solid var(--line);display:block;margin-bottom:10px;object-fit:cover">
                @endif
                <a class="button secondary" style="font-size:11.5px;padding:6px 12px" href="/entry/{{ $entry->id }}/attachment">
                    <x-icon name="download" size="13"/> Unduh lampiran
                </a>
            </div>
        @endif

        @if($entry->category === 'Tidak sesuai' && $entry->asset_id && App\Http\Controllers\K3Controller::writable('inspections'))
            <div style="margin-top:20px;padding-top:16px;border-top:1px solid var(--line);display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px">
                <span style="font-size:12px;color:#c53030">Temuan ketidaksesuaian ditindaklanjuti melalui formulir inspeksi.</span>
                <a class="button" href="/module/inspections/new?asset={{ $entry->asset_id }}&followup=1" style="font-size:12.5px">
                    <x-icon name="clipboard" size="14"/> Tindak lanjuti di formulir
                </a>
            </div>
        @endif
    </section>

@elseif($entry->module === 'schedule')
    {{-- Untuk Jadwal Inspeksi: Hapus Edit Data & Tindak Lanjut umum; sisakan Tandai Jadwal Selesai di bawah --}}
    <section class="panel" style="max-width:860px;{{ $entry->status === 'Selesai' ? 'border-color:#86efac;background:#f7fef9' : '' }}">
        <div class="panel-head">
            <div>
                <h2>Detail Jadwal Inspeksi</h2>
                <p>Tanggal Pelaksanaan: <b>{{ $entry->date }}</b> &middot; Area: <b>{{ $entry->area }}</b></p>
            </div>
            <span class="badge" style="{{ $entry->status === 'Selesai' ? 'background:#dcfce7;color:#166534;border:1px solid #86efac' : 'background:#fef3c7;color:#92400e;border:1px solid #fde68a' }}">
                {{ $entry->status === 'Selesai' ? 'Selesai' : 'Belum' }}
            </span>
        </div>

        <div style="margin-bottom:14px">
            <span class="badge">{{ $entry->category }}</span>
        </div>

        <div class="detail-text" style="margin-bottom:20px">{{ $entry->description }}</div>

        @if($entry->resolution)
            <div style="background:#f0fdf4;border:1px solid #bbf7d0;border-radius:8px;padding:12px;margin-bottom:18px;font-size:13px">
                <b style="color:#166534">Catatan Pelaksanaan:</b>
                <p style="margin:4px 0 0;color:var(--ink)">{{ $entry->resolution }}</p>
            </div>
        @endif

        @if(in_array(auth()->user()->role, ['hse', 'inspector']))
            <div style="border-top:1px solid var(--line);padding-top:18px;margin-top:18px">
                <form action="/entry/{{ $entry->id }}/resolve" method="post" class="schedule-done">
                    @csrf
                    <input type="hidden" name="status" value="{{ $entry->status === 'Selesai' ? 'Open' : 'Selesai' }}">
                    <div class="field">
                        <label>Catatan pelaksanaan (opsional)</label>
                        <textarea name="resolution" rows="2">{{ old('resolution', $entry->resolution) }}</textarea>
                    </div>
                    <button type="submit" style="{{ $entry->status === 'Selesai' ? 'background:#475569' : 'background:#16a34a' }}">
                        <x-icon name="check" size="16"/> {{ $entry->status === 'Selesai' ? 'Buka kembali jadwal (Belum)' : 'Tandai jadwal selesai' }}
                    </button>
                </form>
            </div>
        @endif
    </section>

@else
    {{-- Untuk Dokumen SOP / modul lainnya --}}
    <section class="panel" style="max-width:860px">
        <div class="panel-head">
            <div>
                <h2>Informasi Dokumen</h2>
                @if($entry->doc_code)
                    <p>Kode Dokumen: <b>{{ $entry->doc_code }}</b></p>
                @endif
            </div>
            <span class="badge {{ $entry->status }}">{{ $entry->status }}</span>
        </div>
        <span class="badge">{{ $entry->category }}</span>
        <div class="detail-text" style="margin-top:14px">{{ $entry->description }}</div>

        @if($entry->attachment)
            <div style="border-top:1px solid var(--line);padding-top:16px;margin-top:18px">
                @if(preg_match('/\.(jpg|jpeg|png|gif|webp)$/i', $entry->attachment))
                    <img src="/entry/{{ $entry->id }}/attachment?inline=1" alt="Lampiran dokumen" style="max-width:360px;max-height:260px;border-radius:10px;border:1px solid var(--line);display:block;margin-bottom:10px">
                @endif
                <a class="button secondary" style="font-size:12px;padding:7px 14px" href="/entry/{{ $entry->id }}/attachment">
                    <x-icon name="download" size="14"/> Unduh dokumen / lampiran
                </a>
            </div>
        @endif

        @if(App\Http\Controllers\K3Controller::writable($entry->module) && (auth()->user()->role === 'hse' || $entry->user_id === auth()->id()))
            <p style="margin-top:18px"><a class="text-link" href="/entry/{{ $entry->id }}/edit">Edit data <x-icon name="arrow" size="14"/></a></p>
        @endif
    </section>
@endif
@endsection
