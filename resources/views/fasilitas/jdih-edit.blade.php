@extends('layouts.app')
@section('title','Kelola Referensi JDIH')
@section('content')
<style>
/* IAS V77A1 */
.ft-jdih .jdih-action, .jdih-action { display:inline-flex; align-items:center; justify-content:center; padding:7px 12px; border:1px solid transparent; border-radius:6px; font-weight:600; font-size:13px; line-height:1.4; text-decoration:none; cursor:pointer; color:#fff; }
.jdih-action-add, .jdih-action-save { background:#0f766e; color:#fff!important; }
.jdih-action-edit { background:#fbbf24; color:#422006!important; }
.jdih-action-delete { background:#b91c1c; color:#fff!important; }
.jdih-action-restore { background:#15803d; color:#fff!important; }
.jdih-action:hover { filter:brightness(.92); }
.jdih-action:focus-visible { outline:2px solid #2563eb; outline-offset:2px; }
.jd77-panel {border:1px solid #dbe4e8;border-radius:10px;padding:16px;display:grid;gap:12px}
.jd77-panel h3,.jd77-panel p {margin:0}
.jd77-grid {display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,240px),1fr));gap:14px}
.jd77-panel label {display:grid;gap:5px;font-weight:600;font-size:13px;min-width:0}
.jd77-panel input,.jd77-panel select {width:100%;box-sizing:border-box;padding:9px;border:1px solid #cbd5e1;border-radius:6px;font:inherit;color:inherit;background:transparent}
.jd77-point {display:grid;gap:10px;padding:12px;margin-bottom:10px;border:1px solid #dbe4e8;border-radius:8px}
.jd77-head {display:flex;justify-content:space-between;align-items:center;gap:8px;flex-wrap:wrap}
.jd77-head button {padding:5px 8px;border:1px solid #cbd5e1;border-radius:5px;cursor:pointer}
.jd77-wide {grid-column:1/-1}
@media(max-width:650px){.jd77-grid{grid-template-columns:1fr}}
.jd77-panel {padding:clamp(12px,2vw,20px)}
.jd77-point .jd77-grid {grid-template-columns:repeat(auto-fit,minmax(min(100%,220px),1fr))}
.jd77-panel .ss-btn {min-height:40px;border-radius:6px;font-size:13px}
.jd77-head button:disabled {opacity:.4;cursor:not-allowed}
.jd77-panel button[data-jd77-add] {justify-self:start}
.jd77-form-actions {display:flex;gap:10px;flex-wrap:wrap;align-items:center;padding-top:12px;border-top:1px solid #dbe4e8}
.jd77-form-actions .jdih-action {min-height:42px;padding:10px 18px}
.jdih-action-cancel {background:#fff;color:#334155!important;border-color:#cbd5e1}
.jd77-source {padding:10px 12px;border-radius:6px;background:rgba(100,116,139,.08);overflow-wrap:anywhere}
</style>
<section class="box" style="padding:18px;max-width:1200px;width:100%;box-sizing:border-box">
    <a href="{{ route('fasilitas.index',['tab'=>'jdih','moda'=>$config[0],'dataset'=>$dataset]) }}">Kembali ke referensi</a>
    <h1>{{ $record==='new'?'Tambah':'Kelola' }} Referensi JDIH</h1>
    <p>{{ $config[1] }}</p>
    <p class="muted">Perubahan admin terpisah dari arsip regulasi. Tidak membuktikan layanan operasional dan perubahan trayek aktif ditampilkan sebagai referensi tekstual pada peta. Terminal dan penugasan bukan trayek.</p>
    @if($errors->any())<div role="alert">@foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach</div>@endif
    <form data-jd77-form method="POST" action="{{ route('jdih.reference.save',[$dataset,$record]) }}" style="display:grid;gap:12px">
        @csrf
        <input type="hidden" name="revision" value="{{ $row['_jdih_revision']??0 }}">
        @if(!($row['_jdih_deleted']??false))
        @php
            $dynamic = isset($fields['stops']) || isset($fields['route_name']);
            $routeField = isset($fields['stops']) ? 'stops' : 'route_name';
            $names = $dynamic ? \App\Services\JdihMasterRegions::dynamicNames($row,$dataset) : [];
            $links = $row['point_regions'] ?? [];
            $initial = [];
            foreach($names as $i=>$name) {
                $link = $links[$i] ?? ($i===0 ? ($row['master_regions']['origin']??[]) : ($i===count($names)-1 ? ($row['master_regions']['destination']??[]) : []));
                $initial[] = ['name'=>$name,'province'=>$link['province']??'','region'=>$link['region']??''];
            }
            $initial = old('point_regions',$initial);
            if (!is_array($initial) || count($initial)<2) {
                $initial = array_pad(is_array($initial)?array_values($initial):[],2,['name'=>'','province'=>'','region'=>'']);
            }
            $initial = array_slice($initial,0,300);
            $archivePath = public_path('data/'.$config[2]);
            $archiveMeta = is_readable($archivePath) ? json_decode(file_get_contents($archivePath),true) : [];
            $archiveSource = $row['source'] ?? ($archiveMeta['source'] ?? null);
            $sourceLabel = is_string($archiveSource) ? $archiveSource : (is_array($archiveSource) ? implode('; ',array_filter($archiveSource,'is_string')) : '');
            $groups = [
                'Informasi referensi'=>array_diff_key($fields,array_flip(['stops','route_name','origin','destination','distance_km_pp','distance_mil','total_nm_reported','total_nm','distance_km','target_trip','voyage_days','target_frequency','frequency','target','tariff_rp','source','source_no','page','note'])),
                'Informasi layanan'=>array_intersect_key($fields,array_flip(['distance_km_pp','distance_mil','total_nm_reported','total_nm','distance_km','target_trip','voyage_days','target_frequency','frequency','target','tariff_rp'])),
                'Sumber dokumen'=>array_intersect_key($fields,array_flip(['source','source_no','page','note']))
            ];
        @endphp
        @foreach($groups as $heading=>$group)
            @if($heading==='Informasi layanan')
                @if($dynamic)
                    <div class="jd77-panel">
                        <h3>Lintasan pelayanan</h3>
                        <p class="muted">Urutkan titik sesuai dokumen. Padanan wilayah opsional. Nama lokasi asli tetap dipertahankan.</p>
                        <div data-jd77-points></div>
                        <button type="button" class="jdih-action jdih-action-save" data-jd77-add>+ Tambah titik</button>
                        <input type="hidden" name="fields[{{ $routeField }}]" data-jd77-serialized value="{{ old('fields.'.$routeField,$routeField==='route_name'?($row['route_name']??''):'') }}">
                        @if($routeField==='route_name' && count($names)===1)<p class="muted">Format arsip belum terpisah. Pisahkan nama titik secara manual sesuai dokumen sebelum menyimpan.</p>@endif
                    </div>
                @elseif($dataset==='udara')
                    <div class="jd77-panel"><h3>Lintasan penerbangan</h3>
                    @foreach(['origin'=>'Asal','destination'=>'Tujuan'] as $role=>$label)
                        <div class="jd77-point" data-jdih-region-pair>
                            <label>{{ $label }}<input name="fields[{{ $role }}]" value="{{ old('fields.'.$role,$row[$role]??'') }}"></label>
                            @php($chosen=old('master_regions.'.$role,$row['master_regions'][$role]??[]))
<div class="jd77-grid">
<label>Provinsi master<select data-jdih-province name="master_regions[{{ $role }}][province]"><option value="">Belum dipasangkan</option>@foreach($masterOptions['provinces'] as $p)<option value="{{ $p['id'] }}" @selected((string)($chosen['province']??'')===$p['id'])>{{ $p['name'] }}</option>@endforeach</select></label>
<label>Kabupaten/Kota master<select data-jdih-region data-selected="{{ $chosen['region']??'' }}" name="master_regions[{{ $role }}][region]"><option value="">Belum dipasangkan</option></select></label>
</div>
                        </div>
                    @endforeach
                    </div>
                @endif
            @endif
            @if(count($group))
                <div class="jd77-panel"><h3>{{ $heading }}</h3>
                @if($heading==='Sumber dokumen')
                    <p class="jd77-source"><strong>Regulasi referensi:</strong> {{ $sourceLabel ?: 'Tidak tercantum pada metadata arsip' }}<br><small class="muted">Informasi arsip, bukan pengesahan perubahan admin.</small></p>
                @endif
                <div class="jd77-grid">
                @foreach($group as $field=>$label)
                    @php($value=$row[$field]??'')
                    <label>{{ $label }}<input name="fields[{{ $field }}]" value="{{ old('fields.'.$field,is_scalar($value)?$value:'') }}" maxlength="12000"></label>
                @endforeach
                @if($heading==='Informasi referensi' && isset($masterRoles['context']))
                    <div class="jd77-point jd77-wide" data-jdih-region-pair>
                        @php($role='context')
@php($chosen=old('master_regions.'.$role,$row['master_regions'][$role]??[]))
<div class="jd77-grid">
<label>Provinsi master<select data-jdih-province name="master_regions[{{ $role }}][province]"><option value="">Belum dipasangkan</option>@foreach($masterOptions['provinces'] as $p)<option value="{{ $p['id'] }}" @selected((string)($chosen['province']??'')===$p['id'])>{{ $p['name'] }}</option>@endforeach</select></label>
<label>Kabupaten/Kota master<select data-jdih-region data-selected="{{ $chosen['region']??'' }}" name="master_regions[{{ $role }}][region]"><option value="">Belum dipasangkan</option></select></label>
</div>
                    </div>
                @endif
                </div></div>
            @endif
        @endforeach
        <script src="{{ asset('js/searchable-select.js') }}?v=20261210-v77d1a"></script>
        <script>
        (() => {
            const options = @json($masterOptions);
            const initial = @json($initial);
            const dynamic = @json($dynamic);
            const field = @json($routeField);
            const oldNames = @json($names);
            const original = @json($row['route_name']??'');
            const form = document.querySelector('form[data-jd77-form]');
            const enhance = (p,r) => {
                const api = window.IASSearchSelect;
                if (!api) return [];
                return [api.enhance(p,{placeholder:'Cari provinsi...'}),api.enhance(r,{placeholder:'Cari kabupaten/kota...'})];
            };
            const fillName = (input, select) => {
                if (!input || input.value.trim() || !select.value) return;
                const label = options.regions.find(x=>String(x.id)===select.value)?.name;
                if (label) input.value=label;
            };
            const fill = (p,r,selected='') => {
                r.replaceChildren(new Option('Belum dipasangkan',''));
                options.regions.filter(x=>String(x.province)===p.value).forEach(x=>r.add(new Option(x.name,x.id)));
                r.value=String(selected??''); r.disabled=!p.value;
            };
            form.querySelectorAll('[data-jdih-region-pair]').forEach(pair=>{
                const p=pair.querySelector('[data-jdih-province]'),r=pair.querySelector('[data-jdih-region]');
                fill(p,r,r.dataset.selected); p.addEventListener('change',()=>fill(p,r));
                const name = pair.querySelector('input[name="fields[origin]"],input[name="fields[destination]"]');
                r.addEventListener('change',()=>fillName(name,r));
                enhance(p,r);
            });
            if(!dynamic) return;
            const host=form.querySelector('[data-jd77-points]');
            const button=form.querySelector('[data-jd77-add]');
            const serialize=form.querySelector('[data-jd77-serialized]');
            function renumber(){
                [...host.children].forEach((node,i)=>{
                    node.querySelector('strong').textContent='Titik '+(i+1);
                    for(const input of node.querySelectorAll('[data-field]')) input.name=`point_regions[${i}][${input.dataset.field}]`;
                    node.querySelector('[data-remove]').disabled=host.children.length<=2;
                    node.querySelector('[data-up]').disabled=i===0;
                    node.querySelector('[data-down]').disabled=i===host.children.length-1;
                });
                button.disabled=host.children.length>=300;
            }
            function add(item={}){
                const node=document.createElement('div'); node.className='jd77-point';
                node.innerHTML='<div class="jd77-head"><strong></strong><div><button type="button" data-up aria-label="Naikkan titik">&uarr;</button> <button type="button" data-down aria-label="Turunkan titik">&darr;</button> <button type="button" data-remove>Hapus titik</button></div></div><label>Nama titik sesuai dokumen<input data-field="name" maxlength="500"></label><div class="jd77-grid"><label>Provinsi master<select data-field="province"></select></label><label>Kabupaten/Kota master<select data-field="region"></select></label></div>';
                const n=node.querySelector('[data-field=name]'),p=node.querySelector('[data-field=province]'),r=node.querySelector('[data-field=region]');
                n.value=item?.name??''; p.add(new Option('Belum dipasangkan','')); options.provinces.forEach(x=>p.add(new Option(x.name,x.id))); p.value=String(item?.province??''); fill(p,r,item?.region);
                p.addEventListener('change',()=>fill(p,r));
                r.addEventListener('change',()=>fillName(n,r));
                const widgets=enhance(p,r);
                node.querySelector('[data-remove]').onclick=()=>{if(host.children.length>2){widgets.forEach(w=>w?.destroy?.());node.remove();renumber();}};
                node.querySelector('[data-up]').onclick=()=>{if(node.previousElementSibling)host.insertBefore(node,node.previousElementSibling);renumber();};
                node.querySelector('[data-down]').onclick=()=>{if(node.nextElementSibling)host.insertBefore(node.nextElementSibling,node);renumber();};
                host.append(node);renumber();
            }
            initial.forEach(add); button.onclick=()=>{if(host.children.length<300)add();};
            form.addEventListener('submit',e=>{
                if(e.submitter && e.submitter.value!=='save')return;
                const names=[...host.querySelectorAll('[data-field=name]')].map(x=>x.value.trim());
                if(names.some(n=>!n)|| (field==='route_name' && names.some(n=>/\s+[-\u2013\u2014]\s+/.test(n)))){e.preventDefault();alert('Lengkapi nama setiap titik. Jangan gunakan pemisah lintasan di dalam nama titik.');return;}
                serialize.value=field==='stops'?names.join('\n'):(JSON.stringify(names)===JSON.stringify(oldNames)&&original?original:names.join(' - '));
            });
        })();
        </script>
        @else <p>Referensi dinonaktifkan. Gunakan Pulihkan untuk mengaktifkan kembali.</p> @endif
        <label>Alasan perubahan<textarea required name="reason" maxlength="500" rows="3" style="display:block;width:100%">{{ old('reason') }}</textarea></label>
        <div class="jd77-form-actions">
            <a class="jdih-action jdih-action-cancel" href="{{ route('fasilitas.index',['tab'=>'jdih','moda'=>$config[0],'dataset'=>$dataset]) }}">Batal / Kembali</a>
            @if(!($row['_jdih_deleted']??false))<button class="jdih-action jdih-action-save" name="action" value="save">Simpan Referensi</button>@endif
            @if($record!=='new'&&!($row['_jdih_deleted']??false))<button class="jdih-action jdih-action-delete" name="action" value="delete" onclick="return confirm('Nonaktifkan referensi ini?')">Nonaktifkan</button>@endif
            @if(($row['_jdih_revision']??0)>0 && ($original!==null||($row['_jdih_deleted']??false)))<button class="jdih-action jdih-action-restore" name="action" value="restore" onclick="return confirm('Pulihkan referensi?')">Pulihkan {{ $original!==null?'arsip asli':'data tambahan' }}</button>@endif
        </div>
    </form>
    @if($history->count())<h2>Riwayat perubahan</h2><table class="table"><thead><tr><th>Revisi</th><th>Aksi</th><th>ID Admin</th><th>Waktu</th><th>Alasan</th></tr></thead><tbody>@foreach($history->reverse() as $event)<tr><td>{{ $event->revision }}</td><td>{{ $event->action }}</td><td>{{ $event->actor_id }}</td><td>{{ $event->created_at }}</td><td>{{ $event->reason }}</td></tr>@endforeach</tbody></table>@endif
</section>
@endsection