<?php

namespace App\Http\Controllers;

use App\Models\Moda;
use App\Models\RekomendasiTeknis;
use App\Models\RuteSubsidi;
use App\Models\VerifikasiPengajuan;
use App\Support\Paginasi;
use App\Support\Permohonan;
use App\Support\StatusPengajuan;
use App\Support\SuratOptions;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class RekomendasiController extends Controller
{
    private const PER_HALAMAN = 10;

    private const STATUS_OPSI = [
        'menunggu-chr' => 'Menunggu Seluruh CHR',
        'ditolak' => 'Terkunci - Ada Penolakan',
        'menunggu-rt' => 'Menunggu Rekomendasi Teknis',
        'terunggah' => 'Rekomendasi Teknis terunggah',
    ];

    public function index(Request $request)
    {
        $f = $this->filter($request);

        $data = RuteSubsidi::query()
            ->whereIn(
                'status_pengajuan',
                StatusPengajuan::GRUP['disetujui']
            )
            ->with([
                'kabKotaAsal.provinsi',
                'kabKotaAsal.wilayah',
                'moda',
                'ruteModa.moda',
                'ruteModa.pengajuanSurat',
                'pengajuanSurat',
                'rekomendasi',
            ])
            ->when($f['q'] !== '', function ($q) use ($f) {
                $like = '%'
                    . addcslashes($f['q'], '\\%_')
                    . '%';

                $q->where(function ($w) use ($f, $like) {
                    $w->whereHas(
                        'kabKotaAsal',
                        function ($k) use ($like) {
                            $k->where(
                                'nama_kab_kota',
                                'like',
                                $like
                            )->orWhereHas(
                                'provinsi',
                                fn ($p) => $p->where(
                                    'nama_provinsi',
                                    'like',
                                    $like
                                )
                            );
                        }
                    );

                    if (preg_match(
                        '/^(?:LP-?)?(?:\d{4}-?)?(\d{1,9})$/i',
                        $f['q'],
                        $m
                    )) {
                        $w->orWhere(
                            'id_rute_subsidi',
                            (int) $m[1]
                        );
                    }
                });
            })
            ->when($f['moda'], function ($q, $m) {
                $q->where(function ($w) use ($m) {
                    $w->where('id_moda', $m)
                        ->orWhereHas(
                            'ruteModa',
                            fn ($rm) => $rm->where(
                                'id_moda',
                                $m
                            )
                        );
                });
            })
            ->orderByDesc('updated_at')
            ->orderByDesc('id_rute_subsidi')
            ->get();

        $data = $data->filter(function ($item) use ($f) {
            return match ($f['status']) {
                'menunggu-chr' => !$item->layak_srt
                    && !$item->ada_penolakan_moda,
                'menunggu-rt' => $item->layak_srt
                    && !$item->rekomendasi_terbaru,
                'ditolak' => $item->ada_penolakan_moda,
                'terunggah' => $item->layak_srt
                    && $item->rekomendasi_terbaru !== null,
                default => true,
            };
        })->values();

        $page = \Illuminate\Pagination\LengthAwarePaginator::resolveCurrentPage();

        $data = new \Illuminate\Pagination\LengthAwarePaginator(
            $data->forPage($page, self::PER_HALAMAN)->values(),
            $data->count(),
            self::PER_HALAMAN,
            $page,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        return view('hasil.index', [
            'data' => $data,
            'filter' => $f,
            'modaOpsi' => Moda::orderBy('id_moda')->get(),
            'statusOpsi' => self::STATUS_OPSI,
            'halaman' => Paginasi::nomor(
                $data->currentPage(),
                $data->lastPage()
            ),
            'bisaUnggah' => $request->user()
                ->bisa('rekomendasi_teknis.unggah'),
        ]);
    }

    /**
     * Detail laporan dan rekomendasi teknis.
     */
    public function show(Request $request, RuteSubsidi $rute)
    {
        $this->pastikanLaporan($rute);

        $rute->load([
            'pengajuanSurat.dokumen',
            'pengajuanSurat.user',
            'rekomendasi.user',
            'rekomendasiInduk.user',
            'tujuan',
            'detailKomoditasTujuan',
            'ruteModa.moda',
                'ruteModa.pengajuanSurat',
        ]);

        $chr = $rute->pengajuanSurat
            ->sortByDesc('id_pengajuan_surat')
            ->first(
                fn ($p) => $p->status
                    === SuratOptions::DISETUJUI
            );

        return view(
            'hasil.show',
            Permohonan::detail($rute) + [
                'chr' => $chr,
                'chrTerakhir' => $rute->chr_terbaru,
                'rt' => $rute->rekomendasi_terbaru,
                'bisaUnggah' => $request->user()
                    ->bisa('rekomendasi_teknis.unggah'),
                'maksMb' => intdiv(
                    SuratOptions::MAKS_KB,
                    1024
                ),
            ]
        );
    }

    /**
     * Unggah atau perbarui satu SRT untuk satu laporan induk.
     */
    public function simpan(
        Request $request,
        RuteSubsidi $rute
    ) {
        $user = $request->user();

        $this->pastikanLaporan($rute);

        $data = $request->validate([
            'nomor_surat' => [
                'required',
                'string',
                'max:100',
            ],
            'berkas' => [
                'required',
                'file',
                'mimes:pdf',
                'max:' . SuratOptions::MAKS_KB,
            ],
            'catatan' => [
                'nullable',
                'string',
                'max:1000',
            ],
        ], [
            'nomor_surat.required' => 'Nomor surat wajib diisi.',
            'nomor_surat.max' => 'Nomor surat maksimal :max karakter.',
            'berkas.required' => 'Pilih berkas Surat Rekomendasi Teknis (PDF).',
            'berkas.mimes' => 'Berkas harus berformat PDF.',
            'berkas.max' => 'Ukuran berkas maksimal '
                . intdiv(SuratOptions::MAKS_KB, 1024)
                . ' MB.',
            'berkas.uploaded' => 'Berkas gagal diunggah. Periksa batas upload server.',
            'catatan.max' => 'Catatan maksimal :max karakter.',
        ]);

        $nomorSurat = trim((string) $data['nomor_surat']);
        $catatan = trim((string) ($data['catatan'] ?? ''));

        if ($nomorSurat === '') {
            return back()->withInput()->withErrors([
                'nomor_surat' => 'Nomor surat wajib diisi.',
            ]);
        }

        $file = $request->file('berkas');

        $baru = null;
        $usang = null;
        $mengganti = false;

        try {
            DB::transaction(function () use (
                $rute,
                $user,
                $file,
                $nomorSurat,
                $catatan,
                &$baru,
                &$usang,
                &$mengganti
            ) {
                // Kunci laporan induk.
                $laporan = RuteSubsidi::where(
                    'id_rute_subsidi',
                    $rute->id_rute_subsidi
                )->lockForUpdate()->firstOrFail();

                /*
                 * VALIDASI CHR MULTIMODA
                 */

                $daftarModa = $laporan->ruteModa()
                    ->lockForUpdate()
                    ->get();

                $laporan->setRelation('ruteModa', $daftarModa);
                $laporan->load('pengajuanSurat', 'rekomendasi');

                if (!$laporan->layak_srt) {
                    throw ValidationException::withMessages([
                        'berkas' => $laporan->ada_penolakan_moda
                            ? 'SRT tidak dapat diterbitkan karena terdapat penolakan Moda atau CHR.'
                            : 'Seluruh Moda dan CHR pada siklus aktif harus disetujui sebelum SRT diunggah.',
                    ]);
                }

                $chrTerpilih = null;

                if ($daftarModa->isNotEmpty()) {

                    foreach ($daftarModa as $relasi) {

                        if (!in_array(
                            $relasi->status_pengajuan,
                            [
                                StatusPengajuan::V2,
                                StatusPengajuan::FINAL,
                            ],
                            true
                        )) {
                            throw ValidationException::withMessages([
                                'berkas' => 'Seluruh Moda harus mencapai Verifikasi 2 sebelum SRT diunggah.',
                            ]);
                        }

                        $chrModa = $relasi
                            ->pengajuanSuratSiklusAktif()
                            ->orderByDesc('id_pengajuan_surat')
                            ->lockForUpdate()
                            ->first();

                        if (!$chrModa || $chrModa->status !== SuratOptions::DISETUJUI) {
                            throw ValidationException::withMessages([
                                'berkas' => 'Seluruh CHR dari setiap Moda pada siklus aktif harus disetujui terlebih dahulu.',
                            ]);
                        }

                        if (!$chrTerpilih) {
                            $chrTerpilih = $chrModa;
                        }
                    }

                } else {

                    // Kompatibilitas laporan satu Moda lama.
                    $chrTerpilih = $laporan->pengajuanSurat()
                        ->where(
                            'status',
                            SuratOptions::DISETUJUI
                        )
                        ->orderByDesc('id_pengajuan_surat')
                        ->lockForUpdate()
                        ->first();

                    if (!$chrTerpilih) {
                        throw ValidationException::withMessages([
                            'berkas' => 'Surat CHR harus disetujui sebelum SRT diunggah.',
                        ]);
                    }

                    if (
                        $laporan->id_moda !== null
                        && (int) $chrTerpilih->id_moda
                            !== (int) $laporan->id_moda
                    ) {
                        throw ValidationException::withMessages([
                            'berkas' => 'Moda Surat CHR tidak sesuai dengan laporan.',
                        ]);
                    }
                }

                /*
                 * CARI SATU SRT BERDASARKAN LAPORAN INDUK
                 */

                $lama = RekomendasiTeknis::where(
                    'id_rute_subsidi',
                    $laporan->id_rute_subsidi
                )
                    ->orderByDesc('id_rekomendasi_teknis')
                    ->lockForUpdate()
                    ->first();

                // Dukungan SRT lama yang belum punya relasi induk.
                if (!$lama) {
                    $lama = RekomendasiTeknis::whereNull(
                        'id_rute_subsidi'
                    )
                        ->whereHas(
                            'pengajuan',
                            fn ($q) => $q->where(
                                'id_rute_subsidi',
                                $laporan->id_rute_subsidi
                            )
                        )
                        ->orderByDesc('id_rekomendasi_teknis')
                        ->lockForUpdate()
                        ->first();
                }

                $mengganti = $lama !== null;

                if (
                    !$lama
                    && $laporan->status_pengajuan
                        !== StatusPengajuan::V2
                ) {
                    throw ValidationException::withMessages([
                        'berkas' => 'Laporan harus berstatus Verifikasi 2 sebelum SRT pertama diunggah.',
                    ]);
                }

                if (
                    $lama
                    && $laporan->status_pengajuan
                        !== StatusPengajuan::FINAL
                ) {
                    throw ValidationException::withMessages([
                        'berkas' => 'Status laporan dan SRT tidak konsisten.',
                    ]);
                }

                /*
                 * SIMPAN BERKAS
                 */

                $baru = $file->store(
                    "rekomendasi_teknis/{$laporan->id_rute_subsidi}",
                    'local'
                );

                $disk = Storage::disk('local');

                if (
                    !is_string($baru)
                    || $baru === ''
                    || !$disk->exists($baru)
                    || $disk->size($baru) <= 0
                ) {
                    throw ValidationException::withMessages([
                        'berkas' => 'Berkas gagal disimpan pada server.',
                    ]);
                }

                $atribut = [
                    'id_pengajuan_surat' =>
                        $lama?->id_pengajuan_surat
                        ?? $chrTerpilih->id_pengajuan_surat,

                    'id_rute_subsidi' =>
                        $laporan->id_rute_subsidi,

                    'is_aktif' => true,
                    'id_user' => $user->id_user,
                    'nama_file' => $file->getClientOriginalName(),
                    'nomor_surat' => $nomorSurat,
                    'path_file' => $baru,
                    'ukuran' => $disk->size($baru),
                    'catatan' => $catatan !== ''
                        ? $catatan
                        : null,
                ];

                /*
                 * SATU SRT AKTIF PER LAPORAN INDUK
                 */

                $laporan->rekomendasiInduk()
                    ->where('is_aktif', true)
                    ->update([
                        'is_aktif' => false,
                    ]);

                if ($lama) {

                    $usang = $lama->path_file;

                    $lama->update($atribut);

                } else {

                    RekomendasiTeknis::create($atribut);

                    $laporan->update([
                        'status_pengajuan' =>
                            StatusPengajuan::FINAL,
                    ]);

                    VerifikasiPengajuan::create([
                        'id_rute_subsidi' =>
                            $laporan->id_rute_subsidi,

                        'id_user' => $user->id_user,

                        'tahap_verifikasi' =>
                            StatusPengajuan::TAHAP_INTRAM,

                        'status_verifikasi' =>
                            StatusPengajuan::FINAL,

                        'catatan_verifikasi' =>
                            'Satu Surat Rekomendasi Teknis laporan induk diunggah INTRAM.',

                        'tanggal_verifikasi' => now(),
                    ]);
                }
            });

        } catch (ValidationException $e) {

            $this->bersihkanBerkas($baru);

            throw $e;

        } catch (\Throwable $e) {

            $this->bersihkanBerkas($baru);

            report($e);

            return back()->with(
                'error',
                'Surat Rekomendasi Teknis gagal disimpan. Silakan coba kembali.'
            );
        }

        // Hapus berkas lama setelah transaksi berhasil.
        if ($usang && $usang !== $baru) {
            $this->bersihkanBerkas($usang);
        }

        $pesan = $mengganti
            ? 'Surat Rekomendasi Teknis berhasil diperbarui. Status laporan tetap Verifikasi Final.'
            : 'Satu Surat Rekomendasi Teknis berhasil diunggah untuk seluruh Moda pada laporan.';

        return redirect()
            ->route(
                'hasil.show',
                $rute->id_rute_subsidi
            )
            ->with('success', $pesan);
    }

    /**
     * Pratinjau atau unduh SRT.
     */
    public function dokumen(
        Request $request,
        RekomendasiTeknis $rekomendasi
    ) {
        $user = $request->user();

        abort_unless(
            $user && $rekomendasi->bisaDiaksesOleh($user),
            404
        );

        $disk = Storage::disk('local');

        abort_unless(
            is_string($rekomendasi->path_file)
            && $rekomendasi->path_file !== ''
            && $disk->exists($rekomendasi->path_file),
            404
        );

        return $request->boolean('unduh')
            ? $disk->download(
                $rekomendasi->path_file,
                $rekomendasi->nama_file
            )
            : $disk->response(
                $rekomendasi->path_file,
                $rekomendasi->nama_file
            );
    }

    /**
     * Hapus berkas sementara atau berkas lama.
     */
    private function bersihkanBerkas($path): void
    {
        if (!is_string($path) || $path === '') {
            return;
        }

        try {
            Storage::disk('local')->delete($path);
        } catch (\Throwable $e) {
            report($e);
        }
    }

    /**
     * Hanya laporan yang sudah disetujui Moda.
     */
    private function pastikanLaporan(
        RuteSubsidi $rute
    ): void {
        abort_unless(
            $rute->grup_status === 'disetujui',
            404
        );
    }

    private function filter(Request $r): array
    {
        $moda = (string) $r->query('moda', '');
        $status = (string) $r->query('status', '');

        return [
            'q' => trim((string) $r->query('q', '')),

            'moda' => ctype_digit($moda)
                ? (int) $moda
                : null,

            'status' => array_key_exists(
                $status,
                self::STATUS_OPSI
            ) ? $status : null,
        ];
    }
}
