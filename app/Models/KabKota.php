<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KabKota extends Model
{
    protected $table = 'kab_kota';

    protected $primaryKey = 'id_kab_kota';

    public $timestamps = false;

    protected $fillable = [
        'id_wilayah',
        'id_provinsi',
        'nama_kab_kota',
        'jenis',
        'kode_kab_kota',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relasi dasar
    |--------------------------------------------------------------------------
    */

    public function wilayah(): BelongsTo
    {
        return $this->belongsTo(
            Wilayah::class,
            'id_wilayah',
            'id_wilayah'
        );
    }

    public function provinsi(): BelongsTo
    {
        return $this->belongsTo(
            Provinsi::class,
            'id_provinsi',
            'id_provinsi'
        );
    }

    public function dataPemda(): HasMany
    {
        return $this->hasMany(
            DataPemda::class,
            'id_kab_kota',
            'id_kab_kota'
        );
    }

    public function ruteAsal(): HasMany
    {
        return $this->hasMany(
            RuteSubsidi::class,
            'id_kab_kota_asal',
            'id_kab_kota'
        );
    }

    /*
     * Relasi tujuan lama tetap dipertahankan.
     */

    public function ruteTujuan(): HasMany
    {
        return $this->hasMany(
            RuteSubsidi::class,
            'id_kab_kota_tujuan',
            'id_kab_kota'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Relasi tujuan multimoda
    |--------------------------------------------------------------------------
    */

    public function detailRuteTujuan(): HasMany
    {
        return $this->hasMany(
            RuteSubsidiTujuan::class,
            'id_kab_kota_tujuan',
            'id_kab_kota'
        );
    }

    public function detailKomoditasTujuan(): HasMany
    {
        return $this->hasMany(
            RuteSubsidiTujuanKomoditas::class,
            'id_kab_kota_tujuan',
            'id_kab_kota'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Kepemilikan wilayah
    |--------------------------------------------------------------------------
    |
    | Pemda boleh mengajukan daerah miliknya berkali-kali.
    |
    | Pengajuan baru tetap membuat laporan baru.
    | Penambahan moda melalui revisi INTRAM nantinya
    | menggunakan laporan yang sudah ada.
    |
    */

    public function alasanTidakTersedia(User $user): ?string
    {
        $this->loadMissing(
            'dataPemda.ruteSubsidi',
            'dataPemda.permintaanRevisi'
        );

        foreach ($this->dataPemda as $pemda) {
            if ($pemda->ruteSubsidi->isEmpty()) {
                continue;
            }

            if (
                $pemda->id_user === null
                || (int) $pemda->id_user
                    !== (int) $user->id_user
            ) {
                return 'dikelola akun lain';
            }
        }

        foreach ($this->dataPemda as $pemda) {
            if (
                $pemda->id_user !== null
                && (int) $pemda->id_user
                    !== (int) $user->id_user
            ) {
                return 'dikelola akun lain';
            }
        }

        return null;
    }

    /*
    |--------------------------------------------------------------------------
    | Daftar moda yang sudah diajukan
    |--------------------------------------------------------------------------
    |
    | Informasi ini hanya untuk riwayat dan tampilan.
    | Bukan pembatas pengajuan baru.
    |
    */

    public function modaDiajukan(User $user): array
    {
        $this->loadMissing(
            'dataPemda.ruteSubsidi.ruteModa'
        );

        return $this->dataPemda
            ->filter(function ($pemda) use ($user) {
                return $pemda->id_user !== null
                    && (int) $pemda->id_user
                        === (int) $user->id_user;
            })
            ->flatMap(function ($pemda) {
                return $pemda->ruteSubsidi
                    ->flatMap(function ($rute) {
                        if ($rute->ruteModa->isNotEmpty()) {
                            return $rute->ruteModa
                                ->pluck('id_moda');
                        }

                        /*
                         * Fallback untuk data lama
                         * yang belum memiliki relasi moda.
                         */

                        if (
                            !$rute->is_multimoda
                            && $rute->id_moda !== null
                        ) {
                            return [$rute->id_moda];
                        }

                        return [];
                    });
            })
            ->filter(fn ($id) => $id !== null)
            ->map(fn ($id) => (int) $id)
            ->unique()
            ->values()
            ->all();
    }

    /*
    |--------------------------------------------------------------------------
    | Permintaan revisi terbuka
    |--------------------------------------------------------------------------
    */

    public function modaRevisiTerbuka(User $user): array
    {
        $this->loadMissing(
            'dataPemda.permintaanRevisi'
        );

        return $this->dataPemda
            ->filter(function ($pemda) use ($user) {
                return $pemda->id_user !== null
                    && (int) $pemda->id_user
                        === (int) $user->id_user;
            })
            ->flatMap(function ($pemda) {
                return $pemda->permintaan_terbuka
                    ->pluck('id_moda');
            })
            ->filter(fn ($id) => $id !== null)
            ->map(fn ($id) => (int) $id)
            ->unique()
            ->values()
            ->all();
    }

    /*
     * Daftar lengkap permintaan revisi,
     * termasuk laporan dan tujuan yang diminta INTRAM.
     */

    public function daftarRevisiTerbuka(User $user)
    {
        $this->loadMissing(
            'dataPemda.permintaanRevisi.moda',
            'dataPemda.permintaanRevisi.ruteAsal',
            'dataPemda.permintaanRevisi.tujuan.kabKota'
        );

        return $this->dataPemda
            ->filter(function ($pemda) use ($user) {
                return $pemda->id_user !== null
                    && (int) $pemda->id_user
                        === (int) $user->id_user;
            })
            ->flatMap(function ($pemda) {
                return $pemda->permintaan_terbuka;
            })
            ->sortByDesc('id_permintaan_revisi')
            ->values();
    }

    /*
    |--------------------------------------------------------------------------
    | Informasi wilayah
    |--------------------------------------------------------------------------
    */

    public function getNamaLengkapAttribute(): string
    {
        $nama = (string) $this->nama_kab_kota;

        if (
            preg_match(
                '/^(kota|kab\.?|kabupaten)\s/i',
                $nama
            )
        ) {
            return $nama;
        }

        return ($this->jenis ?: 'Kabupaten')
            . ' '
            . $nama;
    }
}
