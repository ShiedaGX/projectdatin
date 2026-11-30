{{-- =========================================================
     SNAPSHOT HISTORIS SURAT CHR
========================================================= --}}

@php
    $historis = $historis ?? [];

    $statusHistoris = $historis['status'] ?? 'akses_ditolak';

    $snapshotValid =
        $statusHistoris === 'valid'
        && is_array($historis['data'] ?? null);

    $snapshotData = $snapshotValid
        ? $historis['data']
        : [];

    $tampil = static function ($nilai) {
        if (
            $nilai === null
            || !is_scalar($nilai)
            || trim((string) $nilai) === ''
        ) {
            return '-';
        }

        return (string) $nilai;
    };

    $tanggalSnapshot = static function ($nilai) {
        if (!$nilai || !is_string($nilai)) {
            return '-';
        }

        try {
            return \Illuminate\Support\Carbon::parse($nilai)
                ->timezone(config('app.timezone'))
                ->format('d-m-Y H:i:s');
        } catch (\Throwable $e) {
            return '-';
        }
    };

    $formatJumlah = static function ($nilai) {
        /*
         * Snapshot menyimpan desimal sebagai string.
         * Format langsung tanpa konversi ke float agar
         * presisi nilai historis tetap dipertahankan.
         */

        if (!is_string($nilai) && !is_int($nilai)) {
            return '-';
        }

        $nilai = trim((string) $nilai);

        if (!preg_match(
            '/\A(-?)([0-9]+)(?:\.([0-9]+))?\z/',
            $nilai,
            $bagian
        )) {
            return '-';
        }

        $tanda = $bagian[1];

        $bulat = ltrim($bagian[2], '0');

        $bulat = $bulat === '' ? '0' : $bulat;

        $desimal = rtrim($bagian[3] ?? '', '0');

        if ($bulat === '0' && $desimal === '') {
            $tanda = '';
        }

        $bulat = preg_replace(
            '/\B(?=(?:[0-9]{3})+(?![0-9]))/',
            '.',
            $bulat
        );

        return $tanda
            . $bulat
            . ($desimal !== '' ? ',' . $desimal : '');
    };

    $kelasHistoris = match ($statusHistoris) {
        'valid' => 'chr-snapshot-valid',
        'legacy' => 'chr-snapshot-legacy',
        'invalid' => 'chr-snapshot-invalid',
        'draf' => 'chr-snapshot-draf',
        default => 'chr-snapshot-invalid',
    };
@endphp

@once
    <style>
        .chr-snapshot {
            margin: 16px 0;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            overflow: hidden;
            min-width: 0;
        }

        .chr-snapshot-notice {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            padding: 15px 16px;
            line-height: 1.65;
        }

        .chr-snapshot-notice svg {
            flex-shrink: 0;
            margin-top: 2px;
        }

        .chr-snapshot-notice strong {
            display: block;
            font-size: .88rem;
            margin-bottom: 3px;
        }

        .chr-snapshot-notice p {
            margin: 0;
            font-size: .79rem;
        }

        .chr-snapshot-valid {
            background: #f0fdf4;
            color: #166534;
            border-bottom: 1px solid #bbf7d0;
        }

        .chr-snapshot-legacy {
            background: #fffbeb;
            color: #92400e;
        }

        .chr-snapshot-invalid {
            background: #fef2f2;
            color: #991b1b;
        }

        .chr-snapshot-draf {
            background: #f8fafc;
            color: #475569;
        }

        .chr-snapshot-meta {
            margin-top: 7px;
            font-size: .72rem;
        }

        .chr-snapshot-body {
            padding: 16px;
        }

        .chr-snapshot-block {
            margin-bottom: 18px;
        }

        .chr-snapshot-block:last-child {
            margin-bottom: 0;
        }

        .chr-snapshot-block h4 {
            margin: 0 0 10px;
            font-size: .9rem;
            font-weight: 700;
        }

        .chr-snapshot-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px;
            margin: 0;
        }

        .chr-snapshot-field {
            padding: 11px 13px;
            border: 1px solid #e2e8f0;
            border-radius: 7px;
            min-width: 0;
        }

        .chr-snapshot-field dt {
            font-size: .72rem;
            opacity: .75;
            margin-bottom: 5px;
        }

        .chr-snapshot-field dd {
            margin: 0;
            font-size: .83rem;
            font-weight: 600;
            line-height: 1.6;
            overflow-wrap: anywhere;
        }

        .chr-snapshot-text {
            white-space: pre-wrap;
            overflow-wrap: anywhere;
            line-height: 1.7;
            font-size: .82rem;
        }

        .chr-snapshot-target {
            padding: 12px;
            margin-top: 10px;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
        }

        .chr-snapshot-target-title {
            display: block;
            margin-bottom: 10px;
            font-size: .85rem;
            font-weight: 700;
        }

        .chr-snapshot-table {
            width: 100%;
            overflow-x: auto;
        }

        .chr-snapshot-table table {
            width: 100%;
            min-width: 340px;
            margin: 0;
        }

        .chr-snapshot-table th,
        .chr-snapshot-table td {
            padding: 9px 10px;
            font-size: .78rem;
            overflow-wrap: anywhere;
        }

        .chr-snapshot-note {
            margin-top: 10px;
            font-size: .74rem;
            line-height: 1.65;
            opacity: .8;
        }

        .chr-snapshot-doc {
            padding: 10px 0;
            border-bottom: 1px solid #e2e8f0;
            overflow-wrap: anywhere;
        }

        .chr-snapshot-doc:last-child {
            border-bottom: 0;
        }

        .chr-snapshot-doc strong {
            display: block;
            font-size: .82rem;
            margin-bottom: 4px;
        }

        .chr-snapshot-doc small {
            display: block;
            font-size: .75rem;
            line-height: 1.7;
        }

        @media (max-width: 640px) {
            .chr-snapshot-grid {
                grid-template-columns: 1fr;
            }

            .chr-snapshot-body {
                padding: 12px;
            }
        }
    </style>
@endonce

@if ($statusHistoris !== 'akses_ditolak')

    <section
        class="chr-snapshot"
        data-snapshot-status="{{ $statusHistoris }}"
        aria-label="Riwayat data pengajuan CHR"
    >

        {{-- =================================================
             STATUS SNAPSHOT
        ================================================= --}}

        <div
            class="chr-snapshot-notice {{ $kelasHistoris }}"
            role="status"
        >

            <svg
                viewBox="0 0 24 24"
                width="22"
                height="22"
                fill="none"
                stroke="currentColor"
                stroke-width="1.8"
                stroke-linecap="round"
                stroke-linejoin="round"
                aria-hidden="true"
            >

                @if ($snapshotValid)

                    <path d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11z"/>
                    <path d="m9 12 2 2 4-4"/>

                @elseif ($statusHistoris === 'invalid')

                    <path d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11z"/>
                    <path d="M12 8v4M12 16h.01"/>

                @else

                    <circle cx="12" cy="12" r="9"/>
                    <path d="M12 11v5M12 8h.01"/>

                @endif

            </svg>

            <div>

                <strong>
                    {{ $historis['judul'] ?? 'Informasi CHR' }}
                </strong>

                <p>
                    {{ $historis['pesan'] ?? '-' }}
                </p>

                @if ($snapshotValid)

                    <div class="chr-snapshot-meta">

                        Versi Arsip {{ $historis['versi_snapshot'] }}

                        &middot;

                        SHA-256 terverifikasi

                        &middot;

                        {{ $tanggalSnapshot($historis['diambil_at'] ?? null) }}

                    </div>

                @endif

            </div>

        </div>

        {{-- =================================================
             PAYLOAD HANYA UNTUK SNAPSHOT VALID
        ================================================= --}}

        @if ($snapshotValid)

            <div class="chr-snapshot-body">

                @if (!empty($nomorBagian))

                    <h3 class="rv-h">

                        <span class="step-no">{{ $nomorBagian }}</span>

                        {{ $judulBagian ?? 'Data Pengajuan Pemda' }}

                    </h3>

                    <p class="muted rv-hs">
                        Informasi laporan dan kondisi data pada saat
                        Surat CHR dikirim.
                    </p>

                @endif

                {{-- IDENTITAS LAPORAN --}}

                <div class="chr-snapshot-block">

                    <h4>Identitas Laporan Saat Pengiriman</h4>

                    <dl class="chr-snapshot-grid">

                        @foreach ([
                            'Nomor CHR' => 'chr.nomor',
                            'Nomor laporan' => 'laporan.nomor_laporan',
                            'Pemerintah daerah' => 'pemda.nama_pemda',
                            'Moda transportasi' => 'moda.nama_moda',
                            'Kabupaten / Kota asal' => 'wilayah_asal.nama_lengkap',
                            'Provinsi asal' => 'wilayah_asal.nama_provinsi',
                            'Wilayah regional' => 'wilayah_asal.nama_wilayah',
                            'Siklus review' => 'chr.siklus_review',
                            'Klasifikasi wilayah' => 'laporan.klasifikasi_pemda',
                            'Tanggal pengajuan' => 'laporan.tanggal_pengajuan',
                            'Status induk saat pengiriman' => 'laporan.status_induk',
                            'Status moda saat pengiriman' => 'moda.status_pengajuan',
                        ] as $label => $key)

                            <div class="chr-snapshot-field">

                                <dt>{{ $label }}</dt>

                                <dd>
                                    {{ $tampil(data_get($snapshotData, $key)) }}
                                </dd>

                            </div>

                        @endforeach

                        <div class="chr-snapshot-field">

                            <dt>Jumlah tujuan moda</dt>

                            <dd>
                                {{ count($snapshotData['tujuan'] ?? []) }}
                                tujuan
                            </dd>

                        </div>

                        <div class="chr-snapshot-field">

                            <dt>Waktu pengiriman CHR</dt>

                            <dd>
                                {{ $tanggalSnapshot(data_get(
                                    $snapshotData,
                                    'chr.dikirim_at'
                                )) }}
                            </dd>

                        </div>

                    </dl>

                </div>

                {{-- KETERANGAN DAERAH --}}

                <div class="chr-snapshot-block">

                    <h4>Keterangan Daerah Asal</h4>

                    <div class="chr-snapshot-text">{{ $tampil(data_get(
                        $snapshotData,
                        'laporan.keterangan_pemda'
                    )) }}</div>

                </div>

                {{-- POTENSI DAERAH --}}

                <div class="chr-snapshot-block">

                    <h4>Potensi Unggulan Daerah</h4>

                    <div class="chr-snapshot-text">{{ $tampil(data_get(
                        $snapshotData,
                        'laporan.potensi_pemda'
                    )) }}</div>

                </div>

                {{-- =========================================
                     TUJUAN DAN KOMODITAS HISTORIS
                ========================================= --}}

                <div class="chr-snapshot-block">

                    <h4>
                        Rute Tujuan dan Komoditas

                        ({{ count($snapshotData['tujuan'] ?? []) }}
                        tujuan)
                    </h4>

                    @forelse ($snapshotData['tujuan'] ?? [] as $tujuan)

                        @php
                            $komoditasHistoris =
                                $tujuan['komoditas'] ?? [];

                            $komoditasLegacy = false;

                            if (
                                empty($komoditasHistoris)
                                && trim((string) (
                                    $tujuan['komoditas_lama'] ?? ''
                                )) !== ''
                            ) {
                                $komoditasLegacy = true;

                                $komoditasHistoris = [[
                                    'nama_komoditas' =>
                                        $tujuan['komoditas_lama'],

                                    'jumlah' =>
                                        $tujuan['berat_lama'] ?? null,

                                    'satuan_data' => null,
                                ]];
                            }
                        @endphp

                        <div class="chr-snapshot-target">

                            <strong class="chr-snapshot-target-title">

                                {{ $loop->iteration }}.

                                {{ $tampil(
                                    data_get($tujuan, 'wilayah.nama_lengkap')
                                    ?? data_get($tujuan, 'wilayah.nama_kab_kota')
                                ) }}

                            </strong>

                            @if (!empty($komoditasHistoris))

                                <div class="chr-snapshot-table">

                                    <table class="table table-data">

                                        <thead>
                                            <tr>
                                                <th>Komoditas</th>
                                                <th class="num">Jumlah</th>
                                                <th>Satuan</th>
                                            </tr>
                                        </thead>

                                        <tbody>

                                            @foreach ($komoditasHistoris as $kom)

                                                <tr>

                                                    <td data-label="Komoditas">

                                                        {{ $tampil(
                                                            $kom['nama_komoditas']
                                                            ?? null
                                                        ) }}

                                                    </td>

                                                    <td
                                                        class="num"
                                                        data-label="Jumlah"
                                                    >

                                                        {{ $formatJumlah(
                                                            $kom['jumlah']
                                                            ?? $kom['berat']
                                                            ?? null
                                                        ) }}

                                                    </td>

                                                    <td data-label="Satuan">

                                                        {{ trim((string) (
                                                            $kom['satuan_data'] ?? ''
                                                        )) !== ''
                                                            ? $kom['satuan_data']
                                                            : 'Belum diketahui' }}

                                                    </td>

                                                </tr>

                                            @endforeach

                                        </tbody>

                                    </table>

                                </div>

                                @if ($komoditasLegacy)

                                    <p class="chr-snapshot-note">
                                        Data komoditas menggunakan struktur
                                        lama. Satuan asli tidak diketahui
                                        dan tidak diasumsikan sebagai Ton.
                                    </p>

                                @endif

                            @else

                                <p class="muted">
                                    Tidak terdapat rincian komoditas pada arsip data tujuan ini.
                                </p>

                            @endif

                        </div>

                    @empty

                        <p class="muted">
                            Tidak terdapat rute tujuan dalam arsip data pengajuan.
                        </p>

                    @endforelse

                    <p class="chr-snapshot-note">
                        Rincian tujuan dan komoditas mengikuti
                        kondisi saat CHR dikirim. Jumlah dengan
                        satuan berbeda tidak dijumlahkan.
                    </p>

                </div>

                {{-- =========================================
                     METADATA DOKUMEN CHR
                ========================================= --}}

                <div class="chr-snapshot-block">

                    <h4>
                        Dokumen CHR Saat Pengiriman
                        ({{ count($snapshotData['dokumen_chr'] ?? []) }})
                    </h4>

                    @forelse ($snapshotData['dokumen_chr'] ?? [] as $dok)

                        <div class="chr-snapshot-doc">

                            <strong>
                                {{ $tampil(
                                    $dok['nama_jenis']
                                    ?? $dok['jenis']
                                    ?? null
                                ) }}
                            </strong>

                            <small>
                                Nomor surat:
                                {{ $tampil($dok['nomor_surat'] ?? null) }}
                            </small>

                            <small>
                                Nama file:
                                {{ $tampil($dok['nama_file'] ?? null) }}
                            </small>

                            <small>
                                Waktu unggah:
                                {{ $tanggalSnapshot(
                                    $dok['updated_at'] ?? null
                                ) }}
                            </small>

                        </div>

                    @empty

                        <p class="muted">
                            Tidak terdapat metadata dokumen CHR.
                        </p>

                    @endforelse

                </div>

                {{-- =========================================
                     METADATA DOKUMEN PEMDA
                ========================================= --}}

                @if ($tampilkanDokumenPemda ?? false)

                    <div class="chr-snapshot-block">

                        <h4>
                            Dokumen Pemda Saat Pengiriman
                            ({{ count($snapshotData['dokumen_pemda'] ?? []) }})
                        </h4>

                        @forelse ($snapshotData['dokumen_pemda'] ?? [] as $dok)

                            <div class="chr-snapshot-doc">

                                <strong>
                                    {{ $tampil($dok['jenis_dokumen'] ?? null) }}
                                </strong>

                                <small>
                                    Nomor surat:
                                    {{ $tampil($dok['nomor_surat'] ?? null) }}
                                </small>

                                <small>
                                    Nama file:
                                    {{ $tampil($dok['nama_file'] ?? null) }}
                                </small>

                                <small>
                                    Versi:
                                    {{ $tampil($dok['versi_dokumen'] ?? null) }}
                                </small>

                                <small>
                                    Tanggal unggah:
                                    {{ $tanggalSnapshot(
                                        $dok['tanggal_upload'] ?? null
                                    ) }}
                                </small>

                            </div>

                        @empty

                            <p class="muted">
                                Tidak terdapat metadata dokumen Pemda.
                            </p>

                        @endforelse

                    </div>

                @endif

                {{-- =========================================
                     INFORMASI PENGIRIM
                ========================================= --}}

                <div class="chr-snapshot-block">

                    <h4>Informasi Pengirim CHR</h4>

                    <dl class="chr-snapshot-grid">

                        <div class="chr-snapshot-field">

                            <dt>Nama pengirim</dt>

                            <dd>
                                {{ $tampil(data_get(
                                    $snapshotData,
                                    'pengirim.full_name'
                                )) }}
                            </dd>

                        </div>

                        <div class="chr-snapshot-field">

                            <dt>Instansi</dt>

                            <dd>
                                {{ $tampil(data_get(
                                    $snapshotData,
                                    'pengirim.instansi'
                                )) }}
                            </dd>

                        </div>

                    </dl>

                </div>

                {{-- CATATAN PENGIRIMAN --}}

                <div class="chr-snapshot-block">

                    <h4>Catatan Pengiriman CHR</h4>

                    <div class="chr-snapshot-text">{{ $tampil(data_get(
                        $snapshotData,
                        'chr.catatan_pengiriman'
                    )) }}</div>

                </div>

                {{-- PENJELASAN HISTORIS --}}

                <p class="chr-snapshot-note">
                    Arsip ini memuat informasi laporan dan dokumen pada saat CHR dikirim. Status keputusan INTRAM mengikuti hasil peninjauan terkini.
                </p>

                <p class="chr-snapshot-note">
                    Informasi arsip dokumen tidak menjamin ketersediaan berkas PDF versi sebelumnya. Akses dokumen mengikuti kewenangan pengguna.
                </p>

            </div>

        @endif

    </section>

@endif
