<?php

namespace App\Models;

use App\Support\SuratOptions;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class PengajuanSurat extends Model
{
    protected $table = 'pengajuan_surat';

    protected $primaryKey = 'id_pengajuan_surat';

    protected $fillable = [
        'id_user',
        'id_moda',
        'id_rute_subsidi',
        'id_rute_subsidi_moda',
        'siklus_review',
        'tujuan',
        'status',
        'catatan_pengiriman',
        'catatan_review',
        'dikirim_at',
    ];

    protected $attributes = [
        'siklus_review' => 1,
    ];

    protected $casts = [
        'dikirim_at' => 'datetime',
        'siklus_review' => 'integer',
    ];

    /*
    |--------------------------------------------------------------------------
    | RELASI DASAR
    |--------------------------------------------------------------------------
    */

    public function user(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'id_user',
            'id_user'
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

    public function rute(): BelongsTo
    {
        return $this->belongsTo(
            RuteSubsidi::class,
            'id_rute_subsidi',
            'id_rute_subsidi'
        );
    }

    public function peninjauan(): HasMany
    {
        return $this->hasMany(
            PeninjauanSurat::class,
            'id_pengajuan_surat',
            'id_pengajuan_surat'
        );
    }

    public function rekomendasi(): HasOne
    {
        return $this->hasOne(
            RekomendasiTeknis::class,
            'id_pengajuan_surat',
            'id_pengajuan_surat'
        );
    }

    public function dokumen(): HasMany
    {
        return $this->hasMany(
            DokumenSurat::class,
            'id_pengajuan_surat',
            'id_pengajuan_surat'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | RELASI SNAPSHOT HISTORIS CHR
    |--------------------------------------------------------------------------
    |
    | Satu CHR memiliki maksimal satu snapshot.
    |
    | CHR yang dibuat sebelum fitur snapshot
    | dapat memiliki relasi snapshot bernilai null.
    |
    */

    public function snapshot(): HasOne
    {
        return $this->hasOne(
            PengajuanSuratSnapshot::class,
            'id_pengajuan_surat',
            'id_pengajuan_surat'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | INFORMASI KETERSEDIAAN SNAPSHOT
    |--------------------------------------------------------------------------
    |
    | Menghasilkan nilai boolean untuk menunjukkan
    | apakah CHR memiliki snapshot historis.
    |
    | Apabila relasi sudah dimuat, tidak perlu
    | menjalankan query tambahan.
    |
    */

    public function getMemilikiSnapshotAttribute(): bool
    {
        if ($this->relationLoaded('snapshot')) {
            return $this->getRelation('snapshot') !== null;
        }

        return $this->snapshot()->exists();
    }

    /*
    |--------------------------------------------------------------------------
    | RELASI MULTIMODA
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

    public function permintaanRevisi(): HasMany
    {
        return $this->hasMany(
            PermintaanRevisi::class,
            'id_pengajuan_surat',
            'id_pengajuan_surat'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | INFORMASI SURAT
    |--------------------------------------------------------------------------
    */

    public function getNomorAttribute(): string
    {
        return 'SR-'
            . ($this->created_at
                ? $this->created_at->format('Y')
                : date('Y'))
            . '-'
            . str_pad(
                (string) $this->id_pengajuan_surat,
                4,
                '0',
                STR_PAD_LEFT
            );
    }

    public function getKelasStatusAttribute(): string
    {
        return SuratOptions::kelasStatus(
            $this->status
        );
    }

    public function getSudahDikirimAttribute(): bool
    {
        return $this->status !== SuratOptions::DRAF;
    }

    public function getNamaModaAttribute(): string
    {
        return $this->ruteModa?->moda?->nama_moda
            ?? $this->moda?->nama_moda
            ?? '-';
    }

    public function getSudahDisetujuiAttribute(): bool
    {
        return $this->status === SuratOptions::DISETUJUI;
    }

    /*
    |--------------------------------------------------------------------------
    | KONSISTENSI RELASI MODA
    |--------------------------------------------------------------------------
    */

    public function getRelasiModaValidAttribute(): bool
    {
        if ($this->id_rute_subsidi_moda === null) {
            return $this->rute !== null
                && !$this->rute->is_multimoda
                && $this->id_moda !== null
                && (int) $this->rute->id_moda
                    === (int) $this->id_moda;
        }

        $rm = $this->ruteModa;

        return $rm !== null
            && $this->id_rute_subsidi !== null
            && $this->id_moda !== null
            && (int) $rm->id_rute_subsidi
                === (int) $this->id_rute_subsidi
            && (int) $rm->id_moda
                === (int) $this->id_moda;
    }

    /*
    |--------------------------------------------------------------------------
    | INFORMASI SIKLUS REVIEW
    |--------------------------------------------------------------------------
    */

    public function getSiklusAktifAttribute(): bool
    {
        if (
            !$this->relasi_moda_valid
            || $this->ruteModa === null
        ) {
            return false;
        }

        return (int) $this->siklus_review
            === (int) $this->ruteModa->siklus_review;
    }

    public function getHistorisAttribute(): bool
    {
        if (
            !$this->relasi_moda_valid
            || $this->ruteModa === null
        ) {
            return false;
        }

        return (int) $this->siklus_review
            < (int) $this->ruteModa->siklus_review;
    }

    public function getSiklusValidAttribute(): bool
    {
        if (
            !$this->relasi_moda_valid
            || $this->ruteModa === null
        ) {
            return false;
        }

        return $this->siklus_review >= 1
            && $this->siklus_review
                <= $this->ruteModa->siklus_review;
    }

    public function getLabelSiklusReviewAttribute(): string
    {
        return 'Siklus Review ' . $this->siklus_review;
    }

    public function getStatusSiklusAttribute(): string
    {
        if ($this->siklus_aktif) {
            return 'Siklus Aktif';
        }

        if ($this->historis) {
            return 'Riwayat';
        }

        return 'Tidak Terhubung';
    }

    public function getSudahDisetujuiAktifAttribute(): bool
    {
        return $this->siklus_aktif
            && $this->sudah_disetujui;
    }

    /*
    |--------------------------------------------------------------------------
    | STATUS PENGUNCIAN CHR
    |--------------------------------------------------------------------------
    */

    public function getTerkunciAttribute(): bool
    {
        return in_array(
            $this->status,
            [
                SuratOptions::TERKIRIM,
                SuratOptions::DALAM_REVIEW,
                SuratOptions::DISETUJUI,
            ],
            true
        );
    }

    public function getBisaDiubahAttribute(): bool
    {
        return $this->siklus_aktif
            && $this->status === SuratOptions::DRAF;
    }

    /*
    |--------------------------------------------------------------------------
    | TUJUAN YANG TERCAKUP DALAM CHR
    |--------------------------------------------------------------------------
    |
    | Daftar tujuan saat ini berasal dari relasi moda.
    |
    | Untuk CHR historis, daftar ini belum merupakan
    | snapshot tujuan pada waktu CHR dikirim.
    |
    | Penggunaan snapshot untuk tampilan historis
    | akan diintegrasikan pada tahap berikutnya.
    |
    */

    public function getDaftarTujuanAttribute()
    {
        if (!$this->relasi_moda_valid) {
            return collect();
        }

        if ($this->ruteModa) {
            return $this->ruteModa->daftar_tujuan;
        }

        return $this->rute->tujuan;
    }

    public function getJumlahTujuanAttribute(): int
    {
        return $this->daftar_tujuan->count();
    }

    /*
    |--------------------------------------------------------------------------
    | QUERY SCOPE SIKLUS REVIEW
    |--------------------------------------------------------------------------
    */

    public function scopeUntukRelasiModa(
        $query,
        RuteSubsidiModa $relasiModa
    ) {
        return $query
            ->where(
                'pengajuan_surat.id_rute_subsidi_moda',
                $relasiModa->id_rute_subsidi_moda
            )
            ->where(
                'pengajuan_surat.id_rute_subsidi',
                $relasiModa->id_rute_subsidi
            )
            ->where(
                'pengajuan_surat.id_moda',
                $relasiModa->id_moda
            );
    }

    public function scopeUntukSiklusModa(
        $query,
        RuteSubsidiModa $relasiModa
    ) {
        return $query
            ->untukRelasiModa($relasiModa)
            ->where(
                'pengajuan_surat.siklus_review',
                $relasiModa->siklus_review
            );
    }

    public function scopeSiklusAktif($query)
    {
        return $query->whereHas(
            'ruteModa',
            function ($q) {
                $q->whereColumn(
                    'rute_subsidi_moda.siklus_review',
                    'pengajuan_surat.siklus_review'
                )
                ->whereColumn(
                    'rute_subsidi_moda.id_rute_subsidi',
                    'pengajuan_surat.id_rute_subsidi'
                )
                ->whereColumn(
                    'rute_subsidi_moda.id_moda',
                    'pengajuan_surat.id_moda'
                );
            }
        );
    }

    public function scopeHistoris($query)
    {
        return $query->whereHas(
            'ruteModa',
            function ($q) {
                $q->whereColumn(
                    'pengajuan_surat.siklus_review',
                    '<',
                    'rute_subsidi_moda.siklus_review'
                )
                ->whereColumn(
                    'rute_subsidi_moda.id_rute_subsidi',
                    'pengajuan_surat.id_rute_subsidi'
                )
                ->whereColumn(
                    'rute_subsidi_moda.id_moda',
                    'pengajuan_surat.id_moda'
                );
            }
        );
    }

    /*
    |--------------------------------------------------------------------------
    | HAK AKSES
    |--------------------------------------------------------------------------
    */

    public function bisaDiaksesOleh(User $user): bool
    {
        if ($user->isModa()) {
            if (
                $user->id_moda === null
                || $this->id_moda === null
                || (int) $this->id_moda
                    !== (int) $user->id_moda
            ) {
                return false;
            }

            /*
             * Surat lama yang belum terhubung ke laporan
             * tetap mengikuti kepemilikan moda sebelumnya.
             */

            if (
                $this->id_rute_subsidi === null
                && $this->id_rute_subsidi_moda === null
            ) {
                return true;
            }

            return $this->relasi_moda_valid;
        }

        /*
         * CHR berstatus draf tidak dapat diakses
         * oleh pengguna non-moda.
         */

        if (!$this->sudah_dikirim) {
            return false;
        }

        if (
            $user->isSuperAdmin()
            || (
                $user->isIntram()
                && $user->bisa('chr.tinjau')
            )
        ) {
            return true;
        }

        $pemda = $this->rute?->pemda;

        return $pemda !== null
            && $pemda->id_user !== null
            && (int) $pemda->id_user
                === (int) $user->id_user;
    }
}
