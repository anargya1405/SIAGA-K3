@extends('layout')
@section('title', config('k3.modules.'.$module))
@section('content')
@php
    $prefillEntry = $entry;
    if ($module === 'inspections' && !$prefillEntry && $asset && request('followup')) {
        $prefillEntry = \App\Models\Entry::where('module', 'inspections')
            ->where('asset_id', $asset->id)
            ->orderByDesc('date')
            ->orderByDesc('id')
            ->first();
    }
@endphp
<div class="heading">
    <div>
        <div class="eyebrow">FORMULIR DIGITAL</div>
        <h1>
            @if($module === 'documents')
                {{ $entry ? 'Edit' : 'Upload' }} Dokumen &amp; SOP
            @elseif($module === 'inspections')
                {{ $entry ? 'Edit' : (request('followup') ? 'Tindak Lanjut' : 'Pemeriksaan') }} Inspeksi Rutin
            @else
                {{ $entry ? 'Edit' : 'Tambah' }} {{ strtolower(config('k3.modules.'.$module)) }}
            @endif
        </h1>
        <p>Lengkapi informasi berikut dengan data yang valid dan dapat dipertanggungjawabkan.</p>
    </div>
    <a href="/module/{{ $module }}" class="button secondary"><x-icon name="back" size="16"/> Kembali</a>
</div>

@if($module === 'inspections' && !$asset)
<section class="panel">
    <h2>Pilih inventaris yang akan diinspeksi</h2>
    <p style="color:var(--muted);font-size:13px;margin:6px 0 16px">Pilih peralatan atau fasilitas K3 yang akan diperiksa. Checklist dan data lokasi disesuaikan otomatis dengan inventaris.</p>
    <form method="get" style="margin-top:16px">
        <div class="field">
            <label for="asset">Pilih Inventaris</label>
            <select id="asset" name="asset" required style="font-size:14px;padding:10px">
                <option value="">-- Pilih Inventaris Berdasarkan Jenis &amp; Kode --</option>
                @php $currentGroup = ''; @endphp
                @foreach($assets->sortBy('type')->values() as $a)
                    @if($currentGroup !== $a->type)
                        @if($currentGroup !== '')</optgroup>@endif
                        @php $currentGroup = $a->type; @endphp
                        <optgroup label="{{ $currentGroup }} ({{ $assets->where('type', $currentGroup)->count() }} unit)">
                    @endif
                    <option value="{{ $a->id }}">{{ $a->code }} &middot; {{ $a->name }} &middot; {{ $a->area }}</option>
                @endforeach
                @if($currentGroup !== '')</optgroup>@endif
            </select>
        </div>
        <button type="submit">Lanjutkan ke Formulir Inspeksi <x-icon name="arrow" size="15"/></button>
    </form>
</section>
@else
<form class="panel" method="post" enctype="multipart/form-data" action="/module/{{ $module }}{{ $entry ? '/'.$entry->id : '' }}">
    @csrf
    <input type="hidden" name="submission_key" value="{{ old('submission_key',(string)Str::uuid()) }}">
    
    @if($asset)
    <input type="hidden" name="asset_id" value="{{ $asset->id }}">
    @if(request('followup'))
    <input type="hidden" name="is_followup" value="1">
    @endif
    <div class="banner" style="background:#f4f9f9;border-color:#bce1e1;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px;margin-bottom:20px">
        <div style="display:flex;align-items:center;gap:12px">
            <x-asset-icon :type="$asset->type" :name="$asset->name" :size="42"/>
            <div>
                <div style="font-size:16px;font-weight:700;color:var(--ink)">
                    {{ $asset->code }} &middot; {{ $asset->name }}
                </div>
                <span style="font-size:12px;color:var(--muted)">Area: <b>{{ $asset->area }}</b> &middot; Jenis: <b>{{ $asset->type }}</b></span>
            </div>
        </div>
        <div>
            <span class="badge {{ $asset->status }}">{{ $asset->status }}</span>
        </div>
    </div>
    @endif

    @if(request('followup') && $prefillEntry)
    <div style="background:#fffaf0;border:1px solid #fbd38d;border-radius:8px;padding:12px 16px;margin-bottom:18px;font-size:12.5px;color:#7b341e">
        <b>Mode Tindak Lanjut:</b> Isian checklist di bawah ini telah dimuat dari inspeksi terakhir ({{ $prefillEntry->date }}). Perbarui poin yang sebelumnya tidak sesuai dan lengkapi kolom tindak lanjut di bagian bawah.
    </div>
    @endif

    <div class="formgrid">
        {{-- JUDUL / NAMA KEGIATAN / JENIS --}}
        @if($module === 'inspections')
            <div class="field full">
                <label for="title_display">Nama Kegiatan (Otomatis &amp; Terkunci)</label>
                <input id="title_display" type="text" value="Inspeksi {{ $asset->code }} - {{ $asset->name }}" readonly disabled style="background:#f6f5ef;cursor:not-allowed;font-weight:600;color:var(--ink)">
                <input type="hidden" name="title" value="Inspeksi {{ $asset->code }} - {{ $asset->name }}">
            </div>

        @elseif($module === 'schedule')
            {{-- JADWAL INSPEKSI: Pilihan pertama adalah Jenis Inspeksi --}}
            <div class="field">
                <label for="sched_category">Jenis Inspeksi *</label>
                <select id="sched_category" name="category" required onchange="toggleScheduleTitleMode()">
                    <option value="">-- Pilih Jenis Inspeksi --</option>
                    @foreach(config('k3.categories.schedule',[]) as $c)
                    <option value="{{ $c }}" @selected(old('category', $entry?->category) === $c)>{{ $c }}</option>
                    @endforeach
                </select>
            </div>

            <div class="field">
                <label for="date">Tanggal Pelaksanaan *</label>
                <input id="date" type="date" name="date" value="{{ old('date', $entry?->date ?? date('Y-m-d')) }}" required>
            </div>

            <div class="field full" id="sched_monthly_wrap" style="display:none">
                <label for="sched_monthly_select">Judul Inspeksi Bulanan *</label>
                <select id="sched_monthly_select" onchange="syncScheduleTitle()">
                    <option value="">-- Pilih Target Inventaris --</option>
                    <option value="Inspeksi Bulanan - Seluruh Inventaris Tanggap Darurat">Seluruh Inventaris Tanggap Darurat</option>
                    @foreach(['APAR & APAB','Hidran','Emergency Exit','Emergency Response Cabinet','Kotak P3K','Eye Wash','Ruang P3K','Safety Shower'] as $t)
                    <option value="Inspeksi Bulanan - {{ $t }}">Tiap Inventaris: {{ $t }}</option>
                    @endforeach
                </select>
            </div>

            <div class="field full" id="sched_custom_wrap">
                <label for="title">Nama / Judul Inspeksi *</label>
                <input id="title" name="title" value="{{ old('title', $entry?->title) }}" placeholder="Ketik nama kegiatan inspeksi..." required maxlength="180">
            </div>

            <div class="field">
                <label for="area">Area Kerja Terkait *</label>
                <select id="area" name="area" required>
                    <option value="">-- Pilih Area Kerja --</option>
                    <option value="Seluruh area" @selected(old('area', $entry?->area) === 'Seluruh area')>Seluruh area</option>
                    @foreach(config('k3.areas') as $a)
                    <option value="{{ $a }}" @selected(old('area', $entry?->area) === $a)>{{ $a }}</option>
                    @endforeach
                </select>
            </div>

            <div class="field">
                <label for="reporter">PIC / Penanggung Jawab *</label>
                <input id="reporter" name="reporter" value="{{ old('reporter', $entry?->reporter ?? auth()->user()->name) }}" required maxlength="100">
            </div>

            <script>
            function toggleScheduleTitleMode() {
                const cat = document.getElementById('sched_category').value;
                const monthlyWrap = document.getElementById('sched_monthly_wrap');
                const customWrap = document.getElementById('sched_custom_wrap');
                const titleInput = document.getElementById('title');
                const monthlySelect = document.getElementById('sched_monthly_select');

                if (cat === 'Inspeksi bulanan') {
                    monthlyWrap.style.display = 'block';
                    customWrap.style.display = 'none';
                    if (monthlySelect.value) {
                        titleInput.value = monthlySelect.value;
                    }
                } else {
                    monthlyWrap.style.display = 'none';
                    customWrap.style.display = 'block';
                }
            }
            function syncScheduleTitle() {
                const monthlySelect = document.getElementById('sched_monthly_select');
                const titleInput = document.getElementById('title');
                if (monthlySelect.value) {
                    titleInput.value = monthlySelect.value;
                }
            }
            document.addEventListener('DOMContentLoaded', toggleScheduleTitleMode);
            </script>

        @elseif($module === 'documents')
            <div class="field">
                <label for="doc_code">Kode Dokumen *</label>
                <input id="doc_code" name="doc_code" value="{{ old('doc_code', $entry?->doc_code) }}" placeholder="Contoh: SOP-K3-001" required maxlength="60">
            </div>
            <div class="field">
                <label for="category">Jenis Dokumen K3 *</label>
                <select id="category" name="category" required>
                    <option value="">-- Pilih Jenis Dokumen --</option>
                    @foreach(config('k3.categories.documents',[]) as $c)
                    <option value="{{ $c }}" @selected(old('category', $entry?->category) === $c)>{{ $c }}</option>
                    @endforeach
                </select>
            </div>
            <div class="field full">
                <label for="title">Judul Dokumen / Nama Standar Operasional Prosedur *</label>
                <input id="title" name="title" value="{{ old('title', $entry?->title) }}" placeholder="Contoh: SOP Tanggap Darurat & Penggunaan APAR" required maxlength="180">
            </div>
        @else
            <div class="field full">
                <label for="title">Judul / Pokok Informasi *</label>
                <input id="title" name="title" value="{{ old('title', $entry?->title) }}" placeholder="Ketik ringkasan judul..." required maxlength="180">
            </div>
        @endif

        {{-- AREA KERJA & STATUS KESIAPAN UNTUK INSPECTIONS --}}
        @if($module === 'inspections')
            <div class="field">
                <label for="area_display">Lokasi Utama (Terkunci Sesuai Inventaris)</label>
                <input id="area_display" type="text" value="{{ $asset->area }}" readonly disabled style="background:#f6f5ef;cursor:not-allowed;font-weight:600;color:var(--ink)">
                <input type="hidden" name="area" value="{{ $asset->area }}">
            </div>

            <div class="field">
                <label>Status Kesiapan Hasil Pemeriksaan</label>
                <div id="category-status-indicator" style="padding:10px 14px;border-radius:8px;font-size:13px;border:1px solid #dcd7ca;background:#f6f5ef">
                    <span style="color:var(--muted)">Otomatis ditentukan oleh hasil checklist</span>
                </div>
            </div>

            <div class="field">
                <label for="date_display">Tanggal (Hari Ini &amp; Terkunci)</label>
                <input id="date_display" type="text" value="{{ date('d F Y') }}" readonly disabled style="background:#f6f5ef;cursor:not-allowed;font-weight:600;color:var(--ink)">
                <input type="hidden" name="date" value="{{ date('Y-m-d') }}">
            </div>

            <div class="field">
                <label for="reporter">Nama Petugas / Inspektor *</label>
                <input id="reporter" name="reporter" value="{{ old('reporter', $prefillEntry?->reporter ?? '') }}" placeholder="Ketik nama Anda sebagai petugas pemeriksa" required maxlength="100">
            </div>
        @endif

        {{-- CHECKLIST INSPEKSI PERALATAN (PILIHAN RADIO BUTTON YA & TIDAK) --}}
        @if($asset && $module === 'inspections')
        <div class="full field">
            <div class="banner" style="background:#f4f9f9;border-color:#bce1e1;color:var(--ink);margin-bottom:14px">
                <div>
                    <strong style="color:var(--green)">Checklist Pemeriksaan Berkala: {{ $asset->type }}</strong>
                    <p style="margin:3px 0 0;font-size:12px;color:var(--muted)">Periksa seluruh butir berikut secara teliti di lokasi. Pilih "Ya" jika kondisi baik atau "Tidak" jika ditemukan ketidaksesuaian.</p>
                </div>
            </div>
            
            <style>
                .check-item-card {
                    padding: 14px 16px;
                    background: white;
                    border: 1px solid var(--line);
                    border-radius: 9px;
                    margin-bottom: 10px;
                    transition: border-color 0.2s, box-shadow 0.2s;
                }
                .check-item-card.has-error {
                    border-color: #fca5a5;
                    background: #fffafa;
                }
                .check-item-head {
                    display: flex;
                    justify-content: space-between;
                    align-items: center;
                    flex-wrap: wrap;
                    gap: 12px;
                }
                .check-item-options {
                    display: inline-flex;
                    gap: 8px;
                    align-items: center;
                }
                .checklist-radio-label {
                    display: inline-flex;
                    align-items: center;
                    gap: 6px;
                    padding: 6px 14px;
                    border: 1.5px solid #d5cfbf;
                    border-radius: 20px;
                    cursor: pointer;
                    font-size: 13px;
                    font-weight: 600;
                    user-select: none;
                    transition: all 0.15s ease;
                }
                .checklist-radio-label:hover {
                    background: #f7f6f2;
                }
                .checklist-radio-label.selected-yes {
                    background: #eef9f2;
                    border-color: #27ae60;
                    color: #1e7e44;
                }
                .checklist-radio-label.selected-no {
                    background: #fdf2f2;
                    border-color: #e53e3e;
                    color: #c53030;
                }
                .check-item-remark {
                    margin-top: 10px;
                    padding-top: 10px;
                    border-top: 1px dashed #fca5a5;
                }
            </style>

            @foreach(config('k3.checklists.'.$asset->type, []) as $i => $label)
            @php
                $currentVal = old('checklist.'.$i, $prefillEntry?->checklist[$label] ?? null);
            @endphp
            <div class="check-item-card" id="card_{{ $i }}">
                <div class="check-item-head">
                    <span style="font-weight:600;font-size:13.5px;color:var(--ink);flex:1">
                        {{ $i+1 }}. {{ $label }} *
                    </span>
                    <div class="check-item-options">
                        <label class="checklist-radio-label {{ $currentVal === 'Sesuai' ? 'selected-yes' : '' }}" id="label_yes_{{ $i }}">
                            <input type="radio" name="checklist[{{ $i }}]" value="Sesuai" class="inspection-check" data-index="{{ $i }}" @checked($currentVal === 'Sesuai') required style="margin:0">
                            Ya
                        </label>
                        <label class="checklist-radio-label {{ $currentVal === 'Tidak sesuai' ? 'selected-no' : '' }}" id="label_no_{{ $i }}">
                            <input type="radio" name="checklist[{{ $i }}]" value="Tidak sesuai" class="inspection-check" data-index="{{ $i }}" @checked($currentVal === 'Tidak sesuai') required style="margin:0">
                            Tidak
                        </label>
                    </div>
                </div>
                <div class="check-item-remark" id="remark_box_{{ $i }}" style="display:{{ $currentVal === 'Tidak sesuai' ? 'block' : 'none' }};">
                    <label for="remark_{{ $i }}" style="font-size:12px;font-weight:600;color:#c53030;display:block;margin-bottom:4px">
                        Keterangan temuan poin "{{ $label }}" *
                    </label>
                    <input type="text" id="remark_{{ $i }}" name="item_remarks[{{ $i }}]" class="item-remark-input" data-label="{{ $label }}" placeholder="Jelaskan ketidaksesuaian pada poin ini (misal: jarum turun, segel putus, dsb)..." style="font-size:12.5px;padding:7px 10px;border-color:#fca5a5;width:100%">
                </div>
            </div>
            @endforeach
        </div>
        @endif

        {{-- KHUSUS KOTAK P3K: PEMERIKSAAN & PENAMBAHAN PERSEDIAAN TERINTEGRASI --}}
        @if($asset && $module === 'inspections' && $asset->type === 'Kotak P3K')
        <div class="full field" style="background:#fcfbf8;border:1px solid #e9e4d6;border-radius:10px;padding:18px;margin:12px 0;">
            <div style="margin-bottom:12px">
                <h3 style="margin:0;font-size:15px;color:var(--green)">Pemeriksaan &amp; Status Persediaan P3K ({{ $asset->code }})</h3>
                <p style="margin:4px 0 0;font-size:12px;color:var(--muted)">
                    Periksa seluruh item persediaan standar. Isi <b>Stok Saat Ini</b>, kondisi <b>Kadaluwarsa</b>, dan <b>Tambah Stok</b> jika ada pengisian.
                </p>
            </div>

            @if($asset->supplies && $asset->supplies->count())
            <div class="table-wrap" style="background:white;border-radius:8px;border:1px solid var(--line);margin-bottom:12px">
                <table style="font-size:12px">
                    <thead>
                        <tr>
                            <th>Item Persediaan</th>
                            <th style="width:120px">Stok Min</th>
                            <th style="width:150px">Stok Saat Ini</th>
                            <th style="width:140px">Kadaluwarsa</th>
                            <th style="width:140px">Tambah Stok (+/-)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($asset->supplies as $s)
                        <tr>
                            <td><b>{{ $s->name }}</b></td>
                            <td><span class="badge" style="background:#f1f5f9;color:#334155;font-weight:700;font-size:11px">{{ $s->minimum }} {{ $s->unit }}</span></td>
                            <td>
                                <div style="display:flex;align-items:center;gap:6px">
                                    <input type="number" name="supply_current[{{ $s->id }}]" min="0" value="{{ old('supply_current.'.$s->id, $s->stock) }}" style="width:70px;padding:5px 8px;min-height:34px;font-size:12px;font-weight:600">
                                    <span style="font-size:11px;color:var(--muted)">{{ $s->unit }}</span>
                                </div>
                            </td>
                            <td>
                                <select name="supply_expiry_status[{{ $s->id }}]" style="font-size:12px;padding:4px 8px;min-height:34px;border-radius:6px">
                                    <option value="Sesuai">Sesuai</option>
                                    <option value="Tidak sesuai" @selected($s->expiry < date('Y-m-d'))>Tidak sesuai</option>
                                </select>
                            </td>
                            <td>
                                <div style="display:flex;align-items:center;gap:6px">
                                    <input type="number" name="supply_restock[{{ $s->id }}]" value="0" style="width:70px;padding:5px 8px;min-height:34px;font-size:12px">
                                    <span style="font-size:11px;color:var(--muted)">{{ $s->unit }}</span>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @endif

            <details style="border:1px dashed #d5cfbf;border-radius:8px;padding:10px 14px;background:white">
                <summary style="cursor:pointer;font-size:12px;font-weight:600;color:var(--green)">+ Tambah jenis obat/alat baru ke kotak ini</summary>
                <div class="formgrid" style="margin-top:10px">
                    <div class="field"><label>Nama barang baru</label><input name="new_supply_name" placeholder="Contoh: Betadine 60ml"></div>
                    <div class="field"><label>Jumlah stok awal</label><input type="number" name="new_supply_stock" min="1" placeholder="Contoh: 5"></div>
                    <div class="field"><label>Satuan</label><input name="new_supply_unit" placeholder="pcs / botol / roll" value="pcs"></div>
                    <div class="field"><label>Stok minimum</label><input type="number" name="new_supply_min" min="1" value="2"></div>
                </div>
            </details>
        </div>
        @endif

        {{-- DESKRIPSI / CATATAN --}}
        @if($module === 'inspections')
            <div class="field full">
                <label for="description" style="font-size:12px">
                    Catatan Tambahan Pemeriksaan <span style="font-size:11px;font-weight:normal;color:var(--muted)">(Opsional)</span>
                </label>
                <textarea id="description" name="description" rows="2" maxlength="5000" placeholder="Tuliskan catatan tambahan jika ada temuan umum lainnya di luar checklist..." style="font-size:12px;min-height:60px">{{ old('description', $prefillEntry?->description) }}</textarea>
            </div>
        @elseif($module === 'documents')
            <div class="field full">
                <label for="description">Deskripsi / Catatan Dokumen <span style="font-size:11px;font-weight:normal;color:var(--muted)">(Opsional)</span></label>
                <textarea id="description" name="description" maxlength="5000" placeholder="Keterangan singkat mengenai cakupan dokumen ini...">{{ old('description', $entry?->description) }}</textarea>
            </div>
        @else
            <div class="field full">
                <label for="description">Deskripsi / Catatan *</label>
                <textarea id="description" name="description" required maxlength="5000" placeholder="Jelaskan secara lengkap kondisi, kronologi, atau catatan penting...">{{ old('description', $entry?->description) }}</textarea>
            </div>
        @endif

        {{-- LAMPIRAN BERKAS / FOTO KAMERA --}}
        @if($module === 'inspections')
            <div class="field full">
                <label for="attachment">Foto Bukti Langsung Lapangan (Kamera)</label>
                <input id="attachment" type="file" name="attachment" accept="image/*" capture="environment">
                <p style="font-size:11px;color:var(--muted);margin-top:4px">
                    Ambil foto langsung melalui kamera ponsel/laptop untuk membuktikan inspeksi dilakukan secara riil di lokasi alat.
                </p>
            </div>

            {{-- KOLOM TINDAK LANJUT: Hanya muncul saat menindaklanjuti inspeksi --}}
            @if(request('followup') || ($entry && ($entry->category === 'Tidak sesuai' || $entry->followup_note || $entry->followup_attachment)))
            <div class="full field" style="background:#f6faf7;border:1px solid #cce3d4;border-radius:10px;padding:16px;margin-top:4px">
                <h3 style="margin:0 0 6px;font-size:14.5px;color:#15803d">Kolom Tindak Lanjut <span style="font-size:11px;font-weight:normal;color:var(--muted)">(Opsional)</span></h3>
                <p style="margin:0 0 12px;font-size:12px;color:var(--muted)">Isi bagian ini apabila Anda langsung melakukan perbaikan/tindak lanjut atas ketidaksesuaian di lapangan.</p>
                <div class="field" style="margin-bottom:12px">
                    <label for="followup_note" style="font-size:12px">Catatan Tindak Lanjut</label>
                    <textarea id="followup_note" name="followup_note" rows="2" maxlength="5000" placeholder="Jelaskan tindakan perbaikan yang telah dilakukan..." style="font-size:12.5px;min-height:60px">{{ old('followup_note', $entry?->followup_note) }}</textarea>
                </div>
                <div class="field" style="margin-bottom:0">
                    <label for="followup_attachment" style="font-size:12px">Bukti Foto Tindak Lanjut (Kamera / Upload Foto)</label>
                    <input id="followup_attachment" type="file" name="followup_attachment" accept="image/*">
                    <p style="font-size:11px;color:var(--muted);margin-top:4px">Bisa ambil foto langsung dari kamera atau unggah foto dari galeri/komputer (JPG/PNG maks. 5 MB).</p>
                </div>
            </div>
            @endif

        @elseif($module === 'documents')
            <div class="field full">
                <label for="attachment">Berkas Dokumen {{ $entry ? '(Opsional jika tidak diganti)' : '*' }}</label>
                <input id="attachment" type="file" name="attachment" accept=".pdf,.jpg,.jpeg,.png" @required(!$entry)>
                <p style="font-size:11px;color:var(--muted);margin-top:4px">Format berkas PDF, JPG, atau PNG &middot; Maksimal 10 MB.</p>
            </div>
        @else
            <div class="field full">
                <label for="attachment">Lampiran (Opsional)</label>
                <input id="attachment" type="file" name="attachment" accept=".jpg,.jpeg,.png,.pdf">
            </div>
        @endif
    </div>

    <div class="actions" style="display:flex;flex-direction:column;align-items:flex-start;gap:8px">
        @if($module === 'inspections')
        <div id="submit-lock-notice" style="background:#fff8db;border:1px solid #fae29f;color:#7a5a00;padding:10px 14px;border-radius:8px;font-size:12px;width:100%">
            <b>Formulir terkunci:</b> Seluruh butir checklist pemeriksaan harus dipilih (Ya atau Tidak) sebelum tombol simpan aktif.
        </div>
        @endif
        <div style="display:flex;gap:10px;align-items:center">
            <button type="submit" id="submit-btn">Simpan {{ $entry ? 'perubahan' : 'data' }}</button>
            <a class="button secondary" href="/module/{{ $module }}">Batal</a>
        </div>
    </div>
</form>

@if($module === 'inspections')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const radioInputs = document.querySelectorAll('.inspection-check');
    const submitBtn = document.getElementById('submit-btn');
    const lockNotice = document.getElementById('submit-lock-notice');
    const statusIndicator = document.getElementById('category-status-indicator');
    const descTextarea = document.getElementById('description');

    const distinctItemIndices = new Set();
    radioInputs.forEach(r => distinctItemIndices.add(r.dataset.index));
    const totalItems = distinctItemIndices.size;

    function updateInspectionFormState() {
        let chosenCount = 0;
        let hasNo = false;

        distinctItemIndices.forEach(idx => {
            const checkedRadio = document.querySelector('input.inspection-check[data-index="' + idx + '"]:checked');
            const card = document.getElementById('card_' + idx);
            const remarkBox = document.getElementById('remark_box_' + idx);
            const remarkInput = document.getElementById('remark_' + idx);
            const labelYes = document.getElementById('label_yes_' + idx);
            const labelNo = document.getElementById('label_no_' + idx);

            if (checkedRadio) {
                chosenCount++;
                if (checkedRadio.value === 'Sesuai') {
                    labelYes.classList.add('selected-yes');
                    labelNo.classList.remove('selected-no');
                    if (card) card.classList.remove('has-error');
                    if (remarkBox) remarkBox.style.display = 'none';
                    if (remarkInput) remarkInput.required = false;
                } else if (checkedRadio.value === 'Tidak sesuai') {
                    hasNo = true;
                    labelNo.classList.add('selected-no');
                    labelYes.classList.remove('selected-yes');
                    if (card) card.classList.add('has-error');
                    if (remarkBox) {
                        remarkBox.style.display = 'block';
                        if (remarkInput) remarkInput.required = true;
                    }
                }
            } else {
                if (labelYes) labelYes.classList.remove('selected-yes');
                if (labelNo) labelNo.classList.remove('selected-no');
            }
        });

        if (chosenCount < totalItems) {
            submitBtn.disabled = true;
            submitBtn.style.opacity = '0.5';
            submitBtn.style.cursor = 'not-allowed';
            if (lockNotice) lockNotice.style.display = 'block';
            if (statusIndicator) {
                statusIndicator.innerHTML = '<span style="color:var(--muted)">Belum lengkap (' + chosenCount + '/' + totalItems + ' butir diperiksa)</span>';
                statusIndicator.style.background = '#f6f5ef';
                statusIndicator.style.borderColor = '#e2ddd0';
            }
        } else {
            submitBtn.disabled = false;
            submitBtn.style.opacity = '1';
            submitBtn.style.cursor = 'pointer';
            if (lockNotice) lockNotice.style.display = 'none';

            if (statusIndicator) {
                if (hasNo) {
                    statusIndicator.innerHTML = '<span style="color:#c53030;font-weight:700">&#9888; Perlu Tindakan (Ditemukan Ketidaksesuaian)</span>';
                    statusIndicator.style.background = '#feeeee';
                    statusIndicator.style.borderColor = '#fad2d2';
                } else {
                    statusIndicator.innerHTML = '<span style="color:var(--green);font-weight:700">&#10003; Siap Pakai (Seluruh Butir Sesuai)</span>';
                    statusIndicator.style.background = '#eef9f2';
                    statusIndicator.style.borderColor = '#c7ebd2';
                }
            }
        }
    }

    radioInputs.forEach(radio => {
        radio.addEventListener('change', updateInspectionFormState);
    });

    const remarkInputs = document.querySelectorAll('.item-remark-input');
    remarkInputs.forEach(input => {
        input.addEventListener('input', updateInspectionFormState);
    });

    updateInspectionFormState();

    const form = document.querySelector('form.panel');
    if (form) {
        form.addEventListener('submit', function() {
            let combinedRemarks = [];
            document.querySelectorAll('.item-remark-input').forEach(input => {
                const idx = input.id.replace('remark_', '');
                const isNo = document.querySelector('input.inspection-check[data-index="' + idx + '"]:checked')?.value === 'Tidak sesuai';
                if (isNo) {
                    const text = input.value.trim() || 'Kondisi tidak memenuhi standar.';
                    combinedRemarks.push('- ' + input.dataset.label + ': ' + text);
                }
            });

            if (combinedRemarks.length > 0) {
                const extraNote = descTextarea ? descTextarea.value.trim() : '';
                let finalDesc = combinedRemarks.join('\n');
                if (extraNote) {
                    finalDesc += '\n\nCatatan Tambahan:\n' + extraNote;
                }
                if (descTextarea) descTextarea.value = finalDesc;
            }
        });
    }
});
</script>
@endif
@endif
@endsection
