
@extends('layouts.app')

@section('title', 'Detail Data Wilayah')
@section('heading', 'Detail Data Wilayah')

@section('content')

@php
    $isi = $rute ?? $pemda;
    $user = auth()->user();

    $statusUtama = $statusTampilan;

    $fmtJumlah = function ($nilai) {
        if ($nilai === null || $nilai === '') {
            return '-';
        }

        return rtrim(
            rtrim(
                number_format((float) $nilai, 2, ',', '.'),
                '0'
            ),
            ','
        );
    };

    $komPerTujuan = $rute
        ? $rute->detailKomoditasTujuan
            ->groupBy('id_kab_kota_tujuan')
        : collect();

    $detailPerTujuan = $rute
        ? $rute->detailTujuan
            ->keyBy('id_kab_kota_tujuan')
        : collect();

    $chrPerModa = $chrAktif
        ->keyBy('id_rute_subsidi_moda');

    $ikonModa = [
        'darat' => '
            <rect x="2" y="5" width="13" height="12" rx="1"/>
            <path d="M15 9h4l3 4v4h-7"/>
            <circle cx="6" cy="18" r="2"/>
            <circle cx="18" cy="18" r="2"/>
        ',

        'laut' => '
            <path d="M12 3v5M8 5h8M5 13V8h14v5"/>
            <path d="M2 15l10-5 10 5-3 5H5z"/>
        ',

        'udara' => '
            <path d="M12 3v18M3 13l9-5 9 5M8 21l4-3 4 3"/>
        ',

        'kereta-api' => '
            <rect x="5" y="3" width="14" height="15" rx="4"/>
            <path d="M5 11h14M12 3v8M8 18l-3 4M16 18l3 4"/>
            <path d="M9 15h.01M15 15h.01"/>
        ',
    ];

    $renderIkonModa = static function ($nama) use ($ikonModa) {
        $slug = \Illuminate\Support\Str::slug(
            (string) $nama
        );

        $path = $ikonModa[$slug] ?? null;

        if (!$path) {
            return '';
        }

        return '<svg
            viewBox="0 0 24 24"
            fill="none"
            stroke="currentColor"
            stroke-width="1.8"
            stroke-linecap="round"
            stroke-linejoin="round"
            aria-hidden="true"
            focusable="false"
            class="dw-moda-icon"
        >' . $path . '</svg>';
    };

    $jumlahModaTampil = $jumlahModa;

    if (
        $rute &&
        !$rute->is_multimoda &&
        $jumlahModa === 0 &&
        $rute->id_moda
    ) {
        $jumlahModaTampil = 1;
    }

    $jumlahTujuanTampil = $rute
        ? (
            $jumlahTujuan > 0
                ? $jumlahTujuan
                : $rute->tujuan->count()
        )
        : 0;
@endphp

<style>
    .dw-summary {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 12px;
        margin: 18px 0;
    }

    .dw-stat {
        border: 1px solid var(--border, #e2e8f0);
        border-radius: 10px;
        padding: 16px;
        min-width: 0;
    }

    .dw-stat-label {
        display: block;
        font-size: .78rem;
        opacity: .75;
        margin-bottom: 6px;
    }

    .dw-stat-value {
        display: block;
        font-size: 1.65rem;
        font-weight: 700;
        line-height: 1.2;
    }

    .dw-moda-tags {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
        align-items: center;
    }

    .dw-moda-tag {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        border: 1px solid var(--border, #dbe3e8);
        border-radius: 6px;
        padding: 5px 9px;
        font-size: .78rem;
        font-weight: 600;
        line-height: 1.4;
    }

    .dw-moda-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 14px;
    }

    .dw-moda-card {
        border: 1px solid var(--border, #e2e8f0);
        border-radius: 10px;
        padding: 16px;
        min-width: 0;
    }

    .dw-moda-head {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 10px;
        margin-bottom: 12px;
    }

    .dw-moda-title {
        font-size: 1rem;
        font-weight: 700;
        margin: 0;
    }

    .dw-moda-cycle {
        display: block;
        font-size: .76rem;
        opacity: .7;
        margin-top: 4px;
    }

    .dw-moda-label {
        display: block;
        font-size: .75rem;
        font-weight: 600;
        opacity: .75;
        margin-bottom: 6px;
    }

    .dw-target-list {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
        margin-bottom: 12px;
    }

    .dw-chr-area {
        border-top: 1px solid var(--border, #e2e8f0);
        padding-top: 12px;
        margin-top: 12px;
    }

    .dw-doc-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
        padding: 10px 0;
        border-bottom: 1px solid var(--border, #e2e8f0);
    }

    .dw-doc-item:last-child {
        border-bottom: 0;
        padding-bottom: 0;
    }

    .dw-doc-info {
        flex: 1;
        min-width: 0;
        overflow-wrap: anywhere;
    }

    .dw-doc-info strong {
        display: block;
        font-size: .85rem;
    }

    .dw-doc-info small {
        display: block;
        margin-top: 4px;
        font-size: .75rem;
        opacity: .75;
    }

    .dw-doc-actions {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
    }

    .dw-srt {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 14px;
        border: 1px solid var(--border, #e2e8f0);
        border-radius: 10px;
        padding: 16px;
    }

    .dw-srt-info {
        flex: 1;
        min-width: 0;
        overflow-wrap: anywhere;
    }

    .dw-srt-info p {
        margin: 5px 0 0;
    }

    .dw-note {
        font-size: .8rem;
        line-height: 1.6;
        margin-top: 12px;
        opacity: .75;
    }

    .dw-history {
        margin-top: 16px;
    }

    .dw-history summary {
        cursor: pointer;
        font-weight: 600;
        padding: 12px 0;
    }

    .dw-history .table-box {
        margin-top: 10px;
    }

    .dw-status-parent {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
        margin-top: 12px;
        font-size: .82rem;
    }

    .dw-filename {
        overflow-wrap: anywhere;
        word-break: break-word;
    }

    @media (max-width: 768px) {
        .dw-summary {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .dw-moda-grid {
            grid-template-columns: 1fr;
        }

        .dw-stat {
            padding: 12px;
        }

        .dw-stat-value {
            font-size: 1.4rem;
        }
    }

    /* ==================================================
       TRANSPORTATION SVG ICONS
       ================================================== */

    .dw-moda-icon {
        width: 15px;
        height: 15px;
        flex: 0 0 auto;
        display: inline-block;
        vertical-align: middle;
    }

    .dw-moda-tag {
        white-space: nowrap;
    }

    .dw-moda-darat {
        --dw-moda-color: #1d4ed8;
        --dw-moda-bg: #eff6ff;
        --dw-moda-border: #bfdbfe;
    }

    .dw-moda-laut {
        --dw-moda-color: #0e7490;
        --dw-moda-bg: #ecfeff;
        --dw-moda-border: #a5f3fc;
    }

    .dw-moda-udara {
        --dw-moda-color: #7c3aed;
        --dw-moda-bg: #f5f3ff;
        --dw-moda-border: #ddd6fe;
    }

    .dw-moda-kereta-api {
        --dw-moda-color: #b45309;
        --dw-moda-bg: #fffbeb;
        --dw-moda-border: #fde68a;
    }

    .dw-moda-tag {
        color: var(--dw-moda-color, #475569);
        background: var(--dw-moda-bg, #f8fafc);
        border-color: var(--dw-moda-border, #e2e8f0);
    }

    .dw-moda-heading {
        display: flex;
        align-items: center;
        gap: 9px;
        line-height: 1.4;
    }

    .dw-moda-heading .dw-moda-icon {
        width: 34px;
        height: 34px;
        padding: 7px;
        box-sizing: border-box;
        border-radius: 8px;
        color: var(--dw-moda-color, #475569);
        background: var(--dw-moda-bg, #f8fafc);
        border: 1px solid var(--dw-moda-border, #e2e8f0);
    }


    /* =============================================
       DETAIL WILAYAH - SPACING REFINEMENT
       ============================================= */

    .detail-grid .dw-konektivitas {
        display: block;
        white-space: pre-line !important;
        text-align: left !important;
        text-indent: 0 !important;
        line-height: 1.65;
        margin: 5px 0 0 !important;
        padding: 0 !important;
        min-height: 0 !important;
        height: auto !important;
        overflow-wrap: anywhere;
    }

    /* =============================================
       RIWAYAT PENINJAUAN
       ============================================= */

    .dw-review-timeline {
        margin-top: 16px;
        margin-bottom: 0;
    }

    .dw-review-timeline > li {
        background: transparent !important;
        padding-top: 0 !important;
        padding-bottom: 18px !important;
        margin-top: 0 !important;
        margin-bottom: 0 !important;
        white-space: normal;
        min-height: 0 !important;
    }

    .dw-review-timeline > li:last-child {
        padding-bottom: 0 !important;
    }

    .dw-review-timeline > li > strong {
        display: block;
        line-height: 1.5;
        margin: 0 0 2px;
        font-size: .87rem;
    }

    .dw-review-timeline > li > span {
        display: block;
        line-height: 1.5;
        font-size: .8rem;
        margin: 0;
    }

    .dw-review-timeline > li > .rv-note {
        display: block;
        white-space: pre-wrap !important;
        text-indent: 0 !important;
        text-align: left !important;
        overflow-wrap: anywhere;
        min-height: 0 !important;
        height: auto !important;
        margin: 7px 0 !important;
        padding: 8px 12px !important;
        line-height: 1.55;
        font-size: .8rem;
        font-weight: 400;
        color: #334155;
        background: #f8fafc !important;
        border: 1px solid #e2e8f0 !important;
        border-left: 2px solid #94a3b8 !important;
        border-radius: 5px;
    }

    .dw-review-timeline > li > small {
        display: block;
        margin-top: 5px;
        margin-bottom: 0;
        line-height: 1.5;
        font-size: .73rem;
        color: #64748b;
    }



    /* ==================================================
       DETAIL DATA WILAYAH - CLEAN WORKSPACE
       ================================================== */

    .dw-info-grid {
        column-gap: 28px !important;
        row-gap: 20px !important;
        align-items: start;
    }

    .dw-info-grid > div {
        min-width: 0;
    }

    .dw-info-grid dt {
        margin-bottom: 7px !important;
        font-size: .72rem;
        font-weight: 600;
        letter-spacing: .025em;
        line-height: 1.5;
    }

    .dw-info-grid dd {
        margin: 0 !important;
        line-height: 1.65;
        min-height: 0;
        overflow-wrap: anywhere;
    }

    .dw-info-grid .plain-list {
        margin: 0;
        padding-left: 18px;
    }

    .dw-info-grid .plain-list li {
        padding: 0;
        margin-bottom: 3px;
    }

    /* ==================================================
       RINGKASAN STATISTIK
       ================================================== */

    .dw-summary {
        gap: 12px;
        margin: 18px 0 22px;
    }

    .dw-stat {
        position: relative;
        padding: 15px 16px;
        border-radius: 9px;
        border-color: var(--border, #e2e8f0);
        background: #f8fafc;
    }

    .dw-stat-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 30px;
        height: 30px;
        border: 1px solid #dce5ed;
        border-radius: 7px;
        background: #fff;
        color: #0f766e;
        margin-bottom: 10px;
    }

    .dw-stat-icon svg {
        width: 17px;
        height: 17px;
    }

    .dw-stat-label {
        font-size: .76rem;
        color: #64748b;
        font-weight: 500;
        opacity: 1;
        margin: 0 0 5px;
    }

    .dw-stat-value {
        font-size: 1.6rem;
        color: #0f172a;
        font-weight: 700;
        font-variant-numeric: tabular-nums;
    }

    /* ==================================================
       DAFTAR TUJUAN KONEKTIVITAS
       ================================================== */

    .detail-grid .dw-konektivitas {
        white-space: normal !important;
        padding: 0 !important;
        margin: 0 !important;
        text-indent: 0 !important;
        min-height: 0 !important;
        height: auto !important;
    }

    .dw-destination-list {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 7px;
    }

    .dw-destination-item {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 5px 9px;
        border: 1px solid #e2e8f0;
        border-radius: 6px;
        background: #f8fafc;
        color: #334155;
        font-size: .78rem;
        font-weight: 500;
        line-height: 1.4;
        max-width: 100%;
    }

    .dw-destination-item svg {
        width: 14px;
        height: 14px;
        color: #64748b;
        flex: 0 0 auto;
    }

    .dw-preserve-text {
        white-space: pre-line;
        overflow-wrap: anywhere;
    }

    /* ==================================================
       LAYOUT DOKUMEN DAN SIDEBAR RIWAYAT
       ================================================== */

    .dw-workspace-layout {
        display: grid;
        grid-template-columns:
            minmax(0, 1.8fr) minmax(300px, 1fr);
        align-items: start;
        gap: 16px;
        margin-bottom: 20px;
    }

    .dw-workspace-layout.dw-workspace-single {
        grid-template-columns: minmax(0, 1fr);
    }

    .dw-workspace-main {
        display: flex;
        flex-direction: column;
        gap: 16px;
        min-width: 0;
    }

    .dw-workspace-sidebar {
        min-width: 0;
    }

    .dw-workspace-main > .box,
    .dw-workspace-sidebar > .box {
        margin: 0 !important;
        min-width: 0;
        max-width: 100%;
    }

    .dw-workspace-main > .box {
        padding: 18px;
    }

    .dw-workspace-main .box-head {
        margin-bottom: 14px;
    }

    .dw-workspace-main .box-head h2 {
        font-size: 1rem;
        line-height: 1.45;
    }

    .dw-workspace-main .box-head p {
        font-size: .77rem;
        line-height: 1.6;
    }

    .dw-workspace-main .table-box {
        overflow-x: auto;
        max-width: 100%;
    }

    .dw-workspace-main .table {
        width: 100%;
    }

    /* ==================================================
       KARTU MODA DAN CHR
       ================================================== */

    .dw-workspace-main .dw-moda-grid {
        grid-template-columns: minmax(0, 1fr);
        gap: 12px;
    }

    .dw-moda-card {
        padding: 15px;
        background: #fff;
        border-color: #dfe6ee;
        border-radius: 9px;
        overflow-wrap: anywhere;
    }

    .dw-moda-head {
        gap: 8px;
        align-items: flex-start;
        margin-bottom: 13px;
    }

    .dw-moda-heading {
        font-size: .95rem;
    }

    .dw-moda-heading .dw-moda-icon {
        width: 32px;
        height: 32px;
        padding: 6px;
    }

    .dw-moda-cycle {
        padding-left: 41px;
        margin-top: 2px;
        color: #64748b;
        opacity: 1;
    }

    .dw-moda-label {
        color: #64748b;
        opacity: 1;
        font-size: .73rem;
        font-weight: 600;
    }

    .dw-target-list {
        gap: 5px;
        margin-bottom: 10px;
    }

    .dw-chr-area {
        padding-top: 12px;
        margin-top: 12px;
    }

    .dw-chr-area > .acts {
        gap: 6px;
        flex-wrap: wrap;
        overflow-wrap: anywhere;
    }

    .dw-doc-item {
        padding: 10px 0;
        gap: 8px;
    }

    .dw-doc-info {
        min-width: 0;
    }

    .dw-doc-info strong {
        font-size: .8rem;
        line-height: 1.5;
    }

    .dw-doc-info small {
        margin-top: 3px;
        font-size: .73rem;
        line-height: 1.5;
        color: #64748b;
        opacity: 1;
    }

    .dw-doc-actions {
        gap: 6px;
    }

    .dw-doc-actions .btn,
    .dw-doc-actions .sr-lihat {
        font-size: .75rem;
        white-space: nowrap;
    }

    .dw-note {
        font-size: .76rem;
        line-height: 1.65;
        color: #64748b;
        opacity: 1;
        margin-top: 10px;
        margin-bottom: 0;
        overflow-wrap: anywhere;
    }

    /* ==================================================
       RIWAYAT CHR DAN SNAPSHOT
       ================================================== */

    .dw-history-section .dw-history {
        margin: 0;
    }

    .dw-history-section .dw-history summary {
        font-size: .86rem;
        padding: 0;
        line-height: 1.5;
    }

    .dw-history-section .dw-history[open] summary {
        padding-bottom: 10px;
    }

    .dw-workspace-main .dw-history[data-chr-id] {
        border: 1px solid #e2e8f0;
        border-radius: 7px;
        margin: 8px 0 !important;
        padding: 0 12px;
    }

    .dw-workspace-main .dw-history[data-chr-id] summary {
        font-size: .79rem;
        line-height: 1.65;
        padding: 11px 0;
        overflow-wrap: anywhere;
    }

    .dw-workspace-main .dw-history[data-chr-id][open] summary {
        border-bottom: 1px solid #e2e8f0;
    }

    .dw-empty-inline {
        display: flex;
        gap: 10px;
        align-items: flex-start;
    }

    .dw-empty-inline > svg {
        width: 20px;
        height: 20px;
        flex: 0 0 auto;
        color: #64748b;
        margin-top: 1px;
    }

    .dw-empty-inline strong {
        font-size: .85rem;
        line-height: 1.5;
    }

    .dw-empty-inline p {
        margin: 5px 0 0;
        font-size: .77rem;
        line-height: 1.5;
        color: #64748b;
    }

    /* ==================================================
       SIDEBAR RIWAYAT PENINJAUAN
       ================================================== */

    .dw-review-panel {
        padding: 18px !important;
        min-width: 0;
    }

    .dw-section-title {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: .98rem !important;
        line-height: 1.5;
        margin: 0;
    }

    .dw-section-title svg {
        width: 18px;
        height: 18px;
        flex: 0 0 auto;
        color: #64748b;
    }

    .dw-review-panel .box-head {
        padding-bottom: 12px;
        margin-bottom: 15px;
        border-bottom: 1px solid #e2e8f0;
    }

    .dw-review-panel .box-head .muted {
        font-size: .75rem;
        margin-top: 5px;
    }

    .dw-review-panel .rv-timeline {
        margin: 0 !important;
        padding-top: 0 !important;
        padding-bottom: 0 !important;
    }

    .dw-review-panel .rv-timeline > li {
        background: transparent !important;
        margin-top: 0 !important;
        margin-bottom: 0 !important;
        padding-top: 0 !important;
        padding-bottom: 20px !important;
        min-height: 0 !important;
        white-space: normal !important;
        overflow-wrap: anywhere;
    }

    .dw-review-panel .rv-timeline > li:last-child {
        padding-bottom: 0 !important;
    }

    .dw-review-panel .rv-timeline > li > strong {
        display: block;
        font-size: .82rem;
        line-height: 1.55;
        font-weight: 600;
        margin-bottom: 3px;
    }

    .dw-review-panel .rv-timeline > li > span {
        display: block;
        font-size: .76rem;
        line-height: 1.5;
        color: #64748b;
    }

    .dw-review-panel .rv-note {
        white-space: pre-wrap !important;
        text-align: left !important;
        text-indent: 0 !important;
        background: #f8fafc !important;
        border: 1px solid #e2e8f0 !important;
        border-left: 2px solid #94a3b8 !important;
        border-radius: 5px;
        color: #334155;
        padding: 8px 10px !important;
        margin: 7px 0 !important;
        font-size: .76rem;
        line-height: 1.6;
        height: auto !important;
        min-height: 0 !important;
        overflow-wrap: anywhere;
    }

    .dw-review-panel .rv-timeline > li > small {
        font-size: .7rem;
        line-height: 1.5;
        color: #64748b;
        margin-top: 5px;
    }

    /* ==================================================
       RESPONSIVE LAYOUT
       ================================================== */

    @media (min-width: 1650px) {
        .dw-workspace-main .dw-moda-grid {
            grid-template-columns: repeat(
                2, minmax(0, 1fr)
            );
        }
    }

    @media (max-width: 1150px) {
        .dw-workspace-layout {
            grid-template-columns: minmax(0, 1fr);
        }

        .dw-workspace-main .dw-moda-grid {
            grid-template-columns: repeat(
                2, minmax(0, 1fr)
            );
        }
    }

    @media (max-width: 768px) {
        .dw-info-grid {
            grid-template-columns: minmax(0, 1fr) !important;
            gap: 16px !important;
        }

        .dw-info-grid > .span-2 {
            grid-column: auto !important;
        }

        .dw-summary {
            grid-template-columns: repeat(
                2, minmax(0, 1fr)
            );
            gap: 8px;
        }

        .dw-stat {
            padding: 12px;
        }

        .dw-stat-value {
            font-size: 1.4rem;
        }

        .dw-workspace-layout,
        .dw-workspace-main {
            gap: 12px;
        }

        .dw-workspace-main .dw-moda-grid {
            grid-template-columns: minmax(0, 1fr);
        }

        .dw-workspace-main > .box,
        .dw-review-panel {
            padding: 14px !important;
        }

        .dw-destination-list {
            gap: 5px;
        }

        .dw-destination-item {
            font-size: .74rem;
        }

        .dw-moda-card {
            padding: 12px;
        }
    }


    /* =============================================
       DETAIL WILAYAH - FINAL LAYOUT
       ============================================= */

    /* Ringkasan lebih compact */

    .dw-summary {
        gap: 10px;
        margin: 16px 0 20px;
    }

    .dw-stat {
        position: relative;
        padding: 14px 15px;
        min-height: 0;
    }

    .dw-stat-icon {
        position: absolute;
        top: 13px;
        right: 13px;
        width: 30px;
        height: 30px;
        margin: 0;
    }

    .dw-stat-label {
        padding-right: 32px;
        margin-bottom: 7px;
    }

    .dw-stat-value {
        font-size: 1.6rem;
        line-height: 1.2;
    }

    /* Jarak antar section konsisten */

    .dw-active-chr,
    .dw-history-zone {
        margin-top: 16px;
        margin-bottom: 16px;
    }

    /* =============================================
       CHR AKTIF - FULL WIDTH, DUA KOLOM
       ============================================= */

    .dw-active-chr .dw-moda-grid {
        display: grid;
        grid-template-columns:
            repeat(2, minmax(0, 1fr));
        gap: 14px;
        align-items: stretch;
    }

    .dw-active-chr .dw-moda-card {
        display: flex;
        flex-direction: column;
        padding: 16px;
        border: 1px solid #dce5ed;
        border-radius: 9px;
        background: #fff;
        min-width: 0;
    }

    .dw-active-chr .dw-moda-head {
        margin-bottom: 12px;
        align-items: flex-start;
        gap: 8px;
    }

    .dw-active-chr .dw-moda-heading {
        font-size: 1rem;
        font-weight: 650;
    }

    .dw-active-chr .dw-moda-cycle {
        margin-top: 3px;
        font-size: .75rem;
    }

    .dw-active-chr .dw-target-list {
        margin-bottom: 8px;
        gap: 5px;
    }

    .dw-active-chr .dw-chr-area {
        margin-top: auto;
        padding-top: 12px;
    }

    .dw-active-chr .dw-chr-area > .acts {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 6px;
    }

    .dw-active-chr .dw-doc-info {
        flex: 1 1 180px;
        min-width: 0;
    }

    .dw-active-chr .dw-doc-info small {
        overflow-wrap: anywhere;
        line-height: 1.5;
    }

    .dw-active-chr .dw-doc-actions {
        flex-shrink: 0;
    }

    /* =============================================
       RIWAYAT HISTORIS - DUA KOLOM
       ============================================= */

    .dw-history-zone {
        display: grid;
        grid-template-columns:
            minmax(0, 1.65fr) minmax(0, 1fr);
        align-items: start;
        gap: 16px;
    }

    .dw-history-zone.dw-workspace-single {
        grid-template-columns: minmax(0, 1fr);
    }

    .dw-history-zone > .dw-workspace-main {
        display: flex;
        flex-direction: column;
        gap: 14px;
        min-width: 0;
    }

    .dw-history-zone .box {
        min-width: 0;
        margin: 0 !important;
    }

    .dw-history-zone .dw-history-section {
        padding: 18px;
    }

    .dw-history-zone .dw-history-section summary {
        font-size: .88rem;
        line-height: 1.5;
        font-weight: 650;
    }

    .dw-history-zone .dw-history[data-chr-id] {
        border: 1px solid #e2e8f0;
        border-radius: 7px;
        padding: 0 12px;
        margin: 8px 0 !important;
        transition: background .15s ease;
    }

    .dw-history-zone .dw-history[data-chr-id]:hover {
        background: #f8fafc;
    }

    /* =============================================
       TIMELINE COMPACT DENGAN SCROLL INTERNAL
       ============================================= */

    .dw-history-zone .dw-review-panel {
        padding: 16px !important;
    }

    .dw-timeline-count {
        font-size: .76rem;
        color: #64748b;
        margin: 6px 0 0;
        line-height: 1.5;
    }

    .dw-history-zone .dw-review-panel .box-head {
        margin-bottom: 12px;
        padding-bottom: 10px;
        border-bottom: 1px solid #e2e8f0;
    }

    .dw-history-zone .dw-review-panel .rv-timeline {
        max-height: 440px;
        overflow-y: auto;
        overflow-x: hidden;
        padding-top: 3px !important;
        padding-right: 10px !important;
        padding-bottom: 5px !important;
        scrollbar-width: thin;
        scrollbar-color: #cbd5e1 transparent;
        overscroll-behavior-y: auto;
    }

    .dw-history-zone .rv-timeline::-webkit-scrollbar {
        width: 5px;
    }

    .dw-history-zone .rv-timeline::-webkit-scrollbar-thumb {
        background: #cbd5e1;
        border-radius: 8px;
    }

    .dw-history-zone .rv-timeline > li {
        padding-bottom: 16px !important;
        background: transparent !important;
    }

    .dw-history-zone .rv-timeline > li:last-child {
        padding-bottom: 0 !important;
    }

    .dw-history-zone .rv-timeline > li > strong {
        font-size: .8rem;
        line-height: 1.5;
    }

    .dw-history-zone .rv-timeline > li > span {
        font-size: .75rem;
        line-height: 1.5;
    }

    .dw-history-zone .rv-note {
        margin: 6px 0 !important;
        padding: 7px 9px !important;
        background: #f8fafc !important;
        border: 1px solid #e2e8f0 !important;
        border-left: 2px solid #cbd5e1 !important;
        border-radius: 4px;
        white-space: pre-wrap !important;
        font-size: .76rem;
        line-height: 1.55;
        overflow-wrap: anywhere;
    }

    /* =============================================
       RESPONSIVE
       ============================================= */

    @media (max-width: 1150px) {

        .dw-history-zone {
            grid-template-columns:
                minmax(0, 1fr);
        }

    }

    @media (max-width: 900px) {

        .dw-active-chr .dw-moda-grid {
            grid-template-columns:
                minmax(0, 1fr);
        }

    }

    @media (max-width: 768px) {

        .dw-summary {
            grid-template-columns:
                repeat(2, minmax(0, 1fr));
        }

        .dw-stat {
            padding: 12px;
        }

        .dw-stat-icon {
            top: 10px;
            right: 10px;
            width: 25px;
            height: 25px;
        }

        .dw-stat-icon svg {
            width: 14px;
            height: 14px;
        }

        .dw-stat-value {
            font-size: 1.35rem;
        }

        .dw-active-chr .dw-moda-card {
            padding: 12px;
        }

        .dw-history-zone {
            gap: 12px;
        }

        .dw-history-zone .dw-review-panel .rv-timeline {
            max-height: 360px;
        }

    }


    /* =============================================
       ADAPTIVE CHR MODA GRID
       ============================================= */

    .dw-active-chr .dw-moda-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 14px;
        align-items: stretch;
    }

    /* Satu moda menggunakan seluruh lebar */

    .dw-active-chr .dw-moda-grid > .dw-moda-card:only-child {
        grid-column: 1 / -1;
    }

    /* Moda ganjil terakhir menggunakan seluruh lebar */

    .dw-active-chr .dw-moda-grid > .dw-moda-card:last-child:nth-child(odd) {
        grid-column: 1 / -1;
    }

    .dw-active-chr .dw-moda-card {
        width: 100%;
        min-width: 0;
        box-sizing: border-box;
    }

    /* Dokumen tetap proporsional */

    .dw-active-chr .dw-doc-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
    }

    .dw-active-chr .dw-doc-info {
        flex: 1 1 180px;
        min-width: 0;
        overflow-wrap: anywhere;
    }

    .dw-active-chr .dw-doc-actions {
        flex: 0 0 auto;
    }

    /* Responsive */

    @media (max-width: 900px) {

        .dw-active-chr .dw-moda-grid {
            grid-template-columns: minmax(0, 1fr);
        }

    }


    /* =============================================
       DYNAMIC HISTORY HEIGHT
       ============================================= */

    /* Tinggi grid mengikuti isi kolom kiri */

    .dw-history-zone {
        align-items: stretch;
    }

    .dw-history-zone > .dw-workspace-main {
        min-width: 0;
        align-self: start;
    }

    /* Sidebar tidak menentukan tinggi grid */

    .dw-history-zone > .dw-workspace-sidebar {
        position: relative;
        align-self: stretch;
        min-width: 0;
        min-height: 0;
    }

    /* Panel kanan mengikuti tinggi kolom kiri */

    .dw-history-zone .dw-workspace-sidebar > .dw-review-panel {
        position: absolute;
        inset: 0;

        display: flex;
        flex-direction: column;

        width: 100%;
        height: auto !important;

        min-width: 0;
        min-height: 0 !important;
        max-height: none !important;

        box-sizing: border-box;
        overflow: hidden;

        margin: 0 !important;
        padding: 16px !important;
    }

    /* Judul tetap terlihat saat timeline discroll */

    .dw-history-zone .dw-review-panel > .box-head {
        flex: 0 0 auto;

        margin-bottom: 12px;
        padding-bottom: 10px;

        border-bottom: 1px solid #e2e8f0;
    }

    /* Timeline mengisi ruang yang tersisa */

    .dw-history-zone .dw-review-panel > .rv-timeline {
        flex: 1 1 0;

        height: auto !important;
        min-height: 0 !important;
        max-height: none !important;

        overflow-y: auto;
        overflow-x: hidden;

        margin: 0 !important;
        padding-top: 4px !important;
        padding-right: 10px !important;
        padding-bottom: 5px !important;

        scrollbar-width: thin;
        scrollbar-color: #cbd5e1 transparent;
    }

    .dw-history-zone .dw-review-panel > .empty-note {
        flex: 1 1 auto;
        min-height: 0;
        overflow-y: auto;
    }

    /* Hindari panel terlalu pendek saat semua
       riwayat historis dalam kondisi tertutup */

    @media (min-width: 1151px) {

        .dw-history-zone {
            min-height: 240px;
        }

    }

    /* Scrollbar minimalis */

    .dw-history-zone .rv-timeline::-webkit-scrollbar {
        width: 5px;
    }

    .dw-history-zone .rv-timeline::-webkit-scrollbar-track {
        background: transparent;
    }

    .dw-history-zone .rv-timeline::-webkit-scrollbar-thumb {
        background: #cbd5e1;
        border-radius: 8px;
    }

    /* =============================================
       RESPONSIVE - LAYAR KECIL
       ============================================= */

    @media (max-width: 1150px) {

        .dw-history-zone {
            grid-template-columns: minmax(0, 1fr);
            min-height: 0;
            align-items: start;
        }

        .dw-history-zone > .dw-workspace-sidebar {
            position: static;
            align-self: auto;
        }

        .dw-history-zone .dw-workspace-sidebar > .dw-review-panel {
            position: static;
            inset: auto;
            height: auto !important;
            overflow: visible;
        }

        .dw-history-zone .dw-review-panel > .rv-timeline {
            flex: 0 1 auto;
            height: auto !important;
            max-height: 440px !important;
            overflow-y: auto;
        }

    }

    @media (max-width: 768px) {

        .dw-history-zone .dw-review-panel > .rv-timeline {
            max-height: 360px !important;
        }

        .dw-history-zone .dw-workspace-sidebar > .dw-review-panel {
            padding: 14px !important;
        }

    }


    /* =============================================
       COMPACT DOKUMEN PENGAJUAN
       ============================================= */

    .dw-pemda-doc-table {
        width: 100%;
        min-width: 760px;
        table-layout: fixed;
        border-collapse: collapse;
    }

    .dw-pemda-doc-table th,
    .dw-pemda-doc-table td {
        box-sizing: border-box;
        vertical-align: middle;
    }

    .dw-pemda-doc-table th {
        padding: 12px 14px;
        font-size: .72rem;
        white-space: nowrap;
    }

    .dw-pemda-doc-table td {
        padding: 12px 14px !important;
        font-size: .8rem;
        line-height: 1.5;
    }

    /* Jenis dokumen */

    .dw-pemda-doc-table th:nth-child(1),
    .dw-pemda-doc-table td:nth-child(1) {
        width: 19%;
    }

    /* Nomor surat */

    .dw-pemda-doc-table th:nth-child(2),
    .dw-pemda-doc-table td:nth-child(2) {
        width: 12%;
        overflow-wrap: anywhere;
    }

    /* Nama file */

    .dw-pemda-doc-table th:nth-child(3),
    .dw-pemda-doc-table td:nth-child(3) {
        width: auto;
        min-width: 0;
        overflow: hidden;
        white-space: nowrap;
        text-overflow: ellipsis;
    }

    .dw-pemda-filename {
        display: flex;
        align-items: center;
        gap: 7px;

        width: 100%;
        min-width: 0;

        color: #64748b;
        cursor: default;
    }

    .dw-pemda-filename > svg {
        width: 15px;
        height: 15px;
        flex-shrink: 0;
    }

    .dw-pemda-filename > span {
        display: block;
        flex: 1 1 auto;
        min-width: 0;

        overflow: hidden;
        white-space: nowrap;
        text-overflow: ellipsis;
    }

    /* Versi */

    .dw-pemda-doc-table th:nth-child(4),
    .dw-pemda-doc-table td:nth-child(4) {
        width: 60px;
        text-align: center;
    }

    /* Tanggal unggah */

    .dw-pemda-doc-table th:nth-child(5),
    .dw-pemda-doc-table td:nth-child(5) {
        width: 145px;
        white-space: nowrap;
        font-variant-numeric: tabular-nums;
    }

    /* Aksi */

    .dw-pemda-doc-table th:last-child,
    .dw-pemda-doc-table td:last-child {
        width: 140px;
        text-align: center;
        white-space: nowrap;
    }

    .dw-pemda-doc-table td:last-child > div,
    .dw-pemda-doc-table td:last-child > span {
        display: inline-flex !important;
        flex-direction: row !important;
        flex-wrap: nowrap !important;
        justify-content: center;
        align-items: center;
        gap: 6px;
        width: auto !important;
    }

    .dw-pemda-doc-table td:last-child a {
        display: inline-flex !important;
        align-items: center;
        justify-content: center;

        width: auto !important;
        min-width: 0 !important;

        height: 33px;
        min-height: 33px;

        padding: 0 11px !important;
        margin: 0 2px;

        font-size: .74rem;
        white-space: nowrap;
        vertical-align: middle;

        border-radius: 7px;
        box-sizing: border-box;
    }

    .dw-pemda-doc-table td:last-child a:last-of-type {
        background: #fff;
        border: 1px solid #d3deea;
        color: #475569;
    }

    .dw-pemda-doc-table td:last-child a:last-of-type:hover {
        background: #f1f5f9;
        color: #0f766e;
    }

    .dw-pemda-doc-table td:last-child a svg {
        display: block;
        width: 16px;
        height: 16px;
        flex-shrink: 0;
    }

    /* Responsif */

    @media (max-width: 768px) {

        .dw-pemda-doc-table {
            min-width: 740px;
        }

        .dw-pemda-doc-table th,
        .dw-pemda-doc-table td {
            padding: 10px !important;
        }

    }


    /* =============================================
       DOKUMEN AKSI SPACING FIX
       ============================================= */

    /* Padding sisi kiri tabel */

    .dw-pemda-doc-table th:first-child,
    .dw-pemda-doc-table td:first-child {
        padding-left: 16px !important;
    }

    /* Lebar kolom aksi yang proporsional */

    .dw-pemda-doc-table th:last-child,
    .dw-pemda-doc-table td:last-child {
        width: 166px !important;
        min-width: 166px;
        padding-left: 12px !important;
        padding-right: 16px !important;
        box-sizing: border-box;
        text-align: center;
        white-space: nowrap;
    }

    /* Wrapper tombol aksi */

    .dw-pemda-doc-table td:last-child > div,
    .dw-pemda-doc-table td:last-child > span {
        display: inline-flex !important;
        flex-direction: row !important;
        flex-wrap: nowrap !important;
        align-items: center;
        justify-content: center;
        gap: 8px !important;
        margin: 0 !important;
        padding: 0 !important;
        width: auto !important;
    }

    /* Ukuran tombol yang konsisten */

    .dw-pemda-doc-table td:last-child a {
        display: inline-flex !important;
        align-items: center;
        justify-content: center;

        height: 32px !important;
        min-height: 32px !important;
        min-width: 52px !important;

        padding: 0 10px !important;
        margin: 0 !important;

        flex-shrink: 0;
        white-space: nowrap;
        box-sizing: border-box;
        border-radius: 6px;
    }

    /* Jarak untuk tombol tanpa wrapper */

    .dw-pemda-doc-table td:last-child > a + a {
        margin-left: 6px !important;
    }

    /* Pertahankan ruang nama file */

    .dw-pemda-doc-table {
        width: 100%;
        min-width: 760px;
        table-layout: fixed;
    }

    @media (max-width: 768px) {

        .dw-pemda-doc-table th:last-child,
        .dw-pemda-doc-table td:last-child {
            padding-right: 16px !important;
            padding-left: 12px !important;
        }

    }


    /* =============================================
       PROFIL ADMINISTRASI WILAYAH FIX
       ============================================= */

    .dw-summary {
        display: grid !important;
        grid-template-columns:
            repeat(3, minmax(0, 1fr)) !important;
        gap: 12px !important;
        margin-top: 18px !important;
        margin-bottom: 20px !important;
    }

    .dw-summary > .dw-stat-redundant {
        display: none !important;
    }

    .dw-summary > .dw-stat {
        position: relative;
        min-width: 0;
        padding: 14px 16px !important;
        background: #f5f7fa;
        border: 1px solid #dce5ed;
        border-radius: 8px;
        box-shadow: none;
    }

    .dw-summary .dw-stat-label {
        font-size: .75rem;
        color: #64748b;
    }

    .dw-summary .dw-stat-value {
        font-size: 1.55rem;
        line-height: 1.2;
        font-weight: 700;
        font-variant-numeric: tabular-nums;
    }

    /* Grid utama */

    .dw-profile-grid {
        display: grid !important;

        grid-template-columns:
            minmax(0, 1fr) minmax(0, 1fr) !important;

        grid-template-areas:
            "daerah transportasi"
            "keterangan moda"
            "potensi tujuan"
            "sektor tujuan"
            "tanggal petugas";

        column-gap: 28px !important;
        row-gap: 16px !important;

        align-items: start;
        margin: 0 !important;
        padding-top: 18px !important;

        border-top: 1px solid #e2e8f0;
    }

    /* Judul kelompok informasi */

    .dw-profile-grid::before,
    .dw-profile-grid::after {
        display: block;
        padding-bottom: 10px;
        font-size: .9rem;
        font-weight: 650;
        color: #0f172a;
        border-bottom: 1px solid #e2e8f0;
    }

    .dw-profile-grid::before {
        content: "Informasi Daerah";
        grid-area: daerah;
    }

    .dw-profile-grid::after {
        content: "Konektivitas Transportasi";
        grid-area: transportasi;
    }

    .dw-profile-grid > div {
        min-width: 0;
        margin: 0 !important;
        padding: 0;
    }

    /* Posisi kelompok tidak bergantung urutan HTML */

    .dw-profile-grid > .dw-profile-description {
        grid-area: keterangan !important;
    }

    .dw-profile-grid > .dw-profile-modes {
        grid-area: moda !important;
    }

    .dw-profile-grid > .dw-profile-potential {
        grid-area: potensi !important;
    }

    .dw-profile-grid > .dw-profile-sectors {
        grid-area: sektor !important;
    }

    .dw-profile-grid > .dw-profile-destinations {
        grid-area: tujuan !important;
    }

    .dw-profile-grid > .dw-profile-date {
        grid-area: tanggal !important;
    }

    .dw-profile-grid > .dw-profile-officer {
        grid-area: petugas !important;
    }

    /* Label dan nilai informasi */

    .dw-profile-grid dt {
        margin: 0 0 7px !important;
        font-size: .72rem !important;
        font-weight: 600;
        color: #64748b;
        letter-spacing: .01em;
    }

    .dw-profile-grid dd {
        margin: 0 !important;
        font-size: .88rem;
        line-height: 1.7;
        color: #0f172a;
        overflow-wrap: anywhere;
    }

    .dw-profile-grid .plain-list {
        margin: 0;
        padding-left: 18px;
        line-height: 1.8;
    }

    .dw-profile-grid .dw-moda-tags {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
    }

    /* Daerah tujuan */

    .dw-profile-grid .dw-konektivitas {
        white-space: normal;
        overflow-wrap: anywhere;
    }

    /* Informasi administrasi bagian bawah */

    .dw-profile-grid > .dw-profile-date,
    .dw-profile-grid > .dw-profile-officer {
        align-self: stretch;

        margin-top: 3px !important;
        padding: 13px 15px !important;

        background: #f5f7fa;
        border: 1px solid #e2e8f0;
        border-radius: 7px;
    }

    .dw-profile-date dd,
    .dw-profile-officer dd {
        font-weight: 500;
    }

    /* Responsive */

    @media (max-width: 768px) {

        .dw-summary {
            gap: 8px !important;
        }

        .dw-summary > .dw-stat {
            padding: 12px 10px !important;
        }

        .dw-summary .dw-stat-value {
            font-size: 1.3rem;
        }

        .dw-profile-grid {

            grid-template-columns:
                minmax(0, 1fr) !important;

            grid-template-areas:
                "daerah"
                "keterangan"
                "potensi"
                "sektor"
                "transportasi"
                "moda"
                "tujuan"
                "tanggal"
                "petugas";

            row-gap: 14px !important;
        }

        .dw-profile-grid::after {
            margin-top: 8px;
        }
    }

    @media (max-width: 480px) {

        .dw-summary {
            grid-template-columns:
                minmax(0, 1fr) !important;
        }
    }


/* IAS FIX HEADER BADGE ALIGNMENT */

.acts {
    display: flex !important;
    align-items: center !important;
    justify-content: flex-end;
    flex-wrap: wrap;
    gap: 8px !important;
}

.acts > .tag,
.acts > .badge {
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    align-self: center !important;
    box-sizing: border-box !important;
    height: 28px !important;
    padding: 0 12px !important;
    margin: 0 !important;
    border-radius: 6px !important;
    font-size: 12px !important;
    font-weight: 600 !important;
    line-height: 1 !important;
    white-space: nowrap;
}

/* END IAS FIX HEADER BADGE ALIGNMENT */



/* DW_SRT_TIMELINE_LAYOUT_V1 */

.dw-srt-compact {
    min-width: 0;
    margin-bottom: 0;
}

.dw-srt-compact .box-head {
    margin-bottom: 14px;
}

.dw-srt-compact .table-box {
    max-width: 100%;
    overflow-x: auto;
}

/* Container dua kolom */

div:has(> aside > .dw-review-panel) {
    align-items: stretch !important;
}

/* Sidebar mengikuti tinggi kolom kiri */

aside:has(> .dw-review-panel) {
    display: flex !important;
    flex-direction: column;
    align-self: stretch !important;
    height: auto !important;
    max-height: none !important;
    min-width: 0;
}

/* Panel riwayat mengisi sidebar */

.dw-review-panel {
    display: flex !important;
    flex-direction: column;
    flex: 1 1 auto;
    height: auto !important;
    max-height: none !important;
    min-height: 0 !important;
    margin-bottom: 0 !important;
    box-sizing: border-box;
}

/* Hilangkan batas tinggi lama pada timeline */

.dw-review-panel .dw-review-timeline {
    max-height: none !important;
    height: auto !important;
    min-height: 0 !important;
    overflow-y: auto;
    flex: 1 1 auto;
}

/* Responsif */

@media (max-width: 900px) {

    aside:has(> .dw-review-panel) {
        height: auto !important;
    }

    .dw-review-panel .dw-review-timeline {
        max-height: 480px !important;
    }
}

</style>


{{-- ========================================================= --}}
{{-- INFORMASI REVISI INTRAM --}}
{{-- ========================================================= --}}

@foreach ($revisiLaporan as $pr)

    <div class="alert alert-revisi" role="status">

        <div>
            <strong>
                INTRAM meminta penambahan moda
                {{ $pr->nama_moda }}
            </strong>

            @if ($pr->revisi_multimoda)
                <p>
                    Tujuan:
                    <strong>
                        {{ $pr->tujuan?->kabKota?->nama_kab_kota
                            ?? $pr->nama_tujuan }}
                    </strong>
                </p>
            @endif

            @if ($pr->catatan)
                <p>{{ $pr->catatan }}</p>
            @endif

            <small>
                Laporan {{ $rute?->nomor_laporan ?? '-' }}.
                Diminta
                {{ \App\Support\Tanggal::panjang($pr->created_at) }}.
            </small>

            @if ($pr->revisi_multimoda)
                <p class="dw-note">
                    Penambahan moda dilakukan pada laporan
                    yang sama. Moda lain yang tidak terdampak
                    tidak perlu diajukan ulang.
                </p>
            @endif
        </div>

        @if (
            $pemda->milikUser($user) &&
            $user->bisa('pemda.unggah')
        )
            <a
                class="btn btn-primary"
                href="{{ route('input-data.create', [
                    'kab' => $pemda->id_kab_kota,
                ]) }}"
            >
                Penuhi Revisi
            </a>
        @endif

    </div>

@endforeach


{{-- ========================================================= --}}
{{-- 1. DETAIL DATA WILAYAH --}}
{{-- ========================================================= --}}

<section class="box">

    <div class="box-head row-between">

        <div>

            <h2>
                {{ $pemda->kabKota?->nama_kab_kota ?? '-' }}
            </h2>

            <p class="muted">

                {{ $pemda->kabKota?->provinsi?->nama_provinsi ?? '-' }}

                &middot;

                {{ $pemda->kabKota?->wilayah?->nama_wilayah ?? '-' }}

                @if ($rute)
                    &middot;
                    {{ $rute->nomor_laporan }}
                @endif

            </p>

        </div>

        <div class="acts">

            @if ($rute?->is_multimoda)
                <span class="tag">Multimoda</span>
            @elseif ($rute)
                <span class="tag">Moda Tunggal</span>
            @endif

            <span class="badge badge-{{ \Illuminate\Support\Str::slug($isi->klasifikasi_label) }}">
                {{ $isi->klasifikasi_label }}
            </span>

            <span class="badge {{ \App\Support\StatusPengajuan::kelas($statusUtama) }}">
                {{ $statusUtama }}
            </span>

        </div>

    </div>

    @if ($rute)

        @if ($isUserModa)

            <div class="dw-status-parent">

                <span class="muted">
                    Status laporan induk:
                </span>

                <span class="badge {{ \App\Support\StatusPengajuan::kelas($statusInduk) }}">
                    {{ $statusInduk }}
                </span>

            </div>

            <p class="dw-note">
                Informasi moda, tujuan, komoditas, dan CHR
                ditampilkan sesuai cakupan moda Anda.
            </p>

        @endif

        {{-- Ringkasan laporan --}}

        <div class="dw-summary">

            <div class="dw-stat dw-stat-redundant">
<span class="dw-stat-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
    <path d="M14 3H6v18h12V7zM14 3v5h4M9 13h6M9 17h6"/>
</svg></span>
                <span class="dw-stat-label">
                    Laporan
                </span>
                <strong class="dw-stat-value">1</strong>
            </div>

            <div class="dw-stat">
<span class="dw-stat-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
    <rect x="2" y="5" width="13" height="12" rx="1"/>
    <path d="M15 9h4l3 4v4h-7"/>
    <circle cx="6" cy="18" r="2"/>
    <circle cx="18" cy="18" r="2"/>
</svg></span>
                <span class="dw-stat-label">
                    {{ $isUserModa ? 'Moda Anda' : 'Moda Transportasi' }}
                </span>
                <strong class="dw-stat-value">
                    {{ $jumlahModaTampil }}
                </strong>
            </div>

            <div class="dw-stat">
<span class="dw-stat-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
    <path d="M20 10c0 5-8 11-8 11S4 15 4 10a8 8 0 1116 0z"/>
    <circle cx="12" cy="10" r="2.5"/>
</svg></span>
                <span class="dw-stat-label">
                    Daerah Tujuan
                </span>
                <strong class="dw-stat-value">
                    {{ $jumlahTujuanTampil }}
                </strong>
            </div>

            <div class="dw-stat">
<span class="dw-stat-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
    <rect x="5" y="4" width="14" height="17" rx="2"/>
    <rect x="9" y="2" width="6" height="4" rx="1"/>
    <path d="M8 13l3 3 5-6"/>
</svg></span>
                <span class="dw-stat-label">
                    CHR Aktif
                </span>
                <strong class="dw-stat-value">
                    {{ $chrAktif->count() }}
                </strong>
            </div>

        </div>

    @endif

    <dl class="detail-grid dw-info-grid dw-profile-grid">

        {{-- Keterangan daerah --}}

        <div class="dw-profile-description">

            <dt>Keterangan Daerah</dt>

            <dd>
                {{ $isi->keterangan_pemda ?: '-' }}
            </dd>

        </div>

        {{-- Moda transportasi --}}

        <div class="dw-profile-modes">

            <dt>Moda Transportasi</dt>

            <dd>

                <div class="dw-moda-tags">

                    @forelse ($modaLaporan as $rm)

                        @php
                            $namaModa = $rm->moda?->nama_moda ?? '-';


                        @endphp

                        <span class="dw-moda-tag dw-moda-{{ \Illuminate\Support\Str::slug($namaModa) }}">

                            {!! $renderIkonModa($namaModa) !!}

                            {{ $namaModa }}

                        </span>

                    @empty

                        {{ $namaModaLaporan ?: '-' }}

                    @endforelse

                </div>

            </dd>

        </div>

        {{-- Potensi unggulan --}}

<div class="dw-info-field dw-profile-potential">

            <dt>Potensi Unggulan Daerah</dt>

            <dd>

                @if (count($isi->potensi_daftar))

                    <ol class="plain-list">

                        @foreach ($isi->potensi_daftar as $butir)

                            <li>{{ $butir }}</li>

                        @endforeach

                    </ol>

                @else

                    -

                @endif

            </dd>

        </div>

        {{-- Sektor potensi --}}

<div class="dw-info-field dw-profile-sectors">

            <dt>
                Sektor Potensi
                ({{ $isi->jumlah_sektor }})
            </dt>

            <dd>

                @forelse ($isi->sektor_terdeteksi as $sektor)

                    <span class="tag">
                        {{ $sektor }}
                    </span>

                @empty

                    -

                @endforelse

            </dd>

        </div>

        {{-- Kebutuhan konektivitas --}}

        <div class="span-2 dw-profile-destinations">

            <dt>

                Kebutuhan Konektivitas Regional

                @if ($rute)
                    ({{ $jumlahTujuanTampil }} tujuan)
                @elseif ($isi->jumlah_tujuan !== null)
                    ({{ $isi->jumlah_tujuan }} tujuan)
                @endif

            </dt>

            <dd class="dw-konektivitas">

    @if ($rute && $rute->tujuan->isNotEmpty())

        <div class="dw-destination-list">

            @foreach (
                $rute->tujuan
                    ->pluck('nama_kab_kota')
                    ->filter()
                    ->unique()
                as $namaTujuan
            )

                <span class="dw-destination-item">

                    <svg
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.7"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        aria-hidden="true"
                    >
                        <path d="M20 10c0 5-8 11-8 11S4 15 4 10a8 8 0 1116 0z"/>
                        <circle cx="12" cy="10" r="2.5"/>
                    </svg>

                    {{ $namaTujuan }}

                </span>

            @endforeach

        </div>

    @elseif ($rute && $isUserModa && $rute->is_multimoda)

        <span class="muted">-</span>

    @else

        <span class="dw-preserve-text">{{ trim((string) ($isi->kebutuhan_konektivitas ?: '-')) }}</span>

    @endif

</dd>

        </div>

        {{-- Tanggal pengajuan --}}

        <div class="dw-profile-date">

            <dt>Tanggal Pengajuan</dt>

            <dd>
                {{ $rute?->tanggal_pengajuan?->format('d-m-Y') ?? '-' }}
            </dd>

        </div>

        {{-- Penginput --}}

        <div class="dw-profile-officer">

            <dt>Petugas Penginput Data</dt>

            <dd>
                {{ $pemda->user?->full_name ?? '-' }}
            </dd>

        </div>

    </dl>

</section>


{{-- ========================================================= --}}
{{-- 2. RUTE TUJUAN DAN KOMODITAS --}}
{{-- ========================================================= --}}

@if ($rute)

    <section class="box">

        <div class="box-head">

            <h2>Rute Tujuan</h2>

            <p class="muted">

                {{ $rute->nomor_laporan }}

                &middot;

                {{ $jumlahTujuanTampil }} tujuan

                &middot;

                {{ $namaModaLaporan }}

            </p>

        </div>

        <div class="table-box">

            <table class="table table-data">

                <thead>

                    <tr>
                        <th>Tujuan</th>
                        <th>Moda Transportasi</th>
                        <th>Komoditas</th>
                        <th class="num">Jumlah</th>
                        <th>Satuan Data</th>
                    </tr>

                </thead>

                <tbody>

                    @forelse ($rute->tujuan as $t)

                        @php
                            $detail = $detailPerTujuan->get(
                                $t->id_kab_kota
                            );

                            $modaTujuan = $detail
                                ? $detail->tujuanModa
                                    ->map(
                                        fn ($tm) =>
                                            $tm->ruteModa?->moda?->nama_moda
                                    )
                                    ->filter()
                                    ->unique()
                                    ->values()
                                : collect();

                            /*
                             * Fallback hanya untuk laporan
                             * single moda lama.
                             */

                            if (
                                $modaTujuan->isEmpty() &&
                                !$rute->is_multimoda &&
                                $namaModaLaporan !== '-'
                            ) {
                                $modaTujuan = collect([
                                    $namaModaLaporan
                                ]);
                            }

                            $daftar = $komPerTujuan->get(
                                $t->id_kab_kota,
                                collect()
                            );

                            /*
                             * Kompatibilitas komoditas lama.
                             */

                            if (
                                $daftar->isEmpty() &&
                                trim(
                                    (string) $t->pivot?->komoditas
                                ) !== ''
                            ) {
                                $daftar = collect([
                                    (object) [
                                        'nama_komoditas' =>
                                            $t->pivot->komoditas,

                                        'jumlah' =>
                                            $t->pivot->berat,

                                        'satuan_data' => null,
                                    ],
                                ]);
                            }

                            $jumlahKomoditas = $daftar->count();

                            /*
                             * Tujuan tanpa komoditas tetap
                             * ditampilkan satu kali.
                             */

                            if ($daftar->isEmpty()) {
                                $daftar = collect([
                                    (object) [
                                        'nama_komoditas' => '-',
                                        'jumlah' => null,
                                        'satuan_data' => null,
                                    ],
                                ]);
                            }
                        @endphp

                        @foreach ($daftar as $k)

                            @php
                                $jumlah = data_get($k, 'jumlah')
                                    ?? data_get($k, 'berat');

                                $satuan = data_get(
                                    $k,
                                    'satuan_data'
                                );

                                $namaKomoditas = data_get(
                                    $k,
                                    'nama_komoditas',
                                    '-'
                                );
                            @endphp

                            <tr>

                                <td data-label="Tujuan">

                                    @if ($loop->first)

                                        <strong>
                                            {{ $t->nama_kab_kota }}
                                        </strong>

                                        @if ($jumlahKomoditas > 1)

                                            <small
                                                class="muted"
                                                style="display:block"
                                            >
                                                {{ $jumlahKomoditas }}
                                                komoditas
                                            </small>

                                        @endif

                                    @endif

                                </td>

                                <td data-label="Moda Transportasi">

                                    @if ($loop->first)

                                        <div class="dw-moda-tags">

                                            @forelse ($modaTujuan as $nama)

                                                <span class="dw-moda-tag dw-moda-{{ \Illuminate\Support\Str::slug($nama) }}">
    {!! $renderIkonModa($nama) !!}
    {{ $nama }}
</span>

                                            @empty

                                                -

                                            @endforelse

                                        </div>

                                    @endif

                                </td>

                                <td
                                    data-label="Komoditas"
                                    class="soft"
                                >
                                    {{ $namaKomoditas ?: '-' }}
                                </td>

                                <td
                                    data-label="Jumlah"
                                    class="num"
                                >

                                    <strong>
                                        {{ $fmtJumlah($jumlah) }}
                                    </strong>

                                </td>

                                <td data-label="Satuan Data">

                                    @if (
                                        $satuan !== null &&
                                        trim((string) $satuan) !== ''
                                    )

                                        <span class="tag">
                                            {{ $satuan }}
                                        </span>

                                    @elseif ($jumlahKomoditas > 0)

                                        <span class="muted">
                                            Belum diketahui
                                        </span>

                                    @else

                                        -

                                    @endif

                                </td>

                            </tr>

                        @endforeach

                    @empty

                        <tr>

                            <td colspan="5" class="empty">
                                Belum ada rute tujuan.
                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <p class="dw-note">
            Jumlah komoditas dicatat berdasarkan tujuan pengiriman. Penggunaan beberapa moda tidak menambah jumlah komoditas. Perhitungan dilakukan sesuai satuan masing-masing.
        </p>

    </section>

@endif


{{-- ========================================================= --}}
{{-- 3. PENINJAUAN DAN CHR PER MODA --}}
{{-- ========================================================= --}}



<section class="box dw-active-chr">

    <div class="box-head">

        <h2>Hasil Peninjauan per Moda Transportasi</h2>

        <p class="dw-note">
            Memuat hasil peninjauan dan dokumen CHR sesuai periode peninjauan yang berlaku.
        </p>

        <p class="muted">

            @if ($rute)

                {{ $rute->nomor_laporan }}

                &middot;

                {{ $chrAktif->count() }}
                CHR aktif yang dapat diakses

            @else

                Belum ada pengajuan.

            @endif

        </p>

    </div>

    @if ($modaLaporan->isNotEmpty())

        <div class="dw-moda-grid">

            @foreach ($modaLaporan as $rm)

                @php
                    $namaModa = $rm->moda?->nama_moda
                        ?? '-';



                    $statusModa =
                        \App\Support\StatusPengajuan::normalisasi(
                            $rm->status_pengajuan
                        );

                    $chr = $chrPerModa->get(
                        $rm->id_rute_subsidi_moda
                    );

                    $tujuanModa = $rm->daftar_tujuan;
                @endphp

                <article
                    class="dw-moda-card"
                    data-moda="{{ $rm->id_moda }}"
                >

                    <div class="dw-moda-head">

                        <div>

                            <h3 class="dw-moda-title dw-moda-heading dw-moda-{{ \Illuminate\Support\Str::slug($namaModa) }}">

                                {!! $renderIkonModa($namaModa) !!}

                                {{ $namaModa }}

                            </h3>

                            <small class="dw-moda-cycle">
                                Periode Peninjauan
                                {{ $rm->siklus_review }}
                            </small>

                        </div>

                        <span class="badge {{ \App\Support\StatusPengajuan::kelas($statusModa) }}">
                            {{ $statusModa }}
                        </span>

                    </div>

                    {{-- Tujuan per moda --}}

                    <span class="dw-moda-label">

                        Rute Tujuan
                        ({{ $tujuanModa->count() }})

                    </span>

                    <div class="dw-target-list">

                        @forelse ($tujuanModa as $tm)

                            <span class="tag">
                                {{ $tm->nama_kab_kota }}
                            </span>

                        @empty

                            <span class="muted">
                                Belum ada tujuan
                            </span>

                        @endforelse

                    </div>

                    {{-- CHR siklus aktif --}}

                    <div class="dw-chr-area">

                        <span class="dw-moda-label">
                            Surat Catatan Hasil Review
                        </span>

                        @if ($chr)

                            <div class="acts">

                                <strong>
                                    {{ $chr->nomor_surat }}
                                </strong>

                                <span class="badge {{ \App\Support\SuratOptions::kelasStatus($chr->status) }}">
                                    {{ $chr->status }}
                                </span>

                            </div>

                            @if ($chr->dikirim_at)

                                <p class="dw-note">
                                    Dikirim:
                                    {{ \App\Support\Tanggal::panjang($chr->dikirim_at) }}
                                </p>

                            @endif

                            @forelse ($chr->dokumen as $d)

                                <div class="dw-doc-item">

                                    <div class="dw-doc-info">

                                        <strong>
                                            {{ $d->nama_jenis }}
                                        </strong>

                                        @if ($d->nomor_surat)

                                            <small>
                                                No. {{ $d->nomor_surat }}
                                            </small>

                                        @endif

                                        <small>
                                            {{ $d->nama_file }}
                                        </small>

                                    </div>

                                    <div class="dw-doc-actions">

                                        <a
                                            class="btn btn-soft"
                                            target="_blank"
                                            rel="noopener"
                                            href="{{ route(
                                                'surat.dokumen',
                                                $d->id_dokumen_surat
                                            ) }}"
                                        >
                                            Lihat
                                        </a>

                                        <a
                                            class="icon-act"
                                            href="{{ route(
                                                'surat.dokumen',
                                                [
                                                    $d->id_dokumen_surat,
                                                    'unduh' => 1,
                                                ]
                                            ) }}"
                                            title="Unduh {{ $d->nama_jenis }}"
                                            aria-label="Unduh {{ $d->nama_jenis }}"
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

                                </div>

                            @empty

                                <p class="dw-note">
                                    Belum ada dokumen terlampir.
                                </p>

                            @endforelse

                        @else

                            <p class="muted">
                                Belum tersedia CHR pada periode peninjauan ini.
                            </p>

                        @endif

                    </div>

                </article>

            @endforeach

        </div>

    @elseif ($rute && !$rute->is_multimoda)

        {{-- Kompatibilitas laporan lama --}}

        @php
            $chrLama = $rute->chr_terbaru;
        @endphp

        <article class="dw-moda-card">

            <div class="dw-moda-head">

                <h3 class="dw-moda-title dw-moda-heading dw-moda-{{ \Illuminate\Support\Str::slug($namaModaLaporan) }}">
    {!! $renderIkonModa($namaModaLaporan) !!}
    {{ $namaModaLaporan }}
</h3>

                <span class="badge {{ \App\Support\StatusPengajuan::kelas($statusUtama) }}">
                    {{ $statusUtama }}
                </span>

            </div>

            @if ($chrLama && $chrLama->bisaDiaksesOleh($user))

                <p>
                    CHR: {{ $chrLama->status }}
                </p>

                @foreach ($chrLama->dokumen as $d)

                    <div class="dw-doc-item">

                        <div class="dw-doc-info">

                            <strong>
                                {{ $d->nama_jenis }}
                            </strong>

                            <small>
                                {{ $d->nama_file }}
                            </small>

                        </div>

                        <div class="dw-doc-actions">

                            <a
                                class="btn btn-soft"
                                target="_blank"
                                rel="noopener"
                                href="{{ route(
                                    'surat.dokumen',
                                    $d->id_dokumen_surat
                                ) }}"
                            >
                                Lihat
                            </a>

                            <a
                                class="btn btn-soft"
                                href="{{ route(
                                    'surat.dokumen',
                                    [
                                        $d->id_dokumen_surat,
                                        'unduh' => 1,
                                    ]
                                ) }}"
                            >
                                Unduh
                            </a>

                        </div>

                    </div>

                @endforeach

            @else

                <p class="muted">
                    Belum ada CHR yang dapat ditampilkan.
                </p>

            @endif

        </article>

    @else

        <p class="empty-note">
            Belum ada data peninjauan moda.
        </p>

    @endif


    {{-- ===================================================== --}}
    {{-- RIWAYAT CHR SIKLUS SEBELUMNYA --}}
    {{-- ===================================================== --}}

    </section>

<div class="dw-workspace-layout dw-history-zone {{ !$rute ? 'dw-workspace-single' : '' }}">

    <div class="dw-workspace-main">

        <section class="box dw-history-section">

    @if ($chrHistoris->isEmpty())

        <div class="dw-empty-inline">

            <svg
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="1.7"
                stroke-linecap="round"
                stroke-linejoin="round"
                aria-hidden="true"
            >
                <circle cx="12" cy="12" r="9"/>
                <path d="M12 7v5l3 2"/>
            </svg>

            <div>

                <strong>
                    Arsip Surat CHR
                </strong>

                <p>
                    Belum tersedia arsip surat CHR.
                </p>

            </div>

        </div>

    @endif

@if ($chrHistoris->isNotEmpty())

        <details class="dw-history">

            <summary>
                Arsip Surat CHR
                ({{ $chrHistoris->count() }})
            </summary>

            <p class="dw-note">
                Memuat dokumen CHR dari periode peninjauan sebelumnya. Dokumen dapat diakses sesuai kewenangan pengguna, apabila berkas arsip masih tersedia.
            </p>

            <div class="table-box">

                <table class="table table-data">

                    <thead>

                        <tr>
                            <th>Moda</th>
                            <th>Periode</th>
                            <th>Status CHR</th>
                            <th>Dokumen</th>
                        </tr>

                    </thead>

                    <tbody>

                        @foreach ($chrHistoris as $chr)

                            <tr>

                                <td data-label="Moda">

                                    <strong>
                                        {{ $modaLaporan
                                            ->firstWhere(
                                                'id_rute_subsidi_moda',
                                                $chr->id_rute_subsidi_moda
                                            )?->moda?->nama_moda ?? '-' }}
                                    </strong>

                                </td>

                                <td data-label="Periode">

                                    {{ $chr->siklus_review }}

                                </td>

                                <td data-label="Status CHR">

                                    <span class="badge {{ \App\Support\SuratOptions::kelasStatus($chr->status) }}">
                                        {{ $chr->status }}
                                    </span>

                                    <small
                                        class="muted"
                                        style="display:block;margin-top:5px"
                                    >Arsip</small>

                                </td>

                                <td data-label="Dokumen">

                                    @forelse ($chr->dokumen as $d)

                                        <div class="dw-doc-item">

                                            <div class="dw-doc-info">

                                                <strong>
                                                    {{ $d->nama_jenis }}
                                                </strong>

                                                <small>
                                                    {{ $d->nomor_surat ?: '-' }}
                                                </small>

                                            </div>

                                            <div class="dw-doc-actions">

                                                <a
                                                    class="sr-lihat"
                                                    target="_blank"
                                                    rel="noopener"
                                                    href="{{ route(
                                                        'surat.dokumen',
                                                        $d->id_dokumen_surat
                                                    ) }}"
                                                >
                                                    Lihat
                                                </a>

                                                <a
                                                    class="sr-lihat"
                                                    href="{{ route(
                                                        'surat.dokumen',
                                                        [
                                                            $d->id_dokumen_surat,
                                                            'unduh' => 1,
                                                        ]
                                                    ) }}"
                                                >
                                                    Unduh
                                                </a>

                                            </div>

                                        </div>

                                    @empty

                                        -

                                    @endforelse

                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

        </details>

    @endif

</section>

{{-- ========================================================= --}}
{{-- SNAPSHOT HISTORIS CHR SESUAI HAK AKSES --}}
{{-- ========================================================= --}}

@if (collect($snapshotWilayah ?? [])->isNotEmpty())

    <section class="box">

        <div class="box-head">

            <h2>Riwayat Data Pengajuan</h2>

            <p class="muted">

                {{ count($snapshotWilayah) }}
                CHR yang dapat diakses.

                Memuat kondisi data pengajuan pada saat Surat CHR dikirim.

            </p>

        </div>

        @foreach ($snapshotWilayah as $item)

            <details
                class="dw-history"
                data-chr-id="{{ $item['id'] }}"
                style="margin-bottom:12px"
            >

                <summary>

                    <strong>
                        {{ $item['nomor'] }}
                    </strong>

                    &middot;

                    {{ $item['moda'] }}

                    &middot;

                    Periode {{ $item['siklus'] }}

                    &middot;

                    {{ $item['status'] }}

                </summary>

                <div style="padding:12px 0">

                    <p class="dw-note">
                        Status surat mengikuti hasil peninjauan terkini.
                    </p>

                    @include('surat._snapshot', [
                        'historis' => $item['historis'],
                        'tampilkanDokumenPemda' => false,
                    ])

                </div>

            </details>

        @endforeach

        <p class="dw-note">

            Riwayat data pengajuan digunakan sebagai dokumentasi administrasi dan tidak memengaruhi status persetujuan CHR maupun SRT.

        </p>

    </section>

@endif

<section class="box dw-srt-compact">

    <div class="box-head">

        <h2>Surat Rekomendasi Teknis</h2>

        <p class="muted">
            Dokumen rekomendasi teknis yang berlaku untuk keseluruhan pengajuan.
        </p>

    </div>

    @if ($rute)

        @php
            $bolehAksesSrt = $rekomendasiAktif
                && auth()->user()
                && $rekomendasiAktif->bisaDiaksesOleh(auth()->user());
        @endphp

        <div class="dw-srt">

            <div class="dw-srt-info">

                <strong>
                    SRT {{ $rute->nomor_laporan }}
                </strong>

                @if ($rekomendasiAktif)

                    <p>
                        <span class="tag">
                            Dokumen Aktif
                        </span>
                    </p>

                    @if ($bolehAksesSrt)

                        <p class="muted">
                            Nomor surat:
                            {{ $rekomendasiAktif->nomor_surat ?: '-' }}
                        </p>

                        <p class="muted dw-filename">
                            {{ $rekomendasiAktif->nama_file }}
                        </p>

                    @endif

                @else

                    <p class="muted">
                        Belum diunggah atau belum tersedia
                        SRT aktif.
                    </p>

                @endif

            </div>

            @if ($bolehAksesSrt)

                <div class="dw-doc-actions">

                    <a
                        class="btn btn-soft"
                        target="_blank"
                        rel="noopener"
                        href="{{ route(
                            'rekomendasi.dokumen',
                            $rekomendasiAktif->id_rekomendasi_teknis
                        ) }}"
                    >
                        Lihat SRT
                    </a>

                    <a
                        class="btn btn-primary"
                        href="{{ route(
                            'rekomendasi.dokumen',
                            [
                                $rekomendasiAktif->id_rekomendasi_teknis,
                                'unduh' => 1,
                            ]
                        ) }}"
                    >
                        Unduh SRT
                    </a>

                </div>

            @endif

        </div>

        @if ($rekomendasiAktif && !$bolehAksesSrt)

            <p class="dw-note">
                SRT merupakan dokumen keseluruhan laporan.
                Anda tidak memiliki hak akses untuk membuka
                dokumen ini.
            </p>

        @endif

    @else

        <p class="empty-note">
            Belum ada pengajuan.
        </p>

    @endif

</section>




    </div>

@if ($rute)

        <aside class="dw-workspace-sidebar">

@if ($rute)

    <section class="box dw-review-panel">

        <div class="box-head">

            <h2 class="dw-section-title">
    <svg
        viewBox="0 0 24 24"
        fill="none"
        stroke="currentColor"
        stroke-width="1.8"
        stroke-linecap="round"
        stroke-linejoin="round"
        aria-hidden="true"
    >
        <circle cx="12" cy="12" r="9"/>
        <path d="M12 7v5l3 2"/>
    </svg>

    Riwayat Peninjauan</h2>

            <div class="dw-timeline-count">
                {{ $rute->verifikasi->count() }} aktivitas peninjauan
            </div>

            <p class="muted">

                {{ $rute->nomor_laporan }}

                @if ($isUserModa)

                    &middot;

                    {{ $namaModaLaporan }}

                @endif

            </p>

        </div>

        @if ($rute->verifikasi->isNotEmpty())

            <ol class="rv-timeline dw-review-timeline">

                @foreach (
                    $rute->verifikasi
                        ->sortBy('id_verifikasi_pengajuan')
                    as $v
                )

                    <li class="done s-{{ \App\Support\StatusPengajuan::grup($v->status_verifikasi) }}">

                        <strong>

                            {{ $v->tahap_verifikasi }}

                            @if ($v->ruteModa?->moda?->nama_moda)

                                &middot;

                                {{ $v->ruteModa->moda->nama_moda }}

                            @else

                                &middot;

                                Laporan Induk / Riwayat Lama

                            @endif

                            :

                            {{ $v->status_verifikasi }}

                        </strong>

                        <span>
                            Oleh
                            {{ $v->verifikator?->full_name ?? '-' }}
                        </span>

                        @if ($v->catatan_verifikasi)

                            <p class="rv-note">{{ trim((string) $v->catatan_verifikasi) }}</p>

                        @endif

                        <small>

                            {{ \App\Support\Tanggal::pendek(
                                $v->tanggal_verifikasi
                            ) }}

                            &bull;

                            {{ \App\Support\Tanggal::jam(
                                $v->tanggal_verifikasi
                            ) }}

                        </small>

                    </li>

                @endforeach

            </ol>

        @else

            <p class="empty-note">
                Belum ada riwayat peninjauan
                pada cakupan pengajuan ini.
            </p>

        @endif

    </section>

@endif

        </aside>

    @endif

</div>





{{-- ========================================================= --}}
{{-- 5. DOKUMEN PENGAJUAN PEMDA --}}
{{-- ========================================================= --}}

<section class="box">

    <div class="box-head">

        <h2>Dokumen Pengajuan</h2>

        @if ($rute)

            <p class="muted">

                {{ $rute->nomor_laporan }}

                &middot;

                Dokumen laporan induk

            </p>

        @endif

    </div>

    @if (
        $rute &&
        $bisaUnduh &&
        $rute->dokumen->isNotEmpty()
    )

        <div class="table-box">

            <table class="table table-data dw-pemda-doc-table">

                <thead>

                    <tr>
                        <th>Jenis Dokumen</th>
                        <th>Nomor Surat</th>
                        <th>Nama File</th>
                        <th class="num">Versi</th>
                        <th>Tanggal Unggah</th>
                        <th>Aksi</th>
                    </tr>

                </thead>

                <tbody>

                    @foreach ($rute->dokumen as $dok)

                        @continue(!$dok->bisaDiunduhOleh($user))

                        <tr>

                            <td data-label="Jenis Dokumen">

                                <strong>
                                    {{ $dok->jenis_dokumen }}
                                </strong>

                            </td>

                            <td
                                data-label="Nomor Surat"
                                class="soft"
                            >
                                {{ $dok->nomor_surat ?: '-' }}
                            </td>

                            <td
                                data-label="Nama File"
                                class="soft dw-filename"
                            ><span class="dw-pemda-filename" title="{{ $dok->nama_file }}">

    <svg
        viewBox="0 0 24 24"
        fill="none"
        stroke="currentColor"
        stroke-width="1.6"
        stroke-linecap="round"
        stroke-linejoin="round"
        aria-hidden="true"
    >
        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
        <path d="M14 2v6h6M8 13h8M8 17h8"/>
    </svg>

    <span>{{ $dok->nama_file }}</span>

</span></td>

                            <td
                                data-label="Versi"
                                class="num"
                            >
                                {{ $dok->versi_dokumen }}
                            </td>

                            <td
                                data-label="Tanggal Upload"
                                class="soft"
                            >
                                {{ $dok->tanggal_upload?->format('d-m-Y H:i') ?? '-' }}
                            </td>

                            <td
                                data-label="Aksi"
                                class="td-aksi"
                            >

                                <div class="dw-doc-actions">

                                    <a
                                        class="btn btn-soft"
                                        target="_blank"
                                        rel="noopener"
                                        href="{{ route(
                                            'dokumen.unduh',
                                            [
                                                $dok->id_dokumen_pengajuan,
                                                'lihat' => 1,
                                            ]
                                        ) }}"
                                    >
                                        Lihat
                                    </a>

                                    <a
                                        class="btn btn-soft"
                                        href="{{ route(
                                            'dokumen.unduh',
                                            $dok->id_dokumen_pengajuan
                                        ) }}"
                                    >
                                        Unduh
                                    </a>

                                </div>

                            </td>

                        </tr>

                    @endforeach

                </tbody>

            </table>

        </div>

        <p class="dw-note">
            Dokumen pengajuan Pemda digunakan bersama
            dalam satu laporan dan tidak digandakan
            berdasarkan jumlah moda.
        </p>

    @elseif ($rute && !$bisaUnduh)

        <p class="empty-note">
            Anda tidak memiliki akses dokumen pengajuan ini.
        </p>

    @else

        <p class="empty-note">
            Belum ada dokumen pengajuan untuk laporan ini.
        </p>

    @endif

</section>


{{-- ========================================================= --}}


{{-- 6. RIWAYAT PENINJAUAN --}}
{{-- ========================================================= --}}




{{-- ========================================================= --}}
{{-- KEMBALI --}}
{{-- ========================================================= --}}

<a
    class="btn btn-outline"
    href="{{ route('data-wilayah.index') }}"
>
    &larr; Kembali ke daftar
</a>

@endsection
