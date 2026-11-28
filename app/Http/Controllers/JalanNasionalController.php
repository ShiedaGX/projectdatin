<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\Response;

class JalanNasionalController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | IAS GSD.03B1 ROAD API
    |--------------------------------------------------------------------------
    |
    | Dataset referensi jalan nasional Kementerian PU.
    |
    | Hanya untuk visualisasi geospasial.
    | Belum merupakan jaringan routing kendaraan.
    |
    */

    private const FOLDER = 'referensi-jalan-pu';

    private const LEVELS = [
        'lod1',
        'lod2',
        'lod3',
    ];

    private function authorizeDataset(
        Request $request
    ): void {
        abort_unless(
            $request->user() !== null,
            401
        );

        // Penggunaan produksi menunggu konfirmasi
        // izin pemanfaatan data Kementerian PU.

        abort_unless(
            app()->environment(['local', 'testing']),
            403,
            'Dataset jalan belum diaktifkan untuk produksi.'
        );
    }

    private function directory(): string
    {
        return storage_path(
            'app/' . self::FOLDER
        );
    }

    private function loadManifest(): array
    {
        $file = $this->directory() . '/manifest.json';

        abort_unless(
            is_file($file) && is_readable($file),
            503,
            'Dataset jalan nasional belum tersedia.'
        );

        try {
            $manifest = json_decode(
                file_get_contents($file),
                true,
                512,
                JSON_THROW_ON_ERROR
            );
        } catch (\Throwable $exception) {
            abort(
                503,
                'Manifest jalan nasional tidak valid.'
            );
        }

        abort_unless(
            is_array($manifest)
            && isset($manifest['files'])
            && is_array($manifest['files'])
            && isset($manifest['levels'])
            && is_array($manifest['levels']),
            503,
            'Struktur manifest tidak valid.'
        );

        return $manifest;
    }

    private function headers(
        string $contentType
    ): array {
        return [
            'Content-Type' => $contentType,
            'Cache-Control' => 'private, no-store, max-age=0',
            'X-Content-Type-Options' => 'nosniff',
        ];
    }

    public function manifest(
        Request $request
    ): Response {
        $this->authorizeDataset($request);

        $manifest = $this->loadManifest();

        return response()->json(
            $manifest,
            200,
            $this->headers(
                'application/json; charset=utf-8'
            )
        );
    }

    public function geometry(
        Request $request,
        string $level,
        string $province
    ): BinaryFileResponse {
        $this->authorizeDataset($request);

        abort_unless(
            in_array(
                $level,
                self::LEVELS,
                true
            ),
            404
        );

        abort_unless(
            preg_match(
                '/\A[0-9]{2}\z/',
                $province
            ) === 1,
            404
        );

        $relative = sprintf(
            '%s/pu-%s.geojson',
            $level,
            $province
        );

        $manifest = $this->loadManifest();

        // File hanya dapat dibaca jika tercantum
        // dalam manifest yang diizinkan.

        $entry = null;

        foreach ($manifest['files'] as $item) {
            if (
                ($item['file'] ?? null) === $relative
                && ($item['level'] ?? null) === $level
                && (string) ($item['provinceCode'] ?? '') === $province
            ) {
                $entry = $item;
                break;
            }
        }

        abort_if(
            $entry === null,
            404
        );

        $directory = realpath(
            $this->directory()
        );

        $file = realpath(
            $this->directory() . '/' . $relative
        );

        abort_unless(
            $directory !== false
            && $file !== false
            && is_file($file)
            && is_readable($file),
            503,
            'File geometri belum tersedia.'
        );

        // Cegah akses melalui path atau symlink
        // di luar penyimpanan dataset.

        $prefix = rtrim(
            $directory,
            DIRECTORY_SEPARATOR
        ) . DIRECTORY_SEPARATOR;

        abort_unless(
            str_starts_with(
                $file,
                $prefix
            ),
            404
        );

        abort_unless(
            isset($entry['bytes'])
            && filesize($file) === (int) $entry['bytes'],
            503,
            'Integritas ukuran geometri tidak sesuai.'
        );

        return response()->file(
            $file,
            $this->headers(
                'application/geo+json; charset=utf-8'
            )
        );
    }
}