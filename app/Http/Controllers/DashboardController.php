<?php

namespace App\Http\Controllers;

use App\Models\DataPemda;
use App\Models\KabKota;
use App\Models\Provinsi;
use App\Models\Wilayah;
use App\Support\KonektivitasRegional;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    private const URUTAN_WILAYAH = [
        'Papua',
        'Sulawesi',
        'Maluku',
        'Nusa Tenggara',
        'Kalimantan',
        'Sumatera',
        'Jawa-Bali',
    ];

    private const WARNA_WILAYAH = [
        'Papua' => '#1e3a8a',
        'Sulawesi' => '#0d9488',
        'Maluku' => '#d97706',
        'Nusa Tenggara' => '#0f766e',
        'Kalimantan' => '#64748b',
        'Sumatera' => '#94a3b8',
        'Jawa-Bali' => '#475569',
    ];

    private const WARNA_KLASIFIKASI = [
        'Prioritas Strategis' => '#e11d48',
        'Prioritas' => '#d97706',
        'Strategis' => '#0d9488',
        'Belum diklasifikasi' => '#94a3b8',
    ];

    public function index()
    {
        /*
        |--------------------------------------------------------------------------
        | KPI DASHBOARD LAMA — DIPERTAHANKAN
        |--------------------------------------------------------------------------
        */

        $totalPemda = DataPemda::count();

        $kpi = [
            'provinsi' => Provinsi::count(),

            'wilayah' => Wilayah::count(),

            'kab_kota' => KabKota::count(),

            'sektor' => count(
                \App\Support\Sektor::daftar()
            ),
        ];

        /*
        |--------------------------------------------------------------------------
        | DISTRIBUSI WILAYAH
        |--------------------------------------------------------------------------
        */

        $wilayah = Wilayah::withCount('kabKota')
            ->get()
            ->sortBy(function ($w) {

                $i = array_search(
                    $w->nama_wilayah,
                    self::URUTAN_WILAYAH,
                    true
                );

                return $i === false ? 99 : $i;

            })->values();

        $maks = max(
            1,
            (int) $wilayah->max('kab_kota_count')
        );

        $distribusi = $wilayah->map(fn ($w) => [
            'nama' => $w->nama_wilayah,

            'jumlah' => $w->kab_kota_count,

            'lebar' => min(
                100,
                $w->kab_kota_count
                    / ($maks * 1.25)
                    * 100
            ),

            'warna' =>
                self::WARNA_WILAYAH[$w->nama_wilayah]
                ?? '#64748b',
        ]);

        /*
        |--------------------------------------------------------------------------
        | KLASIFIKASI WILAYAH
        |--------------------------------------------------------------------------
        */

        $hitung = array_fill_keys(
            array_keys(self::WARNA_KLASIFIKASI),
            0
        );

        DataPemda::select(
            'klasifikasi_pemda',
            DB::raw('COUNT(*) AS n')
        )
            ->groupBy('klasifikasi_pemda')
            ->get()
            ->each(function ($r) use (&$hitung) {

                $label = DataPemda::normalisasiKlasifikasi(
                    $r->klasifikasi_pemda
                );

                if (!array_key_exists($label, $hitung)) {
                    $label = 'Belum diklasifikasi';
                }

                $hitung[$label] += (int) $r->n;
            });

        $donat = [];

        $awal = 0.0;

        foreach ($hitung as $label => $n) {

            if ($n === 0 || $totalPemda === 0) {
                continue;
            }

            $arc = $n / $totalPemda * 100;

            $donat[] = [
                'label' => $label,

                'jumlah' => $n,

                'persen' => round($arc, 1),

                'warna' => self::WARNA_KLASIFIKASI[$label],

                'arc' => $arc,

                'awal' => $awal,
            ];

            $awal += $arc;
        }

        /*
        |--------------------------------------------------------------------------
        | ANALISIS KONEKTIVITAS MULTIMODA
        |--------------------------------------------------------------------------
        |
        | Satu baris adalah satu hubungan
        | laporan - tujuan - moda.
        |
        | Sumber data sama dengan PetaController.
        |
        */

        $pengguna = auth()->user();

        $hubungan = [];

        foreach (
            KonektivitasRegional::hubungan($pengguna)
            as $item
        ) {
            $asal = $item['asal'];

            $tujuan = $item['tujuan'];

            $komoditas = array_map(
                static function (array $detail): array {

                    return [
                        'e' => $detail['id_entri'],

                        'n' => $detail['nama'],

                        's' =>
                            $detail['sektor']
                            ?? 'Belum terpetakan / ambigu',
                    ];
                },
                $item['komoditas']
            );

            $hubungan[] = [
                /*
                 * Pertahankan ID laporan.
                 */

                'id' =>
                    $item['id_rute_subsidi'],

                /*
                 * Identitas hubungan dan tujuan
                 * untuk struktur multimoda.
                 */

                'hi' =>
                    $item['id_hubungan'],

                'di' =>
                    $item['id_detail_tujuan'],

                'mi' =>
                    $item['id_moda'],

                /*
                 * Format lama untuk kompatibilitas
                 * JavaScript dashboard interaktif.
                 */

                'ai' =>
                    (int) $asal->id_kab_kota,

                'a' =>
                    $asal->nama_lengkap,

                'p' =>
                    $asal->provinsi?->nama_provinsi
                    ?: 'Tidak diketahui',

                'ti' =>
                    (int) $tujuan->id_kab_kota,

                't' =>
                    $tujuan->nama_lengkap,

                'm' =>
                    $item['nama_moda'],

                'j' =>
                    $item['jarak'],

                'kl' =>
                    $item['kelas_jarak'],

                'c' =>
                    $item['klasifikasi'],

                'k' =>
                    $komoditas,
            ];
        }

        return view(
            'dashboard',
            compact(
                'kpi',
                'distribusi',
                'donat',
                'totalPemda',
                'hubungan'
            )
        );
    }
}
