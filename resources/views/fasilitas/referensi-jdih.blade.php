@extends('layouts.app')
@section('title', 'Fasilitas Transportasi - Referensi JDIH')
@section('content')
<style>
    .ft-jdih .jdih-modes { display:grid !important; grid-template-columns:repeat(4,minmax(0,1fr)); gap:12px; margin:16px 0; }
    .ft-jdih .jdih-mode { display:flex; flex-direction:column; align-items:flex-start; gap:5px; padding:14px; border:1px solid #dbe4e8; border-radius:10px; text-decoration:none; color:inherit; min-width:0; }
    .ft-jdih .jdih-mode[aria-current="page"] { border-color:#0d9488; background:#f0fdfa; color:#0f766e; }
    .ft-jdih .jdih-mode:hover { border-color:#0d9488; }
    .ft-jdih .jdih-mode strong { font-size:22px; line-height:1.2; }
    .ft-jdih .jdih-mode small { color:#64748b; }
    .ft-jdih .jdih-metadata { display:grid; gap:6px; margin-top:8px; }
    .ft-jdih .jdih-metadata p { margin:0; line-height:1.5; }
    .ft-jdih .jdih-apply { background:#0f766e; border-color:#0f766e; color:white; }
    .ft-jdih .jdih-route summary { cursor:pointer; color:#0f766e; font-weight:600; }
    .ft-jdih .jdih-route[open] summary { margin-bottom:6px; }
    .ft-jdih .jdih-route p { margin:0; line-height:1.5; overflow-wrap:anywhere; }
    .ft-jdih .jdih-route[open] .jdih-preview { display:none; }
    .ft-jdih .jdih-route:not([open]) .jdih-close { display:none; }
    .ft-jdih .jdih-route[open] .jdih-open { display:none; }
    .ft-jdih .table-data td { vertical-align:top; line-height:1.45; }
    @media(max-width:650px) { .ft-jdih .jdih-modes { grid-template-columns:1fr; } }
    .ft-jdih .jdih-terminal-summary { display:grid; grid-template-columns:repeat(3,minmax(0,1fr)); gap:10px; margin:14px 0; }
    .ft-jdih .jdih-terminal-summary > div { border:1px solid #dbe4e8; border-radius:8px; padding:12px; }
    .ft-jdih .jdih-terminal-summary strong { display:block; font-size:21px; }
    .ft-jdih .jdih-terminal-detail dl { display:grid; grid-template-columns:minmax(100px,1fr) minmax(150px,2fr); gap:5px 12px; margin:8px 0; }
    .ft-jdih .jdih-terminal-detail dd { margin:0; overflow-wrap:anywhere; }
    .ft-jdih .jdih-terminal-detail dt { font-weight:600; }
    .ft-jdih .jdih-status-ok { color:#0f766e; font-weight:600; }
    .ft-jdih .jdih-status-review { color:#92400e; font-weight:600; }
    .ft-jdih .jdih-status-conflict { color:#b91c1c; font-weight:600; }
    @media(max-width:650px) { .ft-jdih .jdih-terminal-summary { grid-template-columns:1fr; } }
/* IAS V77A1 */
.ft-jdih .jdih-action, .jdih-action { display:inline-flex; align-items:center; justify-content:center; padding:7px 12px; border:1px solid transparent; border-radius:6px; font-weight:600; font-size:13px; line-height:1.4; text-decoration:none; cursor:pointer; color:#fff; }
.jdih-action-add, .jdih-action-save { background:#0f766e; color:#fff!important; }
.jdih-action-edit { background:#fbbf24; color:#422006!important; }
.jdih-action-delete { background:#b91c1c; color:#fff!important; }
.jdih-action-restore { background:#15803d; color:#fff!important; }
.jdih-action:hover { filter:brightness(.92); }
.jdih-action:focus-visible { outline:2px solid #2563eb; outline-offset:2px; }

/* =====================================================
   IAS JDIH UI V79
===================================================== */

.ft-jdih {
    color: #334155;
}

.ft-jdih > div:first-child h1 {
    color: #18324f;
    font-size: 21px;
    font-weight: 700;
    margin-bottom: 5px;
}

.ft-jdih > div:first-child p {
    color: #64748b;
    font-size: 13px;
}

/* Tab utama */

.jdih-main-tabs {
    gap: 24px !important;
    border-bottom-color: #e2e8f0 !important;
}

.jdih-main-tabs a {
    padding: 12px 5px !important;
    font-size: 13px;
}

.jdih-main-tabs a[aria-current="page"] {
    color: #087f83 !important;
    border-bottom-color: #087f83 !important;
}

/* Panel */

.ft-jdih .box {
    border: 1px solid #e2e8f0;
    border-radius: 11px;
    box-shadow: 0 2px 9px rgba(15,23,42,.035);
}

.ft-jdih section.box {
    padding: 20px !important;
    margin-bottom: 18px !important;
}

.ft-jdih h2 {
    color: #18324f;
    font-size: 16px;
    font-weight: 700;
}

/* Kartu moda */

.ft-jdih .jdih-modes {
    gap: 12px !important;
    margin: 18px 0 !important;
}

.ft-jdih .jdih-mode {
    padding: 17px !important;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    background: #fff;
    transition: border-color .2s, background .2s, box-shadow .2s;
}

.ft-jdih .jdih-mode:hover {
    border-color: #0d9488;
    background: #f8fcfb;
    box-shadow: 0 3px 10px rgba(13,148,136,.07);
}

.ft-jdih .jdih-mode[aria-current="page"] {
    background: #effaf8;
    border: 1px solid #087f83;
    box-shadow: 0 0 0 2px rgba(8,127,131,.06);
    color: #087f83;
}

.ft-jdih .jdih-mode strong {
    color: #18324f;
    font-size: 25px;
    font-weight: 750;
}

.ft-jdih .jdih-mode[aria-current="page"] strong {
    color: #087f83;
}

.ft-jdih .jdih-mode small {
    color: #8190a2;
    font-size: 11px;
}

/* Form filter */

.ft-jdih form[method="GET"] {
    gap: 13px !important;
}

.ft-jdih form[method="GET"] label {
    color: #334155;
    font-size: 12px;
    font-weight: 600;
}

.ft-jdih form[method="GET"] input,
.ft-jdih form[method="GET"] select {
    width: 100%;
    min-height: 39px;
    box-sizing: border-box;
    padding: 8px 11px !important;
    margin-top: 6px !important;
    border: 1px solid #d4dee8;
    border-radius: 7px;
    background: #fff;
    color: #1e293b;
    font-size: 12px;
    outline: none;
}

.ft-jdih form[method="GET"] input:focus,
.ft-jdih form[method="GET"] select:focus {
    border-color: #0d9488;
    box-shadow: 0 0 0 3px rgba(13,148,136,.10);
}

/* Tombol */

.ft-jdih .jdih-action,
.ft-jdih .btn {
    min-height: 35px;
    padding: 8px 13px;
    border-radius: 7px;
    font-size: 12px;
    font-weight: 600;
    transition: .2s;
}

.ft-jdih .jdih-action-add,
.ft-jdih .jdih-action-save,
.ft-jdih .jdih-apply {
    color: #fff !important;
    background: #087f83;
    border-color: #087f83;
}

.ft-jdih .jdih-action-add:hover,
.ft-jdih .jdih-action-save:hover,
.ft-jdih .jdih-apply:hover {
    background: #076c70;
}

.ft-jdih .jdih-action-edit {
    background: #fff7e6;
    border-color: #f3d28a;
    color: #946200 !important;
}

.ft-jdih .jdih-action-restore {
    background: #ecfdf3;
    border-color: #bbf7d0;
    color: #15803d !important;
}

.ft-jdih .jdih-action-delete {
    background: #fef2f2;
    border-color: #fecaca;
    color: #b91c1c !important;
}

/* Metadata */

.ft-jdih .jdih-metadata {
    margin-top: 14px;
    padding: 13px 15px;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    background: #f8fafc;
    gap: 7px;
}

.ft-jdih .jdih-metadata p {
    color: #475569;
    font-size: 12px;
}

.ft-jdih .jdih-metadata strong {
    color: #334155;
}

/* Ringkasan terminal */

.ft-jdih .jdih-terminal-summary > div {
    background: #f8fafc;
    border-color: #e2e8f0;
    border-radius: 9px;
}

.ft-jdih .jdih-terminal-summary strong {
    color: #18324f;
    margin-top: 5px;
}

.ft-jdih .jdih-status-ok {
    color: #15803d !important;
}

.ft-jdih .jdih-status-review {
    color: #a16207 !important;
}

.ft-jdih .jdih-status-conflict {
    color: #b91c1c !important;
}

/* Tabel */

.ft-jdih .table-box {
    overflow-x: auto;
    border: 1px solid #e8edf2;
    border-radius: 8px;
}

.ft-jdih .table-data {
    border-collapse: separate;
    border-spacing: 0;
}

.ft-jdih .table-data thead th {
    padding: 12px 13px;
    background: #f4f7fa;
    color: #334155;
    font-size: 12px;
    font-weight: 700;
    border-bottom: 1px solid #e2e8f0;
    white-space: nowrap;
}

.ft-jdih .table-data tbody td {
    padding: 12px 13px;
    color: #475569;
    font-size: 12px;
    border-bottom: 1px solid #edf1f5;
}

.ft-jdih .table-data tbody tr:hover {
    background: #f8fbfc;
}

.ft-jdih .table-data tbody tr:last-child td {
    border-bottom: none;
}

.ft-jdih .table-data strong {
    color: #18324f;
}

.ft-jdih .jdih-route summary {
    color: #087f83;
    font-size: 12px;
    cursor: pointer;
}

.ft-jdih .jdih-route p {
    color: #475569;
    font-size: 12px;
}

/* Pagination */

.ft-jdih .table-foot {
    padding: 15px 0 0 !important;
}

.ft-jdih .pager-num {
    gap: 5px;
}

.ft-jdih .pager-num .pg {
    border-radius: 6px;
}

/* Responsive */

@media(max-width:900px) {
    .ft-jdih .jdih-modes {
        grid-template-columns: repeat(2,minmax(0,1fr)) !important;
    }
}

@media(max-width:600px) {
    .ft-jdih section.box {
        padding: 14px !important;
    }

    .ft-jdih .jdih-modes {
        grid-template-columns: 1fr !important;
    }

    .ft-jdih form[method="GET"] {
        flex-direction: column;
        align-items: stretch !important;
    }

    .ft-jdih form[method="GET"] label {
        width: 100%;
        min-width: 0 !important;
    }

    .ft-jdih form[method="GET"] button,
    .ft-jdih form[method="GET"] > a {
        width: 100%;
        box-sizing: border-box;
        text-align: center;
    }

    .ft-jdih .jdih-terminal-detail dl {
        grid-template-columns: 1fr;
        gap: 3px;
    }
}

/* END IAS JDIH UI V79 */


/* IAS JDIH UI V80 */
.ft-jdih .jdih-dataset-heading {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    flex-wrap: wrap;
    margin-bottom: 12px;
}

.ft-jdih .jdih-dataset-heading h2 {
    margin: 0;
    color: #18324f;
    font-size: 17px;
    font-weight: 700;
}

.ft-jdih .jdih-dataset-heading .jdih-action {
    flex-shrink: 0;
    white-space: nowrap;
}

@media(max-width:600px) {
    .ft-jdih .jdih-dataset-heading {
        align-items: flex-start;
    }

    .ft-jdih .jdih-dataset-heading .jdih-action {
        width: 100%;
        box-sizing: border-box;
        text-align: center;
    }
}
/* END IAS JDIH UI V80 */



/* =====================================================
   IAS JDIH FINAL TABLE LAYOUT
   ===================================================== */

.ft-jdih > section.box.box-table {
    width: 100%;
    max-width: 100%;
    padding: 0 !important;
    box-sizing: border-box;
    overflow: hidden;
}

/* Area informasi dan tabel menggunakan batas yang sama */
.ft-jdih section.box.box-table > div:first-child {
    padding: 16px !important;
}

.ft-jdih .table-box {
    display: block;
    width: calc(100% - 32px) !important;
    max-width: calc(100% - 32px) !important;
    margin: 0 16px !important;
    padding: 0 !important;
    border: 1px solid #dbe4e8;
    border-radius: 9px;
    overflow: hidden !important;
    box-sizing: border-box;
}

/* Tabel memenuhi kontainer */
.ft-jdih .table-box table {
    width: 100% !important;
    min-width: 0 !important;
    max-width: 100% !important;
    margin: 0;
    border-collapse: collapse !important;
    box-sizing: border-box;
}

/* Header selalu tampil sebagai header tabel */
.ft-jdih .table-box table thead {
    display: table-header-group !important;
}

.ft-jdih .table-box table tbody {
    display: table-row-group !important;
}

.ft-jdih .table-box table tr {
    display: table-row !important;
    width: auto !important;
}

.ft-jdih .table-box table th {
    display: table-cell !important;
    background: #f1f5f9 !important;
    color: #334155 !important;
    padding: 11px 7px !important;
    font-size: 10px !important;
    font-weight: 700;
    line-height: 1.4;
    text-align: left;
    white-space: normal !important;
    overflow-wrap: break-word;
    vertical-align: middle;
    border-bottom: 1px solid #dbe4e8;
}

.ft-jdih .table-box table td {
    display: table-cell !important;
    padding: 10px 7px !important;
    font-size: 11px;
    line-height: 1.45;
    white-space: normal !important;
    overflow-wrap: anywhere;
    vertical-align: top;
    border-bottom: 1px solid #edf1f5;
}

.ft-jdih .table-box table tbody tr:last-child td {
    border-bottom: 0;
}

/* Pembagian kolom khusus dataset trayek 10 kolom */
.ft-jdih .table-box table:has(thead th:nth-child(10)) {
    table-layout: fixed !important;
}

.ft-jdih .table-box table:has(thead th:nth-child(10)) th:nth-child(1),
.ft-jdih .table-box table:has(thead th:nth-child(10)) td:nth-child(1) { width: 4%; }

.ft-jdih .table-box table:has(thead th:nth-child(10)) th:nth-child(2),
.ft-jdih .table-box table:has(thead th:nth-child(10)) td:nth-child(2) { width: 8%; }

.ft-jdih .table-box table:has(thead th:nth-child(10)) th:nth-child(3),
.ft-jdih .table-box table:has(thead th:nth-child(10)) td:nth-child(3) { width: 10%; }

.ft-jdih .table-box table:has(thead th:nth-child(10)) th:nth-child(4),
.ft-jdih .table-box table:has(thead th:nth-child(10)) td:nth-child(4) { width: 10%; }

.ft-jdih .table-box table:has(thead th:nth-child(10)) th:nth-child(5),
.ft-jdih .table-box table:has(thead th:nth-child(10)) td:nth-child(5) { width: 25%; }

.ft-jdih .table-box table:has(thead th:nth-child(10)) th:nth-child(6),
.ft-jdih .table-box table:has(thead th:nth-child(10)) td:nth-child(6) { width: 12%; }

.ft-jdih .table-box table:has(thead th:nth-child(10)) th:nth-child(7),
.ft-jdih .table-box table:has(thead th:nth-child(10)) td:nth-child(7) { width: 8%; }

.ft-jdih .table-box table:has(thead th:nth-child(10)) th:nth-child(8),
.ft-jdih .table-box table:has(thead th:nth-child(10)) td:nth-child(8) { width: 9%; }

.ft-jdih .table-box table:has(thead th:nth-child(10)) th:nth-child(9),
.ft-jdih .table-box table:has(thead th:nth-child(10)) td:nth-child(9) { width: 5%; }

.ft-jdih .table-box table:has(thead th:nth-child(10)) th:nth-child(10),
.ft-jdih .table-box table:has(thead th:nth-child(10)) td:nth-child(10) { width: 9%; }

/* Kolom lintasan dan tombol aksi */
.ft-jdih .table-box table td:nth-child(5) {
    overflow-wrap: anywhere;
}

.ft-jdih .table-box table td:last-child .jdih-action {
    max-width: 100%;
    padding: 6px 5px;
    font-size: 10px;
    white-space: normal;
    box-sizing: border-box;
}

/* Tampilan layar kecil */
@media(max-width:720px) {
    .ft-jdih .table-box {
        overflow: hidden !important;
    }

    .ft-jdih .table-box table {
        display: table !important;
    }

    .ft-jdih .table-box table thead {
        display: table-header-group !important;
    }

    .ft-jdih .table-box table tbody {
        display: table-row-group !important;
    }

    .ft-jdih .table-box table tr {
        display: table-row !important;
    }

    .ft-jdih .table-box table th,
    .ft-jdih .table-box table td {
        display: table-cell !important;
        padding: 7px 4px !important;
        font-size: 9px !important;
    }
}

/* END IAS JDIH FINAL TABLE LAYOUT */


/* IAS JDIH FILTER GRID FINAL V2 */

.ft-jdih form.jdih-filter-form {
    display: grid !important;
    grid-template-columns:
        minmax(0, 1fr)
        minmax(0, 1fr)
        max-content
        max-content !important;
    align-items: end !important;
    gap: 12px !important;
    width: 100%;
    margin: 16px 0 0;
    box-sizing: border-box;
}

.ft-jdih form.jdih-filter-form > label {
    display: block;
    width: 100%;
    min-width: 0 !important;
    margin: 0;
    color: #425a73;
    font-size: 12px;
    font-weight: 600;
}

.ft-jdih form.jdih-filter-form > label select,
.ft-jdih form.jdih-filter-form > label input {
    display: block !important;
    width: 100% !important;
    height: 42px;
    min-width: 0 !important;
    margin-top: 6px !important;
    padding: 0 12px !important;
    box-sizing: border-box;
}

.ft-jdih form.jdih-filter-form > button,
.ft-jdih form.jdih-filter-form > a {
    display: inline-flex !important;
    align-items: center;
    justify-content: center;
    align-self: end;
    height: 42px;
    min-height: 42px;
    padding: 0 14px !important;
    margin: 0 !important;
    white-space: nowrap;
    box-sizing: border-box;
}

@media(max-width:700px) {
    .ft-jdih form.jdih-filter-form {
        grid-template-columns: minmax(0, 1fr) !important;
    }

    .ft-jdih form.jdih-filter-form > button,
    .ft-jdih form.jdih-filter-form > a {
        width: 100%;
    }
}

/* END IAS JDIH FILTER GRID FINAL V2 */


/* ==========================================
   IAS JDIH V88 - INTEGRATED TABLE FOOTER
========================================== */

.ft-jdih section.box.box-table > .table-box {
    margin-bottom: 0 !important;
    border-bottom: 0 !important;
    border-radius: 9px 9px 0 0 !important;
}

/* Footer menyatu dengan kotak tabel */
.ft-jdih section.box.box-table > .table-foot {
    display: flex !important;
    align-items: center !important;
    justify-content: space-between !important;
    gap: 12px !important;

    width: calc(100% - 36px) !important;
    margin: 0 18px 16px !important;
    padding: 10px 14px !important;

    box-sizing: border-box !important;

    border: 1px solid #e8edf2 !important;
    border-top: 1px solid #edf1f5 !important;
    border-radius: 0 0 9px 9px !important;

    background: #fff !important;
    min-height: 48px;
}

/* Tulisan jumlah data */
.ft-jdih .table-foot > .muted {
    margin: 0 !important;
    font-size: 12px;
    line-height: 1.5;
}

/* Pagination */
.ft-jdih .table-foot .pager-num {
    margin: 0 !important;
    display: flex !important;
    align-items: center !important;
    justify-content: flex-end !important;
    gap: 5px !important;
}

/* Tampilan mobile */
@media(max-width:650px) {
    .ft-jdih section.box.box-table > .table-foot {
        width: calc(100% - 28px) !important;
        margin: 0 14px 14px !important;
        padding: 10px !important;
        flex-wrap: wrap;
    }

    .ft-jdih .table-foot > .muted {
        flex: 1 1 100%;
    }

    .ft-jdih .table-foot .pager-num {
        justify-content: flex-start !important;
    }
}

/* END IAS JDIH V88 */

</style>
<div class="ft-jdih">
    <div style="margin-bottom:16px">
        <h1>Fasilitas Transportasi</h1>
        <p class="muted">Referensi fasilitas dan jaringan transportasi untuk mendukung konektivitas wilayah.</p>
    </div>
    @include('fasilitas._tabs')
    <section class="box" style="padding:18px;margin-bottom:16px">
        <div class="jdih-panel-heading">
            <h2>Referensi JDIH</h2>
            <span class="muted">Kelola referensi (Super Admin)</span>
        </div>
        <p class="muted">Data transkripsi regulasi sebagai referensi. Bukan konfirmasi layanan, jadwal, tarif terkini, atau kondisi operasional.</p>
        @php
            $jdihGroups = [
                'darat' => ['Darat', 'referensi-angkutan-jalan', ['terminal-tipe-a.json'=>'terminals','penugasan-damri-2025.json'=>'assignments','perintis-jalan-2026.json'=>'routes','perintis-penyeberangan-2026.json'=>'routes']],
                'pelayaran' => ['Pelayaran', 'referensi-pelayaran', ['perintis-2026.json'=>'routes','penempatan-kapal-perintis-2026.json'=>'assignments','rede-transport-2026.json'=>'routes','tol-laut-2025.json'=>'routes','angkutan-ternak-2025.json'=>'routes']],
                'penerbangan' => ['Penerbangan', 'referensi-penerbangan', ['referensi-penerbangan-2026.json'=>'routes']],
                'perkeretapian' => ['Perkeretapian', 'referensi-perkeretaapian', ['referensi-ka-perintis-2025.json'=>'routes']],
            ];
        @endphp
        <nav class="jdih-modes" aria-label="Moda referensi">
            @foreach($jdihGroups as $id=>[$label,$folder,$files])
                @php
                    $entryCount = 0;
                    $countAvailable = true;
                    foreach ($files as $filename=>$root) {
                        $path = public_path('data/'.$folder.'/'.$filename);
                        $raw = is_readable($path) ? @file_get_contents($path) : false;
                        $document = $raw !== false ? json_decode($raw, true) : null;
                        if (!is_array($document[$root] ?? null)) {
                            $countAvailable = false;
                            continue;
                        }
                        $entryCount += count($document[$root]);
                    }
                @endphp
                <a class="jdih-mode" href="{{ route('fasilitas.index', ['tab'=>'jdih','moda'=>$id]) }}" @if($moda === $id) aria-current="page" @endif>
                    <span>{{ $label }}</span>
                    <strong>{{ $countAvailable ? number_format($entryCount,0,',','.') : '-' }}</strong>
                    <small>{{ count($files) }} dataset &middot; entri referensi</small>
                </a>
            @endforeach
        </nav>
        <form method="GET" action="{{ route('fasilitas.index') }}" class="jdih-filter-form">
            <input type="hidden" name="tab" value="jdih">
            <input type="hidden" name="moda" value="{{ $moda }}">
            <label style="flex:1;min-width:220px">Dataset
                <select name="dataset" style="display:block;width:100%;padding:9px;margin-top:5px" onchange="this.form.submit()">
                    @foreach($options as $id=>$option)
                        <option value="{{ $id }}" @selected($key === $id)>{{ $option[1] }}</option>
                    @endforeach
                </select>
            </label>
            <label style="flex:1;min-width:180px">Pencarian
                <input type="search" name="cari" value="{{ $search }}" maxlength="200" placeholder="Cari data referensi..." style="display:block;width:100%;padding:9px;margin-top:5px">
            </label>
            @if($key === 'terminal-a')
                <label style="flex:1;min-width:200px">Status pencocokan
                    <select name="status_pencocokan" style="display:block;width:100%;padding:9px;margin-top:5px">
                        <option value="">Semua status</option>
                        @foreach($matchingLabels as $statusCode => $statusLabel)
                            <option value="{{ $statusCode }}" @selected($matchingFilter === $statusCode)>{{ $statusLabel }}</option>
                        @endforeach
                    </select>
                </label>
            @endif
            <button type="submit" class="btn jdih-apply">Terapkan Filter</button>
            <a class="btn btn-outline" href="{{ route('fasilitas.index', ['tab'=>'jdih','moda'=>$moda,'dataset'=>$key]) }}">Reset</a>
        </form>
    </section>
    <section class="box box-table" style="margin-bottom:16px">
        <div style="padding:16px">
                        <div class="jdih-dataset-heading">
    <h2>{{ $title }}</h2>
    @if(!$error)
        <a class="jdih-action jdih-action-add"
           href="{{ route('jdih.reference.edit',[$key,'new']) }}">
            + Tambah Referensi
        </a>
    @endif
</div>
            @if(session('success'))<p role="status">{{ session('success') }}</p>@endif
            <p class="muted">Jumlah pada kartu moda adalah arsip asli. Daftar mencakup perubahan admin dan data nonaktif. Trayek aktif disinkronkan ke panel referensi peta. Terminal dan penugasan bukan trayek.</p>
            @if($error)
                <p role="alert">{{ $error }}</p>
            @else
                <div class="jdih-metadata">
                <p><strong>Sumber:</strong> {{ $meta['source'] ?? 'Regulasi tercantum pada setiap baris' }} | <strong>Tahun:</strong> {{ $meta['year'] ?? '-' }}</p>
                @if(isset($meta['valid_from']))
                    <p class="muted">Periode dokumen: {{ $meta['valid_from'] }} sampai {{ $meta['valid_to'] ?? $meta['valid_until'] ?? 'tidak tercantum' }}</p>
                @endif
                @if(!empty($meta['historical_only']))
                    <p><strong>Referensi historis:</strong> bukan dasar konfirmasi layanan tahun berjalan.</p>
                @elseif(($meta['year'] ?? 0) < (int) date('Y'))
                    <p class="muted">Referensi tahun sebelumnya; keberlakuan terkini belum dikonfirmasi.</p>
                @endif
                @if(!empty($meta['note'])) <p class="muted">{{ $meta['note'] }}</p> @endif
                @if(!empty($meta['matching_note'])) <p class="muted">{{ $meta['matching_note'] }}</p> @endif
                @if(!empty($meta['operational_status'])) <p class="muted">Status operasional: {{ mb_convert_case(str_replace('_', ' ', $meta['operational_status']), MB_CASE_TITLE, 'UTF-8') }}</p> @endif
                <p class="muted">{{ number_format($records->total(),0,',','.') }} hasil dari {{ number_format($total,0,',','.') }} entri dataset.</p>
                </div>
            @endif
        </div>
        @if($key === 'terminal-a' && !$error)
            @php
                $stats = $meta['terminal_matching_summary'] ?? [];
                $strong = $stats['COCOK_KUAT_INDIKATIF'] ?? 0;
            @endphp
            <div style="padding:0 16px">
                <div class="jdih-terminal-summary">
                    <div><span class="muted">Total referensi</span><strong>{{ $total }}</strong></div>
                    <div><span class="muted">Cocok kuat indikatif</span><strong class="jdih-status-ok">{{ $strong }}</strong></div>
                    <div><span class="muted">Perlu pemeriksaan</span><strong class="jdih-status-review">{{ $total - $strong }}</strong></div>
                </div>
                <p class="muted">Ringkasan seluruh dataset sebelum filter. Bukan verifikasi operasional.</p>
            </div>
            <div class="table-box" style="overflow-x:auto">
                <table class="table table-data" style="width:100%;min-width:0">
                    <thead><tr><th>No</th><th>Terminal</th><th>Wilayah</th><th>Regulasi</th><th>Pasangan fasilitas</th><th>Status pencocokan</th><th>Detail</th><th>Aksi</th></tr></thead>
                    <tbody>
                    @forelse($records as $row)
                        @php
                            $statusCode = $row['matching_status'] ?? 'BELUM_DIAUDIT';
                            $statusClass = $statusCode === 'COCOK_KUAT_INDIKATIF' ? 'jdih-status-ok' : ($statusCode === 'KONFLIK_KOORDINAT' ? 'jdih-status-conflict' : 'jdih-status-review');
                        @endphp
                        <tr>
                            <td>{{ $records->firstItem() + $loop->index }}</td>
                            <td style="white-space:normal"><strong>{{ $row['name'] ?? '-' }}</strong></td>
                            <td style="white-space:normal">{{ $row['kabupaten_kota'] ?? '-' }}<div class="muted">{{ $row['province'] ?? '-' }}</div></td>
                            <td style="white-space:normal">{{ $row['source'] ?? '-' }}<div class="muted">Lampiran {{ $row['source_no'] ?? '-' }}</div></td>
                            <td style="white-space:normal">{{ $row['matched_name'] ?? '-' }}<div class="muted">{{ isset($row['distance_km']) ? $row['distance_km'].' km' : '-' }}</div></td>
                            <td style="white-space:normal" class="{{ $statusClass }}">{{ $matchingLabels[$statusCode] ?? $statusCode }}</td>
                            <td style="white-space:normal;min-width:120px">
                                <details class="jdih-route jdih-terminal-detail">
                                    <summary>Lihat detail</summary>
                                    <dl>
                                        @foreach($columns as $field => $label)
                                            <dt>{{ $label }}</dt><dd>{{ \App\Services\ReferensiJdihService::format($row[$field] ?? null, $field) }}</dd>
                                        @endforeach
                                    </dl>
                                    <p class="muted">Status operasional belum diverifikasi.</p>
                                </details>
                            </td>
                        <td style="white-space:normal;min-width:125px">
    @if(isset($row['_jdih_key']))
        <a class="jdih-action {{ ($row['_jdih_deleted']??false) ? 'jdih-action-restore' : 'jdih-action-edit' }}" href="{{ route('jdih.reference.edit',[$key,$row['_jdih_key']]) }}">{{ ($row['_jdih_deleted']??false) ? 'Pulihkan' : 'Edit / Kelola' }}</a>
        @if($row['_jdih_deleted']??false)<div><small style="color:#b91c1c">Nonaktif</small></div>
        @elseif(($row['_jdih_action']??'original')!=='original')<div><small>Revisi admin / pemulihan</small></div>@endif
    @endif
</td>
                        </tr>
                    @empty
                        <tr><td colspan="8">Tidak ada data yang sesuai.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        @else
        <div class="table-box" style="overflow-x:auto">
            <table class="table table-data" style="width:100%;min-width:0">
                <thead><tr><th>No</th>@foreach($columns as $label)<th>{{ $label }}</th>@endforeach<th>Aksi</th></tr></thead>
                <tbody>
                    @forelse($records as $row)
                        <tr><td>{{ $records->firstItem() + $loop->index }}</td>
                            @foreach($columns as $field=>$label)
                                @php
                                    $cell = \App\Services\ReferensiJdihService::format($row[$field] ?? null, $field);
                                    $stops = $field === 'stops' ? explode(' > ', $cell) : [];
                                @endphp
                                <td style="white-space:normal;min-width:90px;vertical-align:top;{{ $field === 'stops' ? 'min-width:240px;' : '' }}">
                                    @if($field === 'stops' && (count($stops) > 3 || mb_strlen($cell) > 110))
                                        <details class="jdih-route">
                                            <summary>
                                                <span class="jdih-preview">{{ \Illuminate\Support\Str::limit(implode(' → ', array_slice($stops,0,3)), 100) }} &middot; </span>
                                                <span class="jdih-open">Lihat selengkapnya ({{ count($stops) }} titik)</span>
                                                <span class="jdih-close">Ringkas lintasan</span>
                                            </summary>
                                            <p>{{ implode(' → ', $stops) }}</p>
                                        </details>
                                    @else
                                        {{ $field === 'stops' ? implode(' → ', $stops) : $cell }}
                                    @endif
                                </td>
                            @endforeach
                        <td style="white-space:normal;min-width:125px">
    @if(isset($row['_jdih_key']))
        <a class="jdih-action {{ ($row['_jdih_deleted']??false) ? 'jdih-action-restore' : 'jdih-action-edit' }}" href="{{ route('jdih.reference.edit',[$key,$row['_jdih_key']]) }}">{{ ($row['_jdih_deleted']??false) ? 'Pulihkan' : 'Edit / Kelola' }}</a>
        @if($row['_jdih_deleted']??false)<div><small style="color:#b91c1c">Nonaktif</small></div>
        @elseif(($row['_jdih_action']??'original')!=='original')<div><small>Revisi admin / pemulihan</small></div>@endif
    @endif
</td>
                        </tr>
                    @empty
                        <tr><td colspan="{{ count($columns)+2 }}">{{ $error ? 'Data tidak tersedia.' : 'Tidak ada data yang sesuai.' }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @endif
        <div class="table-foot" style="padding:16px;display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap">
            <span class="muted">@if($records->total()) Menampilkan {{ $records->firstItem() }} – {{ $records->lastItem() }} dari {{ $records->total() }} entri @else Tidak ada entri @endif</span>
            @if($records->hasPages())
                <nav class="pager-num" aria-label="Halaman referensi" style="display:flex;gap:5px;align-items:center;flex-wrap:wrap">
                    @if(!$records->onFirstPage()) <a class="pg" href="{{ $records->previousPageUrl() }}">&lsaquo; Sebelumnya</a> @endif
                    @for($p=max(1,$records->currentPage()-2); $p<=min($records->lastPage(),$records->currentPage()+2); $p++)
                        @if($p === $records->currentPage()) <span class="pg active" aria-current="page">{{ $p }}</span> @else <a class="pg" href="{{ $records->url($p) }}">{{ $p }}</a> @endif
                    @endfor
                    @if($records->hasMorePages()) <a class="pg" href="{{ $records->nextPageUrl() }}">Berikutnya &rsaquo;</a> @endif
                </nav>
            @endif
        </div>
    </section>
</div>
@endsection
