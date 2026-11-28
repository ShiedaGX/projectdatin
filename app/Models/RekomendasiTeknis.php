<?php

namespace App\Models;

use App\Support\SuratOptions;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RekomendasiTeknis extends Model
{
    protected $table = 'rekomendasi_teknis';

    protected $primaryKey = 'id_rekomendasi_teknis';

    protected $fillable = [
        'id_pengajuan_surat',
        'id_rute_subsidi',
        'id_user',
        'nama_file',
        'nomor_surat',
        'path_file',
        'ukuran',
        'catatan',
        'is_aktif',
    ];

    protected $casts = [
        'is_aktif' => 'boolean',
        'ukuran' => 'integer',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relasi lama
    |--------------------------------------------------------------------------
    */

    public function pengajuan(): BelongsTo
    {
        return $this->belongsTo(
            PengajuanSurat::class,
            'id_pengajuan_surat',
            'id_pengajuan_surat'
        );
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'id_user',
            'id_user'
        );
    }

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

    public function getLaporanIndukAttribute(): ?RuteSubsidi
    {
        if ($this->id_rute_subsidi !== null) {
            return $this->rute;
        }

        return $this->pengajuan?->rute;
    }

    public function getNomorLaporanAttribute(): string
    {
        return $this->laporan_induk?->nomor_laporan
            ?? '-';
    }

    public function getNamaModaAttribute(): string
    {
        return $this->laporan_induk?->nama_moda
            ?? '-';
    }

    public function getJumlahModaAttribute(): int
    {
        return $this->laporan_induk?->jumlah_moda
            ?? 0;
    }

    public function getDaftarModaAttribute()
    {
        return $this->laporan_induk?->daftarModa
            ?? collect();
    }

    /*
    |--------------------------------------------------------------------------
    | Hak akses dokumen SRT
    |--------------------------------------------------------------------------
    */

    public function bisaDiaksesOleh(User $user): bool
    {
        $laporan = $this->laporan_induk;

        if (!$laporan) {
            return false;
        }

        // Pastikan relasi CHR dan laporan induk konsisten.
        $pengajuan = $this->pengajuan;

        if (
            $pengajuan
            && (int) $pengajuan->id_rute_subsidi
                !== (int) $laporan->id_rute_subsidi
        ) {
            return false;
        }

        // Super Admin dapat mengakses dokumen laporan.
        if ($user->isSuperAdmin()) {
            return true;
        }

        // INTRAM mengikuti hak akses yang diberikan.
        if ($user->isIntram()) {
            return $user->bisa('rekomendasi_teknis.unggah')
                || $user->bisa('cakupan.lihat_unggahan');
        }

        // Pengguna Moda dapat mengakses SRT aktif
        // apabila terlibat dalam laporan tersebut.
        if ($user->isModa()) {
            if (
                $user->id_moda === null
                || !$this->is_aktif
            ) {
                return false;
            }

            return $laporan->memilikiModa(
                (int) $user->id_moda
            );
        }

        // Pemda hanya dapat mengakses laporan miliknya.
        $pemda = $laporan->pemda;

        return $pemda !== null
            && $pemda->id_user !== null
            && (int) $pemda->id_user
                === (int) $user->id_user;
    }

    /*
    |--------------------------------------------------------------------------
    | Informasi berkas
    |--------------------------------------------------------------------------
    */

    public function getUkuranTeksAttribute(): string
    {
        return SuratOptions::formatUkuran(
            (int) $this->ukuran
        );
    }

    public function getEkstensiAttribute(): string
    {
        return strtoupper(
            pathinfo(
                $this->nama_file,
                PATHINFO_EXTENSION
            )
        );
    }

    public function getStatusDokumenAttribute(): string
    {
        return $this->is_aktif
            ? 'Aktif'
            : 'Tidak Aktif';
    }

    /*
    |--------------------------------------------------------------------------
    | Scope
    |--------------------------------------------------------------------------
    */

    public function scopeAktif($query)
    {
        return $query->where(
            'rekomendasi_teknis.is_aktif',
            true
        );
    }

    public function scopeUntukLaporan($query, int $idRute)
    {
        return $query->where(function ($q) use ($idRute) {
            $q->where(
                'rekomendasi_teknis.id_rute_subsidi',
                $idRute
            )
            ->orWhere(function ($lama) use ($idRute) {
                $lama->whereNull(
                    'rekomendasi_teknis.id_rute_subsidi'
                )
                ->whereHas(
                    'pengajuan',
                    fn ($surat) => $surat->where(
                        'id_rute_subsidi',
                        $idRute
                    )
                );
            });
        });
    }
}
