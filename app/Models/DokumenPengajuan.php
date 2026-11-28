<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DokumenPengajuan extends Model
{
    protected $table = 'dokumen_pengajuan';

    protected $primaryKey = 'id_dokumen_pengajuan';

    public $timestamps = true;

    protected $casts = [
        'tanggal_upload' => 'datetime',
    ];

    protected $fillable = [
        'id_rute_subsidi',
        'id_user',
        'jenis_dokumen',
        'nama_file',
        'nomor_surat',
        'path_file',
        'versi_dokumen',
        'tanggal_upload',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relasi laporan induk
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

    /*
    |--------------------------------------------------------------------------
    | Relasi pengunggah dokumen
    |--------------------------------------------------------------------------
    */

    public function pengunggah(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'id_user',
            'id_user'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Hak akses dokumen pengajuan
    |--------------------------------------------------------------------------
    |
    | Dokumen pengajuan merupakan dokumen laporan induk.
    |
    | Pengguna yang dapat mengakses:
    |
    | 1. Pemda pemilik laporan.
    | 2. Super Admin.
    | 3. INTRAM.
    | 4. User Moda yang terdaftar pada laporan tersebut.
    |
    | Pemeriksaan dilakukan berdasarkan laporan tertentu,
    | bukan berdasarkan seluruh laporan milik Pemda.
    |
    | Dokumen CHR memiliki pemeriksaan akses tersendiri
    | melalui model PengajuanSurat.
    |
    */

    public function bisaDiunduhOleh(User $user): bool
    {
        $rute = $this->rute;

        if (!$rute) {
            return false;
        }

        $pemda = $rute->pemda;

        if (!$pemda) {
            return false;
        }

        return $pemda->dokumenLaporanBisaDiunduhOleh(
            $user,
            $rute
        );
    }
}
