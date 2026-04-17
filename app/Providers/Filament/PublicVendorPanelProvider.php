<?php

declare(strict_types=1);

namespace App\Providers\Filament;

use App\Filament\Public\Pages\PublicVendorRegistrationPage;
use App\Filament\Public\Pages\VendorRegistrationSuccessPage;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\View\PanelsRenderHook;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class PublicVendorPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        $brandLogo = $this->brandingAssetUrlFromCandidates([
            'logo-light.png',
            'sgi-brand.webp',
        ]);

        $darkModeBrandLogo = $this->brandingAssetUrlFromCandidates([
            'logo-dark.png',
            'logo-light.png',
            'sgi-brand.webp',
        ]);

        $favicon = $this->brandingAssetUrl('favicon.png') ?? asset('favicon.ico');

        return $panel
            ->id('public-vendor')
            ->path('vendor-registration')
            ->brandName('Strategic Global Industri')
            ->brandLogo($brandLogo)
            ->darkModeBrandLogo($darkModeBrandLogo)
            ->brandLogoHeight('2rem')
            ->favicon($favicon)
            ->font('Plus Jakarta Sans')
            ->simplePageMaxContentWidth('7xl')
            ->colors([
                'primary' => Color::Amber,
            ])
            ->theme(asset('css/filament/backoffice/theme.css'))
            ->renderHook(
                PanelsRenderHook::HEAD_END,
                static function (): string {
                    if (! (bool) config('services.turnstile.enabled', false)) {
                        return '';
                    }

                    return '<script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>';
                },
            )
            ->renderHook(
                PanelsRenderHook::BODY_END,
                static function (): string {
                    if (! (bool) config('services.turnstile.enabled', false)) {
                        return '';
                    }

                    return <<<'HTML'
<script>
window.onTurnstileSuccess = function (token) {
    const input = document.getElementById('data._turnstile_token')
        ?? document.querySelector('input[name="data._turnstile_token"]');

    if (!input) {
        return;
    }

    input.value = token || '';
    input.dispatchEvent(new Event('input', { bubbles: true }));
    input.dispatchEvent(new Event('change', { bubbles: true }));
};

window.onTurnstileExpired = function () {
    window.onTurnstileSuccess('');
};

window.onTurnstileError = function () {
    window.onTurnstileSuccess('');
};
</script>
HTML;
                },
            )
            ->routes(function (): void {
                Route::redirect('/register', '/vendor-registration', 301);
            })
            ->pages([
                PublicVendorRegistrationPage::class,
                VendorRegistrationSuccessPage::class,
            ])
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                ShareErrorsFromSession::class,
                VerifyCsrfToken::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
                'throttle:public-vendor',
            ]);
    }

    protected function brandingAssetUrl(string $fileName): ?string
    {
        $path = "backoffice/branding/{$fileName}";

        if (Storage::disk('public')->exists($path)) {
            return url("storage/{$path}");
        }

        return null;
    }

    /**
     * @param  list<string>  $fileNames
     */
    protected function brandingAssetUrlFromCandidates(array $fileNames): ?string
    {
        foreach ($fileNames as $fileName) {
            $url = $this->brandingAssetUrl($fileName);

            if ($url !== null) {
                return $url;
            }
        }

        return null;
    }
}
