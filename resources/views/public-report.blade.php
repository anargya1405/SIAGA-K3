@extends('public-layout')
@section('title','Laporkan bahaya')
@section('content')
<div class="eyebrow">SUARA ANDA MEMBUAT PERBEDAAN</div>
<h1>Laporkan potensi bahaya</h1>
<p>Sampaikan kondisi atau tindakan tidak aman kepada tim HSE agar segera ditindaklanjuti demi keselamatan bersama.</p>

<form class="panel" method="post" action="/lapor" enctype="multipart/form-data">
    @csrf
    <input name="submission_key" type="hidden" value="{{ old('submission_key',(string)Str::uuid()) }}">
    <input type="hidden" name="date" value="{{ date('Y-m-d') }}">

    <div class="field">
        <label>Judul Laporan Bahaya *</label>
        <input name="title" value="{{ old('title') }}" required maxlength="180" placeholder="Contoh: Kabel terkelupas di area manufaktur">
    </div>

    <div class="formgrid">
        <div class="field">
            <label>Nama Pelapor *</label>
            <input name="reporter" value="{{ old('reporter') }}" required maxlength="100" placeholder="Ketik nama lengkap Anda">
        </div>
        <div class="field">
            <label>Bagian / Departemen Pelapor *</label>
            <input name="reporter_dept" value="{{ old('reporter_dept') }}" required maxlength="100" placeholder="Contoh: Manufaktur / Maintenance / Logistik">
        </div>
        <div class="field">
            <label>Area Lokasi Temuan *</label>
            <select name="area" required>
                @foreach(config('k3.areas') as $a)
                <option @selected(old('area')===$a)>{{ $a }}</option>
                @endforeach
            </select>
        </div>
        <div class="field">
            <label>Kategori Bahaya *</label>
            <select name="category" required>
                @foreach(config('k3.categories.reports') as $c)
                <option @selected(old('category')===$c)>{{ $c }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <div class="field">
        <label>Detail Lokasi & Uraian Bahaya *</label>
        <textarea name="description" required maxlength="5000" placeholder="Jelaskan kondisi tidak aman atau tindakan bahaya yang diamati...">{{ old('description') }}</textarea>
    </div>

    <div class="field">
        <label>Foto Pendukung (Kamera atau Berkas, maks. 5 MB)</label>
        <input name="attachment" type="file" accept="image/*,.pdf">
        <p style="font-size:11px;color:var(--muted);margin-top:4px">Bisa menggunakan foto langsung dari kamera atau mengunggah gambar yang tersimpan.</p>
    </div>

    <p style="font-size:11px;color:var(--muted)">Laporan yang dikirim akan diverifikasi oleh tim HSE dan penanggung jawab area.</p>
    <button type="submit">Kirim Laporan <x-icon name="arrow" size="15"/></button>
</form>
@endsection
