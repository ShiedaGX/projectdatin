<?php

namespace App\Support;

use InvalidArgumentException;

final class CanonicalJson
{
    /*
    |--------------------------------------------------------------------------
    | CANONICAL JSON VERSI 1
    |--------------------------------------------------------------------------
    |
    | Helper untuk menghasilkan representasi JSON yang konsisten.
    |
    | Aturan:
    |
    | 1. Key associative array diurutkan.
    | 2. Urutan list tetap dipertahankan.
    | 3. Normalisasi dilakukan secara rekursif.
    | 4. Nilai desimal menggunakan string.
    | 5. Unicode tidak diubah menjadi escape sequence.
    | 6. Kesalahan encoding menghasilkan exception.
    |
    */

    public const VERSION = 1;

    /*
    |--------------------------------------------------------------------------
    | NORMALISASI DATA
    |--------------------------------------------------------------------------
    */

    public static function normalize(mixed $value): mixed
    {
        if (is_array($value)) {
            if (array_is_list($value)) {
                return array_map(
                    static fn ($item) =>
                        self::normalize($item),
                    $value
                );
            }

            ksort($value, SORT_STRING);

            foreach ($value as $key => $item) {
                $value[$key] = self::normalize($item);
            }

            return $value;
        }

        if (
            $value === null
            || is_string($value)
            || is_int($value)
            || is_bool($value)
        ) {
            return $value;
        }

        /*
         * Nilai desimal harus menggunakan string
         * untuk menghindari perubahan presisi
         * selama penyimpanan dan pembacaan JSON.
         */

        if (is_float($value)) {
            throw new InvalidArgumentException(
                'Nilai desimal snapshot harus '
                . 'menggunakan string.'
            );
        }

        throw new InvalidArgumentException(
            'Tipe data tidak didukung oleh '
            . 'CanonicalJson: '
            . get_debug_type($value)
        );
    }

    /*
    |--------------------------------------------------------------------------
    | ENCODING JSON
    |--------------------------------------------------------------------------
    */

    public static function encode(array $data): string
    {
        return json_encode(
            self::normalize($data),
            JSON_UNESCAPED_UNICODE
            | JSON_UNESCAPED_SLASHES
            | JSON_THROW_ON_ERROR,
            512
        );
    }

    /*
    |--------------------------------------------------------------------------
    | HASH SHA-256
    |--------------------------------------------------------------------------
    */

    public static function hash(array $data): string
    {
        return hash(
            'sha256',
            self::encode($data)
        );
    }

    /*
    |--------------------------------------------------------------------------
    | VALIDASI FORMAT HASH
    |--------------------------------------------------------------------------
    */

    public static function isValidHash(string $hash): bool
    {
        return preg_match(
            '/\A[a-f0-9]{64}\z/',
            $hash
        ) === 1;
    }

    /*
    |--------------------------------------------------------------------------
    | VERIFIKASI INTEGRITAS
    |--------------------------------------------------------------------------
    */

    public static function verify(
        array $data,
        string $expectedHash
    ): bool {
        if (!self::isValidHash($expectedHash)) {
            return false;
        }

        return hash_equals(
            $expectedHash,
            self::hash($data)
        );
    }
}
