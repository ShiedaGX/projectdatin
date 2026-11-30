@extends('layouts.app')

@section('title', 'Review Laporan')
@section('heading', 'Laporan')
@section('subheading', 'Persetujuan')
@section('search_action', route('permohonan.index'))
@section('search_placeholder', 'Cari laporan atau instansi')

@section('content')

@php
    $namaModaReview = $relasiModa->moda->nama_moda
        ?? $rute->moda->nama_moda
        ?? '-';

    $statusLaporanInduk = $statusInduk
        ?? $rute->status_pengajuan;

    $jumlahTujuanModa = $rute->tujuan->count();

    $kelasStatusInduk = \App\Support\StatusPengajuan::kelas(
        $statusLaporanInduk
    );
@endphp

<nav class="rv-crumb" aria-label="Breadcrumb">
    <a href="{{ route('permohonan.index') }}">
        Daftar Permohonan
    </a>
    <span>/</span>
    <strong>Review {{ $namaModaReview }}</strong>
</nav>

<div class="pm-head">
    <div>
        <h2 class="pm-title">
            Review Surat Laporan
        </h2>

        <p class="pm-sub">
            Periksa kelengkapan dan kesesuaian data pengajuan
            berdasarkan cakupan Moda {{ $namaModaReview }}.
        </p>
    </div>

    <div class="pm-head-act">
        <a class="btn btn-export"
           href="{{ route('permohonan.export-detail', $rute->id_rute_subsidi) }}">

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
                <path d="M14 3v5h5M9 13h6M9 17h6M9 9h2"/>
            </svg>

            Ekspor Excel
        </a>

        <a class="btn btn-light"
           href="{{ route('permohonan.index') }}">

            <svg viewBox="0 0 24 24"
                 width="18"
                 height="18"
                 fill="none"
                 stroke="currentColor"
                 stroke-width="2"
                 stroke-linecap="round"
                 stroke-linejoin="round"
                 aria-hidden="true">

                <path d="M19 12H5M11 6l-6 6 6 6"/>
            </svg>

            Kembali ke Daftar
        </a>
    </div>
</div>

<form class="rv-card"
      id="formKeputusan"
      method="POST"
      action="{{ route('permohonan.keputusan', $rute->id_rute_subsidi) }}">

    @csrf

    @error('keputusan')
        <div class="alert alert-error rv-alert" role="alert">
            {{ $message }}
        </div>
    @enderror

    <header class="rv-top">

        <i class="rv-ico">
            <svg viewBox="0 0 24 24"
                 width="26"
                 height="26"
                 fill="none"
                 stroke="currentColor"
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
                <h3>{{ $rute->nomor_laporan }}</h3>

                <span class="pm-status {{ $rute->kelas_status_moda }}">
                    {{ $rute->label_status_moda }}
                </span>
            </div>

            <p>
                {{ $pengaju?->instansi ?: 'Pemerintah Daerah ' . $rute->kabKotaAsal->nama_lengkap }}
            </p>

            <div class="rv-moda-tag">
                Moda {{ $namaModaReview }}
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

    {{-- Informasi cakupan peninjauan --}}

    <div class="rv-scope">

        <div class="rv-scope-grid">

            <div class="rv-scope-item">
                <span>Moda yang ditinjau</span>
                <strong>{{ $namaModaReview }}</strong>
            </div>

            <div class="rv-scope-item">
                <span>Jumlah tujuan moda</span>
                <strong>{{ $jumlahTujuanModa }} Kabupaten/Kota</strong>
            </div>

            <div class="rv-scope-item">
                <span>Status moda</span>

                <div>
                    <span class="pm-status {{ $rute->kelas_status_moda }}">
                        {{ $rute->label_status_moda }}
                    </span>
                </div>
            </div>

            <div class="rv-scope-item">
                <span>Status laporan induk</span>

                <div>
                    <span class="pm-status {{ $kelasStatusInduk }}">
                        {{ $statusLaporanInduk }}
                    </span>
                </div>
            </div>

        </div>

        <div class="rv-scope-info">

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

            <p>
                Data tujuan dan riwayat peninjauan pada halaman ini
                ditampilkan sesuai cakupan Moda
                <strong>{{ $namaModaReview }}</strong>.
                Keputusan yang diberikan hanya berlaku untuk moda ini,
                bukan untuk seluruh moda dalam laporan induk.
            </p>

        </div>

    </div>

    <div class="rv-body">

        <div class="rv-main">

            @include('permohonan._dokumen', ['no' => 1])

            @include('permohonan._data_pemda', ['no' => 2])

            @if ($rute->sedang_menunggu)

                <section>

                    <h3 class="rv-h">
                        <span class="step-no">3</span>
                        Checklist Persetujuan
                    </h3>

                    <p class="muted rv-hs">
                        Konfirmasikan hasil peninjauan Moda
                        {{ $namaModaReview }}
                        sebelum menetapkan keputusan.
                    </p>

                    <div class="rv-checks">

                        @foreach ($checklist as $kunci => [$judul, $uraian])

                            <label class="rv-check">

                                <input type="checkbox"
                                       name="periksa[]"
                                       value="{{ $kunci }}"
                                       @checked(in_array($kunci, (array) old('periksa', []), true))>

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

                    @foreach ($errors->get('periksa.*') as $pesanChecklist)
                        @foreach ($pesanChecklist as $pesan)
                            <p class="error">
                                Pilihan checklist tidak valid.
                            </p>
                        @endforeach
                    @endforeach

                    <div class="field rv-catatan">

                        <label for="catatan">
                            Catatan peninjauan
                        </label>

                        <textarea id="catatan"
                                  name="catatan"
                                  rows="3"
                                  maxlength="1000"
                                  class="@error('catatan') is-invalid @enderror"
                                  placeholder="Wajib diisi saat Minta Revisi atau Tolak. Catatan ini terlihat oleh instansi pemohon.">{{ old('catatan') }}</textarea>

                        @error('catatan')
                            <p class="error">{{ $message }}</p>
                        @enderror

                    </div>

                </section>

            @else

                <section>

                    <h3 class="rv-h">
                        <span class="step-no">3</span>
                        Hasil Peninjauan Moda
                    </h3>

                    <div class="rv-result {{ $rute->kelas_status_moda }}">

                        <strong>
                            {{ $namaModaReview }} —
                            {{ $rute->label_status_moda }}
                        </strong>

                        @if ($terakhir)

                            <p>
                                Oleh
                                {{ $terakhir->verifikator->full_name ?? '-' }}

                                &bull;

                                {{ \App\Support\Tanggal::panjang($terakhir->tanggal_verifikasi) }},

                                {{ \App\Support\Tanggal::jam($terakhir->tanggal_verifikasi) }}
                            </p>

                            @if ($terakhir->catatan_verifikasi)

                                <p class="rv-note">{{ trim($terakhir->catatan_verifikasi) }}</p>

                            @endif

                        @endif

                    </div>

                    <p class="rv-result-info">
                        Peninjauan pada moda ini telah selesai.
                        Keputusan tidak dapat diubah melalui halaman ini.
                    </p>

                </section>

            @endif

            @if ($rekomendasiAktif ?? null)

                @include('permohonan._rekomendasi', [
                    'no' => 4,
                    'srtAktifSaja' => true,
                    'srtDitampilkan' => $rekomendasiAktif,
                ])

            @endif

        </div>

        <aside class="rv-side">

            @include('permohonan._ringkasan')

        </aside>

    </div>

    @if ($rute->sedang_menunggu)

        <footer class="rv-decision">

            <div class="rv-dec-info">

                <i>
                    <svg viewBox="0 0 24 24"
                         width="22"
                         height="22"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="1.8"
                         stroke-linecap="round"
                         stroke-linejoin="round"
                         aria-hidden="true">

                        <circle cx="12" cy="12" r="9"/>
                        <path d="M12 11v5M12 8h.01"/>
                    </svg>
                </i>

                <div>

                    <strong>
                        Tetapkan keputusan Moda {{ $namaModaReview }}
                    </strong>

                    <p>
                        Keputusan akan tercatat pada riwayat
                        persetujuan moda ini.
                    </p>

                </div>

            </div>

            <div class="rv-dec-btns">

                <button type="submit"
                        name="keputusan"
                        value="revisi"
                        id="btnRevisi"
                        class="btn btn-outline">

                    <svg viewBox="0 0 24 24"
                         width="18"
                         height="18"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="2"
                         stroke-linecap="round"
                         stroke-linejoin="round"
                         aria-hidden="true">

                        <path d="M4 12a8 8 0 108-8H6"/>
                        <path d="M9 1L6 4l3 3"/>
                    </svg>

                    Minta Revisi

                </button>

                <button type="submit"
                        name="keputusan"
                        value="tolak"
                        id="btnTolak"
                        class="btn btn-danger-soft">

                    <svg viewBox="0 0 24 24"
                         width="18"
                         height="18"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="2.2"
                         stroke-linecap="round"
                         stroke-linejoin="round"
                         aria-hidden="true">

                        <path d="M6 6l12 12M18 6L6 18"/>
                    </svg>

                    Tolak

                </button>

                <button type="submit"
                        name="keputusan"
                        value="setuju"
                        id="btnSetuju"
                        class="btn btn-primary"
                        disabled>

                    <svg viewBox="0 0 24 24"
                         width="18"
                         height="18"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="2.4"
                         stroke-linecap="round"
                         stroke-linejoin="round"
                         aria-hidden="true">

                        <path d="M5 12l5 5 9-10"/>
                    </svg>

                    Setujui Laporan

                </button>

            </div>

        </footer>

    @endif

</form>

<style>
    .rv-moda-tag {
        display: inline-flex;
        align-items: center;
        margin-top: 8px;
        padding: 4px 10px;
        border-radius: 6px;
        background: #eff6ff;
        color: #1d4ed8;
        font-size: 11px;
        font-weight: 700;
    }

    .rv-scope {
        padding: 20px 24px;
        border-bottom: 1px solid #e5e7eb;
        background: #f8fafc;
    }

    .rv-scope-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 12px;
    }

    .rv-scope-item {
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: flex-start;
        gap: 8px;
        min-width: 0;
        padding: 14px;
        border: 1px solid #e2e8f0;
        border-radius: 9px;
        background: #ffffff;
    }

    .rv-scope-item > span {
        font-size: 11px;
        font-weight: 600;
        color: #64748b;
    }

    .rv-scope-item > strong {
        font-size: 14px;
        font-weight: 700;
        color: #1e293b;
        line-height: 1.5;
        overflow-wrap: anywhere;
    }

    .rv-scope-item .pm-status {
        white-space: normal;
        line-height: 1.5;
    }

    .rv-scope-info {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        margin-top: 14px;
        padding: 12px 14px;
        border: 1px solid #dbeafe;
        border-radius: 8px;
        background: #eff6ff;
        color: #1e40af;
    }

    .rv-scope-info svg {
        flex-shrink: 0;
        margin-top: 1px;
    }

    .rv-scope-info p {
        margin: 0;
        font-size: 12px;
        line-height: 1.7;
    }

    .rv-result-info {
        margin-top: 12px;
        font-size: 12px;
        color: #64748b;
        line-height: 1.7;
    }

    @media (max-width: 1100px) {
        .rv-scope-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 576px) {
        .rv-scope {
            padding: 14px;
        }

        .rv-scope-grid {
            grid-template-columns: 1fr;
            gap: 8px;
        }

        .rv-scope-item {
            padding: 12px;
        }

        .rv-scope-info {
            padding: 10px;
        }
    }
</style>

@endsection

<style>
/* FIX_CATATAN_MODA_COMPACT */

.rv-result .rv-note,
.rv-note {
    min-height: 0 !important;
    height: auto !important;
    padding: 8px 12px !important;
    margin: 6px 0 0 !important;
    line-height: 1.5 !important;
    text-align: left !important;
    text-indent: 0 !important;
    white-space: pre-wrap !important;
    overflow-wrap: anywhere;
    box-sizing: border-box;
    font-size: 12px;
}
</style>
