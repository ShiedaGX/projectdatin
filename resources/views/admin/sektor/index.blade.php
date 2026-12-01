@extends('layouts.app')

@section('title', 'Sektor dan Komoditas')
@section('heading', 'Sektor dan Komoditas')

@section('content')

@php
    $idTerpilih = $terpilih?->id_sektor;

    $hanyaAnalisis = auth()->user()->isIntram();

    $routeSektor = $hanyaAnalisis
        ? 'intram.sektor.analisis'
        : 'admin.sektor.index';

    $tautan = fn ($id = null, array $extra = []) => route(
        $routeSektor,
        array_filter(
            ['sektor' => $id] + $extra,
            fn ($v) => $v !== null && $v !== ''
        )
    );
@endphp

<style>
    /* =====================================================
       LAYOUT MASTER SEKTOR
    ===================================================== */

    .ms-grid {
        display: grid;
        grid-template-columns: 252px minmax(0, 1fr);
        gap: 18px;
        align-items: start;
        width: 100%;
    }

    .ms-grid > .ms-side,
    .ms-grid > .ms-main {
        margin: 0 !important;
        margin-top: 0 !important;
        align-self: start;
        min-width: 0;
        box-sizing: border-box;
    }

    /* =====================================================
       SIDEBAR SEKTOR
    ===================================================== */

    .ms-side {
        padding: 20px;
    }

    .ms-side h2 {
        margin: 0 0 14px;
        color: #18324f;
        font-size: 15px;
        font-weight: 700;
    }

    .ms-list {
        list-style: none;
        margin: 0;
        padding: 0;
        max-height: 350px;
        overflow-y: auto;
        scrollbar-width: thin;
    }

    .ms-list li {
        margin: 0 0 4px;
    }

    .ms-list a {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        min-height: 38px;
        padding: 9px 11px;
        border-radius: 8px;
        color: #43546b;
        text-decoration: none;
        font-size: 12px;
        line-height: 1.5;
        transition: background .2s, color .2s;
    }

    .ms-list a:hover {
        background: #f1f6f8;
        color: #087e77;
    }

    .ms-list a.aktif {
        background: #d8f3ed;
        color: #087c73;
        font-weight: 700;
    }

    .ms-list a span {
        flex: 1;
        min-width: 0;
        overflow-wrap: anywhere;
    }

    .ms-list a b {
        flex-shrink: 0;
        min-width: 26px;
        padding: 3px 7px;
        border-radius: 20px;
        background: #e8edf3;
        color: #52657a;
        font-size: 11px;
        font-weight: 700;
        text-align: center;
    }

    .ms-list a.aktif b {
        background: #fff;
        color: #087c73;
    }

    /* =====================================================
       TAMBAH SEKTOR
    ===================================================== */

    .ms-tambah {
        margin-top: 16px;
        padding-top: 14px;
        border-top: 1px solid #e4eaf0;
    }

    .ms-tambah summary {
        color: #087c73;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
        list-style: none;
    }

    .ms-tambah summary::-webkit-details-marker {
        display: none;
    }

    .ms-tambah summary::before {
        content: "+";
        display: inline-block;
        margin-right: 7px;
        font-size: 16px;
    }

    .ms-tambah[open] summary::before {
        content: "−";
    }

    .ms-tambah form {
        margin-top: 15px;
    }

    .ms-tambah .field {
        margin-bottom: 12px;
    }

    .ms-tambah label {
        display: block;
        margin-bottom: 6px;
        color: #334155;
        font-size: 12px;
        font-weight: 600;
    }

    .ms-tambah input {
        display: block;
        width: 100%;
        height: 39px;
        padding: 9px 11px;
        border: 1px solid #cbd5e1;
        border-radius: 7px;
        background: #fff;
        color: #1e293b;
        font: inherit;
        font-size: 12px;
        box-sizing: border-box;
    }

    .ms-tambah button {
        width: 100%;
        justify-content: center;
    }

    /* =====================================================
       KONTEN UTAMA
    ===================================================== */

    .ms-main {
        padding: 20px;
    }

    .ms-head {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 16px;
        flex-wrap: wrap;
        margin-bottom: 18px;
    }

    .ms-head h2 {
        margin: 0 0 5px;
        color: #18324f;
        font-size: 16px;
        font-weight: 700;
    }

    .ms-head p {
        margin: 0;
        font-size: 12px;
        line-height: 1.6;
    }

    /* =====================================================
       PENCARIAN
    ===================================================== */

    .ms-cari {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }

    .ms-cari input {
        width: 200px;
        height: 39px;
        padding: 9px 12px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        background: #fff;
        color: #1e293b;
        font: inherit;
        font-size: 12px;
        box-sizing: border-box;
    }

    .ms-cari input::placeholder {
        color: #94a3b8;
    }

    .ms-cari input:focus,
    .ms-tambah input:focus,
    .ms-tools input:focus,
    .ms-table input:focus {
        outline: none;
        border-color: #0d9488;
        box-shadow: 0 0 0 3px rgba(13, 148, 136, .10);
    }

    /* =====================================================
       TOOLS KOMODITAS
    ===================================================== */

    .ms-tools {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
        margin-bottom: 18px;
        padding: 14px;
        border: 1px solid #e2eaf0;
        border-radius: 9px;
        background: #f8fafc;
    }

    .ms-tambah-k {
        display: flex;
        align-items: center;
        gap: 8px;
        flex: 1 1 300px;
        min-width: 0;
    }

    .ms-tambah-k input {
        flex: 1;
        min-width: 0;
        height: 39px;
        padding: 9px 12px;
        border: 1px solid #cbd5e1;
        border-radius: 7px;
        background: #fff;
        font: inherit;
        font-size: 12px;
        box-sizing: border-box;
    }

    .ms-tools .btn {
        min-height: 39px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        white-space: nowrap;
    }

    /* =====================================================
       UBAH / HAPUS SEKTOR
    ===================================================== */

    .ms-ubah {
        position: relative;
    }

    .ms-ubah summary {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 39px;
        padding: 0 12px;
        border: 1px solid #d0dbe5;
        border-radius: 7px;
        background: #fff;
        color: #465b70;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
    }

    .ms-ubah-isi {
        margin-top: 12px;
        padding: 13px;
        background: #fff;
        border: 1px solid #dce5ed;
        border-radius: 8px;
    }

    .ms-ubah-isi form {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
        margin-bottom: 10px;
    }

    .ms-ubah-isi form:last-child {
        margin-bottom: 0;
    }

    .ms-ubah-isi input {
        height: 38px;
        min-width: 0;
        padding: 8px 11px;
        border: 1px solid #cbd5e1;
        border-radius: 7px;
        font: inherit;
        font-size: 12px;
        box-sizing: border-box;
    }

    .ms-ubah-isi input[name="nama_sektor"] {
        flex: 1 1 180px;
    }

    .ms-ubah-isi .kecil {
        width: 80px;
    }

    /* =====================================================
       HINT
    ===================================================== */

    .ms-hint {
        margin: 0 0 18px;
        padding: 13px 15px;
        border-radius: 8px;
        background: #f1f5f9;
        color: #64748b;
        font-size: 12px;
        line-height: 1.7;
    }

    /* =====================================================
       TABEL KOMODITAS
    ===================================================== */

    .ms-table {
        width: 100%;
    }

    .ms-table th,
    .ms-table td {
        vertical-align: middle;
    }

    .ms-table .num {
        text-align: center;
        width: 90px;
    }

    .ms-table .td-aksi {
        width: 65px;
    }

    .baris-form {
        display: flex;
        align-items: center;
        gap: 8px;
        margin: 0;
    }

    .baris-form input {
        flex: 1;
        min-width: 120px;
        height: 35px;
        padding: 8px 10px;
        border: 1px solid #cbd5e1;
        border-radius: 7px;
        background: #fff;
        color: #1e293b;
        font: inherit;
        font-size: 12px;
        box-sizing: border-box;
    }

    .baris-form .btn {
        min-height: 35px;
        padding: 0 12px;
        font-size: 12px;
        white-space: nowrap;
    }

    .ms-table .acts {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
    }

    .ms-table .acts form {
        margin: 0;
    }

    .ms-table .acts .act {
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    /* =====================================================
       PAGINATION
    ===================================================== */

    .ms-pager {
        display: flex;
        justify-content: flex-end;
        margin-top: 18px;
    }

    /* =====================================================
       RESPONSIVE
    ===================================================== */

    @media (max-width: 1050px) {
        .ms-grid {
            grid-template-columns: 220px minmax(0, 1fr);
            gap: 14px;
        }
    }

    @media (max-width: 900px) {
        .ms-grid {
            grid-template-columns: 1fr;
            gap: 16px;
        }

        .ms-side,
        .ms-main {
            width: 100%;
        }

        .ms-list {
            max-height: 230px;
        }
    }

    @media (max-width: 650px) {
        .ms-side,
        .ms-main {
            padding: 15px;
        }

        .ms-head {
            flex-direction: column;
            align-items: stretch;
        }

        .ms-cari {
            width: 100%;
        }

        .ms-cari input {
            flex: 1;
            width: auto;
            min-width: 0;
        }

        .ms-tambah-k {
            flex-wrap: wrap;
        }

        .ms-tambah-k input {
            flex-basis: 100%;
        }

        .baris-form {
            flex-wrap: wrap;
        }

        .baris-form input {
            flex-basis: 100%;
        }

        .ms-table .num {
            text-align: left;
        }

        .ms-pager {
            justify-content: center;
        }
    }

/* Tab navigasi */
.ms-tabs{display:flex;gap:8px;margin:0 0 18px;flex-wrap:wrap;border-bottom:1px solid #e5edf2;padding-bottom:12px}
.ms-tabs a{padding:10px 17px;border-radius:9px;background:#f1f5f9;color:#43566d;text-decoration:none;font-weight:700;font-size:13px;transition:.2s}
.ms-tabs a:hover{background:#dff3f0;color:#087f83}
.ms-tabs a.is-active{background:#087f83;color:#fff}
/* Pencarian komoditas lintas sektor */
.ms-search-komoditas{margin:0 0 18px;padding:16px;border:1px solid #dcebe8;background:#f5fbf9;border-radius:12px}
.ms-search-komoditas-title{font-weight:700;color:#18324f;font-size:13px;margin:0 0 9px}
.ms-search-komoditas form{display:flex;gap:9px;flex-wrap:wrap}
.ms-search-komoditas input{flex:1 1 240px;min-width:0;height:43px;padding:0 13px;border:1px solid #cbd5e1;border-radius:9px;background:#fff;font:inherit;font-size:13px}
.ms-search-komoditas input:focus{outline:none;border-color:#0d9488;box-shadow:0 0 0 3px rgba(13,148,136,.12)}
.ms-search-komoditas button{height:43px}
.ms-search-komoditas small{display:block;color:#64748b;margin-top:9px;line-height:1.6}
/* Analisis: seluruh style dibatasi agar tidak mengganggu CRUD */
.ms-analytics{padding:26px;min-width:0;color:#18324f}
.ms-analytics *{box-sizing:border-box}
.ms-analytics-head{display:flex;align-items:center;justify-content:space-between;gap:14px;margin-bottom:22px}
.ms-analytics-head h2{font-size:20px;color:#18324f;margin:0 0 8px;line-height:1.35}
.ms-analytics-head p{font-size:13px;line-height:1.65;color:#718096;margin:0}
.ms-analytics-kicker{display:inline-flex;align-items:center;gap:7px;color:#087f83;font-size:11px;letter-spacing:.09em;text-transform:uppercase;font-weight:800;margin-bottom:10px}
.ms-analytics-kicker:before{content:'';width:7px;height:7px;border-radius:50%;background:#0d9488}
.ms-analytics-panel{border:1px solid #e4edf3;border-radius:14px;background:#f9fbfc;padding:18px;margin-bottom:18px}
.ms-analytics-panel-title{font-size:13px;font-weight:800;color:#18324f;margin:0 0 14px}
.ms-analytics-filters{display:grid;grid-template-columns:repeat(2,minmax(0,1fr)) auto;align-items:end;gap:12px;margin:0}
.ms-analytics-filters label{font-size:12px;font-weight:700;color:#52657a;display:flex;flex-direction:column;gap:8px;min-width:0}
.ms-analytics-filters select{width:100%;height:43px;border:1px solid #cbd5e1;border-radius:9px;padding:0 12px;background:#fff;color:#18324f;font:inherit;font-size:12px;outline:none;transition:border-color .2s,box-shadow .2s}
.ms-analytics-filters select:focus{border-color:#0d9488;box-shadow:0 0 0 3px rgba(13,148,136,.12)}
.ms-analytics-filters button{height:43px;min-width:94px;border-radius:9px}
.ms-analytics-context{display:flex;gap:8px;flex-wrap:wrap;margin:0 0 18px;align-items:center}
.ms-analytics-chip{display:inline-flex;align-items:center;border:1px solid #d7e8e7;background:#effaf8;color:#087c73;border-radius:99px;padding:7px 11px;font-size:11px;font-weight:700;max-width:100%;overflow-wrap:anywhere}
.ms-analytics-context-caption{font-size:11px;color:#7a8b9c;margin-right:3px}
.ms-analytics .ms-hint{margin:0 0 22px;background:#f1f6f8;border-left:3px solid #0d9488;padding:12px 14px;border-radius:8px;color:#5b6d7c;font-size:12px;line-height:1.7}
.ms-analysis-stats{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:14px;margin-bottom:22px}
.ms-analysis-stats article{position:relative;border:1px solid #e4edf3;border-radius:13px;padding:20px;background:#fff;display:flex;flex-direction:column;gap:8px;min-width:0;box-shadow:0 5px 18px rgba(24,50,79,.035)}
.ms-analysis-stats article:first-child{background:linear-gradient(135deg,#effaf8,#fff 70%);border-color:#ccece5}
.ms-analysis-stats span{font-size:12px;color:#718096;font-weight:700}
.ms-analysis-stats strong{font-size:clamp(19px,2.3vw,29px);line-height:1.25;color:#18324f;overflow-wrap:anywhere}
.ms-analysis-stats small{color:#087f83;font-size:12px;line-height:1.5}
.ms-analysis-ranking{border:1px solid #e4edf3;border-radius:13px;padding:22px;background:#fff}
.ms-analysis-ranking-header{display:flex;justify-content:space-between;align-items:flex-start;gap:12px;margin-bottom:21px;flex-wrap:wrap}
.ms-analysis-ranking h3{font-size:16px;color:#18324f;margin:0 0 6px}
.ms-analysis-ranking-header p{font-size:12px;color:#718096;margin:0}
.ms-analysis-ranking-tag{border-radius:99px;background:#edf7f5;color:#087c73;font-size:11px;font-weight:700;padding:7px 11px}
.ms-analysis-item{margin:0 0 18px;padding-bottom:18px;border-bottom:1px solid #eef2f6}
.ms-analysis-item:last-child{margin-bottom:0;padding-bottom:0;border-bottom:0}
.ms-analysis-item-top{display:flex;justify-content:space-between;align-items:center;gap:12px;font-size:13px;color:#40566e;margin-bottom:10px}
.ms-analysis-name{display:flex;align-items:center;gap:10px;min-width:0;font-weight:700}
.ms-analysis-rank{width:28px;height:28px;flex:0 0 28px;display:inline-flex;align-items:center;justify-content:center;background:#edf4f7;border-radius:8px;color:#456177;font-size:12px}
.ms-analysis-item:first-of-type .ms-analysis-rank{background:#d9f3eb;color:#087f83}
.ms-analysis-item-top b{color:#18324f;font-size:13px;text-align:right;overflow-wrap:anywhere}
.ms-analysis-track{height:9px;background:#edf2f7;border-radius:99px;overflow:hidden;margin-bottom:7px}
.ms-analysis-track div{height:100%;background:linear-gradient(90deg,#0d9488,#2bb7a8);border-radius:99px}
.ms-analysis-item small{font-size:11px;color:#718096;margin-left:38px}
.ms-analysis-note{padding:16px;background:#f1f5f9;border-radius:9px;color:#64748b;font-size:13px;line-height:1.7}
.ms-analysis-footnote{margin:18px 0 0;font-size:12px;line-height:1.8;color:#718096;border-top:1px solid #edf2f6;padding-top:15px}
@media(max-width:950px){.ms-analytics-filters{grid-template-columns:repeat(2,minmax(0,1fr))}.ms-analytics-filters button{width:100%}}
@media(max-width:700px){.ms-analysis-stats{grid-template-columns:1fr}.ms-analytics{padding:18px}.ms-analytics-head h2{font-size:18px}}
@media(max-width:520px){.ms-analytics-filters{grid-template-columns:1fr}.ms-analysis-item-top{align-items:flex-start;flex-direction:column}.ms-analysis-item small{margin-left:0}.ms-analytics-panel{padding:14px}}


/* Rincian potensi per Pemda: semua satuan tanpa peringkat lintas unit */
.ms-pemda-table-wrap{overflow-x:auto}
.ms-pemda-table{width:100%;border-collapse:collapse;font-size:13px;min-width:460px}
.ms-pemda-table th{text-align:left;color:#64748b;font-size:11px;letter-spacing:.03em;text-transform:uppercase;padding:12px 14px;border-bottom:1px solid #e2e8f0;background:#f8fafc}
.ms-pemda-table td{padding:14px;border-bottom:1px solid #edf2f7;vertical-align:top;color:#23344d}
.ms-pemda-table tbody tr:last-child td{border-bottom:0}
.ms-pemda-table-right{text-align:right!important;white-space:nowrap}
.ms-pemda-unit{display:flex;gap:8px;align-items:baseline;flex-wrap:wrap;margin-bottom:5px}
.ms-pemda-unit:last-child{margin-bottom:0}
.ms-pemda-unit span{color:#64748b;font-size:12px}
.ms-pemda-empty{text-align:center;color:#64748b!important;padding:24px!important}
.ms-select-satuan{height:39px;min-width:135px;max-width:210px;padding:7px 9px;border:1px solid #cbd5e1;border-radius:7px;background:#fff;color:#1e293b;font:inherit;font-size:12px;box-sizing:border-box}
.ms-tambah-k{flex-wrap:wrap}
.ms-tambah-k .ms-select-satuan{flex:0 1 190px}
.baris-form .ms-select-satuan{flex:0 1 170px;height:35px}
@media(max-width:650px){.ms-tambah-k .ms-select-satuan,.baris-form .ms-select-satuan{max-width:none;flex:1 1 100%}}

    /* ==========================================
       IAS SEKTOR DYNAMIC WORKSPACE
       ========================================== */

    /* Kedua panel berada dalam satu grid */

    .ms-grid {
        display: grid !important;

        grid-template-columns:
            minmax(220px, 245px) minmax(0, 1fr);

        align-items: stretch !important;
        gap: 16px;

        width: 100%;
        min-width: 0;
    }

    .ms-grid > .ms-side,
    .ms-grid > .ms-main {
        align-self: stretch !important;

        min-width: 0;
        min-height: 0;

        margin: 0 !important;

        border: 1px solid #dce5ee;
        border-radius: 11px;

        background: #fff;
        box-shadow: none;

        box-sizing: border-box;
    }

    /* ==========================================
       PANEL KIRI DINAMIS
       ========================================== */

    .ms-grid > .ms-side {
        display: flex;
        flex-direction: column;
        padding: 16px;
    }

    /*
       Daftar sektor mengambil ruang yang tersedia.
       flex-basis 0 mencegah daftar sektor yang panjang
       memaksa panel kanan menjadi terlalu tinggi.
    */

    .ms-side .ms-list {
        flex: 1 1 0px;

        min-height: 0;
        max-height: none !important;

        overflow-y: auto;
        overflow-x: hidden;

        margin: 0;
        padding: 0 4px 0 0;

        scrollbar-width: thin;
        scrollbar-color: #cbd5e1 transparent;
    }

    /* Header daftar sektor */

    .ms-side-heading {
        display: flex;
        align-items: center;
        gap: 10px;

        flex: 0 0 auto;

        padding-bottom: 15px;
        margin-bottom: 12px;

        border-bottom: 1px solid #e2e8f0;
    }

    .ms-side-icon {
        display: flex;
        align-items: center;
        justify-content: center;

        width: 34px;
        height: 34px;
        flex: 0 0 34px;

        color: #087f83;
        background: #e7f5f3;

        border-radius: 7px;
    }

    .ms-side-heading h2 {
        margin: 0 0 3px;

        font-size: 14px;
        font-weight: 700;
        line-height: 1.4;

        color: #18324f;
    }

    .ms-side-heading p {
        margin: 0;
        font-size: 11px;
        color: #64748b;
    }

    /* Daftar sektor */

    .ms-list li {
        margin: 0 0 3px;
    }

    .ms-list a {
        display: flex;
        align-items: center;
        justify-content: space-between;

        gap: 9px;
        padding: 9px 10px;

        min-height: 37px;

        font-size: 12px;
        line-height: 1.5;

        color: #475569;

        border: 1px solid transparent;
        border-radius: 7px;

        box-sizing: border-box;
    }

    .ms-list a span {
        flex: 1;
        min-width: 0;

        overflow-wrap: break-word;
        word-break: normal;
    }

    .ms-list a:hover {
        background: #f4f7fa;
        color: #087f83;
    }

    .ms-list a.aktif {
        background: #e6f5f2;
        color: #087c73;

        border-color: #cce8e2;
        font-weight: 650;
    }

    .ms-list a b {
        display: inline-flex;
        align-items: center;
        justify-content: center;

        min-width: 24px;
        min-height: 22px;

        padding: 2px 6px;

        border-radius: 5px;

        background: #edf2f7;
        color: #64748b;

        font-size: 11px;
        font-weight: 600;

        box-sizing: border-box;
    }

    .ms-list a.aktif b {
        background: #fff;
        color: #087f83;
    }

    /* Scrollbar minimalis */

    .ms-side .ms-list::-webkit-scrollbar {
        width: 5px;
    }

    .ms-side .ms-list::-webkit-scrollbar-track {
        background: transparent;
    }

    .ms-side .ms-list::-webkit-scrollbar-thumb {
        background: #cbd5e1;
        border-radius: 10px;
    }

    /* ==========================================
       TOMBOL TAMBAH SEKTOR
       ========================================== */

    .ms-side .ms-tambah {
        flex: 0 0 auto;

        margin-top: 14px;
        padding-top: 14px;

        border-top: 1px solid #e2e8f0;
    }

    .ms-tambah summary {
        display: flex;
        align-items: center;
        justify-content: center;

        min-height: 36px;
        padding: 7px 10px;

        background: #f0f9f7;
        border: 1px solid #cce6df;
        border-radius: 7px;

        color: #087c73;
        font-size: 12px;
        font-weight: 650;

        box-sizing: border-box;
    }

    .ms-tambah summary:hover {
        background: #e0f2ed;
    }

    .ms-tambah[open] summary {
        background: #e7f5f3;
    }

    /* ==========================================
       PANEL KOMODITAS
       ========================================== */

    .ms-grid > .ms-main {
        padding: 18px;
    }

    .ms-main .ms-head {
        align-items: center;
        gap: 12px;

        margin-bottom: 15px;
        padding-bottom: 14px;

        border-bottom: 1px solid #e5ebf2;
    }

    .ms-main .ms-head h2 {
        color: #18324f;
        font-size: 16px;
        font-weight: 700;

        margin: 0 0 4px;
    }

    .ms-main .ms-head p {
        font-size: 12px;
        color: #64748b;
    }

    /* Pencarian komoditas */

    .ms-main .ms-cari {
        gap: 7px;
    }

    .ms-main .ms-cari input {
        height: 36px;
        min-width: 0;
        border-radius: 7px;
        font-size: 12px;
    }

    .ms-main .ms-cari .btn {
        min-height: 36px;
        border-radius: 7px;
        padding: 0 14px;
        font-size: 12px;
    }

    /* Keterangan pengelolaan sektor */

    .ms-main .ms-hint {
        padding: 10px 13px;
        margin: 0 0 14px;

        border: 1px solid #e2e8f0;
        border-left: 3px solid #0d9488;

        background: #f6f8fa;
        border-radius: 6px;

        font-size: 12px;
        line-height: 1.6;
        color: #52677c;
    }

    /* ==========================================
       TABEL KOMODITAS
       ========================================== */

    .ms-main .ms-table {
        width: 100%;
        min-width: 0;
    }

    .ms-main .ms-table th {
        padding: 11px 12px;

        font-size: 11px;
        font-weight: 650;
        line-height: 1.45;

        white-space: normal;
        word-break: normal;
        overflow-wrap: normal;

        color: #52677c;
    }

    .ms-main .ms-table td {
        padding: 9px 12px;

        font-size: 12px;
        line-height: 1.5;

        vertical-align: middle;
    }

    .ms-main .ms-table tbody tr:nth-child(even) {
        background: #fafbfd;
    }

    .ms-main .ms-table tbody tr:hover {
        background: #f3f8f8;
    }

    .ms-main .ms-table .num {
        width: 82px;
        text-align: center;

        font-weight: 600;
        font-variant-numeric: tabular-nums;
    }

    .ms-main .ms-table .td-aksi {
        width: 55px;
        padding-right: 14px;
    }

    /* Form pengelolaan setiap komoditas */

    .ms-main .baris-form {
        display: flex;
        align-items: center;
        gap: 7px;

        min-width: 0;
        margin: 0;
    }

    .ms-main .baris-form input {
        flex: 1 1 120px;
        min-width: 90px;

        height: 34px;

        padding: 7px 9px;

        border: 1px solid #cfdbe7;
        border-radius: 6px;

        font-size: 12px;
        color: #334155;
        background: #fff;
    }

    .ms-main .baris-form .ms-select-satuan {
        flex: 1 1 125px;

        width: auto;
        min-width: 105px;
        max-width: 100%;

        height: 34px;
        padding: 5px 8px;

        border: 1px solid #cfdbe7;
        border-radius: 6px;

        font-family: inherit;
        font-size: 11px;

        background: #fff;
        color: #334155;

        box-sizing: border-box;
    }

    .ms-main .baris-form input:focus,
    .ms-main .baris-form select:focus {
        outline: none;
        border-color: #0d9488;
        box-shadow: 0 0 0 2px rgba(13,148,136,.10);
    }

    /* Tombol simpan */

    .ms-main .baris-form .btn {
        flex: 0 0 auto;

        height: 34px;
        min-height: 34px;

        padding: 0 11px;
        border-radius: 6px;

        font-size: 11px;
        font-weight: 600;

        color: #087c73;
        background: #e7f5f3;
        border: 1px solid #d1e9e3;
    }

    .ms-main .baris-form .btn:hover {
        background: #d4ede7;
    }

    /* Tautan sektor */

    .ms-main .ms-table .link-teal {
        font-size: 12px;
        font-weight: 500;
        line-height: 1.5;

        text-decoration: none;
        overflow-wrap: break-word;
    }

    .ms-main .ms-table .link-teal:hover {
        text-decoration: underline;
    }

    /* Tombol hapus */

    .ms-main .ms-table .acts .act-del {
        display: inline-flex;
        align-items: center;
        justify-content: center;

        width: 31px;
        height: 31px;

        border-radius: 6px;
    }

    .ms-main .ms-table .acts .act-del svg {
        width: 15px;
        height: 15px;
    }

    /* Pagination */

    .ms-main .ms-pager {
        margin-top: 16px;
        padding-top: 12px;

        border-top: 1px solid #e8edf3;
    }

    /* ==========================================
       RESPONSIVE
       ========================================== */

    @media (min-width: 901px) {

        /*
           Tinggi minimum bersama agar daftar sektor
           masih dapat digunakan ketika hasil pencarian
           komoditas hanya sedikit.
        */

        .ms-grid {
            min-height: 360px;
        }

    }

    @media (max-width: 1150px) {

        .ms-grid {
            grid-template-columns:
                210px minmax(0, 1fr);

            gap: 12px;
        }

        .ms-grid > .ms-side,
        .ms-grid > .ms-main {
            padding: 14px;
        }

        .ms-main .baris-form {
            flex-wrap: wrap;
        }

    }

    @media (max-width: 900px) {

        .ms-grid {
            grid-template-columns: minmax(0, 1fr);
            min-height: 0;
        }

        .ms-side .ms-list {
            flex: 0 1 auto;
            max-height: 300px !important;
        }

        .ms-grid > .ms-side,
        .ms-grid > .ms-main {
            width: 100%;
            align-self: auto !important;
        }

    }

    @media (max-width: 650px) {

        .ms-main .baris-form {
            flex-wrap: wrap;
        }

        .ms-main .baris-form input {
            flex: 1 1 100%;
        }

        .ms-main .baris-form .ms-select-satuan {
            flex: 1;
        }

        .ms-main .ms-head {
            align-items: stretch;
        }

        .ms-main .ms-cari {
            width: 100%;
        }

        .ms-main .ms-cari input {
            flex: 1;
            width: auto;
        }

        .ms-main .ms-pager {
            justify-content: center;
        }

    }


/* ==========================================
   IAS ANALISIS POTENSI WORKSPACE
   ========================================== */

.ms-analytics {
    background: transparent !important;
    border: 0 !important;
    padding: 0 !important;
    box-shadow: none !important;
    min-width: 0;
}

/* Header halaman */

.ms-analytics .ms-analytics-head {
    padding: 20px 22px;
    margin-bottom: 16px;

    background: #fff;
    border: 1px solid #dce5ee;
    border-radius: 11px;
}

.ms-analytics .ms-analytics-head h2 {
    font-size: 19px;
    line-height: 1.4;
    color: #18324f;
}

.ms-analytics .ms-analytics-head p {
    font-size: 12px;
    line-height: 1.6;
    color: #64748b;
}

/* Pencarian utama */

.ms-analytics .ms-search-komoditas {
    background: #fff;
    border: 1px solid #dce5ee;
    border-radius: 10px;
    padding: 16px 18px;
    margin-bottom: 12px;
}

.ms-analytics .ms-search-komoditas-title {
    color: #18324f;
    font-size: 13px;
    font-weight: 650;
}

.ms-analytics .ms-search-komoditas form {
    display: flex;
    align-items: center;
    gap: 9px;
}

.ms-analytics .ms-search-komoditas input {
    flex: 1;
    min-width: 0;
    height: 38px;
    font-size: 13px;
    border-radius: 7px;
}

.ms-analytics .ms-search-komoditas .btn {
    min-height: 38px;
    border-radius: 7px;
    color: #fff;
    background: #087f83;
    border: 1px solid #087f83;
}

/* Filter */

.ms-analytics form select,
.ms-analytics form input[type="search"] {
    box-sizing: border-box;
    min-width: 0;
}

.ms-analytics .ms-analytics-context {
    margin: 14px 0;
    gap: 6px;
}

.ms-analytics .ms-analytics-chip {
    border-radius: 6px;
    font-size: 11px;
    padding: 5px 9px;
}

.ms-analytics .ms-hint {
    background: #f3f7f8;
    border: 1px solid #dce5ee;
    border-left: 3px solid #0d9488;
    color: #52677c;
    padding: 11px 14px;
    margin-bottom: 16px;
    font-size: 12px;
    line-height: 1.7;
}

/* Indikator utama */

.ms-analytics .ms-analysis-stats {
    display: grid;
    grid-template-columns:
        repeat(3, minmax(0, 1fr));
    gap: 13px;
    margin-bottom: 16px;
}

.ms-analytics .ms-analysis-stats article {
    min-width: 0;
    background: #fff;
    border: 1px solid #dce5ee;
    border-radius: 10px;
    padding: 17px 18px;
    box-shadow: none;
}

.ms-analytics .ms-analysis-stats article > span {
    font-size: 12px;
    color: #52677c;
    font-weight: 600;
}

.ms-analytics .ms-analysis-stats article > strong {
    font-size: 29px;
    line-height: 1.3;
    margin: 8px 0;
    color: #18324f;
    font-variant-numeric: tabular-nums;
}

.ms-analytics .ms-analysis-stats article > small {
    font-size: 11px;
    line-height: 1.5;
    color: #64748b;
}

/* Komoditas terpilih */

.ias-potensi-selected {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 12px;

    padding: 16px 18px;
    margin-bottom: 19px;

    background: #fff;
    border: 1px solid #dce5ee;
    border-radius: 10px;
}

.ias-potensi-selected-icon {
    display: flex;
    align-items: center;
    justify-content: center;

    width: 43px;
    height: 43px;
    flex: 0 0 43px;

    color: #087f83;
    background: #e6f5f2;
    border-radius: 9px;
}

.ias-potensi-selected-icon svg {
    width: 23px;
    height: 23px;
}

.ias-potensi-selected > div:nth-child(2) {
    flex: 1;
    min-width: 0;
}

.ias-potensi-selected small,
.ias-potensi-selected p {
    display: block;
    font-size: 12px;
    color: #64748b;
    margin: 0;
}

.ias-potensi-selected h3 {
    color: #18324f;
    font-size: 20px;
    font-weight: 700;
    margin: 4px 0;
    text-transform: capitalize;
}

.ias-potensi-final {
    background: #e7f5ef;
    color: #15803d;
    padding: 6px 9px;
    border-radius: 6px;
    font-size: 11px;
    font-weight: 600;
}

/* Judul kelompok */

.ias-potensi-section-heading {
    margin: 18px 0 12px;
}

.ias-potensi-section-heading h3,
.ias-potensi-panel h3 {
    margin: 0 0 5px;
    color: #18324f;
    font-size: 15px;
    line-height: 1.4;
    font-weight: 650;
}

.ias-potensi-section-heading p,
.ias-potensi-panel-head p {
    font-size: 12px;
    color: #64748b;
    line-height: 1.6;
    margin: 0;
}

/* Ringkasan satuan */

.ias-potensi-unit-grid {
    display: grid;
    grid-template-columns:
        repeat(auto-fit, minmax(min(170px, 100%), 1fr));
    gap: 12px;
    margin-bottom: 17px;
}

.ias-potensi-unit-card {
    display: flex;
    flex-direction: column;
    gap: 8px;
    min-width: 0;

    padding: 16px 18px;

    background: #fff;
    border: 1px solid #dce5ee;
    border-radius: 10px;
}

.ias-potensi-unit-card > span {
    font-size: 12px;
    font-weight: 600;
    color: #52677c;
}

.ias-potensi-unit-card > strong {
    color: #18324f;
    font-size: 26px;
    line-height: 1.3;
    font-variant-numeric: tabular-nums;
    overflow-wrap: anywhere;
}

.ias-potensi-unit-card > small {
    font-size: 11px;
    color: #64748b;
}

.ias-potensi-unit-card.is-unknown {
    border-color: #e8dfc8;
}

.ias-potensi-unit-card.is-unknown > span {
    color: #946319;
}

/* Panel analisis */

.ias-potensi-panel {
    min-width: 0;
    background: #fff;

    border: 1px solid #dce5ee;
    border-radius: 11px;

    padding: 19px 21px;
    margin-bottom: 16px;
}

.ias-potensi-panel-head {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 15px;
    margin-bottom: 17px;
}

.ias-potensi-panel-head svg {
    flex-shrink: 0;
    color: #087f83;
}

/* Kelengkapan satuan */

.ias-quality-number {
    margin-bottom: 12px;
    color: #087f83;
    font-size: 29px;
    font-weight: 700;
}

.ias-quality-track {
    width: 100%;
    height: 10px;
    border-radius: 6px;
    background: #e9eef3;
    overflow: hidden;
}

.ias-quality-track > div {
    height: 100%;
    background: #0d9488;
    border-radius: 6px;
}

.ias-quality-caption {
    display: flex;
    flex-wrap: wrap;
    justify-content: space-between;
    gap: 10px;
    margin-top: 13px;
    font-size: 12px;
    color: #52677c;
}

.ias-quality-caption > span {
    display: flex;
    align-items: center;
    gap: 6px;
}

.ias-dot-known,
.ias-dot-unknown {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    display: inline-block;
}

.ias-dot-known {
    background: #0d9488;
}

.ias-dot-unknown {
    background: #cbd5e1;
}

.ias-quality-note {
    margin: 14px 0 0;
    padding: 11px 13px;
    background: #f8fafc;
    border-radius: 7px;
    font-size: 12px;
    line-height: 1.65;
    color: #52677c;
}

/* Pilihan satuan pembanding */

.ias-ranking-selector {
    display: flex;
    align-items: center;
    gap: 12px;
    flex-wrap: wrap;
    margin-bottom: 19px;
    padding-bottom: 14px;
    border-bottom: 1px solid #e8edf3;
}

.ias-ranking-selector label {
    font-size: 12px;
    font-weight: 600;
    color: #475569;
}

.ias-ranking-selector select {
    min-width: 150px;
    max-width: 100%;
    height: 36px;
    padding: 0 10px;
    border: 1px solid #d1dce8;
    border-radius: 7px;
    background: #fff;
    color: #18324f;
    font-family: inherit;
    font-size: 12px;
}

/* Grafik peringkat */

.ias-ranking-content[hidden] {
    display: none !important;
}

.ias-ranking-row {
    margin: 0 0 19px;
}

.ias-ranking-row-head {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 12px;

    margin-bottom: 8px;

    font-size: 12px;
    line-height: 1.5;
    color: #334155;
}

.ias-ranking-row-head span {
    min-width: 0;
    overflow-wrap: anywhere;
}

.ias-ranking-row-head strong {
    color: #18324f;
    font-variant-numeric: tabular-nums;
    white-space: nowrap;
}

.ias-ranking-track {
    width: 100%;
    height: 9px;
    background: #e9eef3;
    border-radius: 5px;
    overflow: hidden;
}

.ias-ranking-track > div {
    height: 100%;
    border-radius: 5px;
    background: #087f83;
}

.ias-ranking-row small {
    display: block;
    margin-top: 6px;
    color: #64748b;
    font-size: 11px;
}

.ias-ranking-insight {
    padding: 12px 14px;
    margin-top: 15px;

    background: #f2f8f7;
    border-left: 3px solid #0d9488;
    border-radius: 5px;

    color: #40566e;
    font-size: 12px;
    line-height: 1.7;
}

/* Tabel rincian */

.ms-analytics .ms-analysis-ranking {
    background: #fff;
    border: 1px solid #dce5ee;
    border-radius: 11px;
    padding: 19px 21px;
    margin-bottom: 16px;
    min-width: 0;
    box-shadow: none;
}

.ms-analytics .ms-analysis-ranking-header h3 {
    font-size: 15px;
    color: #18324f;
}

.ms-analytics .ms-analysis-ranking-header p {
    font-size: 12px;
    line-height: 1.6;
    color: #64748b;
}

.ias-potensi-table-tools {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 10px;
    margin: 15px 0 10px;
}

.ias-potensi-search {
    display: flex;
    align-items: center;
    gap: 7px;

    flex: 1;
    min-width: 150px;
    max-width: 360px;

    height: 36px;
    padding: 0 11px;
    border: 1px solid #d1dce8;
    border-radius: 7px;

    background: #fff;
    color: #64748b;
    box-sizing: border-box;
}

.ias-potensi-search svg {
    flex-shrink: 0;
}

.ias-potensi-search input {
    flex: 1;
    min-width: 0;
    width: 100%;
    background: transparent;
    border: 0;
    outline: 0;
    font-family: inherit;
    font-size: 12px;
}

.ias-potensi-search:focus-within {
    border-color: #0d9488;
    box-shadow: 0 0 0 2px rgba(13,148,136,.1);
}

.ias-export-button {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;

    margin-left: auto;
    min-height: 36px;
    padding: 0 12px;

    border: 1px solid #b8ded5;
    border-radius: 7px;

    background: #f1faf7;
    color: #087f83;

    font-family: inherit;
    font-size: 12px;
    font-weight: 600;
    cursor: pointer;
}

.ias-export-button:hover {
    background: #e1f4ed;
}

.ias-export-button:disabled {
    opacity: .5;
    cursor: not-allowed;
}

.ias-search-result {
    margin: 0 0 12px;
    font-size: 11px;
    color: #64748b;
}

.ms-analytics .ms-pemda-table-wrap {
    border: 1px solid #e1e8ef;
    border-radius: 8px;
    overflow-x: auto;
}

.ms-analytics .ms-pemda-table {
    width: 100%;
    border-collapse: collapse;
}

.ms-analytics .ms-pemda-table th {
    padding: 11px 14px;
    background: #f0f4f8;
    font-size: 11px;
    line-height: 1.5;
    color: #52677c;
    white-space: normal;
    word-break: normal;
}

.ms-analytics .ms-pemda-table td {
    padding: 12px 14px;
    font-size: 12px;
    line-height: 1.6;
    border-bottom: 1px solid #e8edf3;
}

.ms-analytics .ms-pemda-table tr:last-child td {
    border-bottom: 0;
}

.ms-analytics .ms-pemda-table tbody tr:nth-child(even) {
    background: #fafbfd;
}

.ms-analytics .ms-pemda-table tr[hidden] {
    display: none !important;
}

.ms-analytics .ms-pemda-unit {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 6px;
    margin: 3px 0;
}

.ms-analytics .ms-pemda-unit strong {
    font-variant-numeric: tabular-nums;
    color: #18324f;
}

/* Kondisi data kosong */

.ias-potensi-empty {
    padding: 30px 20px;
    margin-bottom: 16px;

    text-align: center;
    border: 1px solid #dce5ee;
    border-radius: 11px;
    background: #fff;
}

.ias-potensi-empty svg {
    width: 38px;
    height: 38px;
    color: #94a3b8;
    margin-bottom: 10px;
}

.ias-potensi-empty h3 {
    color: #18324f;
    font-size: 16px;
    margin: 0 0 8px;
}

.ias-potensi-empty p {
    font-size: 13px;
    color: #64748b;
    line-height: 1.6;
    margin: 0 0 8px;
}

.ias-potensi-empty small {
    font-size: 11px;
    color: #64748b;
}

/* Catatan dasar data */

.ms-analytics .ms-analysis-footnote {
    font-size: 12px;
    line-height: 1.75;
    color: #64748b;
    padding: 14px 2px;
    border-top: 1px solid #dce5ee;
}

/* Responsive */

@media (max-width: 700px) {

    .ms-analytics .ms-analysis-stats {
        grid-template-columns:
            repeat(2, minmax(0, 1fr));
        gap: 9px;
    }

    .ms-analytics .ms-analysis-stats article {
        padding: 13px;
    }

    .ias-potensi-panel,
    .ms-analytics .ms-analysis-ranking {
        padding: 15px;
    }

    .ias-potensi-selected {
        padding: 14px;
    }

    .ias-ranking-row-head {
        flex-wrap: wrap;
        gap: 4px;
    }

    .ias-quality-caption {
        flex-direction: column;
        align-items: flex-start;
    }

}

@media (max-width: 400px) {

    .ms-analytics .ms-analysis-stats {
        grid-template-columns: minmax(0, 1fr);
    }

    .ias-potensi-search {
        max-width: none;
        flex-basis: 100%;
    }

    .ias-export-button {
        margin-left: 0;
    }

}


    /* ==========================================
       IAS RESET FILTER POTENSI
       ========================================== */

    .ms-analytics .ias-potensi-filter-actions {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
        min-width: 0;
    }

    .ms-analytics .ias-potensi-filter-actions .btn,
    .ms-analytics .ias-potensi-reset {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;

        height: 38px;
        min-height: 38px;
        padding: 0 13px;

        border-radius: 7px;
        font-family: inherit;
        font-size: 12px;
        font-weight: 600;

        white-space: nowrap;
        box-sizing: border-box;
        margin: 0;
    }

    .ms-analytics .ias-potensi-reset {
        background: #fff;
        border: 1px solid #d1dce8;
        color: #52677c;
        text-decoration: none;
        cursor: pointer;

        transition:
            background .15s,
            border-color .15s,
            color .15s;
    }

    .ms-analytics .ias-potensi-reset:hover {
        background: #f1f5f9;
        border-color: #a8b9cb;
        color: #334155;
    }

    .ms-analytics .ias-potensi-reset:focus-visible {
        outline: 2px solid #0d9488;
        outline-offset: 2px;
    }

    .ms-analytics .ias-potensi-reset svg {
        flex-shrink: 0;
    }

    @media (max-width: 650px) {

        .ms-analytics .ias-potensi-filter-actions {
            width: 100%;
            grid-column: 1 / -1;
        }

        .ms-analytics .ias-potensi-filter-actions .btn,
        .ms-analytics .ias-potensi-reset {
            flex: 1;
        }

    }


/* IAS - KONDISI AWAL ANALISIS */

.ias-analysis-initial {
    display: flex;
    flex-direction: column;
    align-items: center;

    padding: 38px 24px;
    margin-top: 16px;

    background: #fff;
    border: 1px solid #dce5ee;
    border-radius: 11px;

    text-align: center;
}

.ias-analysis-initial-icon {
    display: flex;
    align-items: center;
    justify-content: center;

    width: 58px;
    height: 58px;

    margin-bottom: 16px;

    background: #edf5f5;
    color: #087f83;
    border-radius: 12px;
}

.ias-analysis-initial h3 {
    color: #18324f;
    font-size: 16px;
    font-weight: 650;
    margin: 0 0 9px;
}

.ias-analysis-initial p {
    max-width: 460px;
    margin: 0;

    font-size: 13px;
    line-height: 1.7;
    color: #64748b;
}

.ms-analytics-filters select:disabled {
    background: #f1f5f9;
    color: #94a3b8;
    cursor: not-allowed;
    opacity: 1;
}

.ms-analytics-filters button:disabled {
    opacity: .5;
    cursor: not-allowed;
}


/* ==========================================
   IAS - FILTER KOMODITAS TERPADU
   ========================================== */

.ias-unified-filter {
    position: relative;
    min-width: 0;

    padding: 20px 22px;
    margin-bottom: 17px;

    background: #fff;
    border: 1px solid #dce5ee;
    border-radius: 11px;
    box-sizing: border-box;
}

.ias-unified-header {
    padding-bottom: 17px;
    margin-bottom: 17px;
    border-bottom: 1px solid #e5ebf2;
}

.ias-unified-header h2 {
    margin: 9px 0 6px;
    color: #18324f;
    font-size: 19px;
    font-weight: 700;
    line-height: 1.4;
}

.ias-unified-header p {
    margin: 0;
    color: #64748b;
    font-size: 12px;
    line-height: 1.6;
}

/* Satu baris filter desktop */

.ias-unified-form {
    display: grid;

    grid-template-columns:
        minmax(170px, .85fr)
        minmax(240px, 1.4fr)
        auto;

    align-items: end;
    gap: 12px;

    margin: 0;
}

.ias-unified-field {
    min-width: 0;
}

.ias-unified-field > label {
    display: block;

    margin: 0 0 7px;

    font-size: 12px;
    font-weight: 600;
    color: #475569;
}

.ias-unified-field > select {
    width: 100%;
    min-width: 0;
    height: 39px;

    padding: 0 11px;

    background: #fff;
    border: 1px solid #d1dce8;
    border-radius: 7px;

    font: inherit;
    font-size: 12px;
    color: #334155;

    box-sizing: border-box;
}

.ias-unified-field > select:focus {
    outline: none;
    border-color: #0d9488;
    box-shadow: 0 0 0 3px rgba(13,148,136,.10);
}

/* Tom Select */

.ias-unified-filter .ts-wrapper {
    width: 100%;
    min-width: 0;
}

.ias-unified-filter .ts-control {
    min-height: 39px;

    padding: 9px 12px;

    border: 1px solid #d1dce8;
    border-radius: 7px;

    font-size: 12px;
    color: #334155;

    box-shadow: none;
    align-items: center;
    box-sizing: border-box;
}

.ias-unified-filter .ts-wrapper.focus .ts-control {
    border-color: #0d9488;
    box-shadow: 0 0 0 3px rgba(13,148,136,.10);
}

.ias-unified-filter .ts-control input {
    font-size: 12px;
    font-family: inherit;
}

.ias-unified-filter .ts-control input::placeholder {
    color: #94a3b8;
}

.ias-unified-filter .ts-dropdown {
    z-index: 100;

    border: 1px solid #dce5ee;
    border-radius: 8px;

    background: #fff;
    box-shadow: 0 8px 25px rgba(15,23,42,.10);
}

.ias-unified-filter .ts-dropdown-content {
    max-height: 300px;
}

.ias-unified-filter .ts-dropdown .option {
    padding: 9px 12px;
    border-bottom: 1px solid #f0f3f6;
}

.ias-unified-filter .ts-dropdown .active {
    background: #e7f5f3;
    color: #087f83;
}

.ias-unified-filter .ias-option-name {
    display: block;

    font-weight: 600;
    font-size: 12px;
    line-height: 1.5;
}

.ias-unified-filter .ias-option-sector {
    display: block;

    margin-top: 3px;
    color: #64748b;
    font-size: 11px;
}

/* Tombol aksi */

.ias-unified-actions {
    display: flex;
    align-items: center;
    gap: 8px;
}

.ias-unified-actions .ias-unified-submit,
.ias-unified-actions .ias-potensi-reset {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;

    height: 39px;
    min-height: 39px;

    margin: 0;
    padding: 0 13px;

    border-radius: 7px;

    font-family: inherit;
    font-size: 12px;
    font-weight: 600;

    white-space: nowrap;
    box-sizing: border-box;
}

.ias-unified-actions .ias-unified-submit {
    color: #fff;
    background: #087f83;
    border: 1px solid #087f83;
    cursor: pointer;
}

.ias-unified-actions .ias-unified-submit:hover {
    background: #076c70;
    border-color: #076c70;
}

.ias-unified-actions .ias-unified-submit:disabled {
    color: #8cb4b3;
    background: #eef5f5;
    border-color: #eef5f5;
    cursor: not-allowed;
    opacity: 1;
}

/* Petunjuk pencarian */

.ias-unified-help {
    display: flex;
    align-items: flex-start;
    gap: 7px;

    margin-top: 13px;

    font-size: 12px;
    line-height: 1.65;
    color: #64748b;
}

.ias-unified-help svg {
    flex-shrink: 0;
    margin-top: 2px;
    color: #087f83;
}

/* RESPONSIVE */

@media (max-width: 1100px) {

    .ias-unified-form {
        grid-template-columns:
            minmax(0, 1fr)
            minmax(0, 1.4fr);
    }

    .ias-unified-actions {
        grid-column: 1 / -1;
        justify-content: flex-end;
    }

}

@media (max-width: 600px) {

    .ias-unified-filter {
        padding: 16px;
    }

    .ias-unified-form {
        grid-template-columns: minmax(0, 1fr);
        gap: 12px;
    }

    .ias-unified-actions {
        width: 100%;
    }

    .ias-unified-actions > * {
        flex: 1;
    }

    .ias-unified-header h2 {
        font-size: 17px;
    }

}


/* ==========================================
   IAS UNIFIED FILTER ALIGNMENT
   ========================================== */

.ias-unified-filter {
    padding: 18px 22px !important;
    border-radius: 11px;
}

.ias-unified-header {
    padding-bottom: 15px;
    margin-bottom: 15px;
}

.ias-unified-header h2 {
    margin: 7px 0 5px;
    font-size: 19px;
}

.ias-unified-form {
    display: grid !important;

    grid-template-columns:
        minmax(0, 1.5fr)
        minmax(0, 1fr)
        auto !important;

    align-items: end !important;
    gap: 11px !important;
}

/* Komoditas di kiri */

.ias-unified-form > .ias-unified-field:has(#ms-analisis-komoditas) {
    grid-column: 1;
    grid-row: 1;
}

/* Sektor di kanan */

.ias-unified-form > .ias-unified-field:has(#ms-analisis-sektor) {
    grid-column: 2;
    grid-row: 1;
}

/* Tombol aksi */

.ias-unified-form > .ias-unified-actions {
    grid-column: 3;
    grid-row: 1;
    align-self: end;
}

/* Posisi label seragam */

.ias-unified-form .ias-unified-field {
    display: flex;
    flex-direction: column;
    justify-content: flex-end;

    min-width: 0;
    margin: 0 !important;
    padding: 0 !important;
    gap: 6px;
}

.ias-unified-field > label {
    margin: 0 !important;
    padding: 0 !important;

    font-size: 12px;
    font-weight: 600;
    line-height: 18px;
    color: #475569;
}

/* Samakan tinggi semua input */

.ias-unified-field > select,
.ias-unified-filter .ts-control {
    width: 100% !important;

    height: 39px !important;
    min-height: 39px !important;
    max-height: 39px !important;

    padding: 0 12px !important;

    border: 1px solid #d1dce8 !important;
    border-radius: 7px !important;

    background-color: #fff;
    box-sizing: border-box !important;

    font-size: 12px !important;
    line-height: 1.5;
}

/* Perbaikan Tom Select */

.ias-unified-filter .ts-wrapper {
    width: 100% !important;
    min-width: 0 !important;

    height: 39px !important;
    min-height: 39px !important;

    margin: 0 !important;
    padding: 0 !important;
}

.ias-unified-filter .ts-control {
    display: flex !important;
    align-items: center !important;

    flex-wrap: nowrap !important;
    gap: 4px;

    padding-right: 30px !important;
    overflow: hidden;
}

/* Hilangkan ukuran input global yang
   menyebabkan Tom Select terlalu tinggi */

.ias-unified-filter .ts-control > input {
    height: 20px !important;
    min-height: 0 !important;
    max-height: 20px !important;

    padding: 0 !important;
    margin: 0 !important;

    border: 0 !important;
    border-radius: 0 !important;

    background: transparent !important;
    box-shadow: none !important;

    line-height: 20px !important;
    font-size: 12px !important;

    min-width: 0;
}

.ias-unified-filter .ts-control > .item {
    min-width: 0;
    max-width: 100%;
    margin: 0 !important;

    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;

    line-height: 20px;
}

/* Dropdown indikator */

.ias-unified-filter .ts-wrapper.single .ts-control::after {
    right: 13px;
    top: 50%;
}

/* Fokus input */

.ias-unified-filter .ts-wrapper.focus .ts-control,
.ias-unified-field > select:focus {
    border-color: #0d9488 !important;
    box-shadow: 0 0 0 3px rgba(13,148,136,.10) !important;
}

/* Tombol sejajar dengan input */

.ias-unified-actions {
    display: flex !important;
    align-items: center !important;

    flex-wrap: nowrap;
    gap: 8px;

    margin: 0 !important;
    padding: 0 !important;
}

.ias-unified-actions .ias-unified-submit,
.ias-unified-actions .ias-potensi-reset {
    height: 39px !important;
    min-height: 39px !important;
    max-height: 39px !important;

    padding: 0 12px !important;
    margin: 0 !important;

    box-sizing: border-box;
    border-radius: 7px;
    white-space: nowrap;
}

/* Tombol reset */

.ias-unified-actions .ias-potensi-reset {
    background: #fff;
    border: 1px solid #d1dce8;
    color: #52677c;
    text-decoration: none;
}

.ias-unified-actions .ias-potensi-reset:hover {
    background: #f1f5f9;
}

/* Petunjuk filter */

.ias-unified-help {
    margin-top: 12px;
    font-size: 11.5px;
    color: #64748b;
    line-height: 1.6;
}

/* RESPONSIVE */

@media (max-width: 1100px) {

    .ias-unified-form {
        grid-template-columns:
            minmax(0, 1.5fr)
            minmax(0, 1fr) !important;
    }

    .ias-unified-form > .ias-unified-actions {
        grid-column: 1 / -1;
        grid-row: 2;
        justify-content: flex-end;
    }

}

@media (max-width: 600px) {

    .ias-unified-filter {
        padding: 16px !important;
    }

    .ias-unified-form {
        grid-template-columns: minmax(0, 1fr) !important;
    }

    .ias-unified-form > .ias-unified-field:has(#ms-analisis-komoditas) {
        grid-column: 1;
        grid-row: 1;
    }

    .ias-unified-form > .ias-unified-field:has(#ms-analisis-sektor) {
        grid-column: 1;
        grid-row: 2;
    }

    .ias-unified-form > .ias-unified-actions {
        grid-column: 1;
        grid-row: 3;
    }

    .ias-unified-actions > * {
        flex: 1;
    }

}


/* ==========================================
   IAS POTENSI VISUAL CHARTS
   ========================================== */

.ias-visual-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 15px;
    margin-bottom: 16px;
}

.ias-visual-card {
    min-width: 0;
    padding: 20px;
    background: #fff;
    border: 1px solid #dce5ee;
    border-radius: 11px;
    box-sizing: border-box;
}

.ias-visual-card h3 {
    margin: 0 0 5px;
    font-size: 15px;
    font-weight: 650;
    color: #18324f;
    line-height: 1.5;
}

.ias-visual-desc {
    margin: 0 0 18px;
    color: #64748b;
    font-size: 12px;
    line-height: 1.6;
}

.ias-donut-layout {
    display: flex;
    align-items: center;
    justify-content: center;
    flex-wrap: wrap;
    gap: 24px;
    min-height: 190px;
}

.ias-donut {
    position: relative;
    flex: 0 0 155px;
    width: 155px;
    height: 155px;
    border-radius: 50%;
    background: #e9eef3;
}

.ias-donut-center {
    position: absolute;
    inset: 23px;

    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;

    padding: 8px;
    background: #fff;
    border-radius: 50%;
    text-align: center;
}

.ias-donut-center strong {
    font-size: 24px;
    font-weight: 700;
    color: #18324f;
    line-height: 1.3;
    font-variant-numeric: tabular-nums;
    overflow-wrap: anywhere;
}

.ias-donut-center small {
    margin-top: 4px;
    font-size: 11px;
    color: #64748b;
}

.ias-chart-legend {
    flex: 1 1 180px;
    min-width: 0;
    max-width: 100%;
}

.ias-legend-row {
    display: flex;
    align-items: flex-start;
    gap: 8px;

    padding: 9px 0;
    border-bottom: 1px solid #edf1f5;

    font-size: 12px;
    line-height: 1.5;
    color: #475569;
}

.ias-legend-row:last-child {
    border-bottom: 0;
}

.ias-legend-dot {
    width: 9px;
    height: 9px;
    flex: 0 0 9px;
    border-radius: 50%;
    margin-top: 4px;
}

.ias-legend-name {
    flex: 1;
    min-width: 0;
    overflow-wrap: break-word;
}

.ias-legend-value {
    font-weight: 650;
    color: #18324f;
    white-space: nowrap;
    font-variant-numeric: tabular-nums;
}

.ias-chart-bars {
    display: flex;
    flex-direction: column;
    gap: 17px;
    padding: 5px 0;
}

.ias-chart-bar-head {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 12px;
    margin-bottom: 7px;
    font-size: 12px;
    color: #334155;
}

.ias-chart-bar-head strong {
    white-space: nowrap;
    font-variant-numeric: tabular-nums;
}

.ias-chart-bar-track {
    height: 10px;
    background: #e9eef3;
    border-radius: 5px;
    overflow: hidden;
}

.ias-chart-bar-fill {
    height: 100%;
    background: #087f83;
    border-radius: 5px;
    transition: width .25s ease;
}

.ias-chart-note {
    margin: 17px 0 0;
    padding-top: 13px;
    border-top: 1px solid #e8edf3;

    color: #64748b;
    font-size: 11.5px;
    line-height: 1.7;
}

.ias-chart-empty {
    padding: 24px 15px;
    text-align: center;
    color: #64748b;
    font-size: 12px;
    line-height: 1.7;
}

.ias-contribution-chart {
    margin-bottom: 16px;
}

@media (max-width: 900px) {
    .ias-visual-grid {
        grid-template-columns: minmax(0, 1fr);
    }
}

@media (max-width: 600px) {
    .ias-visual-card {
        padding: 15px;
    }

    .ias-donut-layout {
        gap: 12px;
    }

    .ias-chart-legend {
        flex-basis: 100%;
    }
}

@media (prefers-reduced-motion: reduce) {
    .ias-chart-bar-fill {
        transition: none;
    }
}


/* ==========================================
   IAS FEATURE NAVIGATION CARDS
   ========================================== */

.ms-tabs.ias-feature-tabs {
    display: grid !important;

    grid-template-columns:
        repeat(2, minmax(0, 1fr));

    align-items: stretch !important;
    gap: 14px !important;

    width: 100%;
    margin: 0 0 18px !important;
    padding: 0 !important;

    border: 0 !important;
    background: transparent !important;

    box-sizing: border-box;
}

/* Kartu fitur */

.ms-tabs.ias-feature-tabs > .ias-feature-card {
    position: relative;

    display: flex !important;
    align-items: center !important;
    justify-content: flex-start !important;

    min-width: 0;
    min-height: 88px;

    gap: 13px !important;
    padding: 16px 19px !important;
    margin: 0 !important;

    background: #fff !important;
    border: 1px solid #dce5ee !important;
    border-radius: 10px !important;

    color: #18324f !important;

    text-decoration: none !important;
    text-align: left !important;
    white-space: normal !important;

    box-sizing: border-box;
    overflow: hidden;

    transition:
        background .18s ease,
        border-color .18s ease;
}

/* Ikon */

.ias-feature-card .ias-feature-icon {
    display: flex;
    align-items: center;
    justify-content: center;

    width: 43px;
    height: 43px;
    flex: 0 0 43px;

    border-radius: 8px;

    background: #edf2f7;
    color: #52677c;
}

.ias-feature-icon svg {
    width: 23px;
    height: 23px;
}

/* Judul dan deskripsi */

.ias-feature-card .ias-feature-copy {
    display: flex;
    flex-direction: column;
    justify-content: center;

    flex: 1;
    min-width: 0;
    gap: 5px;

    text-align: left;
}

.ias-feature-copy strong {
    display: block;

    color: #18324f;

    font-size: 14px;
    font-weight: 700;
    line-height: 1.4;
}

.ias-feature-copy small {
    display: block;

    color: #64748b;

    font-size: 12px;
    font-weight: 400;
    line-height: 1.6;

    white-space: normal;
    overflow-wrap: break-word;
}

.ias-feature-arrow {
    flex: 0 0 17px;
    color: #94a3b8;
}

/* Hover */

.ms-tabs.ias-feature-tabs > .ias-feature-card:hover {
    background: #f8fbfc !important;
    border-color: #9cc9c4 !important;
}

.ias-feature-card:focus-visible {
    outline: 2px solid #0d9488;
    outline-offset: 3px;
}

/* ==========================================
   FITUR AKTIF
   ========================================== */

.ms-tabs.ias-feature-tabs > .ias-feature-card.is-active {
    background: #eff8f7 !important;
    border-color: #0d9488 !important;
}

.ias-feature-card.is-active .ias-feature-icon {
    background: #087f83;
    color: #fff;
}

.ias-feature-card.is-active .ias-feature-copy strong {
    color: #087f83;
}

.ias-feature-card.is-active .ias-feature-arrow {
    color: #087f83;
}

/* Indikator bawah fitur aktif */

.ias-feature-card::after {
    content: "";

    position: absolute;
    left: 18px;
    right: 18px;
    bottom: 0;

    height: 3px;

    border-radius: 3px 3px 0 0;
    background: transparent;
}

.ias-feature-card.is-active::after {
    background: #087f83;
}

/* ==========================================
   RESPONSIVE
   ========================================== */

@media (max-width: 950px) {

    .ms-tabs.ias-feature-tabs > .ias-feature-card {
        padding: 14px !important;
        gap: 10px !important;
    }

    .ias-feature-card .ias-feature-icon {
        width: 37px;
        height: 37px;
        flex-basis: 37px;
    }

    .ias-feature-copy strong {
        font-size: 13px;
    }

    .ias-feature-copy small {
        font-size: 11px;
    }
}

@media (max-width: 650px) {

    .ms-tabs.ias-feature-tabs {
        grid-template-columns: minmax(0, 1fr);
        gap: 9px !important;
    }

    .ms-tabs.ias-feature-tabs > .ias-feature-card {
        min-height: 76px;
    }
}

@media (prefers-reduced-motion: reduce) {

    .ias-feature-card {
        transition: none !important;
    }
}


/* ==========================================
   IAS TOP5 POTENSI OVERVIEW
   ========================================== */

.ias-top-overview {
    min-width: 0;
    margin-top: 20px;
}

.ias-top-heading {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;

    margin: 0 0 16px;
}

.ias-top-heading h2 {
    margin: 0 0 5px;

    font-size: 18px;
    font-weight: 700;
    line-height: 1.4;

    color: #18324f;
}

.ias-top-heading p {
    margin: 0;

    font-size: 12px;
    line-height: 1.6;

    color: #64748b;
}

.ias-top-final {
    display: inline-flex;
    align-items: center;
    gap: 5px;

    padding: 6px 10px;

    background: #e6f5f2;
    border: 1px solid #cee9e3;
    border-radius: 6px;

    color: #087f83;

    font-size: 11px;
    font-weight: 600;
    white-space: nowrap;
}

/* Indikator utama */

.ias-top-stats {
    display: grid;

    grid-template-columns:
        repeat(4, minmax(0, 1fr));

    gap: 12px;
    margin-bottom: 16px;
}

.ias-top-stat {
    min-width: 0;

    padding: 17px;

    background: #fff;
    border: 1px solid #dce5ee;
    border-radius: 10px;

    box-sizing: border-box;
}

.ias-top-stat-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 7px;

    margin-bottom: 9px;
}

.ias-top-stat-head > span {
    font-size: 12px;
    font-weight: 600;
    line-height: 1.5;
    color: #64748b;
}

.ias-top-stat-icon {
    display: flex;
    align-items: center;
    justify-content: center;

    width: 32px;
    height: 32px;
    flex: 0 0 32px;

    background: #e7f5f3;
    color: #087f83;
    border-radius: 7px;
}

.ias-top-stat > strong {
    display: block;

    margin-bottom: 6px;

    font-size: 29px;
    font-weight: 700;
    line-height: 1.3;

    color: #18324f;

    font-variant-numeric: tabular-nums;
}

.ias-top-stat > small {
    color: #64748b;
    font-size: 11px;
    line-height: 1.5;
}

/* Layout grafik */

.ias-top-grid {
    display: grid;

    grid-template-columns:
        repeat(2, minmax(0, 1fr));

    align-items: stretch;
    gap: 15px;
}

.ias-top-card {
    display: flex;
    flex-direction: column;

    min-width: 0;
    padding: 19px;

    background: #fff;
    border: 1px solid #dce5ee;
    border-radius: 11px;

    box-sizing: border-box;
}

.ias-top-card-header {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 12px;

    padding-bottom: 14px;
    margin-bottom: 10px;

    border-bottom: 1px solid #e8edf3;
}

.ias-top-card-header h3 {
    margin: 0 0 5px;

    font-size: 15px;
    font-weight: 700;
    line-height: 1.5;

    color: #18324f;
}

.ias-top-card-header p {
    margin: 0;

    font-size: 11.5px;
    line-height: 1.6;

    color: #64748b;
}

.ias-top-card-header > svg {
    flex-shrink: 0;
    color: #087f83;
}

.ias-top-list {
    flex: 1;
    min-width: 0;
}

/* Baris grafik yang dapat diklik */

.ias-top-row {
    margin: 0;
}

.ias-top-entry {
    display: block;

    padding: 11px 8px;

    border: 1px solid transparent;
    border-radius: 7px;

    text-decoration: none !important;

    color: #334155;

    transition:
        background .15s ease,
        border-color .15s ease;
}

a.ias-top-entry:hover {
    background: #f2f8f7;
    border-color: #d9ebe7;
}

a.ias-top-entry:focus-visible {
    outline: 2px solid #0d9488;
    outline-offset: 2px;
}

.ias-top-entry-head {
    display: flex;
    align-items: center;
    gap: 8px;

    margin-bottom: 8px;

    font-size: 12px;
    line-height: 1.6;
}

.ias-top-name {
    flex: 1;
    min-width: 0;

    font-weight: 600;
    color: #334155;

    overflow-wrap: break-word;
}

.ias-top-rank {
    color: #64748b;
    font-weight: 500;
    margin-right: 3px;
}

.ias-top-entry-head > strong {
    color: #18324f;

    font-weight: 700;
    font-variant-numeric: tabular-nums;

    flex-shrink: 0;
}

.ias-top-entry-head > svg {
    flex-shrink: 0;
    color: #94a3b8;
}

/* Grafik batang */

.ias-top-track {
    width: 100%;
    height: 10px;

    background: #e9eef3;
    border-radius: 6px;

    overflow: hidden;
}

.ias-top-fill {
    height: 100%;

    background: #087f83;
    border-radius: 6px;
}

.ias-top-fill.is-sector {
    background: #4279b7;
}

/* Informasi pendukung tiap batang */

.ias-top-meta {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;

    gap: 10px;
    margin-top: 6px;

    color: #64748b;

    font-size: 11px;
    line-height: 1.5;
}

.ias-top-meta > span:last-child {
    flex-shrink: 0;
}

.ias-top-card-footer {
    display: flex;
    align-items: flex-start;
    gap: 7px;

    padding-top: 13px;
    margin-top: 13px;

    border-top: 1px solid #e8edf3;

    font-size: 11.5px;
    line-height: 1.6;

    color: #64748b;
}

.ias-top-card-footer > svg {
    flex-shrink: 0;
    margin-top: 2px;
    color: #087f83;
}

.ias-top-empty {
    display: flex;
    align-items: center;
    justify-content: center;

    min-height: 170px;
    padding: 20px;

    text-align: center;
    font-size: 12px;
    line-height: 1.7;

    color: #64748b;
}

/* Catatan pengolahan */

.ias-top-footnote {
    padding: 15px 17px;
    margin-top: 15px;

    background: #fff;
    border: 1px solid #dce5ee;
    border-radius: 9px;

    color: #64748b;

    font-size: 11.5px;
    line-height: 1.8;
}

.ias-top-footnote > strong {
    display: block;
    margin-bottom: 5px;
    color: #475569;
}

.ias-top-footnote p {
    margin: 0;
}

.ias-top-footnote .ias-top-unmapped {
    padding-top: 9px;
    margin-top: 9px;

    border-top: 1px solid #e8edf3;
}

/* Responsive */

@media (max-width: 1100px) {

    .ias-top-stats {
        grid-template-columns:
            repeat(2, minmax(0, 1fr));
    }

}

@media (max-width: 850px) {

    .ias-top-grid {
        grid-template-columns: minmax(0, 1fr);
    }

}

@media (max-width: 600px) {

    .ias-top-heading {
        align-items: flex-start;
        flex-direction: column;
    }

    .ias-top-stats {
        gap: 9px;
    }

    .ias-top-stat {
        padding: 12px;
    }

    .ias-top-stat > strong {
        font-size: 24px;
    }

    .ias-top-stat-icon {
        width: 27px;
        height: 27px;
        flex-basis: 27px;
    }

    .ias-top-card {
        padding: 14px;
    }

    .ias-top-meta {
        flex-wrap: wrap;
        gap: 4px;
    }

}

@media (prefers-reduced-motion: reduce) {

    .ias-top-entry {
        transition: none;
    }

}


/* IAS SECTOR COMPOSITION CHART */

.ias-sector-composition {
    min-width: 0;
    margin-top: 16px;
    padding: 22px;

    background: #fff;
    border: 1px solid #dce5ee;
    border-radius: 11px;
    box-sizing: border-box;

    scroll-margin-top: 90px;
}

.ias-sector-composition[hidden] {
    display: none !important;
}

/* Header */

.ias-sector-chart-header {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 15px;

    padding-bottom: 16px;
    margin-bottom: 17px;

    border-bottom: 1px solid #e8edf3;
}

.ias-sector-chart-kicker {
    display: block;
    margin-bottom: 8px;

    color: #087f83;
    font-size: 10px;
    font-weight: 700;
    letter-spacing: .7px;
}

.ias-sector-chart-header h3 {
    margin: 0 0 6px;
    font-size: 17px;
    line-height: 1.4;
    font-weight: 700;
    color: #18324f;
}

.ias-sector-chart-header p {
    margin: 0;
    font-size: 12px;
    line-height: 1.6;
    color: #64748b;
}

.ias-sector-chart-close {
    display: flex;
    align-items: center;
    justify-content: center;

    width: 32px;
    height: 32px;
    flex: 0 0 32px;

    border: 1px solid #dce5ee;
    border-radius: 7px;
    background: #fff;

    color: #64748b;
    cursor: pointer;
}

.ias-sector-chart-close:hover {
    background: #f1f5f9;
}

/* Ringkasan sektor */

.ias-sector-chart-stats {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));

    gap: 12px;
    margin-bottom: 24px;
}

.ias-sector-chart-stats > div {
    padding: 13px 16px;

    background: #f6f8fa;
    border: 1px solid #e1e8ef;
    border-radius: 8px;
}

.ias-sector-chart-stats span {
    display: block;
    margin-bottom: 7px;
    color: #64748b;
    font-size: 11px;
}

.ias-sector-chart-stats strong {
    display: block;

    font-size: 25px;
    font-weight: 700;
    color: #18324f;
}

/* Layout diagram */

.ias-sector-chart-layout {
    display: grid;
    grid-template-columns:
        minmax(210px, .85fr)
        minmax(0, 1.3fr);

    align-items: center;
    gap: 28px;
}

.ias-sector-donut-area {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;

    padding: 12px;
    gap: 14px;
}

.ias-sector-donut {
    position: relative;

    width: 215px;
    height: 215px;
    max-width: 100%;

    border-radius: 50%;
}

.ias-sector-donut-center {
    position: absolute;
    inset: 31px;

    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;

    background: #fff;
    border-radius: 50%;

    text-align: center;
}

.ias-sector-donut-center strong {
    font-size: 33px;
    line-height: 1.3;
    font-weight: 700;
    color: #18324f;
    font-variant-numeric: tabular-nums;
}

.ias-sector-donut-center span {
    font-size: 11px;
    color: #64748b;
}

.ias-sector-donut-area > small {
    font-size: 12px;
    color: #52677c;
    font-weight: 600;
}

/* Legenda */

.ias-sector-legend {
    min-width: 0;
}

.ias-sector-legend-head {
    display: grid;

    grid-template-columns:
        minmax(0, 1fr) 60px 70px 14px;

    align-items: center;
    gap: 10px;

    padding: 10px 12px;

    background: #f0f4f8;
    border-radius: 6px;

    color: #64748b;
    font-size: 11px;
    font-weight: 600;
}

.ias-sector-legend-head > span:not(:first-child) {
    text-align: right;
}

.ias-sector-legend-list {
    max-height: 310px;
    overflow-y: auto;
    scrollbar-width: thin;
}

.ias-sector-legend-row {
    display: grid;

    grid-template-columns:
        minmax(0, 1fr) 60px 70px 14px;

    align-items: center;
    gap: 10px;

    padding: 13px 12px;

    border-bottom: 1px solid #edf1f5;

    color: #334155;
    text-decoration: none !important;

    font-size: 12px;
}

.ias-sector-legend-row:hover {
    background: #f0f8f7;
}

.ias-sector-legend-name {
    display: flex;
    align-items: flex-start;
    gap: 9px;

    min-width: 0;
}

.ias-sector-legend-name i {
    width: 10px;
    height: 10px;
    flex: 0 0 10px;

    margin-top: 4px;
    border-radius: 3px;
}

.ias-sector-legend-name strong {
    display: block;
    font-size: 12px;
    line-height: 1.5;
    font-weight: 600;
    overflow-wrap: anywhere;
}

.ias-sector-legend-name small {
    display: block;
    margin-top: 3px;
    color: #64748b;
    font-size: 11px;
}

.ias-sector-legend-count,
.ias-sector-legend-percent {
    text-align: right;
    font-variant-numeric: tabular-nums;
    white-space: nowrap;
}

.ias-sector-legend-percent {
    color: #18324f;
}

.ias-sector-legend-row > svg {
    color: #94a3b8;
}

/* Catatan */

.ias-sector-chart-note {
    display: flex;
    align-items: flex-start;
    gap: 8px;

    padding-top: 15px;
    margin-top: 20px;

    border-top: 1px solid #e8edf3;

    font-size: 11.5px;
    line-height: 1.7;
    color: #64748b;
}

.ias-sector-chart-note svg {
    flex-shrink: 0;
    color: #087f83;
    margin-top: 2px;
}

/* Sektor aktif pada grafik Top 5 */

a.ias-top-entry.is-sector-selected {
    background: #eff8f7;
    border-color: #c5e5df;
}

a.ias-top-entry.is-sector-selected .ias-top-name {
    color: #087f83;
}

a.ias-top-entry.is-sector-selected .ias-top-fill {
    background: #087f83;
}

a.ias-top-entry.is-sector-selected .ias-top-entry-head > svg {
    transform: rotate(90deg);
    color: #087f83;
}

/* Responsive */

@media (max-width: 850px) {

    .ias-sector-chart-layout {
        grid-template-columns: minmax(0, 1fr);
        gap: 18px;
    }

}

@media (max-width: 600px) {

    .ias-sector-composition {
        padding: 15px;
    }

    .ias-sector-chart-stats {
        gap: 7px;
    }

    .ias-sector-chart-stats > div {
        padding: 10px;
    }

    .ias-sector-chart-stats strong {
        font-size: 21px;
    }

    .ias-sector-donut {
        width: 180px;
        height: 180px;
    }

    .ias-sector-donut-center {
        inset: 26px;
    }

    .ias-sector-legend-head,
    .ias-sector-legend-row {
        grid-template-columns:
            minmax(0, 1fr) 45px 55px 12px;

        padding-left: 7px;
        padding-right: 7px;
        gap: 6px;
    }

}


/* ==========================================
   IAS ALL SECTOR EXPLORER
   ========================================== */

.ias-top-grid.is-sector-explorer {
    display: grid;

    grid-template-columns:
        minmax(0, 1fr)
        minmax(0, 1fr);

    align-items: stretch;
    gap: 15px;
}

/* Top 5 Komoditas menggunakan lebar penuh */

.ias-top-grid.is-sector-explorer > .ias-top-card:first-child {
    grid-column: 1 / -1;
}

/* Top 5 Sektor di sebelah kiri */

.ias-top-grid.is-sector-explorer > .ias-top-card:nth-child(2) {
    grid-column: 1;
    min-width: 0;
}

/* Panel diagram di sebelah kanan */

.ias-sector-workspace {
    display: flex;
    flex-direction: column;

    grid-column: 2;
    min-width: 0;
    min-height: 0;
}

/* Diagram mengikuti tinggi panel Top 5 */

.ias-sector-workspace > .ias-sector-composition {
    display: flex;
    flex-direction: column;

    flex: 1 1 auto;
    min-width: 0;

    width: 100%;
    margin: 0 !important;
    padding: 18px;
}

.ias-sector-workspace > [hidden] {
    display: none !important;
}

/* Header diagram */

.ias-sector-workspace .ias-sector-chart-header {
    padding-bottom: 12px;
    margin-bottom: 13px;
}

.ias-sector-workspace .ias-sector-chart-kicker {
    margin-bottom: 5px;
}

.ias-sector-workspace .ias-sector-chart-header h3 {
    font-size: 15px;
    line-height: 1.5;
}

.ias-sector-workspace .ias-sector-chart-header p {
    font-size: 11px;
}

/* Statistik ringkas */

.ias-sector-workspace .ias-sector-chart-stats {
    gap: 7px;
    margin-bottom: 13px;
}

.ias-sector-workspace .ias-sector-chart-stats > div {
    min-width: 0;
    padding: 10px;
}

.ias-sector-workspace .ias-sector-chart-stats span {
    font-size: 10px;
    line-height: 1.5;
}

.ias-sector-workspace .ias-sector-chart-stats strong {
    font-size: 23px;
}

/* Diagram donat */

.ias-sector-workspace .ias-sector-chart-layout {
    display: flex;
    flex-direction: column;
    align-items: stretch;
    gap: 15px;
}

.ias-sector-workspace .ias-sector-donut-area {
    padding: 4px;
    gap: 7px;
}

.ias-sector-workspace .ias-sector-donut {
    width: 155px;
    max-width: 100%;

    height: auto;
    aspect-ratio: 1 / 1;
}

.ias-sector-workspace .ias-sector-donut-center {
    inset: 14%;
}

.ias-sector-workspace .ias-sector-donut-center strong {
    font-size: 27px;
}

.ias-sector-workspace .ias-sector-donut-center span {
    font-size: 10px;
}

.ias-sector-workspace .ias-sector-donut-area > small {
    display: none;
}

/* Legenda diagram */

.ias-sector-workspace .ias-sector-legend-head,
.ias-sector-workspace .ias-sector-legend-row {
    grid-template-columns:
        minmax(0, 1fr)
        45px
        55px
        12px;

    gap: 7px;
    padding: 9px;
}

.ias-sector-workspace .ias-sector-legend-head {
    font-size: 10px;
}

.ias-sector-workspace .ias-sector-legend-list {
    max-height: 240px;
    overflow-y: auto;
    scrollbar-width: thin;
}

.ias-sector-workspace .ias-sector-legend-name strong {
    font-size: 11.5px;
}

.ias-sector-workspace .ias-sector-legend-name small {
    font-size: 10px;
}

.ias-sector-workspace .ias-sector-chart-note {
    margin-top: auto;
    padding-top: 13px;
    font-size: 10.5px;
}

/* Kondisi belum memilih sektor */

.ias-sector-placeholder {
    display: flex;
    flex-direction: column;

    flex: 1 1 auto;
    min-width: 0;

    padding: 19px;

    background: #fff;
    border: 1px solid #dce5ee;
    border-radius: 11px;

    box-sizing: border-box;
}

.ias-sector-placeholder-header {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 12px;

    padding-bottom: 14px;
    border-bottom: 1px solid #e8edf3;
}

.ias-sector-placeholder-header h3 {
    margin: 0 0 5px;
    color: #18324f;
    font-size: 15px;
    font-weight: 700;
    line-height: 1.5;
}

.ias-sector-placeholder-header p {
    margin: 0;
    color: #64748b;
    font-size: 11.5px;
    line-height: 1.6;
}

.ias-sector-placeholder-header > svg {
    flex-shrink: 0;
    color: #087f83;
}

.ias-sector-placeholder-body {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;

    flex: 1;
    min-height: 280px;

    padding: 25px 15px;

    text-align: center;
}

.ias-sector-placeholder-icon {
    display: flex;
    align-items: center;
    justify-content: center;

    width: 65px;
    height: 65px;

    margin-bottom: 17px;

    border-radius: 12px;
    background: #edf5f5;
    color: #087f83;
}

.ias-sector-placeholder-body h4 {
    margin: 0 0 9px;

    font-size: 14px;
    font-weight: 650;
    color: #18324f;
}

.ias-sector-placeholder-body p {
    max-width: 310px;

    margin: 0 0 10px;

    font-size: 12px;
    line-height: 1.75;
    color: #64748b;
}

.ias-sector-placeholder-body small {
    font-size: 11px;
    line-height: 1.6;
    color: #087f83;
}

/* Sektor tanpa data */

.ias-sector-workspace .ias-sector-chart-empty {
    display: flex;
    align-items: center;
    justify-content: center;

    flex: 1;
    min-height: 180px;

    padding: 20px;

    text-align: center;
    color: #64748b;

    font-size: 12px;
    line-height: 1.7;
}

/* RESPONSIVE */

@media (max-width: 900px) {

    .ias-top-grid.is-sector-explorer {
        grid-template-columns: minmax(0, 1fr);
    }

    .ias-top-grid.is-sector-explorer > .ias-top-card,
    .ias-sector-workspace {
        grid-column: 1 !important;
    }

    .ias-sector-placeholder-body {
        min-height: 200px;
    }

}

@media (max-width: 420px) {

    .ias-sector-workspace > .ias-sector-composition {
        padding: 13px;
    }

    .ias-sector-workspace .ias-sector-chart-stats {
        grid-template-columns: minmax(0, 1fr);
    }

}


/* ==========================================
   IAS FOCUSED ANALYSIS
   ========================================== */

.ias-top-overview[hidden],
.ias-focused-sector[hidden],
.ias-focused-sector > [hidden],
#ias-sector-placeholder[hidden] {
    display: none !important;
}

/* Ringkasan awal kembali menjadi dua kolom */

.ias-top-overview .ias-top-grid {
    grid-template-columns:
        repeat(2, minmax(0, 1fr));
}

/* Analisis sektor langsung setelah filter */

.ias-focused-sector {
    width: 100%;
    min-width: 0;

    margin: 16px 0 0;

    scroll-margin-top: 95px;
}

.ias-focused-sector > .ias-sector-composition {
    display: block;

    width: 100%;
    min-width: 0;

    margin: 0;
    padding: 22px;

    border: 1px solid #dce5ee;
    border-radius: 11px;

    background: #fff;
    box-sizing: border-box;
}

/* Header sektor */

.ias-focused-sector .ias-sector-chart-header {
    padding-bottom: 17px;
    margin-bottom: 18px;
}

.ias-focused-sector .ias-sector-chart-header h3 {
    margin: 7px 0;

    font-size: 22px;
    line-height: 1.4;
    font-weight: 700;

    color: #18324f;
}

.ias-focused-sector .ias-sector-chart-kicker {
    font-size: 10px;
    color: #087f83;
    letter-spacing: .7px;
}

.ias-focused-sector .ias-sector-chart-header p {
    font-size: 12px;
    line-height: 1.6;
    color: #64748b;
}

/* Kartu statistik */

.ias-focused-sector .ias-sector-chart-stats {
    grid-template-columns:
        repeat(3, minmax(0, 1fr));

    gap: 13px;
    margin-bottom: 18px;
}

.ias-focused-sector .ias-sector-chart-stats > div {
    min-width: 0;
    padding: 16px 18px;

    background: #f5f7fa;
    border: 1px solid #dfe7ef;
    border-radius: 8px;
}

.ias-focused-sector .ias-sector-chart-stats span {
    margin-bottom: 9px;
    font-size: 12px;
    color: #64748b;
}

.ias-focused-sector .ias-sector-chart-stats strong {
    font-size: 29px;
    color: #18324f;
}

/* Dua grafik analisis */

.ias-focused-sector .ias-sector-chart-layout {
    display: grid;

    grid-template-columns:
        repeat(2, minmax(0, 1fr));

    align-items: stretch;

    gap: 15px;
    margin-bottom: 18px;
}

.ias-focus-chart-card {
    display: flex;
    flex-direction: column;

    min-width: 0;
    padding: 18px;

    border: 1px solid #dce5ee;
    border-radius: 9px;

    background: #fff;
    box-sizing: border-box;
}

.ias-focus-chart-card h4,
.ias-focus-detail h4 {
    margin: 0 0 6px;

    font-size: 14px;
    line-height: 1.5;
    font-weight: 700;

    color: #18324f;
}

.ias-focus-card-desc {
    margin: 0 0 15px;

    font-size: 11.5px;
    line-height: 1.65;

    color: #64748b;
}

/* Diagram donat */

.ias-focused-sector .ias-sector-donut-area {
    padding: 7px;
    margin-bottom: 10px;

    gap: 8px;
}

.ias-focused-sector .ias-sector-donut {
    width: 180px;
    height: auto;
    max-width: 100%;

    aspect-ratio: 1 / 1;
}

.ias-focused-sector .ias-sector-donut-center {
    inset: 14%;
}

.ias-focused-sector .ias-sector-donut-center strong {
    font-size: 29px;
}

.ias-focused-sector .ias-sector-donut-center span {
    font-size: 10px;
}

.ias-focused-sector .ias-sector-donut-area > small {
    display: none;
}

/* Legenda diagram */

.ias-focus-mini-legend {
    max-height: 185px;
    overflow-y: auto;

    scrollbar-width: thin;
}

.ias-focus-mini-row {
    display: flex;
    align-items: center;

    gap: 8px;
    padding: 10px 7px;

    border-bottom: 1px solid #edf1f5;

    text-decoration: none !important;
    color: #475569;

    font-size: 12px;
}

.ias-focus-mini-row:last-child {
    border-bottom: 0;
}

.ias-focus-mini-row:hover {
    background: #eff8f7;
}

.ias-focus-color {
    width: 9px;
    height: 9px;
    flex: 0 0 9px;

    border-radius: 3px;
}

.ias-focus-mini-name {
    flex: 1;
    min-width: 0;

    overflow-wrap: anywhere;
}

.ias-focus-mini-row strong {
    color: #18324f;
    white-space: nowrap;
}

/* Grafik peringkat komoditas */

.ias-focus-ranking-list {
    flex: 1;

    display: flex;
    flex-direction: column;
    justify-content: flex-start;

    gap: 9px;
}

.ias-focus-ranking-row {
    display: block;

    padding: 12px 8px;

    border: 1px solid transparent;
    border-radius: 7px;

    text-decoration: none !important;
    color: #334155;
}

.ias-focus-ranking-row:hover {
    background: #eff8f7;
    border-color: #d2e9e3;
}

.ias-focus-ranking-head {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;

    gap: 10px;
    margin-bottom: 9px;

    font-size: 12px;
    line-height: 1.5;
    font-weight: 600;
}

.ias-focus-ranking-head strong {
    color: #18324f;
    white-space: nowrap;
}

.ias-focus-track {
    height: 10px;
    width: 100%;

    background: #e9eef3;

    border-radius: 5px;
    overflow: hidden;
}

.ias-focus-fill {
    height: 100%;
    background: #087f83;
    border-radius: 5px;
}

.ias-focus-card-footer {
    margin: 15px 0 0;
    padding-top: 12px;

    border-top: 1px solid #e8edf3;

    color: #64748b;
    font-size: 11px;
    line-height: 1.6;
}

/* Tabel rincian seluruh komoditas */

.ias-focus-detail {
    min-width: 0;

    padding: 18px;
    margin-top: 0;

    border: 1px solid #dce5ee;
    border-radius: 9px;
}

.ias-focus-detail .ias-sector-legend-head,
.ias-focus-detail .ias-sector-legend-row {
    grid-template-columns:
        minmax(0, 1fr)
        100px
        100px
        16px;

    gap: 14px;
    padding: 12px 14px;
}

.ias-focus-detail .ias-sector-legend-list {
    max-height: 350px;

    overflow-y: auto;
    scrollbar-width: thin;
}

.ias-focus-detail .ias-sector-legend-name strong {
    font-size: 12px;
}

.ias-focus-detail .ias-sector-legend-name small {
    font-size: 11px;
}

/* Catatan sumber data */

.ias-focused-sector .ias-sector-chart-note {
    margin-top: 17px;
    padding-top: 15px;

    font-size: 11px;
    line-height: 1.7;
}

/* Sektor tanpa data */

.ias-focused-sector .ias-sector-chart-empty,
.ias-focus-empty {
    padding: 35px 18px;

    text-align: center;
    color: #64748b;

    font-size: 12px;
    line-height: 1.7;
}

/* Navigasi kembali dari analisis komoditas */

.ias-focus-back-toolbar {
    display: flex;
    align-items: center;

    margin: 0 0 14px;
}

.ias-focus-back-link {
    display: inline-flex;
    align-items: center;
    gap: 7px;

    padding: 9px 12px;

    background: #fff;
    border: 1px solid #dce5ee;
    border-radius: 7px;

    color: #087f83;
    font-size: 12px;
    font-weight: 600;

    text-decoration: none !important;
}

.ias-focus-back-link:hover {
    background: #eff8f7;
    border-color: #bdddd7;
}

/* Aksesibilitas */

.ias-focus-back-link:focus-visible,
.ias-focus-mini-row:focus-visible,
.ias-focus-ranking-row:focus-visible {
    outline: 2px solid #087f83;
    outline-offset: 2px;
}

/* ==========================================
   RESPONSIVE
   ========================================== */

@media (max-width: 900px) {

    .ias-top-overview .ias-top-grid,
    .ias-focused-sector .ias-sector-chart-layout {
        grid-template-columns: minmax(0, 1fr);
    }

}

@media (max-width: 600px) {

    .ias-focused-sector > .ias-sector-composition {
        padding: 15px;
    }

    .ias-focused-sector .ias-sector-chart-header h3 {
        font-size: 19px;
    }

    .ias-focused-sector .ias-sector-chart-stats {
        gap: 7px;
    }

    .ias-focused-sector .ias-sector-chart-stats > div {
        padding: 11px;
    }

    .ias-focused-sector .ias-sector-chart-stats span {
        font-size: 10px;
    }

    .ias-focused-sector .ias-sector-chart-stats strong {
        font-size: 23px;
    }

    .ias-focus-chart-card,
    .ias-focus-detail {
        padding: 13px;
    }

    .ias-focus-detail .ias-sector-legend-head,
    .ias-focus-detail .ias-sector-legend-row {
        grid-template-columns:
            minmax(0, 1fr)
            45px
            55px
            12px;

        gap: 7px;
        padding: 10px 7px;
    }

}


/* IAS FEATURE ACTIVE ARROW */

.ias-feature-card .ias-feature-arrow {
    width: 18px;
    height: 18px;
    flex: 0 0 18px;

    color: #94a3b8;

    transform: rotate(0deg);
    transform-origin: center;

    transition:
        transform .2s ease,
        color .2s ease;
}

/* Fitur aktif: panah mengarah ke bawah */

.ias-feature-card.is-active .ias-feature-arrow {
    transform: rotate(90deg);
    color: #087f83;
}

/* Hover fitur tidak aktif */

.ias-feature-card:not(.is-active):hover .ias-feature-arrow {
    transform: translateX(2px);
    color: #087f83;
}

@media (prefers-reduced-motion: reduce) {
    .ias-feature-card .ias-feature-arrow {
        transition: none;
    }
}

</style>


{{-- =====================================================
     LAYOUT
===================================================== --}}


<div class="ms-tabs ias-feature-tabs"
     role="navigation"
     aria-label="Fitur sektor dan komoditas">

    @if (!$hanyaAnalisis)

    {{-- DATA REFERENSI --}}

    <a class="ias-feature-card {{ $tab === 'master' ? 'is-active' : '' }}"
       href="{{ route($routeSektor, ['sektor' => $idTerpilih]) }}"
       @if ($tab === 'master') aria-current="page" @endif>

        <span class="ias-feature-icon">

            <svg viewBox="0 0 24 24"
                 width="23"
                 height="23"
                 fill="none"
                 stroke="currentColor"
                 stroke-width="1.7"
                 stroke-linecap="round"
                 stroke-linejoin="round"
                 aria-hidden="true">

                <ellipse cx="12" cy="5" rx="8" ry="3"/>
                <path d="M4 5v14c0 1.7 3.6 3 8 3s8-1.3 8-3V5"/>
                <path d="M4 12c0 1.7 3.6 3 8 3s8-1.3 8-3"/>

            </svg>

        </span>

        <span class="ias-feature-copy">

            <strong>Data Referensi</strong>

            <small>
                Pengelolaan data sektor, komoditas, dan satuan data.
            </small>

        </span>

        <svg class="ias-feature-arrow"
             viewBox="0 0 24 24"
             width="17"
             height="17"
             fill="none"
             stroke="currentColor"
             stroke-width="1.8"
             stroke-linecap="round"
             stroke-linejoin="round"
             aria-hidden="true">

            <path d="m9 18 6-6-6-6"/>

        </svg>

    </a>


    @endif

    {{-- ANALISIS POTENSI --}}

    <a class="ias-feature-card {{ $tab === 'analisis' ? 'is-active' : '' }}"
       href="{{ route($routeSektor, ['tab' => 'analisis']) }}"
       @if ($tab === 'analisis') aria-current="page" @endif>

        <span class="ias-feature-icon">

            <svg viewBox="0 0 24 24"
                 width="23"
                 height="23"
                 fill="none"
                 stroke="currentColor"
                 stroke-width="1.7"
                 stroke-linecap="round"
                 stroke-linejoin="round"
                 aria-hidden="true">

                <path d="M3 3v18h18"/>
                <rect x="6" y="12" width="3" height="6" rx=".5"/>
                <rect x="11" y="8" width="3" height="10" rx=".5"/>
                <rect x="16" y="4" width="3" height="14" rx=".5"/>

            </svg>

        </span>

        <span class="ias-feature-copy">

            <strong>Analisis Potensi</strong>

            <small>
                Analisis jumlah komoditas dan perbandingan antar-Pemda.
            </small>

        </span>

        <svg class="ias-feature-arrow"
             viewBox="0 0 24 24"
             width="17"
             height="17"
             fill="none"
             stroke="currentColor"
             stroke-width="1.8"
             stroke-linecap="round"
             stroke-linejoin="round"
             aria-hidden="true">

            <path d="m9 18 6-6-6-6"/>

        </svg>

    </a>

</div>

@if ($tab === 'master')
<div class="ms-grid">

    {{-- =====================================================
         SIDEBAR SEKTOR
    ===================================================== --}}

    <aside class="box ms-side" aria-label="Daftar sektor">


<div class="ms-side-heading">

    <div class="ms-side-icon">

        <svg viewBox="0 0 24 24"
             width="19"
             height="19"
             fill="none"
             stroke="currentColor"
             stroke-width="1.7"
             stroke-linecap="round"
             stroke-linejoin="round"
             aria-hidden="true">

            <path d="m12 3 9 5-9 5-9-5 9-5z"/>
            <path d="m3 12 9 5 9-5"/>
            <path d="m3 16 9 5 9-5"/>

        </svg>

    </div>

    <div>
        <h2>Daftar Sektor</h2>

        <p>
            {{ count($semuaSektor) }} sektor terdaftar
        </p>
    </div>

</div>


        <ul class="ms-list">

            {{-- SEMUA SEKTOR --}}

            <li>
                <a
                    href="{{ $tautan() }}"
                    @class(['aktif' => ! $terpilih])
                    @if (! $terpilih)
                        aria-current="page"
                    @endif
                >
                    <span>Semua Sektor</span>

                    <b>{{ $totalKomoditas }}</b>
                </a>
            </li>

            {{-- DAFTAR SEKTOR --}}

            @foreach ($semuaSektor as $s)

                <li>
                    <a
                        href="{{ $tautan($s->id_sektor) }}"
                        @class(['aktif' => $idTerpilih == $s->id_sektor])
                        @if ($idTerpilih == $s->id_sektor)
                            aria-current="page"
                        @endif
                    >
                        <span>
                            {{ $s->nama_sektor }}
                        </span>

                        <b>{{ $s->komoditas_count }}</b>
                    </a>
                </li>

            @endforeach

        </ul>

        {{-- TAMBAH SEKTOR --}}

        <details
            class="ms-tambah"
            @if (old('nama_sektor')) open @endif
        >

            <summary>Tambah Sektor</summary>

            <form
                method="POST"
                action="{{ route('admin.sektor.store') }}"
            >
                @csrf

                <div class="field">

                    <label for="nama_sektor_baru">
                        Nama Sektor
                    </label>

                    <input
                        type="text"
                        id="nama_sektor_baru"
                        name="nama_sektor"
                        maxlength="100"
                        required
                        value="{{ old('nama_sektor') }}"
                        placeholder="Contoh: Perikanan &amp; Kelautan"
                    >

                </div>

                <div class="field">

                    <label for="urutan_baru">
                        Urutan
                    </label>

                    <input
                        type="number"
                        id="urutan_baru"
                        name="urutan"
                        min="0"
                        max="65535"
                        value="{{ old('urutan', $urutanBerikut) }}"
                    >

                </div>

                <button type="submit" class="btn btn-new">
                    Tambah Sektor
                </button>

            </form>

        </details>

    </aside>


    {{-- =====================================================
         KONTEN KOMODITAS
    ===================================================== --}}

    <section class="box ms-main">

        {{-- HEADER --}}

        <div class="ms-head">

            <div>

                <h2>
                    {{ $terpilih?->nama_sektor ?? 'Semua Sektor' }}
                </h2>

                <p class="muted">

                    {{ number_format($komoditas->total(), 0, ',', '.') }}
                    komoditas

                    @if ($q !== '')
                        cocok dengan "{{ $q }}"
                    @endif

                    @if (
                        $terpilih &&
                        (int) ($pakaiSektor[$terpilih->id_sektor] ?? 0) > 0
                    )
                        &middot;
                        sektor dipakai
                        {{ (int) $pakaiSektor[$terpilih->id_sektor] }}
                        pengajuan
                    @endif

                </p>

            </div>

            {{-- PENCARIAN --}}

            <form
                class="ms-cari"
                method="GET"
                action="{{ route($routeSektor) }}"
                role="search"
            >

                @if ($terpilih)
                    <input
                        type="hidden"
                        name="sektor"
                        value="{{ $terpilih->id_sektor }}"
                    >
                @endif

                <input
                    type="search"
                    name="q"
                    value="{{ $q }}"
                    placeholder="Cari komoditas..."
                    aria-label="Cari komoditas"
                >

                <button type="submit" class="btn btn-soft">
                    Cari
                </button>

                @if ($q !== '')
                    <a
                        class="reset"
                        href="{{ $tautan($idTerpilih) }}"
                    >
                        Reset
                    </a>
                @endif

            </form>

        </div>


        {{-- =====================================================
             TOOLS SEKTOR TERPILIH
        ===================================================== --}}

        @if ($terpilih)

            <div class="ms-tools">

                {{-- TAMBAH KOMODITAS --}}

                <form
                    class="ms-tambah-k"
                    method="POST"
                    action="{{ route('admin.sektor.komoditas.store', $terpilih->id_sektor) }}"
                >
                    @csrf

                    <input
                        type="text"
                        name="nama_komoditas"
                        maxlength="100"
                        required
                        value="{{ old('nama_komoditas') }}"
                        placeholder="Komoditas baru untuk {{ $terpilih->nama_sektor }}"
                        aria-label="Komoditas baru"
                    >

                    <select name="satuan_default" aria-label="Satuan default komoditas baru" class="ms-select-satuan">
                        <option value="">Satuan default (opsional)</option>
                        @foreach ($pilihanSatuanDefault as $unit)
                            <option value="{{ $unit }}" @selected(old('satuan_default') === $unit)>{{ $unit }}</option>
                        @endforeach
                    </select>

                    <button type="submit" class="btn btn-new">
                        <svg
                            viewBox="0 0 24 24"
                            width="17"
                            height="17"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.8"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            aria-hidden="true"
                        >
                            <circle cx="12" cy="12" r="9"/>
                            <path d="M12 8v8M8 12h8"/>
                        </svg>

                        Tambah
                    </button>

                </form>


                {{-- UBAH / HAPUS SEKTOR --}}

                <details class="ms-ubah">

                    <summary>
                        Ubah / Hapus Sektor
                    </summary>

                    <div class="ms-ubah-isi">

                        {{-- EDIT SEKTOR --}}

                        <form
                            method="POST"
                            action="{{ route('admin.sektor.update', $terpilih->id_sektor) }}"
                        >
                            @csrf
                            @method('PUT')

                            <input
                                type="text"
                                name="nama_sektor"
                                maxlength="100"
                                required
                                value="{{ $terpilih->nama_sektor }}"
                                aria-label="Nama sektor"
                            >

                            <input
                                type="number"
                                name="urutan"
                                min="0"
                                max="65535"
                                value="{{ $terpilih->urutan }}"
                                aria-label="Urutan"
                                class="kecil"
                            >

                            <button
                                type="submit"
                                class="btn btn-soft"
                            >
                                Simpan
                            </button>

                        </form>

                        {{-- HAPUS SEKTOR --}}

                        <form
                            method="POST"
                            action="{{ route('admin.sektor.destroy', $terpilih->id_sektor) }}"
                            data-confirm="Hapus sektor {{ $terpilih->nama_sektor }} beserta {{ $terpilih->komoditas_count }} komoditasnya?"
                            onsubmit="return confirm('Yakin ingin menghapus sektor beserta komoditasnya?')"
                        >
                            @csrf
                            @method('DELETE')

                            <button
                                type="submit"
                                class="btn btn-outline btn-hapus"
                            >
                                Hapus Sektor
                            </button>

                        </form>

                    </div>

                </details>

            </div>

        @else

            <p class="ms-hint">
                Pilih sektor di sebelah kiri untuk menambah
                komoditas atau mengubah data sektor.
            </p>

        @endif


        {{-- =====================================================
             TABEL KOMODITAS
        ===================================================== --}}

        <div class="table-box">

            <table class="table table-data ms-table">

                <thead>
                    <tr>
                        <th>Komoditas dan Satuan Baku</th>

                        @unless ($terpilih)
                            <th>Sektor</th>
                        @endunless

                        <th class="num">Digunakan</th>

                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($komoditas as $k)

                        <tr>

                            {{-- EDIT NAMA KOMODITAS --}}

                            <td data-label="Komoditas">

                                <form
                                    class="baris-form"
                                    method="POST"
                                    action="{{ route('admin.komoditas.update', $k->id_komoditas) }}"
                                >
                                    @csrf
                                    @method('PUT')

                                    <input
                                        type="text"
                                        name="nama_komoditas"
                                        maxlength="100"
                                        required
                                        value="{{ $k->nama_komoditas }}"
                                        aria-label="Nama komoditas"
                                    >

                                    <select name="satuan_default" class="ms-select-satuan" aria-label="Satuan default {{ $k->nama_komoditas }}">
                                        <option value="">Belum ditetapkan</option>
                                        @foreach ($pilihanSatuanDefault as $unit)
                                            <option value="{{ $unit }}" @selected($k->satuan_default === $unit)>{{ $unit }}</option>
                                        @endforeach
                                        @if ($k->satuan_default && ! $pilihanSatuanDefault->contains($k->satuan_default))
                                            <option value="{{ $k->satuan_default }}" selected disabled>{{ $k->satuan_default }} (nonaktif)</option>
                                        @endif
                                    </select>

                                    <button
                                        type="submit"
                                        class="btn btn-soft"
                                    >
                                        Simpan
                                    </button>

                                </form>

                            </td>

                            {{-- SEKTOR --}}

                            @unless ($terpilih)

                                <td data-label="Sektor" class="soft">

                                    <a
                                        class="link-teal"
                                        href="{{ $tautan($k->id_sektor) }}"
                                    >
                                        {{ $k->sektor->nama_sektor }}
                                    </a>

                                </td>

                            @endunless

                            {{-- JUMLAH PENGGUNAAN --}}

                            <td data-label="Dipakai" class="num">
                                {{ (int) ($pakaiKomoditas[$k->id_komoditas] ?? 0) }}
                            </td>

                            {{-- AKSI HAPUS --}}

                            <td class="td-aksi" data-label="Aksi">

                                <div class="acts">

                                    <form
                                        method="POST"
                                        action="{{ route('admin.komoditas.destroy', $k->id_komoditas) }}"
                                        data-confirm="Hapus komoditas {{ $k->nama_komoditas }}?"
                                        onsubmit="return confirm('Yakin ingin menghapus komoditas ini?')"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="act act-del"
                                            title="Hapus komoditas"
                                            aria-label="Hapus {{ $k->nama_komoditas }}"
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

                                    </form>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td
                                colspan="{{ $terpilih ? 3 : 4 }}"
                                class="empty"
                            >

                                {{ $q !== ''
                                    ? 'Tidak ada komoditas yang cocok.'
                                    : 'Belum ada komoditas.'
                                }}

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>


        {{-- =====================================================
             PAGINATION
        ===================================================== --}}

        @if ($komoditas->lastPage() > 1)

            <nav
                class="pager-num ms-pager"
                aria-label="Halaman komoditas"
            >

                {{-- PREVIOUS --}}

                @if ($komoditas->onFirstPage())

                    <span
                        class="pg pg-nav is-disabled"
                        aria-hidden="true"
                    >
                        &lsaquo;
                    </span>

                @else

                    <a
                        class="pg pg-nav"
                        href="{{ $komoditas->previousPageUrl() }}"
                        aria-label="Halaman sebelumnya"
                    >
                        &lsaquo;
                    </a>

                @endif


                {{-- NOMOR HALAMAN --}}

                @for (
                    $h = max(1, $komoditas->currentPage() - 2);
                    $h <= min(
                        $komoditas->lastPage(),
                        $komoditas->currentPage() + 2
                    );
                    $h++
                )

                    @if ($h === $komoditas->currentPage())

                        <span
                            class="pg active"
                            aria-current="page"
                        >
                            {{ $h }}
                        </span>

                    @else

                        <a
                            class="pg"
                            href="{{ $komoditas->url($h) }}"
                            aria-label="Halaman {{ $h }}"
                        >
                            {{ $h }}
                        </a>

                    @endif

                @endfor


                {{-- NEXT --}}

                @if ($komoditas->hasMorePages())

                    <a
                        class="pg pg-nav"
                        href="{{ $komoditas->nextPageUrl() }}"
                        aria-label="Halaman berikutnya"
                    >
                        &rsaquo;
                    </a>

                @else

                    <span
                        class="pg pg-nav is-disabled"
                        aria-hidden="true"
                    >
                        &rsaquo;
                    </span>

                @endif

            </nav>

        @endif

    </section>

</div>
@else

@php
    // IAS EMPTY ANALYSIS STATE

    $iasHasilPencarian = request()->filled('cari_komoditas')
        && !empty($hasilCariKomoditas)
        && !empty($analisis['komoditas']);

    $iasSektorDipilih = !empty($analisis['sektor'])
        && (
            $iasHasilPencarian
            || (
                request()->filled('analisis_sektor')
                && (string) request('analisis_sektor')
                    === (string) $analisis['sektor']->id_sektor
            )
        );

    $iasKomoditasDipilih = $iasSektorDipilih
        && !empty($analisis['komoditas'])
        && (
            $iasHasilPencarian
            || (
                request()->filled('analisis_komoditas')
                && (string) request('analisis_komoditas')
                    === (string) $analisis['komoditas']->id_komoditas
            )
        );
@endphp

<section class="box ms-analytics">


{{-- IAS UNIFIED COMMODITY FILTER --}}

<link rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/tom-select@2.7.0/dist/css/tom-select.css">

<div class="ias-unified-filter">

    <div class="ias-unified-header">

        <span class="ms-analytics-kicker">
            Ringkasan data terverifikasi
        </span>

        <h2>
            Analisis Potensi Komoditas per Pemda
        </h2>

        <p>
            Bandingkan jumlah komoditas yang tercatat
            pada tujuan pengajuan berstatus Verifikasi Final.
        </p>

    </div>

    <form method="GET"
          action="{{ route($routeSektor) }}"
          id="ias-unified-form"
          class="ias-unified-form">

        <input type="hidden"
               name="tab"
               value="analisis">

        {{-- SEKTOR --}}

        <div class="ias-unified-field">

            <label for="ms-analisis-sektor">
                Sektor
            </label>

            <select id="ms-analisis-sektor"
                    name="analisis_sektor">

                <option value=""
                        @selected(!$iasSektorDipilih)>
                    Semua Sektor
                </option>

                @foreach ($semuaSektor as $s)

                    <option
                        value="{{ $s->id_sektor }}"
                        @selected(
                            $iasSektorDipilih
                            && $analisis['sektor']?->id_sektor
                                == $s->id_sektor
                        )
                    >
                        {{ $s->nama_sektor }}
                    </option>

                @endforeach

            </select>

        </div>


        {{-- KOMODITAS - PENCARIAN LINTAS SEKTOR --}}

        <div class="ias-unified-field">

            <label for="ms-analisis-komoditas">
                Komoditas
            </label>

            <select id="ms-analisis-komoditas"
                    name="analisis_komoditas"
                    required>

                <option value="">
                    Cari atau pilih komoditas...
                </option>

                @foreach ($semuaKomoditasCari as $item)

                    <option
                        value="{{ $item->id_komoditas }}"
                        data-sektor="{{ $item->id_sektor }}"
                        data-nama="{{ $item->nama_komoditas }}"
                        data-nama-sektor="{{ $item->sektor?->nama_sektor ?? '' }}"
                        @selected(
                            $iasKomoditasDipilih
                            && $analisis['komoditas']?->id_komoditas
                                == $item->id_komoditas
                        )
                    >
                        {{ $item->nama_komoditas }}
                        — {{ $item->sektor?->nama_sektor }}
                    </option>

                @endforeach

            </select>

        </div>


        {{-- TOMBOL AKSI --}}

        <div class="ias-unified-actions">

            <button type="submit"
                    class="btn ias-unified-submit"
                    id="ias-unified-submit"
                    @disabled(!$iasKomoditasDipilih)>

                <svg viewBox="0 0 24 24"
                     width="16"
                     height="16"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="1.8"
                     stroke-linecap="round"
                     stroke-linejoin="round"
                     aria-hidden="true">

                    <circle cx="10.5" cy="10.5" r="6.5"/>
                    <path d="m15.5 15.5 5 5"/>

                </svg>

                Terapkan

            </button>


            <a href="{{ route($routeSektor, ['tab' => 'analisis']) }}"
               class="ias-potensi-reset">

                <svg viewBox="0 0 24 24"
                     width="15"
                     height="15"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="1.8"
                     stroke-linecap="round"
                     stroke-linejoin="round"
                     aria-hidden="true">

                    <path d="M3 12a9 9 0 1 1 3 6.7"/>
                    <path d="M3 4v8h8"/>

                </svg>

                Atur Ulang

            </a>

        </div>

    </form>

    <div class="ias-unified-help">

        <svg viewBox="0 0 24 24"
             width="15"
             height="15"
             fill="none"
             stroke="currentColor"
             stroke-width="1.8"
             stroke-linecap="round"
             aria-hidden="true">

            <circle cx="12" cy="12" r="9"/>
            <path d="M12 11v5M12 8h.01"/>

        </svg>

        <span>
            Pilih sektor untuk melihat ringkasan sektor, atau pilih komoditas untuk analisis terperinci per Pemda.
        </span>

    </div>

    @if (session('cari_komoditas_info'))

        <p class="ms-hint" style="margin:12px 0 0">
            {{ session('cari_komoditas_info') }}
        </p>

    @endif

    @if (request()->filled('cari_komoditas') && !$hasilCariKomoditas)

        <p class="ms-hint" style="margin:12px 0 0">
            Komoditas "{{ request('cari_komoditas') }}"
            tidak ditemukan di data referensi.
        </p>

    @endif

</div>

@if (!$iasKomoditasDipilih)


{{-- IAS TOP5 POTENSI OVERVIEW --}}

@php

    $topKomoditasIAS = collect(
        $ringkasanTop['top_komoditas'] ?? []
    );

    $topSektorIAS = collect(
        $ringkasanTop['top_sektor'] ?? []
    );

    $maksKomoditasIAS = max(
        1,
        (int) $topKomoditasIAS->max('entri')
    );

    $maksSektorIAS = max(
        1,
        (int) $topSektorIAS->max('entri')
    );

    $statistikTopIAS = [
        [
            'label' => 'Komoditas Tercatat',
            'nilai' => $ringkasanTop['jumlah_komoditas'] ?? 0,
            'desc' => 'Jenis komoditas',
            'icon' => 'komoditas',
        ],
        [
            'label' => 'Sektor Terpetakan',
            'nilai' => $ringkasanTop['jumlah_sektor'] ?? 0,
            'desc' => 'Sektor dengan rincian',
            'icon' => 'sektor',
        ],
        [
            'label' => 'Daerah Asal',
            'nilai' => $ringkasanTop['jumlah_pemda'] ?? 0,
            'desc' => 'Kabupaten/kota asal',
            'icon' => 'wilayah',
        ],
        [
            'label' => 'Rincian Komoditas',
            'nilai' => $ringkasanTop['jumlah_entri'] ?? 0,
            'desc' => 'Potensi aktif per daerah',
            'icon' => 'rincian',
        ],
    ];

@endphp

<div class="ias-top-overview">

    <div class="ias-top-heading">

        <div>

            <h2>Ringkasan Potensi Komoditas</h2>

            <p>
                Gambaran komoditas yang tercatat
                pada pengajuan terverifikasi.
            </p>

        </div>

        <span class="ias-top-final">

            <svg viewBox="0 0 24 24"
                 width="14"
                 height="14"
                 fill="none"
                 stroke="currentColor"
                 stroke-width="1.8"
                 stroke-linecap="round"
                 stroke-linejoin="round"
                 aria-hidden="true">
                <path d="M12 3l8 4v6c0 5-3 8-8 9-5-1-8-4-8-9V7z"/>
                <path d="m8 12 3 3 5-6"/>
            </svg>

            Verifikasi Final

        </span>

    </div>


    {{-- INDIKATOR RINGKASAN --}}

    <div class="ias-top-stats">

        @foreach ($statistikTopIAS as $stat)

            <article class="ias-top-stat">

                <div class="ias-top-stat-head">

                    <span>{{ $stat['label'] }}</span>

                    <div class="ias-top-stat-icon">

                        <svg viewBox="0 0 24 24"
                             width="19"
                             height="19"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="1.7"
                             stroke-linecap="round"
                             stroke-linejoin="round"
                             aria-hidden="true">

                            @switch($stat['icon'])

                                @case('komoditas')
                                    <path d="m12 3 9 5-9 5-9-5z"/>
                                    <path d="M3 8v9l9 5 9-5V8M12 13v9"/>
                                    @break

                                @case('sektor')
                                    <path d="m12 3 9 5-9 5-9-5z"/>
                                    <path d="m3 12 9 5 9-5"/>
                                    <path d="m3 16 9 5 9-5"/>
                                    @break

                                @case('wilayah')
                                    <path d="M20 10c0 6-8 12-8 12S4 16 4 10a8 8 0 1116 0z"/>
                                    <circle cx="12" cy="10" r="2.5"/>
                                    @break

                                @default
                                    <rect x="5" y="4" width="14" height="17" rx="2"/>
                                    <path d="M9 8h6M9 12h6M9 16h4"/>

                            @endswitch

                        </svg>

                    </div>

                </div>

                <strong>
                    {{ number_format($stat['nilai'], 0, ',', '.') }}
                </strong>

                <small>{{ $stat['desc'] }}</small>

            </article>

        @endforeach

    </div>


    {{-- DUA GRAFIK UTAMA --}}

    <div class="ias-top-grid">

        {{-- TOP 5 KOMODITAS --}}

        <section class="ias-top-card">

            <div class="ias-top-card-header">

                <div>

                    <h3>Top 5 Komoditas</h3>

                    <p>
                        Berdasarkan total potensi daerah asal per satuan.
                    </p>

                </div>

                <svg viewBox="0 0 24 24"
                     width="21"
                     height="21"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="1.7"
                     stroke-linecap="round"
                     stroke-linejoin="round"
                     aria-hidden="true">

                    <path d="M3 3v18h18M7 16h12M7 11h9M7 6h5"/>

                </svg>

            </div>


            <div class="ias-top-list">

                @forelse ($topKomoditasIAS as $satuanIAS => $itemsIAS)

    <h4 style="margin:14px 0 10px">
        Satuan: {{ $satuanIAS }}
    </h4>

    @php
        $maksKomoditasIAS = max(0.01, (float) $itemsIAS->max('total'));
    @endphp

    @foreach ($itemsIAS as $item)

                    @php

                        $bisaAnalisisIAS =
                            !empty($item['id_sektor'])
                            && !empty($item['id_komoditas']);

                        $urlAnalisisIAS = $bisaAnalisisIAS
                            ? route($routeSektor, [
                                'tab' => 'analisis',
                                'analisis_sektor' => $item['id_sektor'],
                                'analisis_komoditas' => $item['id_komoditas'],
                            ])
                            : null;

                    @endphp

                    <div class="ias-top-row">

                        @if ($bisaAnalisisIAS)

                            <a href="{{ $urlAnalisisIAS }}"
                               class="ias-top-entry"
                               title="Lihat analisis {{ $item['nama'] }}">

                        @else

                            <div class="ias-top-entry is-static">

                        @endif

                            <div class="ias-top-entry-head">

                                <span class="ias-top-name">

                                    <span class="ias-top-rank">
                                        {{ $loop->iteration }}.
                                    </span>

                                    {{ ucfirst($item['nama']) }}

                                </span>

                                <strong>

                                    {{ number_format($item['total'], 2, ',', '.') }} {{ $item['satuan'] }}

                                </strong>

                                @if ($bisaAnalisisIAS)

                                    <svg viewBox="0 0 24 24"
                                         width="14"
                                         height="14"
                                         fill="none"
                                         stroke="currentColor"
                                         stroke-width="1.8"
                                         stroke-linecap="round"
                                         stroke-linejoin="round"
                                         aria-hidden="true">
                                        <path d="m9 18 6-6-6-6"/>
                                    </svg>

                                @endif

                            </div>

                            <div class="ias-top-track">

                                <div class="ias-top-fill"
                                     style="width:{{ $item['total'] / $maksKomoditasIAS * 100 }}%">
                                </div>

                            </div>

                            <div class="ias-top-meta">

                                <span>{{ $item['sektor'] }}</span>

                                <span>
                                    {{ $item['jumlah_pemda'] }} Pemda
                                </span>

                            </div>

                        @if ($bisaAnalisisIAS)
                            </a>
                        @else
                            </div>
                        @endif

                    </div>

                @endforeach

                @empty

                    <div class="ias-top-empty">
                        Belum terdapat rincian komoditas
                        pada pengajuan Verifikasi Final.
                    </div>

                @endforelse

            </div>


            <div class="ias-top-card-footer">

                <svg viewBox="0 0 24 24"
                     width="14"
                     height="14"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="1.7"
                     aria-hidden="true">
                    <circle cx="12" cy="12" r="9"/>
                    <path d="M12 11v5M12 8h.01"/>
                </svg>

                Pilih komoditas untuk melihat analisis terperinci.

            </div>

        </section>


        {{-- TOP 5 SEKTOR --}}

        <section class="ias-top-card">

            <div class="ias-top-card-header">

                <div>

                    <h3>Top 5 Sektor Potensi</h3>

                    <p>
                        Berdasarkan jumlah komoditas tercatat per daerah asal.
                    </p>

                </div>

                <svg viewBox="0 0 24 24"
                     width="21"
                     height="21"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="1.7"
                     stroke-linecap="round"
                     stroke-linejoin="round"
                     aria-hidden="true">

                    <path d="m12 3 9 5-9 5-9-5z"/>
                    <path d="m3 12 9 5 9-5"/>
                    <path d="m3 16 9 5 9-5"/>

                </svg>

            </div>


            <div class="ias-top-list">

                @forelse ($topSektorIAS as $item)

                    <div class="ias-top-row">

                        <a href="{{ route($routeSektor, [
                                'tab' => 'analisis',
                                'analisis_sektor' => $item['id_sektor'],
                            ]) }}"
                           class="ias-top-entry"
                           title="Pilih sektor {{ $item['nama'] }}">

                            <div class="ias-top-entry-head">

                                <span class="ias-top-name">

                                    <span class="ias-top-rank">
                                        {{ $loop->iteration }}.
                                    </span>

                                    {{ $item['nama'] }}

                                </span>

                                <strong>

                                    {{ number_format($item['entri'], 0, ',', '.') }}

                                </strong>

                                <svg viewBox="0 0 24 24"
                                     width="14"
                                     height="14"
                                     fill="none"
                                     stroke="currentColor"
                                     stroke-width="1.8"
                                     stroke-linecap="round"
                                     stroke-linejoin="round"
                                     aria-hidden="true">
                                    <path d="m9 18 6-6-6-6"/>
                                </svg>

                            </div>

                            <div class="ias-top-track">

                                <div class="ias-top-fill is-sector"
                                     style="width:{{ $item['entri'] / $maksSektorIAS * 100 }}%">
                                </div>

                            </div>

                            <div class="ias-top-meta">

                                <span>
                                    {{ $item['jumlah_komoditas'] }}
                                    komoditas
                                </span>

                                <span>
                                    {{ $item['jumlah_pemda'] }} Pemda
                                </span>

                            </div>

                        </a>

                    </div>

                @empty

                    <div class="ias-top-empty">
                        Belum terdapat sektor yang dapat dipetakan.
                    </div>

                @endforelse

            </div>


            <div class="ias-top-card-footer">

                <svg viewBox="0 0 24 24"
                     width="14"
                     height="14"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="1.7"
                     aria-hidden="true">
                    <circle cx="12" cy="12" r="9"/>
                    <path d="M12 11v5M12 8h.01"/>
                </svg>

                Pilih sektor untuk membuka analisis komoditas dalam sektor tersebut.

            </div>

        </section>

    </div>


    {{-- CATATAN SUMBER DATA --}}


{{-- IAS SECTOR COMPOSITION CHART --}}

@php
    $iasKomposisiSektor = collect(
        $ringkasanTop['komposisi_sektor'] ?? []
    );

    $iasWarnaDiagram = [
        '#087f83',
        '#4279b7',
        '#d9923b',
        '#8574bd',
        '#65b8b2',
        '#64748b',
        '#c45c7c',
        '#76a64b',
    ];
@endphp


@php

    $iasSeluruhRingkasan = collect(
        $ringkasanTop['seluruh_sektor'] ?? []
    );

    $iasSeluruhSektorDiagram = $semuaSektor
        ->map(function ($master) use ($iasSeluruhRingkasan) {

            return $iasSeluruhRingkasan->get(
                $master->id_sektor,
                [
                    'id_sektor' => $master->id_sektor,
                    'nama' => $master->nama_sektor,
                    'entri' => 0,
                    'jumlah_pemda' => 0,
                    'jumlah_komoditas' => 0,
                ]
            );

        });

@endphp

@foreach ($iasSeluruhSektorDiagram as $sektorDiagram)


    @php
        $idSektorDiagram = $sektorDiagram['id_sektor'];

        $komoditasDiagram = collect(
            $iasKomposisiSektor->get(
                $idSektorDiagram,
                []
            )
        );

        $totalDiagram = $komoditasDiagram->sum('entri');

        $posisiDiagram = 0;
        $potonganDiagram = [];

        foreach ($komoditasDiagram as $indexDiagram => $itemDiagram) {

            $persenDiagram = $totalDiagram > 0
                ? $itemDiagram['entri'] / $totalDiagram * 100
                : 0;

            $akhirDiagram = $posisiDiagram + $persenDiagram;

            $warnaDiagram = $iasWarnaDiagram[
                $indexDiagram % count($iasWarnaDiagram)
            ];

            $potonganDiagram[] =
                $warnaDiagram . ' ' .
                $posisiDiagram . '% ' .
                $akhirDiagram . '%';

            $posisiDiagram = $akhirDiagram;
        }

        $gradientDiagram = count($potonganDiagram)
            ? 'conic-gradient(' . implode(', ', $potonganDiagram) . ')'
            : '#e9eef3';
    @endphp

    <section
        class="ias-sector-composition"
        id="ias-sector-chart-{{ $idSektorDiagram }}"
        data-sector-chart="{{ $idSektorDiagram }}"
        aria-labelledby="ias-sector-title-{{ $idSektorDiagram }}"
        hidden
    >

        <div class="ias-sector-chart-header">

            <div>

                <span class="ias-sector-chart-kicker">
                    RINCIAN SEKTOR POTENSI
                </span>

                <h3 id="ias-sector-title-{{ $idSektorDiagram }}">
                    Komposisi Komoditas Sektor
                    {{ $sektorDiagram['nama'] }}
                </h3>

                <p>
                    Distribusi komoditas pada pengajuan
                    berstatus Verifikasi Final.
                </p>

            </div>

            <button type="button"
                    class="ias-sector-chart-close"
                    data-close-sector-chart
                    aria-label="Tutup diagram sektor">

                <svg viewBox="0 0 24 24"
                     width="18"
                     height="18"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="1.8"
                     stroke-linecap="round"
                     aria-hidden="true">
                    <path d="m6 6 12 12M18 6 6 18"/>
                </svg>

            </button>

        </div>


        <div class="ias-sector-chart-stats">

            <div>
                <span>Jenis Komoditas</span>

                <strong>
                    {{ $komoditasDiagram->count() }}
                </strong>
            </div>

            <div>
                <span>Rincian Tercatat</span>

                <strong>
                    {{ number_format($totalDiagram, 0, ',', '.') }}
                </strong>
            </div>

            <div>
                <span>Daerah Asal</span>

                <strong>
                    {{ $sektorDiagram['jumlah_pemda'] }}
                </strong>
            </div>

        </div>


        @if ($totalDiagram > 0)

            <div class="ias-sector-chart-layout">

                {{-- DIAGRAM DONAT --}}

                <div class="ias-sector-donut-area">

                    <div class="ias-sector-donut"
                         style="background:{{ $gradientDiagram }}"
                         role="img"
                         aria-label="Komposisi komoditas berdasarkan rincian tercatat">

                        <div class="ias-sector-donut-center">

                            <strong>
                                {{ number_format($totalDiagram, 0, ',', '.') }}
                            </strong>

                            <span>Rincian komoditas</span>

                        </div>

                    </div>

                    <small>
                        {{ $sektorDiagram['nama'] }}
                    </small>

                </div>


                {{-- LEGENDA INTERAKTIF --}}

                <div class="ias-sector-legend">

                    <div class="ias-sector-legend-head">

                        <span>Komoditas</span>

                        <span>Rincian</span>

                        <span>Proporsi</span>

                    </div>

                    <div class="ias-sector-legend-list">

                        @foreach ($komoditasDiagram as $indexDiagram => $itemDiagram)

                            @php
                                $warnaDiagram = $iasWarnaDiagram[
                                    $indexDiagram % count($iasWarnaDiagram)
                                ];

                                $persenDiagram = $itemDiagram['entri']
                                    / $totalDiagram * 100;
                            @endphp

                            <a class="ias-sector-legend-row"
                               href="{{ route($routeSektor, [
                                   'tab' => 'analisis',
                                   'analisis_sektor' => $itemDiagram['id_sektor'],
                                   'analisis_komoditas' => $itemDiagram['id_komoditas'],
                               ]) }}"
                               title="Lihat analisis {{ $itemDiagram['nama'] }}">

                                <div class="ias-sector-legend-name">

                                    <i style="background:{{ $warnaDiagram }}"></i>

                                    <div>

                                        <strong>
                                            {{ ucfirst($itemDiagram['nama']) }}
                                        </strong>

                                        <small>
                                            {{ $itemDiagram['jumlah_pemda'] }}
                                            Pemda
                                        </small>

                                    </div>

                                </div>

                                <span class="ias-sector-legend-count">
                                    {{ $itemDiagram['entri'] }}
                                </span>

                                <strong class="ias-sector-legend-percent">

                                    {{ number_format($persenDiagram, 1, ',', '.') }}%

                                </strong>

                                <svg viewBox="0 0 24 24"
                                     width="14"
                                     height="14"
                                     fill="none"
                                     stroke="currentColor"
                                     stroke-width="1.8"
                                     stroke-linecap="round"
                                     stroke-linejoin="round"
                                     aria-hidden="true">
                                    <path d="m9 18 6-6-6-6"/>
                                </svg>

                            </a>

                        @endforeach

                    </div>

                </div>

            </div>

        @else

            <p class="ias-sector-chart-empty">
                Belum terdapat rincian komoditas pada pengajuan Verifikasi Final untuk sektor ini.
            </p>

        @endif


        <div class="ias-sector-chart-note">

            <svg viewBox="0 0 24 24"
                 width="16"
                 height="16"
                 fill="none"
                 stroke="currentColor"
                 stroke-width="1.7"
                 stroke-linecap="round"
                 aria-hidden="true">
                <circle cx="12" cy="12" r="9"/>
                <path d="M12 11v5M12 8h.01"/>
            </svg>

            <span>
                Pilih nama komoditas untuk membuka analisis
                terperinci per Pemda. Persentase dihitung
                berdasarkan jumlah pasangan unik daerah asal dan komoditas.
            </span>

        </div>

    </section>

@endforeach


<div class="ias-sector-placeholder"
     id="ias-sector-placeholder">

    <div class="ias-sector-placeholder-header">

        <div>
            <h3>Komposisi Komoditas per Sektor</h3>

            <p>
                Distribusi komoditas berdasarkan sektor terpilih.
            </p>
        </div>

        <svg viewBox="0 0 24 24"
             width="21"
             height="21"
             fill="none"
             stroke="currentColor"
             stroke-width="1.7"
             stroke-linecap="round"
             stroke-linejoin="round"
             aria-hidden="true">

            <path d="M11 3a9 9 0 1 0 10 10H11z"/>
            <path d="M14 2v8h8a9 9 0 0 0-8-8z"/>

        </svg>

    </div>

    <div class="ias-sector-placeholder-body">

        <div class="ias-sector-placeholder-icon">

            <svg viewBox="0 0 24 24"
                 width="34"
                 height="34"
                 fill="none"
                 stroke="currentColor"
                 stroke-width="1.5"
                 stroke-linecap="round"
                 stroke-linejoin="round"
                 aria-hidden="true">

                <path d="M11 3a9 9 0 1 0 10 10H11z"/>
                <path d="M14 2v8h8a9 9 0 0 0-8-8z"/>

            </svg>

        </div>

        <h4>Pilih Sektor Potensi</h4>

        <p>
            Pilih sektor melalui filter di atas atau
            grafik Top 5 Sektor Potensi untuk melihat
            komposisi komoditas.
        </p>

        <small>
            Seluruh sektor yang terdaftar dapat dianalisis.
        </small>

    </div>

</div>

<div class="ias-top-footnote">

        <strong>Dasar Pengolahan Data</strong>

        <p>
            Ringkasan mencakup
            {{ number_format($ringkasanTop['jumlah_laporan'] ?? 0, 0, ',', '.') }}
            pengajuan Verifikasi Final yang memiliki rincian komoditas.
            Peringkat komoditas didasarkan pada total potensi daerah asal per satuan. Peringkat sektor berdasarkan jumlah pasangan unik daerah dan komoditas. Pengajuan berulang tidak menggandakan potensi.
        </p>

        @if (($ringkasanTop['belum_terpetakan'] ?? 0) > 0)

            <p class="ias-top-unmapped">

                Terdapat
                <strong>
                    {{ $ringkasanTop['belum_terpetakan'] }}
                    rincian
                </strong>
                yang belum dapat dipetakan secara unik ke sektor.
                Rincian tersebut tidak dimasukkan dalam peringkat sektor.

            </p>

        @endif

    </div>

</div>

@else

<div class="ms-analytics-context" aria-label="Filter aktif">

        <span class="ms-analytics-context-caption">Menampilkan:</span>
        @if ($analisis['sektor']) <span class="ms-analytics-chip">{{ $analisis['sektor']->nama_sektor }}</span> @endif
        @if ($analisis['komoditas']) <span class="ms-analytics-chip">{{ $analisis['komoditas']->nama_komoditas }}</span> @endif
        <span class="ms-analytics-chip">Semua satuan</span>
    </div>

    <p class="ms-hint">Semua rincian komoditas dari pengajuan <strong>Verifikasi Final</strong> ditampilkan, termasuk data lama tanpa satuan. Total dihitung <strong>terpisah untuk setiap satuan</strong>; tidak ada penjumlahan lintas satuan.</p>

    @if ($analisis['ambigu'])
        <p class="ms-analysis-note">Nama komoditas ini terdapat pada beberapa sektor. Data tidak dijumlahkan agar tidak salah mengatribusikan sektor. Diperlukan pengaitan ID komoditas pada rincian tujuan.</p>
    @else
        <div class="ms-analysis-stats">
            <article>
                <span>Daerah Asal</span>
                <strong>{{ number_format($analisis['jumlah_pemda'], 0, ',', '.') }}</strong>
                <small>Kabupaten/kota asal pengajuan</small>
            </article>
            <article>
                <span>Rincian Komoditas</span>
                <strong>{{ number_format($analisis['jumlah_entri'], 0, ',', '.') }}</strong>
                <small>Rincian dengan jumlah tercatat</small>
            </article>
            <article>
                <span>Kategori Satuan</span>
                <strong>{{ number_format($analisis['jumlah_satuan'], 0, ',', '.') }}</strong>
                <small>Termasuk satuan belum diketahui</small>
            </article>
        </div>


        {{-- ==========================================
             IAS - ANALISIS KOMODITAS PER SATUAN
        ========================================== --}}

        @php
            $iasPemda = collect(
                $analisis['pemda_semua'] ?? []
            );

            $iasSatuan = collect(
                $analisis['kelompok_satuan'] ?? []
            );

            $iasTidakDiketahui = static function ($satuan) {
                $nama = strtolower(trim((string) $satuan));

                return in_array($nama, [
                    '',
                    '-',
                    'belum diketahui',
                    'satuan belum diketahui',
                    'tanpa satuan',
                ], true);
            };

            $iasTotalEntri = (int) (
                $analisis['jumlah_entri'] ?? 0
            );

            $iasEntriTanpaSatuan = (int) $iasSatuan
                ->filter(fn ($item) =>
                    $iasTidakDiketahui($item['satuan'] ?? '')
                )
                ->sum('jumlah_entri');

            $iasEntriLengkap = max(
                0,
                $iasTotalEntri - $iasEntriTanpaSatuan
            );

            $iasPersenLengkap = $iasTotalEntri > 0
                ? min(
                    100,
                    ($iasEntriLengkap / $iasTotalEntri) * 100
                )
                : 0;

            $iasFormat = static fn ($angka) =>
                rtrim(
                    rtrim(
                        number_format((float) $angka, 2, ',', '.'),
                        '0'
                    ),
                    ','
                );

            $iasRankings = [];

            foreach ($iasSatuan as $kelompok) {

                $namaSatuan = (string) (
                    $kelompok['satuan'] ?? ''
                );

                $baris = [];

                foreach ($iasPemda as $pemda) {

                    foreach ($pemda['rincian'] ?? [] as $rincian) {

                        if (
                            (string) ($rincian['satuan'] ?? '')
                            !== $namaSatuan
                        ) {
                            continue;
                        }

                        $baris[] = [
                            'nama' => $pemda['nama'],
                            'jumlah' => (float) (
                                $rincian['total'] ?? 0
                            ),
                        ];
                    }
                }

                $baris = collect($baris)
                    ->sortByDesc('jumlah')
                    ->values();

                $iasRankings[] = [
                    'satuan' => $namaSatuan ?: 'Satuan belum diketahui',
                    'unknown' => $iasTidakDiketahui($namaSatuan),
                    'total' => (float) ($kelompok['total'] ?? 0),
                    'maksimum' => max(
                        0,
                        (float) ($baris->max('jumlah') ?? 0)
                    ),
                    'baris' => $baris,
                ];
            }
        @endphp


        {{-- IDENTITAS KOMODITAS TERPILIH --}}

        @if ($analisis['komoditas'])

            <div class="ias-potensi-selected">

                <div class="ias-potensi-selected-icon">

                    <svg viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="1.7"
                         stroke-linecap="round"
                         stroke-linejoin="round"
                         aria-hidden="true">
                        <path d="m12 3 9 5-9 5-9-5 9-5z"/>
                        <path d="m3 12 9 5 9-5"/>
                        <path d="m3 16 9 5 9-5"/>
                    </svg>

                </div>

                <div>
                    <small>Komoditas yang dianalisis</small>

                    <h3>
                        {{ $analisis['komoditas']->nama_komoditas }}
                    </h3>

                    <p>
                        {{ $analisis['sektor']?->nama_sektor ?? '-' }}
                    </p>
                </div>

                <span class="ias-potensi-final">
                    Verifikasi Final
                </span>

            </div>

        @endif


        @if ($iasTotalEntri > 0)

            {{-- TOTAL KOMODITAS PER SATUAN --}}

            <div class="ias-potensi-section-heading">

                <h3>Jumlah Komoditas Tercatat</h3>

                <p>
                    Jumlah komoditas berdasarkan masing-masing satuan.
                </p>

            </div>

            <div class="ias-potensi-unit-grid">

                @foreach ($iasSatuan as $kelompok)

                    <article class="ias-potensi-unit-card
                        {{ $iasTidakDiketahui($kelompok['satuan']) ? 'is-unknown' : '' }}">

                        <span>
                            {{ $kelompok['satuan'] }}
                        </span>

                        <strong>
                            {{ $iasFormat($kelompok['total']) }}
                        </strong>

                        <small>
                            {{ $kelompok['jumlah_pemda'] }}
                            Pemda
                            &middot;
                            {{ $kelompok['jumlah_entri'] }}
                            rincian
                        </small>

                    </article>

                @endforeach

            </div>


            {{-- KELENGKAPAN SATUAN --}}

            <section class="ias-potensi-panel">

                <div class="ias-potensi-panel-head">

                    <div>
                        <h3>Kelengkapan Satuan Data</h3>

                        <p>
                            Proporsi rincian komoditas dengan satuan
                            yang diketahui.
                        </p>
                    </div>

                    <svg viewBox="0 0 24 24"
                         width="22"
                         height="22"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="1.7"
                         stroke-linecap="round"
                         stroke-linejoin="round"
                         aria-hidden="true">
                        <path d="M12 3l8 4v6c0 5-4 8-8 9-4-1-8-4-8-9V7l8-4z"/>
                        <path d="m8 12 3 3 5-6"/>
                    </svg>

                </div>

                <div class="ias-quality-number">
                    {{ number_format($iasPersenLengkap, 1, ',', '.') }}%
                </div>

                <div class="ias-quality-track"
                     role="progressbar"
                     aria-label="Kelengkapan satuan data"
                     aria-valuemin="0"
                     aria-valuemax="100"
                     aria-valuenow="{{ $iasPersenLengkap }}">

                    <div style="width:{{ $iasPersenLengkap }}%"></div>

                </div>

                <div class="ias-quality-caption">

                    <span>
                        <i class="ias-dot-known"></i>

                        {{ $iasEntriLengkap }}
                        rincian dengan satuan
                    </span>

                    <span>
                        <i class="ias-dot-unknown"></i>

                        {{ $iasEntriTanpaSatuan }}
                        rincian tanpa satuan
                    </span>

                </div>

                @if ($iasEntriTanpaSatuan > 0)

                    <p class="ias-quality-note">
                        Rincian tanpa satuan perlu diperiksa sebelum
                        digunakan dalam perbandingan jumlah komoditas.
                    </p>

                @endif

            </section>


            {{-- GRAFIK PEMDA PER SATUAN --}}

            <section class="ias-potensi-panel"
                     id="ias-potensi-comparison">

                <div class="ias-potensi-panel-head">

                    <div>
                        <h3>Perbandingan Komoditas antar-Pemda</h3>

                        <p>
                            Lima daerah dengan jumlah tercatat terbesar,
                            berdasarkan satuan yang sama.
                        </p>
                    </div>

                    <svg viewBox="0 0 24 24"
                         width="22"
                         height="22"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="1.7"
                         stroke-linecap="round"
                         stroke-linejoin="round"
                         aria-hidden="true">
                        <path d="M4 4v16h16M8 16v-4M13 16V7M18 16v-6"/>
                    </svg>

                </div>

                <div class="ias-ranking-selector">

                    <label for="ias-ranking-unit">
                        Satuan pembanding
                    </label>

                    <select id="ias-ranking-unit">

                        @foreach ($iasRankings as $i => $ranking)

                            <option value="{{ $i }}">
                                {{ $ranking['satuan'] }}
                            </option>

                        @endforeach

                    </select>

                </div>

                @foreach ($iasRankings as $i => $ranking)

                    <div class="ias-ranking-content"
                         data-ias-ranking="{{ $i }}">

                        @if ($ranking['unknown'])

                            <p class="ias-quality-note">
                                Satuan belum diketahui. Data tetap
                                ditampilkan pada tabel rincian,
                                tetapi tidak diperingkatkan.
                            </p>

                        @elseif ($ranking['maksimum'] <= 0)

                            <p class="ias-quality-note">
                                Belum terdapat jumlah positif yang
                                dapat dibandingkan pada satuan ini.
                            </p>

                        @else

                            @foreach ($ranking['baris']->take(5) as $j => $baris)

                                @php
                                    $iasLebar = max(
                                        0,
                                        min(
                                            100,
                                            $baris['jumlah']
                                            / $ranking['maksimum'] * 100
                                        )
                                    );

                                    $iasKontribusi = $ranking['total'] > 0
                                        ? $baris['jumlah']
                                            / $ranking['total'] * 100
                                        : null;
                                @endphp

                                <div class="ias-ranking-row">

                                    <div class="ias-ranking-row-head">

                                        <span>
                                            {{ $j + 1 }}.
                                            {{ $baris['nama'] }}
                                        </span>

                                        <strong>
                                            {{ $iasFormat($baris['jumlah']) }}
                                            {{ $ranking['satuan'] }}
                                        </strong>

                                    </div>

                                    <div class="ias-ranking-track">
                                        <div style="width:{{ $iasLebar }}%"></div>
                                    </div>

                                    @if ($iasKontribusi !== null)
                                        <small>
                                            {{ number_format($iasKontribusi, 1, ',', '.') }}%
                                            dari total satuan
                                            {{ $ranking['satuan'] }}
                                        </small>
                                    @endif

                                </div>

                            @endforeach

                            @if ($ranking['baris']->count() > 1)

                                @php
                                    $iasTeratas = $ranking['baris']->first();

                                    $iasSeri = $ranking['baris']
                                        ->filter(fn ($row) =>
                                            $row['jumlah'] ===
                                            $iasTeratas['jumlah']
                                        )
                                        ->count();
                                @endphp

                                <div class="ias-ranking-insight">

                                    @if ($iasSeri > 1)

                                        {{ $iasSeri }} Pemda memiliki
                                        jumlah tercatat tertinggi yang sama,
                                        yaitu
                                        <strong>
                                            {{ $iasFormat($iasTeratas['jumlah']) }}
                                            {{ $ranking['satuan'] }}.
                                        </strong>

                                    @else

                                        <strong>
                                            {{ $iasTeratas['nama'] }}
                                        </strong>

                                        memiliki jumlah tercatat terbesar,
                                        yaitu

                                        <strong>
                                            {{ $iasFormat($iasTeratas['jumlah']) }}
                                            {{ $ranking['satuan'] }}.
                                        </strong>

                                    @endif

                                </div>

                            @else

                                <div class="ias-ranking-insight">
                                    Hanya satu Pemda tercatat
                                    pada satuan ini.
                                </div>

                            @endif

                        @endif

                    </div>

                @endforeach

            </section>

        @else

            <div class="ias-potensi-empty">

                <svg viewBox="0 0 24 24"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="1.5"
                     stroke-linecap="round"
                     stroke-linejoin="round"
                     aria-hidden="true">
                    <circle cx="10" cy="10" r="6"/>
                    <path d="m14.5 14.5 5 5M8 10h4"/>
                </svg>

                <h3>Belum Ada Data Komoditas Final</h3>

                <p>
                    Komoditas yang dipilih belum memiliki jumlah
                    tercatat pada pengajuan berstatus Verifikasi Final.
                </p>

                <small>
                    Kondisi ini tidak berarti bahwa komoditas tersebut
                    tidak memiliki potensi di daerah.
                </small>

            </div>

        @endif

<div class="ms-analysis-ranking" style="margin-bottom:18px">
            <div class="ms-analysis-ranking-header">
                <div>
                    <h3>Rincian Komoditas per Pemda</h3>
                    <p>Seluruh Pemda ditampilkan. Jumlah tetap dipisahkan berdasarkan satuan, tanpa peringkat lintas satuan.</p>
                </div>
                <span class="ms-analysis-ranking-tag">{{ $analisis['jumlah_pemda'] }} Pemda</span>
            </div>


            @if ($iasTotalEntri > 0)

                <div class="ias-potensi-table-tools">

                    <div class="ias-potensi-search">

                        <svg viewBox="0 0 24 24"
                             width="16"
                             height="16"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="1.8"
                             stroke-linecap="round"
                             aria-hidden="true">
                            <circle cx="10.5" cy="10.5" r="6.5"/>
                            <path d="m15.5 15.5 5 5"/>
                        </svg>

                        <input type="search"
                               id="ias-search-pemda"
                               placeholder="Cari nama Pemda..."
                               aria-label="Cari Pemda dalam hasil analisis">

                    </div>

                    <button type="button"
                            class="ias-export-button"
                            id="ias-export-potensi">

                        <svg viewBox="0 0 24 24"
                             width="16"
                             height="16"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="1.8"
                             stroke-linecap="round"
                             stroke-linejoin="round"
                             aria-hidden="true">
                            <path d="M12 3v12m-5-5 5 5 5-5M5 20h14"/>
                        </svg>

                        Unduh CSV

                    </button>

                </div>

                <p id="ias-search-result"
                   class="ias-search-result"
                   aria-live="polite"></p>

                <template id="ias-potensi-export-data">
                    @foreach ($iasPemda as $pemda)
                        @foreach ($pemda['rincian'] as $rincian)
                            <span
                                data-komoditas="{{ $analisis['komoditas']?->nama_komoditas ?? '' }}"
                                data-sektor="{{ $analisis['sektor']?->nama_sektor ?? '' }}"
                                data-pemda="{{ $pemda['nama'] }}"
                                data-jumlah="{{ $rincian['total'] }}"
                                data-satuan="{{ $rincian['satuan'] }}"
                            ></span>
                        @endforeach
                    @endforeach
                </template>

            @endif

<div class="ms-pemda-table-wrap">
                <table class="ms-pemda-table">
                    <thead>
                        <tr>
                            <th>Pemerintah Daerah</th>
                            <th>Jumlah Tercatat</th>
                            <th class="ms-pemda-table-right">Rincian</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($analisis['pemda_semua'] as $pemda)
                            <tr>
                                <td><strong>{{ $pemda['nama'] }}</strong></td>
                                <td>
                                    @foreach ($pemda['rincian'] as $rincian)
                                        <div class="ms-pemda-unit">
                                            <strong>{{ $rincian['total'] === null ? 'Belum diketahui' : number_format($rincian['total'], 2, ',', '.') }}</strong>
                                            <span>{{ $rincian['satuan'] }}</span>
                                        </div>
                                    @endforeach
                                </td>
                                <td class="ms-pemda-table-right">{{ number_format($pemda['entri'], 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="ms-pemda-empty">Belum terdapat pencatatan komoditas ini pada pengajuan Verifikasi Final.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="ms-analysis-ranking">
            <div class="ms-analysis-ranking-header">
                <div>
                    <h3>Ringkasan berdasarkan Satuan</h3>
                    <p>Setiap total hanya menjumlahkan entri yang menggunakan satuan yang sama.</p>
                </div>
            </div>
            @forelse ($analisis['kelompok_satuan'] as $kelompok)
                <div class="ms-analysis-item">
                    <div class="ms-analysis-item-top">
                        <span class="ms-analysis-name">{{ $kelompok['satuan'] }}</span>
                        <b>{{ number_format($kelompok['total'], 2, ',', '.') }} {{ $kelompok['satuan'] }}</b>
                    </div>
                    <small>{{ $kelompok['jumlah_pemda'] }} Pemda · {{ $kelompok['jumlah_entri'] }} entri</small>
                </div>
            @empty
                <p class="ms-analysis-note">Belum ada jumlah komoditas yang tercatat pada pengajuan Verifikasi Final.</p>
            @endforelse
        </div>
    @endif
    <p class="ms-analysis-footnote"><strong>Catatan data:</strong> Data berasal dari potensi komoditas terbaru daerah asal pada pengajuan Verifikasi Final. Pengajuan berulang tidak menggandakan potensi. Jumlah atau satuan yang belum diketahui tidak masuk perhitungan kuantitatif. Satuan berbeda tidak digabungkan.</p>
@endif

</section>
@endif


<script>
document.addEventListener('DOMContentLoaded', function () {
    'use strict';

    const root = document.querySelector('.ms-analytics');

    if (!root) {
        return;
    }

    // ======================================
    // PILIH SATUAN GRAFIK
    // ======================================

    const unitSelector =
        root.querySelector('#ias-ranking-unit');

    const rankingPanels =
        root.querySelectorAll('[data-ias-ranking]');

    function renderRanking() {
        if (!unitSelector) {
            return;
        }

        rankingPanels.forEach(function (panel) {
            panel.hidden =
                panel.dataset.iasRanking !== unitSelector.value;
        });
    }

    if (unitSelector) {
        unitSelector.addEventListener('change', renderRanking);
        renderRanking();
    }

    // ======================================
    // PENCARIAN PEMDA DALAM HASIL
    // ======================================

    const search =
        root.querySelector('#ias-search-pemda');

    const result =
        root.querySelector('#ias-search-result');

    const exportButton =
        root.querySelector('#ias-export-potensi');

    const rows = Array.from(
        root.querySelectorAll('.ms-pemda-table tbody tr')
    ).filter(function (row) {
        return row.cells.length === 3;
    });

    function normalize(value) {
        return String(value || '')
            .trim()
            .toLocaleLowerCase('id-ID');
    }

    function filterPemda() {

        const keyword = normalize(search?.value);
        let visible = 0;

        rows.forEach(function (row) {

            const nama = normalize(
                row.cells[0].textContent
            );

            row.hidden = !nama.includes(keyword);

            if (!row.hidden) {
                visible++;
            }
        });

        if (result) {
            result.textContent =
                'Menampilkan ' + visible +
                ' dari ' + rows.length +
                ' Pemda';
        }

        if (exportButton) {
            exportButton.disabled = visible === 0;
        }
    }

    if (search) {
        search.addEventListener('input', filterPemda);
        filterPemda();
    }

    // ======================================
    // EKSPOR CSV
    // ======================================

    function csvCell(value, numeric = false) {

        let text = String(value ?? '');

        // Melindungi teks dari formula injection
        // ketika CSV dibuka menggunakan Excel.

        if (!numeric && /^[\s]*[=+\-@]/.test(text)) {
            text = "'" + text;
        }

        return '"' + text.replace(/"/g, '""') + '"';
    }

    if (exportButton) {

        exportButton.addEventListener('click', function () {

            const template = root.querySelector(
                '#ias-potensi-export-data'
            );

            if (!template) {
                return;
            }

            const keyword = normalize(search?.value);

            const items = Array.from(
                template.content.querySelectorAll('[data-pemda]')
            ).filter(function (item) {

                return normalize(item.dataset.pemda)
                    .includes(keyword);
            });

            if (!items.length) {
                return;
            }

            const data = [
                [
                    'Komoditas',
                    'Sektor',
                    'Pemerintah Daerah',
                    'Jumlah Tercatat',
                    'Satuan',
                    'Status Pengajuan'
                ].map(function (value) {
                    return csvCell(value);
                }).join(';')
            ];

            items.forEach(function (item) {

                const d = item.dataset;

                const numberText =
                    /^-?\d+(?:\.\d+)?$/.test(d.jumlah)
                        ? d.jumlah.replace('.', ',')
                        : '';

                data.push([
                    csvCell(d.komoditas),
                    csvCell(d.sektor),
                    csvCell(d.pemda),
                    csvCell(numberText, true),
                    csvCell(d.satuan),
                    csvCell('Verifikasi Final')
                ].join(';'));
            });

            const content =
                '\uFEFF' + data.join('\r\n');

            const blob = new Blob(
                [content],
                { type: 'text/csv;charset=utf-8;' }
            );

            const url = URL.createObjectURL(blob);

            const link = document.createElement('a');

            const nama = String(
                items[0].dataset.komoditas || 'komoditas'
            ).replace(/[^a-zA-Z0-9_-]+/g, '-');

            link.href = url;

            link.download =
                'IAS-Analisis-Potensi-' +
                nama + '-' +
                new Date().toISOString().slice(0, 10) +
                '.csv';

            document.body.appendChild(link);

            link.click();
            link.remove();

            window.setTimeout(function () {
                URL.revokeObjectURL(url);
            }, 1000);

        });
    }
});
</script>


<script src="https://cdn.jsdelivr.net/npm/tom-select@2.7.0/dist/js/tom-select.complete.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    'use strict';

    const form = document.getElementById('ias-unified-form');
    const sector = document.getElementById('ms-analisis-sektor');
    const commodity = document.getElementById('ms-analisis-komoditas');
    const submit = document.getElementById('ias-unified-submit');

    if (!form || !sector || !commodity || !submit) {
        return;
    }

    // Simpan seluruh pilihan komoditas.

    const allOptions = Array.from(commodity.options)
        .filter(option => option.value !== '')
        .map(option => ({
            value: String(option.value),
            text: option.textContent.trim(),
            nama: option.dataset.nama || '',
            sektor: option.dataset.sektor || '',
            namaSektor: option.dataset.namaSektor || ''
        }));

    const initialValue = commodity.value;

    let picker = null;
    let updating = false;

    function findCommodity(value) {
        return allOptions.find(item =>
            item.value === String(value)
        );
    }

    function updateButton() {
        const value = picker
            ? picker.getValue()
            : commodity.value;

        submit.disabled = !findCommodity(value);
    }

    // Ambil komoditas dari sektor terpilih.
    // Jika sektor kosong, tampilkan semuanya.

    function availableOptions() {
        return allOptions.filter(item =>
            !sector.value ||
            item.sektor === sector.value
        );
    }

    // Perbarui daftar ketika sektor berubah.

    function refreshOptions(keepValue = '') {
        updating = true;

        const options = availableOptions();

        const validValue = options.some(item =>
            item.value === String(keepValue)
        ) ? String(keepValue) : '';

        if (picker) {

            picker.clear(true);
            picker.clearOptions();

            picker.addOptions(options);

            if (validValue) {
                picker.setValue(validValue, true);
            }

            picker.refreshOptions(false);

        } else {

            commodity.replaceChildren(
                new Option(
                    'Cari atau pilih komoditas...',
                    ''
                )
            );

            options.forEach(item => {
                commodity.add(
                    new Option(item.text, item.value)
                );
            });

            commodity.value = validValue;

        }

        updating = false;
        updateButton();
    }

    // Memilih komoditas otomatis mengisi sektornya.

    function selectCommodity(value) {
        if (updating) {
            return;
        }

        const item = findCommodity(value);

        if (item) {
            sector.value = item.sektor;
            refreshOptions(item.value);
        }

        updateButton();
    }

    // Dropdown yang dapat diketik.

    if (typeof TomSelect !== 'undefined') {

        picker = new TomSelect(commodity, {
            options: allOptions,

            create: false,
            maxItems: 1,
            maxOptions: 100,

            valueField: 'value',
            labelField: 'text',

            searchField: [
                'nama',
                'namaSektor',
                'text'
            ],

            placeholder: 'Ketik atau pilih komoditas...',

            render: {
                option: function (data, escape) {

                    return '<div>' +
                        '<span class="ias-option-name">' +
                            escape(data.nama || data.text) +
                        '</span>' +
                        '<span class="ias-option-sector">' +
                            escape(data.namaSektor || '') +
                        '</span>' +
                    '</div>';

                },

                item: function (data, escape) {

                    return '<div>' +
                        escape(data.nama || data.text) +
                    '</div>';

                },

                no_results: function () {
                    return '<div class="no-results">' +
                        'Komoditas tidak ditemukan' +
                    '</div>';
                }
            },

            onChange: function (value) {
                selectCommodity(value);
            }
        });

    } else {

        // Dropdown biasa tetap berfungsi apabila
        // library Tom Select gagal dimuat.

        commodity.addEventListener('change', function () {
            selectCommodity(this.value);
        });

    }

    // Mengganti sektor mengosongkan komoditas.

    sector.addEventListener('change', function () {
        refreshOptions('');
    });

    // Pastikan parameter sektor sesuai komoditas.

    form.addEventListener('submit', function (event) {

        const value = picker
            ? picker.getValue()
            : commodity.value;

        const item = findCommodity(value);

        if (!item) {
            event.preventDefault();

            if (picker) {
                picker.focus();
            } else {
                commodity.focus();
            }

            return;
        }

        sector.value = item.sektor;
    });

    // Pulihkan pilihan dari hasil analisis sebelumnya.

    const initialItem = findCommodity(initialValue);

    if (initialItem) {
        sector.value = initialItem.sektor;
    }

    refreshOptions(initialValue);

});
</script>


<script>
document.addEventListener('DOMContentLoaded', function () {
    'use strict';

    const root = document.querySelector('.ms-analytics');

    if (!root) return;

    const template = root.querySelector(
        '#ias-potensi-export-data'
    );

    const unitSelect = root.querySelector(
        '#ias-ranking-unit'
    );

    const comparison = root.querySelector(
        '#ias-potensi-comparison'
    );

    if (!template || !unitSelect || !comparison) return;

    const records = Array.from(
        template.content.querySelectorAll('[data-pemda]')
    ).map(function (item) {

        return {
            name: item.dataset.pemda,
            unit: item.dataset.satuan || '',
            value: Number(item.dataset.jumlah)
        };

    }).filter(function (item) {
        return item.name && Number.isFinite(item.value);
    });

    if (!records.length) return;

    const colors = [
        '#087f83',
        '#65b8b2',
        '#4279b7',
        '#9674c5',
        '#dc984c',
        '#94a3b8'
    ];

    const format = new Intl.NumberFormat('id-ID', {
        maximumFractionDigits: 2
    });

    function el(tag, className, content) {

        const node = document.createElement(tag);

        if (className) node.className = className;

        if (content !== undefined) {
            node.textContent = content;
        }

        return node;
    }

    function card(title, description) {

        const panel = el('section', 'ias-visual-card');

        panel.append(
            el('h3', '', title),
            el('p', 'ias-visual-desc', description)
        );

        return panel;
    }

    function unknownUnit(value) {

        return [
            '',
            '-',
            'belum diketahui',
            'satuan belum diketahui',
            'tanpa satuan'
        ].includes(
            String(value || '').trim().toLowerCase()
        );
    }

    // ======================================
    // FUNGSI DIAGRAM DONAT
    // ======================================

    function renderDonut(panel, data, centerValue, centerLabel) {

        const total = data.reduce(
            (sum, item) => sum + item.value, 0
        );

        if (total <= 0) {

            panel.appendChild(
                el(
                    'p',
                    'ias-chart-empty',
                    'Belum ada jumlah yang dapat divisualisasikan.'
                )
            );

            return;
        }

        const layout = el('div', 'ias-donut-layout');
        const donut = el('div', 'ias-donut');

        donut.setAttribute('role', 'img');

        donut.setAttribute(
            'aria-label',
            data.map(item =>
                item.name + ': ' + format.format(item.value)
            ).join('; ')
        );

        const center = el('div', 'ias-donut-center');

        center.append(
            el('strong', '', centerValue),
            el('small', '', centerLabel)
        );

        donut.appendChild(center);

        const legend = el('div', 'ias-chart-legend');

        const segments = [];
        let start = 0;

        data.forEach(function (item, index) {

            const percent = item.value / total * 100;
            const end = start + percent;

            const color =
                item.color || colors[index % colors.length];

            segments.push(
                color + ' ' + start + '% ' + end + '%'
            );

            start = end;

            const row = el('div', 'ias-legend-row');
            const dot = el('span', 'ias-legend-dot');

            dot.style.backgroundColor = color;

            const name = el(
                'span',
                'ias-legend-name',
                item.name
            );

            const value = el(
                'span',
                'ias-legend-value',
                percent.toLocaleString('id-ID', {
                    maximumFractionDigits: 1
                }) + '%'
            );

            row.append(dot, name, value);
            legend.appendChild(row);
        });

        donut.style.background =
            'conic-gradient(' + segments.join(', ') + ')';

        layout.append(donut, legend);
        panel.appendChild(layout);
    }

    // ======================================
    // 1. KONTRIBUSI KOMODITAS PER PEMDA
    // ======================================

    const contribution = card(
        'Kontribusi Komoditas per Pemda',
        'Proporsi jumlah komoditas berdasarkan satuan pembanding.'
    );

    contribution.classList.add(
        'ias-contribution-chart'
    );

    comparison.after(contribution);

    function updateContribution() {

        const selected =
            unitSelect.options[unitSelect.selectedIndex];

        const unit = selected
            ? selected.textContent.trim()
            : '';

        contribution.replaceChildren(
            el('h3', '', 'Kontribusi Komoditas per Pemda'),
            el(
                'p',
                'ias-visual-desc',
                'Persentase jumlah tercatat pada satuan ' + unit + '.'
            )
        );

        if (unknownUnit(unit)) {

            contribution.appendChild(
                el(
                    'p',
                    'ias-chart-empty',
                    'Data dengan satuan belum diketahui tidak digunakan dalam perbandingan jumlah.'
                )
            );

            return;
        }

        const relevant = records.filter(function (item) {
            return item.unit === unit;
        });

        if (relevant.some(item => item.value < 0)) {

            contribution.appendChild(
                el(
                    'p',
                    'ias-chart-empty',
                    'Terdapat jumlah negatif. Data perlu diperiksa sebelum dibuat diagram kontribusi.'
                )
            );

            return;
        }

        const grouped = new Map();

        relevant.forEach(function (item) {

            grouped.set(
                item.name,
                (grouped.get(item.name) || 0) + item.value
            );

        });

        const all = Array.from(
            grouped,
            ([name, value]) => ({ name, value })
        ).filter(item => item.value > 0)
         .sort((a, b) => b.value - a.value);

        const total = all.reduce(
            (sum, item) => sum + item.value, 0
        );

        const display = all.slice(0, 5);

        if (all.length > 5) {

            display.push({
                name: 'Pemda lainnya',
                value: all.slice(5).reduce(
                    (sum, item) => sum + item.value, 0
                )
            });
        }

        renderDonut(
            contribution,
            display,
            format.format(total),
            unit
        );

        if (all.length) {

            contribution.appendChild(
                el(
                    'p',
                    'ias-chart-note',
                    all[0].name +
                    ' memiliki jumlah tercatat terbesar: ' +
                    format.format(all[0].value) +
                    ' ' + unit +
                    '. Jumlah ini bukan total produksi daerah.'
                )
            );
        }
    }

    unitSelect.addEventListener(
        'change',
        updateContribution
    );

    updateContribution();

    // ======================================
    // 2. KELENGKAPAN SATUAN DATA
    // ======================================

    const visualGrid = el('div', 'ias-visual-grid');

    const quality = card(
        'Kelengkapan Satuan Data',
        'Proporsi rincian dengan satuan yang diketahui.'
    );

    const qualitySource = root.querySelector(
        '.ias-quality-track'
    );

    const qualityRaw = qualitySource?.getAttribute(
        'aria-valuenow'
    );

    const completeness = qualityRaw === null
        || qualityRaw === undefined
        || qualityRaw.trim() === ''
            ? NaN
            : Number(qualityRaw);

    if (
        Number.isFinite(completeness) &&
        completeness >= 0 &&
        completeness <= 100
    ) {

        renderDonut(
            quality,
            [
                {
                    name: 'Satuan diketahui',
                    value: completeness,
                    color: '#0d9488'
                },
                {
                    name: 'Satuan belum diketahui',
                    value: 100 - completeness,
                    color: '#dce4ec'
                }
            ],
            format.format(completeness) + '%',
            'Kelengkapan'
        );

    } else {

        quality.appendChild(
            el(
                'p',
                'ias-chart-empty',
                'Informasi kelengkapan satuan belum tersedia.'
            )
        );
    }

    quality.appendChild(
        el(
            'p',
            'ias-chart-note',
            'Satuan yang belum diketahui perlu diperiksa sebelum digunakan dalam analisis jumlah.'
        )
    );

    visualGrid.appendChild(quality);

    // ======================================
    // 3. DISTRIBUSI RINCIAN PER PEMDA
    // ======================================

    const distribution = card(
        'Distribusi Rincian Komoditas',
        'Lima Pemda dengan jumlah rincian terbanyak.'
    );

    const pemdaRows = Array.from(
        root.querySelectorAll(
            '.ms-pemda-table tbody tr'
        )
    ).filter(row => row.cells.length === 3);

    const counts = pemdaRows.map(function (row) {

        const raw = row.cells[2].textContent
            .trim()
            .replace(/\./g, '');

        return {
            name: row.cells[0].textContent.trim(),
            value: /^\d+$/.test(raw) ? Number(raw) : NaN
        };

    }).filter(function (item) {

        return item.name &&
            Number.isFinite(item.value) &&
            item.value >= 0;

    }).sort((a, b) => b.value - a.value);

    const top = counts.slice(0, 5);
    const maximum = top[0]?.value || 0;

    if (maximum > 0) {

        const bars = el('div', 'ias-chart-bars');

        top.forEach(function (item) {

            const row = el('div', '');
            const heading = el('div', 'ias-chart-bar-head');

            heading.append(
                el('span', '', item.name),
                el(
                    'strong',
                    '',
                    format.format(item.value) + ' rincian'
                )
            );

            const track = el(
                'div',
                'ias-chart-bar-track'
            );

            const fill = el(
                'div',
                'ias-chart-bar-fill'
            );

            fill.style.width =
                (item.value / maximum * 100) + '%';

            track.appendChild(fill);
            row.append(heading, track);
            bars.appendChild(row);
        });

        distribution.appendChild(bars);

    } else {

        distribution.appendChild(
            el(
                'p',
                'ias-chart-empty',
                'Belum terdapat rincian yang dapat dibandingkan.'
            )
        );
    }

    distribution.appendChild(
        el(
            'p',
            'ias-chart-note',
            'Grafik menunjukkan jumlah pasangan daerah asal dan komoditas, bukan volume angkutan.'
        )
    );

    visualGrid.appendChild(distribution);
    contribution.after(visualGrid);

    // Grafik kelengkapan menggantikan progress bar lama
    // agar informasi yang sama tidak ditampilkan dua kali.

    if (Number.isFinite(completeness) &&
        completeness >= 0 &&
        completeness <= 100) {

        const oldQuality = qualitySource?.closest(
            '.ias-potensi-panel'
        );

        if (oldQuality && oldQuality !== comparison) {
            oldQuality.hidden = true;
            oldQuality.style.display = 'none';
        }
    }

});
</script>




<script>
document.addEventListener('DOMContentLoaded', function () {
    'use strict';

    // IAS FOCUSED ANALYSIS

    const sectorSelect = document.getElementById(
        'ms-analisis-sektor'
    );

    const commoditySelect = document.getElementById(
        'ms-analisis-komoditas'
    );

    const overview = document.querySelector(
        '.ias-top-overview'
    );

    if (!sectorSelect || !commoditySelect) {
        return;
    }

    function el(tag, className, content) {

        const node = document.createElement(tag);

        if (className) {
            node.className = className;
        }

        if (content !== undefined) {
            node.textContent = content;
        }

        return node;
    }

    function analysisUrl(sectorId = '') {

        const url = new URL(window.location.href);

        url.search = '';

        url.searchParams.set(
            'tab',
            'analisis'
        );

        if (sectorId) {

            url.searchParams.set(
                'analisis_sektor',
                sectorId
            );

        }

        return url.toString();
    }

    function clearCommodity() {

        if (commoditySelect.tomselect) {

            commoditySelect.tomselect.clear(true);

        } else {

            commoditySelect.value = '';

        }

        const submit = document.getElementById(
            'ias-unified-submit'
        );

        if (submit) {
            submit.disabled = true;
        }
    }

    // ======================================
    // A. KONDISI ANALISIS DETAIL KOMODITAS
    // ======================================

    if (!overview) {

        const currentUrl = new URL(
            window.location.href
        );

        const currentSector =
            currentUrl.searchParams.get(
                'analisis_sektor'
            ) || sectorSelect.value;

        const filter = document.querySelector(
            '.ias-unified-filter'
        );

        if (filter && currentSector) {

            const toolbar = el(
                'div',
                'ias-focus-back-toolbar'
            );

            const back = el(
                'a',
                'ias-focus-back-link'
            );

            back.href = analysisUrl(currentSector);

            const arrow = document.createElementNS(
                'http://www.w3.org/2000/svg',
                'svg'
            );

            arrow.setAttribute('viewBox', '0 0 24 24');
            arrow.setAttribute('width', '16');
            arrow.setAttribute('height', '16');
            arrow.setAttribute('fill', 'none');
            arrow.setAttribute('stroke', 'currentColor');
            arrow.setAttribute('stroke-width', '1.8');
            arrow.setAttribute('stroke-linecap', 'round');
            arrow.setAttribute('stroke-linejoin', 'round');
            arrow.setAttribute('aria-hidden', 'true');

            const path = document.createElementNS(
                'http://www.w3.org/2000/svg',
                'path'
            );

            path.setAttribute(
                'd',
                'm12 19-7-7 7-7M5 12h14'
            );

            arrow.appendChild(path);

            back.append(
                arrow,
                document.createTextNode(
                    'Kembali ke Analisis Sektor'
                )
            );

            toolbar.appendChild(back);

            filter.after(toolbar);
        }

        sectorSelect.addEventListener(
            'change',
            function () {

                clearCommodity();

                window.location.assign(
                    analysisUrl(this.value)
                );
            }
        );

        return;
    }

    // ======================================
    // B. RINGKASAN DAN ANALISIS SEKTOR
    // ======================================

    const grid = overview.querySelector(
        '.ias-top-grid'
    );

    const generalHeading = overview.querySelector(
        '.ias-top-heading'
    );

    const generalStats = overview.querySelector(
        '.ias-top-stats'
    );

    const generalFootnote = overview.querySelector(
        '.ias-top-footnote'
    );

    const panels = Array.from(
        overview.querySelectorAll(
            '[data-sector-chart]'
        )
    );

    if (!grid) {
        return;
    }

    /*
     * Buat wadah analisis sektor tepat setelah
     * panel filter, sebelum seluruh ringkasan umum.
     */

    const focused = el(
        'div',
        'ias-focused-sector'
    );

    focused.id = 'ias-focused-sector';
    focused.hidden = true;

    overview.before(focused);

    // Pindahkan seluruh panel sektor ke wadah baru.

    panels.forEach(function (panel) {

        focused.appendChild(panel);

        panel.hidden = true;

    });

    const placeholder = overview.querySelector(
        '#ias-sector-placeholder'
    );

    if (placeholder) {
        placeholder.hidden = true;
    }

    // Kembalikan grafik awal menjadi dua kolom.

    grid.classList.remove(
        'is-sector-explorer'
    );

    // ======================================
    // C. IDENTIFIKASI TOP 5 SEKTOR
    // ======================================

    const sectorLinks = Array.from(
        grid.querySelectorAll(
            'a.ias-top-entry'
        )
    ).filter(function (link) {

        const url = new URL(
            link.href,
            window.location.href
        );

        return url.searchParams.has(
            'analisis_sektor'
        ) && !url.searchParams.has(
            'analisis_komoditas'
        );

    });

    // ======================================
    // D. TAMBAHKAN GRAFIK PERINGKAT
    //    KOMODITAS DALAM SEKTOR
    // ======================================

    function enhancePanel(panel) {

        if (panel.dataset.focusEnhanced === '1') {
            return;
        }

        panel.dataset.focusEnhanced = '1';

        const header = panel.querySelector(
            '.ias-sector-chart-header'
        );

        const title = panel.querySelector(
            '.ias-sector-chart-header h3'
        );

        const layout = panel.querySelector(
            '.ias-sector-chart-layout'
        );

        const donutArea = panel.querySelector(
            '.ias-sector-donut-area'
        );

        const legend = panel.querySelector(
            '.ias-sector-legend'
        );

        const note = panel.querySelector(
            '.ias-sector-chart-note'
        );

        const sectorId =
            panel.dataset.sectorChart;

        const sectorOption = Array.from(
            sectorSelect.options
        ).find(option =>
            option.value === sectorId
        );

        const sectorName = sectorOption
            ? sectorOption.textContent.trim()
            : '';

        if (title && sectorName) {

            title.textContent = sectorName;

        }

        if (header) {

            const kicker = header.querySelector(
                '.ias-sector-chart-kicker'
            );

            if (kicker) {
                kicker.textContent =
                    'ANALISIS SEKTOR POTENSI';
            }

            const description = header.querySelector(
                'p'
            );

            if (description) {
                description.textContent =
                    'Ringkasan komoditas pada pengajuan berstatus Verifikasi Final.';
            }
        }

        /*
         * Sektor tanpa data tetap menampilkan
         * indikator nol dan informasi yang sesuai.
         */

        if (!layout || !donutArea || !legend) {
            return;
        }

        const rows = Array.from(
            legend.querySelectorAll(
                'a.ias-sector-legend-row'
            )
        );

        const records = rows.map(function (row) {

            const name = row.querySelector(
                '.ias-sector-legend-name strong'
            );

            const count = row.querySelector(
                '.ias-sector-legend-count'
            );

            const value = count
                ? Number(
                    count.textContent
                        .trim()
                        .replace(/\./g, '')
                )
                : NaN;

            const color = row.querySelector(
                '.ias-sector-legend-name i'
            );

            return {
                name: name
                    ? name.textContent.trim()
                    : '',

                value: value,

                href: row.href,

                color: color
                    ? color.style.backgroundColor
                    : '#087f83'
            };

        }).filter(function (item) {

            return item.name &&
                Number.isFinite(item.value) &&
                item.value > 0;

        }).sort(function (a, b) {

            return b.value - a.value ||
                a.name.localeCompare(b.name, 'id');

        });

        // Panel diagram donat.

        const donutCard = el(
            'section',
            'ias-focus-chart-card'
        );

        donutCard.append(
            el('h4', '', 'Komposisi Komoditas'),
            el(
                'p',
                'ias-focus-card-desc',
                'Proporsi berdasarkan potensi komoditas tercatat per daerah.'
            )
        );

        donutCard.appendChild(donutArea);

        // Legenda ringkas pada diagram.

        const miniLegend = el(
            'div',
            'ias-focus-mini-legend'
        );

        const total = records.reduce(
            (sum, item) => sum + item.value,
            0
        );

        records.forEach(function (item) {

            const row = el(
                'a',
                'ias-focus-mini-row'
            );

            row.href = item.href;

            const dot = el(
                'span',
                'ias-focus-color'
            );

            dot.style.backgroundColor =
                item.color;

            const name = el(
                'span',
                'ias-focus-mini-name',
                item.name
            );

            const percent = el(
                'strong',
                '',
                total > 0
                    ? (item.value / total * 100)
                        .toLocaleString('id-ID', {
                            maximumFractionDigits: 1
                        }) + '%'
                    : '0%'
            );

            row.append(dot, name, percent);

            miniLegend.appendChild(row);

        });

        donutCard.appendChild(miniLegend);

        // Panel peringkat komoditas dalam sektor.

        const rankingCard = el(
            'section',
            'ias-focus-chart-card'
        );

        rankingCard.append(
            el(
                'h4',
                '',
                'Peringkat Komoditas'
            ),
            el(
                'p',
                'ias-focus-card-desc',
                'Lima komoditas dengan rincian terbanyak pada sektor ini.'
            )
        );

        const rankingList = el(
            'div',
            'ias-focus-ranking-list'
        );

        const top = records.slice(0, 5);

        const maximum = top.length
            ? top[0].value
            : 1;

        top.forEach(function (item, index) {

            const row = el(
                'a',
                'ias-focus-ranking-row'
            );

            row.href = item.href;

            row.title =
                'Lihat analisis ' + item.name;

            const head = el(
                'div',
                'ias-focus-ranking-head'
            );

            head.append(
                el(
                    'span',
                    '',
                    (index + 1) + '. ' + item.name
                ),
                el(
                    'strong',
                    '',
                    item.value.toLocaleString('id-ID')
                )
            );

            const track = el(
                'div',
                'ias-focus-track'
            );

            const fill = el(
                'div',
                'ias-focus-fill'
            );

            fill.style.width =
                (item.value / maximum * 100) + '%';

            fill.style.backgroundColor =
                item.color;

            track.appendChild(fill);

            row.append(head, track);

            rankingList.appendChild(row);

        });

        rankingCard.appendChild(rankingList);

        if (!records.length) {

            rankingCard.appendChild(
                el(
                    'p',
                    'ias-focus-empty',
                    'Belum terdapat komoditas yang dapat ditampilkan.'
                )
            );
        }

        rankingCard.appendChild(
            el(
                'p',
                'ias-focus-card-footer',
                'Klik komoditas untuk melihat analisis terperinci per Pemda.'
            )
        );

        // Susun diagram dan peringkat berdampingan.

        layout.replaceChildren(
            donutCard,
            rankingCard
        );

        // Tabel seluruh komoditas di bawah grafik.

        const detail = el(
            'section',
            'ias-focus-detail'
        );

        detail.append(
            el(
                'h4',
                '',
                'Rincian Komoditas dalam Sektor'
            ),
            el(
                'p',
                'ias-focus-card-desc',
                'Seluruh komoditas yang tercatat, bukan hanya lima komoditas teratas.'
            )
        );

        detail.appendChild(legend);

        if (note) {

            panel.insertBefore(
                detail,
                note
            );

        } else {

            panel.appendChild(detail);

        }
    }

    // ======================================
    // E. KONDISI TAMPILAN DINAMIS
    // ======================================

    function showSector(id) {

        const selected = String(id || '');

        const activePanel = panels.find(
            panel =>
                panel.dataset.sectorChart === selected
        );

        const hasSector = Boolean(activePanel);

        overview.hidden = hasSector;
        focused.hidden = !hasSector;

        panels.forEach(function (panel) {

            panel.hidden =
                panel !== activePanel;

        });

        if (activePanel) {

            enhancePanel(activePanel);

        }

        sectorLinks.forEach(function (link) {

            const url = new URL(
                link.href,
                window.location.href
            );

            const linkSector =
                url.searchParams.get(
                    'analisis_sektor'
                );

            const active =
                hasSector &&
                linkSector === selected;

            link.classList.toggle(
                'is-sector-selected',
                active
            );

            link.setAttribute(
                'aria-expanded',
                String(active)
            );

        });
    }

    // ======================================
    // F. PERUBAHAN DROPDOWN SEKTOR
    // ======================================

    sectorSelect.addEventListener(
        'change',
        function () {

            showSector(this.value);

        }
    );

    // ======================================
    // G. PILIH SEKTOR MELALUI TOP 5
    // ======================================

    sectorLinks.forEach(function (link) {

        const url = new URL(
            link.href,
            window.location.href
        );

        const id = url.searchParams.get(
            'analisis_sektor'
        );

        const panel = panels.find(
            item =>
                item.dataset.sectorChart === id
        );

        if (!panel) {
            return;
        }

        link.setAttribute(
            'aria-controls',
            panel.id
        );

        link.setAttribute(
            'aria-expanded',
            'false'
        );

        link.addEventListener(
            'click',
            function (event) {

                if (
                    event.ctrlKey ||
                    event.metaKey ||
                    event.shiftKey ||
                    event.altKey ||
                    event.button !== 0
                ) {
                    return;
                }

                event.preventDefault();

                sectorSelect.value = id;

                sectorSelect.dispatchEvent(
                    new Event('change', {
                        bubbles: true
                    })
                );

                showSector(id);

                const reduceMotion =
                    window.matchMedia(
                        '(prefers-reduced-motion: reduce)'
                    ).matches;

                focused.scrollIntoView({
                    behavior: reduceMotion
                        ? 'auto'
                        : 'smooth',
                    block: 'start'
                });

            }
        );

    });

    // ======================================
    // H. KEMBALI KE RINGKASAN UMUM
    // ======================================

    focused.querySelectorAll(
        '[data-close-sector-chart]'
    ).forEach(function (button) {

        button.title =
            'Kembali ke ringkasan keseluruhan';

        button.setAttribute(
            'aria-label',
            'Kembali ke ringkasan keseluruhan'
        );

        button.addEventListener(
            'click',
            function () {

                sectorSelect.value = '';

                sectorSelect.dispatchEvent(
                    new Event('change', {
                        bubbles: true
                    })
                );

                clearCommodity();

                showSector('');

                sectorSelect.focus({
                    preventScroll: true
                });

                const url = analysisUrl();

                window.history.replaceState(
                    null,
                    '',
                    url
                );
            }
        );

    });

    // ======================================
    // I. INISIALISASI
    // ======================================

    showSector(sectorSelect.value);

});
</script>



@endsection
