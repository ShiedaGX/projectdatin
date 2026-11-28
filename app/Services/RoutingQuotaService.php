<?php

namespace App\Services;

use App\Exceptions\RoutingException;
use Illuminate\Contracts\Cache\LockTimeoutException;
use Illuminate\Support\Facades\Cache;

final class RoutingQuotaService
{
    /**
     * Reserve one routing dispatch.
     *
     * Conservative accounting: failed requests are not refunded.
     */
    public function reserve(): array
    {
        $limit = (int) config(
            'routing.limits.global_per_day',
            100
        );

        if ($limit <= 0) {
            throw new RoutingException(
                'GLOBAL_QUOTA_DISABLED',
                'Anggaran routing global belum tersedia.',
                503,
                false
            );
        }

        $prefix = (string) config(
            'routing.limits.quota_prefix',
            'datin:routing:quota:v1'
        );

        try {
            $now = now('UTC');

            $day = $now->format('Y-m-d');

            $key = $prefix . ':' . $day;

            $lockSeconds = max(
                10,
                (int) config(
                    'routing.limits.lock_seconds',
                    15
                )
            );

            $waitSeconds = max(
                1,
                min(
                    5,
                    (int) config(
                        'routing.limits.lock_wait_seconds',
                        3
                    )
                )
            );

            return Cache::lock(
                $prefix . ':lock',
                $lockSeconds
            )->block(
                $waitSeconds,
                function () use (
                    $prefix,
                    $limit
                ) {
                    // Resolve the day again after acquiring lock.
                    $now = now('UTC');

                    $day = $now->format('Y-m-d');

                    $key = $prefix . ':' . $day;

                    $reset = $now->copy()
                        ->addDay()
                        ->startOfDay();

                    $used = Cache::get($key, 0);

                    if (!is_int($used) || $used < 0) {
                        throw new RoutingException(
                            'GLOBAL_QUOTA_INVALID',
                            'Status anggaran routing tidak valid.',
                            503,
                            false
                        );
                    }

                    if ($used >= $limit) {
                        throw new RoutingException(
                            'GLOBAL_QUOTA_EXCEEDED',
                            'Batas routing harian DATIN telah tercapai.',
                            429,
                            true
                        );
                    }

                    $next = $used + 1;

                    if (!Cache::put(
                        $key,
                        $next,
                        $reset
                    )) {
                        throw new RoutingException(
                            'GLOBAL_QUOTA_WRITE_FAILED',
                            'Anggaran routing gagal diperbarui.',
                            503,
                            true
                        );
                    }

                    return [
                        'limit' => $limit,
                        'used' => $next,
                        'remaining' => max(
                            0,
                            $limit - $next
                        ),
                        'reset_at' =>
                            $reset->toIso8601String(),
                    ];
                }
            );

        } catch (LockTimeoutException $exception) {

            throw new RoutingException(
                'GLOBAL_QUOTA_BUSY',
                'Sistem routing sedang sibuk.',
                503,
                true
            );

        } catch (RoutingException $exception) {

            throw $exception;

        } catch (\Throwable $exception) {

            // Fail closed: never dispatch without quota protection.
            throw new RoutingException(
                'GLOBAL_QUOTA_UNAVAILABLE',
                'Pengendalian kuota routing tidak tersedia.',
                503,
                true
            );
        }
    }
}