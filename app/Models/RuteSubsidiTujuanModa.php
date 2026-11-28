<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RuteSubsidiTujuanModa extends Model
{
    protected $table = 'rute_subsidi_tujuan_moda';

    protected $primaryKey = 'id_rute_subsidi_tujuan_moda';

    public $timestamps = true;

    protected $fillable = [
        'id_rute_subsidi',
        'id_rute_subsidi_tujuan',
        'id_rute_subsidi_moda',
    ];

    public function rute(): BelongsTo
    {
        return $this->belongsTo(
            RuteSubsidi::class,
            'id_rute_subsidi',
            'id_rute_subsidi'
        );
    }

    public function tujuan(): BelongsTo
    {
        return $this->belongsTo(
            RuteSubsidiTujuan::class,
            'id_rute_subsidi_tujuan',
            'id_rute_subsidi_tujuan'
        );
    }

    public function ruteModa(): BelongsTo
    {
        return $this->belongsTo(
            RuteSubsidiModa::class,
            'id_rute_subsidi_moda',
            'id_rute_subsidi_moda'
        );
    }

    public function getNamaModaAttribute(): string
    {
        return $this->ruteModa?->moda?->nama_moda ?? '-';
    }

    public function getNamaTujuanAttribute(): string
    {
        return $this->tujuan?->kabKota?->nama_lengkap ?? '-';
    }

    public function getStatusPengajuanAttribute(): ?string
    {
        return $this->ruteModa?->status_pengajuan;
    }
}
