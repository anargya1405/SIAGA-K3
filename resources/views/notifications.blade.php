@if(auth()->user()->role!=='management')
@php
$role=auth()->user()->role;
$notifications=collect();
$today=now()->startOfDay();
$readKeys = \Illuminate\Support\Facades\DB::table('notification_reads')
    ->where('user_id', auth()->id())
    ->pluck('notif_key')
    ->toArray();

$scheduleQuery=\App\Models\Entry::where('module','schedule')->where('status','Open')->where('date','<=',now()->addDays(7)->toDateString());
if($role==='head')$scheduleQuery->where('area',auth()->user()->area);
foreach($scheduleQuery->orderBy('date')->limit(10)->get() as $n){
 $key = 'sched_'.$n->id;
 if(in_array($key, $readKeys)) continue;
 $days=(int)$today->diffInDays(\Carbon\Carbon::parse($n->date)->startOfDay(),false);
 $when=$days<0?'Terlambat '.abs($days).' hari':($days===0?'Hari ini':($days===1?'Besok':$days.' hari lagi'));
 $notifications->push(['key'=>$key,'title'=>$n->title,'sub'=>$n->area.' · '.\Carbon\Carbon::parse($n->date)->translatedFormat('d M Y'),'url'=>'/entry/'.$n->id,'tag'=>$when,'level'=>$days<0?'late':($days<=1?'soon':'plan'),'kind'=>'Jadwal inspeksi']);
}

if(in_array($role,['hse','head'])){
 $query=\App\Models\Entry::where('module','inspections')->where('category','Tidak sesuai');
 if($role==='head')$query->where('area',auth()->user()->area);
 foreach($query->latest()->limit(8)->get() as $n){
  $key = 'insp_'.$n->id;
  if(in_array($key, $readKeys)) continue;
  $notifications->push(['key'=>$key,'title'=>$n->title,'sub'=>$n->area.' · '.$n->date,'url'=>'/module/inspections/new?asset='.$n->asset_id.'&followup=1','tag'=>'Perlu tindak lanjut','level'=>'late','kind'=>'Inspeksi tidak sesuai']);
 }
}

if($role==='hse'){
 foreach(\App\Models\Supply::where(fn($q)=>$q->whereColumn('stock','<=','minimum')->orWhere('expiry','<=',now()->addDays(30)->toDateString()))->limit(8)->get() as $n){
  $key = 'sup_'.$n->id;
  if(in_array($key, $readKeys)) continue;
  $notifications->push(['key'=>$key,'title'=>$n->name,'sub'=>'Stok '.$n->stock.' '.$n->unit.' · Exp. '.$n->expiry,'url'=>'/supplies','tag'=>$n->stock<=$n->minimum?'Stok menipis':'Segera kedaluwarsa','level'=>'soon','kind'=>'Persediaan P3K']);
 }
}
$urgent=$notifications->where('kind','Jadwal inspeksi')->whereIn('level',['late','soon']);
$showToast=$urgent->isNotEmpty()&&!session('schedule_toast_shown');
if($showToast)session(['schedule_toast_shown'=>true]);
@endphp
<details class="notifications" id="notif-dropdown">
    <summary aria-label="Pengingat, {{ $notifications->count() }} item">
        <x-icon name="bell" size="20"/>
        <span class="badge notif-count{{ $urgent->isNotEmpty()?' urgent':'' }}" id="notif-badge-count" style="{{ $notifications->count() ? '' : 'display:none' }}">{{ $notifications->count() }}</span>
    </summary>
    <div class="notification-list">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:10px">
            <h3 style="margin:0">Pengingat &amp; tindak lanjut</h3>
            @if($notifications->count() > 0)
            <button type="button" onclick="markAllNotifRead()" id="mark-all-notif-btn" style="background:transparent;color:var(--green);border:0;padding:4px 6px;font-size:11px;font-weight:600;cursor:pointer">Tandai semua selesai</button>
            @endif
        </div>
        <div id="notif-items-container">
            @forelse($notifications as $n)
            <div class="notif-row" data-notif-key="{{ $n['key'] }}" style="border-bottom:1px solid var(--line);padding:10px 0;display:flex;flex-direction:column;gap:4px">
                <a href="{{ $n['url'] }}" class="notif-item {{ $n['level'] }}" style="border:0;padding:0">
                    <span class="notif-kind">{{ $n['kind'] }}</span>
                    <b>{{ $n['title'] }}</b>
                    <small>{{ $n['sub'] }}</small>
                    <span class="notif-tag">{{ $n['tag'] }}</span>
                </a>
                <div style="display:flex;justify-content:flex-end;margin-top:4px">
                    <button type="button" onclick="markNotifRead('{{ $n['key'] }}', this)" style="background:#f4f7f7;color:#1f6161;border:1px solid #d5e2e2;border-radius:6px;padding:3px 9px;font-size:10.5px;font-weight:600;cursor:pointer">
                        &#10003; Tandai sudah dibaca / selesai
                    </button>
                </div>
            </div>
            @empty
            <p id="notif-empty-msg" style="font-size:12px;color:var(--muted)">Tidak ada pengingat saat ini.</p>
            @endforelse
        </div>
    </div>
</details>
<script>
function updateNotifBadgeCount() {
    const rows = document.querySelectorAll('#notif-items-container .notif-row');
    const badge = document.getElementById('notif-badge-count');
    const container = document.getElementById('notif-items-container');
    const markAllBtn = document.getElementById('mark-all-notif-btn');
    if (badge) {
        badge.textContent = rows.length;
        badge.style.display = rows.length > 0 ? '' : 'none';
    }
    if (rows.length === 0) {
        if (markAllBtn) markAllBtn.style.display = 'none';
        if (container && !document.getElementById('notif-empty-msg')) {
            container.innerHTML = '<p id="notif-empty-msg" style="font-size:12px;color:var(--muted)">Semua pengingat telah ditandai selesai.</p>';
        }
    }
}
function markNotifRead(key, btn) {
    if (btn) { btn.disabled = true; btn.textContent = 'Menyimpan...'; }
    fetch('/notifications/read', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json'
        },
        body: JSON.stringify({ key: key })
    }).then(r => {
        if (r.ok) {
            const row = btn.closest('.notif-row');
            if (row) row.remove();
            updateNotifBadgeCount();
        }
    });
}
function markAllNotifRead() {
    const keys = Array.from(document.querySelectorAll('#notif-items-container .notif-row')).map(el => el.dataset.notifKey);
    if (!keys.length) return;
    fetch('/notifications/read-all', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json'
        },
        body: JSON.stringify({ keys: keys })
    }).then(r => {
        if (r.ok) {
            document.querySelectorAll('#notif-items-container .notif-row').forEach(el => el.remove());
            updateNotifBadgeCount();
        }
    });
}
</script>
@if($showToast)
<div class="schedule-toast" role="status" aria-live="polite"><div class="schedule-toast-icon"><x-icon name="calendar" size="22"/></div><div><b>{{ $urgent->count() }} jadwal inspeksi perlu perhatian</b>@foreach($urgent->take(3) as $u)<a href="{{ $u['url'] }}">{{ $u['title'] }} <span class="notif-tag {{ $u['level'] }}">{{ $u['tag'] }}</span></a>@endforeach</div><button type="button" class="toast-close" aria-label="Tutup pengingat" onclick="this.closest('.schedule-toast').remove()"><x-icon name="close" size="16"/></button></div><script>(()=>{const t=document.currentScript.previousElementSibling;document.body.appendChild(t);setTimeout(()=>t.isConnected&&t.classList.add('leaving'),12000);setTimeout(()=>t.remove(),12600);})()</script>
@endif
@endif
