<?php
namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class JdihReferenceChanges
{
    public static function key(array $row, $index): string {
        return 'o-'.$index.'-'.hash('sha256', json_encode($row, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE));
    }
    public static function fields(array $columns): array {
        return array_diff_key($columns, array_flip(['coordinate_check','matched_name','matched_id','matching_status','matching_method','matching_note_row','transcription_status','regulatory_note','route_status']));
    }
    public function originals(string $dataset): array {
        $config = ReferensiJdihService::definition($dataset);
        $doc = json_decode(file_get_contents(public_path('data/'.$config[2])), true, 512, JSON_THROW_ON_ERROR);
        $rows = $doc[$config[3]];
        $out = [];
        foreach ($rows as $i => $row) $out[self::key($row,$i)] = $row;
        return $out;
    }
    public function events(string $dataset, ?string $key = null) {
        $q = DB::table('jdih_reference_events')->where('dataset',$dataset);
        if ($key !== null) $q->where('record_key',$key);
        return $q->orderBy('id')->get();
    }
    public function overlay(string $dataset, array $rows): array {
        $latest = $this->events($dataset)->keyBy('record_key');
        $out = [];
        foreach ($rows as $row) {
            $key = $row['_jdih_key'];
            $event = $latest->get($key);
            $out[] = $this->decorate($row,$key,$event);
        }
        foreach ($latest as $key => $event) {
            if (str_starts_with($key,'n-')) $out[] = $this->decorate([], $key, $event);
        }
        return $out;
    }
    private function decorate(array $original, string $key, $event): array {
        $row = $original;
        if ($event && $event->payload !== null) {
            $row = json_decode($event->payload,true,512,JSON_THROW_ON_ERROR);
            $row['matching_status'] = 'BELUM_DIAUDIT';
            $row['transcription_status'] = 'PERUBAHAN_ADMIN_PERLU_AUDIT';
        }
        $row['_jdih_key'] = $key;
        $row['_jdih_revision'] = (int)($event->revision ?? 0);
        $row['_jdih_action'] = $event->action ?? 'original';
        $row['_jdih_deleted'] = ($event->action ?? '') === 'delete';
        return $row;
    }
    public function record(string $dataset,string $key): array {
        $original = $this->originals($dataset)[$key] ?? null;
        $history = $this->events($dataset,$key);
        $event = $history->last();
        abort_unless($original !== null || (str_starts_with($key,'n-') && $event),404);
        return [$this->decorate($original ?? [],$key,$event),$history,$original];
    }
    public function append(string $dataset,string $key,int $revision,string $action,?array $payload,string $reason): void {
        try {
            DB::table('jdih_reference_events')->insert([
                'dataset'=>$dataset,'record_key'=>$key,'revision'=>$revision+1,'action'=>$action,
                'payload'=>$payload === null ? null : json_encode($payload,JSON_THROW_ON_ERROR|JSON_UNESCAPED_UNICODE),
                'actor_id'=>(string)auth()->id(),'reason'=>$reason,'created_at'=>now(),
            ]);
        } catch (\Illuminate\Database\QueryException $e) {
            if ($this->events($dataset,$key)->last()?->revision > $revision) abort(409,'Data telah berubah. Muat ulang halaman.');
            throw $e;
        }
    }
    public function validatePayload(array $input,array $fields,string $dataset): array {
        $out=[];
        foreach ($fields as $field=>$label) {
            $v=$input[$field] ?? null;
            if ($v !== null && !is_string($v)) throw ValidationException::withMessages(['fields'=>'Format isian tidak valid.']);
            $v=trim((string)$v);
            if (mb_strlen($v)>12000) throw ValidationException::withMessages(['fields'=>'Isian terlalu panjang.']);
            if ($v==='') { $out[$field]=null; continue; }
            if ($field==='stops') {
                $parts=array_values(array_filter(array_map('trim',preg_split('/\r\n|\r|\n/', $v)),fn($s)=>$s!==''));
                if(count($parts)<2 || count($parts)>300) throw ValidationException::withMessages(['fields'=>'Lintasan harus berisi 2–300 titik, satu nama per baris.']);
                $out[$field]=array_map(fn($s)=>['nama'=>$s,'facility'=>null],$parts);
            } elseif (in_array($field,['latitude','longitude','distance_km_pp','distance_mil','target_trip','total_nm_reported','total_nm','distance_km','tariff_rp'],true)) {
                if(!is_numeric($v)||!is_finite((float)$v)||($field==='latitude' && abs((float)$v)>90)||($field==='longitude' && abs((float)$v)>180)||(!in_array($field,['latitude','longitude']) && (float)$v<0)) throw ValidationException::withMessages(['fields'=>$label.' tidak valid.']);
                $out[$field]=(float)$v;
            } else $out[$field]=$v;
        }
        $required=match($dataset){'terminal-a'=>['name'],'jalan-perintis-2026','penyeberangan-perintis-2026'=>['route_name'],'udara'=>['origin','destination'],'damri-2025'=>['operator','service'],'penempatan'=>['code','ship_name'],'ka'=>['service','stops'],default=>['code','stops']};
        foreach($required as $f) if(empty($out[$f])) throw ValidationException::withMessages(['fields'=>($fields[$f]??$f).' wajib diisi.']);
        $out['routing_eligible']=false;
        $out['operational_status']='BELUM_DIVERIFIKASI';
        return $out;
    }
}