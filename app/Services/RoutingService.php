<?php

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use Illuminate\Contracts\Cache\LockTimeoutException;
use App\Exceptions\RoutingException;
use InvalidArgumentException;
use RuntimeException;

class RoutingService
{
    /**
     * Hitung rute jaringan jalan untuk dua koordinat.
     *
     * Format koordinat: [longitude, latitude].
     */
    /**
     * Routing entry point with optional cache.
     */
    public function route(
        array $origin,
        array $destination
    ): array {

        $startedAt = microtime(true);

        $origin = $this->validateCoordinate($origin);

        $destination = $this->validateCoordinate(
            $destination
        );

        if ($origin === $destination) {
            throw new InvalidArgumentException(
                'Koordinat asal dan tujuan identik.'
            );
        }

        // Validate configuration before reading cache.

        if (!config('routing.enabled', false)) {
            throw new RoutingException(
                'ROUTING_DISABLED',
                'Layanan routing belum diaktifkan.',
                503
            );
        }

        if (config('routing.provider') !== 'ors') {
            throw new RoutingException(
                'PROVIDER_UNSUPPORTED',
                'Routing provider tidak didukung.',
                503
            );
        }

        $apiKey = config('routing.ors.api_key');

        if (
            !is_string($apiKey) ||
            trim($apiKey) === ''
        ) {
            throw new RoutingException(
                'API_NOT_CONFIGURED',
                'Konfigurasi API routing belum tersedia.',
                503
            );
        }

        // Cache is disabled by default.

        if (!config('routing.cache.enabled', false)) {

            $result = $this->executeRoute(
                $origin,
                $destination
            );

            return $this->decorateResult(
                $result,
                'BYPASS',
                $startedAt
            );
        }

        $ttl = max(
            1,
            min(
                86400,
                (int) config(
                    'routing.cache.ttl',
                    86400
                )
            )
        );

        $key = $this->cacheKey(
            $origin,
            $destination
        );

        $lockSeconds = max(
            (int) config(
                'routing.cache.lock_seconds',
                60
            ),
            (int) config(
                'routing.ors.timeout',
                30
            ) + 15
        );

        $lockWait = max(
            0,
            min(
                10,
                (int) config(
                    'routing.cache.lock_wait_seconds',
                    5
                )
            )
        );

        try {

            $cached = Cache::get($key);

            if ($this->validCachedResult($cached)) {

                return $this->decorateResult(
                    $cached,
                    'HIT',
                    $startedAt
                );
            }

            return Cache::lock(
                $key . ':lock',
                $lockSeconds
            )->block(
                $lockWait,
                function () use (
                    $key,
                    $ttl,
                    $origin,
                    $destination,
                    $startedAt
                ) {

                    // Double-check inside lock.

                    $cached = Cache::get($key);

                    if ($this->validCachedResult($cached)) {

                        return $this->decorateResult(
                            $cached,
                            'HIT',
                            $startedAt
                        );
                    }

                    $result = $this->executeRoute(
                        $origin,
                        $destination
                    );

                    // Store successful routes only.

                    if (!Cache::put($key, $result, $ttl)) {
                        throw new RoutingException(
                            'CACHE_WRITE_FAILED',
                            'Hasil routing gagal disimpan sementara.',
                            503,
                            true
                        );
                    }

                    return $this->decorateResult(
                        $result,
                        'MISS',
                        $startedAt
                    );
                }
            );

        } catch (LockTimeoutException $exception) {

            throw new RoutingException(
                'ROUTING_BUSY',
                'Rute sedang diproses. Silakan coba kembali.',
                503,
                true
            );

        } catch (RoutingException $exception) {

            throw $exception;

        } catch (\Throwable $exception) {

            // Do not bypass cache on failure:
            // this could create duplicate API requests.

            throw new RoutingException(
                'CACHE_UNAVAILABLE',
                'Cache routing tidak dapat digunakan.',
                503,
                true
            );
        }
    }

    /**
     * Deterministic, directional, versioned cache key.
     */
    private function cacheKey(
        array $origin,
        array $destination
    ): string {

        $identity = json_encode([
            // IAS ROUTING QUALITY V2

            'schema' => 2,
            'avoid_features' => ['ferries'],
            'extra_info' => ['waytype'],
            'provider' => 'openrouteservice',
            'profile' => 'driving-car',
            'preference' => 'recommended',
            'units' => 'm',
            'endpoint' => config('routing.ors.base_url'),
            'origin' => $origin,
            'destination' => $destination,
        ], JSON_THROW_ON_ERROR);

        return (string) config(
            'routing.cache.prefix',
            'datin:routing:v1'
        ) . ':' . hash('sha256', $identity);
    }

    /**
     * Basic cache schema validation.
     */
    private function validCachedResult($result): bool
    {
        return is_array($result)
            && ($result['status'] ?? null) === 'success'
            && ($result['provider'] ?? null) === 'openrouteservice'
            && ($result['profile'] ?? null) === 'driving-car'
            && ($result['routing_policy'] ?? null) === 'avoid_ferries_v2'
            && is_array($result['quality'] ?? null)
            && array_key_exists('ferry_detected', $result['quality'])
            && $result['quality']['ferry_detected'] !== true
            && ($result['geometry']['type'] ?? null) === 'LineString'
            && is_array($result['geometry']['coordinates'] ?? null)
            && count($result['geometry']['coordinates']) >= 2
            && is_numeric($result['distance_m'] ?? null)
            && $result['distance_m'] > 0
            && is_numeric($result['duration_seconds'] ?? null)
            && $result['duration_seconds'] > 0
            && ($result['is_official_pu_route'] ?? null) === false;
    }

    /**
     * Keep the original calculation time.
     * Report current service execution time separately.
     */
    private function decorateResult(
        array $result,
        string $cacheStatus,
        float $startedAt
    ): array {

        $result['cache_status'] = $cacheStatus;

        $result['cached'] = $cacheStatus === 'HIT';

        $result['served_at'] = now()->toIso8601String();

        $result['service_time_ms'] = (int) round(
            (microtime(true) - $startedAt) * 1000
        );

        return $result;
    }

    /**
     * Convert provider errors into structured exceptions.
     */
    private function executeRoute(
        array $origin,
        array $destination
    ): array {

        try {

            return $this->requestRoute(
                $origin,
                $destination
            );

        } catch (RoutingException $exception) {

            throw $exception;

        } catch (InvalidArgumentException $exception) {

            // Inputs were validated before this method.
            // Invalid coordinates here originate from the response.

            throw new RoutingException(
                'INVALID_PROVIDER_RESPONSE',
                'Titik geometri routing tidak valid.',
                502
            );

        } catch (RuntimeException $exception) {

            $message = $exception->getMessage();

            $metadata = match ($message) {

                'Koneksi layanan routing gagal atau timeout.'
                    => ['PROVIDER_CONNECTION_FAILED', 503, true],

                'Permintaan routing tidak valid.'
                    => ['PROVIDER_BAD_REQUEST', 422, false],

                'Autentikasi atau akses routing ditolak.'
                    => ['PROVIDER_AUTH_FAILED', 503, false],

                'Endpoint atau rute tidak ditemukan.'
                    => ['ROUTE_OR_ENDPOINT_NOT_FOUND', 502, false],

                'Ukuran permintaan routing terlalu besar.'
                    => ['PROVIDER_REQUEST_TOO_LARGE', 422, false],

                'Batas kuota layanan routing tercapai.'
                    => ['PROVIDER_RATE_LIMIT', 429, true],

                'Layanan routing sedang mengalami gangguan.'
                    => ['PROVIDER_UNAVAILABLE', 503, true],

                'Respons routing bukan JSON yang valid.',
                'FeatureCollection routing tidak valid.',
                'Feature routing tidak valid.',
                'Geometri routing tidak valid.',
                'Titik geometri routing tidak valid.',
                'Ringkasan jarak dan durasi tidak valid.',
                'Jarak atau durasi routing tidak valid.'
                    => ['INVALID_PROVIDER_RESPONSE', 502, false],

                default => ['ROUTING_FAILED', 502, false],

            };

            [$code, $status, $retryable] = $metadata;

            throw new RoutingException(
                $code,
                $code === 'ROUTING_FAILED'
                    ? 'Layanan routing gagal.'
                    : $message,
                $status,
                $retryable
            );

        } catch (\Throwable $exception) {

            throw new RoutingException(
                'ROUTING_FAILED',
                'Layanan routing gagal.',
                502
            );
        }
    }

    private function requestRoute(
        array $origin,
        array $destination
    ): array {
        $origin = $this->validateCoordinate($origin);

        $destination = $this->validateCoordinate(
            $destination
        );

        if ($origin === $destination) {
            throw new InvalidArgumentException(
                'Koordinat asal dan tujuan identik.'
            );
        }

        if (!config('routing.enabled', false)) {
            throw new RuntimeException(
                'Layanan routing belum diaktifkan.'
            );
        }

        if (config('routing.provider') !== 'ors') {
            throw new RuntimeException(
                'Routing provider tidak didukung.'
            );
        }

        $apiKey = config('routing.ors.api_key');

        if (
            !is_string($apiKey) ||
            trim($apiKey) === ''
        ) {
            throw new RuntimeException(
                'Konfigurasi API routing belum tersedia.'
            );
        }

        $profile = 'driving-car';

        $baseUrl = rtrim(
            (string) config('routing.ors.base_url'),
            '/'
        );

        $endpoint = $baseUrl
            . '/'
            . $profile
            . '/geojson';

        $startedAt = microtime(true);

        try {

            $response = Http::withHeaders([
                'Authorization' => $apiKey,
                'Accept' => 'application/geo+json, application/json',
            ])
                ->asJson()
                ->withoutRedirecting()
                ->connectTimeout(
                    (int) config(
                        'routing.ors.connect_timeout',
                        10
                    )
                )
                ->timeout(
                    (int) config(
                        'routing.ors.timeout',
                        30
                    )
                )
                ->post($endpoint, [

                    'coordinates' => [
                        $origin,
                        $destination,
                    ],

                    'instructions' => false,

                    'units' => 'm',

                    'preference' => 'recommended',

                    'options' => [
                        'avoid_features' => ['ferries'],
                    ],

                    'extra_info' => [
                        'waytype',
                    ],

                ]);

        } catch (ConnectionException $exception) {

            throw new RuntimeException(
                'Koneksi layanan routing gagal atau timeout.'
            );

        }

        $elapsedMs = (int) round(
            (microtime(true) - $startedAt) * 1000
        );

        if (!$response->successful()) {

            throw new RuntimeException(
                $this->httpErrorMessage(
                    $response->status()
                )
            );

        }

        $payload = $response->json();

        if (!is_array($payload)) {

            throw new RuntimeException(
                'Respons routing bukan JSON yang valid.'
            );

        }

        return $this->normalizeResponse(
            $payload,
            $origin,
            $destination,
            $profile,
            $elapsedMs
        );
    }

    /**
     * Validasi koordinat WGS84.
     */
    private function validateCoordinate(
        array $coordinate
    ): array {

        if (
            count($coordinate) !== 2 ||
            !array_key_exists(0, $coordinate) ||
            !array_key_exists(1, $coordinate) ||
            !is_numeric($coordinate[0]) ||
            !is_numeric($coordinate[1])
        ) {
            throw new InvalidArgumentException(
                'Koordinat harus berupa longitude dan latitude.'
            );
        }

        $longitude = (float) $coordinate[0];
        $latitude = (float) $coordinate[1];

        if (
            !is_finite($longitude) ||
            !is_finite($latitude) ||
            $longitude < -180 ||
            $longitude > 180 ||
            $latitude < -90 ||
            $latitude > 90
        ) {
            throw new InvalidArgumentException(
                'Koordinat berada di luar rentang WGS84.'
            );
        }

        return [
            $longitude,
            $latitude,
        ];
    }

    /**
     * Normalisasi respons provider.
     */
    private function geographicDistanceMeters(
        array $origin,
        array $destination
    ): float {

        $lat1 = deg2rad((float) $origin[1]);
        $lat2 = deg2rad((float) $destination[1]);

        $deltaLat = $lat2 - $lat1;

        $deltaLon = deg2rad(
            (float) $destination[0] -
            (float) $origin[0]
        );

        $a = sin($deltaLat / 2) ** 2
            + cos($lat1)
            * cos($lat2)
            * sin($deltaLon / 2) ** 2;

        $a = max(0.0, min(1.0, $a));

        return 6371008.8
            * 2
            * asin(sqrt($a));
    }

    private function evaluateRouteQuality(
        array $feature,
        array $origin,
        array $destination,
        float $distance
    ): array {

        $straight = $this->geographicDistanceMeters(
            $origin,
            $destination
        );

        $ratio = $straight > 0
            ? $distance / $straight
            : null;

        // Batas screening internal IAS.
        // Bukan standar resmi kelayakan transportasi.

        $category = match (true) {

            $ratio === null => 'UNKNOWN',

            $ratio < 1 => 'DISTANCE_REVIEW',

            $ratio <= 1.5 => 'LOW',

            $ratio <= 2.5 => 'MODERATE',

            $ratio <= 4 => 'HIGH',

            default => 'VERY_HIGH',
        };

        $waytype =
            $feature['properties']['extras']['waytype']
            ?? [];

        $values = $waytype['values'] ?? [];

        $summary = $waytype['summary'] ?? [];

        $ferryDetected = null;

        $validSegments = 0;

        if (is_array($values)) {

            foreach ($values as $segment) {

                if (
                    !is_array($segment) ||
                    !is_numeric($segment[2] ?? null)
                ) {
                    continue;
                }

                $validSegments++;

                if ((float) $segment[2] === 9.0) {

                    $ferryDetected = true;

                    break;

                }

            }

        }

        if (is_array($summary)) {

            foreach ($summary as $item) {

                if (
                    is_array($item) &&
                    is_numeric($item['value'] ?? null) &&
                    (float) $item['value'] === 9.0 &&
                    (float) ($item['distance'] ?? 0) > 0
                ) {

                    $ferryDetected = true;

                    break;

                }

            }

        }

        if ($ferryDetected !== true && $validSegments > 0) {

            $ferryDetected = false;

        }

        $reviewRequired =
            $ferryDetected !== false
            || in_array(
                $category,
                [
                    'UNKNOWN',
                    'DISTANCE_REVIEW',
                    'HIGH',
                    'VERY_HIGH',
                ],
                true
            );

        return [

            'straight_distance_m' =>
                round($straight, 2),

            'straight_distance_km' =>
                round($straight / 1000, 3),

            'detour_ratio' =>
                $ratio !== null
                    ? round($ratio, 4)
                    : null,

            'detour_category' => $category,

            'additional_distance_km' =>
                round(($distance - $straight) / 1000, 3),

            'ferry_avoidance_requested' => true,

            'waytype_available' => $validSegments > 0,

            'ferry_detected' => $ferryDetected,

            'requires_review' => $reviewRequired,

            'operational_feasibility_verified' => false,

            'screening_version' => 'ias_v1',

        ];

    }

    private function normalizeResponse(
        array $payload,
        array $origin,
        array $destination,
        string $profile,
        int $elapsedMs
    ): array {

        if (
            ($payload['type'] ?? null)
                !== 'FeatureCollection' ||
            !is_array($payload['features'] ?? null) ||
            empty($payload['features'])
        ) {
            throw new RuntimeException(
                'FeatureCollection routing tidak valid.'
            );
        }

        $feature = $payload['features'][0];

        if (!is_array($feature)) {
            throw new RuntimeException(
                'Feature routing tidak valid.'
            );
        }

        $geometry = $feature['geometry'] ?? [];

        $coordinates = $geometry['coordinates'] ?? [];

        if (
            ($geometry['type'] ?? null)
                !== 'LineString' ||
            !is_array($coordinates) ||
            count($coordinates) < 2
        ) {
            throw new RuntimeException(
                'Geometri routing tidak valid.'
            );
        }

        $normalizedCoordinates = [];

        foreach ($coordinates as $coordinate) {

            if (!is_array($coordinate)) {
                throw new RuntimeException(
                    'Titik geometri routing tidak valid.'
                );
            }

            $normalizedCoordinates[] =
                $this->validateCoordinate($coordinate);

        }

        $summary =
            $feature['properties']['summary'] ?? [];

        if (
            !is_numeric($summary['distance'] ?? null) ||
            !is_numeric($summary['duration'] ?? null)
        ) {
            throw new RuntimeException(
                'Ringkasan jarak dan durasi tidak valid.'
            );
        }

        $distance = (float) $summary['distance'];
        $duration = (float) $summary['duration'];

        if (
            !is_finite($distance) ||
            !is_finite($duration) ||
            $distance <= 0 ||
            $duration <= 0
        ) {
            throw new RuntimeException(
                'Jarak atau durasi routing tidak valid.'
            );
        }

        $quality = $this->evaluateRouteQuality(
            $feature,
            $origin,
            $destination,
            $distance
        );

        if ($quality['ferry_detected'] === true) {

            throw new RuntimeException(
                'Hasil routing masih mengandung segmen feri atau shuttle train. Rute memerlukan evaluasi antarmoda.'
            );

        }

        return [

            'status' => 'success',

            'routing_policy' => 'avoid_ferries_v2',

            'quality' => $quality,

            'provider' => 'openrouteservice',

            'profile' => $profile,

            'route_type' => 'road_network',

            'is_official_pu_route' => false,

            'origin' => $origin,

            'destination' => $destination,

            'distance_m' => $distance,

            'distance_km' => round(
                $distance / 1000,
                3
            ),

            'duration_seconds' => $duration,

            'duration_minutes' => round(
                $duration / 60,
                2
            ),

            'coordinate_count' => count(
                $normalizedCoordinates
            ),

            'geometry' => [

                'type' => 'LineString',

                'coordinates' =>
                    $normalizedCoordinates,

            ],

            'response_time_ms' => $elapsedMs,

            'attribution' =>
                $payload['metadata']['attribution']
                ?? 'openrouteservice.org by HeiGIT | Map data OpenStreetMap contributors',

            'calculated_at' => now()->toIso8601String(),

        ];
    }

    /**
     * Pesan error aman tanpa body respons atau API key.
     */
    private function httpErrorMessage(
        int $status
    ): string {

        return match ($status) {

            400 => 'Permintaan routing tidak valid.',

            401, 403 =>
                'Autentikasi atau akses routing ditolak.',

            404 =>
                'Endpoint atau rute tidak ditemukan.',

            413 =>
                'Ukuran permintaan routing terlalu besar.',

            429 =>
                'Batas kuota layanan routing tercapai.',

            500, 502, 503, 504 =>
                'Layanan routing sedang mengalami gangguan.',

            default =>
                'Layanan routing gagal. HTTP ' . $status,

        };
    }
}