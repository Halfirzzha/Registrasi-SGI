<?php

namespace App\Providers;

use App\Events\VendorRegistered;
use App\Jobs\ProcessVendorRegisteredSideEffects;
use App\Support\Filament\FilamentImageOptimizer;
use Illuminate\Auth\Events\Failed;
use Illuminate\Auth\Events\Logout;
use Illuminate\Http\Request;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->app->booted(static function (): void {
            FilamentImageOptimizer::registerMacros();
        });

        $this->registerRateLimiters();
        $this->registerAuthActivityListeners();
        $this->registerVendorEventListeners();
    }

    /**
     * Register route and panel rate limiters in one place.
     *
     * These limiters are stateless and safe for Octane worker reuse.
     */
    protected function registerRateLimiters(): void
    {
        $backofficeRateLimit = max(1, (int) config('services.sgi.backoffice_rate_limit_per_minute', 180));
        $publicVendorRateLimit = max(1, (int) config('services.sgi.public_vendor_rate_limit_per_minute', 45));
        $healthRateLimit = max(1, (int) config('services.sgi.health_rate_limit_per_minute', 30));

        RateLimiter::for('backoffice', static function (Request $request) use ($backofficeRateLimit): Limit {
            $identifier = (string) ($request->user()?->getAuthIdentifier() ?? $request->ip());

            return Limit::perMinute($backofficeRateLimit)->by($identifier);
        });

        RateLimiter::for('public-vendor', static function (Request $request) use ($publicVendorRateLimit): Limit {
            return Limit::perMinute($publicVendorRateLimit)->by((string) $request->ip());
        });

        RateLimiter::for('health', static function (Request $request) use ($healthRateLimit): Limit {
            return Limit::perMinute($healthRateLimit)->by((string) $request->ip());
        });
    }

    protected function registerVendorEventListeners(): void
    {
        Event::listen(VendorRegistered::class, static function (VendorRegistered $event): void {
            try {
                ProcessVendorRegisteredSideEffects::dispatch((int) $event->vendor->getKey())
                    ->onQueue((string) config('services.sgi.vendor_side_effects_queue', 'notifications'))
                    ->afterResponse();
            } catch (\Throwable $exception) {
                // Side-effects queueing must never break successful vendor registration.
                Log::channel('security')->error('[VendorRegistered] Failed to dispatch side-effects job: '.$exception->getMessage(), [
                    'vendor_code' => $event->vendor->code ?? null,
                ]);
            }
        });
    }

    protected function registerAuthActivityListeners(): void
    {
        // Login berhasil TIDAK ditangani di sini.
        // Dilakukan langsung di Login::authenticate() agar bisa
        // mengakses form data ($data['access_consent']) dan session ID fresh
        // setelah session()->regenerate(). Listener fires sebelum keduanya ada.

        Event::listen(Logout::class, static function (Logout $event): void {
            // Skip logging when this logout was triggered by a rejected login
            // (blocked/inactive account). The user was never really "logged in",
            // and the auth.rejected event was already logged by ensureAccountIsAllowed().
            if (request()->attributes->get('_auth_rejected')) {
                return;
            }

            if (! $event->user instanceof \Illuminate\Database\Eloquent\Model) {
                return;
            }

            try {
                $metadata = self::buildDeviceMetadata(request());

                activity()
                    ->causedBy($event->user)
                    ->performedOn($event->user)
                    ->tap(static fn ($log) => $log->event = 'auth.logout')
                    ->withProperties([
                        'summary'    => 'User logout dari backoffice',
                        'session_id' => session()->getId(),
                        'device'     => $metadata,
                    ])
                    ->log('Logout dari backoffice');
            } catch (\Throwable) {
                //
            }
        });

        Event::listen(Failed::class, static function (Failed $event): void {
            try {
                $metadata = self::buildDeviceMetadata(request());
                $causer   = $event->user;
                $builder  = activity();

                if ($causer instanceof \Illuminate\Database\Eloquent\Model) {
                    $builder = $builder->causedBy($causer)->performedOn($causer);
                }

                $builder
                    ->tap(static fn ($log) => $log->event = 'auth.failed')
                    ->withProperties([
                        'summary'    => 'Percobaan login gagal',
                        'credential' => [
                            'login' => $event->credentials['email']
                                ?? $event->credentials['username']
                                ?? null,
                        ],
                        'session_id' => session()->getId(),
                        'device'     => $metadata,
                    ])
                    ->log('Login gagal');

                $loginValue = (string) ($event->credentials['email']
                    ?? $event->credentials['username']
                    ?? '');

                Log::channel('security')->warning('[AuthFailed] Percobaan login gagal.', [
                    'guard' => $event->guard,
                    'login' => filled($loginValue) ? Str::mask($loginValue, '*', 2) : null,
                    'ip' => request()->ip(),
                    'session_id' => session()->getId(),
                ]);
            } catch (\Throwable) {
                //
            }
        });
    }

    // -------------------------------------------------------------------------
    // Public static: dipakai juga oleh Login.php, PublicVendorRegistrationPage
    // -------------------------------------------------------------------------

    /**
     * @return array<string, mixed>
     */
    public static function buildDeviceMetadata(Request $request): array
    {
        $ua = (string) $request->userAgent();

        return [
            'ip'              => $request->ip(),
            'user_agent'      => substr($ua, 0, 512),
            'browser'         => self::detectBrowser($ua),
            'browser_version' => self::detectBrowserVersion($ua),
            'os'              => self::detectOS($ua),
            'os_version'      => self::detectOSVersion($ua),
            'device_type'     => self::detectDeviceType($ua),
            'network'         => self::detectNetworkType($request),
            'method'          => $request->method(),
            'url'             => $request->fullUrl(),
            'referer'         => $request->headers->get('referer'),
            'accept_lang'     => substr((string) $request->headers->get('accept-language', ''), 0, 100),
            'is_secure'       => $request->isSecure(),
            'panel'           => $request->segment(1),
        ];
    }

    public static function detectBrowser(string $ua): string
    {
        return match (true) {
            str_contains($ua, 'Edg/')              => 'Microsoft Edge',
            str_contains($ua, 'OPR/')
                || str_contains($ua, 'Opera')      => 'Opera',
            str_contains($ua, 'SamsungBrowser')    => 'Samsung Browser',
            str_contains($ua, 'Chrome/')
                && ! str_contains($ua, 'Chromium') => 'Google Chrome',
            str_contains($ua, 'Chromium/')         => 'Chromium',
            str_contains($ua, 'Firefox/')          => 'Mozilla Firefox',
            str_contains($ua, 'Safari/')
                && ! str_contains($ua, 'Chrome')   => 'Apple Safari',
            str_contains($ua, 'MSIE')
                || str_contains($ua, 'Trident/')   => 'Internet Explorer',
            default                                => 'Unknown',
        };
    }

    public static function detectBrowserVersion(string $ua): ?string
    {
        if (preg_match('/Edg\/(\d+\.\d+)/', $ua, $m))             return $m[1];
        if (preg_match('/OPR\/(\d+\.\d+)/', $ua, $m))             return $m[1];
        if (preg_match('/SamsungBrowser\/(\d+\.\d+)/', $ua, $m))  return $m[1];
        if (preg_match('/Chrome\/(\d+\.\d+)/', $ua, $m)
            && ! str_contains($ua, 'Chromium'))                    return $m[1];
        if (preg_match('/Chromium\/(\d+\.\d+)/', $ua, $m))        return $m[1];
        if (preg_match('/Firefox\/(\d+\.\d+)/', $ua, $m))         return $m[1];
        if (str_contains($ua, 'Safari')
            && preg_match('/Version\/(\d+\.\d+)/', $ua, $m))      return $m[1];

        return null;
    }

    public static function detectOS(string $ua): string
    {
        return match (true) {
            str_contains($ua, 'Windows NT') => 'Windows',
            str_contains($ua, 'iPhone')     => 'iOS',
            str_contains($ua, 'iPad')       => 'iPadOS',
            str_contains($ua, 'Mac OS X')   => 'macOS',
            str_contains($ua, 'Android')    => 'Android',
            str_contains($ua, 'CrOS')       => 'ChromeOS',
            str_contains($ua, 'Linux')      => 'Linux',
            default                         => 'Unknown',
        };
    }

    public static function detectOSVersion(string $ua): ?string
    {
        // Windows: "Windows NT 10.0"
        if (preg_match('/Windows NT (\d+\.\d+)/', $ua, $m)) {
            return match ($m[1]) {
                '10.0' => '10 / 11',
                '6.3'  => '8.1',
                '6.2'  => '8',
                '6.1'  => '7',
                '6.0'  => 'Vista',
                '5.1'  => 'XP',
                default => $m[1],
            };
        }

        // iOS: "OS 17_2_1 like Mac OS X"
        if (preg_match('/OS (\d+[._]\d+(?:[._]\d+)?) like Mac OS X/', $ua, $m)) {
            return str_replace('_', '.', $m[1]);
        }

        // macOS: "Mac OS X 10_15_7"
        if (preg_match('/Mac OS X (\d+[._]\d+(?:[._]\d+)?)/', $ua, $m)) {
            return str_replace('_', '.', $m[1]);
        }

        // Android: "Android 13"
        if (preg_match('/Android (\d+(?:\.\d+)?)/', $ua, $m)) {
            return $m[1];
        }

        return null;
    }

    public static function detectDeviceType(string $ua): string
    {
        if (str_contains($ua, 'iPad') || str_contains($ua, 'Tablet')) {
            return 'Tablet';
        }

        if (str_contains($ua, 'Mobile')
            || str_contains($ua, 'iPhone')
            || (str_contains($ua, 'Android') && ! str_contains($ua, 'Tablet'))) {
            return 'Mobile';
        }

        return 'Desktop';
    }

    public static function detectNetworkType(Request $request): string
    {
        // CDN Cloudflare
        if ($request->headers->has('cf-connecting-ip')) {
            return 'CDN (Cloudflare)';
        }

        // Akamai / CDN lain
        if ($request->headers->has('x-akamai-edgescape')
            || $request->headers->has('x-cdn')) {
            return 'CDN';
        }

        // Proxy atau VPN (header Via menunjukkan intermediate)
        if ($request->headers->has('via')) {
            return 'Proxy / VPN';
        }

        // Multiple hops pada X-Forwarded-For → load balancer / proxy chain
        $xForwardedFor = (string) $request->headers->get('x-forwarded-for', '');
        if ($xForwardedFor !== '' && str_contains($xForwardedFor, ',')) {
            return 'Proxy / Load Balancer';
        }

        // UA-based hint untuk mobile
        $ua = (string) $request->userAgent();
        if (self::detectDeviceType($ua) === 'Mobile') {
            return 'Mobile Network / WiFi';
        }

        return 'Direct / Broadband';
    }
}

// ─────────────────────────────────────────────────────────────────────────────
// Inline middleware class — defined here to avoid creating a new file.
// Referenced by fully-qualified name in bootstrap/app.php.
// ─────────────────────────────────────────────────────────────────────────────

class SgiSecurityHeadersMiddleware
{
    public function handle(\Illuminate\Http\Request $request, \Closure $next): mixed
    {
        /** @var mixed $response */
        $response = $next($request);

        if (! method_exists($response, 'header')) {
            return $response;
        }

        $response->header('X-Frame-Options', 'DENY');
        $response->header('X-Content-Type-Options', 'nosniff');
        $response->header('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->header('Permissions-Policy', 'camera=(), microphone=(), geolocation=()');

        // Content-Security-Policy: directives that do NOT require nonces and are
        // safe with Filament v3 (Alpine.js + Livewire v3 use inline scripts).
        // object-src 'none'  → blocks Flash/Java plugin execution entirely.
        // base-uri 'self'    → prevents <base href="..."> tag hijacking (phishing).
        // frame-ancestors 'none' → redundant with X-Frame-Options: DENY but
        //                          honoured by modern browsers that dropped XFO.
        $response->header(
            'Content-Security-Policy',
            "object-src 'none'; base-uri 'self'; frame-ancestors 'none';",
        );

        if ($request->isSecure()) {
            $response->header('Strict-Transport-Security', 'max-age=31536000; includeSubDomains');
        }

        return $response;
    }
}
