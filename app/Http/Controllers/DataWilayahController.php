<?php

namespace App\Http\Controllers;

use App\Models\DataPemda;
use App\Models\DokumenPengajuan;
use App\Models\RuteSubsidi;
use App\Models\RuteSubsidiModa;
use App\Models\User;
use App\Models\Wilayah;
use App\Support\ChrHistoris;
use App\Support\StatusPengajuan;
use App\Support\XlsxExporter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;

class DataWilayahController extends Controller
{
    private const PER_HALAMAN = 8;

    private const KLASIFIKASI = [
        'prioritas-strategis' => 'Prioritas Strategis',
        'prioritas' => 'Prioritas',
        'strategis' => 'Strategis',
    ];

    /*
    |--------------------------------------------------------------------------
    | INDEX
    |--------------------------------------------------------------------------
    */

    public function index(Request $request)
    {
        $user = $request->user();

        $filter = $this->filter($request);

        $data = $this->query($filter, $user)
            ->paginate(self::PER_HALAMAN)
            ->withQueryString();

        $this->isiBaris($data, $user);

        return view('data-wilayah.index', [
            'data' => $data,
            'filter' => $filter,

            'wilayah' => Wilayah::orderBy(
                'nama_wilayah'
            )->get(),

            'klasifikasi' => self::KLASIFIKASI,

            'pilihanStatus' => $this->pilihanStatus($user),

            'halaman' => $this->nomorHalaman(
                $data->currentPage(),
                $data->lastPage()
            ),

            'adaFilter' => $filter['wilayah'] !== null
                || $filter['klasifikasi'] !== null
                || $filter['status'] !== null
                || $filter['q'] !== '',

            'lingkup' => $this->lingkup($user),
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | SHOW
    |--------------------------------------------------------------------------
    */

    public function show(Request $request, DataPemda $pemda)
    {
        $user = $request->user();

        abort_unless(
            DataPemda::terlihatOleh($user)
                ->whereKey($pemda->id_pemda)
                ->exists(),
            404
        );

        $pemda->load([
            'kabKota.provinsi',
            'kabKota.wilayah',
            'user',
            'permintaanRevisi.moda',
            'permintaanRevisi.peminta',
            'permintaanRevisi.tujuan.kabKota',
        ]);

        $query = $pemda->ruteSubsidi();

        if ($user->isModa()) {
            abort_if($user->id_moda === null, 404);

            $query->untukModa(
                (int) $user->id_moda
            );
        }

        $laporan = $query
            ->with($this->relasiLaporan(true))
            ->orderByDesc('id_rute_subsidi')
            ->get();

        // Data Wilayah hanya menampilkan laporan yang masih tersedia.
        abort_if($laporan->isEmpty(), 404);

        $idPengajuan = $request->query('pengajuan');

        if ($idPengajuan !== null) {
            abort_unless(
                is_scalar($idPengajuan)
                    && ctype_digit((string) $idPengajuan)
                    && (int) $idPengajuan > 0,
                404
            );

            $ruteAsli = $laporan->firstWhere(
                'id_rute_subsidi',
                (int) $idPengajuan
            );

            abort_unless($ruteAsli, 404);
        } else {
            $ruteAsli = $laporan->first();
        }

        if ($user->isModa()) {
            $pemda->setRelation(
                'permintaanRevisi',
                collect()
            );
        }

        $rute = $ruteAsli
            ? $this->tampilanLaporan($ruteAsli, $user)
            : null;

        $laporanTampilan = $laporan->map(
            fn ($item) => $this->tampilanLaporan(
                $item,
                $user
            )
        );

        $pemda->setRelation(
            'ruteSubsidi',
            $laporanTampilan
        );

        $revisi = $ruteAsli
            ? $pemda->permintaan_terbuka
                ->where(
                    'id_rute_asal',
                    $ruteAsli->id_rute_subsidi
                )
                ->values()
            : collect();

        $modaLaporan = $rute
            ? $rute->ruteModa
            : collect();

        $chrAktif = collect();

        $chrHistoris = collect();

        foreach ($modaLaporan as $rm) {
            $aktif = $rm->chr_terbaru;

            if (
                $aktif
                && $aktif->bisaDiaksesOleh($user)
            ) {
                $chrAktif->push($aktif);
            }

            foreach ($rm->pengajuanSurat as $chr) {
                if (
                    $chr->historis
                    && $chr->bisaDiaksesOleh($user)
                ) {
                    $chrHistoris->push($chr);
                }
            }
        }

        $chrHistoris = $chrHistoris
            ->sortByDesc('id_pengajuan_surat')
            ->values();

        /*
        |--------------------------------------------------------------------------
        | SNAPSHOT HISTORIS CHR SESUAI HAK AKSES
        |--------------------------------------------------------------------------
        */

        $daftarSnapshotChr = $chrAktif
            ->concat($chrHistoris);

        /*
         * Kompatibilitas laporan single moda lama.
         */

        if (
            $rute
            && $modaLaporan->isEmpty()
        ) {
            $chrLama = $rute->chr_terbaru;

            if (
                $chrLama
                && $chrLama->bisaDiaksesOleh($user)
            ) {
                $daftarSnapshotChr->push(
                    $chrLama
                );
            }
        }

        $snapshotWilayah = $daftarSnapshotChr
            ->unique('id_pengajuan_surat')
            ->filter(
                fn ($chr) =>
                    $chr->bisaDiaksesOleh($user)
            )
            ->map(function ($chr) use ($user) {
                $historis = ChrHistoris::baca(
                    $chr,
                    $user
                );

                if (
                    ($historis['status'] ?? '')
                        === ChrHistoris::DITOLAK
                ) {
                    return null;
                }

                /*
                 * Metadata dokumen Pemda belum
                 * disertakan dalam tampilan snapshot.
                 */

                if (is_array($historis['data'] ?? null)) {
                    unset(
                        $historis['data']['dokumen_pemda']
                    );
                }

                return [
                    'id' => (int)
                        $chr->id_pengajuan_surat,

                    'nomor' => $chr->nomor,

                    'moda' => $chr->moda?->nama_moda
                        ?? '-',

                    'siklus' => (int)
                        $chr->siklus_review,

                    'status' => $chr->status,

                    'historis' => $historis,
                ];
            })
            ->filter()
            ->sortByDesc('id')
            ->values();

        $rekomendasiAktif = $ruteAsli
            ? $ruteAsli->srt_aktif
            : null;

        $statusInduk = StatusPengajuan::normalisasi(
            $ruteAsli?->status_pengajuan
        );

        $statusTampilan = $rute
            ? StatusPengajuan::normalisasi(
                $rute->status_pengajuan
            )
            : $pemda->status_label;

        return view('data-wilayah.show', [
            'pemda' => $pemda,

            'rute' => $rute,

            'bisaUnduh' => $ruteAsli
                ? $pemda->dokumenLaporanBisaDiunduhOleh(
                    $user,
                    $ruteAsli
                )
                : false,

            'modaLaporan' => $modaLaporan,

            'namaModaLaporan' => $rute
                ? $this->namaModa($rute)
                : '-',

            'statusInduk' => $statusInduk,

            'statusTampilan' => $statusTampilan,

            'chrAktif' => $chrAktif,

            'chrHistoris' => $chrHistoris,

            'snapshotWilayah' => $snapshotWilayah,

            'rekomendasiAktif' => $rekomendasiAktif,

            'revisiLaporan' => $revisi,

            'jumlahModa' => $modaLaporan->count(),

            'jumlahTujuan' => $rute
                ? $rute->detailTujuan->count()
                : 0,

            'isUserModa' => $user->isModa(),
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | RELASI LAPORAN
    |--------------------------------------------------------------------------
    */

    private function relasiLaporan(
        bool $lengkap = false
    ): array {
        $relasi = [
            'moda',
            'ruteModa.moda',
            'detailTujuan.kabKota',
            'detailTujuan.tujuanModa.ruteModa.moda',
            'ruteModa.tujuanModa.tujuan.kabKota',
            'tujuanModa.ruteModa.moda',
            'tujuan',
        ];

        if ($lengkap) {
            $relasi = array_merge($relasi, [
                'dokumen',
                'verifikasi.verifikator',
                'verifikasi.ruteModa.moda',

                'pengajuanSurat.dokumen',
                'pengajuanSurat.ruteModa',
                'pengajuanSurat.snapshot',
                'pengajuanSurat.moda',

                'ruteModa.pengajuanSurat.dokumen',
                'ruteModa.pengajuanSurat.ruteModa',
                'ruteModa.pengajuanSurat.snapshot',
                'ruteModa.pengajuanSurat.moda',

                'rekomendasi',
                'rekomendasiInduk',
                'rekomendasiAktif',

                'detailKomoditasTujuan',
            ]);
        }

        return $relasi;
    }

    /*
    |--------------------------------------------------------------------------
    | PROYEKSI LAPORAN SESUAI HAK AKSES
    |--------------------------------------------------------------------------
    |
    | Objek hasil clone hanya digunakan untuk tampilan.
    | Jangan melakukan save() atau update() pada objek ini.
    |
    */

    private function tampilanLaporan(
        RuteSubsidi $rute,
        User $user
    ): RuteSubsidi {
        $hasil = clone $rute;

        if (!$user->isModa()) {
            return $hasil;
        }

        abort_if($user->id_moda === null, 404);

        $idModa = (int) $user->id_moda;

        $relasiModa = $rute->ruteModa
            ->firstWhere('id_moda', $idModa);

        /*
         * Kompatibilitas laporan single moda lama.
         */

        if (!$relasiModa) {
            abort_unless(
                !$rute->is_multimoda
                    && $rute->ruteModa->isEmpty()
                    && (int) $rute->id_moda === $idModa,
                404
            );

            return $hasil;
        }

        $idRelasi = (int)
            $relasiModa->id_rute_subsidi_moda;

        $hasil->setAttribute(
            'id_moda',
            $idModa
        );

        $hasil->setAttribute(
            'status_pengajuan',
            $relasiModa->status_pengajuan
        );

        $hasil->setRelation(
            'moda',
            $relasiModa->moda
        );

        $hasil->setRelation(
            'ruteModa',
            $rute->ruteModa
                ->where(
                    'id_rute_subsidi_moda',
                    $idRelasi
                )
                ->values()
        );

        if ($hasil->relationLoaded('daftarModa')) {
            $hasil->unsetRelation('daftarModa');
        }

        /*
         * Ambil tujuan sesuai moda pengguna.
         */

        $idTujuan = $relasiModa->tujuanModa
            ->pluck('id_rute_subsidi_tujuan')
            ->map(fn ($id) => (int) $id)
            ->all();

        $detailTujuan = $rute->detailTujuan
            ->filter(
                fn ($t) => in_array(
                    (int) $t->id_rute_subsidi_tujuan,
                    $idTujuan,
                    true
                )
            )
            ->map(function ($t) use ($idRelasi) {
                $tujuan = clone $t;

                $tujuan->setRelation(
                    'tujuanModa',
                    $t->tujuanModa
                        ->where(
                            'id_rute_subsidi_moda',
                            $idRelasi
                        )
                        ->values()
                );

                return $tujuan;
            })
            ->values();

        $idKabKota = $detailTujuan
            ->pluck('id_kab_kota_tujuan')
            ->map(fn ($id) => (int) $id)
            ->unique()
            ->values()
            ->all();

        $hasil->setRelation(
            'detailTujuan',
            $detailTujuan
        );

        $hasil->setRelation(
            'tujuan',
            $rute->tujuan
                ->filter(
                    fn ($t) => in_array(
                        (int) $t->id_kab_kota,
                        $idKabKota,
                        true
                    )
                )
                ->values()
        );

        $hasil->setRelation(
            'tujuanModa',
            $rute->tujuanModa
                ->where(
                    'id_rute_subsidi_moda',
                    $idRelasi
                )
                ->values()
        );

        /*
         * Urutan tujuan konsisten pada index,
         * detail, dan export Excel.
         */

        $hasil->setAttribute(
            'kebutuhan_konektivitas',
            $detailTujuan
                ->map(
                    fn ($t) =>
                        $t->kabKota?->nama_kab_kota
                )
                ->filter()
                ->unique()
                ->sort(SORT_NATURAL | SORT_FLAG_CASE)
                ->values()
                ->implode(', ')
        );

        if (
            $rute->relationLoaded(
                'detailKomoditasTujuan'
            )
        ) {
            $hasil->setRelation(
                'detailKomoditasTujuan',
                $rute->detailKomoditasTujuan
                    ->filter(
                        fn ($k) => in_array(
                            (int) $k->id_kab_kota_tujuan,
                            $idKabKota,
                            true
                        )
                    )
                    ->values()
            );
        }

        /*
         * Riwayat verifikasi sesuai moda pengguna.
         */

        if ($rute->relationLoaded('verifikasi')) {
            $hasil->setRelation(
                'verifikasi',
                $rute->verifikasi
                    ->where(
                        'id_rute_subsidi_moda',
                        $idRelasi
                    )
                    ->values()
            );
        }

        /*
         * CHR sesuai relasi moda pengguna.
         */

        if (
            $rute->relationLoaded('pengajuanSurat')
        ) {
            $hasil->setRelation(
                'pengajuanSurat',
                $rute->pengajuanSurat
                    ->where(
                        'id_rute_subsidi_moda',
                        $idRelasi
                    )
                    ->filter(
                        fn ($chr) =>
                            $chr->bisaDiaksesOleh($user)
                    )
                    ->values()
            );
        }

        return $hasil;
    }

    /*
    |--------------------------------------------------------------------------
    | NAMA MODA
    |--------------------------------------------------------------------------
    */

    private function namaModa(
        RuteSubsidi $rute
    ): string {
        $nama = $rute->ruteModa
            ->map(fn ($rm) => $rm->moda?->nama_moda)
            ->filter()
            ->unique()
            ->values()
            ->implode(', ');

        if ($nama !== '') {
            return $nama;
        }

        if (!$rute->is_multimoda) {
            return $rute->moda?->nama_moda ?? '-';
        }

        return '-';
    }

    /*
    |--------------------------------------------------------------------------
    | EXPORT
    |--------------------------------------------------------------------------
    */

    public function export(Request $request)
    {
        if (!class_exists(\ZipArchive::class)) {
            return back()->with(
                'error',
                'Ekspor Excel membutuhkan ekstensi PHP "zip". Aktifkan extension=zip di php.ini lalu restart server.'
            );
        }

        $user = $request->user();

        $koleksi = $this->query(
            $this->filter($request),
            $user
        )->get();

        $this->isiBaris($koleksi, $user);

        $rows = [];
        $master = \App\Models\MasterKomoditas::with('sektor')->get()
            ->groupBy(fn ($k) => mb_strtolower(trim($k->nama_komoditas)));
        $format = static function ($nama, $jumlah, $satuan) {
            $angka = $jumlah === null ? 'jumlah belum tersedia' :
                (is_numeric($jumlah) ? rtrim(rtrim(number_format((float) $jumlah, 2, ',', '.'), '0'), ',') : (string) $jumlah);
            // Preserve integer trailing zeroes; trim only the decimal part.
            if ($jumlah !== null && is_numeric($jumlah)) {
                $angka = number_format((float) $jumlah, 2, ',', '.');
                $angka = rtrim(rtrim($angka, '0'), ',');
            }
            return trim($nama . ' ' . $angka . ' ' . ($satuan ?? ''));
        };
        foreach ($koleksi as $i => $b) {
            $r = $b->rute;
            if (!$r) continue;
            $asal = $r->kabKotaAsal ?? $b->pemda->kabKota;
            $namaAsal = $asal?->nama_lengkap ?? '-';
            $asalSektor = [];
            foreach ($r->potensiKomoditasAsal()->with(['komoditas.sektor','satuan'])->get() as $item) {
                $k = $item->komoditas;
                if (!$k) continue;
                $sektor = $k->sektor?->nama_sektor ?? 'Belum terpetakan';
                $asalSektor[$sektor][] = $format($k->nama_komoditas, $item->jumlah, $item->satuan?->nama_satuan);
            }
            $detail = $r->detailKomoditasTujuan()->get()->groupBy('id_kab_kota_tujuan');
            $tujuan = $r->detailTujuan->groupBy('id_kab_kota_tujuan');
            if ($tujuan->isEmpty() && !$r->is_multimoda && $r->kabKotaTujuan) {
                $tujuan = collect([$r->id_kab_kota_tujuan => collect()]);
            }
            $pertama = true;
            foreach ($tujuan as $id => $group) {
                $namaTujuan = ($group->first()?->kabKota ?? $r->kabKotaTujuan)?->nama_lengkap ?? '-';
                $moda = $group->flatMap(fn ($t) => $t->daftar_moda)->unique('id_moda')->sortBy('id_moda')->pluck('nama_moda')->implode(' + ');
                if ($moda === '' && !$r->is_multimoda) $moda = $b->namaModa;
                $tujuanSektor = [];
                $baru = $detail->get($id, collect());
                $items = $baru->isNotEmpty() ? $baru->map(fn ($x) => [$x->nama_komoditas, $x->jumlah ?? $x->berat, $x->satuan_data]) :
                    $group->map(fn ($x) => [$x->komoditas, $x->berat, $x->berat !== null ? 'Ton' : null]);
                foreach ($items as [$nama, $jumlah, $satuan]) {
                    if (trim((string) $nama) === '') continue;
                    $matches = $master->get(mb_strtolower(trim($nama)), collect())->unique('id_sektor');
                    $sektor = $matches->count() === 1 ? ($matches->first()->sektor?->nama_sektor ?? 'Belum terpetakan') : 'Belum terpetakan';
                    $tujuanSektor[$sektor][] = $format($nama, $jumlah, $satuan);
                }
                // Only actual destination sectors; when no commodity data, retain the pair.
                if (!$tujuanSektor) $tujuanSektor = ['Belum tersedia' => []];
                foreach ($tujuanSektor as $sektor => $values) {
                    $rows[] = [
                        $pertama ? $i + 1 : null,
                        $asal?->provinsi?->nama_provinsi ?? '-',
                        $asal?->wilayah?->nama_wilayah ?? '-',
                        $namaAsal, $r->klasifikasi_label, $r->keterangan_pemda,
                        $namaTujuan, $namaAsal . ' → ' . $namaTujuan, $sektor,
                        $sektor === 'Belum terpetakan' ? '-' : (implode('; ', $asalSektor[$sektor] ?? []) ?: '-'),
                        implode('; ', $values) ?: '-', $moda ?: '-',
                    ];
                    $pertama = false;
                }
            }
            if ($pertama) {
                foreach ($asalSektor ?: ['Belum tersedia' => []] as $sektor => $values) {
                    $rows[] = [$pertama ? $i + 1 : null, $asal?->provinsi?->nama_provinsi ?? '-', $asal?->wilayah?->nama_wilayah ?? '-', $namaAsal, $r->klasifikasi_label, $r->keterangan_pemda, '-', '-', $sektor, implode('; ', $values) ?: '-', '-', '-'];
                    $pertama = false;
                }
            }
        }

        $header = ['No', 'Provinsi', 'Wilayah', 'Asal Kab/Kota', 'Klasifikasi Wilayah', 'Keterangan', 'Tujuan', 'Pasangan', 'Potensi Daerah (Data Analisis)', 'Komoditas/Potensi Asal', 'Komoditas/Potensi Tujuan', 'Moda Transportasi'];
        $path = XlsxExporter::buat($header, $rows, 'Data Wilayah', [6,24,17,30,24,55,30,65,32,65,65,24]);

        return response()->download(
            $path,
            'data-wilayah-'
                . now()->format('Ymd-His')
                . '.xlsx',
            [
                'Content-Type' =>
                    'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            ]
        )->deleteFileAfterSend(true);
    }

    /*
    |--------------------------------------------------------------------------
    | DESTROY
    |--------------------------------------------------------------------------
    |
    | Aturan penghapusan dipusatkan pada
    | DataPemda::bisaDibatalkanOleh().
    |
    | Semua laporan diperiksa sebelum penghapusan
    | dilakukan.
    |
    */

    public function destroyAdmin(Request $request, DataPemda $pemda, int $rute)
    {
        abort_unless($request->user()?->isSuperAdmin(), 403);
        try {
            $nomor = app(\App\Services\HapusPengajuanAdmin::class)->hapus(
                $request->user(), (int) $pemda->id_pemda, $rute
            );
        } catch (HttpExceptionInterface | \Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            throw $e;
        } catch (\Throwable $e) {
            report($e);
            return back()->with('error', 'Pengajuan gagal dihapus. Periksa log sistem.');
        }

        return redirect()->route('data-wilayah.index')
            ->with('success', 'Pengajuan ' . $nomor . ' berhasil dihapus permanen. Data wilayah tetap tersimpan.');
    }

    public function destroy(
        Request $request,
        DataPemda $pemda
    ) {
        $user = $request->user();

        /*
         * Hanya Pemda pemilik yang diperbolehkan
         * mengajukan penghapusan.
         */

        abort_unless(
            $user
                && !$user->isSuperAdmin()
                && !$user->isIntram()
                && !$user->isModa()
                && $pemda->milikUser($user),
            403
        );

        $request->validate([
            'pengajuan' => [
                'nullable',
                'integer',
                'min:1',
            ],
        ]);

        $idRute = (int) $request->input(
            'pengajuan',
            0
        );

        $nama = $pemda->kabKota?->nama_kab_kota
            ?? 'Data wilayah';

        $folder = [];

        try {
            DB::transaction(function () use (
                $pemda,
                $user,
                $idRute,
                &$folder
            ) {
                /*
                 * Urutan penguncian:
                 *
                 * 1. Data Pemda.
                 * 2. Laporan induk.
                 * 3. Relasi moda.
                 * 4. Tujuan laporan.
                 */

                $p = DataPemda::query()
                    ->whereKey($pemda->id_pemda)
                    ->lockForUpdate()
                    ->firstOrFail();

                abort_unless(
                    $p->milikUser($user),
                    403
                );

                $query = $p->ruteSubsidi()
                    ->orderBy('id_rute_subsidi');

                if ($idRute) {
                    $query->whereKey($idRute);
                }

                $laporan = $query
                    ->lockForUpdate()
                    ->get();

                abort_if(
                    $laporan->isEmpty(),
                    404,
                    'Laporan tidak ditemukan.'
                );

                $idLaporan = $laporan->pluck(
                    'id_rute_subsidi'
                );

                /*
                 * Kunci seluruh relasi moda.
                 */

                $relasiModa = RuteSubsidiModa::query()
                    ->whereIn(
                        'id_rute_subsidi',
                        $idLaporan
                    )
                    ->orderBy('id_rute_subsidi_moda')
                    ->lockForUpdate()
                    ->get()
                    ->groupBy('id_rute_subsidi');

                /*
                 * Kunci tujuan untuk melindungi
                 * hubungan riwayat revisi.
                 */

                DB::table('rute_subsidi_tujuan')
                    ->whereIn(
                        'id_rute_subsidi',
                        $idLaporan
                    )
                    ->orderBy('id_rute_subsidi_tujuan')
                    ->lockForUpdate()
                    ->get();

                /*
                 * Periksa seluruh laporan sebelum
                 * satu pun laporan dihapus.
                 */

                foreach ($laporan as $rute) {
                    $rute->setRelation(
                        'ruteModa',
                        $relasiModa->get(
                            $rute->id_rute_subsidi,
                            collect()
                        )
                    );

                    abort_unless(
                        $p->bisaDibatalkanOleh(
                            $user,
                            $rute
                        ),
                        403,
                        'Laporan tidak dapat dihapus karena tidak memenuhi aturan penghapusan atau memiliki riwayat persetujuan, CHR, SRT, maupun revisi.'
                    );
                }

                /*
                 * Seluruh laporan telah memenuhi
                 * aturan penghapusan.
                 *
                 * Relasi anak dihapus mengikuti
                 * foreign key CASCADE database.
                 */

                foreach ($laporan as $rute) {
                    $folder[] =
                        "dokumen_pengajuan/{$rute->id_rute_subsidi}";

                    // Potensi komoditas asal menggunakan FK RESTRICT.
                    // Hapus hanya potensi milik laporan yang dibatalkan.
                    DB::table('rute_subsidi_potensi_komoditas')
                        ->where('id_rute_subsidi', $rute->id_rute_subsidi)
                        ->delete();

                    if (!$rute->delete()) {
                        throw new \RuntimeException(
                            'Gagal menghapus laporan '
                            . $rute->id_rute_subsidi
                        );
                    }
                }

                /*
                 * Lepaskan kepemilikan hanya jika
                 * tidak ada laporan yang tersisa.
                 *
                 * Data wilayah tidak ikut dihapus.
                 */

                if (
                    $p->ruteSubsidi()->count() === 0
                ) {
                    $p->update([
                        'id_user' => null,
                    ]);
                }
            });
        } catch (HttpExceptionInterface $e) {
            throw $e;
        } catch (\Throwable $e) {
            report($e);

            return back()->with(
                'error',
                'Pengajuan gagal dihapus. Silakan coba lagi atau hubungi administrator.'
            );
        }

        /*
         * Bersihkan file setelah transaksi terluar
         * berhasil commit.
         *
         * Jika masih terdapat transaksi luar,
         * pembersihan ditunda sampai commit.
         * Rollback tidak boleh menghapus file asli.
         */

        $bersihkanFolder = static function () use ($folder) {
            foreach (array_unique($folder) as $f) {
                try {
                    if (
                        !Storage::disk('local')
                            ->deleteDirectory($f)
                    ) {
                        report(new \RuntimeException(
                            'Gagal membersihkan folder: ' . $f
                        ));
                    }
                } catch (\Throwable $e) {
                    report($e);
                }
            }
        };

        if (DB::transactionLevel() > 0) {
            DB::afterCommit($bersihkanFolder);
        } else {
            $bersihkanFolder();
        }

        return redirect()
            ->route('data-wilayah.index')
            ->with(
                'success',
                'Pengajuan "' . $nama
                    . '" berhasil dihapus. Data wilayah tetap tersimpan.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | UNDUH DOKUMEN
    |--------------------------------------------------------------------------
    */

    public function unduh(
        Request $request,
        DokumenPengajuan $dokumen
    ) {
        $user = $request->user();

        abort_unless(
            $dokumen->bisaDiUnduhOleh($user),
            403
        );

        $disk = Storage::disk('local');

        abort_unless(
            $dokumen->path_file
                && $disk->exists($dokumen->path_file),
            404
        );

        return $request->boolean('lihat')
            ? $disk->response(
                $dokumen->path_file,
                $dokumen->nama_file
            )
            : $disk->download(
                $dokumen->path_file,
                $dokumen->nama_file
            );
    }

    /*
    |--------------------------------------------------------------------------
    | QUERY LAPORAN SESUAI HAK AKSES
    |--------------------------------------------------------------------------
    */

    private function queryLaporan(User $user)
    {
        $query = RuteSubsidi::query()
            ->whereIn(
                'rute_subsidi.id_pemda',
                DataPemda::query()
                    ->terlihatOleh($user)
                    ->select('data_pemda.id_pemda')
            );

        if ($user->isModa()) {
            if ($user->id_moda === null) {
                return $query->whereRaw('1 = 0');
            }

            $query->untukModa(
                (int) $user->id_moda
            );
        }

        return $query;
    }

    /*
    |--------------------------------------------------------------------------
    | SUBQUERY LAPORAN DAN STATUS
    |--------------------------------------------------------------------------
    */

    private function subqueryLaporan(User $user)
    {
        $query = $this->queryLaporan($user)
            ->select([
                'rute_subsidi.id_rute_subsidi',
                'rute_subsidi.id_pemda',
                'rute_subsidi.klasifikasi_pemda',
                'rute_subsidi.created_at',
            ]);

        if ($user->isModa()) {
            $query->leftJoin(
                'rute_subsidi_moda as rm',
                function ($join) use ($user) {
                    $join->on(
                        'rm.id_rute_subsidi',
                        '=',
                        'rute_subsidi.id_rute_subsidi'
                    )->where(
                        'rm.id_moda',
                        '=',
                        $user->id_moda ?? 0
                    );
                }
            );

            $query->selectRaw(
                'COALESCE(
                    rm.status_pengajuan,
                    rute_subsidi.status_pengajuan
                ) as status_tampilan'
            );
        } else {
            $query->addSelect(
                'rute_subsidi.status_pengajuan as status_tampilan'
            );
        }

        return $query;
    }

    /*
    |--------------------------------------------------------------------------
    | PILIHAN STATUS
    |--------------------------------------------------------------------------
    */

    private function nilaiStatus(User $user)
    {
        /*
         * Ambil status laporan sesuai lingkup akses.
         */

        $nilai = DB::query()
            ->fromSub(
                $this->subqueryLaporan($user),
                'laporan_status'
            )
            ->whereNotNull('status_tampilan')
            ->distinct()
            ->pluck('status_tampilan');

        return $nilai
            ->unique()
            ->values();
    }

    private function pilihanStatus(
        User $user
    ): array {
        return $this->nilaiStatus($user)
            ->map(
                fn ($status) =>
                    StatusPengajuan::normalisasi(
                        $status
                    )
            )
            ->filter(
                fn ($status) =>
                    trim((string) $status) !== ''
            )
            ->unique()
            ->sort()
            ->values()
            ->all();
    }

    /*
    |--------------------------------------------------------------------------
    | ISI BARIS
    |--------------------------------------------------------------------------
    */

    private function isiBaris(
        $koleksi,
        User $user
    ): void {
        $isPaginator = $koleksi instanceof
            \Illuminate\Contracts\Pagination\Paginator;

        $baris = $isPaginator
            ? $koleksi->getCollection()
            : $koleksi;

        $pemda = DataPemda::with([
            'kabKota.provinsi',
            'kabKota.wilayah',
            'permintaanRevisi.moda',
            'permintaanRevisi.tujuan.kabKota',
            'ruteSubsidi.ruteModa',
        ])
            ->whereIn(
                'id_pemda',
                $baris->pluck('id_pemda')->unique()
            )
            ->get()
            ->keyBy('id_pemda');

        $rute = $this->queryLaporan($user)
            ->with(
                $this->relasiLaporan()
            )
            ->whereIn(
                'rute_subsidi.id_rute_subsidi',
                $baris->pluck('id_rute')
                    ->filter()
                    ->unique()
            )
            ->get()
            ->keyBy('id_rute_subsidi');

        $hasil = $baris->map(
            function ($row) use (
                $pemda,
                $rute,
                $user
            ) {
                $p = clone $pemda[$row->id_pemda];

                $asli = $row->id_rute
                    ? ($rute[$row->id_rute] ?? null)
                    : null;

                $ru = $asli
                    ? $this->tampilanLaporan(
                        $asli,
                        $user
                    )
                    : null;

                if ($user->isModa()) {
                    $p->setRelation(
                        'permintaanRevisi',
                        collect()
                    );

                    $p->setRelation(
                        'ruteSubsidi',
                        $p->ruteSubsidi
                            ->filter(
                                fn ($item) =>
                                    $item->memilikiModa(
                                        (int) $user->id_moda
                                    )
                            )
                            ->values()
                    );
                }

                $status = StatusPengajuan::normalisasi(
                    $ru?->status_pengajuan
                );

                $revisi = $asli
                    ? $p->permintaan_terbuka
                        ->where(
                            'id_rute_asal',
                            $asli->id_rute_subsidi
                        )
                        ->values()
                    : collect();

                $jumlahTujuan = $ru
                    ? (
                        $ru->detailTujuan->isNotEmpty()
                            ? $ru->detailTujuan->count()
                            : $ru->jumlah_tujuan
                    )
                    : $p->jumlah_tujuan;

                return (object) [
                    'pemda' => $p,

                    'rute' => $ru,

                    'status' => $status,

                    'kelas' =>
                        StatusPengajuan::kelas(
                            $status
                        ),

                    'revisi' => $revisi,

                    'namaModa' => $ru
                        ? $this->namaModa($ru)
                        : '-',

                    'jumlahModa' => $ru
                        ? (
                            $ru->ruteModa->isNotEmpty()
                                ? $ru->ruteModa->count()
                                : ($ru->id_moda ? 1 : 0)
                        )
                        : 0,

                    'jumlahTujuan' => $jumlahTujuan,

                    'statusInduk' =>
                        StatusPengajuan::normalisasi(
                            $asli?->status_pengajuan
                        ),

                    'isMultimoda' =>
                        (bool) $asli?->is_multimoda,

                    /*
                     * Gunakan aturan yang sama dengan
                     * controller destroy.
                     *
                     * Pemeriksaan dilakukan terhadap
                     * laporan asli, bukan hasil clone.
                     */

                    'bisaHapus' => $asli
                        ? $p->bisaDibatalkanOleh(
                            $user,
                            $asli
                        )
                        : false,
                ];
            }
        )->values();

        if ($isPaginator) {
            $koleksi->setCollection($hasil);
        } else {
            $koleksi->splice(
                0,
                $koleksi->count(),
                $hasil->all()
            );
        }
    }

    /*
    |--------------------------------------------------------------------------
    | LINGKUP PENGGUNA
    |--------------------------------------------------------------------------
    */

    private function lingkup(
        User $user
    ): ?string {
        if (
            $user->isSuperAdmin()
            || $user->isIntram()
        ) {
            return null;
        }

        if ($user->isModa()) {
            return 'Menampilkan laporan dan tujuan yang ditujukan ke moda '
                . ($user->moda?->nama_moda ?? '-');
        }

        return 'Menampilkan data yang Anda unggah';
    }

    /*
    |--------------------------------------------------------------------------
    | FILTER
    |--------------------------------------------------------------------------
    */

    private function filter(Request $r): array
    {
        $wilayah = $r->query('wilayah', '');

        $klas = $r->query('klasifikasi', '');

        $status = $r->query('status', '');

        $q = $r->query('q', '');

        $wilayah = is_scalar($wilayah)
            ? (string) $wilayah
            : '';

        $klas = is_scalar($klas)
            ? (string) $klas
            : '';

        $status = is_scalar($status)
            ? trim((string) $status)
            : '';

        $q = is_scalar($q)
            ? trim((string) $q)
            : '';

        return [
            'q' => $q,

            'wilayah' => ctype_digit($wilayah)
                ? (int) $wilayah
                : null,

            'klasifikasi' => array_key_exists(
                $klas,
                self::KLASIFIKASI
            )
                ? $klas
                : null,

            'status' => $status !== ''
                && in_array(
                    $status,
                    $this->pilihanStatus(
                        $r->user()
                    ),
                    true
                )
                    ? $status
                    : null,
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | QUERY DATA
    |--------------------------------------------------------------------------
    */

    private function query(
        array $f,
        User $user
    ) {
        $klas = 'COALESCE(
            rs.klasifikasi_pemda,
            data_pemda.klasifikasi_pemda
        )';

        return DataPemda::query()
            ->terlihatOleh($user)

            ->joinSub(
                $this->subqueryLaporan($user),
                'rs',
                function ($join) {
                    $join->on(
                        'rs.id_pemda',
                        '=',
                        'data_pemda.id_pemda'
                    );
                }
            )

            ->select([
                'data_pemda.id_pemda',
                'rs.id_rute_subsidi as id_rute',
            ])

            /*
             * Pencarian wilayah dan nomor laporan.
             */

            ->when(
                $f['q'] !== '',
                function ($q) use ($f) {
                    $like = '%'
                        . addcslashes(
                            $f['q'],
                            '\\%_'
                        )
                        . '%';

                    $q->where(
                        function ($sub) use (
                            $f,
                            $like
                        ) {
                            $sub->whereHas(
                                'kabKota',
                                function ($k) use (
                                    $like
                                ) {
                                    $k->where(
                                        'nama_kab_kota',
                                        'like',
                                        $like
                                    )->orWhereHas(
                                        'provinsi',
                                        fn ($p) =>
                                            $p->where(
                                                'nama_provinsi',
                                                'like',
                                                $like
                                            )
                                    );
                                }
                            );

                            if (
                                preg_match(
                                    '/^LP-(\d{4})-(\d+)$/i',
                                    $f['q'],
                                    $match
                                )
                            ) {
                                $sub->orWhere(
                                    function ($lp) use (
                                        $match
                                    ) {
                                        $lp->where(
                                            'rs.id_rute_subsidi',
                                            (int) $match[2]
                                        )->whereYear(
                                            'rs.created_at',
                                            (int) $match[1]
                                        );
                                    }
                                );
                            }
                        }
                    );
                }
            )

            /*
             * Filter wilayah.
             */

            ->when(
                $f['wilayah'],
                fn ($q, $w) =>
                    $q->whereHas(
                        'kabKota',
                        fn ($k) => $k->where(
                            'id_wilayah',
                            $w
                        )
                    )
            )

            /*
             * Filter klasifikasi.
             */

            ->when(
                $f['klasifikasi'],
                function ($q, $kl) use ($klas) {
                    if ($kl === 'prioritas-strategis') {
                        $q->whereRaw(
                            "$klas like '%prioritas%'"
                        )->whereRaw(
                            "$klas like '%strategis%'"
                        );
                    } elseif ($kl === 'prioritas') {
                        $q->whereRaw(
                            "$klas like '%prioritas%'"
                        )->whereRaw(
                            "$klas not like '%strategis%'"
                        );
                    } else {
                        $q->whereRaw(
                            "$klas like '%strategis%'"
                        )->whereRaw(
                            "$klas not like '%prioritas%'"
                        );
                    }
                }
            )

            /*
             * Filter status sesuai lingkup pengguna.
             *
             */

            ->when(
                $f['status'],
                function ($q, $status) use ($user) {
                    $nilai = $this->nilaiStatus($user)
                        ->filter(
                            fn ($v) =>
                                StatusPengajuan::normalisasi(
                                    $v
                                ) === $status
                        )
                        ->values()
                        ->all();

                    $q->whereIn(
                        'rs.status_tampilan',
                        $nilai
                    );
                }
            )

            ->orderByDesc('rs.created_at')

            ->orderByDesc('rs.id_rute_subsidi')

            ->orderByDesc('data_pemda.id_pemda');
    }

    /*
    |--------------------------------------------------------------------------
    | PAGINATION
    |--------------------------------------------------------------------------
    */

    private function nomorHalaman(
        int $aktif,
        int $akhir
    ): array {
        $set = collect([
            1,
            $akhir,
            $aktif - 1,
            $aktif,
            $aktif + 1,
        ]);

        if ($aktif <= 3) {
            $set = $set->merge([2, 3]);
        }

        if ($aktif >= $akhir - 2) {
            $set = $set->merge([
                $akhir - 2,
                $akhir - 1,
            ]);
        }

        $nomor = $set
            ->filter(
                fn ($n) =>
                    $n >= 1 && $n <= $akhir
            )
            ->unique()
            ->sort()
            ->values();

        $hasil = [];

        $prev = 0;

        foreach ($nomor as $n) {
            if (
                $prev > 0
                && $n - $prev > 1
            ) {
                $hasil[] = '...';
            }

            $hasil[] = $n;

            $prev = $n;
        }

        return $hasil;
    }
}
