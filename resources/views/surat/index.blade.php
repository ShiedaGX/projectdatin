@extends('layouts.app')

@section('title', 'Surat')
@section('heading', 'Surat')
@section('subheading', 'Pengajuan & riwayat')
@section('search_action', route('surat.index'))
@section('search_placeholder', 'Cari surat atau nomor pengajuan')

@php
    $userAktif = auth()->user();

    $namaModaHalaman =
        $namaModaAktif
        ?? $userAktif?->moda?->nama_moda
        ?? '-';

    $hakUnggahChr =
        $userAktif?->bisa('chr.unggah') ?? false;
@endphp

@section('sidecard')
    <div class="side-card side-info">
        <span class="side-card-top side-info-top">
            <svg viewBox="0 0 24 24"
                 width="20"
                 height="20"
                 fill="none"
                 stroke="currentColor"
                 stroke-width="1.8"
                 stroke-linecap="round"
                 stroke-linejoin="round"
                 aria-hidden="true">
                <circle cx="12" cy="12" r="9"/>
                <path d="M12 11v5M12 8h.01"/>
            </svg>

            <span>Pengiriman surat</span>
        </span>

        <small>
            Unggah Surat CHR untuk permohonan Pemda
            yang telah disetujui oleh moda
            {{ $namaModaHalaman }}.

            Setiap moda memiliki pengajuan CHR
            dan siklus review masing-masing.
        </small>
    </div>
@endsection

@section('content')

<nav class="rv-crumb" aria-label="Breadcrumb">
    <a href="{{ route('dashboard') }}">
        Dashboard
    </a>

    <span>/</span>

    <strong>Surat</strong>
</nav>

<div class="pm-head">
    <div>
        <h2 class="pm-title">
            Pengajuan Surat
        </h2>

        <p class="pm-sub">
            Pilih permohonan Pemda yang telah disetujui
            oleh moda Anda untuk mengunggah Surat CHR
            kepada User INTRAM dan memantau status pengajuan.
        </p>
    </div>
</div>

{{-- =====================================================
     INFORMASI CAKUPAN MODA
===================================================== --}}

<div class="sr-mm-scope">

    <div class="sr-mm-scope-icon">
        <svg viewBox="0 0 24 24"
             width="24"
             height="24"
             fill="none"
             stroke="currentColor"
             stroke-width="1.7"
             stroke-linecap="round"
             stroke-linejoin="round"
             aria-hidden="true">
            <rect x="3" y="3" width="7" height="7" rx="1.5"/>
            <rect x="14" y="14" width="7" height="7" rx="1.5"/>
            <path d="M10 6.5h4a3.5 3.5 0 013.5 3.5v4"/>
            <path d="M6.5 10v4a3.5 3.5 0 003.5 3.5h4"/>
        </svg>
    </div>

    <div class="sr-mm-scope-content">

        <span class="sr-mm-eyebrow">
            Cakupan pengajuan CHR
        </span>

        <strong>
            Moda {{ $namaModaHalaman }}
        </strong>

        <p>
            Anda hanya dapat mengajukan CHR untuk tujuan
            yang menjadi cakupan moda {{ $namaModaHalaman }}.
            Laporan multimoda tetap menggunakan satu nomor
            laporan Pemda.
        </p>

    </div>

    <div class="sr-mm-scope-side">

        <span class="sr-mm-scope-label">
            Hak akses
        </span>

        @if ($hakUnggahChr)
            <span class="sr-mm-access sr-mm-access-yes">
                <svg viewBox="0 0 24 24"
                     width="15"
                     height="15"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="2"
                     stroke-linecap="round"
                     stroke-linejoin="round"
                     aria-hidden="true">
                    <path d="M5 12l4 4L19 6"/>
                </svg>

                Dapat mengunggah
            </span>
        @else
            <span class="sr-mm-access sr-mm-access-no">
                Hanya pemantauan
            </span>
        @endif

    </div>

</div>

{{-- =====================================================
     PERMOHONAN YANG SUDAH DISETUJUI
===================================================== --}}

<section class="pm-box sr-hist sr-laporan">

    <div class="sr-hist-head">

        <h3>
            Permohonan Disetujui

            <span class="pm-count">
                {{ $laporan->total() }} laporan
            </span>
        </h3>

        <p class="muted">
            Daftar permohonan yang telah disetujui
            oleh moda {{ $namaModaHalaman }}.
            Status CHR mengikuti siklus review aktif
            pada masing-masing laporan.
        </p>

    </div>

    {{-- FILTER LAPORAN --}}

    <form class="sr-hist-filter"
          method="GET"
          action="{{ route('surat.index') }}">

        @if (($filter['q'] ?? '') !== '')
            <input type="hidden"
                   name="q"
                   value="{{ $filter['q'] }}">
        @endif

        @if (!empty($filter['status']))
            <input type="hidden"
                   name="status"
                   value="{{ $filter['status'] }}">
        @endif

        <div class="input-ico sr-search">

            <svg viewBox="0 0 24 24"
                 width="18"
                 height="18"
                 fill="none"
                 stroke="currentColor"
                 stroke-width="2"
                 stroke-linecap="round"
                 aria-hidden="true">
                <circle cx="11" cy="11" r="7"/>
                <path d="M20 20l-3.5-3.5"/>
            </svg>

            <input type="text"
                   name="lq"
                   value="{{ $lf['q'] }}"
                   placeholder="Cari nomor laporan atau nama Pemda"
                   autocomplete="off"
                   aria-label="Cari permohonan disetujui">

        </div>

        <label class="sr-sel">

            <svg viewBox="0 0 24 24"
                 width="18"
                 height="18"
                 fill="none"
                 stroke="currentColor"
                 stroke-width="2"
                 stroke-linecap="round"
                 aria-hidden="true">
                <path d="M4 7h16M7 12h10M10 17h4"/>
            </svg>

            <select name="lstatus"
                    data-autosubmit
                    aria-label="Filter status surat CHR">

                <option value="">
                    Semua status CHR
                </option>

                @foreach ($laporanOpsi as $kunci => $label)

                    <option value="{{ $kunci }}"
                        @selected($lf['status'] === $kunci)>

                        {{ $label }}

                    </option>

                @endforeach

            </select>

        </label>

    </form>

    {{-- TABEL LAPORAN --}}

    <div class="pm-table-wrap">

        <table class="table pm-table sr-table sr-mm-table">

            <thead>
                <tr>
                    <th>Nomor laporan</th>
                    <th>Pemda / Wilayah</th>
                    <th>Cakupan tujuan</th>
                    <th>Verifikasi moda</th>
                    <th>Status Surat CHR</th>
                    <th class="t-center">Aksi</th>
                </tr>
            </thead>

            <tbody>

                @forelse ($laporan as $l)

                    @php
                        /*
                         * Gunakan relasi moda pengguna,
                         * bukan CHR milik laporan induk.
                         */

                        $rm = $l->ruteModa
                            ->firstWhere(
                                'id_moda',
                                $userAktif?->id_moda
                            );

                        $c = $rm?->chr_terbaru;

                        $siklus = (int) (
                            $rm?->siklus_review ?? 1
                        );

                        $jumlahHistoris = (int) (
                            $rm?->jumlah_chr_historis ?? 0
                        );

                        $daftarTujuan = collect(
                            $rm?->daftar_tujuan ?? []
                        )->filter();

                        $jumlahTujuan =
                            $daftarTujuan->count();

                        $statusModa =
                            $rm?->status_pengajuan
                            ?? $l->status_pengajuan;

                        $kelasStatusModa =
                            \App\Support\StatusPengajuan::kelas(
                                $statusModa
                            );

                        $namaModaLaporan =
                            $rm?->moda?->nama_moda
                            ?? $namaModaHalaman;

                        $multimoda =
                            (bool) $l->is_multimoda
                            || $l->ruteModa->count() > 1;

                        $perluChr =
                            $rm?->perlu_chr ?? false;

                        $laporanDisetujui =
                            $rm?->grup_status === 'disetujui';

                        $bisaUnggahLaporan =
                            $laporanDisetujui
                            && $hakUnggahChr
                            && $perluChr;

                        /*
                         * Ambil tanggal persetujuan
                         * khusus moda yang bersangkutan.
                         */

                        $verifikasiModa = $rm
                            ? $l->verifikasi
                                ->filter(function ($v) use ($rm) {
                                    return
                                        (int) $v->id_rute_subsidi_moda
                                            === (int) $rm->id_rute_subsidi_moda
                                        && $v->tahap_verifikasi === 'Moda'
                                        && $v->status_verifikasi === 'Disetujui';
                                })
                                ->sortByDesc('tanggal_verifikasi')
                                ->first()
                            : null;

                        $tanggalDisetujui =
                            $verifikasiModa?->tanggal_verifikasi;

                        /*
                         * Fallback tanggal hanya untuk
                         * laporan lama yang bukan multimoda.
                         */

                        if (!$tanggalDisetujui && !$multimoda) {
                            $tanggalDisetujui =
                                $l->tanggal_disetujui;
                        }
                    @endphp

                    <tr>

                        {{-- NOMOR LAPORAN --}}

                        <td data-label="Nomor laporan">

                            <strong>
                                {{ $l->nomor_laporan }}
                            </strong>

                            @if ($l->waktu_pengajuan)

                                <small>
                                    Tahun pengajuan
                                    {{ $l->waktu_pengajuan->format('Y') }}
                                </small>

                            @endif

                            <div class="sr-mm-tags">

                                @if ($multimoda)

                                    <span class="sr-mm-tag sr-mm-tag-multi">
                                        Multimoda
                                    </span>

                                @else

                                    <span class="sr-mm-tag sr-mm-tag-single">
                                        Single Moda
                                    </span>

                                @endif

                                <span class="sr-mm-tag sr-mm-tag-cycle">
                                    Siklus {{ $siklus }}
                                </span>

                            </div>

                        </td>

                        {{-- PEMDA / WILAYAH --}}

                        <td data-label="Pemda / Wilayah">

                            <strong>
                                {{ $l->kabKotaAsal?->nama_lengkap ?? '-' }}
                            </strong>

                            <small>
                                {{ $l->kabKotaAsal?->wilayah?->nama_wilayah ?? '-' }}
                            </small>

                        </td>

                        {{-- CAKUPAN TUJUAN --}}

                        <td data-label="Cakupan tujuan">

                            <div class="sr-mm-destination-head">

                                <strong>
                                    {{ $namaModaLaporan }}
                                </strong>

                                <span class="sr-mm-destination-count">
                                    {{ $jumlahTujuan }} tujuan
                                </span>

                            </div>

                            @if ($daftarTujuan->isNotEmpty())

                                <div class="sr-mm-destinations">

                                    @foreach ($daftarTujuan->take(3) as $tujuan)

                                        <span class="sr-mm-destination">

                                            <svg viewBox="0 0 24 24"
                                                 width="13"
                                                 height="13"
                                                 fill="none"
                                                 stroke="currentColor"
                                                 stroke-width="1.8"
                                                 stroke-linecap="round"
                                                 stroke-linejoin="round"
                                                 aria-hidden="true">
                                                <path d="M20 10c0 5-8 11-8 11S4 15 4 10a8 8 0 1116 0z"/>
                                                <circle cx="12" cy="10" r="2.5"/>
                                            </svg>

                                            <span>
                                                {{ $tujuan->nama_lengkap ?? $tujuan->nama_kab_kota ?? '-' }}
                                            </span>

                                        </span>

                                    @endforeach

                                    @if ($jumlahTujuan > 3)

                                        <small class="sr-mm-more">
                                            +{{ $jumlahTujuan - 3 }}
                                            tujuan lainnya
                                        </small>

                                    @endif

                                </div>

                            @else

                                <small class="muted">
                                    Belum ada tujuan
                                </small>

                            @endif

                        </td>

                        {{-- VERIFIKASI MODA --}}

                        <td data-label="Verifikasi moda">

                            <span class="sr-mm-verification {{ $kelasStatusModa }}">
                                {{ $statusModa }}
                            </span>

                            @if ($tanggalDisetujui)

                                <small>
                                    {{ \App\Support\Tanggal::panjang($tanggalDisetujui) }}
                                </small>

                                <small>
                                    {{ \App\Support\Tanggal::jam($tanggalDisetujui) }}
                                </small>

                            @else

                                <small class="muted">
                                    Tanggal persetujuan tidak tersedia
                                </small>

                            @endif

                        </td>

                        {{-- STATUS CHR SIKLUS AKTIF --}}

                        <td data-label="Status Surat CHR">

                            <span class="sr-st {{ $c ? $c->kelas_status : 'sr-belum' }}">

                                {{ $c ? $c->status : 'Belum ada CHR' }}

                            </span>

                            @if ($c)

                                <small class="sr-st-note">
                                    {{ $c->nomor }}
                                </small>

                            @endif

                            <small class="sr-mm-active-cycle">

                                <span class="sr-mm-dot"></span>

                                Siklus aktif {{ $siklus }}

                            </small>

                            @if ($jumlahHistoris > 0)

                                <small class="sr-mm-history-note">

                                    <svg viewBox="0 0 24 24"
                                         width="14"
                                         height="14"
                                         fill="none"
                                         stroke="currentColor"
                                         stroke-width="1.8"
                                         stroke-linecap="round"
                                         stroke-linejoin="round"
                                         aria-hidden="true">
                                        <path d="M3 12a9 9 0 109-9 9 9 0 00-6.4 2.6L3 8"/>
                                        <path d="M3 3v5h5M12 7v5l3 2"/>
                                    </svg>

                                    {{ $jumlahHistoris }}
                                    CHR historis

                                </small>

                            @endif

                        </td>

                        {{-- AKSI --}}

                        <td class="td-aksi t-center"
                            data-label="Aksi">

                            @if ($bisaUnggahLaporan)

                                <a class="btn-review"
                                   href="{{ route('surat.laporan', $l->id_rute_subsidi) }}">

                                    @if ($c?->status === \App\Support\SuratOptions::DRAF)

                                        Lanjutkan Draf

                                    @elseif (
                                        $c
                                        && in_array(
                                            $c->status,
                                            [
                                                \App\Support\SuratOptions::PERLU_PERBAIKAN,
                                                \App\Support\SuratOptions::DITOLAK,
                                            ],
                                            true
                                        )
                                    )

                                        Perbaiki CHR

                                    @else

                                        Upload CHR

                                    @endif

                                    <svg viewBox="0 0 24 24"
                                         width="18"
                                         height="18"
                                         fill="none"
                                         stroke="currentColor"
                                         stroke-width="2.2"
                                         stroke-linecap="round"
                                         stroke-linejoin="round"
                                         aria-hidden="true">
                                        <path d="M5 12h14M13 6l6 6-6 6"/>
                                    </svg>

                                </a>

                            @else

                                <a class="btn-detail"
                                   href="{{ route('surat.laporan', $l->id_rute_subsidi) }}">

                                    {{ $laporanDisetujui
                                        ? 'Lihat Detail'
                                        : 'Lihat Riwayat CHR' }}

                                    <svg viewBox="0 0 24 24"
                                         width="18"
                                         height="18"
                                         fill="none"
                                         stroke="currentColor"
                                         stroke-width="1.8"
                                         stroke-linecap="round"
                                         stroke-linejoin="round"
                                         aria-hidden="true">
                                        <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12z"/>
                                        <circle cx="12" cy="12" r="3"/>
                                    </svg>

                                </a>

                            @endif

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="6" class="empty">

                            @if ($lf['q'] !== '' || $lf['status'])

                                Tidak ada permohonan yang
                                sesuai dengan pencarian atau filter.

                                <a class="link-teal"
                                   href="{{ route('surat.index', array_filter([
                                       'q' => $filter['q'] ?? '',
                                       'status' => $filter['status'] ?? '',
                                   ])) }}">

                                    Reset filter

                                </a>

                            @else

                                Belum ada permohonan yang
                                disetujui oleh moda
                                {{ $namaModaHalaman }}.

                            @endif

                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    {{-- PAGINATION LAPORAN --}}

    <div class="table-foot sr-foot">

        <p class="muted">

            @if ($laporan->total() > 0)

                Menampilkan
                {{ $laporan->firstItem() }}&ndash;{{ $laporan->lastItem() }}
                dari {{ $laporan->total() }} laporan

            @else

                Tidak ada laporan

            @endif

        </p>

        @if ($laporan->lastPage() > 1)

            <nav class="pager-num"
                 aria-label="Halaman permohonan">

                @if ($laporan->onFirstPage())

                    <span class="pg pg-nav is-disabled"
                          aria-hidden="true">
                        &lsaquo;
                    </span>

                @else

                    <a class="pg pg-nav"
                       href="{{ $laporan->previousPageUrl() }}"
                       aria-label="Halaman sebelumnya">
                        &lsaquo;
                    </a>

                @endif

                @foreach ($halamanLaporan as $h)

                    @if ($h === '...')

                        <span class="gap">
                            &hellip;
                        </span>

                    @elseif ($h === $laporan->currentPage())

                        <span class="pg active"
                              aria-current="page">

                            {{ $h }}

                        </span>

                    @else

                        <a class="pg"
                           href="{{ $laporan->url($h) }}"
                           aria-label="Halaman {{ $h }}">

                            {{ $h }}

                        </a>

                    @endif

                @endforeach

                @if ($laporan->hasMorePages())

                    <a class="pg pg-nav"
                       href="{{ $laporan->nextPageUrl() }}"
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

{{-- =====================================================
     RIWAYAT SURAT
===================================================== --}}

<section class="pm-box sr-hist">

    <div class="sr-hist-head">

        <h3>
            Riwayat Surat

            <span class="pm-count">
                {{ $riwayat->total() }} surat
            </span>
        </h3>

        <p class="muted">
            Pantau dokumen CHR yang telah diunggah
            oleh moda {{ $namaModaHalaman }},
            termasuk dokumen pada siklus review sebelumnya.
        </p>

    </div>

    {{-- INFORMASI RIWAYAT --}}

    <div class="sr-mm-history-info">

        <svg viewBox="0 0 24 24"
             width="19"
             height="19"
             fill="none"
             stroke="currentColor"
             stroke-width="1.8"
             stroke-linecap="round"
             stroke-linejoin="round"
             aria-hidden="true">
            <circle cx="12" cy="12" r="9"/>
            <path d="M12 11v5M12 8h.01"/>
        </svg>

        <div>

            <strong>
                Informasi siklus review
            </strong>

            <p>
                CHR historis merupakan dokumen dari
                siklus review sebelumnya.
                Dokumen tersebut tetap tersimpan sebagai
                riwayat dan tidak mengunci pengajuan CHR
                pada siklus yang sedang aktif.
            </p>

        </div>

    </div>

    {{-- FILTER RIWAYAT --}}

    <form class="sr-hist-filter"
          method="GET"
          action="{{ route('surat.index') }}">

        @if (($lf['q'] ?? '') !== '')

            <input type="hidden"
                   name="lq"
                   value="{{ $lf['q'] }}">

        @endif

        @if (!empty($lf['status']))

            <input type="hidden"
                   name="lstatus"
                   value="{{ $lf['status'] }}">

        @endif

        <div class="input-ico sr-search">

            <svg viewBox="0 0 24 24"
                 width="18"
                 height="18"
                 fill="none"
                 stroke="currentColor"
                 stroke-width="2"
                 stroke-linecap="round"
                 aria-hidden="true">
                <circle cx="11" cy="11" r="7"/>
                <path d="M20 20l-3.5-3.5"/>
            </svg>

            <input type="text"
                   name="q"
                   value="{{ $filter['q'] }}"
                   placeholder="Cari nama berkas, jenis, atau nomor pengajuan"
                   autocomplete="off"
                   aria-label="Cari surat">

        </div>

        <label class="sr-sel">

            <svg viewBox="0 0 24 24"
                 width="18"
                 height="18"
                 fill="none"
                 stroke="currentColor"
                 stroke-width="2"
                 stroke-linecap="round"
                 aria-hidden="true">
                <path d="M4 7h16M7 12h10M10 17h4"/>
            </svg>

            <select name="status"
                    data-autosubmit
                    aria-label="Filter status">

                <option value="">
                    Semua status
                </option>

                @foreach ($statusOpsi as $kunci => $label)

                    <option value="{{ $kunci }}"
                        @selected($filter['status'] === $kunci)>

                        {{ $label }}

                    </option>

                @endforeach

            </select>

        </label>

        <span class="muted sr-urut">
            Terbaru lebih dulu
        </span>

    </form>

    {{-- TABEL RIWAYAT --}}

    <div class="pm-table-wrap">

        <table class="table pm-table sr-table">

            <thead>

                <tr>
                    <th>Nama / Jenis surat</th>
                    <th>Laporan Pemda</th>
                    <th>Tanggal unggah / kirim</th>
                    <th>Penerima</th>
                    <th>Status pengajuan</th>
                    <th>Aksi</th>
                </tr>

            </thead>

            <tbody>

                @forelse ($riwayat as $r)

                    @php
                        $p = $r->pengajuan;

                        $lp = $p?->rute;

                        $siklusDokumen = (int) (
                            $p?->siklus_review ?? 1
                        );

                        $historis =
                            $p?->historis ?? false;

                        $siklusAktif =
                            $p?->siklus_aktif ?? false;

                        $namaModaSurat =
                            $p?->moda?->nama_moda
                            ?? $namaModaHalaman;

                        $tanggalSurat =
                            $p?->dikirim_at
                            ?? $r->updated_at;

                        $bolehBukaLaporan =
                            $lp
                            && $userAktif
                            && $userAktif->isModa()
                            && $p?->relasi_moda_valid
                            && $p?->ruteModa
                            && (int) $p->id_moda
                                === (int) $userAktif->id_moda
                            && (int) $p->ruteModa->siklus_review >= 1
                            && $p->bisaDiaksesOleh($userAktif)
                            && (
                                $p->ruteModa->grup_status === 'disetujui'
                                || (
                                    (int) $p->siklus_review >= 1
                                    && (int) $p->siklus_review
                                        < (int) $p->ruteModa->siklus_review
                                    && $p->status
                                        !== \App\Support\SuratOptions::DRAF
                                )
                            );
                    @endphp

                    <tr>

                        {{-- NAMA / JENIS SURAT --}}

                        <td data-label="Nama / Jenis surat">

                            <div class="sr-name">

                                <i class="rv-file">

                                    <svg viewBox="0 0 24 24"
                                         width="20"
                                         height="20"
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

                                    <div class="sr-mm-tags">

                                        <span class="sr-mm-tag sr-mm-tag-single">
                                            {{ $namaModaSurat }}
                                        </span>

                                        <span class="sr-mm-tag sr-mm-tag-cycle">
                                            Siklus {{ $siklusDokumen }}
                                        </span>

                                    </div>

                                </div>

                            </div>

                        </td>

                        {{-- LAPORAN PEMDA --}}

                        <td data-label="Laporan Pemda">

                            @if ($lp)

                                @if ($bolehBukaLaporan)

                                    <a class="sr-lapkait"
                                       href="{{ route('surat.laporan', $lp->id_rute_subsidi) }}">

                                        <strong>
                                            {{ $lp->nomor_laporan }}
                                        </strong>

                                        <small>
                                            {{ $lp->kabKotaAsal?->nama_lengkap ?? '-' }}
                                        </small>

                                    </a>

                                @else

                                    <strong>
                                        {{ $lp->nomor_laporan }}
                                    </strong>

                                    <small>
                                        {{ $lp->kabKotaAsal?->nama_lengkap ?? '-' }}
                                    </small>

                                @endif

                                @if ($lp->is_multimoda)

                                    <div class="sr-mm-tags">

                                        <span class="sr-mm-tag sr-mm-tag-multi">
                                            Multimoda
                                        </span>

                                    </div>

                                @endif

                            @else

                                <span class="muted">
                                    -
                                </span>

                            @endif

                        </td>

                        {{-- TANGGAL UNGGAH / KIRIM --}}

                        <td data-label="Tanggal unggah / kirim">

                            <span>
                                {{ \App\Support\Tanggal::panjang($tanggalSurat) }}
                            </span>

                            <small>

                                {{ $p?->sudah_dikirim ? 'Dikirim' : 'Diunggah' }}

                                &middot;

                                {{ \App\Support\Tanggal::jam($tanggalSurat) }}

                            </small>

                        </td>

                        {{-- PENERIMA --}}

                        <td data-label="Penerima">

                            <span>
                                User INTRAM
                            </span>

                            <small>
                                {{ $p?->sudah_dikirim
                                    ? 'Penerima pengajuan'
                                    : 'Belum dikirim' }}
                            </small>

                        </td>

                        {{-- STATUS PENGAJUAN --}}

                        <td data-label="Status pengajuan">

                            @if ($p)

                                <span class="sr-st {{ $p->kelas_status }}">
                                    {{ $p->status }}
                                </span>

                                <div class="sr-mm-history-state">

                                    @if ($historis)

                                        <span class="sr-mm-tag sr-mm-tag-history">

                                            <svg viewBox="0 0 24 24"
                                                 width="13"
                                                 height="13"
                                                 fill="none"
                                                 stroke="currentColor"
                                                 stroke-width="1.8"
                                                 stroke-linecap="round"
                                                 stroke-linejoin="round"
                                                 aria-hidden="true">
                                                <path d="M3 12a9 9 0 109-9 9 9 0 00-6.4 2.6L3 8"/>
                                                <path d="M3 3v5h5M12 7v5l3 2"/>
                                            </svg>

                                            CHR Historis

                                        </span>

                                    @elseif ($siklusAktif)

                                        <span class="sr-mm-tag sr-mm-tag-active">

                                            <span class="sr-mm-dot"></span>

                                            Siklus Aktif

                                        </span>

                                    @else

                                        <span class="sr-mm-tag sr-mm-tag-unknown">
                                            Siklus tidak teridentifikasi
                                        </span>

                                    @endif

                                </div>

                                @if ($p->catatan_review)

                                    <small class="sr-st-note">
                                        {{ $p->catatan_review }}
                                    </small>

                                @endif

                            @else

                                <span class="muted">
                                    -
                                </span>

                            @endif

                        </td>

                        {{-- AKSI DOKUMEN --}}

                        <td class="td-aksi"
                            data-label="Aksi">

                            <div class="acts">

                                <a class="sr-lihat"
                                   target="_blank"
                                   rel="noopener"
                                   href="{{ route('surat.dokumen', $r->id_dokumen_surat) }}">

                                    <svg viewBox="0 0 24 24"
                                         width="18"
                                         height="18"
                                         fill="none"
                                         stroke="currentColor"
                                         stroke-width="1.8"
                                         stroke-linecap="round"
                                         stroke-linejoin="round"
                                         aria-hidden="true">
                                        <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12z"/>
                                        <circle cx="12" cy="12" r="3"/>
                                    </svg>

                                    Lihat

                                </a>

                                <a class="icon-act"
                                   href="{{ route('surat.dokumen', [
                                       $r->id_dokumen_surat,
                                       'unduh' => 1
                                   ]) }}"
                                   title="Unduh"
                                   aria-label="Unduh {{ $r->nama_file }}">

                                    <svg viewBox="0 0 24 24"
                                         width="18"
                                         height="18"
                                         fill="none"
                                         stroke="currentColor"
                                         stroke-width="1.8"
                                         stroke-linecap="round"
                                         stroke-linejoin="round"
                                         aria-hidden="true">
                                        <path d="M12 4v11M8 11l4 4 4-4M5 20h14"/>
                                    </svg>

                                </a>

                            </div>

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="6" class="empty">

                            @if ($filter['q'] !== '' || $filter['status'])

                                Tidak ada surat yang sesuai
                                dengan pencarian atau filter.

                                <a class="link-teal"
                                   href="{{ route('surat.index', array_filter([
                                       'lq' => $lf['q'] ?? '',
                                       'lstatus' => $lf['status'] ?? '',
                                   ])) }}">

                                    Reset filter

                                </a>

                            @else

                                Belum ada surat yang diunggah
                                oleh moda {{ $namaModaHalaman }}.

                            @endif

                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    {{-- PAGINATION RIWAYAT --}}

    <div class="table-foot sr-foot">

        <p class="muted">

            @if ($riwayat->total() > 0)

                Menampilkan
                {{ $riwayat->firstItem() }}&ndash;{{ $riwayat->lastItem() }}
                dari {{ $riwayat->total() }} surat

            @else

                Tidak ada surat

            @endif

        </p>

        @if ($riwayat->lastPage() > 1)

            <nav class="pager-num"
                 aria-label="Halaman riwayat">

                @if ($riwayat->onFirstPage())

                    <span class="pg pg-nav is-disabled"
                          aria-hidden="true">
                        &lsaquo;
                    </span>

                @else

                    <a class="pg pg-nav"
                       href="{{ $riwayat->previousPageUrl() }}"
                       aria-label="Halaman sebelumnya">
                        &lsaquo;
                    </a>

                @endif

                @foreach ($halaman as $h)

                    @if ($h === '...')

                        <span class="gap">
                            &hellip;
                        </span>

                    @elseif ($h === $riwayat->currentPage())

                        <span class="pg active"
                              aria-current="page">

                            {{ $h }}

                        </span>

                    @else

                        <a class="pg"
                           href="{{ $riwayat->url($h) }}"
                           aria-label="Halaman {{ $h }}">

                            {{ $h }}

                        </a>

                    @endif

                @endforeach

                @if ($riwayat->hasMorePages())

                    <a class="pg pg-nav"
                       href="{{ $riwayat->nextPageUrl() }}"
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

{{-- =====================================================
     STYLE TAMBAHAN MULTIMODA
===================================================== --}}

<style>

    /* Informasi cakupan moda */

    .sr-mm-scope {
        display: flex;
        align-items: center;
        gap: 16px;
        padding: 20px;
        margin: 0 0 22px;
        background: #f0fdfa;
        border: 1px solid #ccece6;
        border-radius: 14px;
    }

    .sr-mm-scope-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        flex: 0 0 48px;
        width: 48px;
        height: 48px;
        color: #0f766e;
        background: #d9f5ef;
        border-radius: 12px;
    }

    .sr-mm-scope-content {
        flex: 1;
        min-width: 0;
    }

    .sr-mm-eyebrow {
        display: block;
        margin-bottom: 4px;
        color: #0f766e;
        font-size: 10px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .8px;
    }

    .sr-mm-scope-content > strong {
        display: block;
        color: #134e4a;
        font-size: 19px;
        font-weight: 700;
        line-height: 1.4;
    }

    .sr-mm-scope-content p {
        margin: 5px 0 0;
        color: #52716e;
        font-size: 12px;
        line-height: 1.7;
    }

    .sr-mm-scope-side {
        flex-shrink: 0;
        padding-left: 20px;
        border-left: 1px solid #ccece6;
    }

    .sr-mm-scope-label {
        display: block;
        margin-bottom: 6px;
        color: #52716e;
        font-size: 11px;
    }

    .sr-mm-access {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 6px 10px;
        border-radius: 7px;
        font-size: 11px;
        font-weight: 600;
        white-space: nowrap;
    }

    .sr-mm-access-yes {
        color: #15803d;
        background: #dcfce7;
    }

    .sr-mm-access-no {
        color: #64748b;
        background: #e2e8f0;
    }

    /* Tabel multimoda */

    .sr-mm-table th,
    .sr-mm-table td {
        vertical-align: middle;
    }

    .sr-mm-table td[data-label="Cakupan tujuan"] {
        min-width: 165px;
    }

    .sr-mm-table td[data-label="Status Surat CHR"] {
        min-width: 135px;
    }

    .sr-mm-table .td-aksi a {
        white-space: nowrap;
    }

    /* Penanda laporan dan siklus */

    .sr-mm-tags {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 5px;
        margin-top: 7px;
    }

    .sr-mm-tag {
        display: inline-flex !important;
        align-items: center;
        justify-content: center;
        gap: 4px;
        width: fit-content;
        padding: 4px 7px;
        border: 1px solid transparent;
        border-radius: 5px;
        font-size: 10px !important;
        font-weight: 600;
        line-height: 1.3;
        white-space: nowrap;
    }

    .sr-mm-tag-multi {
        color: #1d4ed8 !important;
        background: #eff6ff;
        border-color: #dbeafe;
    }

    .sr-mm-tag-single {
        color: #64748b !important;
        background: #f8fafc;
        border-color: #e2e8f0;
    }

    .sr-mm-tag-cycle {
        color: #6d28d9 !important;
        background: #f5f3ff;
        border-color: #e9d5ff;
    }

    .sr-mm-tag-active {
        color: #15803d !important;
        background: #f0fdf4;
        border-color: #bbf7d0;
    }

    .sr-mm-tag-history {
        color: #64748b !important;
        background: #f1f5f9;
        border-color: #e2e8f0;
    }

    .sr-mm-tag-unknown {
        color: #92400e !important;
        background: #fffbeb;
        border-color: #fde68a;
        white-space: normal;
    }

    /* Cakupan tujuan */

    .sr-mm-destination-head {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 6px;
        margin-bottom: 6px;
    }

    .sr-mm-destination-head strong {
        font-size: 12px;
    }

    .sr-mm-destination-count {
        display: inline-flex !important;
        padding: 3px 6px;
        color: #0f766e !important;
        background: #f0fdfa;
        border-radius: 5px;
        font-size: 10px !important;
        font-weight: 600;
    }

    .sr-mm-destinations {
        display: flex;
        flex-direction: column;
        gap: 4px;
    }

    .sr-mm-destination {
        display: flex !important;
        align-items: flex-start;
        gap: 5px;
        color: #64748b;
        font-size: 11px !important;
        line-height: 1.5;
    }

    .sr-mm-destination svg {
        flex-shrink: 0;
        margin-top: 2px;
        color: #0d9488;
    }

    .sr-mm-destination span {
        color: inherit;
        font-size: inherit;
    }

    .sr-mm-more {
        margin-left: 18px;
        color: #0f766e !important;
        font-size: 10px !important;
        font-weight: 600;
    }

    /* Status verifikasi */

    .sr-mm-verification {
        display: inline-flex !important;
        align-items: center;
        padding: 5px 8px;
        margin-bottom: 4px;
        border-radius: 6px;
        font-size: 11px !important;
        font-weight: 600;
        line-height: 1.4;
    }

    .sr-mm-verification.status-v1 {
        color: #1d4ed8;
        background: #eff6ff;
    }

    .sr-mm-verification.status-v2 {
        color: #6d28d9;
        background: #f5f3ff;
    }

    .sr-mm-verification.status-final {
        color: #15803d;
        background: #f0fdf4;
    }

    .sr-mm-verification.status-menunggu {
        color: #a16207;
        background: #fefce8;
    }

    .sr-mm-verification.status-revisi {
        color: #c2410c;
        background: #fff7ed;
    }

    .sr-mm-verification.status-ditolak {
        color: #b91c1c;
        background: #fef2f2;
    }

    /* Informasi siklus aktif */

    .sr-mm-active-cycle {
        display: flex !important;
        align-items: center;
        gap: 5px;
        margin-top: 7px;
        color: #15803d !important;
        font-size: 10px !important;
        font-weight: 600;
    }

    .sr-mm-dot {
        display: inline-block !important;
        flex-shrink: 0;
        width: 6px;
        height: 6px;
        background: #22c55e;
        border-radius: 50%;
    }

    .sr-mm-history-note {
        display: flex !important;
        align-items: center;
        gap: 5px;
        margin-top: 5px;
        color: #64748b !important;
        font-size: 10px !important;
    }

    .sr-mm-history-note svg {
        flex-shrink: 0;
    }

    .sr-mm-history-state {
        display: flex;
        flex-wrap: wrap;
        gap: 5px;
        margin-top: 7px;
        margin-bottom: 4px;
    }

    /* Informasi riwayat CHR */

    .sr-mm-history-info {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        margin: 0 20px 16px;
        padding: 12px 14px;
        color: #64748b;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
    }

    .sr-mm-history-info > svg {
        flex-shrink: 0;
        margin-top: 1px;
        color: #64748b;
    }

    .sr-mm-history-info strong {
        display: block;
        margin-bottom: 4px;
        color: #475569;
        font-size: 12px;
        font-weight: 600;
    }

    .sr-mm-history-info p {
        margin: 0;
        font-size: 11px;
        line-height: 1.7;
    }

    /* Responsive */

    @media (max-width: 768px) {

        .sr-mm-scope {
            flex-wrap: wrap;
            align-items: flex-start;
            gap: 12px;
            padding: 15px;
        }

        .sr-mm-scope-icon {
            flex-basis: 42px;
            width: 42px;
            height: 42px;
        }

        .sr-mm-scope-content {
            flex-basis: calc(100% - 54px);
        }

        .sr-mm-scope-content > strong {
            font-size: 17px;
        }

        .sr-mm-scope-side {
            width: 100%;
            padding: 12px 0 0;
            border-left: 0;
            border-top: 1px solid #ccece6;
        }

        .sr-mm-table td[data-label="Cakupan tujuan"],
        .sr-mm-table td[data-label="Status Surat CHR"] {
            min-width: 0;
        }

        .sr-mm-history-info {
            margin: 0 12px 12px;
        }

        .sr-mm-tags {
            flex-wrap: wrap;
        }

        .sr-mm-destination-head {
            justify-content: flex-start;
        }

    }

</style>

@endsection
