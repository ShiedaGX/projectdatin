@extends('layouts.app')

@section('title', 'Data Wilayah')
@section('heading', 'Data Pengajuan Wilayah Terdaftar')

@section('content')

@php
    $pengguna = auth()->user();
    $penggunaModa = $pengguna->isModa();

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
        $slug = \Illuminate\Support\Str::slug((string) $nama);

        $path = $ikonModa[$slug]
            ?? '<circle cx="12" cy="12" r="8"/>';

        return '<svg
            viewBox="0 0 24 24"
            fill="none"
            stroke="currentColor"
            stroke-width="1.8"
            stroke-linecap="round"
            stroke-linejoin="round"
            aria-hidden="true"
            focusable="false"
        >' . $path . '</svg>';
    };
@endphp

<style>
    /* =====================================================
       DATA WILAYAH
       ===================================================== */

    .dwi-page {
        display: flex;
        flex-direction: column;
        gap: 18px;
        min-width: 0;
        width: 100%;
    }

    .dwi-page,
    .dwi-page * {
        box-sizing: border-box;
    }

    .dwi-page > * {
        min-width: 0;
    }

    .dwi-panel {
        background: #ffffff;
        border: 1px solid #dfe6ef;
        border-radius: 12px;
        min-width: 0;
        box-shadow: 0 1px 2px rgba(15, 23, 42, .025);
    }

    .dwi-muted {
        color: #64748b;
    }

    /* =====================================================
       HEADER
       ===================================================== */

    .dwi-overview {
        padding: 22px;
    }

    .dwi-heading {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        flex-wrap: wrap;
        gap: 16px;
        margin-bottom: 20px;
    }

    .dwi-heading-content {
        flex: 1;
        min-width: 200px;
    }

    .dwi-heading h2 {
        margin: 0;
        color: #0f172a;
        font-size: 1.15rem;
        line-height: 1.5;
        font-weight: 700;
    }

    .dwi-heading p {
        margin: 5px 0 0;
        color: #64748b;
        font-size: .82rem;
        line-height: 1.6;
    }

    .dwi-heading-actions {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
    }

    /* =====================================================
       EXPORT
       ===================================================== */

    .dwi-export {
        display: inline-flex;
        justify-content: center;
        align-items: center;
        gap: 8px;
        padding: 10px 15px;
        min-height: 39px;
        border: 1px solid #86dca7;
        border-radius: 7px;
        background: #f0fdf4;
        color: #15803d !important;
        text-decoration: none;
        font-size: .8rem;
        font-weight: 600;
        white-space: nowrap;
        transition: background .15s ease,
                    border-color .15s ease;
    }

    .dwi-export:hover {
        background: #dcfce7;
        border-color: #4ade80;
    }

    .dwi-export svg {
        width: 17px;
        height: 17px;
        flex-shrink: 0;
    }

    /* =====================================================
       RINGKASAN DATA
       ===================================================== */

    .dwi-summary {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 12px;
        margin-bottom: 20px;
    }

    .dwi-stat {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        padding: 15px 17px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 9px;
        min-width: 0;
    }

    .dwi-stat-info {
        min-width: 0;
    }

    .dwi-stat-label {
        display: block;
        color: #64748b;
        font-size: .76rem;
        font-weight: 500;
        line-height: 1.5;
        margin-bottom: 5px;
    }

    .dwi-stat-value {
        display: block;
        font-size: 1.75rem;
        line-height: 1.2;
        font-weight: 700;
        color: #0f172a;
        font-variant-numeric: tabular-nums;
    }

    .dwi-stat-icon {
        display: inline-flex;
        justify-content: center;
        align-items: center;
        width: 42px;
        height: 42px;
        flex: 0 0 42px;
        background: #ecfdf5;
        color: #0f766e;
        border: 1px solid #ccece3;
        border-radius: 9px;
    }

    .dwi-stat-icon svg {
        width: 21px;
        height: 21px;
    }

    /* =====================================================
       INFORMASI CAKUPAN
       ===================================================== */

    .dwi-scope-info {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        padding: 11px 13px;
        margin-bottom: 20px;
        border: 1px solid #dce8ee;
        border-left: 3px solid #0d9488;
        border-radius: 6px;
        background: #f8fafc;
        font-size: .77rem;
        line-height: 1.65;
        color: #64748b;
    }

    .dwi-scope-info > svg {
        width: 17px;
        height: 17px;
        flex-shrink: 0;
        margin-top: 2px;
        color: #0f766e;
    }

    .dwi-scope-info strong {
        display: block;
        margin-bottom: 2px;
        color: #334155;
        font-size: .8rem;
        font-weight: 600;
    }

    /* =====================================================
       FILTER
       ===================================================== */

    .dwi-filter-form {
        margin: 0;
        padding: 0;
    }

    .dwi-filter-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        align-items: end;
        gap: 12px;
    }

    .dwi-field {
        display: block;
        min-width: 0;
    }

    .dwi-field-label {
        display: block;
        margin: 0 0 7px;
        font-size: .76rem;
        line-height: 1.5;
        color: #475569;
        font-weight: 600;
    }

    .dwi-select {
        display: block;
        width: 100%;
        max-width: 100%;
        height: 41px;
        padding: 0 33px 0 12px;
        border: 1px solid #d8e2ed;
        border-radius: 7px;
        background-color: #ffffff;
        color: #0f172a;
        font-size: .82rem;
        font-family: inherit;
        cursor: pointer;
        outline: none;
        appearance: none;

        background-image:
            url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='%2364758b' stroke-width='1.8' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='m6 9 6 6 6-6'/%3E%3C/svg%3E");

        background-repeat: no-repeat;
        background-position: right 11px center;
        background-size: 16px;
        transition: border-color .15s ease,
                    box-shadow .15s ease;
    }

    .dwi-select:hover {
        border-color: #94a3b8;
    }

    .dwi-select:focus {
        border-color: #0d9488;
        box-shadow: 0 0 0 3px rgba(13, 148, 136, .1);
    }

    .dwi-filter-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        margin-top: 15px;
    }

    .dwi-filter-info {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 7px;
        color: #64748b;
        font-size: .77rem;
        line-height: 1.5;
    }

    .dwi-filter-info svg {
        width: 15px;
        height: 15px;
        flex-shrink: 0;
    }

    .dwi-filter-info strong {
        font-weight: 600;
        color: #334155;
    }

    .dwi-filter-actions {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
    }

    .dwi-reset {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        color: #0f766e;
        font-size: .77rem;
        font-weight: 600;
        text-decoration: none;
        padding: 6px 9px;
        border-radius: 6px;
    }

    .dwi-reset:hover {
        background: #f0fdfa;
    }

    .dwi-reset svg {
        width: 14px;
        height: 14px;
    }

    .dwi-scope-label {
        display: inline-flex;
        align-items: center;
        color: #0f766e;
        background: #f0fdfa;
        border: 1px solid #ccece3;
        border-radius: 5px;
        padding: 4px 8px;
        font-size: .73rem;
        line-height: 1.5;
    }

    /* =====================================================
       PANEL TABEL
       ===================================================== */

    .dwi-table-panel {
        padding: 20px;
    }

    .dwi-table-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
        margin-bottom: 15px;
    }

    .dwi-table-heading h2 {
        color: #0f172a;
        font-size: 1rem;
        line-height: 1.5;
        font-weight: 700;
        margin: 0;
    }

    .dwi-table-heading p {
        margin: 4px 0 0;
        color: #64748b;
        font-size: .77rem;
        line-height: 1.5;
    }

    .dwi-table-total {
        font-size: .76rem;
        font-weight: 500;
        color: #64748b;
        white-space: nowrap;
    }

    .dwi-table-scroll {
        width: 100%;
        max-width: 100%;
        min-width: 0;
        overflow-x: auto;
        border: 1px solid #dfe6ef;
        border-radius: 8px;
        background: #ffffff;
        scrollbar-width: thin;
        scrollbar-color: #cbd5e1 #f8fafc;
    }

    .dwi-table-scroll::-webkit-scrollbar {
        height: 7px;
    }

    .dwi-table-scroll::-webkit-scrollbar-track {
        background: #f8fafc;
    }

    .dwi-table-scroll::-webkit-scrollbar-thumb {
        background: #cbd5e1;
        border-radius: 10px;
    }

    /* =====================================================
       TABEL
       ===================================================== */

    .dwi-table {
        width: 100%;
        min-width: 1170px;
        border-collapse: separate;
        border-spacing: 0;
        table-layout: auto;
        text-align: left;
    }

    .dwi-table thead th {
        background: #f1f5f9;
        color: #52677f;
        font-size: .69rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .025em;
        padding: 13px 11px;
        border-bottom: 1px solid #dce4ee;
        line-height: 1.5;
        text-align: left;
        vertical-align: middle;
    }

    .dwi-table tbody td {
        padding: 12px 11px;
        border-bottom: 1px solid #e7edf4;
        vertical-align: middle;
        color: #334155;
        background: #ffffff;
        font-size: .8rem;
        line-height: 1.5;
    }

    .dwi-table tbody tr:nth-child(even) td {
        background: #fcfdff;
    }

    .dwi-table tbody tr:hover td {
        background: #f0fdfa;
    }

    .dwi-table tbody tr:last-child td {
        border-bottom: 0;
    }

    .dwi-table th.dwi-number,
    .dwi-table td.dwi-number {
        text-align: center;
        font-variant-numeric: tabular-nums;
    }

    .dwi-col-no {
        width: 42px;
        min-width: 42px;
    }

    .dwi-col-provinsi {
        min-width: 105px;
    }

    .dwi-col-wilayah {
        min-width: 82px;
    }

    .dwi-col-kabupaten {
        min-width: 155px;
    }

    .dwi-col-moda {
        min-width: 158px;
    }

    .dwi-col-klasifikasi {
        min-width: 135px;
    }

    .dwi-col-potensi {
        min-width: 155px;
        max-width: 210px;
    }

    .dwi-col-count {
        min-width: 63px;
    }

    .dwi-col-status {
        min-width: 145px;
    }

    .dwi-col-actions {
        min-width: 86px;
    }

    .dwi-row-number {
        color: #64748b;
        font-size: .76rem;
        font-weight: 500;
    }

    .dwi-province {
        display: block;
        color: #334155;
        font-weight: 600;
        font-size: .8rem;
        line-height: 1.5;
    }

    .dwi-region {
        color: #64748b;
        font-size: .77rem;
        line-height: 1.5;
    }

    /* =====================================================
       IDENTITAS KABUPATEN DAN LAPORAN
       ===================================================== */

    .dwi-report {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        gap: 3px;
        min-width: 0;
    }

    .dwi-report-name {
        color: #0f172a;
        font-weight: 650;
        font-size: .84rem;
        line-height: 1.45;
        text-decoration: none;
        overflow-wrap: anywhere;
    }

    .dwi-report-name:hover {
        color: #0f766e;
        text-decoration: underline;
    }

    .dwi-report-number {
        display: block;
        color: #64748b;
        font-size: .73rem;
        line-height: 1.5;
        white-space: nowrap;
        font-variant-numeric: tabular-nums;
    }

    .dwi-report-type {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        margin-top: 3px;
        padding: 3px 6px;
        border: 1px solid #e2e8f0;
        border-radius: 4px;
        background: #f8fafc;
        color: #64748b;
        font-size: .66rem;
        font-weight: 500;
        line-height: 1.3;
        white-space: nowrap;
    }

    .dwi-report-type.is-multimoda {
        color: #0f766e;
        background: #ecfdf5;
        border-color: #a7e6d4;
        font-weight: 600;
    }

    .dwi-report-type svg {
        width: 11px;
        height: 11px;
        flex-shrink: 0;
    }

    /* =====================================================
       MODA TRANSPORTASI
       ===================================================== */

    .dwi-moda-list {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 4px;
        max-width: 190px;
    }

    .dwi-moda-tag {
        display: inline-flex;
        justify-content: flex-start;
        align-items: center;
        gap: 4px;
        padding: 4px 6px;
        border: 1px solid #dbe3eb;
        border-radius: 5px;
        background: #f8fafc;
        color: #475569;
        font-size: .7rem;
        font-weight: 600;
        line-height: 1.3;
        white-space: nowrap;
    }

    .dwi-moda-tag svg {
        width: 13px;
        height: 13px;
        flex-shrink: 0;
    }

    .dwi-moda-darat {
        color: #1d4ed8;
        background: #eff6ff;
        border-color: #bfdbfe;
    }

    .dwi-moda-laut {
        color: #0e7490;
        background: #ecfeff;
        border-color: #a5f3fc;
    }

    .dwi-moda-udara {
        color: #7c3aed;
        background: #f5f3ff;
        border-color: #ddd6fe;
    }

    .dwi-moda-kereta-api {
        color: #b45309;
        background: #fffbeb;
        border-color: #fde68a;
    }

    .dwi-moda-meta {
        display: block;
        margin-top: 6px;
        color: #64748b;
        font-size: .69rem;
        line-height: 1.45;
    }

    /* =====================================================
       KLASIFIKASI DAN STATUS
       ===================================================== */

    .dwi-table .badge {
        display: inline-flex;
        align-items: center;
        padding: 5px 8px;
        border-radius: 5px;
        font-size: .72rem;
        line-height: 1.4;
        font-weight: 600;
        max-width: 100%;
        white-space: normal;
        overflow-wrap: anywhere;
    }

    .dwi-status-context {
        display: block;
        margin-top: 5px;
        color: #64748b;
        font-size: .69rem;
        line-height: 1.45;
    }

    .dwi-revision {
        display: flex;
        align-items: flex-start;
        gap: 5px;
        color: #b45309;
        font-size: .7rem;
        line-height: 1.5;
        margin-top: 7px;
    }

    .dwi-revision svg {
        width: 13px;
        height: 13px;
        flex-shrink: 0;
        margin-top: 1px;
    }

    /* =====================================================
       POTENSI DAN JUMLAH
       ===================================================== */

    .dwi-potensi {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        max-width: 210px;
        color: #64748b;
        font-size: .78rem;
        line-height: 1.6;
        overflow-wrap: anywhere;
    }

    .dwi-count-value {
        display: inline-flex;
        justify-content: center;
        align-items: center;
        min-width: 27px;
        height: 27px;
        padding: 0 5px;
        font-size: .85rem;
        font-weight: 650;
        color: #334155;
        font-variant-numeric: tabular-nums;
        border-radius: 5px;
        background: #f1f5f9;
    }

    /* =====================================================
       TOMBOL AKSI
       ===================================================== */

    .dwi-actions {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 5px;
        white-space: nowrap;
    }

    .dwi-actions form {
        display: inline-flex;
        padding: 0;
        margin: 0;
    }

    .dwi-action {
        display: inline-flex;
        justify-content: center;
        align-items: center;
        width: 31px;
        height: 31px;
        flex: 0 0 31px;
        padding: 0;
        border: 1px solid transparent;
        border-radius: 6px;
        cursor: pointer;
        text-decoration: none;
        transition: background .15s ease,
                    border-color .15s ease;
    }

    .dwi-action svg {
        width: 16px;
        height: 16px;
        flex-shrink: 0;
    }

    .dwi-action-view {
        background: #f0fdfa;
        color: #0f766e;
        border-color: #ccece3;
    }

    .dwi-action-view:hover {
        background: #ccfbf1;
        border-color: #5eead4;
    }

    .dwi-action-delete {
        background: #fff5f5;
        color: #dc2626;
        border-color: #fecaca;
    }

    .dwi-action-delete:hover {
        background: #fee2e2;
        border-color: #fca5a5;
    }

    /* =====================================================
       EMPTY STATE
       ===================================================== */

    .dwi-empty {
        padding: 45px 20px !important;
        text-align: center;
    }

    .dwi-empty-content {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 9px;
    }

    .dwi-empty-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 48px;
        height: 48px;
        border-radius: 10px;
        border: 1px solid #e2e8f0;
        background: #f8fafc;
        color: #64748b;
    }

    .dwi-empty-icon svg {
        width: 23px;
        height: 23px;
    }

    .dwi-empty-content strong {
        color: #334155;
        font-size: .9rem;
    }

    .dwi-empty-content p {
        margin: 0;
        font-size: .78rem;
        color: #64748b;
        line-height: 1.6;
    }

    /* =====================================================
       FOOTER DAN PAGINATION
       ===================================================== */

    .dwi-table-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 14px;
        padding-top: 18px;
    }

    .dwi-footer-info {
        color: #64748b;
        font-size: .78rem;
        line-height: 1.5;
        margin: 0;
    }

    .dwi-footer-info strong {
        color: #334155;
        font-weight: 600;
    }

    .dwi-pagination {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 5px;
    }

    .dwi-page-link {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 33px;
        height: 33px;
        padding: 0 9px;
        border: 1px solid #dce4ee;
        border-radius: 6px;
        background: #ffffff;
        color: #475569;
        font-size: .77rem;
        font-weight: 500;
        line-height: 1;
        text-decoration: none;
    }

    a.dwi-page-link:hover {
        background: #f0fdfa;
        border-color: #99f6e4;
        color: #0f766e;
    }

    .dwi-page-link.active {
        color: #ffffff;
        background: #0d9488;
        border-color: #0d9488;
        font-weight: 600;
    }

    .dwi-page-link.is-disabled {
        opacity: .4;
        cursor: not-allowed;
    }

    .dwi-page-link svg {
        width: 15px;
        height: 15px;
    }

    .dwi-page-gap {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 25px;
        color: #64748b;
        font-size: .78rem;
    }

    /* =====================================================
       FOKUS KEYBOARD
       ===================================================== */

    .dwi-page a:focus-visible,
    .dwi-page button:focus-visible {
        outline: 2px solid #0d9488;
        outline-offset: 3px;
    }

    /* =====================================================
       RESPONSIVE
       ===================================================== */

    @media (min-width: 1600px) {
        .dwi-table {
            min-width: 1200px;
        }

        .dwi-table tbody td {
            padding: 13px 12px;
        }
    }

    @media (max-width: 1100px) {
        .dwi-overview,
        .dwi-table-panel {
            padding: 17px;
        }

        .dwi-filter-grid {
            gap: 10px;
        }
    }

    @media (max-width: 768px) {
        .dwi-page {
            gap: 13px;
        }

        .dwi-overview,
        .dwi-table-panel {
            padding: 14px;
            border-radius: 10px;
        }

        .dwi-heading {
            gap: 12px;
            margin-bottom: 15px;
        }

        .dwi-heading h2 {
            font-size: 1rem;
        }

        .dwi-heading p {
            font-size: .76rem;
        }

        .dwi-summary {
            gap: 8px;
            margin-bottom: 14px;
        }

        .dwi-stat {
            padding: 11px;
            gap: 6px;
        }

        .dwi-stat-value {
            font-size: 1.4rem;
        }

        .dwi-stat-label {
            font-size: .7rem;
        }

        .dwi-stat-icon {
            width: 31px;
            height: 31px;
            flex-basis: 31px;
        }

        .dwi-stat-icon svg {
            width: 16px;
            height: 16px;
        }

        .dwi-scope-info {
            padding: 9px 10px;
            font-size: .73rem;
            margin-bottom: 15px;
        }

        .dwi-filter-grid {
            grid-template-columns: 1fr;
            gap: 10px;
        }

        .dwi-select {
            font-size: .8rem;
        }

        .dwi-table-footer {
            flex-direction: column;
            align-items: flex-start;
            gap: 12px;
        }

        .dwi-table tbody td {
            padding: 10px;
        }
    }

    @media (max-width: 400px) {
        .dwi-stat-icon {
            display: none;
        }

        .dwi-heading-actions {
            width: 100%;
        }

        .dwi-export {
            width: 100%;
        }
    }

    /* Penyederhanaan tampilan isi tabel */

    .dwi-table .badge {
        display: inline-block;
        white-space: nowrap;
        width: auto;
        max-width: none;
        padding: 4px 9px;
        border-radius: 6px;
        font-size: .78rem;
        font-weight: 600;
        line-height: 1.4;
    }

    .dwi-col-klasifikasi {
        min-width: 155px;
    }

    .dwi-col-status {
        min-width: 185px;
    }

    .dwi-col-potensi {
        min-width: 175px;
    }

    .dwi-potensi {
        display: block;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        max-width: 210px;
        font-size: .82rem;
        font-weight: 400;
        color: #64748b;
        line-height: 1.5;
    }

    .dwi-count-value {
        display: inline;
        background: transparent;
        border: none;
        border-radius: 0;
        padding: 0;
        min-width: 0;
        height: auto;
        color: #0f172a;
        font-size: .85rem;
        font-weight: 700;
    }

    .dwi-status-context {
        display: none;
    }


    /* Moda transportasi - icon only */

    .dwi-col-moda {
        min-width: 145px;
    }

    .dwi-moda-list {
        display: flex;
        flex-direction: row;
        flex-wrap: nowrap;
        align-items: center;
        gap: 4px;
        max-width: none;
    }

    .dwi-moda-tag {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 29px;
        height: 29px;
        min-width: 29px;
        flex: 0 0 29px;
        padding: 0;
        gap: 0;
        border-radius: 5px;
        cursor: default;
    }

    .dwi-moda-tag svg {
        display: block;
        width: 17px;
        height: 17px;
        flex-shrink: 0;
    }

    .dwi-moda-meta {
        display: block;
        margin-top: 6px;
        font-size: .72rem;
        line-height: 1.4;
        color: #64748b;
        white-space: nowrap;
    }

    .dwi-moda-sr {
        position: absolute;
        width: 1px;
        height: 1px;
        padding: 0;
        margin: -1px;
        overflow: hidden;
        clip: rect(0, 0, 0, 0);
        white-space: nowrap;
        border: 0;
    }


    /* ==========================================
       COMPACT OVERVIEW AND FILTER TOOLBAR
       ========================================== */

    .dwi-overview {
        padding: 18px 20px;
        border-radius: 10px;
    }

    .dwi-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        margin-bottom: 17px;
        padding-bottom: 16px;
        border-bottom: 1px solid #e7edf4;
    }

    .dwi-heading h2 {
        font-size: 1.06rem;
        font-weight: 650;
        line-height: 1.5;
        color: #0f172a;
    }

    .dwi-heading p {
        margin-top: 4px;
        font-size: .78rem;
        color: #64748b;
        line-height: 1.5;
    }

    /* Total pengajuan */

    .dwi-header-total {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        padding: 9px 13px;
        border: 1px solid #ccece3;
        border-radius: 8px;
        background: #f0fdfa;
        color: #0f766e;
        flex-shrink: 0;
    }

    .dwi-header-total-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .dwi-header-total-icon svg {
        width: 23px;
        height: 23px;
    }

    .dwi-header-total strong {
        display: block;
        font-size: 1.35rem;
        font-weight: 700;
        line-height: 1.2;
        font-variant-numeric: tabular-nums;
    }

    .dwi-header-total small {
        display: block;
        margin-top: 3px;
        font-size: .7rem;
        font-weight: 500;
        white-space: nowrap;
    }

    /* Filter toolbar */

    .dwi-filter-grid {
        display: grid;
        grid-template-columns:
            repeat(3, minmax(0, 1fr)) auto;
        align-items: end;
        gap: 12px;
    }

    .dwi-field-label {
        font-size: .74rem;
        margin-bottom: 6px;
        font-weight: 600;
        color: #475569;
    }

    .dwi-select {
        height: 38px;
        border-radius: 6px;
        font-size: .8rem;
        background-color: #fff;
    }

    .dwi-filter-grid .dwi-heading-actions {
        align-self: end;
        width: auto;
    }

    .dwi-filter-grid .dwi-export {
        min-height: 38px;
        height: 38px;
        padding: 0 13px;
        border-radius: 6px;
        font-size: .77rem;
    }

    .dwi-filter-footer {
        margin-top: 13px;
        gap: 8px;
    }

    .dwi-filter-info {
        font-size: .75rem;
    }

    .dwi-filter-actions {
        gap: 12px;
        position: relative;
    }

    /* Informasi pengajuan */

    .dwi-info-dropdown {
        position: relative;
        margin: 0;
    }

    .dwi-info-dropdown summary {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        cursor: pointer;
        list-style: none;
        font-size: .73rem;
        font-weight: 500;
        color: #64748b;
        padding: 4px 0;
    }

    .dwi-info-dropdown summary:hover {
        color: #0f766e;
    }

    .dwi-info-dropdown summary::-webkit-details-marker {
        display: none;
    }

    .dwi-info-dropdown summary svg {
        width: 14px;
        height: 14px;
        flex-shrink: 0;
    }

    .dwi-info-dropdown[open] summary {
        color: #0f766e;
    }

    .dwi-info-dropdown .dwi-scope-info {
        position: absolute;
        top: calc(100% + 8px);
        right: 0;
        z-index: 10;
        width: min(360px, calc(100vw - 70px));
        margin: 0;
        padding: 13px;
        background: #fff;
        border: 1px solid #dce5ed;
        border-radius: 8px;
        box-shadow: 0 5px 18px rgba(15, 23, 42, .08);
        font-size: .77rem;
        line-height: 1.65;
    }

    /* Responsive */

    @media (max-width: 1100px) {

        .dwi-filter-grid {
            grid-template-columns:
                repeat(3, minmax(0, 1fr));
        }

        .dwi-filter-grid .dwi-heading-actions {
            grid-column: 1 / -1;
            justify-content: flex-end;
        }
    }

    @media (max-width: 768px) {

        .dwi-overview {
            padding: 14px;
        }

        .dwi-heading {
            gap: 10px;
            margin-bottom: 12px;
            padding-bottom: 12px;
        }

        .dwi-heading-content {
            min-width: 0;
            flex: 1 1 180px;
        }

        .dwi-heading h2 {
            font-size: .95rem;
        }

        .dwi-header-total {
            padding: 8px 10px;
        }

        .dwi-filter-grid {
            grid-template-columns: minmax(0, 1fr);
            gap: 10px;
        }

        .dwi-filter-grid .dwi-heading-actions {
            grid-column: auto;
        }

        .dwi-filter-grid .dwi-export {
            width: 100%;
        }

        .dwi-filter-footer {
            align-items: flex-start;
        }

        .dwi-info-dropdown .dwi-scope-info {
            left: 0;
            right: auto;
        }
    }


    /* Header tanpa kartu statistik */

    .dwi-overview {
        padding: 16px 20px;
    }

    .dwi-heading {
        display: block;
        margin-bottom: 14px;
        padding-bottom: 14px;
    }

    .dwi-heading-content {
        width: 100%;
        min-width: 0;
    }

    .dwi-heading h2 {
        margin: 0;
        font-size: 1.06rem;
        line-height: 1.5;
        font-weight: 700;
    }

    .dwi-heading p {
        margin: 4px 0 0;
        font-size: .78rem;
        line-height: 1.5;
    }

    .dwi-filter-footer {
        margin-top: 12px;
    }

    @media (max-width: 768px) {
        .dwi-overview {
            padding: 14px;
        }
    }


    /* =============================================
       DATA WILAYAH FIT TABLE
       ============================================= */

    .dwi-table {
        width: 100% !important;
        min-width: 0 !important;
        max-width: 100% !important;
        table-layout: fixed !important;
    }

    .dwi-table th,
    .dwi-table td {
        box-sizing: border-box;
        min-width: 0 !important;
        padding: 12px 7px !important;
        vertical-align: middle;
        white-space: normal !important;
        overflow-wrap: anywhere;
    }

    .dwi-table th {
        font-size: .68rem !important;
        line-height: 1.4;
    }

    .dwi-table td {
        font-size: .77rem;
        line-height: 1.5;
    }

    /* No. */

    .dwi-table th:nth-child(1),
    .dwi-table td:nth-child(1) {
        width: 4% !important;
        text-align: center;
    }

    /* Provinsi */

    .dwi-table th:nth-child(2),
    .dwi-table td:nth-child(2) {
        width: 9% !important;
    }

    /* Wilayah */

    .dwi-table th:nth-child(3),
    .dwi-table td:nth-child(3) {
        width: 7% !important;
    }

    /* Kabupaten / Kota */

    .dwi-table th:nth-child(4),
    .dwi-table td:nth-child(4) {
        width: 14% !important;
    }

    /* Moda transportasi */

    .dwi-table th:nth-child(5),
    .dwi-table td:nth-child(5) {
        width: 13% !important;
    }

    /* Klasifikasi */

    .dwi-table th:nth-child(6),
    .dwi-table td:nth-child(6) {
        width: 12% !important;
    }

    /* Potensi unggulan */

    .dwi-table th:nth-child(7),
    .dwi-table td:nth-child(7) {
        width: 14% !important;
    }

    /* Jumlah tujuan dan sektor */

    .dwi-table th:nth-child(8),
    .dwi-table td:nth-child(8),
    .dwi-table th:nth-child(9),
    .dwi-table td:nth-child(9) {
        width: 5% !important;
        text-align: center;
    }

    /* Status */

    .dwi-table th:nth-child(10),
    .dwi-table td:nth-child(10) {
        width: 12% !important;
    }

    /* Aksi */

    .dwi-table th:nth-child(11),
    .dwi-table td:nth-child(11) {
        width: 9% !important;
        text-align: center;
    }

    /* Badge menyesuaikan lebar kolom */

    .dwi-table .badge {
        display: inline-block !important;
        max-width: 100% !important;
        min-width: 0 !important;

        white-space: normal !important;
        overflow-wrap: normal;

        font-size: .7rem !important;
        line-height: 1.4;

        padding: 4px 6px !important;
        text-align: center;
    }

    /* Potensi unggulan tetap terbaca */

    .dwi-table .dwi-potensi {
        display: block;
        max-width: 100% !important;
        min-width: 0 !important;

        white-space: normal !important;
        overflow-wrap: anywhere;

        font-size: .75rem;
        line-height: 1.55;
    }

    /* Empat ikon moda tetap sejajar */

    .dwi-table .dwi-moda-list {
        display: flex !important;
        align-items: center;
        flex-wrap: wrap !important;
        gap: 3px !important;

        min-width: 0 !important;
        max-width: 100% !important;
    }

    .dwi-table .dwi-moda-tag {
        width: 23px !important;
        height: 23px !important;
        min-width: 23px !important;
        flex: 0 0 23px !important;

        padding: 3px !important;
    }

    .dwi-table .dwi-moda-tag svg {
        width: 14px !important;
        height: 14px !important;
    }

    /* Nomor laporan dan tipe pengajuan */

    .dwi-table .dwi-report-type {
        max-width: 100%;
        white-space: normal !important;
        font-size: .65rem !important;
    }

    /* Jarak tepi tabel */

    .dwi-table th:first-child,
    .dwi-table td:first-child {
        padding-left: 10px !important;
    }

    .dwi-table th:last-child,
    .dwi-table td:last-child {
        padding-right: 12px !important;
    }

    /* Tombol aksi tidak keluar dari kolom */

    .dwi-table td:last-child > div {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        align-items: center;
        gap: 4px;
    }

    /* Pada layar kecil, prioritaskan keterbacaan.
       Scroll hanya diaktifkan jika diperlukan. */

    @media (max-width: 1150px) {

        .dwi-table {
            min-width: 980px !important;
        }

    }


    /* =============================================
       DWI HEADER BADGE ALIGNMENT
       ============================================= */

    /* Header tidak boleh terpotong di tengah kata */

    .dwi-table th {
        white-space: normal !important;
        overflow-wrap: normal !important;
        word-break: normal !important;
        hyphens: none !important;

        font-size: .68rem !important;
        line-height: 1.45;
        vertical-align: middle;
    }

    /* Penyesuaian lebar seluruh kolom: total 100% */

    .dwi-table th:nth-child(1),
    .dwi-table td:nth-child(1) {
        width: 3% !important;
    }

    .dwi-table th:nth-child(2),
    .dwi-table td:nth-child(2) {
        width: 9% !important;
    }

    .dwi-table th:nth-child(3),
    .dwi-table td:nth-child(3) {
        width: 7% !important;
    }

    .dwi-table th:nth-child(4),
    .dwi-table td:nth-child(4) {
        width: 13% !important;
    }

    .dwi-table th:nth-child(5),
    .dwi-table td:nth-child(5) {
        width: 12% !important;
    }

    .dwi-table th:nth-child(6),
    .dwi-table td:nth-child(6) {
        width: 12% !important;
    }

    .dwi-table th:nth-child(7),
    .dwi-table td:nth-child(7) {
        width: 11% !important;
    }

    /* Jumlah tujuan dan sektor */

    .dwi-table th:nth-child(8),
    .dwi-table td:nth-child(8),
    .dwi-table th:nth-child(9),
    .dwi-table td:nth-child(9) {
        width: 6% !important;
        text-align: center !important;
        padding-left: 3px !important;
        padding-right: 3px !important;
    }

    /* Status pengajuan */

    .dwi-table th:nth-child(10),
    .dwi-table td:nth-child(10) {
        width: 15% !important;
        text-align: left !important;
    }

    /* Aksi */

    .dwi-table th:nth-child(11),
    .dwi-table td:nth-child(11) {
        width: 6% !important;
    }

    /* Badge klasifikasi dan status rata kiri */

    .dwi-table .badge {
        display: inline-block !important;

        width: auto !important;
        max-width: 100% !important;

        text-align: left !important;
        white-space: normal !important;
        word-break: normal !important;
        overflow-wrap: normal !important;
        hyphens: none !important;

        padding: 4px 7px !important;
        font-size: .7rem !important;
        line-height: 1.5;
        border-radius: 5px;
    }

    .dwi-table td:nth-child(10) .badge {
        text-align: left !important;
    }

    /* Header jumlah dibuat maksimal dua baris
       selama lebar kolom mencukupi */

    .dwi-table th:nth-child(8),
    .dwi-table th:nth-child(9) {
        word-break: keep-all !important;
        overflow-wrap: normal !important;
    }

</style>


<div class="dwi-page">

    {{-- ================================================= --}}
    {{-- HEADER, RINGKASAN, DAN FILTER --}}
    {{-- ================================================= --}}

    <section class="dwi-panel dwi-overview">

        <div class="dwi-heading">

            <div class="dwi-heading-content">

                <h2>Daftar Pengajuan Wilayah</h2>

                <p>
                    Kelola dan pantau pengajuan konektivitas
                    regional berdasarkan wilayah dan moda transportasi.
                </p>

            </div>



        </div>


        {{-- Ringkasan data --}}

        {{-- Informasi cakupan data --}}




        {{-- ================================================= --}}
        {{-- FORM FILTER --}}
        {{-- ================================================= --}}

        <form
            class="dwi-filter-form"
            method="GET"
            action="{{ route('data-wilayah.index') }}"
        >

            @if ($filter['q'] !== '')

                <input
                    type="hidden"
                    name="q"
                    value="{{ $filter['q'] }}"
                >

            @endif

            <div class="dwi-filter-grid">

                {{-- Wilayah --}}

                <label class="dwi-field">

                    <span class="dwi-field-label">
                        Wilayah
                    </span>

                    <select
                        class="dwi-select"
                        name="wilayah"
                        data-autosubmit
                        aria-label="Filter wilayah"
                    >

                        <option value="">
                            Semua Wilayah
                        </option>

                        @foreach ($wilayah as $w)

                            <option
                                value="{{ $w->id_wilayah }}"
                                @selected(
                                    $filter['wilayah'] ===
                                    (int) $w->id_wilayah
                                )
                            >
                                {{ $w->nama_wilayah }}
                            </option>

                        @endforeach

                    </select>

                </label>


                {{-- Klasifikasi --}}

                <label class="dwi-field">

                    <span class="dwi-field-label">
                        Klasifikasi Wilayah
                    </span>

                    <select
                        class="dwi-select"
                        name="klasifikasi"
                        data-autosubmit
                        aria-label="Filter klasifikasi"
                    >

                        <option value="">
                            Semua Klasifikasi
                        </option>

                        @foreach ($klasifikasi as $nilai => $label)

                            <option
                                value="{{ $nilai }}"
                                @selected(
                                    $filter['klasifikasi'] === $nilai
                                )
                            >
                                {{ $label }}
                            </option>

                        @endforeach

                    </select>

                </label>


                {{-- Status --}}

                <label class="dwi-field">

                    <span class="dwi-field-label">
                        Status Pengajuan
                    </span>

                    <select
                        class="dwi-select"
                        name="status"
                        data-autosubmit
                        aria-label="Filter status pengajuan"
                    >

                        <option value="">
                            Semua Status
                        </option>

                        @foreach ($pilihanStatus as $status)

                            <option
                                value="{{ $status }}"
                                @selected(
                                    $filter['status'] === $status
                                )
                            >
                                {{ $status }}
                            </option>

                        @endforeach

                    </select>

                </label>


<div class="dwi-heading-actions">

                <a
                    class="dwi-export"
                    href="{{ route(
                        'data-wilayah.export',
                        array_filter([
                            'q' => $filter['q'],
                            'wilayah' => $filter['wilayah'],
                            'klasifikasi' => $filter['klasifikasi'],
                            'status' => $filter['status'],
                        ], fn ($nilai) =>
                            $nilai !== null &&
                            $nilai !== ''
                        )
                    ) }}"
                >

                    <svg
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.8"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        aria-hidden="true"
                    >
                        <path d="M14 3H7a2 2 0 00-2 2v14a2 2 0 002 2h10a2 2 0 002-2V8l-5-5z"/>
                        <path d="M14 3v5h5M9 13h6M9 17h6M9 9h2"/>
                    </svg>

                    Unduh Excel

                </a>

            </div>
</div>


            <div class="dwi-filter-footer">

                <div class="dwi-filter-info">

                    <svg
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.8"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        aria-hidden="true"
                    >
                        <path d="M4 7h16M7 12h10M10 17h4"/>
                    </svg>

                    <span>

                        Menampilkan

                        <strong>
                            {{ $data->count() }}
                        </strong>

                        dari

                        <strong>
                            {{ number_format(
                                $data->total(),
                                0,
                                ',',
                                '.'
                            ) }}
                        </strong>

                        pengajuan

                    </span>

                    @if ($lingkup)

                        <span class="dwi-scope-label">
                            {{ $lingkup }}
                        </span>

                    @endif

                    @if ($filter['q'] !== '')

                        <span class="dwi-scope-label">

                            Pencarian:
                            {{ $filter['q'] }}

                        </span>

                    @endif

                </div>


                <div class="dwi-filter-actions">
<details class="dwi-info-dropdown">

    <summary>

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
            <path d="M12 11v5M12 8h.01"/>
        </svg>

        Informasi Pengajuan

    </summary>

<div class="dwi-scope-info">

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
                <path d="M12 11v5M12 8h.01"/>
            </svg>

            <div>

                @if ($penggunaModa)

                    <strong>
                        Cakupan Moda
                        {{ $pengguna->moda?->nama_moda ?? '-' }}
                    </strong>

                    Data moda, jumlah tujuan, dan status
                    pengajuan ditampilkan sesuai kewenangan
                    moda Anda.

                @else

                    <strong>
                        Informasi Pengajuan Wilayah
                    </strong>

                    Setiap nomor laporan mewakili satu pengajuan.
                    Satu pengajuan dapat memiliki beberapa tujuan
                    dan moda transportasi tanpa menduplikasi laporan.

                @endif

            </div>

        </div>
</details>

                    @if ($adaFilter)

                        <a
                            class="dwi-reset"
                            href="{{ route('data-wilayah.index') }}"
                        >

                            <svg
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.8"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                aria-hidden="true"
                            >
                                <path d="M3 12a9 9 0 109-9 9 9 0 00-7 3"/>
                                <path d="M3 4v6h6"/>
                            </svg>

                            Atur Ulang Filter

                        </a>

                    @endif

                    <noscript>

                        <button
                            type="submit"
                            class="btn btn-outline"
                        >
                            Terapkan
                        </button>

                    </noscript>

                </div>

            </div>

        </form>

    </section>


    {{-- ================================================= --}}
    {{-- TABEL PENGAJUAN --}}
    {{-- ================================================= --}}

    <section class="dwi-panel dwi-table-panel">

        <div class="dwi-table-heading">

            <div>

                <h2>Data Pengajuan</h2>

                <p>
                    Daftar laporan pengajuan wilayah yang terdaftar.
                </p>

            </div>

            <span class="dwi-table-total">

                {{ number_format(
                    $data->total(),
                    0,
                    ',',
                    '.'
                ) }}

                pengajuan

            </span>

        </div>


        <div
            class="dwi-table-scroll"
            tabindex="0"
            role="region"
            aria-label="Tabel data pengajuan wilayah"
        >

            <table class="dwi-table">

                <thead>

                    <tr>

                        <th
                            scope="col"
                            class="dwi-col-no dwi-number"
                        >
                            No
                        </th>

                        <th
                            scope="col"
                            class="dwi-col-provinsi"
                        >
                            Provinsi
                        </th>

                        <th
                            scope="col"
                            class="dwi-col-wilayah"
                        >
                            Wilayah
                        </th>

                        <th
                            scope="col"
                            class="dwi-col-kabupaten"
                        >
                            Kabupaten / Kota
                        </th>

                        <th
                            scope="col"
                            class="dwi-col-moda"
                        >
                            Moda Transportasi
                        </th>

                        <th
                            scope="col"
                            class="dwi-col-klasifikasi"
                        >
                            Klasifikasi Wilayah
                        </th>

                        <th
                            scope="col"
                            class="dwi-col-potensi"
                        >
                            Potensi Unggulan
                        </th>

                        <th
                            scope="col"
                            class="dwi-col-count dwi-number"
                        >
                            Jml. Tujuan
                        </th>

                        <th
                            scope="col"
                            class="dwi-col-count dwi-number"
                        >
                            Jml. Sektor
                        </th>

                        <th
                            scope="col"
                            class="dwi-col-status"
                        >
                            Status
                        </th>

                        <th
                            scope="col"
                            class="dwi-col-actions dwi-number"
                        >
                            Aksi
                        </th>

                    </tr>

                </thead>


                <tbody>

                    @forelse ($data as $row)

                        @php
                            $pemda = $row->pemda;
                            $rute = $row->rute;
                            $isi = $rute ?? $pemda;

                            $nama = $pemda->kabKota->nama_kab_kota;

                            /*
                             * Cakupan moda berasal dari
                             * proyeksi DataWilayahController.
                             */

                            $relasiModa = $rute
                                ? $rute->ruteModa
                                : collect();

                            $daftarModa = $relasiModa
                                ->map(
                                    fn ($rm) =>
                                        $rm->moda?->nama_moda
                                )
                                ->filter()
                                ->unique()
                                ->values();

                            /*
                             * Pembatasan tambahan untuk
                             * pengguna dengan role Moda.
                             */

                            if ($penggunaModa) {

                                $relasiModa = $relasiModa
                                    ->filter(
                                        fn ($rm) =>
                                            (int) $rm->id_moda ===
                                            (int) $pengguna->id_moda
                                    )
                                    ->values();

                                $daftarModa = $relasiModa
                                    ->map(
                                        fn ($rm) =>
                                            $rm->moda?->nama_moda
                                    )
                                    ->filter()
                                    ->unique()
                                    ->values();
                            }

                            /*
                             * Kompatibilitas laporan
                             * single moda lama.
                             */

                            if (
                                $rute &&
                                $daftarModa->isEmpty() &&
                                !$rute->is_multimoda &&
                                $rute->moda &&
                                (
                                    !$penggunaModa ||
                                    (int) $rute->id_moda ===
                                    (int) $pengguna->id_moda
                                )
                            ) {
                                $daftarModa = collect([
                                    $rute->moda->nama_moda,
                                ]);
                            }

                            $jumlahModa = $daftarModa->count();

                            $isMultimoda = $rute
                                && (bool) $rute->is_multimoda;

                            /*
                             * Jumlah tujuan menggunakan
                             * relasi yang telah disiapkan
                             * oleh controller.
                             */

                            $jumlahTujuan = $isi->jumlah_tujuan;

                            if ($rute) {

                                if (
                                    $rute->relationLoaded(
                                        'detailTujuan'
                                    )
                                ) {
                                    $jumlahTujuan =
                                        $rute->detailTujuan->count();

                                } elseif (
                                    $rute->relationLoaded('tujuan')
                                ) {
                                    $jumlahTujuan =
                                        $rute->tujuan->count();
                                }
                            }

                            /*
                             * Detail tetap mengacu pada
                             * ID laporan induk.
                             */

                            $tautan = $rute
                                ? route('data-wilayah.show', [
                                    $pemda->id_pemda,
                                    'pengajuan' =>
                                        $rute->id_rute_subsidi,
                                ])
                                : route(
                                    'data-wilayah.show',
                                    $pemda->id_pemda
                                );

                            $namaModaRevisi = $row->revisi
                                ->pluck('moda.nama_moda')
                                ->filter()
                                ->unique()
                                ->implode(', ');
                        @endphp


                        <tr
                            @if ($rute)
                                data-id-laporan="{{ $rute->id_rute_subsidi }}"
                                data-jumlah-moda="{{ $jumlahModa }}"
                                data-jumlah-tujuan="{{ $jumlahTujuan }}"
                            @endif
                        >

                            {{-- Nomor --}}

                            <td
                                class="dwi-number"
                                data-label="No"
                            >

                                <span class="dwi-row-number">

                                    {{ $data->firstItem() + $loop->index }}

                                </span>

                            </td>


                            {{-- Provinsi --}}

                            <td data-label="Provinsi">

                                <span class="dwi-province">

                                    {{ $pemda->kabKota->provinsi->nama_provinsi }}

                                </span>

                            </td>


                            {{-- Wilayah --}}

                            <td data-label="Wilayah">

                                <span class="dwi-region">

                                    {{ $pemda->kabKota->wilayah->nama_wilayah }}

                                </span>

                            </td>


                            {{-- Kabupaten / Kota --}}

                            <td data-label="Kabupaten / Kota">

                                <div class="dwi-report">

                                    <a
                                        class="dwi-report-name"
                                        href="{{ $tautan }}"
                                        title="Lihat detail {{ $nama }}"
                                    >

                                        {{ $nama }}

                                    </a>

                                    @if ($rute)

                                        <span class="dwi-report-number">

                                            {{ $rute->nomor_laporan }}

                                        </span>

                                        <span class="dwi-report-type {{ $isMultimoda ? 'is-multimoda' : '' }}">

                                            @if ($isMultimoda)

                                                <svg
                                                    viewBox="0 0 24 24"
                                                    fill="none"
                                                    stroke="currentColor"
                                                    stroke-width="1.8"
                                                    stroke-linecap="round"
                                                    stroke-linejoin="round"
                                                    aria-hidden="true"
                                                >
                                                    <rect x="3" y="3" width="7" height="7" rx="1"/>
                                                    <rect x="14" y="3" width="7" height="7" rx="1"/>
                                                    <rect x="3" y="14" width="7" height="7" rx="1"/>
                                                    <rect x="14" y="14" width="7" height="7" rx="1"/>
                                                </svg>

                                                Multimoda

                                            @else

                                                <svg
                                                    viewBox="0 0 24 24"
                                                    fill="none"
                                                    stroke="currentColor"
                                                    stroke-width="1.8"
                                                    stroke-linecap="round"
                                                    stroke-linejoin="round"
                                                    aria-hidden="true"
                                                >
                                                    <rect x="5" y="5" width="14" height="14" rx="2"/>
                                                </svg>

                                                Moda Tunggal

                                            @endif

                                        </span>

                                    @endif

                                </div>

                            </td>


                            {{-- Moda transportasi --}}

                            <td data-label="Moda">

                                @if ($daftarModa->isNotEmpty())

                                    <div class="dwi-moda-list">

                                        @foreach ($daftarModa as $namaModa)

                                            @php
                                                $slugModa =
                                                    \Illuminate\Support\Str::slug(
                                                        $namaModa
                                                    );
                                            @endphp

                                            <span
                                                class="dwi-moda-tag dwi-moda-{{ $slugModa }}"
                                                title="Moda {{ $namaModa }}"
                                            >

                                                {!! $renderIkonModa($namaModa) !!}
                                                <span class="dwi-moda-sr">{{ $namaModa }}</span>

                                            </span>

                                        @endforeach

                                    </div>

                                    <small class="dwi-moda-meta">

                                        {{ $jumlahModa }} moda

                                        @if ($jumlahTujuan !== null)

                                            &middot;

                                            {{ $jumlahTujuan }} tujuan

                                        @endif

                                    </small>

                                @else

                                    <span class="dwi-muted">-</span>

                                @endif

                            </td>


                            {{-- Klasifikasi --}}

                            <td data-label="Klasifikasi Wilayah">

                                <span class="badge badge-{{ \Illuminate\Support\Str::slug($isi->klasifikasi_label) }}">

                                    {{ $isi->klasifikasi_label }}

                                </span>

                            </td>


                            {{-- Potensi unggulan --}}

                            <td data-label="Potensi Unggulan Daerah">

                                <div
                                    class="dwi-potensi"
                                    title="{{ $isi->potensi_ringkas }}"
                                >

                                    {{ $isi->potensi_ringkas !== ''
                                        ? $isi->potensi_ringkas
                                        : '-'
                                    }}

                                </div>

                            </td>


                            {{-- Jumlah tujuan --}}

                            <td
                                class="dwi-number"
                                data-label="Jml Tujuan"
                            >

                                <strong class="dwi-count-value">

                                    {{ $jumlahTujuan ?? '-' }}

                                </strong>

                            </td>


                            {{-- Jumlah sektor --}}

                            <td
                                class="dwi-number"
                                data-label="Jml Sektor"
                            >

                                <strong class="dwi-count-value">

                                    {{ $isi->jumlah_sektor }}

                                </strong>

                            </td>


                            {{-- Status pengajuan --}}

                            <td data-label="Status">

                                <span class="badge {{ $row->kelas }}">

                                    {{ $row->status }}

                                </span>

                                @if ($rute)

                                    <small class="dwi-status-context">

                                        {{ $penggunaModa
                                            ? 'Status moda'
                                            : 'Status laporan'
                                        }}

                                    </small>

                                @endif

                                @if ($row->revisi->isNotEmpty())

                                    <small class="dwi-revision">

                                        <svg
                                            viewBox="0 0 24 24"
                                            fill="none"
                                            stroke="currentColor"
                                            stroke-width="1.8"
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            aria-hidden="true"
                                        >
                                            <path d="M12 3L2 20h20L12 3z"/>
                                            <path d="M12 9v5M12 17h.01"/>
                                        </svg>

                                        <span>

                                            INTRAM meminta revisi

                                            @if ($namaModaRevisi !== '')

                                                moda {{ $namaModaRevisi }}

                                            @endif

                                        </span>

                                    </small>

                                @endif

                            </td>


                            {{-- Aksi --}}

                            <td data-label="Aksi">

                                <div class="dwi-actions">

                                    {{-- Lihat detail --}}

                                    <a
                                        class="dwi-action dwi-action-view"
                                        href="{{ $tautan }}"
                                        title="Lihat detail"
                                        aria-label="Lihat detail {{ $nama }} {{ $rute?->nomor_laporan ?? '' }}"
                                    >

                                        <svg
                                            viewBox="0 0 24 24"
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

                                    </a>


                                    {{-- Hapus pengajuan --}}

                                    @if (
                                        $rute &&
                                        ($pengguna->isSuperAdmin() || (!$penggunaModa && $row->bisaHapus))
                                    )

                                        <form
                                            method="POST"
                                            action="{{ $pengguna->isSuperAdmin()
                                                ? route('data-wilayah.destroy-admin', [$pemda->id_pemda, $rute->id_rute_subsidi])
                                                : route('data-wilayah.destroy', $pemda->id_pemda) }}"
                                            data-confirm="{{ $pengguna->isSuperAdmin() ? 'PERMANEN: Seluruh verifikasi, CHR, snapshot, SRT, revisi dan potensi terkait akan dihapus. ' : '' }}Hapus seluruh pengajuan {{ $rute->nomor_laporan }} milik {{ $nama }}? Semua moda, tujuan, dan dokumen yang terkait dengan laporan ini akan ikut dihapus. Pengajuan lain dan data wilayah tetap tersimpan."
                                        >

                                            @csrf

                                            @method('DELETE')

                                            <input
                                                type="hidden"
                                                name="pengajuan"
                                                value="{{ $rute->id_rute_subsidi }}"
                                            >

                                            <button
                                                type="submit"
                                                class="dwi-action dwi-action-delete"
                                                title="Hapus pengajuan"
                                                aria-label="Hapus pengajuan {{ $rute->nomor_laporan }}"
                                            >

                                                <svg
                                                    viewBox="0 0 24 24"
                                                    fill="none"
                                                    stroke="currentColor"
                                                    stroke-width="1.8"
                                                    stroke-linecap="round"
                                                    stroke-linejoin="round"
                                                    aria-hidden="true"
                                                >
                                                    <path d="M4 7h16M10 11v6M14 11v6M6 7l1 12a2 2 0 002 2h6a2 2 0 002-2l1-12M9 7V4h6v3"/>
                                                </svg>

                                            </button>

                                        </form>

                                    @endif

                                </div>

                            </td>

                        </tr>


                    @empty

                        <tr>

                            <td
                                colspan="11"
                                class="dwi-empty"
                            >

                                <div class="dwi-empty-content">

                                    <span class="dwi-empty-icon">

                                        <svg
                                            viewBox="0 0 24 24"
                                            fill="none"
                                            stroke="currentColor"
                                            stroke-width="1.7"
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            aria-hidden="true"
                                        >
                                            <circle cx="10.5" cy="10.5" r="6.5"/>
                                            <path d="M16 16l5 5"/>
                                            <path d="M8 10.5h5"/>
                                        </svg>

                                    </span>

                                    <strong>
                                        Data tidak ditemukan
                                    </strong>

                                    <p>
                                        Tidak ada pengajuan yang
                                        sesuai dengan pencarian
                                        atau filter saat ini.
                                    </p>

                                    @if ($adaFilter)

                                        <a
                                            class="dwi-reset"
                                            href="{{ route('data-wilayah.index') }}"
                                        >
                                            Atur Ulang Filter
                                        </a>

                                    @endif

                                </div>

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>


        {{-- ================================================= --}}
        {{-- FOOTER DAN PAGINATION --}}
        {{-- ================================================= --}}

        <div class="dwi-table-footer">

            <p class="dwi-footer-info">

                @if ($data->total() > 0)

                    Menampilkan

                    <strong>

                        {{ $data->firstItem() }}-{{ $data->lastItem() }}

                    </strong>

                    dari

                    <strong>

                        {{ number_format(
                            $data->total(),
                            0,
                            ',',
                            '.'
                        ) }}

                    </strong>

                    pengajuan

                @else

                    Tidak ada pengajuan

                @endif

            </p>


            @if ($data->lastPage() > 1)

                <nav
                    class="dwi-pagination"
                    aria-label="Halaman data pengajuan"
                >

                    {{-- Halaman sebelumnya --}}

                    @if ($data->onFirstPage())

                        <span
                            class="dwi-page-link is-disabled"
                            aria-hidden="true"
                        >

                            <svg
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.8"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                            >
                                <path d="m15 18-6-6 6-6"/>
                            </svg>

                        </span>

                    @else

                        <a
                            class="dwi-page-link"
                            href="{{ $data->previousPageUrl() }}"
                            aria-label="Halaman sebelumnya"
                        >

                            <svg
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.8"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                aria-hidden="true"
                            >
                                <path d="m15 18-6-6 6-6"/>
                            </svg>

                        </a>

                    @endif


                    {{-- Nomor halaman --}}

                    @foreach ($halaman as $h)

                        @if ($h === '...')

                            <span class="dwi-page-gap">
                                &hellip;
                            </span>

                        @elseif ($h === $data->currentPage())

                            <span
                                class="dwi-page-link active"
                                aria-current="page"
                            >

                                {{ $h }}

                            </span>

                        @else

                            <a
                                class="dwi-page-link"
                                href="{{ $data->url($h) }}"
                                aria-label="Halaman {{ $h }}"
                            >

                                {{ $h }}

                            </a>

                        @endif

                    @endforeach


                    {{-- Halaman berikutnya --}}

                    @if ($data->hasMorePages())

                        <a
                            class="dwi-page-link"
                            href="{{ $data->nextPageUrl() }}"
                            aria-label="Halaman berikutnya"
                        >

                            <svg
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.8"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                aria-hidden="true"
                            >
                                <path d="m9 18 6-6-6-6"/>
                            </svg>

                        </a>

                    @else

                        <span
                            class="dwi-page-link is-disabled"
                            aria-hidden="true"
                        >

                            <svg
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.8"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                            >
                                <path d="m9 18 6-6-6-6"/>
                            </svg>

                        </span>

                    @endif

                </nav>

            @endif

        </div>

    </section>

</div>

@endsection
