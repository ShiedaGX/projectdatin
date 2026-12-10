<?php

namespace App\Services;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Pagination\LengthAwarePaginator;

class ReferensiJdihService
{
    private const DATASETS = [
        'terminal-a' => ['darat', 'Terminal Penumpang Tipe A', 'referensi-angkutan-jalan/terminal-tipe-a.json', 'terminals', ['no'=>'No. dokumen','name'=>'Nama terminal','province'=>'Provinsi','kabupaten_kota'=>'Kabupaten/Kota','latitude'=>'Lintang dokumen','longitude'=>'Bujur dokumen','coordinate_check'=>'Audit koordinat','source'=>'Regulasi','source_no'=>'No. lampiran','page'=>'Halaman','regulatory_note'=>'Catatan regulasi','matched_name'=>'Pasangan fasilitas','matched_id'=>'ID fasilitas','distance_km'=>'Selisih (km)','matching_status'=>'Status pencocokan','matching_method'=>'Metode','matching_note_row'=>'Catatan pencocokan']],
        'jalan-perintis-2026' => ['darat', 'Trayek Angkutan Jalan Perintis 2026', 'referensi-angkutan-jalan/perintis-jalan-2026.json', 'routes', ['no'=>'No. dokumen','province'=>'Provinsi dokumen','region'=>'Subwilayah','route_name'=>'Trayek yang dilayani','distance_km_pp'=>'Jarak (km PP)','page'=>'Halaman','transcription_status'=>'Audit transkripsi']],
        'penyeberangan-perintis-2026' => ['darat', 'Lintas Angkutan Penyeberangan Perintis 2026', 'referensi-angkutan-jalan/perintis-penyeberangan-2026.json', 'routes', ['no'=>'No. dokumen','province'=>'Kelompok provinsi','route_name'=>'Nama lintas','distance_mil'=>'Jarak (mil dokumen)','target_trip'=>'Target trip 2026','page'=>'Halaman']],
        'damri-2025' => ['darat', 'Penugasan DAMRI 2025', 'referensi-angkutan-jalan/penugasan-damri-2025.json', 'assignments', ['operator'=>'Operator','service'=>'Layanan','coverage'=>'Cakupan','period'=>'Periode','route_status'=>'Lintasan','source'=>'Regulasi','page'=>'Halaman']],
        'perintis' => ['pelayaran', 'Trayek Kapal Perintis 2026', 'referensi-pelayaran/perintis-2026.json', 'routes', ['code'=>'Kode trayek','province'=>'Provinsi','base'=>'Pangkalan','stops'=>'Lintasan','total_nm_reported'=>'Jarak dokumen (NM)','voyage_days'=>'Hari pelayaran','target_frequency'=>'Target frekuensi','page'=>'Halaman']],
        'penempatan' => ['pelayaran', 'Penempatan Kapal Perintis 2026', 'referensi-pelayaran/penempatan-kapal-perintis-2026.json', 'assignments', ['code'=>'Kode trayek','scheme'=>'Skema','base'=>'Pangkalan','ship_name'=>'Nama kapal','vessel_size'=>'Ukuran / tipe kapal']],
        'rede' => ['pelayaran', 'Rede Transport 2026', 'referensi-pelayaran/rede-transport-2026.json', 'routes', ['code'=>'Kode trayek','variant'=>'Varian','base'=>'Pangkalan','ship'=>'Kapal','stops'=>'Lintasan','total_nm'=>'Jarak (NM)','page'=>'Halaman']],
        'tol-laut' => ['pelayaran', 'Tol Laut 2025', 'referensi-pelayaran/tol-laut-2025.json', 'routes', ['code'=>'Kode trayek','base'=>'Pangkalan','stops'=>'Lintasan','total_nm_reported'=>'Jarak dokumen (NM)','note'=>'Catatan','page'=>'Halaman']],
        'ternak' => ['pelayaran', 'Angkutan Ternak 2025', 'referensi-pelayaran/angkutan-ternak-2025.json', 'routes', ['code'=>'Kode trayek','base'=>'Pangkalan','stops'=>'Lintasan','total_nm_reported'=>'Jarak dokumen (NM)','note'=>'Catatan','page'=>'Halaman']],
        'udara' => ['penerbangan', 'Referensi Penerbangan 2026', 'referensi-penerbangan/referensi-penerbangan-2026.json', 'routes', ['region'=>'Regional','origin'=>'Asal','destination'=>'Tujuan','service'=>'Layanan','frequency'=>'Frekuensi','target'=>'Target','source'=>'Regulasi','page'=>'Halaman']],
        'ka' => ['perkeretaapian', 'Kereta Api Perintis 2025', 'referensi-perkeretaapian/referensi-ka-perintis-2025.json', 'routes', ['service'=>'Nama layanan','stops'=>'Lintasan','distance_km'=>'Jarak (km)','tariff_rp'=>'Tarif dokumen (Rp)','note'=>'Catatan','page'=>'Halaman']],
    ];

    public static function definition(string $key): array
    {
        abort_unless(isset(self::DATASETS[$key]), 404);
        return self::DATASETS[$key];
    }

    public function data(Request $request, ?User $user = null): array
    {
        $modaMap = [
            1 => 'darat',
            2 => 'pelayaran',
            3 => 'penerbangan',
            4 => 'perkeretaapian',
        ];

        $isAdmin = $user && $user->isSuperAdmin();
        $isIntram = $user && $user->isIntram();
        $isModa = $user && $user->isModa();

        if ($user !== null) {
            abort_unless(
                $isAdmin || $isIntram ||
                ($isModa && isset($modaMap[(int) $user->id_moda])),
                403
            );
        }

        $lockedModa = $isModa
            ? $modaMap[(int) $user->id_moda]
            : null;

        $moda = $lockedModa ?? $request->query('moda', 'pelayaran');

        if (!in_array($moda, [
            'darat',
            'pelayaran',
            'penerbangan',
            'perkeretaapian'
        ], true)) {
            $moda = 'pelayaran';
        }

        $options = array_filter(
            self::DATASETS,
            fn ($d) => $d[0] === $moda
        );

        $key = $request->query('dataset');
        if (!is_string($key) || !isset($options[$key])) {
            $key = array_key_first($options);
        }
        [, $title, $file, $root, $columns] = $options[$key];
        $search = $request->query('cari', '');
        $search = is_string($search) ? mb_substr(trim($search), 0, 200) : '';
        $meta = [];
        $rows = [];
        $error = null;
        try {
            $path = public_path('data/' . $file);
            if (!is_readable($path)) {
                throw new \RuntimeException('Dataset tidak dapat dibaca.');
            }
            $meta = json_decode(file_get_contents($path), true, 512, JSON_THROW_ON_ERROR);
            if (!is_array($meta) || !isset($meta[$root]) || !is_array($meta[$root])) {
                throw new \RuntimeException('Struktur dataset tidak sesuai.');
            }
            $rows = $meta[$root];
            foreach ($rows as $i => &$row) {
                $row['_jdih_key'] = JdihReferenceChanges::key($row, $i);
            }
            unset($row);
            unset($meta[$root]);
            if ($key === 'terminal-a') {
                $snapshotPath = storage_path('app/terminal-matching.json');
                $snapshot = is_readable($snapshotPath) ? json_decode(file_get_contents($snapshotPath), true) : [];
                $index = array_column($snapshot['matches'] ?? [], null, 'no');
                foreach ($rows as &$row) {
                    $match = $index[$row['no']] ?? null;
                    if ($match !== null) {
                        unset($match['no']);
                        $row = array_merge($row, $match);
                    }
                }
                unset($row);
                $meta['matching_note'] = $index ? 'Snapshot audit lokal 10 Desember 2026; bukan verifikasi operasional. ID pasangan mengacu database saat audit.' : 'Snapshot audit lokal belum tersedia.';
            }
        } catch (\Throwable $e) {
            report($e);
            $error = 'Dataset tidak dapat dimuat. Hubungi administrator.';
            $meta = [];
        }
        if (!$error) {
            $rows = app(JdihReferenceChanges::class)->overlay($key, $rows);
        }
        $total = count($rows);
        $matchingLabels = self::matchingLabels();
        $matchingFilter = $request->query('status_pencocokan', '');
        $matchingFilter = $key === 'terminal-a' && is_string($matchingFilter) && isset($matchingLabels[$matchingFilter]) ? $matchingFilter : '';
        if ($key === 'terminal-a') {
            $summary = array_fill_keys(array_keys($matchingLabels), 0);
            foreach ($rows as &$row) {
                $status = $row['matching_status'] ?? 'BELUM_DIAUDIT';
                $row['matching_status'] = isset($matchingLabels[$status]) ? $status : 'BELUM_DIAUDIT';
                $summary[$row['matching_status']]++;
            }
            unset($row);
            $meta['terminal_matching_summary'] = $summary;
            if ($matchingFilter !== '') {
                $rows = array_values(array_filter($rows, fn ($row) => $row['matching_status'] === $matchingFilter));
            }
        }
        $rows = array_values(array_filter($rows, function ($row) use ($search, $columns) {
            if (!is_array($row)) {
                return false;
            }
            if ($search === '') {
                return true;
            }
            $values = array_map(fn ($key) => self::format($row[$key] ?? null, $key), array_keys($columns));
            return mb_stripos(implode(' ', $values), $search) !== false;
        }));
        $perPage = 20;
        $page = max(1, min(LengthAwarePaginator::resolveCurrentPage(), max(1, (int) ceil(count($rows) / $perPage))));
        $records = new LengthAwarePaginator(array_slice($rows, ($page - 1) * $perPage, $perPage), count($rows), $perPage, $page, ['path' => route('fasilitas.index'), 'query' => ['tab'=>'jdih','moda'=>$moda,'dataset'=>$key,'cari'=>$search] + ($key === 'terminal-a' && $matchingFilter !== '' ? ['status_pencocokan'=>$matchingFilter] : [])]);
        return compact('moda', 'options', 'key', 'title', 'columns', 'meta', 'total', 'records', 'search', 'error', 'file', 'matchingFilter', 'matchingLabels');
    }

    public static function matchingLabels(): array
    {
        return [
            'COCOK_KUAT_INDIKATIF' => 'Cocok kuat indikatif',
            'KOORDINAT_PERLU_VERIFIKASI' => 'Koordinat perlu verifikasi',
            'PERLU_VERIFIKASI' => 'Jarak perlu verifikasi',
            'KONFLIK_KOORDINAT' => 'Konflik koordinat',
            'BELUM_DITEMUKAN' => 'Belum ada pasangan Kemenhub',
            'BELUM_DIAUDIT' => 'Belum diaudit',
            'AMBIGU' => 'Kandidat ambigu',
            'WILAYAH_PERLU_VERIFIKASI' => 'Wilayah perlu verifikasi',
        ];
    }

    public static function format($value, string $key = ''): string
    {
        if ($value === null || $value === '') {
            return '-';
        }
        if ($key === 'matching_status' && is_string($value)) {
            return self::matchingLabels()[$value] ?? $value;
        }
        if ($key === 'stops' && is_array($value)) {
            return implode(' > ', array_map(fn ($stop) => is_array($stop) ? (string) ($stop['nama'] ?? '-') : (string) $stop, $value));
        }
        if ($key === 'tariff_rp' && is_numeric($value)) {
            return number_format((float) $value, 0, ',', '.');
        }
        if ($key === 'scheme' && is_string($value)) {
            return str_replace('_', ' ', $value);
        }
        return is_scalar($value) ? (string) $value : '-';
    }
}
