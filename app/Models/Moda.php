<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Moda extends Model
{
    protected $table = 'moda';

    protected $primaryKey = 'id_moda';

    public $timestamps = false;

    protected $fillable = [
        'nama_moda',
    ];

    public function users(): HasMany
    {
        return $this->hasMany(
            User::class,
            'id_moda',
            'id_moda'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Relasi lama
    |--------------------------------------------------------------------------
    */

    public function ruteSubsidi(): HasMany
    {
        return $this->hasMany(
            RuteSubsidi::class,
            'id_moda',
            'id_moda'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Relasi multimoda
    |--------------------------------------------------------------------------
    */

    public function ruteModa(): HasMany
    {
        return $this->hasMany(
            RuteSubsidiModa::class,
            'id_moda',
            'id_moda'
        );
    }

    public function laporanMultimoda(): BelongsToMany
    {
        return $this->belongsToMany(
            RuteSubsidi::class,
            'rute_subsidi_moda',
            'id_moda',
            'id_rute_subsidi'
        )
            ->withPivot(
                'id_rute_subsidi_moda',
                'status_pengajuan'
            )
            ->withTimestamps();
    }

    public function pengajuanSurat(): HasMany
    {
        return $this->hasMany(
            PengajuanSurat::class,
            'id_moda',
            'id_moda'
        );
    }

    public function permintaanRevisi(): HasMany
    {
        return $this->hasMany(
            PermintaanRevisi::class,
            'id_moda',
            'id_moda'
        );
    }
}
