<?php

namespace App\Http\Controllers;

use App\Exceptions\RoutingException;
use App\Models\User;
use App\Services\LandClassificationService;
use App\Services\RoutingService;
use App\Services\RoutingQuotaService;
use App\Support\KonektivitasRegional;
use App\Support\KelayakanGeospasial;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use InvalidArgumentException;

class RoutingController extends Controller
{
    private const MODA_DARAT = 1;
    private const MODA_LAUT = 2;

    public function __construct(
        private RoutingService $routing,
        private LandClassificationService $land
    ) {
    }

    public function calculate(
        Request $request
    ): JsonResponse {

        $user = $request->user();

        if (!$user instanceof User) {
            return $this->error(
                'UNAUTHENTICATED',
                'Silakan masuk terlebih dahulu.',
                401
            );
        }

        // Restrict integration to development environments.
        if (!app()->environment(['local', 'testing'])) {
            return $this->error(
                'ROUTING_ENVIRONMENT_RESTRICTED',
                'Routing belum diaktifkan untuk produksi.',
                403
            );
        }

        if (!config('routing.enabled', false)) {
            return $this->error(
                'ROUTING_DISABLED',
                'Layanan routing belum diaktifkan.',
                503
            );
        }

        $validator = Validator::make(
            $request->all(),
            [
                'access_segment' => ['sometimes','required','in:first,last'],
                'facility_departure_id' => ['required_with:access_segment','integer','min:1'],
                'facility_arrival_id' => ['required_with:access_segment','integer','min:1'],
                'main_relation_id' => ['required_with:access_segment','integer','min:1'],
                'access_radius' => ['required_with:access_segment','numeric','min:0.1','max:1000'],
                'lintasan_asal' => [
                    'sometimes', 'required', 'string', 'max:20',
                    'regex:/^[A-Z0-9]+$/',
                ],
                'lintasan_tujuan' => [
                    'sometimes', 'required', 'string', 'max:20',
                    'regex:/^[A-Z0-9]+$/',
                ],
                'pelabuhan_asal' => [
                    'sometimes', 'required', 'string', 'max:20',
                    'regex:/^[A-Z0-9]+$/',
                ],
                'pelabuhan_tujuan' => [
                    'sometimes', 'required', 'string', 'max:20',
                    'regex:/^[A-Z0-9]+$/',
                ],
                'id_hubungan' => [
                    'bail',
                    'required',
                    'integer',
                    'min:1',
                    'max:' . PHP_INT_MAX,
                ],
            ]
        );

        if ($validator->fails()) {
            return $this->error(
                'INVALID_RELATION_ID',
                'Identitas hubungan tidak valid.',
                422
            );
        }

        // Only accept relation ID and the normal CSRF token.
        $allowed = [
            'id_hubungan',
            'access_segment',
            'facility_departure_id',
            'facility_arrival_id',
            'main_relation_id',
            'access_radius',
            'pelabuhan_asal',
            'pelabuhan_tujuan',
            'lintasan_asal',
            'lintasan_tujuan',
            '_token',
        ];

        $unexpected = array_diff(
            array_keys($request->all()),
            $allowed
        );

        if (count($unexpected) > 0) {
            return $this->error(
                'UNSUPPORTED_REQUEST_FIELDS',
                'Parameter routing tidak didukung.',
                422
            );
        }

        $id = (int) $validator
            ->validated()['id_hubungan'];

        try {
            // Resolve against the existing access-scoped contract.
            $relation = $this->resolveRelation(
                $user,
                $id
            );

            if ($relation === null) {
                return $this->error(
                    'RELATION_NOT_FOUND',
                    'Hubungan tidak tersedia.',
                    404
                );
            }

            $portOrigin = $request->input('pelabuhan_asal');
            $portDestination = $request->input('pelabuhan_tujuan');

            // IAS ACCESS SEGMENT V10A
            $accessFields = ['access_segment','facility_departure_id',
                'facility_arrival_id','main_relation_id','access_radius'];
            $hasAccess = count(array_intersect($accessFields, array_keys($request->all()))) > 0;
            if ($hasAccess) {
                if (!$request->filled('access_segment') || $request->hasAny([
                    'pelabuhan_asal','pelabuhan_tujuan','lintasan_asal','lintasan_tujuan'
                ])) {
                    throw new RoutingException('ACCESS_FIELDS_INVALID', 'Parameter segmen tidak valid.', 422);
                }
                $access = $this->prepareAccessCoordinates($relation, $user, $validator->validated());
                $prepared = $this->prepareRelation($relation, $user, null, null, $access);
            } else {
                $prepared = $this->prepareRelation($relation, $user, $portOrigin, $portDestination);
            }

            // IAS FERRY VALIDATION V22E

            if (
                $portOrigin !== null ||
                $portDestination !== null ||
                $request->has('lintasan_asal') ||
                $request->has('lintasan_tujuan')
            ) {
                $this->validateFerryJourney(
                    $relation,
                    $portOrigin,
                    $portDestination,
                    $request->input('lintasan_asal'),
                    $request->input('lintasan_tujuan')
                );
            }
// No provider request is made before this guard.
            if (
                !config(
                    'routing.external_requests_enabled',
                    false
                )
            ) {
                return $this->error(
                    'EXTERNAL_ROUTING_DISABLED',
                    'Pengiriman koordinat ke provider routing belum diizinkan.',
                    503
                );
            }

            // Reserve quota before provider dispatch.
            // No automatic refund on failure.

            app(RoutingQuotaService::class)->reserve();

            $result = $this->routing->route(
                $prepared['origin'],
                $prepared['destination']
            );

            $result['id_hubungan'] =
                $prepared['id_hubungan'];

            $result['id_moda'] =
                $prepared['id_moda'];

            $result['kategori_geospasial'] =
                $prepared['kategori_geospasial'];

            $result['land_classification'] =
                $prepared['land_classification'];

            $result['is_official_pu_route'] = false;

            return $this->json($result);

        } catch (RoutingException $exception) {

            return $this->json(
                $exception->toArray(),
                $exception->httpStatus()
            );

        } catch (InvalidArgumentException $exception) {

            return $this->error(
                'INVALID_ROUTE_COORDINATES',
                'Koordinat hubungan tidak valid.',
                422
            );
        }
    }

    /**
     * Resolve only relations visible to the authenticated user.
     *
     * Unknown and unauthorized IDs return the same result.
     */
    protected function resolveRelation(
        User $user,
        int $id
    ): ?array {

        foreach (
            KonektivitasRegional::hubunganGeospasial($user)
            as $item
        ) {
            if (
                (int) ($item['id_hubungan'] ?? 0)
                    === $id
            ) {
                return $item;
            }
        }

        return null;
    }

    /**
     * Validate route eligibility without sending external data.
     */
    protected function prepareRelation(
        array $relation,
        User $user,
        ?string $portOrigin = null,
        ?string $portDestination = null,
        ?array $accessCoordinates = null
    ): array {

        $id = (int) ($relation['id_hubungan'] ?? 0);

        if ($id <= 0) {
            throw new RoutingException(
                'INVALID_RELATION',
                'Hubungan geospasial tidak valid.',
                422
            );
        }

        $category =
            $relation['kategori_geospasial'] ?? null;

        $allowedCategories = [
            KelayakanGeospasial::FINAL,
            KelayakanGeospasial::SIAP_REVIEW,
            KelayakanGeospasial::MENUNGGU_SRT,
        ];

        if (!in_array(
            $category,
            $allowedCategories,
            true
        )) {
            throw new RoutingException(
                'RELATION_NOT_ELIGIBLE',
                'Status hubungan belum memenuhi syarat analisis.',
                422
            );
        }

        if (
            $category !== KelayakanGeospasial::FINAL &&
            !KelayakanGeospasial::bolehPraFinal($user)
        ) {
            throw new RoutingException(
                'PREFINAL_ACCESS_DENIED',
                'Analisis pra-final tidak diizinkan.',
                403
            );
        }

        $moda = (int) ($relation['id_moda'] ?? 0);

        if ($moda !== self::MODA_DARAT) {
            throw new RoutingException(
                'ROUTING_MODE_UNSUPPORTED',
                'Routing jaringan jalan hanya tersedia untuk moda darat.',
                422
            );
        }

        $asal = $relation['asal'] ?? null;
        $tujuan = $relation['tujuan'] ?? null;

        if (
            !KonektivitasRegional::punyaKoordinat($asal) ||
            !KonektivitasRegional::punyaKoordinat($tujuan)
        ) {
            throw new RoutingException(
                'INVALID_ROUTE_COORDINATES',
                'Koordinat hubungan tidak valid.',
                422
            );
        }

        $origin = [
            (float) $asal->longitude,
            (float) $asal->latitude,
        ];

        $destination = [
            (float) $tujuan->longitude,
            (float) $tujuan->latitude,
        ];

        if ($origin === $destination) {
            throw new RoutingException(
                'IDENTICAL_COORDINATES',
                'Koordinat asal dan tujuan identik.',
                422
            );
        }

        if ($accessCoordinates !== null) {
            [$origin, $destination] = $accessCoordinates;
        }

        // IAS ROUTING SEGMENT V22B

        if ($portOrigin !== null || $portDestination !== null) {

            $original = $this->land->classify(
                $origin,
                $destination
            );

            if (
                ($original['geographic'] ?? null)
                    !== 'DIFFERENT_LAND_PART'
            ) {
                throw new RoutingException(
                    'SEGMENT_NOT_ELIGIBLE',
                    'Segmen pelabuhan hanya untuk hubungan beda daratan.',
                    422
                );
            }

            // For now, only first and last road segments.
            if ($portOrigin !== null && $portDestination !== null) {
                throw new RoutingException(
                    'INTERMEDIATE_SEGMENT_PENDING',
                    'Routing antarpelabuhan memerlukan validasi lintasan tambahan.',
                    422
                );
            }

            if ($portOrigin !== null) {
                $origin = $this->resolveFerryPort($portOrigin);
            }

            if ($portDestination !== null) {
                $destination = $this->resolveFerryPort($portDestination);
            }
        }

        if ($origin === $destination) {
            throw new RoutingException(
                'IDENTICAL_COORDINATES',
                'Koordinat segmen identik.',
                422
            );
        }

        $classification = $this->land->classifyFerrySegment(
            $origin,
            $destination,
            $portOrigin !== null || ($accessCoordinates['origin_is_port'] ?? false),
            $portDestination !== null || ($accessCoordinates['destination_is_port'] ?? false)
        );

        $geographic =
            $classification['geographic'] ?? 'UNKNOWN';

        if ($geographic === 'DIFFERENT_LAND_PART') {
            throw new RoutingException(
                'CROSS_LAND_ROUTING_PENDING',
                'Hubungan lintas poligon daratan memerlukan analisis lanjutan.',
                422
            );
        }

        if ($geographic !== 'SAME_LAND_PART') {
            throw new RoutingException(
                'LAND_NOT_CONFIRMED',
                'Identitas daratan asal atau tujuan belum dapat dipastikan.',
                422
            );
        }

        return [
            'id_hubungan' => $id,
            'id_moda' => $moda,
            'kategori_geospasial' => $category,
            'origin' => $origin,
            'destination' => $destination,
            'land_classification' => $classification,
        ];
    }

    private function prepareAccessCoordinates(array $road, User $user, array $v): array
    {
        $invalid = static fn () => new RoutingException(
            'ACCESS_SEGMENT_INVALID', 'Segmen atau fasilitas tidak memenuhi syarat analisis.', 422
        );
        $main = $this->resolveRelation($user, (int) $v['main_relation_id']);
        if (!$main || (int) ($road['id_moda'] ?? 0) !== 1 ||
            !in_array((int) ($main['id_moda'] ?? 0), [2,3,4], true) ||
            (int) ($road['id_rute_subsidi'] ?? 0) <= 0 ||
            (int) $road['id_rute_subsidi'] !== (int) ($main['id_rute_subsidi'] ?? 0)) {
            throw $invalid();
        }
        foreach (['asal','tujuan'] as $side) {
            if (!KonektivitasRegional::punyaKoordinat($road[$side] ?? null) ||
                (int) ($road[$side]->id_kab_kota ?? 0) <= 0 ||
                (int) $road[$side]->id_kab_kota !== (int) ($main[$side]->id_kab_kota ?? 0)) {
                throw $invalid();
            }
        }
        $category = $main['kategori_geospasial'] ?? null;
        if (!in_array($category, [KelayakanGeospasial::FINAL,
            KelayakanGeospasial::SIAP_REVIEW, KelayakanGeospasial::MENUNGGU_SRT], true) ||
            ($category !== KelayakanGeospasial::FINAL && !KelayakanGeospasial::bolehPraFinal($user))) {
            throw $invalid();
        }
        $ids = [(int) $v['facility_departure_id'], (int) $v['facility_arrival_id']];
        if ($ids[0] === $ids[1]) throw $invalid();
        $coords = [];
        foreach ($ids as $id) {
            $f = \App\Models\FasilitasTransportasi::query()->where('aktif', true)
                ->where('id_moda', (int) $main['id_moda'])->where('id_fasilitas', $id)->first();
            if (!$f || (int) $f->id_kab_kota <= 0 || str_starts_with((string) $f->referensi_sumber, 'osm:') ||
                (in_array($id, [1,160], true) && $f->sumber_data === 'GeoJSON Tim Statistika (Sementara)') ||
                !is_numeric($f->latitude) || !is_numeric($f->longitude)) throw $invalid();
            $p = [(float) $f->longitude, (float) $f->latitude];
            if (!is_finite($p[0]) || !is_finite($p[1]) || abs($p[0]) > 180 || abs($p[1]) > 90) throw $invalid();
            $coords[] = $p;
        }
        $a = [(float) $road['asal']->longitude, (float) $road['asal']->latitude];
        $b = [(float) $road['tujuan']->longitude, (float) $road['tujuan']->latitude];
        $km = static function ($x,$y) {
            $h = sin(deg2rad($y[1]-$x[1])/2)**2 + cos(deg2rad($x[1]))*cos(deg2rad($y[1]))*sin(deg2rad($y[0]-$x[0])/2)**2;
            return 6371.0088 * 2 * asin(sqrt(max(0,min(1,$h))));
        };
        if ($km($a,$coords[0]) > (float) $v['access_radius'] ||
            $km($coords[1],$b) > (float) $v['access_radius']) throw $invalid();
        // Only the requested road leg is dispatched. No maritime service is inferred.
        $first = $v['access_segment'] === 'first';
        $isSeaPort = (int) $main['id_moda'] === self::MODA_LAUT;

        // Apply the existing bounded coastal classification only to the
        // validated sea-port endpoint; keep original routing coordinates.
        return [
            0 => $first ? $a : $coords[1],
            1 => $first ? $coords[0] : $b,
            'origin_is_port' => $isSeaPort && !$first,
            'destination_is_port' => $isSeaPort && $first,
        ];
    }

    private function resolveFerryPort(string $code): array
    {
        $path = public_path(
            'data/referensi-penyeberangan/pelabuhan-penyeberangan-big.geojson'
        );

        if (!is_readable($path)) {
            throw new RoutingException(
                'FERRY_REFERENCE_UNAVAILABLE',
                'Referensi pelabuhan tidak tersedia.',
                503
            );
        }

        $data = json_decode(file_get_contents($path), true);
        $matches = [];

        foreach (($data['features'] ?? []) as $feature) {

            $p = $feature['properties'] ?? [];

            if (($p['kode'] ?? null) !== $code) {
                continue;
            }

            if (
                !is_numeric($p['lat'] ?? null) ||
                !is_numeric($p['lon'] ?? null)
            ) {
                continue;
            }

            $lat = (float) $p['lat'];
            $lon = (float) $p['lon'];

            if (
                !is_finite($lat) ||
                !is_finite($lon) ||
                abs($lat) > 90 ||
                abs($lon) > 180
            ) {
                continue;
            }

            $matches[] = [$lon, $lat];
        }

        if (count($matches) !== 1) {
            throw new RoutingException(
                'FERRY_PORT_INVALID',
                'Kode pelabuhan tidak valid atau ambigu.',
                422
            );
        }

        return $matches[0];
    }


    private function validateFerryJourney(
        array $relation,
        ?string $portOrigin,
        ?string $portDestination,
        ?string $departure,
        ?string $arrival
    ): void {

        $invalid = static function () {
            return new RoutingException(
                'FERRY_JOURNEY_INVALID',
                'Pasangan lintasan penyeberangan tidak valid.',
                422
            );
        };

        if (
            !$departure ||
            !$arrival ||
            $departure === $arrival ||
            (($portOrigin === null) === ($portDestination === null)) ||
            ($portOrigin !== null && $portOrigin !== $arrival) ||
            ($portDestination !== null && $portDestination !== $departure)
        ) {
            throw $invalid();
        }

        $a = $this->resolveFerryPort($departure);
        $b = $this->resolveFerryPort($arrival);

        $origin = [
            (float) $relation['asal']->longitude,
            (float) $relation['asal']->latitude,
        ];

        $destination = [
            (float) $relation['tujuan']->longitude,
            (float) $relation['tujuan']->latitude,
        ];

        $first = $this->land->classifyFerrySegment(
            $origin, $a, false, true
        );

        $last = $this->land->classifyFerrySegment(
            $b, $destination, true, false
        );

        $crossing = $this->land->classifyFerrySegment(
            $a, $b, true, true
        );

        if (
            $first['geographic'] !== 'SAME_LAND_PART' ||
            $last['geographic'] !== 'SAME_LAND_PART' ||
            $crossing['geographic'] !== 'DIFFERENT_LAND_PART'
        ) {
            throw $invalid();
        }

        $data = json_decode(file_get_contents(public_path(
            'data/referensi-penyeberangan/pelabuhan-penyeberangan-big.geojson'
        )), true);

        $normalize = static fn ($value) =>
            preg_replace('/[^a-z0-9]/', '', strtolower((string) $value));

        $aliases = [];
        $ports = [];

        foreach ($data['features'] ?? [] as $feature) {

            $p = $feature['properties'] ?? [];
            $code = $p['kode'] ?? '';

            $ports[$code] = $p;

            $names = array_merge(
                [$p['namobj'] ?? ''],
                explode('/', $p['namobj'] ?? '')
            );

            foreach ($names as $name) {
                $key = $normalize($name);
                if ($key !== '') {
                    $aliases[$key][$code] = true;
                }
            }
        }

        $resolve = static function ($name, $other)
            use ($normalize, $aliases) {

            $key = $normalize($name);
            $codes = array_keys($aliases[$key] ?? []);

            if (
                $key === 'ketapang' &&
                in_array($normalize($other), ['gilimanuk', 'lembar'], true)
            ) {
                return in_array('KTB', $codes, true) ? 'KTB' : null;
            }

            return count($codes) === 1 ? $codes[0] : null;
        };

        $lines = preg_split(
            '/[,;]/',
            str_replace(
                ["\u{2013}", "\u{2014}"],
                '-',
                $ports[$departure]['lintas'] ?? ''
            )
        );

        foreach ($lines as $line) {

            for ($i = 0; $i < strlen($line); $i++) {

                if ($line[$i] !== '-') continue;

                $left = substr($line, 0, $i);
                $right = substr($line, $i + 1);

                if (
                    $resolve($left, $right) === $departure &&
                    $resolve($right, $left) === $arrival
                ) {
                    return;
                }
            }
        }

        throw $invalid();
    }

    private function error(
        string $code,
        string $message,
        int $status,
        bool $retryable = false
    ): JsonResponse {

        return $this->json([
            'status' => 'error',
            'code' => $code,
            'message' => $message,
            'retryable' => $retryable,
        ], $status);
    }

    private function json(
        array $payload,
        int $status = 200
    ): JsonResponse {

        return response()->json(
            $payload,
            $status,
            [
                'Cache-Control' =>
                    'private, no-store, max-age=0',

                'X-Content-Type-Options' =>
                    'nosniff',
            ]
        );
    }
}