@extends('layouts.app')

@section('title', 'Input Data Wilayah Baru')
@section('heading', 'Input Data Wilayah Baru')

@section('content')

@if ($modeRevisi)

<form class="card form" id="formInput"
      method="POST"
      action="{{ route('input-data.store') }}">
    @csrf

    <input type="hidden"
           name="id_permintaan_revisi"
           value="{{ $permintaanRevisi->id_permintaan_revisi }}">

    <div class="card-head">
        <h2>Pemenuhan Permintaan Revisi INTRAM</h2>
        <p>Penambahan moda pada laporan yang sudah ada.</p>
    </div>

    @if ($errors->any())
        <div class="alert alert-error" role="alert">
            @foreach ($errors->all() as $pesan)
                <p>{{ $pesan }}</p>
            @endforeach
        </div>
    @endif

    <div class="alert alert-info">
        <strong>Tidak membuat laporan baru.</strong>
        <p>Nomor laporan, data wilayah, komoditas,
            dan dokumen pengajuan tetap dipertahankan.</p>
    </div>

    <section class="step">
        <h3><span class="step-no">1</span> Informasi Permintaan</h3>

        <div class="grid-2">
            <div class="field">
                <label>Nomor Laporan Induk</label>
                <input readonly value="{{ $sumber->nomor_laporan }}">
            </div>

            <div class="field">
                <label>Daerah Asal</label>
                <input readonly value="{{ $sumber->kabKotaAsal?->nama_kab_kota }}">
            </div>

            <div class="field">
                <label>Tujuan yang Direvisi</label>
                <input readonly value="{{ $permintaanRevisi->nama_tujuan }}">
            </div>

            <div class="field">
                <label>Moda yang Diminta</label>
                <input readonly value="{{ $permintaanRevisi->nama_moda }}">
            </div>

            <div class="field">
                <label>Moda Laporan Saat Ini</label>
                <input readonly value="{{ $sumber->nama_moda }}">
            </div>
        </div>

        <div class="field">
            <label>Catatan INTRAM</label>
            <textarea readonly rows="4">{{ $permintaanRevisi->catatan }}</textarea>
        </div>
    </section>

    <section class="step">
        <h3><span class="step-no">2</span> Data Rute Laporan</h3>

        @foreach ($sumber->detailTujuan as $t)
            <div class="tujuan-card" style="margin-bottom:12px">
                <strong>{{ $t->nama_tujuan }}</strong>

                <p>Moda saat ini: {{ $t->nama_moda }}</p>

                @if ($t->id_rute_subsidi_tujuan == $permintaanRevisi->id_rute_subsidi_tujuan)
                    <p style="color:#0369a1">
                        Penambahan moda: {{ $permintaanRevisi->nama_moda }}
                    </p>
                @endif

                @foreach ($t->daftar_komoditas as $k)
                    <p>
                        {{ $k->nama_komoditas }}:
                        {{ $k->jumlah }} {{ $k->satuan_data }}
                    </p>
                @endforeach
            </div>
        @endforeach
    </section>

    <div class="alert alert-info">
        Moda yang terdampak akan menjalani proses
        verifikasi kembali. Riwayat persetujuan sebelumnya
        tetap tersimpan.
    </div>

    <div class="actions">
        <a class="btn btn-outline"
           href="{{ route('data-wilayah.index') }}">Batal</a>

        <button type="submit" class="btn btn-primary">
            Penuhi Permintaan Revisi
        </button>
    </div>
</form>

@else

@if ($daftarRevisi->isNotEmpty())
    <div class="card form" style="margin-bottom:16px">
        <div class="card-head">
            <h2>Permintaan Revisi INTRAM</h2>
            <p>Pilih permintaan untuk menambahkan moda pada laporan terkait.</p>
        </div>

        @foreach ($daftarRevisi as $r)
            <div class="tujuan-card" style="margin-bottom:10px">
                <strong>{{ $r->nomor_laporan }}</strong>
                <p>
                    {{ $r->ruteAsal?->kabKotaAsal?->nama_kab_kota }}
                    &rarr; {{ $r->nama_tujuan }}
                </p>
                <p>Moda tambahan: {{ $r->nama_moda }}</p>

                <a class="btn btn-outline"
                   href="{{ route('input-data.create', ['revisi' => $r->id_permintaan_revisi]) }}">
                    Penuhi Revisi
                </a>
            </div>
        @endforeach
    </div>
@endif

<form class="card form" id="formInput" method="POST" action="{{ route('input-data.store') }}" enctype="multipart/form-data">
    @csrf

    <div class="card-head">
        <h2>Sistem Formulir Digital Pengajuan Subsidi</h2>
        <p>
            Pastikan semua data wilayah, keterkaitan geografis,
            potensi lokal, serta sektor potensial diisi dengan akurat
            sesuai rujukan Bappenas.
        </p>
    </div>

    @if ($errors->any())
        <div class="alert alert-error" role="alert">
            <strong>Data belum dapat disimpan.</strong>
            Periksa kembali isian yang ditandai merah.
        </div>
    @endif

    {{-- ========================================================= --}}
    {{-- 1. INFORMASI ADMINISTRASI DAN WILAYAH --}}
    {{-- ========================================================= --}}

    <section class="step">
        <h3>
            <span class="step-no">1</span>
            Informasi Administrasi &amp; Wilayah
        </h3>

        @if ($akunBelumTerhubung)
            <div class="alert alert-error" role="alert">
                <strong>Akun Anda belum terhubung ke kabupaten/kota.</strong>
                Hubungi Super Admin untuk melengkapi data akun sebelum
                mengisi formulir ini.
            </div>
        @elseif ($terkunci && $alasanSaya)
            <div class="alert alert-info" role="status">
                <strong>Kabupaten/Kota Anda saat ini tidak dapat diajukan:</strong>
                {{ $alasanSaya }}.
            </div>
        @endif

        @if ($terkunci)
            @php
                $idWilayahSaya = $kabSaya->provinsi->id_wilayah ?? $kabSaya->id_wilayah;
                $wilayahSaya = $wilayah->firstWhere('id_wilayah', $idWilayahSaya);
                $provinsiSaya = $provinsi->firstWhere('id_provinsi', $kabSaya->id_provinsi);
                $kabSayaData = collect($kabKota)->firstWhere('id', $kabSaya->id_kab_kota);
            @endphp

            {{-- Select tersembunyi untuk akun Pemda yang terkunci --}}
            <select id="id_wilayah" name="id_wilayah" hidden aria-hidden="true" tabindex="-1">
                <option value="{{ $idWilayahSaya }}" selected>
                    {{ $wilayahSaya->nama_wilayah ?? '' }}
                </option>
            </select>

            <select id="id_provinsi" name="id_provinsi" hidden aria-hidden="true" tabindex="-1">
                <option value="{{ $kabSaya->id_provinsi }}"
                    data-wilayah="{{ $idWilayahSaya }}" selected>
                    {{ $provinsiSaya->nama_provinsi ?? '' }}
                </option>
            </select>

            <select id="id_kab_kota" name="id_kab_kota" hidden aria-hidden="true" tabindex="-1">
                <option value="{{ $kabSaya->id_kab_kota }}"
                    data-provinsi="{{ $kabSaya->id_provinsi }}"
                    @if ($kabSayaData && count($kabSayaData['revisi']))
                        data-revisi="{{ implode(',', $kabSayaData['revisi']) }}"
                    @endif
                    @if ($kabSayaData && count($kabSayaData['sudah']))
                        data-sudah="{{ implode(',', $kabSayaData['sudah']) }}"
                    @endif
                    selected>
                    {{ $kabSaya->nama_kab_kota }}
                </option>
            </select>
        @endif

        <div class="grid-2">

            {{-- Wilayah regional --}}
            <div class="field">
                @if ($terkunci)
                    <label for="tampil_wilayah">Wilayah Regional</label>
                    <input
                        type="text"
                        id="tampil_wilayah"
                        class="is-locked"
                        value="{{ $wilayahSaya->nama_wilayah ?? '' }}"
                        readonly
                        tabindex="-1"
                    >
                @else
                    <label for="id_wilayah">Wilayah Regional</label>
                    <select
                        id="id_wilayah"
                        name="id_wilayah"
                        required
                        class="@error('id_wilayah') is-invalid @enderror"
                    >
                        <option value="">Pilih Wilayah Regional...</option>
                        @foreach ($wilayah as $w)
                            <option
                                value="{{ $w->id_wilayah }}"
                                @selected(old('id_wilayah', $isian['id_wilayah'] ?? null) == $w->id_wilayah)
                            >
                                {{ $w->nama_wilayah }}
                            </option>
                        @endforeach
                    </select>
                @endif

                @error('id_wilayah')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            {{-- Provinsi --}}
            <div class="field">
                @if ($terkunci)
                    <label for="tampil_provinsi">Provinsi</label>
                    <input
                        type="text"
                        id="tampil_provinsi"
                        class="is-locked"
                        value="{{ $provinsiSaya->nama_provinsi ?? '' }}"
                        readonly
                        tabindex="-1"
                    >
                @else
                    <label for="id_provinsi">Provinsi</label>
                    <select
                        id="id_provinsi"
                        name="id_provinsi"
                        required
                        class="@error('id_provinsi') is-invalid @enderror"
                    >
                        <option value="">Pilih Provinsi...</option>
                        @foreach ($provinsi as $p)
                            <option
                                value="{{ $p->id_provinsi }}"
                                data-wilayah="{{ $p->id_wilayah }}"
                                @selected(old('id_provinsi', $isian['id_provinsi'] ?? null) == $p->id_provinsi)
                            >
                                {{ $p->nama_provinsi }}
                            </option>
                        @endforeach
                    </select>
                @endif

                @error('id_provinsi')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            {{-- Kabupaten/kota asal --}}
            <div class="field">
                @if ($terkunci)
                    <label for="tampil_kab_kota">Kabupaten / Kota</label>
                    <input
                        type="text"
                        id="tampil_kab_kota"
                        class="is-locked"
                        value="{{ $kabSaya->nama_kab_kota }}"
                        readonly
                        tabindex="-1"
                    >
                @else
                    <label for="id_kab_kota">Kabupaten / Kota</label>
                    <select
                        id="id_kab_kota"
                        name="id_kab_kota"
                        required
                        class="@error('id_kab_kota') is-invalid @enderror"
                    >
                        <option value="">Pilih Kabupaten / Kota</option>

                        @foreach ($kabKota as $k)
                            <option
                                value="{{ $k['id'] }}"
                                data-provinsi="{{ $k['id_provinsi'] }}"
                                @if ($k['alasan'])
                                    disabled
                                    data-terkunci="1"
                                @endif
                                @if (count($k['revisi']))
                                    data-revisi="{{ implode(',', $k['revisi']) }}"
                                @endif
                                @if (count($k['sudah']))
                                    data-sudah="{{ implode(',', $k['sudah']) }}"
                                @endif
                                @selected((string) old('id_kab_kota', $isian['id_kab_kota'] ?? '') === (string) $k['id'])
                            >
                                {{ $k['nama'] }}
                                @if ($k['alasan'])
                                    ({{ $k['alasan'] }})
                                @elseif (count($k['revisi']))
                                    (revisi diminta: {{ implode(', ', $k['revisiNama']) }})
                                @elseif (count($k['sudah']))
                                    (pernah diajukan: {{ implode(', ', $k['sudahNama']) }})
                                @endif
                            </option>
                        @endforeach
                    </select>
                @endif

                @error('id_kab_kota')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            {{-- Klasifikasi --}}
            <div class="field">
                <label for="klasifikasi_pemda">Klasifikasi Wilayah</label>

                <select
                    id="klasifikasi_pemda"
                    name="klasifikasi_pemda"
                    required
                    class="@error('klasifikasi_pemda') is-invalid @enderror"
                >
                    <option value="">Pilih Klasifikasi...</option>

                    @foreach ($klasifikasi as $k)
                        <option
                            value="{{ $k }}"
                            @selected(old('klasifikasi_pemda', $isian['klasifikasi_pemda'] ?? '') === $k)
                        >
                            {{ $k }}
                        </option>
                    @endforeach
                </select>

                @error('klasifikasi_pemda')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

        </div>
    </section>

    {{-- ========================================================= --}}
    {{-- 2. KETERANGAN PEMBANGUNAN DAN POTENSI LOKAL --}}
    {{-- ========================================================= --}}

    <section class="step">
        <h3>
            <span class="step-no">2</span>
            Keterangan Pembangunan &amp; Potensi Lokal
        </h3>

        {{-- Keterangan daerah --}}
        <fieldset class="field">
            <legend>Keterangan Daerah (Dapat Memilih Lebih Dari Satu)</legend>

            <div class="chips">
                @foreach ($keterangan as $key => $item)
                    <label class="chip">
                        <input
                            type="checkbox"
                            name="keterangan[]"
                            value="{{ $key }}"
                            @checked(in_array($key, old('keterangan', $isian['keterangan'] ?? [])))
                        >
                        <span>{{ $item['label'] }}</span>
                    </label>
                @endforeach
            </div>

            @error('keterangan.*')
                <p class="error">{{ $message }}</p>
            @enderror
        </fieldset>

        {{-- Potensi unggulan --}}
        <fieldset class="field">
            <legend>Potensi Unggulan Daerah</legend>

            <div class="stack">
                @for ($i = 0; $i < 5; $i++)
                    <input
                        type="text"
                        name="potensi[]"
                        maxlength="200"
                        autocomplete="off"
                        aria-label="Potensi unggulan {{ $i + 1 }}"
                        placeholder="{{ $i < 4 ? 'Masukkan Potensi Unggulan Daerah' : 'Lainnya' }}"
                        value="{{ old('potensi.' . $i, $isian['potensi'][$i] ?? '') }}"
                    >
                @endfor

                <ul
                    class="ac-list sektor-list"
                    id="sektorList"
                    role="listbox"
                    aria-label="Saran sektor potensi"
                    hidden
                ></ul>
            </div>

            <p class="hint" id="potensiHint" aria-live="polite">
                Isi satu potensi pada setiap kolom.
                Ketik atau klik kolom untuk melihat saran sektor.
            </p>

            @error('potensi')
                <p class="error">{{ $message }}</p>
            @enderror

            @error('potensi.*')
                <p class="error">{{ $message }}</p>
            @enderror

            <script type="application/json" id="data-sektor">@json($sektor)</script>
        </fieldset>

        {{-- RUTE TUJUAN DAN KOMODITAS --}}
        {{-- ===================================================== --}}

        <div class="field field-wide">

            <label for="tujuanCari">
                Kebutuhan Konektivitas Regional (Hubungan Logistik) / Rute Tujuan
            </label>

            @php
                $oldTujuan = collect(old('tujuan', []));

                $namaOld = $oldTujuan->isNotEmpty()
                    ? \App\Models\KabKota::whereIn(
                        'id_kab_kota',
                        $oldTujuan->pluck('id')->filter()
                    )->pluck('nama_kab_kota', 'id_kab_kota')
                    : collect();

                $tujuanAwal = $oldTujuan->isNotEmpty()
                    ? $oldTujuan->map(fn ($t) => [
                        'id' => (int) ($t['id'] ?? 0),
                        'moda' => array_values((array) ($t['moda'] ?? [])),
                        'nama' => $namaOld[$t['id'] ?? 0] ?? '',
                        'komoditas' => collect($t['komoditas'] ?? [])
                            ->map(fn ($k) => [
                                'nama' => $k['nama'] ?? '',
                                'jumlah' => $k['jumlah'] ?? '',
                                'satuan_data' => $k['satuan_data'] ?? '',
                            ])
                            ->values()
                            ->all(),
                    ])->values()->all()
                    : ($isian['tujuan'] ?? []);

                $galatTujuan = collect($errors->get('tujuan.*'))
                    ->flatten()
                    ->unique();
            @endphp

            {{-- Pencarian kabupaten/kota tujuan --}}
            <div class="ac">
                <input
                    type="text"
                    id="tujuanCari"
                    placeholder="Ketik nama kabupaten/kota tujuan, lalu klik hasilnya"
                    autocomplete="off"
                    role="combobox"
                    aria-autocomplete="list"
                    aria-expanded="false"
                    aria-controls="tujuanList"
                >

                <ul class="ac-list" id="tujuanList" role="listbox" hidden></ul>
            </div>

            {{-- Daftar tujuan --}}
            <div class="tujuan-rows" id="tujuanRows"></div>

            <p class="tujuan-kosong" id="tujuanKosong">
                Belum ada tujuan. Cari dan pilih kabupaten/kota di atas,
                lalu pilih moda transportasi, komoditas, jumlah, dan satuannya.
            </p>

            {{-- Saran komoditas --}}
            <datalist id="komoditasList">
                @foreach ($komoditasSektor as $km)
                    <option value="{{ $km['nama'] }}"></option>
                @endforeach
            </datalist>

            <p class="hint">
                Satu daerah asal dapat memiliki lebih dari satu tujuan.
                Setiap tujuan dapat memiliki lebih dari satu moda
                dan lebih dari satu komoditas.
                Setiap komoditas harus memiliki jumlah dan satuan data.
            </p>

            @error('tujuan')
                <p class="error">{{ $message }}</p>
            @enderror

            @foreach ($galatTujuan as $pesan)
                <p class="error">{{ $pesan }}</p>
            @endforeach

            <script type="application/json" id="data-kabkota">@json($saran)</script>
            <script type="application/json" id="data-tujuan-awal">@json($tujuanAwal)</script>
            <script type="application/json" id="data-komoditas">@json($komoditasSektor)</script>
            <script type="application/json" id="data-satuan">@json($pilihanSatuan)</script>
            <script type="application/json" id="data-moda">@json($moda)</script>

        </div>
    </section>

    {{-- ========================================================= --}}
    {{-- 3. UPLOAD DOKUMEN --}}
    {{-- ========================================================= --}}

    <section class="step">
        <h3>Ringkasan Pengajuan Multimoda</h3>

        <div class="ringkasan-multimoda">
            <div><strong id="jumlahLP">0</strong><span>Laporan Induk</span></div>
            <div><strong id="jumlahTujuan">0</strong><span>Rute Tujuan</span></div>
            <div><strong id="jumlahModa">0</strong><span>Moda Unik</span></div>
            <div><strong id="jumlahCHR">0</strong><span>Kebutuhan CHR</span></div>
            <div><strong id="jumlahSRT">0</strong><span>SRT Akhir</span></div>
        </div>

        <p class="hint">
            Satu laporan induk dapat memiliki beberapa tujuan dan moda.
            CHR diproses per moda unik, sedangkan SRT diterbitkan
            setelah seluruh persyaratan laporan terpenuhi.
        </p>
    </section>

    <section class="upload-card">

        <div class="card-head">
            <h2>Upload Surat</h2>
            <p>Pastikan semua surat sudah terupload</p>
        </div>

        <h3>
            <span class="step-no">3</span>
            Upload Surat
        </h3>

        <div class="grid-2">

            @foreach ($dokumen as $field => $label)
                <div class="field">

                    <label for="{{ $field }}_name">
                        {{ $label }}
                    </label>

                    <div class="nomor-surat">
                        <label for="nomor_{{ $field }}" class="sub">
                            Nomor surat <span class="wajib">*</span>
                        </label>

                        <input
                            type="text"
                            id="nomor_{{ $field }}"
                            name="nomor[{{ $field }}]"
                            value="{{ old('nomor.' . $field) }}"
                            maxlength="100"
                            required
                            placeholder="Contoh: 045/123/DISHUB/2026"
                            autocomplete="off"
                            class="@error('nomor.' . $field) is-invalid @enderror"
                        >

                        @error('nomor.' . $field)
                            <p class="error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="upload-box @error($field) is-invalid @enderror">

                        <input
                            type="text"
                            id="{{ $field }}_name"
                            class="upload-name"
                            data-for="{{ $field }}"
                            readonly
                            placeholder="upload {{ strtolower($label) }}"
                        >

                        <input
                            type="file"
                            id="{{ $field }}"
                            name="{{ $field }}"
                            accept=".pdf,.doc,.docx"
                            data-upload
                            hidden
                        >

                        <button
                            type="button"
                            class="btn-upload"
                            data-target="{{ $field }}"
                        >
                            Upload
                        </button>

                    </div>

                    @error($field)
                        <p class="error">{{ $message }}</p>
                    @enderror

                </div>
            @endforeach

        </div>

        <p class="hint">
            Format PDF, DOC, atau DOCX. Ukuran maksimal 5 MB per file.
        </p>

    </section>

    {{-- Tombol aksi --}}
    <div class="actions">
        <a class="btn btn-outline" href="{{ route('data-wilayah.index') }}">
            Batal
        </a>

        <button type="submit" class="btn btn-primary">
            Ajukan Laporan
        </button>
    </div>

</form>

{{-- ============================================================= --}}
{{-- CSS --}}
{{-- ============================================================= --}}

@endif

<style>
    .moda-tujuan {
        margin: 12px 0;
        padding: 10px;
        border: 1px solid #bae6fd;
        border-radius: 8px;
        background: #fff;
    }

    .moda-tujuan legend {
        font-size: .85rem;
        font-weight: 600;
        padding: 0 5px;
    }

    .ringkasan-multimoda {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(115px, 1fr));
        gap: 12px;
        margin: 12px 0;
    }

    .ringkasan-multimoda > div {
        display: flex;
        flex-direction: column;
        gap: 5px;
        background: #f0f9ff;
        border: 1px solid #bae6fd;
        border-radius: 10px;
        padding: 14px;
    }

    .ringkasan-multimoda strong {
        font-size: 1.5rem;
        color: #0369a1;
    }

    .ringkasan-multimoda span {
        font-size: .8rem;
        color: #475569;
    }
    input.is-locked {
        background-color: #f1f5f9;
        color: #475569;
        cursor: default;
    }

    /* Kartu tujuan */
    .tujuan-rows {
        display: flex;
        flex-direction: column;
        gap: .7rem;
        margin-top: .8rem;
    }

    .tujuan-card {
        background: #f0f9ff;
        border-radius: .7rem;
        padding: .7rem .8rem;
    }

    .tujuan-card-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: .5rem;
    }

    .tujuan-card .nama {
        font-weight: 600;
        font-size: .95rem;
    }

    .tujuan-card .hapus-tujuan {
        border: 0;
        background: none;
        cursor: pointer;
        font-size: .8rem;
        color: #b91c1c;
    }

    /* Kolom komoditas */
    .kom-head,
    .kom-row {
        display: grid;
        grid-template-columns:
            minmax(0, 1.3fr)
            minmax(0, 1fr)
            minmax(0, .7fr)
            minmax(0, 1fr)
            2rem;
        gap: .5rem;
        align-items: center;
    }

    .kom-head {
        margin-top: .5rem;
        padding: 0 .1rem;
        font-size: .78rem;
        font-weight: 600;
        color: #475569;
    }

    .kom-row {
        margin-top: .35rem;
    }

    .kom-row input,
    .kom-row select {
        width: 100%;
        min-width: 0;
    }

    .kom-row .sektor {
        font-size: .82rem;
        color: #0369a1;
    }

    .kom-row .sektor.is-kosong {
        color: #94a3b8;
        font-style: italic;
    }

    .kom-row .hapus {
        border: 0;
        background: none;
        cursor: pointer;
        font-size: 1.2rem;
        line-height: 1;
    }

    .kom-row .hapus:disabled {
        opacity: .3;
        cursor: not-allowed;
    }

    .btn-tambah-kom {
        margin-top: .5rem;
        border: 1px dashed #0369a1;
        background: #fff;
        color: #0369a1;
        border-radius: .5rem;
        padding: .3rem .7rem;
        font-size: .82rem;
        cursor: pointer;
    }

    .tujuan-kosong {
        margin: .4rem 0 0;
        padding: .8rem;
        border: 1px dashed #cbd5e1;
        border-radius: .6rem;
        color: #64748b;
        font-size: .85rem;
    }

    @media (max-width: 640px) {
        .kom-head {
            display: none;
        }

        .kom-row {
            grid-template-columns: 1fr 1fr 2rem;
        }

        .kom-row input:first-child,
        .kom-row .sektor {
            grid-column: 1 / -1;
        }
    }
</style>

{{-- ============================================================= --}}
{{-- JAVASCRIPT RUTE TUJUAN --}}
{{-- ============================================================= --}}

<script>
(() => {
    if (!document.getElementById("data-tujuan-awal")) return;

    if (!document.getElementById('data-kabkota')) return;

    const kab = JSON.parse(
        document.getElementById('data-kabkota').textContent
    );

    const awal = JSON.parse(
        document.getElementById('data-tujuan-awal').textContent || '[]'
    );

    const komoditas = JSON.parse(
        document.getElementById('data-komoditas').textContent || '[]'
    );

    const satuanData = JSON.parse(
        document.getElementById('data-satuan').textContent || '[]'
    );

    const daftarModa = JSON.parse(
        document.getElementById('data-moda').textContent || '[]'
    );

    const cari = document.getElementById('tujuanCari');
    const list = document.getElementById('tujuanList');
    const rows = document.getElementById('tujuanRows');

    const asal = () => document.getElementById('id_kab_kota');

    const kosongKom = () => ({
        nama: '',
        jumlah: '',
        satuan_data: ''
    });

    /*
     * Struktur data:
     * ID tujuan => {
     *     nama,
     *     komoditas: [
     *         {nama, jumlah, satuan_data}
     *     ]
     * }
     */

    const dipilih = new Map(
        awal.map(t => [
            Number(t.id),
            {
                nama: t.nama,
                moda: Array.isArray(t.moda)
                    ? t.moda.map(Number)
                    : [],

                komoditas: (
                    t.komoditas && t.komoditas.length
                        ? t.komoditas
                        : [kosongKom()]
                ).map(k => ({
                    nama: k.nama ?? '',
                    jumlah: k.jumlah ?? '',
                    satuan_data: k.satuan_data ?? '',
                    satuanOtomatis: k.satuanOtomatis === true
                }))
            }
        ])
    );

    // Mencari sektor berdasarkan nama komoditas.
    function cariSektor(teks) {
        const t = (teks || '').trim().toLowerCase();

        if (t.length < 2) return null;

        const persis = komoditas.find(
            k => k.nama.toLowerCase() === t
        );

        if (persis) return persis.sektor;

        if (t.length < 3) return [];

        const hasil = new Set();

        komoditas.forEach(k => {
            const n = k.nama.toLowerCase();

            if (t.includes(n) || n.includes(t)) {
                k.sektor.forEach(s => hasil.add(s));
            }
        });

        return [...hasil];
    }

    // Menampilkan sektor.
    function tampilSektor(el, teks) {
        const s = cariSektor(teks);

        el.classList.remove('is-kosong');

        if (s === null) {
            el.textContent = '-';
            el.classList.add('is-kosong');
        } else if (s.length === 0) {
            el.textContent = 'Tidak dikenali';
            el.classList.add('is-kosong');
        } else {
            el.textContent = s.join(', ');
        }
    }

    // Rekomendasi berasal dari Master Komoditas yang diatur Super Admin.
    // Nama harus cocok persis; satuan tidak aktif atau nama ambigu tidak disarankan.
    function satuanRekomendasi(nama) {
        const key = String(nama || '').trim().toLowerCase().replace(/\s+/g, ' ');
        const item = komoditas.find(k =>
            String(k.nama || '').trim().toLowerCase().replace(/\s+/g, ' ') === key
        );
        const s = item?.satuan_default;
        return s ? (satuanData.find(x => String(x).toLowerCase() === String(s).toLowerCase()) || '') : '';
    }

    // Membuat dropdown satuan.
    function buatDropdownSatuan(k, i, m, namaTujuan) {
        const satuan = document.createElement('select');

        satuan.name =
            `tujuan[${i}][komoditas][${m}][satuan_data]`;

        satuan.required = true;

        satuan.setAttribute(
            'aria-label',
            `Satuan komoditas ${m + 1} ke ${namaTujuan}`
        );

        const placeholder = document.createElement('option');

        placeholder.value = '';
        placeholder.textContent = 'Pilih satuan';

        satuan.appendChild(placeholder);

        satuanData.forEach(s => {
            const option = document.createElement('option');

            option.value = s;
            option.textContent = s;

            if (k.satuan_data === s) {
                option.selected = true;
            }

            satuan.appendChild(option);
        });

        satuan.addEventListener('change', () => {
            k.satuan_data = satuan.value;
            k.satuanOtomatis = false;
        });

        return satuan;
    }

    // Render seluruh tujuan dan komoditas.
    function perbaruiRingkasan() {
        const unik = new Set();

        dipilih.forEach(d => {
            d.moda.forEach(id => unik.add(id));
        });

        document.getElementById('jumlahLP').textContent =
            dipilih.size ? 1 : 0;

        document.getElementById('jumlahTujuan').textContent =
            dipilih.size;

        document.getElementById('jumlahModa').textContent =
            unik.size;

        document.getElementById('jumlahCHR').textContent =
            unik.size;

        document.getElementById('jumlahSRT').textContent =
            dipilih.size && unik.size ? 1 : 0;
    }

    function render(fokus) {
        rows.innerHTML = '';

        document.getElementById('tujuanKosong').hidden =
            dipilih.size > 0;

        let n = 0;
        let elFokus = null;

        dipilih.forEach((d, id) => {
            const i = n++;

            const card = document.createElement('div');
            card.className = 'tujuan-card';

            // Kepala kartu.
            const kepala = document.createElement('div');
            kepala.className = 'tujuan-card-head';

            const nama = document.createElement('span');
            nama.className = 'nama';
            nama.textContent = d.nama;

            const hid = document.createElement('input');
            hid.type = 'hidden';
            hid.name = `tujuan[${i}][id]`;
            hid.value = id;

            const hapusT = document.createElement('button');

            hapusT.type = 'button';
            hapusT.className = 'hapus-tujuan';
            hapusT.textContent = 'Hapus tujuan';

            hapusT.setAttribute(
                'aria-label',
                'Hapus tujuan ' + d.nama
            );

            hapusT.onclick = () => {
                dipilih.delete(id);
                render();
            };

            kepala.append(nama, hid, hapusT);
            card.appendChild(kepala);

            const fieldModa = document.createElement('fieldset');
            fieldModa.className = 'field moda-tujuan';

            const legend = document.createElement('legend');
            legend.textContent = 'Moda Transportasi Tujuan';

            const chips = document.createElement('div');
            chips.className = 'chips';

            daftarModa.forEach(m => {
                const idModa = Number(m.id_moda);

                const label = document.createElement('label');
                label.className = 'chip';

                const cek = document.createElement('input');
                cek.type = 'checkbox';
                cek.name = `tujuan[${i}][moda][]`;
                cek.value = idModa;
                cek.checked = d.moda.includes(idModa);

                const teks = document.createElement('span');
                teks.textContent = m.nama_moda;

                cek.addEventListener('change', () => {
                    if (cek.checked) {
                        if (!d.moda.includes(idModa)) {
                            d.moda.push(idModa);
                        }
                    } else {
                        d.moda = d.moda.filter(x => x !== idModa);
                    }

                    perbaruiRingkasan();
                });

                label.append(cek, teks);
                chips.appendChild(label);
            });

            fieldModa.append(legend, chips);
            card.appendChild(fieldModa);

            // Header kolom.
            const head = document.createElement('div');

            head.className = 'kom-head';
            head.setAttribute('aria-hidden', 'true');

            head.innerHTML = `
                <span>Komoditas</span>
                <span>Sektor</span>
                <span>Jumlah</span>
                <span>Satuan Data</span>
                <span></span>
            `;

            card.appendChild(head);

            // Daftar komoditas.
            d.komoditas.forEach((k, m) => {
                const row = document.createElement('div');
                row.className = 'kom-row';

                // Nama komoditas.
                const kom = document.createElement('input');

                kom.type = 'text';
                kom.name = `tujuan[${i}][komoditas][${m}][nama]`;
                kom.value = k.nama;
                kom.maxLength = 150;
                kom.required = true;
                kom.placeholder = 'Contoh: Udang';

                kom.setAttribute('list', 'komoditasList');
                kom.autocomplete = 'off';

                kom.setAttribute(
                    'aria-label',
                    `Komoditas ${m + 1} ke ${d.nama}`
                );

                // Sektor otomatis.
                const sek = document.createElement('span');

                sek.className = 'sektor';

                tampilSektor(sek, k.nama);

                kom.addEventListener('input', () => {
                    const rekomendasiLama = satuanRekomendasi(k.nama);
                    k.nama = kom.value;
                    tampilSektor(sek, kom.value);
                    const rekomendasiBaru = satuanRekomendasi(k.nama);
                    if (!k.satuan_data || (k.satuanOtomatis && k.satuan_data === rekomendasiLama)) {
                        k.satuan_data = rekomendasiBaru || '';
                        k.satuanOtomatis = Boolean(rekomendasiBaru);
                        satuan.value = k.satuan_data;
                    }
                });

                // Jumlah (type text + inputmode decimal supaya tampil sama dengan kolom lain)
                const jumlah = document.createElement('input');

                jumlah.type = 'text';
                jumlah.inputMode = 'decimal';
                jumlah.name =
                    `tujuan[${i}][komoditas][${m}][jumlah]`;

                jumlah.value = k.jumlah;
                jumlah.required = true;
                jumlah.maxLength = 15;
                jumlah.autocomplete = 'off';
                jumlah.placeholder = 'Contoh: 12.5';

                jumlah.setAttribute(
                    'aria-label',
                    `Jumlah komoditas ${m + 1} ke ${d.nama}`
                );

                // Hanya angka dan satu titik desimal; koma otomatis jadi titik.
                jumlah.addEventListener('input', () => {
                    let v = jumlah.value.replace(',', '.').replace(/[^0-9.]/g, '');
                    const p = v.indexOf('.');
                    if (p !== -1) {
                        v = v.slice(0, p + 1) + v.slice(p + 1).replace(/\./g, '');
                    }
                    if (v !== jumlah.value) jumlah.value = v;
                    k.jumlah = v;
                });

                // Satuan data.
                if (!k.satuan_data) {
                    const otomatis = satuanRekomendasi(k.nama);
                    if (otomatis) {
                        k.satuan_data = otomatis;
                        k.satuanOtomatis = true;
                    }
                }
                const satuan = buatDropdownSatuan(
                    k,
                    i,
                    m,
                    d.nama
                );

                // Hapus komoditas.
                const x = document.createElement('button');

                x.type = 'button';
                x.className = 'hapus';
                x.textContent = '×';

                x.setAttribute(
                    'aria-label',
                    `Hapus komoditas ${m + 1} ke ${d.nama}`
                );

                // Minimal satu komoditas per tujuan.
                x.disabled = d.komoditas.length === 1;

                x.onclick = () => {
                    d.komoditas.splice(m, 1);
                    render();
                };

                row.append(
                    kom,
                    sek,
                    jumlah,
                    satuan,
                    x
                );

                card.appendChild(row);

                if (
                    fokus === id &&
                    m === d.komoditas.length - 1
                ) {
                    elFokus = kom;
                }
            });

            // Tambah komoditas.
            const tambah = document.createElement('button');

            tambah.type = 'button';
            tambah.className = 'btn-tambah-kom';
            tambah.textContent = '+ Tambah komoditas';

            tambah.onclick = () => {
                d.komoditas.push(kosongKom());
                render(id);
            };

            card.appendChild(tambah);

            rows.appendChild(card);
        });

        perbaruiRingkasan();

        if (elFokus) {
            elFokus.focus();
        }
    }

    function tutupSaran() {
        list.hidden = true;
        cari.setAttribute('aria-expanded', 'false');
    }

    // Pencarian kabupaten/kota.
    function tampilkan() {
        const q = cari.value.trim().toLowerCase();

        const idAsal = Number(asal()?.value || 0);

        const hasil = kab.filter(k =>
            Number(k.id) !== idAsal &&
            !dipilih.has(Number(k.id)) &&
            (
                !q ||
                (k.nama + ' ' + k.provinsi)
                    .toLowerCase()
                    .includes(q)
            )
        ).slice(0, 12);

        list.innerHTML = '';

        hasil.forEach(k => {
            const li = document.createElement('li');

            li.setAttribute('role', 'option');

            li.textContent = k.nama + ' — ' + k.provinsi;

            li.onmousedown = e => {
                e.preventDefault();

                if (dipilih.size >= 20) {
                    alert('Maksimal 20 rute tujuan per laporan.');
                    tutupSaran();
                    return;
                }

                dipilih.set(Number(k.id), {
                    nama: k.nama,
                    moda: [],
                    komoditas: [kosongKom()]
                });

                cari.value = '';

                // Tutup daftar saran setelah memilih (jangan dibuka lagi).
                tutupSaran();

                render(Number(k.id));
            };

            list.appendChild(li);
        });

        list.hidden = hasil.length === 0;

        cari.setAttribute(
            'aria-expanded',
            String(!list.hidden)
        );
    }

    cari.addEventListener('input', tampilkan);
    cari.addEventListener('focus', tampilkan);

    cari.addEventListener('blur', tutupSaran);

    // Esc menutup saran; klik di luar kolom pencarian juga menutup.
    cari.addEventListener('keydown', e => {
        if (e.key === 'Escape') tutupSaran();
    });

    document.addEventListener('mousedown', e => {
        if (e.target !== cari && !list.contains(e.target)) tutupSaran();
    });

    // Jika asal berubah, hapus tujuan yang sama dengan asal.
    asal()?.addEventListener('change', () => {
        dipilih.delete(Number(asal().value));
        render();
    });

    const formInput = document.getElementById('formInput');

    formInput.addEventListener('submit', e => {
        let pesan = '';

        if (!dipilih.size) {
            pesan = 'Pilih minimal satu rute tujuan.';
        }

        for (const d of dipilih.values()) {
            if (!d.moda.length) {
                pesan = 'Pilih minimal satu moda untuk ' + d.nama + '.';
                break;
            }

            if (d.komoditas.some(k =>
                !String(k.nama).trim() ||
                !Number.isFinite(Number(k.jumlah)) ||
                Number(k.jumlah) <= 0 ||
                !k.satuan_data
            )) {
                pesan = 'Lengkapi komoditas, jumlah, dan satuan untuk ' + d.nama + '.';
                break;
            }
        }

        if (!pesan) {
            const fileKosong = Array.from(
                formInput.querySelectorAll('input[type=file][data-upload]')
            ).find(f => !f.files.length);

            if (fileKosong) {
                pesan = 'Lengkapi seluruh dokumen pengajuan.';
            }
        }

        if (pesan) {
            e.preventDefault();
            e.stopImmediatePropagation();
            alert(pesan);
        }
    }, true);

    // Tampilkan data awal.
    render();

})();
</script>

@endsection
