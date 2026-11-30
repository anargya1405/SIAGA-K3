@extends('layout')
@section('title','Jejak audit')
@section('content')
<div class="heading">
    <div>
        <div class="eyebrow">AKUNTABILITAS DATA</div>
        <h1>Jejak audit</h1>
        <p>Riwayat aktivitas perubahan data pada sistem.</p>
    </div>
    @if($logs->total() > 0)
    <div class="actions">
        <x-delete-button :action="'/audit'" :label="'Hapus Semua Riwayat'" :title="'Hapus seluruh jejak audit?'" :message="'Semua riwayat aktivitas sistem akan dihapus permanen. Tindakan ini tidak dapat dibatalkan.'"/>
    </div>
    @endif
</div>

<section class="panel">
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Waktu</th>
                    <th>Pengguna</th>
                    <th>Aktivitas</th>
                    <th>Detail</th>
                    <th style="text-align:right">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($logs as $l)
                <tr>
                    <td>{{ $l->created_at }}</td>
                    <td>{{ $l->user_name ?? ($l->user_id ? 'User #'.$l->user_id : 'Lapangan') }}</td>
                    <td><b>{{ $l->action }}</b></td>
                    <td>{{ $l->detail }}</td>
                    <td style="text-align:right">
                        <x-delete-button compact :action="'/audit/'.$l->id" :label="'Hapus'" :title="'Hapus riwayat ini?'" :message="'Catatan aktivitas #'.$l->id.' akan dihapus permanen.'"/>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="empty">Belum ada aktivitas.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="pagination">{{ $logs->links() }}</div>
</section>
@endsection
