<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RuteSubsidiPotensiKomoditas extends Model
{
    protected $table = 'rute_subsidi_potensi_komoditas';

    protected $fillable = [
        'id_rute_subsidi',
        'id_komoditas',
        'id_satuan_data',
        'jumlah',
    ];

    protected $casts = [
        'jumlah' => 'decimal:2',
    ];

    public function rute()
    {
        return $this->belongsTo(
            RuteSubsidi::class, 'id_rute_subsidi'
        );
    }

    public function komoditas()
    {
        return $this->belongsTo(
            MasterKomoditas::class, 'id_komoditas'
        );
    }

    public function satuan()
    {
        return $this->belongsTo(
            MasterSatuanData::class, 'id_satuan_data'
        );
    }
}