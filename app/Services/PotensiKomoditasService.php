<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

class PotensiKomoditasService
{
    public static function terbaru()
    {
        $terakhir = DB::table('rute_subsidi_potensi_komoditas as p')
            ->join('rute_subsidi as r',
                'r.id_rute_subsidi', '=', 'p.id_rute_subsidi')
            ->where('r.status_pengajuan', 'Verifikasi Final')
            ->groupBy('r.id_kab_kota_asal', 'p.id_komoditas')
            ->selectRaw('MAX(r.id_rute_subsidi) as id_rute_subsidi')
            ->addSelect('r.id_kab_kota_asal', 'p.id_komoditas');

        return DB::table('rute_subsidi_potensi_komoditas as p')
            ->joinSub($terakhir, 't', function ($join) {
                $join->on('p.id_rute_subsidi', '=', 't.id_rute_subsidi')
                    ->on('p.id_komoditas', '=', 't.id_komoditas');
            })
            ->join('kab_kota as asal',
                'asal.id_kab_kota', '=', 't.id_kab_kota_asal')
            ->join('master_komoditas as k',
                'k.id_komoditas', '=', 'p.id_komoditas')
            ->leftJoin('master_satuan_data as s',
                's.id_satuan_data', '=', 'p.id_satuan_data')
            ->select(
                'p.*',
                'asal.id_kab_kota',
                'asal.nama_kab_kota',
                'k.nama_komoditas',
                'k.id_sektor',
                's.nama_satuan as satuan_data'
            );
    }
}