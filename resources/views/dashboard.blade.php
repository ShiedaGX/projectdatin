@extends('layouts.app')

@section('title', 'Dashboard Konektivitas Regional')
@section('heading', 'Dashboard')

@section('content')

<style>
/* ==========================================
   DASHBOARD INTRAM
   Seluruh CSS menggunakan prefix intram-
   agar tidak bentrok dengan layout utama.
========================================== */

.intram-dashboard {
    --db-navy: #153452;
    --db-teal: #087f83;
    --db-text: #18324d;
    --db-muted: #73859a;
    --db-border: #e5edf4;
    --db-surface: #ffffff;
    color: var(--db-text);
}

.intram-dashboard * {
    box-sizing: border-box;
}

/* HEADER */

.intram-dashboard .intram-hero {
    position: relative;
    overflow: hidden;
    padding: 22px 30px 24px;
    margin-bottom: 24px;
    border-radius: 18px;
    background: linear-gradient(
        110deg,
        #142d4b 0%,
        #1b4562 65%,
        #176d79 100%
    );
    color: #ffffff;
}

.intram-dashboard .intram-hero::before {
    content: "";
    position: absolute;
    width: 320px;
    height: 320px;
    top: -235px;
    right: -80px;
    border: 1px solid rgba(255,255,255,.1);
    border-radius: 50%;
    box-shadow:
        0 0 0 65px rgba(255,255,255,.025),
        0 0 0 130px rgba(255,255,255,.018);
    pointer-events: none;
}

.intram-dashboard .intram-hero-top {
    position: relative;
    z-index: 1;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    margin-bottom: 9px;
}

.intram-dashboard .intram-eyebrow {
    color: #86ece5;
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 1.5px;
}

.intram-dashboard .intram-logos {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-shrink: 0;
}

.intram-dashboard .intram-logo {
    width: 40px;
    height: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 5px;
    border: 1px solid rgba(255,255,255,.17);
    border-radius: 9px;
    background: rgba(255,255,255,.12);
}

.intram-dashboard .intram-logo img {
    display: block;
    max-width: 100%;
    max-height: 100%;
    object-fit: contain;
}

.intram-dashboard .intram-hero-title {
    position: relative;
    z-index: 1;
    margin: 0 0 10px;
    color: #ffffff;
    font-size: clamp(24px, 2.5vw, 32px);
    font-weight: 800;
    line-height: 1.25;
    letter-spacing: -.8px;
}

.intram-dashboard .intram-hero-description {
    position: relative;
    z-index: 1;
    display: block;
    width: 100%;
    max-width: none;
    margin: 0;
    color: #e3edf5;
    font-size: 14px;
    line-height: 1.6;
}

.intram-dashboard .intram-hero-tags {
    position: relative;
    z-index: 1;
    display: flex;
    flex-wrap: wrap;
    gap: 9px;
    margin-top: 18px;
}

.intram-dashboard .intram-hero-tags span {
    display: inline-flex;
    align-items: center;
    padding: 7px 12px;
    border: 1px solid rgba(255,255,255,.16);
    border-radius: 30px;
    background: rgba(255,255,255,.09);
    color: #ffffff;
    font-size: 11px;
    font-weight: 600;
}

/* KPI */

.intram-dashboard .intram-kpis {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 16px;
    margin-bottom: 22px;
}

.intram-dashboard .intram-kpi {
    min-width: 0;
    padding: 22px;
    border: 1px solid var(--db-border);
    border-radius: 16px;
    background: #ffffff;
    box-shadow: 0 5px 20px rgba(19,49,79,.035);
}

.intram-dashboard .intram-kpi-top {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 12px;
}

.intram-dashboard .intram-kpi-label {
    color: var(--db-muted);
    font-size: 13px;
    font-weight: 600;
}

.intram-dashboard .intram-kpi-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 42px;
    height: 42px;
    flex-shrink: 0;
    border-radius: 12px;
    background: #e8f5f4;
    color: #087f83;
}

.intram-dashboard .intram-kpi-icon svg {
    width: 22px;
    height: 22px;
}

.intram-dashboard .intram-kpi-value {
    display: block;
    margin-top: 10px;
    color: #18324d;
    font-size: clamp(27px, 2.5vw, 36px);
    font-weight: 800;
    letter-spacing: -1px;
    line-height: 1.2;
}

.intram-dashboard .intram-kpi-foot {
    margin-top: 9px;
    color: #8796a8;
    font-size: 12px;
    line-height: 1.5;
}

/* CHART CARDS */

.intram-dashboard .intram-chart-grid {
    display: grid;
    grid-template-columns: minmax(0, 1.15fr) minmax(0, 1fr);
    gap: 18px;
    margin-bottom: 22px;
}

.intram-dashboard .intram-card {
    min-width: 0;
    padding: 24px;
    border: 1px solid var(--db-border);
    border-radius: 17px;
    background: #ffffff;
    box-shadow: 0 5px 20px rgba(19,49,79,.035);
}

.intram-dashboard .intram-card-heading {
    margin-bottom: 22px;
}

.intram-dashboard .intram-card-heading h2 {
    margin: 0 0 7px;
    color: #1a344e;
    font-size: 17px;
    font-weight: 800;
}

.intram-dashboard .intram-card-heading p {
    margin: 0;
    color: #8392a4;
    font-size: 12px;
    line-height: 1.6;
}

/* DISTRIBUSI WILAYAH */

.intram-dashboard .intram-bars {
    display: flex;
    flex-direction: column;
    gap: 17px;
}

.intram-dashboard .intram-bar-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    margin-bottom: 8px;
}

.intram-dashboard .intram-bar-name {
    color: #40566e;
    font-size: 13px;
    font-weight: 600;
}

.intram-dashboard .intram-bar-count {
    color: #18324d;
    font-size: 13px;
    font-weight: 800;
    font-variant-numeric: tabular-nums;
}

.intram-dashboard .intram-bar-track {
    height: 9px;
    overflow: hidden;
    border-radius: 20px;
    background: #edf2f7;
}

.intram-dashboard .intram-bar-fill {
    height: 100%;
    border-radius: 20px;
    background: #0d9488;
}

/* DONUT */

.intram-dashboard .intram-donut-layout {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 25px;
}

.intram-dashboard .intram-donut-chart {
    position: relative;
    flex-shrink: 0;
    width: 205px;
    height: 205px;
}

.intram-dashboard .intram-donut-chart svg {
    width: 100%;
    height: 100%;
    transform: rotate(-90deg);
}

.intram-dashboard .intram-donut-center {
    position: absolute;
    inset: 0;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    pointer-events: none;
}

.intram-dashboard .intram-donut-center strong {
    color: #193550;
    font-size: 31px;
    font-weight: 800;
}

.intram-dashboard .intram-donut-center span {
    color: #8796a8;
    font-size: 11px;
}

.intram-dashboard .intram-legend {
    display: flex;
    flex-direction: column;
    gap: 13px;
    min-width: 0;
}

.intram-dashboard .intram-legend-item {
    display: flex;
    align-items: center;
    gap: 9px;
}

.intram-dashboard .intram-legend-dot {
    width: 10px;
    height: 10px;
    border-radius: 50%;
    flex-shrink: 0;
}

.intram-dashboard .intram-legend-label {
    color: #53677e;
    font-size: 12px;
}

.intram-dashboard .intram-legend-percent small {
    color: #8796a8;
    font-weight: 600;
    font-size: 11px;
    margin-left: 3px;
}

.intram-dashboard .intram-legend-percent {
    margin-left: auto;
    color: #18324d;
    font-size: 12px;
    font-weight: 800;
}

/* TABEL */

.intram-dashboard .intram-table-card {
    overflow: hidden;
    padding: 0;
}

.intram-dashboard .intram-table-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    padding: 23px 24px;
}

.intram-dashboard .intram-table-header h2 {
    margin: 0 0 6px;
    color: #1a344e;
    font-size: 17px;
    font-weight: 800;
}

.intram-dashboard .intram-table-header p {
    margin: 0;
    color: #8392a4;
    font-size: 12px;
}

.intram-dashboard .intram-table-link {
    color: #087f83;
    font-size: 12px;
    font-weight: 800;
    white-space: nowrap;
}

.intram-dashboard .intram-table-scroll {
    width: 100%;
    overflow-x: auto;
}

.intram-dashboard .intram-table {
    width: 100%;
    border-collapse: collapse;
    text-align: left;
}

.intram-dashboard .intram-table th {
    padding: 14px 22px;
    background: #f6f9fc;
    color: #7c8da0;
    font-size: 11px;
    font-weight: 800;
    letter-spacing: .35px;
    white-space: nowrap;
}

.intram-dashboard .intram-table td {
    padding: 17px 22px;
    border-top: 1px solid #edf1f5;
    color: #4b6076;
    font-size: 13px;
    vertical-align: middle;
}

.intram-dashboard .intram-table tbody tr:hover {
    background: #fafcfe;
}

.intram-dashboard .intram-table .intram-region {
    color: #18324d;
    font-weight: 700;
}

.intram-dashboard .intram-status {
    display: inline-flex;
    align-items: center;
    padding: 6px 10px;
    border-radius: 20px;
    background: #e9f5f2;
    color: #087f83;
    font-size: 11px;
    font-weight: 700;
    white-space: nowrap;
}

/* EMPTY STATE */

.intram-dashboard .intram-empty {
    padding: 25px 15px;
    color: #8392a4;
    font-size: 13px;
    text-align: center;
}

/* RESPONSIVE */

@media (max-width: 1100px) {
    .intram-dashboard .intram-kpis {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .intram-dashboard .intram-chart-grid {
        grid-template-columns: 1fr;
    }
}

@media (max-width: 768px) {
    .intram-dashboard .intram-hero {
        padding: 20px;
        border-radius: 15px;
    }

    .intram-dashboard .intram-logo {
        width: 36px;
        height: 36px;
    }

    .intram-dashboard .intram-hero-title {
        font-size: 25px;
    }

    .intram-dashboard .intram-hero-description {
        font-size: 13px;
    }

    .intram-dashboard .intram-hero-tags {
        gap: 7px;
    }

    .intram-dashboard .intram-hero-tags span {
        font-size: 10px;
    }

    .intram-dashboard .intram-donut-layout {
        flex-wrap: wrap;
    }
}

@media (max-width: 520px) {
    .intram-dashboard .intram-kpis {
        grid-template-columns: 1fr;
    }

    .intram-dashboard .intram-kpi {
        padding: 19px;
    }

    .intram-dashboard .intram-card {
        padding: 19px;
    }

    .intram-dashboard .intram-table-card {
        padding: 0;
    }

    .intram-dashboard .intram-table-header {
        padding: 20px;
        flex-wrap: wrap;
    }

    .intram-dashboard .intram-donut-chart {
        width: 190px;
        height: 190px;
    }
}

/* ANALISIS KONEKTIVITAS — tambahan, tidak mengganti KPI lama */
.intram-dashboard .intram-connect-section{margin:26px 0 22px}
.intram-dashboard .intram-connect-title{display:flex;align-items:flex-end;justify-content:space-between;gap:14px;flex-wrap:wrap;margin:0 0 16px}
.intram-dashboard .intram-connect-title h2{font-size:21px;font-weight:800;color:#18324d;margin:0 0 5px}
.intram-dashboard .intram-connect-title p{font-size:12px;color:#8392a4;margin:0;line-height:1.6}
.intram-dashboard .intram-connect-pill{display:inline-flex;align-items:center;padding:7px 12px;background:#e8f5f4;border:1px solid #cde8e4;color:#087f83;border-radius:30px;font-size:11px;font-weight:750}
.intram-dashboard .intram-connect-kpis{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:14px;margin-bottom:18px}
.intram-dashboard .intram-connect-kpi{border:1px solid #e5edf4;background:#fff;border-radius:14px;padding:19px;box-shadow:0 5px 20px rgba(19,49,79,.035)}
.intram-dashboard .intram-connect-kpi span{display:block;color:#73859a;font-size:12px;font-weight:650}
.intram-dashboard .intram-connect-kpi strong{display:block;font-size:29px;font-weight:800;color:#18324d;margin:8px 0 5px;line-height:1.2}
.intram-dashboard .intram-connect-kpi small{font-size:11px;color:#8796a8;line-height:1.5}
.intram-dashboard .intram-connect-grid{display:grid;grid-template-columns:1fr 1fr;gap:18px}
.intram-dashboard .intram-connect-bar{height:10px;border-radius:20px;background:#edf2f7;overflow:hidden;margin-top:8px}
.intram-dashboard .intram-connect-fill{height:100%;border-radius:20px;background:#087f83}
.intram-dashboard .intram-connect-row{margin-bottom:16px}
.intram-dashboard .intram-connect-row:last-child{margin-bottom:0}
.intram-dashboard .intram-connect-row-head{display:flex;align-items:center;justify-content:space-between;gap:12px;color:#40566e;font-size:12px;font-weight:650}
.intram-dashboard .intram-connect-row-head strong{color:#18324d;font-variant-numeric:tabular-nums;white-space:nowrap}
.intram-dashboard .intram-connect-note{margin-top:15px;font-size:11px;color:#8796a8;line-height:1.65}
.intram-dashboard .intram-connect-kpis{grid-template-columns:repeat(auto-fit,minmax(185px,1fr))}
.intram-dashboard .intram-connect-kpi strong em{font-style:normal;font-size:14px;font-weight:700;color:#73859a}
.intram-dashboard .intram-insight{border:1px solid #d6e9e7;background:linear-gradient(135deg,#f1faf9,#f8fbff);border-radius:14px;padding:15px 19px;margin-bottom:18px;font-size:12.5px;color:#40566e}
.intram-dashboard .intram-insight>strong{display:block;color:#0b6f73;font-size:12px;letter-spacing:.04em;text-transform:uppercase;margin-bottom:7px}
.intram-dashboard .intram-insight ul{margin:0;padding-left:18px;line-height:1.85}
.intram-dashboard .intram-insight b{color:#18324d}
.intram-dashboard .intram-muted{color:#8796a8;font-weight:600;font-size:11px}
.intram-dashboard .intram-cdonut{display:flex;align-items:center;gap:26px;flex-wrap:wrap}
.intram-dashboard .intram-cdonut-chart{position:relative;width:190px;height:190px;flex:0 0 190px}
.intram-dashboard .intram-cdonut-chart svg{width:100%;height:100%;display:block}
.intram-dashboard .intram-cdonut-center{position:absolute;inset:0;display:flex;flex-direction:column;align-items:center;justify-content:center;pointer-events:none}
.intram-dashboard .intram-cdonut-center strong{font-size:26px;font-weight:800;color:#18324d;line-height:1.1}
.intram-dashboard .intram-cdonut-center span{font-size:11px;color:#8796a8}
.intram-dashboard .intram-cdonut-legend{flex:1 1 170px;min-width:0}
.intram-dashboard .intram-cdonut-item{display:flex;align-items:center;gap:9px;padding:9px 0;border-bottom:1px solid #eef3f8;font-size:13px;color:#40566e}
.intram-dashboard .intram-cdonut-item:last-child{border-bottom:0}
.intram-dashboard .intram-cdonut-dot{width:11px;height:11px;border-radius:4px;flex:0 0 11px}
.intram-dashboard .intram-cdonut-name{flex:1;font-weight:650}
.intram-dashboard .intram-cdonut-val{font-weight:800;color:#18324d;font-variant-numeric:tabular-nums;white-space:nowrap}
.intram-dashboard .intram-cdonut-val small{font-weight:600;color:#8796a8;font-size:11px}
.intram-dashboard .intram-cols{display:flex;align-items:stretch;gap:12px;height:230px;padding-top:6px}
.intram-dashboard .intram-col{flex:1;min-width:0;display:flex;flex-direction:column;align-items:center;gap:4px}
.intram-dashboard .intram-col-val{font-size:13px;font-weight:800;color:#18324d;font-variant-numeric:tabular-nums}
.intram-dashboard .intram-col-track{flex:1;width:100%;max-width:62px;background:#f1f5f9;border-radius:9px 9px 4px 4px;display:flex;align-items:flex-end;overflow:hidden}
.intram-dashboard .intram-col-fill{width:100%;background:linear-gradient(180deg,#14b8a6,#087f83);border-radius:9px 9px 0 0}
.intram-dashboard .intram-col-label{font-size:11px;font-weight:650;color:#40566e;text-align:center;line-height:1.3}
.intram-dashboard .intram-col-pct{font-size:10.5px;color:#8796a8}
@media(max-width:520px){.intram-dashboard .intram-cdonut{justify-content:center}.intram-dashboard .intram-cols{gap:6px}.intram-dashboard .intram-col-label{font-size:9.5px}}
.intram-dashboard .ias-filters{display:flex;flex-wrap:wrap;gap:12px 16px;align-items:flex-end;background:#fff;border:1px solid #e5edf4;border-radius:14px;padding:14px 16px;margin-bottom:10px;box-shadow:0 5px 20px rgba(19,49,79,.035)}
.intram-dashboard .ias-f{display:flex;flex-direction:column;gap:6px;min-width:0}
.intram-dashboard .ias-f.ias-grow{flex:1 1 220px}
.intram-dashboard .ias-f-label{font-size:11px;font-weight:700;color:#73859a;letter-spacing:.03em;text-transform:uppercase}
.intram-dashboard .ias-f select,.intram-dashboard .ias-f input{height:38px;border:1px solid #d9e3ec;border-radius:10px;background:#f8fafc;padding:0 11px;font:inherit;font-size:13px;color:#18324d;min-width:150px;width:100%}
.intram-dashboard .ias-chips{display:flex;flex-wrap:wrap;gap:6px}
.intram-dashboard .ias-chip{display:inline-flex;align-items:center;gap:7px;height:38px;padding:0 13px;border:1px solid #d9e3ec;border-radius:999px;background:#fff;color:#40566e;font:inherit;font-size:13px;font-weight:650;cursor:pointer;transition:.15s}
.intram-dashboard .ias-chip i{width:10px;height:10px;border-radius:50%;background:var(--c)}
.intram-dashboard .ias-chip:hover{border-color:var(--c)}
.intram-dashboard .ias-chip[aria-pressed=true]{background:var(--c);border-color:var(--c);color:#fff}
.intram-dashboard .ias-chip[aria-pressed=true] i{background:#fff}
.intram-dashboard .ias-status{display:flex;flex-wrap:wrap;gap:8px;align-items:center;margin:0 0 16px;font-size:12.5px;color:#53677e;min-height:28px}
.intram-dashboard .ias-status b{color:#18324d}
.intram-dashboard .ias-tag{display:inline-flex;gap:6px;align-items:center;border:1px solid #bfe3df;background:#e8f5f4;color:#0b6f73;border-radius:999px;padding:4px 11px;font:inherit;font-size:12px;font-weight:650;cursor:pointer}
.intram-dashboard .ias-tag:hover{background:#d4eeeb}
.intram-dashboard .ias-link{border:0;background:none;color:#0b6f73;font:inherit;font-size:12px;font-weight:700;text-decoration:underline;cursor:pointer;padding:4px}
.intram-dashboard .ias-gap{margin-top:18px}
.intram-dashboard .ias-leg,.intram-dashboard .ias-colbtn,.intram-dashboard .ias-rank{font:inherit;background:none;border:0;text-align:left;cursor:pointer;width:100%}
.intram-dashboard .ias-leg{border-bottom:1px solid #eef3f8;border-radius:8px;padding:9px 6px}
.intram-dashboard .ias-leg:hover,.intram-dashboard .ias-rank:hover{background:#f4f8fb}
.intram-dashboard .ias-leg.on,.intram-dashboard .ias-rank.on{background:#e8f5f4}
.intram-dashboard .ias-leg.dim,.intram-dashboard .ias-colbtn.dim{opacity:.45}
.intram-dashboard .ias-arc{cursor:pointer;transition:stroke-width .15s,opacity .15s}
.intram-dashboard .ias-arc:hover{stroke-width:31}
.intram-dashboard .ias-arc.dim{opacity:.3}
.intram-dashboard .ias-colbtn{padding:4px 2px;border-radius:10px}
.intram-dashboard .ias-colbtn:hover .intram-col-fill{filter:brightness(1.12)}
.intram-dashboard .ias-colbtn.on .intram-col-track{box-shadow:0 0 0 2px #0d9488}
.intram-dashboard .ias-rank{display:block;padding:8px 8px 10px;margin-bottom:4px;border-radius:10px}
.intram-dashboard .ias-rank .intram-connect-row-head,.intram-dashboard .ias-rank .intram-connect-bar{display:flex;width:100%}
.intram-dashboard .ias-rank .intram-connect-fill{display:block}
.intram-dashboard .ias-more{margin-top:6px;border:0;background:none;color:#0b6f73;font:inherit;font-size:12px;font-weight:700;cursor:pointer;padding:4px 8px}
.intram-dashboard .ias-more:hover{text-decoration:underline}
@media(max-width:700px){.intram-dashboard .ias-f{flex:1 1 100%}.intram-dashboard .ias-f select,.intram-dashboard .ias-f input{min-width:0}}
@media(prefers-reduced-motion:reduce){.intram-dashboard .ias-chip,.intram-dashboard .ias-arc{transition:none}}
@media(max-width:1100px){.intram-dashboard .intram-connect-kpis{grid-template-columns:repeat(2,minmax(0,1fr))}}
@media(max-width:768px){.intram-dashboard .intram-connect-grid{grid-template-columns:1fr}}
@media(max-width:520px){.intram-dashboard .intram-connect-kpis{grid-template-columns:1fr 1fr;gap:9px}.intram-dashboard .intram-connect-kpi{padding:13px}.intram-dashboard .intram-connect-kpi strong{font-size:24px}}


/* =============================================
   IAS PRESERVE ORIGINAL ANALYSIS
   ============================================= */

/* Banner lebih ringkas */

.intram-dashboard .intram-hero {
    padding: 18px 26px 22px;
    margin-bottom: 22px;
    border-radius: 14px;
}

.intram-dashboard .intram-hero-title {
    font-size: clamp(23px, 2.2vw, 30px);
    line-height: 1.3;
    margin-bottom: 7px;
}

.intram-dashboard .intram-hero-description {
    font-size: 13px;
    line-height: 1.65;
    margin-bottom: 0;
}

/* Informasi administrasi pendukung */

.intram-dashboard .ias-coverage-section {
    margin-top: 30px;
    padding-top: 24px;
    border-top: 1px solid #d5dfe8;
}

.intram-dashboard .ias-coverage-heading {
    margin-bottom: 16px;
}

.intram-dashboard .ias-coverage-heading h2 {
    font-size: 19px;
    font-weight: 700;
    color: #18324d;
    margin: 0 0 5px;
}

.intram-dashboard .ias-coverage-heading p {
    font-size: 12px;
    line-height: 1.6;
    color: #52677c;
    margin: 0;
}

.intram-dashboard .ias-coverage-section .intram-kpis {
    margin-bottom: 18px;
}

.intram-dashboard .ias-coverage-section .intram-kpi {
    min-width: 0;
    padding: 16px 18px;
    border-radius: 12px;
    box-shadow: none;
}

.intram-dashboard .ias-coverage-section .intram-kpi-value {
    font-size: 28px;
}

.intram-dashboard .ias-coverage-section .intram-kpi-label {
    font-size: 12px;
}

.intram-dashboard .ias-coverage-section .intram-kpi-foot {
    font-size: 11px;
    color: #64748b;
}

.intram-dashboard .ias-coverage-section .intram-card {
    border-radius: 12px;
    box-shadow: none;
}

/*
   CSS filter dan enam indikator konektivitas
   sengaja tidak diubah.
*/

@media (max-width: 768px) {

    .intram-dashboard .intram-hero {
        padding: 16px 19px;
    }

    .intram-dashboard .ias-coverage-heading h2 {
        font-size: 17px;
    }

    .intram-dashboard .ias-coverage-section .intram-kpi {
        padding: 14px;
    }

}

</style>

<div class="intram-dashboard">

    {{-- =====================================
         HEADER DASHBOARD
    ===================================== --}}
    <section class="intram-hero">

        <div class="intram-hero-top">

            <div class="intram-eyebrow">
                INTEGRASI ANGKUTAN SUBSIDI · INTRAM
            </div>

            <div class="intram-logos">

                <div class="intram-logo">
                    <img
                        src="{{ asset('images/logo-kemenhub.png') }}"
                        alt="Logo Kementerian Perhubungan"
                        title="Kementerian Perhubungan"
                    >
                </div>

                <div class="intram-logo">
                    <img
                        src="{{ asset('images/logo-intram.png') }}"
                        alt="Logo INTRAM"
                        title="INTRAM"
                    >
                </div>

            </div>

        </div>

        <h1 class="intram-hero-title">
            Dashboard Konektivitas Regional
        </h1>

        <p class="intram-hero-description">Informasi kebutuhan konektivitas wilayah untuk mendukung perencanaan angkutan bersubsidi.</p>



    </section>

    {{-- =====================================
         KPI
    ===================================== --}}
    <section class="intram-connect-section" id="ias-section" aria-labelledby="intram-connect-heading">
        <div class="intram-connect-title">
            <div>
                <h2 id="intram-connect-heading">Analisis Konektivitas Regional</h2>
                <p>Ringkasan hubungan kebutuhan angkutan bersubsidi yang dapat dipetakan sesuai hak akses akun. Klik grafik atau gunakan filter untuk menelusuri data.</p>
            </div>
            <span class="intram-connect-pill">Verifikasi Final</span>
        </div>

        <div class="ias-filters" id="ias-filters">
            <div class="ias-f ias-f-moda"><span class="ias-f-label">Moda</span><div class="ias-chips" id="f-moda"></div></div>
            <div class="ias-f"><label class="ias-f-label" for="f-prov">Provinsi asal</label><select id="f-prov"></select></div>
            <div class="ias-f"><label class="ias-f-label" for="f-jarak">Jarak</label><select id="f-jarak"></select></div>
            <div class="ias-f"><label class="ias-f-label" for="f-sektor">Sektor</label><select id="f-sektor"></select></div>
            <div class="ias-f ias-grow"><label class="ias-f-label" for="f-q">Cari</label><input id="f-q" type="search" placeholder="Daerah, provinsi, atau komoditas…" autocomplete="off"></div>
        </div>
        <div class="ias-status" id="ias-status" aria-live="polite"></div>

        <div id="ias-empty" class="intram-empty" hidden>Belum ada hubungan konektivitas Verifikasi Final yang dapat dipetakan untuk akun ini.</div>
        <div id="ias-body">
            <div class="intram-connect-kpis" id="ias-kpis"></div>
            <div class="intram-insight" id="ias-insight"></div>

            <div class="intram-connect-grid">
                <article class="intram-card">
                    <div class="intram-card-heading"><h2>Distribusi Moda Transportasi</h2><p>Klik bagian donut atau legenda untuk menyaring moda.</p></div>
                    <div class="intram-cdonut" id="ias-donut"></div>
                </article>
                <article class="intram-card">
                    <div class="intram-card-heading"><h2>Sebaran Jarak Hubungan</h2><p>Klik batang untuk menyaring kelas jarak garis lurus.</p></div>
                    <div class="intram-cols" id="ias-jarak"></div>
                </article>
            </div>

            <div class="intram-connect-grid ias-gap">
                <article class="intram-card"><div class="intram-card-heading"><h2>Daerah Asal</h2><p>Jumlah hubungan per daerah asal.</p></div><div id="ias-asal"></div></article>
                <article class="intram-card"><div class="intram-card-heading"><h2>Simpul Tujuan</h2><p>Daerah yang paling banyak menjadi tujuan.</p></div><div id="ias-tujuan"></div></article>
            </div>
            <div class="intram-connect-grid ias-gap">
                <article class="intram-card"><div class="intram-card-heading"><h2>Sektor Komoditas</h2><p>Porsi sektor dari seluruh entri komoditas.</p></div><div id="ias-sektor"></div></article>
                <article class="intram-card"><div class="intram-card-heading"><h2>Komoditas</h2><p>Komoditas yang paling sering tercatat pada tujuan.</p></div><div id="ias-komoditas"></div></article>
            </div>
            <div class="intram-connect-grid ias-gap">
                <article class="intram-card"><div class="intram-card-heading"><h2>Provinsi Asal</h2><p>Provinsi dengan hubungan terbanyak.</p></div><div id="ias-prov"></div></article>
                <article class="intram-card"><div class="intram-card-heading"><h2>Rata-rata Jarak per Moda</h2><p>Jarak garis lurus rata-rata (km).</p></div><div id="ias-jmoda"></div></article>
            </div>
        </div>
        <p class="intram-connect-note">Top sektor dan komoditas dihitung berdasarkan frekuensi entri komoditas, bukan total volume (satuan dapat berbeda). Sektor yang tidak dapat dipetakan secara unik dikelompokkan sebagai belum terpetakan / ambigu. Statistik ini hanya menghitung pengajuan Verifikasi Final dengan koordinat asal dan tujuan valid. Satu hubungan dihitung untuk setiap kombinasi laporan, tujuan, dan moda. Tujuan dengan beberapa moda menghasilkan beberapa hubungan. Entri komoditas yang sama tetap dihitung satu kali dalam grafik sektor dan komoditas. Jarak adalah garis lurus, bukan layanan transportasi aktual.</p>
    </section>

<section class="ias-coverage-section"
         aria-labelledby="ias-coverage-heading">

    <div class="ias-coverage-heading">
        <h2 id="ias-coverage-heading">
            Cakupan Data Wilayah
        </h2>

        <p>
            Informasi referensi administrasi wilayah
            dan potensi daerah dalam sistem IAS.
        </p>
    </div>

<section class="intram-kpis">

        {{-- PROVINSI --}}
        <article class="intram-kpi">
            <div class="intram-kpi-top">
                <span class="intram-kpi-label">Total Provinsi</span>

                <span class="intram-kpi-icon">
                    <svg viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="1.8"
                         stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="9"/>
                        <path d="M3 12h18M12 3c3 3 3 15 0 18M12 3c-3 3-3 15 0 18"/>
                    </svg>
                </span>
            </div>

            <strong class="intram-kpi-value">
                {{ number_format($kpi['provinsi'] ?? 0, 0, ',', '.') }}
            </strong>

            <div class="intram-kpi-foot">
                Provinsi dalam cakupan data
            </div>
        </article>

        {{-- WILAYAH --}}
        <article class="intram-kpi">
            <div class="intram-kpi-top">
                <span class="intram-kpi-label">Total Wilayah Kerja</span>

                <span class="intram-kpi-icon">
                    <svg viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="1.8"
                         stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 6l6-3 6 3 6-3v15l-6 3-6-3-6 3z"/>
                        <path d="M9 3v15M15 6v15"/>
                    </svg>
                </span>
            </div>

            <strong class="intram-kpi-value">
                {{ number_format($kpi['wilayah'] ?? 0, 0, ',', '.') }}
            </strong>

            <div class="intram-kpi-foot">
                Wilayah kerja terpetakan
            </div>
        </article>

        {{-- KABUPATEN / KOTA --}}
        <article class="intram-kpi">
            <div class="intram-kpi-top">
                <span class="intram-kpi-label">Total Kabupaten / Kota</span>

                <span class="intram-kpi-icon">
                    <svg viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="1.8"
                         stroke-linecap="round" stroke-linejoin="round">
                        <rect x="4" y="7" width="7" height="14" rx="1"/>
                        <rect x="11" y="3" width="9" height="18" rx="1"/>
                        <path d="M7 11h1M7 15h1M15 7h1M15 11h1M15 15h1"/>
                    </svg>
                </span>
            </div>

            <strong class="intram-kpi-value">
                {{ number_format($kpi['kab_kota'] ?? 0, 0, ',', '.') }}
            </strong>

            <div class="intram-kpi-foot">
                Kabupaten dan kota tercatat
            </div>
        </article>

        {{-- SEKTOR --}}
        <article class="intram-kpi">
            <div class="intram-kpi-top">
                <span class="intram-kpi-label">Sektor Potensi</span>

                <span class="intram-kpi-icon">
                    <svg viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="1.8"
                         stroke-linecap="round" stroke-linejoin="round">
                        <path d="M4 20V11M10 20V5M16 20v-8M22 20V8"/>
                        <path d="M2 20h20"/>
                    </svg>
                </span>
            </div>

            <strong class="intram-kpi-value">
                {{ number_format($kpi['sektor'] ?? 0, 0, ',', '.') }}
            </strong>

            <div class="intram-kpi-foot">
                Sektor potensi daerah
            </div>
        </article>

    </section>

    {{-- =====================================
         GRAFIK
    ===================================== --}}
    <div class="intram-chart-grid">

        {{-- DISTRIBUSI WILAYAH --}}
        <section class="intram-card">

            <div class="intram-card-heading">
                <h2>Distribusi per Wilayah</h2>
                <p>Sebaran data berdasarkan wilayah kerja.</p>
            </div>

            <div class="intram-bars">

                @forelse ($distribusi as $item)
                    <div class="intram-bar-row">

                        <div class="intram-bar-head">
                            <span class="intram-bar-name">
                                {{ $item['nama'] }}
                            </span>

                            <strong class="intram-bar-count">
                                {{ number_format($item['jumlah'], 0, ',', '.') }}
                            </strong>
                        </div>

                        <div class="intram-bar-track">
                            <div
                                class="intram-bar-fill"
                                style="
                                    width: {{ max(0, min(100, (float) $item['lebar'])) }}%;
                                    background-color: {{ $item['warna'] }};
                                "
                            ></div>
                        </div>

                    </div>
                @empty
                    <div class="intram-empty">
                        Belum ada data distribusi wilayah.
                    </div>
                @endforelse

            </div>

        </section>

        {{-- KLASIFIKASI WILAYAH --}}
        <section class="intram-card">

            <div class="intram-card-heading">
                <h2>Klasifikasi Wilayah</h2>
                <p>Komposisi klasifikasi wilayah yang tercatat.</p>
            </div>

            <div class="intram-donut-layout">

                <div class="intram-donut-chart">

                    <svg viewBox="0 0 200 200" aria-hidden="true">

                        <circle
                            cx="100"
                            cy="100"
                            r="75"
                            fill="none"
                            stroke="#edf2f7"
                            stroke-width="25"
                        />

                        @foreach ($donat as $item)
                            <circle
                                cx="100"
                                cy="100"
                                r="75"
                                fill="none"
                                stroke="{{ $item['warna'] }}"
                                stroke-width="25"
                                pathLength="100"
                                stroke-dasharray="{{ round((float) $item['arc'], 3) }} {{ round(100 - (float) $item['arc'], 3) }}"
                                stroke-dashoffset="-{{ round((float) $item['awal'], 3) }}"
                            ><title>{{ $item['label'] }}: {{ number_format($item['jumlah'], 0, ',', '.') }} data</title></circle>
                        @endforeach

                    </svg>

                    <div class="intram-donut-center">
                        <strong>
                            {{ number_format($totalPemda ?? 0, 0, ',', '.') }}
                        </strong>
                        <span>Total Data</span>
                    </div>

                </div>

                <div class="intram-legend">

                    @foreach ($donat as $item)
                        <div class="intram-legend-item">

                            <span
                                class="intram-legend-dot"
                                style="background-color: {{ $item['warna'] }}"
                            ></span>

                            <span class="intram-legend-label">
                                {{ $item['label'] }}
                            </span>

                            <strong class="intram-legend-percent">
                                {{ number_format($item['jumlah'], 0, ',', '.') }}
                                <small>· {{ number_format($item['persen'], 1, ',', '.') }}%</small>
                            </strong>

                        </div>
                    @endforeach

                </div>

            </div>

        </section>

    </div>

</section>


    <script>window.__IAS_HUBUNGAN__ = @json($hubungan);</script>
    <script src="{{ asset('js/dashboard-konektivitas.js') }}"></script>

</div>

@endsection
