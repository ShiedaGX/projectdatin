<?php

namespace App\Models;

use App\Support\StatusPengajuan;
use App\Support\SuratOptions;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RuteSubsidiModa extends Model
{
    protected $table = 'rute_subsidi_moda';

    protected $primaryKey = 'id_rute_subsidi_moda';

    public $timestamps = true;

    protected $fillable = [
        'id_rute_subsidi',
        'id_moda',
        'status_pengajuan',
        'siklus_review',
    ];

    protected $attributes = [
        'status_pengajuan' => StatusPengajuan::MENUNGGU,
        'siklus_review' => 1,
    ];

    protected $casts = [
        'siklus_review' => 'integer',
    ];

    /*
    |--------------------------------------------------------------------------
    | RELASI DASAR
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

    public function moda(): BelongsTo
    {
        return $this->belongsTo(
            Moda::class,
            'id_moda',
            'id_moda'
        );
    }

    public function tujuanModa(): HasMany
    {
        return $this->hasMany(
            RuteSubsidiTujuanModa::class,
            'id_rute_subsidi_moda',
            'id_rute_subsidi_moda'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | SELURUH RIWAYAT CHR
    |--------------------------------------------------------------------------
    |
    | Relasi ini mencakup seluruh pengajuan CHR,
    | termasuk CHR dari siklus review sebelumnya.
    |
    */

    public function pengajuanSurat(): HasMany
    {
        return $this->hasMany(
            PengajuanSurat::class,
            'id_rute_subsidi_moda',
            'id_rute_subsidi_moda'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | CHR SIKLUS BERJALAN
    |--------------------------------------------------------------------------
    |
    | Method ini digunakan pada satu instance relasi moda.
    | Jangan digunakan untuk eager loading beberapa moda
    | dengan siklus review yang berbeda.
    |
    */

    public function pengajuanSuratSiklusAktif(): HasMany
    {
        return $this->pengajuanSurat()
            ->where(
                'siklus_review',
                $this->siklus_review
            );
    }

    public function pengajuanSuratHistoris(): HasMany
    {
        return $this->pengajuanSurat()
            ->where(
                'siklus_review',
                '<',
                $this->siklus_review
            );
    }

    public function verifikasi(): HasMany
    {
        return $this->hasMany(
            VerifikasiPengajuan::class,
            'id_rute_subsidi_moda',
            'id_rute_subsidi_moda'
        );
    }

    public function permintaanRevisi(): HasMany
    {
        return $this->hasMany(
            PermintaanRevisi::class,
            'id_rute_subsidi_moda',
            'id_rute_subsidi_moda'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | INFORMASI MODA DAN STATUS
    |--------------------------------------------------------------------------
    */

    public function getNamaModaAttribute(): string
    {
        return $this->moda?->nama_moda ?? '-';
    }

    public function getGrupStatusAttribute(): string
    {
        return StatusPengajuan::grup(
            $this->status_pengajuan
        );
    }

    public function getSedangMenungguAttribute(): bool
    {
        return $this->grup_status === 'menunggu';
    }

    public function getLabelStatusModaAttribute(): string
    {
        return StatusPengajuan::LABEL_GRUP[
            $this->grup_status
        ] ?? $this->status_pengajuan;
    }

    public function getKelasStatusModaAttribute(): string
    {
        return 's-' . $this->grup_status;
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

    public function getPernahDirevisiAttribute(): bool
    {
        return $this->siklus_review > 1;
    }

    /*
    |--------------------------------------------------------------------------
    | CHR TERBARU PADA SIKLUS BERJALAN
    |--------------------------------------------------------------------------
    */

    public function getChrTerbaruAttribute(): ?PengajuanSurat
    {
        if ($this->relationLoaded('pengajuanSurat')) {
            return $this->pengajuanSurat
                ->filter(
                    fn ($surat) =>
                        (int) $surat->siklus_review
                            === (int) $this->siklus_review
                )
                ->sortByDesc('id_pengajuan_surat')
                ->first();
        }

        return $this->pengajuanSuratSiklusAktif()
            ->orderByDesc('id_pengajuan_surat')
            ->first();
    }

    /*
    |--------------------------------------------------------------------------
    | CHR TERBARU DARI SELURUH SIKLUS
    |--------------------------------------------------------------------------
    */

    public function getChrTerbaruSemuaSiklusAttribute(): ?PengajuanSurat
    {
        if ($this->relationLoaded('pengajuanSurat')) {
            return $this->pengajuanSurat
                ->sortByDesc('id_pengajuan_surat')
                ->first();
        }

        return $this->pengajuanSurat()
            ->orderByDesc('id_pengajuan_surat')
            ->first();
    }

    /*
    |--------------------------------------------------------------------------
    | CHR TERKUNCI PADA SIKLUS BERJALAN
    |--------------------------------------------------------------------------
    */

    public function getChrTerkunciAttribute(): ?PengajuanSurat
    {
        return $this->pengajuanSuratSiklusAktif()
            ->whereIn('status', [
                SuratOptions::TERKIRIM,
                SuratOptions::DALAM_REVIEW,
                SuratOptions::DISETUJUI,
            ])
            ->orderByDesc('id_pengajuan_surat')
            ->first();
    }

    /*
    |--------------------------------------------------------------------------
    | DRAF CHR SIKLUS BERJALAN
    |--------------------------------------------------------------------------
    */

    public function getChrDrafAttribute(): ?PengajuanSurat
    {
        return $this->pengajuanSuratSiklusAktif()
            ->where('status', SuratOptions::DRAF)
            ->orderByDesc('id_pengajuan_surat')
            ->first();
    }

    /*
    |--------------------------------------------------------------------------
    | KEBUTUHAN PENGAJUAN CHR
    |--------------------------------------------------------------------------
    */

    public function getPerluChrAttribute(): bool
    {
        if ($this->grup_status !== 'disetujui') {
            return false;
        }

        if ($this->chr_terkunci !== null) {
            return false;
        }

        $chr = $this->chr_terbaru;

        return !$chr || in_array($chr->status, [
            SuratOptions::DRAF,
            SuratOptions::PERLU_PERBAIKAN,
            SuratOptions::DITOLAK,
        ], true);
    }

    /*
    |--------------------------------------------------------------------------
    | STATUS PERSETUJUAN CHR SIKLUS BERJALAN
    |--------------------------------------------------------------------------
    */

    public function getChrDisetujuiAttribute(): bool
    {
        $chr = $this->chr_terbaru;

        return $chr !== null
            && $chr->status === SuratOptions::DISETUJUI;
    }

    /*
    |--------------------------------------------------------------------------
    | JUMLAH CHR
    |--------------------------------------------------------------------------
    */

    public function getJumlahChrAttribute(): int
    {
        return $this->pengajuanSurat()->count();
    }

    public function getJumlahChrSiklusAktifAttribute(): int
    {
        return $this->pengajuanSuratSiklusAktif()
            ->count();
    }

    public function getJumlahChrHistorisAttribute(): int
    {
        return $this->pengajuanSuratHistoris()
            ->count();
    }

    /*
    |--------------------------------------------------------------------------
    | TUJUAN YANG DICAKUP MODA
    |--------------------------------------------------------------------------
    */

    public function getJumlahTujuanAttribute(): int
    {
        return $this->tujuanModa->count();
    }

    public function getDaftarTujuanAttribute()
    {
        return $this->tujuanModa
            ->map(fn ($item) => $item->tujuan?->kabKota)
            ->filter()
            ->unique('id_kab_kota')
            ->sortBy('nama_kab_kota')
            ->values();
    }

    /*
    |--------------------------------------------------------------------------
    | HAK AKSES MODA
    |--------------------------------------------------------------------------
    */

    public function milikModa(User $user): bool
    {
        return $user->isModa()
            && $user->id_moda !== null
            && (int) $user->id_moda
                === (int) $this->id_moda;
    }

    public function scopeUntukModa($query, User $user)
    {
        if (!$user->isModa() || $user->id_moda === null) {
            return $query->whereRaw('1 = 0');
        }

        return $query->where(
            'rute_subsidi_moda.id_moda',
            $user->id_moda
        );
    }
}
