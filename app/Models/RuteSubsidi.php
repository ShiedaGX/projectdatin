<?php

namespace App\Models;

use App\Models\Concerns\DataDaerah;
use App\Support\StatusPengajuan;
use App\Support\SuratOptions;
use App\Support\Tanggal;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class RuteSubsidi extends Model
{
    use DataDaerah;

    protected $table = 'rute_subsidi';

    protected $primaryKey = 'id_rute_subsidi';

    public $timestamps = true;

    protected $casts = [
        'tanggal_pengajuan' => 'date',
        'is_multimoda' => 'boolean',
    ];

    protected $fillable = [
        'id_pemda',
        'id_moda',
        'is_multimoda',
        'id_kab_kota_asal',
        'id_kab_kota_tujuan',
        'status_pengajuan',
        'tanggal_pengajuan',
        'klasifikasi_pemda',
        'keterangan_pemda',
        'potensi_pemda',
        'kebutuhan_konektivitas',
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

    /*
     * Relasi moda lama tetap dipertahankan
     * untuk kompatibilitas selama transisi.
     */

    public function moda(): BelongsTo
    {
        return $this->belongsTo(
            Moda::class,
            'id_moda',
            'id_moda'
        );
    }

    public function kabKotaAsal(): BelongsTo
    {
        return $this->belongsTo(
            KabKota::class,
            'id_kab_kota_asal',
            'id_kab_kota'
        );
    }

    public function kabKotaTujuan(): BelongsTo
    {
        return $this->belongsTo(
            KabKota::class,
            'id_kab_kota_tujuan',
            'id_kab_kota'
        );
    }

    public function tujuan(): BelongsToMany
    {
        return $this->belongsToMany(
            KabKota::class,
            'rute_subsidi_tujuan',
            'id_rute_subsidi',
            'id_kab_kota_tujuan'
        )
            ->withPivot(
                'id_rute_subsidi_tujuan',
                'komoditas',
                'berat'
            )
            ->withTimestamps()
            ->orderBy('nama_kab_kota');
    }

    public function verifikasi(): HasMany
    {
        return $this->hasMany(
            VerifikasiPengajuan::class,
            'id_rute_subsidi',
            'id_rute_subsidi'
        );
    }

    public function pengajuanSurat(): HasMany
    {
        return $this->hasMany(
            PengajuanSurat::class,
            'id_rute_subsidi',
            'id_rute_subsidi'
        );
    }

    public function rekomendasi(): HasManyThrough
    {
        return $this->hasManyThrough(
            RekomendasiTeknis::class,
            PengajuanSurat::class,
            'id_rute_subsidi',
            'id_pengajuan_surat',
            'id_rute_subsidi',
            'id_pengajuan_surat'
        );
    }

    public function dokumen(): HasMany
    {
        return $this->hasMany(
            DokumenPengajuan::class,
            'id_rute_subsidi',
            'id_rute_subsidi'
        );
    }

    public function potensiKomoditasAsal(): HasMany
    {
        return $this->hasMany(
            RuteSubsidiPotensiKomoditas::class,
            'id_rute_subsidi',
            'id_rute_subsidi'
        );
    }

public function detailKomoditasTujuan(): HasMany
    {
        return $this->hasMany(
            RuteSubsidiTujuanKomoditas::class,
            'id_rute_subsidi',
            'id_rute_subsidi'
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
            'id_rute_subsidi',
            'id_rute_subsidi'
        );
    }

    public function detailTujuan(): HasMany
    {
        return $this->hasMany(
            RuteSubsidiTujuan::class,
            'id_rute_subsidi',
            'id_rute_subsidi'
        );
    }

    public function tujuanModa(): HasMany
    {
        return $this->hasMany(
            RuteSubsidiTujuanModa::class,
            'id_rute_subsidi',
            'id_rute_subsidi'
        );
    }

    public function daftarModa(): BelongsToMany
    {
        return $this->belongsToMany(
            Moda::class,
            'rute_subsidi_moda',
            'id_rute_subsidi',
            'id_moda'
        )
            ->withPivot(
                'id_rute_subsidi_moda',
                'status_pengajuan'
            )
            ->withTimestamps()
            ->orderBy('nama_moda');
    }

    public function rekomendasiInduk(): HasMany
    {
        return $this->hasMany(
            RekomendasiTeknis::class,
            'id_rute_subsidi',
            'id_rute_subsidi'
        );
    }

    public function rekomendasiAktif(): HasMany
    {
        return $this->rekomendasiInduk()
            ->where('is_aktif', true);
    }

    public function permintaanRevisi(): HasMany
    {
        return $this->hasMany(
            PermintaanRevisi::class,
            'id_rute_asal',
            'id_rute_subsidi'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Informasi laporan
    |--------------------------------------------------------------------------
    */

    public function getNomorLaporanAttribute(): string
    {
        $waktu = $this->created_at
            ?? $this->tanggal_pengajuan;

        return 'LP-'
            . ($waktu ? $waktu->format('Y') : date('Y'))
            . '-'
            . str_pad(
                (string) $this->id_rute_subsidi,
                5,
                '0',
                STR_PAD_LEFT
            );
    }

    public function getWaktuPengajuanAttribute()
    {
        return $this->created_at
            ?? $this->tanggal_pengajuan;
    }

    public function getTanggalLengkapAttribute(): string
    {
        return Tanggal::panjang(
            $this->waktu_pengajuan
        );
    }

    public function getJamPengajuanAttribute(): string
    {
        return $this->created_at
            ? Tanggal::jam($this->created_at)
            : '';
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

    public function getKelasStatusModaAttribute(): string
    {
        return 's-' . $this->grup_status;
    }

    public function getLabelStatusModaAttribute(): string
    {
        return StatusPengajuan::LABEL_GRUP[
            $this->grup_status
        ] ?? $this->status_pengajuan;
    }

    /*
    |--------------------------------------------------------------------------
    | Informasi multimoda
    |--------------------------------------------------------------------------
    */

    public function getNamaModaAttribute(): string
    {
        $nama = $this->daftarModa
            ->pluck('nama_moda')
            ->filter()
            ->unique()
            ->implode(', ');

        if ($nama !== '') {
            return $nama;
        }

        return $this->is_multimoda
            ? '-'
            : ($this->moda?->nama_moda ?? '-');
    }

    public function getJumlahModaAttribute(): int
    {
        if ($this->ruteModa->isNotEmpty()) {
            return $this->ruteModa->count();
        }

        return !$this->is_multimoda && $this->id_moda
            ? 1
            : 0;
    }

    public function getMemilikiBanyakModaAttribute(): bool
    {
        return $this->jumlah_moda > 1;
    }

    public function memilikiModa(int $idModa): bool
    {
        if ($this->ruteModa->isNotEmpty()) {
            return $this->ruteModa->contains(
                fn ($item) =>
                    (int) $item->id_moda === $idModa
            );
        }

        return !$this->is_multimoda
            && $this->id_moda !== null
            && (int) $this->id_moda === $idModa;
    }

    public function modaUntuk(int $idModa): ?RuteSubsidiModa
    {
        return $this->ruteModa->first(
            fn ($item) =>
                (int) $item->id_moda === $idModa
        );
    }

    public function tujuanUntukModa(int $idModa)
    {
        $ruteModa = $this->modaUntuk($idModa);

        if (!$ruteModa) {
            return collect();
        }

        return $this->detailTujuan
            ->filter(function ($tujuan) use ($ruteModa) {
                return $tujuan->tujuanModa->contains(
                    fn ($item) =>
                        (int) $item->id_rute_subsidi_moda
                        === (int) $ruteModa->id_rute_subsidi_moda
                );
            })
            ->values();
    }

    public function scopeUntukModa($query, int $idModa)
    {
        return $query->where(function ($q) use ($idModa) {
            $q->whereHas('ruteModa', function ($rm) use ($idModa) {
                $rm->where('id_moda', $idModa);
            })
            ->orWhere(function ($lama) use ($idModa) {
                $lama->where('is_multimoda', false)
                    ->whereDoesntHave('ruteModa')
                    ->where('rute_subsidi.id_moda', $idModa);
            });
        });
    }

    /*
    |--------------------------------------------------------------------------
    | Informasi CHR lama
    |--------------------------------------------------------------------------
    |
    | Dipertahankan untuk controller lama.
    | Controller multimoda nantinya memakai CHR per moda.
    |
    */

    public function getChrTerbaruAttribute(): ?PengajuanSurat
    {
        return $this->pengajuanSurat
            ->sortByDesc('id_pengajuan_surat')
            ->first();
    }

    public function getPerluChrAttribute(): bool
    {
        $chr = $this->chr_terbaru;

        return !$chr || in_array($chr->status, [
            SuratOptions::DRAF,
            SuratOptions::PERLU_PERBAIKAN,
            SuratOptions::DITOLAK,
        ], true);
    }

    public function getTanggalDisetujuiAttribute()
    {
        $v = $this->verifikasi
            ->where('status_verifikasi', 'Disetujui')
            ->sortByDesc('id_verifikasi_pengajuan')
            ->first();

        return $v
            ? $v->tanggal_verifikasi
            : $this->updated_at;
    }

    /*
    |--------------------------------------------------------------------------
    | Informasi CHR per moda
    |--------------------------------------------------------------------------
    */

    public function chrUntukModa(int $idModa): ?PengajuanSurat
    {
        $ruteModa = $this->modaUntuk($idModa);

        return $ruteModa?->chr_terbaru;
    }

    public function getJumlahChrDisetujuiAttribute(): int
    {
        return $this->ruteModa
            ->filter(fn ($item) => $item->chr_disetujui)
            ->count();
    }

    public function getSemuaChrDisetujuiAttribute(): bool
    {
        if ($this->ruteModa->isEmpty()) {
            return false;
        }

        return $this->ruteModa->every(function ($item) {
            return in_array($item->status_pengajuan, [
                StatusPengajuan::V2,
                StatusPengajuan::FINAL,
            ], true) && $item->chr_disetujui;
        });
    }

    public function getAdaRevisiTerbukaAttribute(): bool
    {
        return $this->permintaanRevisi()
            ->where('status', PermintaanRevisi::MENUNGGU)
            ->exists();
    }

    /*
    |--------------------------------------------------------------------------
    | Rekomendasi teknis lama
    |--------------------------------------------------------------------------
    */

    public function getRekomendasiTerbaruAttribute(): ?RekomendasiTeknis
    {
        return $this->rekomendasi
            ->sortByDesc('id_rekomendasi_teknis')
            ->first();
    }

    public function getAdaPenolakanModaAttribute(): bool
    {
        return $this->status_pengajuan === StatusPengajuan::DITOLAK
            || $this->ruteModa->contains(function ($rm) {
                return $rm->status_pengajuan === StatusPengajuan::DITOLAK
                    || $rm->chr_terbaru?->status === SuratOptions::DITOLAK;
            });
    }

    public function getLayakSrtAttribute(): bool
    {
        if ($this->ada_penolakan_moda) {
            return false;
        }

        $statusWajib = $this->rekomendasi_terbaru
            ? StatusPengajuan::FINAL
            : StatusPengajuan::V2;

        if ($this->status_pengajuan !== $statusWajib) {
            return false;
        }

        if ($this->ruteModa->isNotEmpty()) {
            return $this->semua_chr_disetujui;
        }

        // Kompatibilitas laporan lama satu moda.
        if ($this->is_multimoda || !$this->id_moda) {
            return false;
        }

        $chr = $this->pengajuanSurat
            ->where('id_moda', $this->id_moda)
            ->sortByDesc('siklus_review')
            ->sortByDesc('id_pengajuan_surat')
            ->first();

        return $chr !== null
            && $chr->status === SuratOptions::DISETUJUI;
    }

    public function getStatusRekomendasiAttribute(): array
    {
        if ($this->ada_penolakan_moda) {
            return ['Terkunci - Ada Penolakan', 'sr-ditolak'];
        }

        if (!$this->layak_srt) {
            return [
                'Menunggu Seluruh CHR',
                'sr-belum',
            ];
        }

        if ($this->rekomendasi_terbaru) {
            return ['Terunggah', 'sr-disetujui'];
        }

        return [
            'Menunggu Rekomendasi Teknis',
            'sr-dalam-review',
        ];
    }

public function getSrtAktifAttribute(): ?RekomendasiTeknis
    {
        $aktif = $this->rekomendasiAktif;

        if ($aktif->count() !== 1) {
            return null;
        }

        return $aktif->first();
    }

    public function getJumlahSrtAttribute(): int
    {
        return $this->rekomendasiInduk->count();
    }
}
