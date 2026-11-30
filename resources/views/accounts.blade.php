@extends('layout')
@section('title','Kelola akun')
@section('content')
<div class="heading"><div><div class="eyebrow">AKSES & TANGGUNG JAWAB</div><h1>Kelola akun</h1><p>Akun dan kata sandi dibuat serta dikelola langsung oleh administrator HSE. Ubah peran, area, atau hapus akun bila diperlukan.</p></div><div style="display:flex;gap:10px;align-items:center"><button type="button" onclick="const f=document.getElementById('new-account');f.hidden=!f.hidden;if(!f.hidden)f.scrollIntoView({behavior:'smooth'})"><x-icon name="plus" size="15"/> Tambah akun baru</button><span class="badge">{{ $accounts->total() }} akun</span></div></div>
@error('account')<div class="notice error">{{ $message }}</div>@enderror
@error('name')<div class="notice error">{{ $message }}</div>@enderror
@error('email')<div class="notice error">{{ $message }}</div>@enderror
@error('password')<div class="notice error">{{ $message }}</div>@enderror
@error('role')<div class="notice error">{{ $message }}</div>@enderror
@error('area')<div class="notice error">{{ $message }}</div>@enderror

<form id="new-account" @if(!$errors->has('name') && !$errors->has('email') && !$errors->has('password')) hidden @endif class="panel" method="post" action="/accounts" style="margin-bottom:24px">
@csrf
<h2>Tambah akun baru</h2>
<p class="sub" style="margin-top:-6px;margin-bottom:18px">Buat akun dan kata sandi baru untuk pengguna sistem.</p>
<div class="formgrid">
<div class="field"><label for="acc-name">Nama lengkap</label><input id="acc-name" name="name" value="{{ old('name') }}" placeholder="Contoh: Ahmad Wijaya" required maxlength="100"></div>
<div class="field"><label for="acc-email">Alamat email</label><input id="acc-email" name="email" type="email" value="{{ old('email') }}" placeholder="nama@perusahaan.com" required maxlength="255"></div>
<div class="field"><label for="acc-role">Peran</label><select id="acc-role" name="role" required>@foreach(\App\Http\Controllers\AccountController::ROLES as $value=>$label)<option value="{{ $value }}" @selected(old('role')===$value)>{{ $label }}</option>@endforeach</select></div>
<div class="field"><label for="acc-area">Area kerja (wajib untuk Head Area)</label><select id="acc-area" name="area"><option value="">Semua area / Tidak terikat</option>@foreach(config('k3.areas') as $area)<option value="{{ $area }}" @selected(old('area')===$area)>{{ $area }}</option>@endforeach</select></div>
<div class="field"><label for="acc-password">Kata sandi awal</label><input id="acc-password" name="password" type="password" placeholder="Minimal 8 karakter" required minlength="8"></div>
</div>
<div style="margin-top:16px;display:flex;gap:10px">
<button type="submit">Simpan akun</button>
<button type="button" class="secondary" onclick="document.getElementById('new-account').hidden=true">Batal</button>
</div>
</form>
<section class="panel"><div class="table-wrap"><table class="account-table"><thead><tr><th>Pengguna</th><th>Peran & area</th><th>Terdaftar</th><th></th></tr></thead><tbody>
@foreach($accounts as $account)
<tr><td><b>{{ $account->name }}</b>@if($account->id===auth()->id()) <span class="badge">Anda</span>@endif<span class="sub">{{ $account->email }}</span></td>
<td><form class="account-form" method="post" action="/accounts/{{ $account->id }}">@csrf
<select name="role" aria-label="Peran {{ $account->name }}" @disabled($account->id===auth()->id())>@foreach(\App\Http\Controllers\AccountController::ROLES as $value=>$label)<option value="{{ $value }}" @selected($account->role===$value)>{{ $label }}</option>@endforeach</select>
<select name="area" aria-label="Area {{ $account->name }}"><option value="">Semua area</option>@foreach(config('k3.areas') as $area)<option @selected($account->area===$area)>{{ $area }}</option>@endforeach</select>
@if($account->id===auth()->id())<input type="hidden" name="role" value="hse">@endif
<button type="submit" class="secondary">Simpan</button></form></td>
<td>{{ $account->created_at?->format('d M Y') }}</td>
<td>@if($account->id!==auth()->id())<x-delete-button compact :action="'/accounts/'.$account->id" :label="'Hapus akun '.$account->name" :title="'Hapus akun?'" :message="'Akun '.$account->email.' akan dihapus dan tidak bisa login lagi. Laporan dan data yang pernah dibuat akun ini tetap tersimpan.'"/>@endif</td></tr>
@endforeach
</tbody></table></div><div class="pagination">{{ $accounts->links() }}</div></section>
@endsection
