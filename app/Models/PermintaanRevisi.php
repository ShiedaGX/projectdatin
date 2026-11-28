<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PermintaanRevisi extends Model
{
    public const MENUNGGU = 'Menunggu';

    public const DIPENUHI = 'Dipenuhi';

    protected $table = 'permintaan_revisi';

    protected $primaryKey = 'id_permintaan_revisi';

    protected $fillable = [
        'id_pemda',
        'id_rute_asal',
        'id_rute_subsidi_tujuan',
        'id_pengajuan_surat',
        'id_moda',
        'id_user',
        'catatan',
        'status',
        'id_rute_baru',
        'id_rute_subsidi_moda',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relasi dasar
    |--------------------------------------------------------------------------
    */

    public function pemda(): BelongsTo
    {
        return $this->belongsTo(
            DataPemda::class,
            'id_pemda',
            'id_pemda'
        );
    }

    public function ruteAsal(): BelongsTo
    {
        return $this->belongsTo(
            RuteSubsidi::class,
            'id_rute_asal',
            'id_rute_subsidi'
        );
    }

    public function pengajuanSurat(): BelongsTo
    {
        return $this->belongsTo(
            PengajuanSurat::class,
            'id_pengajuan_surat',
            'id_pengajuan_surat'
        );
    }

    public function moda(): BelongsTo
    {
        return $this->belongsTo(
            Moda::class,
            'id_moda',
            'id_moda'
        );
    }

    public function peminta(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'id_user',
            'id_user'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Relasi lama
    |--------------------------------------------------------------------------
    |
    | Tetap digunakan untuk riwayat permintaan revisi
    | sebelum penerapan multimoda.
    |
    */

    public function ruteBaru(): BelongsTo
    {
        return $this->belongsTo(
            RuteSubsidi::class,
            'id_rute_baru',
            'id_rute_subsidi'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Relasi multimoda
    |--------------------------------------------------------------------------
    */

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

    /*
    |--------------------------------------------------------------------------
    | Informasi revisi
    |--------------------------------------------------------------------------
    */

    public function getTerbukaAttribute(): bool
    {
        return $this->status === self::MENUNGGU;
    }

    public function getSudahDipenuhiAttribute(): bool
    {
        return $this->status === self::DIPENUHI;
    }

    public function getRevisiMultimodaAttribute(): bool
    {
        return $this->id_rute_subsidi_tujuan !== null;
    }

    public function getNamaTujuanAttribute(): string
    {
        return $this->tujuan?->kabKota?->nama_lengkap
            ?? 'Tujuan belum ditentukan';
    }

    public function getNamaModaAttribute(): string
    {
        return $this->moda?->nama_moda
            ?? '-';
    }

    public function getNomorLaporanAttribute(): string
    {
        return $this->ruteAsal?->nomor_laporan
            ?? '-';
    }

    public function getJenisRevisiAttribute(): string
    {
        return $this->revisi_multimoda
            ? 'Penambahan Moda pada Tujuan'
            : 'Pengajuan Moda Tambahan (Lama)';
    }

    /*
    |--------------------------------------------------------------------------
    | Scope
    |--------------------------------------------------------------------------
    */

    public function scopeTerbuka($query)
    {
        return $query->where(
            'status',
            self::MENUNGGU
        );
    }

    public function scopeUntukLaporan($query, int $idRute)
    {
        return $query->where(
            'id_rute_asal',
            $idRute
        );
    }

    public function scopeUntukTujuan($query, int $idTujuan)
    {
        return $query->where(
            'id_rute_subsidi_tujuan',
            $idTujuan
        );
    }
}
