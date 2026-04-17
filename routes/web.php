<?php

use App\Http\Controllers\PublicRegistrationStatusController;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redis;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('landing');

Route::middleware('throttle:public-vendor')->group(function (): void {
    Route::get('/register-vendor', fn () => redirect('/vendor-registration', 301));
    Route::get('/register-vendor/register', fn () => redirect('/vendor-registration', 301));
    Route::get('/register-vendor/register/success', fn () => redirect('/vendor-registration/success', 301));

    Route::get('/vendor', fn () => redirect('/vendor-registration', 301));
    Route::get('/vendor/register', fn () => redirect('/vendor-registration', 301));
    Route::get('/vendor/register/success', fn () => redirect('/vendor-registration/success', 301));

    Route::get('/public/vendor-registration', fn () => redirect('/vendor-registration', 301))
        ->name('public.vendor-registration');

    Route::get('/registration-status', PublicRegistrationStatusController::class)
        ->name('public.registration-status');
});

Route::get('/health', function () {
    $services = [
        'database' => 'up',
        'redis' => app()->environment('testing') ? 'skipped' : 'up',
    ];

    try {
        DB::connection()->getPdo();
    } catch (Throwable $exception) {
        $services['database'] = 'down';
    }

    if (! app()->environment('testing')) {
        try {
            Redis::connection()->ping();
        } catch (Throwable $exception) {
            $services['redis'] = 'down';
        }
    }

    $overallStatus = $services['database'] === 'down'
        ? 'down'
        : (($services['redis'] === 'down') ? 'degraded' : 'ok');

    $exposeDetails = app()->environment(['local', 'testing'])
        || (bool) config('services.sgi.health_expose_details', false);

    $payload = [
        'status' => $overallStatus,
        'timestamp' => now()->toIso8601String(),
    ];

    if ($exposeDetails) {
        $payload['name'] = config('app.name');
        $payload['environment'] = app()->environment();
        $payload['services'] = $services;
    }

    return response()->json($payload, $services['database'] === 'down' ? 503 : 200);
})
    ->middleware('throttle:health')
    ->name('health');
