<?php

namespace App\Http\Controllers;

use App\Support\KonektivitasRegional;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;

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

        // Only reports already authorized by the connectivity query.
        $potensiAsal = [];
        $ids = array_values(array_unique(array_column($rutePeta, 'id')));
        foreach (array_chunk($ids, 500) as $batch) {
            $sektor = DB::table('rute_subsidi_potensi_sektor as p')
                ->join('master_sektor as s', 's.id_sektor', '=', 'p.id_sektor')
                ->whereIn('p.id_rute_subsidi', $batch)
                ->get(['p.id_rute_subsidi', 's.nama_sektor']);
            foreach ($sektor as $row) {
                $potensiAsal[$row->id_rute_subsidi]['sektor'][] = $row->nama_sektor;
            }
            $komoditas = DB::table('rute_subsidi_potensi_komoditas as p')
                ->join('master_komoditas as k', 'k.id_komoditas', '=', 'p.id_komoditas')
                ->join('master_sektor as s', 's.id_sektor', '=', 'k.id_sektor')
                ->leftJoin('master_satuan_data as u', 'u.id_satuan_data', '=', 'p.id_satuan_data')
                ->whereIn('p.id_rute_subsidi', $batch)
                ->get(['p.id_rute_subsidi', 'k.nama_komoditas', 's.nama_sektor', 'p.jumlah', 'u.nama_satuan']);
            foreach ($komoditas as $row) {
                $potensiAsal[$row->id_rute_subsidi]['komoditas'][] = [
                    'nama' => $row->nama_komoditas,
                    'sektor' => $row->nama_sektor,
                    'jumlah' => $row->jumlah === null ? null : (float) $row->jumlah,
                    'satuan' => $row->nama_satuan,
                ];
            }
        }

        $dataGeospasial = app(PetaGeospasialController::class)->dataPeta();

        return view('peta.index', [
            'pengajuanSpasial' => $dataGeospasial['pengajuanPeta'],
            'fasilitasDatabase' => $dataGeospasial['fasilitasDatabase'],
            'statistikFasilitas' => $dataGeospasial['statistikFasilitas'],

            'potensiAsalPeta' => $potensiAsal,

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
