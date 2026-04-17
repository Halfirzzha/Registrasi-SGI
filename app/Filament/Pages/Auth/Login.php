<?php

declare(strict_types=1);

namespace App\Filament\Pages\Auth;

use App\Providers\AppServiceProvider;
use DanHarrin\LivewireRateLimiting\Exceptions\TooManyRequestsException;
use Filament\Facades\Filament;
use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\Component;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Http\Responses\Auth\Contracts\LoginResponse;
use Filament\Models\Contracts\FilamentUser;
use Filament\Notifications\Notification;
use Filament\Pages\Auth\Login as BaseLogin;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\HtmlString;
use Illuminate\Validation\ValidationException;

/**
 * Enterprise-grade custom login page for PT Strategis Global Industri backoffice.
 *
 * Security features:
 *  - Consent-gated device fingerprinting (geolocation, hardware, network, display)
 *  - Geolocation coordinates encrypted at-rest via Crypt::encryptString (APP_KEY)
 *  - Batched client metadata: 1 sync round-trip + 2 async (geo, battery)
 *  - Full activity log: actor identity + session context + server + client device
 *  - Credential masking in all non-success audit entries
 *  - Alpine.js: zero console.*, zero window.* assignments, block-scoped only
 *  - Octane / FrankenPHP safe: no static state, instance-scoped properties only
 */
class Login extends BaseLogin
{
    // -------------------------------------------------------------------------
    // Consent metadata
    // Bump CONSENT_VERSION whenever CONSENT_TEXT or collected data scope changes.
    // Version is stored in every activity log entry for legal traceability.
    // -------------------------------------------------------------------------

    private const string CONSENT_VERSION = '2.0';

    private const string CONSENT_TEXT =
        'Saya menyetujui kebijakan akses sistem, pemantauan keamanan, dan audit '
        . 'aktivitas login — termasuk pengumpulan data perangkat, lokasi, jaringan, '
        . 'dan informasi teknis lainnya — untuk mendapatkan akses backoffice SGI.';

    // ─────────────────────────────────────────────────────────────────────────

    public function mount(): void
    {
        parent::mount();
    }

    // ─────────────────────────────────────────────────────────────────────────
    // Authentication flow
    // ─────────────────────────────────────────────────────────────────────────

    public function authenticate(): ?LoginResponse
    {
        try {
            $this->rateLimit(5);
        } catch (TooManyRequestsException $exception) {
            $this->getRateLimitedNotification($exception)?->send();

            return null;
        }

        $data        = $this->form->getState();
        $credentials = $this->getCredentialsFromFormData($data);

        if (! Filament::auth()->attempt($credentials, false)) {
            $this->throwFailureValidationException();
        }

        $user = Filament::auth()->user();

        if (
            ($user instanceof FilamentUser) &&
            (! $user->canAccessPanel(Filament::getCurrentPanel()))
        ) {
            Filament::auth()->logout();
            $this->throwFailureValidationException();
        }

        $this->ensureAccountIsAllowed($user, $data);

        // Regenerate session BEFORE logging so the stored session_id is the
        // fresh post-login ID, not the anonymous pre-login one.
        session()->regenerate();

        $this->logSuccessfulLogin($user, $data);

        return app(LoginResponse::class);
    }

    // ─────────────────────────────────────────────────────────────────────────
    // Form schema
    // ─────────────────────────────────────────────────────────────────────────

    /**
     * @return array<int|string, string|Form>
     */
    protected function getForms(): array
    {
        return [
            'form' => $this->form(
                $this->makeForm()
                    ->schema([
                        $this->getEmailFormComponent(),
                        $this->getPasswordFormComponent(),
                        $this->getAccessConsentFormComponent(),

                        // ── Client metadata transport fields ─────────────────
                        // These Hidden inputs are invisible to the user.
                        // Alpine.js populates them when the consent checkbox is
                        // checked. Data is sent via Livewire's encrypted wire
                        // protocol — never exposed in browser console or global
                        // window scope.
                        //
                        // _csync  : JSON blob of all synchronous browser APIs
                        //           (screen, hardware, network, WebGL, timezone…)
                        //           Collected in one batch → one Livewire round-trip.
                        //
                        // _geo    : JSON blob of geolocation coords (async Promise).
                        //           lat/lng will be Crypt::encryptString'd server-side
                        //           before touching the activity log.
                        //
                        // _gst    : Geolocation status string (requesting / granted /
                        //           permission_denied / position_unavailable / timeout /
                        //           not_supported).
                        //
                        // _bat    : JSON blob from Battery Status API (async Promise).

                        Hidden::make('_csync'),
                        Hidden::make('_geo'),
                        Hidden::make('_gst')->default('not_requested'),
                        Hidden::make('_bat'),
                    ])
                    ->statePath('data'),
            ),
        ];
    }

    // ─────────────────────────────────────────────────────────────────────────
    // Form components
    // ─────────────────────────────────────────────────────────────────────────

    protected function getEmailFormComponent(): Component
    {
        return TextInput::make('login')
            ->label('Username / Email')
            ->placeholder('username atau email@domain.com')
            ->prefixIcon('heroicon-m-user')
            ->required()
            ->autocomplete()
            ->autofocus()
            ->extraInputAttributes(['tabindex' => 1]);
    }

    protected function getPasswordFormComponent(): Component
    {
        return TextInput::make('password')
            ->label('Kata Sandi')
            ->prefixIcon('heroicon-m-lock-closed')
            ->hint(
                filament()->hasPasswordReset()
                    ? new HtmlString(Blade::render(
                        '<x-filament::link :href="filament()->getRequestPasswordResetUrl()" tabindex="4">Lupa kata sandi?</x-filament::link>',
                    ))
                    : null,
            )
            ->password()
            ->revealable(filament()->arePasswordsRevealable())
            ->autocomplete('current-password')
            ->required()
            ->extraInputAttributes(['tabindex' => 2]);
    }

    protected function getRememberFormComponent(): Component
    {
        return $this->getAccessConsentFormComponent();
    }

    protected function getAccessConsentFormComponent(): Component
    {
        // ── Alpine.js data collector (nowdoc — PHP will NOT interpolate) ──────
        //
        // Design principles:
        //   • block-scoped only (const / let) → zero global scope pollution
        //   • zero console.* calls             → nothing exposed in DevTools
        //   • zero window.* assignments        → no persistent global state
        //   • sync data batched into ONE JSON  → ONE Livewire round-trip
        //   • async data (geo, battery) sent separately (Promise-based)
        //   • graceful try/catch on every API  → older browsers silently skip
        //   • IIFE for WebGL canvas            → canvas GC'd immediately after
        //
        // Data flow:
        //   Checkbox checked
        //     → batch sync APIs → $wire.set('data._csync', jsonBlob)   [1 trip]
        //     → Battery API     → $wire.set('data._bat',  jsonBlob)    [1 trip, async]
        //     → Geolocation     → browser permission popup              [1 trip, async]
        //          ✓ granted    → $wire.set('data._geo', jsonBlob)
        //                         $wire.set('data._gst', 'granted')
        //          ✗ denied     → $wire.set('data._gst', 'permission_denied')
        //
        $onChangeHandler = <<<'ALPINE'
            if (!$event.target.checked) return;

            const w = $wire;

            /* ── SYNC BATCH ─────────────────────────────────────────────── */
            /* One object → one round-trip → one Hidden field (_csync).      */
            const s = {};

            /* Screen & display */
            try {
                s.screen = {
                    res   : window.screen.width + 'x' + window.screen.height,
                    avail : window.screen.availWidth + 'x' + window.screen.availHeight,
                    dpr   : parseFloat((window.devicePixelRatio || 1).toFixed(2)),
                    depth : window.screen.colorDepth,
                    orient: (screen.orientation || {}).type
                            || (window.innerWidth >= window.innerHeight ? 'landscape' : 'portrait'),
                    touch_pts: navigator.maxTouchPoints || 0,
                };
            } catch(e) {}

            /* Hardware */
            try {
                s.hw = {
                    cpu_cores: navigator.hardwareConcurrency || null,
                    memory_gb: ('deviceMemory' in navigator) ? navigator.deviceMemory : null,
                    platform  : navigator.platform  || null,
                    vendor    : navigator.vendor    || null,
                };
            } catch(e) {}

            /* Locale & timezone */
            try {
                const dtf = Intl.DateTimeFormat().resolvedOptions();
                s.locale = {
                    timezone: dtf.timeZone,
                    lang    : navigator.language    || null,
                    langs   : (navigator.languages || []).join(',') || null,
                };
            } catch(e) {}

            /* Network Information API (Chrome/Edge/Android — graceful skip) */
            try {
                const c = navigator.connection
                       || navigator.mozConnection
                       || navigator.webkitConnection;
                if (c) {
                    s.net = {
                        effective_type: c.effectiveType  || null,
                        type          : c.type           || null,
                        downlink_mbps : c.downlink       != null ? c.downlink  : null,
                        rtt_ms        : c.rtt            != null ? c.rtt       : null,
                        save_data     : c.saveData       || false,
                    };
                }
            } catch(e) {}

            /* Online status */
            try { s.online = navigator.onLine; } catch(e) {}

            /* WebGL fingerprint (IIFE → canvas GC'd immediately) */
            try {
                s.webgl = (function() {
                    const cv = document.createElement('canvas');
                    const gl = cv.getContext('webgl')
                            || cv.getContext('experimental-webgl');
                    if (!gl) return null;
                    const dbg = gl.getExtension('WEBGL_debug_renderer_info');
                    return dbg ? {
                        vendor  : gl.getParameter(dbg.UNMASKED_VENDOR_WEBGL),
                        renderer: gl.getParameter(dbg.UNMASKED_RENDERER_WEBGL),
                    } : null;
                })();
            } catch(e) {}

            /* Send entire sync batch in ONE Livewire round-trip */
            try { w.set('data._csync', JSON.stringify(s)); } catch(e) {}

            /* ── ASYNC: Battery Status API ──────────────────────────────── */
            try {
                if ('getBattery' in navigator) {
                    navigator.getBattery().then(function(b) {
                        try {
                            w.set('data._bat', JSON.stringify({
                                level_pct: Math.round(b.level * 100),
                                charging : b.charging,
                                chg_time : b.chargingTime   === Infinity ? null : b.chargingTime,
                                dis_time : b.dischargingTime === Infinity ? null : b.dischargingTime,
                            }));
                        } catch(e) {}
                    }).catch(function() {});
                }
            } catch(e) {}

            /* ── ASYNC: Geolocation (triggers browser permission popup) ─── */
            /* Requirement: explicit consent checkbox = valid user permission. */
            /* Browser may still show its own prompt depending on origin.     */
            try {
                w.set('data._gst', 'requesting');
                if ('geolocation' in navigator) {
                    navigator.geolocation.getCurrentPosition(
                        function(pos) {
                            try {
                                w.set('data._geo', JSON.stringify({
                                    lat    : pos.coords.latitude.toFixed(7),
                                    lng    : pos.coords.longitude.toFixed(7),
                                    acc_m  : Math.round(pos.coords.accuracy),
                                    alt_m  : pos.coords.altitude  != null ? Math.round(pos.coords.altitude)  : null,
                                    hdg_deg: (pos.coords.heading  != null && !isNaN(pos.coords.heading))
                                             ? Math.round(pos.coords.heading) : null,
                                    spd_ms : pos.coords.speed     != null ? pos.coords.speed : null,
                                    ts     : pos.timestamp        || null,
                                }));
                                w.set('data._gst', 'granted');
                            } catch(e) {}
                        },
                        function(err) {
                            const map = {1:'permission_denied', 2:'position_unavailable', 3:'timeout'};
                            try { w.set('data._gst', map[err.code] || 'error'); } catch(e) {}
                        },
                        { enableHighAccuracy: true, timeout: 10000, maximumAge: 0 }
                    );
                } else {
                    w.set('data._gst', 'not_supported');
                }
            } catch(e) {
                try { w.set('data._gst', 'exception'); } catch(e2) {}
            }
        ALPINE;

        return Checkbox::make('access_consent')
            ->label(new HtmlString(
                'Saya menyetujui <strong>kebijakan akses sistem</strong>, pemantauan keamanan, '
                . 'dan audit aktivitas login untuk mendapatkan akses backoffice.',
            ))
            ->accepted()
            ->required()
            ->default(false)
            ->validationMessages([
                'accepted' => 'Anda wajib menyetujui kebijakan akses sistem untuk melanjutkan login.',
                'required' => 'Persetujuan akses wajib dicentang sebelum login.',
            ])
            ->extraInputAttributes([
                'tabindex'    => '3',
                'aria-label'  => 'Persetujuan kebijakan akses sistem',
                'x-on:change' => $onChangeHandler,
            ]);
    }

    // ─────────────────────────────────────────────────────────────────────────
    // Credential helpers
    // ─────────────────────────────────────────────────────────────────────────

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    protected function getCredentialsFromFormData(array $data): array
    {
        $login = mb_strtolower(trim((string) ($data['login'] ?? '')));

        $field = filter_var($login, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

        return [
            $field     => $login,
            'password' => (string) ($data['password'] ?? ''),
        ];
    }

    protected function throwFailureValidationException(): never
    {
        throw ValidationException::withMessages([
            'data.login' => 'Kredensial yang Anda masukkan tidak sesuai dengan data kami.',
        ]);
    }

    // ─────────────────────────────────────────────────────────────────────────
    // Activity logging
    // ─────────────────────────────────────────────────────────────────────────

    /**
     * Build a complete, structured activity log entry for a successful login.
     *
     * Structure:
     *   actor   → who logged in (id, name, email, role, panel)
     *   session → session ID + consent record
     *   device  → server-side fingerprint + client-side fingerprint
     *
     * Geolocation coordinates (lat/lng) are encrypted via Crypt::encryptString
     * using the application's APP_KEY before touching the DB. They cannot be
     * read without the key, protecting user privacy at rest.
     *
     * @param  array<string, mixed>  $data
     */
    protected function logSuccessfulLogin(?Authenticatable $user, array $data): void
    {
        if ($user === null) {
            return;
        }

        try {
            $request    = request();
            $hasConsent = ! empty($data['access_consent']);

            // ── Actor identity ────────────────────────────────────────────
            $actor = [
                'id'    => $user->getAuthIdentifier(),
                'name'  => data_get($user, 'name')     ?? data_get($user, 'full_name') ?? 'unknown',
                'email' => data_get($user, 'email')     ?? 'unknown',
                'role'  => self::getUserRole($user),
                'panel' => Filament::getCurrentPanel()?->getId() ?? 'unknown',
            ];

            // ── Session context ───────────────────────────────────────────
            $session = [
                'id'       => session()->getId(),
                'login_at' => now()->toIso8601String(),
                'consent'  => [
                    'given'      => $hasConsent,
                    'text'       => $hasConsent ? self::CONSENT_TEXT    : null,
                    'version'    => $hasConsent ? self::CONSENT_VERSION : null,
                    'agreed_at'  => $hasConsent ? now()->toIso8601String() : null,
                ],
            ];

            // ── Device: server-side fingerprint ───────────────────────────
            $serverMeta = AppServiceProvider::buildDeviceMetadata($request);

            // ── Device: client-side fingerprint ───────────────────────────
            $clientMeta = $this->buildClientMetadata($data);

            activity()
                ->causedBy($user)
                ->performedOn($user)
                ->tap(static fn ($log) => $log->event = 'auth.login')
                ->withProperties([
                    'summary' => 'Berhasil login ke backoffice',
                    'actor'   => $actor,
                    'session' => $session,
                    'device'  => [
                        'server' => $serverMeta,
                        'client' => $clientMeta,
                    ],
                ])
                ->log('Berhasil login ke backoffice');

        } catch (\Throwable) {
            // Never let logging failure block the login flow.
        }
    }

    /**
     * Parse, validate, and structure all client-side metadata sent from Alpine.js.
     * Encrypts geolocation coordinates before returning (lat/lng never stored plain).
     *
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    private function buildClientMetadata(array $data): array
    {
        // ── Sync batch (screen, hardware, locale, network, WebGL) ─────────
        $sync = [];
        $rawSync = $data['_csync'] ?? null;

        if (is_string($rawSync) && $rawSync !== '') {
            $decoded = json_decode($rawSync, true);
            if (is_array($decoded)) {
                $sync = $decoded;
            }
        }

        // ── Geolocation (async, may not be present if denied or slow) ────
        $geoStatus = (string) ($data['_gst'] ?? 'not_requested');
        $geoData   = [];
        $rawGeo    = $data['_geo'] ?? null;

        if (is_string($rawGeo) && $rawGeo !== '') {
            $decoded = json_decode($rawGeo, true);
            if (is_array($decoded)) {
                // Encrypt precise coordinates at rest. Accuracy & metadata stay
                // readable for auditors. Decrypt with Crypt::decryptString if
                // needed for investigation.
                $geoData = [
                    'lat'     => isset($decoded['lat'])
                        ? Crypt::encryptString((string) $decoded['lat'])
                        : null,
                    'lng'     => isset($decoded['lng'])
                        ? Crypt::encryptString((string) $decoded['lng'])
                        : null,
                    'acc_m'   => $decoded['acc_m']   ?? null,
                    'alt_m'   => $decoded['alt_m']   ?? null,
                    'hdg_deg' => $decoded['hdg_deg'] ?? null,
                    'spd_ms'  => $decoded['spd_ms']  ?? null,
                    'note'    => 'lat/lng encrypted with APP_KEY — Crypt::decryptString to read',
                ];
            }
        }

        // ── Battery (async, Chrome/Edge only) ─────────────────────────────
        $batData = [];
        $rawBat  = $data['_bat'] ?? null;

        if (is_string($rawBat) && $rawBat !== '') {
            $decoded = json_decode($rawBat, true);
            if (is_array($decoded)) {
                $batData = $decoded;
            }
        }

        // ── Build structured client metadata ──────────────────────────────
        return array_filter([

            'geolocation' => array_filter(array_merge(
                ['status' => $geoStatus],
                $geoData,
            ), fn ($v) => $v !== null),

            'display' => $sync['screen'] ?? null,

            'hardware' => array_filter([
                'cpu_cores'  => $sync['hw']['cpu_cores']  ?? null,
                'memory_gb'  => $sync['hw']['memory_gb']  ?? null,
                'platform'   => $sync['hw']['platform']   ?? null,
                'vendor'     => $sync['hw']['vendor']     ?? null,
                'webgl'      => $sync['webgl']            ?? null,
            ], fn ($v) => $v !== null),

            'network' => array_filter($sync['net'] ?? [], fn ($v) => $v !== null) ?: null,

            'locale' => array_filter($sync['locale'] ?? [], fn ($v) => $v !== null) ?: null,

            'battery'  => $batData ?: null,
            'online'   => $sync['online'] ?? null,

        ], fn ($v) => $v !== null && $v !== [] && $v !== '');
    }

    // ─────────────────────────────────────────────────────────────────────────
    // Account gating
    // ─────────────────────────────────────────────────────────────────────────

    /**
     * @param  array<string, mixed>  $data
     */
    protected function ensureAccountIsAllowed(?Authenticatable $user, array $data): void
    {
        if (! $user) {
            return;
        }

        $status = mb_strtolower((string) data_get($user, 'status', 'active'));

        if (! in_array($status, ['inactive', 'blocked'], true)) {
            return;
        }

        $message = match ($status) {
            'blocked' => 'Login ditolak. Akun Anda diblokir. Silakan hubungi administrator untuk reaktivasi akun.',
            default   => 'Login ditolak. Akun Anda tidak aktif. Silakan hubungi administrator untuk aktivasi akun.',
        };

        Notification::make()
            ->title('Akses ditolak')
            ->body($message)
            ->danger()
            ->persistent()
            ->send();

        $login   = mb_strtolower(trim((string) ($data['login'] ?? '')));
        $masked  = self::maskCredential($login);

        Log::warning('[SGI] Backoffice login rejected — account status.', [
            'user_id'    => $user->getAuthIdentifier(),
            'status'     => $status,
            'login_mask' => $masked,
            'ip'         => request()->ip(),
            'panel'      => Filament::getCurrentPanel()?->getId(),
        ]);

        try {
            $metadata = AppServiceProvider::buildDeviceMetadata(request());

            activity()
                ->causedBy($user)
                ->performedOn($user)
                ->tap(static fn ($log) => $log->event = 'auth.rejected')
                ->withProperties([
                    'summary'  => "Login ditolak — status akun: {$status}",
                    'actor'    => [
                        'id'         => $user->getAuthIdentifier(),
                        'name'       => data_get($user, 'name') ?? 'unknown',
                        'email_mask' => self::maskCredential((string) (data_get($user, 'email') ?? '')),
                        'role'       => self::getUserRole($user),
                        'panel'      => Filament::getCurrentPanel()?->getId() ?? 'unknown',
                    ],
                    'reason'   => $status,
                    'session'  => ['id' => session()->getId()],
                    'device'   => ['server' => $metadata],
                ])
                ->log("Login ditolak ({$status})");
        } catch (\Throwable) {
            //
        }

        request()->attributes->set('_auth_rejected', true);

        Filament::auth()->logout();
        session()->invalidate();
        session()->regenerateToken();

        throw ValidationException::withMessages([
            'data.login' => $message,
        ]);
    }

    // ─────────────────────────────────────────────────────────────────────────
    // Utilities
    // ─────────────────────────────────────────────────────────────────────────

    /**
     * Mask an email or username for safe inclusion in logs.
     *
     * Examples:
     *   john.doe@example.com → j*******e@example.com
     *   johndoe              → j*****e
     *   ab                   → **
     */
    private static function maskCredential(string $value): string
    {
        if ($value === '') {
            return '[empty]';
        }

        if (str_contains($value, '@')) {
            [$local, $domain] = explode('@', $value, 2);
            $len    = mb_strlen($local);
            $masked = $len <= 2
                ? str_repeat('*', $len)
                : mb_substr($local, 0, 1) . str_repeat('*', max(1, $len - 2)) . mb_substr($local, -1);

            return $masked . '@' . $domain;
        }

        $len = mb_strlen($value);

        if ($len <= 2) {
            return str_repeat('*', $len);
        }

        return mb_substr($value, 0, 1)
            . str_repeat('*', max(1, $len - 2))
            . mb_substr($value, -1);
    }

    /**
     * Duck-typed role resolver. Supports:
     *   - Spatie Laravel Permission (getRoleNames)
     *   - Simple string $user->role attribute
     *   - Fallback to 'staff'
     */
    private static function getUserRole(?Authenticatable $user): string
    {
        if ($user === null) {
            return 'unknown';
        }

        // Spatie Laravel Permission
        if (method_exists($user, 'getRoleNames')) {
            $roles = $user->getRoleNames()->toArray();

            return empty($roles) ? 'user' : implode(', ', $roles);
        }

        // Simple role attribute
        if (property_exists($user, 'role') && filled(data_get($user, 'role'))) {
            return (string) data_get($user, 'role');
        }

        return 'staff';
    }

    // ─────────────────────────────────────────────────────────────────────────

    public function getHeading(): string|Htmlable
    {
        return 'Masuk ke Backoffice';
    }
}
