<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Jadwal Inspeksi K3 — {{ $start->translatedFormat('F Y') }} · SIAGA K3</title>
<style>
body {
    font-family: 'Plus Jakarta Sans', 'Segoe UI', Arial, sans-serif;
    margin: 0;
    padding: 28px;
    color: #17302f;
    background: #fff;
}
.header {
    display: flex;
    justify-content: space-between;
    align-items: flex-end;
    border-bottom: 2px solid #0f3d3e;
    padding-bottom: 14px;
    margin-bottom: 22px;
}
.header h1 {
    margin: 0 0 4px;
    font-size: 22px;
    color: #0f3d3e;
}
.header p {
    margin: 0;
    font-size: 12px;
    color: #5d6f6c;
}
.print-btn {
    padding: 8px 16px;
    background: #0f3d3e;
    color: #fff;
    border: 0;
    border-radius: 6px;
    font-size: 12px;
    font-weight: 600;
    cursor: pointer;
}
.calendar-grid {
    display: grid;
    grid-template-columns: repeat(7, 1fr);
    gap: 1px;
    background: #d5dfdf;
    border: 1px solid #d5dfdf;
    margin-bottom: 26px;
}
.cal-head {
    background: #0f3d3e;
    color: #fff;
    padding: 8px;
    text-align: center;
    font-size: 11px;
    font-weight: 700;
}
.cal-cell {
    background: #fff;
    min-height: 82px;
    padding: 6px;
    font-size: 11px;
}
.cal-cell.muted {
    background: #f7f9f9;
}
.cal-event {
    margin-top: 4px;
    padding: 4px 5px;
    border-radius: 4px;
    font-size: 9.5px;
    line-height: 1.3;
}
.cal-event.done {
    background: #dcfce7;
    color: #166534;
    border-left: 2px solid #16a34a;
}
.cal-event.pending {
    background: #fef9c3;
    color: #854d0e;
    border-left: 2px solid #eab308;
}
table {
    width: 100%;
    border-collapse: collapse;
    font-size: 12px;
}
th, td {
    border: 1px solid #d5dfdf;
    padding: 8px 10px;
    text-align: left;
}
th {
    background: #f0f5f5;
    color: #0f3d3e;
    font-weight: 700;
}
.badge-done {
    color: #166534;
    font-weight: 700;
}
.badge-pending {
    color: #92400e;
    font-weight: 700;
}
@media print {
    .no-print { display: none !important; }
    body { padding: 10px; }
}
</style>
</head>
<body>
<div class="header">
    <div>
        <div style="font-size:10px;font-weight:700;letter-spacing:1.5px;color:#108888;margin-bottom:4px">SIAGA K3 · SISTEM INSPEKSI ALAT &amp; GARDA AMAN K3</div>
        <h1>Timeline &amp; Jadwal Inspeksi K3</h1>
        <p>Periode: <b>{{ $start->translatedFormat('F Y') }}</b> &middot; Dicetak pada {{ now()->translatedFormat('d F Y H:i') }}</p>
    </div>
    <button class="print-btn no-print" onclick="window.print()">Cetak / Simpan PDF</button>
</div>

<div class="calendar-grid">
    @foreach(['Sen','Sel','Rab','Kam','Jum','Sab','Min'] as $day)
        <div class="cal-head">{{ $day }}</div>
    @endforeach
    @for($i=1;$i<$start->dayOfWeekIso;$i++)
        <div class="cal-cell muted"></div>
    @endfor
    @for($day=1;$day<=$start->daysInMonth;$day++)
        @php $date = $start->copy()->day($day)->toDateString(); @endphp
        <div class="cal-cell">
            <b>{{ $day }}</b>
            @foreach($agenda->where('date', $date) as $ev)
                <div class="cal-event {{ $ev->status === 'Selesai' ? 'done' : 'pending' }}">
                    <b>{{ $ev->title }}</b><br>
                    <span>{{ $ev->area }}</span>
                </div>
            @endforeach
        </div>
    @endfor
</div>

<h3 style="font-size:15px;margin:0 0 10px;color:#0f3d3e">Daftar Jadwal Terbaru &amp; Status Pelaksanaan</h3>
<table>
    <thead>
        <tr>
            <th style="width:100px">Tanggal</th>
            <th>Kegiatan Inspeksi</th>
            <th>Jenis</th>
            <th>Area</th>
            <th>PIC</th>
            <th style="width:90px">Status</th>
        </tr>
    </thead>
    <tbody>
        @forelse($schedules as $s)
        <tr>
            <td><b>{{ \Carbon\Carbon::parse($s->date)->format('d-m-Y') }}</b></td>
            <td>{{ $s->title }}</td>
            <td>{{ $s->category }}</td>
            <td>{{ $s->area }}</td>
            <td>{{ $s->reporter }}</td>
            <td>
                @if($s->status === 'Selesai')
                    <span class="badge-done">&#10003; Selesai</span>
                @else
                    <span class="badge-pending">Belum</span>
                @endif
            </td>
        </tr>
        @empty
        <tr><td colspan="6" style="text-align:center;color:#718181">Belum ada jadwal pada periode ini.</td></tr>
        @endforelse
    </tbody>
</table>

<script>
window.addEventListener('load', () => {
    setTimeout(() => window.print(), 350);
});
</script>
</body>
</html>
