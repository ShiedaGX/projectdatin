<?php

namespace App\Http\Controllers;

use App\Models\FasilitasTransportasi;
use App\Support\KonektivitasRegional;
use Illuminate\Http\Response;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class PetaGeospasialController extends Controller
{
    private const BERKAS = [
        'daerah-asal' => 'DAERAH_ASAL.geojson',
        'simpul-tujuan' => 'SIMPUL_TUJUAN.geojson',
        'asal-tujuan' => 'PASANGAN_ASAL_TUJUAN.geojson',
        'fasilitas' => 'TITIK_FASILITAS_TERDEKAT.geojson',
        'akses-fasilitas' => 'PASANGAN_FASILITAS_TERDEKAT.geojson',
    ];

    private const RADIUS_KANDIDAT_DUPLIKAT_KM = 5;

    /*
    |--------------------------------------------------------------------------
    | PEMERIKSAAN ROLE
    |--------------------------------------------------------------------------
    */

    private function bisaMelihatSemua($pengguna): bool
    {
        return $pengguna->isSuperAdmin()
            || $pengguna->isIntram();
    }

    private function adalahPemda($pengguna): bool
    {
        return (int) $pengguna->id_role === 2;
    }

    /*
    |--------------------------------------------------------------------------
    | HUBUNGAN MULTIMODA BERDASARKAN HAK AKSES
    |--------------------------------------------------------------------------
    */

    /*
     * IAS GS.01 MULTIMODA
     *
     * Sumber data pengajuan menggunakan kontrak
     * yang sama dengan Dashboard dan Peta Konektivitas.
     */

    private function pengajuanGeospasial($pengguna): array
    {
        $pengajuan = [];

        foreach (
            KonektivitasRegional::hubunganGeospasial($pengguna)
            as $item
        ) {
            $asal = $item['asal'];
            $tujuan = $item['tujuan'];

            $pengajuan[] = [

                // ID laporan induk.
                'id' => (int) $item['id_rute_subsidi'],

                // ID unik hubungan tujuan dan moda.
                'id_hubungan' =>
                    (int) $item['id_hubungan'],

                'id_detail_tujuan' =>
                    (int) $item['id_detail_tujuan'],

                'id_rute_subsidi_moda' =>
                    (int) $item['id_rute_subsidi_moda'],

                'laporan' =>
                    $item['nomor_laporan'],

                'tanggal_pengajuan' =>
                    $item['tanggal_pengajuan'] ?? null,

                // Pertahankan format numerik untuk JS lama.
                'moda' =>
                    (int) $item['id_moda'],

                'nama_moda' =>
                    $item['nama_moda'],

                'id_asal' =>
                    (int) $asal->id_kab_kota,

                'id_tujuan' =>
                    (int) $tujuan->id_kab_kota,

                'asal' =>
                    $this->formatWilayah($asal),

                'tujuan' =>
                    $this->formatWilayah($tujuan),

                'klasifikasi' =>
                    $item['klasifikasi'],

                'jarak' =>
                    $item['jarak'],

                'kelas_jarak' =>
                    $item['kelas_jarak'],

                'status_pengajuan' =>
                    $item['status_pengajuan'],

                'status_moda' =>
                    $item['status_moda'],

                'kategori_geospasial' =>
                    $item['kategori_geospasial'],

                'label_geospasial' =>
                    $item['label_geospasial'],

                'siklus_review' =>
                    $item['siklus_review'],

                'komoditas' =>
                    $item['komoditas'],

            ];
        }

        return $pengajuan;
    }

    private function formatWilayah($kab): array
    {
        return [
            'id' =>
                (int) $kab->id_kab_kota,

            'nama' =>
                $kab->nama_lengkap,

            'provinsi' =>
                $kab->provinsi?->nama_provinsi ?? '',

            'lat' =>
                (float) $kab->latitude,

            'lon' =>
                (float) $kab->longitude,
        ];
    }

    private function memilikiHubunganModa(
        $pengguna,
        int $idModa
    ): bool {
        foreach (
            KonektivitasRegional::hubungan($pengguna)
            as $item
        ) {
            if ((int) $item['id_moda'] === $idModa) {
                return true;
            }
        }

        return false;
    }

    /*
    |--------------------------------------------------------------------------
    | HALAMAN PETA GEOSPASIAL
    |--------------------------------------------------------------------------
    */

    public function index(): View
    {
        return view('peta.geospasial', $this->dataPeta());
    }

    public function dataPeta(): array
    {
        $pengguna = auth()->user();

        abort_unless($pengguna, 403);

        /*
        |--------------------------------------------------------------------------
        | 1. DATA PENGAJUAN PEMDA
        |--------------------------------------------------------------------------
        */

        $pengajuan = $this->pengajuanGeospasial($pengguna);

        /*
        |--------------------------------------------------------------------------
        | 2. MENENTUKAN MODA FASILITAS YANG BOLEH DITAMPILKAN
        |--------------------------------------------------------------------------
        */

        $modaDiizinkan = [];

        /*
         * SuperAdmin dan INTRAM:
         * Semua moda fasilitas.
         */
        if ($this->bisaMelihatSemua($pengguna)) {

            $modaDiizinkan = null;

        /*
         * Moda:
         * Hanya fasilitas sesuai moda akun.
         */
        } elseif ($pengguna->isModa()) {

            $modaDiizinkan = $pengguna->id_moda !== null
                ? [(int) $pengguna->id_moda]
                : [];

        /*
         * Pemda:
         * Fasilitas mengikuti moda pengajuan
         * yang boleh dilihat Pemda.
         */
        } elseif ($this->adalahPemda($pengguna)) {

            $modaDiizinkan = collect($pengajuan)
                ->pluck('moda')
                ->map(fn ($id) => (int) $id)
                ->filter(fn ($id) => $id > 0)
                ->unique()
                ->values()
                ->all();
        }

        /*
        |--------------------------------------------------------------------------
        | 3. DATA FASILITAS TRANSPORTASI
        |--------------------------------------------------------------------------
        |
        | Data tidak dihapus dari database.
        | Pembatasan hanya pada query.
        |
        */

        $queryFasilitas = FasilitasTransportasi::query()
            ->with('kabKota.provinsi')
            ->where('aktif', true);

        if ($modaDiizinkan !== null) {

            $queryFasilitas->whereIn(
                'id_moda',
                $modaDiizinkan
            );

        }

        $semuaFasilitas = $queryFasilitas
            ->get()
            ->filter(
                fn ($f) => $this->validKoordinatFasilitas($f)
            )
            ->values();

        /*
        |--------------------------------------------------------------------------
        | 4. FASILITAS KEMENHUB
        |--------------------------------------------------------------------------
        */

        $kemenhub = $semuaFasilitas
            ->filter(
                fn ($f) => str_starts_with(
                    (string) $f->sumber_data,
                    'Kemenhub'
                )
            )
            ->values();

        /*
        |--------------------------------------------------------------------------
        | 5. FASILITAS GEOJSON TIM STATISTIKA
        |--------------------------------------------------------------------------
        */

        $geojson = $semuaFasilitas
            ->filter(
                fn ($f) =>
                    $f->sumber_data ===
                    'GeoJSON Tim Statistika (Sementara)'
            )
            ->values();

        /*
        |--------------------------------------------------------------------------
        | 6. FASILITAS SUMBER LAIN
        |--------------------------------------------------------------------------
        */

        $lainnya = $semuaFasilitas
            ->filter(
                fn ($f) =>
                    ! str_starts_with(
                        (string) $f->sumber_data,
                        'Kemenhub'
                    )
                    && $f->sumber_data !==
                    'GeoJSON Tim Statistika (Sementara)'
            )
            ->values();

        /*
        |--------------------------------------------------------------------------
        | 7. PEMERIKSAAN KANDIDAT DUPLIKAT
        |--------------------------------------------------------------------------
        |
        | Fasilitas GeoJSON dengan pasangan Kemenhub
        | pada moda sama dalam radius 5 km
        | tidak ditampilkan dua kali.
        |
        | Tidak menghapus data database.
        |
        */

        $geojsonTambahan = $geojson
            ->reject(function ($geo) use ($kemenhub) {

                return $this->memilikiPasanganKemenhub(
                    $geo,
                    $kemenhub
                );

            })
            ->values();

        /*
        |--------------------------------------------------------------------------
        | 8. MENGGABUNGKAN FASILITAS
        |--------------------------------------------------------------------------
        */

        $fasilitasPeta = $kemenhub
            ->concat($geojsonTambahan)
            ->concat($lainnya)
            ->values();

        /*
        |--------------------------------------------------------------------------
        | 9. FORMAT DATA FASILITAS UNTUK BLADE
        |--------------------------------------------------------------------------
        */

        $hasilFasilitas = $fasilitasPeta
            ->map(function ($f) {

                $perluVerifikasi = (int) $f->id_kab_kota <= 0 || in_array(
                    (int) $f->id_fasilitas,
                    [1, 160],
                    true
                ) && $f->sumber_data ===
                    'GeoJSON Tim Statistika (Sementara)';

                return [
                    'id' => (int) $f->id_fasilitas,

                    'nama' => $f->nama,

                    'id_moda' => (int) $f->id_moda,

                    'id_kab_kota' => $f->id_kab_kota,

                    'kab_kota' => $f->kabKota?->nama_lengkap,

                    'provinsi' =>
                        $f->kabKota?->provinsi?->nama_provinsi,

                    'lat' => (float) $f->latitude,

                    'lon' => (float) $f->longitude,

                    'sumber' => $f->sumber_data,


                    'perlu_verifikasi' =>
                        $perluVerifikasi ||
                        str_starts_with(
                            (string) $f->referensi_sumber,
                            'osm:'
                        ),

                    'layak_rekomendasi' =>
                        ! $perluVerifikasi &&
                        ! str_starts_with(
                            (string) $f->referensi_sumber,
                            'osm:'
                        ),



                        'tipe_terminal' => $f->tipe_terminal,

                        'status_verifikasi' => $f->status_verifikasi,

                        'jenis_fasilitas_osm' => $f->jenis_fasilitas_osm,

                        'status_pencocokan' => $f->status_pencocokan,

                        'is_osm' => str_starts_with(
                            (string) $f->referensi_sumber,
                            'osm:'
                        ),

                ];
            })
            ->values();

        /*
        |--------------------------------------------------------------------------
        | 10. KIRIM KE VIEW
        |--------------------------------------------------------------------------
        */

        return [

            'pengajuanPeta' => $pengajuan,

            'bolehAnalisisPraFinal' =>
                \App\Support\KelayakanGeospasial::bolehPraFinal(
                    $pengguna
                ),

            'fasilitasDatabase' => $hasilFasilitas,

            'statistikFasilitas' => [

                'total_database' => $semuaFasilitas->count(),

                'kemenhub' => $kemenhub->count(),

                'geojson_total' => $geojson->count(),

                'geojson_tambahan' => $geojsonTambahan->count(),

                'geojson_kandidat_duplikat' =>
                    $geojson->count() - $geojsonTambahan->count(),

                'ditampilkan' => $hasilFasilitas->count(),
            ],
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | CEK KANDIDAT DUPLIKAT GEOJSON DAN KEMENHUB
    |--------------------------------------------------------------------------
    */

    private function memilikiPasanganKemenhub(
        $fasilitas,
        Collection $kemenhub
    ): bool {

        foreach ($kemenhub as $referensi) {

            if (
                (int) $fasilitas->id_moda !==
                (int) $referensi->id_moda
            ) {
                continue;
            }

            if (
                abs(
                    (float) $fasilitas->latitude -
                    (float) $referensi->latitude
                ) > 0.05
            ) {
                continue;
            }

            if (
                abs(
                    (float) $fasilitas->longitude -
                    (float) $referensi->longitude
                ) > 0.05
            ) {
                continue;
            }

            $jarak = $this->haversine(
                (float) $fasilitas->latitude,
                (float) $fasilitas->longitude,
                (float) $referensi->latitude,
                (float) $referensi->longitude
            );

            if (
                $jarak <= self::RADIUS_KANDIDAT_DUPLIKAT_KM
            ) {
                return true;
            }
        }

        return false;
    }

    /*
    |--------------------------------------------------------------------------
    | PERHITUNGAN JARAK HAVERSINE
    |--------------------------------------------------------------------------
    */

    private function haversine(
        float $lat1,
        float $lon1,
        float $lat2,
        float $lon2
    ): float {

        $radiusBumi = 6371.0088;

        $bedaLat = deg2rad($lat2 - $lat1);
        $bedaLon = deg2rad($lon2 - $lon1);

        $a =
            sin($bedaLat / 2) ** 2
            + cos(deg2rad($lat1))
            * cos(deg2rad($lat2))
            * sin($bedaLon / 2) ** 2;

        return $radiusBumi
            * 2
            * asin(min(1, sqrt($a)));
    }

/*
    |--------------------------------------------------------------------------
    | VALIDASI KOORDINAT FASILITAS
    |--------------------------------------------------------------------------
    */

    private function validKoordinatFasilitas($fasilitas): bool
    {
        return is_numeric($fasilitas->latitude)
            && is_numeric($fasilitas->longitude)
            && abs((float) $fasilitas->latitude) <= 90
            && abs((float) $fasilitas->longitude) <= 180;
    }

    /*
    |--------------------------------------------------------------------------
    | ENDPOINT DATA GEOJSON
    |--------------------------------------------------------------------------
    */

    public function data(string $layer): Response
    {
        $pengguna = auth()->user();

        abort_unless($pengguna, 403);

        /*
        |--------------------------------------------------------------------------
        | JARINGAN REL
        |--------------------------------------------------------------------------
        |
        | Dapat diakses oleh:
        | - SuperAdmin
        | - INTRAM
        | - Moda Kereta Api
        | - Pemda dengan pengajuan final Kereta Api
        |
        */

        if ($layer === 'jaringan-rel') {

            $bolehMelihatRel = $this->bisaMelihatSemua(
                $pengguna
            );

            if (
                ! $bolehMelihatRel
                && $pengguna->isModa()
            ) {
                $bolehMelihatRel =
                    (int) $pengguna->id_moda === 4;
            }

            if (
                ! $bolehMelihatRel
                && $this->adalahPemda($pengguna)
            ) {
                $bolehMelihatRel = $this->memilikiHubunganModa(
                    $pengguna,
                    4
                );
            }

            abort_unless($bolehMelihatRel, 403);

            $file = storage_path(
                'app/kemenhub/rel.json'
            );

            abort_unless(is_file($file), 404);

            $rows = json_decode(
                file_get_contents($file),
                true
            );

            abort_unless(is_array($rows), 404);

            $features = [];

            foreach ($rows as $row) {

                if (
                    ! is_numeric($row['lat_start'] ?? null)
                    || ! is_numeric($row['lon_start'] ?? null)
                    || ! is_numeric($row['lat_end'] ?? null)
                    || ! is_numeric($row['lon_end'] ?? null)
                ) {
                    continue;
                }

                $features[] = [
                    'type' => 'Feature',

                    'properties' => [
                        'nama' => $row['namobj'] ?? '',
                        'dari' => $row['petak1'] ?? '',
                        'ke' => $row['petak2'] ?? '',
                    ],

                    'geometry' => [
                        'type' => 'LineString',

                        'coordinates' => [
                            [
                                (float) $row['lon_start'],
                                (float) $row['lat_start'],
                            ],

                            [
                                (float) $row['lon_end'],
                                (float) $row['lat_end'],
                            ],
                        ],
                    ],
                ];
            }

            return response(
                json_encode([
                    'type' => 'FeatureCollection',
                    'features' => $features,
                ]),
                200,
                [
                    'Content-Type' =>
                        'application/geo+json; charset=utf-8',

                    'Cache-Control' =>
                        'private, no-store',

                    'X-Content-Type-Options' =>
                        'nosniff',
                ]
            );
        }

        /*
        |--------------------------------------------------------------------------
        | GEOJSON STATIS
        |--------------------------------------------------------------------------
        |
        | GeoJSON statis belum mempunyai informasi
        | kepemilikan pengajuan per pengguna.
        |
        | Untuk mencegah data pengajuan pengguna lain
        | terbuka melalui endpoint, akses dibatasi
        | untuk INTRAM dan SuperAdmin.
        |
        */

        abort_unless(
            $this->bisaMelihatSemua($pengguna),
            403
        );

        abort_unless(
            isset(self::BERKAS[$layer]),
            404
        );

        $file = storage_path(
            'app/geospasial/' . self::BERKAS[$layer]
        );

        abort_unless(
            is_file($file),
            404,
            'Data geospasial belum tersedia.'
        );

        return response(
            file_get_contents($file),
            200,
            [
                'Content-Type' =>
                    'application/geo+json; charset=utf-8',

                'Cache-Control' =>
                    'private, no-store',

                'X-Content-Type-Options' =>
                    'nosniff',
            ]
        );
    }
}
