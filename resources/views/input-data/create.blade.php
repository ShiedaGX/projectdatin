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

    @php
        $masterPotensi = \App\Models\MasterSektor::query()
            ->with('komoditas')
            ->orderBy('urutan')
            ->get()
            ->map(fn ($s) => [
                'id' => $s->id_sektor,
                'nama' => $s->nama_sektor,
                'komoditas' => $s->komoditas
                    ->sortBy('nama_komoditas')
                    ->map(fn ($k) => [
                        'id' => $k->id_komoditas,
                        'nama' => $k->nama_komoditas,
                    ])
                    ->values()
                    ->all(),
            ])->values();

        $potensiAwal = old(
            'potensi',
            $isian['potensi'] ?? []
        );
    @endphp

    <style>
        #potensiAsalRows .potensi-asal-row {
            border: 1px solid #dbe5eb;
            border-radius: 10px;
            padding: 12px;
            margin-bottom: 9px;
            background: #fff;
        }

        #potensiAsalRows .potensi-asal-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px;
        }

        #potensiAsalRows .potensi-asal-control {
            width: 100%;
            min-width: 0;
            box-sizing: border-box;
        }

        #potensiAsalRows .potensi-asal-control input {
            width: 100%;
            min-width: 0;
            box-sizing: border-box;
        }

        #potensiAsalRows .potensi-asal-label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 6px;
        }

        #potensiAsalRows .potensi-asal-legacy {
            color: #b45309;
            font-size: 12px;
        }

        @media (max-width: 560px) {
            #potensiAsalRows .potensi-asal-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 8px;
            }
        }
    </style>

    <div class="stack" id="potensiAsalRows">

        @for ($i = 0; $i < 5; $i++)
            <div class="potensi-asal-row">

                <small style="display:block;font-weight:700;margin-bottom:10px">
                    Potensi {{ $i + 1 }}
                </small>

                <div class="potensi-asal-grid">

                    <div class="potensi-asal-control">
                        <label class="potensi-asal-label">
                            Sektor
                        </label>

                        <input
                            type="text"
                            class="potensi-asal-sektor"
                            list="daftar-sektor-{{ $i }}"
                            placeholder="Cari sektor..."
                            autocomplete="off"
                            aria-label="Sektor potensi {{ $i + 1 }}"
                        >

                        <datalist id="daftar-sektor-{{ $i }}">
                            @foreach ($masterPotensi as $s)
                                <option value="{{ $s['nama'] }}"></option>
                            @endforeach
                        </datalist>
                    </div>

                    <div class="potensi-asal-control">
                        <label class="potensi-asal-label">
                            Komoditas
                        </label>

                        <input
                            type="text"
                            class="potensi-asal-komoditas"
                            list="daftar-komoditas-{{ $i }}"
                            placeholder="Cari komoditas..."
                            autocomplete="off"
                            aria-label="Komoditas potensi {{ $i + 1 }}"
                        >

                        <datalist id="daftar-komoditas-{{ $i }}">
                        </datalist>
                    </div>

                </div>

                <input
                    type="hidden"
                    name="potensi[]"
                    class="potensi-asal-value"
                    value="{{ $potensiAwal[$i] ?? '' }}"
                >

                <small
                    class="potensi-asal-legacy"
                    style="display:block;margin-top:7px"
                    hidden>
                </small>

            </div>
        @endfor

    </div>

    <p class="hint" id="potensiHint">
        Cari atau pilih sektor dan komoditas.
        Komoditas yang dipilih akan otomatis mengisi sektor
        apabila hanya cocok dengan satu sektor.
        Minimal satu dan maksimal lima potensi.
    </p>

    @error('potensi')
        <p class="error">{{ $message }}</p>
    @enderror

    @error('potensi.*')
        <p class="error">{{ $message }}</p>
    @enderror

    <script>
    (() => {
        const master = @json($masterPotensi);

        const norm = value => String(value ?? '')
            .trim()
            .toLocaleLowerCase('id');

        const rows = document.querySelectorAll(
            '#potensiAsalRows .potensi-asal-row'
        );

        rows.forEach(row => {

            const sektor = row.querySelector(
                '.potensi-asal-sektor'
            );

            const komoditas = row.querySelector(
                '.potensi-asal-komoditas'
            );

            const nilai = row.querySelector(
                '.potensi-asal-value'
            );

            const legacy = row.querySelector(
                '.potensi-asal-legacy'
            );

            const daftar = document.getElementById(
                komoditas.getAttribute('list')
            );

            const awal = nilai.value.trim();

            function cariSektor() {
                return master.find(s =>
                    norm(s.nama) === norm(sektor.value)
                );
            }

            function isiDaftarKomoditas() {
                const s = cariSektor();

                const daftarKomoditas = s
                    ? s.komoditas
                    : master.flatMap(x => x.komoditas);

                const unik = new Map();

                daftarKomoditas.forEach(k => {
                    if (!unik.has(norm(k.nama))) {
                        unik.set(norm(k.nama), k.nama);
                    }
                });

                daftar.replaceChildren();

                [...unik.values()].forEach(nama => {
                    daftar.appendChild(
                        new Option(nama)
                    );
                });
            }

            function sinkron() {
                const s = cariSektor();

                let pilihan = [];

                if (s) {
                    pilihan = s.komoditas.filter(k =>
                        norm(k.nama) === norm(komoditas.value)
                    );
                } else {
                    master.forEach(x => {
                        x.komoditas.forEach(k => {
                            if (
                                norm(k.nama) === norm(komoditas.value)
                            ) {
                                pilihan.push({
                                    sektor: x,
                                    komoditas: k
                                });
                            }
                        });
                    });

                    if (pilihan.length === 1) {
                        sektor.value = pilihan[0].sektor.nama;
                        isiDaftarKomoditas();
                        nilai.value =
                            `${pilihan[0].sektor.nama} (${pilihan[0].komoditas.nama})`;

                        legacy.hidden = true;
                        return;
                    }
                }

                if (s && pilihan.length === 1) {
                    nilai.value =
                        `${s.nama} (${pilihan[0].nama})`;

                    legacy.hidden = true;
                } else {
                    nilai.value = '';
                }
            }

            sektor.addEventListener('input', () => {
                isiDaftarKomoditas();
                sinkron();
            });

            sektor.addEventListener('change', () => {
                const s = cariSektor();

                if (s) {
                    const cocok = s.komoditas.some(k =>
                        norm(k.nama) === norm(komoditas.value)
                    );

                    if (!cocok) {
                        komoditas.value = '';
                    }
                }

                isiDaftarKomoditas();
                sinkron();
            });

            komoditas.addEventListener('input', () => {
                const kata = norm(komoditas.value);

                // Cari komoditas di seluruh master.
                // Jika hanya ada satu sektor yang cocok,
                // sektor akan terisi otomatis.
                const cocok = [];

                master.forEach(s => {
                    s.komoditas.forEach(k => {
                        if (norm(k.nama) === kata && kata !== '') {
                            cocok.push({s, k});
                        }
                    });
                });

                if (cocok.length === 1) {
                    sektor.value = cocok[0].s.nama;
                    isiDaftarKomoditas();
                }

                sinkron();
            });

            komoditas.addEventListener('change', sinkron);

            // Pulihkan data lama.
            if (awal) {
                const pasangan = awal.match(/^(.+?)\s*\((.+)\)$/);

                if (pasangan) {
                    const s = master.find(x =>
                        norm(x.nama) === norm(pasangan[1])
                    );

                    const k = s?.komoditas.find(x =>
                        norm(x.nama) === norm(pasangan[2])
                    );

                    if (s && k) {
                        sektor.value = s.nama;
                        komoditas.value = k.nama;
                        isiDaftarKomoditas();
                        sinkron();
                    } else {
                        legacy.textContent =
                            'Potensi lama: ' + awal;
                        legacy.hidden = false;
                    }
                } else {
                    const cocok = [];

                    master.forEach(s => {
                        s.komoditas.forEach(k => {
                            if (norm(k.nama) === norm(awal)) {
                                cocok.push({s, k});
                            }
                        });
                    });

                    if (cocok.length === 1) {
                        sektor.value = cocok[0].s.nama;
                        komoditas.value = cocok[0].k.nama;
                        isiDaftarKomoditas();
                        sinkron();
                    } else {
                        legacy.textContent =
                            'Potensi lama: ' + awal;
                        legacy.hidden = false;
                    }
                }
            }

            isiDaftarKomoditas();
        });

    })();
    </script>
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
                lalu pilih moda transportasi dan komoditas. Jumlah dan satuan bersifat opsional.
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
                Jumlah dan satuan data boleh dikosongkan apabila belum diketahui.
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
        position: relative;
    }

    .kom-row:focus-within {
        z-index: 20;
    }

    .kom-row input,
    .kom-row select {
        width: 100%;
        min-width: 0;
    }

    /* Autocomplete komoditas: tampil langsung saat pengguna mengetik. */
    .kom-autocomplete {
        position: relative;
        z-index: 1;
        width: 100%;
        min-width: 0;
    }

    .kom-autocomplete:focus-within {
        z-index: 30;
    }

    .kom-autocomplete > input {
        width: 100%;
        min-width: 0;
    }

    .kom-saran {
        position: absolute;
        top: calc(100% + 4px);
        left: 0;
        right: 0;
        z-index: 1000;
        max-height: 220px;
        overflow-y: auto;
        padding: 4px;
        margin: 0;
        list-style: none;
        background: #fff;
        border: 1px solid #bae6fd;
        border-radius: 9px;
        box-shadow: 0 8px 20px rgba(15, 23, 42, .14);
    }

    .kom-saran[hidden] {
        display: none !important;
    }

    .kom-saran button {
        display: block;
        width: 100%;
        padding: 9px 10px;
        border: 0;
        border-radius: 6px;
        background: #fff;
        color: #0f172a;
        text-align: left;
        font: inherit;
        font-size: .86rem;
        cursor: pointer;
    }

    .kom-saran button:hover,
    .kom-saran button:focus {
        outline: none;
        background: #ecfeff;
        color: #0e7490;
    }

    .kom-saran-kosong {
        padding: 9px 10px;
        color: #64748b;
        font-size: .8rem;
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

        .kom-row .kom-autocomplete,
        .kom-row .sektor {
            grid-column: 1 / -1;
        }
    }
</style>
<style>
.moda-tujuan .chips {
    display: grid !important;
    grid-template-columns: repeat(auto-fit, minmax(145px, 1fr));
    gap: 10px !important;
}

.moda-tujuan .chips label.chip {
    position: relative;
    display: flex !important;
    flex-direction: column;
    align-items: flex-start !important;
    justify-content: center;
    gap: 7px;
    min-height: 100px;
    padding: 14px !important;
    border: 1px solid #dbe4ee !important;
    border-radius: 12px !important;
    background: #fff;
    cursor: pointer;
    transition: .18s ease;
    outline: none !important;
}

.moda-tujuan .chips label.chip:hover {
    border-color: #0891b2 !important;
    transform: translateY(-1px);
}

.moda-tujuan .chip > span {
    padding: 0 !important;
    background: transparent !important;
    border: 0 !important;
    font-size: 14px;
    font-weight: 600;
    color: #334155 !important;
}

.moda-tujuan .chip > input {
    display: block !important;
    position: absolute !important;
    top: 13px !important;
    right: 13px !important;
    left: auto !important;
    width: 16px !important;
    height: 16px !important;
    opacity: 1 !important;
    accent-color: #0891b2;
    clip: auto !important;
    clip-path: none !important;
}

.moda-tujuan .chip.ias-selected {
    background: #ecfeff !important;
    border-color: #0891b2 !important;
}

.moda-tujuan .ias-moda-icon {
    font-size: 22px;
    line-height: 1;
}

.moda-tujuan .ias-moda-status {
    font-size: 10px;
    font-weight: 600;
    color: #64748b;
    line-height: 1.4;
}

.moda-tujuan .ias-recommended .ias-moda-status {
    color: #15803d;
}

.moda-tujuan .ias-alternative .ias-moda-status {
    color: #b45309;
}

.ias-reset-moda {
    margin-top: 10px;
    padding: 7px 12px;
    border: 1px solid #bae6fd;
    border-radius: 8px;
    background: #f0f9ff;
    color: #0369a1;
    font-size: 12px;
    cursor: pointer;
}

.ias-moda-help {
    display: block;
    margin-top: 10px;
    font-size: 11px;
    color: #64748b;
    line-height: 1.5;
}
</style>
<style>
.moda-tujuan .ias-moda-icon {
    display: none !important;
}

.moda-tujuan .chips label.chip {
    min-height: 70px !important;
    padding: 14px !important;
    gap: 5px !important;
}

.moda-tujuan .chip > span {
    padding-right: 22px !important;
}

.moda-tujuan .ias-moda-status {
    font-size: 11px !important;
}
</style>
<style>
.moda-tujuan .chips label.chip {
    display: grid !important;
    grid-template-columns: 36px 1fr;
    align-items: center !important;
    column-gap: 10px !important;
    row-gap: 4px !important;
    min-height: 78px !important;
    padding: 13px 30px 13px 13px !important;
    border-radius: 12px !important;
}

.moda-tujuan .ias-moda-icon {
    display: flex !important;
    align-items: center;
    justify-content: center;
    grid-column: 1;
    grid-row: 1 / 3;
    width: 36px;
    height: 36px;
    border-radius: 9px;
    background: #f1f5f9;
    color: #64748b;
}

.moda-tujuan .ias-moda-icon svg {
    width: 23px;
    height: 23px;
}

.moda-tujuan .ias-selected .ias-moda-icon {
    background: #cffafe;
    color: #0891b2;
}

.moda-tujuan .chip > span {
    grid-column: 2;
    grid-row: 1;
    padding: 0 !important;
    font-size: 13px !important;
}

.moda-tujuan .ias-moda-status {
    grid-column: 2;
    grid-row: 2;
    font-size: 10px !important;
    line-height: 1.4;
}

.moda-tujuan .chip > input {
    z-index: 3;
    pointer-events: auto !important;
    cursor: pointer;
}

.moda-tujuan .ias-moda-icon,
.moda-tujuan .ias-moda-status {
    pointer-events: none;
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

        satuan.required = false;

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

    // Saran indikatif; tidak mengubah pilihan moda atau payload pengajuan.
    function saranModa(d, id) {
        const asalData = kab.find(k => Number(k.id) === Number(asal()?.value));
        const tujuanData = kab.find(k => Number(k.id) === Number(id));
        const norm = x => String(x || '').trim().toLowerCase();
        // Kelompok kepulauan, bukan bukti koneksi jalan atau layanan aktif.
        const a = asalData?.land_part_id;
const b = tujuanData?.land_part_id;

const sama = !!(a && b && a === b);
const beda = !!(a && b && a !== b);

function jarakGeografis(p1, p2) {
    const raw = [
        p1?.latitude, p1?.longitude,
        p2?.latitude, p2?.longitude
    ];

    if (raw.some(v => v === null || v === undefined || String(v).trim() === '')) {
        return null;
    }

    const [lat1, lon1, lat2, lon2] = raw.map(Number);

    if (![lat1, lon1, lat2, lon2].every(Number.isFinite)) {
        return null;
    }

    if (Math.abs(lat1) > 90 || Math.abs(lat2) > 90 ||
        Math.abs(lon1) > 180 || Math.abs(lon2) > 180) {
        return null;
    }

    const rad = x => x * Math.PI / 180;
    const dLat = rad(lat2 - lat1);
    const dLon = rad(lon2 - lon1);

    const h =
        Math.sin(dLat / 2) ** 2 +
        Math.cos(rad(lat1)) *
        Math.cos(rad(lat2)) *
        Math.sin(dLon / 2) ** 2;

    return 6371 * 2 * Math.asin(
        Math.sqrt(Math.max(0, Math.min(1, h)))
    );
}

const jarak = jarakGeografis(asalData, tujuanData);

const jauh = jarak !== null && jarak >= 1000;
const sangatJauh = jarak !== null && jarak >= 2000;
        const darat = new Set(), laut = new Set(), udara = new Set(), catatan = new Set();
        let barang = false, orang = false, besar = false;
        for (const k of d.komoditas) {
            const n = norm(k.nama), u = norm(k.satuan_data);
            const q = Number(String(k.jumlah || '').replace(',', '.'));
            if (!n) continue;

            const jumlahValid =
                String(k.jumlah ?? '').trim() !== '' &&
                Number.isFinite(q) &&
                q > 0;

            const dataKuantitasLengkap =
                jumlahValid && Boolean(u);

            if (!dataKuantitasLengkap) {
                catatan.add(
                    k.nama + ': jumlah atau satuan belum tersedia. ' +
                    'Rekomendasi menggunakan karakteristik komoditas ' +
                    'dan kondisi geografis. Kapasitas muatan belum dapat dinilai.'
                );
            }
            const sektor = (cariSektor(n) || []).map(norm);
            if (/wisatawan|penumpang/.test(n) || /wisatawan|penumpang/.test(u)) {
                orang = true;
                darat.add('angkutan penumpang'); laut.add('kapal penumpang'); udara.add('penerbangan penumpang');
                catatan.add('Jumlah perjalanan bukan jumlah penumpang dalam satu keberangkatan.');
                continue;
            }
            if (sektor.includes('pariwisata')) {
                catatan.add(k.nama + ': konfirmasi apakah indikator perjalanan orang atau barang.');
                continue;
            }
            if (/\b(gas alam|lng|lpg|bahan berbahaya)\b/.test(n)) {
                catatan.add(k.nama + ': kajian angkutan khusus dan izin diperlukan.'); continue;
            }
            barang = true;
            const kg = dataKuantitasLengkap
                ? /^(ton|tonase)$/.test(u)
                    ? q * 1000
                    : /^(kg|kilogram)$/.test(u)
                        ? q
                        : /^(kwintal|kuintal)$/.test(u)
                            ? q * 100
                            : null
                : null;
            if (kg !== null && kg >= 10000) besar = true;
            if (u === 'ekor' || /\bhidup\b/.test(n)) {
                darat.add('angkutan hewan sesuai jenis'); laut.add('kapal dengan fasilitas angkutan hewan');
                catatan.add('Hewan hidup: konfirmasi jenis, karantina dan kapasitas.');
            } else if (/\b(udang|ikan|kepiting|daging|susu|buah|sayur)\b/.test(n) || sektor.some(x => /perikanan|hortikultura/.test(x))) {
                darat.add('truk sesuai kebutuhan suhu'); laut.add('kapal dengan penanganan suhu sesuai'); udara.add('kargo mudah rusak jika mendesak');
                catatan.add('Komoditas mudah rusak: konfirmasi bentuk dan kebutuhan rantai dingin.');
            } else {
                darat.add('truk barang'); laut.add('kapal barang');
            }
        }
        const hasil = [];
const utama = [];
const alternatif = [];

if (!barang && !orang) {
    return {
        hasil: [...catatan],
        utama,
        alternatif
    };
}

if (jarak !== null) {
    hasil.push(
        'Jarak geografis: sekitar ' +
        Math.round(jarak).toLocaleString('id-ID') +
        ' km (garis lurus).'
    );
}

if (!sama && !beda) {
    hasil.push(
        'Poligon daratan belum teridentifikasi. ' +
        'Rekomendasi utama belum dapat ditentukan.'
    );

    return {
        hasil: hasil.concat([...catatan]),
        utama,
        alternatif
    };
}

if (sama) {
    utama.push('darat');

    hasil.push(
        'Satu poligon daratan. Darat menjadi prioritas ' +
        'apabila jaringan jalan memadai.'
    );
}

if (beda) {
    utama.push('darat');

    hasil.push(
        'Lintas poligon daratan. Darat berperan sebagai ' +
        'penghubung menuju simpul transportasi.'
    );
}

// Rekomendasi angkutan barang

if (barang) {
    if (beda) {
        utama.push('laut');

        hasil.push(
            'Barang: kandidat Darat - Laut - Darat.'
        );
    } else {
        alternatif.push('laut');

        hasil.push(
            'Barang: prioritaskan angkutan darat sesuai karakteristik muatan.'
        );
    }

    if (besar) {
        catatan.add(
            'Volume besar memerlukan kajian kapasitas dan frekuensi ' +
            'angkutan apabila benar-benar didistribusikan.'
        );
    }

    if (udara.size) {
        catatan.add(
            'Kargo udara hanya dipertimbangkan untuk kebutuhan ' +
            'mendesak dan muatan yang memenuhi persyaratan.'
        );
    }
}

// Rekomendasi angkutan penumpang

if (orang) {
    if (beda && jauh) {
        utama.push('udara');

        hasil.push(
            'Penumpang: Udara menjadi kandidat prioritas ' +
            'untuk perjalanan lintas daratan jarak jauh.'
        );

        hasil.push(
            'Pola penumpang: Darat - Udara - Darat.'
        );

        if (!barang) {
            alternatif.push('laut');
        }
    } else if (beda) {
        utama.push('laut');

        alternatif.push('udara');

        hasil.push(
            'Penumpang: Laut sebagai kandidat utama; ' +
            'Udara sebagai alternatif.'
        );
    } else if (sangatJauh) {
        utama.push('udara');

        hasil.push(
            'Penumpang: pertimbangkan Udara karena jarak geografis yang jauh.'
        );
    } else {
        alternatif.push('udara');

        hasil.push(
            'Penumpang: prioritaskan Darat jika akses jalan memadai.'
        );
    }
}

if (darat.size) {
    hasil.push(
        'Darat: ' + [...darat].join('; ') + '.'
    );
}

if (laut.size) {
    hasil.push(
        'Laut: ' + [...laut].join('; ') + '.'
    );
}

if (udara.size) {
    alternatif.push('udara');

    hasil.push(
        'Udara: ' + [...udara].join('; ') + '.'
    );
}

if (barang && orang) {
    catatan.add(
        'Rekomendasi barang dan penumpang merupakan kebutuhan ' +
        'layanan terpisah, bukan satu perjalanan angkutan.'
    );
}

const stasiunAsal = asalData?.stasiun || [];
const stasiunTujuan = tujuanData?.stasiun || [];

const adaKAAsal = stasiunAsal.length > 0;
const adaKATujuan = stasiunTujuan.length > 0;

if (sama && adaKAAsal && adaKATujuan) {

    const layananKA = [];

    if (barang && besar && jarak !== null && jarak >= 100) {
        layananKA.push('KA Barang');
    }

    if (orang) {
        layananKA.push('KA Penumpang');
    }

    if (layananKA.length) {
        alternatif.push('kereta api');

        hasil.push(
            'Kereta Api: kandidat ' + layananKA.join(' dan ') +
            ' berdasarkan keberadaan fasilitas di kedua wilayah.'
        );

        hasil.push(
            'Referensi stasiun asal: ' +
            stasiunAsal.slice(0, 3).join(', ') + '.'
        );

        hasil.push(
            'Referensi stasiun tujuan: ' +
            stasiunTujuan.slice(0, 3).join(', ') + '.'
        );

        hasil.push(
            'Pola kandidat: Darat - Kereta Api - Darat.'
        );

        catatan.add(
            'Koneksi rel, jenis layanan stasiun dan kapasitas ' +
            'Kereta Api masih memerlukan verifikasi.'
        );
    }

} else if (beda && (adaKAAsal || adaKATujuan)) {

    hasil.push(
        'Kereta Api dapat dikaji sebagai segmen regional ' +
        'pada wilayah yang memiliki fasilitas stasiun.'
    );

} else if (sama && (adaKAAsal || adaKATujuan)) {

    catatan.add(
        'Referensi stasiun hanya tersedia pada salah satu wilayah. ' +
        'Perlu kajian akses ke stasiun penghubung.'
    );
}

const rekomendasi = [...new Set(utama)];

return {
    hasil: hasil.concat([...catatan]),
    utama: rekomendasi,
    alternatif: [...new Set(alternatif)].filter(
        m => !rekomendasi.includes(m)
    )
};
    }

    function render(fokus) {
        rows.innerHTML = '';

        document.getElementById('tujuanKosong').hidden =
            dipilih.size > 0;

        let n = 0;
        let elFokus = null;

        dipilih.forEach((d, id) => {
            const i = n++;

if (typeof d.iasManual === 'undefined') {
    d.iasManual = d.moda.length > 0;
}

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

            if (i > 0) {
                const [idPertama, pertama] = dipilih.entries().next().value;
                const labelSalin = document.createElement('label');
                labelSalin.style.cssText = 'display:flex;align-items:center;gap:8px;margin:10px 0;cursor:pointer';
                const cekSalin = document.createElement('input');
                cekSalin.type = 'checkbox';
                cekSalin.checked = d.salinDari === idPertama;
                cekSalin.style.cssText = 'width:auto;flex:none;margin:0';
                const teksSalin = document.createElement('span');
                teksSalin.textContent = 'Salin komoditas dari tujuan pertama (' + pertama.nama + ')';
                labelSalin.append(cekSalin, teksSalin);
                card.appendChild(labelSalin);
                const infoSalin = document.createElement('small');
                infoSalin.style.cssText = 'display:block;margin:0 0 10px;line-height:1.5';
                infoSalin.textContent = 'Menyalin nama, jumlah dan satuan sekali saja. Hasil dapat diedit; melepas centang tidak menghapus data. Pastikan jumlah memang berlaku untuk tujuan ini.';
                card.appendChild(infoSalin);
                cekSalin.addEventListener('change', () => {
                    if (!cekSalin.checked) {
                        delete d.salinDari;
                        return;
                    }
                    if (!pertama.komoditas.length || pertama.komoditas.some(k => !String(k.nama || '').trim())) {
                        alert('Isi nama komoditas pada tujuan pertama terlebih dahulu.');
                        cekSalin.checked = false;
                        return;
                    }
                    if (d.komoditas.some(k => String(k.nama || '').trim() || String(k.jumlah ?? '').trim() || k.satuan_data) && !window.confirm('Ganti daftar komoditas tujuan ini dengan daftar dari tujuan pertama?')) {
                        cekSalin.checked = false;
                        return;
                    }
                    d.komoditas = pertama.komoditas.map(k => ({...k}));
                    d.salinDari = idPertama;
                    render();
                });
                card.addEventListener('input', e => {
                    if (e.target.closest('.kom-row')) {
                        delete d.salinDari;
                        cekSalin.checked = false;
                    }
                });
                card.addEventListener('change', e => {
                    if (e.target.closest('.kom-row')) {
                        delete d.salinDari;
                        cekSalin.checked = false;
                    }
                });
            }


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
    d.moda = d.moda.map(Number);
                    d.iasManual = true;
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

const bantuanModa = document.createElement('small');
bantuanModa.className = 'ias-moda-help';
bantuanModa.textContent =
    'Saran IAS dipilih otomatis. Anda dapat menyesuaikan pilihan moda.';

const resetModa = document.createElement('button');
resetModa.type = 'button';
resetModa.className = 'ias-reset-moda';
resetModa.textContent = 'Terapkan ulang saran IAS';

resetModa.onclick = () => {
    const saran = saranModa(d, id);

    if (!saran.utama.length) {
        alert('Belum tersedia rekomendasi utama.');
        return;
    }

    d.iasManual = false;
    refreshSaran();
};

fieldModa.append(bantuanModa, resetModa);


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

                // Gunakan autocomplete custom agar saran muncul saat mengetik,
                // bukan menunggu pengguna mengklik ulang kolom.
                kom.autocomplete = 'off';
                kom.setAttribute(
                    'aria-label',
                    `Komoditas ${m + 1} ke ${d.nama}`
                );

                const komWrap = document.createElement('div');
                komWrap.className = 'kom-autocomplete';

                const daftarSaranKom = document.createElement('div');
                daftarSaranKom.className = 'kom-saran';
                daftarSaranKom.id = `saran-komoditas-${id}-${m}`;
                daftarSaranKom.setAttribute('role', 'listbox');
                daftarSaranKom.hidden = true;

                kom.setAttribute('role', 'combobox');
                kom.setAttribute('aria-autocomplete', 'list');
                kom.setAttribute('aria-expanded', 'false');
                kom.setAttribute('aria-controls', daftarSaranKom.id);

                komWrap.append(kom, daftarSaranKom);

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

                    // Filter dan tampilkan referensi pada setiap perubahan karakter.
                    tampilkanSaranKomoditas();
                });

                function tutupSaranKomoditas() {
                    daftarSaranKom.replaceChildren();
                    daftarSaranKom.hidden = true;
                    kom.setAttribute('aria-expanded', 'false');
                }

                function pilihKomoditas(namaPilihan) {
                    kom.value = namaPilihan;
                    kom.dispatchEvent(new Event('input', { bubbles: true }));
                    tutupSaranKomoditas();
                    kom.focus();
                }

                function tampilkanSaranKomoditas() {
                    const kata = String(kom.value || '').trim().toLocaleLowerCase('id');
                    daftarSaranKom.replaceChildren();

                    if (!kata) {
                        tutupSaranKomoditas();
                        return;
                    }

                    const hasil = [];
                    const sudahAda = new Set();

                    komoditas.forEach(item => {
                        const namaItem = String(item.nama || '').trim();
                        const kunci = namaItem.toLocaleLowerCase('id');

                        if (namaItem && kunci.includes(kata) && !sudahAda.has(kunci)) {
                            sudahAda.add(kunci);
                            hasil.push(namaItem);
                        }
                    });

                    hasil.slice(0, 10).forEach(namaItem => {
                        const opsi = document.createElement('button');
                        opsi.type = 'button';
                        opsi.setAttribute('role', 'option');
                        opsi.textContent = namaItem;
                        opsi.addEventListener('mousedown', event => {
                            // Mencegah input kehilangan fokus sebelum opsi dipilih.
                            event.preventDefault();
                            pilihKomoditas(namaItem);
                        });
                        daftarSaranKom.appendChild(opsi);
                    });

                    if (!hasil.length) {
                        const kosong = document.createElement('div');
                        kosong.className = 'kom-saran-kosong';
                        kosong.textContent = 'Tidak ada komoditas yang cocok. Anda tetap dapat menggunakan nama yang diketik.';
                        daftarSaranKom.appendChild(kosong);
                    }

                    daftarSaranKom.hidden = false;
                    kom.setAttribute('aria-expanded', 'true');
                }

                kom.addEventListener('focus', () => {
                    if (kom.value.trim()) tampilkanSaranKomoditas();
                });

                kom.addEventListener('keydown', event => {
                    if (event.key === 'Escape') {
                        tutupSaranKomoditas();
                    } else if (event.key === 'Enter' && !daftarSaranKom.hidden) {
                        const opsiPertama = daftarSaranKom.querySelector('button[role="option"]');
                        if (opsiPertama) {
                            event.preventDefault();
                            pilihKomoditas(opsiPertama.textContent);
                        }
                    }
                });

                kom.addEventListener('blur', () => {
                    // Beri kesempatan event mousedown pada pilihan berjalan lebih dulu.
                    window.setTimeout(tutupSaranKomoditas, 120);
                });

                // Jumlah (type text + inputmode decimal supaya tampil sama dengan kolom lain)
                const jumlah = document.createElement('input');

                jumlah.type = 'text';
                jumlah.inputMode = 'decimal';
                jumlah.name =
                    `tujuan[${i}][komoditas][${m}][jumlah]`;

                jumlah.value = k.jumlah;
                jumlah.required = false;
                jumlah.maxLength = 15;
                jumlah.autocomplete = 'off';
                jumlah.placeholder = 'Opsional';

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
                x.textContent = '\u00D7';

                x.setAttribute(
                    'aria-label',
                    `Hapus komoditas ${m + 1} ke ${d.nama}`
                );

                // Minimal satu komoditas per tujuan.
                x.disabled = d.komoditas.length === 1;

                x.onclick = () => {
                    delete d.salinDari;
                    d.komoditas.splice(m, 1);
                    render();
                };

                row.append(
                    komWrap,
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
                delete d.salinDari;
                d.komoditas.push(kosongKom());
                render(id);
            };

            card.appendChild(tambah);

            const panel = document.createElement('div');
            panel.style.cssText = 'margin:12px 0;padding:12px;border:1px solid #0891b2;border-radius:8px;line-height:1.5';
            panel.setAttribute('aria-live', 'polite');
            function refreshSaran() {
                panel.replaceChildren();
                const judul = document.createElement('strong');
                judul.textContent = 'Saran Moda IAS (indikatif)';
                panel.appendChild(judul);
                const {hasil, utama, alternatif} = saranModa(d, id);

const lengkap = d.komoditas.length > 0 &&
    d.komoditas.every(k =>
        String(k.nama || '').trim()
    );

if (!d.iasManual && lengkap && utama.length) {
    d.moda = daftarModa.filter(m =>
        utama.includes(
            String(m.nama_moda).trim().toLowerCase()
        )
    ).map(m => Number(m.id_moda));
}

const ikonModa = {
    darat: '<rect x="2" y="5" width="13" height="12" rx="2"/><path d="M15 9h4l3 4v4h-7"/><circle cx="6" cy="18" r="2"/><circle cx="18" cy="18" r="2"/>',
    laut: '<path d="M12 3v4M8 7h8v6M5 13l7-3 7 3-3 6H8zM2 21c2 0 2-2 4-2s2 2 4 2 2-2 4-2 2 2 4 2 2-2 4-2"/>',
    udara: '<path d="M17 21v-8l-5-3V4a2 2 0 0 0-4 0v6l-5 3v8l7-3 7 3Z" transform="translate(2 0)"/>',
    'kereta api': '<rect x="4" y="3" width="16" height="15" rx="4"/><path d="M4 11h16M12 3v8M8 18l-3 3M16 18l3 3"/><circle cx="8" cy="14" r="1"/><circle cx="16" cy="14" r="1"/>'
};

chips.querySelectorAll('label.chip').forEach(label => {
    const nama = label.querySelector('span')
        .textContent.trim().toLowerCase();

    const cek = label.querySelector('input');
    const recommended = utama.includes(nama);
    const optional = alternatif.includes(nama);

    cek.checked = d.moda.map(Number).includes(Number(cek.value));

    label.classList.toggle('ias-selected', cek.checked);
    label.classList.toggle('ias-recommended', recommended);
    label.classList.toggle('ias-alternative', optional);

    let ikon = label.querySelector('.ias-moda-icon');

    if (!ikon) {
        ikon = document.createElement('div');
        ikon.className = 'ias-moda-icon';
        ikon.setAttribute('aria-hidden', 'true');
        label.insertBefore(ikon, label.querySelector('span'));
    }

    ikon.innerHTML = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' + (ikonModa[nama] || '') + '</svg>';

    let tag = label.querySelector('.ias-moda-status');

    if (!tag) {
        tag = document.createElement('small');
        tag.className = 'ias-moda-status';
        label.appendChild(tag);
    }

    tag.textContent = recommended
        ? 'Direkomendasikan'
        : optional
            ? 'Alternatif'
            : 'Belum direkomendasikan';
});

perbaruiRingkasan();
const daftar = document.createElement('ul');
                daftar.style.cssText = 'padding-left:20px;margin:6px 0';
                for (const teks of hasil.length ? hasil : ['Isi nama komoditas untuk melihat saran. Jumlah dan satuan bersifat opsional.']) {
                    const li = document.createElement('li');
                    li.textContent = teks;
                    daftar.appendChild(li);
                }
                panel.appendChild(daftar);
                const catatan = document.createElement('small');
                catatan.textContent = 'Pilihan tetap di tangan Pemda. Belum memverifikasi jaringan, simpul, jadwal, biaya atau kapasitas aktual. Jumlah potensi bukan otomatis volume kiriman.';
                panel.appendChild(catatan);
            }
            card.addEventListener('input', event => {
    if (chips.contains(event.target)) return;
    refreshSaran();
});
            card.addEventListener('change', refreshSaran);
            refreshSaran();
            card.append(panel, fieldModa);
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

            li.textContent = k.nama + " - " + k.provinsi;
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
                                !String(k.nama ?? '').trim() ||
                (
                    String(k.jumlah ?? '').trim() !== '' &&
                    (
                        !Number.isFinite(
                            Number(k.jumlah)
                        ) ||
                        Number(k.jumlah) <= 0
                    )
                )
            )) {
                pesan = 'Isi nama komoditas dan pastikan jumlah valid jika diisi untuk ' + d.nama + '.';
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



<style id="fix-komoditas-remove">
.kom-row .hapus {
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    width: 32px !important;
    height: 36px !important;
    padding: 0 !important;
    border: 0 !important;
    background: transparent !important;
    color: #dc2626 !important;
    font-family: Arial, sans-serif !important;
    font-size: 25px !important;
    font-weight: 400 !important;
    line-height: 1 !important;
    cursor: pointer;
}

.kom-row .hapus:hover:not(:disabled) {
    color: #991b1b !important;
    background: #fef2f2 !important;
    border-radius: 6px;
}

.kom-row .hapus:disabled {
    opacity: .3;
    cursor: not-allowed;
}
</style>
@endsection
