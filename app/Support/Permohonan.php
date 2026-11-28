<?php

namespace App\Support;

use App\Models\RuteSubsidi;
use App\Models\RuteSubsidiModa;
use App\Models\User;
use Illuminate\Support\Facades\Storage;

class Permohonan
{
    /*
    |--------------------------------------------------------------------------
    | CAKUPAN LAPORAN USER MODA
    |--------------------------------------------------------------------------
    |
    | Sistem multimoda menggunakan tabel rute_subsidi_moda.
    |
    | Satu laporan induk dapat dimiliki oleh beberapa moda,
    | tetapi setiap moda memiliki status verifikasinya sendiri.
    |
    */

    public static function untukModa(User $user)
    {
        $query = RuteSubsidi::query();

        if ($user->id_moda === null) {
            return $query->whereRaw('1 = 0');
        }

        return $query->whereHas(
            'ruteModa',
            fn ($q) => $q->where(
                'id_moda',
                (int) $user->id_moda
            )
        );
    }

    /*
    |--------------------------------------------------------------------------
    | QUERY RELASI MODA
    |--------------------------------------------------------------------------
    */

    public static function relasiModa(User $user)
    {
        $query = RuteSubsidiModa::query();

        if ($user->id_moda === null) {
            return $query->whereRaw('1 = 0');
        }

        return $query->where(
            'id_moda',
            (int) $user->id_moda
        );
    }

    /*
    |--------------------------------------------------------------------------
    | RELASI MODA PADA SATU LAPORAN
    |--------------------------------------------------------------------------
    */

    public static function modaLaporan(
        User $user,
        RuteSubsidi $rute
    ): ?RuteSubsidiModa {
        if ($user->id_moda === null) {
            return null;
        }

        return $rute->ruteModa()
            ->where(
                'id_moda',
                (int) $user->id_moda
            )
            ->first();
    }

    /*
    |--------------------------------------------------------------------------
    | PEMERIKSAAN KEPEMILIKAN LAPORAN
    |--------------------------------------------------------------------------
    */

    public static function memilikiLaporan(
        User $user,
        RuteSubsidi $rute
    ): bool {
        if ($user->id_moda === null) {
            return false;
        }

        return $rute->ruteModa()
            ->where(
                'id_moda',
                (int) $user->id_moda
            )
            ->exists();
    }

    /*
    |--------------------------------------------------------------------------
    | FILTER STATUS PER MODA
    |--------------------------------------------------------------------------
    |
    | Status tidak lagi diambil dari laporan induk.
    | Filter menggunakan status pada relasi moda pengguna.
    |
    */

    public static function filterStatus(
        $query,
        User $user,
        array $status
    ) {
        if ($user->id_moda === null) {
            return $query->whereRaw('1 = 0');
        }

        return $query->whereHas(
            'ruteModa',
            function ($q) use ($user, $status) {
                $q->where(
                    'id_moda',
                    (int) $user->id_moda
                )->whereIn(
                    'status_pengajuan',
                    $status
                );
            }
        );
    }

    /*
    |--------------------------------------------------------------------------
    | STATUS LAPORAN SESUAI MODA
    |--------------------------------------------------------------------------
    */

    public static function statusModa(
        User $user,
        RuteSubsidi $rute
    ): string {
        $relasi = self::modaLaporan($user, $rute);

        return StatusPengajuan::normalisasi(
            $relasi?->status_pengajuan
        );
    }

    /*
    |--------------------------------------------------------------------------
    | GRUP STATUS MODA
    |--------------------------------------------------------------------------
    */

    public static function grupStatusModa(
        User $user,
        RuteSubsidi $rute
    ): string {
        return StatusPengajuan::grup(
            self::statusModa($user, $rute)
        );
    }

    /*
    |--------------------------------------------------------------------------
    | LABEL STATUS MODA
    |--------------------------------------------------------------------------
    */

    public static function labelStatusModa(
        User $user,
        RuteSubsidi $rute
    ): string {
        $status = self::statusModa($user, $rute);

        $grup = StatusPengajuan::grup($status);

        return StatusPengajuan::LABEL_GRUP[$grup]
            ?? $status;
    }

    /*
    |--------------------------------------------------------------------------
    | DAFTAR TUJUAN SESUAI MODA
    |--------------------------------------------------------------------------
    |
    | User Moda hanya memperoleh tujuan yang memiliki
    | relasi dengan moda miliknya.
    |
    */

    public static function tujuanModa(
        User $user,
        RuteSubsidi $rute
    ) {
        $relasi = self::modaLaporan($user, $rute);

        if (!$relasi) {
            return collect();
        }

        return $rute->detailTujuan()
            ->whereHas(
                'tujuanModa',
                fn ($q) => $q->where(
                    'id_rute_subsidi_moda',
                    $relasi->id_rute_subsidi_moda
                )
            )
            ->with([
                'kabKota',
                'tujuanModa.ruteModa.moda',
            ])
            ->get();
    }

    /*
    |--------------------------------------------------------------------------
    | RINGKASAN SIDEBAR USER MODA
    |--------------------------------------------------------------------------
    */

    public static function ringkasanSidebar(
        User $user
    ): array {
        $menunggu = self::relasiModa($user)
            ->whereIn(
                'status_pengajuan',
                StatusPengajuan::GRUP['menunggu']
            );

        $target = (int) config(
            'datin.target_tinjau_hari',
            3
        );

        return [
            'menunggu' => (clone $menunggu)->count(),

            'lewat' => (clone $menunggu)
                ->where(
                    'updated_at',
                    '<',
                    now()->subDays($target)
                )
                ->count(),

            'target' => $target,
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | STATISTIK PERMOHONAN USER MODA
    |--------------------------------------------------------------------------
    */

    public static function statistikModa(
        User $user
    ): array {
        $query = self::relasiModa($user);

        $hasil = [
            'total' => (clone $query)->count(),
        ];

        foreach (
            StatusPengajuan::GRUP as $grup => $status
        ) {
            $hasil[$grup] = (clone $query)
                ->whereIn(
                    'status_pengajuan',
                    $status
                )
                ->count();
        }

        return $hasil;
    }

    /*
    |--------------------------------------------------------------------------
    | DETAIL LAPORAN INDUK
    |--------------------------------------------------------------------------
    |
    | Fungsi ini dipertahankan untuk kompatibilitas
    | modul CHR dan halaman terkait yang belum dimigrasikan.
    |
    | Fungsi ini bukan pembatas hak akses User Moda.
    | Controller tetap wajib memvalidasi akses pengguna.
    |
    */

    public static function detail(
        RuteSubsidi $rute
    ): array {
        $rute->load([
            'pemda.user.role',
            'kabKotaAsal.provinsi',
            'kabKotaAsal.wilayah',
            'moda',
            'tujuan',
            'detailKomoditasTujuan',
            'dokumen',
            'verifikasi.verifikator',
            'rekomendasi',
            'pengajuanSurat',

            // Relasi multimoda.
            'ruteModa.moda',
            'detailTujuan.kabKota',
            'detailTujuan.tujuanModa.ruteModa.moda',
        ]);

        $disk = Storage::disk('local');

        $riwayat = $rute->verifikasi
            ->sortBy('id_verifikasi_pengajuan')
            ->values();

        return [
            'rute' => $rute,

            'pemda' => $rute->pemda,

            'pengaju' => $rute->pemda?->user,

            'berkas' => $rute->dokumen->map(
                fn ($d) => [
                    'model' => $d,

                    'jenis' => strtoupper(
                        pathinfo(
                            $d->nama_file,
                            PATHINFO_EXTENSION
                        )
                    ),

                    'ukuran' => $disk->exists(
                        $d->path_file
                    )
                        ? SuratOptions::formatUkuran(
                            (int) $disk->size(
                                $d->path_file
                            )
                        )
                        : null,
                ]
            ),

            'rekomendasi' => $rute->rekomendasi_terbaru,

            'riwayat' => $riwayat,

            'terakhir' => $riwayat->last(),
        ];
    }
}
