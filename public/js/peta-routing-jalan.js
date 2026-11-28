(function (global) {
    'use strict';

    const VERSION = '20261128-gsd06e5';

    const ERROR_MESSAGES = Object.freeze({

        INVALID_RELATION_ID:
            'Identitas hubungan tidak valid.',

        UNAUTHENTICATED:
            'Sesi login tidak tersedia. Silakan masuk kembali.',

        SESSION_EXPIRED:
            'Sesi telah berakhir. Silakan muat ulang halaman.',

        CSRF_TOKEN_MISSING:
            'Token keamanan tidak tersedia. Muat ulang halaman.',

        AUTH_REDIRECT:
            'Sesi atau akun tidak aktif. Silakan masuk kembali.',

        UNSUPPORTED_REQUEST_FIELDS:
            'Parameter permintaan routing tidak didukung.',

        RELATION_NOT_FOUND:
            'Hubungan tidak tersedia dalam cakupan akses Anda.',

        RELATION_NOT_ELIGIBLE:
            'Status hubungan belum memenuhi syarat analisis.',

        PREFINAL_ACCESS_DENIED:
            'Anda tidak memiliki akses analisis pra-final.',

        ROUTING_MODE_UNSUPPORTED:
            'Routing jaringan jalan tersedia untuk moda darat.',

        INVALID_ROUTE_COORDINATES:
            'Koordinat asal atau tujuan tidak valid.',

        IDENTICAL_COORDINATES:
            'Koordinat asal dan tujuan identik.',

        CROSS_LAND_ROUTING_PENDING:
            'Hubungan lintas daratan memerlukan analisis lanjutan.',

        LAND_NOT_CONFIRMED:
            'Identitas daratan belum dapat dipastikan.',

        LAND_REFERENCE_INVALID:
            'Referensi daratan belum tersedia atau tidak valid.',

        ROUTING_DISABLED:
            'Layanan routing belum diaktifkan.',

        EXTERNAL_ROUTING_DISABLED:
            'Pengiriman koordinat ke provider belum diizinkan.',

        ROUTING_ENVIRONMENT_RESTRICTED:
            'Routing belum tersedia pada lingkungan ini.',

        USER_RATE_LIMIT:
            'Batas permintaan pengguna tercapai. Coba kembali nanti.',

        GLOBAL_QUOTA_EXCEEDED:
            'Anggaran routing harian DATIN telah tercapai.',

        PROVIDER_RATE_LIMIT:
            'Batas kuota provider routing telah tercapai.',

        GLOBAL_QUOTA_DISABLED:
            'Anggaran routing global belum tersedia.',

        GLOBAL_QUOTA_BUSY:
            'Sistem routing sedang sibuk.',

        GLOBAL_QUOTA_INVALID:
            'Status anggaran routing tidak valid.',

        GLOBAL_QUOTA_WRITE_FAILED:
            'Anggaran routing gagal diperbarui.',

        GLOBAL_QUOTA_UNAVAILABLE:
            'Pengendalian kuota routing tidak tersedia.',

        PROVIDER_CONNECTION_FAILED:
            'Koneksi ke provider routing gagal atau timeout.',

        PROVIDER_AUTH_FAILED:
            'Konfigurasi autentikasi provider belum tersedia.',

        PROVIDER_UNAVAILABLE:
            'Provider routing sedang mengalami gangguan.',

        PROVIDER_BAD_REQUEST:
            'Provider menolak parameter routing.',

        PROVIDER_REQUEST_TOO_LARGE:
            'Permintaan routing terlalu besar.',

        ROUTE_OR_ENDPOINT_NOT_FOUND:
            'Rute atau endpoint provider tidak ditemukan.',

        INVALID_PROVIDER_RESPONSE:
            'Provider mengembalikan data routing yang tidak valid.',

        API_NOT_CONFIGURED:
            'Konfigurasi provider routing belum tersedia.',

        PROVIDER_UNSUPPORTED:
            'Provider routing tidak didukung.',

        ROUTING_BUSY:
            'Rute sedang diproses. Silakan coba kembali.',

        CACHE_UNAVAILABLE:
            'Penyimpanan sementara routing tidak tersedia.',

        CACHE_WRITE_FAILED:
            'Hasil routing gagal disimpan sementara.',

        REQUEST_IN_PROGRESS:
            'Permintaan routing masih berlangsung.',

        REQUEST_CANCELLED:
            'Permintaan routing dibatalkan.',

        REQUEST_TIMEOUT:
            'Waktu tunggu routing habis. Silakan coba kembali.',

        NETWORK_ERROR:
            'Tidak dapat terhubung ke layanan routing DATIN.',

        INVALID_RESPONSE:
            'Respons routing DATIN tidak valid.',

        INVALID_ENDPOINT:
            'Alamat endpoint routing tidak valid.',

        BROWSER_UNSUPPORTED:
            'Browser belum mendukung fitur routing ini.',

        ROUTING_FAILED:
            'Perhitungan rute jalan gagal.',

    });

    class RoutingError extends Error {

        constructor(code, options) {

            const opts = options || {};

            const known = Object.prototype.hasOwnProperty.call(
                ERROR_MESSAGES,
                code
            );

            const safeCode = known
                ? code
                : 'ROUTING_FAILED';

            super(ERROR_MESSAGES[safeCode]);

            this.name = 'RoutingError';

            this.code = safeCode;

            this.httpStatus = Number.isInteger(opts.httpStatus)
                ? opts.httpStatus
                : 0;

            this.retryable = opts.retryable === true;

            this.retryAfter = Number.isFinite(opts.retryAfter)
                && opts.retryAfter > 0
                ? opts.retryAfter
                : null;
        }

        toJSON() {

            return {
                status: 'error',
                code: this.code,
                message: this.message,
                httpStatus: this.httpStatus,
                retryable: this.retryable,
                retryAfter: this.retryAfter
            };
        }
    }

    function normalizeId(value) {

        if (
            typeof value === 'string' &&
            /^[1-9]\d*$/.test(value.trim())
        ) {
            value = Number(value.trim());
        }

        if (
            !Number.isSafeInteger(value) ||
            value <= 0
        ) {
            throw new RoutingError(
                'INVALID_RELATION_ID'
            );
        }

        return value;
    }

    function validCoordinate(value) {

        return Array.isArray(value)
            && value.length === 2
            && Number.isFinite(value[0])
            && Number.isFinite(value[1])
            && Math.abs(value[0]) <= 180
            && Math.abs(value[1]) <= 90;
    }

    function positiveNumber(value) {

        return typeof value === 'number'
            && Number.isFinite(value)
            && value > 0;
    }

    function validTimestamp(value) {

        return typeof value === 'string'
            && Number.isFinite(Date.parse(value));
    }

    function invalidResponse() {

        return new RoutingError(
            'INVALID_RESPONSE'
        );
    }

    /*
     * Validate response before any geometry reaches D3.
     */
    function validateResult(payload, expectedId) {

        const id = normalizeId(expectedId);

        if (
            !payload ||
            typeof payload !== 'object' ||
            payload.status !== 'success' ||
            payload.id_hubungan !== id ||
            payload.id_moda !== 1 ||
            payload.provider !== 'openrouteservice' ||
            payload.profile !== 'driving-car' ||
            payload.route_type !== 'road_network' ||
            payload.is_official_pu_route !== false
        ) {
            throw invalidResponse();
        }

        const geometry = payload.geometry;

        if (
            !geometry ||
            geometry.type !== 'LineString' ||
            !Array.isArray(geometry.coordinates) ||
            geometry.coordinates.length < 2 ||
            geometry.coordinates.length > 250000
        ) {
            throw invalidResponse();
        }

        for (const point of geometry.coordinates) {

            if (!validCoordinate(point)) {
                throw invalidResponse();
            }
        }

        if (
            payload.coordinate_count
                !== geometry.coordinates.length ||
            !validCoordinate(payload.origin) ||
            !validCoordinate(payload.destination)
        ) {
            throw invalidResponse();
        }

        if (
            !positiveNumber(payload.distance_m) ||
            !positiveNumber(payload.duration_seconds) ||
            !Number.isFinite(payload.distance_km) ||
            payload.distance_km < 0 ||
            !Number.isFinite(payload.duration_minutes) ||
            payload.duration_minutes < 0
        ) {
            throw invalidResponse();
        }

        if (
            Math.abs(
                payload.distance_m / 1000
                - payload.distance_km
            ) > 0.00051 ||
            Math.abs(
                payload.duration_seconds / 60
                - payload.duration_minutes
            ) > 0.0051
        ) {
            throw invalidResponse();
        }

        if (
            !payload.land_classification ||
            payload.land_classification.geographic
                !== 'SAME_LAND_PART'
        ) {
            throw invalidResponse();
        }

        if (
            !['BYPASS', 'MISS', 'HIT'].includes(
                payload.cache_status
            ) ||
            payload.cached !== (
                payload.cache_status === 'HIT'
            )
        ) {
            throw invalidResponse();
        }

        if (
            typeof payload.attribution !== 'string' ||
            payload.attribution.trim().length === 0 ||
            payload.attribution.length > 2000 ||
            !validTimestamp(payload.calculated_at) ||
            !validTimestamp(payload.served_at) ||
            !Number.isFinite(payload.service_time_ms) ||
            payload.service_time_ms < 0
        ) {
            throw invalidResponse();
        }

        /*
         * Whitelist fields used by the future map panel.
         * Never pass the original payload directly to HTML.
         */

        const coordinates = geometry.coordinates.map(
            point => Object.freeze([
                point[0],
                point[1]
            ])
        );

        const result = {

            status: 'success',

            id_hubungan: id,

            id_moda: 1,

            kategori_geospasial:
                typeof payload.kategori_geospasial === 'string'
                    ? payload.kategori_geospasial
                    : null,

            provider: payload.provider,

            profile: payload.profile,

            route_type: payload.route_type,

            is_official_pu_route: false,

            origin: Object.freeze(
                payload.origin.slice()
            ),

            destination: Object.freeze(
                payload.destination.slice()
            ),

            geometry: Object.freeze({
                type: 'LineString',

                coordinates: Object.freeze(
                    coordinates
                )
            }),

            coordinate_count:
                coordinates.length,

            distance_m:
                payload.distance_m,

            distance_km:
                payload.distance_km,

            duration_seconds:
                payload.duration_seconds,

            duration_minutes:
                payload.duration_minutes,

            geographic: 'SAME_LAND_PART',

            cache_status: payload.cache_status,

            cached: payload.cached,

            attribution: payload.attribution,

            calculated_at: payload.calculated_at,

            served_at: payload.served_at,

            service_time_ms:
                payload.service_time_ms
        };

        return Object.freeze(result);
    }

    function retryAfter(response) {

        const raw = response.headers.get(
            'Retry-After'
        );

        if (!raw) {
            return null;
        }

        if (/^\d+$/.test(raw)) {

            const seconds = Number(raw);

            return Number.isFinite(seconds)
                ? Math.max(0, seconds)
                : null;
        }

        const date = Date.parse(raw);

        return Number.isFinite(date)
            ? Math.max(
                0,
                Math.ceil(
                    (date - Date.now()) / 1000
                )
            )
            : null;
    }

    function resolveEndpoint(value) {

        try {

            const url = new URL(
                value,
                global.location.href
            );

            if (
                url.origin !== global.location.origin ||
                !['http:', 'https:'].includes(url.protocol) ||
                url.username ||
                url.password ||
                url.search ||
                url.hash ||
                !url.pathname.endsWith(
                    '/peta-geospasial/routing'
                )
            ) {
                throw new Error('Invalid endpoint');
            }

            return url.href;

        } catch (error) {

            throw new RoutingError(
                'INVALID_ENDPOINT'
            );
        }
    }

    function readCsrfToken() {

        const tag = global.document
            && global.document.querySelector(
                'meta[name="csrf-token"]'
            );

        return tag
            ? tag.getAttribute('content')
            : null;
    }

    function create(options) {

        const opts = options || {};

        if (
            typeof global.fetch !== 'function' ||
            typeof global.AbortController !== 'function'
        ) {
            throw new RoutingError(
                'BROWSER_UNSUPPORTED'
            );
        }

        const endpoint = resolveEndpoint(
            opts.endpoint ||
            '/peta-geospasial/routing'
        );

        const timeoutMs = Number.isFinite(
            opts.timeoutMs
        )
            ? Math.max(
                1000,
                Math.min(120000, opts.timeoutMs)
            )
            : 60000;

        let active = null;

        let revision = 0;

        let current = Object.freeze({
            status: 'idle',
            id_hubungan: null,
            result: null,
            error: null
        });

        function setState(status, id, result, error) {

            current = Object.freeze({
                status: status,
                id_hubungan: id,
                result: result || null,
                error: error
                    ? Object.freeze(error.toJSON())
                    : null
            });
        }

        function assertCurrent(operation) {

            if (operation.timedOut) {

                throw new RoutingError(
                    'REQUEST_TIMEOUT',
                    { retryable: true }
                );
            }

            if (operation.revision !== revision) {

                throw new RoutingError(
                    'REQUEST_CANCELLED'
                );
            }
        }

        /*
         * Explicit user-triggered calculation only.
         *
         * No auto-fetch, auto-retry, zoom handler
         * or persistence is installed.
         */

        async function calculate(relationId) {

            const id = normalizeId(relationId);

            if (active !== null) {

                throw new RoutingError(
                    'REQUEST_IN_PROGRESS'
                );
            }

            const token = readCsrfToken();

            if (
                typeof token !== 'string' ||
                token.trim().length === 0
            ) {

                throw new RoutingError(
                    'CSRF_TOKEN_MISSING'
                );
            }

            const operation = {
                revision: ++revision,
                controller: new global.AbortController(),
                timedOut: false
            };

            active = operation;

            setState(
                'loading',
                id,
                null,
                null
            );

            const timer = global.setTimeout(
                function () {

                    operation.timedOut = true;

                    operation.controller.abort();

                },
                timeoutMs
            );

            try {

                const response = await global.fetch(
                    endpoint,
                    {
                        method: 'POST',

                        credentials: 'same-origin',

                        mode: 'same-origin',

                        redirect: 'manual',

                        cache: 'no-store',

                        headers: {

                            'Accept':
                                'application/json',

                            'Content-Type':
                                'application/json',

                            'X-CSRF-TOKEN':
                                token,

                            'X-Requested-With':
                                'XMLHttpRequest'
                        },

                        body: JSON.stringify({
                            id_hubungan: id
                        }),

                        signal:
                            operation.controller.signal
                    }
                );

                assertCurrent(operation);

                if (
                    response.type === 'opaqueredirect' ||
                    response.redirected ||
                    (
                        response.status >= 300 &&
                        response.status < 400
                    )
                ) {

                    throw new RoutingError(
                        'AUTH_REDIRECT',
                        { httpStatus: response.status }
                    );
                }

                if (response.status === 401) {

                    throw new RoutingError(
                        'UNAUTHENTICATED',
                        { httpStatus: 401 }
                    );
                }

                if (response.status === 419) {

                    throw new RoutingError(
                        'SESSION_EXPIRED',
                        { httpStatus: 419 }
                    );
                }

                const contentType = (
                    response.headers.get(
                        'Content-Type'
                    ) || ''
                ).toLowerCase();

                if (
                    !contentType.includes('application/json') &&
                    !contentType.includes('+json')
                ) {
                    throw invalidResponse();
                }

                let payload;

                try {

                    payload = await response.json();

                } catch (error) {

                    assertCurrent(operation);

                    throw invalidResponse();
                }

                assertCurrent(operation);

                if (!response.ok) {

                    const code = payload
                        && typeof payload.code === 'string'
                        ? payload.code
                        : 'ROUTING_FAILED';

                    throw new RoutingError(
                        code,
                        {
                            httpStatus: response.status,

                            retryable: (
                                payload &&
                                payload.retryable === true
                            ),

                            retryAfter: retryAfter(response)
                        }
                    );
                }

                if (response.status !== 200) {

                    throw invalidResponse();
                }

                const result = validateResult(
                    payload,
                    id
                );

                assertCurrent(operation);

                setState(
                    'success',
                    id,
                    result,
                    null
                );

                return result;

            } catch (error) {

                let failure;

                if (operation.revision !== revision) {

                    failure = new RoutingError(
                        'REQUEST_CANCELLED'
                    );

                } else if (operation.timedOut) {

                    failure = new RoutingError(
                        'REQUEST_TIMEOUT',
                        { retryable: true }
                    );

                } else if (error instanceof RoutingError) {

                    failure = error;

                } else if (
                    error &&
                    error.name === 'AbortError'
                ) {

                    failure = new RoutingError(
                        'REQUEST_CANCELLED'
                    );

                } else {

                    failure = new RoutingError(
                        'NETWORK_ERROR',
                        { retryable: true }
                    );
                }

                /*
                 * Ignore stale responses after clearing
                 * or changing the selected relationship.
                 */

                if (operation.revision === revision) {

                    setState(
                        'error',
                        id,
                        null,
                        failure
                    );
                }

                throw failure;

            } finally {

                global.clearTimeout(timer);

                if (active === operation) {

                    active = null;
                }
            }
        }

        function clear() {

            revision++;

            if (active !== null) {

                active.controller.abort();
            }

            setState(
                'idle',
                null,
                null,
                null
            );
        }

        function state() {

            return current;
        }

        function busy() {

            return active !== null;
        }

        return Object.freeze({

            calculate: calculate,

            clear: clear,

            cancel: clear,

            state: state,

            busy: busy

        });
    }

    global.IASRoadRouting = Object.freeze({

        version: VERSION,

        create: create,

        validateResult: validateResult,

        RoutingError: RoutingError

    });

})(
    typeof window !== 'undefined'
        ? window
        : globalThis
);