<?php

namespace App\Http\Controllers;

use App\Support\KonektivitasRegional;
use Illuminate\View\View;

class PetaController extends Controller
{
    public function index(): View
    {
        $pengguna = auth()->user();

        $titik = [];

        $rutePeta = [];

        /*
        |--------------------------------------------------------------------------
        | HUBUNGAN KONEKTIVITAS MULTIMODA
        |--------------------------------------------------------------------------
        |
        | Menggunakan sumber data yang sama dengan dashboard.
        |
        | Pemda hanya melihat laporan miliknya.
        | Moda hanya melihat tujuan yang terkait dengan modanya.
        | INTRAM dan Super Admin melihat seluruh laporan final.
        |
        */

        $monitoringAktif =
            $pengguna->isIntram() || $pengguna->isModa();

        foreach (
            ($monitoringAktif
                ? KonektivitasRegional::hubunganMonitoring($pengguna)
                : KonektivitasRegional::hubungan($pengguna))
            as $item
        ) {
            $asal = $item['asal'];

            $tujuan = $item['tujuan'];

            $titik[$asal->id_kab_kota] =
                $this->titik($asal);

            $titik[$tujuan->id_kab_kota] =
                $this->titik($tujuan);

            /*
             * Struktur komoditas lama tetap dipertahankan
             * untuk kompatibilitas JavaScript peta.
             */

            $komoditas = array_map(
                static function (array $detail): array {
                    return [
                        'id_entri' =>
                            $detail['id_entri'],

                        'nama' =>
                            $detail['nama'],

                        'jumlah' =>
                            $detail['jumlah'],

                        'satuan' =>
                            $detail['satuan'],

                        'sektor' =>
                            $detail['sektor'],
                    ];
                },
                $item['komoditas']
            );

            $rutePeta[] = [
                /*
                 * ID laporan tetap dipertahankan
                 * untuk kompatibilitas tampilan lama.
                 */

                'id' =>
                    $item['id_rute_subsidi'],

                /*
                 * ID unik setiap hubungan multimoda.
                 */

                'id_hubungan' =>
                    $item['id_hubungan'],

                'id_detail_tujuan' =>
                    $item['id_detail_tujuan'],

                'id_rute_subsidi_moda' =>
                    $item['id_rute_subsidi_moda'],

                'status_monitoring' =>
                    $item['status_monitoring'] ?? null,

                'status_pengajuan' =>
                    $item['status_pengajuan'],

                'status_moda' =>
                    $item['status_moda'],

                'siklus_review' =>
                    $item['siklus_review'],

                'laporan' =>
                    $item['nomor_laporan'],

                'tanggal_pengajuan' =>
                    $item['tanggal_pengajuan'] ?? null,

                'moda' =>
                    $item['nama_moda'],

                'id_moda' =>
                    $item['id_moda'],

                'asal' =>
                    (int) $asal->id_kab_kota,

                'tujuan' =>
                    (int) $tujuan->id_kab_kota,

                'klasifikasi' =>
                    $item['klasifikasi'],

                'jarak' =>
                    $item['jarak'],

                'kelasJarak' =>
                    $item['kelas_jarak'],

                'komoditas' =>
                    $komoditas,

                'sektor' =>
                    array_values(
                        array_unique(
                            array_filter(
                                array_column(
                                    $komoditas,
                                    'sektor'
                                )
                            )
                        )
                    ),
            ];
        }

        $dataGeospasial = app(PetaGeospasialController::class)->dataPeta();

        return view('peta.index', [
            'pengajuanSpasial' => $dataGeospasial['pengajuanPeta'],
            'fasilitasDatabase' => $dataGeospasial['fasilitasDatabase'],
            'statistikFasilitas' => $dataGeospasial['statistikFasilitas'],

            'titikPeta' =>
                array_values($titik),

            'rutePeta' =>
                $rutePeta,

            'monitoringIntram' =>
                $pengguna->isIntram() || $pengguna->isModa(),

            'modaTerkunci' =>
                $pengguna->isModa(),
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | FORMAT MARKER KABUPATEN/KOTA
    |--------------------------------------------------------------------------
    */

    private function titik($kab): array
    {
        $nama = trim(
            (string) $kab->nama_kab_kota
        );

        $jenis = trim(
            (string) $kab->jenis
        );

        /*
         * Hindari awalan Kabupaten atau Kota ganda.
         */

        if (
            $jenis !== ''
            && !preg_match(
                '/^(kabupaten|kota)\b/i',
                $nama
            )
        ) {
            $nama = $jenis . ' ' . $nama;
        }

        return [
            'id' =>
                (int) $kab->id_kab_kota,

            'nama' =>
                $nama,

            'provinsi' =>
                $kab->provinsi?->nama_provinsi ?? '',

            'lat' =>
                (float) $kab->latitude,

            'lon' =>
                (float) $kab->longitude,
        ];
    }
}
