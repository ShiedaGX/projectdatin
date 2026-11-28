<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RuteSubsidiTujuan extends Model
{
    protected $table = 'rute_subsidi_tujuan';

    protected $primaryKey = 'id_rute_subsidi_tujuan';

    public $timestamps = true;

    protected $fillable = [
        'id_rute_subsidi',
        'id_kab_kota_tujuan',
        'komoditas',
        'berat',
    ];

    protected $casts = [
        'berat' => 'decimal:2',
    ];

    public function rute(): BelongsTo
    {
        return $this->belongsTo(
            RuteSubsidi::class,
            'id_rute_subsidi',
            'id_rute_subsidi'
        );
    }

    public function kabKota(): BelongsTo
    {
        return $this->belongsTo(
            KabKota::class,
            'id_kab_kota_tujuan',
            'id_kab_kota'
        );
    }

    public function tujuanModa(): HasMany
    {
        return $this->hasMany(
            RuteSubsidiTujuanModa::class,
            'id_rute_subsidi_tujuan',
            'id_rute_subsidi_tujuan'
        );
    }

    public function permintaanRevisi(): HasMany
    {
        return $this->hasMany(
            PermintaanRevisi::class,
            'id_rute_subsidi_tujuan',
            'id_rute_subsidi_tujuan'
        );
    }

    public function getNamaTujuanAttribute(): string
    {
        return $this->kabKota?->nama_lengkap ?? '-';
    }

    public function getDaftarModaAttribute()
    {
        return $this->tujuanModa
            ->map(fn ($item) => $item->ruteModa?->moda)
            ->filter()
            ->unique('id_moda')
            ->sortBy('nama_moda')
            ->values();
    }

    public function getNamaModaAttribute(): string
    {
        return $this->daftar_moda
            ->pluck('nama_moda')
            ->implode(', ');
    }

    public function getJumlahModaAttribute(): int
    {
        return $this->daftar_moda->count();
    }

    public function memilikiModa(int $idModa): bool
    {
        return $this->daftar_moda->contains(
            fn ($moda) => (int) $moda->id_moda === $idModa
        );
    }

    public function rincianKomoditas()
    {
        return RuteSubsidiTujuanKomoditas::query()
            ->where(
                'id_rute_subsidi',
                $this->id_rute_subsidi
            )
            ->where(
                'id_kab_kota_tujuan',
                $this->id_kab_kota_tujuan
            );
    }

    public function getDaftarKomoditasAttribute()
    {
        return $this->rincianKomoditas()->get();
    }
}
