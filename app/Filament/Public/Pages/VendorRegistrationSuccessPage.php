<?php

declare(strict_types=1);

namespace App\Filament\Public\Pages;

use Filament\Pages\Page;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class VendorRegistrationSuccessPage extends Page
{
    /** @var view-string */
    protected static string $view = 'filament.public.pages.vendor-registration-success';

    protected static bool $shouldRegisterNavigation = false;

    protected static ?string $slug = 'success';

    public ?string $code = null;

    public function mount(?string $code = null): void
    {
        $flashedCode = session()->pull('public_vendor_registered_code');
        $sourceCode  = is_string($flashedCode) && filled($flashedCode) ? $flashedCode : $code;

        $this->code = $this->normalizeDisplayCode($sourceCode);
    }

    public function getTitle(): string|Htmlable
    {
        return 'Registrasi Berhasil – Strategic Global Industri';
    }

    /**
     * Return the URL to the favicon stored in public storage, or null.
     */
    public function getFaviconUrl(): ?string
    {
        $candidates = ['favicon.png', 'backoffice/branding/favicon.png'];

        foreach ($candidates as $path) {
            if (Storage::disk('public')->exists($path)) {
                return url('storage/' . $path);
            }
        }

        return null;
    }

    private function normalizeDisplayCode(?string $code): ?string
    {
        if (blank($code)) {
            return null;
        }

        $normalized = Str::of((string) $code)
            ->upper()
            ->replaceMatches('/\s+/', ' ')
            ->trim()
            ->value();

        if ($normalized === '') {
            return null;
        }

        if (! preg_match('/^SGI\s*-\s*VND\s+\d{2}\s*-\s*[A-Z0-9-]{1,24}$/', $normalized)) {
            return null;
        }

        return $normalized;
    }
}
