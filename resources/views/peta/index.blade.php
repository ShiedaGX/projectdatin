@extends('layouts.app')

@section('title', 'Peta Konektivitas Regional')
@section('heading', 'Peta Konektivitas Regional')
@section('subheading', ($monitoringIntram ?? false) ? 'Monitoring Pengajuan Subsidi' : 'Pengajuan Verifikasi Final')

@section('content')

<style>
    .pk-shell {
        --pk-ink:#14243b;
        --pk-muted:#718198;
        --pk-border:#e3eaf2;
        --pk-blue:#2563eb;
        display:grid;
        grid-template-columns:326px minmax(0,1fr);
        height:min(820px,calc(100vh - 145px));
        min-height:660px;
        font-family:Inter,'Plus Jakarta Sans','Barlow Semi Condensed',system-ui,sans-serif;
        border:1px solid #e0e8f1;
        border-radius:20px;
        overflow:hidden;
        background:#fff;
        box-shadow:0 14px 46px rgba(22,47,82,.09);
        position:relative;
    }

    /* =====================================================
       FULLSCREEN WORKSPACE
       ===================================================== */

    .pk-shell:fullscreen,
    .pk-shell.pk-fullscreen-fallback {
        width:100%;
        height:100%;
        height:100dvh;
        max-width:none;
        max-height:none;
        min-height:0;
        margin:0;
        padding:0;
        border:0;
        border-radius:0;
        box-shadow:none;
        background:#fff;
        grid-template-columns:326px minmax(0,1fr);
        grid-template-rows:minmax(0,1fr);
    }

    .pk-shell.pk-fullscreen-fallback {
        position:fixed;
        inset:0;
        z-index:2147483647;
    }

    .pk-shell.pk-sidebar-hidden {
        grid-template-columns:minmax(0,1fr);
    }

    .pk-shell.pk-sidebar-hidden .pk-panel {
        display:none;
    }

    .pk-shell:fullscreen .pk-canvas,
    .pk-shell.pk-fullscreen-fallback .pk-canvas {
        width:100%;
        height:100%;
        min-height:0;
    }

    .pk-shell:fullscreen .pk-panel,
    .pk-shell.pk-fullscreen-fallback .pk-panel {
        max-height:none;
        min-height:0;
    }

    .pk-map-tools {
        position:absolute;
        top:20px;
        right:17px;
        z-index:20;
        display:flex;
        align-items:center;
        gap:7px;
    }

    .pk-tool-button {
        display:inline-flex;
        align-items:center;
        justify-content:center;
        gap:7px;
        min-height:38px;
        padding:9px 12px;
        border:1px solid #dce6f0;
        border-radius:10px;
        background:rgba(255,255,255,.97);
        color:#334760;
        box-shadow:0 5px 18px rgba(20,55,88,.09);
        font:inherit;
        font-size:11px;
        font-weight:750;
        cursor:pointer;
        white-space:nowrap;
        transition:background .2s,color .2s;
    }

    .pk-tool-button:hover {
        background:#eff6ff;
        color:#2563eb;
    }

    .pk-tool-button:focus-visible {
        outline:2px solid #2563eb;
        outline-offset:2px;
    }

    .pk-tool-button svg {
        width:16px;
        height:16px;
        flex-shrink:0;
        fill:none;
        stroke:currentColor;
        stroke-width:1.8;
        stroke-linecap:round;
        stroke-linejoin:round;
    }

    .pk-tool-button[aria-pressed=true] {
        background:#183a5c;
        border-color:#183a5c;
        color:#fff;
    }

    .pk-panel {
        background:#fff;
        color:var(--pk-ink);
        overflow:auto;
        min-height:0;
        padding:0;
        scrollbar-width:thin;
        scrollbar-color:#d8e1ec transparent;
        border-right:1px solid var(--pk-border);
    }

    .pk-panel-head {
        padding:25px 23px 21px;
        background:linear-gradient(150deg,#10243e 0%,#1c4167 100%);
        color:#fff;
        position:relative;
        overflow:hidden;
    }

    .pk-panel-head:after {
        content:'';
        position:absolute;
        width:180px;
        height:180px;
        border-radius:50%;
        border:1px solid rgba(255,255,255,.09);
        right:-72px;
        top:-83px;
        box-shadow:0 0 0 35px rgba(255,255,255,.025),
                   0 0 0 70px rgba(255,255,255,.025);
        pointer-events:none;
    }

    .pk-eyebrow {
        font-size:10px;
        font-weight:800;
        letter-spacing:2px;
        color:#a9d3ff;
        text-transform:uppercase;
        display:flex;
        align-items:center;
        gap:8px;
        margin-bottom:12px;
    }

    .pk-eyebrow:before {
        content:'';
        width:7px;
        height:7px;
        background:#52d5b3;
        border-radius:50%;
        box-shadow:0 0 0 4px rgba(82,213,179,.15);
    }

    .pk-panel h2 {
        font-size:21px;
        line-height:1.25;
        font-weight:750;
        letter-spacing:-.5px;
        margin:0 0 10px;
        color:#fff;
    }

    .pk-panel-head p {
        font-size:12px;
        color:#c3d3e6;
        line-height:1.65;
        margin:0;
    }

    .pk-panel-head strong {
        color:#fff;
        font-weight:650;
    }

    .pk-panel-body {
        padding:22px 21px 26px;
    }

    .pk-section-title {
        font-size:10px;
        font-weight:800;
        letter-spacing:1.4px;
        text-transform:uppercase;
        color:#8b9bb0;
        margin:3px 0 15px;
        display:flex;
        align-items:center;
        gap:9px;
    }

    .pk-section-title:after {
        content:'';
        flex:1;
        height:1px;
        background:#e9eef4;
    }

    .pk-field {
        margin:0 0 17px;
    }

    .pk-field label {
        display:block;
        color:#334760;
        font-size:12px;
        margin-bottom:7px;
        font-weight:700;
    }

    .pk-field input,
    .pk-field select {
        display:block;
        width:100%;
        min-height:41px;
        padding:9px 12px;
        background:#f8fafc;
        color:#1d344f;
        border:1px solid #dfe7f0;
        border-radius:10px;
        font:inherit;
        font-size:12px;
        outline:none;
        box-sizing:border-box;
    }

    .pk-field select {
        padding-right:34px;
        font-weight:550;
        cursor:pointer;
        transition:border-color .18s,box-shadow .18s;
    }

    .pk-field select:hover {
        border-color:#afc4dc;
        background:#fff;
    }

    .pk-field input:focus,
    .pk-field select:focus {
        border-color:#4c88df;
        box-shadow:0 0 0 3px rgba(37,99,235,.11);
        background:#fff;
    }

    .pk-field select:disabled {
        opacity:.65;
        cursor:not-allowed;
    }

    .pk-search-results {
        max-height:220px;
        overflow-y:auto;
        border:1px solid #e0e8f1;
        border-radius:10px;
        margin-top:7px;
        background:#fff;
    }

    .pk-search-results[hidden] {
        display:none;
    }

    .pk-search-item {
        width:100%;
        display:block;
        text-align:left;
        border:0;
        border-bottom:1px solid #edf1f6;
        background:#fff;
        padding:10px 12px;
        color:#243950;
        cursor:pointer;
        font:inherit;
        font-size:12px;
    }

    .pk-search-item:last-child {
        border-bottom:0;
    }

    .pk-search-item:hover,
    .pk-search-item:focus-visible {
        background:#eff6ff;
    }

    .pk-search-item small {
        display:block;
        color:#7c8da1;
        margin-top:3px;
        font-size:10px;
    }

    .pk-search-hint {
        padding:10px 12px;
        color:#7c8da1;
        font-size:11px;
    }

    .pk-toggles {
        display:flex;
        gap:7px;
        flex-wrap:wrap;
    }

    .pk-toggle {
        border:1px solid #dce6f0;
        border-radius:9px;
        background:#f5f8fc;
        color:#263b54;
        padding:8px 10px;
        cursor:pointer;
        font:inherit;
        font-weight:650;
        font-size:11px;
        transition:background .2s,border-color .2s,opacity .2s,transform .2s;
    }

    .pk-toggle:hover {
        background:#eaf2fd;
        transform:translateY(-1px);
    }

    .pk-toggle[aria-pressed=false] {
        opacity:.45;
        background:#fff;
    }

    .pk-reset-filter {
        width:100%;
        padding:11px 14px;
        border:1px solid #dce6f0;
        border-radius:10px;
        background:#f5f8fc;
        color:#334760;
        font:inherit;
        font-size:12px;
        font-weight:700;
        cursor:pointer;
        transition:background .2s,border-color .2s;
    }

    .pk-reset-filter:hover {
        background:#eaf2fd;
        border-color:#a9c5e7;
    }

    .pk-summary {
        margin:21px 0 15px;
        padding:14px 15px;
        background:#eff6ff;
        border:1px solid #d9e8fc;
        border-radius:12px;
        font-size:12px;
        color:#315579;
        line-height:1.65;
        font-weight:650;
    }

    .pk-stat-grid {
        display:grid;
        grid-template-columns:1fr 1fr;
        gap:8px;
    }

    .pk-stat {
        background:#fff;
        border:1px solid #d9e8fc;
        border-radius:9px;
        padding:10px;
        min-width:0;
    }

    .pk-stat span {
        display:block;
        font-size:10px;
        font-weight:500;
        color:#718198;
        line-height:1.5;
    }

    .pk-stat strong {
        display:block;
        font-size:23px;
        color:#183a5c;
        margin-top:4px;
        letter-spacing:-.5px;
        font-variant-numeric:tabular-nums;
    }

    .pk-potensi {
        border-top:1px solid #d9e8fc;
        margin-top:12px;
        padding-top:12px;
    }

    .pk-potensi-list {
        max-height:230px;
        overflow:auto;
        margin-top:8px;
        scrollbar-width:thin;
    }

    .pk-potensi-row {
        display:flex;
        justify-content:space-between;
        align-items:flex-start;
        gap:10px;
        padding:8px 0;
        border-bottom:1px solid #dce7f4;
        font-size:11px;
    }

    .pk-potensi-row span {
        overflow-wrap:anywhere;
    }

    .pk-potensi-row strong {
        text-align:right;
        flex-shrink:0;
    }

    .pk-summary-note {
        font-size:10px;
        font-weight:400;
        margin-top:9px;
        color:#718198;
        line-height:1.5;
    }

    .pk-summary-warning {
        font-size:10px;
        color:#946522;
        margin-top:9px;
        font-weight:600;
    }

    .pk-detail {
        background:#fff;
        color:#1b3049;
        border:1px solid #e2e9f2;
        border-radius:12px;
        padding:16px;
        line-height:1.5;
        font-size:12px;
        box-shadow:0 3px 13px rgba(19,49,83,.035);
        overflow-wrap:anywhere;
    }

    .pk-detail h3 {
        font-size:15px;
        line-height:1.4;
        font-weight:750;
        margin:0 0 8px;
        letter-spacing:-.2px;
    }

    .pk-detail p {
        color:#687c95;
        margin:7px 0;
        line-height:1.55;
    }

    .pk-detail table {
        width:100%;
        border-collapse:collapse;
        margin-top:10px;
    }

    .pk-detail th,
    .pk-detail td {
        text-align:left;
        vertical-align:top;
        border-bottom:1px solid #e7edf5;
        padding:9px 3px;
        font-size:11px;
    }

    .pk-detail th {
        color:#687c95;
        font-weight:700;
    }

    .pk-detail .pk-muted {
        color:#8392a4;
        font-size:10px;
        margin-top:3px;
    }

    .pk-direction {
        margin-top:14px;
        padding:11px;
        border-radius:9px;
        font-size:11px;
        line-height:1.6;
    }

    .pk-direction strong {
        display:block;
        font-size:12px;
        margin-bottom:3px;
    }

    .pk-direction-out {
        background:#eff6ff;
        color:#315579;
        border:1px solid #d9e8fc;
    }

    .pk-direction-in {
        background:#ecfdf5;
        color:#166534;
        border:1px solid #d1fae5;
    }

    .pk-related-region {
        margin-top:14px;
        padding-top:14px;
        border-top:1px solid #e7edf5;
    }

    .pk-related-region h4 {
        font-size:13px;
        margin:0 0 5px;
        color:#243950;
    }

    .pk-report-card {
        margin-top:10px;
        padding:11px;
        background:#f8fafc;
        border:1px solid #e7edf5;
        border-radius:9px;
    }

    .pk-report-number {
        font-size:10px;
        color:#718198;
        font-weight:750;
        text-transform:uppercase;
        letter-spacing:.5px;
    }

    .pk-report-focus {
        display:block;
        width:100%;
        padding:8px 10px;
        margin-top:12px;
        border:1px solid #d9e5f2;
        border-radius:7px;
        background:#fff;
        color:#315579;
        font:inherit;
        font-size:10px;
        font-weight:700;
        cursor:pointer;
    }

    .pk-report-focus:hover {
        background:#eff6ff;
    }

    .pk-canvas {
        background:radial-gradient(
            ellipse at 50% 42%,
            #e6f5fa 0%,
            #d8ebf5 64%,
            #cfe5f2 100%
        );
        position:relative;
        overflow:hidden;
        min-width:0;
        min-height:0;
    }

    #pk-map {
        width:100%;
        height:100%;
        display:block;
        cursor:grab;
        touch-action:none;
    }

    #pk-map:active {
        cursor:grabbing;
    }

    .pk-land {
        fill:#f6f2e6;
        stroke:#bdcfc6;
        stroke-width:.75;
        vector-effect:non-scaling-stroke;
        transition:fill .18s;
    }

    .pk-land:hover {
        fill:#f9f5e9;
    }

    .pk-line {
        fill:none;
        stroke-opacity:.16;
        stroke-width:1;
        vector-effect:non-scaling-stroke;
        stroke-linecap:round;
        cursor:pointer;
        transition:stroke-opacity .22s,stroke-width .22s;
    }

    .pk-line.pk-dimmed {
        stroke-opacity:.04;
        stroke-width:1;
    }

    .pk-line.pk-selected {
        stroke-opacity:.9;
        stroke-width:2;
    }

    .pk-line:hover {
        stroke-opacity:.9;
        stroke-width:2;
    }

    .pk-point {
        stroke:#fff;
        stroke-width:1.7;
        vector-effect:non-scaling-stroke;
        cursor:pointer;
        filter:drop-shadow(0 1px 2px rgba(23,42,65,.32));
    }

    .pk-point:hover {
        stroke-width:2.5;
    }

    .pk-city-dot {
        fill:#52677a;
        stroke:#fff;
        stroke-width:1.2;
        vector-effect:non-scaling-stroke;
        pointer-events:none;
    }

    .pk-city-label {
        fill:#405268;
        font-size:10px;
        font-weight:650;
        paint-order:stroke;
        stroke:#f6f2e6;
        stroke-width:3px;
        stroke-linejoin:round;
        pointer-events:none;
    }

    .pk-city-label.pk-city-major {
        font-size:12px;
        font-weight:800;
        fill:#20334a;
    }

    .pk-water-label {
        fill:#4386aa;
        font-size:11px;
        font-weight:650;
        font-style:italic;
        letter-spacing:.5px;
        text-anchor:middle;
        paint-order:stroke;
        stroke:#dcecf6;
        stroke-width:3px;
        stroke-linejoin:round;
        pointer-events:none;
    }

    .pk-water-label.pk-water-ocean {
        font-size:13px;
        letter-spacing:1.4px;
        fill:#2b759e;
    }

    .pk-water-label.pk-water-strait {
        font-size:9px;
        letter-spacing:0;
        fill:#5594b4;
    }

    .pk-map-header {
        position:absolute;
        left:22px;
        top:20px;
        z-index:5;
        pointer-events:none;
        background:rgba(255,255,255,.93);
        border:1px solid rgba(222,233,243,.9);
        box-shadow:0 7px 25px rgba(33,66,101,.08);
        border-radius:13px;
        padding:12px 16px;
        backdrop-filter:blur(10px);
        max-width:calc(100% - 44px);
    }

    .pk-map-header strong {
        display:block;
        color:#1b344d;
        font-size:13px;
        letter-spacing:-.1px;
    }

    .pk-map-header span {
        display:block;
        margin-top:4px;
        color:#8193a7;
        font-size:10px;
        font-weight:550;
    }

    .pk-legend {
        position:absolute;
        left:18px;
        right:76px;
        bottom:17px;
        display:flex;
        flex-direction:column;
        align-items:flex-start;
        gap:8px;
        background:rgba(255,255,255,.95);
        color:#243950;
        border:1px solid rgba(221,231,242,.9);
        border-radius:13px;
        padding:13px 17px;
        font-size:10px;
        line-height:1.5;
        box-shadow:0 9px 30px rgba(35,68,100,.10);
        backdrop-filter:blur(10px);
        z-index:10;
    }

    .pk-legend-row {
        display:flex;
        flex-wrap:wrap;
        align-items:center;
        column-gap:15px;
        row-gap:7px;
        width:100%;
    }

    .pk-legend-heading {
        font-size:10px;
        font-weight:800;
        min-width:115px;
        white-space:nowrap;
        color:#52667d;
    }

    .pk-legend-item {
        display:inline-flex;
        align-items:center;
        gap:6px;
        white-space:nowrap;
        color:#4d6178;
        font-weight:600;
    }

    .pk-dot {
        display:inline-block;
        width:9px;
        height:9px;
        border-radius:50%;
        flex-shrink:0;
        margin:0;
        box-shadow:0 0 0 2px rgba(0,0,0,.035);
    }

    .pk-line-legend {
        display:inline-block;
        width:20px;
        height:0;
        border-top:3px solid;
        border-radius:3px;
        flex-shrink:0;
        margin:0;
    }

    .pk-legend-note {
        width:100%;
        padding-top:8px;
        border-top:1px solid #e9eef4;
        color:#8795a7;
        font-size:10px;
        line-height:1.5;
    }

    .pk-zoom {
        position:absolute;
        right:17px;
        bottom:17px;
        display:flex;
        flex-direction:column;
        gap:5px;
        z-index:11;
        background:rgba(255,255,255,.95);
        border:1px solid #e1e9f2;
        border-radius:12px;
        padding:5px;
        box-shadow:0 8px 22px rgba(34,66,98,.12);
    }

    .pk-zoom button {
        width:35px;
        height:35px;
        border:0;
        background:transparent;
        color:#38536d;
        border-radius:8px;
        cursor:pointer;
        font-size:20px;
        font-weight:500;
        transition:background .2s,color .2s;
    }

    .pk-zoom button:hover {
        background:#e9f2ff;
        color:#1d64bb;
    }

    .pk-zoom button:focus-visible {
        outline:2px solid #3b82f6;
        outline-offset:1px;
    }

    .pk-empty {
        position:absolute;
        top:110px;
        left:22px;
        right:22px;
        background:#fff8e9;
        color:#785a22;
        border:1px solid #f2dfae;
        padding:13px 15px;
        border-radius:10px;
        font-size:12px;
        display:none;
        z-index:8;
        box-shadow:0 4px 16px rgba(0,0,0,.05);
    }

    /* Legenda lebih ringkas pada fullscreen */

    .pk-shell:fullscreen .pk-legend,
    .pk-shell.pk-fullscreen-fallback .pk-legend {
        right:auto;
        max-width:calc(100% - 100px);
        width:max-content;
    }

    @media(max-width:1200px) {
        .pk-tool-text {
            display:none;
        }

        .pk-tool-button {
            width:38px;
            padding:9px;
        }

        .pk-map-header {
            max-width:calc(100% - 130px);
        }
    }

    @media(max-width:1050px) {
        .pk-shell {
            grid-template-columns:292px minmax(0,1fr);
        }

        .pk-legend {
            right:69px;
        }
    }

    @media(max-width:850px) {
        .pk-shell {
            grid-template-columns:1fr;
            height:auto;
            min-height:0;
            border-radius:15px;
        }

        .pk-panel {
            max-height:440px;
            border-right:0;
            border-bottom:1px solid #e5edf5;
        }

        .pk-panel-head {
            padding:21px;
        }

        .pk-panel-body {
            padding:19px 21px;
        }

        .pk-canvas {
            height:65vh;
            min-height:460px;
        }

        .pk-legend {
            left:10px;
            right:60px;
            bottom:10px;
            padding:10px 12px;
            max-height:170px;
            overflow-y:auto;
        }

        .pk-legend-row {
            column-gap:10px;
            row-gap:6px;
        }

        .pk-legend-heading {
            min-width:100%;
        }

        .pk-map-header {
            left:12px;
            top:12px;
        }

        .pk-map-tools {
            right:12px;
            top:12px;
        }

        .pk-zoom {
            right:10px;
            bottom:10px;
        }

        .pk-shell:fullscreen,
        .pk-shell.pk-fullscreen-fallback {
            grid-template-columns:minmax(0,1fr);
        }

        .pk-shell:fullscreen .pk-panel,
        .pk-shell.pk-fullscreen-fallback .pk-panel {
            position:absolute;
            left:0;
            top:0;
            bottom:0;
            width:min(326px,78%);
            max-height:100%;
            z-index:30;
            box-shadow:10px 0 35px rgba(20,36,59,.18);
        }

        .pk-shell:fullscreen .pk-canvas,
        .pk-shell.pk-fullscreen-fallback .pk-canvas {
            height:100%;
            min-height:0;
        }
    }

    @media(max-width:520px) {
        .pk-map-header {
            padding:9px 12px;
        }

        .pk-map-header strong {
            font-size:11px;
        }

        .pk-map-header span {
            display:none;
        }

        .pk-legend {
            font-size:9px;
        }

        .pk-legend-item {
            white-space:normal;
        }
    }

/* IAS COMMODITY DISTRIBUTION SEARCH */

.pk-search-results {
    max-height: 285px;
    scrollbar-width: thin;
    scrollbar-color: #d4dfe8 transparent;
}

.pk-search-category {
    padding: 9px 12px;
    background: #f1f5f9;

    color: #64748b;

    font-size: 10px;
    font-weight: 700;
    letter-spacing: .4px;
    text-transform: uppercase;

    border-bottom: 1px solid #e2e8f0;
}

.pk-search-item {
    padding: 12px;
    line-height: 1.55;
}

.pk-search-item > strong {
    display: block;
    font-size: 12px;
    font-weight: 650;
    color: #243950;
}

.pk-search-item small {
    font-size: 10px;
    line-height: 1.65;
}

.pk-search-item.pk-search-commodity {
    background: #f6fbfa;
    border-left: 3px solid #0d9488;
}

.pk-search-item.pk-search-commodity > strong {
    color: #087f83;
}

.pk-search-item.pk-search-commodity:hover,
.pk-search-item.pk-search-commodity:focus-visible {
    background: #e7f5f2;
}

.pk-search-item.pk-search-report {
    border-left: 3px solid #4279b7;
}

/* Seluruh garis hasil pencarian terlihat jelas */

.pk-line.pk-distribution-line {
    stroke-opacity: .85;
    stroke-width: 1.8;
}

.pk-line.pk-distribution-line:hover {
    stroke-opacity: 1;
    stroke-width: 2.6;
}

/* Ringkasan distribusi */

.pk-distribution-summary {
    margin-bottom: 14px;
    padding-bottom: 14px;
    border-bottom: 1px solid #d9e8fc;
}

.pk-distribution-kicker {
    margin-bottom: 6px;

    color: #087f83;

    font-size: 10px;
    font-weight: 750;
    letter-spacing: .6px;
    text-transform: uppercase;
}

.pk-distribution-name {
    display: block;

    font-size: 19px;
    font-weight: 700;
    color: #183a5c;

    overflow-wrap: anywhere;
}

.pk-distribution-summary p {
    margin: 6px 0 12px;

    color: #64748b;
    font-weight: 400;
    font-size: 11px;
    line-height: 1.6;
}

.pk-distribution-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 7px;
}

.pk-distribution-grid > div {
    min-width: 0;
    padding: 9px;

    background: #fff;
    border: 1px solid #dce5ee;
    border-radius: 7px;
}

.pk-distribution-grid span {
    display: block;

    color: #64748b;
    font-size: 10px;
    line-height: 1.5;
    font-weight: 500;
}

.pk-distribution-grid strong {
    display: block;
    margin-top: 5px;

    color: #183a5c;
    font-size: 20px;
    font-weight: 700;
}

.pk-distribution-reset {
    display: block;
    width: 100%;

    margin-top: 12px;
    padding: 9px 12px;

    background: #fff;
    border: 1px solid #c6dedb;
    border-radius: 7px;

    color: #087f83;
    font: inherit;
    font-size: 11px;
    font-weight: 600;

    cursor: pointer;
}

.pk-distribution-reset:hover {
    background: #e7f5f2;
}

.pk-distribution-reset:focus-visible {
    outline: 2px solid #087f83;
    outline-offset: 2px;
}

/* Hindari ringkasan statistik ganda */

.pk-summary:has(.pk-distribution-summary) > .pk-stat-grid {
    display: none;
}


/* IAS EXTERNAL COMMODITY OVERVIEW */

.pk-external-overview {
    margin: 0 0 18px;
    padding: 22px;

    background: #fff;
    border: 1px solid #dce5ee;
    border-radius: 13px;
    box-shadow: 0 2px 8px rgba(15,35,65,.025);
}

.pk-overview-header,
.pk-commodity-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
}

.pk-overview-header {
    margin-bottom: 18px;
}

.pk-overview-header h2 {
    margin: 0 0 6px;
    font-size: 19px;
    font-weight: 700;
    color: #18324f;
}

.pk-overview-header p,
.pk-commodity-header p {
    margin: 0;
    font-size: 12px;
    line-height: 1.65;
    color: #64748b;
}

.pk-overview-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 40px;
    height: 40px;
    flex: 0 0 40px;
    border-radius: 9px;
    background: #e7f5f3;
    color: #087f83;
}

/* Statistik konektivitas */

.pk-external-overview .pk-summary {
    margin: 0;
    padding: 0;

    background: transparent;
    border: 0;
    border-radius: 0;

    font-weight: 400;
}

.pk-external-overview .pk-stat-grid {
    display: grid;
    grid-template-columns: repeat(4,minmax(0,1fr));
    gap: 12px;
}

.pk-external-overview .pk-stat {
    padding: 15px;
    background: #f6f8fa;
    border: 1px solid #dce5ee;
    border-radius: 9px;
}

.pk-stat-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
}

.pk-external-overview .pk-stat-top > span:first-child {
    font-size: 11px;
    font-weight: 600;
    color: #64748b;
}

.pk-external-overview .pk-stat-icon {
    display: flex;
    justify-content: center;
    align-items: center;
    width: 31px;
    height: 31px;
    flex: 0 0 31px;
    background: #e5f3f1;
    color: #087f83;
    border-radius: 7px;
}

.pk-external-overview .pk-stat > strong {
    margin: 10px 0 7px;
    font-size: 29px;
    line-height: 1.2;
    color: #18324f;
}

.pk-external-overview .pk-stat > small {
    display: block;
    color: #718198;
    font-size: 10px;
    line-height: 1.6;
}

/* Katalog komoditas */

.pk-commodity-section {
    padding-top: 20px;
    margin-top: 21px;
    border-top: 1px solid #e2e8f0;
}

.pk-commodity-header {
    margin-bottom: 15px;
}

.pk-commodity-header h3 {
    margin: 0 0 6px;
    color: #18324f;
    font-size: 15px;
    font-weight: 700;
}

.pk-catalog-toolbar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    margin-bottom: 13px;
}

.pk-catalog-search {
    display: flex;
    align-items: center;
    gap: 8px;

    width: 290px;
    max-width: 100%;

    padding: 0 11px;
    background: #fff;
    border: 1px solid #d5dfeb;
    border-radius: 7px;

    color: #64748b;
}

.pk-catalog-search:focus-within {
    border-color: #0d9488;
    box-shadow: 0 0 0 3px rgba(13,148,136,.08);
}

.pk-catalog-search input {
    width: 100%;
    min-width: 0;
    min-height: 36px;
    border: 0;
    outline: none;
    background: transparent;
    font: inherit;
    font-size: 12px;
    box-shadow: none;
}

#pk-catalog-count {
    font-size: 11px;
    color: #64748b;
}

.pk-commodity-grid {
    display: grid;
    grid-template-columns: repeat(3,minmax(0,1fr));
    gap: 10px;
}

.pk-commodity-card {
    display: flex;
    flex-direction: column;

    min-width: 0;
    min-height: 100px;

    gap: 8px;
    padding: 14px 15px;

    border: 1px solid #dce5ee;
    border-radius: 8px;
    background: #fff;

    text-align: left;
    font: inherit;
    cursor: pointer;
    color: #18324f;

    transition: background .15s,border-color .15s;
}

.pk-commodity-card:hover {
    background: #f5fbfa;
    border-color: #82c5bc;
}

.pk-commodity-card.is-active {
    background: #edf8f5;
    border-color: #0d9488;
    box-shadow: inset 3px 0 0 #0d9488;
}

.pk-card-top {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 8px;
}

.pk-card-name {
    font-size: 13px;
    font-weight: 650;
    text-transform: capitalize;
    overflow-wrap: anywhere;
}

.pk-card-top svg {
    color: #087f83;
    flex-shrink: 0;
}

.pk-card-amount {
    display: flex;
    flex-wrap: wrap;
    gap: 5px 8px;
    align-items: center;
}

.pk-card-unit {
    display: inline-block;
    background: #edf5f4;
    color: #087f83;
    border-radius: 5px;
    padding: 4px 7px;
    font-size: 11px;
    line-height: 1.5;
}

.pk-card-amount small {
    color: #8290a3;
    font-size: 11px;
}

.pk-card-meta {
    margin-top: auto;
    font-size: 10px;
    color: #64748b;
}

.pk-card-warning {
    font-size: 10px;
    color: #946522;
}

.pk-catalog-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 18px;
    margin-top: 14px;
}

.pk-catalog-footer p {
    margin: 0;
    font-size: 10px;
    color: #718198;
    line-height: 1.65;
}

.pk-catalog-more,
.pk-commodity-clear {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;

    padding: 9px 12px;
    background: #fff;
    border: 1px solid #d5e3e1;
    border-radius: 7px;

    color: #087f83;
    font: inherit;
    font-size: 11px;
    font-weight: 600;
    white-space: nowrap;
    cursor: pointer;
}

.pk-catalog-more:hover,
.pk-commodity-clear:hover {
    background: #eaf6f3;
}

.pk-catalog-empty {
    grid-column: 1 / -1;
    text-align: center;
    padding: 25px;
    background: #f5f7fa;
    border-radius: 8px;
    color: #64748b;
    font-size: 12px;
}

.pk-catalog-more[hidden],
.pk-commodity-clear[hidden] {
    display: none !important;
}

/* Ringkasan pencarian aktif */

.pk-external-overview .pk-distribution-summary {
    padding: 15px;
    margin: 0 0 15px;

    background: #f4f9f8;
    border: 1px solid #cfe7e2;
    border-radius: 9px;
}

.pk-external-overview .pk-distribution-grid {
    grid-template-columns: repeat(5,minmax(0,1fr));
    gap: 10px;
}

.pk-external-overview .pk-distribution-reset {
    width: auto;
}

.pk-commodity-card:focus-visible,
.pk-catalog-more:focus-visible,
.pk-commodity-clear:focus-visible {
    outline: 2px solid #087f83;
    outline-offset: 2px;
}

#pk-shell {
    scroll-margin-top: 95px;
}

@media(max-width:1100px) {

    .pk-external-overview .pk-stat-grid {
        grid-template-columns: repeat(2,minmax(0,1fr));
    }

    .pk-commodity-grid {
        grid-template-columns: repeat(2,minmax(0,1fr));
    }

}

@media(max-width:650px) {

    .pk-external-overview {
        padding: 15px;
    }

    .pk-external-overview .pk-stat {
        padding: 12px;
    }

    .pk-external-overview .pk-stat > strong {
        font-size: 25px;
    }

    .pk-commodity-header,
    .pk-catalog-toolbar,
    .pk-catalog-footer {
        align-items: flex-start;
        flex-direction: column;
    }

    .pk-catalog-search {
        width: 100%;
        box-sizing: border-box;
    }

    .pk-external-overview .pk-distribution-grid {
        grid-template-columns: repeat(2,minmax(0,1fr));
    }

}

@media(max-width:400px) {

    .pk-commodity-grid {
        grid-template-columns: 1fr;
    }

}

@media(prefers-reduced-motion:reduce) {

    .pk-commodity-card {
        transition: none;
    }

}


/* IAS COMPACT OVERVIEW LAYOUT */

.pk-external-overview {
    display: grid;
    grid-template-columns: minmax(0, .95fr) minmax(0, 1.15fr);
    grid-template-rows: auto minmax(0, 1fr);
    column-gap: 18px;
    row-gap: 13px;

    margin: 0 0 18px;
    padding: 0;

    border: 0;
    border-radius: 0;
    background: transparent;
    box-shadow: none;
}

/* ==========================================
   PANEL KIRI - RINGKASAN KONEKTIVITAS
   ========================================== */

.pk-external-overview .pk-overview-header {
    grid-column: 1;
    grid-row: 1;

    align-items: flex-start;

    margin: 0;
    padding: 17px 18px 0;

    background: #fff;
    border: 1px solid #dce5ee;
    border-bottom: 0;
    border-radius: 11px 11px 0 0;
}

.pk-external-overview .pk-overview-header h2 {
    font-size: 16px;
    margin: 0 0 5px;
    line-height: 1.4;
}

.pk-external-overview .pk-overview-header p {
    font-size: 11px;
    line-height: 1.6;
}

.pk-external-overview .pk-overview-icon {
    width: 33px;
    height: 33px;
    flex: 0 0 33px;
    border-radius: 7px;
}

.pk-external-overview .pk-overview-icon svg {
    width: 18px;
    height: 18px;
}

.pk-external-overview .pk-summary {
    grid-column: 1;
    grid-row: 2;

    min-width: 0;
    margin: -13px 0 0;
    padding: 15px 18px 18px;

    background: #fff;
    border: 1px solid #dce5ee;
    border-top: 0;
    border-radius: 0 0 11px 11px;
}

.pk-external-overview .pk-stat-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 10px;
}

.pk-external-overview .pk-stat {
    display: flex;
    flex-direction: column;
    min-width: 0;

    padding: 12px 13px;

    background: #f6f8fa;
    border: 1px solid #dce5ee;
    border-radius: 8px;
}

.pk-external-overview .pk-stat-top {
    align-items: center;
    gap: 6px;
}

.pk-external-overview .pk-stat-top > span:first-child {
    font-size: 11px;
    line-height: 1.5;
}

.pk-external-overview .pk-stat-icon {
    width: 27px;
    height: 27px;
    flex: 0 0 27px;
}

.pk-external-overview .pk-stat-icon svg {
    width: 16px;
    height: 16px;
}

.pk-external-overview .pk-stat > strong {
    font-size: 27px;
    margin: 8px 0 5px;
}

.pk-external-overview .pk-stat > small {
    margin-top: auto;
    font-size: 10px;
    line-height: 1.5;
}

/* ==========================================
   PANEL KANAN - FILTER KOMODITAS
   ========================================== */

.pk-external-overview .pk-commodity-section {
    grid-column: 2;
    grid-row: 1 / 3;

    display: flex;
    flex-direction: column;

    min-width: 0;
    min-height: 0;
    height: 100%;

    box-sizing: border-box;

    margin: 0;
    padding: 17px 18px;

    background: #fff;
    border: 1px solid #dce5ee;
    border-radius: 11px;
}

.pk-external-overview .pk-commodity-header {
    align-items: flex-start;
    margin: 0 0 11px;
    gap: 8px;
}

.pk-external-overview .pk-commodity-header h3 {
    font-size: 16px;
    margin: 0 0 5px;
    line-height: 1.4;
}

.pk-external-overview .pk-commodity-header p {
    font-size: 11px;
    line-height: 1.6;
}

.pk-external-overview .pk-catalog-toolbar {
    margin-bottom: 10px;
    gap: 10px;
}

.pk-external-overview .pk-catalog-search {
    width: min(230px, 65%);
}

.pk-external-overview .pk-catalog-search input {
    min-height: 32px;
    font-size: 11px;
}

#pk-catalog-count {
    font-size: 10px;
    white-space: nowrap;
}

/* ==========================================
   SCROLL INTERNAL KOMODITAS
   ========================================== */

.pk-external-overview .pk-commodity-grid {
    display: flex;
    flex-direction: column;

    flex: 1 1 0;

    min-height: 140px;
    max-height: 220px;
    min-width: 0;

    gap: 6px;
    padding: 1px 7px 1px 1px;

    overflow-y: auto;
    overflow-x: hidden;
    overscroll-behavior: contain;

    scrollbar-width: thin;
    scrollbar-color: #c5d3e0 transparent;
}

.pk-external-overview .pk-commodity-grid::-webkit-scrollbar {
    width: 5px;
}

.pk-external-overview .pk-commodity-grid::-webkit-scrollbar-thumb {
    background: #c5d3e0;
    border-radius: 10px;
}

/* Komoditas berbentuk baris ringkas */

.pk-external-overview .pk-commodity-card {
    display: grid;
    grid-template-columns: minmax(0, 1fr) auto 16px;
    grid-template-rows: auto auto;

    align-items: center;
    flex: 0 0 auto;

    width: 100%;
    min-height: 62px;
    box-sizing: border-box;

    padding: 10px 11px;
    gap: 5px 9px;
    border-radius: 7px;
}

.pk-external-overview .pk-card-top {
    display: contents;
}

.pk-external-overview .pk-card-name {
    grid-column: 1;
    grid-row: 1;

    font-size: 12px;
    font-weight: 650;
    line-height: 1.5;

    overflow-wrap: anywhere;
}

.pk-external-overview .pk-card-top svg {
    grid-column: 3;
    grid-row: 1 / 3;

    width: 14px;
    height: 14px;
    align-self: center;
}

.pk-external-overview .pk-card-amount {
    grid-column: 2;
    grid-row: 1 / 3;

    justify-content: flex-end;
    max-width: 185px;
    gap: 4px;
}

.pk-external-overview .pk-card-unit {
    padding: 3px 6px;
    font-size: 10px;
    white-space: nowrap;
}

.pk-external-overview .pk-card-meta {
    grid-column: 1;
    grid-row: 2;

    margin: 0;
    font-size: 10px;
    line-height: 1.5;
}

.pk-external-overview .pk-card-warning {
    grid-column: 1 / -1;
    grid-row: 3;

    font-size: 10px;
    line-height: 1.5;
}

.pk-external-overview .pk-commodity-card.is-active {
    border-color: #0d9488;
    background: #edf8f5;
}

/* ==========================================
   CATATAN DAN RESET
   ========================================== */

.pk-external-overview .pk-catalog-footer {
    flex-shrink: 0;
    margin-top: 9px;
}

.pk-external-overview .pk-catalog-footer p {
    font-size: 10px;
    line-height: 1.5;
}

.pk-external-overview .pk-catalog-more {
    display: none !important;
}

.pk-external-overview .pk-commodity-clear {
    padding: 6px 8px;
    font-size: 10px;
    white-space: nowrap;
}

/* ==========================================
   SAAT KOMODITAS / LAPORAN DIPILIH
   ========================================== */

.pk-external-overview .pk-distribution-summary {
    margin: 0;
    padding: 12px;

    background: #f4f9f8;
    border: 1px solid #d0e7e2;
    border-radius: 8px;
}

.pk-external-overview .pk-distribution-kicker {
    font-size: 10px;
    margin-bottom: 3px;
}

.pk-external-overview .pk-distribution-name {
    font-size: 18px;
    text-transform: capitalize;
}

.pk-external-overview .pk-distribution-summary p {
    font-size: 10px;
    margin: 5px 0 10px;
}

.pk-external-overview .pk-distribution-grid {
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 7px;
}

.pk-external-overview .pk-distribution-grid > div {
    padding: 8px;
}

.pk-external-overview .pk-distribution-grid strong {
    font-size: 20px;
}

.pk-external-overview .pk-distribution-reset {
    margin-top: 10px;
    padding: 7px 10px;
    font-size: 10px;
}

/* ==========================================
   RESPONSIVE
   ========================================== */

@media (max-width: 1100px) {

    .pk-external-overview {
        column-gap: 12px;
    }

    .pk-external-overview .pk-overview-header {
        padding: 14px 14px 0;
    }

    .pk-external-overview .pk-summary {
        padding: 14px;
    }

    .pk-external-overview .pk-commodity-section {
        padding: 14px;
    }

    .pk-external-overview .pk-card-amount {
        max-width: 120px;
    }

}

@media (max-width: 950px) {

    .pk-external-overview {
        grid-template-columns: minmax(0, 1fr);
        grid-template-rows: auto auto auto;
        gap: 13px;
    }

    .pk-external-overview .pk-overview-header {
        grid-column: 1;
        grid-row: 1;
    }

    .pk-external-overview .pk-summary {
        grid-column: 1;
        grid-row: 2;
    }

    .pk-external-overview .pk-commodity-section {
        grid-column: 1;
        grid-row: 3;
    }

    .pk-external-overview .pk-stat-grid {
        grid-template-columns: repeat(4, minmax(0, 1fr));
    }

    .pk-external-overview .pk-commodity-grid {
        flex: 0 1 auto;
        max-height: 235px;
    }

}

@media (max-width: 650px) {

    .pk-external-overview .pk-stat-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .pk-external-overview .pk-catalog-toolbar {
        flex-direction: row;
        align-items: center;
    }

    .pk-external-overview .pk-catalog-search {
        width: 60%;
    }

    .pk-external-overview .pk-commodity-card {
        grid-template-columns: minmax(0, 1fr) auto 14px;
    }

}


/* IAS MAP STACKING FIX */

/* Pisahkan lapisan peta dari topbar utama */

.pk-shell {
    position: relative;
    isolation: isolate;
    z-index: 0;
    overflow: hidden;
}

/* Seluruh elemen peta tetap berada di dalam canvas */

.pk-shell .pk-canvas {
    position: relative;
    isolation: isolate;
    overflow: hidden;
    min-width: 0;
}

/* Tombol mengikuti posisi canvas, bukan viewport */

.pk-shell .pk-map-tools {
    position: absolute;
    top: 20px;
    right: 17px;
    bottom: auto;
    left: auto;
    z-index: 20;
}

/* Pastikan topbar berada di atas peta */

.app .main .topbar {
    z-index: 100;
}

/* Pertahankan fullscreen native */

.pk-shell:fullscreen {
    z-index: auto;
    isolation: isolate;
}

/* Pertahankan fullscreen fallback */

.pk-shell.pk-fullscreen-fallback {
    position: fixed;
    inset: 0;
    z-index: 2147483647;
}

/* Penyesuaian layar kecil */

@media (max-width: 850px) {

    .pk-shell .pk-map-tools {
        top: 12px;
        right: 12px;
    }

}


/* IAS SLIM OVERVIEW FINAL */

.pk-external-overview {
    grid-template-columns: minmax(0, 1.1fr) minmax(0, 1fr);
    column-gap: 14px;
    row-gap: 10px;
    margin-bottom: 16px;
}

/* Header ringkasan */

.pk-external-overview .pk-overview-header {
    padding: 14px 15px 0;
}

.pk-external-overview .pk-overview-header h2 {
    font-size: 15px;
    margin-bottom: 4px;
}

.pk-external-overview .pk-overview-header p {
    font-size: 10px;
    line-height: 1.5;
}

.pk-external-overview .pk-summary {
    margin: -10px 0 0;
    padding: 12px 15px 15px;
}

/* Empat statistik utama dalam satu baris */

.pk-external-overview .pk-stat-grid {
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 7px;
}

.pk-external-overview .pk-stat {
    padding: 10px;
    gap: 3px;
}

.pk-external-overview .pk-stat-top {
    display: block;
}

.pk-external-overview .pk-stat-top > span:first-child {
    font-size: 10px;
    min-height: 30px;
    line-height: 1.5;
}

.pk-external-overview .pk-stat-icon {
    display: none;
}

.pk-external-overview .pk-stat > strong {
    font-size: 24px;
    margin: 4px 0;
}

.pk-external-overview .pk-stat > small {
    display: none;
}

/* Ringkasan komoditas aktif */

.pk-external-overview .pk-distribution-summary {
    position: relative;
    padding: 11px;
    margin: 0;
    background: #f5f9f8;
    border-radius: 8px;
}

.pk-external-overview .pk-distribution-kicker {
    font-size: 9px;
    letter-spacing: .3px;
    padding-right: 110px;
    margin-bottom: 4px;
}

.pk-external-overview .pk-distribution-name {
    font-size: 18px;
    padding-right: 110px;
    line-height: 1.4;
}

.pk-external-overview .pk-distribution-summary p {
    font-size: 10px;
    line-height: 1.5;
    margin: 5px 0 10px;
}

/* Lima statistik aktif dalam satu baris */

.pk-external-overview .pk-distribution-grid {
    display: grid;
    grid-template-columns: repeat(5, minmax(0, 1fr));
    gap: 6px;
}

.pk-external-overview .pk-distribution-grid > div {
    min-width: 0;
    padding: 8px 7px;
    border-radius: 6px;
}

.pk-external-overview .pk-distribution-grid span {
    font-size: 9px;
    line-height: 1.4;
    min-height: 26px;
}

.pk-external-overview .pk-distribution-grid strong {
    font-size: 20px;
    margin-top: 3px;
}

/* Tombol reset di kanan atas */

.pk-external-overview .pk-distribution-reset {
    position: absolute;
    top: 10px;
    right: 10px;

    width: auto;
    max-width: 105px;

    margin: 0;
    padding: 6px 8px;

    font-size: 9px;
    line-height: 1.4;
}

/* Panel komoditas */

.pk-external-overview .pk-commodity-section {
    padding: 14px 15px;
}

.pk-external-overview .pk-commodity-header {
    margin-bottom: 9px;
}

.pk-external-overview .pk-commodity-header h3 {
    font-size: 15px;
    margin-bottom: 4px;
}

.pk-external-overview .pk-commodity-header p {
    font-size: 10px;
}

.pk-external-overview .pk-catalog-toolbar {
    margin-bottom: 8px;
}

.pk-external-overview .pk-catalog-search input {
    min-height: 30px;
}

/* Daftar komoditas lebih pendek */

.pk-external-overview .pk-commodity-grid {
    flex: 1 1 0;
    min-height: 100px;
    max-height: 125px;
    gap: 5px;
    overflow-y: auto;
}

.pk-external-overview .pk-commodity-card {
    min-height: 46px;
    padding: 7px 9px;
    gap: 3px 8px;
}

.pk-external-overview .pk-card-name {
    font-size: 11px;
}

.pk-external-overview .pk-card-meta {
    font-size: 9px;
}

.pk-external-overview .pk-card-unit {
    padding: 2px 5px;
    font-size: 10px;
}

.pk-external-overview .pk-card-warning {
    font-size: 9px;
}

.pk-external-overview .pk-catalog-footer {
    margin-top: 7px;
}

.pk-external-overview .pk-catalog-footer p {
    font-size: 9px;
    line-height: 1.5;
}

/* Responsive */

@media (max-width: 1050px) {

    .pk-external-overview {
        grid-template-columns: minmax(0, 1fr);
        grid-template-rows: auto auto auto;
        gap: 10px;
    }

    .pk-external-overview .pk-overview-header {
        grid-column: 1;
        grid-row: 1;
    }

    .pk-external-overview .pk-summary {
        grid-column: 1;
        grid-row: 2;
    }

    .pk-external-overview .pk-commodity-section {
        grid-column: 1;
        grid-row: 3;
    }
}

@media (max-width: 550px) {

    .pk-external-overview .pk-stat-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .pk-external-overview .pk-distribution-grid {
        grid-template-columns: repeat(3, minmax(0, 1fr));
    }

    .pk-external-overview .pk-card-amount {
        max-width: 130px;
    }
}


/* IAS MAP FIRST LAYOUT */

/* Peta sebagai konten utama */

.pk-shell {
    margin-top: 0;
    margin-bottom: 0;
}

/* Ringkasan sebagai informasi pendukung */

.pk-external-overview {
    margin-top: 18px;
    margin-bottom: 0;

    grid-template-columns:
        minmax(0, 1.1fr)
        minmax(0, 1fr);

    column-gap: 14px;
}

/* Pencarian sudah tersedia pada sidebar peta.
   Elemen tetap dipertahankan untuk kompatibilitas JS. */

.pk-external-overview .pk-catalog-search {
    display: none !important;
}

.pk-external-overview .pk-catalog-toolbar {
    justify-content: flex-end;
    margin-bottom: 8px;
}

.pk-external-overview .pk-commodity-header {
    margin-bottom: 7px;
}

.pk-external-overview .pk-commodity-grid {
    min-height: 110px;
    max-height: 150px;

    overflow-y: auto;
    overflow-x: hidden;

    scrollbar-width: thin;
    overscroll-behavior: contain;
}

/* Ringkasan statistik tetap horizontal */

.pk-external-overview .pk-stat-grid {
    grid-template-columns:
        repeat(4, minmax(0, 1fr));
}

.pk-external-overview .pk-distribution-grid {
    grid-template-columns:
        repeat(5, minmax(0, 1fr));
}

/* Penyesuaian layar kecil */

@media (max-width: 1050px) {

    .pk-external-overview {
        grid-template-columns: minmax(0, 1fr);
    }

}

@media (max-width: 550px) {

    .pk-external-overview .pk-stat-grid {
        grid-template-columns:
            repeat(2, minmax(0, 1fr));
    }

    .pk-external-overview .pk-distribution-grid {
        grid-template-columns:
            repeat(3, minmax(0, 1fr));
    }

}


/* IAS COMMODITY ROUTE DETAIL */

.pk-detail {
    margin-top: 14px;
}

.pk-dist-heading {
    margin: 14px 0 12px;
    padding-left: 10px;
    border-left: 3px solid #0d9488;
}

.pk-dist-heading small {
    display: block;
    color: #718198;
    font-size: 10px;
}

.pk-dist-heading strong {
    display: block;
    margin-top: 4px;
    color: #087f83;
    font-size: 19px;
    text-transform: capitalize;
    overflow-wrap: anywhere;
}

.pk-dist-stats {
    display: grid;
    grid-template-columns: repeat(2,minmax(0,1fr));
    gap: 8px;
}

.pk-dist-stats > div {
    padding: 11px;
    background: #f4f7fa;
    border: 1px solid #e0e7ef;
    border-radius: 7px;
}

.pk-dist-stats span {
    display: block;
    font-size: 10px;
    color: #64748b;
}

.pk-dist-stats strong {
    display: block;
    margin-top: 5px;
    color: #183a5c;
    font-size: 23px;
    line-height: 1.2;
}

.pk-dist-list-title {
    display: flex;
    justify-content: space-between;
    flex-wrap: wrap;
    align-items: center;
    gap: 5px;
    margin: 16px 0 10px;
    padding-top: 13px;
    border-top: 1px solid #e2e8f0;
}

.pk-dist-list-title > span {
    font-size: 11px;
    font-weight: 700;
    color: #334760;
}

.pk-dist-list-title > small {
    font-size: 9px;
    color: #64748b;
}

.pk-dist-list {
    display: flex;
    flex-direction: column;
    gap: 9px;
    max-height: 400px;
    padding: 1px 5px 1px 1px;
    overflow-y: auto;
    overflow-x: hidden;
    scrollbar-width: thin;
    scrollbar-color: #ccd8e4 transparent;
    overscroll-behavior: contain;
}

.pk-dist-card {
    flex-shrink: 0;
    min-width: 0;
    padding: 12px;
    border: 1px solid #dce5ee;
    border-radius: 8px;
    background: #fff;
}

.pk-dist-route {
    position: relative;
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.pk-dist-route::before {
    content: '';
    position: absolute;
    top: 13px;
    bottom: 23px;
    left: 4px;
    border-left: 1px dashed #aab9c9;
}

.pk-dist-location {
    position: relative;
    display: flex;
    align-items: flex-start;
    gap: 10px;
}

.pk-dist-location > div {
    min-width: 0;
}

.pk-dist-location small {
    display: block;
    margin-bottom: 2px;
    font-size: 9px;
    color: #718198;
}

.pk-dist-location strong {
    display: block;
    color: #18324f;
    font-size: 12px;
    font-weight: 650;
    line-height: 1.5;
    overflow-wrap: anywhere;
}

.pk-dist-dot {
    position: relative;
    width: 9px;
    height: 9px;
    flex: 0 0 9px;
    margin-top: 6px;
    background: #0d9488;
    border-radius: 50%;
}

.pk-dist-dot.destination {
    background: #fff;
    border: 2px solid #183a5c;
    box-sizing: border-box;
}

.pk-dist-meta {
    margin: 10px 0;
    color: #718198;
    font-size: 10px;
}

.pk-dist-amount {
    padding: 10px;
    background: #f0f8f6;
    border-radius: 6px;
}

.pk-dist-amount > small {
    display: block;
    margin-bottom: 6px;
    color: #547872;
    font-size: 10px;
}

.pk-dist-amount > div {
    display: flex;
    flex-wrap: wrap;
    gap: 5px 8px;
}

.pk-dist-unit {
    color: #087f83;
    font-size: 12px;
    white-space: nowrap;
}

.pk-dist-unit strong {
    font-size: 15px;
    font-weight: 700;
}

.pk-dist-moda-list {
    display: flex;
    flex-wrap: wrap;
    gap: 6px;
    margin-top: 10px;
}

.pk-dist-moda {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    padding: 4px 6px;
    background: #f5f7fa;
    border: 1px solid #e2e8f0;
    border-radius: 5px;
    color: #475569;
    font-size: 10px;
}

.pk-dist-warning,
.pk-dist-unavailable {
    color: #946522;
    font-size: 10px;
    line-height: 1.5;
}

.pk-dist-warning {
    margin-top: 8px;
}

.pk-dist-focus,
.pk-dist-back {
    display: flex;
    width: 100%;
    justify-content: center;
    align-items: center;
    gap: 6px;
    box-sizing: border-box;
    padding: 8px;
    border: 1px solid #d5e3e1;
    border-radius: 6px;
    background: #fff;
    color: #087f83;
    font: inherit;
    font-size: 10px;
    font-weight: 600;
    cursor: pointer;
}

.pk-dist-focus {
    margin-top: 12px;
}

.pk-dist-back {
    margin-bottom: 12px;
}

.pk-dist-focus:hover,
.pk-dist-back:hover {
    background: #edf8f5;
}

.pk-dist-focus:focus-visible,
.pk-dist-back:focus-visible {
    outline: 2px solid #087f83;
    outline-offset: 2px;
}

.pk-dist-note {
    margin-top: 12px;
    color: #718198;
    font-size: 10px;
    line-height: 1.65;
}

.pk-dist-empty {
    padding: 12px;
    text-align: center;
}


/* IAS CLASSIFICATION SINGLE ROW */

#pk-klas {
    display: flex;
    flex-wrap: nowrap;
    align-items: stretch;
    gap: 4px;
}

#pk-klas .pk-toggle {
    flex: 1 1 auto;
    min-width: 0;
    min-height: 33px;
    padding: 7px 5px;

    font-size: 10px;
    font-weight: 650;
    line-height: 1.4;
    white-space: nowrap;
    text-align: center;

    border-radius: 7px;
    box-sizing: border-box;
}

#pk-klas .pk-toggle:hover {
    transform: none;
}

@media (max-width: 380px) {
    #pk-klas .pk-toggle {
        font-size: 9px;
        padding: 7px 3px;
    }
}


/* IAS SECTOR SEARCH STYLE */

.pk-search-item.pk-search-sector {
    background: #f2f9f7;
    border-left: 3px solid #087f83;
}

.pk-search-item.pk-search-sector > strong {
    color: #087f83;
    font-weight: 700;
}

.pk-search-item.pk-search-sector:hover,
.pk-search-item.pk-search-sector:focus-visible {
    background: #e1f3ee;
}

.pk-search-item.pk-search-sector small {
    line-height: 1.6;
    overflow-wrap: anywhere;
}

.pk-field label[for="pk-search"] {
    line-height: 1.6;
}


/* IAS SECTOR DISTRIBUTION DETAIL */

.pk-dist-stats.pk-dist-stats-sector {
    grid-template-columns:
        repeat(3, minmax(0, 1fr));

    gap: 6px;
}

.pk-dist-stats-sector > div {
    padding: 9px 7px;
}

.pk-dist-stats-sector span {
    font-size: 9px;
    line-height: 1.5;
}

.pk-dist-stats-sector strong {
    font-size: 21px;
}

.pk-dist-heading strong {
    font-size: 17px;
    line-height: 1.45;
}

.pk-dist-amount > .pk-dist-commodity-list {
    display: flex;
    flex-direction: column;
    align-items: stretch;
    gap: 0;
}

.pk-dist-commodity-row {
    display: flex;
    flex-direction: column;

    gap: 5px;
    padding: 8px 0;

    border-bottom: 1px solid #dcebe7;
}

.pk-dist-commodity-row:first-child {
    padding-top: 3px;
}

.pk-dist-commodity-row:last-child {
    padding-bottom: 0;
    border-bottom: 0;
}

.pk-dist-commodity-name {
    color: #18324f;
    font-size: 12px;
    font-weight: 650;
    text-transform: capitalize;
    overflow-wrap: anywhere;
}

.pk-dist-commodity-values {
    display: flex;
    flex-wrap: wrap;
    gap: 5px;
}

.pk-dist-commodity-values .pk-dist-unit {
    display: inline-flex;
    align-items: baseline;
    gap: 4px;

    background: #e0f1ec;
    border-radius: 4px;
    padding: 4px 6px;

    font-size: 10px;
}

.pk-dist-commodity-values .pk-dist-unit strong {
    font-size: 13px;
}

.pk-dist-unknown-unit {
    display: block;
    color: #946522;
    font-size: 10px;
    line-height: 1.5;
}

.pk-dist-commodity-row .pk-dist-warning {
    margin-top: 1px;
}

.pk-dist-list {
    max-height: 440px;
    overscroll-behavior: contain;
}


/* IAS UNIFIED SEARCH STYLE */

.pk-search-results {
    max-height: 320px;
    overflow-y: auto;
    overflow-x: hidden;
    scrollbar-width: thin;
    overscroll-behavior: contain;
}

.pk-search-category {
    padding: 8px 11px;
    background: #f1f5f9;
    color: #64748b;
    font-size: 10px;
    font-weight: 700;
    letter-spacing: .3px;
    text-transform: uppercase;
}

.pk-search-item {
    padding: 10px 11px;
    line-height: 1.5;
    overflow-wrap: anywhere;
}

.pk-search-item.pk-search-commodity {
    border-left: 3px solid #0d9488;
    background: #f4faf8;
}

.pk-search-item.pk-search-sector {
    border-left: 3px solid #3979b7;
    background: #f4f8fc;
}

.pk-search-item.pk-search-report {
    border-left: 3px solid #8b5cf6;
}

.pk-search-item.pk-search-region {
    border-left: 3px solid #64748b;
}

.pk-search-item.pk-search-route {
    border-left: 3px solid #cbd5e1;
}

.pk-search-item:hover,
.pk-search-item:focus-visible {
    background: #eaf3f8;
}

.pk-search-item > strong {
    display: block;
    font-size: 12px;
    font-weight: 650;
}

.pk-search-item small {
    font-size: 10px;
    line-height: 1.6;
}


/* IAS REGIONAL NODE ANALYSIS */

.pk-node-analysis {
    background: #ffffff;
    border: 1px solid #dfe7ef;
    border-radius: 15px;
    margin-top: 16px;
    overflow: hidden;
    color: #18324f;
}

.pk-node-analysis-header {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 17px 19px;
    border-bottom: 1px solid #e8edf3;
}

.pk-node-analysis-icon {
    width: 40px;
    height: 40px;
    flex: 0 0 40px;
    display: grid;
    place-items: center;
    border-radius: 10px;
    background: #e8f5f2;
    color: #087f83;
}

.pk-node-analysis-heading {
    flex: 1;
    min-width: 0;
}

.pk-node-analysis-heading h3 {
    margin: 0 0 4px;
    font-size: 15px;
    font-weight: 750;
    line-height: 1.4;
    color: #18324f;
}

.pk-node-analysis-heading p {
    margin: 0;
    color: #71849a;
    font-size: 11px;
    line-height: 1.6;
}

.pk-node-analysis-count {
    font-size: 11px;
    color: #526b80;
    background: #f1f5f9;
    padding: 7px 10px;
    border-radius: 6px;
    white-space: nowrap;
    font-weight: 600;
}

.pk-node-analysis-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
}

.pk-node-panel {
    min-width: 0;
    padding: 18px 20px;
}

.pk-node-panel + .pk-node-panel {
    border-left: 1px solid #e8edf3;
}

.pk-node-panel-title {
    display: flex;
    align-items: center;
    gap: 8px;
    margin-bottom: 14px;
    font-size: 13px;
    font-weight: 750;
}

.pk-node-panel-title svg {
    flex-shrink: 0;
}

.pk-node-panel-title small {
    margin-left: auto;
    font-weight: 500;
    font-size: 10px;
    color: #8190a3;
}

.pk-node-panel.asal {
    --node-color: #0d9488;
    --node-tint: #f0f9f7;
}

.pk-node-panel.tujuan {
    --node-color: #3979b7;
    --node-tint: #f0f6fc;
}

.pk-node-panel-title svg {
    color: var(--node-color);
}

.pk-node-ranking {
    display: flex;
    flex-direction: column;
    gap: 4px;
}

.pk-node-row {
    width: 100%;
    display: grid;
    grid-template-columns: 25px minmax(0, 1fr) 17px;
    align-items: center;
    gap: 9px;
    padding: 10px 8px;
    text-align: left;
    background: transparent;
    border: 1px solid transparent;
    border-radius: 8px;
    cursor: pointer;
    color: inherit;
    font-family: inherit;
    transition: background .15s, border-color .15s;
}

.pk-node-row:hover,
.pk-node-row:focus-visible {
    background: var(--node-tint);
    border-color: #dce7ed;
}

.pk-node-row:focus-visible {
    outline: 2px solid var(--node-color);
    outline-offset: 2px;
}

.pk-node-rank {
    font-size: 12px;
    font-weight: 650;
    color: #8392a5;
    font-variant-numeric: tabular-nums;
}

.pk-node-content {
    min-width: 0;
    display: flex;
    flex-direction: column;
    gap: 6px;
}

.pk-node-row-top {
    display: flex;
    align-items: baseline;
    justify-content: space-between;
    gap: 10px;
}

.pk-node-name {
    font-size: 12px;
    font-weight: 650;
    color: #18324f;
    overflow-wrap: anywhere;
}

.pk-node-value {
    font-size: 14px;
    font-weight: 750;
    color: var(--node-color);
    font-variant-numeric: tabular-nums;
    flex-shrink: 0;
}

.pk-node-track {
    height: 7px;
    border-radius: 4px;
    background: #e9eef3;
    overflow: hidden;
}

.pk-node-bar {
    height: 100%;
    border-radius: 4px;
    background: var(--node-color);
    min-width: 3px;
}

.pk-node-meta {
    color: #7a8b9f;
    font-size: 10px;
    line-height: 1.4;
}

.pk-node-chevron {
    color: #93a2b4;
}

.pk-node-empty {
    padding: 30px 12px;
    border: 1px dashed #dce5ee;
    border-radius: 9px;
    background: #f9fbfd;
    color: #8291a4;
    font-size: 12px;
    text-align: center;
    line-height: 1.7;
}

.pk-node-analysis-footer {
    display: flex;
    align-items: flex-start;
    gap: 8px;
    border-top: 1px solid #e8edf3;
    background: #f8fafc;
    padding: 12px 19px;
    font-size: 10px;
    color: #71849a;
    line-height: 1.7;
}

.pk-node-analysis-footer svg {
    flex-shrink: 0;
    margin-top: 2px;
}

@media (max-width: 800px) {

    .pk-node-analysis-grid {
        grid-template-columns: 1fr;
    }

    .pk-node-panel + .pk-node-panel {
        border-left: 0;
        border-top: 1px solid #e8edf3;
    }

    .pk-node-analysis-header {
        flex-wrap: wrap;
    }

    .pk-node-analysis-count {
        margin-left: 52px;
    }

    .pk-node-panel {
        padding: 15px;
    }

}


/* IAS REPORT PERIOD FILTER */

.pk-period-field {
    margin-bottom: 14px;
}

#pk-period-custom[hidden],
.pk-period-caption[hidden],
.pk-period-error[hidden] {
    display: none !important;
}

#pk-period-custom {
    margin-top: 10px;
    padding: 10px;
    border: 1px solid #e1e8ef;
    border-radius: 9px;
    background: #f8fafc;
}

.pk-period-dates {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 7px;
}

.pk-period-dates > div {
    min-width: 0;
}

.pk-period-dates label {
    display: block;
    font-size: 10px;
    margin-bottom: 5px;
    color: #526b80;
    font-weight: 650;
}

.pk-period-dates input {
    width: 100%;
    min-width: 0;
    box-sizing: border-box;
    border: 1px solid #dce5ee;
    border-radius: 6px;
    background: #fff;
    color: #18324f;
    font-family: inherit;
    font-size: 10px;
    padding: 8px 5px;
    outline: none;
}

.pk-period-dates input:focus {
    border-color: #0d9488;
}

.pk-period-apply {
    display: block;
    width: 100%;
    margin-top: 9px;
    padding: 8px 10px;
    border: 1px solid #087f83;
    border-radius: 7px;
    background: #087f83;
    color: #ffffff;
    font: inherit;
    font-size: 11px;
    font-weight: 650;
    cursor: pointer;
}

.pk-period-apply:hover {
    background: #066c70;
}

.pk-period-caption {
    display: block;
    margin-top: 7px;
    font-size: 10px;
    line-height: 1.6;
    color: #087f83;
    overflow-wrap: anywhere;
}

.pk-period-error {
    display: block;
    margin-top: 7px;
    padding: 7px 9px;
    border-radius: 5px;
    background: #fff1f2;
    color: #be123c;
    font-size: 10px;
    line-height: 1.6;
}

@media (max-width: 380px) {
    .pk-period-dates {
        grid-template-columns: 1fr;
    }
}


/* IAS DIRECTION FILTER */

.pk-direction-control {
    margin: 13px 0 16px;
}

.pk-direction-control-label {
    display: block;
    margin-bottom: 7px;
    font-size: 11px;
    font-weight: 700;
    color: #526b80;
}

.pk-direction-switch {
    display: grid;
    grid-template-columns: .85fr 1.1fr 1.1fr;
    gap: 3px;
    padding: 4px;
    background: #edf2f7;
    border: 1px solid #dce5ef;
    border-radius: 9px;
}

.pk-direction-switch button {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 4px;
    min-width: 0;
    min-height: 32px;
    padding: 7px 3px;
    background: transparent;
    border: 1px solid transparent;
    border-radius: 6px;
    color: #64748b;
    font-family: inherit;
    font-size: 10px;
    font-weight: 650;
    cursor: pointer;
    white-space: nowrap;
    transition:
        background .15s,
        color .15s,
        border-color .15s;
}

.pk-direction-switch button:hover {
    background: #f8fafc;
    color: #18324f;
}

.pk-direction-switch button[aria-pressed="true"] {
    background: #ffffff;
    color: #087f83;
    border-color: #dce7eb;
    box-shadow: 0 1px 3px rgba(15,23,42,.06);
}

.pk-direction-switch button:focus-visible {
    outline: 2px solid #087f83;
    outline-offset: 2px;
}

.pk-direction-switch button svg {
    flex-shrink: 0;
}

.pk-direction-stats {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 7px;
    margin-top: 10px;
}

.pk-direction-stat {
    min-width: 0;
    padding: 10px;
    border: 1px solid #e0e8ef;
    border-radius: 8px;
    background: #ffffff;
}

.pk-direction-stat-head {
    display: flex;
    align-items: center;
    gap: 5px;
    font-size: 10px;
    color: #71849a;
    font-weight: 600;
}

.pk-direction-stat-head svg {
    flex-shrink: 0;
}

.pk-direction-stat.out {
    --direction-color: #087f83;
}

.pk-direction-stat.in {
    --direction-color: #3979b7;
}

.pk-direction-stat svg {
    color: var(--direction-color);
}

.pk-direction-stat strong {
    display: block;
    margin: 6px 0 3px;
    color: var(--direction-color);
    font-size: 22px;
    line-height: 1.1;
    font-weight: 750;
    font-variant-numeric: tabular-nums;
}

.pk-direction-stat small {
    display: block;
    color: #8291a4;
    font-size: 10px;
    line-height: 1.5;
}

.pk-direction-hint {
    margin-top: 8px;
    color: #71849a;
    font-size: 10px;
    line-height: 1.6;
}

.pk-direction-empty {
    padding: 17px 12px;
    border: 1px dashed #dce5ee;
    border-radius: 8px;
    background: #f8fafc;
    color: #71849a;
    text-align: center;
    font-size: 11px;
    line-height: 1.7;
}


/* IAS SMART CONNECTIVITY TOOLTIP */

#pk-canvas {
    position: relative;
}

.pk-smart-tooltip {
    position: absolute;
    z-index: 40;
    width: 285px;
    max-width: calc(100% - 20px);
    box-sizing: border-box;
    background: #ffffff;
    border: 1px solid #dce5ee;
    border-radius: 11px;
    color: #18324f;
    box-shadow:
        0 8px 24px rgba(21, 38, 63, .15),
        0 2px 5px rgba(21, 38, 63, .05);
    pointer-events: none;
    overflow: hidden;
    font-family: inherit;
    font-size: 11px;
    line-height: 1.5;
}

.pk-smart-tooltip[hidden] {
    display: none !important;
}

.pk-tooltip-header {
    padding: 12px 14px 10px;
    border-bottom: 1px solid #edf1f5;
}

.pk-tooltip-eyebrow {
    display: flex;
    align-items: center;
    gap: 6px;
    margin-bottom: 6px;
    font-size: 9px;
    font-weight: 750;
    letter-spacing: .4px;
    text-transform: uppercase;
    color: #71849a;
}

.pk-tooltip-dot {
    width: 7px;
    height: 7px;
    flex: 0 0 7px;
    border-radius: 50%;
    background: var(--tooltip-accent, #087f83);
}

.pk-tooltip-title {
    font-size: 13px;
    font-weight: 750;
    line-height: 1.45;
    color: #18324f;
    overflow-wrap: anywhere;
}

.pk-tooltip-subtitle {
    margin-top: 4px;
    font-size: 10px;
    color: #71849a;
    overflow-wrap: anywhere;
}

.pk-tooltip-body {
    padding: 10px 14px;
}

.pk-tooltip-info {
    display: grid;
    gap: 6px;
}

.pk-tooltip-row {
    display: flex;
    align-items: baseline;
    justify-content: space-between;
    gap: 10px;
    font-size: 10px;
}

.pk-tooltip-row > span:first-child {
    color: #71849a;
}

.pk-tooltip-value {
    min-width: 0;
    font-weight: 650;
    text-align: right;
    color: #18324f;
    overflow-wrap: anywhere;
}

.pk-tooltip-moda {
    display: inline-flex;
    align-items: center;
    justify-content: flex-end;
    gap: 5px;
    color: var(--tooltip-accent);
}

.pk-tooltip-moda svg {
    flex-shrink: 0;
}

.pk-tooltip-section {
    margin-top: 10px;
    padding-top: 9px;
    border-top: 1px solid #edf1f5;
}

.pk-tooltip-section-title {
    margin-bottom: 6px;
    font-size: 10px;
    font-weight: 750;
    color: #526b80;
}

.pk-tooltip-commodities {
    display: grid;
    gap: 5px;
}

.pk-tooltip-commodity {
    display: flex;
    align-items: baseline;
    justify-content: space-between;
    gap: 8px;
    font-size: 10px;
}

.pk-tooltip-commodity > span {
    min-width: 0;
    overflow-wrap: anywhere;
}

.pk-tooltip-commodity > strong {
    text-align: right;
    font-size: 10px;
    font-weight: 650;
    color: #18324f;
    overflow-wrap: anywhere;
}

.pk-tooltip-more {
    margin-top: 5px;
    font-size: 9px;
    color: #8190a3;
}

.pk-tooltip-stats {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 7px;
    margin-bottom: 11px;
}

.pk-tooltip-stat {
    padding: 9px 10px;
    min-width: 0;
    background: #f5f8fb;
    border: 1px solid #e5ebf1;
    border-radius: 7px;
}

.pk-tooltip-stat strong {
    display: block;
    margin-bottom: 3px;
    color: #087f83;
    font-size: 19px;
    line-height: 1.2;
    font-weight: 750;
    font-variant-numeric: tabular-nums;
}

.pk-tooltip-stat.in strong {
    color: #3979b7;
}

.pk-tooltip-stat span {
    font-size: 9px;
    color: #71849a;
}

.pk-tooltip-tags {
    display: flex;
    flex-wrap: wrap;
    gap: 4px;
}

.pk-tooltip-tag {
    padding: 3px 6px;
    border: 1px solid #dce8ef;
    border-radius: 4px;
    background: #f5f9fc;
    color: #526b80;
    font-size: 9px;
    overflow-wrap: anywhere;
}

.pk-tooltip-muted {
    font-size: 10px;
    line-height: 1.6;
    color: #8291a4;
}

.pk-tooltip-footer {
    display: flex;
    align-items: center;
    gap: 6px;
    padding: 8px 14px;
    background: #f8fafc;
    border-top: 1px solid #edf1f5;
    color: #71849a;
    font-size: 9px;
}

.pk-tooltip-footer svg {
    flex-shrink: 0;
}


/* IAS CONNECTIVITY VISUAL MODES */

.pk-visual-description {
    display: block;
    margin-top: 7px;
    color: #71849a;
    font-size: 10px;
    line-height: 1.65;
    overflow-wrap: anywhere;
}

/*
 * Mode klasifikasi sedikit lebih jelas dari
 * tampilan default agar perbedaan warna terbaca.
 */

#pk-canvas[data-visual-mode="klasifikasi"] .pk-line {
    stroke-opacity: .32;
}

#pk-canvas[data-visual-mode="klasifikasi"] .pk-line.pk-distribution-line {
    stroke-opacity: .75;
}

#pk-canvas[data-visual-mode="klasifikasi"] .pk-line.pk-selected,
#pk-canvas[data-visual-mode="klasifikasi"] .pk-line:hover {
    stroke-opacity: .95;
    stroke-width: 2.2;
}

#pk-canvas[data-visual-mode="klasifikasi"] .pk-line.pk-dimmed {
    stroke-opacity: .04;
    stroke-width: 1;
}

/*
 * Lebar garis pada mode intensitas menggunakan
 * custom property dari jumlah hubungan aktual.
 */

#pk-canvas[data-visual-mode="intensitas"] .pk-line {
    stroke-width: var(--pk-intensity-width, 1.2px);
    stroke-opacity: .38;
}

#pk-canvas[data-visual-mode="intensitas"] .pk-line.pk-distribution-line {
    stroke-width: var(--pk-intensity-width, 1.2px);
    stroke-opacity: .72;
}

#pk-canvas[data-visual-mode="intensitas"] .pk-line.pk-selected,
#pk-canvas[data-visual-mode="intensitas"] .pk-line:hover {
    stroke-width: calc(
        var(--pk-intensity-width, 1.2px) + 1px
    );
    stroke-opacity: .95;
}

#pk-canvas[data-visual-mode="intensitas"] .pk-line.pk-dimmed {
    stroke-width: var(--pk-intensity-width, 1.2px);
    stroke-opacity: .04;
}

.pk-visual-legend-detail {
    color: #71849a;
    font-size: 9px;
    line-height: 1.5;
    white-space: normal;
}

.pk-visual-intensity-sample {
    display: inline-block;
    width: 24px;
    height: 0;
    border-top-style: solid;
    border-top-color: #087f83;
    border-radius: 4px;
    flex-shrink: 0;
}


/* IAS CONNECTIVITY EXPORT */

.pk-export-wrap {
    position: relative;
}

.pk-export-menu[hidden],
.pk-export-status[hidden] {
    display: none !important;
}

.pk-export-menu {
    position: absolute;
    top: calc(100% + 9px);
    right: 0;
    width: 245px;
    max-width: calc(100vw - 32px);
    border: 1px solid #dce5ee;
    border-radius: 11px;
    background: #fff;
    box-shadow: 0 12px 30px rgba(21,38,63,.16);
    padding: 6px;
    z-index: 50;
}

.pk-export-heading {
    font-size: 11px;
    color: #71849a;
    font-weight: 750;
    padding: 9px 10px;
    border-bottom: 1px solid #edf1f5;
    margin-bottom: 4px;
}

.pk-export-menu button {
    width: 100%;
    display: flex;
    align-items: center;
    gap: 11px;
    padding: 10px;
    border: 1px solid transparent;
    background: transparent;
    color: #18324f;
    border-radius: 7px;
    text-align: left;
    cursor: pointer;
    font-family: inherit;
}

.pk-export-menu button:hover,
.pk-export-menu button:focus-visible {
    background: #f1f6fa;
    border-color: #dce5ee;
    outline: none;
}

.pk-export-menu button svg {
    width: 22px;
    height: 22px;
    flex-shrink: 0;
    fill: none;
    stroke: currentColor;
    stroke-width: 1.6;
    stroke-linecap: round;
    stroke-linejoin: round;
}

.pk-export-menu button svg.excel { color: #16805e; }
.pk-export-menu button svg.csv { color: #64748b; }
.pk-export-menu button svg.png { color: #3979b7; }
.pk-export-menu button svg.pdf { color: #c8372d; }

.pk-export-menu button strong {
    display: block;
    font-size: 12px;
    font-weight: 650;
}

.pk-export-menu button small {
    display: block;
    margin-top: 3px;
    font-size: 10px;
    color: #71849a;
    line-height: 1.5;
}

.pk-export-note {
    margin-top: 4px;
    padding: 9px 10px;
    border-top: 1px solid #edf1f5;
    font-size: 10px;
    color: #8190a3;
    line-height: 1.6;
}

.pk-export-status {
    position: absolute;
    top: calc(100% + 9px);
    right: 0;
    width: 230px;
    padding: 11px 12px;
    border: 1px solid #dce5ee;
    border-radius: 8px;
    background: #fff;
    color: #087f83;
    box-shadow: 0 8px 20px rgba(21,38,63,.12);
    z-index: 51;
    font-size: 11px;
    line-height: 1.6;
    overflow-wrap: anywhere;
}

.pk-export-status.error {
    color: #be123c;
    border-color: #fecdd3;
}

#pk-export-button:disabled {
    opacity: .6;
    cursor: wait;
}

@media (max-width: 520px) {
    .pk-export-menu,
    .pk-export-status {
        right: auto;
        left: 0;
        max-width: min(245px, calc(100vw - 40px));
    }
}


/* IAS INTERACTIVE DETAIL CARD */

.pk-interactive-card {
    position: absolute;
    right: 17px;
    top: 65px;
    width: 350px;
    max-width: calc(100% - 24px);
    max-height: calc(100% - 100px);
    display: flex;
    flex-direction: column;
    box-sizing: border-box;
    background: #fff;
    color: #18324f;
    border: 1px solid #dce5ee;
    border-radius: 13px;
    box-shadow:
        0 12px 32px rgba(21,38,63,.17),
        0 2px 7px rgba(21,38,63,.06);
    overflow: hidden;
    z-index: 18;
    font-family: inherit;
}

.pk-interactive-card[hidden] {
    display: none !important;
}

.pk-interactive-header {
    display: flex;
    align-items: flex-start;
    gap: 11px;
    padding: 14px;
    border-bottom: 1px solid #e9eef4;
    flex-shrink: 0;
    background: #fff;
}

.pk-interactive-pin {
    width: 34px;
    height: 34px;
    display: grid;
    place-items: center;
    flex-shrink: 0;
    background: #e5f3f1;
    color: #087f83;
    border-radius: 8px;
}

.pk-interactive-pin svg {
    width: 18px;
    height: 18px;
    fill: none;
    stroke: currentColor;
    stroke-width: 1.7;
    stroke-linecap: round;
    stroke-linejoin: round;
}

.pk-interactive-heading {
    flex: 1;
    min-width: 0;
}

.pk-interactive-eyebrow {
    font-size: 8px;
    font-weight: 750;
    letter-spacing: .65px;
    color: #71849a;
    margin-bottom: 4px;
}

.pk-interactive-title {
    margin: 0;
    font-size: 15px;
    line-height: 1.45;
    font-weight: 750;
    overflow-wrap: anywhere;
}

.pk-interactive-subtitle {
    margin-top: 4px;
    font-size: 10px;
    color: #71849a;
    line-height: 1.5;
}

.pk-interactive-close {
    width: 27px;
    height: 27px;
    display: grid;
    place-items: center;
    border: 1px solid #e5ebf1;
    border-radius: 6px;
    flex-shrink: 0;
    background: #f5f8fb;
    color: #526b80;
    cursor: pointer;
}

.pk-interactive-close:hover {
    color: #be123c;
    background: #fff1f2;
    border-color: #fecdd3;
}

.pk-interactive-close svg {
    width: 15px;
    height: 15px;
    fill: none;
    stroke: currentColor;
    stroke-width: 1.8;
    stroke-linecap: round;
}

.pk-interactive-scroll {
    min-height: 0;
    overflow-x: hidden;
    overflow-y: auto;
    overscroll-behavior: contain;
    padding: 13px;
    scrollbar-width: thin;
    scrollbar-color: #d4dfe8 transparent;
}

.pk-interactive-stats {
    display: grid;
    grid-template-columns: repeat(2,minmax(0,1fr));
    gap: 7px;
}

.pk-interactive-stat {
    background: #f4f7fa;
    border: 1px solid #e1e8ef;
    border-radius: 7px;
    padding: 10px;
    min-width: 0;
}

.pk-interactive-stat strong {
    display: block;
    margin-top: 6px;
    font-size: 21px;
    font-weight: 750;
    line-height: 1.2;
    color: #18324f;
    font-variant-numeric: tabular-nums;
}

.pk-interactive-stat.out strong {
    color: #087f83;
}

.pk-interactive-stat.in strong {
    color: #3979b7;
}

.pk-interactive-stat span {
    font-size: 9px;
    font-weight: 550;
    color: #71849a;
}

.pk-interactive-section {
    margin-top: 14px;
    padding-top: 12px;
    border-top: 1px solid #e9eef4;
}

.pk-interactive-section-title {
    margin-bottom: 8px;
    font-size: 10px;
    font-weight: 750;
    color: #526b80;
}

.pk-interactive-tags {
    display: flex;
    flex-wrap: wrap;
    gap: 5px;
}

.pk-interactive-tag {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    background: #f4f8fb;
    border: 1px solid #dce6ee;
    border-radius: 5px;
    padding: 5px 7px;
    color: #526b80;
    font-size: 10px;
    overflow-wrap: anywhere;
}

.pk-interactive-moda-line {
    width: 14px;
    height: 3px;
    border-radius: 3px;
    flex-shrink: 0;
}

.pk-interactive-body {
    min-width: 0;
    font-size: 11px;
    line-height: 1.65;
}

.pk-interactive-body > h3,
.pk-interactive-body > h3 + p {
    display: none;
}

.pk-interactive-body table {
    width: 100%;
    border-collapse: collapse;
    font-size: 10px;
}

.pk-interactive-body th,
.pk-interactive-body td {
    padding: 7px 6px;
    border-bottom: 1px solid #e9eef4;
    text-align: left;
    overflow-wrap: anywhere;
}

.pk-interactive-body .pk-related-region {
    margin-top: 8px;
    border-radius: 8px;
}

.pk-interactive-body .pk-report-card {
    margin-top: 7px;
    border-radius: 7px;
    overflow-wrap: anywhere;
}

.pk-interactive-body button {
    max-width: 100%;
    white-space: normal;
}

.pk-interactive-footer {
    padding: 8px 13px;
    flex-shrink: 0;
    font-size: 9px;
    color: #71849a;
    background: #f8fafc;
    border-top: 1px solid #e9eef4;
    line-height: 1.5;
}

.pk-interactive-back {
    width: 100%;
    display: flex;
    align-items: center;
    gap: 6px;
    padding: 8px 10px;
    margin-bottom: 12px;
    background: #f2f8f7;
    border: 1px solid #d0e8e5;
    border-radius: 6px;
    color: #087f83;
    font-family: inherit;
    font-size: 11px;
    font-weight: 650;
    cursor: pointer;
}

.pk-interactive-back[hidden] {
    display: none !important;
}

.pk-interactive-back svg {
    width: 14px;
    height: 14px;
    stroke: currentColor;
    fill: none;
    stroke-width: 1.8;
    stroke-linecap: round;
    stroke-linejoin: round;
}

/*
 * Tooltip hover tidak ditampilkan bersamaan
 * dengan card detail yang sedang terbuka.
 */

#pk-canvas[data-detail-card-open="true"]
.pk-smart-tooltip {
    display: none !important;
}

/* IAS DETAIL SIMPUL: kartu lebih besar (isi tetap sama) */

.pk-interactive-card {
    width: min(600px, calc(100% - 24px));
    border-radius: 16px;
}

.pk-interactive-header {
    padding: 18px 18px 16px;
    gap: 14px;
}

.pk-interactive-pin {
    width: 42px;
    height: 42px;
    border-radius: 11px;
}

.pk-interactive-pin svg {
    width: 22px;
    height: 22px;
}

.pk-interactive-eyebrow {
    font-size: 10.5px;
    letter-spacing: .8px;
}

.pk-interactive-title {
    font-size: 20px;
    line-height: 1.3;
}

.pk-interactive-subtitle {
    font-size: 13px;
}

.pk-interactive-close {
    width: 32px;
    height: 32px;
    border-radius: 8px;
}

.pk-interactive-scroll {
    padding: 18px;
}

.pk-interactive-stats {
    gap: 10px;
}

.pk-interactive-stat {
    padding: 14px;
    border-radius: 10px;
}

.pk-interactive-stat span {
    font-size: 13px;
    font-weight: 600;
}

.pk-interactive-stat strong {
    font-size: 28px;
    margin-top: 8px;
}

.pk-interactive-section {
    margin-top: 18px;
    padding-top: 16px;
}

.pk-interactive-section-title {
    margin-bottom: 12px;
    font-size: 13.5px;
    color: #3d566e;
}

.pk-interactive-tags {
    gap: 7px;
}

.pk-interactive-tag {
    font-size: 13.5px;
    padding: 8px 12px;
    border-radius: 8px;
}

.pk-interactive-moda-line {
    width: 16px;
    height: 4px;
}

.pk-interactive-body {
    font-size: 14px;
    line-height: 1.75;
    color: #2b3f55;
}

.pk-interactive-body table {
    font-size: 13.5px;
    margin-top: 12px;
}

.pk-interactive-body th,
.pk-interactive-body td {
    padding: 10px 9px;
    line-height: 1.55;
}

.pk-interactive-body th {
    font-size: 12.5px;
    color: #526b80;
}

.pk-interactive-body .pk-direction-control {
    margin: 16px 0 20px;
}

.pk-interactive-body .pk-direction-control-label {
    font-size: 13px;
    margin-bottom: 10px;
}

.pk-interactive-body .pk-direction-switch {
    gap: 5px;
    padding: 5px;
}

.pk-interactive-body .pk-direction-switch button {
    min-height: 40px;
    padding: 9px 6px;
    font-size: 12.5px;
    gap: 6px;
}

.pk-interactive-body .pk-direction-stats {
    gap: 10px;
    margin-top: 14px;
}

.pk-interactive-body .pk-direction-stat {
    padding: 14px;
}

.pk-interactive-body .pk-direction-stat-head,
.pk-interactive-body .pk-direction-stat small,
.pk-interactive-body .pk-direction-hint {
    font-size: 12.5px;
}

.pk-interactive-body .pk-direction-stat strong {
    font-size: 26px;
    margin: 8px 0 5px;
}

.pk-interactive-body .pk-direction-hint {
    margin-top: 12px;
    line-height: 1.7;
}

.pk-interactive-body .pk-direction {
    margin-top: 20px;
    padding: 16px 18px;
    font-size: 14px;
    line-height: 1.75;
    border-radius: 12px;
}

.pk-interactive-body .pk-direction strong {
    font-size: 15px;
    margin-bottom: 6px;
}

.pk-interactive-body .pk-direction-empty {
    padding: 24px 16px;
    font-size: 14px;
}

.pk-interactive-body .pk-related-region {
    margin-top: 22px;
    padding-top: 20px;
}

.pk-interactive-body .pk-related-region h4 {
    font-size: 16px;
    margin: 0 0 8px;
    line-height: 1.4;
}

.pk-interactive-body .pk-related-region > p {
    font-size: 13.5px;
    margin: 0 0 6px;
    color: #64778c;
}

.pk-interactive-body .pk-report-card {
    margin-top: 16px;
    padding: 16px 18px;
    border-radius: 12px;
}

.pk-interactive-body .pk-report-card p {
    margin: 6px 0;
    font-size: 14px;
    line-height: 1.7;
}

.pk-interactive-body .pk-report-number {
    font-size: 12px;
    letter-spacing: .7px;
    margin-bottom: 4px;
}

.pk-interactive-body .pk-report-mode {
    margin-top: 14px;
    padding-top: 12px;
    border-top: 1px dashed #d5e0ec;
}

.pk-interactive-body .pk-report-focus {
    margin-top: 14px;
    padding: 12px 14px;
    font-size: 13.5px;
    border-radius: 9px;
    line-height: 1.5;
}

.pk-interactive-footer {
    padding: 12px 20px;
    font-size: 12px;
}

@media (max-width: 850px) {

    .pk-interactive-card {
        right: 10px;
        width: min(540px, calc(100% - 20px));
        max-width: calc(100% - 20px);
    }

}

@media (max-width: 520px) {

    .pk-interactive-card {
        left: 10px;
        right: 10px;
        width: auto;
        max-width: none;
    }

}


/* IAS AUTO GEOGRAPHIC LABELS */

.pk-field:has(#pk-kota),
.pk-field:has(#pk-perairan) {
    display: none !important;
}


/* IAS SIMPLIFIED MAP APPEARANCE */

.pk-visual-field,
.pk-field:has(#pk-visual-mode),
.pk-field:has(#pk-kota),
.pk-field:has(#pk-perairan) {
    display: none !important;
}



/* START IAS NATIVE COLLAPSIBLE LEGEND */

#pk-legend-collapse {
    display: block !important;
    box-sizing: border-box;
}

#pk-legend-collapse .pk-legend-summary {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;

    width: 100%;
    padding: 2px 0;

    color: #173651;
    font-size: 12px;
    font-weight: 700;

    cursor: pointer;
    list-style: none;
    user-select: none;
    box-sizing: border-box;
}

#pk-legend-collapse .pk-legend-summary::-webkit-details-marker {
    display: none;
}

#pk-legend-collapse .pk-legend-summary::marker {
    content: "";
}

.pk-legend-summary-title {
    display: inline-flex;
    align-items: center;
    gap: 7px;
}

.pk-legend-summary-title svg {
    color: #0d9488;
    flex-shrink: 0;
}

.pk-legend-chevron {
    flex-shrink: 0;
    color: #64748b;
    transition: transform .2s ease;
}

#pk-legend-collapse[open] .pk-legend-chevron {
    transform: rotate(180deg);
}

#pk-legend-collapse .pk-legend-content {
    display: block;
    margin-top: 9px;
    padding-top: 9px;
    border-top: 1px solid #e2e8f0;
}

#pk-legend-collapse:not([open]) .pk-legend-content {
    display: none !important;
}

#pk-legend-collapse:not([open]) {
    min-height: 0 !important;
    height: auto !important;
}

#pk-legend-collapse .pk-legend-summary:hover {
    color: #0d9488;
}

#pk-legend-collapse .pk-legend-summary:focus-visible {
    outline: 2px solid #14b8a6;
    outline-offset: 3px;
    border-radius: 4px;
}

@media (prefers-reduced-motion: reduce) {
    .pk-legend-chevron {
        transition: none;
    }
}


/* ======================================================
   IAS PETA RINGKAS: bar filter atas, sidebar & legenda
   tertutup di awal, garis simpul lebih terlihat
   ====================================================== */

.pk-detail[hidden] {
    display: none !important;
}

.pk-legend.pk-legend-off,
#pk-legend-collapse.pk-legend-off {
    display: none !important;
}

.pk-filterbar.pk-filterbar-off {
    display: none !important;
}

.pk-panel {
    display: none !important;
}

.pk-fb-sep {
    flex: 1 0 100%;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 1.2px;
    text-transform: uppercase;
    color: #8b9bb0;
}

.pk-filterbar .pk-visual-field {
    flex: 2 1 280px;
    max-width: 360px;
}

.pk-filterbar .pk-visual-description {
    display: block;
    margin-top: 4px;
    font-size: 10.5px;
    color: #7c8da1;
}

/* Tanpa bar filter: kartu detail dekat bagian atas */
.pk-interactive-card {
    top: 100px;
    max-height: calc(100% - 125px);
}

.pk-shell.pk-filter-open .pk-interactive-card {
    top: 150px;
    max-height: calc(100% - 175px);
}

.pk-panel-note {
    margin: 4px 0 0;
    padding: 12px 14px;
    background: #f3f8fb;
    border: 1px solid #dceaf1;
    border-radius: 10px;
    color: #5b6f85;
    font-size: 12px;
    line-height: 1.6;
}

/* Judul peta dibuat satu baris, ringkas */
.pk-map-header {
    top: 14px;
    left: 18px;
    padding: 8px 14px;
    border-radius: 12px;
    max-width: calc(100% - 480px);
}

.pk-map-header > strong {
    font-size: 13px;
    white-space: nowrap;
}

.pk-map-header > span {
    display: none;
}

.pk-map-header #pk-active-status {
    margin-top: 5px !important;
    padding: 4px 8px !important;
}

.pk-map-tools {
    top: 14px;
}

/* Bar filter */
.pk-filterbar {
    position: absolute;
    top: 82px;
    left: 18px;
    right: 18px;
    z-index: 30;
    padding: 10px 12px;
    background: rgba(255, 255, 255, .96);
    border: 1px solid rgba(221, 231, 242, .95);
    border-radius: 14px;
    box-shadow: 0 8px 26px rgba(35, 68, 100, .12);
    backdrop-filter: blur(10px);
}

.pk-fb-main,
.pk-fb-more {
    display: flex;
    flex-wrap: wrap;
    align-items: flex-end;
    gap: 8px 10px;
}

.pk-fb-more {
    margin-top: 10px;
    padding-top: 10px;
    border-top: 1px dashed #dbe5ef;
}

.pk-fb-more[hidden] {
    display: none;
}

.pk-filterbar .pk-field {
    margin: 0;
    flex: 1 1 140px;
    min-width: 130px;
    max-width: 200px;
    position: relative;
}

.pk-filterbar .pk-field label {
    margin-bottom: 4px;
    font-size: 10.5px;
    font-weight: 750;
    color: #6b7f95;
    letter-spacing: .1px;
}

.pk-filterbar .pk-field input,
.pk-filterbar .pk-field select {
    min-height: 36px;
    padding: 6px 10px;
    font-size: 12px;
    border-radius: 9px;
}

.pk-filterbar .pk-field select {
    padding-right: 28px;
}

.pk-filterbar .pk-fb-search {
    flex: 1.4 1 200px;
    max-width: 260px;
}

.pk-filterbar .pk-fb-search .pk-search-results {
    position: absolute;
    top: 100%;
    left: 0;
    width: min(380px, 80vw);
    margin-top: 4px;
    z-index: 40;
    box-shadow: 0 14px 34px rgba(25, 55, 85, .22);
}

.pk-filterbar .pk-fb-klas {
    flex: 0 1 auto;
    max-width: none;
    min-width: 0;
}

.pk-filterbar #pk-klas {
    gap: 5px;
    flex-wrap: nowrap;
}

.pk-filterbar #pk-klas .pk-toggle {
    min-height: 36px;
    padding: 6px 10px;
    font-size: 11px;
    border-radius: 9px;
}

.pk-fb-btn,
.pk-filterbar .pk-reset-filter {
    width: auto;
    flex: 0 0 auto;
    min-height: 36px;
    padding: 6px 12px;
    border: 1px solid #dce6f0;
    border-radius: 9px;
    background: #f5f8fc;
    color: #334760;
    font: inherit;
    font-size: 12px;
    font-weight: 700;
    cursor: pointer;
    white-space: nowrap;
}

.pk-fb-btn:hover,
.pk-filterbar .pk-reset-filter:hover {
    background: #eaf2fd;
    border-color: #a9c5e7;
}

.pk-fb-btn.is-open {
    background: #183a5c;
    border-color: #183a5c;
    color: #fff;
}

.pk-filterbar .pk-period-field {
    flex: 2 1 300px;
    max-width: 420px;
}

.pk-filterbar .pk-period-dates {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 8px;
    margin-top: 8px;
}


/* Garis konektivitas lebih terlihat */
.pk-line {
    stroke-opacity: .6;
    stroke-width: 1.8;
}

.pk-line.pk-dimmed {
    stroke-opacity: .08;
    stroke-width: 1.2;
}

.pk-line.pk-selected,
.pk-line:hover {
    stroke-opacity: 1;
    stroke-width: 3.2;
}

.pk-line.pk-distribution-line {
    stroke-opacity: .9;
    stroke-width: 2.2;
}

#pk-canvas[data-visual-mode="klasifikasi"] .pk-line {
    stroke-opacity: .65;
}

#pk-canvas[data-visual-mode="klasifikasi"] .pk-line.pk-distribution-line {
    stroke-opacity: .9;
}

#pk-canvas[data-visual-mode="intensitas"] .pk-line,
#pk-canvas[data-visual-mode="intensitas"] .pk-line.pk-distribution-line {
    stroke-width: max(var(--pk-intensity-width, 1.8px), 1.8px);
    stroke-opacity: .7;
}

#pk-canvas[data-visual-mode="klasifikasi"] .pk-line.pk-selected,
#pk-canvas[data-visual-mode="klasifikasi"] .pk-line:hover,
#pk-canvas[data-visual-mode="intensitas"] .pk-line.pk-selected,
#pk-canvas[data-visual-mode="intensitas"] .pk-line:hover {
    stroke-opacity: 1;
    stroke-width: 3.4px;
}

.pk-line.pk-dimmed,
#pk-canvas[data-visual-mode] .pk-line.pk-dimmed {
    stroke-opacity: .08;
}

@media (max-width: 900px) {
    .pk-map-header {
        top: 62px;
        left: 12px;
        max-width: calc(100% - 24px);
    }

    .pk-map-tools {
        top: 12px;
        right: 12px;
        flex-wrap: wrap;
        justify-content: flex-end;
        left: 12px;
    }

    .pk-filterbar {
        top: 128px;
    }

    .pk-interactive-card {
        top: 200px;
        max-height: calc(100% - 225px);
    }
}

@media (max-width: 850px) {
    .pk-filterbar {
        left: 10px;
        right: 10px;
    }

    .pk-filterbar .pk-field,
    .pk-filterbar .pk-fb-search {
        flex: 1 1 130px;
        max-width: none;
    }

    .pk-filterbar #pk-klas {
        flex-wrap: wrap;
    }
}


.pk-arrow {
    stroke: #fff;
    stroke-width: 1;
    stroke-linejoin: round;
    paint-order: stroke;
    opacity: 1;
}

.pk-arrow.pk-dimmed {
    opacity: .12;
}

/* END IAS NATIVE COLLAPSIBLE LEGEND */




/* IAS PK FACILITY COMPACT FINAL */

.pk-filterbar .pk-fb-more {
    align-items: flex-start !important;
}

.pk-filterbar .pk-field.pk-facility-field {
    flex: 1 1 650px !important;
    width: auto !important;
    min-width: 0 !important;
    max-width: none !important;
    align-self: flex-start !important;
    margin: 0 !important;
}

.pk-facility-controls {
    display: flex;
    align-items: flex-start;
    flex-wrap: wrap;
    gap: 8px 12px;
    width: 100%;
}

.pk-facility-toggle-field {
    flex: 0 1 170px;
    min-width: 140px;
}

#pk-facility-options {
    display: flex;
    flex: 1 1 480px;
    flex-wrap: wrap;
    align-items: flex-start;
    gap: 8px 12px;
    min-width: 0;
}

#pk-facility-options[hidden] {
    display: none !important;
}

.pk-facility-source-field {
    flex: 0 1 185px;
    min-width: 140px;
}

.pk-facility-mode-field {
    flex: 1 1 340px;
    min-width: 0;
}

.pk-facility-field .pk-facility-switch {
    display: flex !important;
    align-items: center !important;
    justify-content: flex-start !important;
    gap: 8px;
    height: 41px;
    padding: 0 10px;
    margin: 0 !important;
    border: 1px solid #dfe7f0;
    border-radius: 8px;
    background: #f8fafc;
    cursor: pointer;
    box-sizing: border-box;
    font-size: 12px;
}

.pk-facility-modes {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 5px;
    min-height: 41px;
}

.pk-facility-field .pk-facility-chip {
    display: inline-flex !important;
    align-items: center !important;
    justify-content: flex-start !important;
    gap: 5px;
    min-height: 34px;
    width: auto !important;
    margin: 0 !important;
    padding: 5px 8px;
    border: 1px solid #dfe7f0;
    border-radius: 7px;
    background: #f8fafc;
    font-size: 11px;
    cursor: pointer;
    box-sizing: border-box;
    white-space: nowrap;
}

.pk-facility-field .pk-facility-chip:has(input:checked) {
    background: #eef4fa;
    border-color: #bdcddd;
    color: #173651;
}

.pk-facility-field input[type="checkbox"] {
    appearance: auto !important;
    display: inline-block !important;
    flex: 0 0 14px !important;
    width: 14px !important;
    min-width: 14px !important;
    max-width: 14px !important;
    height: 14px !important;
    min-height: 14px !important;
    padding: 0 !important;
    margin: 0 !important;
    accent-color: #173651;
    box-shadow: none !important;
}

.pk-facility-dot {
    width: 7px;
    height: 7px;
    flex: 0 0 7px;
    border-radius: 50%;
}

.pk-facility-meta {
    display: flex;
    flex: 1 1 100%;
    align-items: center;
    flex-wrap: wrap;
    gap: 5px 10px;
    padding: 2px 0;
    color: #64748b;
    font-size: 11px;
}

.pk-facility-meta strong {
    color: #173651;
}

#pk-facility-detail:empty {
    display: none;
}

#pk-facility-detail:not(:empty) {
    flex: 1 1 100%;
    padding: 10px;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    background: #f8fafc;
    font-size: 12px;
    overflow-wrap: anywhere;
}

@media (max-width: 700px) {

    .pk-filterbar .pk-field.pk-facility-field {
        flex-basis: 100% !important;
    }

    .pk-facility-toggle-field,
    .pk-facility-source-field,
    .pk-facility-mode-field,
    #pk-facility-options {
        flex-basis: 100%;
    }

}

/* END IAS PK FACILITY COMPACT FINAL */

/* IAS PK SPATIAL RADIUS STYLE V1 */

.pk-filterbar .pk-field.pk-spatial-radius-field {
    flex: 0 1 160px !important;
    min-width: 140px;
    max-width: 180px;
    align-self: flex-start;
}

.pk-spatial-radius-layer {
    pointer-events: none;
}

.pk-spatial-radius-label {
    pointer-events: none;
    user-select: none;
}

/* IAS PK SPATIAL ANALYSIS STYLE V1 */

.pk-spatial-card {
    display: grid;
    gap: 10px;
    margin-top: 14px;
    padding-top: 14px;
    border-top: 1px solid #dfe7f0;
    font-size: 12px;
    color: #334760;
}

.pk-spatial-card h3,
.pk-spatial-card h4 {
    margin: 0;
    color: #173651;
    line-height: 1.5;
}

.pk-spatial-card h3 {
    font-size: 13px;
}

.pk-spatial-card h4 {
    font-size: 12px;
}

.pk-spatial-card small {
    display: block;
    font-size: 10px;
    line-height: 1.55;
    color: #64748b;
}

.pk-spatial-grid {
    display: grid;
    grid-template-columns: repeat(2,minmax(0,1fr));
    gap: 10px;
}

.pk-spatial-grid b {
    display: block;
    margin-top: 4px;
    font-size: 11px;
    overflow-wrap: anywhere;
    color: #173651;
}

.pk-spatial-cell,
.pk-spatial-endpoint {
    border: 1px solid #dfe7f0;
    background: #f8fafc;
    border-radius: 8px;
    padding: 10px;
    min-width: 0;
}

.pk-spatial-endpoint {
    display: grid;
    gap: 9px;
    background: #fff;
}

.pk-spatial-distance {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 8px;
    border-bottom: 1px solid #e5edf5;
    padding-bottom: 9px;
}

.pk-spatial-distance strong {
    font-size: 18px;
    color: #173651;
}

.pk-spatial-state {
    padding: 4px 6px;
    border-radius: 5px;
    background: #f1f5f9;
    font-size: 10px;
    font-weight: 700;
    color: #64748b;
}

.pk-spatial-state[data-status="DALAM_RADIUS"] {
    background: #e8f5f2;
    color: #087f83;
}

.pk-spatial-state[data-status="DI_LUAR_RADIUS"] {
    background: #fffbeb;
    color: #92400e;
}

.pk-spatial-message,
.pk-spatial-warning {
    padding: 9px;
    margin: 0 !important;
    border-radius: 6px;
    font-size: 11px;
    line-height: 1.6;
}

.pk-spatial-message {
    color: #0f766e;
    background: #eef8f6;
}

.pk-spatial-warning {
    color: #92400e;
    background: #fffbeb;
}

.pk-spatial-fold {
    border: 1px solid #dfe7f0;
    border-radius: 8px;
    padding: 10px;
    background: #f8fafc;
}

.pk-spatial-fold summary {
    font-weight: 700;
    cursor: pointer;
    color: #173651;
}

.pk-spatial-fold h4 {
    margin-top: 12px;
}

.pk-spatial-candidate {
    display: grid;
    gap: 4px;
    padding: 8px 0;
    border-bottom: 1px solid #e5edf5;
    overflow-wrap: anywhere;
}

.pk-spatial-candidate:last-child {
    border-bottom: 0;
}

.pk-spatial-source {
    line-height: 1.6;
}

/* IAS PK FACILITY RECOMMENDATION STYLE V1 */

.pk-facility-recommendation {
    display: grid;
    gap: 10px;
    border-top: 1px solid #dfe7f0;
    padding-top: 12px;
    margin-top: 4px;
    min-width: 0;
}

.pk-facility-summary-grid {
    display: grid;
    grid-template-columns: repeat(3,minmax(0,1fr));
    gap: 6px;
}

.pk-facility-summary-grid > div {
    padding: 8px;
    border: 1px solid #e2e8f0;
    border-radius: 7px;
    background: #f8fafc;
    min-width: 0;
}

.pk-facility-summary-grid b {
    display: block;
    margin-top: 4px;
    font-size: 16px;
    color: #173651;
}

.pk-facility-result-distance {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 8px;
    font-size: 11px;
}

.pk-facility-result-distance b {
    color: #173651;
}

.pk-facility-recommendation .pk-spatial-message p {
    margin: 6px 0;
    overflow-wrap: anywhere;
}

.gsd-routing-panel {
    display: grid;
    gap: 9px;
    padding: 12px;
    background: #f8fafc;
    border: 1px solid #dfe7f0;
    border-radius: 9px;
    min-width: 0;
}

.gsd-routing-title {
    font-size: 13px;
    font-weight: 700;
    color: #173651;
}

.gsd-routing-subtitle,
.gsd-routing-status,
.gsd-routing-disclaimer,
.gsd-routing-attribution {
    font-size: 11px;
    color: #64748b;
    line-height: 1.55;
}

.gsd-routing-button {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-height: 34px;
    padding: 7px 12px;
    border: 1px solid #0d9488;
    border-radius: 7px;
    background: #0d9488;
    color: #fff;
    font-family: inherit;
    font-size: 11px;
    font-weight: 700;
    cursor: pointer;
}

.gsd-routing-secondary {
    background: #fff;
    color: #0f766e;
}

.gsd-routing-button:disabled {
    opacity: .5;
    cursor: not-allowed;
}

.gsd-routing-metrics {
    display: grid;
    grid-template-columns: repeat(2,minmax(0,1fr));
    gap: 8px;
}

.gsd-routing-metric {
    padding: 9px;
    border-radius: 7px;
    border: 1px solid #e2e8f0;
    background: #fff;
    min-width: 0;
}

.gsd-routing-metric small {
    display: block;
    color: #64748b;
    font-size: 10px;
}

.gsd-routing-metric strong {
    display: block;
    margin-top: 4px;
    font-size: 15px;
    color: #173651;
    overflow-wrap: anywhere;
}

/* IAS PK MULTIMODAL SEGMENTS STYLE V1 */

.pk-journey-card {
    display: grid;
    gap: 9px;
    padding: 12px;
    margin-top: 12px;
    border: 1px solid #dfe7f0;
    border-radius: 8px;
    background: #f8fafc;
    color: #173651;
    font-size: 12px;
}

.pk-journey-card small {
    display: block;
    color: #64748b;
    font-size: 11px;
    line-height: 1.6;
}

.pk-journey-card p {
    margin: 0 !important;
}

.pk-journey-steps {
    display: grid;
    gap: 0;
    padding: 8px 0;
}

.pk-journey-node {
    display: flex;
    align-items: center;
    gap: 9px;
    min-height: 24px;
    overflow-wrap: anywhere;
}

.pk-journey-node-dot {
    flex: 0 0 9px;
    width: 9px;
    height: 9px;
    border-radius: 50%;
}

.pk-journey-leg {
    margin-left: 4px;
    padding: 12px 0 12px 14px;
    border-left: 2px dashed;
    color: #64748b;
    font-size: 11px;
}

.pk-journey-mode-buttons {
    display: flex;
    flex-wrap: wrap;
    gap: 6px;
}

.pk-journey-mode-button {
    padding: 6px 12px;
    background: #fff;
    color: #173651;
    border: 1px solid #dfe7f0;
    border-radius: 6px;
    font: inherit;
    cursor: pointer;
}

.pk-journey-mode-button[aria-pressed="true"] {
    background: #173651;
    color: #fff;
    border-color: #173651;
}

.pk-journey-segment:hover {
    stroke-opacity: 1;
    stroke-width: 3.5;
}

/* END IAS PK MULTIMODAL SEGMENTS STYLE V1 */

/* IAS COMMODITY DETAIL V4 */
#pk-interactive-card .pk-commodity-detail-note {
    font-size: 12px;
    line-height: 1.5;
    color: #526b80;
    margin: 6px 0;
}
#pk-interactive-card .pk-commodity-detail-body { padding: 10px 12px; }
#pk-interactive-card .pk-commodity-detail-sector {
    font-weight: 700;
    font-size: 12px;
    color: #164e63;
    background: #eff7fa;
    border-radius: 5px;
    padding: 7px 9px;
    margin: 8px 0 3px;
}
#pk-interactive-card .pk-commodity-detail-row {
    display: flex;
    justify-content: space-between;
    align-items: baseline;
    gap: 10px;
    padding: 8px 3px;
    border-bottom: 1px solid #e6edf3;
    font-size: 12px;
    overflow-wrap: anywhere;
}
#pk-interactive-card .pk-commodity-detail-row strong {
    color: #0e7490;
    text-align: right;
}

/* IAS OVERVIEW INSIDE DETAIL CARD V3 */
#pk-overview-open[hidden],
#pk-interactive-card .pk-embedded-overview[hidden],
#pk-interactive-card .pk-interactive-section[hidden] {
    display: none !important;
}
#pk-interactive-card .pk-embedded-overview {
    margin: 16px 0;
    padding-top: 12px;
    border-top: 1px solid #e1e8ef;
    min-width: 0;
}
#pk-interactive-card .pk-overview-scope {
    margin: 0 0 9px;
    color: #526b80;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: .25px;
}
#pk-interactive-card .pk-external-overview {
    display: block;
    padding: 0;
    margin: 0;
    border: 0;
    background: transparent;
    box-shadow: none;
}
#pk-interactive-card .pk-overview-fold {
    min-width: 0;
    margin: 8px 0;
    border: 1px solid #dce5ee;
    border-radius: 9px;
    background: #fff;
}
#pk-interactive-card .pk-overview-fold > summary {
    cursor: pointer;
    padding: 12px;
    font-size: 13px;
    font-weight: 700;
    color: #18324f;
    background: #f4f8fa;
    border-radius: 8px;
}
#pk-interactive-card .pk-overview-fold[open] > summary {
    border-bottom: 1px solid #dce5ee;
    border-radius: 8px 8px 0 0;
}
#pk-interactive-card .pk-overview-fold > summary:focus-visible {
    outline: 2px solid #087f83;
    outline-offset: -2px;
}
#pk-interactive-card .pk-external-overview .pk-overview-header {
    margin: 0;
    padding: 12px 12px 0;
    border: 0;
}
#pk-interactive-card .pk-external-overview .pk-overview-header h2,
#pk-interactive-card .pk-external-overview .pk-commodity-header h3 {
    display: none;
}
#pk-interactive-card .pk-external-overview .pk-summary {
    margin: 0;
    padding: 12px;
    border: 0;
}
#pk-interactive-card .pk-external-overview .pk-stat-grid,
#pk-interactive-card .pk-external-overview .pk-distribution-grid {
    grid-template-columns: repeat(2, minmax(0, 1fr));
}
#pk-interactive-card .pk-external-overview .pk-commodity-section {
    height: auto;
    padding: 12px;
    border: 0;
}
#pk-interactive-card .pk-external-overview .pk-commodity-grid {
    flex: none;
    min-height: 0;
    max-height: 220px;
}
#pk-interactive-card .pk-node-analysis {
    margin: 0;
    border: 0;
    border-radius: 0;
}
#pk-interactive-card .pk-node-analysis-heading h3 {
    display: none;
}
#pk-interactive-card .pk-node-analysis-header {
    padding: 12px;
    flex-wrap: wrap;
}
#pk-interactive-card .pk-node-analysis-grid {
    grid-template-columns: minmax(0, 1fr);
}
#pk-interactive-card .pk-node-panel {
    padding: 12px;
}
#pk-interactive-card .pk-node-panel + .pk-node-panel {
    border-left: 0;
    border-top: 1px solid #e8edf3;
}
#pk-interactive-card .pk-node-analysis-footer {
    padding: 12px;
}
/* IAS V7: explicit focus affordance for recommendation rows. */
.pk-detail-map-focus {
    border: 0;
    padding: 2px 0;
    background: transparent;
    color: #087f83;
    font: inherit;
    font-weight: 600;
    text-align: left;
    text-decoration: underline;
    text-underline-offset: 3px;
    cursor: pointer;
    max-width: 100%;
    overflow-wrap: anywhere;
}
.pk-detail-map-focus:hover { color: #164e63; }
.pk-detail-map-focus:focus-visible { outline: 2px solid #087f83; outline-offset: 3px; }
/* IAS V6: detail wilayah dan analisis filter memiliki ruang tersendiri. */
#pk-interactive-card .pk-direction-stats {
    display: none;
}
#pk-interactive-card .pk-interactive-commodity-extra {
    margin: 8px 0 14px;
}
#pk-interactive-card .pk-region-fold {
    margin: 10px 0;
    padding: 0;
    border: 1px solid #dce5ee;
    border-radius: 10px;
    background: #fff;
    overflow: hidden;
}
#pk-interactive-card .pk-region-fold > summary {
    cursor: pointer;
    padding: 12px;
    color: #18324f;
    background: #f4f8fa;
    font-size: 14px;
    line-height: 1.5;
}
#pk-interactive-card .pk-region-fold > summary > span {
    display: block;
    margin: 3px 0 0 18px;
    font-size: 12px;
    color: #64778c;
}
#pk-interactive-card .pk-region-fold > summary:focus-visible {
    outline: 2px solid #087f83;
    outline-offset: -2px;
}
#pk-interactive-card .pk-region-fold-content {
    padding: 0 10px 10px;
}
#pk-interactive-card .pk-region-fold[open] > summary {
    border-bottom: 1px solid #dce5ee;
}


/* ==================================================
   IAS DETAIL SIMPUL VISUAL V10
   CSS ONLY - NO FUNCTION CHANGES
================================================== */

#pk-interactive-card {
    --detail-ink: #18324f;
    --detail-muted: #64748b;
    --detail-accent: #087f83;
    --detail-border: #dce5ee;
    border-radius: 18px;
    box-shadow: 0 18px 48px rgba(15, 35, 55, .17);
}

/* HEADER */

#pk-interactive-card .pk-interactive-header {
    padding: 20px;
    background: linear-gradient(135deg, #f0faf9, #ffffff 80%);
    border-bottom: 1px solid #dce8ed;
    gap: 13px;
}

#pk-interactive-card .pk-interactive-pin {
    width: 44px;
    height: 44px;
    border-radius: 12px;
    background: #dff2ef;
    color: #087f83;
}

#pk-interactive-card .pk-interactive-pin svg {
    width: 23px;
    height: 23px;
}

#pk-interactive-card .pk-interactive-eyebrow {
    font-size: 10px;
    letter-spacing: 1.1px;
    font-weight: 750;
    color: #64748b;
}

#pk-interactive-card .pk-interactive-title {
    font-size: 21px;
    font-weight: 800;
    line-height: 1.35;
    color: var(--detail-ink);
}

#pk-interactive-card .pk-interactive-subtitle {
    font-size: 13px;
    color: var(--detail-muted);
}

#pk-interactive-card .pk-interactive-close {
    border-radius: 9px;
}

/* AREA SCROLL */

#pk-interactive-card .pk-interactive-scroll {
    background: #ffffff;
    scrollbar-width: thin;
    scrollbar-color: #c4d3de transparent;
}

/* STATISTIK SIMPUL */

#pk-interactive-card .pk-interactive-stats {
    gap: 10px;
}

#pk-interactive-card .pk-interactive-stat {
    padding: 14px 16px;
    border-radius: 12px;
    border: 1px solid #dce5ee;
    border-top: 3px solid #94a9bf;
    background: linear-gradient(150deg, #ffffff, #f3f7fa);
    box-shadow: 0 3px 8px rgba(24, 50, 79, .025);
}

#pk-interactive-card .pk-interactive-stat.out {
    border-color: #cce5e1;
    border-top-color: #0d9488;
    background: linear-gradient(150deg, #ffffff, #edf8f6);
}

#pk-interactive-card .pk-interactive-stat.in {
    border-color: #d8e6f5;
    border-top-color: #4389c6;
    background: linear-gradient(150deg, #ffffff, #eff6fd);
}

#pk-interactive-card .pk-interactive-stat span {
    font-size: 12px;
    font-weight: 650;
    color: #64748b;
}

#pk-interactive-card .pk-interactive-stat strong {
    font-size: 30px;
    font-weight: 800;
    letter-spacing: -.6px;
    margin-top: 7px;
}

/* JUDUL SECTION */

#pk-interactive-card .pk-interactive-section {
    border-top-color: #e1e8ef;
    margin-top: 18px;
    padding-top: 17px;
}

#pk-interactive-card .pk-interactive-section-title {
    font-size: 15px;
    font-weight: 800;
    color: var(--detail-ink);
    letter-spacing: -.15px;
    margin-bottom: 12px;
}

/* MODA TRANSPORTASI */

#pk-interactive-card .pk-interactive-tags {
    gap: 8px;
}

#pk-interactive-card .pk-interactive-tag {
    border-radius: 9px;
    background: #f7f9fc;
    padding: 8px 12px;
    font-size: 13px;
    font-weight: 650;
    border-color: #dce5ee;
    color: #40566c;
}

#pk-interactive-card .pk-interactive-moda-line {
    width: 18px;
    height: 4px;
    border-radius: 6px;
}

/* POTENSI UNGGULAN DAERAH ASAL */

#pk-interactive-card .pk-interactive-commodity-extra {
    margin-top: 15px;
    margin-bottom: 18px;
}

#pk-interactive-card .pk-interactive-commodity-extra > .pk-overview-fold {
    border: 1px solid #cce2e3;
    border-radius: 12px;
    background: #ffffff;
}

#pk-interactive-card .pk-interactive-commodity-extra > .pk-overview-fold > summary {
    padding: 14px;
    background: #edf7f7;
    color: #155e63;
    font-size: 14px;
    font-weight: 750;
}

#pk-interactive-card .pk-commodity-detail-list {
    padding: 12px;
}

#pk-interactive-card .pk-commodity-detail-note {
    font-size: 12px;
    line-height: 1.65;
    color: #64748b;
    margin: 4px 0 12px;
}

#pk-interactive-card .pk-commodity-report {
    border-radius: 10px;
    border-color: #dce5ee;
}

#pk-interactive-card .pk-commodity-report > summary {
    background: #f5f8fb;
    padding: 12px;
    font-size: 13px;
    color: #18324f;
}

#pk-interactive-card .pk-commodity-detail-body {
    padding: 14px;
}

#pk-interactive-card .pk-commodity-detail-sector {
    background: #eff6f7;
    color: #155e63;
    font-size: 12px;
    font-weight: 750;
    padding: 8px 10px;
    border-radius: 7px;
    margin-top: 8px;
}

#pk-interactive-card .pk-commodity-detail-row {
    padding: 9px 5px;
    font-size: 13px;
}

#pk-interactive-card .pk-commodity-detail-row strong {
    color: #087f83;
    font-weight: 750;
}

/* FILTER ARAH KONEKTIVITAS */

#pk-interactive-card .pk-direction-control-label {
    color: #64748b;
    font-size: 12px;
    font-weight: 650;
}

#pk-interactive-card .pk-direction-switch {
    background: #eef3f7;
    border: 1px solid #dce5ee;
    border-radius: 11px;
    padding: 5px;
    gap: 5px;
}

#pk-interactive-card .pk-direction-switch button {
    border-radius: 8px;
    font-size: 12px;
    font-weight: 700;
}

#pk-interactive-card .pk-direction-switch button[aria-pressed="true"] {
    background: #ffffff;
    color: #087f83;
    box-shadow: 0 2px 7px rgba(24, 50, 79, .09);
}

#pk-interactive-card .pk-direction-hint {
    background: #f3f8fb;
    border: 1px solid #e0e9f0;
    border-radius: 8px;
    padding: 10px 12px;
    font-size: 12px;
    line-height: 1.6;
    color: #64748b;
}

/* KELOMPOK HUBUNGAN */

#pk-interactive-card .pk-interactive-body .pk-direction {
    border-radius: 13px;
    padding: 13px;
    margin-top: 15px;
}

#pk-interactive-card .pk-direction-out {
    background: #f4faf9;
    border-color: #dcece8;
}

#pk-interactive-card .pk-direction-in {
    background: #f3f7fc;
    border-color: #dce6f2;
}

/* CARD DAERAH TUJUAN */

#pk-interactive-card .pk-region-fold {
    border: 1px solid #d8e3ec;
    border-radius: 12px;
    margin: 10px 0;
    padding: 0;
    background: #ffffff;
    box-shadow: 0 3px 8px rgba(24, 50, 79, .035);
}

#pk-interactive-card .pk-region-fold > summary {
    background: #ffffff;
    color: #18324f;
    padding: 14px;
    font-size: 14px;
    font-weight: 700;
    line-height: 1.5;
}

#pk-interactive-card .pk-region-fold > summary:hover {
    background: #f1f8f8;
    color: #087f83;
}

#pk-interactive-card .pk-region-fold[open] {
    border-color: #b8d8d9;
}

#pk-interactive-card .pk-region-fold[open] > summary {
    background: #eaf5f5;
    color: #155e63;
    border-bottom-color: #d1e6e6;
}

#pk-interactive-card .pk-region-fold > summary > span {
    color: #64748b;
    font-size: 12px;
    font-weight: 500;
    margin-top: 5px;
}

#pk-interactive-card .pk-region-fold-content {
    padding: 10px;
}

/* LAPORAN INDUK */

#pk-interactive-card .pk-region-fold .pk-report-card {
    background: #ffffff;
    border: 1px solid #e0e7ee;
    border-radius: 10px;
    padding: 14px;
    margin: 0 0 10px;
}

#pk-interactive-card .pk-region-fold .pk-report-card:last-child {
    margin-bottom: 0;
}

#pk-interactive-card .pk-region-fold .pk-report-number {
    font-size: 10px;
    font-weight: 750;
    letter-spacing: 1px;
    color: #71849a;
    text-transform: uppercase;
}

#pk-interactive-card .pk-region-fold .pk-report-card p {
    font-size: 13px;
    line-height: 1.65;
    margin: 6px 0;
    color: #52677d;
}

#pk-interactive-card .pk-region-fold .pk-report-card p strong {
    color: #18324f;
    font-weight: 750;
}

/* TOMBOL LIHAT RUTE */

#pk-interactive-card .pk-region-fold .pk-report-mode {
    margin-top: 8px;
    padding-top: 8px;
    border-top-color: #e2e9ef;
}

#pk-interactive-card .pk-region-fold .pk-report-focus {
    background: #edf7f7;
    border: 1px solid #c5e1e1;
    color: #087f83;
    border-radius: 9px;
    padding: 11px 13px;
    font-size: 13px;
    font-weight: 750;
    margin-top: 5px;
    transition: background .15s ease, border-color .15s ease;
}

#pk-interactive-card .pk-region-fold .pk-report-focus:hover {
    background: #dff1ef;
    border-color: #8fc6c2;
    color: #075e62;
}

#pk-interactive-card .pk-region-fold .pk-report-focus:focus-visible {
    outline: 2px solid #087f83;
    outline-offset: 2px;
}

/* TABEL KOMODITAS */

#pk-interactive-card .pk-region-fold table {
    border: 1px solid #dce5ee;
    border-collapse: separate;
    border-spacing: 0;
    border-radius: 10px;
    margin-top: 14px;
    background: #ffffff;
    font-size: 13px;
}

#pk-interactive-card .pk-region-fold table th {
    background: #eef4f8;
    font-size: 12px;
    font-weight: 750;
    color: #40566c;
    padding: 11px 10px;
}

#pk-interactive-card .pk-region-fold table th:first-child {
    border-top-left-radius: 9px;
}

#pk-interactive-card .pk-region-fold table th:last-child {
    border-top-right-radius: 9px;
}

#pk-interactive-card .pk-region-fold table td {
    padding: 11px 10px;
    border-bottom-color: #edf1f5;
    font-size: 13px;
    line-height: 1.6;
}

#pk-interactive-card .pk-region-fold table tbody tr:nth-child(even) {
    background: #f8fafc;
}

#pk-interactive-card .pk-region-fold table tbody tr:last-child td {
    border-bottom: 0;
}

#pk-interactive-card .pk-region-fold table th:last-child,
#pk-interactive-card .pk-region-fold table td:last-child {
    text-align: right;
}

#pk-interactive-card .pk-region-fold table td:last-child {
    color: #087f83;
    font-weight: 750;
    font-variant-numeric: tabular-nums;
}

/* FOOTER */

#pk-interactive-card .pk-interactive-footer {
    background: #f5f8fb;
    border-top: 1px solid #dce5ee;
    color: #64748b;
    font-size: 11px;
    padding: 12px 18px;
}

/* END IAS DETAIL SIMPUL VISUAL V10 */



/* ==================================================
   IAS FILTER VISUAL V11
   CSS ONLY - NO FUNCTION CHANGES
================================================== */

#pk-filterbar {
    --filter-ink: #183a5c;
    --filter-muted: #64748b;
    --filter-accent: #087f83;
    --filter-border: #dce5ee;
    padding: 16px 18px;
    border: 1px solid #dce6ed;
    border-radius: 16px;
    background: rgba(255, 255, 255, .98);
    box-shadow: 0 12px 36px rgba(24, 50, 79, .14);
}

/* FILTER UTAMA */

#pk-filterbar .pk-fb-main {
    display: flex;
    align-items: flex-end;
    flex-wrap: wrap;
    gap: 12px;
}

#pk-filterbar .pk-fb-main > .pk-field {
    flex: 1 1 135px;
    min-width: 120px;
    max-width: none;
}

#pk-filterbar .pk-fb-main > .pk-fb-search {
    flex: 1.6 1 220px;
    min-width: 180px;
}

#pk-filterbar .pk-fb-main > .pk-fb-klas {
    flex: 0 1 auto;
    min-width: 0;
}

/* LABEL DAN INPUT */

#pk-filterbar .pk-field label {
    font-size: 11px;
    font-weight: 700;
    color: #52677d;
    letter-spacing: .05px;
    margin-bottom: 7px;
    line-height: 1.4;
}

#pk-filterbar input:not([type="checkbox"]):not([type="radio"]),
#pk-filterbar select {
    min-height: 40px;
    border: 1px solid #d9e3ed;
    border-radius: 9px;
    background-color: #f8fafc;
    color: #183a5c;
    font-size: 12px;
    font-weight: 550;
    padding: 9px 12px;
    box-shadow: none;
    transition: border-color .15s ease,
                background-color .15s ease,
                box-shadow .15s ease;
}

#pk-filterbar select {
    padding-right: 30px;
}

#pk-filterbar input:not([type="checkbox"]):not([type="radio"]):hover,
#pk-filterbar select:hover {
    border-color: #b8cbdc;
    background-color: #ffffff;
}

#pk-filterbar input:not([type="checkbox"]):not([type="radio"]):focus,
#pk-filterbar select:focus {
    border-color: #73b9bb;
    background-color: #ffffff;
    box-shadow: 0 0 0 3px rgba(8, 127, 131, .09);
}

#pk-filterbar input::placeholder {
    color: #94a3b8;
    font-weight: 400;
}

/* SEARCH */

#pk-filterbar #pk-search {
    padding-left: 34px;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='%23768ba1' stroke-width='1.8' stroke-linecap='round'%3E%3Ccircle cx='11' cy='11' r='7'/%3E%3Cpath d='m20 20-4-4'/%3E%3C/svg%3E");
    background-position: 11px center;
    background-repeat: no-repeat;
}

#pk-filterbar .pk-search-results {
    border-radius: 11px;
    border-color: #dce5ee;
    box-shadow: 0 14px 30px rgba(24, 50, 79, .16);
}

/* KLASIFIKASI DAERAH */

#pk-filterbar #pk-klas {
    gap: 6px;
    flex-wrap: wrap;
}

#pk-filterbar #pk-klas .pk-toggle {
    min-height: 40px;
    border-radius: 9px;
    padding: 8px 12px;
    font-size: 12px;
    font-weight: 700;
}

/* TOMBOL FILTER */

#pk-filterbar .pk-fb-btn,
#pk-filterbar .pk-reset-filter {
    min-height: 40px;
    border-radius: 9px;
    padding: 9px 14px;
    font-size: 12px;
    font-weight: 700;
    transition: background-color .15s ease,
                border-color .15s ease;
}

#pk-filterbar .pk-fb-btn {
    background: #edf4f8;
    border-color: #d5e3ee;
    color: #183a5c;
}

#pk-filterbar .pk-fb-btn:hover {
    background: #e1edf4;
}

#pk-filterbar .pk-fb-btn.is-open,
#pk-filterbar .pk-fb-btn[aria-expanded="true"] {
    background: #183a5c;
    border-color: #183a5c;
    color: #ffffff;
}

#pk-filterbar .pk-reset-filter {
    background: #ffffff;
    border-color: #dce5ee;
    color: #52677d;
}

#pk-filterbar .pk-reset-filter:hover {
    background: #fff5f5;
    border-color: #edcaca;
    color: #b45353;
}

/* FILTER TAMBAHAN */

#pk-filterbar .pk-fb-more {
    margin-top: 15px;
    padding: 14px;
    border: 1px solid #e0e8ef;
    border-radius: 12px;
    background: #f7f9fc;
    gap: 12px;
    align-items: flex-start;
}

#pk-filterbar .pk-fb-more[hidden] {
    display: none !important;
}

#pk-filterbar .pk-fb-more > .pk-field {
    flex: 1 1 160px;
    min-width: 140px;
    max-width: 240px;
}

#pk-filterbar .pk-fb-more > .pk-period-field {
    flex: 1 1 280px;
    max-width: 340px;
}

#pk-filterbar .pk-fb-more input:not([type="checkbox"]):not([type="radio"]),
#pk-filterbar .pk-fb-more select {
    background-color: #ffffff;
}

/* PEMBATAS TAMPILAN PETA */

#pk-filterbar .pk-fb-sep {
    flex: 1 0 100%;
    display: flex;
    align-items: center;
    gap: 10px;
    margin: 4px 0 0;
    padding: 12px 0 2px;
    border-top: 1px solid #dce5ee;
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 1.2px;
    color: #155e63;
}

#pk-filterbar .pk-fb-sep::before {
    content: "";
    width: 4px;
    height: 15px;
    border-radius: 4px;
    background: #087f83;
}

/* RADIUS ANALISIS */

#pk-filterbar .pk-field.pk-spatial-radius-field {
    flex: 0 1 140px;
    max-width: 160px;
}

/* LAYER FASILITAS */

#pk-filterbar .pk-field.pk-facility-field {
    flex: 1 1 650px !important;
    max-width: none !important;
    min-width: 0 !important;
}

#pk-filterbar .pk-facility-controls {
    gap: 12px;
}

#pk-filterbar .pk-facility-toggle-field {
    flex: 0 1 170px;
    min-width: 155px;
}

#pk-filterbar #pk-facility-options {
    gap: 12px;
    flex: 1 1 450px;
    min-width: 0;
}

#pk-filterbar #pk-facility-options[hidden] {
    display: none !important;
}

#pk-filterbar .pk-facility-source-field {
    flex: 1 1 165px;
    min-width: 140px;
    max-width: 220px;
}

#pk-filterbar .pk-facility-mode-field {
    flex: 2 1 300px;
    min-width: 0;
}

/* CHECKBOX LAYER */

#pk-filterbar .pk-facility-switch {
    height: 40px;
    min-height: 40px;
    padding: 0 11px;
    border-radius: 9px;
    border-color: #d9e3ed;
    background: #ffffff;
    color: #40566c;
    font-size: 12px;
    font-weight: 650;
}

#pk-filterbar .pk-facility-switch:has(input:checked) {
    background: #edf7f6;
    border-color: #badbd8;
    color: #155e63;
}

#pk-filterbar .pk-facility-field input[type="checkbox"] {
    accent-color: #087f83;
}

/* JENIS FASILITAS */

#pk-filterbar .pk-facility-modes {
    gap: 7px;
    min-height: 40px;
}

#pk-filterbar .pk-facility-chip {
    min-height: 40px;
    padding: 8px 10px;
    border-radius: 9px;
    border-color: #dce5ee;
    background: #ffffff;
    font-size: 11px;
    font-weight: 650;
    transition: background-color .15s ease,
                border-color .15s ease;
}

#pk-filterbar .pk-facility-chip:hover {
    border-color: #a9c8ce;
    background: #f0f8f8;
}

#pk-filterbar .pk-facility-chip:has(input:checked) {
    background: #edf7f6;
    border-color: #bddbd9;
    color: #155e63;
}

#pk-filterbar .pk-facility-dot {
    width: 8px;
    height: 8px;
    flex: 0 0 8px;
    box-shadow: 0 0 0 2px rgba(100, 116, 139, .08);
}

/* INFORMASI JUMLAH FASILITAS */

#pk-filterbar .pk-facility-meta {
    padding: 8px 10px;
    margin-top: 0;
    gap: 10px;
    border: 1px solid #e0e8ef;
    border-radius: 8px;
    background: #ffffff;
}

#pk-filterbar .pk-facility-meta strong {
    color: #087f83;
    font-weight: 750;
    font-size: 12px;
}

#pk-filterbar .pk-facility-meta small {
    color: #64748b;
    font-size: 10px;
}

/* PERIODE KHUSUS */

#pk-filterbar .pk-period-dates {
    gap: 10px;
    margin-top: 10px;
}

#pk-filterbar .pk-period-apply {
    border-radius: 8px;
    min-height: 36px;
}

/* RESPONSIVE */

@media (max-width: 1200px) {

    #pk-filterbar .pk-fb-main {
        gap: 10px;
    }

    #pk-filterbar .pk-fb-main > .pk-field {
        flex: 1 1 145px;
    }

    #pk-filterbar .pk-fb-main > .pk-fb-search {
        flex: 2 1 220px;
    }
}

@media (max-width: 768px) {

    #pk-filterbar {
        padding: 12px;
    }

    #pk-filterbar .pk-fb-main > .pk-field,
    #pk-filterbar .pk-fb-more > .pk-field {
        flex: 1 1 135px;
        min-width: 120px;
        max-width: none;
    }

    #pk-filterbar .pk-fb-main > .pk-fb-search {
        flex: 1 1 100%;
    }

    #pk-filterbar .pk-fb-more {
        padding: 10px;
    }

    #pk-filterbar .pk-facility-toggle-field,
    #pk-filterbar .pk-facility-source-field,
    #pk-filterbar .pk-facility-mode-field {
        flex: 1 1 100%;
        max-width: none;
    }
}

/* END IAS FILTER VISUAL V11 */



/* ==================================================
   IAS FILTER COMPACT V12
   LAYOUT ONLY - NO FUNCTION CHANGES
================================================== */

#pk-filterbar {
    padding: 12px 14px;
    border-radius: 14px;
}

/* FILTER UTAMA */

#pk-filterbar .pk-fb-main {
    display: grid;
    grid-template-columns:
        minmax(180px, 1.65fr)
        minmax(115px, 1fr)
        repeat(4, minmax(105px, 1fr))
        auto auto;
    gap: 8px;
    align-items: end;
}

#pk-filterbar .pk-fb-main > .pk-field {
    width: auto;
    min-width: 0;
    max-width: none;
    margin: 0;
}

#pk-filterbar .pk-field label {
    font-size: 11px;
    margin-bottom: 5px;
    line-height: 1.3;
}

#pk-filterbar input:not([type="checkbox"]):not([type="radio"]),
#pk-filterbar select {
    min-height: 36px;
    height: 36px;
    padding-top: 6px;
    padding-bottom: 6px;
    font-size: 12px;
}

#pk-filterbar #pk-klas .pk-toggle,
#pk-filterbar .pk-fb-btn,
#pk-filterbar .pk-reset-filter {
    min-height: 36px;
    padding: 6px 10px;
    font-size: 11px;
}

/* FILTER TAMBAHAN */

#pk-filterbar .pk-fb-more:not([hidden]) {
    display: grid;
    grid-template-columns: repeat(12, minmax(0, 1fr));
    gap: 9px;
    padding: 10px;
    margin-top: 10px;
    align-items: end !important;
    border-radius: 11px;
}

#pk-filterbar .pk-fb-more > .pk-field {
    grid-column: span 3;
    width: auto;
    min-width: 0;
    max-width: none;
    margin: 0;
}

/* JARAK DAN PERIODE */

#pk-filterbar .pk-fb-more > .pk-field:has(#pk-jarak) {
    grid-column: span 4;
}

#pk-filterbar .pk-fb-more > .pk-period-field {
    grid-column: span 8;
    max-width: none;
    min-width: 0;
}

#pk-filterbar .pk-fb-more:has(#pk-status-monitoring)
    > .pk-field:has(#pk-jarak),

#pk-filterbar .pk-fb-more:has(#pk-status-monitoring)
    > .pk-field:has(#pk-status-monitoring) {
    grid-column: span 3;
}

#pk-filterbar .pk-fb-more:has(#pk-status-monitoring)
    > .pk-period-field {
    grid-column: span 6;
}

/* PEMISAH TAMPILAN PETA */

#pk-filterbar .pk-fb-sep {
    grid-column: 1 / -1;
    padding: 9px 0 1px;
    margin: 0;
    border-top: 1px solid #dce5ee;
    font-size: 10px;
    letter-spacing: 1px;
}

/* PENGATURAN RADIUS */

#pk-filterbar .pk-fb-more > .pk-spatial-radius-field {
    grid-column: span 2;
    max-width: none;
}

/* LAYER FASILITAS */

#pk-filterbar .pk-fb-more > .pk-facility-field {
    grid-column: span 7;
    width: auto !important;
    min-width: 0 !important;
    max-width: none !important;
}

#pk-filterbar .pk-facility-controls {
    display: grid;
    grid-template-columns: minmax(125px, .9fr) minmax(0, 3fr);
    align-items: start;
    gap: 8px;
}

#pk-filterbar .pk-facility-toggle-field {
    min-width: 0;
    max-width: none;
}

#pk-filterbar #pk-facility-options:not([hidden]) {
    display: grid;
    grid-template-columns: minmax(110px, 1fr) minmax(0, 2.4fr);
    align-items: start;
    gap: 7px;
}

#pk-filterbar .pk-facility-source-field,
#pk-filterbar .pk-facility-mode-field {
    width: auto;
    max-width: none;
    min-width: 0;
}

#pk-filterbar .pk-facility-switch {
    height: 36px;
    min-height: 36px;
    padding: 0 8px;
    font-size: 11px;
    white-space: normal;
}

#pk-filterbar .pk-facility-modes {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 4px;
    min-height: 0;
}

#pk-filterbar .pk-facility-chip {
    min-height: 24px;
    padding: 4px 6px;
    border-radius: 6px;
    font-size: 10px;
    gap: 4px;
}

/* JUMLAH FASILITAS TANPA KOTAK PANJANG */

#pk-filterbar .pk-facility-meta {
    grid-column: 1 / -1;
    border: 0;
    background: transparent;
    padding: 0 2px;
    margin: 0;
    min-height: 0;
    gap: 8px;
    line-height: 1.4;
}

#pk-filterbar .pk-facility-meta strong {
    font-size: 11px;
}

#pk-filterbar .pk-facility-meta small {
    font-size: 10px;
}

#pk-filterbar #pk-facility-detail:not(:empty) {
    grid-column: 1 / -1;
}

/* LAYER NONAKTIF TETAP TERSEMBUNYI */

#pk-filterbar #pk-fb-more[hidden],
#pk-filterbar #pk-facility-options[hidden] {
    display: none !important;
}

/* DESKTOP MENENGAH */

@media (max-width: 1200px) {

    #pk-filterbar .pk-fb-main {
        grid-template-columns: repeat(4, minmax(0, 1fr));
    }

    #pk-filterbar .pk-fb-more > .pk-facility-field {
        grid-column: 1 / -1;
    }

    #pk-filterbar .pk-facility-controls {
        grid-template-columns: minmax(150px, 1fr) 4fr;
    }

    #pk-filterbar .pk-facility-modes {
        grid-template-columns: repeat(4, minmax(0, 1fr));
    }
}

/* LAYAR KECIL */

@media (max-width: 768px) {

    #pk-filterbar .pk-fb-main {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    #pk-filterbar .pk-fb-main > .pk-fb-search {
        grid-column: 1 / -1;
    }

    #pk-filterbar .pk-fb-more > .pk-field {
        grid-column: span 6;
    }

    #pk-filterbar .pk-fb-more > .pk-period-field {
        grid-column: 1 / -1;
    }

    #pk-filterbar .pk-facility-controls,
    #pk-filterbar #pk-facility-options:not([hidden]) {
        grid-template-columns: minmax(0, 1fr);
    }

    #pk-filterbar .pk-facility-modes {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

/* END IAS FILTER COMPACT V12 */



/* ==================================================
   IAS FILTER ALIGNMENT V13
   CSS ONLY - NO FUNCTION CHANGES
================================================== */

#pk-filterbar .pk-fb-main {
    align-items: end;
    column-gap: 8px;
    row-gap: 10px;
}

/* Seragamkan posisi label */

#pk-filterbar .pk-fb-main > .pk-field {
    align-self: end;
    min-width: 0;
    margin: 0;
}

#pk-filterbar .pk-fb-main .pk-field > label {
    display: flex;
    align-items: flex-end;
    min-height: 28px;
    line-height: 14px;
    margin: 0 0 6px;
    padding: 0;
    font-size: 11px;
    font-weight: 650;
}

/* Seragamkan seluruh input dan tombol */

#pk-filterbar .pk-fb-main input:not([type="checkbox"]):not([type="radio"]),
#pk-filterbar .pk-fb-main select,
#pk-filterbar .pk-fb-main .pk-toggle,
#pk-filterbar .pk-fb-main .pk-fb-btn,
#pk-filterbar .pk-fb-main .pk-reset-filter {
    box-sizing: border-box;
    height: 38px !important;
    min-height: 38px !important;
    max-height: 38px !important;
    margin-top: 0;
    margin-bottom: 0;
    border-radius: 8px;
    font-size: 11px;
}

/* Input dan dropdown */

#pk-filterbar .pk-fb-main input:not([type="checkbox"]):not([type="radio"]),
#pk-filterbar .pk-fb-main select {
    width: 100%;
    padding-top: 0;
    padding-bottom: 0;
    line-height: normal;
}

/* Posisi teks tombol */

#pk-filterbar .pk-fb-main .pk-toggle,
#pk-filterbar .pk-fb-main .pk-fb-btn,
#pk-filterbar .pk-fb-main .pk-reset-filter {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding-top: 0;
    padding-bottom: 0;
    white-space: nowrap;
    line-height: 1.2;
}

/* Klasifikasi */

#pk-filterbar #pk-klas {
    align-items: center;
    margin-bottom: 0;
}

/* Perbaikan proporsi desktop */

@media (min-width: 1201px) {

    #pk-filterbar .pk-fb-main {
        grid-template-columns:
            minmax(170px, 1.55fr)
            minmax(112px, 1fr)
            minmax(110px, 1fr)
            minmax(110px, 1fr)
            minmax(135px, 1.2fr)
            minmax(125px, 1.1fr)
            auto
            auto;
    }

}

/* END IAS FILTER ALIGNMENT V13 */

/* IAS JDIH COMPACT UI V2 */

#pk-filterbar .pk-fb-more > .pk-jdih-reference-field {
    grid-column: span 3;
    display: grid;
    grid-template-columns: minmax(0, 1fr);
    align-content: start;
    align-self: start;
    gap: 7px;
    min-width: 0;
    max-width: none;
    margin: 0;
    padding: 0;
}

#pk-filterbar .pk-jdih-reference-field > label:first-child {
    display: block;
    margin: 0 0 2px;
    color: #52677d;
    font-size: 11px;
    font-weight: 700;
    line-height: 1.4;
}

#pk-filterbar .pk-jdih-reference-field > label:not(:first-child) {
    display: flex;
    align-items: center;
    gap: 8px;
    min-height: 36px;
    margin: 0;
    padding: 7px 9px;
    border: 1px solid #dce5ee;
    border-radius: 8px;
    background: #fff;
    color: #183a5c;
    font-size: 11px;
    font-weight: 650;
}

#pk-filterbar .pk-jdih-reference-field input[type="checkbox"] {
    width: 15px;
    height: 15px;
    min-height: 15px;
    flex: 0 0 15px;
    margin: 0;
    accent-color: #087f83;
}

#pk-filterbar .pk-jdih-reference-field details {
    min-width: 0;
    margin: 0;
    border: 1px solid #dce5ee;
    border-radius: 8px;
    background: #fff;
    overflow: hidden;
}

#pk-filterbar .pk-jdih-reference-field summary {
    padding: 9px 10px;
    color: #183a5c;
    font-size: 11px;
    font-weight: 650;
    cursor: pointer;
    line-height: 1.4;
}

#pk-filterbar .pk-jdih-reference-field summary:hover {
    background: #f0f8f8;
}

#pk-filterbar .pk-jdih-reference-field details[open] summary {
    border-bottom: 1px solid #e2e8f0;
    background: #f7fafc;
}

#pk-filterbar .pk-jdih-reference-field input[type="search"] {
    display: block;
    box-sizing: border-box;
    width: calc(100% - 16px);
    height: 32px;
    min-height: 32px;
    margin: 8px;
    padding: 5px 9px;
    border: 1px solid #dce5ee;
    border-radius: 7px;
    font-size: 11px;
}

#pk-filterbar .pk-jdih-reference-field details > div {
    max-height: 145px;
    overflow-y: auto;
    padding: 0 8px 8px;
}

#pk-filterbar .pk-jdih-reference-field details > div p {
    margin: 0;
    padding: 6px 4px;
    border-bottom: 1px solid #edf1f5;
    color: #40566c;
    font-size: 10px;
    line-height: 1.5;
}

#pk-filterbar .pk-jdih-reference-field > small {
    display: block;
    margin-top: 2px;
    color: #64748b;
    font-size: 9px;
    line-height: 1.5;
}

@media (max-width: 1200px) {
    #pk-filterbar .pk-fb-more > .pk-jdih-reference-field {
        grid-column: span 6;
    }
}

@media (max-width: 768px) {
    #pk-filterbar .pk-fb-more > .pk-jdih-reference-field {
        grid-column: 1 / -1;
    }
}

/* END IAS JDIH COMPACT UI V2 */




/* ==================================================
   IAS MULTIMODA HORIZONTAL V16 FIX
   PRESENTATION ONLY
================================================== */

#pk-interactive-card .pk-journey-card,
#pk-detail .pk-journey-card {
    min-width: 0;
    border-radius: 12px;
    padding: 12px;
    gap: 10px;
    background: #f8fafc;
}

/* TIMELINE HORIZONTAL */

#pk-interactive-card .pk-journey-steps,
#pk-detail .pk-journey-steps {
    display: grid;
    grid-template-columns:
        minmax(75px, 1fr)
        minmax(65px, .85fr)
        minmax(75px, 1fr)
        minmax(65px, .85fr)
        minmax(75px, 1fr)
        minmax(65px, .85fr)
        minmax(75px, 1fr);
    align-items: center;
    gap: 5px;
    overflow-x: auto;
    min-width: 0;
    padding: 12px 2px;
    scrollbar-width: thin;
    scrollbar-color: #cbd5e1 transparent;
}

/* TITIK WILAYAH DAN FASILITAS */

#pk-interactive-card .pk-journey-node,
#pk-detail .pk-journey-node {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 8px;
    min-width: 0;
    min-height: 85px;
    padding: 10px 5px;
    background: #fff;
    border: 1px solid #dce5ed;
    border-radius: 10px;
    text-align: center;
    font-size: 11px;
    line-height: 1.5;
    overflow-wrap: anywhere;
}

#pk-interactive-card .pk-journey-node-dot,
#pk-detail .pk-journey-node-dot {
    flex: 0 0 12px;
    width: 12px;
    height: 12px;
    border-radius: 50%;
    box-shadow: 0 0 0 4px rgba(24, 50, 79, .07);
}

/* SEGMEN PENGHUBUNG */

#pk-interactive-card .pk-journey-leg,
#pk-detail .pk-journey-leg {
    position: relative;
    margin: 0;
    min-width: 0;
    padding: 8px 2px 12px;
    border-left: 0;
    border-bottom-width: 2px;
    border-bottom-style: dashed;
    font-size: 10px;
    line-height: 1.5;
    text-align: center;
    overflow-wrap: anywhere;
}

#pk-interactive-card .pk-journey-leg::after,
#pk-detail .pk-journey-leg::after {
    content: "";
    position: absolute;
    right: 0;
    bottom: -5px;
    width: 7px;
    height: 7px;
    border-top: 2px solid currentColor;
    border-right: 2px solid currentColor;
    transform: rotate(45deg);
    pointer-events: none;
}

/* ROUTING AKSES DARAT: DUA KOLOM */

#pk-interactive-card [data-pk-access-panel],
#pk-detail [data-pk-access-panel] {
    min-width: 0;
}

#pk-interactive-card [data-pk-access-panel] > .pk-journey-card,
#pk-detail [data-pk-access-panel] > .pk-journey-card {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    align-items: stretch;
    gap: 10px;
    margin: 0;
    padding: 12px;
    border: 1px solid #d8e5e9;
    background: #eef5f6;
    border-radius: 11px;
}

#pk-interactive-card [data-pk-access-panel] > .pk-journey-card > strong,
#pk-detail [data-pk-access-panel] > .pk-journey-card > strong {
    grid-column: 1 / -1;
    color: #18324f;
    font-size: 13px;
}

#pk-interactive-card [data-pk-access-panel] > .pk-journey-card > div,
#pk-detail [data-pk-access-panel] > .pk-journey-card > div {
    display: flex;
    flex-direction: column;
    gap: 7px;
    min-width: 0;
    padding: 11px;
    border: 1px solid #dce5ed;
    border-radius: 9px;
    background: #ffffff;
}

#pk-interactive-card [data-pk-access-panel] b,
#pk-detail [data-pk-access-panel] b {
    color: #18324f;
    font-size: 12px;
    line-height: 1.5;
}

#pk-interactive-card [data-pk-access-panel] small,
#pk-detail [data-pk-access-panel] small {
    font-size: 11px;
    line-height: 1.6;
    overflow-wrap: anywhere;
}

#pk-interactive-card [data-pk-access-panel] > .pk-journey-card > small,
#pk-detail [data-pk-access-panel] > .pk-journey-card > small {
    grid-column: 1 / -1;
}

#pk-interactive-card [data-pk-access-panel] button,
#pk-detail [data-pk-access-panel] button {
    width: 100%;
    margin-top: auto;
    min-height: 34px;
    padding: 7px;
    color: #087f83;
    background: #edf7f7;
    border: 1px solid #cce2e3;
    border-radius: 7px;
    font-size: 11px;
}

#pk-interactive-card [data-pk-access-panel] button:not(:disabled):hover,
#pk-detail [data-pk-access-panel] button:not(:disabled):hover {
    background: #dcefed;
}

/* TAB PILIHAN MODA */

#pk-interactive-card .pk-journey-mode-buttons,
#pk-detail .pk-journey-mode-buttons {
    display: flex;
    flex-wrap: wrap;
    gap: 5px;
    padding: 5px;
    border: 1px solid #dce5ed;
    border-radius: 9px;
    background: #eaf0f5;
}

#pk-interactive-card .pk-journey-mode-buttons button,
#pk-detail .pk-journey-mode-buttons button {
    flex: 1 1 90px;
    min-height: 34px;
    border-radius: 7px;
    font-weight: 650;
}

#pk-interactive-card .pk-journey-mode-buttons button[aria-pressed="true"],
#pk-detail .pk-journey-mode-buttons button[aria-pressed="true"] {
    background: #183a5c;
    border-color: #183a5c;
    color: #ffffff;
}

@media (max-width: 480px) {
    #pk-interactive-card [data-pk-access-panel] > .pk-journey-card,
    #pk-detail [data-pk-access-panel] > .pk-journey-card {
        grid-template-columns: minmax(0, 1fr);
    }
}

/* END IAS MULTIMODA HORIZONTAL V16 FIX */



/* ==================================================
   IAS JOURNEY VISUAL V17
   CSS ONLY - NO FUNCTION CHANGES
================================================== */

/* KARTU PERJALANAN */

#pk-interactive-card .pk-journey-card:has(> .pk-journey-steps),
#pk-detail .pk-journey-card:has(> .pk-journey-steps) {
    padding: 14px;
    border: 1px solid #dce5ed;
    border-radius: 14px;
    background: #ffffff;
    gap: 12px;
    min-width: 0;
}

/* JUDUL PERJALANAN */

#pk-interactive-card .pk-journey-card:has(> .pk-journey-steps) > strong,
#pk-detail .pk-journey-card:has(> .pk-journey-steps) > strong {
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 16px;
    font-weight: 800;
    color: #18324f;
    letter-spacing: -.25px;
}

#pk-interactive-card .pk-journey-card:has(> .pk-journey-steps) > strong::before,
#pk-detail .pk-journey-card:has(> .pk-journey-steps) > strong::before {
    content: "";
    flex: 0 0 34px;
    width: 34px;
    height: 34px;
    border-radius: 10px;
    background-color: #e7f4f3;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%23087f83' stroke-width='1.8' stroke-linecap='round' stroke-linejoin='round'%3E%3Ccircle cx='6' cy='18' r='3'/%3E%3Cpath d='M9 18h6a4 4 0 0 0 0-8H9a3 3 0 0 1 0-6h6'/%3E%3Ccircle cx='18' cy='4' r='3'/%3E%3C/svg%3E");
    background-size: 21px;
    background-repeat: no-repeat;
    background-position: center;
}

/* KETERANGAN */

#pk-interactive-card .pk-journey-card:has(> .pk-journey-steps) > small,
#pk-detail .pk-journey-card:has(> .pk-journey-steps) > small {
    font-size: 11px;
    line-height: 1.65;
    color: #64748b;
}

/* TIMELINE HORIZONTAL */

#pk-interactive-card .pk-journey-steps,
#pk-detail .pk-journey-steps {
    display: grid;
    grid-template-columns:
        minmax(52px, 1fr)
        minmax(45px, .8fr)
        minmax(52px, 1fr)
        minmax(45px, .8fr)
        minmax(52px, 1fr)
        minmax(45px, .8fr)
        minmax(52px, 1fr);
    align-items: start;
    gap: 0;
    padding: 16px 8px 12px;
    border: 1px solid #e0e8ef;
    border-radius: 11px;
    background: linear-gradient(
        180deg,
        #f3f7fa 0%,
        #fbfdff 100%
    );
    min-width: 0;
    max-width: 100%;
    overflow-x: auto;
    scrollbar-width: thin;
}

/* TITIK ASAL DAN TRANSIT */

#pk-interactive-card .pk-journey-node,
#pk-detail .pk-journey-node {
    position: relative;
    display: flex;
    flex-direction: column;
    justify-content: flex-start;
    align-items: center;
    gap: 10px;
    min-width: 0;
    min-height: 95px;
    padding: 35px 3px 4px;
    border: 0;
    background: transparent;
    border-radius: 0;
    box-shadow: none;
    text-align: center;
    overflow-wrap: break-word;
}

/* TITIK TIMELINE */

#pk-interactive-card .pk-journey-node-dot,
#pk-detail .pk-journey-node-dot {
    box-sizing: border-box;
    width: 14px;
    height: 14px;
    flex: 0 0 14px;
    border: 3px solid #ffffff;
    box-shadow:
        0 0 0 1px #a9becb,
        0 0 0 5px #e4edf3;
    z-index: 1;
}

/* NAMA FASILITAS TETAP INTERAKTIF */

#pk-interactive-card .pk-journey-node b,
#pk-detail .pk-journey-node b,
#pk-interactive-card .pk-journey-node button,
#pk-detail .pk-journey-node button,
#pk-interactive-card .pk-journey-node a,
#pk-detail .pk-journey-node a {
    max-width: 100%;
    font-size: 11px;
    font-weight: 750;
    line-height: 1.5;
    text-align: center;
    white-space: normal;
    overflow-wrap: anywhere;
}

#pk-interactive-card .pk-journey-node button:not(:disabled):hover,
#pk-detail .pk-journey-node button:not(:disabled):hover,
#pk-interactive-card .pk-journey-node a:hover,
#pk-detail .pk-journey-node a:hover {
    color: #075e62;
}

/* GARIS SEGMEN */

#pk-interactive-card .pk-journey-leg,
#pk-detail .pk-journey-leg {
    position: relative;
    box-sizing: border-box;
    align-self: start;
    margin: 0;
    height: 43px;
    min-width: 0;
    padding: 0 1px 8px;
    border-left: 0;
    border-right: 0;
    border-top: 0;
    border-bottom-width: 2px;
    border-bottom-style: dashed;
    border-radius: 0;
    background: transparent;
    font-size: 10px;
    font-weight: 650;
    line-height: 1.4;
    text-align: center;
    color: #52677d;
}

/* PANAH PENGHUBUNG */

#pk-interactive-card .pk-journey-leg::after,
#pk-detail .pk-journey-leg::after {
    content: "";
    position: absolute;
    right: 0;
    bottom: -4px;
    width: 6px;
    height: 6px;
    border: 0;
    border-top: 2px solid;
    border-right: 2px solid;
    border-color: inherit;
    transform: rotate(45deg);
    pointer-events: none;
}

/* RUANG UNTUK NAMA PANJANG */

#pk-interactive-card .pk-journey-node:hover,
#pk-detail .pk-journey-node:hover {
    background: transparent;
}

/* PANEL YANG SEMPIT TETAP BISA DIGESER */

@media (max-width: 480px) {
    #pk-interactive-card .pk-journey-steps,
    #pk-detail .pk-journey-steps {
        grid-template-columns:
            65px 55px
            65px 55px
            65px 55px
            65px;
    }
}

/* END IAS JOURNEY VISUAL V17 */



/* IAS ACTIVE MODA STYLE V18 */

#pk-interactive-card .pk-journey-analysis-label,
#pk-detail .pk-journey-analysis-label {
    padding-top: 12px;
    margin-top: 2px;
    border-top: 1px solid #dce5ed;
    font-size: 13px;
    font-weight: 750;
    color: #18324f;
}

#pk-interactive-card .pk-journey-mode-buttons,
#pk-detail .pk-journey-mode-buttons {
    margin-bottom: 2px;
}

#pk-interactive-card .pk-journey-mode-buttons
button[aria-pressed="true"],
#pk-detail .pk-journey-mode-buttons
button[aria-pressed="true"] {
    background: #183a5c;
    border-color: #183a5c;
    color: #ffffff;
    box-shadow: 0 2px 5px rgba(24, 58, 92, .12);
}

/* END IAS ACTIVE MODA STYLE V18 */



/* ==================================================
   IAS JOURNEY MODA VISUAL V19
================================================== */

#pk-interactive-card .pk-main-segment,
#pk-detail .pk-main-segment {
    display: grid;
    gap: 13px;
    min-width: 0;
    padding: 14px;
    background: #f1f7fb;
    border: 1px solid #d5e4ef;
    border-radius: 12px;
}

/* HEADER */

.pk-main-segment-heading {
    display: flex;
    align-items: center;
    gap: 11px;
}

.pk-main-segment-heading strong {
    display: block;
    color: #183a5c;
    font-size: 14px;
    font-weight: 750;
}

.pk-main-segment-heading small {
    margin-top: 3px;
    color: #64748b;
    font-size: 11px;
}

.pk-main-segment-icon {
    display: block;
    flex: 0 0 36px;
    width: 36px;
    height: 36px;
    background: #e0edf7;
    border: 1px solid #cfe0ee;
    border-radius: 10px;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%23183a5c' stroke-width='1.8' stroke-linecap='round' stroke-linejoin='round'%3E%3Ccircle cx='5' cy='12' r='3'/%3E%3Ccircle cx='19' cy='12' r='3'/%3E%3Cpath d='M8 12h8M12 8l4 4-4 4'/%3E%3C/svg%3E");
    background-size: 22px;
    background-position: center;
    background-repeat: no-repeat;
}

/* PASANGAN FASILITAS */

.pk-main-segment-pair {
    display: grid;
    grid-template-columns:
        minmax(0, 1fr)
        24px
        minmax(0, 1fr);
    align-items: center;
    gap: 8px;
    padding: 13px 11px;
    border: 1px solid #dce6ee;
    background: #ffffff;
    border-radius: 10px;
}

.pk-main-segment-point {
    min-width: 0;
    display: flex;
    flex-direction: column;
    gap: 5px;
}

.pk-main-segment-point small {
    font-size: 10px;
    color: #64748b;
    font-weight: 600;
}

.pk-main-segment-point b {
    font-size: 16px;
    color: #18324f;
    line-height: 1.4;
    overflow-wrap: anywhere;
}

.pk-main-segment-arrow {
    text-align: center;
    font-size: 21px;
    color: #4389c6;
}

/* METRIK SEGMEN */

.pk-main-segment-metrics {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 9px;
}

.pk-main-segment-metric {
    display: flex;
    flex-direction: column;
    justify-content: center;
    min-width: 0;
    min-height: 70px;
    padding: 12px;
    border: 1px solid #dce6ee;
    background: #ffffff;
    border-radius: 9px;
}

.pk-main-segment-metric small {
    font-size: 11px;
    color: #64748b;
    margin-bottom: 6px;
}

.pk-main-segment-metric strong {
    font-size: 20px;
    color: #1677b8;
    font-weight: 800;
    overflow-wrap: anywhere;
}

.pk-main-segment-metric b {
    color: #52677d;
    font-size: 12px;
    font-weight: 650;
}

/* STATUS VALIDASI */

.pk-main-segment-status {
    display: flex;
    align-items: center;
    gap: 7px;
    padding: 9px 11px;
    border: 1px solid #eadfc5;
    border-radius: 8px;
    color: #856622;
    background: #fffaf0;
    font-size: 11px;
    font-weight: 650;
}

.pk-main-segment-status-dot {
    flex: 0 0 7px;
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background: #c49a3d;
}

.pk-main-segment-note {
    display: block;
    color: #64748b;
    font-size: 11px;
    line-height: 1.65;
}

/* RESPONSIVE */

@media (max-width: 400px) {

    .pk-main-segment-metric {
        padding: 9px;
    }

    .pk-main-segment-metric strong {
        font-size: 17px;
    }

    .pk-main-segment-point b {
        font-size: 14px;
    }
}

/* END IAS JOURNEY MODA VISUAL V19 */



/* ==================================================
   IAS SUMMARY GRID V20
   CSS ONLY - FOUR COLUMN SUMMARY
================================================== */

#pk-interactive-card #pk-summary > .pk-stat-grid {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 7px;
    align-items: stretch;
}

/* KARTU STATISTIK */

#pk-interactive-card #pk-summary > .pk-stat-grid > .pk-stat {
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    min-width: 0;
    min-height: 82px;
    padding: 10px 8px;
    border: 1px solid #dce5ed;
    border-radius: 9px;
    background: #f5f8fa;
    box-sizing: border-box;
}

/* LABEL STATISTIK */

#pk-interactive-card #pk-summary .pk-stat-top {
    min-height: 30px;
    align-items: flex-start;
}

#pk-interactive-card #pk-summary .pk-stat-top > span:first-child {
    font-size: 10px;
    line-height: 1.45;
    font-weight: 600;
    color: #64748b;
    overflow-wrap: anywhere;
}

/* ANGKA STATISTIK */

#pk-interactive-card #pk-summary .pk-stat > strong {
    display: block;
    margin-top: 6px;
    font-size: 25px;
    font-weight: 800;
    line-height: 1.2;
    letter-spacing: -.5px;
    color: #18324f;
    font-variant-numeric: tabular-nums;
}

/* RESPONSIVE */

@media (max-width: 420px) {
    #pk-interactive-card #pk-summary > .pk-stat-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

/* END IAS SUMMARY GRID V20 */

/* IAS V82: compact scrollable filter workspace */
/* IAS V83 tabs */
#pk-filterbar .pk-v83-tabs {display:flex;gap:6px;padding:0 0 10px;border-bottom:1px solid #dce5ee;margin-bottom:10px;grid-column:1/-1;}
#pk-filterbar .pk-v83-tabs button {flex:1;border:1px solid #cbd5e1;background:#f8fafc;color:#183a5c;border-radius:7px;padding:9px;font:inherit;font-weight:650;cursor:pointer;}
#pk-filterbar .pk-v83-tabs button[aria-selected="true"] {background:#183a5c;color:white;border-color:#183a5c;}
#pk-filterbar .pk-v83-hidden {display:none!important;}
#pk-filterbar #pk-fb-more.pk-v83-other:not([hidden]) {display:grid!important;grid-template-columns:minmax(0,1fr)!important;gap:10px;}
#pk-filterbar #pk-fb-more.pk-v83-other > * {grid-column:1/-1!important;}
#pk-filterbar #pk-jdih-v81 > div:last-child {max-height:min(34vh,280px)!important;overflow:auto;overscroll-behavior:contain;}
#pk-filterbar #pk-jdih-v81 > div:last-child button {white-space:normal;line-height:1.5;}
#pk-filterbar .pk-v83-tabs {position:sticky;top:0;background:white;z-index:5;}
#pk-filterbar {
    box-sizing: border-box;
    max-height: min(70vh, calc(100% - 100px)) !important;
    max-height: min(70dvh, calc(100% - 100px)) !important;
    overflow-y: auto !important;
    overflow-x: hidden !important;
    overscroll-behavior: contain;
    scrollbar-gutter: stable;
    padding: 12px 14px;
}
#pk-filterbar .pk-fb-main {
    display: grid;
    grid-template-columns: repeat(6,minmax(0,1fr));
    align-items: end;
    gap: 8px 10px;
}
#pk-filterbar .pk-fb-main > .pk-fb-search,
#pk-filterbar .pk-fb-main > .pk-fb-klas { grid-column: span 2; }
#pk-filterbar .pk-fb-main > .pk-field:has(#pk-sektor),
#pk-filterbar .pk-fb-main > .pk-field:has(#pk-komoditas) { grid-column: span 2; }
#pk-filterbar .pk-fb-main .pk-field > label { min-height: 0; margin-bottom: 4px; }
#pk-filterbar #pk-klas { display: flex; flex-wrap: wrap; gap: 4px; }
#pk-filterbar #pk-klas .pk-toggle { flex: 1 1 auto; width: auto; min-width: 0; padding: 4px 6px; white-space: normal; }
#pk-filterbar .pk-fb-more:not([hidden]) { align-items: start !important; grid-auto-flow: row; }
#pk-filterbar .pk-fb-more > .pk-field { align-self: start; }
#pk-filterbar .pk-fb-more > .pk-field.pk-facility-field { grid-column: 1 / -1; border: 1px solid #dce5ee; border-radius: 9px; background: #fff; padding: 10px; box-sizing: border-box; }
#pk-filterbar #pk-facility-controls { grid-template-columns: minmax(140px,1fr) minmax(0,3fr); gap: 8px; }
#pk-filterbar #pk-facility-controls > div:has(> #pk-facility-search-v80) { grid-column: 1 / -1; margin: 0 !important; }
#pk-filterbar #pk-jdih-v81 { grid-column: 1 / -1; box-sizing: border-box; margin: 0 !important; background: #fff; }
#pk-filterbar .pk-jdih-v82-bar { display: grid; grid-template-columns: minmax(120px,1fr) minmax(160px,2fr) auto auto; align-items: end; gap: 8px; margin: 8px 0; }
#pk-filterbar .pk-jdih-v82-bar label { display: block; font-size: 11px; font-weight: 650; color: #475569; min-width: 0; }
#pk-filterbar .pk-jdih-v82-bar label > select,
#pk-filterbar .pk-jdih-v82-bar label > input { display: block; width: 100%; margin-top: 4px; box-sizing: border-box; }
#pk-filterbar #pk-jdih-v81 button { border: 1px solid #cbd5e1; border-radius: 7px; background: #fff; color: #183a5c; font: inherit; font-size: 12px; cursor: pointer; padding: 8px 10px; }
#pk-filterbar #pk-jdih-v81 button.pk-jdih-v82-load { background: #183a5c; color: #fff; border-color: #183a5c; }
#pk-filterbar #pk-jdih-v81 button:disabled { opacity: .6; cursor: wait; }
#pk-filterbar #pk-jdih-v81 button:not(:disabled):hover { outline: 1px solid #087f83; }
#pk-filterbar #pk-jdih-v81 > strong { font-size: 13px; color: #183a5c; }
#pk-filterbar .pk-jdih-v82-status { font-size: 11px; color: #64748b; margin-bottom: 5px; }
@media (max-width: 900px) {
    #pk-filterbar .pk-fb-main { grid-template-columns: repeat(2,minmax(0,1fr)); }
    #pk-filterbar .pk-fb-main > .pk-field { grid-column: auto; }
    #pk-filterbar .pk-fb-main > .pk-fb-search, #pk-filterbar .pk-fb-main > .pk-fb-klas { grid-column: 1 / -1; }
    #pk-filterbar .pk-fb-more > .pk-field { grid-column: span 6 !important; }
    #pk-filterbar .pk-fb-more > .pk-facility-field { grid-column: 1 / -1 !important; }
    #pk-filterbar .pk-jdih-v82-bar { grid-template-columns: repeat(2,minmax(0,1fr)); }
}
@media (max-width: 560px) {
    #pk-filterbar #pk-facility-controls, #pk-filterbar #pk-facility-options:not([hidden]), #pk-filterbar .pk-jdih-v82-bar { grid-template-columns: minmax(0,1fr); }
    #pk-filterbar .pk-fb-more > .pk-field { grid-column: 1 / -1 !important; }
}
/* IAS V92 UI polish: presentation only */
#pk-filterbar,#pk-interactive-card,#pk-jdih-popup-v81,#pk-jdih-spread-popup-v91,#pk-facility-popup-v80{font-family:Inter,system-ui,sans-serif!important;scrollbar-width:thin;scrollbar-color:#b9c9d8 transparent}
#pk-filterbar #pk-jdih-v81,#pk-filterbar .pk-v92-spread{border:1px solid #dce5ee!important;border-radius:12px!important;background:#fff!important;padding:14px!important;box-shadow:0 2px 8px #17365108}
#pk-filterbar .pk-v92-spread{background:#f7fafc!important;margin:12px 0!important}
#pk-filterbar .pk-v92-spread>strong,#pk-filterbar #pk-jdih-v81>strong{font-size:14px;color:#193954;font-weight:700;letter-spacing:-.015em}
#pk-filterbar .pk-v92-spread-grid{grid-template-columns:repeat(auto-fit,minmax(min(100%,220px),1fr))!important;gap:8px!important}
#pk-filterbar .pk-v92-spread-grid>label{background:#fff;border:1px solid #dce5ee!important;border-radius:9px!important;padding:10px!important;min-width:0;min-height:40px;box-sizing:border-box;transition:background .15s,border-color .15s;color:#193954;font-weight:500}
#pk-filterbar .pk-v92-spread-grid>label:hover{border-color:#0d9488!important;background:#f0fdfa}
#pk-filterbar .pk-v92-spread-grid>label:has(input:checked){background:#eaf8f5;border-color:#0d9488!important}
#pk-filterbar .pk-v92-spread-grid>label:has(input:disabled){opacity:.5;cursor:not-allowed!important}
#pk-filterbar .pk-v92-spread-grid input{width:15px!important;height:15px!important;margin:0!important;flex:none!important}
#pk-filterbar .pk-v92-spread-grid small{font-size:10px;color:#52677b;white-space:nowrap;background:#eef3f8;padding:3px 6px;border-radius:6px}
#pk-filterbar #pk-jdih-v81 .pk-jdih-v82-bar{grid-template-columns:minmax(130px,1fr) minmax(160px,2fr) auto auto;gap:10px;align-items:end}
#pk-filterbar #pk-jdih-v81 input[type=search],#pk-filterbar #pk-jdih-v81 select,#pk-filterbar #pk-facility-search-v80,#pk-interactive-card select[data-jdih-mode]{font:inherit!important;font-size:12px!important;min-height:38px;box-sizing:border-box;border:1px solid #cbd5e1!important;border-radius:9px!important;background:#fff;color:#193954;padding:8px 10px!important;max-width:100%}
#pk-filterbar #pk-jdih-v81 input:focus,#pk-filterbar #pk-jdih-v81 select:focus,#pk-filterbar #pk-facility-search-v80:focus,#pk-interactive-card select[data-jdih-mode]:focus{outline:2px solid #0d948855;outline-offset:1px;border-color:#0d9488!important}
#pk-filterbar #pk-jdih-v81 button,#pk-filterbar #pk-facility-search-v80+div button,#pk-jdih-popup-v81 button,#pk-jdih-spread-popup-v91 button,#pk-facility-popup-v80 button{font-family:inherit!important;font-size:12px!important;line-height:1.45!important;border:1px solid #d1dce7!important;border-radius:8px!important;background:#fff;color:#193954;padding:9px 11px!important;cursor:pointer;transition:background .15s,border-color .15s;white-space:normal;overflow-wrap:anywhere}
#pk-filterbar #pk-jdih-v81 button.pk-jdih-v82-load{background:#193954!important;color:#fff!important;border-color:#193954!important;font-weight:600}
#pk-filterbar #pk-jdih-v81 button:not(:disabled):hover,#pk-filterbar #pk-facility-search-v80+div button:hover,#pk-jdih-popup-v81 button:hover,#pk-jdih-spread-popup-v91 button:hover,#pk-facility-popup-v80 button:hover{border-color:#0d9488!important;outline:none;background:#eef8f6}
#pk-filterbar #pk-jdih-v81 button.pk-jdih-v82-load:hover{background:#245371!important}
#pk-filterbar .pk-v83-tabs button,#pk-interactive-card .pk57a-nav button{border-radius:8px!important;min-height:36px;font-weight:600!important;font-family:inherit!important}
#pk-interactive-card .pk57a-nav button[aria-pressed=true]{background:#193954!important;color:white!important;border-color:#193954!important}
#pk-jdih-popup-v81,#pk-jdih-spread-popup-v91,#pk-facility-popup-v80{border-radius:14px!important;box-shadow:0 12px 32px #17365126!important;padding:16px!important;border-color:#dce5ee!important;line-height:1.6!important;box-sizing:border-box}
#pk-jdih-popup-v81>strong,#pk-jdih-spread-popup-v91>strong,#pk-facility-popup-v80>strong{font-size:14px;color:#193954;overflow-wrap:anywhere}
#pk-interactive-card [data-ias-final-analysis],#pk-detail [data-ias-final-analysis]{background:#fff;border:1px solid #dce5ee!important;border-radius:12px!important;padding:14px!important;line-height:1.6;overflow-wrap:anywhere}
[data-ias-final-analysis]>h3{font-size:13px!important;font-weight:700;color:#193954;margin:16px 0 8px!important}
[data-ias-final-analysis]>h3:first-child{font-size:11px!important;color:#087f83;letter-spacing:.055em;margin-top:0!important}
[data-ias-final-analysis]>h2{font-size:18px!important;line-height:1.35;color:#193954;margin:6px 0 12px!important}
[data-ias-final-analysis]>h3:nth-of-type(2)+p{background:#f0fdfa;border-left:3px solid #0d9488;padding:12px;border-radius:7px;color:#174c4d}
[data-ias-final-analysis]>section{border:1px solid #dce5ee!important;border-radius:9px;padding:11px!important;margin:8px 0;background:#f8fafc}
[data-ias-final-analysis] small{color:#52677b;line-height:1.6}
[data-ias-final-analysis] ol{padding-left:20px;margin:8px 0 14px}
[data-ias-final-analysis] li{padding:4px 0}
[data-ias-final-analysis] a[download]{display:flex!important;align-items:center;justify-content:center;width:100%;box-sizing:border-box;background:#193954!important;color:#fff!important;border:1px solid #193954;border-radius:9px;padding:11px!important;font-weight:600;text-decoration:none!important;margin-top:12px}
[data-ias-final-analysis] a[download]:hover{background:#245371!important}
@media(max-width:900px){#pk-filterbar #pk-jdih-v81 .pk-jdih-v82-bar{grid-template-columns:repeat(2,minmax(0,1fr))}}
@media(max-width:560px){#pk-filterbar #pk-jdih-v81 .pk-jdih-v82-bar{grid-template-columns:minmax(0,1fr)}}
/* END IAS V92 UI polish */
</style>


{{-- IAS EXTERNAL COMMODITY OVERVIEW --}}



<div class="pk-shell pk-sidebar-hidden" id="pk-shell">

    {{-- SIDEBAR --}}

    <aside class="pk-panel" id="pk-panel" hidden aria-hidden="true"></aside>

    {{-- Sumber data kartu detail simpul (tidak ditampilkan di sidebar). --}}
    <div
                class="pk-detail" style="display:none !important;" aria-hidden="true"
                id="pk-detail"
                aria-live="polite"
            >
                <h3>Detail konektivitas</h3>

                <p>
                    Pilih garis atau titik pada peta
                    untuk melihat rute dan komoditasnya.
                </p>
            </div>


    {{-- AREA PETA --}}

    <section
        class="pk-canvas"
        id="pk-canvas"
        aria-label="Peta konektivitas Indonesia"
    >

        <div class="pk-map-header">

            <strong>
                Eksplorasi Konektivitas Indonesia
            </strong>

            <span>
                Jelajahi rute, simpul wilayah, dan potensi komoditas
            </span>

            <div
                id="pk-active-status"
                role="status"
                aria-live="polite"
                style="display:flex;align-items:center;gap:8px;margin-top:9px;padding:7px 10px;background:#f1f8fb;border:1px solid #dceaf1;border-radius:8px;font-size:11px;color:#405268;width:fit-content;max-width:100%;flex-wrap:wrap;"
            >
                <span
                    id="pk-active-status-dot"
                    style="width:8px;height:8px;border-radius:50%;background:#64748b;flex-shrink:0;"
                ></span>

                <strong id="pk-active-status-label">
                    Semua status
                </strong>

                <span style="color:#94a3b8;">|</span>

                <span id="pk-active-status-count">
                    Hubungan sesuai filter: 0
                </span>
            </div>

        </div>

        {{-- KONTROL FULLSCREEN DAN SIDEBAR --}}

        <div class="pk-map-tools">

            <button type="button" id="pk-overview-open" class="pk-tool-button"
                    title="Buka analisis konektivitas" aria-label="Buka analisis konektivitas"
                    aria-controls="pk-interactive-card" hidden>
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M4 4v16h16M8 16v-4M12 16V8M16 16V5"/>
                </svg>
                <span class="pk-tool-text">Analisis</span>
            </button>

            {{-- IAS CONNECTIVITY EXPORT --}}

            <div id="pk-export-wrap" class="pk-export-wrap">

                <button
                    type="button"
                    id="pk-export-button"
                    class="pk-tool-button"
                    title="Ekspor hasil analisis"
                    aria-label="Ekspor hasil analisis"
                    aria-controls="pk-export-menu"
                    aria-expanded="false"
                >
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M12 3v12m-5-5 5 5 5-5"/>
                        <path d="M4 16v4a1 1 0 0 0 1 1h14a1 1 0 0 0 1-1v-4"/>
                    </svg>

                    <span class="pk-tool-text">Ekspor</span>
                </button>

                <div id="pk-export-menu" class="pk-export-menu" hidden>

                    <div class="pk-export-heading">
                        Ekspor hasil analisis
                    </div>

                    <button type="button" data-pk-export="xlsx">

                        <svg viewBox="0 0 24 24" class="excel">
                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                            <path d="M14 2v6h6M8 12h8M8 16h8M12 12v8"/>
                        </svg>

                        <span>
                            <strong>Excel (.xlsx)</strong>
                            <small>Rekap analisis dan komoditas</small>
                        </span>

                    </button>

                    <button type="button" data-pk-export="csv">

                        <svg viewBox="0 0 24 24" class="csv">
                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                            <path d="M14 2v6h6M8 12h8M8 16h8"/>
                        </svg>

                        <span>
                            <strong>CSV (.csv)</strong>
                            <small>Data hubungan konektivitas</small>
                        </span>

                    </button>

                    <button type="button" data-pk-export="png">

                        <svg viewBox="0 0 24 24" class="png">
                            <rect x="3" y="3" width="18" height="18" rx="2"/>
                            <circle cx="8" cy="8" r="2"/>
                            <path d="m21 16-6-6L4 21"/>
                        </svg>

                        <span>
                            <strong>Gambar peta (.png)</strong>
                            <small>Sesuai tampilan peta aktif</small>
                        </span>

                    </button>

                    <button type="button" data-pk-export="pdf">

                        <svg viewBox="0 0 24 24" class="pdf">
                            <path d="M6 9V3h12v6M6 17H4a2 2 0 0 1-2-2v-4a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v4a2 2 0 0 1-2 2h-2"/>
                            <rect x="6" y="14" width="12" height="8"/>
                            <path d="M18 12h1"/>
                        </svg>

                        <span>
                            <strong>Unduh PDF (.pdf)</strong>
                            <small>Laporan A4 Landscape siap cetak</small>
                        </span>

                    </button>

                    <div class="pk-export-note">
                        Mengikuti data dan filter yang sedang aktif.
                    </div>

                </div>

                <div
                    id="pk-export-status"
                    class="pk-export-status"
                    role="status"
                    aria-live="polite"
                    hidden
                ></div>

            </div>


            <button
                type="button"
                id="pk-toggle-filter"
                class="pk-tool-button"
                title="Tampilkan filter"
                aria-label="Tampilkan filter"
                aria-controls="pk-filterbar"
                aria-expanded="false"
            >
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M3 5h18l-7 8v6l-4-2v-4L3 5z"/>
                </svg>
                <span class="pk-tool-text" id="pk-filter-text">Filter</span>
            </button>
            <button
                type="button"
                id="pk-toggle-legend"
                class="pk-tool-button"
                title="Tampilkan legenda"
                aria-label="Tampilkan legenda"
                aria-controls="pk-legend-collapse"
                aria-expanded="false"
            >
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M12 3l9 5-9 5-9-5 9-5z"/>
                    <path d="M3 13l9 5 9-5"/>
                </svg>
                <span class="pk-tool-text" id="pk-legend-text">Legenda</span>
            </button>
            <button
                type="button"
                id="pk-fullscreen"
                class="pk-tool-button"
                title="Tampilkan layar penuh"
                aria-label="Tampilkan layar penuh"
                aria-pressed="false"
            >

                <svg
                    id="pk-fullscreen-icon"
                    viewBox="0 0 24 24"
                    aria-hidden="true"
                >
                    <path d="M8 3H3v5M16 3h5v5M21 16v5h-5M8 21H3v-5"/>
                </svg>

                <span
                    class="pk-tool-text"
                    id="pk-fullscreen-text"
                >
                    Fullscreen
                </span>

            </button>

        </div>


        {{-- BAR PENCARIAN & FILTER RINGKAS --}}
        <div class="pk-filterbar pk-filterbar-off" id="pk-filterbar">
            <div class="pk-fb-main">
                <div class="pk-field pk-fb-search">

                <label for="pk-search">
                    Cari komoditas / wilayah / laporan
                </label>

                <input
                    id="pk-search"
                    type="search"
                    placeholder="Contoh: sapi, peternakan, Ambon..."
                    autocomplete="off"
                    aria-controls="pk-search-results"
                    aria-expanded="false"
                >

                <div
                    id="pk-search-results"
                    class="pk-search-results"
                    hidden
                ></div>

            </div>
                <div class="pk-field pk-fb-klas">
                <label>Klasifikasi daerah</label>
                <div id="pk-klas" class="pk-toggles"></div>
            </div>
                <div class="pk-field">

                <label for="pk-moda">
                    Moda transportasi
                </label>

                <select
                    id="pk-moda"
                    @if($modaTerkunci) disabled @endif
                >
                    <option value="">
                        {{ $modaTerkunci ? 'Moda akun saya' : 'Semua moda' }}
                    </option>
                </select>

            </div>
                <div class="pk-field">

                <label for="pk-prov">
                    Provinsi asal
                </label>

                <select id="pk-prov">
                    <option value="">Semua provinsi</option>
                </select>

            </div>
                <div class="pk-field">

                <label for="pk-sektor">
                    Sektor komoditas tujuan
                </label>

                <select id="pk-sektor">
                    <option value="">Semua sektor</option>
                </select>

            </div>
                <div class="pk-field">

                <label for="pk-komoditas">
                    Nama komoditas
                </label>

                <select id="pk-komoditas">
                    <option value="">Semua komoditas</option>
                </select>

            </div>
                <button type="button" id="pk-filter-more" class="pk-fb-btn"
                        aria-expanded="false" aria-controls="pk-fb-more">
                    Filter lainnya <span aria-hidden="true">▾</span>
                </button>
                <button
                type="button"
                id="pk-reset-filter"
                class="pk-reset-filter"
            >
                ⟲ Reset seluruh filter
            </button>
            </div>
            <div class="pk-fb-more" id="pk-fb-more" hidden>
                @if($monitoringIntram ?? false)
                <div class="pk-field">

                    <label for="pk-status-monitoring">
                        Status pengajuan
                    </label>

                    <select id="pk-status-monitoring">
                        <option value="">Semua status</option>
                        <option value="baru">Pengajuan Baru Pemda</option>
                        <option value="chr">Belum Terbit CHR</option>
                        <option value="review">CHR Dalam Review</option>
                        <option value="menunggu_chr">Menunggu Kelengkapan CHR</option>
                        <option value="srt">Belum Terbit SRT</option>
                        <option value="final">Verifikasi Final</option>
                    </select>

                </div>
                @endif
                <div class="pk-field">

                <label for="pk-jarak">
                    Kelas jarak lurus
                </label>

                <select id="pk-jarak">
                    <option value="">Semua jarak</option>
                </select>

            </div>
                <div class="pk-field pk-period-field">

                <label for="pk-periode">
                    Periode pengajuan
                </label>

                <select id="pk-periode">

                    <option value="">
                        Semua periode
                    </option>

                    <option value="bulan">
                        Bulan ini
                    </option>

                    <option value="tahun">
                        Tahun ini
                    </option>

                    <option value="sebelumnya">
                        Tahun sebelumnya
                    </option>

                    <option value="khusus">
                        Rentang tanggal khusus
                    </option>

                </select>

                <div id="pk-period-custom" hidden>

                    <div class="pk-period-dates">

                        <div>

                            <label for="pk-periode-awal">
                                Tanggal awal
                            </label>

                            <input
                                type="date"
                                id="pk-periode-awal"
                            >

                        </div>

                        <div>

                            <label for="pk-periode-akhir">
                                Tanggal akhir
                            </label>

                            <input
                                type="date"
                                id="pk-periode-akhir"
                            >

                        </div>

                    </div>

                    <button
                        type="button"
                        id="pk-periode-terapkan"
                        class="pk-period-apply"
                    >
                        Terapkan periode
                    </button>

                </div>

                <small
                    id="pk-period-caption"
                    class="pk-period-caption"
                    aria-live="polite"
                    hidden
                ></small>

                <small
                    id="pk-period-error"
                    class="pk-period-error"
                    role="alert"
                    hidden
                ></small>

            </div>

                <div class="pk-fb-sep">Tampilan peta</div>
                @if($monitoringIntram ?? false)
                <div class="pk-field">

                    <label for="pk-monitoring-mode">
                        Warna garis
                    </label>

                    <select id="pk-monitoring-mode">
                        <option value="moda" selected>Moda transportasi</option>
                        <option value="status">Status pengajuan</option>
                    </select>

                </div>
            @endif

            <div class="pk-field pk-visual-field">

                <label for="pk-visual-mode">
                    Visualisasi konektivitas
                </label>

                <select id="pk-visual-mode">

                    <option value="moda">
                        Berdasarkan moda transportasi
                    </option>

                    <option value="klasifikasi">
                        Berdasarkan klasifikasi daerah
                    </option>

                    <option value="intensitas">
                        Berdasarkan intensitas hubungan
                    </option>

                </select>

                <small
                    class="pk-visual-description"
                    id="pk-visual-description"
                    aria-live="polite"
                >
                    Warna garis mengikuti moda transportasi.
                </small>

            </div>


<div class="pk-field pk-spatial-radius-field">

    {{-- IAS PK SPATIAL RADIUS V1 --}}

    <label for="pk-spatial-radius">
        Radius analisis
    </label>

    <select id="pk-spatial-radius">
        <option value="0">Sembunyikan radius</option>
        <option value="25">25 km</option>
        <option value="50" selected>50 km</option>
        <option value="100">100 km</option>
        <option value="150">150 km</option>
        <option value="200">200 km</option>
    </select>

</div>

<!-- IAS JDIH REFERENCE LAYER V1 -->
<div class="pk-field pk-jdih-reference-field">
    <label>Referensi Angkutan JDIH</label>

    <label>
        <input type="checkbox" id="pk-jdih-terminal-enabled">
        Terminal Tipe A (2026)
    </label>

    <details>
        <summary>Referensi Jalan Perintis (313 rute)</summary>
        <input type="search" id="pk-jdih-road-search"
            placeholder="Cari rute atau provinsi...">
        <div id="pk-jdih-road-results"></div>
    </details>

    <details>
        <summary>Referensi Penyeberangan (265 rute)</summary>
        <input type="search" id="pk-jdih-ferry-search"
            placeholder="Cari lintasan atau provinsi...">
        <div id="pk-jdih-ferry-results"></div>
    </details>

    <small>
        Data referensi dokumen. Belum diverifikasi sebagai
        layanan operasional dan tidak digunakan untuk routing.
    </small>
</div>
<!-- END IAS JDIH REFERENCE LAYER V1 -->
<div class="pk-field pk-facility-field">

    {{-- IAS PK FACILITY COMPACT FINAL --}}

    <div id="pk-facility-controls"
        class="pk-facility-controls">

        <div class="pk-facility-toggle-field">

            <label for="pk-facility-enabled">
                Layer fasilitas
            </label>

            <label class="pk-facility-switch">

                <input type="checkbox"
                    id="pk-facility-enabled">

                <span>Tampilkan fasilitas</span>

            </label>

        </div>

        <div id="pk-facility-options" hidden>

            <div class="pk-facility-source-field">

                <label for="pk-facility-source">
                    Sumber fasilitas
                </label>

                <select id="pk-facility-source">

                    <option value="SEMUA">
                        Semua sumber
                    </option>

                    <option value="KEMENHUB">
                        Kemenhub
                    </option>

                    <option value="GEOJSON">
                        GeoJSON Tim Statistika
                    </option>

                    <option value="OSM">
                        OpenStreetMap
                    </option>

                </select>

            </div>

            <div class="pk-facility-mode-field">

                <label>Jenis fasilitas</label>

                <div class="pk-facility-modes">

                    @foreach([
                        1 => ['Darat', '#e67e22'],
                        2 => ['Pelabuhan', '#1688dc'],
                        3 => ['Bandara', '#8b5cf6'],
                        4 => ['Kereta api', '#159b68']
                    ] as $idModa => $facilityMode)

                        <label class="pk-facility-chip">

                            <input type="checkbox"
                                data-pk-facility-mode="{{ $idModa }}"
                                checked>

                            <span class="pk-facility-dot"
                                style="background:{{ $facilityMode[1] }}">
                            </span>

                            <span>{{ $facilityMode[0] }}</span>

                        </label>

                    @endforeach

                </div>

            </div>

            <div class="pk-facility-meta">

                <strong id="pk-facility-count"
                    aria-live="polite">
                    0 fasilitas
                </strong>

                <small title="Data OpenStreetMap belum terverifikasi sebagai fasilitas resmi.">
                    OSM bersifat indikatif
                </small>

            </div>

            <div id="pk-facility-detail"
                aria-live="polite">
            </div>

        </div>

    </div>

</div>

            <div class="pk-field">

                <label for="pk-kota">
                    Label kota pada peta
                </label>

                <select id="pk-kota">
                    <option value="otomatis">
                        Otomatis mengikuti zoom
                    </option>
                    <option value="utama">
                        Hanya kota utama
                    </option>
                    <option value="semua">
                        Semua kota referensi
                    </option>
                    <option value="sembunyi">
                        Sembunyikan label kota
                    </option>
                </select>

            </div>

            <div class="pk-field">

                <label for="pk-perairan">
                    Label perairan pada peta
                </label>

                <select id="pk-perairan">
                    <option value="otomatis">
                        Otomatis mengikuti zoom
                    </option>
                    <option value="utama">
                        Samudra dan laut utama
                    </option>
                    <option value="semua">
                        Semua nama perairan
                    </option>
                    <option value="sembunyi">
                        Sembunyikan label perairan
                    </option>
                </select>

            </div>
            </div>
        </div>

        <svg
            id="pk-map"
            role="img"
            aria-label="Peta asal dan tujuan konektivitas regional"
        ></svg>

        <div class="pk-empty" id="pk-empty"></div>

        {{-- LEGENDA --}}

        <details class="pk-legend pk-legend-off" id="pk-legend-collapse" open>

    <summary class="pk-legend-summary">

        <span class="pk-legend-summary-title">

            <svg
                width="17"
                height="17"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="1.7"
                stroke-linecap="round"
                stroke-linejoin="round"
                aria-hidden="true"
            >
                <path d="m12 2 10 5-10 5L2 7z"/>
                <path d="m2 12 10 5 10-5"/>
                <path d="m2 17 10 5 10-5"/>
            </svg>

            Legenda Peta

        </span>

        <svg
            class="pk-legend-chevron"
            width="16"
            height="16"
            viewBox="0 0 24 24"
            fill="none"
            stroke="currentColor"
            stroke-width="2"
            stroke-linecap="round"
            stroke-linejoin="round"
            aria-hidden="true"
        >
            <path d="m6 9 6 6 6-6"/>
        </svg>

    </summary>

    <div class="pk-legend-content">


            <div class="pk-legend-row">

                <strong class="pk-legend-heading">
                    Klasifikasi Daerah:
                </strong>

                <span class="pk-legend-item">
                    <span class="pk-dot" style="background:#c8372d"></span>
                    Prioritas &amp; Strategis (PS)
                </span>

                <span class="pk-legend-item">
                    <span class="pk-dot" style="background:#e3a812"></span>
                    Prioritas (P)
                </span>

                <span class="pk-legend-item">
                    <span class="pk-dot" style="background:#1f7a58"></span>
                    Strategis (S)
                </span>

                <span class="pk-legend-item">
                    <span class="pk-dot" style="background:#15263f"></span>
                    Simpul tujuan
                </span>

            </div>

            <div class="pk-legend-row" id="pk-visual-legend">

                <strong class="pk-legend-heading">
                    Moda Transportasi:
                </strong>

                <span class="pk-legend-item">
                    <span class="pk-line-legend" style="border-color:#e67e22"></span>
                    Darat
                </span>

                <span class="pk-legend-item">
                    <span class="pk-line-legend" style="border-color:#1688dc"></span>
                    Laut
                </span>

                <span class="pk-legend-item">
                    <span class="pk-line-legend" style="border-color:#8b5cf6"></span>
                    Udara
                </span>

                <span class="pk-legend-item">
                    <span class="pk-line-legend" style="border-color:#159b68"></span>
                    Kereta Api
                </span>

            </div>

            <div class="pk-legend-row">

                <strong class="pk-legend-heading">
                    Referensi Geografis:
                </strong>

                <span class="pk-legend-item">
                    <span
                        class="pk-dot"
                        style="background:#435469;width:7px;height:7px"
                    ></span>
                    Label kota (bukan pengajuan)
                </span>

            </div>

            <div class="pk-legend-note">
                Garis menunjukkan kebutuhan konektivitas,
                bukan lintasan transportasi aktual.
                Jarak = garis lurus Haversine.
                Label kota dan perairan digunakan
                sebagai orientasi geografis.
            </div>


    </div>

</details>

        {{-- KONTROL ZOOM --}}

        <div class="pk-zoom">

            <button
                type="button"
                id="pk-plus"
                aria-label="Perbesar"
                title="Perbesar"
            >+</button>

            <button
                type="button"
                id="pk-minus"
                aria-label="Perkecil"
                title="Perkecil"
            >−</button>

            <button
                type="button"
                id="pk-reset"
                aria-label="Atur ulang posisi peta"
                title="Atur ulang posisi peta"
            >⟲</button>

        </div>

    </section>

</div>

<section class="pk-external-overview">

    <div class="pk-overview-header">

        <div>
            <h2>Ringkasan Konektivitas</h2>

            <p>
                Gambaran hubungan kebutuhan angkutan
                bersubsidi berdasarkan pengajuan sesuai hak akses.
            </p>
        </div>

        <span class="pk-overview-icon">

            <svg viewBox="0 0 24 24"
                 width="22" height="22"
                 fill="none"
                 stroke="currentColor"
                 stroke-width="1.7"
                 stroke-linecap="round"
                 stroke-linejoin="round"
                 aria-hidden="true">

                <path d="M4 4v16h16"/>
                <path d="M8 16v-4M12 16V8M16 16v-7M20 16V5"/>

            </svg>

        </span>

    </div>

    <div
        class="pk-summary"
        id="pk-summary"
        aria-live="polite"
    >
        Memuat ringkasan konektivitas...
    </div>

    <div class="pk-commodity-section">

        <div class="pk-commodity-header">

            <div>
                <h3>Rekap Komoditas Rute Tujuan</h3>

                <p>
                    Rincian komoditas berdasarkan cakupan filter peta.
                </p>
            </div>

            <button
                type="button"
                class="pk-commodity-clear"
                id="pk-commodity-clear"
                hidden
            >

                <svg viewBox="0 0 24 24"
                     width="15" height="15"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="1.8"
                     stroke-linecap="round"
                     stroke-linejoin="round"
                     aria-hidden="true">

                    <path d="M3 12a9 9 0 1 1 3 6.7"/>
                    <path d="M3 4v8h8"/>

                </svg>

                Semua Komoditas

            </button>

        </div>

        <div class="pk-catalog-toolbar">

            <div class="pk-catalog-search">

                <svg viewBox="0 0 24 24"
                     width="16" height="16"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="1.8"
                     stroke-linecap="round"
                     aria-hidden="true">

                    <circle cx="10.5" cy="10.5" r="6.5"/>
                    <path d="m16 16 4 4"/>

                </svg>

                <input
                    type="search"
                    id="pk-catalog-search"
                    placeholder="Cari komoditas..."
                    aria-label="Cari kartu komoditas"
                    autocomplete="off"
                >

            </div>

            <span id="pk-catalog-count"></span>

        </div>

        <div
            id="pk-commodity-grid"
            class="pk-commodity-grid"
        ></div>

        <div class="pk-catalog-footer">

            <p id="pk-catalog-note">
                Jumlah komoditas dipisahkan berdasarkan satuan.
            </p>

            <button
                type="button"
                id="pk-catalog-more"
                class="pk-catalog-more"
                aria-expanded="false"
                hidden
            >
                Tampilkan semua komoditas
            </button>

        </div>

    </div>

</section>

<script src="https://cdnjs.cloudflare.com/ajax/libs/d3/7.9.0/d3.min.js"></script>

<script src="{{ asset('js/peta-wilayah-detail.js') }}?v=20261127-boundary-v2"></script>
<script src="{{ asset('js/peta-export.js') }}?v=20261210-v71a2"></script>

<script src="{{ asset('js/peta-detail-card.js') }}?v=20261209-tabs-v57b"></script>

{{-- IAS PK SPATIAL ANALYSIS V1 --}}



<script src="{{ asset('js/peta-klasifikasi-daratan.js') }}?v=20261128-gsd05c"></script>

{{-- IAS PK ROAD ROUTING V1 --}}
{{-- IAS PK ROUTING HOST FIX V1 --}}

<script src="{{ asset('js/peta-routing-jalan.js') }}"></script>
<script src="{{ asset('js/peta-routing-layer.js') }}"></script>
<script src="{{ asset('js/peta-routing-panel.js') }}?v=detail-v9"></script>

{{-- Pilihan provinsi, sektor, dan komoditas dapat dicari dengan mengetik. <select> asli tetap dipakai oleh skrip peta. --}}
<script src="{{ asset('js/searchable-select.js') }}?v=20261201-ss2"></script>
<script>
    [['pk-prov', 'Cari provinsi…'], ['pk-sektor', 'Cari sektor…'], ['pk-komoditas', 'Cari komoditas…']].forEach(function (c) {
        window.IASSearchSelect && IASSearchSelect.enhance(document.getElementById(c[0]), { placeholder: c[1] });
    });
</script>

<script>
(() => {

    'use strict';

    // =====================================================
    // DATA UTAMA
    // =====================================================

    const points = @json($titikPeta);

    const pkFacilityData = @json($fasilitasDatabase ?? []);

    const pkFacilities = pkFacilityData.map(f => ({
        ...f,
        lat: Number(f.lat),
        lon: Number(f.lon),
        id_moda: Number(f.id_moda),
        is_osm: f.is_osm === true ||
            (f.is_osm == null &&
                f.sumber === 'OpenStreetMap via Overpass Turbo'),
        perlu_verifikasi: f.perlu_verifikasi === true
    })).map(f => ({
        ...f,
        perlu_verifikasi: f.is_osm || f.perlu_verifikasi || !(Number(f.id_kab_kota) > 0),
        layak_rekomendasi: !f.is_osm && !f.perlu_verifikasi &&
            Number(f.id_kab_kota) > 0 && f.layak_rekomendasi === true
    })).filter(f =>
        Number.isFinite(f.lat) &&
        Number.isFinite(f.lon) &&
        Math.abs(f.lat) <= 90 &&
        Math.abs(f.lon) <= 180
    );
    const routes = @json($rutePeta);
    const potensiAsalPeta = @json($potensiAsalPeta ?? []);

    const pkSpatialRoutes = @json($pengajuanSpasial ?? []);

    const pkSpatialIndex = new Map(
        pkSpatialRoutes.map(r => [
            String(r.id_hubungan),
            r
        ])
    );

    let pkLandEngine = null;

    const pkSpatialJobs = new Map();

    const monitoringIntram = @json($monitoringIntram ?? false);

    const statusMonitoring = {
        baru: {
            label: 'Pengajuan Baru Pemda',
            color: '#2563eb'
        },
        chr: {
            label: 'Belum Terbit CHR',
            color: '#d97706'
        },
        review: {
            label: 'CHR Dalam Review',
            color: '#0891b2'
        },
        menunggu_chr: {
            label: 'Menunggu Kelengkapan CHR',
            color: '#64748b'
        },
        srt: {
            label: 'Belum Terbit SRT',
            color: '#9333ea'
        },
        final: {
            label: 'Verifikasi Final',
            color: '#16a34a'
        }
    };

    function cocokStatusMonitoring(r) {
        if (!monitoringIntram) return true;

        const status = document.getElementById(
            'pk-status-monitoring'
        )?.value || '';

        return !status || r.status_monitoring === status;
    }

    function labelStatusMonitoring(r) {
        return statusMonitoring[r.status_monitoring]?.label
            || r.status_moda
            || '-';
    }

    const byId = new Map(
        points.map(p => [p.id, p])
    );

    const routeKeys = new Map(
        routes.map((r, index) => [r, index])
    );

    const select = id =>
        document.getElementById(id);

    const normalize = s =>
        String(s ?? '')
            .toLocaleLowerCase('id-ID')
            .trim()
            .replace(/\s+/g, ' ');

    const esc = s =>
        String(s ?? '').replace(
            /[&<>"']/g,
            ch => ({
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#39;'
            }[ch])
        );

    const formatter = new Intl.NumberFormat(
        'id-ID',
        { maximumFractionDigits: 2 }
    );

    const fmt = n => formatter.format(n);

    const unique = xs =>
        [...new Set(xs.filter(Boolean))]
            .sort((a, b) =>
                String(a).localeCompare(String(b), 'id')
            );

    const options = (id, values) => {

        const element = select(id);

        for (const v of values) {

            const o = document.createElement('option');

            o.value = v;
            o.textContent = v;

            element.appendChild(o);

        }

    };

    function jumlahValid(value) {

        return value !== null
            && value !== undefined
            && String(value).trim() !== ''
            && Number.isFinite(Number(value));

    }

    // =====================================================
    // WARNA MODA DAN KLASIFIKASI
    // =====================================================

    const warnaModa = {
        1: '#e67e22',
        2: '#1688dc',
        3: '#8b5cf6',
        4: '#159b68'
    };

    const warnaGaris = r =>
        warnaModa[r.id_moda] || '#64748b';

    const color = k =>
        /prioritas.*strategis|strategis.*prioritas|\bPS\b/i.test(k)
            ? '#c8372d'
            : /prioritas|^P$/i.test(k)
                ? '#e3a812'
                : /strategis|^S$/i.test(k)
                    ? '#1f7a58'
                    : '#6c82a0';

    // =====================================================
    // REFERENSI PERAIRAN
    // =====================================================

    const perairanReferensi = [

        {nama:'Samudra Hindia',lon:103.0,lat:-10.8,jenis:'samudra',utama:true},
        {nama:'Samudra Pasifik',lon:137.5,lat:2.8,jenis:'samudra',utama:true},
        {nama:'Laut Jawa',lon:111.5,lat:-5.25,jenis:'laut',utama:true},
        {nama:'Laut Banda',lon:126.5,lat:-5.1,jenis:'laut',utama:true},
        {nama:'Laut Sulawesi',lon:122.0,lat:3.1,jenis:'laut',utama:true},
        {nama:'Laut Arafura',lon:135.0,lat:-8.0,jenis:'laut',utama:true},
        {nama:'Laut Flores',lon:120.0,lat:-7.3,jenis:'laut'},
        {nama:'Laut Seram',lon:129.0,lat:-2.6,jenis:'laut'},
        {nama:'Laut Halmahera',lon:129.5,lat:1.0,jenis:'laut'},
        {nama:'Laut Natuna',lon:108.0,lat:3.5,jenis:'laut'},
        {nama:'Laut Timor',lon:126.5,lat:-11.1,jenis:'laut'},
        {nama:'Selat Malaka',lon:99.5,lat:3.1,jenis:'selat'},
        {nama:'Selat Sunda',lon:105.85,lat:-5.95,jenis:'selat'},
        {nama:'Selat Karimata',lon:108.4,lat:-2.0,jenis:'selat'},
        {nama:'Selat Makassar',lon:118.2,lat:-2.7,jenis:'selat'},
        {nama:'Selat Lombok',lon:115.75,lat:-8.5,jenis:'selat'},
        {nama:'Selat Bali',lon:114.5,lat:-8.3,jenis:'selat'},
        {nama:'Selat Alas',lon:116.75,lat:-8.45,jenis:'selat'},
        {nama:'Selat Ombai',lon:124.5,lat:-8.5,jenis:'selat'}

    ];

    // =====================================================
    // REFERENSI KOTA
    // =====================================================

    const kotaReferensi = [

        {nama:'Jakarta',lon:106.8456,lat:-6.2088,utama:true},
        {nama:'Medan',lon:98.6722,lat:3.5952,utama:true},
        {nama:'Surabaya',lon:112.7521,lat:-7.2575,utama:true},
        {nama:'Makassar',lon:119.4327,lat:-5.1477,utama:true},
        {nama:'Bandung',lon:107.6191,lat:-6.9175,utama:true},
        {nama:'Semarang',lon:110.4203,lat:-6.9667,utama:true},
        {nama:'Palembang',lon:104.7566,lat:-2.9761,utama:true},
        {nama:'Denpasar',lon:115.2126,lat:-8.6705,utama:true},

        {nama:'Banda Aceh',lon:95.3238,lat:5.5483},
        {nama:'Padang',lon:100.3543,lat:-0.9471},
        {nama:'Pekanbaru',lon:101.4478,lat:0.5071},
        {nama:'Tanjungpinang',lon:104.4550,lat:0.9186},
        {nama:'Jambi',lon:103.6131,lat:-1.6101},
        {nama:'Bengkulu',lon:102.2655,lat:-3.7928},
        {nama:'Pangkalpinang',lon:106.1099,lat:-2.1291},
        {nama:'Bandar Lampung',lon:105.2667,lat:-5.4292},
        {nama:'Serang',lon:106.1503,lat:-6.1200},
        {nama:'Yogyakarta',lon:110.3695,lat:-7.7956},
        {nama:'Mataram',lon:116.1167,lat:-8.5833},
        {nama:'Kupang',lon:123.6070,lat:-10.1772},
        {nama:'Pontianak',lon:109.3414,lat:-0.0263},
        {nama:'Palangka Raya',lon:113.9213,lat:-2.2096},
        {nama:'Banjarmasin',lon:114.5908,lat:-3.3186},
        {nama:'Samarinda',lon:117.1537,lat:-0.5022},
        {nama:'Tanjung Selor',lon:117.3736,lat:2.8375},
        {nama:'Manado',lon:124.8421,lat:1.4748},
        {nama:'Gorontalo',lon:123.0595,lat:0.5435},
        {nama:'Palu',lon:119.8707,lat:-0.8917},
        {nama:'Kendari',lon:122.5149,lat:-3.9985},
        {nama:'Mamuju',lon:118.8867,lat:-2.6806},
        {nama:'Ambon',lon:128.1814,lat:-3.6954},
        {nama:'Sofifi',lon:127.5690,lat:0.7373},
        {nama:'Jayapura',lon:140.7181,lat:-2.5337},
        {nama:'Manokwari',lon:134.0620,lat:-0.8615},
        {nama:'Sorong',lon:131.2549,lat:-0.8762},
        {nama:'Nabire',lon:135.4950,lat:-3.3682},
        {nama:'Wamena',lon:138.9490,lat:-4.0950},
        {nama:'Merauke',lon:140.4018,lat:-8.4932}

    ];

    // =====================================================
    // INISIALISASI FILTER
    // =====================================================

    options(
        'pk-moda',
        unique(routes.map(r => r.moda))
    );

    options(
        'pk-prov',
        unique(routes.map(r =>
            byId.get(r.asal)?.provinsi
        ))
    );

    options(
        'pk-sektor',
        unique(routes.flatMap(r => r.sektor || []))
    );

    options('pk-jarak', [
        '<100 km',
        '100–300 km',
        '300–700 km',
        '700–1500 km',
        '>1500 km'
    ]);

    const classes = unique(
        routes.map(r => r.klasifikasi)
    );

    const enabled = new Set(classes);

    // =====================================================
    // FILTER SEKTOR DAN KOMODITAS
    // =====================================================

    function cocokSektor(k, sektor) {

        if (!sektor) {
            return true;
        }

        const daftar = Array.isArray(k.sektor)
            ? k.sektor
            : [k.sektor];

        return daftar.some(s =>
            normalize(s) === normalize(sektor)
        );

    }

    function isiKomoditas() {

        const sektor = select('pk-sektor').value;
        const dropdown = select('pk-komoditas');
        const sebelumnya = dropdown.value;
        const daftar = new Map();

        routes.forEach(r => {

            (r.komoditas || []).forEach(k => {

                if (!k.nama || !cocokSektor(k, sektor)) {
                    return;
                }

                const key = normalize(k.nama);

                if (!key) {
                    return;
                }

                if (!daftar.has(key)) {
                    daftar.set(key, String(k.nama).trim());
                }

            });

        });

        dropdown.replaceChildren();

        const semua = document.createElement('option');

        semua.value = '';
        semua.textContent = 'Semua komoditas';

        dropdown.appendChild(semua);

        [...daftar.entries()]
            .sort((a, b) => a[1].localeCompare(b[1], 'id'))
            .forEach(([key, nama]) => {

                const o = document.createElement('option');

                o.value = key;
                o.textContent = nama;

                dropdown.appendChild(o);

            });

        dropdown.value = daftar.has(sebelumnya)
            ? sebelumnya
            : '';

    }

    isiKomoditas();

    classes.forEach(k => {

        const b = document.createElement('button');

        b.type = 'button';
        b.className = 'pk-toggle';
        b.textContent = k;
        b.style.borderLeft = '4px solid ' + color(k);

        b.setAttribute('aria-pressed', 'true');

        b.addEventListener('click', () => {

            if (enabled.has(k)) {
                enabled.delete(k);
            } else {
                enabled.add(k);
            }

            b.setAttribute(
                'aria-pressed',
                String(enabled.has(k))
            );

            selected = null;
            selectedWilayah = null;

            update();

            tutupHasil();

            if (pencarianAktif) {

                fokusSeluruhRute(shown());

            }

        });

        select('pk-klas').appendChild(b);

    });

    // =====================================================
    // INISIALISASI PETA
    // =====================================================

    const svg = d3.select('#pk-map');

    const root = svg.append('g');
    const land = root.append('g');
    const waterLayer = root.append('g');
    const pkSpatialRadiusLayer = root.append('g')
        .attr('class', 'pk-spatial-radius-layer')
        .attr('aria-hidden', 'true')
        .style('pointer-events', 'none');

    const links = root.append('g');
    // Panah arah (asal → tujuan) di tengah garis konektivitas.
    // Bentuk & ukuran panah seragam (px layar) untuk semua jenis rute.
    const PK_ARROW_SHAPE = 'M-6,-4.5 L6,0 L-6,4.5 L-2.8,0 Z';

    const arrowLayer = root.append('g')
        .attr('class', 'pk-arrows')
        .style('pointer-events', 'none');
    const cityLayer = root.append('g');
    const dots = root.append('g');

    const pkFacilityLayer = root.append('g')
        .attr('class', 'pk-facility-layer');

    const projection = d3.geoMercator();

    const path = d3.geoPath(projection);
    // IAS JDIH REFERENCE LAYER V1
    const pkJdihTerminalLayer = root.append('g')
        .attr('class', 'pk-jdih-terminal-layer')
        .style('pointer-events', 'auto');

    let pkJdihTerminalData = [];
    let pkJdihTerminalLoaded = false;

    const pkJdihTerminalAsset =
        @json(asset('data/referensi-angkutan-jalan/terminal-tipe-a.json'));

    const pkJdihRoadAsset =
        @json(asset('data/referensi-angkutan-jalan/perintis-jalan-2026.json'));

    const pkJdihFerryAsset =
        @json(asset('data/referensi-angkutan-jalan/perintis-penyeberangan-2026.json'));

    function pkJdihRenderTerminals() {
        const enabled =
            document.getElementById('pk-jdih-terminal-enabled')?.checked;

        const items = enabled && geo ? pkJdihTerminalData : [];

        const markers = pkJdihTerminalLayer
            .selectAll('g.pk-jdih-terminal')
            .data(items, d => d.no)
            .join(
                enter => {
                    const g = enter.append('g')
                        .attr('class', 'pk-jdih-terminal')
                        .style('cursor', 'pointer');

                    g.append('circle')
                        .attr('r', 5)
                        .attr('fill', '#0e7490')
                        .attr('stroke', '#fff')
                        .attr('stroke-width', 1.5)
                        .attr('vector-effect', 'non-scaling-stroke');

                    g.append('title');
                    return g;
                },
                update => update,
                exit => exit.remove()
            );

        markers.attr('transform', d => {
            const p = projection([d.longitude, d.latitude]);
            return Number.isFinite(p[0]) && Number.isFinite(p[1])
                ? `translate(${p[0]},${p[1]})`
                : 'translate(-9999,-9999)';
        });

        markers.select('title')
            .text(d => `${d.name} | ${d.kabupaten_kota}, ${d.province}`);

        markers.on('click.jdih', (event, d) => {
            event.stopPropagation();

            const detail = document.getElementById('pk-facility-detail');
            if (!detail) return;

            detail.replaceChildren();

            const heading = document.createElement('strong');
            heading.textContent = d.name;
            detail.appendChild(heading);

            [
                ['Kabupaten/Kota', d.kabupaten_kota],
                ['Provinsi', d.province],
                ['Tipe', 'Terminal Tipe A'],
                ['Koordinat', `${d.latitude}, ${d.longitude}`],
                ['Status', d.operational_status],
                ['Verifikasi', d.coordinate_check],
                ['Sumber', d.source],
                ['Halaman', d.page]
            ].forEach(([label, value]) => {
                const p = document.createElement('p');
                p.textContent = `${label}: ${value ?? '-'}`;
                detail.appendChild(p);
            });
        });
    }

    async function pkJdihLoadCatalog(url, expected, searchId, resultId, type) {
        const search = document.getElementById(searchId);
        const output = document.getElementById(resultId);

        if (!search || !output) return;

        try {
            const response = await fetch(url, {
                credentials: 'same-origin'
            });

            if (!response.ok) throw new Error('HTTP ' + response.status);

            const data = await response.json();
            if (!Array.isArray(data.routes) || data.routes.length !== expected) {
                throw new Error('Jumlah referensi tidak sesuai.');
            }

            function render() {
                const query = search.value.trim().toLowerCase();

                const matches = data.routes.filter(item => {
                    const text = [
                        item.route_name,
                        item.province,
                        item.region
                    ].filter(Boolean).join(' ').toLowerCase();

                    return text.includes(query);
                });

                output.replaceChildren();

                const summary = document.createElement('p');
                summary.textContent =
                    `${matches.length} hasil dari ${expected} referensi.`;
                output.appendChild(summary);

                matches.slice(0, 30).forEach(item => {
                    const p = document.createElement('p');
                    const distance = type === 'road'
                        ? `${item.distance_km_pp ?? '-'} km PP`
                        : `${item.distance_mil ?? '-'} mil`;

                    p.textContent =
                        `${item.route_name} | ${item.province} | ${distance} | Hal. ${item.page}`;

                    output.appendChild(p);
                });

                if (matches.length > 30) {
                    const note = document.createElement('small');
                    note.textContent = 'Gunakan pencarian untuk mempersempit hasil.';
                    output.appendChild(note);
                }
            }

            search.addEventListener('input', render);
            render();

        } catch (error) {
            output.textContent = 'Referensi gagal dimuat: ' + error.message;
            console.warn('[IAS JDIH]', error);
        }
    }

    async function pkJdihInitialize() {
        try {
            const response = await fetch(pkJdihTerminalAsset, {
                credentials: 'same-origin'
            });

            if (!response.ok) throw new Error('HTTP ' + response.status);

            const data = await response.json();

            if (!Array.isArray(data.terminals) || data.terminals.length !== 128) {
                throw new Error('Dataset terminal tidak sesuai.');
            }

            pkJdihTerminalData = data.terminals.filter(d => {
                const lat = Number(d.latitude);
                const lon = Number(d.longitude);

                return Number.isFinite(lat) &&
                    Number.isFinite(lon) &&
                    lat >= -11 && lat <= 6 &&
                    lon >= 94 && lon <= 142;
            });

            if (pkJdihTerminalData.length !== 122) {
                throw new Error('Jumlah koordinat valid berubah.');
            }

            pkJdihTerminalLoaded = true;
            pkJdihRenderTerminals();

        } catch (error) {
            console.warn('[IAS JDIH TERMINAL]', error);
        }
    }

    document.getElementById('pk-jdih-terminal-enabled')
        ?.addEventListener('change', pkJdihRenderTerminals);

    pkJdihLoadCatalog(
        pkJdihRoadAsset, 313,
        'pk-jdih-road-search',
        'pk-jdih-road-results', 'road'
    );

    pkJdihLoadCatalog(
        pkJdihFerryAsset, 265,
        'pk-jdih-ferry-search',
        'pk-jdih-ferry-results', 'ferry'
    );

    pkJdihInitialize();

    // IAS DISTRICT DETAIL LAYER

    const iasDistrictDetail = window.IASDistrictDetail

        ? window.IASDistrictDetail.create({

            d3,
            svg,
            root,
            land,
            cityLayer,
            projection,
            path,

            getCityMode: () =>
                document.getElementById('pk-kota').value,

            manifestUrl:
                @json(asset('data/kab-kota/manifest.json')),

            labelsUrl:
                @json(asset('data/indonesia-ibu-kota.json'))

        })

        : null;


    let currentZoom = 1;
    let activeOrigins = new Set();
    let selected = null;
    let selectedWilayah = null;

    // IAS DIRECTION FILTER

    let arahKonektivitas = 'semua';

    // IAS COMMODITY DISTRIBUTION SEARCH

    let pencarianAktif = null;
    let geo = null;

    let ukuranPeta = null;
    let resizeFrame = null;

    // =====================================================
    // UKURAN MARKER ADAPTIF
    // =====================================================

    function radiusTitik(p) {

        const isOrigin = activeOrigins.has(p.id);
        const isSelected = selectedWilayah === p.id;

        const base = isSelected
            ? 8
            : (isOrigin ? 6 : 5);

        const shrink =
            1 + 0.14 * Math.log2(
                Math.max(1, currentZoom)
            );

        return base / (currentZoom * shrink);

    }

    // IAS PK FACILITY RENDER V1

    const pkFacilityColors = {
        1: '#e67e22',
        2: '#1688dc',
        3: '#8b5cf6',
        4: '#159b68'
    };

    const pkFacilityNames = {
        1: 'Fasilitas darat',
        2: 'Pelabuhan',
        3: 'Bandar udara',
        4: 'Stasiun kereta api'
    };

    function pkFacilityColor(f) {

        if (f.is_osm) {
            return f.jenis_fasilitas_osm === 'KANDIDAT_TERMINAL'
                ? '#f59e0b'
                : '#94a3b8';
        }

        if (f.perlu_verifikasi) {
            return '#dc2626';
        }

        return pkFacilityColors[f.id_moda] || '#64748b';
    }

    function pkFacilitySourceAllowed(f, source) {

        switch (source) {

            case 'KEMENHUB':
                return !f.is_osm &&
                    String(f.sumber || '').startsWith('Kemenhub');

            case 'GEOJSON':
                return !f.is_osm &&
                    f.sumber === 'GeoJSON Tim Statistika (Sementara)';

            case 'OSM':
                return f.is_osm;

            default:
                return true;
        }
    }

    // IAS V79: visual audit notes, not routing or coordinate overrides.
    const pkFacilityAuditV79 = {"1862":["Terminal Remu","OSM: bangunan berbeda dalam kompleks terminal; bukan duplikat geometri."],"1863":["Terminal Remu","OSM: bangunan berbeda dalam kompleks terminal; bukan duplikat geometri."],"1864":["BUS DAMRI","OSM mencatat bus_station; fungsi dan layanan saat ini belum terkonfirmasi."],"1876":["Terminal Sorong Selatan","Objek terminal OSM terlihat; berada di Kota Sorong menurut database."],"329":["INANWATAN","Peta menunjukkan kawasan bandara; posisi fasilitas tepat belum terkonfirmasi."],"987":["Inawatan","Titik berada di perairan dekat kawasan Inanwatan; perlu cek dermaga."],"985":["Teminabuan","Titik dekat label Pelabuhan Teminabuan."],"294":["TEMINABUAN","Titik dekat jalan; posisi bandara belum terkonfirmasi."],"249":["MARINDA","Titik dekat jalan pesisir; perlu cek posisi bandara."],"980":["Saonek","Titik di perairan dekat label Port Of Saonek."],"982":["Waigama","Titik di perairan; dermaga belum terlihat jelas."],"983":["Waisai","Titik di perairan sekitar kawasan pelabuhan; perlu cek posisi dermaga."],"344":["AYAWASI","Titik dekat kawasan bandara; posisi tepat perlu cek."],"354":["WERUR","Titik dekat kawasan bandara; posisi tepat perlu cek."],"988":["Sausapor","Titik di perairan; posisi dermaga perlu cek."],"315":["KEBAR","Titik dekat label bandara; batas administrasi dan posisi tepat perlu cek."],"984":["Sorong","Titik di kawasan pesisir dekat pelabuhan; posisi tepat perlu cek."],"981":["Fani","Citra menunjukkan struktur menyerupai dermaga; identitas fasilitas belum terkonfirmasi. Kandidat 1.046117, 131.258067 bukan koordinat final."],"986":["Seget","Kandidat baru menjauhi dermaga; pertahankan koordinat sumber sambil menunggu verifikasi."],"394":["DOMINE EDUARD OSOK","Titik terlihat dalam kawasan bandara; database mencatat Kabupaten Sorong, peta menunjukkan Kota Sorong. Perlu audit administrasi."]};
    function pkFacilityAuditNoteV79(f) {
        const item = pkFacilityAuditV79[String(f.id)];
        return item && String(f.nama || '').trim().toLowerCase() === item[0].toLowerCase() ? item[1] : '';
    }

    function pkShowFacilityDetail(f) {

        const detail = select('pk-facility-detail');

        const rows = [
            ['Moda', pkFacilityNames[f.id_moda]],
            ['Kabupaten/Kota', f.kab_kota],
            ['Provinsi', f.provinsi],
            ['Latitude', f.lat],
            ['Longitude', f.lon],
            ['Sumber', f.sumber]
        ];

        const auditNoteV79 = pkFacilityAuditNoteV79(f);
        if (auditNoteV79) {
            rows.push(['Audit visual (10 Des 2026)', auditNoteV79]);
            rows.push(['Status audit', 'Indikatif - belum verifikasi operasional']);
        }

        if (f.tipe_terminal) {
            rows.push(['Tipe terminal', f.tipe_terminal]);
        }

        if (f.is_osm) {

            rows.push([
                'Jenis fasilitas OSM',
                f.jenis_fasilitas_osm
            ]);

            rows.push([
                'Status verifikasi',
                f.status_verifikasi || 'BELUM_DIVERIFIKASI'
            ]);

            rows.push([
                'Status pencocokan',
                f.status_pencocokan
            ]);
        }

        detail.innerHTML = '';

        const heading = document.createElement('strong');
        heading.textContent = f.nama || 'Fasilitas transportasi';
        detail.appendChild(heading);

        rows.forEach(([label, value]) => {

            const row = document.createElement('div');
            row.style.marginTop = '5px';

            row.textContent =
                label + ': ' + (value ?? '-');

            detail.appendChild(row);
        });

        if (f.is_osm || f.perlu_verifikasi ||
            !f.layak_rekomendasi) {

            const warning = document.createElement('p');

            warning.style.color = '#92400e';

            warning.textContent =
                'Belum layak digunakan untuk rekomendasi otomatis.';

            detail.appendChild(warning);
        }

        // Detail fasilitas menggunakan panel compact.
    }

    // IAS Facility Interaction V80
    function pkFacilityPopupV80(f) {
        let box = document.getElementById('pk-facility-popup-v80');
        if (!box) {
            box = document.createElement('div');
            box.id = 'pk-facility-popup-v80';
            box.style.cssText = 'position:fixed;right:20px;bottom:80px;z-index:2147483000;width:320px;max-width:calc(100vw - 40px);max-height:65vh;overflow:auto;background:white;color:#17334a;border:1px solid #cbd5e1;border-radius:12px;padding:16px;box-shadow:0 8px 30px #0003;font:13px/1.5 sans-serif;';
        }
        const host = document.fullscreenElement || document.body;
        host.appendChild(box);
        box.replaceChildren();
        const close = document.createElement('button');
        close.type = 'button'; close.textContent = 'Tutup';
        close.style.cssText = 'float:right;cursor:pointer';
        close.onclick = () => box.remove();
        box.appendChild(close);
        const heading = document.createElement('h3');
        heading.textContent = f.nama || 'Fasilitas';
        heading.style.margin = '0 0 12px'; box.appendChild(heading);
        const region = points.find(p => String(p.id) === String(f.id_kab_kota));
        const fields = [['ID fasilitas', f.id], ['Wilayah', region?.nama || f.id_kab_kota], ['Sumber', f.sumber], ['Koordinat', `${f.lat}, ${f.lon}`], ['Tipe terminal', f.tipe_terminal], ['Status verifikasi', f.status_verifikasi], ['Audit visual', pkFacilityAuditNoteV79(f)], ['Keterangan', 'Referensi lokasi; bukan bukti layanan operasional.']];
        fields.forEach(([label,value]) => {
            if (value == null || value === '') return;
            const line = document.createElement('div');
            line.style.marginBottom = '7px';
            const strong = document.createElement('strong'); strong.textContent = label + ': ';
            line.append(strong, document.createTextNode(String(value))); box.appendChild(line);
        });
        if (Number.isFinite(f.lat) && Number.isFinite(f.lon)) {
            const link = document.createElement('a');
            link.href = 'https://www.google.com/maps?q=' + encodeURIComponent(f.lat + ',' + f.lon);
            link.target = '_blank'; link.rel = 'noopener noreferrer'; link.textContent = 'Buka koordinat di Google Maps'; box.appendChild(link);
        }
    }

    function pkFacilitySearchV80() {
        const controls = select('pk-facility-controls');
        if (!controls || document.getElementById('pk-facility-search-v80')) return;
        const panel = document.createElement('div'); panel.style.cssText = 'width:100%;margin:8px 0;';
        const label = document.createElement('label'); label.textContent = 'Cari fasilitas'; label.htmlFor = 'pk-facility-search-v80';
        const input = document.createElement('input'); input.id = 'pk-facility-search-v80'; input.type = 'search'; input.placeholder = 'Contoh: Fani, Seget, Remu'; input.style.cssText = 'display:block;width:100%;padding:8px;border:1px solid #cbd5e1;border-radius:7px;';
        const results = document.createElement('div'); results.style.cssText = 'max-height:150px;overflow:auto;';
        panel.append(label,input,results); controls.appendChild(panel);
        input.addEventListener('input', () => {
            results.replaceChildren();
            const q = input.value.trim().toLowerCase(); if (!q) return;
            const matches = pkFacilities.filter(f => String(f.nama || '').toLowerCase().includes(q));
            matches.slice(0,20).forEach(f => {
                const button = document.createElement('button'); button.type = 'button'; button.style.cssText = 'display:block;width:100%;text-align:left;padding:6px;cursor:pointer;';
                button.textContent = `${f.nama} | ${f.sumber || ''} | ID ${f.id}`;
                button.onclick = () => {
                    select('pk-facility-enabled').checked = true;
                    const mode = controls.querySelector('[data-pk-facility-mode="' + Number(f.id_moda) + '"]');
                    if (mode) mode.checked = true;
                    pkRenderFacilities();
                    const marker = pkFacilityLayer.selectAll('g.pk-facility-point').filter(d => String(d.id) === String(f.id)).node();
                    // IAS V80A: use native geographic projection and map focus.
                    if (marker && geo && Number.isFinite(f.lat) && Number.isFinite(f.lon)) {
                        const toggle = Array.from(document.querySelectorAll('button')).find(b => b.getClientRects().length && b.textContent.trim().toLowerCase() === 'tutup filter');
                        if (toggle) toggle.click();
                        requestAnimationFrame(() => requestAnimationFrame(() => {
                            // IAS V80B: center the actual rendered marker in the visible SVG.
                            const root = svg.node();
                            const targetMarker = pkFacilityLayer.selectAll('g.pk-facility-point').filter(d => String(d.id) === String(f.id)).select('circle.pk-facility-marker').node();
                            if (!root || !targetMarker) return;
                            const matrix = root.getScreenCTM();
                            const markerMatrix = targetMarker.getScreenCTM();
                            if (!matrix || !markerMatrix) return;
                            const inv = matrix.inverse();
                            const p = root.createSVGPoint();
                            p.x = targetMarker.cx.baseVal.value;
                            p.y = targetMarker.cy.baseVal.value;
                            const pos = p.matrixTransform(markerMatrix).matrixTransform(inv);
                            const world = d3.zoomTransform(root).invert([pos.x, pos.y]);
                            const rect = root.getBoundingClientRect();
                            p.x = (Math.max(0,rect.left) + Math.min(window.innerWidth,rect.right)) / 2;
                            p.y = (Math.max(0,rect.top) + Math.min(window.innerHeight,rect.bottom)) / 2;
                            const center = p.matrixTransform(inv);
                            const extent = zoom.scaleExtent();
                            const k = Math.max(extent[0], Math.min(extent[1], 32));
                            if (![...world,center.x,center.y,k].every(Number.isFinite)) return;
                            svg.interrupt().transition().duration(650).call(zoom.transform,
                                d3.zoomIdentity.translate(center.x,center.y).scale(k).translate(-world[0],-world[1]));
                            pkFacilityLayer.selectAll('g.pk-facility-point').selectAll('circle.pk-facility-focus-v80a').remove();
                            const selectedMarker = pkFacilityLayer.selectAll('g.pk-facility-point').filter(d => String(d.id) === String(f.id));
                            selectedMarker.append('circle').attr('class','pk-facility-focus-v80a')
                                .attr('cx', selectedMarker.select('circle.pk-facility-marker').attr('cx') || 0)
                                .attr('cy', selectedMarker.select('circle.pk-facility-marker').attr('cy') || 0)
                                .attr('r', 10 / Math.max(1,currentZoom)).attr('fill','none')
                                .attr('stroke','#f59e0b').attr('stroke-width',2)
                                .attr('vector-effect','non-scaling-stroke').style('pointer-events','none');
                        }));
                    }
                    pkFacilityPopupV80(f);
                    if (!marker) { const note = document.createElement('div'); note.textContent = 'Marker tidak terlihat: periksa filter sumber fasilitas.'; document.getElementById('pk-facility-popup-v80')?.appendChild(note); }
                    results.replaceChildren(); input.value = f.nama;
                };
                results.appendChild(button);
            });
            if (!matches.length) results.textContent = 'Fasilitas tidak ditemukan.';
        });
    }
    document.addEventListener('fullscreenchange', () => {
        const popup = document.getElementById('pk-facility-popup-v80');
        if (popup) (document.fullscreenElement || document.body).appendChild(popup);
    });
    // Run after the map script has initialized.
    window.addEventListener('load', pkFacilitySearchV80, {once:true});
    if (document.readyState === 'complete') pkFacilitySearchV80();

    // IAS V81: independent, indicative JDIH route explorer.
    function pkJdihExplorerV81() {
        const controls = select('pk-facility-controls');
        if (!controls || document.getElementById('pk-jdih-v81')) return;
        const panel = document.createElement('div');
        panel.id = 'pk-jdih-v81';
        panel.style.cssText = 'width:100%;padding:10px;border:1px solid #cbd5e1;border-radius:8px;margin-top:8px;';
        const make = (tag, text) => { const e = document.createElement(tag); if (text) e.textContent = text; return e; };
        const title = make('strong','Eksplorasi trayek JDIH - seluruh moda');
        const mode = make('select');
        const modes = {darat:'Jalan',penyeberangan:'Penyeberangan',pelayaran:'Pelayaran',penerbangan:'Penerbangan',perkeretaapian:'Kereta api'};
        for (const [v,t] of [['','Semua moda'],...Object.entries(modes)]) { const o=make('option',t); o.value=v; mode.append(o); }
        const query=make('input'); query.type='search'; query.placeholder='Cari trayek / titik singgah';
        const load=make('button','Muat referensi'); load.type='button';
        const clear=make('button','Hapus trayek dari peta'); clear.type='button';
        const status=make('div','Referensi dokumen, bukan jalur operasional.');
        const results=make('div'); results.style.cssText='max-height:160px;overflow:auto;';
        const bar=make('div'); bar.className='pk-jdih-v82-bar';
        const modeLabel=make('label','Moda trayek'); modeLabel.append(mode);
        const queryLabel=make('label','Cari nama trayek / titik lintasan'); queryLabel.append(query);
        query.placeholder='Contoh: Sorong, Waisai, Seget';
        load.textContent='Cari referensi'; load.className='pk-jdih-v82-load';
        clear.textContent='Hapus dari peta'; status.className='pk-jdih-v82-status';
        bar.append(modeLabel,queryLabel,load,clear);
        panel.append(title,bar,status,results); select('pk-fb-more').append(panel);
        query.addEventListener('keydown',event=>{if(event.key==='Enter'){event.preventDefault();load.click();}});
        let rows=[], selectedRow=null, layer=null;
        const facilities=new Map(pkFacilities.map(f=>[String(f.id),f]));
        const regions=new Map(points.map(p=>[String(p.id),p]));
        function resolve(p) {
            const obj=p.provider==='DATABASE'?facilities.get(String(p.id)):
                ['MASTER_WILAYAH','MASTER_WILAYAH_ADMIN'].includes(p.provider)?regions.get(String(p.id)):null;
            if (!obj || obj.lat==null || obj.lon==null || obj.lat==='' || obj.lon==='') return null;
            const lat=Number(obj.lat),lon=Number(obj.lon);
            if (!Number.isFinite(lat)||!Number.isFinite(lon)||lat < -12||lat > 7||lon < 94||lon > 142) return null;
            return {lat,lon,kind:p.provider==='DATABASE'?'Kandidat fasilitas':'Padanan wilayah'};
        }
        // IAS V91: indicative stop distribution, independent of selected route.
        const spreadDefs = [
            ['jalan-perintis-2026','Jalan Perintis 2026','#b45309'],
            ['penyeberangan-2026','Penyeberangan 2026','#0891b2'],
            ['kapal-perintis-2026','Kapal Perintis 2026','#2563eb'],
            ['rede-transport-2026','Rede Transport 2026','#0d9488'],
            ['tol-laut-2025','Tol Laut 2025 (historis)','#9333ea'],
            ['ternak-2025','Angkutan Ternak 2025 (historis)','#be185d'],
            ['penerbangan-2026','Penerbangan 2026','#64748b'],
            ['ka-perintis-2025','Kereta Api Perintis 2025 (historis)','#15803d']
        ];
        const spreadBox=make('div'); spreadBox.className='pk-v92-spread'; spreadBox.style.cssText='padding:10px;margin:8px 0;border:1px solid #dce5ee;border-radius:8px;';
        const spreadTitle=make('strong','Sebaran titik referensi JDIH');
        const spreadInfo=make('div','Centang kategori untuk memuat sebaran fasilitas yang memiliki padanan ID. Bukan layanan operasional.');
        spreadInfo.style.cssText='font-size:11px;color:#64748b;margin:6px 0;';
        const spreadGrid=make('div'); spreadGrid.className='pk-v92-spread-grid'; spreadGrid.style.cssText='display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:6px;';
        const spreadControls=new Map(); let spreadRows=null, spreadPending=null, spreadLayer=null;
        spreadBox.append(spreadTitle,spreadInfo,spreadGrid); panel.insertBefore(spreadBox,bar);
        for(const [key,label,color] of spreadDefs){
            const wrap=make('label'); wrap.style.cssText='display:flex;align-items:center;gap:6px;border:1px solid #dce5ee;border-radius:6px;padding:7px;font-size:12px;cursor:pointer;';
            const cb=make('input'); cb.type='checkbox'; cb.style.cssText='width:auto;flex:none;accent-color:'+color;
            const t=make('span',label); const count=make('small',''); count.style.marginLeft='auto';
            wrap.append(cb,t,count); spreadGrid.append(wrap); spreadControls.set(key,{cb,count});
            cb.addEventListener('change',async()=>{try{if(cb.checked)await fetchSpread();drawSpread();}catch(e){cb.checked=false;spreadInfo.textContent='Gagal memuat sebaran: '+e.message;}});
        }
        async function fetchSpread(){
            if(spreadRows)return;
            if(!spreadPending)spreadPending=(async()=>{
                const res=await fetch(@json(route('jdih.reference.map')),{cache:'no-store',credentials:'same-origin'});
                if(!res.ok)throw Error('HTTP '+res.status);
                const data=await res.json();
                if(data.version!=='V77B'||data.routing_eligible!==false||!Array.isArray(data.routes))throw Error('Format referensi tidak cocok');
                spreadRows=data.routes.filter(r=>r.routing_eligible===false&&Array.isArray(r.points));
                for(const [key,c] of spreadControls){const n=spreadRows.filter(r=>r.dataset===key).length;c.count.textContent=String(n)+' trayek';c.cb.disabled=n===0;if(!n)c.cb.checked=false;}
            })().finally(()=>{spreadPending=null;});
            await spreadPending;
        }
        function spreadPopup(d){
            document.getElementById('pk-jdih-spread-popup-v91')?.remove();
            const box=make('div');box.id='pk-jdih-spread-popup-v91';box.style.cssText='position:fixed;right:18px;bottom:60px;z-index:9999;width:min(340px,85vw);max-height:65vh;overflow:auto;background:white;color:#172b42;border:1px solid #cbd5e1;border-radius:10px;padding:14px;box-shadow:0 4px 18px #0002;font-size:12px;';
            const close=make('button','Tutup');close.type='button';close.style.float='right';close.onclick=()=>box.remove();
            box.append(close,make('strong',d.name),make('p',`${d.routes.size} referensi terkait. Padanan fasilitas indikatif, bukan bukti layanan aktual.`));
            for(const r of d.routes.values()){
                const b=make('button',`${r.year} | ${r.name||r.id}`);b.type='button';b.style.cssText='display:block;width:100%;text-align:left;margin:5px 0;padding:7px;white-space:normal;';
                b.onclick=()=>{box.remove();selectedRow=r;aturFilter(false);requestAnimationFrame(()=>{draw(true);popup(r);});};box.append(b);
            }
            (document.fullscreenElement||document.body).append(box);
        }
        function drawSpread(){
            if(!geo||!spreadRows)return;
            if(!spreadLayer||!spreadLayer.node()?.isConnected)spreadLayer=d3.select(pkFacilityLayer.node().parentNode).append('g').attr('class','pk-jdih-spread-v91');
            const grouped=new Map(); let occurrences=0, mapped=0;
            for(const [key,label,color] of spreadDefs){
                if(!spreadControls.get(key).cb.checked)continue;
                for(const r of spreadRows.filter(r=>r.dataset===key))for(const p of r.points){
                    occurrences++;
                    if(p.provider!=='DATABASE')continue;
                    const c=resolve(p);if(!c)continue;
                    const xy=projection([c.lon,c.lat]);if(!xy||!xy.every(Number.isFinite))continue;
                    mapped++;const id=String(p.id);
                    if(!grouped.has(id))grouped.set(id,{xy,name:facilities.get(id)?.nama||p.name,color,routes:new Map(),categories:new Set()});
                    const entry=grouped.get(id);entry.routes.set(r.id,r);entry.categories.add(key);
                }
            }
            const marks=spreadLayer.selectAll('circle').data([...grouped.values()],d=>d.name+'|'+d.xy.join(','));
            marks.exit().remove();
            const merged=marks.enter().append('circle').merge(marks).attr('cx',d=>d.xy[0]).attr('cy',d=>d.xy[1]).attr('r',5/Math.max(1,currentZoom)).attr('fill',d=>d.categories.size>1?'#475569':d.color).attr('stroke','#fff').attr('stroke-width',1.4).attr('vector-effect','non-scaling-stroke').style('cursor','pointer').on('click',(event,d)=>{event.stopPropagation();spreadPopup(d);});
            merged.selectAll('title').data(d=>[d]).join('title').text(d=>`${d.name} | ${d.routes.size} referensi JDIH`);
            spreadLayer.raise();if(layer)layer.raise();
            spreadInfo.textContent=`${grouped.size} fasilitas unik; ${mapped}/${occurrences} kemunculan titik memiliki padanan fasilitas yang dapat ditampilkan. Abu-abu: beberapa kategori. Titik lain tetap tekstual.`;
        }
        zoom.on('zoom.jdihSpreadV91',event=>{if(spreadLayer)spreadLayer.selectAll('circle').attr('r',5/Math.max(1,event.transform.k));});
        document.addEventListener('fullscreenchange',()=>{const b=document.getElementById('pk-jdih-spread-popup-v91');if(b)(document.fullscreenElement||document.body).append(b);if(spreadRows)requestAnimationFrame(drawSpread);});
        window.addEventListener('resize',()=>{if(spreadRows)requestAnimationFrame(drawSpread);});
        function popup(row) {
            document.getElementById('pk-jdih-popup-v81')?.remove();
            const box=make('div'); box.id='pk-jdih-popup-v81'; box.style.cssText='position:fixed;right:18px;bottom:60px;z-index:9999;width:min(330px,85vw);max-height:65vh;overflow:auto;background:white;color:#172b42;border:1px solid #cbd5e1;border-radius:10px;padding:14px;box-shadow:0 4px 18px #0002;font-size:12px;';
            const close=make('button','Tutup'); close.type='button'; close.style.float='right'; close.onclick=()=>box.remove(); box.append(close,make('strong',row.name||row.id));
            const add=(s)=>{const e=make('div',s);e.style.marginTop='7px';box.append(e);};
            add(`${modes[row.mode]||row.mode} | ${row.year||'-'}${row.historical?' | Historis':''}`);
            add('Regulasi: '+(typeof row.source==='string'?row.source:row.dataset||'-')+(row.page!=null?' | Hal. '+row.page:''));
            if(row.distance!=null) add('Jarak dokumen: '+row.distance+' '+(row.unit||''));
            if(row.trip!=null) add('Target trip: '+row.trip);
            if(row.code) add('Kode: '+row.code);
            if(row.service) add('Layanan: '+row.service);
            add('Lintasan (urutan dokumen):');
            (row.points||[]).forEach((p,i)=>add(`${i+1}. ${p.name} - ${resolve(p)?.kind||'Tekstual / belum dipetakan'}`));
            add('Garis putus-putus hanya skema antar titik berurutan, bukan jalur perjalanan. Tidak digunakan untuk routing.');
            (document.fullscreenElement||document.body).append(box);
        }
        function draw(focus=false) {
            if (!geo || !selectedRow) return;
            if (!layer || !layer.node()?.isConnected) layer=d3.select(pkFacilityLayer.node().parentNode).append('g').attr('class','pk-jdih-layer-v81');
            layer.selectAll('*').remove(); layer.raise();
            const mapped=(selectedRow.points||[]).map((p,i)=>{const c=resolve(p);const xy=c?projection([c.lon,c.lat]):null;return {p,i,xy:xy&&xy.every(Number.isFinite)?xy:null};});
            const valid=mapped.filter(p=>p.xy); const k=Math.max(1,currentZoom);
            const color={darat:'#b45309',penyeberangan:'#0891b2',pelayaran:'#2563eb',penerbangan:'#7c3aed',perkeretaapian:'#15803d'}[selectedRow.mode]||'#475569';
            for(let i=1;i<mapped.length;i++){const a=mapped[i-1],b=mapped[i];if(!a.xy||!b.xy||a.xy.join()===b.xy.join())continue;layer.append('line').attr('x1',a.xy[0]).attr('y1',a.xy[1]).attr('x2',b.xy[0]).attr('y2',b.xy[1]).attr('stroke',color).attr('stroke-width',2).attr('vector-effect','non-scaling-stroke').attr('stroke-dasharray','5 5').style('pointer-events','none');}
            const g=layer.selectAll('g.pk-jdih-stop-v81').data(valid).join('g').attr('class','pk-jdih-stop-v81').attr('transform',d=>`translate(${d.xy.join(',')})`).style('cursor','pointer').on('click',(event)=>{event.stopPropagation();popup(selectedRow);});
            g.append('circle').attr('r',6/k).attr('fill',color).attr('stroke','#fff').attr('stroke-width',1.5).attr('vector-effect','non-scaling-stroke');
            g.append('title').text(d=>`${d.i+1}. ${d.p.name} | Indikatif JDIH`);
            status.textContent=`${valid.length}/${mapped.length} titik dapat dipetakan; sisanya tekstual. Garis skematis.`;
            if(focus&&valid.length) fokusKoordinat(valid.map(p=>p.xy),12);
        }
        function list() {
            results.replaceChildren(); const q=query.value.trim().toLowerCase();
            const hits=rows.filter(r=>(!mode.value||r.mode===mode.value)&&(!q||[r.name,r.code,...(r.points||[]).map(p=>p.name)].join(' ').toLowerCase().includes(q)));
            status.textContent=`${hits.length} trayek referensi; tampil maksimal 50 hasil. Pilih satu trayek.`;
            hits.slice(0,50).forEach(r=>{const b=make('button',`${modes[r.mode]||r.mode} | ${r.name||r.id}`);b.type='button';b.style.cssText='display:block;width:100%;text-align:left;padding:6px;margin:2px 0;';b.onclick=()=>{selectedRow=r;aturFilter(false);requestAnimationFrame(()=>{draw(true);popup(r);});};results.append(b);});
        }
        load.onclick=async()=>{load.disabled=true;status.textContent='Memuat referensi...';try{const res=await fetch(@json(route('jdih.reference.map')), {cache:'no-store',credentials:'same-origin'});if(!res.ok)throw Error('HTTP '+res.status);const data=await res.json();if(data.version!=='V77B'||data.routing_eligible!==false||!Array.isArray(data.routes))throw Error('Format referensi tidak cocok');rows=data.routes.filter(r=>r.routing_eligible===false&&Array.isArray(r.points));list();}catch(e){status.textContent='Gagal memuat: '+e.message;}finally{load.disabled=false;}};
        query.addEventListener('input',list); mode.addEventListener('change',list);
        clear.onclick=()=>{selectedRow=null;layer?.remove();layer=null;document.getElementById('pk-jdih-popup-v81')?.remove();list();};
        zoom.on('zoom.jdihV81',event=>{if(layer)layer.selectAll('circle').attr('r',6/Math.max(1,event.transform.k));});
        document.addEventListener('fullscreenchange',()=>{const b=document.getElementById('pk-jdih-popup-v81');if(b)(document.fullscreenElement||document.body).append(b);if(selectedRow)requestAnimationFrame(()=>draw(false));});
        window.addEventListener('resize',()=>{if(selectedRow)requestAnimationFrame(()=>draw(false));});
    }
    window.addEventListener('load',pkJdihExplorerV81,{once:true});
    if(document.readyState==='complete') pkJdihExplorerV81();

    // IAS V83 tabs: keep original controls and listeners in their original parents.
    function pkFilterTabsV83() {
        const root = select('pk-filterbar'), more = select('pk-fb-more');
        const main = root?.querySelector('.pk-fb-main');
        const facility = more?.querySelector('.pk-facility-field');
        const explorer = select('pk-jdih-v81');
        if (!root || !more || !main || !facility || !explorer || root.querySelector('.pk-v83-tabs')) return;
        // Locate the legacy reference field by its visible label, without moving controls.
        const legacy = [...more.children].find(el => el !== facility && el !== explorer && /Referensi Angkutan JDIH/i.test(el.textContent));
        const nav = document.createElement('div'); nav.className='pk-v83-tabs'; nav.setAttribute('role','tablist');
        main.parentNode.insertBefore(nav,main);
        let active='pengajuan', previousMore=more.hidden;
        const buttons=[];
        const hide=(el,yes)=>el?.classList.toggle('pk-v83-hidden',yes);
        function activate(key) {
            if(active==='pengajuan' && key!=='pengajuan') previousMore=more.hidden;
            active=key;
            hide(main,key!=='pengajuan');
            more.classList.toggle('pk-v83-other',key!=='pengajuan');
            for(const el of more.children) {
                const group=el===facility?'fasilitas':(el===explorer||el===legacy?'jdih':'pengajuan');
                hide(el,group!==key);
            }
            more.hidden=key==='pengajuan'?previousMore:false;
            moreButton.setAttribute('aria-expanded',String(!more.hidden));
            moreButton.classList.toggle('is-open',!more.hidden);
            buttons.forEach(b=>b.setAttribute('aria-selected',String(b.dataset.tab===key)));
            root.scrollTop=0;
        }
        for(const [key,label] of [['pengajuan','Pengajuan'],['fasilitas','Fasilitas'],['jdih','Trayek JDIH']]) {
            const b=document.createElement('button'); b.type='button';b.dataset.tab=key;b.textContent=label;b.setAttribute('role','tab');b.onclick=()=>activate(key);buttons.push(b);nav.append(b);
        }
        activate('pengajuan');
    }
    window.addEventListener('load',pkFilterTabsV83,{once:true});
    if(document.readyState==='complete') queueMicrotask(pkFilterTabsV83);
    function pkResizeFacilityMarkers() {

        const scale = Math.max(1, currentZoom);

        pkFacilityLayer
            .selectAll('circle.pk-facility-marker')
            .attr('r', 2.8 / scale);
        pkFacilityLayer.selectAll('circle.pk-facility-focus-v80a').attr('r', 10 / scale);
    }

    function pkRenderFacilities() {

        const enabled =
            select('pk-facility-enabled').checked;

        const source =
            select('pk-facility-source').value;

        select('pk-facility-options').hidden = !enabled;

        const allowedModes = new Set(
            Array.from(document.querySelectorAll(
                '[data-pk-facility-mode]:checked'
            )).map(input =>
                Number(input.dataset.pkFacilityMode)
            )
        );

        const items = enabled && geo
            ? pkFacilities.filter(f =>
                allowedModes.has(f.id_moda) &&
                pkFacilitySourceAllowed(f, source)
            )
            : [];

        const markers = pkFacilityLayer
            .selectAll('g.pk-facility-point')
            .data(items, f => f.id)
            .join(
                enter => {

                    const g = enter.append('g')
                        .attr('class', 'pk-facility-point')
                        .style('cursor', 'pointer');

                    g.append('circle')
                        .attr('class', 'pk-facility-marker')
                        .attr('vector-effect', 'non-scaling-stroke');

                    g.append('title');

                    return g;
                },
                update => update,
                exit => exit.remove()
            );

        markers.attr('transform', f => {

            const p = projection([f.lon, f.lat]);

            return `translate(${p[0]},${p[1]})`;
        });

        markers.select('circle')
            .attr('fill', pkFacilityColor)
            .attr('stroke', f => f.is_osm ? '#475569' : '#fff')
            .attr('stroke-width', 1.2);

        markers.select('title')
            .text(f => `${f.nama} - ${f.sumber || ''}${pkFacilityAuditNoteV79(f) ? ' | Audit visual: indikatif' : ''}`);

        markers.on('click.facility', (event, f) => {

            event.stopPropagation();

            pkShowFacilityDetail(f);
            pkFacilityPopupV80(f);
        });

        pkResizeFacilityMarkers();

        select('pk-facility-count').textContent =
            items.length.toLocaleString('id-ID') + ' fasilitas';
    }

    select('pk-facility-controls').addEventListener(
        'change',
        () => {

            select('pk-facility-detail').textContent = '';

            pkRenderFacilities();
        pkJdihRenderTerminals();
        }
    );

    function sesuaikanUkuranTitik() {

        dots.selectAll('circle.pk-point')
            .attr('r', radiusTitik);

    }

    const zoom = d3.zoom()

        .scaleExtent([1, 16])

        .on('zoom', e => {

            sembunyikanSmartTooltip();


            root.attr('transform', e.transform);

            currentZoom = e.transform.k;

            // Panah arah (independen & multimoda) ikut menyesuaikan
            // ukuran setiap kali zoom berubah.
            try { sesuaikanPanah(); } catch (err) { /* belum siap saat inisialisasi */ }

            pkSpatialResizeLabels();

            pkResizeFacilityMarkers();

            sesuaikanUkuranTitik();

            gambarLabelKota();

            gambarLabelPerairan();

        });

    svg.call(zoom);

    zoom.on('end.panah', () => {
        try { sesuaikanPanah(); } catch (err) { /* belum siap */ }
    });

    // IAS PK ROAD NETWORK AND ROUTING BRIDGE

    @php
        $pkRoutingEnabled =
            (bool) config('routing.enabled', false)
            && (bool) config('routing.external_requests_enabled', false)
            && app()->environment(['local', 'testing']);
    @endphp

    const pkRoutingEnabled = @json($pkRoutingEnabled);

    let pkRoutingGeometry = null;
    let pkRoutingPanel = null;

    // =================================================
    // GEOMETRI HASIL ROUTING AKTUAL
    // =================================================

    if (window.IASRoadRoutingLayer) {

        pkRoutingGeometry =
            window.IASRoadRoutingLayer.create({

                root,

                beforeLayer:dots,

                projection:point =>
                    projection(point)

            });

    }

    function pkSelectedRoutingRoute() {

        if (!selected) return null;

        const route = pkSpatialIndex.get(
            String(selected.id_hubungan)
        );

        return route && Number(route.moda) === 1
            ? route
            : null;

    }

    function pkAcceptRoutingResult(result) {

        const route = pkSelectedRoutingRoute();

        if (
            !result ||
            !route ||
            String(result.id_hubungan) !==
                String(route.id_hubungan)
        ) {

            pkRoutingGeometry?.clear();

            return;

        }

        if (!pkRoutingGeometry?.matches(
            result.id_hubungan
        )) {

            pkRoutingGeometry?.setResult(result);

        }

    }

    // =================================================
    // PANEL ROUTING ASLI
    // =================================================

    if (window.IASRoadRoutingPanel) {

        pkRoutingPanel =
            window.IASRoadRoutingPanel.create({

                host:select('pk-detail'),

                endpoint:
                    @json(route('peta.geospasial.routing')),

                enabled:pkRoutingEnabled,

                getRoute:pkSelectedRoutingRoute,

                onResult:pkAcceptRoutingResult,

                onLayout:() => {

                    iasInteractiveCard?.schedule();

                }

            });

    }

    // =================================================
    // TERUSKAN TOMBOL DARI CARD VISUAL KE PANEL ASLI
    // =================================================

    document.addEventListener('click',event => {

        const button = event.target.closest(
            '#pk-interactive-card .gsd-routing-button'
        );

        if (!button || button.disabled) return;

        const visualPanel = button.closest(
            '.gsd-routing-panel'
        );

        const originalPanel = select('pk-detail')
            .querySelector('.gsd-routing-panel');

        if (!visualPanel || !originalPanel) return;

        const visualButtons = [

            ...visualPanel.querySelectorAll(
                '.gsd-routing-button'
            )

        ];

        const originalButtons = [

            ...originalPanel.querySelectorAll(
                '.gsd-routing-button'
            )

        ];

        const index = visualButtons.indexOf(button);

        const target = originalButtons[index];

        if (
            !target ||
            target.disabled ||
            target.textContent.trim() !==
                button.textContent.trim()
        ) {
            return;
        }

        event.preventDefault();
        event.stopPropagation();

        target.click();

        iasInteractiveCard?.schedule();

    },true);

    zoom.on(
        'start.iasTooltip',
        sembunyikanSmartTooltip
    );

    document.addEventListener(
        'fullscreenchange',
        sembunyikanSmartTooltip
    );

    window.addEventListener(
        'blur',
        sembunyikanSmartTooltip
    );

    window.addEventListener(
        'scroll',
        sembunyikanSmartTooltip,
        true
    );

    window.addEventListener(
        'resize',
        sembunyikanSmartTooltip
    );


    // =====================================================
    // FULLSCREEN DAN SIDEBAR
    // =====================================================

    const shell = select('pk-shell');
    const panel = select('pk-panel');
    const fullscreenButton = select('pk-fullscreen');

    let fullscreenAktif = false;
    let sidebarSebelumFullscreen = false;
    let bodyOverflowSebelumnya = '';

    function fullscreenNativeAktif() {

        return document.fullscreenElement === shell;

    }

    function fullscreenFallbackAktif() {

        return shell.classList.contains(
            'pk-fullscreen-fallback'
        );

    }

    function sedangFullscreen() {

        return fullscreenNativeAktif()
            || fullscreenFallbackAktif();

    }

    function jadwalkanRender() {

        if (resizeFrame !== null) {

            cancelAnimationFrame(resizeFrame);

        }

        resizeFrame = requestAnimationFrame(() => {

            resizeFrame = null;

            render();

        });

    }

    function aturSidebar() {

        // Sidebar sudah dihapus; pengaturan ada di bar filter atas.
        shell.classList.add('pk-sidebar-hidden');

        jadwalkanRender();

    }

    function sinkronFullscreen() {

        const aktif = sedangFullscreen();

        if (aktif && !fullscreenAktif) {

            fullscreenAktif = true;

            aturSidebar(true);

        } else if (!aktif && fullscreenAktif) {

            fullscreenAktif = false;

            aturSidebar(
                sidebarSebelumFullscreen
            );

        }

        fullscreenButton.setAttribute(
            'aria-pressed',
            String(aktif)
        );

        select('pk-fullscreen-text').textContent =
            aktif
                ? 'Keluar fullscreen'
                : 'Fullscreen';

        fullscreenButton.title = aktif
            ? 'Keluar fullscreen (Esc)'
            : 'Tampilkan layar penuh';

        fullscreenButton.setAttribute(
            'aria-label',
            fullscreenButton.title
        );

        select('pk-fullscreen-icon').innerHTML = aktif

            ? '<path d="M3 8h5V3M21 8h-5V3M16 21v-5h5M8 21v-5H3"/>'

            : '<path d="M8 3H3v5M16 3h5v5M21 16v5h-5M8 21H3v-5"/>';

        jadwalkanRender();

    }

    function masukFallback() {

        bodyOverflowSebelumnya =
            document.body.style.overflow;

        document.body.style.overflow = 'hidden';

        shell.classList.add(
            'pk-fullscreen-fallback'
        );

        sinkronFullscreen();

    }

    function keluarFallback() {

        shell.classList.remove(
            'pk-fullscreen-fallback'
        );

        document.body.style.overflow =
            bodyOverflowSebelumnya;

        sinkronFullscreen();

    }

    async function toggleFullscreen() {

        if (fullscreenNativeAktif()) {

            try {

                await document.exitFullscreen();

            } catch (err) {

                console.warn(
                    'Gagal keluar fullscreen:',
                    err
                );

            }

            return;

        }

        if (fullscreenFallbackAktif()) {

            keluarFallback();

            return;

        }

        sidebarSebelumFullscreen =
            shell.classList.contains(
                'pk-sidebar-hidden'
            );

        if (
            typeof shell.requestFullscreen === 'function'
            && document.fullscreenEnabled !== false
        ) {

            try {

                await shell.requestFullscreen();

                sinkronFullscreen();

            } catch (err) {

                masukFallback();

            }

        } else {

            masukFallback();

        }

    }

    fullscreenButton.addEventListener(
        'click',
        toggleFullscreen
    );

    // Legenda: tersembunyi saat peta dibuka, ditampilkan lewat tombol.
    const legendButton = select('pk-toggle-legend');
    const legendBox = select('pk-legend-collapse');

    function aturLegenda(tampil) {

        legendBox.classList.toggle('pk-legend-off', !tampil);

        if (tampil) {
            legendBox.open = true;
        }

        legendButton.setAttribute('aria-expanded', String(tampil));

        const teks = tampil ? 'Tutup legenda' : 'Legenda';

        select('pk-legend-text').textContent = teks;
        legendButton.title = teks;
        legendButton.setAttribute('aria-label', teks);

    }

    legendButton.addEventListener('click', () => {
        aturLegenda(legendBox.classList.contains('pk-legend-off'));
    });

    // Bar filter: tersembunyi saat peta dibuka, tampil lewat tombol Filter.
    const filterButton = select('pk-toggle-filter');
    const filterBar = select('pk-filterbar');

    function aturFilter(tampil) {

        filterBar.classList.toggle('pk-filterbar-off', !tampil);
        shell.classList.toggle('pk-filter-open', tampil);

        filterButton.setAttribute('aria-expanded', String(tampil));

        const teks = tampil ? 'Tutup filter' : 'Filter';

        select('pk-filter-text').textContent = teks;
        filterButton.title = teks;
        filterButton.setAttribute('aria-label', teks);

    }

    filterButton.addEventListener('click', () => {
        aturFilter(filterBar.classList.contains('pk-filterbar-off'));
    });

    // Filter lainnya (status, jarak, periode) pada bar atas.
    const moreButton = select('pk-filter-more');
    const morePanel = select('pk-fb-more');

    moreButton.addEventListener('click', () => {

        const buka = morePanel.hidden;

        morePanel.hidden = !buka;
        moreButton.setAttribute('aria-expanded', String(buka));
        moreButton.classList.toggle('is-open', buka);

    });

    document.addEventListener(
        'fullscreenchange',
        sinkronFullscreen
    );

    document.addEventListener('keydown', e => {

        if (
            e.key === 'Escape'
            && fullscreenFallbackAktif()
        ) {

            e.preventDefault();

            keluarFallback();

        }

    });

    // Menampilkan sidebar ketika pengguna
    // memilih titik atau garis konektivitas.

    function tampilkanDetail() {

        // Detail simpul/rute hanya tampil sebagai kartu di atas peta
        // (peta-detail-card.js). Sidebar tidak dibuka otomatis.
        render();

    }

    // =====================================================
    // FOKUS PETA
    // =====================================================

    function fokusKoordinat(coords, maxScale = 8) {

        if (!geo || !coords.length) {
            return;
        }

        const validCoords = coords.filter(c =>
            Array.isArray(c)
            && Number.isFinite(c[0])
            && Number.isFinite(c[1])
        );

        if (!validCoords.length) {
            return;
        }

        const w = svg.node().clientWidth || 900;
        const h = svg.node().clientHeight || 650;

        const xs = validCoords.map(c => c[0]);
        const ys = validCoords.map(c => c[1]);

        const minX = Math.min(...xs);
        const maxX = Math.max(...xs);
        const minY = Math.min(...ys);
        const maxY = Math.max(...ys);

        const dx = Math.max(maxX - minX, 25);
        const dy = Math.max(maxY - minY, 25);

        const k = Math.max(
            1,
            Math.min(
                maxScale,
                .77 * Math.min(w / dx, h / dy)
            )
        );

        const cx = (minX + maxX) / 2;
        const cy = (minY + maxY) / 2;

        const target = d3.zoomIdentity

            .translate(
                w / 2 - k * cx,
                h / 2 - k * cy
            )

            .scale(k);

        svg.interrupt()
            .transition()
            .duration(650)
            .call(zoom.transform, target);

    }

    function fokusRute(r) {

        const a = byId.get(r.asal);
        const b = byId.get(r.tujuan);

        if (a && b) {

            fokusKoordinat([
                projection([a.lon, a.lat]),
                projection([b.lon, b.lat])
            ], 8);

        }

    }

    function fokusWilayah(p) {

        if (p) {

            fokusKoordinat([
                projection([p.lon, p.lat])
            ], 7);

        }

    }

    // =====================================================
    // DATA KOMODITAS SESUAI FILTER
    // =====================================================

    function komoditasTerfilter(r) {

        const sektor = select('pk-sektor').value;
        const nama = select('pk-komoditas').value;

        return (r.komoditas || []).filter(k =>

            cocokSektor(k, sektor)

            && (
                !nama
                || normalize(k.nama) === nama
            )

        );

    }

    // =====================================================
    // FILTER SELURUH RUTE
    // =====================================================


    // IAS REPORT PERIOD FILTER

    /*
     * Gunakan tanggal kalender YYYY-MM-DD.
     * Tidak mengubah tanggal menjadi timestamp UTC.
     */

    function tanggalPeriodeValid(value) {

        const text = String(value ?? '');

        if (!/^\d{4}-\d{2}-\d{2}$/.test(text)) {
            return false;
        }

        const [year, month, day] =
            text.split('-').map(Number);

        if (
            year < 1000 ||
            month < 1 ||
            month > 12 ||
            day < 1
        ) {
            return false;
        }

        const maxDay = new Date(
            Date.UTC(year, month, 0)
        ).getUTCDate();

        return day <= maxDay;

    }

    function tanggalJakarta() {

        const parts = new Intl.DateTimeFormat(
            'en-CA',
            {
                timeZone: 'Asia/Jakarta',
                year: 'numeric',
                month: '2-digit',
                day: '2-digit'
            }
        ).formatToParts(new Date());

        const get = type =>
            parts.find(p => p.type === type)?.value;

        return [
            get('year'),
            get('month'),
            get('day')
        ].join('-');

    }

    function buatRentangPeriode(
        mode,
        today,
        start = '',
        end = ''
    ) {

        if (!mode) {
            return null;
        }

        if (!tanggalPeriodeValid(today)) {
            throw new Error('Tanggal sistem tidak valid.');
        }

        const [year, month] =
            today.split('-').map(Number);

        const mm = String(month).padStart(2, '0');

        if (mode === 'bulan') {

            const lastDay = new Date(
                Date.UTC(year, month, 0)
            ).getUTCDate();

            return {

                awal: `${year}-${mm}-01`,

                akhir: `${year}-${mm}-${lastDay}`

            };

        }

        if (mode === 'tahun') {

            return {

                awal: `${year}-01-01`,

                akhir: `${year}-12-31`

            };

        }

        if (mode === 'sebelumnya') {

            return {

                awal: `${year - 1}-01-01`,

                akhir: `${year - 1}-12-31`

            };

        }

        if (mode === 'khusus') {

            if (
                !tanggalPeriodeValid(start) ||
                !tanggalPeriodeValid(end)
            ) {

                throw new Error(
                    'Lengkapi tanggal awal dan akhir.'
                );

            }

            if (start > end) {

                throw new Error(
                    'Tanggal awal tidak boleh melebihi tanggal akhir.'
                );

            }

            return {

                awal: start,

                akhir: end

            };

        }

        throw new Error('Pilihan periode tidak dikenal.');

    }

    function cocokPeriodePengajuan(r, range) {

        // Semua periode juga mencakup data lama
        // yang tanggal pengajuannya belum tersedia.

        if (!range) {
            return true;
        }

        const tanggal = String(
            r.tanggal_pengajuan ?? ''
        );

        if (!tanggalPeriodeValid(tanggal)) {
            return false;
        }

        // Kedua batas tanggal bersifat inklusif.

        return (
            tanggal >= range.awal &&
            tanggal <= range.akhir
        );

    }

    // ==========================================
    // STATE FILTER PERIODE
    // ==========================================

    let periodePengajuanAktif = null;

    function formatTanggalPeriode(value) {

        const [y, m, d] =
            value.split('-');

        return `${d}/${m}/${y}`;

    }

    function tampilkanStatusPeriode() {

        const caption = select('pk-period-caption');

        caption.hidden = !periodePengajuanAktif;

        caption.textContent = periodePengajuanAktif

            ? 'Periode aktif: ' +

              formatTanggalPeriode(
                  periodePengajuanAktif.awal
              ) +

              ' sampai ' +

              formatTanggalPeriode(
                  periodePengajuanAktif.akhir
              )

            : '';

    }

    function pesanErrorPeriode(message = '') {

        const error = select('pk-period-error');

        error.textContent = message;

        error.hidden = !message;

    }

    function refreshPeriodePengajuan() {

        // Pilihan komoditas, sektor dan laporan tetap.
        // Pilihan titik/garis dibersihkan agar detail
        // tidak menampilkan hubungan di luar periode.

        selected = null;

        selectedWilayah = null;

        tutupHasil();

        update();

        const rs = shown();

        if (rs.length && pencarianAktif) {

            fokusSeluruhRute(rs);

        }

    }

    function terapkanPeriodePengajuan() {

        pesanErrorPeriode();

        const mode = select('pk-periode').value;

        try {

            const range = buatRentangPeriode(

                mode,

                tanggalJakarta(),

                select('pk-periode-awal').value,

                select('pk-periode-akhir').value

            );

            periodePengajuanAktif = range;

        } catch (error) {

            // Pertahankan periode yang sebelumnya
            // valid apabila input baru tidak valid.

            pesanErrorPeriode(error.message);

            return;

        }

        tampilkanStatusPeriode();

        refreshPeriodePengajuan();

    }

    function resetPeriodePengajuan() {

        periodePengajuanAktif = null;

        select('pk-periode').value = '';

        select('pk-periode-awal').value = '';

        select('pk-periode-akhir').value = '';

        select('pk-period-custom').hidden = true;

        pesanErrorPeriode();

        tampilkanStatusPeriode();

    }

    function pasangFilterPeriodePengajuan() {

        select('pk-periode')
            .addEventListener('change', () => {

                const mode =
                    select('pk-periode').value;

                select('pk-period-custom').hidden =
                    mode !== 'khusus';

                pesanErrorPeriode();

                if (mode === 'khusus') {

                    const today = tanggalJakarta();

                    const awal =
                        select('pk-periode-awal');

                    const akhir =
                        select('pk-periode-akhir');

                    if (!awal.value) {

                        awal.value =
                            periodePengajuanAktif?.awal ||

                            today.slice(0, 7) + '-01';

                    }

                    if (!akhir.value) {

                        akhir.value =
                            periodePengajuanAktif?.akhir ||

                            today;

                    }

                    return;

                }

                terapkanPeriodePengajuan();

            });

        select('pk-periode-terapkan')
            .addEventListener(
                'click',
                terapkanPeriodePengajuan
            );

        // Capture listener berjalan sebelum reset
        // bawaan peta menghitung ulang seluruh data.

        select('pk-reset-filter')
            .addEventListener(

                'click',

                resetPeriodePengajuan,

                true

            );

    }

    function shown() {

        const moda = select('pk-moda').value;
        const provinsi = select('pk-prov').value;
        const sektor = select('pk-sektor').value;
        const komoditas = select('pk-komoditas').value;
        const jarak = select('pk-jarak').value;

        return routes.filter(r => {

            if (!cocokStatusMonitoring(r)) {
                return false;
            }

            if (
                !cocokPeriodePengajuan(
                    r,
                    periodePengajuanAktif
                )
            ) {
                return false;
            }


            if (
                pencarianAktif?.jenis === 'laporan'
                && normalize(r.laporan) !== pencarianAktif.key
            ) {
                return false;
            }

            if (!enabled.has(r.klasifikasi)) {
                return false;
            }

            if (moda && String(r.moda) !== moda) {
                return false;
            }

            if (
                provinsi
                && byId.get(r.asal)?.provinsi !== provinsi
            ) {
                return false;
            }

            if (
                sektor
                && !(r.sektor || []).some(s =>
                    normalize(s) === normalize(sektor)
                )
                && !komoditasTerfilter(r).length
            ) {
                return false;
            }

            if (
                komoditas
                && !komoditasTerfilter(r).length
            ) {
                return false;
            }

            if (
                jarak
                && r.kelasJarak !== jarak
            ) {
                return false;
            }

            return true;

        });

    }

    // =====================================================
    // TABEL KOMODITAS
    // =====================================================

    function tabelKomoditas(r) {

        const data = komoditasTerfilter(r);

        const rows = data.length

            ? data.map(k => {

                const jumlah = jumlahValid(k.jumlah)
                    ? fmt(Number(k.jumlah))
                    : '–';

                const sektor = Array.isArray(k.sektor)
                    ? k.sektor.join(', ')
                    : k.sektor;

                return `

                    <tr>

                        <td>

                            ${esc(k.nama)}

                            <div class="pk-muted">

                                ${esc(
                                    sektor ||
                                    'Sektor belum terpetakan'
                                )}

                            </div>

                        </td>

                        <td>

                            ${jumlah}

                            ${esc(
                                k.satuan ||
                                '(satuan belum tersedia)'
                            )}

                        </td>

                    </tr>

                `;

            }).join('')

            : `

                <tr>
                    <td colspan="2">
                        Belum ada detail komoditas
                        yang sesuai filter.
                    </td>
                </tr>

            `;

        return `

            <table>

                <thead>
                    <tr>
                        <th>Komoditas / sektor</th>
                        <th>Jumlah</th>
                    </tr>
                </thead>

                <tbody>
                    ${rows}
                </tbody>

            </table>

        `;

    }

    // =====================================================
    // DETAIL SATU RUTE
    // =====================================================


    // IAS COMMODITY ROUTE DETAIL


    // IAS SECTOR DISTRIBUTION DETAIL

    function detailDistribusiKomoditas() {

        const dropdown = select('pk-komoditas');

        const sektorDropdown = select('pk-sektor');

        const key = dropdown.value;

        const sektor = sektorDropdown.value;

        // Aktif jika komoditas atau sektor dipilih.

        if (!key && !sektor) {
            return false;
        }

        const modeKomoditas = Boolean(key);

        const nama = modeKomoditas

            ? (
                dropdown.selectedOptions[0]
                    ?.textContent.trim() || key
            )

            : (
                sektorDropdown.selectedOptions[0]
                    ?.textContent.trim() || sektor
            );

        const rs = shown();

        const kelompok = new Map();

        const semuaKomoditas = new Set();

        const ikonModa = {

            1: `<rect x="2" y="5" width="13" height="12" rx="1"/>
                <path d="M15 9h4l3 4v4h-7"/>
                <circle cx="6" cy="18" r="2"/>
                <circle cx="18" cy="18" r="2"/>`,

            2: `<path d="M5 12V6h14v6M12 2v4"/>
                <path d="m2 15 10-4 10 4-4 6H6z"/>`,

            3: `<path d="M12 2v20M3 15l9-8 9 8
                      M7 21l5-4 5 4"/>`,

            4: `<rect x="5" y="3" width="14" height="16" rx="4"/>
                <path d="M5 11h14M12 3v8M8 19l-3 3M16 19l3 3"/>
                <circle cx="9" cy="15" r="1"/>
                <circle cx="15" cy="15" r="1"/>`

        };

        // ==========================================
        // KELOMPOK ASAL DAN TUJUAN
        // ==========================================

        const relasiSesuai = [];

        rs.forEach(r => {

            const rincian = komoditasTerfilter(r);

            if (!rincian.length) {
                return;
            }

            relasiSesuai.push(r);

            const pairKey = JSON.stringify([
                r.asal,
                r.tujuan
            ]);

            if (!kelompok.has(pairKey)) {

                kelompok.set(pairKey, {

                    asal: r.asal,
                    tujuan: r.tujuan,

                    moda: new Map(),
                    komoditas: new Map(),

                    laporan: new Set(),
                    entri: new Set(),

                    hubungan: 0

                });

            }

            const item = kelompok.get(pairKey);

            item.hubungan++;

            item.laporan.add(r.id);

            item.moda.set(r.id_moda, {

                id: r.id_moda,
                nama: r.moda

            });

            // ==========================================
            // KELOMPOK JENIS KOMODITAS
            // ==========================================

            rincian.forEach(k => {

                const namaKomoditas =
                    String(k.nama ?? '').trim();

                const namaKey =
                    normalize(namaKomoditas);

                if (!namaKey) {
                    return;
                }

                semuaKomoditas.add(namaKey);

                const idEntri = k.id_entri

                    ? String(k.id_entri)

                    : JSON.stringify([

                        r.id,

                        r.id_detail_tujuan ?? r.tujuan,

                        (r.komoditas || []).indexOf(k)

                    ]);

                // Deduplikasi komoditas multimoda.

                if (item.entri.has(idEntri)) {
                    return;
                }

                item.entri.add(idEntri);

                if (!item.komoditas.has(namaKey)) {

                    item.komoditas.set(namaKey, {

                        nama: namaKomoditas,

                        satuan: new Map(),

                        tanpaSatuan: [],

                        tanpaJumlah: 0

                    });

                }

                const kom =
                    item.komoditas.get(namaKey);

                if (!jumlahValid(k.jumlah)) {

                    kom.tanpaJumlah++;

                    return;

                }

                const satuan =
                    String(k.satuan ?? '').trim();

                // Nilai tanpa satuan tetap ditampilkan,
                // tetapi tidak diakumulasi.

                if (!satuan) {

                    kom.tanpaSatuan.push(
                        Number(k.jumlah)
                    );

                    return;

                }

                const unitKey = normalize(satuan);

                if (!kom.satuan.has(unitKey)) {

                    kom.satuan.set(unitKey, {

                        nama: satuan,
                        total: 0

                    });

                }

                kom.satuan.get(unitKey).total +=
                    Number(k.jumlah);

            });

        });

        // ==========================================
        // URUTKAN DAERAH
        // ==========================================

        const daftar = [...kelompok.values()]

            .sort((a, b) =>

                String(byId.get(a.asal)?.nama || '')
                    .localeCompare(
                        String(byId.get(b.asal)?.nama || ''),
                        'id'
                    )

                || String(byId.get(a.tujuan)?.nama || '')
                    .localeCompare(
                        String(byId.get(b.tujuan)?.nama || ''),
                        'id'
                    )

            );

        const jumlahAsal = new Set(
            relasiSesuai.map(r => r.asal)
        ).size;

        // ==========================================
        // STATISTIK
        // ==========================================

        const stats = modeKomoditas

            ? [

                ['Hubungan', relasiSesuai.length],

                ['Daerah asal', jumlahAsal]

            ]

            : [

                ['Komoditas', semuaKomoditas.size],

                ['Daerah asal', jumlahAsal],

                ['Hubungan', relasiSesuai.length]

            ];

        // ==========================================
        // TAMPILAN DETAIL
        // ==========================================

        select('pk-detail').innerHTML = `

            <h3>Detail Konektivitas</h3>

            <div class="pk-dist-heading">

                <small>
                    ${modeKomoditas
                        ? 'Komoditas terpilih'
                        : 'Sektor terpilih'}
                </small>

                <strong>${esc(nama)}</strong>

            </div>

            <div class="pk-dist-stats
                ${modeKomoditas ? '' : 'pk-dist-stats-sector'}">

                ${stats.map(([label, value]) => `

                    <div>

                        <span>${esc(label)}</span>

                        <strong>${fmt(value)}</strong>

                    </div>

                `).join('')}

            </div>

            <div class="pk-dist-list-title">

                <span>Asal dan tujuan</span>

                <small>
                    ${fmt(daftar.length)} pasangan wilayah
                </small>

            </div>

            <div class="pk-dist-list">

                ${daftar.length ? daftar.map(item => {

                    const asal = byId.get(item.asal);

                    const tujuan = byId.get(item.tujuan);

                    const daftarKomoditas =
                        [...item.komoditas.values()]

                            .sort((a, b) =>

                                a.nama.localeCompare(
                                    b.nama,
                                    'id'
                                )

                            );

                    // Rincian tiap komoditas.
                    // Satuan berbeda tidak digabungkan.

                    const komoditasHtml =
                        daftarKomoditas.map(kom => {

                            const jumlah =
                                [...kom.satuan.values()]

                                    .sort((a, b) =>

                                        a.nama.localeCompare(
                                            b.nama,
                                            'id'
                                        )

                                    )

                                    .map(unit => `

                                        <span class="pk-dist-unit">

                                            <strong>
                                                ${fmt(unit.total)}
                                            </strong>

                                            ${esc(unit.nama)}

                                        </span>

                                    `).join('');

                            const tanpaSatuan =
                                kom.tanpaSatuan.map(value => `

                                    <span class="pk-dist-unknown-unit">

                                        ${fmt(value)}
                                        (satuan belum diketahui)

                                    </span>

                                `).join('');

                            return `

                                <div class="pk-dist-commodity-row">

                                    ${!modeKomoditas ? `

                                        <strong class="pk-dist-commodity-name">

                                            ${esc(kom.nama)}

                                        </strong>

                                    ` : ''}

                                    <div class="pk-dist-commodity-values">

                                        ${jumlah}

                                        ${tanpaSatuan}

                                        ${!jumlah && !tanpaSatuan ? `

                                            <small class="pk-dist-unavailable">
                                                Jumlah belum tersedia
                                            </small>

                                        ` : ''}

                                    </div>

                                    ${kom.tanpaJumlah ? `

                                        <small class="pk-dist-warning">

                                            ${fmt(kom.tanpaJumlah)}
                                            rincian tanpa jumlah.

                                        </small>

                                    ` : ''}

                                </div>

                            `;

                        }).join('');

                    // Moda transportasi yang terkait.

                    const moda =
                        [...item.moda.values()]

                            .map(m => `

                                <span class="pk-dist-moda">

                                    <svg
                                        viewBox="0 0 24 24"
                                        width="14"
                                        height="14"
                                        fill="none"
                                        stroke="${warnaModa[m.id] || '#64748b'}"
                                        stroke-width="1.7"
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        aria-hidden="true"
                                    >

                                        ${ikonModa[m.id] || `
                                            <circle cx="12" cy="12" r="8"/>
                                        `}

                                    </svg>

                                    ${esc(m.nama)}

                                </span>

                            `).join('');

                    return `

                        <article class="pk-dist-card">

                            <div class="pk-dist-route">

                                <div class="pk-dist-location">

                                    <span class="pk-dist-dot"></span>

                                    <div>

                                        <small>Asal</small>

                                        <strong>
                                            ${esc(asal?.nama || '-')}
                                        </strong>

                                    </div>

                                </div>

                                <div class="pk-dist-location">

                                    <span class="pk-dist-dot destination"></span>

                                    <div>

                                        <small>Tujuan</small>

                                        <strong>
                                            ${esc(tujuan?.nama || '-')}
                                        </strong>

                                    </div>

                                </div>

                            </div>

                            <div class="pk-dist-meta">

                                ${fmt(item.laporan.size)} laporan

                                &middot;

                                ${fmt(item.hubungan)} hubungan

                            </div>

                            <div class="pk-dist-amount">

                                <small>

                                    ${modeKomoditas

                                        ? 'Jumlah komoditas tercatat'

                                        : 'Rincian komoditas tercatat'

                                    }

                                </small>

                                <div class="pk-dist-commodity-list">

                                    ${komoditasHtml}

                                </div>

                            </div>

                            <div class="pk-dist-moda-list">

                                ${moda}

                            </div>

                            <button
                                type="button"
                                class="pk-dist-focus"
                                data-dist-asal="${esc(item.asal)}"
                                data-dist-tujuan="${esc(item.tujuan)}"
                            >

                                <svg
                                    viewBox="0 0 24 24"
                                    width="14"
                                    height="14"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="1.7"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    aria-hidden="true"
                                >

                                    <circle cx="12" cy="12" r="7"/>
                                    <circle cx="12" cy="12" r="2"/>
                                    <path d="M12 2v3M12 19v3M2 12h3M19 12h3"/>

                                </svg>

                                Fokuskan pada Peta

                            </button>

                        </article>

                    `;

                }).join('') : `

                    <p class="pk-dist-empty">

                        Tidak ada hubungan konektivitas
                        yang sesuai dengan filter aktif.

                    </p>

                `}

            </div>

            <div class="pk-dist-note">

                Jumlah berdasarkan rincian tujuan pengajuan,
                bukan pembagian muatan per moda.

                Komoditas dan satuan berbeda tidak digabungkan.

            </div>

        `;

        return true;

    }


    // Fokus ke pasangan wilayah tanpa menghapus
    // komoditas dan filter lain yang sedang aktif.

    select('pk-detail').addEventListener('click', event => {

        const button = event.target.closest('[data-dist-asal]');

        if (button) {

            const rs = shown().filter(r =>

                String(r.asal) === button.dataset.distAsal

                && String(r.tujuan) === button.dataset.distTujuan

            );

            fokusSeluruhRute(rs);

            return;

        }

        if (event.target.closest('[data-dist-back]')) {

            selected = null;
            selectedWilayah = null;

            update();

            fokusSeluruhRute(shown());

        }

    });

    // IAS PK SPATIAL ANALYSIS RENDERER

    function pkSpatialDistance(value) {

        if (
            value == null ||
            !Number.isFinite(Number(value))
        ) {
            return 'Belum tersedia';
        }

        const n = Number(value);

        const fmt = new Intl.NumberFormat(
            'id-ID',
            {maximumFractionDigits: 2}
        );

        return n < 1
            ? fmt.format(n * 1000) + ' m'
            : fmt.format(n) + ' km';
    }

    function pkSpatialStatus(status) {

        if (status === 'DALAM_RADIUS') {
            return 'Dalam radius';
        }

        if (status === 'DI_LUAR_RADIUS') {
            return 'Di luar radius';
        }

        return 'Data belum memadai';
    }

    // Focus actions are delegated to the document because the floating card
    // copies the original detail HTML. No duplicated IDs or listeners needed.
    const pkFocusTargets = new Map();
    let pkFocusRoute = null;
    let pkFocusRadius = null;
    let pkFocusSerial = 0;
    const pkFocusLayer = root.append('g').attr('class', 'pk-detail-focus-layer')
        .style('pointer-events', 'none');

    function pkClearDetailFocus() {
        pkFocusTargets.clear();
        pkFocusLayer.selectAll('*').remove();
    }

    function pkFocusButton(label, coordinates, kind, properties = null) {
        if (!Array.isArray(coordinates) || !coordinates.length ||
            !coordinates.every(c => Array.isArray(c) && c.length >= 2 &&
                c[0] != null && c[1] != null &&
                Number.isFinite(Number(c[0])) && Number.isFinite(Number(c[1])) &&
                Math.abs(Number(c[0])) <= 180 && Math.abs(Number(c[1])) <= 90)) {
            return esc(label);
        }
        const key = String(++pkFocusSerial);
        pkFocusTargets.set(key, {route: selected, coordinates, kind, properties});
        return `<button type="button" class="pk-detail-map-focus" data-pk-map-focus="${key}" title="Fokus pada peta">${esc(label)} <span aria-hidden="true">↗</span></button>`;
    }

    function pkFacilityFocusButton(label, facility) {
        const f = pkFacilityData.find(item => String(item.id) === String(facility?.id));
        return pkFocusButton(label, f ? [[f.lon, f.lat]] : [], 'facility', f);
    }

    zoom.on('zoom.iasDetailFocus', event => {
        pkFocusLayer.selectAll('circle').attr('r', 9 / event.transform.k);
    });

    document.addEventListener('click', event => {
        const button = event.target.closest('#pk-detail [data-pk-map-focus], #pk-interactive-card [data-pk-map-focus]');
        if (!button) return;
        const target = pkFocusTargets.get(button.dataset.pkMapFocus);
        if (!target || !selected || target.route !== selected || !shown().includes(selected) || !geo) return;
        const coords = target.coordinates.map(c => projection([Number(c[0]), Number(c[1])]));
        if (!coords.every(c => c && c.every(Number.isFinite))) return;
        event.preventDefault();
        event.stopPropagation();
        pkFocusLayer.raise().selectAll('*').remove();
        if (coords.length === 1) {
            pkFocusLayer.append('circle').attr('cx', coords[0][0]).attr('cy', coords[0][1])
                .attr('r', 9 / Math.max(1, currentZoom)).attr('fill', '#0e7490')
                .attr('stroke', '#fff').attr('stroke-width', 3).attr('vector-effect', 'non-scaling-stroke');
        } else {
            const line = d3.line()(coords);
            pkFocusLayer.append('path').attr('d', line).attr('fill', 'none')
                .attr('stroke', '#fff').attr('stroke-width', 7).attr('vector-effect', 'non-scaling-stroke');
            pkFocusLayer.append('path').attr('d', line).attr('fill', 'none')
                .attr('stroke', '#0e7490').attr('stroke-width', 4).attr('vector-effect', 'non-scaling-stroke');
        }
        // Reuse the existing zoom; do not change filters or selected route.
        // Bounds corners avoid spreading large coordinate arrays.
        const x = d3.extent(coords, c => c[0]);
        const y = d3.extent(coords, c => c[1]);
        fokusKoordinat([[x[0], y[0]], [x[1], y[1]]], 12);
    });

    function pkSpatialLandHtml(route,result) {

        const api = window.IASLandClassification;

        const admin = api?.administrative(route) || 'UNKNOWN';

        const geographic = result?.geographic || 'UNKNOWN';

        return `

            <div class="pk-spatial-grid">

                <div class="pk-spatial-cell">

                    <small>Administratif</small>

                    <b>${esc(
                        api?.adminLabels[admin] ||
                        'Belum teridentifikasi'
                    )}</b>

                </div>

                <div class="pk-spatial-cell">

                    <small>Kondisi geografis</small>

                    <b>${esc(
                        ({
                            SAME_LAND_PART: 'Terindikasi satu daratan',
                            DIFFERENT_LAND_PART: 'Terindikasi berbeda daratan'
                        })[geographic] || api?.geoLabels[geographic] ||
                        'Belum teridentifikasi'
                    )}</b>

                </div>

            </div>

            <small class="pk-spatial-source">
                Natural Earth 1:10m · Kondisi daratan bukan bukti keterhubungan jalan.
            </small>

        `;
    }

    function pkSpatialGetLandEngine() {

        if (!pkLandEngine && window.IASLandClassification) {

            pkLandEngine =
                window.IASLandClassification.create({

                    url: @json(asset(
                        'data/referensi-daratan/land-reference-indonesia.geojson'
                    ))

                });
        }

        return pkLandEngine;
    }

    function pkSpatialAnalyze(route,radius) {

        const key = JSON.stringify([

            route.id_hubungan,
            route.asal.lat,
            route.asal.lon,
            route.tujuan.lat,
            route.tujuan.lon,
            radius

        ]);

        if (pkSpatialJobs.has(key)) {
            return pkSpatialJobs.get(key);
        }

        const job = Promise.resolve().then(async () => {

            const landEngine = pkSpatialGetLandEngine();

            const results = await Promise.allSettled([
                landEngine ? landEngine.analyze(route) : Promise.resolve(null)
            ]);
            return { land: results[0].status === 'fulfilled' ? results[0].value : null };
        });

        pkSpatialJobs.set(key,job);

        job.then(result => {

            if (!result.land) {
                pkSpatialJobs.delete(key);
            }

        }).catch(() => pkSpatialJobs.delete(key));

        while (pkSpatialJobs.size > 64) {

            pkSpatialJobs.delete(
                pkSpatialJobs.keys().next().value
            );
        }

        return job;
    }


    // IAS PK FACILITY RECOMMENDATION V1

    // Gunakan seluruh data fasilitas yang diizinkan
    // oleh backend, bukan hasil filter visual.

    const pkSpatialFacilityPoints = pkFacilities.filter(f =>
        f.id != null
    );

    function pkFacilityDistanceKm(a,b) {

        if (
            !pkSpatialValidPoint(a) ||
            !pkSpatialValidPoint(b)
        ) {
            return NaN;
        }

        const rad = Math.PI / 180;

        const dLat =
            (Number(b.lat) - Number(a.lat)) * rad;

        const dLon =
            (Number(b.lon) - Number(a.lon)) * rad;

        const h =
            Math.sin(dLat / 2) ** 2 +
            Math.cos(Number(a.lat) * rad) *
            Math.cos(Number(b.lat) * rad) *
            Math.sin(dLon / 2) ** 2;

        return 6371.0088 * 2 *
            Math.asin(
                Math.min(1, Math.sqrt(h))
            );
    }

function pkFacilityEligible(f,moda){

    return Number(f.id_moda)===Number(moda)

        && f.layak_rekomendasi===true
        && Number(f.id_kab_kota)>0
        && !f.is_osm

        && !f.perlu_verifikasi

        && Number.isFinite(Number(f.lat))

        && Number.isFinite(Number(f.lon))

        && Math.abs(Number(f.lat))<=90

        && Math.abs(Number(f.lon))<=180;

}

function pkSortNearestFacilities(
    titik,
    fasilitas,
    hitungJarak
){

    return fasilitas.map(f=>({

        f,

        jarak:hitungJarak(titik,f)

    }))

    .filter(item=>

        Number.isFinite(item.jarak) &&

        item.jarak>=0

    )

    .sort((a,b)=>

        a.jarak-b.jarak ||

        String(a.f.id).localeCompare(String(b.f.id))

    );

}

/*
 * IAS GSR.06 RADIUS RECOMMENDATION
 *
 * Radius merupakan parameter analisis geografis.
 * Bukan standar resmi pelayanan transportasi.
 *
 * Kandidat di luar radius tidak dipilih otomatis.
 */

function pkAnalyzeNearestFacilities(
    r,
    fasilitas,
    hitungJarak,
    radius=50
){

    radius=Number(radius);

    if(![25,50,100,150,200].includes(radius)){
        radius=50;
    }

    const unik=new Map();

    fasilitas.forEach(f=>{

        if(
            f.id!==null &&
            f.id!==undefined &&
            pkFacilityEligible(f,r.moda)
        ){

            unik.set(String(f.id),f);

        }

    });

    const eligible=[...unik.values()];

    // Seluruh fasilitas terdekat.
    // Digunakan untuk informasi kesenjangan.

    const semuaAsal=pkSortNearestFacilities(
        r.asal,
        eligible,
        hitungJarak
    );

    const semuaTujuan=pkSortNearestFacilities(
        r.tujuan,
        eligible,
        hitungJarak
    );

    // Kandidat dalam radius.
    // Batas radius bersifat inklusif.

    const dalamAsal=semuaAsal.filter(
        item=>item.jarak<=radius
    );

    const dalamTujuan=semuaTujuan.filter(
        item=>item.jarak<=radius
    );

    const asal=dalamAsal.slice(0,3);

    const tujuan=dalamTujuan.slice(0,3);

    const pairs=[];

    asal.forEach(a=>{

        tujuan.forEach(b=>{

            // Satu fasilitas tidak dianggap
            // sebagai dua simpul berbeda.

            if(String(a.f.id)===String(b.f.id)){
                return;
            }

            pairs.push({

                a:a.f,

                b:b.f,

                da:a.jarak,

                db:b.jarak,

                total:a.jarak+b.jarak

            });

        });

    });

    pairs.sort((a,b)=>

        a.total-b.total ||

        a.da-b.da ||

        String(a.a.id).localeCompare(
            String(b.a.id)
        ) ||

        String(a.b.id).localeCompare(
            String(b.b.id)
        )

    );

    function statusWilayah(all,inside){

        if(!all.length){
            return 'DATA_BELUM_MEMADAI';
        }

        if(!inside.length){
            return 'DI_LUAR_RADIUS';
        }

        return 'DALAM_RADIUS';

    }

    let statusPasangan;

    if(pairs.length){

        statusPasangan='PASANGAN_TERSEDIA';

    }else if(!asal.length || !tujuan.length){

        statusPasangan='AKSES_BELUM_MEMADAI';

    }else{

        statusPasangan='PASANGAN_BERBEDA_TIDAK_TERSEDIA';

    }

    return {

        // Kontrak lama dipertahankan.

        asal,

        tujuan,

        jumlahLayak:eligible.length,

        pairs,

        terbaik:pairs[0] || null,

        // Informasi radius tambahan.

        radius,

        jumlahDalamAsal:dalamAsal.length,

        jumlahDalamTujuan:dalamTujuan.length,

        terdekatAsal:semuaAsal[0] || null,

        terdekatTujuan:semuaTujuan[0] || null,

        statusAsal:statusWilayah(
            semuaAsal,
            dalamAsal
        ),

        statusTujuan:statusWilayah(
            semuaTujuan,
            dalamTujuan
        ),

        statusPasangan

    };

}

function pkFacilitySource(f){

    if(f.is_osm){

        return 'osm';

    }

    const source = String(f.sumber || '').trim();

    if(source.startsWith('Kemenhub')){

        return 'kemenhub';

    }

    if(source==='GeoJSON Tim Statistika (Sementara)'){

        return 'geojson';

    }

    return 'lainnya';

}

const pkHybridFacilityCache = new Map();

function pkHybridFacilities(region,radius){

    const valid=p=>
        p?.lat!=null && p?.lon!=null &&
        Number.isFinite(Number(p.lat)) &&
        Number.isFinite(Number(p.lon)) &&
        Math.abs(Number(p.lat))<=90 &&
        Math.abs(Number(p.lon))<=180;

    if(!valid(region)){
        return null;
    }

    const key=JSON.stringify([
        region.lat,region.lon,radius
    ]);

    if(pkHybridFacilityCache.has(key)){
        return pkHybridFacilityCache.get(key);
    }

    const references=[];
    const osm=[];
    const seen=new Set();

    pkSpatialFacilityPoints.forEach(f=>{

        if(Number(f.id_moda)!==1 || !valid(f)) return;

        if(seen.has(String(f.id))) return;

        seen.add(String(f.id));

        const source=pkFacilitySource(f);

        const isReference=
            !f.is_osm &&
            pkFacilityEligible(f,1) &&
            ['kemenhub','geojson'].includes(source);

        const isCandidate=
            f.is_osm &&
            f.jenis_fasilitas_osm==='KANDIDAT_TERMINAL';

        if(!isReference && !isCandidate) return;

        const km=pkFacilityDistanceKm(region,f);

        if(!Number.isFinite(km) || km<0) return;

        const row={
            id:f.id,
            nama:f.nama,
            sumber:f.sumber,
            source,
            jarak:km
        };

        if(isReference) references.push(row);
        if(isCandidate) osm.push(row);
    });

    references.sort((a,b)=>a.jarak-b.jarak);
    osm.sort((a,b)=>a.jarak-b.jarak);

    const within=references.filter(f=>f.jarak<=radius);
    const osmWithin=osm.filter(f=>f.jarak<=radius);

    const result={
        radius,
        kemenhub:within.filter(
            f=>f.source==='kemenhub'
        ).length,
        geojson:within.filter(
            f=>f.source==='geojson'
        ).length,
        total:within.length,
        osmCount:osmWithin.length,
        nearest:references[0] || null,
        nearestOsm:osm[0] || null,
        top:within.slice(0,3),
        topOsm:osmWithin.slice(0,3)
    };

    if(pkHybridFacilityCache.size>=512){
        pkHybridFacilityCache.clear();
    }

    pkHybridFacilityCache.set(key,result);

    return result;
}

    function pkFacilityRecommendationRows(items,radius) {

        if (!items.length) {

            return `
                <small>
                    Tidak ada fasilitas yang memenuhi kriteria dalam radius analisis.
                </small>
            `;

        }

        return items.map(f => `

            <div class="pk-spatial-candidate">

                <strong>${pkFacilityFocusButton(f.nama || '-', f)}</strong>

                <small>${esc(f.sumber || '-')}</small>

                <div class="pk-facility-result-distance">

                    <span class="pk-spatial-state"
                        data-status="${
                            f.jarak <= radius
                                ? 'DALAM_RADIUS'
                                : 'DI_LUAR_RADIUS'
                        }">

                        ${
                            f.jarak <= radius
                                ? 'Dalam radius'
                                : 'Di luar radius'
                        }

                    </span>

                    <b>
                        ${esc(pkSpatialDistance(f.jarak))}
                    </b>

                </div>

            </div>

        `).join('');

    }

    function pkLandFacilityEndpoint(region,label,radius) {

        const result = pkHybridFacilities(region,radius);

        if (!result) {

            return `
                <p>
                    ${esc(label)}:
                    koordinat belum memadai.
                </p>
            `;

        }

        return `

            <div class="pk-spatial-endpoint">

                <h4>
                    ${esc(label)}:
                    ${esc(region.nama || '-')}
                </h4>

                <small>Radius ${radius} km</small>

                <div class="pk-facility-summary-grid">

                    <div>
                        <small>Terminal Kemenhub</small>
                        <b>${result.kemenhub}</b>
                    </div>

                    <div>
                        <small>Terminal GeoJSON</small>
                        <b>${result.geojson}</b>
                    </div>

                    <div>
                        <small>Kandidat terminal OSM</small>
                        <b>${result.osmCount}</b>
                    </div>

                </div>

                <h4>Terminal referensi dalam radius</h4>

                ${pkFacilityRecommendationRows(
                    result.top,
                    radius
                )}

                <details class="pk-spatial-fold">

                    <summary>
                        Kandidat OSM dalam radius
                    </summary>

                    ${pkFacilityRecommendationRows(
                        result.topOsm,
                        radius
                    )}

                    <small>
                        Kandidat OSM belum terverifikasi
                        dan tidak dipilih sebagai
                        rekomendasi otomatis.
                    </small>

                </details>

            </div>

        `;

    }

    function pkOtherFacilityEndpoint(
        region,
        label,
        candidates,
        count,
        nearest,
        status,
        radius
    ) {

        const rows = candidates.filter(item => Number.isFinite(item.jarak) && item.jarak <= radius);

        const items = rows.map(item => ({

            ...item.f,
            jarak: item.jarak

        }));

        return `

            <div class="pk-spatial-endpoint">

                <h4>
                    ${esc(label)}:
                    ${esc(region.nama || '-')}
                </h4>

                <span class="pk-spatial-state"
                    data-status="${esc(status)}">

                    ${esc(pkSpatialStatus(status))}

                </span>

                <small>
                    ${count} fasilitas layak dalam radius
                    ${radius} km
                </small>

                ${pkFacilityRecommendationRows(
                    items,
                    radius
                )}

                ${status === 'DI_LUAR_RADIUS' ? `

                    <p class="pk-spatial-warning">
                        Fasilitas terdekat berada di luar
                        radius dan tidak dipilih otomatis.
                    </p>

                ` : ''}

            </div>

        `;

    }

    function pkFacilityRecommendationHtml(route,radius) {

        if (
            !pkSpatialValidPoint(route.asal) ||
            !pkSpatialValidPoint(route.tujuan)
        ) {

            return `
                <p>
                    Koordinat asal atau tujuan
                    belum memadai.
                </p>
            `;

        }

        const moda = Number(route.moda);

        if (moda === 1) {

            return `

                <section class="pk-facility-recommendation">

                    <h4>
                        Rekomendasi fasilitas pendukung
                    </h4>

                    ${pkLandFacilityEndpoint(
                        route.asal,
                        'Asal',
                        radius
                    )}

                    ${pkLandFacilityEndpoint(
                        route.tujuan,
                        'Tujuan',
                        radius
                    )}

                    <small>
                        OSM bersifat indikatif dan
                        memerlukan verifikasi.
                        Jarak merupakan jarak geografis,
                        bukan jarak perjalanan kendaraan.
                    </small>

                </section>

            `;

        }

        if (![2,3,4].includes(moda)) {
            return '';
        }

        const result = pkAnalyzeNearestFacilities(
            route,
            pkSpatialFacilityPoints,
            pkFacilityDistanceKm,
            radius
        );

        // IAS V39: align the selected multimodal pair with the spatial detail.
        const activeJourney = selected ? pkBuildJourney(pkJourneyMembers(selected,shown())) : null;
        const samePoint = (a,b) => pkSpatialValidPoint(a) && pkSpatialValidPoint(b) &&
            Math.abs(Number(a.lat)-Number(b.lat)) < 0.000001 &&
            Math.abs(Number(a.lon)-Number(b.lon)) < 0.000001;
        const aligned = activeJourney?.pair && Number(activeJourney.mainMode) === moda &&
            Number(activeJourney.radius) === Number(radius) &&
            samePoint(route.asal,activeJourney.origin) && samePoint(route.tujuan,activeJourney.destination);
        const pair = aligned ? activeJourney.pair : result.terbaik;
        const screenedRow = aligned && activeJourney.accessCompared
            ? (activeJourney.seaAccessRow || pkCompareStates.get(pkCompareKey(activeJourney))?.rows?.find(row =>
                String(row.aId) === String(pair.a.id) && String(row.bId) === String(pair.b.id)))
            : null;

        return `

            <section class="pk-facility-recommendation">

                <h4>
                    Rekomendasi fasilitas
                    ${esc(pkFacilityNames[moda] || '')}
                </h4>

                ${pkOtherFacilityEndpoint(
                    route.asal,
                    'Asal',
                    result.asal,
                    result.jumlahDalamAsal,
                    result.terdekatAsal,
                    result.statusAsal,
                    radius
                )}

                ${pkOtherFacilityEndpoint(
                    route.tujuan,
                    'Tujuan',
                    result.tujuan,
                    result.jumlahDalamTujuan,
                    result.terdekatTujuan,
                    result.statusTujuan,
                    radius
                )}

                ${pair ? `

                    <div class="pk-spatial-message">

                        <strong>
                            Pasangan fasilitas referensi
                        </strong>

                        <p>
                            ${pkFacilityFocusButton(pair.a.nama, pair.a)}
                            &rarr;
                            ${pkFacilityFocusButton(pair.b.nama, pair.b)}
                        </p>

                        <small>
                            Total jarak akses geografis:
                            ${esc(pkSpatialDistance(pair.total))}
                            ${screenedRow && Number.isFinite(screenedRow.km) ? `<br>Total jarak akses darat ORS: ${esc(pkSpatialDistance(screenedRow.km))}` : ''}
                        </small>

                    </div>

                ` : `

                    <p class="pk-spatial-warning">

                        Pasangan fasilitas berbeda
                        yang memenuhi radius analisis
                        belum tersedia.

                    </p>

                `}

                <small>
                    ${aligned && activeJourney.seaManual ? 'Alternatif trayek dipilih pengguna.' : screenedRow ? 'Pasangan dipilih berdasarkan akses darat ORS yang lolos screening.' : 'Pasangan dipilih berdasarkan jarak geografis.'}
                    Layanan moda utama belum terverifikasi.
                </small>

            </section>

        `;

    }

    // IAS V76E1: reference only, independent from routing.
    let pkJdihReferencePromise;
    let pkJdihActiveFilter = null;
    let pkJdihFilterSequence = 0;
    document.addEventListener('change', event => {
        const input = event.target;
        if (!(input instanceof HTMLSelectElement) || !input.matches('[data-jdih-mode]')) return;
        const active = pkJdihActiveFilter;
        if (!active || input.closest('[data-jdih-card]')?.dataset.jdihCard !== active.key || !active.card.isConnected || selected !== active.route) return;
        active.draw(input.value);
    }, true);
    function pkJdihReferenceCard(r, detail) {
        const card = document.createElement('section');
        card.className = 'pk-spatial-card';
        const filterKey = String(++pkJdihFilterSequence);
        card.dataset.jdihCard = filterKey;
        card.innerHTML = '<h3>Referensi Layanan JDIH</h3><p>Memuat referensi...</p>';
        detail.appendChild(card);
        const norm = s => String(s ?? '').toLowerCase().trim().replace(/^(kabupaten|kota)\s+/, '').replace(/[^\p{L}\p{N}]/gu, '');
        const ids = [r.asal, r.tujuan].map(String);
        const names = ids.map(id => norm(points.find(p => String(p.id) === id)?.nama));
        // Explicit local alias, text evidence only; never changes facility identity.
        const aliases = names.map(n => new Set(n === 'telukbintuni' ? [n, 'bintuni'] : [n]));
        const facilityRegions = new Map(pkFacilityData.map(f => [String(f.id), String(f.id_kab_kota)]));
        if (!pkJdihReferencePromise) {
            pkJdihReferencePromise = fetch(@json(route('jdih.reference.map')), {cache: 'no-store', credentials: 'same-origin'})
                .then(res => { if (!res.ok) throw new Error('HTTP ' + res.status); return res.json(); })
                .then(data => { if (data.version !== 'V77B' || data.routing_eligible !== false || !Array.isArray(data.routes)) throw new Error('Invalid reference'); return data.routes; })
                .finally(() => { pkJdihReferencePromise = null; });
        }
        pkJdihReferencePromise.then(rows => {
            if (!card.isConnected || selected !== r) return;
            const matches = [];
            for (const row of rows) {
                if (row.routing_eligible !== false) continue;
                const evidence = ids.map((id,i) => {
                    const found = new Set();
                    for (const p of row.points) {
                        if ((p.provider === 'MASTER_WILAYAH' && String(p.id) === id) ||
                            (p.provider === 'DATABASE' && facilityRegions.get(String(p.id)) === id)) found.add('ID wilayah indikatif');
                        if (p.provider === 'MASTER_WILAYAH_ADMIN' && String(p.id) === id) found.add('Padanan master wilayah admin');
                        const name = norm(p.name);
                        if (name && names[i] && aliases[i].has(name)) found.add(name === names[i] ? 'Nama wilayah' : 'Padanan nama Bintuni');
                    }
                    return [...found];
                });
                const hits = evidence.map(e => e.length > 0);
                if (hits.some(Boolean)) matches.push({row, hits, evidence, score: Number(hits[0])+Number(hits[1])});
            }
            matches.sort((a,b) => b.score-a.score || Number(a.row.historical)-Number(b.row.historical));
            const modes = {darat:'Darat',penyeberangan:'Penyeberangan',pelayaran:'Laut',penerbangan:'Udara',perkeretaapian:'Kereta Api'};
            const render = ({row,hits,evidence}) => {
                const name = String(row.name || '-');
                const short = name.length > 100 ? name.slice(0,97)+'…' : name;
                const label = hits[0] && hits[1] ? 'Kedua wilayah' : hits[0] ? 'Wilayah asal' : 'Wilayah tujuan';
                const proof = evidence.map((e,i) => e.length ? (i===0?'Asal: ':'Tujuan: ')+e.join(', ') : '').filter(Boolean).join(' · ');
                return `<div style="margin:8px 0;padding:8px 0;border-bottom:1px solid rgba(128,128,128,.2)"><strong>${esc(short)}</strong>${short!==name?`<details class="pk-spatial-fold"><summary>Lintasan lengkap</summary><p>${esc(name)}</p></details>`:''}<br><small>${esc(modes[row.mode] || row.mode)} · ${esc(String(row.year))} · ${esc(label)}<br>${row.distance!=null?'Jarak dokumen: '+esc(String(row.distance)+' '+row.unit)+' · ':''}${row.trip!=null?esc(String(row.trip))+' target trip · ':''}${esc(typeof row.source==='string'?row.source:row.dataset)}${row.page!=null?' · Hal. '+esc(String(row.page)):''}${row.admin_revision?' | Revisi admin, perlu audit':row.transcription?' · Transkripsi perlu audit':''}<br>${esc(proof)}</small></div>`;
            };
            card.innerHTML = `<h3>Referensi Layanan JDIH</h3><small>Kecocokan nama atau ID wilayah bersifat indikatif. Kedua wilayah dalam satu lintasan bukan bukti layanan langsung atau operasional. Jarak dokumen bukan jarak antarwilayah pengajuan.</small><p><label>Moda <select data-jdih-mode style="max-width:100%"><option value="">Semua Moda</option>${Object.entries(modes).map(([k,v])=>`<option value="${k}">${v}</option>`).join('')}</select></label></p><div data-jdih-results></div>`;
            const filter = card.querySelector('[data-jdih-mode]');
            // IAS V90 JDIH counts
            for (const option of filter.options) {
                const count = option.value ? matches.filter(x => x.row.mode === option.value).length : matches.length;
                option.textContent = `${option.value ? modes[option.value] : 'Semua Moda'} (${count})`;
                option.disabled = Boolean(option.value) && count === 0;
                option.toggleAttribute('disabled', option.disabled);
            }
            const results = card.querySelector('[data-jdih-results]');
            const draw = (mode = '') => {
                if (!card.isConnected || selected !== r) return;
                if (mode && !Object.prototype.hasOwnProperty.call(modes, mode)) mode = '';
                filter.value = mode;
                for (const option of filter.options) {
                    option.toggleAttribute('selected', option.value === mode);
                }
                const visible = matches.filter(x => !mode || x.row.mode === mode);
                const groups = [
                    ['2026 – Kedua wilayah', visible.filter(x => !x.row.historical && x.score===2)],
                    ['2026 – Wilayah asal atau tujuan', visible.filter(x => !x.row.historical && x.score===1)],
                    ['Historis', visible.filter(x => x.row.historical)]
                ];
                results.innerHTML = `<p>${visible.length} referensi terkait.</p>` + groups.filter(([,v])=>v.length).map(([title,v])=>`<h4>${esc(title)} (${v.length})</h4>${v.slice(0,3).map(render).join('')}${v.length>3?`<details class="pk-spatial-fold"><summary>Lihat ${v.length-3} lainnya</summary>${v.slice(3).map(render).join('')}</details>`:''}`).join('') + (!visible.length?'<p>Belum ada referensi yang cocok.</p>':'');
                iasInteractiveCard?.schedule();
            };
            // IAS EXECUTIVE ANALYSIS V89
            const summary = document.createElement('section');
            summary.className = 'pk-spatial-card'; summary.dataset.iasFinalAnalysis = '1';
            const origin = points.find(p => String(p.id) === ids[0]);
            const destination = points.find(p => String(p.id) === ids[1]);
            const radius = pkSpatialRadiusKm() || 50;
            const current = matches.filter(x => !x.row.historical);
            const modeLabels = {1:'Darat',2:'Laut',3:'Udara',4:'Kereta api'};
            const modeId = Number(r.id_moda);
            const routeText = `${origin?.nama || '-'} - ${destination?.nama || '-'}`;
            const commodities = (r.komoditas || []).map(k => `${k.nama || '-'}: ${jumlahValid(k.jumlah) ? fmt(Number(k.jumlah)) : '-'} ${k.satuan || '(satuan belum tersedia)'}`);
            const valid = pkSpatialValidPoint(origin) && pkSpatialValidPoint(destination);
            const distance = valid ? pkFacilityDistanceKm(origin,destination) : null;
            const actions = [];
            const evaluations = [];
            let journey = null;
            try { journey = pkBuildJourney(pkJourneyMembers(r,shown())); } catch(e) { console.warn('[IAS V88 journey]',e); }
            const requested = journey ? [1,journey.mainMode] : [modeId];
            const requestedLabel = requested.map(id=>modeLabels[id]||'-').join(' + ');
            for (const [id,label,keys] of [[1,'Darat',['darat']],[2,'Laut',['pelayaran','penyeberangan']],[3,'Udara',['penerbangan']],[4,'Kereta api',['perkeretaapian']]]) {
                const hits = current.filter(x => keys.includes(x.row.mode));
                const both = hits.filter(x => x.score === 2);
                const one = hits.filter(x => x.score === 1);
                let a = [], b = [], countA = null, countB = null;
                if(valid && id===1) {
                    const aa=pkHybridFacilities(origin,radius), bb=pkHybridFacilities(destination,radius);
                    countA=aa?.total ?? null; countB=bb?.total ?? null;
                    a=aa?.top || []; b=bb?.top || [];
                } else if(valid) {
                    const eligible=pkSpatialFacilityPoints.filter(f=>pkFacilityEligible(f,id)&&pkSpatialValidPoint(f));
                    const nearby=p=>eligible.map(f=>({nama:f.nama,jarak:pkFacilityDistanceKm(p,f)})).filter(f=>Number.isFinite(f.jarak)&&f.jarak>=0&&f.jarak<=radius).sort((x,y)=>x.jarak-y.jarak);
                    a=nearby(origin); b=nearby(destination); countA=a.length; countB=b.length;
                }
                const gap=countA===null?'Koordinat belum memadai':`Fasilitas referensi/kandidat layak analisis: asal ${countA}, tujuan ${countB} (radius ${radius} km)`;
                const evidence=`JDIH: ${both.length} kedua wilayah, ${one.length} satu wilayah.`;
                const status=requested.includes(id)?'Moda pengajuan - perlu validasi':both.length?'Alternatif berdasar referensi':(countA>0&&countB>0)?'Kandidat fasilitas di kedua sisi':'Bukti terbatas';
                const examples=both.slice(0,3).map(x=>String(x.row.name||x.row.id)).join('; ');
                const facilities=[a[0]?'Asal: '+a[0].nama:'',b[0]?'Tujuan: '+b[0].nama:''].filter(Boolean).join('; ');
                evaluations.push({label,status,gap,evidence,examples,facilities,countA,countB,both:both.length});
            }
            const main=evaluations[modeId-1];
            if(modeId===1 || journey) actions.push('Hitung atau tinjau hasil routing jalan sebelum menilai akses darat; jarak lurus bukan jarak perjalanan.');
            if(main&&(main.countA===0||main.countB===0)) actions.push(`Periksa kebutuhan fasilitas ${main.label.toLowerCase()} di ${main.countA===0&&main.countB===0?'kedua wilayah':main.countA===0?'wilayah asal':'wilayah tujuan'}; tidak ada fasilitas yang memenuhi kriteria dalam radius saat ini.`);
            const alternatives=evaluations.filter((e,i)=>!requested.includes(i+1)&&e.both>0);
            if(alternatives.length) actions.push('Kaji referensi '+alternatives.map(e=>e.label).join(', ')+' yang mencakup kedua wilayah; konfirmasi arah, titik singgah, jenis muatan dan kapasitas.');
            if(requested.some(id=>!evaluations[id-1]?.both)) actions.push('Konfirmasi layanan pada segmen moda pengajuan yang belum memiliki padanan kedua wilayah.');
            actions.push('Konfirmasi volume per periode, jadwal, kapasitas, biaya dan kelayakan operasional sebelum menetapkan kebutuhan subsidi.');
            const conclusion=journey ? `Kaji integrasi ${requestedLabel} sebagai satu rangkaian, bukan moda terpisah. ${journey.pair?'Pasangan fasilitas tersedia sebagai kandidat.':'Pasangan fasilitas belum ditemukan dalam radius.'} Validasi setiap segmen sebelum menetapkan layanan.` : `Kaji ${requestedLabel} sesuai pengajuan; kelayakan jaringan dan layanan belum dipastikan.${alternatives.length?' Alternatif referensi: '+alternatives.map(e=>e.label).join(', ')+'.':''}`;
            const journeyText=journey?.pair?`Kandidat integrasi ${requestedLabel}. Akses dan operasional perlu konfirmasi.`:'';
            const journeyReport=journey?.pair?`<h3>Perjalanan Multimoda</h3><small>Kandidat rangkaian perjalanan. Layanan aktual belum terverifikasi.</small><table style="width:100%;border-collapse:collapse"><thead><tr><th>Asal segmen</th><th>Moda</th><th>Tujuan segmen</th><th>Jarak skematis</th></tr></thead><tbody>${journey.segments.map(s=>`<tr><td>${esc(s.from.nama||'-')}</td><td>${esc(modeLabels[s.moda]||'-')}</td><td>${esc(s.to.nama||'-')}</td><td>${esc(pkSpatialDistance(pkFacilityDistanceKm(s.from,s.to)))}</td></tr>`).join('')}</tbody></table><p>Total skematis: ${esc(pkSpatialDistance(journey.segments.reduce((sum,s)=>sum+pkFacilityDistanceKm(s.from,s.to),0)))}. Bukan jarak routing aktual.</p>`:'';
            const note='Indikatif; bukan keputusan subsidi. Jumlah fasilitas tidak membuktikan ada atau tidaknya layanan. Referensi kedua wilayah bukan bukti layanan langsung. Cakupan mengikuti hak akses, data dan filter aktif; hasil routing tidak otomatis dimasukkan.';
            const heading='HASIL ANALISIS DAN REKOMENDASI INTEGRASI ANGKUTAN SUBSIDI';
            const content=`<h1>${esc(heading)}</h1><h2>${esc(routeText)}</h2><p><strong>Moda pengajuan:</strong> ${esc(requestedLabel)} | <strong>Jarak lurus:</strong> ${Number.isFinite(distance)?esc(fmt(distance))+' km':'Belum tersedia'}</p><p><strong>Barang / komoditas:</strong> ${esc(commodities.filter(x=>! /^(wisatawan|penumpang)\s*:/i.test(x)).join('; ')||'Belum tersedia')}</p><p><strong>Penumpang / wisatawan:</strong> ${esc(commodities.filter(x=>/^(wisatawan|penumpang)\s*:/i.test(x)).join('; ')||'Belum tersedia')}</p><h3>Kesimpulan</h3><p>${esc(conclusion)}</p><h3>Evaluasi alternatif moda</h3>${evaluations.map(e=>`<section style="padding:8px 0;border-bottom:1px solid #aab5c0"><strong>${esc(e.label)} - ${esc(e.status)}</strong><br><small>${esc(e.evidence)} ${esc(e.gap)}${e.facilities?'<br>'+esc(e.facilities):''}${e.examples?'<br>Contoh referensi: '+esc(e.examples):''}</small></section>`).join('')}${journeyText?'<p>'+esc(journeyText)+'</p>':''}${journeyReport}<h3>Prioritas tindak lanjut</h3><ol>${actions.map(t=>'<li>'+esc(t)+'</li>').join('')}</ol><small>${esc(note)}</small>`;
            const printable='<!doctype html><html lang="id"><meta charset="utf-8"><title>Laporan IAS</title><style>body{font:11pt/1.55 Inter,Arial,sans-serif;color:#193954;max-width:800px;margin:24px auto;padding:20px}h1{font-size:19pt;line-height:1.25;border-bottom:3px solid #087f83;padding-bottom:12px}h2{font-size:15pt}h3{font-size:13pt;margin-top:20px;color:#087f83;break-after:avoid}li{margin:6px 0}section{break-inside:avoid;border:1px solid #dce5ee;border-radius:8px;padding:10px!important;margin:8px 0}small{color:#52677b}.print{background:#193954;color:white;border:0;border-radius:8px;padding:10px 16px;font:inherit;cursor:pointer}@page{size:A4;margin:16mm}@media print{body{margin:0;padding:0}.print{display:none}}</style><body><button class="print" onclick="window.print()">Cetak / Simpan PDF</button>'+content+'</body></html>';
            summary.innerHTML=content.replace('<h1>','<h3>').replace('</h1>','</h3>')+`<p><a class="pk-fb-btn" download="laporan-analisis-ias.html" href="${esc('data:text/html;charset=utf-8,'+encodeURIComponent(printable))}">Unduh laporan (cetak PDF)</a></p>`;
            detail.appendChild(summary);
            pkJdihActiveFilter = {key: filterKey, card, route: r, draw};
            draw();
            iasInteractiveCard?.schedule();
        }).catch(error => { if (card.isConnected) card.innerHTML = '<h3>Referensi Layanan JDIH</h3><p>Referensi belum berhasil dimuat.</p>'; if (card.isConnected) { const note = document.createElement('section'); note.className = 'pk-spatial-card'; note.textContent = 'Hasil analisis terpadu belum tersedia karena referensi JDIH gagal dimuat. Gunakan detail spasial dan ulangi pemilihan rute.'; detail.appendChild(note); iasInteractiveCard?.schedule(); } console.warn('[IAS JDIH]',error); });
    }
    function pkPopulateSpatialDetail(r) {

        const route = pkSpatialIndex.get(
            String(r.id_hubungan)
        );

        const host = document.createElement('section');

        host.className = 'pk-spatial-card';

        const detail = select('pk-detail');

        detail.appendChild(host);

        if (route) pkJdihReferenceCard(r, detail);

        if (!route) {

            host.innerHTML = `
                <h3>Analisis spasial</h3>
                <p>
                    Pengajuan belum memenuhi ketentuan
                    analisis spasial atau tidak tersedia
                    untuk hak akses ini.
                </p>
            `;

            return;
        }

        if (Number(route.moda) !== 1) {

            const radius = pkSpatialRadiusKm() || 50;

            host.innerHTML = `

                <h3>
                    Rekomendasi Spasial
                    ${esc(pkFacilityNames[
                        Number(route.moda)
                    ] || '')}
                </h3>

                <small>
                    Radius analisis ${radius} km
                </small>

                ${pkFacilityRecommendationHtml(
                    route,
                    radius
                )}

            `;

            return;
        }

        const radius = pkSpatialRadiusKm() || 50;

        host.innerHTML = `

            <h3>Analisis Konektivitas Darat</h3>

            <small>Radius analisis: ${radius} km</small>

            <p>Memeriksa referensi geografis dan fasilitas transportasi...</p>

        `;

        pkSpatialAnalyze(route,radius)

            .then(result => {

                if (
                    !host.isConnected ||
                    selected !== r ||
                    (pkSpatialRadiusKm() || 50) !== radius
                ) {
                    return;
                }

                host.innerHTML = `

                    <h3>Analisis Konektivitas Darat</h3>

                    <small>Radius analisis: ${radius} km</small>

                    <div data-gsd-land-summary
    data-routing-relation="${esc(String(route.id_hubungan))}"
    data-routing-geographic="${esc(result.land?.geographic || 'UNKNOWN')}">

    ${pkSpatialLandHtml(route,result.land)}

</div>

                    ${pkFacilityRecommendationHtml(
                        route,
                        radius
                    )}

                `;

                iasInteractiveCard?.schedule();

            })

            .catch(error => {

                console.warn(
                    '[IAS PK Spatial Analysis]',
                    error
                );

                if (host.isConnected && selected === r) {

                    host.innerHTML = `

                        <h3>Analisis Konektivitas Darat</h3>

                        <p>Analisis belum berhasil dimuat.</p>

                    `;

                    iasInteractiveCard?.schedule();
                }
            });
    }

    function detail(r) {

        if (pkFocusRoute !== r || pkFocusRadius !== pkSpatialRadiusKm()) {
            pkClearDetailFocus();
            pkFocusRoute = r;
            pkFocusRadius = pkSpatialRadiusKm();
        }
        pkFocusTargets.clear();

        if (!r) {

            if (detailDistribusiKomoditas()) {
                return;
            }

            select('pk-detail').innerHTML = `

                <h3>Detail konektivitas</h3>

                <p>
                    Pilih garis atau titik pada peta
                    untuk melihat rute dan komoditasnya.
                </p>

            `;

            return;

        }

        const a = byId.get(r.asal);
        const b = byId.get(r.tujuan);

        select('pk-detail').innerHTML = `

            <h3>
                ${esc(a?.nama || 'Asal')}
                →
                ${esc(b?.nama || 'Tujuan')}
            </h3>

            <p>
                ${esc(r.laporan)}
                · ${esc(r.klasifikasi)}
                · ${esc(pkConnectionModeLabel(r))}
            </p>

            <p>
                Jarak lurus:
                <strong>${esc(r.jarak)} km</strong>
            </p>

            ${monitoringIntram ? `
                <p>
                    Status:
                    <strong style="color:${
                        statusMonitoring[r.status_monitoring]?.color
                        || '#64748b'
                    }">
                        ${esc(labelStatusMonitoring(r))}
                    </strong>
                </p>
                <p>
                    Status Moda (${esc(r.moda || '-')}): ${esc(r.status_moda || '-')}
                    · Siklus ${esc(String(r.siklus_review || 1))}
                </p>
            ` : ''}

            ${tabelKomoditas(r)}

        `;

        const journeyHost = document.createElement('div');

        journeyHost.innerHTML = pkJourneyDetailHtml(r);

        if (journeyHost.firstElementChild) {

            select('pk-detail')
                .appendChild(journeyHost);

        }

        pkPopulateSpatialDetail(r);

    }

    // =====================================================
    // DETAIL SELURUH PENGAJUAN
    // =====================================================

    function kelompokWilayah(relasi, arah) {

        const kelompok = new Map();

        relasi.forEach(r => {

            const id = arah === 'keluar'
                ? r.tujuan
                : r.asal;

            if (!kelompok.has(id)) {
                kelompok.set(id, []);
            }

            kelompok.get(id).push(r);

        });

        return [...kelompok.entries()]

            .sort((a, b) =>
                String(byId.get(a[0])?.nama || '')
                    .localeCompare(
                        String(byId.get(b[0])?.nama || ''),
                        'id'
                    )
            )

            .map(([id, daftar], index) => {

                const wilayah = byId.get(id);

                // Kelompokkan berdasarkan laporan induk,
                // bukan berdasarkan moda transportasi.

                const laporanMap = new Map();

                daftar.forEach(r => {

                    const nomor = String(
                        r.laporan || ''
                    ).trim();

                    const key = r.id != null
                        ? 'laporan:' + String(r.id)
                        : nomor
                            ? 'nomor:' + nomor
                            : 'relasi:' + String(routeKeys.get(r));

                    if (!laporanMap.has(key)) {
                        laporanMap.set(key, []);
                    }

                    laporanMap.get(key).push(r);

                });

                const laporanList = [
                    ...laporanMap.values()
                ];

                return `

                    <details class="pk-related-region pk-region-fold"
                        data-pk-region-key="${esc(arah + ':' + String(id))}">
                        <summary>
                            <strong>${index + 1}. ${esc(wilayah?.nama || 'Wilayah tidak diketahui')}</strong>
                            <span>${laporanList.length} laporan · ${daftar.length} hubungan</span>
                        </summary>
                        <div class="pk-region-fold-content">

                        ${laporanList.map(items => {

                            const utama = items[0];

                            const modaUnik = [
                                ...new Set(
                                    items.map(r =>
                                        String(r.moda || '-').trim()
                                    )
                                )
                            ];

                            const jarakUnik = [...new Set(items.map(r => String(r.jarak ?? '-')))];

                            return `

                                <div class="pk-report-card">

                                    <div class="pk-report-number">
                                        Laporan Induk
                                    </div>

                                    <p>
                                        <strong>
                                            ${esc(utama.laporan)}
                                        </strong>
                                    </p>

                                    <p>
                                        ${esc(utama.klasifikasi)}
                                        · ${modaUnik.map(m => esc(m)).join(', ')}
                                    </p>

                                    ${jarakUnik.length === 1 ? `<p>Jarak lurus: <strong>${esc(jarakUnik[0])} km</strong></p>` : ''}

                                    ${items.map(r => `

                                        <div class="pk-report-mode">

                                            ${jarakUnik.length > 1 ? `<p>Jarak lurus (${esc(r.moda || '-')}): <strong>${esc(r.jarak)} km</strong></p>` : ''}

                                            ${monitoringIntram ? `

                                                <p>
                                                    Status:
                                                    <strong style="color:${
                                                        statusMonitoring[r.status_monitoring]?.color
                                                        || '#64748b'
                                                    }">
                                                        ${esc(labelStatusMonitoring(r))}
                                                    </strong>
                                                </p>

                                                <p>
                                                    Status Moda:
                                                    ${esc(r.status_moda || '-')}
                                                    · Siklus ${esc(String(r.siklus_review || 1))}
                                                </p>

                                            ` : ''}

                                            <button
                                                type="button"
                                                class="pk-report-focus"
                                                data-route-index="${routeKeys.get(r)}"
                                            >
                                                Lihat rute ${esc(r.moda || '')} pada peta →
                                            </button>

                                        </div>

                                    `).join('')}

                                    ${tabelKomoditas(utama)}

                                </div>

                            `;

                        }).join('')}

                        </div>
                    </details>

                `;

            })

            .join('');

    }
    // =====================================================
    // DETAIL DAERAH ASAL DAN TUJUAN
    // =====================================================


    // IAS DIRECTION FILTER

    function cocokArahKonektivitas(r, id, arah) {

        if (id === null || id === undefined) {
            return false;
        }

        if (arah === 'asal') {
            return r.asal === id;
        }

        if (arah === 'tujuan') {
            return r.tujuan === id;
        }

        return (
            r.asal === id ||
            r.tujuan === id
        );

    }

    function iconArahKonektivitas(arah) {

        const paths = {

            semua:
                '<path d="M4 7h15m-4-4 4 4-4 4M20 17H5m4-4-4 4 4 4"/>',

            asal:
                '<path d="M7 17 17 7M7 7h10v10"/>',

            tujuan:
                '<path d="M17 7 7 17M7 7v10h10"/>'

        };

        return `

            <svg
                width="12"
                height="12"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="1.8"
                stroke-linecap="round"
                stroke-linejoin="round"
                aria-hidden="true"
            >
                ${paths[arah] || paths.semua}
            </svg>

        `;

    }

    function kontrolArahKonektivitas(
        keluar,
        masuk,
        jumlahTujuan,
        jumlahAsal
    ) {

        const choices = [

            {
                key: 'semua',
                nama: 'Semua'
            },

            {
                key: 'asal',
                nama: 'Sebagai asal'
            },

            {
                key: 'tujuan',
                nama: 'Sebagai tujuan'
            }

        ];

        const buttons = choices.map(item => `

            <button
                type="button"
                data-pk-arah="${item.key}"
                aria-pressed="${arahKonektivitas === item.key}"
            >

                ${iconArahKonektivitas(item.key)}

                <span>${item.nama}</span>

            </button>

        `).join('');

        const aktif =

            arahKonektivitas === 'asal'

                ? keluar.length

                : arahKonektivitas === 'tujuan'

                    ? masuk.length

                    : new Set([
                        ...keluar,
                        ...masuk
                    ]).size;

        return `

            <div class="pk-direction-control">

                <span class="pk-direction-control-label">
                    Arah konektivitas
                </span>

                <div
                    class="pk-direction-switch"
                    role="group"
                    aria-label="Arah konektivitas wilayah"
                >

                    ${buttons}

                </div>

                <div class="pk-direction-stats">

                    <div class="pk-direction-stat out">

                        <div class="pk-direction-stat-head">

                            ${iconArahKonektivitas('asal')}

                            Hubungan keluar

                        </div>

                        <strong>${fmt(keluar.length)}</strong>

                        <small>
                            ${fmt(jumlahTujuan)} daerah tujuan
                        </small>

                    </div>

                    <div class="pk-direction-stat in">

                        <div class="pk-direction-stat-head">

                            ${iconArahKonektivitas('tujuan')}

                            Hubungan masuk

                        </div>

                        <strong>${fmt(masuk.length)}</strong>

                        <small>
                            ${fmt(jumlahAsal)} daerah asal
                        </small>

                    </div>

                </div>

                <div class="pk-direction-hint">

                    ${fmt(aktif)} hubungan ditonjolkan
                    pada peta sesuai arah yang dipilih.

                </div>

            </div>

        `;

    }

    function detailWilayah(id, rs) {

        const wilayah = byId.get(id);

        const keluar = rs.filter(r => r.asal === id);
        const masuk = rs.filter(r => r.tujuan === id);

        if (
            !wilayah
            || (!keluar.length && !masuk.length)
        ) {

            detail(null);

            return;

        }

        const jumlahTujuan = new Set(
            keluar.map(r => r.tujuan)
        ).size;

        const jumlahAsal = new Set(
            masuk.map(r => r.asal)
        ).size;

        select('pk-detail').innerHTML = `

            <h3>
                ${esc(wilayah.nama)}
            </h3>

            <p>
                ${esc(wilayah.provinsi || '')}
            </p>

            ${kontrolArahKonektivitas(
                keluar,
                masuk,
                jumlahTujuan,
                jumlahAsal
            )}

            ${arahKonektivitas === 'asal' && !keluar.length ? `

                <div class="pk-direction-empty">
                    Tidak ada hubungan keluar dari wilayah
                    ini sesuai filter aktif.
                </div>

            ` : ''}

            ${arahKonektivitas === 'tujuan' && !masuk.length ? `

                <div class="pk-direction-empty">
                    Tidak ada hubungan masuk ke wilayah
                    ini sesuai filter aktif.
                </div>

            ` : ''}

            ${arahKonektivitas !== 'tujuan' && keluar.length ? `

                <div class="pk-direction pk-direction-out">

                    <strong>
                        Sebagai daerah asal
                    </strong>

                    <div>
                        ${jumlahTujuan} daerah tujuan
                        · ${keluar.length} hubungan
                    </div>

                </div>

                ${kelompokWilayah(keluar, 'keluar')}

            ` : ''}

            ${arahKonektivitas !== 'asal' && masuk.length ? `

                <div class="pk-direction pk-direction-in">

                    <strong>
                        Sebagai daerah tujuan
                    </strong>

                    <div>
                        ${jumlahAsal} daerah asal
                        · ${masuk.length} hubungan
                    </div>

                </div>

                ${kelompokWilayah(masuk, 'masuk')}

            ` : ''}

        `;

    }

    function pilihWilayah(p) {

        iasInteractiveCard?.openWilayah(p);


        arahKonektivitas = 'semua';


        selected = null;
        selectedWilayah = p.id;

        update();

        tampilkanDetail();

        fokusWilayah(p);

    }


    // IAS DIRECTION FILTER EVENTS

    select('pk-detail').addEventListener('click', e => {

        const button = e.target.closest(
            '[data-pk-arah]'
        );

        if (!button || selectedWilayah === null) {
            return;
        }

        const arah = button.dataset.pkArah;

        if (!['semua', 'asal', 'tujuan'].includes(arah)) {
            return;
        }

        arahKonektivitas = arah;

        const id = selectedWilayah;

        const detailPanel = select('pk-detail');

        const scrollBefore = detailPanel.scrollTop;

        update();

        // Pertahankan fokus keyboard setelah
        // isi panel dibuat ulang oleh update().

        const nextButton = detailPanel.querySelector(
            `[data-pk-arah="${arah}"]`
        );

        if (nextButton) {

            nextButton.focus({
                preventScroll: true
            });

        }

        detailPanel.scrollTop = scrollBefore;

        const terkait = shown().filter(r =>

            cocokArahKonektivitas(
                r,
                id,
                arah
            )

        );

        if (terkait.length) {

            fokusSeluruhRute(terkait);

        } else {

            fokusWilayah(
                byId.get(id)
            );

        }

    });

    select('pk-reset-filter').addEventListener(

        'click',

        () => {
            arahKonektivitas = 'semua';
        },

        true

    );

    // IAS PK SPATIAL RADIUS RENDERER

    function pkSpatialRadiusKm() {

        const value = Number(
            select('pk-spatial-radius').value
        );

        return [0,25,50,100,150,200].includes(value)
            ? value
            : 50;
    }

    function pkSpatialRadiusDegrees(km) {

        return km / 6371.0088 * 180 / Math.PI;

    }

    function pkSpatialValidPoint(point) {

        if (!point) return false;

        if (
            point.lat == null ||
            point.lon == null ||
            String(point.lat).trim() === '' ||
            String(point.lon).trim() === ''
        ) {
            return false;
        }

        const lat = Number(point.lat);
        const lon = Number(point.lon);

        return Number.isFinite(lat) &&
            Number.isFinite(lon) &&
            Math.abs(lat) <= 90 &&
            Math.abs(lon) <= 180;

    }

    function pkSpatialResizeLabels() {

        const k = Math.max(
            1,
            Number(currentZoom) || 1
        );

        pkSpatialRadiusLayer
            .selectAll('.pk-spatial-radius-label')
            .style('font-size', `${10 / k}px`)
            .style('stroke-width', `${3 / k}px`)
            .attr('dy', -5 / k);

    }

    function pkRenderSpatialRadius() {

        const radius = pkSpatialRadiusKm();

        const rows = selected && geo && radius > 0
            ? [
                {
                    key: 'asal',
                    label: 'Asal',
                    point: byId.get(selected.asal)
                },
                {
                    key: 'tujuan',
                    label: 'Tujuan',
                    point: byId.get(selected.tujuan)
                }
            ].filter(item =>
                pkSpatialValidPoint(item.point)
            )
            : [];

        const unique = new Map();

        rows.forEach(item => {

            const key = [
                Number(item.point.lat),
                Number(item.point.lon)
            ].join(':');

            if (unique.has(key)) {

                unique.get(key).label = 'Asal/Tujuan';

            } else {

                unique.set(key, {...item});

            }

        });

        const data = [...unique.values()];

        pkSpatialRadiusLayer
            .selectAll('path.pk-spatial-radius')
            .data(data, d => d.key)
            .join('path')
            .attr('class', 'pk-spatial-radius')
            .attr('d', d => path(
                d3.geoCircle()
                    .center([
                        Number(d.point.lon),
                        Number(d.point.lat)
                    ])
                    .radius(
                        pkSpatialRadiusDegrees(radius)
                    )
                    .precision(3)()
            ))
            .attr('fill', '#0d9488')
            .attr('fill-opacity', 0.07)
            .attr('stroke', '#0d9488')
            .attr('stroke-opacity', 0.85)
            .attr('stroke-width', 1.2)
            .attr('stroke-dasharray', '5 4')
            .attr('vector-effect', 'non-scaling-stroke');

        pkSpatialRadiusLayer
            .selectAll('text.pk-spatial-radius-label')
            .data(data, d => d.key)
            .join('text')
            .attr('class', 'pk-spatial-radius-label')
            .attr('x', d => projection([
                Number(d.point.lon),
                Math.min(
                    89.9,
                    Number(d.point.lat) +
                    pkSpatialRadiusDegrees(radius)
                )
            ])[0])
            .attr('y', d => projection([
                Number(d.point.lon),
                Math.min(
                    89.9,
                    Number(d.point.lat) +
                    pkSpatialRadiusDegrees(radius)
                )
            ])[1])
            .attr('text-anchor', 'middle')
            .attr('fill', '#087f83')
            .attr('stroke', '#ffffff')
            .attr('paint-order', 'stroke')
            .style('font-weight', '600')
            .text(d => `${d.label} - ${radius} km`);

        pkSpatialResizeLabels();

    }

    select('pk-spatial-radius').addEventListener(
        'change',
        () => {

            pkRenderSpatialRadius();

            update();

            if (selected) {

                detail(selected);

                iasInteractiveCard?.schedule();

            }

        }
    );

    function pilihRute(r) {

        iasInteractiveCard?.openRute();


        arahKonektivitas = 'semua';


        selected = r;
        selectedWilayah = null;

        update();

        tampilkanDetail();

        fokusRute(r);

    }

    select('pk-detail').addEventListener('click', e => {

        const button = e.target.closest(
            '[data-route-index]'
        );

        if (!button) {
            return;
        }

        const index = Number(
            button.dataset.routeIndex
        );

        const r = routes[index];

        if (r && shown().includes(r)) {

            pilihRute(r);

        }

    });

    // =====================================================
    // RINGKASAN POTENSI KOMODITAS
    // =====================================================


    function ringkasan(rs, origins, destinations) {

        const jumlahProvinsi = new Set(
            [...origins]
                .map(id => byId.get(id)?.provinsi)
                .filter(Boolean)
        ).size;

        const stats = [

            {
                label: 'Hubungan Konektivitas',
                value: rs.length,
                desc: 'Kombinasi laporan, tujuan, dan moda',
                icon: 'route'
            },

            {
                label: 'Daerah Asal',
                value: origins.size,
                desc: 'Kabupaten/kota asal pengajuan',
                icon: 'origin'
            },

            {
                label: 'Daerah Tujuan',
                value: destinations.size,
                desc: 'Kabupaten/kota tujuan pengajuan',
                icon: 'destination'
            },

            {
                label: 'Provinsi Asal',
                value: jumlahProvinsi,
                desc: 'Cakupan provinsi asal pengajuan',
                icon: 'map'
            }

        ];

        const icons = {

            route: `
                <circle cx="5" cy="5" r="2"/>
                <circle cx="19" cy="19" r="2"/>
                <path d="M7 5h7a4 4 0 0 1 0 8h-4
                         a3 3 0 0 0 0 6h7"/>
            `,

            origin: `
                <path d="m3 10 9-7 9 7"/>
                <path d="M5 9v12h14V9M10 21v-7h4v7"/>
            `,

            destination: `
                <path d="M20 10c0 6-8 11-8 11S4 16 4 10
                         a8 8 0 1 1 16 0z"/>
                <circle cx="12" cy="10" r="2.5"/>
            `,

            map: `
                <path d="m3 5 6-2 6 3 6-2v15
                         l-6 2-6-3-6 2z"/>
                <path d="M9 3v15M15 6v15"/>
            `

        };

        select('pk-summary').innerHTML = `

            <div class="pk-stat-grid">

                ${stats.map(item => `

                    <div class="pk-stat">

                        <div class="pk-stat-top">

                            <span>${esc(item.label)}</span>

                            <span class="pk-stat-icon">

                                <svg viewBox="0 0 24 24"
                                     width="19"
                                     height="19"
                                     fill="none"
                                     stroke="currentColor"
                                     stroke-width="1.7"
                                     stroke-linecap="round"
                                     stroke-linejoin="round"
                                     aria-hidden="true">

                                    ${icons[item.icon]}

                                </svg>

                            </span>

                        </div>

                        <strong>${fmt(item.value)}</strong>

                        <small>${esc(item.desc)}</small>

                    </div>

                `).join('')}

            </div>

        `;

        renderKatalogKomoditas();

    }

    // =====================================================
    // KATALOG KOMODITAS INTERAKTIF
    // =====================================================

    let katalogDiperluas = false;

    function dataKatalogKomoditas() {

        const sektor = select('pk-sektor').value;

        // Mengikuti seluruh filter selain komoditas.
        // Komoditas lain tetap tersedia untuk dipilih.

        let rs = sumberPencarian();

        if (pencarianAktif?.jenis === 'laporan') {

            rs = rs.filter(r =>
                normalize(r.laporan) === pencarianAktif.key
            );

        }

        const daftar = new Map();
        const entriTerhitung = new Set();

        rs.forEach(r => {

            (r.komoditas || []).forEach((k, index) => {

                const nama = String(k.nama ?? '').trim();
                const key = normalize(nama);

                if (!key || !cocokSektor(k, sektor)) {
                    return;
                }

                if (!daftar.has(key)) {

                    daftar.set(key, {
                        key,
                        nama,
                        satuan: new Map(),
                        hubungan: new Set(),
                        asal: new Set(),
                        tanpaJumlah: 0
                    });

                }

                const item = daftar.get(key);

                item.hubungan.add(
                    r.id_hubungan ?? routeKeys.get(r)
                );

                item.asal.add(r.asal);

                // Cegah penghitungan ganda pada multimoda.

                const idEntri = k.id_entri
                    ? String(k.id_entri)
                    : JSON.stringify([
                        r.id,
                        r.id_detail_tujuan ?? r.tujuan,
                        index
                    ]);

                if (entriTerhitung.has(idEntri)) {
                    return;
                }

                entriTerhitung.add(idEntri);

                const satuan = String(k.satuan ?? '').trim();

                if (!satuan || !jumlahValid(k.jumlah)) {

                    item.tanpaJumlah++;

                    return;

                }

                const unitKey = normalize(satuan);

                if (!item.satuan.has(unitKey)) {

                    item.satuan.set(unitKey, {
                        nama: satuan,
                        total: 0
                    });

                }

                item.satuan.get(unitKey).total +=
                    Number(k.jumlah);

            });

        });

        return [...daftar.values()].sort((a, b) =>

            b.hubungan.size - a.hubungan.size

            || a.nama.localeCompare(b.nama, 'id')

        );

    }

    function renderKatalogKomoditas() {

        const grid = select('pk-commodity-grid');
        const search = select('pk-catalog-search');
        const more = select('pk-catalog-more');
        const clear = select('pk-commodity-clear');

        if (!grid || !search || !more || !clear) {
            return;
        }

        const q = normalize(search.value);

        const daftar = dataKatalogKomoditas();

        const aktif = select('pk-komoditas').value;

        const filtered = daftar.filter(item =>
            !q || item.key.includes(q)
        );

        // Komoditas aktif selalu ditempatkan pertama.

        filtered.sort((a, b) =>

            Number(b.key === aktif) -
            Number(a.key === aktif)

            || b.hubungan.size - a.hubungan.size

            || a.nama.localeCompare(b.nama, 'id')

        );

        const tampil = filtered;

        const tanpaJumlah = daftar.reduce(
            (sum, item) => sum + item.tanpaJumlah,
            0
        );

        select('pk-catalog-count').textContent =
            fmt(filtered.length) + ' komoditas tersedia';

        clear.hidden = !aktif;

        more.hidden = true;

        more.textContent = katalogDiperluas

            ? 'Ringkas daftar komoditas'

            : `Tampilkan semua ${fmt(filtered.length)} komoditas`;

        more.setAttribute(
            'aria-expanded',
            String(katalogDiperluas)
        );

        select('pk-catalog-note').textContent =

            'Daftar mengikuti filter wilayah, moda, sektor, ' +

            'klasifikasi dan jarak. Jumlah berbeda satuan ' +

            'tidak digabungkan.' +

            (
                tanpaJumlah

                    ? ` ${fmt(tanpaJumlah)} rincian tanpa jumlah ` +
                      'atau satuan valid tidak dijumlahkan.'

                    : ''
            );

        if (!tampil.length) {

            grid.innerHTML = `

                <div class="pk-catalog-empty">
                    Tidak ada komoditas yang sesuai
                    dengan pencarian dan cakupan filter.
                </div>

            `;

            return;

        }

        grid.innerHTML = tampil.map(item => {

            const isActive = item.key === aktif;

            const jumlah = [...item.satuan.values()]

                .sort((a, b) =>
                    a.nama.localeCompare(b.nama, 'id')
                )

                .map(unit =>

                    `<span class="pk-card-unit">
                        <strong>${fmt(unit.total)}</strong>
                        ${esc(unit.nama)}
                    </span>`

                ).join('');

            return `

                <button
                    type="button"
                    class="pk-commodity-card
                           ${isActive ? 'is-active' : ''}"
                    data-commodity-key="${esc(item.key)}"
                    data-commodity-name="${esc(item.nama)}"
                    aria-pressed="${isActive}"
                >

                    <span class="pk-card-top">

                        <span class="pk-card-name">
                            ${esc(item.nama)}
                        </span>

                        <svg viewBox="0 0 24 24"
                             width="16"
                             height="16"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="1.8"
                             stroke-linecap="round"
                             stroke-linejoin="round"
                             aria-hidden="true">

                            ${isActive

                                ? '<path d="m5 12 4 4 10-10"/>'

                                : '<path d="m9 18 6-6-6-6"/>'

                            }

                        </svg>

                    </span>

                    <span class="pk-card-amount">

                        ${jumlah ||
                            '<small>Jumlah belum tersedia</small>'}

                    </span>

                    <span class="pk-card-meta">

                        ${fmt(item.hubungan.size)} hubungan

                        &middot;

                        ${fmt(item.asal.size)} daerah asal

                    </span>

                    ${item.tanpaJumlah ? `

                        <span class="pk-card-warning">

                            ${fmt(item.tanpaJumlah)}
                            rincian belum terukur

                        </span>

                    ` : ''}

                </button>

            `;

        }).join('');

    }

    // =====================================================
    // INTERAKSI KATALOG DAN PETA
    // =====================================================

    function kosongkanKomoditasKatalog() {

        select('pk-komoditas').value = '';

        searchInput.value = '';

        bersihkanPencarian();

        tutupHasil();

        fokusSeluruhRute(shown());

    }

    select('pk-commodity-grid')
        .addEventListener('click', event => {

            const button = event.target.closest(
                '[data-commodity-key]'
            );

            if (!button) {
                return;
            }

            const key = button.dataset.commodityKey;

            if (select('pk-komoditas').value === key) {

                kosongkanKomoditasKatalog();

            } else {

                pilihKomoditas(
                    key,
                    button.dataset.commodityName
                );

            }

            shell.scrollIntoView({

                behavior: window.matchMedia(
                    '(prefers-reduced-motion: reduce)'
                ).matches ? 'auto' : 'smooth',

                block: 'start'

            });

        });

    select('pk-catalog-search')
        .addEventListener('input', () => {

            renderKatalogKomoditas();

        });

    select('pk-catalog-more')
        .addEventListener('click', () => {

            katalogDiperluas = !katalogDiperluas;

            renderKatalogKomoditas();

        });

    select('pk-commodity-clear')
        .addEventListener(
            'click',
            kosongkanKomoditasKatalog
        );

    select('pk-reset-filter')
        .addEventListener('click', () => {

            katalogDiperluas = false;

            select('pk-catalog-search').value = '';

        });

    // =====================================================
    // GARIS KONEKTIVITAS
    // =====================================================


    // IAS SMART CONNECTIVITY TOOLTIP

    function warnaTooltipModa(moda) {

        const value = String(moda || '')
            .trim()
            .toLowerCase();

        const colors = {

            'darat': '#e67e22',

            'laut': '#1688dc',

            'udara': '#8b5cf6',

            'kereta api': '#159b68'

        };

        return colors[value] || '#64748b';

    }

    function ikonTooltip(nama, ukuran = 14) {

        const paths = {

            darat:
                '<rect x="2" y="5" width="12" height="11" rx="1"/>' +
                '<path d="M14 9h4l4 4v3h-8"/>' +
                '<circle cx="6" cy="18" r="2"/>' +
                '<circle cx="18" cy="18" r="2"/>',

            laut:
                '<path d="M3 14l9-4 9 4-3 5H6z"/>' +
                '<path d="M7 12V5h10v7M12 2v3"/>' +
                '<path d="M2 21c2-2 4 2 6 0s4 2 6 0 4 2 8 0"/>',

            udara:
                '<path d="M22 2 9 15M22 2l-7 20-4-9-9-4 20-7z"/>',

            'kereta api':
                '<rect x="5" y="2" width="14" height="17" rx="4"/>' +
                '<path d="M5 10h14M9 2v8M7 22l3-3M17 22l-3-3"/>' +
                '<circle cx="9" cy="15" r="1"/>' +
                '<circle cx="15" cy="15" r="1"/>',

            klik:
                '<path d="m4 3 5 18 4-8 8-4z"/>' +
                '<path d="m13 13 5 6"/>',

            wilayah:
                '<path d="M20 10c0 6-8 12-8 12S4 16 4 10a8 8 0 1 1 16 0z"/>' +
                '<circle cx="12" cy="10" r="3"/>'

        };

        const key = String(nama || '')
            .trim()
            .toLowerCase();

        return `

            <svg
                width="${ukuran}"
                height="${ukuran}"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="1.7"
                stroke-linecap="round"
                stroke-linejoin="round"
                aria-hidden="true"
            >

                ${paths[key] || paths.wilayah}

            </svg>

        `;

    }

    // ==========================================
    // ELEMEN TOOLTIP
    // ==========================================

    function ambilSmartTooltip() {

        let node = document.getElementById(
            'pk-smart-tooltip'
        );

        if (node) {
            return node;
        }

        const canvas = select('pk-canvas');

        node = document.createElement('div');

        node.id = 'pk-smart-tooltip';

        node.className = 'pk-smart-tooltip';

        node.setAttribute('role', 'tooltip');

        node.hidden = true;

        // Tempatkan dalam canvas agar tooltip
        // tetap tersedia saat fullscreen.

        canvas.appendChild(node);

        return node;

    }

    function sembunyikanSmartTooltip() {

        const node = document.getElementById(
            'pk-smart-tooltip'
        );

        if (node) {
            node.hidden = true;
        }

    }

    // ==========================================
    // POSISI TOOLTIP
    // ==========================================

    function posisiSmartTooltip(event) {

        const node = document.getElementById(
            'pk-smart-tooltip'
        );

        if (!node || node.hidden) {
            return;
        }

        const canvas = select('pk-canvas');

        const rect = canvas.getBoundingClientRect();

        const gap = 15;

        const margin = 10;

        const width = node.offsetWidth;

        const height = node.offsetHeight;

        const availableWidth = canvas.clientWidth;

        const availableHeight = canvas.clientHeight;

        const cursorX =

            event.clientX -
            rect.left -
            canvas.clientLeft;

        const cursorY =

            event.clientY -
            rect.top -
            canvas.clientTop;

        let x = cursorX + gap;

        let y = cursorY + gap;

        // Jika sisi kanan tidak cukup,
        // tampilkan tooltip di sebelah kiri.

        if (
            x + width >
            availableWidth - margin
        ) {

            x = cursorX - width - gap;

        }

        // Jika sisi bawah tidak cukup,
        // tampilkan tooltip di atas kursor.

        if (
            y + height >
            availableHeight - margin
        ) {

            y = cursorY - height - gap;

        }

        x = Math.max(

            margin,

            Math.min(
                x,
                availableWidth - width - margin
            )

        );

        y = Math.max(

            margin,

            Math.min(
                y,
                availableHeight - height - margin
            )

        );

        node.style.left =
            (x + canvas.scrollLeft) + 'px';

        node.style.top =
            (y + canvas.scrollTop) + 'px';

    }

    function tampilkanSmartTooltip(
        event,
        html,
        warna
    ) {

        // Perangkat touch tetap menggunakan
        // klik marker dan panel detail biasa.

        if (
            event.pointerType === 'touch' ||
            event.buttons
        ) {
            return;
        }

        const node = ambilSmartTooltip();

        node.style.setProperty(

            '--tooltip-accent',

            warna || '#087f83'

        );

        node.innerHTML = html;

        node.hidden = false;

        const canvas = select('pk-canvas');

        // Pada layar yang sangat pendek,
        // gunakan panel detail sebagai pengganti.

        if (
            node.offsetHeight >
            canvas.clientHeight - 20
        ) {

            node.hidden = true;

            return;

        }

        posisiSmartTooltip(event);

    }

    // ==========================================
    // FORMAT DATA TOOLTIP
    // ==========================================

    function barisSmartTooltip(
        label,
        value
    ) {

        return `

            <div class="pk-tooltip-row">

                <span>${esc(label)}</span>

                <span class="pk-tooltip-value">
                    ${esc(value)}
                </span>

            </div>

        `;

    }

    function tanggalSmartTooltip(value) {

        const text = String(value || '');

        if (!tanggalPeriodeValid(text)) {
            return 'Belum tersedia';
        }

        const [year, month, day] =
            text.split('-');

        return `${day}/${month}/${year}`;

    }

    function footerSmartTooltip(teks) {

        return `

            <div class="pk-tooltip-footer">

                ${ikonTooltip('klik', 12)}

                <span>${esc(teks)}</span>

            </div>

        `;

    }

    // ==========================================
    // KOMODITAS PADA TOOLTIP GARIS
    // ==========================================

    function komoditasSmartTooltip(r) {

        const data = komoditasTerfilter(r);

        if (!data.length) {

            return `

                <div class="pk-tooltip-muted">
                    Belum ada komoditas sesuai filter.
                </div>

            `;

        }

        const limit = 4;

        const rows = data

            .slice(0, limit)

            .map(k => {

                const satuan = String(
                    k.satuan || ''
                ).trim();

                const jumlah = jumlahValid(k.jumlah)

                    ? fmt(Number(k.jumlah))

                    : 'Belum tersedia';

                const value = jumlahValid(k.jumlah)

                    ? jumlah + (
                        satuan
                            ? ' ' + satuan
                            : ' (satuan belum tersedia)'
                    )

                    : jumlah;

                return `

                    <div class="pk-tooltip-commodity">

                        <span>
                            ${esc(k.nama || 'Komoditas')}
                        </span>

                        <strong>
                            ${esc(value)}
                        </strong>

                    </div>

                `;

            })

            .join('');

        const more = data.length - limit;

        return `

            <div class="pk-tooltip-commodities">

                ${rows}

            </div>

            ${more > 0 ? `

                <div class="pk-tooltip-more">

                    +${more} rincian komoditas lainnya

                </div>

            ` : ''}

        `;

    }

    // ==========================================
    // TOOLTIP GARIS KONEKTIVITAS
    // ==========================================

    function tooltipGarisKonektivitas(event, r) {

        const asal = byId.get(r.asal);

        const tujuan = byId.get(r.tujuan);

        const jarak = jumlahValid(r.jarak)

            ? fmt(Number(r.jarak)) + ' km'

            : 'Belum tersedia';

        const html = `

            <div class="pk-tooltip-header">

                <div class="pk-tooltip-eyebrow">

                    <span class="pk-tooltip-dot"></span>

                    Hubungan konektivitas

                </div>

                <div class="pk-tooltip-title">

                    ${esc(asal?.nama || 'Asal')}

                    &rarr;

                    ${esc(tujuan?.nama || 'Tujuan')}

                </div>

                <div class="pk-tooltip-subtitle">

                    ${esc(r.laporan || 'Nomor laporan belum tersedia')}

                </div>

            </div>

            <div class="pk-tooltip-body">

                <div class="pk-tooltip-info">

                    <div class="pk-tooltip-row">

                        <span>Moda transportasi</span>

                        <span class="pk-tooltip-value pk-tooltip-moda">

                            ${ikonTooltip(r.moda)}

                            ${esc(r.moda || 'Belum tersedia')}

                        </span>

                    </div>

                    ${barisSmartTooltip(

                        'Klasifikasi',

                        r.klasifikasi || 'Belum tersedia'

                    )}

                    ${barisSmartTooltip(

                        'Jarak garis lurus',

                        jarak

                    )}

                    ${barisSmartTooltip(

                        'Tanggal pengajuan',

                        tanggalSmartTooltip(
                            r.tanggal_pengajuan
                        )

                    )}

                    ${informasiIntensitasTooltip(r)}


                </div>

                <div class="pk-tooltip-section">

                    <div class="pk-tooltip-section-title">

                        Komoditas terkait

                    </div>

                    ${komoditasSmartTooltip(r)}

                </div>

            </div>

            ${footerSmartTooltip(
                modeVisualisasiAktif() === 'intensitas'

                    ? 'Klik untuk melihat rincian hubungan pada garis ini.'

                    : 'Klik garis untuk melihat detail lengkap.'
            )}

        `;

        tampilkanSmartTooltip(

            event,

            html,

            warnaTooltipModa(r.moda)

        );

    }

    // ==========================================
    // STATISTIK SIMPUL WILAYAH
    // ==========================================

    // Potential belongs to the report; cargo belongs to a destination, not a mode.
    function pkCommodityDetail(id, rs) {
        const asal = new Map();
        const tujuan = new Map();
        for (const r of rs) {
            if (r.asal !== id) continue;
            const lp = String(r.id);
            if (!asal.has(lp)) {
                const p = potensiAsalPeta[lp] || {};
                asal.set(lp, {
                    label: r.laporan || lp,
                    sektor: p.sektor || [],
                    komoditas: p.komoditas || []
                });
            }
            const key = JSON.stringify([lp, r.tujuan]);
            if (!tujuan.has(key)) {
                tujuan.set(key, {
                    label: byId.get(r.tujuan)?.nama || String(r.tujuan),
                    laporan: r.laporan || lp,
                    moda: new Set(),
                    entries: new Map()
                });
            }
            const t = tujuan.get(key);
            if (r.moda) t.moda.add(r.moda);
            komoditasTerfilter(r).forEach((k, index) => {
                const entry = k.id_entri || JSON.stringify([lp, r.id_detail_tujuan, index]);
                t.entries.set(entry, k);
            });
        }
        return {
            asal: [...asal.values()],
            tujuan: [...tujuan.values()].map(t => ({
                label: t.label,
                laporan: t.laporan,
                moda: [...t.moda],
                komoditas: [...t.entries.values()]
            }))
        };
    }

    function statistikSmartTooltipWilayah(
        id,
        rs
    ) {

        const keluar = [];

        const masuk = [];

        const laporan = new Set();

        const pasangan = new Set();

        const moda = new Set();

        const komoditas = new Map();

        const hubungan = new Set();

        for (const r of rs) {

            if (
                r.asal !== id &&
                r.tujuan !== id
            ) {
                continue;
            }

            const key = r.id_hubungan != null

                ? String(r.id_hubungan)

                : r;

            if (hubungan.has(key)) {
                continue;
            }

            hubungan.add(key);

            if (r.asal === id) {

                keluar.push(r);

                if (
                    r.tujuan != null &&
                    r.tujuan !== id
                ) {

                    pasangan.add(r.tujuan);

                }

            }

            if (r.tujuan === id) {

                masuk.push(r);

                if (
                    r.asal != null &&
                    r.asal !== id
                ) {

                    pasangan.add(r.asal);

                }

            }

            const laporanKey =
                r.id ?? r.laporan;

            if (
                laporanKey != null &&
                String(laporanKey).trim()
            ) {

                laporan.add(
                    String(laporanKey)
                );

            }

            if (r.moda) {

                moda.add(
                    String(r.moda)
                );

            }

            komoditasTerfilter(r)
                .forEach(k => {

                    const nama = String(
                        k.nama || ''
                    ).trim();

                    if (!nama) {
                        return;
                    }

                    const normalized =
                        normalize(nama);

                    if (!komoditas.has(normalized)) {

                        komoditas.set(
                            normalized,
                            nama
                        );

                    }

                });

        }

        return {

            keluar: keluar.length,

            masuk: masuk.length,

            hubungan: hubungan.size,

            laporan: laporan.size,

            pasangan: pasangan.size,

            moda: [...moda].sort(),

            komoditas: [...komoditas.values()]

                .sort((a, b) =>
                    a.localeCompare(b, 'id')
                )

        };

    }

    // ==========================================
    // TOOLTIP MARKER WILAYAH
    // ==========================================

    function tooltipMarkerWilayah(event, p) {

        // Mengikuti filter utama saat ini:
        // periode, moda, sektor, komoditas,
        // provinsi, klasifikasi dan jarak.

        const data = statistikSmartTooltipWilayah(

            p.id,

            shown()

        );

        const limit = 5;

        const tags = data.komoditas

            .slice(0, limit)

            .map(nama => `

                <span class="pk-tooltip-tag">

                    ${esc(nama)}

                </span>

            `)

            .join('');

        const more =
            data.komoditas.length - limit;

        const html = `

            <div class="pk-tooltip-header">

                <div class="pk-tooltip-eyebrow">

                    ${ikonTooltip('wilayah', 12)}

                    Simpul konektivitas

                </div>

                <div class="pk-tooltip-title">

                    ${esc(p.nama || 'Wilayah')}

                </div>

                <div class="pk-tooltip-subtitle">

                    ${esc(p.provinsi || '')}

                </div>

            </div>

            <div class="pk-tooltip-body">

                <div class="pk-tooltip-stats">

                    <div class="pk-tooltip-stat out">

                        <strong>
                            ${fmt(data.keluar)}
                        </strong>

                        <span>
                            Hubungan keluar
                        </span>

                    </div>

                    <div class="pk-tooltip-stat in">

                        <strong>
                            ${fmt(data.masuk)}
                        </strong>

                        <span>
                            Hubungan masuk
                        </span>

                    </div>

                </div>

                <div class="pk-tooltip-info">

                    ${barisSmartTooltip(

                        'Total hubungan unik',

                        fmt(data.hubungan)

                    )}

                    ${barisSmartTooltip(

                        'Laporan unik',

                        fmt(data.laporan)

                    )}

                    ${barisSmartTooltip(

                        'Daerah terhubung',

                        fmt(data.pasangan)

                    )}

                    ${barisSmartTooltip(

                        'Moda',

                        data.moda.join(', ') ||
                        'Belum tersedia'

                    )}

                </div>

                <div class="pk-tooltip-section">

                    <div class="pk-tooltip-section-title">

                        Komoditas terkait

                    </div>

                    ${tags ? `

                        <div class="pk-tooltip-tags">
                            ${tags}
                        </div>

                    ` : `

                        <div class="pk-tooltip-muted">
                            Belum ada komoditas sesuai filter.
                        </div>

                    `}

                    ${more > 0 ? `

                        <div class="pk-tooltip-more">

                            +${more} komoditas lainnya

                        </div>

                    ` : ''}

                </div>

            </div>

            ${footerSmartTooltip(
                'Klik titik untuk eksplorasi wilayah.'
            )}

        `;

        tampilkanSmartTooltip(

            event,

            html,

            '#087f83'

        );

    }

    // ==========================================
    // EVENT TOOLTIP D3
    // ==========================================

    function pasangEventSmartTooltip(
        selection,
        renderer
    ) {

        selection

            .on(
                'pointerenter.iasTooltip',

                function (event, datum) {

                    try {

                        renderer(event, datum);

                    } catch (error) {

                        sembunyikanSmartTooltip();

                        console.warn(
                            '[IAS] Smart Tooltip:',
                            error
                        );

                    }

                }

            )

            .on(
                'pointermove.iasTooltip',

                function (event) {

                    if (event.buttons) {

                        sembunyikanSmartTooltip();

                        return;

                    }

                    posisiSmartTooltip(event);

                }

            )

            .on(
                'pointerleave.iasTooltip',

                sembunyikanSmartTooltip

            )

            .on(
                'pointerdown.iasTooltip',

                sembunyikanSmartTooltip

            )

            .on(
                'pointercancel.iasTooltip',

                sembunyikanSmartTooltip

            );

    }

    function sinkronSmartTooltip() {

        const garis = links.selectAll(
            'path.pk-line'
        );

        const marker = dots.selectAll(
            'circle.pk-point'
        );

        // Hapus tooltip native yang lama agar
        // tidak muncul dua tooltip sekaligus.
        // Elemen title dipertahankan karena
        // update() lama masih menulis isinya.

        garis.select('title').text('');

        marker.select('title').text('');

        garis.attr('aria-label', r =>

            (byId.get(r.asal)?.nama || 'Asal') +

            ' menuju ' +

            (byId.get(r.tujuan)?.nama || 'Tujuan') +

            ', ' +

            (r.moda || '')

        );

        marker.attr('aria-label', p =>

            p.nama || 'Wilayah'

        );

        pasangEventSmartTooltip(

            garis,

            tooltipGarisKonektivitas

        );

        pasangEventSmartTooltip(

            marker,

            tooltipMarkerWilayah

        );

    }

    // -----------------------------------------------------
    // PANAH ARAH GARIS (asal -> tujuan)
    // -----------------------------------------------------

    function titikPanah(r) {

        const a = byId.get(r.asal);
        const b = byId.get(r.tujuan);

        if (!a || !b) {
            return null;
        }

        const [x1, y1] = projection([a.lon, a.lat]);
        const [x2, y2] = projection([b.lon, b.lat]);

        const dx = x2 - x1;
        const dy = y2 - y1;

        const bendModa = { 1: 0.08, 2: 0.24, 3: -0.18, 4: -0.06 };
        const bend = bendModa[Number(r.id_moda)] ?? 0.18;

        // Titik kontrol sama dengan curvePath().
        const cx = (x1 + x2) / 2 - dy * bend;
        const cy = (y1 + y2) / 2 + dx * bend;

        const t = 0.55;
        const u = 1 - t;

        const x = u * u * x1 + 2 * u * t * cx + t * t * x2;
        const y = u * u * y1 + 2 * u * t * cy + t * t * y2;

        const tx = 2 * u * (cx - x1) + 2 * t * (x2 - cx);
        const ty = 2 * u * (cy - y1) + 2 * t * (y2 - cy);

        if (!Number.isFinite(x) || !Number.isFinite(y)) {
            return null;
        }

        return {
            x,
            y,
            sudut: Math.atan2(ty, tx) * 180 / Math.PI
        };

    }

    function sesuaikanPanah() {

        pkResizeJourneyArrows();

        root.selectAll('circle.pk-journey-transfer')
            .attr('r',2 / Math.max(1,currentZoom));

        arrowLayer.selectAll('path.pk-arrow')
            .attr('transform', d =>
                `translate(${d.x},${d.y}) ` +
                `rotate(${d.sudut}) ` +
                `scale(${1 / Math.max(1, currentZoom)})`
            );

    }

    function gambarPanah(rs, terkait, visualisasi) {

        const data = [];

        rs.forEach((r,index) => {

            const kunci = String(
                routeKeys.get(r) ??
                r.id_hubungan ??
                index
            );

            const p = pkIndependentArrowPoint(r);

            if (!p) {
                return;
            }

            data.push({
                kunci,
                r,
                ...p
            });

        });

        const panah = arrowLayer
            .selectAll('path.pk-arrow')
            .data(data, d => d.kunci);

        panah.exit().remove();

        panah.enter()
            .append('path')
            .attr('class', 'pk-arrow')
            .attr('d', PK_ARROW_SHAPE);

        arrowLayer.selectAll('path.pk-arrow')
            .data(data, d => d.kunci)
            .attr('fill', d =>
                warnaGarisVisual(d.r, visualisasi.mode)
            )
            .classed('pk-dimmed', d =>
                (selected !== null || selectedWilayah !== null)
                && !terkait(d.r)
            );

        sesuaikanPanah();

    }


    // IAS PK MULTIMODAL SEGMENTS V1

    function pkJourneyKey(r) {

        return JSON.stringify([
            r.id,
            r.asal,
            r.tujuan
        ]);

    }

    // IAS PK JOURNEY IDENTITY V4

    function pkUniqueConnections(rows) {

        const groups = new Map();

        for (const r of rows) {

            const key = pkJourneyKey(r);

            if (!groups.has(key)) {

                groups.set(key,r);

            } else if (

                Number(r.id_moda) === 1 &&
                Number(groups.get(key).id_moda) !== 1

            ) {

                // Prioritaskan moda darat sebagai
                // detail awal jika tersedia.

                groups.set(key,r);

            }

        }

        return [...groups.values()];

    }

    function pkConnectionModes(r) {

        // Gunakan seluruh data yang telah diizinkan
        // oleh backend, bukan hanya filter visual.

        const members = pkJourneyMembers(r,routes);

        const modes = new Map();

        for (const item of members) {

            const name = String(
                item.moda || ''
            ).trim();

            if (!name) continue;

            const key = item.id_moda != null
                ? String(item.id_moda)
                : name.toLowerCase();

            if (!modes.has(key)) {

                modes.set(key,item);

            }

        }

        return [...modes.values()]
            .sort((a,b) =>

                (Number(a.id_moda) || 99) -
                (Number(b.id_moda) || 99)

            );

    }

    function pkConnectionModeLabel(r) {

        const names = pkConnectionModes(r)
            .map(item => item.moda);

        if (names.length > 1) {

            return `Multimoda (${names.join(' + ')})`;

        }

        return names[0] || r.moda || '-';

    }

    function pkConnectionCount(rows) {

        return new Set(
            rows.map(pkJourneyKey)
        ).size;

    }

    function pkJourneyMembers(r, rows) {

        const key = pkJourneyKey(r);

        return rows.filter(item =>
            pkJourneyKey(item) === key
        );

    }

    function pkBuildJourney(members) {

        const modes = [...new Set(
            members.map(r => Number(r.id_moda))
        )];

        // Hanya kombinasi darat dengan satu moda utama.

        if (
            modes.length !== 2 ||
            !modes.includes(1)
        ) {
            return null;
        }

        const mainMode = modes.find(m => m !== 1);

        if (![2,3,4].includes(mainMode)) {
            return null;
        }

        const representative =
            members.find(r => r === selected)
            || members.find(r => Number(r.id_moda) === 1)
            || members[0];

        const origin = byId.get(representative.asal);
        const destination = byId.get(representative.tujuan);

        if (
            !pkSpatialValidPoint(origin) ||
            !pkSpatialValidPoint(destination)
        ) {
            return null;
        }

        const radius = pkSpatialRadiusKm() || 50;

        // Gunakan data backend asli, termasuk
        // status kelayakan dan verifikasi fasilitas.

        const eligible = pkFacilities.filter(f =>
            pkFacilityEligible(f, mainMode) && pkSpatialValidPoint(f)
        );

        const result = pkAnalyzeNearestFacilities(

            {
                moda: mainMode,
                asal: origin,
                tujuan: destination
            },

            eligible,
            pkFacilityDistanceKm,
            radius

        );

        // IAS V35: use only a screened pair from the current candidate set.
        const comparisonKey = pkCompareKey({key:pkJourneyKey(representative),radius,candidates:result.pairs});
        const best = pkCompareStates.get(comparisonKey)?.rows?.[0];
        const screened = best ? result.pairs.find(p => String(p.a.id) === String(best.aId) && String(p.b.id) === String(best.bId)) : null;
        const manual = pkSea52Choices.get(comparisonKey);
        const chosen = manual ? result.pairs.find(p => String(p.a.id) === manual.a && String(p.b.id) === manual.b) : null;
        const pair = chosen || screened || result.terbaik;
        const accessRow = chosen ? pkV58Summary({key:pkJourneyKey(representative),members,mainMode,radius,pair:chosen}).row : null;

        const journey = {

            key: pkJourneyKey(representative),
            representative,
            members,
            mainMode,
            origin,
            destination,
            radius,
            pair,
            candidates: result.pairs,
            seaManual: Boolean(chosen),
            seaAccessRow: accessRow || null,
            accessCompared: chosen ? Boolean(accessRow) : Boolean(screened),
            segments: []

        };

        if (!pair) {

            journey.status = 'FACILITY_PAIR_UNAVAILABLE';

            return journey;

        }

        journey.status = 'INDICATIVE';

        journey.segments = [

            {
                from: origin,
                to: pair.a,
                moda: 1,
                label: 'Akses darat keberangkatan'
            },

            {
                from: pair.a,
                to: pair.b,
                moda: mainMode,
                label: 'Perjalanan moda utama'
            },

            {
                from: pair.b,
                to: destination,
                moda: 1,
                label: 'Akses darat kedatangan'
            }

        ];

        return journey;

    }

    function pkBuildJourneys(rs) {

        const groups = new Map();

        for (const r of rs) {

            const key = pkJourneyKey(r);

            if (!groups.has(key)) {
                groups.set(key, []);
            }

            groups.get(key).push(r);

        }

        return [...groups.values()]
            .map(members => pkBuildJourney(members))
            .filter(Boolean);

    }

    function pkJourneyProjectedPoint(point) {

        return projection([
            Number(point.lon),
            Number(point.lat)
        ]);

    }

    // IAS PK MULTIMODAL CURVE V2

    function pkAssignJourneyLanes(segments) {

        const groups = new Map();

        for (const s of segments) {

            const from = JSON.stringify([
                Number(s.from.lon),
                Number(s.from.lat)
            ]);

            const to = JSON.stringify([
                Number(s.to.lon),
                Number(s.to.lat)
            ]);

            const endpoints = [from,to].sort();

            const key = JSON.stringify([

                endpoints,
                Number(s.moda)

            ]);

            s.laneDirection =
                from === endpoints[0] ? 1 : -1;

            if (!groups.has(key)) {

                groups.set(key,[]);

            }

            groups.get(key).push(s);

        }

        groups.forEach(items => {

            items.sort((a,b) =>
                String(a.key).localeCompare(
                    String(b.key)
                )
            );

            const count = items.length;

            items.forEach((s,index) => {

                s.lane =
                    index - (count - 1) / 2;

                s.laneSpacing = Math.min(

                    0.24,

                    1.2 / Math.max(1,count - 1)

                );

            });

        });

    }

    function pkJourneyCurve(segment) {

        const a = pkJourneyProjectedPoint(segment.from);
        const b = pkJourneyProjectedPoint(segment.to);

        const dx = b[0] - a[0];
        const dy = b[1] - a[1];

        const length = Math.hypot(dx,dy);

        const bend = segment.placeholder
            ? 0.12
            : segment.moda === 1
                ? 0.12
                : 0.18;

        const lane = Number(segment.lane) || 0;

        const laneSpacing =
            Number(segment.laneSpacing) || 0;

        const direction =
            Number(segment.laneDirection) || 1;

        const offset = length * (

            bend +
            lane * laneSpacing * direction

        );

        const nx = length > 0 ? -dy / length : 0;
        const ny = length > 0 ? dx / length : 0;

        const c = [

            (a[0] + b[0]) / 2 + nx * offset,

            (a[1] + b[1]) / 2 + ny * offset

        ];

        return {a,b,c,length};

    }

    function pkJourneySegmentPath(segment) {

        const {a,b,c} = pkJourneyCurve(segment);

        return `M${a[0]},${a[1]}Q${c[0]},${c[1]} ${b[0]},${b[1]}`;

    }

    function pkJourneyColor(segment,mode) {

        const colors = {

            1: '#e99740',
            2: '#1688dc',
            3: '#8b5cf6',
            4: '#159b68'

        };

        // Hormati mode warna status atau klasifikasi
        // apabila dipilih oleh pengguna.

        if (mode && mode !== 'moda') {

            const member = segment.journey.members.find(
                r => Number(r.id_moda) === segment.moda
            ) || segment.journey.representative;

            return warnaGarisVisual(member,mode);

        }

        return warnaModa[segment.moda]
            || colors[segment.moda]
            || '#64748b';

    }

    function pkResizeJourneyArrows() {

        const scale = 1 / Math.max(1,currentZoom);

        root.selectAll('path.pk-journey-arrow')
            .style('display', segment => {

                const curve = pkJourneyCurve(segment);

                return curve.length
                    * Math.max(1,currentZoom) < 18
                        ? 'none'
                        : null;

            })
            .attr('transform', segment => {

                const {a,b,c} = pkJourneyCurve(segment);

                const t = 0.5;
                const u = 1 - t;

                const x =
                    u * u * a[0]
                    + 2 * u * t * c[0]
                    + t * t * b[0];

                const y =
                    u * u * a[1]
                    + 2 * u * t * c[1]
                    + t * t * b[1];

                const dx =
                    2 * u * (c[0] - a[0])
                    + 2 * t * (b[0] - c[0]);

                const dy =
                    2 * u * (c[1] - a[1])
                    + 2 * t * (b[1] - c[1]);

                const angle =
                    Math.atan2(dy,dx) * 180 / Math.PI;

                return `translate(${x},${y}) rotate(${angle}) scale(${scale})`;

            });

    }

    function pkRenderJourneySegments(journeys,terkait,visualisasi) {

        let layer = root.select('.pk-journey-layer');

        if (layer.empty()) {

            layer = root.insert('g',() => arrowLayer.node())
                .attr('class','pk-journey-layer');

        }

        const replacements = new Set(
            journeys.flatMap(j => j.members)
        );

        // Sembunyikan garis moda asli yang telah digantikan.
        // Jangan menghapus datum atau mengubah statistik.

        links.selectAll('path.pk-line')
            .filter(r => replacements.has(r))
            .style('visibility','hidden')
            .style('pointer-events','none');

        const segments = journeys.flatMap(j => {

            if (!j.pair) {

                // Placeholder hubungan tanpa pasangan fasilitas.
                // Tidak diklaim sebagai lintasan perjalanan.

                return [{
                    from: j.origin,
                    to: j.destination,
                    moda: 0,
                    label: 'Pasangan fasilitas belum tersedia',
                    placeholder: true,
                    journey: j,
                    key: j.key + ':unresolved'
                }];

            }

            return j.segments.map((segment,index) => ({

                ...segment,

                journey: j,

                key: j.key + ':' + index

            }));

        });

        pkAssignJourneyLanes(segments);

        const segmentColor = segment =>
            segment.placeholder
                ? '#64748b'
                : pkJourneyColor(segment,visualisasi.mode);

        const isDimmed = segment =>
            (selected !== null || selectedWilayah !== null)
            && !segment.journey.members.some(terkait);

        const lines = layer.selectAll('path.pk-journey-segment')
            .data(segments,s => s.key)
            .join('path')
            .attr('class','pk-journey-segment')
            .attr('d',pkJourneySegmentPath)
            .attr('fill','none')
            .attr('stroke',segmentColor)
            .attr('stroke-width',s =>
                selected && s.journey.members.includes(selected)
                    ? 3
                    : 1.8
            )
            .attr('stroke-opacity',s =>
                isDimmed(s) ? 0.1 : 0.95
            )
            .attr('stroke-linecap','round')
            .attr('stroke-linejoin','round')
            .attr('stroke-dasharray',s =>
                s.placeholder ? '5 4' : null
            )
            .attr('vector-effect','non-scaling-stroke')
            .style('cursor','pointer')
            .style('pointer-events','stroke')
            .on('click',(event,s) => {

                event.stopPropagation();

                pilihRute(s.journey.representative);

            });

        lines.selectAll('title')
            .data(s => [s])
            .join('title')
            .text(s =>

                `${s.label}: ${s.from.nama} → ${s.to.nama}`

            );

        const arrows = segments.filter(s =>
            !s.placeholder &&
            pkFacilityDistanceKm(s.from,s.to) > 0
        );

        layer.selectAll('path.pk-journey-arrow')
            .data(arrows,s => s.key)
            .join('path')
            .attr('class','pk-journey-arrow')
            .attr('d',PK_ARROW_SHAPE)
            .attr('fill',segmentColor)
            .attr('stroke','#fff')
            .attr('stroke-width',1)
            .attr('stroke-linejoin','round')
            .attr('opacity',s =>
                isDimmed(s) ? 0.1 : 1
            )
            .style('pointer-events','none');

        // Titik transit tetap ditampilkan walaupun
        // layer fasilitas umum sedang disembunyikan.

        const transfers = journeys.flatMap(j =>

            j.pair ? [

                {
                    point:j.pair.a,
                    journey:j,
                    key:j.key + ':port-a'
                },

                {
                    point:j.pair.b,
                    journey:j,
                    key:j.key + ':port-b'
                }

            ] : []

        );

        layer.selectAll('circle.pk-journey-transfer')
            .data(transfers,d => d.key)
            .join('circle')
            .attr('class','pk-journey-transfer')
            .attr('cx',d =>
                pkJourneyProjectedPoint(d.point)[0]
            )
            .attr('cy',d =>
                pkJourneyProjectedPoint(d.point)[1]
            )
            .attr('r',2 / Math.max(1,currentZoom))
            .attr('fill',d =>
                warnaModa[d.journey.mainMode]
                || '#1688dc'
            )
            .attr('stroke','#ffffff')
            .attr('stroke-width',0.8)
            .attr('vector-effect','non-scaling-stroke')
            .attr('opacity',d =>

                (selected !== null || selectedWilayah !== null)
                && !d.journey.members.some(terkait)
                    ? 0.15
                    : 1

            )
            .style('pointer-events','none')
            .selectAll('title')
            .data(d => [d])
            .join('title')
            .text(d => d.point.nama);

        pkResizeJourneyArrows();

    }

    // IAS ACCESS SEGMENT V10A
    function pkAccessPayload(j,leg) {
        const road = j.members.find(m => Number(m.id_moda) === 1);
        const main = j.members.find(m => Number(m.id_moda) === j.mainMode);
        if (!road || !main || !j.pair) return null;
        const p = {id_hubungan:Number(road.id_hubungan), main_relation_id:Number(main.id_hubungan),
            facility_departure_id:Number(j.pair.a.id), facility_arrival_id:Number(j.pair.b.id),
            access_radius:Number(j.radius), access_segment:leg};
        return [p.id_hubungan,p.main_relation_id,p.facility_departure_id,p.facility_arrival_id].every(x => Number.isSafeInteger(x) && x > 0) ? p : null;
    }
    function pkAccessState() {
        return pkAccessState.results ?? (pkAccessState.results = new Map());
    }
    // IAS V58: shared, session-only access cache; retain the full validated POST payload.
    const pkV58Cache = new Map(), pkV58Pending = new Map();
    const pkV58Ttl = 15*60*1000, pkV58FailureTtl = 60*1000;
    let pkV58PauseUntil = 0;
    function pkV58Key(j,p) {
        if (!p || !j?.pair || !['first','last'].includes(p.access_segment)) return null;
        const f = p.access_segment==='first' ? j.pair.a : j.pair.b;
        // Opposite facility is irrelevant to this leg, but remains in the server payload.
        return JSON.stringify([j.key,p.id_hubungan,p.main_relation_id,p.access_radius,p.access_segment,Number(f.id),f.lat,f.lon]);
    }
    // IAS V59: identify the actual access facility and distinguish technical failures.
    function pkV59LegLabel(j,leg) {
        const f=leg==='first'?j.pair?.a:j.pair?.b;
        return (leg==='first'?'Darat keberangkatan':'Darat kedatangan')+(f?.nama?' - '+String(f.nama):'');
    }
    function pkV59Error(status,code) {
        if (code==='ROUTE_OR_ENDPOINT_NOT_FOUND') return 'Jalur akses darat belum ditemukan. Perlu verifikasi titik akses jalan. (HTTP '+status+': '+code+')';
        return 'Akses belum dapat dihitung. (HTTP '+status+': '+code+')';
    }
    function pkV58State(j,p) {
        const k=pkV58Key(j,p), entry=pkV58Cache.get(k);
        if (pkV58Pending.has(k)) return {busy:true,text:entry?.ok ? entry.text+' (memeriksa kembali...)' : 'Menghitung rute...'};
        if (!entry) return null;
        if (entry.until>Date.now()) return entry.reused && entry.ok ? {...entry,text:entry.text+' (cache sesi)'} : entry;
        return {text:entry.ok ? entry.text+' (hasil sebelumnya; periksa kembali)' : entry.text+' (dapat diperiksa kembali)'};
    }
    async function pkV58Request(j,p,onRequest=()=>{}) {
        const k=pkV58Key(j,p);
        if (!k) return {text:'Identitas akses belum tersedia.'};
        const old=pkV58Cache.get(k);
        if (old?.until>Date.now() && old.ok) { old.reused=true; return old; }
        if (pkV58Pending.has(k)) return pkV58Pending.get(k);
        if (old?.until>Date.now()) return old;
        const saveError=(text,until)=>{
            const result={ok:false,passed:false,text:old?.ok ? old.text+' (hasil sebelumnya; '+text+')' : text,until};
            pkV58Cache.set(k,result); return result;
        };
        if (Date.now()<pkV58PauseUntil) return saveError('Routing dibatasi sementara (429). Coba kembali setelah jeda.',pkV58PauseUntil);
        const work=(async()=>{
            try {
                onRequest();
                const response=await fetch(@json(route('peta.geospasial.routing')),{
                    method:'POST',credentials:'same-origin',headers:{'Content-Type':'application/json','Accept':'application/json','X-CSRF-TOKEN':@json(csrf_token())},body:JSON.stringify(p)
                });
                if (response.status===429) {
                    const h=response.headers.get('Retry-After');
                    const delay=h && /^\d+$/.test(h) ? Number(h)*1000 : h ? Date.parse(h)-Date.now() : 0;
                    pkV58PauseUntil=Math.max(pkV58PauseUntil,Date.now()+Math.max(pkV58FailureTtl,Number.isFinite(delay)?delay:0));
                    return saveError('Routing dibatasi sementara (429). Coba kembali setelah jeda.',pkV58PauseUntil);
                }
                const d=await response.json(), km=Number(d.distance_km), q=d.quality||{};
                if (!response.ok || d.status!=='success' || d.distance_km==null || !Number.isFinite(km) || km<0) {
                    return saveError(pkV59Error(response.status,d.code||'ROUTING_ERROR'),Date.now()+pkV58FailureTtl);
                }
                const minutes=d.duration_seconds==null?NaN:Number(d.duration_seconds)/60;
                const passed=q.requires_review===false;
                const text=km.toLocaleString('id-ID',{maximumFractionDigits:3})+' km'+(Number.isFinite(minutes)?' | '+minutes.toLocaleString('id-ID',{maximumFractionDigits:2})+' menit':'')+'. '+(passed?'Lolos screening.':'Perlu evaluasi.');
                const result={ok:true,passed,km,minutes:Number.isFinite(minutes)&&minutes>=0?minutes:null,text,until:Date.now()+pkV58Ttl};
                pkV58Cache.set(k,result); return result;
            } catch (_) { return saveError('Permintaan routing gagal; akses belum terverifikasi.',Date.now()+pkV58FailureTtl); }
        })();
        pkV58Pending.set(k,work);
        try { return await work; } finally { pkV58Pending.delete(k); }
    }
    function pkV58Summary(j) {
        if (!j?.pair) return {};
        const states=['first','last'].map(leg=>pkV58State(j,pkAccessPayload(j,leg)));
        const passed=states.filter(s=>s?.passed===true).length;
        const total=states.reduce((n,s)=>n+(s?.passed===true?s.km:0),0);
        return {busy:states.some(s=>s?.busy),...(passed===2?{row:{aId:j.pair.a.id,bId:j.pair.b.id,km:total}}:{}),text:passed===2?'Total akses ORS: '+pkSpatialDistance(total)+'; dua akses lolos screening.':'Akses lolos screening: '+passed+'/2. Total akses ORS belum tersedia.',results:states.map((s,i)=>pkV59LegLabel(j,i===0?'first':'last')+': '+(s?.text||'Belum dihitung.'))};
    }
    // IAS V34: bounded, user-triggered access comparison.
    const pkCompareStates = new Map();
    // IAS V52: session-only user selection, scoped to eligible candidate set.
    const pkSea52Choices = new Map(), pkSea52Access = new Map(), pkSea52Refs = new Map();
    function pkSea52PairKey(key,pair) {
        return JSON.stringify([key,String(pair.a.id),String(pair.b.id)]);
    }
    function pkCompareKey(j) {
        return JSON.stringify([j.key,j.radius,j.candidates.map(p=>[p.a.id,p.b.id])]);
    }
    function pkCompareHtml(j) {
        const state = pkCompareStates.get(pkCompareKey(j));
        const rows = state?.rows || [];
        return `<div><button type="button" class="pk-journey-mode-button" data-pk-compare="1" ${!pkRoutingEnabled || state?.busy ? 'disabled' : ''}>Bandingkan akses jalan (maks. 6)</button><small>${esc((j.seaManual && rows.length ? 'Hasil perbandingan sebelumnya (bukan screening pasangan pilihan pengguna). ' : '')+(state?.text || 'Bandingkan kandidat berdasarkan total jarak akses darat, bukan jarak garis lurus.'))}</small>${rows.map((r,i)=>`<small>${i+1}. ${esc(r.a)} &rarr; ${esc(r.b)}: ${esc(r.km.toLocaleString('id-ID',{maximumFractionDigits:2}))} km</small>`).join('')}<small>${j.seaManual ? "Alternatif trayek pilihan pengguna dipertahankan." : j.accessCompared ? "Pasangan akses terpendek diterapkan pada peta (jarak ORS)." : "Pasangan peta masih berdasarkan jarak geografis."} Layanan moda utama belum diverifikasi.</small></div>`;
    }
    let pkCompareBusy = false;
    document.addEventListener('click', async event => {
        const btn = event.target.closest('#pk-interactive-card [data-pk-compare], #pk-detail [data-pk-compare]');
        if (!btn || btn.disabled || pkCompareBusy || !selected || !pkRoutingEnabled) return;
        event.preventDefault(); event.stopPropagation();
        const j = pkBuildJourney(pkJourneyMembers(selected,shown()));
        if (!j?.pair || !j.candidates.length) return;
        const key = pkCompareKey(j);
        const refresh = () => {
            if (!selected) return;
            const current = pkBuildJourney(pkJourneyMembers(selected,shown()));
            if (!current?.pair || pkCompareKey(current) !== key) return;
            const panel = select('pk-detail').querySelector('[data-pk-access-panel]');
            if (panel) panel.innerHTML = pkAccessHtml(current);
            iasInteractiveCard?.schedule();
        };
        pkCompareBusy = true;
        pkCompareStates.set(key,{busy:true,text:'Membandingkan akses jalan...'});
        const legs = new Map();
        let requests = 0;
        try {
            refresh();
            for (const pair of j.candidates) {
                for (const leg of ['first','last']) {
                    const id = leg + ':' + (leg === 'first' ? pair.a.id : pair.b.id);
                    if (legs.has(id)) continue;
                    const p = pkAccessPayload({...j,pair},leg);
                    legs.set(id,null);
                    if (!p) continue;
                    const result = await pkV58Request({...j,pair},p,()=>{requests++;});
                    if (result.passed===true) legs.set(id,result.km);
                }
            }
            const rows = j.candidates.flatMap(pair=>{
                const a = legs.get('first:'+pair.a.id), b = legs.get('last:'+pair.b.id);
                return a == null || b == null ? [] : [{a:pair.a.nama,b:pair.b.nama,aId:pair.a.id,bId:pair.b.id,km:a+b}];
            }).sort((a,b)=>a.km-b.km);
            pkCompareStates.set(key,{rows,text:rows.length ? `Kandidat akses terpendek dari ${rows.length} pasangan yang lolos screening (${j.candidates.length} kombinasi disaring; ${requests} permintaan routing).` : 'Tidak ada pasangan dengan dua akses jalan yang lolos screening.'});
        } finally {
            pkCompareBusy = false;
            if (pkCompareStates.get(key)?.busy) pkCompareStates.set(key,{text:'Perbandingan tidak selesai.'});
            if (selected) {
                const current = pkBuildJourney(pkJourneyMembers(selected,shown()));
                if (current?.pair && pkCompareKey(current) === key) {
                    update();
                }
            }
            refresh();
        }
    },true);
    // IAS V37: reference-only ferry connectivity screening.
    // IAS V63: air references only, no automatic selection.
    const pkAir63Data = new Map();
    let pkAir63Promise;
    function pkAir63Match(f,x) {
        return !!(f && x && Number(f.id_moda)===3 && f.layak_rekomendasi===true && !f.perlu_verifikasi && !f.is_osm && String(f.id)===String(x.id) && String(f.id_kab_kota)===String(x.kab) && pkFerry37Name(f.nama)===pkFerry37Name(x.nama) && f.sumber===x.sumber && Math.abs(Number(f.lat)-x.lat)<0.001 && Math.abs(Number(f.lon)-x.lon)<0.001);
    }
    function pkAir63Hits(pair,data) {
        return data.routes.filter(r=>(pkAir63Match(pair.a,r.origin_facility)&&pkAir63Match(pair.b,r.destination_facility))||(pkAir63Match(pair.b,r.origin_facility)&&pkAir63Match(pair.a,r.destination_facility)));
    }
    function pkAir63Key(j) { return JSON.stringify([pkCompareKey(j),j.pair.a.id,j.pair.b.id]); }
    function pkAir63Html(j) {
        if(Number(j?.mainMode)!==3 || !j.pair) return '';
        const state=pkAir63Data.get(pkAir63Key(j));
        return `<div class="pk-journey-card"><b>Referensi penerbangan TA 2026</b><button type="button" class="pk-journey-mode-button" data-pk-air63="1" ${state?.busy?'disabled':''}>Cek referensi penerbangan</button><div data-pk-air63-out>${state?.html||'<small>Periksa rute penumpang dan kargo.</small>'}</div><small>Pencocokan nama indikatif; jadwal, kapasitas aktual dan perubahan SK belum diverifikasi. Tidak mengubah pasangan peta.</small><details><summary>Kesesuaian layanan dan komoditas</summary><small>Penumpang: bukan bukti kelayakan kargo. Kargo: periksa jenis barang, kapasitas, dan jadwal. Pilihan bandara/stasiun tidak berubah otomatis.</small></details></div>`;
    }
    document.addEventListener('click',async event=>{
        const btn=event.target.closest('#pk-interactive-card [data-pk-air63], #pk-detail [data-pk-air63]');
        if(!btn || btn.disabled || !selected) return;
        event.preventDefault();event.stopPropagation();
        const j=pkBuildJourney(pkJourneyMembers(selected,shown()));
        if(Number(j?.mainMode)!==3 || !j.pair) return;
        const key=pkAir63Key(j),out=btn.parentElement.querySelector('[data-pk-air63-out]');
        if(pkAir63Data.get(key)?.busy) return;
        btn.disabled=true;pkAir63Data.set(key,{busy:true,html:'<small>Memeriksa...</small>'});if(out)out.textContent='Memeriksa...';
        try {
            pkAir63Promise ??= fetch(@json(asset('data/referensi-penerbangan/referensi-penerbangan-2026.json')),{credentials:'same-origin'}).then(async r=>{if(!r.ok)throw new Error('Data tidak tersedia');const d=await r.json();if(d.year!==2026||d.routes?.length!==309)throw new Error('Format tidak sesuai');return d;});
            const d=await pkAir63Promise;
            const describe=r=>`${r.origin} - ${r.destination} (PP) | ${r.service} | target minimal ${r.frequency}/minggu | target ${r.target} ${r.service==='penumpang'?'penumpang':'kg'}/minggu | ${r.source}, hal. ${r.page}`;
            const hits=pkAir63Hits(j.pair,d);
            const alternatives=pkV65Alternatives(j,d,pkAir63Hits);
            const html=(hits.length?hits.map(r=>`<small>${esc(describe(r))}</small>`).join(''):'<small>Belum ditemukan kecocokan pada pasangan ini; bukan bukti tidak ada penerbangan.</small>')+pkV65AlternativeHtml(alternatives,describe);
            pkAir63Data.set(key,{html});
        }catch(e){pkAir63Promise=undefined;pkAir63Data.set(key,{html:'<small>Referensi belum dapat diperiksa.</small>'});}
        finally{btn.disabled=false;if(out)out.innerHTML=pkAir63Data.get(key).html;if(selected){const current=pkBuildJourney(pkJourneyMembers(selected,shown()));if(current?.pair&&Number(current.mainMode)===3&&pkAir63Key(current)===key){update();iasInteractiveCard?.schedule();}}}
    },true);
    // IAS V64: rail references only, no automatic selection.
    const pkRail64Data = new Map();
    let pkRail64Promise;
    function pkRail64Match(f,x) {
        return !!(f && x && Number(f.id_moda)===4 && f.layak_rekomendasi===true && !f.perlu_verifikasi && !f.is_osm && String(f.id)===String(x.id) && String(f.id_kab_kota)===String(x.kab) && pkFerry37Name(f.nama)===pkFerry37Name(x.nama) && f.sumber===x.sumber && Math.abs(Number(f.lat)-x.lat)<0.001 && Math.abs(Number(f.lon)-x.lon)<0.001);
    }
    function pkRail64Hits(pair,data) {
        return data.routes.filter(r=>(pkRail64Match(pair.a,r.origin_facility)&&pkRail64Match(pair.b,r.destination_facility))||(pkRail64Match(pair.b,r.origin_facility)&&pkRail64Match(pair.a,r.destination_facility)));
    }
    function pkRail64Key(j) { return JSON.stringify([pkCompareKey(j),j.pair.a.id,j.pair.b.id]); }
    function pkRail64Html(j) {
        if(Number(j?.mainMode)!==4 || !j.pair) return '';
        const state=pkRail64Data.get(pkRail64Key(j));
        return `<div class="pk-journey-card"><b>Referensi KA perintis - KM 6/2025</b><button type="button" class="pk-journey-mode-button" data-pk-rail64="1" ${state?.busy?'disabled':''}>Cek referensi kereta api</button><div data-pk-rail64-out>${state?.html||'<small>Periksa lintas dan tarif penumpang.</small>'}</div><small>Pencocokan nama indikatif; tarif menurut SK 2025, bukan verifikasi tarif atau jadwal aktual. Tidak membuktikan kelayakan angkutan barang. Tidak mengubah pasangan peta.</small><details><summary>Kesesuaian layanan dan komoditas</summary><small>Tarif penumpang bukan tarif barang. Periksa stasiun pelayanan, jadwal dan fasilitas bongkar muat. Pilihan bandara/stasiun tidak berubah otomatis.</small></details></div>`;
    }
    document.addEventListener('click',async event=>{
        const btn=event.target.closest('#pk-interactive-card [data-pk-rail64], #pk-detail [data-pk-rail64]');
        if(!btn || btn.disabled || !selected) return;
        event.preventDefault();event.stopPropagation();
        const j=pkBuildJourney(pkJourneyMembers(selected,shown()));
        if(Number(j?.mainMode)!==4 || !j.pair) return;
        const key=pkRail64Key(j),out=btn.parentElement.querySelector('[data-pk-rail64-out]');
        if(pkRail64Data.get(key)?.busy) return;
        btn.disabled=true;pkRail64Data.set(key,{busy:true,html:'<small>Memeriksa...</small>'});if(out)out.textContent='Memeriksa...';
        try {
            pkRail64Promise ??= fetch(@json(asset('data/referensi-perkeretaapian/referensi-ka-perintis-2025.json')),{credentials:'same-origin'}).then(async r=>{if(!r.ok)throw new Error('Data tidak tersedia');const d=await r.json();if(d.year!==2025||d.routes?.length!==14)throw new Error('Format tidak sesuai');return d;});
            const d=await pkRail64Promise;
            const describe=r=>`${r.service} | ${r.stops.join(' - ')} | ${r.distance_km.toLocaleString('id-ID')} km | Rp${r.tariff_rp.toLocaleString('id-ID')}/orang${r.note?' | '+r.note:''} | KM 6/2025, hal. 4`;
            const hits=pkRail64Hits(j.pair,d);
            const alternatives=pkV65Alternatives(j,d,pkRail64Hits);
            const html=(hits.length?hits.map(r=>`<small>${esc(describe(r))}</small>`).join(''):'<small>Belum ditemukan kecocokan pada pasangan ini; bukan bukti tidak ada layanan kereta api.</small>')+pkV65AlternativeHtml(alternatives,describe);
            pkRail64Data.set(key,{html});
        }catch(e){pkRail64Promise=undefined;pkRail64Data.set(key,{html:'<small>Referensi belum dapat diperiksa.</small>'});}
        finally{btn.disabled=false;if(out)out.innerHTML=pkRail64Data.get(key).html;if(selected){const current=pkBuildJourney(pkJourneyMembers(selected,shown()));if(current?.pair&&Number(current.mainMode)===4&&pkRail64Key(current)===key){update();iasInteractiveCard?.schedule();}}}
    },true);
    // IAS V65: reference alternatives remain informational and ranked by geographic access only.
    function pkV65Alternatives(j,data,find) {
        return (j.candidates||[]).filter(p=>String(p.a.id)!==String(j.pair.a.id)||String(p.b.id)!==String(j.pair.b.id))
            .map(p=>({p,hits:find(p,data)})).filter(x=>x.hits.length)
            .sort((a,b)=>Number(a.p.total)-Number(b.p.total)).slice(0,3);
    }
    function pkV65AlternativeHtml(items,describe) {
        if(!items.length) return '';
        return `<details><summary>Alternatif pasangan (${items.length})</summary><small>Urutan berdasarkan akses geografis, bukan kelayakan layanan.</small>${items.map(({p,hits})=>`<div class="pk-journey-card"><b>${esc(p.a.nama)} &rarr; ${esc(p.b.nama)}</b><small>Akses geografis: ${esc(pkSpatialDistance(p.total))}</small>${hits.map(r=>`<small>${esc(describe(r))}</small>`).join('')}</div>`).join('')}</details>`;
    }
    function pkFerry37Name(s) {
        return String(s ?? '').toLowerCase().replace(/^\s*pelabuhan\s+(?:penyeberangan\s+|ferry\s+)?/, '').replace(/[^a-z0-9]/g,'');
    }
    function pkFerry37Match(f, features) {
        const name = pkFerry37Name(f.nama);
        if (!name) return null;
        const matches = features.filter(p => {
            if (pkFerry37Name(p.namobj) !== name || p.lat == null || p.lon == null) return false;
            const point = {lat:Number(p.lat),lon:Number(p.lon)};
            return pkSpatialValidPoint(point) && pkFacilityDistanceKm(f,point) <= 2;
        });
        return matches.length === 1 ? name : null;
    }
    function pkFerry37Result(j, big, ports, asdp) {
        const a = j.pair.a, b = j.pair.b;
        const same = (f,id,name) => id != null && String(f.id) === String(id) && pkFerry37Name(f.nama) !== '' && pkFerry37Name(f.nama) === pkFerry37Name(name);
        const listed = asdp.routes.some(r => (same(a,r.id_asal,r.asal) && same(b,r.id_tujuan,r.tujuan)) || (same(b,r.id_asal,r.asal) && same(a,r.id_tujuan,r.tujuan)));
        const features = ports.features.map(f => f.properties || {});
        const start = pkFerry37Match(a,features), end = pkFerry37Match(b,features);
        const graph = new Map();
        const add = (x,y) => { if (!graph.has(x)) graph.set(x,new Set()); graph.get(x).add(y); };
        for (const e of big.edges) {
            const x=pkFerry37Name(e.asal), y=pkFerry37Name(e.tujuan);
            if (x && y && x !== y) add(x,y);
        }
        if (listed || (start && end && graph.get(start)?.has(end))) return 'Lintasan langsung tercatat dalam referensi '+(listed?'ASDP':'BIG')+'. Arah layanan, jadwal dan status operasional belum diverifikasi.';
        if (start && end && start !== end) {
            const queue=[[start,0]], seen=new Set([start]);
            for (let i=0;i<queue.length;i++) {
                const [node,hops]=queue[i];
                if (node===end) return 'Jaringan BIG mencatat hubungan tidak langsung ('+hops+' lintasan). Perpindahan dan layanan aktual belum diverifikasi.';
                for (const next of graph.get(node)||[]) if (!seen.has(next)) { seen.add(next); queue.push([next,hops+1]); }
            }
        }
        return 'Belum ditemukan kecocokan dalam referensi penyeberangan BIG/ASDP. Tidak berarti layanan pelayaran tidak tersedia.';
    }
    // IAS V38: session-only screening state, isolated by journey and facility pair.
    const pkFerry38States = new Map();
    function pkFerry38Key(j) {
        return JSON.stringify([j.key,j.mainMode,j.pair?.a.id,j.pair?.b.id]);
    }
    function pkJourney38Status(j) {
        if (!j?.pair) return '';
        return '<small><b>Status analisis:</b> ' +
            (j.seaManual ? (j.accessCompared ? 'Alternatif trayek pilihan pengguna; akses darat tersaring ORS.' : 'Alternatif trayek pilihan pengguna; akses darat belum lolos screening.') : j.accessCompared ? 'Akses darat tersaring ORS.' : 'Kandidat spasial; ORS belum diterapkan.') +
            ' Layanan operasional belum terverifikasi.</small>';
    }
    function pkFerry37Html(j) {
        if (Number(j.mainMode)!==2) return '<small>Referensi jaringan moda utama belum tersedia untuk validasi hubungan ini.</small>';
        if (!j.pair) return '';
        const state = pkFerry38States.get(pkFerry38Key(j));
        const refs = pkSea52Refs.get(pkCompareKey(j));
        const data = refs?.perintis;
        // IAS V53A: explicitly resolve vessel assignments by route code.
        const ships = refs?.perintisShips;
        const vesselByCode = new Map((ships?.year===2026 && Array.isArray(ships.assignments) ? ships.assignments : []).map(x=>[x.code,x]));
        const describe = hit => pkPerintis51Describe(hit,vesselByCode.get(hit.code));
        const valid = data?.year === 2026 && data.routes?.length === 107;
        const hits = valid ? pkPerintis51Find(j.pair,data) : [];
        const alternatives = valid ? pkSea52Alternatives(j,data) : [];
        const summary = refs ? 'BIG/ASDP: ' + pkFerry37Result(j,refs.big,refs.ports,refs.asdp) : state?.text || 'Hubungan moda utama belum diverifikasi.';
        const pairAccess = pkSea52Access.get(pkSea52PairKey(pkCompareKey(j),j.pair));
        const access = {...pkV58Summary(j),busy:!!pairAccess?.busy || pkV58Summary(j).busy};
        // IAS V57: presentation only.
        const section = (label,body,expanded=false) => `<details ${expanded?'open':''} style="border:1px solid #94a3b855;border-radius:8px;padding:8px;margin-top:6px;min-width:0"><summary style="cursor:pointer;font-weight:600;overflow-wrap:anywhere">${esc(label)}</summary><div style="display:grid;gap:6px;margin-top:8px;overflow-wrap:anywhere">${body}</div></details>`;
        const perintis = valid ? section('Perintis 2026 - '+hits.length+' trayek ditemukan',hits.length ? hits.slice(0,3).map(h=>`<div class="pk-journey-card"><small>${esc(describe(h))}</small></div>`).join('') : '<small>Belum ditemukan kecocokan untuk pasangan ini.</small>',true) : section('Perintis 2026','<small>Referensi belum tersedia atau belum diperiksa.</small>');
        const options = alternatives.map(({pair,hit})=>`<div class="pk-journey-card"><b>${esc(pair.a.nama)} &rarr; ${esc(pair.b.nama)}</b><small>${esc(describe(hit))}</small><small>Akses geografis: ${esc(pkSpatialDistance(pair.total))}</small><small>Dasar alternatif: kecocokan trayek perintis 2026; prioritas titik singgah lebih sedikit, lalu akses geografis lebih pendek. Muatan belum diverifikasi.</small><button type="button" class="pk-journey-mode-button" data-pk-sea52="${esc(String(pair.a.id)+':'+String(pair.b.id))}" ${access?.busy ? 'disabled' : ''}>Gunakan pasangan ini</button></div>`).join('');
        return `<div style="display:grid;gap:8px;min-width:0;overflow-wrap:anywhere"><button type="button" class="pk-journey-mode-button" data-pk-ferry37="1" ${state?.busy ? 'disabled' : ''}>Cek referensi lintasan laut</button>
            <small data-pk-ferry37-result>${esc(refs ? (state?.busy ? 'Memeriksa referensi...' : 'Referensi tersedia; lihat rincian di bawah.') : summary)}</small>
            ${options ? section('Alternatif perintis - '+alternatives.length,options,true) : ''}
            ${refs ? section('Kesesuaian layanan dan komoditas','<small>Perintis: periksa jenis muatan, kapasitas dan jadwal kapal. Rede: referensi pengumpan, bukan jaminan angkutan langsung. BIG/ASDP: periksa layanan penyeberangan dan ketentuan kendaraan. Tol Laut 2025: referensi historis angkutan barang. Angkutan khusus ternak 2025: referensi historis khusus ternak, bukan alternatif umum untuk komoditas lain. Belum ada penilaian kelayakan muatan otomatis.</small>') : ''}
            ${refs ? section('Referensi jaringan 2026 / BIG-ASDP',perintis+section('BIG / ASDP',`<small>${esc(summary)}</small>`)+section('Rede Transport 2026',pkRede54Html(j,refs.rede)))+section('Referensi historis 2025',section('Tol Laut 2025',pkTol55Html(j,refs.tol55))+section('Angkutan Khusus Ternak 2025',pkTernak56Html(j,refs.ternak56))) : ''}
            ${j.seaManual ? `<div style="display:flex;flex-wrap:wrap;gap:8px;align-items:center"><button type="button" class="pk-journey-mode-button" data-pk-sea52="reset">Kembali ke rekomendasi otomatis</button><button type="button" class="pk-journey-mode-button" data-pk-sea52="retry" ${access?.busy || !pkRoutingEnabled ? 'disabled' : ''}>Periksa akses ORS</button></div>${section('Screening akses darat ORS',`<small>${esc(access?.text || 'Akses darat belum dihitung.')}</small>${(access?.results || []).map(t=>`<small>${esc(t)}</small>`).join('')}`,true)}` : ''}
            ${valid ? '<small>Sumber trayek: KP-DJPL 618/2025; penempatan kapal: KP-DJPL 619/2025. Pencocokan indikatif; layanan dan kapasitas belum terverifikasi.</small>' : ''}</div>`;
    }
    // IAS V51: national pioneer shipping reference, indicative matching only.
    function pkPerintis51Match(f, stop) {
        const x = stop?.facility;
        if (!f || !x || Number(f.id_moda) !== 2 || f.layak_rekomendasi !== true || f.perlu_verifikasi || f.is_osm) return false;
        return String(f.id) === String(x.id) && String(f.id_kab_kota) === String(x.kab) &&
            pkFerry37Name(f.nama) === pkFerry37Name(x.nama) && f.sumber === x.sumber &&
            Number.isFinite(Number(f.lat)) && Number.isFinite(Number(f.lon)) &&
            Math.abs(Number(f.lat) - x.lat) < 0.001 && Math.abs(Number(f.lon) - x.lon) < 0.001;
    }
    function pkPerintis51Find(pair, data) {
        if (!pair?.a || !pair?.b || String(pair.a.id) === String(pair.b.id) || !Array.isArray(data?.routes)) return [];
        const hits=[];
        for (const r of data.routes) {
            if (r.distance_check !== 'PASS' || !Array.isArray(r.stops) || !Array.isArray(r.legs_nm) || r.legs_nm.length !== r.stops.length-1) continue;
            let best=null;
            for (let a=0;a<r.stops.length-1;a++) {
                if (!pkPerintis51Match(pair.a,r.stops[a])) continue;
                let nm=0;
                for (let b=a+1;b<r.stops.length;b++) {
                    const leg=Number(r.legs_nm[b-1]);
                    if (!Number.isFinite(leg)||leg<=0) break;
                    nm+=leg;
                    if (!pkPerintis51Match(pair.b,r.stops[b])) continue;
                    const straight=pkFacilityDistanceKm(pair.a,pair.b);
                    if (!Number.isFinite(straight) || straight > nm*1.852*1.15+20) continue;
                    const hit={code:r.code,page:r.page,base:r.base,nm,intermediate:b-a-1,stops:r.stops.slice(a,b+1).map(s=>s.nama)};
                    if (!best || hit.intermediate<best.intermediate || (hit.intermediate===best.intermediate && hit.nm<best.nm)) best=hit;
                }
            }
            if (best) hits.push(best);
        }
        return hits.sort((a,b)=>a.intermediate-b.intermediate || a.nm-b.nm || a.code.localeCompare(b.code));
    }
    // IAS V53: vessel assignment is descriptive reference data, not cargo capacity.
    function pkPerintis51Describe(hit, assignment) {
        const distance=hit.nm.toLocaleString('id-ID',{maximumFractionDigits:2});
        const via=hit.intermediate===0?'segmen langsung tercantum':`satu trayek melalui ${hit.intermediate} pelabuhan singgah`;
        const validAssignment=assignment && assignment.code===hit.code && typeof assignment.ship_name==='string' && assignment.ship_name.trim() && typeof assignment.vessel_size==='string' && assignment.vessel_size.trim() && ['PENUGASAN_PELNI','PENYEDIA_JASA_LAINNYA'].includes(assignment.scheme);
        const vessel=validAssignment?`; kapal ${assignment.ship_name} (${assignment.scheme==='PENUGASAN_PELNI'?'penugasan PT PELNI':'penyedia jasa lainnya'}; ${assignment.vessel_size})`:'; penempatan kapal belum tersedia';
        return `${hit.code} (${via}; ${distance} NM menurut SK; hal. ${hit.page}${vessel})`;
    }
    function pkPerintis51Text(j,data,ships) {
        if (!data || data.year!==2026 || !Array.isArray(data.routes) || data.routes.length!==107) return 'Perintis 2026: referensi belum dapat diperiksa.';
        const vesselByCode=new Map((Array.isArray(ships?.assignments)?ships.assignments:[]).map(x=>[x.code,x]));
        const hits=pkPerintis51Find(j.pair,data);
        const alternatives=[];
        if (!hits.length && Array.isArray(j.candidates)) {
            for (const pair of j.candidates.slice(0,9)) {
                if (String(pair.a.id)===String(j.pair.a.id)&&String(pair.b.id)===String(j.pair.b.id)) continue;
                const found=pkPerintis51Find(pair,data);
                if(found.length) alternatives.push({pair,hit:found[0]});
            }
            alternatives.sort((a,b)=>a.hit.intermediate-b.hit.intermediate || Number(a.pair.total)-Number(b.pair.total) || a.hit.nm-b.hit.nm);
        }
        let text=hits.length?'Perintis 2026: '+hits.slice(0,3).map(h=>pkPerintis51Describe(h,vesselByCode.get(h.code))).join('; ')+'.':'Perintis 2026: belum ditemukan kecocokan untuk pasangan ini.';
        if(alternatives.length) text+=' Alternatif spasial dalam radius: '+alternatives.slice(0,3).map(x=>`${x.pair.a.nama} \u2192 ${x.pair.b.nama}: ${pkPerintis51Describe(x.hit,vesselByCode.get(x.hit.code))}`).join('; ')+'. Pasangan peta tidak diubah.';
        return text+' Sumber trayek: KP-DJPL 618/2025; penempatan kapal: KP-DJPL 619/2025 (tahun anggaran 2026). Data kapal merupakan penempatan dalam SK; jadwal dan layanan aktual belum diverifikasi. GT/DWT mengikuti ukuran/tipe pada dokumen dan bukan konversi tonase komoditas.';
    }
    function pkSea52Alternatives(j,data) {
        return j.candidates.slice(0,9).flatMap(pair=>{
            if (String(pair.a.id)===String(j.pair.a.id) && String(pair.b.id)===String(j.pair.b.id)) return [];
            const hit=pkPerintis51Find(pair,data)[0];
            return hit ? [{pair,hit}] : [];
        }).sort((a,b)=>a.hit.intermediate-b.hit.intermediate || a.pair.total-b.pair.total || a.hit.nm-b.hit.nm).slice(0,3);
    }
    document.addEventListener('click',async event=>{
        const btn=event.target.closest('#pk-interactive-card [data-pk-sea52], #pk-detail [data-pk-sea52]');
        if (!btn || btn.disabled || !selected) return;
        event.preventDefault(); event.stopPropagation();
        let j=pkBuildJourney(pkJourneyMembers(selected,shown()));
        if (!j?.pair || Number(j.mainMode)!==2) return;
        const key=pkCompareKey(j), action=btn.dataset.pkSea52;
        const refresh=()=>{
            if (!selected) return;
            const current=pkBuildJourney(pkJourneyMembers(selected,shown()));
            if (current?.pair && pkCompareKey(current)===key) { update(); iasInteractiveCard?.schedule(); }
        };
        if (action==='reset') { pkSea52Choices.delete(key); refresh(); return; }
        if (action!=='retry') {
            const data=pkSea52Refs.get(key)?.perintis;
            if (data?.year!==2026 || data.routes?.length!==107) return;
            const choice=pkSea52Alternatives(j,data).find(x=>String(x.pair.a.id)+':'+String(x.pair.b.id)===action);
            if (!choice) return;
            pkSea52Choices.set(key,{a:String(choice.pair.a.id),b:String(choice.pair.b.id)});
            j=pkBuildJourney(pkJourneyMembers(selected,shown()));
        }
        if (!j?.seaManual) return;
        const pairKey=pkSea52PairKey(key,j.pair);
        if (pkSea52Access.get(pairKey)?.busy) return;
        if (!pkRoutingEnabled) { pkSea52Access.set(pairKey,{text:'Routing ORS tidak aktif.'}); refresh(); return; }
        pkSea52Access.set(pairKey,{busy:true,text:'Menghitung dua akses darat...'});
        refresh();
        // IAS V58: share per-leg results with comparison and the road tab.
        try {
            for (const leg of ['first','last']) {
                const p=pkAccessPayload(j,leg);
                if (p) await pkV58Request(j,p);
            }
        } finally {
            pkSea52Access.set(pairKey,pkV58Summary(j));
            refresh();
        }
    },true);
    // IAS V54: feeder reference only; do not infer cargo eligibility or through service.
    function pkRede54Find(pair,data) {
        if (data?.year!==2026 || data?.service!=='REDE_TRANSPORT' || !Array.isArray(data.routes) || data.routes.length!==22) return [];
        return data.routes.flatMap(r=>pkPerintis51Find(pair,{routes:[r]}).map(h=>({...h,variant:r.variant,ship:r.ship})))
            .sort((a,b)=>a.intermediate-b.intermediate || a.nm-b.nm);
    }
    function pkRede54Html(j,data) {
        if (!data || data.year!==2026 || data.service!=='REDE_TRANSPORT' || !Array.isArray(data.routes) || data.routes.length!==22) return '<small>Rede Transport 2026: referensi belum dapat diperiksa.</small>';
        const describe = h => `${h.code}${h.variant?' / Rute '+h.variant:''} | ${h.intermediate===0?'segmen langsung tercantum':h.intermediate+' titik singgah'} | ${h.nm.toLocaleString('id-ID',{maximumFractionDigits:2})} NM | ${h.ship} | hal. ${h.page}`;
        const hits=pkRede54Find(j.pair,data);
        const alternatives=(j.candidates||[]).slice(0,9).flatMap(pair=>{
            if(String(pair.a.id)===String(j.pair.a.id)&&String(pair.b.id)===String(j.pair.b.id)) return [];
            const hit=pkRede54Find(pair,data)[0];
            return hit?[{pair,hit}]:[];
        }).sort((a,b)=>a.hit.intermediate-b.hit.intermediate || a.pair.total-b.pair.total).slice(0,3);
        return `<div class="pk-journey-card"><b>Rede Transport 2026 (pengumpan)</b>${hits.length?hits.slice(0,3).map(h=>`<small>${esc(describe(h))}</small>`).join(''):'<small>Belum ditemukan kecocokan pada pasangan ini.</small>'}${alternatives.map(({pair,hit})=>`<small>${esc(pair.a.nama)} &rarr; ${esc(pair.b.nama)}: ${esc(describe(hit))}</small>`).join('')}<small>Sumber: KP-DJPL 615/2025. Pencocokan indikatif. Tidak mengubah pasangan peta; jadwal, transfer, muatan dan layanan aktual belum diverifikasi.</small></div>`;
    }
    // IAS V55: historical cargo reference; never used for pair selection.
    function pkTol55Html(j,data) {
        if (data?.year!==2025 || data?.service!=='TOL_LAUT' || data?.historical_only!==true || !Array.isArray(data.routes) || data.routes.length!==39) return '<small>Tol Laut historis 2025: referensi belum dapat diperiksa.</small>';
        const find = pair => pkPerintis51Find(pair,data);
        const describe = h => `${h.code} | ${h.intermediate===0?'segmen langsung tercantum':h.intermediate+' titik singgah'} | ${h.nm.toLocaleString('id-ID',{maximumFractionDigits:2})} NM | hal. ${h.page}`;
        const hits=find(j.pair);
        const alternatives=(j.candidates||[]).slice(0,9).flatMap(pair=>{
            if(String(pair.a.id)===String(j.pair.a.id)&&String(pair.b.id)===String(j.pair.b.id)) return [];
            const hit=find(pair)[0]; return hit?[{pair,hit}]:[];
        }).sort((a,b)=>a.hit.intermediate-b.hit.intermediate || a.pair.total-b.pair.total).slice(0,3);
        return `<div class="pk-journey-card"><b>Tol Laut - Referensi Historis 2025 (angkutan barang)</b>${hits.length?hits.slice(0,3).map(h=>`<small>${esc(describe(h))}</small>`).join(''):'<small>Belum ditemukan kecocokan historis pada pasangan ini.</small>'}${alternatives.map(({pair,hit})=>`<small>Alternatif historis: ${esc(pair.a.nama)} &rarr; ${esc(pair.b.nama)}: ${esc(describe(hit))}</small>`).join('')}<small>Sumber: KP-DJPL 702/2024; berlaku sampai 31 Desember 2025. Bukan bukti layanan 2026. Pencocokan indikatif; tidak mengubah pasangan peta.</small></div>`;
    }
    // IAS V56: historical livestock reference; never used for pair selection.
    function pkTernak56Html(j,data) {
        if (data?.year!==2025 || data?.service!=='ANGKUTAN_TERNAK' || data?.historical_only!==true || !Array.isArray(data.routes) || data.routes.length!==6) return '<small>Angkutan ternak historis 2025: referensi belum dapat diperiksa.</small>';
        const find = pair => pkPerintis51Find(pair,data);
        const describe = h => `${h.code} | ${h.intermediate===0?'segmen langsung tercantum':h.intermediate+' titik singgah'} | ${h.nm.toLocaleString('id-ID',{maximumFractionDigits:2})} NM | hal. ${h.page}`;
        const hits=find(j.pair);
        const alternatives=(j.candidates||[]).slice(0,9).flatMap(pair=>{
            if(String(pair.a.id)===String(j.pair.a.id)&&String(pair.b.id)===String(j.pair.b.id)) return [];
            const hit=find(pair)[0]; return hit?[{pair,hit}]:[];
        }).sort((a,b)=>a.hit.intermediate-b.hit.intermediate || a.pair.total-b.pair.total).slice(0,3);
        return `<div class="pk-journey-card"><b>Angkutan Khusus Ternak - Referensi Historis 2025</b>${hits.length?hits.slice(0,3).map(h=>`<small>${esc(describe(h))}</small>`).join(''):'<small>Belum ditemukan kecocokan historis pada pasangan ini.</small>'}${alternatives.map(({pair,hit})=>`<small>Alternatif historis: ${esc(pair.a.nama)} &rarr; ${esc(pair.b.nama)}: ${esc(describe(hit))}</small>`).join('')}<small>Sumber: KP-DJPL 692/2024; berlaku sampai 31 Desember 2025. Bukan bukti layanan 2026. Khusus ternak; kelayakan jenis hewan dan kapasitas belum diverifikasi. Pencocokan indikatif; tidak mengubah pasangan peta.</small></div>`;
    }
    let pkFerry37Data;
    document.addEventListener('click',async event=>{
        const btn=event.target.closest('#pk-interactive-card [data-pk-ferry37], #pk-detail [data-pk-ferry37]');
        if (!btn || btn.disabled || !selected) return;
        event.preventDefault(); event.stopPropagation();
        const j=pkBuildJourney(pkJourneyMembers(selected,shown()));
        if (!j?.pair || Number(j.mainMode)!==2) return;
        const out=btn.parentElement.querySelector('[data-pk-ferry37-result]');
        if (!out) return;
        const key = pkFerry38Key(j);
        if (pkFerry38States.get(key)?.busy) return;
        pkFerry38States.set(key,{busy:true,text:'Memeriksa referensi...'});
        btn.disabled=true; out.textContent='Memeriksa referensi...';
        try {
            const get=async url=>{const r=await fetch(url,{credentials:'same-origin'}); if(!r.ok) throw new Error('Referensi tidak tersedia'); return r.json();};
            pkFerry37Data ??= Promise.all([
                get(@json(asset('data/referensi-penyeberangan/jaringan-penyeberangan.json'))),
                get(@json(asset('data/referensi-penyeberangan/pelabuhan-penyeberangan-big.geojson'))),
                get(@json(asset('data/referensi-penyeberangan/lintasan.json'))),
                get(@json(asset('data/referensi-pelayaran/perintis-2026.json'))).catch(()=>null),
                get(@json(asset('data/referensi-pelayaran/penempatan-kapal-perintis-2026.json'))).catch(()=>null),
                get(@json(asset('data/referensi-pelayaran/rede-transport-2026.json'))).catch(()=>null),
                get(@json(asset('data/referensi-pelayaran/tol-laut-2025.json'))).catch(()=>null),
                get(@json(asset('data/referensi-pelayaran/angkutan-ternak-2025.json'))).catch(()=>null)
            ]);
            const [big,ports,asdp,perintis,perintisShips,rede,tol55,ternak56]=await pkFerry37Data;
            if (!Array.isArray(big.edges)||!Array.isArray(ports.features)||!Array.isArray(asdp.routes)) throw new Error('Format referensi tidak sesuai');
            pkSea52Refs.set(pkCompareKey(j),{big,ports,asdp,perintis,perintisShips,rede,tol55,ternak56}); if (!rede || !tol55 || !ternak56) pkFerry37Data=undefined;
            const perintisText = pkPerintis51Text(j,perintis,perintisShips);
            if (!perintis) pkFerry37Data=undefined;
            pkFerry38States.set(key,{text:'BIG/ASDP: '+pkFerry37Result(j,big,ports,asdp)+' '+perintisText});
        } catch(e) {
            pkFerry37Data=undefined;
            pkFerry38States.set(key,{text:'Referensi belum dapat diperiksa. Coba kembali.'});
        } finally {
            btn.disabled=false;
            out.textContent=pkFerry38States.get(key).text;
            if (selected) {
                const current = pkBuildJourney(pkJourneyMembers(selected,shown()));
                if (current?.pair && pkFerry38Key(current) === key) {
                    update();
                    iasInteractiveCard?.schedule();
                }
            }
        }
    },true);
    function pkAccessHtml(j) {
        if (!j.pair) return '';
        return '<div class="pk-journey-card"><strong>Routing akses darat</strong>' + pkJourney38Status(j) + pkCompareHtml(j) +
            ['first','last'].map((leg,i) => {
                const p = pkAccessPayload(j,leg);
                if (!p) return '<small>Identitas fasilitas atau hubungan belum tersedia.</small>';
                const state = pkV58State(j,p);
                return `<div><b>${esc(pkV59LegLabel(j,leg))}</b><small>${esc(state?.text || 'Jarak tempuh belum dihitung.')}</small><button type="button" class="pk-journey-mode-button" data-pk-access="${esc(leg)}" ${!pkRoutingEnabled || state?.busy ? 'disabled' : ''}>Hitung akses jalan</button></div>`;
            }).join('') + '<small>Segmen utama belum diverifikasi. Estimasi mobil ORS bukan kelayakan angkutan barang.</small></div>';
    }
    document.addEventListener('click', async event => {
        const btn = event.target.closest('#pk-interactive-card [data-pk-access], #pk-detail [data-pk-access]');
        if (!btn || btn.disabled || !selected || !pkRoutingEnabled) return;
        event.preventDefault(); event.stopPropagation();
        const j = pkBuildJourney(pkJourneyMembers(selected,shown()));
        if (!j?.pair) return;
        const p = pkAccessPayload(j,btn.dataset.pkAccess);
        if (!p) return;
        const key=pkV58Key(j,p);
        if (!key || pkV58Pending.has(key)) return;
        const refresh=()=>{
            if (!selected) return;
            const current=pkBuildJourney(pkJourneyMembers(selected,shown()));
            if (!current?.pair || pkV58Key(current,pkAccessPayload(current,p.access_segment))!==key) return;
            const panel=select('pk-detail').querySelector('[data-pk-access-panel]');
            if (panel) panel.innerHTML=pkAccessHtml(current);
            iasInteractiveCard?.schedule();
        };
        const work=pkV58Request(j,p);
        refresh();
        await work;
        if (selected) {
            const current=pkBuildJourney(pkJourneyMembers(selected,shown()));
            if (current?.pair && pkV58Key(current,pkAccessPayload(current,p.access_segment))===key) {
                update();
            }
        }
        refresh();
    },true);

    function pkJourneyDetailHtml(r) {

        const members = pkJourneyMembers(r,shown());

        const journey = pkBuildJourney(members);

        if (!journey) return '';

        const mainName = pkFacilityNames[journey.mainMode];

        const buttons = members.map(member => `

            <button type="button"
                class="pk-journey-mode-button"
                data-route-index="${routeKeys.get(member)}"
                aria-pressed="${member === r}">

                ${esc(member.moda)}

            </button>

        `).join('');

        if (!journey.pair) {

            return `

                <section class="pk-journey-card">

                    <strong>Perjalanan Multimoda</strong>

                    <p>Darat + ${esc(mainName)}</p>

                    <small>

                        Belum ditemukan pasangan fasilitas
                        yang memenuhi kriteria dalam radius
                        ${journey.radius} km.

                        Garis abu-abu hanya menunjukkan
                        hubungan asal-tujuan.

                    </small>

                    <div class="pk-journey-mode-buttons">
                        ${buttons}
                    </div>

                </section>

            `;

        }

        const nodes = [

            journey.origin,
            journey.pair.a,
            journey.pair.b,
            journey.destination

        ];

        return `

            <section class="pk-journey-card">

                <strong>Perjalanan Multimoda</strong>

                <small>

                    Kandidat rangkaian perjalanan.
                    Layanan aktual belum terverifikasi.

                </small>

                <div class="pk-journey-steps">

                    ${nodes.map((node,index) => `

                        <div class="pk-journey-node">

                            <span class="pk-journey-node-dot"
                                style="background:${
                                    index === 1 || index === 2
                                        ? warnaModa[journey.mainMode]
                                        : '#173651'
                                }">
                            </span>

                            <b>${index === 1 || index === 2 ? pkFacilityFocusButton(node.nama || '-', node) : pkFocusButton(node.nama || '-', [[node.lon, node.lat]], 'point')}</b>

                        </div>

                        ${index < 3 ? `

                            <div class="pk-journey-leg"
                                style="border-color:${
                                    warnaModa[
                                        journey.segments[index].moda
                                    ]
                                }">

                                ${esc(
                                    index === 1
                                        ? mainName
                                        : 'Darat'
                                )}

                                · ${esc(pkSpatialDistance(
                                    pkFacilityDistanceKm(
                                        nodes[index],
                                        nodes[index+1]
                                    )
                                ))}

                            </div>

                        ` : ''}

                    `).join('')}

                </div>

                <small>

                    Jarak setiap segmen merupakan
                    jarak geografis, bukan jarak tempuh.

                </small>

                <!-- IAS ACTIVE MODA V18 -->

                <div class="pk-journey-analysis-label">
                    Detail Analisis per Moda
                </div>

                <div class="pk-journey-mode-buttons">
                    ${buttons}
                </div>

                <!-- IAS JOURNEY MODA V19 -->

                ${Number(r.id_moda) === 1 ? `

                    <div data-pk-access-panel>
                        ${pkAccessHtml(journey)}
                    </div>

                ` : Number(r.id_moda) === Number(journey.mainMode) && journey.pair ? `

                    <section class="pk-main-segment">

                        <div class="pk-main-segment-heading">
                            <span class="pk-main-segment-icon"></span>

                            <div>
                                <strong>Segmen Perjalanan ${esc(r.moda)}</strong>
                                <small>Pasangan fasilitas referensi</small>
                            </div>
                        </div>

                        ${pkJourney38Status(journey)}
                        ${pkFerry37Html(journey)}${pkAir63Html(journey)}${pkRail64Html(journey)}

                        <div class="pk-main-segment-pair">

                            <div class="pk-main-segment-point">
                                <small>Keberangkatan</small>
                                <b>${esc(journey.pair.a.nama || '-')}</b>
                            </div>

                            <span class="pk-main-segment-arrow">→</span>

                            <div class="pk-main-segment-point">
                                <small>Kedatangan</small>
                                <b>${esc(journey.pair.b.nama || '-')}</b>
                            </div>

                        </div>

                        <div class="pk-main-segment-metrics">

                            <div class="pk-main-segment-metric">
                                <small>Jarak geografis</small>

                                <strong>${esc(pkSpatialDistance(
                                    pkFacilityDistanceKm(
                                        journey.pair.a,
                                        journey.pair.b
                                    )
                                ))}</strong>
                            </div>

                            <div class="pk-main-segment-metric">
                                <small>Estimasi durasi</small>
                                <b>Belum tersedia</b>
                            </div>

                        </div>

                        <div class="pk-main-segment-status">
                            <span class="pk-main-segment-status-dot"></span>
                            Layanan aktual belum terverifikasi
                        </div>

                        <small class="pk-main-segment-note">
                            Pasangan fasilitas berdasarkan rekomendasi
                            spasial. Jarak merupakan jarak geografis,
                            bukan jarak tempuh aktual. Rute, jadwal,
                            dan layanan langsung belum terverifikasi.
                        </small>

                    </section>

                ` : ''}

<!-- END IAS JOURNEY MODA V19 -->

                <!-- END IAS ACTIVE MODA V18 -->

                <small>

                    Detail moda aktif: ${esc(r.moda)}

                </small>

            </section>

        `;

    }

    // IAS PK INDEPENDENT ROUTES V3

    function pkIndependentRouteGroupKey(r) {

        return JSON.stringify([
            r.asal,
            r.tujuan,
            Number(r.id_moda)
        ]);

    }

    function pkIndependentRouteBend(r,base) {

        if (!pkIndependentRouteBend.groups) {

            const groups = new Map();

            routes.forEach(item => {

                const key =
                    pkIndependentRouteGroupKey(item);

                if (!groups.has(key)) {

                    groups.set(key,[]);

                }

                groups.get(key).push(item);

            });

            pkIndependentRouteBend.groups = groups;

        }

        const members =
            pkIndependentRouteBend.groups.get(
                pkIndependentRouteGroupKey(r)
            ) || [r];

        if (members.length <= 1) {
            return base;
        }

        const index = members.indexOf(r);

        if (index < 0) {
            return base;
        }

        const lane =
            index - (members.length - 1) / 2;

        const spacing = Math.min(
            0.18,
            0.72 / Math.max(1,members.length - 1)
        );

        return base + lane * spacing;

    }

    function pkIndependentArrowPoint(r) {

        const a = byId.get(r.asal);
        const b = byId.get(r.tujuan);

        if (!a || !b) return null;

        const p1 = projection([a.lon,a.lat]);
        const p2 = projection([b.lon,b.lat]);

        const dx = p2[0] - p1[0];
        const dy = p2[1] - p1[1];

        if (Math.hypot(dx,dy) < 0.000001) {
            return null;
        }

        const bendModa = {

            1: 0.08,
            2: 0.24,
            3: -0.18,
            4: -0.06

        };

        const bend = pkIndependentRouteBend(
            r,
            bendModa[Number(r.id_moda)] ?? 0.18
        );

        const mx = (p1[0] + p2[0]) / 2;
        const my = (p1[1] + p2[1]) / 2;

        const cx = mx - dy * bend;
        const cy = my + dx * bend;

        return {

            x: 0.25 * p1[0]
                + 0.5 * cx
                + 0.25 * p2[0],

            y: 0.25 * p1[1]
                + 0.5 * cy
                + 0.25 * p2[1],

            sudut:
                Math.atan2(dy,dx) * 180 / Math.PI

        };

    }

    function curvePath(r) {

        const a = byId.get(r.asal);
        const b = byId.get(r.tujuan);

        if (!a || !b) {
            return '';
        }

        const [x1, y1] = projection([a.lon, a.lat]);
        const [x2, y2] = projection([b.lon, b.lat]);

        const mx = (x1 + x2) / 2;
        const my = (y1 + y2) / 2;

        const dx = x2 - x1;
        const dy = y2 - y1;

        // Pisahkan lengkungan berdasarkan moda transportasi.
        // Titik asal dan tujuan tetap sama.
        const bendModa = {
            1: 0.08,
            2: 0.24,
            3: -0.18,
            4: -0.06
        };

        const bend = pkIndependentRouteBend(
            r,
            bendModa[Number(r.id_moda)] ?? 0.18
        );

        return `M${x1},${y1}Q${mx-dy*bend},${my+dx*bend} ${x2},${y2}`;

    }


    // =====================================================
    // UPDATE PETA
    // =====================================================


    // IAS REGIONAL NODE ANALYSIS

    /*
     * Menggunakan hubungan konektivitas yang sudah
     * disaring oleh shown().
     *
     * Tidak mengambil data tambahan dari database
     * dan tidak mengubah filter atau pencarian aktif.
     */

    function buatPeringkatSimpul(rs, arah) {

        const kelompok = new Map();

        const hubunganUnik = new Set();

        rs.forEach((r, index) => {

            const id = arah === 'asal'
                ? r.asal
                : r.tujuan;

            const pasangan = arah === 'asal'
                ? r.tujuan
                : r.asal;

            if (id === null || id === undefined) {
                return;
            }

            const titik = byId.get(id);

            if (!titik) {
                return;
            }

            // Satu hubungan multimoda dibedakan
            // berdasarkan identitas hubungan aktual.

            const hubunganKey = r.id_hubungan != null

                ? 'hubungan:' + String(r.id_hubungan)

                : JSON.stringify([

                    r.id,

                    r.id_detail_tujuan ?? null,

                    r.id_rute_subsidi_moda ?? null,

                    r.asal,

                    r.tujuan,

                    r.id_moda ?? r.moda,

                    index

                ]);

            if (hubunganUnik.has(hubunganKey)) {
                return;
            }

            hubunganUnik.add(hubunganKey);

            if (!kelompok.has(id)) {

                kelompok.set(id, {

                    id,

                    titik,

                    hubungan: 0,

                    laporan: new Set(),

                    pasangan: new Set(),

                    moda: new Set(),

                    komoditas: new Set()

                });

            }

            const item = kelompok.get(id);

            item.hubungan++;

            const laporan = r.id ?? r.laporan;

            if (
                laporan !== null &&
                laporan !== undefined &&
                String(laporan).trim()
            ) {
                item.laporan.add(String(laporan));
            }

            if (pasangan != null) {
                item.pasangan.add(pasangan);
            }

            if (r.moda) {
                item.moda.add(String(r.moda));
            }

            const komoditas =

                typeof komoditasTerfilter === 'function'

                    ? komoditasTerfilter(r)

                    : (r.komoditas || []);

            komoditas.forEach(k => {

                const nama = String(
                    k.nama ?? ''
                ).trim().toLowerCase();

                if (nama) {
                    item.komoditas.add(nama);
                }

            });

        });

        const daftar = [...kelompok.values()]

            .sort((a, b) =>

                b.hubungan - a.hubungan

                || b.pasangan.size - a.pasangan.size

                || b.laporan.size - a.laporan.size

                || String(a.titik.nama || '')

                    .localeCompare(
                        String(b.titik.nama || ''),
                        'id'
                    )

            );

        return {

            jumlahWilayah: daftar.length,

            jumlahHubungan: hubunganUnik.size,

            top: daftar.slice(0, 5)

        };

    }

    // ==========================================
    // PEMBUATAN PANEL ANALISIS
    // ==========================================

    function siapkanPanelAnalisisSimpul() {

        let panel = document.getElementById(
            'pk-node-analysis'
        );

        if (panel) {
            return panel;
        }

        const overview = document.querySelector(
            '.pk-external-overview'
        );

        if (!overview) {
            return null;
        }

        panel = document.createElement('section');

        panel.id = 'pk-node-analysis';

        panel.className = 'pk-node-analysis';

        panel.innerHTML = `

            <div class="pk-node-analysis-header">

                <div class="pk-node-analysis-icon">

                    <svg
                        width="23"
                        height="23"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.6"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        aria-hidden="true"
                    >

                        <circle cx="12" cy="12" r="3"/>

                        <circle cx="4" cy="5" r="2"/>

                        <circle cx="20" cy="5" r="2"/>

                        <circle cx="4" cy="20" r="2"/>

                        <circle cx="20" cy="20" r="2"/>

                        <path d="M6 7l4 3M18 7l-4 3
                                 M6 18l4-4M18 18l-4-4"/>

                    </svg>

                </div>

                <div class="pk-node-analysis-heading">

                    <h3>
                        Analisis Simpul Konektivitas Regional
                    </h3>

                    <p>
                        Distribusi hubungan berdasarkan
                        wilayah asal dan tujuan sesuai
                        filter aktif.
                    </p>

                </div>

                <span
                    id="pk-node-count"
                    class="pk-node-analysis-count"
                >
                    0 hubungan
                </span>

            </div>

            <div class="pk-node-analysis-grid">

                <div class="pk-node-panel asal">

                    <div class="pk-node-panel-title">

                        <svg
                            width="17"
                            height="17"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.8"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            aria-hidden="true"
                        >

                            <path d="M7 17 17 7M7 7h10v10"/>

                        </svg>

                        <span>Top 5 Daerah Asal</span>

                        <small id="pk-node-asal-count"></small>

                    </div>

                    <div
                        id="pk-node-asal"
                        class="pk-node-ranking"
                    ></div>

                </div>

                <div class="pk-node-panel tujuan">

                    <div class="pk-node-panel-title">

                        <svg
                            width="17"
                            height="17"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.8"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            aria-hidden="true"
                        >

                            <path d="M17 7 7 17M7 7v10h10"/>

                        </svg>

                        <span>Top 5 Daerah Tujuan</span>

                        <small id="pk-node-tujuan-count"></small>

                    </div>

                    <div
                        id="pk-node-tujuan"
                        class="pk-node-ranking"
                    ></div>

                </div>

            </div>

            <div class="pk-node-analysis-footer">

                <svg
                    width="15"
                    height="15"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.7"
                    stroke-linecap="round"
                    aria-hidden="true"
                >

                    <circle cx="12" cy="12" r="9"/>

                    <path d="M12 11v5M12 7h.01"/>

                </svg>

                <span>

                    Peringkat berdasarkan jumlah hubungan
                    pengajuan sesuai status yang ditampilkan
                    sesuai filter aktif.

                    Pilih wilayah untuk memfokuskan peta
                    dan melihat detail konektivitas.

                </span>

            </div>

        `;

        const target = document.getElementById('pk-overview-node-slot');
        if (target) {
            target.appendChild(panel);
        } else {
            overview.insertAdjacentElement('afterend', panel);
        }

        return panel;

    }

    // ==========================================
    // RENDER DAFTAR PERINGKAT
    // ==========================================

    function renderPeringkatSimpul(
        container,
        data,
        arah
    ) {

        container.replaceChildren();

        if (!data.length) {

            const empty =
                document.createElement('div');

            empty.className = 'pk-node-empty';

            empty.textContent =
                'Tidak ada hubungan konektivitas ' +
                'sesuai filter aktif.';

            container.appendChild(empty);

            return;

        }

        const max = Math.max(
            1,
            ...data.map(item => item.hubungan)
        );

        data.forEach((item, index) => {

            const button =
                document.createElement('button');

            button.type = 'button';

            button.className = 'pk-node-row';

            button.setAttribute(

                'aria-label',

                'Lihat konektivitas ' +
                String(item.titik.nama || '') +
                ', ' +
                item.hubungan +
                ' hubungan'

            );

            const rank =
                document.createElement('span');

            rank.className = 'pk-node-rank';

            rank.textContent = String(
                index + 1
            ).padStart(2, '0');

            const content =
                document.createElement('span');

            content.className = 'pk-node-content';

            const top =
                document.createElement('span');

            top.className = 'pk-node-row-top';

            const name =
                document.createElement('span');

            name.className = 'pk-node-name';

            name.textContent =
                item.titik.nama || 'Wilayah';

            const value =
                document.createElement('span');

            value.className = 'pk-node-value';

            value.textContent =
                new Intl.NumberFormat('id-ID')

                    .format(item.hubungan);

            top.append(name, value);

            const track =
                document.createElement('span');

            track.className = 'pk-node-track';

            const bar =
                document.createElement('span');

            bar.className = 'pk-node-bar';

            bar.style.width =

                (item.hubungan / max * 100) + '%';

            track.appendChild(bar);

            const meta =
                document.createElement('span');

            meta.className = 'pk-node-meta';

            const pasanganLabel = arah === 'asal'

                ? 'daerah tujuan'

                : 'daerah asal';

            meta.textContent =

                item.pasangan.size +

                ' ' + pasanganLabel +

                ' · ' +

                item.laporan.size +

                ' laporan' +

                ' · ' +

                item.moda.size +

                ' moda';

            content.append(
                top,
                track,
                meta
            );

            const arrow =
                document.createElement('span');

            arrow.className = 'pk-node-chevron';

            arrow.innerHTML = `

                <svg
                    width="15"
                    height="15"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.8"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    aria-hidden="true"
                >

                    <path d="m9 6 6 6-6 6"/>

                </svg>

            `;

            button.append(
                rank,
                content,
                arrow
            );

            button.addEventListener('click', () => {

                try {

                    // Gunakan mekanisme detail wilayah
                    // yang sudah tersedia pada peta.

                    pilihWilayah(item.titik);

                    const shell =
                        document.querySelector(
                            '.pk-shell'
                        );

                    if (shell) {

                        shell.scrollIntoView({

                            behavior: 'smooth',

                            block: 'start'

                        });

                    }

                } catch (error) {

                    console.warn(
                        '[IAS] Fokus simpul wilayah:',
                        error
                    );

                }

            });

            container.appendChild(button);

        });

    }

    // ==========================================
    // UPDATE ANALISIS SESUAI FILTER
    // ==========================================

    function renderAnalisisSimpul(rs) {

        try {

            const panel =
                siapkanPanelAnalisisSimpul();

            if (!panel) {
                return;
            }

            const asal =
                buatPeringkatSimpul(rs, 'asal');

            const tujuan =
                buatPeringkatSimpul(rs, 'tujuan');

            const numberFormat =
                new Intl.NumberFormat('id-ID');

            panel.querySelector(
                '#pk-node-count'
            ).textContent =

                numberFormat.format(
                    asal.jumlahHubungan
                ) + ' hubungan aktif';

            panel.querySelector(
                '#pk-node-asal-count'
            ).textContent =

                asal.jumlahWilayah + ' wilayah';

            panel.querySelector(
                '#pk-node-tujuan-count'
            ).textContent =

                tujuan.jumlahWilayah + ' wilayah';

            renderPeringkatSimpul(

                panel.querySelector(
                    '#pk-node-asal'
                ),

                asal.top,

                'asal'

            );

            renderPeringkatSimpul(

                panel.querySelector(
                    '#pk-node-tujuan'
                ),

                tujuan.top,

                'tujuan'

            );

        } catch (error) {

            // Kegagalan analisis tambahan tidak boleh
            // menghentikan fungsi utama peta.

            console.warn(
                '[IAS] Analisis simpul:',
                error
            );

        }

    }


    // IAS CONNECTIVITY VISUAL MODES

    function modeVisualisasiAktif() {

        if (monitoringIntram) {
            return document.getElementById(
                'pk-monitoring-mode'
            )?.value || 'status';
        }

        return 'moda';

    }

    function kunciPasanganVisual(r) {

        // A menuju B berbeda dengan B menuju A.

        return JSON.stringify([
            r.asal,
            r.tujuan
        ]);

    }

    function hitungIntensitasVisual(rs) {

        const kelompok = new Map();

        for (const r of rs) {

            const pasangan =
                kunciPasanganVisual(r);

            if (!kelompok.has(pasangan)) {

                kelompok.set(
                    pasangan,
                    new Set()
                );

            }

            const hubungan =

                r.id_hubungan != null

                    ? 'id:' + String(r.id_hubungan)

                    : JSON.stringify([

                        r.id,

                        r.id_detail_tujuan ?? null,

                        r.asal,

                        r.tujuan,

                        r.id_moda ?? r.moda

                    ]);

            kelompok.get(pasangan)
                .add(hubungan);

        }

        const hasil = new Map();

        kelompok.forEach((ids, pasangan) => {

            hasil.set(
                pasangan,
                ids.size
            );

        });

        return hasil;

    }

    function lebarIntensitasVisual(jumlah) {

        const n = Math.max(

            1,

            Number(jumlah) || 1

        );

        /*
         * Skala tetap:
         *
         * 1 hubungan = 1.2 px
         * 3 hubungan = 2.72 px
         * 6 hubungan atau lebih = 5 px
         *
         * Tidak berubah berdasarkan nilai maksimum
         * data sehingga mudah dibandingkan.
         */

        return Math.min(
            5,
            1.2 + (n - 1) * .76
        );

    }

    function warnaGarisVisual(r, mode) {

        if (monitoringIntram && mode === 'status') {
            return statusMonitoring[r.status_monitoring]?.color
                || '#64748b';
        }

        if (mode === 'klasifikasi') {

            // Gunakan palet klasifikasi IAS.

            return color(r.klasifikasi || '');

        }

        if (mode === 'intensitas') {

            return '#087f83';

        }

        // Mode bawaan tidak diubah.

        return warnaGaris(r);

    }

    function deskripsiModeVisual(mode) {

        const descriptions = {

            moda:
                'Warna garis mengikuti moda transportasi.',

            klasifikasi:
                'Warna garis mengikuti klasifikasi ' +
                'pada setiap pengajuan konektivitas.',

            intensitas:
                'Garis semakin tebal ketika jumlah hubungan ' +
                'pada pasangan asal dan tujuan semakin banyak.'

        };

        return descriptions[mode]
            || descriptions.moda;

    }

    function itemLegendaVisual(
        nama,
        warna,
        lebar = 3
    ) {

        const item =
            document.createElement('span');

        item.className =
            'pk-legend-item';

        const sample =
            document.createElement('span');

        sample.className =
            'pk-line-legend';

        sample.style.borderColor =
            warna;

        sample.style.borderTopWidth =
            lebar + 'px';

        item.append(

            sample,

            document.createTextNode(nama)

        );

        return item;

    }

    function renderLegendaVisual(mode) {

        const legenda = select(
            'pk-visual-legend'
        );

        const heading =
            document.createElement('strong');

        heading.className =
            'pk-legend-heading';

        legenda.replaceChildren();

        if (monitoringIntram && mode === 'status') {

            heading.textContent = 'Status Pengajuan:';

            legenda.appendChild(heading);

            Object.values(statusMonitoring).forEach(item => {
                legenda.appendChild(
                    itemLegendaVisual(item.label, item.color)
                );
            });

            const desc = select('pk-visual-description');

            if (desc) {
                desc.textContent =
                    'Warna garis mengikuti tahapan pengajuan subsidi.';
            }

            return;
        }

        if (mode === 'klasifikasi') {

            heading.textContent =
                'Klasifikasi Garis:';

            legenda.append(

                heading,

                itemLegendaVisual(
                    'Prioritas & Strategis (PS)',
                    '#c8372d'
                ),

                itemLegendaVisual(
                    'Prioritas (P)',
                    '#e3a812'
                ),

                itemLegendaVisual(
                    'Strategis (S)',
                    '#1f7a58'
                ),

                itemLegendaVisual(
                    'Lainnya',
                    '#6c82a0'
                )

            );

        } else if (mode === 'intensitas') {

            heading.textContent =
                'Intensitas Hubungan:';

            legenda.append(

                heading,

                itemLegendaVisual(
                    '1 hubungan',
                    '#087f83',
                    lebarIntensitasVisual(1)
                ),

                itemLegendaVisual(
                    '3 hubungan',
                    '#087f83',
                    lebarIntensitasVisual(3)
                ),

                itemLegendaVisual(
                    '6+ hubungan',
                    '#087f83',
                    lebarIntensitasVisual(6)
                )

            );

            const note =
                document.createElement('span');

            note.className =
                'pk-visual-legend-detail';

            note.textContent =

                'Jumlah kombinasi laporan, tujuan, ' +

                'dan moda pada pasangan wilayah ' +

                'sesuai filter aktif.';

            legenda.appendChild(note);

        } else {

            heading.textContent =
                'Moda Transportasi:';

            legenda.append(

                heading,

                itemLegendaVisual(
                    'Darat',
                    '#e67e22'
                ),

                itemLegendaVisual(
                    'Laut',
                    '#1688dc'
                ),

                itemLegendaVisual(
                    'Udara',
                    '#8b5cf6'
                ),

                itemLegendaVisual(
                    'Kereta Api',
                    '#159b68'
                ),

                itemLegendaVisual(
                    'Lainnya',
                    '#64748b'
                )

            );

        }

        select(
            'pk-visual-description'
        ).textContent =

            deskripsiModeVisual(mode);

    }

    // IAS: KETERANGAN STATUS FILTER PADA HEADER PETA

    function perbaruiKeteranganStatusPeta(jumlahData = 0) {

        const filter = document.getElementById('pk-status-monitoring');
        const indikator = document.getElementById('pk-active-status');

        if (!indikator) return;

        if (!filter) {
            indikator.style.display = 'none';
            return;
        }

        indikator.style.display = 'flex';

        const status = filter.value;

        const daftarStatus = {
            '': {
                label: 'Semua status',
                warna: '#64748b'
            },
            baru: {
                label: 'Pengajuan Baru Pemda',
                warna: '#2563eb'
            },
            chr: {
                label: 'Belum Terbit CHR',
                warna: '#d97706'
            },
            review: {
                label: 'CHR Dalam Review',
                warna: '#0891b2'
            },
            menunggu_chr: {
                label: 'Menunggu Kelengkapan CHR',
                warna: '#64748b'
            },
            srt: {
                label: 'Belum Terbit SRT',
                warna: '#9333ea'
            },
            final: {
                label: 'Verifikasi Final',
                warna: '#15803d'
            }
        };

        const aktif = daftarStatus[status] || daftarStatus[''];

        document.getElementById('pk-active-status-label')
            .textContent = aktif.label;

        document.getElementById('pk-active-status-dot')
            .style.backgroundColor = aktif.warna;

        document.getElementById('pk-active-status-label')
            .style.color = aktif.warna;

        document.getElementById('pk-active-status-count')
            .textContent = 'Hubungan sesuai filter: ' + jumlahData;

        if (!filter.dataset.statusIndicatorBound) {

            filter.addEventListener('change', () => {
                const dataAktif = typeof shown === 'function'
                    ? shown()
                    : [];

                perbaruiKeteranganStatusPeta(
                    pkConnectionCount(dataAktif)
                );
            });

            filter.dataset.statusIndicatorBound = '1';
        }
    }
    function siapkanVisualisasiKonektivitas(rs) {

        const mode =
            modeVisualisasiAktif();

        const canvas =
            select('pk-canvas');

        canvas.dataset.visualMode =
            mode;
        perbaruiKeteranganStatusPeta(
            pkConnectionCount(rs)
        );

        renderLegendaVisual(mode);

        return {

            mode,

            intensitas:

                mode === 'intensitas'

                    ? hitungIntensitasVisual(rs)

                    : new Map()

        };

    }

    function pasangModeVisualisasi() {

        select('pk-visual-mode')?.addEventListener('change', () => {

                sembunyikanSmartTooltip();

                update();

            });

    }

    /*
     * Tooltip tetap menampilkan moda sebenarnya.
     * Tambahkan informasi intensitas jika mode
     * tersebut sedang digunakan.
     */

    function informasiIntensitasTooltip(r) {

        if (modeVisualisasiAktif() !== 'intensitas') {

            return '';

        }

        const daftar =
            hitungIntensitasVisual(shown());

        const jumlah =

            daftar.get(
                kunciPasanganVisual(r)
            ) || 0;

        return barisSmartTooltip(

            'Intensitas pasangan',

            fmt(jumlah) + ' hubungan'

        );

    }

    function update() {

        if (pkFocusRoute !== selected || pkFocusRadius !== pkSpatialRadiusKm()) {
            pkClearDetailFocus();
        }
        pkRenderFacilities();
        pkJdihRenderTerminals();

        iasInteractiveCard?.schedule();


        sembunyikanSmartTooltip();


        if (!geo) {
            return;
        }

        const rs = shown();

        const visualisasi =
            siapkanVisualisasiKonektivitas(rs);


        // Update peringkat berdasarkan filter aktif.

        renderAnalisisSimpul(rs);


        const origins = new Set(
            rs.map(r => r.asal)
        );

        const destinations = new Set(
            rs.map(r => r.tujuan)
        );

        const ids = new Set([
            ...origins,
            ...destinations
        ]);

        activeOrigins = origins;

        ringkasan(
            rs,
            origins,
            destinations
        );

        ringkasanPencarianAktif(rs);

        if (
            selected
            && !rs.includes(selected)
        ) {

            selected = null;

        }

        if (
            selectedWilayah !== null
            && !ids.has(selectedWilayah)
        ) {

            selectedWilayah = null;

        }

        pkRenderSpatialRadius();


        const routingRoute = pkSelectedRoutingRoute();

        if (
            !routingRoute ||
            (
                pkRoutingGeometry?.state().active &&
                String(pkRoutingGeometry.state().id_hubungan)
                    !== String(routingRoute.id_hubungan)
            )
        ) {

            pkRoutingGeometry?.clear();

        } else {

            pkRoutingGeometry?.redraw();

        }

        pkRoutingPanel?.sync();

        const terkait = r => {

            if (selected) {

                return r === selected;

            }

            return cocokArahKonektivitas(
                r,
                selectedWilayah,
                arahKonektivitas
            );

        };

        select('pk-empty').style.display =
            rs.length ? 'none' : 'block';

        select('pk-empty').textContent =

            (monitoringIntram ? 'Belum ada rute pengajuan yang ' : (monitoringIntram ? 'Belum ada rute pengajuan yang ' : 'Belum ada rute Verifikasi Final yang ')) +

            'sesuai filter dan memiliki koordinat lengkap.';

        // -------------------------------------------------
        // GAMBAR GARIS
        // -------------------------------------------------

        const line = links

            .selectAll('path.pk-line')

            .data(
                rs,
                r => routeKeys.get(r)
            );

        line.exit().remove();

        line.enter()

            .append('path')

            .attr('class', 'pk-line')

            .append('title');

        links.selectAll('path.pk-line')

            .on('click', (e, r) => {

                e.stopPropagation();

                pilihRute(r);

            })

            .attr('d', curvePath)

            .attr('stroke', r =>

                warnaGarisVisual(
                    r,
                    visualisasi.mode
                )

            )

            .style('--pk-intensity-width', r => {

                if (
                    visualisasi.mode !== 'intensitas'
                ) {

                    return null;

                }

                const jumlah =

                    visualisasi.intensitas.get(

                        kunciPasanganVisual(r)

                    ) || 1;

                return lebarIntensitasVisual(

                    jumlah

                ) + 'px';

            })

            /*
             * Untuk garis yang bertumpuk persis,
             * tampilkan hanya satu stroke intensitas
             * secara visual.
             *
             * Semua path dan datum asli dipertahankan
             * agar fungsi detail tetap tersedia.
             */

            .attr('data-visual-pair', r =>

                kunciPasanganVisual(r)

            )

            .classed('pk-distribution-line', r =>
                (
                    pencarianAktif !== null
                    || Boolean(select('pk-sektor').value)
                    || Boolean(select('pk-komoditas').value)
                )
                && selected === null
                && selectedWilayah === null
            )

            .classed('pk-selected', terkait)

            .classed('pk-dimmed', r =>

                (
                    selected !== null
                    || selectedWilayah !== null
                )

                && !terkait(r)

            )

            .select('title')

            .text(r =>

                `${byId.get(r.asal)?.nama || 'Asal'} → ` +

                `${byId.get(r.tujuan)?.nama || 'Tujuan'}: ` +

                `${r.jarak} km`

            );

        // -------------------------------------------------


        const pkJourneys = pkBuildJourneys(rs);

        const pkJourneyReplaced = new Set(
            pkJourneys.flatMap(j => j.members)
        );

        gambarPanah(
            rs.filter(r => !pkJourneyReplaced.has(r)),
            terkait,
            visualisasi
        );

        // IAS INDEPENDENT ROUTE VISIBILITY

        // Semua hubungan tetap tersedia.
        // Hanya garis asli multimoda yang akan
        // digantikan oleh rangkaian segmennya.

        links.selectAll('path.pk-line')
            .style('visibility', null)
            .style('pointer-events', null);

        pkRenderJourneySegments(
            pkJourneys,
            terkait,
            visualisasi
        );

        // GAMBAR TITIK
        // -------------------------------------------------

        const p = points.filter(p =>
            ids.has(p.id)
        );

        const circles = dots

            .selectAll('circle.pk-point')

            .data(p, p => p.id);

        circles.exit().remove();

        circles.enter()

            .append('circle')

            .attr('class', 'pk-point')

            .append('title');

        dots.selectAll('circle.pk-point')

            .on('click', (e, p) => {

                e.stopPropagation();

                pilihWilayah(p);

            })

            .attr('cx', p =>
                projection([p.lon, p.lat])[0]
            )

            .attr('cy', p =>
                projection([p.lon, p.lat])[1]
            )

            .attr('r', radiusTitik)

            .attr('fill', p =>

                origins.has(p.id)

                    ? color(
                        rs.find(r =>
                            r.asal === p.id
                        )?.klasifikasi || ''
                    )

                    : '#15263f'

            )

            .select('title')

            .text(p => p.nama);

        sinkronSmartTooltip();


        // -------------------------------------------------
        // UPDATE DETAIL
        // -------------------------------------------------

        if (selectedWilayah !== null) {

            detailWilayah(
                selectedWilayah,
                rs
            );

        } else {

            detail(selected);

        }

        if (
            (
                select('pk-komoditas').value
                || select('pk-sektor').value
            )
            && (selected !== null || selectedWilayah !== null)
        ) {

            const back = document.createElement('button');

            back.type = 'button';

            back.className = 'pk-dist-back';

            back.setAttribute('data-dist-back', '');

            back.textContent = select('pk-komoditas').value
                ? 'Kembali ke Distribusi Komoditas'
                : 'Kembali ke Distribusi Sektor';

            select('pk-detail').prepend(back);

        }

    }

    // =====================================================
    // PENCARIAN WILAYAH, RUTE, DAN KOMODITAS
    // =====================================================

    const searchInput = select('pk-search');

    const searchResults = select('pk-search-results');

    function tutupHasil() {

        searchResults.hidden = true;

        searchInput.setAttribute(
            'aria-expanded',
            'false'
        );

    }


    // =====================================================
    // PENCARIAN DISTRIBUSI KONEKTIVITAS IAS
    // =====================================================

    function fokusSeluruhRute(rs) {

        if (!geo || !rs.length) {
            return;
        }

        const ids = new Set(
            rs.flatMap(r => [r.asal, r.tujuan])
        );

        const coords = points
            .filter(p => ids.has(p.id))
            .map(p => projection([p.lon, p.lat]));

        // Sertakan titik kontrol lengkung agar garis
        // tidak terpotong ketika peta difokuskan.

        rs.forEach(r => {

            const a = byId.get(r.asal);
            const b = byId.get(r.tujuan);

            if (!a || !b) return;

            const [x1, y1] = projection([a.lon, a.lat]);
            const [x2, y2] = projection([b.lon, b.lat]);

            coords.push([
                (x1 + x2) / 2 - (y2 - y1) * .18,
                (y1 + y2) / 2 + (x2 - x1) * .18
            ]);

        });

        fokusKoordinat(coords, 6);

    }

    // =====================================================
    // SUMBER PENCARIAN
    // Tetap mengikuti hak akses dari server.
    // =====================================================

    function sumberPencarian() {

        const moda = select('pk-moda').value;
        const provinsi = select('pk-prov').value;
        const sektor = select('pk-sektor').value;
        const jarak = select('pk-jarak').value;

        return routes.filter(r => {

            if (!cocokStatusMonitoring(r)) {
                return false;
            }

            if (
                !cocokPeriodePengajuan(
                    r,
                    periodePengajuanAktif
                )
            ) {
                return false;
            }


            if (!enabled.has(r.klasifikasi)) {
                return false;
            }

            if (moda && String(r.moda) !== moda) {
                return false;
            }

            if (
                provinsi
                && byId.get(r.asal)?.provinsi !== provinsi
            ) {
                return false;
            }

            if (
                sektor
                && !(r.komoditas || []).some(k =>
                    cocokSektor(k, sektor)
                )
            ) {
                return false;
            }

            if (jarak && r.kelasJarak !== jarak) {
                return false;
            }

            // Filter komoditas dan nomor laporan
            // sebelumnya tidak membatasi pencarian baru.

            return true;

        });

    }

    // =====================================================
    // BERSIHKAN FOKUS PENCARIAN
    // =====================================================

    function bersihkanPencarian() {

        const sebelumnya = pencarianAktif;

        pencarianAktif = null;
        selected = null;
        selectedWilayah = null;

        if (sebelumnya?.jenis === 'komoditas') {

            select('pk-komoditas').value = '';

        }

        if (geo) {

            svg.interrupt();

            update();

        }

    }

    // =====================================================
    // RINGKASAN PENCARIAN AKTIF
    // =====================================================

    function ringkasanPencarianAktif(rs) {

        const header = document.querySelector('.pk-map-header');

        const judul = header?.querySelector('strong');
        const deskripsi = header?.querySelector('span');

        if (!pencarianAktif) {

            if (judul) {

                judul.textContent =
                    'Eksplorasi Konektivitas Indonesia';

            }

            if (deskripsi) {

                deskripsi.textContent =
                    'Jelajahi rute, simpul wilayah, dan potensi komoditas';

            }

            return;

        }

        const nama = pencarianAktif.nama;

        const label = pencarianAktif.jenis === 'komoditas'
            ? 'Konektivitas Komoditas'
            : 'Konektivitas Laporan';

        if (judul) {

            judul.textContent = label + ': ' + nama;

        }

        if (deskripsi) {

            deskripsi.textContent =
                fmt(rs.length) +
                (monitoringIntram ? ' hubungan pengajuan sesuai filter' : (monitoringIntram ? ' hubungan pengajuan sesuai filter' : ' hubungan Verifikasi Final sesuai filter'));

        }

        const asal = new Set(rs.map(r => r.asal));

        const tujuan = new Set(rs.map(r => r.tujuan));

        const moda = new Set(
            rs.map(r => r.id_moda)
        );

        const laporan = new Set(
            rs.map(r => r.id)
        );

        const card = document.createElement('div');

        card.className = 'pk-distribution-summary';

        card.innerHTML = `

            <div class="pk-distribution-kicker">
                ${esc(label)}
            </div>

            <strong class="pk-distribution-name">
                ${esc(nama)}
            </strong>

            <p>
                Seluruh hubungan terverifikasi
                sesuai filter dan hak akses.
            </p>

            <div class="pk-distribution-grid">

                ${[
                    ['Hubungan', rs.length],
                    ['Daerah asal', asal.size],
                    ['Daerah tujuan', tujuan.size],
                    ['Moda', moda.size],
                    ['Laporan', laporan.size]
                ].map(([label, value]) => `

                    <div>

                        <span>${esc(label)}</span>

                        <strong>${fmt(value)}</strong>

                    </div>

                `).join('')}

            </div>

            <button type="button"
                    class="pk-distribution-reset">

                Hapus pencarian aktif

            </button>

        `;

        card.querySelector(
            '.pk-distribution-reset'
        ).addEventListener('click', () => {

            searchInput.value = '';

            bersihkanPencarian();

            tutupHasil();

            if (geo) {

                fokusSeluruhRute(shown());

            }

        });

        select('pk-summary').prepend(card);

    }

    // =====================================================
    // PILIH KOMODITAS
    // =====================================================

    function pilihKomoditas(key, nama) {

        pencarianAktif = null;

        selected = null;
        selectedWilayah = null;

        const dropdown = select('pk-komoditas');

        const tersedia = Array.from(
            dropdown.options
        ).some(o => o.value === key);

        if (!tersedia) {
            return;
        }

        dropdown.value = key;

        pencarianAktif = {
            jenis: 'komoditas',
            key,
            nama
        };

        searchInput.value = nama;

        update();

        tutupHasil();

        fokusSeluruhRute(shown());

    }

    // =====================================================
    // PILIH SELURUH RUTE DALAM LAPORAN
    // =====================================================

    function pilihLaporan(key, nama) {

        pencarianAktif = null;

        select('pk-komoditas').value = '';

        selected = null;
        selectedWilayah = null;

        pencarianAktif = {
            jenis: 'laporan',
            key,
            nama
        };

        searchInput.value = nama;

        update();

        tutupHasil();

        fokusSeluruhRute(shown());

    }

    // =====================================================
    // HASIL PENCARIAN TERKELOMPOK
    // =====================================================


    // IAS SECTOR SEARCH

    function hasilPencarianSektor(q) {

        const daftar = new Map();

        // Seluruh sektor dalam data yang diizinkan
        // oleh server untuk akun yang sedang login.

        routes.forEach(r => {

            (r.komoditas || []).forEach(k => {

                const sektor = Array.isArray(k.sektor)
                    ? k.sektor
                    : [k.sektor];

                sektor.filter(Boolean).forEach(nama => {

                    const key = normalize(nama);

                    if (!key || !key.includes(q)) {
                        return;
                    }

                    if (!daftar.has(key)) {

                        daftar.set(key, {
                            key,
                            nama,
                            komoditas: new Set(),
                            hubungan: new Set(),
                            asal: new Set(),
                            tujuan: new Set()
                        });

                    }

                    const item = daftar.get(key);

                    if (k.nama) {
                        item.komoditas.add(
                            normalize(k.nama)
                        );
                    }

                    item.hubungan.add(
                        r.id_hubungan ?? routeKeys.get(r)
                    );

                    item.asal.add(r.asal);
                    item.tujuan.add(r.tujuan);

                });

            });

        });

        return [...daftar.values()]

            .sort((a, b) =>

                Number(b.key === q) -
                Number(a.key === q)

                || a.nama.localeCompare(b.nama, 'id')

            );

    }

    function pilihSektorPencarian(nama) {

        const dropdown = select('pk-sektor');

        const option = Array.from(dropdown.options)

            .find(o =>
                normalize(o.value) === normalize(nama)
            );

        if (!option) {
            return;
        }

        // Hapus fokus pencarian sebelumnya.

        pencarianAktif = null;
        selected = null;
        selectedWilayah = null;

        // Sektor dipilih tanpa mengunci
        // satu komoditas tertentu.

        dropdown.value = option.value;

        select('pk-komoditas').value = '';

        isiKomoditas();

        select('pk-komoditas').value = '';

        searchInput.value = nama;

        tutupHasil();

        update();

        fokusSeluruhRute(shown());

    }


    // IAS UNIFIED SEARCH STABLE

    /*
     * Bersihkan filter identitas pencarian sebelumnya.
     * Filter moda, provinsi, klasifikasi dan jarak
     * tidak diubah.
     */

    function siapkanPencarianBaru() {

        pencarianAktif = null;

        selected = null;
        selectedWilayah = null;

        select('pk-sektor').value = '';
        select('pk-komoditas').value = '';

        isiKomoditas();

    }

    /*
     * Pencarian menggunakan seluruh data yang telah
     * diberikan server sesuai hak akses pengguna.
     *
     * Tidak menggunakan shown() sebagai sumber
     * pencarian agar sektor atau komoditas sebelumnya
     * tidak mengunci hasil pencarian baru.
     */

    function cariKonektivitas() {

        const q = normalize(searchInput.value);

        searchResults.replaceChildren();

        if (!q) {

            tutupHasil();

            return;

        }

        const daftarKomoditas = new Map();
        const daftarSektor = new Map();
        const daftarLaporan = new Map();

        const wilayahTerdaftar = new Set();

        const daftarRute = [];

        // ==========================================
        // MEMBACA DATA
        // ==========================================

        routes.filter(r =>
            cocokPeriodePengajuan(
                r,
                periodePengajuanAktif
            )
        ).forEach(r => {

            const hubunganId =
                r.id_hubungan ?? routeKeys.get(r);

            wilayahTerdaftar.add(r.asal);
            wilayahTerdaftar.add(r.tujuan);

            // --------------------------------------
            // NOMOR LAPORAN
            // --------------------------------------

            const nomor = String(r.laporan ?? '').trim();

            const laporanKey = normalize(nomor);

            if (laporanKey && laporanKey.includes(q)) {

                if (!daftarLaporan.has(laporanKey)) {

                    daftarLaporan.set(laporanKey, {

                        key: laporanKey,
                        nama: nomor,

                        hubungan: new Set(),
                        asal: new Set(),
                        tujuan: new Set()

                    });

                }

                const laporan =
                    daftarLaporan.get(laporanKey);

                laporan.hubungan.add(hubunganId);
                laporan.asal.add(r.asal);
                laporan.tujuan.add(r.tujuan);

            }

            // --------------------------------------
            // KOMODITAS DAN SEKTOR
            // --------------------------------------

            (r.komoditas || []).forEach(k => {

                const nama = String(k.nama ?? '').trim();

                const key = normalize(nama);

                const sektorList = (

                    Array.isArray(k.sektor)

                        ? k.sektor

                        : [k.sektor]

                ).filter(Boolean);

                // Pencarian nama komoditas.

                if (key && key.includes(q)) {

                    if (!daftarKomoditas.has(key)) {

                        daftarKomoditas.set(key, {

                            key,
                            nama,

                            sektor: new Set(),

                            hubungan: new Set(),
                            asal: new Set(),
                            tujuan: new Set()

                        });

                    }

                    const item =
                        daftarKomoditas.get(key);

                    item.hubungan.add(hubunganId);
                    item.asal.add(r.asal);
                    item.tujuan.add(r.tujuan);

                    sektorList.forEach(s => {

                        item.sektor.add(s);

                    });

                }

                // Pencarian nama sektor.

                sektorList.forEach(s => {

                    const sektorKey = normalize(s);

                    if (
                        !sektorKey
                        || !sektorKey.includes(q)
                    ) {
                        return;
                    }

                    if (!daftarSektor.has(sektorKey)) {

                        daftarSektor.set(sektorKey, {

                            key: sektorKey,
                            nama: String(s),

                            komoditas: new Map(),

                            hubungan: new Set(),
                            asal: new Set(),
                            tujuan: new Set()

                        });

                    }

                    const item =
                        daftarSektor.get(sektorKey);

                    if (key) {

                        item.komoditas.set(key, nama);

                    }

                    item.hubungan.add(hubunganId);
                    item.asal.add(r.asal);
                    item.tujuan.add(r.tujuan);

                });

            });

            // --------------------------------------
            // RUTE INDIVIDUAL
            // --------------------------------------

            const asal =
                byId.get(r.asal)?.nama || '';

            const tujuan =
                byId.get(r.tujuan)?.nama || '';

            const namaRute = normalize(
                `${asal} ${tujuan}`
            );

            const namaRutePanah = normalize(
                `${asal} → ${tujuan}`
            );

            if (
                namaRute.includes(q)
                || namaRutePanah.includes(q)
            ) {

                daftarRute.push(r);

            }

        });

        // ==========================================
        // PENCARIAN WILAYAH
        // ==========================================

        const wilayah = points.filter(p =>

            wilayahTerdaftar.has(p.id)

            && normalize(

                `${p.nama} ${p.provinsi ?? ''}`

            ).includes(q)

        ).sort((a, b) =>

            Number(normalize(b.nama) === q)
            - Number(normalize(a.nama) === q)

            || String(a.nama)
                .localeCompare(String(b.nama), 'id')

        );

        // ==========================================
        // URUTKAN HASIL
        // ==========================================

        function urutkan(map) {

            return [...map.values()].sort((a, b) =>

                Number(b.key === q)
                - Number(a.key === q)

                || Number(b.key.startsWith(q))
                - Number(a.key.startsWith(q))

                || a.nama.localeCompare(b.nama, 'id')

            );

        }

        const hasilKomoditas =
            urutkan(daftarKomoditas);

        const hasilSektor =
            urutkan(daftarSektor);

        const hasilLaporan =
            urutkan(daftarLaporan);

        // ==========================================
        // KOMPONEN HASIL PENCARIAN
        // ==========================================

        const hasil = [];

        function add(
            kategori,
            jenis,
            title,
            sub,
            fn,
            cocokPersis = false
        ) {

            hasil.push({

                kategori,
                jenis,
                title,
                sub,
                fn,
                cocokPersis

            });

        }

        // ==========================================
        // 1. KOMODITAS
        // ==========================================

        hasilKomoditas.forEach(item => {

            const sektor =
                [...item.sektor].join(', ');

            add(

                'Komoditas',

                'commodity',

                item.nama,

                (sektor || 'Sektor belum terpetakan')

                + ` · ${item.hubungan.size} hubungan`

                + ` · ${item.asal.size} daerah asal`,

                () => {

                    siapkanPencarianBaru();

                    pilihKomoditas(
                        item.key,
                        item.nama
                    );

                },

                item.key === q

            );

        });

        // ==========================================
        // 2. SEKTOR
        // ==========================================

        hasilSektor.forEach(item => {

            const contoh =
                [...item.komoditas.values()]

                    .sort((a, b) =>
                        a.localeCompare(b, 'id')
                    )

                    .slice(0, 3)
                    .join(', ');

            add(

                'Sektor Potensi',

                'sector',

                item.nama,

                `${item.komoditas.size} komoditas`

                + ` · ${item.hubungan.size} hubungan`

                + ` · ${item.asal.size} daerah asal`

                + (contoh ? ` · ${contoh}` : ''),

                () => {

                    siapkanPencarianBaru();

                    pilihSektorPencarian(item.nama);

                },

                item.key === q

            );

        });

        // ==========================================
        // 3. NOMOR LAPORAN
        // ==========================================

        hasilLaporan.forEach(item => {

            add(

                'Nomor Laporan',

                'report',

                item.nama,

                `${item.hubungan.size} hubungan`

                + ` · ${item.tujuan.size} daerah tujuan`,

                () => {

                    siapkanPencarianBaru();

                    pilihLaporan(
                        item.key,
                        item.nama
                    );

                },

                item.key === q

            );

        });

        // ==========================================
        // 4. WILAYAH
        // ==========================================

        wilayah.forEach(p => {

            add(

                'Wilayah',

                'region',

                p.nama,

                p.provinsi || 'Kabupaten/kota',

                () => {

                    siapkanPencarianBaru();

                    update();

                    const rs = shown();

                    const tersedia = rs.some(r =>

                        r.asal === p.id
                        || r.tujuan === p.id

                    );

                    if (tersedia) {

                        pilihWilayah(p);

                    } else {

                        pesanFilterPencarian(p.nama);

                    }

                },

                normalize(p.nama) === q

            );

        });

        // ==========================================
        // 5. RUTE INDIVIDUAL
        // ==========================================

        pkUniqueConnections(daftarRute).forEach(r => {

            const asal =
                byId.get(r.asal)?.nama || 'Asal';

            const tujuan =
                byId.get(r.tujuan)?.nama || 'Tujuan';

            add(

                'Rute Konektivitas',

                'route',

                `${asal} → ${tujuan}`,

                `${r.laporan || 'Tanpa nomor laporan'}`

                + ` \u00b7 ${pkConnectionModeLabel(r)}`,

                () => {

                    siapkanPencarianBaru();

                    update();

                    const available = pkJourneyMembers(
                        r,
                        shown()
                    );

                    const target =
                        available.find(item =>
                            Number(item.id_moda) === 1
                        ) || available[0];

                    if (target) {

                        pilihRute(target);

                    } else {

                        pesanFilterPencarian(
                            `${asal} → ${tujuan}`
                        );

                    }

                }

            );

        });

        // ==========================================
        // PRIORITAS HASIL YANG COCOK PERSIS
        // ==========================================

        hasil.sort((a, b) =>

            Number(b.cocokPersis)
            - Number(a.cocokPersis)

        );

        const kategoriUrut = [
            ...new Set(hasil.map(h => h.kategori))
        ];

        kategoriUrut.forEach(kategori => {

            const heading =
                document.createElement('div');

            heading.className =
                'pk-search-category';

            heading.textContent = kategori;

            searchResults.appendChild(heading);

            hasil.filter(h => h.kategori === kategori)

                .forEach(item => {

                    const button =
                        document.createElement('button');

                    button.type = 'button';

                    button.className =
                        'pk-search-item pk-search-'
                        + item.jenis;

                    const name =
                        document.createElement('strong');

                    name.textContent = item.title;

                    const small =
                        document.createElement('small');

                    small.textContent = item.sub;

                    button.append(name, small);

                    button.addEventListener('click', () => {

                        item.fn();

                        searchInput.value = item.title;

                        tutupHasil();

                    });

                    searchResults.appendChild(button);

                });

        });

        // ==========================================
        // HASIL KOSONG
        // ==========================================

        if (!hasil.length) {

            const hint =
                document.createElement('div');

            hint.className = 'pk-search-hint';

            hint.textContent =
                'Tidak ditemukan komoditas, sektor, '
                + 'wilayah, laporan, atau rute yang sesuai.';

            searchResults.appendChild(hint);

        }

        searchResults.hidden = false;

        searchInput.setAttribute(
            'aria-expanded',
            'true'
        );

    }

    function pesanFilterPencarian(nama) {

        select('pk-detail').innerHTML = `

            <h3>Detail Konektivitas</h3>

            <p>
                <strong>${esc(nama)}</strong>
                tidak memiliki hubungan yang sesuai
                dengan filter aktif.
            </p>

            <p>
                Sesuaikan filter moda, provinsi,
                klasifikasi atau jarak.
            </p>

        `;

    }

    /*
     * Ketika isi pencarian dihapus, sektor dan
     * komoditas sebelumnya juga dikosongkan.
     */

    searchInput.addEventListener('input', () => {

        if (normalize(searchInput.value)) {
            return;
        }

        siapkanPencarianBaru();

        tutupHasil();

        update();

    }, true);


    // =====================================================
    // EVENT PENCARIAN
    // =====================================================

    searchInput.addEventListener('input', () => {

        if (!normalize(searchInput.value)) {

            bersihkanPencarian();

            tutupHasil();

            return;

        }

        cariKonektivitas();

    });

    searchInput.addEventListener('focus', () => {

        if (normalize(searchInput.value)) {

            cariKonektivitas();

        }

    });

    searchInput.addEventListener('keydown', e => {

        if (e.key === 'Escape') {

            tutupHasil();

        }

        if (e.key === 'Enter') {

            e.preventDefault();

            if (searchResults.hidden) {

                cariKonektivitas();

            }

            const first = searchResults.querySelector(
                '.pk-search-item'
            );

            first?.click();

        }

    });

    document.addEventListener('click', e => {

        if (
            !searchInput.contains(e.target)
            && !searchResults.contains(e.target)
        ) {

            tutupHasil();

        }

    });

    // =====================================================
    // SMART LABEL KOTA
    // =====================================================


    function gambarLabelKota() {

        if (iasDistrictDetail) {
            iasDistrictDetail.schedule();
        }


        if (!geo) {
            return;
        }

        const mode = select('pk-kota').value;

        let tampil = [];

        if (mode === 'semua') {

            tampil = kotaReferensi;

        } else if (mode === 'utama') {

            tampil = kotaReferensi.filter(k =>
                k.utama
            );

        } else if (mode === 'otomatis') {

            // Kota utama tetap tampil pada semua zoom.
            // Kota referensi bertambah saat diperbesar.

            tampil = currentZoom < 2

                ? kotaReferensi.filter(k => k.utama)

                : kotaReferensi;

        }

        const skala = Math.max(1, currentZoom);

        // Marker kota referensi

        cityLayer.selectAll('circle')

            .data(tampil, d => d.nama)

            .join('circle')

            .attr('class', 'pk-city-dot')

            .attr('cx', d =>
                projection([d.lon, d.lat])[0]
            )

            .attr('cy', d =>
                projection([d.lon, d.lat])[1]
            )

            .attr('r', d =>
                (d.utama ? 3 : 2) / skala
            )

            .style('stroke-width', 1.2);

        // Label nama kota

        cityLayer.selectAll('text')

            .data(tampil, d => d.nama)

            .join('text')

            .attr('class', d =>

                'pk-city-label'

                + (d.utama ? ' pk-city-major' : '')

            )

            .attr('x', d =>

                projection([d.lon, d.lat])[0]

                + 7 / skala

            )

            .attr('y', d =>

                projection([d.lon, d.lat])[1]

                - 6 / skala

            )

            .style('font-size', d => {

                const ukuran = d.utama ? 12 : 10;

                return `${ukuran / skala}px`;

            })

            .style(
                'stroke-width',
                `${3 / skala}px`
            )

            .text(d => d.nama);

    }


    // =====================================================
    // SMART LABEL PERAIRAN
    // =====================================================

    function gambarLabelPerairan() {

        if (!geo) {
            return;
        }

        const mode = select('pk-perairan').value;

        const tampil = mode === 'sembunyi'

            ? []

            : perairanReferensi.filter(d =>

                mode === 'semua'

                || (
                    mode === 'utama'
                    && d.utama
                )

                || (
                    mode === 'otomatis'
                    && currentZoom < 3
                    && d.utama
                )

            );

        waterLayer.selectAll('text')

            .data(tampil, d => d.nama)

            .join('text')

            .attr('class', d =>

                'pk-water-label'

                + (
                    d.jenis === 'samudra'
                        ? ' pk-water-ocean'
                        : ''
                )

                + (
                    d.jenis === 'selat'
                        ? ' pk-water-strait'
                        : ''
                )

            )

            .attr('x', d =>
                projection([d.lon, d.lat])[0]
            )

            .attr('y', d =>
                projection([d.lon, d.lat])[1]
            )

            .style('font-size', d =>

                `${(
                    d.jenis === 'samudra'
                        ? 13
                        : d.jenis === 'selat'
                            ? 9
                            : 11
                ) / currentZoom}px`

            )

            .style(
                'stroke-width',
                `${3 / currentZoom}px`
            )

            .text(d => d.nama);

    }

    // =====================================================
    // RENDER PETA ADAPTIF
    // Mempertahankan pusat geografis dan level zoom
    // saat fullscreen atau sidebar berubah ukuran.
    // =====================================================

    function render() {

        if (!geo) {
            return;
        }

        const w = svg.node().clientWidth;
        const h = svg.node().clientHeight;

        if (w <= 40 || h <= 40) {
            return;
        }

        if (
            ukuranPeta
            && ukuranPeta.w === w
            && ukuranPeta.h === h
        ) {

            return;

        }

        svg.interrupt();

        const transformLama = d3.zoomTransform(
            svg.node()
        );

        let pusatGeografis = null;

        let tampilanAwal = true;

        if (ukuranPeta) {

            tampilanAwal =

                Math.abs(transformLama.k - 1) < 0.0001

                && Math.abs(transformLama.x) < 0.0001

                && Math.abs(transformLama.y) < 0.0001;

            const pusatLama = transformLama.invert([

                ukuranPeta.w / 2,

                ukuranPeta.h / 2

            ]);

            pusatGeografis = projection.invert(
                pusatLama
            );

        }

        svg.attr(
            'viewBox',
            `0 0 ${w} ${h}`
        );

        projection.fitExtent([

            [20, 20],

            [w - 20, h - 20]

        ], geo);

        ukuranPeta = {w, h};

        land.selectAll('path')

            .data(geo.features)

            .join('path')

            .attr('class', 'pk-land')

            .attr('d', path)

            .selectAll('title')

            .data(d => [d])

            .join('title')

            .text(d =>
                d.properties?.provinsi || ''
            );

        let target = d3.zoomIdentity;

        if (
            pusatGeografis
            && !tampilanAwal
            && pusatGeografis.every(Number.isFinite)
        ) {

            const pusatBaru = projection(
                pusatGeografis
            );

            const k = transformLama.k;

            target = d3.zoomIdentity

                .translate(

                    w / 2 - k * pusatBaru[0],

                    h / 2 - k * pusatBaru[1]

                )

                .scale(k);

        }

        svg.call(
            zoom.transform,
            target
        );

        update();

        gambarLabelKota();

        gambarLabelPerairan();

    }

    // =====================================================

    // EVENT FILTER
    // =====================================================

    for (const id of [

        'pk-moda',
        'pk-prov',
        'pk-sektor',
        'pk-komoditas',
        'pk-jarak'

    ]) {

        select(id).addEventListener('change', () => {

            if (id === 'pk-sektor') {

                isiKomoditas();

            }

            if (
                id === 'pk-komoditas'
                || id === 'pk-sektor'
            ) {

                const dropdown = select('pk-komoditas');

                const key = dropdown.value;

                if (key) {

                    pencarianAktif = {

                        jenis: 'komoditas',

                        key,

                        nama:
                            dropdown.selectedOptions[0]
                                ?.textContent.trim() || key

                    };

                    searchInput.value =
                        pencarianAktif.nama;

                } else if (
                    pencarianAktif?.jenis === 'komoditas'
                ) {

                    pencarianAktif = null;

                    searchInput.value = '';

                }

            }

            selected = null;
            selectedWilayah = null;

            update();

            tutupHasil();

            if (pencarianAktif) {

                fokusSeluruhRute(shown());

            }

        });

    }

    // =====================================================
    // RESET SELURUH FILTER
    // =====================================================


    // IAS RESET LAYER V14
    // Kembalikan pengaturan layer ke kondisi awal.
    // Gunakan event handler yang sudah tersedia.

    select('pk-reset-filter').addEventListener(
        'click',
        () => {

            const facilityEnabled =
                select('pk-facility-enabled');

            const facilitySource =
                select('pk-facility-source');

            const spatialRadius =
                select('pk-spatial-radius');

            // RESET FASILITAS

            facilityEnabled.checked = false;

            facilitySource.value = 'SEMUA';

            document.querySelectorAll(
                '[data-pk-facility-mode]'
            ).forEach(input => {
                input.checked = input.defaultChecked;
            });

            facilityEnabled.dispatchEvent(
                new Event('change', {
                    bubbles: true
                })
            );

            // RESET RADIUS ANALISIS

            spatialRadius.value = '50';

            // Handler reset asli akan menjalankan
            // update peta setelah listener ini.

        },
        true
    );

    // END IAS RESET LAYER V14


    select('pk-reset-filter')

        .addEventListener('click', () => {

            for (const id of [

                'pk-moda',

                'pk-prov',

                'pk-sektor',

                'pk-komoditas',

                'pk-jarak'

            ]) {

                // Moda terkunci berdasarkan
                // hak akses tidak diubah.

                if (!select(id).disabled) {

                    select(id).value = '';

                }

            }

            enabled.clear();

            classes.forEach(k => enabled.add(k));

            select('pk-klas')

                .querySelectorAll('button')

                .forEach(b => {

                    b.setAttribute(
                        'aria-pressed',
                        'true'
                    );

                });

            isiKomoditas();

            selected = null;

            selectedWilayah = null;

            searchInput.value = '';

            pencarianAktif = null;

            tutupHasil();

            select('pk-visual-mode').value = 'moda';

            select('pk-kota').value = 'otomatis';

            select('pk-perairan').value = 'otomatis';

            if (geo) {

                update();

                gambarLabelKota();

                gambarLabelPerairan();

                svg.interrupt()

                    .transition()

                    .duration(500)

                    .call(
                        zoom.transform,
                        d3.zoomIdentity
                    );

            }

        });

    // =====================================================
    // EVENT LABEL
    // =====================================================

    pasangFilterPeriodePengajuan();

    pasangModeVisualisasi();

    if (monitoringIntram) {

        document.getElementById('pk-status-monitoring')
            ?.addEventListener('change', () => {
                update();
            });

        document.getElementById('pk-monitoring-mode')
            ?.addEventListener('change', () => {
                update();
            });

        select('pk-reset-filter').addEventListener(
            'click',
            () => {
                document.getElementById(
                    'pk-status-monitoring'
                ).value = '';

                document.getElementById(
                    'pk-monitoring-mode'
                ).value = 'status';
            },
            true
        );
    }

    if (monitoringIntram) {

        document.getElementById('pk-status-monitoring')
            ?.addEventListener('change', () => {
                update();
            });

        document.getElementById('pk-monitoring-mode')
            ?.addEventListener('change', () => {
                update();
            });

        select('pk-reset-filter').addEventListener(
            'click',
            () => {
                document.getElementById(
                    'pk-status-monitoring'
                ).value = '';

                document.getElementById(
                    'pk-monitoring-mode'
                ).value = 'status';
            },
            true
        );
    }

    // IAS INTERACTIVE DETAIL CARD

    let iasInteractiveCard = null;

    if (window.IASInteractiveDetailCard) {

        try {

            iasInteractiveCard =

                window.IASInteractiveDetailCard.create({

                    warnaModa: warnaTooltipModa,

                    hideTooltip:
                        sembunyikanSmartTooltip,

                    getState: () => {

                        if (selected) {

                            return {

                                wilayah: null,

                                statistik: null,

                                rute: {

                                    asal:

                                        byId.get(selected.asal)
                                            ?.nama || 'Asal',

                                    tujuan:

                                        byId.get(selected.tujuan)
                                            ?.nama || 'Tujuan',

                                    laporan:

                                        selected.laporan || '-',

                                    moda:

                                        pkConnectionModeLabel(selected)

                                }

                            };

                        }

                        const wilayah =

                            selectedWilayah !== null

                                ? byId.get(selectedWilayah)

                                : null;

                        return {

                            wilayah,

                            rute: null,

                            statistik: wilayah

                                ? {
                                    ...statistikSmartTooltipWilayah(wilayah.id, shown()),
                                    rincianKomoditas: pkCommodityDetail(wilayah.id, shown())
                                }

                                : null

                        };

                    },

                    onWilayah: p => {

                        pilihWilayah(p);

                    },

                    onClose: () => {

                        selected = null;

                        selectedWilayah = null;

                        arahKonektivitas = 'semua';

                        update();

                    }

                });

        } catch (error) {

            console.warn(

                '[IAS] Interactive Detail Card:',

                error

            );

        }

    }


    // IAS CONNECTIVITY EXPORT

    // IAS V70B: export existing reference results and candidate facilities only.
    function pkExportReferenceDetails(j) {
        const refs = [];
        const add = (service, text) => {
            const value = String(text || '').trim().slice(0,4000);
            if (value) refs.push({service, detail:value});
        };
        const plain = html => {
            const t = document.createElement('template');
            t.innerHTML = html || '';
            return [...t.content.querySelectorAll('b,small,summary')].map(n=>n.textContent.trim()).filter(Boolean).join(' | ');
        };
        if (Number(j.mainMode) === 2) {
            const r = pkSea52Refs.get(pkCompareKey(j));
            if (!r) add('Laut','Referensi belum diperiksa dalam sesi ini.');
            else {
                add('BIG / ASDP',pkFerry37Result(j,r.big,r.ports,r.asdp));
                add('Perintis TA 2026',pkPerintis51Text(j,r.perintis,r.perintisShips));
                add('Rede TA 2026',plain(pkRede54Html(j,r.rede)));
                add('Tol Laut historis 2025',plain(pkTol55Html(j,r.tol55)));
                add('Ternak historis 2025',plain(pkTernak56Html(j,r.ternak56)));
            }
        } else if (Number(j.mainMode) === 3 || Number(j.mainMode) === 4) {
            const air = Number(j.mainMode) === 3;
            const state = air ? pkAir63Data.get(pkAir63Key(j)) : pkRail64Data.get(pkRail64Key(j));
            add(air?'Penerbangan TA 2026':'KA perintis KM 6/2025',state?.busy?'Sedang diperiksa.':state?.html?plain(state.html):'Referensi belum diperiksa dalam sesi ini.');
        }
        return refs;
    }
    function pkExportCandidateFacilities(j) {
        const seen = new Set(), out = [];
        for (const p of [j.pair,...(j.candidates||[]).slice(0,9)]) {
            if (!p?.a || !p?.b) continue;
            for (const [side,f,origin] of [['asal',p.a,j.origin],['tujuan',p.b,j.destination]]) {
                const key = JSON.stringify([side,f.id]);
                if (seen.has(key)) continue;
                seen.add(key);
                const distance = pkFacilityDistanceKm(origin,f);
                out.push({side, name:String(f.nama||'-').slice(0,250), source:String(f.sumber||'-').slice(0,250), km:distance!=null&&Number.isFinite(Number(distance))&&Number(distance)>=0?Math.round(Number(distance)*1000)/1000:null, selected:String(f.id)===String(side==='asal'?j.pair.a.id:j.pair.b.id)});
            }
        }
        return out.slice(0,20);
    }

    // IAS V69: export spatial journey snapshot without network or routing calls.
    function pkExportJourneyDetails(rows) {
        const groups = new Map();
        for (const r of rows) {
            const key = pkJourneyKey(r);
            if (!groups.has(key)) groups.set(key, []);
            groups.get(key).push(r);
        }
        const out = [];
        for (const members of groups.values()) {
            const id = Number(members[0].id_hubungan);
            const modes = [...new Set(members.map(r => Number(r.id_moda)))];
            if (!Number.isSafeInteger(id) || id < 1 || modes.length !== 2 || !modes.includes(1) || !modes.some(m => [2,3,4].includes(m))) continue;
            try {
                const j = pkBuildJourney(members);
                if (!j) continue;
                const km = (a,b) => {
                    const n = pkFacilityDistanceKm(a,b);
                    return n != null && Number.isFinite(Number(n)) && Number(n) >= 0 ? Math.round(Number(n)*1000)/1000 : null;
                };
                const name = p => String(p?.nama || '-').slice(0,250);
                const radius = Number(j.radius);
                const item = {id_hubungan:id, radius:Number.isFinite(radius)&&radius>0?radius:null, status:'no_pair'};
                if (j.pair?.a && j.pair?.b) {
                    Object.assign(item, {
                        status:'pair',
                        metode:j.seaManual?'manual':j.accessCompared?'screening':'geografis',
                        keberangkatan:name(j.pair.a), kedatangan:name(j.pair.b),
                        akses_awal:km(j.origin,j.pair.a), utama:km(j.pair.a,j.pair.b), akses_akhir:km(j.pair.b,j.destination)
                    });
                }
                if (item.status === 'pair') {
                    item.facilities = pkExportCandidateFacilities(j);
                    try { item.references = pkExportReferenceDetails(j); } catch (e) { item.references = [{service:'Referensi',detail:'Snapshot referensi belum tersedia.'}]; }
                }
                // IAS V70A: read existing session results only; no fetch.
                if (item.status === 'pair') {
                    item.routing = ['first','last'].map(leg => {
                        const payload = pkAccessPayload(j,leg);
                        const key = payload ? pkV58Key(j,payload) : null;
                        const entry = key ? pkV58Cache.get(key) : null;
                        const busy = key && pkV58Pending.has(key);
                        const fresh = entry && entry.until > Date.now();
                        const status = busy ? 'pending' : !entry ? 'missing' : !fresh ? 'expired' : !entry.ok ? 'failed' : entry.passed === true ? 'passed' : 'review';
                        return {leg,status,km:fresh&&!busy&&entry.ok&&Number.isFinite(entry.km)?entry.km:null,minutes:fresh&&!busy&&entry.ok&&Number.isFinite(entry.minutes)?entry.minutes:null,note:String(entry?.text||'Belum dihitung.').slice(0,500)};
                    });
                    const compare = pkCompareStates.get(pkCompareKey(j));
                    item.comparison_note = String(compare?.text || 'Belum dibandingkan.').slice(0,500);
                    item.comparison = compare?.busy ? [] : (compare?.rows || []).filter(r=>Number.isFinite(r.km)&&r.km>=0).slice(0,20).map(r=>({a:String(r.a||'-').slice(0,250),b:String(r.b||'-').slice(0,250),km:r.km}));
                }
                out.push(item);
            } catch (error) {
                // No synthetic distances or facilities if analysis cannot be reproduced.
                console.warn('[IAS] Export journey snapshot unavailable', id, error);
            }
        }
        return out;
    }

    function dataEksporKonektivitas() {

        // IAS V68A: export follows the active connection or node and existing filters.
        const filtered = shown();
        const rs = selected
            ? pkJourneyMembers(selected, filtered)
            : selectedWilayah !== null
                ? filtered.filter(r => cocokArahKonektivitas(r, selectedWilayah, arahKonektivitas))
                : filtered;
        const exportScope = selected
            ? 'Hubungan aktif: ' + (byId.get(selected.asal)?.nama || '-') + ' → ' + (byId.get(selected.tujuan)?.nama || '-') + ' (' + selected.laporan + ')'
            : selectedWilayah !== null
                ? 'Simpul aktif: ' + (byId.get(selectedWilayah)?.nama || '-') + ' | Arah: ' + arahKonektivitas
                : 'Seluruh data sesuai filter';

        const pilihan = id => {

            const input = select(id);

            return input.selectedOptions[0]
                ?.textContent.trim() || 'Semua';

        };

        const mode = modeVisualisasiAktif();

        const modeLabels = {
            moda: 'Moda transportasi',
            klasifikasi: 'Klasifikasi daerah',
            intensitas: 'Intensitas hubungan', status: 'Status pengajuan'
        };

        const periode = periodePengajuanAktif
            ? {
                awal: periodePengajuanAktif.awal,
                akhir: periodePengajuanAktif.akhir
            }
            : null;

        const filterText = [

            'Cakupan: ' + exportScope,

            'Periode: ' + (
                periode
                    ? periode.awal + ' s.d. ' + periode.akhir
                    : 'Semua periode'
            ),

            ...(monitoringIntram ? [
                'Status pengajuan: ' +
                    pilihan('pk-status-monitoring')
            ] : []),

            'Moda: ' + pilihan('pk-moda'),

            'Provinsi asal: ' + pilihan('pk-prov'),

            'Sektor: ' + pilihan('pk-sektor'),

            'Komoditas: ' + pilihan('pk-komoditas'),

            'Jarak: ' + pilihan('pk-jarak'),

            'Klasifikasi: ' + (
                [...enabled].join(', ') || 'Tidak ada'
            ),

            'Pencarian aktif: ' + (
                pencarianAktif?.nama ||
                pencarianAktif?.key ||
                '-'
            )

        ].join(' | ');

        function ranking(arah) {

            return buatPeringkatSimpul(rs, arah)
                .top.map(item => ({
                    nama: item.titik.nama,
                    hubungan: item.hubungan,
                    pasangan: item.pasangan.size,
                    laporan: item.laporan.size,
                    moda: item.moda.size
                }));

        }

        const data = rs.map(r => ({

            id_hubungan: r.id_hubungan,

            id: r.id,

            laporan: r.laporan,

            tanggal_pengajuan: r.tanggal_pengajuan,

            asal: r.asal,

            tujuan: r.tujuan,

            asal_nama: byId.get(r.asal)?.nama || '',

            asal_provinsi: byId.get(r.asal)?.provinsi || '',

            tujuan_nama: byId.get(r.tujuan)?.nama || '',

            tujuan_provinsi: byId.get(r.tujuan)?.provinsi || '',

            moda: r.moda,

            klasifikasi: r.klasifikasi,

            jarak: r.jarak,

            komoditas: komoditasTerfilter(r).map(k => ({

                id_entri: k.id_entri,

                nama: k.nama,

                satuan: k.satuan,

                jumlah: k.jumlah,

                sektor: k.sektor

            }))

        }));

        return {

            routes: data,

            analisisPerjalanan: pkExportJourneyDetails(rs),

            sektor: select('pk-sektor').value,

            komoditas: select('pk-komoditas').value,

            periode,

            mode,

            modeLabel: modeLabels[mode] || mode,

            filterText,

            topAsal: ranking('asal'),

            topTujuan: ranking('tujuan'),

            stats: {

                asal: new Set(rs.map(r => r.asal)).size,

                tujuan: new Set(rs.map(r => r.tujuan)).size,

                provinsi: new Set(

                    rs.map(r =>
                        byId.get(r.asal)?.provinsi
                    ).filter(Boolean)

                ).size,

                laporan: new Set(

                    rs.map(r => r.id)

                ).size,

                moda: new Set(

                    rs.map(r => r.id_moda)

                ).size

            }

        };

    }

    if (window.IASPetaExport) {

        window.IASPetaExport.create({

            url: @json(route('peta.export.xlsx')),

            csrf: @json(csrf_token()),

            beforeExport: () => {

                sembunyikanSmartTooltip();

                tutupHasil();

            },

            getData: dataEksporKonektivitas

        });

    } else {

        select('pk-export-button').disabled = true;

        console.warn('[IAS] Modul ekspor tidak tersedia.');

    }


    select('pk-kota').addEventListener(
        'change',
        gambarLabelKota
    );

    select('pk-perairan').addEventListener(
        'change',
        gambarLabelPerairan
    );

    // =====================================================
    // KONTROL ZOOM
    // =====================================================

    select('pk-plus').addEventListener('click', () => {

        svg.interrupt()

            .transition()

            .duration(250)

            .call(
                zoom.scaleBy,
                1.5
            );

    });

    select('pk-minus').addEventListener('click', () => {

        svg.interrupt()

            .transition()

            .duration(250)

            .call(
                zoom.scaleBy,
                1 / 1.5
            );

    });

    select('pk-reset').addEventListener('click', () => {

        svg.interrupt()

            .transition()

            .duration(500)

            .call(
                zoom.transform,
                d3.zoomIdentity
            );

    });

    // =====================================================
    // LOAD GEOJSON INDONESIA
    // =====================================================

    fetch(@json(asset('data/indonesia-provinsi.json')))

        .then(r => {

            if (!r.ok) {

                throw Error(
                    'GeoJSON tidak ditemukan'
                );

            }

            return r.json();

        })

        .then(g => {

            geo = g;

            render();

            if (typeof ResizeObserver !== 'undefined') {

                const observer = new ResizeObserver(
                    jadwalkanRender
                );

                observer.observe(svg.node());

            } else {

                window.addEventListener(
                    'resize',
                    jadwalkanRender
                );

            }

        })

        .catch(err => {

            select('pk-summary').textContent =
                'Data peta belum dapat dimuat.';

            select('pk-empty').style.display =
                'block';

            select('pk-empty').textContent =

                'Gagal memuat GeoJSON peta: '

                + err.message;

        });

})();
</script>




@endsection
