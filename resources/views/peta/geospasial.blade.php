


@extends('layouts.app')
@section('title', 'Peta Geospasial')
@section('heading', 'Peta Geospasial')
@section('subheading', 'Analisis konektivitas dan rekomendasi fasilitas transportasi')
@section('content')
<style>
.gs-shell {
        --navy:#10243e;
        --muted:#91a5bd;
        --line:#e2e9f1;
        font-family:Inter,'Barlow Semi Condensed',system-ui,sans-serif;
        color:#20334b
}
.gs-intro {
        display:flex;
        align-items:center;
        justify-content:space-between;
        gap:16px;
        padding:15px 19px;
        margin-bottom:15px;
        border:1px solid #d9e6f0;
        border-radius:14px;
        background:linear-gradient(115deg,#f5faff,#edf5fb)
}
.gs-intro strong {
        display:block;
        font-size:14px;
        color:#183a5c;
        margin-bottom:4px
}
.gs-intro p {
        font-size:12px;
        line-height:1.6;
        color:#60748c;
        margin:0
}
.gs-pill {
        flex-shrink:0;
        background:#e1f4ed;
        color:#137353;
        border:1px solid #c3e9d9;
        border-radius:100px;
        padding:7px 12px;
        font-size:11px;
        font-weight:700
}
.gs-layout {
        display:grid;
        grid-template-columns:322px minmax(0,1fr);
        height:min(810px,calc(100vh - 166px));
        min-height:640px;
        overflow:hidden;
        border-radius:17px;
        border:1px solid #d5e0eb;
        box-shadow:0 12px 38px rgba(16,36,62,.09)
}
.gs-sidebar {
        background:linear-gradient(175deg,#132b49 0%,#10243e 55%,#0d2037 100%);
        color:#fff;
        padding:21px 18px;
        overflow:auto;
        scrollbar-color:#516983 transparent;
        scrollbar-width:thin
}
.gs-eyebrow {
        font-size:10px;
        letter-spacing:.15em;
        font-weight:800;
        color:#8ed5ec;
        text-transform:uppercase;
        margin-bottom:8px
}
.gs-sidebar h2 {
        font-size:23px;
        letter-spacing:-.03em;
        line-height:1.15;
        margin:0 0 8px
}
.gs-sidebar p {
        font-size:12px;
        color:#b7c9dc;
        line-height:1.6;
        margin:0 0 12px
}
.gs-links {
        display:flex;
        flex-wrap:wrap;
        gap:7px;
        margin:14px 0 18px
}
.gs-links a {
        font-size:11px;
        text-decoration:none;
        color:#d9efff;
        background:#ffffff12;
        border:1px solid #ffffff23;
        border-radius:8px;
        padding:8px 10px
}
.gs-links a:hover {
        background:#ffffff23
}
.gs-section {
        font-size:10px;
        letter-spacing:.13em;
        text-transform:uppercase;
        font-weight:800;
        color:#91aeca;
        margin:21px 0 10px;
        display:flex;
        align-items:center;
        gap:9px
}
.gs-section:after {
        content:'';
        height:1px;
        flex:1;
        background:#ffffff1f
}
.gs-statgrid {
        display:grid;
        grid-template-columns:1fr 1fr;
        gap:8px
}
.gs-stat {
        padding:12px;
        border:1px solid #ffffff20;
        border-radius:11px;
        background:#ffffff0c
}
.gs-stat span {
        font-size:11px;
        display:block;
        color:#aec3d8;
        line-height:1.4
}
.gs-stat strong {
        font-size:21px;
        display:block;
        margin-top:5px;
        letter-spacing:-.04em;
        font-variant-numeric:tabular-nums
}
.gs-stat-wide {
        grid-column:1/-1;
        display:flex;
        align-items:center;
        justify-content:space-between;
        background:linear-gradient(105deg,#194b65,#155777);
        border-color:#2b7595
}
.gs-stat-wide strong {
        margin:0;
        color:#fff
}
.gs-footnote {
        font-size:10px!important;
        color:#9fb5cc!important;
        margin-top:9px!important
}
.gs-layer {
        display:flex;
        align-items:flex-start;
        gap:10px;
        padding:11px 12px;
        background:#ffffff0a;
        border:1px solid #ffffff1b;
        border-radius:10px;
        margin:7px 0;
        cursor:pointer
}
.gs-layer:hover {
        background:#ffffff14
}
.gs-layer input {
        accent-color:#44c6e7;
        margin-top:3px
}
.gs-layer strong {
        display:block;
        font-size:12px
}
.gs-layer small {
        display:block;
        font-size:10px;
        color:#9fb5cc;
        line-height:1.5;
        margin-top:4px
}
.gs-field {
        margin:13px 0
}
.gs-field label {
        display:block;
        font-size:11px;
        font-weight:750;
        color:#dce8f6;
        margin-bottom:7px
}
.gs-field select {
        width:100%;
        background:#1c3858;
        color:#f4f9ff;
        border:1px solid #49617c;
        border-radius:9px;
        padding:11px 12px;
        font:inherit;
        font-size:12px;
        outline:none
}
.gs-field select:focus {
        border-color:#7ccfeb;
        box-shadow:0 0 0 3px #62c7e524
}
.gs-field select:disabled {
        opacity:.45;
        cursor:not-allowed
}
.gs-field small {
        font-size:10px;
        color:#9fb5cc;
        line-height:1.5;
        display:block;
        margin-top:6px
}
.gs-summary {
        margin:12px 0;
        padding:12px 13px;
        background:#ffffff0d;
        border:1px solid #ffffff1d;
        border-radius:10px;
        color:#e2f2ff;
        font-size:12px;
        line-height:1.65
}
.gs-detail {
        background:#f9fbfe;
        color:#1e344e;
        border:1px solid #dce6f0;
        border-radius:12px;
        padding:15px;
        font-size:12px;
        line-height:1.6;
        max-height:320px;
        overflow:auto;
        overflow-wrap:anywhere
}
.gs-detail h3 {
        font-size:16px;
        margin:0 0 10px;
        line-height:1.3;
        letter-spacing:-.02em
}
.gs-detail p {
        margin:6px 0
}
.gs-detail dl {
        margin:0
}
.gs-detail dt {
        font-size:10px;
        text-transform:uppercase;
        letter-spacing:.055em;
        color:#70859b;
        font-weight:800;
        margin-top:11px
}
.gs-detail dd {
        margin:3px 0;
        color:#223c55
}
.gs-warning {
        color:#c62828!important;
        font-weight:800
}
.gs-mapbox {
        position:relative;
        overflow:hidden;
        background:radial-gradient(ellipse at 70% 30%,#e3f4f9 0%,#cce5f0 70%,#bcd9e8 100%)
}
#gs-map {
        width:100%;
        height:100%;
        display:block
}
.gs-land {
        fill:#f3ead2;
        stroke:#c6ba9b;
        stroke-width:.65;
        vector-effect:non-scaling-stroke
}
.gs-connection {
        fill:none;
        stroke:#277da7;
        stroke-opacity:.3;
        stroke-width:1.3;
        vector-effect:non-scaling-stroke;
        cursor:pointer
}
.gs-connection.gs-facility-link {
        stroke:#e2933e;
        stroke-dasharray:5 3;
        stroke-opacity:.46
}
.gs-connection.gs-highlight,.gs-connection:hover {
        stroke:#c76b13;
        stroke-opacity:1;
        stroke-width:2.8
}
.gs-recommend {
        stroke:#df8724;
        stroke-width:2.6;
        stroke-dasharray:6 4;
        vector-effect:non-scaling-stroke
}
.gs-recommend.gs-service {
        stroke:#17466c;
        stroke-width:3;
        stroke-dasharray:none
}
.gs-route-point {
        stroke:#fff;
        stroke-width:1.7;
        vector-effect:non-scaling-stroke
}
.gs-rail {
        fill:none;
        stroke:#586d7f;
        stroke-width:1;
        stroke-opacity:.5;
        stroke-dasharray:3 3;
        vector-effect:non-scaling-stroke
}
.gs-point {
        stroke:#fff;
        stroke-width:1;
        cursor:pointer;
        vector-effect:non-scaling-stroke
}
.gs-point:hover {
        stroke:#fff;
        stroke-width:2.5
}
.gs-mapbadge {
        position:absolute;
        top:17px;
        left:17px;
        z-index:2;
        background:#ffffffeb;
        border:1px solid #ffffff;
        color:#284660;
        border-radius:11px;
        padding:10px 13px;
        box-shadow:0 5px 22px #2949681b;
        pointer-events:none
}
.gs-mapbadge strong {
        font-size:12px;
        display:block
}
.gs-mapbadge small {
        font-size:10px;
        color:#748ba0
}
.gs-legend {
        position:absolute;
        bottom:17px;
        left:17px;
        z-index:2;
        background:#fffffff0;
        backdrop-filter:blur(14px);
        border:1px solid #ffffff;
        box-shadow:0 7px 25px #23465d24;
        color:#263d52;
        padding:12px 14px;
        border-radius:12px;
        font-size:11px;
        line-height:1.8;
        pointer-events:none;
        max-width:275px
}
.gs-legend-title {
        font-weight:800;
        margin-bottom:6px;
        font-size:11px
}
.gs-legend span.gs-dot {
        display:inline-block;
        width:9px;
        height:9px;
        border-radius:50%;
        margin-right:7px
}
.gs-legend small {
        display:block;
        border-top:1px solid #dbe4eb;
        padding-top:7px;
        margin-top:7px;
        color:#72869b;
        font-size:10px;
        line-height:1.45
}
.gs-zoom {
        position:absolute;
        bottom:17px;
        right:17px;
        z-index:3;
        display:grid;
        gap:6px;
        padding:5px;
        background:#ffffffeb;
        border:1px solid #fff;
        border-radius:12px;
        box-shadow:0 7px 25px #23465d24
}
.gs-zoom button {
        width:36px;
        height:36px;
        background:#fff;
        border:0;
        border-radius:8px;
        font-size:19px;
        color:#24435f;
        cursor:pointer
}
.gs-zoom button:hover {
        background:#eaf4fb
}
.gs-alert {
        position:absolute;
        top:18px;
        left:18px;
        right:18px;
        z-index:5;
        background:#fff9e8;
        border:1px solid #f0dbad;
        border-radius:10px;
        padding:12px;
        color:#775519;
        font-size:12px
}
.gs-city-dot {
        fill:#38546a;
        stroke:#fff;
        stroke-width:1;
        pointer-events:none;
        vector-effect:non-scaling-stroke
}
.gs-city-label {
        fill:#33495e;
        font-size:10px;
        font-weight:650;
        paint-order:stroke;
        stroke:#f1ead9;
        stroke-width:3px;
        stroke-linejoin:round;
        pointer-events:none
}
.gs-water-label {
        fill:#4286a6;
        font-size:12px;
        font-style:italic;
        letter-spacing:.06em;
        opacity:.82;
        paint-order:stroke;
        stroke:#d6eaf3;
        stroke-width:3px;
        pointer-events:none
}
.gs-mapcontrols {
        position:absolute;
        top:17px;
        right:17px;
        z-index:3;
        display:flex;
        gap:6px
}
.gs-mapcontrols select {
        background:#fffffff0;
        border:1px solid #d5e3ed;
        color:#284760;
        border-radius:9px;
        padding:9px 11px;
        font-size:11px;
        box-shadow:0 4px 18px #29496818;
        max-width:160px
}
@media(max-width:1000px) {
    .gs-layout {
            grid-template-columns:290px minmax(0,1fr)
    }
}
@media(max-width:820px) {
    .gs-layout {
            grid-template-columns:1fr;
            height:auto
    }
    .gs-sidebar {
            max-height:630px
    }
    .gs-mapbox {
            height:65vh;
            min-height:460px
    }
}
@media(max-width:520px) {
    .gs-intro {
            align-items:flex-start
    }
    .gs-pill {
            display:none
    }
    .gs-legend {
            max-width:195px;
            font-size:10px
    }
    .gs-mapcontrols {
            top:65px;
            left:17px;
            right:auto;
            flex-direction:column
    }
    .gs-mapbadge {
            right:17px
    }
    .gs-mapcontrols select {
            max-width:200px
    }
}

/* IAS GS.03 MAP LAYOUT */

.gs-layout {
    min-width: 0;
    min-height: 0;
}

.gs-layout.gs-sidebar-hidden {
    grid-template-columns: minmax(0,1fr) !important;
}

.gs-layout.gs-sidebar-hidden > .gs-sidebar {
    display: none !important;
}

.gs-mapbox {
    min-width: 0;
    min-height: 0;
    overflow: hidden;
}

/* Label geografis selalu otomatis.
   Elemen tetap tersedia untuk JavaScript. */

#gs-label-kota,
#gs-label-air {
    display: none !important;
}

.gs-mapcontrols {
    position: absolute;
    top: 17px;
    right: 17px;
    left: auto;
    display: flex;
    align-items: center;
    flex-direction: row;
    flex-wrap: wrap;
    justify-content: flex-end;
    gap: 6px;
    z-index: 12;
}

.gs-tool-button {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    min-height: 35px;
    padding: 8px 11px;
    border: 1px solid #d5e3ed;
    border-radius: 8px;
    background: #fffffff5;
    color: #284760;
    font-family: inherit;
    font-size: 11px;
    font-weight: 650;
    box-shadow: 0 4px 14px #29496812;
    cursor: pointer;
    white-space: nowrap;
    transition:
        background .15s,
        border-color .15s,
        color .15s;
}

.gs-tool-button:hover {
    background: #f1f7fa;
    border-color: #a9c8d9;
    color: #183653;
}

.gs-tool-button:focus-visible {
    outline: 2px solid #087f83;
    outline-offset: 2px;
}

.gs-tool-button svg {
    width: 16px;
    height: 16px;
    flex-shrink: 0;
    fill: none;
    stroke: currentColor;
    stroke-width: 1.7;
    stroke-linecap: round;
    stroke-linejoin: round;
}

.gs-tool-button[aria-pressed="true"] {
    background: #eaf5f3;
    border-color: #b4d9d2;
    color: #087f83;
}

.gs-mapbadge {
    max-width: calc(100% - 230px);
    box-sizing: border-box;
}

.gs-mapbadge strong,
.gs-mapbadge small {
    overflow-wrap: anywhere;
}

.gs-layout:fullscreen {
    width: 100%;
    height: 100%;
    max-width: none;
    max-height: none;
    margin: 0;
    padding: 0;
    border: 0;
    border-radius: 0;
    background: #d6eaf3;
    grid-template-rows: minmax(0,1fr);
    overflow: hidden;
}

.gs-layout:fullscreen > .gs-mapbox {
    height: 100%;
    width: 100%;
    max-height: none;
    min-height: 0;
    border: 0;
    border-radius: 0;
}

.gs-layout:fullscreen > .gs-sidebar {
    height: 100%;
    max-height: none;
    overflow-y: auto;
    box-sizing: border-box;
}

.gs-layout:fullscreen #gs-map {
    width: 100%;
    height: 100%;
    display: block;
}

.gs-layout:fullscreen .gs-mapcontrols {
    top: 17px;
    right: 17px;
    left: auto;
}

.gs-tool-notice {
    position: absolute;
    right: 17px;
    top: 63px;
    width: 245px;
    max-width: calc(100% - 34px);
    box-sizing: border-box;
    z-index: 15;
    padding: 10px 12px;
    border: 1px solid #efcf9e;
    border-radius: 7px;
    background: #fffaf0;
    color: #815c22;
    font-size: 11px;
    line-height: 1.5;
}

.gs-tool-notice[hidden] {
    display: none !important;
}

@media (max-width: 820px) {

    .gs-layout:not(:fullscreen) > .gs-mapbox {
        height: 65vh;
        min-height: 460px;
    }

    .gs-layout:fullscreen {
        grid-template-columns: minmax(0,1fr);
    }

    .gs-layout:fullscreen:not(.gs-sidebar-hidden) {
        grid-template-rows:
            minmax(0,40vh)
            minmax(0,1fr);
    }

}

@media (max-width: 620px) {

    .gs-mapcontrols {
        top: 17px;
        right: 12px;
        left: auto;
        flex-direction: row;
    }

    .gs-tool-button {
        width: 35px;
        height: 35px;
        padding: 8px;
    }

    .gs-tool-button span {
        display: none;
    }

    .gs-mapbadge {
        max-width: calc(100% - 115px);
    }

}


/* IAS GS.04 FACILITY MARKERS */

.gs-mk {
    cursor: pointer;
}

.gs-mk .gs-marker-icon {
    fill: none;
    stroke: #fff;
    stroke-width: 1.8;
    stroke-linecap: round;
    stroke-linejoin: round;
    pointer-events: none;
}

.gs-mk .gs-marker-selection {
    fill: none;
    stroke: #183653;
    stroke-width: 1.6;
    stroke-dasharray: 3 2;
    pointer-events: none;
}

.gs-mk .gs-marker-hit {
    fill: transparent;
    stroke: none;
    pointer-events: all;
}

.gs-mk:focus-visible {
    outline: none;
}

.gs-mk:focus-visible > circle.gs-point {
    stroke: #0f172a;
    stroke-width: 2.5;
}


/* IAS GS.05 INTERACTIVE CARD */

.gs-interactive-card {
    position: absolute;
    top: 65px;
    right: 17px;
    width: 340px;
    max-width: calc(100% - 34px);
    max-height: calc(100% - 100px);
    z-index: 18;
    display: flex;
    flex-direction: column;
    overflow: hidden;
    box-sizing: border-box;
    background: #fff;
    border: 1px solid #dce5ee;
    border-radius: 12px;
    color: #183653;
    box-shadow:
        0 12px 30px rgba(21,38,63,.16),
        0 2px 6px rgba(21,38,63,.06);
}

.gs-interactive-card[hidden] {
    display: none !important;
}

.gs-card-header {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 11px 13px;
    border-bottom: 1px solid #e9eef4;
    background: #fff;
    flex-shrink: 0;
}

.gs-card-icon {
    width: 32px;
    height: 32px;
    flex-shrink: 0;
    display: grid;
    place-items: center;
    background: #e5f3f1;
    color: #087f83;
    border-radius: 7px;
}

.gs-card-icon svg {
    width: 17px;
    height: 17px;
    fill: none;
    stroke: currentColor;
    stroke-width: 1.8;
    stroke-linecap: round;
    stroke-linejoin: round;
}

.gs-card-heading {
    flex: 1;
    min-width: 0;
}

.gs-card-heading strong {
    display: block;
    font-size: 10px;
    font-weight: 750;
    letter-spacing: .4px;
    color: #183653;
}

.gs-card-heading small {
    display: block;
    margin-top: 3px;
    font-size: 9px;
    color: #71849a;
}

.gs-card-close {
    width: 27px;
    height: 27px;
    display: grid;
    place-items: center;
    flex-shrink: 0;
    background: #f4f7fa;
    border: 1px solid #dce5ee;
    border-radius: 6px;
    color: #526b80;
    cursor: pointer;
}

.gs-card-close:hover {
    color: #be123c;
    background: #fff1f2;
    border-color: #fecdd3;
}

.gs-card-close:focus-visible {
    outline: 2px solid #087f83;
    outline-offset: 2px;
}

.gs-card-close svg {
    width: 14px;
    height: 14px;
    fill: none;
    stroke: currentColor;
    stroke-width: 1.8;
    stroke-linecap: round;
}

.gs-card-content {
    flex: 1;
    min-height: 0;
    overflow-y: auto;
    overflow-x: hidden;
    overscroll-behavior: contain;
    scrollbar-width: thin;
    scrollbar-color: #d4dfe8 transparent;
}

.gs-interactive-card #gs-detail {
    margin: 0 !important;
    padding: 13px !important;
    border: 0 !important;
    border-radius: 0 !important;
    background: #fff !important;
    box-shadow: none !important;
    max-height: none !important;
    overflow: visible !important;
    font-size: 11px;
    line-height: 1.65;
    overflow-wrap: anywhere;
}

.gs-interactive-card #gs-detail h3 {
    margin: 0 0 11px;
    color: #183653;
    font-size: 16px;
    line-height: 1.45;
    font-weight: 750;
}

.gs-interactive-card #gs-detail p {
    margin: 6px 0 10px;
    color: #526b80;
    font-size: 11px;
    line-height: 1.65;
}

.gs-interactive-card #gs-detail dl {
    display: grid;
    grid-template-columns:
        minmax(0,42%)
        minmax(0,58%);
    gap: 0;
    margin: 0;
}

.gs-interactive-card #gs-detail dt,
.gs-interactive-card #gs-detail dd {
    margin: 0;
    padding: 9px 7px;
    border-bottom: 1px solid #e9eef4;
    box-sizing: border-box;
    overflow-wrap: anywhere;
}

.gs-interactive-card #gs-detail dt {
    color: #71849a;
    font-size: 10px;
    font-weight: 550;
}

.gs-interactive-card #gs-detail dd {
    color: #183653;
    font-size: 11px;
    font-weight: 600;
}

.gs-interactive-card #gs-detail dd.gs-warning {
    background: #fff8e9;
    color: #a16207;
}

.gs-interactive-card #gs-detail dd:not(dt + dd) {
    grid-column: 1 / -1;
}

.gs-card-footer {
    flex-shrink: 0;
    padding: 9px 13px;
    background: #f8fafc;
    border-top: 1px solid #e9eef4;
    color: #71849a;
    font-size: 9px;
    line-height: 1.5;
}

.gs-sidebar-detail-hint {
    margin-top: 13px;
    padding: 11px;
    border: 1px dashed #cbd9e5;
    border-radius: 7px;
    font-size: 11px;
    line-height: 1.6;
}

.gs-card-reopen {
    margin-top: 8px;
    padding: 7px 10px;
    width: 100%;
    border: 1px solid #d5e3ed;
    border-radius: 6px;
    background: #fff;
    color: #284760;
    font-family: inherit;
    font-size: 11px;
    font-weight: 600;
    cursor: pointer;
}

.gs-card-reopen[hidden] {
    display: none !important;
}

@media (max-width: 820px) {

    .gs-interactive-card {
        right: 12px;
        max-width: calc(100% - 24px);
        width: 310px;
    }

}

@media (max-width: 520px) {

    .gs-interactive-card {
        left: 10px;
        right: 10px;
        width: auto;
        max-width: none;
    }

}


/* IAS GS.06 FACILITY SEARCH */

.gs-search-wrap {
    margin-top: 16px;
    min-width: 0;
}

.gs-search-input-wrap {
    display: flex;
    align-items: center;
    gap: 7px;
    padding: 0 9px;
    background: #fff;
    border: 1px solid #d5e3ed;
    border-radius: 8px;
}

.gs-search-input-wrap:focus-within {
    border-color: #087f83;
    box-shadow: 0 0 0 3px #087f8310;
}

.gs-search-input-wrap > svg {
    width: 16px;
    height: 16px;
    flex-shrink: 0;
    fill: none;
    stroke: #71849a;
    stroke-width: 1.8;
    stroke-linecap: round;
}

#gs-search {
    flex: 1;
    min-width: 0;
    width: 100%;
    padding: 11px 0;
    border: 0;
    outline: none;
    background: transparent;
    font: inherit;
    font-size: 11px;
    color: #183653;
    box-shadow: none;
}

.gs-search-clear {
    width: 23px;
    height: 23px;
    display: grid;
    place-items: center;
    flex-shrink: 0;
    border: 0;
    border-radius: 5px;
    background: #f0f4f7;
    color: #526b80;
    cursor: pointer;
}

.gs-search-clear svg {
    width: 13px;
    height: 13px;
    fill: none;
    stroke: currentColor;
    stroke-width: 1.8;
    stroke-linecap: round;
}

.gs-search-clear[hidden],
.gs-search-results[hidden] {
    display: none !important;
}

.gs-search-results {
    margin-top: 7px;
    overflow: hidden;
    border: 1px solid #dce5ee;
    border-radius: 8px;
    background: #fff;
}

.gs-search-count {
    padding: 9px 10px;
    font-size: 10px;
    color: #71849a;
    background: #f5f8fa;
    border-bottom: 1px solid #e9eef4;
    line-height: 1.5;
}

.gs-search-list {
    max-height: 280px;
    overflow-y: auto;
    overscroll-behavior: contain;
    scrollbar-width: thin;
}

.gs-search-result {
    width: 100%;
    display: flex;
    align-items: center;
    gap: 9px;
    padding: 10px;
    border: 0;
    border-bottom: 1px solid #edf1f5;
    background: #fff;
    text-align: left;
    color: #183653;
    font-family: inherit;
    cursor: pointer;
}

.gs-search-result:last-child {
    border-bottom: 0;
}

.gs-search-result:hover,
.gs-search-result:focus-visible {
    background: #eaf5f3;
    outline: none;
}

.gs-search-result[aria-current="true"] {
    background: #eaf5f3;
}

.gs-search-result-icon {
    width: 29px;
    height: 29px;
    display: grid;
    place-items: center;
    flex-shrink: 0;
    border-radius: 7px;
}

.gs-search-result-icon svg {
    width: 16px;
    height: 16px;
    stroke: #fff;
    fill: none;
    stroke-width: 1.8;
    stroke-linejoin: round;
    stroke-linecap: round;
}

.gs-search-result-info {
    flex: 1;
    min-width: 0;
    overflow-wrap: anywhere;
}

.gs-search-result-info strong {
    display: block;
    font-size: 11px;
    line-height: 1.45;
    font-weight: 650;
}

.gs-search-result-info small {
    display: block;
    margin-top: 3px;
    font-size: 9px;
    line-height: 1.5;
    color: #71849a;
}

.gs-search-result-arrow {
    width: 14px;
    height: 14px;
    flex-shrink: 0;
    fill: none;
    stroke: #71849a;
    stroke-width: 1.7;
    stroke-linecap: round;
    stroke-linejoin: round;
}

.gs-search-help {
    margin-top: 6px;
    font-size: 10px;
    line-height: 1.5;
    color: #71849a;
}


/* IAS GS.07 NEAREST FACILITY */

.gs-nearest-intro {
    padding: 10px;
    margin: 8px 0 12px;
    border: 1px solid #d7e5ee;
    border-radius: 8px;
    background: #f5f8fb;
    line-height: 1.6;
}

.gs-nearest-flow {
    position: relative;
    margin: 12px 0;
}

.gs-nearest-node {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    padding: 9px 0;
}

.gs-nearest-node-dot {
    width: 12px;
    height: 12px;
    margin-top: 5px;
    border-radius: 50%;
    flex-shrink: 0;
    border: 2px solid #fff;
    box-shadow: 0 0 0 1px #c5d3dd;
}

.gs-nearest-node-info {
    flex: 1;
    min-width: 0;
    overflow-wrap: anywhere;
}

.gs-nearest-node-info strong {
    display: block;
    font-size: 11px;
    color: #183653;
    line-height: 1.5;
}

.gs-nearest-node-info small {
    display: block;
    font-size: 9px;
    color: #71849a;
}

.gs-nearest-distance {
    margin: 0 0 0 5px;
    padding: 6px 0 6px 17px;
    border-left: 2px dashed #c5d3dd;
    color: #087f83;
    font-size: 10px;
    font-weight: 650;
}

.gs-nearest-section {
    margin-top: 13px;
    padding-top: 12px;
    border-top: 1px solid #e9eef4;
}

.gs-nearest-heading {
    display: block;
    margin-bottom: 8px;
    font-size: 11px;
    color: #183653;
    font-weight: 750;
}

.gs-nearest-option {
    display: flex;
    align-items: flex-start;
    gap: 8px;
    margin-bottom: 6px;
    padding: 9px;
    border: 1px solid #dce5ee;
    border-radius: 7px;
    background: #fff;
    cursor: pointer;
}

.gs-nearest-option:has(input:checked) {
    border-color: #93c9bd;
    background: #edf7f5;
}

.gs-nearest-option:has(input:disabled) {
    opacity: .55;
    cursor: not-allowed;
}

.gs-nearest-option input {
    margin: 3px 0 0;
    accent-color: #087f83;
    flex-shrink: 0;
}

.gs-nearest-option-info {
    flex: 1;
    min-width: 0;
    overflow-wrap: anywhere;
}

.gs-nearest-option-info strong {
    display: block;
    font-size: 11px;
    color: #183653;
}

.gs-nearest-option-info small {
    display: block;
    margin-top: 3px;
    font-size: 9px;
    color: #71849a;
}

.gs-nearest-km {
    white-space: nowrap;
    font-size: 10px;
    color: #087f83;
    font-weight: 700;
}

.gs-nearest-total {
    margin-top: 12px;
    padding: 12px;
    border: 1px solid #c5dfda;
    border-radius: 8px;
    background: #edf7f5;
}

.gs-nearest-total strong {
    display: block;
    margin: 5px 0;
    font-size: 23px;
    line-height: 1.2;
    color: #087f83;
}

.gs-nearest-total small {
    font-size: 10px;
    color: #526b80;
}

.gs-nearest-reset {
    width: 100%;
    margin-top: 9px;
    padding: 8px;
    border: 1px solid #cbdce8;
    border-radius: 6px;
    background: #fff;
    color: #284760;
    font-family: inherit;
    font-size: 11px;
    font-weight: 650;
    cursor: pointer;
}

.gs-nearest-note {
    margin-top: 12px;
    padding: 10px;
    background: #fff8e9;
    border: 1px solid #f1dfbb;
    border-radius: 7px;
    color: #815c22;
    font-size: 10px;
    line-height: 1.65;
}


/* IAS GS.08 GAP ANALYSIS */

.gs-gap-panel {
    margin-top: 14px;
    padding: 12px;
    background: #f8fafc;
    border: 1px solid #dce5ee;
    border-radius: 9px;
}

.gs-gap-panel[hidden],
.gs-gap-body[hidden] {
    display: none !important;
}

.gs-gap-toggle {
    display: flex;
    align-items: flex-start;
    gap: 8px;
    cursor: pointer;
}

.gs-gap-toggle input {
    margin-top: 4px;
    accent-color: #087f83;
}

.gs-gap-toggle strong {
    display: block;
    font-size: 12px;
    color: #183653;
}

.gs-gap-toggle small {
    display: block;
    margin-top: 4px;
    font-size: 10px;
    line-height: 1.5;
    color: #71849a;
}

.gs-gap-body {
    margin-top: 12px;
}

.gs-gap-stats {
    display: grid;
    grid-template-columns: repeat(2,minmax(0,1fr));
    gap: 7px;
    margin: 12px 0;
}

.gs-gap-stat {
    padding: 10px;
    background: #fff;
    border: 1px solid #dce5ee;
    border-radius: 7px;
    min-width: 0;
}

.gs-gap-stat span {
    display: block;
    font-size: 9px;
    color: #71849a;
    line-height: 1.5;
}

.gs-gap-stat strong {
    display: block;
    margin-top: 5px;
    font-size: 22px;
    line-height: 1.2;
    font-weight: 750;
    color: #183653;
}

.gs-gap-stat.gs-gap-in strong {
    color: #159b68;
}

.gs-gap-stat.gs-gap-out strong {
    color: #c2410c;
}

.gs-gap-stat.gs-gap-unknown strong {
    color: #64748b;
}

.gs-gap-list-heading {
    display: block;
    margin: 13px 0 7px;
    font-size: 11px;
    color: #183653;
    font-weight: 750;
}

.gs-gap-list {
    max-height: 300px;
    overflow-y: auto;
    overscroll-behavior: contain;
}

.gs-gap-result {
    display: flex;
    width: 100%;
    align-items: flex-start;
    gap: 8px;
    margin-bottom: 6px;
    padding: 9px;
    background: #fff;
    border: 1px solid #dce5ee;
    border-radius: 7px;
    text-align: left;
    font-family: inherit;
    cursor: pointer;
}

.gs-gap-result:hover,
.gs-gap-result:focus-visible {
    background: #edf7f5;
    border-color: #93c9bd;
    outline: none;
}

.gs-gap-result-info {
    flex: 1;
    min-width: 0;
    overflow-wrap: anywhere;
}

.gs-gap-result-info strong {
    display: block;
    color: #183653;
    font-size: 11px;
    line-height: 1.5;
}

.gs-gap-result-info small {
    display: block;
    color: #71849a;
    font-size: 9px;
    margin-top: 3px;
    line-height: 1.5;
}

.gs-gap-result-km {
    font-size: 10px;
    font-weight: 750;
    white-space: nowrap;
}

.gs-gap-result-dot {
    width: 9px;
    height: 9px;
    margin-top: 4px;
    border-radius: 50%;
    flex-shrink: 0;
}

.gs-gap-explanation {
    font-size: 10px;
    line-height: 1.65;
    color: #71849a;
    margin-top: 10px;
}

.gs-gap-layer circle {
    cursor: pointer;
}

.gs-gap-layer circle:focus-visible {
    outline: none;
    stroke: #183653;
    stroke-width: 3;
}

.gs-gap-detail-status {
    display: flex;
    align-items: center;
    gap: 8px;
    margin: 10px 0;
    padding: 10px;
    background: #f5f8fb;
    border: 1px solid #dce5ee;
    border-radius: 7px;
    font-weight: 650;
}

.gs-gap-legend {
    margin-top: 8px;
    padding-top: 8px;
    border-top: 1px solid #dce5ee;
}

.gs-gap-legend[hidden] {
    display: none !important;
}


/* IAS GS.09 LIVE STATISTICS */

.gs-live-stats {
    margin: 10px 0 14px;
    min-width: 0;
}

.gs-live-primary {
    display: grid;
    grid-template-columns: repeat(2,minmax(0,1fr));
    gap: 7px;
}

.gs-live-metric {
    padding: 11px;
    background: #fff;
    border: 1px solid #dce5ee;
    border-radius: 8px;
    min-width: 0;
}

.gs-live-metric span {
    display: block;
    color: #71849a;
    font-size: 9px;
    line-height: 1.55;
}

.gs-live-metric strong {
    display: block;
    margin-top: 6px;
    color: #183653;
    font-size: 23px;
    font-weight: 750;
    line-height: 1.2;
    font-variant-numeric: tabular-nums;
}

.gs-live-metric.gs-live-highlight {
    background: #edf7f5;
    border-color: #c5dfda;
}

.gs-live-metric.gs-live-highlight strong {
    color: #087f83;
}

.gs-live-coverage {
    margin: 11px 0;
}

.gs-live-coverage-head {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 7px;
    margin-bottom: 5px;
    font-size: 10px;
    color: #71849a;
}

.gs-live-coverage-head strong {
    color: #183653;
    font-variant-numeric: tabular-nums;
}

.gs-live-track {
    display: block;
    height: 6px;
    overflow: hidden;
    background: #e5edf3;
    border-radius: 5px;
}

.gs-live-fill {
    height: 100%;
    background: #087f83;
    border-radius: 5px;
    transition: width .2s ease;
}

.gs-live-details {
    margin-top: 9px;
    background: #fff;
    border: 1px solid #dce5ee;
    border-radius: 8px;
    overflow: hidden;
}

.gs-live-details > summary {
    padding: 10px;
    font-size: 11px;
    font-weight: 650;
    color: #183653;
    cursor: pointer;
    background: #f8fafc;
}

.gs-live-details-body {
    padding: 10px;
}

.gs-live-line {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
    padding: 7px 0;
    color: #526b80;
    font-size: 10px;
    border-bottom: 1px solid #edf1f5;
}

.gs-live-line:last-child {
    border-bottom: 0;
}

.gs-live-line strong {
    font-size: 12px;
    color: #183653;
    font-weight: 700;
    font-variant-numeric: tabular-nums;
}

.gs-live-chart {
    display: flex;
    height: 10px;
    overflow: hidden;
    border-radius: 6px;
    background: #e5edf3;
    margin: 6px 0 12px;
}

.gs-live-chart-segment {
    height: 100%;
    min-width: 0;
    flex-shrink: 0;
}

.gs-live-bar-row {
    margin-bottom: 10px;
}

.gs-live-bar-row:last-child {
    margin-bottom: 0;
}

.gs-live-bar-head {
    display: flex;
    align-items: center;
    gap: 6px;
    margin-bottom: 5px;
    color: #526b80;
    font-size: 10px;
}

.gs-live-bar-head strong {
    margin-left: auto;
    font-size: 11px;
    color: #183653;
}

.gs-live-color {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    flex-shrink: 0;
}

.gs-live-source {
    display: grid;
    gap: 5px;
}

.gs-live-note {
    font-size: 9px;
    line-height: 1.65;
    color: #71849a;
    margin: 10px 0 0;
}

.gs-live-empty {
    padding: 10px;
    margin: 8px 0;
    border: 1px dashed #cbd9e5;
    border-radius: 6px;
    color: #71849a;
    font-size: 10px;
    line-height: 1.6;
}

.gs-live-empty[hidden] {
    display: none !important;
}

.gs-live-subheading {
    display: block;
    margin: 12px 0 7px;
    padding-top: 10px;
    border-top: 1px solid #edf1f5;
    color: #183653;
    font-size: 11px;
    font-weight: 700;
}

@media (prefers-reduced-motion: reduce) {

    .gs-live-fill {
        transition: none;
    }

}


/* IAS GS.10 SIMPLIFIED UI */

.gs-sidebar {
    scrollbar-width: thin;
    scrollbar-color: #cbd9e5 transparent;
}

.gs-sidebar .gs-section {
    font-size: 10px;
    font-weight: 750;
    letter-spacing: .045em;
    color: #526b80;
}

.gs-sidebar .gs-search-wrap {
    margin-top: 5px;
    margin-bottom: 14px;
}

.gs-sidebar .gs-search-help {
    font-size: 10px;
}

.gs-sidebar .gs-live-stats {
    margin: 8px 0 12px;
}

.gs-sidebar .gs-live-primary {
    gap: 7px;
}

.gs-sidebar .gs-live-metric {
    padding: 10px;
}

.gs-sidebar .gs-live-metric strong {
    font-size: 21px;
}

.gs-sidebar .gs-live-metric span {
    font-size: 10px;
}

.gs-accordion {
    margin: 8px 0;
    min-width: 0;
    border: 1px solid #dce5ee;
    border-radius: 8px;
    background: #fff;
    overflow: hidden;
}

.gs-accordion > summary {
    list-style: none;
    display: flex;
    align-items: center;
    gap: 9px;
    padding: 11px 10px;
    color: #183653;
    background: #f8fafc;
    font-size: 11px;
    font-weight: 700;
    cursor: pointer;
    user-select: none;
}

.gs-accordion > summary::-webkit-details-marker {
    display: none;
}

.gs-accordion > summary:focus-visible {
    outline: 2px solid #087f83;
    outline-offset: -2px;
}

.gs-accordion[open] > summary {
    border-bottom: 1px solid #e9eef4;
}

.gs-accordion-symbol {
    width: 16px;
    height: 16px;
    display: grid;
    place-items: center;
    color: #087f83;
    flex-shrink: 0;
}

.gs-accordion-symbol svg,
.gs-accordion-chevron {
    width: 15px;
    height: 15px;
    fill: none;
    stroke: currentColor;
    stroke-width: 1.7;
    stroke-linecap: round;
    stroke-linejoin: round;
}

.gs-accordion-name {
    flex: 1;
    min-width: 0;
}

.gs-accordion-chevron {
    flex-shrink: 0;
    color: #71849a;
    transition: transform .15s ease;
}

.gs-accordion[open] .gs-accordion-chevron {
    transform: rotate(180deg);
}

.gs-accordion-body {
    padding: 10px;
    min-width: 0;
}

.gs-accordion-body > .gs-field:first-child {
    margin-top: 0;
}

.gs-accordion-body > .gs-field:last-child {
    margin-bottom: 0;
}

.gs-accordion-body .gs-gap-panel {
    padding: 0;
    margin: 0;
    background: transparent;
    border: 0;
    border-radius: 0;
}

.gs-accordion-body .gs-live-details {
    margin-top: 6px;
}

.gs-accordion-body .gs-live-details:first-child {
    margin-top: 0;
}

.gs-reset-wrap {
    margin: 12px 0 4px;
}

.gs-reset-button {
    width: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 10px;
    border: 1px solid #d5e3ed;
    border-radius: 7px;
    background: #fff;
    color: #284760;
    font-family: inherit;
    font-size: 11px;
    font-weight: 650;
    cursor: pointer;
}

.gs-reset-button:hover {
    background: #edf7f5;
    border-color: #93c9bd;
}

.gs-reset-button:focus-visible {
    outline: 2px solid #087f83;
    outline-offset: 2px;
}

.gs-reset-button svg {
    width: 15px;
    height: 15px;
    fill: none;
    stroke: currentColor;
    stroke-width: 1.7;
    stroke-linecap: round;
    stroke-linejoin: round;
}

.gs-legend-toggle {
    width: 100%;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
    padding: 0;
    border: 0;
    background: transparent;
    color: #183653;
    font-family: inherit;
    font-size: 10px;
    font-weight: 750;
    cursor: pointer;
    text-align: left;
}

.gs-legend-toggle svg {
    width: 13px;
    height: 13px;
    fill: none;
    stroke: currentColor;
    stroke-width: 1.8;
    stroke-linecap: round;
    stroke-linejoin: round;
    flex-shrink: 0;
}

.gs-legend-toggle[aria-expanded="true"] svg {
    transform: rotate(180deg);
}

.gs-legend-content {
    margin-top: 7px;
}

.gs-legend-content[hidden] {
    display: none !important;
}

.gs-legend.gs-legend-collapsed {
    min-width: 110px;
}

.gs-legend.gs-legend-collapsed
.gs-legend-toggle svg {
    transform: none;
}

.gs-sidebar-detail-hint {
    margin-top: 8px;
}

.gs-ui-note {
    margin: 10px 0 0;
    font-size: 10px;
    line-height: 1.6;
    color: #71849a;
}

@media (prefers-reduced-motion: reduce) {
    .gs-accordion-chevron {
        transition: none;
    }
}


/* IAS GS.11 EXPORT */

.gs-export-wrap {
    position: relative;
}

.gs-export-button {
    background: #183653;
    color: #fff;
    border-color: #183653;
}

.gs-export-button:hover {
    background: #284760;
    color: #fff;
}

.gs-export-button:disabled {
    cursor: wait;
    opacity: .65;
}

.gs-export-menu {
    position: absolute;
    right: 0;
    top: calc(100% + 7px);
    width: 215px;
    padding: 7px;
    background: #fff;
    border: 1px solid #dce5ee;
    border-radius: 9px;
    box-shadow: 0 10px 25px #18365320;
    z-index: 30;
}

.gs-export-menu[hidden] {
    display: none !important;
}

.gs-export-heading {
    padding: 7px 8px;
    color: #71849a;
    font-size: 9px;
    font-weight: 750;
    letter-spacing: .4px;
}

.gs-export-item {
    width: 100%;
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 10px 8px;
    border: 0;
    background: #fff;
    border-radius: 6px;
    text-align: left;
    color: #183653;
    font-family: inherit;
    font-size: 11px;
    cursor: pointer;
}

.gs-export-item:hover,
.gs-export-item:focus-visible {
    background: #edf7f5;
    outline: none;
}

.gs-export-item:disabled {
    opacity: .45;
    cursor: not-allowed;
}

.gs-export-item svg {
    width: 16px;
    height: 16px;
    flex-shrink: 0;
    fill: none;
    stroke: currentColor;
    stroke-width: 1.7;
    stroke-linecap: round;
    stroke-linejoin: round;
}

.gs-export-item span {
    flex: 1;
    min-width: 0;
}

.gs-mapbadge {
    max-width: calc(100% - 340px);
}

@media(max-width: 820px) {

    .gs-mapcontrols {
        gap: 5px;
    }

    .gs-mapcontrols .gs-tool-button {
        width: 35px;
        height: 35px;
        padding: 8px;
    }

    .gs-mapcontrols .gs-tool-button span {
        display: none;
    }

    .gs-mapbadge {
        max-width: calc(100% - 155px);
    }

}


/* IAS GSR.01 INDIVIDUAL MARKERS */

.gs-mk {
    cursor: pointer;
}

.gs-mk .gs-marker-main {
    transition: none;
}

.gs-mk .gs-marker-selection {
    fill: none;
    stroke: #183653;
    stroke-width: 1.5;
    stroke-dasharray: 3 2;
    pointer-events: none;
}

.gs-mk .gs-marker-hit {
    fill: transparent;
    stroke: none;
    pointer-events: all;
}

.gs-mk .gs-marker-icon {
    stroke: #fff;
    stroke-width: 1.8;
    fill: none;
    pointer-events: none;
}

.gs-mk:hover .gs-marker-main {
    stroke: #183653;
    stroke-width: 1.5;
}

.gs-mk:focus-visible .gs-marker-main {
    stroke: #183653;
    stroke-width: 2;
}

.gs-marker-selected .gs-marker-main {
    stroke: #fff;
    stroke-width: 1.5;
}


/* IAS GSR.04 CONNECTION RENDERER */

.gsr-relation {
    fill:none;
    stroke-width:1.7;
    stroke-opacity:.68;
    stroke-linecap:round;
    vector-effect:non-scaling-stroke;
    pointer-events:none;
}

.gsr-relation.is-muted {
    stroke-opacity:.09;
}

.gsr-relation.is-selected {
    stroke-width:2.8;
    stroke-opacity:1;
}

.gsr-relation-hit {
    fill:none;
    stroke:transparent;
    stroke-width:11;
    vector-effect:non-scaling-stroke;
    pointer-events:stroke;
    cursor:pointer;
}

.gsr-relation-group:hover .gsr-relation,
.gsr-relation-group:focus-visible .gsr-relation {
    stroke-opacity:1;
    stroke-width:2.8;
}

.gsr-region {
    cursor:pointer;
    outline:none;
}

.gsr-region-dot {
    stroke:#fff;
    stroke-width:1.3;
    vector-effect:non-scaling-stroke;
    pointer-events:none;
}

.gsr-region-hit {
    fill:transparent;
    stroke:none;
    pointer-events:all;
}

.gsr-region:hover .gsr-region-dot,
.gsr-region:focus-visible .gsr-region-dot {
    stroke:#183653;
    stroke-width:2;
}

.gsr-region.is-selected .gsr-region-dot {
    stroke:#183653;
    stroke-width:2.4;
}

.gsr-region.is-muted {
    opacity:.22;
}

.gsr-route-counter {
    padding:11px;
    margin:12px 0;
    background:#ffffff12;
    border:1px solid #ffffff24;
    border-radius:8px;
    font-size:11px;
    line-height:1.7;
}

.gsr-route-counter strong {
    display:block;
    font-size:24px;
    color:#fff;
    font-variant-numeric:tabular-nums;
}

.gsr-route-counter span {
    color:#c1d5e6;
}

.gsr-route-button {
    display:block;
    width:100%;
    padding:10px;
    margin:7px 0;
    text-align:left;
    border:1px solid #dce5ee;
    border-radius:7px;
    background:#fff;
    font:inherit;
    color:#183653;
    cursor:pointer;
    overflow-wrap:anywhere;
}

.gsr-route-button:hover,
.gsr-route-button:focus-visible {
    background:#edf5fa;
    border-color:#9ebbd1;
}

.gsr-route-button strong {
    display:block;
    font-size:11px;
    line-height:1.5;
}

.gsr-route-button small {
    display:block;
    font-size:10px;
    color:#64748b;
    margin-top:4px;
}

.gsr-region-summary {
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:8px;
    margin:10px 0;
}

.gsr-region-summary > div {
    border:1px solid #dce5ee;
    background:#f8fafc;
    border-radius:7px;
    padding:10px;
}

.gsr-region-summary strong {
    display:block;
    font-size:21px;
    color:#183653;
}

.gsr-region-summary span {
    font-size:10px;
    color:#64748b;
}

.gsr-status-legend {
    display:grid;
    gap:4px;
    margin:7px 0;
    padding:7px 0;
    border-top:1px solid #e2e8f0;
}

.gsr-status-legend > div {
    display:flex;
    gap:8px;
    align-items:center;
    font-size:10px;
}

.gsr-status-legend svg {
    width:30px;
    height:10px;
    flex-shrink:0;
}

.gsr-clear-focus {
    width:100%;
    border:1px solid #dce5ee;
    background:#f8fafc;
    color:#183653;
    padding:9px;
    border-radius:7px;
    font:inherit;
    cursor:pointer;
    margin-top:10px;
}


/* IAS GSR.04 FIX.03 COMPACT LEGEND */

.gs-mapbox .gs-legend {

    position: absolute !important;

    top: auto !important;

    bottom: 17px !important;

    left: 17px !important;

    right: auto !important;

    width: 225px !important;

    min-width: 0 !important;

    max-width: calc(100% - 85px) !important;

    max-height: calc(100% - 85px) !important;

    padding: 9px 11px !important;

    margin: 0 !important;

    background: rgba(255,255,255,.98) !important;

    border: 1px solid #dce5ee !important;

    border-radius: 9px !important;

    box-sizing: border-box !important;

    overflow: hidden !important;

    box-shadow: 0 3px 12px rgba(15,23,42,.07) !important;

    transition: width .15s ease;

}

.gs-mapbox .gs-legend.gsr-legend-small {

    width: 137px !important;

    min-width: 0 !important;

    padding: 8px 10px !important;

}

.gs-mapbox .gs-legend .gsr-legend-button {

    display: flex !important;

    width: 100% !important;

    min-height: 22px !important;

    justify-content: space-between !important;

    align-items: center !important;

    gap: 9px !important;

    padding: 0 !important;

    margin: 0 !important;

    border: 0 !important;

    background: transparent !important;

    color: #183653 !important;

    font-family: inherit !important;

    font-size: 11px !important;

    font-weight: 700 !important;

    text-align: left !important;

    cursor: pointer;

}

.gs-mapbox .gs-legend .gsr-legend-chevron {

    display: block;

    width: 14px;

    height: 14px;

    flex-shrink: 0;

    fill: none;

    stroke: currentColor;

    stroke-width: 1.8;

    stroke-linecap: round;

    stroke-linejoin: round;

    transform: rotate(180deg);

}

.gs-mapbox .gs-legend.gsr-legend-small
.gsr-legend-chevron {

    transform: rotate(0deg);

}

.gs-mapbox .gs-legend .gsr-legend-body {

    max-height: 220px !important;

    overflow-y: auto !important;

    overflow-x: hidden !important;

    scrollbar-width: thin;

    padding-top: 7px;

    margin-top: 7px;

    border-top: 1px solid #e2e8f0;

    font-size: 10px;

    line-height: 1.5;

}

.gs-mapbox .gs-legend.gsr-legend-small
.gsr-legend-body {

    display: none !important;

}

.gs-mapbox .gs-legend .gsr-status-legend {

    padding: 5px 0 !important;

    margin: 0 0 6px !important;

    border-top: none !important;

    gap: 4px !important;

}

.gs-mapbox .gs-legend
.gsr-status-legend > div {

    font-size: 10px !important;

}

.gs-mapbox .gs-legend
.gsr-status-legend small {

    font-size: 9px !important;

    line-height: 1.4 !important;

}

.gs-mapbox .gs-legend .gsr-legend-button:focus-visible {

    outline: 2px solid #1688dc;

    outline-offset: 3px;

    border-radius: 4px;

}

@media (max-width: 820px) {

    .gs-mapbox .gs-legend {

        bottom: 12px !important;

        left: 12px !important;

        width: 200px !important;

    }

    .gs-mapbox .gs-legend.gsr-legend-small {

        width: 127px !important;

    }

    .gs-mapbox .gs-legend .gsr-legend-body {

        max-height: 150px !important;

    }

}

/* END IAS GSR.04 FIX.03 COMPACT LEGEND */


/* IAS GSR.05 FILTER INTEGRATION */

.gs-layout .gs-sidebar {
    background:#fff !important;
    color:#334155 !important;
    padding:16px !important;
    border-right:1px solid #dce5ee;
    scrollbar-width:thin;
    scrollbar-color:#cbd5e1 transparent;
}

.gs-sidebar h2,
.gs-sidebar h3,
.gs-sidebar h4 {
    color:#183653 !important;
}

.gs-sidebar h2 {
    font-size:20px !important;
    line-height:1.3 !important;
    margin:7px 0 !important;
}

.gs-sidebar p,
.gs-sidebar label,
.gs-sidebar small {
    color:#526b80 !important;
}

.gs-sidebar .gs-eyebrow {
    color:#087f83 !important;
    font-size:9px !important;
    letter-spacing:1px;
}

.gs-sidebar .gs-links {
    display:none !important;
}

.gs-sidebar .gs-section {
    color:#526b80 !important;
}

.gs-sidebar .gs-field {
    margin:8px 0 !important;
}

.gs-sidebar .gs-field label {
    display:block;
    font-weight:650;
    font-size:11px;
    color:#334155 !important;
    margin-bottom:5px;
}

.gs-sidebar select,
.gs-sidebar input[type="text"],
.gs-sidebar input[type="search"] {
    width:100%;
    box-sizing:border-box;
    min-height:34px;
    border:1px solid #d5e1eb !important;
    background:#f8fafc !important;
    color:#183653 !important;
    border-radius:6px !important;
    font-size:11px !important;
}

.gs-sidebar select:focus,
.gs-sidebar input:focus {
    outline:2px solid #b8ded8;
    outline-offset:1px;
}

.gs-sidebar select option {
    color:#183653;
    background:white;
}

.gs-sidebar .gs-layer {
    color:#334155 !important;
}

.gs-sidebar .gs-accordion {
    background:#fff !important;
    color:#334155 !important;
    border:1px solid #dce5ee !important;
}

.gs-sidebar .gs-accordion > summary {
    color:#183653 !important;
    background:#f8fafc !important;
}

.gs-sidebar .gs-live-details {
    color:#334155 !important;
}

.gs-sidebar .gsr-route-counter {
    margin:9px 0 12px !important;
    background:#edf7f5 !important;
    border:1px solid #c5dfda !important;
    color:#334155 !important;
    border-radius:8px;
}

.gs-sidebar .gsr-route-counter strong {
    color:#087f83 !important;
    font-size:25px;
}

.gs-sidebar .gsr-route-counter span {
    color:#526b80 !important;
}

.gs-sidebar .gs-search-help,
.gs-sidebar .gs-sidebar-detail-hint,
.gs-sidebar #gs-summary {
    color:#64748b !important;
}

.gsr-filter-panel {
    display:grid;
    gap:8px;
    margin:10px 0;
}

.gsr-filter-panel .gs-field {
    margin:0 !important;
    min-width:0;
}

.gsr-filter-heading {
    font-size:10px;
    letter-spacing:.5px;
    color:#526b80;
    font-weight:750;
    text-transform:uppercase;
    padding:8px 0 2px;
}

.gsr-filter-description {
    font-size:10px;
    line-height:1.5;
    color:#64748b;
    margin:0;
}

.gsr-filter-panel select {
    text-overflow:ellipsis;
}

.gsr-reference-details {
    border:1px solid #dce5ee;
    border-radius:8px;
    background:#fff;
    margin-top:9px;
    overflow:hidden;
}

.gsr-reference-details > summary {
    display:flex;
    align-items:center;
    gap:8px;
    padding:11px;
    background:#f8fafc;
    color:#183653;
    font-size:11px;
    font-weight:700;
    cursor:pointer;
    list-style:none;
}

.gsr-reference-details > summary::-webkit-details-marker {
    display:none;
}

.gsr-reference-details > summary svg {
    width:14px;
    height:14px;
    fill:none;
    stroke:currentColor;
    stroke-width:1.8;
    margin-left:auto;
}

.gsr-reference-details[open] > summary svg {
    transform:rotate(180deg);
}

.gsr-reference-body {
    padding:10px;
}

.gs-sidebar [hidden] {
    display:none !important;
}

/* END GSR.05 FILTER INTEGRATION */


/* IAS GSR.05B SIDEBAR CONSOLIDATION */

.gs-layout .gs-sidebar {
    padding:12px !important;
}

.gs-sidebar .gs-eyebrow {
    font-size:9px !important;
    margin:0 0 4px !important;
}

.gs-sidebar h2 {
    font-size:18px !important;
    margin:4px 0 7px !important;
}

.gs-sidebar .gsr-filter-panel {
    gap:6px !important;
    margin:6px 0 !important;
}

.gs-sidebar .gsr-route-counter {
    margin:0 0 3px !important;
    padding:0 !important;
    border:0 !important;
    background:transparent !important;
}

.gsr-counter-grid {
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:6px;
}

.gsr-counter-item {
    background:#edf7f5;
    border:1px solid #d2e5df;
    border-radius:7px;
    padding:8px 10px;
    line-height:1.3;
}

.gsr-counter-item:nth-child(2) {
    background:#f4f7fa;
    border-color:#dce5ee;
}

.gs-sidebar .gsr-counter-item strong {
    font-size:23px !important;
    margin-top:3px;
    line-height:1.2;
}

.gs-sidebar .gsr-counter-item:nth-child(2) strong {
    color:#183653 !important;
}

.gsr-counter-item span {
    font-size:10px;
}

.gsr-counter-status {
    display:flex;
    flex-wrap:wrap;
    gap:5px 9px;
    padding:6px 2px;
    font-size:9px;
    font-weight:600;
}

.gs-sidebar .gsr-filter-heading {
    padding:5px 0 1px !important;
    margin:0 !important;
    font-size:9px !important;
}

.gs-sidebar .gs-field label {
    font-size:10px !important;
    margin-bottom:3px !important;
}

.gs-sidebar .gs-field select {
    min-height:32px !important;
    height:34px !important;
    padding-top:5px !important;
    padding-bottom:5px !important;
}

.gs-sidebar .gsr-filter-description {
    font-size:10px !important;
    line-height:1.4;
}

.gsr-radius-panel {
    border:1px solid #dce5ee;
    border-radius:7px;
    padding:8px;
    background:#f8fafc;
}

.gsr-radius-panel > label {
    display:block;
    font-size:10px;
    font-weight:700;
    margin-bottom:7px;
    color:#334155;
}

.gsr-radius-options {
    display:grid;
    grid-template-columns:repeat(5,minmax(0,1fr));
    gap:4px;
}

.gsr-radius-options button {
    padding:7px 2px;
    border:1px solid #d5e1eb;
    border-radius:5px;
    background:#fff;
    color:#334155;
    font-family:inherit;
    font-size:10px;
    font-weight:650;
    cursor:pointer;
}

.gsr-radius-options button.is-active {
    background:#183653;
    color:#fff;
    border-color:#183653;
}

.gsr-radius-options button:focus-visible {
    outline:2px solid #1688dc;
    outline-offset:2px;
}

.gsr-radius-hint {
    margin:6px 0 0 !important;
    font-size:9px !important;
    color:#64748b !important;
    line-height:1.4;
}

.gsr-compact-reset {
    display:flex;
    align-items:center;
    justify-content:center;
    gap:7px;
    width:100%;
    min-height:32px;
    margin:5px 0;
    padding:6px;
    background:#fff;
    border:1px solid #d5e1eb;
    border-radius:6px;
    color:#334155;
    font-family:inherit;
    font-size:11px;
    cursor:pointer;
}

.gsr-compact-reset:hover {
    background:#edf5fa;
}

.gsr-compact-reset svg {
    width:14px;
    height:14px;
    fill:none;
    stroke:currentColor;
    stroke-width:1.7;
}

.gs-sidebar .gsr-reference-details {
    margin-top:5px !important;
}

.gs-sidebar .gsr-reference-details > summary {
    padding:9px !important;
    font-size:10px !important;
}

/* END IAS GSR.05B SIDEBAR CONSOLIDATION */


/* IAS GSR.06 RADIUS RESULT */

.gsr-radius-result {
    padding:11px;
    margin:9px 0;
    border:1px solid #dce5ee;
    border-radius:8px;
    background:#f8fafc;
    font-size:11px;
    line-height:1.5;
    color:#334155;
}

.gsr-radius-result-title {
    display:flex;
    justify-content:space-between;
    align-items:center;
    gap:7px;
    margin-bottom:9px;
    font-weight:750;
    color:#183653;
}

.gsr-radius-result-value {
    padding:4px 7px;
    border-radius:5px;
    background:#e6eef5;
    color:#183653;
    font-size:10px;
    white-space:nowrap;
}

.gsr-access-result {
    margin:7px 0;
    padding:9px;
    background:#fff;
    border:1px solid #dce5ee;
    border-radius:6px;
}

.gsr-access-result strong {
    display:block;
    color:#183653;
    font-size:11px;
    margin-bottom:4px;
}

.gsr-access-status {
    display:inline-flex;
    align-items:center;
    gap:5px;
    font-size:10px;
    font-weight:700;
}

.gsr-access-status::before {
    content:"";
    width:7px;
    height:7px;
    border-radius:50%;
    background:currentColor;
    flex-shrink:0;
}

.gsr-access-status.is-inside {
    color:#087f5b;
}

.gsr-access-status.is-outside {
    color:#b45309;
}

.gsr-access-status.is-unknown {
    color:#64748b;
}

.gsr-access-name {
    margin-top:5px;
    font-size:11px;
    font-weight:650;
    overflow-wrap:anywhere;
}

.gsr-access-note {
    color:#64748b;
    font-size:10px;
    line-height:1.5;
    margin-top:3px;
}

.gsr-access-warning {
    padding:9px;
    margin-top:8px;
    border:1px solid #f1d5ab;
    border-radius:6px;
    background:#fffbeb;
    color:#92400e;
    font-size:10px;
    line-height:1.5;
}

.gsr-access-success {
    padding:8px;
    margin-top:8px;
    border-radius:6px;
    background:#edf7f5;
    color:#087f5b;
    font-size:10px;
    line-height:1.5;
}

.gsr-radius-result details {
    margin-top:8px;
}

.gsr-radius-result summary {
    cursor:pointer;
    font-weight:650;
    font-size:10px;
    color:#526b80;
}

.gsr-radius-result ul {
    padding-left:17px;
    margin:6px 0;
}

.gsr-radius-result li {
    margin:4px 0;
    overflow-wrap:anywhere;
}


/* IAS GSR.07 GEOGRAPHIC RADIUS */

.gsr-radius-layer {
    pointer-events:none;
}

.gsr-geographic-radius {
    stroke-width:1.5px;
    stroke-dasharray:5 4;
    stroke-opacity:.85;
    fill-opacity:.09;
    vector-effect:non-scaling-stroke;
    pointer-events:none;
}

.gsr-radius-map-label {
    font-family:inherit;
    font-weight:700;
    text-anchor:middle;
    dominant-baseline:middle;
    paint-order:stroke fill;
    stroke:#fff;
    stroke-linejoin:round;
    pointer-events:none;
}

.gsr-radius-map-caption {
    display:flex;
    align-items:center;
    gap:7px;
    margin:7px 0;
    padding:7px 0;
    border-top:1px solid #dce5ee;
    font-size:10px;
    color:#526b80;
    line-height:1.4;
}

.gsr-radius-map-caption svg {
    width:22px;
    height:22px;
    flex-shrink:0;
}

.gsr-radius-map-caption[hidden] {
    display:none !important;
}

/* END IAS GSR.07 GEOGRAPHIC RADIUS */


/* IAS GSR.08 COMPACT DETAIL CARD */

.gsr-compact-detail {
    color:#334155;
    font-size:11px;
    line-height:1.5;
    overflow-wrap:anywhere;
}

.gsr-compact-detail h3 {
    margin:5px 0 7px !important;
    color:#183653;
    font-size:15px !important;
    line-height:1.4;
}

.gsr-card-meta {
    display:flex;
    justify-content:space-between;
    align-items:center;
    flex-wrap:wrap;
    gap:6px;
    margin-bottom:7px;
}

.gsr-card-report {
    font-size:10px;
    color:#64748b;
    font-weight:650;
}

.gsr-card-status {
    font-size:9px;
    font-weight:700;
    border-radius:4px;
    padding:4px 6px;
    background:#eef2f7;
    color:#475569;
}

.gsr-card-status.is-final {
    background:#e7f5ec;
    color:#087f5b;
}

.gsr-card-status.is-review {
    background:#fff3df;
    color:#92400e;
}

.gsr-card-status.is-srt {
    background:#e8eefb;
    color:#3454a1;
}

.gsr-card-route {
    display:grid;
    gap:5px;
    margin:7px 0 10px;
}

.gsr-card-route-node {
    display:flex;
    align-items:flex-start;
    gap:8px;
}

.gsr-card-route-node svg {
    width:15px;
    height:15px;
    color:#087f83;
    fill:none;
    stroke:currentColor;
    stroke-width:1.7;
    flex-shrink:0;
    margin-top:3px;
}

.gsr-card-route-node small {
    display:block;
    color:#64748b;
    font-size:9px;
}

.gsr-card-route-node strong {
    display:block;
    color:#183653;
    font-size:11px;
}

.gsr-card-tags {
    display:flex;
    flex-wrap:wrap;
    gap:5px;
    margin:9px 0;
}

.gsr-card-tag {
    display:inline-flex;
    align-items:center;
    gap:5px;
    padding:4px 7px;
    background:#f1f5f9;
    border:1px solid #e2e8f0;
    color:#334155;
    font-size:10px;
    font-weight:650;
    border-radius:5px;
}

.gsr-card-tag svg {
    width:13px;
    height:13px;
    fill:none;
    stroke:currentColor;
    stroke-width:1.6;
}

.gsr-card-heading {
    font-size:9px;
    font-weight:750;
    letter-spacing:.4px;
    color:#64748b;
    text-transform:uppercase;
    margin:11px 0 7px;
}

.gsr-card-facilities {
    border:1px solid #dce5ee;
    border-radius:7px;
    overflow:hidden;
}

.gsr-card-facility {
    padding:10px;
    background:#f8fafc;
}

.gsr-card-facility +
.gsr-card-facility {
    border-top:1px solid #dce5ee;
}

.gsr-card-facility-label {
    font-size:9px;
    font-weight:650;
    color:#64748b;
    margin-bottom:4px;
}

.gsr-card-facility-name {
    font-size:11px;
    font-weight:750;
    color:#183653;
    overflow-wrap:anywhere;
    margin-bottom:5px;
}

.gsr-card-facility-meta {
    display:flex;
    align-items:center;
    justify-content:space-between;
    flex-wrap:wrap;
    gap:4px;
}

.gsr-card-facility-meta strong {
    font-size:12px;
    color:#183653;
}

.gsr-card-source {
    font-size:9px;
    color:#64748b;
    margin-top:5px;
}

.gsr-card-distance {
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:8px;
    padding:8px 2px;
    color:#526b80;
}

.gsr-card-distance strong {
    font-size:17px;
    color:#183653;
}

.gsr-card-note {
    padding:8px;
    background:#fff8e8;
    border:1px solid #f0ddbd;
    border-radius:6px;
    color:#92400e;
    font-size:10px;
    margin:7px 0;
}

.gsr-card-fold {
    border:1px solid #dce5ee;
    border-radius:7px;
    margin:7px 0;
    overflow:hidden;
    background:#fff;
}

.gsr-card-fold > summary {
    display:flex;
    align-items:center;
    gap:7px;
    padding:9px 10px;
    cursor:pointer;
    font-size:11px;
    font-weight:650;
    color:#183653;
    background:#f8fafc;
    list-style:none;
}

.gsr-card-fold > summary::-webkit-details-marker {
    display:none;
}

.gsr-card-fold > summary svg {
    width:13px;
    height:13px;
    margin-left:auto;
    fill:none;
    stroke:currentColor;
    stroke-width:1.8;
    flex-shrink:0;
}

.gsr-card-fold[open] > summary svg {
    transform:rotate(180deg);
}

.gsr-card-fold-body {
    padding:9px;
}

.gsr-card-commodity {
    display:grid;
    grid-template-columns:minmax(0,1fr) auto;
    gap:7px;
    align-items:center;
    border-bottom:1px solid #edf2f7;
    padding:6px 0;
}

.gsr-card-commodity:last-child {
    border-bottom:0;
}

.gsr-card-commodity strong {
    color:#183653;
    font-size:10px;
}

.gsr-card-commodity small {
    display:block;
    color:#64748b;
    font-size:9px;
}

.gsr-card-commodity-value {
    font-weight:650;
    color:#334155;
    font-size:10px;
    text-align:right;
}

.gsr-card-fold-body ul {
    padding-left:16px;
    margin:3px 0;
}

.gsr-card-fold-body li {
    margin:5px 0;
    font-size:10px;
    color:#526b80;
}

.gsr-card-reset-pair {
    width:100%;
    border:1px solid #dce5ee;
    border-radius:6px;
    background:#f8fafc;
    color:#183653;
    font:inherit;
    padding:7px;
    cursor:pointer;
    margin-top:7px;
}

.gsr-card-disclaimer {
    color:#64748b;
    font-size:9px;
    line-height:1.5;
    margin-top:9px;
}

.gsr-compact-detail .gs-nearest-option {
    margin:5px 0 !important;
    padding:7px !important;
}

/* END IAS GSR.08 COMPACT DETAIL CARD */


/* IAS GSR.09 FIX.01 LEGEND TOGGLE */

.gs-mapbox .gs-legend {
    position:absolute !important;
    top:auto !important;
    left:17px !important;
    right:auto !important;
    bottom:17px !important;
    z-index:30 !important;
    pointer-events:auto !important;
    box-sizing:border-box !important;
    min-width:0 !important;
    height:auto !important;
    max-height:calc(100% - 80px) !important;
    overflow:hidden !important;
    background:#fff !important;
    border:1px solid #dce5ee !important;
    border-radius:9px !important;
    box-shadow:0 4px 15px rgba(24,54,83,.08);
}

.gs-mapbox .gs-legend[data-gsr-legend-open="0"] {
    width:138px !important;
    max-width:calc(100% - 34px) !important;
    padding:0 !important;
}

.gs-mapbox .gs-legend[data-gsr-legend-open="1"] {
    width:260px !important;
    max-width:calc(100% - 34px) !important;
    padding:0 !important;
}

.gs-mapbox .gs-legend .gs-legend-toggle {
    position:relative !important;
    display:flex !important;
    align-items:center !important;
    justify-content:space-between !important;
    width:100% !important;
    min-height:38px !important;
    padding:10px 12px !important;
    border:0 !important;
    background:#fff !important;
    color:#183653 !important;
    font-family:inherit !important;
    font-size:11px !important;
    font-weight:700 !important;
    cursor:pointer !important;
    pointer-events:auto !important;
    box-sizing:border-box !important;
}

.gs-mapbox .gs-legend .gs-legend-toggle:hover {
    background:#f4f8fb !important;
}

.gs-mapbox .gs-legend .gs-legend-toggle:focus-visible {
    outline:2px solid #087f83 !important;
    outline-offset:-3px !important;
}

.gs-mapbox .gs-legend .gs-legend-toggle svg {
    width:13px !important;
    height:13px !important;
    flex-shrink:0 !important;
    stroke:currentColor !important;
    stroke-width:1.8 !important;
    fill:none !important;
    pointer-events:none !important;
    transition:transform .15s ease;
}

.gs-mapbox .gs-legend[data-gsr-legend-open="1"]
.gs-legend-toggle svg {
    transform:rotate(180deg) !important;
}

.gs-mapbox .gs-legend[data-gsr-legend-open="0"]
.gs-legend-toggle svg {
    transform:rotate(0deg) !important;
}

.gs-mapbox .gs-legend [data-gsr-legend-content] {
    padding:9px 12px 12px !important;
    max-height:300px !important;
    overflow-y:auto !important;
    overscroll-behavior:contain;
    pointer-events:auto !important;
    box-sizing:border-box;
    border-top:1px solid #e2e8f0;
}

.gs-mapbox .gs-legend[data-gsr-legend-open="1"]
[data-gsr-legend-content] {
    display:block !important;
    visibility:visible !important;
    opacity:1 !important;
    height:auto !important;
    max-height:300px !important;
}

.gs-mapbox .gs-legend[data-gsr-legend-open="0"]
[data-gsr-legend-content] {
    display:none !important;
}

.gs-mapbox .gs-legend [data-gsr-legend-content][hidden] {
    display:none !important;
}

/* END IAS GSR.09 FIX.01 LEGEND TOGGLE */


/* IAS GSD.03B2 ROAD RENDERER */

.gsd-road-panel {
    padding:11px;
    margin:8px 0;
    border:1px solid #dce5ee;
    border-radius:8px;
    background:#f8fafc;
}

.gsd-road-panel[hidden],
.gsd-road-options[hidden],
.gsd-road-legend[hidden] {
    display:none !important;
}

.gsd-road-toggle {
    display:flex;
    align-items:flex-start;
    gap:8px;
    cursor:pointer;
    margin:0;
}

.gsd-road-toggle input {
    margin-top:3px;
    accent-color:#087f83;
}

.gsd-road-toggle strong {
    display:block;
    color:#183653;
    font-size:11px;
    font-weight:700;
}

.gsd-road-toggle small {
    display:block;
    margin-top:4px;
    font-size:10px;
    color:#64748b;
    line-height:1.5;
}

.gsd-road-options {
    padding-top:10px;
}

.gsd-road-options label {
    display:block;
    font-size:10px;
    color:#526b80;
    margin-bottom:5px;
}

.gsd-road-options select {
    width:100%;
    min-height:33px;
    border:1px solid #d5e3ec;
    border-radius:6px;
    background:#fff;
    color:#183653;
    font-size:11px;
    padding:6px 8px;
}

.gsd-road-status {
    margin-top:8px;
    color:#087f83;
    font-size:10px;
    line-height:1.5;
}

.gsd-road-note {
    margin:7px 0 0;
    color:#64748b;
    font-size:9px;
    line-height:1.6;
}

.gsd-road-hit {
    cursor:pointer;
}

.gsd-road:hover .gsd-road-visible {
    stroke-width:2.5;
    stroke-opacity:1;
}

.gsd-road-legend {
    margin-top:9px;
    padding-top:9px;
    border-top:1px solid #e2e8f0;
}

.gsd-road-legend-heading {
    font-size:10px;
    font-weight:700;
    color:#183653;
    margin-bottom:7px;
}

.gsd-road-legend-row {
    display:flex;
    align-items:center;
    gap:6px;
    margin-bottom:5px;
    font-size:10px;
    color:#334155;
}

.gsd-road-legend-line {
    display:block;
    width:20px;
    height:3px;
    border-radius:2px;
    flex-shrink:0;
}

/* END IAS GSD.03B2 ROAD RENDERER */


/* IAS GSD.04C ROAD RECOMMENDATION */

.gsd-access-card {
    color:#183653;
    font-size:11px;
    line-height:1.6;
}

.gsd-access-heading {
    margin-bottom:10px;
}

.gsd-access-heading strong {
    display:block;
    font-size:15px;
    line-height:1.5;
}

.gsd-access-heading small {
    display:block;
    color:#64748b;
    margin-top:3px;
    font-size:10px;
}

.gsd-access-meta {
    display:flex;
    flex-wrap:wrap;
    gap:5px;
    margin:9px 0;
}

.gsd-access-chip {
    display:inline-block;
    padding:4px 7px;
    border:1px solid #dce5ee;
    background:#f8fafc;
    border-radius:5px;
    color:#526b80;
    font-size:10px;
}

.gsd-access-endpoint {
    padding:10px;
    border:1px solid #dce5ee;
    border-radius:7px;
    margin-bottom:8px;
    background:#fff;
}

.gsd-access-label {
    font-size:10px;
    color:#64748b;
    font-weight:650;
}

.gsd-access-roadname {
    font-size:11px;
    font-weight:750;
    color:#183653;
    margin:6px 0;
    overflow-wrap:anywhere;
}

.gsd-access-value {
    display:flex;
    justify-content:space-between;
    align-items:center;
    gap:8px;
    margin:8px 0;
}

.gsd-access-value strong {
    font-size:18px;
    font-variant-numeric:tabular-nums;
}

.gsd-access-state {
    padding:4px 7px;
    border-radius:5px;
    font-size:9px;
    font-weight:700;
}

.gsd-access-in {
    background:#edf7f5;
    color:#087f83;
}

.gsd-access-out {
    background:#fff3e4;
    color:#a65318;
}

.gsd-access-unknown {
    background:#f1f5f9;
    color:#64748b;
}

.gsd-access-attributes {
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:7px;
    padding-top:8px;
    border-top:1px solid #e9eef4;
}

.gsd-access-attributes small {
    display:block;
    font-size:9px;
    color:#64748b;
}

.gsd-access-attributes b {
    display:block;
    margin-top:3px;
    font-size:11px;
}

.gsd-access-note {
    padding:10px;
    margin:8px 0;
    border:1px solid #ead8b6;
    border-radius:6px;
    background:#fffaf0;
    color:#815c22;
    font-size:10px;
    line-height:1.65;
}

.gsd-access-loading {
    padding:13px;
    border:1px solid #c5dfda;
    background:#edf7f5;
    border-radius:7px;
    color:#087f83;
}

.gsd-access-alternative {
    border-bottom:1px solid #e9eef4;
    padding:8px 0;
}

.gsd-access-alternative:last-child {
    border-bottom:0;
}

.gsd-access-alternative small {
    display:block;
    color:#64748b;
    margin-top:3px;
}

.gsd-access-retry {
    width:100%;
    border:1px solid #cbdce5;
    background:#fff;
    border-radius:6px;
    padding:8px;
    font:inherit;
    color:#183653;
    cursor:pointer;
}

.gsd-access-layer {
    pointer-events:none;
}

.gsd-access-line {
    stroke:#e67e22;
    stroke-width:2.5;
    stroke-dasharray:5 4;
    vector-effect:non-scaling-stroke;
    fill:none;
    pointer-events:none;
}

.gsd-access-point {
    fill:#e67e22;
    stroke:white;
    stroke-width:1.5;
    vector-effect:non-scaling-stroke;
    pointer-events:none;
}

.gsd-access-origin {
    fill:#183653;
    stroke:white;
    stroke-width:1.5;
    vector-effect:non-scaling-stroke;
    pointer-events:none;
}

/* END IAS GSD.04C ROAD RECOMMENDATION */


/* IAS GSD.05C LAND CLASSIFICATION */

.gsd-land-summary {
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:6px;
    margin:8px 0;
}

.gsd-land-cell {
    border:1px solid #dce5ee;
    border-radius:6px;
    padding:8px;
    background:#f8fafc;
    min-width:0;
}

.gsd-land-cell small {
    display:block;
    color:#64748b;
    font-size:9px;
    margin-bottom:3px;
}

.gsd-land-cell strong {
    display:block;
    color:#183653;
    font-size:10px;
    line-height:1.5;
    overflow-wrap:anywhere;
}

.gsd-land-message {
    grid-column:1/-1;
    padding:8px;
    background:#edf7f5;
    color:#087f83;
    border:1px solid #d0e7e1;
    border-radius:6px;
    font-size:10px;
    line-height:1.6;
}

.gsd-land-message[data-state="DIFFERENT_LAND_PART"] {
    background:#fff7e9;
    color:#925b18;
    border-color:#ead8b6;
}

.gsd-land-message[data-state="UNKNOWN"] {
    background:#f1f5f9;
    color:#526b80;
    border-color:#dce5ee;
}

.gsd-land-source {
    grid-column:1/-1;
    color:#64748b;
    font-size:9px;
}

/* IAS GSD.06E7D ROUTING LEGEND */

.gsd-routing-map-legend {
    margin-top: 8px;
    padding-top: 8px;
    border-top: 1px solid #dce5ee;
    color: #183653;
    font-size: 10px;
    line-height: 1.5;
}

.gsd-routing-map-legend[hidden] {
    display: none !important;
}

.gsd-routing-map-legend-heading {
    display: flex;
    align-items: center;
    gap: 7px;
    font-weight: 750;
}

.gsd-routing-map-legend-swatch {
    display: inline-block;
    width: 24px;
    min-width: 24px;
    height: 4px;
    border-radius: 3px;
    background: #2563eb;
    box-shadow: 0 0 0 1px #ffffff;
}

.gsd-routing-map-legend-source {
    display: block;
    margin-top: 5px;
    color: #526b80;
    font-size: 9px;
    overflow-wrap: anywhere;
}

.gsd-routing-map-legend-note {
    display: block;
    margin-top: 4px;
    font-size: 9px;
    color: #64748b;
}

/* END IAS GSD.06E7D ROUTING LEGEND */

/* END IAS GSD.05C LAND CLASSIFICATION */

/* IAS GSD.06E6 ROUTING DETAIL PANEL */

.gsd-routing-panel {
    display:block;
    padding:10px;
    margin:8px 0;
    border:1px solid #cbdce8;
    border-radius:8px;
    background:#f8fafc;
    color:#183653;
}

.gsd-routing-title {
    display:block;
    font-size:12px;
    font-weight:700;
    line-height:1.5;
}

.gsd-routing-subtitle,
.gsd-routing-attribution {
    display:block;
    margin-top:4px;
    color:#64748b;
    font-size:10px;
    line-height:1.5;
    overflow-wrap:anywhere;
}

.gsd-routing-status {
    padding:8px;
    margin:8px 0;
    border:1px solid #dce5ee;
    border-radius:6px;
    background:#f1f5f9;
    color:#526b80;
    font-size:10px;
    line-height:1.6;
}

.gsd-routing-status[data-state="ready"],
.gsd-routing-status[data-state="success"] {
    background:#edf7f5;
    color:#087f83;
    border-color:#d0e7e1;
}

.gsd-routing-status[data-state="loading"] {
    background:#edf4ff;
    color:#2457a6;
    border-color:#cbdcf4;
}

.gsd-routing-status[data-state="error"] {
    background:#fff1f2;
    color:#9f1239;
    border-color:#fecdd3;
}

.gsd-routing-button {
    display:block;
    width:100%;
    min-height:34px;
    padding:7px 10px;
    margin:7px 0 0;
    border:1px solid #087f83;
    border-radius:6px;
    background:#087f83;
    color:#fff;
    font-size:11px;
    font-weight:700;
    cursor:pointer;
    text-align:center;
}

.gsd-routing-button:hover:not(:disabled) {
    background:#076b70;
}

.gsd-routing-button:focus-visible {
    outline:2px solid #2563eb;
    outline-offset:2px;
}

.gsd-routing-button:disabled {
    opacity:.65;
    cursor:not-allowed;
}

.gsd-routing-secondary {
    background:#fff;
    color:#526b80;
    border-color:#cbd5e1;
}

.gsd-routing-secondary:hover:not(:disabled) {
    background:#eef4f8;
}

.gsd-routing-metrics {
    display:grid;
    grid-template-columns:repeat(2,minmax(0,1fr));
    gap:6px;
    margin:8px 0;
}

.gsd-routing-metric {
    padding:8px;
    background:#fff;
    border:1px solid #dce5ee;
    border-radius:6px;
}

.gsd-routing-metric small {
    display:block;
    font-size:9px;
    color:#64748b;
}

.gsd-routing-metric strong {
    display:block;
    margin-top:3px;
    font-size:14px;
    color:#183653;
    overflow-wrap:anywhere;
}

.gsd-routing-disclaimer {
    display:block;
    margin-top:8px;
    color:#64748b;
    font-size:9px;
    line-height:1.6;
}

/* END IAS GSD.06E6 ROUTING DETAIL PANEL */


/* IAS SIDEBAR STYLE V4 */

.gs-layer-section-v4 {
    padding:10px;
    margin:5px 0 8px;
    background:#f8fafc;
    border:1px solid #dce5ee;
    border-radius:9px;
}

.gs-layer-title-v4 {
    font-size:10px;
    font-weight:800;
    letter-spacing:.5px;
    text-transform:uppercase;
    color:#183653;
    margin-bottom:8px;
}

.gs-layer-section-v4 .gs-layer {
    padding:8px;
    margin:4px 0;
    background:#fff;
    border:1px solid #e2e8f0;
    border-radius:6px;
}

.gs-layer-section-v4 .gs-layer strong {
    color:#183653;
    font-size:11px;
}

.gs-layer-section-v4 .gs-layer small {
    font-size:9px;
    line-height:1.4;
}

.gs-layer-section-v4 input[type="checkbox"] {
    accent-color:#087f83;
    flex-shrink:0;
}

.gs-layer-section-v4 .gsd-road-panel {
    background:#fff;
    padding:8px;
    margin:4px 0;
}

.gs-layer-section-v4 [hidden] {
    display:none !important;
}


/* IAS SIDEBAR UI V7 */

.gs-layout {
    grid-template-columns: 310px minmax(0,1fr);
}

.gs-layout .gs-sidebar {
    padding: 16px !important;
    background: #f8fafc !important;
}

.gs-sidebar h2 {
    font-size: 19px !important;
    font-weight: 750;
    letter-spacing: -.5px;
}

.gs-sidebar .gs-search-wrap {
    margin: 12px 0 14px !important;
}

.gs-sidebar .gs-search-input-wrap {
    padding: 0 11px;
    background: #fff;
    border: 1px solid #cbd5e1;
    border-radius: 9px;
    min-height: 42px;
}

.gs-sidebar #gs-search {
    background: transparent !important;
    border: 0 !important;
    font-size: 12px !important;
    padding: 10px 0;
    outline: none !important;
}

.gs-search-help {
    display: none;
}

.gs-search-results {
    border-radius: 9px;
    box-shadow: 0 5px 18px #1836530c;
}

.gs-search-list {
    max-height: 320px;
}

.gs-search-list > .gs-search-count {
    background: #eef3f7;
    color: #526b80;
    font-size: 9px;
    font-weight: 750;
    letter-spacing: .4px;
    text-transform: uppercase;
    padding: 8px 11px;
}

.gs-search-result {
    padding: 11px;
    gap: 10px;
}

.gs-search-result-info strong {
    font-size: 11px;
}

.gs-search-result-info small {
    font-size: 10px;
}

.gsr-counter-grid {
    gap: 8px;
}

.gsr-counter-item {
    padding: 12px !important;
    border-radius: 9px !important;
}

.gs-sidebar .gsr-counter-item strong {
    font-size: 27px !important;
}

.gs-layer-section-v4 {
    background: #fff;
    border: 1px solid #dce5ee;
    border-radius: 10px;
    padding: 12px;
    margin: 6px 0 12px;
}

.gs-layer-title-v4 {
    font-size: 10px;
    letter-spacing: .7px;
    margin-bottom: 10px;
}

.gs-layer-section-v4 .gs-layer,
.gs-layer-section-v4 .gsd-road-toggle {
    display: flex;
    flex-direction: row-reverse;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
    padding: 9px 0;
    margin: 0;
    border: 0;
    border-bottom: 1px solid #edf2f7;
    border-radius: 0;
    background: transparent;
}

.gs-layer-section-v4 .gs-layer span,
.gs-layer-section-v4 .gsd-road-toggle span {
    flex: 1;
    min-width: 0;
}

.gs-layer-section-v4 .gsd-road-panel {
    padding: 0;
    border: 0;
    background: transparent;
}

.gs-layer-section-v4 input[type="checkbox"] {
    appearance: none;
    -webkit-appearance: none;
    position: relative;
    width: 29px;
    height: 17px;
    min-width: 29px;
    margin: 0;
    background: #cbd5e1;
    border: 0;
    border-radius: 20px;
    cursor: pointer;
    transition: background .15s;
}

.gs-layer-section-v4 input[type="checkbox"]::after {
    content: '';
    position: absolute;
    top: 3px;
    left: 3px;
    width: 11px;
    height: 11px;
    background: #fff;
    border-radius: 50%;
    transition: transform .15s;
}

.gs-layer-section-v4 input[type="checkbox"]:checked {
    background: #087f83;
}

.gs-layer-section-v4 input[type="checkbox"]:checked::after {
    transform: translateX(12px);
}

.gs-layer-section-v4 input[type="checkbox"]:focus-visible {
    outline: 2px solid #1688dc;
    outline-offset: 3px;
}

.gs-layer-section-v4 label:has([data-facility-v3]) {
    flex-direction: row-reverse;
    font-size: 10px !important;
    gap: 7px;
    border-bottom: 1px solid #e9eef4;
}

.gs-layer-section-v4 [data-facility-count] {
    color: #64748b;
    font-size: 10px;
    font-variant-numeric: tabular-nums;
}

.gs-sidebar .gsr-filter-heading {
    margin-top: 5px !important;
    padding: 8px 0 5px !important;
    font-size: 10px !important;
    letter-spacing: .6px;
}

.gs-sidebar .gs-field select {
    background: #fff !important;
    height: 37px !important;
    border-radius: 7px !important;
    padding-left: 10px !important;
}

.gs-sidebar .gs-field label {
    margin-bottom: 5px !important;
}

.gs-sidebar .gsr-filter-panel {
    gap: 9px !important;
}

.gsr-radius-panel {
    background: #fff;
    border-radius: 9px;
    padding: 10px;
}

.gsr-radius-options button {
    min-height: 30px;
    border-radius: 6px;
}

.gsr-radius-options button.is-active {
    background: #087f83;
    border-color: #087f83;
}

.gs-sidebar .gs-accordion,
.gs-sidebar .gsr-reference-details {
    border-radius: 8px;
    background: #fff;
}

.gs-sidebar .gsr-compact-reset {
    min-height: 36px;
    border-radius: 7px;
    color: #183653;
    font-weight: 650;
}

.gs-sidebar [hidden] {
    display: none !important;
}

@media(max-width:1000px) {
    .gs-layout {
        grid-template-columns: 290px minmax(0,1fr);
    }
}

@media(max-width:820px) {
    .gs-layout {
        grid-template-columns: 1fr;
    }
}

/* END IAS SIDEBAR UI V7 */


/* IAS COMPACT REGION FILTER V8 */

.gsr-filter-panel {
    grid-template-columns: repeat(2,minmax(0,1fr));
}

.gsr-filter-panel > * {
    grid-column: 1 / -1;
}

.gsr-filter-panel > .gs-field:has(#gsr-filter-asal),
.gsr-filter-panel > .gs-field:has(#gsr-filter-tujuan) {
    grid-column: span 1;
    min-width: 0;
}

#gsr-filter-asal,
#gsr-filter-tujuan {
    width: 100%;
    text-overflow: ellipsis;
}


.gs-region-search-v9 {
    position:relative;
    min-width:0;
}

.gs-region-search-v9 input {
    width:100%;
    height:37px;
    min-width:0;
    padding:7px 9px;
    background:#fff !important;
    border-radius:7px !important;
    text-overflow:ellipsis;
}

.gs-region-options-v9 {
    position:absolute;
    top:calc(100% + 4px);
    left:0;
    width:190px;
    max-height:200px;
    overflow-y:auto;
    z-index:40;
    background:#fff;
    border:1px solid #dce5ee;
    border-radius:7px;
    box-shadow:0 6px 20px #18365320;
}

.gs-field:has(#gsr-filter-tujuan) .gs-region-options-v9 {
    left:auto;
    right:0;
}

.gs-region-options-v9 button {
    display:block;
    width:100%;
    padding:9px;
    text-align:left;
    border:0;
    border-bottom:1px solid #edf2f7;
    background:#fff;
    color:#183653;
    font-size:11px;
    cursor:pointer;
}

.gs-region-options-v9 button:hover,
.gs-region-options-v9 button:focus-visible {
    background:#edf7f5;
}

.gs-region-options-v9 small {
    display:block;
    padding:8px;
}


.gs-hybrid-facility-v18 {
    display:flex;
    justify-content:space-between;
    align-items:center;
    gap:8px;
    width:100%;
    padding:5px 0;
    border:0;
    background:transparent;
    color:#183653;
    text-align:left;
    font-size:11px;
    font-weight:700;
    cursor:pointer;
}

.gs-hybrid-facility-v18:hover,
.gs-hybrid-facility-v18.is-active {
    color:#087f83;
    text-decoration:underline;
}

.gs-hybrid-facility-v18 span {
    color:#087f83;
}


.gs-intermodal-v20 {
    padding:12px;
    margin:10px 0;
    background:#f8fafc;
    border:1px solid #dce5ee;
    border-radius:8px;
    font-size:11px;
    line-height:1.6;
}

.gs-intermodal-flow-v20 {
    display:grid;
    gap:4px;
    margin:12px 0;
}

.gs-intermodal-flow-v20 > div {
    padding:9px;
    background:#fff;
    border:1px solid #dce5ee;
    border-left:3px solid #087f83;
    border-radius:6px;
}

.gs-intermodal-flow-v20 small {
    display:block;
    color:#64748b;
}

.gs-intermodal-flow-v20 > span {
    text-align:center;
    color:#64748b;
}

.gs-intermodal-flow-v20 .gs-intermodal-crossing-v20 {
    border-left-color:#2563eb;
    background:#eff6ff;
}

.gs-intermodal-note-v20 {
    background:#fff7ed;
    color:#92400e;
    padding:9px;
    margin-bottom:12px;
    border:1px solid #fed7aa;
    border-radius:6px;
}

.gs-intermodal-v20 ul {
    padding-left:16px;
    margin:8px 0 12px;
}


.gs-intermodal-active-v22 [data-gsd-routing-panel] {
    display:none !important;
}


/* IAS SIDEBAR DESIGN V23 */

.gs-sidebar {
    background: #ffffff !important;
    border: 1px solid #dfe7ef;
    border-radius: 18px;
    scrollbar-width: thin;
    scrollbar-color: #d1deeb transparent;
    color: #18334f;
}

.gs-sidebar::-webkit-scrollbar {
    width: 5px;
}

.gs-sidebar::-webkit-scrollbar-thumb {
    background: #d1deeb;
    border-radius: 10px;
}

/* Header navy seperti peta konektivitas */

.gs-sidebar :is(
    .gs-sidebar-header,
    .gs-sidebar-head,
    .gs-sidebar-intro,
    .gs-intro
) {
    position: relative;
    overflow: hidden;
    isolation: isolate;
    background: linear-gradient(
        145deg, #112a44, #1b405f
    ) !important;
    padding: 23px 22px !important;
    color: #ffffff !important;
    border-radius: 16px 16px 0 0;
    border: 0;
}

.gs-sidebar :is(
    .gs-sidebar-header,
    .gs-sidebar-head,
    .gs-sidebar-intro,
    .gs-intro
)::after {
    content: "";
    position: absolute;
    z-index: -1;
    width: 190px;
    height: 190px;
    right: -80px;
    top: -100px;
    border: 1px solid #ffffff14;
    border-radius: 50%;
    box-shadow:
        0 0 0 30px #ffffff05,
        0 0 0 65px #ffffff03;
    pointer-events: none;
}

.gs-sidebar :is(
    .gs-sidebar-header,
    .gs-sidebar-head,
    .gs-sidebar-intro,
    .gs-intro
) :is(h1,h2,h3) {
    color: #ffffff !important;
    font-size: 21px !important;
    font-weight: 800;
    line-height: 1.25;
    letter-spacing: -.5px;
    margin: 9px 0 12px;
}

.gs-sidebar :is(
    .gs-sidebar-header,
    .gs-sidebar-head,
    .gs-sidebar-intro,
    .gs-intro
) p {
    color: #cbdced !important;
    font-size: 12px;
    line-height: 1.7;
}

/* Section heading */

.gs-sidebar :is(
    .gs-section-title,
    .gs-sidebar-section-title,
    .gs-sidebar-heading,
    .gsr-section-title
) {
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 10px !important;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 1.3px;
    color: #8399af !important;
    margin: 18px 0 12px;
}

.gs-sidebar :is(
    .gs-section-title,
    .gs-sidebar-section-title,
    .gs-sidebar-heading,
    .gsr-section-title
)::after {
    content: "";
    height: 1px;
    background: #e2eaf2;
    flex: 1;
}

/* Filter */

.gs-sidebar .gs-field {
    margin-bottom: 14px;
    min-width: 0;
}

.gs-sidebar .gs-field > label {
    color: #18334f;
    font-weight: 700;
    font-size: 12px;
    margin-bottom: 7px;
}

.gs-sidebar :is(
    select,
    input[type="text"],
    input[type="search"]
) {
    border: 1px solid #d8e3ef !important;
    border-radius: 9px !important;
    background-color: #f5f8fb !important;
    color: #203c56;
    font-size: 12px;
    transition: border-color .15s, box-shadow .15s;
}

.gs-sidebar input::placeholder {
    color: #8fa4b9;
}

.gs-sidebar :is(select,input):focus {
    outline: none;
    border-color: #6b9ec9 !important;
    box-shadow: 0 0 0 3px #dcebf8;
}

/* Tombol radius dan accordion */

.gs-sidebar [data-gsr-radius] {
    border-radius: 7px !important;
    font-weight: 700;
    transition: background .15s;
}

.gs-sidebar [data-gsr-radius].is-active {
    background: #173b5c !important;
    color: white !important;
    border-color: #173b5c !important;
}

.gs-sidebar summary,
.gs-sidebar button[aria-expanded] {
    border-radius: 8px;
    transition: background .15s;
}

.gs-sidebar summary:hover,
.gs-sidebar button[aria-expanded]:hover {
    background-color: #edf3f9;
}

/* Reset */

.gs-sidebar .gs-reset-button {
    border-radius: 9px !important;
    padding: 11px 14px;
    font-weight: 700;
}

/* END IAS SIDEBAR DESIGN V23 */


/* IAS SIDEBAR DESIGN V23B */

.gs-layout .gs-sidebar {
    background: #ffffff !important;
    scrollbar-width: thin;
    scrollbar-color: #d1deeb transparent;
}

/* Header navy */

.gs-layout .gs-sidebar > .gs-eyebrow,
.gs-layout .gs-sidebar > h2,
.gs-layout .gs-sidebar > h2 + p {
    background-color: #153450 !important;
    margin: 0 !important;
    box-sizing: border-box;
    border: 0 !important;
}

.gs-layout .gs-sidebar > .gs-eyebrow {
    padding: 24px 20px 12px !important;
    color: #abd1ff !important;
    font-size: 10px !important;
    font-weight: 800 !important;
    letter-spacing: 1.5px !important;
    border-radius: 12px 12px 0 0;
    background-image:
        radial-gradient(circle at 100% 0,
        #ffffff09 0 35%, transparent 36%);
}

.gs-layout .gs-sidebar > .gs-eyebrow::before {
    content: "";
    display: inline-block;
    width: 7px;
    height: 7px;
    background: #49d4b4;
    border-radius: 50%;
    margin-right: 8px;
    box-shadow: 0 0 0 4px #49d4b425;
}

.gs-layout .gs-sidebar > h2 {
    color: #ffffff !important;
    padding: 0 20px 12px !important;
    font-size: 22px !important;
    font-weight: 800 !important;
    letter-spacing: -.5px !important;
    line-height: 1.25 !important;
}

.gs-layout .gs-sidebar > h2 + p {
    color: #cbdff3 !important;
    padding: 0 20px 22px !important;
    font-size: 12px !important;
    line-height: 1.75 !important;
    margin-bottom: 18px !important;
}

/* Judul setiap kelompok filter */

.gs-layout .gs-sidebar .gs-section {
    display: flex;
    align-items: center;
    gap: 10px;
    color: #8399af !important;
    font-size: 10px !important;
    letter-spacing: 1.3px !important;
    font-weight: 800 !important;
    text-transform: uppercase;
    margin-top: 22px !important;
    margin-bottom: 14px !important;
}

.gs-layout .gs-sidebar .gs-section::after {
    content: "";
    flex: 1;
    height: 1px;
    background: #e0e8f1;
}

/* Input dan dropdown */

.gs-layout .gs-sidebar .gs-field label {
    font-size: 12px !important;
    font-weight: 700 !important;
    color: #18334f !important;
}

.gs-layout .gs-sidebar select,
.gs-layout .gs-sidebar input:not([type="checkbox"]):not([type="radio"]) {
    border-radius: 9px !important;
    border: 1px solid #d8e3ef !important;
    background-color: #f5f8fb !important;
    min-height: 36px;
}

.gs-layout .gs-sidebar input::placeholder {
    color: #8fa4b9;
}

/* END IAS SIDEBAR DESIGN V23B */


/* IAS SIDEBAR FULL WIDTH V23C */

.gs-layout .gs-sidebar {
    padding: 0 !important;
    border-radius: 18px !important;
    background: #ffffff !important;
}

/* Header menempel ke tepi sidebar */

.gs-layout .gs-sidebar > .gs-eyebrow {
    margin: 0 !important;
    padding: 25px 22px 12px !important;
    border-radius: 17px 17px 0 0 !important;
}

.gs-layout .gs-sidebar > h2 {
    margin: 0 !important;
    padding: 0 22px 12px !important;
    font-size: 22px !important;
}

.gs-layout .gs-sidebar > h2 + p {
    margin: 0 !important;
    padding: 0 22px 24px !important;
    border-radius: 0 !important;
    line-height: 1.75 !important;
    font-size: 13px !important;
}

/* Padding hanya untuk isi sidebar */

.gs-layout .gs-sidebar > :not(.gs-eyebrow):not(h2):not(h2 + p) {
    margin-left: 20px !important;
    margin-right: 20px !important;
    max-width: calc(100% - 40px);
    box-sizing: border-box;
}

.gs-layout .gs-sidebar > h2 + p + * {
    margin-top: 20px !important;
}

/* END IAS SIDEBAR FULL WIDTH V23C */

</style>

{{-- IAS GEO FLASH V2 START --}}

<style id="ias-geo-flash-v2">

    /* =============================================
       BANNER ASLI TIDAK MENGAMBIL RUANG
    ============================================= */

    .gs-shell > .gs-intro {
        display: none !important;
    }

    /* =============================================
       OPTIMASI LAYOUT GEOSPASIAL
    ============================================= */

    .gs-shell {
        margin-top: 0 !important;
        padding-top: 0 !important;
        min-height: 0;
    }

    .gs-shell > .gs-layout {
        margin-top: 0 !important;
        min-height: 0;
    }

    @media (min-width: 1100px) {

        .gs-shell > .gs-layout {
            height: var(
                --ias-geo-available-height,
                calc(100vh - 90px)
            ) !important;

            max-height: none !important;
            min-height: 0 !important;
        }

        .gs-layout > .gs-sidebar {
            min-height: 0 !important;
            max-height: 100% !important;
            overflow-y: auto !important;
            overscroll-behavior: contain;
        }

    }

    /* =============================================
       FLASH NOTIFICATION
    ============================================= */

    .ias-geo-flash {
        position: fixed;
        top: 80px;
        right: 24px;
        width: 420px;
        max-width: calc(100vw - 32px);

        display: flex;
        align-items: flex-start;
        gap: 13px;

        padding: 18px 38px 20px 16px;

        background: #ffffff;
        border: 1px solid #cce6e2;
        border-left: 4px solid #0d9488;
        border-radius: 12px;

        box-shadow:
            0 15px 40px rgba(15, 23, 42, .14),
            0 3px 10px rgba(15, 23, 42, .05);

        box-sizing: border-box;
        overflow: hidden;
        z-index: 99999;

        opacity: 0;
        visibility: hidden;
        pointer-events: none;
        transform: translateY(-12px);

        transition:
            opacity .25s ease,
            transform .25s ease,
            visibility .25s ease;
    }

    .ias-geo-flash.is-active {
        opacity: 1;
        visibility: visible;
        pointer-events: auto;
        transform: translateY(0);
    }

    .ias-geo-flash-icon {
        width: 36px;
        height: 36px;
        min-width: 36px;

        display: flex;
        align-items: center;
        justify-content: center;

        background: #e6f7f4;
        color: #0d9488;
        border-radius: 10px;
    }

    .ias-geo-flash-content {
        flex: 1;
        min-width: 0;
    }

    .ias-geo-flash-title {
        font-size: 13px;
        font-weight: 700;
        line-height: 1.5;
        color: #0f2942;
        margin-bottom: 6px;
    }

    .ias-geo-flash-description {
        font-size: 12px;
        font-weight: 400;
        line-height: 1.75;
        color: #64748b;
    }

    .ias-geo-flash-close {
        position: absolute;
        top: 9px;
        right: 9px;

        display: flex;
        align-items: center;
        justify-content: center;

        width: 26px;
        height: 26px;

        border: none;
        border-radius: 7px;
        background: transparent;

        color: #64748b;
        font-size: 22px;
        cursor: pointer;
    }

    .ias-geo-flash-close:hover {
        background: #f1f5f9;
        color: #0f172a;
    }

    .ias-geo-flash-progress {
        position: absolute;
        bottom: 0;
        left: 0;

        height: 3px;
        width: 100%;

        background: linear-gradient(
            90deg,
            #0f766e,
            #14b8a6,
            #5eead4
        );

        transform-origin: left;
    }

    /* =============================================
       TOMBOL INFORMASI MENGAMBANG
    ============================================= */

    .ias-geo-flash-trigger {
        position: fixed;
        right: 25px;
        bottom: 25px;

        display: flex;
        align-items: center;
        justify-content: center;

        width: 38px;
        height: 38px;

        background: #ffffff;
        color: #0d9488;

        border: 1px solid #cce6e2;
        border-radius: 11px;

        box-shadow: 0 4px 15px rgba(15,23,42,.12);

        cursor: pointer;
        z-index: 999;
    }

    .ias-geo-flash-trigger:hover {
        background: #f0fdfa;
        border-color: #14b8a6;
    }

    @media (max-width: 768px) {

        .ias-geo-flash {
            top: 75px;
            right: 16px;
            width: 360px;
        }

        .ias-geo-flash-trigger {
            right: 16px;
            bottom: 16px;
        }

    }

    @media (prefers-reduced-motion: reduce) {

        .ias-geo-flash {
            transition: none;
        }

    }



/* START IAS SIDEBAR CONNECTIVITY V2 */

/* Container sidebar */
.gs-layout > .gs-sidebar {
    border-radius: 17px 17px 17px 17px !important;
    overflow-x: hidden !important;
    overflow-y: auto !important;
    scrollbar-width: thin;
    scrollbar-color: #a5b2c2 #f1f5f9;
}

/* Hilangkan lengkungan kanan pada header */
.gs-layout .gs-sidebar > .gs-eyebrow {
    border-radius: 17px 0 0 0 !important;
}

/* Header memenuhi lebar sidebar */
.gs-layout .gs-sidebar > .gs-eyebrow,
.gs-layout .gs-sidebar > h2,
.gs-layout .gs-sidebar > h2 + p {
    width: 100% !important;
    max-width: 100% !important;
    margin-left: 0 !important;
    margin-right: 0 !important;
    box-sizing: border-box !important;
}

.gs-layout .gs-sidebar > h2,
.gs-layout .gs-sidebar > h2 + p {
    border-radius: 0 !important;
}

/* Scrollbar */
.gs-layout > .gs-sidebar::-webkit-scrollbar {
    width: 7px !important;
}

.gs-layout > .gs-sidebar::-webkit-scrollbar-track {
    background: #f1f5f9;
    border-radius: 8px;
}

.gs-layout > .gs-sidebar::-webkit-scrollbar-thumb {
    background: #a5b2c2;
    border-radius: 8px;
    border: 1px solid #f1f5f9;
}

.gs-layout > .gs-sidebar::-webkit-scrollbar-thumb:hover {
    background: #8292a6;
}

/* END IAS SIDEBAR CONNECTIVITY V2 */



/* START IAS EXPORT WHITE STYLE */

#gs-export-button.gs-export-button {
    background: #ffffff !important;
    color: #15344e !important;
    border: 1px solid #dbe5ed !important;
    box-shadow: none !important;
}

#gs-export-button.gs-export-button svg {
    stroke: currentColor !important;
}

#gs-export-button.gs-export-button:hover {
    background: #f0fdfa !important;
    color: #0d9488 !important;
    border-color: #99d5cd !important;
}

#gs-export-button.gs-export-button[aria-expanded="true"] {
    background: #e6f7f4 !important;
    color: #0d9488 !important;
    border-color: #99d5cd !important;
}

#gs-export-button.gs-export-button:disabled {
    opacity: .5;
    cursor: not-allowed;
}

/* END IAS EXPORT WHITE STYLE */

</style>

<script id="ias-geo-flash-v2-script">

(() => {

    function initGeoFlash() {

        if (document.getElementById('iasGeoFlashV2')) {
            return;
        }

        const intro = document.querySelector(
            '.gs-shell > .gs-intro'
        );

        const layout = document.querySelector(
            '.gs-shell > .gs-layout'
        );

        const map = document.getElementById('gs-map');

        if (!intro || !layout || !map) {

            console.warn(
                '[IAS] Struktur geospasial belum ditemukan.'
            );

            return;

        }

        /* =========================================
           AMBIL INFORMASI DARI BANNER ASLI
        ========================================= */

        const title = intro.querySelector('strong');
        const description = intro.querySelector('p');

        const titleText = title
            ? title.textContent.trim()
            : 'Informasi Geospasial';

        const descriptionText = description
            ? description.textContent.trim()
            : '';

        /* =========================================
           BUAT FLASH NOTIFICATION
        ========================================= */

        const toast = document.createElement('div');

        toast.id = 'iasGeoFlashV2';
        toast.className = 'ias-geo-flash';

        toast.setAttribute('role', 'status');
        toast.setAttribute('aria-hidden', 'true');
        toast.inert = true;

        toast.innerHTML = `
            <div class="ias-geo-flash-icon">

                <svg
                    width="22"
                    height="22"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.8"
                    stroke-linecap="round"
                    aria-hidden="true"
                >
                    <circle cx="12" cy="12" r="9"/>
                    <path d="M12 11v5"/>
                    <circle cx="12" cy="7.5" r=".6"/>
                </svg>

            </div>

            <div class="ias-geo-flash-content">

                <div class="ias-geo-flash-title"></div>

                <div class="ias-geo-flash-description"></div>

            </div>

            <button
                type="button"
                class="ias-geo-flash-close"
                aria-label="Tutup informasi"
            >
                &times;
            </button>

            <div class="ias-geo-flash-progress"></div>
        `;

        toast.querySelector(
            '.ias-geo-flash-title'
        ).textContent = titleText;

        toast.querySelector(
            '.ias-geo-flash-description'
        ).textContent = descriptionText;

        document.body.appendChild(toast);

        /* =========================================
           TOMBOL INFORMASI
        ========================================= */

        const trigger = document.createElement('button');

        trigger.type = 'button';
        trigger.id = 'iasGeoFlashTrigger';

        trigger.className = 'ias-geo-flash-trigger';

        trigger.title = 'Informasi sumber data geospasial';

        trigger.setAttribute(
            'aria-label',
            'Informasi sumber data geospasial'
        );

        trigger.setAttribute('aria-controls', toast.id);
        trigger.setAttribute('aria-expanded', 'false');

        trigger.innerHTML = `
            <svg
                width="21"
                height="21"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="1.8"
                stroke-linecap="round"
                aria-hidden="true"
            >
                <circle cx="12" cy="12" r="9"/>
                <path d="M12 11v5"/>
                <circle cx="12" cy="7.5" r=".6"/>
            </svg>
        `;

        document.body.appendChild(trigger);

        /* =========================================
           SHOW DAN CLOSE FLASH
        ========================================= */

        let timer = null;

        const progress = toast.querySelector(
            '.ias-geo-flash-progress'
        );

        function closeToast() {

            clearTimeout(timer);

            if (toast.contains(document.activeElement)) {
                trigger.focus();
            }

            toast.classList.remove('is-active');

            toast.setAttribute(
                'aria-hidden',
                'true'
            );

            trigger.setAttribute('aria-expanded', 'false');

            toast.inert = true;

        }

        function showToast(autoClose = true) {

            clearTimeout(timer);

            toast.inert = false;

            toast.classList.add('is-active');

            toast.setAttribute(
                'aria-hidden',
                'false'
            );

            trigger.setAttribute('aria-expanded', 'true');

            progress.style.transition = 'none';
            progress.style.transform = 'scaleX(1)';
            progress.style.display = autoClose
                ? 'block'
                : 'none';

            void progress.offsetWidth;

            if (autoClose) {

                progress.style.transition =
                    'transform 8000ms linear';

                progress.style.transform = 'scaleX(0)';

                timer = setTimeout(closeToast, 8000);

            }

        }

        toast.querySelector(
            '.ias-geo-flash-close'
        ).addEventListener('click', closeToast);

        trigger.addEventListener('click', () => {

            if (toast.classList.contains('is-active')) {

                closeToast();

            } else {

                showToast(false);

            }

        });

        /* =========================================
           TINGGI LAYOUT SESUAI VIEWPORT
        ========================================= */

        function fitGeospatialLayout() {

            if (
                document.fullscreenElement ||
                window.innerWidth < 1100
            ) {

                layout.style.removeProperty(
                    '--ias-geo-available-height'
                );

                return;

            }

            const rect = layout.getBoundingClientRect();

            const top = rect.top + window.scrollY;

            const availableHeight = Math.max(
                320,
                window.innerHeight - top - 16
            );

            layout.style.setProperty(
                '--ias-geo-available-height',
                availableHeight + 'px'
            );

        }

        fitGeospatialLayout();

        let resizeTimer = null;

        window.addEventListener('resize', () => {

            clearTimeout(resizeTimer);

            resizeTimer = setTimeout(
                fitGeospatialLayout,
                100
            );

        });

        document.addEventListener(
            'fullscreenchange',
            () => {

                if (document.fullscreenElement) {

                    closeToast();
                    trigger.hidden = true;
                    trigger.style.display = 'none';

                } else {

                    trigger.hidden = false;
                    trigger.style.removeProperty('display');

                }

                fitGeospatialLayout();

            }
        );

        setTimeout(fitGeospatialLayout, 300);

        setTimeout(() => {

            showToast(true);

        }, 350);

        console.info(
            '[IAS] Geospatial SVG flash V2 aktif.'
        );

    }

    if (document.readyState === 'loading') {

        document.addEventListener(
            'DOMContentLoaded',
            initGeoFlash,
            { once: true }
        );

    } else {

        initGeoFlash();

    }

})();

</script>

{{-- IAS GEO FLASH V2 END --}}




<div class="gs-shell">
<div class="gs-intro">
<div>
<strong>Analisis spasial &amp; konektivitas transportasi</strong>
<p>Data Kemenhub menjadi referensi utama, GeoJSON Tim Statistika sebagai tambahan, dan OSM sebagai kandidat indikatif yang belum diverifikasi. Garis rekomendasi adalah jarak geografis, bukan layanan aktual.</p>
</div>
<span class="gs-pill">● Peta interaktif</span>
</div>
<div class="gs-layout">
<aside class="gs-sidebar">
<div class="gs-eyebrow">IAS / Geospatial Intelligence</div>
<h2>Analisis Geospasial</h2>
<p>Analisis hubungan wilayah dan kandidat fasilitas transportasi sesuai kebutuhan pengajuan.</p>
<div class="gs-links">
<a href="{{ route('peta.index') }}">↗ Peta Konektivitas Pemda</a>@if(auth()->user()->isSuperAdmin())<a href="{{ route('fasilitas.index') }}">↗ Kelola Fasilitas</a>@endif</div>

<div class="gs-section">Ringkasan fasilitas</div>

<div class="gs-live-stats">

    <div class="gs-live-primary">

        <div class="gs-live-metric gs-live-highlight">

            <span>Fasilitas sesuai filter</span>

            <strong id="gs-live-total">0</strong>

        </div>

        <div class="gs-live-metric">

            <span>Cakupan data akun</span>

            <strong id="gs-live-account">0</strong>

        </div>

        <div class="gs-live-metric">

            <span>Moda ditampilkan</span>

            <strong id="gs-live-modes">0</strong>

        </div>

        <div class="gs-live-metric">

            <span>Kabupaten/Kota terdata</span>

            <strong id="gs-live-regions">0</strong>

        </div>

    </div>

    <div class="gs-live-coverage">

        <div class="gs-live-coverage-head">

            <span>Cakupan filter fasilitas</span>

            <strong id="gs-live-percent">0%</strong>

        </div>

        <div class="gs-live-track">

            <div
                class="gs-live-fill"
                id="gs-live-coverage"
                style="width:0%"
            ></div>

        </div>

    </div>

    <div id="gs-live-empty" class="gs-live-empty" hidden>

        Tidak ada fasilitas sesuai filter aktif.

    </div>

    <details class="gs-live-details" open>

        <summary>Distribusi moda transportasi</summary>

        <div class="gs-live-details-body">

            <div
                id="gs-live-mode-chart"
                class="gs-live-chart"
                aria-hidden="true"
            ></div>

            <div id="gs-live-mode-bars"></div>

        </div>

    </details>

    <details class="gs-live-details">

        <summary>Sumber dan status fasilitas</summary>

        <div class="gs-live-details-body">

            <div
                id="gs-live-sources"
                class="gs-live-source"
            ></div>

            <span class="gs-live-subheading">
                Status seleksi analisis
            </span>

            <div class="gs-live-line">

                <span>Layak rekomendasi spasial</span>

                <strong id="gs-live-eligible">0</strong>

            </div>

            <div class="gs-live-line">

                <span>OSM - indikatif</span>

                <strong id="gs-live-osm">0</strong>

            </div>

            <div class="gs-live-line">

                <span>Perlu pemeriksaan non-OSM</span>

                <strong id="gs-live-warning">0</strong>

            </div>

            <div class="gs-live-line">

                <span>Non-OSM lainnya tidak layak</span>

                <strong id="gs-live-other-ineligible">0</strong>

            </div>

            <div class="gs-live-line">

                <span>Wilayah belum ditetapkan</span>

                <strong id="gs-live-no-region">0</strong>

            </div>

            <p class="gs-live-note">

                Layak rekomendasi berarti memenuhi
                kriteria seleksi spasial IAS, bukan
                jaminan bahwa fasilitas telah
                diverifikasi operasionalnya.

            </p>

        </div>

    </details>

    <p class="gs-live-note">

        Statistik mengikuti filter eksplorasi, termasuk ketika lapisan fasilitas dinonaktifkan. Jumlah fasilitas bukan jumlah marker dalam area layar saat ini.

    </p>

</div>

<details class="gs-live-details">

    <summary>Referensi data awal</summary>

    <div class="gs-live-details-body">

<div class="gs-statgrid">
<div class="gs-stat">
<span>Fasilitas Kemenhub</span>
<strong>{{ number_format($statistikFasilitas['kemenhub'],0,',','.') }}</strong>
</div>
<div class="gs-stat">
<span>GeoJSON tambahan</span>
<strong>{{ number_format($statistikFasilitas['geojson_tambahan'],0,',','.') }}</strong>
</div>
<div class="gs-stat">
<span>GeoJSON kandidat duplikat</span>
<strong>{{ number_format($statistikFasilitas['geojson_kandidat_duplikat'],0,',','.') }}</strong>
</div>
<div class="gs-stat">
<span>Total di database</span>
<strong>{{ number_format($statistikFasilitas['total_database'],0,',','.') }}</strong>
</div>
<div class="gs-stat gs-stat-wide">
<span>Total fasilitas di peta</span>
<strong>{{ number_format($statistikFasilitas['ditampilkan'],0,',','.') }}</strong>
</div>
</div>
<p class="gs-footnote">Penyaringan duplikat hanya memengaruhi visualisasi. Angka mengikuti hak akses pengguna.</p>
</div>
</details>
<div class="gs-section">Pencarian fasilitas</div>

<div class="gs-search-wrap">

    <div class="gs-search-input-wrap">

        <svg viewBox="0 0 24 24" aria-hidden="true">
            <circle cx="11" cy="11" r="7"/>
            <path d="m16 16 5 5"/>
        </svg>

        <input
            type="search"
            id="gs-search"
            placeholder="Cari fasilitas atau wilayah..."
            aria-label="Cari fasilitas transportasi"
            aria-controls="gs-search-results"
            autocomplete="off"
        >

        <button
            type="button"
            id="gs-search-clear"
            class="gs-search-clear"
            aria-label="Hapus pencarian"
            title="Hapus pencarian"
            hidden
        >
            <svg viewBox="0 0 24 24" aria-hidden="true">
                <path d="m6 6 12 12M18 6 6 18"/>
            </svg>
        </button>

    </div>

    <div
        id="gs-search-results"
        class="gs-search-results"
        hidden
    >

        <div
            id="gs-search-count"
            class="gs-search-count"
            aria-live="polite"
        ></div>

        <div
            id="gs-search-list"
            class="gs-search-list"
        ></div>

    </div>

    <div class="gs-search-help">

        Cari nama fasilitas, kabupaten/kota,
        provinsi atau moda transportasi.

    </div>

</div>

<div class="gs-section">Lapisan peta</div>

<div id="gs-layers">
<label class="gs-layer">
<input type="checkbox" data-layer="fasilitas">
<span>
<strong>Seluruh fasilitas sesuai filter</strong>
<small>Kemenhub, GeoJSON tambahan, dan OpenStreetMap</small>
</span>
</label>
<label class="gs-layer" hidden style="display:none!important">
<input type="checkbox" data-layer="akses-fasilitas" disabled>
<span>Referensi akses statis dinonaktifkan</span>
</label>
</div>
<div class="gs-section">Filter eksplorasi</div>
<div class="gs-field">
<label for="gs-moda">Moda transportasi</label>
<select id="gs-moda">
<option value="">Semua moda</option>
<option value="1">Darat / Terminal</option>
<option value="2">Laut / Pelabuhan</option>
<option value="3">Udara / Bandara</option>
<option value="4">Kereta Api / Stasiun</option>
</select>
</div>
<div class="gs-field">
<label for="gs-sumber">Sumber data fasilitas</label>
<select id="gs-sumber">
<option value="SEMUA">Semua sumber data</option>
<option value="KEMENHUB">Kemenhub</option>
<option value="GEOJSON">GeoJSON Tim Statistika</option>
<option value="OSM">OpenStreetMap</option>
</select>
</div>
<div class="gs-field">
<label for="gs-jenis-osm">Kategori fasilitas OSM</label>
<select id="gs-jenis-osm">
<option value="SEMUA">Semua jenis OSM</option>
<option value="KANDIDAT_TERMINAL">Kandidat Terminal</option>
<option value="PERLU_REVIEW">Perlu Pemeriksaan</option>
<option value="HALTE">Halte</option>
<option value="POOL">Pool</option>
<option value="SHUTTLE">Shuttle</option>
<option value="TERKAIT_PELABUHAN">Terkait Pelabuhan</option>
</select>
<small>Data OSM bersifat indikatif dan tidak otomatis menjadi fasilitas resmi.</small>
</div>
<div class="gs-section">Analisis konektivitas</div>
<div class="gs-field">
<label for="gs-pengajuan">Hubungan pengajuan Pemda</label>
<select id="gs-pengajuan">
<option value="">Pilih kebutuhan konektivitas...</option>
</select>
</div>
<label class="gs-layer">
<input type="checkbox" id="gs-show-rail">
<span>
<strong>Jaringan rel Kemenhub</strong>
<small>Skema segmen, bukan geometri jalur rel sebenarnya</small>
</span>
</label>
<div class="gs-summary" id="gs-summary" aria-live="polite">Memuat data geospasial...</div>
<section class="gs-detail" id="gs-detail" aria-live="polite">
<h3>Informasi lokasi</h3>
<p>Klik simpul wilayah atau garis hubungan untuk menganalisis fasilitas transportasi terdekat.</p>
</section>

<div class="gs-gap-panel">

    <label class="gs-gap-toggle">

        <input type="checkbox" id="gs-gap-enabled">

        <span>
            <strong>Analisis kesenjangan akses</strong>
            <small>
                Darat berdasarkan jaringan jalan nasional. Laut, Udara dan Kereta Api berdasarkan fasilitas terdata.
            </small>
        </span>

    </label>

    <div id="gs-gap-body" class="gs-gap-body" hidden>

        <div class="gs-field">

            <label for="gs-gap-radius">
                Radius analisis geografis
            </label>

            <select id="gs-gap-radius">
                <option value="25">25 km</option>
                <option value="50" selected>50 km</option>
                <option value="100">100 km</option>
                <option value="150">150 km</option>
                <option value="200">200 km</option>
            </select>

        </div>

        <div class="gs-gap-stats">

            <div class="gs-gap-stat">
                <span>Kebutuhan wilayah-moda</span>
                <strong id="gs-gap-total">0</strong>
            </div>

            <div class="gs-gap-stat gs-gap-in">
                <span>Dalam radius</span>
                <strong id="gs-gap-in">0</strong>
            </div>

            <div class="gs-gap-stat gs-gap-out">
                <span>Di luar radius</span>
                <strong id="gs-gap-out">0</strong>
            </div>

            <div class="gs-gap-stat gs-gap-unknown">
                <span>Data belum memadai</span>
                <strong id="gs-gap-unknown">0</strong>
            </div>

        </div>

        <div class="gs-field">

            <label for="gs-gap-status">
                Kategori kebutuhan
            </label>

            <select id="gs-gap-status">
                <option value="semua">Semua kategori</option>
                <option value="luar">Di luar radius</option>
                <option value="unknown">Data belum memadai</option>
                <option value="dalam">Dalam radius</option>
            </select>

        </div>

        <div class="gs-gap-list-heading">
            Prioritas pemeriksaan wilayah
        </div>

        <div
            class="gs-gap-explanation"
            id="gs-gap-count"
            aria-live="polite"
        ></div>

        <div
            class="gs-gap-list"
            id="gs-gap-list"
        ></div>

        <p class="gs-gap-explanation">
            Analisis mengikuti filter moda dan hak akses akun.
            Filter sumber dan kategori OSM hanya berlaku
            untuk eksplorasi fasilitas, bukan analisis ini.
        </p>

        <p class="gs-gap-explanation">
            Radius merupakan parameter eksplorasi, bukan
            standar resmi pelayanan transportasi. Hasil tidak
            membuktikan tersedia atau tidaknya layanan aktual.
        </p>

    </div>

</div>

</aside>
<div class="gs-mapbox">
<svg id="gs-map" role="img" aria-label="Peta hubungan pengajuan dan fasilitas transportasi">
</svg>
<div class="gs-mapbadge">
<strong>Peta Geospasial Regional</strong>
<small>Referensi geospasial · IAS</small>
</div>

<div class="gs-mapcontrols">

    <button
        type="button"
        class="gs-tool-button"
        id="gs-toggle-sidebar"
        aria-label="Sembunyikan sidebar"
        aria-expanded="true"
        title="Sembunyikan sidebar"
    >
        <svg viewBox="0 0 24 24" aria-hidden="true">
            <rect x="3" y="4" width="18" height="16" rx="2"/>
            <path d="M9 4v16"/>
        </svg>

        <span id="gs-sidebar-caption">Sidebar</span>
    </button>

    <button
        type="button"
        class="gs-tool-button"
        id="gs-fullscreen"
        aria-label="Layar penuh"
        aria-pressed="false"
        title="Layar penuh"
    >
        <svg
            id="gs-fullscreen-icon"
            viewBox="0 0 24 24"
            aria-hidden="true"
        >
            <path d="M8 3H3v5M16 3h5v5M21 16v5h-5M3 16v5h5"/>
        </svg>

        <span id="gs-fullscreen-caption">Fullscreen</span>
    </button>

<select id="gs-label-kota" aria-label="Tampilan label kota">
<option value="OTOMATIS">Kota · Otomatis</option>
<option value="UTAMA">Kota utama</option>
<option value="SEMUA">Semua kota</option>
<option value="HIDE">Sembunyikan kota</option>
</select>
<select id="gs-label-air" aria-label="Tampilan label perairan">
<option value="OTOMATIS">Perairan · Otomatis</option>
<option value="UTAMA">Perairan utama</option>
<option value="SEMUA">Semua perairan</option>
<option value="HIDE">Sembunyikan perairan</option>
</select>
</div>

<div
    class="gs-tool-notice"
    id="gs-tool-notice"
    role="status"
    hidden
></div>

<div class="gs-alert" id="gs-alert">
Memuat peta...</div>
<div class="gs-legend">
<div class="gs-legend-title">Legenda fasilitas</div>
<div>
<span class="gs-dot" style="background:#e67e22">
</span>Darat non-OSM</div>
<div>
<span class="gs-dot" style="background:#1688dc">
</span>Pelabuhan</div>
<div>
<span class="gs-dot" style="background:#8b5cf6">
</span>Bandara</div>
<div>
<span class="gs-dot" style="background:#159b68">
</span>Stasiun kereta api</div>
<div>
<span class="gs-dot" style="background:#f59e0b">
</span>Kandidat terminal OSM</div>
<div>
<span class="gs-dot" style="background:#94a3b8">
</span>Objek OSM lainnya</div>
<div>
<span class="gs-dot" style="background:#dc2626">
</span>Perlu pemeriksaan</div>
<div style="color:#d18a3a">┄ Akses fasilitas pilihan</div>
<div style="color:#17466c">━ Relasi antarfasilitas indikatif</div>
<small>Marker fasilitas ditampilkan tanpa cluster. Ikon moda muncul pada fasilitas terpilih. Garis bukan jalur transportasi aktual. Label geografis bersifat referensi.</small>

<div id="gs-gap-legend" class="gs-gap-legend" hidden>

    <div class="gs-legend-title">
        Kesenjangan akses wilayah
    </div>

    <div>
        <span class="gs-dot" style="background:#159b68"></span>
        Dalam radius
    </div>

    <div>
        <span class="gs-dot" style="background:#c2410c"></span>
        Di luar radius
    </div>

    <div>
        <span class="gs-dot" style="background:#64748b"></span>
        Data belum memadai
    </div>

    <small>
        Marker menunjukkan kebutuhan wilayah.
        Jika terdapat beberapa moda pada lokasi yang sama,
        marker mewakili kategori pemeriksaan tertinggi.
    </small>

</div>

</div>
<div class="gs-zoom">
<button type="button" id="gs-in" aria-label="Perbesar">+</button>
<button type="button" id="gs-out" aria-label="Perkecil">−</button>
<button type="button" id="gs-home" aria-label="Atur ulang">⟲</button>
</div>
</div>
</div>
</div><script src="https://cdnjs.cloudflare.com/ajax/libs/d3/7.9.0/d3.min.js"></script>

<script src="{{ asset('js/peta-wilayah-detail.js') }}?v=20261127-boundary-v2"></script>
<script src="{{ asset('js/peta-jalan-nasional.js') }}?v=20261128-gsd03b2"></script>
<script src="{{ asset('js/peta-analisis-jalan.js') }}?v=20261128-gsd06g4"></script>
<script src="{{ asset('js/peta-klasifikasi-daratan.js') }}?v=20261128-gsd05c"></script>
<script src="{{ asset('js/peta-routing-jalan.js') }}?v=20261128-gsd06e5"></script>
<script src="{{ asset('js/peta-routing-layer.js') }}?v=20261128-gsd06e7a"></script>
<script src="{{ asset('js/peta-routing-panel.js') }}?v=20261128-gsd06e8d1"></script>

<script src="{{ asset('js/peta-geospasial-export.js') }}?v=20261128-v24"></script>

{{-- Pilihan "Hubungan pengajuan Pemda" dapat dicari dengan mengetik. <select> asli tetap dipakai oleh skrip peta. --}}
<style>
    .gs-sidebar .ss-btn{min-height:37px;height:auto;padding:6px 10px;border-radius:7px;background:#fff;font-size:12px}
    .gs-sidebar .ss-label{white-space:normal;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical}
</style>
<script src="{{ asset('js/searchable-select.js') }}?v=20261201-ss2"></script>
<script>
    window.IASSearchSelect && IASSearchSelect.enhance(document.getElementById('gs-pengajuan'), { placeholder: 'Cari daerah, tujuan, atau laporan…' });
</script>
<script>
    (() => {

    'use strict';

    const managed=@json($fasilitasDatabase),pengajuan=@json($pengajuanPeta),requestedKab=@json(request()->query('kab')),requestedModa=@json(request()->query('moda'));

    const sources={},all={},labels={'akses-fasilitas':'Akses fasilitas terdekat'},colors={1:'#e67e22',2:'#1688dc',3:'#8b5cf6',4:'#159b68'},modeNames={1:'Darat',2:'Laut',3:'Udara',4:'Kereta Api'},kind={1:'Terminal / Fasilitas Darat',2:'Pelabuhan',3:'Bandar Udara',4:'Stasiun Kereta Api'};

    const el=id=>document.getElementById(id),esc=s=>String(s??'—').replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
const cities=[['Jakarta',106.8456,-6.2088,1],['Banda Aceh',95.3238,5.5483,0],['Medan',98.6722,3.5952,1],['Padang',100.3543,-.9471,0],['Pekanbaru',101.4478,.5071,0],['Palembang',104.7566,-2.9761,0],['Bandar Lampung',105.2667,-5.4292,0],['Bandung',107.6191,-6.9175,1],['Semarang',110.4203,-6.9667,0],['Yogyakarta',110.3695,-7.7956,0],['Surabaya',112.7521,-7.2575,1],['Denpasar',115.2126,-8.6705,0],['Pontianak',109.3414,-.0263,0],['Banjarmasin',114.5908,-3.3186,0],['Balikpapan',116.8312,-1.2379,0],['Makassar',119.4327,-5.1477,1],['Manado',124.8421,1.4748,0],['Palu',119.8707,-.8917,0],['Kendari',122.5149,-3.9985,0],['Ambon',128.1814,-3.6954,0],['Jayapura',140.7181,-2.5337,0],['Kupang',123.607,-10.1772,0]].map(([name,lon,lat,major])=>({name,lon,lat,major:!!major}));
const waters=[['Samudra Hindia',103,-12.5,1],['Samudra Pasifik',138,4.4,1],['Laut Jawa',112,-5.2,1],['Laut Banda',127,-5.3,1],['Laut Sulawesi',123,3.2,1],['Laut Arafura',135,-8.3,1],['Laut Flores',120,-7.5,0],['Laut Seram',130,-2.5,0],['Laut Halmahera',129.2,1.2,0],['Laut Natuna',108.5,4.2,0],['Laut Timor',125.5,-11.3,0],['Selat Malaka',99,4.4,0],['Selat Sunda',105.7,-5.9,0],['Selat Karimata',108,-2.4,0],['Selat Makassar',118.4,-2.1,0],['Selat Lombok',115.7,-8.5,0],['Selat Bali',114.45,-8.2,0],['Selat Alas',116.8,-8.6,0],['Selat Ombai',125,-8.7,0]].map(([name,lon,lat,major])=>({name,lon,lat,major:!!major}));
const mercatorToLonLat=([x,y])=>[x*180/20037508.342789244,(2*Math.atan(Math.exp(y*Math.PI/20037508.342789244))-Math.PI/2)*180/Math.PI];
function convertGeometry(g){if(!g)return g;const convert=(v,depth)=>depth===0?mercatorToLonLat(v):v.map(item=>convert(item,depth-1));const depth={Point:0,MultiPoint:1,LineString:1,MultiLineString:2,Polygon:2,MultiPolygon:3}[g.type];return depth===undefined?g:{...g,coordinates:convert(g.coordinates,depth)};}
const svg=d3.select('#gs-map'),root=svg.append('g'),land=root.append('g'),relLayer=root.append('g'),connections=root.append('g'),recommendationLayer=root.append('g'),dots=root.append('g'),routeDots=root.append('g'),waterLayer=root.append('g'),cityLayer=root.append('g'),projection=d3.geoMercator(),path=d3.geoPath(projection);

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
            document.getElementById('gs-label-kota').value,

        manifestUrl:
            @json(asset('data/kab-kota/manifest.json')),

        labelsUrl:
            @json(asset('data/indonesia-ibu-kota.json'))

    })

    : null;

let currentZoom=1,currentT=d3.zoomIdentity,currentItems=[],raf=0;const zoom=d3.zoom().scaleExtent([1,16]).on('zoom',event=>{currentZoom=event.transform.k;currentT=event.transform;root.attr('transform',event.transform);if(!raf)raf=requestAnimationFrame(()=>{raf=0;drawDots();drawLabels();routeDots.selectAll('circle').attr('r',7/currentZoom);});});svg.call(zoom);

let base=null,segmentsRel=null,selectedPoint=null;

// GS.03: pertahankan pusat geografis
// ketika proyeksi dihitung ulang.

let ukuranPetaGeospasial = null;

const rad=Math.PI/180,haversine=(a,b)=>{const dl=(Number(b.lat)-Number(a.lat))*rad,doLon=(Number(b.lon)-Number(a.lon))*rad,h=Math.sin(dl/2)**2+Math.cos(Number(a.lat)*rad)*Math.cos(Number(b.lat)*rad)*Math.sin(doLon/2)**2;return 6371.0088*2*Math.asin(Math.min(1,Math.sqrt(h)));};
const formatKm=n=>new Intl.NumberFormat('id-ID',{maximumFractionDigits:1}).format(n)+' km',coord=p=>projection([Number(p.lon),Number(p.lat)]);
const rawPoints=managed.map(f=>({...f,id:'db-'+f.id,lat:Number(f.lat),lon:Number(f.lon),id_moda:Number(f.id_moda),is_osm:f.is_osm===true||(f.is_osm==null&&f.sumber==='OpenStreetMap via Overpass Turbo'),jenis_fasilitas_osm:f.jenis_fasilitas_osm||null,status_pencocokan:f.status_pencocokan||null,perlu_verifikasi:f.perlu_verifikasi===true,layak_rekomendasi:f.layak_rekomendasi!==false})).map(f=>({...f,perlu_verifikasi:f.is_osm||f.perlu_verifikasi,layak_rekomendasi:!f.is_osm&&f.layak_rekomendasi})).filter(f=>Number.isFinite(f.lat)&&Number.isFinite(f.lon)&&Math.abs(f.lat)<=90&&Math.abs(f.lon)<=180);
pengajuan.forEach((r,i)=>{const opt=document.createElement('option');opt.value=String(i);opt.textContent=`${r.laporan} | ${r.asal.nama} → ${r.tujuan.nama} (${modeNames[r.moda]})${r.kategori_geospasial!=='FINAL'?' · '+r.label_geospasial:''}`;el('gs-pengajuan').appendChild(opt);});
if(requestedKab){const index=pengajuan.findIndex(r=>String(r.id_asal)===String(requestedKab)&&(!requestedModa||String(r.moda)===String(requestedModa)));if(index>=0)el('gs-pengajuan').value=String(index);}
function drawLabels(){

    if (iasDistrictDetail) {
        iasDistrictDetail.schedule();
    }
const k=currentZoom,citySetting=el('gs-label-kota').value,waterSetting=el('gs-label-air').value,w=svg.node().clientWidth||900,h=svg.node().clientHeight||600;const show=(d,setting)=>setting==='SEMUA'||(setting==='UTAMA'&&d.major)||(setting==='OTOMATIS'&&(d.major||k>=2.3));
// Ukuran huruf dan titik dibuat tetap di layar (dibagi k). Label yang bertumpuk disembunyikan; label utama diprioritaskan.
const placed=[],hit=(b)=>placed.some(p=>b[0]<p[2]&&b[2]>p[0]&&b[1]<p[3]&&b[3]>p[1]),inside=(sx,sy)=>sx>-80&&sy>-30&&sx<w+80&&sy<h+30;
const fitText=(d,size,centered)=>{const [x,y]=coord(d),sx=currentT.x+k*x,sy=currentT.y+k*y;if(!inside(sx,sy))return false;const tw=d.name.length*size*.6+(centered?0:8),box=centered?[sx-tw/2,sy-size,sx+tw/2,sy+4]:[sx+4,sy-size-6,sx+4+tw,sy+3];if(hit(box))return false;placed.push(box);return true;};
const byRank=(a,b)=>(b.major-a.major);
const citySize=d=>d.major?12:10,waterSize=d=>d.major?13:11;
const visibleCities=citySetting==='HIDE'?[]:cities.filter(d=>show(d,citySetting)).sort(byRank).filter(d=>fitText(d,citySize(d),false));
const visibleWaters=waterSetting==='HIDE'?[]:waters.filter(d=>show(d,waterSetting)).sort(byRank).filter(d=>fitText(d,waterSize(d),true));
cityLayer.selectAll('circle').data(visibleCities,d=>d.name).join('circle').attr('class','gs-city-dot').attr('cx',d=>coord(d)[0]).attr('cy',d=>coord(d)[1]).attr('r',d=>(d.major?3:2.2)/k);
cityLayer.selectAll('text').data(visibleCities,d=>d.name).join('text').attr('class','gs-city-label').attr('x',d=>coord(d)[0]+6/k).attr('y',d=>coord(d)[1]-5/k).style('font-size',d=>citySize(d)/k+'px').style('stroke-width',3/k+'px').style('font-weight',d=>d.major?'800':'600').text(d=>d.name);
waterLayer.selectAll('text').data(visibleWaters,d=>d.name).join('text').attr('class','gs-water-label').attr('text-anchor','middle').attr('x',d=>coord(d)[0]).attr('y',d=>coord(d)[1]).style('font-size',d=>waterSize(d)/k+'px').style('stroke-width',3/k+'px').text(d=>d.name);}
// ---- Titik fasilitas: dikelompokkan (cluster) pada zoom rendah, ukuran tetap di layar ----

/*
 * IAS GS.04 FACILITY MARKERS
 *
 * Ikon SVG tanpa dependency tambahan.
 * Ukuran marker dihitung dalam satuan piksel layar.
 */

const gsFacilityIcons = Object.freeze({

    darat:
        'M5 17H3V8a3 3 0 0 1 3-3h12a3 3 0 0 1 3 3v9h-2M5 17h14M5 17v3M19 17v3M3 11h18M7 5v6M17 5v6M7 14h1M16 14h1',

    laut:
        'M12 2v4M7 6h10v6M4 12l8-3 8 3-3 6M4 12l3 6M3 20q3 2 6 0 3 2 6 0 3 2 6 0',

    udara:
        'M17 3l4 1-1 4-6 6 2 6-2 2-5-5-3 2-2-2 2-3-5-5 2-2 6 2z',

    kereta:
        'M5 8a4 4 0 0 1 4-4h6a4 4 0 0 1 4 4v8a3 3 0 0 1-3 3H8a3 3 0 0 1-3-3zM5 11h14M8 15h1M15 15h1M8 19l-2 3M16 19l2 3',

    osm:
        'M20 10c0 5-8 11-8 11S4 15 4 10a8 8 0 1 1 16 0zM12 7a3 3 0 1 0 0 6 3 3 0 0 0 0-6',

    warning:
        'M12 3 2 21h20zM12 9v5M12 17h.01',

    lainnya:
        'M12 3v18M3 12h18'

});

function gsJenisMarker(f){

    // OSM tetap mempunyai identitas tersendiri.
    // Tidak disamakan dengan fasilitas resmi.

    if(f.is_osm){

        return {
            icon: 'osm',
            fill: f.jenis_fasilitas_osm === 'KANDIDAT_TERMINAL'
                ? '#f59e0b'
                : '#94a3b8',
            stroke: '#475569',
            sw: 1.2
        };

    }

    if(f.perlu_verifikasi){

        return {
            icon: 'warning',
            fill: '#dc2626',
            stroke: '#fff',
            sw: 1.5
        };

    }

    const icon = {

        1: 'darat',
        2: 'laut',
        3: 'udara',
        4: 'kereta'

    }[Number(f.id_moda)] || 'lainnya';

    return {
        icon,
        fill: colors[f.id_moda] || '#64748b',
        stroke: '#fff',
        sw: 1.2
    };

}


/*
 * IAS GSR.01 INDIVIDUAL MARKERS
 *
 * Marker individual tanpa clustering.
 * Radius dalam satuan piksel layar.
 */

function radiusMarkerGeospasial(
    zoomLevel,
    selected=false,
    osm=false
){

    if(selected){

        return 9;

    }

    const k = Math.max(

        1,

        Math.min(16,Number(zoomLevel)||1)

    );

    const radius = Math.max(

        2.4,

        5/Math.pow(k,.27)

    );

    return osm

        ? Math.max(2,radius*.75)

        : radius;

}

function markerMasukViewport(
    x,
    y,
    transform,
    width,
    height,
    margin=35
){

    if(

        !Number.isFinite(x) ||

        !Number.isFinite(y)

    ){

        return false;

    }

    const screenX =

        x*transform.k+transform.x;

    const screenY =

        y*transform.k+transform.y;

    return screenX>=-margin &&

        screenX<=width+margin &&

        screenY>=-margin &&

        screenY<=height+margin;

}

function pilihMarkerGeospasial(
    items,
    selected,
    layerActive
){

    if(layerActive){

        return items;

    }

    if(!selected){

        return [];

    }

    const match = items.find(

        f=>f.id===selected.id

    );

    return match ? [match] : [];

}


function titikFasilitas(f){

    const jenis = gsJenisMarker(f);

    const selected =

        selectedPoint!==null &&

        selectedPoint.id===f.id;

    const r = radiusMarkerGeospasial(

        currentZoom,

        selected,

        f.is_osm

    );

    return {

        ...jenis,

        selected,

        r,

        showIcon:selected,

        iconPath:gsFacilityIcons[jenis.icon]

    };

}

function drawDots(){

    if(!base) return;

    const k = currentZoom;

    const width = svg.node().clientWidth;

    const height = svg.node().clientHeight;

    if(width<=0 || height<=0) return;

    const facilities = pilihMarkerGeospasial(

        currentItems,

        selectedPoint,

        (selectedModa()==="1" ? true : layerEnabled("fasilitas"))

    );

    const markers = [];

    facilities.forEach(f=>{

        const point = coord(f);

        if(

            !Array.isArray(point) ||

            point.length<2

        ){

            return;

        }

        const [x,y] = point;

        // Hanya render titik dalam viewport.
        // Data fasilitas tidak dibuang.

        if(!markerMasukViewport(

            x,

            y,

            currentT,

            width,

            height

        )){

            return;

        }

        const style = titikFasilitas(f);

        markers.push({

            key:'p:'+f.id,

            x,

            y,

            f,

            style,

            radius:style.r

        });

    });

    const nodes = dots

        .selectAll('g.gs-mk')

        .data(markers,d=>d.key)

        .join(enter=>{

            const n = enter.append('g')

                .attr('class','gs-mk')

                .attr('role','button')

                .attr('tabindex',0);

            n.append('circle')

                .attr('class','gs-marker-selection');

            n.append('circle')

                .attr('class','gs-marker-main gs-point');

            n.append('path')

                .attr('class','gs-marker-icon');

            n.append('circle')

                .attr('class','gs-marker-hit');

            n.append('title');

            return n;

        });

    nodes.attr(

        'transform',

        d=>`translate(${d.x},${d.y}) scale(${1/k})`

    );

    nodes.classed(

        'gs-marker-selected',

        d=>d.style.selected

    );

    nodes.select('.gs-marker-selection')

        .attr('r',d=>d.radius+3)

        .attr(

            'display',

            d=>d.style.selected ? null : 'none'

        );

    nodes.select('.gs-marker-main')

        .attr('r',d=>d.radius)

        .attr('fill',d=>d.style.fill)

        .attr('fill-opacity',d=>d.style.selected?1:.85)

        .attr('stroke',d=>d.style.stroke)

        .attr(

            'stroke-width',

            d=>d.style.selected

                ? 1.5

                : Math.min(1.2,Number(d.style.sw)||.8)

        );

    nodes.select('.gs-marker-icon')

        .attr(

            'display',

            d=>d.style.showIcon ? null : 'none'

        )

        .attr('d',d=>d.style.iconPath)

        .attr('transform',d=>{

            const size = d.radius*1.4;

            return `translate(${-size/2},${-size/2}) scale(${size/24})`;

        });

    nodes.select('.gs-marker-hit')

        .attr(

            'r',

            d=>d.style.selected

                ? 12

                : Math.max(4,d.radius+1)

        );

    function label(d){

        const status = d.f.is_osm

            ? ' - OSM, belum diverifikasi'

            : d.f.perlu_verifikasi

                ? ' - Perlu pemeriksaan'

                : '';

        return `${d.f.nama} - ${kind[d.f.id_moda] || 'Fasilitas'}${status}`;

    }

    nodes.attr('aria-label',label)

        .select('title')

        .text(label);

    function aktifkanMarker(d){

        selectedPoint = d.f;

        update();

        showFacilityDetail(d.f);

        bukaCardGeospasial('fasilitas',d.f);

    }

    nodes.on('click',(event,d)=>{

        event.stopPropagation();

        aktifkanMarker(d);

    });

    nodes.on('keydown',(event,d)=>{

        if(

            event.key==='Enter' ||

            event.key===' '

        ){

            event.preventDefault();

            event.stopPropagation();

            aktifkanMarker(d);

        }

    });

    nodes.filter(

        d=>d.style.selected

    ).raise();

}

/*
 * IAS GS.07 NEAREST FACILITY
 *
 * Seluruh kandidat berasal dari fasilitas yang
 * telah diizinkan oleh backend.
 *
 * Filter eksplorasi visual tidak membatasi
 * cakupan kandidat analisis rekomendasi.
 */

function fasilitasLayakAnalisis(f,moda){

    return Number(f.id_moda)===Number(moda)

        && f.layak_rekomendasi===true

        && !f.is_osm

        && !f.perlu_verifikasi

        && Number.isFinite(Number(f.lat))

        && Number.isFinite(Number(f.lon))

        && Math.abs(Number(f.lat))<=90

        && Math.abs(Number(f.lon))<=180;

}

function urutkanFasilitasTerdekat(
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

function analisisFasilitasTerdekat(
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
            fasilitasLayakAnalisis(f,r.moda)
        ){

            unik.set(String(f.id),f);

        }

    });

    const eligible=[...unik.values()];

    // Seluruh fasilitas terdekat.
    // Digunakan untuk informasi kesenjangan.

    const semuaAsal=urutkanFasilitasTerdekat(
        r.asal,
        eligible,
        hitungJarak
    );

    const semuaTujuan=urutkanFasilitasTerdekat(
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
function pilihPasanganAnalisis(
    hasil,
    idAsal,
    idTujuan
){

    return hasil.pairs.find(pair=>

        String(pair.a.id)===String(idAsal) &&

        String(pair.b.id)===String(idTujuan)

    ) || hasil.terbaik;

}


let gsAnalisisCache = null;

let gsPilihanPasangan = null;

function ambilAnalisisGeospasial(r){

    const radius=radiusGapAktif();

    const relationId=String(

        r.id_hubungan ??

        `${r.id}:${r.id_asal}:${r.id_tujuan}:${r.moda}`

    );

    const key=JSON.stringify([
        relationId,
        radius
    ]);

    if(
        !gsAnalisisCache ||
        gsAnalisisCache.key!==key
    ){

        gsAnalisisCache={

            key,

            hasil:analisisFasilitasTerdekat(

                r,

                rawPoints,

                haversine,

                radius

            )

        };

        gsPilihanPasangan=null;

    }

    return gsAnalisisCache.hasil;

}
function nodeAnalisisGeospasial(
    label,
    nama,
    warna
){

    return `

        <div class="gs-nearest-node">

            <span

                class="gs-nearest-node-dot"

                style="background:${warna}"

            ></span>

            <div class="gs-nearest-node-info">

                <small>${esc(label)}</small>

                <strong>${esc(nama)}</strong>

            </div>

        </div>

    `;

}

function opsiAnalisisGeospasial(
    items,
    arah,
    pair
){

    const isAsal = arah==='asal';

    const selected = isAsal ? pair.a : pair.b;

    const opposite = isAsal ? pair.b : pair.a;

    return items.map(item=>{

        const f = item.f;

        const same = String(f.id)===String(selected.id);

        const disabled = String(f.id)===String(opposite.id);

        return `

            <label class="gs-nearest-option">

                <input

                    type="radio"

                    name="gs-nearest-${arah}"

                    data-gs-nearest="${arah}"

                    value="${esc(f.id)}"

                    ${same?'checked':''}

                    ${disabled?'disabled':''}

                >

                <span class="gs-nearest-option-info">

                    <strong>${esc(f.nama)}</strong>

                    <small>

                        ${esc(f.kab_kota || 'Wilayah belum ditetapkan')}

                    </small>

                    <small>

                        ${esc(f.sumber || 'Sumber belum tersedia')}

                    </small>

                </span>

                <span class="gs-nearest-km">

                    ${formatKm(item.jarak)}

                </span>

            </label>

        `;

    }).join('');

}

function gambarRekomendasi(){

    const roadRoute=gsdSelectedRoadRoute();

    if(roadRoute){

        gsdDrawRoadRecommendation(roadRoute);

        return;

    }

    if(gsdAccessKey!==null){

        gsdClearAccess();

    }

    gsrRenderRadiusGeografis();
    gsrJadwalkanHasilRadius();

    const pilihan = el('gs-pengajuan').value;

    const r = pilihan===''

        ? null

        : pengajuan[Number(pilihan)];

    if(!r){

        gsAnalisisCache = null;

        gsPilihanPasangan = null;

        recommendationLayer.selectAll('line').remove();

        routeDots.selectAll('*').remove();

        return;

    }

    const hasil = ambilAnalisisGeospasial(r);

    const pair = pilihPasanganAnalisis(

        hasil,

        gsPilihanPasangan?.asal,

        gsPilihanPasangan?.tujuan

    );

    const lines = pair

        ? [

            {from:r.asal,to:pair.a,main:false},

            {from:pair.a,to:pair.b,main:true},

            {from:pair.b,to:r.tujuan,main:false}

        ]

        : [];

    recommendationLayer.selectAll('line')

        .data(lines)

        .join('line')

        .attr('class',d=>

            d.main

                ? 'gs-recommend gs-service'

                : 'gs-recommend'

        )

        .attr('x1',d=>coord(d.from)[0])

        .attr('y1',d=>coord(d.from)[1])

        .attr('x2',d=>coord(d.to)[0])

        .attr('y2',d=>coord(d.to)[1]);

    const ends = [

        {...r.asal,type:'Daerah asal'},

        {...r.tujuan,type:'Daerah tujuan'}

    ];

    if(pair){

        ends.push(

            {...pair.a,type:'Fasilitas asal'},

            {...pair.b,type:'Fasilitas tujuan'}

        );

    }

    routeDots.selectAll('circle')

        .data(ends,d=>d.type)

        .join('circle')

        .attr('class','gs-route-point')

        .attr('r',7/currentZoom)

        .attr('cx',d=>coord(d)[0])

        .attr('cy',d=>coord(d)[1])

        .attr('fill',d=>

            d.type.startsWith('Daerah')

                ? '#c8372d'

                : '#142b47'

        )

        .on('click',(event,d)=>{

            event.stopPropagation();

            if(d.type.startsWith('Fasilitas')){

                const f = rawPoints.find(

                    f=>String(f.id)===String(d.id)

                );

                if(f){

                    selectedPoint = currentItems.some(

                        item=>item.id===f.id

                    ) ? f : null;

                    drawDots();

                    showFacilityDetail(f);

                    bukaCardGeospasial('fasilitas',f);

                }

            }else{

                selectedPoint = null;

                bukaCardGeospasial('rekomendasi');

                gambarRekomendasi();

                drawDots();

            }

        });

    routeDots.selectAll('title')

        .data(ends,d=>d.type)

        .join('title')

        .text(d=>d.type+': '+d.nama);

    // Jangan timpa card fasilitas, cluster,
    // atau garis akses yang sedang dibuka.

    if(

        !gsDetailHost.hidden &&

        gsCardType!=='rekomendasi'

    ){

        return;

    }

    const detail = el('gs-detail');

    const intro = `

        <h3>Analisis Fasilitas Terdekat</h3>

        <div class="gs-nearest-intro">

            <strong>${esc(r.laporan)}</strong>

            <span> · ${esc(modeNames[r.moda])}</span>

            <div style="margin-top:5px">

                ${esc(r.asal.nama)}

                &rarr;

                ${esc(r.tujuan.nama)}

            </div>

            <div style="margin-top:5px;font-size:10px">

                ${hasil.jumlahLayak} fasilitas memenuhi

                syarat seleksi spasial dalam cakupan akun.

            </div>

        </div>

    `;

    const note = `

        <div class="gs-nearest-note">

            Analisis menggunakan semua fasilitas layak

            sesuai moda dan hak akses akun, bukan hanya

            fasilitas yang sedang terlihat pada peta.

            <br><br>

            Jarak merupakan garis lurus geografis.

            Belum mempertimbangkan jaringan jalan,

            trayek, kapasitas, jadwal, maupun

            layanan transportasi aktual.

        </div>

    `;

    if(!pair){

        detail.innerHTML = intro + `

            <div class="gs-nearest-note">

                Belum tersedia dua fasilitas berbeda

                dengan moda yang sesuai dan memenuhi

                syarat rekomendasi spasial.

            </div>

        ` + note;

        return;

    }

    const oldScroll = gsDetailHost

        .querySelector('.gs-card-content')

        .scrollTop;

    const color = colors[r.moda] || '#64748b';

    const otomatis =

        pair.a.id===hasil.terbaik.a.id &&

        pair.b.id===hasil.terbaik.b.id;

    detail.innerHTML = intro + `

        <div class="gs-nearest-heading">

            ${otomatis

                ? 'Pasangan dengan akses terpendek'

                : 'Pasangan alternatif pilihan pengguna'}

        </div>

        <div class="gs-nearest-flow">

            ${nodeAnalisisGeospasial(

                'Daerah asal',r.asal.nama,'#c8372d'

            )}

            <div class="gs-nearest-distance">

                Akses asal: ${formatKm(pair.da)}

            </div>

            ${nodeAnalisisGeospasial(

                'Fasilitas asal',pair.a.nama,color

            )}

            <div class="gs-nearest-distance">

                Antarfasilitas:

                ${formatKm(haversine(pair.a,pair.b))}

            </div>

            ${nodeAnalisisGeospasial(

                'Fasilitas tujuan',pair.b.nama,color

            )}

            <div class="gs-nearest-distance">

                Akses tujuan: ${formatKm(pair.db)}

            </div>

            ${nodeAnalisisGeospasial(

                'Daerah tujuan',r.tujuan.nama,'#c8372d'

            )}

        </div>

        <div class="gs-nearest-section">

            <span class="gs-nearest-heading">

                Alternatif fasilitas asal

            </span>

            ${opsiAnalisisGeospasial(

                hasil.asal,'asal',pair

            )}

        </div>

        <div class="gs-nearest-section">

            <span class="gs-nearest-heading">

                Alternatif fasilitas tujuan

            </span>

            ${opsiAnalisisGeospasial(

                hasil.tujuan,'tujuan',pair

            )}

        </div>

        <div class="gs-nearest-total">

            <small>Total jarak akses asal dan tujuan</small>

            <strong>${formatKm(pair.total)}</strong>

            <small>

                Tidak termasuk jarak antarfasilitas.

            </small>

        </div>

        <button

            type="button"

            class="gs-nearest-reset"

            data-gs-nearest-reset

        >

            Gunakan pasangan otomatis

        </button>

    ` + note;

    gsDetailHost

        .querySelector('.gs-card-content')

        .scrollTop = oldScroll;

    jadwalkanCardGeospasial();

}

const layerEnabled=key=>{const input=document.querySelector(`[data-layer="${key}"]`);return input?input.checked:false;},selectedModa=()=>el('gs-moda').value,selectedSumber=()=>el('gs-sumber').value,selectedJenisOsm=()=>el('gs-jenis-osm').value;
function lolosFilterSumber(f){switch(selectedSumber()){case 'SEMUA':return true;case 'OSM':return f.is_osm;case 'KEMENHUB':return !f.is_osm&&String(f.sumber||'').startsWith('Kemenhub');case 'GEOJSON':return !f.is_osm&&f.sumber==='GeoJSON Tim Statistika (Sementara)';default:return false;}}
function lolosFilterOsm(f){const jenis=selectedJenisOsm();return jenis==='SEMUA'||(f.is_osm&&f.jenis_fasilitas_osm===jenis);}
function sinkronkanFilterOsm(){const nonOsm=['KEMENHUB','GEOJSON'].includes(selectedSumber());el('gs-jenis-osm').disabled=nonOsm;if(nonOsm)el('gs-jenis-osm').value='SEMUA';}
const near=(a,b)=>Math.abs(a[0]-b[0])<.002&&Math.abs(a[1]-b[1])<.002,linked=(feature,p)=>{const g=feature.geometry;if(!g)return false;const parts=g.type==='LineString'?[g.coordinates]:g.type==='MultiLineString'?g.coordinates:[];return parts.some(segment=>segment.length&&(near(segment[0],[p.lon,p.lat])||near(segment[segment.length-1],[p.lon,p.lat])));};
function showDetail(f,key){const rows=Object.entries(f.properties||{}).filter(([k,v])=>v!==null&&v!==''&&!['fid','NO','no'].includes(k));el('gs-detail').innerHTML=`<h3>${esc(labels[key])}</h3><dl>${rows.map(([k,v])=>`<dt>${esc(k.replace(/_/g,' '))}</dt><dd>${esc(typeof v==='object'?JSON.stringify(v):v)}</dd>`).join('')}</dl>`;}
function showFacilityDetail(f){let warning='';if(f.is_osm){warning=`<dt>Status verifikasi</dt><dd class="gs-warning">${esc(f.status_verifikasi||'BELUM_DIVERIFIKASI')}</dd><dt>Jenis fasilitas OSM</dt><dd>${esc((f.jenis_fasilitas_osm||'BELUM_DIKLASIFIKASIKAN').replaceAll('_',' '))}</dd><dt>Status pencocokan wilayah</dt><dd>${esc(f.status_pencocokan||'Belum diketahui')}</dd><dd style="font-size:11px;color:#71849a;margin-top:9px">Data OSM belum membuktikan status terminal resmi maupun operasionalnya. Tidak digunakan untuk rekomendasi otomatis.</dd>`;}else if(f.perlu_verifikasi){warning='<dt>Status pemeriksaan</dt><dd class="gs-warning">Koordinat perlu diperiksa. Tidak digunakan untuk rekomendasi otomatis.</dd>';}
const tipeTerminal=f.tipe_terminal?`<dt>Tipe terminal</dt><dd>${esc(f.tipe_terminal)}</dd>`:'';el('gs-detail').innerHTML=`<h3>${esc(f.nama)}</h3><dl><dt>Moda</dt><dd>${esc(kind[f.id_moda]||'Tidak diketahui')}</dd><dt>Kabupaten/Kota terkait</dt><dd>${esc(f.kab_kota||'Belum ditetapkan')}</dd><dt>Provinsi</dt><dd>${esc(f.provinsi||'Belum ditetapkan')}</dd><dt>Latitude</dt><dd>${esc(f.lat)}</dd><dt>Longitude</dt><dd>${esc(f.lon)}</dd><dt>Sumber data</dt><dd>${esc(f.sumber)}</dd>${tipeTerminal}${warning}</dl>`;}
function update(){
    if(typeof gsdRefreshRoadLayer==='function'){
        gsdRefreshRoadLayer();
    }
    const totals=[];
    renderHubunganGeospasial();
const items=rawPoints.filter(f=>(!selectedModa()||String(f.id_moda)===selectedModa())&&lolosFilterSumber(f)&&lolosFilterOsm(f)&&facilityAllowedV3(f)); syncFacilityV3();totals.push(`${items.length} fasilitas sesuai filter`,`${items.filter(f=>f.is_osm).length} OSM`,`${items.filter(f=>f.is_osm&&f.jenis_fasilitas_osm==='KANDIDAT_TERMINAL').length} kandidat terminal OSM`);

if(
    selectedPoint &&
    !items.some(f=>f.id===selectedPoint.id)
){

    selectedPoint = null;

    el('gs-detail').innerHTML =

        '<h3>Informasi lokasi</h3>' +

        '<p>Pilih fasilitas yang sesuai dengan filter aktif.</p>';

}

currentItems=items;

if(gsSearchInput.value.trim()){

    renderCariFasilitas();

}

drawDots();

relLayer.selectAll('path').data(el('gs-show-rail').checked?(segmentsRel?.features||[]):[]).join('path').attr('class','gs-rail').attr('d',path);gambarRekomendasi();
if(selectedPoint){
    showFacilityDetail(selectedPoint);
}
sinkronTombolDetailGeospasial();
jadwalkanCardGeospasial();el('gs-summary').textContent=totals.join(' · ');
renderStatistikGeospasial();
renderGapGeospasial();}


// IAS GSD.03B2 ROAD RENDERER

const gsdRoadApiAvailable=@json(app()->environment(['local','testing']));

let gsdRoadRenderer=null;

let gsdRoadPanel=null;

let gsdRoadLegend=null;

let gsdRoadEnabled=false;

let gsdRoadMode='kelas';

let gsdLastModa=null;

function gsdRoadAllowed(){

    const moda=el('gs-moda').value;

    return gsdRoadApiAvailable &&

        (moda==='' || moda==='1');

}

function gsdUpdateRoadLegend(){

    if(!gsdRoadLegend) return;

    const legend=gsdRoadLegend;

    legend.hidden=

        !gsdRoadAllowed() ||

        !gsdRoadEnabled;

    legend.replaceChildren();

    const heading=document.createElement('div');

    heading.className='gsd-road-legend-heading';

    heading.textContent='Jaringan jalan nasional PU';

    legend.appendChild(heading);

    for(const [label,color] of

        window.IASRoadLayer.legendItems(gsdRoadMode)

    ){

        const row=document.createElement('div');

        row.className='gsd-road-legend-row';

        const line=document.createElement('span');

        line.className='gsd-road-legend-line';

        line.style.background=color;

        const text=document.createElement('span');

        text.textContent=label;

        row.append(line,text);

        legend.appendChild(row);

    }

    const note=document.createElement('small');

    note.textContent=

        gsdRoadMode==='kondisi'

            ? 'Kategori visual IAS, bukan standar resmi PU.'

            : 'Sumber: Kementerian PU, 2025 Semester 2.';

    legend.appendChild(note);

}

function gsdAttachRoadLegend(){

    if(gsdRoadLegend) return;

    const body=document.querySelector(

        '.gs-legend [data-gsr-legend-content]'

    ) || document.querySelector(

        '.gs-legend .gsr-legend-body'

    ) || document.querySelector(

        '.gs-legend .gs-legend-content'

    ) || document.querySelector(

        '.gs-legend .gs-legend-body'

    );

    if(!body) return;

    gsdRoadLegend=document.createElement('div');

    gsdRoadLegend.className='gsd-road-legend';

    body.appendChild(gsdRoadLegend);

    gsdUpdateRoadLegend();

}

function gsdRoadNumber(value,suffix=''){

    const n=window.IASRoadLayer.numeric(value);

    return n===null

        ? 'Belum tersedia'

        : new Intl.NumberFormat('id-ID',{

            maximumFractionDigits:2

        }).format(n)+suffix;

}

function gsdShowRoadDetail(p){

    const panel=gsdRoadPanel;

    if(!panel) return;

    const detail=panel.querySelector(

        '#gsd-road-selected'

    );

    detail.hidden=false;

    detail.replaceChildren();

    const title=document.createElement('strong');

    title.textContent=p.link_name || 'Ruas tanpa nama';

    title.style.color='#183653';

    detail.appendChild(title);

    const entries=[

        ['Kode ruas',p.linkid],

        ['Kabupaten/Kota',p.city_regency],

        ['Kode wilayah PU',p.bm_prov_id],

        ['Kelas jalan',p.road_class],

        ['Fungsi jalan',p.road_function],

        ['Panjang ruas',gsdRoadNumber(p.real_length,' km')],

        ['Kondisi baik',gsdRoadNumber(p.good_km,' km')],

        ['Kondisi sedang',gsdRoadNumber(p.fair_km,' km')],

        ['Rusak ringan',gsdRoadNumber(p.poor_km,' km')],

        ['Rusak berat',gsdRoadNumber(p.bad_km,' km')],

        ['Kemantapan',gsdRoadNumber(

            window.IASRoadLayer.percent(p.mantap_psn),'%'

        )],

        ['Periode',`${p.year ?? '-'} / Semester ${p.semester ?? '-'}`]

    ];

    const dl=document.createElement('dl');

    dl.style.margin='8px 0';

    for(const [label,value] of entries){

        const dt=document.createElement('dt');

        dt.textContent=label;

        dt.style.cssText=

            'font-size:9px;color:#64748b;margin-top:7px';

        const dd=document.createElement('dd');

        dd.textContent=String(value ?? 'Belum tersedia');

        dd.style.cssText=

            'margin:2px 0;font-size:11px;color:#183653;overflow-wrap:anywhere';

        dl.append(dt,dd);

    }

    detail.appendChild(dl);

    const note=document.createElement('small');

    note.textContent=

        'Referensi PU. Kondisi terkini dan kesesuaian kendaraan perlu diverifikasi.';

    detail.appendChild(note);

    const accordion=panel.closest('details');

    if(accordion){

        accordion.open=true;

    }

}

function gsdSyncRoadControls(){

    if(!gsdRoadPanel) return;

    const moda=el('gs-moda').value;

    const allowed=gsdRoadAllowed();

    if(moda!==gsdLastModa){

        gsdLastModa=moda;

        gsdRoadEnabled=moda==='1';

        gsdRoadPanel.querySelector(

            '#gsd-road-selected'

        ).hidden=true;

    }

    if(!allowed){

        gsdRoadEnabled=false;

    }

    gsdRoadPanel.hidden=!allowed;

    gsdRoadPanel.querySelector(

        '#gsd-road-enabled'

    ).checked=gsdRoadEnabled;

    gsdRoadPanel.querySelector(

        '.gsd-road-options'

    ).hidden=!gsdRoadEnabled;

    gsdUpdateRoadLegend();

    if(!gsdRoadEnabled){

        gsdRoadRenderer?.clear();

    }

}

function gsdInitRoadLayer(){

    if(

        gsdRoadRenderer ||

        !gsdRoadApiAvailable ||

        !window.IASRoadLayer

    ){

        return;

    }

    const container=el('gs-layers');

    if(!container){

        console.warn('[IAS] Kontrol layer tidak ditemukan.');

        return;

    }

    gsdRoadPanel=document.createElement('section');

    gsdRoadPanel.className='gsd-road-panel';

    gsdRoadPanel.innerHTML=`

        <label class="gsd-road-toggle">

            <input type="checkbox" id="gsd-road-enabled">

            <span>

                <strong>Jaringan jalan nasional</strong>

                <small>Kementerian PU | 2025 Semester 2</small>

            </span>

        </label>

        <div class="gsd-road-options" hidden>

            <label for="gsd-road-mode">Warna ruas jalan</label>

            <select id="gsd-road-mode">

                <option value="kelas">Kelas jalan</option>

                <option value="kondisi">Kemantapan jalan</option>

            </select>

            <div class="gsd-road-status" role="status">

                3.306 ruas pada dataset

            </div>

            <p class="gsd-road-note">

                Perbesar peta minimal 4x untuk memilih ruas.

                Jaringan referensi, bukan hasil routing.

            </p>

            <div id="gsd-road-selected" hidden></div>

        </div>

    `;

    container.appendChild(gsdRoadPanel);

    const toggle=el('gsd-road-enabled');

    const mode=el('gsd-road-mode');

    const status=gsdRoadPanel.querySelector(

        '.gsd-road-status'

    );

    gsdRoadRenderer=window.IASRoadLayer.create({

        root,

        beforeLayer:relLayer,

        svg,

        projection,

        path,

        getTransform:()=>currentT,

        getZoom:()=>currentZoom,

        getEnabled:()=>

            gsdRoadEnabled && gsdRoadAllowed(),

        getMode:()=>gsdRoadMode,

        onStatus:message=>{

            status.textContent=message;

        },

        onSelect:gsdShowRoadDetail,

        manifestUrl:

            @json(route('peta.geospasial.jalan.manifest')),

        geometryBase:

            @json(url('/peta-geospasial/jalan-pu'))

    });

    toggle.addEventListener('change',()=>{

        gsdRoadEnabled=toggle.checked;

        gsdSyncRoadControls();

        if(gsdRoadEnabled){

            gsdRoadRenderer.restart();

        }else{

            el('gsd-road-selected').hidden=true;

        }

    });

    mode.addEventListener('change',()=>{

        gsdRoadMode=

            mode.value==='kondisi'

                ? 'kondisi'

                : 'kelas';

        gsdRoadRenderer.repaint();

        gsdUpdateRoadLegend();

    });

    el('gs-moda').addEventListener('change',()=>{

        gsdSyncRoadControls();

        gsdRoadRenderer.schedule(0);

    });

    // Namespaced listener: tidak mengganti
    // event zoom utama atau listener radius.

    zoom.on('end.gsd-road',()=>{

        gsdRoadRenderer.schedule();

    });

    gsdAttachRoadLegend();

    gsdSyncRoadControls();

    console.info(

        '[IAS] GSD.03.B2 Road Layer aktif.'

    );

}

function gsdRefreshRoadLayer(){

    if(!gsdRoadRenderer) return;

    gsdSyncRoadControls();

    gsdRoadRenderer.schedule();

}

function gsdResetRoadLayer(){

    if(!gsdRoadRenderer) return;

    gsdLastModa=null;

    gsdRoadMode='kelas';

    el('gsd-road-mode').value='kelas';

    el('gsd-road-selected').hidden=true;

    gsdRoadRenderer.clear();

    requestAnimationFrame(()=>{

        gsdSyncRoadControls();

        gsdRoadRenderer.schedule(0);

    });

}

// END IAS GSD.03B2 ROAD RENDERER

// IAS GSD.04C ROAD RECOMMENDATION

let gsdAccessEngine=null;

let gsdAccessResult=null;

let gsdAccessPending=null;

let gsdAccessKey=null;

let gsdAccessLayer=null;

let gsdAccessRevision=0;

function gsdSelectedRoadRoute(){

    const r=gsrRuteTerpilih();

    if(!r || Number(r.moda)!==1){

        return null;

    }

    const active=gsrHubunganAktif().some(

        item=>String(item.id_hubungan)===

            String(r.id_hubungan)

    );

    return active?r:null;

}

function gsdRoadAccessKey(r){

    return JSON.stringify([

        String(r.id_hubungan),

        r.asal.lat,

        r.asal.lon,

        r.tujuan.lat,

        r.tujuan.lon,

        radiusGapAktif()

    ]);

}

function gsdGetAccessEngine(){

    if(!gsdRoadApiAvailable){

        return null;

    }

    if(!window.IASRoadAnalysis){

        return null;

    }

    if(!gsdAccessEngine){

        gsdAccessEngine=window.IASRoadAnalysis.create({

            manifestUrl:

                @json(route('peta.geospasial.jalan.manifest')),

            geometryBase:

                @json(url('/peta-geospasial/jalan-pu'))

        });

    }

    return gsdAccessEngine;

}

function gsdClearAccess(){

    gsdAccessRevision++;

    gsdAccessKey=null;

    gsdAccessResult=null;

    gsdAccessPending=null;

    if(gsdAccessLayer){

        gsdAccessLayer.selectAll('*').remove();

    }

}

function gsdAccessForRoute(r){

    if(!r || Number(r.moda)!==1){

        return null;

    }

    if(gsdAccessKey!==gsdRoadAccessKey(r)){

        return null;

    }

    return gsdAccessResult;

}

function gsdEnsureAccessLayer(){

    if(!gsdAccessLayer){

        gsdAccessLayer=root.append('g')

            .attr('class','gsd-access-layer')

            .attr('aria-hidden','true');

    }

    return gsdAccessLayer;

}

function gsdRenderAccessGraphics(r,result){

    const layer=gsdEnsureAccessLayer();

    const endpoints=[

        {

            key:'asal',

            region:r.asal,

            access:result?.asal

        },

        {

            key:'tujuan',

            region:r.tujuan,

            access:result?.tujuan

        }

    ];

    const valid=endpoints.filter(item=>

        window.IASRoadAnalysis?.validPoint(item.region)

    );

    const candidates=valid.filter(item=>

        item.access?.complete===true &&

        item.access.nearest &&

        window.IASRoadAnalysis.validPoint(

            item.access.nearest.point

        )

    );

    layer.selectAll('line.gsd-access-line')

        .data(candidates,d=>d.key)

        .join('line')

        .attr('class','gsd-access-line')

        .attr('x1',d=>coord(d.region)[0])

        .attr('y1',d=>coord(d.region)[1])

        .attr('x2',d=>coord(d.access.nearest.point)[0])

        .attr('y2',d=>coord(d.access.nearest.point)[1]);

    layer.selectAll('circle.gsd-access-origin')

        .data(valid,d=>d.key)

        .join('circle')

        .attr('class','gsd-access-origin')

        .attr('cx',d=>coord(d.region)[0])

        .attr('cy',d=>coord(d.region)[1])

        .attr('r',6/currentZoom);

    layer.selectAll('circle.gsd-access-point')

        .data(candidates,d=>d.key)

        .join('circle')

        .attr('class','gsd-access-point')

        .attr('cx',d=>coord(d.access.nearest.point)[0])

        .attr('cy',d=>coord(d.access.nearest.point)[1])

        .attr('r',4/currentZoom);

}

function gsdRoadDistance(value){

    if(value==null || !Number.isFinite(Number(value))){

        return 'Belum tersedia';

    }

    const km=Number(value);

    const fmt=new Intl.NumberFormat('id-ID',{

        maximumFractionDigits:2

    });

    return km<1

        ? fmt.format(km*1000)+' m'

        : fmt.format(km)+' km';

}

function gsdAccessStatusInfo(status){

    if(status==='DALAM_RADIUS'){

        return {

            label:'Dalam radius',

            css:'gsd-access-in'

        };

    }

    if(status==='DI_LUAR_RADIUS'){

        return {

            label:'Di luar radius',

            css:'gsd-access-out'

        };

    }

    return {

        label:'Data belum memadai',

        css:'gsd-access-unknown'

    };

}

function gsdRoadPercent(value){

    const n=window.IASRoadLayer.percent(value);

    if(n===null) return 'Belum tersedia';

    return new Intl.NumberFormat('id-ID',{

        maximumFractionDigits:2

    }).format(n)+'%';

}

function gsdAccessEndpointHtml(label,access){

    const nearest=access?.nearest;

    const p=nearest?.properties || {};

    const info=gsdAccessStatusInfo(access?.status);

    return `

        <div class="gsd-access-endpoint">

            <div class="gsd-access-label">

                ${esc(label)}

            </div>

            <div class="gsd-access-roadname">

                ${esc(p.link_name ||

                    'Ruas belum ditemukan')}

            </div>

            <div class="gsd-access-value">

                <span class="gsd-access-state ${info.css}">

                    ${esc(info.label)}

                </span>

                <strong>

                    ${esc(gsdRoadDistance(nearest?.distance))}

                </strong>

            </div>

            ${!access?.complete && nearest?`

                <div class="gsd-access-note">

                    Kandidat sementara. Pencarian belum lengkap.

                </div>

            `:''}

            <div class="gsd-access-attributes">

                <div>

                    <small>Kelas jalan</small>

                    <b>${esc(p.road_class || '-')}</b>

                </div>

                <div>

                    <small>Kemantapan ruas</small>

                    <b>

                        ${esc(gsdRoadPercent(p.mantap_psn))}

                    </b>

                </div>

                <div>

                    <small>Kode ruas</small>

                    <b>${esc(p.linkid ?? '-')}</b>

                </div>

                <div>

                    <small>Kabupaten/Kota ruas</small>

                    <b>${esc(p.city_regency || '-')}</b>

                </div>

            </div>

        </div>

    `;

}


/* IAS INTERACTIVE ROAD V19 */

function fokusRuasV19(lon,lat,button){

    if(!base || !Number.isFinite(lon) ||
       !Number.isFinite(lat)) return;

    const xy=projection([lon,lat]);

    if(!xy || !xy.every(Number.isFinite)) return;

    root.select('.gs-hybrid-marker-v18').remove();

    const bounds=svg.node().getBoundingClientRect();
    const card=gsDetailHost.getBoundingClientRect();

    const w=Math.max(100,card.left-bounds.left-20);
    const h=svg.node().clientHeight;

    const k=Math.min(9,zoom.scaleExtent()[1]);

    const layer=root.append('g')
        .attr('class','gs-hybrid-marker-v18')
        .attr('pointer-events','none');

    layer.append('circle')
        .attr('cx',xy[0])
        .attr('cy',xy[1])
        .attr('r',13/k)
        .attr('fill','#0891b2')
        .attr('fill-opacity',.25)
        .attr('stroke','#0891b2')
        .attr('stroke-width',2/k);

    layer.append('circle')
        .attr('cx',xy[0])
        .attr('cy',xy[1])
        .attr('r',4/k)
        .attr('fill','#0891b2')
        .attr('stroke','#fff')
        .attr('stroke-width',1.5/k);

    el('gs-detail')
        .querySelectorAll('.gs-hybrid-facility-v18')
        .forEach(b=>b.classList.remove('is-active'));

    button.classList.add('is-active');

    svg.interrupt()
        .transition()
        .duration(650)
        .call(
            zoom.transform,
            d3.zoomIdentity
                .translate(
                    w/2-k*xy[0],
                    h/2-k*xy[1]
                )
                .scale(k)
        );
}

function gsdAccessAlternatives(access){

    const candidates=access?.candidates || [];

    if(!candidates.length){
        return '<p>Data ruas belum tersedia.</p>';
    }

    return candidates.map((candidate,index)=>`

        <div class="gsd-access-alternative">

            <button type="button"
                class="gs-hybrid-facility-v18"
                data-road-lon-v19="${esc(candidate.point?.lon ?? '')}"
                data-road-lat-v19="${esc(candidate.point?.lat ?? '')}">

                ${index+1}.
                ${esc(candidate.properties?.link_name || '-')}

                <span>&#8599;</span>
            </button>

            <small>
                ${esc(gsdRoadDistance(candidate.distance))}
                &middot;
                Kelas ${esc(candidate.properties?.road_class || '-')}
                &middot;
                ${esc(gsdAccessStatusInfo(
                    access.complete
                        ? candidate.distance<=access.radius
                            ? 'DALAM_RADIUS'
                            : 'DI_LUAR_RADIUS'
                        : 'DATA_BELUM_MEMADAI'
                ).label)}
            </small>

        </div>

    `).join('');
}

/* END IAS INTERACTIVE ROAD V19 */

function gsdAccessCommodityHtml(r){

    const rows=gsrKomoditasDetail(r.komoditas);

    if(!rows.length){

        return '<p>Data komoditas belum tersedia.</p>';

    }

    return rows.map(k=>`

        <div class="gsr-card-commodity">

            <div>

                <strong>${esc(k.nama)}</strong>

                <small>${esc(k.sektor || '-')}</small>

            </div>

            <div class="gsr-card-commodity-value">

                ${esc(gsrFormatJumlahKomoditas(k))}

            </div>

        </div>

    `).join('');

}


/* IAS HYBRID DARAT V17 */

/* IAS INTERACTIVE FACILITY V18 */

function focusHybridFacilityV18(id){

    const f=rawPoints.find(
        p=>String(p.id)===String(id)
    );

    if(!f || !base) return;

    const xy=coord(f);

    if(!xy.every(Number.isFinite)) return;

    const node=svg.node();
    const bounds=node.getBoundingClientRect();
    const card=gsDetailHost.getBoundingClientRect();

    const w=Math.max(100,card.left-bounds.left-20);
    const h=node.clientHeight;

    let layer=root.select('.gs-hybrid-marker-v18');

    if(layer.empty()){
        layer=root.append('g')
            .attr('class','gs-hybrid-marker-v18')
            .attr('pointer-events','none');
    }

    layer.selectAll('*').remove();
    layer.raise();

    const k=Math.min(7,zoom.scaleExtent()[1]);

    layer.append('circle')
        .attr('cx',xy[0])
        .attr('cy',xy[1])
        .attr('r',11/k)
        .attr('fill','#087f83')
        .attr('fill-opacity',.25)
        .attr('stroke','#087f83')
        .attr('stroke-width',2/k);

    layer.append('circle')
        .attr('cx',xy[0])
        .attr('cy',xy[1])
        .attr('r',4/k)
        .attr('fill','#087f83')
        .attr('stroke','#fff')
        .attr('stroke-width',1.5/k);

    svg.interrupt()
        .transition()
        .duration(650)
        .call(
            zoom.transform,
            d3.zoomIdentity
                .translate(
                    w/2-k*xy[0],
                    h/2-k*xy[1]
                )
                .scale(k)
        );
}

/* END IAS INTERACTIVE FACILITY V18 */


const hybridCacheV17 = new Map();

function hybridFacilitiesV17(region,radius){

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

    if(hybridCacheV17.has(key)){
        return hybridCacheV17.get(key);
    }

    const references=[];
    const osm=[];
    const seen=new Set();

    rawPoints.forEach(f=>{

        if(Number(f.id_moda)!==1 || !valid(f)) return;

        if(seen.has(String(f.id))) return;

        seen.add(String(f.id));

        const source=sumberStatistikGeospasial(f);

        const isReference=
            !f.is_osm &&
            fasilitasLayakAnalisis(f,1) &&
            ['kemenhub','geojson'].includes(source);

        const isCandidate=
            f.is_osm &&
            f.jenis_fasilitas_osm==='KANDIDAT_TERMINAL';

        if(!isReference && !isCandidate) return;

        const km=haversine(region,f);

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
        top:references.slice(0,3),
        topOsm:osm.slice(0,3)
    };

    if(hybridCacheV17.size>=512){
        hybridCacheV17.clear();
    }

    hybridCacheV17.set(key,result);

    return result;
}

function hybridFacilityHtmlV17(region,label,radius){

    const h=hybridFacilitiesV17(region,radius);

    if(!h){
        return `<p>${esc(label)}: koordinat belum memadai.</p>`;
    }

    function rows(items){

        if(!items.length){
            return '<small>Tidak ditemukan pada data referensi.</small>';
        }

        return items.map(f=>`
            <div style="padding:7px 0;border-bottom:1px solid #e2e8f0">
                <button type="button"
    class="gs-hybrid-facility-v18"
    data-hybrid-id="${esc(String(f.id))}">
    ${esc(f.nama)}
    <span>&#8599;</span>
</button>
                <small style="display:block;color:#64748b">
                    ${esc(f.sumber || '')}
                    &middot; ${esc(gsdRoadDistance(f.jarak))}
                    &middot; ${f.jarak<=radius
                        ? 'Dalam radius'
                        : 'Di luar radius'}
                </small>
            </div>
        `).join('');
    }

    return `
        <div style="padding:10px 0">
            <strong>${esc(label)}: ${esc(region.nama)}</strong>

            <p style="font-size:11px;line-height:1.7">
                Radius: ${radius} km<br>
                Terminal Kemenhub: <b>${h.kemenhub}</b><br>
                Terminal GeoJSON: <b>${h.geojson}</b><br>
                Kandidat terminal OSM: <b>${h.osmCount}</b>
            </p>

            <strong>Terminal referensi terdekat</strong>
            ${rows(h.top)}

            <details style="margin-top:10px">
                <summary style="cursor:pointer;color:#92400e">
                    Kandidat OSM terdekat
                </summary>
                ${rows(h.topOsm)}
            </details>
        </div>
    `;
}

function gsdRenderAccessCard(r){

    gsdRenderAccessCardOriginalV17(r);

    if(gsDetailHost.hidden ||
       gsCardType!=='rekomendasi' ||
       !gsdSelectedRoadRoute()) return;

    const detail=el('gs-detail');
    const host=detail.querySelector('.gsd-access-card');

    if(!host) return;

    const radius=radiusGapAktif();

    const signature=JSON.stringify([
        r.id_hubungan,radius
    ]);

    let section=host.querySelector('.gsd-hybrid-v17');

    if(section?.dataset.signature===signature) return;

    if(!section){

        section=document.createElement('section');
        section.className='gsd-hybrid-v17';

        section.style.cssText=
            'padding:12px;margin:10px 0;'+
            'border:1px solid #dce5ee;'+
            'border-radius:8px;background:#f8fafc;';

        host.appendChild(section);
    }

    section.dataset.signature=signature;

    section.innerHTML=`
        <strong>Rekomendasi fasilitas pendukung</strong>

        ${hybridFacilityHtmlV17(r.asal,'Asal',radius)}

        ${hybridFacilityHtmlV17(r.tujuan,'Tujuan',radius)}

        <small style="color:#64748b;line-height:1.6">
            OSM bersifat indikatif dan memerlukan verifikasi.
            Jarak merupakan jarak geografis, bukan jarak
            perjalanan kendaraan.
        </small>
    `;

    el('gs-card-subtitle').textContent=
        'Analisis jaringan jalan dan fasilitas transportasi';
}

function gsdRenderAccessCardOriginalV17(r){


    if(

        gsDetailHost.hidden ||

        gsCardType!=='rekomendasi' ||

        !gsdSelectedRoadRoute()

    ){

        return;

    }

    const detail=el('gs-detail');

    const result=gsdAccessForRoute(r);

    const key=gsdRoadAccessKey(r);

    const phase=result

        ? 'ready'

        : gsdAccessPending

            ? 'loading'

            : 'unavailable';

    const signature=JSON.stringify([key,phase]);

    const existing=detail.querySelector('.gsd-access-card');

    if(existing &&

        existing.dataset.signature===signature){

        return;

    }

    const opened=new Set(

        [...detail.querySelectorAll(

            'details[data-gsr-fold][open]'

        )].map(node=>node.dataset.gsrFold)

    );

    el('gs-card-title').textContent=

        'REKOMENDASI SPASIAL DARAT';

    el('gs-card-subtitle').textContent=

        'Analisis akses jaringan jalan nasional';

    el('gs-card-footer').textContent=

        'Referensi PU 2025 Semester 2. Bukan hasil routing kendaraan.';

    const heading=`

        <div class="gsd-access-heading">

            <strong>

                ${esc(r.asal.nama)}

                &rarr;

                ${esc(r.tujuan.nama)}

            </strong>

            <small>

                ${esc(r.laporan)}

                &middot; Moda Darat

            </small>

        </div>

        <div
    class="gsd-land-summary"
    data-gsd-land-summary
    aria-live="polite"
></div>

<div class="gsd-access-meta">

            <span class="gsd-access-chip">

                ${esc(gsrStatusLabels[gsrKategori(r)] ||

                    gsrKategori(r))}

            </span>

            <span class="gsd-access-chip">

                Radius ${radiusGapAktif()} km

            </span>

            <span class="gsd-access-chip">

                ${esc(r.klasifikasi || '-')}

            </span>

        </div>

    `;

    let body;

    if(!result){

        body=gsdAccessPending

            ? `

                <div class="gsd-access-loading">

                    Memeriksa ruas jalan nasional terdekat...

                </div>

            `

            : `

                <div class="gsd-access-note">

                    Dataset analisis jalan belum tersedia.

                    Tidak dilakukan fallback otomatis

                    ke pasangan terminal.

                </div>

                <button type="button"

                    class="gsd-access-retry"

                    data-gsd-access-retry>

                    Coba lagi

                </button>

            `;

    }else{

        let conclusion;

        if(!result.asal.complete || !result.tujuan.complete){

            conclusion=

                'Data akses belum lengkap. ' +

                'Ketersediaan konektivitas darat belum dapat disimpulkan.';

        }else if(

            result.asal.status==='DALAM_RADIUS' &&

            result.tujuan.status==='DALAM_RADIUS'

        ){

            conclusion=

                'Kedua titik referensi wilayah berada dalam ' +

                'radius jaringan jalan nasional. ' +

                'Keterhubungan antarruas belum diperiksa.';

        }else{

            conclusion=

                'Salah satu atau kedua titik referensi wilayah ' +

                'berada di luar radius jalan nasional. ' +

                'Periksa jaringan jalan daerah dan akses lokal.';

        }

        body=`

            ${gsdAccessEndpointHtml(

                'Akses wilayah asal',

                result.asal

            )}

            ${gsdAccessEndpointHtml(

                'Akses wilayah tujuan',

                result.tujuan

            )}

            <div class="gsd-access-note">

                ${esc(conclusion)}

            </div>

            ${!result.asal.complete || !result.tujuan.complete?`

                <button type="button"

                    class="gsd-access-retry"

                    data-gsd-access-retry>

                    Ulangi pemeriksaan

                </button>

            `:''}

            ${gsrCardFold(

                'road-alternative',

                'Tiga kandidat ruas terdekat',

                '<strong>Wilayah asal</strong>'+

                    gsdAccessAlternatives(result.asal)+

                    '<strong>Wilayah tujuan</strong>'+

                    gsdAccessAlternatives(result.tujuan)

            )}

        `;

    }

    detail.innerHTML=`

        <div class="gsd-access-card">

            ${heading}

            ${body}

            ${gsrCardFold(

                'road-commodity',

                'Komoditas',

                gsdAccessCommodityHtml(r)

            )}

            ${gsrCardFold(

                'road-technical',

                'Pertimbangan teknis',

                '<ul>'+

                '<li>Terminal merupakan referensi pendukung, '+
                'bukan persyaratan mutlak angkutan barang.</li>'+

                '<li>Periksa kelas jalan, batas muatan, '+
                'dimensi kendaraan dan akses bongkar muat.</li>'+

                '<li>Periksa kesinambungan jaringan jalan '+
                'dan kebutuhan penyeberangan.</li>'+

                '<li>Jarak yang ditampilkan merupakan estimasi '+
                'geografis titik ke segmen LOD3.</li>'+

                '</ul>'

            )}

            <p class="gsr-card-disclaimer">

                Sumber: Kementerian PU, 2025 Semester 2.

                Jarak akses bukan jarak tempuh kendaraan.

                Toleransi simplifikasi geometri sekitar 15 meter.

            </p>

        </div>

    `;

    detail.querySelector('.gsd-access-card')

        .dataset.signature=signature;

    gsdPopulateLandCard(r,detail);

    detail.querySelectorAll(

        'details[data-gsr-fold]'

    ).forEach(node=>{

        node.open=opened.has(node.dataset.gsrFold);

        node.addEventListener(

            'toggle',

            jadwalkanCardGeospasial

        );

    });

    const retry=detail.querySelector(

        '[data-gsd-access-retry]'

    );

    if(retry){

        retry.addEventListener('click',()=>{

            gsdClearAccess();

            gambarRekomendasi();

        });

    }

    jadwalkanCardGeospasial();

}

function gsdStartRoadAnalysis(r){

    const key=gsdRoadAccessKey(r);

    if(gsdAccessKey===key){

        return;

    }

    gsdClearAccess();

    gsdAccessKey=key;

    const engine=gsdGetAccessEngine();

    if(!engine){

        return;

    }

    const revision=gsdAccessRevision;

    const promise=engine.analyzeRoute(

        r,

        radiusGapAktif()

    );

    gsdAccessPending=promise;

    promise.then(result=>{

        if(revision!==gsdAccessRevision){

            return;

        }

        const selected=gsdSelectedRoadRoute();

        if(!selected ||

            gsdRoadAccessKey(selected)!==key){

            return;

        }

        gsdAccessResult=result;

        gsdAccessPending=null;

        gsdRenderAccessGraphics(selected,result);

        gsrRenderRadiusGeografis();

        gsdRenderAccessCard(selected);

    }).catch(error=>{

        if(revision!==gsdAccessRevision){

            return;

        }

        gsdAccessPending=null;

        console.warn('[IAS Road Analysis]',error);

        const selected=gsdSelectedRoadRoute();

        if(selected && gsdRoadAccessKey(selected)===key){

            gsdRenderAccessCard(selected);

        }

    });

}

function gsdDrawRoadRecommendation(r){

    // Hapus pasangan terminal milik renderer lama.

    recommendationLayer.selectAll('line').remove();

    routeDots.selectAll('*').remove();

    gsPilihanPasangan=null;

    gsAnalisisCache=null;

    gsdStartRoadAnalysis(r);

    gsdRenderAccessGraphics(

        r,

        gsdAccessForRoute(r)

    );

    gsrRenderRadiusGeografis();

    gsdRenderAccessCard(r);

}

zoom.on('zoom.gsd-access',()=>{

    if(!gsdAccessLayer) return;

    gsdAccessLayer.selectAll('.gsd-access-origin')

        .attr('r',6/currentZoom);

    gsdAccessLayer.selectAll('.gsd-access-point')

        .attr('r',4/currentZoom);

});

// END IAS GSD.04C ROAD RECOMMENDATION

// IAS GSD.04D ROAD GAP

const gsdGapCache=new Map();

const gsdGapPending=new Map();

let gsdGapRunning=0;

let gsdGapWanted=new Map();

let gsdGapRedraw=0;

let gsdGapRetryButton=null;

let gsdGapStatusNode=null;

const gsdGapConcurrency=2;

function gsdGapLocationKey(item){

    return JSON.stringify([

        Number(item.lon),

        Number(item.lat)

    ]);

}

function gsdGapApplyResult(item,result){

    const nearest=result?.complete===true

        ? result.candidates?.[0]

        : null;

    const valid=nearest &&

        Number.isFinite(nearest.distance) &&

        nearest.distance>=0;

    return {

        ...item,

        basisAnalisis:'JALAN_NASIONAL',

        roadResult:result || null,

        roadPending:!result,

        jarak:valid?nearest.distance:null,

        // Jumlah seluruh ruas dalam radius
        // belum dihitung oleh mesin top 3.

        jumlahKandidat:null,

        fasilitas:valid?{

            id:'jalan:'+nearest.id,

            nama:nearest.properties?.link_name ||

                'Ruas tanpa nama',

            sumber:'Kementerian PU - Jalan Nasional',

            kab_kota:nearest.properties?.city_regency || '',

            roadClass:nearest.properties?.road_class,

            mantap:nearest.properties?.mantap_psn,

            lat:nearest.point.lat,

            lon:nearest.point.lon

        }:null

    };

}

function gsdGapScheduleRedraw(){

    if(gsdGapRedraw){

        cancelAnimationFrame(gsdGapRedraw);

    }

    gsdGapRedraw=requestAnimationFrame(()=>{

        gsdGapRedraw=0;

        if(!base || !gapAktif()){

            return;

        }

        // Tutup detail gap lama agar pengguna
        // tidak membaca hasil yang sudah usang.

        if(gsCardType==='gap'){

            tutupCardGeospasial(false);

        }

        renderGapGeospasial();

    });

}

function gsdGapPump(){

    if(!gapAktif()){

        gsdGapWanted.clear();

        return;

    }

    const engine=gsdGetAccessEngine();

    if(!engine){

        return;

    }

    for(const [key,item] of gsdGapWanted){

        if(gsdGapRunning>=gsdGapConcurrency){

            break;

        }

        if(

            gsdGapCache.has(key) ||

            gsdGapPending.has(key)

        ){

            continue;

        }

        gsdGapRunning++;

        const promise=Promise.resolve()

            .then(()=>engine.nearest(item))

            .then(result=>{

                gsdGapCache.set(key,result);

            })

            .catch(error=>{

                gsdGapCache.set(key,{

                    complete:false,

                    candidates:[],

                    failures:[{

                        message:error.message

                    }]

                });

            })

            .finally(()=>{

                gsdGapPending.delete(key);

                gsdGapRunning--;

                gsdGapPump();

                gsdGapScheduleRedraw();

            });

        gsdGapPending.set(key,promise);

    }

}

function gsdGapPrepare(rows){

    const roadRows=rows.filter(

        item=>Number(item.moda)===1

    );

    gsdGapWanted=new Map();

    if(!gapAktif()){

        return;

    }

    for(const item of roadRows){

        const key=gsdGapLocationKey(item);

        gsdGapWanted.set(key,item);

    }

    gsdGapPump();

}

function gsdGapUpdateStatus(rows){

    const panel=document.querySelector('.gs-gap-panel');

    if(!panel) return;

    if(!gsdGapStatusNode){

        gsdGapStatusNode=document.createElement('div');

        gsdGapStatusNode.style.cssText=

            'font-size:10px;line-height:1.6;'+

            'color:#526b80;margin:8px 0;';

        gsdGapStatusNode.setAttribute(

            'role','status'

        );

        const body=el('gs-gap-body');

        if(body){

            body.prepend(gsdGapStatusNode);

        }

    }

    if(!gsdGapRetryButton){

        gsdGapRetryButton=document.createElement('button');

        gsdGapRetryButton.type='button';

        gsdGapRetryButton.className='gsd-access-retry';

        gsdGapRetryButton.textContent=

            'Ulangi pemeriksaan akses jalan';

        gsdGapRetryButton.hidden=true;

        gsdGapStatusNode.after(gsdGapRetryButton);

        gsdGapRetryButton.addEventListener('click',()=>{

            for(const [key,result] of gsdGapCache){

                if(!result.complete){

                    gsdGapCache.delete(key);

                }

            }

            renderGapGeospasial();

        });

    }

    const roads=rows.filter(

        item=>Number(item.moda)===1

    );

    if(!roads.length || !gapAktif()){

        gsdGapStatusNode.hidden=true;

        gsdGapRetryButton.hidden=true;

        return;

    }

    const ready=roads.filter(

        item=>item.roadResult?.complete===true

    ).length;

    const failed=roads.filter(

        item=>item.roadResult &&

            item.roadResult.complete!==true

    ).length;

    const waiting=roads.length-ready-failed;

    gsdGapStatusNode.hidden=false;

    gsdGapStatusNode.textContent=

        'Darat: akses jaringan jalan nasional PU. '+

        ready+'/'+roads.length+' wilayah selesai dianalisis. '+

        (

            waiting

                ? waiting+' wilayah belum selesai. '

                : ''

        )+

        (

            failed

                ? failed+' wilayah perlu pemeriksaan ulang. '

                : ''

        )+

        'Jarak geografis, bukan jarak tempuh kendaraan.';

    if(!gsdRoadApiAvailable){

        gsdGapStatusNode.textContent=

            'Dataset jalan nasional belum diaktifkan. '+

            'Akses Darat berstatus data belum memadai.';

    }

    gsdGapRetryButton.hidden=

        failed===0 ||

        !gsdRoadApiAvailable;

}

// END IAS GSD.04D ROAD GAP

// IAS GSD.05C LAND CLASSIFICATION

let gsdLandEngine=null;

function gsdGetLandEngine(){

    if(!window.IASLandClassification){

        return null;

    }

    if(!gsdLandEngine){

        gsdLandEngine=

            window.IASLandClassification.create({

                url:@json(asset(
                    'data/referensi-daratan/land-reference-indonesia.geojson'
                ))

            });

    }

    return gsdLandEngine;

}

function gsdPopulateLandCard(r,detail){

    const host=detail.querySelector(
        '[data-gsd-land-summary]'
    );

    if(!host){

        return;

    }

    const api=window.IASLandClassification;

    const engine=gsdGetLandEngine();

    const admin=api

        ? api.administrative(r)

        : 'UNKNOWN';

    function show(result,loading=false){

        if(!host.isConnected){

            return;

        }

        const selected=gsdSelectedRoadRoute();

        if(
            !selected ||

            String(selected.id_hubungan)!==

                String(r.id_hubungan) ||

            gsDetailHost.hidden ||

            gsCardType!=='rekomendasi'
        ){

            return;

        }

        const geographic=result?.geographic ||

            'UNKNOWN';

        host.replaceChildren();

        function cell(label,value){

            const div=document.createElement('div');

            div.className='gsd-land-cell';

            const small=document.createElement('small');

            small.textContent=label;

            const strong=document.createElement('strong');

            strong.textContent=value;

            div.append(small,strong);

            return div;

        }

        host.append(

            cell(

                'Administratif',

                api?.adminLabels[admin] ||

                    'Belum teridentifikasi'

            ),

            cell(

                'Geografis',

                loading

                    ? 'Memeriksa daratan...'

                    : api?.geoLabels[geographic] ||

                        'Belum teridentifikasi'

            )

        );

        const message=document.createElement('div');

        message.className='gsd-land-message';

        message.dataset.state=geographic;

        message.textContent=loading

            ? 'Memuat referensi geografis.'

            : api?.description(geographic) ||

                'Referensi geografis belum tersedia.';

        host.appendChild(message);

        const note=document.createElement('div');

        note.className='gsd-land-source';

        note.textContent=

            'Referensi geografis: Natural Earth 1:10m. '+

            'Bukan hasil routing kendaraan.';

        host.appendChild(note);

        // IAS GSD.06E6 - classification contract.
        host.dataset.routingRelation=
            String(r.id_hubungan);

        host.dataset.routingGeographic=
            loading?'LOADING':geographic;

        gsdRoutingPanel?.sync();

        jadwalkanCardGeospasial();

    }

    show(null,true);

    if(!engine){

        show(null);

        return;

    }

    engine.analyze(r)

        .then(result=>{

            show(result);

        })

        .catch(error=>{

            console.warn(

                '[IAS Land Classification]',

                error

            );

            show(null);

        });

}

// END IAS GSD.05C LAND CLASSIFICATION

// IAS GSD.06E6 ROUTING PANEL INTEGRATION

@php
    $gsdRoutingPanelEnabled =
        (bool) config('routing.enabled', false)
        && (bool) config('routing.external_requests_enabled', false)
        && app()->environment(['local', 'testing']);
@endphp

let gsdRoutingPanel=null;

// IAS GSD.06E7C2 GEOMETRY BRIDGE

let gsdRoutingGeometry=null;
let gsdRoutingGeometryResult=null;

function gsdInitRoutingGeometry(){

    if(gsdRoutingGeometry){
        return true;
    }

    if(!window.IASRoadRoutingLayer){
        console.warn(
            '[IAS] Routing geometry module unavailable.'
        );
        return false;
    }

    try{

        gsdRoutingGeometry=
            window.IASRoadRoutingLayer.create({

                root,

                beforeLayer:dots,

                projection:point=>projection(point)

            });

        console.info(
            '[IAS] GSD.06.E.7 Geometry Layer aktif.'
        );

        return true;

    }catch(error){

        console.warn(
            '[IAS] Routing geometry initialization failed.'
        );

        return false;
    }
}

    // IAS GSD.06.G4 CORRIDOR UI
    let gsdCorridor=null;
    let gsdCorridorJob=null;

        // IAS GSD.06.H - Radius invalidation
    document.addEventListener('change',event=>{
        if(event.target?.id==='gs-gap-radius'){
            gsdClearCorridor();
            Promise.resolve().then(()=>{
                gsdSyncCorridor(gsdRoutingPanel?.getResult());
            });
        }
    });

function gsdClearCorridor(){
        gsdCorridorJob?.abort();
        gsdCorridor?.node.remove();
        gsdCorridor=null;
    }

    function gsdSyncCorridor(result){
        if(!result || !gsdRoutingGeometry?.state().visible){
            gsdClearCorridor();
            return;
        }

        const host=gsDetailHost.querySelector(
            '[data-gsd-land-summary]'
        );

        if(!host || !window.IASRoadAnalysis){
            gsdClearCorridor();
            return;
        }

        const radius=IASRoadAnalysis.normalizeRadius(
            radiusGapAktif()
        );

        if(gsdCorridor?.node.isConnected &&
           gsdCorridor.result===result &&
           gsdCorridor.radius===radius){
            return;
        }

        gsdClearCorridor();

        const node=document.createElement('div');
        node.dataset.gsdCorridor='1';
        node.style.cssText=
            'padding:12px;margin:10px 0;border:1px solid #cbd5e1;border-radius:10px;font-size:12px';

        const title=document.createElement('strong');
        title.textContent='Kedekatan lintasan dengan jalan nasional PU';

        const info=document.createElement('p');
        info.textContent='Radius '+radius+' km. Maksimal 20 titik sampel.';

        const button=document.createElement('button');
        button.type='button';
        button.textContent='Analisis kedekatan jalan PU';
        button.disabled=!!gsdCorridorJob;

        const output=document.createElement('p');
        output.setAttribute('aria-live','polite');
        output.style.whiteSpace='pre-line';

        const note=document.createElement('small');
        note.textContent=
            'Kedekatan geometris bukan bukti penggunaan jalan nasional.';

        node.append(title,info,button,output,note);
        host.insertAdjacentElement('afterend',node);

        const current={node,result,radius,button};
        gsdCorridor=current;

        button.addEventListener('click',async()=>{
            if(gsdCorridorJob ||
               gsdCorridor!==current ||
               gsdRoutingPanel?.getResult()!==result){
                return;
            }

            const controller=new AbortController();
            gsdCorridorJob=controller;
            button.disabled=true;
            output.textContent='Menganalisis lintasan...';

            try{
                const data=await gsdGetAccessEngine()
                    .analyzeCorridor(result,radius,{
                        signal:controller.signal
                    });

                if(controller.signal.aborted ||
                   gsdCorridor!==current ||
                   !node.isConnected ||
                   gsdRoutingPanel?.getResult()!==result ||
                   IASRoadAnalysis.normalizeRadius(
                       radiusGapAktif()
                   )!==radius){
                    return;
                }

                output.textContent=[
                    'Total sampel: '+data.sampleCount,
                    'Dalam radius: '+data.within,
                    'Di luar radius: '+data.outside,
                    'Data belum memadai: '+data.unknown
                ].join('\n');

            }catch(error){
                if(!controller.signal.aborted){
                    output.textContent=
                        'Analisis lintasan belum dapat diselesaikan.';
                }
            }finally{
                if(gsdCorridorJob===controller){
                    gsdCorridorJob=null;
                }
                if(gsdCorridor){
                    gsdCorridor.button.disabled=false;
                }
            }
        });
    }
    // END IAS GSD.06.G4

function gsdClearRoutingGeometry(){
    gsdClearCorridor();

    gsdHideRoutingLegend();

    gsdRoutingGeometryResult=null;

    if(gsdRoutingGeometry){
        gsdRoutingGeometry.clear();
    }
}

function gsdAcceptRoutingGeometry(result){

    if(!result){

        gsdClearRoutingGeometry();

        return;
    }

    if(
        !base ||
        gsDetailHost.hidden ||
        gsCardType!=='rekomendasi'
    ){

        gsdClearRoutingGeometry();

        return;
    }

    const route=gsdSelectedRoadRoute();

    const landHost=gsDetailHost.querySelector(
        '[data-gsd-land-summary]'
    );

    if(
        !route ||
        Number(route.moda)!==1 ||
        Number(route.id_hubungan)!==result.id_hubungan ||
        !landHost ||
        landHost.dataset.routingRelation!==
            String(route.id_hubungan) ||
        landHost.dataset.routingGeographic!==
            'SAME_LAND_PART'
    ){

        gsdClearRoutingGeometry();

        return;
    }

    if(!gsdInitRoutingGeometry()){
        return;
    }

    if(
        gsdRoutingGeometryResult===result &&
        gsdRoutingGeometry.state().visible
    ){

        if(!gsdUpdateRoutingLegend(result)){gsdClearRoutingGeometry();return;}
    gsdSyncCorridor(result);

        return;
    }

    try{

        const rendered=
            gsdRoutingGeometry.setResult(result);

        if(!rendered){

            gsdClearRoutingGeometry();

            console.warn(
                '[IAS] Routing geometry could not be rendered.'
            );

            return;
        }

        gsdRoutingGeometryResult=result;

        if(!gsdUpdateRoutingLegend(result)){gsdClearRoutingGeometry();return;}
    gsdSyncCorridor(result);

    }catch(error){

        gsdClearRoutingGeometry();

        console.warn(
            '[IAS] Routing geometry render failed.'
        );
    }
}

function gsdRedrawRoutingGeometry(){

    if(!gsdRoutingGeometry){
        return;
    }

    const result=gsdRoutingPanel?.getResult();

    if(!result){

        gsdClearRoutingGeometry();

        return;
    }

    if(gsdRoutingGeometryResult!==result){

        gsdAcceptRoutingGeometry(result);

        return;
    }

    try{

        if(!gsdRoutingGeometry.redraw()){

            gsdClearRoutingGeometry();

        }else{

            if(!gsdUpdateRoutingLegend(result)){gsdClearRoutingGeometry();return;}
    gsdSyncCorridor(result);
        }

    }catch(error){

        gsdClearRoutingGeometry();

        console.warn(
            '[IAS] Routing geometry reprojection failed.'
        );
    }
}

// IAS GSD.06E7D ROUTING LEGEND

let gsdRoutingLegend=null;

function gsdRoutingLegendHost(){
    return document.querySelector('.gs-mapbox .gs-legend');
}

function gsdHideRoutingLegend(){

    if(gsdRoutingLegend){

        gsdRoutingLegend.remove();

        gsdRoutingLegend=null;
    }
}

function gsdUpdateRoutingLegend(result){

    if(
        !result ||
        !gsdRoutingGeometry ||
        !gsdRoutingGeometry.state().visible ||
        result.is_official_pu_route!==false ||
        result.profile!=='driving-car' ||
        typeof result.attribution!=='string' ||
        !result.attribution.trim()
    ){

        gsdHideRoutingLegend();

        return false;
    }

    const host=gsdRoutingLegendHost();

    if(!host){

        gsdHideRoutingLegend();

        return false;
    }

    if(
        gsdRoutingLegend &&
        gsdRoutingLegend.parentNode!==host
    ){

        gsdHideRoutingLegend();
    }

    if(!gsdRoutingLegend){

        gsdRoutingLegend=
            document.createElement('div');

        gsdRoutingLegend.className=
            'gsd-routing-map-legend';

        gsdRoutingLegend.dataset.gsdRoutingLegend='1';

        const heading=document.createElement('div');

        heading.className=
            'gsd-routing-map-legend-heading';

        const swatch=document.createElement('span');

        swatch.className=
            'gsd-routing-map-legend-swatch';

        swatch.setAttribute(
            'aria-hidden','true'
        );

        const title=document.createElement('span');

        title.textContent=
            'Estimasi rute jaringan jalan';

        heading.append(
            swatch,title
        );

        const source=document.createElement('span');

        source.className=
            'gsd-routing-map-legend-source';

        const note=document.createElement('span');

        note.className=
            'gsd-routing-map-legend-note';

        note.textContent=
            'Profil mobil (driving-car). Bukan rute resmi PU '+
            'atau rekomendasi kelayakan angkutan barang.';

        gsdRoutingLegend.append(
            heading,
            source,
            note
        );

        host.appendChild(
            gsdRoutingLegend
        );
    }

    const source=gsdRoutingLegend.querySelector(
        '.gsd-routing-map-legend-source'
    );

    const attribution=
        'Sumber: '+result.attribution;

    if(source.textContent!==attribution){

        source.textContent=attribution;
    }

    gsdRoutingLegend.hidden=false;

    return true;
}

// END IAS GSD.06E7D ROUTING LEGEND

// END IAS GSD.06E7C2 GEOMETRY BRIDGE

function gsdInitRoutingPanel(){

    if(gsdRoutingPanel){
        return;
    }

    if(!window.IASRoadRoutingPanel){
        console.warn(
            '[IAS] Routing panel module unavailable.'
        );
        return;
    }

    try{

        gsdRoutingPanel=
            window.IASRoadRoutingPanel.create({

                host:gsDetailHost,

                endpoint:@json(route('peta.geospasial.routing')),

                enabled:@json($gsdRoutingPanelEnabled),

                getRoute:()=>{

                    if(
                        gsDetailHost.hidden ||
                        gsCardType!=='rekomendasi'
                    ){
                        return null;
                    }

                    return gsdSelectedRoadRoute();
                },

                onResult:gsdAcceptRoutingGeometry,

                onLayout:()=>{
                    jadwalkanCardGeospasial();
                }

            });

        console.info(
            '[IAS] GSD.06.E.6 Routing Detail Panel aktif.'
        );

    }catch(error){

        console.warn(
            '[IAS] Routing panel initialization failed.'
        );
    }
}

// END IAS GSD.06E6 ROUTING PANEL INTEGRATION








document.addEventListener('DOMContentLoaded',()=>{

    gsdInitRoadLayer();
    gsdInitRoutingGeometry();
    gsdInitRoutingPanel();

    if(typeof base!=='undefined' && base){

        gsdRefreshRoadLayer();

    }

},{once:true});

function render(){

    if(!base) return;

    const width = svg.node().clientWidth;
    const height = svg.node().clientHeight;

    if(width < 50 || height < 50) return;

    if(
        ukuranPetaGeospasial &&
        ukuranPetaGeospasial.width === width &&
        ukuranPetaGeospasial.height === height
    ){
        return;
    }

    svg.interrupt();

    const oldTransform = d3.zoomTransform(svg.node());

    const isHome =
        Math.abs(oldTransform.k - 1) < 0.000001 &&
        Math.abs(oldTransform.x) < 0.000001 &&
        Math.abs(oldTransform.y) < 0.000001;

    let pusatGeografis = null;

    if(
        ukuranPetaGeospasial &&
        !isHome
    ){

        const oldCenter = [

            ukuranPetaGeospasial.width / 2,

            ukuranPetaGeospasial.height / 2

        ];

        const kandidat = projection.invert(
            oldTransform.invert(oldCenter)
        );

        if(
            Array.isArray(kandidat) &&
            kandidat.every(Number.isFinite)
        ){

            pusatGeografis = kandidat;

        }

    }

    svg.attr(
        'viewBox',
        `0 0 ${width} ${height}`
    );

    projection.fitExtent(
        [
            [24,24],
            [width-24,height-24]
        ],
        base
    );

    // IAS GSD.06E7C2 - projection has been fitted.
        gsdRedrawRoutingGeometry();

        ukuranPetaGeospasial = {
        width,
        height
    };

    land.selectAll('path')
        .data(base.features)
        .join('path')
        .attr('class','gs-land')
        .attr('d',path);

    let target = d3.zoomIdentity;

    if(pusatGeografis){

        const point = projection(
            pusatGeografis
        );

        if(
            Array.isArray(point) &&
            point.every(Number.isFinite)
        ){

            const k = Math.max(
                1,
                Math.min(16,oldTransform.k)
            );

            target = d3.zoomIdentity

                .translate(
                    width/2 - k*point[0],
                    height/2 - k*point[1]
                )

                .scale(k);

        }

    }

    svg.call(
        zoom.transform,
        target
    );

    update();

    drawLabels();

}
Object.keys(sources).forEach(key=>document.querySelector(`[data-layer="${key}"]`).addEventListener('change',update));document.querySelector('[data-layer="fasilitas"]').addEventListener('change',update);el('gs-moda').addEventListener('change',update);el('gs-sumber').addEventListener('change',()=>{sinkronkanFilterOsm();update();});el('gs-jenis-osm').addEventListener('change',()=>{if(selectedJenisOsm()!=='SEMUA'&&selectedSumber()==='SEMUA')el('gs-sumber').value='OSM';update();});el('gs-pengajuan').addEventListener('change',()=>{selectedPoint=null;const selected=el('gs-pengajuan').value;if(selected!=='')el('gs-moda').value=String(pengajuan[Number(selected)].moda);update();});el('gs-show-rail').addEventListener('change',update);el('gs-label-kota').addEventListener('change',drawLabels);el('gs-label-air').addEventListener('change',drawLabels);el('gs-in').addEventListener('click',()=>svg.interrupt().transition().duration(250).call(zoom.scaleBy,1.5));el('gs-out').addEventListener('click',()=>svg.interrupt().transition().duration(250).call(zoom.scaleBy,1/1.5));el('gs-home').addEventListener('click',()=>svg.interrupt().transition().duration(500).call(zoom.transform,d3.zoomIdentity));sinkronkanFilterOsm();

// ============================================
// GS.03 MAP LAYOUT INTERACTIONS
// ============================================

const gsLayout = document.querySelector(
    '.gs-layout'
);

const gsSidebar = gsLayout.querySelector(
    '.gs-sidebar'
);

const gsSidebarButton = el(
    'gs-toggle-sidebar'
);

const gsFullscreenButton = el(
    'gs-fullscreen'
);

let gsSidebarSebelumFullscreen = null;

let gsLayoutFrame = null;

let gsNoticeTimer = null;

function tampilkanPesanGeospasial(message){

    const notice = el('gs-tool-notice');

    notice.textContent = message;

    notice.hidden = false;

    clearTimeout(gsNoticeTimer);

    gsNoticeTimer = setTimeout(()=>{

        notice.hidden = true;

    },4500);

}

function jadwalkanRenderGeospasial(){

    if(gsLayoutFrame !== null){

        cancelAnimationFrame(
            gsLayoutFrame
        );

    }

    gsLayoutFrame = requestAnimationFrame(()=>{

        gsLayoutFrame = null;

        render();

    });

}

function sidebarGeospasialTersembunyi(){

    return gsLayout.classList.contains(
        'gs-sidebar-hidden'
    );

}

function aturSidebarGeospasial(hidden){

    gsLayout.classList.toggle(
        'gs-sidebar-hidden',
        hidden
    );

    gsSidebar.setAttribute(
        'aria-hidden',
        String(hidden)
    );

    gsSidebarButton.setAttribute(
        'aria-expanded',
        String(!hidden)
    );

    const label = hidden

        ? 'Tampilkan sidebar'

        : 'Sembunyikan sidebar';

    gsSidebarButton.setAttribute(
        'aria-label',
        label
    );

    gsSidebarButton.title = label;

    el('gs-sidebar-caption').textContent =

        hidden ? 'Tampilkan filter' : 'Sidebar';

    jadwalkanRenderGeospasial();

}

gsSidebarButton.addEventListener(
    'click',
    ()=>{

        aturSidebarGeospasial(

            !sidebarGeospasialTersembunyi()

        );

    }
);

function sinkronFullscreenGeospasial(){

    const active =

        document.fullscreenElement === gsLayout;

    if(active){

        if(gsSidebarSebelumFullscreen === null){

            gsSidebarSebelumFullscreen =
                sidebarGeospasialTersembunyi();

            aturSidebarGeospasial(true);

        }

    }else if(gsSidebarSebelumFullscreen !== null){

        aturSidebarGeospasial(
            gsSidebarSebelumFullscreen
        );

        gsSidebarSebelumFullscreen = null;

    }

    gsFullscreenButton.setAttribute(
        'aria-pressed',
        String(active)
    );

    const label = active

        ? 'Keluar layar penuh'

        : 'Layar penuh';

    gsFullscreenButton.setAttribute(
        'aria-label',
        label
    );

    gsFullscreenButton.title = label;

    el('gs-fullscreen-caption').textContent =

        active ? 'Keluar fullscreen' : 'Fullscreen';

    el('gs-fullscreen-icon')
        .querySelector('path')
        .setAttribute(
            'd',
            active

                ? 'M3 8h5V3M21 8h-5V3M16 21v-5h5M8 21v-5H3'

                : 'M8 3H3v5M16 3h5v5M21 16v5h-5M3 16v5h5'
        );

    jadwalkanRenderGeospasial();

}

gsFullscreenButton.addEventListener(
    'click',
    async()=>{

        try{

            if(document.fullscreenElement === gsLayout){

                await document.exitFullscreen();

            }else{

                if(document.fullscreenElement){

                    tampilkanPesanGeospasial(
                        'Keluar dari layar penuh yang sedang aktif.'
                    );

                    return;

                }

                if(
                    !document.fullscreenEnabled ||
                    !gsLayout.requestFullscreen
                ){

                    tampilkanPesanGeospasial(
                        'Layar penuh tidak didukung oleh browser ini.'
                    );

                    return;

                }

                await gsLayout.requestFullscreen();

            }

        }catch(error){

            console.warn(
                '[IAS] Fullscreen geospasial:',
                error
            );

            tampilkanPesanGeospasial(
                'Layar penuh belum dapat diaktifkan.'
            );

        }

    }
);

document.addEventListener(
    'fullscreenchange',
    sinkronFullscreenGeospasial
);

window.addEventListener(
    'resize',
    jadwalkanRenderGeospasial
);

// Pastikan label kota dan perairan
// mengikuti tingkat zoom secara otomatis.

el('gs-label-kota').value = 'OTOMATIS';

el('gs-label-air').value = 'OTOMATIS';

aturSidebarGeospasial(false);

// ============================================
// END GS.03 MAP LAYOUT INTERACTIONS

// ============================================
// IAS GS.05 INTERACTIVE CARD
// ============================================

const gsDetailOriginal = el('gs-detail');

const gsMapbox = document.querySelector(
    '.gs-mapbox'
);

const gsDetailHost = document.createElement(
    'section'
);

gsDetailHost.id = 'gs-interactive-card';

gsDetailHost.className =
    'gs-interactive-card';

gsDetailHost.hidden = true;

gsDetailHost.setAttribute(
    'aria-label',
    'Detail geospasial'
);

gsDetailHost.innerHTML = `

    <div class="gs-card-header">

        <div class="gs-card-icon">

            <svg
                viewBox="0 0 24 24"
                aria-hidden="true"
            >
                <path d="M20 10c0 6-8 12-8 12S4 16 4 10a8 8 0 1 1 16 0z"/>
                <circle cx="12" cy="10" r="3"/>
            </svg>

        </div>

        <div class="gs-card-heading">

            <strong id="gs-card-title">

                INFORMASI FASILITAS

            </strong>

            <small id="gs-card-subtitle">

                Referensi geospasial - IAS

            </small>

        </div>

        <button
            type="button"
            id="gs-card-close"
            class="gs-card-close"
            title="Tutup detail"
            aria-label="Tutup detail geospasial"
        >
            <svg viewBox="0 0 24 24" aria-hidden="true">
                <path d="m6 6 12 12M18 6 6 18"/>
            </svg>
        </button>

    </div>

    <div class="gs-card-content"></div>

    <div
        class="gs-card-footer"
        id="gs-card-footer"
    >

        Informasi berdasarkan data referensi IAS.

    </div>

`;

// Informasi singkat menggantikan panel lama
// pada sidebar.

const gsDetailHint = document.createElement(
    'div'
);

gsDetailHint.className =
    'gs-sidebar-detail-hint';

gsDetailHint.innerHTML = `

    <strong>Informasi lokasi</strong>

    <div style="margin-top:5px">

        Klik fasilitas, kelompok fasilitas,
        garis akses, atau pilih pengajuan
        untuk membuka detail pada peta.

    </div>

    <button
        type="button"
        id="gs-card-reopen"
        class="gs-card-reopen"
        hidden
    >
        Tampilkan rekomendasi
    </button>

`;

gsDetailOriginal.parentNode.insertBefore(
    gsDetailHint,
    gsDetailOriginal
);

// Pindahkan node asli.
// Tidak menggunakan cloneNode atau salinan HTML.

gsDetailHost
    .querySelector('.gs-card-content')
    .appendChild(gsDetailOriginal);

gsMapbox.appendChild(gsDetailHost);

let gsCardType = null;

let gsCardFrame = null;

let gsCardFacility = null;

function aturPosisiCardGeospasial(){

    if(gsDetailHost.hidden) return;

    const rect =
        gsMapbox.getBoundingClientRect();

    const controls =
        gsMapbox.querySelector('.gs-mapcontrols');

    const badge =
        gsMapbox.querySelector('.gs-mapbadge');

    const legend =
        gsMapbox.querySelector('.gs-legend');

    const zoomControls =
        gsMapbox.querySelector('.gs-zoom');

    let top = 12;

    let bottom = 12;

    [controls,badge].forEach(node=>{

        if(node && node.getClientRects().length){

            top = Math.max(

                top,

                node.getBoundingClientRect().bottom -

                rect.top + 10

            );

        }

    });

    [legend,zoomControls].forEach(node=>{

        if(node && node.getClientRects().length){

            bottom = Math.max(

                bottom,

                rect.bottom -

                node.getBoundingClientRect().top + 10

            );

        }

    });

    const available =
        gsMapbox.clientHeight - top - bottom;

    gsDetailHost.style.top = top + 'px';

    gsDetailHost.style.maxHeight =
        Math.max(82,available) + 'px';

}

function jadwalkanCardGeospasial(){

    if(gsDetailHost.hidden || gsCardFrame!==null){

        return;

    }

    gsCardFrame = requestAnimationFrame(()=>{

        gsCardFrame = null;

        aturPosisiCardGeospasial();
        autoFocusV11();

    });

}

function sinkronTombolDetailGeospasial(){

    el('gs-card-reopen').hidden =

        !el('gs-pengajuan').value ||

        !gsDetailHost.hidden;

}

function bukaCardGeospasial(type,facility=null){

    gsCardType = type;

    gsCardFacility = facility;

    const heading = el('gs-card-title');

    const subtitle = el('gs-card-subtitle');

    const footer = el('gs-card-footer');

    const icon = gsDetailHost.querySelector(
        '.gs-card-icon'
    );

    icon.style.background = '#e5f3f1';

    icon.style.color = '#087f83';

    subtitle.textContent =
        'Referensi geospasial - IAS';

    footer.textContent =
        'Informasi berdasarkan data referensi IAS.';

    if(type==='fasilitas'){

        heading.textContent =
            'INFORMASI FASILITAS';

        if(facility){

            const style = gsJenisMarker(facility);

            icon.style.color = style.fill;

            subtitle.textContent =

                kind[facility.id_moda] ||

                'Fasilitas transportasi';

            if(facility.is_osm){

                footer.textContent =

                    'Data OSM bersifat indikatif dan ' +

                    'tidak digunakan dalam rekomendasi otomatis.';

                icon.style.background = '#fff2d5';

            }else if(facility.perlu_verifikasi){

                footer.textContent =

                    'Fasilitas perlu pemeriksaan. ' +

                    'Tidak digunakan dalam rekomendasi otomatis.';

                icon.style.background = '#fff1f2';

            }

        }

    }else if(type==='rekomendasi'){

        heading.textContent =
            'REKOMENDASI SPASIAL';

        footer.textContent =

            'Jarak geografis garis lurus, ' +

            'bukan jalur transportasi aktual.';

    }else if(type==='cluster'){

        heading.textContent =
            'KELOMPOK FASILITAS';

        footer.textContent =

            'Fasilitas berdekatan pada tingkat zoom saat ini.';

    }else if(type==='akses'){

        heading.textContent =
            'DETAIL GARIS AKSES';

        footer.textContent =

            'Referensi GeoJSON. Hubungan perlu validasi.';

    }else{

        heading.textContent =
            'INFORMASI LOKASI';

    }

    gsDetailHost.hidden = false;

    gsDetailHost
        .querySelector('.gs-card-content')
        .scrollTop = 0;

    sinkronTombolDetailGeospasial();

    jadwalkanCardGeospasial();

}

function tutupCardGeospasial(refresh=true){

        gsdClearRoutingGeometry();
        gsdRoutingPanel?.clear();
    gsrSelectedRegion = null;
    if(refresh){
        el('gs-pengajuan').value = '';
        gsAnalisisCache = null;
        gsPilihanPasangan = null;
    }

    gsDetailHost.hidden = true;

    gsCardType = null;

    gsCardFacility = null;

    selectedPoint = null;

    sinkronTombolDetailGeospasial();

    if(refresh && base){

        update();

    }

}


/* IAS KEEP SELECTION V13 */


/* IAS RESTORE FILTER V16 */

let modaSebelumSeleksiV16 = null;

el('gs-moda').addEventListener('change',()=>{
    modaSebelumSeleksiV16 = null;
},true);

function sembunyikanCardV13(){

    if(modaSebelumSeleksiV16 !== null){
        el('gs-moda').value = modaSebelumSeleksiV16;
        modaSebelumSeleksiV16 = null;
    }

    sinkronLapisanPetaV2();
    gsrSinkronPilihan();

    tutupCardGeospasial(true);

    svg.interrupt()
        .transition()
        .duration(650)
        .call(zoom.transform,d3.zoomIdentity);
}


el('gs-card-close').addEventListener(
    'click',
    sembunyikanCardV13
);

/* END IAS KEEP SELECTION V13 */


el('gs-card-reopen').addEventListener(

    'click',

    ()=>{

        selectedPoint = null;

        bukaCardGeospasial('rekomendasi');

        update();

    }

);

gsDetailHost.addEventListener(

    'keydown',

    event=>{

        if(event.key==='Escape'){

            event.preventDefault();

            event.stopPropagation();

            tutupCardGeospasial(true);

        }

    }

);

// Filter biasa menutup detail lama.
// Gunakan capture agar state dibersihkan
// sebelum event update yang sudah tersedia.

[
    el('gs-moda'),
    el('gs-sumber'),
    el('gs-jenis-osm'),
    el('gs-show-rail'),
    ...document.querySelectorAll('#gs-layers input')
].filter(Boolean).forEach(node=>{

    node.addEventListener(

        'change',

        ()=>tutupCardGeospasial(false),

        true

    );

});

// Listener pengajuan lama sudah melakukan update.
// Listener ini membuka card setelah update selesai.

el('gs-pengajuan').addEventListener(

    'change',

    ()=>{

        if(el('gs-pengajuan').value!==''){

            bukaCardGeospasial('rekomendasi');

        }else{

            tutupCardGeospasial(false);

        }

    }

);

// Posisi card mengikuti resize dan fullscreen.

if(typeof ResizeObserver!=='undefined'){

    const observerCard = new ResizeObserver(

        jadwalkanCardGeospasial

    );

    [

        gsMapbox,

        gsMapbox.querySelector('.gs-legend'),

        gsMapbox.querySelector('.gs-mapcontrols'),

        gsMapbox.querySelector('.gs-mapbadge')

    ].filter(Boolean).forEach(node=>{

        observerCard.observe(node);

    });

}

window.addEventListener(

    'resize',

    jadwalkanCardGeospasial

);

document.addEventListener(

    'fullscreenchange',

    jadwalkanCardGeospasial

);

// ============================================
// END GS.05 INTERACTIVE CARD

/*
 * IAS GS.06 FACILITY SEARCH
 *
 * Pencarian hanya menggunakan fasilitas yang
 * sudah lolos hak akses backend dan filter aktif.
 */

function normalisasiCariFasilitas(value){

    return String(value ?? '')

        .normalize('NFKD')

        .replace(/[\u0300-\u036f]/g,'')

        .toLocaleLowerCase('id-ID')

        .replace(/[^a-z0-9]+/g,' ')

        .trim();

}

function nilaiCariFasilitas(entry,query){

    const q = normalisasiCariFasilitas(query);

    if(!q) return null;

    const tokens = q.split(/\s+/);

    if(!tokens.every(token=>entry.index.includes(token))){

        return null;

    }

    let score = 0;

    if(entry.name===q){

        score += 1000;

    }else if(entry.name.startsWith(q)){

        score += 500;

    }else if(entry.name.includes(q)){

        score += 250;

    }

    if(entry.region.includes(q)){

        score += 100;

    }

    tokens.forEach(token=>{

        if(entry.name.includes(token)){

            score += 25;

        }

    });

    return score;

}

function indeksCariFasilitas(f){

    const idModa = Number(f.id_moda);

    const name = normalisasiCariFasilitas(f.nama);

    const region = normalisasiCariFasilitas([

        f.kab_kota,

        f.provinsi

    ].filter(Boolean).join(' '));

    const aliases = {

        1:'darat terminal bus angkutan jalan',

        2:'laut pelabuhan kapal',

        3:'udara bandara bandar udara pesawat',

        4:'kereta api stasiun rel'

    }[idModa] || '';

    const index = normalisasiCariFasilitas([

        name,

        region,

        f.sumber,

        f.tipe_terminal,

        f.jenis_fasilitas_osm,

        f.status_verifikasi,

        f.is_osm ? 'OSM OpenStreetMap' : '',

        aliases

    ].filter(Boolean).join(' '));

    return {

        f,

        name,

        region,

        index

    };

}

function cariFasilitasTerpadu(index,query,allowedIds){

    const results = [];

    index.forEach(entry=>{

        if(!allowedIds.has(entry.f.id)) return;

        const score = nilaiCariFasilitas(entry,query);

        if(score!==null){

            results.push({

                f:entry.f,

                score

            });

        }

    });

    results.sort((a,b)=>

        b.score-a.score ||

        String(a.f.nama).localeCompare(

            String(b.f.nama),

            'id'

        ) ||

        String(a.f.id).localeCompare(String(b.f.id))

    );

    return results;

}


const gsSearchIndex = rawPoints.map(

    indeksCariFasilitas

);

const gsSearchInput = el('gs-search');

const gsSearchList = el('gs-search-list');

const gsSearchResults = el('gs-search-results');

const gsSearchLimit = 30;

let gsSearchTimer = null;

let gsSearchMatches = [];

function fokusFasilitasGeospasial(f){

    if(!base) return;

    // Periksa kembali filter agar hasil lama
    // tidak dapat membuka fasilitas tersembunyi.

    if(!currentItems.some(item=>item.id===f.id)){

        renderCariFasilitas();

        return;

    }

    selectedPoint = f;

    update();

    showFacilityDetail(f);

    bukaCardGeospasial('fasilitas',f);

    const w = svg.node().clientWidth;

    const h = svg.node().clientHeight;

    const point = coord(f);

    if(

        w>0 && h>0 &&

        Array.isArray(point) &&

        point.every(Number.isFinite)

    ){

        const k = Math.min(

            16,

            Math.max(8,currentZoom)

        );

        svg.interrupt();

        svg.transition()

            .duration(550)

            .call(

                zoom.transform,

                d3.zoomIdentity

                    .translate(

                        w*0.42-k*point[0],

                        h*0.46-k*point[1]

                    )

                    .scale(k)

            );

    }

    gsSearchResults.hidden = true;

}

function buatHasilCariFasilitas(f){

    const button = document.createElement('button');

    button.type = 'button';

    button.className = 'gs-search-result';

    button.setAttribute(

        'aria-current',

        String(selectedPoint?.id===f.id)

    );

    const style = gsJenisMarker(f);

    const icon = document.createElement('span');

    icon.className = 'gs-search-result-icon';

    icon.style.backgroundColor = style.fill;

    const ns = 'http://www.w3.org/2000/svg';

    const iconSvg = document.createElementNS(ns,'svg');

    iconSvg.setAttribute('viewBox','0 0 24 24');

    iconSvg.setAttribute('aria-hidden','true');

    const iconPath = document.createElementNS(ns,'path');

    iconPath.setAttribute(

        'd',

        gsFacilityIcons[style.icon]

    );

    iconSvg.appendChild(iconPath);

    icon.appendChild(iconSvg);

    const info = document.createElement('span');

    info.className = 'gs-search-result-info';

    const name = document.createElement('strong');

    name.textContent = f.nama || 'Fasilitas tanpa nama';

    const region = document.createElement('small');

    region.textContent = [

        f.kab_kota,

        f.provinsi

    ].filter(Boolean).join(' · ') ||

        'Wilayah belum ditetapkan';

    const source = document.createElement('small');

    source.textContent = [

        modeNames[f.id_moda] || 'Moda lainnya',

        f.is_osm

            ? 'OSM - belum diverifikasi'

            : f.perlu_verifikasi

                ? 'Perlu pemeriksaan'

                : f.sumber

    ].filter(Boolean).join(' · ');

    info.append(name,region,source);

    const arrow = document.createElementNS(ns,'svg');

    arrow.setAttribute('class','gs-search-result-arrow');

    arrow.setAttribute('viewBox','0 0 24 24');

    arrow.setAttribute('aria-hidden','true');

    const arrowPath = document.createElementNS(ns,'path');

    arrowPath.setAttribute('d','m9 6 6 6-6 6');

    arrow.appendChild(arrowPath);

    button.append(icon,info,arrow);

    button.addEventListener(

        'click',

        ()=>fokusFasilitasGeospasial(f)

    );

    return button;

}

function renderCariFasilitasLegacy(){

    const query = gsSearchInput.value.trim();

    el('gs-search-clear').hidden = !query;

    gsSearchList.replaceChildren();

    gsSearchMatches = [];

    if(normalisasiCariFasilitas(query).length<2){

        gsSearchResults.hidden = true;

        return;

    }

    gsSearchResults.hidden = false;

    if(!base){

        el('gs-search-count').textContent =

            'Data fasilitas sedang dimuat...';

        return;

    }

    const allowedIds = new Set(

        currentItems.map(f=>f.id)

    );

    const results = cariFasilitasTerpadu(

        gsSearchIndex,

        query,

        allowedIds

    );

    gsSearchMatches = results.slice(0,gsSearchLimit);

    const fmt = new Intl.NumberFormat('id-ID');

    if(!results.length){

        el('gs-search-count').textContent =

            'Tidak ditemukan fasilitas sesuai kata kunci ' +

            'dan filter aktif. Coba ubah kata kunci atau filter.';

        return;

    }

    el('gs-search-count').textContent =

        fmt.format(results.length) +

        ' fasilitas ditemukan' +

        (results.length>gsSearchLimit

            ? ' · Menampilkan ' + gsSearchLimit + ' hasil teratas'

            : '');

    const fragment = document.createDocumentFragment();

    gsSearchMatches.forEach(result=>{

        fragment.appendChild(

            buatHasilCariFasilitas(result.f)

        );

    });

    gsSearchList.appendChild(fragment);

}

gsSearchInput.addEventListener('input',()=>{

    clearTimeout(gsSearchTimer);

    gsSearchTimer = setTimeout(

        renderCariFasilitas,

        120

    );

});

gsSearchInput.addEventListener(

    'focus',

    renderCariFasilitas

);

el('gs-search-clear').addEventListener('click',()=>{

    clearTimeout(gsSearchTimer);

    gsSearchInput.value = '';

    renderCariFasilitas();

    gsSearchInput.focus();

});

gsSearchInput.addEventListener('keydown',event=>{

    if(event.key==='Escape'){

        event.stopPropagation();

        gsSearchResults.hidden = true;

    }

    if(event.key==='ArrowDown'){

        const first = gsSearchList.querySelector('button');

        if(first && !gsSearchResults.hidden){

            event.preventDefault();

            first.focus();

        }

    }

    if(event.key==='Enter'){

        event.preventDefault();

        if(gsSearchMatches.length && !gsSearchResults.hidden){

            globalOpenV6(gsSearchMatches[0]);

        }

    }

});

gsSearchList.addEventListener('keydown',event=>{

    const buttons = [

        ...gsSearchList.querySelectorAll('button')

    ];

    const current = buttons.indexOf(document.activeElement);

    if(event.key==='ArrowDown'){

        event.preventDefault();

        buttons[Math.min(current+1,buttons.length-1)]?.focus();

    }

    if(event.key==='ArrowUp'){

        event.preventDefault();

        if(current<=0){

            gsSearchInput.focus();

        }else{

            buttons[current-1]?.focus();

        }

    }

    if(event.key==='Escape'){

        event.preventDefault();

        event.stopPropagation();

        gsSearchInput.focus();

        gsSearchResults.hidden = true;

    }

});

// END GS.06 FACILITY SEARCH

// GS.07 INTERAKSI ALTERNATIF FASILITAS

el('gs-detail').addEventListener('change',event=>{

    const input = event.target.closest(

        'input[data-gs-nearest]'

    );

    if(!input) return;

    const index = el('gs-pengajuan').value;

    if(index==='') return;

    const r = pengajuan[Number(index)];

    if(!r) return;

    const hasil = ambilAnalisisGeospasial(r);

    const previous = pilihPasanganAnalisis(

        hasil,

        gsPilihanPasangan?.asal,

        gsPilihanPasangan?.tujuan

    );

    if(!previous) return;

    const isAsal = input.dataset.gsNearest==='asal';

    const asal = isAsal

        ? input.value

        : previous.a.id;

    const tujuan = isAsal

        ? previous.b.id

        : input.value;

    const pair = hasil.pairs.find(p=>

        String(p.a.id)===String(asal) &&

        String(p.b.id)===String(tujuan)

    );

    if(pair){

        gsPilihanPasangan = {

            asal:pair.a.id,

            tujuan:pair.b.id

        };

    }

    selectedPoint = null;

    gambarRekomendasi();

    drawDots();

    const active = [

        ...el('gs-detail').querySelectorAll(

            'input[data-gs-nearest]'

        )

    ].find(node=>

        node.dataset.gsNearest===(isAsal?'asal':'tujuan')

        && node.checked

    );

    if(active){

        active.focus({preventScroll:true});

    }

});

el('gs-detail').addEventListener('click',event=>{

    if(!event.target.closest('[data-gs-nearest-reset]')){

        return;

    }

    gsPilihanPasangan = null;

    selectedPoint = null;

    gambarRekomendasi();

    drawDots();

});

el('gs-pengajuan').addEventListener('change',()=>{

    gsAnalisisCache = null;

    gsPilihanPasangan = null;

    selectedPoint = null;

    if(el('gs-pengajuan').value!==''){

        bukaCardGeospasial('rekomendasi');

        gambarRekomendasi();

    }

},true);

// END GS.07 INTERAKSI ALTERNATIF FASILITAS

/*
 * IAS GS.08 GAP ANALYSIS
 *
 * Unit analisis:
 * satu kabupaten/kota + satu moda transportasi.
 *
 * Asal dan tujuan dihitung bersama.
 * Laporan serta hubungan tidak dihitung berulang.
 */

function kategoriGapGeospasial(jarak,radius){

    if(jarak===null || !Number.isFinite(jarak)){
        return 'unknown';
    }

    return jarak<=radius ? 'dalam' : 'luar';

}

function bangunKebutuhanGap(routes){

    const map = new Map();

    routes.forEach(r=>{

        const moda = Number(r.moda);

        if(![1,2,3,4].includes(moda)) return;

        ['asal','tujuan'].forEach(arah=>{

            const p = r[arah];

            const id = Number(
                p?.id ?? r['id_'+arah]
            );

            if(
                !p ||
                !Number.isInteger(id) ||
                id<=0 ||
                p.lat==null ||
                p.lon==null ||
                !Number.isFinite(Number(p.lat)) ||
                !Number.isFinite(Number(p.lon)) ||
                Math.abs(Number(p.lat))>90 ||
                Math.abs(Number(p.lon))>180
            ){
                return;
            }

            const key = `${id}:${moda}`;

            if(!map.has(key)){

                map.set(key,{

                    key,
                    id,
                    moda,

                    nama:p.nama,

                    provinsi:p.provinsi || '',

                    lat:Number(p.lat),

                    lon:Number(p.lon),

                    laporan:new Map(),

                    hubungan:new Set(),

                    peran:new Set()

                });

            }

            const item = map.get(key);

            item.peran.add(arah);

            item.laporan.set(
                String(r.id),
                r.laporan
            );

            if(r.id_hubungan!=null){

                item.hubungan.add(
                    String(r.id_hubungan)
                );

            }

        });

    });

    return [...map.values()];

}

function hitungGapGeospasial(
    routes,
    fasilitas,
    hitungJarak
){

    const kebutuhan = bangunKebutuhanGap(routes);

    const perModa = new Map();

    [1,2,3,4].forEach(moda=>{

        const unique = new Map();

        fasilitas.forEach(f=>{

            if(fasilitasLayakAnalisis(f,moda)){

                unique.set(String(f.id),f);

            }

        });

        perModa.set(moda,[...unique.values()]);

    });

    return kebutuhan.map(item=>{

        const candidates = perModa.get(item.moda) || [];

        let nearest = null;

        let distance = Infinity;

        candidates.forEach(f=>{

            const km = hitungJarak(item,f);

            if(!Number.isFinite(km) || km<0) return;

            if(
                km<distance ||
                (
                    km===distance &&
                    nearest &&
                    String(f.id).localeCompare(
                        String(nearest.id)
                    )<0
                )
            ){

                nearest = f;

                distance = km;

            }

        });

        return {

            ...item,

            fasilitas:nearest,

            jarak:nearest ? distance : null,

            jumlahKandidat:candidates.length

        };

    });

}

function ringkasanGapGeospasial(rows,radius){

    const result = {

        total:rows.length,

        dalam:0,

        luar:0,

        unknown:0

    };

    rows.forEach(item=>{

        result[
            kategoriGapGeospasial(item.jarak,radius)
        ]++;

    });

    return result;

}

function urutPrioritasGap(a,b){

    if(a.jarak===null && b.jarak!==null) return -1;

    if(b.jarak===null && a.jarak!==null) return 1;

    return (b.jarak??0)-(a.jarak??0) ||

        b.laporan.size-a.laporan.size ||

        String(a.nama).localeCompare(String(b.nama),'id') ||

        a.moda-b.moda;

}


const gsGapRows = hitungGapGeospasial(

    pengajuan,

    rawPoints,

    haversine

);

const gsGapLayer = root.insert('g',()=>dots.node())

    .attr('class','gs-gap-layer');

const gsGapColors = {

    dalam:'#159b68',

    luar:'#c2410c',

    unknown:'#64748b'

};

const gsGapNames = {

    dalam:'Dalam radius akses',

    luar:'Di luar radius akses',

    unknown:'Data belum memadai'

};

const gsGapRank = {

    dalam:0,

    luar:1,

    unknown:2

};

const gsGapFormat = new Intl.NumberFormat('id-ID');

function gapAktif(){

    return el('gs-gap-enabled').checked;

}

function radiusGapAktif(){

    const radius = Number(el('gs-gap-radius').value);

    return [25,50,100,150,200].includes(radius)

        ? radius

        : 50;

}

function gapSesuaiModa(){

    const routes=gsrHubunganAktif();

    const key=JSON.stringify(

        routes.map(r=>String(r.id_hubungan)).sort()

    );

    if(gapSesuaiModa.cacheKey!==key){

        // Laut, Udara dan KA:
        // algoritma fasilitas yang lama.

        const facilities=hitungGapGeospasial(

            routes.filter(r=>Number(r.moda)!==1),

            rawPoints,

            haversine

        );

        // Darat:
        // deduplikasi wilayah tanpa mencari terminal.

        const roads=bangunKebutuhanGap(

            routes.filter(r=>Number(r.moda)===1)

        );

        gapSesuaiModa.cacheRows=[

            ...facilities,

            ...roads

        ];

        gapSesuaiModa.cacheKey=key;

    }

    const rows=gapSesuaiModa.cacheRows.map(item=>{

        if(Number(item.moda)!==1){

            return item;

        }

        const result=gsdGapCache.get(

            gsdGapLocationKey(item)

        );

        return {
    ...gsdGapApplyResult(item,result),
    hybrid:hybridFacilitiesV17(item,radiusGapAktif())
};

    });

    gsdGapPrepare(rows);

    return rows;

}
function gapTerfilter(){

    const radius = radiusGapAktif();

    const status = el('gs-gap-status').value;

    return gapSesuaiModa()

        .filter(item=>

            status==='semua' ||

            kategoriGapGeospasial(item.jarak,radius)===status

        )

        .sort(urutPrioritasGap);

}

function bukaDetailGap(item,focusMap=true){

    // Selalu gunakan row terbaru dari cache analisis.

    const latest=gapTerfilter().find(

        row=>row.key===item.key

    );

    if(!latest){

        return;

    }

    item=latest;


    if(!base || !gapAktif()) return;

    if(!gapTerfilter().some(r=>r.key===item.key)){

        return;

    }

    selectedPoint = null;

    drawDots();

    const radius = radiusGapAktif();

    const kategori = kategoriGapGeospasial(

        item.jarak,

        radius

    );

    const color = gsGapColors[kategori];

    const facility = item.fasilitas;

    const related = [...item.laporan.values()]

        .filter(Boolean);

    el('gs-detail').innerHTML = `

        <h3>${esc(item.nama)}</h3>

        <p>

            ${esc(item.provinsi || 'Provinsi belum tersedia')}

            &middot;

            ${esc(modeNames[item.moda])}

        </p>

        <div class="gs-gap-detail-status">

            <span

                class="gs-gap-result-dot"

                style="background:${color}"

            ></span>

            <span style="color:${color}">

                ${esc(gsGapNames[kategori])}

            </span>

        </div>

        <dl>

            <dt>Radius analisis</dt>

            <dd>${formatKm(radius)}</dd>

            <dt>${Number(item.moda)===1 ? "Jarak ke jaringan jalan" : "Jarak fasilitas terdekat"}</dt>

            <dd>

                ${item.jarak===null

                    ? 'Tidak tersedia'

                    : formatKm(item.jarak)}

            </dd>

            <dt>${Number(item.moda)===1 ? "Ruas jalan terdekat" : "Fasilitas terdekat"}</dt>

            <dd>${esc(facility?.nama || 'Belum ditemukan')}</dd>

            <dt>Sumber referensi</dt>

            <dd>${esc(facility?.sumber || 'Tidak tersedia')}</dd>

            <dt>Wilayah referensi</dt>

            <dd>${esc(facility?.kab_kota || 'Belum ditetapkan')}</dd>

            <dt>${Number(item.moda)===1 ? "Kandidat ruas terdekat" : "Kandidat layak terdata"}</dt>

            <dd>${Number(item.moda)===1 ? (item.roadResult?.complete ? String(item.roadResult.candidates.length)+" kandidat terdekat (bukan total dalam radius)" : "Belum tersedia") : gsGapFormat.format(item.jumlahKandidat)}</dd>


            ${Number(item.moda)===1?`

                <dt>Kelas jalan</dt>

                <dd>${esc(facility?.roadClass || '-')}</dd>

                <dt>Kemantapan ruas</dt>

                <dd>${esc(gsdRoadPercent(facility?.mantap))}</dd>

                <dt>Metode</dt>

                <dd>Estimasi titik ke segmen jalan nasional LOD3.</dd>

                <dt>Keterhubungan jaringan</dt>

                <dd>Belum dianalisis. Perlu pemeriksaan akses lokal dan penyeberangan.</dd>

            `:''}

<dt>Laporan terkait</dt>

            <dd>${gsGapFormat.format(item.laporan.size)}</dd>

            <dt>Hubungan konektivitas</dt>

            <dd>${gsGapFormat.format(item.hubungan.size)}</dd>

            <dt>Peran wilayah</dt>

            <dd>${esc([...item.peran].join(' dan '))}</dd>

        </dl>

        <div class="gs-gap-explanation">

            <strong>Referensi laporan:</strong>

            <ul style="padding-left:16px;margin:6px 0">

                ${related.slice(0,20).map(n=>

                    `<li>${esc(n)}</li>`

                ).join('')}

            </ul>

            ${related.length>20

                ? `<p>dan ${related.length-20} laporan lainnya</p>`

                : ''}

        </div>

        <div class="gs-nearest-note">

            ${kategori==='unknown'

                ? 'Belum ditemukan kandidat layak pada referensi IAS. Hal ini tidak membuktikan bahwa wilayah tidak memiliki fasilitas.'

                : 'Kategori didasarkan pada jarak garis lurus menuju fasilitas terdekat yang memenuhi syarat seleksi IAS.'}

            <br><br>

            Analisis tidak menentukan ketersediaan trayek,

            kapasitas, kondisi jalan, jadwal,

            maupun layanan transportasi aktual.

        </div>

    `;

    bukaCardGeospasial('gap');

    el('gs-card-title').textContent =

        'ANALISIS KESENJANGAN';

    el('gs-card-subtitle').textContent =

        'Indikasi akses fasilitas terdata';

    el('gs-card-footer').textContent =

        'Parameter eksplorasi IAS, bukan standar resmi pelayanan.';

    if(focusMap){

        const w = svg.node().clientWidth;

        const h = svg.node().clientHeight;

        const point = coord(item);

        if(
            w>0 && h>0 &&
            Array.isArray(point) &&
            point.every(Number.isFinite)
        ){

            const k = Math.min(

                16,

                Math.max(5,currentZoom)

            );

            svg.interrupt();

            svg.transition()

                .duration(500)

                .call(

                    zoom.transform,

                    d3.zoomIdentity

                        .translate(

                            w*.38-k*point[0],

                            h*.45-k*point[1]

                        )

                        .scale(k)

                );

        }

    }

}

function drawGapGeospasial(){

    if(!base || !gapAktif()){

        gsGapLayer.selectAll('*').remove();

        return;

    }

    const radius = radiusGapAktif();

    const rows = gapTerfilter();

    // Jika beberapa moda berada pada wilayah sama,
    // tampilkan satu marker dengan prioritas tertinggi.
    // Seluruh moda tetap tersedia pada daftar sidebar.

    const perWilayah = new Map();

    rows.forEach(item=>{

        const kategori = kategoriGapGeospasial(

            item.jarak,radius

        );

        const existing = perWilayah.get(item.id);

        if(

            !existing ||

            gsGapRank[kategori]>gsGapRank[existing.kategori]

        ){

            perWilayah.set(item.id,{

                item,

                kategori

            });

        }

    });

    const markers = [...perWilayah.values()];

    gsGapLayer.selectAll('circle.gs-gap-point')

        .data(markers,d=>d.item.id)

        .join('circle')

        .attr('class','gs-gap-point')

        .attr('cx',d=>coord(d.item)[0])

        .attr('cy',d=>coord(d.item)[1])

        .attr('r',10/currentZoom)

        .attr('fill',d=>gsGapColors[d.kategori])

        .attr('fill-opacity',.25)

        .attr('stroke',d=>gsGapColors[d.kategori])

        .attr('stroke-width',2/currentZoom)

        .attr('tabindex',0)

        .attr('role','button')

        .attr('aria-label',d=>

            `${d.item.nama}, ${modeNames[d.item.moda]}, ${gsGapNames[d.kategori]}`

        )

        .on('click',(event,d)=>{

            event.stopPropagation();

            bukaDetailGap(d.item,false);

        })

        .on('keydown',(event,d)=>{

            if(event.key==='Enter' || event.key===' '){

                event.preventDefault();

                event.stopPropagation();

                bukaDetailGap(d.item,false);

            }

        })

        .each(function(d){

            d3.select(this)

                .selectAll('title')

                .data([d])

                .join('title')

                .text(v=>

                    `${v.item.nama} - ${modeNames[v.item.moda]}: ${gsGapNames[v.kategori]}`

                );

        });

}

function renderGapGeospasial(){

    if(gapAktif()){

        gsdGapUpdateStatus(gapSesuaiModa());

    }else{

        gsdGapWanted.clear();

        gsdGapUpdateStatus([]);

    }


    const active = gapAktif();

    el('gs-gap-body').hidden = !active;

    el('gs-gap-legend').hidden = !active;

    if(!active){

        gsGapLayer.selectAll('*').remove();

        return;

    }

    const radius = radiusGapAktif();

    const allRows = gapSesuaiModa();

    const stats = ringkasanGapGeospasial(

        allRows,

        radius

    );

    el('gs-gap-total').textContent =

        gsGapFormat.format(stats.total);

    el('gs-gap-in').textContent =

        gsGapFormat.format(stats.dalam);

    el('gs-gap-out').textContent =

        gsGapFormat.format(stats.luar);

    el('gs-gap-unknown').textContent =

        gsGapFormat.format(stats.unknown);

    const rows = gapTerfilter();

    const list = el('gs-gap-list');

    list.replaceChildren();

    const limit = 100;

    el('gs-gap-count').textContent = rows.length

        ? `${rows.length} kebutuhan wilayah-moda${rows.length>limit?' - menampilkan 100 teratas':''}`

        : 'Tidak ada kebutuhan sesuai cakupan dan filter.';

    const fragment = document.createDocumentFragment();

    rows.slice(0,limit).forEach(item=>{

        const kategori = kategoriGapGeospasial(

            item.jarak,

            radius

        );

        const color = gsGapColors[kategori];

        const button = document.createElement('button');

        button.type = 'button';

        button.className = 'gs-gap-result';

        button.innerHTML = `

            <span

                class="gs-gap-result-dot"

                style="background:${color}"

            ></span>

            <span class="gs-gap-result-info">

                <strong>${esc(item.nama)}</strong>

                <small>

                    ${esc(modeNames[item.moda])}

                    &middot;

                    ${item.laporan.size} laporan

                </small>

                <small>${esc(gsGapNames[kategori])}</small>

            </span>

            <span

                class="gs-gap-result-km"

                style="color:${color}"

            >

                ${item.jarak===null

                    ? 'N/A'

                    : formatKm(item.jarak)}

            </span>

        `;

        button.addEventListener(

            'click',

            ()=>bukaDetailGap(item,true)

        );

        fragment.appendChild(button);

    });

    list.appendChild(fragment);

    drawGapGeospasial();

    jadwalkanCardGeospasial();

}

[
    el('gs-gap-enabled'),

    el('gs-gap-radius'),

    el('gs-gap-status')

].forEach(node=>{

    node.addEventListener('change',()=>{

        if(gsCardType==='gap'){

            tutupCardGeospasial(false);

        }

        renderGapGeospasial();

    });

});

// Mengikuti tingkat zoom dan transformasi peta.
// Listener zoom sebelumnya tetap dipertahankan.

zoom.on('zoom.gs-gap',()=>{

    if(gapAktif()){

        drawGapGeospasial();

    }

});

// END GS.08 GAP ANALYSIS

/*
 * IAS GS.09 LIVE STATISTICS
 *
 * Statistik menggunakan fasilitas sesuai filter,
 * bukan jumlah marker/cluster dalam viewport.
 */

function sumberStatistikGeospasial(f){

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

function hitungStatistikGeospasial(items){

    const unique = new Map();

    items.forEach(f=>{

        if(f.id!=null){

            unique.set(String(f.id),f);

        }

    });

    const fasilitas = [...unique.values()];

    const wilayah = new Set();

    const result = {

        total:fasilitas.length,

        eligible:0,

        osm:0,

        warning:0,

        otherIneligible:0,

        noRegion:0,

        regions:0,

        modes:0,

        perModa:{

            1:0,

            2:0,

            3:0,

            4:0,

            lainnya:0

        },

        sources:{

            kemenhub:0,

            geojson:0,

            osm:0,

            lainnya:0

        }

    };

    fasilitas.forEach(f=>{

        const moda = Number(f.id_moda);

        if([1,2,3,4].includes(moda)){

            result.perModa[moda]++;

        }else{

            result.perModa.lainnya++;

        }

        result.sources[
            sumberStatistikGeospasial(f)
        ]++;

        // Kategori status saling eksklusif.

        if(f.is_osm){

            result.osm++;

        }else if(f.perlu_verifikasi){

            result.warning++;

        }else if(

            [1,2,3,4].includes(moda) &&

            fasilitasLayakAnalisis(f,moda)

        ){

            result.eligible++;

        }else{

            result.otherIneligible++;

        }

        const idWilayah = Number(f.id_kab_kota);

        if(

            Number.isInteger(idWilayah) &&

            idWilayah>0

        ){

            wilayah.add(idWilayah);

        }else{

            result.noRegion++;

        }

    });

    result.regions = wilayah.size;

    result.modes = [1,2,3,4].filter(

        moda=>result.perModa[moda]>0

    ).length;

    return result;

}

function persenStatistikGeospasial(value,total){

    if(!Number.isFinite(total) || total<=0){

        return 0;

    }

    return Math.max(

        0,

        Math.min(100,value/total*100)

    );

}


const gsLiveFmt = new Intl.NumberFormat('id-ID');

const gsLivePercentFmt = new Intl.NumberFormat(

    'id-ID',

    {

        maximumFractionDigits:1

    }

);

const gsLiveAccountStats = hitungStatistikGeospasial(

    rawPoints

);

const gsLiveModeConfig = [

    {

        id:1,

        nama:'Darat',

        warna:'#e67e22'

    },

    {

        id:2,

        nama:'Laut',

        warna:'#1688dc'

    },

    {

        id:3,

        nama:'Udara',

        warna:'#8b5cf6'

    },

    {

        id:4,

        nama:'Kereta Api',

        warna:'#159b68'

    },

    {

        id:'lainnya',

        nama:'Moda lainnya',

        warna:'#94a3b8'

    }

];

const gsLiveSourceConfig = [

    {

        id:'kemenhub',

        nama:'Kemenhub',

        warna:'#183653'

    },

    {

        id:'geojson',

        nama:'GeoJSON tambahan',

        warna:'#1688dc'

    },

    {

        id:'osm',

        nama:'OpenStreetMap',

        warna:'#f59e0b'

    },

    {

        id:'lainnya',

        nama:'Sumber lainnya',

        warna:'#94a3b8'

    }

];

function buatBarStatistikGeospasial(
    config,
    value,
    total
){

    const percent = persenStatistikGeospasial(

        value,total

    );

    return `

        <div class="gs-live-bar-row">

            <div class="gs-live-bar-head">

                <span

                    class="gs-live-color"

                    style="background:${config.warna}"

                ></span>

                <span>${esc(config.nama)}</span>

                <strong>

                    ${gsLiveFmt.format(value)}

                </strong>

            </div>

            <div

                class="gs-live-track"

                role="img"

                aria-label="${esc(config.nama)}: ${gsLiveFmt.format(value)} fasilitas"

            >

                <div

                    class="gs-live-fill"

                    style="width:${percent}%;background:${config.warna}"

                ></div>

            </div>

        </div>

    `;

}

function renderStatistikGeospasial(){

    const stats = hitungStatistikGeospasial(

        currentItems

    );

    const totalAccount = gsLiveAccountStats.total;

    const coverage = persenStatistikGeospasial(

        stats.total,

        totalAccount

    );

    const values = {

        'gs-live-total':stats.total,

        'gs-live-account':totalAccount,

        'gs-live-modes':stats.modes,

        'gs-live-regions':stats.regions,

        'gs-live-eligible':stats.eligible,

        'gs-live-osm':stats.osm,

        'gs-live-warning':stats.warning,

        'gs-live-other-ineligible':stats.otherIneligible,

        'gs-live-no-region':stats.noRegion

    };

    Object.entries(values).forEach(([id,value])=>{

        el(id).textContent = gsLiveFmt.format(value);

    });

    el('gs-live-percent').textContent =

        gsLivePercentFmt.format(coverage)+'%';

    el('gs-live-coverage').style.width =

        coverage+'%';

    el('gs-live-empty').hidden =

        stats.total>0;

    const modes = gsLiveModeConfig.filter(config=>

        config.id!=='lainnya' ||

        stats.perModa.lainnya>0

    );

    el('gs-live-mode-chart').innerHTML = modes

        .filter(config=>stats.perModa[config.id]>0)

        .map(config=>`

            <div

                class="gs-live-chart-segment"

                style="background:${config.warna};width:${persenStatistikGeospasial(stats.perModa[config.id],stats.total)}%"

            ></div>

        `)

        .join('');

    el('gs-live-mode-bars').innerHTML = modes

        .map(config=>buatBarStatistikGeospasial(

            config,

            stats.perModa[config.id],

            stats.total

        ))

        .join('');

    el('gs-live-sources').innerHTML =

        gsLiveSourceConfig.map(config=>

            buatBarStatistikGeospasial(

                config,

                stats.sources[config.id],

                stats.total

            )

        ).join('');

}

// END GS.09 LIVE STATISTICS

// ============================================
// IAS GS.10 SIMPLIFIED UI
// ============================================

const gsFinalIcons = {

    statistik:
        'M4 19V5M4 19h16M8 15v-4M13 15V7M18 15v-7',

    filter:
        'M4 7h16M4 12h16M4 17h16M8 5v4M16 10v4M10 15v4',

    layer:
        'm12 3 9 5-9 5-9-5 9-5M3 12l9 5 9-5M3 16l9 5 9-5',

    konektivitas:
        'M6 5a2 2 0 1 0 0 4 2 2 0 0 0 0-4M18 15a2 2 0 1 0 0 4 2 2 0 0 0 0-4M6 9v4a4 4 0 0 0 4 4h6M18 15v-4a4 4 0 0 0-4-4h-2',

    gap:
        'M4 18l5-6 4 3 7-10M15 5h5v5',

    reset:
        'M3 11a9 9 0 1 1 3 8M3 4v7h7'

};

const gsFinalAccordion = new Map();

function buatAccordionGeospasial(
    key,
    title,
    nodes,
    open=false
){

    const valid = nodes.filter(Boolean);

    if(!valid.length){

        return null;

    }

    const parent = valid[0].parentNode;

    // Cegah pemindahan node yang berasal
    // dari parent berbeda secara tidak sengaja.

    if(valid.some(node=>node.parentNode!==parent)){

        throw new Error(
            'Struktur accordion tidak sesuai: '+key
        );

    }

    const section = document.createElement('details');

    section.className = 'gs-accordion';

    section.dataset.gsAccordion = key;

    section.open = open;

    const summary = document.createElement('summary');

    summary.innerHTML = `

        <span class="gs-accordion-symbol">

            <svg viewBox="0 0 24 24" aria-hidden="true">

                <path d="${gsFinalIcons[key]}"/>

            </svg>

        </span>

        <span class="gs-accordion-name">

            ${esc(title)}

        </span>

        <svg

            class="gs-accordion-chevron"

            viewBox="0 0 24 24"

            aria-hidden="true"

        >

            <path d="m6 9 6 6 6-6"/>

        </svg>

    `;

    const body = document.createElement('div');

    body.className = 'gs-accordion-body';

    section.append(summary,body);

    parent.insertBefore(section,valid[0]);

    // Pindahkan node asli.
    // Semua ID dan event listener dipertahankan.

    valid.forEach(node=>body.appendChild(node));

    gsFinalAccordion.set(key,section);

    return section;

}

function bagianSidebarGeospasial(label){

    return [...gsSidebar.children].find(node=>

        node.classList.contains('gs-section') &&

        node.textContent.trim()===label

    ) || null;

}

function siapkanSidebarGeospasialFinal(){

    // ========================================
    // A. Pencarian ditempatkan sebelum statistik
    // ========================================

    const searchHeading = bagianSidebarGeospasial(

        'Pencarian fasilitas'

    );

    const searchWrap = gsSidebar.querySelector(

        '.gs-search-wrap'

    );

    const statsHeading = bagianSidebarGeospasial(

        'Ringkasan fasilitas'

    );

    if(searchHeading && searchWrap && statsHeading){

        gsSidebar.insertBefore(

            searchHeading,

            statsHeading

        );

        gsSidebar.insertBefore(

            searchWrap,

            statsHeading

        );

    }

    // ========================================
    // B. Statistik utama tetap terbuka
    // ========================================

    const liveStats = gsSidebar.querySelector(

        '.gs-live-stats'

    );

    if(liveStats){

        const additional = [

            ...liveStats.querySelectorAll(

                ':scope > .gs-live-details'

            )

        ];

        const reference = [

            ...gsSidebar.children

        ].find(node=>

            node.matches('details.gs-live-details') &&

            node.querySelector('summary')

                ?.textContent.trim()==='Referensi data awal'

        );

        // Pindahkan referensi ke kelompok statistik
        // tanpa mengubah isi aslinya.

        if(reference){

            liveStats.appendChild(reference);

            additional.push(reference);

        }

        additional.forEach(node=>{

            node.open = false;

        });

        if(additional.length){

            buatAccordionGeospasial(

                'statistik',

                'Statistik selengkapnya',

                additional,

                false

            );

        }

    }

    // ========================================
    // C. Filter eksplorasi
    // ========================================

    const filterHeading = bagianSidebarGeospasial(

        'Filter eksplorasi'

    );

    const filterNodes = [

        el('gs-moda').closest('.gs-field'),

        el('gs-sumber').closest('.gs-field'),

        el('gs-jenis-osm').closest('.gs-field')

    ];

    const filterGroup = buatAccordionGeospasial(

        'filter',

        'Filter eksplorasi',

        filterNodes,

        true

    );

    if(filterGroup){

        filterHeading?.remove();

    }

    // ========================================
    // D. Lapisan peta
    // ========================================

    const layerHeading = bagianSidebarGeospasial(

        'Lapisan peta'

    );

    const layerNodes = [

        el('gs-layers'),

        el('gs-show-rail').closest('.gs-layer')

    ];

    const layerGroup = buatAccordionGeospasial(

        'layer',

        'Lapisan peta',

        layerNodes,

        false

    );

    if(layerGroup){

        layerHeading?.remove();

    }

    // ========================================
    // E. Analisis konektivitas
    // ========================================

    const analysisHeading = bagianSidebarGeospasial(

        'Analisis konektivitas'

    );

    const analysisGroup = buatAccordionGeospasial(

        'konektivitas',

        'Analisis konektivitas',

        [

            el('gs-pengajuan').closest('.gs-field'),

            gsSidebar.querySelector(

                '.gs-sidebar-detail-hint'

            )

        ],

        el('gs-pengajuan').value!==''

    );

    if(analysisGroup){

        analysisHeading?.remove();

    }

    // ========================================
    // F. Analisis kesenjangan
    // ========================================

    const gapPanel = gsSidebar.querySelector(

        '.gs-gap-panel'

    );

    if(gapPanel){

        buatAccordionGeospasial(

            'gap',

            'Analisis kesenjangan',

            [gapPanel],

            el('gs-gap-enabled').checked

        );

    }

    // ========================================
    // G. Susunan kelompok akhir
    // ========================================

    [

        'filter',

        'layer',

        'konektivitas',

        'gap'

    ].forEach(key=>{

        const group = gsFinalAccordion.get(key);

        if(group){

            gsSidebar.appendChild(group);

        }

    });

    // Ringkasan hasil eksplorasi lama dipertahankan
    // sebagai informasi di bagian akhir sidebar.

    gsSidebar.appendChild(

        el('gs-summary')

    );

}

function siapkanLegendaGeospasialFinal(){

    const legend = gsMapbox.querySelector(

        '.gs-legend'

    );

    if(!legend) return;

    const content = document.createElement('div');

    content.className = 'gs-legend-content';

    const oldHeading = [

        ...legend.children

    ].find(node=>

        node.classList.contains('gs-legend-title')

    );

    // Hanya heading utama yang diganti.
    // Heading tambahan pada gap analysis dipertahankan.

    oldHeading?.remove();

    while(legend.firstChild){

        content.appendChild(

            legend.firstChild

        );

    }

    content.id = 'gs-legend-content';

    const toggle = document.createElement('button');

    toggle.type = 'button';

    toggle.className = 'gs-legend-toggle';

    toggle.id = 'gs-legend-toggle';

    toggle.setAttribute('aria-expanded','true');

    toggle.setAttribute(

        'aria-controls',

        content.id

    );

    toggle.innerHTML = `

        <span>Legenda peta</span>

        <svg viewBox="0 0 24 24" aria-hidden="true">

            <path d="m6 9 6 6 6-6"/>

        </svg>

    `;

    legend.append(toggle,content);

    toggle.addEventListener('click',()=>{

        const collapsed = !content.hidden;

        content.hidden = collapsed;

        legend.classList.toggle(

            'gs-legend-collapsed',

            collapsed

        );

        toggle.setAttribute(

            'aria-expanded',

            String(!collapsed)

        );

        jadwalkanCardGeospasial();

    });

}

function resetGeospasialFinal(){

        gsdClearRoutingGeometry();

    // IAS GSD.06E6 - clear routing on reset.
    gsdRoutingPanel?.clear();

    gsdClearAccess();

    gsdResetRoadLayer();

    requestAnimationFrame(
        gsrSinkronRadiusCompact
    );
    gsrResetFilterTerpadu();
    gsrSelectedRegion = null;

    // Filter visual kembali ke kondisi awal.
    // Tidak mengubah cakupan hak akses backend.

    el('gs-moda').value =

        gsDefaultModaGeospasial;

    el('gs-sumber').value = 'SEMUA';

    el('gs-jenis-osm').value = 'SEMUA';

    el('gs-pengajuan').value = '';

    el('gs-search').value = '';

    el('gs-show-rail').checked = false;

    el('gs-gap-enabled').checked = false;

    el('gs-gap-radius').value = '50';

    el('gs-gap-status').value = 'semua';

    el('gs-label-kota').value = 'OTOMATIS';

    el('gs-label-air').value = 'OTOMATIS';

    const facilityLayer = document.querySelector(

        '[data-layer="fasilitas"]'

    );

    const accessLayer = document.querySelector(

        '[data-layer="akses-fasilitas"]'

    );

    if(facilityLayer){

        facilityLayer.checked = false;

    }

    if(accessLayer){

        accessLayer.checked = false;

    }

    clearTimeout(gsSearchTimer);

    gsAnalisisCache = null;

    gsPilihanPasangan = null;

    selectedPoint = null;

    tutupCardGeospasial(false);

    sinkronkanFilterOsm();

    renderCariFasilitas();

    el('gs-detail').innerHTML = `

        <h3>Informasi lokasi</h3>

        <p>Klik fasilitas atau pilih pengajuan

        untuk melihat detail geospasial.</p>

    `;

    gsFinalAccordion.forEach((section,key)=>{

        section.open = key==='filter';

    });

    gsSidebar.querySelectorAll(

        '.gs-live-details'

    ).forEach(node=>{

        node.open = false;

    });

    if(base){

        svg.interrupt();

        update();

        svg.transition()

            .duration(350)

            .call(

                zoom.transform,

                d3.zoomIdentity

            );

        drawLabels();

    }

    gsSidebar.scrollTop = 0;

}

function siapkanResetGeospasialFinal(){

    const wrap = document.createElement('div');

    wrap.className = 'gs-reset-wrap';

    const button = document.createElement('button');

    button.type = 'button';

    button.id = 'gs-reset-all';

    button.className = 'gs-reset-button';

    button.innerHTML = `

        <svg viewBox="0 0 24 24" aria-hidden="true">

            <path d="${gsFinalIcons.reset}"/>

        </svg>

        <span>Reset filter dan peta</span>

    `;

    button.addEventListener(

        'click',

        resetGeospasialFinal

    );

    wrap.appendChild(button);

    gsSidebar.appendChild(wrap);

}

// Akun yang hanya mempunyai satu moda fasilitas
// dan satu cakupan pengajuan tetap kembali
// ke moda tersebut saat reset.
//
// Ini hanya default tampilan, bukan aturan akses.

const gsModaTersedia = [

    ...new Set(

        rawPoints.map(f=>Number(f.id_moda))

            .filter(id=>[1,2,3,4].includes(id))

    )

];

const gsDefaultModaGeospasial =

    gsModaTersedia.length===1

        ? String(gsModaTersedia[0])

        : '';

siapkanSidebarGeospasialFinal();

siapkanLegendaGeospasialFinal();

siapkanResetGeospasialFinal();

// END GS.10 SIMPLIFIED UI
// IAS GS.11 EXPORT
// ============================================

function snapshotEksporGeospasial(){

        // IAS GSD.06E7C2 - temporary export protection.
        if(
            gsdRoutingGeometry?.state().active ||
            gsdRoutingPanel?.getResult() ||
            !!document.querySelector(
                '[data-gsd-routing-legend]'
            )
        ){

            throw new Error(
                'Ekspor hasil routing belum mendukung atribusi '+
                'OpenRouteService dan OpenStreetMap. '+
                'Hapus hasil rute sebelum melakukan ekspor. Batalkan juga pilihan hubungan Darat untuk ekspor umum.'
            );
        }

    // IAS GAP EXPORT V24

    if(gapAktif()){

        const pendingRoad=gapSesuaiModa().some(g=>
            Number(g.moda)===1 && g.roadPending
        );

        if(pendingRoad){
            throw new Error(
                'Analisis akses jalan masih diproses. '+
                'Coba ekspor setelah perhitungan selesai.'
            );
        }
    }

    // END IAS GAP EXPORT V24


    // Mencegah laporan pasangan terminal yang
    // tidak lagi sesuai dengan analisis Darat.

    if(gsdSelectedRoadRoute()){

        throw new Error(

            'Ekspor rekomendasi Darat sedang disesuaikan. ' +

            'Batalkan pilihan hubungan Darat untuk ekspor umum.'

        );

    }

    // Ekspor visual belum memiliki legenda jalan PU.

    if(gsdRoadEnabled && gsdRoadAllowed()){

        throw new Error(

            'Nonaktifkan layer jaringan jalan nasional ' +

            'sebelum melakukan ekspor sementara.'

        );

    }


    // IAS GSR.09A EXPORT SYNC

    const relations=gsrHubunganAktif();

    const relationIds=new Set(
        relations.map(r=>String(r.id_hubungan))
    );

    const relationStats={
        total:relations.length,

        reports:new Set(
            relations.map(r=>String(r.id))
        ).size,

        origins:new Set(
            relations.map(r=>String(r.id_asal))
        ).size,

        destinations:new Set(
            relations.map(r=>String(r.id_tujuan))
        ).size,

        final:relations.filter(
            r=>r.kategori_geospasial==='FINAL'
        ).length,

        review:relations.filter(
            r=>r.kategori_geospasial==='SIAP_REVIEW'
        ).length,

        srt:relations.filter(
            r=>r.kategori_geospasial==='MENUNGGU_SRT'
        ).length
    };

    const filterLabel=id=>{
        const input=el(id);

        if(!input) return '';

        return input.selectedOptions[0]
            ?.textContent.trim() || '';
    };


    if(!base){

        throw new Error('Peta belum selesai dimuat.');

    }

    const stats=hitungStatistikGeospasial(

        currentItems

    );

    const gapEnabled=gapAktif();

    const radius=radiusGapAktif();

    const category=el('gs-gap-status').value;

    const gapLabels={

        semua:'Semua kategori',

        dalam:'Dalam radius',

        luar:'Di luar radius',

        unknown:'Data belum memadai'

    };

    const gaps=gapEnabled

        ? gapTerfilter().map(g=>({

            ...g,

            status:gsGapNames[

                kategoriGapGeospasial(g.jarak,radius)

            ]

        }))

        : [];

    let recommendation=null;

    const index=el('gs-pengajuan').value;

    const r=index===''

        ? null

        : pengajuan[Number(index)];

    if(r && relationIds.has(String(r.id_hubungan))){

        const hasil=ambilAnalisisGeospasial(r);

        const pair=pilihPasanganAnalisis(

            hasil,

            gsPilihanPasangan?.asal,

            gsPilihanPasangan?.tujuan

        );

        recommendation={

            route:r,

            pair,

            eligible:hasil.jumlahLayak,

            radius:hasil.radius,

            statusAsal:hasil.statusAsal,

            statusTujuan:hasil.statusTujuan,

            statusPasangan:hasil.statusPasangan,

            jumlahDalamAsal:hasil.jumlahDalamAsal,

            jumlahDalamTujuan:hasil.jumlahDalamTujuan,

            terdekatAsal:hasil.terdekatAsal,

            terdekatTujuan:hasil.terdekatTujuan,

            alternatifAsal:hasil.asal,

            alternatifTujuan:hasil.tujuan,

            automatic:!!pair && pair===hasil.terbaik,

            between:pair?haversine(pair.a,pair.b):null

        };

    }

    const optionText=id=>{

        const input=el(id);

        return input.selectedOptions[0]?.textContent.trim()

            || input.value;

    };

    return {

        svg:svg.node(),

        relations,

        relationStats,

        bolehPraFinal:gsrBolehPraFinal,

        relationStatusLabels:gsrStatusLabels,

        time:new Intl.DateTimeFormat('id-ID',{

            dateStyle:'long',

            timeStyle:'medium',

            timeZone:'Asia/Jakarta'

        }).format(new Date())+' WIB',

        facilities:[...currentItems],

        stats,

        accountTotal:gsLiveAccountStats.total,

        modeNames,

        filters:{

            status:gsrBolehPraFinal
                ? filterLabel('gsr-filter-status')
                : 'Verifikasi Final',

            asal:filterLabel('gsr-filter-asal'),

            tujuan:filterLabel('gsr-filter-tujuan'),

            moda:optionText('gs-moda'),

            sumber:optionText('gs-sumber'),

            osm:optionText('gs-jenis-osm'),

            layer:layerEnabled('fasilitas')

                ? 'Aktif'

                : 'Nonaktif'

        },

        gapEnabled,

        radius,

        gapFilter:gapLabels[category] || category,

        gaps,

        gapStats:gapEnabled

            ? ringkasanGapGeospasial(

                gapSesuaiModa(),

                radius

            )

            : null,

        recommendation,

        zoom:currentZoom,

        disclaimer:

            'Analisis berdasarkan koordinat referensi wilayah ' +

            'dan fasilitas terdata dalam cakupan akun. ' +

            'Jarak geografis bukan jarak perjalanan aktual. ' +

            'Kelayakan seleksi tidak menjamin fasilitas operasional. ' +

            'OSM dan fasilitas perlu pemeriksaan dikecualikan dari ' +

            'rekomendasi otomatis. Kandidat duplikat GeoJSON yang ' +

            'disaring dapat memengaruhi hasil analisis. ' +

            'Radius kesenjangan adalah parameter eksplorasi IAS, ' +

            'bukan standar resmi pelayanan transportasi.'

    };

}

function siapkanEksporGeospasial(){

    if(!window.IASGeospatialExport){

        console.error('Modul ekspor geospasial belum tersedia.');

        return;

    }

    const toolbar=gsMapbox.querySelector(

        '.gs-mapcontrols'

    );

    const wrap=document.createElement('div');

    wrap.className='gs-export-wrap';

    wrap.innerHTML=`

        <button

            type="button"

            id="gs-export-button"

            class="gs-tool-button gs-export-button"

            aria-label="Ekspor hasil analisis"

            aria-expanded="false"

            aria-controls="gs-export-menu"

            title="Ekspor hasil analisis"

        >

            <svg viewBox="0 0 24 24" aria-hidden="true">

                <path d="M12 3v12m-5-5 5 5 5-5M4 16v4h16v-4"/>

            </svg>

            <span>Ekspor</span>

        </button>

        <div

            id="gs-export-menu"

            class="gs-export-menu"

            hidden

        >

            <div class="gs-export-heading">

                EKSPOR HASIL ANALISIS

            </div>

        </div>

    `;

    toolbar.prepend(wrap);

    const button=el('gs-export-button');

    const menu=el('gs-export-menu');

    const documentIcon=

        'M5 3h9l5 5v13H5zM14 3v6h5M8 13h8M8 17h8';

    const configs=[

        {

            id:'xlsx',

            title:'Excel (.xlsx)',

            path:'M4 3h16v18H4zM4 9h16M4 15h16M10 9v12M15 9v12',

            color:'#15803d'

        },

        {

            id:'csv-relations',

            title:'CSV Hubungan (.csv)',

            path:documentIcon,

            color:'#087f83'

        },
        {

            id:'csv-facilities',

            title:'CSV fasilitas',

            path:documentIcon,

            color:'#087f83'

        },

        {

            id:'csv-gap',

            title:'CSV kesenjangan',

            path:documentIcon,

            color:'#087f83'

        },

        {

            id:'png',

            title:'Gambar peta (.png)',

            path:'M3 4h18v16H3zM6 17l5-5 4 4 3-3M8 8h.01',

            color:'#2563eb'

        },

        {

            id:'pdf',

            title:'Laporan PDF',

            path:'M6 9V3h12v6M6 17H3V9h18v8h-3M6 14h12v7H6zM17 12h1',

            color:'#dc2626'

        }

    ];

    let busy=false;

    function tutupMenu(){

        menu.hidden=true;

        button.setAttribute(

            'aria-expanded',

            'false'

        );

    }

    configs.forEach(config=>{

        const item=document.createElement('button');

        item.type='button';

        item.className='gs-export-item';

        item.dataset.gsExport=config.id;

        item.innerHTML=`

            <svg

                viewBox="0 0 24 24"

                style="color:${config.color}"

                aria-hidden="true"

            >

                <path d="${config.path}"/>

            </svg>

            <span>${esc(config.title)}</span>

        `;

        item.addEventListener('click',async()=>{

            if(busy) return;

            tutupMenu();

            let printWindow=null;

            busy=true;

            button.disabled=true;

            button.setAttribute('aria-busy','true');

            try{

                const snapshot=snapshotEksporGeospasial();

                if(config.id==='pdf'){

                    // Popup harus dibuka langsung dari klik
                    // pengguna agar tidak diblokir browser.

                    printWindow=window.open('','_blank');

                    if(!printWindow){

                        throw new Error(

                            'Izinkan popup untuk membuat laporan PDF.'

                        );

                    }

                    printWindow.opener=null;

                    printWindow.document.title=

                        'IAS - Menyiapkan laporan';

                    printWindow.document.body.textContent=

                        'Menyiapkan laporan geospasial...';

                }

                await window.IASGeospatialExport.run(

                    config.id,

                    snapshot,

                    printWindow

                );

            }catch(error){

                console.error(

                    '[IAS] Ekspor geospasial:',

                    error

                );

                if(printWindow && !printWindow.closed){

                    printWindow.close();

                }

                tampilkanPesanGeospasial(

                    error.message || 'Ekspor belum berhasil.'

                );

            }finally{

                busy=false;

                button.disabled=false;

                button.removeAttribute('aria-busy');

            }

        });

        menu.appendChild(item);

    });

    button.addEventListener('click',()=>{

        if(busy) return;

        const opening=menu.hidden;

        menu.hidden=!opening;

        button.setAttribute(

            'aria-expanded',

            String(opening)

        );

        const gapButton=menu.querySelector(

            '[data-gs-export="csv-gap"]'

        );

        gapButton.disabled=!gapAktif();

    });

    document.addEventListener('click',event=>{

        if(!wrap.contains(event.target)){

            tutupMenu();

        }

    });

    wrap.addEventListener('keydown',event=>{

        if(event.key==='Escape'){

            event.preventDefault();

            event.stopPropagation();

            tutupMenu();

            button.focus();

        }

    });

    document.addEventListener(

        'fullscreenchange',

        tutupMenu

    );

}

siapkanEksporGeospasial();

// END GS.11 EXPORT

// ============================================
// IAS GSR.04 CONNECTION RENDERER
// ============================================

const gsrBolehPraFinal = @json($bolehAnalisisPraFinal);

const gsrRelationLayer = root.insert(
    'g',
    ()=>recommendationLayer.node()
);

gsrRelationLayer.attr(
    'class',
    'gsr-relation-layer'
);

const gsrRegionLayer = root.insert(
    'g',
    ()=>routeDots.node()
);

gsrRegionLayer.attr(
    'class',
    'gsr-region-layer'
);

let gsrSelectedRegion = null;

const gsrRouteIndex = new Map(
    pengajuan.map((r,i)=>[
        String(r.id_hubungan),
        i
    ])
);

const gsrStatusLabels = {
    FINAL:'Verifikasi Final',
    SIAP_REVIEW:'Siap/Sedang Ditinjau Intram',
    MENUNGGU_SRT:'Menunggu Rekomendasi Teknis'
};

const gsrStatusDash = {
    FINAL:null,
    SIAP_REVIEW:'6 4',
    MENUNGGU_SRT:'2 4'
};

function gsrKategori(r){

    return r.kategori_geospasial;

}

function gsrHubunganAktif(){

    const value=id=>
        document.getElementById(id)?.value || '';

    const moda=value('gs-moda');
    const status=value('gsr-filter-status');
    const asal=value('gsr-filter-asal');
    const tujuan=value('gsr-filter-tujuan');

    return pengajuan.filter(r=>{

        const kategori=gsrKategori(r);

        const boleh=

            kategori==='FINAL'

            ||

            (
                gsrBolehPraFinal &&
                [
                    'SIAP_REVIEW',
                    'MENUNGGU_SRT'
                ].includes(kategori)
            );

        if(!boleh) return false;

        if(moda && String(r.moda)!==moda)
            return false;

        if(status && kategori!==status)
            return false;

        if(asal && String(r.id_asal)!==asal)
            return false;

        if(tujuan && String(r.id_tujuan)!==tujuan)
            return false;

        return true;

    });

}
function gsrRuteTerpilih(){

    const value = el('gs-pengajuan').value;

    if(value==='') return null;

    return pengajuan[Number(value)] || null;

}

function gsrBuatSimpul(rows){

    const result = new Map();

    rows.forEach(r=>{

        [

            [r.asal,'keluar'],
            [r.tujuan,'masuk']

        ].forEach(([wilayah,arah])=>{

            const key = String(wilayah.id);

            if(!result.has(key)){

                result.set(key,{

                    ...wilayah,

                    keluar:[],
                    masuk:[],

                    moda:new Set()

                });

            }

            const item = result.get(key);

            item[arah].push(r);

            item.moda.add(Number(r.moda));

        });

    });

    return [...result.values()];

}

/*
 * Garis melengkung hanya untuk membedakan
 * hubungan visual antardaerah.
 *
 * Bukan lintasan kendaraan, kapal, pesawat,
 * maupun jalur kereta api.
 */

function gsrCurvePath(r){

    const [x1,y1] = coord(r.asal);

    const [x2,y2] = coord(r.tujuan);

    const dx = x2-x1;

    const dy = y2-y1;

    const length = Math.hypot(dx,dy);

    if(length<0.001){

        return `M${x1},${y1}m-3,0a3,3 0 1,0 6,0a3,3 0 1,0 -6,0`;

    }

    const offset = Math.min(
        65,
        length*.16
    );

    const modaOffset =

        ((Number(r.moda)||1)-2.5)*2;

    const cx = (x1+x2)/2

        - dy/length*(offset+modaOffset);

    const cy = (y1+y2)/2

        + dx/length*(offset+modaOffset);

    return `M${x1},${y1}Q${cx},${cy} ${x2},${y2}`;

}

function gsrRadius(selected,k){

    const normal = Math.max(
        2,
        5/Math.pow(Math.max(1,k),.3)
    );

    return (selected?Math.max(5,normal):normal)/k;

}

function gsrPilihHubungan(r){

    const index = gsrRouteIndex.get(
        String(r.id_hubungan)
    );

    if(index===undefined) return;

    if(!gsrHubunganAktif().some(item=>

        item.id_hubungan===r.id_hubungan

    )){
        return;
    }

    gsrSelectedRegion = null;

    selectedPoint = null;

    if(modaSebelumSeleksiV16 === null){
    modaSebelumSeleksiV16 = el('gs-moda').value;
}

el('gs-pengajuan').value = String(index);

    /*
     * Gunakan seluruh event handler pengajuan
     * yang sudah dimiliki GS.05 dan GS.07.
     *
     * Cache alternatif, detail card dan
     * rekomendasi tetap mengikuti mekanisme lama.
     */

    el('gs-pengajuan').dispatchEvent(

        new Event('change',{bubbles:true})

    );

}

function gsrDaftarHubungan(rows){

    if(!rows.length){

        return '<p>Tidak ada hubungan sesuai filter.</p>';

    }

    return rows.map(r=>`

        <button

            type="button"

            class="gsr-route-button"

            data-gsr-hubungan="${esc(r.id_hubungan)}"

        >

            <strong>

                ${esc(r.asal.nama)} &rarr;

                ${esc(r.tujuan.nama)}

            </strong>

            <small>

                ${esc(r.laporan)} &middot;

                ${esc(r.nama_moda)}

            </small>

            <small>

                ${esc(gsrStatusLabels[gsrKategori(r)])}

                &middot; ${esc(formatKm(r.jarak))}

            </small>

        </button>

    `).join('');

}

function gsrDetailWilayah(wilayah){

    const detail = el('gs-detail');

    detail.innerHTML = `

        <h3>${esc(wilayah.nama)}</h3>

        <p>${esc(wilayah.provinsi)}</p>

        <div class="gsr-region-summary">

            <div>

                <span>Hubungan keluar</span>

                <strong>${wilayah.keluar.length}</strong>

            </div>

            <div>

                <span>Hubungan masuk</span>

                <strong>${wilayah.masuk.length}</strong>

            </div>

        </div>

        <p><strong>Moda transportasi</strong></p>

        <p>${esc(

            [...wilayah.moda]

                .map(m=>modeNames[m]||'Lainnya')

                .join(', ')

        )}</p>

        <h4>Sebagai daerah asal</h4>

        ${gsrDaftarHubungan(wilayah.keluar)}

        <h4>Sebagai daerah tujuan</h4>

        ${gsrDaftarHubungan(wilayah.masuk)}

        <button

            type="button"

            class="gsr-clear-focus"

            data-gsr-clear

        >

            Tampilkan seluruh hubungan

        </button>

    `;

}

function gsrPilihWilayah(wilayah){

    el('gs-pengajuan').value = '';

    selectedPoint = null;

    gsAnalisisCache = null;

    gsPilihanPasangan = null;

    gsrSelectedRegion = String(wilayah.id);

    bukaCardGeospasial('wilayah');

    el('gs-card-title').textContent =

        'DETAIL SIMPUL KONEKTIVITAS';

    gsrDetailWilayah(wilayah);

    update();

}

function gsrTerkaitWilayah(r){

    if(gsrSelectedRegion===null) return true;

    return String(r.id_asal)===gsrSelectedRegion

        || String(r.id_tujuan)===gsrSelectedRegion;

}

function gsrPerbaruiUkuranSimpul(){

    gsrRegionLayer

        .selectAll('.gsr-region-dot')

        .attr('r',d=>gsrRadius(

            String(d.id)===gsrSelectedRegion,

            currentZoom

        ));

    gsrRegionLayer

        .selectAll('.gsr-region-hit')

        .attr('r',8/currentZoom);

}

function gsrRenderCounter(rows){

    const host=el('gsr-route-counter');

    if(!host) return;

    const total=rows.length;

    const laporan=new Set(
        rows.map(r=>String(r.id))
    ).size;

    const final=rows.filter(
        r=>gsrKategori(r)==='FINAL'
    ).length;

    const review=rows.filter(
        r=>gsrKategori(r)==='SIAP_REVIEW'
    ).length;

    const srt=rows.filter(
        r=>gsrKategori(r)==='MENUNGGU_SRT'
    ).length;

    host.innerHTML=`

        <div class="gsr-counter-grid">

            <div class="gsr-counter-item">
                <span>Hubungan</span>
                <strong>${total}</strong>
            </div>

            <div class="gsr-counter-item">
                <span>Laporan</span>
                <strong>${laporan}</strong>
            </div>

        </div>

        ${gsrBolehPraFinal?`

            <div class="gsr-counter-status">

                <span>Final: ${final}</span>

                <span>Review: ${review}</span>

                <span>SRT: ${srt}</span>

            </div>

        `:''}

    `;

}
function renderHubunganGeospasial(){

    // Sync asynchronously after the existing filter
    // and selection handling has completed.
    gsdRoutingPanel?.sync();
    if(gsSidebar.dataset.gsrFilterReady==='1'){
        gsrSinkronPilihan();
    }

    if(!base) return;

    const rows = gsrHubunganAktif();

    const activeIds = new Set(

        rows.map(r=>String(r.id_hubungan))

    );

    const selectRoute = el('gs-pengajuan');

    /*
     * Pertahankan indeks asli dropdown.
     * Jangan melakukan reindex pengajuan.
     */

    Array.from(selectRoute.options).forEach(option=>{

        if(option.value==='') return;

        const route = pengajuan[Number(option.value)];

        const available = route && activeIds.has(

            String(route.id_hubungan)

        );

        option.hidden = !available;

        option.disabled = !available;

    });

    let selectedRoute = gsrRuteTerpilih();

    if(selectedRoute && !activeIds.has(

        String(selectedRoute.id_hubungan)

    )){

        selectRoute.value = '';

        selectedRoute = null;

        gsAnalisisCache = null;

        gsPilihanPasangan = null;

        tutupCardGeospasial(false);

    }

    const regions = gsrBuatSimpul(rows);

    if(

        gsrSelectedRegion!==null

        && !regions.some(r=>

            String(r.id)===gsrSelectedRegion

        )

    ){

        gsrSelectedRegion = null;

        if(gsCardType==='wilayah'){

            tutupCardGeospasial(false);

        }

    }

    const groups = gsrRelationLayer

        .selectAll('g.gsr-relation-group')

        .data(rows,r=>String(r.id_hubungan))

        .join(enter=>{

            const group = enter.append('g')

                .attr('class','gsr-relation-group')

                .attr('role','button')

                .attr('tabindex',0);

            group.append('path')

                .attr('class','gsr-relation');

            group.append('path')

                .attr('class','gsr-relation-hit');

            group.append('title');

            return group;

        });

    groups

        .attr('aria-label',r=>

            `${r.asal.nama} ke ${r.tujuan.nama}, ${r.nama_moda}, ${gsrStatusLabels[gsrKategori(r)]}`

        )

        .on('click',(event,r)=>{

            event.stopPropagation();

            gsrPilihHubungan(r);

        })

        .on('keydown',(event,r)=>{

            if(event.key==='Enter'||event.key===' '){

                event.preventDefault();

                event.stopPropagation();

                gsrPilihHubungan(r);

            }

        });

    groups.select('.gsr-relation')

        .attr('d',gsrCurvePath)

        .attr('stroke',r=>

            colors[r.moda]||'#64748b'

        )

        .attr('stroke-dasharray',r=>

            gsrStatusDash[gsrKategori(r)]||null

        )

        .classed('is-selected',r=>

            selectedRoute!==null

            && r.id_hubungan===selectedRoute.id_hubungan

        )

        .classed('is-muted',r=>

            selectedRoute!==null

                ? r.id_hubungan!==selectedRoute.id_hubungan

                : !gsrTerkaitWilayah(r)

        );

    groups.select('.gsr-relation-hit')

        .attr('d',gsrCurvePath);

    groups.select('title')

        .text(r=>

            `${r.laporan} | ${r.asal.nama} → ${r.tujuan.nama} | ${r.nama_moda} | ${gsrStatusLabels[gsrKategori(r)]}`

        );

    groups.filter(r=>

        selectedRoute!==null

        && r.id_hubungan===selectedRoute.id_hubungan

    ).raise();

    const nodes = gsrRegionLayer

        .selectAll('g.gsr-region')

        .data(regions,d=>String(d.id))

        .join(enter=>{

            const group = enter.append('g')

                .attr('class','gsr-region')

                .attr('role','button')

                .attr('tabindex',0);

            group.append('circle')

                .attr('class','gsr-region-dot');

            group.append('circle')

                .attr('class','gsr-region-hit');

            group.append('title');

            return group;

        });

    nodes

        .attr('transform',d=>{

            const [x,y]=coord(d);

            return `translate(${x},${y})`;

        })

        .classed('is-selected',d=>

            String(d.id)===gsrSelectedRegion

        )

        .classed('is-muted',d=>{

            if(selectedRoute){

                return ![

                    String(selectedRoute.id_asal),

                    String(selectedRoute.id_tujuan)

                ].includes(String(d.id));

            }

            if(gsrSelectedRegion===null) return false;

            if(String(d.id)===gsrSelectedRegion){

                return false;

            }

            return ![

                ...d.keluar,

                ...d.masuk

            ].some(gsrTerkaitWilayah);

        })

        .attr('aria-label',d=>

            `${d.nama}, ${d.keluar.length} hubungan keluar, ${d.masuk.length} hubungan masuk`

        )

        .on('click',(event,d)=>{

            event.stopPropagation();

            gsrPilihWilayah(d);

        })

        .on('keydown',(event,d)=>{

            if(event.key==='Enter'||event.key===' '){

                event.preventDefault();

                event.stopPropagation();

                gsrPilihWilayah(d);

            }

        });

    nodes.select('.gsr-region-dot')

        .attr('fill',d=>

            d.moda.size===1

                ? colors[[...d.moda][0]]

                : '#183653'

        );

    nodes.select('title')

        .text(d=>

            `${d.nama} | Keluar: ${d.keluar.length} | Masuk: ${d.masuk.length}`

        );

    gsrPerbaruiUkuranSimpul();

    gsrRenderCounter(rows);

}

function gsrSiapkanKontrol(){

    const field = el('gs-pengajuan')

        .closest('.gs-field');

    const counter = document.createElement('div');

    counter.id = 'gsr-route-counter';

    counter.className = 'gsr-route-counter';

    field.before(counter);

    const legendHost =

        document.querySelector('.gs-legend-content')

        || document.querySelector('.gs-legend');

    const legend = document.createElement('div');

    legend.className = 'gsr-status-legend';

    const entries = [

        ['FINAL','none'],

        ...(gsrBolehPraFinal?[

            ['SIAP_REVIEW','6 4'],

            ['MENUNGGU_SRT','2 4']

        ]:[])

    ];

    legend.innerHTML = `

        <strong>Status hubungan pengajuan</strong>

        ${entries.map(([key,dash])=>`

            <div>

                <svg viewBox="0 0 32 10" aria-hidden="true">

                    <path

                        d="M1 5H31"

                        stroke="#475569"

                        stroke-width="2"

                        stroke-dasharray="${dash}"

                    />

                </svg>

                <span>${gsrStatusLabels[key]}</span>

            </div>

        `).join('')}

        <small>

            Warna garis mengikuti moda.

            Garis bukan lintasan transportasi aktual.

        </small>

    `;

    legendHost.prepend(legend);

}

el('gs-detail').addEventListener('click',event=>{

    const routeButton = event.target.closest(

        '[data-gsr-hubungan]'

    );

    if(routeButton){

        const index = gsrRouteIndex.get(

            routeButton.dataset.gsrHubungan

        );

        const route = pengajuan[index];

        if(route) gsrPilihHubungan(route);

        return;

    }

    if(event.target.closest('[data-gsr-clear]')){

        gsrSelectedRegion = null;

        el('gs-pengajuan').value = '';

        tutupCardGeospasial();

    }

});

el('gs-pengajuan').addEventListener('change',()=>{

    gsrSelectedRegion = null;

},true);

el('gs-moda').addEventListener('change',()=>{

    gsrSelectedRegion = null;

},true);

zoom.on(

    'zoom.gsr-connections',

    ()=>gsrPerbaruiUkuranSimpul()

);

gsrSiapkanKontrol();

// END GSR.04 CONNECTION RENDERER

// IAS GSR.04 FIX.03 COMPACT LEGEND

function gsrSiapkanLegendaCompact(){

    const legend = document.querySelector(
        '.gs-legend'
    );

    if(!legend){

        console.warn(
            '[IAS] Legenda tidak ditemukan.'
        );

        return;

    }

    /*
     * Gunakan tombol yang sudah dibuat GS.10.
     * Tidak membuat event toggle kedua.
     */

    const toggle = legend.querySelector(
        'button[aria-expanded]'
    );

    if(!toggle){

        console.warn(
            '[IAS] Toggle legenda GS.10 tidak ditemukan.'
        );

        return;

    }

    if(legend.dataset.gsrCompactReady==='1'){

        return;

    }

    /*
     * Gunakan aria-controls apabila tersedia.
     */

    const bodyId = toggle.getAttribute(
        'aria-controls'
    );

    let content = bodyId

        ? document.getElementById(bodyId)

        : null;

    if(!content || !legend.contains(content)){

        content = legend.querySelector(
            '.gs-legend-content, .gs-legend-body'
        );

    }

    /*
     * Fallback berdasarkan struktur DOM.
     * Tidak membuat atau menggandakan isi legenda.
     */

    if(!content){

        content = toggle.nextElementSibling;

    }

    if(!content || !legend.contains(content)){

        console.warn(
            '[IAS] Konten legenda GS.10 tidak ditemukan.'
        );

        return;

    }

    legend.dataset.gsrCompactReady = '1';

    toggle.classList.add(
        'gsr-legend-button'
    );

    content.classList.add(
        'gsr-legend-body'
    );

    /*
     * Ubah tampilan tombol saja.
     * Event listener asli tetap dipertahankan.
     */

    toggle.innerHTML = `

        <span>Legenda peta</span>

        <svg

            class="gsr-legend-chevron"

            viewBox="0 0 24 24"

            aria-hidden="true"

        >

            <path d="m6 9 6 6 6-6"/>

        </svg>

    `;

    function sinkronLegendaCompact(){

        const collapsed = toggle.getAttribute(

            'aria-expanded'

        ) !== 'true';

        legend.classList.toggle(

            'gsr-legend-small',

            collapsed

        );

        if(

            typeof jadwalkanCardGeospasial

                === 'function'

        ){

            jadwalkanCardGeospasial();

        }

    }

    /*
     * Default tertutup menggunakan handler GS.10.
     */

    if(

        toggle.getAttribute('aria-expanded')

            === 'true'

    ){

        toggle.click();

    }

    sinkronLegendaCompact();

    /*
     * Ikuti perubahan state toggle asli.
     * Observer hanya mengatur tampilan compact.
     */

    const observer = new MutationObserver(

        sinkronLegendaCompact

    );

    observer.observe(toggle,{

        attributes: true,

        attributeFilter: ['aria-expanded']

    });

}

gsrSiapkanLegendaCompact();

// END GSR.04 FIX.03 COMPACT LEGEND

// IAS GSR.05 FILTER INTEGRATION

const gsrFilterIds = [
    'gsr-filter-status',
    'gsr-filter-asal',
    'gsr-filter-tujuan'
];

function gsrNormalisasi(value){

    return String(value ?? '')
        .trim()
        .toLocaleLowerCase('id');

}

function gsrIsiPilihan(select,entries,placeholder){

    const previous = select.value;

    select.replaceChildren(
        new Option(placeholder,'')
    );

    entries.forEach(([id,label])=>{

        select.add(
            new Option(label,String(id))
        );

    });

    if(Array.from(select.options).some(
        option=>option.value===previous
    )){
        select.value=previous;
    }else{
        select.value='';
    }

}

function gsrPilihanUnik(entries){

    const result = new Map();

    entries.forEach(([id,label])=>{

        if(id===null || id===undefined)
            return;

        const key = String(id);

        if(key!=='' && label){

            if(!result.has(key)){
                result.set(key,String(label));
            }

        }

    });

    return [...result.entries()].sort(
        (a,b)=>a[1].localeCompare(
            b[1],'id',{numeric:true}
        )
    );

}

function gsrRowsUntukPilihan(){

    const moda = el('gs-moda').value;

    const status =
        el('gsr-filter-status')?.value || '';

    return pengajuan.filter(r=>

        (!moda || String(r.moda)===moda)

        &&

        (!status || r.kategori_geospasial===status)

        &&

        (
            r.kategori_geospasial==='FINAL'
            ||
            (
                gsrBolehPraFinal &&
                ['SIAP_REVIEW','MENUNGGU_SRT']
                    .includes(r.kategori_geospasial)
            )
        )

    );

}

function gsrSinkronPilihan(){

    const rows=gsrRowsUntukPilihan();

    const asal=el('gsr-filter-asal');

    const tujuan=el('gsr-filter-tujuan');

    gsrIsiPilihan(
        asal,
        gsrPilihanUnik(
            rows.map(r=>[
                r.id_asal,
                r.asal.nama
            ])
        ),
        'Semua daerah asal'
    );

    const rowsAsal=rows.filter(r=>

        !asal.value ||

        String(r.id_asal)===asal.value

    );

    gsrIsiPilihan(
        tujuan,
        gsrPilihanUnik(
            rowsAsal.map(r=>[
                r.id_tujuan,
                r.tujuan.nama
            ])
        ),
        'Semua daerah tujuan'
    );

}
function gsrBuatFilter(id,label){

    const field = document.createElement('div');

    field.className='gs-field';

    const title=document.createElement('label');

    title.htmlFor=id;

    title.textContent=label;

    const select=document.createElement('select');

    select.id=id;

    field.append(title,select);

    return field;

}

function gsrBuatBagianReferensi(title,nodes){

    const valid=nodes.filter(Boolean);

    if(!valid.length) return null;

    const group=document.createElement('details');

    group.className='gsr-reference-details';

    const summary=document.createElement('summary');

    summary.textContent=title;

    const arrow=document.createElementNS(
        'http://www.w3.org/2000/svg',
        'svg'
    );

    arrow.setAttribute('viewBox','0 0 24 24');
    arrow.setAttribute('aria-hidden','true');

    const path=document.createElementNS(
        'http://www.w3.org/2000/svg',
        'path'
    );

    path.setAttribute('d','m6 9 6 6 6-6');

    arrow.appendChild(path);

    summary.appendChild(arrow);

    const body=document.createElement('div');

    body.className='gsr-reference-body';

    valid.forEach(node=>body.appendChild(node));

    group.append(summary,body);

    group.open=false;

    return group;

}

function gsrSiapkanFilterTerpadu(){

    const sidebar=gsSidebar;

    if(sidebar.dataset.gsrFilterReady==='1')
        return;

    const modaField=el('gs-moda')
        .closest('.gs-field');

    const routeField=el('gs-pengajuan')
        .closest('.gs-field');

    const counter=el('gsr-route-counter');

    if(!modaField || !routeField || !counter){

        console.error(
            '[IAS] Kontrol utama GSR.05 tidak lengkap.'
        );

        return;

    }

    const panel=document.createElement('div');

    panel.className='gsr-filter-panel';

    const heading=document.createElement('div');

    heading.className='gsr-filter-heading';

    heading.textContent='Filter hubungan pengajuan';

    panel.append(counter,heading);

    const statusField=gsrBuatFilter(
        'gsr-filter-status',
        'Status pengajuan'
    );

    panel.appendChild(statusField);

    gsrIsiPilihan(
        statusField.querySelector('select'),

        [
            ['FINAL','Verifikasi Final'],

            ...(gsrBolehPraFinal ? [

                ['SIAP_REVIEW','Siap/Sedang Ditinjau'],

                ['MENUNGGU_SRT','Menunggu SRT']

            ] : [])

        ],

        'Semua status'
    );

    statusField.hidden=!gsrBolehPraFinal;

    panel.appendChild(modaField);

    [
        ['gsr-filter-asal','Daerah asal'],
        ['gsr-filter-tujuan','Daerah tujuan']
    ].forEach(([id,label])=>

        panel.appendChild(
            gsrBuatFilter(id,label)
        )

    );

    const routeHeading=document.createElement('div');

    routeHeading.className='gsr-filter-heading';

    routeHeading.textContent='Analisis fasilitas';

    panel.append(routeHeading,routeField);

    const hint=document.createElement('p');

    hint.className='gsr-filter-description';

    hint.textContent=
        'Pilih hubungan atau klik garis pada peta untuk melihat kandidat fasilitas asal dan tujuan.';

    panel.appendChild(hint);

    // Pindahkan kontrol yang sudah ada,
    // bukan membuat salinan ID atau event handler.

    const searchHeading=bagianSidebarGeospasial(
        'Pencarian fasilitas'
    );

    const statsHeading=bagianSidebarGeospasial(
        'Ringkasan fasilitas'
    );

    const searchWrap=sidebar.querySelector(
        '.gs-search-wrap'
    );

    const liveStats=sidebar.querySelector(
        '.gs-live-stats'
    );

    const searchGroup=gsrBuatBagianReferensi(
        'Pencarian fasilitas',
        [searchWrap]
    );

    const statsGroup=gsrBuatBagianReferensi(
        'Statistik fasilitas',
        [liveStats]
    );

    if(searchGroup) searchHeading?.remove();

    if(statsGroup) statsHeading?.remove();

    const filterGroup=gsFinalAccordion.get('filter');

    if(filterGroup){

        const label=filterGroup.querySelector(
            '.gs-accordion-name'
        );

        if(label){
            label.textContent='Sumber data fasilitas';
        }

        filterGroup.open=false;

    }

    const analysisGroup=gsFinalAccordion.get(
        'konektivitas'
    );

    if(analysisGroup){

        analysisGroup.open=false;

        const label=analysisGroup.querySelector(
            '.gs-accordion-name'
        );

        if(label){
            label.textContent='Panduan analisis';
        }

    }

    // Tempatkan filter sebelum bagian statistik
    // dan eksplorasi fasilitas lama.

    const anchor=[...sidebar.children].find(node=>

        node.matches(
            '.gs-accordion,.gs-live-details,.gs-summary'
        )

        ||

        node.id==='gs-summary'

    );

    if(anchor){

        sidebar.insertBefore(panel,anchor);

    }else{

        sidebar.appendChild(panel);

    }

    [
        searchGroup,
        statsGroup,
        filterGroup,
        gsFinalAccordion.get('layer'),
        gsFinalAccordion.get('gap'),
        analysisGroup

    ].filter(Boolean).forEach(group=>{

        group.open=false;

        sidebar.appendChild(group);

    });

    gsrSinkronPilihan();

    gsrFilterIds.forEach(id=>{

        el(id).addEventListener('change',()=>{

            gsrSinkronPilihan();

            gsrSelectedRegion=null;

            selectedPoint=null;

            el('gs-pengajuan').value='';

            gsAnalisisCache=null;

            gsPilihanPasangan=null;

            tutupCardGeospasial(false);

            update();

        });

    });

    // Sinkronisasi pilihan sebelum handler moda
    // lama menjalankan update().

    el('gs-moda').addEventListener(
        'change',
        gsrSinkronPilihan,
        true
    );

    sidebar.dataset.gsrFilterReady='1';

}

function gsrResetFilterTerpadu(){

    gsrFilterIds.forEach(id=>{

        const field=el(id);

        if(field) field.value='';

    });

}

gsrSiapkanFilterTerpadu();

// END GSR.05 FILTER INTEGRATION

// IAS GSR.05B SIDEBAR CONSOLIDATION

function gsrSinkronRadiusCompact(){

    const radius=radiusGapAktif();

    document.querySelectorAll(

        '[data-gsr-radius]'

    ).forEach(button=>{

        const active=

            Number(button.dataset.gsrRadius)===radius;

        button.classList.toggle(
            'is-active',
            active
        );

        button.setAttribute(
            'aria-pressed',
            String(active)
        );

    });

}

function gsrSiapkanSidebarCompact(){

    const sidebar=gsSidebar;

    const panel=sidebar.querySelector(
        '.gsr-filter-panel'
    );

    const radiusSelect=el('gs-gap-radius');

    const routeField=el('gs-pengajuan')
        .closest('.gs-field');

    if(!panel || !radiusSelect || !routeField){

        throw new Error(
            '[IAS] Kontrol utama GSR.05.B tidak lengkap.'
        );

    }

    if(sidebar.dataset.gsrCompactSidebar==='1')
        return;

    // Nama moda saja, bukan jenis fasilitas.

    const labels={
        1:'Darat',
        2:'Laut',
        3:'Udara',
        4:'Kereta Api'
    };

    Array.from(el('gs-moda').options)
        .forEach(option=>{

            if(labels[option.value]){

                option.textContent=
                    labels[option.value];

            }

        });

    // Kontrol radius utama menggunakan select lama
    // sebagai satu-satunya sumber nilai radius.

    const radiusPanel=document.createElement('div');

    radiusPanel.className='gsr-radius-panel';

    radiusPanel.innerHTML=`

        <label>Radius akses geografis (km)</label>

        <div
            class="gsr-radius-options"
            role="group"
            aria-label="Radius akses geografis"
        >

            ${[25,50,100,150,200].map(radius=>`

                <button

                    type="button"

                    data-gsr-radius="${radius}"

                    aria-pressed="false"

                >${radius}</button>

            `).join('')}

        </div>

        <p class="gsr-radius-hint">

            Jarak geografis menuju jaringan jalan atau fasilitas sesuai moda, bukan jarak perjalanan aktual.

        </p>

    `;

    routeField.after(radiusPanel);

    radiusPanel.addEventListener('click',event=>{

        const button=event.target.closest(

            '[data-gsr-radius]'

        );

        if(!button) return;

        radiusSelect.value=

            button.dataset.gsrRadius;

        radiusSelect.dispatchEvent(

            new Event('change',{bubbles:true})

        );

        gsrSinkronRadiusCompact();

    });

    radiusSelect.addEventListener(

        'change',

        gsrSinkronRadiusCompact

    );

    // Sembunyikan kontrol radius lama.
    // Jangan menghapus ID atau event handler.

    const oldField=radiusSelect.closest(
        '.gs-field'
    );

    if(oldField){

        const controls=oldField.querySelectorAll(
            'input,select,button'
        );

        if(
            controls.length===1
            && controls[0]===radiusSelect
        ){

            oldField.hidden=true;

        }else{

            radiusSelect.hidden=true;

            sidebar.querySelectorAll(
                'label[for="gs-gap-radius"]'
            ).forEach(label=>{

                label.hidden=true;

            });

        }

    }else{

        radiusSelect.hidden=true;

        sidebar.querySelectorAll(
            'label[for="gs-gap-radius"]'
        ).forEach(label=>{

            label.hidden=true;

        });

    }

    // Ringkas deskripsi halaman.

    const description=[...sidebar.querySelectorAll('p')]
        .find(p=>p.textContent.includes(
            'Analisis hubungan wilayah dan kandidat fasilitas'
        ));

    if(description){

        description.textContent=
            'Analisis kebutuhan dan akses fasilitas transportasi.';

        description.style.fontSize='10px';

        description.style.margin='3px 0 7px';

    }

    // Kelompokkan menu eksplorasi yang sudah ada.
    // Elemen asli dipindah, bukan diduplikasi.

    const references=[

        ...sidebar.querySelectorAll(
            'details.gsr-reference-details'
        )

    ];

    const search=references.find(group=>

        group.querySelector('summary')
            ?.textContent.includes('Pencarian fasilitas')

    );

    const stats=references.find(group=>

        group.querySelector('summary')
            ?.textContent.includes('Statistik fasilitas')

    );

    const sourceGroup=gsFinalAccordion.get('filter');

    const valid=[search,stats,sourceGroup]
        .filter(Boolean);

    if(valid.length){

        const exploration=gsrBuatBagianReferensi(

            'Eksplorasi fasilitas',

            valid

        );

        if(exploration){

            sidebar.appendChild(exploration);

        }

    }

    const layers=gsFinalAccordion.get('layer');

    const gap=gsFinalAccordion.get('gap');

    const guide=gsFinalAccordion.get('konektivitas');

    [gap,layers,guide].filter(Boolean)
        .forEach(group=>{

            group.open=false;

            sidebar.appendChild(group);

        });

    // Reset dekat filter utama.
    // Menggunakan fungsi reset lama yang sudah ada.

    const reset=document.createElement('button');

    reset.type='button';

    reset.className='gsr-compact-reset';

    reset.innerHTML=`

        <svg viewBox="0 0 24 24" aria-hidden="true">

            <path d="M3 12a9 9 0 1 1 3 6.7"/>

            <path d="M3 4v8h8"/>

        </svg>

        <span>Reset filter</span>

    `;

    reset.addEventListener('click',()=>{

        resetGeospasialFinal();

        gsrSinkronRadiusCompact();

    });

    panel.appendChild(reset);

    sidebar.dataset.gsrCompactSidebar='1';

    gsrSinkronRadiusCompact();

}

gsrSiapkanSidebarCompact();

// END GSR.05B SIDEBAR CONSOLIDATION

// IAS GSR.06 RADIUS RESULT

function gsrStatusAkses(status){

    const values={

        DALAM_RADIUS:{
            label:'Dalam radius',
            className:'is-inside'
        },

        DI_LUAR_RADIUS:{
            label:'Di luar radius',
            className:'is-outside'
        },

        DATA_BELUM_MEMADAI:{
            label:'Data belum memadai',
            className:'is-unknown'
        }

    };

    return values[status] ||

        values.DATA_BELUM_MEMADAI;

}

function gsrRingkasanAkses(
    label,
    wilayah,
    status,
    jumlah,
    nearest,
    candidates
){

    const info=gsrStatusAkses(status);

    const daftar=candidates.map(item=>`

        <li>

            ${esc(item.f.nama)}

            &middot; ${esc(formatKm(item.jarak))}

        </li>

    `).join('');

    return `

        <div class="gsr-access-result">

            <strong>

                ${esc(label)}: ${esc(wilayah.nama)}

            </strong>

            <span class="gsr-access-status ${info.className}">

                ${info.label}

            </span>

            <div class="gsr-access-note">

                ${jumlah} kandidat dalam radius

            </div>

            ${nearest?`

                <div class="gsr-access-name">

                    ${esc(nearest.f.nama)}

                </div>

                <div class="gsr-access-note">

                    Fasilitas terdekat:

                    ${esc(formatKm(nearest.jarak))}

                </div>

                <div class="gsr-access-note">

                    ${esc(nearest.f.kab_kota || '-')}

                    &middot;

                    ${esc(nearest.f.sumber || '-')}

                </div>

            `:`

                <div class="gsr-access-note">

                    Belum ditemukan kandidat fasilitas

                    yang memenuhi kriteria seleksi.

                </div>

            `}

            ${candidates.length?`

                <details>

                    <summary>

                        Kandidat terdekat

                        (${candidates.length})

                    </summary>

                    <ul>${daftar}</ul>

                </details>

            `:''}

        </div>

    `;

}


// IAS GSR.08 COMPACT DETAIL CARD

function gsrKomoditasDetail(rows){

    const result=new Map();

    (Array.isArray(rows)?rows:[]).forEach((k,i)=>{

        if(!k) return;

        const nama=String(k.nama??'').trim();

        if(!nama) return;

        // ID entri merupakan identitas data.
        // Jangan menjumlahkan komoditas lintas moda.

        const key=k.id_entri==null

            ? 'index:'+i

            : String(k.id_entri);

        if(result.has(key)) return;

        const value=k.jumlah;

        const jumlah=

            value!==null &&

            value!==undefined &&

            String(value).trim()!=='' &&

            Number.isFinite(Number(value))

                ? Number(value)

                : null;

        result.set(key,{

            nama,

            jumlah,

            satuan:String(k.satuan??'').trim(),

            sektor:String(k.sektor??'').trim()

        });

    });

    return [...result.values()];

}

function gsrFormatJumlahKomoditas(k){

    if(k.jumlah===null){

        return 'Jumlah belum diketahui';

    }

    const value=new Intl.NumberFormat(

        'id-ID',

        {maximumFractionDigits:8}

    ).format(k.jumlah);

    return value+' '+(

        k.satuan || '(satuan belum diketahui)'

    );

}


function gsrCardFold(key,title,content){

    return `

        <details
            class="gsr-card-fold"
            data-gsr-fold="${esc(key)}"
        >

            <summary>

                ${esc(title)}

                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="m6 9 6 6 6-6"/>
                </svg>

            </summary>

            <div class="gsr-card-fold-body">

                ${content}

            </div>

        </details>

    `;

}

function gsrCardFasilitas(
    label,
    facility,
    distance,
    status,
    count,
    isPair
){

    const info=gsrStatusAkses(status);

    return `

        <div class="gsr-card-facility">

            <div class="gsr-card-facility-label">

                ${esc(label)}

                ${!isPair?' · Referensi terdekat':''}

            </div>

            <div class="gsr-card-facility-name">

                ${esc(facility?.nama ||
                    'Kandidat belum tersedia')}

            </div>

            <div class="gsr-card-facility-meta">

                <span class="gsr-access-status ${info.className}">

                    ${info.label}

                </span>

                <strong>

                    ${distance==null
                        ? '-'
                        : esc(formatKm(distance))}

                </strong>

            </div>

            <div class="gsr-card-source">

                ${count} kandidat dalam radius

                ${facility?`

                    <br>

                    ${esc(facility.kab_kota || '-')}

                    &middot;

                    ${esc(facility.sumber || '-')}

                `:''}

            </div>

        </div>

    `;

}

function gsrRenderHasilRadius(){

    const roadRoute=gsdSelectedRoadRoute();

    if(roadRoute){

        gsdRenderAccessCard(roadRoute);

        return;

    }


    const detail=el('gs-detail');

    if(!detail) return;

    const r=gsrRuteTerpilih();

    if(!r) return;

    if(gsCardType!=='rekomendasi') return;

    if(gsDetailHost.hidden) return;

    if(!gsrHubunganAktif().some(item=>

        String(item.id_hubungan)===

        String(r.id_hubungan)

    )) return;

    const hasil=ambilAnalisisGeospasial(r);

    const pair=pilihPasanganAnalisis(

        hasil,

        gsPilihanPasangan?.asal,

        gsPilihanPasangan?.tujuan

    );

    const komoditas=gsrKomoditasDetail(

        r.komoditas

    );

    const kategori=gsrKategori(r);

    const statusClass={

        FINAL:'is-final',

        SIAP_REVIEW:'is-review',

        MENUNGGU_SRT:'is-srt'

    }[kategori] || '';

    const key=JSON.stringify([

        String(r.id_hubungan),

        hasil.radius

    ]);

    if(gsrRenderHasilRadius.key!==key){

        gsrRenderHasilRadius.key=key;

        gsrRenderHasilRadius.opened=new Set();

    }

    const opened=gsrRenderHasilRadius.opened;

    const existing=detail.querySelector(

        '.gsr-compact-detail'

    );

    if(existing){

        existing.querySelectorAll(

            'details[data-gsr-fold]'

        ).forEach(node=>{

            if(node.open){

                opened.add(node.dataset.gsrFold);

            }else{

                opened.delete(node.dataset.gsrFold);

            }

        });

    }

    const commodityHtml=komoditas.length

        ? komoditas.map(k=>`

            <div class="gsr-card-commodity">

                <div>

                    <strong>${esc(k.nama)}</strong>

                    ${k.sektor?`

                        <small>${esc(k.sektor)}</small>

                    `:''}

                </div>

                <div class="gsr-card-commodity-value">

                    ${esc(gsrFormatJumlahKomoditas(k))}

                </div>

            </div>

        `).join('')

        : '<p>Data komoditas belum tersedia.</p>';

    let alternativeHtml;

    if(pair){

        alternativeHtml=`

            <strong>Fasilitas asal</strong>

            ${opsiAnalisisGeospasial(

                hasil.asal,

                'asal',

                pair

            )}

            <strong>Fasilitas tujuan</strong>

            ${opsiAnalisisGeospasial(

                hasil.tujuan,

                'tujuan',

                pair

            )}

            <button

                type="button"

                class="gsr-card-reset-pair"

                data-gs-nearest-reset

            >

                Kembali ke pasangan terdekat

            </button>

        `;

    }else{

        const list=items=>items.length

            ? '<ul>'+items.map(item=>`

                <li>

                    ${esc(item.f.nama)}

                    &middot;

                    ${esc(formatKm(item.jarak))}

                </li>

            `).join('')+'</ul>'

            : '<p>Tidak ada kandidat dalam radius.</p>';

        alternativeHtml=`

            <strong>Fasilitas asal</strong>

            ${list(hasil.asal)}

            <strong>Fasilitas tujuan</strong>

            ${list(hasil.tujuan)}

            <p>Pasangan fasilitas belum tersedia.</p>

        `;

    }

    const nearestA=hasil.terdekatAsal;

    const nearestB=hasil.terdekatTujuan;

    let warning='';

    if(!pair){

        warning=`

            <div class="gsr-card-note">

                ${hasil.statusPasangan===

                    'PASANGAN_BERBEDA_TIDAK_TERSEDIA'

                    ? 'Belum tersedia dua fasilitas berbeda untuk dipasangkan.'

                    : 'Belum tersedia pasangan fasilitas dalam radius aktif.'}

                Fasilitas di luar radius hanya

                ditampilkan sebagai referensi.

            </div>

        `;

    }

    const technicalHtml=`

        <ul>

            <li>

                Konfirmasi fasilitas masih aktif

                dan memiliki layanan yang sesuai.

            </li>

            <li>

                Periksa kapasitas angkutan serta

                penanganan jenis komoditas.

            </li>

            <li>

                Periksa jaringan dan akses perjalanan

                aktual dari wilayah ke fasilitas.

            </li>

            <li>

                Pastikan tersedia layanan pengangkutan

                antarfasilitas yang dipilih.

            </li>

            ${kategori!=='FINAL'?`

                <li>

                    Analisis pra-final merupakan

                    bahan pertimbangan Intram,

                    bukan persetujuan resmi.

                </li>

            `:''}

        </ul>

    `;

    detail.innerHTML=`

        <div class="gsr-compact-detail">

            <div class="gsr-card-meta">

                <span class="gsr-card-report">

                    ${esc(r.laporan)}

                </span>

                <span class="gsr-card-status ${statusClass}">

                    ${esc(gsrStatusLabels[kategori] || '-')}

                </span>

            </div>

            <h3>Analisis Fasilitas Transportasi</h3>

            <div class="gsr-card-route">

                ${['asal','tujuan'].map(arah=>`

                    <div class="gsr-card-route-node">

                        <svg viewBox="0 0 24 24" aria-hidden="true">

                            <path d="M20 10c0 5-8 11-8 11S4 15 4 10a8 8 0 1 1 16 0z"/>

                            <circle cx="12" cy="10" r="2.5"/>

                        </svg>

                        <div>

                            <small>

                                ${arah==='asal'?'Asal':'Tujuan'}

                            </small>

                            <strong>

                                ${esc(r[arah].nama)}

                            </strong>

                        </div>

                    </div>

                `).join('')}

            </div>

            <div class="gsr-card-tags">

                <span class="gsr-card-tag">

                    ${esc(r.nama_moda ||

                        modeNames[r.moda] || '-')}

                </span>

                <span class="gsr-card-tag">

                    Radius ${hasil.radius} km

                </span>

                <span class="gsr-card-tag">

                    Antarwilayah:

                    ${esc(formatKm(r.jarak))}

                </span>

            </div>

            <div class="gsr-card-heading">

                ${pair

                    ? 'Pasangan kandidat fasilitas'

                    : 'Referensi fasilitas terdekat'}

            </div>

            <div class="gsr-card-facilities">

                ${gsrCardFasilitas(

                    'Fasilitas asal',

                    pair?.a || nearestA?.f,

                    pair?.da ?? nearestA?.jarak,

                    hasil.statusAsal,

                    hasil.jumlahDalamAsal,

                    Boolean(pair)

                )}

                ${gsrCardFasilitas(

                    'Fasilitas tujuan',

                    pair?.b || nearestB?.f,

                    pair?.db ?? nearestB?.jarak,

                    hasil.statusTujuan,

                    hasil.jumlahDalamTujuan,

                    Boolean(pair)

                )}

            </div>

            ${pair?`

                <div class="gsr-card-distance">

                    <span>Total jarak akses</span>

                    <strong>

                        ${esc(formatKm(pair.da+pair.db))}

                    </strong>

                </div>

            `:''}

            ${warning}

            ${gsrCardFold(

                'komoditas',

                'Komoditas ('+komoditas.length+')',

                commodityHtml

            )}

            ${gsrCardFold(

                'alternatif',

                'Alternatif fasilitas',

                alternativeHtml

            )}

            ${gsrCardFold(

                'teknis',

                'Pertimbangan teknis',

                technicalHtml

            )}

            <div class="gsr-card-disclaimer">

                Jarak akses adalah jarak geografis

                garis lurus. Rekomendasi bukan

                penetapan fasilitas resmi, bukti

                kapasitas, atau jaminan layanan.

            </div>

        </div>

    `;

    detail.querySelectorAll(

        'details[data-gsr-fold]'

    ).forEach(node=>{

        node.open=opened.has(node.dataset.gsrFold);

        node.addEventListener('toggle',()=>{

            if(!node.isConnected) return;

            if(node.open){

                opened.add(node.dataset.gsrFold);

            }else{

                opened.delete(node.dataset.gsrFold);

            }

            jadwalkanCardGeospasial();

        });

    });

    jadwalkanCardGeospasial();

}

// END GSR.08 COMPACT DETAIL CARD

function gsrJadwalkanHasilRadius(){

    requestAnimationFrame(

        gsrRenderHasilRadius

    );

}

// Perubahan radius menghitung ulang
// rekomendasi yang sedang aktif.

el('gs-gap-radius').addEventListener(

    'change',

    ()=>{

        gsAnalisisCache=null;

        gsPilihanPasangan=null;

        const r=gsrRuteTerpilih();

        if(!r) return;

        if(!base) return;

        selectedPoint=null;

        bukaCardGeospasial('rekomendasi');

        update();

        gsrJadwalkanHasilRadius();

    }

);

// Perubahan hubungan melalui dropdown
// maupun garis pada peta.

el('gs-pengajuan').addEventListener(

    'change',

    gsrJadwalkanHasilRadius

);

// Sinkronisasi setelah memilih alternatif.

el('gs-detail').addEventListener(

    'change',

    event=>{

        if(event.target.matches(

            'input[data-gs-nearest]'

        )){

            gsrJadwalkanHasilRadius();

        }

    }

);

// END GSR.06 RADIUS RESULT

// IAS GSR.07 GEOGRAPHIC RADIUS

function gsrRadiusDerajat(km){

    const allowed=[25,50,100,150,200];

    const value=Number(km);

    const radius=allowed.includes(value)

        ? value

        : 50;

    return radius / 6371.0088 * 180 / Math.PI;

}

function gsrKoordinatRadiusValid(point){

    if(!point) return false;

    if(

        point.lat===null ||

        point.lon===null ||

        point.lat===undefined ||

        point.lon===undefined ||

        String(point.lat).trim()==='' ||

        String(point.lon).trim()===''

    ){

        return false;

    }

    const latitude=Number(point.lat);

    const longitude=Number(point.lon);

    return Number.isFinite(latitude)

        && Number.isFinite(longitude)

        && Math.abs(latitude)<=90

        && Math.abs(longitude)<=180;

}

function gsrDataRadiusWilayah(route,hasil){

    if(!route || !hasil) return [];

    const items=[

        {

            key:'asal',

            label:'Asal',

            point:route.asal,

            status:hasil.statusAsal,

            radius:hasil.radius

        },

        {

            key:'tujuan',

            label:'Tujuan',

            point:route.tujuan,

            status:hasil.statusTujuan,

            radius:hasil.radius

        }

    ];

    return items.filter(

        item=>gsrKoordinatRadiusValid(item.point)

    );

}

function gsrWarnaRadius(status){

    if(status==='DALAM_RADIUS'){

        return '#087f83';

    }

    if(status==='DI_LUAR_RADIUS'){

        return '#c2410c';

    }

    return '#64748b';

}


/*
 * Radius berada di bawah layer hubungan.
 *
 * Layer terpisah dari marker fasilitas,
 * rekomendasi dan analisis kesenjangan.
 */

const gsrRadiusLayer=root.insert(

    'g',

    ()=>gsrRelationLayer.node()

);

gsrRadiusLayer

    .attr('class','gsr-radius-layer')

    .attr('aria-hidden','true');

function gsrGeometriRadius(item){

    return d3.geoCircle()

        .center([

            Number(item.point.lon),

            Number(item.point.lat)

        ])

        .radius(

            gsrRadiusDerajat(item.radius)

        )

        .precision(3)();

}

function gsrPerbaruiLabelRadius(){

    const k=Math.max(

        1,

        Number(currentZoom)||1

    );

    gsrRadiusLayer

        .selectAll('text.gsr-radius-map-label')

        .style('font-size',(10/k)+'px')

        .style('stroke-width',(3/k)+'px')

        .attr('dy',(-8/k));

}

function gsrRenderRadiusGeografis(){

    if(!base) return;

    const route=gsrRuteTerpilih();

    const hasil=route

        ? Number(route.moda)===1

            ? {

                radius:radiusGapAktif(),

                statusAsal:

                    gsdAccessForRoute(route)?.asal?.status ||

                    'DATA_BELUM_MEMADAI',

                statusTujuan:

                    gsdAccessForRoute(route)?.tujuan?.status ||

                    'DATA_BELUM_MEMADAI'

            }

            : ambilAnalisisGeospasial(route)

        : null;

    const rows=gsrDataRadiusWilayah(

        route,

        hasil

    );

    // Apabila asal dan tujuan berada pada
    // koordinat yang sama, hanya satu label.
    // Geometri cakupan tidak perlu digandakan.

    const unique=new Map();

    rows.forEach(item=>{

        const key=[

            Number(item.point.lat),

            Number(item.point.lon)

        ].join(':');

        if(!unique.has(key)){

            unique.set(key,{...item});

            return;

        }

        const previous=unique.get(key);

        previous.label='Asal/Tujuan';

    });

    const data=[...unique.values()];

    gsrRadiusLayer

        .selectAll('path.gsr-geographic-radius')

        .data(data,d=>d.key)

        .join('path')

        .attr(

            'class',

            'gsr-geographic-radius'

        )

        .attr(

            'd',

            d=>path(gsrGeometriRadius(d))

        )

        .attr(

            'fill',

            d=>gsrWarnaRadius(d.status)

        )

        .attr(

            'stroke',

            d=>gsrWarnaRadius(d.status)

        );

    // Label ditempatkan pada sisi utara
    // radius menggunakan koordinat geografis.

    gsrRadiusLayer

        .selectAll('text.gsr-radius-map-label')

        .data(data,d=>d.key)

        .join('text')

        .attr(

            'class',

            'gsr-radius-map-label'

        )

        .attr('x',d=>{

            return projection([

                Number(d.point.lon),

                Math.min(

                    89.9,

                    Number(d.point.lat)

                    + gsrRadiusDerajat(d.radius)

                )

            ])[0];

        })

        .attr('y',d=>{

            return projection([

                Number(d.point.lon),

                Math.min(

                    89.9,

                    Number(d.point.lat)

                    + gsrRadiusDerajat(d.radius)

                )

            ])[1];

        })

        .attr(

            'fill',

            d=>gsrWarnaRadius(d.status)

        )

        .text(

            d=>`${d.label} · ${d.radius} km`

        );

    gsrPerbaruiLabelRadius();

    const caption=el('gsr-radius-map-caption');

    if(caption){

        caption.hidden=!data.length;

    }

}

function gsrSiapkanLegendaRadius(){

    const legend=document.querySelector(

        '.gs-legend .gsr-legend-body'

    );

    if(!legend) return;

    if(el('gsr-radius-map-caption')) return;

    const caption=document.createElement('div');

    caption.id='gsr-radius-map-caption';

    caption.className='gsr-radius-map-caption';

    caption.hidden=true;

    caption.innerHTML=`

        <svg viewBox="0 0 24 24" aria-hidden="true">

            <circle

                cx="12"

                cy="12"

                r="9"

                fill="#087f8317"

                stroke="#087f83"

                stroke-width="1.4"

                stroke-dasharray="3 2"

            />

            <circle

                cx="12"

                cy="12"

                r="2"

                fill="#087f83"

            />

        </svg>

        <span>

            Radius geografis wilayah terpilih.

            Hijau kebiruan: dalam radius.

            Jingga: di luar radius.

            Abu-abu: data belum memadai.

        </span>

    `;

    legend.appendChild(caption);

}

zoom.on(

    'zoom.gsr-geographic-radius',

    gsrPerbaruiLabelRadius

);

gsrSiapkanLegendaRadius();

/* IAS SIDEBAR LAYER V2 */

const layerContainer = el('gs-layers');
const facilityToggle = layerContainer.querySelector(
    '[data-layer="fasilitas"]'
);
const facilityLabel = facilityToggle.closest('label');
const railToggle = el('gs-show-rail');
const railLabel = railToggle.closest('label');

const relationLabel = document.createElement('label');
relationLabel.className = 'gs-layer';
relationLabel.innerHTML = `
    <input type="checkbox" id="gs-show-relations" checked>
    <span>
        <strong>Hubungan konektivitas Pemda</strong>
        <small>Garis hubungan asal dan tujuan pengajuan</small>
    </span>
`;

layerContainer.prepend(relationLabel);

const relationToggle = el('gs-show-relations');

function sinkronLapisanPetaV2(){

    const moda = el('gs-moda').value;

    const names = {
        '1':'Terminal',
        '2':'Pelabuhan',
        '3':'Bandara',
        '4':'Stasiun kereta api'
    };

    facilityLabel.querySelector('strong').textContent =
        names[moda] || 'Fasilitas transportasi';

    facilityLabel.querySelector('small').textContent =
        'Tampilkan fasilitas sesuai filter aktif';

    const railAllowed = moda === '' || moda === '4';

    railLabel.hidden = !railAllowed;

    if(!railAllowed){
        railToggle.checked = false;
        relLayer.selectAll('path').remove();
    }

    const visible = relationToggle.checked;

    gsrRelationLayer.attr(
        'display', visible ? null : 'none'
    );

    gsrRegionLayer.attr(
        'display', visible ? null : 'none'
    );
}

relationToggle.addEventListener(
    'change',
    sinkronLapisanPetaV2
);

el('gs-moda').addEventListener(
    'change',
    sinkronLapisanPetaV2,
    true
);

document.addEventListener('click', event => {
    if(event.target.closest('#gs-reset-all,.gsr-compact-reset')){
        relationToggle.checked = true;
        requestAnimationFrame(sinkronLapisanPetaV2);
    }
});

sinkronLapisanPetaV2();

const layerGroupV2 = gsFinalAccordion.get('layer');
if(layerGroupV2){
    layerGroupV2.open = true;
}

/* END IAS SIDEBAR LAYER V2 */

/* IAS FACILITY LAYER V3 */

const facilityGroupsV3 = [
    ['kemenhub','Terminal Kemenhub'],
    ['geojson','Terminal GeoJSON tambahan'],
    ['KANDIDAT_TERMINAL','Kandidat terminal'],
    ['PERLU_REVIEW','Perlu pemeriksaan'],
    ['HALTE','Halte'],
    ['POOL','Pool'],
    ['SHUTTLE','Shuttle'],
    ['TERKAIT_PELABUHAN','Terkait pelabuhan'],
    ['lainnya','Fasilitas lainnya']
];

function facilityGroupV3(f){
    if(f.is_osm){
        const key = f.jenis_fasilitas_osm;
        return facilityGroupsV3.some(g=>g[0]===key)
            ? key : 'lainnya';
    }

    return sumberStatistikGeospasial(f);
}

const facilityPanelV3 = document.createElement('div');

facilityPanelV3.style.cssText =
    'padding:8px;border:1px solid #dce5ee;' +
    'border-radius:7px;margin:6px 0;background:#f8fafc';

facilityPanelV3.innerHTML = `
    <strong style="font-size:11px;color:#183653">
        Fasilitas transportasi darat
    </strong>
    ${facilityGroupsV3.map(([key,label],i)=>`
        ${i===2?`
            <div style="font-size:10px;font-weight:700;
                color:#92400e;margin:10px 0 5px">
                OpenStreetMap (indikatif)
            </div>
        `:''}
        <label style="display:flex;align-items:center;
            gap:7px;padding:6px 0;font-size:11px">
            <input type="checkbox"
                data-facility-v3="${key}" checked>
            <span style="flex:1">${label}</span>
            <strong data-facility-count="${key}">0</strong>
        </label>
    `).join('')}
    <small>
        Data OSM bukan fasilitas resmi terverifikasi.
    </small>
`;

facilityLabel.after(facilityPanelV3);

function facilityAllowedV3(f){

    if(el('gs-moda').value!=='1'){
        return true;
    }

    if(Number(f.id_moda)!==1){
        return true;
    }

    const key = facilityGroupV3(f);

    return facilityPanelV3.querySelector(
        `[data-facility-v3="${key}"]`
    )?.checked === true;
}

function syncFacilityV3(){

    const darat = el('gs-moda').value==='1';

    facilityPanelV3.hidden = !darat;

    facilityLabel.querySelector('strong').textContent =
        darat ? 'Tampilkan fasilitas darat' :
        ({
            2:'Pelabuhan',
            3:'Bandara',
            4:'Stasiun kereta api'
        }[el('gs-moda').value] || 'Fasilitas transportasi');

    const rows = rawPoints.filter(f=>
        Number(f.id_moda)===1 &&
        lolosFilterSumber(f) &&
        lolosFilterOsm(f)
    );

    facilityGroupsV3.forEach(([key])=>{

        facilityPanelV3.querySelector(
            `[data-facility-count="${key}"]`
        ).textContent = rows.filter(
            f=>facilityGroupV3(f)===key
        ).length.toLocaleString('id-ID');

    });
}

facilityPanelV3.addEventListener('change',()=>{

    facilityToggle.checked = true;

    update();

});

document.addEventListener('click',event=>{

    if(event.target.closest('#gs-reset-all,.gsr-compact-reset')){

        facilityPanelV3.querySelectorAll('input')
            .forEach(input=>input.checked=true);

        requestAnimationFrame(syncFacilityV3);
    }

});

syncFacilityV3();

/* END IAS FACILITY LAYER V3 */

/* IAS SIDEBAR LAYOUT V4 */

const layerSectionV4 = document.createElement('section');

layerSectionV4.className = 'gs-layer-section-v4';

const layerTitleV4 = document.createElement('div');

layerTitleV4.className = 'gs-layer-title-v4';

layerTitleV4.textContent = 'Lapisan peta';

layerSectionV4.append(
    layerTitleV4,
    layerContainer,
    railLabel
);

const oldLayerGroupV4 = gsFinalAccordion.get('layer');

if(oldLayerGroupV4){
    oldLayerGroupV4.remove();
    gsFinalAccordion.delete('layer');
}


/* IAS SIDEBAR ORDER V14 */

const tujuanFieldV14 =
    el('gsr-filter-tujuan').closest('.gs-field');

tujuanFieldV14.after(layerSectionV4);


const oldResetV4 = el('gs-reset-all');

if(oldResetV4){
    oldResetV4.closest('.gs-reset-wrap')?.remove();
}

/* END IAS SIDEBAR LAYOUT V4 */

/* IAS SEARCH POSITION V5 */

const searchWrapV5 = gsSidebar.querySelector('.gs-search-wrap');
const searchGroupV5 = searchWrapV5.closest('.gsr-reference-details');

const filterPanelV5 = gsSidebar.querySelector('.gsr-filter-panel');

gsSidebar.insertBefore(searchWrapV5, filterPanelV5);

searchGroupV5?.remove();

searchWrapV5.style.margin = '10px 0 12px';

gsSearchInput.placeholder = 'Cari fasilitas atau wilayah...';

/* END IAS SEARCH POSITION V5 */

/* IAS GLOBAL SEARCH V6 */

gsSearchInput.placeholder = 'Cari wilayah, fasilitas, komoditas...';
gsSearchInput.setAttribute('aria-label','Pencarian geospasial');

gsSidebar.querySelector('.gs-search-help').textContent =
    'Cari wilayah, fasilitas, hubungan, laporan, atau komoditas.';

function globalRoutesV6(){
    return pengajuan.filter(r=>
        r.kategori_geospasial==='FINAL' ||
        (gsrBolehPraFinal &&
            ['SIAP_REVIEW','MENUNGGU_SRT']
                .includes(r.kategori_geospasial))
    );
}

function globalResetFiltersV6(moda){

    gsrResetFilterTerpadu();

    el('gs-moda').value = moda || '';
    el('gs-pengajuan').value = '';
    el('gs-sumber').value = 'SEMUA';
    el('gs-jenis-osm').value = 'SEMUA';

    tutupCardGeospasial(false);
    sinkronkanFilterOsm();
    sinkronLapisanPetaV2();
    gsrSinkronPilihan();

    update();
}

function globalOpenV6(item){

    if(!base) return;

    if(item.type==='fasilitas'){

        const f=item.data;

        globalResetFiltersV6(String(f.id_moda));

        facilityToggle.checked=true;

        facilityPanelV3.querySelector(
            `[data-facility-v3="${facilityGroupV3(f)}"]`
        )?.setAttribute('data-search-active','1');

        const toggle=facilityPanelV3.querySelector(
            '[data-search-active="1"]'
        );

        if(toggle){
            toggle.checked=true;
            toggle.removeAttribute('data-search-active');
        }

        update();
        fokusFasilitasGeospasial(f);

    }else if(item.type==='hubungan'){

        globalResetFiltersV6(String(item.data.moda));

        relationToggle.checked=true;
        sinkronLapisanPetaV2();

        gsrPilihHubungan(item.data);

    }else if(item.type==='wilayah'){

        globalResetFiltersV6('');

        relationToggle.checked=true;
        sinkronLapisanPetaV2();

        const region=gsrBuatSimpul(gsrHubunganAktif())
            .find(r=>String(r.id)===String(item.data.id));

        if(region){

            gsrPilihWilayah(region);

            const [x,y]=coord(region);
            const k=6;

            svg.transition().duration(450).call(
                zoom.transform,
                d3.zoomIdentity.translate(
                    svg.node().clientWidth*.4-k*x,
                    svg.node().clientHeight*.5-k*y
                ).scale(k)
            );
        }
    }

    gsSearchResults.hidden=true;
}

function renderCariFasilitas(){

    const query=normalisasiCariFasilitas(
        gsSearchInput.value
    );

    el('gs-search-clear').hidden=
        !gsSearchInput.value.trim();

    gsSearchList.replaceChildren();
    gsSearchMatches=[];

    gsSearchResults.hidden=query.length<2;

    if(query.length<2) return;

    if(!base){
        el('gs-search-count').textContent='Memuat data...';
        return;
    }

    const routes=globalRoutesV6();
    const results=[];

    function add(type,title,subtitle,index,data){

        const text=normalisasiCariFasilitas(
            [title,subtitle,index].join(' ')
        );

        if(!query.split(/\s+/).every(q=>text.includes(q))){
            return;
        }

        results.push({
            type,title,subtitle,data
        });
    }

    rawPoints.forEach(f=>{

        add(
            'fasilitas',
            f.nama,
            [f.kab_kota,f.provinsi,
             modeNames[f.id_moda]].filter(Boolean).join(' · '),
            indeksCariFasilitas(f).index,
            f
        );

    });

    gsrBuatSimpul(routes).forEach(region=>{

        add(
            'wilayah',
            region.nama,
            region.provinsi || '',
            'wilayah kabupaten kota pemda',
            region
        );

    });

    routes.forEach(r=>{

        add(
            'hubungan',
            r.asal.nama+' → '+r.tujuan.nama,
            r.laporan+' · '+modeNames[r.moda],
            [
                r.klasifikasi,
                r.asal.provinsi,
                r.tujuan.provinsi,
                gsrStatusLabels[gsrKategori(r)],
                ...gsrKomoditasDetail(r.komoditas)
                    .map(k=>k.nama+' '+k.sektor)
            ].join(' '),
            r
        );

    });

    const labels={
        wilayah:'Wilayah konektivitas',
        hubungan:'Hubungan dan laporan',
        fasilitas:'Fasilitas transportasi'
    };

    el('gs-search-count').textContent=
        results.length.toLocaleString('id-ID')+
        ' hasil ditemukan';

    Object.entries(labels).forEach(([type,label])=>{

        const rows=results.filter(r=>r.type===type);

        if(!rows.length) return;

        const heading=document.createElement('div');

        heading.className='gs-search-count';
        heading.textContent=label+' ('+rows.length+')';

        gsSearchList.appendChild(heading);

        rows.sort((a,b)=>
            Number(normalisasiCariFasilitas(b.title)
                .startsWith(query)) -
            Number(normalisasiCariFasilitas(a.title)
                .startsWith(query)) ||
            a.title.localeCompare(b.title,'id')
        ).slice(0,20).forEach(item=>{

            gsSearchMatches.push(item);

            const button=document.createElement('button');

            button.type='button';
            button.className='gs-search-result';

            button.innerHTML=`
                <span class="gs-search-result-info">
                    <strong>${esc(item.title)}</strong>
                    <small>${esc(item.subtitle)}</small>
                </span>
                <span>›</span>
            `;

            button.addEventListener(
                'click',()=>globalOpenV6(item)
            );

            gsSearchList.appendChild(button);
        });

    });
}

/* END IAS GLOBAL SEARCH V6 */

/* IAS SEARCHABLE REGION V9 */

function searchableRegionV9(id,placeholder){

    const select=el(id);
    const field=select.closest('.gs-field');

    const wrap=document.createElement('div');
    wrap.className='gs-region-search-v9';

    const input=document.createElement('input');
    input.type='search';
    input.placeholder=placeholder;
    input.autocomplete='off';
    input.setAttribute('aria-label',placeholder);

    const list=document.createElement('div');
    list.className='gs-region-options-v9';
    list.hidden=true;

    wrap.append(input,list);
    select.after(wrap);
    select.hidden=true;

    function sync(){
        input.value=select.value
            ? select.selectedOptions[0]?.textContent || ''
            : '';
    }

    function render(){

        const query=normalisasiCariFasilitas(input.value);
        list.replaceChildren();

        const options=[...select.options].filter(o=>
            !o.disabled && !o.hidden &&
            (!o.value ||
                normalisasiCariFasilitas(o.textContent)
                    .includes(query))
        );

        options.forEach(option=>{

            const button=document.createElement('button');
            button.type='button';
            button.textContent=option.textContent;

            button.addEventListener('click',()=>{

                select.value=option.value;

                select.dispatchEvent(
                    new Event('change',{bubbles:true})
                );

                sync();
                list.hidden=true;

            });

            list.appendChild(button);
        });

        if(!options.some(o=>o.value)){
            const note=document.createElement('small');
            note.textContent='Daerah tidak ditemukan';
            list.appendChild(note);
        }

        list.hidden=false;
    }

    input.addEventListener('focus',()=>{
        input.select();
        render();
    });

    input.addEventListener('input',render);

    input.addEventListener('keydown',event=>{
        if(event.key==='Escape'){
            sync();
            list.hidden=true;
        }

        if(event.key==='Enter'){
            event.preventDefault();
            const buttons=[...list.querySelectorAll('button')];
            const target=buttons.find(b=>
                normalisasiCariFasilitas(b.textContent)===
                normalisasiCariFasilitas(input.value)
            ) || (buttons.length===2 ? buttons[1] : null);

            target?.click();
        }
    });

    document.addEventListener('focusin',event=>{
        if(!wrap.contains(event.target)){
            sync();
            list.hidden=true;
        }
    });

    select.addEventListener('change',sync);

    new MutationObserver(()=>{
        if(list.hidden){
            sync();
        }else{
            render();
        }
    }).observe(select,{childList:true,subtree:true});

    document.addEventListener('click',event=>{
        if(!wrap.contains(event.target)){
            sync();
            list.hidden=true;
        }
    });

    sync();
}

searchableRegionV9('gsr-filter-asal','Cari asal...');
searchableRegionV9('gsr-filter-tujuan','Cari tujuan...');

/* END IAS SEARCHABLE REGION V9 */


/* IAS INTERMODAL V21F */

let ferryNetworkV21=null;
let ferryFrameV21=0;
const ferryCacheV21=new Map();

function ferryNormalizeV21(value){
    return String(value || '')
        .toLowerCase()
        .replace(/[^a-z0-9]/g,'');
}

async function ferryLoadV21(){

    if(ferryNetworkV21) return ferryNetworkV21;

    ferryNetworkV21=(async()=>{

        const urls=[
            @json(asset('data/referensi-penyeberangan/pelabuhan-penyeberangan-big.geojson')),
            @json(asset('data/referensi-daratan/land-reference-indonesia.geojson'))
        ];

        const [data,landData]=await Promise.all(
            urls.map(async url=>{
                const res=await fetch(url);
                if(!res.ok) throw new Error('Referensi tidak tersedia');
                return res.json();
            })
        );

        const polygons=[];

        for(const f of landData.features){

            const g=f.geometry;

            if(g?.type==='Polygon'){
                polygons.push(g.coordinates);
            }

            if(g?.type==='MultiPolygon'){
                polygons.push(...g.coordinates);
            }
        }

        function ringContains(ring,x,y){

            let inside=false;

            for(let i=0,j=ring.length-1;i<ring.length;j=i++){

                const [xi,yi]=ring[i];
                const [xj,yj]=ring[j];

                if((yi>y)!==(yj>y) &&
                    x<(xj-xi)*(y-yi)/(yj-yi)+xi){

                    inside=!inside;
                }
            }

            return inside;
        }

        function landId(point){

            if(point?.lon==null || point?.lat==null) return -1;

            const x=Number(point.lon);
            const y=Number(point.lat);

            return polygons.findIndex(poly=>
                ringContains(poly[0],x,y) &&
                !poly.slice(1).some(
                    ring=>ringContains(ring,x,y)
                )
            );
        }

        const ports=[];
        const names=new Map();
        const edges=[];

        function addName(name,p){

            const key=ferryNormalizeV21(name);

            if(!key) return;

            if(!names.has(key)) names.set(key,new Set());

            names.get(key).add(p);
        }

        for(const f of data.features){

            const q=f.properties;

            if(!q?.namobj || q.lat==null || q.lon==null) continue;

            const p={
                id:ports.length,
                kode:q.kode,
                nama:q.namobj,
                lat:Number(q.lat),
                lon:Number(q.lon),
                lintas:q.lintas
            };

            if(!Number.isFinite(p.lat) ||
               !Number.isFinite(p.lon)) continue;


/* IAS COASTAL SNAP V21G */

function coastalLandV21G(point){

    const direct=landId(point);

    if(direct>=0) return direct;

    const x=Number(point.lon);
    const y=Number(point.lat);

    if(!Number.isFinite(x) ||
       !Number.isFinite(y)) return -1;

    const scaleX=111.32*Math.cos(y*Math.PI/180);
    const scaleY=111.32;

    let best=-1;
    let nearest=Infinity;
    let second=Infinity;

    polygons.forEach((poly,index)=>{

        const ring=poly[0];
        let min=Infinity;

        for(let i=0,j=ring.length-1;i<ring.length;j=i++){

            const ax=(ring[j][0]-x)*scaleX;
            const ay=(ring[j][1]-y)*scaleY;
            const bx=(ring[i][0]-x)*scaleX;
            const by=(ring[i][1]-y)*scaleY;

            const dx=bx-ax;
            const dy=by-ay;
            const len=dx*dx+dy*dy;

            const t=len
                ? Math.max(0,Math.min(1,
                    -(ax*dx+ay*dy)/len
                ))
                : 0;

            const distance=Math.hypot(
                ax+t*dx,
                ay+t*dy
            );

            min=Math.min(min,distance);
        }

        if(min<nearest){
            second=nearest;
            nearest=min;
            best=index;
        }else if(min<second){
            second=min;
        }
    });

    // Maksimal 3 km dari garis pantai.
    // Hindari pemilihan daratan yang ambigu.
    if(nearest<=3 && second-nearest>=0.5){
        return best;
    }

    return -1;
}

p.land=coastalLandV21G(p);

/* END IAS COASTAL SNAP V21G */


            ports.push(p);

            addName(p.nama,p);

            p.nama.split('/').forEach(
                name=>addName(name,p)
            );
        }

        function resolve(name,other){

            const key=ferryNormalizeV21(name);

            let candidates=[...(names.get(key) || [])];

            if(key==='ketapang' &&
                ['gilimanuk','lembar'].includes(
                    ferryNormalizeV21(other)
                )){

                candidates=candidates.filter(
                    p=>p.kode==='KTB'
                );
            }

            return candidates.length===1
                ? candidates[0]
                : null;
        }

        const seen=new Set();

        for(const p of ports){

            const lines=String(p.lintas || '')
                .replace(/[\u2013\u2014]/g,'-')
                .split(/[,;]/);

            for(const line of lines){

                const found=[];

                for(let i=0;i<line.length;i++){

                    if(line[i]!=='-') continue;

                    const left=line.slice(0,i);
                    const right=line.slice(i+1);

                    const a=resolve(left,right);
                    const b=resolve(right,left);

                    if(a && b && a!==b){
                        found.push([a,b]);
                    }
                }

                if(found.length!==1) continue;

                const [a,b]=found[0];
                const key=a.id+'|'+b.id;

                if(seen.has(key)) continue;

                seen.add(key);

                edges.push({
                    a:a.id,
                    b:b.id
                });
            }
        }

        return {ports,edges,landId};

    })().catch(error=>{
        ferryNetworkV21=null;
        throw error;
    });

    return ferryNetworkV21;
}

async function ferryAnalyzeV21(r){

    const net=await ferryLoadV21();

    const start={
        ...r.asal,
        id:net.ports.length,
        land:net.landId(r.asal)
    };

    const end={
        ...r.tujuan,
        id:net.ports.length+1,
        land:net.landId(r.tujuan)
    };

    if(start.land<0 || end.land<0){
        return null;
    }

    const nodes=[...net.ports,start,end];
    const graph=nodes.map(()=>[]);

    function add(a,b,type){

        const km=haversine(a,b);

        if(!Number.isFinite(km) || km<0) return;

        graph[a.id].push({
            to:b.id,
            type,
            km
        });
    }

    for(const e of net.edges){
        add(nodes[e.a],nodes[e.b],'PENYEBERANGAN');
    }

    for(const a of nodes){

        if(a.land<0 || a===end) continue;

        for(const b of nodes){

            if(a===b || b===start) continue;

            if(a.land===b.land){
                add(a,b,'DARAT');
            }
        }
    }

    const dist=nodes.map(()=>Infinity);
    const prev=nodes.map(()=>null);
    const visited=new Set();

    dist[start.id]=0;

    while(true){

        let u=-1;

        for(let i=0;i<nodes.length;i++){

            if(!visited.has(i) &&
                Number.isFinite(dist[i]) &&
                (u<0 || dist[i]<dist[u])){

                u=i;
            }
        }

        if(u<0 || u===end.id) break;

        visited.add(u);

        for(const edge of graph[u]){

            const cost=dist[u]+edge.km;

            if(cost<dist[edge.to]){

                dist[edge.to]=cost;

                prev[edge.to]={
                    from:u,
                    ...edge
                };
            }
        }
    }

    if(!Number.isFinite(dist[end.id])) return null;

    const steps=[];

    let current=end.id;

    while(current!==start.id){

        const edge=prev[current];

        if(!edge) return null;

        steps.unshift({
            asal:nodes[edge.from],
            tujuan:nodes[current],
            type:edge.type,
            km:edge.km
        });

        current=edge.from;
    }

    return {
        steps,
        total:dist[end.id],
        crossings:steps.filter(
            s=>s.type==='PENYEBERANGAN'
        ).length
    };
}

function renderIntermodalV21(){

    const detail=el('gs-detail');
    const host=detail.querySelector('[data-gsd-land-summary]');
    const r=gsdSelectedRoadRoute();

    if(gsDetailHost.hidden ||
       gsCardType!=='rekomendasi' ||
       !r || !host) return;

    const text=host.textContent.toLowerCase();

    if(!text.includes('beda daratan') &&
       !text.includes('poligon daratan berbeda')) return;

    const key=JSON.stringify([
        r.id_hubungan,
        r.asal.lat,r.asal.lon,
        r.tujuan.lat,r.tujuan.lon
    ]);

    let section=detail.querySelector('.gs-intermodal-v20');

    if(section?.dataset.signature===key) return;

    section?.remove();

    section=document.createElement('section');
    section.className='gs-intermodal-v20';
    section.dataset.signature=key;

    section.innerHTML=
        '<strong>Rekomendasi lintasan antarmoda</strong>'+
        '<p>Memeriksa jaringan penyeberangan BIG...</p>';

    host.after(section);

    if(!ferryCacheV21.has(key)){

        if(ferryCacheV21.size>=100) ferryCacheV21.clear();

        ferryCacheV21.set(key,ferryAnalyzeV21(r));
    }

    ferryCacheV21.get(key).then(result=>{

        if(!section.isConnected) return;

        if(!result || !result.crossings){

            section.innerHTML=`
                <strong>Rekomendasi lintasan antarmoda</strong>
                <p>Belum ditemukan lintasan yang dapat
                dihubungkan melalui referensi BIG.</p>
                <small>Perlu pemeriksaan koordinat pelabuhan
                dan jaringan penyeberangan.</small>
            `;

            return;
        }

        const portButton=p=>`
            <button type="button"
                class="gs-hybrid-facility-v18"
                data-road-lon-v19="${esc(p.lon)}"
                data-road-lat-v19="${esc(p.lat)}">
                ${esc(p.nama)}
                <span>&#8599;</span>
            </button>
        `;

        section.innerHTML=`
            <strong>Rekomendasi lintasan antarmoda</strong>

            <p>
                ${result.crossings} segmen penyeberangan
                &middot;
                ${esc(gsdRoadDistance(result.total))}
            </p>

            <div class="gs-intermodal-flow-v20">

                ${result.steps.map((step,i)=>`
                    <div class="${step.type==='PENYEBERANGAN'
                        ? 'gs-intermodal-crossing-v20'
                        : ''}">

                        <b>${i+1}.
                            ${step.type==='PENYEBERANGAN'
                                ? 'Penyeberangan'
                                : 'Angkutan jalan'}
                        </b>

                        ${portButton(step.asal)}

                        <small>&darr;</small>

                        ${portButton(step.tujuan)}

                        <small>
                            ${esc(gsdRoadDistance(step.km))}
                            &middot; Jarak geografis
                        </small>
                    </div>
                `).join('<span>&darr;</span>')}

            </div>

            <div class="gs-intermodal-note-v20">
                Skenario indikatif berdasarkan referensi BIG.
                Jadwal, akses jalan aktual, jenis kendaraan,
                dan status operasional perlu diverifikasi.
            </div>

            <small>
                Subsidi penyeberangan belum ditentukan.
                Tidak mengubah pengajuan atau CHR.
            </small>
        `;

        ferryAttachRoutingV22F(section,result,r);
    }).catch(()=>{

        ferryCacheV21.delete(key);

        if(section.isConnected){
            section.textContent=
                'Referensi lintasan tidak dapat dianalisis.';
        }
    });
}

function scheduleFerryV21(){

    cancelAnimationFrame(ferryFrameV21);

    ferryFrameV21=requestAnimationFrame(
        renderIntermodalV21
    );
}

new MutationObserver(scheduleFerryV21)
    .observe(el('gs-detail'),{
        childList:true,
        subtree:true,
        attributes:true,
        attributeFilter:['data-routing-geographic']
    });

new MutationObserver(scheduleFerryV21)
    .observe(gsDetailHost,{
        attributes:true,
        attributeFilter:['hidden']
    });

/* END IAS INTERMODAL V21F */

/* IAS FERRY BUTTON V22F */

function ferryAttachRoutingV22F(section,result,r){

    const crossings=result.steps.filter(
        step=>step.type==='PENYEBERANGAN'
    );

    @php
    $ferryRoutingEnabledV22 = app()->environment(['local','testing'])
        && config('routing.enabled', false)
        && config('routing.external_requests_enabled', false);
@endphp

    const enabled=@json($ferryRoutingEnabledV22);

    const cards=section.querySelectorAll(
        '.gs-intermodal-flow-v20 > div'
    );

    result.steps.forEach((step,index)=>{

        if(step.type!=='DARAT' || !cards[index]) return;

        const card=cards[index];

        const status=document.createElement('div');
        status.className='gs-routing-status-v22';
        status.style.marginTop='8px';

        if(crossings.length!==1){

            status.textContent=
                'Routing beberapa penyeberangan belum didukung.';

            card.appendChild(status);
            return;
        }

        const crossing=crossings[0];

        const button=document.createElement('button');

        button.type='button';
        button.className='gsd-routing-button';
        button.textContent='Hitung Rute Jalan';
        button.disabled=!enabled;

        status.textContent=enabled
            ? 'Jarak tempuh dan durasi belum dihitung.'
            : 'API eksternal belum diizinkan.';

        button.addEventListener('click',async event=>{

            event.preventDefault();
            event.stopPropagation();

            if(!enabled || button.disabled) return;

            const selected=gsdSelectedRoadRoute();

            if(!selected ||
                String(selected.id_hubungan)!==String(r.id_hubungan) ||
                gsDetailHost.hidden) return;

            const payload={
                id_hubungan:r.id_hubungan,
                lintasan_asal:crossing.asal.kode,
                lintasan_tujuan:crossing.tujuan.kode
            };

            if(index===0){
                payload.pelabuhan_tujuan=crossing.asal.kode;
            }else if(index===result.steps.length-1){
                payload.pelabuhan_asal=crossing.tujuan.kode;
            }else{
                return;
            }

            button.disabled=true;
            status.textContent='Menghitung rute jaringan jalan...';

            try{

                const response=await fetch(
                    @json(route('peta.geospasial.routing')),
                    {
                        method:'POST',
                        credentials:'same-origin',
                        headers:{
                            'Content-Type':'application/json',
                            'Accept':'application/json',
                            'X-CSRF-TOKEN':@json(csrf_token())
                        },
                        body:JSON.stringify(payload)
                    }
                );

                const data=await response.json();

                if(!response.ok || data.status!=='success'){
                    throw new Error(data.message || 'Routing gagal.');
                }

                if(!section.isConnected) return;

                status.textContent=
                    'Jarak tempuh: '+gsdRoadDistance(data.distance_km)+
                    ' | Durasi: '+Math.round(data.duration_minutes)+' menit'+
                    ' | Sumber: '+data.attribution;

                button.textContent='Hitung Ulang';

            }catch(error){

                status.textContent=error.message;

            }finally{

                button.disabled=!enabled;
            }
        });

        card.append(status,button);
    });
}

/* END IAS FERRY BUTTON V22F */


/* IAS ROUTING INTEGRATION V22A */

function integrateRoutingV22A(){

    const detail=el('gs-detail');
    const section=detail.querySelector('.gs-intermodal-v20');
    const flow=section?.querySelector('.gs-intermodal-flow-v20');

    if(gsDetailHost.hidden || !gsdSelectedRoadRoute() || !flow){
        detail.classList.remove('gs-intermodal-active-v22');
        return;
    }

    detail.classList.add('gs-intermodal-active-v22');

    for(const step of flow.children){

        if(step.tagName!=='DIV') continue;

        if(step.querySelector('.gs-routing-status-v22')) continue;

        const status=document.createElement('small');

        status.className='gs-routing-status-v22';

        if(step.classList.contains('gs-intermodal-crossing-v20')){

            status.textContent=
                'Referensi BIG - jadwal dan durasi kapal belum diverifikasi.';

        }else{

            status.textContent=
                'Routing ORS: jarak tempuh dan durasi belum dihitung. '+
                'Routing per segmen belum diaktifkan.';
        }

        status.style.cssText=
            'display:block;margin-top:6px;padding:7px;'+
            'background:#eef3f8;border-radius:5px;color:#52677d;';

        step.appendChild(status);
    }
}

let integrationFrameV22A=0;

function scheduleIntegrationV22A(){

    cancelAnimationFrame(integrationFrameV22A);

    integrationFrameV22A=requestAnimationFrame(
        integrateRoutingV22A
    );
}

new MutationObserver(scheduleIntegrationV22A)
    .observe(el('gs-detail'),{
        childList:true,
        subtree:true,
        attributes:true,
        attributeFilter:['data-routing-geographic']
    });

new MutationObserver(scheduleIntegrationV22A)
    .observe(gsDetailHost,{
        attributes:true,
        attributeFilter:['hidden']
    });

/* END IAS ROUTING INTEGRATION V22A */




el('gs-detail').addEventListener('click',event=>{

    const b=event.target.closest('[data-road-lon-v19]');

    if(!b) return;

    event.stopPropagation();

    if(!b.dataset.roadLonV19.trim() ||
       !b.dataset.roadLatV19.trim()) return;

    fokusRuasV19(
        Number(b.dataset.roadLonV19),
        Number(b.dataset.roadLatV19),
        b
    );
});

el('gs-detail').addEventListener('click',event=>{

    const button=event.target.closest(
        '[data-hybrid-id]'
    );

    if(!button) return;

    event.stopPropagation();

    el('gs-detail')
        .querySelectorAll('.gs-hybrid-facility-v18')
        .forEach(b=>b.classList.remove('is-active'));

    button.classList.add('is-active');

    focusHybridFacilityV18(button.dataset.hybridId);
});

new MutationObserver(()=>{

    if(gsDetailHost.hidden){
        root.select('.gs-hybrid-marker-v18').remove();
    }

}).observe(gsDetailHost,{
    attributes:true,
    attributeFilter:['hidden']
});




/* IAS AUTO FOCUS V11 */

let focusKeyV11=null;
let focusFrameV11=0;

function focusPointsV11(){

    const points=[];

    function add(p){

        if(!gsrKoordinatRadiusValid(p)) return;

        const xy=coord(p);

        if(xy.every(Number.isFinite)){
            points.push(xy);
        }
    }

    function addRoute(r){

        add(r.asal);
        add(r.tujuan);

        const curve=document.createElementNS(
            'http://www.w3.org/2000/svg','path'
        );

        curve.setAttribute('d',gsrCurvePath(r));

        const length=curve.getTotalLength();

        for(let i=0;i<=30;i++){

            const point=curve.getPointAtLength(length*i/30);

            points.push([point.x,point.y]);
        }
    }

    if(gsCardType==='rekomendasi'){

        const route=gsrRuteTerpilih();

        if(route) addRoute(route);

        const result=gsdRoutingPanel?.getResult();

        if(result?.geometry?.coordinates){

            result.geometry.coordinates.forEach(p=>{

                add({lon:p[0],lat:p[1]});

            });
        }

    }else if(gsCardType==='wilayah'){

        gsrHubunganAktif()
            .filter(gsrTerkaitWilayah)
            .forEach(addRoute);

    }else if(gsCardType==='fasilitas'){

        if(gsCardFacility) add(gsCardFacility);

    }

    return points;
}


/* IAS CONNECTIVITY FOCUS V12 */

function focusRouteV11(){

    if(!base || gsDetailHost.hidden) return;

    let coords=[];
    let maxScale=8;

    if(gsCardType==='rekomendasi'){

        const r=gsrRuteTerpilih();

        if(r){
            coords=[coord(r.asal),coord(r.tujuan)];
        }

    }else if(gsCardType==='wilayah'){

        const region=gsrBuatSimpul(gsrHubunganAktif())
            .find(r=>String(r.id)===gsrSelectedRegion);

        if(region){
            coords=[coord(region)];
        }

        maxScale=7;

    }else if(gsCardType==='fasilitas'){

        if(gsCardFacility){
            coords=[coord(gsCardFacility)];
        }

        maxScale=7;

    }

    const validCoords=coords.filter(c=>
        Array.isArray(c) &&
        Number.isFinite(c[0]) &&
        Number.isFinite(c[1])
    );

    if(!validCoords.length) return;

    const w=svg.node().clientWidth || 900;
    const h=svg.node().clientHeight || 650;

    const mapRect=gsMapbox.getBoundingClientRect();
    const cardRect=gsDetailHost.getBoundingClientRect();

    const availableWidth=Math.max(
        100,
        Math.min(w,cardRect.left-mapRect.left-20)
    );

    const xs=validCoords.map(c=>c[0]);
    const ys=validCoords.map(c=>c[1]);

    const minX=Math.min(...xs);
    const maxX=Math.max(...xs);
    const minY=Math.min(...ys);
    const maxY=Math.max(...ys);

    const dx=Math.max(maxX-minX,25);
    const dy=Math.max(maxY-minY,25);

    const k=Math.max(
        1,
        Math.min(
            maxScale,
            .77*Math.min(availableWidth/dx,h/dy)
        )
    );

    const cx=(minX+maxX)/2;
    const cy=(minY+maxY)/2;

    const target=d3.zoomIdentity
        .translate(
            availableWidth/2-k*cx,
            h/2-k*cy
        )
        .scale(k);

    svg.interrupt()
        .transition()
        .duration(650)
        .call(zoom.transform,target);
}

/* END IAS CONNECTIVITY FOCUS V12 */

const focusButtonV11=document.createElement('button');

focusButtonV11.type='button';
focusButtonV11.className='gs-card-close';
focusButtonV11.title='Fokus ke lokasi atau rute';
focusButtonV11.setAttribute(
    'aria-label','Fokus ke lokasi atau rute'
);

focusButtonV11.innerHTML=`
    <svg viewBox="0 0 24 24" aria-hidden="true">
        <circle cx="12" cy="12" r="6"/>
        <circle cx="12" cy="12" r="2"/>
        <path d="M12 2v4M12 18v4M2 12h4M18 12h4"/>
    </svg>
`;

el('gs-card-close').before(focusButtonV11);

focusButtonV11.addEventListener(
    'click',
    focusRouteV11
);

function autoFocusV11(){

    gsDetailHost.style.left='auto';
    gsDetailHost.style.right='17px';

    if(gsDetailHost.hidden){

        focusKeyV11=null;

        return;
    }

    const key=JSON.stringify([
        gsCardType,
        gsrRuteTerpilih()?.id_hubungan,
        gsrSelectedRegion,
        gsCardFacility?.id
    ]);

    focusButtonV11.hidden=![
        'rekomendasi','wilayah','fasilitas'
    ].includes(gsCardType);

    if(key===focusKeyV11) return;

    focusKeyV11=key;

    cancelAnimationFrame(focusFrameV11);

    focusFrameV11=requestAnimationFrame(
        focusRouteV11
    );
}

new MutationObserver(()=>{

    if(gsDetailHost.hidden){

        focusKeyV11=null;

        cancelAnimationFrame(focusFrameV11);

    }

}).observe(gsDetailHost,{
    attributes:true,
    attributeFilter:['hidden']
});

/* END IAS AUTO FOCUS V11 */









// END GSR.07 GEOGRAPHIC RADIUS












// ============================================

// ============================================

Promise.all([fetch(@json(asset('data/indonesia-provinsi.json'))).then(r=>{if(!r.ok)throw Error('Batas provinsi tidak tersedia');return r.json();}),fetch(@json(route('peta.geospasial.data',['layer'=>'jaringan-rel']))).then(r=>r.ok?r.json():null).then(data=>{segmentsRel=data;}).catch(()=>{segmentsRel=null;}),...Object.entries(sources).map(async([key,url])=>{try{const res=await fetch(url);if(!res.ok){all[key]={type:'FeatureCollection',features:[]};return;}const data=await res.json();all[key]={...data,features:(data.features||[]).map(f=>({...f,geometry:convertGeometry(f.geometry)}))};}catch(error){all[key]={type:'FeatureCollection',features:[]};}})]).then(([geo])=>{base=geo;if(['1','2','3','4'].includes(String(requestedModa)))el('gs-moda').value=String(requestedModa);if(requestedKab&&el('gs-pengajuan').value===''){const matches=rawPoints.filter(p=>String(p.id_kab_kota)===String(requestedKab)&&(!requestedModa||String(p.id_moda)===String(requestedModa)));el('gs-detail').innerHTML=matches.length?`<h3>Fasilitas Terkait Pengajuan</h3><p>${matches.map(p=>esc(p.nama)).join(', ')}</p><p>Wilayah dan moda sesuai referensi fasilitas, belum tentu memiliki layanan untuk rute tersebut.</p>`:'<h3>Fasilitas Terkait Pengajuan</h3><p>Belum ada fasilitas yang terhubung langsung dengan wilayah dan moda pengajuan ini.</p>';}el('gs-alert').hidden=true;

render();

if(el('gs-pengajuan').value!==''){

    bukaCardGeospasial('rekomendasi');

}else if(requestedKab){

    bukaCardGeospasial('lokasi');

}if(typeof ResizeObserver!=='undefined')new ResizeObserver(render).observe(svg.node());}).catch(error=>{el('gs-summary').textContent='Data belum dapat dimuat';el('gs-alert').textContent=error.message;});
})();
</script>

<script>
(function(){

    'use strict';

    // IAS GSR.09 FIX.01 LEGEND TOGGLE

    function initLegendToggle(){

        const legend=document.querySelector(
            '.gs-mapbox .gs-legend'
        );

        if(!legend) return;

        if(legend.dataset.gsrLegendFixed==='1'){
            return;
        }

        const oldButton=legend.querySelector(
            '.gs-legend-toggle'
        );

        if(!oldButton){

            console.warn(
                '[IAS] Tombol legenda tidak ditemukan.'
            );

            return;

        }

        const oldBody=

            legend.querySelector('.gsr-legend-body')

            ||

            legend.querySelector('.gs-legend-content')

            ||

            legend.querySelector('.gs-legend-body');

        if(!oldBody){

            console.warn(
                '[IAS] Isi legenda tidak ditemukan.'
            );

            return;

        }

        // Pertahankan seluruh isi legenda asli.
        // Jangan membuat salinan data legenda.

        let body=oldBody;

        // Pastikan body menjadi anak langsung legenda.

        if(body.parentElement!==legend){

            const wrapper=body.parentElement;

            if(
                wrapper!==legend &&
                wrapper!==oldButton &&
                !wrapper.contains(oldButton) &&
                wrapper.parentElement===legend
            ){

                body=wrapper;

            }else{

                legend.appendChild(body);

            }

        }

        // Ganti tombol saja agar event handler
        // toggle lama tidak dipanggil dua kali.

        const button=oldButton.cloneNode(false);

        button.type='button';

        button.removeAttribute('onclick');

        button.removeAttribute('hidden');

        button.className='gs-legend-toggle';

        button.innerHTML=`

            <span>Legenda peta</span>

            <svg
                viewBox="0 0 24 24"
                aria-hidden="true"
            >
                <path d="m6 9 6 6 6-6"/>
            </svg>

        `;

        oldButton.replaceWith(button);

        // Tombol dan body harus terpisah.

        if(button.parentElement!==legend){
            legend.prepend(button);
        }

        if(!body.id){

            body.id='gsr-legend-toggle-content';

        }

        button.setAttribute(

            'aria-controls',

            body.id

        );

        body.setAttribute(

            'data-gsr-legend-content',

            ''

        );

        // Satu sumber status buka/tutup.

        function setOpen(open){

            legend.dataset.gsrLegendOpen=

                open?'1':'0';

            button.setAttribute(

                'aria-expanded',

                String(open)

            );

            button.setAttribute(

                'title',

                open
                    ? 'Tutup legenda peta'
                    : 'Buka legenda peta'

            );

            body.hidden=!open;

            body.style.setProperty(

                'display',

                open?'block':'none',

                'important'

            );

            if(open){

                body.style.setProperty(

                    'visibility',

                    'visible',

                    'important'

                );

                body.style.setProperty(

                    'opacity',

                    '1',

                    'important'

                );

            }

            // Sinkronisasi layout detail card.

            window.dispatchEvent(

                new Event('resize')

            );

        }

        button.addEventListener(

            'click',

            event=>{

                event.preventDefault();

                event.stopPropagation();

                setOpen(

                    legend.dataset.gsrLegendOpen!=='1'

                );

            }

        );

        // Interaksi legenda tidak menggeser peta.

        [

            'pointerdown',

            'mousedown',

            'dblclick',

            'touchstart',

            'wheel'

        ].forEach(type=>{

            legend.addEventListener(

                type,

                event=>event.stopPropagation(),

                {passive:true}

            );

        });

        legend.addEventListener(

            'keydown',

            event=>{

                if(event.key==='Escape'){

                    setOpen(false);

                    button.focus();

                }

            }

        );

        legend.dataset.gsrLegendFixed='1';

        // Default tetap tertutup.

        setOpen(false);

        console.info(

            '[IAS] Toggle legenda GSR.09 FIX.01 aktif.'

        );

    }

    if(document.readyState==='loading'){

        document.addEventListener(

            'DOMContentLoaded',

            initLegendToggle,

            {once:true}

        );

    }else{

        initLegendToggle();

    }

})();

// END GSR.09 FIX.01 LEGEND TOGGLE
</script>




@endsection




