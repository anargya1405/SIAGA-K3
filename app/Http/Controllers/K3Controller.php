<?php
namespace App\Http\Controllers;
use App\Models\{Asset,Entry,Supply};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Auth,DB,Storage};
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class K3Controller extends Controller {
    public static function allowed($m){
        if($m==='incidents')return auth()->user()?->role==='hse';
        return match(auth()->user()?->role){
            'hse','management'=>true,
            'inspector'=>in_array($m,['inspections','schedule','documents','assets','supplies']),
            'head'=>in_array($m,['reports','inspections']),
            default=>false
        };
    }

    public static function writable($m){
        $r=auth()->user()?->role;
        if($r==='hse')return true;
        if($m==='incidents')return false;
        if($r==='inspector'&&in_array($m,['inspections','reports']))return true;
        if($r==='head'&&$m==='reports')return true;
        return false;
    }

    private function audit($a,$d){
        DB::table('audit_logs')->insert(['user_id'=>auth()->id(),'action'=>$a,'detail'=>$d,'created_at'=>now(),'updated_at'=>now()]);
    }

    public function login(Request $r){
        $r->merge(['email'=>mb_strtolower(trim((string)$r->input('email')))]);
        $v=$r->validate(['email'=>'required|email','password'=>'required']);
        if(!Auth::attempt($v))return back()->withErrors(['email'=>'Email atau kata sandi salah.'])->onlyInput('email');
        $r->session()->regenerate();
        return redirect()->intended('/dashboard');
    }

    public function logout(Request $r){
        Auth::logout();
        $r->session()->invalidate();
        $r->session()->regenerateToken();
        return redirect('/login');
    }

    public function dashboard(Request $r){
        if(auth()->user()->role==='head')return redirect('/module/reports');
        if(auth()->user()->role==='inspector')return redirect('/module/inspections');
        $month=$r->input('month',date('Y-m'));
        abort_unless(preg_match('/^\d{4}-(0[1-9]|1[0-2])$/',$month),422);
        $entries=Entry::where('date','like',$month.'%')->get();
        $assets=Asset::all();
        $inspections=$entries->where('module','inspections');
        return view('dashboard',compact('entries','assets','inspections','month'));
    }

    public function listing(Request $r,$module){
        abort_unless(self::allowed($module)&&isset(config('k3.modules')[$module]),403);
        $q=Entry::where('records.module',$module);
        if(auth()->user()->role==='head')$q->where('records.area',auth()->user()->area);

        foreach(['area','status'] as $f)if($r->filled($f))$q->where('records.'.$f,$r->$f);
        if($r->filled('category'))$q->where('records.category',$r->category);
        if($r->filled('month'))$q->where('records.date','like',$r->month.'%');

        if($r->filled('q')){
            if($module==='documents'){
                $q->where(fn($sub)=>$sub->where('records.title','like','%'.$r->q.'%')
                    ->orWhere('records.doc_code','like','%'.$r->q.'%')
                    ->orWhere('records.id','like','%'.$r->q.'%'));
            }else{
                $q->where('records.title','like','%'.$r->q.'%');
            }
        }
        if($r->filled('asset_id'))$q->where('records.asset_id',$r->asset_id);
        
        $selectedAsset=($module==='inspections'&&$r->filled('asset_id'))?Asset::find($r->asset_id):null;
        $assets=($module==='inspections')?Asset::orderBy('code')->get():collect();

        if($module==='inspections'){
            $q->leftJoin('assets','assets.id','=','records.asset_id')
              ->select('records.*');
            if($r->filled('type'))$q->where('assets.type',$r->type);
            $q->orderByDesc('records.date')->orderByDesc('records.id');
        }else{
            $q->orderByDesc('records.date')->orderByDesc('records.id');
        }

        return view('listing',[
            'module'=>$module,
            'entries'=>$q->paginate(15)->withQueryString(),
            'assets'=>$assets,
            'selectedAsset'=>$selectedAsset
        ]);
    }

    public function form(Request $r,$module){
        abort_unless(self::writable($module)&&isset(config('k3.modules')[$module]),403);
        $asset=$r->filled('asset')?Asset::with('supplies')->findOrFail($r->asset):null;
        return view('form',['module'=>$module,'asset'=>$asset,'assets'=>Asset::orderBy('code')->get(),'entry'=>null]);
    }

    public function edit(Entry $entry){
        abort_unless(self::writable($entry->module)&&(auth()->user()->role==='hse'||$entry->user_id===auth()->id()),403);
        return view('form',['module'=>$entry->module,'asset'=>Asset::with('supplies')->find($entry->asset_id),'assets'=>Asset::all(),'entry'=>$entry]);
    }

    public function detail(Entry $entry){
        abort_unless(self::allowed($entry->module),403);
        if(auth()->user()->role==='head')abort_unless($entry->area===auth()->user()->area,403);
        return view('detail',compact('entry'));
    }

    public function resolve(Request $r,Entry $entry){
        if($entry->module==='schedule'){
            abort_unless(in_array(auth()->user()->role,['hse','inspector']),403);
            $v=$r->validate(['status'=>'required|in:Open,Selesai','resolution'=>'nullable|string|max:5000']);
            $entry->update($v);
            $this->audit('Tindak lanjut','Jadwal #'.$entry->id.' '.$v['status']);
            return back()->with('success',$v['status']==='Selesai'?'Jadwal ditandai selesai. Pengingat tidak muncul lagi.':'Jadwal dibuka kembali.');
        }
        abort_unless(in_array($entry->module,['reports','inspections'])&&(auth()->user()->role==='hse'||(auth()->user()->role==='head'&&$entry->area===auth()->user()->area)),403);
        $v=$r->validate(['status'=>'required|in:Open,Process,Closed','resolution'=>'required|string|max:5000']);
        $entry->update($v);
        $this->audit('Tindak lanjut','Laporan #'.$entry->id.' '.$v['status']);
        return back()->with('success','Tindak lanjut tersimpan.');
    }

    public function attachment(Request $r, Entry $entry){
        $this->detail($entry);
        $path = $r->input('type') === 'followup' ? $entry->followup_attachment : $entry->attachment;
        abort_unless($path && Storage::exists($path), 404);
        if ($r->boolean('inline')) {
            return Storage::response($path);
        }
        return Storage::download($path);
    }

    public function save(Request $r,$module,?Entry $entry=null){
        $public=!auth()->check();
        abort_unless(($public&&$module==='reports')||self::writable($module),403);
        if($entry)abort_unless($entry->module===$module&&(auth()->user()->role==='hse'||$entry->user_id===auth()->id()),403);

        $rules=['submission_key'=>'required|uuid'];
        if($module==='inspections'){
            $rules['asset_id']='required|exists:assets,id';
            $rules['reporter']='required|string|max:100';
            $rules['checklist']='required|array';
            $rules['description']='nullable|string|max:5000';
            $rules['attachment']='nullable|file|mimes:jpg,jpeg,png,pdf|max:5120';
            $rules['followup_note']='nullable|string|max:5000';
            $rules['followup_attachment']='nullable|file|mimes:jpg,jpeg,png|max:5120';
        }elseif($module==='documents'){
            $rules['doc_code']='required|string|max:60';
            $rules['title']='required|string|max:180';
            $rules['category']=['required',Rule::in(config('k3.categories.documents',[]))];
            $rules['description']='nullable|string|max:5000';
            $rules['attachment']=($entry?'nullable':'required').'|file|mimes:jpg,jpeg,png,pdf|max:10240';
        }elseif($module==='schedule'){
            $rules['title']='required|string|max:180';
            $rules['area']=['required',Rule::in(array_merge(['Seluruh area'],config('k3.areas')))];
            $rules['category']=['required',Rule::in(config('k3.categories.schedule',[]))];
            $rules['reporter']='required|string|max:100';
            $rules['description']='required|string|max:5000';
            $rules['date']='required|date';
            $rules['attachment']='nullable|file|mimes:jpg,jpeg,png,pdf|max:5120';
        }else{
            $rules['title']='required|string|max:180';
            $rules['area']=['required',Rule::in(config('k3.areas'))];
            $rules['category']=['required',Rule::in(config('k3.categories.'.$module,[]))];
            $rules['reporter']='required|string|max:100';
            $rules['description']='required|string|max:5000';
            $rules['date']='required|date';
            $rules['attachment']='nullable|file|mimes:jpg,jpeg,png,pdf|max:5120';
        }

        $v=$r->validate($rules,[
            'doc_code.required'=>'Kode dokumen wajib diisi.',
            'checklist.required'=>'Checklist pemeriksaan berkala wajib dilengkapi.',
            'attachment.required'=>'Berkas dokumen wajib dilampirkan.',
        ]);

        if(!$entry&&Entry::where('submission_key',$v['submission_key'])->exists())return back()->with('success','Data sudah tersimpan.');
        unset($v['attachment'], $v['followup_attachment']);
        $v['module']=$module;
        $v['status']=$entry?->status??($module==='documents'?'Aktif':($module==='inspections'?'Selesai':'Open'));
        $v['user_id']=$entry?->user_id??auth()->id();
        $v['date']=$module==='schedule'?$r->input('date',date('Y-m-d')):($entry?$entry->date:date('Y-m-d'));
        $v['activity_type']=$entry?'Diperbarui':'Ditambahkan';

        if($module==='inspections'){
            $a=Asset::with('supplies')->findOrFail($v['asset_id']);
            $items=config('k3.checklists.'.$a->type,[]);
            $checks=$r->input('checklist',[]);
            $result=[];
            foreach($items as $i=>$label){
                $val=$checks[$i]??null;
                if(!in_array($val,['Sesuai','Tidak sesuai'])){
                    return back()->withErrors(['checklist'=>'Semua butir checklist pemeriksaan harus dipilih (Ya atau Tidak).'])->withInput();
                }
                $result[$label]=$val;
            }
            $v['title']='Inspeksi '.$a->code.' - '.$a->name;
            $v['area']=$a->area;
            $v['asset_id']=$a->id;
            $v['checklist']=$result;
            $v['category']=in_array('Tidak sesuai',$result)?'Tidak sesuai':'Sesuai';
            $desc=trim((string)$r->input('description',''));
            
            if($a->type==='Kotak P3K'){
                $currentStocks=$r->input('supply_current',[]);
                $restocks=$r->input('supply_restock',[]);
                $expiryStatuses=$r->input('supply_expiry_status',[]);
                $notes=[];
                $hasP3kIssue=false;

                foreach($a->supplies as $s){
                    $supId=$s->id;
                    $oldStock=$s->stock;
                    $enteredCurrent=isset($currentStocks[$supId])?max(0,(int)$currentStocks[$supId]):$oldStock;
                    $restockDelta=isset($restocks[$supId])?(int)$restocks[$supId]:0;
                    $finalStock=max(0,$enteredCurrent+$restockDelta);
                    $diff=$finalStock-$oldStock;

                    $expStatus=$expiryStatuses[$supId]??'Sesuai';
                    if($expStatus==='Tidak sesuai'){
                        $hasP3kIssue=true;
                        $notes[]=$s->name.' (KADALUWARSA TIDAK SESUAI)';
                    }
                    if($finalStock<$s->minimum){
                        $hasP3kIssue=true;
                        $notes[]=$s->name.' (Stok '.$finalStock.' < min '.$s->minimum.')';
                    }

                    if($diff!==0||$s->stock!==$finalStock){
                        $s->update(['stock'=>$finalStock]);
                        DB::table('stock_movements')->insert([
                            'supply_id'=>$s->id,
                            'quantity'=>$diff,
                            'reporter'=>$v['reporter'],
                            'purpose'=>'Inspeksi berkala '.$a->code.($restockDelta!==0?' (Restock '.($restockDelta>0?'+':'').$restockDelta.')':' (Koreksi fisik: '.$finalStock.')'),
                            'submission_key'=>(string)Str::uuid(),
                            'created_at'=>now(),
                            'updated_at'=>now()
                        ]);
                        $notes[]=$s->name.': '.$oldStock.' → '.$finalStock.' '.$s->unit;
                    }
                }

                if($hasP3kIssue){
                    $v['category']='Tidak sesuai';
                }

                if($r->filled('new_supply_name')&&((int)$r->input('new_supply_stock',0))>0){
                    $newS=Supply::create([
                        'asset_id'=>$a->id,
                        'name'=>trim($r->input('new_supply_name')),
                        'unit'=>trim($r->input('new_supply_unit','pcs')),
                        'stock'=>(int)$r->input('new_supply_stock'),
                        'minimum'=>(int)$r->input('new_supply_min',5),
                        'expiry'=>now()->addMonths(12)->toDateString()
                    ]);
                    DB::table('stock_movements')->insert([
                        'supply_id'=>$newS->id,
                        'quantity'=>$newS->stock,
                        'reporter'=>$v['reporter'],
                        'purpose'=>'Item baru saat inspeksi rutin '.$a->code,
                        'submission_key'=>(string)Str::uuid(),
                        'created_at'=>now(),
                        'updated_at'=>now()
                    ]);
                    $notes[]=$newS->name.' (Baru: '.$newS->stock.' '.$newS->unit.')';
                }
                if(!empty($notes))$desc.=($desc?"\n":"")."[Pemeriksaan Persediaan P3K]: ".implode('; ',$notes);
            }

            if($v['category']==='Tidak sesuai'&&$desc===''){
                return back()->withErrors(['description'=>'Keterangan temuan wajib diisi jika ada poin checklist yang Tidak sesuai.'])->withInput();
            }
            $v['description']=$desc!==''?$desc:'Kondisi fisik dan fungsi inventaris sesuai standar pemeriksaan berkala.';
            $v['followup_note']=trim((string)$r->input('followup_note','')) ?: null;
            if($r->hasFile('followup_attachment'))$v['followup_attachment']=$r->file('followup_attachment')->store('evidence');

            $hasExistingInspection = Entry::where('module', 'inspections')
                ->where('asset_id', $v['asset_id'])
                ->when($entry, fn($q) => $q->where('id', '!=', $entry->id))
                ->exists();
            if ($entry || $r->boolean('is_followup') || $hasExistingInspection) {
                $v['activity_type'] = 'Diperbarui';
            }
        }elseif($module==='documents'){
            $v['area']='Umum';
            $v['reporter']=auth()->user()?->name??'Admin HSE';
            $v['description']=trim((string)$r->input('description',''))?:'Dokumen SOP / Kebijakan';
        }

        if($r->hasFile('attachment'))$v['attachment']=$r->file('attachment')->store('evidence');

        DB::transaction(function()use($v,$entry,$module){
            $saved=$entry?tap($entry)->update($v):Entry::create($v);
            if($module==='inspections'&&!empty($v['asset_id'])){
                // Hapus data inspeksi lama pada inventaris yang sama agar tidak double dan hanya tampilkan yang terbaru
                Entry::where('module', 'inspections')
                    ->where('asset_id', $v['asset_id'])
                    ->where('id', '!=', $saved->id)
                    ->delete();
                Asset::where('id',$v['asset_id'])->update(['status'=>$v['category']==='Sesuai'?'Siap pakai':'Perlu tindakan']);
            }
            $this->audit($v['activity_type']==='Diperbarui'?'Perubahan':'Penambahan',$module.' #'.$saved->id);
        });

        if($module==='schedule'){
            $targetMonth=substr($v['date'],0,7);
            return redirect('/module/schedule?month='.$targetMonth)->with('success','Jadwal baru berhasil ditambahkan pada tanggal '.$v['date'].'.');
        }

        return redirect($public?'/lapor':'/module/'.$module)->with('success','Data berhasil disimpan.');
    }

    public function assets(Request $r){
        abort_unless(self::allowed('assets'),403);
        $typeCounts=Asset::select('type',DB::raw('count(*) as total'))->groupBy('type')->pluck('total','type')->toArray();
        $activeType=$r->input('type') ?: $r->input('filter_type');
        $q=Asset::query();
        if($activeType)$q->where('type',$activeType);
        if($r->filled('status'))$q->where('status',$r->status);
        if($r->filled('q'))$q->where(fn($q)=>$q->where('name','like','%'.$r->q.'%')->orWhere('code','like','%'.$r->q.'%'));
        return view('assets',[
            'assets'=>$q->orderBy('code')->paginate(15)->withQueryString(),
            'typeCounts'=>$typeCounts,
            'activeType'=>$r->input('type'),
            'types'=>config('k3.types')
        ]);
    }

    public function assetStatus(Request $r,Asset $asset){
        abort_unless(auth()->user()->role==='hse',403);
        $v=$r->validate(['status'=>'required|in:Siap pakai,Perlu tindakan']);
        $old=$asset->status;
        $asset->update(['status'=>$v['status']]);
        $this->audit('Ubah status inventaris',$asset->code.' ('.$asset->name.'): '.$old.' → '.$v['status']);
        return back()->with('success','Status inventaris '.$asset->code.' diubah menjadi '.$v['status'].'.');
    }

    public function assetUpdateMeta(Request $r, Asset $asset){
        abort_unless(auth()->user()->role==='hse',403);
        $v=$r->validate([
            'apar_kind'=>'required|in:APAR,APAB',
            'media_type'=>'required|in:Dry Chemical Powder (DCP),Clean Agent (CA)',
            'expiry_date'=>'nullable|date'
        ]);
        $oldCode=$asset->code;
        // Ganti hanya awalan jenisnya (APAR/APAB), nomor kode tetap
        $newCode=preg_replace('/^(APAR|APAB)-/i', $v['apar_kind'].'-', $asset->code);
        if ($newCode === $asset->code && !str_starts_with($asset->code, $v['apar_kind'].'-')) {
            $newCode = $v['apar_kind'].'-'.preg_replace('/^[A-Z]+-/', '', $asset->code);
        }
        $asset->update([
            'code'=>$newCode,
            'media_type'=>$v['media_type'],
            'expiry_date'=>$v['expiry_date'] ?: null,
            'name'=>$v['apar_kind'].' '.$v['media_type'],
        ]);
        $this->audit('Ubah detail APAR/APAB', $oldCode.' → '.$newCode.' ('.$v['media_type'].')');
        return back()->with('success','Detail inventaris '.$newCode.' berhasil diperbarui.');
    }

    public function assetSave(Request $r){
        abort_unless(auth()->user()->role==='hse',403);
        $v=$r->validate([
            'code'=>'required|max:40|unique:assets',
            'name'=>'required|max:120',
            'type'=>['required',Rule::in(config('k3.types'))],
            'area'=>['required',Rule::in(config('k3.areas'))],
            'location'=>'nullable|max:180',
            'due_date'=>'nullable|date'
        ]);
        $v['location']=$v['location']?:$v['area'];
        $v['due_date']=$v['due_date']?:now()->addMonth()->toDateString();
        $v['token']=(string)Str::uuid();
        Asset::create($v);
        $this->audit('Inventaris baru',$v['code']);
        return back()->with('success','Inventaris berhasil ditambahkan.');
    }

    public function publicAsset($token){
        $asset=Asset::where('token',$token)->firstOrFail();
        return view('public-asset',[
            'asset'=>$asset,
            'entries'=>Entry::where('asset_id',$asset->id)->where('module','inspections')->latest()->limit(8)->get(),
            'supplies'=>Supply::where('asset_id',$asset->id)->get()
        ]);
    }

    public function supplies(Request $r){
        abort_unless(self::allowed('supplies'),403);
        $p3kAssets=Asset::where('type','Kotak P3K')->orderBy('code')->get();
        $selectedAssetId=$r->input('asset_id')?:$p3kAssets->first()?->id;
        $q=Supply::with('asset');
        if($selectedAssetId)$q->where('asset_id',$selectedAssetId);
        $movementsQuery=DB::table('stock_movements')->join('supplies','supplies.id','=','stock_movements.supply_id')->select('stock_movements.*','supplies.name','supplies.asset_id');
        if($selectedAssetId)$movementsQuery->where('supplies.asset_id',$selectedAssetId);
        $movements=$movementsQuery->orderByDesc('stock_movements.id')->limit(20)->get();
        return view('supplies',['supplies'=>$q->get(),'movements'=>$movements,'p3kAssets'=>$p3kAssets,'selectedAssetId'=>$selectedAssetId]);
    }

    public function stock(Request $r,Supply $supply){
        $v=$r->validate(['quantity'=>'required|integer|min:1|max:10000','reporter'=>'required|string|max:100','purpose'=>'required|string|max:500','submission_key'=>'required|uuid','direction'=>'required|in:out,in']);
        if($v['direction']==='in')abort_unless(auth()->user()?->role==='hse',403);
        abort_unless($r->input('token')===$supply->asset->token||auth()->user()?->role==='hse',403);
        DB::transaction(function()use($v,$supply){
            if(DB::table('stock_movements')->where('submission_key',$v['submission_key'])->exists())return;
            $s=Supply::lockForUpdate()->findOrFail($supply->id);
            $delta=$v['direction']==='in'?$v['quantity']:-$v['quantity'];
            if($delta<0&&($s->expiry<date('Y-m-d')||$s->stock<-$delta))throw \Illuminate\Validation\ValidationException::withMessages(['quantity'=>'Stok tidak cukup atau kedaluwarsa.']);
            if($delta<0){abort_unless(Supply::where('id',$s->id)->where('stock','>=',-$delta)->decrement('stock',-$delta),409);}else{$s->increment('stock',$delta);}
            DB::table('stock_movements')->insert(['supply_id'=>$s->id,'quantity'=>$delta,'reporter'=>$v['reporter'],'purpose'=>$v['purpose'],'submission_key'=>$v['submission_key'],'created_at'=>now(),'updated_at'=>now()]);
        });
        return back()->with('success','Mutasi persediaan berhasil dicatat.');
    }

    public static function deletable(Entry $e){
        $u=auth()->user();
        return $u&&self::writable($e->module)&&($u->role==='hse'||$e->user_id===$u->id);
    }

    public function destroy(Entry $entry){
        abort_unless(self::deletable($entry),403);
        $module=$entry->module;$file=$entry->attachment;$label=config('k3.modules.'.$module).' #'.$entry->id.' ('.Str::limit($entry->title,60).')';
        DB::transaction(function()use($entry,$module,$label){
            $assetId=$entry->asset_id;$entry->delete();
            if($module==='inspections'&&$assetId){$last=Entry::where('module','inspections')->where('asset_id',$assetId)->orderByDesc('date')->orderByDesc('id')->first();Asset::where('id',$assetId)->update(['status'=>!$last||$last->category==='Sesuai'?'Siap pakai':'Perlu tindakan']);}
            $this->audit('Penghapusan',$label);
        });
        if($file&&Storage::exists($file))Storage::delete($file);
        return redirect('/module/'.$module)->with('success','Data berhasil dihapus.');
    }

    public function assetDelete(Asset $asset){
        abort_unless(auth()->user()->role==='hse',403);
        DB::transaction(function()use($asset){
            $supplies=Supply::where('asset_id',$asset->id)->pluck('id');
            DB::table('stock_movements')->whereIn('supply_id',$supplies)->delete();
            Supply::whereIn('id',$supplies)->delete();
            Entry::where('asset_id',$asset->id)->update(['asset_id'=>null]);
            $asset->delete();
            $this->audit('Penghapusan','Inventaris '.$asset->code.' ('.$asset->name.')');
        });
        return redirect('/assets')->with('success','Inventaris '.$asset->code.' berhasil dihapus.');
    }

    public function supplyDelete(Supply $supply){
        abort_unless(auth()->user()->role==='hse',403);
        DB::transaction(function()use($supply){
            DB::table('stock_movements')->where('supply_id',$supply->id)->delete();
            $supply->delete();
            $this->audit('Penghapusan','Persediaan '.$supply->name);
        });
        return redirect('/supplies')->with('success','Persediaan '.$supply->name.' berhasil dihapus.');
    }

    public function movementDelete($movement){
        abort_unless(auth()->user()->role==='hse',403);
        DB::transaction(function()use($movement){
            $m=DB::table('stock_movements')->lockForUpdate()->find($movement);abort_unless($m,404);
            $s=Supply::lockForUpdate()->findOrFail($m->supply_id);$next=$s->stock-$m->quantity;
            if($next<0)throw \Illuminate\Validation\ValidationException::withMessages(['movement'=>'Mutasi tidak dapat dihapus karena stok akan menjadi negatif.']);
            $s->update(['stock'=>$next]);DB::table('stock_movements')->where('id',$m->id)->delete();
            $this->audit('Penghapusan','Mutasi '.$s->name.' '.($m->quantity>0?'+':'').$m->quantity.' (stok dikoreksi menjadi '.$next.')');
        });
        return redirect('/supplies')->with('success','Mutasi dihapus dan stok sudah dikoreksi.');
    }

    public function auditLog(){
        abort_unless(auth()->user()->role==='hse',403);
        $logs = DB::table('audit_logs')
            ->leftJoin('users', 'users.id', '=', 'audit_logs.user_id')
            ->select('audit_logs.*', 'users.name as user_name')
            ->orderByDesc('audit_logs.id')
            ->paginate(30);
        return view('audit', ['logs' => $logs]);
    }

    public function auditDelete($id = null){
        abort_unless(auth()->user()->role==='hse',403);
        if ($id) {
            DB::table('audit_logs')->where('id', $id)->delete();
            return back()->with('success', 'Satu riwayat audit berhasil dihapus.');
        }
        DB::table('audit_logs')->delete();
        return back()->with('success', 'Seluruh riwayat jejak audit berhasil dihapus.');
    }

    public function markNotificationRead(Request $r){
        $key = (string)$r->input('key');
        if ($key !== '') {
            DB::table('notification_reads')->insertOrIgnore([
                'user_id' => auth()->id(),
                'notif_key' => $key,
                'created_at' => now(),
            ]);
        }
        return response()->json(['ok' => true]);
    }

    public function markAllNotificationsRead(Request $r){
        $keys = (array)$r->input('keys', []);
        foreach ($keys as $key) {
            if (is_string($key) && $key !== '') {
                DB::table('notification_reads')->insertOrIgnore([
                    'user_id' => auth()->id(),
                    'notif_key' => $key,
                    'created_at' => now(),
                ]);
            }
        }
        return response()->json(['ok' => true]);
    }

    public function export(Request $r, $module){
        abort_unless(self::allowed($module)&&isset(config('k3.modules')[$module]),403);

        if ($module === 'schedule') {
            $calendarMonth = $r->input('month', date('Y-m'));
            try { $start = \Carbon\Carbon::createFromFormat('!Y-m', $calendarMonth); } catch (\Throwable $e) { $start = now()->startOfMonth(); }
            $agenda = Entry::where('module', 'schedule')->whereBetween('date', [$start->toDateString(), $start->copy()->endOfMonth()->toDateString()])->get();
            $schedules = Entry::where('module', 'schedule')->orderByDesc('date')->orderByDesc('id')->get();
            return view('schedule-pdf', compact('start', 'agenda', 'schedules'));
        }

        if ($module === 'inspections') {
            $q = Entry::with('asset')->where('module', 'inspections');
            if ($r->filled('month')) $q->where('date', 'like', $r->month.'%');
            if ($r->filled('asset_id')) $q->where('asset_id', $r->asset_id);
            if ($r->filled('category')) $q->where('category', $r->category);
            if ($r->filled('type')) {
                $q->whereHas('asset', fn($sub) => $sub->where('type', $r->type));
            }
            $rows = $q->orderByDesc('date')->orderByDesc('id')->get();

            // Kumpulkan seluruh pertanyaan checklist yang muncul
            $allQuestions = [];
            foreach ($rows as $row) {
                if (is_array($row->checklist)) {
                    foreach (array_keys($row->checklist) as $qLabel) {
                        if (!in_array($qLabel, $allQuestions)) $allQuestions[] = $qLabel;
                    }
                }
            }

            $filename = 'laporan-inspeksi-siaga-k3' . ($r->filled('month') ? '-' . $r->month : '') . '.xls';
            return response()->streamDownload(function() use ($rows, $allQuestions) {
                echo "\xEF\xBB\xBF";
                echo '<html><head><meta charset="utf-8"><style>table{border-collapse:collapse;font-family:Arial,sans-serif;font-size:12px}th,td{border:1px solid #333;padding:6px 8px;text-align:left;vertical-align:top}th{background:#0f3d3e;color:#fff;font-weight:bold}</style></head><body>';
                echo '<table><thead><tr>';
                echo '<th>No</th><th>Tanggal</th><th>Kode Inventaris</th><th>Jenis Kategori</th><th>Area</th><th>Petugas</th><th>Hasil Akhir</th>';
                foreach ($allQuestions as $qLabel) {
                    echo '<th>' . htmlspecialchars($qLabel) . '</th>';
                }
                echo '<th>Catatan / Keterangan</th><th>Tindak Lanjut</th>';
                echo '</tr></thead><tbody>';
                foreach ($rows as $idx => $e) {
                    echo '<tr>';
                    echo '<td>' . ($idx + 1) . '</td>';
                    echo '<td>' . htmlspecialchars((string)$e->date) . '</td>';
                    echo '<td>' . htmlspecialchars((string)($e->asset?->code ?? '-')) . '</td>';
                    echo '<td>' . htmlspecialchars((string)($e->asset?->type ?? '-')) . '</td>';
                    echo '<td>' . htmlspecialchars((string)$e->area) . '</td>';
                    echo '<td>' . htmlspecialchars((string)$e->reporter) . '</td>';
                    echo '<td>' . htmlspecialchars((string)$e->category) . '</td>';
                    foreach ($allQuestions as $qLabel) {
                        $ans = $e->checklist[$qLabel] ?? '-';
                        echo '<td>' . htmlspecialchars((string)$ans) . '</td>';
                    }
                    echo '<td>' . htmlspecialchars((string)$e->description) . '</td>';
                    echo '<td>' . htmlspecialchars((string)($e->followup_note ?? '-')) . '</td>';
                    echo '</tr>';
                }
                echo '</tbody></table></body></html>';
            }, $filename, ['Content-Type' => 'application/vnd.ms-excel; charset=utf-8']);
        }

        $q=Entry::where('module',$module);
        if(auth()->user()->role==='head')$q->where('area',auth()->user()->area);
        return response()->streamDownload(function()use($q){
            $f=fopen('php://output','w');
            fputcsv($f,['ID','Judul','Area','Kategori','Status','Tanggal']);
            foreach($q->cursor() as $e)fputcsv($f,array_map(fn($s)=>preg_match('/^[=+@\x2d]/',(string)$s)?"'".$s:$s,[$e->id,$e->title,$e->area,$e->category,$e->status,$e->date]));
            fclose($f);
        },$module.'.csv');
    }
}
