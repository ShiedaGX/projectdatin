<?php

namespace App\Http\Controllers;

use App\Models\DataPemda;
use App\Models\Moda;
use App\Models\PengajuanSurat;
use App\Models\PeninjauanSurat;
use App\Models\PermintaanRevisi;
use App\Models\RuteSubsidi;
use App\Models\RuteSubsidiModa;
use App\Models\VerifikasiPengajuan;
use App\Support\ApprovalMultimoda;
use App\Support\ChrHistoris;
use App\Support\Paginasi;
use App\Support\Permohonan;
use App\Support\StatusPengajuan;
use App\Support\SuratOptions;
use App\Support\Tanggal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class ApprovalController extends Controller
{
    private const PER_HALAMAN = 10;

    public const CHECKLIST = [
        'dokumen' => [
            'Dokumen CHR tersedia dan terbaca',
            'Berkas utama dapat dibuka, utuh, dan sesuai jenis Surat Catatan Hasil Review.',
        ],
        'identitas' => [
            'Identitas dan pengesahan sesuai',
            'Nomor surat, pengirim, penerima, tanggal, dan tanda tangan telah diperiksa.',
        ],
        'hasil' => [
            'Hasil review sesuai moda dan usulan',
            'Catatan layanan {moda} dan wilayah {wilayah} sesuai pengajuan yang dirujuk.',
        ],
        'temuan' => [
            'Temuan dan rekomendasi jelas',
            'Kesimpulan CHR konsisten dengan lampiran pendukung yang disertakan.',
        ],
    ];

    private const KEPUTUSAN = [
        'setuju' => [
            'status' => SuratOptions::DISETUJUI,
            'aksi' => SuratOptions::AKSI_SETUJU,
            'pesan' => 'disetujui',
        ],
        'perbaikan' => [
            'status' => SuratOptions::PERLU_PERBAIKAN,
            'aksi' => SuratOptions::AKSI_PERBAIKI,
            'pesan' => 'dikembalikan untuk diperbaiki',
        ],
        'tolak' => [
            'status' => SuratOptions::DITOLAK,
            'aksi' => SuratOptions::AKSI_TOLAK,
            'pesan' => 'ditolak',
        ],
    ];

    /*
    |--------------------------------------------------------------------------
    | DAFTAR APPROVAL SURAT CHR
    |--------------------------------------------------------------------------
    */

    public function index(Request $request)
    {
        $f = $this->filter($request);

        $hit = $this->queryAktif()
            ->where(
                'pengajuan_surat.status',
                '!=',
                SuratOptions::DRAF
            );

        $this->terapkanPeriode($hit, $f['periode']);

        $hit = $hit
            ->select(
                'status',
                DB::raw('COUNT(*) AS n')
            )
            ->groupBy('status')
            ->pluck('n', 'status');

        $n = fn (string $status) =>
            (int) ($hit[$status] ?? 0);

        $kpi = [
            'masuk' => (int) $hit->sum(),
            'terkirim' => $n(SuratOptions::TERKIRIM),
            'review' => $n(SuratOptions::DALAM_REVIEW),
            'disetujui' => $n(SuratOptions::DISETUJUI),
            'perbaikan' => $n(SuratOptions::PERLU_PERBAIKAN),
            'ditolak' => $n(SuratOptions::DITOLAK),
        ];

        $periode = PengajuanSurat::where(
            'status',
            '!=',
            SuratOptions::DRAF
        )
            ->pluck('dikirim_at')
            ->filter()
            ->map(fn ($d) => $d->format('Y-m'))
            ->unique()
            ->sortDesc()
            ->values();

        $data = $this->query($f)
            ->paginate(self::PER_HALAMAN)
            ->appends(array_filter(
                $f,
                fn ($v) => $v !== null && $v !== ''
            ));

        $dipilih = null;

        $pilih = $this->parameter(
            $request,
            'pilih'
        );

        if ($pilih !== '') {
            if (
                ctype_digit($pilih)
                && (int) $pilih > 0
            ) {
                $dipilih = PengajuanSurat::where(
                    'status',
                    '!=',
                    SuratOptions::DRAF
                )->find((int) $pilih);
            }
        } else {
            $dipilih = $this->query($f)
                ->whereIn('status', [
                    SuratOptions::DALAM_REVIEW,
                    SuratOptions::TERKIRIM,
                ])
                ->whereIn(
                    'id_pengajuan_surat',
                    $this->queryAktif()
                        ->select('id_pengajuan_surat')
                )
                ->whereHas(
                    'ruteModa',
                    fn ($q) => $q->where(
                        'status_pengajuan',
                        StatusPengajuan::V1
                    )
                )
                ->reorder()
                ->orderByRaw(
                    'CASE WHEN status = ? THEN 0 ELSE 1 END',
                    [SuratOptions::DALAM_REVIEW]
                )
                ->orderBy('dikirim_at')
                ->orderBy('id_pengajuan_surat')
                ->first();
        }

        $detail = $dipilih
            ? $this->detail($dipilih)
            : [];

        $snapshotApproval = $dipilih
            ? ChrHistoris::baca(
                $dipilih,
                $request->user()
            )
            : null;

        if (
            $snapshotApproval
            && !in_array(
                $snapshotApproval['status'],
                [
                    ChrHistoris::VALID,
                    ChrHistoris::LEGACY,
                ],
                true
            )
        ) {
            $detail['bisaMulai'] = false;
            $detail['bisaPutuskan'] = false;
            $detail['bisaMintaRevisi'] = false;
        }

        $tanpa = fn (array $kunci) => route(
            'approval.index',
            array_filter(
                \Illuminate\Support\Arr::except(
                    $f,
                    $kunci
                ),
                fn ($v) => $v !== null && $v !== ''
            )
        );

        $chips = [];

        if ($f['moda']) {
            $chips[] = [
                'label' => 'Moda ' . (
                    Moda::find($f['moda'])->nama_moda
                    ?? '-'
                ),
                'url' => $tanpa(['moda']),
            ];
        }

        if ($f['status']) {
            $chips[] = [
                'label' =>
                    SuratOptions::STATUS_OPSI[$f['status']],
                'url' => $tanpa(['status']),
            ];
        }

        if ($f['periode']) {
            $chips[] = [
                'label' =>
                    Tanggal::bulanTahun($f['periode']),
                'url' => $tanpa(['periode']),
            ];
        }

        if ($f['siklus']) {
            $chips[] = [
                'label' => $f['siklus'] === 'aktif'
                    ? 'CHR aktif'
                    : 'Riwayat CHR',
                'url' => $tanpa(['siklus']),
            ];
        }

        return view('approval.index', [
            'data' => $data,
            'filter' => $f,
            'kpi' => $kpi,

            'modaOpsi' => Moda::orderBy(
                'id_moda'
            )->get(),

            'statusOpsi' => array_diff_key(
                SuratOptions::STATUS_OPSI,
                ['draf' => 1]
            ),

            'periodeOpsi' => $periode->mapWithKeys(
                fn ($ym) => [
                    $ym => Tanggal::bulanTahun($ym)
                ]
            ),

            'halaman' => Paginasi::nomor(
                $data->currentPage(),
                $data->lastPage()
            ),

            'chips' => $chips,
            'dipilih' => $dipilih,
            'snapshotApproval' => $snapshotApproval,
        ] + $detail);
    }

    /*
    |--------------------------------------------------------------------------
    | MULAI REVIEW CHR
    |--------------------------------------------------------------------------
    */

    public function mulai(
        Request $request,
        PengajuanSurat $pengajuan
    ) {
        $this->pastikanMasuk($pengajuan);

        DB::transaction(function () use (
            $request,
            $pengajuan
        ) {
            [
                $laporan,
                $daftarModa,
                $p,
                $relasi
            ] = $this->kunciPengajuan($pengajuan);

            $this->pastikanSnapshotReview(
                $p,
                $request->user()
            );

            $this->pastikanChrAktif(
                $p,
                $relasi
            );

            if (
                $p->status === SuratOptions::DALAM_REVIEW
                && $relasi->status_pengajuan
                    === StatusPengajuan::V1
            ) {
                return;
            }

            if (
                !ApprovalMultimoda::bisaMulai(
                    $p,
                    $relasi
                )
            ) {
                throw ValidationException::withMessages([
                    'keputusan' =>
                        'Surat CHR tidak dapat mulai ditinjau. Periksa status dan siklus review.',
                ]);
            }

            $p->update([
                'status' => SuratOptions::DALAM_REVIEW,
            ]);

            PeninjauanSurat::create([
                'id_pengajuan_surat' =>
                    $p->id_pengajuan_surat,

                'id_user' =>
                    $request->user()->id_user,

                'aksi' => SuratOptions::AKSI_MULAI,
            ]);
        }, 3);

        return $this->kembali($pengajuan)
            ->with(
                'success',
                'Peninjauan Surat CHR dimulai.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | KEPUTUSAN CHR PER MODA
    |--------------------------------------------------------------------------
    */

    public function keputusan(
        Request $request,
        PengajuanSurat $pengajuan
    ) {
        $user = $request->user();

        $this->pastikanMasuk($pengajuan);

        $data = $request->validate([
            'keputusan' => [
                'required',
                'string',
                Rule::in(array_keys(self::KEPUTUSAN)),
            ],

            'catatan' => [
                'nullable',
                'string',
                'max:1000',
            ],

            'periksa' => [
                'nullable',
                'array',
                'max:4',
            ],

            'periksa.*' => [
                'string',
                'distinct',
                Rule::in(array_keys(self::CHECKLIST)),
            ],
        ], [
            'keputusan.required' =>
                'Pilih keputusan terlebih dahulu.',

            'catatan.max' =>
                'Catatan maksimal :max karakter.',
        ]);

        $catatan = trim(
            (string) ($data['catatan'] ?? '')
        );

        if (
            in_array(
                $data['keputusan'],
                ['perbaikan', 'tolak'],
                true
            )
            && $catatan === ''
        ) {
            return back()
                ->withInput()
                ->withErrors([
                    'catatan' =>
                        'Catatan wajib diisi agar pengirim mengetahui alasan keputusan.',
                ]);
        }

        if (
            $data['keputusan'] === 'setuju'
            && count(
                array_unique($data['periksa'] ?? [])
            ) !== count(self::CHECKLIST)
        ) {
            return back()
                ->withInput()
                ->withErrors([
                    'periksa' =>
                        'Konfirmasi seluruh pemeriksaan pada checklist sebelum menyetujui surat.',
                ]);
        }

        $putusan = self::KEPUTUSAN[
            $data['keputusan']
        ];

        $hasil = DB::transaction(function () use (
            $pengajuan,
            $user,
            $putusan,
            $catatan
        ) {
            [
                $laporan,
                $daftarModa,
                $p,
                $relasi
            ] = $this->kunciPengajuan($pengajuan);

            $this->pastikanSnapshotReview(
                $p,
                $user
            );

            $this->pastikanChrAktif(
                $p,
                $relasi
            );

            if (
                !ApprovalMultimoda::bisaPutuskan(
                    $p,
                    $relasi
                )
            ) {
                throw ValidationException::withMessages([
                    'keputusan' =>
                        'Keputusan hanya dapat diberikan pada CHR terbaru yang sedang dalam review.',
                ]);
            }

            $setuju = $putusan['status']
                === SuratOptions::DISETUJUI;

            if ($setuju) {
                $this->pastikanDokumenLengkap($p);
            }

            /*
            |--------------------------------------------------------------------------
            | SIMPAN KEPUTUSAN CHR
            |--------------------------------------------------------------------------
            */

            $p->update([
                'status' => $putusan['status'],

                'catatan_review' => $catatan !== ''
                    ? $catatan
                    : null,
            ]);

            PeninjauanSurat::create([
                'id_pengajuan_surat' =>
                    $p->id_pengajuan_surat,

                'id_user' => $user->id_user,

                'aksi' => $putusan['aksi'],

                'catatan' => $catatan !== ''
                    ? $catatan
                    : null,
            ]);

            /*
            |--------------------------------------------------------------------------
            | PERBARUI STATUS MODA
            |--------------------------------------------------------------------------
            |
            | Setuju:
            | Verifikasi 1 menjadi Verifikasi 2.
            |
            | Perbaikan atau tolak CHR:
            | Moda tetap Verifikasi 1 agar dapat
            | mengirimkan CHR pengganti.
            |
            */

            if ($setuju) {
                $relasi->update([
                    'status_pengajuan' =>
                        StatusPengajuan::V2,
                ]);
            }

            VerifikasiPengajuan::create([
                'id_rute_subsidi' =>
                    $laporan->id_rute_subsidi,

                'id_rute_subsidi_moda' =>
                    $relasi->id_rute_subsidi_moda,

                'id_user' => $user->id_user,

                'tahap_verifikasi' =>
                    StatusPengajuan::TAHAP_INTRAM,

                'status_verifikasi' =>
                    $relasi->status_pengajuan,

                'catatan_verifikasi' =>
                    'Surat CHR '
                    . $p->nomor
                    . ' moda '
                    . $relasi->nama_moda
                    . ' '
                    . $putusan['pesan']
                    . '. Siklus review '
                    . $p->siklus_review
                    . '.'
                    . (
                        $catatan !== ''
                            ? ' Catatan: ' . $catatan
                            : ''
                    ),

                'tanggal_verifikasi' => now(),
            ]);

            /*
            |--------------------------------------------------------------------------
            | SINKRONISASI LAPORAN INDUK
            |--------------------------------------------------------------------------
            */

            $statusInduk = $this->hitungStatusInduk(
                $daftarModa
            );

            $laporan->update([
                'status_pengajuan' => $statusInduk,
            ]);

            if (
                $statusInduk !== StatusPengajuan::FINAL
            ) {
                $laporan->rekomendasiAktif()
                    ->update([
                        'is_aktif' => false,
                    ]);
            }

            $semuaChr = $this->semuaChrDisetujui(
                $daftarModa
            );

            $revisiTerbuka = $this->adaRevisiTerbuka(
                $laporan
            );

            return [
                'statusInduk' => $statusInduk,

                'namaModa' => $relasi->nama_moda,

                'semuaChr' => $semuaChr,

                'revisiTerbuka' => $revisiTerbuka,

                'jumlahModa' => $daftarModa->count(),

                'jumlahDisetujui' =>
                    $daftarModa->filter(
                        fn ($m) =>
                            $this->modaSudahDisetujui($m)
                    )->count(),
            ];
        }, 3);

        $pesan = 'Surat '
            . $pengajuan->nomor
            . ' moda '
            . $hasil['namaModa']
            . ' '
            . $putusan['pesan']
            . '.';

        if ($data['keputusan'] === 'setuju') {
            $pesan .= ' '
                . $hasil['jumlahDisetujui']
                . ' dari '
                . $hasil['jumlahModa']
                . ' moda telah disetujui.';

            if ($hasil['revisiTerbuka']) {
                $pesan .=
                    ' Masih terdapat permintaan revisi Pemda yang belum dipenuhi.';
            } elseif ($hasil['semuaChr']) {
                $pesan .=
                    ' Seluruh CHR aktif telah disetujui.';
            } else {
                $pesan .=
                    ' Menunggu persetujuan CHR moda lainnya.';
            }
        }

        return $this->kembali($pengajuan)
            ->with('success', $pesan);
    }

    /*
    |--------------------------------------------------------------------------
    | PERMINTAAN REVISI PEMDA PER TUJUAN
    |--------------------------------------------------------------------------
    */

    public function revisiPemda(
        Request $request,
        PengajuanSurat $pengajuan
    ) {
        $user = $request->user();

        $this->pastikanMasuk($pengajuan);

        $rute = $pengajuan->rute;

        abort_unless(
            $rute,
            422,
            'Surat tidak terhubung ke laporan Pemda.'
        );

        $data = $request->validateWithBag('revisi', [
            'id_rute_subsidi_tujuan' => [
                'required',
                'integer',
                'min:1',
            ],

            'moda' => [
                'required',
                'array',
                'min:1',
            ],

            'moda.*' => [
                'integer',
                'distinct',
                'exists:moda,id_moda',
            ],

            'catatan' => [
                'required',
                'string',
                'max:1000',
            ],
        ], [
            'id_rute_subsidi_tujuan.required' =>
                'Pilih rute tujuan terlebih dahulu.',

            'moda.required' =>
                'Pilih minimal satu moda tambahan.',

            'catatan.required' =>
                'Catatan untuk Pemda wajib diisi.',
        ]);

        $catatan = trim(
            (string) $data['catatan']
        );

        if ($catatan === '') {
            return back()
                ->withInput()
                ->withErrors([
                    'catatan' =>
                        'Catatan untuk Pemda wajib diisi.',
                ], 'revisi');
        }

        $hasil = DB::transaction(function () use (
            $data,
            $rute,
            $pengajuan,
            $user,
            $catatan
        ) {
            /*
            |--------------------------------------------------------------------------
            | URUTAN PENGUNCIAN
            |--------------------------------------------------------------------------
            |
            | Pemda -> laporan -> moda -> CHR
            | -> tujuan -> permintaan revisi.
            |
            */

            $pemda = DataPemda::where(
                'id_pemda',
                $rute->id_pemda
            )
                ->lockForUpdate()
                ->firstOrFail();

            [
                $laporan,
                $daftarModa,
                $surat,
                $relasi
            ] = $this->kunciPengajuan($pengajuan);

            $this->pastikanSnapshotReview(
                $surat,
                $user
            );

            if (
                (int) $laporan->id_pemda
                !== (int) $pemda->id_pemda
            ) {
                throw ValidationException::withMessages([
                    'moda' =>
                        'Rujukan Pemda tidak sesuai.',
                ])->errorBag('revisi');
            }

            if (
                !$this->bisaMintaRevisi(
                    $surat,
                    $relasi
                )
            ) {
                throw ValidationException::withMessages([
                    'moda' =>
                        'Permintaan revisi hanya dapat dibuat dari CHR terbaru pada siklus aktif.',
                ])->errorBag('revisi');
            }

            $tujuan = $laporan->detailTujuan()
                ->where(
                    'id_rute_subsidi_tujuan',
                    $data['id_rute_subsidi_tujuan']
                )
                ->lockForUpdate()
                ->first();

            if (!$tujuan) {
                throw ValidationException::withMessages([
                    'id_rute_subsidi_tujuan' =>
                        'Tujuan tidak termasuk dalam laporan ini.',
                ])->errorBag('revisi');
            }

            $sudah = $tujuan->tujuanModa()
                ->with('ruteModa')
                ->lockForUpdate()
                ->get()
                ->map(
                    fn ($item) =>
                        (int) ($item->ruteModa?->id_moda ?? 0)
                )
                ->filter()
                ->unique()
                ->values();

            $diminta = PermintaanRevisi::query()
                ->untukLaporan(
                    (int) $laporan->id_rute_subsidi
                )
                ->terbuka()
                ->where(function ($q) use ($tujuan) {
                    $q->where(
                        'id_rute_subsidi_tujuan',
                        $tujuan->id_rute_subsidi_tujuan
                    )->orWhereNull(
                        'id_rute_subsidi_tujuan'
                    );
                })
                ->lockForUpdate()
                ->get()
                ->pluck('id_moda')
                ->map(fn ($id) => (int) $id);

            $pilih = collect($data['moda'])
                ->map(fn ($id) => (int) $id)
                ->unique()
                ->sort()
                ->values();

            $tidakValid = $pilih->intersect(
                $sudah->merge($diminta)
            );

            if ($tidakValid->isNotEmpty()) {
                throw ValidationException::withMessages([
                    'moda' =>
                        'Terdapat moda yang sudah tersedia atau sedang diminta pada tujuan tersebut.',
                ])->errorBag('revisi');
            }

            $namaModa = Moda::whereIn(
                'id_moda',
                $pilih
            )
                ->orderBy('id_moda')
                ->pluck('nama_moda')
                ->implode(', ');

            foreach ($pilih as $idModa) {
                $modaLama = $daftarModa->first(
                    fn ($m) =>
                        (int) $m->id_moda === $idModa
                );

                PermintaanRevisi::create([
                    'id_pemda' =>
                        $pemda->id_pemda,

                    'id_rute_asal' =>
                        $laporan->id_rute_subsidi,

                    'id_rute_subsidi_tujuan' =>
                        $tujuan->id_rute_subsidi_tujuan,

                    'id_pengajuan_surat' =>
                        $surat->id_pengajuan_surat,

                    'id_moda' => $idModa,

                    'id_rute_subsidi_moda' =>
                        $modaLama?->id_rute_subsidi_moda,

                    'id_user' => $user->id_user,

                    'catatan' => $catatan,

                    'status' =>
                        PermintaanRevisi::MENUNGGU,
                ]);
            }

            $namaTujuan = $tujuan->kabKota
                ?->nama_lengkap ?? '-';

            PeninjauanSurat::create([
                'id_pengajuan_surat' =>
                    $surat->id_pengajuan_surat,

                'id_user' => $user->id_user,

                'aksi' => SuratOptions::AKSI_REVISI,

                'catatan' =>
                    'Laporan '
                    . $laporan->nomor_laporan
                    . '. Tujuan: '
                    . $namaTujuan
                    . '. Moda tambahan: '
                    . $namaModa
                    . '. '
                    . $catatan,
            ]);

            /*
            | Permintaan revisi belum mengubah
            | relasi tujuan-moda maupun siklus CHR.
            |
            | Perubahan tersebut dilakukan ketika
            | Pemda memenuhi permintaan revisi.
            */

            return [
                'nomor' => $laporan->nomor_laporan,
                'tujuan' => $namaTujuan,
                'moda' => $namaModa,
            ];
        }, 3);

        return $this->kembali($pengajuan)
            ->with(
                'success',
                'Permintaan revisi '
                . $hasil['nomor']
                . ' untuk tujuan '
                . $hasil['tujuan']
                . ' dan moda '
                . $hasil['moda']
                . ' berhasil dikirim. Tidak ada laporan baru yang dibuat.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | PENGUNCIAN DATA APPROVAL
    |--------------------------------------------------------------------------
    */

    private function kunciPengajuan(
        PengajuanSurat $pengajuan
    ): array {
        if (!$pengajuan->id_rute_subsidi) {
            throw ValidationException::withMessages([
                'keputusan' =>
                    'CHR lama tanpa laporan hanya dapat dibaca.',
            ]);
        }

        $laporan = RuteSubsidi::where(
            'id_rute_subsidi',
            $pengajuan->id_rute_subsidi
        )
            ->lockForUpdate()
            ->firstOrFail();

        $daftarModa = $laporan->ruteModa()
            ->orderBy('id_rute_subsidi_moda')
            ->lockForUpdate()
            ->get();

        $p = PengajuanSurat::where(
            'id_pengajuan_surat',
            $pengajuan->id_pengajuan_surat
        )
            ->lockForUpdate()
            ->firstOrFail();

        $this->pastikanMasuk($p);

        if (
            (int) $p->id_rute_subsidi
            !== (int) $laporan->id_rute_subsidi
        ) {
            throw ValidationException::withMessages([
                'keputusan' =>
                    'Rujukan laporan berubah. Muat ulang halaman.',
            ]);
        }

        $relasi = $daftarModa->first(
            fn ($m) =>
                (int) $m->id_rute_subsidi_moda
                    === (int) $p->id_rute_subsidi_moda
                && (int) $m->id_moda
                    === (int) $p->id_moda
        );

        if (!$relasi) {
            throw ValidationException::withMessages([
                'keputusan' =>
                    'Relasi moda CHR tidak valid.',
            ]);
        }

        return [
            $laporan,
            $daftarModa,
            $p,
            $relasi,
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | VALIDASI CHR AKTIF DAN TERBARU
    |--------------------------------------------------------------------------
    */

    private function pastikanChrAktif(
        PengajuanSurat $p,
        RuteSubsidiModa $relasi
    ): void {
        if (
            !ApprovalMultimoda::siklusAktif(
                $p,
                $relasi
            )
            || !$this->chrTerbaru(
                $p,
                $relasi
            )
        ) {
            throw ValidationException::withMessages([
                'keputusan' =>
                    'CHR ini bukan CHR terbaru pada siklus aktif dan hanya dapat dibaca.',
            ]);
        }
    }

    private function chrTerbaru(
        PengajuanSurat $p,
        RuteSubsidiModa $relasi
    ): bool {
        if (
            !ApprovalMultimoda::siklusAktif(
                $p,
                $relasi
            )
        ) {
            return false;
        }

        $terbaru = $relasi
            ->pengajuanSuratSiklusAktif()
            ->orderByDesc('id_pengajuan_surat')
            ->first();

        return $terbaru !== null
            && ApprovalMultimoda::siklusAktif(
                $terbaru,
                $relasi
            )
            && (int) $terbaru->id_pengajuan_surat
                === (int) $p->id_pengajuan_surat;
    }

    /*
    |--------------------------------------------------------------------------
    | VALIDASI DOKUMEN WAJIB
    |--------------------------------------------------------------------------
    */

    private function pastikanDokumenLengkap(
        PengajuanSurat $p
    ): void {
        $dokumen = $p->dokumen()
            ->lockForUpdate()
            ->get();

        $disk = Storage::disk('local');

        foreach (SuratOptions::JENIS as $kode => $jenis) {
            if (!$jenis['wajib']) {
                continue;
            }

            $d = $dokumen->firstWhere(
                'jenis',
                $kode
            );

            if (!$d) {
                throw ValidationException::withMessages([
                    'keputusan' =>
                        $jenis['nama']
                        . ' belum tersedia.',
                ]);
            }

            if (
                trim((string) $d->nomor_surat) === ''
            ) {
                throw ValidationException::withMessages([
                    'keputusan' =>
                        'Nomor '
                        . $jenis['nama']
                        . ' belum diisi.',
                ]);
            }

            $path = trim(
                (string) $d->path_file
            );

            if (
                $path === ''
                || !$disk->exists($path)
                || $disk->size($path) <= 0
            ) {
                throw ValidationException::withMessages([
                    'keputusan' =>
                        'Berkas '
                        . $jenis['nama']
                        . ' tidak ditemukan atau kosong.',
                ]);
            }
        }
    }

    /*
    |--------------------------------------------------------------------------
    | AGREGASI STATUS LAPORAN INDUK
    |--------------------------------------------------------------------------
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

        if (
            $this->semuaChrDisetujui($daftarModa)
        ) {
            return StatusPengajuan::V2;
        }

        return StatusPengajuan::V1;
    }

    /*
    |--------------------------------------------------------------------------
    | STATUS PERSETUJUAN CHR
    |--------------------------------------------------------------------------
    */

    private function modaSudahDisetujui(
        RuteSubsidiModa $relasi
    ): bool {
        if (
            !in_array(
                $relasi->status_pengajuan,
                [
                    StatusPengajuan::V2,
                    StatusPengajuan::FINAL,
                ],
                true
            )
        ) {
            return false;
        }

        $chr = $relasi
            ->pengajuanSuratSiklusAktif()
            ->orderByDesc('id_pengajuan_surat')
            ->first();

        return $chr !== null
            && ApprovalMultimoda::siklusAktif(
                $chr,
                $relasi
            )
            && $chr->status
                === SuratOptions::DISETUJUI;
    }

    private function semuaChrDisetujui(
        $daftarModa
    ): bool {
        return $daftarModa->isNotEmpty()
            && $daftarModa->every(
                fn ($m) =>
                    $this->modaSudahDisetujui($m)
            );
    }

    private function adaRevisiTerbuka(
        RuteSubsidi $laporan
    ): bool {
        return PermintaanRevisi::query()
            ->untukLaporan(
                (int) $laporan->id_rute_subsidi
            )
            ->terbuka()
            ->exists();
    }

    /*
    |--------------------------------------------------------------------------
    | KELAYAKAN PERMINTAAN REVISI
    |--------------------------------------------------------------------------
    */

    private function bisaMintaRevisi(
        PengajuanSurat $p,
        RuteSubsidiModa $relasi
    ): bool {
        if (!$this->chrTerbaru($p, $relasi)) {
            return false;
        }

        if (
            $p->status === SuratOptions::DALAM_REVIEW
        ) {
            return $relasi->status_pengajuan
                === StatusPengajuan::V1;
        }

        if (
            $p->status === SuratOptions::DISETUJUI
        ) {
            return in_array(
                $relasi->status_pengajuan,
                [
                    StatusPengajuan::V2,
                    StatusPengajuan::FINAL,
                ],
                true
            );
        }

        return false;
    }

    /*
    |--------------------------------------------------------------------------
    | DETAIL SURAT CHR
    |--------------------------------------------------------------------------
    */

    private function pastikanSnapshotReview(
        PengajuanSurat $p,
        $user
    ): void {
        abort_unless($user, 403);

        $hasil = ChrHistoris::baca(
            $p,
            $user
        );

        abort_unless(
            in_array(
                $hasil['status'],
                [
                    ChrHistoris::VALID,
                    ChrHistoris::LEGACY,
                ],
                true
            ),
            422,
            'Snapshot CHR tidak dapat diverifikasi. Hubungi administrator.'
        );
    }

    private function detail(
        PengajuanSurat $p
    ): array {
        $p->load([
            'dokumen',
            'user',
            'moda',
            'rute',
            'ruteModa',
            'peninjauan.user',
            'rekomendasi',
        ]);

        $rute = $p->rute;

        $isi = [
            'pengajuan' => $p,
            'checklist' => [],
            'rute' => null,
            'ruteInduk' => $rute,
            'relasiModa' => null,
            'statusInduk' => $rute?->status_pengajuan,
            'statusModa' => null,
            'jumlahModaInduk' => 0,
            'jumlahTujuanModa' => 0,
            'jumlahChrDisetujui' => 0,
            'siklusReview' => (int) $p->siklus_review,
            'siklusAktif' => false,
            'chrTerbaru' => false,
            'historis' => false,
            'relasiValid' => false,
            'bisaMulai' => false,
            'bisaPutuskan' => false,
            'bisaMintaRevisi' => false,
            'bisaSrt' => false,
            'semuaChrDisetujui' => false,
            'adaRevisiTerbuka' => false,
            'permintaan' => collect(),
            'modaTambahan' => collect(),
            'tujuanRevisi' => collect(),
            'daftarModaInduk' => collect(),
            'pesanRiwayat' => null,
        ];

        $wilayah = $rute
            ? ($rute->kabKotaAsal->nama_lengkap ?? '')
            : '';

        $modaNama = mb_strtolower(
            $p->moda->nama_moda ?? 'moda'
        );

        foreach (
            self::CHECKLIST as $k => [$judul, $uraian]
        ) {
            $isi['checklist'][$k] = [
                $judul,
                strtr($uraian, [
                    '{moda}' => $modaNama,
                    '{wilayah}' => $wilayah ?: 'terkait',
                ]),
            ];
        }

        /*
        |--------------------------------------------------------------------------
        | RIWAYAT PENINJAUAN CHR
        |--------------------------------------------------------------------------
        */

        $riwayat = collect();

        foreach ($p->peninjauan as $x) {
            $riwayat->push([
                'judul' => $x->aksi,

                'oleh' => 'User INTRAM · '
                    . ($x->user->full_name ?? '-'),

                'waktu' => $x->created_at,

                'catatan' => $x->catatan,
            ]);
        }

        $riwayat->push([
            'judul' => 'Surat dikirim',

            'oleh' =>
                ($p->user->full_name ?? 'User Moda')
                . ' → User INTRAM',

            'waktu' => $p->dikirim_at,

            'catatan' => null,
        ]);

        $riwayat->push([
            'judul' => 'Berkas diunggah',

            'oleh' => $p->dokumen->count()
                . ' berkas pada pengajuan ini',

            'waktu' => $p->dokumen->min('created_at'),

            'catatan' => null,
        ]);

        $isi['riwayatSurat'] = $riwayat
            ->sortByDesc(
                fn ($e) => optional($e['waktu'])
                    ->getTimestamp() ?? 0
            )
            ->values();

        /*
        |--------------------------------------------------------------------------
        | CHR LAMA TANPA LAPORAN
        |--------------------------------------------------------------------------
        */

        if (!$rute) {
            $isi['pesanRiwayat'] =
                'Surat lama tanpa rujukan laporan. Hanya dapat dibaca.';

            return $isi;
        }

        $relasi = ApprovalMultimoda::relasiModa(
            $p,
            $rute
        );

        /*
        |--------------------------------------------------------------------------
        | RELASI MODA TIDAK VALID
        |--------------------------------------------------------------------------
        */

        if (!$relasi) {
            $isi['pesanRiwayat'] =
                'Relasi moda CHR tidak tersedia atau tidak valid. Surat hanya dapat dibaca.';

            return $isi;
        }

        /*
        |--------------------------------------------------------------------------
        | DETAIL SESUAI CAKUPAN MODA
        |--------------------------------------------------------------------------
        */

        $isi = array_replace(
            $isi,
            ApprovalMultimoda::detail(
                $rute,
                $p
            )
        );

        $isi['relasiValid'] = true;

        $isi['chrTerbaru'] = $this->chrTerbaru(
            $p,
            $relasi
        );

        $isi['historis'] =
            (int) $p->siklus_review > 0
            && (int) $p->siklus_review
                < (int) $relasi->siklus_review;

        $isi['bisaMulai'] =
            $isi['chrTerbaru']
            && ApprovalMultimoda::bisaMulai(
                $p,
                $relasi
            );

        $isi['bisaPutuskan'] =
            $isi['chrTerbaru']
            && ApprovalMultimoda::bisaPutuskan(
                $p,
                $relasi
            );

        $isi['bisaMintaRevisi'] =
            $this->bisaMintaRevisi(
                $p,
                $relasi
            );

        if (!$isi['siklusAktif']) {
            $isi['pesanRiwayat'] =
                'CHR bukan bagian dari siklus review aktif. Sumber data pemeriksaan mengikuti kondisi snapshot.';
        } elseif (!$isi['chrTerbaru']) {
            $isi['pesanRiwayat'] =
                'CHR telah memiliki pengajuan pengganti dan hanya dapat dibaca.';
        }

        /*
        |--------------------------------------------------------------------------
        | RINGKASAN SELURUH MODA LAPORAN
        |--------------------------------------------------------------------------
        */

        $daftarModa = $rute->ruteModa()
            ->with('moda')
            ->orderBy('id_moda')
            ->get();

        $isi['daftarModaInduk'] = $daftarModa;

        $isi['jumlahModaInduk'] =
            $daftarModa->count();

        $isi['jumlahChrDisetujui'] =
            $daftarModa->filter(
                fn ($m) =>
                    $this->modaSudahDisetujui($m)
            )->count();

        $isi['semuaChrDisetujui'] =
            $this->semuaChrDisetujui(
                $daftarModa
            );

        /*
        |--------------------------------------------------------------------------
        | RIWAYAT REVISI KHUSUS LAPORAN
        |--------------------------------------------------------------------------
        */

        $isi['permintaan'] =
            PermintaanRevisi::with([
                'moda',
                'ruteBaru',
                'tujuan.kabKota',
                'ruteModa',
                'peminta',
            ])
                ->untukLaporan(
                    (int) $rute->id_rute_subsidi
                )
                ->orderByDesc(
                    'id_permintaan_revisi'
                )
                ->get();

        $isi['adaRevisiTerbuka'] =
            $isi['permintaan']->contains(
                fn ($x) => $x->terbuka
            );

        /*
        |--------------------------------------------------------------------------
        | KELAYAKAN SRT
        |--------------------------------------------------------------------------
        |
        | Data kelayakan disediakan untuk Blade.
        | Endpoint penerbitan SRT diperbarui
        | secara terpisah pada tahap 09.
        |
        */

        $isi['bisaSrt'] =
            $isi['siklusAktif']
            && $isi['chrTerbaru']
            && $p->status === SuratOptions::DISETUJUI
            && $isi['semuaChrDisetujui']
            && !$isi['adaRevisiTerbuka']
            && in_array(
                $rute->status_pengajuan,
                [
                    StatusPengajuan::V2,
                    StatusPengajuan::FINAL,
                ],
                true
            );

        /*
        |--------------------------------------------------------------------------
        | OPSI REVISI PER TUJUAN
        |--------------------------------------------------------------------------
        */

        $semuaModa = Moda::orderBy(
            'id_moda'
        )->get();

        $tujuanInduk = $rute->detailTujuan()
            ->with([
                'kabKota',
                'tujuanModa.ruteModa',
            ])
            ->get()
            ->sortBy(
                fn ($t) =>
                    $t->kabKota?->nama_kab_kota ?? ''
            )
            ->values();

        $isi['tujuanRevisi'] =
            $tujuanInduk->map(function ($tujuan) use (
                $semuaModa,
                $isi
            ) {
                $idTujuan = (int) $tujuan
                    ->id_rute_subsidi_tujuan;

                $sudah = $tujuan->tujuanModa
                    ->map(
                        fn ($item) =>
                            (int) (
                                $item->ruteModa?->id_moda
                                ?? 0
                            )
                    )
                    ->filter()
                    ->unique()
                    ->values();

                $diminta = $isi['permintaan']
                    ->filter(
                        fn ($x) =>
                            $x->terbuka
                            && (
                                $x->id_rute_subsidi_tujuan
                                    === null
                                || (int) $x
                                    ->id_rute_subsidi_tujuan
                                    === $idTujuan
                            )
                    )
                    ->pluck('id_moda')
                    ->map(fn ($id) => (int) $id);

                return [
                    'id' => $idTujuan,

                    'nama' =>
                        $tujuan->kabKota
                            ?->nama_lengkap ?? '-',

                    'moda' => $semuaModa->map(
                        function ($m) use (
                            $sudah,
                            $diminta
                        ) {
                            $id = (int) $m->id_moda;

                            $tersedia = $sudah->contains(
                                $id
                            );

                            $menunggu = $diminta->contains(
                                $id
                            );

                            return [
                                'id' => $id,

                                'nama' => $m->nama_moda,

                                'sudah' => $tersedia,

                                'diminta' => $menunggu,

                                'bisaDipilih' =>
                                    !$tersedia
                                    && !$menunggu,
                            ];
                        }
                    )->values(),
                ];
            });

        /*
        | Form revisi Blade lama belum mengirimkan
        | ID tujuan. Kosongkan opsi lama agar tidak
        | mendorong pengiriman revisi tanpa tujuan.
        */

        $isi['modaTambahan'] = collect();

        return $isi;
    }

    /*
    |--------------------------------------------------------------------------
    | QUERY CHR AKTIF DAN TERBARU
    |--------------------------------------------------------------------------
    */

    private function queryAktif()
    {
        return PengajuanSurat::query()
            ->where(
                'pengajuan_surat.siklus_review',
                '>',
                0
            )
            ->whereExists(function ($q) {
                $q->selectRaw('1')
                    ->from('rute_subsidi_moda as rm')
                    ->whereColumn(
                        'rm.id_rute_subsidi_moda',
                        'pengajuan_surat.id_rute_subsidi_moda'
                    )
                    ->whereColumn(
                        'rm.id_rute_subsidi',
                        'pengajuan_surat.id_rute_subsidi'
                    )
                    ->whereColumn(
                        'rm.id_moda',
                        'pengajuan_surat.id_moda'
                    )
                    ->whereColumn(
                        'rm.siklus_review',
                        'pengajuan_surat.siklus_review'
                    );
            })
            ->whereNotExists(function ($q) {
                $q->selectRaw('1')
                    ->from('pengajuan_surat as baru')
                    ->whereColumn(
                        'baru.id_rute_subsidi_moda',
                        'pengajuan_surat.id_rute_subsidi_moda'
                    )
                    ->whereColumn(
                        'baru.siklus_review',
                        'pengajuan_surat.siklus_review'
                    )
                    ->whereColumn(
                        'baru.id_pengajuan_surat',
                        '>',
                        'pengajuan_surat.id_pengajuan_surat'
                    );
            });
    }

    /*
    |--------------------------------------------------------------------------
    | FILTER PARAMETER
    |--------------------------------------------------------------------------
    */

    private function parameter(
        Request $request,
        string $nama
    ): string {
        $nilai = $request->query(
            $nama,
            ''
        );

        return is_scalar($nilai)
            ? trim((string) $nilai)
            : '';
    }

    private function filter(
        Request $r
    ): array {
        $moda = $this->parameter($r, 'moda');

        $status = $this->parameter($r, 'status');

        $periode = $this->parameter($r, 'periode');

        $siklus = $this->parameter($r, 'siklus');

        return [
            'q' => mb_substr(
                $this->parameter($r, 'q'),
                0,
                200
            ),

            'moda' => ctype_digit($moda)
                && (int) $moda > 0
                && Moda::where(
                    'id_moda',
                    (int) $moda
                )->exists()
                    ? (int) $moda
                    : null,

            'status' => (
                $status !== 'draf'
                && array_key_exists(
                    $status,
                    SuratOptions::STATUS_OPSI
                )
            ) ? $status : null,

            'periode' => preg_match(
                '/^\d{4}-(0[1-9]|1[0-2])$/',
                $periode
            ) ? $periode : null,

            'siklus' => in_array(
                $siklus,
                ['aktif', 'riwayat'],
                true
            ) ? $siklus : null,
        ];
    }

    private function terapkanPeriode(
        $query,
        ?string $periode
    ): void {
        if ($periode) {
            $query->whereYear(
                'dikirim_at',
                (int) substr($periode, 0, 4)
            )->whereMonth(
                'dikirim_at',
                (int) substr($periode, 5, 2)
            );
        }
    }

    /*
    |--------------------------------------------------------------------------
    | QUERY DAFTAR APPROVAL
    |--------------------------------------------------------------------------
    */

    private function query(array $f)
    {
        $q = PengajuanSurat::query()
            ->with([
                'user',
                'moda',
                'rute.kabKotaAsal',
                'ruteModa',
            ])
            ->where(
                'status',
                '!=',
                SuratOptions::DRAF
            );

        if ($f['q'] !== '') {
            $like = '%'
                . addcslashes(
                    $f['q'],
                    '\\%_'
                )
                . '%';

            $q->where(function ($w) use (
                $f,
                $like
            ) {
                $w->whereHas(
                    'user',
                    function ($u) use ($like) {
                        $u->where(
                            'full_name',
                            'like',
                            $like
                        )->orWhere(
                            'instansi',
                            'like',
                            $like
                        );
                    }
                )->orWhereHas(
                    'rute.kabKotaAsal',
                    fn ($k) => $k->where(
                        'nama_kab_kota',
                        'like',
                        $like
                    )
                )->orWhereHas(
                    'moda',
                    fn ($m) => $m->where(
                        'nama_moda',
                        'like',
                        $like
                    )
                );

                /*
                | Pencarian nomor laporan LP.
                */

                if (
                    preg_match(
                        '/^LP-?(?:(\d{4})-)?(\d{1,9})$/i',
                        $f['q'],
                        $m
                    )
                ) {
                    $w->orWhereHas(
                        'rute',
                        function ($r) use ($m) {
                            $r->where(
                                'id_rute_subsidi',
                                (int) $m[2]
                            );

                            if (!empty($m[1])) {
                                $r->whereYear(
                                    'tanggal_pengajuan',
                                    (int) $m[1]
                                );
                            }
                        }
                    );
                }

                /*
                | Pencarian nomor Surat CHR.
                */

                if (
                    preg_match(
                        '/^(?:SR-?)?(?:(\d{4})-)?(\d{1,9})$/i',
                        $f['q'],
                        $m
                    )
                ) {
                    $w->orWhere(
                        function ($s) use ($m) {
                            $s->where(
                                'id_pengajuan_surat',
                                (int) $m[2]
                            );

                            if (!empty($m[1])) {
                                $s->whereYear(
                                    'created_at',
                                    (int) $m[1]
                                );
                            }
                        }
                    );
                }
            });
        }

        if ($f['moda']) {
            $q->where(
                'id_moda',
                $f['moda']
            );
        }

        if ($f['status']) {
            $q->where(
                'status',
                SuratOptions::STATUS_OPSI[
                    $f['status']
                ]
            );
        }

        if ($f['siklus'] === 'aktif') {
            $q->whereIn(
                'id_pengajuan_surat',
                $this->queryAktif()
                    ->select('id_pengajuan_surat')
            );
        }

        if ($f['siklus'] === 'riwayat') {
            $q->whereNotIn(
                'id_pengajuan_surat',
                $this->queryAktif()
                    ->select('id_pengajuan_surat')
            );
        }

        $this->terapkanPeriode(
            $q,
            $f['periode']
        );

        return $q
            ->orderByDesc('dikirim_at')
            ->orderByDesc('id_pengajuan_surat');
    }

    /*
    |--------------------------------------------------------------------------
    | PENGAMAN DAN REDIRECT
    |--------------------------------------------------------------------------
    */

    private function pastikanMasuk(
        PengajuanSurat $pengajuan
    ): void {
        abort_if(
            $pengajuan->status === SuratOptions::DRAF,
            404
        );
    }

    private function kembali(
        PengajuanSurat $pengajuan
    ) {
        return redirect(
            route('approval.index', [
                'pilih' =>
                    $pengajuan->id_pengajuan_surat,
            ]) . '#detail'
        );
    }
}
