@php
$calendarMonth=request('month',date('Y-m'));try{$start=\Carbon\Carbon::createFromFormat('!Y-m',$calendarMonth);}catch(\Throwable $e){$start=now()->startOfMonth();}
$agenda=\App\Models\Entry::where('module','schedule')->whereBetween('date',[$start->toDateString(),$start->copy()->endOfMonth()->toDateString()])->get();
$detectIconType = function($title) {
    $t = strtolower($title);
    if (str_contains($t, 'apar') || str_contains($t, 'apab')) return 'APAR & APAB';
    if (str_contains($t, 'hidran')) return 'Hidran';
    if (str_contains($t, 'exit')) return 'Emergency Exit';
    if (str_contains($t, 'cabinet')) return 'Emergency Response Cabinet';
    if (str_contains($t, 'ruang p3k')) return 'Ruang P3K';
    if (str_contains($t, 'p3k')) return 'Kotak P3K';
    if (str_contains($t, 'eye')) return 'Eye Wash';
    if (str_contains($t, 'shower')) return 'Safety Shower';
    return 'Seluruh';
};
@endphp
<section class="panel">
    <div class="panel-head">
        <div>
            <h2>Kalender kegiatan</h2>
            <p>{{ $start->translatedFormat('F Y') }}</p>
        </div>
        <form><input aria-label="Bulan kalender" type="month" name="month" value="{{ $start->format('Y-m') }}" onchange="this.form.submit()"></form>
    </div>
    <div class="table-wrap">
        <div class="calendar">
            @foreach(['Sen','Sel','Rab','Kam','Jum','Sab','Min'] as $day)
                <div class="calendar-day">{{ $day }}</div>
            @endforeach
            @for($i=1;$i<$start->dayOfWeekIso;$i++)
                <div class="calendar-cell muted"></div>
            @endfor
            @for($day=1;$day<=$start->daysInMonth;$day++)
                @php $date=$start->copy()->day($day)->toDateString(); @endphp
                <div class="calendar-cell {{ $date===date('Y-m-d')?'today':'' }}">
                    <b>{{ $day }}</b>
                    @foreach($agenda->where('date',$date) as $event)
                        @php
                            $isDone = $event->status === 'Selesai';
                            $iconType = $detectIconType($event->title);
                        @endphp
                        <a href="/entry/{{ $event->id }}" class="calendar-event" style="{{ $isDone ? 'background:#dcfce7;color:#166534;border-left:3px solid #16a34a;' : 'background:#fef9c3;color:#854d0e;border-left:3px solid #eab308;' }}display:flex;align-items:flex-start;gap:6px">
                            @if($iconType !== 'Seluruh')
                                <span style="flex-shrink:0;margin-top:1px"><x-asset-icon :type="$iconType" :size="18"/></span>
                            @else
                                <span style="flex-shrink:0;margin-top:2px"><x-icon name="shield" size="14"/></span>
                            @endif
                            <span style="min-width:0">
                                <span style="display:block;font-weight:600;line-height:1.3">{{ $event->title }}</span>
                                <small style="display:block;color:{{ $isDone ? '#15803d' : '#a16207' }}">{{ $event->area }} &middot; {{ $isDone ? 'Selesai' : 'Belum' }}</small>
                            </span>
                        </a>
                    @endforeach
                </div>
            @endfor
        </div>
    </div>
</section>
