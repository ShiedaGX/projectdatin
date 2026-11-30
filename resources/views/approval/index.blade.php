@extends('layouts.app')

@section('title', 'Approval Surat CHR')
@section('heading', 'Approval')
@section('subheading', 'Surat CHR Moda')
@section('search_action', route('approval.index'))
@section('search_placeholder', 'Cari nomor SR, LP atau pengirim')

@section('content')

@php
    $opsiSurat = \App\Support\SuratOptions::class;
@endphp

<nav class="rv-crumb" aria-label="Breadcrumb">
    <a href="{{ route('dashboard') }}">Dashboard</a>
    <span>/</span>
    <a href="{{ route('approval.index') }}">Approval</a>
    <span>/</span>
    <strong>Surat CHR Moda</strong>
</nav>

<div class="pm-head">
    <div>
        <h2 class="pm-title">Approval Surat CHR Moda</h2>

        <p class="pm-sub">
            Periksa Surat Catatan Hasil Review dari setiap moda
            dan tetapkan keputusan sebagai User INTRAM.
            Persetujuan dilakukan berdasarkan moda dan siklus review
            pada laporan Pemda yang sama.
        </p>
    </div>
</div>

{{-- =========================================================
     RINGKASAN PENGAJUAN CHR
========================================================= --}}

<section class="pm-kpis" aria-label="Ringkasan pengajuan">

    <article class="pm-kpi">

        <div>
            <span>Pengajuan masuk</span>

            <i class="pm-ico ico-mint">
                <svg viewBox="0 0 24 24" width="20" height="20"
                     fill="none" stroke="currentColor"
                     stroke-width="1.8"
                     stroke-linecap="round"
                     stroke-linejoin="round">
                    <path d="M4 13l2-8h12l2 8M4 13v6h16v-6M4 13h5l1 2h4l1-2h5"/>
                </svg>
            </i>
        </div>

        <strong>{{ $kpi['masuk'] }}</strong>

        <small>Pengajuan CHR aktif terbaru</small>

    </article>

    <article class="pm-kpi">

        <div>
            <span>Perlu ditinjau</span>

            <i class="pm-ico ico-mint">
                <svg viewBox="0 0 24 24" width="20" height="20"
                     fill="none" stroke="currentColor"
                     stroke-width="1.8"
                     stroke-linecap="round"
                     stroke-linejoin="round">
                    <rect x="5" y="4" width="14" height="17" rx="2"/>
                    <path d="M9 4V3h6v1M9 13l2 2 4-4"/>
                </svg>
            </i>
        </div>

        <strong>
            {{ $kpi['terkirim'] + $kpi['review'] }}
        </strong>

        <small>
            {{ $kpi['terkirim'] }} Terkirim
            &middot;
            {{ $kpi['review'] }} Dalam Review
        </small>

    </article>

    <article class="pm-kpi">

        <div>
            <span>Disetujui</span>

            <i class="pm-ico ico-green">
                <svg viewBox="0 0 24 24" width="20" height="20"
                     fill="none" stroke="currentColor"
                     stroke-width="1.9"
                     stroke-linecap="round"
                     stroke-linejoin="round">
                    <circle cx="12" cy="12" r="9"/>
                    <path d="M8 12l3 3 5-6"/>
                </svg>
            </i>
        </div>

        <strong>{{ $kpi['disetujui'] }}</strong>

        <small>CHR aktif telah disetujui</small>

    </article>

    <article class="pm-kpi">

        <div>
            <span>Perlu Perbaikan</span>

            <i class="pm-ico ico-mint">
                <svg viewBox="0 0 24 24" width="20" height="20"
                     fill="none" stroke="currentColor"
                     stroke-width="1.9"
                     stroke-linecap="round"
                     stroke-linejoin="round">
                    <path d="M4 12a8 8 0 108-8H7"/>
                    <path d="M7 1v6H1" transform="translate(3 -1)"/>
                </svg>
            </i>
        </div>

        <strong>{{ $kpi['perbaikan'] }}</strong>

        <small>
            Menunggu perbaikan pengirim

            @if ($kpi['ditolak'])
                &middot; {{ $kpi['ditolak'] }} Ditolak
            @endif
        </small>

    </article>

</section>

{{-- =========================================================
     DAFTAR PENGAJUAN
========================================================= --}}

<section class="pm-box ap-list">

    <div class="ap-list-head">

        <div>

            <h3>Daftar Pengajuan Surat CHR</h3>

            <p class="muted">
                Setiap CHR mewakili satu moda pada laporan Pemda.
                CHR dari siklus sebelumnya tetap tersedia sebagai riwayat.
            </p>

        </div>

        <span class="muted">
            {{ $data->total() }} pengajuan
        </span>

    </div>

    {{-- Filter --}}

    <form class="ap-filter"
          method="GET"
          action="{{ route('approval.index') }}">

        <div class="field ap-f-q">

            <label class="sr-only" for="ap-q">Cari</label>

            <div class="input-ico">

                <svg viewBox="0 0 24 24" width="18" height="18"
                     fill="none" stroke="currentColor"
                     stroke-width="2"
                     stroke-linecap="round"
                     aria-hidden="true">
                    <circle cx="11" cy="11" r="7"/>
                    <path d="M20 20l-3.5-3.5"/>
                </svg>

                <input type="text"
                       id="ap-q"
                       name="q"
                       value="{{ $filter['q'] }}"
                       placeholder="Cari nomor SR, LP atau pengirim"
                       autocomplete="off">

            </div>

        </div>

        <div class="field">

            <label for="ap-moda">Moda</label>

            <select id="ap-moda"
                    name="moda"
                    data-autosubmit>

                <option value="">Semua moda</option>

                @foreach ($modaOpsi as $m)

                    <option value="{{ $m->id_moda }}"
                        @selected($filter['moda'] === (int) $m->id_moda)>

                        {{ $m->nama_moda }}

                    </option>

                @endforeach

            </select>

        </div>

        <div class="field">

            <label for="ap-status">Status</label>

            <select id="ap-status"
                    name="status"
                    data-autosubmit>

                <option value="">Semua status</option>

                @foreach ($statusOpsi as $kunci => $label)

                    <option value="{{ $kunci }}"
                        @selected($filter['status'] === $kunci)>

                        {{ $label }}

                    </option>

                @endforeach

            </select>

        </div>

        <div class="field">

            <label for="ap-periode">Periode</label>

            <select id="ap-periode"
                    name="periode"
                    data-autosubmit>

                <option value="">Semua periode</option>

                @foreach ($periodeOpsi as $ym => $label)

                    <option value="{{ $ym }}"
                        @selected($filter['periode'] === $ym)>

                        {{ $label }}

                    </option>

                @endforeach

            </select>

        </div>

        <div class="field">

            <label for="ap-siklus">Siklus Pengajuan</label>

            <select id="ap-siklus"
                    name="siklus"
                    data-autosubmit>

                <option value="aktif"
                    @selected(($filter['siklus'] ?? 'aktif') === 'aktif')>
                    CHR Aktif
                </option>

                <option value="riwayat"
                    @selected(($filter['siklus'] ?? 'aktif') === 'riwayat')>
                    Riwayat CHR
                </option>

            </select>

        </div>

        <noscript>

            <button type="submit"
                    class="btn btn-outline">
                Terapkan
            </button>

        </noscript>

    </form>

    <p class="ap-note muted">

        Moda tersedia:
        {{ $modaOpsi->pluck('nama_moda')->implode(', ') }}

        &middot;

        Urutan: terbaru lebih dulu

        @foreach ($chips as $c)

            <span class="pm-chip">

                {{ $c['label'] }}

                <a href="{{ $c['url'] }}"
                   aria-label="Hapus filter {{ $c['label'] }}">
                    &times;
                </a>

            </span>

        @endforeach

    </p>

    {{-- Tabel CHR --}}

    <div class="pm-table-wrap">

        <table class="table pm-table ap-table">

            <thead>

                <tr>
                    <th>Nomor pengajuan</th>
                    <th>Pengirim</th>
                    <th>Moda</th>
                    <th>Tanggal kirim</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>

            </thead>

            <tbody>

                @forelse ($data as $p)

                    @php
                        $pilih = $dipilih
                            && (int) $dipilih->id_pengajuan_surat
                                === (int) $p->id_pengajuan_surat;

                        $relasiBaris = $p->ruteModa;

                        $aktifBaris = $relasiBaris
                            && \App\Support\ApprovalMultimoda::siklusAktif(
                                $p,
                                $relasiBaris
                            );

                        $terbaruBaris = $aktifBaris
                            && \App\Support\ApprovalMultimoda::chrTerbaru(
                                $p,
                                $relasiBaris
                            );

                        $mulaiBaris = $terbaruBaris
                            && \App\Support\ApprovalMultimoda::bisaMulai(
                                $p,
                                $relasiBaris
                            );

                        $putuskanBaris = $terbaruBaris
                            && \App\Support\ApprovalMultimoda::bisaPutuskan(
                                $p,
                                $relasiBaris
                            );

                        $detailUrl = request()->fullUrlWithQuery([
                            'pilih' => $p->id_pengajuan_surat,
                        ]) . '#detail';
                    @endphp

                    <tr class="{{ $pilih ? 'is-pilih' : '' }}">

                        <td data-label="Nomor pengajuan">

                            <strong>{{ $p->nomor }}</strong>

                            @if ($p->rute)

                                <small>
                                    {{ $p->rute->nomor_laporan }}
                                </small>

                            @else

                                <small>Tanpa rujukan laporan</small>

                            @endif

                            @if ($pilih)

                                <small class="t-teal">
                                    Pengajuan terpilih
                                </small>

                            @endif

                        </td>

                        <td data-label="Pengirim">

                            {{ $p->user->full_name ?? '-' }}

                            @if ($p->rute?->kabKotaAsal)

                                <small>
                                    {{ $p->rute->kabKotaAsal->nama_lengkap }}
                                </small>

                            @endif

                        </td>

                        <td data-label="Moda">

                            <strong>
                                {{ $p->moda->nama_moda ?? '-' }}
                            </strong>

                            <small>
                                Siklus {{ (int) $p->siklus_review }}
                            </small>

                            @if ($terbaruBaris)

                                <small class="t-teal">
                                    CHR Aktif terbaru
                                </small>

                            @elseif ($relasiBaris && !$aktifBaris)

                                <small>Riwayat siklus</small>

                            @elseif ($aktifBaris)

                                <small>Riwayat pengajuan</small>

                            @else

                                <small>Relasi belum terverifikasi</small>

                            @endif

                        </td>

                        <td data-label="Tanggal kirim">

                            {{ \App\Support\Tanggal::pendek($p->dikirim_at) }}

                        </td>

                        <td data-label="Status">

                            <span class="sr-st {{ $p->kelas_status }}">
                                {{ $p->status }}
                            </span>

                            @if ($relasiBaris)

                                <small>
                                    Moda:
                                    {{ $relasiBaris->status_pengajuan }}
                                </small>

                            @endif

                        </td>

                        <td class="td-aksi">

                            @if ($mulaiBaris)

                                <a class="btn-tinjau is-utama"
                                   href="{{ $detailUrl }}">
                                    Tinjau
                                </a>

                            @elseif ($putuskanBaris)

                                <a class="btn-tinjau {{ $pilih ? 'is-utama' : '' }}"
                                   href="{{ $detailUrl }}">
                                    Tinjau
                                </a>

                            @else

                                <a class="btn-tinjau"
                                   href="{{ $detailUrl }}">
                                    Detail
                                </a>

                            @endif

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="6" class="empty">

                            Belum ada pengajuan Surat CHR
                            yang sesuai dengan filter.

                            <a class="link-teal"
                               href="{{ route('approval.index') }}">
                                Reset filter
                            </a>

                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    {{-- Pagination --}}

    <div class="table-foot ap-foot">

        <p class="muted">

            @if ($data->total() > 0)

                Menampilkan
                {{ $data->firstItem() }}&ndash;{{ $data->lastItem() }}
                dari {{ $data->total() }} pengajuan

            @else

                Tidak ada pengajuan

            @endif

        </p>

        @if ($data->lastPage() > 1)

            <nav class="pager-num" aria-label="Halaman">

                @if ($data->onFirstPage())

                    <span class="pg pg-nav is-disabled"
                          aria-hidden="true">
                        &lsaquo;
                    </span>

                @else

                    <a class="pg pg-nav"
                       href="{{ $data->previousPageUrl() }}"
                       aria-label="Halaman sebelumnya">
                        &lsaquo;
                    </a>

                @endif

                @foreach ($halaman as $h)

                    @if ($h === '...')

                        <span class="gap">&hellip;</span>

                    @elseif ($h === $data->currentPage())

                        <span class="pg active"
                              aria-current="page">
                            {{ $h }}
                        </span>

                    @else

                        <a class="pg"
                           href="{{ $data->url($h) }}"
                           aria-label="Halaman {{ $h }}">
                            {{ $h }}
                        </a>

                    @endif

                @endforeach

                @if ($data->hasMorePages())

                    <a class="pg pg-nav"
                       href="{{ $data->nextPageUrl() }}"
                       aria-label="Halaman berikutnya">
                        &rsaquo;
                    </a>

                @else

                    <span class="pg pg-nav is-disabled"
                          aria-hidden="true">
                        &rsaquo;
                    </span>

                @endif

            </nav>

        @endif

    </div>

</section>

{{-- =========================================================
     DETAIL PENGAJUAN CHR
========================================================= --}}

@if (
    $dipilih
    && ($snapshotApproval['status'] ?? 'akses_ditolak')
        !== 'akses_ditolak'
)

    <div id="detail"></div>

    @php
        $mulai = $dipilih->peninjauan->firstWhere(
            'aksi',
            \App\Support\SuratOptions::AKSI_MULAI
        );

        $induk = $ruteInduk ?? null;

        $relasiDetailValid = (bool) ($relasiValid ?? false);

        $aktifDetail = (bool) ($siklusAktif ?? false);

        $terbaruDetail = (bool) ($chrTerbaru ?? false);

        $bolehMulai = (bool) ($bisaMulai ?? false);

        $bolehPutuskan = (bool) ($bisaPutuskan ?? false);

        $bolehRevisi = (bool) ($bisaMintaRevisi ?? false);

        $totalModa = (int) ($jumlahModaInduk ?? 0);

        $totalDisetujui = (int) ($jumlahChrDisetujui ?? 0);

        $persenChr = $totalModa > 0
            ? min(100, round($totalDisetujui / $totalModa * 100))
            : 0;

        $snapshotDetail = $snapshotApproval ?? [
            'status' => 'akses_ditolak',
        ];

        $snapshotValidDetail =
            ($snapshotDetail['status'] ?? '') === 'valid';

        $dataTerkiniDetail =
            ($snapshotDetail['status'] ?? '') === 'legacy';

        $bolehLihatDokumenAktual =
            $snapshotValidDetail || $dataTerkiniDetail;

        $statusSelesai = in_array(
            $dipilih->status,
            [
                \App\Support\SuratOptions::DISETUJUI,
                \App\Support\SuratOptions::PERLU_PERBAIKAN,
                \App\Support\SuratOptions::DITOLAK,
            ],
            true
        );
    @endphp

    <form class="rv-card"
          id="formKeputusan"
          method="POST"
          action="{{ route('approval.keputusan', $dipilih->id_pengajuan_surat) }}">

        @csrf

        @error('keputusan')

            <div class="alert alert-error rv-alert"
                 role="alert">
                {{ $message }}
            </div>

        @enderror

        @error('status')

            <div class="alert alert-error rv-alert"
                 role="alert">
                {{ $message }}
            </div>

        @enderror

        {{-- Header detail --}}

        <header class="rv-top">

            <i class="rv-ico">

                <svg viewBox="0 0 24 24" width="26" height="26"
                     fill="none" stroke="currentColor"
                     stroke-width="1.8"
                     stroke-linecap="round"
                     stroke-linejoin="round"
                     aria-hidden="true">
                    <rect x="5" y="4" width="14" height="17" rx="2"/>
                    <path d="M9 4V3h6v1M9 13l2 2 4-4"/>
                </svg>

            </i>

            <div class="rv-top-main">

                <div class="rv-no">

                    <h3>{{ $dipilih->nomor }}</h3>

                    <span class="sr-st {{ $dipilih->kelas_status }}">
                        {{ $dipilih->status }}
                    </span>

                </div>

                <p>

                    Surat Catatan Hasil Review

                    &middot;

                    Moda {{ $dipilih->moda->nama_moda ?? '-' }}

                    &middot;

                    Siklus {{ $siklusReview ?? $dipilih->siklus_review }}

                </p>

                @if ($induk)

                    <p>

                        Laporan induk:
                        <strong>{{ $induk->nomor_laporan }}</strong>

                        &middot;

                        {{ $jumlahTujuanModa ?? 0 }} tujuan moda saat ini

                    </p>

                @endif

                @if ($relasiDetailValid && $aktifDetail && $terbaruDetail)

                    <small class="t-teal">
                        CHR Aktif terbaru
                    </small>

                @elseif ($relasiDetailValid)

                    <small class="muted">
                        Riwayat CHR &mdash; hanya dapat dibaca
                    </small>

                @else

                    <small class="muted">
                        Relasi laporan atau moda belum terverifikasi
                    </small>

                @endif

            </div>

            <div class="rv-top-r">

                <small>Review oleh User INTRAM</small>

                <strong>

                    @if ($mulai)

                        {{ \App\Support\Tanggal::pendek($mulai->created_at) }}

                        &middot;

                        {{ \App\Support\Tanggal::jam($mulai->created_at) }}

                    @else

                        Belum dimulai

                    @endif

                </strong>

            </div>

        </header>

        {{-- Informasi CHR historis --}}

        @if ($relasiDetailValid && (!$aktifDetail || !$terbaruDetail))

            <div class="alert rv-alert"
                 role="status">

                <strong>Pengajuan riwayat CHR</strong>

                <p>
                    Surat ini bukan CHR aktif terbaru.
                    Keputusan dan permintaan revisi tidak dapat
                    dilakukan melalui pengajuan ini.
                </p>

                <p>
                    Informasi pemeriksaan mengikuti
                    kondisi ketersediaan snapshot historis.
                </p>

            </div>

        @elseif (!$relasiDetailValid)

            <div class="alert rv-alert"
                 role="status">

                <strong>Relasi CHR belum terverifikasi</strong>

                <p>
                    Pengajuan hanya dapat dibaca.
                    Tindakan review dibatasi sampai rujukan
                    laporan dan moda dinyatakan valid.
                </p>

            </div>

        @endif

        <div class="rv-body">

            <div class="rv-main">

                @include('surat._snapshot', [
                    'historis' => $snapshotDetail,
                    'tampilkanDokumenPemda' => false,
                    'nomorBagian' => $snapshotValidDetail ? 1 : null,
                    'judulBagian' => 'Data Pengajuan Pemda Saat CHR Dikirim',
                ])

                @if ($bolehLihatDokumenAktual)

                {{-- =================================================
                     1. DOKUMEN SURAT CHR
                ================================================= --}}

                <section>

                    <h3 class="rv-h">

                        <span class="step-no">2</span>

                        Dokumen Surat CHR (Berkas Terkini)

                    </h3>

                    <p class="muted rv-hs">
                        Berkas ditampilkan melalui mekanisme
                        akses dokumen yang berlaku saat ini.
                        Berkas terkini bukan jaminan bahwa isi PDF
                        sama dengan versi saat CHR dikirim.
                    </p>

                    <ul class="rv-docs">

                        @forelse ($dipilih->dokumen as $d)

                            <li class="rv-doc">

                                <i class="rv-file">

                                    <svg viewBox="0 0 24 24"
                                         width="22" height="22"
                                         fill="none"
                                         stroke="currentColor"
                                         stroke-width="1.8"
                                         stroke-linecap="round"
                                         stroke-linejoin="round"
                                         aria-hidden="true">
                                        <path d="M14 3H7a2 2 0 00-2 2v14a2 2 0 002 2h10a2 2 0 002-2V8l-5-5z"/>
                                        <path d="M14 3v5h5M9 13h6M9 17h6"/>
                                    </svg>

                                </i>

                                <div class="rv-doc-main">

                                    <strong>{{ $d->nama_jenis }}</strong>

                                    <span>{{ $d->nama_file }}</span>

                                    <small>

                                        @if ($d->nomor_surat)

                                            No. {{ $d->nomor_surat }}

                                            &bull;

                                        @endif

                                        {{ $d->ekstensi }}

                                        &bull;

                                        {{ $d->ukuran_teks }}

                                        &bull;

                                        Diunggah

                                        {{ \App\Support\Tanggal::pendek($d->updated_at) }},

                                        {{ \App\Support\Tanggal::jam($d->updated_at) }}

                                    </small>

                                </div>

                                <div class="rv-doc-act rv-doc-act-teks">

                                    <a class="sr-lihat"
                                       target="_blank"
                                       rel="noopener"
                                       href="{{ route('surat.dokumen', $d->id_dokumen_surat) }}">
                                        Lihat
                                    </a>

                                    <a class="sr-lihat"
                                       href="{{ route('surat.dokumen', [
                                           $d->id_dokumen_surat,
                                           'unduh' => 1
                                       ]) }}">
                                        Unduh
                                    </a>

                                </div>

                            </li>

                        @empty

                            <li class="rv-doc">

                                <span class="muted">
                                    Belum ada berkas.
                                </span>

                            </li>

                        @endforelse

                    </ul>

                    @if ($dataTerkiniDetail)

                    <h4 class="ap-sub">
                        Catatan pengiriman
                    </h4>

                    <div class="ap-catatan">

                        {{ $dipilih->catatan_pengiriman
                            ?: 'Tidak ada catatan dari pengirim.' }}

                    </div>

                    @endif

                </section>

                @endif

                {{-- =================================================
                     2-3. DATA DAN DOKUMEN PEMDA
                ================================================= --}}

                @if (
                    ($rute ?? null)
                    && $relasiDetailValid
                    && $dataTerkiniDetail
                )

                    <section>

                        <h4 class="ap-sub">
                            Cakupan review moda
                            {{ $dipilih->moda->nama_moda ?? '-' }}
                        </h4>

                        <p class="muted rv-hs">
                            Data tujuan dan komoditas berikut
                            hanya mencakup tujuan yang terhubung
                            dengan moda Surat CHR ini.
                        </p>

                        <div class="ap-catatan">

                            @forelse ($rute->tujuan as $t)

                                <div>
                                    {{ $loop->iteration }}.
                                    {{ $t->nama_lengkap ?? $t->nama_kab_kota }}
                                </div>

                            @empty

                                <span class="muted">
                                    Belum ada tujuan yang terhubung.
                                </span>

                            @endforelse

                        </div>

                    </section>

                    @php
    // IAS_INTRAM_V5
    // Ambil seluruh moda per tujuan dari laporan ini,
    // bukan dari relasi tujuan yang sudah difilter CHR.

    $iasModaPerTujuan = \Illuminate\Support\Facades\DB::table(
        'rute_subsidi_tujuan_moda as tm'
    )
        ->join(
            'rute_subsidi_tujuan as t',
            't.id_rute_subsidi_tujuan',
            '=',
            'tm.id_rute_subsidi_tujuan'
        )
        ->join(
            'rute_subsidi_moda as rm',
            'rm.id_rute_subsidi_moda',
            '=',
            'tm.id_rute_subsidi_moda'
        )
        ->join(
            'moda as m',
            'm.id_moda',
            '=',
            'rm.id_moda'
        )
        ->where(
            'tm.id_rute_subsidi',
            $rute->id_rute_subsidi
        )
        ->whereColumn(
            't.id_rute_subsidi',
            'tm.id_rute_subsidi'
        )
        ->whereColumn(
            'rm.id_rute_subsidi',
            'tm.id_rute_subsidi'
        )
        ->select(
            't.id_kab_kota_tujuan',
            'm.nama_moda'
        )
        ->distinct()
        ->get()
        ->groupBy('id_kab_kota_tujuan')
        ->map(fn ($items) => $items
            ->pluck('nama_moda')
            ->filter()
            ->unique()
            ->values()
            ->all()
        );
@endphp

@include('permohonan._data_pemda', [
    'no' => 2,
    'iasContext' => 'intram',
    'iasModaPerTujuan' => $iasModaPerTujuan,
    'iasChrModa' => $dipilih->moda->nama_moda ?? '',
])

                    @include('permohonan._dokumen', [
                        'no' => 3,
                        'mode' => 'intram',
                        'judul' => 'Dokumen Laporan Pemda',
                        'deskripsi' => 'Dokumen laporan induk yang digunakan bersama oleh seluruh moda.'
                    ])

                @elseif (
                    ($rute ?? null)
                    && $relasiDetailValid
                    && $snapshotValidDetail
                )

                    @include('permohonan._dokumen', [
                        'no' => 3,
                        'mode' => 'intram',
                        'judul' => 'Dokumen Laporan Pemda Terkini',
                        'deskripsi' => 'Berkas aktual melalui akses existing; bukan jaminan versi PDF saat CHR dikirim.'
                    ])

                @endif

                {{-- =================================================
                     4-5. CHECKLIST DAN CATATAN
                ================================================= --}}

                @if ($bolehPutuskan)

                    <section>

                        <h3 class="rv-h">

                            <span class="step-no">4</span>

                            Checklist Pemeriksaan CHR

                        </h3>

                        <p class="muted rv-hs">
                            Konfirmasikan hasil pemeriksaan
                            berdasarkan cakupan moda
                            {{ $dipilih->moda->nama_moda ?? '-' }}
                            sebelum menetapkan keputusan.
                        </p>

                        <div class="rv-checks">

                            @foreach ($checklist as $kunci => [$judul, $uraian])

                                <label class="rv-check">

                                    <input type="checkbox"
                                           name="periksa[]"
                                           value="{{ $kunci }}"
                                           @checked(
                                               !$errors->revisi->any()
                                               && in_array(
                                                   $kunci,
                                                   (array) old('periksa', []),
                                                   true
                                               )
                                           )>

                                    <span class="cb"></span>

                                    <span class="txt">

                                        <strong>{{ $judul }}</strong>

                                        <small>{{ $uraian }}</small>

                                    </span>

                                </label>

                            @endforeach

                        </div>

                        <p class="rv-count"
                           id="cekHitung"
                           aria-live="polite">

                            0 dari {{ count($checklist) }}
                            pemeriksaan telah dikonfirmasi

                        </p>

                        @error('periksa')

                            <p class="error">{{ $message }}</p>

                        @enderror

                        @error('periksa.*')

                            <p class="error">{{ $message }}</p>

                        @enderror

                    </section>

                    <section>

                        <h3 class="rv-h">

                            <span class="step-no">5</span>

                            Catatan Peninjau

                        </h3>

                        <p class="muted rv-hs">
                            Catatan wajib diisi untuk keputusan
                            Minta Perbaikan atau Tolak.
                            Keputusan hanya berlaku pada CHR
                            dan moda yang sedang ditinjau.
                        </p>

                        <textarea id="catatan"
                                  name="catatan"
                                  rows="4"
                                  maxlength="1000"
                                  class="ap-ta @error('catatan') is-invalid @enderror"
                                  placeholder="Tulis hasil peninjauan Anda...">{{ $errors->revisi->any() ? '' : old('catatan') }}</textarea>

                        @error('catatan')

                            <p class="error">{{ $message }}</p>

                        @enderror

                    </section>

                @elseif ($statusSelesai)

                    {{-- Hasil keputusan --}}

                    <section>

                        <h3 class="rv-h">

                            <span class="step-no">4</span>

                            Hasil Peninjauan

                        </h3>

                        @php
                            $akhir = $dipilih->peninjauan
                                ->whereIn('aksi', [
                                    \App\Support\SuratOptions::AKSI_SETUJU,
                                    \App\Support\SuratOptions::AKSI_PERBAIKI,
                                    \App\Support\SuratOptions::AKSI_TOLAK,
                                ])
                                ->sortByDesc('id_peninjauan_surat')
                                ->first();
                        @endphp

                        <div class="rv-result {{ $dipilih->status === \App\Support\SuratOptions::DISETUJUI ? 's-disetujui' : 's-ditolak' }}">

                            <strong>{{ $dipilih->status }}</strong>

                            @if ($akhir)

                                <p>

                                    Oleh {{ $akhir->user->full_name ?? '-' }}

                                    &bull;

                                    {{ \App\Support\Tanggal::panjang($akhir->created_at) }},

                                    {{ \App\Support\Tanggal::jam($akhir->created_at) }}

                                </p>

                            @endif

                            @if ($dipilih->catatan_review)

                                <p class="rv-note"><span>{{ trim($dipilih->catatan_review) }}</span></p>

                            @endif

                        </div>

                    </section>

                @else

                    {{-- Review belum dimulai atau tidak memenuhi syarat --}}

                    <section>

                        <h3 class="rv-h">

                            <span class="step-no">4</span>

                            Status Peninjauan

                        </h3>

                        <div class="ap-catatan">

                            @if ($bolehMulai)

                                <strong>
                                    Menunggu peninjauan INTRAM
                                </strong>

                                <p>
                                    Mulai review terlebih dahulu
                                    untuk membuka checklist dan
                                    menetapkan keputusan Surat CHR.
                                </p>

                            @elseif (!$aktifDetail || !$terbaruDetail)

                                <strong>
                                    Pengajuan hanya dapat dibaca
                                </strong>

                                <p>
                                    CHR ini bukan pengajuan aktif
                                    terbaru yang dapat ditinjau.
                                </p>

                            @else

                                <strong>
                                    Peninjauan belum dapat dilakukan
                                </strong>

                                <p>
                                    Status moda atau relasi laporan
                                    belum memenuhi persyaratan review.
                                </p>

                            @endif

                        </div>

                    </section>

                @endif

            </div>

            {{-- =====================================================
                 SIDEBAR DETAIL
            ===================================================== --}}

            <aside class="rv-side">

                {{-- Ringkasan surat --}}

                @if ($bolehLihatDokumenAktual)

                <section class="rv-panel">

                    <h3>

                        <svg viewBox="0 0 24 24"
                             width="20" height="20"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="1.8"
                             stroke-linecap="round"
                             stroke-linejoin="round"
                             aria-hidden="true">
                            <path d="M14 3H7a2 2 0 00-2 2v14a2 2 0 002 2h10a2 2 0 002-2V8l-5-5z"/>
                            <path d="M14 3v5h5M9 13h6M9 17h6"/>
                        </svg>

                        Ringkasan Pengajuan Terkini

                    </h3>

                    <dl>

                        <dt>Pengirim</dt>

                        <dd>
                            {{ $dipilih->user->full_name ?? '-' }}
                        </dd>

                        <dt>Unit pengirim</dt>

                        <dd>
                            {{ $dipilih->user?->instansi ?: '-' }}
                        </dd>

                        <dt>Penerima</dt>

                        <dd>User INTRAM</dd>

                        <dt>Nomor surat</dt>

                        <dd>
                            {{ $dipilih->dokumen
                                ->firstWhere('jenis', 'chr')
                                ->nomor_surat ?? '-' }}
                        </dd>

                        <dt>Nomor pengajuan</dt>

                        <dd>{{ $dipilih->nomor }}</dd>

                        <dt>Tanggal dikirim</dt>

                        <dd>

                            @if ($dipilih->dikirim_at)

                                {{ \App\Support\Tanggal::panjang($dipilih->dikirim_at) }}

                                &middot;

                                {{ \App\Support\Tanggal::jam($dipilih->dikirim_at) }}

                            @else

                                -

                            @endif

                        </dd>

                        <dt>Moda / Tahun</dt>

                        <dd>

                            {{ $dipilih->moda->nama_moda ?? '-' }}

                            /

                            {{ $dipilih->dikirim_at?->format('Y') ?? '-' }}

                        </dd>

                        <dt>Siklus review</dt>

                        <dd>
                            Siklus {{ $siklusReview ?? $dipilih->siklus_review }}
                        </dd>

                        <dt>Kedudukan CHR</dt>

                        <dd>

                            @if ($relasiDetailValid && $aktifDetail && $terbaruDetail)

                                <span class="t-teal">
                                    Aktif terbaru
                                </span>

                            @elseif ($relasiDetailValid)

                                Riwayat

                            @else

                                Relasi belum terverifikasi

                            @endif

                        </dd>

                        <dt>Berkas</dt>

                        <dd>
                            {{ $dipilih->dokumen->count() }} berkas
                        </dd>

                    </dl>

                </section>

                @endif

                {{-- Rujukan laporan induk --}}

                @if ($induk && $relasiDetailValid)

                    <section class="rv-panel">

                        <h3>Rujukan Laporan Pemda Terkini</h3>

                        <a class="ap-ruj"
                           href="{{ route('hasil.show', $induk->id_rute_subsidi) }}">

                            {{ $induk->nomor_laporan }}

                        </a>

                        <p class="ap-ruj-pemda">

                            {{ ($pengaju ?? null)?->instansi
                                ?: 'Pemerintah Daerah '
                                    . ($induk->kabKotaAsal?->nama_lengkap ?? '-') }}

                        </p>

                        <dl>

                            <dt>Status laporan induk</dt>

                            <dd>

                                <strong>
                                    {{ $statusInduk ?? $induk->status_pengajuan }}
                                </strong>

                            </dd>

                            <dt>Status moda CHR</dt>

                            <dd>

                                <strong>
                                    {{ $statusModa ?? '-' }}
                                </strong>

                            </dd>

                            <dt>Jumlah moda laporan</dt>

                            <dd>{{ $totalModa }} moda</dd>

                            <dt>Jumlah tujuan moda ini</dt>

                            <dd>{{ $jumlahTujuanModa ?? 0 }} tujuan</dd>

                            <dt>Revisi Pemda</dt>

                            <dd>

                                @if ($adaRevisiTerbuka ?? false)

                                    Menunggu pemenuhan revisi

                                @else

                                    Tidak ada revisi terbuka

                                @endif

                            </dd>

                        </dl>

                        <p class="muted ap-ruj-ket">
                            Status laporan induk mengikuti
                            hasil verifikasi seluruh moda,
                            bukan hanya keputusan CHR ini.
                        </p>

                        <a class="btn btn-light ap-ruj-btn"
                           href="{{ route('hasil.show', $induk->id_rute_subsidi) }}">

                            <svg viewBox="0 0 24 24"
                                 width="18" height="18"
                                 fill="none"
                                 stroke="currentColor"
                                 stroke-width="1.9"
                                 stroke-linecap="round"
                                 stroke-linejoin="round"
                                 aria-hidden="true">
                                <path d="M7 17L17 7M8 7h9v9"/>
                            </svg>

                            Lihat hasil unggahan

                        </a>

                    </section>

                    {{-- Progress seluruh moda --}}

                    <section class="rv-panel">

                        <h3>Persetujuan Seluruh Moda</h3>

                        <p>

                            <strong>
                                {{ $totalDisetujui }} dari {{ $totalModa }}
                            </strong>

                            moda disetujui INTRAM.

                        </p>

                        <progress value="{{ $totalDisetujui }}"
                                  max="{{ max(1, $totalModa) }}"
                                  style="width:100%; height:12px; accent-color:#0d9488;"
                                  aria-label="Progress persetujuan CHR">

                            {{ $persenChr }}%

                        </progress>

                        <p class="muted">
                            {{ $persenChr }}% persetujuan CHR
                        </p>

                        <dl>

                            @foreach ($induk->ruteModa as $rm)

                                @php
                                    $chrModa = $rm->chr_terbaru;

                                    $chrModaValid = $chrModa
                                        && \App\Support\ApprovalMultimoda::siklusAktif(
                                            $chrModa,
                                            $rm
                                        );

                                    $chrModaDisetujui = $chrModaValid
                                        && $chrModa->status === \App\Support\SuratOptions::DISETUJUI
                                        && in_array(
                                            $rm->status_pengajuan,
                                            [
                                                \App\Support\StatusPengajuan::V2,
                                                \App\Support\StatusPengajuan::FINAL,
                                            ],
                                            true
                                        );
                                @endphp

                                <dt>

                                    {{ $rm->moda->nama_moda ?? '-' }}

                                    &middot;

                                    Siklus {{ $rm->siklus_review }}

                                </dt>

                                <dd>

                                    <strong>
                                        {{ $rm->status_pengajuan }}
                                    </strong>

                                    <div>

                                        @if ($chrModaValid)

                                            <span class="sr-st {{ $chrModa->kelas_status }}">

                                                {{ $chrModa->status }}

                                            </span>

                                        @else

                                            <small class="muted">
                                                Belum ada CHR aktif valid
                                            </small>

                                        @endif

                                    </div>

                                    @if ($chrModaValid && $chrModa->status !== \App\Support\SuratOptions::DRAF)

                                        <a class="link-teal"
                                           href="{{ request()->fullUrlWithQuery([
                                               'pilih' => $chrModa->id_pengajuan_surat
                                           ]) }}#detail">

                                            {{ $chrModa->nomor }}

                                        </a>

                                    @endif

                                    @if ($chrModaDisetujui)

                                        <small class="t-teal">
                                            Persetujuan lengkap
                                        </small>

                                    @endif

                                </dd>

                            @endforeach

                        </dl>

                        @if ($adaRevisiTerbuka ?? false)

                            <div class="ap-catatan">

                                <strong>
                                    Menunggu revisi Pemda
                                </strong>

                                <p>
                                    Penerbitan SRT belum dapat dilakukan
                                    karena masih terdapat permintaan
                                    revisi yang belum dipenuhi.
                                </p>

                            </div>

                        @elseif ($semuaChrDisetujui ?? false)

                            <div class="ap-catatan">

                                <strong class="t-teal">
                                    Seluruh CHR telah disetujui
                                </strong>

                                <p>
                                    Persetujuan CHR seluruh moda
                                    telah lengkap.
                                    Penerbitan SRT multimoda akan
                                    diaktifkan pada tahap berikutnya.
                                </p>

                            </div>

                        @else

                            <div class="ap-catatan">

                                <strong>
                                    Persetujuan belum lengkap
                                </strong>

                                <p>
                                    Seluruh CHR aktif wajib disetujui
                                    sebelum penerbitan satu SRT
                                    untuk laporan induk.
                                </p>

                            </div>

                        @endif

                    </section>

                @else

                    <section class="rv-panel">

                        <h3>Rujukan Laporan Pemda Terkini</h3>

                        <p class="muted">
                            Rujukan laporan dan moda Surat CHR ini
                            belum tersedia atau belum terverifikasi.
                        </p>

                    </section>

                @endif

                {{-- Riwayat peninjauan surat --}}

                <section class="rv-panel">

                    <h3>

                        <svg viewBox="0 0 24 24"
                             width="20" height="20"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="1.8"
                             stroke-linecap="round"
                             stroke-linejoin="round"
                             aria-hidden="true">
                            <path d="M3 12a9 9 0 109-9 9 9 0 00-7 3.4M3 4v4h4M12 7v5l3 2"/>
                        </svg>

                        Riwayat Peninjauan

                    </h3>

                    <ol class="rv-timeline">

                        @foreach ($riwayatSurat as $e)

                            <li class="done">

                                <strong>{{ $e['judul'] }}</strong>

                                <span>{{ $e['oleh'] }}</span>

                                @if ($e['catatan'])

                                    @php
    $catatanRiwayat = preg_replace(
        '/^[ \t]+|[ \t]+$/m',
        '',
        trim((string) $e['catatan'])
    );
    $catatanRiwayat = preg_replace(
        "/\n{2,}/",
        "\n",
        $catatanRiwayat
    );
@endphp
<p class="rv-note"><span>{{ $catatanRiwayat }}</span></p>

                                @endif

                                @if ($e['waktu'])

                                    <small>

                                        {{ \App\Support\Tanggal::pendek($e['waktu']) }}

                                        &bull;

                                        {{ \App\Support\Tanggal::jam($e['waktu']) }}

                                    </small>

                                @endif

                            </li>

                        @endforeach

                    </ol>

                </section>

            </aside>

        </div>

        {{-- =========================================================
             FOOTER KEPUTUSAN
        ========================================================= --}}

        <footer class="rv-decision">

            <div class="rv-dec-info">

                <div>

                    @if ($bolehPutuskan)

                        <strong>
                            Tetapkan keputusan Surat CHR
                        </strong>

                        <p>
                            Keputusan berlaku untuk moda
                            {{ $dipilih->moda->nama_moda ?? '-' }}
                            pada siklus review ini.
                        </p>

                    @elseif ($bolehMulai)

                        <strong>
                            Peninjauan belum dimulai
                        </strong>

                        <p>
                            Mulai review untuk melakukan
                            pemeriksaan Surat CHR.
                        </p>

                    @elseif ($statusSelesai)

                        <strong>

                            Keputusan Surat CHR:
                            {{ $dipilih->status }}

                        </strong>

                        <p>
                            Keputusan telah tercatat pada riwayat
                            dan tidak dapat diubah melalui CHR ini.
                        </p>

                    @else

                        <strong>
                            Pengajuan hanya dapat dibaca
                        </strong>

                        <p>
                            Tidak ada tindakan peninjauan
                            yang tersedia untuk pengajuan ini.
                        </p>

                    @endif

                </div>

            </div>

            <div class="rv-dec-btns">

                @if ($bolehPutuskan)

                    <button type="submit"
                            name="keputusan"
                            value="tolak"
                            class="btn btn-danger-soft"
                            data-wajib-catatan>

                        <svg viewBox="0 0 24 24"
                             width="18" height="18"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="2.2"
                             stroke-linecap="round"
                             aria-hidden="true">
                            <path d="M6 6l12 12M18 6L6 18"/>
                        </svg>

                        Tolak

                    </button>

                    <button type="submit"
                            name="keputusan"
                            value="perbaikan"
                            class="btn btn-outline"
                            data-wajib-catatan>

                        <svg viewBox="0 0 24 24"
                             width="18" height="18"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="2"
                             stroke-linecap="round"
                             stroke-linejoin="round"
                             aria-hidden="true">
                            <path d="M4 12a8 8 0 108-8H6"/>
                            <path d="M9 1L6 4l3 3"/>
                        </svg>

                        Minta Perbaikan

                    </button>

                    <button type="submit"
                            name="keputusan"
                            value="setuju"
                            id="btnSetuju"
                            class="btn btn-primary"
                            disabled>

                        <svg viewBox="0 0 24 24"
                             width="18" height="18"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="2.4"
                             stroke-linecap="round"
                             stroke-linejoin="round"
                             aria-hidden="true">
                            <path d="M5 12l5 5 9-10"/>
                        </svg>

                        Setujui

                    </button>

                @elseif ($bolehMulai)

                    <button type="submit"
                            form="formMulaiReview"
                            class="btn btn-primary">

                        Mulai Review

                    </button>

                @elseif (
                    $dipilih->status === \App\Support\SuratOptions::DISETUJUI
                    && $relasiDetailValid
                    && $aktifDetail
                    && $terbaruDetail
                    && auth()->user()->bisa('rekomendasi_teknis.unggah')
                )

                    <button type="button"
                            class="btn btn-outline"
                            disabled
                            title="Penerbitan SRT multimoda belum diaktifkan">

                        @if ($bisaSrt ?? false)

                            SRT &mdash; Menunggu Aktivasi

                        @else

                            SRT &mdash; Belum Memenuhi Syarat

                        @endif

                    </button>

                @endif

            </div>

        </footer>

    </form>

    {{-- Form mulai review terpisah agar tidak terjadi nested form --}}

    @if ($bolehMulai)

        <form id="formMulaiReview"
              method="POST"
              action="{{ route('approval.mulai', $dipilih->id_pengajuan_surat) }}">

            @csrf

        </form>

    @endif

    {{-- =============================================================
         PERMINTAAN REVISI PEMDA MULTIMODA
    ============================================================= --}}

    @if ($induk && $relasiDetailValid)

        <section class="rv-card ap-revisi"
                 id="revisi-pemda">

            <div class="ap-revisi-head">

                <i class="rv-ico">

                    <svg viewBox="0 0 24 24"
                         width="24" height="24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="1.8"
                         stroke-linecap="round"
                         stroke-linejoin="round"
                         aria-hidden="true">
                        <path d="M4 12a8 8 0 108-8H6"/>
                        <path d="M9 1L6 4l3 3"/>
                    </svg>

                </i>

                <div>

                    <h3>Minta Revisi ke Pemda</h3>

                    <p class="muted">

                        Tambahkan kebutuhan moda pada tujuan
                        yang sudah tersedia dalam laporan

                        <strong>{{ $induk->nomor_laporan }}</strong>.

                        Permintaan tidak membuat laporan Pemda baru.

                    </p>

                    <p class="muted">

                        Moda yang tidak mengalami perubahan
                        tetap mempertahankan hasil verifikasinya.

                        Apabila cakupan tujuan suatu moda berubah,
                        moda tersebut dapat memasuki siklus review baru
                        setelah revisi dipenuhi oleh Pemda.

                    </p>

                </div>

            </div>

            {{-- Riwayat revisi pada laporan induk --}}

            @if (collect($permintaan ?? [])->isNotEmpty())

                <h4 class="ap-sub">
                    Riwayat Permintaan Revisi
                </h4>

                <ul class="ap-minta">

                    @foreach ($permintaan as $pr)

                        <li>

                            <strong>

                                {{ $pr->nama_tujuan }}

                                &mdash;

                                Moda {{ $pr->nama_moda }}

                            </strong>

                            <span class="sr-st {{ $pr->terbuka ? 'sr-dalam-review' : 'sr-disetujui' }}">

                                {{ $pr->terbuka
                                    ? 'Menunggu Pemda'
                                    : 'Dipenuhi' }}

                            </span>

                            <small>

                                {{ \App\Support\Tanggal::pendek($pr->created_at) }}

                                &middot;

                                {{ $pr->jenis_revisi }}

                                @if ($pr->pengajuanSurat)

                                    &middot;

                                    {{ $pr->pengajuanSurat->nomor }}

                                @endif

                                @if ($pr->ruteBaru)

                                    &middot;

                                    {{ $pr->ruteBaru->nomor_laporan }}

                                @endif

                            </small>

                            <small>
                                {{ $pr->catatan }}
                            </small>

                        </li>

                    @endforeach

                </ul>

            @else

                <p class="muted">
                    Belum ada permintaan revisi pada laporan ini.
                </p>

            @endif

            {{-- Form revisi hanya untuk CHR yang memenuhi syarat --}}

            @if ($bolehRevisi)

                @if ($errors->revisi->any())

                    <div class="alert alert-error rv-alert"
                         role="alert">

                        <strong>
                            Permintaan revisi belum dapat dikirim.
                        </strong>

                        <ul>

                            @foreach ($errors->revisi->all() as $pesanRevisi)

                                <li>{{ $pesanRevisi }}</li>

                            @endforeach

                        </ul>

                    </div>

                @endif

                <h4 class="ap-sub">
                    Pilih Tujuan dan Moda Tambahan
                </h4>

                <p class="muted">

                    Setiap formulir berlaku untuk satu tujuan.
                    Pilih satu atau beberapa moda tambahan
                    yang diperlukan pada tujuan tersebut.

                </p>

                @forelse (collect($tujuanRevisi ?? []) as $target)

                    @php
                        $idTarget = (int) $target['id'];

                        $opsiModaTarget = collect(
                            $target['moda'] ?? []
                        );

                        $modaBisaDipilih = $opsiModaTarget
                            ->where('bisaDipilih', true)
                            ->count();

                        $targetLama = $errors->revisi->any()
                            && is_scalar(old('id_rute_subsidi_tujuan'))
                            && (int) old('id_rute_subsidi_tujuan')
                                === $idTarget;

                        $modaLama = $targetLama
                            ? collect((array) old('moda', []))
                                ->filter(fn ($v) => is_scalar($v))
                                ->map(fn ($v) => (int) $v)
                                ->all()
                            : [];
                    @endphp

                    <form method="POST"
                          action="{{ route('approval.revisi', $dipilih->id_pengajuan_surat) }}"
                          class="ap-revisi-form"
                          id="form-revisi-{{ $idTarget }}"
                          style="border-top:1px solid #e5e7eb; padding-top:18px; margin-top:18px;">

                        @csrf

                        <input type="hidden"
                               name="id_rute_subsidi_tujuan"
                               value="{{ $idTarget }}">

                        <div class="field">

                            <label>Rute tujuan</label>

                            <div class="ap-catatan">

                                <strong>{{ $target['nama'] }}</strong>

                                <div class="muted">

                                    Laporan {{ $induk->nomor_laporan }}

                                </div>

                            </div>

                        </div>

                        <fieldset class="field">

                            <legend>Moda tambahan yang diminta</legend>

                            <div class="chips">

                                @foreach ($opsiModaTarget as $m)

                                    @php
                                        $dapatDipilih = (bool) (
                                            $m['bisaDipilih'] ?? false
                                        );

                                        $sudahAda = (bool) (
                                            $m['sudah'] ?? false
                                        );

                                        $sudahDiminta = (bool) (
                                            $m['diminta'] ?? false
                                        );
                                    @endphp

                                    <label class="chip {{ !$dapatDipilih ? 'is-off' : '' }}">

                                        <input type="checkbox"
                                               name="moda[]"
                                               value="{{ $m['id'] }}"
                                               @disabled(!$dapatDipilih)
                                               @checked(
                                                   $dapatDipilih
                                                   && in_array(
                                                       (int) $m['id'],
                                                       $modaLama,
                                                       true
                                                   )
                                               )>

                                        <span>

                                            {{ $m['nama'] }}

                                            @if ($sudahAda)

                                                (sudah tersedia)

                                            @elseif ($sudahDiminta)

                                                (sudah diminta)

                                            @endif

                                        </span>

                                    </label>

                                @endforeach

                            </div>

                            @if ($targetLama)

                                @error('moda', 'revisi')

                                    <p class="error">
                                        {{ $message }}
                                    </p>

                                @enderror

                                @error('moda.*', 'revisi')

                                    <p class="error">
                                        {{ $message }}
                                    </p>

                                @enderror

                                @error('id_rute_subsidi_tujuan', 'revisi')

                                    <p class="error">
                                        {{ $message }}
                                    </p>

                                @enderror

                            @endif

                        </fieldset>

                        @if ($modaBisaDipilih > 0)

                            <div class="field">

                                <label for="catatan-revisi-{{ $idTarget }}">

                                    Catatan untuk Pemda

                                </label>

                                <textarea id="catatan-revisi-{{ $idTarget }}"
                                          name="catatan"
                                          rows="3"
                                          maxlength="1000"
                                          required
                                          class="ap-ta {{ $targetLama && $errors->revisi->has('catatan') ? 'is-invalid' : '' }}"
                                          placeholder="Jelaskan kebutuhan penambahan moda untuk {{ $target['nama'] }}...">{{ $targetLama ? old('catatan') : '' }}</textarea>

                                @if ($targetLama)

                                    @error('catatan', 'revisi')

                                        <p class="error">
                                            {{ $message }}
                                        </p>

                                    @enderror

                                @endif

                            </div>

                            <button type="submit"
                                    class="btn btn-outline"
                                    data-konfirmasi="Kirim permintaan revisi untuk {{ $target['nama'] }}? Permintaan akan menggunakan laporan Pemda yang sama.">

                                Kirim permintaan revisi

                            </button>

                        @else

                            <p class="muted">

                                Seluruh moda pada tujuan ini
                                sudah tersedia atau sedang diminta.

                            </p>

                            <button type="button"
                                    class="btn btn-outline"
                                    disabled>

                                Tidak ada moda tambahan

                            </button>

                        @endif

                    </form>

                @empty

                    <p class="muted">

                        Belum ada tujuan yang dapat
                        digunakan untuk permintaan revisi.

                    </p>

                @endforelse

            @else

                <div class="ap-catatan">

                    @if ($bolehMulai)

                        <strong>
                            Mulai review terlebih dahulu
                        </strong>

                        <p>
                            Permintaan revisi dapat dilakukan
                            apabila CHR memenuhi syarat peninjauan.
                        </p>

                    @elseif (!$aktifDetail || !$terbaruDetail)

                        <strong>
                            Riwayat permintaan revisi
                        </strong>

                        <p>
                            Permintaan baru tidak dapat dikirim
                            melalui CHR historis.
                        </p>

                    @else

                        <strong>
                            Permintaan revisi tidak tersedia
                        </strong>

                        <p>
                            CHR ini belum atau tidak lagi memenuhi
                            persyaratan pengiriman revisi Pemda.
                        </p>

                    @endif

                </div>

            @endif

        </section>

    @endif

@endif

@endsection
