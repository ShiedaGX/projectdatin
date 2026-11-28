<?php

namespace App\Models;

use App\Support\StatusPengajuan;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class DataPemda extends Model
{
    protected $table = 'data_pemda';

    protected $primaryKey = 'id_pemda';

    public $timestamps = false;

    protected $fillable = [
        'id_user',
        'id_kab_kota',
        'potensi_pemda',
        'nama_pemda',
        'kontak_pemda',
        'klasifikasi_pemda',
        'keterangan_pemda',
        'kebutuhan_konektivitas',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relasi dasar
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

    public function kabKota(): BelongsTo
    {
        return $this->belongsTo(
            KabKota::class,
            'id_kab_kota',
            'id_kab_kota'
        );
    }

    public function permintaanRevisi(): HasMany
    {
        return $this->hasMany(
            PermintaanRevisi::class,
            'id_pemda',
            'id_pemda'
        );
    }

    public function ruteSubsidi(): HasMany
    {
        return $this->hasMany(
            RuteSubsidi::class,
            'id_pemda',
            'id_pemda'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Relasi multimoda
    |--------------------------------------------------------------------------
    */

    public function ruteModa(): HasManyThrough
    {
        return $this->hasManyThrough(
            RuteSubsidiModa::class,
            RuteSubsidi::class,
            'id_pemda',
            'id_rute_subsidi',
            'id_pemda',
            'id_rute_subsidi'
        );
    }

    public function detailTujuan(): HasManyThrough
    {
        return $this->hasManyThrough(
            RuteSubsidiTujuan::class,
            RuteSubsidi::class,
            'id_pemda',
            'id_rute_subsidi',
            'id_pemda',
            'id_rute_subsidi'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Informasi klasifikasi daerah
    |--------------------------------------------------------------------------
    */

    public static function normalisasiKlasifikasi(
        ?string $nilai
    ): string {
        $v = mb_strtolower((string) $nilai);

        $p = str_contains($v, 'prioritas');

        $s = str_contains($v, 'strategis');

        return $p && $s
            ? 'Prioritas Strategis'
            : (
                $p
                    ? 'Prioritas'
                    : (
                        $s
                            ? 'Strategis'
                            : 'Belum diklasifikasi'
                    )
            );
    }

    public function getKlasifikasiLabelAttribute(): string
    {
        return self::normalisasiKlasifikasi(
            $this->klasifikasi_pemda
        );
    }

    public function getSektorTerdeteksiAttribute(): array
    {
        return \App\Support\Sektor::deteksi(
            (string) $this->potensi_pemda
        );
    }

    public function getJumlahSektorAttribute(): int
    {
        return count($this->sektor_terdeteksi);
    }

    public function getJumlahTujuanAttribute(): ?int
    {
        $teks = trim(
            (string) $this->kebutuhan_konektivitas
        );

        if ($teks === '') {
            return null;
        }

        $butir = array_filter(
            array_map(
                'trim',
                preg_split('/[,;\n]+/', $teks)
            ),
            fn ($x) => $x !== ''
        );

        return count($butir);
    }

    /*
    |--------------------------------------------------------------------------
    | Informasi pengajuan
    |--------------------------------------------------------------------------
    */

    public function getPengajuanTerbaruAttribute(): ?RuteSubsidi
    {
        return $this->ruteSubsidi
            ->sortByDesc('id_rute_subsidi')
            ->first();
    }

    public function getJumlahLaporanAttribute(): int
    {
        return $this->ruteSubsidi->count();
    }

    /*
     * Daftar moda unik dari seluruh laporan Pemda.
     */

    public function getDaftarIdModaAttribute(): array
    {
        $this->loadMissing(
            'ruteSubsidi.ruteModa'
        );

        return $this->ruteSubsidi
            ->flatMap(function ($rute) {
                if ($rute->ruteModa->isNotEmpty()) {
                    return $rute->ruteModa
                        ->pluck('id_moda');
                }

                if (
                    !$rute->is_multimoda
                    && $rute->id_moda !== null
                ) {
                    return [$rute->id_moda];
                }

                return [];
            })
            ->filter(fn ($id) => $id !== null)
            ->map(fn ($id) => (int) $id)
            ->unique()
            ->values()
            ->all();
    }

    public function getJumlahModaAttribute(): int
    {
        return count($this->daftar_id_moda);
    }

    public function getDaftarModaAttribute()
    {
        return Moda::query()
            ->whereIn(
                'id_moda',
                $this->daftar_id_moda
            )
            ->orderBy('nama_moda')
            ->get();
    }

    public function getNamaModaAttribute(): string
    {
        return $this->daftar_moda
            ->pluck('nama_moda')
            ->implode(', ');
    }

    /*
    |--------------------------------------------------------------------------
    | Permintaan revisi
    |--------------------------------------------------------------------------
    */

    public function getPermintaanTerbukaAttribute()
    {
        return $this->permintaanRevisi
            ->where(
                'status',
                PermintaanRevisi::MENUNGGU
            )
            ->values();
    }

    public function getJumlahRevisiTerbukaAttribute(): int
    {
        return $this->permintaan_terbuka->count();
    }

    public function revisiTerbukaUntukLaporan(int $idRute)
    {
        return $this->permintaanRevisi()
            ->where('id_rute_asal', $idRute)
            ->where(
                'status',
                PermintaanRevisi::MENUNGGU
            )
            ->with([
                'moda',
                'tujuan.kabKota',
                'ruteAsal',
            ])
            ->get();
    }

    /*
    |--------------------------------------------------------------------------
    | Status tampilan Data Wilayah
    |--------------------------------------------------------------------------
    */

    public function getStatusLabelAttribute(): string
    {
        if ($this->permintaan_terbuka->isNotEmpty()) {
            return StatusPengajuan::REVISI;
        }

        return StatusPengajuan::normalisasi(
            $this->pengajuan_terbaru?->status_pengajuan
        );
    }

    public function getStatusKelasAttribute(): string
    {
        return StatusPengajuan::kelas(
            $this->status_label
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Informasi potensi dan kebutuhan konektivitas
    |--------------------------------------------------------------------------
    */

    public function getPotensiDaftarAttribute(): array
    {
        $butir = array_map(
            fn ($x) => trim(
                preg_replace(
                    '/^\s*\d+\.\s*/',
                    '',
                    trim($x)
                )
            ),
            explode(
                ';',
                (string) $this->potensi_pemda
            )
        );

        return array_values(
            array_filter(
                $butir,
                fn ($x) => $x !== ''
            )
        );
    }

    public function getTujuanDaftarAttribute(): array
    {
        $butir = array_map(
            'trim',
            preg_split(
                '/[,;\n]+/',
                (string) $this->kebutuhan_konektivitas
            )
        );

        return array_values(
            array_filter(
                $butir,
                fn ($x) => $x !== ''
            )
        );
    }

    public function getKeteranganDaftarAttribute(): array
    {
        $butir = array_map(
            'trim',
            explode(
                ',',
                (string) $this->keterangan_pemda
            )
        );

        return array_values(
            array_filter(
                $butir,
                fn ($x) => $x !== ''
            )
        );
    }

    public function getPotensiRingkasAttribute(): string
    {
        return implode(
            ', ',
            $this->potensi_daftar
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Kepemilikan data
    |--------------------------------------------------------------------------
    */

    public function milikUser(User $user): bool
    {
        return $this->id_user !== null
            && (int) $this->id_user
                === (int) $user->id_user;
    }

    /*
    |--------------------------------------------------------------------------
    | Pemeriksaan persetujuan moda
    |--------------------------------------------------------------------------
    */

    private function laporanSudahDisetujui(
        RuteSubsidi $rute
    ): bool {
        if (
            StatusPengajuan::grup(
                $rute->status_pengajuan
            ) === 'disetujui'
        ) {
            return true;
        }

        $rute->loadMissing('ruteModa');

        return $rute->ruteModa
            ->contains(function ($rm) {
                return StatusPengajuan::grup(
                    $rm->status_pengajuan
                ) === 'disetujui';
            });
    }

    /*
    |--------------------------------------------------------------------------
    | Perlindungan riwayat CHR
    |--------------------------------------------------------------------------
    |
    | Semua CHR dilindungi tanpa membedakan status
    | maupun siklus review.
    |
    | Pemeriksaan dilakukan melalui laporan induk
    | dan relasi moda.
    |
    */

    public function laporanMemilikiRiwayatChr(
        RuteSubsidi $rute
    ): bool {
        $idRute = (int) $rute->id_rute_subsidi;

        return PengajuanSurat::query()
            ->where(function ($q) use ($idRute) {
                $q->where(
                    'id_rute_subsidi',
                    $idRute
                )->orWhereIn(
                    'id_rute_subsidi_moda',
                    RuteSubsidiModa::query()
                        ->where(
                            'id_rute_subsidi',
                            $idRute
                        )
                        ->select('id_rute_subsidi_moda')
                );
            })
            ->exists();
    }

    /*
    |--------------------------------------------------------------------------
    | Perlindungan riwayat SRT
    |--------------------------------------------------------------------------
    |
    | SRT aktif maupun nonaktif tidak boleh
    | kehilangan laporan induknya.
    |
    */

    public function laporanMemilikiRiwayatSrt(
        RuteSubsidi $rute
    ): bool {
        return $rute->rekomendasiInduk()->exists()
            || $rute->rekomendasi()->exists();
    }

    /*
    |--------------------------------------------------------------------------
    | Perlindungan riwayat revisi
    |--------------------------------------------------------------------------
    |
    | Melindungi laporan yang terhubung melalui:
    |
    | 1. Laporan asal revisi.
    | 2. Laporan hasil revisi.
    | 3. Tujuan laporan.
    | 4. Relasi moda laporan.
    | 5. CHR laporan.
    |
    | Seluruh status revisi diperiksa, termasuk
    | revisi yang sudah dipenuhi.
    |
    */

    public function laporanMemilikiRiwayatRevisi(
        RuteSubsidi $rute
    ): bool {
        $idRute = (int) $rute->id_rute_subsidi;

        return PermintaanRevisi::query()
            ->where(function ($q) use ($idRute) {
                $q->where(
                    'id_rute_asal',
                    $idRute
                )->orWhere(
                    'id_rute_baru',
                    $idRute
                )->orWhereIn(
                    'id_rute_subsidi_tujuan',
                    RuteSubsidiTujuan::query()
                        ->where(
                            'id_rute_subsidi',
                            $idRute
                        )
                        ->select(
                            'id_rute_subsidi_tujuan'
                        )
                )->orWhereIn(
                    'id_rute_subsidi_moda',
                    RuteSubsidiModa::query()
                        ->where(
                            'id_rute_subsidi',
                            $idRute
                        )
                        ->select(
                            'id_rute_subsidi_moda'
                        )
                )->orWhereIn(
                    'id_pengajuan_surat',
                    PengajuanSurat::query()
                        ->where(
                            'id_rute_subsidi',
                            $idRute
                        )
                        ->select(
                            'id_pengajuan_surat'
                        )
                );
            })
            ->exists();
    }

    /*
    |--------------------------------------------------------------------------
    | Hak perubahan dan pembatalan
    |--------------------------------------------------------------------------
    */

    public function bisaDiubahOleh(User $user): bool
    {
        if (!$this->milikUser($user)) {
            return false;
        }

        $this->loadMissing(
            'ruteSubsidi.ruteModa'
        );

        $adaYangDisetujui = $this->ruteSubsidi
            ->contains(
                fn ($rute) =>
                    $this->laporanSudahDisetujui($rute)
            );

        return !$adaYangDisetujui;
    }

    /*
    |--------------------------------------------------------------------------
    | Aturan utama penghapusan laporan
    |--------------------------------------------------------------------------
    |
    | Fungsi ini menjadi satu sumber pemeriksaan
    | untuk tombol hapus dan controller destroy.
    |
    */

    public function bisaDibatalkanOleh(
        User $user,
        RuteSubsidi $rute
    ): bool {
        /*
         * Penghapusan hanya untuk Pemda pemilik.
         */

        if (
            $user->isSuperAdmin()
            || $user->isIntram()
            || $user->isModa()
        ) {
            return false;
        }

        if (!$this->milikUser($user)) {
            return false;
        }

        /*
         * Laporan harus merupakan bagian dari
         * data Pemda yang bersangkutan.
         */

        if (
            !$this->exists
            || !$rute->exists
            || (int) $rute->id_rute_subsidi <= 0
            || (int) $rute->id_pemda
                !== (int) $this->id_pemda
        ) {
            return false;
        }

        /*
         * Status induk atau salah satu moda
         * tidak boleh sudah disetujui.
         */

        if ($this->laporanSudahDisetujui($rute)) {
            return false;
        }

        /*
         * Semua riwayat CHR harus dipertahankan.
         */

        if ($this->laporanMemilikiRiwayatChr($rute)) {
            return false;
        }

        /*
         * Semua riwayat SRT harus dipertahankan.
         */

        if ($this->laporanMemilikiRiwayatSrt($rute)) {
            return false;
        }

        /*
         * Semua hubungan riwayat revisi
         * harus dipertahankan.
         */

        if ($this->laporanMemilikiRiwayatRevisi($rute)) {
            return false;
        }

        return true;
    }

    /*
    |--------------------------------------------------------------------------
    | Hak akses dokumen
    |--------------------------------------------------------------------------
    */

    public function dokumenBisaDiunduhOleh(
        User $user
    ): bool {
        if ($this->milikUser($user)) {
            return true;
        }

        if (
            $user->isSuperAdmin()
            || $user->isIntram()
        ) {
            return true;
        }

        if (
            $user->isModa()
            && $user->id_moda !== null
        ) {
            return $this->ruteSubsidi()
                ->untukModa((int) $user->id_moda)
                ->exists();
        }

        return false;
    }

    public function dokumenLaporanBisaDiUnduhOleh(
        User $user,
        RuteSubsidi $rute
    ): bool {
        if (
            (int) $rute->id_pemda
                !== (int) $this->id_pemda
        ) {
            return false;
        }

        if ($this->milikUser($user)) {
            return true;
        }

        if (
            $user->isSuperAdmin()
            || $user->isIntram()
        ) {
            return true;
        }

        if (
            $user->isModa()
            && $user->id_moda !== null
        ) {
            return $rute->memilikiModa(
                (int) $user->id_moda
            );
        }

        return false;
    }

    /*
    |--------------------------------------------------------------------------
    | Scope berdasarkan hak akses
    |--------------------------------------------------------------------------
    */

    public function scopeTerlihatOleh(
        $query,
        User $user
    ) {
        if (
            $user->isSuperAdmin()
            || $user->isIntram()
        ) {
            return $query;
        }

        if ($user->isModa()) {
            if ($user->id_moda === null) {
                return $query->whereRaw('1 = 0');
            }

            return $query->whereHas(
                'ruteSubsidi',
                fn ($rute) => $rute->untukModa(
                    (int) $user->id_moda
                )
            );
        }

        return $query->where(
            'data_pemda.id_user',
            $user->id_user
        );
    }

    public function scopeTerbaru($query)
    {
        return $query
            ->orderByRaw(
                '(SELECT MAX(rute_subsidi.created_at)
                  FROM rute_subsidi
                  WHERE rute_subsidi.id_pemda
                      = data_pemda.id_pemda) DESC'
            )
            ->orderByDesc('id_pemda');
    }

    /*
    |--------------------------------------------------------------------------
    | Hak pengajuan Pemda
    |--------------------------------------------------------------------------
    */

    public function bisaDiajukanOleh(User $user): bool
    {
        if ($this->id_user !== null) {
            return $this->milikUser($user);
        }

        return !$this->ruteSubsidi()->exists();
    }
}
