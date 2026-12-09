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

    // IAS V71A2: PDF from authorized report rows, never browser-supplied HTML.
    private function pdfReport(array $rows, array $bold, ?string $map)
    {
        abort_unless(class_exists(\Barryvdh\DomPDF\Facade\Pdf::class), 503, 'Dompdf belum tersedia.');
        abort_if(count($rows) > 3000, 422, 'PDF melebihi 3.000 baris. Persempit filter atau gunakan Excel.');
        $image = '';
        if ($map !== null) {
            abort_unless(str_starts_with($map, 'data:image/jpeg;base64,'), 422, 'Format gambar peta tidak valid.');
            $bytes = base64_decode(substr($map, 23), true);
            abort_if($bytes === false || strlen($bytes) > 3000000, 422, 'Gambar peta tidak valid atau terlalu besar.');
            $size = @getimagesizefromstring($bytes);
            abort_unless($size && $size[2] === IMAGETYPE_JPEG && $size[0] > 0 && $size[1] > 0 && $size[0] <= 1800 && $size[1] <= 1800, 422, 'Dimensi gambar peta tidak valid.');
            $w = min(750, 420 * $size[0] / $size[1]);
            $h = $w * $size[1] / $size[0];
            $image = '<div class="map"><img alt="Peta dari sesi browser" style="width:'.round($w,2).'pt;height:'.round($h,2).'pt" src="data:image/jpeg;base64,'.base64_encode($bytes).'"></div>';
        }
        $esc = static function ($v): string {
            if (is_float($v) || is_int($v)) {
                $v = is_int($v) ? number_format($v, 0, ',', '.') : rtrim(rtrim(number_format($v, 3, ',', '.'), '0'), ',');
            }
            return htmlspecialchars((string) ($v ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        };
        $marks = array_fill_keys($bold, true);
        $out = ''; $header = null; $body = []; $meta = [];
        $flush = function () use (&$out, &$header, &$body, &$meta, $esc): void {
            if ($meta) {
                $out .= '<table class="meta"><tbody>';
                foreach ($meta as $r) { $out .= '<tr><th width="27%">'.$esc($r[0]).'</th><td>'.$esc($r[1]).'</td></tr>'; }
                $out .= '</tbody></table>';
            }
            if ($header !== null) {
                if (in_array('Hasil pemeriksaan dan alternatif', $header, true)) {
                    foreach ($body as $r) {
                        if (count($r) === 1) { $out .= '<p>'.$esc($r[0]).'</p>'; continue; }
                        $out .= '<div class="ref"><h3>'.$esc($r[6] ?? '').'</h3><p class="muted">'.$esc(($r[1] ?? '').' | '.($r[2] ?? '').' → '.($r[3] ?? '').' | '.($r[4] ?? '').' → '.($r[5] ?? '')).'</p><p>'.$esc($r[7] ?? '').'</p></div>';
                    }
                } else {
                    $out .= '<table><thead><tr>';
                    foreach ($header as $v) { $out .= '<th>'.$esc($v).'</th>'; }
                    $out .= '</tr></thead><tbody>';
                    foreach ($body as $r) {
                        $out .= '<tr>';
                        if (count($r) === 1) { $out .= '<td colspan="'.count($header).'">'.$esc($r[0]).'</td>'; }
                        else { foreach ($header as $i => $v) { $out .= '<td>'.$esc($r[$i] ?? '').'</td>'; } }
                        $out .= '</tr>';
                    }
                    if (!$body) { $out .= '<tr><td colspan="'.count($header).'">Tidak ada data terukur.</td></tr>'; }
                    $out .= '</tbody></table>';
                }
            }
            $header = null; $body = []; $meta = [];
        };
        foreach ($rows as $i => $r) {
            if (!$r) { $flush(); continue; }
            if (isset($marks[$i])) {
                $flush();
                if (count($r) === 1) { $out .= '<h2>'.$esc($r[0]).'</h2>'; }
                else { $header = $r; }
            } elseif ($header !== null) { $body[] = $r; }
            elseif (count($r) === 2) { $meta[] = $r; }
            else { $flush(); $out .= '<p>'.$esc(implode(' | ', $r)).'</p>'; }
        }
        $flush();
        $html = '<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><style>
        @page { margin: 25pt 27pt 32pt; }
        body { font-family: DejaVu Sans, sans-serif; font-size: 9pt; color: #18324f; }
        h1 { font-size: 20pt; margin: 0 0 6pt; } h2 { font-size: 12pt; margin: 12pt 0 5pt; page-break-after: avoid; }
        h3 { font-size: 10pt; margin: 0 0 4pt; } p { margin: 4pt 0; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 8pt; font-size: 8pt; }
        th, td { border: 0.5pt solid #cbd5df; padding: 2.5pt 3pt; vertical-align: top; overflow-wrap: break-word; }
        th { background: #e8f1f5; text-align: left; } thead { display: table-header-group; } tr { page-break-inside: avoid; }
        .map { text-align:center; margin: 10pt 0; } .cover { page-break-after: always; }
        .ref { border: 0.5pt solid #cbd5df; padding: 7pt; margin: 6pt 0; } .muted { color: #52677a; font-size: 8pt; }
        </style></head><body>';
        if ($image !== '') { $html .= '<div class="cover"><h1>Laporan Analisis Konektivitas Regional</h1><p>IAS — Integrasi Angkutan Subsidi | Ekspor: '.$esc(now('Asia/Jakarta')->format('d-m-Y H:i:s')).' WIB</p>'.$image.'<p class="muted">Gambar peta dari sesi browser; garis bukan lintasan transportasi aktual.</p></div>'; }
        else { $html .= '<h1>Laporan Analisis Konektivitas Regional</h1>'; }
        $html .= $out.'<p class="muted">Sumber: IAS. Data mengikuti hak akses dan filter aktif.</p></body></html>';
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadHTML($html)
            ->setOptions(['isRemoteEnabled' => false, 'isPhpEnabled' => false, 'isJavascriptEnabled' => false])
            ->setPaper('a4', 'landscape');
        $pdf->render();
        $dom = $pdf->getDomPDF();
        $canvas = $dom->getCanvas();
        $font = $dom->getFontMetrics()->getFont('DejaVu Sans', 'normal');
        $canvas->page_text(27, $canvas->get_height() - 21, 'IAS | Laporan Konektivitas Regional', $font, 8, [0.32, 0.40, 0.48]);
        $canvas->page_text($canvas->get_width() - 125, $canvas->get_height() - 21, 'Halaman {PAGE_NUM}/{PAGE_COUNT}', $font, 8, [0.32, 0.40, 0.48]);
        return $pdf->download('IAS-Konektivitas-'.now('Asia/Jakarta')->format('Ymd-His').'.pdf')
            ->header('Cache-Control', 'private, no-store');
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

        if (!in_array($request->input('format_laporan'), ['print', 'pdf'], true)) {
            abort_unless(
                class_exists(\ZipArchive::class),
                503,
                'Ekspor Excel membutuhkan ekstensi PHP zip.'
            );
        }

        $data = $request->validate([
            'format_laporan' => ['sometimes', 'in:xlsx,print,pdf'],
            'peta_jpeg' => ['nullable', 'string', 'max:4000000'],
            'ids' => ['present', 'array', 'max:20000'],
            'ids.*' => ['required', 'integer', 'min:1', 'distinct'],
            'sektor' => ['nullable', 'string', 'max:200'],
            'komoditas' => ['nullable', 'string', 'max:200'],
            'periode_awal' => ['nullable', 'date_format:Y-m-d'],
            'periode_akhir' => ['nullable', 'date_format:Y-m-d'],
            'mode' => ['nullable', 'in:moda,klasifikasi,intensitas,status'],
            'keterangan_filter' => ['nullable', 'string', 'max:2000'],
            // IAS V69: optional, bounded client-side spatial snapshot.
            'analisis_perjalanan' => ['sometimes', 'array', 'max:20000'],
            'analisis_perjalanan.*' => ['array:id_hubungan,radius,status,metode,keberangkatan,kedatangan,akses_awal,utama,akses_akhir,routing,comparison_note,comparison,facilities,references'],
            'analisis_perjalanan.*.id_hubungan' => ['required', 'integer', 'min:1', 'distinct'],
            'analisis_perjalanan.*.radius' => ['nullable', 'numeric', 'min:0', 'max:20000'],
            'analisis_perjalanan.*.status' => ['required', 'in:pair,no_pair'],
            'analisis_perjalanan.*.metode' => ['nullable', 'in:manual,screening,geografis'],
            'analisis_perjalanan.*.keberangkatan' => ['nullable', 'string', 'max:250'],
            'analisis_perjalanan.*.kedatangan' => ['nullable', 'string', 'max:250'],
            'analisis_perjalanan.*.akses_awal' => ['nullable', 'numeric', 'min:0', 'max:21000'],
            'analisis_perjalanan.*.utama' => ['nullable', 'numeric', 'min:0', 'max:21000'],
            'analisis_perjalanan.*.akses_akhir' => ['nullable', 'numeric', 'min:0', 'max:21000'],
            'analisis_perjalanan.*.routing' => ['sometimes','array','max:2'],
            'analisis_perjalanan.*.routing.*' => ['array:leg,status,km,minutes,note'],
            'analisis_perjalanan.*.routing.*.leg' => ['required','in:first,last'],
            'analisis_perjalanan.*.routing.*.status' => ['required','in:pending,missing,expired,failed,passed,review'],
            'analisis_perjalanan.*.routing.*.km' => ['nullable','numeric','min:0','max:100000'],
            'analisis_perjalanan.*.routing.*.minutes' => ['nullable','numeric','min:0','max:1000000'],
            'analisis_perjalanan.*.routing.*.note' => ['nullable','string','max:500'],
            'analisis_perjalanan.*.comparison_note' => ['nullable','string','max:500'],
            'analisis_perjalanan.*.comparison' => ['sometimes','array','max:20'],
            'analisis_perjalanan.*.comparison.*' => ['array:a,b,km'],
            'analisis_perjalanan.*.comparison.*.a' => ['required','string','max:250'],
            'analisis_perjalanan.*.comparison.*.b' => ['required','string','max:250'],
            'analisis_perjalanan.*.comparison.*.km' => ['required','numeric','min:0','max:200000'],
            'analisis_perjalanan.*.facilities' => ['sometimes','array','max:20'],
            'analisis_perjalanan.*.facilities.*' => ['array:side,name,source,km,selected'],
            'analisis_perjalanan.*.facilities.*.side' => ['required','in:asal,tujuan'],
            'analisis_perjalanan.*.facilities.*.name' => ['required','string','max:250'],
            'analisis_perjalanan.*.facilities.*.source' => ['required','string','max:250'],
            'analisis_perjalanan.*.facilities.*.km' => ['nullable','numeric','min:0','max:21000'],
            'analisis_perjalanan.*.facilities.*.selected' => ['required','boolean'],
            'analisis_perjalanan.*.references' => ['sometimes','array','max:5'],
            'analisis_perjalanan.*.references.*' => ['array:service,detail'],
            'analisis_perjalanan.*.references.*.service' => ['required','string','max:100'],
            'analisis_perjalanan.*.references.*.detail' => ['required','string','max:4000'],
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
            'Jumlah per tujuan dihitung satu kali per entri, bukan per moda; bukan total potensi asal atau realisasi pengiriman.'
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
            'AKUMULASI JUMLAH KOMODITAS PER TUJUAN DAN SATUAN'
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

        // IAS V68B: latest final origin potential, independent of destination quantities.
        $rows[] = [];
        $tambahJudul(['POTENSI DAERAH ASAL TERBARU']);
        $rows[] = ['Dasar data', 'Pengajuan Verifikasi Final dengan ID terbesar per daerah asal dan ID komoditas; tidak dijumlahkan per tujuan atau moda.'];
        $rows[] = ['Cakupan', 'Daerah asal dari hubungan yang diekspor; potensi terkini tidak dibatasi periode pengajuan hubungan.'];
        $rows[] = ['Hak akses', 'Potensi dari laporan yang tidak dapat diakses tidak ditampilkan.'];
        $tambahJudul(['No', 'Daerah asal', 'Komoditas', 'Sektor', 'Jumlah potensi', 'Satuan', 'ID laporan sumber', 'Valid untuk penjumlahan']);

        $potensi = collect();
        if ($asal !== []) {
            $queryPotensi = \App\Services\PotensiKomoditasService::terbaru()
                ->join('master_sektor as ps', 'ps.id_sektor', '=', 'k.id_sektor')
                ->addSelect('ps.nama_sektor as sektor_potensi')
                ->whereIn('asal.id_kab_kota', array_keys($asal));

            // Do not expose a newer report outside the current account's final scope.
            $user = $request->user();
            if (!$user->isSuperAdmin() && !$user->isIntram()) {
                $izin = [];
                foreach (KonektivitasRegional::hubungan($user) as $h) {
                    if (isset($asal[(int) $h['asal']->id_kab_kota])) {
                        $izin[(int) $h['id_rute_subsidi']] = true;
                    }
                }
                $queryPotensi->whereIn('p.id_rute_subsidi', array_keys($izin));
            }

            $potensi = $queryPotensi->orderBy('asal.nama_kab_kota')
                ->orderBy('k.nama_komoditas')->get()
                ->filter(fn ($p) => $this->cocokKomoditas([
                    'nama' => $p->nama_komoditas,
                    'sektor' => $p->sektor_potensi,
                ], $sektor, $komoditas));
        }

        $namaAsalPotensi = [];
        foreach ($hasil as $h) {
            $namaAsalPotensi[(int) $h['asal']->id_kab_kota] = $this->namaWilayah($h['asal']);
        }
        $kelompokPotensi = [];
        $nomorPotensi = 0;
        foreach ($potensi->groupBy(fn ($p) => $p->id_kab_kota . ':' . $p->id_komoditas) as $groupPotensi) {
            $p = $groupPotensi->first();
            $unit = trim((string) $p->satuan_data);
            $jumlah = is_numeric($p->jumlah) && is_finite((float) $p->jumlah) ? (float) $p->jumlah : null;
            // Conflicting or duplicate source rows require data review, not arbitrary totals.
            $valid = $groupPotensi->count() === 1 && $jumlah !== null && $unit !== '';
            $rows[] = [++$nomorPotensi, $namaAsalPotensi[(int) $p->id_kab_kota] ?? $p->nama_kab_kota,
                $p->nama_komoditas, $p->sektor_potensi, $groupPotensi->count() === 1 ? $jumlah : null,
                $unit ?: 'Belum tersedia', (int) $p->id_rute_subsidi,
                $valid ? 'Ya' : ($groupPotensi->count() > 1 ? 'Tidak - entri ganda' : 'Tidak')];
            if (!$valid) { continue; }
            $key = json_encode([(int) $p->id_komoditas, $this->normalisasi($unit)], JSON_THROW_ON_ERROR);
            if (!isset($kelompokPotensi[$key])) {
                $kelompokPotensi[$key] = ['nama' => $p->nama_komoditas, 'sektor' => $p->sektor_potensi, 'satuan' => $unit, 'jumlah' => 0, 'asal' => []];
            }
            $kelompokPotensi[$key]['jumlah'] += $jumlah;
            $kelompokPotensi[$key]['asal'][(int) $p->id_kab_kota] = true;
        }
        if ($nomorPotensi === 0) {
            $rows[] = ['Belum ada potensi asal terbaru yang tersedia sesuai cakupan dan hak akses.'];
        }
        $rows[] = [];
        $tambahJudul(['TOTAL POTENSI DAERAH ASAL TERBARU PER SATUAN']);
        $tambahJudul(['No', 'Komoditas', 'Sektor', 'Satuan', 'Total potensi', 'Daerah asal unik']);
        $kelompokPotensi = array_values($kelompokPotensi);
        usort($kelompokPotensi, fn ($a, $b) => strnatcasecmp($a['nama'], $b['nama']) ?: strnatcasecmp($a['sektor'], $b['sektor']) ?: strnatcasecmp($a['satuan'], $b['satuan']));
        foreach ($kelompokPotensi as $i => $p) {
            $rows[] = [$i + 1, $p['nama'], $p['sektor'], $p['satuan'], $p['jumlah'], count($p['asal'])];
        }
        if ($kelompokPotensi === []) { $rows[] = ['Tidak ada potensi terukur dengan satuan valid.']; }

        // IAS V69: identify groups using authorized server relationships, not client names.
        $journeyGroups = [];
        $journeyById = [];
        foreach ($hasil as $h) {
            $key = json_encode([(int) $h['id_rute_subsidi'], (int) $h['asal']->id_kab_kota, (int) $h['tujuan']->id_kab_kota], JSON_THROW_ON_ERROR);
            $journeyGroups[$key][] = $h;
            $journeyById[(int) $h['id_hubungan']] = $key;
        }
        $snapshots = [];
        foreach ($data['analisis_perjalanan'] ?? [] as $snap) {
            $key = $journeyById[(int) $snap['id_hubungan']] ?? null;
            abort_if($key === null || isset($snapshots[$key]), 422, 'Cakupan snapshot analisis tidak valid.');
            $snapshots[$key] = $snap;
        }
        $rows[] = [];
        $tambahJudul(['ANALISIS PERJALANAN PER MODA']);
        $rows[] = ['Sumber analisis', 'Snapshot spasial dari sesi browser; bukan data operasional terverifikasi. Hubungan dan moda berasal dari server.'];
        $rows[] = ['Catatan jarak', 'Jarak tiap segmen adalah jarak geografis, bukan jarak tempuh. Hasil ORS dan referensi layanan tidak termasuk pada bagian ini.'];
        $rows[] = ['Cakupan moda', 'Analisis pasangan fasilitas mendukung Darat + satu moda utama (Laut, Udara, atau Kereta Api) yang ada dalam cakupan ekspor.'];
        $tambahJudul(['No', 'Nomor laporan', 'Daerah asal', 'Daerah tujuan', 'Moda', 'Fasilitas keberangkatan', 'Fasilitas kedatangan', 'Radius (km)', 'Metode pemilihan', 'Status analisis', 'Jarak geografis asal-tujuan (km)']);
        $segmentRows = [];
        $routingRows = [];
        $comparisonRows = [];
        $facilityRows = [];
        $referenceRows = [];
        $n = 0;
        foreach ($journeyGroups as $key => $group) {
            $h = $group[0];
            $a = $this->namaWilayah($h['asal']);
            $b = $this->namaWilayah($h['tujuan']);
            $modes = [];
            foreach ($group as $g) { $modes[(int) $g['id_moda']] = $g['nama_moda']; }
            ksort($modes);
            $modeText = implode(' + ', $modes);
            $main = array_diff(array_keys($modes), [1]);
            $supported = count($modes) === 2 && isset($modes[1]) && count(array_intersect($main, [2,3,4])) === 1;
            $snap = $supported ? ($snapshots[$key] ?? null) : null;
            $pair = $snap && $snap['status'] === 'pair' && !empty($snap['keberangkatan']) && !empty($snap['kedatangan']);
            $method = $pair ? (['manual'=>'Pilihan pengguna', 'screening'=>'Screening akses darat (sesi)', 'geografis'=>'Jarak geografis'][$snap['metode'] ?? ''] ?? 'Belum tersedia') : '-';
            $status = $pair ? 'Kandidat spasial; layanan belum terverifikasi' : ($snap && $snap['status'] === 'no_pair' ? 'Pasangan fasilitas belum ditemukan dalam radius analisis' : ($supported ? 'Snapshot analisis belum tersedia' : (count($modes) === 1 ? 'Moda tunggal; analisis lintasan belum disertakan' : 'Kombinasi moda belum didukung oleh analisis pasangan')));
            $rows[] = [++$n, $h['nomor_laporan'], $a, $b, $modeText, $pair ? $snap['keberangkatan'] : '-', $pair ? $snap['kedatangan'] : '-', $snap['radius'] ?? null, $method, $status, (float) $h['jarak']];
            if (!$pair) { continue; }
            // IAS V70B: browser reference snapshot only, never official operational verification.
            foreach ($snap['facilities'] ?? [] as $f) {
                $facilityRows[] = [$n,$h['nomor_laporan'],$a,$b,$f['side']==='asal'?'Asal':'Tujuan',$f['name'],$f['source'],isset($f['km'])?(float)$f['km']:null,$f['selected']?'Terpilih':'Kandidat'];
            }
            foreach ($snap['references'] ?? [] as $ref) {
                $referenceRows[] = [$n,$h['nomor_laporan'],$a,$b,$snap['keberangkatan'],$snap['kedatangan'],$ref['service'],$ref['detail']];
            }
            if (empty($snap['references'])) { $referenceRows[] = [$n,$h['nomor_laporan'],$a,$b,$snap['keberangkatan'],$snap['kedatangan'],'-','Referensi belum diperiksa.']; }
            // IAS V70A: session-only results associated with authorized journey group.
            $legs = [];
            foreach ($snap['routing'] ?? [] as $leg) {
                abort_if(isset($legs[$leg['leg']]), 422, 'Segmen akses duplikat.');
                $legs[$leg['leg']] = $leg;
            }
            $passed = 0; $totalKm = 0; $totalMinutes = 0; $validMinutes = 0;
            foreach (['first','last'] as $legKey) {
                $leg = $legs[$legKey] ?? ['status'=>'missing'];
                $status = $leg['status'];
                $usable = in_array($status, ['passed','review'], true);
                $km = $usable && isset($leg['km']) ? (float) $leg['km'] : null;
                $minutes = $usable && isset($leg['minutes']) ? (float) $leg['minutes'] : null;
                if ($status === 'passed' && $km !== null) { $passed++; $totalKm += $km; if ($minutes !== null) { $totalMinutes += $minutes; $validMinutes++; } }
                $label = ['pending'=>'Sedang dihitung','missing'=>'Belum dihitung','expired'=>'Hasil sebelumnya; perlu diperiksa kembali','failed'=>'Gagal','passed'=>'Lolos screening','review'=>'Perlu evaluasi'][$status];
                $routingRows[] = [$n,$h['nomor_laporan'],$a,$b,$legKey==='first'?'Keberangkatan':'Kedatangan',$legKey==='first'?$a:$snap['kedatangan'],$legKey==='first'?$snap['keberangkatan']:$b,$km,$minutes === null ? null : round($minutes, 2),$label,$leg['note'] ?? 'Belum dihitung.'];
            }
            $routingRows[] = [$n,$h['nomor_laporan'],$a,$b,'Total akses darat', $snap['keberangkatan'],$snap['kedatangan'],$passed===2?$totalKm:null,$passed===2&&$validMinutes===2?round($totalMinutes, 2):null,$passed.'/2 akses lolos screening','Bukan total perjalanan multimoda.'];
            $comparisonRows[] = [$n,$h['nomor_laporan'],$a,$b,null,null,null,null,$snap['comparison_note'] ?? 'Belum dibandingkan.'];
            foreach ($snap['comparison'] ?? [] as $i => $c) {
                $comparisonRows[] = [$n,$h['nomor_laporan'],$a,$b,$i+1,$c['a'],$c['b'],(float)$c['km'],'Hasil perbandingan sesi; bukan verifikasi layanan atau jaminan hasil terkini.'];
            }
            $mainName = $modes[reset($main)];
            foreach ([
                ['Akses keberangkatan', $modes[1], $a, $snap['keberangkatan'], $snap['akses_awal'] ?? null],
                ['Moda utama', $mainName, $snap['keberangkatan'], $snap['kedatangan'], $snap['utama'] ?? null],
                ['Akses kedatangan', $modes[1], $snap['kedatangan'], $b, $snap['akses_akhir'] ?? null],
            ] as $i => $seg) {
                $segmentRows[] = [$n, $h['nomor_laporan'], $a, $b, $i+1, $seg[0], $seg[1], $seg[2], $seg[3], $seg[4] === null ? null : (float) $seg[4], 'Jarak geografis; bukan jarak tempuh'];
            }
        }
        if ($journeyGroups === []) { $rows[] = ['Tidak ada hubungan sesuai cakupan aktif.']; }
        $rows[] = [];
        $tambahJudul(['RINCIAN SEGMEN PERJALANAN MULTIMODA']);
        $tambahJudul(['No analisis', 'Nomor laporan', 'Daerah asal', 'Daerah tujuan', 'Urutan', 'Jenis segmen', 'Moda', 'Dari', 'Ke', 'Jarak geografis (km)', 'Keterangan']);
        foreach ($segmentRows as $segmentRow) { $rows[] = $segmentRow; }
        if ($segmentRows === []) { $rows[] = ['Belum tersedia segmen perjalanan yang dapat disertakan.']; }

        $rows[] = [];
        $tambahJudul(['ROUTING AKSES DARAT - ORS']);
        $rows[] = ['Sumber','Snapshot hasil routing sesi browser; estimasi mobil, bukan kelayakan angkutan barang. Tidak ada permintaan ORS baru saat ekspor.'];
        $rows[] = ['Catatan','Total hanya bila kedua akses memiliki hasil sesi yang masih berlaku dan lolos screening.'];
        $tambahJudul(['No analisis','Nomor laporan','Daerah asal','Daerah tujuan','Segmen','Dari','Ke','Jarak ORS (km)','Durasi (menit)','Status','Catatan sesi']);
        foreach ($routingRows as $row) { $rows[] = $row; }
        if (!$routingRows) { $rows[] = ['Belum tersedia analisis akses darat multimoda.']; }
        $rows[] = [];
        $tambahJudul(['PERBANDINGAN KANDIDAT AKSES DARAT']);
        $rows[] = ['Catatan','Hasil perbandingan sebelumnya di sesi ini; urutan berdasarkan total akses darat, bukan jarak perjalanan total atau kelayakan operasional.'];
        $tambahJudul(['No analisis','Nomor laporan','Daerah asal','Daerah tujuan','Peringkat','Fasilitas keberangkatan','Fasilitas kedatangan','Total akses ORS (km)','Keterangan']);
        foreach ($comparisonRows as $row) { $rows[] = $row; }
        if (!$comparisonRows) { $rows[] = ['Belum tersedia perbandingan kandidat.']; }

        $rows[] = [];
        $tambahJudul(['FASILITAS KANDIDAT ANALISIS MULTIMODA']);
        $rows[] = ['Catatan','Fasilitas dari pasangan terpilih dan maksimal sembilan pasangan kandidat spasial; bukan seluruh fasilitas dalam radius. Jarak geografis, bukan jarak tempuh.'];
        $tambahJudul(['No analisis','Nomor laporan','Daerah asal','Daerah tujuan','Sisi','Fasilitas','Sumber fasilitas','Jarak geografis (km)','Status pasangan']);
        foreach ($facilityRows as $row) { $rows[] = $row; }
        if (!$facilityRows) { $rows[] = ['Belum tersedia fasilitas kandidat.']; }
        $rows[] = [];
        $tambahJudul(['REFERENSI LAYANAN TRANSPORTASI']);
        $rows[] = ['Catatan','Snapshot referensi sesi browser; kecocokan indikatif, bukan jadwal, kapasitas atau layanan operasional terverifikasi. Referensi historis 2025 bukan bukti layanan 2026.'];
        $tambahJudul(['No analisis','Nomor laporan','Daerah asal','Daerah tujuan','Fasilitas keberangkatan','Fasilitas kedatangan','Jenis referensi','Hasil pemeriksaan dan alternatif']);
        foreach ($referenceRows as $row) { $rows[] = $row; }
        if (!$referenceRows) { $rows[] = ['Belum tersedia referensi.']; }

        abort_if(
            count($rows) > 1048575,
            422,
            'Data melebihi kapasitas satu sheet Excel.'
        );

        if (($data['format_laporan'] ?? 'xlsx') === 'pdf') {
            return $this->pdfReport($rows, $bold, $data['peta_jpeg'] ?? null);
        }

        // IAS V71A: print consumes the same authorized rows as Excel.
        if (($data['format_laporan'] ?? 'xlsx') === 'print') {
            abort_if(count($rows) > 20000, 422, 'Laporan cetak melebihi 20.000 baris. Persempit filter.');
            return response()->json([
                'rows' => $rows,
                'bold' => $bold,
            ])->header('Cache-Control', 'private, no-store');
        }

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