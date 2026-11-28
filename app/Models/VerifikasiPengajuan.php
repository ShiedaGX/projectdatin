<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VerifikasiPengajuan extends Model
{
    protected $table = 'verifikasi_pengajuan';

    protected $primaryKey = 'id_verifikasi_pengajuan';

    public $timestamps = true;

    const UPDATED_AT = null;

    protected $casts = [
        'tanggal_verifikasi' => 'datetime',
    ];

    protected $fillable = [
        'id_rute_subsidi',
        'id_rute_subsidi_moda',
        'id_user',
        'tahap_verifikasi',
        'status_verifikasi',
        'catatan_verifikasi',
        'tanggal_verifikasi',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relasi dasar
    |--------------------------------------------------------------------------
    */

    public function rute(): BelongsTo
    {
        return $this->belongsTo(
            RuteSubsidi::class,
            'id_rute_subsidi',
            'id_rute_subsidi'
        );
    }

    public function verifikator(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'id_user',
            'id_user'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Relasi verifikasi per moda
    |--------------------------------------------------------------------------
    */

    public function ruteModa(): BelongsTo
    {
        return $this->belongsTo(
            RuteSubsidiModa::class,
            'id_rute_subsidi_moda',
            'id_rute_subsidi_moda'
        );
    }

    public function getVerifikasiModaAttribute(): bool
    {
        return $this->id_rute_subsidi_moda !== null;
    }

    public function getNamaModaAttribute(): ?string
    {
        return $this->ruteModa?->moda?->nama_moda;
    }

    public function getCakupanVerifikasiAttribute(): string
    {
        if ($this->id_rute_subsidi_moda !== null) {
            return $this->nama_moda
                ?? 'Moda tidak diketahui';
        }

        return 'Laporan Induk';
    }

    /*
    |--------------------------------------------------------------------------
    | Scope
    |--------------------------------------------------------------------------
    */

    public function scopeUntukModa($query, int $idModa)
    {
        return $query->whereHas(
            'ruteModa',
            fn ($rm) => $rm->where(
                'id_moda',
                $idModa
            )
        );
    }

    public function scopeLaporanInduk($query)
    {
        return $query->whereNull(
            'id_rute_subsidi_moda'
        );
    }
}
