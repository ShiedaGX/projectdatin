<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Route;

class RouteServiceProvider extends ServiceProvider
{
    /**
     * The path to your application's "home" route.
     *
     * Typically, users are redirected here after authentication.
     *
     * @var string
     */
    public const HOME = '/home';

    /**
     * Define your route model bindings, pattern filters, and other route configuration.
     */
    public function boot(): void
    {
        RateLimiter::for('api', function (Request $request) {
            return Limit::perMinute(60)->by($request->user()?->id ?: $request->ip());
        });

        // IAS GSD.06 - routing endpoint rate limiting.

        RateLimiter::for(
            'datin-routing',
            function (Request $request) {

                $identity = $request->user()
                    ? 'user:' . $request->user()->getAuthIdentifier()
                    : 'ip:' . $request->ip();

                $response = static function (
                    Request $request,
                    array $headers
                ) {
                    return response()->json([
                        'status' => 'error',
                        'code' => 'USER_RATE_LIMIT',
                        'message' =>
                            'Terlalu banyak permintaan routing. Silakan coba kembali.',
                        'retryable' => true,
                    ], 429, array_merge(
                        $headers,
                        [
                            'Cache-Control' => 'private, no-store',
                            'X-Content-Type-Options' => 'nosniff',
                        ]
                    ));
                };

                return [
                    Limit::perMinute(
                        max(1, (int) config(
                            'routing.limits.user_per_minute',
                            5
                        ))
                    )
                        ->by('minute:' . $identity)
                        ->response($response),

                    Limit::perHour(
                        max(1, (int) config(
                            'routing.limits.user_per_hour',
                            30
                        ))
                    )
                        ->by('hour:' . $identity)
                        ->response($response),
                ];
            }
        );

        $this->routes(function () {
            Route::middleware('api')
                ->prefix('api')
                ->group(base_path('routes/api.php'));

            Route::middleware('web')
                ->group(base_path('routes/web.php'));
        });
    }
}
