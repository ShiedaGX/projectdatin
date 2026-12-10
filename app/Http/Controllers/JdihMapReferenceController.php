<?php
namespace App\Http\Controllers;

use App\Services\JdihReferenceChanges;
use App\Services\ReferensiJdihService;

class JdihMapReferenceController extends Controller
{
    public function index(JdihReferenceChanges $changes)
    {
        $user = auth()->user();

        abort_unless(
            $user && (
                $user->isSuperAdmin() ||
                $user->isIntram() ||
                (
                    $user->isModa() &&
                    in_array((int) $user->id_moda, [1, 2, 3, 4], true)
                )
            ),
            403
        );

        $data = self::build($changes);

        if ($user->isModa()) {
            $allowed = [
                1 => [
                    'jalan-perintis-2026',
                    'penyeberangan-2026',
                ],
                2 => [
                    'kapal-perintis-2026',
                    'rede-transport-2026',
                    'tol-laut-2025',
                    'ternak-2025',
                ],
                3 => [
                    'penerbangan-2026',
                ],
                4 => [
                    'ka-perintis-2025',
                ],
            ];

            $prefixes = $allowed[(int) $user->id_moda];

            $data['routes'] = array_values(array_filter(
                $data['routes'],
                fn ($route) => in_array(
                    $route['dataset'] ?? '',
                    $prefixes,
                    true
                )
            ));
        }

        return response()
            ->json($data)
            ->header('Cache-Control', 'private, no-store');
    }

    public static function build(JdihReferenceChanges $changes): array
    {
        $base = json_decode(file_get_contents(public_path('data/referensi-jdih/index-v76d.json')), true, 512, JSON_THROW_ON_ERROR);
        if (($base['version'] ?? null) !== 'V76D' || ($base['routing_eligible'] ?? null) !== false) throw new \RuntimeException('Invalid reference index');
        $map = [
            'jalan-perintis-2026'=>['jalan-perintis-2026','darat',2026,313],
            'penyeberangan-perintis-2026'=>['penyeberangan-2026','penyeberangan',2026,265],
            'perintis'=>['kapal-perintis-2026','pelayaran',2026,107],
            'rede'=>['rede-transport-2026','pelayaran',2026,22],
            'tol-laut'=>['tol-laut-2025','pelayaran',2025,39],
            'ternak'=>['ternak-2025','pelayaran',2025,6],
            'udara'=>['penerbangan-2026','penerbangan',2026,309],
            'ka'=>['ka-perintis-2025','perkeretaapian',2025,14],
        ];
        $index = array_column($base['routes'], null, 'id');
        if (count($index)!==1075) throw new \RuntimeException('Unexpected index count');
        $out=[]; $seen=[];
        foreach ($map as $dataset=>[$prefix,$mode,$year,$count]) {
            $originals=$changes->originals($dataset);
            if(count($originals)!==$count) throw new \RuntimeException('Archive count changed: '.$dataset);
            $rows=[]; $byKey=[]; $i=0;
            foreach($originals as $key=>$row) {
                ++$i;
                $id=$prefix.':'.(in_array($dataset,['jalan-perintis-2026','penyeberangan-perintis-2026'],true)?$row['no']:$i);
                $b=$index[$id]??null;
                if(!$b || isset($seen[$id]) || $b['dataset']!==$prefix || $b['mode']!==$mode || $b['routing_eligible']!==false) throw new \RuntimeException('Archive mapping mismatch: '.$id);
                if(isset($row['route_name']) && $row['route_name']!==$b['name']) throw new \RuntimeException('Archive name mismatch: '.$id);
                $seen[$id]=true; $byKey[$key]=$b;
                $row['_jdih_key']=$key; $rows[]=$row;
            }
            $config=ReferensiJdihService::definition($dataset);
            $doc=json_decode(file_get_contents(public_path('data/'.$config[2])),true,512,JSON_THROW_ON_ERROR);
            foreach($changes->overlay($dataset,$rows) as $row) {
                if($row['_jdih_deleted']) continue;
                $key=$row['_jdih_key']; $b=$byKey[$key]??null;
                // Restore of an original has a null payload. Preserve audited baseline only if original fields are identical.
                $original=$originals[$key]??null;
                $plain=array_filter($row,fn($k)=>!str_starts_with($k,'_jdih_'),ARRAY_FILTER_USE_KEY);
                if($b && $original!==null && $plain===$original) { $out[]=$b; continue; }
                $names=[];
                if(isset($row['route_name'])) {
                    $label=(string)$row['route_name'];
                    // Admin entries use spaced separators to avoid splitting place-name hyphens.
                    $names=($b && $label===$b['name']) ? array_column($b['points'],'name') : (preg_split('/\s+[-–—]\s+/u',$label)?:[]);
                } elseif($dataset==='udara') {
                    $names=[$row['origin']??'', $row['destination']??'']; $label=implode(' - ',$names);
                } else {
                    foreach(($row['stops']??[]) as $stop) $names[]=is_array($stop)?($stop['nama']??''):$stop;
                    $label=implode(' - ',$names);
                }
                if (!empty($row['point_regions']) && isset($row['route_name'])) $names=\App\Services\JdihMasterRegions::dynamicNames($row,$dataset);
                $names=array_values(array_filter(array_map(fn($n)=>trim((string)$n),$names),fn($n)=>$n!==''));
                $distance=null;$unit=null;
                foreach(['distance_km_pp'=>'km PP','distance_mil'=>'mil','total_nm_reported'=>'NM','total_nm'=>'NM','distance_km'=>'km'] as $field=>$u) if(isset($row[$field])&&is_numeric($row[$field])) { $distance=$row[$field];$unit=$u;break; }
                $out[]=['id'=>$b['id']??($prefix.':'.$key),'dataset'=>$prefix,'mode'=>$mode,'year'=>$year,'historical'=>$year<2026,
                    'name'=>$label,'service'=>$row['service']??null,'code'=>$row['code']??null,
                    'source'=>$row['source']??$b['source']??$doc['source']??$config[1], 'page'=>$row['page']??null,
                    'distance'=>$distance,'unit'=>$unit,'trip'=>$row['target_trip']??null,
                    'points'=>\App\Services\JdihMasterRegions::points($names,$row['master_regions']??[],$row['point_regions']??[]),
                    'transcription'=>true,'admin_revision'=>true,'routing_eligible'=>false];
            }
        }
        if(count($seen)!==count($index)) throw new \RuntimeException('Incomplete archive mapping');
        return ['version'=>'V77B','routing_eligible'=>false,'routes'=>$out];
    }
}