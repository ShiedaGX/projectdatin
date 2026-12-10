<?php
namespace App\Services;

use App\Models\Provinsi;
use App\Models\KabKota;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class JdihMasterRegions
{
    public static function roles(string $dataset): array
    {
        return in_array($dataset, ['terminal-a','damri-2025','penempatan'], true)
            ? ['context'=>'Wilayah referensi']
            : ['origin'=>'Wilayah titik pertama', 'destination'=>'Wilayah titik terakhir'];
    }

    public static function options(): array
    {
        return [
            'provinces'=>Provinsi::query()->orderBy('nama_provinsi')->get(['id_provinsi','nama_provinsi'])->map(fn($p)=>['id'=>(string)$p->id_provinsi,'name'=>$p->nama_provinsi])->values()->all(),
            'regions'=>KabKota::query()->orderBy('nama_kab_kota')->get(['id_kab_kota','id_provinsi','nama_kab_kota','jenis'])->map(fn($r)=>['id'=>(string)$r->id_kab_kota,'province'=>(string)$r->id_provinsi,'name'=>$r->nama_lengkap])->values()->all(),
        ];
    }

    public static function validate($input, string $dataset): array
    {
        $roles=self::roles($dataset);
        $rules=['master_regions'=>'nullable|array:'.implode(',',array_keys($roles))];
        foreach($roles as $role=>$label) {
            $rules['master_regions.'.$role]='nullable|array:province,region';
            $rules['master_regions.'.$role.'.province']='nullable|integer|exists:provinsi,id_provinsi';
            $rules['master_regions.'.$role.'.region']='nullable|integer|exists:kab_kota,id_kab_kota';
        }
        $data=Validator::make(['master_regions'=>$input],$rules)->validate();
        $out=[];
        foreach($roles as $role=>$label) {
            $v=$data['master_regions'][$role]??[];
            $p=$v['province']??null; $r=$v['region']??null;
            if($r!==null && ($p===null || !KabKota::query()->where('id_kab_kota',$r)->where('id_provinsi',$p)->exists())) {
                throw ValidationException::withMessages(['master_regions.'.$role.'.region'=>$label.': kabupaten/kota tidak sesuai provinsi.']);
            }
            if($p!==null) $out[$role]=['province'=>(int)$p,'region'=>$r===null?null:(int)$r];
        }
        return $out;
    }

    public static function dynamicNames(array $row, string $dataset): array
    {
        if (isset($row['stops']) && is_array($row['stops'])) return array_values(array_map(fn($s)=>trim((string)(is_array($s)?($s['nama']??''):$s)), $row['stops']));
        if (in_array($dataset,['jalan-perintis-2026','penyeberangan-perintis-2026'],true)) {
            $label=trim((string)($row['route_name']??''));
            if ($label==='') return [];
            $parts=preg_split('/\s+[-\x{2013}\x{2014}]\s+/u',$label);
            if (count($parts)===1 && $label==='TOLI-TOLI-BANGKIR') return ['TOLI-TOLI','BANGKIR'];
            return array_map('trim',$parts);
        }
        return [];
    }
    public static function validatePoints($input, array $names): array
    {
        $data=Validator::make(['points'=>$input],['points'=>'required|array|min:2|max:300','points.*'=>'required|array:name,province,region','points.*.name'=>'required|string|max:500','points.*.province'=>'nullable|integer|exists:provinsi,id_provinsi','points.*.region'=>'nullable|integer|exists:kab_kota,id_kab_kota'])->validate()['points'];
        if (array_values($data)!==$data || count($data)!==count($names)) throw ValidationException::withMessages(['points'=>'Urutan titik tidak sesuai.']);
        $out=[];
        foreach($data as $i=>$v) {
            $name=trim($v['name']); $p=$v['province']??null; $r=$v['region']??null;
            if ($name!==$names[$i]) throw ValidationException::withMessages(['points'=>'Nama titik tidak sesuai lintasan.']);
            if ($r!==null && ($p===null || !KabKota::query()->where('id_kab_kota',$r)->where('id_provinsi',$p)->exists())) throw ValidationException::withMessages(['points'=>'Kabupaten/kota tidak sesuai provinsi pada titik '.($i+1)]);
            $out[]=['name'=>$name,'province'=>$p===null?null:(int)$p,'region'=>$r===null?null:(int)$r];
        }
        return $out;
    }
    public static function points(array $names, array $links, array $pointLinks=[]): array
    {
        $points=array_map(fn($name)=>['name'=>$name,'provider'=>null,'id'=>null],$names);
        if ($pointLinks) {
            foreach($points as $i=>&$point) {
                $v=$pointLinks[$i]??[];
                if (($v['name']??null)!==$point['name']) continue;
                $p=$v['province']??null; $r=$v['region']??null;
                if ($p!==null && $r!==null && KabKota::query()->where('id_kab_kota',$r)->where('id_provinsi',$p)->exists()) {
                    $point['provider']='MASTER_WILAYAH_ADMIN'; $point['id']=(int)$r;
                }
            }
            unset($point);
            return $points;
        }
        if(count($points)<2) return $points;
        foreach(['origin'=>0,'destination'=>count($points)-1] as $role=>$i) {
            $v=$links[$role]??[];
            $p=$v['province']??null; $r=$v['region']??null;
            if($p!==null && $r!==null && KabKota::query()->where('id_kab_kota',$r)->where('id_provinsi',$p)->exists()) {
                $points[$i]['provider']='MASTER_WILAYAH_ADMIN';
                $points[$i]['id']=(int)$r;
            }
        }
        return $points;
    }
}