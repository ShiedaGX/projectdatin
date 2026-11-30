<?php

namespace App\Services;

use App\Models\KabKota;
use App\Models\PengajuanSurat;
use App\Models\PengajuanSuratSnapshot;
use App\Models\RuteSubsidi;
use App\Models\RuteSubsidiModa;
use App\Models\User;
use App\Support\ApprovalMultimoda;
use App\Support\CanonicalJson;
use App\Support\SuratOptions;
use LogicException;
use Throwable;

final class PengajuanSuratSnapshotService
{
    /*
    |--------------------------------------------------------------------------
    | VERSI SNAPSHOT
    |--------------------------------------------------------------------------
    */

    public const VERSION = 1;

    /*
    |--------------------------------------------------------------------------
    | PEMBUATAN SNAPSHOT
    |--------------------------------------------------------------------------
    |
    | Dipanggil setelah CHR berstatus Terkirim.
    |
    | Wajib berada dalam transaksi database pengiriman CHR.
    |
    | Controller bertanggung jawab mengunci:
    |
    | 1. Laporan induk.
    | 2. Relasi moda.
    | 3. Pengajuan CHR.
    |
    */

    public function simpan(
        PengajuanSurat $chr,
        User $pengirim
    ): PengajuanSuratSnapshot {
        $connection = $chr->getConnection();

        if ($connection->transactionLevel() < 1) {
            throw new LogicException(
                'Snapshot CHR wajib dibuat '
                . 'di dalam transaksi database.'
            );
        }

        if (!$chr->exists || $chr->isDirty()) {
            throw new LogicException(
                'CHR harus disimpan terlebih dahulu.'
            );
        }

        $chr = PengajuanSurat::query()
            ->whereKey($chr->getKey())
            ->firstOrFail();

        if (
            $chr->status !== SuratOptions::TERKIRIM
            || $chr->dikirim_at === null
        ) {
            throw new LogicException(
                'Snapshot hanya dapat dibuat '
                . 'untuk CHR yang sedang dikirim.'
            );
        }

        if (
            !$pengirim->isModa()
            || !$pengirim->bisa('chr.unggah')
            || $pengirim->id_moda === null
            || (int) $pengirim->id_moda
                !== (int) $chr->id_moda
        ) {
            throw new LogicException(
                'Pengirim CHR tidak memiliki '
                . 'hak akses terhadap moda terkait.'
            );
        }

        if ($chr->snapshot()->exists()) {
            throw new LogicException(
                'Snapshot untuk CHR ini sudah tersedia.'
            );
        }

        $waktu = now()->startOfSecond();

        $payload = $this->susunPayload(
            $chr,
            $pengirim,
            $waktu->toIso8601String()
        );

        $hash = CanonicalJson::hash($payload);

        $snapshot = PengajuanSuratSnapshot::create([
            'id_pengajuan_surat' =>
                $chr->id_pengajuan_surat,

            'versi_snapshot' =>
                self::VERSION,

            'siklus_review' =>
                $chr->siklus_review,

            'data_snapshot' =>
                $payload,

            'hash_snapshot' =>
                $hash,

            'diambil_at' =>
                $waktu,
        ]);

        /*
         * Baca kembali snapshot dari database.
         */

        $snapshot->refresh();

        if (!$this->verifikasi($snapshot)) {
            throw new LogicException(
                'Snapshot gagal melewati '
                . 'pemeriksaan integritas.'
            );
        }

        return $snapshot;
    }

    /*
    |--------------------------------------------------------------------------
    | PENYUSUNAN PAYLOAD
    |--------------------------------------------------------------------------
    |
    | Method ini hanya membaca data.
    | Tidak melakukan insert, update, atau delete.
    |
    | Payload dari CHR lama tidak boleh disimpan
    | sebagai snapshot historis pengiriman.
    |
    */

    public function susunPayload(
        PengajuanSurat $chr,
        User $pengirim,
        string $diambilAt
    ): array {
        if (!$chr->exists) {
            throw new LogicException(
                'Pengajuan CHR tidak ditemukan.'
            );
        }

        if (
            $chr->id_rute_subsidi === null
            || $chr->id_rute_subsidi_moda === null
            || $chr->id_moda === null
        ) {
            throw new LogicException(
                'Relasi laporan dan moda CHR '
                . 'tidak lengkap.'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | DATA LAPORAN INDUK
        |--------------------------------------------------------------------------
        */

        $rute = RuteSubsidi::query()
            ->with([
                'pemda',
                'kabKotaAsal.provinsi',
                'kabKotaAsal.wilayah',
            ])
            ->findOrFail(
                $chr->id_rute_subsidi
            );

        /*
        |--------------------------------------------------------------------------
        | DATA RELASI MODA
        |--------------------------------------------------------------------------
        */

        $relasiModa = RuteSubsidiModa::query()
            ->with([
                'moda',
                'tujuanModa.tujuan.kabKota.provinsi',
                'tujuanModa.tujuan.kabKota.wilayah',
            ])
            ->findOrFail(
                $chr->id_rute_subsidi_moda
            );

        if (
            !ApprovalMultimoda::siklusAktif(
                $chr,
                $relasiModa
            )
        ) {
            throw new LogicException(
                'Relasi moda atau siklus review '
                . 'CHR tidak valid.'
            );
        }

        if (!$relasiModa->milikModa($pengirim)) {
            throw new LogicException(
                'Pengirim tidak sesuai dengan '
                . 'moda yang tercakup dalam CHR.'
            );
        }

        if (
            $rute->pemda === null
            || $rute->kabKotaAsal === null
            || $relasiModa->moda === null
        ) {
            throw new LogicException(
                'Identitas Pemda, wilayah asal, '
                . 'atau moda tidak lengkap.'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | DATA TUJUAN SESUAI MODA
        |--------------------------------------------------------------------------
        */

        $tujuan = $this->susunTujuan(
            $rute,
            $relasiModa
        );

        /*
        |--------------------------------------------------------------------------
        | DOKUMEN LAPORAN PEMDA
        |--------------------------------------------------------------------------
        */

        $dokumenPemda = $rute->dokumen()
            ->orderBy('id_dokumen_pengajuan')
            ->get()
            ->map(function ($dokumen) {
                return [
                    'id_dokumen_pengajuan' =>
                        (int) $dokumen
                            ->id_dokumen_pengajuan,

                    'id_user' =>
                        $this->id($dokumen->id_user),

                    'jenis_dokumen' =>
                        $dokumen->jenis_dokumen,

                    'nama_file' =>
                        $dokumen->nama_file,

                    'nomor_surat' =>
                        $dokumen->nomor_surat,

                    'path_file' =>
                        $dokumen->path_file,

                    'versi_dokumen' =>
                        $dokumen->versi_dokumen === null
                            ? null
                            : (string) $dokumen
                                ->versi_dokumen,

                    'tanggal_upload' =>
                        $this->tanggal(
                            $dokumen->tanggal_upload
                        ),
                ];
            })
            ->values()
            ->all();

        /*
        |--------------------------------------------------------------------------
        | DOKUMEN CHR
        |--------------------------------------------------------------------------
        */

        $dokumenChr = $chr->dokumen()
            ->orderBy('id_dokumen_surat')
            ->get()
            ->map(function ($dokumen) {
                return [
                    'id_dokumen_surat' =>
                        (int) $dokumen->id_dokumen_surat,

                    'jenis' =>
                        $dokumen->jenis,

                    'nama_jenis' =>
                        $dokumen->nama_jenis,

                    'nama_file' =>
                        $dokumen->nama_file,

                    'nomor_surat' =>
                        $dokumen->nomor_surat,

                    'path_file' =>
                        $dokumen->path_file,

                    'ukuran' =>
                        $dokumen->ukuran === null
                            ? null
                            : (int) $dokumen->ukuran,

                    'created_at' =>
                        $this->tanggal(
                            $dokumen->created_at
                        ),

                    'updated_at' =>
                        $this->tanggal(
                            $dokumen->updated_at
                        ),
                ];
            })
            ->values()
            ->all();

        /*
        |--------------------------------------------------------------------------
        | PAYLOAD SNAPSHOT FINAL
        |--------------------------------------------------------------------------
        */

        return [
            'meta' => [
                'jenis' => 'snapshot_chr',

                'versi_snapshot' =>
                    self::VERSION,

                'versi_canonical_json' =>
                    CanonicalJson::VERSION,

                'diambil_at' =>
                    $diambilAt,
            ],

            'chr' => [
                'id_pengajuan_surat' =>
                    (int) $chr->id_pengajuan_surat,

                'nomor' =>
                    $chr->nomor,

                'id_user_pembuat' =>
                    $this->id($chr->id_user),

                'id_rute_subsidi' =>
                    (int) $chr->id_rute_subsidi,

                'id_rute_subsidi_moda' =>
                    (int) $chr->id_rute_subsidi_moda,

                'id_moda' =>
                    (int) $chr->id_moda,

                'siklus_review' =>
                    (int) $chr->siklus_review,

                'tujuan' =>
                    $chr->tujuan,

                'status' =>
                    $chr->status,

                'catatan_pengiriman' =>
                    $chr->catatan_pengiriman,

                'dikirim_at' =>
                    $this->tanggal(
                        $chr->dikirim_at
                    ),
            ],

            'laporan' => [
                'id_rute_subsidi' =>
                    (int) $rute->id_rute_subsidi,

                'nomor_laporan' =>
                    $rute->nomor_laporan,

                'id_pemda' =>
                    (int) $rute->id_pemda,

                'is_multimoda' =>
                    (bool) $rute->is_multimoda,

                'tanggal_pengajuan' =>
                    $rute->tanggal_pengajuan
                        ?->format('Y-m-d'),

                'waktu_pengajuan' =>
                    $this->tanggal(
                        $rute->waktu_pengajuan
                    ),

                'status_induk' =>
                    $rute->status_pengajuan,

                'klasifikasi_pemda' =>
                    $rute->klasifikasi_pemda,

                'keterangan_pemda' =>
                    $rute->keterangan_pemda,

                'potensi_pemda' =>
                    $rute->potensi_pemda,

                /*
                 * Tidak menggunakan seluruh kebutuhan
                 * konektivitas laporan induk.
                 *
                 * Hanya tujuan yang tercakup dalam moda.
                 */

                'kebutuhan_konektivitas' =>
                    collect($tujuan)
                        ->pluck('wilayah.nama_lengkap')
                        ->implode(', '),

                'jumlah_tujuan' =>
                    count($tujuan),
            ],

            'pemda' => [
                'id_pemda' =>
                    (int) $rute->pemda->id_pemda,

                'id_user' =>
                    $this->id(
                        $rute->pemda->id_user
                    ),

                'id_kab_kota' =>
                    $this->id(
                        $rute->pemda->id_kab_kota
                    ),

                'nama_pemda' =>
                    trim((string) $rute->pemda->nama_pemda) !== ''
                        ? trim((string) $rute->pemda->nama_pemda)
                        : $rute->pemda->kabKota?->nama_lengkap,
            ],

            'wilayah_asal' =>
                $this->susunWilayah(
                    $rute->kabKotaAsal
                ),

            'moda' => [
                'id_rute_subsidi_moda' =>
                    (int) $relasiModa
                        ->id_rute_subsidi_moda,

                'id_moda' =>
                    (int) $relasiModa->id_moda,

                'nama_moda' =>
                    $relasiModa->moda->nama_moda,

                'status_pengajuan' =>
                    $relasiModa->status_pengajuan,

                'siklus_review' =>
                    (int) $relasiModa->siklus_review,
            ],

            'tujuan' =>
                $tujuan,

            'dokumen_pemda' =>
                $dokumenPemda,

            'dokumen_chr' =>
                $dokumenChr,

            'pengirim' => [
                'id_user' =>
                    (int) $pengirim->id_user,

                'username' =>
                    $pengirim->username,

                'full_name' =>
                    $pengirim->full_name,

                'instansi' =>
                    trim((string) $rute->pemda->nama_pemda) !== ''
                        ? trim((string) $rute->pemda->nama_pemda)
                        : (
                            $rute->pemda->kabKota?->nama_lengkap
                            ?? '-'
                        ),

                'id_moda' =>
                    $this->id(
                        $pengirim->id_moda
                    ),
            ],
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | PENYUSUNAN TUJUAN DAN KOMODITAS
    |--------------------------------------------------------------------------
    */

    private function susunTujuan(
        RuteSubsidi $rute,
        RuteSubsidiModa $relasiModa
    ): array {
        $hasil = [];

        $daftarRelasi = $relasiModa->tujuanModa
            ->sortBy('id_rute_subsidi_tujuan')
            ->values();

        $komoditas = $rute
            ->detailKomoditasTujuan()
            ->orderBy('id_komoditas_tujuan')
            ->get()
            ->groupBy('id_kab_kota_tujuan');

        foreach ($daftarRelasi as $item) {
            $tujuan = $item->tujuan;

            if (
                $tujuan === null
                || $tujuan->kabKota === null
                || (int) $item->id_rute_subsidi
                    !== (int) $rute->id_rute_subsidi
                || (int) $tujuan->id_rute_subsidi
                    !== (int) $rute->id_rute_subsidi
                || (int) $item->id_rute_subsidi_moda
                    !== (int) $relasiModa
                        ->id_rute_subsidi_moda
            ) {
                throw new LogicException(
                    'Relasi tujuan CHR tidak konsisten.'
                );
            }

            $idTujuan = (int) $tujuan
                ->id_rute_subsidi_tujuan;

            if (isset($hasil[$idTujuan])) {
                throw new LogicException(
                    'Terdapat duplikasi relasi tujuan '
                    . 'pada moda CHR.'
                );
            }

            $rincian = $komoditas
                ->get(
                    $tujuan->id_kab_kota_tujuan,
                    collect()
                )
                ->map(function ($komoditi) {
                    return [
                        'id_komoditas_tujuan' =>
                            (int) $komoditi
                                ->id_komoditas_tujuan,

                        'nama_komoditas' =>
                            $komoditi->nama_komoditas,

                        'jumlah' =>
                            $komoditi->jumlah === null
                                ? null
                                : (string) $komoditi
                                    ->jumlah,

                        'satuan_data' =>
                            $komoditi->satuan_data,

                        'berat' =>
                            $komoditi->berat === null
                                ? null
                                : (string) $komoditi
                                    ->berat,
                    ];
                })
                ->values()
                ->all();

            $hasil[$idTujuan] = [
                'id_rute_subsidi_tujuan_moda' =>
                    (int) $item
                        ->id_rute_subsidi_tujuan_moda,

                'id_rute_subsidi_tujuan' =>
                    $idTujuan,

                'id_kab_kota_tujuan' =>
                    (int) $tujuan
                        ->id_kab_kota_tujuan,

                'wilayah' =>
                    $this->susunWilayah(
                        $tujuan->kabKota
                    ),

                'komoditas_lama' =>
                    $tujuan->komoditas,

                'berat_lama' =>
                    $tujuan->berat === null
                        ? null
                        : (string) $tujuan->berat,

                'komoditas' =>
                    $rincian,

                'jumlah_komoditas' =>
                    count($rincian),
            ];
        }

        ksort($hasil, SORT_NUMERIC);

        return array_values($hasil);
    }

    /*
    |--------------------------------------------------------------------------
    | PENYUSUNAN IDENTITAS WILAYAH
    |--------------------------------------------------------------------------
    */

    private function susunWilayah(
        KabKota $wilayah
    ): array {
        return [
            'id_kab_kota' =>
                (int) $wilayah->id_kab_kota,

            'nama_kab_kota' =>
                $wilayah->nama_kab_kota,

            'nama_lengkap' =>
                $wilayah->nama_lengkap,

            'jenis' =>
                $wilayah->jenis,

            'kode_kab_kota' =>
                $wilayah->kode_kab_kota,

            'id_provinsi' =>
                $this->id(
                    $wilayah->id_provinsi
                ),

            'nama_provinsi' =>
                $wilayah->provinsi?->nama_provinsi,

            'id_wilayah' =>
                $this->id(
                    $wilayah->id_wilayah
                ),

            'nama_wilayah' =>
                $wilayah->wilayah?->nama_wilayah,
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | VERIFIKASI INTEGRITAS SNAPSHOT
    |--------------------------------------------------------------------------
    |
    | Memeriksa:
    |
    | 1. Versi snapshot.
    | 2. Versi canonical JSON.
    | 3. Identitas CHR.
    | 4. Siklus review.
    | 5. Waktu pengambilan.
    | 6. Hash SHA-256.
    |
    | Tidak membandingkan isi snapshot dengan
    | data laporan terkini karena laporan dapat
    | mengalami revisi setelah snapshot dibuat.
    |
    */

    public function verifikasi(
        PengajuanSuratSnapshot $snapshot
    ): bool {
        try {
            $data = $snapshot->data_snapshot;

            if (!is_array($data)) {
                return false;
            }

            if (
                (int) $snapshot->versi_snapshot
                    !== self::VERSION
            ) {
                return false;
            }

            if (
                ($data['meta']['jenis'] ?? null)
                    !== 'snapshot_chr'
            ) {
                return false;
            }

            if (
                ($data['meta']['versi_snapshot'] ?? null)
                    !== self::VERSION
            ) {
                return false;
            }

            if (
                ($data['meta']['versi_canonical_json'] ?? null)
                    !== CanonicalJson::VERSION
            ) {
                return false;
            }

            if (
                ($data['chr']['id_pengajuan_surat'] ?? null)
                    !== (int) $snapshot->id_pengajuan_surat
            ) {
                return false;
            }

            if (
                ($data['chr']['siklus_review'] ?? null)
                    !== (int) $snapshot->siklus_review
                || (int) $snapshot->siklus_review < 1
            ) {
                return false;
            }

            if (
                ($data['moda']['siklus_review'] ?? null)
                    !== (int) $snapshot->siklus_review
            ) {
                return false;
            }

            if (
                ($data['meta']['diambil_at'] ?? null)
                    !== $snapshot->diambil_at
                        ?->toIso8601String()
            ) {
                return false;
            }

            if (
                ($data['chr']['status'] ?? null)
                    !== SuratOptions::TERKIRIM
            ) {
                return false;
            }

            return CanonicalJson::verify(
                $data,
                (string) $snapshot->hash_snapshot
            );

        } catch (Throwable $e) {
            return false;
        }
    }

    /*
    |--------------------------------------------------------------------------
    | NORMALISASI NILAI
    |--------------------------------------------------------------------------
    */

    private function id(mixed $nilai): ?int
    {
        return $nilai === null
            ? null
            : (int) $nilai;
    }

    private function tanggal(mixed $nilai): ?string
    {
        if ($nilai === null) {
            return null;
        }

        if ($nilai instanceof \DateTimeInterface) {
            return $nilai->format(DATE_ATOM);
        }

        return (string) $nilai;
    }
}
