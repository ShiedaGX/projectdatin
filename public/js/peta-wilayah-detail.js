/*
 * IAS DISTRICT DETAIL LAYER
 *
 * Layer geografis independen.
 * Tidak mengubah data pengajuan atau fasilitas.
 */
(function (global) {

    'use strict';

    function create(options) {

        const {
            d3,
            svg,
            root,
            land,
            cityLayer,
            projection,
            path,
            getCityMode,
            manifestUrl,
            labelsUrl
        } = options;

        const threshold = 4;

        // Layer batas berada tepat di atas daratan,
        // tetapi di bawah layer interaktif lainnya.

        const boundaryLayer = root.insert(
            'g',
            function () {
                return land.node().nextSibling;
            }
        )
            .attr('class', 'ias-district-boundaries')
            .attr('pointer-events', 'none')
            .attr('display', 'none');


        // IAS SMOOTH ADMINISTRATIVE BOUNDARIES

        // Batas provinsi berada di atas kabupaten/kota,
        // tetapi tetap di bawah layer rute dan fasilitas.

        const provinceLayer = root.insert(
            'g',
            function () {
                return boundaryLayer.node().nextSibling;
            }
        )
            .attr('class', 'ias-province-boundaries')
            .attr('pointer-events', 'none')
            .attr('display', 'none');

        let previousProvincePaths = [];

        function drawProvinceBoundaries() {

            // Gunakan path provinsi dari layer dasar.
            // Tidak perlu mengunduh GeoJSON tambahan.

            const paths = land.selectAll('path')
                .nodes()
                .map(node => node.getAttribute('d'))
                .filter(Boolean);

            const unchanged =

                paths.length === previousProvincePaths.length &&

                paths.every(
                    (value, index) =>
                        value === previousProvincePaths[index]
                );

            if (!unchanged) {

                previousProvincePaths = paths;

                provinceLayer.selectAll('path')

                    .data(paths)

                    .join('path')

                    .attr('d', d => d)

                    .attr('fill', 'none')

                    .attr('stroke', '#7a8b80')

                    .attr('stroke-width', 1.15)

                    .attr('stroke-opacity', 0.9)

                    .attr(
                        'vector-effect',
                        'non-scaling-stroke'
                    )

                    .attr(
                        'stroke-linejoin',
                        'round'
                    )

                    .attr(
                        'stroke-linecap',
                        'round'
                    )

                    .attr(
                        'shape-rendering',
                        'geometricPrecision'
                    );

            }

        }

// Label tambahan berada di bawah kota referensi,
        // sehingga kota utama tetap mendapat prioritas.

        const capitalLayer = root.insert(
            'g',
            function () {
                return cityLayer.node();
            }
        )
            .attr('class', 'ias-district-capitals')
            .attr('pointer-events', 'none')
            .attr('display', 'none');

        let manifest = null;
        let capitals = null;

        let manifestPromise = null;
        let labelsPromise = null;

        let frame = 0;

        let manifestFailedUntil = 0;
        let labelsFailedUntil = 0;

        const cache = new Map();
        const loading = new Map();
        const failures = new Map();

        let activeCodes = [];

        function getJSON(url) {

            return fetch(url, {
                credentials: 'same-origin'
            }).then(response => {

                if (!response.ok) {

                    throw new Error(
                        'HTTP ' + response.status
                    );

                }

                return response.json();

            });

        }

        function loadManifest() {

            if (
                manifest ||
                manifestPromise ||
                Date.now() < manifestFailedUntil
            ) {
                return;
            }

            manifestPromise = getJSON(manifestUrl)
                .then(data => {

                    if (
                        !Array.isArray(data.provinces) ||
                        data.provinces.length !== 38
                    ) {
                        throw new Error(
                            'Manifest wilayah tidak valid'
                        );
                    }

                    manifest = data;

                })
                .catch(error => {

                    manifestFailedUntil =
                        Date.now() + 30000;

                    console.warn(
                        '[IAS] Batas kabupaten belum tersedia',
                        error
                    );

                })
                .finally(() => {

                    manifestPromise = null;
                    schedule();

                });

        }

        function loadLabels() {

            if (
                capitals ||
                labelsPromise ||
                Date.now() < labelsFailedUntil
            ) {
                return;
            }

            labelsPromise = getJSON(labelsUrl)
                .then(data => {

                    if (!Array.isArray(data.labels)) {

                        throw new Error(
                            'Data label tidak valid'
                        );

                    }

                    capitals = data.labels.filter(d =>

                        d.tampil === true &&
                        typeof d.nama === 'string' &&
                        Number.isFinite(d.lat) &&
                        Number.isFinite(d.lon)

                    );

                })
                .catch(error => {

                    labelsFailedUntil =
                        Date.now() + 30000;

                    console.warn(
                        '[IAS] Label ibu kota belum tersedia',
                        error
                    );

                })
                .finally(() => {

                    labelsPromise = null;
                    schedule();

                });

        }

        function loadProvince(province) {

            const code = String(province.code);

            if (
                cache.has(code) ||
                loading.has(code) ||
                Date.now() < (failures.get(code) || 0)
            ) {
                return;
            }

            if (
                !/^\d{2}$/.test(code) ||
                province.file !== code + '.json'
            ) {
                return;
            }

            const url = new URL(
                province.file,
                new URL(
                    manifestUrl,
                    document.baseURI
                )
            ).href;

            const promise = getJSON(url)

                .then(data => {

                    if (
                        data.type !== 'FeatureCollection' ||
                        !Array.isArray(data.features) ||
                        data.features.length !==
                            Number(province.feature_count)
                    ) {
                        throw new Error(
                            'GeoJSON tidak valid: ' + code
                        );
                    }

                    cache.set(code, data);

                })

                .catch(error => {

                    failures.set(
                        code,
                        Date.now() + 30000
                    );

                    console.warn(
                        '[IAS] Gagal memuat provinsi ' + code,
                        error
                    );

                })

                .finally(() => {

                    loading.delete(code);

                    // Render ulang menggunakan posisi zoom
                    // TERBARU, bukan posisi ketika fetch dimulai.

                    schedule();

                });

            loading.set(code, promise);

        }

        // ==========================================
        // AREA PANDANG PETA
        // ==========================================

        function viewBounds(transform, w, h) {

            const padding = 60;

            const corners = [

                [-padding, -padding],

                [w + padding, -padding],

                [w + padding, h + padding],

                [-padding, h + padding]

            ].map(point =>

                projection.invert(
                    transform.invert(point)
                )

            );

            if (

                corners.some(point =>

                    !point ||
                    !point.every(Number.isFinite)

                )

            ) {
                return null;
            }

            return [

                Math.min(...corners.map(p => p[0])),

                Math.min(...corners.map(p => p[1])),

                Math.max(...corners.map(p => p[0])),

                Math.max(...corners.map(p => p[1]))

            ];

        }

        function intersects(a, b) {

            return (
                a[0] <= b[2] &&
                a[2] >= b[0] &&
                a[1] <= b[3] &&
                a[3] >= b[1]
            );

        }

        // ==========================================
        // BATAS KABUPATEN/KOTA
        // ==========================================

        let previousFeatures = [];

        let projectionKey = '';

        function drawBoundaries(features) {

            const key = JSON.stringify([

                projection.scale(),

                projection.translate(),

                projection.center(),

                projection.rotate()

            ]);

            const sameFeatures =

                features.length === previousFeatures.length &&

                features.every(
                    (feature, index) =>
                        feature === previousFeatures[index]
                );

            // Tidak menghitung ulang ribuan koordinat
            // setiap frame ketika pengguna melakukan pan.

            if (sameFeatures && key === projectionKey) {
                return;
            }

            previousFeatures = features;

            projectionKey = key;

            boundaryLayer.selectAll('path')

                .data(
                    features,
                    d => d.properties.code
                )

                .join('path')

                .attr('fill', 'none')

                .attr('stroke', '#a3aea5')

                .attr('stroke-width', 0.5)

                .attr('stroke-opacity', 0.58)

                .attr(
                    'vector-effect',
                    'non-scaling-stroke'
                )

                .attr('stroke-linejoin', 'round')
                .attr('stroke-linecap', 'round')
                .attr('shape-rendering', 'geometricPrecision')

.attr('d', feature => {

                    // Gambar batas sebagai garis agar
                    // winding poligon GeoJSON tidak
                    // menimbulkan artefak isi poligon.

                    const geometry = feature.geometry;

                    const lines =
                        geometry.type === 'Polygon'
                            ? geometry.coordinates
                            : geometry.coordinates.flat();

                    return path({

                        type: 'MultiLineString',

                        coordinates: lines

                    });

                });

        }

        // ==========================================
        // LABEL IBU KOTA
        // ==========================================

        function drawCapitals(transform, w, h) {

            const k = transform.k;

            const setting = String(
                getCityMode() || ''
            ).toLowerCase();

            // Pilihan manual pengguna tetap dihormati.

            if (
                !capitals ||
                setting === 'hide' ||
                setting === 'sembunyi' ||
                setting === 'utama'
            ) {

                capitalLayer.attr('display', 'none');

                return;

            }

            capitalLayer.attr('display', null);

            const placed = [];

            const existingNames = new Set();

            function normalize(value) {

                return String(value || '')

                    .toLowerCase()

                    .trim()

                    .replace(/\s+/g, ' ');

            }

            // Reservasi ruang label kota yang sudah
            // ditampilkan oleh fungsi peta lama.

            cityLayer.selectAll('text')
                .each(function () {

                    const node = this;

                    const box = node.getBBox();

                    if (!box.width || !box.height) {
                        return;
                    }

                    const a = transform.apply([
                        box.x,
                        box.y
                    ]);

                    const b = transform.apply([
                        box.x + box.width,
                        box.y + box.height
                    ]);

                    if (
                        b[0] < 0 ||
                        a[0] > w ||
                        b[1] < 0 ||
                        a[1] > h
                    ) {
                        return;
                    }

                    placed.push([

                        a[0] - 4,
                        a[1] - 3,
                        b[0] + 4,
                        b[1] + 3

                    ]);

                    existingNames.add(
                        normalize(node.textContent)
                    );

                });

            const visibleProvinceSet = new Set(
                activeCodes
            );

            const size = k >= 8 ? 11 : 10;

            const candidates = capitals

                .filter(d =>

                    visibleProvinceSet.has(
                        String(d.provinsi)
                    )

                    // Hindari nama yang sama dengan
                    // kota referensi yang sudah tampil.

                    && !existingNames.has(
                        normalize(d.nama)
                    )

                )

                .map(d => {

                    const xy = projection([
                        d.lon,
                        d.lat
                    ]);

                    if (
                        !xy ||
                        !xy.every(Number.isFinite)
                    ) {
                        return null;
                    }

                    return {

                        ...d,

                        xy,

                        screen: transform.apply(xy)

                    };

                })

                .filter(Boolean)

                .filter(d =>

                    d.screen[0] >= 5 &&
                    d.screen[0] <= w - 5 &&
                    d.screen[1] >= 5 &&
                    d.screen[1] <= h - 5

                )

                .sort((a, b) => {

                    // Kota administratif diprioritaskan
                    // sebelum pusat pemerintahan kabupaten.

                    const kota = d =>
                        /^kota/i.test(d.jenis || '')
                            ? 1 : 0;

                    return (

                        kota(b) - kota(a) ||

                        a.kode.localeCompare(b.kode)

                    );

                });

            const visible = [];

            const canvas =
                document.createElement('canvas');

            const context = canvas.getContext('2d');

            if (context) {

                context.font =
                    '600 ' + size + 'px Arial';

            }

            for (const item of candidates) {

                const [x, y] = item.screen;

                const textWidth = context

                    ? context.measureText(
                        item.nama
                    ).width

                    : item.nama.length * size * 0.65;

                const box = [

                    x + 2,

                    y - size - 9,

                    x + textWidth + 12,

                    y + 3

                ];

                if (
                    box[0] < 0 ||
                    box[1] < 0 ||
                    box[2] > w ||
                    box[3] > h
                ) {
                    continue;
                }

                if (
                    placed.some(
                        other => intersects(box, other)
                    )
                ) {
                    continue;
                }

                placed.push(box);

                visible.push(item);

            }

            capitalLayer.selectAll('circle')

                .data(
                    visible,
                    d => d.kode
                )

                .join('circle')

                .attr('cx', d => d.xy[0])

                .attr('cy', d => d.xy[1])

                .attr('r', 2 / k)

                .attr('fill', '#64748b')

                .attr('stroke', '#ffffff')

                .attr('stroke-width', 0.8 / k);

            capitalLayer.selectAll('text')

                .data(
                    visible,
                    d => d.kode
                )

                .join('text')

                .attr(
                    'x',
                    d => d.xy[0] + 5 / k
                )

                .attr(
                    'y',
                    d => d.xy[1] - 5 / k
                )

                .attr('fill', '#475569')

                .attr('stroke', '#ffffff')

                .attr('paint-order', 'stroke')

                .attr('stroke-linejoin', 'round')

                .style('font-family', 'Arial, sans-serif')

                .style('font-size', size / k + 'px')

                .style('font-weight', '600')

                .style('stroke-width', 2.6 / k + 'px')

                .text(d => d.nama);

        }

        // ==========================================
        // RENDER LAYER SESUAI ZOOM
        // ==========================================

        function draw() {

            const node = svg.node();

            if (!node) {
                return;
            }

            const transform = d3.zoomTransform(node);

            const w = node.clientWidth;

            const h = node.clientHeight;

            // Saat zoom rendah, batas provinsi
            // bawaan peta tetap digunakan.
            //
            // Saat zoom detail, batas provinsi
            // diperkuat agar tidak tersamarkan.

            const showProvinceBoundary =

                transform.k >= threshold &&

                w > 40 &&

                h > 40;

            provinceLayer.attr(

                'display',

                showProvinceBoundary ? null : 'none'

            );

            if (showProvinceBoundary) {

                drawProvinceBoundaries();

            }


            if (
                transform.k < threshold ||
                w <= 40 ||
                h <= 40
            ) {

                boundaryLayer.attr('display', 'none');

                capitalLayer.attr('display', 'none');

                return;

            }

            if (!manifest) {

                loadManifest();

                return;

            }

            const bounds = viewBounds(
                transform,
                w,
                h
            );

            if (!bounds) {
                return;
            }

            const wanted = manifest.provinces

                .filter(province =>

                    Array.isArray(province.bbox) &&

                    intersects(
                        bounds,
                        province.bbox
                    )

                );

            activeCodes = wanted.map(
                province => String(province.code)
            );

            wanted.forEach(loadProvince);

            const features = wanted.flatMap(
                province => {

                    const data = cache.get(
                        String(province.code)
                    );

                    return data
                        ? data.features
                        : [];

                }
            );

            boundaryLayer.attr('display', null);

            drawBoundaries(features);

            // Label hanya muncul apabila batas
            // provinsi terkait sudah berhasil dimuat.

            activeCodes = activeCodes.filter(
                code => cache.has(code)
            );

            if (
                activeCodes.length === 0
            ) {

                capitalLayer.attr('display', 'none');

                return;

            }

            const setting = String(
                getCityMode() || ''
            ).toLowerCase();

            if (
                setting === 'hide' ||
                setting === 'sembunyi' ||
                setting === 'utama'
            ) {

                capitalLayer.attr('display', 'none');

                return;

            }

            if (!capitals) {

                loadLabels();

                return;

            }

            drawCapitals(
                transform,
                w,
                h
            );

        }

        function schedule() {

            if (frame) {
                return;
            }

            frame = requestAnimationFrame(() => {

                frame = 0;

                try {

                    draw();

                } catch (error) {

                    // Kegagalan layer tambahan tidak
                    // menghentikan fungsi peta utama.

                    boundaryLayer.attr(
                        'display',
                        'none'
                    );

                    capitalLayer.attr(
                        'display',
                        'none'
                    );

                    provinceLayer.attr('display', 'none');

                    console.warn(
                        '[IAS] Layer detail wilayah:',
                        error
                    );

                }

            });

        }

        return {

            schedule,

            threshold

        };

    }

    global.IASDistrictDetail = {
        create
    };

})(window);