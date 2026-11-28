@extends('layouts.app')

@section('title', 'Surat CHR')
@section('heading', 'Surat')
@section('subheading', 'Pengajuan & riwayat')
@section('search_action', route('surat.index'))
@section('search_placeholder', 'Cari surat atau nomor pengajuan')

@php
    $errors = $errors ?? new \Illuminate\Support\ViewErrorBag();

    $namaModaChr = $namaModaAktif
        ?? $relasiModa?->moda?->nama_moda
        ?? $rute->moda?->nama_moda
        ?? '-';

    $siklusChr = (int) (
        $siklusReview
        ?? $relasiModa?->siklus_review
        ?? 1
    );

    $statusModaChr = $relasiModa?->status_pengajuan
        ?? $rute->status_pengajuan;

    $statusLaporanInduk = $statusInduk
        ?? $rute->status_pengajuan;

    $kelasStatusModaChr =
        \App\Support\StatusPengajuan::kelas(
            $statusModaChr
        );

    $kelasStatusInduk =
        \App\Support\StatusPengajuan::kelas(
            $statusLaporanInduk
        );

    $daftarTujuanChr = collect($rute->tujuan);

    $jumlahTujuanChr = $jumlahTujuanModa
        ?? $daftarTujuanChr->count();

    $jumlahChrAktifHalaman = (int) (
        $jumlahChrAktif ?? 0
    );

    $jumlahChrHistorisHalaman = (int) (
        $jumlahChrHistoris ?? 0
    );

    $laporanMultimoda = (bool) $rute->is_multimoda;

    $dokumenSiklusAktif = collect($riwayatSurat)
        ->filter(function ($dokumen) {
            return $dokumen->pengajuan?->siklus_aktif === true;
        })
        ->values();

    $dokumenHistoris = collect($riwayatSurat)
        ->filter(function ($dokumen) {
            return $dokumen->pengajuan?->historis === true;
        })
        ->values();

    $dokumenTidakTeridentifikasi = collect($riwayatSurat)
        ->reject(function ($dokumen) {
            return $dokumen->pengajuan?->siklus_aktif === true
                || $dokumen->pengajuan?->historis === true;
        })
        ->values();

    $kelompokRiwayat = [
        [
            'judul' => 'Dokumen CHR siklus aktif',
            'deskripsi' => 'Dokumen untuk siklus review '
                . $siklusChr
                . ' pada moda '
                . $namaModaChr
                . '.',
            'jenis' => 'aktif',
            'dokumen' => $dokumenSiklusAktif,
            'kosong' => 'Belum ada dokumen CHR pada siklus aktif.',
        ],
        [
            'judul' => 'Riwayat CHR historis',
            'deskripsi' => 'Dokumen dari siklus review sebelumnya. '
                . 'Dokumen tetap tersimpan dan tidak dapat diubah.',
            'jenis' => 'historis',
            'dokumen' => $dokumenHistoris,
            'kosong' => 'Belum ada dokumen CHR historis.',
        ],
    ];

    if ($dokumenTidakTeridentifikasi->isNotEmpty()) {
        $kelompokRiwayat[] = [
            'judul' => 'Dokumen dengan siklus tidak teridentifikasi',
            'deskripsi' => 'Dokumen yang memerlukan pemeriksaan '
                . 'konsistensi data.',
            'jenis' => 'tidak-valid',
            'dokumen' => $dokumenTidakTeridentifikasi,
            'kosong' => 'Tidak ada dokumen.',
        ];
    }

    $jumlahWajibTerunggah = collect($slot)
        ->filter(function ($s) {
            return $s['wajib']
                && $s['dokumen'] !== null
                && trim(
                    (string) $s['dokumen']->nomor_surat
                ) !== '';
        })
        ->count();

    $persenWajib = $jumlahWajib > 0
        ? min(
            100,
            (int) round(
                $jumlahWajibTerunggah
                / $jumlahWajib
                * 100
            )
        )
        : 100;

    $siapAwal = $jumlahWajibTerunggah >= $jumlahWajib
        && collect($slot)->every(function ($s) {
            return !$s['dokumen']
                || trim(
                    (string) $s['dokumen']->nomor_surat
                ) !== '';
        });
@endphp

@section('sidecard')
    <div class="side-card side-info">
        <span class="side-card-top side-info-top">
            <svg
                viewBox="0 0 24 24"
                width="20"
                height="20"
                fill="none"
                stroke="currentColor"
                stroke-width="1.8"
                stroke-linecap="round"
                stroke-linejoin="round"
                aria-hidden="true"
            >
                <circle cx="12" cy="12" r="9"/>
                <path d="M12 11v5M12 8h.01"/>
            </svg>

            <span>Pengiriman surat</span>
        </span>

        <small>
            Surat CHR dikirim untuk moda
            {{ $namaModaChr }}
            pada siklus review {{ $siklusChr }}.
            Unggah {{ $jumlahWajib }} surat wajib
            dan surat tambahan apabila diperlukan
            oleh User INTRAM.
        </small>
    </div>
@endsection

@section('content')

{{-- =====================================================
     BREADCRUMB
===================================================== --}}

<nav class="rv-crumb" aria-label="Breadcrumb">
    <a href="{{ route('dashboard') }}">
        Dashboard
    </a>

    <span>/</span>

    <a href="{{ route('surat.index') }}">
        Surat
    </a>

    <span>/</span>

    <strong>{{ $rute->nomor_laporan }}</strong>
</nav>

{{-- =====================================================
     HEADER HALAMAN
===================================================== --}}

<div class="pm-head">
    <div>
        <h2 class="pm-title">
            Surat CHR untuk {{ $rute->nomor_laporan }}
        </h2>

        <p class="pm-sub">
            Pengajuan Surat Catatan Hasil Review
            untuk moda {{ $namaModaChr }}.
            Surat terhubung dengan laporan induk Pemda
            dan cakupan tujuan moda Anda.
        </p>
    </div>

    <div class="pm-head-act">
        <a
            class="btn btn-light"
            href="{{ route('surat.index') }}"
        >
            <svg
                viewBox="0 0 24 24"
                width="18"
                height="18"
                fill="none"
                stroke="currentColor"
                stroke-width="2"
                stroke-linecap="round"
                stroke-linejoin="round"
                aria-hidden="true"
            >
                <path d="M19 12H5M11 6l-6 6 6 6"/>
            </svg>

            Kembali ke Daftar Surat
        </a>
    </div>
</div>

{{-- =====================================================
     INFORMASI CAKUPAN MULTIMODA
===================================================== --}}

<section class="chr-mm-context">

    <div class="chr-mm-context-head">
        <div class="chr-mm-context-icon">
            <svg
                viewBox="0 0 24 24"
                width="24"
                height="24"
                fill="none"
                stroke="currentColor"
                stroke-width="1.8"
                stroke-linecap="round"
                stroke-linejoin="round"
                aria-hidden="true"
            >
                <circle cx="12" cy="5" r="2"/>
                <circle cx="5" cy="19" r="2"/>
                <circle cx="19" cy="19" r="2"/>
                <path d="M12 7v5M5 17v-5h14v5"/>
            </svg>
        </div>

        <div class="chr-mm-context-title">
            <h3>Cakupan pengajuan CHR</h3>

            <p>
                Satu laporan induk dapat memiliki
                beberapa moda transportasi.
                Pengajuan ini hanya berlaku untuk
                moda {{ $namaModaChr }}.
            </p>
        </div>

        <div class="chr-mm-tags">
            <span class="chr-mm-tag">
                {{ $laporanMultimoda ? 'Multimoda' : 'Single Moda' }}
            </span>

            <span class="chr-mm-tag chr-mm-tag-active">
                Siklus {{ $siklusChr }}
            </span>
        </div>
    </div>

    <div class="chr-mm-grid">

        <div class="chr-mm-stat">
            <small>Moda transportasi</small>

            <strong>{{ $namaModaChr }}</strong>

            <span>Moda pengajuan CHR</span>
        </div>

        <div class="chr-mm-stat">
            <small>Cakupan tujuan</small>

            <strong>{{ $jumlahTujuanChr }} tujuan</strong>

            <span>Tujuan yang dilayani moda ini</span>
        </div>

        <div class="chr-mm-stat">
            <small>Status verifikasi moda</small>

            <div>
                <span class="pm-status {{ $kelasStatusModaChr }}">
                    {{ $statusModaChr }}
                </span>
            </div>

            <span>Status khusus {{ $namaModaChr }}</span>
        </div>

        <div class="chr-mm-stat">
            <small>Status laporan induk</small>

            <div>
                <span class="pm-status {{ $kelasStatusInduk }}">
                    {{ $statusLaporanInduk }}
                </span>
            </div>

            <span>Status keseluruhan laporan</span>
        </div>

    </div>

    <div class="chr-mm-destinations">
        <strong>
            Daftar tujuan moda {{ $namaModaChr }}
        </strong>

        <div class="chr-mm-destination-list">
            @forelse ($daftarTujuanChr as $tujuan)
                <span class="chr-mm-destination">
                    <svg
                        viewBox="0 0 24 24"
                        width="15"
                        height="15"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.8"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        aria-hidden="true"
                    >
                        <path d="M20 10c0 5-8 10-8 10S4 15 4 10a8 8 0 1116 0z"/>
                        <circle cx="12" cy="10" r="2.5"/>
                    </svg>

                    {{ $tujuan->nama_lengkap ?? $tujuan->nama_kab_kota ?? '-' }}
                </span>
            @empty
                <span class="muted">
                    Belum ada tujuan untuk moda ini.
                </span>
            @endforelse
        </div>
    </div>

    <div class="chr-mm-context-foot">
        <span>
            Siklus review aktif:
            <strong>{{ $siklusChr }}</strong>
        </span>

        <span>
            CHR siklus aktif:
            <strong>{{ $jumlahChrAktifHalaman }}</strong>
        </span>

        <span>
            CHR historis:
            <strong>{{ $jumlahChrHistorisHalaman }}</strong>
        </span>
    </div>

</section>

{{-- =====================================================
     INFORMASI REVIEW ULANG
===================================================== --}}

@if ($siklusChr > 1)
    <div class="chr-mm-notice chr-mm-notice-review">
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
            <path d="M4 12a8 8 0 0114-5.3L20 8M20 4v4h-4M20 12a8 8 0 01-14 5.3L4 16M4 20v-4h4"/>
        </svg>

        <div>
            <strong>
                Review ulang — Siklus {{ $siklusChr }}
            </strong>

            <p>
                Pengajuan CHR saat ini menggunakan
                siklus review {{ $siklusChr }}.
                CHR dari siklus sebelumnya tetap
                tersimpan sebagai riwayat dan tidak
                digunakan sebagai persetujuan CHR
                untuk siklus aktif.
            </p>

            @if ($jumlahChrHistorisHalaman > 0)
                <a href="#chrRiwayatHistoris">
                    Lihat riwayat CHR sebelumnya
                </a>
            @endif
        </div>
    </div>
@endif

{{-- =====================================================
     DETAIL LAPORAN PEMDA
===================================================== --}}

<div class="rv-card">

    <div class="alert rv-alert" role="status">
        <strong>Data Laporan Terkini</strong>
        <p>Informasi berikut mengikuti laporan Pemda dan cakupan moda saat ini,
            bukan kondisi historis saat CHR dikirim. Lihat snapshot per CHR
            pada bagian riwayat snapshot di bawah.</p>
    </div>

    <header class="rv-top">
        <i class="rv-ico">
            <svg
                viewBox="0 0 24 24"
                width="26"
                height="26"
                fill="none"
                stroke="currentColor"
                stroke-width="1.8"
                stroke-linecap="round"
                stroke-linejoin="round"
                aria-hidden="true"
            >
                <rect x="5" y="4" width="14" height="17" rx="2"/>
                <path d="M9 4V3h6v1M9 13l2 2 4-4"/>
            </svg>
        </i>

        <div class="rv-top-main">
            <div class="rv-no">
                <h3>{{ $rute->nomor_laporan }}</h3>

                <span class="pm-status {{ $kelasStatusModaChr }}">
                    {{ $statusModaChr }}
                </span>
            </div>

            <p>
                {{ $pengaju?->instansi ?: 'Pemerintah Daerah ' . ($rute->kabKotaAsal?->nama_lengkap ?? '-') }}
            </p>

            <div class="chr-mm-inline-meta">
                <span>{{ $namaModaChr }}</span>

                <span>
                    {{ $jumlahTujuanChr }} tujuan
                </span>

                <span>
                    Siklus {{ $siklusChr }}
                </span>
            </div>
        </div>

        <div class="rv-top-r">
            <small>Diajukan pada</small>

            <strong>
                {{ $rute->tanggal_lengkap }},
                {{ $rute->jam_pengajuan }}
            </strong>
        </div>
    </header>

    <div class="rv-body">
        <div class="rv-main">

            @include('permohonan._dokumen', [
                'no' => 1,
                'mode' => 'moda',
            ])

            @include('permohonan._data_pemda', [
                'no' => 2,
            ])

            @if ($rekomendasiAktif ?? null)
                @include('permohonan._rekomendasi', [
                    'no' => 3,
                    'srtAktifSaja' => true,
                    'srtDitampilkan' => $rekomendasiAktif,
                ])
            @endif

        </div>

        <aside class="rv-side">
            @include('permohonan._ringkasan')
        </aside>
    </div>

</div>

@if ($hanyaBacaHistoris ?? false)
    <div class="alert rv-alert" role="status"
         id="chrHistorisReadOnly">

        <strong>Mode Baca Riwayat CHR</strong>

        <p>
            Laporan pada siklus review
            {{ $siklusReview }}
            belum memperoleh persetujuan moda.

            Riwayat CHR dari siklus sebelumnya
            tetap dapat dibaca.

            Pembuatan draf, perubahan dokumen,
            dan pengiriman CHR baru hanya dapat
            dilakukan setelah laporan pada siklus
            aktif disetujui.
        </p>

    </div>
@endif

{{-- =====================================================
     CHR SIKLUS AKTIF YANG SUDAH TERKUNCI
===================================================== --}}

@if ($terkunci)

    <section class="rv-card sr-lock">

        <header class="rv-top">
            <i class="rv-ico">
                <svg
                    viewBox="0 0 24 24"
                    width="26"
                    height="26"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.8"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    aria-hidden="true"
                >
                    <path d="M21 3L3 11l7 3 3 7zM10 14l11-11"/>
                </svg>
            </i>

            <div class="rv-top-main">
                <div class="rv-no">
                    <h3>Surat CHR sudah dikirim</h3>

                    <span class="sr-st {{ $terkunci->kelas_status }}">
                        {{ $terkunci->status }}
                    </span>
                </div>

                <p>
                    {{ $terkunci->nomor }}

                    &middot;

                    {{ \App\Support\Tanggal::panjang($terkunci->dikirim_at) }},

                    {{ \App\Support\Tanggal::jam($terkunci->dikirim_at) }}

                    &middot;

                    oleh {{ $terkunci->user?->full_name ?? '-' }}
                </p>

                <div class="chr-mm-inline-meta">
                    <span>{{ $namaModaChr }}</span>

                    <span>
                        Siklus aktif {{ $siklusChr }}
                    </span>

                    <span>
                        {{ $jumlahTujuanChr }} tujuan
                    </span>
                </div>
            </div>

            <div class="rv-top-r">
                <small>Ditujukan kepada</small>

                <strong class="sr-to">
                    User INTRAM
                </strong>
            </div>
        </header>

        <div class="chr-mm-locked-info">
            <svg
                viewBox="0 0 24 24"
                width="20"
                height="20"
                fill="none"
                stroke="currentColor"
                stroke-width="1.8"
                stroke-linecap="round"
                stroke-linejoin="round"
                aria-hidden="true"
            >
                <rect x="5" y="10" width="14" height="11" rx="2"/>
                <path d="M8 10V7a4 4 0 018 0v3"/>
            </svg>

            <span>
                CHR pada siklus aktif ini sudah dikirim.
                Dokumen tidak dapat diganti atau dihapus
                selama pengajuan masih terkunci.
            </span>
        </div>

        @if ($terkunci->catatan_pengiriman || $terkunci->catatan_review)
            <div class="sr-lock-body">

                @if ($terkunci->catatan_pengiriman)
                    <div>
                        <h4>Catatan pengiriman</h4>

                        <p class="rv-note">
                            {{ $terkunci->catatan_pengiriman }}
                        </p>
                    </div>
                @endif

                @if ($terkunci->catatan_review)
                    <div>
                        <h4>Catatan dari penerima</h4>

                        <p class="rv-note">
                            {{ $terkunci->catatan_review }}
                        </p>
                    </div>
                @endif

            </div>
        @endif

    </section>

@elseif ($bisaUnggah)

    {{-- =================================================
         FORMULIR UPLOAD CHR SIKLUS AKTIF
    ================================================= --}}

    <form
        class="rv-card sr-form"
        id="formSurat"
        method="POST"
        action="{{ route('surat.simpan', $rute->id_rute_subsidi) }}"
        enctype="multipart/form-data"
        data-maks-mb="{{ $maksMb }}"
    >

        @csrf

        {{-- Selalu gunakan siklus terbaru dari server. --}}
        <input
            type="hidden"
            name="siklus_review"
            value="{{ $siklusChr }}"
        >

        @if ($errors->any())
            <div
                class="alert alert-error rv-alert"
                role="alert"
            >
                <strong>
                    Pengajuan CHR belum dapat disimpan.
                </strong>

                <ul class="chr-mm-errors">
                    @foreach ($errors->all() as $pesan)
                        <li>{{ $pesan }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if ($perbaikan)
            <div
                class="alert alert-error rv-alert"
                role="alert"
            >
                <strong>
                    Surat {{ $perbaikan->nomor }}

                    {{ $perbaikan->status === \App\Support\SuratOptions::DITOLAK
                        ? 'ditolak INTRAM.'
                        : 'perlu perbaikan.' }}
                </strong>

                @if ($perbaikan->catatan_review)
                    <p>
                        {{ $perbaikan->catatan_review }}
                    </p>
                @endif

                Unggah surat yang sudah diperbaiki
                untuk moda {{ $namaModaChr }}
                pada siklus {{ $siklusChr }}.
            </div>
        @endif

        <header class="rv-top">
            <i class="rv-ico">
                <svg
                    viewBox="0 0 24 24"
                    width="26"
                    height="26"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.8"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    aria-hidden="true"
                >
                    <rect x="3" y="5" width="18" height="14" rx="2"/>
                    <path d="M3 7l9 6 9-6M17 3v4M15 5h4"/>
                </svg>
            </i>

            <div class="rv-top-main">
                <div class="rv-no">
                    <h3>Pengajuan Surat CHR</h3>

                    <span class="sr-st sr-draf">
                        Draf
                    </span>
                </div>

                <p>
                    {{ $draf
                        ? $draf->nomor
                        : 'Nomor pengajuan dibuat otomatis saat draf disimpan' }}

                    &middot;

                    untuk {{ $rute->nomor_laporan }}
                </p>

                <div class="chr-mm-inline-meta">
                    <span>{{ $namaModaChr }}</span>

                    <span>
                        Siklus aktif {{ $siklusChr }}
                    </span>

                    <span>
                        {{ $jumlahTujuanChr }} tujuan
                    </span>
                </div>
            </div>

            <div class="rv-top-r">
                <small>Ditujukan kepada</small>

                <strong class="sr-to">
                    <svg
                        viewBox="0 0 24 24"
                        width="18"
                        height="18"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.8"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        aria-hidden="true"
                    >
                        <circle cx="12" cy="8" r="4"/>
                        <path d="M4 21c0-4 3.6-7 8-7s8 3 8 7"/>
                    </svg>

                    User INTRAM
                </strong>
            </div>
        </header>

        <div class="rv-body">

            <div class="rv-main">

                <section>
                    <h3 class="rv-h">
                        Dokumen Surat CHR
                    </h3>

                    <p class="muted sr-hs">
                        Unggah {{ $jumlahWajib }} surat wajib
                        untuk moda {{ $namaModaChr }}.
                        Surat tambahan bersifat opsional.
                        Ketentuan: PDF, maks.
                        {{ $maksMb }} MB per berkas.
                    </p>

                    <div class="sr-slots">

                        @foreach ($slot as $s)

                            @php
                                $d = $s['dokumen'];
                            @endphp

                            <div
                                class="sr-slot"
                                data-slot="{{ $s['kode'] }}"
                                data-wajib="{{ $s['wajib'] ? 1 : 0 }}"
                                @if ($d)
                                    data-ada-nama="{{ $d->nama_file }}"
                                    data-ada-ukuran="{{ $d->ukuran }}"
                                @endif
                            >

                                <div class="sr-slot-head">
                                    <strong>
                                        {{ $s['nama'] }}
                                    </strong>

                                    <span class="sr-tag {{ $s['wajib'] ? 'is-wajib' : 'is-opsional' }}">
                                        {{ $s['wajib'] ? 'WAJIB' : 'OPSIONAL' }}
                                    </span>

                                    <span
                                        class="sr-state {{ $d ? 'is-ok' : '' }}"
                                        data-state
                                    >
                                        {{ $d ? 'Terunggah' : 'Belum diunggah' }}
                                    </span>
                                </div>

                                {{-- Nomor surat --}}

                                <div class="sr-nomor">

                                    <label for="nomor-{{ $s['kode'] }}">
                                        Nomor surat

                                        @if ($s['wajib'])
                                            <span class="wajib">*</span>
                                        @endif
                                    </label>

                                    <input
                                        type="text"
                                        id="nomor-{{ $s['kode'] }}"
                                        name="nomor[{{ $s['kode'] }}]"
                                        value="{{ old('nomor.' . $s['kode'], $d?->nomor_surat ?? '') }}"
                                        maxlength="100"
                                        placeholder="Masukkan nomor surat"
                                        autocomplete="off"
                                        class="@error('nomor.' . $s['kode']) is-invalid @enderror"
                                    >

                                    @error('nomor.' . $s['kode'])
                                        <p class="error">
                                            {{ $message }}
                                        </p>
                                    @enderror

                                </div>

                                {{-- Berkas yang sudah tersimpan --}}

                                <div
                                    class="sr-file sr-file-ada"
                                    @if (!$d) hidden @endif
                                >

                                    <i class="rv-file">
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
                                            <path d="M14 3H7a2 2 0 00-2 2v14a2 2 0 002 2h10a2 2 0 002-2V8l-5-5z"/>
                                            <path d="M14 3v5h5M9 13h6M9 17h6"/>
                                        </svg>
                                    </i>

                                    <div class="sr-file-main">
                                        <strong>
                                            {{ $d?->nama_file ?? '' }}
                                        </strong>

                                        <small>
                                            {{ $d
                                                ? $d->ekstensi
                                                    . ' · '
                                                    . $d->ukuran_teks
                                                    . ' · Diunggah '
                                                    . \App\Support\Tanggal::pendek($d->updated_at)
                                                : '' }}
                                        </small>
                                    </div>

                                    <div class="sr-file-act">

                                        <button
                                            type="button"
                                            class="sr-btn"
                                            data-ganti
                                        >
                                            <svg
                                                viewBox="0 0 24 24"
                                                width="18"
                                                height="18"
                                                fill="none"
                                                stroke="currentColor"
                                                stroke-width="1.9"
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                                aria-hidden="true"
                                            >
                                                <path d="M4 12a8 8 0 0114-5.3L20 8M20 4v4h-4M20 12a8 8 0 01-14 5.3L4 16M4 20v-4h4"/>
                                            </svg>

                                            Ganti
                                        </button>

                                        @if ($d)

                                            <button
                                                type="submit"
                                                form="hapus-{{ $d->id_dokumen_surat }}"
                                                class="sr-btn sr-btn-del"
                                                title="Hapus berkas"
                                                aria-label="Hapus {{ $s['nama'] }}"
                                            >
                                                <svg
                                                    viewBox="0 0 24 24"
                                                    width="18"
                                                    height="18"
                                                    fill="none"
                                                    stroke="currentColor"
                                                    stroke-width="1.9"
                                                    stroke-linecap="round"
                                                    stroke-linejoin="round"
                                                    aria-hidden="true"
                                                >
                                                    <path d="M4 7h16M10 11v6M14 11v6M6 7l1 12a2 2 0 002 2h6a2 2 0 002-2l1-12M9 7V4h6v3"/>
                                                </svg>
                                            </button>

                                        @endif

                                    </div>
                                </div>

                                {{-- Berkas baru yang dipilih --}}

                                <div
                                    class="sr-file sr-file-baru"
                                    hidden
                                >

                                    <i class="rv-file">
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
                                            <path d="M14 3H7a2 2 0 00-2 2v14a2 2 0 002 2h10a2 2 0 002-2V8l-5-5z"/>
                                            <path d="M14 3v5h5M9 13h6M9 17h6"/>
                                        </svg>
                                    </i>

                                    <div class="sr-file-main">
                                        <strong data-nama></strong>
                                        <small data-meta></small>
                                    </div>

                                    <div class="sr-file-act">

                                        <button
                                            type="button"
                                            class="sr-btn"
                                            data-ganti
                                        >
                                            Ganti
                                        </button>

                                        <button
                                            type="button"
                                            class="sr-btn sr-btn-del"
                                            data-batal
                                            title="Batalkan pilihan"
                                            aria-label="Batalkan pilihan berkas"
                                        >
                                            <svg
                                                viewBox="0 0 24 24"
                                                width="18"
                                                height="18"
                                                fill="none"
                                                stroke="currentColor"
                                                stroke-width="2.2"
                                                stroke-linecap="round"
                                                aria-hidden="true"
                                            >
                                                <path d="M6 6l12 12M18 6L6 18"/>
                                            </svg>
                                        </button>

                                    </div>
                                </div>

                                {{-- Dropzone --}}

                                <div
                                    class="sr-drop"
                                    @if ($d) hidden @endif
                                >

                                    <i class="sr-drop-ico">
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
                                            <path d="M12 16V4M7 9l5-5 5 5M5 20h14"/>
                                        </svg>
                                    </i>

                                    <div class="sr-drop-txt">
                                        <strong>
                                            Tarik berkas ke sini
                                            atau pilih berkas
                                        </strong>

                                        <small>
                                            PDF · Maks. {{ $maksMb }} MB
                                            {{ $s['wajib'] ? '' : ' · Boleh dikosongkan' }}
                                        </small>
                                    </div>

                                    <button
                                        type="button"
                                        class="sr-btn sr-btn-pilih"
                                        data-pilih
                                    >
                                        Pilih berkas
                                    </button>

                                </div>

                                <input
                                    type="file"
                                    name="berkas[{{ $s['kode'] }}]"
                                    accept="application/pdf,.pdf"
                                    hidden
                                >

                                @error('berkas.' . $s['kode'])
                                    <p class="error">
                                        {{ $message }}
                                    </p>
                                @enderror

                            </div>

                        @endforeach

                    </div>

                </section>

                {{-- Catatan pengiriman --}}

                <section class="sr-catatan">

                    <label
                        for="srCatatan"
                        class="rv-h sr-lbl"
                    >
                        Catatan pengiriman
                        <small>(opsional)</small>
                    </label>

                    <div class="sr-ta">

                        <textarea
                            id="srCatatan"
                            name="catatan"
                            rows="3"
                            maxlength="1000"
                            placeholder="Tulis pesan untuk User INTRAM..."
                        >{{ old('catatan', $draf?->catatan_pengiriman ?? '') }}</textarea>

                        <span
                            class="sr-counter"
                            id="srCounter"
                        >
                            {{ mb_strlen(old('catatan', $draf?->catatan_pengiriman ?? '')) }}
                            / 1.000 karakter
                        </span>

                    </div>

                    @error('catatan')
                        <p class="error">
                            {{ $message }}
                        </p>
                    @enderror

                </section>

            </div>

            {{-- =================================================
                 RINGKASAN PENGAJUAN CHR
            ================================================= --}}

            <aside class="rv-side">

                <section class="rv-panel">

                    <h3>
                        <svg
                            viewBox="0 0 24 24"
                            width="20"
                            height="20"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.8"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            aria-hidden="true"
                        >
                            <rect x="5" y="4" width="14" height="17" rx="2"/>
                            <path d="M9 4V3h6v1M9 13l2 2 4-4"/>
                        </svg>

                        Ringkasan Surat CHR
                    </h3>

                    <dl>
                        <dt>Untuk laporan</dt>
                        <dd>{{ $rute->nomor_laporan }}</dd>

                        <dt>Moda transportasi</dt>
                        <dd>{{ $namaModaChr }}</dd>

                        <dt>Cakupan tujuan</dt>
                        <dd>{{ $jumlahTujuanChr }} tujuan</dd>

                        <dt>Siklus review</dt>
                        <dd>
                            Siklus {{ $siklusChr }}
                            <span class="chr-mm-tag chr-mm-tag-active">
                                Aktif
                            </span>
                        </dd>

                        <dt>Penerima</dt>
                        <dd>User INTRAM</dd>

                        <dt>Dokumen terlampir</dt>
                        <dd id="srCount">
                            {{ $terlampir }} surat

                            &middot;

                            Total
                            {{ $totalUkuran > 0
                                ? \App\Support\SuratOptions::formatUkuran($totalUkuran)
                                : '0 KB' }}
                        </dd>
                    </dl>

                    <ul class="sr-sum" id="srList">

                        @foreach ($slot as $s)

                            <li
                                data-slot="{{ $s['kode'] }}"
                                class="{{ $s['dokumen'] ? 'ok' : '' }}"
                            >
                                <i></i>

                                <div>
                                    <strong>
                                        {{ $s['nama'] }}
                                    </strong>

                                    <small data-ket>
                                        {{ $s['dokumen']
                                            ? ''
                                            : 'Belum diunggah · '
                                                . ($s['wajib'] ? 'Wajib' : 'Opsional') }}
                                    </small>
                                </div>
                            </li>

                        @endforeach

                    </ul>

                    <div class="sr-progress">

                        <strong id="srBarLabel">
                            {{ $jumlahWajibTerunggah }}
                            dari {{ $jumlahWajib }}
                            surat wajib lengkap
                        </strong>

                        <div class="sr-bar">
                            <i
                                id="srBar"
                                style="width: {{ $persenWajib }}%"
                            ></i>
                        </div>

                    </div>

                    <div class="sr-siap" id="srSiap">

                        <span
                            class="sr-chip-siap"
                            id="srSiapChip"
                        >
                            {{ $siapAwal
                                ? 'Siap dikirim'
                                : 'Belum lengkap' }}
                        </span>

                        <p id="srSiapTeks">
                            {{ $siapAwal
                                ? 'Surat sudah siap dikirim'
                                : 'Lengkapi surat wajib dan nomor surat sebelum mengirim.' }}
                        </p>

                    </div>

                </section>

                <p class="sr-note">
                    <svg
                        viewBox="0 0 24 24"
                        width="20"
                        height="20"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.8"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        aria-hidden="true"
                    >
                        <circle cx="12" cy="12" r="9"/>
                        <path d="M12 11v5M12 8h.01"/>
                    </svg>

                    Pastikan surat dapat dibaca,
                    sesuai jenisnya, mencakup tujuan
                    moda {{ $namaModaChr }},
                    dan telah ditandatangani
                    sebelum dikirim.
                </p>

                @if ($jumlahChrHistorisHalaman > 0)
                    <div class="chr-mm-side-history">
                        <strong>
                            {{ $jumlahChrHistorisHalaman }}
                            CHR historis
                        </strong>

                        <p>
                            CHR dari siklus sebelumnya
                            tidak mengunci pengajuan
                            pada siklus aktif.
                        </p>

                        <a href="#chrRiwayatHistoris">
                            Lihat riwayat sebelumnya
                        </a>
                    </div>
                @endif

            </aside>

        </div>

        {{-- =================================================
             TOMBOL SIMPAN DAN KIRIM
        ================================================= --}}

        <footer class="rv-decision">

            <div>

                <strong id="srFooterJudul">
                    {{ $siapAwal
                        ? 'Siap mengirim surat ke User INTRAM'
                        : 'Lengkapi dokumen Surat CHR' }}
                </strong>

                <p class="sr-foot-sub">
                    Surat ini terhubung dengan
                    {{ $rute->nomor_laporan }},
                    moda {{ $namaModaChr }},
                    siklus {{ $siklusChr }}.
                    Status pengajuan dapat dipantau
                    melalui riwayat setelah dikirim.
                </p>

            </div>

            <div class="rv-dec-btns">

                <button
                    type="submit"
                    name="aksi"
                    value="draf"
                    class="btn btn-light"
                >
                    <svg
                        viewBox="0 0 24 24"
                        width="18"
                        height="18"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.9"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        aria-hidden="true"
                    >
                        <path d="M5 4h11l3 3v13H5zM8 4v5h7V4M8 20v-6h8v6"/>
                    </svg>

                    Simpan draf
                </button>

                <button
                    type="submit"
                    name="aksi"
                    value="kirim"
                    id="btnKirim"
                    class="btn btn-primary"
                >
                    <svg
                        viewBox="0 0 24 24"
                        width="18"
                        height="18"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.9"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        aria-hidden="true"
                    >
                        <path d="M21 3L3 11l7 3 3 7zM10 14l11-11"/>
                    </svg>

                    Kirim ke User INTRAM
                </button>

            </div>

        </footer>

    </form>

    {{-- =================================================
         FORM HAPUS DOKUMEN DRAF

         Form dibuat di luar formSurat agar tidak terjadi
         nested form. Hanya draf siklus aktif.
    ================================================= --}}

    @if ($draf && $draf->bisa_diubah)

        @foreach ($draf->dokumen as $dok)

            <form
                id="hapus-{{ $dok->id_dokumen_surat }}"
                method="POST"
                action="{{ route('surat.hapus', $dok->id_dokumen_surat) }}"
                data-confirm="Hapus berkas {{ $dok->nama_file }} dari draf?"
            >
                @csrf
                @method('DELETE')
            </form>

        @endforeach

    @endif

@elseif (!($hanyaBacaHistoris ?? false))

    <div class="alert alert-error" role="alert">
        Akun Anda tidak memiliki hak akses untuk
        mengunggah surat. Hubungi Super Admin.
    </div>

@endif

{{-- Snapshot dipisahkan dari data operasional laporan. --}}
@if (collect($snapshotChr ?? [])->isNotEmpty())
    <section class="pm-box sr-hist" id="chrSnapshotRiwayat">
        <div class="sr-hist-head">
            <h3>Riwayat Snapshot per CHR</h3>
            <p class="muted">Pilih nomor CHR untuk membaca kondisi saat pengiriman.
                Status review pada judul mengikuti kondisi aktual.</p>
        </div>
        @foreach ($snapshotChr as $itemSnapshot)
            <details style="margin:12px 0" data-id-chr="{{ $itemSnapshot['id'] }}">
                <summary style="cursor:pointer;padding:10px">
                    <strong>{{ $itemSnapshot['nomor'] }}</strong>
                    &middot; Siklus {{ $itemSnapshot['siklus'] }}
                    &middot; {{ $itemSnapshot['status'] }}
                    &middot; {{ $itemSnapshot['historis']['judul'] }}
                </summary>
                @include('surat._snapshot', [
                    'historis' => $itemSnapshot['historis'],
                    'tampilkanDokumenPemda' => false,
                ])
            </details>
        @endforeach
    </section>
@endif

{{-- =====================================================
     RIWAYAT SURAT CHR

     Dipisahkan menjadi:
     1. Dokumen siklus aktif.
     2. Dokumen historis.
     3. Dokumen tidak teridentifikasi jika ada.
===================================================== --}}

@foreach ($kelompokRiwayat as $kelompok)

    <section
        class="pm-box sr-hist chr-mm-history"
        id="{{ $kelompok['jenis'] === 'historis'
            ? 'chrRiwayatHistoris'
            : ($kelompok['jenis'] === 'aktif'
                ? 'chrRiwayatAktif'
                : 'chrRiwayatTidakValid') }}"
    >

        <div class="sr-hist-head">

            <div class="chr-mm-history-heading">

                <h3>
                    {{ $kelompok['judul'] }}

                    <span class="pm-count">
                        {{ $kelompok['dokumen']->count() }}
                        berkas
                    </span>
                </h3>

                @if ($kelompok['jenis'] === 'aktif')

                    <span class="chr-mm-tag chr-mm-tag-active">
                        Siklus {{ $siklusChr }}
                    </span>

                @elseif ($kelompok['jenis'] === 'historis')

                    <span class="chr-mm-tag chr-mm-tag-history">
                        Hanya baca
                    </span>

                @endif

            </div>

            <p class="muted">
                {{ $kelompok['deskripsi'] }}
                Daftar berkas ini mengikuti metadata dokumen yang tersedia saat ini,
                bukan metadata snapshot.
            </p>

        </div>

        <div class="pm-table-wrap">

            <table class="table pm-table sr-table chr-mm-history-table">

                <thead>
                    <tr>
                        <th>Nama / Jenis surat</th>
                        <th>Siklus review</th>
                        <th>Tanggal unggah / kirim</th>
                        <th>Penerima</th>
                        <th>Status pengajuan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($kelompok['dokumen'] as $r)

                        @php
                            $p = $r->pengajuan;

                            $siklusDokumen = (int) (
                                $p?->siklus_review ?? 1
                            );

                            $dokumenAktif =
                                $p?->siklus_aktif === true;

                            $dokumenLama =
                                $p?->historis === true;
                        @endphp

                        <tr>

                            <td data-label="Nama / Jenis surat">

                                <div class="sr-name">

                                    <i class="rv-file">
                                        <svg
                                            viewBox="0 0 24 24"
                                            width="20"
                                            height="20"
                                            fill="none"
                                            stroke="currentColor"
                                            stroke-width="1.8"
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            aria-hidden="true"
                                        >
                                            <path d="M14 3H7a2 2 0 00-2 2v14a2 2 0 002 2h10a2 2 0 002-2V8l-5-5z"/>
                                            <path d="M14 3v5h5M9 13h6M9 17h6"/>
                                        </svg>
                                    </i>

                                    <div>

                                        <strong>
                                            {{ $r->nama_jenis }}
                                        </strong>

                                        <span>
                                            {{ $r->nama_file }}
                                        </span>

                                        @if ($r->nomor_surat)
                                            <small>
                                                No. {{ $r->nomor_surat }}
                                            </small>
                                        @endif

                                        <small>
                                            {{ $p?->nomor ?? '-' }}

                                            &middot;

                                            {{ $r->ekstensi }}

                                            &middot;

                                            {{ $r->ukuran_teks }}
                                        </small>

                                    </div>

                                </div>

                            </td>

                            <td data-label="Siklus review">

                                <span>
                                    {{ $namaModaChr }}
                                </span>

                                <small>
                                    Siklus {{ $siklusDokumen }}
                                </small>

                                @if ($dokumenAktif)

                                    <span class="chr-mm-tag chr-mm-tag-active">
                                        Siklus Aktif
                                    </span>

                                @elseif ($dokumenLama)

                                    <span class="chr-mm-tag chr-mm-tag-history">
                                        CHR Historis
                                    </span>

                                @else

                                    <span class="chr-mm-tag chr-mm-tag-warning">
                                        Tidak teridentifikasi
                                    </span>

                                @endif

                            </td>

                            <td data-label="Tanggal unggah / kirim">

                                <span>
                                    {{ \App\Support\Tanggal::panjang(
                                        $p?->dikirim_at ?? $r->updated_at
                                    ) }}
                                </span>

                                <small>
                                    {{ $p?->sudah_dikirim
                                        ? 'Dikirim'
                                        : 'Diunggah' }}

                                    &middot;

                                    {{ \App\Support\Tanggal::jam(
                                        $p?->dikirim_at ?? $r->updated_at
                                    ) }}
                                </small>

                            </td>

                            <td data-label="Penerima">

                                <span>User INTRAM</span>

                                <small>
                                    {{ $p?->sudah_dikirim
                                        ? 'Penerima pengajuan'
                                        : 'Belum dikirim' }}
                                </small>

                            </td>

                            <td data-label="Status pengajuan">

                                @if ($p)

                                    <span class="sr-st {{ $p->kelas_status }}">
                                        {{ $p->status }}
                                    </span>

                                    @if ($p->catatan_review)

                                        <small class="sr-st-note">
                                            {{ $p->catatan_review }}
                                        </small>

                                    @endif

                                @else

                                    <span class="muted">
                                        Tidak tersedia
                                    </span>

                                @endif

                                @if ($dokumenLama)

                                    <small class="chr-mm-history-note">
                                        Status dari siklus sebelumnya
                                    </small>

                                @endif

                            </td>

                            <td class="td-aksi" data-label="Aksi">

                                <div class="acts">

                                    <a
                                        class="sr-lihat"
                                        target="_blank"
                                        rel="noopener"
                                        href="{{ route('surat.dokumen', $r->id_dokumen_surat) }}"
                                    >
                                        <svg
                                            viewBox="0 0 24 24"
                                            width="18"
                                            height="18"
                                            fill="none"
                                            stroke="currentColor"
                                            stroke-width="1.8"
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            aria-hidden="true"
                                        >
                                            <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12z"/>
                                            <circle cx="12" cy="12" r="3"/>
                                        </svg>

                                        Lihat
                                    </a>

                                    <a
                                        class="icon-act"
                                        href="{{ route('surat.dokumen', [
                                            $r->id_dokumen_surat,
                                            'unduh' => 1,
                                        ]) }}"
                                        title="Unduh"
                                        aria-label="Unduh {{ $r->nama_file }}"
                                    >
                                        <svg
                                            viewBox="0 0 24 24"
                                            width="18"
                                            height="18"
                                            fill="none"
                                            stroke="currentColor"
                                            stroke-width="1.8"
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            aria-hidden="true"
                                        >
                                            <path d="M12 4v11M8 11l4 4 4-4M5 20h14"/>
                                        </svg>
                                    </a>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="empty">
                                {{ $kelompok['kosong'] }}
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </section>

@endforeach

{{-- =====================================================
     STYLE TAMBAHAN MULTIMODA CHR

     Tidak mengubah stylesheet global.
===================================================== --}}

<style>

    .chr-mm-context {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-bottom: 22px;
    }

    .chr-mm-context-head {
        display: flex;
        align-items: flex-start;
        gap: 14px;
        margin-bottom: 20px;
    }

    .chr-mm-context-icon {
        width: 46px;
        height: 46px;
        flex: 0 0 46px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        background: #eff6ff;
        color: #2563eb;
    }

    .chr-mm-context-title {
        flex: 1;
        min-width: 0;
    }

    .chr-mm-context-title h3 {
        margin: 0 0 6px;
        color: #172b4d;
        font-size: 16px;
        font-weight: 700;
    }

    .chr-mm-context-title p {
        margin: 0;
        color: #64748b;
        font-size: 13px;
        line-height: 1.7;
    }

    .chr-mm-tags {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 6px;
    }

    .chr-mm-tag {
        display: inline-flex;
        align-items: center;
        width: fit-content;
        padding: 5px 9px;
        border-radius: 6px;
        font-size: 11px;
        font-weight: 600;
        line-height: 1.4;
        background: #f1f5f9;
        color: #475569;
        white-space: nowrap;
    }

    .chr-mm-tag-active {
        background: #eff6ff;
        color: #1d4ed8;
    }

    .chr-mm-tag-history {
        background: #f1f5f9;
        color: #64748b;
    }

    .chr-mm-tag-warning {
        background: #fff7ed;
        color: #9a3412;
    }

    .chr-mm-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 12px;
    }

    .chr-mm-stat {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        gap: 8px;
        min-width: 0;
        padding: 15px;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        background: #f8fafc;
    }

    .chr-mm-stat > small {
        font-size: 12px;
        color: #64748b;
        font-weight: 500;
    }

    .chr-mm-stat > strong {
        color: #172b4d;
        font-size: 19px;
        font-weight: 700;
        overflow-wrap: anywhere;
    }

    .chr-mm-stat > span {
        font-size: 11px;
        color: #64748b;
        line-height: 1.5;
    }

    .chr-mm-stat .pm-status {
        max-width: 100%;
        white-space: normal;
    }

    .chr-mm-destinations {
        margin-top: 18px;
        padding-top: 16px;
        border-top: 1px solid #e2e8f0;
    }

    .chr-mm-destinations > strong {
        display: block;
        color: #334155;
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 10px;
    }

    .chr-mm-destination-list {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
    }

    .chr-mm-destination {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 7px 10px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 7px;
        color: #334155;
        font-size: 12px;
        line-height: 1.5;
    }

    .chr-mm-destination svg {
        color: #64748b;
        flex-shrink: 0;
    }

    .chr-mm-context-foot {
        display: flex;
        flex-wrap: wrap;
        gap: 10px 24px;
        padding-top: 15px;
        margin-top: 17px;
        border-top: 1px solid #e2e8f0;
        font-size: 12px;
        color: #64748b;
    }

    .chr-mm-context-foot strong {
        color: #334155;
    }

    .chr-mm-notice {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        padding: 16px 18px;
        border-radius: 10px;
        margin-bottom: 20px;
    }

    .chr-mm-notice > svg {
        flex-shrink: 0;
        margin-top: 2px;
    }

    .chr-mm-notice-review {
        background: #fffbeb;
        border: 1px solid #fde68a;
        color: #92400e;
    }

    .chr-mm-notice strong {
        display: block;
        font-size: 14px;
        margin-bottom: 5px;
    }

    .chr-mm-notice p {
        margin: 0;
        font-size: 13px;
        line-height: 1.7;
    }

    .chr-mm-notice a {
        display: inline-block;
        color: inherit;
        font-weight: 600;
        font-size: 12px;
        margin-top: 8px;
        text-decoration: underline;
    }

    .chr-mm-inline-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
        margin-top: 8px;
    }

    .chr-mm-inline-meta > span {
        display: inline-flex;
        align-items: center;
        padding: 4px 8px;
        border-radius: 5px;
        background: #f1f5f9;
        color: #475569;
        font-size: 11px;
        font-weight: 500;
    }

    .chr-mm-locked-info {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        margin: 16px 22px;
        padding: 12px 14px;
        border-radius: 8px;
        border: 1px solid #e2e8f0;
        background: #f8fafc;
        color: #475569;
        font-size: 13px;
        line-height: 1.6;
    }

    .chr-mm-locked-info svg {
        flex-shrink: 0;
    }

    .chr-mm-errors {
        margin: 8px 0 0;
        padding-left: 20px;
    }

    .chr-mm-errors li {
        margin: 4px 0;
        line-height: 1.6;
    }

    .chr-mm-side-history {
        padding: 14px;
        border: 1px solid #e2e8f0;
        background: #f8fafc;
        border-radius: 9px;
        margin-top: 14px;
    }

    .chr-mm-side-history strong {
        display: block;
        color: #334155;
        font-size: 13px;
    }

    .chr-mm-side-history p {
        margin: 7px 0;
        color: #64748b;
        font-size: 12px;
        line-height: 1.7;
    }

    .chr-mm-side-history a {
        color: #2563eb;
        font-size: 12px;
        font-weight: 600;
    }

    .chr-mm-history {
        scroll-margin-top: 24px;
        margin-top: 22px;
    }

    .chr-mm-history-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 10px;
    }

    .chr-mm-history-heading h3 {
        margin: 0;
    }

    .chr-mm-history-table td {
        vertical-align: middle;
    }

    .chr-mm-history-table td[data-label="Siklus review"] {
        min-width: 115px;
    }

    .chr-mm-history-table td[data-label="Siklus review"] > small {
        display: block;
        margin: 4px 0 6px;
    }

    .chr-mm-history-table .sr-name {
        min-width: 0;
    }

    .chr-mm-history-table .sr-name > div {
        min-width: 0;
    }

    .chr-mm-history-table .sr-name span {
        overflow-wrap: anywhere;
    }

    .chr-mm-history-note {
        display: block;
        margin-top: 6px;
        font-size: 11px;
        color: #64748b;
        line-height: 1.5;
    }

    @media (max-width: 1100px) {

        .chr-mm-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

    }

    @media (max-width: 768px) {

        .chr-mm-context {
            padding: 16px;
            border-radius: 12px;
        }

        .chr-mm-context-head {
            flex-wrap: wrap;
            gap: 10px;
        }

        .chr-mm-context-title {
            flex-basis: calc(100% - 60px);
        }

        .chr-mm-tags {
            width: 100%;
        }

        .chr-mm-grid {
            gap: 8px;
        }

        .chr-mm-stat {
            padding: 12px;
        }

        .chr-mm-stat > strong {
            font-size: 16px;
        }

        .chr-mm-context-foot {
            flex-direction: column;
            gap: 8px;
        }

        .chr-mm-locked-info {
            margin: 12px;
        }

        .chr-mm-history-heading {
            align-items: flex-start;
        }

    }

    @media (max-width: 420px) {

        .chr-mm-grid {
            grid-template-columns: 1fr;
        }

        .chr-mm-destination {
            width: 100%;
        }

    }

</style>

@endsection
