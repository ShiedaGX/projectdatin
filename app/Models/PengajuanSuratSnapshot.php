<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use LogicException;

class PengajuanSuratSnapshot extends Model
{
    /*
    |--------------------------------------------------------------------------
    | KONFIGURASI MODEL
    |--------------------------------------------------------------------------
    */

    protected $table = 'pengajuan_surat_snapshot';

    protected $primaryKey = 'id_snapshot';

    protected $keyType = 'int';

    public $incrementing = true;

    /*
    |--------------------------------------------------------------------------
    | TIMESTAMP
    |--------------------------------------------------------------------------
    |
    | Snapshot tidak memiliki updated_at.
    |
    | created_at menggunakan default timestamp database.
    | diambil_at ditentukan ketika snapshot dibuat.
    |
    */

    public $timestamps = false;

    /*
    |--------------------------------------------------------------------------
    | MASS ASSIGNMENT
    |--------------------------------------------------------------------------
    */

    protected $fillable = [
        'id_pengajuan_surat',
        'versi_snapshot',
        'siklus_review',
        'data_snapshot',
        'hash_snapshot',
        'diambil_at',
    ];

    /*
    |--------------------------------------------------------------------------
    | NILAI DEFAULT
    |--------------------------------------------------------------------------
    */

    protected $attributes = [
        'versi_snapshot' => 1,
    ];

    /*
    |--------------------------------------------------------------------------
    | CASTING ATRIBUT
    |--------------------------------------------------------------------------
    */

    protected $casts = [
        'id_snapshot' => 'integer',
        'id_pengajuan_surat' => 'integer',
        'versi_snapshot' => 'integer',
        'siklus_review' => 'integer',
        'data_snapshot' => 'array',
        'diambil_at' => 'datetime',
        'created_at' => 'datetime',
    ];

    /*
    |--------------------------------------------------------------------------
    | PENGAMAN DATA HISTORIS
    |--------------------------------------------------------------------------
    |
    | Snapshot hanya boleh dibuat satu kali.
    |
    | Perubahan dan penghapusan melalui operasi
    | instance model Eloquent dilarang.
    |
    | Pengamanan tambahan pada level database
    | akan ditangani pada tahap berikutnya.
    |
    */

    protected static function booted(): void
    {
        static::updating(function (self $snapshot): void {
            throw new LogicException(
                'Snapshot historis CHR tidak boleh diubah.'
            );
        });

        static::deleting(function (self $snapshot): void {
            throw new LogicException(
                'Snapshot historis CHR tidak boleh dihapus.'
            );
        });
    }

    /*
    |--------------------------------------------------------------------------
    | RELASI PENGAJUAN SURAT
    |--------------------------------------------------------------------------
    */

    public function pengajuanSurat(): BelongsTo
    {
        return $this->belongsTo(
            PengajuanSurat::class,
            'id_pengajuan_surat',
            'id_pengajuan_surat'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | INFORMASI VERSI SNAPSHOT
    |--------------------------------------------------------------------------
    */

    public function getLabelVersiAttribute(): string
    {
        return 'Snapshot V' . $this->versi_snapshot;
    }

    /*
    |--------------------------------------------------------------------------
    | INFORMASI SIKLUS REVIEW
    |--------------------------------------------------------------------------
    */

    public function getLabelSiklusReviewAttribute(): string
    {
        return 'Siklus Review ' . $this->siklus_review;
    }
}
