<?php

namespace App\Http\Requests;

use App\Models\KabKota;
use App\Models\Provinsi;
use App\Models\MasterSatuanData;
use App\Support\FormOptions;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreWilayahRequest extends FormRequest
{
    public const SATUAN_DATA = [
        'Ton',
        'Ekor',
        'Perjalanan Wisatawan',
        'Batang',
    ];

    public function authorize(): bool
    {
        return true;
    }

    /*
    |--------------------------------------------------------------------------
    | VALIDASI TIPE ID PERMINTAAN REVISI
    |--------------------------------------------------------------------------
    |
    | ID hanya boleh berupa integer positif atau string
    | yang seluruh karakternya merupakan angka.
    |
    | Boolean, float, array, object, dan format angka
    | ilmiah tidak diperbolehkan.
    |
    */

    private function aturanIdRevisi(): \Closure
    {
        return function (
            $attribute,
            $value,
            $fail
        ) {
            $tipeValid = is_int($value)
                || (
                    is_string($value)
                    && ctype_digit($value)
                );

            if (! $tipeValid) {
                $fail(
                    'ID permintaan revisi harus berupa bilangan bulat positif.'
                );
            }
        };
    }

    /*
    |--------------------------------------------------------------------------
    | ATURAN VALIDASI
    |--------------------------------------------------------------------------
    */

    public function rules(): array
    {
        /*
         * Pemenuhan revisi menggunakan permintaan
         * yang spesifik, bukan berdasarkan moda saja.
         *
         * Data laporan asal akan diperiksa kembali
         * oleh controller di dalam transaksi.
         */

        if ($this->filled('id_permintaan_revisi')) {
            return [
                'id_permintaan_revisi' => [
                    'bail',
                    'required',
                    $this->aturanIdRevisi(),
                    'integer',
                    'min:1',
                    'exists:permintaan_revisi,id_permintaan_revisi',
                ],
            ];
        }

        /*
         * Satuan aktif dari Master Satuan Data.
         */

        $satuanAktif = MasterSatuanData::aktif()
            ->pluck('nama_satuan')
            ->all();

        $rules = [
            'id_permintaan_revisi' => [
                'bail',
                'nullable',
                $this->aturanIdRevisi(),
                'integer',
                'min:1',
            ],

            'id_provinsi' => [
                'required',
                'integer',
                'exists:provinsi,id_provinsi',
            ],

            'id_wilayah' => [
                'required',
                'integer',
                'exists:wilayah,id_wilayah',
            ],

            'id_kab_kota' => [
                'required',
                'integer',
                'exists:kab_kota,id_kab_kota',
            ],

            'klasifikasi_pemda' => [
                'required',
                Rule::in(FormOptions::KLASIFIKASI),
            ],

            'keterangan' => [
                'nullable',
                'array',
            ],

            'keterangan.*' => [
                'string',
                Rule::in(
                    array_keys(FormOptions::KETERANGAN)
                ),
            ],

            'potensi' => [
                'required',
                'array',
                'max:250',
            ],

            'potensi.*' => [
                'nullable',
                'string',
                'max:200',
            ],

            'potensi_sektor_asal' => [
                'required',
                'array',
                'min:1',
                'max:100',
            ],

            'potensi_sektor_asal.*' => [
                'required',
                'integer',
                'distinct',
                'exists:master_sektor,id_sektor',
            ],

            'potensi_komoditas_asal' => [
                'nullable',
                'array',
                'max:200',
            ],

'potensi_komoditas_asal.*' => [
                'required',
                'array:id_komoditas,id_satuan_data,jumlah',
            ],

            'potensi_komoditas_asal.*.id_komoditas' => [
                'required',
                'integer',
                'distinct',
                'exists:master_komoditas,id_komoditas',
            ],

            'potensi_komoditas_asal.*.id_satuan_data' => [
                'nullable',
                'integer',
                Rule::exists('master_satuan_data', 'id_satuan_data')
                    ->where('status_aktif', 1),
            ],

            'potensi_komoditas_asal.*.jumlah' => [
                'nullable',
                'numeric',
                'min:0',
                'max:9999999999',
                'decimal:0,2',
            ],

'tujuan' => [
                'required',
                'array',
                'min:1',
                'max:20',
            ],

            'tujuan.*' => [
                'required',
                'array:id,moda,komoditas',
            ],

            'tujuan.*.id' => [
                'required',
                'integer',
                'distinct',
                'exists:kab_kota,id_kab_kota',
                'different:id_kab_kota',
            ],

            /*
             * MULTIMODA PER TUJUAN
             *
             * Setiap tujuan wajib memiliki minimal
             * satu moda transportasi.
             */

            'tujuan.*.moda' => [
                'required',
                'array',
                'min:1',
            ],

            'tujuan.*.moda.*' => [
                'required',
                'integer',
                'exists:moda,id_moda',
            ],

            /*
             * Komoditas tetap disimpan per tujuan,
             * bukan per moda.
             */

            'tujuan.*.komoditas' => [
                'required',
                'array',
                'min:1',
            ],

            'tujuan.*.komoditas.*' => [
                'required',
                'array:nama,jumlah,satuan_data',
            ],

            'tujuan.*.komoditas.*.nama' => [
                'required',
                'string',
                'max:150',
            ],

            'tujuan.*.komoditas.*.jumlah' => [
                'nullable',
                'numeric',
                'gt:0',
                'max:9999999999',
            ],

            'tujuan.*.komoditas.*.satuan_data' => [
                'nullable',
                'string',
                Rule::in($satuanAktif),
            ],
        ];

        /*
         * Dokumen pengajuan tetap satu paket
         * untuk setiap laporan induk.
         */

        foreach (array_keys(FormOptions::DOKUMEN) as $field) {
            $rules[$field] = [
                'required',
                'file',
                'mimes:pdf,doc,docx',
                'max:5120',
            ];

            $rules['nomor.' . $field] = [
                'required',
                'string',
                'max:100',
            ];
        }

        return $rules;
    }

    /*
    |--------------------------------------------------------------------------
    | VALIDASI TAMBAHAN
    |--------------------------------------------------------------------------
    */

    public function withValidator($validator): void
    {
        $validator->after(function ($v) {

            /*
             * Pemenuhan revisi tidak membuat laporan
             * baru dan tidak mengubah data induk.
             *
             * Kepemilikan, status permintaan,
             * tujuan, dan moda akan diperiksa
             * oleh controller.
             */

            if ($this->filled('id_permintaan_revisi')) {
                return;
            }

            /*
             * Validasi kesesuaian wilayah dan provinsi.
             */

            if (! $v->errors()->hasAny([
                'id_provinsi',
                'id_wilayah',
            ])) {
                $provinsi = Provinsi::find(
                    $this->input('id_provinsi')
                );

                if (
                    $provinsi
                    && (int) $provinsi->id_wilayah
                        !== (int) $this->input('id_wilayah')
                ) {
                    $v->errors()->add(
                        'id_wilayah',
                        'Wilayah regional tidak sesuai dengan provinsi.'
                    );
                }
            }

            /*
             * Validasi Kabupaten/Kota asal.
             */

            if (! $v->errors()->hasAny([
                'id_provinsi',
                'id_kab_kota',
            ])) {
                $kab = KabKota::with([
                    'dataPemda.ruteSubsidi.ruteModa',
                    'dataPemda.permintaanRevisi',
                ])->find(
                    $this->input('id_kab_kota')
                );

                if (
                    $kab
                    && (int) $kab->id_provinsi
                        !== (int) $this->input('id_provinsi')
                ) {
                    $v->errors()->add(
                        'id_kab_kota',
                        'Kabupaten/Kota tidak berada di provinsi yang dipilih.'
                    );
                } elseif (
                    $kab
                    && ($alasan = $kab->alasanTidakTersedia(
                        $this->user()
                    ))
                ) {
                    $v->errors()->add(
                        'id_kab_kota',
                        'Kabupaten/Kota ini '
                        . $alasan
                        . '.'
                    );
                }
            }

            /*
             * Pastikan wilayah sesuai akun Pemda.
             */

            $user = $this->user();

            if ($user->id_kab_kota) {
                if (
                    (int) $this->input('id_kab_kota')
                    !== (int) $user->id_kab_kota
                ) {
                    $v->errors()->add(
                        'id_kab_kota',
                        'Kabupaten/Kota harus sesuai dengan akun Anda.'
                    );
                }
            } elseif (! $user->isSuperAdmin()) {
                $v->errors()->add(
                    'id_kab_kota',
                    'Akun Anda belum terhubung ke Kabupaten/Kota.'
                );
            }

            /*
             * Minimal satu potensi unggulan.
             */

            if (! $v->errors()->has('potensi')) {
                $terisi = collect(
                    $this->input('potensi', [])
                )->filter(
                    fn ($x) =>
                        is_string($x)
                        && trim($x) !== ''
                );

                if ($terisi->isEmpty()) {
                    $v->errors()->add(
                        'potensi',
                        'Isi minimal satu potensi unggulan daerah.'
                    );
                }
            }

            /*
             * Validasi moda ganda dalam satu tujuan.
             *
             * Moda yang sama BOLEH digunakan pada
             * Kabupaten/Kota tujuan yang berbeda.
             *
             * Karena itu tidak menggunakan distinct
             * pada wildcard tujuan.*.moda.*.
             */

            $daftarTujuan = $this->input('tujuan', []);

            if (! is_array($daftarTujuan)) {
                return;
            }

            foreach ($daftarTujuan as $index => $tujuan) {
                if (! is_array($tujuan)) {
                    continue;
                }

                $moda = $tujuan['moda'] ?? [];

                if (! is_array($moda)) {
                    continue;
                }

                $modaValid = collect($moda)
                    ->filter(fn ($id) =>
                        is_int($id)
                        || (
                            is_string($id)
                            && ctype_digit($id)
                        )
                    )
                    ->map(fn ($id) => (int) $id);

                if (
                    $modaValid->unique()->count()
                    !== $modaValid->count()
                ) {
                    $v->errors()->add(
                        "tujuan.$index.moda",
                        'Moda transportasi yang sama tidak boleh dipilih dua kali dalam satu tujuan.'
                    );
                }
            }
        });
    }

    /*
    |--------------------------------------------------------------------------
    | NAMA ATRIBUT
    |--------------------------------------------------------------------------
    */

    public function attributes(): array
    {
        return [
            'id_permintaan_revisi' =>
                'Permintaan revisi INTRAM',

            'id_provinsi' =>
                'Provinsi',

            'id_wilayah' =>
                'Wilayah regional',

            'id_kab_kota' =>
                'Kabupaten/Kota',

            'klasifikasi_pemda' =>
                'Klasifikasi wilayah',

            'potensi' =>
                'Potensi unggulan daerah',

            'tujuan' =>
                'Rute tujuan',

            'tujuan.*.id' =>
                'Kabupaten/Kota tujuan',

            'tujuan.*.moda' =>
                'Moda transportasi tujuan',

            'tujuan.*.moda.*' =>
                'Moda transportasi',

            'tujuan.*.komoditas' =>
                'Daftar komoditas',

            'tujuan.*.komoditas.*.nama' =>
                'Nama komoditas',

            'tujuan.*.komoditas.*.jumlah' =>
                'Jumlah komoditas',

            'tujuan.*.komoditas.*.satuan_data' =>
                'Satuan data komoditas',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | PESAN VALIDASI
    |--------------------------------------------------------------------------
    */

    public function messages(): array
    {
        return [
            'required' =>
                ':attribute wajib diisi.',

            'exists' =>
                ':attribute tidak valid.',

            'id_permintaan_revisi.integer' =>
                'ID permintaan revisi harus berupa bilangan bulat positif.',

            'id_permintaan_revisi.min' =>
                'ID permintaan revisi harus lebih dari 0.',

            'id_permintaan_revisi.exists' =>
                'Permintaan revisi INTRAM tidak ditemukan.',

            'tujuan.required' =>
                'Pilih minimal satu rute tujuan.',

            'tujuan.min' =>
                'Pilih minimal satu rute tujuan.',

            'tujuan.max' =>
                'Maksimal 20 Kabupaten/Kota tujuan dalam satu laporan.',

            'tujuan.*.id.distinct' =>
                'Kabupaten/Kota tujuan tidak boleh dipilih dua kali.',

            'tujuan.*.id.different' =>
                'Tujuan tidak boleh sama dengan Kabupaten/Kota asal.',

            'tujuan.*.moda.required' =>
                'Setiap tujuan wajib memiliki minimal satu moda transportasi.',

            'tujuan.*.moda.min' =>
                'Pilih minimal satu moda transportasi pada setiap tujuan.',

            'tujuan.*.moda.array' =>
                'Pilihan moda transportasi tidak valid.',

            'tujuan.*.moda.*.exists' =>
                'Moda transportasi yang dipilih tidak tersedia.',

            'tujuan.*.komoditas.required' =>
                'Setiap tujuan wajib memiliki minimal satu komoditas.',

            'tujuan.*.komoditas.min' =>
                'Setiap tujuan wajib memiliki minimal satu komoditas.',

            'tujuan.*.komoditas.*.nama.required' =>
                'Nama komoditas wajib diisi.',

            'tujuan.*.komoditas.*.jumlah.required' =>
                'Jumlah komoditas wajib diisi.',

            'tujuan.*.komoditas.*.jumlah.numeric' =>
                'Jumlah komoditas harus berupa angka.',

            'tujuan.*.komoditas.*.jumlah.gt' =>
                'Jumlah komoditas harus lebih dari 0.',

            'tujuan.*.komoditas.*.satuan_data.required' =>
                'Satuan data wajib dipilih.',

            'tujuan.*.komoditas.*.satuan_data.in' =>
                'Pilih satuan data yang tersedia dan aktif pada Master Satuan Data.',

            'mimes' =>
                ':attribute harus berformat PDF, DOC, atau DOCX.',

            'max.file' =>
                ':attribute maksimal 5 MB.',

            'uploaded' =>
                ':attribute gagal diunggah. Periksa ukuran berkas dan coba kembali.',
        ];
    }
}
