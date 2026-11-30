<?php

namespace App\Http\Controllers;

use App\Support\KonektivitasRegional;
use App\Support\XlsxExporter;
use Illuminate\Http\Request;

final class PetaExportController extends Controller
{
    private function normalisasi($value): string
    {
        return mb_strtolower(
            preg_replace(
                '/\s+/u',
                ' ',
                trim((string) $value)
            ) ?? ''
        );
    }

    private function namaWilayah($kab): string
    {
        $nama = trim((string) $kab->nama_kab_kota);
        $jenis = trim((string) $kab->jenis);

        if (
            $jenis !== ''
            && !preg_match('/^(kabupaten|kota)\b/i', $nama)
        ) {
            return $jenis . ' ' . $nama;
        }

        return $nama;
    }

    private function cocokKomoditas(
        array $k,
        string $sektor,
        string $komoditas
    ): bool {
        if (
            $sektor !== ''
            && $this->normalisasi($k['sektor'] ?? '')
                !== $sektor
        ) {
            return false;
        }

        if (
            $komoditas !== ''
            && $this->normalisasi($k['nama'] ?? '')
                !== $komoditas
        ) {
            return false;
        }

        return true;
    }

    public function xlsx(Request $request)
    {
        abort_unless($request->user(), 403);

        $monitoringIntram =
            $request->user()->isIntram()
            || $request->user()->isModa();

        $statusLabels = [
            'baru' => 'Pengajuan Baru Pemda',
            'chr' => 'Belum Terbit CHR',
            'review' => 'CHR Dalam Review',
            'menunggu_chr' => 'Menunggu Kelengkapan CHR',
            'srt' => 'Belum Terbit SRT',
            'final' => 'Verifikasi Final',
        ];

        abort_unless(
            class_exists(\ZipArchive::class),
            503,
            'Ekspor Excel membutuhkan ekstensi PHP zip.'
        );

        $data = $request->validate([
            'ids' => ['present', 'array', 'max:20000'],
            'ids.*' => ['required', 'integer', 'min:1', 'distinct'],
            'sektor' => ['nullable', 'string', 'max:200'],
            'komoditas' => ['nullable', 'string', 'max:200'],
            'periode_awal' => ['nullable', 'date_format:Y-m-d'],
            'periode_akhir' => ['nullable', 'date_format:Y-m-d'],
            'mode' => ['nullable', 'in:moda,klasifikasi,intensitas,status'],
            'keterangan_filter' => ['nullable', 'string', 'max:2000'],
        ]);

        abort_if(
            !$monitoringIntram
                && ($data['mode'] ?? '') === 'status',
            403
        );

        $sektor = $this->normalisasi(
            $data['sektor'] ?? ''
        );

        $komoditas = $this->normalisasi(
            $data['komoditas'] ?? ''
        );

        $awal = $data['periode_awal'] ?? null;
        $akhir = $data['periode_akhir'] ?? null;

        abort_if(
            ($awal === null) !== ($akhir === null)
                || ($awal && $akhir && $awal > $akhir),
            422,
            'Rentang periode tidak valid.'
        );

        $diminta = array_fill_keys(
            array_map('intval', $data['ids']),
            true
        );

        $hasil = [];

        /*
         * Baca ulang data resmi berdasarkan pengguna
         * yang sedang login.
         *
         * Tidak menerima nama daerah, jumlah komoditas,
         * klasifikasi atau moda dari browser.
         */

        if ($diminta !== []) {
            foreach (
                ($monitoringIntram
                    ? KonektivitasRegional::hubunganMonitoring($request->user())
                    : KonektivitasRegional::hubungan($request->user()))
                as $item
            ) {
                $id = (int) $item['id_hubungan'];

                if (!isset($diminta[$id])) {
                    continue;
                }

                $tanggal = $item['tanggal_pengajuan'] ?? null;

                if (
                    $awal
                    && (
                        !$tanggal
                        || $tanggal < $awal
                        || $tanggal > $akhir
                    )
                ) {
                    continue;
                }

                $k = array_values(array_filter(
                    $item['komoditas'],
                    fn ($kom) => $this->cocokKomoditas(
                        $kom,
                        $sektor,
                        $komoditas
                    )
                ));

                if (
                    ($sektor !== '' || $komoditas !== '')
                    && $k === []
                ) {
                    continue;
                }

                $item['komoditas'] = $k;
                $hasil[$id] = $item;
            }
        }

        /*
         * Jika ada ID yang tidak dapat diakses atau
         * data telah berubah, hentikan ekspor.
         */

        abort_if(
            count($hasil) !== count($diminta),
            409,
            'Data berubah atau tidak dapat diakses. Muat ulang peta.'
        );

        $rows = [];
        $bold = [];

        $tambahJudul = function (array $row) use (
            &$rows,
            &$bold
        ): void {
            $bold[] = count($rows);
            $rows[] = $row;
        };

        $asal = [];
        $tujuan = [];
        $provinsi = [];
        $laporan = [];
        $moda = [];

        $peringkatAsal = [];
        $peringkatTujuan = [];

        $entri = [];
        $totalKomoditas = [];
        $tanpaJumlah = 0;

        foreach ($hasil as $item) {
            $a = $item['asal'];
            $b = $item['tujuan'];

            $aid = (int) $a->id_kab_kota;
            $bid = (int) $b->id_kab_kota;

            $asal[$aid] = true;
            $tujuan[$bid] = true;

            $namaProvinsi = $a->provinsi?->nama_provinsi;

            if ($namaProvinsi) {
                $provinsi[$namaProvinsi] = true;
            }

            $laporan[$item['id_rute_subsidi']] = true;
            $moda[$item['id_moda']] = true;

            foreach ([
                [
                    'arah' => 'asal',
                    'id' => $aid,
                    'nama' => $this->namaWilayah($a),
                    'pasangan' => $bid,
                ],
                [
                    'arah' => 'tujuan',
                    'id' => $bid,
                    'nama' => $this->namaWilayah($b),
                    'pasangan' => $aid,
                ],
            ] as $node) {
                if ($node['arah'] === 'asal') {
                    $target = &$peringkatAsal;
                } else {
                    $target = &$peringkatTujuan;
                }

                $key = $node['id'];

                if (!isset($target[$key])) {
                    $target[$key] = [
                        'nama' => $node['nama'],
                        'hubungan' => 0,
                        'pasangan' => [],
                        'laporan' => [],
                        'moda' => [],
                    ];
                }

                $target[$key]['hubungan']++;
                $target[$key]['pasangan'][$node['pasangan']] = true;
                $target[$key]['laporan'][$item['id_rute_subsidi']] = true;
                $target[$key]['moda'][$item['id_moda']] = true;

                unset($target);
            }

            foreach ($item['komoditas'] as $k) {
                $key = (string) $k['id_entri'];

                if (isset($entri[$key])) {
                    $entri[$key]['moda'][$item['nama_moda']] = true;
                    continue;
                }

                $satuan = trim((string) ($k['satuan'] ?? ''));
                $jumlah = $k['jumlah'] ?? null;

                $valid =
                    $satuan !== ''
                    && is_numeric($jumlah)
                    && is_finite((float) $jumlah);

                $entri[$key] = [
                    'laporan' => $item['nomor_laporan'],
                    'asal' => $this->namaWilayah($a),
                    'tujuan' => $this->namaWilayah($b),
                    'nama' => $k['nama'],
                    'sektor' => $k['sektor'],
                    'jumlah' => is_numeric($jumlah)
                        && is_finite((float) $jumlah)
                        ? (float) $jumlah
                        : null,
                    'satuan' => $satuan,
                    'valid' => $valid,
                    'moda' => [
                        $item['nama_moda'] => true,
                    ],
                ];

                if (!$valid) {
                    $tanpaJumlah++;
                    continue;
                }

                $group = json_encode([
                    $this->normalisasi($k['nama']),
                    $this->normalisasi($satuan),
                ], JSON_THROW_ON_ERROR);

                if (!isset($totalKomoditas[$group])) {
                    $totalKomoditas[$group] = [
                        'nama' => $k['nama'],
                        'satuan' => $satuan,
                        'total' => 0,
                        'entri' => 0,
                    ];
                }

                $totalKomoditas[$group]['total'] +=
                    (float) $jumlah;

                $totalKomoditas[$group]['entri']++;
            }
        }

        // ======================================
        // RINGKASAN DAN METADATA
        // ======================================

        $tambahJudul([
            'RINGKASAN KONEKTIVITAS REGIONAL'
        ]);

        $rows[] = ['Waktu ekspor (WIB)', now('Asia/Jakarta')->format('d-m-Y H:i:s')];
        $rows[] = ['Periode awal', $awal ?? 'Semua periode'];
        $rows[] = ['Periode akhir', $akhir ?? 'Semua periode'];
        $rows[] = ['Sektor', $data['sektor'] ?? 'Semua'];
        $rows[] = ['Komoditas', $data['komoditas'] ?? 'Semua'];
        $rows[] = ['Mode visualisasi', $data['mode'] ?? 'moda'];

        $rows[] = [
            'Keterangan filter dari tampilan',
            $data['keterangan_filter'] ?? '-'
        ];

        if ($monitoringIntram) {
            $rows[] = [
                'Cakupan data',
                'Monitoring pengajuan subsidi sesuai cakupan akun'
            ];

            foreach ($statusLabels as $key => $label) {
                $jumlahStatus = count(array_filter(
                    $hasil,
                    fn ($item) =>
                        ($item['status_monitoring'] ?? '') === $key
                ));

                $rows[] = [$label, $jumlahStatus];
            }
        }

        $rows[] = ['Hubungan konektivitas', count($hasil)];
        $rows[] = ['Daerah asal', count($asal)];
        $rows[] = ['Daerah tujuan', count($tujuan)];
        $rows[] = ['Provinsi asal', count($provinsi)];
        $rows[] = ['Laporan unik', count($laporan)];
        $rows[] = ['Moda', count($moda)];
        $rows[] = ['Rincian komoditas unik', count($entri)];
        $rows[] = ['Rincian tanpa jumlah/satuan valid', $tanpaJumlah];

        $rows[] = [
            'Definisi hubungan',
            'Kombinasi laporan, tujuan dan moda.'
        ];

        $rows[] = [
            'Catatan komoditas',
            'Dihitung satu kali per entri, bukan per moda.'
        ];

        $rows[] = [
            'Catatan satuan',
            'Jumlah berbeda satuan tidak dijumlahkan.'
        ];

        $rows[] = [
            'Catatan geografis',
            'Jarak garis lurus, bukan lintasan transportasi aktual.'
        ];

        $rows[] = [];

        // ======================================
        // TOP 5 WILAYAH
        // ======================================

        foreach ([
            'TOP 5 DAERAH ASAL' => $peringkatAsal,
            'TOP 5 DAERAH TUJUAN' => $peringkatTujuan,
        ] as $judul => $ranking) {
            $ranking = array_values($ranking);

            usort($ranking, function ($a, $b) {
                return ($b['hubungan'] <=> $a['hubungan'])
                    ?: (count($b['pasangan']) <=> count($a['pasangan']))
                    ?: (count($b['laporan']) <=> count($a['laporan']))
                    ?: strnatcasecmp($a['nama'], $b['nama']);
            });

            $tambahJudul([$judul]);

            $tambahJudul([
                'Peringkat',
                'Wilayah',
                'Hubungan',
                'Pasangan wilayah',
                'Laporan unik',
                'Moda',
            ]);

            foreach (array_slice($ranking, 0, 5) as $i => $r) {
                $rows[] = [
                    $i + 1,
                    $r['nama'],
                    $r['hubungan'],
                    count($r['pasangan']),
                    count($r['laporan']),
                    count($r['moda']),
                ];
            }

            $rows[] = [];
        }

        // ======================================
        // DATA HUBUNGAN
        // ======================================

        $tambahJudul([
            'RINCIAN HUBUNGAN KONEKTIVITAS'
        ]);

        $tambahJudul([
            'No',
            'Nomor laporan',
            'Tanggal pengajuan',
            'Daerah asal',
            'Provinsi asal',
            'Daerah tujuan',
            'Provinsi tujuan',
            'Moda',
            'Klasifikasi',
            'Jarak lurus (km)',
            'ID hubungan',
            ...($monitoringIntram ? [
                'Status Monitoring',
                'Status Moda',
                'Siklus Review',
            ] : []),
        ]);

        $i = 0;

        foreach ($hasil as $item) {
            $rows[] = [
                ++$i,
                $item['nomor_laporan'],
                $item['tanggal_pengajuan'] ?? null,
                $this->namaWilayah($item['asal']),
                $item['asal']->provinsi?->nama_provinsi,
                $this->namaWilayah($item['tujuan']),
                $item['tujuan']->provinsi?->nama_provinsi,
                $item['nama_moda'],
                $item['klasifikasi'],
                (float) $item['jarak'],
                (int) $item['id_hubungan'],
                ...($monitoringIntram ? [
                    $statusLabels[$item['status_monitoring'] ?? '']
                        ?? '-',
                    $item['status_moda'] ?? '-',
                    $item['siklus_review'] ?? null,
                ] : []),
            ];
        }

        $rows[] = [];

        // ======================================
        // KOMODITAS UNIK
        // ======================================

        $tambahJudul([
            'RINCIAN KOMODITAS TANPA DUPLIKASI MULTIMODA'
        ]);

        $tambahJudul([
            'No',
            'Nomor laporan',
            'Daerah asal',
            'Daerah tujuan',
            'Komoditas',
            'Sektor',
            'Jumlah',
            'Satuan',
            'Moda terkait',
            'Valid untuk penjumlahan',
            'ID entri komoditas',
        ]);

        $i = 0;

        foreach ($entri as $key => $k) {
            $rows[] = [
                ++$i,
                $k['laporan'],
                $k['asal'],
                $k['tujuan'],
                $k['nama'],
                $k['sektor'],
                $k['jumlah'],
                $k['satuan'] ?: 'Belum tersedia',
                implode(', ', array_keys($k['moda'])),
                $k['valid'] ? 'Ya' : 'Tidak',
                (string) $key,
            ];
        }

        $rows[] = [];

        // ======================================
        // TOTAL KOMODITAS PER SATUAN
        // ======================================

        $tambahJudul([
            'AKUMULASI KOMODITAS PER SATUAN'
        ]);

        $tambahJudul([
            'No',
            'Komoditas',
            'Satuan',
            'Total jumlah',
            'Entri unik',
        ]);

        $totalKomoditas = array_values($totalKomoditas);

        usort($totalKomoditas, fn ($a, $b) =>
            strnatcasecmp($a['nama'], $b['nama'])
            ?: strnatcasecmp($a['satuan'], $b['satuan'])
        );

        foreach ($totalKomoditas as $i => $k) {
            $rows[] = [
                $i + 1,
                $k['nama'],
                $k['satuan'],
                $k['total'],
                $k['entri'],
            ];
        }

        abort_if(
            count($rows) > 1048575,
            422,
            'Data melebihi kapasitas satu sheet Excel.'
        );

        $path = XlsxExporter::buat(
            ['IAS - REKAP KONEKTIVITAS REGIONAL'],
            $rows,
            'Konektivitas Regional',
            ($monitoringIntram
                ? [36, 42, 30, 36, 34, 36, 26, 24, 30, 24, 26, 34, 30, 18]
                : [36, 42, 30, 36, 34, 36, 26, 24, 30, 24, 26]),
            $bold
        );

        return response()->download(
            $path,
            'IAS-Konektivitas-' .
                now('Asia/Jakarta')->format('Ymd-His') .
                '.xlsx',
            [
                'Content-Type' =>
                    'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                'Cache-Control' => 'private, no-store',
            ]
        )->deleteFileAfterSend(true);
    }
}