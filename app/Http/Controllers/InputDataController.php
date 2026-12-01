<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreWilayahRequest;
use App\Models\DataPemda;
use App\Models\DokumenPengajuan;
use App\Models\KabKota;
use App\Models\MasterSatuanData;
use App\Models\Moda;
use App\Models\PermintaanRevisi;
use App\Models\Provinsi;
use App\Models\RuteSubsidi;
use App\Models\RuteSubsidiTujuanKomoditas;
use App\Models\Wilayah;
use App\Support\FormOptions;
use App\Support\Sektor;
use App\Support\StatusPengajuan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class InputDataController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | HALAMAN INPUT DATA PEMDA
    |--------------------------------------------------------------------------
    */

    public function create(Request $request)
    {
        $user = $request->user();

        $semua = KabKota::with([
            'provinsi:id_provinsi,id_wilayah,nama_provinsi',
            'dataPemda.ruteSubsidi.ruteModa',
            'dataPemda.permintaanRevisi',
        ])
            ->orderBy('nama_kab_kota')
            ->get();

        $kabSaya = $user->id_kab_kota
            ? $semua->firstWhere(
                'id_kab_kota',
                (int) $user->id_kab_kota
            )
            : null;

        $terkunci = $kabSaya !== null;

        $akunBelumTerhubung = ! $terkunci
            && ! $user->isSuperAdmin();

        /*
         * Pengajuan biasa tidak mengambil data
         * dari laporan sebelumnya.
         */

        $isian = [];
        $sumber = null;
        $permintaanRevisi = null;

        /*
         * Revisi harus menggunakan ID permintaan
         * yang spesifik.
         *
         * Tidak lagi memilih revisi secara otomatis
         * berdasarkan Kabupaten/Kota atau moda.
         */

        if ($request->has('revisi')) {
            $idRevisi = $request->query('revisi');

            abort_unless(
                is_scalar($idRevisi)
                && ctype_digit((string) $idRevisi)
                && (int) $idRevisi > 0,
                404
            );

            $permintaanRevisi = $this->ambilPermintaanRevisi(
                (int) $idRevisi,
                $user
            );

            $sumber = $permintaanRevisi->ruteAsal;

            $isian = $this->isianLaporan(
                $sumber
            );

            $isian['id_permintaan_revisi'] =
                $permintaanRevisi->id_permintaan_revisi;
        }

        $namaModa = Moda::pluck(
            'nama_moda',
            'id_moda'
        );

        /*
         * Daftar permintaan revisi yang masih
         * terbuka dan dimiliki akun Pemda.
         */

        $daftarRevisi = PermintaanRevisi::query()
            ->with([
                'moda',
                'ruteAsal.kabKotaAsal',
                'tujuan.kabKota',
            ])
            ->where(
                'status',
                PermintaanRevisi::MENUNGGU
            )
            ->whereNotNull(
                'id_rute_subsidi_tujuan'
            )
            ->whereHas('pemda', function ($q) use ($user) {
                $q->where(
                    'id_user',
                    $user->id_user
                );

                if ($user->id_kab_kota) {
                    $q->where(
                        'id_kab_kota',
                        $user->id_kab_kota
                    );
                } elseif (! $user->isSuperAdmin()) {
                    $q->whereRaw('1 = 0');
                }
            })
            ->orderByDesc('id_permintaan_revisi')
            ->get();

        $potensiSektorTerakhir = collect();

        if ($kabSaya && !$permintaanRevisi) {
            $potensiSektorTerakhir = \Illuminate\Support\Facades\DB::table('rute_subsidi_potensi_sektor as ps')
                ->join('rute_subsidi as r', 'r.id_rute_subsidi', '=', 'ps.id_rute_subsidi')
                ->where('r.id_kab_kota_asal', $kabSaya->id_kab_kota)
                ->where('r.status_pengajuan', 'Verifikasi Final')
                ->distinct()
                ->pluck('ps.id_sektor');
        }

        $potensiAsalTerakhir = collect();

        if ($kabSaya && !$permintaanRevisi) {
            $potensiAsalTerakhir = \App\Services\PotensiKomoditasService::terbaru()
                ->where('asal.id_kab_kota', $kabSaya->id_kab_kota)
                ->orderByDesc('p.id_rute_subsidi')
                ->get();
        }

return view('input-data.create', [
            'potensiSektorTerakhir' => $potensiSektorTerakhir,
            'potensiAsalTerakhir' => $potensiAsalTerakhir,
            'isian' => $isian,

            'sumber' => $sumber,

            'permintaanRevisi' => $permintaanRevisi,

            'daftarRevisi' => $daftarRevisi,

            'modeRevisi' => $permintaanRevisi !== null,

            'terkunci' => $terkunci,

            'kabSaya' => $kabSaya,

            'alasanSaya' => $kabSaya
                ?->alasanTidakTersedia($user),

            'akunBelumTerhubung' =>
                $akunBelumTerhubung,

            'sektor' => collect(Sektor::peta())
                ->map(fn ($kunci, $nama) => [
                    'nama' => $nama,
                    'kunci' => $kunci,
                ])
                ->values(),

            'komoditasSektor' => Sektor::komoditas(),

            'provinsi' => Provinsi::orderBy(
                'nama_provinsi'
            )->get(),

            'wilayah' => Wilayah::orderBy(
                'nama_wilayah'
            )->get(),

            'moda' => Moda::orderBy(
                'id_moda'
            )->get(),

            'klasifikasi' => FormOptions::KLASIFIKASI,

            'keterangan' => FormOptions::KETERANGAN,

            'dokumen' => FormOptions::DOKUMEN,

            'pilihanSatuan' => MasterSatuanData::aktif()
                ->orderBy('nama_satuan')
                ->pluck('nama_satuan'),

            'kabKota' => $semua->map(function ($k) use (
                $user,
                $namaModa
            ) {
                $sudah = $k->modaDiajukan($user);

                $revisi = $k->modaRevisiTerbuka($user);

                return [
                    'id' => $k->id_kab_kota,

                    'id_provinsi' => $k->id_provinsi,

                    'nama' => $k->nama_kab_kota,

                    'alasan' =>
                        $k->alasanTidakTersedia($user),

                    'revisi' => $revisi,

                    'sudah' => $sudah,

                    'sudahNama' => collect($sudah)
                        ->map(fn ($id) =>
                            $namaModa[$id] ?? ''
                        )
                        ->filter()
                        ->values()
                        ->all(),

                    'revisiNama' => collect($revisi)
                        ->sort()
                        ->map(fn ($id) =>
                            $namaModa[$id] ?? ''
                        )
                        ->filter()
                        ->values()
                        ->all(),
                ];
            })->values(),

            'saran' => (function () use ($semua) {
    $path = resource_path('data/ias-land-classification.json');

    $referensi = collect(
        is_file($path)
            ? (json_decode(file_get_contents($path), true) ?? [])
            : []
    )->keyBy('id');

    $stasiun = \Illuminate\Support\Facades\DB::table('fasilitas_transportasi as f')
    ->join('moda as m', 'm.id_moda', '=', 'f.id_moda')
    ->where('m.nama_moda', 'like', '%kereta%')
    ->where('f.aktif', 1)
    ->select('f.id_kab_kota', 'f.nama')
    ->distinct()
    ->get()
    ->groupBy('id_kab_kota');

return $semua->map(function ($k) use ($referensi, $stasiun) {
        return [
            'id' => $k->id_kab_kota,
            'nama' => $k->nama_kab_kota,
            'provinsi' => $k->provinsi?->nama_provinsi ?? '',
            'latitude' => is_numeric($k->latitude) ? (float) $k->latitude : null,
            'longitude' => is_numeric($k->longitude) ? (float) $k->longitude : null,
            'stasiun' => $stasiun->get($k->id_kab_kota, collect())
                ->pluck('nama')->values()->all(),
            'land_part_id' => $referensi->get(
                $k->id_kab_kota
            )['land_part_id'] ?? null,
        ];
    })->values();
})(),
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | AMBIL PERMINTAAN REVISI
    |--------------------------------------------------------------------------
    */

    private function ambilPermintaanRevisi(
        int $idRevisi,
        $user
    ): PermintaanRevisi {
        $permintaan = PermintaanRevisi::query()
            ->with([
                'pemda',
                'moda',
                'tujuan.kabKota',
                'ruteAsal.kabKotaAsal.provinsi',
                'ruteAsal.detailTujuan.kabKota',
                'ruteAsal.detailTujuan.tujuanModa.ruteModa.moda',
                'ruteAsal.detailKomoditasTujuan',
                'ruteAsal.dokumen',
            ])
            ->findOrFail($idRevisi);

        $pemda = $permintaan->pemda;

        abort_unless(
            $pemda
            && $pemda->milikUser($user),
            404
        );

        $this->pastikanWilayahAkun(
            $user,
            (int) $pemda->id_kab_kota
        );

        $this->pastikanRevisiValid(
            $permintaan,
            $pemda,
            $permintaan->ruteAsal,
            $permintaan->tujuan
        );

        return $permintaan;
    }

    /*
    |--------------------------------------------------------------------------
    | MEMBENTUK ISIAN LAPORAN ASAL
    |--------------------------------------------------------------------------
    */

    private function isianLaporan(
        RuteSubsidi $rute
    ): array {
        $rute->loadMissing([
            'kabKotaAsal.provinsi',
            'detailTujuan.kabKota',
            'detailTujuan.tujuanModa.ruteModa.moda',
            'detailKomoditasTujuan',
        ]);

        $kab = $rute->kabKotaAsal;

        $kunciKeterangan = collect(
            FormOptions::KETERANGAN
        )->mapWithKeys(
            fn ($v, $k) => [
                mb_strtolower($v['label']) => $k,
            ]
        );

        $komoditasPerTujuan =
            $rute->detailKomoditasTujuan
                ->groupBy('id_kab_kota_tujuan');

        $tujuan = $rute->detailTujuan
            ->map(function ($t) use (
                $komoditasPerTujuan
            ) {
                $komoditas = $komoditasPerTujuan->get(
                    $t->id_kab_kota_tujuan,
                    collect()
                );

                /*
                 * Kompatibilitas data komoditas lama.
                 */

                if (
                    $komoditas->isEmpty()
                    && trim((string) $t->komoditas) !== ''
                ) {
                    $komoditas = collect([
                        (object) [
                            'nama_komoditas' =>
                                $t->komoditas,

                            'jumlah' =>
                                $t->berat,

                            'satuan_data' => null,
                        ],
                    ]);
                }

                return [
                    'id' => $t->id_kab_kota_tujuan,

                    'id_rute_subsidi_tujuan' =>
                        $t->id_rute_subsidi_tujuan,

                    'nama' =>
                        $t->kabKota?->nama_kab_kota ?? '',

                    'moda' => $t->daftar_moda
                        ->pluck('id_moda')
                        ->map(fn ($id) => (int) $id)
                        ->values()
                        ->all(),

                    'komoditas' => $komoditas
                        ->map(fn ($item) => [
                            'nama' =>
                                $item->nama_komoditas,

                            'jumlah' =>
                                $item->jumlah
                                ?? $item->berat
                                ?? null,

                            'satuan_data' =>
                                $item->satuan_data
                                ?? null,
                        ])
                        ->values()
                        ->all(),
                ];
            })
            ->values()
            ->all();

        return [
            'id_wilayah' =>
                $kab?->provinsi?->id_wilayah,

            'id_provinsi' =>
                $kab?->id_provinsi,

            'id_kab_kota' =>
                $rute->id_kab_kota_asal,

            'klasifikasi_pemda' =>
                $rute->klasifikasi_pemda,

            'keterangan' => collect(
                $rute->keterangan_daftar
            )
                ->map(fn ($l) =>
                    $kunciKeterangan[
                        mb_strtolower($l)
                    ] ?? null
                )
                ->filter()
                ->values()
                ->all(),

            'potensi' => array_slice(
                $rute->potensi_daftar,
                0,
                5
            ),

            'tujuan' => $tujuan,
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | PENYIMPANAN PENGAJUAN
    |--------------------------------------------------------------------------
    */

    public function store(StoreWilayahRequest $request)
    {
        $data = $request->validated();

        /*
         * ALUR A:
         * Pemenuhan permintaan revisi INTRAM.
         *
         * Tidak membuat laporan baru.
         */

        if (! empty($data['id_permintaan_revisi'])) {
            return $this->penuhiRevisi(
                (int) $data['id_permintaan_revisi'],
                $request->user()
            );
        }

        /*
         * ALUR B:
         * Pengajuan baru Pemda.
         */

        return $this->simpanPengajuanBaru(
            $request,
            $data
        );
    }

    /*
    |--------------------------------------------------------------------------
    | SIMPAN PENGAJUAN BARU MULTIMODA
    |--------------------------------------------------------------------------
    */

    private function simpanPengajuanBaru(
        StoreWilayahRequest $request,
        array $data
    ) {
        $user = $request->user();

        $this->pastikanWilayahAkun(
            $user,
            (int) $data['id_kab_kota']
        );

        $kab = KabKota::with('provinsi')
            ->findOrFail(
                $data['id_kab_kota']
            );

        $this->pastikanGeografi(
            $kab,
            $data
        );

        /*
         * Potensi unggulan daerah.
         */

        $potensi = collect($data['potensi'])
            ->map(fn ($v) => trim((string) $v))
            ->filter(fn ($v) => $v !== '')
            ->values()
            ->map(fn ($v, $i) =>
                ($i + 1) . '. ' . $v
            )
            ->implode('; ');

        /*
         * Keterangan Pemda.
         */

        $keterangan = collect(
            $data['keterangan'] ?? []
        )
            ->map(fn ($key) =>
                FormOptions::KETERANGAN[$key]['nilai']
            )
            ->implode(', ');

        /*
         * Setiap tujuan memiliki:
         *
         * - ID Kabupaten/Kota tujuan.
         * - Daftar moda.
         * - Daftar komoditas.
         */

        $tujuan = collect($data['tujuan'])
            ->map(fn ($t) => [
                'id' => (int) $t['id'],

                'moda' => collect($t['moda'])
                    ->map(fn ($id) => (int) $id)
                    ->unique()
                    ->values()
                    ->all(),

                'komoditas' => collect(
                    $t['komoditas']
                )
                    ->map(fn ($k) => [
                        'nama' => trim(
                            (string) $k['nama']
                        ),

                        'jumlah' => $k['jumlah'] ?? null,

                        'satuan_data' => trim(
                            (string) ($k['satuan_data'] ?? '')
                        ) ?: null,
                    ])
                    ->values()
                    ->all(),
            ])
            ->values();

        /*
         * Validasi ulang struktur tujuan.
         */

        if ($tujuan->isEmpty()) {
            throw ValidationException::withMessages([
                'tujuan' =>
                    'Pilih minimal satu Kabupaten/Kota tujuan.',
            ]);
        }

        if (
            $tujuan->pluck('id')->unique()->count()
            !== $tujuan->count()
        ) {
            throw ValidationException::withMessages([
                'tujuan' =>
                    'Kabupaten/Kota tujuan tidak boleh dipilih lebih dari satu kali.',
            ]);
        }

        foreach ($tujuan as $index => $t) {
            if (
                (int) $t['id']
                === (int) $kab->id_kab_kota
            ) {
                throw ValidationException::withMessages([
                    "tujuan.$index.id" =>
                        'Tujuan tidak boleh sama dengan Kabupaten/Kota asal.',
                ]);
            }

            if (empty($t['moda'])) {
                throw ValidationException::withMessages([
                    "tujuan.$index.moda" =>
                        'Setiap tujuan wajib memiliki minimal satu moda transportasi.',
                ]);
            }

            if (empty($t['komoditas'])) {
                throw ValidationException::withMessages([
                    "tujuan.$index.komoditas" =>
                        'Setiap tujuan wajib memiliki minimal satu komoditas.',
                ]);
            }

            foreach (
                $t['komoditas']
                as $indexKomoditas => $kom
            ) {
                $field =
                    "tujuan.$index.komoditas.$indexKomoditas";

                if ($kom['nama'] === '') {
                    throw ValidationException::withMessages([
                        "$field.nama" =>
                            'Nama komoditas wajib diisi.',
                    ]);
                }

                if (
                    $kom['jumlah'] !== null
                    && (
                        !is_numeric($kom['jumlah'])
                        || !is_finite((float) $kom['jumlah'])
                        || round((float) $kom['jumlah'], 2) <= 0
                    )
                ) {
                    throw ValidationException::withMessages([
                        "$field.jumlah" =>
                            'Jumlah komoditas harus lebih dari 0 setelah pembulatan dua desimal.',
                    ]);
                }

                
            }
        }

        /*
         * Ambil seluruh moda unik dalam laporan.
         *
         * Contoh:
         * Asahan: Darat, Kereta Api
         * Dumai : Darat, Laut
         *
         * Hasil: Darat, Kereta Api, Laut.
         *
         * Moda Darat hanya dibuat satu kali
         * pada tabel rute_subsidi_moda.
         */

        $daftarModa = $tujuan
            ->pluck('moda')
            ->flatten()
            ->map(fn ($id) => (int) $id)
            ->unique()
            ->sort()
            ->values();

        if ($daftarModa->isEmpty()) {
            throw ValidationException::withMessages([
                'tujuan' =>
                    'Pilih minimal satu moda transportasi.',
            ]);
        }

        $jumlahModaValid = Moda::whereIn(
            'id_moda',
            $daftarModa
        )->count();

        if (
            $jumlahModaValid
            !== $daftarModa->count()
        ) {
            throw ValidationException::withMessages([
                'tujuan' =>
                    'Terdapat moda transportasi yang tidak valid.',
            ]);
        }

        /*
         * Nama tujuan untuk kebutuhan konektivitas.
         */

        $namaTujuan = KabKota::whereIn(
            'id_kab_kota',
            $tujuan->pluck('id')
        )
            ->orderBy('nama_kab_kota')
            ->pluck('nama_kab_kota');

        if ($namaTujuan->count() !== $tujuan->count()) {
            throw ValidationException::withMessages([
                'tujuan' =>
                    'Terdapat Kabupaten/Kota tujuan yang tidak valid.',
            ]);
        }

        $konektivitas = $namaTujuan->implode(', ');

        /*
         * Daftar berkas untuk dibersihkan apabila
         * transaksi database gagal.
         */

        $tersimpan = [];

        try {
            $rute = DB::transaction(function () use (
                $request,
                $data,
                $user,
                $kab,
                $potensi,
                $keterangan,
                $konektivitas,
                $tujuan,
                $daftarModa,
                &$tersimpan
            ) {
                /*
                 * 1. Kunci Kabupaten/Kota asal.
                 */

                $kabTerkunci = KabKota::where(
                    'id_kab_kota',
                    $kab->id_kab_kota
                )
                    ->lockForUpdate()
                    ->firstOrFail();

                $this->pastikanWilayahAkun(
                    $user,
                    (int) $kabTerkunci->id_kab_kota
                );

                $this->pastikanGeografi(
                    $kabTerkunci,
                    $data
                );

                /*
                 * 2. Kunci seluruh data induk Pemda.
                 */

                $daftarPemda = DataPemda::where(
                    'id_kab_kota',
                    $kabTerkunci->id_kab_kota
                )
                    ->orderBy('id_pemda')
                    ->lockForUpdate()
                    ->get();

                $kabTerkunci->setRelation(
                    'dataPemda',
                    $daftarPemda
                );

                $alasan = $kabTerkunci
                    ->alasanTidakTersedia($user);

                if ($alasan) {
                    throw ValidationException::withMessages([
                        'id_kab_kota' =>
                            'Kabupaten/Kota ini '
                            . $alasan
                            . '.',
                    ]);
                }

                /*
                 * 3. Cari data induk milik akun.
                 */

                $pemda = $daftarPemda->first(
                    fn ($p) =>
                        $p->id_user !== null
                        && (int) $p->id_user
                            === (int) $user->id_user
                );

                if (! $pemda) {
                    $pemda = $daftarPemda->first(
                        fn ($p) =>
                            $p->id_user === null
                            && $p->bisaDiajukanOleh($user)
                    );
                }

                if (! $pemda) {
                    $pemda = new DataPemda([
                        'id_kab_kota' =>
                            $kabTerkunci->id_kab_kota,
                    ]);
                }

                if (
                    $pemda->exists
                    && ! $pemda->bisaDiajukanOleh($user)
                ) {
                    throw ValidationException::withMessages([
                        'id_kab_kota' =>
                            'Kabupaten/Kota ini sudah diajukan atau dikelola akun lain.',
                    ]);
                }

                /*
                 * 4. Simpan informasi terbaru Pemda.
                 */

                $isian = [
                    'potensi_pemda' =>
                        $potensi,

                    'klasifikasi_pemda' =>
                        $data['klasifikasi_pemda'],

                    'keterangan_pemda' =>
                        $keterangan !== ''
                            ? $keterangan
                            : null,

                    'kebutuhan_konektivitas' =>
                        $konektivitas !== ''
                            ? $konektivitas
                            : null,
                ];

                $pemda->fill($isian);

                if (
                    ! $pemda->exists
                    || $pemda->id_user === null
                ) {
                    $pemda->id_user = $user->id_user;
                }

                $pemda->save();

                /*
                 * 5. Buat SATU laporan induk.
                 *
                 * id_moda tidak lagi menjadi
                 * sumber moda laporan.
                 *
                 * Semua pengajuan baru menggunakan
                 * struktur multimoda, termasuk jika
                 * hanya memiliki satu moda.
                 */

                $rute = RuteSubsidi::create([
                    'id_pemda' =>
                        $pemda->id_pemda,

                    'id_moda' => null,

                    'is_multimoda' => true,

                    'id_kab_kota_asal' =>
                        $kabTerkunci->id_kab_kota,

                    'status_pengajuan' =>
                        StatusPengajuan::MENUNGGU,

                    'tanggal_pengajuan' =>
                        now()->toDateString(),

                ] + $isian);

                // Simpan potensi komoditas daerah asal.
                $sektorAsal = collect($data['potensi_sektor_asal'])
                ->map(fn ($id) => (int) $id);

            $komoditasAsal = collect(
                $data['potensi_komoditas_asal'] ?? []
            );

            foreach ($komoditasAsal as $item) {
                $idSektor = \Illuminate\Support\Facades\DB::table('master_komoditas')
                    ->where('id_komoditas', $item['id_komoditas'])
                    ->value('id_sektor');

                if (!$sektorAsal->containsStrict((int) $idSektor)) {
                    throw \Illuminate\Validation\ValidationException::withMessages([
                        'potensi_komoditas_asal' => 'Komoditas harus sesuai dengan sektor yang dipilih.',
                    ]);
                }
            }

            \Illuminate\Support\Facades\DB::table('rute_subsidi_potensi_sektor')
                ->insert($sektorAsal->map(fn ($id) => [
                    'id_rute_subsidi' => $rute->id_rute_subsidi,
                    'id_sektor' => $id,
                    'created_at' => now(),
                    'updated_at' => now(),
                ])->all());

            $rute->potensiKomoditasAsal()->createMany(
                $komoditasAsal->all()
            );

                /*
                 * 6. Buat satu relasi untuk
                 * setiap moda unik.
                 */

                $relasiModa = [];

                foreach ($daftarModa as $idModa) {
                    $ruteModa = $rute
                        ->ruteModa()
                        ->create([
                            'id_moda' => $idModa,

                            'status_pengajuan' =>
                                StatusPengajuan::MENUNGGU,
                        ]);

                    $relasiModa[(int) $idModa] =
                        $ruteModa->id_rute_subsidi_moda;
                }

                /*
                 * 7. Simpan tujuan, relasi moda,
                 * dan rincian komoditas.
                 */

                foreach ($tujuan as $t) {
                    /*
                     * Satu Kabupaten/Kota tujuan
                     * hanya dibuat satu kali.
                     */

                    $detailTujuan = $rute
                        ->detailTujuan()
                        ->create([
                            'id_kab_kota_tujuan' =>
                                $t['id'],

                            'komoditas' => null,

                            'berat' => null,
                        ]);

                    /*
                     * Hubungkan setiap moda
                     * dengan tujuan terkait.
                     */

                    foreach ($t['moda'] as $idModa) {
                        $detailTujuan
                            ->tujuanModa()
                            ->create([
                                'id_rute_subsidi' =>
                                    $rute->id_rute_subsidi,

                                'id_rute_subsidi_moda' =>
                                    $relasiModa[$idModa],
                            ]);
                    }

                    /*
                     * Komoditas disimpan satu kali
                     * per tujuan.
                     *
                     * Tidak berada dalam perulangan
                     * moda agar tidak terjadi duplikasi.
                     */

                    foreach ($t['komoditas'] as $kom) {
                        RuteSubsidiTujuanKomoditas::create([
                            'id_rute_subsidi' =>
                                $rute->id_rute_subsidi,

                            'id_kab_kota_tujuan' =>
                                $t['id'],

                            'nama_komoditas' =>
                                $kom['nama'],

                            'jumlah' =>
                                $kom['jumlah'],

                            'satuan_data' =>
                                $kom['satuan_data'],
                        ]);
                    }
                }

                /*
                 * 8. Simpan satu paket dokumen
                 * untuk laporan induk.
                 */

                $this->simpanDokumenPengajuan(
                    $request,
                    $data,
                    $rute,
                    $user,
                    $tersimpan
                );

                /*
                 * Pengajuan biasa tidak otomatis
                 * memenuhi permintaan revisi INTRAM.
                 */

                return $rute;
            });

        } catch (ValidationException $e) {
            $this->bersihkanBerkas($tersimpan);

            throw $e;

        } catch (\Throwable $e) {
            $this->bersihkanBerkas($tersimpan);

            report($e);

            return back()
                ->withInput()
                ->with(
                    'error',
                    'Data gagal disimpan. Silakan coba lagi atau hubungi administrator.'
                );
        }

        $pesan = 'Pengajuan '
            . $rute->nomor_laporan
            . ' untuk "'
            . $kab->nama_kab_kota
            . '" berhasil ditambahkan dengan '
            . $tujuan->count()
            . ' tujuan dan '
            . $daftarModa->count()
            . ' moda transportasi.';

        return redirect()
            ->route('data-wilayah.index')
            ->with('success', $pesan);
    }

    /*
    |--------------------------------------------------------------------------
    | PEMENUHAN REVISI INTRAM
    |--------------------------------------------------------------------------
    */

    private function penuhiRevisi(
        int $idRevisi,
        $user
    ) {
        try {
            $hasil = DB::transaction(function () use (
                $idRevisi,
                $user
            ) {
                /*
                 * 1. Ambil referensi awal permintaan.
                 */

                $referensi = PermintaanRevisi::findOrFail(
                    $idRevisi
                );

                /*
                 * 2. Kunci data Pemda.
                 */

                $pemda = DataPemda::where(
                    'id_pemda',
                    $referensi->id_pemda
                )
                    ->lockForUpdate()
                    ->firstOrFail();

                abort_unless(
                    $pemda->milikUser($user),
                    404
                );

                $this->pastikanWilayahAkun(
                    $user,
                    (int) $pemda->id_kab_kota
                );

                /*
                 * 3. Kunci laporan induk.
                 */

                $rute = RuteSubsidi::where(
                    'id_rute_subsidi',
                    $referensi->id_rute_asal
                )
                    ->where(
                        'id_pemda',
                        $pemda->id_pemda
                    )
                    ->lockForUpdate()
                    ->firstOrFail();

                /*
                 * 4. Kunci seluruh moda laporan.
                 *
                 * Urutan penguncian diselaraskan
                 * dengan proses approval INTRAM.
                 */

                $daftarModa = $rute
                    ->ruteModa()
                    ->orderBy('id_rute_subsidi_moda')
                    ->lockForUpdate()
                    ->get();

                /*
                 * 5. Kunci permintaan revisi.
                 */

                $permintaan = PermintaanRevisi::where(
                    'id_permintaan_revisi',
                    $idRevisi
                )
                    ->lockForUpdate()
                    ->firstOrFail();

                /*
                 * 6. Kunci tujuan laporan.
                 */

                $tujuan = $rute
                    ->detailTujuan()
                    ->where(
                        'id_rute_subsidi_tujuan',
                        $permintaan->id_rute_subsidi_tujuan
                    )
                    ->lockForUpdate()
                    ->first();

                /*
                 * 7. Validasi ulang seluruh relasi.
                 */

                $this->pastikanRevisiValid(
                    $permintaan,
                    $pemda,
                    $rute,
                    $tujuan
                );

                $idModa = (int) $permintaan->id_moda;

                $ruteModa = $daftarModa->first(
                    fn ($m) =>
                        (int) $m->id_moda === $idModa
                );

                $modaBaru = $ruteModa === null;

                /*
                 * 8. Pastikan referensi moda konsisten.
                 */

                if (
                    $permintaan->id_rute_subsidi_moda !== null
                    && (
                        ! $ruteModa
                        || (int) $permintaan->id_rute_subsidi_moda
                            !== (int) $ruteModa->id_rute_subsidi_moda
                    )
                ) {
                    throw ValidationException::withMessages([
                        'id_permintaan_revisi' =>
                            'Relasi moda permintaan revisi tidak valid.',
                    ]);
                }

                /*
                 * 9. Buat moda baru jika diperlukan.
                 *
                 * Moda baru selalu dimulai dari siklus 1.
                 */

                if ($modaBaru) {
                    $ruteModa = $rute
                        ->ruteModa()
                        ->create([
                            'id_moda' => $idModa,

                            'status_pengajuan' =>
                                StatusPengajuan::MENUNGGU,

                            'siklus_review' => 1,
                        ]);

                    $daftarModa->push($ruteModa);
                }

                $siklusLama = (int) $ruteModa->siklus_review;

                if ($siklusLama < 1) {
                    throw ValidationException::withMessages([
                        'id_permintaan_revisi' =>
                            'Siklus review moda tidak valid.',
                    ]);
                }

                $siklusBaru = $siklusLama;

                /*
                 * 10. Periksa relasi tujuan dan moda.
                 */

                $relasiSudahAda = $tujuan
                    ->tujuanModa()
                    ->where(
                        'id_rute_subsidi_moda',
                        $ruteModa->id_rute_subsidi_moda
                    )
                    ->exists();

                if (! $relasiSudahAda) {

                    /*
                     * 11. Tentukan siklus review.
                     *
                     * Moda baru tetap siklus 1.
                     *
                     * Moda lama yang sudah menjalani
                     * review harus memulai siklus baru.
                     *
                     * Moda yang masih menunggu dan belum
                     * memiliki CHR pada siklus aktif
                     * tidak perlu menambah siklus lagi.
                     */

                    if (! $modaBaru) {
                        $chrSiklusAktif = $ruteModa
                            ->pengajuanSurat()
                            ->where(
                                'siklus_review',
                                $siklusLama
                            )
                            ->orderBy('id_pengajuan_surat')
                            ->lockForUpdate()
                            ->get();

                        $masihMenunggu =
                            StatusPengajuan::grup(
                                $ruteModa->status_pengajuan
                            ) === 'menunggu';

                        if (
                            ! $masihMenunggu
                            || $chrSiklusAktif->isNotEmpty()
                        ) {
                            $siklusBaru = $siklusLama + 1;
                        }
                    }

                    /*
                     * 12. Tambahkan moda pada tujuan.
                     */

                    $tujuan
                        ->tujuanModa()
                        ->create([
                            'id_rute_subsidi' =>
                                $rute->id_rute_subsidi,

                            'id_rute_subsidi_moda' =>
                                $ruteModa->id_rute_subsidi_moda,
                        ]);

                    /*
                     * 13. Buka kembali moda terdampak.
                     *
                     * CHR lama tidak dihapus dan tidak
                     * diubah status maupun siklusnya.
                     */

                    $ruteModa->update([
                        'status_pengajuan' =>
                            StatusPengajuan::MENUNGGU,

                        'siklus_review' =>
                            $siklusBaru,
                    ]);

                    /*
                     * 14. Nonaktifkan SRT lama.
                     *
                     * Dokumen dan riwayat tetap disimpan.
                     */

                    $rute
                        ->rekomendasiAktif()
                        ->update([
                            'is_aktif' => false,
                        ]);

                    /*
                     * 15. Sinkronkan status laporan.
                     *
                     * Jangan memaksa status Menunggu
                     * apabila moda lain masih Ditolak
                     * atau Perlu Revisi.
                     */

                    $statusInduk =
                        $this->hitungStatusIndukRevisi(
                            $daftarModa
                        );

                    $rute->update([
                        'is_multimoda' => true,

                        'status_pengajuan' =>
                            $statusInduk,
                    ]);

                    /*
                     * 16. Catat perubahan.
                     */

                    $catatan =
                        'Pemenuhan revisi INTRAM #'
                        . $permintaan->id_permintaan_revisi
                        . ': penambahan moda '
                        . $permintaan->nama_moda
                        . ' pada tujuan '
                        . $tujuan->nama_tujuan
                        . '. ';

                    if ($modaBaru) {
                        $catatan .=
                            'Moda baru. Siklus review 1.';
                    } elseif ($siklusBaru !== $siklusLama) {
                        $catatan .=
                            'Siklus review '
                            . $siklusLama
                            . ' menjadi '
                            . $siklusBaru
                            . '.';
                    } else {
                        $catatan .=
                            'Siklus review '
                            . $siklusBaru
                            . ' dipertahankan.';
                    }

                    $catatan .=
                        ' Status laporan induk: '
                        . $statusInduk
                        . '.';

                    $rute->verifikasi()->create([
                        'id_rute_subsidi_moda' =>
                            $ruteModa->id_rute_subsidi_moda,

                        'id_user' =>
                            $user->id_user,

                        'tahap_verifikasi' =>
                            'Pemda',

                        'status_verifikasi' =>
                            StatusPengajuan::MENUNGGU,

                        'catatan_verifikasi' =>
                            $catatan,

                        'tanggal_verifikasi' => now(),
                    ]);

                } else {

                    /*
                     * Relasi sudah tersedia.
                     *
                     * Tidak mengubah status moda,
                     * siklus review, laporan, atau SRT.
                     */

                    $rute->verifikasi()->create([
                        'id_rute_subsidi_moda' =>
                            $ruteModa->id_rute_subsidi_moda,

                        'id_user' =>
                            $user->id_user,

                        'tahap_verifikasi' =>
                            'Pemda',

                        'status_verifikasi' =>
                            $ruteModa->status_pengajuan,

                        'catatan_verifikasi' =>
                            'Pemenuhan revisi INTRAM #'
                            . $permintaan->id_permintaan_revisi
                            . ': moda '
                            . $permintaan->nama_moda
                            . ' sudah tersedia pada tujuan '
                            . $tujuan->nama_tujuan
                            . '. Tidak ada perubahan cakupan '
                            . 'atau siklus review.',

                        'tanggal_verifikasi' => now(),
                    ]);
                }

                /*
                 * 17. Tandai permintaan Dipenuhi.
                 *
                 * Tidak membuat laporan baru.
                 */

                $permintaan->update([
                    'status' =>
                        PermintaanRevisi::DIPENUHI,

                    'id_rute_baru' => null,

                    'id_rute_subsidi_moda' =>
                        $ruteModa->id_rute_subsidi_moda,
                ]);

                return [
                    'nomor_laporan' =>
                        $rute->nomor_laporan,

                    'nama_moda' =>
                        $permintaan->nama_moda,

                    'nama_tujuan' =>
                        $tujuan->nama_tujuan,

                    'sudah_ada' =>
                        $relasiSudahAda,

                    'moda_baru' =>
                        $modaBaru,

                    'siklus_lama' =>
                        $siklusLama,

                    'siklus_baru' =>
                        $siklusBaru,
                ];

            }, 3);

        } catch (ValidationException $e) {
            throw $e;

        } catch (
            \Illuminate\Database\Eloquent\ModelNotFoundException
            | \Symfony\Component\HttpKernel\Exception\HttpException $e
        ) {
            throw $e;

        } catch (\Throwable $e) {
            report($e);

            return back()
                ->withInput()
                ->with(
                    'error',
                    'Permintaan revisi gagal dipenuhi. Silakan coba lagi atau hubungi administrator.'
                );
        }

        if ($hasil['sudah_ada']) {
            $pesan = 'Moda '
                . $hasil['nama_moda']
                . ' sudah tersedia pada tujuan '
                . $hasil['nama_tujuan']
                . '. Permintaan revisi ditandai telah dipenuhi.';
        } else {
            $pesan =
                'Permintaan revisi INTRAM berhasil dipenuhi. Moda '
                . $hasil['nama_moda']
                . ' ditambahkan pada tujuan '
                . $hasil['nama_tujuan']
                . ' dalam laporan '
                . $hasil['nomor_laporan']
                . ' tanpa membuat laporan baru. '
                . 'Siklus review: '
                . $hasil['siklus_baru']
                . '.';
        }

        return redirect()
            ->route('data-wilayah.index')
            ->with('success', $pesan);
    }

    /*
    |--------------------------------------------------------------------------
    | VALIDASI PERMINTAAN REVISI
    |--------------------------------------------------------------------------
    */

    private function pastikanRevisiValid(
        PermintaanRevisi $permintaan,
        DataPemda $pemda,
        ?RuteSubsidi $rute,
        $tujuan
    ): void {
        if (
            $permintaan->status
            !== PermintaanRevisi::MENUNGGU
        ) {
            throw ValidationException::withMessages([
                'id_permintaan_revisi' =>
                    'Permintaan revisi ini sudah tidak terbuka.',
            ]);
        }

        /*
         * Revisi lama tanpa tujuan spesifik
         * tidak boleh dipenuhi secara otomatis.
         */

        if (
            $permintaan->id_rute_subsidi_tujuan === null
        ) {
            throw ValidationException::withMessages([
                'id_permintaan_revisi' =>
                    'Permintaan revisi lama belum memiliki tujuan spesifik. Hubungi administrator.',
            ]);
        }

        /*
         * Permintaan multimoda tidak boleh menunjuk
         * laporan baru.
         */

        if ($permintaan->id_rute_baru !== null) {
            throw ValidationException::withMessages([
                'id_permintaan_revisi' =>
                    'Permintaan revisi memiliki referensi laporan baru yang tidak valid.',
            ]);
        }

        /*
         * Validasi kepemilikan seluruh relasi.
         */

        if (
            ! $rute
            || ! $tujuan
            || (int) $permintaan->id_pemda
                !== (int) $pemda->id_pemda
            || (int) $permintaan->id_rute_asal
                !== (int) $rute->id_rute_subsidi
            || (int) $rute->id_pemda
                !== (int) $pemda->id_pemda
            || (int) $rute->id_kab_kota_asal
                !== (int) $pemda->id_kab_kota
            || (int) $tujuan->id_rute_subsidi
                !== (int) $rute->id_rute_subsidi
            || (int) $tujuan->id_rute_subsidi_tujuan
                !== (int) $permintaan->id_rute_subsidi_tujuan
        ) {
            throw ValidationException::withMessages([
                'id_permintaan_revisi' =>
                    'Relasi laporan atau tujuan permintaan revisi tidak valid.',
            ]);
        }

        /*
         * Validasi master moda.
         */

        if (
            ! Moda::where(
                'id_moda',
                $permintaan->id_moda
            )->exists()
        ) {
            throw ValidationException::withMessages([
                'id_permintaan_revisi' =>
                    'Moda transportasi yang diminta tidak tersedia.',
            ]);
        }

        /*
         * Validasi referensi relasi moda.
         */

        if (
            $permintaan->id_rute_subsidi_moda !== null
        ) {
            $relasiValid = $rute
                ->ruteModa()
                ->where(
                    'id_rute_subsidi_moda',
                    $permintaan->id_rute_subsidi_moda
                )
                ->where(
                    'id_moda',
                    $permintaan->id_moda
                )
                ->exists();

            if (! $relasiValid) {
                throw ValidationException::withMessages([
                    'id_permintaan_revisi' =>
                        'Relasi moda tidak sesuai dengan laporan atau moda yang diminta.',
                ]);
            }
        }

        /*
         * Validasi CHR sumber permintaan.
         *
         * CHR historis tetap diperbolehkan karena
         * permintaan dapat dibuat sebelum perubahan
         * siklus akibat pemenuhan revisi lainnya.
         */

        $chr = $permintaan->pengajuanSurat;

        if (
            ! $chr
            || (int) $chr->id_rute_subsidi
                !== (int) $rute->id_rute_subsidi
            || $chr->id_rute_subsidi_moda === null
            || (int) $chr->siklus_review < 1
        ) {
            throw ValidationException::withMessages([
                'id_permintaan_revisi' =>
                    'CHR sumber permintaan revisi tidak valid.',
            ]);
        }

        $relasiChr = $rute
            ->ruteModa()
            ->where(
                'id_rute_subsidi_moda',
                $chr->id_rute_subsidi_moda
            )
            ->where(
                'id_moda',
                $chr->id_moda
            )
            ->first();

        if (
            ! $relasiChr
            || (int) $chr->siklus_review
                > (int) $relasiChr->siklus_review
        ) {
            throw ValidationException::withMessages([
                'id_permintaan_revisi' =>
                    'Relasi atau siklus CHR sumber revisi tidak valid.',
            ]);
        }
    }

    /*
    |--------------------------------------------------------------------------
    | AGREGASI STATUS INDUK SETELAH REVISI
    |--------------------------------------------------------------------------
    */

    private function hitungStatusIndukRevisi(
        $daftarModa
    ): string {
        if ($daftarModa->isEmpty()) {
            return StatusPengajuan::MENUNGGU;
        }

        $status = $daftarModa->map(
            fn ($m) =>
                StatusPengajuan::normalisasi(
                    $m->status_pengajuan
                )
        );

        /*
         * Prioritas status mengikuti approval.
         */

        if (
            $status->contains(
                StatusPengajuan::DITOLAK
            )
        ) {
            return StatusPengajuan::DITOLAK;
        }

        if (
            $status->contains(
                StatusPengajuan::REVISI
            )
        ) {
            return StatusPengajuan::REVISI;
        }

        if (
            $status->contains(
                StatusPengajuan::MENUNGGU
            )
        ) {
            return StatusPengajuan::MENUNGGU;
        }

        $semuaDisetujui = $status->every(
            fn ($s) =>
                StatusPengajuan::grup($s)
                    === 'disetujui'
        );

        if (! $semuaDisetujui) {
            return StatusPengajuan::MENUNGGU;
        }

        /*
         * Pemenuhan revisi tidak menerbitkan SRT
         * dan tidak menetapkan Verifikasi Final.
         */

        $semuaChrDisetujui = $daftarModa->every(
            function ($m) {
                if (
                    ! in_array(
                        $m->status_pengajuan,
                        [
                            StatusPengajuan::V2,
                            StatusPengajuan::FINAL,
                        ],
                        true
                    )
                ) {
                    return false;
                }

                $chr = $m
                    ->pengajuanSuratSiklusAktif()
                    ->orderByDesc('id_pengajuan_surat')
                    ->first();

                return $chr !== null
                    && (int) $chr->id_rute_subsidi
                        === (int) $m->id_rute_subsidi
                    && (int) $chr->id_rute_subsidi_moda
                        === (int) $m->id_rute_subsidi_moda
                    && (int) $chr->id_moda
                        === (int) $m->id_moda
                    && (int) $chr->siklus_review
                        === (int) $m->siklus_review
                    && $chr->status
                        === \App\Support\SuratOptions::DISETUJUI;
            }
        );

        return $semuaChrDisetujui
            ? StatusPengajuan::V2
            : StatusPengajuan::V1;
    }

    /*
    |--------------------------------------------------------------------------
    | VALIDASI WILAYAH AKUN
    |--------------------------------------------------------------------------
    */

    private function pastikanWilayahAkun(
        $user,
        int $idKab
    ): void {
        if ($user->id_kab_kota) {
            if (
                (int) $user->id_kab_kota
                !== $idKab
            ) {
                throw ValidationException::withMessages([
                    'id_kab_kota' =>
                        'Kabupaten/Kota harus sesuai dengan akun Anda.',
                ]);
            }

            return;
        }

        if (! $user->isSuperAdmin()) {
            throw ValidationException::withMessages([
                'id_kab_kota' =>
                    'Akun Anda belum terhubung ke Kabupaten/Kota. Hubungi Super Admin.',
            ]);
        }
    }

    /*
    |--------------------------------------------------------------------------
    | VALIDASI GEOGRAFI
    |--------------------------------------------------------------------------
    */

    private function pastikanGeografi(
        KabKota $kab,
        array $data
    ): void {
        if (
            (int) $data['id_provinsi']
            !== (int) $kab->id_provinsi
        ) {
            throw ValidationException::withMessages([
                'id_provinsi' =>
                    'Provinsi tidak sesuai dengan Kabupaten/Kota yang dipilih.',
            ]);
        }

        if (
            ! $kab->provinsi
            || (int) $data['id_wilayah']
                !== (int) $kab->provinsi->id_wilayah
        ) {
            throw ValidationException::withMessages([
                'id_wilayah' =>
                    'Wilayah tidak sesuai dengan provinsi yang dipilih.',
            ]);
        }
    }

    /*
    |--------------------------------------------------------------------------
    | SIMPAN DOKUMEN PENGAJUAN
    |--------------------------------------------------------------------------
    */

    private function simpanDokumenPengajuan(
        StoreWilayahRequest $request,
        array $data,
        RuteSubsidi $rute,
        $user,
        array &$tersimpan
    ): void {
        $disk = Storage::disk('local');

        foreach (
            FormOptions::DOKUMEN
            as $field => $jenis
        ) {
            $file = $request->file($field);

            if (
                ! $file
                || ! $file->isValid()
            ) {
                throw ValidationException::withMessages([
                    $field =>
                        'Dokumen pengajuan tidak valid atau gagal diunggah.',
                ]);
            }

            $nomorSurat = trim(
                (string) (
                    $data['nomor'][$field] ?? ''
                )
            );

            if ($nomorSurat === '') {
                throw ValidationException::withMessages([
                    "nomor.$field" =>
                        'Nomor surat wajib diisi.',
                ]);
            }

            $path = $file->store(
                "dokumen_pengajuan/{$rute->id_rute_subsidi}",
                'local'
            );

            if (
                ! is_string($path)
                || $path === ''
            ) {
                throw ValidationException::withMessages([
                    $field =>
                        'Dokumen gagal disimpan pada server.',
                ]);
            }

            $tersimpan[] = $path;

            if (
                ! $disk->exists($path)
                || $disk->size($path) <= 0
            ) {
                throw ValidationException::withMessages([
                    $field =>
                        'Dokumen tidak ditemukan atau kosong setelah diunggah.',
                ]);
            }

            DokumenPengajuan::create([
                'id_rute_subsidi' =>
                    $rute->id_rute_subsidi,

                'id_user' =>
                    $user->id_user,

                'jenis_dokumen' =>
                    $jenis,

                'nama_file' =>
                    $file->getClientOriginalName(),

                'nomor_surat' =>
                    $nomorSurat,

                'path_file' =>
                    $path,

                'versi_dokumen' => 1,

                'tanggal_upload' => now(),
            ]);
        }
    }

    /*
    |--------------------------------------------------------------------------
    | PEMBERSIHAN BERKAS GAGAL
    |--------------------------------------------------------------------------
    */

    private function bersihkanBerkas(
        array $paths
    ): void {
        $disk = Storage::disk('local');

        foreach ($paths as $path) {
            if (
                ! is_string($path)
                || $path === ''
            ) {
                continue;
            }

            try {
                if (! $disk->delete($path)) {
                    report(new \RuntimeException(
                        'Gagal membersihkan berkas: '
                        . $path
                    ));
                }
            } catch (\Throwable $e) {
                report($e);
            }
        }
    }
}
