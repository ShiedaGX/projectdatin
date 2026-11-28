<?php

namespace App\Http\Controllers;

use App\Models\DokumenPengajuan;
use App\Models\KabKota;
use App\Models\Provinsi;
use App\Models\RuteSubsidi;
use App\Models\RuteSubsidiModa;
use App\Models\VerifikasiPengajuan;
use App\Support\Paginasi;
use App\Support\Permohonan;
use App\Support\Sektor;
use App\Support\StatusPengajuan;
use App\Support\Tanggal;
use App\Support\XlsxExporter;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class PermohonanController extends Controller
{
    private const PER_HALAMAN = [10, 25, 50];

    public const CHECKLIST = [
        'dokumen' => [
            'Kelengkapan dokumen',
            'Seluruh surat wajib tersedia, terbaca, ditandatangani, dan memiliki lampiran pendukung.'
        ],
        'data' => [
            'Konsistensi data',
            'Identitas instansi, nomor laporan, wilayah, serta data pada seluruh dokumen saling sesuai.'
        ],
        'teknis' => [
            'Kelayakan teknis',
            'Rencana layanan, trayek, sarana, jadwal, dan proyeksi kebutuhan dinilai dapat dilaksanakan.'
        ],
        'syarat' => [
            'Kesesuaian persyaratan',
            'Pengajuan memenuhi kriteria penerima subsidi transportasi dan ketentuan program yang berlaku.'
        ],
    ];

    private const KEPUTUSAN = [
        'setuju' => [
            'status' => StatusPengajuan::V1,
            'hasil' => 'Disetujui',
            'pesan' => 'disetujui'
        ],
        'revisi' => [
            'status' => StatusPengajuan::REVISI,
            'hasil' => 'Perlu Revisi',
            'pesan' => 'dikembalikan untuk direvisi'
        ],
        'tolak' => [
            'status' => StatusPengajuan::DITOLAK,
            'hasil' => 'Ditolak',
            'pesan' => 'ditolak'
        ],
    ];

    /*
    |--------------------------------------------------------------------------
    | DAFTAR PERMOHONAN MODA
    |--------------------------------------------------------------------------
    */

    public function index(Request $request)
    {
        $user = $request->user();
        $f = $this->filter($request);

        $dasar = Permohonan::untukModa($user);

        $periode = (clone $dasar)
            ->pluck('created_at')
            ->filter()
            ->map(fn ($d) => $d->format('Y-m'))
            ->unique()
            ->sortDesc()
            ->values();

        $hitung = [
            'menunggu' => 0,
            'disetujui' => 0,
            'revisi' => 0,
            'ditolak' => 0,
        ];

        $kartu = clone $dasar;

        $this->terapkanPeriode(
            $kartu,
            $f['periode']
        );

        foreach (StatusPengajuan::GRUP as $grup => $status) {
            $hitung[$grup] = Permohonan::filterStatus(
                clone $kartu,
                $user,
                $status
            )->count();
        }

        $total = (clone $kartu)->count();

        $data = $this->query($user, $f)
            ->paginate($f['per'])
            ->withQueryString();

        $data->getCollection()->transform(
            fn ($rute) => $this->tampilanModa(
                $user,
                $rute
            )
        );

        $provinsi = Provinsi::whereIn(
            'id_provinsi',
            KabKota::select('id_provinsi')
                ->whereIn(
                    'id_kab_kota',
                    (clone $dasar)
                        ->select('id_kab_kota_asal')
                )
        )
            ->orderBy('nama_provinsi')
            ->get([
                'id_provinsi',
                'nama_provinsi'
            ]);

        $tanpa = fn (array $kunci) => route(
            'permohonan.index',
            array_filter(
                Arr::except(
                    $request->query(),
                    array_merge($kunci, ['page'])
                ),
                fn ($v) => $v !== null && $v !== ''
            )
        );

        $chips = [];

        if ($f['periode']) {
            $chips[] = [
                'label' => Tanggal::bulanTahun(
                    $f['periode']
                ),
                'url' => $tanpa(['periode'])
            ];
        }

        if ($f['provinsi']) {
            $chips[] = [
                'label' => $provinsi
                    ->firstWhere(
                        'id_provinsi',
                        $f['provinsi']
                    )
                    ->nama_provinsi ?? 'Provinsi',

                'url' => $tanpa(['provinsi'])
            ];
        }

        if ($f['status']) {
            $chips[] = [
                'label' =>
                    StatusPengajuan::LABEL_GRUP[
                        $f['status']
                    ],

                'url' => $tanpa(['status'])
            ];
        }

        if ($f['q'] !== '') {
            $chips[] = [
                'label' => '"' . $f['q'] . '"',
                'url' => $tanpa(['q'])
            ];
        }

        return view('permohonan.index', [
            'data' => $data,
            'filter' => $f,

            'kpi' => [
                'total' => $total
            ] + $hitung,

            'labelPeriode' => $f['periode']
                ? 'Periode '
                    . Tanggal::bulanTahun($f['periode'])
                : 'Semua periode',

            'provinsi' => $provinsi,

            'statusOpsi' =>
                StatusPengajuan::LABEL_GRUP,

            'periodeOpsi' => $periode->mapWithKeys(
                fn ($ym) => [
                    $ym => Tanggal::bulanTahun($ym)
                ]
            ),

            'perOpsi' => self::PER_HALAMAN,
            'chips' => $chips,

            'halaman' => Paginasi::nomor(
                $data->currentPage(),
                $data->lastPage()
            ),

            'punyaCakupan' =>
                $user->id_moda !== null,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | EXPORT DAFTAR PERMOHONAN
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
        $rows = [];

        $data = $this->query(
            $user,
            $this->filter($request)
        )
            ->with([
                'tujuan',
                'detailKomoditasTujuan'
            ])
            ->get();

        foreach ($data as $i => $laporan) {
            $r = $this->tampilanModa(
                $user,
                $laporan,
                true
            );

            $rincian = $this->rincianTujuan($r);

            $komoditas = collect($rincian['baris'])
                ->filter(
                    fn ($b) => $b['komoditas'] !== null
                )
                ->map(function ($b) {
                    $teks = $b['tujuan']
                        . ': '
                        . $b['komoditas'];

                    if ($b['jumlah'] !== null) {
                        $teks .= ' - '
                            . $this->formatJumlah(
                                $b['jumlah']
                            )
                            . ' '
                            . (
                                $b['satuan']
                                ?? '(satuan belum diketahui)'
                            );
                    }

                    return $teks;
                })
                ->implode('; ');

            $rows[] = [
                $i + 1,
                $r->nomor_laporan,

                $r->kabKotaAsal->nama_lengkap ?? '-',

                $r->kabKotaAsal
                    ->provinsi
                    ->nama_provinsi ?? '-',

                $r->kabKotaAsal
                    ->wilayah
                    ->nama_wilayah ?? '-',

                trim(
                    $r->tanggal_lengkap
                    . ' '
                    . $r->jam_pengajuan
                ),

                $r->moda->nama_moda ?? '-',
                $r->label_status_moda,
                $r->klasifikasi_label,
                $r->keterangan_pemda,
                $r->potensi_ringkas,

                implode(
                    ', ',
                    $r->sektor_terdeteksi
                ),

                $r->tujuan
                    ->pluck('nama_lengkap')
                    ->implode(', '),

                $r->tujuan->count(),

                $komoditas ?: '-',
            ];
        }

        $path = XlsxExporter::buat(
            [
                'No',
                'Nomor Laporan',
                'Pemda',
                'Provinsi',
                'Wilayah',
                'Tanggal Pengajuan',
                'Moda Transportasi',
                'Status Moda',
                'Klasifikasi Wilayah',
                'Keterangan Daerah',
                'Potensi Unggulan Daerah',
                'Sektor Potensi',
                'Kebutuhan Konektivitas / Rute Tujuan',
                'Jumlah Tujuan',
                'Rincian Komoditas Tujuan'
            ],
            $rows,
            'Permohonan',
            [
                6, 18, 34, 24, 18,
                30, 22, 24, 22, 40,
                60, 36, 50, 14, 100
            ]
        );

        return response()->download(
            $path,
            'permohonan-'
                . now()->format('Ymd-His')
                . '.xlsx',
            [
                'Content-Type' =>
                    'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'
            ]
        )->deleteFileAfterSend(true);
    }

    /*
    |--------------------------------------------------------------------------
    | EXPORT DETAIL PERMOHONAN
    |--------------------------------------------------------------------------
    */

    public function exportDetail(
        Request $request,
        RuteSubsidi $rute
    ) {
        $user = $request->user();

        $this->pastikanMilik($user, $rute);

        if (!class_exists(\ZipArchive::class)) {
            return back()->with(
                'error',
                'Ekspor Excel membutuhkan ekstensi PHP "zip". Aktifkan extension=zip di php.ini lalu restart server.'
            );
        }

        $rute->load([
            'pemda.user',
            'kabKotaAsal.provinsi',
            'kabKotaAsal.wilayah',
            'dokumen',
            'verifikasi.verifikator',
            'tujuan',
            'detailKomoditasTujuan'
        ]);

        $rute = $this->tampilanModa(
            $user,
            $rute,
            true
        );

        $p = $rute->pemda;
        $k = $rute->kabKotaAsal;
        $pengaju = $p?->user;

        $rincian = $this->rincianTujuan($rute);

        $baris = [];
        $tebal = [];

        $bagian = function (
            string $judul
        ) use (&$baris, &$tebal) {
            if ($baris) {
                $baris[] = [];
            }

            $tebal[] = count($baris);
            $baris[] = [$judul];
        };

        $isi = function (
            string $label,
            $nilai
        ) use (&$baris) {
            $baris[] = [$label, $nilai];
        };

        $headerTabel = function (
            array $kolom
        ) use (&$baris, &$tebal) {
            $tebal[] = count($baris);
            $baris[] = $kolom;
        };

        /*
        | INFORMASI LAPORAN
        */

        $bagian('LAPORAN');

        $isi(
            'Nomor laporan',
            $rute->nomor_laporan
        );

        $isi(
            'Status moda',
            $rute->label_status_moda
        );

        $isi(
            'Tanggal pengajuan',
            trim(
                $rute->tanggal_lengkap
                . ' '
                . $rute->jam_pengajuan
            )
        );

        $isi(
            'Moda transportasi',
            $rute->moda->nama_moda ?? '-'
        );

        /*
        | INFORMASI PEMOHON
        */

        $bagian('PEMOHON');

        $isi(
            'Instansi',
            $pengaju?->instansi
                ?: (
                    'Pemerintah Daerah '
                    . ($k->nama_lengkap ?? '-')
                )
        );

        $isi(
            'Nama pengaju',
            $pengaju?->full_name ?? '-'
        );

        $isi(
            'Email pengaju',
            $pengaju?->email ?? '-'
        );

        /*
        | INFORMASI WILAYAH
        */

        $bagian('WILAYAH');

        $isi(
            'Provinsi',
            $k->provinsi->nama_provinsi ?? '-'
        );

        $isi(
            'Kabupaten / Kota',
            $k->nama_lengkap ?? '-'
        );

        $isi(
            'Wilayah regional',
            $k->wilayah->nama_wilayah ?? '-'
        );

        /*
        | DATA PENGAJUAN PEMDA
        */

        $bagian('DATA YANG DIINPUT PEMDA');

        $isi(
            'Klasifikasi wilayah',
            $rute->klasifikasi_label
        );

        $isi(
            'Keterangan daerah',
            $rute->keterangan_pemda ?: '-'
        );

        $isi(
            'Potensi unggulan daerah',
            $rute->potensi_pemda ?: '-'
        );

        $isi(
            'Sektor potensi',
            implode(
                ', ',
                $rute->sektor_terdeteksi
            ) ?: '-'
        );

        $isi(
            'Jumlah tujuan sesuai moda',
            $rute->tujuan->count()
        );

        /*
        | RINCIAN KOMODITAS
        */

        $bagian('RUTE TUJUAN DAN RINCIAN KOMODITAS');

        $headerTabel([
            'Kabupaten / Kota Tujuan',
            'Komoditas',
            'Sektor',
            'Jumlah',
            'Satuan'
        ]);

        if (!empty($rincian['baris'])) {
            foreach ($rincian['baris'] as $b) {
                $baris[] = [
                    $b['tujuan'],
                    $b['komoditas'] ?? '-',

                    !empty($b['sektor'])
                        ? implode(', ', $b['sektor'])
                        : '-',

                    $b['jumlah'],

                    $b['komoditas'] !== null
                        ? (
                            $b['satuan']
                            ?? 'Satuan belum diketahui'
                        )
                        : '-',
                ];
            }
        } else {
            $baris[] = [
                'Belum ada tujuan sesuai moda ini.'
            ];
        }

        /*
        | RINGKASAN TOTAL KOMODITAS
        */

        $bagian('RINGKASAN TOTAL KOMODITAS');

        $headerTabel([
            'Komoditas',
            'Satuan',
            'Total Jumlah',
            'Jumlah Tujuan',
            'Jumlah Rincian'
        ]);

        if (!empty($rincian['ringkasan'])) {
            foreach ($rincian['ringkasan'] as $item) {
                $baris[] = [
                    $item['komoditas'],
                    $item['satuan'],
                    $item['total'],
                    $item['jumlah_tujuan'],
                    $item['jumlah_rincian']
                ];
            }
        } else {
            $baris[] = [
                'Belum ada komoditas dengan jumlah dan satuan yang lengkap.'
            ];
        }

        $baris[] = [];

        $baris[] = [
            'Catatan',
            'Total merupakan penjumlahan komoditas pada tujuan sesuai moda ini. Jumlah antar moda tidak boleh dijumlahkan kembali karena satu tujuan dapat memiliki beberapa moda.'
        ];

        if ($rincian['jumlah_tidak_lengkap'] > 0) {
            $baris[] = [
                'Data tidak lengkap',

                $rincian['jumlah_tidak_lengkap']
                    . ' rincian komoditas tidak dimasukkan ke total karena jumlah atau satuannya belum diketahui.'
            ];
        }

        /*
        | DOKUMEN SURAT
        */

        $bagian('DOKUMEN SURAT');

        foreach ($rute->dokumen as $d) {
            $isi(
                $d->jenis_dokumen,

                (
                    $d->nomor_surat
                        ? 'No. '
                            . $d->nomor_surat
                            . ' | '
                        : ''
                )

                . $d->nama_file
                . ' ('
                . (
                    $this->ukuran($d->path_file)
                    ?? 'berkas tidak ditemukan'
                )
                . ')'
            );
        }

        /*
        | RIWAYAT PENINJAUAN
        */

        $bagian('RIWAYAT PENINJAUAN MODA');

        $isi(
            'Laporan diajukan',
            trim(
                ($pengaju?->full_name ?? '-')
                . ', '
                . $rute->tanggal_lengkap
                . ' '
                . $rute->jam_pengajuan
            )
        );

        foreach (
            $rute->verifikasi
                ->sortBy('id_verifikasi_pengajuan')
            as $v
        ) {
            $isi(
                $v->tahap_verifikasi
                    . ': '
                    . $v->status_verifikasi,

                'Oleh '
                    . ($v->verifikator->full_name ?? '-')
                    . ', '
                    . Tanggal::panjang(
                        $v->tanggal_verifikasi
                    )
                    . ' '
                    . Tanggal::jam(
                        $v->tanggal_verifikasi
                    )

                    . (
                        $v->catatan_verifikasi
                            ? ' | Catatan: '
                                . $v->catatan_verifikasi
                            : ''
                    )
            );
        }

        $path = XlsxExporter::buat(
            ['Data', 'Isi', '', '', ''],
            $baris,
            'Review Laporan',
            [40, 85, 36, 22, 30],
            $tebal
        );

        return response()->download(
            $path,
            $rute->nomor_laporan
                . '-moda-'
                . $user->id_moda
                . '.xlsx',
            [
                'Content-Type' =>
                    'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'
            ]
        )->deleteFileAfterSend(true);
    }

    /*
    |--------------------------------------------------------------------------
    | HALAMAN REVIEW LAPORAN
    |--------------------------------------------------------------------------
    */

    public function show(
        Request $request,
        RuteSubsidi $rute
    ) {
        $user = $request->user();

        $this->pastikanMilik($user, $rute);

        $rute->load([
            'pemda.user.role',
            'kabKotaAsal.provinsi',
            'kabKotaAsal.wilayah',
            'tujuan',
            'detailKomoditasTujuan',
            'dokumen',
            'verifikasi.verifikator',
        ]);

        $relasiModa = Permohonan::modaLaporan(
            $user,
            $rute
        );

        $rekomendasiAktif = $rute->srt_aktif;

        $statusInduk = $rute->status_pengajuan;

        $rute = $this->tampilanModa(
            $user,
            $rute,
            true
        );

        $riwayat = $rute->verifikasi
            ->sortBy('id_verifikasi_pengajuan')
            ->values();

        return view('permohonan.review', [
            'rute' => $rute,
            'pemda' => $rute->pemda,
            'pengaju' => $rute->pemda?->user,

            'relasiModa' => $relasiModa,
            'statusInduk' => $statusInduk,

            'rekomendasiAktif' =>
                $rekomendasiAktif,

            'berkas' => $rute->dokumen->map(
                fn ($d) => [
                    'model' => $d,

                    'jenis' => strtoupper(
                        pathinfo(
                            $d->nama_file,
                            PATHINFO_EXTENSION
                        )
                    ),

                    'ukuran' => $this->ukuran(
                        $d->path_file
                    ),
                ]
            ),

            'riwayat' => $riwayat,
            'terakhir' => $riwayat->last(),
            'checklist' => self::CHECKLIST,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | KEPUTUSAN MODA
    |--------------------------------------------------------------------------
    |
    | Keputusan hanya memperbarui relasi moda pengguna.
    |
    | Laporan induk dihitung kembali berdasarkan status
    | seluruh moda yang terhubung.
    |
    */

    public function keputusan(
        Request $request,
        RuteSubsidi $rute
    ) {
        $user = $request->user();

        $this->pastikanMilik($user, $rute);

        $data = $request->validate([
            'keputusan' => [
                'required',
                Rule::in(
                    array_keys(self::KEPUTUSAN)
                )
            ],

            'catatan' => [
                'nullable',
                'string',
                'max:1000'
            ],

            'periksa' => [
                'nullable',
                'array'
            ],

            'periksa.*' => [
                'string',
                Rule::in(
                    array_keys(self::CHECKLIST)
                )
            ],

        ], [
            'keputusan.required' =>
                'Pilih keputusan terlebih dahulu.',

            'keputusan.in' =>
                'Keputusan tidak valid.',

            'catatan.max' =>
                'Catatan maksimal :max karakter.',
        ]);

        $catatan = trim(
            (string) ($data['catatan'] ?? '')
        );

        if (
            in_array(
                $data['keputusan'],
                ['revisi', 'tolak'],
                true
            )
            && $catatan === ''
        ) {
            return back()
                ->withInput()
                ->withErrors([
                    'catatan' =>
                        'Catatan wajib diisi agar instansi pemohon mengetahui alasan keputusan ini.'
                ]);
        }

        if (
            $data['keputusan'] === 'setuju'
            && count(
                array_unique($data['periksa'] ?? [])
            ) < count(self::CHECKLIST)
        ) {
            return back()
                ->withInput()
                ->withErrors([
                    'periksa' =>
                        'Konfirmasi seluruh pemeriksaan pada checklist sebelum menyetujui laporan.'
                ]);
        }

        $putusan = self::KEPUTUSAN[
            $data['keputusan']
        ];

        DB::transaction(function () use (
            $rute,
            $user,
            $putusan,
            $catatan
        ) {
            /*
            | Kunci laporan induk terlebih dahulu.
            |
            | Seluruh keputusan moda pada laporan yang
            | sama akan diproses secara bergantian.
            */

            $induk = RuteSubsidi::where(
                'id_rute_subsidi',
                $rute->id_rute_subsidi
            )
                ->lockForUpdate()
                ->firstOrFail();

            $this->pastikanMilik(
                $user,
                $induk
            );

            /*
            | Kunci seluruh relasi moda laporan.
            */

            $daftarModa = $induk->ruteModa()
                ->orderBy('id_rute_subsidi_moda')
                ->lockForUpdate()
                ->get();

            $relasi = $daftarModa->first(
                fn ($m) =>
                    (int) $m->id_moda
                    === (int) $user->id_moda
            );

            abort_unless($relasi, 404);

            /*
            | Periksa status moda, bukan status induk.
            */

            if (
                StatusPengajuan::grup(
                    $relasi->status_pengajuan
                ) !== 'menunggu'
            ) {
                throw ValidationException::withMessages([
                    'keputusan' =>
                        'Pengajuan untuk moda ini sudah ditinjau dan keputusannya tidak dapat diubah.'
                ]);
            }

            /*
            | Perbarui moda pengguna saja.
            */

            $relasi->update([
                'status_pengajuan' =>
                    $putusan['status']
            ]);

            /*
            | Catat riwayat berdasarkan relasi moda.
            */

            VerifikasiPengajuan::create([
                'id_rute_subsidi' =>
                    $induk->id_rute_subsidi,

                'id_rute_subsidi_moda' =>
                    $relasi->id_rute_subsidi_moda,

                'id_user' =>
                    $user->id_user,

                'tahap_verifikasi' =>
                    StatusPengajuan::TAHAP_MODA,

                'status_verifikasi' =>
                    $putusan['hasil'],

                'catatan_verifikasi' =>
                    $catatan !== ''
                        ? $catatan
                        : null,

                'tanggal_verifikasi' => now(),
            ]);

            /*
            | Sinkronisasi status laporan induk.
            */

            $statusInduk = $this->hitungStatusInduk(
                $daftarModa
            );

            $induk->update([
                'status_pengajuan' => $statusInduk
            ]);

            /*
            | Jika laporan belum final, SRT lama
            | tidak boleh dianggap aktif.
            */

            if (
                $statusInduk
                !== StatusPengajuan::FINAL
            ) {
                $induk->rekomendasiAktif()
                    ->update([
                        'is_aktif' => false
                    ]);
            }
        });

        return redirect()
            ->route('permohonan.index')
            ->with(
                'success',
                'Laporan '
                    . $rute->nomor_laporan
                    . ' untuk moda Anda berhasil '
                    . $putusan['pesan']
                    . '.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | HITUNG STATUS LAPORAN INDUK
    |--------------------------------------------------------------------------
    |
    | Urutan prioritas:
    |
    | 1. Ditolak.
    | 2. Perlu Revisi.
    | 3. Menunggu Persetujuan.
    | 4. Verifikasi 1.
    | 5. Verifikasi 2.
    |
    | Verifikasi Final hanya ditetapkan melalui
    | proses penerbitan SRT oleh INTRAM.
    |
    */

    private function hitungStatusInduk(
        $daftarModa
    ): string {
        if ($daftarModa->isEmpty()) {
            return StatusPengajuan::MENUNGGU;
        }

        $status = $daftarModa
            ->pluck('status_pengajuan')
            ->map(
                fn ($s) =>
                    StatusPengajuan::normalisasi($s)
            );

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

        if (!$semuaDisetujui) {
            return StatusPengajuan::MENUNGGU;
        }

        $semuaV2 = $status->every(
            fn ($s) => in_array(
                $s,
                [
                    StatusPengajuan::V2,
                    StatusPengajuan::FINAL,
                ],
                true
            )
        );

        if ($semuaV2) {
            return StatusPengajuan::V2;
        }

        return StatusPengajuan::V1;
    }

    /*
    |--------------------------------------------------------------------------
    | DATA TAMPILAN KHUSUS MODA
    |--------------------------------------------------------------------------
    |
    | Model disalin hanya untuk kebutuhan tampilan.
    |
    | Status, moda, tujuan, dan riwayat pada salinan
    | disesuaikan dengan cakupan akun pengguna.
    |
    | Salinan ini TIDAK BOLEH disimpan ke database.
    |
    */

    private function tampilanModa(
        $user,
        RuteSubsidi $rute,
        bool $lengkap = false
    ): RuteSubsidi {
        $relasi = Permohonan::modaLaporan(
            $user,
            $rute
        );

        abort_unless($relasi, 404);

        $relasi->loadMissing('moda');

        $tampilan = clone $rute;

        /*
        | Menyesuaikan accessor status lama agar
        | Blade yang sudah ada tetap berfungsi.
        */

        $tampilan->setAttribute(
            'status_pengajuan',
            $relasi->status_pengajuan
        );

        $tampilan->setAttribute(
            'id_moda',
            $relasi->id_moda
        );

        $tampilan->setRelation(
            'moda',
            $relasi->moda
        );

        if (!$lengkap) {
            return $tampilan;
        }

        /*
        | Ambil ID tujuan yang dimiliki moda ini.
        */

        $idTujuan = Permohonan::tujuanModa(
            $user,
            $rute
        )
            ->pluck('id_kab_kota_tujuan')
            ->map(fn ($id) => (int) $id)
            ->unique()
            ->values()
            ->all();

        $rute->loadMissing([
            'tujuan',
            'detailKomoditasTujuan',
            'verifikasi.verifikator',
        ]);

        /*
        | Pertahankan model KabKota dan pivot lama
        | agar partial Blade tidak perlu didesain ulang.
        */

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

        $riwayat = $rute->verifikasi
            ->filter(
                fn ($v) =>
                    $v->id_rute_subsidi_moda !== null
                    && (int) $v->id_rute_subsidi_moda
                        === (int) $relasi->id_rute_subsidi_moda
            )
            ->values();

        $tampilan->setRelation(
            'tujuan',
            $tujuan
        );

        $tampilan->setRelation(
            'detailKomoditasTujuan',
            $komoditas
        );

        $tampilan->setRelation(
            'verifikasi',
            $riwayat
        );

        return $tampilan;
    }

    /*
    |--------------------------------------------------------------------------
    | PRATINJAU DAN UNDUH DOKUMEN
    |--------------------------------------------------------------------------
    */

    public function dokumen(
        Request $request,
        RuteSubsidi $rute,
        DokumenPengajuan $dokumen
    ) {
        $this->pastikanMilik(
            $request->user(),
            $rute
        );

        abort_unless(
            (int) $dokumen->id_rute_subsidi
                === (int) $rute->id_rute_subsidi,
            404
        );

        abort_unless(
            Storage::disk('local')
                ->exists($dokumen->path_file),
            404
        );

        return $request->boolean('unduh')
            ? Storage::disk('local')->download(
                $dokumen->path_file,
                $dokumen->nama_file
            )
            : Storage::disk('local')->response(
                $dokumen->path_file,
                $dokumen->nama_file
            );
    }

    /*
    |--------------------------------------------------------------------------
    | RINCIAN KOMODITAS PER TUJUAN
    |--------------------------------------------------------------------------
    */

    private function rincianTujuan(
        RuteSubsidi $rute
    ): array {
        $rute->loadMissing([
            'tujuan',
            'detailKomoditasTujuan'
        ]);

        $komPerTujuan = $rute
            ->detailKomoditasTujuan
            ->groupBy('id_kab_kota_tujuan');

        $baris = [];

        foreach ($rute->tujuan as $tujuan) {
            $idTujuan = $tujuan->id_kab_kota;

            $namaTujuan = $tujuan->nama_lengkap
                ?: $tujuan->nama_kab_kota;

            $daftarKomoditas = $komPerTujuan->get(
                $idTujuan,
                collect()
            );

            /*
            | Fallback komoditas laporan lama.
            */

            if ($daftarKomoditas->isEmpty()) {
                $namaLama = trim(
                    (string) (
                        $tujuan->pivot->komoditas ?? ''
                    )
                );

                if ($namaLama !== '') {
                    $daftarKomoditas = collect([
                        (object) [
                            'nama_komoditas' => $namaLama,

                            'jumlah' =>
                                $tujuan->pivot->berat,

                            'satuan_data' => null,
                        ]
                    ]);
                }
            }

            if ($daftarKomoditas->isEmpty()) {
                $baris[] = [
                    'id_tujuan' => $idTujuan,
                    'tujuan' => $namaTujuan,
                    'komoditas' => null,
                    'sektor' => [],
                    'jumlah' => null,
                    'satuan' => null,
                ];

                continue;
            }

            foreach ($daftarKomoditas as $kom) {
                $namaKomoditas = trim(
                    (string) $kom->nama_komoditas
                );

                $satuan = trim(
                    (string) ($kom->satuan_data ?? '')
                );

                $jumlah = $this->jumlahValid(
                    $kom->jumlah
                );

                $sektor = $namaKomoditas !== ''
                    ? Sektor::dariKomoditas(
                        $namaKomoditas
                    )
                    : [];

                $baris[] = [
                    'id_tujuan' => $idTujuan,
                    'tujuan' => $namaTujuan,

                    'komoditas' =>
                        $namaKomoditas !== ''
                            ? $namaKomoditas
                            : null,

                    'sektor' => is_array($sektor)
                        ? $sektor
                        : ($sektor ? [$sektor] : []),

                    'jumlah' => $jumlah,

                    'satuan' => $satuan !== ''
                        ? $satuan
                        : null,
                ];
            }
        }

        /*
        | Ringkasan komoditas berdasarkan nama dan satuan.
        */

        $kelompok = [];
        $jumlahTidakLengkap = 0;

        foreach ($baris as $b) {
            if ($b['komoditas'] === null) {
                continue;
            }

            if (
                $b['jumlah'] === null
                || $b['satuan'] === null
            ) {
                $jumlahTidakLengkap++;
                continue;
            }

            $kunci = json_encode([
                $this->normalisasi($b['komoditas']),
                $this->normalisasi($b['satuan'])
            ]);

            if (!isset($kelompok[$kunci])) {
                $kelompok[$kunci] = [
                    'komoditas' => $b['komoditas'],
                    'satuan' => $b['satuan'],
                    'total' => 0,
                    'tujuan' => [],
                    'jumlah_rincian' => 0,
                ];
            }

            $kelompok[$kunci]['total'] +=
                $b['jumlah'];

            $kelompok[$kunci]['tujuan'][
                $b['id_tujuan']
            ] = true;

            $kelompok[$kunci]['jumlah_rincian']++;
        }

        $ringkasan = collect($kelompok)
            ->map(function ($item) {
                return [
                    'komoditas' => $item['komoditas'],
                    'satuan' => $item['satuan'],
                    'total' => $item['total'],

                    'jumlah_tujuan' => count(
                        $item['tujuan']
                    ),

                    'jumlah_rincian' =>
                        $item['jumlah_rincian'],
                ];
            })
            ->sortBy(
                fn ($item) =>
                    $this->normalisasi(
                        $item['komoditas']
                    )
                    . '|'
                    . $this->normalisasi(
                        $item['satuan']
                    )
            )
            ->values()
            ->all();

        return [
            'baris' => $baris,
            'ringkasan' => $ringkasan,

            'jumlah_tidak_lengkap' =>
                $jumlahTidakLengkap,
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | VALIDASI DAN FORMAT JUMLAH
    |--------------------------------------------------------------------------
    */

    private function jumlahValid(
        $jumlah
    ): ?float {
        if (
            $jumlah === null
            || trim((string) $jumlah) === ''
            || !is_numeric($jumlah)
        ) {
            return null;
        }

        $nilai = (float) $jumlah;

        return is_finite($nilai)
            ? $nilai
            : null;
    }

    private function formatJumlah(
        $jumlah
    ): string {
        return rtrim(
            rtrim(
                number_format(
                    (float) $jumlah,
                    2,
                    ',',
                    '.'
                ),
                '0'
            ),
            ','
        );
    }

    private function normalisasi(
        string $nilai
    ): string {
        return mb_strtolower(
            preg_replace(
                '/\s+/u',
                ' ',
                trim($nilai)
            )
        );
    }

    /*
    |--------------------------------------------------------------------------
    | PEMBATASAN AKSES MODA
    |--------------------------------------------------------------------------
    */

    private function pastikanMilik(
        $user,
        RuteSubsidi $rute
    ): void {
        abort_unless(
            $user !== null
            && $user->id_moda !== null
            && Permohonan::memilikiLaporan(
                $user,
                $rute
            ),
            404
        );
    }

    /*
    |--------------------------------------------------------------------------
    | FILTER PERMOHONAN
    |--------------------------------------------------------------------------
    */

    private function filter(
        Request $r
    ): array {
        $prov = (string) $r->query(
            'provinsi',
            ''
        );

        $status = (string) $r->query(
            'status',
            ''
        );

        $periode = (string) $r->query(
            'periode',
            ''
        );

        $per = (int) $r->query(
            'per',
            self::PER_HALAMAN[0]
        );

        return [
            'q' => trim(
                (string) $r->query('q', '')
            ),

            'provinsi' => ctype_digit($prov)
                ? (int) $prov
                : null,

            'status' => array_key_exists(
                $status,
                StatusPengajuan::LABEL_GRUP
            )
                ? $status
                : null,

            'periode' => preg_match(
                '/^\d{4}-(0[1-9]|1[0-2])$/',
                $periode
            )
                ? $periode
                : null,

            'urut' =>
                $r->query('urut') === 'terlama'
                    ? 'terlama'
                    : 'terbaru',

            'per' => in_array(
                $per,
                self::PER_HALAMAN,
                true
            )
                ? $per
                : self::PER_HALAMAN[0],
        ];
    }

    private function terapkanPeriode(
        $query,
        ?string $periode
    ): void {
        if ($periode) {
            $query
                ->whereYear(
                    'created_at',
                    (int) substr($periode, 0, 4)
                )
                ->whereMonth(
                    'created_at',
                    (int) substr($periode, 5, 2)
                );
        }
    }

    /*
    |--------------------------------------------------------------------------
    | QUERY PERMOHONAN
    |--------------------------------------------------------------------------
    */

    private function query(
        $user,
        array $f
    ) {
        $q = Permohonan::untukModa($user)
            ->with([
                'kabKotaAsal.provinsi',
                'kabKotaAsal.wilayah',
                'pemda.user',
            ]);

        if ($f['q'] !== '') {
            $like = '%'
                . addcslashes($f['q'], '\\%_')
                . '%';

            $q->where(
                function ($w) use ($f, $like) {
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
                            function ($u) use ($like) {
                                $u->where(
                                    'instansi',
                                    'like',
                                    $like
                                )
                                    ->orWhere(
                                        'full_name',
                                        'like',
                                        $like
                                    );
                            }
                        );

                    if (
                        preg_match(
                            '/^(?:LP-?)?(?:\d{4}-?)?(\d{1,9})$/i',
                            $f['q'],
                            $m
                        )
                    ) {
                        $w->orWhere(
                            'id_rute_subsidi',
                            (int) $m[1]
                        );
                    }
                }
            );
        }

        if ($f['provinsi']) {
            $q->whereHas(
                'kabKotaAsal',
                fn ($k) => $k->where(
                    'id_provinsi',
                    $f['provinsi']
                )
            );
        }

        /*
        | Filter status berdasarkan moda pengguna.
        */

        if ($f['status']) {
            Permohonan::filterStatus(
                $q,
                $user,
                StatusPengajuan::GRUP[
                    $f['status']
                ]
            );
        }

        $this->terapkanPeriode(
            $q,
            $f['periode']
        );

        $arah = $f['urut'] === 'terlama'
            ? 'asc'
            : 'desc';

        return $q
            ->orderBy('created_at', $arah)
            ->orderBy('id_rute_subsidi', $arah);
    }

    /*
    |--------------------------------------------------------------------------
    | UKURAN DOKUMEN
    |--------------------------------------------------------------------------
    */

    private function ukuran(
        string $path
    ): ?string {
        $disk = Storage::disk('local');

        if (!$disk->exists($path)) {
            return null;
        }

        $byte = $disk->size($path);

        return $byte >= 1048576
            ? number_format(
                $byte / 1048576,
                1,
                ',',
                '.'
            ) . ' MB'

            : number_format(
                max($byte, 1) / 1024,
                0,
                ',',
                '.'
            ) . ' KB';
    }
}
