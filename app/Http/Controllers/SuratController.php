<?php

namespace App\Http\Controllers;

use App\Models\DokumenSurat;
use App\Models\PengajuanSurat;
use App\Models\RuteSubsidi;
use App\Models\RuteSubsidiModa;
use App\Services\PengajuanSuratSnapshotService;
use App\Support\ChrHistoris;
use App\Support\Paginasi;
use App\Support\Permohonan;
use App\Support\PeranUser;
use App\Support\StatusPengajuan;
use App\Support\SuratOptions;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class SuratController extends Controller
{
    private const PER_HALAMAN = 10;

    private const PER_LAPORAN = 5;

    private const STATUS_TERKUNCI = [
        SuratOptions::TERKIRIM,
        SuratOptions::DALAM_REVIEW,
        SuratOptions::DISETUJUI,
    ];

    /*
    |--------------------------------------------------------------------------
    | HALAMAN DAFTAR SURAT CHR
    |--------------------------------------------------------------------------
    */

    public function index(Request $request)
    {
        $user = $request->user();

        abort_unless(
            $user->isModa()
                && $user->id_moda !== null,
            403
        );

        $lstatus = (string) $request->query('lstatus', '');

        $lf = [
            'q' => trim((string) $request->query('lq', '')),

            'status' => array_key_exists(
                $lstatus,
                SuratOptions::STATUS_LAPORAN_OPSI
            )
                ? $lstatus
                : null,
        ];

        /*
        |--------------------------------------------------------------------------
        | DAFTAR LAPORAN BERDASARKAN STATUS MODA
        |--------------------------------------------------------------------------
        */

        $query = Permohonan::untukModa($user);

        /*
        |--------------------------------------------------------------------------
        | LAPORAN DISETUJUI ATAU MEMILIKI CHR HISTORIS
        |--------------------------------------------------------------------------
        |
        | Riwayat CHR tetap dapat ditemukan meskipun
        | siklus baru belum memperoleh persetujuan.
        |
        */

        $query->whereHas(
            'ruteModa',
            function ($rm) use ($user) {
                $rm->where(
                    'rute_subsidi_moda.id_moda',
                    $user->id_moda
                )
                ->where(
                    'rute_subsidi_moda.siklus_review',
                    '>=',
                    1
                )
                ->where(function ($status) {
                    $status->whereIn(
                        'rute_subsidi_moda.status_pengajuan',
                        StatusPengajuan::GRUP['disetujui']
                    )
                    ->orWhereHas(
                        'pengajuanSurat',
                        function ($chr) {
                            $chr->whereColumn(
                                'pengajuan_surat.id_moda',
                                'rute_subsidi_moda.id_moda'
                            )
                            ->whereColumn(
                                'pengajuan_surat.id_rute_subsidi',
                                'rute_subsidi_moda.id_rute_subsidi'
                            )
                            ->where(
                                'pengajuan_surat.siklus_review',
                                '>=',
                                1
                            )
                            ->whereColumn(
                                'pengajuan_surat.siklus_review',
                                '<',
                                'rute_subsidi_moda.siklus_review'
                            )
                            ->where(
                                'pengajuan_surat.status',
                                '!=',
                                SuratOptions::DRAF
                            );
                        }
                    );
                });
            }
        );

        $query->with([
            'kabKotaAsal.provinsi',
            'kabKotaAsal.wilayah',
            'pemda.user',

            'ruteModa' => fn ($q) => $q
                ->where('id_moda', $user->id_moda)
                ->with([
                    'moda',
                    'pengajuanSurat',
                    'tujuanModa.tujuan.kabKota',
                ]),
        ]);

        /*
        |--------------------------------------------------------------------------
        | PENCARIAN LAPORAN
        |--------------------------------------------------------------------------
        */

        if ($lf['q'] !== '') {
            $like = '%'
                . addcslashes($lf['q'], '\\%_')
                . '%';

            $query->where(function ($w) use ($lf, $like) {
                $w->whereHas(
                    'kabKotaAsal',
                    function ($k) use ($like) {
                        $k->where(
                            'nama_kab_kota',
                            'like',
                            $like
                        )
                        ->orWhereHas(
                            'provinsi',
                            fn ($p) => $p->where(
                                'nama_provinsi',
                                'like',
                                $like
                            )
                        );
                    }
                )
                ->orWhereHas(
                    'pemda.user',
                    fn ($u) => $u->where(
                        'instansi',
                        'like',
                        $like
                    )
                );

                if (
                    preg_match(
                        '/^(?:LP-?)?(?:\d{4}-?)?(\d{1,9})$/i',
                        $lf['q'],
                        $m
                    )
                ) {
                    $w->orWhere(
                        'id_rute_subsidi',
                        (int) $m[1]
                    );
                }
            });
        }

        /*
        |--------------------------------------------------------------------------
        | FILTER CHR SIKLUS BERJALAN
        |--------------------------------------------------------------------------
        */

        $sqlChrAktif = '
            SELECT ps.id_pengajuan_surat
            FROM pengajuan_surat ps
            INNER JOIN rute_subsidi_moda rm
                ON rm.id_rute_subsidi_moda =
                    ps.id_rute_subsidi_moda
            WHERE rm.id_rute_subsidi =
                rute_subsidi.id_rute_subsidi
            AND rm.id_moda = ?
            AND ps.id_moda = rm.id_moda
            AND ps.id_rute_subsidi = rm.id_rute_subsidi
            AND ps.siklus_review = rm.siklus_review
            ORDER BY ps.id_pengajuan_surat DESC
            LIMIT 1
        ';

        if ($lf['status'] === 'belum') {
            $query->whereRaw(
                '(' . $sqlChrAktif . ') IS NULL',
                [$user->id_moda]
            );
        } elseif ($lf['status']) {
            $query->whereRaw(
                '(SELECT ps_status.status
                  FROM pengajuan_surat ps_status
                  WHERE ps_status.id_pengajuan_surat = ('
                    . $sqlChrAktif .
                ')) = ?',
                [
                    $user->id_moda,
                    SuratOptions::STATUS_OPSI[$lf['status']],
                ]
            );
        }

        $laporan = $query
            ->orderByDesc('updated_at')
            ->orderByDesc('id_rute_subsidi')
            ->paginate(
                self::PER_LAPORAN,
                ['*'],
                'lpage'
            )
            ->withQueryString();

        /*
        |--------------------------------------------------------------------------
        | PROYEKSI LAPORAN UNTUK MODA AKTIF
        |--------------------------------------------------------------------------
        |
        | Status dan relasi yang ditampilkan hanya milik
        | moda pengguna. Model hasil clone tidak disimpan
        | kembali ke database.
        |
        */

        $laporan->setCollection(
            $laporan->getCollection()->map(
                function ($rute) use ($user) {
                    $relasiModa = $rute->ruteModa
                        ->firstWhere(
                            'id_moda',
                            $user->id_moda
                        );

                    abort_unless($relasiModa, 404);

                    return $this->tampilanModa(
                        $rute,
                        $relasiModa
                    );
                }
            )
        );

        /*
        |--------------------------------------------------------------------------
        | RIWAYAT DOKUMEN CHR
        |--------------------------------------------------------------------------
        |
        | Seluruh siklus dapat dilihat oleh moda pemilik.
        | CHR historis tidak digunakan untuk mengunci
        | pengiriman pada siklus berjalan.
        |
        */

        $status = (string) $request->query('status', '');

        $filter = [
            'q' => trim((string) $request->query('q', '')),

            'status' => array_key_exists(
                $status,
                SuratOptions::STATUS_OPSI
            )
                ? $status
                : null,
        ];

        $riwayat = DokumenSurat::query()
            ->with([
                'pengajuan.rute.kabKotaAsal',
                'pengajuan.ruteModa.moda',
            ])
            ->whereHas(
                'pengajuan',
                function ($p) use ($user, $filter) {
                    $p->where('id_moda', $user->id_moda)
                        ->whereHas(
                            'ruteModa',
                            function ($rm) use ($user) {
                                $rm->where(
                                    'rute_subsidi_moda.id_moda',
                                    $user->id_moda
                                )
                                ->whereColumn(
                                    'rute_subsidi_moda.id_moda',
                                    'pengajuan_surat.id_moda'
                                )
                                ->whereColumn(
                                    'rute_subsidi_moda.id_rute_subsidi',
                                    'pengajuan_surat.id_rute_subsidi'
                                );
                            }
                        );

                    if ($filter['status']) {
                        $p->where(
                            'status',
                            SuratOptions::STATUS_OPSI[
                                $filter['status']
                            ]
                        );
                    }
                }
            )
            ->when(
                $filter['q'] !== '',
                function ($q) use ($filter) {
                    $like = '%'
                        . addcslashes($filter['q'], '\\%_')
                        . '%';

                    $kodeJenis = collect(SuratOptions::JENIS)
                        ->filter(
                            fn ($j) => mb_stripos(
                                $j['nama'],
                                $filter['q']
                            ) !== false
                        )
                        ->keys()
                        ->all();

                    $q->where(
                        function ($w) use (
                            $like,
                            $kodeJenis,
                            $filter
                        ) {
                            $w->where(
                                'nama_file',
                                'like',
                                $like
                            )
                            ->orWhere(
                                'nomor_surat',
                                'like',
                                $like
                            )
                            ->orWhereIn(
                                'jenis',
                                $kodeJenis
                            );

                            if (
                                preg_match(
                                    '/^(?:SR-?)?(?:\d{4}-?)?(\d{1,9})$/i',
                                    $filter['q'],
                                    $m
                                )
                            ) {
                                $w->orWhere(
                                    'id_pengajuan_surat',
                                    (int) $m[1]
                                );
                            }
                        }
                    );
                }
            )
            ->orderByDesc('created_at')
            ->orderByDesc('id_dokumen_surat')
            ->paginate(self::PER_HALAMAN)
            ->withQueryString();

        return view('surat.index', [
            'laporan' => $laporan,

            'lf' => $lf,

            'laporanOpsi' =>
                SuratOptions::STATUS_LAPORAN_OPSI,

            'halamanLaporan' => Paginasi::nomor(
                $laporan->currentPage(),
                $laporan->lastPage()
            ),

            'riwayat' => $riwayat,

            'filter' => $filter,

            'statusOpsi' => SuratOptions::STATUS_OPSI,

            'halaman' => Paginasi::nomor(
                $riwayat->currentPage(),
                $riwayat->lastPage()
            ),

            'jumlahWajib' => SuratOptions::jumlahWajib(),

            'namaModaAktif' =>
                $user->moda?->nama_moda ?? '-',
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | DETAIL LAPORAN DAN FORM CHR
    |--------------------------------------------------------------------------
    */

    public function laporan(
        Request $request,
        RuteSubsidi $rute
    ) {
        $user = $request->user();

        $relasiModa = $this->pastikanLaporan(
            $user,
            $rute,
            false,
            false
        );

        $laporanDisetujui =
            $relasiModa->grup_status === 'disetujui';

        $relasiModa->loadMissing([
            'moda',
            'tujuanModa.tujuan.kabKota',
        ]);

        /*
        | Ambil seluruh riwayat CHR milik moda.
        */

        $semua = PengajuanSurat::query()
            ->untukRelasiModa($relasiModa)
            ->with([
                'dokumen',
                'user',
                'ruteModa.moda',
                'snapshot',
            ])
            ->orderByDesc('id_pengajuan_surat')
            ->get();

        /*
        |--------------------------------------------------------------------------
        | AKSES BACA RIWAYAT TANPA PERSETUJUAN SIKLUS AKTIF
        |--------------------------------------------------------------------------
        |
        | Jika laporan belum disetujui, hanya CHR historis
        | non-draf yang sah dan boleh diakses yang ditampilkan.
        |
        */

        if (!$laporanDisetujui) {
            $semua = $semua->filter(
                fn ($chr) =>
                    (int) $chr->siklus_review >= 1
                    && (int) $chr->siklus_review
                        < (int) $relasiModa->siklus_review
                    && $chr->status !== SuratOptions::DRAF
                    && $chr->bisaDiaksesOleh($user)
            )->values();

            abort_unless(
                $semua->isNotEmpty(),
                403,
                'Surat CHR hanya dapat dibuat setelah laporan disetujui oleh moda terkait.'
            );
        }

        /*
        | Pisahkan CHR siklus berjalan.
        */

        $snapshotChr = $semua
            ->map(function ($chr) use ($user) {
                $hasil = ChrHistoris::baca($chr, $user);

                if ($hasil['akses_ditolak']) {
                    return null;
                }

                return [
                    'id' => (int) $chr->id_pengajuan_surat,
                    'nomor' => $chr->nomor,
                    'status' => $chr->status,
                    'siklus' => (int) $chr->siklus_review,
                    'historis' => $hasil,
                ];
            })
            ->filter()
            ->values();

        $aktif = $semua->filter(
            fn ($p) =>
                $p->siklus_review
                    === $relasiModa->siklus_review
        )->values();

        $historis = $semua->filter(
            fn ($p) =>
                $p->siklus_review
                    < $relasiModa->siklus_review
        )->values();

        $draf = $aktif->firstWhere(
            'status',
            SuratOptions::DRAF
        );

        $terkunci = $aktif->first(
            fn ($p) => in_array(
                $p->status,
                self::STATUS_TERKUNCI,
                true
            )
        );

        $perbaikan = $draf || $terkunci
            ? null
            : $aktif->first(
                fn ($p) => in_array(
                    $p->status,
                    [
                        SuratOptions::PERLU_PERBAIKAN,
                        SuratOptions::DITOLAK,
                    ],
                    true
                )
            );

        $berkasDraf = $draf
            ? $draf->dokumen->keyBy('jenis')
            : collect();

        $slot = [];

        foreach (SuratOptions::JENIS as $kode => $j) {
            $slot[] = [
                'kode' => $kode,
                'nama' => $j['nama'],
                'wajib' => $j['wajib'],
                'dokumen' => $berkasDraf->get($kode),
            ];
        }

        /*
        |--------------------------------------------------------------------------
        | BATASI DATA LAPORAN SESUAI MODA
        |--------------------------------------------------------------------------
        */

        $statusInduk = $rute->status_pengajuan;

        $rekomendasiAktif = $rute->srt_aktif;

        $detail = Permohonan::detail($rute);

        $relasiModa->setRelation(
            'pengajuanSurat',
            $semua
        );

        $tampilan = $this->tampilanModa(
            $rute,
            $relasiModa,
            true
        );

        $riwayatVerifikasi = $tampilan->verifikasi;

        /*
        |--------------------------------------------------------------------------
        | DATA UNTUK BLADE
        |--------------------------------------------------------------------------
        */

        return view(
            'surat.laporan',
            array_merge($detail, [
                'rute' => $tampilan,

                'relasiModa' => $relasiModa,

                'statusInduk' => $statusInduk,

                'rekomendasiAktif' =>
                    $rekomendasiAktif,

                'namaModaAktif' =>
                    $relasiModa->nama_moda,

                'siklusReview' =>
                    $relasiModa->siklus_review,

                'jumlahTujuanModa' =>
                    $relasiModa->jumlah_tujuan,

                'riwayat' => $riwayatVerifikasi,

                'terakhir' => $riwayatVerifikasi
                    ->sortByDesc('id_verifikasi_pengajuan')
                    ->first(),

                'snapshotChr' => $snapshotChr,

                'laporanDisetujui' =>
                    $laporanDisetujui,

                'hanyaBacaHistoris' =>
                    !$laporanDisetujui,

                'draf' => $draf,

                'terkunci' => $terkunci,

                'perbaikan' => $perbaikan,

                'slot' => $slot,

                'jumlahWajib' =>
                    SuratOptions::jumlahWajib(),

                'terlampir' =>
                    $berkasDraf->count(),

                'totalUkuran' =>
                    (int) $berkasDraf->sum('ukuran'),

                'bisaUnggah' =>
                    $laporanDisetujui
                        && $user->bisa('chr.unggah')
                        && !$terkunci,

                'maksMb' =>
                    intdiv(SuratOptions::MAKS_KB, 1024),

                'jumlahChrAktif' =>
                    $aktif->count(),

                'jumlahChrHistoris' =>
                    $historis->count(),

                'riwayatSurat' => $semua
                    ->flatMap(
                        fn ($p) => $p->dokumen->map(
                            fn ($d) => $d->setRelation(
                                'pengajuan',
                                $p
                            )
                        )
                    )
                    ->sortByDesc('id_dokumen_surat')
                    ->values(),
            ])
        );
    }

    /*
    |--------------------------------------------------------------------------
    | SIMPAN DRAF ATAU KIRIM CHR
    |--------------------------------------------------------------------------
    */

    public function simpan(
        Request $request,
        RuteSubsidi $rute
    ) {
        $user = $request->user();

        abort_unless(
            $user->isModa()
                && $user->bisa('chr.unggah'),
            403
        );

        $relasiAwal = $this->pastikanLaporan(
            $user,
            $rute
        );

        $siklusAwal = $relasiAwal->siklus_review;

        /*
        |--------------------------------------------------------------------------
        | VALIDASI INPUT
        |--------------------------------------------------------------------------
        */

        $data = $request->validate([
            'aksi' => [
                'required',
                Rule::in(['draf', 'kirim']),
            ],

            'siklus_review' => [
                'required',
                'integer',
                'min:1',
            ],

            'catatan' => [
                'nullable',
                'string',
                'max:1000',
            ],

            'berkas' => [
                'nullable',
                'array',
            ],

            'berkas.*' => [
                'file',
                'mimes:pdf',
                'max:' . SuratOptions::MAKS_KB,
            ],

            'nomor' => [
                'nullable',
                'array',
            ],

            'nomor.*' => [
                'nullable',
                'string',
                'max:100',
            ],

        ], [
            'aksi.required' =>
                'Tindakan penyimpanan wajib dipilih.',

            'aksi.in' =>
                'Tindakan penyimpanan tidak valid.',

            'nomor.*.max' =>
                'Nomor surat maksimal :max karakter.',

            'catatan.max' =>
                'Catatan maksimal :max karakter.',

            'berkas.*.mimes' =>
                'Berkas harus berformat PDF.',

            'berkas.*.max' =>
                'Ukuran berkas maksimal '
                . intdiv(SuratOptions::MAKS_KB, 1024)
                . ' MB.',

            'berkas.*.uploaded' =>
                'Berkas gagal diunggah. Periksa batas upload_max_filesize pada server.',

            'berkas.*.file' =>
                'Berkas tidak valid.',
        ]);

        $berkas = $request->file('berkas', []) ?? [];

        if (
            array_diff(
                array_keys($berkas),
                array_keys(SuratOptions::JENIS)
            ) !== []
        ) {
            throw ValidationException::withMessages([
                'berkas' => 'Jenis dokumen tidak valid.',
            ]);
        }

        if (
            array_diff(
                array_keys($data['nomor'] ?? []),
                array_keys(SuratOptions::JENIS)
            ) !== []
        ) {
            throw ValidationException::withMessages([
                'nomor' => 'Jenis nomor surat tidak valid.',
            ]);
        }

        $tersimpan = [];

        $usang = [];

        $nomorSurat = '';

        $namaModa = '';

        $disk = Storage::disk('local');

        try {
            DB::transaction(function () use (
                $user,
                $rute,
                $data,
                $berkas,
                $disk,
                $siklusAwal,
                &$tersimpan,
                &$usang,
                &$nomorSurat,
                &$namaModa
            ) {
                /*
                |--------------------------------------------------------------------------
                | KUNCI LAPORAN INDUK
                |--------------------------------------------------------------------------
                */

                $laporan = RuteSubsidi::where(
                    'id_rute_subsidi',
                    $rute->id_rute_subsidi
                )
                    ->lockForUpdate()
                    ->firstOrFail();

                /*
                |--------------------------------------------------------------------------
                | KUNCI RELASI MODA
                |--------------------------------------------------------------------------
                */

                $relasiModa = $this->pastikanLaporan(
                    $user,
                    $laporan,
                    true
                );

                $namaModa = $relasiModa->nama_moda;

                /*
                | Cegah penyimpanan dari formulir
                | yang sudah tidak sesuai siklus.
                */

                $siklusForm = (int) $data['siklus_review'];

                if (
                    $relasiModa->siklus_review
                        !== $siklusAwal
                    || $relasiModa->siklus_review
                        !== $siklusForm
                ) {
                    throw ValidationException::withMessages([
                        'berkas' =>
                            'Siklus review telah berubah. Muat ulang halaman sebelum melanjutkan.',
                    ]);
                }

                /*
                |--------------------------------------------------------------------------
                | CEGAH CHR AKTIF GANDA
                |--------------------------------------------------------------------------
                |
                | Penguncian hanya berlaku untuk moda
                | dan siklus review yang sama.
                |
                */

                $suratTerkunci = PengajuanSurat::query()
                    ->untukSiklusModa($relasiModa)
                    ->whereIn(
                        'status',
                        self::STATUS_TERKUNCI
                    )
                    ->lockForUpdate()
                    ->first();

                if ($suratTerkunci) {
                    throw ValidationException::withMessages([
                        'berkas' =>
                            'CHR Moda '
                            . $namaModa
                            . ' pada siklus review ini sudah dikirim.',
                    ]);
                }

                /*
                |--------------------------------------------------------------------------
                | AMBIL ATAU BUAT DRAF CHR
                |--------------------------------------------------------------------------
                */

                $daftarDraf = PengajuanSurat::query()
                    ->untukSiklusModa($relasiModa)
                    ->where('status', SuratOptions::DRAF)
                    ->orderByDesc('id_pengajuan_surat')
                    ->lockForUpdate()
                    ->get();

                if ($daftarDraf->count() > 1) {
                    throw ValidationException::withMessages([
                        'berkas' =>
                            'Terdapat lebih dari satu draf CHR aktif. Hubungi administrator.',
                    ]);
                }

                $draf = $daftarDraf->first();

                if (!$draf) {
                    $draf = PengajuanSurat::create([
                        'id_user' => $user->id_user,

                        'id_moda' =>
                            $relasiModa->id_moda,

                        'id_rute_subsidi' =>
                            $laporan->id_rute_subsidi,

                        'id_rute_subsidi_moda' =>
                            $relasiModa->id_rute_subsidi_moda,

                        'siklus_review' =>
                            $relasiModa->siklus_review,

                        'tujuan' => PeranUser::INTRAM,

                        'status' => SuratOptions::DRAF,
                    ]);
                }

                /*
                |--------------------------------------------------------------------------
                | CATATAN PENGIRIMAN
                |--------------------------------------------------------------------------
                */

                $catatan = trim(
                    (string) ($data['catatan'] ?? '')
                );

                $draf->catatan_pengiriman =
                    $catatan !== ''
                        ? $catatan
                        : null;

                /*
                |--------------------------------------------------------------------------
                | VALIDASI NOMOR SURAT
                |--------------------------------------------------------------------------
                */

                $ambilNomor = fn (string $kode): string =>
                    trim(
                        (string) ($data['nomor'][$kode] ?? '')
                    );

                $wajibNomor = fn (string $kode) =>
                    ValidationException::withMessages([
                        'nomor.' . $kode =>
                            'Nomor surat wajib diisi untuk '
                            . (
                                SuratOptions::JENIS[$kode]['nama']
                                ?? $kode
                            )
                            . '.',
                    ]);

                /*
                |--------------------------------------------------------------------------
                | SIMPAN DOKUMEN BARU
                |--------------------------------------------------------------------------
                */

                foreach ($berkas as $jenis => $file) {
                    $nomorDokumen = $ambilNomor($jenis);

                    if ($nomorDokumen === '') {
                        throw $wajibNomor($jenis);
                    }

                    if (!$file->isValid()) {
                        throw ValidationException::withMessages([
                            'berkas.' . $jenis =>
                                'Berkas gagal diunggah atau tidak valid.',
                        ]);
                    }

                    $path = $file->store(
                        "surat_chr/{$draf->id_pengajuan_surat}",
                        'local'
                    );

                    if (
                        !is_string($path)
                        || $path === ''
                    ) {
                        throw ValidationException::withMessages([
                            'berkas.' . $jenis =>
                                'Berkas gagal disimpan ke server.',
                        ]);
                    }

                    $tersimpan[] = $path;

                    if (!$disk->exists($path)) {
                        throw ValidationException::withMessages([
                            'berkas.' . $jenis =>
                                'Berkas tidak ditemukan setelah proses upload.',
                        ]);
                    }

                    if ($disk->size($path) <= 0) {
                        throw ValidationException::withMessages([
                            'berkas.' . $jenis =>
                                'Berkas yang diunggah kosong.',
                        ]);
                    }

                    $atribut = [
                        'nama_file' =>
                            $file->getClientOriginalName(),

                        'nomor_surat' =>
                            $nomorDokumen,

                        'path_file' =>
                            $path,

                        'ukuran' =>
                            (int) $file->getSize(),
                    ];

                    $lama = $draf->dokumen()
                        ->where('jenis', $jenis)
                        ->lockForUpdate()
                        ->first();

                    if ($lama) {
                        $usang[] = $lama->path_file;

                        $lama->update($atribut);
                    } else {
                        DokumenSurat::create(
                            $atribut + [
                                'id_pengajuan_surat' =>
                                    $draf->id_pengajuan_surat,

                                'jenis' => $jenis,
                            ]
                        );
                    }
                }

                /*
                |--------------------------------------------------------------------------
                | PERBARUI NOMOR DOKUMEN TERSIMPAN
                |--------------------------------------------------------------------------
                */

                foreach ($draf->dokumen()->get() as $ada) {
                    if (
                        array_key_exists(
                            $ada->jenis,
                            $berkas
                        )
                    ) {
                        continue;
                    }

                    /*
                    | Jika nomor tidak dikirim pada request,
                    | pertahankan nomor yang sudah tersimpan.
                    */

                    $n = array_key_exists(
                        $ada->jenis,
                        $data['nomor'] ?? []
                    )
                        ? $ambilNomor($ada->jenis)
                        : trim(
                            (string) $ada->nomor_surat
                        );

                    if ($n === '') {
                        throw $wajibNomor($ada->jenis);
                    }

                    if ($n !== $ada->nomor_surat) {
                        $ada->update([
                            'nomor_surat' => $n,
                        ]);
                    }
                }

                /*
                |--------------------------------------------------------------------------
                | VALIDASI SEBELUM DIKIRIM KE INTRAM
                |--------------------------------------------------------------------------
                */

                if ($data['aksi'] === 'kirim') {
                    $dokumen = $draf->dokumen()->get();

                    $dokumenPerJenis = $dokumen
                        ->keyBy('jenis');

                    foreach (
                        SuratOptions::JENIS as $kode => $j
                    ) {
                        if (
                            $j['wajib']
                            && !$dokumenPerJenis->has($kode)
                        ) {
                            throw ValidationException::withMessages([
                                'berkas' =>
                                    $j['nama']
                                    . ' wajib diunggah sebelum dikirim.',
                            ]);
                        }
                    }

                    foreach ($dokumen as $ada) {
                        if (
                            trim(
                                (string) $ada->nomor_surat
                            ) === ''
                        ) {
                            throw $wajibNomor($ada->jenis);
                        }

                        if (
                            !$ada->path_file
                            || !$disk->exists($ada->path_file)
                        ) {
                            throw ValidationException::withMessages([
                                'berkas.' . $ada->jenis =>
                                    'Berkas '
                                    . $ada->nama_jenis
                                    . ' tidak ditemukan. Silakan unggah ulang.',
                            ]);
                        }

                        if (
                            $disk->size($ada->path_file) <= 0
                        ) {
                            throw ValidationException::withMessages([
                                'berkas.' . $ada->jenis =>
                                    'Berkas '
                                    . $ada->nama_jenis
                                    . ' kosong. Silakan unggah ulang.',
                            ]);
                        }
                    }

                    /*
                    | Status laporan dan status moda
                    | tidak berubah saat CHR dikirim.
                    |
                    | Perubahan status verifikasi dilakukan
                    | oleh INTRAM setelah review CHR.
                    */

                    $draf->status =
                        SuratOptions::TERKIRIM;

                    $draf->dikirim_at = now();
                }

                $draf->save();

                if ($data['aksi'] === 'kirim') {
                    app(PengajuanSuratSnapshotService::class)
                        ->simpan($draf, $user);
                }

                $nomorSurat = $draf->nomor;
            });

        } catch (ValidationException $e) {
            $this->bersihkanBerkas($tersimpan);

            throw $e;

        } catch (
            \Symfony\Component\HttpKernel\Exception\HttpExceptionInterface $e
        ) {
            $this->bersihkanBerkas($tersimpan);

            throw $e;

        } catch (\Throwable $e) {
            $this->bersihkanBerkas($tersimpan);

            report($e);

            return back()
                ->withInput()
                ->with(
                    'error',
                    'Surat gagal disimpan. Silakan coba lagi atau hubungi administrator.'
                );
        }

        /*
        |--------------------------------------------------------------------------
        | BERSIHKAN FILE LAMA SETELAH COMMIT
        |--------------------------------------------------------------------------
        */

        $this->bersihkanBerkas($usang);

        return redirect()
            ->route(
                'surat.laporan',
                $rute->id_rute_subsidi
            )
            ->with(
                'success',

                $data['aksi'] === 'kirim'

                    ? 'Surat '
                        . $nomorSurat
                        . ' Moda '
                        . $namaModa
                        . ' untuk '
                        . $rute->nomor_laporan
                        . ' berhasil dikirim ke User INTRAM.'

                    : 'Draf '
                        . $nomorSurat
                        . ' Moda '
                        . $namaModa
                        . ' berhasil disimpan.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | HAPUS DOKUMEN DRAF
    |--------------------------------------------------------------------------
    */

    public function hapus(
        Request $request,
        DokumenSurat $dokumen
    ) {
        $user = $request->user();

        abort_unless(
            $user->isModa()
                && $user->bisa('chr.unggah'),
            403
        );

        $pengajuan = $dokumen->pengajuan;

        abort_unless(
            $pengajuan
                && $this->milikModa($user, $pengajuan),
            404
        );

        abort_unless(
            $pengajuan->id_rute_subsidi !== null,
            404
        );

        $idPengajuan =
            $pengajuan->id_pengajuan_surat;

        $idLaporan =
            $pengajuan->id_rute_subsidi;

        $idDokumen =
            $dokumen->id_dokumen_surat;

        /*
        | Urutan penguncian:
        |
        | 1. Laporan induk.
        | 2. Relasi moda.
        | 3. Pengajuan CHR.
        | 4. Dokumen CHR.
        */

        $hasil = DB::transaction(function () use (
            $user,
            $idPengajuan,
            $idLaporan,
            $idDokumen
        ) {
            $laporan = RuteSubsidi::where(
                'id_rute_subsidi',
                $idLaporan
            )
                ->lockForUpdate()
                ->firstOrFail();

            $relasiModa = $this->pastikanLaporan(
                $user,
                $laporan,
                true
            );

            $surat = PengajuanSurat::query()
                ->untukRelasiModa($relasiModa)
                ->where(
                    'id_pengajuan_surat',
                    $idPengajuan
                )
                ->lockForUpdate()
                ->firstOrFail();

            /*
            | Draf dari siklus lama tidak boleh diubah.
            */

            abort_unless(
                $surat->siklus_review
                    === $relasiModa->siklus_review,
                403,
                'Dokumen CHR historis tidak dapat dihapus.'
            );

            abort_unless(
                $surat->status === SuratOptions::DRAF,
                403,
                'Surat yang sudah dikirim tidak dapat dihapus.'
            );

            $berkas = DokumenSurat::where(
                'id_dokumen_surat',
                $idDokumen
            )
                ->where(
                    'id_pengajuan_surat',
                    $idPengajuan
                )
                ->lockForUpdate()
                ->firstOrFail();

            $hasil = [
                'path' => $berkas->path_file,

                'nama' => $berkas->nama_jenis,

                'id_rute_subsidi' =>
                    $surat->id_rute_subsidi,
            ];

            $berkas->delete();

            return $hasil;
        });

        $this->bersihkanBerkas([
            $hasil['path'],
        ]);

        return redirect()
            ->route(
                'surat.laporan',
                $hasil['id_rute_subsidi']
            )
            ->with(
                'success',
                'Berkas '
                    . $hasil['nama']
                    . ' dihapus dari draf.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | PRATINJAU DAN UNDUH DOKUMEN CHR
    |--------------------------------------------------------------------------
    */

    public function dokumen(
        Request $request,
        DokumenSurat $dokumen
    ) {
        $user = $request->user();

        $pengajuan = $dokumen->pengajuan;

        abort_unless(
            $pengajuan
                && $pengajuan->bisaDiaksesOleh($user),
            404
        );

        $disk = Storage::disk('local');

        abort_unless(
            $dokumen->path_file
                && $disk->exists($dokumen->path_file),
            404
        );

        return $request->boolean('unduh')

            ? $disk->download(
                $dokumen->path_file,
                $dokumen->nama_file
            )

            : $disk->response(
                $dokumen->path_file,
                $dokumen->nama_file
            );
    }

    /*
    |--------------------------------------------------------------------------
    | PEMERIKSAAN AKSES LAPORAN MULTIMODA
    |--------------------------------------------------------------------------
    |
    | Tidak lagi menggunakan id_moda pada laporan induk.
    | Kepemilikan diperiksa melalui rute_subsidi_moda.
    |
    */

    private function pastikanLaporan(
        $user,
        RuteSubsidi $rute,
        bool $kunci = false,
        bool $wajibDisetujui = true
    ): RuteSubsidiModa {
        abort_unless(
            $user->isModa()
                && $user->id_moda !== null,
            404
        );

        $query = $rute->ruteModa()
            ->where('id_moda', $user->id_moda);

        if ($kunci) {
            $query->lockForUpdate();
        }

        $relasiModa = $query->first();

        abort_unless(
            $relasiModa
                && $relasiModa->milikModa($user),
            404
        );

        if ($wajibDisetujui) {
            abort_unless(
                $relasiModa->grup_status === 'disetujui',
                403,
                'Surat CHR hanya dapat dibuat setelah laporan disetujui oleh moda terkait.'
            );
        }

        abort_unless(
            $relasiModa->siklus_review >= 1,
            403,
            'Siklus review tidak valid. Hubungi administrator.'
        );

        return $relasiModa;
    }

    /*
    |--------------------------------------------------------------------------
    | PEMERIKSAAN KEPEMILIKAN CHR
    |--------------------------------------------------------------------------
    */

    private function milikModa(
        $user,
        PengajuanSurat $pengajuan
    ): bool {
        return $user->isModa()
            && $user->id_moda !== null
            && $pengajuan->id_rute_subsidi_moda !== null
            && $pengajuan->relasi_moda_valid
            && (int) $pengajuan->id_moda
                === (int) $user->id_moda;
    }

    /*
    |--------------------------------------------------------------------------
    | PROYEKSI DATA LAPORAN SESUAI MODA
    |--------------------------------------------------------------------------
    |
    | Clone digunakan agar Blade lama tetap dapat
    | membaca status dan moda tanpa mengubah data induk.
    |
    | Model hasil method ini tidak boleh disimpan.
    |
    */

    private function tampilanModa(
        RuteSubsidi $rute,
        RuteSubsidiModa $relasiModa,
        bool $lengkap = false
    ): RuteSubsidi {
        $relasiModa->loadMissing([
            'moda',
            'pengajuanSurat',
        ]);

        $tampilan = clone $rute;

        $tampilan->setAttribute(
            'status_pengajuan',
            $relasiModa->status_pengajuan
        );

        $tampilan->setAttribute(
            'id_moda',
            $relasiModa->id_moda
        );

        $tampilan->setRelation(
            'moda',
            $relasiModa->moda
        );

        $tampilan->setRelation(
            'ruteModa',
            collect([$relasiModa])
        );

        /*
        | Relasi pengajuanSurat pada tampilan hanya
        | mencakup CHR siklus berjalan.
        */

        $chrAktif = $relasiModa->pengajuanSurat
            ->filter(
                fn ($p) =>
                    $p->siklus_review
                        === $relasiModa->siklus_review
            )
            ->sortByDesc('id_pengajuan_surat')
            ->values();

        $tampilan->setRelation(
            'pengajuanSurat',
            $chrAktif
        );

        /*
        | Riwayat verifikasi hanya milik moda terkait.
        */

        $rute->loadMissing('verifikasi.verifikator');

        $riwayat = $rute->verifikasi
            ->filter(
                fn ($v) =>
                    $v->id_rute_subsidi_moda !== null
                    && (int) $v->id_rute_subsidi_moda
                        === (int) $relasiModa->id_rute_subsidi_moda
            )
            ->values();

        $tampilan->setRelation(
            'verifikasi',
            $riwayat
        );

        if ($lengkap) {
            $relasiModa->loadMissing([
                'tujuanModa.tujuan.kabKota',
            ]);

            $rute->loadMissing([
                'tujuan',
                'detailTujuan',
                'detailKomoditasTujuan',
            ]);

            $idDetailTujuan = $relasiModa->tujuanModa
                ->pluck('id_rute_subsidi_tujuan')
                ->map(fn ($id) => (int) $id)
                ->unique()
                ->values()
                ->all();

            $detailTujuan = $rute->detailTujuan
                ->filter(
                    fn ($t) => in_array(
                        (int) $t->id_rute_subsidi_tujuan,
                        $idDetailTujuan,
                        true
                    )
                )
                ->values();

            $idTujuan = $detailTujuan
                ->pluck('id_kab_kota_tujuan')
                ->map(fn ($id) => (int) $id)
                ->unique()
                ->values()
                ->all();

            $tujuan = $rute->tujuan
                ->filter(
                    fn ($t) => in_array(
                        (int) $t->id_kab_kota,
                        $idTujuan,
                        true
                    )
                )
                ->values();

            $komoditas = $rute->detailKomoditasTujuan
                ->filter(
                    fn ($k) => in_array(
                        (int) $k->id_kab_kota_tujuan,
                        $idTujuan,
                        true
                    )
                )
                ->values();

            $tampilan->setRelation(
                'tujuan',
                $tujuan
            );

            $tampilan->setRelation(
                'detailTujuan',
                $detailTujuan
            );

            $tampilan->setRelation(
                'tujuanModa',
                $relasiModa->tujuanModa
            );

            $tampilan->setRelation(
                'detailKomoditasTujuan',
                $komoditas
            );
        }

        return $tampilan;
    }

    /*
    |--------------------------------------------------------------------------
    | PEMBERSIHAN FILE
    |--------------------------------------------------------------------------
    */

    private function bersihkanBerkas(array $paths): void
    {
        $paths = array_unique(
            array_filter(
                $paths,
                fn ($path) =>
                    is_string($path)
                    && $path !== ''
            )
        );

        if (empty($paths)) {
            return;
        }

        $disk = Storage::disk('local');

        foreach ($paths as $path) {
            try {
                if (
                    $disk->exists($path)
                    && !$disk->delete($path)
                ) {
                    report(
                        new \RuntimeException(
                            'Gagal membersihkan berkas CHR: '
                            . $path
                        )
                    );
                }
            } catch (\Throwable $e) {
                report($e);
            }
        }
    }
}
