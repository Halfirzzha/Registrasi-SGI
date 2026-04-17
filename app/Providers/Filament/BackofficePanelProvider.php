<?php

namespace App\Providers\Filament;

use App\Filament\Pages\Dashboard;
use App\Filament\Pages\Auth\Login;
use App\Filament\Pages\Auth\PasswordReset\RequestPasswordReset;
use Filament\Forms\Components\DatePicker;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Tables\Columns\TextColumn;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\Middleware\ShareErrorsFromSession;
use Rmsramos\Activitylog\ActivitylogPlugin;

class BackofficePanelProvider extends PanelProvider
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
            ->default()
            ->id('backoffice')
            ->path('backoffice')
            ->login(Login::class)
            ->passwordReset(RequestPasswordReset::class)
            ->brandName('Strategic Global Industri')
            ->brandLogo($brandLogo)
            ->darkModeBrandLogo($darkModeBrandLogo)
            ->brandLogoHeight('2rem')
            ->favicon($favicon)
            ->colors([
                'primary' => Color::Amber,
            ])
            ->theme(asset('css/filament/backoffice/theme.css'))
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\\Filament\\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\\Filament\\Pages')
            ->pages([
                Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\\Filament\\Widgets')
            ->plugins($this->resolveOptionalPlugins())
            ->databaseNotifications()
            ->databaseNotificationsPolling('6s')
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                VerifyCsrfToken::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
                'throttle:backoffice',
            ])
            ->authMiddleware([
                Authenticate::class,
            ]);
    }

    /**
     * @return array<int, mixed>
     */
    protected function resolveOptionalPlugins(): array
    {
        return [
            ActivitylogPlugin::make()
                ->label('Activity Log')
                ->pluralLabel('Activity Logs')
                ->navigationGroup('System')
                ->navigationIcon('heroicon-o-shield-check')
                ->navigationSort(99)
                ->navigationCountBadge(true)
                ->datetimeFormat('d/m/Y H:i:s')
                ->dateFormat('d/m/Y')
                ->translateSubject(static fn (string $label): string => match ($label) {
                    'User'         => 'Pengguna',
                    'Master Vendor' => 'Vendor',
                    default        => $label,
                })
                ->customizeDatetimeColumn(static fn (TextColumn $column): TextColumn => $column
                    ->icon('heroicon-m-clock')
                    ->since()
                    ->tooltip(static fn ($record): string => \Carbon\Carbon::parse($record->created_at)
                        ->timezone('Asia/Jakarta')
                        ->isoFormat('dddd, D MMMM YYYY — HH:mm:ss [WIB]')
                    )
                )
                ->customizeDatePicker(static fn (DatePicker $field): DatePicker => $field
                    ->native(false)
                    ->displayFormat('d/m/Y')
                    ->closeOnDateSelection()
                )
                ->translateLogKey(static fn (string $label): string => match ($label) {
                    'name'                  => 'Nama',
                    'username'              => 'Username',
                    'email'                 => 'Email',
                    'phone_number'          => 'No. Telepon',
                    'position'              => 'Jabatan',
                    'department'            => 'Departemen',
                    'gender'                => 'Jenis Kelamin',
                    'status'                => 'Status',
                    'avatar'                => 'Foto Profil',
                    'vendor_name'           => 'Nama Vendor',
                    'vendor_status'         => 'Status Vendor',
                    'entity_type'           => 'Jenis Entitas',
                    'registration_source'   => 'Sumber Pendaftaran',
                    'phone'                 => 'Telepon',
                    'bank_name'             => 'Bank',
                    'bank_account_number'   => 'No. Rekening',
                    'bank_account_holder'   => 'Pemilik Rekening',
                    'npwp_number'           => 'NPWP',
                    'ktp_number'            => 'NIK KTP',
                    'siup_number'           => 'No. SIUP',
                    'nib_number'            => 'NIB',
                    'company_status'        => 'Status PKP',
                    'income_tax_status'     => 'Status PPH',
                    'transporter_manager'   => 'Manager Transporter',
                    'fleet_ownership'       => 'Kepemilikan Armada',
                    'total_fleet_own'       => 'Total Armada Sendiri',
                    'total_fleet_subcontractor' => 'Total Armada Subkon',
                    default                 => $label,
                }),
        ];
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
