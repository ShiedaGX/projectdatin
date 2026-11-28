<?php

namespace App\Services;

use App\Exceptions\RoutingException;

final class LandClassificationService
{
    private const SOURCE = 'Natural Earth 1:10m Land';

    private const VERSION = 'v5.1.2';

    private const SHA256 =
        'D385104DB01FC3EE3A7543CB3BEF9BE0431AEB347F6F6BB0E84BEAF3A7F67B95';

    private const POLYGON_COUNT = 633;

    private const POINT_COUNT = 122252;

    private const EPSILON = 1e-10;

    private ?array $rows = null;

    /**
     * Read and validate the same reference used by GSD.05.
     */
    public function load(): array
    {
        if ($this->rows !== null) {
            return $this->rows;
        }

        $path = public_path(
            'data/referensi-daratan/'
            . 'land-reference-indonesia.geojson'
        );

        if (!is_file($path) || !is_readable($path)) {
            throw $this->referenceError();
        }

        $raw = file_get_contents($path);

        if (
            !is_string($raw) ||
            strtoupper(hash('sha256', $raw))
                !== self::SHA256
        ) {
            throw $this->referenceError();
        }

        try {
            $data = json_decode(
                $raw,
                true,
                512,
                JSON_THROW_ON_ERROR
            );
        } catch (\Throwable $e) {
            throw $this->referenceError();
        }

        $features = $data['features'] ?? null;

        if (
            ($data['type'] ?? null)
                !== 'FeatureCollection' ||
            !is_array($features) ||
            count($features) !== self::POLYGON_COUNT
        ) {
            throw $this->referenceError();
        }

        $rows = [];
        $ids = [];
        $pointCount = 0;

        foreach ($features as $feature) {

            $id = $feature['properties']['land_part_id']
                ?? null;

            $polygon =
                $feature['geometry']['coordinates']
                ?? null;

            if (
                !is_string($id) ||
                preg_match('/\ANE-\d+-\d+\z/', $id) !== 1 ||
                isset($ids[$id]) ||
                ($feature['geometry']['type'] ?? null)
                    !== 'Polygon' ||
                !is_array($polygon) ||
                count($polygon) === 0
            ) {
                throw $this->referenceError();
            }

            $ids[$id] = true;

            foreach ($polygon as $ring) {

                if (!is_array($ring) || count($ring) < 4) {
                    throw $this->referenceError();
                }

                foreach ($ring as $coordinate) {

                    if (!$this->validGeometryPoint($coordinate)) {
                        throw $this->referenceError();
                    }
                }

                $first = $ring[0];
                $last = $ring[count($ring) - 1];

                if (
                    (float) $first[0] !== (float) $last[0] ||
                    (float) $first[1] !== (float) $last[1]
                ) {
                    throw $this->referenceError();
                }

                $pointCount += count($ring);
            }

            $rows[] = [
                'id' => $id,
                'bbox' => $this->bbox($polygon[0]),
                'polygon' => $polygon,
            ];
        }

        if ($pointCount !== self::POINT_COUNT) {
            throw $this->referenceError();
        }

        return $this->rows = $rows;
    }

    /**
     * Identify one coordinate [longitude, latitude].
     */
    public function locate(array $coordinate): array
    {
        $point = $this->normalizePoint($coordinate);

        if ($point === null) {
            return [
                'status' => 'INVALID_COORDINATE',
                'id' => null,
            ];
        }

        [$x, $y] = $point;

        $matches = [];
        $boundary = false;

        foreach ($this->load() as $row) {

            $b = $row['bbox'];

            if (
                $x < $b[0] ||
                $y < $b[1] ||
                $x > $b[2] ||
                $y > $b[3]
            ) {
                continue;
            }

            $result = $this->inPolygon(
                $point,
                $row['polygon']
            );

            if ($result === 2) {
                $boundary = true;
            } elseif ($result === 1) {
                $matches[] = $row['id'];
            }
        }

        if ($boundary || count($matches) > 1) {
            return [
                'status' => 'AMBIGUOUS',
                'id' => null,
            ];
        }

        if (count($matches) === 1) {
            return [
                'status' => 'IDENTIFIED',
                'id' => $matches[0],
            ];
        }

        return [
            'status' => 'NOT_IDENTIFIED',
            'id' => null,
        ];
    }

    /**
     * Compare land polygons without assuming road connectivity.
     */
    public function classify(
        array $origin,
        array $destination
    ): array {

        $asal = $this->locate($origin);
        $tujuan = $this->locate($destination);

        $geographic = 'UNKNOWN';

        if (
            $asal['status'] === 'IDENTIFIED' &&
            $tujuan['status'] === 'IDENTIFIED'
        ) {
            $geographic = $asal['id'] === $tujuan['id']
                ? 'SAME_LAND_PART'
                : 'DIFFERENT_LAND_PART';
        }

        return [
            'geographic' => $geographic,
            'asal' => $asal,
            'tujuan' => $tujuan,
            'source' => self::SOURCE,
            'version' => self::VERSION,

            // Classification alone cannot confirm a road route.
            'routingReady' => false,
            'crossingRequired' => null,
        ];
    }


    // IAS FERRY COASTAL V22C
    public function locateFerryPort(array $coordinate): array
    {
        $direct = $this->locate($coordinate);

        if ($direct['status'] !== 'NOT_IDENTIFIED') {
            return $direct;
        }

        $point = $this->normalizePoint($coordinate);

        if ($point === null) {
            return $direct;
        }

        [$x, $y] = $point;

        $sx = 111.32 * cos(deg2rad($y));
        $sy = 111.32;

        $nearest = INF;
        $second = INF;
        $best = null;

        foreach ($this->load() as $row) {

            $ring = $row['polygon'][0];
            $minimum = INF;

            for ($i = 1; $i < count($ring); $i++) {

                $a = $ring[$i - 1];
                $b = $ring[$i];

                $ax = ($a[0] - $x) * $sx;
                $ay = ($a[1] - $y) * $sy;

                $bx = ($b[0] - $x) * $sx;
                $by = ($b[1] - $y) * $sy;

                $dx = $bx - $ax;
                $dy = $by - $ay;

                $length = $dx * $dx + $dy * $dy;

                $t = $length > 0
                    ? max(0, min(1,
                        -($ax * $dx + $ay * $dy) / $length
                    ))
                    : 0;

                $distance = hypot(
                    $ax + $t * $dx,
                    $ay + $t * $dy
                );

                $minimum = min($minimum, $distance);
            }

            if ($minimum < $nearest) {

                $second = $nearest;
                $nearest = $minimum;
                $best = $row['id'];

            } elseif ($minimum < $second) {

                $second = $minimum;
            }
        }

        if (
            $best !== null &&
            $nearest <= 3 &&
            $second - $nearest >= 0.5
        ) {
            return [
                'status' => 'IDENTIFIED',
                'id' => $best,
                'method' => 'COASTAL_SNAP',
                'distance_km' => round($nearest, 3),
            ];
        }

        return $direct;
    }

    public function classifyFerrySegment(
        array $origin,
        array $destination,
        bool $originIsPort,
        bool $destinationIsPort
    ): array {

        $result = $this->classify($origin, $destination);

        $a = $originIsPort
            ? $this->locateFerryPort($origin)
            : $result['asal'];

        $b = $destinationIsPort
            ? $this->locateFerryPort($destination)
            : $result['tujuan'];

        $result['asal'] = $a;
        $result['tujuan'] = $b;
        $result['geographic'] = 'UNKNOWN';

        if (
            $a['status'] === 'IDENTIFIED' &&
            $b['status'] === 'IDENTIFIED'
        ) {
            $result['geographic'] = $a['id'] === $b['id']
                ? 'SAME_LAND_PART'
                : 'DIFFERENT_LAND_PART';
        }

        return $result;
    }

    // END IAS FERRY COASTAL V22C

    public function referenceInfo(): array
    {
        $rows = $this->load();

        return [
            'source' => self::SOURCE,
            'version' => self::VERSION,
            'sha256' => self::SHA256,
            'polygons' => count($rows),
            'points' => self::POINT_COUNT,
        ];
    }

    private function normalizePoint(array $point): ?array
    {
        if (
            count($point) !== 2 ||
            !array_key_exists(0, $point) ||
            !array_key_exists(1, $point) ||
            !is_numeric($point[0]) ||
            !is_numeric($point[1])
        ) {
            return null;
        }

        $point = [
            (float) $point[0],
            (float) $point[1],
        ];

        return $this->validGeometryPoint($point)
            ? $point
            : null;
    }

    private function validGeometryPoint($point): bool
    {
        return is_array($point)
            && count($point) >= 2
            && isset($point[0], $point[1])
            && (is_int($point[0]) || is_float($point[0]))
            && (is_int($point[1]) || is_float($point[1]))
            && is_finite((float) $point[0])
            && is_finite((float) $point[1])
            && abs($point[0]) <= 180
            && abs($point[1]) <= 90;
    }

    private function bbox(array $ring): array
    {
        $bbox = [INF, INF, -INF, -INF];

        foreach ($ring as $point) {
            $bbox[0] = min($bbox[0], $point[0]);
            $bbox[1] = min($bbox[1], $point[1]);
            $bbox[2] = max($bbox[2], $point[0]);
            $bbox[3] = max($bbox[3], $point[1]);
        }

        return $bbox;
    }

    private function onSegment(
        array $p,
        array $a,
        array $b
    ): bool {

        $dx = $b[0] - $a[0];
        $dy = $b[1] - $a[1];

        $px = $p[0] - $a[0];
        $py = $p[1] - $a[1];

        $length = $dx * $dx + $dy * $dy;

        if ($length == 0.0) {
            return hypot($px, $py) < self::EPSILON;
        }

        $t = ($px * $dx + $py * $dy) / $length;

        if ($t < 0 || $t > 1) {
            return false;
        }

        return hypot(
            $px - $t * $dx,
            $py - $t * $dy
        ) < self::EPSILON;
    }

    /**
     * 0 = outside, 1 = inside, 2 = boundary.
     */
    private function inRing(
        array $point,
        array $ring
    ): int {

        $inside = false;

        [$x, $y] = $point;

        $count = count($ring);

        for ($i = 0, $j = $count - 1;
             $i < $count;
             $j = $i++) {

            $a = $ring[$i];
            $b = $ring[$j];

            if ($this->onSegment($point, $a, $b)) {
                return 2;
            }

            if (
                (($a[1] > $y) !== ($b[1] > $y)) &&
                $x < (
                    ($b[0] - $a[0]) *
                    ($y - $a[1]) /
                    ($b[1] - $a[1]) +
                    $a[0]
                )
            ) {
                $inside = !$inside;
            }
        }

        return $inside ? 1 : 0;
    }

    private function inPolygon(
        array $point,
        array $polygon
    ): int {

        $outer = $this->inRing(
            $point,
            $polygon[0]
        );

        if ($outer !== 1) {
            return $outer;
        }

        for ($i = 1; $i < count($polygon); $i++) {

            $hole = $this->inRing(
                $point,
                $polygon[$i]
            );

            if ($hole === 2) {
                return 2;
            }

            if ($hole === 1) {
                return 0;
            }
        }

        return 1;
    }

    private function referenceError(): RoutingException
    {
        return new RoutingException(
            'LAND_REFERENCE_INVALID',
            'Referensi klasifikasi daratan tidak tersedia atau tidak valid.',
            503,
            false
        );
    }
}